<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Votación Pública - {{ $votacion->titulo }}</title>
    <link href="https://cdn.jsdelivr.net/npm/@tabler/core@latest/dist/css/tabler.min.css" rel="stylesheet"/>
    <link href="https://cdn.jsdelivr.net/npm/@tabler/icons@latest/iconfont/tabler-icons.min.css" rel="stylesheet"/>
</head>
<body>
    <div class="page">
        <div class="page-wrapper">
            <div class="page-body">
                <div class="container-xl py-5">
                    <div class="row">
                        <div class="col-md-8 mx-auto">
                            <div class="text-center mb-4">
                                <h1 class="display-5">{{ config('app.name') }}</h1>
                                <p class="text-muted">Sistema de Votación Electrónica Segura</p>
                            </div>

                            <div class="card">
                                <div class="card-header">
                                    <div>
                                        <h3 class="card-title">{{ $votacion->titulo }}</h3>
                                        <p class="card-subtitle">{{ $votacion->descripcion }}</p>
                                    </div>
                                    <div class="card-actions">
                                        <span class="badge bg-success text-white">Votación Pública</span>
                                    </div>
                                </div>
                                <div class="card-body">
                                    @if($votacion->estado !== 'activa')
                                        <div class="alert alert-warning">
                                            <i class="ti ti-alert-circle me-2"></i>
                                            Esta votación no está activa en este momento.
                                        </div>
                                    @else
                                        <div id="votingArea">
                                            <h4 class="mb-3">Selecciona tu opción</h4>
                                            <form id="formVotarPublico">
                                                <div class="list-group mb-3">
                                                    @foreach($votacion->opciones as $opcion)
                                                    <label class="list-group-item list-group-item-action d-flex align-items-center cursor-pointer">
                                                        <input class="form-check-input me-3" type="radio" name="opcion_id" value="{{ $opcion->id }}" required>
                                                        <div>
                                                            <div class="font-weight-medium">{{ $opcion->nombre }}</div>
                                                            @if($opcion->descripcion)
                                                            <div class="text-muted small">{{ $opcion->descripcion }}</div>
                                                            @endif
                                                        </div>
                                                    </label>
                                                    @endforeach
                                                </div>
                                                
                                                <button type="submit" class="btn btn-primary w-100 btn-lg">
                                                    <i class="ti ti-check me-2"></i>
                                                    Emitir Voto
                                                </button>
                                            </form>
                                        </div>

                                        <div id="successArea" class="d-none">
                                            <div class="alert alert-success">
                                                <i class="ti ti-check me-2"></i>
                                                <strong>¡Voto registrado exitosamente!</strong>
                                                <p class="mb-0 mt-2">Tu voto ha sido registrado en Blockchain y no puede ser modificado.</p>
                                            </div>
                                            <div class="card bg-light">
                                                <div class="card-body">
                                                    <h5>Hash de verificación:</h5>
                                                    <code id="hashDisplay" class="small"></code>
                                                </div>
                                            </div>
                                        </div>
                                    @endif

                                    <div class="mt-4">
                                        <div class="small text-muted">
                                            <i class="ti ti-shield-lock me-1"></i>
                                            Tu voto será registrado en Blockchain para garantizar transparencia e inmutabilidad.
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer">
                                    <div class="row align-items-center">
                                        <div class="col">
                                            <small class="text-muted">
                                                Inicio: {{ \Carbon\Carbon::parse($votacion->fecha_inicio)->format('d/m/Y H:i') }}
                                            </small>
                                        </div>
                                        <div class="col-auto">
                                            <small class="text-muted">
                                                Fin: {{ \Carbon\Carbon::parse($votacion->fecha_fin)->format('d/m/Y H:i') }}
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@tabler/core@latest/dist/js/tabler.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.getElementById('formVotarPublico')?.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const opcionId = document.querySelector('input[name="opcion_id"]:checked')?.value;
            if (!opcionId) return;

            Swal.fire({
                title: '¿Confirmar voto?',
                text: "Esta acción es irreversible y quedará registrada en Blockchain.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Sí, votar',
                cancelButtonText: 'Cancelar',
                confirmButtonColor: '#206bc4'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch('/api/v1/votaciones/{{ $votacion->id }}/votar-publico', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({ opcion_id: opcionId })
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            document.getElementById('votingArea').classList.add('d-none');
                            document.getElementById('successArea').classList.remove('d-none');
                            document.getElementById('hashDisplay').textContent = data.hash;
                        } else {
                            Swal.fire('Error', data.message || 'No se pudo registrar el voto', 'error');
                        }
                    })
                    .catch(err => {
                        Swal.fire('Error', 'Ocurrió un error al procesar tu voto', 'error');
                    });
                }
            });
        });
    </script>
</body>
</html>
