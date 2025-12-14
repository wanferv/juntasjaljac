@extends('layouts.public')

@section('title', 'Boletines - ' . $votacion->titulo)

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow-sm mb-4">
                <div class="card-body text-center">
                    <h1 class="h3 mb-2">{{ $votacion->titulo }}</h1>
                    <p class="text-muted">{{ $votacion->descripcion }}</p>
                    <div class="d-flex justify-content-center gap-2">
                        <span class="badge bg-primary" style="color: #fff;">{{ ucfirst($votacion->estado) }}</span>
                        <span class="badge bg-secondary" style="color: #fff;">{{ $votacion->votos_count }} Votos Totales</span>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h3 class="card-title mb-0">Boletines Oficiales Emitidos</h3>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0" id="tablaBoletines">
                        <thead class="table-light">
                            <tr>
                                <th>Boletín N°</th>
                                <th>Fecha de Emisión</th>
                                <th>Hash de Verificación (Blockchain)</th>
                                <th class="text-end">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td colspan="4" class="text-center py-4">
                                    <div class="spinner-border text-primary" role="status"></div>
                                    <div class="mt-2 text-muted">Cargando boletines...</div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <div class="text-center mt-4">
                <a href="{{ route('votaciones.dashboard.publico') }}" class="btn btn-link">
                    &larr; Volver al Dashboard de Elecciones
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Almacén temporal para los datos de los boletines
    window.boletinesData = {};
    let isLoadingBoletines = false;

    document.addEventListener('DOMContentLoaded', function() {
        console.log('DOM Cargado - Iniciando carga de boletines...');
        cargarBoletines();
    });

    function cargarBoletines() {
        // Prevenir peticiones duplicadas
        if (isLoadingBoletines) {
            console.log('Ya hay una petición de boletines en curso, ignorando...');
            return;
        }

        isLoadingBoletines = true;
        const url = `/api/v1/votaciones/{{ $votacion->id }}/boletines-publicos`;
        console.log('Cargando boletines desde:', url);

        fetch(url)
            .then(res => {
                console.log('Respuesta recibida:', res);
                if (!res.ok) {
                    throw new Error(`Error HTTP: ${res.status}`);
                }
                return res.json();
            })
            .then(data => {
                console.log('Datos recibidos:', data);
                const tbody = document.querySelector('#tablaBoletines tbody');
                console.log('Tabla tbody encontrada:', tbody);
                tbody.innerHTML = '';

                if (!data.success || !data.data || data.data.length === 0) {
                    console.log('No hay boletines o respuesta inválida');
                    tbody.innerHTML = `
                        <tr>
                            <td colspan="4" class="text-center py-4 text-muted">
                                <i class="ti ti-file-off fs-2 mb-2 d-block"></i>
                                No se han emitido boletines para esta votación aún.
                            </td>
                        </tr>
                    `;
                    return;
                }

                console.log('Procesando', data.data.length, 'boletines');
                data.data.forEach(boletin => {
                    // Guardar resultados en memoria para evitar problemas de comillas en HTML
                    window.boletinesData[boletin.id] = boletin.resultados;

                    const date = new Date(boletin.fecha_emision).toLocaleString();
                    tbody.innerHTML += `
                        <tr>
                            <td><strong>#${boletin.numero_boletin}</strong></td>
                            <td>${date}</td>
                            <td>
                                <code class="d-block text-truncate" style="max-width: 300px;" title="${boletin.hash_blockchain}">
                                    ${boletin.hash_blockchain}
                                </code>
                            </td>
                            <td class="text-end">
                                <a href="${boletin.pdf_url}" target="_blank" class="btn btn-sm btn-success me-1" title="Descargar PDF">
                                    <i class="ti ti-download"></i> PDF
                                </a>
                                <button class="btn btn-sm btn-outline-primary" onclick="verDetalleBoletin(${boletin.id}, '${date}', '${boletin.hash_blockchain}')">
                                    <i class="ti ti-eye"></i> Ver
                                </button>
                            </td>
                        </tr>
                    `;
                });
            })
            .catch(err => {
                console.error('Error cargando boletines:', err);
                document.querySelector('#tablaBoletines tbody').innerHTML = `
                    <tr>
                        <td colspan="4" class="text-center text-danger">
                            <div class="py-3">
                                <i class="ti ti-alert-circle fs-2 mb-2 d-block"></i>
                                <p class="mb-1">Error al cargar los boletines.</p>
                                <small class="text-muted">${err.message}</small>
                            </div>
                        </td>
                    </tr>
                `;
            })
            .finally(() => {
                isLoadingBoletines = false;
            });
    }

    function verDetalleBoletin(boletinId, date, hash) {
        const resultados = window.boletinesData[boletinId] || [];
        
        let html = `
            <div class="text-start">
                <p><strong>Fecha de Emisión:</strong> ${date}</p>
                <p><strong>Hash Blockchain:</strong> <code class="small">${hash}</code></p>
                <hr>
                <h6>Resultados en ese momento:</h6>
                <ul class="list-group">
        `;
        
        if (resultados.length > 0) {
            resultados.forEach(res => {
                html += `
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        ${res.nombre}
                        <span class="badge bg-primary rounded-pill">${res.votos} votos</span>
                    </li>
                `;
            });
        } else {
            html += `<li class="list-group-item text-muted">No hay detalles de resultados disponibles.</li>`;
        }
        
        html += `</ul></div>`;

        Swal.fire({
            title: 'Detalle del Boletín',
            html: html,
            width: '600px',
            confirmButtonText: 'Cerrar'
        });
    }
</script>
@endsection