@extends('layouts.tabler')

@section('title', 'Gestión de Solicitudes Comunitarias')

@section('content')
<style>
    /* Estilos personalizados para la tabla tipo tarjeta - fila completa sin separación */
    #tablaSolicitudes {
        border-collapse: separate;
        border-spacing: 0 10px; /* Espacio entre filas */
    }
    
    #tablaSolicitudes thead th {
        border-bottom: none;
        text-transform: uppercase;
        font-size: 0.75rem;
        font-weight: 600;
        color: #6c757d;
        background: transparent;
        padding-bottom: 0.5rem;
    }
    
    #tablaSolicitudes tbody tr {
        background-color: #fff;
        box-shadow: 0 2px 8px rgba(0,0,0,0.07);
        transition: box-shadow 0.2s;
    }
    
    #tablaSolicitudes tbody tr:hover {
        box-shadow: 0 5px 16px rgba(0,0,0,0.13);
    }
    
    #tablaSolicitudes tbody td {
        background-color: transparent;
        border: none;
        padding-top: 0.85rem;
        padding-bottom: 0.85rem;
        vertical-align: middle;
        font-size: 0.85rem;
    }
    
    #tablaSolicitudes tbody td:first-child {
        border-left: 5px solid transparent;
        border-top-left-radius: 6px;
        border-bottom-left-radius: 6px;
        padding-left: 1rem;
    }
    
    #tablaSolicitudes tbody td:last-child {
        border-top-right-radius: 6px;
        border-bottom-right-radius: 6px;
        padding-right: 1rem;
    }

    /* Estilos para la sección de filtros */
    #filtrosSolicitudes .form-label,
    #filtrosSolicitudes .form-control,
    #filtrosSolicitudes .form-select {
        font-size: 0.82rem !important;
    }
    #filtrosSolicitudes .btn {
        font-size: 0.78rem !important;
        padding: 0.25rem 0.5rem !important;
        border-radius: 8px !important;
    }

    /* Panel lateral deslizante */
    .side-panel {
        position: fixed;
        top: 0;
        right: -700px;
        width: 700px;
        height: 100vh;
        background: #fff;
        box-shadow: -4px 0 20px rgba(0,0,0,0.15);
        transition: right 0.3s ease;
        z-index: 1050;
        overflow-y: auto;
    }
    
    .side-panel.active {
        right: 0;
    }
    
    .side-panel-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.5);
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
        z-index: 1049;
    }
    
    .side-panel-overlay.active {
        opacity: 1;
        visibility: visible;
    }
    
    .side-panel-header {
        padding: 1.5rem;
        border-bottom: 1px solid #e9ecef;
        background: #f8f9fa;
        position: sticky;
        top: 0;
        z-index: 10;
    }
    
    .side-panel-body {
        padding: 1.5rem;
    }
    
    .side-panel-footer {
        padding: 1rem 1.5rem;
        border-top: 1px solid #e9ecef;
        background: #f8f9fa;
        position: sticky;
        bottom: 0;
        z-index: 10;
    }

    .dropzone-area {
        border: 2px dashed #dee2e6;
        border-radius: 8px;
        padding: 2rem;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s ease;
        background: #f8f9fa;
    }
    
    .dropzone-area:hover {
        border-color: #0d6efd;
        background: #e7f1ff;
    }
    
    .dropzone-area.dragover {
        border-color: #0d6efd;
        background: #e7f1ff;
    }

    .file-preview {
        display: flex;
        align-items: center;
        padding: 0.5rem;
        margin-bottom: 0.5rem;
        background: #f8f9fa;
        border-radius: 6px;
        border: 1px solid #dee2e6;
    }
    
    .file-preview-icon {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #fff;
        border-radius: 6px;
        margin-right: 0.75rem;
    }
    
    .file-preview-info {
        flex: 1;
    }
    
    .file-preview-name {
        font-weight: 500;
        margin-bottom: 0.25rem;
    }
    
    .file-preview-size {
        font-size: 0.85rem;
        color: #6c757d;
    }

    #map {
        height: 300px;
        width: 100%;
        border-radius: 8px;
        border: 1px solid #dee2e6;
        position: relative;
        z-index: 1;
    }
    
    /* Estilos para tooltips de comunas - igual que /mapa */
    .comuna-label {
        background: transparent;
        border: none;
        box-shadow: none;
        font-weight: bold;
        color: #ff7f00;
        font-size: 14px;
        text-shadow: 1px 1px 0 #fff, -1px -1px 0 #fff, 1px -1px 0 #fff, -1px 1px 0 #fff;
    }
    
    /* Mejorar el control de capas */
    .leaflet-control-layers {
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.15);
    }
    
    .leaflet-control-layers-toggle {
        width: 36px;
        height: 36px;
        background-size: 20px 20px;
    }

    /* ========== RESPONSIVE DESIGN ========== */
    
    /* Tablets (768px - 991px) */
    @media (max-width: 991px) {
        .side-panel {
            width: 90vw;
            right: -90vw;
        }
        
        .side-panel-body {
            padding: 1rem;
        }
        
        .side-panel-header h3 {
            font-size: 1.25rem;
        }
    }
    
    /* Mobile (hasta 767px) */
    @media (max-width: 767px) {
        .side-panel {
            width: 100vw;
            right: -100vw;
        }
        
        .side-panel-header {
            padding: 1rem;
        }
        
        .side-panel-body {
            padding: 0.75rem;
        }
        
        .side-panel-footer {
            padding: 0.75rem;
        }
        
        /* Ocultar columnas en mobile */
        #tablaSolicitudes thead th:nth-child(3),
        #tablaSolicitudes tbody td:nth-child(3),
        #tablaSolicitudes thead th:nth-child(6),
        #tablaSolicitudes tbody td:nth-child(6),
        #tablaSolicitudes thead th:nth-child(7),
        #tablaSolicitudes tbody td:nth-child(7) {
            display: none;
        }
        
        /* Ajustar tamaño de badges */
        .badge {
            font-size: 0.7rem;
            padding: 0.25rem 0.5rem;
        }
        
        /* Botones más pequeños en mobile */
        .btn-sm {
            padding: 0.25rem 0.5rem;
            font-size: 0.75rem;
        }
        
        /* Cards de estadísticas más compactos */
        .card-sm .card-body {
            padding: 0.75rem;
        }
        
        .card-sm .avatar {
            width: 2rem;
            height: 2rem;
        }
        
        /* Dropzone más compacto */
        .dropzone-area {
            padding: 1rem;
        }
        
        /* Mapa más pequeño en mobile */
        #map {
            height: 200px;
        }
        
        /* Filtros en columna */
        .row.g-2 > .col-md-3,
        .row.g-2 > .col-md-2 {
            width: 100%;
            margin-bottom: 0.5rem;
        }
    }
    
    /* Mobile pequeño (hasta 576px) */
    @media (max-width: 576px) {
        /* Header de página */
        .page-body .card-header h3 {
            font-size: 1rem;
        }
        
        /* Ocultar más columnas */
        #tablaSolicitudes thead th:nth-child(2),
        #tablaSolicitudes tbody td:nth-child(2) {
            display: none;
        }
        
        /* Texto más pequeño */
        #tablaSolicitudes {
            font-size: 0.85rem;
        }
        
        /* Estadísticas en layout vertical */
        .card-sm .row {
            flex-direction: column;
            text-align: center;
        }
        
        .card-sm .col-auto {
            margin: 0 auto 0.5rem;
        }
        
        /* Paginación más compacta */
        .btn-group .btn {
            padding: 0.25rem 0.5rem;
            font-size: 0.75rem;
        }
        
        /* Footer de panel en columna */
        .side-panel-footer .d-flex {
            flex-direction: column;
            gap: 0.5rem;
        }
        
        .side-panel-footer .btn {
            width: 100%;
        }
    }
    
    /* Mejoras de UX para touch devices */
    @media (hover: none) and (pointer: coarse) {
        .btn {
            min-height: 44px;
            min-width: 44px;
        }
        
        .btn-icon {
            padding: 0.5rem;
        }
        
        .form-control, .form-select {
            font-size: 16px; /* Previene zoom en iOS */
        }
    }
    
    /* Landscape mobile */
    @media (max-width: 767px) and (orientation: landscape) {
        .side-panel-header,
        .side-panel-footer {
            position: relative; /* Permite scroll completo */
        }
        
        #map {
            height: 150px;
        }
    }
    
    /* Impresión */
    @media print {
        .side-panel,
        .side-panel-overlay,
        .btn,
        .card-actions {
            display: none !important;
        }
        
        #tablaSolicitudes tbody tr {
            box-shadow: none;
            border: 1px solid #dee2e6;
        }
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
                                    <i class="ti ti-file-text me-2"></i>
                                    Solicitudes Comunitarias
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
                            @can('solicitudes.crear')
                            <button class="btn btn-primary" onclick="abrirPanelCrear()">
                                <i class="ti ti-plus"></i>
                                Nueva Solicitud
                            </button>
                            @endcan
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tarjetas de estadísticas -->
            <div class="row mb-3" id="estadisticas">
                <div class="col-md-3">
                    <div class="card card-sm">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-auto">
                                    <span class="bg-primary text-white avatar">
                                        <i class="ti ti-file-text"></i>
                                    </span>
                                </div>
                                <div class="col">
                                    <div class="font-weight-medium">Total</div>
                                    <div class="text-muted" id="stat-total">0</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card card-sm">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-auto">
                                    <span class="bg-warning text-white avatar">
                                        <i class="ti ti-clock"></i>
                                    </span>
                                </div>
                                <div class="col">
                                    <div class="font-weight-medium">Activas</div>
                                    <div class="text-muted" id="stat-activas">0</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card card-sm">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-auto">
                                    <span class="bg-success text-white avatar">
                                        <i class="ti ti-check"></i>
                                    </span>
                                </div>
                                <div class="col">
                                    <div class="font-weight-medium">Resueltas</div>
                                    <div class="text-muted" id="stat-resueltas">0</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card card-sm">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-auto">
                                    <span class="bg-danger text-white avatar">
                                        <i class="ti ti-alert-triangle"></i>
                                    </span>
                                </div>
                                <div class="col">
                                    <div class="font-weight-medium">Urgentes</div>
                                    <div class="text-muted" id="stat-urgentes">0</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filtros y tabla -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">
                                <i class="ti ti-filter me-2"></i>
                                Filtros de Búsqueda
                            </h4>
                        </div>
                        <div class="card-body">
                            <div class="row g-3" id="filtrosSolicitudes">
                                <div class="col-md-3">
                                    <label class="form-label">Búsqueda General</label>
                                    <div class="position-relative">
                                        <div class="input-icon">
                                            <span class="input-icon-addon">
                                                <i class="ti ti-search"></i>
                                            </span>
                                            <input type="text" class="form-control" id="filtroNumero" placeholder="N° Solicitud, ciudadano..." style="border-color: #237eef; padding-right: 2.5rem;">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">Junta</label>
                                    <select class="form-select" id="filtroJunta" style="border-color: #237eef">
                                        <option value="">Todas</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">Estado</label>
                                    <select class="form-select" id="filtroEstado" style="border-color: #237eef">
                                        <option value="">Todos</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">Categoría</label>
                                    <select class="form-select" id="filtroCategoria" style="border-color: #237eef">
                                        <option value="">Todas</option>
                                    </select>
                                </div>
                                <div class="col-md-1">
                                    <label class="form-label">Prioridad</label>
                                    <select class="form-select" id="filtroPrioridad" style="border-color: #237eef">
                                        <option value="">Todas</option>
                                    </select>
                                </div>
                                <div class="col-md-1 d-flex align-items-end gap-2">
                                    <button type="button" class="btn btn-secondary btn-sm" onclick="limpiarFiltros()">
                                        <i class="ti ti-x me-1"></i>
                                        Limpiar
                                    </button>
                                    <button type="button" class="btn btn-primary btn-sm" onclick="aplicarFiltros()">
                                        <i class="ti ti-search me-1"></i>
                                        Buscar
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabla -->
            <div class="row mt-3">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h4 class="card-title mb-0">Listado de Solicitudes</h4>
                            <div class="btn-group">
                                <button type="button" class="btn btn-success btn-sm" onclick="exportarExcel()" title="Exportar a Excel">
                                    <i class="ti ti-file-spreadsheet me-1"></i>
                                    Excel
                                </button>
                                <button type="button" class="btn btn-danger btn-sm" onclick="exportarPDF()" title="Exportar a PDF">
                                    <i class="ti ti-file-type-pdf me-1"></i>
                                    PDF
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-vcenter table-hover" id="tablaSolicitudes">
                                <thead>
                                    <tr>
                                        <th>N° Solicitud</th>
                                        <th>Ciudadano</th>
                                        <th>Asunto</th>
                                        <th>Categoría</th>
                                        <th>Estado</th>
                                        <th>Prioridad</th>
                                        <th>Fecha</th>
                                        <th class="text-end">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody id="bodyTabla">
                                    <tr>
                                        <td colspan="8" class="text-center py-4">
                                            <div class="spinner-border text-primary" role="status"></div>
                                            <p class="mt-2 text-muted">Cargando solicitudes...</p>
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

