@extends('layouts.tabler')

@section('title', 'Mapa de Juntas')

@section('content')
<div class="page-wrapper">
    <div class="page-body">
        <div class="container-xl">
            <div class="row row-cards">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">
                                <i class="ti ti-map-2 me-2"></i>
                                Visor Geográfico de Juntas (JAC / JAL) y Comunas
                            </h3>
                            <div class="card-actions">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge bg-blue text-blue-fg">
                                        <i class="ti ti-map-pin me-1"></i> JAC
                                    </span>
                                    <span class="badge bg-red text-red-fg">
                                        <i class="ti ti-map-pin me-1"></i> JAL
                                    </span>
                                    <span class="badge bg-orange text-orange-fg">
                                        <i class="ti ti-polygon me-1"></i> Comunas
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <div id="mapa-visor" style="height: 75vh; width: 100%;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<!-- Leaflet JS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // Función para obtener el token de Sanctum
    function getToken() {
        return localStorage.getItem('sanctum_token') || '';
    }

    let mapa;
    let capaJAC;
    let capaJAL;
    let capaComunas;
    let controlCapas;

    document.addEventListener('DOMContentLoaded', function() {
        inicializarMapa();
        cargarDatosMapa();
    });

    function inicializarMapa() {
        // Centrar en Cali
        mapa = L.map('mapa-visor').setView([3.4516, -76.5320], 12);

        // Capa base (OpenStreetMap)
        const osm = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors',
            maxZoom: 19
        }).addTo(mapa);

        // Inicializar grupos de capas
        capaJAC = L.layerGroup().addTo(mapa);
        capaJAL = L.layerGroup().addTo(mapa);
        capaComunas = L.layerGroup().addTo(mapa);

        // Control de capas
        const baseMaps = {
            "Mapa Base": osm
        };

        const overlayMaps = {
            '<span class="text-blue"><i class="ti ti-map-pin"></i> JAC (Juntas de Acción Comunal)</span>': capaJAC,
            '<span class="text-red"><i class="ti ti-map-pin"></i> JAL (Juntas Administradoras Locales)</span>': capaJAL,
            '<span class="text-orange"><i class="ti ti-polygon"></i> Comunas</span>': capaComunas
        };

        controlCapas = L.control.layers(baseMaps, overlayMaps, { collapsed: false }).addTo(mapa);
    }

    async function cargarDatosMapa() {
        try {
            Swal.fire({
                title: 'Cargando mapa...',
                text: 'Obteniendo datos geográficos',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            const token = getToken();
            if (!token) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error de autenticación',
                    text: 'No se encontró token de autenticación. Por favor recargue la página.',
                    timer: 3000,
                    showConfirmButton: false
                });
                return;
            }

            const response = await fetch('/api/v1/mapa/datos', {
                headers: {
                    'Authorization': `Bearer ${token}`,
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            if (!response.ok) throw new Error('Error al cargar datos del mapa');

            const data = await response.json();

            if (data.success) {
                procesarDatos(data.data);
                Swal.close();
            } else {
                throw new Error(data.message);
            }

        } catch (error) {
            console.error('Error:', error);
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'No se pudieron cargar los datos del mapa'
            });
        }
    }

    function procesarDatos(datos) {
        // 1. Procesar JAC (Azul)
        if (datos.jac && datos.jac.length > 0) {
            const iconJAC = crearIcono('blue');
            datos.jac.forEach(junta => {
                if (junta.lat && junta.log) {
                    L.marker([junta.lat, junta.log], { icon: iconJAC })
                        .bindPopup(crearPopup(junta, 'JAC'))
                        .addTo(capaJAC);
                }
            });
        }

        // 2. Procesar JAL (Rojo)
        if (datos.jal && datos.jal.length > 0) {
            const iconJAL = crearIcono('red');
            datos.jal.forEach(junta => {
                if (junta.lat && junta.log) {
                    L.marker([junta.lat, junta.log], { icon: iconJAL })
                        .bindPopup(crearPopup(junta, 'JAL'))
                        .addTo(capaJAL);
                }
            });
        }

        // 3. Procesar Comunas (Polígonos Naranja)
        if (datos.comunas) {
            L.geoJSON(datos.comunas, {
                style: function(feature) {
                    return {
                        color: "#ff7f00",
                        weight: 2,
                        opacity: 0.8,
                        fillOpacity: 0.1
                    };
                },
                onEachFeature: function(feature, layer) {
                    if (feature.properties && feature.properties.nombre) {
                        layer.bindTooltip(`Comuna ${feature.properties.nombre}`, {
                            permanent: false,
                            direction: "center",
                            className: "comuna-label"
                        });
                        
                        // Efecto hover
                        layer.on({
                            mouseover: function(e) {
                                var layer = e.target;
                                layer.setStyle({
                                    weight: 4,
                                    color: '#ff7f00',
                                    fillOpacity: 0.3
                                });
                            },
                            mouseout: function(e) {
                                var layer = e.target;
                                layer.setStyle({
                                    weight: 2,
                                    color: '#ff7f00',
                                    fillOpacity: 0.1
                                });
                            }
                        });
                    }
                }
            }).addTo(capaComunas);
        }
    }

    function crearIcono(color) {
        return new L.Icon({
            iconUrl: `https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-${color}.png`,
            shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
            iconSize: [25, 41],
            iconAnchor: [12, 41],
            popupAnchor: [1, -34],
            shadowSize: [41, 41]
        });
    }

    function crearPopup(junta, tipo) {
        return `
            <div class="text-center">
                <strong style="font-size:1.1em; color: #0b3a75;">${junta.name}</strong><br>
                <span class="badge ${tipo === 'JAC' ? 'bg-blue' : 'bg-red'} text-white mt-1 mb-1">${tipo}</span><br>
                <small>${junta.direccion || 'Sin dirección'}</small><br>
                <small class="text-muted">Barrio: ${junta.barrio?.name || 'N/A'}</small>
                <div class="mt-2">
                    <a href="/juntas/${junta.id}" class="btn btn-sm btn-outline-primary">Ver Detalle</a>
                </div>
            </div>
        `;
    }
</script>

<style>
    .comuna-label {
        background: transparent;
        border: none;
        box-shadow: none;
        font-weight: bold;
        color: #ff7f00;
        font-size: 14px;
        text-shadow: 1px 1px 0 #fff, -1px -1px 0 #fff, 1px -1px 0 #fff, -1px 1px 0 #fff;
    }
</style>
@endpush
