# Módulo de Proyectos Comunitarios

## Descripción General

Este módulo permite la consulta y seguimiento de proyectos comunitarios, facilitando a ciudadanos y miembros de las juntas acceder a información detallada sobre estado, avance, documentación, y permitiendo comentar y calificar los proyectos.

---

## Arquitectura del Módulo

### 1. Componentes Principales
- **Gestión de Proyectos**: CRUD completo de proyectos comunitarios con estados y seguimiento
- **Sistema de Comentarios**: Permite a usuarios participar con opiniones y feedback
- **Sistema de Calificaciones**: Rating de 1-5 estrellas por proyecto
- **Documentación Adjunta**: Gestión de archivos relacionados (PDFs, imágenes, documentos)
- **Dashboard Público/Privado**: Visualización diferenciada según tipo de usuario
- **Sistema de Notificaciones**: Alertas sobre cambios de estado y nuevas actualizaciones

---

## Estructura de Base de Datos

### Tabla: `gup_proyectos`
Almacena la información principal de los proyectos comunitarios.

```sql
CREATE TABLE `gup_proyectos` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_junta` bigint(20) UNSIGNED NOT NULL COMMENT 'FK a gj_juntas',
  `id_comunidad` bigint(20) UNSIGNED NULL COMMENT 'FK a gup_comunidades (opcional)',
  `titulo` varchar(255) NOT NULL,
  `descripcion` text NOT NULL,
  `objetivo` text NULL,
  `ubicacion` text NULL COMMENT 'Dirección o coordenadas del proyecto',
  `presupuesto_estimado` decimal(15,2) NULL,
  `presupuesto_ejecutado` decimal(15,2) DEFAULT 0.00,
  `fecha_inicio` date NULL,
  `fecha_fin_estimada` date NULL,
  `fecha_fin_real` date NULL,
  `porcentaje_avance` tinyint(3) UNSIGNED DEFAULT 0 COMMENT '0-100%',
  `estado` enum('planificacion','aprobado','en_ejecucion','pausado','completado','cancelado') DEFAULT 'planificacion',
  `prioridad` enum('baja','media','alta','critica') DEFAULT 'media',
  `beneficiarios_estimados` int(11) NULL,
  `responsable_nombre` varchar(255) NULL,
  `responsable_contacto` varchar(255) NULL,
  `visible_publico` boolean DEFAULT true COMMENT 'Si el proyecto es visible para ciudadanos no autenticados',
  `created_by` bigint(20) UNSIGNED NULL COMMENT 'Usuario que creó el proyecto',
  `updated_by` bigint(20) UNSIGNED NULL COMMENT 'Último usuario que modificó',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL COMMENT 'Soft delete',
  PRIMARY KEY (`id`),
  KEY `idx_junta` (`id_junta`),
  KEY `idx_comunidad` (`id_comunidad`),
  KEY `idx_estado` (`estado`),
  KEY `idx_visible_publico` (`visible_publico`),
  FOREIGN KEY (`id_junta`) REFERENCES `gj_juntas`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`id_comunidad`) REFERENCES `gup_comunidades`(`id`) ON DELETE SET NULL,
  FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE SET NULL,
  FOREIGN KEY (`updated_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

---

### Tabla: `gup_proyectos_hitos`
Registra hitos o etapas importantes del proyecto.

```sql
CREATE TABLE `gup_proyectos_hitos` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_proyecto` bigint(20) UNSIGNED NOT NULL,
  `titulo` varchar(255) NOT NULL,
  `descripcion` text NULL,
  `fecha_prevista` date NOT NULL,
  `fecha_completada` date NULL,
  `porcentaje_peso` tinyint(3) UNSIGNED DEFAULT 0 COMMENT 'Peso del hito en el proyecto total (0-100)',
  `completado` boolean DEFAULT false,
  `orden` int(11) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_proyecto` (`id_proyecto`),
  KEY `idx_completado` (`completado`),
  FOREIGN KEY (`id_proyecto`) REFERENCES `gup_proyectos`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

---

### Tabla: `gup_proyectos_documentos`
Gestiona archivos y documentos adjuntos a los proyectos.

```sql
CREATE TABLE `gup_proyectos_documentos` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_proyecto` bigint(20) UNSIGNED NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `descripcion` text NULL,
  `tipo` enum('contrato','acta','presupuesto','plano','foto','informe','otro') DEFAULT 'otro',
  `ruta_archivo` varchar(500) NOT NULL COMMENT 'Path relativo en storage',
  `mime_type` varchar(100) NULL,
  `tamanio` bigint(20) NULL COMMENT 'Tamaño en bytes',
  `visible_publico` boolean DEFAULT false,
  `uploaded_by` bigint(20) UNSIGNED NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_proyecto` (`id_proyecto`),
  KEY `idx_tipo` (`tipo`),
  FOREIGN KEY (`id_proyecto`) REFERENCES `gup_proyectos`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`uploaded_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

---

### Tabla: `gup_proyectos_comentarios`
Sistema de comentarios y participación ciudadana.

```sql
CREATE TABLE `gup_proyectos_comentarios` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_proyecto` bigint(20) UNSIGNED NOT NULL,
  `id_usuario` bigint(20) UNSIGNED NULL COMMENT 'Usuario autenticado (si aplica)',
  `id_ciudadano` bigint(20) UNSIGNED NULL COMMENT 'FK a gup_ciudadanos (para usuarios no registrados)',
  `comentario` text NOT NULL,
  `nombre_publico` varchar(255) NULL COMMENT 'Nombre a mostrar si no es usuario registrado',
  `email` varchar(255) NULL COMMENT 'Email del comentarista (opcional)',
  `aprobado` boolean DEFAULT false COMMENT 'Moderación previa',
  `id_comentario_padre` bigint(20) UNSIGNED NULL COMMENT 'Para respuestas/hilos',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_proyecto` (`id_proyecto`),
  KEY `idx_usuario` (`id_usuario`),
  KEY `idx_ciudadano` (`id_ciudadano`),
  KEY `idx_aprobado` (`aprobado`),
  KEY `idx_padre` (`id_comentario_padre`),
  FOREIGN KEY (`id_proyecto`) REFERENCES `gup_proyectos`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`id_usuario`) REFERENCES `users`(`id`) ON DELETE SET NULL,
  FOREIGN KEY (`id_ciudadano`) REFERENCES `gup_ciudadanos`(`id`) ON DELETE SET NULL,
  FOREIGN KEY (`id_comentario_padre`) REFERENCES `gup_proyectos_comentarios`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

---

### Tabla: `gup_proyectos_calificaciones`
Sistema de rating/calificación por proyecto.

```sql
CREATE TABLE `gup_proyectos_calificaciones` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_proyecto` bigint(20) UNSIGNED NOT NULL,
  `id_usuario` bigint(20) UNSIGNED NULL,
  `id_ciudadano` bigint(20) UNSIGNED NULL,
  `calificacion` tinyint(1) NOT NULL COMMENT 'Rating de 1-5 estrellas',
  `comentario_breve` varchar(500) NULL COMMENT 'Justificación opcional',
  `ip_address` varchar(45) NULL COMMENT 'Para prevenir duplicados anónimos',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_proyecto` (`id_proyecto`),
  KEY `idx_usuario` (`id_usuario`),
  KEY `idx_ciudadano` (`id_ciudadano`),
  UNIQUE KEY `unique_voto_usuario` (`id_proyecto`, `id_usuario`),
  UNIQUE KEY `unique_voto_ciudadano` (`id_proyecto`, `id_ciudadano`),
  FOREIGN KEY (`id_proyecto`) REFERENCES `gup_proyectos`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`id_usuario`) REFERENCES `users`(`id`) ON DELETE SET NULL,
  FOREIGN KEY (`id_ciudadano`) REFERENCES `gup_ciudadanos`(`id`) ON DELETE SET NULL,
  CONSTRAINT `check_calificacion` CHECK (`calificacion` BETWEEN 1 AND 5)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

