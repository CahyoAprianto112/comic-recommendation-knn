<?php

use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\KomikController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// API Routes
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::resource('/komik', KomikController::class);

// Public routes
Route::post('/v1/register', [AuthApiController::class, 'register']);
Route::post('/v1/login', [AuthApiController::class, 'login']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/v1/logout', [AuthApiController::class, 'logout']);
    Route::get('/v1/profile', [AuthApiController::class, 'profile']);
});