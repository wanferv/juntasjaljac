<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Sticker - {{ $solicitud->numero_solicitud }}</title>
    <style>
        @page {
            size: 100mm 50mm;
            margin: 0;
        }
        
        @media print {
            .no-print { display: none; }
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            width: 100mm;
            height: 50mm;
            margin: 0;
            padding: 0;
        }

        .sticker-container {
            width: 100mm;
            height: 50mm;
            border: 2px solid #000;
            padding: 2mm;
            position: relative;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #1E5AA8;
            padding-bottom: 0.5mm;
            margin-bottom: 1mm;
        }

        .header h1 {
            font-size: 8pt;
            color: #1E5AA8;
            font-weight: bold;
            line-height: 1;
        }

        .header .junta-name {
            font-size: 5.5pt;
            color: #000;
            margin-top: 0.3mm;
        }

        .radicado-section {
            text-align: center;
            background: #1E5AA8;
            color: white;
            padding: 0.8mm;
            margin-bottom: 1mm;
        }

        .radicado-section .label {
            font-size: 5pt;
        }

        .radicado-section .numero {
            font-size: 10pt;
            font-weight: bold;
            letter-spacing: 0.3px;
        }

        .content-wrapper {
            position: relative;
            height: calc(100% - 22mm);
        }

        .info-section {
            margin-bottom: 1mm;
        }

        .info-row {
            display: flex;
            margin-bottom: 0.4mm;
            font-size: 5.5pt;
            line-height: 1.1;
        }

        .info-row .label {
            font-weight: bold;
            min-width: 26mm;
        }

        .info-row .value {
            flex: 1;
        }

        .categoria-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.4mm;
            font-size: 5.5pt;
        }

        .categoria-row .label {
            font-weight: bold;
            margin-right: 1mm;
        }

        .prioridad-badge {
            padding: 0.2mm 1mm;
            font-size: 5pt;
            font-weight: bold;
            text-transform: uppercase;
        }

        .prioridad-baja { background: #28a745; color: white; }
        .prioridad-media { background: #ffc107; color: #000; }
        .prioridad-alta { background: #fd7e14; color: white; }
        .prioridad-urgente { background: #dc3545; color: white; }

        .asunto-section {
            border-top: 1px solid #ddd;
            padding-top: 0.5mm;
            margin: 0.5mm 0;
        }

        .asunto-section .label {
            font-size: 5pt;
            font-weight: bold;
            margin-bottom: 0.2mm;
        }

        .asunto-section .text {
            font-size: 5.5pt;
            line-height: 1.15;
            max-height: 8mm;
            overflow: hidden;
        }

        .footer {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            border-top: 1px solid #ddd;
            padding-top: 0.5mm;
        }

        .ubicacion-section {
            flex: 1;
            margin-right: 1mm;
        }

        .ubicacion-section .label {
            font-size: 4.5pt;
            font-weight: bold;
            margin-bottom: 0.2mm;
        }

        .ubicacion-section .text {
            font-size: 5pt;
            line-height: 1.1;
        }

        .qr-box {
            width: 8mm;
            height: 8mm;
            border: 1px solid #000;
            background: #eee;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 6pt;
            color: #666;
            flex-shrink: 0;
        }

        .btn-print {
            position: fixed;
            top: 10px;
            right: 10px;
            padding: 10px 20px;
            background: #1E5AA8;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
            z-index: 1000;
        }

        .btn-print:hover {
            background: #163d6f;
        }
    </style>
</head>
<body>
    <button class="btn-print no-print" onclick="window.print()">🖨️ Imprimir Sticker</button>

    <div class="sticker-container">
        <div class="header">
            <h1>SISTEMA DE SOLICITUDES</h1>
            <div class="junta-name">{{ $solicitud->junta ? $solicitud->junta->name : 'JAC Barrio El Peñón - editado' }}</div>
        </div>

        <div class="radicado-section">
            <div class="label">N° RADICADO</div>
            <div class="numero">{{ $solicitud->numero_solicitud }}</div>
        </div>

        <div class="content-wrapper">
            <div class="info-section">
                <div class="info-row">
                    <span class="label">FECHA:</span>
                    <span class="value">{{ $solicitud->created_at->format('d/m/Y H:i') }}</span>
                </div>
                
                <div class="categoria-row">
                    <div>
                        <span class="label">CATEGORÍA:</span>
                        <span class="value">{{ $solicitud->categoria ? $solicitud->categoria->nombre : 'N/A' }}</span>
                    </div>
                    <div>
                        <span class="label">PRIORIDAD:</span>
                        <span class="prioridad-badge prioridad-{{ $solicitud->prioridad }}">{{ strtoupper($solicitud->prioridad) }}</span>
                    </div>
                </div>

                <div class="info-row">
                    <span class="label">CIUDADANO:</span>
                    <span class="value">{{ $solicitud->ciudadano ? trim($solicitud->ciudadano->{'1er_nombre'} . ' ' . $solicitud->ciudadano->{'1er_apellido'}) : 'N/A' }}</span>
                </div>

                <div class="info-row">
                    <span class="label">IDENTIFICACIÓN:</span>
                    <span class="value">{{ $solicitud->ciudadano ? $solicitud->ciudadano->numero_identificacion : 'N/A' }}</span>
                </div>

                <div class="info-row">
                    <span class="label">ESTADO:</span>
                    <span class="value">{{ $solicitud->estado ? $solicitud->estado->nombre : 'Recibida' }}</span>
                </div>
            </div>

            <div class="asunto-section">
                <div class="label">ASUNTO:</div>
                <div class="text">{{ $solicitud->asunto }}</div>
            </div>

            <div class="footer">
                <div class="ubicacion-section">
                    <div class="label">UBICACIÓN:</div>
                    <div class="text">{{ $solicitud->ubicacion ?? 'No especificada' }}</div>
                </div>
                <div class="qr-box">
                    QR
                </div>
            </div>
        </div>
    </div>

    <script>
        // Auto-imprimir al cargar (opcional)
        // window.onload = function() { window.print(); }
    </script>
</body>
</html>