<!-- Panel lateral para crear/editar -->
<div class="side-panel-overlay" id="panelOverlay" onclick="cerrarPanel()"></div>
<div class="side-panel" id="sidePanel">
    <div class="side-panel-header">
        <div class="d-flex justify-content-between align-items-center">
            <h3 class="mb-0" id="panelTitle">Nueva Solicitud</h3>
            <button class="btn btn-icon btn-ghost-secondary" onclick="cerrarPanel()">
                <i class="ti ti-x"></i>
            </button>
        </div>
    </div>
    
    <div class="side-panel-body">
        <form id="formSolicitud">
            <input type="hidden" id="solicitudId">
            
            <!-- Información del Ciudadano -->
            <div class="card mb-3">
                <div class="card-header">
                    <h4 class="card-title">
                        <i class="ti ti-user me-2"></i>
                        Información del Ciudadano
                    </h4>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label required">Ciudadano</label>
                        <input type="text" 
                               id="ciudadanoId" 
                               class="form-control" 
                               placeholder="Buscar por nombre, apellido o documento..."
                               required>
                        <small class="form-hint">
                            <i class="ti ti-search me-1"></i>
                            Escriba al menos 3 caracteres para buscar
                        </small>
                    </div>
                    <div id="ciudadanoInfo" class="alert alert-info d-none">
                        <div class="d-flex align-items-center">
                            <i class="ti ti-user-check fs-2 me-2"></i>
                            <div>
                                <strong id="ciudadanoNombre"></strong><br>
                                <small id="ciudadanoDocumento" class="text-muted"></small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Detalles de la Solicitud -->
            <div class="card mb-3">
                <div class="card-header">
                    <h4 class="card-title">
                        <i class="ti ti-file-text me-2"></i>
                        Detalles de la Solicitud
                    </h4>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label required">Junta</label>
                        <select class="form-select" id="juntaId" required>
                            <option value="">Seleccione una junta</option>
                        </select>
                        <small class="form-hint" id="juntaHint" style="display: none;">
                            <i class="ti ti-info-circle me-1"></i>
                            Solo puede crear solicitudes para su junta asignada
                        </small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label required">Categoría</label>
                        <select class="form-select" id="categoriaId" required>
                            <option value="">Seleccione una categoría</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label required">Asunto</label>
                        <input type="text" class="form-control" id="asunto" maxlength="200" required 
                               placeholder="Título breve de la solicitud">
                        <small class="form-hint">Máximo 200 caracteres</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label required">Descripción</label>
                        <textarea class="form-control" id="descripcion" rows="5" required
                                  placeholder="Describa detalladamente la solicitud"></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Prioridad</label>
                        <select class="form-select" id="prioridad">
                            <option value="media">Media</option>
                            <option value="baja">Baja</option>
                            <option value="alta">Alta</option>
                            <option value="urgente">Urgente</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Ubicación -->
            <div class="card mb-3">
                <div class="card-header">
                    <h4 class="card-title">
                        <i class="ti ti-map-pin me-2"></i>
                        Ubicación
                    </h4>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Dirección</label>
                        <input type="text" class="form-control" id="ubicacion" maxlength="300"
                               placeholder="Ej: Calle 123 #45-67, Barrio Centro">
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Latitud</label>
                            <input type="number" class="form-control" id="latitud" step="any"
                                   placeholder="Ej: 4.7110">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Longitud</label>
                            <input type="number" class="form-control" id="longitud" step="any"
                                   placeholder="Ej: -74.0721">
                        </div>
                    </div>

                    <div id="map" class="mb-2"></div>
                    <small class="form-hint">
                        <i class="ti ti-info-circle me-1"></i>
                        Haga clic en el mapa para seleccionar la ubicación exacta
                    </small>
                </div>
            </div>

            <!-- Archivos Adjuntos -->
            <div class="card mb-3">
                <div class="card-header">
                    <h4 class="card-title">
                        <i class="ti ti-paperclip me-2"></i>
                        Archivos Adjuntos
                    </h4>
                </div>
                <div class="card-body">
                    <div class="dropzone-area" id="dropzone">
                        <i class="ti ti-upload fs-1 text-muted mb-2"></i>
                        <p class="mb-2">Arrastra archivos aquí o haz clic para seleccionar</p>
                        <small class="text-muted">Máximo 10MB por archivo. Formatos: PDF, JPG, PNG, DOC, DOCX</small>
                        <input type="file" id="adjuntos" multiple accept=".pdf,.jpg,.jpeg,.png,.doc,.docx" 
                               style="display: none;">
                    </div>
                    <div id="filesPreview" class="mt-3"></div>
                </div>
            </div>
        </form>
    </div>
    
    <div class="side-panel-footer">
        <div class="d-flex justify-content-end gap-2">
            <button class="btn btn-secondary" onclick="cerrarPanel()">
                <i class="ti ti-x"></i>
                Cancelar
            </button>
            <button class="btn btn-primary" onclick="guardarSolicitud()">
                <i class="ti ti-check"></i>
                Guardar Solicitud
            </button>
        </div>
    </div>
