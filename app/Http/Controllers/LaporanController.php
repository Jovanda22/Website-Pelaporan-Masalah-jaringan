<?php

namespace App\Http\Controllers;

use App\Mail\LaporanBaru;
use App\Models\Laporan;
use App\Models\Notification;
use App\Models\User;
use App\Models\DataLatih;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class LaporanController extends Controller
{
    public function index()
    {
        $laporans = Laporan::where('id_users', Auth::id())->latest()->get();
        return view('laporan.index', compact('laporans'));
    }

    public function create()
    {
        return view('laporan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'keterangan' => 'required|string',
            'lampiran'   => 'nullable|image|mimes:jpeg,png|max:5120',
        ]);

        // Upload lampiran
        $lampiranPath = null;
        if ($request->hasFile('lampiran')) {
            $lampiranPath = $request->file('lampiran')->store('lampiran', 'public');
        }

        // Prediksi label saja (tanpa evaluasi)
        $prioritasPrediksi = null;
        try {
            $clf = app(\App\Services\PrioritasClassifier::class);
            $pred = $clf->predict($validated['keterangan']);
            $prioritasPrediksi = $pred['label'] ?? null;
        } catch (\Throwable $e) {
            Log::warning('Prediksi prioritas gagal: ' . $e->getMessage());
        }

        // ✅ mapping sesuai permintaan: 4-3-2-1
        $labelToKode = [
            'Sangat Krisis' => 4,
            'Tinggi'        => 3,
            'Sedang'        => 2,
            'Rendah'        => 1,
        ];

        $kodePred = ($prioritasPrediksi && isset($labelToKode[$prioritasPrediksi]))
            ? $labelToKode[$prioritasPrediksi]
            : null;

        // Simpan laporan (sesuai DB)
        $laporan = Laporan::create([
            'id_users'                => Auth::id(),
            'keterangan'              => $validated['keterangan'],
            'lampiran'                => $lampiranPath,
            'status'                  => 'Dilaporkan',
            'prioritas_prediksi'      => $prioritasPrediksi,
            'prioritas_prediksi_kode' => $kodePred,
        ]);

        // Simpan sebagai data uji ke data_latih (menunggu verifikasi admin)
        try {
            DataLatih::create([
                'id_laporans'        => $laporan->id_laporans,
                'id_users'           => Auth::id(),
                'teks_laporan'       => $validated['keterangan'],
                'teks_bersih'        => null,
                'prediksi_prioritas' => $prioritasPrediksi,
                'prediksi_kode'      => $kodePred,
                'label_prioritas'    => null,
                'label_kode'         => null,
                'status_verifikasi'  => 'menunggu_verifikasi',
                'catatan'            => 'laporan_user',
            ]);
        } catch (\Throwable $e) {
            Log::warning('Gagal simpan data uji ke data_latih: ' . $e->getMessage());
        }

        // Email admin (optional)
        $adminEmails = array_filter(array_map('trim', explode(',', env('ADMIN_EMAILS', ''))));
        if (!empty($adminEmails)) {
            try {
                Mail::to($adminEmails)->send(new LaporanBaru($laporan));
            } catch (\Throwable $e) {
                Log::warning('Kirim email admin gagal: ' . $e->getMessage());
            }
        }

        // Notifikasi admin (sesuai DB notifications)
        $adminIds = User::where('role', 'admin')->pluck('id_users');
        foreach ($adminIds as $adminId) {
            Notification::create([
                'id_users'    => $adminId,
                'id_laporans' => $laporan->id_laporans,
                'pesan'       => 'Laporan baru dari ' . Auth::user()->name
                    . ($prioritasPrediksi ? " | Prioritas: {$prioritasPrediksi}" : ''),
                'is_read'     => false,
            ]);
        }

        return redirect()->route('laporan.index')->with('success', 'Laporan berhasil dikirim!');
    }

    public function show(Laporan $laporan)
    {
        $laporan->load('user');

        if (Auth::user()->role !== 'admin' && $laporan->id_users !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses.');
        }

        return view('laporan.show', compact('laporan'));
    }

    public function batalkan(Laporan $laporan)
    {
        if ($laporan->id_users !== Auth::id()) {
            return back()->with('error', 'Anda tidak memiliki izin untuk membatalkan laporan ini.');
        }

        if ($laporan->status !== 'Dilaporkan') {
            return back()->with('error', 'Laporan ini tidak bisa dibatalkan.');
        }

        $laporan->update(['status' => 'Dibatalkan']);

        return back()->with('success', 'Laporan berhasil dibatalkan.');
    }
}
