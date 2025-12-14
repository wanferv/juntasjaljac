@extends('layouts.tabler')

@section('title', 'Gestión de Dignatarios')

@section('content')
@php
    $activeJuntaId = session('active_junta_id');
    $activeJuntaName = session('active_junta_name');
@endphp

<style>
    #tablaDignatarios {
        border-collapse: separate;
        border-spacing: 0 10px;
    }
    
    #tablaDignatarios thead th {
        border-bottom: none;
        text-transform: uppercase;
        font-size: 0.75rem;
        font-weight: 600;
        color: #6c757d;
        background: transparent;
        padding-bottom: 0.5rem;
    }
    
    #tablaDignatarios tbody tr {
        background-color: #fff;
        box-shadow: 0 2px 6px rgba(0,0,0,0.04);
        border-radius: 6px;
        transition: all 0.2s ease;
    }
    
    #tablaDignatarios tbody tr:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 12px rgba(0,0,0,0.08);
        z-index: 1;
        position: relative;
    }
    
    #tablaDignatarios tbody td {
        background-color: #fff;
        border-top: 1px solid #f0f2f5;
        border-bottom: 1px solid #f0f2f5;
        padding-top: 1rem;
        padding-bottom: 1rem;
        vertical-align: middle;
    }
    
    #tablaDignatarios tbody td:first-child {
        border-left-width: 5px;
        border-left-style: solid;
        border-top-left-radius: 6px;
        border-bottom-left-radius: 6px;
        border-left-color: #206bc4;
        border-top: 1px solid #f0f2f5;
        border-bottom: 1px solid #f0f2f5;
    }
    
    #tablaDignatarios tbody td:last-child {
        border-right: 1px solid #f0f2f5;
        border-top-right-radius: 6px;
        border-bottom-right-radius: 6px;
    }

    .filtros-section .form-label,
    .filtros-section .form-control,
    .filtros-section .form-select {
        font-size: 0.82rem !important;
    }
    .filtros-section .btn {
        font-size: 0.78rem !important;
        padding: 0.25rem 0.5rem !important;
        border-radius: 8px !important;
    }
    
    #resultado_busqueda .list-group-item {
        cursor: pointer;
        transition: all 0.2s;
    }
    #resultado_busqueda .list-group-item:hover {
        background-color: #f8f9fa;
        border-color: #206bc4;
    }
</style>

