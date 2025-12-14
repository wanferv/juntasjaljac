@extends('layouts.tabler')

@section('content')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Estructura Organizativa</div>
                <h2 class="page-title">
                    <i class="ti ti-user-plus me-2"></i>Registrar Dignatario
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

        <form method="POST" action="{{ route('dignatarios.store') }}" enctype="multipart/form-data">
            @csrf
            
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
                                        <option value="">Seleccione...</option>
                                        @foreach($juntas as $junta)
                                        <option value="{{ $junta->id }}" {{ old('id_junta') == $junta->id ? 'selected' : '' }}>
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
                                        <option value="">Seleccione...</option>
                                        @foreach($periodos as $periodo)
                                        <option value="{{ $periodo->id }}" {{ old('id_periodo') == $periodo->id ? 'selected' : '' }}>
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
                                <label class="form-label required">Ciudadano</label>
                                <select name="id_ciudadano" id="selectCiudadano" class="form-select @error('id_ciudadano') is-invalid @enderror" required>
                                    <option value="">Buscar ciudadano por nombre o documento...</option>
                                </select>
                                <small class="form-hint">Escriba para buscar el ciudadano</small>
                                @error('id_ciudadano')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label class="form-label required">Cargo</label>
                                    <select name="id_cargo" class="form-select @error('id_cargo') is-invalid @enderror" required>
                                        <option value="">Seleccione...</option>
                                        @foreach($cargos as $cargo)
                                        <option value="{{ $cargo->id }}" {{ old('id_cargo') == $cargo->id ? 'selected' : '' }}>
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
                                        <option value="{{ $comision->id }}" {{ old('id_comision') == $comision->id ? 'selected' : '' }}>
                                            {{ $comision->nombre }}
                                        </option>
                                        @endforeach
                                    </select>
                                    @error('id_comision')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label required">Fecha de Posesión</label>
                                <input type="date" name="fecha_posesion" class="form-control @error('fecha_posesion') is-invalid @enderror" 
                                       value="{{ old('fecha_posesion') }}" required>
                                @error('fecha_posesion')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Documento de Nombramiento (PDF)</label>
                                <input type="file" name="documento_nombramiento" class="form-control @error('documento_nombramiento') is-invalid @enderror" 
                                       accept=".pdf">
                                <small class="form-hint">Acta de posesión o nombramiento (máx. 5MB)</small>
                                @error('documento_nombramiento')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Observaciones</label>
                                <textarea name="observaciones" class="form-control @error('observaciones') is-invalid @enderror" 
                                          rows="3">{{ old('observaciones') }}</textarea>
                                @error('observaciones')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="card-footer text-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="ti ti-check me-1"></i>
                                Registrar Dignatario
                            </button>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Información</h3>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <h4>Validaciones</h4>
                                <ul class="list-unstyled small text-secondary">
                                    <li><i class="ti ti-check text-success me-1"></i> El cargo no debe estar ocupado</li>
                                    <li><i class="ti ti-check text-success me-1"></i> El ciudadano no debe tener otro cargo activo</li>
                                    <li><i class="ti ti-check text-success me-1"></i> El ciudadano debe estar registrado en el sistema</li>
                                </ul>
                            </div>
                            <div class="mb-3">
                                <h4>Cargos Principales</h4>
                                <ul class="list-unstyled small text-secondary">
                                    <li>1. Presidente</li>
                                    <li>2. Vicepresidente</li>
                                    <li>3. Tesorero</li>
                                    <li>4. Secretario</li>
                                    <li>5. Fiscal</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function() {
    $('#selectCiudadano').select2({
        theme: 'bootstrap-5',
        ajax: {
            url: '{{ route('dignatarios.buscar-ciudadano') }}',
            dataType: 'json',
            delay: 250,
            data: function (params) {
                return {
                    q: params.term
                };
            },
            processResults: function (data) {
                return {
                    results: data.results
                };
            },
            cache: true
        },
        minimumInputLength: 3,
        placeholder: 'Buscar ciudadano por nombre o documento...',
        allowClear: true
    });
});
</script>
@endpush
@endsection
