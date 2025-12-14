{{-- Modal de Detalles del Ciudadano con Gestión de Hogares --}}

<div class="modal fade" id="detalleModal" tabindex="-1" aria-labelledby="detalleModalLabel" aria-hidden="true" x-data="detalleModalManager()" x-cloak style="display: none;">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content">
            <!-- Header del Modal -->
            <div class="modal-header" style="background: linear-gradient(135deg, #525c6b 0%, #b0b4bb 100%); color: white;">
                <div class="d-flex align-items-center">
                    <div class="avatar-container me-3">
                        <div class="avatar-circle bg-secondary text-white" x-text="getInitials()"></div>
                    </div>
                    <div>
                        <h5 class="modal-title mb-0" x-text="getNombreCompleto()"></h5>
                        <small class="opacity-75" x-text="ciudadano?.identificacion"></small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Body del Modal -->
            <div class="modal-body p-0">
                <div class="container-fluid">
                    <div class="row h-100">
                        <!-- Columna Izquierda: Información del Ciudadano -->
                        <div class="col-md-4 border-end bg-light">
                            <div class="p-4">
                                <h6 class="text-muted mb-3">
                                    <i class="fas fa-user-circle"></i> Información Personal
                                </h6>
                                
                                <!-- Información Básica -->
                                <div class="info-section mb-4">
                                    <div class="info-item" x-show="ciudadano?.tipo_identificacion?.descripcion">
                                        <label>Tipo de Identificación:</label>
                                        <span x-text="ciudadano?.tipo_identificacion?.descripcion"></span>
                                    </div>
                                    <div class="info-item">
                                        <label>Identificación:</label>
                                        <span x-text="ciudadano?.identificacion"></span>
                                    </div>
                                    <div class="info-item" x-show="ciudadano?.fecha_nacimiento">
                                        <label>Fecha de Nacimiento:</label>
                                        <span x-text="formatFecha(ciudadano?.fecha_nacimiento)"></span>
                                    </div>
                                    <div class="info-item" x-show="ciudadano?.genero?.nombre">
                                        <label>Género:</label>
                                        <span x-text="ciudadano?.genero?.nombre"></span>
                                    </div>
                                    <div class="info-item" x-show="ciudadano?.email">
                                        <label>Email:</label>
                                        <span x-text="ciudadano?.email"></span>
                                    </div>
                                    <div class="info-item" x-show="ciudadano?.telefono">
                                        <label>Teléfono:</label>
                                        <span x-text="ciudadano?.telefono"></span>
                                    </div>
                                </div>

                                <!-- Ubicación -->
                                <div class="info-section mb-4" x-show="hasUbicacion()">
                                    <h6 class="text-muted mb-3">
                                        <i class="fas fa-map-marker-alt"></i> Ubicación
                                    </h6>
                                    <div class="info-item" x-show="ciudadano?.pais?.nombre">
                                        <label>País:</label>
                                        <span x-text="ciudadano?.pais?.nombre"></span>
                                    </div>
                                    <div class="info-item" x-show="ciudadano?.departamento?.nombre">
                                        <label>Departamento:</label>
                                        <span x-text="ciudadano?.departamento?.nombre"></span>
                                    </div>
                                    <div class="info-item" x-show="ciudadano?.ciudad?.nombre">
                                        <label>Ciudad:</label>
                                        <span x-text="ciudadano?.ciudad?.nombre"></span>
                                    </div>
                                    <div class="info-item" x-show="ciudadano?.barrio?.nombre">
                                        <label>Barrio:</label>
                                        <span x-text="ciudadano?.barrio?.nombre"></span>
                                    </div>
                                    <div class="info-item" x-show="ciudadano?.direccion">
                                        <label>Dirección:</label>
                                        <span x-text="ciudadano?.direccion"></span>
                                    </div>
                                    <div class="info-item" x-show="ciudadano?.estrato">
                                        <label>Estrato:</label>
                                        <span x-text="ciudadano?.estrato"></span>
                                    </div>
                                </div>

                                <!-- Información Social -->
                                <div class="info-section">
                                    <h6 class="text-muted mb-3">
                                        <i class="fas fa-users"></i> Información Social
                                    </h6>
                                    <div class="info-item" x-show="ciudadano?.estado_civil?.descripcion">
                                        <label>Estado Civil:</label>
                                        <span x-text="ciudadano?.estado_civil?.descripcion"></span>
                                    </div>
                                    <div class="info-item" x-show="ciudadano?.grupo_etnico?.descripcion">
                                        <label>Grupo Étnico:</label>
                                        <span x-text="ciudadano?.grupo_etnico?.descripcion"></span>
                                    </div>
                                    <div class="info-item" x-show="ciudadano?.nivel_educativo?.descripcion">
                                        <label>Nivel Educativo:</label>
                                        <span x-text="ciudadano?.nivel_educativo?.descripcion"></span>
                                    </div>
                                    <div class="info-item" x-show="ciudadano?.ocupacion?.descripcion">
                                        <label>Ocupación:</label>
                                        <span x-text="ciudadano?.ocupacion?.descripcion"></span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Columna Derecha: Gestión de Hogares -->
                        <div class="col-md-8">
                            <div class="p-4">
                                <!-- Pestañas de Navegación -->
                                <ul class="nav nav-tabs mb-4" id="hogarTabs" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link active" id="mis-hogares-tab" data-bs-toggle="tab" data-bs-target="#mis-hogares" type="button" role="tab">
                                            <i class="fas fa-home"></i> Mis Hogares (<span x-text="hogares.length"></span>)
                                        </button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="crear-hogar-tab" data-bs-toggle="tab" data-bs-target="#crear-hogar" type="button" role="tab">
                                            <i class="fas fa-plus-circle"></i> Crear Nuevo Hogar
                                        </button>
                                    </li>
                                </ul>

                                <div class="tab-content" id="hogarTabsContent">
                                    <!-- Tab: Mis Hogares -->
                                    <div class="tab-pane fade show active" id="mis-hogares" role="tabpanel">
                                        <!-- Lista de Hogares -->
                                        <div x-show="hogares.length === 0" class="text-center py-5">
                                            <div class="empty-state">
                                                <i class="fas fa-home fa-3x text-muted mb-3"></i>
                                                <h5 class="text-muted">No hay hogares registrados</h5>
                                                <p class="text-muted">Este ciudadano no pertenece a ningún hogar aún.</p>
                                                <button class="btn btn-primary" @click="activarTabCrearHogar()">
                                                    <i class="fas fa-plus"></i> Crear Primer Hogar
                                                </button>
                                            </div>
                                        </div>

                                        <!-- Cards de Hogares -->
                                        <div class="row" x-show="hogares.length > 0">
                                            <template x-for="hogar in hogares" :key="hogar.id">
                                                <div class="col-md-6 mb-4">
                                                    <div class="card hogar-card" :class="{ 'border-primary': hogar.es_cabeza }">
                                                        <div class="card-header d-flex justify-content-between align-items-center">
                                                            <h6 class="mb-0">
                                                                <i class="fas fa-home me-2"></i>
                                                                Hogar #<span x-text="hogar.id"></span>
                                                            </h6>
                                                            <div>
                                                                <span x-show="hogar.es_cabeza" class="badge bg-primary text-white">Cabeza de Hogar</span>
                                                                <span x-show="!hogar.es_cabeza" class="badge bg-secondary text-white" x-text="hogar.tipo_miembro"></span>
                                                            </div>
                                                        </div>
                                                        <div class="card-body">
                                                            <div class="mb-3">
                                                                <small class="text-muted">Cabeza de Hogar:</small>
                                                                <div x-text="hogar.cabeza_hogar_nombre"></div>
                                                            </div>
                                                            <div class="d-flex justify-content-between align-items-center">
                                                                <span class="text-muted">
                                                                    <i class="fas fa-users"></i> 
                                                                    <span x-text="hogar.total_miembros"></span> miembro<span x-text="hogar.total_miembros > 1 ? 's' : ''"></span>
                                                                </span>
                                                                <div class="btn-group">
                                                                    <button class="btn btn-sm btn-outline-primary" @click="verMiembrosHogar(hogar)" data-bs-toggle="tooltip" title="Ver miembros">
                                                                        <i class="fas fa-users"></i>
                                                                    </button>
                                                                    <button x-show="hogar.es_cabeza" class="btn btn-sm btn-outline-success" @click="agregarMiembro(hogar)" data-bs-toggle="tooltip" title="Agregar miembro">
                                                                        <i class="fas fa-user-plus"></i>
                                                                    </button>
                                                                    <button x-show="!hogar.es_cabeza" class="btn btn-sm btn-outline-danger" @click="salirDelHogar(hogar)" data-bs-toggle="tooltip" title="Salir del hogar">
                                                                        <i class="fas fa-sign-out-alt"></i>
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </template>
                                        </div>
                                    </div>

                                    <!-- Tab: Crear Nuevo Hogar -->
                                    <div class="tab-pane fade" id="crear-hogar" role="tabpanel">
                                        <div class="row">
                                            <div class="col-md-8 mx-auto">
                                                <div class="card border-0 shadow-sm">
                                                    <div class="card-body p-4">
                                                        <div class="text-center mb-4">
                                                            <div class="create-hogar-icon">
                                                                <i class="fas fa-home fa-3x text-primary mb-3"></i>
                                                            </div>
                                                            <h5>Crear Nuevo Hogar</h5>
                                                            <p class="text-muted">Este ciudadano será designado como cabeza del nuevo hogar</p>
                                                        </div>

                                                        <!-- Información del futuro hogar -->
                                                        <div class="future-hogar-preview p-3 bg-light rounded mb-4">
                                                            <div class="d-flex align-items-center mb-2">
                                                                <h6 class="text-primary mb-0 me-2">
                                                                    <i class="fas fa-info-circle"></i> Vista previa del hogar
                                                                </h6>
                                                                <span class="form-help" data-bs-toggle="popover" data-bs-placement="top"
                                                                      data-bs-html="true" data-bs-content="<p><strong>Cabeza de Hogar:</strong></p><p>El ciudadano actual será automáticamente designado como cabeza de hogar. Esta persona tendrá permisos para:</p><ul><li>Agregar nuevos miembros al hogar</li><li>Desvincular miembros (excepto a sí mismo)</li><li>Gestionar la composición familiar</li></ul><p><em>La cabeza de hogar no puede desvincularse del hogar por sí misma.</em></p>">?</span>
                                                            </div>
                                                            <div class="d-flex align-items-center">
                                                                <div class="avatar-sm me-3">
                                                                    <div class="avatar-circle-sm" x-text="getInitials()"></div>
                                                                </div>
                                                                <div>
                                                                    <strong x-text="getNombreCompleto()"></strong>
                                                                    <div class="text-muted small">Cabeza de Hogar</div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <!-- Zona de Drop para Agregar Miembros -->
                                                        <div class="d-flex align-items-center mb-2">
                                                            <h6 class="text-muted mb-0 me-2">Agregar Miembros al Hogar</h6>
                                                            <span class="form-help" data-bs-toggle="popover" data-bs-placement="top"
                                                                  data-bs-html="true" data-bs-content="<p><strong>Puedes agregar miembros de dos formas:</strong></p><ul><li><strong>Arrastrando:</strong> Busca ciudadanos en el sistema principal y arrástralos aquí</li><li><strong>Buscando:</strong> Haz clic en el área o en 'Buscar Ciudadanos' para abrir el buscador</li></ul><p><em>Los miembros se agregarán al hogar una vez que selecciones su tipo de parentesco.</em></p>">?</span>
                                                        </div>
                                                        <div class="drop-zone" 
                                                             @dragover.prevent 
                                                             @drop.prevent="handleDrop($event)"
                                                             @click="mostrarBuscadorMiembros()"
                                                             :class="{ 'drag-over': isDragOver }"
                                                             @dragenter.prevent="isDragOver = true"
                                                             @dragleave.prevent="isDragOver = false">
                                                            <div class="drop-zone-content">
                                                                <i class="fas fa-user-plus fa-2x text-muted mb-3"></i>
                                                                <h6 class="text-muted">Arrastra ciudadanos aquí para agregarlos al hogar</h6>
                                                                <p class="text-muted small mb-3">O haz clic en esta área para buscar</p>
                                                                <button class="btn btn-outline-primary btn-sm" @click.stop="mostrarBuscadorMiembros()">
                                                                    <i class="fas fa-search"></i> Buscar Ciudadanos
                                                                </button>
                                                            </div>
                                                        </div>

                                                        <!-- Lista de miembros a agregar -->
                                                        <div x-show="nuevosMiembros.length > 0" class="nuevos-miembros mt-4">
                                                            <div class="d-flex align-items-center mb-3">
                                                                <h6 class="text-success mb-0 me-2">
                                                                    <i class="fas fa-users"></i> Miembros a agregar al hogar:
                                                                </h6>
                                                                <span class="form-help" data-bs-toggle="popover" data-bs-placement="top"
                                                                      data-bs-html="true" data-bs-content="<p><strong>Selecciona el tipo de miembro:</strong></p><ul><li><strong>Cónyuge:</strong> Esposo o esposa</li><li><strong>Hijo/a:</strong> Hijos biológicos o adoptivos</li><li><strong>Padre/Madre:</strong> Padres del cabeza de hogar</li><li><strong>Hermano/a:</strong> Hermanos del cabeza de hogar</li><li><strong>Otro familiar:</strong> Otros parientes</li><li><strong>No familiar:</strong> Personas sin parentesco</li></ul><p><em>Es obligatorio seleccionar el tipo antes de crear el hogar.</em></p>">?</span>
                                                            </div>
                                                            <div class="miembros-list">
                                                                <template x-for="(miembro, index) in nuevosMiembros" :key="miembro.id">
                                                                    <div class="miembro-item d-flex align-items-center justify-content-between p-2 border rounded mb-2">
                                                                        <div class="d-flex align-items-center">
                                                                            <div class="avatar-xs me-2">
                                                                                <div class="avatar-circle-xs" x-text="miembro.iniciales"></div>
                                                                            </div>
                                                                            <div>
                                                                                <strong x-text="miembro.nombre_completo"></strong>
                                                                                <div class="text-muted small" x-text="miembro.identificacion"></div>
                                                                            </div>
                                                                        </div>
                                                                        <div class="d-flex align-items-center">
                                                                            <select class="form-select form-select-sm me-2" x-model="miembro.tipo_miembro" style="width: auto;" 
                                                                                    title="Selecciona la relación de este miembro con la cabeza de hogar">
                                                                                <option value="">Tipo de miembro</option>
                                                                                <template x-for="tipo in tiposMiembros" :key="tipo.id">
                                                                                    <option :value="tipo.id" x-text="tipo.name"></option>
                                                                                </template>
                                                                            </select>
                                                                            <button class="btn btn-sm btn-outline-danger" @click="removerMiembro(index)" 
                                                                                    title="Remover de la lista">
                                                                                <i class="fas fa-times"></i>
                                                                            </button>
                                                                        </div>
                                                                    </div>
                                                                </template>
                                                            </div>
                                                        </div>

                                                        <!-- Botones de Acción -->
                                                        <div class="text-center mt-4">
                                                            <div class="d-flex justify-content-center align-items-center mb-3">
                                                                <small class="text-muted me-2">¿Necesitas ayuda con el proceso?</small>
                                                                <span class="form-help" data-bs-toggle="popover" data-bs-placement="top"
                                                                      data-bs-html="true" data-bs-content="<p><strong>Proceso de creación de hogar:</strong></p><ol><li>Este ciudadano será la cabeza del hogar</li><li>Puedes agregar miembros ahora o después</li><li>Cada miembro debe tener un tipo de relación</li><li>Una vez creado, podrás gestionar el hogar desde 'Mis Hogares'</li></ol><p><em>Si no agregas miembros ahora, el hogar se creará solo con la cabeza de hogar y podrás agregar miembros posteriormente.</em></p>">?</span>
                                                            </div>
                                                            <button class="btn btn-secondary me-2" data-bs-toggle="tab" data-bs-target="#mis-hogares">
                                                                <i class="fas fa-arrow-left"></i> Cancelar
                                                            </button>
                                                            <button class="btn btn-success" @click="crearHogar()" :disabled="creandoHogar">
                                                                <span x-show="!creandoHogar">
                                                                    <i class="fas fa-home"></i> Crear Hogar
                                                                </span>
                                                                <span x-show="creandoHogar">
                                                                    <i class="fas fa-spinner fa-spin"></i> Creando...
                                                                </span>
                                                            </button>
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
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal de Búsqueda de Ciudadanos -->
<div class="modal fade" id="buscadorModal" tabindex="-1" x-data="buscadorCiudadanos()">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-search"></i> Buscar Ciudadanos
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            
            <div class="modal-body">
                <!-- Buscador -->
                <div class="mb-3">
                    <div class="d-flex align-items-center mb-2">
                        <label class="form-label mb-0 me-2">Buscar Ciudadanos</label>
                        <span class="form-help" data-bs-toggle="popover" data-bs-placement="top"
                              data-bs-html="true" data-bs-content="<p><strong>Cómo buscar:</strong></p><ul><li><strong>Por nombre:</strong> Escribe el primer o segundo nombre</li><li><strong>Por apellido:</strong> Escribe el primer o segundo apellido</li><li><strong>Por identificación:</strong> Escribe el número de documento</li></ul><p><em>La búsqueda es en tiempo real y no distingue mayúsculas de minúsculas.</em></p><p><strong>Selección:</strong> Haz clic en los ciudadanos para seleccionarlos o arrástralos directamente al hogar.</p>">?</span>
                    </div>
                    <input type="text" 
                           class="form-control" 
                           placeholder="Buscar por nombre, apellido o identificación..." 
                           x-model="busqueda"
                           @input.debounce.300ms="buscarCiudadanos()">
                </div>

                <!-- Resultados -->
                <div x-show="resultados.length === 0 && !buscando" class="text-center py-4 text-muted">
                    <i class="fas fa-search fa-2x mb-3"></i>
                    <p>Ingresa un término para buscar ciudadanos</p>
                </div>

                <div x-show="buscando" class="text-center py-4">
                    <i class="fas fa-spinner fa-spin fa-2x text-primary"></i>
                    <p class="text-muted mt-2">Buscando...</p>
                </div>

                <div class="resultados-busqueda" x-show="resultados.length > 0">
                    <template x-for="ciudadano in resultados" :key="ciudadano.id">
                        <div class="resultado-item d-flex align-items-center justify-content-between p-3 border rounded mb-2" 
                             :class="{ 'selected': ciudadano.selected }"
                             @click="toggleSeleccion(ciudadano)"
                             draggable="true"
                             @dragstart="setDragData($event, ciudadano)"
                             style="cursor: move;">
                            <div class="d-flex align-items-center">
                                <div class="avatar-xs me-3">
                                    <div class="avatar-circle-xs" x-text="ciudadano.iniciales"></div>
                                </div>
                                <div>
                                    <strong x-text="ciudadano.nombre_completo"></strong>
                                    <div class="text-muted small" x-text="ciudadano.identificacion"></div>
                                    <div class="text-muted small" x-text="ciudadano.ubicacion"></div>
                                </div>
                            </div>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-grip-vertical text-muted me-2" title="Arrastra para agregar al hogar"></i>
                                <i x-show="ciudadano.selected" class="fas fa-check-circle text-success fa-lg"></i>
                                <i x-show="!ciudadano.selected" class="far fa-circle text-muted"></i>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" @click="agregarSeleccionados()" :disabled="!tieneSeleccionados()">
                    <i class="fas fa-user-plus"></i> Agregar Seleccionados
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Estilos CSS -->
<style>
/* Avatar Styles */
.avatar-container {
    width: 60px;
    height: 60px;
}

