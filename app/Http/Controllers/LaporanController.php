<?php

namespace App\Http\Controllers;

use App\Mail\LaporanBaru;
use App\Models\Laporan;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Services\PrioritasClassifier;
use Illuminate\Support\Facades\Log;



class LaporanController extends Controller
{
    // List laporan milik user
    public function index()
    {
        $laporans = Laporan::where('user_id', Auth::id())->latest()->get();
        return view('laporan.index', compact('laporans'));
    }

    // Form create laporan
    public function create()
    {
        return view('laporan.create');
    }

    // Simpan laporan (schema baru)
    public function store(Request $request)
{
    $validated = $request->validate([
        'keterangan' => 'required|string',
        'lampiran'   => 'nullable|image|mimes:jpeg,png|max:5120',
    ]);

    // 1) Upload lampiran (opsional)
    $lampiranPath = null;
    if ($request->hasFile('lampiran')) {
        $lampiranPath = $request->file('lampiran')->store('lampiran', 'public');
    }

    // 2) Prediksi prioritas (Naive Bayes)
    $prioritasPrediksi = null;
    $scorePrediksi     = null;
    $modelVersion      = null;
    $predictedAt       = null;

    try {
        /** @var \App\Services\PrioritasClassifier $clf */
        $clf = app(\App\Services\PrioritasClassifier::class);

        $pred = $clf->predict($validated['keterangan']); // ['label','score','model_version', ...]
        $prioritasPrediksi = $pred['label'] ?? null;
        $scorePrediksi     = $pred['score'] ?? null;
        $modelVersion      = $pred['model_version'] ?? null;

        // kalau berhasil prediksi (punya label), set predicted_at
        if (!empty($prioritasPrediksi)) {
            $predictedAt = now();
        }
    } catch (\Throwable $e) {
        \Illuminate\Support\Facades\Log::warning('Prediksi prioritas gagal: ' . $e->getMessage());
        // biarkan null, laporan tetap tersimpan
    }

    // 3) Simpan laporan
    $laporan = Laporan::create([
        'user_id'           => Auth::id(),
        'keterangan'        => $validated['keterangan'],
        'lampiran'          => $lampiranPath,
        'status'            => 'Dilaporkan',

        // hasil prediksi
        'prioritas_prediksi'=> $prioritasPrediksi,
        'score_prediksi'    => $scorePrediksi,
        'model_version'     => $modelVersion,
        'predicted_at'      => $predictedAt,
    ]);

    // 4) Kirim email ke admin (kalau ENV ada)
    $adminEmails = array_filter(array_map('trim', explode(',', env('ADMIN_EMAILS', ''))));
    if (!empty($adminEmails)) {
        try {
            Mail::to($adminEmails)->send(new LaporanBaru($laporan));
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Kirim email admin gagal: ' . $e->getMessage());
        }
    }

    // 5) Buat notifikasi untuk semua admin
    $adminIds = User::where('role', 'admin')->pluck('id');
    foreach ($adminIds as $adminId) {
        Notification::create([
            'user_id'    => $adminId,
            'laporan_id' => $laporan->id,
            'pesan'      => 'Laporan baru dari ' . Auth::user()->name
                          . ($prioritasPrediksi ? " | Prioritas: {$prioritasPrediksi}" : ''),
            'is_read'    => false,
        ]);
    }

    return redirect()->route('laporan.index')->with('success', 'Laporan berhasil dikirim!');
}



    // Detail laporan (route model binding)
    public function show(Laporan $laporan)
    {
        $laporan->load('user');

        // user hanya boleh lihat laporan sendiri, admin boleh lihat semua
        if (Auth::user()->role !== 'admin' && $laporan->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses.');
        }

        return view('laporan.show', compact('laporan'));
    }

    // Batalkan laporan (route model binding)
    public function batalkan(Laporan $laporan)
    {
        if ($laporan->user_id !== Auth::id()) {
            return back()->with('error', 'Anda tidak memiliki izin untuk membatalkan laporan ini.');
        }

        if ($laporan->status !== 'Dilaporkan') {
            return back()->with('error', 'Laporan ini tidak bisa dibatalkan.');
        }

        $laporan->update(['status' => 'Dibatalkan']);

        return back()->with('success', 'Laporan berhasil dibatalkan.');
    }
}
