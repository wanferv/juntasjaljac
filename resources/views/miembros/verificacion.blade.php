<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Validación de Credencial - Juntas</title>
    <link href="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0-beta17/dist/css/tabler.min.css" rel="stylesheet"/>
    <style>
        body {
            background-color: #f4f6fa;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .verification-card {
            max-width: 320px;
            width: 90%;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            background: white;
        }
        .status-header {
            padding: 30px 20px 60px;
            text-align: center;
            color: white;
        }
        .status-valid {
            background: linear-gradient(135deg, #2fb344 0%, #269036 100%);
        }
        .status-invalid {
            background: linear-gradient(135deg, #d63939 0%, #a82c2c 100%);
        }
        .profile-img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            border: 4px solid white;
            margin-top: -50px;
            object-fit: cover;
            background: #fff;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .card-content {
            padding: 0 20px 30px;
            text-align: center;
        }
        .info-item {
            margin-bottom: 12px;
            border-bottom: 1px solid #f0f0f0;
            padding-bottom: 8px;
        }
        .info-label {
            font-size: 0.7rem;
            text-transform: uppercase;
            color: #6c757d;
            font-weight: 600;
            margin-bottom: 2px;
        }
        .info-value {
            font-size: 0.95rem;
            color: #1f2d3d;
            font-weight: 500;
        }
    </style>
</head>
<body>
    <div class="verification-card">
        @if($miembro->id_estado_miembro == 1)
            <div class="status-header status-valid">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-circle-check" width="48" height="48" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                   <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                   <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0"></path>
                   <path d="M9 12l2 2l4 -4"></path>
                </svg>
                <h2 class="m-0 mt-2">Credencial Válida</h2>
                <p class="m-0 opacity-75">Miembro Activo</p>
            </div>
        @else
            <div class="status-header status-invalid">
                <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-alert-circle" width="48" height="48" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                   <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                   <path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0"></path>
                   <path d="M12 8v4"></path>
                   <path d="M12 16h.01"></path>
                </svg>
                <h2 class="m-0 mt-2">Credencial Inválida</h2>
                <p class="m-0 opacity-75">Miembro Inactivo o Suspendido</p>
            </div>
        @endif

        <div class="card-content">
            @if($miembro->anexo_foto)
                <img src="{{ asset('storage/' . $miembro->anexo_foto) }}" alt="Foto" class="profile-img">
            @else
                <div class="profile-img d-flex align-items-center justify-content-center bg-light text-muted">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-user" width="48" height="48" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                       <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                       <path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0"></path>
                       <path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"></path>
                    </svg>
                </div>
            @endif

            <div class="mt-4">
                <div class="info-item">
                    <div class="info-label">Nombre Completo</div>
                    <div class="info-value">
                        {{ $miembro->ciudadano['1er_nombre'] }} {{ $miembro->ciudadano['2do_nombre'] }} 
                        {{ $miembro->ciudadano['1er_apellido'] }} {{ $miembro->ciudadano['2do_apellido'] }}
                    </div>
                </div>

                <div class="info-item">
                    <div class="info-label">Identificación</div>
                    <div class="info-value">{{ $miembro->ciudadano['numero_identificacion'] }}</div>
                </div>

                <div class="info-item">
                    <div class="info-label">Organización</div>
                    <div class="info-value">{{ $miembro->junta->name }}</div>
                </div>

                <div class="info-item">
                    <div class="info-label">Cargo / Rol</div>
                    <div class="info-value">{{ $miembro->tipoMiembro->name ?? 'Miembro' }}</div>
                </div>

                <div class="info-item" style="border-bottom: none;">
                    <div class="info-label">Vigencia</div>
                    <div class="info-value">
                        {{ $miembro->fecha_inicio ? \Carbon\Carbon::parse($miembro->fecha_inicio)->format('d/m/Y') : 'N/A' }} 
                        - 
                        {{ $miembro->fecha_fin ? \Carbon\Carbon::parse($miembro->fecha_fin)->format('d/m/Y') : 'Indefinido' }}
                    </div>
                </div>
            </div>
            
            <div class="text-muted small mt-3">
                Validado el {{ now()->format('d/m/Y H:i:s') }}
            </div>
        </div>
    </div>
</body>
</html>