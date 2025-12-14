<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado de Juntas</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
            margin: 20px;
        }
        
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #206BC4;
            padding-bottom: 10px;
        }
        
        h1 {
            color: #206BC4;
            font-size: 18px;
            margin: 0;
        }
        
        .fecha {
            color: #666;
            font-size: 9px;
            margin-top: 5px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        
        thead {
            background-color: #206BC4;
            color: white;
        }
        
        th, td {
            border: 1px solid #ddd;
            padding: 6px;
            text-align: left;
        }
        
        th {
            font-weight: bold;
            font-size: 9px;
        }
        
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        
        .badge {
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 8px;
            font-weight: bold;
        }
        
        .badge-success {
            background-color: #28a745;
            color: white;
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
    </style>
</head>
<body>
    <div class="header">
        <h1>Listado de Juntas de Acción Comunal (JAC/JAL)</h1>
        <div class="fecha">Generado el: {{ now()->format('d/m/Y H:i:s') }}</div>
    </div>
    
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Tipo</th>
                <th>Dirección</th>
                <th>Ciudad</th>
                <th>Localidad</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            @forelse($juntas as $junta)
            <tr>
                <td>{{ $junta->id }}</td>
                <td>{{ $junta->name }}</td>
                <td>{{ $junta->tipoJunta->name ?? 'N/A' }}</td>
                <td>{{ $junta->direccion }}</td>
                <td>{{ $junta->ciudad->name ?? 'N/A' }}</td>
                <td>{{ $junta->localidad->name ?? 'N/A' }}</td>
                <td>
                    <span class="badge {{ $junta->estado->name === 'Activa' ? 'badge-success' : 'badge-secondary' }}">
                        {{ $junta->estado->name ?? 'N/A' }}
                    </span>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align: center; color: #999;">No se encontraron registros</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    
    <div class="footer">
        <p>Total de registros: {{ count($juntas) }}</p>
        <p>Sistema de Gestión de Juntas - Alcaldía de Santiago de Cali</p>
    </div>
</body>
</html>
