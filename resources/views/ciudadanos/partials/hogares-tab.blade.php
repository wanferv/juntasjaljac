{{-- Tab de Gestión de Hogares --}}
<div class="tab-pane fade" id="tab-hogares" role="tabpanel" x-data="hogaresManager()" x-init="init()">
    <div class="row">
        <div class="col-12">
            <!-- Card de Filtros de Hogares -->
            <div class="card filters-card mb-4" 
                 x-show="showFilters" 
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 transform -translate-y-2"
                 x-transition:enter-end="opacity-100 transform translate-y-0"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 transform translate-y-0"
                 x-transition:leave-end="opacity-0 transform -translate-y-2"
                 x-cloak>
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-filter me-2"></i>Filtros de Búsqueda de Hogares
                        </h5>
                        <button class="btn btn-sm btn-outline-secondary" @click="clearFilters()">
                            <i class="fas fa-times me-1"></i>Limpiar
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <!-- Filtro por ID del Hogar -->
                        <div class="col-md-3">
                            <div class="form-floating">
                                <input type="number" class="form-control" id="filter_hogar_id" 
                                       x-model="filters.id" @input.debounce.300ms="loadHogares(1)"
                                       placeholder="ID del Hogar">
                                <label for="filter_hogar_id">ID del Hogar</label>
                            </div>
                        </div>
                        
                        <!-- Filtro por Cabeza de Hogar -->
                        <div class="col-md-4">
                            <div class="form-floating">
                                <input type="text" class="form-control" id="filter_cabeza_hogar"
                                       x-model="filters.cabeza_hogar" @input.debounce.500ms="loadHogares(1)"
                                       placeholder="Nombre de la Cabeza de Hogar">
                                <label for="filter_cabeza_hogar">Cabeza de Hogar</label>
                            </div>
                        </div>
                        
                        <!-- Filtro por Ubicación -->
                        <div class="col-md-3">
                            <div class="form-floating">
                                <select class="form-select" id="filter_ciudad" x-model="filters.ciudad_id" 
                                        @change="loadHogares(1)">
                                    <option value="">Todas las ciudades</option>
                                    <template x-for="ciudad in catalogos.ciudades" :key="ciudad.id">
                                        <option :value="ciudad.id" x-text="ciudad.nombre"></option>
                                    </template>
                                </select>
                                <label for="filter_ciudad">Ciudad</label>
                            </div>
                        </div>
                        
                        <!-- Filtro por Número de Miembros -->
                        <div class="col-md-2">
                            <div class="form-floating">
                                <select class="form-select" id="filter_miembros" x-model="filters.num_miembros" 
                                        @change="loadHogares(1)">
                                    <option value="">Cualquier cantidad</option>
                                    <option value="1">1 miembro</option>
                                    <option value="2-3">2-3 miembros</option>
                                    <option value="4-5">4-5 miembros</option>
                                    <option value="6+">6+ miembros</option>
                                </select>
                                <label for="filter_miembros">Miembros</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card Principal de Hogares -->
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center">
                        <h3 class="card-title mb-0">
                            <i class="fas fa-home me-2 text-primary"></i>Gestión de Hogares
                        </h3>
                        <span class="form-help ms-2" data-bs-toggle="popover" data-bs-placement="top"
                              data-bs-html="true" data-bs-content="<p><strong>Gestión de Hogares:</strong></p><ul><li><strong>Ver:</strong> Consulta los detalles y miembros de cada hogar</li><li><strong>Crear:</strong> Forma nuevos hogares asignando cabezas de hogar</li><li><strong>Editar:</strong> Modifica la composición y datos del hogar</li><li><strong>Eliminar:</strong> Desactiva hogares (requiere confirmación)</li></ul><p><em>Cada hogar debe tener una cabeza de hogar y puede incluir múltiples miembros.</em></p>">?</span>
                    </div>
                    <div class="d-flex gap-2">
                        <!-- Contador de filtros activos -->
                        <button class="btn btn-outline-info btn-sm position-relative" @click="showFilters = !showFilters">
                            <i class="fas fa-filter"></i>
                            Filtros
                            <span x-show="getActiveFiltersCount() > 0" 
                                  class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                                  x-text="getActiveFiltersCount()"></span>
                        </button>
                        
                        <button class="btn btn-success btn-sm" @click="abrirModalCrearHogar()">
                            <i class="fas fa-plus me-1"></i>Nuevo Hogar
                        </button>
                        
                        <button class="btn btn-outline-primary btn-sm" @click="exportHogares()">
                            <i class="fas fa-download me-1"></i>Exportar
                        </button>
                    </div>
                </div>

                <div class="card-body">
                    <!-- Barra de búsqueda rápida -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-search"></i>
                                </span>
                                <input type="text" class="form-control" 
                                       placeholder="Buscar hogares por ID, cabeza de hogar o dirección..."
                                       x-model="search" @input.debounce.500ms="loadHogares(1)">
                            </div>
                        </div>
                        <div class="col-md-6 d-flex justify-content-end align-items-center">
                            <small class="text-muted me-3">
                                Mostrando <span x-text="pagination.from"></span> a <span x-text="pagination.to"></span> 
                                de <span x-text="pagination.total"></span> hogares
                            </small>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="showAllColumnsHogares" 
                                       x-model="showAllColumns">
                                <label class="form-check-label" for="showAllColumnsHogares">
                                    Todas las columnas
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Estado de carga -->
                    <div x-show="loading" class="text-center py-4">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Cargando...</span>
                        </div>
                        <p class="mt-2 text-muted">Cargando hogares...</p>
                    </div>

                    <!-- Tabla de Hogares -->
                    <div x-show="!loading" class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Cabeza de Hogar</th>
                                    <th>Identificación</th>
                                    <th x-show="showAllColumns">Teléfono</th>
                                    <th>Miembros</th>
                                    <th x-show="showAllColumns">Dirección</th>
                                    <th x-show="showAllColumns">Ciudad</th>
                                    <th>Fecha Creación</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template x-for="hogar in hogares" :key="hogar.id">
                                    <tr>
                                        <td>
                                            <strong x-text="hogar.id"></strong>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar avatar-sm me-2">
                                                    <span class="avatar-initial bg-primary rounded" 
                                                          x-text="hogar.cabeza_iniciales || 'H'"></span>
                                                </div>
                                                <div>
                                                    <strong x-text="formatNombre(hogar.cabeza_hogar_nombre)"></strong>
                                                </div>
                                            </div>
                                        </td>
                                        <td x-text="hogar.cabeza_identificacion"></td>
                                        <td x-show="showAllColumns" x-text="hogar.cabeza_telefono || '-'"></td>
                                        <td>
                                            <span class="badge bg-info text-white">
                                                <i class="fas fa-users me-1"></i>
                                                <span x-text="hogar.total_miembros"></span>
                                            </span>
                                        </td>
                                        <td x-show="showAllColumns" x-text="hogar.direccion || '-'"></td>
                                        <td x-show="showAllColumns" x-text="hogar.ciudad_nombre || '-'"></td>
                                        <td x-text="formatFecha(hogar.created_at)"></td>
                                        <td>
                                            <span class="badge" 
                                                  :class="hogar.activo ? 'bg-success' : 'bg-danger'"
                                                  x-text="hogar.activo ? 'Activo' : 'Inactivo'"></span>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <button class="btn btn-sm btn-outline-primary" 
                                                        @click="verDetallesHogar(hogar)"
                                                        data-bs-toggle="tooltip" title="Ver detalles">
                                                    <i class="ti ti-eye"></i>
                                                </button>
                                                <button class="btn btn-sm btn-outline-success" 
                                                        @click="editarHogar(hogar)"
                                                        data-bs-toggle="tooltip" title="Editar hogar">
                                                    <i class="ti ti-edit"></i>
                                                </button>
                                                <button class="btn btn-sm btn-outline-warning" 
                                                        @click="gestionarMiembros(hogar)"
                                                        data-bs-toggle="tooltip" title="Gestionar miembros">
                                                    <i class="ti ti-users"></i>
                                                </button>
                                                <button class="btn btn-sm" 
                                                        :class="hogar.activo ? 'btn-outline-danger' : 'btn-outline-success'"
                                                        @click="toggleEstadoHogar(hogar)"
                                                        data-bs-toggle="tooltip" 
                                                        :title="hogar.activo ? 'Desactivar hogar' : 'Activar hogar'">
                                                    <i :class="hogar.activo ? 'ti ti-ban' : 'ti ti-check'"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                </template>
                                
                                <!-- Estado vacío -->
                                <tr x-show="hogares.length === 0 && !loading">
                                    <td colspan="10" class="text-center py-4">
                                        <div class="empty-state">
                                            <i class="fas fa-home fa-3x text-muted mb-3"></i>
                                            <h5 class="text-muted">No se encontraron hogares</h5>
                                            <p class="text-muted">No hay hogares que coincidan con los criterios de búsqueda.</p>
                                            <button class="btn btn-primary" @click="abrirModalCrearHogar()">
                                                <i class="fas fa-plus me-1"></i>Crear Primer Hogar
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Paginación -->
                    <div x-show="!loading && hogares.length > 0" class="d-flex justify-content-between align-items-center mt-3">
                        <div>
                            <small class="text-muted">
                                Página <span x-text="pagination.current_page"></span> de <span x-text="pagination.last_page"></span>
                            </small>
                        </div>
                        <nav>
                            <ul class="pagination pagination-sm mb-0">
                                <li class="page-item" :class="{ 'disabled': pagination.current_page <= 1 }">
                                    <button class="page-link" @click="changePage(pagination.current_page - 1)">
                                        <i class="fas fa-chevron-left"></i>
                                    </button>
                                </li>
                                
                                <template x-for="page in getPageNumbers()" :key="page">
                                    <li class="page-item" :class="{ 'active': page === pagination.current_page }">
                                        <button class="page-link" @click="changePage(page)" x-text="page"></button>
                                    </li>
                                </template>
                                
                                <li class="page-item" :class="{ 'disabled': pagination.current_page >= pagination.last_page }">
                                    <button class="page-link" @click="changePage(pagination.current_page + 1)">
                                        <i class="fas fa-chevron-right"></i>
                                    </button>
                                </li>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal para Crear/Editar Hogar -->