</div>

@push('scripts')
<!-- Leaflet CSS y JS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
let catalogoGlobal = {};
let paginaActual = 1;
let cargandoAPI = false;

document.addEventListener('DOMContentLoaded', function() {
    cargarCatalogo();
    inicializarDropzone();
});

async function cargarCatalogo() {
    if (cargandoAPI) return;
    cargandoAPI = true;
    
    try {
        const response = await fetch('/api/v1/solicitudes/catalogo', {
            headers: {
                'Authorization': `Bearer ${localStorage.getItem('sanctum_token')}`,
                'Accept': 'application/json'
            }
        });
        
        if (!response.ok) throw new Error('Error al cargar catálogo');
        
        const data = await response.json();
        catalogoGlobal = data.data;
        
        // Llenar select de estados
        const selectEstado = document.getElementById('filtroEstado');
        catalogoGlobal.estados.forEach(estado => {
            selectEstado.innerHTML += `<option value="${estado.id}">${estado.nombre}</option>`;
        });
        
        // Llenar select de categorías
        const selectCategoria = document.getElementById('filtroCategoria');
        catalogoGlobal.categorias.forEach(cat => {
            selectCategoria.innerHTML += `<option value="${cat.id}">${cat.nombre}</option>`;
        });
        
        // Llenar select de prioridades
        const selectPrioridad = document.getElementById('filtroPrioridad');
        catalogoGlobal.prioridades.forEach(pri => {
            selectPrioridad.innerHTML += `<option value="${pri.value}">${pri.label}</option>`;
        });

        // Cargar juntas disponibles para el filtro
        await cargarJuntasFiltro();
        
        // Cargar datos iniciales
        await Promise.all([cargarSolicitudes(), cargarEstadisticas()]);
        
    } catch (error) {
        console.error('Error cargando catálogo:', error);
        Swal.fire('Error', 'No se pudo cargar el catálogo de datos', 'error');
    } finally {
        cargandoAPI = false;
    }
}

let tomSelectFiltroJunta = null;

