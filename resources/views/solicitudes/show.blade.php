@extends('layouts.tabler')

@section('title', 'Detalle de Solicitud')

@section('content')
<style>
    /* Timeline de seguimientos */
    .timeline {
        position: relative;
        padding-left: 30px;
        margin-top: 20px;
    }
    
    .timeline::before {
        content: '';
        position: absolute;
        left: 15px;
        top: 0;
        bottom: 0;
        width: 2px;
        background: #e9ecef;
    }
    
    .timeline-item {
        position: relative;
        margin-bottom: 30px;
        padding-left: 30px;
    }
    
    .timeline-item::before {
        content: '';
        position: absolute;
        left: 9px;
        top: 5px;
        width: 14px;
        height: 14px;
        border-radius: 50%;
        background: #fff;
        border: 3px solid #0d6efd;
        z-index: 1;
    }
    
    .timeline-item.completed::before {
        background: #198754;
        border-color: #198754;
    }
    
    .timeline-content {
        background: #fff;
        border: 1px solid #e9ecef;
        border-radius: 8px;
        padding: 15px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }
    
    /* Mapa */
    #mapDetalle {
        height: 400px;
        border-radius: 8px;
        overflow: hidden;
    }
    
    /* Galería de adjuntos */
    .adjunto-item {
        border: 1px solid #e9ecef;
        border-radius: 8px;
        padding: 15px;
        text-align: center;
        transition: all 0.2s;
    }
    
    .adjunto-item:hover {
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        transform: translateY(-2px);
    }
    
    .adjunto-icon {
        font-size: 3rem;
        color: #0d6efd;
        margin-bottom: 10px;
    }
    
    /* Badge personalizado */
    .badge-prioridad {
        padding: 0.5rem 1rem;
        font-size: 0.875rem;
        font-weight: 600;
    }
    
    /* Tabs personalizados */
    .nav-tabs .nav-link {
        color: #6c757d;
        border: none;
        border-bottom: 3px solid transparent;
        padding: 1rem 1.5rem;
    }
    
    .nav-tabs .nav-link.active {
        color: #0d6efd;
        border-bottom-color: #0d6efd;
        background: transparent;
    }
    
    .nav-tabs .nav-link:hover {
        border-bottom-color: #0d6efd;
    }
    
    /* Botones de acción flotantes */
    .action-buttons {
        position: sticky;
        top: 20px;
        z-index: 100;
    }
</style>

