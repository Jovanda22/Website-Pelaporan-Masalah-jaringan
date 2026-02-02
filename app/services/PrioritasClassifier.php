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
            throw new \RuntimeException("Model belum ada. Jalankan: php artisan ml:train-prioritas");
        }

        $json = Storage::disk('local')->get($path);
        $model = json_decode($json, true);

        if (!is_array($model) || empty($model['labels']) || empty($model['word_counts'])) {
            throw new \RuntimeException("Model rusak / format tidak valid: {$path}");
        }

        $this->model = $model;
    }

    public function predict(string $text): array
    {
        $labels = $this->model['labels'];
        $alpha  = (float)($this->model['alpha'] ?? 1.0);
        $vocabSize = (int)($this->model['vocab_size'] ?? 0);

        $tokens = $this->tokenize($text);
        if (empty($tokens)) {
            // fallback kalau teks kosong / cuma stopword
            return [
                'label' => null,
                'score' => null,
                'probs' => [],
                'model_version' => $this->model['model_version'] ?? null,
            ];
        }

        // hitung log-prob untuk tiap kelas
        $logScores = [];
        foreach ($labels as $label) {
            $prior = (float)($this->model['class_priors'][$label] ?? 1e-9);
            $logp  = log($prior);

            $totalWords = (int)($this->model['class_total_words'][$label] ?? 0);
            $wordCounts = $this->model['word_counts'][$label] ?? [];

            foreach ($tokens as $w) {
                $countW = (int)($wordCounts[$w] ?? 0);
                $probW  = ($countW + $alpha) / max(1, ($totalWords + $alpha * max(1, $vocabSize)));
                $logp  += log($probW);
            }

            $logScores[$label] = $logp;
        }

        // ubah ke probabilitas (softmax)
        $maxLog = max($logScores);
        $expScores = [];
        $sum = 0.0;
        foreach ($logScores as $label => $ls) {
            $exp = exp($ls - $maxLog);
            $expScores[$label] = $exp;
            $sum += $exp;
        }

        $probs = [];
        foreach ($expScores as $label => $exp) {
            $probs[$label] = $sum > 0 ? $exp / $sum : 0;
        }

        arsort($probs);
        $bestLabel = array_key_first($probs);
        $bestScore = $probs[$bestLabel] ?? 0;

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
            if ($w === '' || strlen($w) < 2) continue;
            if (isset($stop[$w])) continue;
            $out[] = $w;
        }
        return $out;
    }
}
