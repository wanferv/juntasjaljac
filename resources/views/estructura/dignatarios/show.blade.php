@extends('layouts.tabler')

@section('content')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Estructura Organizativa</div>
                <h2 class="page-title">
                    <i class="ti ti-user me-2"></i>Detalle del Dignatario
                </h2>
            </div>
            <div class="col-auto ms-auto">
                <div class="btn-list">
                    <a href="{{ route('dignatarios.index') }}" class="btn btn-outline-secondary">
                        <i class="ti ti-arrow-left me-1"></i>
                        Volver
                    </a>
                    @if($dignatario->estado === 'activo')
                    <a href="{{ route('dignatarios.edit', $dignatario->id) }}" class="btn btn-primary">
                        <i class="ti ti-edit me-1"></i>
                        Editar
                    </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="ti ti-check me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Información General</h3>
                        <div class="ms-auto">
                            @if($dignatario->estado === 'activo')
                            <span class="badge bg-success">Activo</span>
                            @elseif($dignatario->estado === 'inactivo')
                            <span class="badge bg-secondary">Inactivo</span>
                            @else
                            <span class="badge bg-warning">{{ ucfirst($dignatario->estado) }}</span>
                            @endif
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label text-secondary">Junta</label>
                                <div class="fw-bold">{{ $dignatario->junta->name }}</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-secondary">Periodo</label>
                                <div class="fw-bold">{{ $dignatario->periodo->nombre }}</div>
                                <small class="text-muted">
                                    {{ \Carbon\Carbon::parse($dignatario->periodo->fecha_inicio)->format('d/m/Y') }} - 
                                    {{ \Carbon\Carbon::parse($dignatario->periodo->fecha_fin)->format('d/m/Y') }}
                                </small>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label text-secondary">Ciudadano</label>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        {{ substr($dignatario->nombre_completo, 0, 2) }}
                                    </div>
                                    <div>
                                        <div class="fw-bold">{{ $dignatario->nombre_completo }}</div>
                                        <small class="text-muted">{{ $dignatario->ciudadano->numero_identificacion }}</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-secondary">Contacto</label>
                                @if($dignatario->ciudadano->celular)
                                <div><i class="ti ti-phone me-1"></i>{{ $dignatario->ciudadano->celular }}</div>
                                @endif
                                @if($dignatario->ciudadano->correo)
                                <div><i class="ti ti-mail me-1"></i>{{ $dignatario->ciudadano->correo }}</div>
                                @endif
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label text-secondary">Cargo</label>
                                <div class="d-flex align-items-center">
                                    <span class="badge bg-primary me-2">Nivel {{ $dignatario->cargo->nivel_jerarquico }}</span>
                                    <span class="fw-bold">{{ $dignatario->cargo->nombre }}</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-secondary">Comisión</label>
                                @if($dignatario->comision)
                                <div>
                                    <i class="{{ $dignatario->comision->icono }} me-1" style="color: {{ $dignatario->comision->color }}"></i>
                                    {{ $dignatario->comision->nombre }}
                                </div>
                                @else
                                <div class="text-muted">No asignada</div>
                                @endif
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label text-secondary">Fecha de Posesión</label>
                                <div class="fw-bold">{{ \Carbon\Carbon::parse($dignatario->fecha_posesion)->format('d/m/Y') }}</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-secondary">Tiempo en el Cargo</label>
                                <div class="fw-bold">{{ $dignatario->tiempo_en_cargo }}</div>
                            </div>
                        </div>

                        @if($dignatario->fecha_retiro)
                        <div class="alert alert-warning">
                            <h4 class="alert-title">Cargo Finalizado</h4>
                            <div class="row">
                                <div class="col-md-4">
                                    <strong>Fecha de Retiro:</strong><br>
                                    {{ \Carbon\Carbon::parse($dignatario->fecha_retiro)->format('d/m/Y') }}
                                </div>
                                <div class="col-md-4">
                                    <strong>Motivo:</strong><br>
                                    {{ ucfirst(str_replace('_', ' ', $dignatario->motivo_retiro)) }}
                                </div>
                                <div class="col-md-4">
                                    <strong>Duración Total:</strong><br>
                                    {{ \Carbon\Carbon::parse($dignatario->fecha_posesion)->diffForHumans(\Carbon\Carbon::parse($dignatario->fecha_retiro), true) }}
                                </div>
                            </div>
                        </div>
                        @endif

                        @if($dignatario->observaciones)
                        <div class="mb-3">
                            <label class="form-label text-secondary">Observaciones</label>
                            <div class="card card-body bg-light">
                                {{ $dignatario->observaciones }}
                            </div>
                        </div>
                        @endif

                        @if($dignatario->documento_nombramiento)
                        <div class="mb-3">
                            <label class="form-label text-secondary">Documento de Nombramiento</label>
                            <div>
                                <a href="{{ Storage::url($dignatario->documento_nombramiento) }}" target="_blank" class="btn btn-outline-primary">
                                    <i class="ti ti-file-text me-1"></i>
                                    Descargar Documento
                                </a>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Timeline de auditoría -->
                <div class="card mt-3">
                    <div class="card-header">
                        <h3 class="card-title">Historial de Cambios</h3>
                    </div>
                    <div class="card-body">
                        <ul class="timeline">
                            <li class="timeline-item">
                                <div class="timeline-point timeline-point-primary"></div>
                                <div class="timeline-event">
                                    <div class="timeline-event-time">{{ $dignatario->created_at->format('d/m/Y H:i') }}</div>
                                    <div class="timeline-event-icon">
                                        <i class="ti ti-user-plus"></i>
                                    </div>
                                    <div>
                                        <strong>Registro creado</strong>
                                        <div class="text-secondary small">Por: {{ $dignatario->creador->name ?? 'Sistema' }}</div>
                                    </div>
                                </div>
                            </li>
                            @if($dignatario->updated_at != $dignatario->created_at)
                            <li class="timeline-item">
                                <div class="timeline-point"></div>
                                <div class="timeline-event">
                                    <div class="timeline-event-time">{{ $dignatario->updated_at->format('d/m/Y H:i') }}</div>
                                    <div class="timeline-event-icon">
                                        <i class="ti ti-edit"></i>
                                    </div>
                                    <div>
                                        <strong>Última actualización</strong>
                                    </div>
                                </div>
                            </li>
                            @endif
                            @if($dignatario->fecha_retiro)
                            <li class="timeline-item">
                                <div class="timeline-point timeline-point-warning"></div>
                                <div class="timeline-event">
                                    <div class="timeline-event-time">{{ \Carbon\Carbon::parse($dignatario->fecha_retiro)->format('d/m/Y') }}</div>
                                    <div class="timeline-event-icon">
                                        <i class="ti ti-player-stop"></i>
                                    </div>
                                    <div>
                                        <strong>Cargo finalizado</strong>
                                        <div class="text-secondary small">Motivo: {{ ucfirst(str_replace('_', ' ', $dignatario->motivo_retiro)) }}</div>
                                    </div>
                                </div>
                            </li>
                            @endif
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Acciones</h3>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            @if($dignatario->estado === 'activo')
                            <a href="{{ route('dignatarios.edit', $dignatario->id) }}" class="btn btn-primary">
                                <i class="ti ti-edit me-1"></i>
                                Editar Información
                            </a>
                            @endif
                            <a href="{{ route('organigrama.index', ['junta' => $dignatario->id_junta, 'periodo' => $dignatario->id_periodo]) }}" 
                               class="btn btn-outline-primary">
                                <i class="ti ti-sitemap me-1"></i>
                                Ver Organigrama
                            </a>
                            @if($dignatario->estado === 'activo')
                            <form method="POST" action="{{ route('dignatarios.destroy', $dignatario->id) }}" id="formEliminar">
                                @csrf
                                @method('DELETE')
                                <button type="button" onclick="confirmarEliminacion()" class="btn btn-outline-danger w-100">
                                    <i class="ti ti-trash me-1"></i>
                                    Eliminar Registro
                                </button>
                            </form>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="card mt-3">
                    <div class="card-header">
                        <h3 class="card-title">Información Adicional</h3>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label text-secondary">Estado del Periodo</label>
                            <div>
                                @if($dignatario->periodo->esta_vigente)
                                <span class="badge bg-success">Vigente</span>
                                @else
                                <span class="badge bg-secondary">No vigente</span>
                                @endif
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-secondary">Cargo Obligatorio</label>
                            <div>
                                @if($dignatario->cargo->es_obligatorio)
                                <i class="ti ti-check text-success me-1"></i>Sí
                                @else
                                <i class="ti ti-x text-danger me-1"></i>No
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function confirmarEliminacion() {
    Swal.fire({
        title: '¿Eliminar dignatario?',
        text: 'Esta acción no se puede deshacer.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d63939',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('formEliminar').submit();
        }
    });
}
</script>
@endpush
@endsection
