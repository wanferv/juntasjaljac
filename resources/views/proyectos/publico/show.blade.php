@extends('layouts.tabler')

@section('content')
<div class="container-xl py-4">
    <!-- Encabezado del proyecto -->
    <div class="page-header d-print-none mb-4">
        <div class="row align-items-center">
            <div class="col">
                <div class="d-flex align-items-center mb-2">
                    <a href="{{ route('proyectos.publico.index') }}" class="btn btn-ghost-secondary btn-sm me-2">
                        <i class="ti ti-arrow-left"></i>
                    </a>
                    <h2 class="page-title mb-0">{{ $proyecto->titulo }}</h2>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-{{ $proyecto->estado_color }}" style="color: white;">
                        {{ ucfirst(str_replace('_', ' ', $proyecto->estado)) }}
                    </span>
                    <span class="badge bg-secondary" style="color: white;">{{ $proyecto->prioridad }}</span>
                    @foreach($proyecto->categorias as $categoria)
                    <span class="badge" style="background-color: {{ $categoria->color ?? '#6c757d' }}; color: white;">
                        {{ $categoria->nombre }}
                    </span>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Columna principal -->
        <div class="col-lg-8">
            <!-- Información general -->
            <div class="card mb-3">
                <div class="card-header">
                    <h3 class="card-title">Información del Proyecto</h3>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <strong>Descripción:</strong>
                        <p class="text-muted mb-0">{{ $proyecto->descripcion }}</p>
                    </div>

                    @if($proyecto->objetivo)
                    <div class="mb-3">
                        <strong>Objetivo:</strong>
                        <p class="text-muted mb-0">{{ $proyecto->objetivo }}</p>
                    </div>
                    @endif

                    <div class="row">
                        <div class="col-md-6 mb-2">
                            <strong>Junta:</strong>
                            <p class="text-muted mb-0">{{ $proyecto->junta->name ?? 'N/A' }}</p>
                        </div>
                        @if($proyecto->comunidad)
                        <div class="col-md-6 mb-2">
                            <strong>Comunidad:</strong>
                            <p class="text-muted mb-0">{{ $proyecto->comunidad->name }}</p>
                        </div>
                        @endif
                        @if($proyecto->ubicacion)
                        <div class="col-md-12 mb-2">
                            <strong>Ubicación:</strong>
                            <p class="text-muted mb-0">{{ $proyecto->ubicacion }}</p>
                        </div>
                        @endif
                        @if($proyecto->responsable_nombre)
                        <div class="col-md-6">
                            <strong>Responsable:</strong>
                            <p class="text-muted mb-0">{{ $proyecto->responsable_nombre }}</p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Hitos del proyecto -->
            @if($proyecto->hitos->isNotEmpty())
            <div class="card mb-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="ti ti-list-check me-2"></i>
                        Hitos del Proyecto
                    </h3>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        @foreach($proyecto->hitos as $hito)
                        <div class="list-group-item">
                            <div class="row align-items-center">
                                <div class="col-auto">
                                    @if($hito->completado)
                                    <span class="badge bg-success" style="color: white;">
                                        <i class="ti ti-check"></i>
                                    </span>
                                    @else
                                    <span class="badge bg-secondary" style="color: white;">
                                        <i class="ti ti-clock"></i>
                                    </span>
                                    @endif
                                </div>
                                <div class="col">
                                    <strong>{{ $hito->titulo }}</strong>
                                    @if($hito->descripcion)
                                    <p class="text-muted small mb-0">{{ $hito->descripcion }}</p>
                                    @endif
                                    <small class="text-muted">
                                        Fecha prevista: {{ $hito->fecha_prevista->format('d/m/Y') }}
                                        @if($hito->fecha_completada)
                                        | Completado: {{ $hito->fecha_completada->format('d/m/Y') }}
                                        @endif
                                    </small>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            <!-- Documentos públicos -->
            @if($proyecto->documentos->isNotEmpty())
            <div class="card mb-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="ti ti-files me-2"></i>
                        Documentos
                    </h3>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        @foreach($proyecto->documentos as $doc)
                        <a href="{{ asset('storage/' . $doc->ruta_archivo) }}" target="_blank" class="list-group-item list-group-item-action">
                            <div class="row align-items-center">
                                <div class="col-auto">
                                    <i class="ti ti-file text-primary" style="font-size: 2rem;"></i>
                                </div>
                                <div class="col">
                                    <strong>{{ $doc->nombre }}</strong>
                                    @if($doc->descripcion)
                                    <p class="text-muted small mb-0">{{ $doc->descripcion }}</p>
                                    @endif
                                    <small class="text-muted">
                                        {{ $doc->tipo }} - {{ $doc->tamanio_formateado }}
                                    </small>
                                </div>
                                <div class="col-auto">
                                    <i class="ti ti-download"></i>
                                </div>
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            <!-- Comentarios -->
            <div class="card mb-3">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="ti ti-message-circle me-2"></i>
                        Comentarios ({{ $proyecto->comentarios->count() }})
                    </h3>
                </div>
                <div class="card-body">
                    @if(session('success'))
                    <div class="alert alert-success alert-dismissible">
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        {{ session('success') }}
                    </div>
                    @endif

                    <!-- Formulario de comentario -->
                    <form action="{{ route('proyectos.publico.comentar', encrypt($proyecto->id)) }}" method="POST" class="mb-4">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Tu comentario</label>
                            <textarea name="comentario" class="form-control @error('comentario') is-invalid @enderror" 
                                      rows="3" required placeholder="Escribe tu comentario aquí...">{{ old('comentario') }}</textarea>
                            @error('comentario')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        @guest
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nombre</label>
                                <input type="text" name="nombre_publico" class="form-control @error('nombre_publico') is-invalid @enderror" 
                                       value="{{ old('nombre_publico') }}" required>
                                @error('nombre_publico')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email (opcional)</label>
                                <input type="email" name="email" class="form-control" value="{{ old('email') }}">
                            </div>
                        </div>
                        @endguest

                        <button type="submit" class="btn btn-primary">
                            <i class="ti ti-send me-1"></i>
                            Enviar Comentario
                        </button>
                    </form>

                    <!-- Lista de comentarios -->
                    @forelse($proyecto->comentarios as $comentario)
                    <div class="card mb-2">
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-2">
                                <strong>{{ $comentario->nombre_autor }}</strong>
                                <small class="text-muted">{{ $comentario->created_at->diffForHumans() }}</small>
                            </div>
                            <p class="mb-0">{{ $comentario->comentario }}</p>

                            @if($comentario->respuestas->isNotEmpty())
                            <div class="mt-3 ms-4">
                                @foreach($comentario->respuestas as $respuesta)
                                <div class="card bg-light mb-2">
                                    <div class="card-body py-2">
                                        <div class="d-flex justify-content-between mb-1">
                                            <strong class="small">{{ $respuesta->nombre_autor }}</strong>
                                            <small class="text-muted">{{ $respuesta->created_at->diffForHumans() }}</small>
                                        </div>
                                        <p class="small mb-0">{{ $respuesta->comentario }}</p>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            @endif
                        </div>
                    </div>
                    @empty
                    <p class="text-muted text-center">Sé el primero en comentar</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Estadísticas -->
            <div class="card mb-3">
                <div class="card-header">
                    <h3 class="card-title">Estadísticas</h3>
                </div>
                <div class="card-body">
                    <!-- Progreso -->
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span>Avance del Proyecto</span>
                            <strong>{{ $proyecto->porcentaje_avance }}%</strong>
                        </div>
                        <div class="progress" style="height: 10px;">
                            <div class="progress-bar bg-primary" style="width: {{ $proyecto->porcentaje_avance }}%"></div>
                        </div>
                    </div>

                    @if($proyecto->presupuesto_estimado)
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span>Ejecución Presupuestal</span>
                            <strong>{{ $estadisticas['presupuesto_ejecutado_porcentaje'] }}%</strong>
                        </div>
                        <div class="progress" style="height: 10px;">
                            <div class="progress-bar bg-success" style="width: {{ $estadisticas['presupuesto_ejecutado_porcentaje'] }}%"></div>
                        </div>
                        <small class="text-muted">
                            ${{ number_format($proyecto->presupuesto_ejecutado, 0) }} / 
                            ${{ number_format($proyecto->presupuesto_estimado, 0) }}
                        </small>
                    </div>
                    @endif

                    @if($estadisticas['total_hitos'] > 0)
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span>Hitos Completados</span>
                            <strong>{{ $estadisticas['hitos_completados'] }}/{{ $estadisticas['total_hitos'] }}</strong>
                        </div>
                        <div class="progress" style="height: 10px;">
                            <div class="progress-bar bg-info" style="width: {{ $estadisticas['porcentaje_hitos'] }}%"></div>
                        </div>
                    </div>
                    @endif

                    <hr>

                    <!-- Calificación -->
                    <div class="text-center mb-3">
                        <h4 class="mb-1">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="ti ti-star{{ $i <= $estadisticas['calificacion_promedio'] ? '-filled' : '' }} text-warning" style="font-size: 1.5rem;"></i>
                            @endfor
                        </h4>
                        <p class="text-muted mb-0">
                            {{ $estadisticas['calificacion_promedio'] }} / 5 
                            <small>({{ $estadisticas['total_calificaciones'] }} calificaciones)</small>
                        </p>
                    </div>

                    <!-- Formulario de calificación -->
                    @auth
                    @if(!$yaCalificado)
                    <div id="calificacion-form">
                        <label class="form-label">Califica este proyecto</label>
                        <div class="d-flex justify-content-center mb-3">
                            @for($i = 1; $i <= 5; $i++)
                            <i class="ti ti-star star-rating" data-rating="{{ $i }}" 
                               style="font-size: 2rem; cursor: pointer; color: #ddd;"></i>
                            @endfor
                        </div>
                        <textarea id="comentario_breve" class="form-control mb-2" 
                                  placeholder="Comentario breve (opcional)" maxlength="500"></textarea>
                        <button id="btn-calificar" class="btn btn-primary w-100" disabled>
                            <i class="ti ti-star me-1"></i>
                            Enviar Calificación
                        </button>
                    </div>
                    @else
                    <div class="alert alert-info">
                        Ya has calificado este proyecto
                    </div>
                    @endif
                    @else
                    <div class="alert alert-warning">
                        <i class="ti ti-info-circle me-1"></i>
                        Inicia sesión para calificar
                    </div>
                    @endauth
                </div>
            </div>

            <!-- Fechas -->
            @if($proyecto->fecha_inicio || $proyecto->fecha_fin_estimada)
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Fechas</h3>
                </div>
                <div class="card-body">
                    @if($proyecto->fecha_inicio)
                    <div class="mb-2">
                        <i class="ti ti-calendar-event me-2 text-primary"></i>
                        <strong>Inicio:</strong> {{ $proyecto->fecha_inicio->format('d/m/Y') }}
                    </div>
                    @endif
                    @if($proyecto->fecha_fin_estimada)
                    <div class="mb-2">
                        <i class="ti ti-calendar-due me-2 text-warning"></i>
                        <strong>Fin estimado:</strong> {{ $proyecto->fecha_fin_estimada->format('d/m/Y') }}
                    </div>
                    @endif
                    @if($proyecto->fecha_fin_real)
                    <div>
                        <i class="ti ti-calendar-check me-2 text-success"></i>
                        <strong>Fin real:</strong> {{ $proyecto->fecha_fin_real->format('d/m/Y') }}
                    </div>
                    @endif
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

