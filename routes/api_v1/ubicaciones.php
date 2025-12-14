<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\UbicacionOfertaController;

/**
 * Rutas API v1 - Ubicaciones de Ofertas
 * 
 * Arquitectura SOA - Definición de Servicios REST
 * 
 * Endpoints para gestión de ubicaciones geográficas (puntos y áreas)
 * de las ofertas del sistema.
 */

// ========================================
// UBICACIONES DE OFERTAS
// ========================================

// Guardar ubicación de una oferta (punto o área)
Route::post('ofertas/{oferta}/ubicacion', [UbicacionOfertaController::class, 'store'])
    ->name('api.v1.ofertas.ubicacion.store');

// Obtener ubicación de una oferta
Route::get('ofertas/{oferta}/ubicacion', [UbicacionOfertaController::class, 'show'])
    ->name('api.v1.ofertas.ubicacion.show');

// Verificar si un punto está dentro del área de una oferta
Route::post('ofertas/{oferta}/ubicacion/contiene-punto', [UbicacionOfertaController::class, 'contienePunto'])
    ->name('api.v1.ofertas.ubicacion.contiene-punto');

// Eliminar ubicación de una oferta
Route::delete('ofertas/{oferta}/ubicacion', [UbicacionOfertaController::class, 'destroy'])
    ->name('api.v1.ofertas.ubicacion.destroy');

// ========================================
// BÚSQUEDAS Y CONSULTAS GEOGRÁFICAS
// ========================================

// Obtener ofertas cercanas a un punto geográfico
Route::post('ubicaciones/ofertas-cercanas', [UbicacionOfertaController::class, 'ofertasCercanas'])
    ->name('api.v1.ubicaciones.ofertas-cercanas');

// Estadísticas de cobertura geográfica
Route::get('ubicaciones/estadisticas', [UbicacionOfertaController::class, 'estadisticas'])
    ->name('api.v1.ubicaciones.estadisticas');
