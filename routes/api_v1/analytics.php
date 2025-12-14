<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AnalyticsController;

// API con autenticación Sanctum (para apps externas)
Route::prefix('analytics')->middleware(['auth:sanctum'])->group(function () {
    Route::post('/predict', [AnalyticsController::class, 'predict']);
});

// API con sesión web (para el frontend Blade)
Route::prefix('analytics')->middleware(['web', 'auth'])->group(function () {
    Route::post('/predict-web', [AnalyticsController::class, 'predict'])->name('analytics.predict.web');
    Route::post('/snapshot', [AnalyticsController::class, 'generateSnapshot'])->name('analytics.snapshot');
    Route::get('/critical-stats', [AnalyticsController::class, 'getCriticalStats'])->name('analytics.stats');
    Route::get('/citizen/{id}/details', [AnalyticsController::class, 'getCitizenDetails'])->name('analytics.citizen.details');
});
