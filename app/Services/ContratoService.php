<?php

namespace App\Services;

use App\Models\ContratoDocumento;
use App\Models\ContratoEjecucion;
use App\Models\Documento;
use Illuminate\Support\Facades\Log;

class ContratoService
{
    /**
     * Ejecuta todos los contratos activos que apliquen al documento
     */
    public function ejecutarContratosParaDocumento(Documento $documento, string $evento)
    {
        // Obtener contratos activos ordenados por prioridad
        $contratos = ContratoDocumento::where('activo', true)
            ->orderBy('prioridad', 'asc')
            ->get();

        $resultados = [];

        foreach ($contratos as $contrato) {
            try {
                $resultado = $this->ejecutarContrato($contrato, $documento, $evento);
                if ($resultado) {
                    $resultados[] = $resultado;
                }
            } catch (\Exception $e) {
                Log::error("Error ejecutando contrato {$contrato->id}: " . $e->getMessage());
                $resultados[] = [
                    'contrato_id' => $contrato->id,
                    'error' => $e->getMessage(),
                    'success' => false
                ];
            }
        }

        return $resultados;
    }

    /**
     * Ejecuta un contrato específico
     */
    public function ejecutarContrato(ContratoDocumento $contrato, Documento $documento, string $evento)
    {
        // Evaluar condiciones
        $condicionesEvaluadas = $contrato->evaluarCondiciones($documento, ['evento' => $evento]);

        // Registrar ejecución
        $ejecucion = ContratoEjecucion::create([
            'id_contrato' => $contrato->id,
            'id_documento' => $documento->id,
            'evento_disparador' => $evento,
            'condiciones_evaluadas' => $condicionesEvaluadas,
            'condiciones_cumplidas' => $condicionesEvaluadas !== false,
            'ejecutado_at' => now(),
        ]);

        // Si las condiciones se cumplen, ejecutar acciones
        if ($condicionesEvaluadas !== false) {
            $accionesEjecutadas = $contrato->ejecutarAcciones($documento, $condicionesEvaluadas);
            
            $ejecucion->update([
                'acciones_ejecutadas' => $accionesEjecutadas,
                'resultado' => 'Contrato ejecutado exitosamente'
            ]);

            Log::info("Contrato {$contrato->name} ejecutado para documento {$documento->id}");

            return [
                'contrato_id' => $contrato->id,
                'contrato_name' => $contrato->name,
                'success' => true,
                'acciones' => $accionesEjecutadas
            ];
        }

        Log::debug("Contrato {$contrato->name} evaluado pero condiciones no cumplidas para documento {$documento->id}");

        return null;
    }

    /**
     * Crea un nuevo contrato
     */
    public function crearContrato(array $data)
    {
        return ContratoDocumento::create($data);
    }

    /**
     * Obtiene todos los contratos con filtros
     */
    public function obtenerContratos($filters = [])
    {
        $query = ContratoDocumento::with(['tipoContrato', 'creador']);

        if (isset($filters['activo'])) {
            $query->where('activo', $filters['activo']);
        }

        if (isset($filters['tipo_contrato_id'])) {
            $query->where('id_tipo_contrato', $filters['tipo_contrato_id']);
        }

        return $query->orderBy('prioridad', 'asc')->get();
    }

    /**
     * Obtiene historial de ejecuciones de un documento
     */
    public function obtenerHistorialEjecuciones($documentoId)
    {
        return ContratoEjecucion::with(['contrato.tipoContrato'])
            ->where('id_documento', $documentoId)
            ->orderBy('ejecutado_at', 'desc')
            ->get();
    }

    /**
     * Desactiva un contrato
     */
    public function desactivarContrato($contratoId)
    {
        $contrato = ContratoDocumento::findOrFail($contratoId);
        $contrato->update(['activo' => false]);
        
        Log::info("Contrato {$contratoId} desactivado");
        
        return $contrato;
    }

    /**
     * Activa un contrato
     */
    public function activarContrato($contratoId)
    {
        $contrato = ContratoDocumento::findOrFail($contratoId);
        $contrato->update(['activo' => true]);
        
        Log::info("Contrato {$contratoId} activado");
        
        return $contrato;
    }
}
