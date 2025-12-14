<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\SolicitudComunitariaController;

/*
|--------------------------------------------------------------------------
| API Routes - Solicitudes Comunitarias
|--------------------------------------------------------------------------
*/

Route::prefix('solicitudes')->middleware(['auth:sanctum'])->group(function () {
    
    // Catálogo unificado
    Route::get('/catalogo', [SolicitudComunitariaController::class, 'catalogo']);
    
    // Juntas disponibles según permisos
    Route::get('/juntas-disponibles', [SolicitudComunitariaController::class, 'juntasDisponibles']);
    
    // Estadísticas
    Route::get('/estadisticas', [SolicitudComunitariaController::class, 'estadisticas']);
    
    // Exportaciones (deben estar antes de rutas dinámicas con {id})
    Route::get('/export/excel', [SolicitudComunitariaController::class, 'exportarExcel'])->name('solicitudes.export.excel');
    Route::get('/export/pdf', [SolicitudComunitariaController::class, 'exportarPdf'])->name('solicitudes.export.pdf');
    
    // CRUD básico
    Route::get('/', [SolicitudComunitariaController::class, 'index']);
    Route::post('/', [SolicitudComunitariaController::class, 'store']);
    Route::get('/{id}', [SolicitudComunitariaController::class, 'show']);
    Route::put('/{id}', [SolicitudComunitariaController::class, 'update']);
    Route::delete('/{id}', [SolicitudComunitariaController::class, 'destroy']);
    
    // Acciones especiales
    Route::post('/{id}/cambiar-estado', [SolicitudComunitariaController::class, 'cambiarEstado']);
    Route::post('/{id}/asignar', [SolicitudComunitariaController::class, 'asignar']);
    Route::post('/{id}/calificar', [SolicitudComunitariaController::class, 'calificar']);
    
    // Seguimientos
    Route::get('/{id}/seguimientos', [SolicitudComunitariaController::class, 'obtenerSeguimientos']);
    Route::post('/{id}/seguimientos', [SolicitudComunitariaController::class, 'agregarSeguimiento']);
});
