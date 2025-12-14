# Portal Público de Solicitudes - Documentación Técnica

## Descripción General

El **Portal Público de Solicitudes** permite a los ciudadanos miembros de Juntas de Acción Comunal:
- Autenticarse usando el código QR de su carnet de miembro
- Crear solicitudes a las juntas en las que están inscritos
- Consultar el estado de sus solicitudes
- Calificar solicitudes resueltas

## Arquitectura

### Componentes Principales

```
Portal Público
├── Autenticación QR
│   ├── Escaneo de código QR (html5-qrcode)
│   ├── Validación de URL firmada
│   ├── Verificación de cédula
│   └── Validación de estado activo del miembro
│
├── Backend (RESTful API + Servicios)
│   ├── SolicitudPublicaController (Rutas Web)
│   ├── SolicitudPublicaApiController (API V1)
│   └── SolicitudPublicaService (Lógica de negocio)
│
├── Frontend (Blade + Alpine.js + Bootstrap)
│   ├── Login con QR Scanner
│   ├── Dashboard con estadísticas
│   ├── Formulario de creación
│   └── Listado con filtros
│
└── Seguridad
    ├── PortalAuthMiddleware
    ├── Sesiones PHP
    └── CSRF Protection
```

## Flujo de Autenticación

### 1. Login con QR

**Ruta:** `/portal/solicitudes/login`

**Proceso:**

1. Usuario ingresa número de cédula
2. Usuario hace clic en "Escanear QR"
3. Se activa la cámara usando `html5-qrcode`
4. Se escanea el QR del carnet de miembro
5. El QR contiene una URL firmada: `/verificar-credencial/{id}?signature=...`
6. El formulario envía POST a `/portal/solicitudes/autenticar` con:
   - `numero_identificacion`: Cédula del ciudadano
   - `url_qr`: URL completa del QR escaneado

**Validaciones en el backend:**

```php
// SolicitudPublicaService::autenticarCiudadano()
1. Extraer ID del miembro desde la URL usando regex
2. Verificar que la URL tenga parámetro 'signature'
3. Buscar al miembro en la BD por ID
4. Validar que esté activo (id_estado_miembro == 1)
5. Obtener ciudadano asociado al miembro
6. Verificar que la cédula coincida
7. Obtener junta principal del miembro
```

**Sesión creada:**

```php
session([
    'portal_authenticated' => true,
    'portal_miembro_id' => $miembro->id_miembro,
    'portal_ciudadano_id' => $ciudadano->id_ciudadano,
    'portal_nombre_completo' => "{$ciudadano->primer_nombre} {$ciudadano->primer_apellido}",
    'portal_junta_principal' => $juntaPrincipal->nombre
]);
```

### 2. Protección de Rutas

**Middleware:** `PortalAuthMiddleware`

**Validaciones:**
- Verifica `session('portal_authenticated') == true`
- Verifica existencia de `portal_ciudadano_id` y `portal_miembro_id`
- Redirige a login si falla
- Retorna JSON 401 si es petición API

## Endpoints del API

### Base URL
```
/api/v1/portal/solicitudes
```

### 1. GET /catalogo
**Descripción:** Obtiene categorías y prioridades disponibles (público)

**Respuesta:**
```json
{
  "success": true,
  "data": {
    "categorias": [
      {"id_categoria": 1, "nombre": "Infraestructura"},
      {"id_categoria": 2, "nombre": "Servicios Públicos"}
    ],
    "prioridades": [
      {"id_prioridad": 1, "nombre": "Baja"},
      {"id_prioridad": 2, "nombre": "Media"},
      {"id_prioridad": 3, "nombre": "Alta"}
    ]
  }
}
```

### 2. GET /juntas
**Descripción:** Lista las juntas donde el ciudadano es miembro activo

**Headers:** Requiere sesión activa

**Respuesta:**
```json
{
  "success": true,
  "data": [
    {
      "id_junta": 1,
      "nombre": "JAC Barrio Centro",
      "direccion": "Calle 10 #5-20",
      "telefono": "3001234567",
      "email": "jac.centro@example.com",
      "es_principal": true
    }
  ]
}
```

### 3. POST /crear
**Descripción:** Crea una nueva solicitud

**Headers:** Requiere sesión activa

**Body (multipart/form-data):**
```
id_junta: 1
id_categoria: 2
id_prioridad: 3
asunto: "Reparación de vía"
descripcion: "Se requiere reparar la calle principal..."
fecha_solicitud: "2025-01-15"
ubicacion: "Calle 10 entre carreras 5 y 6" (opcional)
adjuntos[]: [archivos] (opcional, máx 5MB c/u)
```