---

### Tabla: `gup_proyectos_seguimiento`
Registro de actualizaciones y cambios de estado del proyecto (auditoría).

```sql
CREATE TABLE `gup_proyectos_seguimiento` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_proyecto` bigint(20) UNSIGNED NOT NULL,
  `tipo_evento` enum('creacion','cambio_estado','actualizacion_avance','nuevo_documento','comentario_importante','finalizacion') NOT NULL,
  `descripcion` text NOT NULL,
  `estado_anterior` varchar(50) NULL,
  `estado_nuevo` varchar(50) NULL,
  `avance_anterior` tinyint(3) NULL,
  `avance_nuevo` tinyint(3) NULL,
  `realizado_por` bigint(20) UNSIGNED NULL,
  `datos_adicionales` json NULL COMMENT 'Metadata adicional del evento',
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_proyecto` (`id_proyecto`),
  KEY `idx_tipo_evento` (`tipo_evento`),
  KEY `idx_created_at` (`created_at`),
  FOREIGN KEY (`id_proyecto`) REFERENCES `gup_proyectos`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`realizado_por`) REFERENCES `users`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

---

### Tabla: `gup_proyectos_categorias` (Opcional)
Categorización de proyectos para filtrado y búsqueda.

```sql
CREATE TABLE `gup_proyectos_categorias` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  `descripcion` text NULL,
  `icono` varchar(50) NULL COMMENT 'Clase CSS o nombre de icono',
  `color` varchar(7) NULL COMMENT 'Código hexadecimal',
  `activo` boolean DEFAULT true,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_nombre` (`nombre`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabla pivot para relación many-to-many
CREATE TABLE `gup_proyectos_categorias_pivot` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_proyecto` bigint(20) UNSIGNED NOT NULL,
  `id_categoria` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_proyecto_categoria` (`id_proyecto`, `id_categoria`),
  FOREIGN KEY (`id_proyecto`) REFERENCES `gup_proyectos`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`id_categoria`) REFERENCES `gup_proyectos_categorias`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

---

## Modelos Eloquent

### ProyectoComunitario.php
```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\Auditable;

