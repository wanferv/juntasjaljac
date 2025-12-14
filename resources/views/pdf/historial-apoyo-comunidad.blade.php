<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historial de Apoyos - {{ $comunidad['nombre'] }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Arial', 'Helvetica', sans-serif;
            font-size: 11px;
            color: #333;
            line-height: 1.4;
        }
        
        .page {
            padding: 20px;
        }
        
        /* Header con borde */
        .header {
            border: 2px solid #525c6b;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
            background: linear-gradient(to bottom, #f8f9fa 0%, #ffffff 100%);
        }
        
        .header-title {
            text-align: center;
            color: #525c6b;
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .header-subtitle {
            text-align: center;
            color: #666;
            font-size: 10px;
            margin-bottom: 12px;
        }
        
        /* Información de la comunidad en tabla con bordes */
        .info-section {
            border: 1.5px solid #dee2e6;
            border-radius: 6px;
            padding: 12px;
            margin-bottom: 15px;
            background-color: #f8f9fa;
        }
        
        .section-title {
            font-size: 13px;
            font-weight: bold;
            color: #495057;
            margin-bottom: 10px;
            padding-bottom: 5px;
            border-bottom: 2px solid #525c6b;
        }
        
        .info-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .info-table td {
            padding: 6px 8px;
            border: 1px solid #dee2e6;
        }
        
        .info-table td.label {
            background-color: #e9ecef;
            font-weight: bold;
            width: 30%;
            color: #495057;
        }
        
        .info-table td.value {
            background-color: #ffffff;
            color: #333;
        }
        
        /* Estadísticas en recuadros */
        .estadisticas-container {
            display: table;
            width: 100%;
            margin-bottom: 15px;
            border-spacing: 8px;
        }
        
        .estadistica-box {
            display: table-cell;
            width: 20%;
            border: 1.5px solid #dee2e6;
            border-radius: 6px;
            padding: 10px;
            text-align: center;
            background-color: #ffffff;
        }
        
        .estadistica-label {
            font-size: 9px;
            color: #6c757d;
            margin-bottom: 4px;
            text-transform: uppercase;
            font-weight: bold;
        }
        
        .estadistica-value {
            font-size: 16px;
            font-weight: bold;
            color: #525c6b;
        }
        
        .estadistica-monto {
            color: #28a745;
        }
        
        /* Tabla de asignaciones con bordes completos */
        .asignaciones-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
            border: 1.5px solid #495057;
        }
        
        .asignaciones-table thead {
            background-color: #495057;
            color: white;
        }
        
        .asignaciones-table th {
            padding: 8px 6px;
            text-align: left;
            font-size: 10px;
            font-weight: bold;
            border: 1px solid #343a40;
            text-transform: uppercase;
        }
        
        .asignaciones-table tbody tr {
            border: 1px solid #dee2e6;
        }
        
        .asignaciones-table tbody tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        
        .asignaciones-table tbody tr:nth-child(odd) {
            background-color: #ffffff;
        }
        
        .asignaciones-table td {
            padding: 7px 6px;
            border: 1px solid #dee2e6;
            font-size: 9px;
        }
        
        /* Estados con badges */
        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 8px;
            font-weight: bold;
            text-transform: uppercase;
            color: white;
        }
        
        .badge-success {
            background-color: #28a745;
        }
        
        .badge-warning {
            background-color: #ffc107;
            color: #333;
        }
        
        .badge-danger {
            background-color: #dc3545;
        }
        
        .badge-info {
            background-color: #17a2b8;
        }
        
        .badge-secondary {
            background-color: #6c757d;
        }
        
        /* Footer con línea */
        .footer {
            position: fixed;
            bottom: 15px;
            left: 20px;
            right: 20px;
            border-top: 2px solid #525c6b;
            padding-top: 8px;
            text-align: center;
            font-size: 8px;
            color: #6c757d;
        }
        
        /* Mensaje cuando no hay datos */
        .no-data {
            text-align: center;
            padding: 30px;
            border: 1.5px dashed #dee2e6;
            border-radius: 6px;
            color: #6c757d;
            font-style: italic;
        }
        
        .text-center {
            text-align: center;
        }
        
        .text-right {
            text-align: right;
        }
        
        .font-bold {
            font-weight: bold;
        }
        
        .page-break {
            page-break-after: always;
        }
    </style>
