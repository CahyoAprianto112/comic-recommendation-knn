<?php

namespace App\Http\Controllers;

use GuzzleHttp\Client;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class DaftarKomikController extends Controller
{
    public function __invoke(Request $request)
    {
        $client = new Client();
        $url = "http://127.0.0.1:8000/api/komik"; // API endpoint

        $response = $client->request('GET', $url);
        $content = $response->getBody()->getContents();
        $contentArray = json_decode($content, true);

        // Ambil data komik
        $komiks = collect($contentArray['data']);  // Convert to collection

        // Pagination
        $perPage = 12;  // Jumlah data per halaman
        $currentPage = $request->get('page', 1);  // Halaman saat ini
        $paginatedKomiks = new LengthAwarePaginator(
            $komiks->forPage($currentPage, $perPage),  // Ambil data sesuai halaman
            $komiks->count(),  // Total data
            $perPage,  // Jumlah per halaman
            $currentPage,  // Halaman saat ini
            ['path' => $request->url(), 'query' => $request->query()]  // Path untuk pagination
        );

        // Kirim data ke view
        return view('daftar-komik', compact('paginatedKomiks'));
    }
}