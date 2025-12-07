<?php

namespace App\Http\Controllers;

use App\Models\Komik;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request, TrendingController $trendingCtrl, PopulerController $populerCtrl)
    {
        // Trending
        $showAllTrending = $request->has('show_all_trending');
        $trendingLimit = $showAllTrending ? 12 : 6;
        $trending = Komik::orderBy('pengunjung', 'desc')
            ->take($trendingLimit)
            ->get();

        // Populer
        $showAllPopuler = $request->has('show_all_populer');
        $populerLimit = $showAllPopuler ? 8 : 4;
        $populer = Komik::whereBetween('peringkat', [1, 9])
            ->orderBy('peringkat', 'asc')
            ->take($populerLimit)
            ->get();

        // Data untuk PDF button (semua komik populer tanpa limit)
        $komiksPopuler = Komik::whereBetween('peringkat', [1, 9])
            ->orderBy('peringkat', 'asc')
            ->get();

        return view('home', compact('trending', 'populer', 'showAllTrending', 'showAllPopuler', 'komiksPopuler'));
    }
}