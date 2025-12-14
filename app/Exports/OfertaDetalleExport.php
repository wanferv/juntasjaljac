<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use Illuminate\Support\Collection;

class OfertaDetalleExport implements FromCollection, WithHeadings, WithStyles, WithEvents, ShouldAutoSize
{
    protected $oferta;
    protected $postulaciones;
    protected $asignaciones;
    protected $currentRow = 1;

    public function __construct($oferta, $postulaciones, $asignaciones)
    {
        $this->oferta = $oferta;
        $this->postulaciones = $postulaciones;
        $this->asignaciones = $asignaciones;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        $data = new Collection();
        
        // SECCIÓN 1: INFORMACIÓN DE LA OFERTA
        $data->push(['']); // Fila vacía inicial
        $data->push(['INFORMACIÓN DE LA OFERTA']);
        $data->push(['']); // Separador
        
        // Calcular cupos asignados reales
        $cuposAsignados = $this->asignaciones->count();
        
        $data->push(['ID de la Oferta:', $this->oferta->id]);
        $data->push(['Nombre:', $this->oferta->nombre_servicio]);
        $data->push(['Descripción:', $this->oferta->descripcion ?? 'N/A']);
        $data->push(['Estado:', $this->oferta->estado->name ?? 'N/A']);
        $data->push(['Cupos Totales:', $this->oferta->cupos_totales ?? $this->oferta->cupos ?? 0]);
        $data->push(['Cupos Asignados:', $cuposAsignados]);
        $data->push(['Cupos Disponibles:', ($this->oferta->cupos_totales ?? $this->oferta->cupos ?? 0) - $cuposAsignados]);
        $data->push(['Fecha Inicio:', $this->oferta->fecha_inicio ? \Carbon\Carbon::parse($this->oferta->fecha_inicio)->format('d/m/Y') : 'N/A']);
        $data->push(['Fecha Fin:', $this->oferta->fecha_fin ? \Carbon\Carbon::parse($this->oferta->fecha_fin)->format('d/m/Y') : 'N/A']);
        $data->push(['Ubicación:', $this->oferta->ubicacion ?? 'N/A']);
        
        // Entidades ofertantes
        if ($this->oferta->entidades && $this->oferta->entidades->isNotEmpty()) {
            $entidades = $this->oferta->entidades->pluck('name')->join(', ');
            $data->push(['Entidades Ofertantes:', $entidades]);
        } else {
            $data->push(['Entidades Ofertantes:', 'Sin entidades']);
        }
        
        $data->push(['']); // Separador
        $data->push(['']); // Separador
        
        // SECCIÓN 2: POSTULACIONES
        $data->push(['POSTULACIONES REGISTRADAS']);
        $data->push(['']); // Separador
        
        if ($this->postulaciones->isEmpty()) {
            $data->push(['No hay postulaciones registradas para esta oferta.']);
            $data->push(['']); // Separador
        } else {
            // Encabezados de postulaciones
            $data->push([
                'ID Postulación',
                'Tipo Postulante',
                'Ciudadano/Comunidad',
                'Documento',
                'Estado',
                'Fecha Postulación',
                'Observaciones'
            ]);
            
            // Datos de postulaciones
            foreach ($this->postulaciones as $postulacion) {
                $tipPostulante = '';
                $nombrePostulante = '';
                $documento = '';
                
                if ($postulacion->id_tipo_postulante == 1 && $postulacion->ciudadano) {
                    $tipPostulante = 'Ciudadano';
                    $nombrePostulante = trim(
                        ($postulacion->ciudadano->{'1er_nombre'} ?? '') . ' ' .
                        ($postulacion->ciudadano->{'2do_nombre'} ?? '') . ' ' .
                        ($postulacion->ciudadano->{'1er_apellido'} ?? '') . ' ' .
                        ($postulacion->ciudadano->{'2do_apellido'} ?? '')
                    );
                    $documento = $postulacion->ciudadano->numero_identificacion ?? '';
                } elseif ($postulacion->id_tipo_postulante == 2 && $postulacion->comunidad) {
                    $tipPostulante = 'Comunidad';
                    $nombrePostulante = $postulacion->comunidad->nombre ?? 'N/A';
                    $documento = $postulacion->comunidad->numero_identificacion ?? '';
                }
                
                $estado = '';
                switch ($postulacion->id_estado) {
                    case 1:
                        $estado = 'En Revisión';
                        break;
                    case 2:
                        $estado = 'Rechazada';
                        break;
                    case 3:
                        $estado = 'Aceptada';
                        break;
                    case 4:
                        $estado = 'Cancelada';
                        break;
                    default:
                        $estado = 'Desconocido';
                }
                
                $data->push([
                    $postulacion->id,
                    $tipPostulante,
                    $nombrePostulante,
                    $documento,
                    $estado,
                    $postulacion->fecha_postulacion ? \Carbon\Carbon::parse($postulacion->fecha_postulacion)->format('d/m/Y H:i') : 'N/A',
                    $postulacion->observaciones ?? ''
                ]);
            }
            
            $data->push(['']); // Separador
            $data->push(['Total de Postulaciones:', $this->postulaciones->count()]);
            $data->push(['Postulaciones Aceptadas:', $this->postulaciones->where('id_estado', 3)->count()]);
            $data->push(['Postulaciones en Revisión:', $this->postulaciones->where('id_estado', 1)->count()]);
            $data->push(['Postulaciones Rechazadas:', $this->postulaciones->where('id_estado', 2)->count()]);
        }
        
        $data->push(['']); // Separador
        $data->push(['']); // Separador
        
        // SECCIÓN 3: ASIGNACIONES
        $data->push(['ASIGNACIONES REALIZADAS']);
        $data->push(['']); // Separador
        
        if ($this->asignaciones->isEmpty()) {
            $data->push(['No hay asignaciones registradas para esta oferta.']);
        } else {
            // Encabezados de asignaciones
            $data->push([
                'ID Asignación',
                'Ciudadano/Comunidad',
                'Documento',
                'Estado Asignación',
                'Fecha Asignación',
                'Fecha Inicio Beneficio',
                'Fecha Fin Beneficio',
                'Observaciones'
            ]);
            
            // Datos de asignaciones
            foreach ($this->asignaciones as $asignacion) {
                $nombreAsignado = '';
                $documento = '';
                
                if ($asignacion->postulacion) {
                    if ($asignacion->postulacion->ciudadano) {
                        $nombreAsignado = trim(
                            ($asignacion->postulacion->ciudadano->{'1er_nombre'} ?? '') . ' ' .
                            ($asignacion->postulacion->ciudadano->{'2do_nombre'} ?? '') . ' ' .
                            ($asignacion->postulacion->ciudadano->{'1er_apellido'} ?? '') . ' ' .
                            ($asignacion->postulacion->ciudadano->{'2do_apellido'} ?? '')
                        );
                        $documento = $asignacion->postulacion->ciudadano->numero_identificacion ?? '';
                    } elseif ($asignacion->postulacion->comunidad) {
                        $nombreAsignado = $asignacion->postulacion->comunidad->nombre ?? 'N/A';
                        $documento = $asignacion->postulacion->comunidad->numero_identificacion ?? '';
                    }
                }
                
                $estadoAsignacion = $asignacion->estadoAsignacion->name ?? 'N/A';
                
                $data->push([
                    $asignacion->id,
                    $nombreAsignado,
                    $documento,
                    $estadoAsignacion,
                    $asignacion->fecha_asignacion ? \Carbon\Carbon::parse($asignacion->fecha_asignacion)->format('d/m/Y H:i') : 'N/A',
                    $asignacion->fecha_inicio_beneficio ? \Carbon\Carbon::parse($asignacion->fecha_inicio_beneficio)->format('d/m/Y') : 'N/A',
                    $asignacion->fecha_fin_beneficio ? \Carbon\Carbon::parse($asignacion->fecha_fin_beneficio)->format('d/m/Y') : 'N/A',
                    $asignacion->observaciones ?? ''
                ]);
            }
            
            $data->push(['']); // Separador
            $data->push(['Total de Asignaciones:', $this->asignaciones->count()]);
            $data->push(['Asignaciones Activas:', $this->asignaciones->where('estado', 1)->count()]);
            $data->push(['Asignaciones Completadas:', $this->asignaciones->where('estado', 2)->count()]);
            $data->push(['Asignaciones Canceladas:', $this->asignaciones->where('estado', 3)->count()]);
        }
        
        return $data;
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return []; // No usamos headings tradicionales porque tenemos estructura personalizada
    }

