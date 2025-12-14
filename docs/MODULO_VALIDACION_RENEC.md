# Módulo de Validación RENEC - Documentación Técnica

## 📋 Índice

1. [Descripción General](#descripción-general)
2. [Arquitectura del Sistema](#arquitectura-del-sistema)
3. [Instalación y Configuración](#instalación-y-configuración)
4. [Uso del Módulo](#uso-del-módulo)
5. [API REST - Endpoints](#api-rest---endpoints)
6. [Migración a RENEC Real](#migración-a-renec-real)
7. [Solución de Problemas](#solución-de-problemas)

---

## 📖 Descripción General

El **Módulo de Validación RENEC** permite verificar la identidad de los ciudadanos registrados en el sistema contra la base de datos del **Registro Nacional del Estado Civil (RENEC)** de Colombia.

### Características Principales

✅ **Validación de Identidad**: Verifica documento, nombres, apellidos y fecha de nacimiento  
✅ **Modo Dual**: Mock para desarrollo, API real para producción  
✅ **Validación Individual**: Un ciudadano a la vez  
✅ **Validación en Lote**: Múltiples ciudadanos simultáneamente  
✅ **Historial Completo**: Registro de todas las validaciones realizadas  
✅ **Estadísticas**: Dashboard con métricas de validación  
✅ **Logging Dedicado**: Canal de logs independiente para auditoría

---

## 🏗️ Arquitectura del Sistema

### Diagrama de Componentes

```
┌─────────────────────────────────────────────────────────────┐
│                    API REST Endpoints                        │
│              /api/v1/validation/*                           │
└────────────────────────┬────────────────────────────────────┘
                         │
                         ▼
┌─────────────────────────────────────────────────────────────┐
│         ValidationController                                │
│   - validateCiudadano()                                     │
│   - getValidationStatus()                                   │
│   - validateBatch()                                         │
└────────────────────────┬────────────────────────────────────┘
                         │
                         ▼
┌─────────────────────────────────────────────────────────────┐
│       RenecValidationService                                │
│   - Lógica de negocio                                       │
│   - Gestión de intentos                                     │
│   - Guardado de resultados                                  │
└────────────────────────┬────────────────────────────────────┘
                         │
                         ▼
┌─────────────────────────────────────────────────────────────┐
│     IdentityValidatorInterface (Patrón Strategy)            │
└────────────┬───────────────────────────────┬────────────────┘
             │                               │
             ▼                               ▼
┌────────────────────────┐    ┌─────────────────────────────┐
│  RenecMockProvider     │    │  RenecApiProvider           │
│  (Desarrollo)          │    │  (Producción)               │
│  - Datos simulados     │    │  - API real RENEC           │
│  - Sin conexión real   │    │  - HTTP requests            │
└────────────────────────┘    └─────────────────────────────┘
```

### Estructura de Archivos

```
app/
├── Http/Controllers/Api/V1/
│   └── ValidationController.php          # Controlador API
├── Models/
│   └── Ciudadano.php                     # Modelo actualizado
└── Services/Validation/
    ├── RenecValidationService.php        # Servicio principal
    ├── Contracts/
    │   └── IdentityValidatorInterface.php # Contrato
    └── Providers/
        ├── RenecMockProvider.php          # Mock para desarrollo
        └── RenecApiProvider.php           # Proveedor real

database/migrations/
└── 2025_12_12_205416_add_renec_validation_to_gup_ciudadanos_table.php

routes/api_v1/
└── validation.php                        # Rutas API

config/
├── services.php                          # Configuración RENEC
└── logging.php                           # Canal de logs

storage/logs/
└── validation.log                        # Logs de validación
```

---

## ⚙️ Instalación y Configuración

### 1. Migración de Base de Datos

```bash
php artisan migrate
```

Esto agregará los siguientes campos a `gup_ciudadanos`:

| Campo | Tipo | Descripción |
|-------|------|-------------|
| `validacion_renec_estado` | ENUM | Estado: pendiente, validado, rechazado, error |
| `validacion_renec_fecha` | TIMESTAMP | Fecha de última validación |
| `validacion_renec_respuesta` | JSON | Respuesta completa de RENEC |
| `validacion_renec_intentos` | INTEGER | Contador de intentos |
| `validacion_renec_coincidencia` | DECIMAL | Porcentaje 0-100 |
| `validacion_renec_discrepancias` | JSON | Campos con diferencias |

### 2. Configuración en `.env`

Agregar al archivo `.env`:

```env
# Configuración RENEC
RENEC_MODE=mock              # mock | production
RENEC_API_URL=               # URL de API real (dejar vacío en desarrollo)
RENEC_API_KEY=               # Clave API (dejar vacío en desarrollo)
RENEC_TIMEOUT=30             # Timeout en segundos
```

### 3. Limpiar Cachés

```bash
php artisan config:clear
php artisan cache:clear
php artisan optimize:clear
```

---

## 🚀 Uso del Módulo

### Desde el Código (PHP)

```php
use App\Services\Validation\RenecValidationService;
use App\Models\Ciudadano;

// Inicializar servicio
$validationService = new RenecValidationService();

// Validar un ciudadano
$ciudadano = Ciudadano::find(1);
$resultado = $validationService->validateCiudadano($ciudadano);

if ($resultado['success']) {
    $data = $resultado['data'];
    echo "Válido: " . ($data['valido'] ? 'SÍ' : 'NO');
    echo "Coincidencia: " . $data['coincidencia'] . "%";
}

// Validar múltiples ciudadanos
$resultados = $validationService->validateBatch([1, 2, 3, 4, 5]);
```

### Desde la API REST

#### Validar un ciudadano individual

```bash
POST http://127.0.0.1:8003/api/v1/validation/ciudadanos/1
```

**Respuesta:**
```json
{
  "success": true,
  "message": "Validación completada exitosamente",
  "data": {
    "valido": true,
    "coincidencia": 100.0,
    "datos_validador": {
      "nombres": "JUAN CARLOS",
      "apellidos": "PÉREZ GÓMEZ",
      "fecha_nacimiento": "1990-05-15",
      "sexo": "M",
      "estado_documento": "VIGENTE"
    },
    "discrepancias": [],
    "mensaje": "Validación exitosa con RENEC (Mock)",
    "proveedor": "RENEC_MOCK"
  }
}
```

#### Obtener estado de validación

```bash
GET http://127.0.0.1:8003/api/v1/validation/ciudadanos/1/status
```

**Respuesta:**
```json
{
  "success": true,
  "message": "Estado de validación obtenido",
  "data": {
    "estado": "validado",
    "fecha": "2025-12-12T20:54:16.000000Z",
    "coincidencia": 100.0,
    "intentos": 1,
    "discrepancias": null
  }
}
```

#### Validación en lote

```bash
POST http://127.0.0.1:8003/api/v1/validation/batch
Content-Type: application/json

{
  "ciudadano_ids": [1, 2, 3, 4, 5]
}
```

**Respuesta:**
```json
{
  "success": true,
  "message": "Validación en lote completada",
  "data": {
    "total": 5,
    "exitosos": 5,
    "fallidos": 0,
    "resultados": [...]
  }
}
```

#### Estadísticas de validación

```bash
GET http://127.0.0.1:8003/api/v1/validation/stats
```

**Respuesta:**
```json
{
  "success": true,
  "message": "Estadísticas de validación obtenidas",
  "data": {
    "total_ciudadanos": 150,
    "validados": 120,
    "rechazados": 5,
    "pendientes": 20,
    "con_error": 5,
    "porcentaje_validado": 80.0
  }
}
```

#### Información del proveedor

```bash
GET http://127.0.0.1:8003/api/v1/validation/provider
```

**Respuesta:**
```json
{
  "success": true,
  "message": "Información del proveedor obtenida",
  "data": {
    "provider_name": "RENEC Mock Provider",
    "is_available": true,
    "mode": "mock"
  }
}
```

---

## 🔄 API REST - Endpoints

### Tabla de Endpoints

| Método | Endpoint | Descripción | Autenticación |
|--------|----------|-------------|---------------|
| `POST` | `/api/v1/validation/ciudadanos/{id}` | Validar ciudadano | Opcional |
| `GET` | `/api/v1/validation/ciudadanos/{id}/status` | Ver estado | Opcional |
| `POST` | `/api/v1/validation/batch` | Validación masiva | Opcional |
| `GET` | `/api/v1/validation/stats` | Estadísticas | Opcional |
| `GET` | `/api/v1/validation/provider` | Info proveedor | Opcional |

### Códigos de Respuesta HTTP

- `200 OK`: Operación exitosa
- `404 Not Found`: Ciudadano no encontrado
- `422 Unprocessable Entity`: Datos de validación incorrectos
- `500 Internal Server Error`: Error del servidor

---

## 🔌 Migración a RENEC Real

### Paso 1: Obtener Credenciales RENEC

1. Registrarse en el portal de RENEC: `https://www.registraduria.gov.co`
2. Solicitar acceso a la API de validación de identidad
3. Obtener:
   - **API URL**: URL base del servicio
   - **API KEY**: Token de autenticación

### Paso 2: Actualizar Configuración

Modificar el archivo `.env`:

```env
# Configuración RENEC - PRODUCCIÓN
RENEC_MODE=production
RENEC_API_URL=https://api.renec.gov.co/v1
RENEC_API_KEY=tu_clave_api_real_aqui
RENEC_TIMEOUT=30
```

### Paso 3: Limpiar Cachés

```bash
php artisan config:clear
php artisan cache:clear
```

### Paso 4: Probar Conexión

Verificar que el servicio esté disponible:

```bash
GET http://127.0.0.1:8003/api/v1/validation/provider
```

Debe devolver:
```json
{
  "provider_name": "RENEC API Provider",
  "is_available": true,
  "mode": "production"
}
```

### Paso 5: Validación de Prueba

Realizar una validación de prueba con un ciudadano conocido:

```bash
POST http://127.0.0.1:8003/api/v1/validation/ciudadanos/1
```

### Paso 6: Monitoreo

Revisar los logs en `storage/logs/validation.log`:

```bash
tail -f storage/logs/validation.log
```

---

## 📊 Datos Validados con RENEC

### Campos que se Validan

| Campo Sistema | Campo RENEC | Prioridad |
|---------------|-------------|-----------|
| `tipo_identificacion_id` | Tipo documento | ⭐⭐⭐ |
| `numero_identificacion` | Número documento | ⭐⭐⭐ |
| `1er_nombre` | Primer nombre | ⭐⭐⭐ |
| `2do_nombre` | Segundo nombre | ⭐⭐ |
| `1er_apellido` | Primer apellido | ⭐⭐⭐ |
| `2do_apellido` | Segundo apellido | ⭐⭐ |
| `fecha_nacimiento` | Fecha nacimiento | ⭐⭐⭐ |
| `genero_id` | Sexo | ⭐⭐ |

### Estados de Validación

- **pendiente**: No se ha validado aún (estado inicial)
- **validado**: Validación exitosa con RENEC
- **rechazado**: Discrepancias encontradas
- **error**: Error técnico en la validación

---

## 🔍 Solución de Problemas

### Problema: "El servicio de validación RENEC no está disponible"

**Causa**: El proveedor no puede conectarse a la API.

**Solución**:
```bash
# Verificar configuración
php artisan tinker
>>> config('services.renec.mode')
>>> config('services.renec.api_url')

# Limpiar caché
php artisan config:clear
```

### Problema: "Ciudadano no encontrado"

**Causa**: El ID del ciudadano no existe en la base de datos.

**Solución**: Verificar que el ciudadano existe:
```bash
php artisan tinker
>>> App\Models\Ciudadano::find(1)
```

### Problema: Error 422 en validación batch

**Causa**: IDs inválidos o formato incorrecto.

**Solución**: Verificar formato JSON:
```json
{
  "ciudadano_ids": [1, 2, 3]  // Array de números
}
```

### Problema: Timeout en validaciones

**Causa**: El timeout es muy corto.

**Solución**: Aumentar en `.env`:
```env
RENEC_TIMEOUT=60  # 60 segundos
```

---

## 📝 Logs y Auditoría

### Canal de Logs

Todos los eventos se registran en `storage/logs/validation.log`:

```
[2025-12-12 20:54:16] validation.INFO: RenecValidationService inicializado {"mode":"mock","provider":"RENEC Mock Provider"}
[2025-12-12 20:54:16] validation.INFO: Iniciando validación de ciudadano {"ciudadano_id":1,"documento":"1234567890"}
[2025-12-12 20:54:17] validation.INFO: Validación completada {"ciudadano_id":1,"valido":true,"coincidencia":100}
[2025-12-12 20:54:17] validation.INFO: Resultado de validación guardado {"ciudadano_id":1,"estado":"validado","intentos":1}
```

### Consultar Logs

```bash
# Últimas 50 líneas
tail -n 50 storage/logs/validation.log

# Seguimiento en tiempo real
tail -f storage/logs/validation.log

# Filtrar por ciudadano
grep "ciudadano_id:1" storage/logs/validation.log
```

---

## 🔐 Seguridad y Buenas Prácticas

### Recomendaciones de Seguridad

1. **Proteger API Key**: Nunca commitear `.env` al repositorio
2. **Rate Limiting**: Implementar límites de peticiones
3. **Validar Entradas**: Siempre sanitizar datos de entrada
4. **HTTPS**: Usar conexión segura en producción
5. **Logs**: No registrar datos sensibles en logs

### Optimización de Rendimiento

1. **Caché**: Cachear resultados de validaciones exitosas
2. **Queues**: Usar colas para validaciones masivas
3. **Batch Size**: Limitar validaciones en lote a 100 registros
4. **Timeout**: Ajustar según latencia de red

---

## 📚 Referencias

- **RENEC**: https://www.registraduria.gov.co
- **Laravel HTTP Client**: https://laravel.com/docs/http-client
- **Documentación API**: Consultar con RENEC una vez obtenido acceso

---

## 📞 Soporte

Para soporte técnico o consultas:
- **Logs**: `storage/logs/validation.log`
- **Email**: soporte@sistema.local
- **Documentación adicional**: `/docs`

---

**Versión**: 1.0  
**Fecha**: Diciembre 2025  
**Autor**: Sistema de Gestión JAL/JAC
