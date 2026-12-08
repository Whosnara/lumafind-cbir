<?php

namespace App\Services;

use Exception;
use Illuminate\Support\Facades\Http;

class CbirService
{
    /**
     * Mengirim gambar ke server Python dan menerima 512 fitur.
     */
    public function extractFeatures(string $filePath, string $fileName): array
    {
        $url = config('services.cbir.url') . '/extract';

        // Kirim file dengan nama field "image", sesuai dengan API Flask
        $response = Http::timeout(30)
            ->attach('image', file_get_contents($filePath), $fileName)
            ->post($url);

        if ($response->failed()) {
            throw new Exception(
                'Server Python menolak gambar: ' . $response->json('message')
            );
        }

        $features = $response->json('features');

        if (! is_array($features) || count($features) !== 512) {
            throw new Exception('Jumlah fitur dari Python tidak sama dengan 512.');
        }

        return $features;
    }
    /**
     * Menghitung Cosine Similarity antara dua vektor fitur.
     * Skor mendekati 1 berarti semakin mirip.
     */
    public function cosineSimilarity(array $a, array $b): float
    {
        $dotProduct = 0;
        $normA = 0;
        $normB = 0;

        foreach ($a as $i => $nilaiA) {
            $nilaiB = $b[$i] ?? 0;

            $dotProduct += $nilaiA * $nilaiB;
            $normA += $nilaiA * $nilaiA;
            $normB += $nilaiB * $nilaiB;
        }

        if ($normA == 0 || $normB == 0) {
            return 0;
        }

        return $dotProduct / (sqrt($normA) * sqrt($normB));
    }
}