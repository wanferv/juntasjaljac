<?php
use App\Http\Controllers\Api\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\RoleController;
use App\Http\Controllers\Api\PermissionController;
use App\Http\Controllers\Api\UserRoleController;
use App\Http\Controllers\Api\UserPermissionController;
use App\Http\Controllers\Api\RolePermissionController;
use App\Http\Controllers\SoapController;

use App\Http\Controllers\Api\AuditLogController;
use App\Http\Controllers\AppController;

use App\Http\Controllers\AppAccessController;

use App\Http\Controllers\Api\UserAppsController;



use App\Http\Controllers\Api\V1\HorarioController;
use App\Http\Controllers\Api\V1\AforoController;
use App\Http\Controllers\Api\V1\Ecoparques\EcoparqueController;
use App\Http\Controllers\Api\V1\StatsController;

use App\Http\Controllers\Api\V1\OpenData\OpenDataController;
use App\Http\Controllers\Api\V1\Reservas\DisponibilidadController;
use App\Http\Controllers\SsoLoginController;



use App\Http\Controllers\Api\V1\Ecoparques\PersonaController;
use App\Http\Controllers\Api\V1\LocalizacionController;

use App\Http\Controllers\Api\V1\Ecoparques\TicketController; // Agrega esta línea
use App\Http\Controllers\Api\V1\Ecoparques\AccesoController;

use App\Http\Controllers\Api\V1\Ecoparques\EcoPersonaController;
use App\Http\Controllers\Api\V1\Ecoparques\ReportePersonaController;

use App\Http\Controllers\Api\CatalogoController;
use App\Http\Controllers\Api\V1\Ecoparques\ReporteReservaController;
use App\Http\Controllers\Api\V1\Ecoparques\ReservaController;
use App\Http\Controllers\ReporteController;

/* ------------------------------------------------------------- */


    // Endpoint de la API para el login federado.
    // Recibe el JWT por POST y devuelve un token de Sanctum
    /* Route::post('/v1/sso/federate', [SsoLoginController::class, 'federate'])
        ->name('api.sso.federate'); */


    // Rutas protegidas por el token Sanctum
/*     Route::middleware('auth:sanctum')->group(function () {
        Route::get('/v1/me', [UserController::class, 'me'])
            ->name('api.me');
        
    });
 */

    
/* ------------------------------------------------------------- */
//   rutas de configuracion usuario
/* ------------------------------------------------------------- */
    Route::middleware('auth:sanctum')->group(function () {
        Route::apiResource('users', UserController::class);

    });

    Route::middleware('auth:sanctum')->group(function () {
        Route::apiResource('roles', RoleController::class);
        Route::apiResource('permissions', PermissionController::class);

        // Asignación de roles/permisos a usuarios y roles
        Route::get('users/{user}/roles', [UserRoleController::class, 'index']);
        Route::post('users/{user}/roles', [UserRoleController::class, 'assign']);
        Route::delete('users/{user}/roles/{role}', [UserRoleController::class, 'remove']);

        Route::get('users/{user}/permissions', [UserPermissionController::class, 'index']);
        Route::post('users/{user}/permissions', [UserPermissionController::class, 'assign']);
        Route::delete('users/{user}/permissions/{permission}', [UserPermissionController::class, 'remove']);

        Route::get('roles/{role}/permissions', [RolePermissionController::class, 'index']);
        Route::post('roles/{role}/permissions', [RolePermissionController::class, 'assign']);
        Route::delete('roles/{role}/permissions/{permission}', [RolePermissionController::class, 'remove']);
    }
);

/* ------------------------------------------------------------- */


Route::middleware('auth:sanctum')->get('/menus', [App\Http\Controllers\Api\MenuController::class, 'index']);


