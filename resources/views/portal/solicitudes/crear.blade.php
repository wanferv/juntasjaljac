@extends('layouts.tabler')

@section('title', 'Nueva Solicitud')

@section('content')
<div class="page-header">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <h2 class="page-title">
                    <i class="fas fa-plus-circle me-2"></i>Nueva Solicitud
                </h2>
                <div class="text-muted mt-1">Complete el formulario para crear una nueva solicitud</div>
            </div>
            <div class="col-auto">
                <a href="{{ route('portal.solicitudes.dashboard') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Volver al Dashboard
                </a>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <form action="/api/v1/portal/solicitudes/crear" method="POST" id="formCrearSolicitud" enctype="multipart/form-data">
                            @csrf
                            
                            <div class="row">
                                <!-- Junta -->
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label required">Junta de Acción Comunal</label>
                                        <select class="form-select" name="junta_id" id="selectJunta" required>
                                            <option value="">Cargando juntas...</option>
                                        </select>
                                        <small class="text-muted">Selecciona la junta a la que diriges tu solicitud</small>
                                    </div>
                                </div>

                                <!-- Categoría -->
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label required">Categoría</label>
                                        <select class="form-select" name="categoria_id" id="selectCategoria" required>
                                            <option value="">Cargando categorías...</option>
                                        </select>
                                    </div>
                                </div>

                                <!-- Prioridad -->
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label required">Prioridad</label>
                                        <select class="form-select" name="prioridad" id="selectPrioridad" required>
                                            <option value="">Cargando prioridades...</option>
                                        </select>
                                        <small class="text-muted">Indica la urgencia de tu solicitud</small>
                                    </div>
                                </div>

                                <!-- Fecha Solicitud -->
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label required">Fecha de Solicitud</label>
                                        <input type="date" class="form-control" name="fecha_solicitud" 
                                               value="{{ date('Y-m-d') }}" required>
                                    </div>
                                </div>

                                <!-- Asunto -->
                                <div class="col-12">
                                    <div class="mb-3">
                                        <label class="form-label required">Asunto</label>
                                        <input type="text" class="form-control" name="asunto" 
                                               placeholder="Título breve de tu solicitud" required maxlength="255">
                                        <small class="text-muted">Máximo 255 caracteres</small>
                                    </div>
                                </div>

                                <!-- Descripción -->
                                <div class="col-12">
                                    <div class="mb-3">
                                        <label class="form-label required">Descripción Detallada</label>
                                        <textarea class="form-control" name="descripcion" rows="6" 
                                                  placeholder="Describe tu solicitud en detalle..." required></textarea>
                                        <small class="text-muted">Explica claramente qué necesitas</small>
                                    </div>
                                </div>

                                <!-- Ubicación -->
                                <div class="col-12">
                                    <div class="mb-3">
                                        <label class="form-label">Ubicación (Opcional)</label>
                                        <input type="text" class="form-control" name="ubicacion" 
                                               placeholder="Dirección o lugar específico relacionado con la solicitud">
                                    </div>
                                </div>

                                <!-- Adjuntos -->
                                <div class="col-12">
                                    <div class="mb-3">
                                        <label class="form-label">Archivos Adjuntos (Opcional)</label>
                                        <input type="file" class="form-control" name="adjuntos[]" 
                                               id="inputAdjuntos" multiple accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
                                        <small class="text-muted">
                                            Puedes adjuntar fotos, documentos PDF, Word, etc. Máximo 5 archivos de 5MB cada uno.
                                        </small>
                                        <div id="listaAdjuntos" class="mt-2"></div>
                                    </div>
                                </div>

                                <!-- Botones -->
                                <div class="col-12">
                                    <div class="d-flex justify-content-end gap-2">
                                        <a href="{{ route('portal.solicitudes.dashboard') }}" class="btn btn-secondary">
                                            <i class="fas fa-times me-2"></i>Cancelar
                                        </a>
                                        <button type="submit" class="btn btn-primary" id="btnEnviar">
                                            <i class="fas fa-paper-plane me-2"></i>Enviar Solicitud
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    cargarCatalogo();
    cargarJuntas();
    
    // Mostrar archivos seleccionados
    document.getElementById('inputAdjuntos').addEventListener('change', function(e) {
        const lista = document.getElementById('listaAdjuntos');
        lista.innerHTML = '';
        
        Array.from(e.target.files).forEach((file, index) => {
            const badge = document.createElement('span');
            badge.className = 'badge bg-info me-2 mb-2';
            badge.innerHTML = `<i class="fas fa-file me-1"></i>${file.name} (${(file.size / 1024).toFixed(1)} KB)`;
            lista.appendChild(badge);
        });
    });

    // Submit form
    document.getElementById('formCrearSolicitud').addEventListener('submit', function(e) {
        e.preventDefault();
        enviarSolicitud();
    });
});

