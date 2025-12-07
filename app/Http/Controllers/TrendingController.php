<?php

namespace App\Http\Controllers;

use App\Models\Komik;
use Illuminate\Http\Request;

class TrendingController extends Controller
{
    public function getTrending($limit = 6)
    {
        return Komik::orderBy('pengunjung', 'desc')
            ->take($limit)
            ->get();
    }
}