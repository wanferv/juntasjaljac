@extends('layouts.tabler')

@section('title', 'Gestión de Contratos Inteligentes')

@section('content')
<div class="page-wrapper">
    <div class="page-body">
        <div class="container-xl">
            <div class="row mb-3">
                <div class="col-12 d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="page-title">
                            <i class="ti ti-robot me-2"></i> Contratos Inteligentes
                        </h2>
                        <div class="text-muted mt-1">Gestión de reglas autoejecutables en blockchain</div>
                    </div>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCrearContrato">
                        <i class="ti ti-plus me-2"></i> Nuevo Contrato
                    </button>
                </div>
            </div>

            <!-- Filtros -->
            <div class="card mb-3">
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <select class="form-select" id="filtroTipoContrato">
                                <option value="">Todos los tipos</option>
                                @foreach($tiposContrato as $tipo)
                                    <option value="{{ $tipo->id }}">{{ $tipo->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select class="form-select" id="filtroActivo">
                                <option value="">Todos los estados</option>
                                <option value="1">Activos</option>
                                <option value="0">Inactivos</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button class="btn btn-primary w-100" onclick="cargarContratos()">
                                <i class="ti ti-search me-2"></i> Buscar
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Lista de Contratos -->
            <div id="listaContratos" class="row row-cards">
                <!-- Cargado vía JS -->
            </div>
        </div>
    </div>
</div>

<!-- Modal Crear Contrato -->
<div class="modal fade" id="modalCrearContrato" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Crear Nuevo Contrato Inteligente</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-info">
                    <i class="ti ti-info-circle me-2"></i>
                    <strong>Nota:</strong> Los contratos inteligentes se ejecutan automáticamente cuando se cumplen las condiciones definidas.
                </div>
                <p class="text-muted">Funcionalidad en desarrollo. Por ahora, los contratos se gestionan mediante código.</p>
                <p class="text-muted">Consulte la documentación en <code>docs/CONTRATOS_INTELIGENTES.md</code></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-link link-secondary" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Detalle Contrato -->
<div class="modal fade" id="modalDetalleContrato" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detalle del Contrato</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="detalleContratoContent">
                    <!-- Cargado dinámicamente -->
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    const API_URL = '/api/v1/contratos';

    document.addEventListener('DOMContentLoaded', function() {
        cargarContratos();
    });

    function cargarContratos() {
        const lista = document.getElementById('listaContratos');
        lista.innerHTML = '<div class="col-12 text-center p-5"><div class="spinner-border text-primary"></div></div>';

        const params = new URLSearchParams({
            tipo_contrato_id: document.getElementById('filtroTipoContrato').value,
            activo: document.getElementById('filtroActivo').value
        });

        fetch(`${API_URL}?${params}`, {
            credentials: 'same-origin',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(res => {
            if (!res.ok) throw new Error('Error en la petición');
            return res.json();
        })
        .then(data => {
            lista.innerHTML = '';
            if (data.data.length === 0) {
                lista.innerHTML = '<div class="col-12"><div class="empty"><p class="empty-title">No hay contratos registrados</p></div></div>';
                return;
            }

            data.data.forEach(contrato => {
                lista.innerHTML += generarCardContrato(contrato);
            });
        })
        .catch(err => {
            console.error('Error:', err);
            lista.innerHTML = '<div class="col-12"><div class="alert alert-danger">Error al cargar contratos</div></div>';
        });
    }

    function generarCardContrato(contrato) {
        const iconoTipo = {
            1: 'ti ti-circle-check',
            2: 'ti ti-signature',
            3: 'ti ti-calendar-x',
            4: 'ti ti-bell'
        };

        const colorTipo = {
            1: 'success',
            2: 'info',
            3: 'warning',
            4: 'primary'
        };

        const tipo = contrato.tipo_contrato || {};
        const icon = iconoTipo[tipo.id] || 'ti ti-robot';
        const color = colorTipo[tipo.id] || 'secondary';

        return `
            <div class="col-md-6 col-lg-4">
                <div class="card">
                    <div class="card-status-top bg-${color}"></div>
                    <div class="card-body">
                        <div class="d-flex align-items-center mb-3">
                            <span class="avatar me-3 bg-${color}-lt">
                                <i class="${icon}"></i>
                            </span>
                            <div class="flex-fill">
                                <h3 class="card-title mb-1">${contrato.name}</h3>
                                <span class="badge bg-${color}-lt">${tipo.name || 'N/A'}</span>
                            </div>
                        </div>
                        <p class="text-muted small mb-3">${contrato.descripcion || 'Sin descripción'}</p>
                        <div class="row mb-3">
                            <div class="col-6">
                                <small class="text-muted">Prioridad</small>
                                <div class="fw-bold">${contrato.prioridad}</div>
                            </div>
                            <div class="col-6">
                                <small class="text-muted">Estado</small>
                                <div>
                                    <span class="badge ${contrato.activo ? 'bg-success' : 'bg-secondary'}">
                                        ${contrato.activo ? 'Activo' : 'Inactivo'}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="btn-list">
                            <button class="btn btn-sm btn-outline-info" onclick="verDetalle(${contrato.id})">
                                <i class="ti ti-info-circle me-1"></i> Ver Detalle
                            </button>
                            ${contrato.activo ? 
                                `<button class="btn btn-sm btn-outline-secondary" onclick="desactivar(${contrato.id})">
                                    <i class="ti ti-player-pause me-1"></i> Desactivar
                                </button>` :
                                `<button class="btn btn-sm btn-outline-success" onclick="activar(${contrato.id})">
                                    <i class="ti ti-player-play me-1"></i> Activar
                                </button>`
                            }
                        </div>
                    </div>
                </div>
            </div>
        `;
    }

    function verDetalle(contratoId) {
        const content = document.getElementById('detalleContratoContent');
        content.innerHTML = '<div class="text-center p-5"><div class="spinner-border text-primary"></div></div>';
        
        const modal = new bootstrap.Modal(document.getElementById('modalDetalleContrato'));
        modal.show();

        fetch(`${API_URL}/${contratoId}`, {
            credentials: 'same-origin',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                const contrato = data.data;
                content.innerHTML = `
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6 class="text-muted">INFORMACIÓN GENERAL</h6>
                            <table class="table table-sm">
                                <tr><td class="fw-bold">Nombre:</td><td>${contrato.name}</td></tr>
                                <tr><td class="fw-bold">Tipo:</td><td>${contrato.tipo_contrato?.name || 'N/A'}</td></tr>
                                <tr><td class="fw-bold">Prioridad:</td><td>${contrato.prioridad}</td></tr>
                                <tr><td class="fw-bold">Estado:</td><td>
                                    <span class="badge ${contrato.activo ? 'bg-success' : 'bg-secondary'}">
                                        ${contrato.activo ? 'Activo' : 'Inactivo'}
                                    </span>
                                </td></tr>
                                <tr><td class="fw-bold">Creado por:</td><td>${contrato.creador?.name || 'N/A'}</td></tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted">CONDICIONES</h6>
                            ${contrato.condiciones && contrato.condiciones.length > 0 ? `
                                <ul class="list-unstyled">
                                    ${contrato.condiciones.map(cond => `
                                        <li class="mb-2">
                                            <span class="badge bg-blue-lt">${cond.tipo}</span>
                                            <small class="text-muted d-block">${cond.descripcion || 'Sin descripción'}</small>
                                        </li>
                                    `).join('')}
                                </ul>
                            ` : '<p class="text-muted">Sin condiciones</p>'}
                        </div>
                    </div>
                    <hr>
                    <div class="mb-3">
                        <h6 class="text-muted">ACCIONES</h6>
                        ${contrato.acciones && contrato.acciones.length > 0 ? `
                            <ul class="list-unstyled">
                                ${contrato.acciones.map(accion => `
                                    <li class="mb-2">
                                        <span class="badge bg-green-lt">${accion.tipo}</span>
                                        <small class="text-muted d-block">${accion.descripcion || 'Sin descripción'}</small>
                                    </li>
                                `).join('')}
                            </ul>
                        ` : '<p class="text-muted">Sin acciones</p>'}
                    </div>
                    ${contrato.ejecuciones && contrato.ejecuciones.length > 0 ? `
                        <hr>
                        <h6 class="text-muted">ÚLTIMAS EJECUCIONES</h6>
                        <div class="list-group">
                            ${contrato.ejecuciones.slice(0, 5).map(ejecucion => `
                                <div class="list-group-item">
                                    <div class="d-flex justify-content-between">
                                        <strong>Documento ID: ${ejecucion.id_documento}</strong>
                                        <small class="text-muted">${new Date(ejecucion.ejecutado_at).toLocaleString()}</small>
                                    </div>
                                    <small class="text-muted">Evento: ${ejecucion.evento_disparador}</small><br>
                                    <span class="badge ${ejecucion.condiciones_cumplidas ? 'bg-success' : 'bg-secondary'}">
                                        ${ejecucion.condiciones_cumplidas ? 'Ejecutado' : 'No ejecutado'}
                                    </span>
                                </div>
                            `).join('')}
                        </div>
                    ` : ''}
                `;
            } else {
                content.innerHTML = '<div class="alert alert-danger">Error al cargar detalle</div>';
            }
        })
        .catch(err => {
            console.error(err);
            content.innerHTML = '<div class="alert alert-danger">Error de conexión</div>';
        });
    }

    function activar(contratoId) {
        Swal.fire({
            title: '¿Activar contrato?',
            text: 'El contrato comenzará a ejecutarse automáticamente',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Sí, activar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                cambiarEstado(contratoId, true);
            }
        });
    }

    function desactivar(contratoId) {
        Swal.fire({
            title: '¿Desactivar contrato?',
            text: 'El contrato dejará de ejecutarse automáticamente',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Sí, desactivar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                cambiarEstado(contratoId, false);
            }
        });
    }

    function cambiarEstado(contratoId, activar) {
        fetch(`${API_URL}/${contratoId}/${activar ? 'activar' : 'desactivar'}`, {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                Swal.fire('Éxito', `Contrato ${activar ? 'activado' : 'desactivado'} correctamente`, 'success');
                cargarContratos();
            } else {
                Swal.fire('Error', data.message || 'No se pudo cambiar el estado', 'error');
            }
        })
        .catch(err => {
            console.error(err);
            Swal.fire('Error', 'Error de conexión', 'error');
        });
    }
</script>
@endpush
@endsection
