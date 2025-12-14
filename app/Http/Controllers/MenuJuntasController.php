<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\MenuJuntasService;

class MenuJuntasController extends Controller
{
    protected $menuService;

    public function __construct(MenuJuntasService $menuService)
    {
        $this->menuService = $menuService;
    }

    public function index()
    {
        $options = $this->menuService->getMenuOptions();
        return view('juntas.menu_balloons', compact('options'));
    }

    public function getJuntas(Request $request, $tipoId)
    {
        $juntas = $this->menuService->getJuntasForType($tipoId);
        return response()->json([
            'success' => true,
            'data' => $juntas
        ]);
    }

    public function selectJunta(Request $request, $id)
    {
        $junta = \App\Models\Junta::find($id);
        
        if (!$junta) {
            return response()->json(['success' => false, 'message' => 'Junta no encontrada'], 404);
        }

        // Aquí se podría agregar validación de permisos si es necesario

        session(['active_junta_id' => $id]);
        session(['active_junta_name' => $junta->name]);

        return response()->json([
            'success' => true,
            'message' => 'Junta seleccionada correctamente',
            'redirect' => route('dashboard') // O la ruta que prefieras
        ]);
    }
}
