<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ciudadano;
use App\Models\Junta;
use App\Models\SolicitudComunitaria;
use App\Models\SolicitudEstado;
use App\Models\TipoJunta;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. KPIs Generales
        $totalCiudadanos = Ciudadano::count();
        $totalJuntas = Junta::count();
        $totalSolicitudes = SolicitudComunitaria::count();
        
        // Solicitudes pendientes (estados no finales)
        $solicitudesPendientes = SolicitudComunitaria::whereHas('estado', function($q) {
            $q->where('es_final', false);
        })->count();

        // 2. Juntas por Tipo
        $juntasPorTipo = Junta::select('gj_ju_tipos_juntas.name as tipo', DB::raw('count(*) as total'))
            ->join('gj_ju_tipos_juntas', 'gj_ju_juntas.id_tipo_junta', '=', 'gj_ju_tipos_juntas.id')
            ->groupBy('gj_ju_tipos_juntas.name')
            ->get();

        // 3. Solicitudes por Estado
        $solicitudesPorEstado = SolicitudComunitaria::select('gup_sc_estados.nombre as estado', 'gup_sc_estados.color', DB::raw('count(*) as total'))
            ->join('gup_sc_estados', 'gup_sc_solicitudes.estado_id', '=', 'gup_sc_estados.id')
            ->groupBy('gup_sc_estados.nombre', 'gup_sc_estados.color')
            ->get();

        // 4. Juntas por Comuna (Top 10)
        $juntasPorComuna = Junta::select('gen_comunas.nombre as comuna', DB::raw('count(*) as total'))
            ->join('gen_comunas', 'gj_ju_juntas.id_comuna', '=', 'gen_comunas.id')
            ->groupBy('gen_comunas.nombre')
            ->orderByDesc('total')
            ->take(10)
            ->get();

        // 5. Últimas Solicitudes
        $ultimasSolicitudes = SolicitudComunitaria::with(['ciudadano', 'junta', 'estado'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalCiudadanos',
            'totalJuntas',
            'totalSolicitudes',
            'solicitudesPendientes',
            'juntasPorTipo',
            'solicitudesPorEstado',
            'juntasPorComuna',
            'ultimasSolicitudes'
        ));
    }
}