<div class="modal fade" id="hogarModal" tabindex="-1" x-data="hogarFormManager()">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-home me-2"></i>
                    <span x-text="editMode ? 'Editar Hogar' : 'Crear Nuevo Hogar'"></span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            
            <div class="modal-body">
                <form @submit.prevent="saveHogar()">
                    <!-- Sección Cabeza de Hogar -->
                    <div class="ciud-section-card">
                        <div class="ciud-section-header">
                            <i class="fas fa-user-tie"></i> Cabeza de Hogar
                            <span class="form-help ms-2" data-bs-toggle="popover" data-bs-placement="top"
                                  data-bs-html="true" data-bs-content="<p><strong>Cabeza de Hogar:</strong></p><p>Selecciona el ciudadano que será responsable del hogar. Esta persona tendrá permisos administrativos sobre el hogar.</p><ul><li>Puede agregar y remover miembros</li><li>Es el contacto principal</li><li>No puede auto-removerse del hogar</li></ul>">?</span>
                        </div>
                        <div class="ciud-section-body">
                            <div class="row g-3">
                                <div class="col-md-12">
                                    <div class="form-floating">
                                        <select class="form-select" id="cabeza_hogar_id" x-model="form.cabeza_hogar_id" 
                                                :class="{ 'is-invalid': errors.cabeza_hogar_id }" required>
                                            <option value="">Seleccionar Cabeza de Hogar</option>
                                            <template x-for="ciudadano in ciudadanosDisponibles" :key="ciudadano.id">
                                                <option :value="ciudadano.id" x-text="ciudadano.nombre_completo + ' - ' + ciudadano.identificacion"></option>
                                            </template>
                                        </select>
                                        <label for="cabeza_hogar_id">Cabeza de Hogar *</label>
                                        <div x-show="errors.cabeza_hogar_id" class="invalid-feedback" x-text="errors.cabeza_hogar_id"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Sección Información Adicional del Hogar -->
                    <div class="ciud-section-card">
                        <div class="ciud-section-header">
                            <i class="fas fa-info-circle"></i> Información del Hogar
                            <span class="form-help ms-2" data-bs-toggle="popover" data-bs-placement="top"
                                  data-bs-html="true" data-bs-content="<p><strong>Información Adicional:</strong></p><p>Datos complementarios sobre el hogar para mejor identificación y gestión.</p><ul><li><strong>Dirección:</strong> Ubicación física del hogar</li><li><strong>Observaciones:</strong> Notas importantes sobre el hogar</li></ul>">?</span>
                        </div>
                        <div class="ciud-section-body">
                            <div class="row g-3">
                                <div class="col-md-8">
                                    <div class="form-floating">
                                        <input type="text" class="form-control" id="direccion_hogar" 
                                               x-model="form.direccion" placeholder="Dirección del hogar">
                                        <label for="direccion_hogar">Dirección del Hogar</label>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-floating">
                                        <select class="form-select" id="estado_hogar" x-model="form.activo">
                                            <option value="1">Activo</option>
                                            <option value="0">Inactivo</option>
                                        </select>
                                        <label for="estado_hogar">Estado</label>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-floating">
                                        <textarea class="form-control" id="observaciones_hogar" 
                                                  x-model="form.observaciones" placeholder="Observaciones"
                                                  style="height: 80px;"></textarea>
                                        <label for="observaciones_hogar">Observaciones</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" @click="saveHogar()" :disabled="saving">
                    <span x-show="!saving">
                        <i :class="editMode ? 'fas fa-save' : 'fas fa-plus'" class="me-1"></i>
                        <span x-text="editMode ? 'Actualizar' : 'Crear'"></span> Hogar
                    </span>
                    <span x-show="saving">
                        <i class="fas fa-spinner fa-spin me-1"></i>Guardando...
                    </span>
                </button>
            </div>
        </div>
    </div>