    /**
     * @param Worksheet $sheet
     * @return array
     */
    public function styles(Worksheet $sheet)
    {
        return [
            // Estilos generales
            'A:Z' => [
                'font' => [
                    'name' => 'Arial',
                    'size' => 10,
                ],
            ],
        ];
    }

    /**
     * @return array
     */
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $highestRow = $sheet->getHighestRow();
                $highestColumn = $sheet->getHighestColumn();
                
                // Aplicar estilos a títulos de sección
                $this->styleSectionTitle($sheet, 2, '4A90E2'); // INFORMACIÓN DE LA OFERTA
                
                // Buscar y aplicar estilos a "POSTULACIONES REGISTRADAS"
                for ($row = 1; $row <= $highestRow; $row++) {
                    $cellValue = $sheet->getCell('A' . $row)->getValue();
                    
                    if ($cellValue === 'POSTULACIONES REGISTRADAS') {
                        $this->styleSectionTitle($sheet, $row, '28a745');
                        
                        // Estilo para encabezados de tabla de postulaciones (2 filas después)
                        if ($row + 2 <= $highestRow) {
                            $nextValue = $sheet->getCell('A' . ($row + 2))->getValue();
                            if ($nextValue !== 'No hay postulaciones registradas para esta oferta.') {
                                $this->styleTableHeader($sheet, $row + 2);
                            }
                        }
                    }
                    
                    if ($cellValue === 'ASIGNACIONES REALIZADAS') {
                        $this->styleSectionTitle($sheet, $row, 'ffc107');
                        
                        // Estilo para encabezados de tabla de asignaciones (2 filas después)
                        if ($row + 2 <= $highestRow) {
                            $nextValue = $sheet->getCell('A' . ($row + 2))->getValue();
                            if ($nextValue !== 'No hay asignaciones registradas para esta oferta.') {
                                $this->styleTableHeader($sheet, $row + 2);
                            }
                        }
                    }
                }
                
