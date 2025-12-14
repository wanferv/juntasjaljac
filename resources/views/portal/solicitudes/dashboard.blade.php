@extends('layouts.tabler')

@section('title', 'Portal Ciudadano - Dashboard')

@push('styles')
<style>
    /* Enlace de Nueva Solicitud */
    .card-body a[href*="crear"] > div {
        cursor: pointer;
    }
    
    .card-body a[href*="crear"]:hover > div {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(0, 84, 166, 0.3);
    }
    
    .card-body a[href*="crear"]:active > div {
        transform: translateY(0);
    }

    /* Switch personalizado más llamativo */
    #switchMisSolicitudes {
        background-color: #e9ecef;
        border: 2px solid #0054a6;
        transition: all 0.3s ease;
    }
    
    #switchMisSolicitudes:checked {
        background-color: #28a745;
        border-color: #28a745;
        box-shadow: 0 0 10px rgba(40, 167, 69, 0.5);
    }
    
    #switchMisSolicitudes:hover {
        transform: scale(1.05);
        box-shadow: 0 0 8px rgba(0, 84, 166, 0.3);
    }
    
    #switchMisSolicitudes:checked:hover {
        box-shadow: 0 0 12px rgba(40, 167, 69, 0.6);
    }
    
    .form-check-label {
        transition: all 0.3s ease;
        font-size: 0.95rem;
    }
    
    .form-check-label:hover {
        transform: translateX(3px);
    }
    
    /* Animación suave para filas */
    tbody tr {
        transition: opacity 0.3s ease, transform 0.3s ease;
    }
    
    tbody tr[style*="display: none"] {
        opacity: 0;
        transform: scale(0.95);
    }
</style>
@endpush

