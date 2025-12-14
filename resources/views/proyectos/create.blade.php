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
                    <i class="ti ti-plus me-2"></i>Crear Nuevo Proyecto
                </h2>
            </div>
            <div class="col-auto ms-auto d-flex gap-2">
                <div class="text-muted small text-end me-3" style="line-height: 1.2;">
                    <div><strong>💡 Carga Inteligente con IA</strong></div>
                    <div class="text-muted">Sube un PDF/Word y la IA extrae los datos automáticamente</div>
                    <div class="text-muted"><small>(También puedes llenar el formulario manualmente)</small></div>
                </div>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCargarConIA">
                    <i class="ti ti-file-upload me-1"></i>
                    Cargar desde PDF/Word
                </button>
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

        <form action="{{ route('proyectos.store') }}" method="POST">
            @csrf
            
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
                                    value="{{ old('titulo') }}" required>
                                @error('titulo')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label required">Descripción</label>
                                <textarea name="descripcion" rows="4" class="form-control @error('descripcion') is-invalid @enderror" 
                                    required>{{ old('descripcion') }}</textarea>
                                @error('descripcion')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Objetivo</label>
                                <textarea name="objetivo" rows="3" class="form-control @error('objetivo') is-invalid @enderror">{{ old('objetivo') }}</textarea>
                                @error('objetivo')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Ubicación</label>
                                <input type="text" name="ubicacion" class="form-control @error('ubicacion') is-invalid @enderror" 
                                    value="{{ old('ubicacion') }}" placeholder="Dirección o zona">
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
                                            value="{{ old('presupuesto_estimado') }}" min="0" step="0.01">
                                    </div>
                                    @error('presupuesto_estimado')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Beneficiarios Estimados</label>
                                    <input type="number" name="beneficiarios_estimados" class="form-control @error('beneficiarios_estimados') is-invalid @enderror" 
                                        value="{{ old('beneficiarios_estimados') }}" min="0">
                                    @error('beneficiarios_estimados')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Fecha de Inicio</label>
                                    <input type="date" name="fecha_inicio" class="form-control @error('fecha_inicio') is-invalid @enderror" 
                                        value="{{ old('fecha_inicio') }}">
                                    @error('fecha_inicio')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Fecha Fin Estimada</label>
                                    <input type="date" name="fecha_fin_estimada" class="form-control @error('fecha_fin_estimada') is-invalid @enderror" 
                                        value="{{ old('fecha_fin_estimada') }}">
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
                                        value="{{ old('responsable_nombre') }}">
                                    @error('responsable_nombre')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Contacto del Responsable</label>
                                    <input type="text" name="responsable_contacto" class="form-control @error('responsable_contacto') is-invalid @enderror" 
                                        value="{{ old('responsable_contacto') }}" placeholder="Teléfono o email">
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
                                    <option value="{{ $junta->id }}" {{ old('id_junta') == $junta->id ? 'selected' : '' }}>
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
                                    <option value="{{ $comunidad->id }}" {{ old('id_comunidad') == $comunidad->id ? 'selected' : '' }}>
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
                                    <option value="planificacion" {{ old('estado') == 'planificacion' ? 'selected' : '' }}>Planificación</option>
                                    <option value="aprobado" {{ old('estado') == 'aprobado' ? 'selected' : '' }}>Aprobado</option>
                                    <option value="en_ejecucion" {{ old('estado') == 'en_ejecucion' ? 'selected' : '' }}>En Ejecución</option>
                                    <option value="pausado" {{ old('estado') == 'pausado' ? 'selected' : '' }}>Pausado</option>
                                    <option value="completado" {{ old('estado') == 'completado' ? 'selected' : '' }}>Completado</option>
                                    <option value="cancelado" {{ old('estado') == 'cancelado' ? 'selected' : '' }}>Cancelado</option>
                                </select>
                                @error('estado')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label required">Prioridad</label>
                                <select name="prioridad" class="form-select @error('prioridad') is-invalid @enderror" required>
                                    <option value="baja" {{ old('prioridad') == 'baja' ? 'selected' : '' }}>Baja</option>
                                    <option value="media" {{ old('prioridad', 'media') == 'media' ? 'selected' : '' }}>Media</option>
                                    <option value="alta" {{ old('prioridad') == 'alta' ? 'selected' : '' }}>Alta</option>
                                    <option value="critica" {{ old('prioridad') == 'critica' ? 'selected' : '' }}>Crítica</option>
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
                                            {{ in_array($categoria->id, old('categorias', [])) ? 'checked' : '' }}>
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
                                    {{ old('visible_publico', 1) ? 'checked' : '' }}>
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
                                    <i class="ti ti-check me-1"></i>Crear Proyecto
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

