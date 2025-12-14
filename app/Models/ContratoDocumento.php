<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContratoDocumento extends Model
{
    use HasFactory;

    protected $table = 'gj_doc_contratos';

    protected $fillable = [
        'name',
        'descripcion',
        'id_tipo_contrato',
        'condiciones',
        'acciones',
        'activo',
        'prioridad',
        'id_user_creador',
    ];

    protected $casts = [
        'condiciones' => 'array',
        'acciones' => 'array',
        'activo' => 'boolean',
        'prioridad' => 'integer',
    ];

    public function tipoContrato()
    {
        return $this->belongsTo(TipoContrato::class, 'id_tipo_contrato');
    }

    public function creador()
    {
        return $this->belongsTo(\App\Models\User::class, 'id_user_creador');
    }

    public function ejecuciones()
    {
        return $this->hasMany(ContratoEjecucion::class, 'id_contrato');
    }

    /**
     * Evalúa si se cumplen las condiciones del contrato
     */
    public function evaluarCondiciones($documento, $contexto = [])
    {
        $condiciones = $this->condiciones;
        $resultados = [];

        foreach ($condiciones as $condicion) {
            $resultado = $this->evaluarCondicionIndividual($condicion, $documento, $contexto);
            $resultados[$condicion['tipo']] = $resultado;
        }

        // Todas las condiciones deben cumplirse (operador AND)
        return !in_array(false, $resultados, true) ? $resultados : false;
    }

    /**
     * Evalúa una condición individual
     */
    private function evaluarCondicionIndividual($condicion, $documento, $contexto)
    {
        $tipo = $condicion['tipo'];
        
        switch ($tipo) {
            case 'min_firmas':
                $firmasRequeridas = $condicion['valor'];
                $firmasActuales = $documento->firmas()->count();
                return $firmasActuales >= $firmasRequeridas;

            case 'tipo_documento':
                $tiposPermitidos = $condicion['valor']; // Array de IDs
                return in_array($documento->id_tipo_documento, $tiposPermitidos);

            case 'junta_especifica':
                $juntasPermitidas = $condicion['valor']; // Array de IDs
                return in_array($documento->id_junta, $juntasPermitidas);

            case 'tamano_archivo':
                $maxSize = $condicion['valor']; // En KB
                $fileSize = \Storage::disk('public')->size($documento->anexo_documento) / 1024;
                return $fileSize <= $maxSize;

            case 'dias_desde_creacion':
                $diasRequeridos = $condicion['valor'];
                $diasTranscurridos = now()->diffInDays($documento->created_at);
                return $diasTranscurridos >= $diasRequeridos;

            case 'usuario_autorizado':
                $usuariosPermitidos = $condicion['valor']; // Array de IDs
                return in_array(\Auth::id(), $usuariosPermitidos);

            default:
                return false;
        }
    }

    /**
     * Ejecuta las acciones del contrato
     */
    public function ejecutarAcciones($documento, $condicionesEvaluadas)
    {
        $acciones = $this->acciones;
        $resultados = [];

        foreach ($acciones as $accion) {
            $resultado = $this->ejecutarAccionIndividual($accion, $documento);
            $resultados[] = [
                'accion' => $accion['tipo'],
                'resultado' => $resultado,
                'timestamp' => now()->toDateTimeString()
            ];
        }

        // Registrar en blockchain
        $this->registrarEjecucionEnBlockchain($documento, $condicionesEvaluadas, $resultados);

        return $resultados;
    }

    /**
     * Ejecuta una acción individual
     */
    private function ejecutarAccionIndividual($accion, $documento)
    {
        $tipo = $accion['tipo'];

        switch ($tipo) {
            case 'cambiar_estado':
                $nuevoEstado = $accion['valor'];
                $documento->update(['id_estado_documento' => $nuevoEstado]);
                return "Estado cambiado a: {$nuevoEstado}";

            case 'enviar_notificacion':
                $destinatarios = $accion['valor']['usuarios'];
                $mensaje = $accion['valor']['mensaje'];
                // Implementar notificación (Email, SMS, etc.)
                \Log::info("Notificación enviada a usuarios: " . implode(',', $destinatarios) . " - Mensaje: {$mensaje}");
                return "Notificación enviada a " . count($destinatarios) . " usuario(s)";

            case 'generar_reporte':
                // Generar PDF o reporte específico
                \Log::info("Reporte generado para documento ID: {$documento->id}");
                return "Reporte generado exitosamente";

            case 'marcar_vencido':
                $documento->update(['id_estado_documento' => 6]); // Estado: Vencido
                return "Documento marcado como vencido";

            case 'crear_tarea':
                $asignado = $accion['valor']['asignado'];
                $descripcion = $accion['valor']['descripcion'];
                \Log::info("Tarea creada para usuario {$asignado}: {$descripcion}");
                return "Tarea creada para usuario ID: {$asignado}";

            default:
                return "Acción no reconocida";
        }
    }

    /**
     * Registra la ejecución del contrato en blockchain
     */
    private function registrarEjecucionEnBlockchain($documento, $condicionesEvaluadas, $accionesEjecutadas)
    {
        $blockchainService = app(\App\Services\BlockchainService::class);
        
        $data = [
            'contrato_id' => $this->id,
            'documento_id' => $documento->id,
            'condiciones' => $condicionesEvaluadas,
            'acciones' => $accionesEjecutadas,
            'user_id' => \Auth::id() ?? $documento->id_user_registro,
            'action' => 'CONTRACT_EXECUTION'
        ];

        $blockchainService->createBlock($data);
    }
}
