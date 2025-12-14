# Módulo de Dignatarios - Gestión de Estructura Organizativa

## Descripción General

Módulo completo para administrar la estructura organizativa de las Juntas de Acción Comunal (JAC) y Juntas de Acción Local (JAL), permitiendo gestionar dignatarios electos, sus cargos, periodos de vigencia, comisiones y visualizar el organigrama jerárquico.

## Características Principales

### 1. Gestión de Cargos
- **Mesa Directiva**: Presidente, Vicepresidente, Tesorero, Secretario, Fiscal
- **Vocales**: Hasta 3 vocales opcionales
- **Comisiones**: Coordinadores y miembros
- Jerarquía por niveles (1-10)
- Marcaje de cargos obligatorios vs opcionales

### 2. Gestión de Periodos
- Periodos de 4 años (estándar colombiano)
- Estados: futuro, activo, cerrado
- Validación de vigencia automática
- Cierre masivo de periodo con actualización de todos los cargos

### 3. Gestión de Dignatarios
- Registro de ciudadano en cargo específico
- Validaciones:
  - Cargo no duplicado (único cargo activo por junta/periodo)
  - Ciudadano sin cargo activo existente
- Búsqueda AJAX de ciudadanos (Select2)
- Upload de documento de nombramiento (PDF)
- Finalización de cargo con motivo (renuncia, destitución, etc.)
- Historial completo de cambios

### 4. Gestión de Comisiones
- 8 comisiones predefinidas:
  - Obras
  - Salud
  - Educación
  - Deportes y Recreación
  - Cultura
  - Medio Ambiente
  - Seguridad
  - Asuntos Sociales
- Cada comisión con icono y color personalizado

### 5. Organigrama Jerárquico
- Vista interactiva con Alpine.js
- Filtrado por junta y periodo
- Visualización de Mesa Directiva con avatares color-coded
- Agrupación automática por comisiones
- Exportación a PDF (pendiente implementación completa)

## Estructura de Base de Datos

### Tablas Principales

#### gup_cargos
```sql
- id (PK)
- nombre (unique)
- nivel_jerarquico (1-10)
- es_obligatorio (boolean)
- activo (boolean)
- timestamps
```

#### gup_periodos
```sql
- id (PK)
- nombre
- fecha_inicio
- fecha_fin
- estado (futuro/activo/cerrado)
- timestamps
```

#### gup_comisiones
```sql
- id (PK)
- nombre (unique)
- icono (Tabler Icons class)
- color (hex)
- activo (boolean)
- timestamps
```

#### gup_dignatarios
```sql
- id (PK)
- id_junta (FK)
- id_ciudadano (FK)
- id_cargo (FK)
- id_periodo (FK)
- id_comision (FK, nullable)
- fecha_posesion
- fecha_retiro (nullable)
- motivo_retiro (enum, nullable)
- estado (activo/inactivo/suspendido)
- documento_nombramiento (path, nullable)
- observaciones (text, nullable)
- created_by (FK users)
- updated_by (FK users)
- timestamps
- deleted_at (soft deletes)
```

**Constraints:**
- Unique: (id_junta, id_cargo, id_periodo) WHERE estado = 'activo'

## Rutas del Módulo

### CRUD de Dignatarios
```
GET    /dignatarios              - Listado con filtros
GET    /dignatarios/create       - Formulario de registro
POST   /dignatarios              - Guardar nuevo dignatario
GET    /dignatarios/{id}         - Ver detalle
GET    /dignatarios/{id}/edit    - Formulario de edición
PUT    /dignatarios/{id}         - Actualizar dignatario
DELETE /dignatarios/{id}         - Eliminar (soft delete)
```

### Rutas Especiales
```
POST GET /dignatarios/ciudadano/buscar  - Búsqueda AJAX de ciudadanos
POST     /dignatarios/{id}/finalizar     - Finalizar cargo anticipadamente
```

### Organigrama
```
GET /organigrama               - Vista principal con filtros
GET /organigrama/obtener       - Endpoint AJAX para datos jerárquicos
GET /organigrama/pdf           - Generar PDF del organigrama
```

## Archivos Principales

