<?php

namespace App\Http\Controllers;

use App\Models\DataLatih;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;

class TrainingController extends Controller
{
    public function index()
    {
        // kamu bisa buat view: resources/views/admin/training/index.blade.php
        return view('admin.training.index');
    }

    public function upload(Request $request)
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

        // Baca header
        $header = fgetcsv($handle);
        if (!$header) {
            fclose($handle);
            return back()->with('error', 'CSV kosong / format tidak valid.');
        }

        // Normalisasi header -> lowercase
        $header = array_map(fn($h) => strtolower(trim($h)), $header);

        // Asumsi minimal kolom:
        // - teks laporan: "text", "teks", "keterangan", "laporan"
        // - label prioritas: "kategori", "prioritas", "label"
        $idxText = $this->findHeaderIndex($header, ['text', 'teks', 'keterangan', 'laporan']);
        $idxLabel = $this->findHeaderIndex($header, ['kategori', 'prioritas', 'label']);

        if ($idxText === null || $idxLabel === null) {
            fclose($handle);
            return back()->with('error', 'CSV harus punya kolom teks laporan & label prioritas (mis. "text" dan "kategori").');
        }

        $inserted = 0;
        $skipped  = 0;

        while (($row = fgetcsv($handle)) !== false) {
            $text  = isset($row[$idxText]) ? trim($row[$idxText]) : '';
            $label = isset($row[$idxLabel]) ? trim($row[$idxLabel]) : '';

            if ($text === '' || $label === '') {
                $skipped++;
                continue;
            }

            // Simpan ke DB data_latih (dataset upload dianggap benar)
            try {
                DataLatih::create([
                    'id_laporans'       => null,
                    'id_users'          => null,
                    'teks_laporan'      => $text,
                    'teks_bersih'       => null, // bisa diisi saat preprocessing training
                    'prediksi_prioritas'=> null,
                    'label_prioritas'   => $label,
                    'label_kode'        => null, // optional
                    'status_verifikasi' => 'terverifikasi',
                    'catatan'           => 'upload_csv',
                ]);

                $inserted++;
            } catch (\Throwable $e) {
                Log::warning('Gagal insert data_latih dari CSV: ' . $e->getMessage());
                $skipped++;
            }
        }

        fclose($handle);

        return back()->with('success', "Upload selesai. Inserted: {$inserted}, Skipped: {$skipped}. Silakan retrain model.");
    }

    public function train()
    {
        // Jalankan command training (yang nanti kamu ubah: training dari DB data_latih)
        try {
            Artisan::call('ml:train-prioritas');
            return back()->with('success', 'Training model berhasil dijalankan.');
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
        return null;
    }
}
