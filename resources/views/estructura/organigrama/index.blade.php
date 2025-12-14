@extends('layouts.tabler')

@push('styles')
<style>
#tree-container {
    width: 100%;
    height: 700px;
    background-color: #f8f9fa;
    border-radius: 10px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
    overflow: auto;
}

.google-visualization-orgchart-node {
    border: none !important;
    background: transparent !important;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1) !important;
}

.google-visualization-orgchart-table {
    border: none !important;
}

.google-visualization-orgchart-lineleft,
.google-visualization-orgchart-lineright,
.google-visualization-orgchart-linebottom {
    border-color: #a0a0a0 !important;
}

[x-cloak] {
    display: none !important;
}
</style>
@endpush

@section('content')
@php
    $activeJuntaId = session('active_junta_id');
    $activeJunta = $activeJuntaId ? $juntas->firstWhere('id', $activeJuntaId) : null;
    $hasViewAll1 = Auth::user()->can('menu_juntas_1.view_all');
    $hasViewAll2 = Auth::user()->can('menu_juntas_2.view_all');
    $isRestricted = !$hasViewAll1 && !$hasViewAll2;
@endphp
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Estructura Organizativa</div>
                <h2 class="page-title">
                    <i class="ti ti-sitemap me-2"></i>Organigrama
                </h2>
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
                <a href="{{ route('dignatarios.index') }}" class="btn btn-outline-primary">
                    <i class="ti ti-list me-1"></i>
                    Volver a Dignatarios
                </a>
            </div>
        </div>
    </div>
</div>

