<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Informe de Asignaciones</title>
    <style>
        @page {
            margin: 15mm 10mm;
        }
        body {
            font-family: Arial, sans-serif;
            font-size: 9pt;
            line-height: 1.3;
            color: #000;
        }
        .header {
            text-align: center;
            margin-bottom: 15px;
            border-bottom: 2px solid #206bc4;
            padding-bottom: 10px;
        }
        .header h1 {
            margin: 0;
            font-size: 14pt;
            color: #206bc4;
            text-transform: uppercase;
        }
        .header p {
            margin: 3px 0;
            font-size: 8pt;
            color: #666;
        }
        .asignacion-card {
            border: 2px solid #206bc4;
            margin-bottom: 20px;
            page-break-inside: avoid;
        }
        .card-header {
            background-color: #206bc4;
            color: white;
            padding: 8px 10px;
            font-weight: bold;
            font-size: 11pt;
        }
        .card-body {
            padding: 10px;
        }
        .info-section {
            margin-bottom: 8px;
        }
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 5px;
        }
        .info-table td {
            padding: 4px 6px;
            border: 1px solid #ddd;
            font-size: 9pt;
        }
        .info-table td.label {
            background-color: #f5f5f5;
            font-weight: bold;
            width: 25%;
            text-transform: uppercase;
            font-size: 8pt;
        }
        .info-table td.value {
            width: 25%;
        }
        .section-title {
            background-color: #e0e0e0;
            padding: 5px 8px;
            font-weight: bold;
            margin-top: 10px;
            margin-bottom: 5px;
            text-transform: uppercase;
            font-size: 9pt;
        }
        .seguimiento-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 5px;
            font-size: 8pt;
        }
        .seguimiento-table th {
            background-color: #f5f5f5;
            border: 1px solid #999;
            padding: 4px;
            text-align: left;
            font-weight: bold;
            font-size: 8pt;
        }
        .seguimiento-table td {
            border: 1px solid #ddd;
            padding: 4px;
            vertical-align: top;
        }
        .seguimiento-row {
            background-color: white;
        }
        .seguimiento-row:nth-child(even) {
            background-color: #fafafa;
        }
        .no-data {
            font-style: italic;
            color: #999;
            padding: 10px;
            text-align: center;
        }
        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 8pt;
            font-weight: bold;
        }
        .badge-success {
            background-color: #4caf50;
            color: white;
        }
        .badge-warning {
            background-color: #ff9800;
            color: white;
        }
        .badge-info {
            background-color: #2196f3;
            color: white;
        }
        .badge-danger {
            background-color: #f44336;
            color: white;
        }
        .footer {
            position: fixed;
            bottom: 0;
            width: 100%;
            text-align: center;
            font-size: 7pt;
            color: #999;
            border-top: 1px solid #ddd;
            padding-top: 5px;
        }
    </style>
