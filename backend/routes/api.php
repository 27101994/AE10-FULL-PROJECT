<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\HistoryController;
use App\Http\Controllers\Api\VelocityController;
use App\Http\Controllers\Api\PelletController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Public Authentication Routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected Routes
Route::middleware('auth:sanctum')->group(function () {
    // User
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // History / Shooting Sessions
    Route::get('/history', [HistoryController::class, 'index']);
    Route::post('/history', [HistoryController::class, 'store']);

    // Velocity Tests
    Route::get('/velocity', [VelocityController::class, 'index']);
    Route::post('/velocity', [VelocityController::class, 'store']);

    // Pellet Tests
    Route::get('/pellet', [PelletController::class, 'index']);
    Route::post('/pellet', [PelletController::class, 'store']);
});
