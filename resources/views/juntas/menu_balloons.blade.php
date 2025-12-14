@extends('layouts.tabler')

@section('content')
<div class="container-xl">
    <!-- Welcome Banner -->
    <div class="row mb-4 mt-3 "  >
        <div class="col-lg-4 mb-3 mb-lg-0">

                 <div class="col-lg-12 mb-3 mb-lg-0">
                    <div class="card bg-primary text-white h-100 overflow-hidden" style="background: linear-gradient(135deg, #003399 0%, #2050b3 100%); border: none; border-radius: 0.2rem;">
                        <div class="card-body position-relative p-4">
                            <div class="row align-items-center">
                                <div class="col-md-7 z-index-1">
                                    <h1 class="display-6 fw-bold mb-3">Bienvenido, {{ Auth::user()->name ?? 'Usuario' }}</h1>
                                    <p class="mb-4" style="opacity: 0.9; font-size: 1.1rem;">
                                        Sistema de Gestión Poblacional - Módulo de Juntas.
                                    </p>
                                    
                                    <div class="d-flex align-items-center">
                                        <div class="me-3">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-sun-filled text-yellow" width="40" height="40" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                <path d="M12 1.992a10 10 0 1 0 9.236 13.838c.341 -.82 -.476 -1.644 -1.298 -1.31a6.5 6.5 0 0 1 -6.864 -10.787l.077 -.08c.551 -.63 .113 -1.653 -.758 -1.653h-.266l-.068 -.006l-.06 -.002z" stroke-width="0" fill="currentColor" />
                                            </svg>
                                        </div>
                                        <div>
                                            <div class="h2 m-0 fw-bold">30°C</div>
                                            <div class="small">Temperatura actual</div>
                                            <div class="small" style="opacity: 0.8;">Sensación térmica 31°</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-5 d-none d-md-flex justify-content-center align-items-end position-relative" style="height: 100%;">
                                    <!-- Clouds -->
                                    <div class="position-absolute" style="top: 10px; right: 20px; opacity: 0.9;">
                                        <svg width="64" height="40" viewBox="0 0 64 40" fill="white"><path d="M48,16c0-8.8-7.2-16-16-16c-7.5,0-13.8,5.2-15.5,12.1C15.6,11.4,14.4,11,13,11c-6.1,0-11,4.9-11,11c0,0.4,0,0.7,0.1,1.1C0.9,23.6,0,24.7,0,26c0,3.3,2.7,6,6,6h42c8.8,0,16-7.2,16-16S56.8,16,48,16z"/></svg>
                                    </div>
                                    <div class="position-absolute" style="bottom: 20px; left: 0px; opacity: 0.7;">
                                        <svg width="48" height="30" viewBox="0 0 64 40" fill="white"><path d="M48,16c0-8.8-7.2-16-16-16c-7.5,0-13.8,5.2-15.5,12.1C15.6,11.4,14.4,11,13,11c-6.1,0-11,4.9-11,11c0,0.4,0,0.7,0.1,1.1C0.9,23.6,0,24.7,0,26c0,3.3,2.7,6,6,6h42c8.8,0,16-7.2,16-16S56.8,16,48,16z"/></svg>
                                    </div>
                                    
                                    <!-- Character (Simplified SVG) -->
                                    <svg width="140" height="160" viewBox="0 0 100 120" xmlns="http://www.w3.org/2000/svg">
                                        <g transform="translate(20, 20)">
                                            <!-- Body -->
                                            <path d="M10,100 L10,70 Q10,60 20,60 L40,60 Q50,60 50,70 L50,100 Z" fill="#f97316"/>
                                            <!-- Head -->
                                            <circle cx="30" cy="40" r="15" fill="#fca5a5"/>
                                            <!-- Hair -->
                                            <path d="M15,35 Q30,20 45,35 Q45,45 45,45 L15,45 Z" fill="#1e293b"/>
                                            <!-- Face -->
                                            <circle cx="25" cy="38" r="1.5" fill="#000"/>
                                            <circle cx="35" cy="38" r="1.5" fill="#000"/>
                                            <path d="M25,45 Q30,50 35,45" stroke="#000" fill="none"/>
                                        </g>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>  
                </div>

                <div class="col-lg-12 mb-3 mb-lg-0">
                    <div class="card h-100 border-0 shadow-sm" style="border-radius: 1rem;">
                        <div class="card-body text-center d-flex flex-column justify-content-center align-items-center p-4">
                            <h4 class="text-uppercase text-primary fw-bold mb-3 ls-1">INGRESASTE AL MÓDULO:</h4>
                            
                            <div class="mb-3 position-relative">
                                <div class="rounded-circle border border-3 border-primary d-flex align-items-center justify-content-center" style="width: 110px; height: 110px;">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-sitemap text-primary" width="56" height="56" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                    <rect x="3" y="15" width="6" height="6" rx="2" />
                                    <rect x="15" y="15" width="6" height="6" rx="2" />
                                    <rect x="9" y="3" width="6" height="6" rx="2" />
                                    <path d="M6 15v-1a2 2 0 0 1 2 -2h8a2 2 0 0 1 2 2v1" />
                                    <line x1="12" y1="9" x2="12" y2="12" />
                                    </svg>
                                </div>
                            </div>
                            
                            <h2 class="fw-bold mb-2">Juntas de Acción</h2>
                            <p class="text-muted small mb-0">
                                Gestión de JAL y JAC
                            </p>
                        </div>
                    </div>
                </div>
        </div>
        
        <div class="col-lg-8 d-flex">
                <div class="card border-primary w-100" style="border-radius: 0.5rem; border-width: 2px;">
                    <div class="card-body">
                        <div class="page-header d-print-none">
                                <div class="row align-items-center">
                                    <div class="col">
                                        <h2 class="page-title">
                                            Gestión de Juntas
                                        </h2>
                                        <div class="text-muted mt-1" id="page-subtitle">Seleccione el tipo de junta para visualizar las opciones</div>
                                    </div>
                                    <div class="col-auto ms-auto d-none" id="back-btn-container">
                                        <button class="btn btn-outline-secondary" onclick="showMainMenu()">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-arrow-left" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 12l14 0" /><path d="M5 12l6 6" /><path d="M5 12l6 -6" /></svg>
                                            Volver a Tipos
                                        </button>
                                    </div>
                                </div>
                        </div>
                            
                        <div class="page-body">
                            <!-- Main Menu (Tipos) -->
                            <div id="main-menu" class="row justify-content-center mb-5 animate__animated animate__fadeIn gy-4">
                                @foreach($options as $option)
                                    <div class="col-12 col-sm-6 col-md-4 text-center">
                                        <div class="cursor-pointer balloon-card main-balloon" onclick="loadJuntas({{ $option['id_tipo_junta'] }}, '{{ $option['nombre'] }}')">
                                            <div class="balloon-circle bg-blue text-white d-flex align-items-center justify-content-center mx-auto shadow-lg" 
                                                style="width: 200px; height: 200px; border-radius: 50%; transition: all 0.3s ease; background: radial-gradient(circle at 30% 30%, #4299e1, #2b6cb0);">
                                                <div class="text-center p-3">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-users mb-2" width="48" height="48" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                                    <circle cx="9" cy="7" r="4" />
                                                    <path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" />
                                                    <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                                                    <path d="M21 21v-2a4 4 0 0 0 -3 -3.85" />
                                                    </svg>
                                                    <h2 class="m-0 text-white">{{ $option['nombre'] }}</h2>
                                                    <small class="d-block mt-2 text-white-50">
                                                        @if($option['view_all'])
                                                            Ver Todas
                                                        @else
                                                            Ver Mis Juntas
                                                        @endif
                                                    </small>
                                                </div>
                                            </div>
                                            <div class="mt-4 text-muted font-weight-bold h3">Click para explorar</div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <!-- Sub Menu (Juntas Específicas) -->
                            <div id="sub-menu" class="d-none">
                                <div class="text-center mb-4" id="loading-indicator">
                                    <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;"></div>
                                    <div class="mt-2 h3 text-muted">Cargando juntas...</div>
                                </div>

                                <div id="satellites-container" class="row justify-content-center">
                                    <!-- JS will populate this -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
        </div>
    </div>

    
