<?php

namespace App\Http\Controllers;

use App\Models\Komik;
use App\Services\KomikRekomendasiService;
use GuzzleHttp\Client;
use Illuminate\Http\Request;

class KomikController extends Controller
{
    protected $recommendationService;

    public function __construct(KomikRekomendasiService $recommendationService)
    {
        $this->recommendationService = $recommendationService;
    }

    public function index(Request $request)
    {
        $client = new Client();
        $url = "http://127.0.0.1:8000/api/komik";

        // Ambil semua komik dari API
        $response = $client->request('GET', $url);
        $content = $response->getBody()->getContents();
        $contentArray = json_decode($content, true);
        $data = $contentArray['data'];

        return view('home', compact('data'));
    }

    // Search Komik
    public function search(Request $request)
    {
        $query = trim($request->get('q'));

        if (empty($query)) {
            if ($request->ajax()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Query pencarian tidak boleh kosong',
                    'data' => []
                ]);
            }

            return redirect()->route('home')->with('error', 'Query pencarian tidak boleh kosong');
        }

        try {
            // Pisahkan query menjadi kata-kata individual
            $keywords = preg_split('/\s+/', $query);

            $komiks = Komik::query();

            // Prioritas 1: Pencarian di judul (exact match atau kata per kata)
            $komiks->where(function ($q) use ($keywords) {
                foreach ($keywords as $keyword) {
                    $q->orWhere('title', 'LIKE', '%' . $keyword . '%');
                }
            });

            // Prioritas 2: Pencarian di genre (exact match)
            $komiks->orWhere(function ($q) use ($keywords) {
                foreach ($keywords as $keyword) {
                    $q->orWhereJsonContains('genre', $keyword);
                }
            });

            // Prioritas 3: Pencarian di author (exact match)
            $komiks->orWhere(function ($q) use ($keywords) {
                foreach ($keywords as $keyword) {
                    $q->orWhereJsonContains('author', $keyword);
                }
            });

            // Prioritas 4: Pencarian di sinopsis (hanya untuk query panjang)
            if (str_word_count($query) > 2) {
                $komiks->orWhere('sinopsis', 'LIKE', '%' . $query . '%');
            }

            $results = $komiks->orderByRaw(
                // Beri bobot lebih tinggi untuk hasil yang match di judul
                "CASE 
                WHEN title LIKE ? THEN 1 
                WHEN JSON_CONTAINS(genre, ?) THEN 2 
                WHEN JSON_CONTAINS(author, ?) THEN 3 
                ELSE 4 
            END ASC",
                ["%{$query}%", json_encode($query), json_encode($query)]
            )
                ->limit(10)
                ->get();

            // Format hasil untuk AJAX
            if ($request->ajax()) {
                return response()->json([
                    'status' => 'success',
                    'data' => $results->map(function ($komik) {
                        return [
                            'id' => $komik->id,
                            'judul' => $komik->title,
                            'slug' => $komik->slug,
                            'gambar' => $komik->img,
                            'genre' => is_array($komik->genre) ? implode(', ', $komik->genre) : $komik->genre,
                            'pengarang' => is_array($komik->author) ? implode(', ', $komik->author) : $komik->author,
                            'peringkat' => $komik->peringkat ?? $komik->rating,
                            'jenis' => $komik->jenis,
                            'url' => route('komik.show', $komik->slug),
                            'match_score' => $komik->match_score ?? null // Jika ingin menambahkan scoring
                        ];
                    })
                ]);
            }

            return view('search.results', compact('results', 'query'));
        } catch (\Exception $e) {
            logger()->error('Search error: ' . $e->getMessage());

            if ($request->ajax()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Terjadi kesalahan saat mencari komik',
                    'data' => []
                ], 500);
            }

            return redirect()->route('home')->with('error', 'Terjadi kesalahan saat mencari komik');
        }
    }


    public function show(string $slug, Request $request)
    {
        // Cari komik berdasarkan slug
        $komik = Komik::where('slug', $slug)->firstOrFail();
        // Dapatkan rekomendasi komik serupa menggunakan KNN
        $recommendations = $this->recommendationService->getRecommendations($komik, 5);

        // Untuk debugging (optional) - bisa dihapus di production
        $debug = $request->has('debug') ?
            $this->recommendationService->getRecommendationStats($komik, $recommendations) :
            null;

        return view('komik.show', compact('komik', 'recommendations', 'debug'));
    }
}