class ProyectoComunitario extends Model
{
    use SoftDeletes, Auditable;

    protected $table = 'gup_proyectos';

    protected $fillable = [
        'id_junta',
        'id_comunidad',
        'titulo',
        'descripcion',
        'objetivo',
        'ubicacion',
        'presupuesto_estimado',
        'presupuesto_ejecutado',
        'fecha_inicio',
        'fecha_fin_estimada',
        'fecha_fin_real',
        'porcentaje_avance',
        'estado',
        'prioridad',
        'beneficiarios_estimados',
        'responsable_nombre',
        'responsable_contacto',
        'visible_publico',
        'created_by',
        'updated_by'
    ];

    protected $casts = [
        'presupuesto_estimado' => 'decimal:2',
        'presupuesto_ejecutado' => 'decimal:2',
        'fecha_inicio' => 'date',
        'fecha_fin_estimada' => 'date',
        'fecha_fin_real' => 'date',
        'visible_publico' => 'boolean',
        'porcentaje_avance' => 'integer',
        'beneficiarios_estimados' => 'integer'
    ];

    // Relaciones
    public function junta()
    {
        return $this->belongsTo(Junta::class, 'id_junta');
    }

    public function comunidad()
    {
        return $this->belongsTo(Comunidad::class, 'id_comunidad');
    }

    public function hitos()
    {
        return $this->hasMany(ProyectoHito::class, 'id_proyecto')->orderBy('orden');
    }

