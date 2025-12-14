<?php

namespace App\Http\Controllers;

use App\Services\HistorialApoyoService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Barryvdh\DomPDF\Facade\Pdf;

/**
 * Controlador para gestionar el historial de apoyos
 * Arquitectura SOA - Capa de presentación
 */
class HistorialApoyoController extends Controller
{
    protected $historialService;

    public function __construct(HistorialApoyoService $historialService)
    {
        $this->historialService = $historialService;
    }

    /**
     * Obtener historial de un ciudadano en formato JSON
     * 
     * @param int $ciudadanoId
     * @return JsonResponse
     */
    public function getHistorialCiudadano(int $ciudadanoId): JsonResponse
    {
        $resultado = $this->historialService->getHistorialCiudadano($ciudadanoId);
        
        return response()->json(
            $resultado,
            $resultado['success'] ? 200 : 400
        );
    }

    /**
     * Generar PDF del historial de un ciudadano
     * 
     * @param int $ciudadanoId
     * @return Response
     */
    public function getPdfHistorialCiudadano(int $ciudadanoId): Response
    {
        $resultado = $this->historialService->getHistorialCiudadano($ciudadanoId);

        if (!$resultado['success']) {
            abort(400, $resultado['message']);
        }

        $data = $resultado['data'];

        // Generar PDF usando la vista
        $pdf = Pdf::loadView('pdf.historial-apoyo-ciudadano', [
            'ciudadano' => $data['ciudadano'],
            'asignaciones' => $data['asignaciones'],
            'estadisticas' => $data['estadisticas'],
            'fecha_generacion' => now()->format('d/m/Y H:i:s')
        ]);

        // Configurar PDF
        $pdf->setPaper('letter', 'portrait');
        
        $nombreArchivo = 'historial_apoyos_' . 
                        $data['ciudadano']['identificacion'] . '_' . 
                        now()->format('YmdHis') . '.pdf';

        return $pdf->stream($nombreArchivo);
    }

    /**
     * Obtener historial de una comunidad en formato JSON
     * 
     * @param int $comunidadId
     * @return JsonResponse
     */
    public function getHistorialComunidad(int $comunidadId): JsonResponse
    {
        $resultado = $this->historialService->getHistorialComunidad($comunidadId);
        
        return response()->json(
            $resultado,
            $resultado['success'] ? 200 : 400
        );
    }

    /**
     * Generar PDF del historial de una comunidad
     * 
     * @param int $comunidadId
     * @return Response
     */
    public function getPdfHistorialComunidad(int $comunidadId): Response
    {
        $resultado = $this->historialService->getHistorialComunidad($comunidadId);

        if (!$resultado['success']) {
            abort(400, $resultado['message']);
        }

        $data = $resultado['data'];

        // Generar PDF usando la vista
        $pdf = Pdf::loadView('pdf.historial-apoyo-comunidad', [
            'comunidad' => $data['comunidad'],
            'asignaciones' => $data['asignaciones'],
            'estadisticas' => $data['estadisticas'],
            'fecha_generacion' => now()->format('d/m/Y H:i:s')
        ]);

        // Configurar PDF
        $pdf->setPaper('letter', 'portrait');
        
        $nombreArchivo = 'historial_apoyos_comunidad_' . 
                        $data['comunidad']['id'] . '_' . 
                        now()->format('YmdHis') . '.pdf';

        return $pdf->stream($nombreArchivo);
    }
}
