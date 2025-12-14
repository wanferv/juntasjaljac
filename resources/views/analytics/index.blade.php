@extends('layouts.tabler')

@section('content')
<div x-data="analyticsManager()" x-init="loadCriticalStats()">
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <h2 class="page-title">
                    Análisis Predictivo de Calidad de Vida
                </h2>
                <div class="text-muted mt-1">Proyección de indicadores basada en Inteligencia Artificial (Python + Scikit-Learn)</div>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        
        <!-- Tablero de Riesgos (Indicadores Críticos) -->
        <div class="row row-cards mb-4" x-show="!loadingStats && stats">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Tablero de Riesgos (Último Snapshot)</h3>
                        <div class="card-actions">
                            <span class="text-muted">Total analizados: <strong x-text="stats?.total"></strong></span>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row row-cards">
                            <div class="col-sm-6 col-lg-4">
                                <div class="card card-sm">
                                    <div class="card-body">
                                        <div class="row align-items-center">
                                            <div class="col-auto">
                                                <span class="bg-danger text-white avatar">
                                                    <i class="ti ti-alert-triangle"></i>
                                                </span>
                                            </div>
                                            <div class="col">
                                                <div class="font-weight-medium" x-text="stats?.criticos_icv"></div>
                                                <div class="text-muted">ICV Crítico (< 40)</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6 col-lg-4">
                                <div class="card card-sm">
                                    <div class="card-body">
                                        <div class="row align-items-center">
                                            <div class="col-auto">
                                                <span class="bg-warning text-white avatar">
                                                    <i class="ti ti-heartbeat"></i>
                                                </span>
                                            </div>
                                            <div class="col">
                                                <div class="font-weight-medium" x-text="stats?.criticos_salud"></div>
                                                <div class="text-muted">Salud Crítica</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6 col-lg-4">
                                <div class="card card-sm">
                                    <div class="card-body">
                                        <div class="row align-items-center">
                                            <div class="col-auto">
                                                <span class="bg-warning text-white avatar">
                                                    <i class="ti ti-home"></i>
                                                </span>
                                            </div>
                                            <div class="col">
                                                <div class="font-weight-medium" x-text="stats?.criticos_vivienda"></div>
                                                <div class="text-muted">Vivienda Crítica</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6 col-lg-4">
                                <div class="card card-sm">
                                    <div class="card-body">
                                        <div class="row align-items-center">
                                            <div class="col-auto">
                                                <span class="bg-warning text-white avatar">
                                                    <i class="ti ti-book"></i>
                                                </span>
                                            </div>
                                            <div class="col">
                                                <div class="font-weight-medium" x-text="stats?.criticos_educacion"></div>
                                                <div class="text-muted">Educación Crítica</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6 col-lg-4">
                                <div class="card card-sm">
                                    <div class="card-body">
                                        <div class="row align-items-center">
                                            <div class="col-auto">
                                                <span class="bg-warning text-white avatar">
                                                    <i class="ti ti-soup"></i>
                                                </span>
                                            </div>
                                            <div class="col">
                                                <div class="font-weight-medium" x-text="stats?.criticos_alimentacion"></div>
                                                <div class="text-muted">Alimentación Crítica</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6 col-lg-4">
                                <div class="card card-sm">
                                    <div class="card-body">
                                        <div class="row align-items-center">
                                            <div class="col-auto">
                                                <span class="bg-warning text-white avatar">
                                                    <i class="ti ti-briefcase"></i>
                                                </span>
                                            </div>
                                            <div class="col">
                                                <div class="font-weight-medium" x-text="stats?.criticos_empleo"></div>
                                                <div class="text-muted">Empleo Crítico</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row row-cards">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Motor de Predicción</h3>
                        <div class="card-actions">
                            <button class="btn btn-outline-secondary me-2" @click="generateSnapshot()" :disabled="loadingSnapshot">
                                <span x-show="loadingSnapshot" class="spinner-border spinner-border-sm me-2" role="status"></span>
                                <i x-show="!loadingSnapshot" class="ti ti-camera me-2"></i>
                                Generar Snapshot Actual
                            </button>
                            <button class="btn btn-primary" @click="runPrediction()" :disabled="loading">
                                <span x-show="loading" class="spinner-border spinner-border-sm me-2" role="status"></span>
                                <i x-show="!loading" class="ti ti-brain me-2"></i>
                                Ejecutar Análisis (Muestra Aleatoria)
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <p class="text-secondary">
                            Este módulo utiliza un modelo de regresión lineal para analizar el histórico de los ciudadanos y predecir su Índice de Calidad de Vida (ICV) para el próximo mes.
                            Se analizan 5 dimensiones: <strong>Salud, Vivienda, Educación, Alimentación y Empleo</strong>.
                        </p>

                        <div x-show="error" class="alert alert-danger" x-text="error" style="display: none;"></div>

                        <div x-show="results.length > 0" style="display: none;">
                            <div class="table-responsive">
                                <table class="table table-vcenter card-table">
                                    <thead>
                                        <tr>
                                            <th>ID Ciudadano</th>
                                            <th>Fecha Predicción</th>
                                            <th>ICV Total</th>
                                            <th>Tendencia</th>
                                            <th>Salud</th>
                                            <th>Vivienda</th>
                                            <th>Educación</th>
                                            <th>Alimentación</th>
                                            <th>Empleo</th>
                                            <th>Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <template x-for="item in results" :key="item.id_ciudadano">
                                            <tr>
                                                <td x-text="item.id_ciudadano"></td>
                                                <td x-text="item.prediccion.fecha_prediccion"></td>
                                                <td class="text-white">
                                                    <span class="badge" 
                                                          :class="{
                                                            'bg-success': item.prediccion.icv_total >= 70,
                                                            'bg-warning': item.prediccion.icv_total >= 40 && item.prediccion.icv_total < 70,
                                                            'bg-danger': item.prediccion.icv_total < 40
                                                          }"
                                                          x-text="item.prediccion.icv_total.toFixed(1)">
                                                    </span>
                                                </td>
                                                <td class="text-white">
                                                    <span class="badge" 
                                                          :class="{
                                                            'bg-green': item.prediccion.tendencia === 'MEJORA',
                                                            'bg-yellow': item.prediccion.tendencia === 'ESTABLE',
                                                            'bg-red': item.prediccion.tendencia === 'DETERIORO'
                                                          }"
                                                          x-text="item.prediccion.tendencia">
                                                    </span>
                                                </td>
                                                <td x-text="item.prediccion.score_salud.toFixed(1)"></td>
                                                <td x-text="item.prediccion.score_vivienda.toFixed(1)"></td>
                                                <td x-text="item.prediccion.score_educacion.toFixed(1)"></td>
                                                <td x-text="item.prediccion.score_alimentacion.toFixed(1)"></td>
                                                <td x-text="item.prediccion.score_empleo.toFixed(1)"></td>
                                                <td>
                                                    <button class="btn btn-sm btn-ghost-primary" @click="openCitizenDetails(item.id_ciudadano)">
                                                        Ver Detalles
                                                    </button>
                                                </td>
                                            </tr>
                                        </template>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        
                        <div x-show="!loading && results.length === 0" class="text-center py-4">
                            <span class="text-muted">Haga clic en "Ejecutar Análisis" para ver las predicciones.</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Tablero de Riesgos (Eliminado, contenido movido al cuerpo principal) -->


        <!-- Modal Detalles Ciudadano -->
        <div class="modal modal-blur fade" id="modal-citizen-details" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Detalles del Ciudadano</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div x-show="loadingDetails" class="text-center py-3">
                            <div class="spinner-border text-primary" role="status"></div>
                            <p class="mt-2">Cargando detalles...</p>
                        </div>
                        
                        <div x-show="!loadingDetails && citizenDetails">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <strong>Nombre:</strong> <span x-text="citizenDetails?.ciudadano?.['1er_nombre'] + ' ' + citizenDetails?.ciudadano?.['1er_apellido']"></span>
                                </div>
                                <div class="col-md-6">
                                    <strong>Identificación:</strong> <span x-text="citizenDetails?.ciudadano?.numero_identificacion"></span>
                                </div>
                            </div>

                            <ul class="nav nav-tabs" data-bs-toggle="tabs">
                                <li class="nav-item">
                                    <a href="#tabs-actual" class="nav-link active" data-bs-toggle="tab">Indicadores Actuales</a>
                                </li>
                                <li class="nav-item">
                                    <a href="#tabs-history" class="nav-link" data-bs-toggle="tab">Evolución Histórica</a>
                                </li>
                                <li class="nav-item">
                                    <a href="#tabs-suggestions" class="nav-link" data-bs-toggle="tab">Sugerencias IA</a>
                                </li>
                            </ul>
                            
                            <div class="tab-content">
                                <!-- Tab Indicadores Actuales -->
                                <div class="tab-pane active show" id="tabs-actual">
                                    <div class="table-responsive mt-3">
                                        <table class="table table-vcenter card-table table-striped">
                                            <thead>
                                                <tr>
                                                    <th>Categoría</th>
                                                    <th>Indicador</th>
                                                    <th>Valor</th>
                                                    <th>Puntaje Privación</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <template x-for="ind in citizenDetails?.indicadores_actuales" :key="ind.indicador">
                                                    <tr>
                                                        <td x-text="ind.categoria"></td>
                                                        <td x-text="ind.indicador"></td>
                                                        <td x-text="ind.valor"></td>
                                                        <td>
                                                            <span class="badge" 
                                                                  :class="ind.puntaje > 0 ? 'bg-danger' : 'bg-success'"
                                                                  x-text="ind.puntaje"></span>
                                                        </td>
                                                    </tr>
                                                </template>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <!-- Tab Evolución Histórica -->
                                <div class="tab-pane" id="tabs-history">
                                    <div class="table-responsive mt-3">
                                        <table class="table table-vcenter card-table">
                                            <thead>
                                                <tr>
                                                    <th>Fecha</th>
                                                    <th>ICV Total</th>
                                                    <th>Salud</th>
                                                    <th>Vivienda</th>
                                                    <th>Educación</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <template x-for="snap in citizenDetails?.historial" :key="snap.fecha">
                                                    <tr>
                                                        <td x-text="snap.fecha"></td>
                                                        <td x-text="Number(snap.icv).toFixed(1)"></td>
                                                        <td x-text="Number(snap.salud).toFixed(1)"></td>
                                                        <td x-text="Number(snap.vivienda).toFixed(1)"></td>
                                                        <td x-text="Number(snap.educacion).toFixed(1)"></td>
                                                    </tr>
                                                </template>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <!-- Tab Sugerencias -->
                                <div class="tab-pane" id="tabs-suggestions">
                                    <div class="mt-3">
                                        <template x-if="citizenDetails?.sugerencias?.length === 0">
                                            <div class="alert alert-success">
                                                No se detectaron indicadores críticos que requieran acción inmediata.
                                            </div>
                                        </template>
                                        <div class="list-group">
                                            <template x-for="sug in citizenDetails?.sugerencias" :key="sug.problema">
                                                <div class="list-group-item">
                                                    <div class="row align-items-center">
                                                        <div class="col-auto">
                                                            <span class="badge" 
                                                                  :class="sug.prioridad === 'Alta' ? 'bg-red' : 'bg-yellow'"
                                                                  x-text="sug.prioridad"></span>
                                                        </div>
                                                        <div class="col text-truncate">
                                                            <div class="text-reset d-block" x-text="sug.problema"></div>
                                                            <div class="d-block text-muted text-truncate mt-n1" x-text="sug.accion"></div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </template>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-link link-secondary" data-bs-dismiss="modal">Cerrar</button>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