                // Aplicar bordes a toda la hoja
                $sheet->getStyle('A1:' . $highestColumn . $highestRow)->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN,
                            'color' => ['argb' => 'FFE0E0E0'],
                        ],
                    ],
                ]);
                
                // Auto-ajustar columnas
                foreach (range('A', $highestColumn) as $col) {
                    $sheet->getColumnDimension($col)->setAutoSize(true);
                }
            },
        ];
    }

    /**
     * Aplicar estilo a título de sección
     */
    private function styleSectionTitle(Worksheet $sheet, int $row, string $color)
    {
        $sheet->getStyle('A' . $row)->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 14,
                'color' => ['argb' => 'FFFFFFFF'],
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['argb' => 'FF' . $color],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_LEFT,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);
        
        $sheet->getRowDimension($row)->setRowHeight(25);
    }

    /**
     * Aplicar estilo a encabezados de tabla
     */
    private function styleTableHeader(Worksheet $sheet, int $row)
    {
        $highestColumn = $sheet->getHighestColumn();
        
        $sheet->getStyle('A' . $row . ':' . $highestColumn . $row)->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 11,
                'color' => ['argb' => 'FFFFFFFF'],
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['argb' => 'FF495057'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);
        
        $sheet->getRowDimension($row)->setRowHeight(20);
    }
}
