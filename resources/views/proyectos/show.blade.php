@extends('layouts.tabler')

@section('content')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">
                    <a href="{{ route('proyectos.index') }}">Proyectos</a>
                </div>
                <h2 class="page-title">
                    {{ $proyecto->titulo }}
                </h2>
            </div>
            <div class="col-auto ms-auto">
                <div class="btn-list">
                    <a href="{{ route('proyectos.edit', $proyecto->id) }}" class="btn btn-primary">
                        <i class="ti ti-edit me-1"></i>
                        Editar
                    </a>
                    <button type="button" class="btn btn-danger" onclick="eliminarProyecto({{ $proyecto->id }})">
                        <i class="ti ti-trash me-1"></i>
                        Eliminar
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="ti ti-check me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        <div class="row">
            <!-- Columna principal -->
            <div class="col-lg-8">
                <!-- Información del proyecto -->
                <div class="card mb-3">
                    <div class="card-header">
                        <h3 class="card-title">Información del Proyecto</h3>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label text-muted">Estado</label>
                                <div>
                                    <span class="badge bg-{{ $proyecto->estado_color }} fs-3">
                                        {{ ucfirst(str_replace('_', ' ', $proyecto->estado)) }}
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted">Prioridad</label>
                                <div>
                                    @php
                                        $prioridadColor = [
                                            'baja' => 'secondary',
                                            'media' => 'info',
                                            'alta' => 'warning',
                                            'critica' => 'danger'
                                        ];
                                    @endphp
                                    <span class="badge bg-{{ $prioridadColor[$proyecto->prioridad] ?? 'secondary' }} fs-3">
                                        {{ ucfirst($proyecto->prioridad) }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-muted">Descripción</label>
                            <p>{{ $proyecto->descripcion }}</p>
                        </div>

                        @if($proyecto->objetivo)
                        <div class="mb-3">
                            <label class="form-label text-muted">Objetivo</label>
                            <p>{{ $proyecto->objetivo }}</p>
                        </div>
                        @endif

                        @if($proyecto->ubicacion)
                        <div class="mb-3">
                            <label class="form-label text-muted">Ubicación</label>
                            <p><i class="ti ti-map-pin me-1"></i>{{ $proyecto->ubicacion }}</p>
                        </div>
                        @endif

                        @if($proyecto->responsable_nombre)
                        <div class="mb-3">
                            <label class="form-label text-muted">Responsable</label>
                            <p>
                                <i class="ti ti-user me-1"></i>{{ $proyecto->responsable_nombre }}
                                @if($proyecto->responsable_contacto)
                                    <br><i class="ti ti-phone me-1"></i>{{ $proyecto->responsable_contacto }}
                                @endif
                            </p>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Evaluación IA -->
                <div class="card mb-3" x-data="evaluacionIaManager({{ $proyecto->id }})">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h3 class="card-title">
                            <i class="ti ti-brain me-2"></i>Evaluación de Inteligencia Artificial
                        </h3>
                        <button class="btn btn-primary btn-sm" @click="evaluar()" :disabled="loading">
                            <span x-show="loading" class="spinner-border spinner-border-sm me-2" role="status"></span>
                            <i x-show="!loading" class="ti ti-wand me-1"></i>
                            <span x-text="hasEvaluacion ? 'Re-evaluar con IA' : 'Analizar con IA'"></span>
                        </button>
                    </div>
                    <div class="card-body">
                        <div x-show="loading" class="text-center py-4">
                            <div class="spinner-border text-primary mb-2" role="status"></div>
                            <p class="text-muted">Analizando viabilidad, impacto y presupuesto...</p>
                        </div>

                        <div x-show="!loading && !hasEvaluacion" class="text-center py-4 text-muted">
                            <i class="ti ti-robot ti-lg mb-2 d-block" style="font-size: 3rem;"></i>
                            <p>Este proyecto aún no ha sido analizado por la IA.</p>
                        </div>

                        <div x-show="!loading && hasEvaluacion" style="display: none;" x-transition>
                            <div class="row">
                                <div class="col-md-4 text-center mb-3">
                                    <div class="card card-sm border-0 shadow-none">
                                        <div class="card-body">
                                            <div class="text-muted mb-1">Viabilidad</div>
                                            <div class="display-6 fw-bold" :class="getColorClass(evaluacion.puntaje_viabilidad)">
                                                <span x-text="evaluacion.puntaje_viabilidad"></span>%
                                            </div>
                                            <div class="progress mt-2" style="height: 5px;">
                                                <div class="progress-bar" :class="'bg-' + getColorName(evaluacion.puntaje_viabilidad)" :style="'width: ' + evaluacion.puntaje_viabilidad + '%'"></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 text-center mb-3">
                                    <div class="card card-sm border-0 shadow-none">
                                        <div class="card-body">
                                            <div class="text-muted mb-1">Recomendación</div>
                                            <div class="h2 mb-0" x-text="evaluacion.recomendacion"></div>
                                            <span class="badge mt-2" :class="getBadgeClass(evaluacion.recomendacion)" x-text="evaluacion.recomendacion"></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 mb-3">
                                     <div class="card card-sm border-0 shadow-none">
                                        <div class="card-body">
                                            <div class="text-muted mb-1">Análisis Financiero</div>
                                            <p class="small mb-0" x-text="evaluacion.analisis_financiero"></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mt-3">
                                <h5><i class="ti ti-chart-dots me-1"></i>Análisis de Viabilidad</h5>
                                <p x-text="evaluacion.analisis_viabilidad"></p>
                            </div>
                            
                            <div class="mt-3">
                                <h5><i class="ti ti-users me-1"></i>Impacto Social</h5>
                                <p x-text="evaluacion.impacto_social"></p>
                            </div>
                        </div>
                    </div>
                </div>

                <script>
                function evaluacionIaManager(proyectoId) {
                    return {
                        loading: false,
                        hasEvaluacion: {{ $proyecto->evaluacionIa ? 'true' : 'false' }},
                        evaluacion: @json($proyecto->evaluacionIa ?? []),
                        
                        async evaluar() {
                            this.loading = true;
                            try {
                                const response = await fetch(`/admin/proyectos/${proyectoId}/evaluar-ia`, {
                                    method: 'POST',
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                                    }
                                });
                                const data = await response.json();
                                if (data.success) {
                                    this.evaluacion = data.data;
                                    this.hasEvaluacion = true;
                                    Swal.fire('¡Éxito!', 'Análisis completado correctamente.', 'success');
                                } else {
                                    Swal.fire('Error', data.message, 'error');
                                }
                            } catch (error) {
                                console.error(error);
                                Swal.fire('Error', 'Ocurrió un error al conectar con el servidor.', 'error');
                            } finally {
                                this.loading = false;
                            }
                        },
                        
                        getColorClass(score) {
                            if (score >= 80) return 'text-success';
                            if (score >= 50) return 'text-warning';
                            return 'text-danger';
                        },
                        
                        getColorName(score) {
                            if (score >= 80) return 'success';
                            if (score >= 50) return 'warning';
                            return 'danger';
                        },
                        
                        getBadgeClass(rec) {
                            if (!rec) return 'bg-secondary';
                            rec = rec.toLowerCase();
                            if (rec.includes('alta')) return 'bg-success text-white';
                            if (rec.includes('media')) return 'bg-warning text-white';
                            return 'bg-danger text-white';
                        }
                    }
                }
                </script>

                <!-- Progreso -->
                <div class="card mb-3">
                    <div class="card-header">
                        <h3 class="card-title">Progreso</h3>
                    </div>
                    <div class="card-body">
                        <div class="mb-2">
                            <div class="d-flex justify-content-between mb-1">
                                <span>Avance del proyecto</span>
                                <span class="fw-bold">{{ $proyecto->porcentaje_avance }}%</span>
                            </div>
                            <div class="progress" style="height: 20px;">
                                <div class="progress-bar bg-{{ $proyecto->estado_color }}" 
                                     role="progressbar" 
                                     style="width: {{ $proyecto->porcentaje_avance }}%">
                                </div>
                            </div>
                        </div>

                        @if($proyecto->presupuesto_estimado > 0)
                        <div class="mt-3">
                            <div class="d-flex justify-content-between mb-1">
                                <span>Presupuesto ejecutado</span>
                                <span class="fw-bold">{{ $proyecto->presupuesto_ejecutado_porcentaje }}%</span>
                            </div>
                            <div class="progress" style="height: 20px;">
                                <div class="progress-bar bg-success" 
                                     role="progressbar" 
                                     style="width: {{ $proyecto->presupuesto_ejecutado_porcentaje }}%">
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Documentos -->
                <div class="card mb-3">
                    <div class="card-header">
                        <h3 class="card-title">Documentos</h3>
                        <div class="card-actions">
                            <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalSubirDocumento">
                                <i class="ti ti-upload me-1"></i>Subir Documento
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        @if($proyecto->documentos->isEmpty())
                        <p class="text-muted text-center">No hay documentos cargados</p>
                        @else
                        <div class="list-group list-group-flush">
                            @foreach($proyecto->documentos as $documento)
                            <div class="list-group-item">
                                <div class="row align-items-center">
                                    <div class="col-auto">
                                        <i class="ti ti-file text-primary" style="font-size: 2rem;"></i>
                                    </div>
                                    <div class="col">
                                        <div class="fw-bold">{{ $documento->nombre }}</div>
                                        <div class="text-secondary small">
                                            {{ $documento->descripcion }}
                                        </div>
                                        <div class="text-muted small">
                                            Subido el {{ $documento->created_at->format('d/m/Y') }}
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <a href="{{ Storage::url($documento->ruta_archivo) }}" 
                                           class="btn btn-sm btn-primary" 
                                           target="_blank">
                                            <i class="ti ti-download"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Comentarios -->
                <div class="card mb-3">
                    <div class="card-header">
                        <h3 class="card-title">Comentarios ({{ $proyecto->total_comentarios }})</h3>
                    </div>
                    <div class="card-body">
                        @forelse($proyecto->comentarios->where('aprobado', true)->where('comentario_padre_id', null) as $comentario)
                        <div class="mb-3 pb-3 border-bottom">
                            <div class="d-flex">
                                <div class="flex-fill">
                                    <div class="fw-bold">{{ $comentario->nombre_autor }}</div>
                                    <div class="text-muted small mb-2">{{ $comentario->created_at->diffForHumans() }}</div>
                                    <p class="mb-0">{{ $comentario->comentario }}</p>
                                </div>
                            </div>
                        </div>
                        @empty
                        <p class="text-muted text-center">No hay comentarios aún</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Columna derecha (sidebar) -->
            <div class="col-lg-4">
                <!-- Estadísticas -->
                <div class="card mb-3">
                    <div class="card-header">
                        <h3 class="card-title">Estadísticas</h3>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <div class="d-flex align-items-center mb-2">
                                <i class="ti ti-star-filled text-warning me-2"></i>
                                <span class="fw-bold">{{ number_format($proyecto->calificacion_promedio, 1) }}</span>
                                <span class="text-muted ms-2">({{ $estadisticas['total_calificaciones'] }} calificaciones)</span>
                            </div>
                            <div class="d-flex align-items-center mb-2">
                                <i class="ti ti-message-circle me-2"></i>
                                <span>{{ $estadisticas['total_comentarios'] }} comentarios</span>
                            </div>
                            <div class="d-flex align-items-center">
                                <i class="ti ti-file me-2"></i>
                                <span>{{ $estadisticas['total_documentos'] }} documentos</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Datos generales -->
                <div class="card mb-3">
                    <div class="card-header">
                        <h3 class="card-title">Datos Generales</h3>
                    </div>
                    <div class="card-body">
                        <div class="mb-2">
                            <label class="form-label text-muted small mb-0">Junta</label>
                            <div class="fw-bold">{{ $proyecto->junta->name ?? 'N/A' }}</div>
                        </div>

                        @if($proyecto->comunidad)
                        <div class="mb-2">
                            <label class="form-label text-muted small mb-0">Comunidad</label>
                            <div class="fw-bold">{{ $proyecto->comunidad->name }}</div>
                        </div>
                        @endif

                        @if($proyecto->categorias->isNotEmpty())
                        <div class="mb-2">
                            <label class="form-label text-muted small mb-0">Categorías</label>
                            <div>
                                @foreach($proyecto->categorias as $categoria)
                                <span class="badge me-1" style="background-color: {{ $categoria->color ?? '#6c757d' }}">
                                    {{ $categoria->nombre }}
                                </span>
                                @endforeach
                            </div>
                        </div>
                        @endif

                        @if($proyecto->presupuesto_estimado)
                        <div class="mb-2">
                            <label class="form-label text-muted small mb-0">Presupuesto Estimado</label>
                            <div class="fw-bold">${{ number_format($proyecto->presupuesto_estimado, 0, ',', '.') }}</div>
                        </div>
                        @endif

                        @if($proyecto->presupuesto_ejecutado > 0)
                        <div class="mb-2">
                            <label class="form-label text-muted small mb-0">Presupuesto Ejecutado</label>
                            <div class="fw-bold">${{ number_format($proyecto->presupuesto_ejecutado, 0, ',', '.') }}</div>
                        </div>
                        @endif

                        @if($proyecto->beneficiarios_estimados)
                        <div class="mb-2">
                            <label class="form-label text-muted small mb-0">Beneficiarios Estimados</label>
                            <div class="fw-bold">{{ number_format($proyecto->beneficiarios_estimados) }}</div>
                        </div>
                        @endif

                        @if($proyecto->fecha_inicio)
                        <div class="mb-2">
                            <label class="form-label text-muted small mb-0">Fecha de Inicio</label>
                            <div>{{ \Carbon\Carbon::parse($proyecto->fecha_inicio)->format('d/m/Y') }}</div>
                        </div>
                        @endif

                        @if($proyecto->fecha_fin_estimada)
                        <div class="mb-2">
                            <label class="form-label text-muted small mb-0">Fecha Fin Estimada</label>
                            <div>{{ \Carbon\Carbon::parse($proyecto->fecha_fin_estimada)->format('d/m/Y') }}</div>
                        </div>
                        @endif

                        @if($proyecto->fecha_fin_real)
                        <div class="mb-2">
                            <label class="form-label text-muted small mb-0">Fecha Fin Real</label>
                            <div>{{ \Carbon\Carbon::parse($proyecto->fecha_fin_real)->format('d/m/Y') }}</div>
                        </div>
                        @endif

                        <div class="mb-2">
                            <label class="form-label text-muted small mb-0">Visibilidad</label>
                            <div>
                                @if($proyecto->visible_publico)
                                <span class="badge bg-success">Público</span>
                                @else
                                <span class="badge bg-secondary">Privado</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Acciones rápidas -->
                <div class="card mb-3">
                    <div class="card-header">
                        <h3 class="card-title">Acciones Rápidas</h3>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <button type="button" class="btn btn-info" data-bs-toggle="modal" data-bs-target="#modalCambiarEstado">
                                <i class="ti ti-refresh me-1"></i>Cambiar Estado
                            </button>
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalActualizarAvance">
                                <i class="ti ti-chart-line me-1"></i>Actualizar Avance
                            </button>
                            <a href="{{ route('proyectos.publico.show', $proyecto->id) }}" class="btn btn-secondary" target="_blank">
                                <i class="ti ti-eye me-1"></i>Ver Vista Pública
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Cambiar Estado -->
<div class="modal fade" id="modalCambiarEstado" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('proyectos.cambiar-estado', $proyecto->id) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Cambiar Estado del Proyecto</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nuevo Estado</label>
                        <select name="estado" class="form-select" required>
                            <option value="planificacion" {{ $proyecto->estado == 'planificacion' ? 'selected' : '' }}>Planificación</option>
                            <option value="aprobado" {{ $proyecto->estado == 'aprobado' ? 'selected' : '' }}>Aprobado</option>
                            <option value="en_ejecucion" {{ $proyecto->estado == 'en_ejecucion' ? 'selected' : '' }}>En Ejecución</option>
                            <option value="pausado" {{ $proyecto->estado == 'pausado' ? 'selected' : '' }}>Pausado</option>
                            <option value="completado" {{ $proyecto->estado == 'completado' ? 'selected' : '' }}>Completado</option>
                            <option value="cancelado" {{ $proyecto->estado == 'cancelado' ? 'selected' : '' }}>Cancelado</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Observaciones</label>
                        <textarea name="observaciones" class="form-control" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Actualizar Avance -->
