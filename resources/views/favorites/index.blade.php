@extends('layouts.app')

@section('title', __('app.menu_favorites').' | '.__('app.app_name'))

@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <div>
            <div class="fw-bold fs-5">❤️ {{ __('app.menu_favorites') }}</div>
            <div class="text-muted small">{{ __('app.app_name') }}</div>
        </div>
    </div>

    <div class="row g-3">
        @forelse($favorites as $movie)
            <div class="col-6 col-md-4 col-lg-3">
                <div class="card movie-card h-100 border-0 shadow-sm">
                    <img src="{{ $movie['poster'] }}" class="card-img-top movie-poster" alt="{{ $movie['title'] }}">

                    <div class="card-body d-flex flex-column">
                        <div class="fw-semibold mb-1">{{ $movie['title'] }}</div>
                        <div class="text-muted small mb-3">{{ $movie['year'] }}</div>

                        <form method="POST" action="{{ route('favorites.destroy', $movie['imdb_id']) }}" class="mt-auto">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm w-100">
                                {{ __('app.remove_favorite') }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <p class="text-center text-muted mb-0">{{ __('app.no_favorites') }}</p>
            </div>
        @endforelse
    </div>
@endsection