    public function documentos()
    {
        return $this->hasMany(ProyectoDocumento::class, 'id_proyecto');
    }

    public function comentarios()
    {
        return $this->hasMany(ProyectoComentario::class, 'id_proyecto')
            ->whereNull('id_comentario_padre')
            ->where('aprobado', true)
            ->latest();
    }

    public function calificaciones()
    {
        return $this->hasMany(ProyectoCalificacion::class, 'id_proyecto');
    }

    public function seguimiento()
    {
        return $this->hasMany(ProyectoSeguimiento::class, 'id_proyecto')->latest();
    }

    public function categorias()
    {
        return $this->belongsToMany(
            ProyectoCategoria::class,
            'gup_proyectos_categorias_pivot',
            'id_proyecto',
            'id_categoria'
        );
    }

    public function creador()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Accessors y Scopes
    public function getCalificacionPromedioAttribute()
    {
        return $this->calificaciones()->avg('calificacion') ?? 0;
    }

    public function getTotalComentariosAttribute()
    {
        return $this->comentarios()->count();
    }

    public function scopePublicos($query)
    {
        return $query->where('visible_publico', true);
    }

    public function scopeActivos($query)
    {
        return $query->whereIn('estado', ['aprobado', 'en_ejecucion']);
    }

    public function scopePorJunta($query, $juntaId)
    {
        return $query->where('id_junta', $juntaId);
    }
}
```

---

## Servicios (Service Layer)

### ProyectoService.php
```php
<?php

namespace App\Services;