async function cargarJuntasFiltro() {
    try {
        const response = await fetch('/api/v1/solicitudes/juntas-disponibles', {
            headers: {
                'Authorization': `Bearer ${localStorage.getItem('sanctum_token')}`,
                'Accept': 'application/json'
            }
        });

        if (!response.ok) throw new Error('Error al cargar juntas');

        const data = await response.json();
        const selectJunta = document.getElementById('filtroJunta');
        
        selectJunta.innerHTML = '<option value="">Todas</option>';
        
        if (data.data.juntas && data.data.juntas.length > 0) {
            data.data.juntas.forEach(junta => {
                selectJunta.innerHTML += `<option value="${junta.id}">${junta.name}</option>`;
            });

            // Inicializar TomSelect para el filtro de junta
            if (tomSelectFiltroJunta) {
                tomSelectFiltroJunta.destroy();
            }
            
            tomSelectFiltroJunta = new TomSelect('#filtroJunta', {
                placeholder: 'Seleccione una junta',
                allowEmptyOption: true,
                onChange: function(value) {
                    // Recargar solicitudes cuando cambie el filtro
                    cargarSolicitudes(1);
                }
            });

            // Preseleccionar la junta activa si existe
            if (data.data.junta_activa) {
                tomSelectFiltroJunta.setValue(data.data.junta_activa);
            }
        }
    } catch (error) {
        console.error('Error cargando juntas para filtro:', error);
    }
}

async function cargarSolicitudes(pagina = 1) {
    const tbody = document.getElementById('bodyTabla');
    tbody.innerHTML = '<tr><td colspan="8" class="text-center"><div class="spinner-border"></div></td></tr>';
    
    try {
        const busquedaGeneral = document.getElementById('filtroNumero')?.value || '';
        const params = new URLSearchParams({
            page: pagina,
            per_page: 15,
            numero_solicitud: busquedaGeneral,
            ciudadano: busquedaGeneral,
            junta_id: tomSelectFiltroJunta ? tomSelectFiltroJunta.getValue() : '',
            estado_id: document.getElementById('filtroEstado')?.value || '',
            categoria_id: document.getElementById('filtroCategoria')?.value || '',
            prioridad: document.getElementById('filtroPrioridad')?.value || ''
        });
        
        const response = await fetch(`/api/v1/solicitudes?${params}`, {
            headers: {
                'Authorization': `Bearer ${localStorage.getItem('sanctum_token')}`,
                'Accept': 'application/json'
            }
        });
        
        if (!response.ok) throw new Error('Error al cargar solicitudes');
        
        const data = await response.json();
        mostrarSolicitudes(data.data);
        mostrarPaginacion(data.pagination);
        paginaActual = data.pagination.current_page;
        
    } catch (error) {
        console.error('Error:', error);
        tbody.innerHTML = '<tr><td colspan="8" class="text-center text-danger">Error al cargar las solicitudes</td></tr>';
    }
}

function mostrarSolicitudes(solicitudes) {
    const tbody = document.getElementById('bodyTabla');
    
    if (!solicitudes || solicitudes.length === 0) {
        tbody.innerHTML = '<tr><td colspan="8" class="text-center text-muted py-4">No se encontraron solicitudes</td></tr>';
        return;
    }
    
    tbody.innerHTML = solicitudes.map(sol => {
        const prioridadColors = {
            'baja': 'secondary',
            'media': 'info',
            'alta': 'warning',
            'urgente': 'danger'
        };
        
        return `
            <tr>
                <td style="border-left-color: ${sol.categoria.color};">
                    <div><strong>${sol.numero_solicitud}</strong></div>
                    <small class="text-muted">${sol.junta ? sol.junta.name : 'Sin junta'}</small>
                </td>
                <td>
                    <div>${sol.ciudadano['1er_nombre']} ${sol.ciudadano['1er_apellido']}</div>
                    <small class="text-muted">${sol.ciudadano.numero_identificacion}</small>
                </td>
                <td>
                    <div class="text-truncate" style="max-width: 200px;" title="${sol.asunto}">
                        ${sol.asunto}
                    </div>
                    ${sol.calificacion ? `
                    <div class="mt-1" title="Calificación: ${sol.calificacion}/5">
                        ${Array(5).fill(0).map((_, i) => 
                            `<i class="ti ti-star-filled" style="color: ${i < sol.calificacion ? '#ffc107' : '#dee2e6'}; font-size: 0.85rem;"></i>`
                        ).join('')}
                    </div>
                    ` : ''}
                </td>
                <td>
                    <span class="badge" style="background-color: ${sol.categoria.color}; color: #fff;">
                        <i class="${sol.categoria.icono}"></i> ${sol.categoria.nombre}
                    </span>
                </td>
                <td>
                    <span class="badge" style="background-color: ${sol.estado.color}; color: #fff;">
                        ${sol.estado.nombre}
                    </span>
                </td>
                <td>
                    <span class="badge bg-${prioridadColors[sol.prioridad]}" style="color: #fff;">
                        ${sol.prioridad.toUpperCase()}
                    </span>
                </td>
                <td>
                    <small>${new Date(sol.created_at).toLocaleDateString()}</small>
                </td>
                <td class="text-center">
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-sm btn-outline-info" onclick="verDetalle(${sol.id})" title="Ver detalle" data-bs-toggle="tooltip" data-bs-placement="top">
                            <i class="ti ti-eye"></i>
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-success" onclick="imprimirSticker(${sol.id})" title="Imprimir sticker" data-bs-toggle="tooltip" data-bs-placement="top">
                            <i class="ti ti-printer"></i>
                        </button>
                        @can('solicitudes.editar')
                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="editarSolicitud(${sol.id})" title="Editar" data-bs-toggle="tooltip" data-bs-placement="top">
                            <i class="ti ti-edit"></i>
                        </button>
                        @endcan
                        @can('solicitudes.cambiar_estado')
                        <button type="button" class="btn btn-sm btn-outline-warning" onclick="cambiarEstado(${sol.id})" title="Cambiar estado" data-bs-toggle="tooltip" data-bs-placement="top">
                            <i class="ti ti-refresh"></i>
                        </button>
                        @endcan
                    </div>
                </td>
            </tr>
        `;
    }).join('');
}

