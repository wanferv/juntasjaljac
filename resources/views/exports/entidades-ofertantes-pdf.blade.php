<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte de Entidades Ofertantes</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Arial', sans-serif;
            font-size: 10px;
            color: #333;
            padding: 20px;
        }
        
        .header {
            text-align: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 3px solid #667eea;
        }
        
        .header h1 {
            color: #667eea;
            font-size: 20px;
            margin-bottom: 5px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .header p {
            color: #666;
            font-size: 10px;
            margin: 3px 0;
        }
        
        .info-bar {
            background: #f8f9fa;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
            border-left: 4px solid #667eea;
        }
        
        .info-bar p {
            margin: 3px 0;
            font-size: 9px;
        }
        
        .info-bar strong {
            color: #667eea;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            font-size: 9px;
        }
        
        table thead {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        table thead th {
            padding: 10px 5px;
            text-align: left;
            font-weight: bold;
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        table tbody tr {
            border-bottom: 1px solid #e0e0e0;
        }
        
        table tbody tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        
        table tbody tr:hover {
            background-color: #e8eaf6;
        }
        
        table tbody td {
            padding: 8px 5px;
            vertical-align: top;
        }
        
        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 8px;
            font-weight: bold;
            text-align: center;
        }
        
        .badge-info {
            background: #e3f2fd;
            color: #1976d2;
            border: 1px solid #90caf9;
        }
        
        .footer {
            margin-top: 20px;
            padding-top: 10px;
            border-top: 1px solid #e0e0e0;
            text-align: center;
            font-size: 8px;
            color: #999;
        }
        
        .total-count {
            background: #667eea;
            color: white;
            padding: 8px 15px;
            border-radius: 5px;
            display: inline-block;
            margin-top: 10px;
            font-weight: bold;
            font-size: 10px;
        }
        
        .no-data {
            text-align: center;
            padding: 40px;
            color: #999;
            font-size: 12px;
        }
        
        /* Estilos específicos para columnas */
        .col-id {
            width: 5%;
            text-align: center;
            font-weight: bold;
            color: #667eea;
        }
        
        .col-nombre {
            width: 20%;
            font-weight: bold;
            color: #333;
        }
        
        .col-tipo {
            width: 15%;
        }
        
        .col-contacto {
            width: 15%;
        }
        
        .col-telefono {
            width: 12%;
        }
        
        .col-email {
            width: 18%;
            font-size: 8px;
        }
        
        .col-direccion {
            width: 15%;
            font-size: 8px;
        }
    </style>
</head>
<body>
    <!-- Encabezado -->
    <div class="header">
        <h1>📋 Reporte de Entidades Ofertantes</h1>
        <p>Sistema de Gestión Poblacional</p>
        <p>Generado el {{ $fecha }}</p>
    </div>
    
    <!-- Información de filtros -->
    <div class="info-bar">
        <p><strong>Filtros aplicados:</strong></p>
        @if(!empty($filtros['search']))
            <p>• Búsqueda: {{ $filtros['search'] }}</p>
        @endif
        @if(!empty($filtros['id_tipo_entidad']))
            <p>• Tipo de entidad: ID {{ $filtros['id_tipo_entidad'] }}</p>
        @endif
        @if(empty($filtros['search']) && empty($filtros['id_tipo_entidad']))
            <p>• Sin filtros (todas las entidades)</p>
        @endif
    </div>
    
    <!-- Contador -->
    <div style="text-align: center;">
        <div class="total-count">
            Total de entidades: {{ $entidades->count() }}
        </div>
    </div>
    
    <!-- Tabla de datos -->
    @if($entidades->count() > 0)
        <table>
            <thead>
                <tr>
                    <th class="col-id">ID</th>
                    <th class="col-nombre">Nombre</th>
                    <th class="col-tipo">Tipo</th>
                    <th class="col-contacto">Contacto</th>
                    <th class="col-telefono">Teléfono</th>
                    <th class="col-email">Email</th>
                    <th class="col-direccion">Dirección</th>
                </tr>
            </thead>
            <tbody>
                @foreach($entidades as $entidad)
                    <tr>
                        <td class="col-id">{{ $entidad->id }}</td>
                        <td class="col-nombre">{{ $entidad->name }}</td>
                        <td class="col-tipo">
                            <span class="badge badge-info">
                                {{ $entidad->tipoEntidad->tipo ?? 'N/A' }}
                            </span>
                        </td>
                        <td class="col-contacto">{{ $entidad->contacto ?? '-' }}</td>
                        <td class="col-telefono">{{ $entidad->telefono ?? '-' }}</td>
                        <td class="col-email">{{ $entidad->email ?? '-' }}</td>
                        <td class="col-direccion">{{ $entidad->direccion ?? '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="no-data">
            <p>❌ No se encontraron entidades con los filtros aplicados</p>
        </div>
    @endif
    
    <!-- Pie de página -->
    <div class="footer">
        <p>Sistema de Gestión Poblacional - {{ date('Y') }}</p>
        <p>Documento generado automáticamente</p>
    </div>
</body>
</html>
