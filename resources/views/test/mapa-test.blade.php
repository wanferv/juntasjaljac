@extends('layouts.tabler')

@section('title', 'Test de Mapa - Diagnóstico')

@section('content')
<!-- Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
     integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
     crossorigin=""/>

<style>
    .test-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 2rem;
    }

    .test-card {
        background: white;
        border-radius: 15px;
        padding: 2rem;
        margin-bottom: 2rem;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }

    .test-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 2rem;
        border-radius: 15px;
        margin-bottom: 2rem;
        text-align: center;
    }

    #testMap {
        height: 600px;
        border-radius: 15px;
        margin-bottom: 1rem;
        border: 3px solid #667eea;
    }

    .coordinate-display {
        background: #f8f9fa;
        padding: 1rem;
        border-radius: 10px;
        font-family: 'Courier New', monospace;
        font-size: 1rem;
        color: #667eea;
        font-weight: 600;
        border: 2px solid #dee2e6;
        text-align: center;
    }

    .status-indicator {
        display: inline-block;
        width: 12px;
        height: 12px;
        border-radius: 50%;
        margin-right: 8px;
    }

    .status-ok {
        background-color: #28a745;
        box-shadow: 0 0 10px rgba(40, 167, 69, 0.5);
    }

    .status-error {
        background-color: #dc3545;
        box-shadow: 0 0 10px rgba(220, 53, 69, 0.5);
    }

    .status-warning {
        background-color: #ffc107;
        box-shadow: 0 0 10px rgba(255, 193, 7, 0.5);
    }

    .diagnostic-panel {
        background: #f8f9fa;
        border-left: 4px solid #667eea;
        padding: 1rem;
        margin: 1rem 0;
        border-radius: 5px;
    }

    .btn-test {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        color: white;
        padding: 0.75rem 2rem;
        border-radius: 50px;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    }

    .btn-test:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        color: white;
    }

    .info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1rem;
        margin: 1rem 0;
    }

    .info-item {
        background: white;
        padding: 1rem;
        border-radius: 10px;
        border: 1px solid #dee2e6;
    }

    .info-label {
        font-size: 0.85rem;
        color: #6c757d;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 0.5rem;
    }

    .info-value {
        font-size: 1.2rem;
        font-weight: 600;
        color: #667eea;
    }
</style>

