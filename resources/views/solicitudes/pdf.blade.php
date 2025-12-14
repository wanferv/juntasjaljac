<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado de Solicitudes Comunitarias</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 9pt;
            margin: 10mm;
        }
        
        .header {
            text-align: center;
            margin-bottom: 15px;
            border-bottom: 2px solid #4472C4;
            padding-bottom: 10px;
        }
        
        .header h1 {
            color: #4472C4;
            font-size: 18pt;
            margin: 0 0 5px 0;
        }
        
        .header .subtitle {
            color: #666;
            font-size: 10pt;
        }
        
        .metadata {
            text-align: right;
            font-size: 8pt;
            color: #666;
            margin-bottom: 15px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            font-size: 8pt;
        }
        
        thead {
            background-color: #4472C4;
            color: white;
        }
        
        thead th {
            padding: 8px 5px;
            text-align: left;
            font-weight: bold;
            border: 1px solid #365a9e;
        }
        
        tbody td {
            padding: 6px 5px;
            border: 1px solid #ddd;
            vertical-align: top;
        }
        
        tbody tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        
        .prioridad {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 7pt;
            font-weight: bold;
            text-transform: uppercase;
        }
        
        .prioridad-baja { background: #28a745; color: white; }
        .prioridad-media { background: #ffc107; color: #000; }
        .prioridad-alta { background: #fd7e14; color: white; }
        .prioridad-urgente { background: #dc3545; color: white; }
        
        .estado {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 7pt;
            font-weight: bold;
        }
        
        .footer {
            margin-top: 20px;
            padding-top: 10px;
            border-top: 1px solid #ddd;
            text-align: center;
            font-size: 8pt;
            color: #666;
        }
        
        .page-break {
            page-break-after: always;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Listado de Solicitudes Comunitarias</h1>
        <div class="subtitle">Junta de Acción Comunal</div>
    </div>
    
    <div class="metadata">
        <strong>Fecha de generación:</strong> {{ $fecha }}<br>
        <strong>Total de registros:</strong> {{ $solicitudes->count() }}
    </div>
    
    <table>
        <thead>
            <tr>
                <th style="width: 12%;">N° Radicado</th>
                <th style="width: 8%;">Fecha</th>
                <th style="width: 16%;">Ciudadano</th>
                <th style="width: 13%;">Categoría</th>
                <th style="width: 22%;">Asunto</th>
                <th style="width: 10%;">Estado</th>
                <th style="width: 9%;">Prioridad</th>
                <th style="width: 10%;">Asignado a</th>
            </tr>
        </thead>
        <tbody>
            @foreach($solicitudes as $solicitud)
            <tr>
                <td><strong>{{ $solicitud->numero_solicitud }}</strong></td>
                <td>{{ $solicitud->created_at->format('d/m/Y') }}</td>
                <td>
                    @if($solicitud->ciudadano)
                        {{ trim($solicitud->ciudadano->{'1er_nombre'} . ' ' . $solicitud->ciudadano->{'1er_apellido'}) }}<br>
                        <small style="color: #666;">{{ $solicitud->ciudadano->numero_identificacion }}</small>
                    @else
                        N/A
                    @endif
                </td>
                <td>{{ $solicitud->categoria ? $solicitud->categoria->nombre : 'N/A' }}</td>
                <td>{{ Str::limit($solicitud->asunto, 60) }}</td>
                <td>
                    <span class="estado" style="background-color: {{ $solicitud->estado ? $solicitud->estado->color : '#6c757d' }}; color: white;">
                        {{ $solicitud->estado ? $solicitud->estado->nombre : 'N/A' }}
                    </span>
                </td>
                <td>
                    <span class="prioridad prioridad-{{ $solicitud->prioridad }}">
                        {{ strtoupper($solicitud->prioridad) }}
                    </span>
                </td>
                <td>{{ $solicitud->asignado ? $solicitud->asignado->name : 'Sin asignar' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <div class="footer">
        <p>Este documento fue generado automáticamente por el Sistema de Gestión Poblacional</p>
        <p>Junta de Acción Comunal - {{ date('Y') }}</p>
    </div>
</body>
</html>
