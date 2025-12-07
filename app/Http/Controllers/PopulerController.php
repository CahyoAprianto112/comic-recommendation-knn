<?php

namespace App\Http\Controllers;

use App\Models\Komik;
use Illuminate\Http\Request;

class PopulerController extends Controller
{
    public function getPopuler($limit = 4)
    {
        return Komik::whereBetween('peringkat', [1, 9])
            ->orderBy('peringkat', 'asc')
            ->take($limit)
            ->get();
    }
}