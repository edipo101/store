<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Anime;

class AnimeController extends Controller
{
    public function index(){
        $animes = Anime::limit(20)->get();
        return view('anime_grid', compact('animes'));
    }
}
