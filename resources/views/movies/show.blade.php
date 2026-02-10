@extends('layouts.app')

@section('title', $movie['Title'].' | '.__('app.app_name'))

@section('content')
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
        <a href="{{ route('movies.index') }}" class="btn btn-outline-secondary btn-sm">
            ← {{ __('app.back_to_movies') }}
        </a>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm" style="border-radius: 16px; overflow: hidden;">
                <img src="{{ $movie['Poster'] }}" class="img-fluid" alt="{{ $movie['Title'] }}">
            </div>
        </div>

        <div class="col-md-8">
            <div class="fw-bold fs-3 mb-1">{{ $movie['Title'] }}</div>
            <div class="text-muted mb-3">{{ $movie['Year'] }}</div>

            <div class="row g-2 mb-3">
                <div class="col-12 col-lg-6"><span class="text-muted">Director:</span> <span class="fw-semibold">{{ $movie['Director'] }}</span></div>
                <div class="col-12 col-lg-6"><span class="text-muted">Actors:</span> <span class="fw-semibold">{{ $movie['Actors'] }}</span></div>
                <div class="col-12 col-lg-6"><span class="text-muted">Genre:</span> <span class="fw-semibold">{{ $movie['Genre'] }}</span></div>
                <div class="col-12 col-lg-6"><span class="text-muted">Runtime:</span> <span class="fw-semibold">{{ $movie['Runtime'] }}</span></div>
                <div class="col-12 col-lg-6"><span class="text-muted">IMDB:</span> <span class="fw-semibold">{{ $movie['imdbRating'] }}</span></div>
            </div>

            <div class="mb-3">
                <div class="fw-semibold mb-1">Plot</div>
                <div class="text-muted">{{ $movie['Plot'] }}</div>
            </div>

            <form method="POST" action="{{ route('favorites.store') }}" class="mt-3">
                @csrf
                <input type="hidden" name="imdb_id" value="{{ $movie['imdbID'] }}">
                <input type="hidden" name="title" value="{{ $movie['Title'] }}">
                <input type="hidden" name="year" value="{{ $movie['Year'] }}">
                <input type="hidden" name="poster" value="{{ $movie['Poster'] }}">

                @if(isset($favorites[$movie['imdbID']]))
                    <button class="btn btn-secondary" disabled>
                        ✔ {{ __('app.already_favorite') }}
                    </button>
                @else
                    <button class="btn btn-outline-danger fw-semibold">
                        ❤️ {{ __('app.add_favorite') }}
                    </button>
                @endif
            </form>
        </div>
    </div>
@endsection
