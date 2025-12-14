<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Api\UserAppsController;
use App\Http\Controllers\AppController;
use App\Http\Controllers\Auth\SsoLoginController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


use App\Http\Controllers\Auth\ChildSsoController;
use App\Http\Controllers\Api\MenuController;
use App\Http\Middleware\ConsumeSsoJwt;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\Portal\SolicitudPublicaController;
use App\Http\Controllers\BienestarController;

/*
|--------------------------------------------------------------------------
| Rutas Web de la Aplicación Hija
|--------------------------------------------------------------------------
|

|
*/

// La ruta de inicio por defecto de la aplicación.
// Si el usuario ya tiene sesión, lo redirige al dashboard.
// Si no, lo deja en una vista pública o una ruta de login.
Route::get('/', function (Request $request) {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }
    // Puedes dejar una vista simple o una página de bienvenida.
    return view('welcome');
});


// Este es el punto de entrada de la autenticación.
// La aplicación padre  redirige a esta URL, con el token JWT en el query string.
// El middleware `ConsumeSsoJwt` se encarga de todo:
// 1. Valida el token JWT y extrae los datos del usuario.
// 2. Si el usuario no existe, lo crea en la base de datos local.
// 3. Inicia la sesión de Laravel.
// 4. Limpia el token de la URL.
// Después de que el middleware ha hecho su trabajo, la función de la ruta simplemente
// redirige al usuario al dashboard, que ahora ya tiene una sesión activa.
Route::get('/sso/callback', function() {
    return view('apps.token-bridge');
})->name('sso.callback')->middleware(ConsumeSsoJwt::class);



Route::get('/token-bridge', function() {
    $token = session('sanctum_token');
    session()->forget('sanctum_token'); // Limpiamos el token de la sesión

    if ($token) {
        // Redirigimos a una vista especial que contendrá el script para guardar el token
       // Log::channel('federation')->info(' token:'. $token);
        return view('apps.token-bridge', ['sanctumToken' => $token]);
    }

    return redirect()->route('dashboard');
})->name('token-bridge');

Route::get('/menus', [MenuController::class, 'index'])->name('menus')->middleware('auth');


// Este grupo de rutas está protegido por los middlewares de Laravel
Route::middleware(['web', 'auth',  'log.federation'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->middleware('can:ver_dashboard')->name('dashboard');
});




    Route::view('login', 'auth.login')->name('login');


    // Ruta web para el logout (mantener compatibilidad con formularios)
    Route::post('/logout', [App\Http\Controllers\Auth\LogoutController::class, 'logout'])->name('logout');

/* ------------------------------------------------------------- */
/* ------------------------------------------------------------- */

//Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
//});


Route::view('usuarios', 'usuarios.index')->name('usuarios.index')->middleware(['auth', 'can:gestionar_usuarios']);

Route::middleware('auth')->group(function () {
    Route::view('roles-permisos', 'roles-permisos')->middleware('can:rolesypermisos')->name('roles-permisos');
    Route::view('auditoria', 'auditoria.index')->name('auditoria.index');  
  
});



Route::middleware('auth')->group(function () {
    Route::get('/ciudadanos', [App\Http\Controllers\CiudadanoViewController::class, 'index'])
         ->name('ciudadanos.index')
         ->middleware('can:ciudadanos_view');
    
    // Rutas para Menú de Juntas (Globos)
    Route::get('/juntas/menu', [App\Http\Controllers\MenuJuntasController::class, 'index'])->name('juntas.menu');
    Route::get('/juntas/api/list/{tipoId}', [App\Http\Controllers\MenuJuntasController::class, 'getJuntas'])->name('juntas.api.list');
    Route::post('/juntas/api/select/{id}', [App\Http\Controllers\MenuJuntasController::class, 'selectJunta'])->name('juntas.api.select');

    // Rutas para gestión de Juntas (JAC/JAL)
    Route::resource('juntas', App\Http\Controllers\Web\JuntaWebController::class)
         ->names([
             'index' => 'juntas.index',
             'create' => 'juntas.create',
             'store' => 'juntas.store',
             'show' => 'juntas.show',
             'edit' => 'juntas.edit',
             'update' => 'juntas.update',
             'destroy' => 'juntas.destroy'
         ])->middleware('can:juntas.ver');

    // Rutas para gestión de Miembros de Juntas
    Route::get('/miembros', [App\Http\Controllers\MiembroWebController::class, 'index'])
         ->name('miembros.index')
         ->middleware('can:juntas.ver');
    
    Route::get('/miembros/{id}/credencial', [App\Http\Controllers\MiembroWebController::class, 'descargarCredencial'])
         ->name('miembros.credencial')
         ->middleware('can:juntas.ver');
    
    // Ruta para el Visor Geográfico
    Route::get('/mapa', [App\Http\Controllers\Web\MapaWebController::class, 'index'])
         ->name('mapa.index')
         ->middleware('can:juntas.ver');

    // Análisis Predictivo
    Route::get('/analytics', [App\Http\Controllers\AnalyticsWebController::class, 'index'])
         ->name('analytics.index')
         ->middleware('can:analisispredictivo.ver');

    // Exportaciones de juntas
    Route::get('/juntas/export/excel', [App\Http\Controllers\Web\JuntaWebController::class, 'exportExcel'])
         ->name('juntas.export.excel');
    Route::get('/juntas/export/pdf', [App\Http\Controllers\Web\JuntaWebController::class, 'exportPdf'])
         ->name('juntas.export.pdf');

});