<div class="test-container" x-data="mapaTestApp()" x-init="init()">
    
    <!-- Encabezado -->
    <div class="test-header">
        <h1 class="display-5 fw-bold mb-2">
            <i class="fas fa-map-marked-alt"></i> Test de Mapa Leaflet
        </h1>
        <p class="mb-0">Diagnóstico y prueba de funcionalidad del mapa</p>
    </div>

    <!-- Panel de Estado -->
    <div class="test-card">
        <h4 class="mb-3">
            <i class="fas fa-heartbeat"></i> Estado del Sistema
        </h4>
        <div class="diagnostic-panel">
            <div class="row">
                <div class="col-md-4">
                    <span class="status-indicator" :class="diagnostico.leaflet ? 'status-ok' : 'status-error'"></span>
                    <strong>Leaflet:</strong>
                    <span x-text="diagnostico.leaflet ? `v${diagnostico.leafletVersion} ✓` : '✗ No cargado'"></span>
                </div>
                <div class="col-md-4">
                    <span class="status-indicator" :class="diagnostico.alpineJs ? 'status-ok' : 'status-error'"></span>
                    <strong>Alpine.js:</strong>
                    <span x-text="diagnostico.alpineJs ? 'Activo ✓' : '✗ No activo'"></span>
                </div>
                <div class="col-md-4">
                    <span class="status-indicator" :class="diagnostico.mapaInicializado ? 'status-ok' : 'status-warning'"></span>
                    <strong>Mapa:</strong>
                    <span x-text="diagnostico.mapaInicializado ? 'Inicializado ✓' : 'No inicializado'"></span>
                </div>
            </div>
        </div>

        <div class="info-grid mt-3">
            <div class="info-item">
                <div class="info-label">Clicks en el mapa</div>
                <div class="info-value" x-text="stats.clicks"></div>
            </div>
            <div class="info-item">
                <div class="info-label">Marcadores colocados</div>
                <div class="info-value" x-text="stats.markers"></div>
            </div>
            <div class="info-item">
                <div class="info-label">Zoom actual</div>
                <div class="info-value" x-text="stats.zoom"></div>
            </div>
            <div class="info-item">
                <div class="info-label">Tiles cargados</div>
                <div class="info-value" x-text="stats.tilesLoaded ? 'Sí ✓' : 'No ✗'"></div>
            </div>
        </div>
    </div>

    <!-- Mapa de Prueba -->
    <div class="test-card">
        <h4 class="mb-3">
            <i class="fas fa-map"></i> Mapa Interactivo
        </h4>
        
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i>
            <strong>Instrucciones:</strong> Haz clic en cualquier lugar del mapa para colocar un marcador y ver las coordenadas.
        </div>

        <div id="testMap"></div>

        <!-- Coordenadas -->
        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">
                    <i class="fas fa-globe"></i> Latitud
                </label>
                <div class="coordinate-display" x-text="coordenadas.latitud || 'Click en el mapa para seleccionar'"></div>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">
                    <i class="fas fa-globe"></i> Longitud
                </label>
                <div class="coordinate-display" x-text="coordenadas.longitud || 'Click en el mapa para seleccionar'"></div>
            </div>
        </div>

        <!-- Botones de Acción -->
        <div class="d-flex gap-2 justify-content-center">
            <button @click="reinicializarMapa()" class="btn btn-test">
                <i class="fas fa-sync-alt"></i> Reinicializar Mapa
            </button>
            <button @click="centrarEnCali()" class="btn btn-test">
                <i class="fas fa-crosshairs"></i> Centrar en Cali
            </button>
            <button @click="limpiarMarcadores()" class="btn btn-outline-danger">
                <i class="fas fa-trash"></i> Limpiar Marcadores
            </button>
            <button @click="ejecutarDiagnostico()" class="btn btn-outline-info">
                <i class="fas fa-stethoscope"></i> Diagnóstico Completo
            </button>
        </div>
    </div>

    <!-- Panel de Datos -->
    <div class="test-card">
        <h4 class="mb-3">
            <i class="fas fa-database"></i> Datos de Ubicación
        </h4>
        
        <div class="row">
            <div class="col-md-12">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>Campo</th>
                                <th>Valor</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><strong>Latitud</strong></td>
                                <td x-text="coordenadas.latitud || 'No seleccionada'"></td>
                            </tr>
                            <tr>
                                <td><strong>Longitud</strong></td>
                                <td x-text="coordenadas.longitud || 'No seleccionada'"></td>
                            </tr>
                            <tr>
                                <td><strong>Precisión</strong></td>
                                <td>8 decimales (~1.1mm de precisión)</td>
                            </tr>
                            <tr>
                                <td><strong>Sistema de coordenadas</strong></td>
                                <td>WGS84 (usado por GPS y OpenStreetMap)</td>
                            </tr>
                            <tr>
                                <td><strong>Marcadores activos</strong></td>
                                <td x-text="marcadores.length"></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Logs en Tiempo Real -->
    <div class="test-card">
        <h4 class="mb-3">
            <i class="fas fa-terminal"></i> Consola de Eventos
        </h4>
        <div style="background: #1e1e1e; color: #00ff00; padding: 1rem; border-radius: 10px; font-family: 'Courier New', monospace; max-height: 300px; overflow-y: auto;" x-ref="logConsole">
            <template x-for="(log, index) in logs" :key="index">
                <div x-text="log" style="margin: 2px 0;"></div>
            </template>
            <div x-show="logs.length === 0" style="color: #888;">
                [Sistema] Esperando eventos...
            </div>
        </div>
        <button @click="limpiarLogs()" class="btn btn-sm btn-outline-secondary mt-2">
            <i class="fas fa-eraser"></i> Limpiar Logs
        </button>
    </div>

</div>

<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
     integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
     crossorigin=""></script>

