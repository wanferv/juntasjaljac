# Documentación Técnica - Módulo de Proyectos Comunitarios

## Índice

1. [Descripción General](#descripción-general)
2. [Arquitectura del Sistema](#arquitectura-del-sistema)
3. [Estructura de Base de Datos](#estructura-de-base-de-datos)
4. [Modelos y Relaciones](#modelos-y-relaciones)
5. [Servicios](#servicios)
6. [Controladores](#controladores)
7. [Rutas API](#rutas-api)
8. [Vistas](#vistas)
9. [Permisos y Seguridad](#permisos-y-seguridad)
10. [Flujos de Trabajo](#flujos-de-trabajo)
11. [Integración con otros Módulos](#integración-con-otros-módulos)

---

## Descripción General

El **Módulo de Proyectos Comunitarios** permite a las Juntas de Acción Comunal gestionar, documentar y hacer seguimiento a proyectos en ejecución en sus territorios. El módulo facilita la transparencia y participación ciudadana mediante:

- Gestión completa del ciclo de vida de proyectos
- Sistema de calificación y comentarios públicos
- Gestión documental asociada a proyectos
- Registro de hitos y seguimiento de avances
- Dashboard público para consulta ciudadana
- Sistema de auditoría completo

### Características Principales

- ✅ CRUD completo de proyectos
- ✅ Categorización flexible de proyectos
- ✅ Sistema de estados (planificación, aprobado, en ejecución, pausado, completado, cancelado)
- ✅ Gestión de presupuestos (estimado vs ejecutado)
- ✅ Calificaciones de 1 a 5 estrellas
- ✅ Sistema de comentarios con moderación
- ✅ Carga de documentos asociados
- ✅ Registro de hitos del proyecto
- ✅ Portal público responsive
- ✅ API REST versionada (v1)
- ✅ Auditoría automática de cambios

---

## Arquitectura del Sistema

### Patrón de Diseño

El módulo sigue la **arquitectura SOA (Service-Oriented Architecture)** de Laravel:

```
┌─────────────┐
│   Request   │
└──────┬──────┘
       │
       ▼
┌─────────────────┐
│   Controller    │ ◄── Maneja HTTP, valida entrada
└────────┬────────┘
         │
         ▼
┌─────────────────┐
│    Service      │ ◄── Lógica de negocio
└────────┬────────┘
         │
         ▼
┌─────────────────┐
│     Model       │ ◄── Interacción con BD
└────────┬────────┘
         │
         ▼
┌─────────────────┐
│    Database     │
└─────────────────┘
```

### Componentes

1. **Controladores**: 3 controladores especializados
   - `ProyectoController`: Administración (CRUD completo)
   - `ProyectoPublicoController`: Vista pública (consulta ciudadana)
   - `ProyectoApiController`: API REST v1

2. **Servicio**: `ProyectoService`
   - Centraliza lógica de negocio
   - Gestiona transacciones
   - Registra auditoría

3. **Modelos**: 7 modelos Eloquent
   - ProyectoComunitario (principal)
   - ProyectoHito
   - ProyectoDocumento
   - ProyectoComentario
   - ProyectoCalificacion
   - ProyectoSeguimiento
   - ProyectoCategoria

---

## Estructura de Base de Datos

### Diagrama Entidad-Relación

```
┌────────────────────────┐
│   gup_proyectos        │
│   (Proyecto Principal) │
├────────────────────────┤
│ id                     │
│ id_junta (FK)          │
│ id_comunidad (FK)      │
│ titulo                 │
│ descripcion            │
│ estado                 │
│ porcentaje_avance      │
│ presupuesto_estimado   │
│ presupuesto_ejecutado  │
│ ...                    │
└──────────┬─────────────┘
           │
           ├──► gup_proyectos_hitos
           ├──► gup_proyectos_documentos
           ├──► gup_proyectos_comentarios
           ├──► gup_proyectos_calificaciones
           ├──► gup_proyectos_seguimiento
           └──► gup_proyectos_categorias_pivot
```

### Tabla: `gup_proyectos`

Tabla principal que almacena la información de cada proyecto comunitario.

| Campo | Tipo | Descripción |
|-------|------|-------------|
| `id` | BIGINT UNSIGNED | ID autoincremental |
| `id_junta` | INT UNSIGNED | FK a `gj_ju_juntas` |
| `id_comunidad` | BIGINT UNSIGNED | FK a `gup_comunidades` (nullable) |
| `titulo` | VARCHAR(255) | Título del proyecto |
| `descripcion` | TEXT | Descripción detallada |
| `objetivo` | TEXT | Objetivos del proyecto (nullable) |
| `ubicacion` | TEXT | Ubicación física (nullable) |
| `presupuesto_estimado` | DECIMAL(15,2) | Presupuesto planificado (nullable) |
| `presupuesto_ejecutado` | DECIMAL(15,2) | Presupuesto gastado (default: 0) |
| `fecha_inicio` | DATE | Fecha de inicio (nullable) |
| `fecha_fin_estimada` | DATE | Fecha estimada de fin (nullable) |
| `fecha_fin_real` | DATE | Fecha real de finalización (nullable) |
| `porcentaje_avance` | TINYINT UNSIGNED | Avance 0-100% (default: 0) |
| `estado` | ENUM | planificacion, aprobado, en_ejecucion, pausado, completado, cancelado |
| `prioridad` | ENUM | baja, media, alta, critica |
| `beneficiarios_estimados` | INT | Cantidad de beneficiarios (nullable) |
| `responsable_nombre` | VARCHAR(255) | Nombre del responsable (nullable) |
| `responsable_contacto` | VARCHAR(255) | Contacto del responsable (nullable) |
| `visible_publico` | BOOLEAN | Si se muestra en vista pública (default: true) |
| `created_by` | BIGINT UNSIGNED | FK a `users` (nullable) |
| `updated_by` | BIGINT UNSIGNED | FK a `users` (nullable) |
| `created_at` | TIMESTAMP | Fecha de creación |
| `updated_at` | TIMESTAMP | Fecha de actualización |
| `deleted_at` | TIMESTAMP | Soft delete (nullable) |

**Índices:**
- `idx_proyecto_junta` en `id_junta`
- `idx_proyecto_comunidad` en `id_comunidad`
- `idx_proyecto_estado` en `estado`
- `idx_proyecto_visible` en `visible_publico`

### Tabla: `gup_proyectos_hitos`

Almacena los hitos o fases del proyecto.

| Campo | Tipo | Descripción |
|-------|------|-------------|
| `id` | BIGINT UNSIGNED | ID autoincremental |
| `proyecto_id` | BIGINT UNSIGNED | FK a `gup_proyectos` |
| `titulo` | VARCHAR(255) | Título del hito |
| `descripcion` | TEXT | Descripción (nullable) |
| `fecha_planificada` | DATE | Fecha planificada (nullable) |
| `fecha_cumplida` | DATE | Fecha real de cumplimiento (nullable) |
| `completado` | BOOLEAN | Si está completado (default: false) |
| `orden` | INT | Orden de visualización (nullable) |
| `created_at` | TIMESTAMP | |
| `updated_at` | TIMESTAMP | |

### Tabla: `gup_proyectos_documentos`

Gestiona archivos asociados al proyecto.

| Campo | Tipo | Descripción |
|-------|------|-------------|
| `id` | BIGINT UNSIGNED | ID autoincremental |
| `proyecto_id` | BIGINT UNSIGNED | FK a `gup_proyectos` |
| `nombre` | VARCHAR(255) | Nombre del documento |
| `descripcion` | TEXT | Descripción (nullable) |
| `ruta_archivo` | VARCHAR(500) | Ruta en storage |
| `tipo_mime` | VARCHAR(100) | Tipo MIME del archivo (nullable) |
| `tamano` | INT UNSIGNED | Tamaño en bytes (nullable) |
| `visible_publico` | BOOLEAN | Visibilidad pública (default: true) |
| `subido_por` | BIGINT UNSIGNED | FK a `users` (nullable) |
| `created_at` | TIMESTAMP | |
| `updated_at` | TIMESTAMP | |

### Tabla: `gup_proyectos_comentarios`

Sistema de comentarios con soporte para respuestas anidadas.

| Campo | Tipo | Descripción |
|-------|------|-------------|
| `id` | BIGINT UNSIGNED | ID autoincremental |
| `proyecto_id` | BIGINT UNSIGNED | FK a `gup_proyectos` |
| `comentario_padre_id` | BIGINT UNSIGNED | FK recursiva para respuestas (nullable) |
| `usuario_id` | BIGINT UNSIGNED | FK a `users` (nullable) |
| `nombre_autor` | VARCHAR(255) | Nombre si es anónimo |
| `email_autor` | VARCHAR(255) | Email si es anónimo (nullable) |
| `comentario` | TEXT | Contenido del comentario |
| `aprobado` | BOOLEAN | Requiere moderación (default: false) |
| `ip_address` | VARCHAR(45) | IP del autor (nullable) |
| `created_at` | TIMESTAMP | |
| `updated_at` | TIMESTAMP | |

### Tabla: `gup_proyectos_calificaciones`

Sistema de calificación de 1 a 5 estrellas.

| Campo | Tipo | Descripción |
|-------|------|-------------|
| `id` | BIGINT UNSIGNED | ID autoincremental |
| `proyecto_id` | BIGINT UNSIGNED | FK a `gup_proyectos` |
| `usuario_id` | BIGINT UNSIGNED | FK a `users` (nullable) |
| `calificacion` | TINYINT UNSIGNED | 1-5 estrellas |
| `comentario` | TEXT | Comentario opcional (nullable) |
| `ip_address` | VARCHAR(45) | IP del calificador (nullable) |
| `created_at` | TIMESTAMP | |
| `updated_at` | TIMESTAMP | |

**Índice único:** `unique_proyecto_usuario` en (`proyecto_id`, `usuario_id`)

### Tabla: `gup_proyectos_seguimiento`

Registro de auditoría de cambios de estado y acciones.

| Campo | Tipo | Descripción |
|-------|------|-------------|
| `id` | BIGINT UNSIGNED | ID autoincremental |
| `proyecto_id` | BIGINT UNSIGNED | FK a `gup_proyectos` |
| `usuario_id` | BIGINT UNSIGNED | FK a `users` (nullable) |
| `accion` | VARCHAR(50) | Tipo de acción |
| `estado_anterior` | VARCHAR(50) | Estado previo (nullable) |
| `estado_nuevo` | VARCHAR(50) | Estado nuevo (nullable) |
| `observaciones` | TEXT | Comentarios (nullable) |
| `datos_adicionales` | JSON | Metadata adicional (nullable) |
| `created_at` | TIMESTAMP | |

### Tabla: `gup_proyectos_categorias`

Catálogo de categorías de proyectos.

| Campo | Tipo | Descripción |
|-------|------|-------------|
| `id` | BIGINT UNSIGNED | ID autoincremental |
| `nombre` | VARCHAR(100) | Nombre de la categoría |
| `slug` | VARCHAR(100) | Slug URL-friendly |
| `descripcion` | TEXT | Descripción (nullable) |
| `icono` | VARCHAR(50) | Clase de ícono (nullable) |
| `color` | VARCHAR(7) | Color hexadecimal (nullable) |
| `activo` | BOOLEAN | Si está activa (default: true) |
| `orden` | INT | Orden de visualización (nullable) |
| `created_at` | TIMESTAMP | |
| `updated_at` | TIMESTAMP | |

**Categorías predefinidas:**
1. Infraestructura 🏗️
2. Educación 📚
3. Salud 🏥
4. Medio Ambiente 🌳
5. Deporte y Recreación ⚽
6. Cultura 🎭
7. Seguridad 🚨
8. Servicios Públicos 💡
9. Desarrollo Económico 💼
10. Tecnología 💻

### Tabla: `gup_proyectos_categorias_pivot`

Relación many-to-many entre proyectos y categorías.

| Campo | Tipo | Descripción |
|-------|------|-------------|
| `id` | BIGINT UNSIGNED | ID autoincremental |
| `proyecto_id` | BIGINT UNSIGNED | FK a `gup_proyectos` |
| `categoria_id` | BIGINT UNSIGNED | FK a `gup_proyectos_categorias` |
| `created_at` | TIMESTAMP | |

---

## Modelos y Relaciones

### ProyectoComunitario

**Ubicación:** `app/Models/ProyectoComunitario.php`

```php
class ProyectoComunitario extends Model
{
    use HasFactory, SoftDeletes, Auditable;
    
    protected $table = 'gup_proyectos';
    
    // Relaciones
    public function junta() // BelongsTo
    public function comunidad() // BelongsTo
    public function hitos() // HasMany
    public function documentos() // HasMany
    public function comentarios() // HasMany
    public function calificaciones() // HasMany
    public function seguimiento() // HasMany
    public function categorias() // BelongsToMany
    public function creador() // BelongsTo (User)
    public function actualizador() // BelongsTo (User)
}
```

**Accessors:**
- `calificacion_promedio`: Calcula promedio de calificaciones
- `total_comentarios`: Cuenta comentarios aprobados
- `total_calificaciones`: Cuenta total de calificaciones
- `presupuesto_ejecutado_porcentaje`: Porcentaje ejecutado del presupuesto
- `estado_color`: Retorna color Bootstrap según estado

**Scopes:**
- `publicos()`: Filtra proyectos visibles públicamente
- `activos()`: Filtra proyectos no cancelados/completados
- `porJunta($juntaId)`: Filtra por junta específica
- `porEstado($estado)`: Filtra por estado
- `buscar($termino)`: Búsqueda full-text en título/descripción

### ProyectoHito

```php
class ProyectoHito extends Model
{
    protected $table = 'gup_proyectos_hitos';
    
    public function proyecto() // BelongsTo
}
```

### ProyectoDocumento

```php
class ProyectoDocumento extends Model
{
    protected $table = 'gup_proyectos_documentos';
    
    public function proyecto() // BelongsTo
    public function subidoPor() // BelongsTo (User)
}
```

### ProyectoComentario

```php
class ProyectoComentario extends Model
{
    protected $table = 'gup_proyectos_comentarios';
    
    public function proyecto() // BelongsTo
    public function usuario() // BelongsTo
    public function padre() // BelongsTo (auto-referencia)
    public function respuestas() // HasMany (auto-referencia)
}
```

### ProyectoCalificacion

```php
class ProyectoCalificacion extends Model
{
    protected $table = 'gup_proyectos_calificaciones';
    
    public function proyecto() // BelongsTo
    public function usuario() // BelongsTo
}
```

### ProyectoSeguimiento

```php
class ProyectoSeguimiento extends Model
{
    protected $table = 'gup_proyectos_seguimiento';
    protected $casts = ['datos_adicionales' => 'array'];
    
    public function proyecto() // BelongsTo
    public function usuario() // BelongsTo
}
```

### ProyectoCategoria

```php
class ProyectoCategoria extends Model
{
    protected $table = 'gup_proyectos_categorias';
    
    public function proyectos() // BelongsToMany
    
    // Scope
    public function scopeActivas($query)
}
```

---

## Servicios

### ProyectoService

**Ubicación:** `app/Services/ProyectoService.php`

Centraliza toda la lógica de negocio del módulo.

#### Métodos Principales

##### `getProyectos(array $filters = [])`

Obtiene listado paginado de proyectos con filtros opcionales.

**Parámetros:**
- `$filters['buscar']`: Búsqueda por título/descripción
- `$filters['estado']`: Filtrar por estado
- `$filters['id_junta']`: Filtrar por junta
- `$filters['categoria_id']`: Filtrar por categoría
- `$filters['visible_publico']`: Solo públicos (bool)
- `$filters['per_page']`: Registros por página (default: 15)

**Retorna:** `LengthAwarePaginator`

```php
$proyectos = $proyectoService->getProyectos([
    'estado' => 'en_ejecucion',
    'id_junta' => 5,
    'per_page' => 20
]);
```

##### `getProyecto(int $id)`

Obtiene un proyecto con todas sus relaciones cargadas.

**Eager Loading:**
- junta
- comunidad
- hitos
- documentos
- comentarios.respuestas
- calificaciones
- categorias

##### `crearProyecto(array $data, int $userId)`

Crea un nuevo proyecto con transacción.

**Proceso:**
1. Validación de datos
2. Creación del proyecto
3. Asociación de categorías
4. Registro en seguimiento
5. Log de auditoría

**Retorna:** `ProyectoComunitario`

##### `actualizarProyecto(int $id, array $data, int $userId)`

Actualiza un proyecto existente.

**Proceso:**
1. Encuentra proyecto
2. Actualiza campos
3. Sincroniza categorías
4. Registra seguimiento
5. Log de auditoría

##### `eliminarProyecto(int $id, int $userId)`

Elimina un proyecto (soft delete).

**Proceso:**
1. Soft delete del proyecto
2. Registro en seguimiento
3. Log de auditoría

##### `actualizarEstado(int $proyectoId, string $nuevoEstado, string $observaciones, int $userId)`

Cambia el estado del proyecto.

**Estados válidos:**
- `planificacion`
- `aprobado`
- `en_ejecucion`
- `pausado`
- `completado`
- `cancelado`

**Proceso:**
1. Valida estado
2. Guarda estado anterior
3. Actualiza proyecto
4. Registra cambio en seguimiento

##### `actualizarAvance(int $proyectoId, int $porcentaje, float $presupuestoEjecutado, string $observaciones, int $userId)`

Actualiza el avance y presupuesto ejecutado.

**Validaciones:**
- Porcentaje entre 0 y 100
- Presupuesto ejecutado >= 0

##### `agregarComentario(int $proyectoId, array $data)`

Agrega un comentario al proyecto.

**Campos requeridos:**
- `comentario`: Texto del comentario
- `nombre_autor`: Nombre (si no está autenticado)
- `email_autor`: Email (opcional)
- `usuario_id`: ID usuario (opcional)
- `comentario_padre_id`: ID comentario padre (opcional, para respuestas)

**Moderación:** Los comentarios requieren aprobación (`aprobado = false`)

##### `aprobarComentario(int $comentarioId, int $userId)`

Aprueba un comentario para publicación.

##### `calificarProyecto(int $proyectoId, int $calificacion, int $usuarioId, string $comentario = null)`

Permite a un usuario calificar el proyecto.

**Validaciones:**
- Calificación entre 1 y 5
- Un usuario solo puede calificar una vez (constraint único)

##### `subirDocumento(int $proyectoId, array $data, int $userId)`

Sube un documento al proyecto.

**Campos:**
- `archivo`: UploadedFile
- `nombre`: Nombre del documento
- `descripcion`: Descripción (opcional)
- `visible_publico`: Visibilidad (default: true)

**Storage:** `storage/app/public/proyectos/{proyecto_id}/`

##### `getEstadisticas(int $proyectoId)`

Obtiene estadísticas del proyecto.

**Retorna:**
```php
[
    'total_hitos' => 5,
    'hitos_completados' => 3,
    'total_documentos' => 8,
    'total_comentarios' => 15,
    'comentarios_pendientes' => 2,
    'total_calificaciones' => 23,
    'calificacion_promedio' => 4.2
]
```

---

## Controladores

### ProyectoController (Administrativo)

**Ubicación:** `app/Http/Controllers/ProyectoController.php`

**Middleware:** `auth` (requiere autenticación)

**Rutas:**

| Método | Ruta | Acción | Descripción |
|--------|------|--------|-------------|
| GET | `/admin/proyectos` | `index` | Listado con filtros |
| GET | `/admin/proyectos/create` | `create` | Formulario de creación |
| POST | `/admin/proyectos` | `store` | Guardar nuevo proyecto |
| GET | `/admin/proyectos/{id}` | `show` | Ver detalle |
| GET | `/admin/proyectos/{id}/edit` | `edit` | Formulario de edición |
| PUT | `/admin/proyectos/{id}` | `update` | Actualizar proyecto |
| DELETE | `/admin/proyectos/{id}` | `destroy` | Eliminar proyecto |
| POST | `/admin/proyectos/{id}/estado` | `cambiarEstado` | Cambiar estado |
| POST | `/admin/proyectos/{id}/avance` | `actualizarAvance` | Actualizar avance |
| POST | `/admin/proyectos/{id}/documentos` | `subirDocumento` | Subir documento |

**Validaciones:**

```php
// Validación en store/update
[
    'id_junta' => 'required|exists:gj_ju_juntas,id',
    'id_comunidad' => 'nullable|exists:gup_comunidades,id',
    'titulo' => 'required|string|max:255',
    'descripcion' => 'required|string',
    'estado' => 'required|in:planificacion,aprobado,en_ejecucion,pausado,completado,cancelado',
    'prioridad' => 'required|in:baja,media,alta,critica',
    'categorias' => 'nullable|array',
    'categorias.*' => 'exists:gup_proyectos_categorias,id'
]
```

### ProyectoPublicoController

**Ubicación:** `app/Http/Controllers/ProyectoPublicoController.php`

**Middleware:** Ninguno (acceso público)

**Rutas:**

| Método | Ruta | Acción | Descripción |
|--------|------|--------|-------------|
| GET | `/proyectos` | `index` | Listado público |
| GET | `/proyectos/{id}` | `show` | Vista detallada pública |
| POST | `/proyectos/{id}/comentar` | `comentar` | Agregar comentario |
| POST | `/proyectos/{id}/calificar` | `calificar` | Calificar proyecto |

**Características:**
- Solo muestra proyectos con `visible_publico = true`
- Los comentarios requieren moderación
- Sistema de calificación con AJAX
- Responsive design

### ProyectoApiController (API REST v1)

**Ubicación:** `app/Http/Controllers/Api/V1/ProyectoApiController.php`

**Base URL:** `/api/v1/proyectos`

#### Endpoints Públicos

**GET `/api/v1/proyectos/publicos`**

Listado de proyectos públicos.

**Query Parameters:**
- `buscar`: Búsqueda por texto
- `estado`: Filtrar por estado
- `id_junta`: Filtrar por junta
- `categoria_id`: Filtrar por categoría
- `per_page`: Registros por página

**Response:**
```json
{
    "success": true,
    "data": {
        "current_page": 1,
        "data": [
            {
                "id": 1,
                "titulo": "Pavimentación Calle Principal",
                "descripcion": "...",
                "estado": "en_ejecucion",
                "porcentaje_avance": 65,
                "junta": {
                    "id": 5,
                    "name": "JAC El Ejemplo"
                },
                "categorias": [...],
                "calificacion_promedio": 4.5,
                "total_comentarios": 12
            }
        ],
        "total": 50,
        "per_page": 15
    }
}
```

**GET `/api/v1/proyectos/publicos/{id}`**

Detalle de proyecto específico.

**Response:**
```json
{
    "success": true,
    "data": {
        "id": 1,
        "titulo": "...",
        "descripcion": "...",
        "objetivo": "...",
        "ubicacion": "...",
        "estado": "en_ejecucion",
        "porcentaje_avance": 65,
        "presupuesto_estimado": 50000000,
        "presupuesto_ejecutado": 32500000,
        "junta": {...},
        "comunidad": {...},
        "categorias": [...],
        "hitos": [...],
        "documentos": [...],
        "comentarios": [...],
        "estadisticas": {
            "calificacion_promedio": 4.5,
            "total_calificaciones": 23,
            "total_comentarios": 15
        }
    }
}
```

**GET `/api/v1/proyectos/publicos/{id}/estadisticas`**

Estadísticas del proyecto.

#### Endpoints Privados (requieren autenticación Sanctum)

**GET `/api/v1/proyectos`**

Listado completo (incluye privados).

**POST `/api/v1/proyectos`**

Crear proyecto.

**GET `/api/v1/proyectos/{id}`**

Ver proyecto (incluye datos privados).

**PUT `/api/v1/proyectos/{id}`**

Actualizar proyecto.

**DELETE `/api/v1/proyectos/{id}`**

Eliminar proyecto.

**POST `/api/v1/proyectos/{id}/estado`**

Cambiar estado.

**POST `/api/v1/proyectos/{id}/avance`**

Actualizar avance.

**POST `/api/v1/proyectos/{id}/documentos`**

Subir documento (multipart/form-data).

**POST `/api/v1/proyectos/{id}/comentarios`**

Agregar comentario.

**POST `/api/v1/proyectos/{id}/calificar`**

Calificar proyecto.

---

## Vistas

### Vistas Administrativas

**Ubicación:** `resources/views/proyectos/`

#### index.blade.php

Listado administrativo de proyectos.

**Características:**
- Tabla responsive con Tabler CSS
- Filtros avanzados (búsqueda, estado, junta, categoría)
- Indicadores visuales de estado y prioridad
- Barras de progreso de avance
- Botones de acción (ver, editar, eliminar)
- Paginación
- SweetAlert2 para confirmaciones

**Componentes:**
- Formulario de filtros (4 campos)
- Tabla con 8 columnas
- Badges de estado con colores dinámicos
- Progress bars para avance
- Tooltips en botones de acción

#### create.blade.php

Formulario de creación de proyecto.

**Layout:** 2 columnas (8-4 en desktop)

**Columna Principal (izquierda):**
- Card: Información básica (título, descripción, objetivo, ubicación)
- Card: Presupuesto y cronograma (4 campos)
- Card: Responsable (nombre, contacto)

**Columna Sidebar (derecha):**
- Card: Clasificación (junta, comunidad, estado, prioridad, categorías)
- Card: Visibilidad (checkbox público/privado)
- Card: Botones de acción

**Validación:** Client-side y server-side

#### edit.blade.php

Formulario de edición (similar a create).

**Diferencias:**
- Usa método PUT
- Datos prellenados con valores actuales
- Título incluye nombre del proyecto
- Botón "Actualizar Proyecto"

#### show.blade.php

Vista detallada del proyecto (administrativo).

**Layout:** 2 columnas (8-4)

**Columna Principal:**
- Card: Información del proyecto (descripción, objetivo, ubicación, responsable)
- Card: Progreso (barra de avance, barra de presupuesto)
- Card: Documentos (listado con botón de descarga)
- Card: Comentarios (con moderación)

**Columna Sidebar:**
- Card: Estadísticas (calificaciones, comentarios, documentos)
- Card: Datos generales (junta, comunidad, categorías, presupuesto, fechas)
- Card: Acciones rápidas (cambiar estado, actualizar avance, ver público)

**Modales:**
1. Modal Cambiar Estado
2. Modal Actualizar Avance
3. Modal Subir Documento

### Vistas Públicas

**Ubicación:** `resources/views/proyectos/publico/`

#### index.blade.php

Portal público de proyectos.

**Características:**
- Grid de cards responsive (3 columnas en desktop, 1 en móvil)
- Filtros simplificados (búsqueda, estado, junta)
- Cards con:
  - Badge de estado
  - Título enlazado
  - Nombre de la junta
  - Categorías (badges con color)
  - Descripción resumida
  - Barra de progreso
  - Calificación con estrellas
  - Contador de comentarios
  - **Enlace de texto** en lugar de botón: "Ver detalles del proyecto →"
- Paginación

#### show.blade.php

Vista detallada pública.

**Características:**
- Información completa del proyecto
- Sistema de calificación interactivo (JavaScript)
- Formulario de comentarios
- Lista de hitos
- Documentos públicos descargables
- Estadísticas visuales
- SweetAlert2 para feedback

**JavaScript:**
- Rating por estrellas (hover + click)
- Envío AJAX de calificación
- Validación de formulario

---

## Permisos y Seguridad

### Sistema de Permisos

**Tabla:** `permissions` (Spatie Laravel Permission)

**Permisos definidos:**

| Nombre | Descripción | Uso |
|--------|-------------|-----|
| `proyectos.gestionar` | Gestionar proyectos comunitarios | Menú admin |
| `proyectos.ver` | Ver proyectos comunitarios | Consulta general |
| `proyectos.crear` | Crear proyectos comunitarios | Botón crear |
| `proyectos.editar` | Editar proyectos comunitarios | Botón editar |
| `proyectos.eliminar` | Eliminar proyectos comunitarios | Botón eliminar |
| `proyectos.cambiar_estado` | Cambiar estado de proyectos | Modal estado |
| `proyectos.subir_documentos` | Subir documentos a proyectos | Upload docs |
| `proyectos.moderar_comentarios` | Moderar comentarios de proyectos | Aprobar comentarios |
| `proyectos.ver_estadisticas` | Ver estadísticas de proyectos | Dashboard stats |

### Guards

El sistema usa dos guards:
- `web`: Para sesiones web
- `sanctum`: Para API tokens

Los permisos se crean para ambos guards.

### Asignación de Roles

**Seeder:** `ProyectosPermissionsSeeder`

```bash
php artisan db:seed --class=ProyectosPermissionsSeeder
```

**Asignaciones por defecto:**

- **Rol Admin:** Todos los permisos
- **Rol Consultor:** `proyectos.ver`, `proyectos.ver_estadisticas`
- **Rol Gestor de Junta:** `proyectos.ver`, `proyectos.crear`, `proyectos.editar`, `proyectos.subir_documentos`, `proyectos.ver_estadisticas`

### Protección de Rutas

**Web:**
```php
Route::middleware(['auth'])->prefix('admin/proyectos')->group(function () {
    // Rutas protegidas
});
```

**API:**
```php
Route::middleware('auth:sanctum')->group(function () {
    // Endpoints privados
});
```

### Validación de Entrada

- **CSRF Protection:** Todos los formularios POST/PUT/DELETE
- **Validación Laravel:** Rules en controladores
- **Sanitización:** Datos filtrados antes de persistir
- **SQL Injection:** Prevenido por Eloquent ORM

### Auditoría

**Trait:** `Auditable` en `ProyectoComunitario`

**Registro automático:**
- Cada creación
- Cada actualización
- Cada eliminación

**Tabla:** `gup_audit_logs`

**Información registrada:**
- Usuario que ejecutó la acción
- Modelo afectado
- Valores antiguos y nuevos
- Timestamp
- IP address
- Correlation ID

---

## Flujos de Trabajo

### Flujo 1: Crear Proyecto

```
Usuario Admin
    │
    ├─► Accede a /admin/proyectos
    │
    ├─► Click "Nuevo Proyecto"
    │
    ├─► Llena formulario en /admin/proyectos/create
    │   ├─ Información básica
    │   ├─ Presupuesto y fechas
    │   ├─ Responsable
    │   ├─ Clasificación
    │   └─ Categorías
    │
    ├─► Submit (POST /admin/proyectos)
    │
    ├─► ProyectoController::store
    │   ├─ Validación de datos
    │   ├─ ProyectoService::crearProyecto
    │   │   ├─ DB::transaction
    │   │   ├─ Crear proyecto
    │   │   ├─ Asociar categorías
    │   │   ├─ Registrar seguimiento
    │   │   └─ Log auditoría
    │   └─ Retornar proyecto
    │
    └─► Redirect a /admin/proyectos/{id}
        └─ Mensaje: "Proyecto creado exitosamente"
```

### Flujo 2: Calificar Proyecto (Público)

```
Ciudadano
    │
    ├─► Accede a /proyectos
    │
    ├─► Click en proyecto
    │
    ├─► Vista /proyectos/{id}
    │   └─ Sistema de estrellas visible
    │
    ├─► Click en estrella (1-5)
    │
    ├─► JavaScript captura evento
    │   ├─ Muestra estrellas resaltadas
    │   └─ Confirma con modal (opcional)
    │
    ├─► Submit AJAX (POST /proyectos/{id}/calificar)
    │
    ├─► ProyectoPublicoController::calificar
    │   ├─ Validación (usuario autenticado, calificación 1-5)
    │   ├─ ProyectoService::calificarProyecto
    │   │   ├─ Verificar si ya calificó
    │   │   ├─ Crear/actualizar calificación
    │   │   └─ Recalcular promedio
    │   └─ Retornar JSON success
    │
    └─► JavaScript actualiza UI
        ├─ Muestra mensaje "¡Gracias por calificar!"
        └─ Actualiza promedio en pantalla
```

### Flujo 3: Cambiar Estado (Admin)

```
Admin
    │
    ├─► En vista /admin/proyectos/{id}
    │
    ├─► Click "Cambiar Estado"
    │
    ├─► Modal se abre
    │   ├─ Select con estados
    │   └─ Textarea para observaciones
    │
    ├─► Selecciona nuevo estado
    │
    ├─► Submit modal (POST /admin/proyectos/{id}/estado)
    │
    ├─► ProyectoController::cambiarEstado
    │   ├─ Validación
    │   ├─ ProyectoService::actualizarEstado
    │   │   ├─ DB::transaction
    │   │   ├─ Guardar estado anterior
    │   │   ├─ Actualizar proyecto
    │   │   ├─ Registrar en seguimiento
    │   │   │   ├─ estado_anterior
    │   │   │   ├─ estado_nuevo
    │   │   │   └─ observaciones
    │   │   └─ Log auditoría
    │   └─ Retornar success
    │
    └─► Redirect a /admin/proyectos/{id}
        └─ Mensaje: "Estado actualizado a: {nuevo_estado}"
```

### Flujo 4: Agregar Comentario (Público)

```
Visitante
    │
    ├─► En vista /proyectos/{id}
    │
    ├─► Scroll a sección comentarios
    │
    ├─► Llena formulario
    │   ├─ Nombre (si no autenticado)
    │   ├─ Email (opcional)
    │   └─ Comentario
    │
    ├─► Submit (POST /proyectos/{id}/comentar)
    │
    ├─► ProyectoPublicoController::comentar
    │   ├─ Validación
    │   ├─ ProyectoService::agregarComentario
    │   │   ├─ Crear comentario con aprobado=false
    │   │   ├─ Guardar IP
    │   │   └─ Registrar en seguimiento
    │   └─ Retornar success
    │
    └─► Redirect a /proyectos/{id}
        └─ Mensaje: "Tu comentario está pendiente de aprobación"
```

**Admin modera:**
```
Admin
    │
    ├─► Ve comentarios pendientes en /admin/proyectos/{id}
    │
    ├─► Revisa comentario
    │
    ├─► Click "Aprobar"
    │
    ├─► ProyectoService::aprobarComentario
    │   ├─ Actualiza aprobado=true
    │   └─ Log auditoría
    │
    └─► Comentario ahora visible públicamente
```

---

## Integración con otros Módulos

### Integración con Juntas

**Modelo:** `Junta` (`gj_ju_juntas`)

**Relación:**
```php
// En ProyectoComunitario
public function junta()
{
    return $this->belongsTo(Junta::class, 'id_junta');
}
```

**Uso:**
- Filtrado de proyectos por junta
- Visualización de datos de la junta en vistas
- Restricción de acceso por junta (futuro)

### Integración con Comunidades

**Modelo:** `Comunidad` (`gup_comunidades`)

**Relación:**
```php
public function comunidad()
{
    return $this->belongsTo(Comunidad::class, 'id_comunidad');
}
```

**Uso:**
- Asignación opcional de comunidad beneficiaria
- Segmentación de proyectos por comunidad

### Integración con Usuarios

**Modelo:** `User`

**Relaciones:**
```php
public function creador()
{
    return $this->belongsTo(User::class, 'created_by');
}

public function actualizador()
{
    return $this->belongsTo(User::class, 'updated_by');
}
```

**Uso:**
- Autoría de proyectos
- Sistema de permisos
- Calificaciones y comentarios

### Integración con Sistema de Auditoría

**Trait:** `Auditable`

**Configuración:**
```php
use App\Traits\Auditable;

class ProyectoComunitario extends Model
{
    use Auditable;
}
```

**Registros automáticos:**
- `created`: Al crear proyecto
- `updated`: Al actualizar proyecto
- `deleted`: Al eliminar proyecto

**Jobs:** `WriteAuditLog` (asíncrono)

### Integración con Storage

**Disk:** `public`

**Estructura:**
```
storage/app/public/
└── proyectos/
    ├── 1/
    │   ├── documento1.pdf
    │   └── documento2.jpg
    ├── 2/
    │   └── plano.dwg
    └── ...
```

**Acceso público:**
```
http://dominio.com/storage/proyectos/1/documento1.pdf
```

### Integración con MenuService

**Archivo:** `app/Services/MenuService.php`

**Configuración:**
```php
[
    'label' => 'Proyectos Comunitarios',
    'icon'  => 'ti ti-building-community',
    'permiso' => null,
    'children' => [
        [
            'label'   => 'Ver Proyectos',
            'icon'    => 'ti ti-eye',
            'route'   => 'proyectos.publico.index',
            'permiso' => null,
        ],
        [
            'label'   => 'Administrar Proyectos',
            'icon'    => 'ti ti-settings',
            'route'   => 'proyectos.index',
            'permiso' => 'proyectos.gestionar',
        ],
    ]
],
```

---

## Configuración y Deployment

### Requisitos

- PHP 8.1+
- Laravel 12+
- MySQL 5.7+ / MariaDB 10.3+
- Composer
- Node.js 18+ (para assets)
- Storage con permisos de escritura

### Instalación

1. **Ejecutar migración:**
```bash
php artisan migrate
```

2. **Ejecutar seeders:**
```bash
php artisan db:seed --class=ProyectoCategoriasSeeder
php artisan db:seed --class=ProyectosPermissionsSeeder
```

3. **Crear symlink de storage:**
```bash
php artisan storage:link
```

4. **Compilar assets:**
```bash
npm install
npm run build
```

### Configuración de Storage

**En `.env`:**
```env
FILESYSTEM_DISK=public
```

**Verificar permisos:**
```bash
chmod -R 775 storage/app/public
```

### Cache y Optimización

```bash
# Cachear rutas
php artisan route:cache

# Cachear config
php artisan config:cache

# Cachear vistas
php artisan view:cache

# Optimizar autoloader
composer dump-autoload -o
```

### Tareas Programadas (Futuro)

Posibles cron jobs:
- Generar reportes mensuales de proyectos
- Enviar notificaciones de proyectos próximos a completar
- Limpiar documentos huérfanos

---

## Testing

### Tests Recomendados

#### Unit Tests

```php
// tests/Unit/ProyectoServiceTest.php
public function test_crear_proyecto()
public function test_actualizar_estado()
public function test_calcular_calificacion_promedio()
```

#### Feature Tests

```php
// tests/Feature/ProyectoControllerTest.php
public function test_index_muestra_proyectos()
public function test_create_muestra_formulario()
public function test_store_crea_proyecto()
public function test_usuario_no_autorizado_no_puede_crear()

// tests/Feature/ProyectoPublicoControllerTest.php
public function test_index_publico_solo_muestra_visibles()
public function test_calificar_proyecto_autenticado()
public function test_comentar_proyecto_anonimo()
```

#### API Tests

```php
// tests/Feature/Api/ProyectoApiTest.php
public function test_listado_publico_retorna_json()
public function test_crear_proyecto_requiere_autenticacion()
public function test_actualizar_proyecto_valida_datos()
```

---

## Troubleshooting

### Problema: Error de permisos al subir archivos

**Síntoma:** Error 500 al subir documentos

**Solución:**
```bash
chmod -R 775 storage/app/public
php artisan storage:link
```

### Problema: Las calificaciones no se actualizan

**Síntoma:** El promedio no cambia después de calificar

**Solución:** Verificar accessor en modelo:
```php
public function getCalificacionPromedioAttribute()
{
    return $this->calificaciones()->avg('calificacion') ?? 0;
}
```

### Problema: Los comentarios no aparecen

**Síntoma:** Comentario guardado pero no visible

**Solución:** Los comentarios requieren aprobación. Verificar:
```php
$comentarios = $proyecto->comentarios()->where('aprobado', true)->get();
```

### Problema: Error en tabla de juntas

**Síntoma:** SQLSTATE[42S02]: Table 'gj_juntas' not found

**Solución:** La tabla correcta es `gj_ju_juntas`. Verificar en:
- Migración
- Validaciones del controlador
- Relación en modelo Junta

---

## Mejoras Futuras

### Funcionalidades Planificadas

1. **Dashboard de Estadísticas Avanzadas**
   - Gráficos de proyectos por estado
   - Timeline de proyectos
   - Mapa geolocalizado

2. **Notificaciones**
   - Email cuando proyecto cambia de estado
   - Push notifications para comentarios nuevos
   - Alertas de proyectos atrasados

3. **Exportación de Datos**
   - PDF de proyecto completo
   - Excel con listado de proyectos
   - CSV para análisis

4. **Sistema de Tareas/Checklist**
   - Lista de tareas por proyecto
   - Asignación a usuarios
   - Notificaciones de vencimiento

5. **Galería de Fotos**
   - Subida múltiple de imágenes
   - Galería con lightbox
   - Comparación antes/después

6. **Integración con Redes Sociales**
   - Compartir proyecto en Facebook/Twitter
   - Widgets embebibles

7. **Sistema de Votación**
   - Ciudadanos votan proyectos prioritarios
   - Integración con módulo de votaciones

8. **App Móvil**
   - React Native / Flutter
   - Notificaciones push
   - Offline-first

---

## Glosario

- **Proyecto Comunitario:** Iniciativa de mejora en el territorio de una JAC
- **Hito:** Fase o etapa importante dentro de un proyecto
- **JAC:** Junta de Acción Comunal
- **Soft Delete:** Eliminación lógica (registro marcado pero no borrado físicamente)
- **Eager Loading:** Carga anticipada de relaciones para evitar N+1
- **Scope:** Método de consulta reutilizable en Eloquent
- **Accessor:** Método que transforma un atributo al recuperarlo
- **Trait:** Mecanismo de reutilización de código en PHP
- **Middleware:** Filtro de HTTP requests
- **Guard:** Método de autenticación (web, api, sanctum)
- **Seeder:** Clase que puebla la BD con datos iniciales
- **Migration:** Versionado de esquema de BD

---

## Contacto y Soporte

**Desarrollador:** Sistema de Gestión Poblacional  
**Versión:** 1.0.0  
**Fecha:** Noviembre 2025  

**Documentos Relacionados:**
- `docs/MODULO_PROYECTOS_COMUNITARIOS.md` - Especificación técnica inicial
- `docs/api-proyectos-v1.yaml` - Documentación OpenAPI (si existe)
- `.github/copilot-instructions.md` - Directrices del proyecto

**Repositorio:** alexandergamboa00/juntasjaljac

---

*Esta documentación técnica sirve como base para la creación del Manual de Usuario y capacitación de personal.*