</div>

<script>
function analyticsManager() {
    return {
        loading: false,
        loadingSnapshot: false,
        loadingStats: false,
        loadingDetails: false,
        results: [],
        stats: null,
        citizenDetails: null,
        error: null,
        
        async generateSnapshot() {
            if (!confirm('¿Estás seguro de generar un nuevo snapshot? Esto calculará los indicadores actuales de todos los ciudadanos.')) return;
            
            this.loadingSnapshot = true;
            this.error = null;
            
            try {
                const response = await fetch('/api/v1/analytics/snapshot', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                    },
                    credentials: 'same-origin'
                });
                
                const data = await response.json();
                
                if (data.status === 'success') {
                    alert('Snapshot generado correctamente. Ahora puedes ejecutar el análisis con datos actualizados.');
                } else {
                    throw new Error(data.message || 'Error al generar snapshot');
                }
            } catch (e) {
                console.error(e);
                alert('Error: ' + e.message);
            } finally {
                this.loadingSnapshot = false;
            }
        },

        async runPrediction() {
            this.loading = true;
            this.error = null;
            this.results = [];
            
            try {
                // No enviamos IDs para que el backend seleccione una muestra aleatoria válida
                const payload = {};
                
                const response = await fetch('/api/v1/analytics/predict-web', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                    },
                    credentials: 'same-origin',
                    body: JSON.stringify(payload)
                });
                
                if (!response.ok) {
                    throw new Error('Error en la petición al servidor');
                }
                
                const data = await response.json();
                
                if (data.status === 'success' || Array.isArray(data.results)) {
                     this.results = data.results || data; // Ajustar según estructura exacta
                } else {
                    this.error = data.message || 'Error desconocido';
                }
                
            } catch (e) {
                console.error(e);
                this.error = e.message;
            } finally {
                this.loading = false;
            }
        },

        async loadCriticalStats() {
            this.loadingStats = true;
            try {
                const response = await fetch('/api/v1/analytics/critical-stats');
                const data = await response.json();
                if (data.status === 'success') {
                    this.stats = data.data;
                }
            } catch (e) {
                console.error(e);
            } finally {
                this.loadingStats = false;
            }
        },

        async openCitizenDetails(id) {
            this.loadingDetails = true;
            this.citizenDetails = null;
            
            // Abrir modal usando Bootstrap API
            const modal = new bootstrap.Modal(document.getElementById('modal-citizen-details'));
            modal.show();

            try {
                const response = await fetch(`/api/v1/analytics/citizen/${id}/details`);
                const data = await response.json();
                if (data.status === 'success') {
                    this.citizenDetails = data.data;
                }
            } catch (e) {
                console.error(e);
                alert('Error cargando detalles');
            } finally {
                this.loadingDetails = false;
            }
        }
    }
}
</script>
@endsection
