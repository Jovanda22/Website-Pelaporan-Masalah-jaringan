<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Laporan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
class AdminController extends Controller
{
   
public function updateStatus(Request $request, $id)
{
    $laporan = Laporan::with('user')->findOrFail($id);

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

    /**
     * resolved_at:
     * - Isi kalau status menjadi "Selesai" (sekali saja).
     * - Jangan null-kan saat status berubah ke selain "Selesai" (biar tanggal tidak hilang).
     * - Opsional: isi juga saat "Dibatalkan" supaya ada tanggal selesai/batal.
     */
    if ($validated['status'] === 'Selesai') {
        $laporan->resolved_at = $laporan->resolved_at ?? now();
    } elseif ($validated['status'] === 'Dibatalkan') {
        $laporan->resolved_at = $laporan->resolved_at ?? now(); // opsional, boleh hapus jika tidak mau
    }
    // Tidak ada else -> tidak menghapus resolved_at

    // Verifikasi prioritas kalau dipilih
    if (!empty($validated['prioritas_final'])) {
        $laporan->prioritas_final = $validated['prioritas_final'];
        $laporan->is_verified = true;
    }

    $laporan->save();

    // Notifikasi user pelapor
    $parts = [];
    $parts[] = "Status laporan Anda: {$laporan->status}.";

    if (!empty($validated['prioritas_final'])) {
        $parts[] = "Prioritas final: {$laporan->prioritas_final}.";
    }

    if (!empty($laporan->keterangan_update)) {
        $parts[] = "Pesan Admin: {$laporan->keterangan_update}";
    }

    \App\Models\Notification::create([
        'user_id'    => $laporan->user_id,
        'laporan_id' => $laporan->id,
        'pesan'      => implode(' ', $parts),
        'is_read'    => false,
    ]);

    return back()->with('success', 'Status laporan berhasil diperbarui & notifikasi dikirim.');
}







// Halaman kelola data
    public function data(Request $request)
{
    $tahun     = $request->tahun;
    $bulan     = $request->bulan;
    $pelapor   = $request->pelapor;
    $prioritas = $request->prioritas;

    $query = Laporan::with('user');

    // Filter tahun
    if ($tahun && $tahun !== 'all') {
        $query->whereYear('created_at', $tahun);
    }

    // Filter bulan
    if ($bulan && $bulan !== 'all') {
        $query->whereMonth('created_at', $bulan);
    }

    // Filter pelapor (berdasarkan nama)
    if ($pelapor && $pelapor !== 'all') {
        $query->whereHas('user', function ($q) use ($pelapor) {
            $q->where('name', $pelapor);
        });
    }

    // Filter prioritas (pakai prioritas_final dulu, jika kosong fallback prioritas_prediksi)
    if ($prioritas && $prioritas !== 'all') {
        $query->where(function ($q) use ($prioritas) {
            $q->where('prioritas_final', $prioritas)
              ->orWhere(function ($q2) use ($prioritas) {
                  $q2->whereNull('prioritas_final')
                     ->where('prioritas_prediksi', $prioritas);
              });
        });
    }

    // ✅ URUTAN:
    // 1) Selesai paling bawah
    // 2) Selain selesai: prioritas (Sangat Krisis -> Rendah)
    // 3) Dalam grup yang sama: terbaru dulu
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
    ->orderByDesc('created_at') // dalam grup yang sama, terbaru dulu
    ->get();


    // Analisis
    $topPelapor = $laporans->groupBy('user.name')->map->count()->sortDesc()->take(1);

    $topPrioritas = $laporans->groupBy(function ($lap) {
        return $lap->prioritas_final ?? $lap->prioritas_prediksi ?? '-';
    })->map->count()->sortDesc()->take(1);

    $avgDays = $laporans->avg(function ($lap) {
        if ($lap->resolved_at) {
            return \Carbon\Carbon::parse($lap->created_at)->diffInDays($lap->resolved_at);
        }
        return null;
    });

    $analisis = [
        'top_pelapor'        => $topPelapor,
        'top_prioritas'      => $topPrioritas,
        'rata_waktu_selesai' => $avgDays,
    ];

    // Data untuk dropdown filter
    $tahunList = Laporan::selectRaw('YEAR(created_at) as tahun')
        ->distinct()->orderBy('tahun','desc')->pluck('tahun');

    $pelaporList = User::where('role', 'user')->orderBy('name')->pluck('name');

    $prioritasList = collect(['Sangat Krisis', 'Tinggi', 'Sedang', 'Rendah']);

    return view('admin.data', compact('laporans','analisis','tahunList','pelaporList','prioritasList'));
}



    // Export ke PDF
    public function exportPdf(Request $request)
{
    $laporans = $this->filterData($request);
    $pdf = PDF::loadView('admin.laporan_pdf', compact('laporans'));
    return $pdf->download('laporan.pdf');
}


    // Optional: buat helper filterData supaya bisa dipakai di data() dan exportPdf()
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


    // Form tambah user
    public function createUser()
    {
        return view('admin.register');
    }

    // Simpan user baru
   public function storeUser(Request $request)
{
    $request->validate([
        'name'     => 'required|string|max:255|unique:users,name',
        'email'    => 'required|string|email|max:255|unique:users,email',
        'password' => 'required|string|min:6|confirmed',
    ]);

    User::create([
        'name'     => $request->name,  // dari form
        'email'    => $request->email,
        'password' => Hash::make($request->password),
        'role'     => 'user', // default untuk kecamatan/dinas
    ]);

    return redirect()->route('admin.users')->with('success', 'User berhasil ditambahkan!');
}



  

    // Laporan
    public function laporan()
    {
        $laporans = Laporan::with('user')->latest()->get();
        return view('admin.laporan', compact('laporans'));
    }
public function index()
    {
        // Jika ingin menampilkan data user ke dashboard admin
        $users = User::all();
        return view('admin.users', compact('users'));
    }
      
    // Daftar user
public function users()
{
    $users = User::all();
    return view('admin.users', compact('users'));
}


// Form edit user
public function editUser($id)
{
    $user = User::findOrFail($id);
    return view('admin.edit_user', compact('user'));
}

// Update user
public function updateUser(Request $request, $id)
{
    $user = User::findOrFail($id);

    $request->validate([
        'name' => 'required|string|max:255|unique:users,name,'.$id,
        'email'    => 'required|email|unique:users,email,'.$id,
        'role'     => 'required|in:admin,user',
    ]);

    $user->update([
        'name' => $request->name,
        'email'    => $request->email,
        'role'     => $request->role,
    ]);

    return redirect()->route('admin.users')->with('success', 'User berhasil diperbarui!');
}

// Hapus user
public function destroyUser($id)
{ 
    $user = User::findOrFail($id);
    $user->delete();

    return redirect()->route('admin.users')->with('success', 'User berhasil dihapus!');
}


}