<div class="page-wrapper">
    <div class="page-body">
        <div class="container-xl">
            <!-- Breadcrumb -->
            <div class="row mb-3">
                <div class="col-12">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item">
                                <a href="/solicitudes">
                                    <i class="ti ti-arrow-left me-1"></i>
                                    Solicitudes
                                </a>
                            </li>
                            <li class="breadcrumb-item active" id="breadcrumbNumero">Cargando...</li>
                        </ol>
                    </nav>
                </div>
            </div>

            <div class="row">
                <!-- Columna principal -->
                <div class="col-lg-8">
                    <!-- Card principal de información -->
                    <div class="card mb-3">
                        <div class="card-header">
                            <h3 class="card-title" id="solicitudAsunto">Cargando...</h3>
                        </div>
                        <div class="card-body">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label text-muted">N° Solicitud</label>
                                        <div class="fw-bold" id="solicitudNumero">-</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label text-muted">Fecha de Creación</label>
                                        <div id="solicitudFecha">-</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label text-muted">Categoría</label>
                                        <div id="solicitudCategoria">-</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label text-muted">Estado</label>
                                        <div id="solicitudEstado">-</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label text-muted">Prioridad</label>
                                        <div id="solicitudPrioridad">-</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label text-muted">Ciudadano</label>
                                        <div id="solicitudCiudadano">-</div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label text-muted">Descripción</label>
                                <div id="solicitudDescripcion" class="text-justify">-</div>
                            </div>
                            
                            <div class="mb-3" id="ubicacionContainer" style="display: none;">
                                <label class="form-label text-muted">Ubicación</label>
                                <div id="solicitudUbicacion">-</div>
                            </div>
                            
                            <div id="asignadoContainer" style="display: none;">
                                <label class="form-label text-muted">Asignado a</label>
                                <div id="solicitudAsignado">-</div>
                            </div>
                        </div>
                    </div>

                    <!-- Tabs de contenido -->
                    <div class="card">
                        <div class="card-header">
                            <ul class="nav nav-tabs card-header-tabs" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" data-bs-toggle="tab" href="#tab-seguimientos">
                                        <i class="ti ti-timeline me-1"></i>
                                        Seguimientos
                                        <span class="badge bg-primary ms-2" id="countSeguimientos">0</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" data-bs-toggle="tab" href="#tab-adjuntos">
                                        <i class="ti ti-paperclip me-1"></i>
                                        Adjuntos
                                        <span class="badge bg-info ms-2" id="countAdjuntos">0</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" data-bs-toggle="tab" href="#tab-mapa">
                                        <i class="ti ti-map-pin me-1"></i>
                                        Ubicación
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <div class="card-body">
                            <div class="tab-content">
                                <!-- Tab Seguimientos -->
                                <div class="tab-pane active" id="tab-seguimientos">
                                    <div class="timeline" id="timelineSeguimientos">
                                        <div class="text-center text-muted py-4">
                                            <i class="ti ti-loader"></i> Cargando seguimientos...
                                        </div>
                                    </div>
                                </div>

                                <!-- Tab Adjuntos -->
                                <div class="tab-pane" id="tab-adjuntos">
                                    <div class="row g-3" id="galeriaAdjuntos">
                                        <div class="col-12 text-center text-muted py-4">
                                            No hay archivos adjuntos
                                        </div>
                                    </div>
                                </div>

                                <!-- Tab Mapa -->
                                <div class="tab-pane" id="tab-mapa">
                                    <div id="mapDetalle"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Columna lateral - Acciones -->
                <div class="col-lg-4">
                    <div class="action-buttons">
                        <!-- Card de acciones -->
                        <div class="card mb-3">
                            <div class="card-header">
                                <h4 class="card-title">Acciones</h4>
                            </div>
                            <div class="card-body">
                                <div class="d-grid gap-2">
                                    @can('solicitudes.cambiar_estado')
                                    <button class="btn btn-primary" onclick="abrirModalCambiarEstado()">
                                        <i class="ti ti-refresh me-2"></i>
                                        Cambiar Estado
                                    </button>
                                    @endcan
                                    
                                    @can('solicitudes.asignar')
                                    <button class="btn btn-info" onclick="abrirModalAsignar()">
                                        <i class="ti ti-user-check me-2"></i>
                                        Asignar Funcionario
                                    </button>
                                    @endcan
                                    
                                    @can('solicitudes.agregar_seguimiento')
                                    <button class="btn btn-success" onclick="abrirModalSeguimiento()">
                                        <i class="ti ti-message-plus me-2"></i>
                                        Agregar Seguimiento
                                    </button>
                                    @endcan
                                    
                                    @can('solicitudes.editar')
                                    <button class="btn btn-warning" onclick="editarSolicitud()">
                                        <i class="ti ti-edit me-2"></i>
                                        Editar Solicitud
                                    </button>
                                    @endcan
                                    
                                    <div id="calificarContainer" style="display: none;">
                                        <button class="btn btn-outline-warning" onclick="abrirModalCalificar()">
                                            <i class="ti ti-star me-2"></i>
                                            Calificar Servicio
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Card de información adicional -->
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Información Adicional</h4>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <small class="text-muted d-block mb-1">Última actualización</small>
                                    <span id="solicitudUpdated">-</span>
                                </div>
                                
                                <div id="fechaCierreContainer" style="display: none;">
                                    <small class="text-muted d-block mb-1">Fecha de cierre</small>
                                    <span id="solicitudFechaCierre">-</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Cambiar Estado -->
