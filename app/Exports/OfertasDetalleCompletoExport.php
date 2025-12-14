<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use Illuminate\Support\Collection;

/**
 * Export de reporte detallado completo de MÚLTIPLES ofertas
 * Incluye información de ofertas, postulaciones y asignaciones
 */
class OfertasDetalleCompletoExport implements FromCollection, WithStyles, WithEvents
{
    protected $ofertas;
    protected $postulaciones;
    protected $asignaciones;

    public function __construct($ofertas, $postulaciones, $asignaciones)
    {
        $this->ofertas = $ofertas;
        $this->postulaciones = $postulaciones;
        $this->asignaciones = $asignaciones;
    }

    /**
     * Genera la estructura de datos del reporte
     */
    public function collection()
    {
        $data = new Collection();
        $currentRow = 1;

        // Título principal
        $data->push([
            'REPORTE DETALLADO COMPLETO DE OFERTAS',
            '', '', '', '', '', '', ''
        ]);
        $data->push([
            'Total de Ofertas: ' . $this->ofertas->count(),
            'Fecha: ' . now()->format('d/m/Y H:i'),
            '', '', '', '', '', ''
        ]);
        $data->push([]); // Línea vacía
        $currentRow = 3;

        // Iterar sobre cada oferta
        foreach ($this->ofertas as $index => $oferta) {
            $ofertaNum = $index + 1;
            
            // ==========================================
            // SECCIÓN 1: INFORMACIÓN DE LA OFERTA
            // ==========================================
            $data->push([
                "OFERTA #{$ofertaNum}: " . strtoupper($oferta->nombre_servicio ?? 'Sin nombre'),
                '', '', '', '', '', '', ''
            ]);
            $data->push([]); // Línea vacía

            // Calcular cupos asignados reales para esta oferta
            $postulacionesOferta = $this->postulaciones->where('id_oferta', $oferta->id);
            $asignacionesOferta = $this->asignaciones->whereIn('id_postulacion', $postulacionesOferta->pluck('id'));
            $cuposAsignados = $asignacionesOferta->count();
            
            // Datos de la oferta
            $data->push(['ID Oferta:', $oferta->id, '', '', '', '', '', '']);
            $data->push(['Nombre:', $oferta->nombre_servicio ?? 'N/A', '', '', '', '', '', '']);
            $data->push(['Estado:', $oferta->estado->name ?? 'N/A', '', '', '', '', '', '']);
            $data->push(['Fecha Inicio:', $oferta->fecha_inicio ? date('d/m/Y', strtotime($oferta->fecha_inicio)) : 'N/A', '', '', '', '', '', '']);
            $data->push(['Fecha Fin:', $oferta->fecha_fin ? date('d/m/Y', strtotime($oferta->fecha_fin)) : 'N/A', '', '', '', '', '', '']);
            $data->push(['Cupos Totales:', $oferta->cupos_totales ?? 0, '', '', '', '', '', '']);
            $data->push(['Cupos Asignados:', $cuposAsignados, '', '', '', '', '', '']);
            
            // Entidades ofertantes
            $entidades = $oferta->entidades->pluck('name')->join(', ');
            $data->push(['Entidades Ofertantes:', $entidades ?: 'Sin entidades', '', '', '', '', '', '']);
            
            $data->push([]); // Línea vacía

            // ==========================================
            // SECCIÓN 2: POSTULACIONES DE ESTA OFERTA
            // ==========================================
            $postulacionesOferta = $this->postulaciones->where('id_oferta', $oferta->id);
            
            $data->push(['POSTULACIONES DE ESTA OFERTA', '', '', '', '', '', '', '']);
            $data->push([
                'ID',
                'Tipo',
                'Ciudadano/Comunidad',
                'Identificación',
                'Estado',
                'Fecha Postulación',
                'Observaciones',
                ''
            ]);

            if ($postulacionesOferta->count() > 0) {
                foreach ($postulacionesOferta as $post) {
                    $tipo = $post->tipoPostulante->name ?? 'N/A';
                    $nombre = '';
                    $identificacion = '';

                    if ($post->id_tipo_postulante == 1) { // Ciudadano
                        $ciudadano = $post->ciudadano;
                        $nombre = trim(
                            ($ciudadano->{'1er_nombre'} ?? '') . ' ' .
                            ($ciudadano->{'2do_nombre'} ?? '') . ' ' .
                            ($ciudadano->{'1er_apellido'} ?? '') . ' ' .
                            ($ciudadano->{'2do_apellido'} ?? '')
                        );
                        $identificacion = $ciudadano->numero_identificacion ?? 'N/A';
                    } else { // Comunidad
                        $comunidad = $post->comunidad;
                        $nombre = $comunidad->nombre ?? 'N/A';
                        $identificacion = $comunidad->nit ?? 'N/A';
                    }

                    $data->push([
                        $post->id,
                        $tipo,
                        $nombre,
                        $identificacion,
                        $post->estado->name ?? 'N/A',
                        $post->fecha_postulacion ? date('d/m/Y', strtotime($post->fecha_postulacion)) : 'N/A',
                        $post->observaciones ?? '',
                        ''
                    ]);
                }

                // Estadísticas
                $data->push([]); // Línea vacía
                $data->push([
                    'TOTAL POSTULACIONES:',
                    $postulacionesOferta->count(),
                    '', '', '', '', '', ''
                ]);
            } else {
                $data->push(['Sin postulaciones registradas', '', '', '', '', '', '', '']);
            }

            $data->push([]); // Línea vacía

            // ==========================================
            // SECCIÓN 3: ASIGNACIONES DE ESTA OFERTA
            // ==========================================
            $asignacionesOferta = $this->asignaciones->whereIn('id_postulacion', $postulacionesOferta->pluck('id'));
            
            $data->push(['ASIGNACIONES DE ESTA OFERTA', '', '', '', '', '', '', '']);
            $data->push([
                'ID Asignación',
                'Beneficiario',
                'Identificación',
                'Fecha Asignación',
                'Fecha Inicio',
                'Fecha Fin',
                'Estado',
                'Observaciones'
            ]);

            if ($asignacionesOferta->count() > 0) {
                foreach ($asignacionesOferta as $asig) {
                    $postulacion = $asig->postulacion;
                    $nombre = '';
                    $identificacion = '';

                    if ($postulacion) {
                        if ($postulacion->id_tipo_postulante == 1) { // Ciudadano
                            $ciudadano = $postulacion->ciudadano;
                            $nombre = trim(
                                ($ciudadano->{'1er_nombre'} ?? '') . ' ' .
                                ($ciudadano->{'2do_nombre'} ?? '') . ' ' .
                                ($ciudadano->{'1er_apellido'} ?? '') . ' ' .
                                ($ciudadano->{'2do_apellido'} ?? '')
                            );
                            $identificacion = $ciudadano->numero_identificacion ?? 'N/A';
                        } else { // Comunidad
                            $comunidad = $postulacion->comunidad;
                            $nombre = $comunidad->nombre ?? 'N/A';
                            $identificacion = $comunidad->nit ?? 'N/A';
                        }
                    }

                    $data->push([
                        $asig->id,
                        $nombre,
                        $identificacion,
                        $asig->fecha_asignacion ? date('d/m/Y', strtotime($asig->fecha_asignacion)) : 'N/A',
                        $asig->fecha_inicio_entrega ? date('d/m/Y', strtotime($asig->fecha_inicio_entrega)) : 'N/A',
                        $asig->fecha_fin_entrega ? date('d/m/Y', strtotime($asig->fecha_fin_entrega)) : 'N/A',
                        $asig->estadoAsignacion->name ?? 'N/A',
                        $asig->observaciones ?? ''
                    ]);
                }

                // Estadísticas
                $data->push([]); // Línea vacía
                $data->push([
                    'TOTAL ASIGNACIONES:',
                    $asignacionesOferta->count(),
                    '', '', '', '', '', ''
                ]);
            } else {
                $data->push(['Sin asignaciones registradas', '', '', '', '', '', '', '']);
            }

            $data->push([]); // Línea vacía
            $data->push(['═══════════════════════════════════════════════════════════════', '', '', '', '', '', '', '']);
            $data->push([]); // Línea vacía entre ofertas
        }

        // Resumen global al final
        $data->push(['RESUMEN GLOBAL', '', '', '', '', '', '', '']);
        $data->push(['Total de Ofertas:', $this->ofertas->count(), '', '', '', '', '', '']);
        $data->push(['Total de Postulaciones:', $this->postulaciones->count(), '', '', '', '', '', '']);
        $data->push(['Total de Asignaciones:', $this->asignaciones->count(), '', '', '', '', '', '']);

        return $data;
    }

    /**
     * Estilos generales
     */
    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'size' => 16, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '4A90E2']],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]
            ],
        ];
    }

    /**
     * Eventos para aplicar estilos dinámicos
     */
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                
                // Auto-ajustar ancho de columnas
                foreach(range('A','H') as $col) {
                    $sheet->getColumnDimension($col)->setAutoSize(true);
                }

                // Aplicar fuente Arial 10pt a todo el documento
                $sheet->getParent()->getDefaultStyle()->getFont()->setName('Arial')->setSize(10);

                // Aplicar bordes a toda la hoja de datos
                $highestRow = $sheet->getHighestRow();
                $sheet->getStyle("A1:H{$highestRow}")->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => Border::BORDER_THIN,
                            'color' => ['rgb' => 'CCCCCC']
                        ]
                    ]
                ]);
            },
        ];
    }
}
