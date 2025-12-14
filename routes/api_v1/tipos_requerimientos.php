<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TipoRequerimientoController;

/*
|--------------------------------------------------------------------------
| API Routes - Tipos de Requerimientos
|--------------------------------------------------------------------------
|
| Rutas para gestionar el catálogo de tipos de requerimientos de ofertas.
| Incluye endpoints públicos (lectura) y protegidos (escritura).
|
*/

// Rutas públicas (sin autenticación)
Route::prefix('tipos-requerimientos')->group(function () {
    // Listar con paginación y filtros
    Route::get('/', [TipoRequerimientoController::class, 'index']);
    
    // Obtener todos sin paginación
    Route::get('/todas', [TipoRequerimientoController::class, 'todas']);
    
    // Obtener un tipo específico
    Route::get('/{id}', [TipoRequerimientoController::class, 'show']);
    
    // Obtener lista de categorías
    Route::get('/utils/categorias', [TipoRequerimientoController::class, 'categorias']);
    
    // Obtener estadísticas
    Route::get('/utils/estadisticas', [TipoRequerimientoController::class, 'estadisticas']);
});

// Rutas protegidas (requieren autenticación Sanctum)
Route::middleware('auth:sanctum')->prefix('tipos-requerimientos')->group(function () {
    // Crear nuevo tipo
    Route::post('/', [TipoRequerimientoController::class, 'store']);
    
    // Actualizar tipo existente
    Route::put('/{id}', [TipoRequerimientoController::class, 'update']);
    
    // Eliminar tipo (hard delete)
    Route::delete('/{id}', [TipoRequerimientoController::class, 'destroy']);
    
    // Desactivar tipo (soft delete)
    Route::patch('/{id}/desactivar', [TipoRequerimientoController::class, 'desactivar']);
    
    // Activar tipo
    Route::patch('/{id}/activar', [TipoRequerimientoController::class, 'activar']);
    
    // Exportar a Excel/CSV/PDF
    Route::get('/exportar/datos', [TipoRequerimientoController::class, 'exportar']);
});