<div class="page-wrapper">
    <div class="page-body">
        <div class="container-xl">
            <!-- Header -->
            <div class="row mb-3">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center gap-3">
                                <h3 class="card-title mb-0">
                                    <i class="ti ti-users-group me-2"></i>
                                    Gestión de Dignatarios
                                </h3>
                                @if(session('active_junta_id'))
                                <div class="alert alert-info mb-0 d-flex align-items-center" style="padding: 0.5rem 0.75rem;">
                                    <i class="ti ti-circle-check me-2"></i>
                                    <div>
                                        <strong>Junta Activa:</strong>
                                        <span class="ms-1">{{ session('active_junta_name') }}</span>
                                    </div>
                                </div>
                                @endif
                            </div>
                            <div class="btn-list">
                                <!-- Botones de Exportar unidos y pequeños -->
                                <div class="btn-group btn-group-sm me-2" role="group">
                                    <button class="btn btn-outline-success" onclick="exportar('excel')" data-bs-toggle="tooltip" title="Exportar a Excel">
                                        <i class="ti ti-file-spreadsheet me-1"></i>
                                        Excel
                                    </button>
                                    <button class="btn btn-outline-primary" onclick="exportar('csv')" data-bs-toggle="tooltip" title="Exportar a CSV">
                                        <i class="ti ti-file-text me-1"></i>
                                        CSV
                                    </button>
                                    <button class="btn btn-outline-danger" onclick="exportar('pdf')" data-bs-toggle="tooltip" title="Exportar a PDF">
                                        <i class="ti ti-file-type-pdf me-1"></i>
                                        PDF
                                    </button>
                                </div>
                                <a href="{{ route('organigrama.index') }}" class="btn btn-outline-primary btn-sm">
                                    <i class="ti ti-sitemap me-1"></i>
                                    Ver Organigrama
                                </a>
                                <button type="button" class="btn btn-primary btn-sm" onclick="abrirModalCrear()">
                                    <i class="ti ti-plus me-1"></i>
                                    Nuevo Dignatario
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filtros -->
            <div class="row mb-3">
                <div class="col-12">
                    <div class="card filtros-section">
                        <div class="card-body">
                            <div class="row g-2">
                                <div class="col-md-4">
                                    <label class="form-label">Periodo</label>
                                    <select class="form-select" id="filtroPeriodo">
                                        <option value="">Todos los periodos</option>
                                        @foreach($periodos as $periodo)
                                        <option value="{{ $periodo->id }}">{{ $periodo->nombre }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Estado</label>
                                    <select class="form-select" id="filtroEstado">
                                        <option value="">Todos</option>
                                        <option value="activo">Activo</option>
                                        <option value="inactivo">Inactivo</option>
                                        <option value="suspendido">Suspendido</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Cargo</label>
                                    <select class="form-select" id="filtroCargo">
                                        <option value="">Todos los cargos</option>
                                    </select>
                                </div>
                                <div class="col-md-2 d-flex align-items-end">
                                    <button type="button" class="btn btn-primary w-100" onclick="cargarDignatarios()">
                                        <i class="ti ti-search me-1"></i>
                                        Filtrar
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabla -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table" id="tablaDignatarios">
                                    <thead>
                                        <tr>
                                            <th>Dignatario</th>
                                            <th>Cargo</th>
                                            <th>Periodo</th>
                                            <th>Posesión</th>
                                            <th>Estado</th>
                                            <th class="text-end">Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody id="bodyDignatarios">
                                        <tr>
                                            <td colspan="6" class="text-center py-5">
                                                <div class="spinner-border text-primary" role="status">
                                                    <span class="visually-hidden">Cargando...</span>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div id="paginacion" class="mt-3"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Crear/Editar -->
<div class="modal fade" id="modalDignatario" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Nuevo Dignatario</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="formDignatario">
                    <input type="hidden" id="dignatario_id" name="id">
                    
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label required">Periodo</label>
                            <select class="form-select" id="id_periodo" name="id_periodo" required>
                                <option value="">Seleccione...</option>
                                @foreach($periodos as $periodo)
                                <option value="{{ $periodo->id }}">{{ $periodo->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label required">Fecha de Posesión</label>
                            <input type="date" class="form-control" id="fecha_posesion" name="fecha_posesion" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label required">Búsqueda de Ciudadano</label>
                        <div class="row g-2">
                            <div class="col-md-4">
                                <select class="form-select" id="tipo_identificacion">
                                    <option value="">Tipo Doc.</option>
                                    <option value="CC">Cédula Ciudadanía</option>
                                    <option value="CE">Cédula Extranjería</option>
                                    <option value="TI">Tarjeta Identidad</option>
                                    <option value="PA">Pasaporte</option>
                                </select>
                            </div>
                            <div class="col-md-5">
                                <input type="text" class="form-control" id="numero_identificacion" placeholder="Número de documento">
                            </div>
                            <div class="col-md-3">
                                <button type="button" class="btn btn-primary w-100" onclick="buscarCiudadanoPorDocumento()">
                                    <i class="ti ti-search"></i> Buscar
                                </button>
                            </div>
                        </div>
                        <div id="resultado_busqueda" class="mt-2"></div>
                        <input type="hidden" id="id_ciudadano" name="id_ciudadano" required>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label required">Cargo</label>
                            <select class="form-select" id="id_cargo" name="id_cargo" required>
                                <option value="">Seleccione...</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Comisión</label>
                            <select class="form-select" id="id_comision" name="id_comision">
                                <option value="">Ninguna</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Documento de Nombramiento (PDF)</label>
                        <input type="file" class="form-control" id="documento_nombramiento" name="documento_nombramiento" accept=".pdf">
                        <small class="form-hint">Máximo 5MB</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Observaciones</label>
                        <textarea class="form-control" id="observaciones" name="observaciones" rows="3"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="guardarDignatario()">
                    <i class="ti ti-check me-1"></i>
                    Guardar
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Ver Detalle -->
<div class="modal fade" id="modalDetalle" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detalle del Dignatario</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="detalleContent">
                <!-- Contenido dinámico -->
            </div>
        </div>
    </div>
</div>

@endsection

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
const activeJuntaId = {{ $activeJuntaId ?? 'null' }};
const activeJuntaName = "{{ $activeJuntaName ?? '' }}";

document.addEventListener('DOMContentLoaded', function() {
    // Mostrar alerta de junta activa
    if (activeJuntaName) {
        Swal.fire({
            icon: 'info',
            title: 'Junta Activa',
            text: `Trabajando con: ${activeJuntaName}`,
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true
        });
    }

    // Cargar datos iniciales
    cargarCargos();
    cargarComisiones();
    cargarDignatarios();
    
    // Enter en campo de búsqueda
    document.getElementById('numero_identificacion').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            buscarCiudadanoPorDocumento();
        }
    });
});

