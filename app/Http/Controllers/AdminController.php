<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Laporan;
use App\Models\DataLatih;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;

use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminController extends Controller
{
    // ===============================
    // UPDATE STATUS LAPORAN + NOTIFIKASI + VERIFIKASI DATA_LATIH
    // ===============================
    public function updateStatus(Request $request, $id)
    {
        // Karena PK laporans adalah id_laporans
        $laporan = Laporan::with('user')->where('id_laporans', $id)->firstOrFail();

        // Jangan izinkan update kalau sudah dibatalkan
        if ($laporan->status === 'Dibatalkan') {
            return back()->with('error', 'Laporan yang sudah dibatalkan tidak dapat diubah.');
        }

        $validated = $request->validate([
            'status'            => 'required|in:Dilaporkan,Diproses,Selesai,Dibatalkan',
            'keterangan_update' => 'nullable|string|max:500',
            'prioritas_final'   => 'nullable|in:Sangat Krisis,Tinggi,Sedang,Rendah',
        ]);

        // Update status + pesan admin
        $laporan->status = $validated['status'];
        $laporan->keterangan_update = $validated['keterangan_update'] ?? null;

        // resolved_at rules
        if ($validated['status'] === 'Selesai') {
            $laporan->resolved_at = $laporan->resolved_at ?? now();
        } elseif ($validated['status'] === 'Dibatalkan') {
            $laporan->resolved_at = $laporan->resolved_at ?? now();
        }

        // Mapping sesuai permintaan: 4-3-2-1
        $labelToKode = [
            'Sangat Krisis' => 4,
            'Tinggi'        => 3,
            'Sedang'        => 2,
            'Rendah'        => 1,
        ];

        // Verifikasi prioritas kalau dipilih
        if (!empty($validated['prioritas_final'])) {
            $laporan->prioritas_final = $validated['prioritas_final'];
            $laporan->prioritas_final_kode = $labelToKode[$validated['prioritas_final']] ?? null;
            $laporan->is_verified = true;
        }

        $laporan->save();

        // ✅ Sinkron verifikasi ke tabel data_latih jika admin mengisi prioritas_final
        if (!empty($validated['prioritas_final'])) {
            try {
                $kodeFinal = $labelToKode[$validated['prioritas_final']] ?? null;

                // cari data_latih berdasarkan id_laporans (PK laporan kamu)
                $dl = DataLatih::where('id_laporans', $laporan->id_laporans)->first();

                if ($dl) {
                    $dl->update([
                        'label_prioritas'   => $validated['prioritas_final'],
                        'label_kode'        => $kodeFinal,
                        'status_verifikasi' => 'terverifikasi',
                        'catatan'           => 'verifikasi_admin',
                    ]);
                } else {
                    // backfill jika laporan lama belum ada di data_latih
                    DataLatih::create([
                        'id_laporans'        => $laporan->id_laporans,
                        'id_users'           => $laporan->id_users,
                        'teks_laporan'       => $laporan->keterangan,
                        'teks_bersih'        => null,
                        'prediksi_prioritas' => $laporan->prioritas_prediksi,
                        'prediksi_kode'      => $laporan->prioritas_prediksi_kode,
                        'label_prioritas'    => $validated['prioritas_final'],
                        'label_kode'         => $kodeFinal,
                        'status_verifikasi'  => 'terverifikasi',
                        'catatan'            => 'backfill_verifikasi_admin',
                    ]);
                }

                // ✅ AUTO RETRAIN (opsional)
                // Kalau tidak mau retrain otomatis setiap verifikasi, komentar baris ini:
                Artisan::call('ml:train-prioritas', ['--source' => 'db']);
            } catch (\Throwable $e) {
                Log::warning('Gagal sinkron verifikasi ke data_latih: ' . $e->getMessage());
            }
        }

        // Notifikasi user pelapor (kolom notifications sesuai DB: id_users, id_laporans)
        $parts = [];
        $parts[] = "Status laporan Anda: {$laporan->status}.";

        if (!empty($validated['prioritas_final'])) {
            $parts[] = "Prioritas final: {$laporan->prioritas_final}.";
        }

        if (!empty($laporan->keterangan_update)) {
            $parts[] = "Pesan Admin: {$laporan->keterangan_update}";
        }

        Notification::create([
            'id_users'    => $laporan->id_users,
            'id_laporans' => $laporan->id_laporans,
            'pesan'       => implode(' ', $parts),
            'is_read'     => false,
        ]);

        return back()->with('success', 'Status laporan berhasil diperbarui & notifikasi dikirim.');
    }

    // ===============================
    // HALAMAN KELOLA LAPORAN + FILTER + ANALISIS
    // ===============================
    public function data(Request $request)
    {
        $tahun     = $request->tahun;
        $bulan     = $request->bulan;
        $pelapor   = $request->pelapor;
        $prioritas = $request->prioritas;

        $query = Laporan::with('user');

        if ($tahun && $tahun !== 'all') {
            $query->whereYear('created_at', $tahun);
        }

        if ($bulan && $bulan !== 'all') {
            $query->whereMonth('created_at', $bulan);
        }

        if ($pelapor && $pelapor !== 'all') {
            $query->whereHas('user', function ($q) use ($pelapor) {
                $q->where('name', $pelapor);
            });
        }

        if ($prioritas && $prioritas !== 'all') {
            $query->where(function ($q) use ($prioritas) {
                $q->where('prioritas_final', $prioritas)
                    ->orWhere(function ($q2) use ($prioritas) {
                        $q2->whereNull('prioritas_final')
                            ->where('prioritas_prediksi', $prioritas);
                    });
            });
        }

        $laporans = $query
            ->orderByRaw("
                CASE
                    WHEN status = 'Dibatalkan' THEN 3
                    WHEN status = 'Selesai'    THEN 2
                    ELSE 1
                END
            ")
            ->orderByRaw("
                CASE
                    WHEN COALESCE(prioritas_final, prioritas_prediksi) = 'Sangat Krisis' THEN 1
                    WHEN COALESCE(prioritas_final, prioritas_prediksi) = 'Tinggi'        THEN 2
                    WHEN COALESCE(prioritas_final, prioritas_prediksi) = 'Sedang'        THEN 3
                    WHEN COALESCE(prioritas_final, prioritas_prediksi) = 'Rendah'        THEN 4
                    ELSE 99
                END
            ")
            ->orderByDesc('created_at')
            ->get();

        $topPelapor = $laporans->groupBy('user.name')->map->count()->sortDesc()->take(1);

        $topPrioritas = $laporans->groupBy(function ($lap) {
            return $lap->prioritas_final ?? $lap->prioritas_prediksi ?? '-';
        })->map->count()->sortDesc()->take(1);

        $avgDays = $laporans->avg(function ($lap) {
            if ($lap->resolved_at) {
                return Carbon::parse($lap->created_at)->diffInDays($lap->resolved_at);
            }
            return null;
        });

        $analisis = [
            'top_pelapor'        => $topPelapor,
            'top_prioritas'      => $topPrioritas,
            'rata_waktu_selesai' => $avgDays,
        ];

        $tahunList = Laporan::selectRaw('YEAR(created_at) as tahun')
            ->distinct()->orderBy('tahun', 'desc')->pluck('tahun');

        $pelaporList = User::where('role', 'user')->orderBy('name')->pluck('name');

        $prioritasList = collect(['Sangat Krisis', 'Tinggi', 'Sedang', 'Rendah']);

        return view('admin.data', compact('laporans', 'analisis', 'tahunList', 'pelaporList', 'prioritasList'));
    }

    public function exportPdf(Request $request)
    {
        $laporans = $this->filterData($request);
        $pdf = PDF::loadView('admin.laporan_pdf', compact('laporans'));
        return $pdf->download('laporan.pdf');
    }

    private function filterData(Request $request)
    {
        $query = Laporan::with('user');

        if ($request->tahun && $request->tahun !== 'all') {
            $query->whereYear('created_at', $request->tahun);
        }
        if ($request->bulan && $request->bulan !== 'all') {
            $query->whereMonth('created_at', $request->bulan);
        }
        if ($request->pelapor && $request->pelapor !== 'all') {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('name', $request->pelapor);
            });
        }

        if ($request->prioritas && $request->prioritas !== 'all') {
            $prioritas = $request->prioritas;
            $query->where(function ($q) use ($prioritas) {
                $q->where('prioritas_final', $prioritas)
                    ->orWhere(function ($q2) use ($prioritas) {
                        $q2->whereNull('prioritas_final')
                            ->where('prioritas_prediksi', $prioritas);
                    });
            });
        }

        return $query->latest()->get();
    }

    // ===============================
    // TRAINING PAGE + UPLOAD CSV -> DB data_latih + TRAIN MODEL
    // ===============================
    public function training()
    {
        $total = DataLatih::count();
        $terverifikasi = DataLatih::where('status_verifikasi', 'terverifikasi')->count();
        $menunggu = DataLatih::where('status_verifikasi', 'menunggu_verifikasi')->count();

        return view('admin.training', compact('total', 'terverifikasi', 'menunggu'));
    }

    public function trainingUpload(Request $request)
{
    $request->validate([
        'file' => 'required|file|mimes:csv,txt|max:10240',
    ]);

    $file = $request->file('file');
    $path = $file->getRealPath();

    $handle = fopen($path, 'r');
    if (!$handle) {
        return back()->with('error', 'File tidak bisa dibuka.');
    }

    // --- Detect delimiter dari baris pertama (umumnya ; atau ,) ---
    $firstLine = fgets($handle);
    if ($firstLine === false) {
        fclose($handle);
        return back()->with('error', 'CSV kosong / format tidak valid.');
    }

    $semicolonCount = substr_count($firstLine, ';');
    $commaCount     = substr_count($firstLine, ',');
    $delim = ($semicolonCount >= $commaCount) ? ';' : ',';

    // Balik ke awal file
    rewind($handle);

    // --- Header ---
    $header = fgetcsv($handle, 0, $delim);
    if (!$header) {
        fclose($handle);
        return back()->with('error', 'CSV kosong / format tidak valid (header tidak terbaca).');
    }

    // Bersihkan BOM + trim + lowercase
    $header = array_map(function ($h) {
        $h = (string)$h;
        $h = preg_replace('/^\xEF\xBB\xBF/', '', $h); // BOM UTF-8
        return strtolower(trim($h));
    }, $header);

    // Cari index kolom teks & label
    $idxText  = $this->findHeaderIndex($header, ['text laporan', 'text', 'teks', 'keterangan', 'laporan']);
    $idxLabel = $this->findHeaderIndex($header, ['kategori', 'prioritas', 'label']);

    if ($idxText === null || $idxLabel === null) {
        fclose($handle);
        return back()->with('error', 'CSV harus punya kolom teks laporan & label prioritas. Contoh: "Text Laporan" dan "Kategori".');
    }

    $inserted = 0;
    $skipped  = 0;

    // mapping sesuai permintaan: 4-3-2-1
    $labelToKode = [
        'Sangat Krisis' => 4,
        'Tinggi'        => 3,
        'Sedang'        => 2,
        'Rendah'        => 1,
    ];

    // --- Data rows ---
    while (($row = fgetcsv($handle, 0, $delim)) !== false) {
        // jika row lebih pendek dari header, normalisasi supaya tidak undefined offset
        $row = array_pad($row, count($header), null);

        $textRaw  = isset($row[$idxText]) ? trim((string)$row[$idxText]) : '';
        $labelRaw = isset($row[$idxLabel]) ? trim((string)$row[$idxLabel]) : '';

        if ($textRaw === '' || $labelRaw === '') {
            $skipped++;
            continue;
        }

        // ubah label ke bentuk standar: "Sangat Krisis"/"Tinggi"/"Sedang"/"Rendah"
        $label = $this->mapKategoriToLabel($labelRaw);
        if (!$label) {
            $skipped++;
            continue;
        }

        $kode = $labelToKode[$label] ?? null;

        try {
            \App\Models\DataLatih::create([
                'id_laporans'        => null,
                'id_users'           => null,
                'teks_laporan'       => $textRaw,
                'teks_bersih'        => null,
                'prediksi_prioritas' => null,
                'prediksi_kode'      => null,
                'label_prioritas'    => $label,
                'label_kode'         => $kode,
                'status_verifikasi'  => 'terverifikasi',
                'catatan'            => 'upload_csv',
            ]);

            $inserted++;
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Gagal insert data_latih dari CSV: ' . $e->getMessage());
            $skipped++;
        }
    }

    fclose($handle);

    return back()->with('success', "Upload selesai. Inserted: {$inserted}, Skipped: {$skipped}. Delimiter terdeteksi: '{$delim}'.");
}


    public function trainingTrain()
    {
        try {
            Artisan::call('ml:train-prioritas', ['--source' => 'db']);
            return back()->with('success', 'Training model berhasil dijalankan (source=db).');
        } catch (\Throwable $e) {
            Log::error('Training gagal: ' . $e->getMessage());
            return back()->with('error', 'Training gagal: ' . $e->getMessage());
        }
    }

    private function findHeaderIndex(array $header, array $candidates): ?int
    {
        foreach ($candidates as $cand) {
            $idx = array_search($cand, $header, true);
            if ($idx !== false) return $idx;
        }

        foreach ($header as $i => $h) {
            foreach ($candidates as $cand) {
                if (str_contains($h, $cand)) return $i;
            }
        }

        return null;
    }

    private function mapKategoriToLabel(string $kat): ?string
{
    $kat = trim($kat);
    if ($kat === '') return null;

    // angka: sesuai permintaan (4=SK,3=Tinggi,2=Sedang,1=Rendah)
    if (is_numeric($kat)) {
        return match ((int)$kat) {
            4 => 'Sangat Krisis',
            3 => 'Tinggi',
            2 => 'Sedang',
            1 => 'Rendah',
            default => null
        };
    }

    $k = mb_strtolower($kat, 'UTF-8');
    return match (true) {
        str_contains($k, 'krisis') => 'Sangat Krisis',
        str_contains($k, 'tinggi') => 'Tinggi',
        str_contains($k, 'sedang') => 'Sedang',
        str_contains($k, 'rendah') => 'Rendah',
        default => null
    };
}


    // ===============================
    // USER MANAGEMENT
    // ===============================
    public function createUser()
    {
        return view('admin.register');
    }

    public function storeUser(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255|unique:users,name',
            'email'    => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'user',
        ]);

        return redirect()->route('admin.users')->with('success', 'User berhasil ditambahkan!');
    }

    public function laporan()
    {
        $laporans = Laporan::with('user')->latest()->get();
        return view('admin.laporan', compact('laporans'));
    }

    public function index()
    {
        $users = User::all();
        return view('admin.users', compact('users'));
    }

    public function users()
    {
        $users = User::all();
        return view('admin.users', compact('users'));
    }

    public function editUser($id)
    {
        // PK users: id_users
        $user = User::where('id_users', $id)->firstOrFail();
        return view('admin.edit_user', compact('user'));
    }

    public function updateUser(Request $request, $id)
    {
        $user = User::where('id_users', $id)->firstOrFail();

        $request->validate([
            'name'  => 'required|string|max:255|unique:users,name,' . $id . ',id_users',
            'email' => 'required|email|unique:users,email,' . $id . ',id_users',
            'role'  => 'required|in:admin,user',
        ]);

        $user->update([
            'name'  => $request->name,
            'email' => $request->email,
            'role'  => $request->role,
        ]);

        return redirect()->route('admin.users')->with('success', 'User berhasil diperbarui!');
    }

    public function destroyUser($id)
    {
        $user = User::where('id_users', $id)->firstOrFail();
        $user->delete();

        return redirect()->route('admin.users')->with('success', 'User berhasil dihapus!');
    }
}
