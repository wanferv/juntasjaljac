@extends('layouts.tabler')
@section('title', 'Dashboard - Sistema de Gestión Poblacional')

@section('content')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">
                    Resumen General
                </div>
                <h2 class="page-title">
                    Dashboard Juntas JAC y JAL
                </h2>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        
        <!-- KPI Cards -->
        <div class="row row-deck row-cards mb-4">
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="subheader">Juntas Registradas</div>
                        </div>
                        <div class="h1 mb-3">{{ number_format($totalJuntas) }}</div>
                        <div class="d-flex mb-2">
                            <div>JAC y JAL activas</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="subheader">Ciudadanos</div>
                        </div>
                        <div class="h1 mb-3">{{ number_format($totalCiudadanos) }}</div>
                        <div class="d-flex mb-2">
                            <div>Población total</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="subheader">Solicitudes Totales</div>
                        </div>
                        <div class="h1 mb-3">{{ number_format($totalSolicitudes) }}</div>
                        <div class="d-flex mb-2">
                            <div>Histórico de peticiones</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="subheader">Solicitudes Pendientes</div>
                        </div>
                        <div class="h1 mb-3 text-warning">{{ number_format($solicitudesPendientes) }}</div>
                        <div class="d-flex mb-2">
                            <div class="text-warning">Requieren gestión</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Row -->
        <div class="row row-deck row-cards mb-4">
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Juntas por Tipo</h3>
                    </div>
                    <div class="card-body">
                        <div id="chart-juntas-tipo" style="min-height: 250px;"></div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Estado de Solicitudes</h3>
                    </div>
                    <div class="card-body">
                        <div id="chart-solicitudes-estado" style="min-height: 250px;"></div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Top 10 Comunas con más Juntas</h3>
                    </div>
                    <div class="card-body">
                        <div id="chart-juntas-comuna" style="min-height: 250px;"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Requests -->
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Últimas Solicitudes Comunitarias</h3>
                </div>
                <div class="table-responsive">
                    <table class="table card-table table-vcenter text-nowrap datatable">
                        <thead>
                            <tr>
                                <th>N° Solicitud</th>
                                <th>Asunto</th>
                                <th>Junta</th>
                                <th>Ciudadano</th>
                                <th>Fecha</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $colors = ['#f59f00', '#d63939', '#206bc4', '#2fb344', '#6574cd', '#f66d9b'];
                            @endphp
                            @forelse($ultimasSolicitudes as $index => $solicitud)
                            @php
                                $color = $colors[$index % count($colors)];
                            @endphp
                            <tr style="font-size: 0.85rem; font-weight: 300;">
                                <td style="border-left: 5px solid {{ $color }} !important;">
                                    <span class="text-muted">{{ $solicitud->numero_solicitud }}</span>
                                </td>
                                <td>
                                    <div class="text-truncate" style="max-width: 200px;" title="{{ $solicitud->asunto }}">
                                        <strong style="font-weight: 500;">{{ $solicitud->asunto }}</strong>
                                    </div>
                                </td>
                                <td>
                                    {{ $solicitud->junta->name ?? 'N/A' }}
                                </td>
                                <td>
                                    {{ $solicitud->ciudadano->primer_nombre ?? '' }} {{ $solicitud->ciudadano->primer_apellido ?? '' }}
                                </td>
                                <td>
                                    {{ $solicitud->created_at->format('d/m/Y') }}
                                </td>
                                <td>
                                    <span class="badge" style="background-color: {{ $solicitud->estado->color ?? '#ccc' }}; color: #fff">
                                        {{ $solicitud->estado->nombre ?? 'Desconocido' }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">No hay solicitudes recientes</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- ApexCharts -->
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    
    // 1. Chart Juntas por Tipo
    var optionsJuntasTipo = {
        series: @json($juntasPorTipo->pluck('total')),
        labels: @json($juntasPorTipo->pluck('tipo')),
        chart: {
            type: 'donut',
            height: 250,
            fontFamily: 'inherit',
        },
        colors: ['#206bc4', '#79a6dc', '#d2e1f3', '#e9ecf1'],
        legend: {
            position: 'bottom'
        },
        dataLabels: {
            enabled: true
        }
    };
    var chartJuntasTipo = new ApexCharts(document.querySelector("#chart-juntas-tipo"), optionsJuntasTipo);
    chartJuntasTipo.render();

    // 2. Chart Solicitudes por Estado
    var optionsSolicitudes = {
        series: [{
            name: 'Solicitudes',
            data: @json($solicitudesPorEstado->pluck('total'))
        }],
        chart: {
            type: 'bar',
            height: 250,
            fontFamily: 'inherit',
            toolbar: { show: false }
        },
        plotOptions: {
            bar: {
                borderRadius: 4,
                horizontal: true,
                distributed: true
            }
        },
        colors: @json($solicitudesPorEstado->pluck('color')),
        dataLabels: {
            enabled: true
        },
        xaxis: {
            categories: @json($solicitudesPorEstado->pluck('estado')),
        },
        legend: {
            show: false
        }
    };
    var chartSolicitudes = new ApexCharts(document.querySelector("#chart-solicitudes-estado"), optionsSolicitudes);
    chartSolicitudes.render();

    // 3. Chart Juntas por Comuna
    var optionsComunas = {
        series: [{
            name: 'Juntas',
            data: @json($juntasPorComuna->pluck('total'))
        }],
        chart: {
            type: 'bar',
            height: 250,
            fontFamily: 'inherit',
            toolbar: { show: false }
        },
        plotOptions: {
            bar: {
                borderRadius: 4,
                horizontal: false,
            }
        },
        dataLabels: {
            enabled: false
        },
        xaxis: {
            categories: @json($juntasPorComuna->pluck('comuna')),
        },
        colors: ['#206bc4']
    };
    var chartComunas = new ApexCharts(document.querySelector("#chart-juntas-comuna"), optionsComunas);
    chartComunas.render();

});
</script>
@endsection


