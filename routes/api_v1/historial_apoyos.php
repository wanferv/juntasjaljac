<?php

use App\Http\Controllers\HistorialApoyoController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rutas API para Historial de Apoyos v1.0
|--------------------------------------------------------------------------
|
| Rutas para obtener el historial de apoyos recibidos por ciudadanos y
| comunidades, tanto en formato JSON como PDF.
| 
| Autenticación: No requerida (endpoints públicos de consulta)
| Versionado: v1
|
*/

// Historial de Apoyos - Ciudadanos
Route::prefix('ciudadanos')->group(function () {
    // JSON
    Route::get('/{ciudadanoId}/historial-apoyos', [HistorialApoyoController::class, 'getHistorialCiudadano'])
        ->name('ciudadanos.historial-apoyos');
    
    // PDF
    Route::get('/{ciudadanoId}/historial-apoyos/pdf', [HistorialApoyoController::class, 'getPdfHistorialCiudadano'])
        ->name('ciudadanos.historial-apoyos.pdf');
});

// Historial de Apoyos - Comunidades
Route::prefix('comunidades')->group(function () {
    // JSON
    Route::get('/{comunidadId}/historial-apoyos', [HistorialApoyoController::class, 'getHistorialComunidad'])
        ->name('comunidades.historial-apoyos');
    
    // PDF
    Route::get('/{comunidadId}/historial-apoyos/pdf', [HistorialApoyoController::class, 'getPdfHistorialComunidad'])
        ->name('comunidades.historial-apoyos.pdf');
});
