<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\CatalogoController;
use App\Http\Controllers\Api\V1\CatalogosController;

Route::middleware(['auth:sanctum'])->prefix('catalogos')->group(function () {
    // ✨ NUEVO: Endpoint unificado para catálogos de ofertas (optimizado, con cache)
    Route::get('ofertas', [CatalogoController::class, 'catalogosOfertas']);
    
    // Nueva ruta unificada para obtener todos los catálogos
    Route::get('catalogociudadanos', [CatalogosController::class, 'obtenerTodos']);
    
    // Rutas individuales existentes (mantener para compatibilidad)
    Route::get('tipos-identificacion', [CatalogoController::class, 'tiposIdentificacion']);
    Route::get('generos', [CatalogoController::class, 'generos']);
    Route::get('paises', [CatalogoController::class, 'paises']);
    Route::get('departamentos', [CatalogoController::class, 'departamentos']); // ?pais_id=
    Route::get('ciudades', [CatalogoController::class, 'ciudades']); // ?departamento_id=
    Route::get('ciudades/{departamentoId}', [CatalogoController::class, 'ciudadesPorDepartamento']);
    Route::get('zonas/{ciudadId}', [CatalogoController::class, 'zonasPorCiudad']);
    Route::get('poblacion-objetivo', [CatalogoController::class, 'poblacionObjetivo']);
    Route::get('barrios', [CatalogoController::class, 'barrios']); // ?ciudad_id=
    Route::get('estado-civil', [CatalogoController::class, 'estadoCivil']);
    Route::get('grupos-etnicos', [CatalogoController::class, 'gruposEtnicos']);
    Route::get('discapacidades', [CatalogoController::class, 'discapacidades']); // ?tipo=
    Route::get('niveles-educativos', [CatalogoController::class, 'nivelesEducativos']);
    Route::get('ocupaciones', [CatalogoController::class, 'ocupaciones']); // ?categoria=
    Route::get('comunas', [CatalogoController::class, 'comunas']);
    Route::get('comunas/geojson', [CatalogoController::class, 'getComunasGeoJSON']); // GeoJSON de comunas
    Route::get('corregimientos', [CatalogoController::class, 'corregimientos']); // ?ciudad_id=
    Route::get('veredas', [CatalogoController::class, 'veredas']); // ?corregimiento_id=
    Route::get('zonas', [CatalogoController::class, 'zonas']);
    Route::get('regimen-salud', [CatalogoController::class, 'regimenSalud']);
    Route::get('niveles-ingresos', [CatalogoController::class, 'nivelesIngresos']);
    Route::get('situaciones-laborales', [CatalogoController::class, 'situacionesLaborales']);
    Route::get('tipos-comunidades', [CatalogoController::class, 'tiposComunidades']);
    Route::get('pensiones', [CatalogoController::class, 'pensiones']);
    Route::get('estados-ciudadano', [CatalogoController::class, 'estadosCiudadano']);
    Route::get('tipos-miembros', [CatalogoController::class, 'tiposMiembros']);
    Route::get('tipos-postulante', [CatalogoController::class, 'tiposPostulante']);
});