### Modelos
- `app/Models/Cargo.php` - Gestión de cargos con scopes
- `app/Models/Periodo.php` - Periodos con validación de vigencia
- `app/Models/Comision.php` - Catálogo de comisiones
- `app/Models/Dignatario.php` - Modelo central con relaciones

### Servicios
- `app/Services/OrganizacionService.php` - Lógica de negocio completa

### Controladores
- `app/Http/Controllers/Estructura/DignatarioController.php` - CRUD
- `app/Http/Controllers/Estructura/OrganigramaController.php` - Visualización

### Vistas
- `resources/views/estructura/dignatarios/index.blade.php` - Listado
- `resources/views/estructura/dignatarios/create.blade.php` - Registro
- `resources/views/estructura/dignatarios/edit.blade.php` - Edición
- `resources/views/estructura/dignatarios/show.blade.php` - Detalle
- `resources/views/estructura/organigrama/index.blade.php` - Organigrama

### Migraciones
- `2025_11_25_132219_create_gup_cargos_table.php`
- `2025_11_25_132224_create_gup_periodos_table.php`
- `2025_11_25_132230_create_gup_dignatarios_table.php`
- `2025_11_25_132243_create_gup_comisiones_table.php`

### Seeders
- `database/seeders/CargosSeeder.php` - 10 cargos estándar
- `database/seeders/ComisionesSeeder.php` - 8 comisiones
- `database/seeders/PeriodosSeeder.php` - Periodos 2019-2023 y 2023-2027

## Uso del Módulo

### 1. Crear un Dignatario

1. Ir a `/dignatarios`
2. Click en "Nuevo Dignatario"
3. Seleccionar:
   - Junta
   - Periodo
   - Ciudadano (búsqueda AJAX)
   - Cargo
   - Comisión (opcional)
4. Especificar fecha de posesión
5. Subir documento de nombramiento (opcional)
6. Guardar

**Validaciones automáticas:**
- El cargo no debe estar ocupado en la misma junta/periodo
- El ciudadano no debe tener otro cargo activo
- El periodo debe existir y ser válido

### 2. Editar un Dignatario

1. En el listado, click en "Editar"
2. Modificar campos permitidos (no se puede cambiar el ciudadano)
3. Actualizar documento si es necesario
4. Guardar cambios

### 3. Finalizar un Cargo

Desde la vista de edición:
1. Scroll hasta "Finalizar Cargo"
2. Especificar:
   - Fecha de retiro
   - Motivo (culminación, renuncia, destitución, fallecimiento, otro)
   - Observaciones
3. Confirmar finalización

Esto marca el cargo como inactivo y libera el puesto.

### 4. Ver Organigrama

1. Ir a `/organigrama`
2. Seleccionar Junta y Periodo
3. El sistema muestra:
   - Mesa Directiva con avatares coloreados por nivel jerárquico
   - Comisiones agrupadas con sus miembros
   - Información de contacto de cada dignatario

4. Click en "Descargar PDF" para exportar (requiere implementación completa)

### 5. Cerrar un Periodo

Desde el servicio OrganizacionService:
```php
$service = app(OrganizacionService::class);
$service->cerrarPeriodo($idPeriodo, '2027-12-31');
```

Esto:
- Finaliza todos los cargos activos del periodo
- Marca el periodo como "cerrado"
- Registra en auditoría

## Validaciones de Negocio

### Al Registrar Dignatario
✓ El cargo no debe estar ocupado (constraint DB)
✓ El ciudadano no debe tener otro cargo activo en la misma junta
✓ Todas las FK deben existir (cargo, periodo, comision)
✓ Documento debe ser PDF (máx 5MB)
✓ Fecha de posesión no puede ser futura más de 30 días

### Al Actualizar Dignatario
✓ Mismo ciudadano (no se permite cambiar)
✓ Mismas validaciones de cargo disponible si se cambia el cargo
✓ No se puede cambiar estado directamente (usar finalizar)

### Al Finalizar Cargo
✓ Fecha de retiro >= fecha de posesión
✓ Fecha de retiro <= fecha actual
✓ Motivo de retiro obligatorio
✓ Solo se puede finalizar cargos activos

## Integración con Otros Módulos

### Ciudadanos
- Lee datos de `gup_ciudadanos`
- Muestra nombre completo, documento, contacto
- Búsqueda AJAX por nombre o número de identificación

