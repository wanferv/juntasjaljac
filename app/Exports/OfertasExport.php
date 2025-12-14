<?php

namespace App\Exports;

use App\Models\Oferta;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class OfertasExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    protected $filtros;

    public function __construct(array $filtros = [])
    {
        $this->filtros = $filtros;
    }

    /**
     * Obtener la colección de ofertas con filtros
     */
    public function collection()
    {
        $query = Oferta::with([
            'estado:id,name',
            'entidades:id,name',
            'categorias:id,name',
            'poblacionObjetivo:id,name'
        ])
        ->withCount(['ubicaciones', 'entidades', 'categorias', 'poblacionObjetivo']);

        // Aplicar filtros
        if (!empty($this->filtros['search'])) {
            $search = $this->filtros['search'];
            $query->where(function($q) use ($search) {
                $q->where('nombre_servicio', 'LIKE', "%{$search}%")
                  ->orWhere('descripcion', 'LIKE', "%{$search}%");
            });
        }

        if (!empty($this->filtros['id_estado'])) {
            $query->where('id_estado', $this->filtros['id_estado']);
        }

        if (!empty($this->filtros['fecha_inicio'])) {
            $query->where('fecha_inicio', '>=', $this->filtros['fecha_inicio']);
        }

        if (!empty($this->filtros['fecha_fin'])) {
            $query->where('fecha_fin', '<=', $this->filtros['fecha_fin']);
        }

        if (!empty($this->filtros['departamento'])) {
            $query->whereHas('ubicaciones', function($q) {
                $q->where('id_departamento', $this->filtros['departamento']);
            });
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
            'NOMBRE DEL SERVICIO',
            'DESCRIPCIÓN',
            'ESTADO',
            'FECHA INICIO',
            'FECHA FIN',
            'CUPOS TOTALES',
            'UBICACIONES',
            'ENTIDADES',
            'CATEGORÍAS',
            'POBLACIÓN OBJETIVO',
            'COMPLETITUD',
            'FECHA CREACIÓN'
        ];
    }

    /**
     * Mapear cada fila de datos
     */
    public function map($oferta): array
    {
        // Obtener nombres de relaciones
        $categorias = $oferta->categorias->pluck('name')->join(', ');
        $poblaciones = $oferta->poblacionObjetivo->pluck('name')->join(', ');
        $entidades = $oferta->entidades->pluck('name')->join(', ');
        
        // Calcular completitud
        $completitud = [];
        if ($oferta->poblacion_objetivo_count > 0) $completitud[] = 'Población';
        if ($oferta->ubicaciones_count > 0) $completitud[] = 'Ubicación';
        if ($oferta->categorias_count > 0) $completitud[] = 'Categorías';
        if ($oferta->entidades_count > 0) $completitud[] = 'Entidades';
        
        $completitudTexto = count($completitud) > 0 ? implode(', ', $completitud) : 'Ninguno';
        $completaTexto = count($completitud) === 4 ? ' ✓ COMPLETA' : '';

        return [
            $oferta->id,
            $oferta->nombre_servicio,
            substr($oferta->descripcion ?? '', 0, 100),
            $oferta->estado->name ?? 'N/A',
            $oferta->fecha_inicio ? $oferta->fecha_inicio->format('d/m/Y') : '',
            $oferta->fecha_fin ? $oferta->fecha_fin->format('d/m/Y') : '',
            $oferta->cupos ?? 0,
            $oferta->ubicaciones_count,
            $entidades ?: 'Sin entidades',
            $categorias ?: 'Sin categorías',
            $poblaciones ?: 'Sin población',
            $completitudTexto . $completaTexto,
            $oferta->created_at->format('d/m/Y H:i')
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
                'font' => ['bold' => true, 'size' => 12],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '4472C4']
                ],
                'alignment' => [
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                ],
            ],
        ];
    }
}
