<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte de Condiciones de Vida</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            line-height: 1.4;
            color: #333;
        }

        .header {
            text-align: center;
            padding: 15px;
            background: linear-gradient(135deg, #206bc4 0%, #4299e1 100%);
            color: white;
            border: 2px solid #206bc4;
            margin-bottom: 20px;
        }

        .header h1 {
            font-size: 18px;
            margin-bottom: 5px;
        }

        .header p {
            font-size: 10px;
            margin-top: 3px;
        }

        .info-table {
            width: 100%;
            margin-bottom: 20px;
            border-collapse: collapse;
            border: 2px solid #206bc4;
        }

        .info-table td {
            padding: 8px;
            border: 1px solid #206bc4;
        }

        .info-table td:first-child {
            background-color: #e8f4fd;
            font-weight: bold;
            width: 35%;
        }

        .section-title {
            font-size: 14px;
            font-weight: bold;
            color: #206bc4;
            border-bottom: 2px solid #206bc4;
            padding-bottom: 5px;
            margin-top: 20px;
            margin-bottom: 10px;
        }

        .stats-grid {
            display: table;
            width: 100%;
            margin-bottom: 20px;
        }

        .stats-row {
            display: table-row;
        }

        .stat-box {
            display: table-cell;
            width: 20%;
            padding: 10px;
            margin: 5px;
            border: 2px solid #206bc4;
            text-align: center;
            background-color: #f8f9fa;
        }

        .stat-box .stat-value {
            font-size: 20px;
            font-weight: bold;
            color: #206bc4;
            margin: 5px 0;
        }

        .stat-box .stat-label {
            font-size: 9px;
            color: #666;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
            border: 2px solid #206bc4;
        }

        .data-table thead {
            background-color: #206bc4;
            color: white;
        }

        .data-table th,
        .data-table td {
            border: 1px solid #206bc4;
            padding: 8px;
            text-align: left;
        }

        .data-table tbody tr:nth-child(even) {
            background-color: #f8f9fa;
        }

        .data-table tbody tr:nth-child(odd) {
            background-color: #ffffff;
        }

        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 9px;
            font-weight: bold;
        }

        .badge-success {
            background-color: #28a745;
            color: white;
        }

        .badge-warning {
            background-color: #ffc107;
            color: #000;
        }

        .badge-danger {
            background-color: #dc3545;
            color: white;
        }

        .badge-info {
            background-color: #17a2b8;
            color: white;
        }

        .footer {
            margin-top: 30px;
            padding-top: 10px;
            border-top: 2px solid #206bc4;
            text-align: center;
            font-size: 9px;
            color: #666;
        }

        .two-column {
            width: 100%;
            margin-bottom: 15px;
        }

        .two-column .column {
            width: 48%;
            display: inline-block;
            vertical-align: top;
        }

        .two-column .column:first-child {
            margin-right: 4%;
        }

        .alert-box {
            border: 2px solid #dc3545;
            background-color: #f8d7da;
            padding: 10px;
            margin-bottom: 10px;
        }

        .alert-box h4 {
            color: #721c24;
            font-size: 12px;
            margin-bottom: 5px;
        }
    </style>
