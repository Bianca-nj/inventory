<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\RestockController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\AuthController;

Route::middleware('auth:sanctum')->group(function () {
// ── PRODUCTS ──
    Route::apiResource('products', ProductController::class);

// ── SALES ──
    Route::apiResource('sales', SaleController::class)->except(['destroy']);
    Route::post('sales/{id}/reverse', [SaleController::class, 'reverse']);

// ── RESTOCKS ──
    Route::apiResource('restocks', RestockController::class);

// ── EXPENSES ──
    Route::apiResource('expenses', ExpenseController::class);

// ── REPORTS ──
    Route::get('reports', [ReportController::class, 'index']);
    Route::get('reports/{id}', [ReportController::class, 'show']);
    Route::get('reports/date/{date}', [ReportController::class, 'getByDate']);
    Route::post('reports/generate', [ReportController::class, 'generate']);
});

// ── AUTH ──
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);
        Route::get('me', [AuthController::class, 'me']);
    });

