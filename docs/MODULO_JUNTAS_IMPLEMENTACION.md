# Módulo de Gestión de Juntas (JAC/JAL) - Guía de Implementación

## 📋 Resumen del Módulo

Sistema completo de gestión de Juntas de Acción Comunal (JAC) y Juntas Administradoras Locales (JAL) con arquitectura SOA, APIs RESTful, autenticación Sanctum y exportación de datos.

## 🏗️ Arquitectura

- **Backend**: Laravel 12+ con arquitectura SOA (Servicios, Controladores, Modelos)
- **Frontend**: Blade + Alpine.js + Bootstrap/Tabler
- **API**: RESTful versionada (v1) con autenticación Sanctum
- **Base de Datos**: MySQL con relaciones y auditoría automática
- **Exportaciones**: Excel, CSV y PDF

## 📦 Estructura Creada

```
app/
├── Models/
│   ├── Junta.php
│   ├── TipoJunta.php
│   ├── EstadoJunta.php
│   └── Localidad.php
├── Services/
│   ├── JuntaService.php
│   └── LocalidadService.php
├── Http/
│   └── Controllers/
│       ├── Api/V1/
│       │   ├── JuntaController.php
│       │   └── LocalidadController.php
│       └── Web/
│           └── JuntaWebController.php
└── Exports/
    └── JuntasExport.php

database/
├── migrations/
│   ├── 2025_11_19_000001_create_gj_ju_tipos_juntas_table.php
│   ├── 2025_11_19_000002_create_gj_ju_estado_juntas_table.php
│   ├── 2025_11_19_000003_create_gj_ju_localidades_table.php
│   └── 2025_11_19_000004_create_gj_ju_juntas_table.php
└── seeders/
    ├── JuntasSeeder.php
    └── JuntasPermissionsSeeder.php

resources/
└── views/
    ├── juntas/
    │   └── index.blade.php
    └── exports/
        └── juntas-pdf.blade.php

routes/
├── web.php (rutas agregadas)
├── api.php (inclusión agregada)
└── api_v1/
    └── juntas.php
```

## 🚀 Pasos de Instalación

### 1. Ejecutar Migraciones

```powershell
# Migrar todas las tablas de juntas
php artisan migrate

# O individualmente (desde la raíz del proyecto):
php artisan migrate --path=database/migrations/2025_11_19_000001_create_gj_ju_tipos_juntas_table.php
php artisan migrate --path=database/migrations/2025_11_19_000002_create_gj_ju_estado_juntas_table.php
php artisan migrate --path=database/migrations/2025_11_19_000003_create_gj_ju_localidades_table.php
php artisan migrate --path=database/migrations/2025_11_19_000004_create_gj_ju_juntas_table.php
```

### 2. Ejecutar Seeders

```powershell
# Ejecutar seeder de datos iniciales (tipos y estados)
php artisan db:seed --class=JuntasSeeder

# Ejecutar seeder de permisos
php artisan db:seed --class=JuntasPermissionsSeeder
```

### 3. Instalar Dependencias de Exportación (si no están instaladas)

```powershell
# Para exportación Excel/CSV
composer require maatwebsite/excel:"^3.1"

# Para exportación PDF
composer require barryvdh/laravel-dompdf:"^2.0"

# Publicar configuraciones
php artisan vendor:publish --provider="Maatwebsite\Excel\ExcelServiceProvider" --tag=config
php artisan vendor:publish --provider="Barryvdh\DomPDF\ServiceProvider"
```

### 4. Limpiar Caché

```powershell
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear
```

### 5. Generar Documentación Swagger (si está configurado)

```powershell
php artisan l5-swagger:generate
```

## 🔐 Permisos Creados

El módulo crea automáticamente los siguientes permisos:

### Juntas:
- `juntas.ver` - Ver juntas
- `juntas.crear` - Crear juntas
- `juntas.editar` - Editar juntas
- `juntas.eliminar` - Eliminar juntas

### Localidades:
- `localidades.ver` - Ver localidades
- `localidades.crear` - Crear localidades
- `localidades.editar` - Editar localidades
- `localidades.eliminar` - Eliminar localidades

### Rol Creado:
- **Gestor de Juntas**: Rol con permisos básicos para gestión de juntas

## 📡 Endpoints de la API

### Juntas

#### Listar Juntas
```http
GET /api/v1/juntas
Authorization: Bearer {token}

Query Parameters:
- search: string (búsqueda general)
- id_tipo_junta: integer
- id_estado_junta: integer
- id_ciudad: integer
- id_localidad: integer
- per_page: integer (default: 15)
```

