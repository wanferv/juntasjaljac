<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Protección contra Manipulación de Parámetros
    |--------------------------------------------------------------------------
    |
    | Configuración del middleware de seguridad que previene ataques de
    | manipulación de parámetros (Parameter Tampering Attack).
    |
    | Cumple con: "No se debe permitir el envío o cambio de parámetros por URL"
    |
    */

    /*
    |--------------------------------------------------------------------------
    | Habilitar Protección
    |--------------------------------------------------------------------------
    |
    | Activa o desactiva la protección global contra manipulación de parámetros.
    | Se recomienda mantener en 'true' para ambientes de producción.
    |
    */
    'enabled' => env('PREVENT_URL_TAMPERING', true),

    /*
    |--------------------------------------------------------------------------
    | Modo Estricto
    |--------------------------------------------------------------------------
    |
    | En modo estricto, se bloquean TODOS los parámetros en URL para
    | operaciones de modificación (POST, PUT, PATCH, DELETE).
    |
    */
    'strict_mode' => env('PREVENT_URL_TAMPERING_STRICT', true),

    /*
    |--------------------------------------------------------------------------
    | Parámetros Permitidos en GET
    |--------------------------------------------------------------------------
    |
    | Lista de parámetros que SÍ se permiten en la URL para peticiones GET.
    | Solo para filtrado, ordenamiento y paginación.
    |
    */
    'allowed_get_parameters' => [
        // Paginación
        'page', 'per_page', 'limit', 'offset', 'skip', 'take',
        
        // Ordenamiento
        'sort', 'order', 'order_by', 'direction', 'sort_by',
        
        // Filtros básicos (solo lectura)
        'search', 'q', 'query', 'filter', 'filters', 'term',
        
        // Campos de respuesta
        'fields', 'include', 'with', 'relations',
        
        // Formato de exportación
        'format', 'formato', 'export',
        
        // Filtros temporales (solo lectura)
        'fecha_inicio', 'fecha_fin', 'fecha', 'desde', 'hasta',
        
        // Filtros geográficos (solo lectura)
        'departamento', 'ciudad', 'zona', 'comuna',
        
        // Filtros de estado (solo lectura)
        'id_estado', 'estado', 'activo',
        
        // Parámetros de ubicación (solo para consultas de catálogos dependientes)
        'pais_id', 'departamento_id', 'ciudad_id', 'zona_id', 
        'comuna_id', 'corregimiento_id', 'barrio_id', 'vereda_id', 'tipo',
        
        // Otros filtros de solo lectura
        'categoria', 'tipo_entidad', 'categoria_id',
    ],

    /*
    |--------------------------------------------------------------------------
    | Rutas Exentas
    |--------------------------------------------------------------------------
    |
    | Rutas que están exentas de esta validación.
    | Solo para casos muy específicos y justificados.
    | Usar patrones glob (*, ?, etc.)
    |
    */
    'exempt_routes' => [
        'api/v1/catalogos/*',        // Catálogos públicos de solo lectura
        'api/v1/auth/*',              // Autenticación
        'sanctum/*',                  // Laravel Sanctum
        '_debugbar/*',                // Laravel Debugbar (solo dev)
    ],

    /*
    |--------------------------------------------------------------------------
    | Patrones de Parámetros Sensibles
    |--------------------------------------------------------------------------
    |
    | Patrones que identifican parámetros sensibles que NO deben
    | aparecer en la URL bajo ninguna circunstancia.
    | Usa patrones glob (* coincide con cualquier cosa)
    |
    */
    'sensitive_patterns' => [
        '*_id',              // Todos los IDs de relaciones
        'id',                // ID directo
        '*password*',        // Contraseñas
        '*token*',           // Tokens
        '*secret*',          // Secretos y claves
        'email',             // Correos electrónicos
        'documento',         // Números de documento
        'identificacion',    // Números de identificación
        'numero_identificacion', // Número de identificación completo
        '*role*',            // Roles de usuario
        '*permission*',      // Permisos
        'precio',            // Información financiera
        'monto',             // Cantidades monetarias
        'saldo',             // Saldos
        'valor',             // Valores numéricos sensibles
        '*nit*',             // NIT de empresas
        '*telefono*',        // Teléfonos
        '*celular*',         // Celulares
        '*direccion*',       // Direcciones
        'observaciones',     // Observaciones que pueden contener datos sensibles
        'motivo_rechazo',    // Motivos de rechazo
        '*archivo*',         // Rutas de archivos
        '*path*',            // Rutas del sistema
        'cumple',            // Estados de cumplimiento
        'aprobado',          // Estados de aprobación
        'verificado',        // Estados de verificación
        '*fecha_verificacion*', // Fechas de verificación
        '*verificado_por*',  // Usuario que verificó
        '*updated_by*',      // Usuario que actualizó
        '*created_by*',      // Usuario que creó
        '*deleted_by*',      // Usuario que eliminó
    ],

    /*
    |--------------------------------------------------------------------------
    | Logging
    |--------------------------------------------------------------------------
    |
    | Configuración del registro de intentos de manipulación detectados.
    |
    */
    'logging' => [
        'enabled' => env('LOG_URL_TAMPERING', true),
        'level' => 'warning', // debug, info, warning, error, critical
        'channel' => env('LOG_CHANNEL', 'stack'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Respuesta de Error
    |--------------------------------------------------------------------------
    |
    | Configuración de la respuesta cuando se detecta un intento de manipulación.
    |
    */
    'error_response' => [
        'http_code' => 403,
        'message' => 'Petición bloqueada por razones de seguridad',
        'include_details' => env('APP_DEBUG', false), // Solo en desarrollo
    ],

    /*
    |--------------------------------------------------------------------------
    | Alertas de Seguridad
    |--------------------------------------------------------------------------
    |
    | Enviar alertas cuando se detectan múltiples intentos de manipulación
    | desde la misma IP o usuario.
    |
    */
    'security_alerts' => [
        'enabled' => env('SECURITY_ALERTS_ENABLED', false),
        'threshold' => 5, // Número de intentos antes de alertar
        'time_window' => 60, // Minutos
        'notification_channels' => ['mail', 'slack'],
    ],

];