use App\Models\ProyectoComunitario;
use App\Models\ProyectoSeguimiento;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProyectoService
{
    /**
     * Obtener proyectos con filtros
     */
    public function getProyectos($filters = [])
    {
        $query = ProyectoComunitario::with([
            'junta:id,name',
            'comunidad:id,name',
            'categorias:id,nombre,icono,color'
        ]);

        // Filtros
        if (!empty($filters['estado'])) {
            $query->where('estado', $filters['estado']);
        }

        if (!empty($filters['id_junta'])) {
            $query->where('id_junta', $filters['id_junta']);
        }

        if (!empty($filters['search'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('titulo', 'like', '%' . $filters['search'] . '%')
                  ->orWhere('descripcion', 'like', '%' . $filters['search'] . '%');
            });
        }

        if (isset($filters['visible_publico'])) {
            $query->where('visible_publico', $filters['visible_publico']);
        }

        // Ordenamiento
        $sortBy = $filters['sort_by'] ?? 'created_at';
        $sortOrder = $filters['sort_order'] ?? 'desc';
        $query->orderBy($sortBy, $sortOrder);

        return $query->paginate($filters['per_page'] ?? 15);
    }

    /**
     * Crear proyecto con seguimiento
     */
    public function crearProyecto(array $data, $userId)
    {
        return DB::transaction(function () use ($data, $userId) {
            $data['created_by'] = $userId;
            $proyecto = ProyectoComunitario::create($data);

            // Registrar en seguimiento
            ProyectoSeguimiento::create([
                'id_proyecto' => $proyecto->id,
                'tipo_evento' => 'creacion',
                'descripcion' => 'Proyecto creado: ' . $proyecto->titulo,
                'estado_nuevo' => $proyecto->estado,
                'realizado_por' => $userId
            ]);

            return $proyecto;
        });
    }

    /**
     * Actualizar estado del proyecto
     */
    public function actualizarEstado($proyectoId, $nuevoEstado, $userId)
    {
        return DB::transaction(function () use ($proyectoId, $nuevoEstado, $userId) {
            $proyecto = ProyectoComunitario::findOrFail($proyectoId);
            $estadoAnterior = $proyecto->estado;

            $proyecto->update([
                'estado' => $nuevoEstado,
                'updated_by' => $userId
            ]);

            // Registrar cambio
            ProyectoSeguimiento::create([
                'id_proyecto' => $proyecto->id,
                'tipo_evento' => 'cambio_estado',
                'descripcion' => "Estado cambiado de {$estadoAnterior} a {$nuevoEstado}",
                'estado_anterior' => $estadoAnterior,
                'estado_nuevo' => $nuevoEstado,
                'realizado_por' => $userId
            ]);

            return $proyecto->fresh();
        });
    }

    /**
     * Actualizar porcentaje de avance
     */
    public function actualizarAvance($proyectoId, $nuevoAvance, $userId)
    {
        return DB::transaction(function () use ($proyectoId, $nuevoAvance, $userId) {
            $proyecto = ProyectoComunitario::findOrFail($proyectoId);
            $avanceAnterior = $proyecto->porcentaje_avance;

            $proyecto->update([
                'porcentaje_avance' => $nuevoAvance,
                'updated_by' => $userId
            ]);

            ProyectoSeguimiento::create([
                'id_proyecto' => $proyecto->id,
                'tipo_evento' => 'actualizacion_avance',
                'descripcion' => "Avance actualizado del {$avanceAnterior}% al {$nuevoAvance}%",
                'avance_anterior' => $avanceAnterior,
                'avance_nuevo' => $nuevoAvance,
                'realizado_por' => $userId
            ]);

            return $proyecto->fresh();
        });
    }

    /**
     * Agregar comentario con moderación
     */
    public function agregarComentario($proyectoId, array $data)
    {
        $comentario = ProyectoComentario::create([
            'id_proyecto' => $proyectoId,
            'id_usuario' => $data['id_usuario'] ?? null,
            'id_ciudadano' => $data['id_ciudadano'] ?? null,
            'comentario' => $data['comentario'],
            'nombre_publico' => $data['nombre_publico'] ?? null,
            'email' => $data['email'] ?? null,
            'aprobado' => $data['auto_aprobar'] ?? false,
            'id_comentario_padre' => $data['id_comentario_padre'] ?? null
        ]);

        return $comentario;
    }

    /**
     * Calificar proyecto
     */
    public function calificarProyecto($proyectoId, $calificacion, $userId = null, $ciudadanoId = null)
    {
        // Verificar que no haya calificado antes
        $existe = ProyectoCalificacion::where('id_proyecto', $proyectoId)
            ->where(function ($q) use ($userId, $ciudadanoId) {
                if ($userId) {
                    $q->where('id_usuario', $userId);
                } else {
                    $q->where('id_ciudadano', $ciudadanoId);
                }
            })
            ->exists();

        if ($existe) {
            throw new \Exception('Ya has calificado este proyecto anteriormente');
        }

        return ProyectoCalificacion::create([
            'id_proyecto' => $proyectoId,
            'id_usuario' => $userId,
            'id_ciudadano' => $ciudadanoId,
            'calificacion' => $calificacion,
            'ip_address' => request()->ip()
        ]);
    }

    /**
     * Obtener estadísticas del proyecto
     */
    public function getEstadisticas($proyectoId)
    {
        $proyecto = ProyectoComunitario::with(['calificaciones', 'comentarios'])
            ->findOrFail($proyectoId);

        return [
            'calificacion_promedio' => round($proyecto->calificaciones->avg('calificacion'), 1),
            'total_calificaciones' => $proyecto->calificaciones->count(),
            'total_comentarios' => $proyecto->comentarios->count(),
            'porcentaje_avance' => $proyecto->porcentaje_avance,
            'presupuesto_ejecutado_porcentaje' => $proyecto->presupuesto_estimado > 0 
                ? round(($proyecto->presupuesto_ejecutado / $proyecto->presupuesto_estimado) * 100, 2)
                : 0
        ];
    }
}
```

---

## Controladores

### ProyectoController.php (Backend Admin)
```php
<?php

namespace App\Http\Controllers;