@auth
<script>
document.addEventListener('DOMContentLoaded', function() {
    let calificacionSeleccionada = 0;
    const stars = document.querySelectorAll('.star-rating');
    const btnCalificar = document.getElementById('btn-calificar');
    const comentarioBrev = document.getElementById('comentario_breve');
    const calificacionForm = document.getElementById('calificacion-form');

    // Validar que existan los elementos antes de usarlos
    if (!stars.length || !btnCalificar || !comentarioBrev || !calificacionForm) {
        return;
    }

    stars.forEach(star => {
        star.addEventListener('click', function() {
            calificacionSeleccionada = parseInt(this.dataset.rating);
            actualizarEstrellas();
            btnCalificar.disabled = false;
        });

        star.addEventListener('mouseenter', function() {
            const rating = parseInt(this.dataset.rating);
            stars.forEach((s, index) => {
                if (index < rating) {
                    s.classList.add('ti-star-filled');
                    s.classList.remove('ti-star');
                    s.style.color = '#f59f00';
                } else {
                    s.classList.remove('ti-star-filled');
                    s.classList.add('ti-star');
                    s.style.color = '#ddd';
                }
            });
        });
    });

    calificacionForm.addEventListener('mouseleave', actualizarEstrellas);

    function actualizarEstrellas() {
        stars.forEach((s, index) => {
            if (index < calificacionSeleccionada) {
                s.classList.add('ti-star-filled');
                s.classList.remove('ti-star');
                s.style.color = '#f59f00';
            } else {
                s.classList.remove('ti-star-filled');
                s.classList.add('ti-star');
                s.style.color = '#ddd';
            }
        });
    }

    btnCalificar.addEventListener('click', function() {
        if (calificacionSeleccionada === 0) return;

        fetch('{{ route("proyectos.publico.calificar", encrypt($proyecto->id)) }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                calificacion: calificacionSeleccionada,
                comentario_breve: comentarioBrev.value
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                Swal.fire({
                    icon: 'success',
                    title: '¡Gracias!',
                    text: data.message,
                    confirmButtonText: 'OK'
                }).then(() => {
                    location.reload();
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: data.error || data.message
                });
            }
        })
        .catch(error => {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Ocurrió un error al enviar la calificación'
            });
        });
    });
});
</script>
@endauth
@endsection