// Ruta para generar token de API después del SSO
Route::post('/api/auth/token', function (Request $request) {
    if (Auth::check()) {
        $user = Auth::user();
        $token = $user->createToken('spa-token')->plainTextToken;
        
        return response()->json([
            'success' => true,
            'token' => $token,
            'user' => $user->only(['id', 'name', 'email'])
        ]);
    }
    
    return response()->json([
        'success' => false,
        'message' => 'No autenticado'
    ], 401);
})->middleware('web');

// Ruta para verificar el estado de autenticación
Route::get('/api/auth/check', function () {
    if (Auth::check()) {
        return response()->json([
            'authenticated' => true,
            'user' => Auth::user()->only(['id', 'name', 'email'])
        ]);
    }
    
    return response()->json(['authenticated' => false], 401);
})->middleware('web');


// Ruta pública para validación de credenciales (QR)
Route::get('/verificar-credencial/{id}', [App\Http\Controllers\MiembroWebController::class, 'verificarCredencial'])
     ->name('miembros.verificar')
     ->middleware('signed'); // Middleware para validar la firma de la URL

Route::middleware('auth')->group(function () {
    Route::get('/documentos', [App\Http\Controllers\DocumentoWebController::class, 'index'])
        ->name('documentos.index')
        ->middleware('can:documentos.ver');

    Route::get('/contratos', [App\Http\Controllers\ContratoController::class, 'index'])
        ->name('contratos.index')
        ->middleware('can:contratos.ver');
    
    // Rutas para Gestión de Accesos a Juntas
    Route::resource('accesos', App\Http\Controllers\AccesoJuntaController::class)
        ->middleware('can:accesosjuntas.ver');

    Route::get('api/search/users', [App\Http\Controllers\AccesoJuntaController::class, 'searchUsers'])->name('api.search.users');
    Route::get('api/search/juntas', [App\Http\Controllers\AccesoJuntaController::class, 'searchJuntas'])->name('api.search.juntas');

    // Rutas para Gestión de Dignatarios (Estructura Organizativa)
    Route::get('dignatarios/export/excel', [App\Http\Controllers\Estructura\DignatarioController::class, 'exportExcel'])->name('dignatarios.export.excel');
    Route::get('dignatarios/export/csv', [App\Http\Controllers\Estructura\DignatarioController::class, 'exportCsv'])->name('dignatarios.export.csv');
    Route::get('dignatarios/export/pdf', [App\Http\Controllers\Estructura\DignatarioController::class, 'exportPdf'])->name('dignatarios.export.pdf');

    Route::resource('dignatarios', App\Http\Controllers\Estructura\DignatarioController::class)
        ->middleware('can:juntas.ver');

    Route::post('dignatarios/{id}/finalizar', [App\Http\Controllers\Estructura\DignatarioController::class, 'finalizar'])
         ->name('dignatarios.finalizar')
         ->middleware('can:juntas.ver');

    Route::get('dignatarios/ciudadano/buscar', [App\Http\Controllers\Estructura\DignatarioController::class, 'buscarCiudadano'])
         ->name('dignatarios.buscar-ciudadano')
         ->middleware('can:juntas.ver');
    
    // Rutas para Organigrama
    Route::get('organigrama', [App\Http\Controllers\Estructura\OrganigramaController::class, 'index'])
         ->name('organigrama.index')
         ->middleware('can:juntas.ver');

    Route::get('organigrama/obtener', [App\Http\Controllers\Estructura\OrganigramaController::class, 'obtener'])
         ->name('organigrama.obtener')
         ->middleware('can:juntas.ver');

    Route::get('organigrama/pdf', [App\Http\Controllers\Estructura\OrganigramaController::class, 'generarPDF'])
         ->name('organigrama.pdf')
         ->middleware('can:juntas.ver');

    // API AJAX para Dignatarios (dentro de auth)
    Route::get('api/cargos', [App\Http\Controllers\Estructura\DignatarioController::class, 'getCargos']);
    Route::get('api/comisiones', [App\Http\Controllers\Estructura\DignatarioController::class, 'getComisiones']);
    Route::get('api/dignatarios', [App\Http\Controllers\Estructura\DignatarioController::class, 'apiIndex']);
    Route::get('api/dignatarios/{id}', [App\Http\Controllers\Estructura\DignatarioController::class, 'apiShow']);
    Route::post('api/dignatarios', [App\Http\Controllers\Estructura\DignatarioController::class, 'apiStore']);
    Route::put('api/dignatarios/{id}', [App\Http\Controllers\Estructura\DignatarioController::class, 'apiUpdate']);
    Route::delete('api/dignatarios/{id}', [App\Http\Controllers\Estructura\DignatarioController::class, 'apiDestroy']);

    // Rutas para Solicitudes Comunitarias
    Route::get('/solicitudes', [App\Http\Controllers\SolicitudComunitariaWebController::class, 'index'])
         ->name('solicitudes.index')
         ->middleware('can:solicitudes.ver');

    Route::get('/solicitudes/create', [App\Http\Controllers\SolicitudComunitariaWebController::class, 'create'])
         ->name('solicitudes.create')
         ->middleware('can:solicitudes.ver');

    Route::get('/solicitudes/{id}', [App\Http\Controllers\SolicitudComunitariaWebController::class, 'show'])
         ->name('solicitudes.show')
         ->middleware('can:solicitudes.ver');

    // Rutas para Indicadores de Bienestar
    Route::prefix('bienestar')->name('bienestar.')->middleware('can:ciudadanos_view')->group(function () {
        Route::get('/', [BienestarController::class, 'index'])->name('index');
        Route::get('/exportar/csv', [BienestarController::class, 'exportarCsv'])->name('exportar.csv');
    });

    // Rutas para Votaciones Electrónicas
    Route::get('/votaciones', function () {
        return view('votaciones.index');
    })->name('votaciones.index')->middleware('can:votaciones.ver');

    Route::get('/votaciones/{id}/votar', [App\Http\Controllers\VotacionWebController::class, 'votar'])
        ->name('votaciones.votar')
        ->middleware('can:votaciones.votar');
    
    Route::get('/votaciones/{id}/resultados', [App\Http\Controllers\VotacionWebController::class, 'resultados'])
        ->name('votaciones.resultados')
        ->middleware('can:votaciones.ver');
});

