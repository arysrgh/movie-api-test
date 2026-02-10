<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\OmdbService;

class MovieController extends Controller
{
    protected $omdb;

    public function __construct(OmdbService $omdb)
    {
        $this->omdb = $omdb;
    }

    public function index(Request $request)
    {
        $keyword = $request->get('s', 'batman');

        $movies = $this->omdb->search([
            's' => $keyword,
            'page' => 1
        ]);

        $favorites = session()->get('favorites', []);

        return view('movies.index', compact('movies', 'favorites', 'keyword'));
    }

    public function show($imdbID)
    {
        $movie = $this->omdb->detail($imdbID);
        $favorites = session()->get('favorites', []);

        return view('movies.show', compact('movie', 'favorites'));
    }
}