@section('content')
<div class="page-header">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <h2 class="page-title">
                    <i class="fas fa-home me-2"></i>Bienvenid@, {{ session('portal_nombre_completo') }}
                </h2>
                <div class="text-muted mt-1">
                    Junta Principal: <strong>{{ session('portal_junta_principal') }}</strong>
                </div>
            </div>
            <div class="col-auto">
                <form action="{{ route('portal.solicitudes.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger">
                        <i class="fas fa-sign-out-alt me-2"></i>Cerrar Sesión
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        
        <!-- Estadísticas -->
        <div class="row row-cards mb-4">
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="subheader">Total Solicitudes</div>
                        </div>
                        <div class="h1 mb-3">{{ $estadisticas['total'] ?? 0 }}</div>
                        <div class="progress progress-sm">
                            <div class="progress-bar bg-primary" style="width: 100%"></div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="subheader">Pendientes</div>
                        </div>
                        <div class="h1 mb-3 text-warning">{{ $estadisticas['pendientes'] ?? 0 }}</div>
                        <div class="progress progress-sm">
                            <div class="progress-bar bg-warning" style="width: {{ $estadisticas['total'] > 0 ? ($estadisticas['pendientes'] / $estadisticas['total'] * 100) : 0 }}%"></div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="subheader">En Proceso</div>
                        </div>
                        <div class="h1 mb-3 text-info">{{ $estadisticas['en_proceso'] ?? 0 }}</div>
                        <div class="progress progress-sm">
                            <div class="progress-bar bg-info" style="width: {{ $estadisticas['total'] > 0 ? ($estadisticas['en_proceso'] / $estadisticas['total'] * 100) : 0 }}%"></div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="subheader">Resueltas</div>
                        </div>
                        <div class="h1 mb-3 text-success">{{ $estadisticas['resueltas'] ?? 0 }}</div>
                        <div class="progress progress-sm">
                            <div class="progress-bar bg-success" style="width: {{ $estadisticas['total'] > 0 ? ($estadisticas['resueltas'] / $estadisticas['total'] * 100) : 0 }}%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Acciones Rápidas -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-body text-center py-4">
                        <a href="{{ route('portal.solicitudes.crear') }}" class="text-decoration-none">
                            <div class="d-inline-flex align-items-center gap-2 px-4 py-2 rounded-3" style="background: linear-gradient(135deg, #0054a6 0%, #0066cc 100%); transition: all 0.3s ease;">
                                <i class="fas fa-plus-circle fa-lg text-white"></i>
                                <span class="fs-4 fw-bold text-white">Crear Nueva Solicitud</span>
                            </div>
                        </a>
                        <p class="text-muted mt-3 mb-0">
                            <i class="fas fa-info-circle me-1"></i>
                            Presenta tu solicitud de manera rápida y sencilla
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Solicitudes Recientes -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-clipboard-list me-2"></i>Solicitudes Recientes de tus Juntas</h3>
                        <div class="card-actions d-flex align-items-center gap-3">
                            <div class="form-check form-switch form-switch-lg">
                                <input class="form-check-input" type="checkbox" id="switchMisSolicitudes" style="cursor: pointer; width: 3rem; height: 1.5rem;">
                                <label class="form-check-label fw-bold ms-2" for="switchMisSolicitudes" style="cursor: pointer;">
                                    <i class="fas fa-user-check me-1 text-primary"></i>
                                    <span id="labelSwitch">Mostrar solo mis solicitudes</span>
                                </label>
                            </div>
                            <span class="badge bg-primary text-white" id="contadorSolicitudes">Últimas 10 solicitudes</span>
                        </div>
                    </div>
                    <div class="card-body">
                        @if($solicitudesRecientes && $solicitudesRecientes->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-vcenter">
                                    <thead>
                                        <tr>
                                            <th>Código</th>
                                            <th>Categoría</th>
                                            <th>Asunto</th>
                                            <th>Solicitante</th>
                                            <th>Estado</th>
                                            <th>Fecha</th>
                                            <th>Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($solicitudesRecientes as $solicitud)
                                        <tr data-ciudadano-id="{{ $solicitud->ciudadano_id }}">
                                            <td>
                                                <strong>{{ $solicitud->numero_solicitud }}</strong>
                                                <br>
                                                <small class="text-muted">
                                                    <i class="fas fa-users me-1"></i>{{ $solicitud->junta->name ?? 'N/A' }}
                                                </small>
                                            </td>
                                            <td>{{ $solicitud->categoria->nombre ?? 'N/A' }}</td>
                                            <td>{{ Str::limit($solicitud->asunto, 40) }}</td>
                                            <td>
                                                @if($solicitud->ciudadano)
                                                    <strong>{{ $solicitud->ciudadano->primer_nombre }} {{ $solicitud->ciudadano->primer_apellido }}</strong>
                                                    <br>
                                                    <small class="text-muted">{{ $solicitud->ciudadano->numero_identificacion }}</small>
                                                @else
                                                    N/A
                                                @endif
                                            </td>
                                            <td>
                                                @php
                                                    $badgeClass = match($solicitud->estado_id) {
                                                        43 => 'secondary',    // Recibida
                                                        44 => 'info',         // En Revisión
                                                        45 => 'primary',      // Asignada
                                                        46 => 'warning',      // En Proceso
                                                        47 => 'success',      // Resuelto
                                                        48 => 'danger',       // Rechazada
                                                        49 => 'dark',         // Cancelada
                                                        default => 'secondary'
                                                    };
                                                @endphp
                                                <span class="badge bg-{{ $badgeClass }} text-white">
                                                    {{ $solicitud->estado->nombre ?? 'N/A' }}
                                                </span>
                                            </td>
                                            <td>{{ $solicitud->created_at ? $solicitud->created_at->format('d/m/Y H:i') : 'N/A' }}</td>
                                            <td>
                                                <button class="btn btn-sm btn-primary" onclick="verDetalle({{ $solicitud->id }})" title="Ver detalles">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="empty">
                                <div class="empty-icon">
                                    <i class="fas fa-inbox fa-3x text-muted"></i>
                                </div>
                                <p class="empty-title">No tienes solicitudes aún</p>
                                <p class="empty-subtitle text-muted">
                                    Haz clic en "Nueva Solicitud" para crear tu primera solicitud
                                </p>
                                <div class="empty-action">
                                    <a href="{{ route('portal.solicitudes.crear') }}" class="btn btn-primary">
                                        <i class="fas fa-plus-circle me-2"></i>Nueva Solicitud
                                    </a>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Detalle Solicitud -->
<div class="modal fade" id="modalDetalle" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detalle de Solicitud</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="detalleContenido">
                <div class="text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Cargando...</span>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
let solicitudActualId = null;
let solicitudPuedeCalificar = false;
let modalInstancia = null;
const ciudadanoActualId = {{ session('portal_ciudadano_id') }};

// Manejar el switch de filtrado
document.addEventListener('DOMContentLoaded', function() {
    const switchMisSolicitudes = document.getElementById('switchMisSolicitudes');
    const labelSwitch = document.getElementById('labelSwitch');
    const contadorSolicitudes = document.getElementById('contadorSolicitudes');
    
    if (switchMisSolicitudes) {
        switchMisSolicitudes.addEventListener('change', function() {
            filtrarSolicitudes(this.checked);
            
            // Actualizar label y ícono
            if (this.checked) {
                labelSwitch.innerHTML = '<i class="fas fa-user-check me-1 text-success"></i>Mostrando solo mis solicitudes';
                labelSwitch.parentElement.classList.add('text-success');
            } else {
                labelSwitch.innerHTML = '<i class="fas fa-user-check me-1 text-primary"></i>Mostrar solo mis solicitudes';
                labelSwitch.parentElement.classList.remove('text-success');
            }
        });
    }
});

function filtrarSolicitudes(soloMias) {
    const filas = document.querySelectorAll('tbody tr[data-ciudadano-id]');
    let contador = 0;
    
    filas.forEach(fila => {
        const ciudadanoId = parseInt(fila.getAttribute('data-ciudadano-id'));
        
        if (soloMias) {
            if (ciudadanoId === ciudadanoActualId) {
                fila.style.display = '';
                contador++;
            } else {
                fila.style.display = 'none';
            }
        } else {
            fila.style.display = '';
            contador++;
        }
    });
    
    // Actualizar contador
    const contadorSolicitudes = document.getElementById('contadorSolicitudes');
    if (contadorSolicitudes) {
        if (soloMias) {
            contadorSolicitudes.textContent = `${contador} solicitud${contador !== 1 ? 'es' : ''} mía${contador !== 1 ? 's' : ''}`;
            contadorSolicitudes.className = 'badge bg-success text-white';
        } else {
            contadorSolicitudes.textContent = `${contador} solicitud${contador !== 1 ? 'es' : ''}`;
            contadorSolicitudes.className = 'badge bg-primary text-white';
        }
    }
    
    // Mostrar mensaje si no hay resultados
    const tbody = document.querySelector('tbody');
    const filasVisibles = Array.from(filas).filter(f => f.style.display !== 'none');
    
    if (filasVisibles.length === 0 && soloMias) {
        if (!document.getElementById('mensajeSinResultados')) {
            const tr = document.createElement('tr');
            tr.id = 'mensajeSinResultados';
            tr.innerHTML = `
                <td colspan="7" class="text-center py-5">
                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                    <p class="text-muted mb-0">No tienes solicitudes propias aún</p>
                </td>
            `;
            tbody.appendChild(tr);
        }
    } else {
        const mensajeExistente = document.getElementById('mensajeSinResultados');
        if (mensajeExistente) {
            mensajeExistente.remove();
        }
    }
}

function verDetalle(solicitudId) {
    solicitudActualId = solicitudId;
    const modalElement = document.getElementById('modalDetalle');
    const contenido = document.getElementById('detalleContenido');
    
    // Limpiar cualquier backdrop o modal previo
    document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
    document.body.classList.remove('modal-open');
    document.body.style.overflow = '';
    document.body.style.paddingRight = '';
    
    // Crear o reutilizar instancia del modal
    if (!modalInstancia) {
        modalInstancia = new bootstrap.Modal(modalElement);
    }
    
    // Mostrar modal con loading
    modalInstancia.show();
    contenido.innerHTML = `
        <div class="text-center py-5">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Cargando...</span>
            </div>
        </div>
    `;
    
    // Cargar detalle via AJAX
    fetch(`/api/v1/portal/solicitudes/${solicitudId}`, {
        method: 'GET',
        headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        credentials: 'same-origin'
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            const solicitud = result.data;
            // Colores según ID de estado
            const estadoColores = {
                43: 'secondary',  // Recibida
                44: 'info',       // En Revisión
                45: 'primary',    // Asignada
                46: 'warning',    // En Proceso
                47: 'success',    // Resuelto
                48: 'danger',     // Rechazada
                49: 'dark'        // Cancelada
            };
            const estadoColor = estadoColores[solicitud.estado.id] || 'secondary';
            
            // Verificar si puede calificar (estado 47 = Resuelto, sin calificación y es el dueño)
            const ciudadanoActualId = {{ session('portal_ciudadano_id') }};
            const esDueno = solicitud.ciudadano_id == ciudadanoActualId;
            
            console.log('=== DEBUG CALIFICACIÓN ===');
            console.log('Estado ID:', solicitud.estado.id);
            console.log('Estado Nombre:', solicitud.estado.nombre);
            console.log('Calificación actual:', solicitud.calificacion);
            console.log('Ciudadano Actual ID:', ciudadanoActualId);
            console.log('Ciudadano Dueño ID:', solicitud.ciudadano_id);
            console.log('Es dueño:', esDueno);
            console.log('Condición 1 - Estado 47:', solicitud.estado.id == 47);
            console.log('Condición 2 - Sin calificación:', !solicitud.calificacion);
            console.log('Condición 3 - Es dueño:', esDueno);
            
            solicitudPuedeCalificar = solicitud.estado.id == 47 && !solicitud.calificacion && esDueno;
            console.log('PUEDE CALIFICAR:', solicitudPuedeCalificar);
            console.log('========================');
            
            let adjuntosHtml = '';
            if (solicitud.adjuntos && solicitud.adjuntos.length > 0) {
                adjuntosHtml = `
                    <div class="col-12 mb-3">
                        <strong><i class="fas fa-paperclip me-2"></i>Adjuntos:</strong>
                        <ul class="list-unstyled mt-2">
                            ${solicitud.adjuntos.map(adj => `
                                <li class="mb-1">
                                    <a href="${adj.url}" target="_blank" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-download me-1"></i>${adj.nombre_archivo}
                                    </a>
                                </li>
                            `).join('')}
                        </ul>
                    </div>
                `;
            }
            
            let seguimientosHtml = '';
            if (solicitud.seguimientos_visibles && solicitud.seguimientos_visibles.length > 0) {
                seguimientosHtml = `
                    <div class="col-12 mb-3">
                        <strong><i class="fas fa-history me-2"></i>Historial de Seguimientos:</strong>
                        <div class="mt-3">
                            ${solicitud.seguimientos_visibles.map((seg, index) => `
                                <div class="border-start border-3 border-primary ps-3 pb-3 ${index < solicitud.seguimientos_visibles.length - 1 ? 'mb-3' : ''}">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="badge bg-primary text-white">${new Date(seg.fecha).toLocaleDateString('es-CO', {
                                            year: 'numeric',
                                            month: 'long',
                                            day: 'numeric',
                                            hour: '2-digit',
                                            minute: '2-digit'
                                        })}</span>
                                        ${seg.usuario ? `<small class="text-muted"><i class="fas fa-user me-1"></i>${seg.usuario}</small>` : ''}
                                    </div>
                                    <p class="mb-0 text-dark">${seg.descripcion}</p>
                                </div>
                            `).join('')}
                        </div>
                    </div>
                `;
            }
            
            let calificacionHtml = '';
            if (solicitud.calificacion) {
                calificacionHtml = `
                    <div class="col-12 mb-3">
                        <div class="alert alert-success">
                            <strong><i class="fas fa-star me-2"></i>Tu Calificación:</strong>
                            <div class="mt-2 d-flex align-items-center gap-2">
                                <span class="fs-4">${'⭐'.repeat(solicitud.calificacion)}</span>
                                <span class="badge bg-success text-white">${solicitud.calificacion}/5</span>
                            </div>
                            ${solicitud.comentario_calificacion ? `<p class="mt-2 mb-0 text-muted"><em>"${solicitud.comentario_calificacion}"</em></p>` : ''}
                        </div>
                    </div>
                `;
            } else if (solicitudPuedeCalificar) {
                calificacionHtml = `
                    <div class="col-12 mb-3">
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>Esta solicitud ha sido resuelta. Puedes calificarla haciendo clic en el botón "Calificar Solicitud" al final.
                        </div>
                    </div>
                `;
            }
            
            contenido.innerHTML = `
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <strong><i class="fas fa-barcode me-2"></i>Código:</strong>
                        <p class="mb-0 mt-1 text-primary fw-bold">${solicitud.codigo}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong><i class="fas fa-flag me-2"></i>Estado:</strong>
                        <div class="mt-1">
                            <span class="badge bg-${estadoColor} text-white fs-6">${solicitud.estado.nombre}</span>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong><i class="fas fa-users me-2"></i>Junta:</strong>
                        <p class="mb-0 mt-1">${solicitud.junta.nombre}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong><i class="fas fa-tag me-2"></i>Categoría:</strong>
                        <p class="mb-0 mt-1">${solicitud.categoria.nombre}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong><i class="fas fa-exclamation-circle me-2"></i>Prioridad:</strong>
                        <p class="mb-0 mt-1">${solicitud.prioridad.nombre}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <strong><i class="fas fa-calendar me-2"></i>Fecha Solicitud:</strong>
                        <p class="mb-0 mt-1">${new Date(solicitud.fecha_solicitud).toLocaleDateString('es-CO', { 
                            year: 'numeric', 
                            month: 'long', 
                            day: 'numeric' 
                        })}</p>
                    </div>
                    <div class="col-12 mb-3">
                        <hr>
                        <strong><i class="fas fa-heading me-2"></i>Asunto:</strong>
                        <p class="mt-2 mb-0 fs-5">${solicitud.asunto}</p>
                    </div>
                    <div class="col-12 mb-3">
                        <strong><i class="fas fa-align-left me-2"></i>Descripción:</strong>
                        <p class="mt-2 mb-0 text-justify">${solicitud.descripcion}</p>
                    </div>
                    ${solicitud.ubicacion ? `
                        <div class="col-12 mb-3">
                            <strong><i class="fas fa-map-marker-alt me-2"></i>Ubicación:</strong>
                            <p class="mt-2 mb-0">${solicitud.ubicacion}</p>
                        </div>
                    ` : ''}
                    ${adjuntosHtml}
                    ${calificacionHtml}
                    ${seguimientosHtml}
                </div>
            `;
            
            // Actualizar footer del modal
            const modalFooter = document.querySelector('#modalDetalle .modal-footer');
            if (solicitudPuedeCalificar) {
                modalFooter.innerHTML = `
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    <button type="button" class="btn btn-success" onclick="mostrarFormularioCalificacion()">
                        <i class="fas fa-star me-2"></i>Calificar Solicitud
                    </button>
                `;
            } else {
                modalFooter.innerHTML = `
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                `;
            }
            
        } else {
            contenido.innerHTML = `
                <div class="alert alert-danger" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i>${result.message || 'Error al cargar el detalle'}
                </div>
            `;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        contenido.innerHTML = `
            <div class="alert alert-danger" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i>Error al cargar los detalles de la solicitud
            </div>
        `;
    });
}

function mostrarFormularioCalificacion() {
    const contenido = document.getElementById('detalleContenido');
    contenido.innerHTML = `
        <div class="text-center mb-4">
            <h4><i class="fas fa-star text-warning me-2"></i>Califica esta solicitud</h4>
            <p class="text-muted">Tu opinión es muy importante para nosotros</p>
        </div>
        <form id="formCalificar">
            <div class="mb-4 text-center">
                <label class="form-label fw-bold">Calificación:</label>
                <div class="rating-stars" id="ratingStars">
                    ${[1, 2, 3, 4, 5].map(num => `
                        <i class="fas fa-star fa-3x rating-star" data-rating="${num}" style="cursor: pointer; color: #ddd; margin: 0 5px;"></i>
                    `).join('')}
                </div>
                <input type="hidden" id="calificacion" name="calificacion" required>
                <div class="invalid-feedback d-block" id="errorCalificacion" style="display: none !important;">
                    Por favor selecciona una calificación
                </div>
            </div>
            <div class="mb-3">
                <label for="comentario_calificacion" class="form-label fw-bold">Comentario (opcional):</label>
                <textarea class="form-control" id="comentario_calificacion" name="comentario_calificacion" rows="4" 
                    maxlength="500" placeholder="Cuéntanos tu experiencia..."></textarea>
                <small class="text-muted">Máximo 500 caracteres</small>
            </div>
            <div id="alertCalificar"></div>
        </form>
    `;
    
    // Manejo de estrellas
    const stars = document.querySelectorAll('.rating-star');
    stars.forEach(star => {
        star.addEventListener('click', function() {
            const rating = parseInt(this.dataset.rating);
            document.getElementById('calificacion').value = rating;
            document.getElementById('errorCalificacion').style.display = 'none';
            
            // Actualizar visualización de estrellas
            stars.forEach(s => {
                const starRating = parseInt(s.dataset.rating);
                s.style.color = starRating <= rating ? '#ffc107' : '#ddd';
            });
        });
        
        // Hover effect
        star.addEventListener('mouseenter', function() {
            const rating = parseInt(this.dataset.rating);
            stars.forEach(s => {
                const starRating = parseInt(s.dataset.rating);
                s.style.color = starRating <= rating ? '#ffc107' : '#ddd';
            });
        });
    });
    
    // Restaurar color al salir
    document.getElementById('ratingStars').addEventListener('mouseleave', function() {
        const currentRating = parseInt(document.getElementById('calificacion').value) || 0;
        stars.forEach(s => {
            const starRating = parseInt(s.dataset.rating);
            s.style.color = starRating <= currentRating ? '#ffc107' : '#ddd';
        });
    });
    
    // Actualizar footer
    const modalFooter = document.querySelector('#modalDetalle .modal-footer');
    modalFooter.innerHTML = `
        <button type="button" class="btn btn-secondary" onclick="verDetalle(${solicitudActualId})">
            <i class="fas fa-arrow-left me-2"></i>Volver
        </button>
        <button type="button" class="btn btn-success" onclick="enviarCalificacion()">
            <i class="fas fa-paper-plane me-2"></i>Enviar Calificación
        </button>
    `;
}

function enviarCalificacion() {
    const calificacion = document.getElementById('calificacion').value;
    const comentarioCalificacion = document.getElementById('comentario_calificacion').value;
    const alertDiv = document.getElementById('alertCalificar');
    
    if (!calificacion) {
        document.getElementById('errorCalificacion').style.display = 'block';
        return;
    }
    
    alertDiv.innerHTML = `
        <div class="alert alert-info">
            <i class="fas fa-spinner fa-spin me-2"></i>Enviando calificación...
        </div>
    `;
    
    fetch(`/api/v1/portal/solicitudes/${solicitudActualId}/calificar`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        credentials: 'same-origin',
        body: JSON.stringify({
            calificacion: parseInt(calificacion),
            comentario: comentarioCalificacion
        })
    })
    .then(response => response.json())
    .then(result => {
        if (result.success) {
            alertDiv.innerHTML = `
                <div class="alert alert-success">
                    <i class="fas fa-check-circle me-2"></i>${result.message}
                </div>
            `;
            
            setTimeout(() => {
                verDetalle(solicitudActualId);
            }, 1500);
        } else {
            alertDiv.innerHTML = `
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i>${result.message}
                </div>
            `;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alertDiv.innerHTML = `
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-triangle me-2"></i>Error al enviar la calificación
            </div>
        `;
    });
}

// Event listener para limpiar backdrop al cerrar modal
document.addEventListener('DOMContentLoaded', function() {
    const modalElement = document.getElementById('modalDetalle');
    
    modalElement.addEventListener('hidden.bs.modal', function() {
        // Eliminar todos los backdrops que puedan quedar
        document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
        
        // Restaurar el body
        document.body.classList.remove('modal-open');
        document.body.style.overflow = '';
        document.body.style.paddingRight = '';
        
        // Resetear la instancia del modal
        if (modalInstancia) {
            modalInstancia.dispose();
            modalInstancia = null;
        }
    });
});
</script>
@endpush
@endsection