// Ruta pública para organigrama
Route::get('/junta/{id}/organigrama', [App\Http\Controllers\Estructura\OrganigramaController::class, 'publico'])
     ->name('organigrama.publico');

// Rutas públicas para votaciones y resultados
Route::get('/vota/{token}', [App\Http\Controllers\VotacionWebController::class, 'votarPublico'])
    ->name('votaciones.publico');

Route::get('/elecciones', [App\Http\Controllers\VotacionWebController::class, 'dashboardPublico'])
    ->name('votaciones.dashboard.publico');

Route::get('/elecciones/{id}/boletines', [App\Http\Controllers\VotacionWebController::class, 'boletinesPublicos'])
    ->name('votaciones.boletines.publico');

// Rutas públicas de proyectos comunitarios
Route::get('/proyectos', [App\Http\Controllers\ProyectoPublicoController::class, 'index'])
    ->name('proyectos.publico.index');

Route::post('/proyectos/buscar', [App\Http\Controllers\ProyectoPublicoController::class, 'buscar'])
    ->name('proyectos.publico.buscar');

Route::get('/proyectos/{id}', [App\Http\Controllers\ProyectoPublicoController::class, 'show'])
    ->name('proyectos.publico.show');

Route::post('/proyectos/{id}/comentar', [App\Http\Controllers\ProyectoPublicoController::class, 'comentar'])
    ->name('proyectos.publico.comentar');

