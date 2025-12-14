<?php

namespace App\Exports;

use App\Models\EntidadOfertante;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class EntidadesOfertantesExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithColumnWidths
{
    protected $filtros;

    public function __construct(array $filtros = [])
    {
        $this->filtros = $filtros;
    }

    /**
     * Obtener colección de entidades con filtros
     */
    public function collection()
    {
        $query = EntidadOfertante::with('tipoEntidad:id,tipo');

        // Aplicar filtros
        if (!empty($this->filtros['search'])) {
            $search = $this->filtros['search'];
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('contacto', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if (!empty($this->filtros['id_tipo_entidad'])) {
            $query->where('id_tipo_entidad', $this->filtros['id_tipo_entidad']);
        }

        return $query->orderBy('name', 'asc')->get();
    }

    /**
     * Encabezados de las columnas
     */
    public function headings(): array
    {
        return [
            'ID',
            'Nombre',
            'Tipo de Entidad',
            'Contacto',
            'Teléfono',
            'Email',
            'Dirección',
            'Fecha de Creación'
        ];
    }

    /**
     * Mapeo de datos
     */
    public function map($entidad): array
    {
        return [
            $entidad->id,
            $entidad->name,
            $entidad->tipoEntidad->tipo ?? 'N/A',
            $entidad->contacto ?? '-',
            $entidad->telefono ?? '-',
            $entidad->email ?? '-',
            $entidad->direccion ?? '-',
            $entidad->created_at ? $entidad->created_at->format('d/m/Y H:i') : '-'
        ];
    }

    /**
     * Estilos de la hoja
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
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '667eea']
                ],
                'alignment' => [
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                ]
            ],
        ];
    }

    /**
     * Anchos de columnas
     */
    public function columnWidths(): array
    {
        return [
            'A' => 8,   // ID
            'B' => 35,  // Nombre
            'C' => 25,  // Tipo
            'D' => 25,  // Contacto
            'E' => 18,  // Teléfono
            'F' => 30,  // Email
            'G' => 40,  // Dirección
            'H' => 20,  // Fecha
        ];
    }
}