<script>
function mapaTestApp() {
    return {
        // Estado del sistema
        diagnostico: {
            leaflet: false,
            leafletVersion: 'N/A',
            alpineJs: true,
            mapaInicializado: false
        },

        // Estadísticas
        stats: {
            clicks: 0,
            markers: 0,
            zoom: 12,
            tilesLoaded: false
        },

        // Coordenadas
        coordenadas: {
            latitud: null,
            longitud: null
        },

        // Mapa y marcadores
        mapa: null,
        marcadores: [],

        // Logs
        logs: [],

        // Inicialización
        async init() {
            this.log('[INIT] Iniciando aplicación de prueba de mapa...');
            
            // Verificar Leaflet
            if (typeof L !== 'undefined') {
                this.diagnostico.leaflet = true;
                this.diagnostico.leafletVersion = L.version;
                this.log(`[LEAFLET] ✓ Leaflet v${L.version} cargado correctamente`);
            } else {
                this.log('[LEAFLET] ✗ ERROR: Leaflet no está disponible');
                return;
            }

            // Esperar a que el DOM esté listo
            await this.$nextTick();

            // Inicializar mapa con delay
            setTimeout(() => {
                this.inicializarMapa();
            }, 300);
        },

        // Inicializar mapa
        inicializarMapa() {
            try {
                this.log('[MAPA] Inicializando mapa...');

                // Limpiar mapa anterior si existe
                if (this.mapa) {
                    this.log('[MAPA] Removiendo instancia anterior...');
                    this.mapa.remove();
                    this.mapa = null;
                }

                // Verificar contenedor
                const container = document.getElementById('testMap');
                if (!container) {
                    this.log('[MAPA] ✗ ERROR: Contenedor #testMap no encontrado');
                    return;
                }

                const rect = container.getBoundingClientRect();
                this.log(`[MAPA] Contenedor encontrado: ${rect.width}x${rect.height}px`);

                if (rect.width === 0 || rect.height === 0) {
                    this.log('[MAPA] ⚠ WARNING: Contenedor con dimensiones 0');
                }

                // Crear mapa centrado en Cali, Colombia
                this.mapa = L.map('testMap').setView([3.4516, -76.5320], 12);
                this.log('[MAPA] ✓ Mapa creado con éxito');

                // Agregar tiles de OpenStreetMap
                const tileLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '© OpenStreetMap contributors',
                    maxZoom: 19
                });

                tileLayer.addTo(this.mapa);
                this.log('[MAPA] ✓ Capa de tiles agregada');

                // Evento cuando se cargan los tiles
                tileLayer.on('load', () => {
                    this.stats.tilesLoaded = true;
                    this.log('[TILES] ✓ Tiles cargados correctamente');
                });

                tileLayer.on('tileerror', (error) => {
                    this.log(`[TILES] ✗ ERROR cargando tile: ${error.tile.src}`);
                });

                // Forzar recalculo de tamaño
                setTimeout(() => {
                    if (this.mapa) {
                        this.mapa.invalidateSize();
                        this.log('[MAPA] ✓ Tamaño del mapa recalculado (invalidateSize)');
                    }
                }, 100);

                // Eventos del mapa
                this.mapa.on('click', (e) => {
                    this.onMapaClick(e);
                });

                this.mapa.on('zoomend', () => {
                    this.stats.zoom = this.mapa.getZoom();
                    this.log(`[ZOOM] Nivel de zoom: ${this.stats.zoom}`);
                });

                this.mapa.on('moveend', () => {
                    const center = this.mapa.getCenter();
                    this.log(`[MOVE] Centro: [${center.lat.toFixed(6)}, ${center.lng.toFixed(6)}]`);
                });

                this.diagnostico.mapaInicializado = true;
                this.log('[MAPA] ✓ Mapa inicializado completamente');

            } catch (error) {
                this.log(`[MAPA] ✗ ERROR: ${error.message}`);
                console.error('Error inicializando mapa:', error);
            }
        },

        // Evento click en el mapa
        onMapaClick(e) {
            this.stats.clicks++;
            
            // Guardar coordenadas con 8 decimales de precisión
            this.coordenadas.latitud = e.latlng.lat.toFixed(8);
            this.coordenadas.longitud = e.latlng.lng.toFixed(8);

            this.log(`[CLICK #${this.stats.clicks}] Coordenadas: [${this.coordenadas.latitud}, ${this.coordenadas.longitud}]`);

            // Agregar marcador
            const marker = L.marker([e.latlng.lat, e.latlng.lng])
                .addTo(this.mapa)
                .bindPopup(`
                    <div style="text-align: center;">
                        <strong>Marcador #${this.stats.markers + 1}</strong><br>
                        <small>Lat: ${this.coordenadas.latitud}</small><br>
                        <small>Lng: ${this.coordenadas.longitud}</small>
                    </div>
                `)
                .openPopup();

            this.marcadores.push(marker);
            this.stats.markers++;
            
            this.log(`[MARCADOR] ✓ Marcador #${this.stats.markers} agregado`);
        },

        // Reinicializar mapa
        reinicializarMapa() {
            this.log('[RESET] Reinicializando mapa...');
            this.limpiarMarcadores();
            this.inicializarMapa();
        },

        // Centrar en Cali
        centrarEnCali() {
            if (this.mapa) {
                this.mapa.setView([3.4516, -76.5320], 12);
                this.log('[MAPA] ✓ Centrado en Cali, Colombia');
            }
        },

        // Limpiar marcadores
        limpiarMarcadores() {
            this.marcadores.forEach(marker => marker.remove());
            this.marcadores = [];
            this.stats.markers = 0;
            this.coordenadas.latitud = null;
            this.coordenadas.longitud = null;
            this.log('[MARCADORES] ✓ Todos los marcadores eliminados');
        },

        // Ejecutar diagnóstico completo
        ejecutarDiagnostico() {
            this.log('[DIAGNÓSTICO] ===== INICIANDO DIAGNÓSTICO COMPLETO =====');
            
            // Leaflet
            if (typeof L !== 'undefined') {
                this.log(`[DIAGNÓSTICO] ✓ Leaflet disponible: v${L.version}`);
            } else {
                this.log('[DIAGNÓSTICO] ✗ Leaflet NO disponible');
            }

            // Alpine.js
            this.log('[DIAGNÓSTICO] ✓ Alpine.js funcionando correctamente');

            // Contenedor
            const container = document.getElementById('testMap');
            if (container) {
                const rect = container.getBoundingClientRect();
                this.log(`[DIAGNÓSTICO] ✓ Contenedor: ${rect.width}x${rect.height}px`);
                this.log(`[DIAGNÓSTICO] - Visible: ${rect.width > 0 && rect.height > 0 ? 'Sí' : 'No'}`);
            } else {
                this.log('[DIAGNÓSTICO] ✗ Contenedor NO encontrado');
            }

            // Mapa
            if (this.mapa) {
                this.log('[DIAGNÓSTICO] ✓ Mapa inicializado');
                this.log(`[DIAGNÓSTICO] - Zoom: ${this.mapa.getZoom()}`);
                const center = this.mapa.getCenter();
                this.log(`[DIAGNÓSTICO] - Centro: [${center.lat.toFixed(6)}, ${center.lng.toFixed(6)}]`);
                this.log(`[DIAGNÓSTICO] - Marcadores: ${this.marcadores.length}`);
            } else {
                this.log('[DIAGNÓSTICO] ✗ Mapa NO inicializado');
            }

            // Estadísticas
            this.log(`[DIAGNÓSTICO] Clicks: ${this.stats.clicks}`);
            this.log(`[DIAGNÓSTICO] Tiles cargados: ${this.stats.tilesLoaded ? 'Sí' : 'No'}`);

            this.log('[DIAGNÓSTICO] ===== DIAGNÓSTICO COMPLETADO =====');
        },

        // Sistema de logs
        log(message) {
            const timestamp = new Date().toLocaleTimeString('es-ES', { 
                hour12: false, 
                hour: '2-digit', 
                minute: '2-digit', 
                second: '2-digit',
                fractionalSecondDigits: 3
            });
            const logEntry = `[${timestamp}] ${message}`;
            this.logs.push(logEntry);
            console.log(logEntry);

            // Auto-scroll
            this.$nextTick(() => {
                const console = this.$refs.logConsole;
                if (console) {
                    console.scrollTop = console.scrollHeight;
                }
            });

            // Limitar logs a 50 entradas
            if (this.logs.length > 50) {
                this.logs.shift();
            }
        },

        limpiarLogs() {
            this.logs = [];
            this.log('[SISTEMA] Logs limpiados');
        }
    };
}
</script>

@endsection