<div class="modal fade" id="modalCambiarEstado" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Cambiar Estado</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="formCambiarEstado">
                    <div class="mb-3">
                        <label class="form-label">Nuevo Estado <span class="text-danger">*</span></label>
                        <select class="form-select" id="nuevoEstado" required>
                            <option value="">Seleccione un estado</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Comentario</label>
                        <textarea class="form-control" id="comentarioEstado" rows="4" placeholder="Agregue un comentario sobre este cambio de estado..."></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Adjuntos (opcional)</label>
                        <input type="file" class="form-control" id="adjuntosEstado" multiple accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
                        <small class="form-hint">Puede adjuntar documentos o imágenes relacionadas</small>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="confirmarCambioEstado()">
                    <i class="ti ti-check me-1"></i> Cambiar Estado
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Asignar Funcionario -->
<div class="modal fade" id="modalAsignar" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Asignar Funcionario</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="formAsignar">
                    <div class="mb-3">
                        <label class="form-label">Seleccionar Funcionario <span class="text-danger">*</span></label>
                        <select class="form-select" id="usuarioAsignar" required>
                            <option value="">Cargando funcionarios...</option>
                        </select>
                    </div>
                    <div class="alert alert-info">
                        <i class="ti ti-info-circle me-2"></i>
                        El funcionario recibirá una notificación de la asignación
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-info" onclick="confirmarAsignacion()">
                    <i class="ti ti-check me-1"></i> Asignar
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Agregar Seguimiento -->
<div class="modal fade" id="modalSeguimiento" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Agregar Seguimiento</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="formSeguimiento">
                    <div class="mb-3">
                        <label class="form-label">Comentario <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="comentarioSeguimiento" rows="5" placeholder="Describa el seguimiento o actualización..." required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Adjuntos (opcional)</label>
                        <input type="file" class="form-control" id="adjuntosSeguimiento" multiple accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
                    </div>
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="visibleSolicitante" checked>
                        <label class="form-check-label" for="visibleSolicitante">
                            Visible para el ciudadano solicitante
                        </label>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" onclick="confirmarSeguimiento()">
                    <i class="ti ti-check me-1"></i> Agregar Seguimiento
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Calificar -->
<div class="modal fade" id="modalCalificar" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Calificar Servicio</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="formCalificar">
                    <div class="mb-3">
                        <label class="form-label">Calificación <span class="text-danger">*</span></label>
                        <div class="rating-stars text-center mb-2" id="ratingStars">
                            <i class="ti ti-star fs-1" data-rating="1"></i>
                            <i class="ti ti-star fs-1" data-rating="2"></i>
                            <i class="ti ti-star fs-1" data-rating="3"></i>
                            <i class="ti ti-star fs-1" data-rating="4"></i>
                            <i class="ti ti-star fs-1" data-rating="5"></i>
                        </div>
                        <input type="hidden" id="calificacionValor" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Comentario</label>
                        <textarea class="form-control" id="comentarioCalificacion" rows="4" placeholder="Cuéntenos su experiencia..."></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-warning" onclick="confirmarCalificacion()">
                    <i class="ti ti-check me-1"></i> Enviar Calificación
                </button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<!-- Leaflet para mapas -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
const solicitudId = {{ $id }};
let solicitudData = null;
let mapaInstancia = null;

document.addEventListener('DOMContentLoaded', function() {
    cargarDetalleSolicitud();
    cargarEstados();
    cargarFuncionarios();
    
    // Rating stars interactivo
    document.querySelectorAll('#ratingStars i').forEach(star => {
        star.addEventListener('click', function() {
            const rating = this.dataset.rating;
            document.getElementById('calificacionValor').value = rating;
            actualizarEstrellas(rating);
        });
    });
});

