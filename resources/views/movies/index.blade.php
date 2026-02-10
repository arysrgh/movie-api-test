@extends('layouts.app')

@section('title', __('app.menu_movies').' | '.__('app.app_name'))

@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <div>
            <div class="fw-bold fs-5">{{ __('app.menu_movies') }}</div>
            <div class="text-muted small">OMDb Search</div>
        </div>
    </div>

    <!-- SEARCH -->
    <form class="row g-2 mb-4" method="GET" action="{{ route('movies.index') }}">
        <div class="col-md-10">
            <input
                type="text"
                name="s"
                value="{{ $keyword }}"
                class="form-control form-control-lg"
                placeholder="{{ __('app.search_placeholder') }}"
            >
        </div>
        <div class="col-md-2 d-grid">
            <button class="btn btn-primary btn-lg fw-semibold">{{ __('app.search_button') }}</button>
        </div>
    </form>

    <!-- MOVIE LIST -->
    <div class="row g-3">
        @if(!empty($movies))
            @foreach($movies as $movie)
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="card movie-card h-100 border-0 shadow-sm">
                        <a href="{{ route('movies.show', $movie['imdbID']) }}">
                            <img
                                src="{{ $movie['Poster'] }}"
                                class="card-img-top movie-poster"
                                alt="{{ $movie['Title'] }}"
                            >
                        </a>

                        <div class="card-body d-flex flex-column">
                            <div class="fw-semibold mb-1">
                                <a
                                    href="{{ route('movies.show', $movie['imdbID']) }}"
                                    class="text-decoration-none text-dark"
                                >
                                    {{ $movie['Title'] }}
                                </a>
                            </div>

                            <div class="text-muted small mb-3">{{ $movie['Year'] }}</div>

                            <!-- FAVORITE -->
                            <form method="POST" action="{{ route('favorites.store') }}" class="mt-auto">
                                @csrf
                                <input type="hidden" name="imdb_id" value="{{ $movie['imdbID'] }}">
                                <input type="hidden" name="title" value="{{ $movie['Title'] }}">
                                <input type="hidden" name="year" value="{{ $movie['Year'] }}">
                                <input type="hidden" name="poster" value="{{ $movie['Poster'] }}">

                                @if(isset($favorites[$movie['imdbID']]))
                                    <button class="btn btn-secondary btn-sm w-100" disabled>
                                        ✔ {{ __('app.favorited') }}
                                    </button>
                                @else
                                    <button class="btn btn-outline-danger btn-sm w-100">
                                        ❤️ {{ __('app.add_favorite') }}
                                    </button>
                                @endif
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        @else
            <div class="col-12">
                <p class="text-center text-muted mb-0">{{ __('app.no_movies') }}</p>
            </div>
        @endif
    </div>
@endsection
