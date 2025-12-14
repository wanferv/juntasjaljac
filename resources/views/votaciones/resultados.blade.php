@extends('layouts.tabler')

@section('title', 'Resultados - ' . ($votacion->titulo ?? 'Votación'))

@section('content')
<div class="page-wrapper">
    <div class="page-body">
        <div class="container-xl">
            <div class="row">
                <div class="col-md-10 mx-auto">
                    <div class="card">
                        <div class="card-header">
                            <div>
                                <h3 class="card-title">{{ $votacion->titulo }}</h3>
                                <p class="card-subtitle">{{ $votacion->descripcion }}</p>
                            </div>
                            <div class="card-actions">
                                <span class="badge bg-primary text-white me-2">{{ $votacion->estado }}</span>
                                @can('votaciones.ver_resultados')
                                <a href="/api/v1/votaciones/{{ $votacion->id }}/boletin" class="btn btn-outline-danger" title="Descargar Boletín PDF" target="_blank">
                                    <i class="ti ti-file-type-pdf me-1"></i> Boletín
                                </a>
                                @endcan
                            </div>
                        </div>
                        <div class="card-body">
                            <h4 class="mb-3">Resultados en Tiempo Real</h4>
                            
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="card bg-light">
                                        <div class="card-body text-center">
                                            <h2 class="mb-0">{{ $totalVotos }}</h2>
                                            <div class="text-muted">Total de Votos</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card bg-light">
                                        <div class="card-body text-center">
                                            <h2 class="mb-0">{{ $votacion->opciones->count() }}</h2>
                                            <div class="text-muted">Opciones Disponibles</div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div id="chartContainer" class="mb-4"></div>

                            <div class="table-responsive">
                                <table class="table table-vcenter">
                                    <thead>
                                        <tr>
                                            <th>Opción</th>
                                            <th class="text-center">Votos</th>
                                            <th class="text-center">Porcentaje</th>
                                            <th>Progreso</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($resultados as $resultado)
                                        <tr>
                                            <td>
                                                <strong>{{ $resultado['nombre'] }}</strong>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge bg-blue text-white">{{ $resultado['votos'] }}</span>
                                            </td>
                                            <td class="text-center">
                                                <strong>{{ $totalVotos > 0 ? round(($resultado['votos'] / $totalVotos) * 100, 2) : 0 }}%</strong>
                                            </td>
                                            <td>
                                                <div class="progress" style="height: 25px;">
                                                    <div class="progress-bar" role="progressbar" 
                                                         style="width: {{ $totalVotos > 0 ? ($resultado['votos'] / $totalVotos) * 100 : 0 }}%"
                                                         aria-valuenow="{{ $resultado['votos'] }}" 
                                                         aria-valuemin="0" 
                                                         aria-valuemax="{{ $totalVotos }}">
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <div class="mt-4">
                                <div class="alert alert-info">
                                    <i class="ti ti-info-circle me-2"></i>
                                    Los resultados se actualizan en tiempo real. Todos los votos están protegidos por Blockchain.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
    const resultadosData = @json($resultados);
    
    const options = {
        series: [{
            data: resultadosData.map(r => r.votos)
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
            enabled: true
        },
        xaxis: {
            categories: resultadosData.map(r => r.nombre),
        },
        colors: ['#206bc4']
    };

    const chart = new ApexCharts(document.querySelector("#chartContainer"), options);
    chart.render();
</script>
@endpush