</div>

<script>
// Estilos adicionales para integración con el tema existente
document.addEventListener('DOMContentLoaded', function() {
    // Agregar estilos específicos para el tab de hogares
    const style = document.createElement('style');
    style.textContent = `
        #tab-hogares .filters-card {
            background: linear-gradient(145deg, #ffffff, #f8f9fa);
            border: 1px solid #e9ecef;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08), 0 1px 3px rgba(0,0,0,0.06);
        }
        
        #tab-hogares .avatar-initial {
            width: 32px;
            height: 32px;
            font-size: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            font-weight: 600;
        }
        
        #tab-hogares .table-responsive {
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }
        
        #tab-hogares .badge {
            font-size: 0.75rem;
            padding: 0.35em 0.65em;
        }
        
        #tab-hogares .btn-group .btn {
            border-radius: 0;
            border-right: 1px solid rgba(255,255,255,0.2);
            padding: 0.25rem 0.5rem;
            font-size: 0.75rem;
        }
        
        #tab-hogares .btn-group .btn:first-child {
            border-top-left-radius: 0.375rem;
            border-bottom-left-radius: 0.375rem;
        }
        
        #tab-hogares .btn-group .btn:last-child {
            border-right: none;
            border-top-right-radius: 0.375rem;
            border-bottom-right-radius: 0.375rem;
        }
        
        #tab-hogares .empty-state {
            padding: 3rem 2rem;
        }
        
        #tab-hogares .empty-state i {
            color: #6c757d;
            margin-bottom: 1rem;
        }
        
        /* ========== ESTILOS TABLAS INSPIRADOS EN COMUNIDADES ========== */
        #tab-hogares .table {
            font-family: -webkit-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            font-size: 0.875rem;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }
        
        #tab-hogares .table thead th {
            background: #f8f9fa;
            color: #495057;
            font-weight: 500;
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border: none;
            padding: 1rem 0.75rem;
        }
        
        #tab-hogares .table tbody tr {
            transition: all 0.3s ease;
            border: none;
        }
        
        #tab-hogares .table tbody tr:hover {
            background: linear-gradient(145deg, #ffffff, #f8f9fa);
            transform: translateX(3px);
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        #tab-hogares .table tbody td {
            padding: 1rem 0.75rem;
            border: none;
            border-bottom: 1px solid #f0f0f0;
            font-size: 0.8rem;
            color: #495057;
            font-weight: 400;
            vertical-align: middle;
        }
        
        #tab-hogares .table tbody tr:last-child td {
            border-bottom: none;
        }
        
        /* Títulos principales (nombres de cabeza de hogar) */
        #tab-hogares .table tbody td:nth-child(2) strong {
            font-size: 0.8rem;
            font-weight: 500;
            color: #667eea;
            display: block;
        }
        
        /* IDs de hogares destacados */
        #tab-hogares .table tbody td:first-child strong {
            font-weight: 500;
            color: #667eea;
            font-size: 0.8rem;
        }
        
        /* Texto secundario (identificaciones, teléfonos) */
        #tab-hogares .table tbody td:nth-child(3),
        #tab-hogares .table tbody td:nth-child(4) {
            font-size: 0.8rem;
            color: #6c757d;
            font-weight: 400;
        }
        
        /* Badges con tipografía de comunidades */
        #tab-hogares .table .badge {
            font-weight: 600;
            font-size: 0.85rem;
            padding: 0.4rem 0.8rem;
            border-radius: 50px;
        }
        
        /* Botones con estilo compacto */
        #tab-hogares .table .btn-sm {
            font-size: 0.75rem;
            padding: 0.25rem 0.5rem;
            font-weight: 400;
            transition: all 0.2s ease;
            min-width: 28px;
            height: 28px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        
        #tab-hogares .table .btn-sm:hover {
            transform: none;
            box-shadow: none;
        }
        
        #tab-hogares .table .btn-sm i {
            font-size: 0.85rem;
        }
        
        /* Texto pequeño para fechas y detalles */
        #tab-hogares .table tbody td:nth-child(8) {
            font-size: 0.8rem;
            color: #6c757d;
        }
        
        /* Avatar iniciales con tipografía consistente */
        #tab-hogares .avatar-initial {
            font-size: 0.75rem;
            font-weight: 600;
            color: white;
        }
        
        /* Ajustes móviles */
        @media (max-width: 768px) {
            #tab-hogares .table {
                font-size: 0.875rem;
            }
            
            #tab-hogares .table tbody td {
                padding: 0.75rem 0.5rem;
            }
            
            #tab-hogares .table thead th {
                padding: 0.75rem 0.5rem;
                font-size: 0.8rem;
            }
            
            #tab-hogares .table tbody td:nth-child(2) strong {
                font-size: 1.1rem;
            }
        }
    `;
    document.head.appendChild(style);
});

