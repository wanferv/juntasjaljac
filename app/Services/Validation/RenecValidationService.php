<?php

namespace App\Services\Validation;

use App\Models\Ciudadano;
use App\Services\Validation\Contracts\IdentityValidatorInterface;
use App\Services\Validation\Providers\RenecMockProvider;
use App\Services\Validation\Providers\RenecApiProvider;
use Illuminate\Support\Facades\Log;

/**
 * Servicio principal de validación RENEC
 * Gestiona la validación de identidad de ciudadanos contra RENEC
 */
class RenecValidationService
{
    protected IdentityValidatorInterface $provider;

    public function __construct()
    {
        // Seleccionar proveedor según configuración
        $mode = config('services.renec.mode', 'mock');
        
        $this->provider = $mode === 'production' 
            ? new RenecApiProvider()
            : new RenecMockProvider();

        Log::channel('validation')->info('RenecValidationService inicializado', [
            'mode' => $mode,
            'provider' => $this->provider->getProviderName()
        ]);
    }

    /**
     * Valida la identidad de un ciudadano
     *
     * @param Ciudadano $ciudadano
     * @param bool $guardarResultado Si debe guardar el resultado en la BD
     * @return array
     */
    public function validateCiudadano(Ciudadano $ciudadano, bool $guardarResultado = true): array
    {
        Log::channel('validation')->info('Iniciando validación de ciudadano', [
            'ciudadano_id' => $ciudadano->id,
            'documento' => $ciudadano->numero_identificacion
        ]);

        // Verificar si el servicio está disponible
        if (!$this->provider->isAvailable()) {
            Log::channel('validation')->warning('Servicio RENEC no disponible');
            
            return [
                'success' => false,
                'message' => 'El servicio de validación RENEC no está disponible en este momento',
                'data' => null
            ];
        }

        try {
            // Ejecutar validación
            $resultado = $this->provider->validate($ciudadano);

            // Guardar resultado en BD si se solicita
            if ($guardarResultado) {
                $this->saveValidationResult($ciudadano, $resultado);
            }

            Log::channel('validation')->info('Validación completada', [
                'ciudadano_id' => $ciudadano->id,
                'valido' => $resultado['valido'],
                'coincidencia' => $resultado['coincidencia']
            ]);

            return [
                'success' => true,
                'message' => 'Validación completada exitosamente',
                'data' => $resultado
            ];

        } catch (\Exception $e) {
            Log::channel('validation')->error('Error en validación', [
                'ciudadano_id' => $ciudadano->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return [
                'success' => false,
                'message' => 'Error al validar ciudadano: ' . $e->getMessage(),
                'data' => null
            ];
        }
    }

    /**
     * Valida múltiples ciudadanos en lote
     *
     * @param array $ciudadanoIds
     * @return array
     */
    public function validateBatch(array $ciudadanoIds): array
    {
        Log::channel('validation')->info('Iniciando validación en lote', [
            'cantidad' => count($ciudadanoIds)
        ]);

        $resultados = [];
        $exitosos = 0;
        $fallidos = 0;

        foreach ($ciudadanoIds as $id) {
            $ciudadano = Ciudadano::find($id);
            
            if (!$ciudadano) {
                $resultados[] = [
                    'ciudadano_id' => $id,
                    'success' => false,
                    'message' => 'Ciudadano no encontrado'
                ];
                $fallidos++;
                continue;
            }

            $resultado = $this->validateCiudadano($ciudadano);
            $resultados[] = array_merge(['ciudadano_id' => $id], $resultado);

            if ($resultado['success']) {
                $exitosos++;
            } else {
                $fallidos++;
            }
        }

        return [
            'total' => count($ciudadanoIds),
            'exitosos' => $exitosos,
            'fallidos' => $fallidos,
            'resultados' => $resultados
        ];
    }

    /**
     * Guarda el resultado de la validación en la base de datos
     *
     * @param Ciudadano $ciudadano
     * @param array $resultado
     * @return void
     */
    protected function saveValidationResult(Ciudadano $ciudadano, array $resultado): void
    {
        $estado = 'error';
        
        if (isset($resultado['error']) && $resultado['error']) {
            $estado = 'error';
        } elseif ($resultado['valido']) {
            $estado = 'validado';
        } else {
            $estado = 'rechazado';
        }

        $ciudadano->update([
            'validacion_renec_estado' => $estado,
            'validacion_renec_fecha' => now(),
            'validacion_renec_respuesta' => $resultado,
            'validacion_renec_intentos' => $ciudadano->validacion_renec_intentos + 1,
            'validacion_renec_coincidencia' => $resultado['coincidencia'] ?? null,
            'validacion_renec_discrepancias' => $resultado['discrepancias'] ?? null
        ]);

        Log::channel('validation')->info('Resultado de validación guardado', [
            'ciudadano_id' => $ciudadano->id,
            'estado' => $estado,
            'intentos' => $ciudadano->validacion_renec_intentos
        ]);
    }

    /**
     * Obtiene el estado de validación de un ciudadano
     *
     * @param Ciudadano $ciudadano
     * @return array
     */
    public function getValidationStatus(Ciudadano $ciudadano): array
    {
        return [
            'estado' => $ciudadano->validacion_renec_estado,
            'fecha' => $ciudadano->validacion_renec_fecha,
            'coincidencia' => $ciudadano->validacion_renec_coincidencia,
            'intentos' => $ciudadano->validacion_renec_intentos,
            'discrepancias' => $ciudadano->validacion_renec_discrepancias,
            'ultima_respuesta' => $ciudadano->validacion_renec_respuesta
        ];
    }

    /**
     * Obtiene el proveedor actual
     *
     * @return IdentityValidatorInterface
     */
    public function getProvider(): IdentityValidatorInterface
    {
        return $this->provider;
    }
}