#### Crear Junta
```http
POST /api/v1/juntas
Authorization: Bearer {token}
Content-Type: application/json

{
  "name": "JAC Barrio El Refugio",
  "id_tipo_junta": 2,
  "direccion": "Calle 5 # 10-20",
  "id_ciudad": 890,
  "id_comuna": 1,
  "id_barrio": 10,
  "id_localidad": 1,
  "id_estado_junta": 1,
  "lat": "3.4516",
  "log": "-76.5320"
}
```

#### Obtener Junta
```http
GET /api/v1/juntas/{id}
Authorization: Bearer {token}
```

#### Actualizar Junta
```http
PUT /api/v1/juntas/{id}
Authorization: Bearer {token}
Content-Type: application/json

{
  "name": "JAC Barrio El Refugio Actualizado",
  "id_estado_junta": 2
}
```

#### Eliminar Junta
```http
DELETE /api/v1/juntas/{id}
Authorization: Bearer {token}
```

#### Cambiar Estado
```http
PATCH /api/v1/juntas/{id}/estado
Authorization: Bearer {token}
Content-Type: application/json

{
  "id_estado_junta": 2
}
```

#### Obtener Estadísticas
```http
GET /api/v1/juntas/estadisticas
Authorization: Bearer {token}
```

#### Exportar Datos
```http
GET /api/v1/juntas/exportar?formato=excel
GET /api/v1/juntas/exportar?formato=csv
GET /api/v1/juntas/exportar?formato=pdf
Authorization: Bearer {token}

Query Parameters:
- formato: string (excel, csv, pdf)
- search: string
- id_tipo_junta: integer
- id_estado_junta: integer
- id_ciudad: integer
```

### Localidades

#### Listar Localidades
```http
GET /api/v1/localidades
Authorization: Bearer {token}

Query Parameters:
- search: string
- id_ciudad: integer
- per_page: integer
```

#### Crear Localidad
```http
POST /api/v1/localidades
Authorization: Bearer {token}
Content-Type: application/json

{
  "name": "Localidad Centro",
  "id_ciudad": 890
}
```

#### Obtener Localidad
```http
GET /api/v1/localidades/{id}
Authorization: Bearer {token}
```

#### Actualizar Localidad
```http
PUT /api/v1/localidades/{id}
Authorization: Bearer {token}
Content-Type: application/json

{
  "name": "Localidad Centro Actualizado"
}
```

#### Eliminar Localidad
```http
DELETE /api/v1/localidades/{id}
Authorization: Bearer {token}
```

## 🖥️ Rutas Web

- `/juntas` - Listado de juntas (vista principal con tabla, filtros y paginación)
- `/juntas/create` - Crear nueva junta (formulario)
- `/juntas/{id}` - Ver detalles de junta
- `/juntas/{id}/edit` - Editar junta (formulario)
- `/juntas/export/excel` - Exportar a Excel (con filtros aplicados)
- `/juntas/export/pdf` - Exportar a PDF (con filtros aplicados)

**Nota**: Todas las rutas web requieren autenticación SSO activa.

## 🧪 Pruebas con Postman

### 1. Obtener Token de Autenticación

```http
POST /api/auth/token
Content-Type: application/json

# El token se obtiene automáticamente después del SSO
# O se puede generar manualmente para el usuario autenticado
```

### 2. Configurar Autenticación en Postman

1. En la colección de Postman, ir a "Authorization"
2. Seleccionar "Bearer Token"
3. Pegar el token obtenido

### 3. Importar Colección

Crear una colección con los siguientes requests:

```json
{
  "info": {
    "name": "Juntas API",
    "schema": "https://schema.getpostman.com/json/collection/v2.1.0/collection.json"
  },
  "item": [
    {
      "name": "Listar Juntas",
      "request": {
        "method": "GET",
        "url": "{{base_url}}/api/v1/juntas"
      }
    },
    {
      "name": "Crear Junta",
      "request": {
        "method": "POST",
        "url": "{{base_url}}/api/v1/juntas",
        "body": {
          "mode": "raw",
          "raw": "{\n  \"name\": \"JAC Test\",\n  \"id_tipo_junta\": 2,\n  \"direccion\": \"Calle Test\",\n  \"id_ciudad\": 890,\n  \"id_estado_junta\": 1\n}"
        }
      }
    }
  ]
}
```

## 📊 Características Implementadas

### ✅ Backend
- [x] Migraciones de base de datos con relaciones
- [x] Modelos Eloquent con scopes y relaciones
- [x] Servicios con lógica de negocio separada
- [x] Controladores API con validaciones
- [x] Autenticación con Laravel Sanctum
- [x] Sistema de permisos con Spatie
- [x] Trait Auditable para registro de cambios
- [x] Exportación a Excel, CSV y PDF

