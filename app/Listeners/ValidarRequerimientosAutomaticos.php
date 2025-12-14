<?php

namespace App\Listeners;

use App\Events\PostulacionCreated;
use App\Services\ElegibilidadService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class ValidarRequerimientosAutomaticos implements ShouldQueue
{
    use InteractsWithQueue;

    protected $elegibilidadService;

    public function __construct(ElegibilidadService $elegibilidadService)
    {
        $this->elegibilidadService = $elegibilidadService;
    }

    /**
     * Maneja el evento de creación de postulación
     */
    public function handle(PostulacionCreated $event): void
    {
        try {
            $postulacion = $event->postulacion;
            
            Log::info('Iniciando validación automática de requerimientos', [
                'postulacion_id' => $postulacion->id,
                'ciudadano_id' => $postulacion->id_ciudadano,
                'oferta_id' => $postulacion->id_oferta
            ]);

            $resultado = $this->elegibilidadService->validarRequerimientosAutomaticos($postulacion->id);

            if ($resultado['success']) {
                Log::info('Validación automática completada', [
                    'postulacion_id' => $postulacion->id,
                    'aprobados' => $resultado['estadisticas']['aprobados'],
                    'rechazados' => $resultado['estadisticas']['rechazados'],
                    'pendientes' => $resultado['estadisticas']['pendientes']
                ]);
            } else {
                Log::error('Error en validación automática', [
                    'postulacion_id' => $postulacion->id,
                    'error' => $resultado['message'] ?? 'Error desconocido'
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Excepción en listener de validación automática', [
                'postulacion_id' => $event->postulacion->id ?? null,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            // Re-lanzar excepción para reintentar el job
            throw $e;
        }
    }

    /**
     * Maneja el fallo del job
     */
    public function failed(PostulacionCreated $event, \Throwable $exception): void
    {
        Log::critical('Falló validación automática después de reintentos', [
            'postulacion_id' => $event->postulacion->id ?? null,
            'error' => $exception->getMessage()
        ]);
    }
}
