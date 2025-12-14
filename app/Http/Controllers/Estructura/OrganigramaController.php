<?php

namespace App\Http\Controllers\Estructura;

use App\Http\Controllers\Controller;
use App\Models\Junta;
use App\Models\Periodo;
use App\Services\OrganizacionService;
use Illuminate\Http\Request;

class OrganigramaController extends Controller
{
    protected $organizacionService;

    public function __construct(OrganizacionService $organizacionService)
    {
        $this->organizacionService = $organizacionService;
    }

    /**
     * Vista principal del organigrama
     */
    public function index(Request $request)
    {
        $juntas = Junta::orderBy('name')->get();
        $periodos = Periodo::orderBy('fecha_inicio', 'desc')->get();
        
        $idJunta = $request->get('id_junta');
        $idPeriodo = $request->get('id_periodo');
        
        $data = null;
        if ($idJunta) {
            $data = $this->organizacionService->obtenerOrganigrama($idJunta, $idPeriodo);
        }
        
        return view('estructura.organigrama.index', compact('juntas', 'periodos', 'data'));
    }
    
    /**
     * Obtener organigrama vía AJAX
     */
    public function obtener(Request $request)
    {
        $idJunta = $request->get('id_junta');
        $idPeriodo = $request->get('id_periodo');
        
        if (!$idJunta) {
            return response()->json(['error' => 'ID de junta requerido'], 400);
        }
        
        $data = $this->organizacionService->obtenerOrganigrama($idJunta, $idPeriodo);
        
        return response()->json($data);
    }
    
    /**
     * Vista pública del organigrama de una junta
     */
    public function publico($idJunta)
    {
        $junta = Junta::findOrFail($idJunta);
        $periodo = Periodo::activo()->first();
        
        if (!$periodo) {
            $periodo = Periodo::orderBy('fecha_inicio', 'desc')->first();
        }
        
        $organigrama = $this->organizacionService->obtenerOrganigrama($idJunta, $periodo ? $periodo->id : null);
        
        return view('estructura.organigrama.publico', compact('junta', 'periodo', 'organigrama'));
    }
}