<div class="page-body" x-data="organigramaManager()" x-init="init()">
    <div class="container-xl">
        <!-- Filtros -->
        <div class="card mb-3">
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-5">
                        <label class="form-label">Seleccionar Junta</label>
                        <select class="form-select" x-model="filters.id_junta" @change="cargarOrganigrama()" style="{{ $isRestricted ? 'background-color: #e9ecef;' : '' }}" {{ $isRestricted ? 'disabled' : '' }}>
                            @if($isRestricted && $activeJunta)
                                <option value="{{ $activeJunta->id }}" selected>{{ $activeJunta->name }}</option>
                            @else
                                <option value="">Seleccione una junta...</option>
                                @foreach($juntas as $junta)
                                <option value="{{ $junta->id }}" {{ $activeJuntaId == $junta->id ? 'selected' : '' }}>{{ $junta->name }}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>
                    <div class="col-md-5">
                        <label class="form-label">Periodo</label>
                        <select class="form-select" x-model="filters.id_periodo" @change="cargarOrganigrama()">
                            <option value="">Periodo activo</option>
                            @foreach($periodos as $periodo)
                            <option value="{{ $periodo->id }}">{{ $periodo->nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="button" class="btn btn-success w-100" @click="descargarPDF()" :disabled="!data">
                            <i class="ti ti-download me-1"></i>
                            PDF
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Loading -->
        <div x-show="loading" class="text-center py-5">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Cargando...</span>
            </div>
            <p class="text-muted mt-2">Cargando organigrama...</p>
        </div>

        <!-- Sin selección -->
        <div x-show="!loading && !data" class="card">
            <div class="card-body text-center py-5">
                <i class="ti ti-sitemap text-muted" style="font-size: 4rem;"></i>
                <h3 class="mt-3">Seleccione una junta</h3>
                <p class="text-secondary">Seleccione una junta de la lista para visualizar su estructura organizativa</p>
            </div>
        </div>

        <!-- Organigrama con OrgChart.js -->
        <div x-show="!loading && data" x-cloak>
            <!-- Header de Junta -->
            <div class="card mb-4">
                <div class="card-body text-center py-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <h2 class="mb-1 text-white" x-text="data && data.junta ? data.junta.name : ''"></h2>
                    <p class="text-white-50 mb-1" x-text="data && data.periodo ? data.periodo.nombre : ''"></p>
                    <p class="text-white-50 small mb-0" x-show="data && data.periodo">
                        <span x-text="data && data.periodo ? formatDate(data.periodo.fecha_inicio) : ''"></span> - 
                        <span x-text="data && data.periodo ? formatDate(data.periodo.fecha_fin) : ''"></span>
                    </p>
                </div>
            </div>

            <!-- Contenedor del Organigrama -->
            <div class="card">
                <div class="card-body">
                    <div id="tree-container" class="tree-container"></div>
                </div>
            </div>

            <!-- Comisiones (Sección aparte) -->
            <div class="row mt-4 g-3" x-show="data && data.estructura && data.estructura.comisiones && data.estructura.comisiones.length > 0">
                <div class="col-12 text-center mb-3">
                    <h4 class="text-muted">
                        <i class="ti ti-users-group me-2"></i>
                        Comisiones
                    </h4>
                </div>
                <template x-for="comision in (data && data.estructura && data.estructura.comisiones ? data.estructura.comisiones : [])" :key="comision.id">
                    <div class="col-lg-4 col-md-6">
                        <div class="card h-100" :style="`border-left: 4px solid ${comision.color || '#206bc4'}`">
                            <div class="card-header" :style="`background-color: ${comision.color || '#206bc4'}15`">
                                <h5 class="card-title mb-0">
                                    <i :class="`ti ti-${comision.icono || 'users'} me-2`" :style="`color: ${comision.color || '#206bc4'}`"></i>
                                    <span x-text="comision.nombre"></span>
                                </h5>
                            </div>
                            <div class="card-body">
                                <template x-for="miembro in comision.miembros" :key="miembro.id">
                                    <div class="d-flex align-items-center mb-2 p-2 rounded" style="background-color: #f8f9fa;">
                                        <span class="avatar avatar-sm me-2" :style="`background-color: ${comision.color || '#206bc4'}`">
                                            <span x-text="getInitials(miembro.nombre_completo)" class="text-white"></span>
                                        </span>
                                        <div class="flex-fill">
                                            <div class="small fw-bold" x-text="miembro.nombre_completo"></div>
                                            <div class="text-secondary small" x-text="miembro.cargo"></div>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>
                </template>
            </div>

            <!-- Sin dignatarios -->
            <div x-show="data && data.estructura && (!data.estructura.mesa_directiva || data.estructura.mesa_directiva.length === 0) && (!data.estructura.comisiones || data.estructura.comisiones.length === 0)" class="card">
                <div class="card-body text-center py-5">
                    <i class="ti ti-user-off text-muted" style="font-size: 3rem;"></i>
                    <h3 class="mt-3">Sin dignatarios registrados</h3>
                    <p class="text-secondary">No hay dignatarios registrados para este periodo</p>
                    <a href="{{ route('dignatarios.create') }}" class="btn btn-primary mt-2">
                        <i class="ti ti-plus me-1"></i>
                        Registrar Dignatario
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
<script>
function organigramaManager() {
    return {
        filters: {
            id_junta: '{{ request('id_junta') }}',
            id_periodo: '{{ request('id_periodo') }}'
        },
        data: @json($data ?? null),
        loading: false,
        chart: null,
        googleChartsLoaded: false,

        init() {
            // Si el usuario está restringido, usar la junta activa
            @if($isRestricted && $activeJunta)
            this.filters.id_junta = '{{ $activeJunta->id }}';
            @endif
            
            // Cargar Google Charts
            google.charts.load('current', {packages:["orgchart"]});
            google.charts.setOnLoadCallback(() => {
                this.googleChartsLoaded = true;
                
                // Si hay junta seleccionada, cargar organigrama
                if (this.filters.id_junta) {
                    this.cargarOrganigrama();
                }
                
                // Si ya hay datos, renderizar
                if (this.data && this.data.estructura) {
                    this.$nextTick(() => {
                        this.drawTree();
                    });
                }
            });
        },

        async cargarOrganigrama() {
            if (!this.filters.id_junta) {
                this.data = null;
                return;
            }

            this.loading = true;

            try {
                const params = new URLSearchParams();
                params.append('id_junta', this.filters.id_junta);
                if (this.filters.id_periodo) {
                    params.append('id_periodo', this.filters.id_periodo);
                }

                const response = await fetch(`/organigrama/obtener?${params.toString()}`);
                this.data = await response.json();
                
                // Renderizar organigrama después de cargar datos
                this.$nextTick(() => {
                    this.drawTree();
                });
            } catch (error) {
                console.error('Error al cargar organigrama:', error);
                alert('Error al cargar el organigrama');
            } finally {
                this.loading = false;
            }
        },

        drawTree() {
            if (!this.googleChartsLoaded || !this.data || !this.data.estructura || !this.data.estructura.mesa_directiva) return;

            const dataTable = this.construirDataTableGoogle();
            
            const container = document.getElementById('tree-container');
            this.chart = new google.visualization.OrgChart(container);
            
            const options = {
                allowHtml: true,
                allowCollapse: false,
                nodeClass: 'org-node',
                selectedNodeClass: 'org-node-selected'
            };
            
            this.chart.draw(dataTable, options);
        },        construirDataTableGoogle() {
            const mesaDirectiva = this.data.estructura.mesa_directiva || [];
            const coloresPorNivel = {
                1: '#8c3046',
                2: '#3e5c91',
                3: '#e89d3c',
                4: '#5b8c51',
                5: '#6c757d'
            };

            const data = new google.visualization.DataTable();
            data.addColumn('string', 'Name');
            data.addColumn('string', 'Manager');
            data.addColumn('string', 'ToolTip');

            // Ordenar por nivel jerárquico
            const ordenados = [...mesaDirectiva].sort((a, b) => a.nivel - b.nivel);
            
            // Crear mapa de niveles para establecer jerarquía
            const porNivel = {};
            ordenados.forEach(dig => {
                if (!porNivel[dig.nivel]) {
                    porNivel[dig.nivel] = [];
                }
                porNivel[dig.nivel].push(dig);
            });

            ordenados.forEach((dig, index) => {
                const color = coloresPorNivel[dig.nivel] || '#6c757d';
                const iniciales = this.getInitials(dig.nombre_completo);
                const htmlNode = `
                    <div style="display: flex; align-items: center; padding: 12px; background: linear-gradient(135deg, ${color} 0%, ${color}dd 100%); border-radius: 10px; min-width: 320px; box-shadow: 0 3px 10px rgba(0,0,0,0.2);">
                        <div style="width: 65px; height: 65px; border-radius: 50%; background: rgba(255,255,255,0.35); display: flex; align-items: center; justify-content: center; margin-right: 15px; border: 3px solid rgba(255,255,255,0.5);">
                            <span style="color: white; font-size: 22px; font-weight: bold;">${iniciales}</span>
                        </div>
                        <div style="flex: 1; color: white;">
                            <div style="font-weight: bold; font-size: 15px; margin-bottom: 5px; text-shadow: 0 1px 2px rgba(0,0,0,0.2);">${dig.nombre_completo}</div>
                            <div style="font-size: 13px; opacity: 0.95; margin-bottom: 3px;">${dig.cargo}</div>
                            ${dig.fecha_posesion ? `<div style="font-size: 11px; opacity: 0.85;">Desde: ${this.formatDate(dig.fecha_posesion)}</div>` : ''}
                        </div>
                    </div>
                `;
                
                // Establecer jerarquía: nivel 1 no tiene padre, demás reportan al nivel anterior
                let parentId = '';
                if (dig.nivel > 1) {
                    // Buscar el primer cargo del nivel inmediatamente superior
                    const nivelSuperior = dig.nivel - 1;
                    if (porNivel[nivelSuperior] && porNivel[nivelSuperior].length > 0) {
                        // Si hay múltiples del nivel superior, distribuir
                        const indexParent = index % porNivel[nivelSuperior].length;
                        parentId = String(porNivel[nivelSuperior][indexParent].id);
                    }
                }
                
                const tooltip = `${dig.cargo}: ${dig.nombre_completo}`;
                
                data.addRow([{v: String(dig.id), f: htmlNode}, parentId, tooltip]);
            });

            return data;
        },

        descargarPDF() {
            if (!this.data) return;
            
            const params = new URLSearchParams();
            params.append('id_junta', this.filters.id_junta);
            if (this.filters.id_periodo) {
                params.append('id_periodo', this.filters.id_periodo);
            }
            
            window.location.href = `/admin/organigrama/pdf?${params.toString()}`;
        },

        getInitials(name) {
            if (!name) return '?';
            return name.split(' ')
                .map(word => word[0])
                .slice(0, 2)
                .join('')
                .toUpperCase();
        },

        getCargoColor(nivel) {
            const colors = {
                1: '#206bc4', // Presidente
                2: '#4299e1', // Vicepresidente
                3: '#2fb344', // Tesorero
                4: '#f76707', // Secretario
                5: '#d63939'  // Fiscal
            };
            return colors[nivel] || '#6c757d';
        },

        getNivelColor(nivel) {
            const gradients = {
                1: '#f093fb 0%, #f5576c 100%',
                2: '#4facfe 0%, #00f2fe 100%',
                3: '#43e97b 0%, #38f9d7 100%',
                4: '#fa709a 0%, #fee140 100%',
                5: '#a8edea 0%, #fed6e3 100%'
            };
            return gradients[nivel] || '#667eea 0%, #764ba2 100%';
        },

        getNivelBadge(nivel) {
            const badges = {
                1: 'danger',
                2: 'info',
                3: 'success',
                4: 'warning',
                5: 'primary'
            };
            return badges[nivel] || 'secondary';
        },

        formatDate(dateString) {
            if (!dateString) return '';
            const date = new Date(dateString);
            return date.toLocaleDateString('es-CO', { year: 'numeric', month: 'long', day: 'numeric' });
        }
    };
}
</script>
@endpush
@endsection
