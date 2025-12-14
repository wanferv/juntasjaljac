<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware de Seguridad: Bloquea manipulación de parámetros por URL
 * 
 * Este middleware previene ataques de manipulación de parámetros (Parameter Tampering)
 * al validar que solo se acepten parámetros a través del cuerpo de la petición (POST/PUT/PATCH)
 * para operaciones de modificación de datos.
 * 
 * Cumple con el requerimiento: "No se debe permitir el envío o cambio de parámetros por URL"
 * 
 * @package App\Http\Middleware
 * @author Sistema de Gestión Poblacional
 * @version 1.0.0
 */
class PreventUrlParameterTampering
{
    /**
     * Métodos HTTP que NO deben tener parámetros sensibles en la URL
     * @var array
     */
    protected array $restrictedMethods = ['POST', 'PUT', 'PATCH', 'DELETE'];

    /**
     * Parámetros permitidos en query string para GET requests
     * Solo para filtrado, ordenamiento y paginación
     * @var array
     */
    protected array $allowedGetParams = [];

    /**
     * Rutas que están exentas de esta validación
     * Solo para casos muy específicos y justificados
     * @var array
     */
    protected array $exemptRoutes = [];

    /**
     * Patrones de parámetros sensibles
     * @var array
     */
    protected array $sensitivePatterns = [];

    /**
     * Constructor
     */
    public function __construct()
    {
        // Cargar configuración desde config/security.php
        $this->allowedGetParams = config('security.allowed_get_parameters', []);
        $this->exemptRoutes = config('security.exempt_routes', []);
        $this->sensitivePatterns = config('security.sensitive_patterns', []);
    }

    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Verificar si la protección está habilitada
        if (!config('security.enabled', true)) {
            return $next($request);
        }

        // Verificar si la ruta está exenta
        if ($this->isExemptRoute($request)) {
            return $next($request);
        }

        // REGLA 1: Para métodos de modificación (POST, PUT, PATCH, DELETE)
        // NO se permiten parámetros en la URL (query string)
        if (in_array($request->method(), $this->restrictedMethods)) {
            $queryParams = $request->query->all();
            
            // Si hay parámetros en la URL, bloquear la petición
            if (!empty($queryParams)) {
                $this->logTamperingAttempt($request, 'QUERY_PARAMS_IN_MUTATION', $queryParams);

                return response()->json([
                    'success' => false,
                    'message' => config('security.error_response.message', 'Petición bloqueada por razones de seguridad'),
                    'error' => 'No se permiten parámetros en la URL para esta operación',
                    'code' => 'URL_PARAMETER_TAMPERING_DETECTED'
                ], config('security.error_response.http_code', 403));
            }
        }

        // REGLA 2: Para métodos GET, solo permitir parámetros seguros
        if ($request->method() === 'GET') {
            $queryParams = array_keys($request->query->all());
            $unauthorizedParams = array_diff($queryParams, $this->allowedGetParams);

            // Verificar si hay parámetros no autorizados que parecen ser IDs o datos sensibles
            foreach ($unauthorizedParams as $param) {
                // Detectar patrones sospechosos: id, user_id, role_id, etc.
                if ($this->isSensitiveParameter($param)) {
                    $this->logTamperingAttempt($request, 'SENSITIVE_PARAMETER_IN_GET', [
                        'parameter' => $param,
                        'value' => $request->query($param)
                    ]);

                    return response()->json([
                        'success' => false,
                        'message' => config('security.error_response.message', 'Petición bloqueada por razones de seguridad'),
                        'error' => config('security.error_response.include_details', false) 
                            ? "El parámetro '{$param}' no está permitido en la URL" 
                            : 'Parámetros no autorizados detectados',
                        'code' => 'SENSITIVE_PARAMETER_IN_URL'
                    ], config('security.error_response.http_code', 403));
                }
            }
        }

        // REGLA 3: Validar que los datos sensibles vengan en el cuerpo de la petición
        if (in_array($request->method(), ['POST', 'PUT', 'PATCH']) && config('security.strict_mode', true)) {
            // Asegurar que hay contenido en el body para operaciones de modificación
            if (empty($request->all()) && !$request->isMethod('GET')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Datos requeridos en el cuerpo de la petición',
                    'error' => 'La petición debe incluir datos en el cuerpo (body)',
                    'code' => 'MISSING_REQUEST_BODY'
                ], 400);
            }
        }

        return $next($request);
    }

    /**
     * Verificar si la ruta está exenta de validación
     */
    protected function isExemptRoute(Request $request): bool
    {
        $currentPath = $request->path();
        
        foreach ($this->exemptRoutes as $pattern) {
            if (fnmatch($pattern, $currentPath)) {
                return true;
            }
        }
        
        return false;
    }

    /**
     * Detectar si un parámetro es sensible y no debería estar en la URL
     */
    protected function isSensitiveParameter(string $param): bool
    {
        $lowerParam = strtolower($param);

        // Verificar contra los patrones sensibles configurados
        foreach ($this->sensitivePatterns as $pattern) {
            if (str_contains($lowerParam, strtolower($pattern))) {
                return true;
            }
        }

        return false;
    }

    /**
     * Registrar intento de manipulación de parámetros
     */
    protected function logTamperingAttempt(Request $request, string $type, array $data): void
    {
        if (!config('security.logging.enabled', true)) {
            return;
        }

        $logData = [
            'type' => $type,
            'method' => $request->method(),
            'url' => $request->fullUrl(),
            'ip' => $request->ip(),
            'user_id' => $request->user() ? $request->user()->id : null,
            'user_agent' => $request->userAgent(),
            'data' => $data,
            'timestamp' => now()->toIso8601String()
        ];

        if (config('security.logging.channel')) {
            Log::channel(config('security.logging.channel'))->warning(
                config('security.logging.message_prefix', '🚨') . ' Intento de manipulación de parámetros detectado',
                $logData
            );
        } else {
            Log::warning(
                config('security.logging.message_prefix', '🚨') . ' Intento de manipulación de parámetros detectado',
                $logData
            );
        }

        // Incrementar contador de intentos (opcional: implementar rate limiting)
        $this->checkSecurityAlerts($request->ip());
    }

    /**
     * Verificar si se deben disparar alertas de seguridad
     */
    protected function checkSecurityAlerts(string $ip): void
    {
        if (!config('security.security_alerts.enabled', false)) {
            return;
        }

        $cacheKey = 'security_attempts_' . md5($ip);
        $attempts = Cache::get($cacheKey, 0) + 1;
        
        Cache::put($cacheKey, $attempts, now()->addMinutes(config('security.security_alerts.window_minutes', 60)));

        if ($attempts >= config('security.security_alerts.max_attempts', 5)) {
            Log::critical('🚨 ALERTA DE SEGURIDAD: Múltiples intentos de manipulación detectados', [
                'ip' => $ip,
                'attempts' => $attempts,
                'window' => config('security.security_alerts.window_minutes', 60) . ' minutos'
            ]);
        }
    }
}