</div>

<style>
    .balloon-card {
        transition: transform 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }
    .balloon-card:hover {
        transform: translateY(-15px) scale(1.05);
    }
    .balloon-card:hover .balloon-circle {
        box-shadow: 0 1.5rem 4rem rgba(0,0,0,.25)!important;
        background: radial-gradient(circle at 30% 30%, #63b3ed, #3182ce) !important;
    }
    
    /* Satellite specific styles */
    .satellite-balloon .balloon-circle {
        background: radial-gradient(circle at 30% 30%, #48bb78, #2f855a) !important; /* Greenish for specific juntas */
        width: 160px !important;
        height: 160px !important;
    }
    .satellite-balloon:hover .balloon-circle {
        background: radial-gradient(circle at 30% 30%, #68d391, #38a169) !important;
    }
    
    .animate-pop-in {
        animation: popIn 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
        opacity: 0;
        transform: scale(0.5);
    }
    
    @keyframes popIn {
        to {
            opacity: 1;
            transform: scale(1);
        }
    }
</style>

<script>
    function loadJuntas(tipoId, nombre) {
        // UI Transitions
        document.getElementById('main-menu').classList.add('d-none');
        document.getElementById('sub-menu').classList.remove('d-none');
        document.getElementById('back-btn-container').classList.remove('d-none');
        document.getElementById('page-subtitle').innerText = 'Seleccione una ' + nombre + ' para activar su contexto';
        
        const container = document.getElementById('satellites-container');
        const loader = document.getElementById('loading-indicator');
        
        container.innerHTML = '';
        loader.classList.remove('d-none');

        // Fetch Data
        fetch(`/juntas/api/list/${tipoId}`)
        .then(response => response.json())
        .then(data => {
            loader.classList.add('d-none');
            
            if(data.success && data.data.length > 0) {
                data.data.forEach((junta, index) => {
                    const delay = index * 100; // Staggered animation
                    const ciudad = junta.ciudad ? junta.ciudad.nombre : '';
                    const comuna = junta.comuna ? `Comuna ${junta.comuna.nombre}` : '';
                    const ubicacion = [ciudad, comuna].filter(Boolean).join(' - ');

                    const balloonHtml = `
                        <div class="col-12 col-sm-6 col-md-4 mb-4 text-center animate-pop-in" style="animation-delay: ${delay}ms">
                            <div class="cursor-pointer balloon-card satellite-balloon" onclick="selectJunta(${junta.id}, '${junta.name}')">
                                <div class="balloon-circle text-white d-flex align-items-center justify-content-center mx-auto shadow" 
                                     style="border-radius: 50%; transition: all 0.3s ease;">
                                    <div class="text-center p-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-building-community mb-1" width="32" height="32" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                          <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                          <path d="M8 9l5 5v7h-5v-4m0 4h-5v-7l5 -5m1 1v-6a1 1 0 0 1 1 -1h10a1 1 0 0 1 1 1v17h-8" />
                                          <line x1="13" y1="7" x2="13" y2="7.01" />
                                          <line x1="17" y1="7" x2="17" y2="7.01" />
                                          <line x1="17" y1="11" x2="17" y2="11.01" />
                                          <line x1="17" y1="15" x2="17" y2="15.01" />
                                        </svg>
                                        <h4 class="m-0 text-white text-truncate px-2" style="max-width: 150px;" title="${junta.name}">${junta.name}</h4>
                                        <small class="d-block mt-1 text-white-50 text-truncate px-2" style="max-width: 140px;">${ubicacion}</small>
                                    </div>
                                </div>
                                <div class="mt-2 text-muted small">Click para seleccionar</div>
                            </div>
                        </div>
                    `;
                    container.innerHTML += balloonHtml;
                });
            } else {
                container.innerHTML = `
                    <div class="col-12 text-center mt-5">
                        <div class="empty">
                            <div class="empty-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="12" cy="12" r="9" /><line x1="9" y1="10" x2="9.01" y2="10" /><line x1="15" y1="10" x2="15.01" y2="10" /><path d="M9.5 15.25a3.5 3.5 0 0 1 5 0" /></svg>
                            </div>
                            <p class="empty-title">No se encontraron juntas</p>
                            <p class="empty-subtitle text-muted">
                                No tienes juntas asignadas o disponibles en esta categoría.
                            </p>
                        </div>
                    </div>
                `;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            loader.classList.add('d-none');
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Error al cargar las juntas. Por favor intente nuevamente.'
            });
        });
    }

    function showMainMenu() {
        document.getElementById('sub-menu').classList.add('d-none');
        document.getElementById('back-btn-container').classList.add('d-none');
        document.getElementById('main-menu').classList.remove('d-none');
        document.getElementById('page-subtitle').innerText = 'Seleccione el tipo de junta para visualizar las opciones';
    }

    function selectJunta(id, name) {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        
        Swal.fire({
            title: '¿Seleccionar Junta?',
            text: `¿Desea seleccionar la junta "${name}" y cargar su contexto?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#206bc4',
            cancelButtonColor: '#d63939',
            confirmButtonText: 'Sí, seleccionar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                
                Swal.fire({
                    title: 'Cargando contexto...',
                    text: 'Por favor espere mientras configuramos su sesión.',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                fetch(`/juntas/api/select/${id}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if(data.success) {
                        Swal.fire({
                            title: '¡Éxito!',
                            text: 'Contexto cargado correctamente. Redirigiendo...',
                            icon: 'success',
                            timer: 1500,
                            showConfirmButton: false
                        }).then(() => {
                            window.location.href = data.redirect || '/dashboard';
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: data.message || 'No se pudo seleccionar la junta'
                        });
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error de conexión',
                        text: 'No se pudo comunicar con el servidor.'
                    });
                });
            }
        });
    }
</script>
@endsection