</head>
<body>
    <div class="page">
        <!-- Header -->
        <div class="header">
            <div class="header-title">
                Historial de Apoyos Recibidos - Comunidad
            </div>
            <div class="header-subtitle">
                Sistema de Gestión Poblacional - Reporte Generado el {{ $fecha_generacion }}
            </div>
        </div>
        
        <!-- Información de la Comunidad -->
        <div class="info-section">
            <div class="section-title">
                <i class="fas fa-users"></i> Información de la Comunidad
            </div>
            <table class="info-table">
                <tr>
                    <td class="label">Nombre de la Comunidad:</td>
                    <td class="value" colspan="3">{{ $comunidad['nombre'] }}</td>
                </tr>
                <tr>
                    <td class="label">Tipo de Comunidad:</td>
                    <td class="value">{{ $comunidad['tipo_comunidad'] }}</td>
                    <td class="label">Personería Jurídica:</td>
                    <td class="value">{{ $comunidad['personeria_juridica'] }}</td>
                </tr>
                <tr>
                    <td class="label">Representante:</td>
                    <td class="value">{{ $comunidad['representante'] }}</td>
                    <td class="label">Teléfono:</td>
                    <td class="value">{{ $comunidad['telefono'] }}</td>
                </tr>
                <tr>
                    <td class="label">Correo Electrónico:</td>
                    <td class="value">{{ $comunidad['correo'] }}</td>
                    <td class="label">ID Comunidad:</td>
                    <td class="value">{{ $comunidad['id'] }}</td>
                </tr>
                <tr>
                    <td class="label">Dirección Sede:</td>
                    <td class="value" colspan="3">{{ $comunidad['direccion'] }}</td>
                </tr>
            </table>
        </div>
        
        <!-- Estadísticas -->
        <div class="estadisticas-container">
            <div class="estadistica-box">
                <div class="estadistica-label">Total Apoyos</div>
                <div class="estadistica-value">{{ $estadisticas['total_apoyos'] }}</div>
            </div>
            <div class="estadistica-box">
                <div class="estadistica-label">Monto Total</div>
                <div class="estadistica-value estadistica-monto">${{ number_format($estadisticas['total_monto'], 2) }}</div>
            </div>
            <div class="estadistica-box">
                <div class="estadistica-label">Activos</div>
                <div class="estadistica-value">{{ $estadisticas['apoyos_activos'] }}</div>
            </div>
            <div class="estadistica-box">
                <div class="estadistica-label">Finalizados</div>
                <div class="estadistica-value">{{ $estadisticas['apoyos_finalizados'] }}</div>
            </div>
            <div class="estadistica-box">
                <div class="estadistica-label">Cancelados</div>
                <div class="estadistica-value">{{ $estadisticas['apoyos_cancelados'] }}</div>
            </div>
        </div>
        
        <!-- Detalle de Asignaciones -->
        <div class="info-section">
            <div class="section-title">
                Detalle de Apoyos Recibidos
            </div>
            
            @if($asignaciones->count() > 0)
                <table class="asignaciones-table">
                    <thead>
                        <tr>
                            <th style="width: 8%;">ID</th>
                            <th style="width: 25%;">Oferta/Beneficio</th>
                            <th style="width: 12%;">Fecha Asig.</th>
                            <th style="width: 12%;">Monto</th>
                            <th style="width: 12%;">Cantidad</th>
                            <th style="width: 18%;">Estado</th>
                            <th style="width: 13%;">Vigencia</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($asignaciones as $asignacion)
                        <tr>
                            <td class="text-center font-bold">{{ $asignacion->id }}</td>
                            <td>{{ $asignacion->oferta->nombre_servicio ?? 'N/A' }}</td>
                            <td class="text-center">{{ $asignacion->fecha_asignacion?->format('d/m/Y') ?? '-' }}</td>
                            <td class="text-right font-bold">${{ number_format($asignacion->monto_asignado ?? 0, 2) }}</td>
                            <td class="text-center">{{ $asignacion->cantidad_beneficio ?? '-' }} {{ $asignacion->unidad_medida ?? '' }}</td>
                            <td class="text-center">
                                @php
                                    $estadoId = $asignacion->id_estado_asignacion;
                                    $badgeClass = match($estadoId) {
                                        1 => 'badge-success',
                                        2 => 'badge-warning',
                                        3 => 'badge-info',
                                        4 => 'badge-danger',
                                        default => 'badge-secondary'
                                    };
                                @endphp
                                <span class="badge {{ $badgeClass }}">
                                    {{ $asignacion->estadoAsignacion->name ?? 'N/A' }}
                                </span>
                            </td>
                            <td class="text-center" style="font-size: 8px;">
                                {{ $asignacion->fecha_inicio_entrega?->format('d/m/Y') ?? '-' }}
                                @if($asignacion->fecha_fin_entrega)
                                    <br>{{ $asignacion->fecha_fin_entrega->format('d/m/Y') }}
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="no-data">
                    No se encontraron apoyos asignados para esta comunidad.
                </div>
            @endif
        </div>
        
        <!-- Footer -->
        <div class="footer">
            <strong>Sistema de Gestión Poblacional</strong> | 
            Documento generado automáticamente | 
            Fecha: {{ $fecha_generacion }} | 
            Página 1 de 1
        </div>
    </div>
</body>
</html>
