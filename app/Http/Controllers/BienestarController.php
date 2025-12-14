<?php

namespace App\Http\Controllers;


use App\Services\BienestarService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BienestarController extends Controller
{
    protected $bienestarService;

    public function __construct(BienestarService $bienestarService)
    {
        $this->bienestarService = $bienestarService;
    }

    /**
     * Vista principal del módulo
     */
    public function index()
    {
        $activeJuntaName = session('active_junta_name', 'Ninguna Seleccionada');
        $activeJuntaId = session('active_junta_id');
        $user = Auth::user();
        $canViewAll = $user && $user->can('viewall');

        return view('bienestar.index', compact('activeJuntaName', 'activeJuntaId', 'canViewAll'));
    }

    /**
     * Exportar a CSV
     */
    public function exportarCsv(Request $request)
    {
        $fileName = 'indicadores_bienestar.csv';
        $filtros = $request->only(['busqueda']);
        
        // Obtener todos los registros (sin paginación para exportar)
        // Nota: En producción usar cursor() para grandes volúmenes
        $registros = $this->bienestarService->listarIndicadores($filtros, 10000); 

        $headers = array(
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        );

        $columns = array('ID', 'Nombre', 'Apellido', 'Identificación', 'Puntaje Privación', 'Nivel Riesgo');

        $callback = function() use($registros, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($registros as $row) {
                $riesgo = $this->bienestarService->calcularNivelRiesgo($row->indicador_privacion);
                
                fputcsv($file, array(
                    $row->id,
                    $row['1er_nombre'],
                    $row['1er_apellido'],
                    $row->numero_identificacion,
                    $row->indicador_privacion,
                    $riesgo['label']
                ));
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