<!-- Modal Cargar con IA -->
<div class="modal fade" id="modalCargarConIA" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="ti ti-sparkles me-2"></i>
                    Cargar Proyecto con Inteligencia Artificial
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-info mb-3">
                    <i class="ti ti-info-circle me-2"></i>
                    <strong>¿Cómo funciona?</strong><br>
                    Sube un archivo PDF o Word con la información del proyecto y nuestra IA extraerá automáticamente 
                    los datos para prellenar el formulario. Solo deberás revisar y ajustar si es necesario.
                    <div class="mt-2 small">
                        <strong>Proveedor de IA:</strong> 
                        @if(config('services.ia.provider') === 'gemini')
                            <span class="badge bg-success">Google Gemini (Gratuito)</span>
                        @else
                            <span class="badge bg-primary">OpenAI GPT-4o-mini</span>
                        @endif
                    </div>
                </div>

                <div class="alert alert-warning mb-3">
                    <i class="ti ti-pencil me-2"></i>
                    <strong>¿No quieres usar IA?</strong><br>
                    No hay problema. Puedes cerrar este modal y llenar el formulario manualmente campo por campo.
                </div>

                <div id="dropZone" class="border border-2 border-dashed rounded p-5 text-center" 
                     style="cursor: pointer; transition: all 0.3s;">
                    <input type="file" id="archivoIA" accept=".pdf,.doc,.docx" style="display: none;">
                    <i class="ti ti-cloud-upload" style="font-size: 3rem; color: #0d6efd;"></i>
                    <h4 class="mt-3">Arrastra tu archivo aquí</h4>
                    <p class="text-muted mb-3">o haz clic para seleccionar</p>
                    <button type="button" class="btn btn-primary" id="btnSeleccionarArchivo">
                        <i class="ti ti-file-upload me-1"></i>Seleccionar Archivo
                    </button>
                    <p class="text-muted small mt-3 mb-0">
                        Formatos soportados: PDF, DOC, DOCX (Máximo 10MB)
                    </p>
                </div>

                <div id="archivoSeleccionado" class="mt-3" style="display: none;">
                    <div class="alert alert-secondary d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <i class="ti ti-file-text me-2" style="font-size: 1.5rem;"></i>
                            <div>
                                <div class="fw-bold" id="nombreArchivo"></div>
                                <div class="small text-muted" id="tamanoArchivo"></div>
                            </div>
                        </div>
                        <button type="button" class="btn btn-sm btn-danger" id="btnEliminarArchivo">
                            <i class="ti ti-x"></i>
                        </button>
                    </div>
                </div>

                <div id="procesamientoIA" class="mt-3" style="display: none;">
                    <div class="alert alert-info">
                        <div class="d-flex align-items-center">
                            <div class="spinner-border spinner-border-sm me-3" role="status"></div>
                            <div>
                                <strong>Procesando documento...</strong>
                                <div class="small">La IA está extrayendo la información. Esto puede tomar unos segundos.</div>
                            </div>
                        </div>
                        <div class="progress mt-2" style="height: 5px;">
                            <div class="progress-bar progress-bar-striped progress-bar-animated" 
                                 role="progressbar" style="width: 100%"></div>
                        </div>
                    </div>
                </div>

                <div id="resultadoIA" class="mt-3" style="display: none;">
                    <div class="alert alert-success">
                        <i class="ti ti-check-circle me-2"></i>
                        <strong>¡Información extraída exitosamente!</strong>
                        <p class="mb-0 mt-1 small">Los campos del formulario han sido prellenados. Cierra este modal para revisarlos.</p>
                    </div>
                </div>

                <div id="errorIA" class="mt-3" style="display: none;">
                    <div class="alert alert-danger">
                        <i class="ti ti-alert-circle me-2"></i>
                        <strong>Error al procesar el archivo</strong>
                        <p class="mb-0 mt-1 small" id="mensajeError"></p>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                <button type="button" class="btn btn-primary" id="btnProcesarIA" disabled>
                    <i class="ti ti-wand me-1"></i>Extraer Información
                </button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropZone = document.getElementById('dropZone');
    const archivoInput = document.getElementById('archivoIA');
    const btnSeleccionarArchivo = document.getElementById('btnSeleccionarArchivo');
    const btnProcesarIA = document.getElementById('btnProcesarIA');
    const btnEliminarArchivo = document.getElementById('btnEliminarArchivo');
    const archivoSeleccionado = document.getElementById('archivoSeleccionado');
    const nombreArchivo = document.getElementById('nombreArchivo');
    const tamanoArchivo = document.getElementById('tamanoArchivo');
    const procesamientoIA = document.getElementById('procesamientoIA');
    const resultadoIA = document.getElementById('resultadoIA');
    const errorIA = document.getElementById('errorIA');

    let archivoActual = null;

    // Drag & Drop
    dropZone.addEventListener('dragover', (e) => {
        e.preventDefault();
        dropZone.style.borderColor = '#0d6efd';
        dropZone.style.backgroundColor = '#f8f9fa';
    });

    dropZone.addEventListener('dragleave', () => {
        dropZone.style.borderColor = '#dee2e6';
        dropZone.style.backgroundColor = 'transparent';
    });

    dropZone.addEventListener('drop', (e) => {
        e.preventDefault();
        dropZone.style.borderColor = '#dee2e6';
        dropZone.style.backgroundColor = 'transparent';
        
        const files = e.dataTransfer.files;
        if (files.length > 0) {
            archivoInput.files = files;
            manejarArchivoSeleccionado(files[0]);
        }
    });

    // Click para seleccionar
    dropZone.addEventListener('click', () => {
        archivoInput.click();
    });

    btnSeleccionarArchivo.addEventListener('click', (e) => {
        e.stopPropagation();
        archivoInput.click();
    });

    archivoInput.addEventListener('change', (e) => {
        if (e.target.files.length > 0) {
            manejarArchivoSeleccionado(e.target.files[0]);
        }
    });

    btnEliminarArchivo.addEventListener('click', () => {
        archivoActual = null;
        archivoInput.value = '';
        archivoSeleccionado.style.display = 'none';
        dropZone.style.display = 'block';
        btnProcesarIA.disabled = true;
        resultadoIA.style.display = 'none';
        errorIA.style.display = 'none';
    });

    function manejarArchivoSeleccionado(archivo) {
        // Validar extensión
        const extensionesValidas = ['pdf', 'doc', 'docx'];
        const extension = archivo.name.split('.').pop().toLowerCase();
        
        if (!extensionesValidas.includes(extension)) {
            Swal.fire({
                icon: 'error',
                title: 'Archivo no válido',
                text: 'Solo se permiten archivos PDF, DOC o DOCX'
            });
            return;
        }

        // Validar tamaño (10MB)
        if (archivo.size > 10 * 1024 * 1024) {
            Swal.fire({
                icon: 'error',
                title: 'Archivo muy grande',
                text: 'El archivo no debe superar los 10MB'
            });
            return;
        }

        archivoActual = archivo;
        nombreArchivo.textContent = archivo.name;
        tamanoArchivo.textContent = formatearTamano(archivo.size);
        
        dropZone.style.display = 'none';
        archivoSeleccionado.style.display = 'block';
        btnProcesarIA.disabled = false;
        resultadoIA.style.display = 'none';
        errorIA.style.display = 'none';
    }

    function formatearTamano(bytes) {
        if (bytes < 1024) return bytes + ' B';
        if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(2) + ' KB';
        return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
    }

    // Procesar con IA
    btnProcesarIA.addEventListener('click', async () => {
        if (!archivoActual) return;

        procesamientoIA.style.display = 'block';
        resultadoIA.style.display = 'none';
        errorIA.style.display = 'none';
        btnProcesarIA.disabled = true;

        const formData = new FormData();
        formData.append('archivo', archivoActual);
        formData.append('_token', '{{ csrf_token() }}');

        try {
            const response = await fetch('{{ route("proyectos.extraer-ia") }}', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            });

            const data = await response.json();

            procesamientoIA.style.display = 'none';

            if (data.success) {
                resultadoIA.style.display = 'block';
                prellenarFormulario(data.datos);
                
                // Cerrar modal automáticamente después de 2 segundos
                setTimeout(() => {
                    bootstrap.Modal.getInstance(document.getElementById('modalCargarConIA')).hide();
                }, 2000);
            } else {
                errorIA.style.display = 'block';
                document.getElementById('mensajeError').textContent = data.error || 'Error desconocido';
                btnProcesarIA.disabled = false;
            }
        } catch (error) {
            procesamientoIA.style.display = 'none';
            errorIA.style.display = 'block';
            document.getElementById('mensajeError').textContent = 'Error de conexión. Por favor intente nuevamente.';
            btnProcesarIA.disabled = false;
        }
    });

    function prellenarFormulario(datos) {
        // Prellenar campos de texto
        if (datos.titulo) document.querySelector('input[name="titulo"]').value = datos.titulo;
        if (datos.descripcion) document.querySelector('textarea[name="descripcion"]').value = datos.descripcion;
        if (datos.objetivo) document.querySelector('textarea[name="objetivo"]').value = datos.objetivo;
        if (datos.ubicacion) document.querySelector('input[name="ubicacion"]').value = datos.ubicacion;
        if (datos.presupuesto_estimado) document.querySelector('input[name="presupuesto_estimado"]').value = datos.presupuesto_estimado;
        if (datos.beneficiarios_estimados) document.querySelector('input[name="beneficiarios_estimados"]').value = datos.beneficiarios_estimados;
        if (datos.fecha_inicio) document.querySelector('input[name="fecha_inicio"]').value = datos.fecha_inicio;
        if (datos.fecha_fin_estimada) document.querySelector('input[name="fecha_fin_estimada"]').value = datos.fecha_fin_estimada;
        if (datos.responsable_nombre) document.querySelector('input[name="responsable_nombre"]').value = datos.responsable_nombre;
        if (datos.responsable_contacto) document.querySelector('input[name="responsable_contacto"]').value = datos.responsable_contacto;

        // Prellenar selects
        if (datos.estado) document.querySelector('select[name="estado"]').value = datos.estado;
        if (datos.prioridad) document.querySelector('select[name="prioridad"]').value = datos.prioridad;

        // Prellenar categorías
        if (datos.categorias && Array.isArray(datos.categorias)) {
            datos.categorias.forEach(categoriaId => {
                const checkbox = document.querySelector(`input[name="categorias[]"][value="${categoriaId}"]`);
                if (checkbox) checkbox.checked = true;
            });
        }

        // Mostrar mensaje de éxito
        Swal.fire({
            icon: 'success',
            title: '¡Formulario prellenado!',
            text: 'Revisa la información extraída y completa los campos faltantes.',
            toast: true,
            position: 'top-end',
            timer: 3000,
            showConfirmButton: false
        });
    }
});
</script>
@endpush
