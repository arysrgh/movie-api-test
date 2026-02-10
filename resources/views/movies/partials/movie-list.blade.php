@foreach($movies['Search'] ?? [] as $movie)
<div class="col-md-3 mb-3">
    <img src="{{ $movie['Poster'] }}" class="img-fluid">

    <h6>{{ $movie['Title'] }} ({{ $movie['Year'] }})</h6>

    <button
        class="btn btn-sm btn-primary add-favorite"
        data-id="{{ $movie['imdbID'] }}"
        data-title="{{ $movie['Title'] }}"
        data-year="{{ $movie['Year'] }}"
        data-poster="{{ $movie['Poster'] }}"
    >
        Add Favorite
    </button>
</div>
@endforeach