function mostrarPaginacion(pag) {
    const divInfo = document.getElementById('infoPaginacion');
    const divPag = document.getElementById('paginacion');
    
    if (!pag) return;
    
    // Información de registros
    divInfo.innerHTML = `Mostrando ${pag.from || 0} a ${pag.to || 0} de ${pag.total} registros`;
    
    // Botones de paginación
    let html = '';
    
    // Botón anterior
    if (pag.current_page > 1) {
        html += `<li class="page-item">
            <a class="page-link" href="javascript:void(0)" onclick="cargarSolicitudes(${pag.current_page - 1})">
                <i class="ti ti-chevron-left"></i> Anterior
            </a>
        </li>`;
    }
    
    // Páginas numeradas
    for (let i = Math.max(1, pag.current_page - 2); i <= Math.min(pag.last_page, pag.current_page + 2); i++) {
        const active = i === pag.current_page ? 'active' : '';
        html += `<li class="page-item ${active}">
            <a class="page-link" href="javascript:void(0)" onclick="cargarSolicitudes(${i})">${i}</a>
        </li>`;
    }
    
    // Botón siguiente
    if (pag.current_page < pag.last_page) {
        html += `<li class="page-item">
            <a class="page-link" href="javascript:void(0)" onclick="cargarSolicitudes(${pag.current_page + 1})">
                Siguiente <i class="ti ti-chevron-right"></i>
            </a>
        </li>`;
    }
    
    divPag.innerHTML = html;
}

async function cargarEstadisticas() {
    try {
        const response = await fetch('/api/v1/solicitudes/estadisticas', {
            headers: {
                'Authorization': `Bearer ${localStorage.getItem('sanctum_token')}`,
                'Accept': 'application/json'
            }
        });
        
        if (!response.ok) throw new Error('Error al cargar estadísticas');
        
        const data = await response.json();
        const stats = data.data;
        
        document.getElementById('stat-total').textContent = stats.total || 0;
        document.getElementById('stat-activas').textContent = stats.activas || 0;
        
        // Contar resueltas y urgentes
        let resueltas = 0, urgentes = 0;
        
        stats.por_estado?.forEach(e => {
            if (e.estado?.nombre === 'Resuelto') resueltas = e.total;
        });
        
        stats.por_prioridad?.forEach(p => {
            if (p.prioridad === 'urgente') urgentes = p.total;
        });
        
        document.getElementById('stat-resueltas').textContent = resueltas;
        document.getElementById('stat-urgentes').textContent = urgentes;
        
    } catch (error) {
        console.error('Error cargando estadísticas:', error);
    }
}

function aplicarFiltros() {
    cargarSolicitudes(1);
}

function limpiarFiltros() {
    document.getElementById('filtroNumero').value = '';
    if (tomSelectFiltroJunta) {
        tomSelectFiltroJunta.clear();
    }
    document.getElementById('filtroEstado').value = '';
    document.getElementById('filtroCategoria').value = '';
    document.getElementById('filtroPrioridad').value = '';
    cargarSolicitudes(1);
}

let archivosSeleccionados = [];
let mapaInstancia = null;
let marcador = null;
let tomSelectCiudadano = null;
let ciudadanoSeleccionado = null;

async function abrirPanelCrear() {
    document.getElementById('panelTitle').textContent = 'Nueva Solicitud';
    document.getElementById('formSolicitud').reset();
    document.getElementById('solicitudId').value = '';
    archivosSeleccionados = [];
    document.getElementById('filesPreview').innerHTML = '';
    document.getElementById('ciudadanoInfo').classList.add('d-none');
    
    // Llenar selects de catálogo
    await llenarSelectsFormulario();
    
    // Abrir panel
    document.getElementById('panelOverlay').classList.add('active');
    document.getElementById('sidePanel').classList.add('active');
    
    // Inicializar componentes después de que el panel sea visible
    setTimeout(() => {
        inicializarBuscadorCiudadanos();
        inicializarMapa();
    }, 400);
}

async function editarSolicitud(id) {
    try {
        const response = await fetch(`/api/v1/solicitudes/${id}`, {
            headers: {
                'Authorization': `Bearer ${localStorage.getItem('sanctum_token')}`,
                'Accept': 'application/json'
            }
        });
        
        if (!response.ok) throw new Error('Error al cargar solicitud');
        
        const data = await response.json();
        const sol = data.data;
        
        document.getElementById('panelTitle').textContent = 'Editar Solicitud';
        document.getElementById('solicitudId').value = sol.id;
        document.getElementById('asunto').value = sol.asunto;
        document.getElementById('descripcion').value = sol.descripcion;
        document.getElementById('ubicacion').value = sol.ubicacion || '';
        document.getElementById('latitud').value = sol.latitud || '';
        document.getElementById('longitud').value = sol.longitud || '';
        document.getElementById('prioridad').value = sol.prioridad;
        
        // Llenar selects (esperar a que termine para luego asignar valores)
        await llenarSelectsFormulario();
        
        // Asignar valores después de llenar los selects
        if (sol.junta_id) {
            document.getElementById('juntaId').value = sol.junta_id;
        }
        document.getElementById('categoriaId').value = sol.categoria_id;
        
        // Abrir panel
        document.getElementById('panelOverlay').classList.add('active');
        document.getElementById('sidePanel').classList.add('active');
        
        // Inicializar componentes después de que el panel sea visible
        setTimeout(() => {
            // Inicializar buscador con ciudadano seleccionado
            inicializarBuscadorCiudadanos(sol.ciudadano_id);
            inicializarMapa();
            if (sol.latitud && sol.longitud) {
                // Esperar un poco más para actualizar el marcador
                setTimeout(() => {
                    actualizarMarcador(sol.latitud, sol.longitud);
                    if (mapaInstancia) {
                        mapaInstancia.setView([sol.latitud, sol.longitud], 15);
                    }
                }, 100);
            }
        }, 400);
        
    } catch (error) {
        console.error('Error:', error);
        Swal.fire('Error', 'No se pudo cargar la solicitud', 'error');
    }
}

function cerrarPanel() {
    document.getElementById('panelOverlay').classList.remove('active');
    document.getElementById('sidePanel').classList.remove('active');
    archivosSeleccionados = [];
    ciudadanoSeleccionado = null;
    
    // Destruir Tom Select
    if (tomSelectCiudadano) {
        tomSelectCiudadano.destroy();
        tomSelectCiudadano = null;
    }
    
    // Destruir mapa
    if (mapaInstancia) {
        mapaInstancia.remove();
        mapaInstancia = null;
        marcador = null;
        capaComunas = null;
    }
    
    // Ocultar info de ciudadano
    document.getElementById('ciudadanoInfo').classList.add('d-none');
}

