<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Credencial Digital</title>
    <style>
        @page {
            margin: 0px;
        }
        body {
            font-family: sans-serif;
            margin: 0px;
            padding: 0px;
        }
        .carnet {
            width: 100%;
            height: 100%;
            position: relative;
            overflow: hidden;
            background: #fff;
        }
        .header {
            background: #0b3a75;
            color: white;
            padding: 5px;
            text-align: center;
            height: 30px;
            box-sizing: border-box;
        }
        .header h2 {
            margin: 0;
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 1px;
            line-height: 1.2;
        }
        .header h3 {
            margin: 0;
            font-size: 7px;
            font-weight: normal;
            line-height: 1.2;
        }
        .content {
            padding: 5px;
            display: table;
            width: 100%;
            height: 105px; /* Fixed height for content area */
            box-sizing: border-box;
        }
        .photo-col {
            display: table-cell;
            width: 25%;
            vertical-align: middle;
            text-align: center;
            padding-left: 5px;
        }
        .info-col {
            display: table-cell;
            width: 45%;
            vertical-align: middle;
            padding-left: 8px;
        }
        .qr-col {
            display: table-cell;
            width: 30%;
            vertical-align: middle;
            text-align: center;
            padding-right: 5px;
        }
        .photo {
            width: 55px;
            height: 65px;
            object-fit: cover;
            border: 1px solid #0b3a75;
            border-radius: 3px;
            display: block;
            margin: 0 auto;
        }
        .field {
            margin-bottom: 3px;
        }
        .label {
            font-size: 6px;
            color: #666;
            text-transform: uppercase;
            display: block;
            margin-bottom: 1px;
        }
        .value {
            font-size: 8px;
            font-weight: bold;
            color: #333;
            display: block;
            line-height: 1.1;
        }
        .qr-container {
            width: 65px;
            height: 65px;
            display: inline-block;
        }
        .footer {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            background: #f1f1f1;
            height: 12px;
            font-size: 5px;
            text-align: center;
            line-height: 12px;
            color: #666;
        }
        .watermark {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
            font-size: 30px;
            color: rgba(0,0,0,0.03);
            z-index: 0;
            pointer-events: none;
            white-space: nowrap;
        }
    </style>
</head>
<body>
    <div class="carnet">
        <div class="watermark">JUNTAS COMUNALES</div>
        <div class="header">
            <div style="padding-top: 2px;">
                <h2>{{ $miembro->junta->name }}</h2>
                <h3>{{ $miembro->junta->tipoJunta->name ?? 'Junta de Acción Comunal' }}</h3>
            </div>
        </div>
        
        <div class="content">
            <div class="photo-col">
                @if($miembro->anexo_foto)
                    <img src="{{ public_path('storage/' . $miembro->anexo_foto) }}" class="photo" alt="Foto">
                @else
                    <div class="photo" style="background: #eee; display: flex; align-items: center; justify-content: center;">
                        <span style="font-size: 15px; color: #ccc;">?</span>
                    </div>
                @endif
            </div>
            <div class="info-col">
                <div class="field">
                    <span class="label">Nombre</span>
                    <span class="value">
                        {{ $miembro->ciudadano['1er_nombre'] }} {{ $miembro->ciudadano['1er_apellido'] }}
                    </span>
                </div>
                <div class="field">
                    <span class="label">Identificación</span>
                    <span class="value">{{ $miembro->ciudadano['numero_identificacion'] }}</span>
                </div>
                <div class="field">
                    <span class="label">Cargo / Rol</span>
                    <span class="value">{{ $miembro->tipoMiembro->name ?? 'Miembro' }}</span>
                </div>
                <div class="field">
                    <span class="label">Vigencia</span>
                    <span class="value">{{ $miembro->fecha_inicio ? \Carbon\Carbon::parse($miembro->fecha_inicio)->format('d/m/Y') : 'N/A' }} - {{ $miembro->fecha_fin ? \Carbon\Carbon::parse($miembro->fecha_fin)->format('d/m/Y') : 'Indefinido' }}</span>
                </div>
            </div>
            <div class="qr-col">
                <div class="qr-container">
                    <img src="data:image/svg+xml;base64,{{ $qrCode }}" width="100%" height="100%">
                </div>
            </div>
        </div>
        
        <div class="footer">
            Documento personal e intransferible • Escanee el QR para validar
        </div>
    </div>
</body>
</html>