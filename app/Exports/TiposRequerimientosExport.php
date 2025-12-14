<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class TiposRequerimientosExport implements FromArray, WithHeadings, WithStyles, WithColumnWidths
{
    protected $datos;

    public function __construct(array $datos)
    {
        $this->datos = $datos;
    }

    /**
     * @return array
     */
    public function array(): array
    {
        return $this->datos;
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            '#',
            'Categoría',
            'Nombre',
            'Descripción',
            'Obligatorio',
            'Permite Archivo',
            'Formato',
            'Estado'
        ];
    }

    /**
     * @param Worksheet $sheet
     * @return array
     */
    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => 'FFFFFF']
                ],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '6f42c1']
                ]
            ],
        ];
    }

    /**
     * @return array
     */
    public function columnWidths(): array
    {
        return [
            'A' => 8,
            'B' => 20,
            'C' => 30,
            'D' => 40,
            'E' => 15,
            'F' => 18,
            'G' => 20,
            'H' => 12,
        ];
    }
}
