@extends('layouts.tabler')

@section('title', 'Detalle de Votación')

@section('content')
<div class="page-wrapper">
    <div class="page-body">
        <div class="container-xl">
            <div class="row">
                <div class="col-md-8 mx-auto">
                    <div class="card">
                        <div class="card-header">
                            <div>
                                <h3 class="card-title" id="votacionTitulo">Cargando...</h3>
                                <p class="card-subtitle" id="votacionDescripcion"></p>
                            </div>
                            <div class="card-actions">
                                <span class="badge bg-primary text-white" id="votacionEstado"></span>
                            </div>
                        </div>
                        <div class="card-body">
                            <div id="votingArea">
                                <h4 class="mb-3">Opciones de Voto</h4>
                                <div class="list-group" id="opcionesList">
                                    <!-- Options loaded here -->
                                </div>
                            </div>
                            
                            <div id="resultsArea" class="d-none mt-4">
                                <h4 class="mb-3">Resultados en Tiempo Real</h4>
                                <div id="chartContainer"></div>
                            </div>
                        </div>
                        <div class="card-footer">
                            <div class="d-flex justify-content-between">
                                <a href="/votaciones" class="btn btn-link">Volver</a>
                                <button class="btn btn-primary d-none" id="btnVotar" onclick="emitirVoto()">
                                    Confirmar Voto
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
    const votacionId = {{ request()->route('id') }};
    const API_URL = `/api/v1/votaciones/${votacionId}`;
    let selectedOption = null;

    document.addEventListener('DOMContentLoaded', function() {
        cargarDetalle();
    });

    function cargarDetalle() {
        fetch(API_URL, {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
            .then(res => {
                if (!res.ok) throw new Error('Error al cargar detalle');
                return res.json();
            })
            .then(data => {
                if (data.success) {
                    const vot = data.data;
                    document.getElementById('votacionTitulo').textContent = vot.titulo;
                    document.getElementById('votacionDescripcion').textContent = vot.descripcion;
                    document.getElementById('votacionEstado').textContent = vot.estado;
                    
                    renderOpciones(vot.opciones);
                    
                    // If user has permission or voting is closed, show results
                    // For now, let's just load results if requested via another endpoint or button
                    loadResultados();
                }
            });
    }

    function renderOpciones(opciones) {
        const container = document.getElementById('opcionesList');
        container.innerHTML = '';
        
        opciones.forEach(op => {
            const item = document.createElement('label');
            item.className = 'list-group-item list-group-item-action d-flex align-items-center cursor-pointer';
            item.innerHTML = `
                <input class="form-check-input me-3" type="radio" name="voto_opcion" value="${op.id}" onchange="selectOption(${op.id})">
                <div>
                    <div class="font-weight-medium">${op.nombre}</div>
                    <div class="text-muted small">${op.descripcion || ''}</div>
                </div>
            `;
            container.appendChild(item);
        });
    }

    function selectOption(id) {
        selectedOption = id;
        document.getElementById('btnVotar').classList.remove('d-none');
    }

    function emitirVoto() {
        if (!selectedOption) return;

        Swal.fire({
            title: '¿Confirmar voto?',
            text: "Esta acción es irreversible y quedará registrada en Blockchain.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Sí, votar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                fetch(`${API_URL}/votar`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ opcion_id: selectedOption })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire('Voto Registrado', `Hash: ${data.hash}`, 'success');
                        document.getElementById('votingArea').innerHTML = '<div class="alert alert-success">Ya has votado en esta elección.</div>';
                        document.getElementById('btnVotar').remove();
                        loadResultados();
                    } else {
                        Swal.fire('Error', data.message, 'error');
                    }
                });
            }
        });
    }

    function loadResultados() {
        fetch(`${API_URL}/resultados`, {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('resultsArea').classList.remove('d-none');
                    renderChart(data.data);
                }
            });
    }

    function renderChart(data) {
        const options = {
            series: [{
                data: data.map(d => d.votos)
            }],
            chart: {
                type: 'bar',
                height: 350
            },
            plotOptions: {
                bar: {
                    borderRadius: 4,
                    horizontal: true,
                }
            },
            dataLabels: {
                enabled: false
            },
            xaxis: {
                categories: data.map(d => d.nombre),
            }
        };

        const chart = new ApexCharts(document.querySelector("#chartContainer"), options);
        chart.render();
    }
</script>
@endpush
@endsection