function inicializarBuscadorCiudadanos(valorInicial = null) {
    // Destruir instancia anterior si existe
    if (tomSelectCiudadano) {
        tomSelectCiudadano.destroy();
    }
    
    const input = document.getElementById('ciudadanoId');
    
    tomSelectCiudadano = new TomSelect(input, {
        valueField: 'id',
        labelField: 'label',
        searchField: ['label', '1er_nombre', '1er_apellido', 'numero_identificacion'],
        placeholder: 'Escriba para buscar ciudadano...',
        loadThrottle: 300,
        load: async function(query, callback) {
            if (!query || query.length < 3) {
                callback();
                return;
            }
            
            try {
                const response = await fetch(`/api/v1/ciudadanos/buscar?q=${encodeURIComponent(query)}`, {
                    headers: {
                        'Authorization': `Bearer ${localStorage.getItem('sanctum_token')}`,
                        'Accept': 'application/json'
                    }
                });
                
                if (!response.ok) throw new Error('Error al buscar ciudadanos');
                
                const data = await response.json();
                const items = data.data.map(c => ({
                    id: c.id,
                    label: `${c['1er_nombre']} ${c['2do_nombre'] || ''} ${c['1er_apellido']} ${c['2do_apellido'] || ''} - ${c.numero_identificacion}`.replace(/\s+/g, ' '),
                    '1er_nombre': c['1er_nombre'],
                    '1er_apellido': c['1er_apellido'],
                    'numero_identificacion': c.numero_identificacion,
                    ciudadanoData: c
                }));
                
                callback(items);
            } catch (error) {
                console.error('Error buscando ciudadanos:', error);
                callback();
            }
        },
        render: {
            option: function(item, escape) {
                return `
                    <div class="d-flex align-items-center py-1">
                        <div class="avatar avatar-sm me-2 bg-blue-lt">
                            <i class="ti ti-user"></i>
                        </div>
                        <div>
                            <div class="fw-bold">${escape(item['1er_nombre'])} ${escape(item['1er_apellido'])}</div>
                            <small class="text-muted">${escape(item.numero_identificacion)}</small>
                        </div>
                    </div>
                `;
            },
            item: function(item, escape) {
                return `<div>${escape(item.label)}</div>`;
            }
        },
        onChange: function(value) {
            if (value) {
                const option = this.options[value];
                if (option && option.ciudadanoData) {
                    ciudadanoSeleccionado = option.ciudadanoData;
                    mostrarInfoCiudadano(option.ciudadanoData);
                }
            } else {
                ciudadanoSeleccionado = null;
                document.getElementById('ciudadanoInfo').classList.add('d-none');
            }
        }
    });
    
    // Si hay un valor inicial, cargarlo
    if (valorInicial) {
        cargarCiudadanoInicial(valorInicial);
    }
}

async function cargarCiudadanoInicial(ciudadanoId) {
    try {
        const response = await fetch(`/api/v1/ciudadanos/${ciudadanoId}`, {
            headers: {
                'Authorization': `Bearer ${localStorage.getItem('sanctum_token')}`,
                'Accept': 'application/json'
            }
        });
        
        if (!response.ok) throw new Error('Error al cargar ciudadano');
        
        const data = await response.json();
        const c = data.data;
        
        const item = {
            id: c.id,
            label: `${c['1er_nombre']} ${c['2do_nombre'] || ''} ${c['1er_apellido']} ${c['2do_apellido'] || ''} - ${c.numero_identificacion}`.replace(/\s+/g, ' '),
            ciudadanoData: c
        };
        
        tomSelectCiudadano.addOption(item);
        tomSelectCiudadano.setValue(c.id);
        ciudadanoSeleccionado = c;
        mostrarInfoCiudadano(c);
        
    } catch (error) {
        console.error('Error cargando ciudadano inicial:', error);
    }
}

function mostrarInfoCiudadano(ciudadano) {
    const nombreCompleto = `${ciudadano['1er_nombre']} ${ciudadano['2do_nombre'] || ''} ${ciudadano['1er_apellido']} ${ciudadano['2do_apellido'] || ''}`.replace(/\s+/g, ' ');
    
    const tipoDoc = ciudadano.tipo_identificacion?.nombre || 'Doc';
    
    document.getElementById('ciudadanoNombre').textContent = nombreCompleto;
    document.getElementById('ciudadanoDocumento').textContent = `${tipoDoc}: ${ciudadano.numero_identificacion}`;
    document.getElementById('ciudadanoInfo').classList.remove('d-none');
}

async function llenarSelectsFormulario() {
    // Llenar categorías
    const selectCat = document.getElementById('categoriaId');
    selectCat.innerHTML = '<option value="">Seleccione una categoría</option>';
    catalogoGlobal.categorias.forEach(cat => {
        selectCat.innerHTML += `<option value="${cat.id}">${cat.nombre}</option>`;
    });

    // Cargar y llenar juntas disponibles
    try {
        const response = await fetch('/api/v1/solicitudes/juntas-disponibles', {
            headers: {
                'Authorization': `Bearer ${localStorage.getItem('sanctum_token')}`,
                'Accept': 'application/json'
            }
        });

        if (!response.ok) throw new Error('Error al cargar juntas');

        const data = await response.json();
        const selectJunta = document.getElementById('juntaId');
        const juntaHint = document.getElementById('juntaHint');
        
        selectJunta.innerHTML = '<option value="">Seleccione una junta</option>';
        
        if (data.data.juntas && data.data.juntas.length > 0) {
            data.data.juntas.forEach(junta => {
                selectJunta.innerHTML += `<option value="${junta.id}">${junta.name}</option>`;
            });

            // Si no puede cambiar (no tiene permisos viewall), hacer readonly y seleccionar la activa
            if (!data.data.puede_cambiar) {
                selectJunta.disabled = true;
                juntaHint.style.display = 'block';
                
                // Seleccionar la junta activa si está disponible
                if (data.data.junta_activa) {
                    selectJunta.value = data.data.junta_activa;
                } else if (data.data.juntas.length === 1) {
                    // Si solo tiene una junta, seleccionarla automáticamente
                    selectJunta.value = data.data.juntas[0].id;
                }
            } else {
                selectJunta.disabled = false;
                juntaHint.style.display = 'none';
                
                // Preseleccionar la junta activa si existe
                if (data.data.junta_activa) {
                    selectJunta.value = data.data.junta_activa;
                }
            }
        }
    } catch (error) {
        console.error('Error cargando juntas:', error);
        Swal.fire('Error', 'No se pudieron cargar las juntas disponibles', 'error');
    }
}

let capaComunas = null;

function inicializarMapa() {
    if (mapaInstancia) return;
    
    // Asegurar que el contenedor existe y tiene tamaño
    const mapContainer = document.getElementById('map');
    if (!mapContainer) {
        console.error('Contenedor del mapa no encontrado');
        return;
    }
    
    // Coordenadas de Cali, Valle del Cauca, Colombia
    const lat = 3.4516;
    const lng = -76.5320;
    
    try {
        mapaInstancia = L.map('map').setView([lat, lng], 12);
        
        // Capa base de OpenStreetMap
        const capaBase = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors',
            maxZoom: 19
        }).addTo(mapaInstancia);
        
        // Cargar capa de comunas de Cali
        cargarCapaComunas();
        
        // Control de capas
        const capasBase = {
            "Mapa Base": capaBase
        };
        
        const capasSuperpuestas = {};
        
        // Agregar control de capas (se actualizará cuando se carguen las comunas)
        const controlCapas = L.control.layers(capasBase, capasSuperpuestas, {
            position: 'topright',
            collapsed: false
        }).addTo(mapaInstancia);
        
        // Guardar referencia al control para actualizarlo después
        mapaInstancia.controlCapas = controlCapas;
        
        // Forzar actualización del tamaño del mapa
        setTimeout(() => {
            if (mapaInstancia) {
                mapaInstancia.invalidateSize();
            }
        }, 100);
        
        mapaInstancia.on('click', function(e) {
            actualizarMarcador(e.latlng.lat, e.latlng.lng);
        });
    } catch (error) {
        console.error('Error inicializando mapa:', error);
    }
}

