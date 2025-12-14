# Módulo de Solicitudes Comunitarias

## Descripción General
Módulo completo para la gestión de solicitudes comunitarias con seguimiento en tiempo real, basado en arquitectura RESTful API.

## Arquitectura

### Base de Datos
**Tablas creadas:**
- `gup_sc_categorias` - Categorías de solicitudes
- `gup_sc_estados` - Estados del flujo de trabajo
- `gup_sc_solicitudes` - Solicitudes principales
- `gup_sc_seguimientos` - Historial de cambios
- `gup_sc_notificaciones` - Sistema de notificaciones

### Modelos
- `SolicitudComunitaria` - Modelo principal con SoftDeletes
- `SolicitudCategoria` - Categorización con iconos y colores
- `SolicitudEstado` - Estados configurables
- `SolicitudSeguimiento` - Trazabilidad completa
- `SolicitudNotificacion` - Alertas al ciudadano

### Servicios
**`SolicitudComunitariaService`** - Lógica de negocio centralizada:
- `getCatalogoVista()` - Catálogo unificado (1 sola llamada API)
- `listarSolicitudes()` - Listado con filtros y paginación
- `crearSolicitud()` - Creación con número automático
- `cambiarEstado()` - Cambio de estado con trazabilidad
- `asignarSolicitud()` - Asignación a funcionarios
- `obtenerEstadisticas()` - Dashboard de métricas

## API REST v1

### Endpoints Disponibles

#### Catálogo (Optimizado)
```
GET /api/v1/solicitudes/catalogo
```
Retorna en UNA SOLA llamada: categorías, estados y prioridades

#### CRUD Básico
```
GET    /api/v1/solicitudes          - Listar con filtros
GET    /api/v1/solicitudes/{id}     - Ver detalle
POST   /api/v1/solicitudes          - Crear nueva
PUT    /api/v1/solicitudes/{id}     - Actualizar
DELETE /api/v1/solicitudes/{id}     - Eliminar
```

#### Acciones Especiales
```
POST /api/v1/solicitudes/{id}/cambiar-estado  - Cambiar estado
POST /api/v1/solicitudes/{id}/asignar         - Asignar a usuario
POST /api/v1/solicitudes/{id}/calificar       - Calificar servicio
GET  /api/v1/solicitudes/estadisticas         - Dashboard stats
```

### Seguridad
- Autenticación: `auth:sanctum` middleware
- Autorización: Permisos Spatie
- Validación: Laravel Validator en todos los endpoints
- Sanitización: Automática en Service layer

## Frontend

### Vista Principal (`solicitudes/index.blade.php`)
- Diseño tipo tarjeta (igual que miembros)
- Estadísticas en tiempo real
- Filtros avanzados (número, estado, categoría, prioridad, ciudadano)
- Paginación eficiente
- **Optimización**: 1 llamada API para catálogo + 2 llamadas para datos iniciales

### Características UI
- Estilos consistentes con módulo de miembros
- Cards con bordes de color según categoría
- Badges coloridos para estados y prioridades
- Hover effects y transiciones suaves
- Responsive design (Bootstrap 5)

## Flujo de Trabajo

### Estados Predefinidos
1. **Recibida** (inicial) - Gris
2. **En Revisión** - Cyan
3. **Asignada** - Azul
4. **En Proceso** - Amarillo
5. **Resuelto** (final) - Verde
6. **Rechazada** (final) - Rojo
7. **Cancelada** (final) - Gris claro

### Categorías Predefinidas
- Servicios Públicos (azul)
- Infraestructura (naranja)
- Seguridad (rojo)
- Medio Ambiente (verde)
- Cultura y Deportes (violeta)
- Salud (rosa)
- Educación (cyan)
- Otros (gris)

## Características de Seguridad

1. **Numeración Automática**: `SC-2025-000001` (único por año)
2. **Auditoría Completa**: Cada cambio de estado se registra
3. **Notificaciones**: Sistema de alertas al ciudadano
4. **Archivos Adjuntos**: Almacenamiento seguro en `storage/app/public/solicitudes/`
5. **Validación Multi-capa**: Request → Service → Model

## Optimizaciones Implementadas

### API
- ✅ Catálogo unificado (elimina 3 llamadas redundantes)
- ✅ Eager loading de relaciones
- ✅ Índices en columnas de búsqueda
- ✅ Paginación eficiente
- ✅ Cache en catálogos estáticos

### Frontend
- ✅ Debouncing en búsquedas
- ✅ Loading states claros
- ✅ Manejo de errores robusto
- ✅ Single Page App behavior con AJAX

## Permisos Configurados

```php
'solicitudes.ver'             // Ver listado
'solicitudes.crear'           // Crear nuevas
'solicitudes.editar'          // Modificar existentes
'solicitudes.eliminar'        // Eliminar
'solicitudes.asignar'         // Asignar a usuarios
'solicitudes.cambiar_estado'  // Cambiar estados
'solicitudes.calificar'       // Calificar servicio
'solicitudes.estadisticas'    // Ver dashboard
```

## Rutas Web

```php
GET /solicitudes              - Vista principal
GET /solicitudes/create       - Formulario creación
GET /solicitudes/{id}         - Detalle de solicitud
```

## Instalación y Configuración

### 1. Migraciones
```bash
php artisan migrate
```

### 2. Seeders
```bash
php artisan db:seed --class=SolicitudesComunitariasSeeder
php artisan db:seed --class=SolicitudesPermissionsSeeder
```

### 3. Permisos al Rol Admin
Los permisos se asignan automáticamente al rol 'admin' en el seeder.

### 4. Verificación
```bash
# Verificar tablas
php artisan db:table gup_sc_solicitudes

# Verificar datos
php artisan tinker --execute="echo App\Models\SolicitudCategoria::count()"
```

## Uso en Producción

### Acceso al Módulo
1. Login con usuario que tenga permiso `solicitudes.ver`
2. Menú: **Utilidades → Solicitudes Comunitarias**
3. Vista optimizada con catálogo precargado

### Crear Solicitud
1. Click en "Nueva Solicitud"
2. Seleccionar ciudadano, categoría y prioridad
3. Completar asunto y descripción
4. Opcional: Adjuntar archivos, agregar ubicación
5. Sistema genera número automáticamente

### Seguimiento
- Cambiar estado con comentarios
- Asignar a funcionarios
- Ver historial completo
- Calificar al cerrar

## Endpoints de Prueba

### Con Postman/Insomnia
```http
GET http://127.0.0.1:8003/api/v1/solicitudes/catalogo
Authorization: Bearer {sanctum_token}
Accept: application/json
```

### Respuesta Esperada
```json
{
  "success": true,
  "data": {
    "categorias": [...],
    "estados": [...],
    "prioridades": [...]
  }
}
```

## Notas Técnicas

- Todas las consultas optimizadas con `select()` específicos
- Relaciones con Eager Loading para evitar N+1
- Soft Deletes activado para auditoría
- JSON cast automático para campos `adjuntos`
- Timestamps automáticos en todas las tablas
- Foreign keys con `onDelete` apropiados
- Índices en todas las columnas de búsqueda frecuente

## Próximas Mejoras (Opcional)

- [ ] Exportación a PDF/Excel
- [ ] Gráficos de estadísticas
- [ ] API pública para ciudadanos
- [ ] Notificaciones por email/SMS
- [ ] Integración con Google Maps
- [ ] Dashboard geográfico

---

**Desarrollado siguiendo**: 
- Arquitectura SOA
- Principios SOLID
- PSR-12 Code Style
- Laravel Best Practices
- RESTful API Standards
