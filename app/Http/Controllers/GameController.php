<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\Http\Request;

class GameController extends Controller
{
    // Menampilkan daftar game
    public function index()
    {
        $games = Game::all(); 
        return view('games.index', compact('games'));
    }

    // Menyimpan game baru
    public function store(Request $request)
    {
        Game::create($request->all());
        return redirect()->route('games.index');
    }
}