### ✅ Frontend
- [x] Vista principal con tabla responsiva
- [x] Filtros de búsqueda avanzados
- [x] Modal para crear/editar juntas
- [x] Paginación dinámica
- [x] Botones de exportación
- [x] Estilos consistentes con el proyecto
- [x] Validación de formularios
- [x] Carga dinámica de localidades

### ✅ API
- [x] Endpoints RESTful completos (CRUD)
- [x] Versionado de API (v1)
- [x] Documentación con anotaciones Swagger
- [x] Respuestas estandarizadas
- [x] Manejo de errores robusto
- [x] Filtros y búsquedas
- [x] Exportación de datos

## 🔒 Seguridad Implementada

- ✅ Autenticación obligatoria con Sanctum
- ✅ Control de acceso basado en permisos (Spatie)
- ✅ Validación de datos en todos los endpoints
- ✅ Protección CSRF para formularios web
- ✅ Sanitización de entradas
- ✅ Auditoría automática de cambios

## 📝 Notas Importantes

1. **Dependencias de Exportación**: 
   - `maatwebsite/excel` v3.1+ para Excel/CSV
   - `barryvdh/laravel-dompdf` v2.0+ para PDF
   - Ejecutar `composer install` después de agregarlas al proyecto

2. **Sistema de Permisos**: 
   - Los permisos se crean automáticamente con el seeder `JuntasPermissionsSeeder`
   - Se asignan automáticamente al rol "Administrador" si existe
   - Para otros roles, asignar manualmente desde `/roles-permisos`

3. **Autenticación API**: 
   - Todas las rutas API requieren autenticación con Laravel Sanctum
   - El token se obtiene automáticamente después del SSO
   - Para Postman: usar Bearer Token en el header `Authorization`

4. **Tablas Relacionadas Requeridas**: 
   - `gen_ciudades` - Ciudades (debe tener al menos Santiago de Cali, id_ciudad=890)
   - `gen_comunas` - Comunas (opcional pero recomendado)
   - `gen_barrios` - Barrios (opcional pero recomendado)
   - `gen_zonas` - Zonas (opcional)
   - Estas tablas deben existir previamente en la base de datos

5. **Auditoría Automática**: 
   - El trait `Auditable` registra todos los cambios (create, update, delete)
   - Los logs se guardan en la tabla `gup_audit_logs`
   - Incluye información del usuario, IP, y datos modificados

6. **Entorno de Desarrollo**:
   - El proyecto usa WAMP en Windows (PHP 8.2+)
   - Base de datos MySQL 8.3+
   - Verificar que las extensiones PHP requeridas estén habilitadas

7. **Middleware de Permisos**:
   - Se usa el paquete Spatie Permission para control de acceso
   - Cada botón en la vista verifica permisos con `@can('juntas.ver')`
   - Cada método del controlador verifica permisos con middleware

## 🐛 Resolución de Problemas

### Error: "Class 'Excel' not found"
```powershell
composer require maatwebsite/excel:"^3.1"
php artisan config:clear
```

### Error: "Class 'PDF' not found"
```powershell
composer require barryvdh/laravel-dompdf:"^2.0"
php artisan config:clear
```

### Error: "Permission denied" o "Permiso juntas.ver no existe"
```powershell
# Ejecutar seeder de permisos
php artisan db:seed --class=JuntasPermissionsSeeder

# Limpiar caché de permisos
php artisan permission:cache-reset

# O asignar permisos manualmente desde la interfaz de roles y permisos
```

### Error: "Table not found" o "Base table or view not found"
```powershell
# Verificar que las migraciones se ejecutaron
php artisan migrate:status

# Ejecutar migraciones pendientes
php artisan migrate

# Si hay problemas, hacer rollback y volver a migrar
php artisan migrate:rollback --step=4
php artisan migrate
```

### Error: "Undefined type 'Excel'" o "Undefined type 'PDF'" (en IDE)
Estos son errores del IDE (IntelliSense/PHPStan), no afectan la ejecución. Para resolverlos:

```powershell
# Regenerar archivos de ayuda del IDE
php artisan ide-helper:generate
php artisan ide-helper:meta
php artisan ide-helper:models

# O instalar el paquete ide-helper si no está
composer require --dev barryvdh/laravel-ide-helper
```

### Error: "Foreign key constraint fails" al crear junta
Verificar que existan los registros relacionados en las tablas:
- `gen_ciudades` (debe existir la ciudad)
- `gen_comunas` (si se especifica comuna)
- `gen_barrios` (si se especifica barrio)
- `gj_ju_tipos_juntas` (debe ejecutarse el seeder)
- `gj_ju_estado_juntas` (debe ejecutarse el seeder)

## 📚 Documentación Swagger

La documentación Swagger está disponible en las anotaciones de los controladores API. Para visualizarla:

