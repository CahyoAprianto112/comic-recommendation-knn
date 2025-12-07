<?php

namespace App\Services;

use App\Models\Komik;
use Illuminate\Support\Collection;

class KomikRekomendasiService
{
    /**
     * Mendapatkan rekomendasi komik berdasarkan KNN Euclidean Distance
     * 
     * @param Komik $komik
     * @param int $limit
     * @return Collection
     */
    public function getRecommendations(Komik $komik, int $limit = 5): Collection
    {
        // Ambil semua komik kecuali komik yang sedang dilihat
        $allKomik = Komik::where('id', '!=', $komik->id)->get();

        // Hitung jarak euclidean untuk setiap komik
        $distances = $allKomik->map(function ($otherKomik) use ($komik) {
            $distance = $this->calculateEuclideanDistance($komik, $otherKomik);

            return [
                'komik' => $otherKomik,
                'distance' => $distance
            ];
        });

        // Urutkan berdasarkan jarak terkecil (paling mirip) dan ambil sesuai limit
        return $distances
            ->sortBy('distance')
            ->take($limit)
            ->pluck('komik');
    }

    /**
     * Menghitung Euclidean Distance antara dua komik
     * 
     * @param Komik $komik1
     * @param Komik $komik2
     * @return float
     */
    private function calculateEuclideanDistance(Komik $komik1, Komik $komik2): float
    {
        // 1. Hitung similarity rating (normalisasi ke 0-1)
        $ratingDiff = abs(($komik1->rating ?? 0) - ($komik2->rating ?? 0)) / 10;

        // 2. Hitung similarity peringkat (normalisasi berdasarkan max peringkat)
        $maxRank = 1000; // Asumsi peringkat maksimal
        $rankDiff = abs(($komik1->peringkat ?? $maxRank) - ($komik2->peringkat ?? $maxRank)) / $maxRank;

        // 3. Hitung similarity genre menggunakan Jaccard Similarity
        $genreSimilarity = $this->calculateGenreSimilarity($komik1->genre, $komik2->genre);
        $genreDiff = 1 - $genreSimilarity;

        // 4. Hitung similarity jenis (exact match)
        $jenisDiff = ($komik1->jenis === $komik2->jenis) ? 0 : 1;

        // 5. Hitung similarity author menggunakan Jaccard Similarity
        $authorSimilarity = $this->calculateAuthorSimilarity($komik1->author, $komik2->author);
        $authorDiff = 1 - $authorSimilarity;

        // 6. Bobot untuk setiap faktor (total = 1)
        $weights = [
            'rating' => 0.25,
            'peringkat' => 0.20,
            'genre' => 0.30,
            'jenis' => 0.15,
            'author' => 0.10
        ];

        // 7. Hitung Euclidean Distance dengan bobot
        $distance = sqrt(
            pow($ratingDiff * $weights['rating'], 2) +
            pow($rankDiff * $weights['peringkat'], 2) +
            pow($genreDiff * $weights['genre'], 2) +
            pow($jenisDiff * $weights['jenis'], 2) +
            pow($authorDiff * $weights['author'], 2)
        );

        return $distance;
    }

    /**
     * Menghitung kemiripan genre menggunakan Jaccard Similarity
     * 
     * @param array|null $genres1
     * @param array|null $genres2
     * @return float
     */
    private function calculateGenreSimilarity(?array $genres1, ?array $genres2): float
    {
        if (empty($genres1) || empty($genres2)) {
            return 0;
        }

        $genres1 = collect($genres1)->map('strtolower');
        $genres2 = collect($genres2)->map('strtolower');

        $intersection = $genres1->intersect($genres2)->count();
        $union = $genres1->merge($genres2)->unique()->count();

        return $union > 0 ? $intersection / $union : 0;
    }

    /**
     * Menghitung kemiripan author menggunakan Jaccard Similarity
     * 
     * @param array|null $authors1
     * @param array|null $authors2
     * @return float
     */
    private function calculateAuthorSimilarity(?array $authors1, ?array $authors2): float
    {
        if (empty($authors1) || empty($authors2)) {
            return 0;
        }

        $authors1 = collect($authors1)->map('strtolower');
        $authors2 = collect($authors2)->map('strtolower');

        $intersection = $authors1->intersect($authors2)->count();
        $union = $authors1->merge($authors2)->unique()->count();

        return $union > 0 ? $intersection / $union : 0;
    }

    /**
     * Mendapatkan statistik rekomendasi untuk debugging
     * 
     * @param Komik $komik
     * @param Collection $recommendations
     * @return array
     */
    public function getRecommendationStats(Komik $komik, Collection $recommendations): array
    {
        return $recommendations->map(function ($recommendedKomik) use ($komik) {
            return [
                'title' => $recommendedKomik->title,
                'distance' => $this->calculateEuclideanDistance($komik, $recommendedKomik),
                'genre_similarity' => $this->calculateGenreSimilarity($komik->genre, $recommendedKomik->genre),
                'author_similarity' => $this->calculateAuthorSimilarity($komik->author, $recommendedKomik->author),
                'rating_diff' => abs(($komik->rating ?? 0) - ($recommendedKomik->rating ?? 0)),
                '$jenisDiff' => $komik->jenis === $recommendedKomik->jenis
            ];
        })->toArray();
    }

}