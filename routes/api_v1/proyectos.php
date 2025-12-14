<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\ProyectoApiController;

// Rutas públicas (sin autenticación)
Route::prefix('proyectos')->group(function () {
    Route::get('/publicos', [ProyectoApiController::class, 'publicos']);
    Route::get('/publicos/{id}', [ProyectoApiController::class, 'showPublico']);
    Route::get('/publicos/{id}/estadisticas', [ProyectoApiController::class, 'estadisticas']);
});

// Rutas privadas (con autenticación Sanctum)
Route::middleware('auth:sanctum')->prefix('proyectos')->group(function () {
    Route::get('/', [ProyectoApiController::class, 'index']);
    Route::post('/', [ProyectoApiController::class, 'store']);
    Route::get('/{id}', [ProyectoApiController::class, 'show']);
    Route::put('/{id}', [ProyectoApiController::class, 'update']);
    Route::delete('/{id}', [ProyectoApiController::class, 'destroy']);
    
    Route::post('/{id}/comentarios', [ProyectoApiController::class, 'agregarComentario']);
    Route::post('/{id}/calificar', [ProyectoApiController::class, 'calificar']);
    Route::post('/{id}/documentos', [ProyectoApiController::class, 'subirDocumento']);
    Route::put('/{id}/estado', [ProyectoApiController::class, 'cambiarEstado']);
    Route::put('/{id}/avance', [ProyectoApiController::class, 'actualizarAvance']);
});
