<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function store(Request $request)
    {
        $favorites = session()->get('favorites', []);

        $favorites[$request->imdb_id] = [
            'imdb_id' => $request->imdb_id,
            'title'   => $request->title,
            'year'    => $request->year,
            'poster'  => $request->poster,
        ];

        session()->put('favorites', $favorites);

        // 🔴 JANGAN json
        return redirect()->back()->with('success', 'Movie added to favorites');
    }

    public function index()
    {
        $favorites = session()->get('favorites', []);
        return view('favorites.index', compact('favorites'));
    }

    public function destroy($imdbID)
    {
        $favorites = session()->get('favorites', []);
        unset($favorites[$imdbID]);

        session()->put('favorites', $favorites);

        return redirect()->back()->with('success', 'Movie removed from favorites');
    }
}
