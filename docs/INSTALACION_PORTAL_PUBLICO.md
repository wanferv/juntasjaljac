# Portal Público de Solicitudes - Guía de Instalación

## Requisitos Previos

- Laravel 12+
- PHP 8.2+
- Base de datos configurada
- Módulo de Juntas funcionando
- Módulo de Miembros con QR funcionando

## Pasos de Instalación

### 1. Verificar Estructura de Archivos

Asegúrate de que los siguientes archivos existan:

**Controllers:**
```
app/Http/Controllers/Portal/SolicitudPublicaController.php
app/Http/Controllers/Api/V1/Portal/SolicitudPublicaApiController.php
```

**Services:**
```
app/Services/SolicitudPublicaService.php
```

**Middleware:**
```
app/Http/Middleware/PortalAuthMiddleware.php
```

**Rutas:**
```
routes/web.php (actualizado con rutas del portal)
routes/api_v1/portal_solicitudes.php
```

**Vistas:**
```
resources/views/portal/solicitudes/login.blade.php
resources/views/portal/solicitudes/dashboard.blade.php
resources/views/portal/solicitudes/crear.blade.php
resources/views/portal/solicitudes/mis-solicitudes.blade.php
resources/views/portal/solicitudes/mis-juntas.blade.php
```

### 2. Ejecutar Comandos de Laravel

```bash
# Limpiar caché de configuración
php artisan config:clear

# Limpiar caché de rutas
php artisan route:clear

# Limpiar caché de vistas
php artisan view:clear

# Crear link simbólico para storage (si no existe)
php artisan storage:link

# Verificar que las rutas se cargaron
php artisan route:list | grep portal
```

### 3. Verificar Directorios de Storage

```bash
# Crear directorio para adjuntos
mkdir -p storage/app/public/solicitudes/adjuntos

# Dar permisos (Linux/Mac)
chmod -R 775 storage/app/public/solicitudes

# Windows PowerShell (ejecutar como administrador)
# No requiere permisos especiales en Windows
```

### 4. Verificar Base de Datos

**Tablas requeridas:**
- `gup_ciudadanos`
- `gj_jm_miembros_junta`
- `gup_sc_solicitudes`
- `gup_sc_categorias`
- `gup_sc_prioridades`
- `gup_sc_estados_solicitud`
- `gup_sc_adjuntos_solicitud`
- `gup_sc_seguimientos`

**Query de verificación:**
```sql
SELECT 
    (SELECT COUNT(*) FROM gup_ciudadanos) as ciudadanos,
    (SELECT COUNT(*) FROM gj_jm_miembros_junta WHERE id_estado_miembro = 1) as miembros_activos,
    (SELECT COUNT(*) FROM gup_sc_solicitudes) as solicitudes,
    (SELECT COUNT(*) FROM gup_sc_categorias) as categorias,
    (SELECT COUNT(*) FROM gup_sc_prioridades) as prioridades;
```

### 5. Probar el Login

#### Opción A: Usando el QR Real

1. Abrir en navegador: `http://tu-dominio/portal/solicitudes/login`
2. Ingresar cédula de un miembro activo
3. Escanear QR del carnet de miembro
4. Verificar redirección al dashboard

#### Opción B: Prueba Manual (Solo Desarrollo)

**NOTA:** Esta opción es solo para desarrollo. En producción siempre usar QR real.

```php
// Crear ruta temporal en routes/web.php
Route::get('/portal/test-login/{miembroId}', function ($miembroId) {
    $miembro = \App\Models\MiembroJunta::find($miembroId);
    if (!$miembro || $miembro->id_estado_miembro != 1) {
        return 'Miembro no encontrado o inactivo';
    }
    
    $ciudadano = $miembro->ciudadano;
    $juntaPrincipal = $miembro->juntas()
        ->wherePivot('es_principal', true)
        ->first();
    
    session([
        'portal_authenticated' => true,
        'portal_miembro_id' => $miembro->id_miembro,
        'portal_ciudadano_id' => $ciudadano->id_ciudadano,
        'portal_nombre_completo' => "{$ciudadano->primer_nombre} {$ciudadano->primer_apellido}",
        'portal_junta_principal' => $juntaPrincipal ? $juntaPrincipal->nombre : 'Sin junta'
    ]);
    
    return redirect()->route('portal.solicitudes.dashboard');
});

// Acceder: http://tu-dominio/portal/test-login/1
// (Reemplazar '1' con un ID de miembro válido)
```

### 6. Probar los Endpoints API

