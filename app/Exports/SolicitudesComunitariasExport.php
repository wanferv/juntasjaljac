<?php

namespace App\Exports;

use App\Models\SolicitudComunitaria;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use Illuminate\Support\Facades\Auth;

class SolicitudesComunitariasExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    protected $filtros;

    public function __construct(array $filtros = [])
    {
        $this->filtros = $filtros;
    }

    /**
     * Obtener la colección de solicitudes con filtros
     */
    public function collection()
    {
        $query = SolicitudComunitaria::with([
            'junta',
            'ciudadano',
            'categoria',
            'estado',
            'asignado'
        ]);

        // Aplicar filtro de juntas según permisos
        $this->aplicarFiltroJuntas($query);

        // Aplicar filtros
        if (!empty($this->filtros['numero_solicitud'])) {
            $query->where('numero_solicitud', 'LIKE', "%{$this->filtros['numero_solicitud']}%");
        }

        if (!empty($this->filtros['estado_id'])) {
            $query->where('estado_id', $this->filtros['estado_id']);
        }

        if (!empty($this->filtros['categoria_id'])) {
            $query->where('categoria_id', $this->filtros['categoria_id']);
        }

        if (!empty($this->filtros['prioridad'])) {
            $query->where('prioridad', $this->filtros['prioridad']);
        }

        if (!empty($this->filtros['ciudadano'])) {
            $search = $this->filtros['ciudadano'];
            $query->whereHas('ciudadano', function($q) use ($search) {
                $q->where('numero_identificacion', 'LIKE', "%{$search}%")
                  ->orWhereRaw("CONCAT(1er_nombre, ' ', COALESCE(2do_nombre, ''), ' ', 1er_apellido, ' ', COALESCE(2do_apellido, '')) LIKE ?", ["%{$search}%"]);
            });
        }

        if (!empty($this->filtros['asignado_a'])) {
            $query->where('asignado_a', $this->filtros['asignado_a']);
        }

        if (!empty($this->filtros['fecha_desde'])) {
            $query->whereDate('fecha_solicitud', '>=', $this->filtros['fecha_desde']);
        }

        if (!empty($this->filtros['fecha_hasta'])) {
            $query->whereDate('fecha_solicitud', '<=', $this->filtros['fecha_hasta']);
        }

        // Ordenamiento
        $orderBy = $this->filtros['orderBy'] ?? 'created_at';
        $orderDir = $this->filtros['orderDir'] ?? 'desc';
        $query->orderBy($orderBy, $orderDir);

        return $query->get();
    }

    /**
     * Encabezados de las columnas
     */
    public function headings(): array
    {
        return [
            'N° Radicado',
            'Fecha Solicitud',
            'Ciudadano',
            'Identificación',
            'Categoría',
            'Asunto',
            'Estado',
            'Prioridad',
            'Asignado a',
            'Ubicación',
            'Coordenadas',
            'Calificación',
            'Fecha Creación',
            'Última Actualización'
        ];
    }

    /**
     * Mapear cada fila
     */
    public function map($solicitud): array
    {
        return [
            $solicitud->numero_solicitud,
            $solicitud->created_at->format('d/m/Y'),
            $solicitud->ciudadano ? 
                trim("{$solicitud->ciudadano->{'1er_nombre'}} {$solicitud->ciudadano->{'2do_nombre'}} {$solicitud->ciudadano->{'1er_apellido'}} {$solicitud->ciudadano->{'2do_apellido'}}") 
                : 'N/A',
            $solicitud->ciudadano ? $solicitud->ciudadano->numero_identificacion : 'N/A',
            $solicitud->categoria ? $solicitud->categoria->nombre : 'N/A',
            $solicitud->asunto,
            $solicitud->estado ? $solicitud->estado->nombre : 'N/A',
            $this->formatPrioridad($solicitud->prioridad),
            $solicitud->asignado ? $solicitud->asignado->name : 'Sin asignar',
            $solicitud->ubicacion ?? 'N/A',
            $solicitud->latitud && $solicitud->longitud ? "{$solicitud->latitud}, {$solicitud->longitud}" : 'N/A',
            $solicitud->calificacion ? $solicitud->calificacion . '/5' : 'Sin calificar',
            $solicitud->created_at->format('d/m/Y H:i'),
            $solicitud->updated_at->format('d/m/Y H:i')
        ];
    }

    /**
     * Aplicar estilos
     */
    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => [
                    'bold' => true,
                    'size' => 12,
                    'color' => ['rgb' => 'FFFFFF']
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '4472C4']
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER
                ],
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['rgb' => '000000']
                    ]
                ]
            ]
        ];
    }

    /**
     * Formatear prioridad
     */
    private function formatPrioridad($prioridad)
    {
        $prioridades = [
            'baja' => 'Baja',
            'media' => 'Media',
            'alta' => 'Alta',
            'urgente' => 'Urgente'
        ];

        return $prioridades[$prioridad] ?? $prioridad;
    }

    /**
     * Aplicar filtro de juntas según permisos del usuario autenticado
     */
    private function aplicarFiltroJuntas($query)
    {
        if (!Auth::check()) {
            return $query;
        }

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
                $query->whereIn('junta_id', $juntasIds);
            } else {
                $query->whereRaw('1 = 0');
            }

        // Usuario con viewall tipo 1: solo JAL (id_tipo_junta = 1)
        } elseif ($hasViewAll1 && !$hasViewAll2) {
            $query->whereHas('junta', function($q) {
                $q->where('id_tipo_junta', 1);
            });

        // Usuario con viewall tipo 2: solo JAC (id_tipo_junta = 2)
        } elseif (!$hasViewAll1 && $hasViewAll2) {
            $query->whereHas('junta', function($q) {
                $q->where('id_tipo_junta', 2);
            });
        }

        return $query;
    }
}
