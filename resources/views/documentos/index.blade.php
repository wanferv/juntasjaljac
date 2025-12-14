@extends('layouts.tabler')

@section('title', 'Gestión de Documentos Seguros')

@push('styles')
<style>
.timeline {
    position: relative;
    padding-left: 30px;
}
.timeline::before {
    content: '';
    position: absolute;
    left: 10px;
    top: 0;
    bottom: 0;
    width: 2px;
    background: #e9ecef;
}
.timeline-event {
    position: relative;
    margin-bottom: 20px;
}
.timeline-event-icon {
    position: absolute;
    left: -25px;
    top: 5px;
    width: 32px;
    height: 32px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 16px;
    z-index: 1;
}
.timeline-event-card {
    margin-left: 20px;
}
/* Estilos adaptados desde la vista de juntas para uniformidad */
#tablaDocumentos {
    border-collapse: separate;
    border-spacing: 0 10px;
}
#tablaDocumentos thead th {
    border-bottom: none;
    text-transform: uppercase;
    font-size: 0.75rem;
    font-weight: 600;
    color: #6c757d;
    background: transparent;
    padding-bottom: 0.5rem;
}
#tablaDocumentos tbody tr {
    background-color: #fff;
    box-shadow: 0 2px 8px rgba(0,0,0,0.07);
    transition: box-shadow 0.2s;
}
#tablaDocumentos tbody tr:hover {
    box-shadow: 0 5px 16px rgba(0,0,0,0.13);
}
#tablaDocumentos tbody td {
    background-color: transparent;
    border: none;
    padding-top: 0.85rem;
    padding-bottom: 0.85rem;
    vertical-align: middle;
    font-size: 0.85rem;
}
#tablaDocumentos tbody td:first-child {
    border-left: 5px solid transparent;
    border-top-left-radius: 6px;
    border-bottom-left-radius: 6px;
    padding-left: 1rem;
}
#tablaDocumentos tbody td:last-child {
    border-top-right-radius: 6px;
    border-bottom-right-radius: 6px;
    padding-right: 1rem;
}
</style>
@endpush

@section('content')
@php
    $activeJuntaId = session('active_junta_id');
    $activeJunta = $activeJuntaId ? $juntas->firstWhere('id', $activeJuntaId) : null;
    $isRestricted = false;
    
    // Permisos de usuario
    $canCreate = Auth::user()->can('documentos.crear');
    $canEdit = Auth::user()->can('documentos.editar');
    $canSign = Auth::user()->can('documentos.firmar');
    $canViewAnexos = Auth::user()->can('documentos.veranexos');
    $canNewVersion = Auth::user()->can('documentos.nuevaversion');
    
    if ($activeJunta) {
        // Construct permission name: menu_juntas_1.view_all or menu_juntas_2.view_all
        $permission = 'menu_juntas_' . $activeJunta->id_tipo_junta . '.view_all';
        
        // Check if user has global view permission
        if (!Auth::user()->can($permission)) {
            // If not, check if they have specific access via gj_ju_acceso_ajuntas
            $hasAccess = \App\Models\AccesoJunta::where('id_user', Auth::id())
                ->where('id_junta', $activeJuntaId)
                ->where(function($q) {
                    $q->whereNull('expires_at')
                      ->orWhere('expires_at', '>', now());
                })
                ->exists();
                
            // If they have specific access, they are restricted to THAT junta (cannot see others)
            // So $isRestricted remains true (meaning "restricted to the active junta")
            // If they don't have access, they shouldn't be here, but let's assume middleware handles that.
            $isRestricted = true;
        } else {
            // User has view_all permission, so they are NOT restricted
            $isRestricted = false;
        }
    }
