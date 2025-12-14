<?php

namespace App\Exports;

use App\Models\Dignatario;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class DignatariosExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    protected $filtros;

    public function __construct(array $filtros = [])
    {
        $this->filtros = $filtros;
    }

    public function collection()
    {
        $query = Dignatario::with(['junta', 'ciudadano', 'cargo', 'periodo', 'comision']);

        if (isset($this->filtros['id_junta']) && $this->filtros['id_junta']) {
            $query->where('id_junta', $this->filtros['id_junta']);
        }

        if (isset($this->filtros['id_periodo']) && $this->filtros['id_periodo']) {
            $query->where('id_periodo', $this->filtros['id_periodo']);
        }

        if (isset($this->filtros['estado']) && $this->filtros['estado']) {
            $query->where('estado', $this->filtros['estado']);
        }
        
        if (isset($this->filtros['search']) && $this->filtros['search']) {
            $search = $this->filtros['search'];
            $query->whereHas('ciudadano', function($q) use ($search) {
                $q->where('1er_nombre', 'like', "%{$search}%")
                  ->orWhere('1er_apellido', 'like', "%{$search}%")
                  ->orWhere('numero_identificacion', 'like', "%{$search}%");
            });
        }

        return $query->get();
    }

    public function headings(): array
    {
        return [
            'Junta',
            'Ciudadano',
            'Identificación',
            'Cargo',
            'Periodo',
            'Comisión',
            'Fecha Posesión',
            'Estado',
        ];
    }

    public function map($dignatario): array
    {
        return [
            $dignatario->junta ? $dignatario->junta->name : 'N/A',
            $dignatario->ciudadano ? $dignatario->ciudadano->{'1er_nombre'} . ' ' . $dignatario->ciudadano->{'1er_apellido'} : 'N/A',
            $dignatario->ciudadano ? $dignatario->ciudadano->numero_identificacion : 'N/A',
            $dignatario->cargo ? $dignatario->cargo->nombre : 'N/A',
            $dignatario->periodo ? $dignatario->periodo->nombre : 'N/A',
            $dignatario->comision ? $dignatario->comision->nombre : 'N/A',
            $dignatario->fecha_posesion ? $dignatario->fecha_posesion->format('d/m/Y') : '',
            ucfirst($dignatario->estado),
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
