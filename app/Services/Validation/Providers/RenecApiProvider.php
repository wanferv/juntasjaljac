<?php

namespace App\Services\Validation\Providers;

use App\Models\Ciudadano;
use App\Services\Validation\Contracts\IdentityValidatorInterface;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Proveedor real de RENEC para producción
 */
class RenecApiProvider implements IdentityValidatorInterface
{
    protected string $apiUrl;
    protected string $apiKey;
    protected int $timeout;

    public function __construct()
    {
        $this->apiUrl = config('services.renec.api_url');
        $this->apiKey = config('services.renec.api_key');
        $this->timeout = config('services.renec.timeout', 30);
    }

    /**
     * Valida la identidad de un ciudadano contra la API real de RENEC
     */
    public function validate(Ciudadano $ciudadano): array
    {
        Log::channel('validation')->info('RenecApiProvider: Validando ciudadano', [
            'id' => $ciudadano->id,
            'documento' => $ciudadano->numero_identificacion
        ]);

        try {
            $response = Http::timeout($this->timeout)
                ->withHeaders([
                    'Authorization' => 'Bearer ' . $this->apiKey,
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json'
                ])
                ->post($this->apiUrl . '/validar-identidad', [
                    'tipo_documento' => $this->getTipoDocumento($ciudadano->tipo_identificacion_id),
                    'numero_documento' => $ciudadano->numero_identificacion,
                    'primer_nombre' => strtoupper($ciudadano->{'1er_nombre'}),
                    'segundo_nombre' => strtoupper($ciudadano->{'2do_nombre'} ?? ''),
                    'primer_apellido' => strtoupper($ciudadano->{'1er_apellido'}),
                    'segundo_apellido' => strtoupper($ciudadano->{'2do_apellido'} ?? ''),
                    'fecha_nacimiento' => $ciudadano->fecha_nacimiento?->format('Y-m-d'),
                    'validar_campos' => ['nombres', 'apellidos', 'fecha_nacimiento', 'estado_documento']
                ]);

            if ($response->successful()) {
                $data = $response->json();
                return $this->processApiResponse($data);
            }

            // Error en la respuesta de la API
            Log::channel('validation')->error('Error en respuesta RENEC', [
                'status' => $response->status(),
                'body' => $response->body()
            ]);

            return $this->errorResponse('Error en la comunicación con RENEC: ' . $response->status());

        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            Log::channel('validation')->error('Error de conexión con RENEC', [
                'error' => $e->getMessage()
            ]);

            return $this->errorResponse('No se pudo conectar con el servicio RENEC');

        } catch (\Exception $e) {
            Log::channel('validation')->error('Error inesperado en validación RENEC', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return $this->errorResponse('Error inesperado: ' . $e->getMessage());
        }
    }

    /**
     * Procesa la respuesta de la API de RENEC
     */
    private function processApiResponse(array $data): array
    {
        return [
            'valido' => $data['valido'] ?? false,
            'coincidencia' => $data['coincidencia'] ?? 0,
            'datos_validador' => $data['datos_renec'] ?? [],
            'discrepancias' => $data['discrepancias'] ?? [],
            'mensaje' => $data['mensaje'] ?? 'Respuesta recibida de RENEC',
            'timestamp' => now()->toIso8601String(),
            'proveedor' => 'RENEC_API'
        ];
    }

    /**
     * Genera respuesta de error
     */
    private function errorResponse(string $mensaje): array
    {
        return [
            'valido' => false,
            'coincidencia' => 0,
            'datos_validador' => [],
            'discrepancias' => [],
            'mensaje' => $mensaje,
            'timestamp' => now()->toIso8601String(),
            'proveedor' => 'RENEC_API',
            'error' => true
        ];
    }

    /**
     * Obtiene el tipo de documento
     */
    private function getTipoDocumento(int $tipoId): string
    {
        $tipos = [
            1 => 'CC',
            2 => 'TI',
            3 => 'CE',
            4 => 'PA',
            5 => 'RC'
        ];

        return $tipos[$tipoId] ?? 'CC';
    }

    /**
     * Verifica si el servicio está disponible
     */
    public function isAvailable(): bool
    {
        try {
            $response = Http::timeout(5)
                ->withHeaders(['Authorization' => 'Bearer ' . $this->apiKey])
                ->get($this->apiUrl . '/health');

            return $response->successful();
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Obtiene el nombre del proveedor
     */
    public function getProviderName(): string
    {
        return 'RENEC API Provider';
    }
}
