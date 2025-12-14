@extends('layouts.tabler')

@section('title', 'Gestión de Juntas')

@section('content')
<style>
    /* Estilos personalizados para la tabla tipo tarjeta */
    #tablaJuntas {
        border-collapse: separate;
        border-spacing: 0 10px; /* Espacio entre filas */
    }
    
    #tablaJuntas thead th {
        border-bottom: none;
        text-transform: uppercase;
        font-size: 0.75rem;
        font-weight: 600;
        color: #6c757d;
        background: transparent;
        padding-bottom: 0.5rem;
    }
    
    #tablaJuntas tbody tr {
        background-color: #fff;
        box-shadow: 0 2px 6px rgba(0,0,0,0.04);
        border-radius: 6px;
        transition: all 0.2s ease;
    }
    
    #tablaJuntas tbody tr:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 12px rgba(0,0,0,0.08);
        z-index: 1;
        position: relative;
    }
    
    #tablaJuntas tbody td {
        background-color: #fff;
        border-top: 1px solid #f0f2f5;
        border-bottom: 1px solid #f0f2f5;
        padding-top: 1rem;
        padding-bottom: 1rem;
        vertical-align: middle;
    }
    
    #tablaJuntas tbody td:first-child {
        border-left-width: 5px;
        border-left-style: solid;
        border-top-left-radius: 6px;
        border-bottom-left-radius: 6px;
        border-left-color: transparent; /* Se define dinámicamente */
        border-top: 1px solid #f0f2f5;
        border-bottom: 1px solid #f0f2f5;
    }
    
    #tablaJuntas tbody td:last-child {
        border-right: 1px solid #f0f2f5;
        border-top-right-radius: 6px;
        border-bottom-right-radius: 6px;
    }

    /* Estilos para la sección de filtros */
    #filtrosJuntas .form-label,
    #filtrosJuntas .form-control,
    #filtrosJuntas .form-select {
        font-size: 0.82rem !important;
    }
    #filtrosJuntas .btn {
        font-size: 0.78rem !important;
        padding: 0.35rem 0.8rem !important;
        border-radius: 8px !important;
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
                            <h3 class="card-title">
                                <i class="ti ti-users me-2"></i>
                                Gestión de Juntas de Acción Comunal (JAC/JAL)
                            </h3>
                            @can('juntas.crear')
                            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalCrearJunta">
                                <i class="ti ti-plus me-1"></i>
                                Nueva Junta
                            </button>
                            @endcan
                        </div>
                    </div>
                </div>
            </div>

            <!-- Indicadores -->
            <div class="row row-cards mb-3">
                <div class="col-sm-6 col-lg-3">
                    <div class="card card-sm">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-auto">
                                    <span class="bg-primary text-white avatar">
                                        <i class="ti ti-building-community"></i>
                                    </span>
                                </div>
                                <div class="col">
                                    <div class="font-weight-medium">
                                        Total Juntas
                                    </div>
                                    <div class="text-muted">
                                        {{ $stats['total'] ?? 0 }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="card card-sm">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-auto">
                                    <span class="bg-green text-white avatar">
                                        <i class="ti ti-check"></i>
                                    </span>
                                </div>
                                <div class="col">
                                    <div class="font-weight-medium">
                                        Activas
                                    </div>
                                    <div class="text-muted">
                                        {{ $stats['activas'] ?? 0 }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="card card-sm">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-auto">
                                    <span class="bg-red text-white avatar">
                                        <i class="ti ti-x"></i>
                                    </span>
                                </div>
                                <div class="col">
                                    <div class="font-weight-medium">
                                        Inactivas
                                    </div>
                                    <div class="text-muted">
                                        {{ $stats['inactivas'] ?? 0 }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="card card-sm">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-auto">
                                    <span class="bg-yellow text-white avatar">
                                        <i class="ti ti-plus"></i>
                                    </span>
                                </div>
                                <div class="col">
                                    <div class="font-weight-medium">
                                        Nuevas (Mes)
                                    </div>
                                    <div class="text-muted">
                                        {{ $stats['nuevas'] ?? 0 }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filtros -->
            <div class="row mb-3">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">
                                <i class="ti ti-filter me-2"></i>
                                Filtros de Búsqueda
                            </h4>
                        </div>
                        <div class="card-body">
                            <div class="row g-3" id="filtrosJuntas">
                                <div class="col-md-3">
                                    <label class="form-label">Búsqueda General</label>
                                    <div class="position-relative">
                                        <div class="input-icon">
                                            <span class="input-icon-addon">
                                                <i class="ti ti-search"></i>
                                            </span>
                                            <input type="text" class="form-control" id="filtroSearch" placeholder="Nombre, dirección..." style="border-color: #237eef; padding-right: 2.5rem;">
                                        </div>
                                        <span id="btnLimpiarBusqueda" style="display: none; position: absolute; top: 50%; right: 10px; transform: translateY(-50%); cursor: pointer; z-index: 10; color: #6c757d;">
                                            <i class="ti ti-x"></i>
                                        </span>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Tipo de Junta</label>
                                    <select class="form-select" id="filtroTipoJunta" style="border-color: #237eef">
                                        <option value="">Todos</option>
                                        @foreach($tiposJuntas as $tipo)
                                        <option value="{{ $tipo->id }}">{{ $tipo->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Estado</label>
                                    <select class="form-select" id="filtroEstado" style="border-color: #237eef">
                                        <option value="">Todos</option>
                                        @foreach($estadosJuntas as $estado)
                                        <option value="{{ $estado->id }}">{{ $estado->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Ciudad</label>
                                    <select class="form-select" id="filtroCiudad" style="border-color: #237eef">
                                        <option value="">Todas</option>
                                        @foreach($ciudades as $ciudad)
                                        <option value="{{ $ciudad->id_ciudad }}">{{ $ciudad->nombre_ciudad }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-12 d-flex justify-content-end gap-2">
                                    <button type="button" class="btn btn-secondary btn-sm" id="btnLimpiarFiltros">
                                        <i class="ti ti-x me-1"></i>
                                        Limpiar
                                    </button>
                                    <button type="button" class="btn btn-primary btn-sm" id="btnAplicarFiltros">
                                        <i class="ti ti-search me-1"></i>
                                        Buscar
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabla de Juntas -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h4 class="card-title mb-0">Listado de Juntas</h4>
                            <div class="btn-group" role="group">
                                <button type="button" class="btn btn-success btn-sm" id="btnExportarExcel" title="Exportar a Excel">
                                    <i class="ti ti-file-spreadsheet me-1"></i>
                                    Excel
                                </button>
                                <button type="button" class="btn btn-danger btn-sm" id="btnExportarPDF" title="Exportar a PDF">
                                    <i class="ti ti-file-type-pdf me-1"></i>
                                    PDF
                                </button>
                                <button type="button" class="btn btn-info btn-sm" id="btnExportarCSV" title="Exportar a CSV">
                                    <i class="ti ti-file-text me-1"></i>
                                    CSV
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-vcenter table-hover" id="tablaJuntas">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Nombre</th>
                                            <th>Tipo</th>
                                            <th>Dirección</th>
                                            <th>Ciudad</th>
                                            <th>Localidad</th>
                                            <th>Estado</th>
                                            <th class="text-center">Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody id="bodyJuntas">
                                        <tr>
                                            <td colspan="8" class="text-center">
                                                <div class="spinner-border text-primary" role="status">
                                                    <span class="visually-hidden">Cargando...</span>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            
                            <!-- Paginación -->
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <div id="infoPaginacion"></div>
                                <nav aria-label="Paginación">
                                    <ul class="pagination mb-0" id="paginacion"></ul>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Crear/Editar Junta -->
<div class="modal fade" id="modalCrearJunta" tabindex="-1" aria-labelledby="modalCrearJuntaLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalCrearJuntaLabel">
                    <i class="ti ti-users me-2"></i>
                    <span id="tituloModal">Nueva Junta</span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <form id="formJunta">
                    <input type="hidden" id="juntaId" name="id">
                    <div class="row">
                        <!-- Formulario a la izquierda -->
                        <div class="col-md-6 pe-md-4">
                            <!-- Información Básica -->
                            <div class="mb-4">
                                <h6 class="mb-3" style="font-size: 1rem; font-weight: 700; color: #2d3748; letter-spacing: -0.01em; padding-bottom: 0.5rem; border-bottom: 2px solid #e2e8f0;">
                                    Información Básica
                                </h6>
                            </div>
                            <div class="row g-3">
                                <div class="col-12">
                                    <label for="juntaNombre" class="form-label required">Nombre de la Junta</label>
                                    <input type="text" class="form-control" id="juntaNombre" name="name" required placeholder="Ej: JAC Barrio El Refugio" style="border-color: #237eef">
                                    <div class="invalid-feedback"></div>
                                </div>
                                <div class="col-6">
                                    <label for="juntaTipo" class="form-label required">Tipo de Junta</label>
                                    <select class="form-select" id="juntaTipo" name="id_tipo_junta" required style="border-color: #237eef">
                                        <option value="">Seleccione...</option>
                                        @foreach($tiposJuntas as $tipo)
                                        <option value="{{ $tipo->id }}">{{ $tipo->name }}</option>
                                        @endforeach
                                    </select>
                                    <div class="invalid-feedback"></div>
                                </div>
                                <div class="col-6">
                                    <label for="juntaDireccion" class="form-label required">Dirección</label>
                                    <input type="text" class="form-control" id="juntaDireccion" name="direccion" required placeholder="Ej: Calle 5 # 10-20" style="border-color: #237eef">
                                    <div class="invalid-feedback"></div>
                                </div>
                              
                            </div>
                            <!-- Ubicación Geográfica -->
                            <div class="mb-4 mt-4">
                                <h6 class="mb-3" style="font-size: 1rem; font-weight: 700; color: #2d3748; letter-spacing: -0.01em; padding-bottom: 0.5rem; border-bottom: 2px solid #e2e8f0;">
                                    Ubicación Geográfica
                                </h6>
                            </div>
                            <div class="row g-3">

                                  <div class="col-6">
                                    <label for="juntaCiudad" class="form-label required">Ciudad</label>
                                    <select class="form-select" id="juntaCiudad" name="id_ciudad" required style="border-color: #237eef">
                                        <option value="">Seleccione...</option>
                                        @foreach($ciudades as $ciudad)
                                        <option value="{{ $ciudad->id_ciudad }}">{{ $ciudad->nombre_ciudad }}</option>
                                        @endforeach
                                    </select>
                                    <div class="invalid-feedback"></div>
                                </div>
                                                             
                               
                                <div class="col-6">
                                    <label for="juntaComuna" class="form-label">Comuna</label>
                                    <select class="form-select" id="juntaComuna" name="id_comuna" style="border-color: #237eef">
                                        <option value="">Seleccione...</option>
                                    </select>
                                    <div class="invalid-feedback"></div>
                                </div>

                                 <div class="col-6">
                                    <label for="juntaLocalidad" class="form-label">Localidad</label>
                                    <select class="form-select" id="juntaLocalidad" name="id_localidad" style="border-color: #237eef">
                                        <option value="">Seleccione primero una ciudad...</option>
                                    </select>
                                    <div class="invalid-feedback"></div>
                                </div>
                                <div class="col-6">
                                    <label for="juntaBarrio" class="form-label">Barrio</label>
                                    <select class="form-select" id="juntaBarrio" name="id_barrio" style="border-color: #237eef">
                                        <option value="">Seleccione...</option>
                                    </select>
                                    <div class="invalid-feedback"></div>
                                </div>
                                <div class="col-6">
                                    <label for="juntaVereda" class="form-label">Vereda</label>
                                    <select class="form-select" id="juntaVereda" name="id_vereda" style="border-color: #237eef">
                                        <option value="">Seleccione...</option>
                                    </select>
                                    <div class="invalid-feedback"></div>
                                </div>
                                <div class="col-6">
                                    <label for="juntaCorregimiento" class="form-label">Corregimiento</label>
                                    <select class="form-select" id="juntaCorregimiento" name="id_corregimiento" style="border-color: #237eef">
                                        <option value="">Seleccione...</option>
                                    </select>
                                    <div class="invalid-feedback"></div>
                                </div>
                                <div class="col-6">
                                    <label for="juntaZona" class="form-label">Zona</label>
                                    <select class="form-select" id="juntaZona" name="id_zona" style="border-color: #237eef">
                                        <option value="">Seleccione...</option>
                                    </select>
                                    <div class="invalid-feedback"></div>
                                </div>

                                   <div class="col-6">
                                        <label for="juntaEstado" class="form-label required">Estado</label>
                                        <select class="form-select" id="juntaEstado" name="id_estado_junta" required style="border-color: #237eef">
                                            <option value="">Seleccione...</option>
                                            @foreach($estadosJuntas as $estado)
                                            <option value="{{ $estado->id }}">{{ $estado->name }}</option>
                                            @endforeach
                                        </select>
                                        <div class="invalid-feedback"></div>
                                    </div>
                            </div>
                        </div>
                        <!-- Mapa y coordenadas a la derecha -->
                        <div class="col-md-6 ps-md-4">
                            <div class="mb-4">
                                <h6 class="mb-3" style="font-size: 1rem; font-weight: 700; color: #2d3748; letter-spacing: -0.01em; padding-bottom: 0.5rem; border-bottom: 2px solid #e2e8f0;">
                                    Coordenadas GPS
                                </h6>
                            </div>
                            <div class="mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <label class="form-label mb-0">Ubicación en el Mapa</label>
                                    <button type="button" class="btn btn-sm btn-outline-primary" id="btnCentrarMapa">
                                        <i class="ti ti-current-location me-1"></i>
                                        Centrar en Cali
                                    </button>
                                </div>
                                <div id="mapa" style="height: 400px; border-radius: 8px; border: 1px solid #e0e0e0;"></div>
                                <small class="text-muted">Haga clic en el mapa para seleccionar la ubicación exacta de la junta</small>
                            </div>
                            <div class="row g-3">
                                <div class="col-6">
                                    <label for="juntaLatitud" class="form-label">Latitud</label>
                                    <input type="text" class="form-control" id="juntaLatitud" name="lat" readonly placeholder="Seleccione en el mapa" style="border-color: #237eef">
                                    <div class="invalid-feedback"></div>
                                </div>
                                <div class="col-6">
                                    <label for="juntaLongitud" class="form-label">Longitud</label>
                                    <input type="text" class="form-control" id="juntaLongitud" name="log" readonly placeholder="Seleccione en el mapa" style="border-color: #237eef">
                                    <div class="invalid-feedback"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="ti ti-x me-1"></i>
                    Cancelar
                </button>
                <button type="button" class="btn btn-primary" id="btnGuardarJunta">
                    <i class="ti ti-device-floppy me-1"></i>
                    Guardar
                </button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<!-- Leaflet JS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<!-- Tom Select JS -->
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
// Token CSRF para peticiones
const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

// Función para obtener el token de Sanctum
function getToken() {
    return localStorage.getItem('sanctum_token') || '';
}

// Estado de la aplicación
let paginaActual = 1;
let filtrosActivos = {};
let mapa = null;
let marcador = null;
let tomSelectInstances = [];

// Inicialización
document.addEventListener('DOMContentLoaded', function() {
    // Verificar token antes de cargar datos
    if (!getToken()) {
        console.warn('No se encontró token de autenticación');
        // Intentar obtener el token
        fetch('/api/auth/token', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success && data.token) {
                localStorage.setItem('sanctum_token', data.token);
                cargarJuntas(1);
            } else {
                console.error('No se pudo obtener el token');
            }
        })
        .catch(error => {
            console.error('Error al obtener token:', error);
        });
    } else {
        cargarJuntas(1);
    }
    
    inicializarEventos();
});

/**
 * Cargar juntas desde la API
 */
async function cargarJuntas(pagina = 1) {
    try {
        const params = new URLSearchParams({
            page: pagina,
            per_page: 15,
            ...filtrosActivos
        });

        const response = await fetch(`/api/v1/juntas?${params}`, {
            headers: {
                'Authorization': `Bearer ${getToken()}`,
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            }
        });

        if (!response.ok) throw new Error('Error al cargar juntas');

        const data = await response.json();
        
        if (data.success) {
            renderizarTabla(data.data.data);
            renderizarPaginacion(data.data);
            paginaActual = pagina;
        }
    } catch (error) {
        console.error('Error:', error);
        mostrarError('Error al cargar las juntas');
    }
}

/**
 * Utilidades de notificación con SweetAlert2
 */
function mostrarExito(mensaje) {
    Swal.fire({
        icon: 'success',
        title: '¡Éxito!',
        text: mensaje,
        timer: 3000,
        timerProgressBar: true,
        showConfirmButton: false,
        toast: true,
        position: 'top-end'
    });
}

function mostrarError(mensaje) {
    Swal.fire({
        icon: 'error',
        title: 'Error',
        text: mensaje,
        timer: 4000,
        timerProgressBar: true,
        showConfirmButton: false,
        toast: true,
        position: 'top-end'
    });
}

function mostrarAdvertencia(mensaje) {
    Swal.fire({
        icon: 'warning',
        title: 'Atención',
        text: mensaje,
        timer: 3500,
        timerProgressBar: true,
        showConfirmButton: false,
        toast: true,
        position: 'top-end'
    });
}

function mostrarInfo(mensaje) {
    Swal.fire({
        icon: 'info',
        title: 'Información',
        text: mensaje,
        timer: 3000,
        timerProgressBar: true,
        showConfirmButton: false,
        toast: true,
        position: 'top-end'
    });
}

/**
 * Renderizar tabla de juntas
 */
function renderizarTabla(juntas) {
    const tbody = document.getElementById('bodyJuntas');
    
    if (!juntas || juntas.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="8" class="text-center text-muted">
                    <i class="ti ti-inbox ti-2x mb-2"></i>
                    <p class="mb-0">No se encontraron juntas</p>
                </td>
            </tr>
        `;
        return;
    }

    const colors = ['#f59f00', '#d63939', '#206bc4', '#2fb344', '#6574cd', '#f66d9b'];
    
    tbody.innerHTML = juntas.map((junta, index) => {
        const color = colors[index % colors.length];
        return `
        <tr style="font-size: 0.85rem; font-weight: 300;">
            <td style="border-left: 5px solid ${color} !important;">${junta.id}</td>
            <td><strong style="font-weight: 500;">${junta.name}</strong></td>
            <td>
                <span class="badge badge-outline text-primary">
                    ${junta.tipo_junta?.name || 'N/A'}
                </span>
            </td>
            <td>${junta.direccion}</td>
            <td>${junta.ciudad?.name || 'N/A'}</td>
            <td>${junta.localidad?.name || 'N/A'}</td>
            <td>
                <span class="badge ${junta.estado?.name === 'Activa' ? 'bg-success' : 'bg-secondary'} text-white">
                    ${junta.estado?.name || 'N/A'}
                </span>
            </td>
            <td class="text-center">
                <div class="btn-group" role="group">
                    @can('juntas.ver')
                    <button type="button" class="btn btn-sm btn-outline-info" 
                            onclick="verJunta(${junta.id})" 
                            title="Ver detalles">
                        <i class="ti ti-eye"></i>
                    </button>
                    @endcan
                    
                    @can('juntas.editar')
                    <button type="button" class="btn btn-sm btn-outline-warning" 
                            onclick="editarJunta(${junta.id})" 
                            title="Editar">
                        <i class="ti ti-edit"></i>
                    </button>
                    @endcan
                    
                    @can('juntas.eliminar')
                    <button type="button" class="btn btn-sm btn-outline-danger" 
                            onclick="eliminarJunta(${junta.id}, '${junta.name}')" 
                            title="Eliminar">
                        <i class="ti ti-trash"></i>
                    </button>
                    @endcan
                </div>
            </td>
        </tr>
    `}).join('');
}

/**
 * Renderizar paginacion
 */
function renderizarPaginacion(paginacion) {
    const { current_page, last_page, from, to, total } = paginacion;
    
    // Información de paginación
    document.getElementById('infoPaginacion').innerHTML = `
        Mostrando ${from || 0} a ${to || 0} de ${total || 0} registros
    `;
    
    // Links de paginación
    const paginacionEl = document.getElementById('paginacion');
    let html = '';
    
    // Botón anterior
    html += `
        <li class="page-item ${current_page === 1 ? 'disabled' : ''}">
            <a class="page-link" href="#" onclick="cargarJuntas(${current_page - 1}); return false;">
                <i class="ti ti-chevron-left"></i>
            </a>
        </li>
    `;
    
    // Páginas
    for (let i = 1; i <= last_page; i++) {
        if (i === 1 || i === last_page || (i >= current_page - 2 && i <= current_page + 2)) {
            html += `
                <li class="page-item ${i === current_page ? 'active' : ''}">
                    <a class="page-link" href="#" onclick="cargarJuntas(${i}); return false;">${i}</a>
                </li>
            `;
        } else if (i === current_page - 3 || i === current_page + 3) {
            html += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
        }
    }
    
    // Botón siguiente
    html += `
        <li class="page-item ${current_page === last_page ? 'disabled' : ''}">
            <a class="page-link" href="#" onclick="cargarJuntas(${current_page + 1}); return false;">
                <i class="ti ti-chevron-right"></i>
            </a>
        </li>
    `;
    
    paginacionEl.innerHTML = html;
}

/**
 * Inicializar eventos
 */
function inicializarEventos() {
    // Filtros
    document.getElementById('btnAplicarFiltros').addEventListener('click', aplicarFiltros);
    document.getElementById('btnLimpiarFiltros').addEventListener('click', limpiarFiltros);
    
    // Búsqueda con debounce y manejo de icono X
    let timeoutBusqueda;
    const inputSearch = document.getElementById('filtroSearch');
    const btnLimpiarBusqueda = document.getElementById('btnLimpiarBusqueda');

    inputSearch.addEventListener('input', function() {
        // Mostrar/ocultar X
        btnLimpiarBusqueda.style.display = this.value ? 'block' : 'none';
        
        clearTimeout(timeoutBusqueda);
        timeoutBusqueda = setTimeout(() => aplicarFiltros(), 500);
    });

    btnLimpiarBusqueda.addEventListener('click', function() {
        inputSearch.value = '';
        this.style.display = 'none';
        aplicarFiltros();
    });
    
    // Guardar junta
    document.getElementById('btnGuardarJunta').addEventListener('click', guardarJunta);
    
    // Cargar localidades al cambiar ciudad
    document.getElementById('juntaCiudad').addEventListener('change', cargarLocalidades);
    
    // Exportaciones
    document.getElementById('btnExportarExcel').addEventListener('click', () => exportar('excel'));
    document.getElementById('btnExportarPDF').addEventListener('click', () => exportar('pdf'));
    document.getElementById('btnExportarCSV').addEventListener('click', () => exportar('csv'));
    
    // Limpiar formulario al cerrar modal
    document.getElementById('modalCrearJunta').addEventListener('hidden.bs.modal', limpiarFormulario);
    
    // Inicializar mapa al abrir modal
    document.getElementById('modalCrearJunta').addEventListener('shown.bs.modal', function() {
        inicializarMapa();
        inicializarTomSelect();
        
        // Predefinir ciudad de Cali (id 886) si es un nuevo registro
        const juntaId = document.getElementById('juntaId').value;
        if (!juntaId) {
            // Establecer Cali como ciudad predeterminada
            setTimeout(() => {
                const selectCiudad = document.getElementById('juntaCiudad');
                if (selectCiudad.tomselect) {
                    selectCiudad.tomselect.setValue('886');
                } else {
                    selectCiudad.value = '886';
                }
                // Cargar datos relacionados con la ciudad de Cali
                cargarLocalidades();
            }, 100);
        }
    });
    
    // Botón centrar mapa
    document.getElementById('btnCentrarMapa').addEventListener('click', centrarMapaEnCali);
}

/**
 * Inicializar Tom Select en todos los selects del formulario
 */
function inicializarTomSelect() {
    // Destruir instancias previas si existen
    tomSelectInstances.forEach(instance => {
        if (instance && instance.destroy) {
            instance.destroy();
        }
    });
    tomSelectInstances = [];
    
    // Inicializar Tom Select en todos los selects
    document.querySelectorAll('.form-select').forEach(function(select) {
        const tomSelect = new TomSelect(select, {
            create: false,
            sortField: {
                field: 'text',
                direction: 'asc'
            },
            placeholder: 'Seleccione una opción',
            allowEmptyOption: true,
            maxOptions: 500,
            render: {
                no_results: function(data, escape) {
                    return '<div class="no-results">No se encontraron resultados para "' + escape(data.input) + '"</div>';
                }
            },
            onInitialize: function() {
                this.wrapper.style.width = '100%';
            }
        });
        tomSelectInstances.push(tomSelect);
    });
}

/**
 * Centrar el mapa en Cali
 */
function centrarMapaEnCali() {
    if (mapa) {
        mapa.setView([3.4516, -76.5320], 12);
    }
}

/**
 * Inicializar mapa de Leaflet centrado en Cali
 */
function inicializarMapa() {
    if (mapa) {
        mapa.invalidateSize();
        return;
    }
    
    // Coordenadas de Cali, Colombia
    const caliLat = 3.4516;
    const caliLng = -76.5320;
    
    // Crear mapa
    mapa = L.map('mapa').setView([caliLat, caliLng], 12);
    
    // Agregar capa de OpenStreetMap
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors',
        maxZoom: 19
    }).addTo(mapa);
    
    // Evento de clic en el mapa
    mapa.on('click', function(e) {
        const lat = e.latlng.lat.toFixed(6);
        const lng = e.latlng.lng.toFixed(6);
        
        // Actualizar campos de coordenadas
        document.getElementById('juntaLatitud').value = lat;
        document.getElementById('juntaLongitud').value = lng;
        
        // Agregar o mover marcador
        if (marcador) {
            marcador.setLatLng(e.latlng);
        } else {
            marcador = L.marker(e.latlng).addTo(mapa);
        }
        
        marcador.bindPopup(`<b>Ubicación seleccionada</b><br>Lat: ${lat}<br>Lng: ${lng}`).openPopup();
    });
}

/**
 * Aplicar filtros
 */
function aplicarFiltros() {
    filtrosActivos = {
        search: document.getElementById('filtroSearch').value,
        id_tipo_junta: document.getElementById('filtroTipoJunta').value,
        id_estado_junta: document.getElementById('filtroEstado').value,
        id_ciudad: document.getElementById('filtroCiudad').value
    };
    
    // Eliminar filtros vacíos
    Object.keys(filtrosActivos).forEach(key => {
        if (!filtrosActivos[key]) delete filtrosActivos[key];
    });
    
    cargarJuntas(1);
}

/**
 * Limpiar filtros
 */
function limpiarFiltros() {
    document.getElementById('filtroSearch').value = '';
    document.getElementById('btnLimpiarBusqueda').style.display = 'none';
    document.getElementById('filtroTipoJunta').value = '';
    document.getElementById('filtroEstado').value = '';
    document.getElementById('filtroCiudad').value = '';
    filtrosActivos = {};
    cargarJuntas(1);
}

/**
 * Cargar localidades según ciudad
 */
async function cargarLocalidades() {
    const idCiudad = document.getElementById('juntaCiudad').value;
    const selectLocalidad = document.getElementById('juntaLocalidad');

    if (!idCiudad) {
        // Limpiar localidad
        const tsLocalidad = selectLocalidad.tomselect;
        if (tsLocalidad) {
            tsLocalidad.clearOptions();
            tsLocalidad.addOption({value: '', text: 'Seleccione primero una ciudad...'});
            tsLocalidad.setValue('');
        }
        // Comuna se carga independiente de la ciudad
        await cargarComunas();
        // Limpiar barrio, vereda, corregimiento
        limpiarSelect('juntaBarrio');
        limpiarSelect('juntaVereda');
        limpiarSelect('juntaCorregimiento');
        limpiarSelect('juntaZona');
        return;
    }

    try {
        const response = await fetch(`/api/v1/localidades?id_ciudad=${idCiudad}`, {
            headers: {
                'Authorization': `Bearer ${getToken()}`,
                'Accept': 'application/json'
            }
        });

        const data = await response.json();

        if (data.success) {
            // Refrescar Tom Select de Localidad
            const ts = selectLocalidad.tomselect;
            if (ts) {
                ts.clearOptions();
                ts.addOption({value: '', text: 'Seleccione...'});
                data.data.data.forEach(loc => {
                    ts.addOption({value: loc.id.toString(), text: loc.name});
                });
                ts.refreshOptions(false);
            }
        }
    } catch (error) {
        console.error('Error al cargar localidades:', error);
    }

    // Comuna se carga independiente de la ciudad
    await cargarComunas();
    // Barrio, vereda, corregimiento dependen de la ciudad
    await Promise.all([
        cargarBarrios(idCiudad),
        cargarVeredas(idCiudad),
        cargarCorregimientos(idCiudad),
        cargarZonas(idCiudad)
    ]);
}

/**
 * Limpiar un select (Tom Select)
 */
function limpiarSelect(selectId) {
    const select = document.getElementById(selectId);
    if (select && select.tomselect) {
        select.tomselect.clearOptions();
        select.tomselect.addOption({value: '', text: 'Seleccione...'});
        select.tomselect.setValue('');
    }
}

/**
 * Cargar comunas desde catálogo general (independiente de ciudad)
 */
async function cargarComunas() {
    const selectComuna = document.getElementById('juntaComuna');
    try {
        const response = await fetch(`/api/v1/catalogos/comunas`, {
            headers: {
                'Authorization': `Bearer ${getToken()}`,
                'Accept': 'application/json'
            }
        });
        const data = await response.json();
        if (data.success && data.data) {
            const ts = selectComuna.tomselect;
            if (ts) {
                ts.clearOptions();
                ts.addOption({value: '', text: 'Seleccione...'});
                data.data.forEach(item => ts.addOption({value: item.id_comuna.toString(), text: item.nombre_comuna}));
                ts.refreshOptions(false);
            }
        }
    } catch (error) {
        console.error('Error al cargar comunas:', error);
    }
}

/**
 * Cargar barrios según ciudad
 */
async function cargarBarrios(idCiudad) {
    const selectBarrio = document.getElementById('juntaBarrio');
    try {
        const response = await fetch(`/api/v1/catalogos/barrios?ciudad_id=${idCiudad}`, {
            headers: {
                'Authorization': `Bearer ${getToken()}`,
                'Accept': 'application/json'
            }
        });
        const data = await response.json();
        if (data.success && data.data) {
            const ts = selectBarrio.tomselect;
            if (ts) {
                ts.clearOptions();
                ts.addOption({value: '', text: 'Seleccione...'});
                data.data.forEach(item => ts.addOption({value: item.id_barrio.toString(), text: item.nombre_barrio}));
                ts.refreshOptions(false);
            }
        }
    } catch (error) {
        console.error('Error al cargar barrios:', error);
    }
}

/**
 * Cargar veredas según ciudad
 */
async function cargarVeredas(idCiudad) {
    const selectVereda = document.getElementById('juntaVereda');
    try {
        const response = await fetch(`/api/v1/catalogos/veredas?corregimiento_id=${idCiudad}`, {
            headers: {
                'Authorization': `Bearer ${getToken()}`,
                'Accept': 'application/json'
            }
        });
        const data = await response.json();
        if (data.success && data.data) {
            const ts = selectVereda.tomselect;
            if (ts) {
                ts.clearOptions();
                ts.addOption({value: '', text: 'Seleccione...'});
                data.data.forEach(item => ts.addOption({value: item.id_vereda.toString(), text: item.nombre_vereda}));
                ts.refreshOptions(false);
            }
        }
    } catch (error) {
        console.error('Error al cargar veredas:', error);
    }
}

/**
 * Cargar corregimientos según ciudad
 */
async function cargarCorregimientos(idCiudad) {
    const selectCorregimiento = document.getElementById('juntaCorregimiento');
    try {
        const response = await fetch(`/api/v1/catalogos/corregimientos?ciudad_id=${idCiudad}`, {
            headers: {
                'Authorization': `Bearer ${getToken()}`,
                'Accept': 'application/json'
            }
        });
        const data = await response.json();
        if (data.success && data.data) {
            const ts = selectCorregimiento.tomselect;
            if (ts) {
                ts.clearOptions();
                ts.addOption({value: '', text: 'Seleccione...'});
                data.data.forEach(item => ts.addOption({value: item.id_corregimiento.toString(), text: item.nombre_corregimiento}));
                ts.refreshOptions(false);
            }
        }
    } catch (error) {
        console.error('Error al cargar corregimientos:', error);
    }
}

/**
 * Cargar zonas según ciudad
 */
async function cargarZonas(idCiudad) {
    const selectZona = document.getElementById('juntaZona');
    try {
        const response = await fetch(`/api/v1/catalogos/zonas/${idCiudad}`, {
            headers: {
                'Authorization': `Bearer ${getToken()}`,
                'Accept': 'application/json'
            }
        });
        const data = await response.json();
        if (data.success && data.data) {
            const ts = selectZona.tomselect;
            if (ts) {
                ts.clearOptions();
                ts.addOption({value: '', text: 'Seleccione...'});
                data.data.forEach(item => ts.addOption({value: item.id_zona.toString(), text: item.nombre_zona}));
                ts.refreshOptions(false);
            }
        }
    } catch (error) {
        console.error('Error al cargar zonas:', error);
    }
}

/**
 * Guardar junta (crear o actualizar)
 */
async function guardarJunta() {
    const form = document.getElementById('formJunta');
    const juntaId = document.getElementById('juntaId').value;
    
    // Validar formulario
    if (!form.checkValidity()) {
        form.classList.add('was-validated');
        return;
    }
    
    const formData = {
        name: document.getElementById('juntaNombre').value,
        id_tipo_junta: document.getElementById('juntaTipo').value,
        direccion: document.getElementById('juntaDireccion').value,
        id_ciudad: document.getElementById('juntaCiudad').value,
        id_localidad: document.getElementById('juntaLocalidad').value || null,
        id_comuna: document.getElementById('juntaComuna').value || null,
        id_barrio: document.getElementById('juntaBarrio').value || null,
        id_vereda: document.getElementById('juntaVereda').value || null,
        id_corregimiento: document.getElementById('juntaCorregimiento').value || null,
        id_zona: document.getElementById('juntaZona').value || null,
        id_estado_junta: document.getElementById('juntaEstado').value,
        lat: document.getElementById('juntaLatitud').value || null,
        log: document.getElementById('juntaLongitud').value || null
    };
    
    try {
        const url = juntaId ? `/api/v1/juntas/${juntaId}` : '/api/v1/juntas';
        const method = juntaId ? 'PUT' : 'POST';
        
        const response = await fetch(url, {
            method: method,
            headers: {
                'Authorization': `Bearer ${getToken()}`,
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify(formData)
        });
        
        const data = await response.json();
        
        if (data.success) {
            mostrarExito(data.message);
            const modalInstance = bootstrap.Modal.getInstance(document.getElementById('modalCrearJunta'));
            if (modalInstance) {
                modalInstance.hide();
            }
            // Asegurar limpieza del backdrop
            setTimeout(() => {
                const backdrops = document.querySelectorAll('.modal-backdrop');
                backdrops.forEach(backdrop => backdrop.remove());
                document.body.classList.remove('modal-open');
                document.body.style.overflow = '';
                document.body.style.paddingRight = '';
            }, 300);
            cargarJuntas(paginaActual);
        } else {
            mostrarError(data.message || 'Error al guardar la junta');
        }
    } catch (error) {
        console.error('Error:', error);
        mostrarError('Error al guardar la junta');
    }
}

/**
 * Ver detalles de una junta
 */
function verJunta(id) {
    window.location.href = `/juntas/${id}`;
}

/**
 * Editar junta
 */
async function editarJunta(id) {
    try {
        // 1. Obtener datos del servidor
        const response = await fetch(`/api/v1/juntas/${id}`, {
            headers: {
                'Authorization': `Bearer ${getToken()}`,
                'Accept': 'application/json'
            }
        });
        
        const data = await response.json();
        
        if (!data.success) {
            mostrarError(data.message || 'Error al cargar la junta');
            return;
        }

        const junta = data.data;
        
        // 2. Preparar UI antes de mostrar modal
        document.getElementById('tituloModal').textContent = 'Editar Junta';
        document.getElementById('juntaId').value = junta.id;
        
        // 3. Definir función de población de datos
        const populateData = async () => {
            // Campos de texto simples
            document.getElementById('juntaNombre').value = junta.name;
            document.getElementById('juntaDireccion').value = junta.direccion;
            document.getElementById('juntaLatitud').value = junta.lat || '';
            document.getElementById('juntaLongitud').value = junta.log || '';
            
            // Helper para establecer valor en Tom Select de forma segura
            const setTomSelect = (elementId, value) => {
                const el = document.getElementById(elementId);
                if (el && el.tomselect && value) {
                    el.tomselect.setValue(value.toString(), true); // true = silent mode (sin disparar eventos)
                }
            };
            
            // Establecer valores independientes
            setTomSelect('juntaTipo', junta.id_tipo_junta);
            setTomSelect('juntaEstado', junta.id_estado_junta);
            
            // Manejo de Ciudad y sus dependencias
            const elCiudad = document.getElementById('juntaCiudad');
            if (elCiudad && elCiudad.tomselect && junta.id_ciudad) {
                // Establecer ciudad sin disparar el evento change automático
                elCiudad.tomselect.setValue(junta.id_ciudad.toString(), true);
                
                // Cargar manualmente las dependencias y esperar a que terminen
                await cargarLocalidades();
                
                // Una vez cargadas las opciones, establecer los valores seleccionados
                setTomSelect('juntaLocalidad', junta.id_localidad);
                setTomSelect('juntaComuna', junta.id_comuna);
                setTomSelect('juntaBarrio', junta.id_barrio);
                setTomSelect('juntaVereda', junta.id_vereda);
                setTomSelect('juntaCorregimiento', junta.id_corregimiento);
                setTomSelect('juntaZona', junta.id_zona);
            }
            
            // Actualizar mapa si hay coordenadas
            if (junta.lat && junta.log && mapa) {
                const lat = parseFloat(junta.lat);
                const lng = parseFloat(junta.log);
                
                // Obtener nombre del tipo para el popup
                const tipoNombre = junta.tipo_junta ? junta.tipo_junta.name : 'Junta';
                
                // Configurar icono con color según el tipo
                const colors = ['blue', 'red', 'green', 'orange', 'violet', 'gold', 'grey', 'black'];
                const colorIndex = (junta.id_tipo_junta || 0) % colors.length;
                const colorName = colors[colorIndex];
                
                const customIcon = new L.Icon({
                    iconUrl: `https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-${colorName}.png`,
                    shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
                    iconSize: [25, 41],
                    iconAnchor: [12, 41],
                    popupAnchor: [1, -34],
                    shadowSize: [41, 41]
                });

                mapa.setView([lat, lng], 15);
                
                if (marcador) {
                    marcador.setLatLng([lat, lng]);
                    marcador.setIcon(customIcon);
                } else {
                    marcador = L.marker([lat, lng], {icon: customIcon}).addTo(mapa);
                }
                
                const popupContent = `
                    <div class="text-center">
                        <strong style="font-size:1.1em; color: #0b3a75;">${junta.name}</strong><br>
                        <span class="badge bg-secondary mt-1 mb-1">${tipoNombre}</span><br>
                        <small>Lat: ${lat}<br>Lng: ${lng}</small>
                    </div>
                `;
                
                marcador.bindPopup(popupContent).openPopup();
            }
        };

        // 4. Configurar listener para cuando el modal esté visible
        const modalElement = document.getElementById('modalCrearJunta');
        
        // Usar { once: true } para que se ejecute solo una vez al abrirse
        modalElement.addEventListener('shown.bs.modal', populateData, { once: true });
        
        // 5. Mostrar el modal
        const modal = new bootstrap.Modal(modalElement);
        modal.show();

    } catch (error) {
        console.error('Error:', error);
        mostrarError('Error al cargar la junta');
    }
}

/**
 * Eliminar junta
 */
async function eliminarJunta(id, nombre) {
    const result = await Swal.fire({
        title: '¿Está seguro?',
        html: `Se eliminará la junta <strong>"${nombre}"</strong>.<br>Esta acción no se puede deshacer.`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar',
        reverseButtons: true
    });
    
    if (!result.isConfirmed) {
        return;
    }
    
    try {
        const response = await fetch(`/api/v1/juntas/${id}`, {
            method: 'DELETE',
            headers: {
                'Authorization': `Bearer ${getToken()}`,
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            }
        });
        
        const data = await response.json();
        
        if (data.success) {
            mostrarExito(data.message || 'Junta eliminada exitosamente');
            cargarJuntas(paginaActual);
        } else {
            mostrarError(data.message || 'Error al eliminar la junta');
        }
    } catch (error) {
        console.error('Error:', error);
        mostrarError('Error al eliminar la junta');
    }
}

/**
 * Limpiar formulario
 */
function limpiarFormulario() {
    document.getElementById('formJunta').reset();
    document.getElementById('formJunta').classList.remove('was-validated');
    document.getElementById('juntaId').value = '';
    document.getElementById('tituloModal').textContent = 'Nueva Junta';
    document.getElementById('juntaLocalidad').innerHTML = '<option value="">Seleccione primero una ciudad...</option>';
    
    // Limpiar marcador del mapa
    if (marcador && mapa) {
        mapa.removeLayer(marcador);
        marcador = null;
        mapa.setView([3.4516, -76.5320], 12); // Volver a centrar en Cali
    }
    
    // Eliminar backdrop y restaurar scroll del body
    const backdrops = document.querySelectorAll('.modal-backdrop');
    backdrops.forEach(backdrop => backdrop.remove());
    document.body.classList.remove('modal-open');
    document.body.style.overflow = '';
    document.body.style.paddingRight = '';
}

/**
 * Exportar datos
 */
async function exportar(formato) {
    const params = new URLSearchParams(filtrosActivos);
    params.append('formato', formato);
    
    try {
        const response = await fetch(`/api/v1/juntas/exportar?${params}`, {
            headers: {
                'Authorization': `Bearer ${getToken()}`,
                'Accept': 'application/json'
            }
        });
        
        if (formato === 'json') {
            const data = await response.json();
            descargarJSON(data, 'juntas.json');
        } else {
            const blob = await response.blob();
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            
            // Determinar extensión correcta
            let extension = formato;
            if (formato === 'excel') {
                extension = 'xlsx';
            }
            
            a.download = `juntas.${extension}`;
            document.body.appendChild(a);
            a.click();
            window.URL.revokeObjectURL(url);
            a.remove();
        }
        
        mostrarExito('Exportación realizada exitosamente');
    } catch (error) {
        console.error('Error:', error);
        mostrarError('Error al exportar los datos');
    }
}
</script>
@endpush

@push('styles')
<!-- Tom Select CSS -->
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet" />

<style>
/* Tipografía global inspirada en ADPList */
body {
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, 'Helvetica Neue', Arial, sans-serif;
    color: #1f2d3d;
}

.required::after {
    content: " *";
    color: #e53e3e;
    margin-left: 2px;
}

.form-label {
    font-size: 0.875rem;
    color: #4a5568;
    font-weight: 600;
    margin-bottom: 0.5rem;
    letter-spacing: -0.01em;
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, 'Helvetica Neue', Arial, sans-serif;
}

.form-control, .form-select {
    font-size: 1rem;
    color: #1a202c;
    border: 2px solid #0b3a75;
    border-radius: 12px;
    padding: 0.75rem 1rem;
    transition: all 0.2s ease;
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, 'Helvetica Neue', Arial, sans-serif;
    background-color: #ffffff;
}

.form-control:focus, .form-select:focus {
    border-color: #0b3a75;
    box-shadow: 0 0 0 3px rgba(11, 122, 117, 0.25);
    outline: none;
}

.form-control:hover, .form-select:hover {
    border-color: #0b3a75;
}

.modal-body {
    font-size: 1rem;
    background-color: #f7fafc;
    padding: 2rem 2.5rem;
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, 'Helvetica Neue', Arial, sans-serif;
}

.modal-header {
    background-color: #ffffff;
    border-bottom: 1px solid #e2e8f0;
    padding: 1.5rem 2.5rem;
}

.modal-title {
    font-size: 1.5rem;
    font-weight: 700;
    color: #1a202c;
    letter-spacing: -0.02em;
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, 'Helvetica Neue', Arial, sans-serif;
}

.modal-title i {
    color: #0b7a75;
}

.card {
    border: 1px solid #e5edf2;
    border-radius: 18px;
    background: #ffffff;
    box-shadow: 0 2px 4px rgba(31,45,61,0.04), 0 4px 12px rgba(31,45,61,0.06);
    transition: box-shadow .3s ease, transform .3s ease;
}

.card:hover {
    box-shadow: 0 6px 18px rgba(31,45,61,0.12);
    transform: translateY(-2px);
}

.card-header {
    background-color: #ffffff;
    border-bottom: 1px solid #d9e4ec;
    padding: 1.25rem 1.5rem;
}

h3.card-title {
    font-size: 1.22rem;
    font-weight: 600;
    color: #102a43;
    letter-spacing: -0.01em;
    display: flex;
    align-items: center;
    gap: .5rem;
}

h4.card-title {
    font-size: 1.05rem;
    color: #334e68;
    font-weight: 600;
    letter-spacing: -0.01em;
    display: flex;
    align-items: center;
    gap: .5rem;
}

/* Estilos para Tom Select con diseño moderno */
.ts-wrapper.form-select {
    padding: 0;
}


.ts-control {
    border: 2px solid #e2e8f0;
    border-radius: 14px;
    padding: 0.625rem 0.9rem;
    font-size: 0.95rem;
    min-height: 46px;
    background-color: #ffffff;
    transition: all 0.2s ease;
}

.ts-control:hover {
    border-color: #b7c7d4;
}

.ts-control.focus {
    border-color: #0b7a75;
    box-shadow: 0 0 0 3px rgba(11, 122, 117, 0.25);
    outline: none;
}

.ts-dropdown {
    border: 2px solid #e2e8f0;
    border-radius: 14px;
    box-shadow: 0 8px 24px rgba(31,45,61,0.15);
    font-size: 0.95rem;
    margin-top: 6px;
    overflow: hidden;
}

.ts-dropdown .option {
    padding: 0.75rem 1rem;
    transition: background-color 0.15s ease;
}

.ts-dropdown .option:hover {
    background-color: #f7fafc;
}

.ts-dropdown .active {
    background-color: #0b7a75;
    color: #ffffff;
}

.ts-wrapper.single .ts-control::after {
    border-color: #4a5568 transparent transparent transparent;
    border-width: 6px 6px 0;
    margin-top: -3px;
    opacity: .7;
}

.ts-input {
    font-size: 1rem;
}

/* Form Group con mejor espaciado */
.row.g-3 > [class*='col-'] {
    margin-bottom: 0.5rem;
}

.modal-footer {
    background-color: #fff;
    border-top: 1px solid #e9ecef;
    padding: 1.25rem 2rem;
}

/* Botones con diseño moderno */
.btn {
    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, 'Helvetica Neue', Arial, sans-serif;
    font-weight: 600;
    letter-spacing: -0.01em;
    transition: all 0.2s ease;
}

.btn-primary {
    font-size: 0.95rem;
    padding: 0.7rem 1.6rem;
    border-radius: 14px;
    background: linear-gradient(135deg,#0b7a75 0%, #0e8c86 100%);
    border: none;
    box-shadow: 0 2px 4px rgba(11,122,117,0.3);
}

.btn-primary:hover {
    background: linear-gradient(135deg,#09594f 0%, #0b7a75 100%);
    box-shadow: 0 4px 10px rgba(11,122,117,0.35);
    transform: translateY(-2px);
}

.btn-secondary {
    font-size: 1rem;
    padding: 0.75rem 1.75rem;
    border-radius: 12px;
    background-color: #e2e8f0;
    color: #4a5568;
    border: none;
}

.btn-secondary:hover {
    background-color: #cbd5e0;
    color: #2d3748;
}

.btn-sm {
    font-size: 0.875rem;
    padding: 0.5rem 1.25rem;
    border-radius: 10px;
}

.btn-outline-primary {
    border: 2px solid #0b7a75;
    color: #0b7a75;
    background-color: #ffffff;
}

.btn-outline-primary:hover {
    background-color: #0b7a75;
    color: #ffffff;
    box-shadow: 0 2px 8px rgba(11,122,117,0.25);
}

/* Mapa con estilo moderno */
#mapa {
    border: 2px solid #d9e4ec;
    box-shadow: 0 3px 10px rgba(31,45,61,0.08);
    border-radius: 16px;
    overflow: hidden;
}

.text-muted {
    font-size: 0.875rem;
    color: #718096;
}

/* Grupos de campos con separación visual */
.row.g-3 > [class*='col-'] {
    margin-bottom: 0.75rem;
}

/* Mejorar placeholder */
::placeholder {
    color: #a0aec0;
    opacity: 1;
}

/* Footer del modal */
.modal-footer {
    background-color: #ffffff;
    border-top: 2px solid #e2e8f0;
    padding: 1.5rem 2.5rem;
}

/* Icono de campos requeridos */
.required {
    position: relative;
}

.table {
    font-size: 0.9375rem;
}

.table thead th {
    font-weight: 600;
    color: #334e68;
    font-size: 0.72rem;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    border-bottom: 1px solid #d9e4ec;
    background: #f1f6f9;
    padding: .75rem .9rem;
}

.table tbody td {
    padding: .85rem .9rem;
    border-bottom: 1px solid #e5edf2;
    color: #1f2d3d;
    font-size: .82rem;
}

.table tbody tr:hover {
    background-color: #f5fbfa;
}

.table-vcenter td {
    vertical-align: middle;
}

.badge {
    font-weight: 600;
    padding: 0.375rem 0.75rem;
    border-radius: 8px;
    font-size: 0.8125rem;
    letter-spacing: 0.01em;
}

.badge-outline {
    border: 1px solid currentColor;
    background: rgba(11,122,117,0.08);
}

.bg-success {
    background-color: #0e9f6e !important;
}

.bg-secondary {
    background-color: #dae2e8 !important;
    color: #334e68 !important;
}

.btn-group .btn {
    padding: 0.25rem 0.5rem;
}
</style>
@endpush
