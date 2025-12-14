<?php

namespace App\Exports;

use App\Models\ProyectoComunitario;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class ProyectosExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithColumnWidths, WithTitle
{
    protected $filters;
    protected $juntasIds;

    public function __construct($filters = [], $juntasIds = null)
    {
        $this->filters = $filters;
        $this->juntasIds = $juntasIds;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        $query = ProyectoComunitario::with([
            'junta:id,name,id_tipo_junta',
            'comunidad:id,name',
            'categorias:id,nombre',
            'creador:id,name',
            'actualizador:id,name'
        ]);

        // Aplicar filtros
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

        return $query->orderBy('created_at', 'desc')->get();
    }

    /**
     * Encabezados de las columnas
     */
    public function headings(): array
    {
        return [
            'ID',
            'TÍTULO',
            'JUNTA',
            'TIPO JUNTA',
            'COMUNIDAD',
            'ESTADO',
            'PRIORIDAD',
            'CATEGORÍAS',
            'DESCRIPCIÓN',
            'OBJETIVO',
            'UBICACIÓN',
            'PRESUPUESTO ESTIMADO',
            'PRESUPUESTO EJECUTADO',
            '% PRESUPUESTO EJECUTADO',
            'FECHA INICIO',
            'FECHA FIN ESTIMADA',
            'FECHA FIN REAL',
            '% AVANCE',
            'BENEFICIARIOS ESTIMADOS',
            'BENEFICIARIOS ALCANZADOS',
            'RESPONSABLE',
            'CONTACTO RESPONSABLE',
            'VISIBLE PÚBLICO',
            'TOTAL COMENTARIOS',
            'TOTAL CALIFICACIONES',
            'CALIFICACIÓN PROMEDIO',
            'CREADO POR',
            'FECHA CREACIÓN',
            'ACTUALIZADO POR',
            'ÚLTIMA ACTUALIZACIÓN'
        ];
    }

    /**
     * Mapear los datos de cada proyecto
     */
    public function map($proyecto): array
    {
        return [
            $proyecto->id,
            $proyecto->titulo,
            $proyecto->junta->name ?? 'N/A',
            $proyecto->junta ? ($proyecto->junta->id_tipo_junta == 1 ? 'JAL' : 'JAC') : 'N/A',
            $proyecto->comunidad->name ?? 'N/A',
            ucfirst(str_replace('_', ' ', $proyecto->estado)),
            ucfirst($proyecto->prioridad),
            $proyecto->categorias->pluck('nombre')->implode(', '),
            $proyecto->descripcion,
            $proyecto->objetivo,
            $proyecto->ubicacion,
            $proyecto->presupuesto_estimado ? '$' . number_format($proyecto->presupuesto_estimado, 0, ',', '.') : 'N/A',
            $proyecto->presupuesto_ejecutado ? '$' . number_format($proyecto->presupuesto_ejecutado, 0, ',', '.') : 'N/A',
            $proyecto->presupuesto_ejecutado_porcentaje . '%',
            $proyecto->fecha_inicio ? $proyecto->fecha_inicio->format('d/m/Y') : 'N/A',
            $proyecto->fecha_fin_estimada ? $proyecto->fecha_fin_estimada->format('d/m/Y') : 'N/A',
            $proyecto->fecha_fin_real ? $proyecto->fecha_fin_real->format('d/m/Y') : 'N/A',
            $proyecto->porcentaje_avance . '%',
            $proyecto->beneficiarios_estimados ?? 'N/A',
            $proyecto->beneficiarios_alcanzados ?? 'N/A',
            $proyecto->responsable_nombre ?? 'N/A',
            $proyecto->responsable_contacto ?? 'N/A',
            $proyecto->visible_publico ? 'Sí' : 'No',
            $proyecto->total_comentarios,
            $proyecto->total_calificaciones,
            number_format($proyecto->calificacion_promedio, 2),
            $proyecto->creador->name ?? 'Sistema',
            $proyecto->created_at->format('d/m/Y H:i'),
            $proyecto->actualizador->name ?? 'N/A',
            $proyecto->updated_at->format('d/m/Y H:i')
        ];
    }

    /**
     * Estilos para el archivo Excel
     */
    public function styles(Worksheet $sheet)
    {
        return [
            // Estilo para la fila de encabezados
            1 => [
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => 'FFFFFF'],
                    'size' => 12
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '0054A6']
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER,
                    'wrapText' => true
                ]
            ],
        ];
    }

    /**
     * Ancho de las columnas
     */
    public function columnWidths(): array
    {
        return [
            'A' => 8,   // ID
            'B' => 40,  // TÍTULO
            'C' => 30,  // JUNTA
            'D' => 12,  // TIPO JUNTA
            'E' => 25,  // COMUNIDAD
            'F' => 15,  // ESTADO
            'G' => 12,  // PRIORIDAD
            'H' => 30,  // CATEGORÍAS
            'I' => 50,  // DESCRIPCIÓN
            'J' => 50,  // OBJETIVO
            'K' => 30,  // UBICACIÓN
            'L' => 18,  // PRESUPUESTO ESTIMADO
            'M' => 18,  // PRESUPUESTO EJECUTADO
            'N' => 15,  // % PRESUPUESTO
            'O' => 15,  // FECHA INICIO
            'P' => 18,  // FECHA FIN ESTIMADA
            'Q' => 15,  // FECHA FIN REAL
            'R' => 12,  // % AVANCE
            'S' => 15,  // BENEFICIARIOS ESTIMADOS
            'T' => 15,  // BENEFICIARIOS ALCANZADOS
            'U' => 25,  // RESPONSABLE
            'V' => 18,  // CONTACTO
            'W' => 12,  // VISIBLE PÚBLICO
            'X' => 15,  // COMENTARIOS
            'Y' => 15,  // CALIFICACIONES
            'Z' => 15,  // CALIFICACIÓN PROMEDIO
            'AA' => 20, // CREADO POR
            'AB' => 18, // FECHA CREACIÓN
            'AC' => 20, // ACTUALIZADO POR
            'AD' => 18  // ÚLTIMA ACTUALIZACIÓN
        ];
    }

    /**
     * Título de la hoja
     */
    public function title(): string
    {
        return 'Proyectos Comunitarios';
    }
}
