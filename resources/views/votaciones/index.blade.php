@extends('layouts.tabler')

@section('title', 'Votaciones Electrónicas')

@section('content')
<div class="page-wrapper">
    <div class="page-body">
        <div class="container-xl">
            <div class="row mb-3">
                <div class="col-12 d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="page-title">Votaciones Electrónicas</h2>
                        <div class="text-muted mt-1">Participación ciudadana segura y transparente</div>
                    </div>
                    @can('votaciones.crear')
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalCrearVotacion">
                        <i class="ti ti-plus me-2"></i> Nueva Votación
                    </button>
                    @endcan
                </div>
            </div>

            <div class="card">
                <div class="table-responsive">
                    <table class="table table-vcenter card-table" id="tablaVotaciones">
                        <thead>
                            <tr>
                                <th>Título</th>
                                <th>Tipo</th>
                                <th>Estado</th>
                                <th>Fechas</th>
                                <th>Participación</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody id="bodyVotaciones">
                            <!-- Loaded via JS -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Crear Votacion -->
<div class="modal fade" id="modalCrearVotacion" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalVotacionTitle">Crear Nueva Votación</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="formVotacion" enctype="multipart/form-data">
                    <input type="hidden" id="votacionId" name="id">
                    <div class="mb-3">
                        <label class="form-label required">Título</label>
                        <input type="text" class="form-control" name="titulo" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Descripción</label>
                        <textarea class="form-control" name="descripcion" rows="3"></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">Tipo</label>
                            <select class="form-select" name="tipo" required>
                                <option value="publica">Pública</option>
                                <option value="privada">Privada</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Junta (Opcional)</label>
                            <select class="form-select" name="id_junta" id="selectJunta">
                                <option value="">Seleccione...</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">Fecha Inicio</label>
                            <input type="datetime-local" class="form-control" name="fecha_inicio" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">Fecha Fin</label>
                            <input type="datetime-local" class="form-control" name="fecha_fin" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label required">Opciones de Voto</label>
                        <div id="opcionesContainer">
                            <div class="card mb-2 p-2 border">
                                <div class="row align-items-center">
                                    <div class="col">
                                        <input type="text" class="form-control mb-2" name="opciones[0][nombre]" placeholder="Nombre Opción 1" required>
                                        <input type="file" class="form-control form-control-sm" name="opciones[0][imagen]" accept="image/*">
                                    </div>
                                    <div class="col-auto">
                                        <button type="button" class="btn btn-icon btn-outline-danger" onclick="removeOpcion(this)" disabled><i class="ti ti-trash"></i></button>
                                    </div>
                                </div>
                            </div>
                            <div class="card mb-2 p-2 border">
                                <div class="row align-items-center">
                                    <div class="col">
                                        <input type="text" class="form-control mb-2" name="opciones[1][nombre]" placeholder="Nombre Opción 2" required>
                                        <input type="file" class="form-control form-control-sm" name="opciones[1][imagen]" accept="image/*">
                                    </div>
                                    <div class="col-auto">
                                        <button type="button" class="btn btn-icon btn-outline-danger" onclick="removeOpcion(this)" disabled><i class="ti ti-trash"></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="addOpcion()">
                            <i class="ti ti-plus me-1"></i> Agregar Opción
                        </button>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-link link-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" id="btnGuardarVotacion" onclick="guardarVotacion()">Crear Votación</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    const API_URL = '/api/v1/votaciones';
    let opcionCount = 2;

    document.addEventListener('DOMContentLoaded', function() {
        cargarVotaciones();
        cargarJuntas();
    });

    function cargarVotaciones() {
        const tbody = document.getElementById('bodyVotaciones');
        tbody.innerHTML = '<tr><td colspan="6" class="text-center"><div class="spinner-border text-primary"></div></td></tr>';

        fetch(API_URL, {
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
                if (data.data.data.length === 0) {
                    tbody.innerHTML = '<tr><td colspan="6" class="text-center">No hay votaciones registradas</td></tr>';
                    return;
                }
                
                data.data.data.forEach(vot => {
                    tbody.innerHTML += `
                        <tr>
                            <td>
                                <div class="font-weight-medium">${vot.titulo}</div>
                                <div class="text-muted small">${vot.descripcion || ''}</div>
                            </td>
                            <td><span class="badge bg-blue text-white">${vot.tipo}</span></td>
                            <td>
                                <span class="badge ${vot.estado === 'activa' ? 'bg-success' : 'bg-secondary'} text-white">
                                    ${vot.estado}
                                </span>
                            </td>
                            <td>
                                <div class="small">Inicio: ${new Date(vot.fecha_inicio).toLocaleString()}</div>
                                <div class="small">Fin: ${new Date(vot.fecha_fin).toLocaleString()}</div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <span class="me-2">${vot.votos_count || 0} votos</span>
                                </div>
                            </td>
                            <td>
                                <div class="btn-list flex-nowrap">
                                    <a href="/votaciones/${vot.id}/votar" class="btn btn-sm btn-outline-success" title="Votar">
                                        <i class="ti ti-check"></i>
                                    </a>
                                    <a href="/votaciones/${vot.id}/resultados" class="btn btn-sm btn-outline-primary" title="Ver Resultados">
                                        <i class="ti ti-chart-bar"></i>
                                    </a>
                                    @can('votaciones.ver_resultados')
                                    <button class="btn btn-sm btn-outline-danger" onclick="generarBoletin(${vot.id})" title="Generar Nuevo Boletín">
                                        <i class="ti ti-file-plus"></i>
                                    </button>
                                    <a href="/elecciones/${vot.id}/boletines" class="btn btn-sm btn-outline-info" title="Ver Boletines Emitidos" target="_blank">
                                        <i class="ti ti-files"></i>
                                    </a>
                                    @endcan
                                    ${vot.tipo === 'publica' ? `
                                        <button class="btn btn-sm btn-outline-info" onclick="copiarEnlacePublico(${vot.id})" title="Enlace Público">
                                            <i class="ti ti-link"></i>
                                        </button>
                                    ` : ''}
                                    ${vot.estado === 'borrador' ? `
                                        @can('votaciones.editar')
                                        <button class="btn btn-sm btn-outline-success" onclick="cambiarEstado(${vot.id}, 'activa')" title="Publicar Votación">
                                            <i class="ti ti-player-play"></i>
                                        </button>
                                        @endcan
                                    ` : ''}
                                    ${vot.estado === 'activa' ? `
                                        @can('votaciones.editar')
                                        <button class="btn btn-sm btn-outline-secondary" onclick="cambiarEstado(${vot.id}, 'finalizada')" title="Finalizar Votación">
                                            <i class="ti ti-player-stop"></i>
                                        </button>
                                        @endcan
                                    ` : ''}
                                    ${(vot.votos_count === 0) ? `
                                        @can('votaciones.editar')
                                        <button class="btn btn-sm btn-outline-warning" onclick="editarVotacion(${vot.id})" title="Editar">
                                            <i class="ti ti-edit"></i>
                                        </button>
                                        @endcan
                                        @can('votaciones.eliminar')
                                        <button class="btn btn-sm btn-outline-danger" onclick="eliminarVotacion(${vot.id})" title="Eliminar">
                                            <i class="ti ti-trash"></i>
                                        </button>
                                        @endcan
                                    ` : ''}
                                </div>
                            </td>
                        </tr>
                    `;
                });
            });
    }

    function addOpcion() {
        const container = document.getElementById('opcionesContainer');
        const div = document.createElement('div');
        div.className = 'card mb-2 p-2 border';
        div.innerHTML = `
            <div class="row align-items-center">
                <div class="col">
                    <input type="text" class="form-control mb-2" name="opciones[${opcionCount}][nombre]" placeholder="Nombre Opción ${opcionCount + 1}" required>
                    <input type="file" class="form-control form-control-sm" name="opciones[${opcionCount}][imagen]" accept="image/*">
                </div>
                <div class="col-auto">
                    <button type="button" class="btn btn-icon btn-outline-danger" onclick="removeOpcion(this)"><i class="ti ti-trash"></i></button>
                </div>
            </div>
        `;
        container.appendChild(div);
        opcionCount++;
    }

    function removeOpcion(btn) {
        btn.closest('.card').remove();
    }

    function cargarJuntas() {
        // Verificar permisos del usuario y juntas accesibles
        @php
            $user = Auth::user();
            $juntasAccesibles = [];
            
            // Obtener todos los tipos de junta
            $tiposJunta = \App\Models\TipoJunta::all();
            
            foreach ($tiposJunta as $tipo) {
                $permission = "menu_juntas_{$tipo->id}.view_all";
                
                if ($user->can($permission)) {
                    // Tiene permiso global, puede ver todas las juntas de este tipo
                    $juntasDelTipo = \App\Models\Junta::where('id_tipo_junta', $tipo->id)
                        ->select('id', 'name')
                        ->get()
                        ->toArray();
                    $juntasAccesibles = array_merge($juntasAccesibles, $juntasDelTipo);
                } else {
                    // Solo puede ver juntas específicas según gj_ju_acceso_ajuntas
                    $juntasIdsPermitidas = \App\Models\AccesoJunta::where('id_user', $user->id)
                        ->where(function($q) {
                            $q->whereNull('expires_at')
                              ->orWhere('expires_at', '>', now());
                        })
                        ->whereHas('junta', function ($query) use ($tipo) {
                            $query->where('id_tipo_junta', $tipo->id);
                        })
                        ->pluck('id_junta')
                        ->toArray();
                    
                    if (!empty($juntasIdsPermitidas)) {
                        $juntasDelTipo = \App\Models\Junta::whereIn('id', $juntasIdsPermitidas)
                            ->select('id', 'name')
                            ->get()
                            ->toArray();
                        $juntasAccesibles = array_merge($juntasAccesibles, $juntasDelTipo);
                    }
                }
            }
        @endphp
        
        const juntasData = @json($juntasAccesibles);
        const select = document.getElementById('selectJunta');
        
        juntasData.forEach(junta => {
            const option = document.createElement('option');
            option.value = junta.id;
            option.textContent = junta.name;
            select.appendChild(option);
        });
    }

    function editarVotacion(id) {
        fetch(`${API_URL}/${id}`, {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                const vot = data.data;
                document.getElementById('votacionId').value = vot.id;
                document.querySelector('[name="titulo"]').value = vot.titulo;
                document.querySelector('[name="descripcion"]').value = vot.descripcion || '';
                document.querySelector('[name="tipo"]').value = vot.tipo;
                document.querySelector('[name="id_junta"]').value = vot.id_junta || '';
                document.querySelector('[name="fecha_inicio"]').value = vot.fecha_inicio.slice(0, 16);
                document.querySelector('[name="fecha_fin"]').value = vot.fecha_fin.slice(0, 16);
                
                // Opciones de voto
                const opcionesContainer = document.getElementById('opcionesContainer');
                opcionesContainer.innerHTML = '';
                if (Array.isArray(vot.opciones) && vot.opciones.length > 0) {
                    vot.opciones.forEach((op, idx) => {
                        const div = document.createElement('div');
                        div.className = 'card mb-2 p-2 border';
                        div.innerHTML = `
                            <div class="row align-items-center">
                                <div class="col">
                                    <input type="text" class="form-control mb-2" name="opciones[${idx}][nombre]" value="${op.nombre}" placeholder="Nombre Opción ${idx + 1}" required>
                                    <input type="file" class="form-control form-control-sm" name="opciones[${idx}][imagen]" accept="image/*">
                                    ${op.imagen ? `<div class="mt-1"><small class="text-muted">Imagen actual: <a href="/storage/${op.imagen}" target="_blank">Ver</a></small></div>` : ''}
                                </div>
                                <div class="col-auto">
                                    <button type="button" class="btn btn-icon btn-outline-danger" onclick="removeOpcion(this)" ${(vot.opciones.length <= 2) ? 'disabled' : ''}><i class="ti ti-trash"></i></button>
                                </div>
                            </div>
                        `;
                        opcionesContainer.appendChild(div);
                    });
                    opcionCount = vot.opciones.length;
                } else {
                    // Si no hay opciones, dejar las dos por defecto
                    opcionCount = 0;
                    addOpcion();
                    addOpcion();
                }
                
                // Update UI for Edit Mode
                document.getElementById('modalVotacionTitle').textContent = 'Editar Votación';
                document.getElementById('btnGuardarVotacion').textContent = 'Guardar Edición';
                
                const modal = new bootstrap.Modal(document.getElementById('modalCrearVotacion'));
                modal.show();
            }
        });
    }

    // Reset modal on close
    document.getElementById('modalCrearVotacion').addEventListener('hidden.bs.modal', function () {
        document.getElementById('formVotacion').reset();
        document.getElementById('votacionId').value = '';
        document.getElementById('modalVotacionTitle').textContent = 'Crear Nueva Votación';
        document.getElementById('btnGuardarVotacion').textContent = 'Crear Votación';
        
        const container = document.getElementById('opcionesContainer');
        container.innerHTML = '';
        opcionCount = 0;
        addOpcion();
        addOpcion();
    });

    function eliminarVotacion(id) {
        Swal.fire({
            title: '¿Eliminar votación?',
            text: "Esta acción no se puede deshacer",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch(`${API_URL}/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    }
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire('Eliminado', data.message, 'success');
                        cargarVotaciones();
                    } else {
                        Swal.fire('Error', data.message, 'error');
                    }
                });
            }
        });
    }

    function copiarEnlacePublico(id) {
        const token = btoa('votacion_id:' + id);
        const url = `${window.location.origin}/vota/${token}`;
        
        navigator.clipboard.writeText(url).then(() => {
            Swal.fire({
                title: 'Enlace copiado',
                html: `<p>Comparte este enlace para que participen en la votación:</p><input type="text" class="form-control" value="${url}" readonly onclick="this.select()">`,
                icon: 'success'
            });
        });
    }

    function generarBoletin(id) {
        Swal.fire({
            title: '¿Generar Nuevo Boletín?',
            text: 'Se creará un boletín con los resultados actuales de la votación.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Sí, generar',
            cancelButtonText: 'Cancelar',
            showLoaderOnConfirm: true,
            preConfirm: () => {
                return fetch(`${API_URL}/${id}/boletin`, {
                    method: 'GET',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    }
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Error al generar el boletín');
                    }
                    return response.json();
                })
                .catch(error => {
                    Swal.showValidationMessage(`Error: ${error.message}`);
                });
            },
            allowOutsideClick: () => !Swal.isLoading()
        }).then((result) => {
            if (result.isConfirmed && result.value.success) {
                const data = result.value;
                Swal.fire({
                    title: '¡Boletín Generado!',
                    html: `
                        <p class="mb-2">Boletín N° <strong>${data.numero_boletin}</strong> creado exitosamente.</p>
                        <div class="text-start">
                            <p class="small text-muted mb-1">Hash Blockchain:</p>
                            <code class="small">${data.block_hash}</code>
                        </div>
                    `,
                    icon: 'success',
                    showCancelButton: true,
                    confirmButtonText: 'Ver PDF',
                    cancelButtonText: 'Cerrar',
                    confirmButtonColor: '#206bc4'
                }).then((action) => {
                    if (action.isConfirmed) {
                        window.open(data.pdf_url, '_blank');
                    }
                });
            }
        });
    }

    function cambiarEstado(id, estado) {
        const accion = estado === 'activa' ? 'publicar' : 'finalizar';
        const confirmText = estado === 'activa' 
            ? 'La votación será visible para los usuarios y podrán empezar a votar.' 
            : 'Ya no se podrán recibir más votos.';

        Swal.fire({
            title: `¿${accion.charAt(0).toUpperCase() + accion.slice(1)} votación?`,
            text: confirmText,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: `Sí, ${accion}`,
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch(`${API_URL}/${id}/estado`, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ estado: estado })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire('Actualizado', data.message, 'success');
                        cargarVotaciones();
                    } else {
                        Swal.fire('Error', data.message, 'error');
                    }
                })
                .catch(err => {
                    console.error(err);
                    Swal.fire('Error', 'Ocurrió un error al cambiar el estado', 'error');
                });
            }
        });
    }

    function guardarVotacion() {
        const form = document.getElementById('formVotacion');
        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        const formData = new FormData(form);
        const editId = document.getElementById('votacionId').value;
        
        let url = API_URL;
        let method = 'POST';

        if (editId) {
            url = `${API_URL}/${editId}`;
            formData.append('_method', 'PUT');
        }

        fetch(url, {
            method: method,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(res => {
            if (!res.ok) {
                return res.json().then(err => { throw err; });
            }
            return res.json;
        })
        .then(data => {
            if (data.success) {
                const modalElement = document.getElementById('modalCrearVotacion');
                const modal = bootstrap.Modal.getInstance(modalElement);
                if (modal) {
                    modal.hide();
                }
                
                // Remover manualmente backdrop y clases del body
                setTimeout(() => {
                    document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
                    document.body.classList.remove('modal-open');
                    document.body.style.overflow = '';
                    document.body.style.paddingRight = '';
                }, 300);
                
                form.reset();
                Swal.fire({
                    title: 'Éxito',
                    text: data.message || 'Operación realizada correctamente',
                    icon: 'success',
                    timer: 2000,
                    showConfirmButton: false
                });
                cargarVotaciones();
            } else {
                Swal.fire({
                    title: 'Error',
                    text: data.message || 'Ocurrió un error',
                    icon: 'error'
                });
            }
        })
        .catch(error => {
            console.error('Error:', error);
            let message = 'Ocurrió un error inesperado';
            
            if (error.errors) {
                // Validation errors
                message = Object.values(error.errors).flat().join('<br>');
            } else if (error.message) {
                // Generic error message
                message = error.message;
                
                // Translate common SQL errors if they leak (though backend should catch them)
                if (message.includes('SQLSTATE')) {
                    message = 'Error de base de datos. Por favor contacte al administrador.';
                }
            }
            
            Swal.fire({
                title: 'Error',
                html: message,
                icon: 'error'
            });
        });
    }
</script>
@endpush
@endsection
