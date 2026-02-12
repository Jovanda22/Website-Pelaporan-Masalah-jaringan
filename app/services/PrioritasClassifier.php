<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;

class PrioritasClassifier
{
    private array $model;

    public function __construct()
    {
        $path = 'ml/prioritas_nb_model.json';

        if (!Storage::disk('local')->exists($path)) {
            throw new \RuntimeException("Model belum ada. Jalankan: php artisan ml:train-prioritas --source=db");
        }

        $json  = Storage::disk('local')->get($path);
        $model = json_decode($json, true);

        if (!is_array($model) || empty($model['labels']) || empty($model['class_term_prob']) || empty($model['tfidf']['idf'])) {
            throw new \RuntimeException("Model rusak / format tidak valid: {$path}");
        }

        $this->model = $model;
    }

    public function predict(string $text): array
    {
        $labels   = $this->model['labels'];
        $priors   = $this->model['class_priors'] ?? [];
        $termProb = $this->model['class_term_prob'] ?? [];
        $idf      = $this->model['tfidf']['idf'] ?? [];

        $tokens = $this->tokenize($text);
        if (empty($tokens)) {
            return [
                'label' => null,
                'score' => null,
                'probs' => [],
                'model_version' => $this->model['model_version'] ?? null,
            ];
        }

        // TF dokumen
        $tf = [];
        foreach ($tokens as $t) {
            $tf[$t] = ($tf[$t] ?? 0) + 1;
        }

        // TF-IDF dokumen sesuai skripsi: tf * idf, idf = log(D/df)
        // (Term yang tidak ada di idf/vocab model di-skip)
        $tfidf = [];
        foreach ($tf as $term => $count) {
            if (!isset($idf[$term])) continue;
            $w = (float)$count * (float)$idf[$term];
            if ($w != 0.0) $tfidf[$term] = $w;
        }

        if (empty($tfidf)) {
            return [
                'label' => null,
                'score' => null,
                'probs' => [],
                'model_version' => $this->model['model_version'] ?? null,
            ];
        }

        // Skor NB:
        // log P(C) + sum( tfidf(t,d) * log P(t|C) )
        $logScores = [];
        foreach ($labels as $c) {
            $prior = (float)($priors[$c] ?? 1e-9);
            $logp  = log(max(1e-12, $prior));

            $ptable = $termProb[$c] ?? [];

            foreach ($tfidf as $term => $w) {
                $p = (float)($ptable[$term] ?? 1e-12);
                $logp += $w * log(max(1e-12, $p));
            }

            $logScores[$c] = $logp;
        }

        // Softmax -> probabilitas
        $maxLog = max($logScores);
        $expScores = [];
        $sum = 0.0;

        foreach ($logScores as $c => $ls) {
            $exp = exp($ls - $maxLog);
            $expScores[$c] = $exp;
            $sum += $exp;
        }

        $probs = [];
        foreach ($expScores as $c => $exp) {
            $probs[$c] = ($sum > 0) ? ($exp / $sum) : 0.0;
        }

        arsort($probs);
        $bestLabel = array_key_first($probs);
        $bestScore = $probs[$bestLabel] ?? 0.0;

        return [
            'label' => $bestLabel,
            'score' => $bestScore,
            'probs' => $probs,
            'model_version' => $this->model['model_version'] ?? null,
        ];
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
