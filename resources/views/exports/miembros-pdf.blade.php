<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado de Miembros</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
            margin: 20px;
        }
        
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #2fb344;
            padding-bottom: 10px;
        }
        
        h1 {
            color: #2fb344;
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
            background-color: #2fb344;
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
        
        tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        
        .footer {
            margin-top: 20px;
            text-align: center;
            color: #999;
            font-size: 8px;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
        
        .badge {
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 8px;
            font-weight: bold;
        }
        
        .badge-success {
            background-color: #2fb344;
            color: white;
        }
        
        .badge-danger {
            background-color: #d63939;
            color: white;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Listado de Miembros de Juntas</h1>
        <div class="fecha">Generado: {{ date('d/m/Y H:i:s') }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%">ID</th>
                <th style="width: 12%">Identificación</th>
                <th style="width: 22%">Nombre Completo</th>
                <th style="width: 20%">Junta</th>
                <th style="width: 13%">Tipo</th>
                <th style="width: 10%">Estado</th>
                <th style="width: 18%">Fecha Inscripción</th>
            </tr>
        </thead>
        <tbody>
            @forelse($miembros as $miembro)
                @php
                    $ciudadano = $miembro->ciudadano;
                    $nombreCompleto = 'N/A';
                    $identificacion = 'N/A';
                    
                    if ($ciudadano) {
                        $nombreCompleto = trim(
                            ($ciudadano['1er_nombre'] ?? '') . ' ' .
                            ($ciudadano['2do_nombre'] ?? '') . ' ' .
                            ($ciudadano['1er_apellido'] ?? '') . ' ' .
                            ($ciudadano['2do_apellido'] ?? '')
                        );
                        $identificacion = $ciudadano->numero_identificacion ?? 'N/A';
                    }
                @endphp
                <tr>
                    <td>{{ $miembro->id }}</td>
                    <td>{{ $identificacion }}</td>
                    <td>{{ $nombreCompleto }}</td>
                    <td>{{ $miembro->junta->name ?? 'N/A' }}</td>
                    <td>{{ $miembro->tipoMiembro->name ?? 'N/A' }}</td>
                    <td>
                        @if($miembro->estado)
                            <span class="badge {{ $miembro->estado->id == 1 ? 'badge-success' : 'badge-danger' }}">
                                {{ $miembro->estado->name }}
                            </span>
                        @else
                            N/A
                        @endif
                    </td>
                    <td>{{ $miembro->fecha_inscripcion ? date('d/m/Y', strtotime($miembro->fecha_inscripcion)) : 'N/A' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 20px;">
                        No se encontraron miembros para exportar
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Total de miembros: {{ count($miembros) }}</p>
        <p>Sistema de Gestión Poblacional - {{ config('app.name') }}</p>
    </div>
</body>
</html>
