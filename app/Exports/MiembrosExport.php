<?php

namespace App\Exports;

use App\Models\Miembro;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class MiembrosExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    protected $filtros;

    public function __construct(array $filtros = [])
    {
        $this->filtros = $filtros;
    }

    /**
     * Obtener la colección de datos
     */
    public function collection()
    {
        $query = Miembro::with([
            'ciudadano',
            'junta:id,name',
            'tipoMiembro:id,name',
            'estado:id,name'
        ]);

        // Aplicar filtros
        if (!empty($this->filtros['junta_id'])) {
            $query->where('id_junta', $this->filtros['junta_id']);
        }

        if (!empty($this->filtros['estado_id'])) {
            $query->where('id_estado_miembro', $this->filtros['estado_id']);
        }

        if (!empty($this->filtros['search'])) {
            $search = $this->filtros['search'];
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

        return $query->orderBy('created_at', 'desc')->get();
    }

    /**
     * Encabezados de las columnas
     */
    public function headings(): array
    {
        return [
            'ID',
            'Número de Identificación',
            'Nombre Completo',
            'Junta',
            'Tipo de Miembro',
            'Estado',
            'Fecha de Inscripción',
            'Fecha de Creación',
            'Última Actualización'
        ];
    }

    /**
     * Mapear cada fila de datos
     */
    public function map($miembro): array
    {
        $ciudadano = $miembro->ciudadano;
        $nombreCompleto = 'N/A';
        $identificacion = 'N/A';
        
        if ($ciudadano) {
            $nombreCompleto = trim(
                ($ciudadano['1er_nombre'] ?? '') . ' ' .
                ($ciudadano['2do_nombre'] ?? '') . ' ' .
                ($ciudadano['1er_apellido'] ?? '') . ' ' .
                ($ciudadano['2do_apellido'] ?? '')
            );
            $identificacion = $ciudadano->numero_identificacion ?? 'N/A';
        }

        return [
            $miembro->id,
            $identificacion,
            $nombreCompleto,
            $miembro->junta->name ?? 'N/A',
            $miembro->tipoMiembro->name ?? 'N/A',
            $miembro->estado->name ?? 'N/A',
            $miembro->fecha_inscripcion ? date('d/m/Y', strtotime($miembro->fecha_inscripcion)) : 'N/A',
            date('d/m/Y H:i:s', strtotime($miembro->created_at)),
            date('d/m/Y H:i:s', strtotime($miembro->updated_at))
        ];
    }

    /**
     * Aplicar estilos a la hoja
     */
    public function styles(Worksheet $sheet)
    {
        return [
            // Estilo para el encabezado
            1 => [
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => 'FFFFFF'],
                    'size' => 12
                ],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '2fb344']
                ],
                'alignment' => [
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                ]
            ],
        ];
    }
}