async function cargarDetalleSolicitud() {
    try {
        const response = await fetch(`/api/v1/solicitudes/${solicitudId}`, {
            headers: {
                'Authorization': `Bearer ${localStorage.getItem('sanctum_token')}`,
                'Accept': 'application/json'
            }
        });
        
        if (!response.ok) throw new Error('Error al cargar solicitud');
        
        const data = await response.json();
        solicitudData = data.data;
        
        mostrarDetalleSolicitud(solicitudData);
        cargarSeguimientos();
        
        // Inicializar mapa si hay coordenadas
        if (solicitudData.latitud && solicitudData.longitud) {
            setTimeout(() => inicializarMapa(), 300);
        }
        
    } catch (error) {
        console.error('Error:', error);
        Swal.fire('Error', 'No se pudo cargar el detalle de la solicitud', 'error')
            .then(() => window.location.href = '/solicitudes');
    }
}

function mostrarDetalleSolicitud(sol) {
    // Información básica
    document.getElementById('breadcrumbNumero').textContent = sol.numero_solicitud;
    document.getElementById('solicitudAsunto').textContent = sol.asunto;
    document.getElementById('solicitudNumero').textContent = sol.numero_solicitud;
    document.getElementById('solicitudFecha').textContent = new Date(sol.created_at).toLocaleString('es-CO');
    document.getElementById('solicitudDescripcion').textContent = sol.descripcion;
    document.getElementById('solicitudUpdated').textContent = new Date(sol.updated_at).toLocaleString('es-CO');
    
    // Categoría
    document.getElementById('solicitudCategoria').innerHTML = `
        <span class="badge" style="background-color: ${sol.categoria.color}; color: #fff;">
            <i class="${sol.categoria.icono} me-1"></i>${sol.categoria.nombre}
        </span>
    `;
    
    // Estado
    document.getElementById('solicitudEstado').innerHTML = `
        <span class="badge" style="background-color: ${sol.estado.color}; color: #fff;">
            ${sol.estado.nombre}
        </span>
    `;
    
    // Prioridad
    const prioridadColors = {
        'baja': 'secondary',
        'media': 'info',
        'alta': 'warning',
        'urgente': 'danger'
    };
    document.getElementById('solicitudPrioridad').innerHTML = `
        <span class="badge badge-prioridad bg-${prioridadColors[sol.prioridad]}" style="color: #fff;">
            ${sol.prioridad.toUpperCase()}
        </span>
    `;
    
    // Ciudadano
    const nombreCiudadano = `${sol.ciudadano['1er_nombre']} ${sol.ciudadano['1er_apellido']}`;
    document.getElementById('solicitudCiudadano').innerHTML = `
        <div>${nombreCiudadano}</div>
        <small class="text-muted">${sol.ciudadano.numero_identificacion}</small>
    `;
    
    // Ubicación
    if (sol.ubicacion) {
        document.getElementById('ubicacionContainer').style.display = 'block';
        document.getElementById('solicitudUbicacion').innerHTML = `
            <div><i class="ti ti-map-pin me-1"></i>${sol.ubicacion}</div>
            ${sol.latitud && sol.longitud ? `<small class="text-muted">Lat: ${sol.latitud}, Lng: ${sol.longitud}</small>` : ''}
        `;
    }
    
    // Asignado
    if (sol.asignado_a) {
        document.getElementById('asignadoContainer').style.display = 'block';
        document.getElementById('solicitudAsignado').innerHTML = `
            <div><i class="ti ti-user me-1"></i>${sol.asignado?.name || 'Usuario asignado'}</div>
            <small class="text-muted">Asignado el ${new Date(sol.fecha_asignacion).toLocaleDateString('es-CO')}</small>
        `;
    }
    
    // Fecha de cierre
    if (sol.fecha_cierre) {
        document.getElementById('fechaCierreContainer').style.display = 'block';
        document.getElementById('solicitudFechaCierre').textContent = new Date(sol.fecha_cierre).toLocaleString('es-CO');
    }
    
    // Mostrar botón calificar si está resuelta y es ciudadano
    if (sol.estado.nombre === 'Resuelto' && !sol.calificacion) {
        document.getElementById('calificarContainer').style.display = 'block';
    }
    
    // Adjuntos
    if (sol.adjuntos && sol.adjuntos.length > 0) {
        document.getElementById('countAdjuntos').textContent = sol.adjuntos.length;
        mostrarAdjuntos(sol.adjuntos);
    }
}

