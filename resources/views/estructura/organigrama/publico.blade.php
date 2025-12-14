<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Organigrama - {{ $junta->name }}</title>
    <link href="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0-beta17/dist/css/tabler.min.css" rel="stylesheet"/>
    <link href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@2.40.0/tabler-icons.min.css" rel="stylesheet"/>
    <style>
        body { background-color: #f4f6fa; }
        .organigrama-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 3rem 0;
            margin-bottom: 2rem;
        }
        .avatar { text-transform: uppercase; }
        .card-hover:hover { transform: translateY(-5px); transition: all 0.3s; box-shadow: 0 4px 12px rgba(0,0,0,0.15); }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="organigrama-header">
        <div class="container-xl">
            <div class="text-center">
                <h1 class="display-5 fw-bold mb-2">
                    <i class="ti ti-sitemap me-2"></i>{{ $junta->name }}
                </h1>
                <p class="lead mb-0">Organigrama Oficial - {{ $periodo->nombre }}</p>
                <p class="opacity-75 small">{{ \Carbon\Carbon::parse($periodo->fecha_inicio)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($periodo->fecha_fin)->format('d/m/Y') }}</p>
            </div>
        </div>
    </div>

    <div class="container-xl pb-5">
        @if($organigrama['mesa_directiva']->isEmpty() && $organigrama['comisiones']->isEmpty())
        <!-- Sin datos -->
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="ti ti-users-off icon icon-lg text-muted mb-3" style="font-size: 4rem;"></i>
                <h3 class="text-muted">No hay dignatarios registrados</h3>
                <p class="text-secondary">Este periodo aún no tiene estructura organizativa definida.</p>
            </div>
        </div>
        @else
        <!-- Mesa Directiva -->
        @if($organigrama['mesa_directiva']->isNotEmpty())
        <div class="mb-5">
            <h2 class="mb-4">
                <i class="ti ti-crown text-warning me-2"></i>
                Mesa Directiva
            </h2>
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                @foreach($organigrama['mesa_directiva'] as $dignatario)
                <div class="col">
                    <div class="card card-hover h-100">
                        <div class="card-body text-center">
                            @php
                                $colors = [1 => '#206bc4', 2 => '#4299e1', 3 => '#2fb344', 4 => '#f76707', 5 => '#d63939'];
                                $color = $colors[$dignatario->cargo->nivel_jerarquico] ?? '#6c757d';
                            @endphp
                            <div class="avatar avatar-xl mb-3 mx-auto" style="background-color: {{ $color }}; color: white;">
                                {{ substr($dignatario->nombre_completo, 0, 2) }}
                            </div>
                            <h3 class="card-title mb-1">{{ $dignatario->nombre_completo }}</h3>
                            <div class="text-secondary mb-2">{{ $dignatario->ciudadano->numero_identificacion }}</div>
                            <div class="badge bg-primary mb-3">{{ $dignatario->cargo->nombre }}</div>
                            <div class="small text-muted">
                                <div><i class="ti ti-calendar me-1"></i>Desde {{ \Carbon\Carbon::parse($dignatario->fecha_posesion)->format('d/m/Y') }}</div>
                                @if($dignatario->ciudadano->celular)
                                <div><i class="ti ti-phone me-1"></i>{{ $dignatario->ciudadano->celular }}</div>
                                @endif
                                @if($dignatario->ciudadano->correo)
                                <div><i class="ti ti-mail me-1"></i>{{ $dignatario->ciudadano->correo }}</div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Comisiones -->
        @if($organigrama['comisiones']->isNotEmpty())
        <h2 class="mb-4">
            <i class="ti ti-users-group me-2"></i>
            Comisiones
        </h2>
        @foreach($organigrama['comisiones'] as $comisionData)
        <div class="card mb-4">
            <div class="card-header" style="background-color: {{ $comisionData['comision']->color }}20;">
                <h3 class="card-title" style="color: {{ $comisionData['comision']->color }};">
                    <i class="{{ $comisionData['comision']->icono }} me-2"></i>
                    {{ $comisionData['comision']->nombre }}
                </h3>
                <div class="ms-auto">
                    <span class="badge" style="background-color: {{ $comisionData['comision']->color }};">
                        {{ count($comisionData['miembros']) }} miembro(s)
                    </span>
                </div>
            </div>
            <div class="card-body">
                <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-3">
                    @foreach($comisionData['miembros'] as $miembro)
                    <div class="col">
                        <div class="card card-sm card-hover">
                            <div class="card-body p-3 text-center">
                                <div class="avatar avatar-md mb-2 mx-auto" style="background-color: {{ $comisionData['comision']->color }};">
                                    {{ substr($miembro->nombre_completo, 0, 2) }}
                                </div>
                                <div class="fw-bold small">{{ $miembro->nombre_completo }}</div>
                                <div class="text-secondary small">{{ $miembro->cargo->nombre }}</div>
                                @if($miembro->ciudadano->celular)
                                <div class="text-muted small mt-1">
                                    <i class="ti ti-phone"></i> {{ $miembro->ciudadano->celular }}
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endforeach
        @endif
        @endif

        <!-- Footer -->
        <div class="text-center mt-5 text-muted small">
            <p>Generado automáticamente por el Sistema de Gestión Única Poblacional</p>
            <p>Última actualización: {{ now()->format('d/m/Y H:i') }}</p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0-beta17/dist/js/tabler.min.js"></script>
</body>
</html>