.avatar-circle {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    background: rgba(255,255,255,0.2);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    font-weight: bold;
    color: white;
}

.avatar-sm {
    width: 40px;
    height: 40px;
}

.avatar-circle-sm {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    font-weight: bold;
    color: white;
}

.avatar-xs {
    width: 32px;
    height: 32px;
}

.avatar-circle-xs {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    font-weight: bold;
    color: white;
}

/* Info Styles */
.info-section {
    background: white;
    padding: 1rem;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
}

.info-item {
    display: flex;
    justify-content: space-between;
    padding: 0.5rem 0;
    border-bottom: 1px solid #f0f0f0;
}

.info-item:last-child {
    border-bottom: none;
}

.info-item label {
    font-weight: 600;
    color: #6c757d;
    margin-bottom: 0;
}

.info-item span {
    color: #495057;
    text-align: right;
}

/* Hogar Cards */
.hogar-card {
    transition: transform 0.2s, box-shadow 0.2s;
}

.hogar-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

/* Drop Zone */
.drop-zone {
    border: 2px dashed #dee2e6;
    border-radius: 12px;
    padding: 2rem;
    text-align: center;
    transition: all 0.3s ease;
    cursor: pointer;
    background: linear-gradient(145deg, #ffffff, #f8f9fa);
    box-shadow: inset 0 1px 3px rgba(0,0,0,0.1);
}

.drop-zone:hover {
    border-color: #007bff;
    background-color: #f8f9ff;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,123,255,0.15);
}

.drop-zone.drag-over {
    border-color: #28a745;
    background: linear-gradient(145deg, #e7f5e7, #f1f9f1);
    transform: scale(1.02);
    box-shadow: 0 6px 20px rgba(40,167,69,0.25);
}

.drop-zone-content {
    pointer-events: none;
}

/* Resultado Items */
.resultado-item {
    transition: all 0.2s ease;
    user-select: none;
    color: #212529 !important; /* Color negro para el texto */
}

.resultado-item:hover {
    background-color: #f8f9fa;
    transform: translateY(-1px);
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    color: #212529 !important; /* Mantener color negro en hover */
}

.resultado-item[draggable="true"]:hover {
    cursor: move;
}

.resultado-item.selected {
    background-color: #e3f2fd;
    border-color: #2196F3;
    color: #212529 !important; /* Mantener color negro cuando está seleccionado */
}

/* Elementos de texto dentro de los resultados */
.resultado-item strong {
    color: #212529 !important; /* Nombre completo en negro */
}

.resultado-item .text-muted {
    color: #6c757d !important; /* Texto secundario en gris */
}

/* Empty State */
.empty-state {
    padding: 2rem;
}

/* Miembros List */
.miembro-item {
    background: #f8f9fa;
    transition: background-color 0.2s;
}

.miembro-item:hover {
    background: #e9ecef;
}

/* Resultado Item - Estilos adicionales */
.resultado-item {
    cursor: pointer;
    transition: all 0.2s;
    color: #212529 !important; /* Color negro para el texto */
}

.resultado-item:hover {
    background-color: #f8f9fa;
    color: #212529 !important; /* Mantener color negro en hover */
}

.resultado-item.selected {
    background-color: #e3f2fd;
    border-color: #2196f3;
    color: #212529 !important; /* Mantener color negro cuando está seleccionado */
}

/* Asegurar que todos los elementos de texto sean visibles */
.resultado-item * {
    color: inherit !important;
}

.resultado-item strong {
    color: #212529 !important;
    font-weight: 600;
}

.resultado-item .text-muted {
    color: #6c757d !important;
}

/* Future Hogar Preview */
.future-hogar-preview {
    border-left: 4px solid #007bff;
}

/* Create Hogar Icon Animation */
.create-hogar-icon {
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.05); }
    100% { transform: scale(1); }
}