async function cargarCapaComunas() {
    try {
        // Usar el mismo endpoint que /mapa
        const response = await fetch('/api/v1/mapa/datos', {
            headers: {
                'Authorization': `Bearer ${localStorage.getItem('sanctum_token')}`,
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        });
        
        if (!response.ok) throw new Error('Error al cargar comunas');
        
        const data = await response.json();
        
        if (data.success && data.data.comunas) {
            // Crear un grupo de capas para las comunas
            capaComunas = L.layerGroup();
            
            // Procesar GeoJSON de comunas - igual que /mapa
            L.geoJSON(data.data.comunas, {
                style: function(feature) {
                    return {
                        color: "#ff7f00",      // Naranja como en /mapa
                        weight: 2,
                        opacity: 0.8,
                        fillOpacity: 0.1
                    };
                },
                onEachFeature: function(feature, layer) {
                    if (feature.properties && feature.properties.nombre) {
                        // Tooltip permanente con el nombre de la comuna
                        layer.bindTooltip(`Comuna ${feature.properties.nombre}`, {
                            permanent: false,
                            direction: "center",
                            className: "comuna-label"
                        });
                        
                        // Efectos hover - igual que /mapa
                        layer.on({
                            mouseover: function(e) {
                                var targetLayer = e.target;
                                targetLayer.setStyle({
                                    weight: 4,
                                    color: '#ff7f00',
                                    fillOpacity: 0.3
                                });
                            },
                            mouseout: function(e) {
                                var targetLayer = e.target;
                                targetLayer.setStyle({
                                    weight: 2,
                                    color: '#ff7f00',
                                    fillOpacity: 0.1
                                });
                            }
                        });
                        
                        // Popup al hacer clic
                        layer.bindPopup(`
                            <div class="text-center">
                                <strong style="font-size:1.1em; color: #ff7f00;">Comuna ${feature.properties.nombre}</strong><br>
                                <span class="badge bg-orange text-white mt-1">Cali, Valle del Cauca</span>
                            </div>
                        `);
                    }
                }
            }).addTo(capaComunas);
            
            // Agregar la capa de comunas al control con icono
            if (mapaInstancia.controlCapas) {
                mapaInstancia.controlCapas.addOverlay(capaComunas, 
                    '<span class="text-orange"><i class="ti ti-polygon"></i> Comunas de Cali</span>');
                capaComunas.addTo(mapaInstancia); // Mostrar por defecto
            }
        }
    } catch (error) {
        console.error('Error cargando capa de comunas:', error);
    }
}

function actualizarMarcador(lat, lng) {
    if (marcador) {
        mapaInstancia.removeLayer(marcador);
    }
    
    marcador = L.marker([lat, lng]).addTo(mapaInstancia);
    document.getElementById('latitud').value = lat.toFixed(6);
    document.getElementById('longitud').value = lng.toFixed(6);
}

// Drag and Drop
function inicializarDropzone() {
    const dropzone = document.getElementById('dropzone');
    const fileInput = document.getElementById('adjuntos');
    
    if (!dropzone || !fileInput) return;
    
    dropzone.addEventListener('click', () => fileInput.click());
    
    dropzone.addEventListener('dragover', (e) => {
        e.preventDefault();
        dropzone.classList.add('dragover');
    });
    
    dropzone.addEventListener('dragleave', () => {
        dropzone.classList.remove('dragover');
    });
    
    dropzone.addEventListener('drop', (e) => {
        e.preventDefault();
        dropzone.classList.remove('dragover');
        agregarArchivos(e.dataTransfer.files);
    });
    
    fileInput.addEventListener('change', (e) => {
        agregarArchivos(e.target.files);
    });
}

function agregarArchivos(files) {
    Array.from(files).forEach(file => {
        if (file.size > 10 * 1024 * 1024) {
            Swal.fire('Error', `El archivo ${file.name} excede el tamaño máximo de 10MB`, 'error');
            return;
        }
        
        archivosSeleccionados.push(file);
    });
    
    mostrarPreviewArchivos();
}

function mostrarPreviewArchivos() {
    const preview = document.getElementById('filesPreview');
    preview.innerHTML = '';
    
    archivosSeleccionados.forEach((file, index) => {
        const size = (file.size / 1024).toFixed(2) + ' KB';
        const icon = obtenerIconoArchivo(file.type);
        
        preview.innerHTML += `
            <div class="file-preview">
                <div class="file-preview-icon">
                    <i class="ti ${icon} fs-2 text-primary"></i>
                </div>
                <div class="file-preview-info">
                    <div class="file-preview-name">${file.name}</div>
                    <div class="file-preview-size">${size}</div>
                </div>
                <button type="button" class="btn btn-sm btn-icon btn-ghost-danger" onclick="eliminarArchivo(${index})">
                    <i class="ti ti-x"></i>
                </button>
            </div>
        `;
    });
}

function obtenerIconoArchivo(type) {
    if (type.includes('pdf')) return 'ti-file-type-pdf';
    if (type.includes('image')) return 'ti-photo';
    if (type.includes('word')) return 'ti-file-type-doc';
    return 'ti-file';
}

function eliminarArchivo(index) {
    archivosSeleccionados.splice(index, 1);
    mostrarPreviewArchivos();
}

async function guardarSolicitud() {
    // Validaciones
    if (!ciudadanoSeleccionado && !document.getElementById('solicitudId').value) {
        Swal.fire({
            icon: 'warning',
            title: 'Ciudadano requerido',
            text: 'Debe seleccionar un ciudadano para la solicitud'
        });
        return;
    }
    
    const solicitudId = document.getElementById('solicitudId').value;
    const formData = new FormData();
    
    // Datos básicos
    if (!solicitudId) {
        formData.append('ciudadano_id', tomSelectCiudadano.getValue());
    }
    formData.append('junta_id', document.getElementById('juntaId').value);
    formData.append('categoria_id', document.getElementById('categoriaId').value);
    formData.append('asunto', document.getElementById('asunto').value);
    formData.append('descripcion', document.getElementById('descripcion').value);
    formData.append('prioridad', document.getElementById('prioridad').value);
    
    // Ubicación
    const ubicacion = document.getElementById('ubicacion').value;
    const latitud = document.getElementById('latitud').value;
    const longitud = document.getElementById('longitud').value;
    
    if (ubicacion) formData.append('ubicacion', ubicacion);
    if (latitud) formData.append('latitud', latitud);
    if (longitud) formData.append('longitud', longitud);
    
    // Archivos
    archivosSeleccionados.forEach(file => {
        formData.append('adjuntos[]', file);
    });
    
    try {
        const url = solicitudId 
            ? `/api/v1/solicitudes/${solicitudId}`
            : '/api/v1/solicitudes';
        
        const method = solicitudId ? 'POST' : 'POST';
        if (solicitudId) formData.append('_method', 'PUT');
        
        const response = await fetch(url, {
            method: method,
            headers: {
                'Authorization': `Bearer ${localStorage.getItem('sanctum_token')}`,
                'Accept': 'application/json'
            },
            body: formData
        });
        
        const data = await response.json();
        
        if (!data.success) {
            throw new Error(data.message || 'Error al guardar');
        }
        
        cerrarPanel();
        cargarSolicitudes(paginaActual);
        cargarEstadisticas();
        
        // Si es una nueva solicitud, preguntar si desea imprimir el sticker
        if (!solicitudId && data.data && data.data.id) {
            Swal.fire({
                icon: 'success',
                title: '¡Solicitud Creada!',
                html: `
                    <p class="mb-3">Solicitud <strong>${data.data.numero_solicitud}</strong> registrada exitosamente</p>
                    <p>¿Desea imprimir el sticker de radicado?</p>
                `,
                showCancelButton: true,
                confirmButtonText: '<i class="ti ti-printer me-1"></i> Imprimir Sticker',
                cancelButtonText: 'Cerrar',
                confirmButtonColor: '#4472C4',
                cancelButtonColor: '#6c757d'
            }).then((result) => {
                if (result.isConfirmed) {
                    imprimirSticker(data.data.id);
                }
            });
        } else {
            Swal.fire({
                icon: 'success',
                title: '¡Éxito!',
                text: 'Solicitud actualizada correctamente',
                timer: 2000
            });
        }
        
    } catch (error) {
        console.error('Error:', error);
        Swal.fire('Error', error.message, 'error');
    }
}

function verDetalle(id) {
    window.location.href = `/solicitudes/${id}`;
}

function cambiarEstado(id) {
    Swal.fire({
        title: 'Cambiar Estado',
        html: `
            <select id="nuevoEstado" class="form-select mb-2">
                ${catalogoGlobal.estados.map(e => `<option value="${e.id}">${e.nombre}</option>`).join('')}
            </select>
            <textarea id="comentario" class="form-control" placeholder="Comentario (opcional)" rows="3"></textarea>
        `,
        showCancelButton: true,
        confirmButtonText: 'Cambiar',
        cancelButtonText: 'Cancelar',
        preConfirm: async () => {
            const estadoId = document.getElementById('nuevoEstado').value;
            const comentario = document.getElementById('comentario').value;
            
            try {
                const response = await fetch(`/api/v1/solicitudes/${id}/cambiar-estado`, {
                    method: 'POST',
                    headers: {
                        'Authorization': `Bearer ${localStorage.getItem('sanctum_token')}`,
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ estado_id: estadoId, comentario })
                });
                
                const data = await response.json();
                if (!data.success) throw new Error(data.message);
                
                return data;
            } catch (error) {
                Swal.showValidationMessage(`Error: ${error.message}`);
            }
        }
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire('Éxito', 'Estado cambiado correctamente', 'success');
            cargarSolicitudes(paginaActual);
        }
    });
}

