@extends('layouts.tabler')

@section('title', 'Gestión de Miembros de Juntas')

@section('content')
@php
    $activeJuntaId = session('active_junta_id');
    $activeJunta = $activeJuntaId ? $juntas->firstWhere('id', $activeJuntaId) : null;
    $isRestricted = false;
    
    if ($activeJunta) {
        // Construct permission name: menu_juntas_1.view_all or menu_juntas_2.view_all
        $permission = 'menu_juntas_' . $activeJunta->id_tipo_junta . '.view_all';
        if (!Auth::user()->can($permission)) {
            $isRestricted = true;
        }
    }
@endphp
<style>
    /* Estilos personalizados para la tabla tipo tarjeta */
    #tablaMiembros {
        border-collapse: separate;
        border-spacing: 0 10px; /* Espacio entre filas */
    }
    
    #tablaMiembros thead th {
        border-bottom: none;
        text-transform: uppercase;
        font-size: 0.75rem;
        font-weight: 600;
        color: #6c757d;
        background: transparent;
        padding-bottom: 0.5rem;
    }
    
    #tablaMiembros tbody tr {
        background-color: #fff;
        box-shadow: 0 2px 6px rgba(0,0,0,0.04);
        border-radius: 6px;
        transition: all 0.2s ease;
    }
    
    #tablaMiembros tbody tr:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 12px rgba(0,0,0,0.08);
        z-index: 1;
        position: relative;
    }
    
    #tablaMiembros tbody td {
        background-color: #fff;
        border-top: 1px solid #f0f2f5;
        border-bottom: 1px solid #f0f2f5;
        padding-top: 1rem;
        padding-bottom: 1rem;
        vertical-align: middle;
    }
    
    #tablaMiembros tbody td:first-child {
        border-left-width: 5px;
        border-left-style: solid;
        border-top-left-radius: 6px;
        border-bottom-left-radius: 6px;
        border-left-color: transparent; /* Se define dinámicamente */
        border-top: 1px solid #f0f2f5;
        border-bottom: 1px solid #f0f2f5;
    }
    
    #tablaMiembros tbody td:last-child {
        border-right: 1px solid #f0f2f5;
        border-top-right-radius: 6px;
        border-bottom-right-radius: 6px;
    }

    /* Estilos para la sección de filtros */
    #filtrosMiembros .form-label,
    #filtrosMiembros .form-control,
    #filtrosMiembros .form-select {
        font-size: 0.82rem !important;
    }
    #filtrosMiembros .btn {
        font-size: 0.78rem !important;
        padding: 0.25rem 0.5rem !important;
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
                            <div class="d-flex align-items-center gap-3">
                                <h3 class="card-title mb-0">
                                    <i class="ti ti-users me-2"></i>
                                    Gestión de Miembros de Juntas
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
                            <div class="btn-group">
                                @can('miembros_exportar')
                                <button type="button" class="btn btn-outline-success btn-sm" onclick="exportarMiembros('excel')" title="Exportar a Excel">
                                    <i class="ti ti-file-spreadsheet me-1"></i>
                                    Excel
                                </button>
                                <button type="button" class="btn btn-outline-info btn-sm" onclick="exportarMiembros('csv')" title="Exportar a CSV">
                                    <i class="ti ti-file-text me-1"></i>
                                    CSV
                                </button>
                                <button type="button" class="btn btn-outline-danger btn-sm" onclick="exportarMiembros('pdf')" title="Exportar a PDF">
                                    <i class="ti ti-file-type-pdf me-1"></i>
                                    PDF
                                </button>
                                @endcan
                                <button type="button" class="btn btn-primary btn-sm ms-2" data-bs-toggle="modal" data-bs-target="#modalCrearMiembro" onclick="resetForm()">
                                    <i class="ti ti-plus me-1"></i>
                                    Vincular Miembro
                                </button>
                            </div>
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
                                        <i class="ti ti-users"></i>
                                    </span>
                                </div>
                                <div class="col">
                                    <div class="font-weight-medium">
                                        Total Miembros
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
                                        <i class="ti ti-user-check"></i>
                                    </span>
                                </div>
                                <div class="col">
                                    <div class="font-weight-medium">
                                        Activos
                                    </div>
                                    <div class="text-muted">
                                        {{ $stats['activos'] ?? 0 }}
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
                                        <i class="ti ti-user-off"></i>
                                    </span>
                                </div>
                                <div class="col">
                                    <div class="font-weight-medium">
                                        Inactivos
                                    </div>
                                    <div class="text-muted">
                                        {{ $stats['inactivos'] ?? 0 }}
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
                                        <i class="ti ti-user-plus"></i>
                                    </span>
                                </div>
                                <div class="col">
                                    <div class="font-weight-medium">
                                        Nuevos (Mes)
                                    </div>
                                    <div class="text-muted">
                                        {{ $stats['nuevos'] ?? 0 }}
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
                            <div class="row g-3" id="filtrosMiembros">
                                <div class="col-md-4">
                                    <label class="form-label">Búsqueda General</label>
                                    <div class="position-relative">
                                        <div class="input-icon">
                                            <span class="input-icon-addon">
                                                <i class="ti ti-search"></i>
                                            </span>
                                            <input type="text" class="form-control" id="filtroSearch" placeholder="Nombre, identificación..." style="border-color: #237eef; padding-right: 2.5rem;">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Junta</label>
                                    <select class="form-select" id="filtroJunta" style="border-color: #237eef; {{ $isRestricted ? 'background-color: #e9ecef;' : '' }}" {{ $isRestricted ? 'disabled' : '' }}>
                                        @if($isRestricted && $activeJunta)
                                            <option value="{{ $activeJunta->id }}" selected>{{ $activeJunta->name }}</option>
                                        @else
                                            <option value="">Todas las Juntas</option>
                                            @foreach($juntas as $junta)
                                                <option value="{{ $junta->id }}" {{ $activeJuntaId == $junta->id ? 'selected' : '' }}>{{ $junta->name }}</option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">Estado</label>
                                    <select class="form-select" id="filtroEstado" style="border-color: #237eef">
                                        <option value="">Todos</option>
                                        @foreach($estados as $estado)
                                        <option value="{{ $estado->id }}">{{ $estado->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3 d-flex align-items-end gap-2">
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

            <!-- Tabla de Miembros -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h4 class="card-title mb-0">Listado de Miembros</h4>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-vcenter table-hover" id="tablaMiembros">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Ciudadano</th>
                                            <th>Junta</th>
                                            <th>Tipo</th>
                                            <th>Estado</th>
                                            <th>Fecha Vinculación</th>
                                            <th class="text-center">Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody id="bodyMiembros">
                                        <tr>
                                            <td colspan="7" class="text-center">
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

<!-- Modal Crear/Editar Miembro -->
<div class="modal fade" id="modalCrearMiembro" tabindex="-1" aria-labelledby="modalCrearMiembroLabel" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" style="box-shadow: 0 10px 40px rgba(0,0,0,0.3);">
            <div class="modal-header">
                <h5 class="modal-title" id="modalCrearMiembroLabel">
                    <i class="ti ti-user-plus me-2"></i>
                    <span id="tituloModal">Vincular Miembro</span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <form id="formMiembro" enctype="multipart/form-data">
                    <input type="hidden" id="miembroId" name="id">
                    
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label required">Buscar Ciudadano</label>
                            <input type="hidden" id="miembroCiudadano" name="id_ciudadano" required>
                            <div class="row g-2">
                                <div class="col-md-4">
                                    <select class="form-select" id="miembroTipoIdentificacion" style="border-color: #237eef">
                                        <option value="">Tipo de ID...</option>
                                        @foreach($tiposIdentificacion as $tipo)
                                        <option value="{{ $tipo->id }}">{{ $tipo->nombre }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-5">
                                    <input type="text" class="form-control" id="miembroNumeroIdentificacion" placeholder="Número de identificación" style="border-color: #237eef">
                                </div>
                                <div class="col-md-3">
                                    <button type="button" class="btn btn-primary w-100" id="btnBuscarCiudadano">
                                        <i class="ti ti-search me-1"></i>
                                        Buscar
                                    </button>
                                </div>
                            </div>
                            <div id="ciudadanoEncontrado" class="mt-2" style="display: none;">
                                <div class="alert alert-success d-flex align-items-center" role="alert">
                                    <i class="ti ti-check me-2"></i>
                                    <div>
                                        <strong id="ciudadanoNombre"></strong><br>
                                        <small id="ciudadanoInfo"></small>
                                    </div>
                                </div>
                            </div>
                            <div id="ciudadanoNoEncontrado" class="mt-2" style="display: none;">
                                <div class="alert alert-danger" role="alert">
                                    <i class="ti ti-alert-circle me-2"></i>
                                    No se encontró un ciudadano con esa identificación
                                </div>
                            </div>
                            <div class="invalid-feedback">Debe buscar y seleccionar un ciudadano</div>
                        </div>

                        <div class="col-md-6">
                            <label for="miembroJunta" class="form-label required">Junta</label>
                            <select class="form-select" id="miembroJunta" name="id_junta" required style="border-color: #237eef; {{ $isRestricted ? 'background-color: #e9ecef;' : '' }}" {{ $isRestricted ? 'disabled' : '' }}>
                                @if($isRestricted && $activeJunta)
                                    <option value="{{ $activeJunta->id }}" selected>{{ $activeJunta->name }}</option>
                                @else
                                    <option value="">Seleccione...</option>
                                    @foreach($juntas as $junta)
                                    <option value="{{ $junta->id }}">{{ $junta->name }}</option>
                                    @endforeach
                                @endif
                            </select>
                            @if($isRestricted && $activeJunta)
                                <input type="hidden" name="id_junta" value="{{ $activeJunta->id }}">
                            @endif
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="col-md-6">
                            <label for="miembroTipoMiembro" class="form-label required">Tipo de Miembro</label>
                            <select class="form-select" id="miembroTipoMiembro" name="id_tipo_miembro" required style="border-color: #237eef">
                                <option value="">Seleccione...</option>
                                @foreach($tiposMiembro as $tipo)
                                <option value="{{ $tipo->id }}">{{ $tipo->name }}</option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback"></div>
                        </div>

                        <div class="col-md-6">
                            <label for="miembroEstado" class="form-label required">Estado</label>
                            <select class="form-select" id="miembroEstado" name="id_estado" required style="border-color: #237eef">
                                <option value="">Seleccione...</option>
                                @foreach($estados as $estado)
                                <option value="{{ $estado->id }}">{{ $estado->name }}</option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback"></div>
                        </div>


                        <div class="col-md-6">
                            <label for="miembroAnexoCedula" class="form-label">Anexo Cédula (PDF/IMG)</label>
                            <input type="file" class="form-control" id="miembroAnexoCedula" name="anexo_cedula" accept=".pdf,.jpg,.jpeg,.png">
                            <div id="linkAnexoCedula" class="mt-1"></div>
                        </div>

                        <div class="col-md-6">
                            <label for="miembroAnexoFoto" class="form-label">Foto (IMG)</label>
                            <div class="input-group">
                                <input type="file" class="form-control" id="miembroAnexoFoto" name="anexo_foto" accept=".jpg,.jpeg,.png">
                                <button type="button" class="btn btn-outline-primary" id="btnTomarFoto" title="Tomar foto con cámara">
                                    <i class="ti ti-camera"></i> Tomar foto
                                </button>
                            </div>
                            <div id="previewFoto" class="mt-2" style="display:none;">
                                <img id="imgPreviewFoto" src="" alt="Vista previa" class="img-thumbnail" style="max-width:180px;">
                            </div>
                            <div id="linkAnexoFoto" class="mt-1"></div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" id="btnGuardarMiembro">
                    <i class="ti ti-device-floppy me-1"></i>
                    Guardar
                </button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Configuración global
    const API_URL = '/api/v1/miembros';
    const isRestricted = @json($isRestricted);
    const activeJuntaId = @json($activeJuntaId);
    const activeJuntaName = @json($activeJunta ? $activeJunta->name : '');
    let currentPage = 1;
    let currentFilters = {
        junta_id: (isRestricted && activeJuntaId) ? activeJuntaId : ''
    };

    // Función para obtener el token de Sanctum
    function getToken() {
        return localStorage.getItem('sanctum_token') || '';
    }

    document.addEventListener('DOMContentLoaded', function() {
        // Show alert if restricted
        if (isRestricted && activeJuntaId) {
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 5000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            });

            Toast.fire({
                icon: 'info',
                title: 'Contexto Activo',
                text: `Trabajando en: ${activeJuntaName}`
            });
        }

        // Verificar token antes de cargar datos
        if (!getToken()) {
            console.warn('No se encontró token de autenticación');
            // Intentar obtener el token
            fetch('/api/auth/token', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success && data.token) {
                    localStorage.setItem('sanctum_token', data.token);
                    cargarMiembros();
                } else {
                    console.error('No se pudo obtener el token');
                }
            })
            .catch(error => {
                console.error('Error al obtener token:', error);
            });
        } else {
            cargarMiembros();
        }
        
        setupEventListeners();
        prepararCamara();
        
        // Limpiar backdrops cuando se cierre el modal principal
        const modalCrearMiembro = document.getElementById('modalCrearMiembro');
        if (modalCrearMiembro) {
            modalCrearMiembro.addEventListener('hidden.bs.modal', function() {
                // Limpiar cualquier backdrop residual
                setTimeout(function() {
                    document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
                    document.body.classList.remove('modal-open');
                    document.body.style.overflow = '';
                    document.body.style.paddingRight = '';
                }, 100);
            });
        }
    });

    function setupEventListeners() {
        // Tomar foto con cámara
        document.getElementById('btnTomarFoto').addEventListener('click', abrirCamara);
        // Vista previa al seleccionar archivo
        document.getElementById('miembroAnexoFoto').addEventListener('change', function(e) {
            if (e.target.files && e.target.files[0]) {
                const reader = new FileReader();
                reader.onload = function(ev) {
                    document.getElementById('imgPreviewFoto').src = ev.target.result;
                    document.getElementById('previewFoto').style.display = 'block';
                };
                reader.readAsDataURL(e.target.files[0]);
            } else {
                document.getElementById('previewFoto').style.display = 'none';
            }
        });

        // Filtros
        document.getElementById('btnAplicarFiltros').addEventListener('click', () => {
            currentFilters = {
                search: document.getElementById('filtroSearch').value,
                junta_id: document.getElementById('filtroJunta').value,
                estado_id: document.getElementById('filtroEstado').value
            };
            cargarMiembros(1);
        });

        document.getElementById('btnLimpiarFiltros').addEventListener('click', () => {
            document.getElementById('filtroSearch').value = '';
            if (!isRestricted) {
                document.getElementById('filtroJunta').value = '';
            }
            document.getElementById('filtroEstado').value = '';
            currentFilters = {
                junta_id: (isRestricted && activeJuntaId) ? activeJuntaId : ''
            };
            cargarMiembros(1);
        });

        // Guardar
        document.getElementById('btnGuardarMiembro').addEventListener('click', guardarMiembro);
        
        // Buscar ciudadano
        document.getElementById('btnBuscarCiudadano').addEventListener('click', buscarCiudadanoPorIdentificacion);
        
        // Permitir buscar con Enter
        document.getElementById('miembroNumeroIdentificacion').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                buscarCiudadanoPorIdentificacion();
            }
        });
    }

    // Cámara: modal y lógica
    let streamCamara = null;
    
    function prepararCamara() {
        // Crear modal dinámico si no existe
        if (!document.getElementById('modalCamara')) {
            const modalHtml = `
            <div class="modal fade" id="modalCamara" tabindex="-1" aria-labelledby="modalCamaraLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="modalCamaraLabel"><i class="ti ti-camera me-2"></i>Tomar Foto</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                        </div>
                        <div class="modal-body text-center">
                            <video id="videoCamara" width="100%" autoplay playsinline style="border-radius:8px;"></video>
                            <canvas id="canvasFoto" style="display:none;"></canvas>
                            <div class="mt-2">
                                <button type="button" class="btn btn-success" id="btnCapturarFoto"><i class="ti ti-camera"></i> Capturar</button>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        </div>
                    </div>
                </div>
            </div>`;
            document.body.insertAdjacentHTML('beforeend', modalHtml);
        }
        // Evento capturar foto
        document.getElementById('btnCapturarFoto').addEventListener('click', capturarFotoCamara);
    }

    function abrirCamara() {
        // Si el modal no existe, crearlo y esperar a que esté en el DOM
        if (!document.getElementById('modalCamara')) {
            prepararCamara();
        }
        // Mostrar el modal primero
        const modal = new bootstrap.Modal(document.getElementById('modalCamara'));
        modal.show();
        // Esperar a que el DOM del modal esté listo
        setTimeout(function() {
            const video = document.getElementById('videoCamara');
            if (!video) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'No se pudo inicializar la cámara: elemento de video no encontrado',
                    timer: 3000,
                    showConfirmButton: false
                });
                return;
            }
            navigator.mediaDevices.getUserMedia({ video: true })
                .then(function(stream) {
                    streamCamara = stream;
                    video.srcObject = stream;
                })
                .catch(function(err) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error de cámara',
                        text: 'No se pudo acceder a la cámara: ' + err,
                        timer: 3000,
                        showConfirmButton: false
                    });
                });
        }, 300); // 300ms para asegurar que el DOM esté listo
    }

    function capturarFotoCamara() {
        const video = document.getElementById('videoCamara');
        const canvas = document.getElementById('canvasFoto');
        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;
        canvas.getContext('2d').drawImage(video, 0, 0, canvas.width, canvas.height);
        canvas.toBlob(function(blob) {
            // Crear archivo y asignar al input
            const file = new File([blob], 'foto_capturada.jpg', { type: 'image/jpeg' });
            const dataTransfer = new DataTransfer();
            dataTransfer.items.add(file);
            document.getElementById('miembroAnexoFoto').files = dataTransfer.files;
            // Vista previa
            const reader = new FileReader();
            reader.onload = function(ev) {
                document.getElementById('imgPreviewFoto').src = ev.target.result;
                document.getElementById('previewFoto').style.display = 'block';
            };
            reader.readAsDataURL(file);
        }, 'image/jpeg');
        // Cerrar modal y detener cámara
        const modalCamara = bootstrap.Modal.getInstance(document.getElementById('modalCamara'));
        if (modalCamara) {
            modalCamara.hide();
        }
        if (streamCamara) {
            streamCamara.getTracks().forEach(track => track.stop());
            streamCamara = null;
        }
        // Limpiar backdrop manualmente por si acaso
        setTimeout(function() {
            document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
            document.body.classList.remove('modal-open');
            document.body.style.overflow = '';
            document.body.style.paddingRight = '';
        }, 300);
    }

    async function buscarCiudadanoPorIdentificacion() {
        const tipoId = document.getElementById('miembroTipoIdentificacion').value;
        const numeroId = document.getElementById('miembroNumeroIdentificacion').value.trim();
        
        // Ocultar mensajes previos
        document.getElementById('ciudadanoEncontrado').style.display = 'none';
        document.getElementById('ciudadanoNoEncontrado').style.display = 'none';
        document.getElementById('miembroCiudadano').value = '';
        
        if (!numeroId) {
            Swal.fire({
                icon: 'warning',
                title: 'Campo requerido',
                text: 'Por favor ingrese un número de identificación',
                timer: 2000,
                showConfirmButton: false
            });
            return;
        }
        
        try {
            const params = new URLSearchParams({ numero_identificacion: numeroId });
            if (tipoId) params.append('id_tipo_identificacion', tipoId);
            
            const response = await fetch(`/api/v1/ciudadanos/buscar-por-identificacion?${params}`, {
                headers: {
                    'Accept': 'application/json',
                    'Authorization': 'Bearer ' + getToken()
                }
            });
            
            const data = await response.json();
            
            if (data.success && data.data) {
                const ciudadano = data.data;
                    document.getElementById('miembroCiudadano').value = ciudadano.id;
                    document.getElementById('ciudadanoNombre').textContent = ciudadano.nombre_completo || '';
                    document.getElementById('ciudadanoInfo').textContent = `ID: ${ciudadano.numero_identificacion} - ${ciudadano.tipo_identificacion || ''}`;
                    document.getElementById('ciudadanoEncontrado').style.display = 'block';
            } else {
                document.getElementById('ciudadanoNoEncontrado').style.display = 'block';
            }
        } catch (error) {
            console.error('Error al buscar ciudadano:', error);
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Error al buscar el ciudadano',
                timer: 2500,
                showConfirmButton: false
            });
        }
    }

    function cargarMiembros(page = 1) {
        currentPage = page;
        const tbody = document.getElementById('bodyMiembros');
        tbody.innerHTML = `<tr><td colspan="7" class="text-center"><div class="spinner-border text-primary" role="status"></div></td></tr>`;

        const params = new URLSearchParams({
            page: page,
            ...currentFilters
        });

        fetch(`${API_URL}?${params}`, {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'Authorization': 'Bearer ' + getToken()
            }
        })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok: ' + response.statusText);
                }
                return response.json();
            })
            .then(data => {
                renderTabla(data.data.data); // Accessing data.data because of pagination
                renderPaginacion(data.data, data.data); // Passing meta and links which are inside data.data in standard Laravel pagination resource
            })
            .catch(error => {
                console.error('Error:', error);
                tbody.innerHTML = `<tr><td colspan="7" class="text-center text-danger">Error al cargar los datos: ${error.message}</td></tr>`;
            });
    }

    function renderTabla(miembros) {
        const tbody = document.getElementById('bodyMiembros');
        tbody.innerHTML = '';

        if (!miembros || miembros.length === 0) {
            tbody.innerHTML = `<tr><td colspan="7" class="text-center">No se encontraron registros</td></tr>`;
            return;
        }

        miembros.forEach(miembro => {
            const tr = document.createElement('tr');
            const ciudadano = miembro.ciudadano;
            let nombreCompleto = 'N/A';
            let identificacion = 'N/A';
            if (ciudadano) {
                nombreCompleto = `${ciudadano['1er_nombre'] || ''} ${ciudadano['2do_nombre'] || ''} ${ciudadano['1er_apellido'] || ''} ${ciudadano['2do_apellido'] || ''}`.replace(/\s+/g, ' ').trim();
                identificacion = ciudadano.numero_identificacion || 'N/A';
            }
            // Color del borde izquierdo según estado
            const estadoColor = miembro.estado?.id === 1 ? '#2fb344' : '#d63939'; // Activo verde, Inactivo rojo (ejemplo)
            // Avatar foto
            const fotoUrl = miembro.anexo_foto ? `/storage/${miembro.anexo_foto}` : '/images/default-avatar.png';
            const avatarHtml = miembro.anexo_foto 
                ? `<img src="${fotoUrl}" alt="${nombreCompleto}" class="avatar avatar-sm rounded-circle" style="cursor: pointer; object-fit: cover;" onclick="ampliarFoto('${fotoUrl}', '${nombreCompleto}')">`
                : `<span class="avatar avatar-sm rounded-circle" style="background-color: #e9ecef;"><i class="ti ti-user text-muted"></i></span>`;
            
            tr.innerHTML = `
                <td style="border-left-color: ${estadoColor}">${miembro.id}</td>
                <td>
                    <div class="d-flex align-items-center gap-2">
                        ${avatarHtml}
                        <div class="d-flex flex-column">
                            <span class="fw-bold">${nombreCompleto}</span>
                            <span class="text-muted small">${identificacion}</span>
                        </div>
                    </div>
                </td>
                <td>${miembro.junta?.name || 'N/A'}</td>
                <td><span class="badge bg-primary-lt">${miembro.tipo_miembro?.name || 'N/A'}</span></td>
                <td>
                    <span class="badge bg-${miembro.estado?.id === 1 ? 'success' : 'secondary'} text-white">
                        ${miembro.estado?.name || miembro.estado?.nombre || 'N/A'}
                    </span>
                </td>
                <td>${new Date(miembro.created_at).toLocaleDateString()}</td>
                <td class="text-center">
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-sm btn-outline-info" onclick="verDetalleMiembro(${miembro.id})" title="Ver Detalles" data-bs-toggle="tooltip" data-bs-placement="top">
                            <i class="ti ti-eye"></i>
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="editarMiembro(${miembro.id})" title="Editar" data-bs-toggle="tooltip" data-bs-placement="top">
                            <i class="ti ti-edit"></i>
                        </button>
                        @can('miembro_crear_credencial')
                        <a href="/miembros/${miembro.id}/credencial" class="btn btn-sm btn-outline-success" title="Descargar Credencial" data-bs-toggle="tooltip" data-bs-placement="top" target="_blank">
                            <i class="ti ti-id-badge-2"></i>
                        </a>
                        @endcan
                        <button type="button" class="btn btn-sm btn-outline-danger" onclick="eliminarMiembro(${miembro.id})" title="Eliminar" data-bs-toggle="tooltip" data-bs-placement="top">
                            <i class="ti ti-trash"></i>
                        </button>
                    </div>
                </td>
            `;
            tbody.appendChild(tr);
        });
    }

    function renderPaginacion(meta, links) {
        const paginacion = document.getElementById('paginacion');
        const info = document.getElementById('infoPaginacion');
        
        if (!meta || !meta.total) {
             info.innerHTML = 'No hay registros';
             paginacion.innerHTML = '';
             return;
        }

        info.innerHTML = `Mostrando ${meta.from} a ${meta.to} de ${meta.total} registros`;
        
        let html = '';
        
        // Anterior
        html += `<li class="page-item ${!meta.prev_page_url ? 'disabled' : ''}">
            <a class="page-link" href="#" onclick="event.preventDefault(); cargarMiembros(${meta.current_page - 1})">Anterior</a>
        </li>`;

        // Páginas (simplificado)
        for (let i = 1; i <= meta.last_page; i++) {
            if (i === 1 || i === meta.last_page || (i >= meta.current_page - 2 && i <= meta.current_page + 2)) {
                html += `<li class="page-item ${i === meta.current_page ? 'active' : ''}">
                    <a class="page-link" href="#" onclick="event.preventDefault(); cargarMiembros(${i})">${i}</a>
                </li>`;
            } else if (i === meta.current_page - 3 || i === meta.current_page + 3) {
                html += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
            }
        }

        // Siguiente
        html += `<li class="page-item ${!meta.next_page_url ? 'disabled' : ''}">
            <a class="page-link" href="#" onclick="event.preventDefault(); cargarMiembros(${meta.current_page + 1})">Siguiente</a>
        </li>`;

        paginacion.innerHTML = html;
    }

    function verDetalleMiembro(id) {
        fetch(`${API_URL}/${id}`, {
            headers: {
                'Accept': 'application/json',
                'Authorization': 'Bearer ' + getToken()
            }
        })
        .then(response => response.json())
        .then(data => {
            const miembro = data.data;
            const ciudadano = miembro.ciudadano;
            const nombreCompleto = ciudadano ? `${ciudadano['1er_nombre'] || ''} ${ciudadano['2do_nombre'] || ''} ${ciudadano['1er_apellido'] || ''} ${ciudadano['2do_apellido'] || ''}`.replace(/\s+/g, ' ').trim() : 'N/A';
            const identificacion = ciudadano?.numero_identificacion || 'N/A';
            const fotoUrl = miembro.anexo_foto ? `/storage/${miembro.anexo_foto}` : null;
            const cedulaUrl = miembro.anexo_cedula ? `/storage/${miembro.anexo_cedula}` : null;
            
            let htmlContent = `
                <div class="row">
                    <div class="col-md-4 text-center mb-3">
                        ${fotoUrl ? `<img src="${fotoUrl}" alt="${nombreCompleto}" class="img-thumbnail rounded" style="max-width: 200px; cursor: pointer;" onclick="ampliarFoto('${fotoUrl}', '${nombreCompleto}')" />` : '<div class="avatar avatar-xl rounded" style="background-color: #e9ecef; width: 200px; height: 200px; display: flex; align-items: center; justify-content: center; margin: 0 auto;"><i class="ti ti-user" style="font-size: 80px; color: #6c757d;"></i></div>'}
                    </div>
                    <div class="col-md-8">
                        <table class="table table-sm">
                            <tr><th class="text-muted" style="width: 40%;">ID:</th><td>${miembro.id}</td></tr>
                            <tr><th class="text-muted">Ciudadano:</th><td class="fw-bold">${nombreCompleto}</td></tr>
                            <tr><th class="text-muted">Identificación:</th><td>${identificacion}</td></tr>
                            <tr><th class="text-muted">Junta:</th><td>${miembro.junta?.name || 'N/A'}</td></tr>
                            <tr><th class="text-muted">Tipo de Miembro:</th><td><span class="badge bg-primary-lt">${miembro.tipo_miembro?.name || 'N/A'}</span></td></tr>
                            <tr><th class="text-muted">Estado:</th><td><span class="badge bg-${miembro.estado?.id === 1 ? 'success' : 'secondary'} text-white">${miembro.estado?.name || miembro.estado?.nombre || 'N/A'}</span></td></tr>
                            <tr><th class="text-muted">Fecha Vinculación:</th><td>${new Date(miembro.created_at).toLocaleDateString()}</td></tr>
                            ${cedulaUrl ? `<tr><th class="text-muted">Cédula:</th><td><a href="${cedulaUrl}" target="_blank" class="btn btn-sm btn-outline-primary"><i class="ti ti-file me-1"></i>Ver Documento</a></td></tr>` : ''}
                        </table>
                    </div>
                </div>
            `;
            
            Swal.fire({
                title: '<i class="ti ti-user-circle me-2"></i>Detalles del Miembro',
                html: htmlContent,
                width: '700px',
                showCloseButton: true,
                showConfirmButton: false,
                customClass: {
                    container: 'swal-detalle-miembro'
                }
            });
        })
        .catch(error => {
            console.error('Error al cargar detalles:', error);
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'No se pudieron cargar los detalles del miembro',
                timer: 2500,
                showConfirmButton: false
            });
        });
    }

    function resetForm() {
        document.getElementById('formMiembro').reset();
        document.getElementById('miembroId').value = '';
        document.getElementById('miembroCiudadano').value = '';
        
        // Restore restricted junta if needed
        if (isRestricted && activeJuntaId) {
            const juntaSelect = document.getElementById('miembroJunta');
            if(juntaSelect) juntaSelect.value = activeJuntaId;
        }

        document.getElementById('miembroTipoIdentificacion').value = '';
        document.getElementById('miembroNumeroIdentificacion').value = '';
        document.getElementById('tituloModal').textContent = 'Vincular Miembro';
        document.getElementById('linkAnexoCedula').innerHTML = '';
        document.getElementById('linkAnexoFoto').innerHTML = '';
        document.getElementById('ciudadanoEncontrado').style.display = 'none';
        document.getElementById('ciudadanoNoEncontrado').style.display = 'none';
        document.getElementById('previewFoto').style.display = 'none';
        document.getElementById('imgPreviewFoto').src = '';
        // Limpiar cualquier backdrop residual
        document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
        document.body.classList.remove('modal-open');
        document.body.style.overflow = '';
        document.body.style.paddingRight = '';
    }

    function editarMiembro(id) {
        fetch(`${API_URL}/${id}`, {
            headers: {
                'Accept': 'application/json',
                'Authorization': 'Bearer ' + getToken()
            }
        })
        .then(response => response.json())
        .then(data => {
            const miembro = data.data;
            document.getElementById('miembroId').value = miembro.id;
            document.getElementById('miembroJunta').value = miembro.id_junta;
            // Tipo de miembro
            if (miembro.id_tipo_miembro) {
                document.getElementById('miembroTipoMiembro').value = miembro.id_tipo_miembro;
            } else if (miembro.tipo_miembro && miembro.tipo_miembro.id) {
                document.getElementById('miembroTipoMiembro').value = miembro.tipo_miembro.id;
            } else {
                document.getElementById('miembroTipoMiembro').value = '';
            }
            // Estado: usar id_estado si existe, si no usar miembro.estado.id
            if (miembro.id_estado) {
                document.getElementById('miembroEstado').value = miembro.id_estado;
            } else if (miembro.estado && miembro.estado.id) {
                document.getElementById('miembroEstado').value = miembro.estado.id;
            } else {
                document.getElementById('miembroEstado').value = '';
            }
            // Observaciones: solo si existe en el modelo
            if ('observaciones' in miembro) {
                document.getElementById('miembroObservaciones').value = miembro.observaciones || '';
            } else if (document.getElementById('miembroObservaciones')) {
                document.getElementById('miembroObservaciones').value = '';
            }
            // Mostrar información del ciudadano
            if (miembro.ciudadano) {
                document.getElementById('miembroCiudadano').value = miembro.ciudadano.id;
                document.getElementById('miembroTipoIdentificacion').value = miembro.ciudadano.tipo_identificacion_id || '';
                document.getElementById('miembroNumeroIdentificacion').value = miembro.ciudadano.numero_identificacion || '';
                const nombreCompleto = `${miembro.ciudadano['1er_nombre'] || ''} ${miembro.ciudadano['2do_nombre'] || ''} ${miembro.ciudadano['1er_apellido'] || ''} ${miembro.ciudadano['2do_apellido'] || ''}`.replace(/\s+/g, ' ').trim();
                document.getElementById('ciudadanoNombre').textContent = nombreCompleto;
                document.getElementById('ciudadanoInfo').textContent = `ID: ${miembro.ciudadano.numero_identificacion} - ${miembro.ciudadano.tipo_identificacion_id || ''}`;
                document.getElementById('ciudadanoEncontrado').style.display = 'block';
            } else {
                document.getElementById('ciudadanoNombre').textContent = '';
                document.getElementById('ciudadanoInfo').textContent = '';
                document.getElementById('ciudadanoEncontrado').style.display = 'none';
            }
            // Mostrar enlaces a archivos
            const linkCedula = document.getElementById('linkAnexoCedula');
            if (miembro.anexo_cedula) {
                linkCedula.innerHTML = `<a href="/storage/${miembro.anexo_cedula}" target="_blank" class="text-primary"><i class="ti ti-file me-1"></i>Ver Cédula Actual</a>`;
            } else {
                linkCedula.innerHTML = '';
            }
            const linkFoto = document.getElementById('linkAnexoFoto');
            if (miembro.anexo_foto) {
                linkFoto.innerHTML = `<a href="/storage/${miembro.anexo_foto}" target="_blank" class="text-primary"><i class="ti ti-photo me-1"></i>Ver Foto Actual</a>`;
            } else {
                linkFoto.innerHTML = '';
            }
            document.getElementById('tituloModal').textContent = 'Editar Miembro';
            new bootstrap.Modal(document.getElementById('modalCrearMiembro')).show();
        });
    }

    // Permiso para credenciales
    const canCreateCredential = @json(Auth::user()->can('miembro_crear_credencial'));

    function guardarMiembro() {
        const form = document.getElementById('formMiembro');
        const formData = new FormData(form);
        const id = document.getElementById('miembroId').value;
        const method = id ? 'POST' : 'POST'; // Laravel method spoofing for PUT with files
        
        if (id) {
            formData.append('_method', 'PUT');
        }

        // Validar campos requeridos básicos
        const idCiudadano = document.getElementById('miembroCiudadano').value;
        if (!idCiudadano) {
            Swal.fire({
                icon: 'warning',
                title: 'Ciudadano requerido',
                text: 'Por favor busque y seleccione un ciudadano',
                timer: 2500,
                showConfirmButton: false
            });
            return;
        }
        if (!formData.get('id_junta') || !formData.get('id_tipo_miembro') || !formData.get('id_estado')) {
            Swal.fire({
                icon: 'warning',
                title: 'Campos requeridos',
                text: 'Por favor complete los campos obligatorios (Junta, Tipo de Miembro y Estado)',
                timer: 2500,
                showConfirmButton: false
            });
            return;
        }

        const url = id ? `${API_URL}/${id}` : API_URL;

        fetch(url, {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
                'Authorization': 'Bearer ' + getToken()
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                bootstrap.Modal.getInstance(document.getElementById('modalCrearMiembro')).hide();
                resetForm();
                cargarMiembros(currentPage);
                
                let swalConfig = {
                    icon: 'success',
                    title: '¡Éxito!',
                    text: id ? 'Miembro actualizado correctamente' : 'Miembro vinculado correctamente',
                    showConfirmButton: false,
                    timer: 2000
                };

                if (canCreateCredential) {
                    swalConfig = {
                        icon: 'success',
                        title: '¡Éxito!',
                        text: id ? 'Miembro actualizado correctamente' : 'Miembro vinculado correctamente',
                        showConfirmButton: true,
                        confirmButtonText: '<i class="ti ti-id-badge-2 me-1"></i>Descargar Credencial',
                        showCancelButton: true,
                        cancelButtonText: 'Cerrar',
                        cancelButtonColor: '#6c757d'
                    };
                }

                Swal.fire(swalConfig).then((result) => {
                    if (result.isConfirmed && canCreateCredential) {
                        if (data.data && data.data.id) {
                            window.open(`/miembros/${data.data.id}/credencial`, '_blank');
                        }
                    }
                });
            } else {
                // Interpretar errores técnicos y mostrar mensajes amigables
                let mensajeError = 'Ocurrió un error al guardar';
                let tituloError = 'No se pudo guardar';
                
                if (data.message) {
                    const msg = data.message.toLowerCase();
                    
                    // Error de duplicado - ciudadano ya vinculado a la junta
                    if (msg.includes('duplicate') || msg.includes('duplicado') || msg.includes('integrity constraint') || msg.includes('1062')) {
                        tituloError = 'Ciudadano ya vinculado';
                        mensajeError = 'Este ciudadano ya está registrado como miembro de esta junta';
                    }
                    // Error de clave foránea
                    else if (msg.includes('foreign key') || msg.includes('1452')) {
                        tituloError = 'Datos inválidos';
                        mensajeError = 'Los datos seleccionados no son válidos. Verifique junta y estado';
                    }
                    // Error de validación de Laravel
                    else if (msg.includes('validation') || msg.includes('validación') || data.errors) {
                        tituloError = 'Datos incompletos';
                        if (data.errors) {
                            // Mostrar primer error de validación
                            const primerError = Object.values(data.errors)[0];
                            mensajeError = Array.isArray(primerError) ? primerError[0] : primerError;
                        } else {
                            mensajeError = data.message;
                        }
                    }
                    // Otros errores SQL
                    else if (msg.includes('sql') || msg.includes('query') || msg.includes('database') || msg.includes('connection')) {
                        tituloError = 'Error de base de datos';
                        mensajeError = 'Error al procesar la información. Contacte al administrador del sistema';
                    }
                    // Si el mensaje es corto y legible, mostrarlo directamente
                    else if (data.message.length < 150 && !msg.includes('syntax') && !msg.includes('exception')) {
                        mensajeError = data.message;
                    }
                }
                
                Swal.fire({
                    icon: 'error',
                    title: tituloError,
                    text: mensajeError,
                    timer: 4000,
                    showConfirmButton: false
                });
            }
        })
        .catch(error => {
            console.error('Error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Error de conexión',
                text: 'No se pudo conectar con el servidor. Verifique su conexión a internet',
                timer: 3000,
                showConfirmButton: false
            });
        });
    }

    function ampliarFoto(url, nombre) {
        Swal.fire({
            title: nombre,
            imageUrl: url,
            imageAlt: nombre,
            imageWidth: 400,
            imageHeight: 400,
            showConfirmButton: false,
            showCloseButton: true,
            customClass: {
                image: 'rounded'
            }
        });
    }

    function eliminarMiembro(id) {
        Swal.fire({
            title: '¿Está seguro?',
            text: '¿Desea eliminar este miembro?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d63939',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch(`${API_URL}/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                        'Authorization': 'Bearer ' + getToken()
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        cargarMiembros(currentPage);
                        Swal.fire({
                            icon: 'success',
                            title: 'Eliminado',
                            text: 'El miembro ha sido eliminado',
                            timer: 2000,
                            showConfirmButton: false
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Error al eliminar',
                            timer: 2500,
                            showConfirmButton: false
                        });
                    }
                });
            }
        });
    }

    /**
     * Exportar miembros en el formato seleccionado
     */
    function exportarMiembros(formato) {
        // Validar formato
        if (!['excel', 'csv', 'pdf'].includes(formato)) {
            Swal.fire({
                icon: 'error',
                title: 'Formato inválido',
                text: 'El formato de exportación no es válido',
                timer: 2500,
                showConfirmButton: false
            });
            return;
        }

        // Mostrar loading
        Swal.fire({
            title: 'Generando exportación',
            html: 'Por favor espere...',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        // Construir URL con filtros actuales
        const params = new URLSearchParams({
            formato: formato,
            ...currentFilters
        });

        // Descargar archivo
        fetch(`/api/v1/miembros/exportar?${params}`, {
            method: 'GET',
            headers: {
                'Accept': 'application/json, application/pdf, application/vnd.ms-excel, text/csv',
                'Authorization': 'Bearer ' + getToken()
            }
        })
        .then(response => {
            if (!response.ok) {
                return response.json().then(err => {
                    throw new Error(err.message || 'Error al exportar');
                });
            }
            return response.blob();
        })
        .then(blob => {
            // Crear URL del blob y descargarlo
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            
            // Determinar extensión del archivo
            let extension = 'xlsx';
            if (formato === 'csv') extension = 'csv';
            else if (formato === 'pdf') extension = 'pdf';
            
            a.download = `miembros_${new Date().toISOString().split('T')[0]}.${extension}`;
            document.body.appendChild(a);
            a.click();
            window.URL.revokeObjectURL(url);
            document.body.removeChild(a);
            
            // Cerrar loading y mostrar éxito
            Swal.fire({
                icon: 'success',
                title: 'Exportación exitosa',
                text: `Archivo ${formato.toUpperCase()} descargado correctamente`,
                timer: 2000,
                showConfirmButton: false
            });
        })
        .catch(error => {
            console.error('Error al exportar:', error);
            Swal.fire({
                icon: 'error',
                title: 'Error de exportación',
                text: error.message || 'No se pudo generar el archivo de exportación',
                timer: 3500,
                showConfirmButton: false
            });
        });
    }
</script>
@endpush
@endsection