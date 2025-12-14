<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\MiembroService;
use App\Models\Miembro;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MiembroController extends Controller
{
    protected $miembroService;

    public function __construct(MiembroService $miembroService)
    {
        $this->miembroService = $miembroService;
        // $this->middleware('auth:sanctum'); // Assuming auth is handled globally or here
    }

    public function index(Request $request)
    {
        $miembros = $this->miembroService->listar($request->all(), $request->get('per_page', 15));
        return response()->json([
            'success' => true,
            'data' => $miembros
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id_ciudadano' => 'required|exists:gup_ciudadanos,id',
            'id_junta' => 'required|exists:gj_ju_juntas,id',
            'id_tipo_miembro' => 'required|exists:gj_ju_tipos_miembro,id',
            'fecha_inscripcion' => 'nullable|date',
            'anexo_cedula' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'anexo_foto' => 'nullable|file|mimes:jpg,jpeg,png|max:2048',
            'id_estado' => 'nullable|exists:gj_ju_estados_miembro,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        try {
            $miembro = $this->miembroService->crear($request->all());
            return response()->json(['success' => true, 'data' => $miembro, 'message' => 'Miembro vinculado exitosamente'], 201);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error al vincular miembro: ' . $e->getMessage()], 500);
        }
    }

    public function show($id)
    {
        $miembro = Miembro::with(['ciudadano', 'junta', 'estado', 'tipoMiembro'])->find($id);
        if (!$miembro) {
            return response()->json(['success' => false, 'message' => 'Miembro no encontrado'], 404);
        }
        return response()->json(['success' => true, 'data' => $miembro]);
    }

    public function update(Request $request, $id)
    {
        $miembro = Miembro::find($id);
        if (!$miembro) {
            return response()->json(['success' => false, 'message' => 'Miembro no encontrado'], 404);
        }

        $validator = Validator::make($request->all(), [
            'id_tipo_miembro' => 'sometimes|exists:gj_ju_tipos_miembro,id',
            'fecha_inscripcion' => 'sometimes|date',
            'anexo_cedula' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'anexo_foto' => 'nullable|file|mimes:jpg,jpeg,png|max:2048',
            'id_estado' => 'sometimes|exists:gj_ju_estados_miembro,id',
            'id_estado_miembro' => 'sometimes|exists:gj_ju_estados_miembro,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()], 422);
        }

        try {
            $miembro = $this->miembroService->actualizar($miembro, $request->all());
            return response()->json(['success' => true, 'data' => $miembro, 'message' => 'Miembro actualizado exitosamente']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error al actualizar miembro: ' . $e->getMessage()], 500);
        }
    }

    public function destroy($id)
    {
        $miembro = Miembro::find($id);
        if (!$miembro) {
            return response()->json(['success' => false, 'message' => 'Miembro no encontrado'], 404);
        }

        try {
            $this->miembroService->eliminar($miembro);
            return response()->json(['success' => true, 'message' => 'Miembro eliminado exitosamente']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error al eliminar miembro: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Exportar miembros en diferentes formatos (Excel, CSV, PDF)
     */
    public function exportar(Request $request)
    {
        try {
            $formato = $request->input('formato', 'excel');
            $filtros = $request->only(['search', 'junta_id', 'estado_id']);
            $nombreArchivo = 'miembros_' . date('Y-m-d_His');
            
            // Limpiar buffer de salida para evitar corrupción de archivos
            if (ob_get_length()) ob_end_clean();
            
            // Registrar en auditoría
            \App\Models\AuditLog::create([
                'correlation_id' => (string) \Illuminate\Support\Str::uuid(),
                'channel' => 'api',
                'service' => 'Miembro',
                'operation' => 'export',
                'action' => 'export',
                'user_id' => optional($request->user())->id,
                'username' => optional($request->user())->name,
                'client_ip' => $request->ip(),
                'route' => $request->path(),
                'method' => $request->method(),
                'success' => true,
                'changes' => [
                    'formato' => $formato,
                    'filtros' => $filtros,
                    'total_registros' => \App\Models\Miembro::count()
                ],
            ]);
            
            switch ($formato) {
                case 'excel':
                    return \Maatwebsite\Excel\Facades\Excel::download(
                        new \App\Exports\MiembrosExport($filtros),
                        $nombreArchivo . '.xlsx'
                    );
                case 'csv':
                    return \Maatwebsite\Excel\Facades\Excel::download(
                        new \App\Exports\MiembrosExport($filtros),
                        $nombreArchivo . '.csv',
                        \Maatwebsite\Excel\Excel::CSV
                    );
                case 'pdf':
                    // Cargar miembros con relaciones para PDF
                    $query = \App\Models\Miembro::with(['ciudadano', 'junta', 'tipoMiembro', 'estado']);
                    
                    // Aplicar filtros en el mismo orden que el servicio
                    if (!empty($filtros['junta_id'])) {
                        $query->where('id_junta', $filtros['junta_id']);
                    }
                    
                    if (!empty($filtros['estado_id'])) {
                        $query->where('id_estado_miembro', $filtros['estado_id']);
                    }
                    
                    if (!empty($filtros['search'])) {
                        $search = $filtros['search'];
                        $query->where(function($q) use ($search) {
                            $q->whereHas('ciudadano', function($subQ) use ($search) {
                                $subQ->where('numero_identificacion', 'like', "%{$search}%")
                                     ->orWhere('1er_nombre', 'like', "%{$search}%")
                                     ->orWhere('2do_nombre', 'like', "%{$search}%")
                                     ->orWhere('1er_apellido', 'like', "%{$search}%")
                                     ->orWhere('2do_apellido', 'like', "%{$search}%");
                            })
                            ->orWhereHas('junta', function($subQ) use ($search) {
                                $subQ->where('name', 'like', "%{$search}%");
                            });
                        });
                    }
                    
                    $miembros = $query->orderBy('created_at', 'desc')->limit(1000)->get();
                    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('exports.miembros-pdf', compact('miembros'));
                    return $pdf->download($nombreArchivo . '.pdf');
                    
                default:
                    return response()->json([
                        'success' => false,
                        'message' => 'Formato no soportado. Use: excel, csv o pdf'
                    ], 400);
            }
        } catch (\Exception $e) {
            // Registrar error en auditoría
            \App\Models\AuditLog::create([
                'correlation_id' => (string) \Illuminate\Support\Str::uuid(),
                'channel' => 'api',
                'service' => 'Miembro',
                'operation' => 'export',
                'action' => 'export',
                'user_id' => optional($request->user())->id,
                'username' => optional($request->user())->name,
                'client_ip' => $request->ip(),
                'route' => $request->path(),
                'method' => $request->method(),
                'success' => false,
                'changes' => [
                    'error' => $e->getMessage(),
                    'formato' => $request->input('formato', 'excel')
                ],
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Error al exportar los datos',
                'error' => config('app.debug') ? $e->getMessage() : 'Ocurrió un error inesperado.'
            ], 500);
        }
    }
}
