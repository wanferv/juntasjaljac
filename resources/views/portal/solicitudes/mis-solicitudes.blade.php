@extends('layouts.tabler')

@section('title', 'Mis Solicitudes')

@section('content')
<div class="page-header">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <h2 class="page-title">
                    <i class="fas fa-list me-2"></i>Mis Solicitudes
                </h2>
                <div class="text-muted mt-1">Consulta el estado de todas tus solicitudes</div>
            </div>
            <div class="col-auto">
                <a href="{{ route('portal.solicitudes.dashboard') }}" class="btn btn-secondary me-2">
                    <i class="fas fa-arrow-left me-2"></i>Volver
                </a>
                <a href="{{ route('portal.solicitudes.crear') }}" class="btn btn-primary">
                    <i class="fas fa-plus-circle me-2"></i>Nueva Solicitud
                </a>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        
        <!-- Filtros -->
        <div class="card mb-3">
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Buscar por código o asunto</label>
                        <input type="text" class="form-control" id="filtroBusqueda" placeholder="Ej: SOL-2025-001">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Estado</label>
                        <select class="form-select" id="filtroEstado">
                            <option value="">Todos</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Junta</label>
                        <select class="form-select" id="filtroJunta">
                            <option value="">Todas</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">&nbsp;</label>
                        <button class="btn btn-primary w-100" onclick="aplicarFiltros()">
                            <i class="fas fa-search me-2"></i>Buscar
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabla de Solicitudes -->
        <div class="card">
            <div class="card-body">
                <div id="contenidoSolicitudes">
                    <div class="text-center py-5">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Cargando...</span>
                        </div>
                        <p class="mt-3">Cargando solicitudes...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Detalle -->
<div class="modal fade" id="modalDetalle" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detalle de Solicitud</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="contenidoDetalle">
                <div class="text-center py-5">
                    <div class="spinner-border text-primary"></div>
                </div>
            </div>
            <div class="modal-footer" id="footerDetalle">
            </div>
        </div>
    </div>
</div>

<!-- Modal Calificar -->
<div class="modal fade" id="modalCalificar" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Calificar Solicitud</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="formCalificar">
                    <input type="hidden" id="idSolicitudCalificar">
                    <div class="mb-3">
                        <label class="form-label">Calificación</label>
                        <div class="rating-stars">
                            <i class="fas fa-star star" data-rating="1"></i>
                            <i class="fas fa-star star" data-rating="2"></i>
                            <i class="fas fa-star star" data-rating="3"></i>
                            <i class="fas fa-star star" data-rating="4"></i>
                            <i class="fas fa-star star" data-rating="5"></i>
                        </div>
                        <input type="hidden" id="calificacion" name="calificacion">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Comentario (Opcional)</label>
                        <textarea class="form-control" id="comentarioCalificacion" rows="3" 
                                  placeholder="Cuéntanos sobre tu experiencia..."></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="enviarCalificacion()">Enviar Calificación</button>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
.rating-stars {
    font-size: 2rem;
    color: #ddd;
    cursor: pointer;
}
.rating-stars .star:hover,
.rating-stars .star.active {
    color: #ffc107;
}
.estado-badge {
    font-size: 0.875rem;
    padding: 0.35rem 0.65rem;
}
</style>
@endpush

@push('scripts')
<script>
let paginaActual = 1;
let solicitudActual = null;

document.addEventListener('DOMContentLoaded', function() {
    cargarSolicitudes();
    cargarFiltros();
    
    // Rating stars
    document.querySelectorAll('.rating-stars .star').forEach(star => {
        star.addEventListener('click', function() {
            const rating = this.getAttribute('data-rating');
            document.getElementById('calificacion').value = rating;
            document.querySelectorAll('.rating-stars .star').forEach((s, i) => {
                s.classList.toggle('active', i < rating);
            });
        });
    });
});

