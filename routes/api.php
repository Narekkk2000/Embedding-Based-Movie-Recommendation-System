<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Ai\AiController;

Route::get('/phpinfo', function () {
    phpinfo();
    die();
});

Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
});

//Route::post('/ai/chat', [AiController::class, 'process']);


// Protected routes (require authentication)
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [AuthController::class, 'user']);
    Route::post('/ai/chat', [AiController::class, 'chat']);
    Route::post('/ai/upload', [AiController::class, 'upload']);
});

