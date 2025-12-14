<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tipos de Requerimientos</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 20px;
        }
        h1 {
            text-align: center;
            color: #6f42c1;
            margin-bottom: 10px;
            font-size: 20px;
        }
        .fecha {
            text-align: center;
            color: #666;
            margin-bottom: 20px;
            font-size: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th {
            background-color: #6f42c1;
            color: white;
            padding: 8px;
            text-align: left;
            font-size: 11px;
            font-weight: bold;
        }
        td {
            border: 1px solid #ddd;
            padding: 6px;
            font-size: 10px;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .text-center {
            text-align: center;
        }
        .badge {
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 9px;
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
        .footer {
            margin-top: 20px;
            text-align: center;
            font-size: 9px;
            color: #999;
        }
    </style>
</head>
<body>
    <h1>Tipos de Requerimientos</h1>
    <div class="fecha">Generado el: {{ $fecha }}</div>
    
    <table>
        <thead>
            <tr>
                <th width="5%">#</th>
                <th width="15%">Categoría</th>
                <th width="20%">Nombre</th>
                <th width="30%">Descripción</th>
                <th width="8%">Obligatorio</th>
                <th width="10%">Archivo</th>
                <th width="12%">Estado</th>
            </tr>
        </thead>
        <tbody>
            @forelse($tipos as $index => $tipo)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $tipo->categoria_nombre ?? 'N/A' }}</td>
                <td>{{ $tipo->name ?? 'N/A' }}</td>
                <td>{{ Str::limit($tipo->descripcion ?? 'N/A', 100) }}</td>
                <td class="text-center">{{ $tipo->obligatorio_default ? 'Sí' : 'No' }}</td>
                <td class="text-center">{{ $tipo->permite_archivo ? 'Sí' : 'No' }}</td>
                <td class="text-center">
                    <span class="badge {{ $tipo->activo ? 'badge-success' : 'badge-danger' }}">
                        {{ $tipo->activo ? 'Activo' : 'Inactivo' }}
                    </span>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center">No hay registros para mostrar</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    
    <div class="footer">
        <p>Sistema de Gestión Poblacional - Tipos de Requerimientos</p>
        <p>Total de registros: {{ count($tipos) }}</p>
    </div>
</body>
</html>
