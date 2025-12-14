<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Portal\SolicitudPublicaController;
use App\Http\Controllers\Api\V1\Portal\SolicitudPublicaApiController;

/*
|--------------------------------------------------------------------------
| Portal Público - Rutas de Solicitudes
|--------------------------------------------------------------------------
*/

// Rutas Web del Portal
Route::prefix('portal/solicitudes')->name('portal.solicitudes.')->group(function () {
    
    // Login
    Route::get('/login', [SolicitudPublicaController::class, 'login'])->name('login');
    Route::post('/autenticar', [SolicitudPublicaController::class, 'autenticar'])->name('autenticar');
    
    // Rutas protegidas (requieren autenticación del portal)
    Route::middleware(['web'])->group(function () {
        Route::get('/dashboard', [SolicitudPublicaController::class, 'dashboard'])->name('dashboard');
        Route::get('/mis-juntas', [SolicitudPublicaController::class, 'misJuntas'])->name('mis-juntas');
        Route::get('/crear', [SolicitudPublicaController::class, 'crearSolicitud'])->name('crear');
        Route::get('/mis-solicitudes', [SolicitudPublicaController::class, 'misSolicitudes'])->name('mis-solicitudes');
        Route::post('/logout', [SolicitudPublicaController::class, 'logout'])->name('logout');
    });
});

// API del Portal (sin Sanctum, usa sesión)
Route::prefix('api/portal/solicitudes')->name('api.portal.solicitudes.')->group(function () {
    Route::get('/catalogo', [SolicitudPublicaApiController::class, 'catalogo'])->name('catalogo');
    Route::get('/juntas', [SolicitudPublicaApiController::class, 'juntasCiudadano'])->name('juntas');
    Route::post('/crear', [SolicitudPublicaApiController::class, 'crearSolicitud'])->name('crear');
    Route::get('/mis-solicitudes', [SolicitudPublicaApiController::class, 'misSolicitudes'])->name('mis-solicitudes');
    Route::get('/{id}', [SolicitudPublicaApiController::class, 'verSolicitud'])->name('ver');
    Route::post('/{id}/calificar', [SolicitudPublicaApiController::class, 'calificarSolicitud'])->name('calificar');
});
