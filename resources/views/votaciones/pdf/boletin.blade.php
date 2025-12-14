<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Boletín Parcial de Votación</title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            color: #333;
            line-height: 1.6;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #0056b3;
            padding-bottom: 10px;
        }
        .header h1 {
            color: #0056b3;
            margin: 0;
            font-size: 24px;
        }
        .header p {
            margin: 5px 0;
            color: #666;
        }
        .info-box {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            border: 1px solid #e9ecef;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
        }
        .info-label {
            font-weight: bold;
            color: #555;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #0056b3;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        .footer {
            margin-top: 50px;
            font-size: 10px;
            color: #777;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
        .blockchain-hash {
            font-family: 'Courier New', monospace;
            word-break: break-all;
            background: #eee;
            padding: 5px;
            border-radius: 3px;
            font-size: 11px;
        }
        .qr-code {
            text-align: center;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Boletín Parcial de Resultados</h1>
        <p>Sistema de Votación Electrónica Segura</p>
    </div>

    <div class="info-box">
        <p><span class="info-label">Votación:</span> {{ $votacion->titulo }}</p>
        <p><span class="info-label">Boletín N°:</span> {{ $numero_boletin }}</p>
        <p><span class="info-label">Fecha de Emisión:</span> {{ $timestamp->format('d/m/Y H:i:s') }}</p>
        @if(isset($junta) && $junta)
        <p><span class="info-label">Junta:</span> {{ $junta->name ?? 'Sin nombre' }}@if($junta->tipoJunta) ({{ $junta->tipoJunta->nombre }})@endif</p>
        @if($junta->direccion)
        <p><span class="info-label">Dirección:</span> {{ $junta->direccion }}</p>
        @endif
        @endif
        <p><span class="info-label">Total de Votos Escrutados:</span> {{ $votacion->votos()->count() }}</p>
        <p><span class="info-label">Estado:</span> {{ ucfirst($votacion->estado) }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Opción / Candidato</th>
                <th>Votos</th>
                <th>Porcentaje</th>
            </tr>
        </thead>
        <tbody>
            @foreach($resultados as $resultado)
            @php
                $totalVotos = $votacion->votos()->count();
                $porcentaje = $totalVotos > 0 
                    ? round(($resultado['votos'] / $totalVotos) * 100, 2) 
                    : 0;
            @endphp
            <tr>
                <td>{{ $resultado['nombre'] }}</td>
                <td>{{ $resultado['votos'] }}</td>
                <td>{{ $porcentaje }}%</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <h3>Verificación Blockchain</h3>
        <p>Este documento ha sido registrado en la cadena de bloques para garantizar su integridad.</p>
        <p><strong>Boletín N°:</strong> {{ $numero_boletin }}</p>
        <p><strong>Hash del Bloque Anterior:</strong> <span class="blockchain-hash">{{ $previous_hash }}</span></p>
        <p><strong>Hash de este Boletín:</strong></p>
        <div class="blockchain-hash">{{ $block_hash }}</div>
        <p><em>Cualquier alteración en este documento invalidará el hash criptográfico.</em></p>
    </div>
</body>
</html>