<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PlaylistController;
Route::get('/', function () {
    return view('welcome');
});

Route::resource('playlist', PlaylistController::class);

