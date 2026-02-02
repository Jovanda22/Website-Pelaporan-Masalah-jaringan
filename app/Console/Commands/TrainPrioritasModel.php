<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class TrainPrioritasModel extends Command
{
    protected $signature = 'ml:train-prioritas {--file=storage/app/datasets/dataset_prioritas.csv}';
    protected $description = 'Train Multinomial Naive Bayes model from CSV dataset.';

    public function handle(): int
    {
        $fileOpt = (string) $this->option('file');
        $csvPath = $this->normalizePath($fileOpt);

        if (!file_exists($csvPath)) {
            $this->error("File tidak ditemukan: {$csvPath}");
            return self::FAILURE;
        }

        [$rows, $meta] = $this->readCsvAssoc($csvPath);

        if (count($rows) < 5) {
            $this->error("Data terlalu sedikit / CSV tidak terbaca.");
            $this->warn("Info: delimiter={$meta['delimiter']} header=" . implode(' | ', $meta['header']));
            return self::FAILURE;
        }

        // Kolom yang kita butuhkan
        // CSV kamu: Nama Pelapor;Daerah;Text Laporan;Kategori;Tanggal;Jam
        $colText = 'Text Laporan';
        $colKat  = 'Kategori';

        $labels = ['Sangat Krisis', 'Tinggi', 'Sedang', 'Rendah'];
        $alpha  = 1.0;

        $classDocCounts  = array_fill_keys($labels, 0);
        $classWordCounts = [];
        $classTotalWords = array_fill_keys($labels, 0);
        $vocab = [];

        foreach ($labels as $l) {
            $classWordCounts[$l] = [];
        }

        $n = 0;

        foreach ($rows as $r) {
            $text = trim((string)($r[$colText] ?? ''));
            $kat  = trim((string)($r[$colKat]  ?? ''));

            $label = $this->mapKategoriToLabel($kat);
            if (!$label || $text === '') continue;

            $tokens = $this->tokenize($text);
            if (empty($tokens)) continue;

            $classDocCounts[$label]++;
            $n++;

            foreach ($tokens as $w) {
                $vocab[$w] = true;
                $classWordCounts[$label][$w] = ($classWordCounts[$label][$w] ?? 0) + 1;
                $classTotalWords[$label]++;
            }
        }

        if ($n === 0) {
            $this->error("Tidak ada data yang bisa dipakai (cek kolom Text Laporan & Kategori).");
            $this->warn("Info: delimiter={$meta['delimiter']} header=" . implode(' | ', $meta['header']));
            return self::FAILURE;
        }

        // priors
        $classPriors = [];
        foreach ($labels as $l) {
            $p = $classDocCounts[$l] / $n;
            $classPriors[$l] = ($p > 0) ? $p : 1e-9; // cegah log(0)
        }

        // versi model max 20 char (karena kolom model_version kamu varchar(20))
        $modelVersion = 'nb_' . date('ymdHis'); // contoh: nb_260110153025 (14-15 char)

        $model = [
            'model_version' => $modelVersion,
            'trained_at' => date('c'),
            'alpha' => $alpha,
            'labels' => $labels,
            'vocab_size' => count($vocab),
            'class_doc_counts' => $classDocCounts,
            'class_priors' => $classPriors,
            'class_total_words' => $classTotalWords,
            'word_counts' => $classWordCounts,
            'csv_meta' => $meta,
        ];

        Storage::disk('local')->put(
            'ml/prioritas_nb_model.json',
            json_encode($model, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );

        $this->info("✅ Training selesai. Sampel dipakai: {$n}");
        $this->info("✅ Model tersimpan: storage/app/ml/prioritas_nb_model.json");
        $this->info("✅ Vocab size: " . count($vocab));
        $this->info("✅ Version: " . $modelVersion);
        $this->line("ℹ️ CSV delimiter terdeteksi: {$meta['delimiter']}");

        return self::SUCCESS;
    }

    private function normalizePath(string $path): string
    {
        if (str_starts_with($path, 'storage/')) {
            return base_path($path);
        }
        return $path;
    }

    /**
     * Baca CSV jadi array of associative rows berbasis header.
     * - Auto-detect delimiter: ; atau ,
     * - Buang header kosong akibat ";;;"" di belakang
     * - Potong row agar jumlah kolom sama dengan header
     *
     * @return array{0: array<int, array<string, string>>, 1: array{delimiter:string, header:array<int,string>}}
     */
    private function readCsvAssoc(string $file): array
    {
        $rows = [];
        $meta = ['delimiter' => ',', 'header' => []];

        $h = fopen($file, 'r');
        if ($h === false) return [$rows, $meta];

        // ambil baris pertama utk deteksi delimiter
        $firstLine = fgets($h);
        if ($firstLine === false) {
            fclose($h);
            return [$rows, $meta];
        }

        $delim = (substr_count($firstLine, ';') >= substr_count($firstLine, ',')) ? ';' : ',';
        $meta['delimiter'] = $delim;

        // parse header dari firstLine
        $header = str_getcsv($firstLine, $delim);
        $header = array_map('trim', $header);
        $header = array_values(array_filter($header, fn($v) => $v !== '')); // buang header kosong (karena ;; di belakang)
        $meta['header'] = $header;

        if (count($header) < 2) {
            fclose($h);
            return [$rows, $meta];
        }

        // baca baris berikutnya
        while (($data = fgetcsv($h, 0, $delim)) !== false) {
            // buang baris kosong
            if (count($data) <= 1) continue;

            // trim & potong agar sama dengan header
            $data = array_map(fn($v) => is_string($v) ? trim($v) : (string)$v, $data);
            $data = array_slice($data, 0, count($header));

            if (count($data) < count($header)) continue;

            $rows[] = array_combine($header, $data);
        }

        fclose($h);

        return [$rows, $meta];
    }

    private function mapKategoriToLabel(string $kat): ?string
    {
        $kat = trim($kat);
        if ($kat === '') return null;

        // angka 1..4
        if (is_numeric($kat)) {
            return match ((int)$kat) {
                1 => 'Sangat Krisis',
                2 => 'Tinggi',
                3 => 'Sedang',
                4 => 'Rendah',
                default => null
            };
        }

        // tulisan
        $k = mb_strtolower($kat, 'UTF-8');
        return match (true) {
            str_contains($k, 'krisis') => 'Sangat Krisis',
            str_contains($k, 'tinggi') => 'Tinggi',
            str_contains($k, 'sedang') => 'Sedang',
            str_contains($k, 'rendah') => 'Rendah',
            default => null
        };
    }

    private function tokenize(string $text): array
    {
        $text = mb_strtolower($text, 'UTF-8');
        $text = preg_replace('/[^a-z0-9\s]+/u', ' ', $text);
        $text = preg_replace('/\s+/u', ' ', $text);
        $text = trim($text);

        if ($text === '') return [];

        $words = preg_split('/\s+/u', $text);

        $stop = array_flip([
            'yang','dan','di','ke','dari','untuk','dengan','pada','ini','itu','saya','kami','mohon',
            'ibu','bapak','tolong','pak','bu','kec','kantor','camat','hari','jam','lagi','masih',
            'agar','bisa','tidak','udah','sudah','minta','ya'
        ]);

        $out = [];
        foreach ($words as $w) {
            $w = trim($w);
            if ($w === '' || mb_strlen($w, 'UTF-8') < 2) continue;
            if (isset($stop[$w])) continue;
            $out[] = $w;
        }
        return $out;
    }
}