Route::middleware('auth:sanctum')->group(function () {
    Route::get('/perfil', function (Request $request) {
        $user = $request->user();
        // Devuelve también stats, avatar, etc.
        return response()->json([
            'name' => $user->name,
            'email' => $user->email,
            'avatar' => $user->avatar, 
            'last_login' => $user->last_login, //
            'intentos_fallidos' => $user->intentos_fallidos,
            'estado' => $user->estado,
            'reservas' =>  0,
            'comentarios' =>  0,
            'friends' => 0, // O tu propia lógica
        ]);
    });
    // Sube foto de perfil (avatar)
    Route::post('/perfil/avatar', [App\Http\Controllers\Api\PerfilController::class, 'updateAvatar']);
});



Route::middleware('auth:sanctum')->group(function () {
    Route::get('/perfil', function (Request $request) {
        $user = $request->user();
        return response()->json($user);
    });
    Route::post('/perfil/avatar', [App\Http\Controllers\Api\PerfilController::class, 'updateAvatar']);
    Route::put('/perfil', [App\Http\Controllers\Api\PerfilController::class, 'update']);
    Route::put('/perfil/password', [App\Http\Controllers\Api\PerfilController::class, 'updatePassword']);

});

Route::post('/soap/{service?}', [SoapController::class, 'handle'])
    ->middleware('soap.audit');


    // routes/api.php



Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/auditoria',               [AuditLogController::class, 'index']);        // lista + filtros
    Route::get('/auditoria/stats',         [AuditLogController::class, 'stats']);        // KPIs
    Route::get('/auditoria/meta',          [AuditLogController::class, 'meta']);         // listas (services, operations, channels)
    Route::get('/auditoria/{id}',          [AuditLogController::class, 'show']);         // detalle por id
    Route::get('/auditoria/corr/{cid}',    [AuditLogController::class, 'byCorrelation']); // todos por correlation_id
    Route::get('/auditoria/export/csv',    [AuditLogController::class, 'exportCsv']);    // export
});


Route::get('/me', function (Request $request) {
    return $request->user(); // viene de auth:sanctum
})->middleware('auth:sanctum');

// Endpoints protegidos por Sanctum + Spatie
Route::middleware(['auth:sanctum'])->group(function () {

    Route::get   ('/apps',            [AppController::class,'index'])->middleware('can:apps.view');
    Route::post  ('/apps',            [AppController::class,'store'])->middleware('can:apps.create');
    Route::get   ('/apps/{app}',      [AppController::class,'show'])->middleware('can:apps.view');
    Route::put   ('/apps/{app}',      [AppController::class,'update'])->middleware('can:apps.update');
    Route::delete('/apps/{app}',      [AppController::class,'destroy'])->middleware('can:apps.delete');
    Route::patch ('/apps/{app}/toggle',[AppController::class,'toggle'])->middleware('can:apps.update');
});




Route::middleware(['auth:sanctum','can:gestionar_permisos_app'])->group(function () {
    // Roles ↔ App
    Route::get   ('/app-access/roles',        [AppAccessController::class,'indexRoles']);   // ?app_id=
    Route::post  ('/app-access/roles',        [AppAccessController::class,'storeRole']);
    Route::put   ('/app-access/roles/{id}',   [AppAccessController::class,'updateRole']);
    Route::delete('/app-access/roles/{id}',   [AppAccessController::class,'destroyRole']);

    // Usuarios ↔ App
    Route::get   ('/app-access/users',        [AppAccessController::class,'indexUsers']);   // ?app_id=
    Route::post  ('/app-access/users',        [AppAccessController::class,'storeUser']);
    Route::put   ('/app-access/users/{id}',   [AppAccessController::class,'updateUser']);
    Route::delete('/app-access/users/{id}',   [AppAccessController::class,'destroyUser']);
});

