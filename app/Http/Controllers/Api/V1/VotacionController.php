<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Services\VotacionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class VotacionController extends Controller
{
    protected $votacionService;

    public function __construct(VotacionService $votacionService)
    {
        $this->votacionService = $votacionService;
    }

    public function index(Request $request)
    {
        $filters = $request->only(['junta_id', 'search', 'estado']);
        $votaciones = $this->votacionService->getAllVotaciones($filters);
        return response()->json(['success' => true, 'data' => $votaciones]);
    }

    public function store(Request $request)
    {
        if (!$request->user()->can('votaciones.crear')) {
            return response()->json(['success' => false, 'message' => 'No tiene permisos'], 403);
        }

        $validator = Validator::make($request->all(), [
            'titulo' => 'required|string|max:191',
            'tipo' => 'required|in:publica,privada',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after:fecha_inicio',
            'opciones' => 'required|array|min:2',
            'opciones.*.nombre' => 'required|string',
            'opciones.*.imagen' => 'nullable|image|max:2048', // Validate image
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        $data = $request->all();

        // Handle image uploads
        if ($request->has('opciones')) {
            foreach ($request->opciones as $key => $opcion) {
                if (isset($opcion['imagen']) && $opcion['imagen'] instanceof \Illuminate\Http\UploadedFile) {
                    $path = $opcion['imagen']->store('votaciones/opciones', 'public');
                    $data['opciones'][$key]['imagen'] = $path;
                }
            }
        }

        $votacion = $this->votacionService->createVotacion($data);
        return response()->json(['success' => true, 'data' => $votacion], 201);
    }

    public function show($id)
    {
        $votacion = $this->votacionService->getVotacion($id);
        return response()->json(['success' => true, 'data' => $votacion]);
    }

    public function votar(Request $request, $id)
    {
        // Permission check? Or public access?
        // If public, we might rely on token.
        
        $validator = Validator::make($request->all(), [
            'opcion_id' => 'required|exists:gup_vot_opciones,id',
            'token' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        try {
            $hash = $this->votacionService->votar($id, $request->opcion_id, $request->token);
            return response()->json(['success' => true, 'message' => 'Voto registrado correctamente', 'hash' => $hash]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 400);
        }
    }

    public function resultados($id)
    {
        // Check permissions if private
        $resultados = $this->votacionService->getResultados($id);
        return response()->json(['success' => true, 'data' => $resultados]);
    }

    public function update(Request $request, $id)
    {
        if (!$request->user()->can('votaciones.editar')) {
            return response()->json(['success' => false, 'message' => 'No tiene permisos'], 403);
        }

        try {
            $votacion = $this->votacionService->getVotacion($id);
            
            // Verificar que no tenga votos registrados
            if ($votacion->votos_count > 0) {
                return response()->json([
                    'success' => false, 
                    'message' => 'No se puede editar una votación que ya tiene votos registrados'
                ], 400);
            }

            $validator = Validator::make($request->all(), [
                'titulo' => 'required|string|max:191',
                'tipo' => 'required|in:publica,privada',
                'fecha_inicio' => 'required|date',
                'fecha_fin' => 'required|date|after:fecha_inicio',
                'descripcion' => 'nullable|string',
                'id_junta' => 'nullable|exists:gj_ju_juntas,id',
            ]);

            if ($validator->fails()) {
                return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
            }

            $votacion = $this->votacionService->updateVotacion($id, $request->all());
            return response()->json(['success' => true, 'data' => $votacion, 'message' => 'Votación actualizada']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function cambiarEstado(Request $request, $id)
    {
        if (!$request->user()->can('votaciones.editar')) {
            return response()->json(['success' => false, 'message' => 'No tiene permisos'], 403);
        }

        $validator = Validator::make($request->all(), [
            'estado' => 'required|in:borrador,activa,finalizada',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        try {
            $votacion = $this->votacionService->updateVotacion($id, ['estado' => $request->estado]);
            return response()->json(['success' => true, 'data' => $votacion, 'message' => 'Estado actualizado correctamente']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function generarBoletin(Request $request, $id)
    {
        if (!$request->user()->can('votaciones.ver_resultados')) {
            return response()->json(['success' => false, 'message' => 'No tiene permisos'], 403);
        }

        try {
            $data = $this->votacionService->generarBoletin($id);
            
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('votaciones.pdf.boletin', $data);
            
            return $pdf->download('boletin_parcial_' . $id . '_' . now()->format('YmdHis') . '.pdf');
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function destroy(Request $request, $id)
    {
        if (!$request->user()->can('votaciones.eliminar')) {
            return response()->json(['success' => false, 'message' => 'No tiene permisos'], 403);
        }

        try {
            $votacion = $this->votacionService->getVotacion($id);
            
            // Verificar que no tenga votos registrados
            if ($votacion->votos_count > 0) {
                return response()->json([
                    'success' => false, 
                    'message' => 'No se puede eliminar una votación que ya tiene votos registrados. Los votos están protegidos por Blockchain.'
                ], 400);
            }

            $this->votacionService->deleteVotacion($id);
            return response()->json(['success' => true, 'message' => 'Votación eliminada correctamente']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function publicBoletines($id)
    {
        try {
            $boletines = $this->votacionService->getBoletines($id);
            return response()->json(['success' => true, 'data' => $boletines]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function publicActiveVotaciones()
    {
        try {
            $votaciones = $this->votacionService->getActiveVotacionesWithResults();
            return response()->json(['success' => true, 'data' => $votaciones]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}
