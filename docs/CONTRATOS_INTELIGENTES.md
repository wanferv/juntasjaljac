# Sistema de Contratos Inteligentes - Documentos Blockchain

## 🎯 Descripción General

El sistema implementa **contratos inteligentes** (smart contracts) para gestión automática de documentos mediante reglas autoejecutables registradas en blockchain.

## 🏗️ Arquitectura

### Componentes Principales

1. **ContratoDocumento (Modelo)**: Define las reglas y acciones
2. **ContratoService**: Motor de ejecución de contratos
3. **BlockchainService**: Registro inmutable de ejecuciones
4. **Sistema de Eventos**: Dispara contratos automáticamente

### Flujo de Ejecución

```
Documento Creado/Actualizado
    ↓
Evento Disparado (DocumentoCreado/DocumentoActualizado)
    ↓
Listener ejecuta ContratoService
    ↓
Evalúa Condiciones de todos los contratos activos
    ↓
Si condiciones se cumplen → Ejecuta Acciones
    ↓
Registra ejecución en Blockchain
```

## 📋 Tipos de Contratos Disponibles

### 1. Aprobación Automática
Aprueba documentos cuando se cumplen condiciones específicas.

**Ejemplo**:
```json
{
  "condiciones": [
    {"tipo": "min_firmas", "valor": 3}
  ],
  "acciones": [
    {"tipo": "cambiar_estado", "valor": 4}
  ]
}
```

### 2. Validación Multi-Firma
Requiere múltiples firmas digitales para validar el documento.

### 3. Vencimiento Automático
Marca documentos como vencidos después de un período específico.

### 4. Notificación en Cadena
Envía notificaciones automáticas según eventos del documento.

## 🔧 Condiciones Disponibles

| Tipo | Descripción | Valor |
|------|-------------|-------|
| `min_firmas` | Mínimo de firmas digitales requeridas | Integer |
| `tipo_documento` | IDs de tipos de documento permitidos | Array de IDs |
| `junta_especifica` | IDs de juntas permitidas | Array de IDs |
| `tamano_archivo` | Tamaño máximo de archivo en KB | Integer |
| `dias_desde_creacion` | Días transcurridos desde creación | Integer |
| `usuario_autorizado` | IDs de usuarios autorizados | Array de IDs |

## ⚡ Acciones Disponibles

| Tipo | Descripción | Valor |
|------|-------------|-------|
| `cambiar_estado` | Cambia el estado del documento | ID de estado |
| `enviar_notificacion` | Envía notificación a usuarios | `{usuarios: [], mensaje: ""}` |
| `generar_reporte` | Genera reporte del documento | N/A |
| `marcar_vencido` | Marca documento como vencido | N/A |
| `crear_tarea` | Crea tarea para usuario | `{asignado: ID, descripcion: ""}` |

## 🚀 Uso Programático

### Crear un Contrato

```php
use App\Services\ContratoService;

$contratoService = app(ContratoService::class);

$contratoService->crearContrato([
    'name' => 'Mi Contrato',
    'descripcion' => 'Descripción del contrato',
    'id_tipo_contrato' => 1,
    'condiciones' => [
        ['tipo' => 'min_firmas', 'valor' => 3]
    ],
    'acciones' => [
        ['tipo' => 'cambiar_estado', 'valor' => 4]
    ],
    'activo' => true,
    'prioridad' => 1,
    'id_user_creador' => auth()->id()
]);
```

### Ejecutar Contrato Manualmente

```php
use App\Models\Documento;
use App\Models\ContratoDocumento;
use App\Services\ContratoService;

$documento = Documento::find(1);
$contrato = ContratoDocumento::find(1);
$contratoService = app(ContratoService::class);

$resultado = $contratoService->ejecutarContrato($contrato, $documento, 'manual');
```

### Firmar un Documento

```php
use App\Models\FirmaDigital;

FirmaDigital::create([
    'id_documento' => $documentoId,
    'id_usuario_firmante' => auth()->id(),
    'hash_firma' => FirmaDigital::generarHashFirma($documentoId, auth()->id()),
    'comentario' => 'Aprobado',
    'firmado_at' => now()
]);

// Esto disparará automáticamente los contratos de multi-firma
```

## 📊 Auditoría y Trazabilidad

Todas las ejecuciones de contratos se registran en:

1. **Tabla `gj_doc_contratos_ejecuciones`**: Historial completo
2. **Blockchain (`gj_doc_blockchain`)**: Registro inmutable

### Consultar Historial

```php
use App\Services\ContratoService;

$contratoService = app(ContratoService::class);
$historial = $contratoService->obtenerHistorialEjecuciones($documentoId);
```

## 🔐 Seguridad

- ✅ Todas las ejecuciones se registran en blockchain
- ✅ Hash SHA-256 para firma digital
- ✅ Validación de permisos de usuario
- ✅ Auditoría completa de cambios
- ✅ Integridad de cadena de bloques verificable

## 🎓 Ejemplos de Uso Real

### Caso 1: Documentos de Alto Riesgo
```json
{
  "name": "Validación Documentos Críticos",
  "condiciones": [
    {"tipo": "tipo_documento", "valor": [3, 4]},
    {"tipo": "min_firmas", "valor": 5}
  ],
  "acciones": [
    {"tipo": "cambiar_estado", "valor": 4},
    {"tipo": "enviar_notificacion", "valor": {"usuarios": [1, 2], "mensaje": "Documento crítico aprobado"}}
  ]
}
```

### Caso 2: Control de Vencimiento
```json
{
  "name": "Renovación Automática Requerida",
  "condiciones": [
    {"tipo": "dias_desde_creacion", "valor": 180}
  ],
  "acciones": [
    {"tipo": "cambiar_estado", "valor": 3},
    {"tipo": "crear_tarea", "valor": {"asignado": 1, "descripcion": "Renovar documento"}}
  ]
}
```

## 🛠️ Comandos Útiles

```bash
# Ejecutar migraciones
php artisan migrate --path=database/migrations/2025_11_20_000004_create_contratos_inteligentes_tables.php

# Poblar contratos de ejemplo
php artisan db:seed --class=ContratoInteligenteDemoSeeder

# Ver logs de ejecución
tail -f storage/logs/laravel.log | grep "Contrato"
```

## 🔄 Estados de Documento

| ID | Estado | Descripción |
|----|--------|-------------|
| 1 | Válido | Documento activo |
| 2 | Descontinuado | Ya no aplica |
| 3 | Pendiente Aprobación | Esperando validación |
| 4 | Aprobado | Validado por contrato |
| 5 | Rechazado | No cumple criterios |
| 6 | Vencido | Fuera de vigencia |

## 📈 Próximas Mejoras

- [ ] Interfaz web para gestión de contratos
- [ ] Contratos con condiciones OR (actualmente solo AND)
- [ ] Integración con notificaciones push
- [ ] Dashboard de analytics de contratos
- [ ] API RESTful para gestión externa
