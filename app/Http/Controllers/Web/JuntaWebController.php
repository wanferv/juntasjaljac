<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\JuntaService;
use App\Services\LocalidadService;
use App\Models\TipoJunta;
use App\Models\EstadoJunta;
use App\Models\Ciudad;
use App\Models\Junta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JuntaWebController extends Controller
{
    protected $juntaService;
    protected $localidadService;

    public function __construct(JuntaService $juntaService, LocalidadService $localidadService)
    {
        $this->juntaService = $juntaService;
        $this->localidadService = $localidadService;
        
        // Middlewares de permisos
        $this->middleware('permission:juntas.ver')->only(['index', 'show']);
        $this->middleware('permission:juntas.crear')->only(['create', 'store']);
        $this->middleware('permission:juntas.editar')->only(['edit', 'update']);
        $this->middleware('permission:juntas.eliminar')->only(['destroy']);
    }

    /**
     * Mostrar listado de juntas
     */
    public function index()
    {
        $tiposJuntas = TipoJunta::all();
        $estadosJuntas = EstadoJunta::all();
        $ciudades = Ciudad::orderBy('nombre_ciudad')->get();
        
        // Indicadores
        $stats = [
            'total' => Junta::count(),
            'activas' => Junta::where('id_estado_junta', 1)->count(),
            'inactivas' => Junta::where('id_estado_junta', '!=', 1)->count(),
            'nuevas' => Junta::whereMonth('created_at', now()->month)->count()
        ];
        
        return view('juntas.index', compact('tiposJuntas', 'estadosJuntas', 'ciudades', 'stats'));
    }

    /**
     * Mostrar formulario para crear junta
     */
    public function create()
    {
        $tiposJuntas = TipoJunta::all();
        $estadosJuntas = EstadoJunta::all();
        $ciudades = Ciudad::orderBy('nombre_ciudad')->get();
        
        return view('juntas.create', compact('tiposJuntas', 'estadosJuntas', 'ciudades'));
    }

    /**
     * Mostrar una junta específica
     */
    public function show($id)
    {
        $junta = $this->juntaService->obtenerPorId($id);
        
        if (!$junta) {
            return redirect()->route('juntas.index')
                ->with('error', 'Junta no encontrada');
        }
        
        return view('juntas.show', compact('junta'));
    }

    /**
     * Mostrar formulario de edición
     */
    public function edit($id)
    {
        $junta = $this->juntaService->obtenerPorId($id);
        
        if (!$junta) {
            return redirect()->route('juntas.index')
                ->with('error', 'Junta no encontrada');
        }
        
        $tiposJuntas = TipoJunta::all();
        $estadosJuntas = EstadoJunta::all();
        $ciudades = Ciudad::orderBy('nombre_ciudad')->get();
        
        return view('juntas.edit', compact('junta', 'tiposJuntas', 'estadosJuntas', 'ciudades'));
    }

    /**
     * Exportar a Excel
     */
    public function exportExcel(Request $request)
    {
        // Esta funcionalidad se implementará en el siguiente paso
        return response()->json(['message' => 'Funcionalidad de exportación en desarrollo']);
    }

    /**
     * Exportar a PDF
     */
    public function exportPdf(Request $request)
    {
        // Esta funcionalidad se implementará en el siguiente paso
        return response()->json(['message' => 'Funcionalidad de exportación en desarrollo']);
    }
}
