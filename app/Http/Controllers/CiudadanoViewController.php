<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Auth;

class CiudadanoViewController extends Controller
{
    use AuthorizesRequests;

    /**
     * Mostrar la vista principal de gestión de ciudadanos
     *
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        // Verificar permisos
        $this->authorize('ciudadanos_view');

        // Datos adicionales que podrían ser útiles en la vista
        $data = [
            'title' => 'Gestión de Ciudadanos',
            'breadcrumbs' => [
                ['label' => 'Grupos Poblacionales', 'url' => '#'],
                ['label' => 'Ciudadanos', 'url' => route('ciudadanos.index')]
            ],
            'permissions' => [
                'create' => Auth::user()->can('ciudadanos_create'),
                'update' => Auth::user()->can('ciudadanos_update'),
                'delete' => Auth::user()->can('ciudadanos_delete'),
                'view' => Auth::user()->can('ciudadanos_view')
            ],
            // URLs de la API para que la vista las use
            'api_urls' => [
                'index' => url('api/v1/ciudadanos'),
                'store' => url('api/v1/ciudadanos'),
                'show' => url('api/v1/ciudadanos'),
                'update' => url('api/v1/ciudadanos'),
                'delete' => url('api/v1/ciudadanos'),
                'search' => url('api/v1/ciudadanos/search/identificacion')
            ]
        ];

        return view('ciudadanos.index', $data);
    }
}