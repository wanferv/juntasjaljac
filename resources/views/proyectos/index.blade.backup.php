@extends('layouts.tabler')

@section('content')
<style>
    /* Estilos personalizados para la tabla tipo tarjeta */
    #tablaProyectos {
        border-collapse: separate;
        border-spacing: 0 10px; /* Espacio entre filas */
    }
    
    #tablaProyectos thead th {
        border-bottom: none;
        text-transform: uppercase;
        font-size: 0.75rem;
        font-weight: 600;
        color: #6c757d;
        background: transparent;
        padding-bottom: 0.5rem;
    }
    
    #tablaProyectos tbody tr {
        background-color: #fff;
        box-shadow: 0 2px 6px rgba(0,0,0,0.04);
        border-radius: 6px;
        transition: all 0.2s ease;
    }
    
    #tablaProyectos tbody tr:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 12px rgba(0,0,0,0.08);
        z-index: 1;
        position: relative;
    }
    
    #tablaProyectos tbody td {
        background-color: #fff;
        border-top: 1px solid #f0f2f5;
        border-bottom: 1px solid #f0f2f5;
        padding-top: 1rem;
        padding-bottom: 1rem;
        vertical-align: middle;
    }
    
    #tablaProyectos tbody td:first-child {
        border-left-width: 5px;
        border-left-style: solid;
        border-top-left-radius: 6px;
        border-bottom-left-radius: 6px;
        border-left-color: transparent; /* Se define dinámicamente */
        border-top: 1px solid #f0f2f5;
        border-bottom: 1px solid #f0f2f5;
    }
    
    #tablaProyectos tbody td:last-child {
        border-right: 1px solid #f0f2f5;
        border-top-right-radius: 6px;
        border-bottom-right-radius: 6px;
    }
