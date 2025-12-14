<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\Portal\SolicitudPublicaApiController;

/*
|--------------------------------------------------------------------------
| API V1 - Portal Público de Solicitudes
|--------------------------------------------------------------------------
| Endpoints públicos para que ciudadanos autenticados gestionen solicitudes
| Autenticación: Sesión del portal (no requiere Sanctum)
*/

Route::prefix('portal/solicitudes')->name('portal.solicitudes.')->group(function () {
    
    // Catálogo público (categorías y prioridades)
    Route::get('/catalogo', [SolicitudPublicaApiController::class, 'catalogo'])
        ->name('catalogo');
    
    // Rutas que requieren autenticación del portal
    Route::middleware([\App\Http\Middleware\PortalAuthMiddleware::class])->group(function () {
        
        // Juntas del ciudadano
        Route::get('/juntas', [SolicitudPublicaApiController::class, 'juntasCiudadano'])
            ->name('juntas');
        
        // Crear solicitud
        Route::post('/crear', [SolicitudPublicaApiController::class, 'crearSolicitud'])
            ->name('crear');
        
        // Listar mis solicitudes
        Route::get('/mis-solicitudes', [SolicitudPublicaApiController::class, 'misSolicitudes'])
            ->name('mis-solicitudes');
        
        // Ver detalle de solicitud
        Route::get('/{id}', [SolicitudPublicaApiController::class, 'verSolicitud'])
            ->name('ver');
        
        // Calificar solicitud resuelta
        Route::post('/{id}/calificar', [SolicitudPublicaApiController::class, 'calificarSolicitud'])
            ->name('calificar');
    });
});
