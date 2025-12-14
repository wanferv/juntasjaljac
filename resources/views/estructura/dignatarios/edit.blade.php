@extends('layouts.tabler')

@section('content')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Estructura Organizativa</div>
                <h2 class="page-title">
                    <i class="ti ti-user-edit me-2"></i>Editar Dignatario
                </h2>
            </div>
            <div class="col-auto ms-auto">
                <a href="{{ route('dignatarios.index') }}" class="btn btn-outline-secondary">
                    <i class="ti ti-arrow-left me-1"></i>
                    Volver
                </a>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="ti ti-alert-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        <form method="POST" action="{{ route('dignatarios.update', $dignatario->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Información del Dignatario</h3>
                        </div>
                        <div class="card-body">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label required">Junta</label>
                                    <select name="id_junta" class="form-select @error('id_junta') is-invalid @enderror" required>
                                        @foreach($juntas as $junta)
                                        <option value="{{ $junta->id }}" {{ old('id_junta', $dignatario->id_junta) == $junta->id ? 'selected' : '' }}>
                                            {{ $junta->name }}
                                        </option>
                                        @endforeach
                                    </select>
                                    @error('id_junta')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label required">Periodo</label>
                                    <select name="id_periodo" class="form-select @error('id_periodo') is-invalid @enderror" required>
                                        @foreach($periodos as $periodo)
                                        <option value="{{ $periodo->id }}" {{ old('id_periodo', $dignatario->id_periodo) == $periodo->id ? 'selected' : '' }}>
                                            {{ $periodo->nombre }}
                                        </option>
                                        @endforeach
                                    </select>
                                    @error('id_periodo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Ciudadano</label>
                                <input type="text" class="form-control" value="{{ $dignatario->nombre_completo }}" readonly>
                                <small class="form-hint">No es posible cambiar el ciudadano. Para reasignar, finalice este cargo y cree uno nuevo.</small>
                                <input type="hidden" name="id_ciudadano" value="{{ $dignatario->id_ciudadano }}">
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label required">Cargo</label>
                                    <select name="id_cargo" class="form-select @error('id_cargo') is-invalid @enderror" required>
                                        @foreach($cargos as $cargo)
                                        <option value="{{ $cargo->id }}" {{ old('id_cargo', $dignatario->id_cargo) == $cargo->id ? 'selected' : '' }}>
                                            {{ $cargo->nombre }}
                                        </option>
                                        @endforeach
                                    </select>
                                    @error('id_cargo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Comisión</label>
                                    <select name="id_comision" class="form-select @error('id_comision') is-invalid @enderror">
                                        <option value="">Ninguna</option>
                                        @foreach($comisiones as $comision)
                                        <option value="{{ $comision->id }}" {{ old('id_comision', $dignatario->id_comision) == $comision->id ? 'selected' : '' }}>
                                            {{ $comision->nombre }}
                                        </option>
                                        @endforeach
                                    </select>
                                    @error('id_comision')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label required">Fecha de Posesión</label>
                                    <input type="date" name="fecha_posesion" class="form-control @error('fecha_posesion') is-invalid @enderror" 
                                           value="{{ old('fecha_posesion', $dignatario->fecha_posesion) }}" required>
                                    @error('fecha_posesion')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Estado</label>
                                    <input type="text" class="form-control" value="{{ ucfirst($dignatario->estado) }}" readonly>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Documento de Nombramiento (PDF)</label>
                                @if($dignatario->documento_nombramiento)
                                <div class="mb-2">
                                    <a href="{{ Storage::url($dignatario->documento_nombramiento) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                        <i class="ti ti-file-text me-1"></i>
                                        Ver documento actual
                                    </a>
                                </div>
                                @endif
                                <input type="file" name="documento_nombramiento" class="form-control @error('documento_nombramiento') is-invalid @enderror" 
                                       accept=".pdf">
                                <small class="form-hint">Subir nuevo documento reemplazará el actual (máx. 5MB)</small>
                                @error('documento_nombramiento')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Observaciones</label>
                                <textarea name="observaciones" class="form-control @error('observaciones') is-invalid @enderror" 
                                          rows="3">{{ old('observaciones', $dignatario->observaciones) }}</textarea>
                                @error('observaciones')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="card-footer text-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="ti ti-check me-1"></i>
                                Guardar Cambios
                            </button>
                        </div>
                    </div>

                    @if($dignatario->estado === 'activo')
                    <div class="card mt-3">
                        <div class="card-header bg-warning-lt">
                            <h3 class="card-title">Finalizar Cargo</h3>
                        </div>
                        <div class="card-body">
                            <p class="text-secondary">Si el dignatario ya no ejerce este cargo, puede finalizarlo registrando la fecha y motivo de retiro.</p>
                            <form method="POST" action="{{ route('dignatarios.finalizar', $dignatario->id) }}" id="formFinalizar">
                                @csrf
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label required">Fecha de Retiro</label>
                                        <input type="date" name="fecha_retiro" class="form-control" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label required">Motivo</label>
                                        <select name="motivo_retiro" class="form-select" required>
                                            <option value="">Seleccione...</option>
                                            <option value="culminacion">Culminación de período</option>
                                            <option value="renuncia">Renuncia voluntaria</option>
                                            <option value="destitucion">Destitución</option>
                                            <option value="fallecimiento">Fallecimiento</option>
                                            <option value="otro">Otro</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Observaciones del retiro</label>
                                    <textarea name="observaciones_retiro" class="form-control" rows="2"></textarea>
                                </div>
                                <button type="button" onclick="confirmarFinalizacion()" class="btn btn-warning">
                                    <i class="ti ti-player-stop me-1"></i>
                                    Finalizar Cargo
                                </button>
                            </form>
                        </div>
                    </div>
                    @endif
                </div>

                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Información del Ciudadano</h3>
                        </div>
                        <div class="card-body">
                            <div class="mb-2">
                                <strong>Nombre:</strong><br>
                                {{ $dignatario->nombre_completo }}
                            </div>
                            <div class="mb-2">
                                <strong>Documento:</strong><br>
                                {{ $dignatario->ciudadano->numero_identificacion }}
                            </div>
                            @if($dignatario->ciudadano->celular)
                            <div class="mb-2">
                                <strong>Celular:</strong><br>
                                {{ $dignatario->ciudadano->celular }}
                            </div>
                            @endif
                            @if($dignatario->ciudadano->correo)
                            <div class="mb-2">
                                <strong>Correo:</strong><br>
                                {{ $dignatario->ciudadano->correo }}
                            </div>
                            @endif
                        </div>
                    </div>

                    <div class="card mt-3">
                        <div class="card-header">
                            <h3 class="card-title">Historial del Cargo</h3>
                        </div>
                        <div class="card-body">
                            <div class="mb-2">
                                <strong>Tiempo en el cargo:</strong><br>
                                {{ $dignatario->tiempo_en_cargo }}
                            </div>
                            <div class="mb-2">
                                <strong>Creado por:</strong><br>
                                {{ $dignatario->creador->name ?? 'Sistema' }}
                            </div>
                            <div class="mb-2">
                                <strong>Fecha de creación:</strong><br>
                                {{ $dignatario->created_at->format('d/m/Y H:i') }}
                            </div>
                            @if($dignatario->updated_at != $dignatario->created_at)
                            <div class="mb-2">
                                <strong>Última actualización:</strong><br>
                                {{ $dignatario->updated_at->format('d/m/Y H:i') }}
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function confirmarFinalizacion() {
    Swal.fire({
        title: '¿Finalizar cargo?',
        text: 'Esta acción marcará el cargo como inactivo. No se puede deshacer.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d63939',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Sí, finalizar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('formFinalizar').submit();
        }
    });
}
</script>
@endpush
@endsection
