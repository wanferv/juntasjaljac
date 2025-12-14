<?php

namespace App\Http\Controllers\Estructura;

use App\Http\Controllers\Controller;
use App\Models\Dignatario;
use App\Models\Cargo;
use App\Models\Periodo;
use App\Models\Junta;
use App\Models\Ciudadano;
use App\Models\Comision;
use App\Models\AuditLog;
use App\Exports\DignatariosExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Services\OrganizacionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class DignatarioController extends Controller
{
    protected $organizacionService;

    public function __construct(OrganizacionService $organizacionService)
    {
        $this->organizacionService = $organizacionService;
        $this->middleware('auth');
    }

    /**
     * Listado de dignatarios
     */
    public function index(Request $request)
    {
        // Obtener junta activa de la sesión
        $activeJuntaId = session('active_junta_id');
        
        $periodos = Periodo::orderBy('fecha_inicio', 'desc')->get();
        
        return view('estructura.dignatarios.index', compact('periodos'));
    }

    /**
     * Formulario de creación
     */
    public function create()
    {
        $juntas = Junta::orderBy('name')->get();
        $cargos = Cargo::activos()->ordenadoPorJerarquia()->get();
        $periodos = Periodo::orderBy('fecha_inicio', 'desc')->get();
        $comisiones = Comision::activas()->get();
        
        return view('estructura.dignatarios.create', compact('juntas', 'cargos', 'periodos', 'comisiones'));
    }

    /**
     * Guardar nuevo dignatario
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id_junta' => 'required|exists:gj_ju_juntas,id',
            'id_ciudadano' => 'required|exists:gup_ciudadanos,id',
            'id_cargo' => 'required|exists:gup_cargos,id',
            'id_periodo' => 'required|exists:gup_periodos,id',
            'id_comision' => 'nullable|exists:gup_comisiones,id',
            'fecha_posesion' => 'required|date',
            'documento_nombramiento' => 'nullable|file|mimes:pdf|max:5120',
            'observaciones' => 'nullable|string|max:1000'
        ]);
        
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }
        
        try {
            $data = $request->except(['_token']);
            $data['created_by'] = Auth::id();
            $data['estado'] = 'activo';
            
            $result = $this->organizacionService->registrarDignatario($data);
            
            return redirect()->route('dignatarios.index')
                ->with('success', 'Dignatario registrado correctamente');
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Ver detalle de dignatario
     */
    public function show($id)
    {
        $dignatario = Dignatario::with([
            'junta', 
            'ciudadano', 
            'cargo', 
            'periodo', 
            'comision',
            'creador'
        ])->findOrFail($id);
        
        return view('estructura.dignatarios.show', compact('dignatario'));
    }

    /**
     * Formulario de edición
     */
    public function edit($id)
    {
        $dignatario = Dignatario::with(['junta', 'ciudadano', 'cargo', 'periodo', 'comision'])->findOrFail($id);
        
        $juntas = Junta::orderBy('name')->get();
        $cargos = Cargo::activos()->ordenadoPorJerarquia()->get();
        $periodos = Periodo::orderBy('fecha_inicio', 'desc')->get();
        $comisiones = Comision::activas()->get();
        
        return view('estructura.dignatarios.edit', compact('dignatario', 'juntas', 'cargos', 'periodos', 'comisiones'));
    }

    /**
     * Actualizar dignatario
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'id_cargo' => 'required|exists:gup_cargos,id',
            'id_comision' => 'nullable|exists:gup_comisiones,id',
            'fecha_posesion' => 'required|date',
            'estado' => 'required|in:activo,inactivo,suspendido',
            'documento_nombramiento' => 'nullable|file|mimes:pdf|max:5120',
            'observaciones' => 'nullable|string|max:1000'
        ]);
        
        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }
        
        try {
            $data = $request->except(['_token', '_method']);
            $data['updated_by'] = Auth::id();
            
            $result = $this->organizacionService->actualizarDignatario($id, $data);
            
            return redirect()->route('dignatarios.show', $id)
                ->with('success', 'Dignatario actualizado correctamente');
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Eliminar dignatario (soft delete)
     */
    public function destroy($id)
    {
        try {
            $dignatario = Dignatario::findOrFail($id);
            $dignatario->delete();
            
            return redirect()->route('dignatarios.index')
                ->with('success', 'Dignatario eliminado correctamente');
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error al eliminar el dignatario: ' . $e->getMessage());
        }
    }
    
    /**
     * Finalizar cargo (renuncia, destitución, etc.)
     */
    public function finalizar(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'fecha_retiro' => 'required|date',
            'motivo_retiro' => 'required|in:renuncia,destitucion,fallecimiento,otro',
            'observaciones' => 'nullable|string|max:1000'
        ]);
        
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        
        try {
            $result = $this->organizacionService->finalizarCargo(
                $id,
                $request->fecha_retiro,
                $request->motivo_retiro,
                $request->observaciones
            );
            
            return response()->json($result);
            
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }
    
    /**
     * Buscar ciudadanos (AJAX para autocompletado)
     */
    public function buscarCiudadano(Request $request)
    {
        $search = $request->get('q', '');
        $tipo = $request->get('tipo', '');
        
        $query = Ciudadano::query();
        
        // Si hay tipo de documento, filtrar por tipo_identificacion_id
        // Mapeo de códigos a IDs (ajustar según tu tabla gup_tipos_identificacion)
        if ($tipo) {
            $tipoMap = [
                'CC' => 1,  // Cédula de Ciudadanía
                'CE' => 2,  // Cédula de Extranjería
                'TI' => 3,  // Tarjeta de Identidad
                'PA' => 4   // Pasaporte
            ];
            
            if (isset($tipoMap[$tipo])) {
                $query->where('tipo_identificacion_id', $tipoMap[$tipo]);
            }
        }
        
        // Buscar por nombre o documento
        $query->where(function($q) use ($search) {
            $q->where('1er_nombre', 'like', "%{$search}%")
              ->orWhere('2do_nombre', 'like', "%{$search}%")
              ->orWhere('1er_apellido', 'like', "%{$search}%")
              ->orWhere('2do_apellido', 'like', "%{$search}%")
              ->orWhere('numero_identificacion', 'like', "%{$search}%");
        });
        
        $ciudadanos = $query->limit(15)
            ->get()
            ->map(function($c) {
                return [
                    'id' => $c->id,
                    'text' => trim(($c->{'1er_nombre'} ?? '') . ' ' . ($c->{'2do_nombre'} ?? '') . ' ' . 
                                  ($c->{'1er_apellido'} ?? '') . ' ' . ($c->{'2do_apellido'} ?? '')),
                    'numero_identificacion' => $c->numero_identificacion,
                    'tipo_identificacion_id' => $c->tipo_identificacion_id ?? 1
                ];
            });
        
        return response()->json(['results' => $ciudadanos]);
    }

    /**
     * API: Listar dignatarios (AJAX)
     */
    public function apiIndex(Request $request)
    {
        $query = Dignatario::with(['junta', 'ciudadano', 'cargo', 'periodo', 'comision']);
        
        if ($request->has('id_junta')) {
            $query->where('id_junta', $request->id_junta);
        }
        
        if ($request->has('id_periodo')) {
            $query->where('id_periodo', $request->id_periodo);
        }
        
        if ($request->has('estado')) {
            $query->where('estado', $request->estado);
        }
        
        if ($request->has('id_cargo')) {
            $query->where('id_cargo', $request->id_cargo);
        }
        
        $dignatarios = $query->orderBy('created_at', 'desc')->paginate(15);
        
        // Transformar los datos para incluir nombre_completo
        $dignatarios->getCollection()->transform(function($dignatario) {
            $dignatario->nombre_completo = $dignatario->nombre_completo;
            return $dignatario;
        });
        
        return response()->json($dignatarios);
    }

    /**
     * API: Mostrar un dignatario (AJAX)
     */
    public function apiShow($id)
    {
        $dignatario = Dignatario::with(['junta', 'ciudadano', 'cargo', 'periodo', 'comision'])->findOrFail($id);
        $dignatario->nombre_completo = $dignatario->nombre_completo;
        
        return response()->json($dignatario);
    }

    /**
     * API: Guardar dignatario (AJAX)
     */
    public function apiStore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id_junta' => 'required|exists:gj_ju_juntas,id',
            'id_ciudadano' => 'required|exists:gup_ciudadanos,id',
            'id_cargo' => 'required|exists:gup_cargos,id',
            'id_periodo' => 'required|exists:gup_periodos,id',
            'id_comision' => 'nullable|exists:gup_comisiones,id',
            'fecha_posesion' => 'required|date',
            'documento_nombramiento' => 'nullable|file|mimes:pdf|max:5120',
            'observaciones' => 'nullable|string|max:1000'
        ]);
        
        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => $validator->errors()->first()], 422);
        }
        
        try {
            $data = $request->all();
            $data['created_by'] = Auth::id();
            
            $dignatario = $this->organizacionService->registrarDignatario($data);
            
            return response()->json([
                'success' => true,
                'message' => 'Dignatario registrado exitosamente',
                'data' => $dignatario
            ]);
            
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 400);
        }
    }

    /**
     * API: Actualizar dignatario (AJAX)
     */
    public function apiUpdate(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'id_cargo' => 'required|exists:gup_cargos,id',
            'id_periodo' => 'required|exists:gup_periodos,id',
            'id_comision' => 'nullable|exists:gup_comisiones,id',
            'fecha_posesion' => 'required|date',
            'documento_nombramiento' => 'nullable|file|mimes:pdf|max:5120',
            'observaciones' => 'nullable|string|max:1000'
        ]);
        
        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => $validator->errors()->first()], 422);
        }
        
        try {
            $data = $request->all();
            $data['updated_by'] = Auth::id();
            
            $dignatario = $this->organizacionService->actualizarDignatario($id, $data);
            
            return response()->json([
                'success' => true,
                'message' => 'Dignatario actualizado exitosamente',
                'data' => $dignatario
            ]);
            
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 400);
        }
    }

    /**
     * API: Eliminar dignatario (AJAX)
     */
    public function apiDestroy($id)
    {
        try {
            $dignatario = Dignatario::findOrFail($id);
            $dignatario->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'Dignatario eliminado exitosamente'
            ]);
            
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 400);
        }
    }

    /**
     * API: Listar cargos activos
     */
    public function getCargos()
    {
        return response()->json(Cargo::activos()->ordenadoPorJerarquia()->get());
    }

    /**
     * API: Listar comisiones activas
     */
    public function getComisiones()
    {
        return response()->json(Comision::activas()->get());
    }

    /**
     * Exportar dignatarios a Excel
     */
    public function exportExcel(Request $request)
    {
        // Registrar auditoría
        AuditLog::create([
            'correlation_id' => (string) \Illuminate\Support\Str::uuid(),
            'channel' => 'web',
            'service' => 'Dignatario',
            'operation' => 'export_excel',
            'action' => 'export_excel',
            'user_id' => Auth::id(),
            'username' => optional(Auth::user())->name,
            'client_ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'route' => $request->path(),
            'method' => $request->method(),
            'success' => true,
            'changes' => ['filters' => $request->all()],
            'subject_type' => Dignatario::class,
            'subject_id' => null,
        ]);

        return Excel::download(new DignatariosExport($request->all()), 'dignatarios_' . date('Y-m-d_H-i') . '.xlsx');
    }

    /**
     * Exportar dignatarios a CSV
     */
    public function exportCsv(Request $request)
    {
        // Registrar auditoría
        AuditLog::create([
            'correlation_id' => (string) \Illuminate\Support\Str::uuid(),
            'channel' => 'web',
            'service' => 'Dignatario',
            'operation' => 'export_csv',
            'action' => 'export_csv',
            'user_id' => Auth::id(),
            'username' => optional(Auth::user())->name,
            'client_ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'route' => $request->path(),
            'method' => $request->method(),
            'success' => true,
            'changes' => ['filters' => $request->all()],
            'subject_type' => Dignatario::class,
            'subject_id' => null,
        ]);

        return Excel::download(new DignatariosExport($request->all()), 'dignatarios_' . date('Y-m-d_H-i') . '.csv', \Maatwebsite\Excel\Excel::CSV);
    }

    /**
     * Exportar dignatarios a PDF
     */
    public function exportPdf(Request $request)
    {
        // Registrar auditoría
        AuditLog::create([
            'correlation_id' => (string) \Illuminate\Support\Str::uuid(),
            'channel' => 'web',
            'service' => 'Dignatario',
            'operation' => 'export_pdf',
            'action' => 'export_pdf',
            'user_id' => Auth::id(),
            'username' => optional(Auth::user())->name,
            'client_ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'route' => $request->path(),
            'method' => $request->method(),
            'success' => true,
            'changes' => ['filters' => $request->all()],
            'subject_type' => Dignatario::class,
            'subject_id' => null,
        ]);

        return Excel::download(new DignatariosExport($request->all()), 'dignatarios_' . date('Y-m-d_H-i') . '.pdf', \Maatwebsite\Excel\Excel::DOMPDF);
    }
}

