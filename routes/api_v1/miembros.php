<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\MiembroController;

Route::middleware('auth:sanctum')->group(function () {
    // Exportación de miembros (debe ir ANTES del apiResource para evitar conflictos)
    Route::get('miembros/exportar', [MiembroController::class, 'exportar'])
        ->name('api.v1.miembros.exportar');
    
    // CRUD de miembros
    Route::apiResource('miembros', MiembroController::class);
});
