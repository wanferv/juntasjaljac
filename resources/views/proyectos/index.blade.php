@extends('layouts.tabler')

@section('content')
@php
    $activeJuntaId = session('active_junta_id');
    $activeJunta = $activeJuntaId ? $juntas->firstWhere('id', $activeJuntaId) : null;
    $hasViewAll1 = Auth::user()->can('menu_juntas_1.view_all');
    $hasViewAll2 = Auth::user()->can('menu_juntas_2.view_all');
    $isRestricted = !$hasViewAll1 && !$hasViewAll2;
@endphp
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
<div class="page-header d-print-none" x-data="proyectosAdmin()" x-init="init()">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <h2 class="page-title">
                    <i class="ti ti-building-community me-2"></i>Proyectos Comunitarios
                </h2>
                <div class="text-secondary mt-1">Gestión de proyectos de las juntas de acción comunal</div>
            </div>
            @if(session('active_junta_id'))
            <div class="col-auto">
                <div class="alert alert-info mb-0 d-flex align-items-center" style="padding: 0.75rem 1rem;">
                    <i class="ti ti-circle-check me-2"></i>
                    <div>
                        <strong>Junta Activa:</strong>
                        <span class="ms-1">{{ session('active_junta_name') }}</span>
                    </div>
                </div>
            </div>
            @endif
            <div class="col-auto ms-auto">
                <div class="btn-list">
                    <!-- Botones de Exportar unidos y pequeños -->
                    <div class="btn-group btn-group-sm me-2" role="group">
                        <button class="btn btn-outline-success" @click.prevent="exportar('excel')" data-bs-toggle="tooltip" title="Exportar a Excel">
                            <i class="ti ti-file-spreadsheet me-1"></i>
                            Excel
                        </button>
                        <button class="btn btn-outline-primary" @click.prevent="exportar('csv')" data-bs-toggle="tooltip" title="Exportar a CSV">
                            <i class="ti ti-file-text me-1"></i>
                            CSV
                        </button>
                        <button class="btn btn-outline-danger" @click.prevent="exportar('pdf')" data-bs-toggle="tooltip" title="Exportar a PDF">
                            <i class="ti ti-file-type-pdf me-1"></i>
                            PDF
                        </button>
                    </div>
                    
                    <a href="{{ route('proyectos.create') }}" class="btn btn-primary btn-sm">
                        <i class="ti ti-plus me-1"></i>
                        Nuevo Proyecto
                    </a>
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
                            <div class="h2 mb-0 mt-2" x-text="formatCurrency(estadisticas.presupuesto_total)"></div>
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
                            <div class="h2 mb-0 mt-2 text-green" x-text="formatCurrency(estadisticas.presupuesto_ejecutado)"></div>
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
                            <div class="h2 mb-0 mt-2" x-text="formatNumber(estadisticas.avance_promedio, 1) + '%'"></div>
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
                            <input type="text" class="form-control" placeholder="Título o descripción..." 
                                   x-model="filters.search" @input.debounce.500ms="buscar()">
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
                            <select class="form-select" x-model="filters.id_junta" @change="buscar()" style="{{ $isRestricted ? 'background-color: #e9ecef;' : '' }}" {{ $isRestricted ? 'disabled' : '' }}>
                                @if($isRestricted && $activeJunta)
                                    <option value="{{ $activeJunta->id }}" selected>{{ $activeJunta->name }}</option>
                                @else
                                    <option value="">Todas</option>
                                    @foreach($juntas as $junta)
                                    <option value="{{ $junta->id }}" {{ $activeJuntaId == $junta->id ? 'selected' : '' }}>{{ $junta->name }}</option>
                                    @endforeach
                                @endif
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
                                <i class="ti ti-x me-1"></i>Limpiar
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabla de proyectos -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Listado de Proyectos</h3>
                    <div x-show="loading" class="ms-auto spinner-border text-primary spinner-border-sm" role="status"></div>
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
                                        <div class="fw-bold" x-text="proyecto.titulo"></div>
                                        <div class="text-secondary small" x-text="truncate(proyecto.descripcion, 60)"></div>
                                    </td>
                                    <td>
                                        <span class="badge badge-outline text-secondary" x-text="proyecto.junta ? (proyecto.junta.tipo || 'JAC') : 'JAC'"></span>
                                        <span x-text="proyecto.junta_nombre"></span>
                                    </td>
                                    <td>
                                        <span class="badge" :class="`bg-${proyecto.estado_color}`" style="color: white;" x-text="proyecto.estado_formateado"></span>
                                    </td>
                                    <td>
                                        <span class="badge" :class="`bg-${getPrioridadColor(proyecto.prioridad)}`" style="color: white;" x-text="capitalize(proyecto.prioridad)"></span>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="progress flex-fill me-2" style="height: 8px;">
                                                <div class="progress-bar" role="progressbar" :style="`width: ${proyecto.porcentaje_avance}%`"></div>
                                            </div>
                                            <span class="text-secondary small" x-text="`${proyecto.porcentaje_avance}%`"></span>
                                        </div>
                                    </td>
                                    <td>
                                        <span x-text="proyecto.presupuesto_estimado ? formatCurrency(proyecto.presupuesto_estimado) : 'N/A'" :class="!proyecto.presupuesto_estimado ? 'text-secondary' : ''"></span>
                                    </td>
                                    <td>
                                        <span x-text="proyecto.fecha_inicio ? formatDate(proyecto.fecha_inicio) : 'N/A'" :class="!proyecto.fecha_inicio ? 'text-secondary' : ''"></span>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group" role="group">
                                            <a :href="`/admin/proyectos/${proyecto.encrypted_id}`" class="btn btn-sm btn-outline-info" aria-label="Ver detalles del proyecto" title="Ver detalles">
                                                <i class="ti ti-eye"></i>
                                            </a>
                                            <a :href="`/admin/proyectos/${proyecto.encrypted_id}/edit`" class="btn btn-sm btn-outline-warning" aria-label="Editar proyecto" title="Editar">
                                                <i class="ti ti-edit"></i>
                                            </a>
                                            <button type="button" class="btn btn-sm btn-outline-danger" @click="eliminarProyecto(proyecto.encrypted_id)" aria-label="Eliminar proyecto" title="Eliminar">
                                                <i class="ti ti-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </template>
                            
                            <tr x-show="proyectos.length === 0 && !loading">
                                <td colspan="9" class="text-center text-secondary py-5">
                                    <i class="ti ti-folder-x" style="font-size: 3rem;"></i>
                                    <div class="mt-2">No se encontraron proyectos</div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                
                <!-- Paginación -->
                <div class="card-footer" x-show="pagination.last_page > 1">
                    <nav>
                        <ul class="pagination justify-content-center mb-0">
                            <li class="page-item" :class="{ 'disabled': pagination.current_page === 1 }">
                                <a class="page-link" href="#" @click.prevent="cambiarPagina(pagination.current_page - 1)">
                                    <i class="ti ti-chevron-left"></i>
                                </a>
                            </li>
                            
                            <template x-for="page in paginas" :key="page">
                                <li class="page-item" :class="{ 'active': page === pagination.current_page }">
                                    <a class="page-link" href="#" @click.prevent="cambiarPagina(page)" x-text="page"></a>
                                </li>
                            </template>
                            
                            <li class="page-item" :class="{ 'disabled': pagination.current_page === pagination.last_page }">
                                <a class="page-link" href="#" @click.prevent="cambiarPagina(pagination.current_page + 1)">
                                    <i class="ti ti-chevron-right"></i>
                                </a>
                            </li>
                        </ul>
                    </nav>
                </div>
            </div>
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
function proyectosAdmin() {
    return {
        proyectos: @json($proyectos->items()),
        pagination: {
            current_page: {{ $proyectos->currentPage() }},
            last_page: {{ $proyectos->lastPage() }},
            per_page: {{ $proyectos->perPage() }},
            total: {{ $proyectos->total() }}
        },
        estadisticas: @json($estadisticas),
        filters: {
            search: '',
            estado: '',
            id_junta: '',
            categoria_id: '',
            page: 1
        },
        loading: false,

        init() {
            // Inicializar con los filtros de la URL si existen
            const urlParams = new URLSearchParams(window.location.search);
            this.filters.search = urlParams.get('buscar') || '';
            this.filters.estado = urlParams.get('estado') || '';
            this.filters.id_junta = urlParams.get('id_junta') || @json($isRestricted && $activeJunta ? $activeJunta->id : '');
            this.filters.categoria_id = urlParams.get('categoria_id') || '';
            
            // Si está restringido y tiene junta activa, buscar automáticamente
            @if($isRestricted && $activeJunta)
            if (this.filters.id_junta) {
                this.buscar();
            }
            @endif
            
            // Transformar datos iniciales si es necesario
            this.proyectos.forEach(p => {
                p.junta_nombre = p.junta ? p.junta.name : 'N/A';
                p.estado_formateado = p.estado.replace('_', ' ').charAt(0).toUpperCase() + p.estado.replace('_', ' ').slice(1);
                p.encrypted_id = '{{ encrypt(0) }}'.replace('{{ encrypt(0) }}', p.encrypted_id || ''); // Fallback si no viene del backend inicial
                // Nota: En la carga inicial, encrypted_id no viene en el objeto JSON por defecto de Laravel
                // Necesitamos asegurarnos de que el controlador lo envíe o generarlo aquí (lo cual no es posible por seguridad)
                // Solución: El controlador debe enviar los datos transformados o usamos una llamada AJAX inicial si faltan datos
            });
            
            // Como los datos iniciales vienen del blade direct, no tienen encrypted_id ni otros campos calculados en el JSON
            // Hacemos una búsqueda inicial para normalizar los datos
            this.buscar(1);
        },

        async buscar(page = 1) {
            this.loading = true;
            this.filters.page = page;

            try {
                const response = await fetch('{{ route('proyectos.buscar') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify(this.filters)
                });

                const data = await response.json();
                
                this.proyectos = data.proyectos;
                this.pagination = data.pagination;
                this.estadisticas = data.estadisticas;

            } catch (error) {
                console.error('Error al buscar proyectos:', error);
                // alert('Error al buscar proyectos');
            } finally {
                this.loading = false;
            }
        },

        cambiarPagina(page) {
            if (page < 1 || page > this.pagination.last_page || page === this.pagination.current_page) {
                return;
            }
            this.buscar(page);
        },

        limpiarFiltros() {
            this.filters.search = '';
            this.filters.estado = '';
            this.filters.id_junta = '';
            this.filters.categoria_id = '';
            this.buscar(1);
        },
        
        exportar(tipo) {
            // Construir URL con filtros actuales
            let url = '';
            if (tipo === 'excel') url = '{{ route("proyectos.export.excel") }}';
            if (tipo === 'csv') url = '{{ route("proyectos.export.csv") }}';
            if (tipo === 'pdf') url = '{{ route("proyectos.export.pdf") }}';
            
            const params = new URLSearchParams();
            if (this.filters.search) params.append('search', this.filters.search);
            if (this.filters.estado) params.append('estado', this.filters.estado);
            if (this.filters.id_junta) params.append('id_junta', this.filters.id_junta);
            if (this.filters.categoria_id) params.append('categoria_id', this.filters.categoria_id);
            
            window.location.href = `${url}?${params.toString()}`;
        },

        getBorderColor(estado) {
            const colors = {
                'en_ejecucion': '#0054a6',
                'completado': '#2fb344',
                'planificacion': '#6c757d',
                'aprobado': '#fd7e14'
            };
            return colors[estado] || '#ffc107';
        },

        getPrioridadColor(prioridad) {
            const colors = {
                'baja': 'secondary',
                'media': 'info',
                'alta': 'warning',
                'critica': 'danger'
            };
            return colors[prioridad] || 'secondary';
        },
        
        formatCurrency(value) {
            return new Intl.NumberFormat('es-CO', { style: 'currency', currency: 'COP', maximumFractionDigits: 0 }).format(value);
        },
        
        formatNumber(value, decimals = 0) {
            return parseFloat(value).toFixed(decimals);
        },
        
        formatDate(dateString) {
            if (!dateString) return 'N/A';
            const date = new Date(dateString);
            return date.toLocaleDateString('es-CO');
        },
        
        capitalize(text) {
            if (!text) return '';
            return text.charAt(0).toUpperCase() + text.slice(1);
        },
        
        truncate(text, length) {
            if (!text) return '';
            return text.length > length ? text.substring(0, length) + '...' : text;
        },

        get paginas() {
            const pages = [];
            const current = this.pagination.current_page;
            const last = this.pagination.last_page;
            
            pages.push(1);
            
            for (let i = Math.max(2, current - 1); i <= Math.min(last - 1, current + 1); i++) {
                if (!pages.includes(i)) {
                    pages.push(i);
                }
            }
            
            if (last > 1 && !pages.includes(last)) {
                pages.push(last);
            }
            
            return pages;
        }
    };
}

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
