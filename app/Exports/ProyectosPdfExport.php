<?php

namespace App\Exports;

use App\Models\ProyectoComunitario;
use Barryvdh\DomPDF\Facade\Pdf;

class ProyectosPdfExport
{
    protected $filters;
    protected $juntasIds;

    public function __construct($filters = [], $juntasIds = null)
    {
        $this->filters = $filters;
        $this->juntasIds = $juntasIds;
    }

    public function generate()
    {
        $query = ProyectoComunitario::with([
            'junta:id,name,id_tipo_junta',
            'comunidad:id,name',
            'categorias:id,nombre,color',
            'creador:id,name',
            'hitos',
            'documentos'
        ]);

        // Aplicar filtros (mismo que Excel)
        if ($this->juntasIds !== null) {
            $query->whereIn('id_junta', $this->juntasIds);
        }

        if (!empty($this->filters['estado'])) {
            $query->where('estado', $this->filters['estado']);
        }

        if (!empty($this->filters['id_junta'])) {
            $query->where('id_junta', $this->filters['id_junta']);
        }

        if (!empty($this->filters['prioridad'])) {
            $query->where('prioridad', $this->filters['prioridad']);
        }

        if (!empty($this->filters['search'])) {
            $query->buscar($this->filters['search']);
        }

        $proyectos = $query->orderBy('created_at', 'desc')->get();

        // Estadísticas generales
        $estadisticas = [
            'total' => $proyectos->count(),
            'en_ejecucion' => $proyectos->where('estado', 'en_ejecucion')->count(),
            'completados' => $proyectos->where('estado', 'completado')->count(),
            'planificacion' => $proyectos->where('estado', 'planificacion')->count(),
            'presupuesto_total' => $proyectos->sum('presupuesto_estimado'),
            'presupuesto_ejecutado' => $proyectos->sum('presupuesto_ejecutado'),
            'avance_promedio' => $proyectos->avg('porcentaje_avance') ?? 0
        ];

        $pdf = Pdf::loadView('proyectos.exports.pdf', compact('proyectos', 'estadisticas'));
        
        $pdf->setPaper('letter', 'portrait');
        
        return $pdf;
    }
}