use App\Services\ProyectoService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProyectoController extends Controller
{
    protected $proyectoService;

    public function __construct(ProyectoService $proyectoService)
    {
        $this->proyectoService = $proyectoService;
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $proyectos = $this->proyectoService->getProyectos($request->all());
        return view('proyectos.index', compact('proyectos'));
    }

    public function show($id)
    {
        $proyecto = ProyectoComunitario::with([
            'junta', 'comunidad', 'hitos', 'documentos', 
            'comentarios', 'calificaciones', 'seguimiento'
        ])->findOrFail($id);
        
        $estadisticas = $this->proyectoService->getEstadisticas($id);
        
        return view('proyectos.show', compact('proyecto', 'estadisticas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_junta' => 'required|exists:gj_juntas,id',
            'titulo' => 'required|string|max:255',
            'descripcion' => 'required|string',
            // ... más validaciones
        ]);

        $proyecto = $this->proyectoService->crearProyecto($validated, Auth::id());
        
        return redirect()->route('proyectos.show', $proyecto->id)
            ->with('success', 'Proyecto creado exitosamente');
    }
}
```

### ProyectoPublicoController.php (Vista Pública)
```php
<?php

namespace App\Http\Controllers;

use App\Services\ProyectoService;
use Illuminate\Http\Request;

class ProyectoPublicoController extends Controller
{
    protected $proyectoService;

    public function __construct(ProyectoService $proyectoService)
    {
        $this->proyectoService = $proyectoService;
    }

    public function index(Request $request)
    {
        $filters = array_merge($request->all(), ['visible_publico' => true]);
        $proyectos = $this->proyectoService->getProyectos($filters);
        
        return view('proyectos.publico.index', compact('proyectos'));
    }

    public function show($id)
    {
        $proyecto = ProyectoComunitario::publicos()
            ->with(['junta', 'hitos', 'documentos' => function($q) {
                $q->where('visible_publico', true);
            }, 'comentarios.respuestas', 'calificaciones'])
            ->findOrFail($id);
        
        $estadisticas = $this->proyectoService->getEstadisticas($id);
        
        return view('proyectos.publico.show', compact('proyecto', 'estadisticas'));
    }

    public function comentar(Request $request, $id)
    {
        $validated = $request->validate([
            'comentario' => 'required|string|max:1000',
            'nombre_publico' => 'required_without:id_usuario|string|max:255',
            'email' => 'nullable|email'
        ]);

        $this->proyectoService->agregarComentario($id, $validated);
        
        return back()->with('success', 'Comentario enviado. Será publicado tras moderación.');
    }