</head>
<body>
    <!-- Encabezado -->
    <div class="header">
        <h1>REPORTE DE MONITOREO DE CONDICIONES DE VIDA</h1>
        <p>Sistema de Gestión Poblacional</p>
        <p>Generado el: {{ $fecha_generacion }}</p>
    </div>

    <!-- Información General -->
    <table class="info-table">
        <tr>
            <td>Fecha de Generación</td>
            <td>{{ $fecha_generacion }}</td>
        </tr>
        <tr>
            <td>Total de Ciudadanos Registrados</td>
            <td>{{ number_format($data['poblacion']['total_ciudadanos'] ?? 0) }}</td>
        </tr>
        <tr>
            <td>Total de Comunidades Activas</td>
            <td>{{ number_format($data['poblacion']['total_comunidades'] ?? 0) }}</td>
        </tr>
        <tr>
            <td>Alertas Activas</td>
            <td>{{ $data['alertas']['total'] ?? 0 }}</td>
        </tr>
    </table>

    <!-- Estadísticas Clave -->
    <div class="section-title">INDICADORES CLAVE</div>
    <div class="stats-grid">
        <div class="stats-row">
            <div class="stat-box">
                <div class="stat-label">Cobertura de Salud</div>
                <div class="stat-value">{{ $data['derechos_basicos']['salud']['porcentaje_cobertura'] ?? 0 }}%</div>
            </div>
            <div class="stat-box">
                <div class="stat-label">Con Discapacidad</div>
                <div class="stat-value">{{ $data['derechos_basicos']['discapacidad']['con_discapacidad'] ?? 0 }}</div>
            </div>
            <div class="stat-box">
                <div class="stat-label">Ciudadanos Beneficiados</div>
                <div class="stat-value">{{ $data['derechos_basicos']['apoyos']['ciudadanos_beneficiados'] ?? 0 }}</div>
            </div>
            <div class="stat-box">
                <div class="stat-label">Comunidades Beneficiadas</div>
                <div class="stat-value">{{ $data['derechos_basicos']['apoyos']['comunidades_beneficiadas'] ?? 0 }}</div>
            </div>
            <div class="stat-box">
                <div class="stat-label">Alertas Alta Prioridad</div>
                <div class="stat-value">{{ $data['alertas']['por_prioridad']['alta'] ?? 0 }}</div>
            </div>
        </div>
    </div>

    <!-- Análisis Poblacional -->
    <div class="section-title">1. ANÁLISIS POBLACIONAL</div>
    
    <div class="two-column">
        <div class="column">
            <h4 style="font-size: 12px; margin-bottom: 8px;">Distribución por Género</h4>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Género</th>
                        <th>Cantidad</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($data['poblacion']['por_genero'] ?? [] as $genero)
                    <tr>
                        <td>{{ $genero['genero'] }}</td>
                        <td>{{ number_format($genero['total']) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="column">
            <h4 style="font-size: 12px; margin-bottom: 8px;">Rangos Etarios</h4>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Rango</th>
                        <th>Cantidad</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($data['poblacion']['rangos_etarios'] ?? [] as $rango => $cantidad)
                    <tr>
                        <td>{{ $rango }} años</td>
                        <td>{{ number_format($cantidad) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Análisis Socioeconómico -->
    <div class="section-title">2. ANÁLISIS SOCIOECONÓMICO</div>
    
    <h4 style="font-size: 12px; margin-bottom: 8px;">Distribución por Nivel de Ingresos</h4>
    <table class="data-table">
        <thead>
            <tr>
                <th>Nivel de Ingresos</th>
                <th>Cantidad</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data['socioeconomico']['por_ingresos'] ?? [] as $ingreso)
            <tr>
                <td>{{ $ingreso['nivel'] }}</td>
                <td>{{ number_format($ingreso['total']) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <h4 style="font-size: 12px; margin-bottom: 8px; margin-top: 15px;">Situación Laboral</h4>
    <table class="data-table">
        <thead>
            <tr>
                <th>Situación</th>
                <th>Cantidad</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data['socioeconomico']['por_situacion_laboral'] ?? [] as $situacion)
            <tr>
                <td>{{ $situacion['situacion'] }}</td>
                <td>{{ number_format($situacion['total']) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Acceso a Derechos Básicos -->
    <div class="section-title">3. ACCESO A DERECHOS BÁSICOS</div>
    
    <h4 style="font-size: 12px; margin-bottom: 8px;">Régimen de Salud</h4>
    <table class="data-table">
        <thead>
            <tr>
                <th>Régimen</th>
                <th>Cantidad</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data['derechos_basicos']['salud']['por_regimen'] ?? [] as $regimen)
            <tr>
                <td>{{ $regimen['regimen'] }}</td>
                <td>{{ number_format($regimen['total']) }}</td>
            </tr>
            @endforeach
            <tr style="background-color: #fff3cd;">
                <td><strong>Sin Régimen</strong></td>
                <td><strong>{{ number_format($data['derechos_basicos']['salud']['sin_regimen'] ?? 0) }}</strong></td>
            </tr>
        </tbody>
    </table>

    <!-- Alertas Tempranas -->
    @if(!empty($data['alertas']['alertas']) && count($data['alertas']['alertas']) > 0)
    <div class="section-title" style="page-break-before: always;">4. ALERTAS TEMPRANAS ACTIVAS</div>
    
    @foreach($data['alertas']['alertas'] as $alerta)
    <div class="alert-box">
        <h4>{{ strtoupper($alerta->tipo_alerta) }}</h4>
        <p><strong>Descripción:</strong> {{ $alerta->descripcion }}</p>
        <p>
            <strong>Prioridad:</strong> 
            <span class="badge badge-{{ $alerta->nivel_prioridad == 'alta' ? 'danger' : ($alerta->nivel_prioridad == 'media' ? 'warning' : 'info') }}">
                {{ strtoupper($alerta->nivel_prioridad) }}
            </span>
            &nbsp;&nbsp;
            <strong>Fecha de Detección:</strong> {{ $alerta->fecha_deteccion ? $alerta->fecha_deteccion->format('d/m/Y H:i') : 'N/A' }}
        </p>
    </div>
    @endforeach
    @endif

    <!-- Mapa de Pobreza -->
    <div class="section-title" style="page-break-before: always;">5. ÍNDICE DE POBREZA MULTIDIMENSIONAL POR CIUDAD</div>
    
    <table class="data-table">
        <thead>
            <tr>
                <th>Ciudad</th>
                <th>Población</th>
                <th>Índice Pobreza</th>
                <th>Nivel Riesgo</th>
                <th>Estrato Bajo</th>
                <th>Ingreso Bajo</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data['mapa_pobreza']['ciudades'] ?? [] as $ciudad)
            <tr>
                <td>{{ $ciudad['ciudad'] }}</td>
                <td>{{ number_format($ciudad['total_poblacion']) }}</td>
                <td>{{ $ciudad['indice_pobreza'] }}%</td>
                <td>
                    <span class="badge badge-{{ $ciudad['nivel_riesgo'] == 'Alto' ? 'danger' : ($ciudad['nivel_riesgo'] == 'Medio' ? 'warning' : 'success') }}">
                        {{ $ciudad['nivel_riesgo'] }}
                    </span>
                </td>
                <td>{{ number_format($ciudad['estrato_bajo']) }}</td>
                <td>{{ number_format($ciudad['ingreso_bajo']) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Footer -->
    <div class="footer">
        <p>Este reporte fue generado automáticamente por el Sistema de Gestión Poblacional</p>
        <p>Los datos presentados son un reflejo de la información registrada a la fecha de generación</p>
        <p>&copy; {{ date('Y') }} Sistema de Gestión Poblacional - Todos los derechos reservados</p>
    </div>
</body>
</html>
