<?php

namespace App\Http\Controllers;

use App\Services\ProyectoService;
use App\Models\ProyectoComunitario;
use App\Models\Junta;
use App\Models\ProyectoCategoria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class ProyectoPublicoController extends Controller
{
    protected $proyectoService;

    public function __construct(ProyectoService $proyectoService)
    {
        $this->proyectoService = $proyectoService;
    }

    /**
     * Dashboard público de proyectos
     */
    public function index(Request $request)
    {
        $filters = array_merge($request->all(), ['visible_publico' => true]);
        
        // Si el usuario está autenticado, aplicar filtro de juntas según permisos
        if (Auth::check()) {
            $user = Auth::user();
            $juntasQuery = Junta::orderBy('name');
            
            $hasViewAll1 = $user->can('menu_juntas_1.view_all');
            $hasViewAll2 = $user->can('menu_juntas_2.view_all');
            
            // Usuario sin permisos viewall: solo sus juntas asignadas
            if (!$hasViewAll1 && !$hasViewAll2) {
                $juntasIds = \App\Models\AccesoJunta::where('id_user', $user->id)
                    ->where(function($q) {
                        $q->whereNull('expires_at')
                          ->orWhere('expires_at', '>', now());
                    })
                    ->pluck('id_junta')
                    ->toArray();
                    
                $juntasQuery->whereIn('id', $juntasIds);
                
                // Filtrar proyectos solo de estas juntas
                if (!empty($juntasIds)) {
                    $filters['juntas_ids'] = $juntasIds;
                } else {
                    // Si no tiene acceso a ninguna junta, mostrar array vacío
                    $proyectos = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 15);
                    $juntas = collect([]);
                    $categorias = ProyectoCategoria::activas()->get();
                    return view('proyectos.publico.index', compact('proyectos', 'juntas', 'categorias'));
                }
                
            // Usuario con viewall tipo 1: solo JAL (id_tipo_junta = 1)
            } elseif ($hasViewAll1 && !$hasViewAll2) {
                $juntasQuery->where('id_tipo_junta', 1);
                $juntasIds = $juntasQuery->pluck('id')->toArray();
                $filters['juntas_ids'] = $juntasIds;
                
            // Usuario con viewall tipo 2: solo JAC (id_tipo_junta = 2)
            } elseif (!$hasViewAll1 && $hasViewAll2) {
                $juntasQuery->where('id_tipo_junta', 2);
                $juntasIds = $juntasQuery->pluck('id')->toArray();
                $filters['juntas_ids'] = $juntasIds;
            }
            // Si tiene ambos permisos viewall, no se filtra (ve todo)
            
            $juntas = $juntasQuery->get();
        } else {
            // Si no está autenticado, mostrar todas las juntas
            $juntas = Junta::orderBy('name')->get();
        }
        
        $proyectos = $this->proyectoService->getProyectos($filters);
        $categorias = ProyectoCategoria::activas()->get();
        
        return view('proyectos.publico.index', compact('proyectos', 'juntas', 'categorias'));
    }

    /**
     * Ver detalle público del proyecto
     */
    public function show($encryptedId)
    {
        try {
            $id = decrypt($encryptedId);
        } catch (\Exception $e) {
            return redirect()->route('proyectos.publico.index')
                ->with('error', 'Proyecto no encontrado.');
        }
        
        $proyecto = ProyectoComunitario::publicos()
            ->with([
                'junta',
                'comunidad',
                'hitos',
                'documentos' => function($q) {
                    $q->where('visible_publico', true);
                },
                'comentarios.respuestas',
                'calificaciones',
                'categorias'
            ])
            ->findOrFail($id);
        
        $estadisticas = $this->proyectoService->getEstadisticas($id);
        
        // Verificar si el usuario ya calificó
        $yaCalificado = false;
        if (Auth::check()) {
            $yaCalificado = $proyecto->calificaciones()
                ->where('id_usuario', Auth::id())
                ->exists();
        }
        
        return view('proyectos.publico.show', compact('proyecto', 'estadisticas', 'yaCalificado'));
    }

    /**
     * Agregar comentario al proyecto
     */
    public function comentar(Request $request, $encryptedId)
    {
        try {
            $id = decrypt($encryptedId);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Proyecto no encontrado.'
            ], 404);
        }
        // Si está autenticado, usar datos del usuario
        $rules = [
            'comentario' => 'required|string|max:1000'
        ];
        
        // Solo requerir nombre si NO está autenticado
        if (!Auth::check()) {
            $rules['nombre_publico'] = 'required|string|max:255';
            $rules['email'] = 'nullable|email';
        }

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $data = [
                'comentario' => $request->comentario,
                'nombre_publico' => Auth::check() ? Auth::user()->name : $request->nombre_publico,
                'email' => Auth::check() ? Auth::user()->email : $request->email,
                'id_usuario' => Auth::id(),
                'auto_aprobar' => Auth::check() // Auto-aprobar si está autenticado
            ];

            $this->proyectoService->agregarComentario($id, $data);
            
            $mensaje = Auth::check() 
                ? 'Comentario publicado exitosamente' 
                : 'Comentario enviado. Será publicado tras moderación.';

            return redirect()->back()->with('success', $mensaje);
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error al enviar comentario: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Calificar proyecto
     */
    public function calificar(Request $request, $encryptedId)
    {
        try {
            $id = decrypt($encryptedId);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Proyecto no encontrado.'
            ], 404);
        }
        $validator = Validator::make($request->all(), [
            'calificacion' => 'required|integer|between:1,5',
            'comentario_breve' => 'nullable|string|max:500'
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()->first()], 400);
        }

        if (!Auth::check()) {
            return response()->json(['error' => 'Debes iniciar sesión para calificar'], 401);
        }

        try {
            $this->proyectoService->calificarProyecto(
                $id, 
                $request->calificacion,
                Auth::id(),
                null,
                $request->comentario_breve
            );

            return response()->json([
                'success' => true,
                'message' => '¡Gracias por tu calificación!'
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    /**
     * Búsqueda AJAX de proyectos públicos
     */
    public function buscar(Request $request)
    {
        $filters = array_merge($request->all(), ['visible_publico' => true]);
        
        // Si el usuario está autenticado, aplicar filtro de juntas según permisos
        if (Auth::check()) {
            $user = Auth::user();
            
            $hasViewAll1 = $user->can('menu_juntas_1.view_all');
            $hasViewAll2 = $user->can('menu_juntas_2.view_all');
            
            // Usuario sin permisos viewall: solo sus juntas asignadas
            if (!$hasViewAll1 && !$hasViewAll2) {
                $juntasIds = \App\Models\AccesoJunta::where('id_user', $user->id)
                    ->where(function($q) {
                        $q->whereNull('expires_at')
                          ->orWhere('expires_at', '>', now());
                    })
                    ->pluck('id_junta')
                    ->toArray();
                    
                if (!empty($juntasIds)) {
                    $filters['juntas_ids'] = $juntasIds;
                } else {
                    return response()->json([
                        'proyectos' => [],
                        'pagination' => null,
                        'total' => 0
                    ]);
                }
                
            // Usuario con viewall tipo 1: solo JAL (id_tipo_junta = 1)
            } elseif ($hasViewAll1 && !$hasViewAll2) {
                $juntasIds = Junta::where('id_tipo_junta', 1)->pluck('id')->toArray();
                $filters['juntas_ids'] = $juntasIds;
                
            // Usuario con viewall tipo 2: solo JAC (id_tipo_junta = 2)
            } elseif (!$hasViewAll1 && $hasViewAll2) {
                $juntasIds = Junta::where('id_tipo_junta', 2)->pluck('id')->toArray();
                $filters['juntas_ids'] = $juntasIds;
            }
        }
        
        $proyectos = $this->proyectoService->getProyectos($filters);
        
        // Agregar ID encriptado a cada proyecto
        $items = $proyectos->items();
        foreach ($items as $proyecto) {
            $proyecto->id_encrypted = encrypt($proyecto->id);
        }
        
        return response()->json([
            'proyectos' => $items,
            'pagination' => [
                'current_page' => $proyectos->currentPage(),
                'last_page' => $proyectos->lastPage(),
                'per_page' => $proyectos->perPage(),
                'total' => $proyectos->total(),
            ],
            'total' => $proyectos->total()
        ]);
    }
}
