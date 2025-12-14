<?php

namespace App\Exports;

use App\Models\Ciudadano;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class CiudadanosExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    protected $filtros;

    public function __construct(array $filtros = [])
    {
        $this->filtros = $filtros;
    }

    /**
     * Obtener la colección de ciudadanos con filtros
     */
    public function collection()
    {
        $query = Ciudadano::with([
            'tipoIdentificacion',
            'genero',
            'paisResidencia',
            'departamento',
            'ciudad',
            'barrio',
            'estadoCivil',
            'grupoEtnico',
            'discapacidad',
            'nivelEducativo',
            'ocupacion'
        ]);

        // Aplicar filtros
        if (!empty($this->filtros['search'])) {
            $search = $this->filtros['search'];
            $query->where(function($q) use ($search) {
                $q->where('numero_identificacion', 'LIKE', "%{$search}%")
                  ->orWhere('1er_nombre', 'LIKE', "%{$search}%")
                  ->orWhere('2do_nombre', 'LIKE', "%{$search}%")
                  ->orWhere('1er_apellido', 'LIKE', "%{$search}%")
                  ->orWhere('2do_apellido', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }

        if (!empty($this->filtros['tipo_identificacion_id'])) {
            $query->where('tipo_identificacion_id', $this->filtros['tipo_identificacion_id']);
        }

        if (!empty($this->filtros['identificacion'])) {
            $query->where('numero_identificacion', 'LIKE', "%{$this->filtros['identificacion']}%");
        }

        if (!empty($this->filtros['genero_id'])) {
            $query->where('genero_id', $this->filtros['genero_id']);
        }

        if (!empty($this->filtros['id_estado_civil'])) {
            $query->where('id_estado_civil', $this->filtros['id_estado_civil']);
        }

        if (!empty($this->filtros['pais_id'])) {
            $query->where('pais_residencia_id', $this->filtros['pais_id']);
        }

        if (!empty($this->filtros['departamento_id'])) {
            $query->where('id_departamento', $this->filtros['departamento_id']);
        }

        if (!empty($this->filtros['ciudad_id'])) {
            $query->where('id_ciudad_reside', $this->filtros['ciudad_id']);
        }

        if (!empty($this->filtros['id_grupo_etnico'])) {
            $query->where('id_grupo_etnico', $this->filtros['id_grupo_etnico']);
        }

        if (!empty($this->filtros['id_nivel_educativo'])) {
            $query->where('id_nivel_educativo', $this->filtros['id_nivel_educativo']);
        }

        if (isset($this->filtros['estado']) && $this->filtros['estado'] !== '') {
            // Convertir estado booleano a id_estado_ciudadano (1=Activo, 2=Inactivo)
            $estadoId = ($this->filtros['estado'] == true || $this->filtros['estado'] == '1') ? 1 : 2;
            $query->where('id_estado_ciudadano', $estadoId);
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
            'TIPO IDENTIFICACIÓN',
            'NÚMERO IDENTIFICACIÓN',
            'PRIMER NOMBRE',
            'SEGUNDO NOMBRE',
            'PRIMER APELLIDO',
            'SEGUNDO APELLIDO',
            'FECHA NACIMIENTO',
            'EDAD',
            'GÉNERO',
            'EMAIL',
            'TELÉFONO',
            'PAÍS',
            'DEPARTAMENTO',
            'CIUDAD',
            'BARRIO',
            'DIRECCIÓN',
            'ESTADO CIVIL',
            'GRUPO ÉTNICO',
            'DISCAPACIDAD',
            'NIVEL EDUCATIVO',
            'OCUPACIÓN',
            'ESTRATO',
            'ESTADO',
            'FECHA REGISTRO'
        ];
    }

    /**
     * Mapear cada fila de datos
     */
    public function map($ciudadano): array
    {
        // Calcular edad
        $edad = null;
        if ($ciudadano->fecha_nacimiento) {
            try {
                $fechaNac = new \DateTime($ciudadano->fecha_nacimiento);
                $hoy = new \DateTime();
                $edad = $hoy->diff($fechaNac)->y;
            } catch (\Exception $e) {
                $edad = null;
            }
        }

        return [
            $ciudadano->id,
            $ciudadano->tipoIdentificacion->nombre ?? 'N/A',
            $ciudadano->numero_identificacion ?? '',
            $ciudadano->{'1er_nombre'} ?? '',
            $ciudadano->{'2do_nombre'} ?? '',
            $ciudadano->{'1er_apellido'} ?? '',
            $ciudadano->{'2do_apellido'} ?? '',
            $ciudadano->fecha_nacimiento ? \Carbon\Carbon::parse($ciudadano->fecha_nacimiento)->format('Y-m-d') : '',
            $edad,
            $ciudadano->genero->nombre ?? 'N/A',
            $ciudadano->email ?? '',
            $ciudadano->numero_contacto ?? '',
            $ciudadano->paisResidencia->nombre ?? 'N/A',
            $ciudadano->departamento->nombre ?? 'N/A',
            $ciudadano->ciudad->nombre ?? 'N/A',
            $ciudadano->barrio->nombre ?? 'N/A',
            $ciudadano->direccion ?? '',
            $ciudadano->estadoCivil->estado_civil ?? 'N/A',
            $ciudadano->grupoEtnico->name ?? 'N/A',
            $ciudadano->discapacidad->name ?? '',
            $ciudadano->nivelEducativo->name ?? 'N/A',
            $ciudadano->ocupacion->nombre ?? 'N/A',
            $ciudadano->estrato ?? '',
            $ciudadano->id_estado_ciudadano == 1 ? 'Activo' : 'Inactivo',
            $ciudadano->created_at ? $ciudadano->created_at->format('Y-m-d H:i:s') : ''
        ];
    }

    /**
     * Estilos para el archivo Excel
     */
    public function styles(Worksheet $sheet)
    {
        return [
            // Estilo del encabezado
            1 => [
                'font' => ['bold' => true, 'size' => 12],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '495057']
                ],
                'font' => ['color' => ['rgb' => 'FFFFFF'], 'bold' => true]
            ],
        ];
    }
}