</style>
<div x-data="proyectosAdmin()" x-init="init()">
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <h2 class="page-title">
                    <i class="ti ti-building-community me-2"></i>Proyectos Comunitarios
                </h2>
                <div class="text-secondary mt-1">Gestión de proyectos de las juntas de acción comunal</div>
            </div>
            <div class="col-auto ms-auto">
                <div class="btn-list">
                    <!-- Botón de Exportar con dropdown -->
                    <div class="dropdown">
                        <button class="btn btn-success dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="ti ti-download me-1"></i>
                            Exportar
                        </button>
                        <ul class="dropdown-menu">
                            <li>
                                <a class="dropdown-item" href="#" @click.prevent="exportar('excel')">
                                    <i class="ti ti-file-spreadsheet me-2 text-success"></i>
                                    Excel (.xlsx)
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="#" @click.prevent="exportar('csv')">
                                    <i class="ti ti-file-text me-2 text-info"></i>
                                    CSV (.csv)
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="#" @click.prevent="exportar('pdf')">
                                    <i class="ti ti-file-type-pdf me-2 text-danger"></i>
                                    PDF (.pdf)
                                </a>
                            </li>
                        </ul>
                    </div>
                    
                    <a href="{{ route('proyectos.create') }}" class="btn btn-primary">
                        <i class="ti ti-plus me-1"></i>
                        Nuevo Proyecto
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <!-- Dashboard con Estadísticas -->
        <div class="row row-cards mb-3">
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="subheader">Total Proyectos</div>
                        </div>
                        <div class="h1 mb-0 mt-2" x-text="estadisticas.total"></div>
                        <div class="text-muted small">Todos los proyectos registrados</div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="subheader">En Ejecución</div>
                        </div>
                        <div class="h1 mb-0 mt-2 text-blue" x-text="estadisticas.en_ejecucion"></div>
                        <div class="text-muted small">Proyectos activos</div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="subheader">Completados</div>
                        </div>
                        <div class="h1 mb-0 mt-2 text-success" x-text="estadisticas.completados"></div>
                        <div class="text-muted small">Proyectos finalizados</div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="subheader">Planificación</div>
                        </div>
                        <div class="h1 mb-0 mt-2 text-secondary" x-text="estadisticas.planificacion"></div>
                        <div class="text-muted small">En fase de planificación</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Segunda fila de estadísticas -->
        <div class="row row-cards mb-3">
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="subheader">Presupuesto Total</div>
                        </div>
                        <div class="h2 mb-0 mt-2" x-text="'$' + formatNumber(estadisticas.presupuesto_total)"></div>
                        <div class="text-muted small">Suma de todos los presupuestos</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="subheader">Presupuesto Ejecutado</div>
                        </div>
                        <div class="h2 mb-0 mt-2 text-green" x-text="'$' + formatNumber(estadisticas.presupuesto_ejecutado)"></div>
                        <div class="text-muted small">Total ejecutado a la fecha</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="subheader">Avance Promedio</div>
                        </div>
                        <div class="h2 mb-0 mt-2" x-text="estadisticas.avance_promedio.toFixed(1) + '%'"></div>
                        <div class="progress mt-2" style="height: 8px;">
                            <div class="progress-bar" role="progressbar" :style="`width: ${estadisticas.avance_promedio}%`"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="ti ti-check me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="ti ti-alert-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        <!-- Filtros -->
        <div class="card mb-3">
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Buscar</label>
                        <input type="text" 
                               class="form-control" 
                               placeholder="Título o descripción..." 
                               x-model="filters.buscar"
                               @input.debounce.500ms="buscar()">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Estado</label>
                        <select class="form-select" x-model="filters.estado" @change="buscar()">
                            <option value="">Todos</option>
                            <option value="planificacion">Planificación</option>
                            <option value="aprobado">Aprobado</option>
                            <option value="en_ejecucion">En Ejecución</option>
                            <option value="pausado">Pausado</option>
                            <option value="completado">Completado</option>
                            <option value="cancelado">Cancelado</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Junta</label>
                        <select class="form-select" x-model="filters.id_junta" @change="buscar()">
                            <option value="">Todas</option>
                            @foreach($juntas as $junta)
                            <option value="{{ $junta->id }}">{{ $junta->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Categoría</label>
                        <select class="form-select" x-model="filters.categoria_id" @change="buscar()">
                            <option value="">Todas</option>
                            @foreach($categorias as $categoria)
                            <option value="{{ $categoria->id }}">{{ $categoria->nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12">
                        <button type="button" class="btn btn-secondary btn-sm" @click="limpiarFiltros()">
                            <i class="ti ti-x me-1"></i>Limpiar Filtros
                        </button>
                        <span x-show="loading" class="ms-2 text-muted">
                            <span class="spinner-border spinner-border-sm me-1"></span>
                            Buscando...
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabla de proyectos -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Listado de Proyectos</h3>
            </div>
            <div class="table-responsive">
                <table class="table table-vcenter table-hover" id="tablaProyectos">
                    <thead>
                        <tr>
                            <th style="width: 40px;">ID</th>
                            <th>PROYECTO</th>
                            <th>JUNTA</th>
                            <th>ESTADO</th>
                            <th>PRIORIDAD</th>
                            <th>AVANCE</th>
                            <th>PRESUPUESTO</th>
                            <th>INICIO</th>
                            <th class="text-center" style="width: 120px;">ACCIONES</th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="proyecto in proyectos" :key="proyecto.id">
                        <tr>
                            <td class="text-muted" :style="`border-left-color: ${getBorderColor(proyecto.estado)} !important;`" x-text="proyecto.id"></td>
                            <td>
                                <div class="fw-bold">{{ $proyecto->titulo }}</div>
                                <div class="text-secondary small">
                                    {{ Str::limit($proyecto->descripcion, 60) }}
                                </div>
                            </td>
                            <td>
                                <span class="badge badge-outline text-secondary">{{ $proyecto->junta->tipo ?? 'JAC' }}</span>
                                {{ $proyecto->junta->name ?? 'N/A' }}
                            </td>
                            <td>
                                <span class="badge bg-{{ $proyecto->estado_color }}" style="color: white;">
                                    {{ ucfirst(str_replace('_', ' ', $proyecto->estado)) }}
                                </span>
                            </td>
                            <td>
                                @php
                                    $prioridadColor = [
                                        'baja' => 'secondary',
                                        'media' => 'info',
                                        'alta' => 'warning',
                                        'critica' => 'danger'
                                    ];
                                @endphp
                                <span class="badge bg-{{ $prioridadColor[$proyecto->prioridad] ?? 'secondary' }}" style="color: white;">
                                    {{ ucfirst($proyecto->prioridad) }}
                                </span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="progress flex-fill me-2" style="height: 8px;">
                                        <div class="progress-bar" role="progressbar" style="width: {{ $proyecto->porcentaje_avance }}%"></div>
                                    </div>
                                    <span class="text-secondary small">{{ $proyecto->porcentaje_avance }}%</span>
                                </div>
                            </td>
                            <td>
                                @if($proyecto->presupuesto_estimado)
                                    ${{ number_format($proyecto->presupuesto_estimado, 0, ',', '.') }}
                                @else
                                    <span class="text-secondary">N/A</span>
                                @endif
                            </td>
                            <td>
                                @if($proyecto->fecha_inicio)
                                    {{ \Carbon\Carbon::parse($proyecto->fecha_inicio)->format('d/m/Y') }}
                                @else
                                    <span class="text-secondary">N/A</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    <a href="{{ route('proyectos.show', encrypt($proyecto->id)) }}" class="btn btn-sm btn-outline-info" aria-label="Ver detalles del proyecto" title="Ver detalles">
                                        <i class="ti ti-eye"></i>
                                    </a>
                                    <a href="{{ route('proyectos.edit', encrypt($proyecto->id)) }}" class="btn btn-sm btn-outline-warning" aria-label="Editar proyecto" title="Editar">
                                        <i class="ti ti-edit"></i>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="eliminarProyecto('{{ encrypt($proyecto->id) }}')" aria-label="Eliminar proyecto" title="Eliminar">
                                        <i class="ti ti-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center text-secondary py-5">
                                <i class="ti ti-folder-x" style="font-size: 3rem;"></i>
                                <div class="mt-2">No se encontraron proyectos</div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($proyectos->hasPages())
            <div class="card-footer">
                {{ $proyectos->links() }}
            </div>
            @endif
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
function eliminarProyecto(encryptedId) {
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
            form.action = `/admin/proyectos/${encryptedId}`;
            form.submit();
        }
    });
}
</script>
@endpush
