<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\SaleController;
use App\Http\Controllers\Api\StatsController;
use Illuminate\Support\Facades\Route;

// Publik: login untuk memperoleh Bearer token.
Route::post('/auth/login', [AuthController::class, 'login'])->name('api.login');

Route::middleware('api.token')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/auth/logout', [AuthController::class, 'logout']);

    Route::get('/stats', [StatsController::class, 'index']);

    Route::apiResource('products', ProductController::class);

    Route::get('/sales', [SaleController::class, 'index']);
    Route::post('/sales', [SaleController::class, 'store']);
    Route::get('/sales/{sale}', [SaleController::class, 'show']);
});