function hogaresManager() {
    return {
        // Estado
        loading: false,
        showAllColumns: false,
        showFilters: false,
        initStarted: false, // Flag para evitar doble inicialización

        // Datos
        hogares: [],
        catalogos: {
            ciudades: []
        },

        // Búsqueda y filtros
        search: '',
        filters: {
            id: '',
            cabeza_hogar: '',
            ciudad_id: '',
            num_miembros: ''
        },

        // Paginación
        pagination: {
            current_page: 1,
            last_page: 1,
            total: 0,
            from: 0,
            to: 0
        },

        // URLs API
        apiUrls: {
            index: '/api/v1/hogares',
            store: '/api/v1/hogares',
            show: '/api/v1/hogares/{id}',
            update: '/api/v1/hogares/{id}',
            delete: '/api/v1/hogares/{id}',
            toggleEstado: '/api/v1/hogares/{id}/toggle-estado',
            miembros: '/api/v1/hogares/{id}/miembros'
        },

        async init() {
            // Evitar doble inicialización
            if (this.initStarted) {
                return;
            }
            this.initStarted = true;
            
            await this.loadCatalogos();
            await this.loadHogares();
            this.initTooltips();
            
            // Exponer instancia globalmente para comunicación entre componentes
            window.hogaresManagerInstance = this;
        },

        async loadCatalogos() {
            try {
                const response = await fetch('/api/v1/catalogos/ciudades', {
                    headers: { 'Authorization': 'Bearer ' + this.getToken() }
                });
                const data = await response.json();
                if (data.success) {
                    this.catalogos.ciudades = data.data;
                }
            } catch (e) {
                console.error('Error cargando catálogos:', e);
            }
        },

        async loadHogares(page = 1) {
            this.loading = true;
            try {
                const params = new URLSearchParams({
                    page: page,
                    per_page: 15,
                    search: this.search,
                    ...this.filters
                });

                const response = await fetch(`${this.apiUrls.index}?${params}`, {
                    headers: { 
                        'Authorization': 'Bearer ' + this.getToken(),
                        'Accept': 'application/json'
                    }
                });

                if (!response.ok) {
                    throw new Error(`Error ${response.status}: ${response.statusText}`);
                }

                const data = await response.json();
                if (data.success) {
                    this.hogares = data.data.data || [];
                    this.pagination = {
                        current_page: data.data.current_page,
                        last_page: data.data.last_page,
                        total: data.data.total,
                        from: data.data.from,
                        to: data.data.to
                    };
                }
            } catch (e) {
                console.error('Error cargando hogares:', e);
                this.showToast('Error', 'Error al cargar hogares: ' + e.message, 'error');
                this.hogares = [];
            } finally {
                this.loading = false;
            }
        },

        changePage(page) {
            if (page >= 1 && page <= this.pagination.last_page && page !== this.pagination.current_page) {
                this.loadHogares(page);
            }
        },

        getPageNumbers() {
            const current = this.pagination.current_page;
            const last = this.pagination.last_page;
            const range = [];
            const showRange = 2;
            
            for (let i = Math.max(1, current - showRange); i <= Math.min(last, current + showRange); i++) {
                range.push(i);
            }
            return range;
        },

        clearFilters() {
            this.search = '';
            this.filters = {
                id: '',
                cabeza_hogar: '',
                ciudad_id: '',
                num_miembros: ''
            };
            this.loadHogares(1);
        },

        getActiveFiltersCount() {
            let count = 0;
            if (this.search) count++;
            Object.values(this.filters).forEach(value => {
                if (value) count++;
            });
            return count;
        },

        async verDetallesHogar(hogar) {
            try {
                // Usar el modal de detalle existente pero adaptado para hogares
                const response = await fetch(`${this.apiUrls.miembros.replace('{id}', hogar.id)}`, {
                    headers: { 
                        'Authorization': 'Bearer ' + this.getToken(),
                        'Accept': 'application/json'
                    }
                });

                if (!response.ok) {
                    throw new Error(`Error ${response.status}: ${response.statusText}`);
                }

                const data = await response.json();
                
                if (data.success) {
                    let miembrosHtml = '<div class="list-group">';
                    
                    data.data.forEach(miembro => {
                        const badgeClass = miembro.es_cabeza ? 'bg-primary' : 'bg-secondary';
                        const tipoMiembro = miembro.es_cabeza ? 'Cabeza de Hogar' : (miembro.tipo_miembro || 'Miembro');
                        
                        miembrosHtml += `
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">${miembro.nombre_completo}</h6>
                                    <p class="mb-1 text-muted small">${miembro.numero_identificacion}</p>
                                    ${miembro.telefono ? `<small class="text-muted">${miembro.telefono}</small>` : ''}
                                </div>
                                <div class="text-end">
                                    <span class="badge ${badgeClass} text-white">${tipoMiembro}</span>
                                </div>
                            </div>
                        `;
                    });
                    
                    miembrosHtml += '</div>';
                    
                    Swal.fire({
                        title: `<i class="fas fa-home"></i> Hogar #${hogar.id}`,
                        html: `
                            <div class="text-start">
                                <h6 class="text-primary mb-3">Información del Hogar</h6>
                                <p><strong>Cabeza de Hogar:</strong> ${hogar.cabeza_hogar_nombre}</p>
                                <p><strong>Total de Miembros:</strong> ${hogar.total_miembros}</p>
                                <p><strong>Dirección:</strong> ${hogar.direccion || 'No especificada'}</p>
                                <hr>
                                <h6 class="text-primary mb-3">Miembros</h6>
                                ${miembrosHtml}
                            </div>
                        `,
                        width: '700px',
                        showCloseButton: true,
                        showConfirmButton: false,
                        customClass: {
                            popup: 'text-start'
                        }
                    });
                }
            } catch (error) {
                console.error('Error obteniendo detalles del hogar:', error);
                this.showToast('Error', 'No se pudieron obtener los detalles del hogar', 'error');
            }
        },

        abrirModalCrearHogar() {
            // Abrir modal de creación
            const modal = new bootstrap.Modal(document.getElementById('hogarModal'));
            modal.show();
        },

        async editarHogar(hogar) {
            try {
                // Cargar datos del hogar para editar
                const response = await fetch(this.apiUrls.show.replace('{id}', hogar.id), {
                    headers: { 
                        'Authorization': 'Bearer ' + this.getToken(),
                        'Accept': 'application/json'
                    }
                });

                if (!response.ok) {
                    throw new Error(`Error ${response.status}: ${response.statusText}`);
                }

                const data = await response.json();
                if (data.success) {
                    // Pasar datos al modal de edición
                    if (window.hogarFormManagerInstance) {
                        window.hogarFormManagerInstance.editMode = true;
                        window.hogarFormManagerInstance.form = {
                            id: data.data.id,
                            cabeza_hogar_id: data.data.cabeza_hogar_id,
                            direccion: data.data.direccion || '',
                            observaciones: data.data.observaciones || '',
                            activo: data.data.activo ? 1 : 0
                        };
                    }
                    
                    const modal = new bootstrap.Modal(document.getElementById('hogarModal'));
                    modal.show();
                }
            } catch (error) {
                console.error('Error cargando hogar para editar:', error);
                this.showToast('Error', 'No se pudo cargar la información del hogar', 'error');
            }
        },

        async gestionarMiembros(hogar) {
            try {
                // Mostrar modal con gestión de miembros
                const response = await fetch(`${this.apiUrls.miembros.replace('{id}', hogar.id)}`, {
                    headers: { 
                        'Authorization': 'Bearer ' + this.getToken(),
                        'Accept': 'application/json'
                    }
                });

                if (!response.ok) {
                    throw new Error(`Error ${response.status}: ${response.statusText}`);
                }

                const data = await response.json();
                
                if (data.success) {
                    let miembrosHtml = '<div class="list-group mb-3">';
                    
                    data.data.forEach(miembro => {
                        const badgeClass = miembro.es_cabeza ? 'bg-primary' : 'bg-secondary';
                        const tipoMiembro = miembro.es_cabeza ? 'Cabeza de Hogar' : (miembro.tipo_miembro || 'Miembro');
                        
                        miembrosHtml += `
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">${miembro.nombre_completo}</h6>
                                    <p class="mb-1 text-muted small">${miembro.numero_identificacion}</p>
                                    ${miembro.telefono ? `<small class="text-muted">${miembro.telefono}</small>` : ''}
                                </div>
                                <div class="text-end">
                                    <span class="badge ${badgeClass} text-white">${tipoMiembro}</span>
                                    ${!miembro.es_cabeza ? `<button class="btn btn-sm btn-outline-danger ms-2" onclick="removerMiembro(${hogar.id}, ${miembro.ciudadano_id})"><i class="fas fa-times"></i></button>` : ''}
                                </div>
                            </div>
                        `;
                    });
                    
                    miembrosHtml += '</div>';
                    miembrosHtml += `<button class="btn btn-success btn-sm" onclick="agregarMiembro(${hogar.id})"><i class="fas fa-plus me-1"></i>Agregar Miembro</button>`;
                    
                    Swal.fire({
                        title: `<i class="fas fa-users-cog"></i> Gestionar Miembros - Hogar #${hogar.id}`,
                        html: `
                            <div class="text-start">
                                <h6 class="text-primary mb-3">Miembros Actuales</h6>
                                ${miembrosHtml}
                            </div>
                        `,
                        width: '700px',
                        showCloseButton: true,
                        showConfirmButton: false,
                        customClass: {
                            popup: 'text-start'
                        }
                    });
                }
            } catch (error) {
                console.error('Error obteniendo miembros del hogar:', error);
                this.showToast('Error', 'No se pudieron obtener los miembros del hogar', 'error');
            }
        },

        async toggleEstadoHogar(hogar) {
            const action = hogar.activo ? 'desactivar' : 'activar';
            const result = await Swal.fire({
                title: `¿${action.charAt(0).toUpperCase() + action.slice(1)} hogar?`,
                text: `¿Estás seguro de que quieres ${action} el Hogar #${hogar.id}?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: hogar.activo ? '#d33' : '#28a745',
                cancelButtonColor: '#6c757d',
                confirmButtonText: `Sí, ${action}`,
                cancelButtonText: 'Cancelar'
            });

            if (result.isConfirmed) {
                try {
                    const response = await fetch(this.apiUrls.toggleEstado.replace('{id}', hogar.id), {
                        method: 'PATCH',
                        headers: {
                            'Authorization': 'Bearer ' + this.getToken(),
                            'Accept': 'application/json'
                        }
                    });

                    const data = await response.json();
                    if (data.success) {
                        // Actualizar el estado en la lista local
                        const index = this.hogares.findIndex(h => h.id === hogar.id);
                        if (index !== -1) {
                            this.hogares[index].activo = !this.hogares[index].activo;
                        }
                        
                        this.showToast('Éxito', data.message, 'success');
                    } else {
                        throw new Error(data.message);
                    }
                } catch (error) {
                    console.error('Error cambiando estado del hogar:', error);
                    this.showToast('Error', 'Error al cambiar el estado del hogar', 'error');
                }
            }
        },

        async exportHogares() {
            this.showToast('Info', 'Funcionalidad de exportación en desarrollo', 'info');
        },

        formatFecha(fecha) {
            if (!fecha) return '';
            return new Date(fecha).toLocaleDateString('es-ES');
        },

        formatNombre(nombre) {
            if (!nombre) return '';
            return nombre.toLowerCase()
                        .split(' ')
                        .map(word => word.charAt(0).toUpperCase() + word.slice(1))
                        .join(' ');
        },

        getToken() {
            return localStorage.getItem('sanctum_token') || '';
        },

        showToast(title, message, type = 'info') {
            if (window.ciudadanosManagerInstance) {
                window.ciudadanosManagerInstance.showToast(title, message, type);
            }
        },

        initTooltips() {
            this.$nextTick(() => {
                // Inicializar tooltips
                const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
                [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl));
                
                // Inicializar popovers
                const popoverTriggerList = document.querySelectorAll('[data-bs-toggle="popover"]');
                [...popoverTriggerList].map(popoverTriggerEl => new bootstrap.Popover(popoverTriggerEl));
            });
        }
    }
}

function hogarFormManager() {
    return {
        editMode: false,
        saving: false,
        errors: {},
        
        form: {
            id: null,
            cabeza_hogar_id: '',
            direccion: '',
            observaciones: '',
            activo: 1
        },
        
        ciudadanosDisponibles: [],

        async init() {
            await this.loadCiudadanosDisponibles();
            // Exponer instancia globalmente
            window.hogarFormManagerInstance = this;
        },

        async loadCiudadanosDisponibles() {
            try {
                const response = await fetch('/api/v1/ciudadanos/sin-hogar', {
                    headers: { 
                        'Authorization': 'Bearer ' + this.getToken(),
                        'Accept': 'application/json'
                    }
                });
                const data = await response.json();
                if (data.success) {
                    this.ciudadanosDisponibles = data.data;
                }
            } catch (e) {
                console.error('Error cargando ciudadanos disponibles:', e);
            }
        },

        async saveHogar() {
            this.saving = true;
            this.errors = {};

            try {
                const url = this.editMode ? 
                    `/api/v1/hogares/${this.form.id}` : 
                    '/api/v1/hogares';
                
                const method = this.editMode ? 'PUT' : 'POST';

                const response = await fetch(url, {
                    method: method,
                    headers: {
                        'Authorization': 'Bearer ' + this.getToken(),
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(this.form)
                });

                const data = await response.json();

                if (data.success) {
                    this.showToast('Éxito', `Hogar ${this.editMode ? 'actualizado' : 'creado'} exitosamente`, 'success');
                    bootstrap.Modal.getInstance(document.getElementById('hogarModal')).hide();
                    
                    // Recargar la lista de hogares
                    if (window.hogaresManagerInstance) {
                        await window.hogaresManagerInstance.loadHogares();
                    }
                    
                    this.resetForm();
                } else {
                    if (data.errors) {
                        this.errors = data.errors;
                    } else {
                        throw new Error(data.message);
                    }
                }
            } catch (e) {
                console.error('Error guardando hogar:', e);
                this.showToast('Error', 'Error al guardar el hogar: ' + e.message, 'error');
            } finally {
                this.saving = false;
            }
        },

        resetForm() {
            this.form = {
                id: null,
                cabeza_hogar_id: '',
                direccion: '',
                observaciones: '',
                activo: 1
            };
            this.errors = {};
            this.editMode = false;
        },

        getToken() {
            return localStorage.getItem('sanctum_token') || '';
        },

        showToast(title, message, type = 'info') {
            if (window.ciudadanosManagerInstance) {
                window.ciudadanosManagerInstance.showToast(title, message, type);
            }
        }
    }
}

// Funciones globales para gestión de miembros
function removerMiembro(hogarId, ciudadanoId) {
    Swal.fire({
        title: '¿Remover miembro?',
        text: '¿Estás seguro de que quieres remover este miembro del hogar?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Sí, remover',
        cancelButtonText: 'Cancelar'
    }).then(async (result) => {
        if (result.isConfirmed) {
            try {
                const response = await fetch(`/api/v1/hogares/${hogarId}/miembros/${ciudadanoId}`, {
                    method: 'DELETE',
                    headers: {
                        'Authorization': 'Bearer ' + localStorage.getItem('sanctum_token'),
                        'Accept': 'application/json'
                    }
                });

                const data = await response.json();
                if (data.success) {
                    Swal.fire('¡Removido!', 'El miembro ha sido removido del hogar.', 'success');
                    // Recargar la gestión de miembros
                    if (window.hogaresManagerInstance) {
                        window.hogaresManagerInstance.loadHogares();
                    }
                } else {
                    throw new Error(data.message);
                }
            } catch (error) {
                Swal.fire('Error', 'No se pudo remover el miembro del hogar', 'error');
            }
        }
    });
}

function agregarMiembro(hogarId) {
    // Cerrar el SweetAlert actual
    Swal.close();

    // Buscar el hogar completo
    const hogar = window.hogaresManagerInstance.hogares.find(h => h.id === hogarId);
    
    if (hogar && window.detalleModalInstance) {
        // Configurar el modal de detalle para agregar a este hogar
        window.detalleModalInstance.hogarParaAgregar = hogar;
        
        // Abrir el modal de búsqueda
        const buscadorModal = new bootstrap.Modal(document.getElementById('buscadorModal'));
        buscadorModal.show();
    } else {
        console.error('No se encontró el hogar o la instancia del modal de detalle');
        Swal.fire('Error', 'No se pudo abrir el buscador de ciudadanos', 'error');
    }
}
</script>