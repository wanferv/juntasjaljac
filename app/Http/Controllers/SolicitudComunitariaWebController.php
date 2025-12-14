<?php

namespace App\Http\Controllers;

use App\Services\SolicitudComunitariaService;
use Illuminate\Http\Request;

class SolicitudComunitariaWebController extends Controller
{
    protected $solicitudService;

    public function __construct(SolicitudComunitariaService $solicitudService)
    {
        $this->solicitudService = $solicitudService;
    }

    /**
     * Mostrar vista principal de solicitudes
     */
    public function index()
    {
        return view('solicitudes.index');
    }

    /**
     * Mostrar formulario de creación
     */
    public function create()
    {
        return view('solicitudes.create');
    }

    /**
     * Mostrar detalle de una solicitud
     */
    public function show($id)
    {
        return view('solicitudes.show', compact('id'));
    }
}
