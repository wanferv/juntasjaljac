<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\DatosCiudadanoService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class DatosCiudadanoController extends Controller
{
    protected $datosCiudadanoService;

    public function __construct(DatosCiudadanoService $datosCiudadanoService)
    {
        $this->datosCiudadanoService = $datosCiudadanoService;
    }

    /**
     * Obtener catálogos para formularios
     */
    public function catalogos()
    {
        try {
            $catalogos = $this->datosCiudadanoService->getCatalogos();
            
            return response()->json([
                'success' => true,
                'data' => $catalogos
            ]);
        } catch (\Exception $e) {
            Log::error('Error al obtener catálogos: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al cargar catálogos'
            ], 500);
        }
    }

    /**
     * Obtener opciones de un tipo de dato específico
     */
    public function opciones($idTipoDato)
    {
        try {
            $opciones = $this->datosCiudadanoService->getOpcionesPorTipo($idTipoDato);
            
            return response()->json([
                'success' => true,
                'data' => $opciones
            ]);
        } catch (\Exception $e) {
            Log::error('Error al obtener opciones: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al cargar opciones'
            ], 500);
        }
    }

    /**
     * Obtener tipos de datos filtrados por categoría
     */
    public function tiposPorCategoria($idCategoria)
    {
        try {
            $tipos = $this->datosCiudadanoService->getTiposPorCategoria($idCategoria);
            
            return response()->json([
                'success' => true,
                'data' => $tipos
            ]);
        } catch (\Exception $e) {
            Log::error('Error al obtener tipos por categoría: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al cargar tipos de datos'
            ], 500);
        }
    }

    /**
     * Listar todos los datos de un ciudadano
     */
    public function index($idCiudadano)
    {
        try {
            $datos = $this->datosCiudadanoService->getDatosCiudadano($idCiudadano);
            
            return response()->json([
                'success' => true,
                'data' => $datos,
                'tiene_datos' => $datos->count() > 0
            ]);
        } catch (\Exception $e) {
            Log::error('Error al listar datos ciudadano: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al cargar datos del ciudadano'
            ], 500);
        }
    }

    /**
     * Verificar si un ciudadano tiene datos
     */
    public function verificar($idCiudadano)
    {
        try {
            $tieneDatos = $this->datosCiudadanoService->tieneDatos($idCiudadano);
            
            return response()->json([
                'success' => true,
                'tiene_datos' => $tieneDatos
            ]);
        } catch (\Exception $e) {
            Log::error('Error al verificar datos: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al verificar datos'
            ], 500);
        }
    }

    /**
     * Crear un nuevo dato de ciudadano
     */
    public function store(Request $request)
    {
        try {
            $resultado = $this->datosCiudadanoService->crearDato($request->all());
            
            if ($resultado['success']) {
                return response()->json($resultado, 201);
            }
            
            return response()->json($resultado, 422);
        } catch (\Exception $e) {
            Log::error('Error al crear dato ciudadano: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al crear dato'
            ], 500);
        }
    }

    /**
     * Actualizar un dato existente
     */
    public function update(Request $request, $id)
    {
        try {
            $resultado = $this->datosCiudadanoService->actualizarDato($id, $request->all());
            
            if ($resultado['success']) {
                return response()->json($resultado);
            }
            
            return response()->json($resultado, 422);
        } catch (\Exception $e) {
            Log::error('Error al actualizar dato ciudadano: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar dato'
            ], 500);
        }
    }

    /**
     * Eliminar un dato
     */
    public function destroy($id)
    {
        try {
            $resultado = $this->datosCiudadanoService->eliminarDato($id);
            
            if ($resultado['success']) {
                return response()->json($resultado);
            }
            
            return response()->json($resultado, 404);
        } catch (\Exception $e) {
            Log::error('Error al eliminar dato ciudadano: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar dato'
            ], 500);
        }
    }

    /**
     * Registrar datos masivos para un ciudadano
     */
    public function storeMasivo(Request $request)
    {
        try {
            $request->validate([
                'id_ciudadano' => 'required|exists:gup_ciudadanos,id',
                'datos' => 'required|array',
                'datos.*.id_categoria_dato' => 'required|exists:gup_dt_categorias_datos_ciudadanos,id',
                'datos.*.id_tipo_dato' => 'required|exists:gup_dt_tipos_datos_ciudadanos,id',
                'id_origen_dato' => 'sometimes|exists:gup_dt_origenes_datos_ciudadanos,id'
            ]);

            $resultado = $this->datosCiudadanoService->registrarDatosMasivos(
                $request->id_ciudadano,
                $request->datos,
                $request->id_origen_dato ?? 1
            );
            
            if ($resultado['success']) {
                return response()->json($resultado, 201);
            }
            
            return response()->json($resultado, 422);
        } catch (\Exception $e) {
            Log::error('Error al registrar datos masivos: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al registrar datos masivos'
            ], 500);
        }
    }
}
