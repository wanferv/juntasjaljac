<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\JuntaController;
use App\Http\Controllers\Api\V1\LocalidadController;

/*
|--------------------------------------------------------------------------
| API Routes - Gestión de Juntas (JAC/JAL)
|--------------------------------------------------------------------------
|
| Rutas para la gestión de Juntas de Acción Comunal (JAC) y
| Juntas Administradoras Locales (JAL) en la API versión 1
| Todas las rutas están protegidas por autenticación Sanctum
|
*/

Route::middleware(['web', 'auth'])->group(function () {
    
    // ========== JUNTAS ==========
    Route::prefix('juntas')->group(function () {
        
        // Rutas específicas PRIMERO (antes del apiResource)
        
        // Obtener estadísticas de juntas
        Route::get('estadisticas', [JuntaController::class, 'estadisticas'])
             ->name('juntas.estadisticas')
             ->middleware('permission:juntas.ver');
        
        // Cambiar el estado de una junta
        Route::patch('{id}/estado', [JuntaController::class, 'cambiarEstado'])
             ->name('juntas.cambiar.estado')
             ->middleware('permission:juntas.editar');
        
        // Exportar juntas
        Route::get('exportar', [JuntaController::class, 'exportar'])
             ->name('juntas.exportar')
             ->middleware('permission:juntas.ver');
    });
    
    // Resource completo para juntas
    Route::apiResource('juntas', JuntaController::class)
         ->names([
             'index' => 'juntas.index',
             'store' => 'juntas.store',
             'show' => 'juntas.show',
             'update' => 'juntas.update',
             'destroy' => 'juntas.destroy',
         ]);
    
    // ========== LOCALIDADES ==========
    
    // Resource completo para localidades
    Route::apiResource('localidades', LocalidadController::class)
         ->names([
             'index' => 'localidades.index',
             'store' => 'localidades.store',
             'show' => 'localidades.show',
             'update' => 'localidades.update',
             'destroy' => 'localidades.destroy',
         ]);
});