**Respuesta:**
```json
{
  "success": true,
  "message": "Solicitud creada exitosamente",
  "data": {
    "id_solicitud": 123,
    "codigo": "SOL-2025-00123",
    "asunto": "Reparación de vía",
    "fecha_solicitud": "2025-01-15",
    "id_estado_solicitud": 1,
    "estado": {"nombre": "Pendiente"}
  }
}
```

### 4. GET /mis-solicitudes
**Descripción:** Lista solicitudes del ciudadano con paginación

**Headers:** Requiere sesión activa

**Query Params:**
- `page` (int): Número de página (default: 1)
- `per_page` (int): Items por página (default: 15)
- `busqueda` (string): Buscar en código o asunto
- `id_estado` (int): Filtrar por estado
- `id_junta` (int): Filtrar por junta

**Respuesta:**
```json
{
  "success": true,
  "data": {
    "current_page": 1,
    "data": [
      {
        "id_solicitud": 123,
        "codigo": "SOL-2025-00123",
        "asunto": "Reparación de vía",
        "id_estado_solicitud": 2,
        "estado": {"nombre": "En Proceso"},
        "junta": {"nombre": "JAC Barrio Centro"},
        "categoria": {"nombre": "Infraestructura"},
        "fecha_solicitud": "2025-01-15T00:00:00.000Z"
      }
    ],
    "last_page": 3,
    "per_page": 15,
    "total": 42
  }
}
```

### 5. GET /{id}
**Descripción:** Obtiene detalle de una solicitud específica

**Headers:** Requiere sesión activa

**Validación:** Solo puede ver sus propias solicitudes

**Respuesta:**
```json
{
  "success": true,
  "data": {
    "id_solicitud": 123,
    "codigo": "SOL-2025-00123",
    "asunto": "Reparación de vía",
    "descripcion": "Se requiere reparar...",
    "ubicacion": "Calle 10 entre carreras 5 y 6",
    "fecha_solicitud": "2025-01-15",
    "calificacion": 5,
    "comentario_calificacion": "Excelente atención",
    "estado": {"nombre": "Resuelta"},
    "junta": {"nombre": "JAC Barrio Centro"},
    "categoria": {"nombre": "Infraestructura"},
    "prioridad": {"nombre": "Alta"},
    "adjuntos": [
      {
        "nombre_archivo": "foto_via.jpg",
        "url": "/storage/solicitudes/adjuntos/..."
      }
    ],
    "seguimientos_visibles": [
      {
        "fecha": "2025-01-16",
        "descripcion": "Solicitud en revisión"
      }
    ]
  }
}
```

### 6. POST /{id}/calificar
**Descripción:** Califica una solicitud resuelta

**Headers:** Requiere sesión activa

**Validaciones:**
- Solo puede calificar solicitudes con estado "Resuelta" (id_estado_solicitud = 3)
- Solo puede calificar sus propias solicitudes
- Solo puede calificar una vez

**Body (JSON):**
```json
{
  "calificacion": 5,
  "comentario_calificacion": "Excelente atención y respuesta rápida"
}
```

**Respuesta:**
```json
{
  "success": true,
  "message": "Calificación guardada exitosamente",
  "data": {
    "calificacion": 5,
    "comentario_calificacion": "Excelente atención..."
  }
}
```

## Vistas Blade

### 1. login.blade.php
**Ruta:** `/portal/solicitudes/login`

**Características:**
- Diseño standalone (no hereda layout)
- Gradiente morado/azul
- Integración con `html5-qrcode` para escaneo QR
- Validación de cédula (7-10 dígitos)
- Instrucciones claras
- Responsive (mobile-first)

### 2. dashboard.blade.php
**Ruta:** `/portal/solicitudes/dashboard`

**Características:**
- Hereda `layouts.tabler`
- 4 cards de estadísticas (Total, Pendientes, En Proceso, Resueltas)
- 3 botones de acción rápida
- Tabla de solicitudes recientes
- Estado visual con badges de color

### 3. crear.blade.php
**Ruta:** `/portal/solicitudes/crear`

**Características:**
- Formulario completo con validaciones
- Selects dinámicos cargados via API
- Upload múltiple de archivos
- Límites: 255 chars (asunto), 5 archivos de 5MB c/u
- Submit via AJAX con FormData

### 4. mis-solicitudes.blade.php
**Ruta:** `/portal/solicitudes/mis-solicitudes`

**Características:**
- Filtros dinámicos (busqueda, estado, junta)
- Tabla paginada con AJAX
- Modal de detalle
- Modal de calificación con estrellas interactivas
- Botón calificar solo para solicitudes resueltas

### 5. mis-juntas.blade.php
**Ruta:** `/portal/solicitudes/mis-juntas`

**Características:**
- Grid de cards con info de cada junta
- Badge "Junta Principal"
- Botón para crear solicitud pre-seleccionando la junta

## Seguridad