Route::post('/proyectos/{id}/calificar', [App\Http\Controllers\ProyectoPublicoController::class, 'calificar'])
    ->middleware('auth')
    ->name('proyectos.publico.calificar');

// Rutas administrativas de proyectos (requieren autenticación)
Route::middleware(['auth', 'can:proyectos.gestionar'])->prefix('admin/proyectos')->name('proyectos.')->group(function () {
    Route::get('/', [App\Http\Controllers\ProyectoController::class, 'index'])->name('index');
    Route::post('/buscar', [App\Http\Controllers\ProyectoController::class, 'buscar'])->name('buscar');
    Route::get('/create', [App\Http\Controllers\ProyectoController::class, 'create'])->name('create');
    Route::post('/', [App\Http\Controllers\ProyectoController::class, 'store'])->name('store');
    Route::get('/{id}', [App\Http\Controllers\ProyectoController::class, 'show'])->name('show');
    Route::get('/{id}/edit', [App\Http\Controllers\ProyectoController::class, 'edit'])->name('edit');
    Route::put('/{id}', [App\Http\Controllers\ProyectoController::class, 'update'])->name('update');
    Route::delete('/{id}', [App\Http\Controllers\ProyectoController::class, 'destroy'])->name('destroy');
    
    Route::post('/{id}/estado', [App\Http\Controllers\ProyectoController::class, 'cambiarEstado'])->name('cambiar-estado');
    Route::post('/{id}/avance', [App\Http\Controllers\ProyectoController::class, 'actualizarAvance'])->name('actualizar-avance');
    Route::post('/{id}/documentos', [App\Http\Controllers\ProyectoController::class, 'subirDocumento'])->name('subir-documento');
    
    // Extracción con IA
    Route::post('/extraer-ia', [App\Http\Controllers\ProyectoController::class, 'extraerConIA'])->name('extraer-ia');
    
    // Evaluación con IA
    Route::post('/{id}/evaluar-ia', [App\Http\Controllers\EvaluacionIaController::class, 'evaluar'])->name('evaluar-ia');
    
    // Exportaciones
    Route::get('/export/excel', [App\Http\Controllers\ProyectoController::class, 'exportExcel'])->name('export.excel');
    Route::get('/export/csv', [App\Http\Controllers\ProyectoController::class, 'exportCsv'])->name('export.csv');
    Route::get('/export/pdf', [App\Http\Controllers\ProyectoController::class, 'exportPdf'])->name('export.pdf');
});

// Ruta para sticker de solicitudes (requiere autenticación web normal, no API)
Route::middleware(['auth'])->group(function () {
    Route::get('/solicitudes/{id}/sticker', [App\Http\Controllers\Api\V1\SolicitudComunitariaController::class, 'generarSticker'])
        ->name('solicitudes.sticker');
});

/*
|--------------------------------------------------------------------------
| Portal Público - Solicitudes Ciudadanas
|--------------------------------------------------------------------------
*/
Route::prefix('portal/solicitudes')->name('portal.solicitudes.')->group(function () {
    // Login público
    Route::get('/login', [SolicitudPublicaController::class, 'login'])->name('login');
    Route::post('/autenticar', [SolicitudPublicaController::class, 'autenticar'])->name('autenticar');
    
    // Rutas protegidas (requieren autenticación del portal)
    Route::middleware([\App\Http\Middleware\PortalAuthMiddleware::class])->group(function () {
        Route::get('/dashboard', [SolicitudPublicaController::class, 'dashboard'])->name('dashboard');
        Route::get('/mis-juntas', [SolicitudPublicaController::class, 'misJuntas'])->name('mis-juntas');
        Route::get('/crear', [SolicitudPublicaController::class, 'crearSolicitud'])->name('crear');
        Route::get('/mis-solicitudes', [SolicitudPublicaController::class, 'misSolicitudes'])->name('mis-solicitudes');
        Route::post('/logout', [SolicitudPublicaController::class, 'logout'])->name('logout');
    });
});