    public function calificar(Request $request, $id)
    {
        $validated = $request->validate([
            'calificacion' => 'required|integer|between:1,5'
        ]);

        try {
            $this->proyectoService->calificarProyecto(
                $id, 
                $validated['calificacion'],
                Auth::id()
            );
            return back()->with('success', '¡Gracias por tu calificación!');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
```

---

## APIs REST

### Rutas API (routes/api_v1/proyectos.php)
```php
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\ProyectoApiController;

// Públicas (sin autenticación)
Route::prefix('proyectos')->group(function () {
    Route::get('/publicos', [ProyectoApiController::class, 'publicos']);
    Route::get('/publicos/{id}', [ProyectoApiController::class, 'showPublico']);
    Route::get('/publicos/{id}/estadisticas', [ProyectoApiController::class, 'estadisticas']);
});

// Privadas (con autenticación Sanctum)
Route::middleware('auth:sanctum')->prefix('proyectos')->group(function () {
    Route::get('/', [ProyectoApiController::class, 'index']);
    Route::post('/', [ProyectoApiController::class, 'store']);
    Route::get('/{id}', [ProyectoApiController::class, 'show']);
    Route::put('/{id}', [ProyectoApiController::class, 'update']);
    Route::delete('/{id}', [ProyectoApiController::class, 'destroy']);
    
    Route::post('/{id}/comentarios', [ProyectoApiController::class, 'agregarComentario']);
    Route::post('/{id}/calificar', [ProyectoApiController::class, 'calificar']);
    Route::post('/{id}/documentos', [ProyectoApiController::class, 'subirDocumento']);
    Route::put('/{id}/estado', [ProyectoApiController::class, 'cambiarEstado']);
    Route::put('/{id}/avance', [ProyectoApiController::class, 'actualizarAvance']);
});
```

### ProyectoApiController.php
```php
<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\ProyectoService;
use Illuminate\Http\Request;

class ProyectoApiController extends Controller
{
    protected $proyectoService;

    public function __construct(ProyectoService $proyectoService)
    {
        $this->proyectoService = $proyectoService;
    }

    public function publicos(Request $request)
    {
        $filters = array_merge($request->all(), ['visible_publico' => true]);
        $proyectos = $this->proyectoService->getProyectos($filters);
        
        return response()->json([
            'success' => true,
            'data' => $proyectos
        ]);
    }

    public function showPublico($id)
    {
        $proyecto = ProyectoComunitario::publicos()
            ->with(['junta:id,name', 'comunidad:id,name', 'categorias', 'hitos'])
            ->findOrFail($id);
        
        $estadisticas = $this->proyectoService->getEstadisticas($id);
        
        return response()->json([
            'success' => true,
            'data' => $proyecto,
            'estadisticas' => $estadisticas
        ]);
    }

    public function estadisticas($id)
    {
        $estadisticas = $this->proyectoService->getEstadisticas($id);
        
        return response()->json([
            'success' => true,
            'data' => $estadisticas
        ]);
    }

    // ... más métodos CRUD
}
```

---

## Vistas Frontend

### Dashboard Público (proyectos/publico/index.blade.php)
```blade
@extends('layouts.tabler')

@section('content')
<div class="container-xl py-4">
    <div class="page-header d-print-none">
        <div class="row align-items-center">
            <div class="col">
                <h2 class="page-title">Proyectos Comunitarios</h2>
                <p class="text-muted">Conoce los proyectos en ejecución en tu comunidad</p>
            </div>
        </div>
    </div>

    <!-- Filtros -->
    <div class="card mb-3">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control" placeholder="Buscar proyectos..." value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <select name="estado" class="form-select">
                        <option value="">Todos los estados</option>
                        <option value="planificacion">Planificación</option>
                        <option value="en_ejecucion">En Ejecución</option>
                        <option value="completado">Completado</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="id_junta" class="form-select">
                        <option value="">Todas las juntas</option>
                        @foreach($juntas as $junta)
                        <option value="{{ $junta->id }}">{{ $junta->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">Filtrar</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Grid de proyectos -->
    <div class="row row-cards">
        @forelse($proyectos as $proyecto)
        <div class="col-md-6 col-lg-4">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="badge bg-{{ $proyecto->estado === 'en_ejecucion' ? 'success' : 'secondary' }}">
                            {{ ucfirst($proyecto->estado) }}
                        </span>
                        <span class="text-muted">{{ $proyecto->porcentaje_avance }}%</span>
                    </div>
                    
                    <h3 class="card-title mb-2">{{ $proyecto->titulo }}</h3>
                    <p class="text-muted small mb-3">
                        <i class="ti ti-users"></i> {{ $proyecto->junta->name }}
                    </p>
                    
                    <p class="text-muted">{{ Str::limit($proyecto->descripcion, 120) }}</p>
                    
                    <!-- Barra de progreso -->
                    <div class="progress mb-3" style="height: 8px;">
                        <div class="progress-bar" role="progressbar" 
                             style="width: {{ $proyecto->porcentaje_avance }}%"
                             aria-valuenow="{{ $proyecto->porcentaje_avance }}" 
                             aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    
                    <!-- Calificación y comentarios -->
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            @for($i = 1; $i <= 5; $i++)
                                <i class="ti ti-star{{ $i <= $proyecto->calificacion_promedio ? '-filled' : '' }} text-warning"></i>
                            @endfor
                            <span class="text-muted small">({{ $proyecto->calificaciones->count() }})</span>
                        </div>
                        <div class="text-muted small">
                            <i class="ti ti-message-circle"></i> {{ $proyecto->comentarios->count() }}
                        </div>
                    </div>
                    
                    <a href="{{ route('proyectos.publico.show', $proyecto->id) }}" 
                       class="btn btn-primary w-100">
                        Ver Detalles
                    </a>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="card">
                <div class="card-body text-center py-5">
                    <i class="ti ti-folder-off text-muted" style="font-size: 3rem;"></i>
                    <p class="text-muted mt-3">No se encontraron proyectos</p>
                </div>
            </div>
        </div>
        @endforelse
    </div>

    <!-- Paginación -->
    <div class="mt-4">
        {{ $proyectos->links() }}
    </div>
</div>
@endsection
```

---

## Seguridad y Mejores Prácticas

### 1. Control de Acceso
- Usar **Policies** de Laravel para autorización granular
- Middleware para proteger rutas administrativas
- Validación de permisos por rol (Admin, Junta, Ciudadano)

### 2. Validación de Datos
- FormRequests dedicados para cada operación
- Sanitización de entradas HTML en comentarios
- Validación de tipos de archivo en documentos

### 3. Auditoría
- Trait `Auditable` en todos los modelos principales
- Registro de eventos en `gup_proyectos_seguimiento`
- Logging de acciones críticas

### 4. Performance
- Eager loading para evitar N+1
- Caché de estadísticas frecuentes (Redis)
- Índices en columnas de filtrado frecuente

### 5. Accesibilidad (WCAG 2.1 AA)
- Navegación por teclado completa
- Atributos ARIA en componentes dinámicos
- Contraste de colores adecuado
- Textos alternativos en imágenes

---

## Integraciones Futuras

1. **Sistema de Notificaciones**
   - Email/SMS al cambiar estado de proyecto
   - Alertas push para nuevos comentarios

2. **Geolocalización**
   - Mapa interactivo con ubicación de proyectos
   - Filtro por proximidad geográfica

3. **Reportes y Analytics**
   - Dashboard de métricas ejecutivas
   - Exportación de datos (Excel, PDF)

4. **Integración con Sistema de Votaciones**
   - Votación ciudadana para priorizar proyectos
   - Consultas públicas vinculantes

---

## Documentación API (OpenAPI/Swagger)

Incluir documentación completa en formato OpenAPI 3.0 con:
- Endpoints disponibles
- Modelos de datos (schemas)
- Ejemplos de request/response
- Códigos de error

---

## Consideraciones de Despliegue

1. **Base de Datos**
   - Migration files ordenados
   - Seeders con datos de ejemplo
   - Backup automático de documentos

2. **Storage**
   - Configurar `storage/app/public/proyectos/`
   - Symlink a `public/storage`
   - Límites de tamaño de archivo

3. **Jobs y Queues**
   - Procesamiento asíncrono de notificaciones
   - Generación de reportes en background

4. **Testing**
   - Tests unitarios de servicios
   - Tests de integración de APIs
   - Tests de features de vistas

---

## Conclusión

Este módulo proporciona una plataforma completa para la gestión y seguimiento transparente de proyectos comunitarios, cumpliendo con los siguientes objetivos:

✅ Consulta pública de proyectos  
✅ Seguimiento de estado y avance  
✅ Gestión de documentación  
✅ Sistema de comentarios y feedback  
✅ Calificación ciudadana  
✅ Auditoría completa de cambios  
✅ APIs REST versionadas  
✅ Accesibilidad y responsive design  

**Estimación de Implementación**: 2-3 semanas (1 desarrollador backend + 1 frontend)
