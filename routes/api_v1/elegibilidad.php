<?php

use App\Http\Controllers\Api\V1\ElegibilidadController;
use Illuminate\Support\Facades\Route;

Route::prefix('postulaciones')->group(function () {
    // Validación automática de requerimientos
    Route::post('{id}/validar-requerimientos', [ElegibilidadController::class, 'validarRequerimientos'])
        ->name('postulaciones.validar-requerimientos');

    // Consultar estado de requerimientos
    Route::get('{id}/estado-requerimientos', [ElegibilidadController::class, 'estadoRequerimientos'])
        ->name('postulaciones.estado-requerimientos');
});

Route::prefix('postulacion-requerimientos')->group(function () {
    // Verificación manual de requerimiento individual
    Route::put('{id}/verificar', [ElegibilidadController::class, 'verificarManual'])
        ->name('postulacion-requerimientos.verificar');
});