1. Asegurarse de tener `darkaonline/l5-swagger` instalado
2. Ejecutar: `php artisan l5-swagger:generate`
3. Acceder a: `http://tu-dominio/api/documentation`

## ✅ Checklist de Validación

### Base de Datos
- [ ] Migraciones ejecutadas sin errores (`php artisan migrate:status`)
- [ ] Tablas creadas: `gj_ju_tipos_juntas`, `gj_ju_estado_juntas`, `gj_ju_localidades`, `gj_ju_juntas`
- [ ] Seeder de datos ejecutado (tipos JAC/JAL y estados Activa/Inactiva)
- [ ] Seeder de permisos ejecutado (8 permisos creados)

### Dependencias
- [ ] `maatwebsite/excel` instalado (`composer show maatwebsite/excel`)
- [ ] `barryvdh/laravel-dompdf` instalado (`composer show barryvdh/laravel-dompdf`)
- [ ] Configuraciones publicadas correctamente

### Permisos y Roles
- [ ] Permisos visibles en tabla `permissions` de la BD
- [ ] Rol "Administrador" tiene permisos de juntas asignados
- [ ] Usuario de prueba tiene permisos asignados
- [ ] Caché de permisos limpiada (`php artisan permission:cache-reset`)

### Frontend (Vistas Web)
- [ ] Vista principal accesible en `http://localhost/juntas` (después de login SSO)
- [ ] Tabla de juntas se renderiza correctamente
- [ ] Filtros de búsqueda funcionan (tipo, estado, ciudad)
- [ ] Modal de crear/editar se abre correctamente
- [ ] Formulario valida campos requeridos
- [ ] Botones de acción muestran/ocultan según permisos
- [ ] Paginación cambia de página correctamente
- [ ] Búsqueda en tiempo real con debounce funciona

### API (Endpoints)
- [ ] GET `/api/v1/juntas` retorna listado con paginación
- [ ] POST `/api/v1/juntas` crea una nueva junta
- [ ] GET `/api/v1/juntas/{id}` retorna una junta específica
- [ ] PUT `/api/v1/juntas/{id}` actualiza una junta
- [ ] DELETE `/api/v1/juntas/{id}` elimina una junta
- [ ] PATCH `/api/v1/juntas/{id}/estado` cambia el estado
- [ ] GET `/api/v1/juntas/estadisticas` retorna estadísticas
- [ ] GET `/api/v1/juntas/exportar?formato=excel` descarga Excel
- [ ] GET `/api/v1/juntas/exportar?formato=csv` descarga CSV
- [ ] GET `/api/v1/juntas/exportar?formato=pdf` descarga PDF

### Autenticación y Seguridad
- [ ] Token Sanctum se genera correctamente después del SSO
- [ ] Endpoints API requieren autenticación (retornan 401 sin token)
- [ ] Endpoints verifican permisos (retornan 403 sin permisos)
- [ ] CSRF token se valida en formularios web
- [ ] Validaciones de datos funcionan correctamente

### Exportaciones
- [ ] Exportación a Excel genera archivo .xlsx válido
- [ ] Exportación a CSV genera archivo .csv válido
- [ ] Exportación a PDF genera archivo .pdf válido
- [ ] Filtros se aplican correctamente en las exportaciones
- [ ] Archivos incluyen todos los campos relevantes

### Funcionalidades Avanzadas
- [ ] Carga dinámica de localidades al seleccionar ciudad
- [ ] Búsqueda general busca en nombre, dirección y tipo
- [ ] Estados se muestran con colores (verde=Activa, gris=Inactiva)
- [ ] Auditoría registra cambios en `gup_audit_logs`
- [ ] Paginación muestra información correcta (X de Y registros)

## 🎯 Próximos Pasos Recomendados

1. **Testing**: Implementar tests unitarios y de integración
2. **Validaciones**: Agregar validaciones de negocio adicionales
3. **Reportes**: Crear reportes personalizados
4. **Dashboard**: Agregar gráficos y estadísticas visuales
5. **Notificaciones**: Implementar notificaciones de cambios
6. **Historial**: Vista de historial de cambios por junta
7. **Geolocalización**: Mapa interactivo con ubicación de juntas
8. **API Pública**: Endpoint público para consultas externas

## 📞 Soporte

Para más información sobre la implementación, consultar:
- Documentación de Laravel: https://laravel.com/docs
- Documentación de Sanctum: https://laravel.com/docs/sanctum
- Documentación de Spatie Permissions: https://spatie.be/docs/laravel-permission

---

**Fecha de Creación**: 19 de Noviembre de 2025
**Versión**: 1.0.0
**Autor**: Sistema de Gestión Poblacional - DATIC