<div class="modal fade" id="modalActualizarAvance" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('proyectos.actualizar-avance', $proyecto->id) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Actualizar Avance del Proyecto</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Porcentaje de Avance (%)</label>
                        <input type="number" name="porcentaje_avance" class="form-control" 
                               value="{{ $proyecto->porcentaje_avance }}" min="0" max="100" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Presupuesto Ejecutado</label>
                        <input type="number" name="presupuesto_ejecutado" class="form-control" 
                               value="{{ $proyecto->presupuesto_ejecutado }}" min="0" step="0.01">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Observaciones</label>
                        <textarea name="observaciones" class="form-control" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Actualizar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Subir Documento -->
<div class="modal fade" id="modalSubirDocumento" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('proyectos.subir-documento', $proyecto->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Subir Documento</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nombre del Documento</label>
                        <input type="text" name="nombre" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Descripción</label>
                        <textarea name="descripcion" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Archivo</label>
                        <input type="file" name="archivo" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-check">
                            <input type="checkbox" name="visible_publico" value="1" class="form-check-input" checked>
                            <span class="form-check-label">Visible para el público</span>
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Subir</button>
                </div>
            </form>
        </div>
    </div>
</div>

<form id="deleteForm" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function eliminarProyecto(id) {
    Swal.fire({
        title: '¿Estás seguro?',
        text: "Esta acción no se puede revertir",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            const form = document.getElementById('deleteForm');
            form.action = `/admin/proyectos/${id}`;
            form.submit();
        }
    });
}
</script>
@endpush
