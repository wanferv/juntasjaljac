@extends('layouts.tabler')

@section('title', 'Detalles de la Junta')

@section('content')
<div class="page-wrapper">
    <div class="page-header d-print-none">
        <div class="container-xl">
            <div class="row g-2 align-items-center">
                <div class="col">
                    <h2 class="page-title">
                        {{ $junta->name }}
                    </h2>
                    <div class="text-muted mt-1">
                        {{ $junta->tipo_junta->name ?? 'Tipo no definido' }}
                    </div>
                </div>
                <div class="col-auto ms-auto d-print-none">
                    <div class="btn-list">
                        <a href="{{ route('juntas.index') }}" class="btn btn-secondary">
                            <i class="ti ti-arrow-left me-2"></i>
                            Volver
                        </a>
                        @can('juntas.editar')
                        <button type="button" class="btn btn-warning" onclick="editarJunta({{ $junta->id }})">
                            <i class="ti ti-edit me-2"></i>
                            Editar
                        </button>
                        @endcan
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="page-body">
        <div class="container-xl">
            <div class="row row-cards">
                <!-- Información Principal -->
                <div class="col-md-6">
                    <div class="card h-100">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="ti ti-info-circle me-2"></i>
                                Información General
                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="datagrid">
                                <div class="datagrid-item">
                                    <div class="datagrid-title">Nombre</div>
                                    <div class="datagrid-content">{{ $junta->name }}</div>
                                </div>
                                <div class="datagrid-item">
                                    <div class="datagrid-title">Tipo</div>
                                    <div class="datagrid-content">
                                        <span class="badge badge-outline text-primary">
                                            {{ $junta->tipo_junta->name ?? 'N/A' }}
                                        </span>
                                    </div>
                                </div>
                                <div class="datagrid-item">
                                    <div class="datagrid-title">Estado</div>
                                    <div class="datagrid-content">
                                        <span class="badge {{ ($junta->estado->name ?? '') === 'Activa' ? 'bg-success' : 'bg-secondary' }} text-white">
                                            {{ $junta->estado->name ?? 'N/A' }}
                                        </span>
                                    </div>
                                </div>
                                <div class="datagrid-item">
                                    <div class="datagrid-title">Dirección</div>
                                    <div class="datagrid-content">{{ $junta->direccion }}</div>
                                </div>
                                <div class="datagrid-item">
                                    <div class="datagrid-title">Ciudad</div>
                                    <div class="datagrid-content">{{ $junta->ciudad->nombre_ciudad ?? 'N/A' }}</div>
                                </div>
                                <div class="datagrid-item">
                                    <div class="datagrid-title">Localidad</div>
                                    <div class="datagrid-content">{{ $junta->localidad->name ?? 'N/A' }}</div>
                                </div>
                                <div class="datagrid-item">
                                    <div class="datagrid-title">Comuna</div>
                                    <div class="datagrid-content">{{ $junta->comuna->nombre_comuna ?? 'N/A' }}</div>
                                </div>
                                <div class="datagrid-item">
                                    <div class="datagrid-title">Barrio</div>
                                    <div class="datagrid-content">{{ $junta->barrio->nombre_barrio ?? 'N/A' }}</div>
                                </div>
                                <div class="datagrid-item">
                                    <div class="datagrid-title">Vereda</div>
                                    <div class="datagrid-content">{{ $junta->vereda->nombre_vereda ?? 'N/A' }}</div>
                                </div>
                                <div class="datagrid-item">
                                    <div class="datagrid-title">Corregimiento</div>
                                    <div class="datagrid-content">{{ $junta->corregimiento->nombre_corregimiento ?? 'N/A' }}</div>
                                </div>
                                <div class="datagrid-item">
                                    <div class="datagrid-title">Zona</div>
                                    <div class="datagrid-content">{{ $junta->zona->nombre_zona ?? 'N/A' }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Mapa -->
                <div class="col-md-6">
                    <div class="card h-100">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="ti ti-map-pin me-2"></i>
                                Ubicación Geográfica
                            </h3>
                        </div>
                        <div class="card-body p-0">
                            <div id="mapa-detalle" style="height: 400px; width: 100%;"></div>
                        </div>
                        <div class="card-footer">
                            <div class="row">
                                <div class="col-6">
                                    <label class="form-label text-muted mb-1">Latitud</label>
                                    <div class="form-control-plaintext">{{ $junta->lat ?? 'No definida' }}</div>
                                </div>
                                <div class="col-6">
                                    <label class="form-label text-muted mb-1">Longitud</label>
                                    <div class="form-control-plaintext">{{ $junta->log ?? 'No definida' }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Editar (Reutilizado del index si es necesario, o redirigir) -->
<!-- En este caso, como el modal está en index, el botón editar podría redirigir al index con un parámetro para abrir el modal, 
     o simplemente podríamos implementar un modal aquí también. 
     Para simplificar y mantener consistencia, el botón editar aquí redirigirá al index y abrirá el modal allí si es posible, 
     o podríamos incluir el modal aquí. 
     
     Dado que el usuario pidió corregir el error de vista no encontrada, crearé la vista.
     Para la edición, usaré un script simple que redirija o muestre un mensaje si no se quiere duplicar el modal.
     Sin embargo, el botón de editar en el header llama a `editarJunta`. Necesitamos esa función.
-->

@endsection

@push('scripts')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Inicializar mapa si hay coordenadas
        const lat = {{ $junta->lat ?? 'null' }};
        const lng = {{ $junta->log ?? 'null' }};
        const nombre = "{{ $junta->name }}";
        const tipo = "{{ $junta->tipo_junta->name ?? 'Junta' }}";
        const tipoId = {{ $junta->id_tipo_junta ?? 0 }};

        if (lat && lng) {
            const mapa = L.map('mapa-detalle').setView([lat, lng], 15);
            
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap contributors'
            }).addTo(mapa);

            // Configurar icono con color según el tipo (misma lógica que index)
            const colors = ['blue', 'red', 'green', 'orange', 'violet', 'gold', 'grey', 'black'];
            const colorIndex = tipoId % colors.length;
            const colorName = colors[colorIndex];
            
            const customIcon = new L.Icon({
                iconUrl: `https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-${colorName}.png`,
                shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
                iconSize: [25, 41],
                iconAnchor: [12, 41],
                popupAnchor: [1, -34],
                shadowSize: [41, 41]
            });

            L.marker([lat, lng], {icon: customIcon})
                .addTo(mapa)
                .bindPopup(`<b>${nombre}</b><br>${tipo}`)
                .openPopup();
        } else {
            document.getElementById('mapa-detalle').innerHTML = 
                '<div class="d-flex align-items-center justify-content-center h-100 text-muted">Sin ubicación geográfica registrada</div>';
        }
    });

    function editarJunta(id) {
        // Redirigir al index y abrir modal (requeriría lógica extra en index)
        // O simplemente mostrar alerta por ahora
        // Lo ideal sería tener el modal aquí también o una vista de edición separada.
        // Como solución rápida, redirigimos al index.
        window.location.href = "{{ route('juntas.index') }}";
    }
</script>
@endpush