/* Custom Scrollbar */
.resultados-busqueda {
    max-height: 400px;
    overflow-y: auto;
}

.resultados-busqueda::-webkit-scrollbar {
    width: 6px;
}

.resultados-busqueda::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 3px;
}

.resultados-busqueda::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 3px;
}

.resultados-busqueda::-webkit-scrollbar-thumb:hover {
    background: #a8a8a8;
}

/* Form Help Styles */
.form-help {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 18px;
    height: 18px;
    border-radius: 50%;
    background-color: #6c757d;
    color: white;
    font-size: 12px;
    font-weight: bold;
    cursor: help;
    transition: all 0.2s ease;
}

.form-help:hover {
    background-color: #495057;
    transform: scale(1.1);
}
</style>

<!-- JavaScript del Modal -->
<script>
function detalleModalManager() {
    return {
        ciudadano: null,
        hogares: [],
        nuevosMiembros: [],
        tiposMiembros: [],
        isDragOver: false,
        creandoHogar: false,
        modalInicializado: false,
        hogarParaAgregar: null,

        // Esta función se ejecuta automáticamente al cargar Alpine.js
        // NO debe hacer nada, solo inicializar variables
        init() {
            // Solo inicializar el estado sin hacer llamadas async
            console.log('Modal Alpine.js inicializado - esperando datos del ciudadano');
            
            // Establecer instancia global para acceso desde buscador
            window.detalleModalInstance = this;
            
            // Inicializar tooltips cuando se carga el modal
            this.$nextTick(() => {
                this.inicializarTooltips();
            });
        },

        // Inicializar cuando se abre el modal con datos del ciudadano
        async inicializarModal(ciudadanoData) {
            console.log('Iniciando inicializarModal con datos:', ciudadanoData);
            
            if (!ciudadanoData) {
                console.error('Error: No se proporcionaron datos del ciudadano (null/undefined)');
                this.showToast('Error', 'No se proporcionaron datos del ciudadano', 'error');
                return;
            }
            
            if (!ciudadanoData.id) {
                console.error('Error: Los datos del ciudadano no tienen ID válido:', ciudadanoData);
                this.showToast('Error', 'Los datos del ciudadano no tienen un identificador válido', 'error');
                return;
            }
            
            console.log('Datos válidos recibidos, continuando con la inicialización...');
            this.ciudadano = ciudadanoData;
            this.modalInicializado = true;
            
            try {
                await this.cargarTiposMiembros();
                await this.cargarHogares();
                console.log('Inicialización del modal completada exitosamente');
                
                // Inicializar tooltips después de cargar los datos
                this.$nextTick(() => {
                    this.inicializarTooltips();
                });
            } catch (error) {
                console.error('Error durante la inicialización del modal:', error);
                this.showToast('Error', 'Error al cargar datos del modal: ' + error.message, 'error');
            }
        },

        // Cargar tipos de miembros
        async cargarTiposMiembros() {
            try {
                const response = await fetch('/api/v1/catalogos/tipos-miembros', {
                    headers: { 'Authorization': 'Bearer ' + this.getToken() }
                });
                const data = await response.json();
                if (data.success) {
                    this.tiposMiembros = data.data;
                }
            } catch (e) {
                console.error('Error cargando tipos de miembros:', e);
            }
        },

        // Cargar hogares del ciudadano
        async cargarHogares() {
            try {
                if (!this.modalInicializado || !this.ciudadano || !this.ciudadano.id) {
                    console.warn('Modal no inicializado o no hay ciudadano válido para cargar hogares');
                    this.hogares = [];
                    return;
                }
                
                const response = await fetch(`/api/v1/hogares/ciudadano/${this.ciudadano.id}`, {
                    headers: { 'Authorization': 'Bearer ' + this.getToken() }
                });
                const data = await response.json();
                if (data.success) {
                    this.hogares = data.data;
                }
            } catch (e) {
                console.error('Error cargando hogares:', e);
                this.hogares = [];
            }
        },

        // Crear nuevo hogar
        async crearHogar() {
            if (!this.modalInicializado || !this.ciudadano || !this.ciudadano.id) {
                this.showToast('Error', 'No hay datos del ciudadano para crear el hogar', 'error');
                return;
            }

            this.creandoHogar = true;
            try {
                const payload = {
                    id_cabeza_hogar: this.ciudadano.id,
                    miembros: this.nuevosMiembros.map(m => ({
                        id_ciudadano: m.id,
                        id_tipo_miembro: m.tipo_miembro
                    }))
                };

                const response = await fetch('/api/v1/hogares', {
                    method: 'POST',
                    headers: {
                        'Authorization': 'Bearer ' + this.getToken(),
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(payload)
                });

                const data = await response.json();
                if (data.success) {
                    this.showToast('Éxito', 'Hogar creado exitosamente', 'success');
                    this.nuevosMiembros = [];
                    await this.cargarHogares();
                    // Cambiar a la pestaña de hogares
                    document.querySelector('#mis-hogares-tab').click();
                    // Reinicializar tooltips para los nuevos elementos
                    this.$nextTick(() => {
                        this.inicializarTooltips();
                    });
                } else {
                    throw new Error(data.message);
                }
            } catch (e) {
                console.error('Error creando hogar:', e);
                this.showToast('Error', 'No se pudo crear el hogar', 'error');
            } finally {
                this.creandoHogar = false;
            }
        },

        // Mostrar buscador de miembros
        mostrarBuscadorMiembros() {
            try {
                const modalElement = document.getElementById('buscadorModal');
                if (!modalElement) {
                    console.error('No se encontró el elemento buscadorModal');
                    this.showToast('Error', 'No se pudo abrir el buscador de ciudadanos', 'error');
                    return;
                }
                
                // Actualizar título del modal según el contexto
                const titleElement = modalElement.querySelector('.modal-title');
                if (titleElement) {
                    if (this.hogarParaAgregar) {
                        titleElement.innerHTML = `<i class="fas fa-user-plus"></i> Agregar Miembros al Hogar #${this.hogarParaAgregar.id}`;
                    } else {
                        titleElement.innerHTML = '<i class="fas fa-search"></i> Buscar Ciudadanos';
                    }
                }
                
                // Usar setTimeout para evitar problemas de contexto
                setTimeout(() => {
                    try {
                        const buscadorModal = new bootstrap.Modal(modalElement);
                        
                        // Agregar listener para limpiar cuando se cierre
                        modalElement.addEventListener('hidden.bs.modal', () => {
                            this.hogarParaAgregar = null;
                        }, { once: true });
                        
                        buscadorModal.show();
                    } catch (modalError) {
                        console.error('Error al crear el modal:', modalError);
                        this.showToast('Error', 'Error al abrir el buscador: ' + modalError.message, 'error');
                    }
                }, 0);
            } catch (error) {
                console.error('Error en mostrarBuscadorMiembros:', error);
                this.showToast('Error', 'Error al mostrar buscador: ' + error.message, 'error');
            }
        },

        // Handle drop de ciudadanos
        handleDrop(event) {
            this.isDragOver = false;
            
            try {
                // Obtener datos del drag
                const dragData = event.dataTransfer.getData('application/json');
                
                if (dragData) {
                    const ciudadano = JSON.parse(dragData);
                    console.log('Ciudadano arrastrado:', ciudadano);
                    
                    // Verificar si ya está en la lista
                    const yaExiste = this.nuevosMiembros.some(m => m.id === ciudadano.id);
                    if (yaExiste) {
                        this.showToast('Advertencia', 'Este ciudadano ya está en la lista de miembros', 'warning');
                        return;
                    }
                    
                    // Agregar a la lista de nuevos miembros
                    this.nuevosMiembros.push({
                        id: ciudadano.id,
                        nombre_completo: `${ciudadano.nombre1 || ''} ${ciudadano.nombre2 || ''} ${ciudadano.apellido1 || ''} ${ciudadano.apellido2 || ''}`.trim(),
                        identificacion: ciudadano.identificacion || '',
                        iniciales: this.getIniciales(ciudadano),
                        tipo_miembro: ''
                    });
                    
                    this.showToast('Éxito', 'Ciudadano agregado al hogar', 'success');
                } else {
                    console.log('No se encontraron datos de drag. Abriendo buscador...');
                    this.mostrarBuscadorMiembros();
                }
            } catch (error) {
                console.error('Error en handleDrop:', error);
                // Si hay error en el drop, abrir el buscador como alternativa
                this.mostrarBuscadorMiembros();
            }
        },

        // Obtener iniciales del ciudadano
        getIniciales(ciudadano) {
            const nombre = ciudadano.nombre1 || '';
            const apellido = ciudadano.apellido1 || '';
            return (nombre.charAt(0) + apellido.charAt(0)).toUpperCase();
        },

        // Remover miembro de la lista
        removerMiembro(index) {
            this.nuevosMiembros.splice(index, 1);
        },

        // Ver miembros del hogar
        async verMiembrosHogar(hogar) {
            try {
                const response = await fetch(`/api/v1/hogares/${hogar.id}/miembros`, {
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
                    // Crear contenido HTML de los miembros
                    let miembrosHtml = '<div class="list-group">';
                    
                    data.data.forEach(miembro => {
                        const esActual = miembro.id_ciudadano == this.ciudadano.id;
                        const badgeClass = miembro.es_cabeza ? 'bg-primary' : 'bg-secondary';
                        const tipoMiembro = miembro.es_cabeza ? 'Cabeza de Hogar' : (miembro.tipo_miembro || 'Miembro');
                        const puedeDesvincular = !miembro.es_cabeza && (this.esCabezaDelHogar(hogar) || esActual);
                        
                        miembrosHtml += `
                            <div class="list-group-item d-flex justify-content-between align-items-center ${esActual ? 'bg-light' : ''}">
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">${miembro.nombre_completo}</h6>
                                    <p class="mb-1 text-muted small">${miembro.numero_identificacion}</p>
                                    ${miembro.telefono ? `<small class="text-muted">${miembro.telefono}</small>` : ''}
                                </div>
                                <div class="text-end d-flex align-items-center">
                                    <div class="me-3">
                                        <span class="badge ${badgeClass} text-white">${tipoMiembro}</span>
                                        ${esActual ? '<br><small class="text-primary"><i class="fas fa-user"></i> Eres tú</small>' : ''}
                                    </div>
                                    ${puedeDesvincular ? `
                                        <button class="btn btn-sm btn-outline-danger" 
                                                onclick="window.detalleModalInstance.desvincularMiembro(${hogar.id}, ${miembro.id_ciudadano}, '${miembro.nombre_completo}')"
                                                title="Desvincular del hogar">
                                            <i class="fas fa-user-times"></i>
                                        </button>
                                    ` : ''}
                                </div>
                            </div>
                        `;
                    });
                    
                    miembrosHtml += '</div>';
                    
                    // Agregar información sobre permisos
                    if (this.esCabezaDelHogar(hogar)) {
                        miembrosHtml += `
                            <div class="alert alert-info mt-3 mb-0" style="font-size: 0.85rem;">
                                <i class="fas fa-info-circle"></i>
                                <strong>Permisos:</strong> Como cabeza de hogar, puedes desvincular a cualquier miembro (excepto a ti mismo).
                            </div>
                        `;
                    } else {
                        miembrosHtml += `
                            <div class="alert alert-warning mt-3 mb-0" style="font-size: 0.85rem;">
                                <i class="fas fa-exclamation-triangle"></i>
                                <strong>Permisos:</strong> Solo puedes desvincularte a ti mismo. Para desvincular otros miembros, contacta al cabeza de hogar.
                            </div>
                        `;
                    }
                    
                    // Configurar botones según permisos
                    const buttons = {
                        confirm: {
                            text: '<i class="fas fa-sync-alt"></i> Actualizar Lista',
                            value: 'actualizar',
                            className: 'btn btn-success'
                        }
                    };
                    
                    // Si es cabeza de hogar, agregar botón para agregar miembros
                    if (this.esCabezaDelHogar(hogar)) {
                        buttons.deny = {
                            text: '<i class="fas fa-user-plus"></i> Agregar Miembro',
                            value: 'agregar',
                            className: 'btn btn-primary'
                        };
                    }
                    
                    // Mostrar modal con SweetAlert
                    Swal.fire({
                        title: `<i class="fas fa-users"  style="font-size: 0.9 rem;"a></i> Miembros del Hogar #${hogar.id}`,
                        html: miembrosHtml,
                        width: '700px',
                        showCloseButton: true,
                        showConfirmButton: true,
                        showDenyButton: this.esCabezaDelHogar(hogar),
                        confirmButtonText: '<i class="fas fa-sync-alt"></i> Actualizar Lista',
                        confirmButtonColor: '#28a745',
                        denyButtonText: '<i class="fas fa-user-plus"></i> Agregar Miembro',
                        denyButtonColor: '#007bff',
                        customClass: {
                            popup: 'text-start'
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            // Actualizar lista
                            setTimeout(() => {
                                this.verMiembrosHogar(hogar);
                            }, 100);
                        } else if (result.isDenied) {
                            // Agregar miembro
                            this.agregarMiembro(hogar);
                        }
                    });
                } else {
                    throw new Error(data.message);
                }
            } catch (error) {
                console.error('Error obteniendo miembros del hogar:', error);
                this.showToast('Error', 'No se pudieron obtener los miembros del hogar', 'error');
            }
        },

        // Agregar miembro al hogar
        async agregarMiembro(hogar) {
            // Mostrar el modal de búsqueda para seleccionar ciudadanos
            this.hogarParaAgregar = hogar;
            this.mostrarBuscadorMiembros();
        },

        // Salir del hogar
        async salirDelHogar(hogar) {
            const result = await Swal.fire({
                title: '¿Salir del hogar?',
                text: `¿Estás seguro de que quieres salir del Hogar #${hogar.id}?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Sí, salir del hogar',
                cancelButtonText: 'Cancelar'
            });
            
            if (!result.isConfirmed) {
                return;
            }
            
            try {
                const response = await fetch(`/api/v1/hogares/${hogar.id}/miembros/${this.ciudadano.id}`, {
                    method: 'DELETE',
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
                    this.showToast('Éxito', 'Has salido del hogar exitosamente', 'success');
                    // Recargar la lista de hogares
                    await this.cargarHogares();
                    // Reinicializar tooltips
                    this.$nextTick(() => {
                        this.inicializarTooltips();
                    });
                } else {
                    throw new Error(data.message);
                }
            } catch (error) {
                console.error('Error al salir del hogar:', error);
                this.showToast('Error', 'No se pudo salir del hogar: ' + error.message, 'error');
            }
        },

        // Desvincular miembro del hogar
        async desvincularMiembro(hogarId, ciudadanoId, nombreMiembro) {
            const result = await Swal.fire({
                title: '¿Desvincular miembro?',
                text: `¿Estás seguro de que quieres desvincular a ${nombreMiembro} del hogar?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Sí, desvincular',
                cancelButtonText: 'Cancelar'
            });
            
            if (!result.isConfirmed) {
                return;
            }
            
            try {
                const response = await fetch(`/api/v1/hogares/${hogarId}/miembros/${ciudadanoId}`, {
                    method: 'DELETE',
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
                    this.showToast('Éxito', `${nombreMiembro} ha sido desvinculado del hogar exitosamente`, 'success');
                    
                    // Si es el ciudadano actual quien se desvinculó, recargar hogares
                    if (ciudadanoId == this.ciudadano.id) {
                        await this.cargarHogares();
                        this.$nextTick(() => {
                            this.inicializarTooltips();
                        });
                    }
                    
                    // Cerrar el modal actual de miembros y volver a abrirlo actualizado
                    Swal.close();
                    setTimeout(() => {
                        const hogar = this.hogares.find(h => h.id == hogarId);
                        if (hogar) {
                            this.verMiembrosHogar(hogar);
                        }
                    }, 500);
                    
                } else {
                    throw new Error(data.message);
                }
            } catch (error) {
                console.error('Error al desvincular miembro:', error);
                this.showToast('Error', 'No se pudo desvincular el miembro: ' + error.message, 'error');
            }
        },

        // Utilities
        getInitials() {
            if (!this.modalInicializado || !this.ciudadano) return '';
            const nombre1 = this.ciudadano.nombre1 || '';
            const apellido1 = this.ciudadano.apellido1 || '';
            return (nombre1.charAt(0) + apellido1.charAt(0)).toUpperCase();
        },

        getNombreCompleto() {
            if (!this.modalInicializado || !this.ciudadano) return '';
            const parts = [
                this.ciudadano.nombre1 || '',
                this.ciudadano.nombre2 || '',
                this.ciudadano.apellido1 || '',
                this.ciudadano.apellido2 || ''
            ].filter(p => p.trim());
            return parts.join(' ');
        },

        formatFecha(fecha) {
            if (!fecha) return '';
            return new Date(fecha).toLocaleDateString('es-ES');
        },

        hasUbicacion() {
            if (!this.modalInicializado || !this.ciudadano) return false;
            return this.ciudadano?.pais?.nombre || 
                   this.ciudadano?.departamento?.nombre || 
                   this.ciudadano?.ciudad?.nombre || 
                   this.ciudadano?.direccion;
        },

        getToken() {
            return localStorage.getItem('sanctum_token') || '';
        },

        // Verificar si el ciudadano actual es cabeza del hogar
        esCabezaDelHogar(hogar) {
            return hogar && hogar.es_cabeza === true;
        },

        activarTabCrearHogar() {
            try {
                // Método 1: Buscar por ID del tab
                let tabElement = document.querySelector('#crear-hogar-tab');
                
                // Método 2: Buscar por data-bs-target si el método 1 falla
                if (!tabElement) {
                    tabElement = document.querySelector('button[data-bs-target="#crear-hogar"]');
                }
                
                if (tabElement) {
                    // Usar setTimeout para evitar problemas de contexto
                    setTimeout(() => {
                        const tab = new bootstrap.Tab(tabElement);
                        tab.show();
                    }, 0);
                } else {
                    console.error('No se pudo encontrar el tab para crear hogar');
                    this.showToast('Error', 'No se pudo cambiar al tab de crear hogar', 'error');
                }
            } catch (error) {
                console.error('Error al activar tab crear hogar:', error);
                this.showToast('Error', 'Error al cambiar de pestaña: ' + error.message, 'error');
            }
        },

        // Inicializar tooltips y popovers de Bootstrap
        inicializarTooltips() {
            try {
                // Destruir tooltips existentes para evitar duplicados
                const existingTooltips = document.querySelectorAll('[data-bs-toggle="tooltip"]');
                existingTooltips.forEach(element => {
                    const tooltipInstance = bootstrap.Tooltip.getInstance(element);
                    if (tooltipInstance) {
                        tooltipInstance.dispose();
                    }
                });

                // Destruir popovers existentes para evitar duplicados
                const existingPopovers = document.querySelectorAll('[data-bs-toggle="popover"]');
                existingPopovers.forEach(element => {
                    const popoverInstance = bootstrap.Popover.getInstance(element);
                    if (popoverInstance) {
                        popoverInstance.dispose();
                    }
                });

                // Inicializar nuevos tooltips
                const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
                const tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => 
                    new bootstrap.Tooltip(tooltipTriggerEl, {
                        placement: 'top',
                        trigger: 'hover focus'
                    })
                );

                // Inicializar nuevos popovers
                const popoverTriggerList = document.querySelectorAll('[data-bs-toggle="popover"]');
                const popoverList = [...popoverTriggerList].map(popoverTriggerEl => 
                    new bootstrap.Popover(popoverTriggerEl, {
                        trigger: 'hover focus',
                        container: 'body'
                    })
                );
                
                console.log(`Inicializados ${tooltipList.length} tooltips y ${popoverList.length} popovers`);
            } catch (error) {
                console.error('Error inicializando tooltips y popovers:', error);
            }
        },

        showToast(title, message, type) {
            // Reutilizar la función del componente padre
            if (window.ciudadanosManagerInstance) {
                window.ciudadanosManagerInstance.showToast(title, message, type);
            }
        }
    }
}

function buscadorCiudadanos() {
    return {
        busqueda: '',
        resultados: [],
        buscando: false,

        async buscarCiudadanos() {
            if (!this.busqueda.trim()) {
                this.resultados = [];
                return;
            }

            this.buscando = true;
            try {
                const response = await fetch(`/api/v1/ciudadanos/buscar?q=${encodeURIComponent(this.busqueda)}`, {
                    headers: { 
                        'Authorization': 'Bearer ' + this.getToken(),
                        'Accept': 'application/json'
                    }
                });
                
                if (!response.ok) {
                    throw new Error(`Error ${response.status}: ${response.statusText}`);
                }
                
                const data = await response.json();
                console.log('Respuesta de búsqueda:', data);
                
                if (data.success) {
                    this.resultados = data.data.map(c => {
                        console.log('Procesando ciudadano:', c);
                        const resultado = {
                            ...c,
                            selected: false,
                            iniciales: this.getIniciales(c),
                            nombre_completo: this.getNombreCompleto(c),
                            ubicacion: this.getUbicacion(c),
                            identificacion: c.numero_identificacion || c.identificacion || ''
                        };
                        console.log('Resultado procesado:', resultado);
                        return resultado;
                    });
                } else {
                    console.error('Error en búsqueda:', data.message);
                    this.resultados = [];
                }
            } catch (e) {
                console.error('Error buscando ciudadanos:', e);
                this.resultados = [];
                // Mostrar mensaje de error al usuario
                if (window.ciudadanosManagerInstance) {
                    window.ciudadanosManagerInstance.showToast('Error', 'Error al buscar ciudadanos: ' + e.message, 'error');
                }
            } finally {
                this.buscando = false;
            }
        },

        toggleSeleccion(ciudadano) {
            ciudadano.selected = !ciudadano.selected;
        },

        tieneSeleccionados() {
            return this.resultados.some(r => r.selected);
        },

        async agregarSeleccionados() {
            const seleccionados = this.resultados.filter(r => r.selected);
            
            if (!window.detalleModalInstance) {
                console.error('No se encontró la instancia del modal de detalle');
                return;
            }
            
            // Si hay un hogar para agregar miembros, agregar directamente
            if (window.detalleModalInstance.hogarParaAgregar) {
                await this.agregarMiembrosAHogar(seleccionados, window.detalleModalInstance.hogarParaAgregar);
            } else {
                // Si no, agregar a la lista para crear nuevo hogar
                seleccionados.forEach(ciudadano => {
                    window.detalleModalInstance.nuevosMiembros.push({
                        id: ciudadano.id,
                        nombre_completo: ciudadano.nombre_completo,
                        identificacion: ciudadano.identificacion,
                        iniciales: ciudadano.iniciales,
                        tipo_miembro: ''
                    });
                });
            }
            
            // Cerrar modal
            bootstrap.Modal.getInstance(document.getElementById('buscadorModal')).hide();
        },

        async agregarMiembrosAHogar(ciudadanos, hogar) {
            try {
                for (const ciudadano of ciudadanos) {
                    // Solicitar tipo de miembro antes de agregar
                    const { value: tipoMiembro } = await Swal.fire({
                        title: `Agregar ${ciudadano.nombre_completo}`,
                        text: 'Selecciona el tipo de miembro:',
                        input: 'select',
                        inputOptions: {
                            '2': 'Cónyuge',
                            '3': 'Hijo/a',
                            '4': 'Padre/Madre',
                            '5': 'Hermano/a',
                            '6': 'Otro familiar',
                            '7': 'No familiar'
                        },
                        inputPlaceholder: 'Selecciona el tipo de miembro',
                        showCancelButton: true,
                        confirmButtonText: 'Agregar',
                        cancelButtonText: 'Omitir',
                        inputValidator: (value) => {
                            if (!value) {
                                return 'Debes seleccionar un tipo de miembro';
                            }
                        }
                    });

                    if (!tipoMiembro) continue; // Si cancela, omitir este ciudadano

                    const response = await fetch(`/api/v1/hogares/${hogar.id}/miembros`, {
                        method: 'POST',
                        headers: {
                            'Authorization': 'Bearer ' + this.getToken(),
                            'Content-Type': 'application/json',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            id_ciudadano: ciudadano.id,
                            id_tipo_miembro: tipoMiembro
                        })
                    });

                    const data = await response.json();
                    
                    if (!data.success) {
                        throw new Error(data.message);
                    }
                }

                // Mostrar éxito y recargar hogares
                window.detalleModalInstance.showToast('Éxito', 'Miembros agregados al hogar exitosamente', 'success');
                window.detalleModalInstance.hogarParaAgregar = null; // Limpiar referencia
                await window.detalleModalInstance.cargarHogares();
                
                // Reinicializar tooltips
                window.detalleModalInstance.$nextTick(() => {
                    window.detalleModalInstance.inicializarTooltips();
                });

                // Actualizar gestión de hogares si estamos en esa vista
                if (window.hogaresManagerInstance) {
                    await window.hogaresManagerInstance.loadHogares();
                    // Reabrir el modal de gestión de miembros actualizado
                    setTimeout(() => {
                        window.hogaresManagerInstance.gestionarMiembros(hogar);
                    }, 500);
                }
                
            } catch (error) {
                console.error('Error agregando miembros al hogar:', error);
                window.detalleModalInstance.showToast('Error', 'Error al agregar miembros: ' + error.message, 'error');
            }
        },

        getIniciales(ciudadano) {
            const nombre1 = ciudadano['1er_nombre'] || ciudadano.nombre1 || '';
            const apellido1 = ciudadano['1er_apellido'] || ciudadano.apellido1 || '';
            return (nombre1.charAt(0) + apellido1.charAt(0)).toUpperCase();
        },

        getNombreCompleto(ciudadano) {
            const parts = [
                ciudadano['1er_nombre'] || ciudadano.nombre1 || '',
                ciudadano['2do_nombre'] || ciudadano.nombre2 || '',
                ciudadano['1er_apellido'] || ciudadano.apellido1 || '',
                ciudadano['2do_apellido'] || ciudadano.apellido2 || ''
            ].filter(p => p.trim());
            return parts.join(' ');
        },

        getUbicacion(ciudadano) {
            const parts = [
                ciudadano.ciudad?.nombre || ciudadano.ciudad?.nombre_ciudad || ciudadano.ciudad?.descripcion || '',
                ciudadano.departamento?.nombre || ciudadano.departamento?.descripcion || ''
            ].filter(p => p);
            return parts.join(', ');
        },

        setDragData(event, ciudadano) {
            // Configurar datos para el drag & drop
            const dragData = {
                id: ciudadano.id,
                nombre1: ciudadano['1er_nombre'] || ciudadano.nombre1 || '',
                nombre2: ciudadano['2do_nombre'] || ciudadano.nombre2 || '',
                apellido1: ciudadano['1er_apellido'] || ciudadano.apellido1 || '',
                apellido2: ciudadano['2do_apellido'] || ciudadano.apellido2 || '',
                identificacion: ciudadano.numero_identificacion || ciudadano.identificacion || ''
            };
            
            event.dataTransfer.setData('application/json', JSON.stringify(dragData));
            event.dataTransfer.effectAllowed = 'move';
            
            // Estilo visual durante el drag
            event.target.style.opacity = '0.7';
            setTimeout(() => {
                event.target.style.opacity = '1';
            }, 100);
        },

        getToken() {
            return localStorage.getItem('sanctum_token') || '';
        }
    }
}
</script>