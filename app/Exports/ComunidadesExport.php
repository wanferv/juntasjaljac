<?php

namespace App\Exports;

use App\Models\Comunidad;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class ComunidadesExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    protected $filters;

    public function __construct($filters = [])
    {
        $this->filters = $filters;
    }

    public function collection()
    {
        $query = Comunidad::query()
            ->with(['tipoComunidad']);

        // Aplicar filtros
        if (!empty($this->filters['search'])) {
            $search = $this->filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('nit_identificacion', 'like', "%{$search}%")
                    ->orWhere('correo_contacto', 'like', "%{$search}%");
            });
        }

        if (!empty($this->filters['id_tipo_comunidad'])) {
            $query->where('id_tipo_comunidad', $this->filters['id_tipo_comunidad']);
        }

        if (isset($this->filters['tiene_personeria_juridica']) && $this->filters['tiene_personeria_juridica'] !== '') {
            $query->where('tiene_personeria_juridica', $this->filters['tiene_personeria_juridica']);
        }

        return $query->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'NOMBRE',
            'TIPO COMUNIDAD',
            'NIT',
            'DIRECCIÓN',
            'REPRESENTANTE',
            'CORREO ELECTRÓNICO',
            'LATITUD',
            'LONGITUD',
            'TIENE PERSONERÍA JURÍDICA',
            'FECHA FUNDACIÓN',
            'LENGUA MATERNA',
            'TRADICIONES CULTURALES',
            'SITIOS DE INTERÉS CULTURAL'
        ];
    }

    public function map($comunidad): array
    {
        return [
            $comunidad->id,
            $comunidad->name ?? 'N/A',
            $comunidad->tipoComunidad->name ?? 'N/A',
            $comunidad->nit_identificacion ?? 'N/A',
            $comunidad->direccion_sede ?? 'N/A',
            $comunidad->representante ?? 'N/A',
            $comunidad->correo_contacto ?? 'N/A',
            $comunidad->latitud ?? 'N/A',
            $comunidad->longitud ?? 'N/A',
            $comunidad->tiene_personeria_juridica ? 'SÍ' : 'NO',
            $comunidad->fecha_fundacion ? $comunidad->fecha_fundacion->format('d/m/Y') : 'N/A',
            $comunidad->lengua_materna ?? 'N/A',
            $comunidad->tradiciones_culturales ?? 'N/A',
            $comunidad->sitios_interes_cultural ?? 'N/A'
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'size' => 12],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '4472C4']
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER
                ]
            ]
        ];
    }
}