/**
 * Exportar solicitudes a Excel
 */
function exportarExcel() {
    const filtros = obtenerFiltrosActuales();
    const params = new URLSearchParams(filtros);
    const url = `/api/v1/solicitudes/export/excel?${params.toString()}`;
    
    // Crear token temporal en URL
    const token = localStorage.getItem('sanctum_token');
    
    Swal.fire({
        title: 'Exportando...',
        html: 'Generando archivo Excel',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    fetch(url, {
        method: 'GET',
        headers: {
            'Authorization': `Bearer ${token}`,
            'Accept': 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
        }
    })
    .then(response => {
        if (!response.ok) throw new Error('Error al generar el archivo');
        return response.blob();
    })
    .then(blob => {
        const url = window.URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = `solicitudes_${new Date().getTime()}.xlsx`;
        document.body.appendChild(a);
        a.click();
        window.URL.revokeObjectURL(url);
        a.remove();
        
        Swal.fire({
            icon: 'success',
            title: '¡Éxito!',
            text: 'Archivo Excel generado correctamente',
            timer: 2000
        });
    })
    .catch(error => {
        Swal.fire('Error', error.message, 'error');
    });
}

/**
 * Exportar solicitudes a PDF
 */
function exportarPDF() {
    const filtros = obtenerFiltrosActuales();
    const params = new URLSearchParams(filtros);
    const url = `/api/v1/solicitudes/export/pdf?${params.toString()}`;
    
    const token = localStorage.getItem('sanctum_token');
    
    Swal.fire({
        title: 'Generando PDF...',
        html: 'Por favor espere',
        allowOutsideClick: false,
        didOpen: () => {
            Swal.showLoading();
        }
    });
    
    fetch(url, {
        method: 'GET',
        headers: {
            'Authorization': `Bearer ${token}`,
            'Accept': 'application/pdf'
        }
    })
    .then(response => {
        if (!response.ok) throw new Error('Error al generar el PDF');
        return response.blob();
    })
    .then(blob => {
        const url = window.URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = `solicitudes_${new Date().getTime()}.pdf`;
        document.body.appendChild(a);
        a.click();
        window.URL.revokeObjectURL(url);
        a.remove();
        
        Swal.fire({
            icon: 'success',
            title: '¡Éxito!',
            text: 'PDF generado correctamente',
            timer: 2000
        });
    })
    .catch(error => {
        Swal.fire('Error', error.message, 'error');
    });
}

/**
 * Obtener filtros actuales para exportación
 */
function obtenerFiltrosActuales() {
    return {
        numero_solicitud: document.getElementById('filtroNumero').value,
        estado_id: document.getElementById('filtroEstado').value,
        categoria_id: document.getElementById('filtroCategoria').value,
        prioridad: document.getElementById('filtroPrioridad').value,
        orderBy: 'created_at',
        orderDir: 'desc'
    };
}

/**
 * Imprimir sticker de radicado
 */
function imprimirSticker(solicitudId) {
    const url = `/solicitudes/${solicitudId}/sticker`;
    
    // Abrir en nueva ventana para imprimir
    const ventana = window.open(url, 'Sticker', 'width=800,height=600');
    
    if (!ventana) {
        Swal.fire({
            icon: 'warning',
            title: 'Ventana bloqueada',
            text: 'Por favor, permite ventanas emergentes para imprimir el sticker',
        });
    }
}
</script>
@endpush
@endsection
