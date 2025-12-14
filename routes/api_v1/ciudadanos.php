<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\CiudadanoController;

/*
|--------------------------------------------------------------------------
| API Routes - Ciudadanos
|--------------------------------------------------------------------------
|
| Rutas para la gestión de ciudadanos en la API versión 1
| Todas las rutas están protegidas por autenticación Sanctum
|
*/

Route::middleware(['auth:sanctum'])->group(function () {
    
    // Rutas específicas PRIMERO (antes del apiResource)
    Route::prefix('ciudadanos')->group(function () {
        
     // Ruta de estadísticas eliminada
        
        // Activar un ciudadano
        Route::patch('{id}/activate', [CiudadanoController::class, 'activate'])
             ->name('ciudadanos.activate')
             ->middleware('can:ciudadanos_update');
        
        // Verificar si existe un ciudadano por identificación
        Route::get('check-exists', [CiudadanoController::class, 'checkExists'])
             ->name('ciudadanos.check.exists');
        
        // Buscar ciudadanos (para agregar a hogar)
        Route::get('buscar', [CiudadanoController::class, 'buscar'])
             ->name('ciudadanos.buscar')
             ->middleware('can:ciudadanos_view');
        
        // Obtener ciudadanos sin hogar (para crear nuevos hogares)
        Route::get('sin-hogar', [CiudadanoController::class, 'sinHogar'])
             ->name('ciudadanos.sin.hogar')
             ->middleware('can:ciudadanos_view');
        
        // Buscar ciudadano por número de identificación (para postulaciones)
        Route::get('buscar-por-identificacion', [CiudadanoController::class, 'buscarPorIdentificacion'])
             ->name('ciudadanos.buscar.identificacion');
        
        // Buscar por identificación
        Route::get('search/identificacion', [CiudadanoController::class, 'searchByIdentificacion'])
             ->name('ciudadanos.search.identificacion')
             ->middleware('can:ciudadanos_view');
        
        // Buscar por ubicación geográfica
        Route::get('search/location', [CiudadanoController::class, 'searchByLocation'])
             ->name('ciudadanos.search.location')
             ->middleware('can:ciudadanos_view');
        
        // Exportar ciudadanos (Excel, CSV, PDF) - Sin middleware adicional, solo auth:sanctum del grupo
        Route::get('export', [CiudadanoController::class, 'export'])
             ->name('ciudadanos.export');
    });
    
    // Rutas RESTful para ciudadanos (DESPUÉS de las rutas específicas)
    Route::apiResource('ciudadanos', CiudadanoController::class);
});