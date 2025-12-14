@extends('layouts.tabler')

@section('content')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">
                    <a href="{{ route('proyectos.index') }}">Proyectos</a>
                </div>
                <h2 class="page-title">
                    <i class="ti ti-edit me-2"></i>Editar Proyecto
                </h2>
                <div class="text-secondary mt-1">{{ $proyecto->titulo }}</div>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="ti ti-alert-circle me-2"></i>
            <strong>Errores en el formulario:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        <form action="{{ route('proyectos.update', $proyecto->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="row">
                <!-- Columna izquierda -->
                <div class="col-lg-8">
                    <!-- Información básica -->
                    <div class="card mb-3">
                        <div class="card-header">
                            <h3 class="card-title">Información Básica</h3>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label required">Título del Proyecto</label>
                                <input type="text" name="titulo" class="form-control @error('titulo') is-invalid @enderror" 
                                    value="{{ old('titulo', $proyecto->titulo) }}" required>
                                @error('titulo')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label required">Descripción</label>
                                <textarea name="descripcion" rows="4" class="form-control @error('descripcion') is-invalid @enderror" 
                                    required>{{ old('descripcion', $proyecto->descripcion) }}</textarea>
                                @error('descripcion')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Objetivo</label>
                                <textarea name="objetivo" rows="3" class="form-control @error('objetivo') is-invalid @enderror">{{ old('objetivo', $proyecto->objetivo) }}</textarea>
                                @error('objetivo')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Ubicación</label>
                                <input type="text" name="ubicacion" class="form-control @error('ubicacion') is-invalid @enderror" 
                                    value="{{ old('ubicacion', $proyecto->ubicacion) }}" placeholder="Dirección o zona">
                                @error('ubicacion')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Presupuesto y fechas -->
                    <div class="card mb-3">
                        <div class="card-header">
                            <h3 class="card-title">Presupuesto y Cronograma</h3>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Presupuesto Estimado</label>
                                    <div class="input-group">
                                        <span class="input-group-text">$</span>
                                        <input type="number" name="presupuesto_estimado" class="form-control @error('presupuesto_estimado') is-invalid @enderror" 
                                            value="{{ old('presupuesto_estimado', $proyecto->presupuesto_estimado) }}" min="0" step="0.01">
                                    </div>
                                    @error('presupuesto_estimado')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Beneficiarios Estimados</label>
                                    <input type="number" name="beneficiarios_estimados" class="form-control @error('beneficiarios_estimados') is-invalid @enderror" 
                                        value="{{ old('beneficiarios_estimados', $proyecto->beneficiarios_estimados) }}" min="0">
                                    @error('beneficiarios_estimados')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Fecha de Inicio</label>
                                    <input type="date" name="fecha_inicio" class="form-control @error('fecha_inicio') is-invalid @enderror" 
                                        value="{{ old('fecha_inicio', $proyecto->fecha_inicio) }}">
                                    @error('fecha_inicio')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Fecha Fin Estimada</label>
                                    <input type="date" name="fecha_fin_estimada" class="form-control @error('fecha_fin_estimada') is-invalid @enderror" 
                                        value="{{ old('fecha_fin_estimada', $proyecto->fecha_fin_estimada) }}">
                                    @error('fecha_fin_estimada')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Responsable -->
                    <div class="card mb-3">
                        <div class="card-header">
                            <h3 class="card-title">Responsable del Proyecto</h3>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nombre del Responsable</label>
                                    <input type="text" name="responsable_nombre" class="form-control @error('responsable_nombre') is-invalid @enderror" 
                                        value="{{ old('responsable_nombre', $proyecto->responsable_nombre) }}">
                                    @error('responsable_nombre')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Contacto del Responsable</label>
                                    <input type="text" name="responsable_contacto" class="form-control @error('responsable_contacto') is-invalid @enderror" 
                                        value="{{ old('responsable_contacto', $proyecto->responsable_contacto) }}" placeholder="Teléfono o email">
                                    @error('responsable_contacto')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Columna derecha -->
                <div class="col-lg-4">
                    <!-- Clasificación -->
                    <div class="card mb-3">
                        <div class="card-header">
                            <h3 class="card-title">Clasificación</h3>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label required">Junta</label>
                                <select name="id_junta" class="form-select @error('id_junta') is-invalid @enderror" required>
                                    <option value="">Seleccione...</option>
                                    @foreach($juntas as $junta)
                                    <option value="{{ $junta->id }}" {{ old('id_junta', $proyecto->id_junta) == $junta->id ? 'selected' : '' }}>
                                        {{ $junta->name }}
                                    </option>
                                    @endforeach
                                </select>
                                @error('id_junta')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Comunidad</label>
                                <select name="id_comunidad" class="form-select @error('id_comunidad') is-invalid @enderror">
                                    <option value="">Ninguna</option>
                                    @foreach($comunidades as $comunidad)
                                    <option value="{{ $comunidad->id }}" {{ old('id_comunidad', $proyecto->id_comunidad) == $comunidad->id ? 'selected' : '' }}>
                                        {{ $comunidad->name }}
                                    </option>
                                    @endforeach
                                </select>
                                @error('id_comunidad')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label required">Estado</label>
                                <select name="estado" class="form-select @error('estado') is-invalid @enderror" required>
                                    <option value="planificacion" {{ old('estado', $proyecto->estado) == 'planificacion' ? 'selected' : '' }}>Planificación</option>
                                    <option value="aprobado" {{ old('estado', $proyecto->estado) == 'aprobado' ? 'selected' : '' }}>Aprobado</option>
                                    <option value="en_ejecucion" {{ old('estado', $proyecto->estado) == 'en_ejecucion' ? 'selected' : '' }}>En Ejecución</option>
                                    <option value="pausado" {{ old('estado', $proyecto->estado) == 'pausado' ? 'selected' : '' }}>Pausado</option>
                                    <option value="completado" {{ old('estado', $proyecto->estado) == 'completado' ? 'selected' : '' }}>Completado</option>
                                    <option value="cancelado" {{ old('estado', $proyecto->estado) == 'cancelado' ? 'selected' : '' }}>Cancelado</option>
                                </select>
                                @error('estado')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label required">Prioridad</label>
                                <select name="prioridad" class="form-select @error('prioridad') is-invalid @enderror" required>
                                    <option value="baja" {{ old('prioridad', $proyecto->prioridad) == 'baja' ? 'selected' : '' }}>Baja</option>
                                    <option value="media" {{ old('prioridad', $proyecto->prioridad) == 'media' ? 'selected' : '' }}>Media</option>
                                    <option value="alta" {{ old('prioridad', $proyecto->prioridad) == 'alta' ? 'selected' : '' }}>Alta</option>
                                    <option value="critica" {{ old('prioridad', $proyecto->prioridad) == 'critica' ? 'selected' : '' }}>Crítica</option>
                                </select>
                                @error('prioridad')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Categorías</label>
                                <div class="form-selectgroup form-selectgroup-boxes d-flex flex-column">
                                    @foreach($categorias as $categoria)
                                    <label class="form-selectgroup-item flex-fill">
                                        <input type="checkbox" name="categorias[]" value="{{ $categoria->id }}" 
                                            class="form-selectgroup-input"
                                            {{ in_array($categoria->id, old('categorias', $proyecto->categorias->pluck('id')->toArray())) ? 'checked' : '' }}>
                                        <div class="form-selectgroup-label d-flex align-items-center p-2">
                                            <div class="me-2">
                                                <span style="font-size: 1.5rem;">{{ $categoria->icono }}</span>
                                            </div>
                                            <div class="form-selectgroup-label-content d-flex align-items-center">
                                                <div>
                                                    <div class="font-weight-medium">{{ $categoria->nombre }}</div>
                                                    @if($categoria->descripcion)
                                                    <div class="text-secondary small">{{ Str::limit($categoria->descripcion, 30) }}</div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </label>
                                    @endforeach
                                </div>
                                @error('categorias')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Visibilidad -->
                    <div class="card mb-3">
                        <div class="card-header">
                            <h3 class="card-title">Visibilidad</h3>
                        </div>
                        <div class="card-body">
                            <label class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="visible_publico" value="1" 
                                    {{ old('visible_publico', $proyecto->visible_publico) ? 'checked' : '' }}>
                                <span class="form-check-label">Visible para el público</span>
                            </label>
                            <small class="text-secondary d-block mt-2">
                                Si está activado, el proyecto se mostrará en la vista pública
                            </small>
                        </div>
                    </div>

                    <!-- Botones -->
                    <div class="card">
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="ti ti-check me-1"></i>Actualizar Proyecto
                                </button>
                                <a href="{{ route('proyectos.index') }}" class="btn btn-secondary">
                                    <i class="ti ti-x me-1"></i>Cancelar
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