function cargarCargos() {
    fetch('/api/cargos')
        .then(r => r.json())
        .then(data => {
            const select = document.getElementById('id_cargo');
            const selectFiltro = document.getElementById('filtroCargo');
            select.innerHTML = '<option value="">Seleccione...</option>';
            selectFiltro.innerHTML = '<option value="">Todos los cargos</option>';
            data.forEach(cargo => {
                select.innerHTML += `<option value="${cargo.id}">${cargo.nombre}</option>`;
                selectFiltro.innerHTML += `<option value="${cargo.id}">${cargo.nombre}</option>`;
            });
        });
}

function cargarComisiones() {
    fetch('/api/comisiones')
        .then(r => r.json())
        .then(data => {
            const select = document.getElementById('id_comision');
            select.innerHTML = '<option value="">Ninguna</option>';
            data.forEach(comision => {
                select.innerHTML += `<option value="${comision.id}">${comision.nombre}</option>`;
            });
        });
}

function cargarDignatarios(page = 1) {
    if (!activeJuntaId) {
        Swal.fire('Error', 'No hay junta activa seleccionada', 'error');
        return;
    }

    const periodo = document.getElementById('filtroPeriodo').value;
    const estado = document.getElementById('filtroEstado').value;
    const cargo = document.getElementById('filtroCargo').value;

    const params = new URLSearchParams({
        id_junta: activeJuntaId,
        page: page
    });
    if (periodo) params.append('id_periodo', periodo);
    if (estado) params.append('estado', estado);
    if (cargo) params.append('id_cargo', cargo);

    fetch(`/api/dignatarios?${params}`)
        .then(r => r.json())
        .then(data => {
            renderTabla(data.data);
            renderPaginacion(data);
        });
}

