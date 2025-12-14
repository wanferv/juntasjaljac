<?php

use App\Http\Controllers\Api\V1\ValidationController;
use Illuminate\Support\Facades\Route;

/**
 * Rutas API v1 - Validación de Identidad RENEC
 * Prefix: /api/v1
 */

// Rutas de validación RENEC
Route::prefix('validation')->group(function () {
    
    // Información del proveedor
    Route::get('/provider', [ValidationController::class, 'getProviderInfo'])
        ->name('api.v1.validation.provider');
    
    // Estadísticas de validación
    Route::get('/stats', [ValidationController::class, 'getValidationStats'])
        ->name('api.v1.validation.stats');
    
    // Validación de ciudadano individual
    Route::post('/ciudadanos/{id}', [ValidationController::class, 'validateCiudadano'])
        ->name('api.v1.validation.ciudadano.validate');
    
    // Estado de validación de un ciudadano
    Route::get('/ciudadanos/{id}/status', [ValidationController::class, 'getValidationStatus'])
        ->name('api.v1.validation.ciudadano.status');
    
    // Validación en lote
    Route::post('/batch', [ValidationController::class, 'validateBatch'])
        ->name('api.v1.validation.batch');
});
