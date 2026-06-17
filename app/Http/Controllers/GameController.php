<?php

namespace App\Http\Controllers;

use App\Models\Game;

class GameController extends Controller
{
    public function show($slug)
    {
        $game = Game::where('slug', $slug)
            ->with('services')
            ->firstOrFail();

        return view('games.show', compact('game'));
    }
}