<?php

Route::get('/', function () {
    return redirect('/login');
});

/* ========= AUTH ========= */
Route::get('/login', 'AuthController@showLogin')->name('login');
Route::post('/login', 'AuthController@login');

// TAMBAHKAN NAME DI SINI 👇
Route::get('/logout', 'AuthController@logout')->name('logout');

/* ========= LANGUAGE ========= */
Route::get('/lang/{lang}', function ($lang) {
    if (in_array($lang, ['en', 'id'])) {
        session(['locale' => $lang]);
    }

    return redirect()->back();
})->name('lang.switch');

/* ========= PROTECTED ========= */
Route::group(['middleware' => 'auth.custom'], function () {
    Route::get('/movies', 'MovieController@index')->name('movies.index');
    Route::get('/movies/{imdbID}', 'MovieController@show')->name('movies.show');

    Route::get('/favorites', 'FavoriteController@index')->name('favorites.index');
    Route::post('/favorites', 'FavoriteController@store')->name('favorites.store');
    Route::delete('/favorites/{imdbID}', 'FavoriteController@destroy')->name('favorites.destroy');
});