async function cargarFiltros() {
    try {
        const response = await fetch('/api/v1/portal/solicitudes/juntas', {
            credentials: 'same-origin'
        });
        const data = await response.json();
        
        const selectJunta = document.getElementById('filtroJunta');
        data.data.forEach(junta => {
            selectJunta.innerHTML += `<option value="${junta.id_junta}">${junta.nombre}</option>`;
        });
        
        // Cargar estados (hardcoded por ahora)
        const selectEstado = document.getElementById('filtroEstado');
        selectEstado.innerHTML += `
            <option value="1">Pendiente</option>
            <option value="2">En Proceso</option>
            <option value="3">Resuelta</option>
            <option value="4">Rechazada</option>
        `;
    } catch (error) {
        console.error('Error cargando filtros:', error);
    }
}

async function cargarSolicitudes(pagina = 1) {
    const contenido = document.getElementById('contenidoSolicitudes');
    
    try {
        const params = new URLSearchParams({
            page: pagina,
            busqueda: document.getElementById('filtroBusqueda')?.value || '',
            id_estado: document.getElementById('filtroEstado')?.value || '',
            id_junta: document.getElementById('filtroJunta')?.value || ''
        });
        
        const response = await fetch(`/api/v1/portal/solicitudes/mis-solicitudes?${params}`, {
            credentials: 'same-origin'
        });
        const data = await response.json();
        
        if (data.success && data.data.data.length > 0) {
            let html = `
                <div class="table-responsive">
                    <table class="table table-vcenter table-hover">
                        <thead>
                            <tr>
                                <th>Código</th>
                                <th>Asunto</th>
                                <th>Junta</th>
                                <th>Categoría</th>
                                <th>Estado</th>
                                <th>Fecha</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
            `;
            
            data.data.data.forEach(sol => {
                const estadoClass = sol.id_estado_solicitud == 1 ? 'warning' : 
                                   (sol.id_estado_solicitud == 2 ? 'info' : 
                                   (sol.id_estado_solicitud == 3 ? 'success' : 'danger'));
                
                html += `
                    <tr>
                        <td><strong>${sol.codigo}</strong></td>
                        <td>${sol.asunto.substring(0, 50)}${sol.asunto.length > 50 ? '...' : ''}</td>
                        <td>${sol.junta?.nombre || 'N/A'}</td>
                        <td>${sol.categoria?.nombre || 'N/A'}</td>
                        <td><span class="badge bg-${estadoClass} estado-badge">${sol.estado?.nombre || 'N/A'}</span></td>
                        <td>${new Date(sol.fecha_solicitud).toLocaleDateString('es-CO')}</td>
                        <td>
                            <button class="btn btn-sm btn-primary" onclick="verDetalle(${sol.id_solicitud})" 
                                    title="Ver detalle">
                                <i class="fas fa-eye"></i>
                            </button>
                            ${sol.id_estado_solicitud == 3 && !sol.calificacion ? `
                                <button class="btn btn-sm btn-warning" onclick="abrirCalificar(${sol.id_solicitud})" 
                                        title="Calificar">
                                    <i class="fas fa-star"></i>
                                </button>
                            ` : ''}
                        </td>
                    </tr>
                `;
            });
            
            html += `
                        </tbody>
                    </table>
                </div>
            `;
            
            // Paginación
            if (data.data.last_page > 1) {
                html += '<div class="d-flex justify-content-center mt-3"><nav><ul class="pagination">';
                for (let i = 1; i <= data.data.last_page; i++) {
                    html += `<li class="page-item ${i === data.data.current_page ? 'active' : ''}">
                                <a class="page-link" href="#" onclick="cargarSolicitudes(${i}); return false;">${i}</a>
                             </li>`;
                }
                html += '</ul></nav></div>';
            }
            
            contenido.innerHTML = html;
        } else {
            contenido.innerHTML = `
                <div class="empty">
                    <div class="empty-icon"><i class="fas fa-inbox fa-3x text-muted"></i></div>
                    <p class="empty-title">No se encontraron solicitudes</p>
                    <p class="empty-subtitle text-muted">Intenta ajustar los filtros o crea una nueva solicitud</p>
                </div>
            `;
        }
    } catch (error) {
        console.error('Error cargando solicitudes:', error);
        contenido.innerHTML = `
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-triangle me-2"></i>
                Error al cargar las solicitudes. Por favor, recarga la página.
            </div>
        `;
    }
}