### Juntas
- Filtra juntas según permisos del usuario (getJuntasIdsForUser)
- Muestra solo juntas a las que tiene acceso

### Auditoría
- Usa trait `Auditable` en todos los modelos
- Registra create/update/delete automáticamente
- Incluye correlation_id para trazabilidad

### Usuarios
- Registra created_by y updated_by
- Valida permisos de acceso a juntas
- Muestra nombre del creador en vistas

## Tecnologías Utilizadas

### Backend
- Laravel 12
- Eloquent ORM
- Service Layer Pattern
- Soft Deletes
- File Storage (public disk)

### Frontend
- Alpine.js (reactive components)
- Select2 (búsqueda de ciudadanos)
- SweetAlert2 (confirmaciones)
- Tabler UI Kit (diseño)
- Bootstrap 5 (grid & components)
- Tabler Icons (iconografía)

### JavaScript
- Fetch API para AJAX
- Debouncing en búsquedas
- Template literals para DOM dinámico
- Event delegation

## Extensiones Futuras

### Alta Prioridad
- [ ] Implementar generación de PDF del organigrama
- [ ] Agregar permisos granulares (puede_editar_dignatarios)
- [ ] Notificaciones por email al asignar/finalizar cargo
- [ ] Calendario visual de periodos

### Media Prioridad
- [ ] Upload de foto del dignatario
- [ ] Firma digital en documentos
- [ ] Historial completo de auditoría en vista
- [ ] Dashboard con estadísticas de dignatarios
- [ ] Exportación a Excel del listado

### Baja Prioridad
- [ ] Importación masiva desde Excel
- [ ] Gráficos de rotación de dignatarios
- [ ] Comparación entre periodos
- [ ] Reporte de asistencia a reuniones
- [ ] Integración con votaciones electrónicas

## Troubleshooting

### Error: "El cargo ya está ocupado"
- Verificar que no exista otro dignatario activo con el mismo cargo en la junta/periodo
- Revisar en la BD: `SELECT * FROM gup_dignatarios WHERE id_junta=X AND id_cargo=Y AND id_periodo=Z AND estado='activo'`

### Error: "El ciudadano ya tiene un cargo activo"
- El ciudadano no puede tener múltiples cargos activos simultáneamente
- Finalizar el cargo anterior antes de asignar uno nuevo
- Revisar: `SELECT * FROM gup_dignatarios WHERE id_ciudadano=X AND estado='activo'`

### No aparecen ciudadanos en el Select2
- Verificar que la ruta `/dignatarios/ciudadano/buscar` esté configurada
- Verificar permisos de acceso a la tabla `gup_ciudadanos`
- Verificar que los ciudadanos tengan `1er_nombre` y `numero_identificacion`

### El organigrama no carga
- Verificar que la junta y periodo estén seleccionados
- Verificar en consola del navegador errores de JavaScript
- Verificar que la ruta `/organigrama/obtener` responda correctamente
- Revisar que existan dignatarios activos para esa junta/periodo

### Error al subir documento
- Verificar que el archivo sea PDF
- Verificar tamaño máximo (5MB)
- Verificar permisos de escritura en `storage/app/public`
- Ejecutar `php artisan storage:link` si no existe el symlink

## Comandos Útiles

```bash
# Ejecutar migraciones del módulo
php artisan migrate

# Ejecutar seeders
php artisan db:seed --class=CargosSeeder
php artisan db:seed --class=ComisionesSeeder
php artisan db:seed --class=PeriodosSeeder

# Rollback del módulo (cuidado, elimina datos)
php artisan migrate:rollback --step=4

# Crear symlink para documentos
php artisan storage:link

# Limpiar caché
php artisan cache:clear
php artisan config:clear
php artisan route:clear
```

## Soporte

Para más información, consultar:
- Documentación general del proyecto: `/docs`
- Instrucciones de desarrollo: `/.github/copilot-instructions.md`
- Arquitectura SOA: `/docs/ARQUITECTURA_SOA_DIAGRAMA.md`

---

**Versión:** 1.0  
**Fecha:** Noviembre 2025  
**Autor:** Equipo de Desarrollo GUP
