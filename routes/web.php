<?php

use Illuminate\Support\Facades\Route;

// Only catch non-API, non-sanctum routes
Route::get('/{any?}', function () {
    return view('welcome');
})->where('any', '.*')->where('any', '^(?!api|sanctum).*$');