function aplicarFiltros() {
    cargarSolicitudes(1);
}

async function verDetalle(id) {
    const modal = new bootstrap.Modal(document.getElementById('modalDetalle'));
    const contenido = document.getElementById('contenidoDetalle');
    const footer = document.getElementById('footerDetalle');
    
    modal.show();
    contenido.innerHTML = '<div class="text-center py-5"><div class="spinner-border text-primary"></div></div>';
    footer.innerHTML = '';
    
    try {
        const response = await fetch(`/api/v1/portal/solicitudes/${id}`, {
            credentials: 'same-origin'
        });
        const data = await response.json();
        
        if (data.success) {
            const sol = data.data;
            solicitudActual = sol;
            
            contenido.innerHTML = `
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <strong>Código:</strong> ${sol.codigo}
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong>Estado:</strong> 
                        <span class="badge bg-${sol.id_estado_solicitud == 1 ? 'warning' : (sol.id_estado_solicitud == 2 ? 'info' : 'success')}">
                            ${sol.estado?.nombre || 'N/A'}
                        </span>
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong>Junta:</strong> ${sol.junta?.nombre || 'N/A'}
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong>Categoría:</strong> ${sol.categoria?.nombre || 'N/A'}
                    </div>
                    <div class="col-12 mb-3">
                        <strong>Asunto:</strong><br>${sol.asunto}
                    </div>
                    <div class="col-12 mb-3">
                        <strong>Descripción:</strong><br>${sol.descripcion || 'Sin descripción'}
                    </div>
                    ${sol.ubicacion ? `<div class="col-12 mb-3"><strong>Ubicación:</strong><br>${sol.ubicacion}</div>` : ''}
                    ${sol.calificacion ? `
                        <div class="col-12 mb-3">
                            <strong>Calificación:</strong><br>
                            ${'⭐'.repeat(sol.calificacion)}
                            ${sol.comentario_calificacion ? `<br><em>${sol.comentario_calificacion}</em>` : ''}
                        </div>
                    ` : ''}
                </div>
            `;
            
            footer.innerHTML = '<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>';
            
            if (sol.id_estado_solicitud == 3 && !sol.calificacion) {
                footer.innerHTML += `<button type="button" class="btn btn-warning" onclick="abrirCalificar(${sol.id_solicitud}); bootstrap.Modal.getInstance(document.getElementById('modalDetalle')).hide();">
                    <i class="fas fa-star me-2"></i>Calificar
                </button>`;
            }
        }
    } catch (error) {
        console.error('Error cargando detalle:', error);
        contenido.innerHTML = '<div class="alert alert-danger">Error al cargar los detalles</div>';
    }
}

function abrirCalificar(id) {
    document.getElementById('idSolicitudCalificar').value = id;
    document.getElementById('calificacion').value = '';
    document.getElementById('comentarioCalificacion').value = '';
    document.querySelectorAll('.rating-stars .star').forEach(s => s.classList.remove('active'));
    
    const modal = new bootstrap.Modal(document.getElementById('modalCalificar'));
    modal.show();
}

async function enviarCalificacion() {
    const id = document.getElementById('idSolicitudCalificar').value;
    const calificacion = document.getElementById('calificacion').value;
    const comentario = document.getElementById('comentarioCalificacion').value;
    
    if (!calificacion) {
        alert('Por favor, selecciona una calificación');
        return;
    }
    
    try {
        const response = await fetch(`/api/v1/portal/solicitudes/${id}/calificar`, {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ calificacion, comentario_calificacion: comentario })
        });
        
        const data = await response.json();
        
        if (data.success) {
            alert('¡Gracias por tu calificación!');
            bootstrap.Modal.getInstance(document.getElementById('modalCalificar')).hide();
            cargarSolicitudes(paginaActual);
        } else {
            alert('Error: ' + (data.message || 'No se pudo guardar la calificación'));
        }
    } catch (error) {
        console.error('Error enviando calificación:', error);
        alert('Error al enviar la calificación');
    }
}
</script>
@endpush
@endsection