async function cargarSeguimientos() {
    try {
        const response = await fetch(`/api/v1/solicitudes/${solicitudId}/seguimientos`, {
            headers: {
                'Authorization': `Bearer ${localStorage.getItem('sanctum_token')}`,
                'Accept': 'application/json'
            }
        });
        
        if (!response.ok) throw new Error('Error al cargar seguimientos');
        
        const data = await response.json();
        const seguimientos = data.data || [];
        
        document.getElementById('countSeguimientos').textContent = seguimientos.length;
        
        if (seguimientos.length === 0) {
            document.getElementById('timelineSeguimientos').innerHTML = `
                <div class="text-center text-muted py-4">
                    <i class="ti ti-inbox-off fs-1"></i>
                    <p class="mt-2">No hay seguimientos registrados</p>
                </div>
            `;
            return;
        }
        
        let html = '';
        seguimientos.forEach((seg, index) => {
            const isCompleted = seg.estado_nuevo?.es_final || false;
            html += `
                <div class="timeline-item ${isCompleted ? 'completed' : ''}">
                    <div class="timeline-content">
                        <div class="d-flex justify-content-between mb-2">
                            <strong>${seg.usuario?.name || 'Usuario'}</strong>
                            <small class="text-muted">${new Date(seg.created_at).toLocaleString('es-CO')}</small>
                        </div>
                        ${seg.estado_anterior ? `
                            <div class="mb-2">
                                <span class="badge" style="background-color: ${seg.estado_anterior.color}; color: #fff;">
                                    ${seg.estado_anterior.nombre}
                                </span>
                                <i class="ti ti-arrow-right mx-1"></i>
                                <span class="badge" style="background-color: ${seg.estado_nuevo.color}; color: #fff;">
                                    ${seg.estado_nuevo.nombre}
                                </span>
                            </div>
                        ` : ''}
                        ${seg.comentario ? `<p class="mb-0">${seg.comentario}</p>` : ''}
                        ${seg.adjuntos && seg.adjuntos.length > 0 ? `
                            <div class="mt-2">
                                <small class="text-muted">
                                    <i class="ti ti-paperclip me-1"></i>
                                    ${seg.adjuntos.length} archivo(s) adjunto(s)
                                </small>
                            </div>
                        ` : ''}
                    </div>
                </div>
            `;
        });
        
        document.getElementById('timelineSeguimientos').innerHTML = html;
        
    } catch (error) {
        console.error('Error:', error);
    }
}

function mostrarAdjuntos(adjuntos) {
    let html = '';
    adjuntos.forEach(adj => {
        // Verificar si es un objeto o un string
        const adjUrl = typeof adj === 'string' ? adj : (adj.url || adj.path || adj);
        
        // Si no es un string válido, saltar
        if (typeof adjUrl !== 'string') {
            console.warn('Adjunto inválido:', adj);
            return;
        }
        
        const extension = adjUrl.split('.').pop().toLowerCase();
        let icon = 'ti-file';
        
        if (['jpg', 'jpeg', 'png', 'gif'].includes(extension)) icon = 'ti-photo';
        else if (extension === 'pdf') icon = 'ti-file-type-pdf';
        else if (['doc', 'docx'].includes(extension)) icon = 'ti-file-type-doc';
        
        const fileName = adjUrl.split('/').pop();
        
        html += `
            <div class="col-md-4">
                <div class="adjunto-item">
                    <i class="ti ${icon} adjunto-icon"></i>
                    <div class="small mb-2" title="${fileName}">${fileName}</div>
                    <a href="${adjUrl}" target="_blank" class="btn btn-sm btn-primary">
                        <i class="ti ti-download me-1"></i>Descargar
                    </a>
                </div>
            </div>
        `;
    });
    
    if (html === '') {
        html = '<div class="col-12 text-center text-muted py-4">No hay archivos adjuntos</div>';
    }
    
    document.getElementById('galeriaAdjuntos').innerHTML = html;
}