async function cargarCatalogo() {
    try {
        const response = await fetch('/api/v1/portal/solicitudes/catalogo', {
            credentials: 'same-origin'
        });
        const data = await response.json();
        
        // Llenar categorías
        const selectCat = document.getElementById('selectCategoria');
        selectCat.innerHTML = '<option value="">Seleccione una categoría</option>';
        data.data.categorias.forEach(cat => {
            selectCat.innerHTML += `<option value="${cat.id}">${cat.nombre}</option>`;
        });
        
        // Llenar prioridades
        const selectPrio = document.getElementById('selectPrioridad');
        selectPrio.innerHTML = '<option value="">Seleccione una prioridad</option>';
        data.data.prioridades.forEach(prio => {
            selectPrio.innerHTML += `<option value="${prio.value}">${prio.label}</option>`;
        });
    } catch (error) {
        console.error('Error cargando catálogo:', error);
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Error al cargar las opciones. Por favor, recarga la página.',
            confirmButtonColor: '#d63939'
        });
    }
}

async function cargarJuntas() {
    try {
        const response = await fetch('/api/v1/portal/solicitudes/juntas', {
            credentials: 'same-origin'
        });
        const data = await response.json();
        
        const selectJunta = document.getElementById('selectJunta');
        selectJunta.innerHTML = '<option value="">Seleccione una junta</option>';
        data.data.forEach(junta => {
            selectJunta.innerHTML += `<option value="${junta.id}">${junta.nombre}</option>`;
        });
    } catch (error) {
        console.error('Error cargando juntas:', error);
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Error al cargar las juntas. Por favor, recarga la página.',
            confirmButtonColor: '#d63939'
        });
    }
}

async function enviarSolicitud() {
    const btnEnviar = document.getElementById('btnEnviar');
    btnEnviar.disabled = true;
    btnEnviar.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Enviando...';
    
    try {
        const form = document.getElementById('formCrearSolicitud');
        const formData = new FormData(form);
        
        const response = await fetch('/api/v1/portal/solicitudes/crear', {
            method: 'POST',
            body: formData,
            credentials: 'same-origin',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        });
        
        const data = await response.json();
        
        if (data.success) {
            await Swal.fire({
                icon: 'success',
                title: '¡Solicitud Creada!',
                html: `Tu solicitud ha sido creada exitosamente.<br><br><strong>Código:</strong> ${data.data.numero_solicitud}`,
                confirmButtonText: 'Ver Dashboard',
                confirmButtonColor: '#0054a6'
            });
            window.location.href = '{{ route("portal.solicitudes.dashboard") }}';
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: data.message || 'No se pudo crear la solicitud',
                confirmButtonColor: '#d63939'
            });
            btnEnviar.disabled = false;
            btnEnviar.innerHTML = '<i class="fas fa-paper-plane me-2"></i>Enviar Solicitud';
        }
    } catch (error) {
        console.error('Error enviando solicitud:', error);
        Swal.fire({
            icon: 'error',
            title: 'Error de Conexión',
            text: 'No se pudo conectar con el servidor. Por favor, intenta nuevamente.',
            confirmButtonColor: '#d63939'
        });
        btnEnviar.disabled = false;
        btnEnviar.innerHTML = '<i class="fas fa-paper-plane me-2"></i>Enviar Solicitud';
    }
}
</script>
@endpush
@endsection
