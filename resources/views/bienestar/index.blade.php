@extends('layouts.tabler')

@section('title', 'Indicadores de Bienestar')

@section('content')
<div class="page-wrapper">
    <!-- Page header -->
    <div class="page-header d-print-none">
        <div class="container-xl">
            <div class="row g-2 align-items-center">
                <div class="col">
                    <h2 class="page-title">
                        <i class="ti ti-chart-radar me-2"></i> Indicadores de Bienestar y Calidad de Vida
                    </h2>
                    <div class="text-muted mt-1">Análisis predictivo basado en datos socioeconómicos</div>
                    @if(session('active_junta_id'))
                    <div class="alert alert-info mb-0 d-flex align-items-center mt-2" style="padding: 0.5rem 0.75rem; width: fit-content;">
                        <i class="ti ti-circle-check me-2"></i>
                        <div>
                            <strong>Junta Activa:</strong>
                            <span class="ms-1">{{ session('active_junta_name') }}</span>
                        </div>
                    </div>
                    @endif
                </div>
                <!-- Page title actions -->
                <div class="col-auto ms-auto d-print-none">
                    <div class="btn-list">
                        <span class="d-none d-sm-inline">
                            <a href="#" class="btn btn-white" onclick="exportarDatos('csv')">
                                <i class="ti ti-file-type-csv me-2"></i> Exportar CSV
                            </a>
                        </span>
                        <a href="#" class="btn btn-primary d-none d-sm-inline-block" onclick="recargarDatos()">
                            <i class="ti ti-refresh me-2"></i> Actualizar Datos
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Page body -->
    <div class="page-body">
        <div class="container-xl">
            
            <!-- Stats Cards -->
            <div class="row row-deck row-cards mb-4">
                <div class="col-sm-6 col-lg-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="subheader">Población Analizada</div>
                            </div>
                            <div class="h1 mb-3" id="stat-total">Cargando...</div>
                            <div class="d-flex mb-2">
                                <div>Cobertura de datos</div>
                                <div class="ms-auto">
                                    <span class="text-green d-inline-flex align-items-center lh-1">
                                        100% <i class="ti ti-trending-up ms-1"></i>
                                    </span>
                                </div>
                            </div>
                            <div class="progress progress-sm">
                                <div class="progress-bar bg-primary" style="width: 100%" role="progressbar"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="subheader">Alto Riesgo (Vulnerabilidad)</div>
                            </div>
                            <div class="h1 mb-3 text-danger" id="stat-riesgo-alto">--</div>
                            <div class="d-flex mb-2">
                                <div>Requieren atención prioritaria</div>
                            </div>
                            <div class="progress progress-sm">
                                <div class="progress-bar bg-danger" style="width: 0%" id="bar-riesgo-alto" role="progressbar"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="subheader">Bienestar Alto</div>
                            </div>
                            <div class="h1 mb-3 text-success" id="stat-bienestar">--</div>
                            <div class="d-flex mb-2">
                                <div>Condiciones favorables</div>
                            </div>
                            <div class="progress progress-sm">
                                <div class="progress-bar bg-success" style="width: 0%" id="bar-bienestar" role="progressbar"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filters & Search -->
            <div class="card mb-3">
                <div class="card-body">
                    <div class="row g-2">
                        <div class="col-md-4">
                            <div class="input-icon">
                                <span class="input-icon-addon">
                                    <i class="ti ti-search"></i>
                                </span>
                                <input type="text" id="searchInput" class="form-control" placeholder="Buscar por nombre o identificación..." onkeyup="debounceSearch()">
                            </div>
                        </div>
                        
                        <div class="col-md-3">
                            <select class="form-select" id="filterJunta" onchange="recargarDatos()" {{ !$canViewAll ? 'disabled' : '' }}>
                                @if(!$canViewAll)
                                    @if($activeJuntaId)
                                        <option value="{{ $activeJuntaId }}" selected>{{ $activeJuntaName }}</option>
                                    @else
                                        <option value="" selected>Sin Junta Activa</option>
                                    @endif
                                @else
                                    <option value="">Todas las Juntas</option>
                                    <option value="type_2">Todas las JAC</option>
                                    <option value="type_1">Todas las JAL</option>
                                    <optgroup label="Juntas Específicas" id="juntasOptions">
                                        <!-- Loaded via JS -->
                                    </optgroup>
                                @endif
                            </select>
                        </div>

                        <div class="col-md-3">
                            <select class="form-select" id="filterRiesgo" onchange="recargarDatos()">
                                <option value="">Todos los niveles de riesgo</option>
                                <option value="Alto">Riesgo Alto</option>
                                <option value="Medio">Riesgo Medio</option>
                                <option value="Bajo">Bienestar Alto</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Data Table -->
            <div class="card">
                <div class="table-responsive">
                    <table class="table table-vcenter card-table table-striped">
                        <thead>
                            <tr>
                                <th>Ciudadano</th>
                                <th>Identificación</th>
                                <th>Contacto</th>
                                <th class="text-center">Puntaje Privación</th>
                                <th class="text-center">Nivel de Riesgo</th>
                                <th class="w-1">Acciones</th>
                            </tr>
                        </thead>
                        <tbody id="tableBody">
                            <tr>
                                <td colspan="6" class="text-center py-4">
                                    <div class="spinner-border text-primary" role="status"></div>
                                    <p class="mt-2 text-muted">Cargando indicadores...</p>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="card-footer d-flex align-items-center">
                    <p class="m-0 text-muted" id="paginationInfo">Mostrando 0 de 0 registros</p>
                    <ul class="pagination m-0 ms-auto" id="paginationControls">
                        <!-- Pagination generated by JS -->
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Detalle -->
<div class="modal modal-blur fade" id="modal-detalle" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Análisis Detallado de Bienestar</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="modalBody">
                <div class="text-center py-4">
                    <div class="spinner-border" role="status"></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-link link-secondary" data-bs-dismiss="modal">Cerrar</button>
                <button type="button" class="btn btn-primary ms-auto" data-bs-dismiss="modal">
                    <i class="ti ti-check me-2"></i> Entendido
                </button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    let currentPage = 1;
    let searchTimeout;

    document.addEventListener('DOMContentLoaded', function() {
        cargarDatos();
        if(document.getElementById('filterJunta')) {
            cargarJuntas();
        }
    });

    async function cargarJuntas() {
        try {
            // Cargar todas las juntas (ajustar límite si es necesario)
            const response = await fetch('/api/v1/juntas?per_page=100');
            const result = await response.json();
            
            const optgroup = document.getElementById('juntasOptions');
            if (!optgroup) return; // Si no existe el optgroup (usuario sin permisos), salir

            // La API retorna paginación, los datos están en result.data
            const juntas = result.data; 
            
            juntas.forEach(junta => {
                const option = document.createElement('option');
                option.value = junta.id;
                option.textContent = junta.name;
                optgroup.appendChild(option);
            });
        } catch (error) {
            console.error('Error cargando juntas:', error);
        }
    }

    function debounceSearch() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            currentPage = 1;
            cargarDatos();
        }, 500);
    }

    function recargarDatos() {
        currentPage = 1;
        cargarDatos();
    }

    async function cargarDatos(page = 1) {
        currentPage = page;
        const search = document.getElementById('searchInput').value;
        const juntaId = document.getElementById('filterJunta') ? document.getElementById('filterJunta').value : '';
        const tbody = document.getElementById('tableBody');
        
        tbody.innerHTML = '<tr><td colspan="6" class="text-center py-4"><div class="spinner-border text-primary"></div></td></tr>';

        try {
            let url = `/api/v1/bienestar/listar?page=${page}&busqueda=${search}`;
            
            if(juntaId) {
                if(juntaId === 'type_2') {
                    url += `&tipo_junta_id=2`;
                } else if(juntaId === 'type_1') {
                    url += `&tipo_junta_id=1`;
                } else {
                    url += `&junta_id=${juntaId}`;
                }
            }
            
            const response = await fetch(url);
            
            if (response.status === 403) {
                const errorData = await response.json();
                if (errorData.error_code === 'NO_ACTIVE_JUNTA') {
                     tbody.innerHTML = `
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="empty">
                                    <div class="empty-icon"><i class="ti ti-building-community fs-1 text-muted"></i></div>
                                    <p class="empty-title">No hay Junta Seleccionada</p>
                                    <p class="empty-subtitle text-muted">
                                        Para ver los indicadores, debes tener una Junta de Acción Comunal activa en tu sesión.
                                    </p>
                                    <div class="empty-action">
                                        <a href="/juntas/menu" class="btn btn-primary">
                                            <i class="ti ti-click me-2"></i> Seleccionar Junta
                                        </a>
                                    </div>
                                </div>
                            </td>
                        </tr>
                     `;
                     // Limpiar paginación y stats
                     document.getElementById('paginationInfo').textContent = '';
                     document.getElementById('paginationControls').innerHTML = '';
                     return;
                }
            }

            const data = await response.json();
            
            renderTable(data.data);
            renderPagination(data);
            actualizarEstadisticas(data.data); // Simple client-side stats for demo
        } catch (error) {
            console.error('Error:', error);
            tbody.innerHTML = '<tr><td colspan="6" class="text-center text-danger py-4">Error al cargar los datos</td></tr>';
        }
    }

    function renderTable(items) {
        const tbody = document.getElementById('tableBody');
        if (items.length === 0) {
            tbody.innerHTML = '<tr><td colspan="6" class="text-center py-4">No se encontraron registros</td></tr>';
            return;
        }

        tbody.innerHTML = items.map(item => `
            <tr>
                <td>
                    <div class="d-flex py-1 align-items-center">
                        <span class="avatar me-2" style="background-image: url(https://ui-avatars.com/api/?name=${item['1er_nombre']}+${item['1er_apellido']}&background=random)"></span>
                        <div class="flex-fill">
                            <div class="font-weight-medium">${item['1er_nombre']} ${item['1er_apellido']}</div>
                            <div class="text-muted"><a href="#" class="text-reset">${item.email || 'Sin email'}</a></div>
                        </div>
                    </div>
                </td>
                <td>${item.numero_identificacion}</td>
                <td>${item.numero_contacto}</td>
                <td class="text-center">
                    <div class="h3 m-0">${item.indicador_privacion}</div>
                </td>
                <td class="text-center">
                    <span class="badge bg-${item.riesgo_color}-lt">${item.riesgo_label}</span>
                </td>
                <td class="text-end">
                    <button class="btn btn-sm btn-outline-primary" onclick="verDetalle(${item.id})">
                        <i class="ti ti-eye"></i> Ver Análisis
                    </button>
                </td>
            </tr>
        `).join('');
    }

    function renderPagination(data) {
        const info = document.getElementById('paginationInfo');
        const controls = document.getElementById('paginationControls');
        
        info.textContent = `Mostrando ${data.from || 0} a ${data.to || 0} de ${data.total} registros`;
        
        let html = '';
        if (data.prev_page_url) {
            html += `<li class="page-item"><a class="page-link" href="#" onclick="cargarDatos(${data.current_page - 1})">Anterior</a></li>`;
        } else {
            html += `<li class="page-item disabled"><a class="page-link" href="#">Anterior</a></li>`;
        }
        
        html += `<li class="page-item active"><a class="page-link" href="#">${data.current_page}</a></li>`;
        
        if (data.next_page_url) {
            html += `<li class="page-item"><a class="page-link" href="#" onclick="cargarDatos(${data.current_page + 1})">Siguiente</a></li>`;
        } else {
            html += `<li class="page-item disabled"><a class="page-link" href="#">Siguiente</a></li>`;
        }
        
        controls.innerHTML = html;
    }

    async function verDetalle(id) {
        const modal = new bootstrap.Modal(document.getElementById('modal-detalle'));
        const modalBody = document.getElementById('modalBody');
        modal.show();
        
        modalBody.innerHTML = '<div class="text-center py-4"><div class="spinner-border"></div></div>';

        try {
            const response = await fetch(`/api/v1/bienestar/detalle/${id}`);
            const result = await response.json();
            
            if(result.success) {
                const { ciudadano, indicadores, puntaje_total, riesgo } = result.data;
                
                let indicadoresHtml = indicadores.map(ind => `
                    <tr>
                        <td>${ind.categoria}</td>
                        <td>${ind.indicador}</td>
                        <td><span class="badge bg-secondary-lt">${ind.valor}</span></td>
                        <td class="text-center fw-bold">${ind.puntaje}</td>
                    </tr>
                `).join('');

                modalBody.innerHTML = `
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <h3>${ciudadano['1er_nombre']} ${ciudadano['1er_apellido']}</h3>
                            <p class="text-muted mb-0">ID: ${ciudadano.numero_identificacion}</p>
                        </div>
                        <div class="col-md-6 text-end">
                            <div class="card bg-${riesgo.color}-lt">
                                <div class="card-body py-2">
                                    <div class="text-uppercase text-muted font-weight-bold small">Nivel de Riesgo</div>
                                    <div class="h2 mb-0">${riesgo.label}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card">
                        <div class="table-responsive">
                            <table class="table table-vcenter card-table table-sm">
                                <thead>
                                    <tr>
                                        <th>Categoría</th>
                                        <th>Indicador</th>
                                        <th>Valor Registrado</th>
                                        <th class="text-center">Puntaje</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    ${indicadoresHtml}
                                    <tr class="bg-light">
                                        <td colspan="3" class="text-end fw-bold">PUNTAJE TOTAL DE PRIVACIÓN:</td>
                                        <td class="text-center fw-bold fs-3">${puntaje_total}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <div class="alert alert-info mt-3">
                        <i class="ti ti-info-circle me-2"></i>
                        El puntaje se calcula sumando las ponderaciones de cada variable socioeconómica. 
                        Un puntaje mayor indica mayor nivel de privación o vulnerabilidad.
                    </div>
                `;
            }
        } catch (error) {
            modalBody.innerHTML = '<div class="alert alert-danger">Error al cargar el detalle</div>';
        }
    }

    function actualizarEstadisticas(items) {
        // Nota: En un entorno real, estas estadísticas deberían venir del backend
        // Aquí solo mostramos un ejemplo visual basado en la página actual
        let total = items.length;
        let alto = items.filter(i => i.riesgo_nivel === 'Alto').length;
        let bajo = items.filter(i => i.riesgo_nivel === 'Bajo').length;

        document.getElementById('stat-total').textContent = total; // Should be total from DB
        document.getElementById('stat-riesgo-alto').textContent = alto;
        document.getElementById('stat-bienestar').textContent = bajo;
        
        document.getElementById('bar-riesgo-alto').style.width = `${(alto/total)*100}%`;
        document.getElementById('bar-bienestar').style.width = `${(bajo/total)*100}%`;
    }

    function exportarDatos(tipo) {
        const search = document.getElementById('searchInput').value;
        window.location.href = `/bienestar/exportar/${tipo}?busqueda=${search}`;
    }
</script>
@endpush
@endsection