@endphp
<div class="page-wrapper">
    <div class="page-body">
        <div class="container-xl">
            <div class="row mb-3">
                <div class="col-12 d-flex justify-content-between align-items-center">
                    <div>
                        <div class="d-flex align-items-center gap-3">
                            <div>
                                <h2 class="page-title mb-1">Documentos Seguros (Blockchain)</h2>
                                <div class="text-muted mt-1">Gestión de documentos con inmutabilidad garantizada</div>
                            </div>
                            @if(session('active_junta_id'))
                            <div class="alert alert-info mb-0 d-flex align-items-center" style="padding: 0.75rem 1rem;">
                                <i class="ti ti-circle-check me-2"></i>
                                <div>
                                    <strong>Junta Activa:</strong>
                                    <span class="ms-1">{{ session('active_junta_name') }}</span>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                    @can('documentos.crear')
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCrearDocumento">
                        <i class="ti ti-plus me-2"></i> Nuevo Documento
                    </button>
                    @endcan
                </div>
            </div>

            <!-- Filtros -->
            <div class="card mb-3">
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Buscar</label>
                            <input type="text" class="form-control" id="filtroSearch" placeholder="Nombre del documento...">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Junta</label>
                            <select class="form-select" id="filtroJunta" style="{{ $isRestricted ? 'background-color: #e9ecef;' : '' }}" {{ $isRestricted ? 'disabled' : '' }}>
                                @if($isRestricted && $activeJunta)
                                    <option value="{{ $activeJunta->id }}" selected>{{ $activeJunta->name }}</option>
                                @else
                                    <option value="">Todas las Juntas</option>
                                    @foreach($juntas as $junta)
                                        <option value="{{ $junta->id }}">{{ $junta->name }}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Tipo</label>
                            <select class="form-select" id="filtroTipo">
                                <option value="">Todos</option>
                                @foreach($tiposDocumento as $tipo)
                                    <option value="{{ $tipo->id }}">{{ $tipo->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Estado</label>
                            <select class="form-select" id="filtroEstado">
                                <option value="">Todos</option>
                                <option value="1">Válido</option>
                                <option value="2">Descontinuado</option>
                                <option value="3">Pendiente Aprobación</option>
                                <option value="4">Aprobado</option>
                                <option value="5">Rechazado</option>
                                <option value="6">Vencido</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Desde</label>
                            <input type="date" class="form-control" id="filtroFechaInicio">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Hasta</label>
                            <input type="date" class="form-control" id="filtroFechaFin">
                        </div>
                        <div class="col-md-6 d-flex align-items-end justify-content-end">
                            <button class="btn btn-secondary me-2" onclick="limpiarFiltros()">
                                <i class="ti ti-eraser me-2"></i> Limpiar
                            </button>
                            <button class="btn btn-primary" onclick="cargarDocumentos()">
                                <i class="ti ti-search me-2"></i> Buscar
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabla -->
            <div class="card">
                <div class="table-responsive">
                    <table class="table table-vcenter card-table" id="tablaDocumentos">
                        <thead>
                            <tr>
                                <th>Nombre</th>
                                <th>Tipo</th>
                                <th>Junta</th>
                                <th>Versión</th>
                                <th>Hash (SHA-256)</th>
                                <th>Fecha</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody id="bodyDocumentos">
                            <!-- Cargado vía JS -->
                        </tbody>
                    </table>
                </div>
                <div class="card-footer d-flex align-items-center">
                    <p class="m-0 text-muted" id="paginationInfo">Mostrando <span>0</span> a <span>0</span> de <span>0</span> entradas</p>
                    <ul class="pagination m-0 ms-auto" id="paginationControls">
                        <!-- Controles de paginación generados por JS -->
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Detalle Documento con Contratos -->
<div class="modal fade" id="modalDetalleDocumento" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="ti ti-file-info me-2"></i> Detalle del Documento
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="detalleDocumentoContent">
                    <!-- Cargado dinámicamente -->
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Firmar Documento -->
<div class="modal fade" id="modalFirmarDocumento" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="ti ti-signature me-2"></i> Firmar Documento Digitalmente
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted">Al firmar este documento, confirmas que has revisado su contenido y lo apruebas.</p>
                <div class="mb-3">
                    <label class="form-label">Comentario (Opcional)</label>
                    <textarea class="form-control" id="firmaComentario" rows="3" placeholder="Agregar comentario sobre la firma..."></textarea>
                </div>
                <div class="alert alert-info">
                    <i class="ti ti-info-circle me-2"></i>
                    <strong>Nota:</strong> La firma digital es inmutable y quedará registrada en el blockchain.
                </div>
                <input type="hidden" id="firmaDocumentoId">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-link link-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="confirmarFirma()">
                    <i class="ti ti-signature me-2"></i> Firmar Documento
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Crear Documento -->
<div class="modal fade" id="modalCrearDocumento" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Registrar Nuevo Documento</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="formDocumento">
                    <div class="mb-3">
                        <label class="form-label required">Nombre del Documento</label>
                        <input type="text" class="form-control" name="name" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">Tipo de Documento</label>
                            <select class="form-select" name="id_tipo_documento" required>
                                <option value="">Seleccione...</option>
                                @foreach($tiposDocumento as $tipo)
                                    <option value="{{ $tipo->id }}">{{ $tipo->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">Junta</label>
                            <select class="form-select" name="id_junta" id="modalJuntaSelect" required style="{{ $isRestricted ? 'background-color: #e9ecef; pointer-events: none;' : '' }}" {{ $isRestricted ? 'readonly' : '' }}>
                                @if($isRestricted && $activeJunta)
                                    <option value="{{ $activeJunta->id }}" selected>{{ $activeJunta->name }}</option>
                                @else
                                    <option value="">Seleccione...</option>
                                    @foreach($juntas as $junta)
                                        <option value="{{ $junta->id }}">{{ $junta->name }}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                    </div>

                    <!-- Drag and Drop Area -->
                    <div class="mb-3">
                        <label class="form-label required">Archivo del Documento</label>
                        <div id="drop-area" class="border border-2 border-dashed rounded p-5 text-center" style="cursor: pointer; background-color: #f8f9fa;">
                            <i class="ti ti-cloud-upload fs-1 text-muted mb-2"></i>
                            <p class="mb-1">Arrastra y suelta el archivo aquí o haz clic para seleccionar</p>
                            <small class="text-muted">PDF, DOC, DOCX, JPG, PNG (Max 10MB)</small>
                            <input type="file" id="fileInput" name="file" class="d-none" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                            <div id="file-preview" class="mt-3 d-none">
                                <div class="alert alert-success d-flex align-items-center">
                                    <i class="ti ti-file-check me-2 fs-2"></i>
                                    <div class="text-truncate" style="max-width: 300px;" id="filename-display"></div>
                                    <button type="button" class="btn-close ms-auto" id="btn-remove-file"></button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-link link-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary ms-auto" id="btnGuardarDocumento">
                    <i class="ti ti-shield-check me-2"></i> Registrar y Asegurar
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Cambiar Estado -->
<div class="modal fade" id="modalCambiarEstado" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Cambiar Estado del Documento</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="formCambiarEstado">
                    <input type="hidden" id="estadoDocumentoId">
                    <div class="mb-3">
                        <label class="form-label">Nuevo Estado</label>
                        <select class="form-select" id="selectNuevoEstado" required>
                            <option value="1">Válido</option>
                            <option value="2">Descontinuado</option>
                            <option value="3">Pendiente Aprobación</option>
                            <option value="4">Aprobado</option>
                            <option value="5">Rechazado</option>
                            <option value="6">Vencido</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-link link-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="confirmarCambioEstado()">
                    Guardar Cambios
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Nueva Versión -->
<div class="modal fade" id="modalNuevaVersion" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Subir Nueva Versión</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-warning">
                    <i class="ti ti-alert-triangle me-2"></i>
                    Al subir una nueva versión, el documento actual pasará a estado <strong>Descontinuado</strong>.
                </div>
                <form id="formNuevaVersion">
                    <input type="hidden" id="versionDocumentoId">
                    <div class="mb-3">
                        <label class="form-label">Nombre (Opcional)</label>
                        <input type="text" class="form-control" id="versionNombre" placeholder="Dejar en blanco para mantener el mismo nombre">
                    </div>
                    <div class="mb-3">
                        <label class="form-label required">Nuevo Archivo</label>
                        <input type="file" class="form-control" id="versionFile" required accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-link link-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="confirmarNuevaVersion()">
                    Subir Versión
                </button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    const API_URL = '/api/v1/documentos';
    const isRestricted = @json($isRestricted);
    const activeJuntaId = @json($activeJuntaId);
    const userPermissions = {
        canEdit: @json($canEdit),
        canSign: @json($canSign),
        canViewAnexos: @json($canViewAnexos),
        canNewVersion: @json($canNewVersion)
    };
    let selectedFile = null;
    let currentPage = 1;

    document.addEventListener('DOMContentLoaded', function() {
        // Set initial filter if restricted
        if (isRestricted && activeJuntaId) {
            const filtroJunta = document.getElementById('filtroJunta');
            if (filtroJunta) filtroJunta.value = activeJuntaId;
        }

        // Add event listeners for filters
        const filtroSearch = document.getElementById('filtroSearch');
        if (filtroSearch) {
            filtroSearch.addEventListener('keyup', function(e) {
                if (e.key === 'Enter') cargarDocumentos(1);
            });
        }

        const filtroJunta = document.getElementById('filtroJunta');
        if (filtroJunta) {
            filtroJunta.addEventListener('change', function() {
                cargarDocumentos(1);
            });
        }

        ['filtroTipo', 'filtroEstado'].forEach(id => {
            const el = document.getElementById(id);
            if (el) {
                el.addEventListener('change', () => cargarDocumentos(1));
            }
        });

        cargarDocumentos(1);
        setupDragAndDrop();
        
        document.getElementById('btnGuardarDocumento').addEventListener('click', guardarDocumento);
        
        // Reset form handler to restore restricted junta
        const modal = document.getElementById('modalCrearDocumento');
        modal.addEventListener('hidden.bs.modal', function () {
            document.getElementById('formDocumento').reset();
            document.getElementById('btn-remove-file').click();
            if (isRestricted && activeJuntaId) {
                const modalSelect = document.getElementById('modalJuntaSelect');
                if (modalSelect) modalSelect.value = activeJuntaId;
            }
        });
    });

    function setupDragAndDrop() {
        const dropArea = document.getElementById('drop-area');
        const fileInput = document.getElementById('fileInput');
        const filePreview = document.getElementById('file-preview');
        const filenameDisplay = document.getElementById('filename-display');
        const btnRemoveFile = document.getElementById('btn-remove-file');

        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            dropArea.addEventListener(eventName, preventDefaults, false);
        });

        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }

        ['dragenter', 'dragover'].forEach(eventName => {
            dropArea.addEventListener(eventName, () => dropArea.classList.add('bg-light-primary'), false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            dropArea.addEventListener(eventName, () => dropArea.classList.remove('bg-light-primary'), false);
        });

        dropArea.addEventListener('drop', handleDrop, false);
        dropArea.addEventListener('click', () => fileInput.click());
        
        fileInput.addEventListener('change', function() {
            handleFiles(this.files);
        });

        function handleDrop(e) {
            const dt = e.dataTransfer;
            const files = dt.files;
            handleFiles(files);
        }

        function handleFiles(files) {
            if (files.length > 0) {
                selectedFile = files[0];
                showPreview(selectedFile.name);
            }
        }

        function showPreview(name) {
            filenameDisplay.textContent = name;
            filePreview.classList.remove('d-none');
            dropArea.querySelector('i').classList.add('d-none');
            dropArea.querySelector('p').classList.add('d-none');
            dropArea.querySelector('small').classList.add('d-none');
        }

        btnRemoveFile.addEventListener('click', (e) => {
            e.stopPropagation();
            selectedFile = null;
            fileInput.value = '';
            filePreview.classList.add('d-none');
            dropArea.querySelector('i').classList.remove('d-none');
            dropArea.querySelector('p').classList.remove('d-none');
            dropArea.querySelector('small').classList.remove('d-none');
        });
    }

    function limpiarFiltros() {
        document.getElementById('filtroSearch').value = '';
        if (!isRestricted) {
            document.getElementById('filtroJunta').value = '';
        }
        document.getElementById('filtroTipo').value = '';
        document.getElementById('filtroEstado').value = '';
        document.getElementById('filtroFechaInicio').value = '';
        document.getElementById('filtroFechaFin').value = '';
        cargarDocumentos(1);
    }

    function cargarDocumentos(page = 1) {
        currentPage = page;
        const tbody = document.getElementById('bodyDocumentos');
        tbody.innerHTML = '<tr><td colspan="8" class="text-center"><div class="spinner-border text-primary"></div></td></tr>';

        const params = new URLSearchParams({
            search: document.getElementById('filtroSearch').value,
            junta_id: document.getElementById('filtroJunta').value,
            tipo_id: document.getElementById('filtroTipo').value,
            estado_id: document.getElementById('filtroEstado').value,
            fecha_inicio: document.getElementById('filtroFechaInicio').value,
            fecha_fin: document.getElementById('filtroFechaFin').value,
            page: page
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
                tbody.innerHTML = '';
                const docs = data.data.data;
                const meta = data.data; // Laravel pagination object structure

                if (docs.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="8" class="text-center">No hay documentos registrados</td></tr>';
                    updatePagination(meta);
                    return;
                }

                const colors = ['#f59f00', '#d63939', '#206bc4', '#2fb344', '#6574cd', '#f66d9b'];
                docs.forEach((doc, i) => {
                    const color = colors[i % colors.length];
                    tbody.innerHTML += `
                        <tr style="font-size:0.85rem;font-weight:300;">
                            <td style="border-left:5px solid ${color} !important;">
                                <div class="d-flex align-items-center">
                                    <span class="avatar me-2 bg-blue-lt">
                                        <i class="ti ti-file"></i>
                                    </span>
                                    <div class="flex-fill">
                                        <strong style="font-weight:500;" class="text-truncate d-block" title="${doc.name}">${doc.name}</strong>
                                        <small class="text-muted">ID: ${doc.id}</small>
                                    </div>
                                </div>
                            </td>
                            <td><span class="badge badge-outline text-primary">${doc.tipo_documento?.name || 'N/A'}</span></td>
                            <td>${doc.junta?.name || 'N/A'}</td>
                            <td><span class="badge bg-blue-lt">v${doc.version}</span></td>
                            <td>
                                <span class="badge bg-azure-lt" title="${doc.hash}" style="cursor:help; max-width: 150px; overflow: hidden; text-overflow: ellipsis; display: inline-block;">
                                    ${doc.hash.substring(0, 10)}...${doc.hash.substring(doc.hash.length - 8)}
                                </span>
                            </td>
                            <td>${new Date(doc.created_at).toLocaleDateString()}</td>
                            <td>
                                ${getEstadoBadge(doc.estado_documento, doc.firmas_count)}
                            </td>
                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    <button type="button" class="btn btn-sm btn-outline-info" onclick="verDetalle(${doc.id})" data-bs-toggle="tooltip" title="Ver Detalle y Contratos">
                                        <i class="ti ti-info-circle"></i>
                                    </button>
                                    ${userPermissions.canSign ? `
                                    <button type="button" class="btn btn-sm btn-outline-success" onclick="firmarDocumento(${doc.id})" data-bs-toggle="tooltip" title="Firmar Digitalmente">
                                        <i class="ti ti-signature"></i>
                                    </button>
                                    ` : ''}
                                    ${userPermissions.canEdit ? `
                                    <button type="button" class="btn btn-sm btn-outline-warning" onclick="cambiarEstado(${doc.id}, ${doc.estado_documento?.id || 1})" data-bs-toggle="tooltip" title="Cambiar Estado">
                                        <i class="ti ti-edit"></i>
                                    </button>
                                    ` : ''}
                                    ${userPermissions.canNewVersion ? `
                                    <button type="button" class="btn btn-sm btn-outline-purple" onclick="nuevaVersion(${doc.id})" data-bs-toggle="tooltip" title="Nueva Versión">
                                        <i class="ti ti-versions"></i>
                                    </button>
                                    ` : ''}
                                    ${userPermissions.canViewAnexos ? `
                                    <a href="/storage/${doc.anexo_documento}" target="_blank" class="btn btn-sm btn-outline-primary" data-bs-toggle="tooltip" title="Ver Documento">
                                        <i class="ti ti-eye"></i>
                                    </a>
                                    ` : ''}
                                </div>
                            </td>
                        </tr>
                    `;
                });
                updatePagination(meta);
            })
            .catch(err => {
                console.error('Error:', err);
                tbody.innerHTML = '<tr><td colspan="8" class="text-center text-danger">Error al cargar datos. Por favor recarga la página.</td></tr>';
            });
    }

    function updatePagination(meta) {
        const paginationInfo = document.getElementById('paginationInfo');
        const paginationControls = document.getElementById('paginationControls');
        
        if (!meta || meta.total === 0) {
            paginationInfo.innerHTML = 'Mostrando 0 a 0 de 0 entradas';
            paginationControls.innerHTML = '';
            return;
        }

        paginationInfo.innerHTML = `Mostrando <span>${meta.from}</span> a <span>${meta.to}</span> de <span>${meta.total}</span> entradas`;
        
        let controlsHtml = '';
        
        // Previous button
        controlsHtml += `
            <li class="page-item ${meta.prev_page_url ? '' : 'disabled'}">
                <a class="page-link" href="#" onclick="event.preventDefault(); ${meta.prev_page_url ? `cargarDocumentos(${meta.current_page - 1})` : ''}" tabindex="-1" aria-disabled="${!meta.prev_page_url}">
                    <i class="ti ti-chevron-left"></i> anterior
                </a>
            </li>
        `;

        // Page numbers (simplified logic for brevity)
        const totalPages = meta.last_page;
        const current = meta.current_page;
        
        // Show range around current page
        let startPage = Math.max(1, current - 2);
        let endPage = Math.min(totalPages, current + 2);

        if (startPage > 1) {
             controlsHtml += `<li class="page-item"><a class="page-link" href="#" onclick="event.preventDefault(); cargarDocumentos(1)">1</a></li>`;
             if (startPage > 2) controlsHtml += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
        }

        for (let i = startPage; i <= endPage; i++) {
            controlsHtml += `
                <li class="page-item ${i === current ? 'active' : ''}">
                    <a class="page-link" href="#" onclick="event.preventDefault(); cargarDocumentos(${i})">${i}</a>
                </li>
            `;
        }

        if (endPage < totalPages) {
            if (endPage < totalPages - 1) controlsHtml += `<li class="page-item disabled"><span class="page-link">...</span></li>`;
            controlsHtml += `<li class="page-item"><a class="page-link" href="#" onclick="event.preventDefault(); cargarDocumentos(${totalPages})">${totalPages}</a></li>`;
        }

        // Next button
        controlsHtml += `
            <li class="page-item ${meta.next_page_url ? '' : 'disabled'}">
                <a class="page-link" href="#" onclick="event.preventDefault(); ${meta.next_page_url ? `cargarDocumentos(${meta.current_page + 1})` : ''}">
                    siguiente <i class="ti ti-chevron-right"></i>
                </a>
            </li>
        `;

        paginationControls.innerHTML = controlsHtml;
    }

    function guardarDocumento() {
        if (!selectedFile) {
            Swal.fire('Error', 'Debe seleccionar un archivo', 'error');
            return;
        }

        const form = document.getElementById('formDocumento');
        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        const formData = new FormData(form);
        // Ensure file is appended if not picked via input but via drag drop
        if (selectedFile && !formData.get('file')) {
            formData.append('file', selectedFile);
        }

        Swal.fire({
            title: 'Procesando...',
            text: 'Subiendo archivo y generando registro en Blockchain...',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        fetch(API_URL, {
            method: 'POST',
            body: formData,
            credentials: 'same-origin',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                Swal.fire('Éxito', 'Documento registrado y asegurado correctamente', 'success');
                
                // Cerrar modal correctamente y limpiar backdrop
                const modal = bootstrap.Modal.getInstance(document.getElementById('modalCrearDocumento'));
                if (modal) {
                    modal.hide();
                }
                // Remover backdrop manualmente
                setTimeout(() => {
                    document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
                    document.body.classList.remove('modal-open');
                    document.body.style.removeProperty('overflow');
                    document.body.style.removeProperty('padding-right');
                }, 200);
                
                form.reset();
                if (isRestricted && activeJuntaId) {
                    const modalSelect = document.getElementById('modalJuntaSelect');
                    if (modalSelect) modalSelect.value = activeJuntaId;
                }
                document.getElementById('btn-remove-file').click(); // Reset file preview
                cargarDocumentos();
            } else {
                let msg = data.message || 'Error desconocido';
                if (data.errors) {
                    msg = Object.values(data.errors).flat().join('\n');
                }
                Swal.fire('Error', msg, 'error');
            }
        })
        .catch(err => {
            console.error(err);
            Swal.fire('Error', 'Error de conexión', 'error');
        });
    }

    function getEstadoBadge(estado, firmasCount) {
        const firmasHtml = firmasCount > 0 ? `<i class="ti ti-signature me-1"></i>${firmasCount} firma(s)` : '';
        
        if (!estado) {
            return `<span class="badge bg-green-lt"><i class="ti ti-shield-check me-1"></i> Asegurado</span>`;
        }

        const estadosMap = {
            1: '<span class="badge bg-green-lt"><i class="ti ti-shield-check me-1"></i> Válido</span>',
            2: '<span class="badge bg-secondary-lt text-white">Descontinuado</span>',
            3: '<span class="badge bg-yellow-lt"><i class="ti ti-clock me-1"></i> Pendiente Aprobación</span>',
            4: '<span class="badge bg-success text-white"><i class="ti ti-circle-check me-1"></i> Aprobado</span>',
            5: '<span class="badge bg-danger text-white"><i class="ti ti-x me-1"></i> Rechazado</span>',
            6: '<span class="badge bg-red-lt"><i class="ti ti-calendar-x me-1"></i> Vencido</span>'
        };

        const estadoBadge = estadosMap[estado.id] || estadosMap[1];
        return firmasCount > 0 ? `${estadoBadge}<br><small class="text-muted">${firmasHtml}</small>` : estadoBadge;
    }

    function verDetalle(documentoId) {
        const content = document.getElementById('detalleDocumentoContent');
        content.innerHTML = '<div class="text-center p-5"><div class="spinner-border text-primary"></div></div>';
        
        const modal = new bootstrap.Modal(document.getElementById('modalDetalleDocumento'));
        modal.show();

        fetch(`${API_URL}/${documentoId}/detalle`, {
            credentials: 'same-origin',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                const doc = data.data;
                content.innerHTML = `
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6 class="text-muted">INFORMACIÓN DEL DOCUMENTO</h6>
                            <table class="table table-sm">
                                <tr><td class="fw-bold">Nombre:</td><td>${doc.name}</td></tr>
                                <tr><td class="fw-bold">Tipo:</td><td>${doc.tipo_documento?.name || 'N/A'}</td></tr>
                                <tr><td class="fw-bold">Junta:</td><td>${doc.junta?.name || 'N/A'}</td></tr>
                                <tr><td class="fw-bold">Estado:</td><td>${getEstadoBadge(doc.estado_documento, doc.firmas?.length || 0)}</td></tr>
                                <tr><td class="fw-bold">Hash SHA-256:</td><td><code class="small">${doc.hash}</code></td></tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted">FIRMAS DIGITALES</h6>
                            ${doc.firmas && doc.firmas.length > 0 ? `
                                <div class="list-group">
                                    ${doc.firmas.map(firma => `
                                        <div class="list-group-item">
                                            <div class="d-flex align-items-center">
                                                <span class="avatar avatar-sm me-2 bg-success-lt">
                                                    <i class="ti ti-signature"></i>
                                                </span>
                                                <div class="flex-fill">
                                                    <strong>${firma.firmante?.name || 'Usuario'}</strong>
                                                    <small class="text-muted d-block">${new Date(firma.firmado_at).toLocaleString()}</small>
                                                    ${firma.comentario ? `<small class="text-muted">"${firma.comentario}"</small>` : ''}
                                                </div>
                                            </div>
                                        </div>
                                    `).join('')}
                                </div>
                            ` : '<p class="text-muted">Sin firmas digitales</p>'}
                        </div>
                    </div>
                    
                    <hr>
                    
                    <div class="mb-3">
                        <h6 class="text-muted">HISTORIAL DE CONTRATOS INTELIGENTES</h6>
                        ${doc.contratos_ejecuciones && doc.contratos_ejecuciones.length > 0 ? `
                            <div class="timeline">
                                ${doc.contratos_ejecuciones.map(ejecucion => `
                                    <div class="timeline-event">
                                        <div class="timeline-event-icon ${ejecucion.condiciones_cumplidas ? 'bg-success' : 'bg-secondary'}">
                                            <i class="ti ti-robot"></i>
                                        </div>
                                        <div class="card timeline-event-card">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between">
                                                    <strong>${ejecucion.contrato?.name || 'Contrato'}</strong>
                                                    <small class="text-muted">${new Date(ejecucion.ejecutado_at).toLocaleString()}</small>
                                                </div>
                                                <p class="text-muted small mb-1">Evento: <code>${ejecucion.evento_disparador}</code></p>
                                                ${ejecucion.condiciones_cumplidas ? `
                                                    <span class="badge bg-success-lt">Condiciones Cumplidas</span>
                                                    ${ejecucion.acciones_ejecutadas ? `
                                                        <div class="mt-2">
                                                            <small class="text-muted">Acciones ejecutadas:</small>
                                                            <ul class="small mb-0">
                                                                ${ejecucion.acciones_ejecutadas.map(accion => `<li>${accion.resultado}</li>`).join('')}
                                                            </ul>
                                                        </div>
                                                    ` : ''}
                                                ` : `<span class="badge bg-secondary-lt">Condiciones No Cumplidas</span>`}
                                            </div>
                                        </div>
                                    </div>
                                `).join('')}
                            </div>
                        ` : `
                            <div class="alert alert-info">
                                <i class="ti ti-info-circle me-2"></i>
                                No se han ejecutado contratos inteligentes para este documento.
                            </div>
                        `}
                    </div>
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

    function firmarDocumento(documentoId) {
        document.getElementById('firmaDocumentoId').value = documentoId;
        document.getElementById('firmaComentario').value = '';
        const modal = new bootstrap.Modal(document.getElementById('modalFirmarDocumento'));
        modal.show();
    }

    function confirmarFirma() {
        const documentoId = document.getElementById('firmaDocumentoId').value;
        const comentario = document.getElementById('firmaComentario').value;

        Swal.fire({
            title: 'Procesando...',
            text: 'Registrando firma digital en blockchain...',
            allowOutsideClick: false,
            didOpen: () => Swal.showLoading()
        });

        fetch(`${API_URL}/${documentoId}/firmar`, {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({ comentario })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                Swal.fire({
                    icon: 'success',
                    title: 'Firma Registrada',
                    html: data.message + (data.contratos_ejecutados ? `<br><br><strong>Contratos ejecutados:</strong> ${data.contratos_ejecutados}` : ''),
                    showConfirmButton: true
                });
                bootstrap.Modal.getInstance(document.getElementById('modalFirmarDocumento')).hide();
                cargarDocumentos();
            } else {
                Swal.fire('Error', data.message || 'No se pudo registrar la firma', 'error');
            }
        })
        .catch(err => {
            console.error(err);
            Swal.fire('Error', 'Error de conexión', 'error');
        });
    }

    function cambiarEstado(id, currentStatus) {
        document.getElementById('estadoDocumentoId').value = id;
        document.getElementById('selectNuevoEstado').value = currentStatus;
        new bootstrap.Modal(document.getElementById('modalCambiarEstado')).show();
    }

    function confirmarCambioEstado() {
        const id = document.getElementById('estadoDocumentoId').value;
        const statusId = document.getElementById('selectNuevoEstado').value;

        Swal.fire({
            title: 'Actualizando...',
            didOpen: () => Swal.showLoading()
        });

        fetch(`${API_URL}/${id}/status`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            body: JSON.stringify({ status_id: statusId })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                Swal.fire('Éxito', data.message, 'success');
                bootstrap.Modal.getInstance(document.getElementById('modalCambiarEstado')).hide();
                cargarDocumentos(currentPage);
            } else {
                Swal.fire('Error', data.message, 'error');
            }
        })
        .catch(err => Swal.fire('Error', 'Error de conexión', 'error'));
    }

    function nuevaVersion(id) {
        document.getElementById('versionDocumentoId').value = id;
        document.getElementById('formNuevaVersion').reset();
        new bootstrap.Modal(document.getElementById('modalNuevaVersion')).show();
    }

    function confirmarNuevaVersion() {
        const id = document.getElementById('versionDocumentoId').value;
        const fileInput = document.getElementById('versionFile');
        const nameInput = document.getElementById('versionNombre');

        if (!fileInput.files[0]) {
            Swal.fire('Error', 'Debe seleccionar un archivo', 'error');
            return;
        }

        const formData = new FormData();
        formData.append('file', fileInput.files[0]);
        if (nameInput.value) formData.append('name', nameInput.value);

        Swal.fire({
            title: 'Subiendo...',
            text: 'Generando nueva versión en Blockchain...',
            didOpen: () => Swal.showLoading()
        });

        fetch(`${API_URL}/${id}/version`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                Swal.fire('Éxito', data.message, 'success');
                bootstrap.Modal.getInstance(document.getElementById('modalNuevaVersion')).hide();
                cargarDocumentos(currentPage);
            } else {
                Swal.fire('Error', data.message, 'error');
            }
        })
        .catch(err => Swal.fire('Error', 'Error de conexión', 'error'));
    }
</script>
@endpush
@endsection
