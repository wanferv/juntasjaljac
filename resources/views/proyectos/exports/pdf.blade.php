<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte de Proyectos Comunitarios</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            font-size: 9pt;
            line-height: 1.4;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 3px solid #0054a6;
        }
        .header h1 {
            color: #0054a6;
            font-size: 18pt;
            margin-bottom: 5px;
        }
        .header .subtitle {
            color: #666;
            font-size: 10pt;
        }
        .estadisticas {
            margin-bottom: 20px;
            padding: 10px;
            background: #f8f9fa;
            border-radius: 5px;
        }
        .estadisticas h2 {
            font-size: 12pt;
            color: #0054a6;
            margin-bottom: 10px;
        }
        .stats-grid {
            display: table;
            width: 100%;
        }
        .stat-item {
            display: table-cell;
            width: 25%;
            text-align: center;
            padding: 5px;
        }
        .stat-value {
            font-size: 16pt;
            font-weight: bold;
            color: #0054a6;
        }
        .stat-label {
            font-size: 8pt;
            color: #666;
            margin-top: 3px;
        }
        .proyecto {
            margin-bottom: 20px;
            page-break-inside: avoid;
            border: 1px solid #ddd;
            border-radius: 5px;
            padding: 10px;
        }
        .proyecto-header {
            background: #0054a6;
            color: white;
            padding: 8px;
            margin: -10px -10px 10px -10px;
            border-radius: 5px 5px 0 0;
        }
        .proyecto-titulo {
            font-size: 12pt;
            font-weight: bold;
        }
        .badges {
            margin-top: 5px;
        }
        .badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 3px;
            font-size: 8pt;
            margin-right: 5px;
            background: rgba(255,255,255,0.2);
        }
        .proyecto-body {
            padding: 5px;
        }
        .campo {
            margin-bottom: 8px;
        }
        .campo-label {
            font-weight: bold;
            color: #555;
            font-size: 8pt;
        }
        .campo-valor {
            color: #333;
            margin-top: 2px;
        }
        .grid-2 {
            display: table;
            width: 100%;
        }
        .grid-col {
            display: table-cell;
            width: 50%;
            padding-right: 10px;
        }
        .progreso {
            background: #e9ecef;
            height: 15px;
            border-radius: 3px;
            overflow: hidden;
            margin-top: 3px;
        }
        .progreso-bar {
            background: #2fb344;
            height: 100%;
            text-align: center;
            color: white;
            font-size: 8pt;
            line-height: 15px;
        }
        .footer {
            position: fixed;
            bottom: 0;
            width: 100%;
            text-align: center;
            font-size: 8pt;
            color: #666;
            padding: 10px 0;
            border-top: 1px solid #ddd;
        }
        .page-break {
            page-break-after: always;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 5px;
        }
        table th {
            background: #f8f9fa;
            padding: 5px;
            text-align: left;
            font-size: 8pt;
            border: 1px solid #ddd;
        }
        table td {
            padding: 5px;
            font-size: 8pt;
            border: 1px solid #ddd;
        }
    </style>
