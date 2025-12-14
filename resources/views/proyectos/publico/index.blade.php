@extends('layouts.tabler')

@section('content')
<div class="container-xl py-4" x-data="proyectosPublicos()" x-init="init()">
    <div class="page-header d-print-none mb-3">
        <div class="row align-items-center">
            <div class="col">
                <h2 class="page-title">
                    <i class="ti ti-building-community me-2"></i>
                    Proyectos Comunitarios
                </h2>
                <p class="text-muted">Conoce los proyectos en ejecución en tu comunidad</p>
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
        </div>
    </div>

    <!-- Filtros -->
    <div class="card mb-3">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Buscar</label>
                    <input type="text" 
                           class="form-control" 
                           placeholder="Buscar proyectos..." 
                           x-model="filters.search"
                           @input.debounce.500ms="buscar()">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Estado</label>
                    <select class="form-select" x-model="filters.estado" @change="buscar()">
                        <option value="">Todos los estados</option>
                        <option value="planificacion">Planificación</option>
                        <option value="aprobado">Aprobado</option>
                        <option value="en_ejecucion">En Ejecución</option>
                        <option value="completado">Completado</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Junta</label>
                    <select class="form-select" x-model="filters.id_junta" @change="buscar()">
                        <option value="">Todas las juntas</option>
                        @foreach($juntas as $junta)
                        <option value="{{ $junta->id }}">{{ $junta->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="button" class="btn btn-secondary w-100" @click="limpiarFiltros()">
                        <i class="ti ti-x me-1"></i>
                        Limpiar
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Loading spinner -->
    <div x-show="loading" class="text-center py-5">
        <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Cargando...</span>
        </div>
        <p class="text-muted mt-2">Buscando proyectos...</p>
    </div>

    <!-- Grid de proyectos -->
    <div x-show="!loading" class="row row-cards">
        <template x-for="proyecto in proyectos" :key="proyecto.id">
            <div class="col-md-6 col-lg-4">
                <div class="card h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="badge" :class="`bg-${proyecto.estado_color}`" style="color: white;">
                                <span x-text="proyecto.estado.replace('_', ' ').charAt(0).toUpperCase() + proyecto.estado.replace('_', ' ').slice(1)"></span>
                            </span>
                            <span class="text-muted small" x-text="`${proyecto.porcentaje_avance}% completado`"></span>
                        </div>
                        
                        <h3 class="card-title mb-2">
                            <a :href="`/proyectos/${proyecto.id_encrypted}`" class="text-reset" x-text="proyecto.titulo"></a>
                        </h3>
                        
                        <p class="text-muted small mb-2">
                            <i class="ti ti-users me-1"></i>
                            <span x-text="proyecto.junta ? proyecto.junta.name : 'N/A'"></span>
                        </p>
                        
                        <template x-if="proyecto.categorias && proyecto.categorias.length > 0">
                            <div class="mb-2">
                                <template x-for="categoria in proyecto.categorias" :key="categoria.id">
                                    <span class="badge me-1" :style="`background-color: ${categoria.color || '#6c757d'}; color: white;`">
                                        <i :class="`ti ti-${categoria.icono} me-1`" x-show="categoria.icono"></i>
                                        <span x-text="categoria.nombre"></span>
                                    </span>
                                </template>
                            </div>
                        </template>
                        
                        <p class="text-muted small mb-3" x-text="truncate(proyecto.descripcion, 120)"></p>
                        
                        <!-- Barra de progreso -->
                        <div class="progress mb-3" style="height: 8px;">
                            <div class="progress-bar" 
                                 :class="`bg-${proyecto.estado_color}`"
                                 role="progressbar" 
                                 :style="`width: ${proyecto.porcentaje_avance}%`"
                                 :aria-valuenow="proyecto.porcentaje_avance" 
                                 aria-valuemin="0" 
                                 aria-valuemax="100">
                            </div>
                        </div>
                        
                        <!-- Calificación y comentarios -->
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <template x-for="i in 5" :key="i">
                                    <i :class="i <= proyecto.calificacion_promedio ? 'ti ti-star-filled' : 'ti ti-star'" class="text-warning"></i>
                                </template>
                                <span class="text-muted small">(<span x-text="proyecto.total_calificaciones"></span>)</span>
                            </div>
                            <div class="text-muted small">
                                <i class="ti ti-message-circle me-1"></i>
                                <span x-text="proyecto.total_comentarios"></span>
                            </div>
                        </div>
                        
                        <div class="text-center">
                            <a :href="`/proyectos/${proyecto.id_encrypted}`" class="text-primary fw-bold">
                                Ver detalles del proyecto →
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </template>

        <!-- No hay resultados -->
        <div x-show="proyectos.length === 0" class="col-12">
            <div class="card">
                <div class="card-body text-center py-5">
                    <i class="ti ti-folder-off text-muted" style="font-size: 3rem;"></i>
                    <p class="text-muted mt-3 mb-0">No se encontraron proyectos</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Paginación -->
    <div x-show="!loading && pagination.last_page > 1" class="mt-4">
        <nav>
            <ul class="pagination justify-content-center">
                <li class="page-item" :class="{ 'disabled': pagination.current_page === 1 }">
                    <a class="page-link" href="#" @click.prevent="cambiarPagina(pagination.current_page - 1)">
                        <i class="ti ti-chevron-left"></i>
                        Anterior
                    </a>
                </li>
                
                <template x-for="page in paginas" :key="page">
                    <li class="page-item" :class="{ 'active': page === pagination.current_page }">
                        <a class="page-link" href="#" @click.prevent="cambiarPagina(page)" x-text="page"></a>
                    </li>
                </template>
                
                <li class="page-item" :class="{ 'disabled': pagination.current_page === pagination.last_page }">
                    <a class="page-link" href="#" @click.prevent="cambiarPagina(pagination.current_page + 1)">
                        Siguiente
                        <i class="ti ti-chevron-right"></i>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</div>

@push('scripts')
<script>
function proyectosPublicos() {
    return {
        proyectos: @json($proyectos->items()),
        pagination: {
            current_page: {{ $proyectos->currentPage() }},
            last_page: {{ $proyectos->lastPage() }},
            per_page: {{ $proyectos->perPage() }},
            total: {{ $proyectos->total() }}
        },
        filters: {
            search: '',
            estado: '',
            id_junta: '',
            page: 1
        },
        loading: false,

        init() {
            // Inicializar con los filtros de la URL si existen
            const urlParams = new URLSearchParams(window.location.search);
            this.filters.search = urlParams.get('search') || '';
            this.filters.estado = urlParams.get('estado') || '';
            this.filters.id_junta = urlParams.get('id_junta') || '';
        },

        async buscar(page = 1) {
            this.loading = true;
            this.filters.page = page;

            try {
                const response = await fetch('{{ route('proyectos.publico.buscar') }}', {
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

            } catch (error) {
                console.error('Error al buscar proyectos:', error);
                alert('Error al buscar proyectos. Por favor, intenta de nuevo.');
            } finally {
                this.loading = false;
            }
        },

        cambiarPagina(page) {
            if (page < 1 || page > this.pagination.last_page || page === this.pagination.current_page) {
                return;
            }
            this.buscar(page);
            window.scrollTo({ top: 0, behavior: 'smooth' });
        },

        limpiarFiltros() {
            this.filters.search = '';
            this.filters.estado = '';
            this.filters.id_junta = '';
            this.buscar(1);
        },

        truncate(text, length) {
            if (!text) return '';
            return text.length > length ? text.substring(0, length) + '...' : text;
        },

        get paginas() {
            const pages = [];
            const current = this.pagination.current_page;
            const last = this.pagination.last_page;
            
            // Mostrar siempre primera página
            pages.push(1);
            
            // Páginas alrededor de la actual
            for (let i = Math.max(2, current - 1); i <= Math.min(last - 1, current + 1); i++) {
                if (!pages.includes(i)) {
                    pages.push(i);
                }
            }
            
            // Mostrar siempre última página
            if (last > 1 && !pages.includes(last)) {
                pages.push(last);
            }
            
            return pages;
        }
    };
}
</script>
@endpush
@endsection
