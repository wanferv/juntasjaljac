<?php

namespace App\Http\Controllers;

use App\Services\ProyectoService;
use App\Services\ProyectoIAExtractorService;
use App\Models\ProyectoComunitario;
use App\Models\Junta;
use App\Models\Comunidad;
use App\Models\ProyectoCategoria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class ProyectoController extends Controller
{
    protected $proyectoService;
    protected $iaExtractorService;

    public function __construct(ProyectoService $proyectoService, ProyectoIAExtractorService $iaExtractorService)
    {
        $this->proyectoService = $proyectoService;
        $this->iaExtractorService = $iaExtractorService;
        $this->middleware('auth');
    }

    /**
     * Listado de proyectos (admin)
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        
        // Obtener juntas según permisos
        $juntasQuery = Junta::select('id', 'name', 'id_tipo_junta')->orderBy('name');
        
        // Verificar si tiene permiso view_all para algún tipo de junta
        $hasViewAll1 = $user->can('menu_juntas_1.view_all');
        $hasViewAll2 = $user->can('menu_juntas_2.view_all');
        
        $filters = $request->all();
        $juntasIds = null;
        
        if (!$hasViewAll1 && !$hasViewAll2) {
            // Filtrar solo juntas con acceso específico
            $juntasIds = \App\Models\AccesoJunta::where('id_user', $user->id)
                ->where(function($q) {
                    $q->whereNull('expires_at')
                      ->orWhere('expires_at', '>', now());
                })
                ->pluck('id_junta')
                ->toArray();
                
            $juntasQuery->whereIn('id', $juntasIds);
            
            // Aplicar filtro a proyectos
            if (!empty($juntasIds)) {
                $filters['juntas_ids'] = $juntasIds;
            }
        } elseif ($hasViewAll1 && !$hasViewAll2) {
            // Solo puede ver JAL (tipo 1)
            $juntasQuery->where('id_tipo_junta', 1);
            $juntasIds = $juntasQuery->pluck('id')->toArray();
            $filters['juntas_ids'] = $juntasIds;
        } elseif (!$hasViewAll1 && $hasViewAll2) {
            // Solo puede ver JAC (tipo 2)
            $juntasQuery->where('id_tipo_junta', 2);
            $juntasIds = $juntasQuery->pluck('id')->toArray();
            $filters['juntas_ids'] = $juntasIds;
        }
        // Si tiene ambos permisos, puede ver todas las juntas y proyectos
        
        $juntas = $juntasQuery->get();
        
        $proyectos = $this->proyectoService->getProyectos($filters);
        $categorias = ProyectoCategoria::activas()->get();
        
        // Estadísticas del dashboard - filtradas por juntas del usuario
        $estadisticasQuery = ProyectoComunitario::query();
        if ($juntasIds !== null) {
            $estadisticasQuery->whereIn('id_junta', $juntasIds);
        }
        
        $estadisticas = [
            'total' => (clone $estadisticasQuery)->count(),
            'en_ejecucion' => (clone $estadisticasQuery)->where('estado', 'en_ejecucion')->count(),
            'completados' => (clone $estadisticasQuery)->where('estado', 'completado')->count(),
            'planificacion' => (clone $estadisticasQuery)->where('estado', 'planificacion')->count(),
            'presupuesto_total' => (clone $estadisticasQuery)->sum('presupuesto_estimado'),
            'presupuesto_ejecutado' => (clone $estadisticasQuery)->sum('presupuesto_ejecutado'),
            'avance_promedio' => (clone $estadisticasQuery)->avg('porcentaje_avance') ?? 0
        ];
        
        return view('proyectos.index', compact('proyectos', 'juntas', 'categorias', 'estadisticas'));
    }

    /**
     * Mostrar formulario de creación
     */
    public function create()
    {
        $user = Auth::user();
        $juntasQuery = Junta::orderBy('name');
        
        $hasViewAll1 = $user->can('menu_juntas_1.view_all');
        $hasViewAll2 = $user->can('menu_juntas_2.view_all');
        
        if (!$hasViewAll1 && !$hasViewAll2) {
            $juntasIds = \App\Models\AccesoJunta::where('id_user', $user->id)
                ->where(function($q) {
                    $q->whereNull('expires_at')
                      ->orWhere('expires_at', '>', now());
                })
                ->pluck('id_junta')
                ->toArray();
                
            $juntasQuery->whereIn('id', $juntasIds);
        } elseif ($hasViewAll1 && !$hasViewAll2) {
            $juntasQuery->where('id_tipo_junta', 1);
        } elseif (!$hasViewAll1 && $hasViewAll2) {
            $juntasQuery->where('id_tipo_junta', 2);
        }
        
        $juntas = $juntasQuery->get();
        $comunidades = Comunidad::orderBy('name')->get();
        $categorias = ProyectoCategoria::activas()->get();
        
        return view('proyectos.create', compact('juntas', 'comunidades', 'categorias'));
    }

    /**
     * Guardar nuevo proyecto
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id_junta' => 'required|exists:gj_ju_juntas,id',
            'id_comunidad' => 'nullable|exists:gup_comunidades,id',
            'titulo' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'objetivo' => 'nullable|string',
            'ubicacion' => 'nullable|string',
            'presupuesto_estimado' => 'nullable|numeric|min:0',
            'fecha_inicio' => 'nullable|date',
            'fecha_fin_estimada' => 'nullable|date|after_or_equal:fecha_inicio',
            'estado' => 'required|in:planificacion,aprobado,en_ejecucion,pausado,completado,cancelado',
            'prioridad' => 'required|in:baja,media,alta,critica',
            'beneficiarios_estimados' => 'nullable|integer|min:0',
            'responsable_nombre' => 'nullable|string|max:255',
            'responsable_contacto' => 'nullable|string|max:255',
            'visible_publico' => 'boolean',
            'categorias' => 'nullable|array',
            'categorias.*' => 'exists:gup_proyectos_categorias,id'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $proyecto = $this->proyectoService->crearProyecto(
                $request->all(),
                Auth::id()
            );

            return redirect()->route('proyectos.show', $proyecto->id)
                ->with('success', 'Proyecto creado exitosamente');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error al crear proyecto: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Ver detalle del proyecto
     */
    public function show($id)
    {
        try {
            // Desencriptar el ID
            $proyectoId = decrypt($id);
            $proyecto = $this->proyectoService->getProyecto($proyectoId);
            $estadisticas = $this->proyectoService->getEstadisticas($proyectoId);
            
            return view('proyectos.show', compact('proyecto', 'estadisticas'));
        } catch (\Exception $e) {
            // Si falla la desencriptación, intentar con ID directo (retrocompatibilidad)
            $proyecto = $this->proyectoService->getProyecto($id);
            $estadisticas = $this->proyectoService->getEstadisticas($id);
            
            return view('proyectos.show', compact('proyecto', 'estadisticas'));
        }
    }

    /**
     * Mostrar formulario de edición
     */
    public function edit($id)
    {
        try {
            $proyectoId = decrypt($id);
            $proyecto = ProyectoComunitario::with('categorias')->findOrFail($proyectoId);
        } catch (\Exception $e) {
            $proyecto = ProyectoComunitario::with('categorias')->findOrFail($id);
        }
        
        $user = Auth::user();
        $juntasQuery = Junta::orderBy('name');
        
        $hasViewAll1 = $user->can('menu_juntas_1.view_all');
        $hasViewAll2 = $user->can('menu_juntas_2.view_all');
        
        if (!$hasViewAll1 && !$hasViewAll2) {
            $juntasIds = \App\Models\AccesoJunta::where('id_user', $user->id)
                ->where(function($q) {
                    $q->whereNull('expires_at')
                      ->orWhere('expires_at', '>', now());
                })
                ->pluck('id_junta')
                ->toArray();
                
            $juntasQuery->whereIn('id', $juntasIds);
        } elseif ($hasViewAll1 && !$hasViewAll2) {
            $juntasQuery->where('id_tipo_junta', 1);
        } elseif (!$hasViewAll1 && $hasViewAll2) {
            $juntasQuery->where('id_tipo_junta', 2);
        }
        
        $juntas = $juntasQuery->get();
        $comunidades = Comunidad::orderBy('name')->get();
        $categorias = ProyectoCategoria::activas()->get();
        
        return view('proyectos.edit', compact('proyecto', 'juntas', 'comunidades', 'categorias'));
    }

    /**
     * Actualizar proyecto
     */
    public function update(Request $request, $id)
    {
        try {
            $proyectoId = decrypt($id);
        } catch (\Exception $e) {
            $proyectoId = $id;
        }
        
        $validator = Validator::make($request->all(), [
            'id_junta' => 'required|exists:gj_ju_juntas,id',
            'id_comunidad' => 'nullable|exists:gup_comunidades,id',
            'titulo' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'objetivo' => 'nullable|string',
            'ubicacion' => 'nullable|string',
            'presupuesto_estimado' => 'nullable|numeric|min:0',
            'presupuesto_ejecutado' => 'nullable|numeric|min:0',
            'fecha_inicio' => 'nullable|date',
            'fecha_fin_estimada' => 'nullable|date',
            'fecha_fin_real' => 'nullable|date',
            'porcentaje_avance' => 'nullable|integer|min:0|max:100',
            'estado' => 'required|in:planificacion,aprobado,en_ejecucion,pausado,completado,cancelado',
            'prioridad' => 'required|in:baja,media,alta,critica',
            'beneficiarios_estimados' => 'nullable|integer|min:0',
            'responsable_nombre' => 'nullable|string|max:255',
            'responsable_contacto' => 'nullable|string|max:255',
            'visible_publico' => 'boolean',
            'categorias' => 'nullable|array',
            'categorias.*' => 'exists:gup_proyectos_categorias,id'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $proyecto = $this->proyectoService->actualizarProyecto(
                $proyectoId,
                $request->all(),
                Auth::id()
            );

            return redirect()->route('proyectos.show', encrypt($proyecto->id))
                ->with('success', 'Proyecto actualizado exitosamente');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error al actualizar proyecto: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Cambiar estado del proyecto
     */
    public function cambiarEstado(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'estado' => 'required|in:planificacion,aprobado,en_ejecucion,pausado,completado,cancelado'
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()->first()], 400);
        }

        try {
            $proyecto = $this->proyectoService->actualizarEstado(
                $id,
                $request->estado,
                Auth::id()
            );

            return response()->json([
                'success' => true,
                'message' => 'Estado actualizado correctamente',
                'proyecto' => $proyecto
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Actualizar avance del proyecto
     */
    public function actualizarAvance(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'porcentaje_avance' => 'required|integer|min:0|max:100',
            'descripcion' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()->first()], 400);
        }

        try {
            $proyecto = $this->proyectoService->actualizarAvance(
                $id,
                $request->porcentaje_avance,
                Auth::id(),
                $request->descripcion
            );

            return response()->json([
                'success' => true,
                'message' => 'Avance actualizado correctamente',
                'proyecto' => $proyecto
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Subir documento
     */
    public function subirDocumento(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'archivo' => 'required|file|max:10240', // 10MB max
            'nombre' => 'nullable|string|max:255',
            'descripcion' => 'nullable|string',
            'tipo' => 'required|in:contrato,acta,presupuesto,plano,foto,informe,otro',
            'visible_publico' => 'boolean'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $documento = $this->proyectoService->subirDocumento(
                $id,
                $request->file('archivo'),
                $request->only(['nombre', 'descripcion', 'tipo', 'visible_publico']),
                Auth::id()
            );

            return redirect()->back()
                ->with('success', 'Documento subido exitosamente');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error al subir documento: ' . $e->getMessage());
        }
    }

    /**
     * Eliminar proyecto
     */
    public function destroy($id)
    {
        try {
            $proyectoId = decrypt($id);
        } catch (\Exception $e) {
            $proyectoId = $id;
        }
        
        try {
            $this->proyectoService->eliminarProyecto($proyectoId, Auth::id());

            return redirect()->route('proyectos.index')
                ->with('success', 'Proyecto eliminado exitosamente');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error al eliminar proyecto: ' . $e->getMessage());
        }
    }

    /**
     * Extrae información de un archivo usando IA
     */
    public function extraerConIA(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'archivo' => 'required|file|mimes:pdf,doc,docx|max:10240' // 10MB máximo
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'error' => 'Archivo inválido. Debe ser PDF o DOCX, máximo 10MB.',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $resultado = $this->iaExtractorService->procesarArchivo($request->file('archivo'));

            if (!$resultado['success']) {
                return response()->json($resultado, 400);
            }

            // Mapear categorías sugeridas a IDs
            if (!empty($resultado['datos']['categorias_sugeridas'])) {
                $categoriasIds = ProyectoCategoria::whereIn('nombre', $resultado['datos']['categorias_sugeridas'])
                    ->pluck('id')
                    ->toArray();
                $resultado['datos']['categorias'] = $categoriasIds;
            }

            return response()->json([
                'success' => true,
                'datos' => $resultado['datos'],
                'mensaje' => 'Información extraída exitosamente. Revise y complete los campos faltantes.',
                'tokens_usados' => $resultado['tokens_usados'] ?? 0
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Error al procesar el archivo: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Exportar proyectos a Excel
     */
    public function exportExcel(Request $request)
    {
        $user = Auth::user();
        $filters = $request->all();
        
        // Aplicar mismo filtro de permisos que en index
        $juntasIds = $this->getJuntasIdsForUser($user);
        
        // Registrar en auditoría
        \App\Models\AuditLog::create([
            'correlation_id' => (string) \Illuminate\Support\Str::uuid(),
            'channel' => 'web',
            'service' => 'Proyecto',
            'operation' => 'export',
            'action' => 'export_excel',
            'user_id' => optional($user)->id,
            'username' => optional($user)->name,
            'client_ip' => $request->ip(),
            'route' => $request->path(),
            'method' => $request->method(),
            'success' => true,
            'changes' => [
                'formato' => 'xlsx',
                'filtros' => $filters
            ],
        ]);

        $export = new \App\Exports\ProyectosExport($filters, $juntasIds);
        
        $fileName = 'proyectos_' . date('Y-m-d_His') . '.xlsx';
        
        return \Maatwebsite\Excel\Facades\Excel::download($export, $fileName);
    }

    /**
     * Exportar proyectos a CSV
     */
    public function exportCsv(Request $request)
    {
        $user = Auth::user();
        $filters = $request->all();
        
        // Aplicar mismo filtro de permisos que en index
        $juntasIds = $this->getJuntasIdsForUser($user);
        
        // Registrar en auditoría
        \App\Models\AuditLog::create([
            'correlation_id' => (string) \Illuminate\Support\Str::uuid(),
            'channel' => 'web',
            'service' => 'Proyecto',
            'operation' => 'export',
            'action' => 'export_csv',
            'user_id' => optional($user)->id,
            'username' => optional($user)->name,
            'client_ip' => $request->ip(),
            'route' => $request->path(),
            'method' => $request->method(),
            'success' => true,
            'changes' => [
                'formato' => 'csv',
                'filtros' => $filters
            ],
        ]);

        $export = new \App\Exports\ProyectosExport($filters, $juntasIds);
        
        $fileName = 'proyectos_' . date('Y-m-d_His') . '.csv';
        
        return \Maatwebsite\Excel\Facades\Excel::download($export, $fileName, \Maatwebsite\Excel\Excel::CSV);
    }

    /**
     * Exportar proyectos a PDF
     */
    public function exportPdf(Request $request)
    {
        $user = Auth::user();
        $filters = $request->all();
        
        // Aplicar mismo filtro de permisos que en index
        $juntasIds = $this->getJuntasIdsForUser($user);
        
        // Registrar en auditoría
        \App\Models\AuditLog::create([
            'correlation_id' => (string) \Illuminate\Support\Str::uuid(),
            'channel' => 'web',
            'service' => 'Proyecto',
            'operation' => 'export',
            'action' => 'export_pdf',
            'user_id' => optional($user)->id,
            'username' => optional($user)->name,
            'client_ip' => $request->ip(),
            'route' => $request->path(),
            'method' => $request->method(),
            'success' => true,
            'changes' => [
                'formato' => 'pdf',
                'filtros' => $filters
            ],
        ]);

        $pdfExport = new \App\Exports\ProyectosPdfExport($filters, $juntasIds);
        $pdf = $pdfExport->generate();
        
        $fileName = 'proyectos_' . date('Y-m-d_His') . '.pdf';
        
        return $pdf->download($fileName);
    }

    /**
     * Obtener IDs de juntas según permisos del usuario
     */
    private function getJuntasIdsForUser($user)
    {
        $hasViewAll1 = $user->can('menu_juntas_1.view_all');
        $hasViewAll2 = $user->can('menu_juntas_2.view_all');
        
        // Si tiene ambos permisos, puede ver todo
        if ($hasViewAll1 && $hasViewAll2) {
            return null;
        }
        
        $juntasQuery = Junta::query();
        
        if (!$hasViewAll1 && !$hasViewAll2) {
            // Solo juntas asignadas
            $juntasIds = \App\Models\AccesoJunta::where('id_user', $user->id)
                ->where(function($q) {
                    $q->whereNull('expires_at')
                      ->orWhere('expires_at', '>', now());
                })
                ->pluck('id_junta')
                ->toArray();
            
            return $juntasIds;
        } elseif ($hasViewAll1 && !$hasViewAll2) {
            // Solo JAL
            return $juntasQuery->where('id_tipo_junta', 1)->pluck('id')->toArray();
        } elseif (!$hasViewAll1 && $hasViewAll2) {
            // Solo JAC
            return $juntasQuery->where('id_tipo_junta', 2)->pluck('id')->toArray();
        }
        
        return null;
    }

    /**
     * Búsqueda AJAX de proyectos (admin)
     */
    public function buscar(Request $request)
    {
        $user = Auth::user();
        $filters = $request->all();
        
        // Aplicar filtro de permisos
        $juntasIds = $this->getJuntasIdsForUser($user);
        
        if ($juntasIds !== null) {
            if (empty($juntasIds)) {
                return response()->json([
                    'proyectos' => [],
                    'pagination' => null,
                    'total' => 0,
                    'estadisticas' => [
                        'total' => 0,
                        'en_ejecucion' => 0,
                        'completados' => 0,
                        'planificacion' => 0,
                        'presupuesto_total' => 0,
                        'presupuesto_ejecutado' => 0,
                        'avance_promedio' => 0
                    ]
                ]);
            }
            $filters['juntas_ids'] = $juntasIds;
        }
        
        $proyectos = $this->proyectoService->getProyectos($filters);
        
        // Calcular estadísticas filtradas
        $estadisticasQuery = ProyectoComunitario::query();
        
        // Aplicar filtros de búsqueda a las estadísticas también
        if (isset($filters['search']) && $filters['search']) {
            $estadisticasQuery->where(function($q) use ($filters) {
                $q->where('titulo', 'like', '%' . $filters['search'] . '%')
                  ->orWhere('descripcion', 'like', '%' . $filters['search'] . '%');
            });
        }
        
        if (isset($filters['estado']) && $filters['estado']) {
            $estadisticasQuery->where('estado', $filters['estado']);
        }
        
        if (isset($filters['id_junta']) && $filters['id_junta']) {
            $estadisticasQuery->where('id_junta', $filters['id_junta']);
        } elseif ($juntasIds !== null) {
            $estadisticasQuery->whereIn('id_junta', $juntasIds);
        }
        
        $estadisticas = [
            'total' => (clone $estadisticasQuery)->count(),
            'en_ejecucion' => (clone $estadisticasQuery)->where('estado', 'en_ejecucion')->count(),
            'completados' => (clone $estadisticasQuery)->where('estado', 'completado')->count(),
            'planificacion' => (clone $estadisticasQuery)->where('estado', 'planificacion')->count(),
            'presupuesto_total' => (clone $estadisticasQuery)->sum('presupuesto_estimado'),
            'presupuesto_ejecutado' => (clone $estadisticasQuery)->sum('presupuesto_ejecutado'),
            'avance_promedio' => (clone $estadisticasQuery)->avg('porcentaje_avance') ?? 0
        ];
        
        // Transformar items para incluir datos relacionales necesarios en JSON
        $items = $proyectos->items();
        foreach ($items as $proyecto) {
            $proyecto->junta_nombre = $proyecto->junta ? $proyecto->junta->name : 'N/A';
            $proyecto->estado_formateado = ucfirst(str_replace('_', ' ', $proyecto->estado));
            $proyecto->encrypted_id = encrypt($proyecto->id);
            $proyecto->load('categorias');
        }
        
        return response()->json([
            'proyectos' => $items,
            'pagination' => [
                'current_page' => $proyectos->currentPage(),
                'last_page' => $proyectos->lastPage(),
                'per_page' => $proyectos->perPage(),
                'total' => $proyectos->total(),
                'from' => $proyectos->firstItem(),
                'to' => $proyectos->lastItem()
            ],
            'estadisticas' => $estadisticas
        ]);
    }
}