### 1. Autenticación QR
- **Signed URLs:** Laravel genera URLs firmadas que no pueden ser falsificadas
- **Expiration:** Las URLs del QR no expiran pero requieren validación adicional
- **Cédula Match:** Se valida que la cédula ingresada coincida con el miembro del QR

### 2. Sesiones
- **PHP Sessions:** Se usa el sistema de sesiones nativo de Laravel
- **No cookies de autenticación:** No se usa auth:sanctum ni tokens
- **CSRF Protection:** Todos los formularios incluyen `@csrf`

### 3. Validación de Datos
- **Server-side:** Todas las validaciones se hacen en el servicio
- **Sanitización:** Inputs sanitizados antes de guardar
- **File Upload:** Validación de tipos MIME y tamaño máximo

### 4. Autorización
- **Ownership Check:** Solo puede ver/modificar sus propias solicitudes
- **Estado Activo:** Solo miembros activos pueden autenticarse
- **Junta Membership:** Solo puede crear solicitudes en juntas donde es miembro

## Base de Datos

### Tablas Principales

**gup_ciudadanos**
- `id_ciudadano` (PK)
- `numero_identificacion`
- `primer_nombre`, `segundo_nombre`
- `primer_apellido`, `segundo_apellido`

**gj_jm_miembros_junta**
- `id_miembro` (PK)
- `id_ciudadano` (FK)
- `id_junta` (FK)
- `id_estado_miembro` (1 = Activo)

**gup_sc_solicitudes**
- `id_solicitud` (PK)
- `codigo` (UNIQUE, auto-generado)
- `id_ciudadano` (FK)
- `id_junta` (FK)
- `id_categoria` (FK)
- `id_prioridad` (FK)
- `id_estado_solicitud` (FK)
- `asunto`, `descripcion`, `ubicacion`
- `fecha_solicitud`
- `calificacion` (1-5)
- `comentario_calificacion`

**gup_sc_adjuntos_solicitud**
- `id_adjunto` (PK)
- `id_solicitud` (FK)
- `nombre_archivo`
- `ruta_archivo`
- `tipo_mime`
- `tamano`

## Testing

### Pruebas Manuales

1. **Login:**
   ```
   1. Ir a /portal/solicitudes/login
   2. Ingresar cédula válida
   3. Escanear QR de carnet de miembro activo
   4. Verificar redirección a dashboard
   ```

2. **Crear Solicitud:**
   ```
   1. Desde dashboard, clic en "Nueva Solicitud"
   2. Seleccionar junta, categoría, prioridad
   3. Llenar asunto y descripción
   4. Adjuntar archivos (opcional)
   5. Enviar y verificar código generado
   ```

3. **Consultar Solicitudes:**
   ```
   1. Ir a "Mis Solicitudes"
   2. Aplicar filtros
   3. Ver detalle
   4. Calificar solicitud resuelta
   ```

### Casos de Prueba API (Postman)

**Colección:** Portal Solicitudes API

1. **GET /catalogo** (público)
2. **GET /juntas** (requiere sesión)
3. **POST /crear** (con adjuntos)
4. **GET /mis-solicitudes?page=1&id_estado=1**
5. **GET /{id}**
6. **POST /{id}/calificar**

## Configuración

### Librerías Frontend

**CDN usado en login.blade.php:**
```html
<script src="https://unpkg.com/html5-qrcode"></script>
```

### Storage

**Directorio de adjuntos:**
```
storage/app/public/solicitudes/adjuntos/
```

**Link simbólico:**
```bash
php artisan storage:link
```

### Permisos

No requiere permisos especiales de Spatie. El acceso se controla por:
- Sesión activa del portal
- Membresía activa en juntas

## Troubleshooting

### Error: "QR no válido"
- **Causa:** QR escaneado no contiene `/verificar-credencial/`
- **Solución:** Verificar que el QR sea del carnet de miembro

### Error: "Miembro inactivo"
- **Causa:** `id_estado_miembro != 1`
- **Solución:** Activar al miembro desde el módulo de gestión

### Error: "No se pudo acceder a la cámara"
- **Causa:** Permisos de cámara no otorgados o HTTPS requerido
- **Solución:** Verificar permisos del navegador y usar HTTPS

### Error 401 en API
- **Causa:** Sesión expirada o no iniciada
- **Solución:** Volver a hacer login

## Roadmap Futuro

- [ ] Notificaciones push cuando cambia estado de solicitud
- [ ] Chat en tiempo real con administrador de junta
- [ ] App móvil nativa (React Native)
- [ ] Geolocalización automática para ubicación
- [ ] Firma digital de solicitudes
- [ ] Historial de calificaciones del ciudadano

## Autores

- **Backend:** Laravel 12+ / PHP 8.2+
- **Frontend:** Blade + Bootstrap 5 + Alpine.js
- **QR Scanner:** html5-qrcode (MIT License)

---

**Última actualización:** Enero 2025