function inicializarMapa() {
    const tabMapa = document.querySelector('a[href="#tab-mapa"]');
    if (!tabMapa) return;
    
    tabMapa.addEventListener('shown.bs.tab', function() {
        if (mapaInstancia) return;
        
        mapaInstancia = L.map('mapDetalle').setView([solicitudData.latitud, solicitudData.longitud], 16);
        
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(mapaInstancia);
        
        const marker = L.marker([solicitudData.latitud, solicitudData.longitud]).addTo(mapaInstancia);
        marker.bindPopup(`<b>${solicitudData.asunto}</b><br>${solicitudData.ubicacion}`).openPopup();
        
        setTimeout(() => mapaInstancia.invalidateSize(), 100);
    });
}

async function cargarEstados() {
    try {
        const response = await fetch('/api/v1/solicitudes/catalogo', {
            headers: {
                'Authorization': `Bearer ${localStorage.getItem('sanctum_token')}`,
                'Accept': 'application/json'
            }
        });
        
        const data = await response.json();
        const select = document.getElementById('nuevoEstado');
        
        select.innerHTML = '<option value="">Seleccione un estado</option>';
        data.data.estados.forEach(estado => {
            select.innerHTML += `<option value="${estado.id}">${estado.nombre}</option>`;
        });
    } catch (error) {
        console.error('Error:', error);
    }
}

async function cargarFuncionarios() {
    try {
        const response = await fetch('/api/users?rol=funcionario', {
            headers: {
                'Authorization': `Bearer ${localStorage.getItem('sanctum_token')}`,
                'Accept': 'application/json'
            }
        });
        
        if (!response.ok) {
            // Si falla, cargar todos los usuarios
            const allUsers = await fetch('/api/users', {
                headers: {
                    'Authorization': `Bearer ${localStorage.getItem('sanctum_token')}`,
                    'Accept': 'application/json'
                }
            });
            const data = await allUsers.json();
            llenarSelectFuncionarios(data.data || []);
        } else {
            const data = await response.json();
            llenarSelectFuncionarios(data.data || []);
        }
    } catch (error) {
        console.error('Error:', error);
    }
}

function llenarSelectFuncionarios(usuarios) {
    const select = document.getElementById('usuarioAsignar');
    select.innerHTML = '<option value="">Seleccione un funcionario</option>';
    usuarios.forEach(user => {
        select.innerHTML += `<option value="${user.id}">${user.name}</option>`;
    });
}

function abrirModalCambiarEstado() {
    new bootstrap.Modal(document.getElementById('modalCambiarEstado')).show();
}

function abrirModalAsignar() {
    new bootstrap.Modal(document.getElementById('modalAsignar')).show();
}

function abrirModalSeguimiento() {
    new bootstrap.Modal(document.getElementById('modalSeguimiento')).show();
}

function abrirModalCalificar() {
    new bootstrap.Modal(document.getElementById('modalCalificar')).show();
}

async function confirmarCambioEstado() {
    const estadoId = document.getElementById('nuevoEstado').value;
    const comentario = document.getElementById('comentarioEstado').value;
    
    if (!estadoId) {
        Swal.fire('Error', 'Debe seleccionar un estado', 'error');
        return;
    }
    
    const formData = new FormData();
    formData.append('estado_id', estadoId);
    if (comentario) formData.append('comentario', comentario);
    
    const adjuntos = document.getElementById('adjuntosEstado').files;
    for (let i = 0; i < adjuntos.length; i++) {
        formData.append('adjuntos[]', adjuntos[i]);
    }
    
    try {
        const response = await fetch(`/api/v1/solicitudes/${solicitudId}/cambiar-estado`, {
            method: 'POST',
            headers: {
                'Authorization': `Bearer ${localStorage.getItem('sanctum_token')}`,
                'Accept': 'application/json'
            },
            body: formData
        });
        
        const data = await response.json();
        
        if (data.success) {
            Swal.fire('Éxito', 'Estado cambiado correctamente', 'success');
            bootstrap.Modal.getInstance(document.getElementById('modalCambiarEstado')).hide();
            cargarDetalleSolicitud();
        } else {
            throw new Error(data.message);
        }
    } catch (error) {
        Swal.fire('Error', error.message, 'error');
    }
}

