<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Komik;
use App\Services\KomikRekomendasiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class KomikController extends Controller
{
    protected $recommendationService;

    public function __construct(KomikRekomendasiService $recommendationService)
    {
        $this->recommendationService = $recommendationService;
    }

    // Menampilkan data komik
    public function index()
    {
        $komik = Komik::all();
        return response()->json([
            'status' => 'true',
            'message' => 'Data berhasil ditampilkan',
            'data' => $komik
        ], 200);
    }

    // rekomendasi komik
    public function getRecommendations(string $slug, Request $request)
{
    $komik = Komik::where('slug', $slug)->firstOrFail();
    $limit = $request->get('limit', 5);
    
    $recommendations = $this->recommendationService->getRecommendations($komik, $limit);
    
    return response()->json([
        'status' => 'success',
        'data' => [
            'original_komik' => [
                'id' => $komik->id,
                'title' => $komik->title,
                'slug' => $komik->slug
            ],
            'recommendations' => $recommendations->map(function ($rec) {
                return [
                    'id' => $rec->id,
                    'title' => $rec->title,
                    'slug' => $rec->slug,
                    'rating' => $rec->rating,
                    'genre' => $rec->genre,
                    'jenis' => $rec->jenis,
                    'img' => $rec->img,
                    'author' => $rec->author
                ];
            }),
            'stats' => $request->has('stats') ? 
                $this->recommendationService->getRecommendationStats($komik, $recommendations) : 
                null
        ]
    ]);
}


    // Menampilkan data komik populer
    public function populer()
    {
        $komikPopuler = Komik::whereBetween('peringkat', [1, 10])
            ->orderBy('peringkat', 'asc')
            ->get();

        return response()->json([
            'status' => true,
            'message' => 'Data berhasil ditampilkan',
            'data' => $komikPopuler
        ], 200);
    }

    // Menyimpan data komik
    public function store(Request $request)
    {
        // validasi inputan
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'author' => 'required|array',
            'artist' => 'required|array',
            'rating' => 'required|numeric|min:0|max:10',
            'jenis' => 'required|string|max:255',
            'penanda_buku' => 'required|integer|min:0',
            'genre' => 'required|array',
            'peringkat' => 'required|integer|min:0',
            'chapter' => 'required|numeric|min:0',
            'pengunjung' => 'required|string|max:255',
            'img' => 'required|url|max:255',
            'url' => 'required|url|max:255',
            'sinopsis' => 'required|string'
        ]);

        // jika validasi gagal
        if ($validator->fails()) {
            return response()->json([
                'status' => 'false',
                'message' => 'validasi error',
                'errors' => $validator->errors()
            ], 422);
        }
        // jika validasi berhasil simpan ke database
        $komik = Komik::create($request->all());
        return response()->json([
            'status' => 'true',
            'message' => 'Data berhasil ditambahkan',
            'data' => $komik
        ], 201);
    }

    // Menampilkan data komik berdasarkan ID
    public function show(string $id)
    {
        $komik = Komik::findOrFail($id);
        return response()->json([
            'status' => 'true',
            'message' => 'Data berhasil ditemukan',
            'data' => $komik
        ], 200);
    }

    // Mengupdate data komik berdasarkan ID
    public function update(Request $request, string $id)
    {
        // validasi inputan
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'author' => 'required|array',
            'artist' => 'required|array',
            'rating' => 'required|numeric|min:0|max:10',
            'jenis' => 'required|string|max:255',
            'penanda_buku' => 'required|integer|min:0',
            'genre' => 'required|array',
            'peringkat' => 'required|integer|min:0',
            'chapter' => 'required|integer|min:0',
            'pengunjung' => 'required|string|max:255',
            'img' => 'required|url|max:255',
            'url' => 'required|url|max:255',
            'sinopsis' => 'required|string'
        ]);

        // jika validasi gagal
        if ($validator->fails()) {
            return response()->json([
                'status' => 'false',
                'message' => 'validasi error',
                'errors' => $validator->errors()
            ], 422);
        }
        // jika validasi berhasil simpan ke database
        $komik = Komik::findOrFail($id);
        $komik->update($request->all());
        return response()->json([
            'status' => 'true',
            'message' => 'Data berhasil diupdate',
            'data' => $komik
        ], 200);
    }

    // Menghapus data komik berdasarkan ID
    public function destroy(string $id)
    {
        $komik = Komik::findOrFail($id);
        $komik->delete();
        return response()->json([
            'status' => 'true',
            'message' => 'Data berhasil dihapus'
        ], 204);
    }
}