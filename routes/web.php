<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SpotifyController;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/auth/spotify', [SpotifyController::class, 'redirect']);
Route::get('/auth/spotify/callback', [SpotifyController::class, 'callback']);