async function confirmarAsignacion() {
    const usuarioId = document.getElementById('usuarioAsignar').value;
    
    if (!usuarioId) {
        Swal.fire('Error', 'Debe seleccionar un funcionario', 'error');
        return;
    }
    
    try {
        const response = await fetch(`/api/v1/solicitudes/${solicitudId}/asignar`, {
            method: 'POST',
            headers: {
                'Authorization': `Bearer ${localStorage.getItem('sanctum_token')}`,
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({ usuario_id: usuarioId })
        });
        
        const data = await response.json();
        
        if (data.success) {
            Swal.fire('Éxito', 'Funcionario asignado correctamente', 'success');
            bootstrap.Modal.getInstance(document.getElementById('modalAsignar')).hide();
            cargarDetalleSolicitud();
        } else {
            throw new Error(data.message);
        }
    } catch (error) {
        Swal.fire('Error', error.message, 'error');
    }
}

async function confirmarSeguimiento() {
    const comentario = document.getElementById('comentarioSeguimiento').value;
    const visible = document.getElementById('visibleSolicitante').checked;
    
    if (!comentario.trim()) {
        Swal.fire('Error', 'Debe agregar un comentario', 'error');
        return;
    }
    
    const formData = new FormData();
    formData.append('comentario', comentario);
    formData.append('visible_solicitante', visible ? '1' : '0');
    
    const adjuntos = document.getElementById('adjuntosSeguimiento').files;
    for (let i = 0; i < adjuntos.length; i++) {
        formData.append('adjuntos[]', adjuntos[i]);
    }
    
    try {
        const response = await fetch(`/api/v1/solicitudes/${solicitudId}/seguimientos`, {
            method: 'POST',
            headers: {
                'Authorization': `Bearer ${localStorage.getItem('sanctum_token')}`,
                'Accept': 'application/json'
            },
            body: formData
        });
        
        const data = await response.json();
        
        if (data.success) {
            Swal.fire('Éxito', 'Seguimiento agregado correctamente', 'success');
            bootstrap.Modal.getInstance(document.getElementById('modalSeguimiento')).hide();
            document.getElementById('formSeguimiento').reset();
            cargarSeguimientos();
        } else {
            throw new Error(data.message);
        }
    } catch (error) {
        Swal.fire('Error', error.message, 'error');
    }
}

async function confirmarCalificacion() {
    const calificacion = document.getElementById('calificacionValor').value;
    const comentario = document.getElementById('comentarioCalificacion').value;
    
    if (!calificacion) {
        Swal.fire('Error', 'Debe seleccionar una calificación', 'error');
        return;
    }
    
    try {
        const response = await fetch(`/api/v1/solicitudes/${solicitudId}/calificar`, {
            method: 'POST',
            headers: {
                'Authorization': `Bearer ${localStorage.getItem('sanctum_token')}`,
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                calificacion: parseInt(calificacion),
                comentario: comentario
            })
        });
        
        const data = await response.json();
        
        if (data.success) {
            Swal.fire('Éxito', '¡Gracias por su calificación!', 'success');
            bootstrap.Modal.getInstance(document.getElementById('modalCalificar')).hide();
            document.getElementById('calificarContainer').style.display = 'none';
        } else {
            throw new Error(data.message);
        }
    } catch (error) {
        Swal.fire('Error', error.message, 'error');
    }
}

function actualizarEstrellas(rating) {
    document.querySelectorAll('#ratingStars i').forEach((star, index) => {
        if (index < rating) {
            star.classList.remove('ti-star');
            star.classList.add('ti-star-filled');
            star.style.color = '#ffc107';
        } else {
            star.classList.remove('ti-star-filled');
            star.classList.add('ti-star');
            star.style.color = '#dee2e6';
        }
    });
}

function editarSolicitud() {
    window.location.href = `/solicitudes/${solicitudId}/edit`;
}
</script>
@endpush
@endsection
