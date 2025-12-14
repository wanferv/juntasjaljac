@extends('layouts.public')

@section('title', 'Dashboard de Elecciones')

@section('content')
<div class="container py-5">
    <div class="text-center mb-5">
        <h1 class="display-5 fw-bold text-primary">Portal de Transparencia Electoral</h1>
        <p class="lead text-muted">Resultados en tiempo real y boletines oficiales verificados por Blockchain</p>
    </div>

    <div id="activeElections" class="row g-4">
        <div class="col-12 text-center">
            <div class="spinner-border text-primary" role="status"></div>
            <p class="mt-2">Cargando elecciones activas...</p>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Variable global para evitar peticiones duplicadas
    let isLoading = false;

    document.addEventListener('DOMContentLoaded', function() {
        loadActiveElections();
    });

    function loadActiveElections() {
        // Prevenir peticiones duplicadas
        if (isLoading) {
            console.log('Ya hay una petición en curso, ignorando...');
            return;
        }

        isLoading = true;
        const container = document.getElementById('activeElections');

        fetch('/api/v1/votaciones/activas-publicas')
            .then(res => {
                if (!res.ok) {
                    throw new Error(`Error HTTP: ${res.status}`);
                }
                return res.json();
            })
            .then(data => {
                container.innerHTML = '';

                if (!data.success || data.data.length === 0) {
                    container.innerHTML = `
                        <div class="col-12 text-center py-5">
                            <div class="empty-state">
                                <i class="ti ti-box-off fs-1 text-muted mb-3"></i>
                                <h3>No hay elecciones activas en este momento</h3>
                                <p class="text-muted">Los procesos electorales aparecerán aquí cuando estén disponibles.</p>
                            </div>
                        </div>
                    `;
                    return;
                }

                data.data.forEach(vot => {
                    // Calculate percentages for progress bars
                    const total = vot.total_votos > 0 ? vot.total_votos : 1; // Avoid division by zero
                    
                    let resultadosHtml = '';
                    vot.resultados.forEach(res => {
                        const pct = ((res.votos / total) * 100).toFixed(1);
                        resultadosHtml += `
                            <div class="mb-2">
                                <div class="d-flex justify-content-between small mb-1">
                                    <span style="color: #fff;">${res.nombre}</span>
                                    <span class="fw-bold" style="color: #fff;">${res.votos} (${pct}%)</span>
                                </div>
                                <div class="progress" style="height: 6px;">
                                    <div class="progress-bar" role="progressbar" style="width: ${pct}%" aria-valuenow="${pct}" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                            </div>
                        `;
                    });

                    container.innerHTML += `
                        <div class="col-md-6 col-lg-4">
                            <div class="card h-100 shadow-sm border-0 hover-shadow transition-all">
                                <div class="card-header bg-transparent border-0 pt-4 pb-0">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill">
                                            <span class="status-dot bg-success me-1"></span> En Curso
                                        </span>
                                        <small class="text-muted text-end">
                                            Cierra: <br>
                                            ${new Date(vot.fecha_fin).toLocaleDateString()}
                                        </small>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <h3 class="card-title h4 mb-2">${vot.titulo}</h3>
                                    <p class="card-text text-muted small mb-4 line-clamp-2">${vot.descripcion || 'Sin descripción'}</p>
                                    
                                    ${vot.junta_info ? `
                                        <div class="mb-3 p-2 bg-info bg-opacity-10 rounded">
                                            <div class="d-flex align-items-center">
                                                <i class="ti ti-building-community text-info me-2"></i>
                                                <div class="small">
                                                    <div class="fw-bold text-dark">${vot.junta_info.nombre}</div>
                                                    <div class="text-muted">${vot.junta_info.tipo || 'Junta'}</div>
                                                    ${vot.junta_info.direccion ? `<div class="text-muted"><i class="ti ti-map-pin"></i> ${vot.junta_info.direccion}</div>` : ''}
                                                </div>
                                            </div>
                                        </div>
                                    ` : ''}
                                    
                                    <div class="results-preview p-3 bg-light rounded mb-3">
                                        <h6 class="text-uppercase text-muted small fw-bold mb-3">Resultados Preliminares</h6>
                                        ${resultadosHtml}
                                        <div class="text-center mt-3 pt-2 border-top">
                                            <small class="text-muted">Total Votos: <strong>${vot.total_votos}</strong></small>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer bg-transparent border-0 pb-4 pt-0">
                                    <div class="d-grid gap-2">
                                        <a href="/elecciones/${vot.id}/boletines" class="btn btn-outline-primary">
                                            <i class="ti ti-file-certificate me-2"></i>Ver Boletines Oficiales
                                        </a>
                                        ${vot.tipo === 'publica' ? `
                                            <a href="/vota/${btoa('votacion_id:' + vot.id)}" class="btn btn-primary">
                                                <i class="ti ti-hand-click me-2"></i>Participar Ahora
                                            </a>
                                        ` : ''}
                                    </div>
                                </div>
                            </div>
                        </div>
                    `;
                });
            })
            .catch(err => {
                console.error('Error cargando elecciones:', err);
                container.innerHTML = `
                    <div class="col-12 text-center text-danger">
                        <div class="alert alert-danger d-inline-block">
                            <i class="ti ti-alert-circle me-2"></i>
                            <strong>Error al cargar la información.</strong>
                            <p class="mb-0 small">${err.message}</p>
                        </div>
                    </div>
                `;
            })
            .finally(() => {
                isLoading = false;
            });
    }
</script>

<style>
    .hover-shadow:hover {
        transform: translateY(-5px);
        box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important;
    }
    .transition-all {
        transition: all .3s ease;
    }
    .status-dot {
        display: inline-block;
        width: 8px;
        height: 8px;
        border-radius: 50%;
    }
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>
@endsection