// Rutas versionadas v1 (ciudadanos, comunidades, catálogos, hogares, etc.)
Route::prefix('v1')->group(function () {
    require base_path('routes/api_v1/ciudadanos.php');
    require base_path('routes/api_v1/hogares.php');
    require base_path('routes/api_v1/documentos.php');
    require base_path('routes/api_v1/contratos.php');
    
    // Validación RENEC
    if (file_exists(base_path('routes/api_v1/validation.php'))) {
        require base_path('routes/api_v1/validation.php');
    }
    
    // Análisis Predictivo
    if (file_exists(base_path('routes/api_v1/analytics.php'))) {
        require base_path('routes/api_v1/analytics.php');
    }
    
    // Ubicaciones geográficas de ofertas
    if (file_exists(base_path('routes/api_v1/ubicaciones.php'))) {
        require base_path('routes/api_v1/ubicaciones.php');
    }
    
    // Catálogos (tipos identificación, géneros, países, departamentos, ciudades, barrios, estado civil, etc.)
    if (file_exists(base_path('routes/api_v1/catalogos.php'))) {
        require base_path('routes/api_v1/catalogos.php');
    }
    
    // Categorías de ofertas
    /* if (file_exists(base_path('routes/api_v1/categorias_ofertas.php'))) {
        require base_path('routes/api_v1/categorias_ofertas.php');
    } */
    
    // Población objetivo
    if (file_exists(base_path('routes/api_v1/poblacion_objetivo.php'))) {
        require base_path('routes/api_v1/poblacion_objetivo.php');
    }
    
    // Tipos de requerimientos
    if (file_exists(base_path('routes/api_v1/tipos_requerimientos.php'))) {
        require base_path('routes/api_v1/tipos_requerimientos.php');
    }
    
    // Elegibilidad y validación de requerimientos
    if (file_exists(base_path('routes/api_v1/elegibilidad.php'))) {
        require base_path('routes/api_v1/elegibilidad.php');
    }
    
    // Categorías de requerimientos
    if (file_exists(base_path('routes/api_v1/categorias_requerimientos.php'))) {
        require base_path('routes/api_v1/categorias_requerimientos.php');
    }
    
    // Historial de Apoyos
    if (file_exists(base_path('routes/api_v1/historial_apoyos.php'))) {
        require base_path('routes/api_v1/historial_apoyos.php');
    }
    
    // Gestión de Juntas (JAC/JAL)
    if (file_exists(base_path('routes/api_v1/juntas.php'))) {
        require base_path('routes/api_v1/juntas.php');
    }

    // Gestión de Miembros de Juntas
    if (file_exists(base_path('routes/api_v1/miembros.php'))) {
        require base_path('routes/api_v1/miembros.php');
    }

    // Visor Geográfico
    if (file_exists(base_path('routes/api_v1/mapa.php'))) {
        require base_path('routes/api_v1/mapa.php');
    }

    // Votaciones Electrónicas
    if (file_exists(base_path('routes/api_v1/votaciones.php'))) {
        require base_path('routes/api_v1/votaciones.php');
    }

    // Solicitudes Comunitarias
    if (file_exists(base_path('routes/api_v1/solicitudes.php'))) {
        require base_path('routes/api_v1/solicitudes.php');
    }

    // Indicadores de Bienestar
    // Se requiere middleware 'web' para acceder a la sesión (active_junta_id)
    Route::middleware('web')->group(function () {
        if (file_exists(base_path('routes/api_v1/bienestar.php'))) {
            require base_path('routes/api_v1/bienestar.php');
        }
    });

});

// ========================================
// API V1 - DATOS CIUDADANOS
// ========================================
Route::prefix('v1/datos-ciudadanos')->group(function () {
    require base_path('routes/api_v1/datos-ciudadanos.php');
});

// ========================================
// API V1 - PORTAL PÚBLICO SOLICITUDES
// ========================================
// IMPORTANTE: Estas rutas usan middleware 'web' para manejar sesiones
Route::prefix('v1')->middleware('web')->group(function () {
    if (file_exists(base_path('routes/api_v1/portal_solicitudes.php'))) {
        require base_path('routes/api_v1/portal_solicitudes.php');
    }
});

// ========================================
// RUTAS SOAP
// ========================================

























