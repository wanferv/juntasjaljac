<?php

namespace App\Services\Validation\Providers;

use App\Models\Ciudadano;
use App\Services\Validation\Contracts\IdentityValidatorInterface;
use Illuminate\Support\Facades\Log;

/**
 * Proveedor Mock de RENEC para desarrollo y pruebas
 */
class RenecMockProvider implements IdentityValidatorInterface
{
    /**
     * Valida la identidad de un ciudadano (simulado)
     */
    public function validate(Ciudadano $ciudadano): array
    {
        Log::channel('validation')->info('RenecMockProvider: Validando ciudadano', [
            'id' => $ciudadano->id,
            'documento' => $ciudadano->numero_identificacion
        ]);

        // Simular tiempo de respuesta de API real
        usleep(500000); // 0.5 segundos

        // Simulación de validación exitosa
        $coincidencia = $this->calculateMockCoincidence($ciudadano);
        $discrepancias = $this->generateMockDiscrepancies($ciudadano, $coincidencia);

        return [
            'valido' => $coincidencia >= 80,
            'coincidencia' => $coincidencia,
            'datos_validador' => [
                'nombres' => strtoupper(trim($ciudadano->{'1er_nombre'} . ' ' . ($ciudadano->{'2do_nombre'} ?? ''))),
                'apellidos' => strtoupper(trim($ciudadano->{'1er_apellido'} . ' ' . ($ciudadano->{'2do_apellido'} ?? ''))),
                'fecha_nacimiento' => $ciudadano->fecha_nacimiento?->format('Y-m-d'),
                'sexo' => $ciudadano->genero_id == 1 ? 'M' : 'F',
                'estado_documento' => 'VIGENTE',
                'tipo_documento' => $this->getTipoDocumento($ciudadano->tipo_identificacion_id),
                'numero_documento' => $ciudadano->numero_identificacion,
                'lugar_nacimiento' => 'MEDELLÍN, ANTIOQUIA',
                'fecha_expedicion' => now()->subYears(5)->format('Y-m-d')
            ],
            'discrepancias' => $discrepancias,
            'mensaje' => $coincidencia >= 80 
                ? 'Validación exitosa con RENEC (Mock)'
                : 'Discrepancias encontradas en la validación (Mock)',
            'timestamp' => now()->toIso8601String(),
            'proveedor' => 'RENEC_MOCK'
        ];
    }

    /**
     * Calcula un porcentaje de coincidencia simulado
     */
    private function calculateMockCoincidence(Ciudadano $ciudadano): float
    {
        // Simular diferentes escenarios basados en el número de documento
        $lastDigit = (int) substr($ciudadano->numero_identificacion, -1);
        
        if ($lastDigit >= 8) {
            return 100.0; // Coincidencia perfecta
        } elseif ($lastDigit >= 5) {
            return 95.0; // Coincidencia alta
        } elseif ($lastDigit >= 3) {
            return 85.0; // Coincidencia aceptable
        } else {
            return 70.0; // Coincidencia baja con discrepancias
        }
    }

    /**
     * Genera discrepancias simuladas
     */
    private function generateMockDiscrepancies(Ciudadano $ciudadano, float $coincidencia): array
    {
        if ($coincidencia >= 95) {
            return [];
        }

        $discrepancias = [];

        if ($coincidencia < 85) {
            $discrepancias[] = [
                'campo' => 'segundo_nombre',
                'valor_sistema' => $ciudadano->{'2do_nombre'},
                'valor_renec' => null,
                'mensaje' => 'Segundo nombre no registrado en RENEC'
            ];
        }

        if ($coincidencia < 80) {
            $discrepancias[] = [
                'campo' => 'fecha_nacimiento',
                'valor_sistema' => $ciudadano->fecha_nacimiento?->format('Y-m-d'),
                'valor_renec' => $ciudadano->fecha_nacimiento?->addDays(1)->format('Y-m-d'),
                'mensaje' => 'Diferencia de 1 día en fecha de nacimiento'
            ];
        }

        return $discrepancias;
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
     * Verifica si el servicio está disponible (siempre true en mock)
     */
    public function isAvailable(): bool
    {
        return true;
    }

    /**
     * Obtiene el nombre del proveedor
     */
    public function getProviderName(): string
    {
        return 'RENEC Mock Provider';
    }
}
