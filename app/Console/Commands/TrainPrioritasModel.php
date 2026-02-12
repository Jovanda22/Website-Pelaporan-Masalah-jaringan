<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class TrainPrioritasModel extends Command
{
    protected $signature = 'ml:train-prioritas
        {--source=csv : Sumber data: csv atau db}
        {--file=storage/app/datasets/dataset_prioritas.csv : Path CSV jika source=csv}';

    protected $description = 'Train TF-IDF (IDF=log(D/df)) + Multinomial Naive Bayes (count-based likelihood)';

    public function handle(): int
    {
        $source = strtolower((string) $this->option('source'));

        if ($source === 'db') {
            return $this->trainFromDb();
        }

        // default: csv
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

        // CSV: Text Laporan + Kategori
        $colText = 'Text Laporan';
        $colKat  = 'Kategori';

        $docs = [];
        foreach ($rows as $r) {
            $text = trim((string)($r[$colText] ?? ''));
            $kat  = trim((string)($r[$colKat]  ?? ''));

            $label = $this->mapKategoriToLabel($kat);
            if (!$label || $text === '') continue;

            $clean = $this->preprocess($text);
            if ($clean === '') continue;

            $docs[] = [
                'text_raw'   => $text,
                'text_clean' => $clean,
                'label'      => $label,
            ];
        }

        if (count($docs) < 5) {
            $this->error("Tidak cukup data valid dari CSV untuk training.");
            return self::FAILURE;
        }

        return $this->trainTfidfNb_CountLikelihood($docs, [
            'source'   => 'csv',
            'csv_meta' => $meta,
        ]);
    }

    private function trainFromDb(): int
    {
        $rows = DB::table('data_latih')
            ->select('id_data_latih', 'teks_laporan', 'label_prioritas')
            ->where('status_verifikasi', 'terverifikasi')
            ->whereNotNull('label_prioritas')
            ->orderBy('id_data_latih', 'asc')
            ->get();

        if ($rows->count() < 5) {
            $this->error("Data terverifikasi di data_latih terlalu sedikit untuk training. Minimal 5 baris.");
            return self::FAILURE;
        }

        $docs = [];
        $updatedClean = 0;

        foreach ($rows as $r) {
            $text  = trim((string)($r->teks_laporan ?? ''));
            $label = trim((string)($r->label_prioritas ?? ''));

            $label = $this->mapKategoriToLabel($label);
            if ($text === '' || !$label) continue;

            $clean = $this->preprocess($text);
            if ($clean === '') continue;

            DB::table('data_latih')
                ->where('id_data_latih', $r->id_data_latih)
                ->update(['teks_bersih' => $clean]);

            $updatedClean++;

            $docs[] = [
                'text_raw'   => $text,
                'text_clean' => $clean,
                'label'      => $label,
            ];
        }

        if (count($docs) < 5) {
            $this->error("Tidak cukup data valid dari DB setelah preprocessing.");
            return self::FAILURE;
        }

        $this->info("✅ DB source dipakai. Baris terverifikasi: {$rows->count()}, yang dipakai training: " . count($docs));
        $this->info("✅ teks_bersih di-update: {$updatedClean}");

        return $this->trainTfidfNb_CountLikelihood($docs, [
            'source' => 'db',
        ]);
    }

    /**
     * Sesuai skripsi:
     * - TF-IDF: W(d,t)=tf(d,t)*idf(t)
     * - IDF: log(D/df)
     * - Naive Bayes likelihood (Multinomial): P(t|C)=(count(t,C)+1)/(totalWords(C)+V)
     *
     * Catatan:
     * - TF-IDF tetap dihitung & disimpan (representasi fitur).
     * - Likelihood dihitung murni dari COUNT token per kelas sesuai rumus (2.3).
     * - Saat prediksi nanti kita boleh membobot log-likelihood dengan TF-IDF dokumen (agar “fitur TF-IDF” benar-benar dipakai).
     */
    private function trainTfidfNb_CountLikelihood(array $docs, array $extraMeta = []): int
    {
        $labels = ['Sangat Krisis', 'Tinggi', 'Sedang', 'Rendah'];
        $alpha  = 1.0; // +1 (Laplace) sesuai rumus (2.3)

        $D = count($docs);
        if ($D < 1) {
            $this->error("Tidak ada dokumen untuk training.");
            return self::FAILURE;
        }

        // ============ 1) Bangun TF per dokumen + DF + vocab ============
        $df = [];        // term => document frequency
        $vocab = [];     // term => true
        $docTf = [];     // i => [term=>count]

        foreach ($docs as $i => $d) {
            $tokens = preg_split('/\s+/u', trim($d['text_clean']));
            $tf = [];
            foreach ($tokens as $t) {
                $t = trim($t);
                if ($t === '') continue;
                $tf[$t] = ($tf[$t] ?? 0) + 1;
                $vocab[$t] = true;
            }
            $docTf[$i] = $tf;

            // DF dihitung dari term unik per dokumen
            foreach (array_keys($tf) as $t) {
                $df[$t] = ($df[$t] ?? 0) + 1;
            }
        }

        $vocabList = array_keys($vocab);
        sort($vocabList);
        $V = count($vocabList);

        if ($V === 0) {
            $this->error("Vocab kosong. Preprocessing menghasilkan tidak ada token.");
            return self::FAILURE;
        }

        // ============ 2) Hitung IDF sesuai skripsi: log(D/df) ============
        $idf = [];
        foreach ($vocabList as $t) {
            $dft = (int)($df[$t] ?? 0);
            // hindari div0 (secara teori dft>=1 karena term ada di vocab)
            $idf[$t] = log($D / max(1, $dft));
        }

        // ============ 3) Hitung TF-IDF per dokumen (disimpan untuk representasi fitur) ============
        // (Kita tidak menyimpan semua vektor per dokumen ke JSON biar file tidak besar,
        //  tapi kita simpan idf + vocab, dan prediksi menghitung tfidf secara on-the-fly.)
        // tfidf(d,t) = tf(d,t)*idf(t)

        // ============ 4) Priors sesuai skripsi: P(C)=Nc/D ============
        $classDocCounts = array_fill_keys($labels, 0);
        foreach ($docs as $d) {
            $classDocCounts[$d['label']] = ($classDocCounts[$d['label']] ?? 0) + 1;
        }

        $classPriors = [];
        foreach ($labels as $c) {
            $p = ($classDocCounts[$c] ?? 0) / $D;
            $classPriors[$c] = ($p > 0) ? $p : 1e-9;
        }

        // ============ 5) Likelihood count-based sesuai rumus (2.3) ============
        // count(t,C) dan totalWords(C)
        $classWordCounts = [];
        $classTotalWords = array_fill_keys($labels, 0);

        foreach ($labels as $c) $classWordCounts[$c] = [];

        foreach ($docs as $i => $d) {
            $c = $d['label'];
            $tf = $docTf[$i];

            foreach ($tf as $term => $count) {
                $classWordCounts[$c][$term] = ($classWordCounts[$c][$term] ?? 0) + (int)$count;
                $classTotalWords[$c] += (int)$count;
            }
        }

        // P(term|class)
        $classTermProb = [];
        foreach ($labels as $c) {
            $classTermProb[$c] = [];
            $den = ($classTotalWords[$c] + ($alpha * $V)); // totalWords(C)+V (karena alpha=1)

            foreach ($vocabList as $t) {
                $num = (int)($classWordCounts[$c][$t] ?? 0) + $alpha; // count + 1
                $classTermProb[$c][$t] = $num / max(1e-12, $den);
            }
        }

        // versi model max 20 char aman
        $modelVersion = 'tfidf_nb_' . date('ymdHis');

        $model = [
            'model_version' => $modelVersion,
            'trained_at'    => date('c'),
            'source'        => $extraMeta['source'] ?? 'unknown',

            // TF-IDF info (untuk feature)
            'tfidf' => [
                'D'     => $D,
                'V'     => $V,
                'vocab' => $vocabList,
                'idf'   => $idf,  // idf=log(D/df)
            ],

            // Naive Bayes params
            'alpha'            => $alpha,
            'labels'           => $labels,
            'class_doc_counts' => $classDocCounts,
            'class_priors'     => $classPriors,
            'class_total_words'=> $classTotalWords,
            'class_term_prob'  => $classTermProb,

            // meta tambahan
            'meta' => $extraMeta,
        ];

        Storage::disk('local')->put(
            'ml/prioritas_nb_model.json',
            json_encode($model, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );

        $this->info("✅ Training selesai (TF-IDF + Multinomial NB). Docs: {$D}");
        $this->info("✅ Model tersimpan: storage/app/ml/prioritas_nb_model.json");
        $this->info("✅ Vocab size (V): {$V}");
        $this->info("✅ Version: {$modelVersion}");
        $this->info("✅ Source: " . ($extraMeta['source'] ?? 'unknown'));

        return self::SUCCESS;
    }

    private function preprocess(string $text): string
    {
        $tokens = $this->tokenize($text);
        return implode(' ', $tokens);
    }

    private function normalizePath(string $path): string
    {
        if (str_starts_with($path, 'storage/')) {
            return base_path($path);
        }
        return $path;
    }

    private function readCsvAssoc(string $file): array
    {
        $rows = [];
        $meta = ['delimiter' => ',', 'header' => []];

        $h = fopen($file, 'r');
        if ($h === false) return [$rows, $meta];

        $firstLine = fgets($h);
        if ($firstLine === false) {
            fclose($h);
            return [$rows, $meta];
        }

        $delim = (substr_count($firstLine, ';') >= substr_count($firstLine, ',')) ? ';' : ',';
        $meta['delimiter'] = $delim;

        $header = str_getcsv($firstLine, $delim);
        $header = array_map('trim', $header);
        $header = array_values(array_filter($header, fn($v) => $v !== ''));
        $meta['header'] = $header;

        if (count($header) < 2) {
            fclose($h);
            return [$rows, $meta];
        }

        while (($data = fgetcsv($h, 0, $delim)) !== false) {
            if (count($data) <= 1) continue;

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

        if (is_numeric($kat)) {
            // angka 1..4 (CSV lama kamu)
            return match ((int)$kat) {
                1 => 'Sangat Krisis',
                2 => 'Tinggi',
                3 => 'Sedang',
                4 => 'Rendah',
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
