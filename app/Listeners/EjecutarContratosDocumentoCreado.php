<?php

namespace App\Listeners;

use App\Events\DocumentoCreado;
use App\Services\ContratoService;
use Illuminate\Support\Facades\Log;

class EjecutarContratosDocumentoCreado
{
    protected $contratoService;

    public function __construct(ContratoService $contratoService)
    {
        $this->contratoService = $contratoService;
    }

    public function handle(DocumentoCreado $event)
    {
        Log::info("Ejecutando contratos para documento creado: {$event->documento->id}");
        
        try {
            $resultados = $this->contratoService->ejecutarContratosParaDocumento(
                $event->documento,
                'created'
            );

            if (!empty($resultados)) {
                Log::info("Contratos ejecutados exitosamente", ['resultados' => $resultados]);
            }
        } catch (\Exception $e) {
            Log::error("Error ejecutando contratos en documento creado: " . $e->getMessage());
        }
    }
}
