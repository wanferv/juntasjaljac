<?php

namespace App\Listeners;

use App\Events\DocumentoActualizado;
use App\Services\ContratoService;
use Illuminate\Support\Facades\Log;

class EjecutarContratosDocumentoActualizado
{
    protected $contratoService;

    public function __construct(ContratoService $contratoService)
    {
        $this->contratoService = $contratoService;
    }

    public function handle(DocumentoActualizado $event)
    {
        Log::info("Ejecutando contratos para documento actualizado: {$event->documento->id}");
        
        try {
            $resultados = $this->contratoService->ejecutarContratosParaDocumento(
                $event->documento,
                'updated'
            );

            if (!empty($resultados)) {
                Log::info("Contratos ejecutados exitosamente", ['resultados' => $resultados]);
            }
        } catch (\Exception $e) {
            Log::error("Error ejecutando contratos en documento actualizado: " . $e->getMessage());
        }
    }
}