function renderTabla(dignatarios) {
    const tbody = document.getElementById('bodyDignatarios');
    
    if (dignatarios.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="6" class="text-center py-5">
                    <i class="ti ti-user-off icon icon-lg text-muted mb-3" style="font-size: 3rem;"></i>
                    <p class="text-muted">No se encontraron dignatarios</p>
                </td>
            </tr>
        `;
        return;
    }

    tbody.innerHTML = dignatarios.map(d => {
        const estadoBadge = {
            'activo': '<span class="badge bg-success text-white">Activo</span>',
            'inactivo': '<span class="badge bg-secondary text-white">Inactivo</span>',
            'suspendido': '<span class="badge bg-warning text-white">Suspendido</span>'
        }[d.estado] || `<span class="badge text-white">${d.estado}</span>`;

        const initials = d.nombre_completo.split(' ').slice(0, 2).map(n => n[0]).join('');
        const comisionHtml = d.comision ? `<br><small class="text-muted">${d.comision.nombre}</small>` : '';

        return `
            <tr>
                <td>
                    <div class="d-flex align-items-center">
                        <div class="avatar me-2">${initials}</div>
                        <div>
                            <div class="fw-bold">${d.nombre_completo}</div>
                            <small class="text-muted">${d.ciudadano.numero_identificacion}</small>
                        </div>
                    </div>
                </td>
                <td>
                    <span class="badge bg-primary text-white">${d.cargo.nombre}</span>
                    ${comisionHtml}
                </td>
                <td>${d.periodo.nombre}</td>
                <td>${formatDate(d.fecha_posesion)}</td>
                <td>${estadoBadge}</td>
                <td class="text-center">
                    <div class="btn-group" role="group">
                        <button class="btn btn-sm btn-outline-info" onclick="verDetalle(${d.id})" title="Ver detalles">
                            <i class="ti ti-eye"></i>
                        </button>
                        <button class="btn btn-sm btn-outline-warning" onclick="abrirModalEditar(${d.id})" title="Editar">
                            <i class="ti ti-edit"></i>
                        </button>
                        <button class="btn btn-sm btn-outline-danger" onclick="eliminarDignatario(${d.id})" title="Eliminar">
                            <i class="ti ti-trash"></i>
                        </button>
                    </div>
                </td>
            </tr>
        `;
    }).join('');
}

function renderPaginacion(data) {
    const pag = document.getElementById('paginacion');
    if (data.last_page <= 1) {
        pag.innerHTML = '';
        return;
    }

    let html = '<nav><ul class="pagination pagination-sm justify-content-center">';
    for (let i = 1; i <= data.last_page; i++) {
        const active = i === data.current_page ? 'active' : '';
        html += `<li class="page-item ${active}"><a class="page-link" href="#" onclick="cargarDignatarios(${i}); return false;">${i}</a></li>`;
    }
    html += '</ul></nav>';
    pag.innerHTML = html;
}

function buscarCiudadanoPorDocumento() {
    const tipo = document.getElementById('tipo_identificacion').value;
    const numero = document.getElementById('numero_identificacion').value;
    const resultado = document.getElementById('resultado_busqueda');
    
    if (!numero || numero.trim() === '') {
        Swal.fire('Error', 'Ingrese un número de documento', 'error');
        return;
    }

    resultado.innerHTML = '<div class="text-center"><div class="spinner-border spinner-border-sm text-primary"></div> Buscando...</div>';

    const params = new URLSearchParams({ q: numero });
    if (tipo) params.append('tipo', tipo);

    fetch(`{{ route("dignatarios.buscar-ciudadano") }}?${params}`)
        .then(r => r.json())
        .then(data => {
            if (data.results && data.results.length > 0) {
                let html = '<div class="list-group">';
                data.results.forEach(ciudadano => {
                    const nombreEscapado = ciudadano.text.replace(/'/g, "\\'");
                    html += `
                        <a href="#" class="list-group-item list-group-item-action ciudadano-item" 
                           data-id="${ciudadano.id}" 
                           data-nombre="${nombreEscapado}" 
                           data-documento="${ciudadano.numero_identificacion}">
                            <div class="d-flex w-100 justify-content-between">
                                <h6 class="mb-1">${ciudadano.text}</h6>
                                <small class="text-muted">${ciudadano.numero_identificacion}</small>
                            </div>
                        </a>
                    `;
                });
                html += '</div>';
                resultado.innerHTML = html;
                
                // Agregar eventos a los items
                document.querySelectorAll('.ciudadano-item').forEach(item => {
                    item.addEventListener('click', function(e) {
                        e.preventDefault();
                        seleccionarCiudadano(
                            this.dataset.id, 
                            this.dataset.nombre, 
                            this.dataset.documento
                        );
                    });
                });
            } else {
                resultado.innerHTML = '<div class="alert alert-warning">No se encontraron resultados</div>';
            }
        })
        .catch(e => {
            resultado.innerHTML = '<div class="alert alert-danger">Error en la búsqueda</div>';
        });
}

function seleccionarCiudadano(id, nombre, documento) {
    console.log('Seleccionando ciudadano:', {id, nombre, documento});
    
    const campo = document.getElementById('id_ciudadano');
    campo.value = id;
    
    console.log('Campo actualizado. Valor:', campo.value);
    
    document.getElementById('resultado_busqueda').innerHTML = `
        <div class="alert alert-success d-flex align-items-center">
            <i class="ti ti-check me-2"></i>
            <div>
                <strong>${nombre}</strong><br>
                <small>Doc: ${documento} - ID: ${id}</small>
            </div>
        </div>
    `;
}

function abrirModalCrear() {
    document.getElementById('modalTitle').textContent = 'Nuevo Dignatario';
    document.getElementById('formDignatario').reset();
    document.getElementById('dignatario_id').value = '';
    document.getElementById('id_ciudadano').value = '';
    document.getElementById('resultado_busqueda').innerHTML = '';
    document.getElementById('tipo_identificacion').value = '';
    document.getElementById('numero_identificacion').value = '';
    new bootstrap.Modal(document.getElementById('modalDignatario')).show();
}

function abrirModalEditar(id) {
    fetch(`/api/dignatarios/${id}`)
        .then(r => r.json())
        .then(data => {
            document.getElementById('modalTitle').textContent = 'Editar Dignatario';
            document.getElementById('dignatario_id').value = data.id;
            document.getElementById('id_periodo').value = data.id_periodo;
            document.getElementById('fecha_posesion').value = data.fecha_posesion;
            document.getElementById('id_cargo').value = data.id_cargo;
            document.getElementById('id_comision').value = data.id_comision || '';
            document.getElementById('observaciones').value = data.observaciones || '';
            document.getElementById('id_ciudadano').value = data.id_ciudadano;
            
            // Mostrar ciudadano seleccionado
            document.getElementById('resultado_busqueda').innerHTML = `
                <div class="alert alert-info d-flex align-items-center">
                    <i class="ti ti-user me-2"></i>
                    <div>
                        <strong>${data.nombre_completo}</strong><br>
                        <small>Doc: ${data.ciudadano.numero_identificacion}</small>
                    </div>
                </div>
            `;
            
            new bootstrap.Modal(document.getElementById('modalDignatario')).show();
        });
}

function guardarDignatario() {
    // Validar que se haya seleccionado un ciudadano
    const campo = document.getElementById('id_ciudadano');
    const idCiudadano = campo ? campo.value : null;
    
    console.log('Guardando dignatario. id_ciudadano:', idCiudadano, 'Campo existe:', !!campo);
    
    if (!idCiudadano || idCiudadano.trim() === '') {
        Swal.fire('Error', 'Debe buscar y seleccionar un ciudadano', 'error');
        console.error('id_ciudadano vacío o no encontrado');
        return;
    }

    // Validar junta activa
    if (!activeJuntaId) {
        Swal.fire('Error', 'No hay junta activa seleccionada', 'error');
        return;
    }
    
    console.log('Validaciones OK. Procediendo a guardar...');

    const form = document.getElementById('formDignatario');
    const formData = new FormData(form);
    
    // Asegurar que se incluyan los campos
    formData.set('id_junta', activeJuntaId);
    formData.set('id_ciudadano', idCiudadano);

    const id = document.getElementById('dignatario_id').value;
    const url = id ? `/api/dignatarios/${id}` : '/api/dignatarios';
    const method = id ? 'PUT' : 'POST';

    fetch(url, {
        method: method,
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            Swal.fire('Éxito', data.message, 'success');
            bootstrap.Modal.getInstance(document.getElementById('modalDignatario')).hide();
            cargarDignatarios();
        } else {
            Swal.fire('Error', data.message, 'error');
        }
    })
    .catch(e => Swal.fire('Error', 'Ocurrió un error al guardar', 'error'));
}

function eliminarDignatario(id) {
    Swal.fire({
        title: '¿Eliminar dignatario?',
        text: 'Esta acción no se puede deshacer',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d63939',
        cancelButtonText: 'Cancelar',
        confirmButtonText: 'Sí, eliminar'
    }).then(result => {
        if (result.isConfirmed) {
            fetch(`/api/dignatarios/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            })
            .then(r => r.json())
            .then(data => {
                Swal.fire('Eliminado', data.message, 'success');
                cargarDignatarios();
            });
        }
    });
}

