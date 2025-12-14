<?php

namespace App\Exports;

use App\Models\Junta;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class JuntasExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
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
        $query = Junta::with([
            'tipoJunta:id,name',
            'estado:id,name',
            'ciudad:id_ciudad,nombre_ciudad',
            'localidad:id,name',
            'comuna:id,nombre',
            'barrio:id,nombre'
        ]);

        // Aplicar filtros
        if (!empty($this->filtros['search'])) {
            $query->buscar($this->filtros['search']);
        }

        if (!empty($this->filtros['id_tipo_junta'])) {
            $query->porTipo($this->filtros['id_tipo_junta']);
        }

        if (!empty($this->filtros['id_estado_junta'])) {
            $query->porEstado($this->filtros['id_estado_junta']);
        }

        if (!empty($this->filtros['id_ciudad'])) {
            $query->porCiudad($this->filtros['id_ciudad']);
        }

        if (!empty($this->filtros['id_localidad'])) {
            $query->porLocalidad($this->filtros['id_localidad']);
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
            'Tipo de Junta',
            'Dirección',
            'Ciudad',
            'Comuna',
            'Barrio',
            'Localidad',
            'Estado',
            'Latitud',
            'Longitud',
            'Fecha de Creación',
            'Última Actualización'
        ];
    }

    /**
     * Mapear los datos de cada fila
     */
    public function map($junta): array
    {
        return [
            $junta->id,
            $junta->name,
            $junta->tipoJunta->name ?? 'N/A',
            $junta->direccion,
            $junta->ciudad->nombre_ciudad ?? 'N/A',
            $junta->comuna->nombre ?? 'N/A',
            $junta->barrio->nombre ?? 'N/A',
            $junta->localidad->name ?? 'N/A',
            $junta->estado->name ?? 'N/A',
            $junta->lat ?? 'N/A',
            $junta->log ?? 'N/A',
            $junta->created_at ? $junta->created_at->format('Y-m-d H:i:s') : 'N/A',
            $junta->updated_at ? $junta->updated_at->format('Y-m-d H:i:s') : 'N/A'
        ];
    }

    /**
     * Aplicar estilos a la hoja
     */
    public function styles(Worksheet $sheet)
    {
        return [
            // Estilo para la fila de encabezados
            1 => [
                'font' => [
                    'bold' => true,
                    'size' => 12,
                    'color' => ['rgb' => 'FFFFFF']
                ],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '206BC4']
                ],
                'alignment' => [
                    'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                    'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                ],
            ],
        ];
    }
}