</head>
<body>
    <!-- Encabezado -->
    <div class="header">
        <h1>Reporte de Proyectos Comunitarios</h1>
        <div class="subtitle">
            Sistema de Gestión Poblacional - Generado el {{ now()->format('d/m/Y H:i') }}
        </div>
    </div>

    <!-- Estadísticas Generales -->
    <div class="estadisticas">
        <h2>Resumen General</h2>
        <div class="stats-grid">
            <div class="stat-item">
                <div class="stat-value">{{ $estadisticas['total'] }}</div>
                <div class="stat-label">Total Proyectos</div>
            </div>
            <div class="stat-item">
                <div class="stat-value">{{ $estadisticas['en_ejecucion'] }}</div>
                <div class="stat-label">En Ejecución</div>
            </div>
            <div class="stat-item">
                <div class="stat-value">{{ $estadisticas['completados'] }}</div>
                <div class="stat-label">Completados</div>
            </div>
            <div class="stat-item">
                <div class="stat-value">{{ number_format($estadisticas['avance_promedio'], 1) }}%</div>
                <div class="stat-label">Avance Promedio</div>
            </div>
        </div>
    </div>

    <!-- Listado de Proyectos -->
    @foreach($proyectos as $index => $proyecto)
        <div class="proyecto">
            <div class="proyecto-header">
                <div class="proyecto-titulo">
                    {{ $index + 1 }}. {{ $proyecto->titulo }}
                </div>
                <div class="badges">
                    <span class="badge">{{ ucfirst(str_replace('_', ' ', $proyecto->estado)) }}</span>
                    <span class="badge">{{ ucfirst($proyecto->prioridad) }}</span>
                    @if($proyecto->junta)
                    <span class="badge">{{ $proyecto->junta->name }}</span>
                    @endif
                </div>
            </div>

            <div class="proyecto-body">
                <!-- Información Básica -->
                <div class="grid-2">
                    <div class="grid-col">
                        @if($proyecto->junta)
                        <div class="campo">
                            <div class="campo-label">Junta:</div>
                            <div class="campo-valor">{{ $proyecto->junta->name }} ({{ $proyecto->junta->id_tipo_junta == 1 ? 'JAL' : 'JAC' }})</div>
                        </div>
                        @endif

                        @if($proyecto->comunidad)
                        <div class="campo">
                            <div class="campo-label">Comunidad:</div>
                            <div class="campo-valor">{{ $proyecto->comunidad->name }}</div>
                        </div>
                        @endif

                        @if($proyecto->ubicacion)
                        <div class="campo">
                            <div class="campo-label">Ubicación:</div>
                            <div class="campo-valor">{{ $proyecto->ubicacion }}</div>
                        </div>
                        @endif
                    </div>

                    <div class="grid-col">
                        @if($proyecto->categorias->isNotEmpty())
                        <div class="campo">
                            <div class="campo-label">Categorías:</div>
                            <div class="campo-valor">{{ $proyecto->categorias->pluck('nombre')->implode(', ') }}</div>
                        </div>
                        @endif

                        <div class="campo">
                            <div class="campo-label">Presupuesto Estimado:</div>
                            <div class="campo-valor">${{ number_format($proyecto->presupuesto_estimado, 0, ',', '.') }}</div>
                        </div>

                        @if($proyecto->presupuesto_ejecutado > 0)
                        <div class="campo">
                            <div class="campo-label">Presupuesto Ejecutado:</div>
                            <div class="campo-valor">${{ number_format($proyecto->presupuesto_ejecutado, 0, ',', '.') }} ({{ $proyecto->presupuesto_ejecutado_porcentaje }}%)</div>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Descripción -->
                @if($proyecto->descripcion)
                <div class="campo">
                    <div class="campo-label">Descripción:</div>
                    <div class="campo-valor">{{ $proyecto->descripcion }}</div>
                </div>
                @endif

                <!-- Objetivo -->
                @if($proyecto->objetivo)
                <div class="campo">
                    <div class="campo-label">Objetivo:</div>
                    <div class="campo-valor">{{ $proyecto->objetivo }}</div>
                </div>
                @endif

                <!-- Avance -->
                <div class="campo">
                    <div class="campo-label">Avance del Proyecto:</div>
                    <div class="progreso">
                        <div class="progreso-bar" style="width: {{ $proyecto->porcentaje_avance }}%">
                            {{ $proyecto->porcentaje_avance }}%
                        </div>
                    </div>
                </div>

                <!-- Fechas -->
                <div class="grid-2">
                    <div class="grid-col">
                        @if($proyecto->fecha_inicio)
                        <div class="campo">
                            <div class="campo-label">Fecha Inicio:</div>
                            <div class="campo-valor">{{ $proyecto->fecha_inicio->format('d/m/Y') }}</div>
                        </div>
                        @endif

                        @if($proyecto->fecha_fin_estimada)
                        <div class="campo">
                            <div class="campo-label">Fecha Fin Estimada:</div>
                            <div class="campo-valor">{{ $proyecto->fecha_fin_estimada->format('d/m/Y') }}</div>
                        </div>
                        @endif
                    </div>

                    <div class="grid-col">
                        @if($proyecto->fecha_fin_real)
                        <div class="campo">
                            <div class="campo-label">Fecha Fin Real:</div>
                            <div class="campo-valor">{{ $proyecto->fecha_fin_real->format('d/m/Y') }}</div>
                        </div>
                        @endif

                        @if($proyecto->beneficiarios_estimados)
                        <div class="campo">
                            <div class="campo-label">Beneficiarios:</div>
                            <div class="campo-valor">{{ number_format($proyecto->beneficiarios_estimados) }} estimados
                                @if($proyecto->beneficiarios_alcanzados)
                                    / {{ number_format($proyecto->beneficiarios_alcanzados) }} alcanzados
                                @endif
                            </div>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Responsable -->
                @if($proyecto->responsable_nombre)
                <div class="campo">
                    <div class="campo-label">Responsable:</div>
                    <div class="campo-valor">
                        {{ $proyecto->responsable_nombre }}
                        @if($proyecto->responsable_contacto)
                            - {{ $proyecto->responsable_contacto }}
                        @endif
                    </div>
                </div>
                @endif

                <!-- Hitos si existen -->
                @if($proyecto->hitos->isNotEmpty())
                <div class="campo">
                    <div class="campo-label">Hitos del Proyecto:</div>
                    <table>
                        <thead>
                            <tr>
                                <th>Título</th>
                                <th>Fecha Estimada</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($proyecto->hitos as $hito)
                            <tr>
                                <td>{{ $hito->titulo }}</td>
                                <td>{{ $hito->fecha_estimada ? $hito->fecha_estimada->format('d/m/Y') : 'N/A' }}</td>
                                <td>{{ $hito->completado ? '✓ Completado' : 'Pendiente' }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @endif
            </div>
        </div>

        @if(($index + 1) % 2 == 0 && $index < count($proyectos) - 1)
        <div class="page-break"></div>
        @endif
    @endforeach

    <!-- Pie de página -->
    <div class="footer">
        Sistema de Gestión Poblacional - Proyectos Comunitarios | Página {PAGE_NUM} de {PAGE_COUNT}
    </div>
</body>
</html>