</head>
<body>
    <!-- Encabezado del documento -->
    <div class="header">
        <h1>Informe de Asignaciones y Seguimientos</h1>
        <p>Generado el {{ date('d/m/Y') }} a las {{ date('H:i') }}</p>
        <p>Total de registros: {{ $asignaciones->count() }}</p>
        
        @php
            // Verificar si todas las asignaciones son de la misma oferta
            $ofertaUnica = null;
            if ($asignaciones->count() > 0) {
                $primeraOferta = $asignaciones->first()->oferta;
                $todasIguales = $asignaciones->every(function($asig) use ($primeraOferta) {
                    return $asig->oferta && $asig->oferta->id === $primeraOferta->id;
                });
                
                if ($todasIguales) {
                    $ofertaUnica = $primeraOferta;
                }
            }
        @endphp
        
        @if($ofertaUnica)
            @php
                $categorias = $ofertaUnica->categorias ?? collect();
                $entidades = $ofertaUnica->entidades ?? collect();
            @endphp
            <div style="margin-top: 10px; padding: 10px; background-color: #f5f5f5; border: 1px solid #206bc4; border-radius: 4px;">
                <p style="margin: 0 0 8px 0; font-weight: bold; color: #206bc4; font-size: 10pt; text-transform: uppercase;">Información de la Oferta</p>
                <table style="width: 100%; font-size: 9pt; border-collapse: collapse;">
                    <tr>
                        <td style="width: 20%; font-weight: bold; padding: 3px 0;">Oferta:</td>
                        <td style="width: 80%; padding: 3px 0;">{{ $ofertaUnica->nombre_servicio ?? 'N/A' }}</td>
                    </tr>
                    @if($ofertaUnica->descripcion)
                    <tr>
                        <td style="font-weight: bold; padding: 3px 0; vertical-align: top;">Descripción:</td>
                        <td style="padding: 3px 0;">{{ $ofertaUnica->descripcion }}</td>
                    </tr>
                    @endif
                    <tr>
                        <td style="font-weight: bold; padding: 3px 0;">Categoría(s):</td>
                        <td style="padding: 3px 0;">{{ $categorias->pluck('name')->join(', ') ?: 'N/A' }}</td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold; padding: 3px 0;">Entidad(es):</td>
                        <td style="padding: 3px 0;">{{ $entidades->pluck('name')->join(', ') ?: 'N/A' }}</td>
                    </tr>
                    @if($ofertaUnica->fecha_inicio || $ofertaUnica->fecha_fin)
                    <tr>
                        <td style="font-weight: bold; padding: 3px 0;">Vigencia:</td>
                        <td style="padding: 3px 0;">
                            Desde {{ $ofertaUnica->fecha_inicio ? date('d/m/Y', strtotime($ofertaUnica->fecha_inicio)) : 'N/A' }}
                            hasta {{ $ofertaUnica->fecha_fin ? date('d/m/Y', strtotime($ofertaUnica->fecha_fin)) : 'N/A' }}
                        </td>
                    </tr>
                    @endif
                    @if($ofertaUnica->cupos)
                    <tr>
                        <td style="font-weight: bold; padding: 3px 0;">Cupos:</td>
                        <td style="padding: 3px 0;">{{ number_format($ofertaUnica->cupos) }}</td>
                    </tr>
                    @endif
                </table>
            </div>
        @endif
    </div>

    <!-- Recorrer asignaciones -->
    @foreach($asignaciones as $asignacion)
        @php
            // Datos del beneficiario
            $beneficiario = '';
            $identificacion = '';
            $tipo = '';

            if ($asignacion->ciudadano) {
                $beneficiario = trim(
                    ($asignacion->ciudadano->{'1er_nombre'} ?? '') . ' ' .
                    ($asignacion->ciudadano->{'2do_nombre'} ?? '') . ' ' .
                    ($asignacion->ciudadano->{'1er_apellido'} ?? '') . ' ' .
                    ($asignacion->ciudadano->{'2do_apellido'} ?? '')
                );
                $identificacion = $asignacion->ciudadano->numero_identificacion ?? 'N/A';
                $tipo = 'Ciudadano';
            } elseif ($asignacion->comunidad) {
                $beneficiario = $asignacion->comunidad->name ?? 'N/A';
                $identificacion = $asignacion->comunidad->nit_identificacion ?? 'N/A';
                $tipo = 'Comunidad';
            }

            // Datos de la oferta
            $ofertaNombre = $asignacion->oferta->nombre_servicio ?? 'N/A';
            $categorias = $asignacion->oferta->categorias ?? collect();
            $ofertaCategoria = $categorias->pluck('name')->join(', ') ?: 'N/A';
            $ofertaEntidad = $asignacion->oferta->entidades->first()->name ?? 'N/A';

            // Estado con badge
            $estadoNombre = $asignacion->estadoAsignacion->name ?? 'N/A';
            $estadoClass = 'badge-info';
            if (stripos($estadoNombre, 'completada') !== false) $estadoClass = 'badge-success';
            elseif (stripos($estadoNombre, 'proceso') !== false) $estadoClass = 'badge-warning';
            elseif (stripos($estadoNombre, 'cancelada') !== false || stripos($estadoNombre, 'rechazada') !== false) $estadoClass = 'badge-danger';

            $seguimientos = $asignacion->seguimientos->sortBy('fecha_seguimiento');
        @endphp

        <div class="asignacion-card">
            <div class="card-header">
                ASIGNACIÓN #{{ $asignacion->id }} - {{ $beneficiario }}
            </div>
            <div class="card-body">
                <div class="info-section">
                    <table class="info-table">
                        <tr>
                            <td class="label">Tipo Beneficiario:</td>
                            <td class="value">{{ $tipo }}</td>
                            <td class="label">Identificación:</td>
                            <td class="value">{{ $identificacion }}</td>
                        </tr>
                        <tr>
                            <td class="label">Oferta:</td>
                            <td class="value" colspan="3">{{ $ofertaNombre }}</td>
                        </tr>
                        <tr>
                            <td class="label">Categoría:</td>
                            <td class="value">{{ $ofertaCategoria }}</td>
                            <td class="label">Entidad:</td>
                            <td class="value">{{ $ofertaEntidad }}</td>
                        </tr>
                        <tr>
                            <td class="label">Fecha Asignación:</td>
                            <td class="value">{{ $asignacion->fecha_asignacion ? date('d/m/Y', strtotime($asignacion->fecha_asignacion)) : 'N/A' }}</td>
                            <td class="label">Monto Asignado:</td>
                            <td class="value">${{ number_format($asignacion->monto_asignado ?? 0, 2, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td class="label">Estado:</td>
                            <td class="value"><span class="badge {{ $estadoClass }}">{{ $estadoNombre }}</span></td>
                            <td class="label">Asignado Por:</td>
                            <td class="value">{{ $asignacion->asignadoPor->name ?? 'N/A' }}</td>
                        </tr>
                        @if($asignacion->observaciones)
                        <tr>
                            <td class="label">Observaciones:</td>
                            <td class="value" colspan="3">{{ $asignacion->observaciones }}</td>
                        </tr>
                        @endif
                    </table>
                </div>

                <!-- Seguimientos -->
                @if($seguimientos->count() > 0)
                    <div class="section-title">
                        Historial de Seguimientos ({{ $seguimientos->count() }} registros)
                    </div>
                    <table class="seguimiento-table">
                        <thead>
                            <tr>
                                <th style="width: 5%;">#</th>
                                <th style="width: 12%;">Fecha</th>
                                <th style="width: 15%;">Tipo</th>
                                <th style="width: 8%;">Avance</th>
                                <th style="width: 30%;">Descripción</th>
                                <th style="width: 15%;">Observaciones</th>
                                <th style="width: 15%;">Registrado Por</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($seguimientos as $index => $seg)
                            <tr class="seguimiento-row">
                                <td style="text-align: center;">{{ $index + 1 }}</td>
                                <td>{{ $seg->fecha_seguimiento ? date('d/m/Y', strtotime($seg->fecha_seguimiento)) : 'N/A' }}</td>
                                <td>{{ $seg->tipo_seguimiento ?? 'N/A' }}</td>
                                <td style="text-align: center;"><strong>{{ $seg->porcentaje_avance ?? 0 }}%</strong></td>
                                <td>{{ $seg->descripcion ?? '' }}</td>
                                <td>{{ $seg->observaciones ?? '' }}</td>
                                <td>{{ $seg->usuario->name ?? 'N/A' }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div class="section-title">Seguimientos</div>
                    <div class="no-data">No hay seguimientos registrados para esta asignación</div>
                @endif
            </div>
        </div>
    @endforeach

    <div class="footer">
        Sistema de Gestión Poblacional - Reporte generado automáticamente
    </div>
</body>
</html>