function verDetalle(id) {
    fetch(`/api/dignatarios/${id}`)
        .then(r => r.json())
        .then(data => {
            const html = `
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-secondary">Ciudadano</label>
                        <div class="fw-bold">${data.nombre_completo}</div>
                        <small class="text-muted">${data.ciudadano.numero_identificacion}</small>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-secondary">Cargo</label>
                        <div class="fw-bold">${data.cargo.nombre}</div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-secondary">Periodo</label>
                        <div>${data.periodo.nombre}</div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label text-secondary">Estado</label>
                        <div>${data.estado}</div>
                    </div>
                    <div class="col-12 mb-3">
                        <label class="form-label text-secondary">Observaciones</label>
                        <div>${data.observaciones || 'N/A'}</div>
                    </div>
                </div>
            `;
            document.getElementById('detalleContent').innerHTML = html;
            new bootstrap.Modal(document.getElementById('modalDetalle')).show();
        });
}

function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('es-CO', { year: 'numeric', month: '2-digit', day: '2-digit' });
}

function exportar(tipo) {
    // Construir URL con filtros actuales
    let url = '';
    if (tipo === 'excel') url = '{{ route("dignatarios.export.excel") }}';
    if (tipo === 'csv') url = '{{ route("dignatarios.export.csv") }}';
    if (tipo === 'pdf') url = '{{ route("dignatarios.export.pdf") }}';
    
    const params = new URLSearchParams();
    const periodo = document.getElementById('filtroPeriodo').value;
    const estado = document.getElementById('filtroEstado').value;
    const cargo = document.getElementById('filtroCargo').value;

    if (periodo) params.append('periodo_id', periodo);
    if (estado) params.append('estado', estado);
    if (cargo) params.append('cargo_id', cargo);
    
    window.location.href = `${url}?${params.toString()}`;
}
</script>
@endpush
