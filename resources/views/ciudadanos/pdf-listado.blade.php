<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado de Ciudadanos</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            font-size: 8px;
            color: #333;
            padding: 15px;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 3px solid #495057;
        }

        .header h1 {
            color: #495057;
            font-size: 18px;
            margin-bottom: 5px;
        }

        .header p {
            font-size: 10px;
            color: #666;
        }

        .filtros {
            background-color: #f8f9fa;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 4px;
            border-left: 4px solid #495057;
        }

        .filtros h3 {
            font-size: 11px;
            color: #495057;
            margin-bottom: 5px;
        }

        .filtros p {
            font-size: 9px;
            margin: 3px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        thead {
            background-color: #495057;
            color: white;
        }

        thead th {
            padding: 6px 4px;
            text-align: left;
            font-size: 8px;
            font-weight: bold;
        }

        tbody tr {
            border-bottom: 1px solid #dee2e6;
        }

        tbody tr:nth-child(even) {
            background-color: #f8f9fa;
        }

        tbody td {
            padding: 5px 4px;
            font-size: 7px;
            vertical-align: top;
        }

        .badge {
            display: inline-block;
            padding: 2px 4px;
            border-radius: 3px;
            font-size: 6px;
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
            position: fixed;
            bottom: 10px;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 8px;
            color: #666;
        }

        .text-center {
            text-align: center;
        }

        .text-truncate {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 150px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Listado de Ciudadanos</h1>
        <p>Sistema de Gestión Poblacional</p>
        <p>Generado el {{ date('d/m/Y H:i:s') }}</p>
    </div>

    @if(!empty($filtros) && array_filter($filtros))
    <div class="filtros">
        <h3>Filtros Aplicados:</h3>
        @if(!empty($filtros['search']))
            <p><strong>Búsqueda:</strong> {{ $filtros['search'] }}</p>
        @endif
        @if(!empty($filtros['identificacion']))
            <p><strong>Identificación:</strong> {{ $filtros['identificacion'] }}</p>
        @endif
        @if(isset($filtros['estado']))
            <p><strong>Estado:</strong> {{ $filtros['estado'] ? 'Activo' : 'Inactivo' }}</p>
        @endif
    </div>
    @endif

    <table>
        <thead>
            <tr>
                <th style="width: 5%;">ID</th>
                <th style="width: 8%;">Identificación</th>
                <th style="width: 20%;">Nombre Completo</th>
                <th style="width: 8%;">F. Nacimiento</th>
                <th style="width: 8%;">Género</th>
                <th style="width: 12%;">Email</th>
                <th style="width: 10%;">Ciudad</th>
                <th style="width: 10%;">Estado Civil</th>
                <th style="width: 10%;">Nivel Educativo</th>
                <th style="width: 7%;">Estado</th>
            </tr>
        </thead>
        <tbody>
            @forelse($ciudadanos as $ciudadano)
            <tr>
                <td class="text-center">{{ $ciudadano->id }}</td>
                <td>{{ $ciudadano->numero_identificacion ?? 'N/A' }}</td>
                <td>
                    {{ trim(
                        ($ciudadano->{'1er_nombre'} ?? '') . ' ' .
                        ($ciudadano->{'2do_nombre'} ?? '') . ' ' .
                        ($ciudadano->{'1er_apellido'} ?? '') . ' ' .
                        ($ciudadano->{'2do_apellido'} ?? '')
                    ) }}
                </td>
                <td>
                    @if($ciudadano->fecha_nacimiento)
                        {{ \Carbon\Carbon::parse($ciudadano->fecha_nacimiento)->format('d/m/Y') }}
                    @else
                        N/A
                    @endif
                </td>
                <td>{{ $ciudadano->genero->nombre ?? 'N/A' }}</td>
                <td class="text-truncate">{{ $ciudadano->email ?? 'N/A' }}</td>
                <td>{{ $ciudadano->ciudad->nombre ?? 'N/A' }}</td>
                <td>{{ $ciudadano->estadoCivil->estado_civil ?? 'N/A' }}</td>
                <td>{{ $ciudadano->nivelEducativo->name ?? 'N/A' }}</td>
                <td class="text-center">
                    <span class="badge {{ $ciudadano->id_estado_ciudadano == 1 ? 'badge-success' : 'badge-danger' }}">
                        {{ $ciudadano->id_estado_ciudadano == 1 ? 'Activo' : 'Inactivo' }}
                    </span>
                    </span>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="10" class="text-center" style="padding: 20px;">
                    No se encontraron ciudadanos con los filtros aplicados.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Total de registros: {{ $ciudadanos->count() }} | Página {PAGENO} de {nb}</p>
        <p>Sistema de Gestión Poblacional - {{ config('app.name') }}</p>
    </div>

    <script type="text/php">
        if (isset($pdf)) {
            $text = "Página {PAGE_NUM} de {PAGE_COUNT}";
            $size = 8;
            $font = $fontMetrics->getFont("Arial");
            $width = $fontMetrics->get_text_width($text, $font, $size) / 2;
            $x = ($pdf->get_width() - $width) / 2;
            $y = $pdf->get_height() - 25;
            $pdf->page_text($x, $y, $text, $font, $size);
        }
    </script>
</body>
</html>