**Usando cURL:**

```bash
# 1. Obtener catálogo (público)
curl http://tu-dominio/api/v1/portal/solicitudes/catalogo

# 2. Obtener juntas (requiere sesión - usar navegador o Postman)
curl -b cookies.txt http://tu-dominio/api/v1/portal/solicitudes/juntas

# 3. Crear solicitud (POST con form-data)
curl -X POST http://tu-dominio/api/v1/portal/solicitudes/crear \
  -b cookies.txt \
  -F "id_junta=1" \
  -F "id_categoria=1" \
  -F "id_prioridad=2" \
  -F "asunto=Prueba desde API" \
  -F "descripcion=Descripción de prueba" \
  -F "fecha_solicitud=2025-01-15"
```

### 7. Verificar Logs

```bash
# Ver logs de Laravel
tail -f storage/logs/laravel.log

# Buscar errores específicos del portal
grep -i "portal" storage/logs/laravel.log

# Ver logs de auditoría (si está habilitado)
tail -f storage/logs/audit.log
```

## Checklist de Verificación

- [ ] Rutas del portal aparecen en `php artisan route:list`
- [ ] Vista de login se carga correctamente
- [ ] Escaneo QR funciona en navegador
- [ ] Autenticación exitosa redirige a dashboard
- [ ] Dashboard muestra estadísticas
- [ ] Formulario de creación carga juntas y categorías
- [ ] Se puede crear una solicitud exitosamente
- [ ] Lista de solicitudes muestra datos correctos
- [ ] Modal de detalle funciona
- [ ] Calificación de solicitudes funciona
- [ ] Logout limpia la sesión correctamente

## Problemas Comunes y Soluciones

### Error: "Class 'PortalAuthMiddleware' not found"

**Solución:**
```bash
composer dump-autoload
php artisan config:clear
```

### Error: "Target class [SolicitudPublicaService] does not exist"

**Solución:**
```bash
composer dump-autoload
```

### Error: "View [portal.solicitudes.login] not found"

**Solución:**
- Verificar que el archivo existe en `resources/views/portal/solicitudes/login.blade.php`
- Ejecutar `php artisan view:clear`

### Error: "SQLSTATE[42S02]: Base table or view not found"

**Solución:**
- Verificar que todas las tablas existen
- Ejecutar migraciones pendientes: `php artisan migrate`

### Error: "No se pudo acceder a la cámara"

**Causas posibles:**
1. Navegador requiere HTTPS para acceso a cámara
2. Permisos de cámara no otorgados
3. Cámara en uso por otra aplicación

**Solución:**
- Usar HTTPS en producción
- Verificar permisos del navegador
- Cerrar otras apps que usen la cámara

### Error 419: "CSRF token mismatch"

**Solución:**
- Verificar que el meta tag CSRF está en el layout:
```html
<meta name="csrf-token" content="{{ csrf_token() }}">
```
- Limpiar cookies del navegador
- Verificar que el formulario tiene `@csrf`

## Configuración de Producción

### 1. HTTPS Obligatorio

El escaneo QR requiere HTTPS en producción:

```nginx
# Nginx
server {
    listen 443 ssl http2;
    server_name tu-dominio.com;
    
    ssl_certificate /path/to/certificate.crt;
    ssl_certificate_key /path/to/private.key;
    
    # ... resto de configuración
}
```

### 2. Optimización

```bash
# Cachear configuración
php artisan config:cache

# Cachear rutas
php artisan route:cache

# Cachear vistas
php artisan view:cache

# Optimizar autoloader
composer install --optimize-autoloader --no-dev
```

### 3. Seguridad

```php
// config/session.php
'secure' => env('SESSION_SECURE_COOKIE', true), // true en producción
'same_site' => 'lax',
'http_only' => true,
```

### 4. Monitoring

```php
// config/logging.php
'channels' => [
    'portal' => [
        'driver' => 'daily',
        'path' => storage_path('logs/portal.log'),
        'level' => 'info',
        'days' => 14,
    ],
],
```

Usar en código:
```php
Log::channel('portal')->info('Usuario autenticado', [
    'miembro_id' => $miembroId,
    'ciudadano_id' => $ciudadanoId
]);
```

## Contacto y Soporte

Para problemas o dudas:
1. Revisar documentación en `docs/PORTAL_PUBLICO_SOLICITUDES.md`
2. Revisar logs en `storage/logs/`
3. Contactar al equipo de desarrollo

---

**Fecha:** Enero 2025  
**Versión:** 1.0
