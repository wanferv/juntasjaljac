<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Postulaciones - {{ $nombreOferta }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 9px;
            margin: 0;
            padding: 15px;
            color: #333;
        }
        
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #495057;
            padding-bottom: 10px;
        }
        
        .header h1 {
            margin: 0;
            font-size: 16px;
            color: #495057;
        }
        
        .header p {
            margin: 5px 0 0 0;
            font-size: 10px;
            color: #666;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        
        table thead {
            background-color: #495057;
            color: white;
        }
        
        table thead th {
            padding: 8px 4px;
            text-align: left;
            font-size: 8px;
            font-weight: bold;
            border: 1px solid #333;
        }
        
        table tbody td {
            padding: 6px 4px;
            border: 1px solid #ddd;
            font-size: 8px;
            vertical-align: top;
        }
        
        table tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        
        table tbody tr:hover {
            background-color: #f0f0f0;
        }
        
        .badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 7px;
            font-weight: bold;
        }
        
        .badge-success {
            background-color: #28a745;
            color: white;
        }
        
        .badge-danger {
            background-color: #dc3545;
            color: white;
        }
        
        .badge-warning {
            background-color: #ffc107;
            color: #333;
        }
        
        .badge-secondary {
            background-color: #6c757d;
            color: white;
        }
        
        .footer {
            margin-top: 20px;
            text-align: center;
            font-size: 8px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
        
        .text-truncate {
            max-width: 150px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Reporte de Postulaciones</h1>
        <p><strong>Oferta:</strong> {{ $nombreOferta }}</p>
        <p><strong>Fecha de generación:</strong> {{ $fecha }}</p>
        <p><strong>Total de registros:</strong> {{ count($datos) }}</p>
    </div>
    
    <table>
        <thead>
            <tr>
                @if(!empty($datos))
                    @foreach(array_keys($datos[0]) as $encabezado)
                        <th>{{ $encabezado }}</th>
                    @endforeach
                @endif
            </tr>
        </thead>
        <tbody>
            @forelse($datos as $fila)
                <tr>
                    @foreach($fila as $key => $valor)
                        <td>
                            @if($key === 'Estado' || $key === 'Estado Requerimiento')
                                @if($valor === 'Aprobado' || $valor === 'Aceptado')
                                    <span class="badge badge-success">{{ $valor }}</span>
                                @elseif($valor === 'Rechazado')
                                    <span class="badge badge-danger">{{ $valor }}</span>
                                @elseif($valor === 'Pendiente')
                                    <span class="badge badge-warning">{{ $valor }}</span>
                                @else
                                    <span class="badge badge-secondary">{{ $valor }}</span>
                                @endif
                            @elseif($key === 'Archivo Adjunto')
                                {{ $valor === 'Sí' ? '✓' : '✗' }}
                            @else
                                {{ $valor ?: '-' }}
                            @endif
                        </td>
                    @endforeach
                </tr>
            @empty
                <tr>
                    <td colspan="100%" style="text-align: center; padding: 20px;">
                        No hay datos para mostrar
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
    
    <div class="footer">
        <p>Sistema de Gestión Poblacional - Reporte generado automáticamente</p>
    </div>
</body>
</html>
