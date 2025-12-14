@extends('layouts.tabler')

@section('title', 'Gestión de Ciudadanos')

@section('content')
    <style>
    /* Estilos personalizados para la tabla tipo tarjeta (Igual que Juntas) */
    #tablaCiudadanos {
        border-collapse: separate;
        border-spacing: 0 10px; /* Espacio entre filas */
    }
    
    #tablaCiudadanos thead th {
        border-bottom: none;
        text-transform: uppercase;
        font-size: 0.75rem;
        font-weight: 600;
        color: #6c757d;
        background: transparent;
        padding-bottom: 0.5rem;
    }
    
    #tablaCiudadanos tbody tr {
        background-color: #fff;
        box-shadow: 0 2px 6px rgba(0,0,0,0.04);
        border-radius: 6px;
        transition: all 0.2s ease;
    }
    
    #tablaCiudadanos tbody tr:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 12px rgba(0,0,0,0.08);
        z-index: 1;
        position: relative;
    }
    
    #tablaCiudadanos tbody td {
        background-color: #fff;
        border-top: 1px solid #f0f2f5;
        border-bottom: 1px solid #f0f2f5;
        padding-top: 1rem;
        padding-bottom: 1rem;
        vertical-align: middle;
    }
    
    #tablaCiudadanos tbody td:first-child {
        border-left-width: 5px;
        border-left-style: solid;
        border-top-left-radius: 6px;
        border-bottom-left-radius: 6px;
        border-left-color: transparent; /* Se define dinámicamente */
        border-top: 1px solid #f0f2f5;
        border-bottom: 1px solid #f0f2f5;
    }
    
    #tablaCiudadanos tbody td:last-child {
        border-right: 1px solid #f0f2f5;
        border-top-right-radius: 6px;
        border-bottom-right-radius: 6px;
    }

        /* Secciones tipo card dentro del formulario de Ciudadanos */
        .ciud-section-card {
            background: #f6f7f9;
            border: 1px solid #e3e6ea;
            border-radius: 10px;
            padding: 1rem 1.25rem 0.75rem;
            margin-bottom: 1.25rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.07), 0 1px 3px rgba(0,0,0,0.04);
            position: relative;
            z-index: 1;
            transition: box-shadow 0.3s ease, transform 0.2s ease, background 0.2s;
        }
        /* Efecto hover en las cards para mayor interactividad */
        .ciud-section-card:hover {
            box-shadow: 0 4px 12px rgba(0,0,0,0.13), 0 2px 6px rgba(0,0,0,0.09);
            transform: translateY(-2px);
            background: #eceff2;
        }
        /* Ajustar z-index cuando un select está activo/abierto */
        .ciud-section-card:has(.ts-wrapper.focus) {
            z-index: 100;
            box-shadow: 0 6px 16px rgba(0,0,0,0.15), 0 3px 8px rgba(0,0,0,0.1);
        }
        /* Asegurar que los dropdowns de TomSelect tengan z-index alto */
        .ts-dropdown {
            z-index: 1000 !important;
        }
        .ciud-section-card:last-of-type { margin-bottom: 0; }
        .ciud-section-card .ciud-section-header {
            font-size: 1rem;
            font-weight: bold;
            letter-spacing: .5px;
            text-transform: none;
            color: #111; /* Negro real para el título */
            background: transparent; /* Sin fondo */
            border: 0;
            border-bottom: 2px solid #343a40; /* Borde inferior gris oscuro */
            border-radius: 0;
            padding: 0 0 .85rem;
            display: flex;
            align-items: center;
            gap: .5rem;
            margin: 0 0 1.25rem;
        }
        /* Switch moderno para estado de ciudadano */
        .switch-ciudadano {
            position: relative;
            display: inline-block;
            width: 60px;
            height: 32px;
        }
        .switch-ciudadano input {
            opacity: 0;
            width: 0;
            height: 0;
        }
        .slider-ciudadano {
            position: absolute;
            cursor: pointer;
            top: 0; 
            left: 0; 
            right: 0; 
            bottom: 0;
            background: linear-gradient(145deg, #e2e8f0, #cbd5e1);
            border-radius: 50px;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 
                inset 0 2px 4px rgba(0, 0, 0, 0.1),
                0 1px 2px rgba(0, 0, 0, 0.05);
        }
        
        .slider-ciudadano:before {
            position: absolute;
            content: "";
            height: 26px;
            width: 26px;
            left: 3px;
            bottom: 3px;
            background: linear-gradient(145deg, #ffffff, #f8fafc);
            border-radius: 50%;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 
                0 4px 6px rgba(0, 0, 0, 0.1),
                0 2px 4px rgba(0, 0, 0, 0.06),
                inset 0 -1px 2px rgba(0, 0, 0, 0.05);
        }
        
        .slider-ciudadano:after {
            content: "✕";
            position: absolute;
            left: 8px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 0.75rem;
            color: #64748b;
            font-weight: 700;
            pointer-events: none;
            transition: all 0.3s ease;
        }
        
        .switch-ciudadano input:checked + .slider-ciudadano {
            background: linear-gradient(145deg, #10b981, #059669);
            box-shadow: 
                inset 0 2px 4px rgba(0, 0, 0, 0.15),
                0 0 0 2px rgba(16, 185, 129, 0.2),
                0 4px 12px rgba(16, 185, 129, 0.3);
        }
        
        .switch-ciudadano input:checked + .slider-ciudadano:before {
            transform: translateX(28px);
            background: linear-gradient(145deg, #ffffff, #f0fdf4);
            box-shadow: 
                0 6px 8px rgba(0, 0, 0, 0.15),
                0 3px 5px rgba(0, 0, 0, 0.1),
                inset 0 -1px 2px rgba(0, 0, 0, 0.05);
        }
        
        .switch-ciudadano input:checked + .slider-ciudadano:after {
            content: "✓";
            left: auto;
            right: 8px;
            color: #ffffff;
            font-size: 0.85rem;
        }
        
        .switch-ciudadano:hover .slider-ciudadano {
            box-shadow: 
                inset 0 2px 4px rgba(0, 0, 0, 0.15),
                0 2px 8px rgba(0, 0, 0, 0.1);
        }
        
        .switch-ciudadano input:checked:hover + .slider-ciudadano {
            background: linear-gradient(145deg, #059669, #047857);
            box-shadow: 
                inset 0 2px 4px rgba(0, 0, 0, 0.2),
                0 0 0 3px rgba(16, 185, 129, 0.25),
                0 6px 16px rgba(16, 185, 129, 0.4);
        }
        
        .switch-ciudadano input:focus + .slider-ciudadano {
            outline: 2px solid #3b82f6;
            outline-offset: 2px;
        }
        
        .switch-ciudadano input:disabled + .slider-ciudadano {
            opacity: 0.5;
            cursor: not-allowed;
        }
        .ciud-section-card .ciud-section-header i { color: #6c757d; font-size: 1rem; } /* Iconos en gris neutro */
        .ciud-section-card .ciud-section-body { margin-top: .25rem; }
        .ciud-form-actions { display:flex; gap:.75rem; flex-wrap:wrap; }
        /* Ajustes de densidad para inputs dentro de secciones */
        .ciud-section-card .form-floating > .form-control,
        .ciud-section-card .form-floating > .form-select { padding-top: 1rem; padding-bottom: .4rem; }
        /* Pequeño divisor visual entre columnas grandes */
        @media (min-width: 1400px){
            .ciud-section-card .row.g-3 { --tblr-gutter-x: 1.25rem; }
        }
        /* Ajuste contexto sin card contenedora */
        .nav-tabs { margin-bottom: .75rem; }
        /* Card contenedor como "shell" transparente */
        .card.card-shell {
            background: transparent;
            border: 0;
            box-shadow: none;
        }
        .card.card-shell > .card-header {
            background: #ffffff;
            border: 1px solid #d9dee3;
            border-radius: 10px;
            box-shadow: 0 1px 2px rgba(0,0,0,0.05);
            margin-bottom: 1rem;
        }
        .card.card-shell > .card-body { padding: 0; }
        /* Separación adicional entre secciones si se desea más aire */
        .ciud-section-card { transition: background .2s ease; }
        .ciud-section-card:hover { background: #fcfcfd; }
        /* Contenedor para colocar dos secciones en la misma fila con separación */
        .ciud-section-pair { display:flex; gap:1rem; align-items:stretch; }
        .ciud-section-pair .ciud-section-card { flex:1 1 0; margin-bottom:1.25rem; }
        /* Remover posibles márgenes manuales previos (como ms-1) dentro del par */
        .ciud-section-pair .ciud-section-card.ms-1 { margin-left:0 !important; }
        @media (max-width: 992px){
            .ciud-section-pair { flex-direction:column; }
        }
        /* Estilo especial SOLO para la sección Contacto (inspirado en la imagen) */
        .contacto-modern-card.ciud-section-card {
            background: #ffffff;
            border: 1px solid #eef1f5;
            box-shadow: 0 4px 14px -2px rgba(0,0,0,0.08), 0 2px 4px rgba(0,0,0,0.04);
            /* Ajuste: esquinas ahora igual a las demás secciones */
            border-radius: 10px;
            padding: 1.25rem 1.5rem 1.1rem;
        }
        .contacto-modern-card .ciud-section-header {
            background: transparent;
            border: 0;
            padding: 0 0 .75rem;
            margin: 0 0 1rem;
            font-size: 1rem;
            letter-spacing: .5px;
            color: #222;
        }
        .contacto-modern-card .ciud-section-header i { color:#6c757d; } /* Icono de contacto también en gris */
        .contacto-modern-card .ciud-section-body { margin-top:0; }
        .contacto-modern-card .form-floating { position:relative; }
        .contacto-modern-card .form-floating > .form-control,
        .contacto-modern-card .form-floating > .form-select {
            /* Ajuste: reducir radio para que no se vea tan "pill" */
            border-radius: 8px !important;
            background: #f7f9fb;
            border: 1px solid #e3e7ed;
            padding: .85rem 1rem .45rem;
            box-shadow: inset 0 1px 2px rgba(0,0,0,0.02);
            transition: border-color .2s, background .2s, box-shadow .2s;
        }
        .contacto-modern-card .form-floating > .form-control:focus,
        .contacto-modern-card .form-floating > .form-select:focus {
            background: #ffffff;
            border-color: #206bc4; /* Usar el azul primario del tema para el foco */
            box-shadow: 0 0 0 3px rgba(32, 107, 196, 0.15);
        }
        .contacto-modern-card .form-floating > label {
            padding: .6rem 1rem;
            font-size: .75rem;
            text-transform: uppercase;
            letter-spacing: .5px;
            font-weight: 600;
            color: #666;
        }
        .contacto-modern-card .invalid-feedback { font-size: .7rem; margin-top: .15rem; }
        .contacto-modern-card select.form-select { appearance:none; }
        .contacto-modern-card .row.g-3 { --tblr-gutter-x: 1rem; --tblr-gutter-y: 1rem; }
        /* Botones dentro de esta sección (si hubiera) */
        .contacto-modern-card .btn-primary {
            background: linear-gradient(90deg,#e53935,#ff5252);
            border: none;
            box-shadow: 0 4px 10px -2px rgba(229,57,53,0.5);
        }
        .contacto-modern-card .btn-primary:hover { filter: brightness(.95); }
        /* Forzar que TomSelect dentro mantenga radio */
        .contacto-modern-card .ts-wrapper.form-select .ts-control { border-radius:8px; background:#f7f9fb; }
        .contacto-modern-card .ts-wrapper.form-select.single .ts-control { padding-top:.55rem; padding-bottom:.35rem; }
        .contacto-modern-card .ts-wrapper.form-select.focus .ts-control { background:#fff; border-color:#206bc4; box-shadow:0 0 0 3px rgba(32, 107, 196, 0.15); }
        /* Placeholder estilo pill cuando vacío */
        .contacto-modern-card .form-floating > .form-control::placeholder { opacity:0; }
        .contacto-modern-card .form-floating > .form-control:-ms-input-placeholder { opacity:0; }
        /* Ajuste del label shrink cuando hay valor */
        .contacto-modern-card .form-floating > .form-control:focus ~ label,
        .contacto-modern-card .form-floating > .form-control:not(:placeholder-shown) ~ label,
        .contacto-modern-card .form-floating > .form-select:focus ~ label,
        .contacto-modern-card .form-floating > .form-select:not([value=""]) ~ label {
            opacity:.85;
            transform: scale(.90) translateY(-.45rem) translateX(.15rem);
        }
        /* Detalle expandido en la tabla */
        .ciudadano-details-row { animation: fadeIn .25s ease; }
        .ciudadano-details-row .ciudadano-details-grid strong { font-weight:600; }
        @keyframes fadeIn { from { opacity:0; } to { opacity:1; } }
        
        /* Animaciones tipo macOS para tabs */
        .tab-pane {
            transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            transform-origin: center center;
        }
        
        /* Efecto de aparición tipo macOS - desde pequeño a grande con fade */
        .tab-pane:not(.active) {
            opacity: 0;
            transform: scale(0.95) translateY(10px);
            pointer-events: none;
        }
        
        .tab-pane.active {
            opacity: 1;
            transform: scale(1) translateY(0);
            pointer-events: auto;
        }
        
        /* Animación específica para el tab de formulario con efecto más dramático */
        #tab-form {
            transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        
        #tab-form:not(.active) {
            opacity: 0;
            transform: scale(0.9) translateY(20px) rotateX(5deg);
            filter: blur(2px);
        }
        
        #tab-form.active {
            opacity: 1;
            transform: scale(1) translateY(0) rotateX(0deg);
            filter: blur(0);
        }
        
        /* Efecto de las secciones del formulario - aparecen en cascada */
        .ciud-section-card {
            transition: all 0.3s ease;
            transform: translateY(0);
            opacity: 1;
        }
        
        /* Estado inicial de las secciones cuando no están animadas */
        #tab-form .ciud-section-card.animate-prepare {
            opacity: 0;
            transform: translateY(30px) scale(0.95);
        }
        
        /* Animación cuando se activa */
        #tab-form .ciud-section-card.animate-active {
            animation: slideInUp 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94) forwards;
        }
        
        #tab-form .ciud-section-card.animate-active:nth-child(1) { animation-delay: 0.1s; }
        #tab-form .ciud-section-card.animate-active:nth-child(2) { animation-delay: 0.2s; }
        #tab-form .ciud-section-card.animate-active:nth-child(3) { animation-delay: 0.3s; }
        #tab-form .ciud-section-card.animate-active:nth-child(4) { animation-delay: 0.4s; }
        #tab-form .ciud-section-card.animate-active:nth-child(5) { animation-delay: 0.5s; }
        
        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(30px) scale(0.95);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }
        
        /* Efecto hover suave en las tabs */
        .nav-tabs .nav-link {
            transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            position: relative;
            overflow: hidden;
        }
        
        .nav-tabs .nav-link:hover:not(.active) {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        
        .nav-tabs .nav-link.active {
            transform: translateY(-1px);
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        /* Efecto ripple en botones (opcional) */
        .btn {
            position: relative;
            overflow: hidden;
            transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }
        
        .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
        
        .btn:active {
            transform: translateY(0);
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        /* Estilos para la sección de filtros */
        .filters-card {
            border-radius: 12px;
            overflow: hidden;
            transition: all 0.3s ease;
        }
        
        .filters-card .card-header {
            border-bottom: none;
            padding: 1rem 1.5rem;
        }
        
        .filters-card .card-body {
            padding: 1.5rem;
            background: #f8f9fa;
        }
        
        .filters-card h5 {
            font-size: 0.95rem;
            font-weight: 600;
            color: #495057;
            border-bottom: 2px solid #e9ecef;
            padding-bottom: 0.5rem;
            margin-bottom: 1rem;
        }
        
        /* Animación para el colapso de filtros */
        [x-cloak] { display: none !important; }
        
        /* Mejora visual de los form-floating en filtros */
        .filters-card .form-floating > label {
            color: #6c757d;
            font-size: 0.875rem;
        }
        
        .filters-card .form-floating > .form-control:focus ~ label,
        .filters-card .form-floating > .form-select:focus ~ label {
            color: #206bc4;
        }
        
        /* Estilo para el switch de columnas */
        .form-check-input:checked {
            background-color: #206bc4;
            border-color: #206bc4;
        }
        
        .form-check-input:focus {
            border-color: #206bc4;
            box-shadow: 0 0 0 0.25rem rgba(32, 107, 196, 0.25);
        }
        
        /* ========== ESTILOS TABLAS INSPIRADOS EN COMUNIDADES ========== */
        .table {
            font-family: inherit;
            font-size: 0.9rem;
            background: #f8fafc;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }
        
        .table thead th {
            background: #f8f9fa; /* Fondo gris muy claro */
            color: #6c757d; /* Texto gris oscuro */
            font-weight: 600;
            font-size: 0.8rem; /* Ligeramente más pequeño */
            text-transform: uppercase;
            letter-spacing: 0.75px; /* Más espaciado */
            border: none;
            border-bottom: 2px solid #e9ecef; /* Borde inferior más pronunciado */
            padding: 1rem 0.75rem;
        }
        
        .table tbody tr {
            transition: all 0.3s ease;
            border: none;
        }
        
        .table tbody tr:hover {
            background-color: rgba(32, 107, 196, 0.05);
            transform: translateX(3px);
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        
        .table tbody td {
            padding: 0.55rem 0.5rem;
            border: none;
            border-bottom: 1px solid #f0f0f0;
            font-size: 0.82rem;
            color: #495057;
            vertical-align: middle;
        }
        
        .table tbody tr:last-child td {
            border-bottom: none;
        }
        
        .table tbody td strong {
            font-weight: 600;
            color: #333;
        }
        
        .table .badge {
            font-weight: 600;
            font-size: 0.8rem;
            padding: 0.4rem 0.8rem;
            border-radius: 50px;
        }
        
        .table .btn-sm {
            font-size: 0.8rem;
            padding: 0.4rem 0.6rem;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .table .btn-sm:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        }
        
        /* Estilos específicos para ID y números */
        .table tbody td:first-child {
            font-weight: 700;
            color: #206bc4;
            font-size: 0.95rem;
        }
        
        /* Estilo para nombres y texto principal */
        .table tbody td:nth-child(2) {
            font-weight: 600;
            color: #333;
        }

        /* === ESTILOS PARA DROPDOWN DE EXPORTACIÓN (ALPINE.JS) === */
        .dropdown-item {
            transition: all 0.2s ease;
            cursor: pointer;
        }

        .dropdown-item:hover {
            background-color: #f8f9fa;
            padding-left: 1.5rem !important;
        }

        .dropdown-item:active {
            background-color: #e9ecef;
        }

        /* Animaciones de transición para dropdown */
        .transition {
            transition-property: all;
        }

        .ease-out {
            transition-timing-function: cubic-bezier(0, 0, 0.2, 1);
        }

        .ease-in {
            transition-timing-function: cubic-bezier(0.4, 0, 1, 1);
        }

        .duration-100 {
            transition-duration: 100ms;
        }

        .duration-75 {
            transition-duration: 75ms;
        }

        @media (max-width: 768px){
            .contacto-modern-card { padding: 1rem 1.1rem .9rem; }
            .contacto-modern-card .row.g-3 { --tblr-gutter-x:.75rem; }
            
            /* Reducir animaciones en móviles para mejor rendimiento */
            .tab-pane, #tab-form, .ciud-section-card {
                transition-duration: 0.2s;
            }
            
            /* Ajustes para filtros en móviles */
            .filters-card .card-body {
                padding: 1rem;
            }
            
            .filters-card h5 {
                font-size: 0.875rem;
            }
            
            /* Ajustes de tabla en móviles */
            .table tbody td {
                padding: 0.75rem 0.5rem;
                font-size: 0.85rem;
            }
            
            .table thead th {
                padding: 0.75rem 0.5rem;
                font-size: 0.8rem;
            }
        }
    </style>
    <div class="page-body">
        <!-- Eliminado container-xl para ancho completo -->
            <div class="row row-deck row-cards">
                <div class="col-12">
                    <div class="card card-shell" x-data="ciudadanosManager()" x-init="init()">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center">
                                <h3 class="card-title mb-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-users-group me-1" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                                        <path d="M10 13a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/>
                                        <path d="M8 21v-1a2 2 0 0 1 2 -2h4a2 2 0 0 1 2 2v1"/>
                                        <path d="M15 5a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/>
                                        <path d="M17 10h2a2 2 0 0 1 2 2v1"/>
                                        <path d="M5 5a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/>
                                        <path d="M3 13v-1a2 2 0 0 1 2 -2h2"/>
                                    </svg>
                                    Gestión de Ciudadanos
                                </h3>
                            </div>
                            <div class="card-actions">
                                <!-- Dropdown de Exportación con Alpine.js -->
                                <div class="position-relative">
                    <button type="button" 
                        class="btn btn-success btn-sm"
                        @click="dropdownExportOpen = !dropdownExportOpen">
                                        <i class="ti ti-file-spreadsheet me-1"></i>Exportar
                                        <i class="ti ti-chevron-down ms-1" :class="{ 'ti-chevron-up': dropdownExportOpen }"></i>
                                    </button>
                                    
                                    <div x-show="dropdownExportOpen" 
                                         @click.away="dropdownExportOpen = false"
                                         x-transition:enter="transition ease-out duration-100"
                                         x-transition:enter-start="transform opacity-0 scale-95"
                                         x-transition:enter-end="transform opacity-100 scale-100"
                                         x-transition:leave="transition ease-in duration-75"
                                         x-transition:leave-start="transform opacity-100 scale-100"
                                         x-transition:leave-end="transform opacity-0 scale-95"
                                         class="position-absolute end-0 mt-2 bg-white rounded shadow-lg border"
                                         style="min-width: 200px; z-index: 1050;">
                                        <div class="py-1">
                                            <a href="#" 
                                               class="dropdown-item d-flex align-items-center px-3 py-2"
                                               @click.prevent="exportarCiudadanos('xlsx')"
                                               style="text-decoration: none; cursor: pointer;">
                                                <i class="ti ti-file-type-xls text-success me-2" style="font-size: 1.2rem;"></i>
                                                <span>Excel (.xlsx)</span>
                                            </a>
                                            <a href="#" 
                                               class="dropdown-item d-flex align-items-center px-3 py-2"
                                               @click.prevent="exportarCiudadanos('csv')"
                                               style="text-decoration: none; cursor: pointer;">
                                                <i class="ti ti-file-type-csv text-info me-2" style="font-size: 1.2rem;"></i>
                                                <span>CSV (.csv)</span>
                                            </a>
                                            <a href="#" 
                                               class="dropdown-item d-flex align-items-center px-3 py-2"
                                               @click.prevent="exportarCiudadanos('pdf')"
                                               style="text-decoration: none; cursor: pointer;">
                                                <i class="ti ti-file-type-pdf text-danger me-2" style="font-size: 1.2rem;"></i>
                                                <span>PDF (.pdf)</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <ul class="nav nav-tabs" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-lista" type="button" role="tab">Listado</button>
                                </li>
                                <li class="nav-item" role="presentation" >
                                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-form" type="button" role="tab" @click="startCreate()">+ Nuevo Ciudadano</button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-datos-ciudadano" type="button" role="tab">
                                        <i class="fas fa-database me-1"></i>Datos Ciudadano
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-hogares" type="button" role="tab">
                                        <i class="fas fa-home me-1"></i>Gestión de Hogares
                                    </button>
                                </li>
                            </ul>
                            <div class="tab-content pt-3">
                                <!-- TAB LISTA -->
                                <div class="tab-pane active" id="tab-lista" role="tabpanel">
                                    <!-- Sección de Filtros Mejorada -->
                                    <div class="card filters-card mb-3" style="border: 1px solid #e9ecef; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                                        <div class="card-header" style="background-color: #495057; cursor: pointer;" 
                                             @click="showFilters = !showFilters">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div class="d-flex align-items-center gap-2">
                                                    <h4 class="mb-0 text-white">
                                                        <i class="ti ti-filter me-2"></i>
                                                        Filtros de Búsqueda
                                                    </h4>
                                                    <span x-show="getActiveFiltersCount() > 0" 
                                                          class="badge bg-warning text-dark" 
                                                          x-text="getActiveFiltersCount() + ' activo' + (getActiveFiltersCount() > 1 ? 's' : '')">
                                                    </span>
                                                </div>
                                                <div class="d-flex align-items-center gap-2">
                                                    <button type="button" class="btn btn-sm btn-light" @click.stop="clearFilters()" 
                                                            x-show="getActiveFiltersCount() > 0">
                                                        <i class="ti ti-x"></i> Limpiar
                                                    </button>
                                                    <span class="text-white">
                                                        <i class="ti" :class="showFilters ? 'ti-chevron-up' : 'ti-chevron-down'"></i>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card-body" x-show="showFilters" x-transition>
                                            <!-- Búsqueda General y Opciones -->
                                            <div class="row g-3 mb-4">
                                                <div class="col-md-6">
                                                    <div class="form-floating">
                                                        <input type="text" id="buscar" class="form-control" placeholder="Buscar por nombre, identificación, email..." 
                                                               x-model="search" @keyup.debounce.500="!initializing && loadCiudadanos()" autocomplete="off">
                                                        <label for="buscar">
                                                            <i class="ti ti-search me-1"></i>Búsqueda General
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-floating">
                                                        <select id="filtro-estado" class="form-select" x-model="filters.estado" 
                                                                @change="!initializing && loadCiudadanos()">
                                                            <option value="">Todos</option>
                                                            <option value="1">Activo</option>
                                                            <option value="0">Inactivo</option>
                                                        </select>
                                                        <label for="filtro-estado">
                                                            <i class="ti ti-toggle-left me-1"></i>Estado
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class="col-md-3 d-flex align-items-center">
                                                    <div class="form-check form-switch">
                                                        <input class="form-check-input" type="checkbox" id="showAllColumns" 
                                                               x-model="showAllColumns" style="cursor: pointer;">
                                                        <label class="form-check-label" for="showAllColumns" style="cursor: pointer;">
                                                            <i class="ti ti-columns me-1"></i>Todas las columnas
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Filtros por Identificación y Personal -->
                                            <div class="mb-4">
                                                <h5 class="text-muted mb-3">
                                                    <i class="ti ti-id me-2"></i>Identificación y Datos Personales
                                                </h5>
                                                <div class="row g-3">
                                                    <div class="col-md-3">
                                                        <div class="form-floating">
                                                            <select class="form-select" x-model="filters.tipo_identificacion_id" 
                                                                    @change="!initializing && loadCiudadanos()">
                                                                <option value="">Todos</option>
                                                                <template x-for="(ti, index) in catalogos.tipos_identificacion" :key="ti.id || index">
                                                                    <option :value="ti.id" x-text="ti.nombre"></option>
                                                                </template>
                                                            </select>
                                                            <label>Tipo Documento</label>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-floating">
                                                            <input type="text" class="form-control" placeholder="Identificación" 
                                                                   x-model="filters.identificacion" 
                                                                   @keyup.debounce.500="!initializing && loadCiudadanos()" autocomplete="off">
                                                            <label>Identificación</label>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-floating">
                                                            <select class="form-select" x-model="filters.genero_id" 
                                                                    @change="!initializing && loadCiudadanos()">
                                                                <option value="">Todos</option>
                                                                <template x-for="(g, index) in catalogos.generos" :key="g.id || index">
                                                                    <option :value="g.id" x-text="g.nombre"></option>
                                                                </template>
                                                            </select>
                                                            <label>Género</label>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-floating">
                                                            <select class="form-select" x-model="filters.id_estado_civil" 
                                                                    @change="!initializing && loadCiudadanos()">
                                                                <option value="">Todos</option>
                                                                <template x-for="(ec, index) in catalogos.estado_civil" :key="ec.id || index">
                                                                    <option :value="ec.id" x-text="ec.nombre"></option>
                                                                </template>
                                                            </select>
                                                            <label>Estado Civil</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Filtros por Ubicación -->
                                            <div class="mb-4">
                                                <h5 class="text-muted mb-3">
                                                    <i class="ti ti-map-pin me-2"></i>Ubicación
                                                </h5>
                                                <div class="row g-3">
                                                    <div class="col-md-3">
                                                        <div class="form-floating">
                                                            <select class="form-select" x-model="filters.pais_id" 
                                                                    @change="!initializing && loadCiudadanos()">
                                                                <option value="">Todos</option>
                                                                <template x-for="(p, index) in catalogos.paises" :key="p.id || index">
                                                                    <option :value="p.id" x-text="p.nombre"></option>
                                                                </template>
                                                            </select>
                                                            <label>País</label>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-floating">
                                                            <select class="form-select" x-model="filters.departamento_id" 
                                                                    @change="!initializing && loadCiudadanos()">
                                                                <option value="">Todos</option>
                                                                <template x-for="(d, index) in catalogos.departamentos" :key="d.id || index">
                                                                    <option :value="d.id" x-text="d.nombre"></option>
                                                                </template>
                                                            </select>
                                                            <label>Departamento</label>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-floating">
                                                            <select class="form-select" x-model="filters.ciudad_id" 
                                                                    @change="!initializing && loadCiudadanos()">
                                                                <option value="">Todas</option>
                                                                <template x-for="(c, index) in catalogos.ciudades" :key="c.id || index">
                                                                    <option :value="c.id" x-text="c.nombre"></option>
                                                                </template>
                                                            </select>
                                                            <label>Ciudad</label>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-floating">
                                                            <select class="form-select" x-model="filters.barrio_id" 
                                                                    @change="!initializing && loadCiudadanos()">
                                                                <option value="">Todos</option>
                                                                <template x-for="(b, index) in catalogos.barrios" :key="b.id || index">
                                                                    <option :value="b.id" x-text="b.nombre"></option>
                                                                </template>
                                                            </select>
                                                            <label>Barrio</label>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-floating">
                                                            <select class="form-select" x-model="filters.id_zona" 
                                                                    @change="!initializing && loadCiudadanos()">
                                                                <option value="">Todas</option>
                                                                <template x-for="(z, index) in catalogos.zonas" :key="z.id || index">
                                                                    <option :value="z.id" x-text="z.nombre"></option>
                                                                </template>
                                                            </select>
                                                            <label>Zona</label>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-floating">
                                                            <select class="form-select" x-model="filters.id_comuna" 
                                                                    @change="!initializing && loadCiudadanos()">
                                                                <option value="">Todas</option>
                                                                <template x-for="(com, index) in catalogos.comunas" :key="com.id || index">
                                                                    <option :value="com.id" x-text="com.nombre"></option>
                                                                </template>
                                                            </select>
                                                            <label>Comuna</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Filtros Socioeconómicos -->
                                            <div class="mb-4">
                                                <h5 class="text-muted mb-3">
                                                    <i class="ti ti-chart-line me-2"></i>Información Socioeconómica
                                                </h5>
                                                <div class="row g-3">
                                                    <div class="col-md-3">
                                                        <div class="form-floating">
                                                            <select class="form-select" x-model="filters.id_grupo_etnico" 
                                                                    @change="!initializing && loadCiudadanos()">
                                                                <option value="">Todos</option>
                                                                <template x-for="(ge, index) in catalogos.grupos_etnicos" :key="ge.id || index">
                                                                    <option :value="ge.id" x-text="ge.nombre"></option>
                                                                </template>
                                                            </select>
                                                            <label>Grupo Étnico</label>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-floating">
                                                            <select class="form-select" x-model="filters.id_nivel_educativo" 
                                                                    @change="!initializing && loadCiudadanos()">
                                                                <option value="">Todos</option>
                                                                <template x-for="(ne, index) in catalogos.niveles_educativos" :key="ne.id || index">
                                                                    <option :value="ne.id" x-text="ne.name"></option>
                                                                </template>
                                                            </select>
                                                            <label>Nivel Educativo</label>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-floating">
                                                            <select class="form-select" x-model="filters.id_situacion_laboral" 
                                                                    @change="!initializing && loadCiudadanos()">
                                                                <option value="">Todas</option>
                                                                <template x-for="(sl, index) in catalogos.situaciones_laborales" :key="sl.id || index">
                                                                    <option :value="sl.id" x-text="sl.name"></option>
                                                                </template>
                                                            </select>
                                                            <label>Situación Laboral</label>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-floating">
                                                            <select class="form-select" x-model="filters.id_nivel_ingresos" 
                                                                    @change="!initializing && loadCiudadanos()">
                                                                <option value="">Todos</option>
                                                                <template x-for="(ni, index) in catalogos.niveles_ingresos" :key="ni.id || index">
                                                                    <option :value="ni.id" x-text="ni.name"></option>
                                                                </template>
                                                            </select>
                                                            <label>Nivel de Ingresos</label>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-floating">
                                                            <select class="form-select" x-model="filters.estrato" 
                                                                    @change="!initializing && loadCiudadanos()">
                                                                <option value="">Todos</option>
                                                                <option value="1">1</option>
                                                                <option value="2">2</option>
                                                                <option value="3">3</option>
                                                                <option value="4">4</option>
                                                                <option value="5">5</option>
                                                                <option value="6">6</option>
                                                            </select>
                                                            <label>Estrato</label>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-floating">
                                                            <select class="form-select" x-model="filters.discapacidad_id" 
                                                                    @change="!initializing && loadCiudadanos()">
                                                                <option value="">Todas</option>
                                                                <template x-for="(d, index) in catalogos.discapacidades" :key="d.id || index">
                                                                    <option :value="d.id" x-text="d.name"></option>
                                                                </template>
                                                            </select>
                                                            <label>Discapacidad</label>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-floating">
                                                            <select class="form-select" x-model="filters.id_regimen_salud" 
                                                                    @change="!initializing && loadCiudadanos()">
                                                                <option value="">Todos</option>
                                                                <template x-for="(rs, index) in catalogos.regimen_salud" :key="rs.id || index">
                                                                    <option :value="rs.id" x-text="rs.name"></option>
                                                                </template>
                                                            </select>
                                                            <label>Régimen de Salud</label>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <div class="form-floating">
                                                            <select class="form-select" x-model="filters.id_pension" 
                                                                    @change="!initializing && loadCiudadanos()">
                                                                <option value="">Todas</option>
                                                                <template x-for="(p, index) in catalogos.pensiones" :key="p.id || index">
                                                                    <option :value="p.id" x-text="p.name"></option>
                                                                </template>
                                                            </select>
                                                            <label>Pensión</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Botones de Acción -->
                                            <div class="d-flex justify-content-end gap-2">
                                                <button type="button" class="btn btn-outline-secondary btn-sm" @click="clearFilters()">
                                                    <i class="ti ti-x me-1"></i>
                                                    Limpiar Filtros
                                                </button>
                                                <button type="button" class="btn btn-primary btn-sm" @click="loadCiudadanos()">
                                                    <i class="ti ti-search me-1"></i>
                                                    Aplicar Filtros
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="table-responsive" x-cloak>
                                        <table class="table table-vcenter table-hover" id="tablaCiudadanos">
                                            <thead>
                                                <tr>
                                                    <th>Acciones</th>
                                                    <th>ID</th>
                                                    <th>Identificación</th>
                                                    <th>Nombre Completo</th>
                                                    <th x-show="!showAllColumns">Género</th>
                                                    <th x-show="!showAllColumns">Ciudad</th>
                                                    <th x-show="!showAllColumns">Barrio</th>
                                                    <th x-show="!showAllColumns">Email</th>
                                                    
                                                    <th x-show="showAllColumns">Tipo Doc</th>
                                                    <th x-show="showAllColumns">Fecha Nac.</th>
                                                    <th x-show="showAllColumns">Género</th>
                                                    <th x-show="showAllColumns">Email</th>
                                                    <th x-show="showAllColumns">Teléfono</th>
                                                    <th x-show="showAllColumns">País</th>
                                                    <th x-show="showAllColumns">Departamento</th>
                                                    <th x-show="showAllColumns">Ciudad</th>
                                                    <th x-show="showAllColumns">Barrio</th>
                                                    <th x-show="showAllColumns">Zona</th>
                                                    <th x-show="showAllColumns">Comuna</th>
                                                    <th x-show="showAllColumns">Corregimiento</th>
                                                    <th x-show="showAllColumns">Vereda</th>
                                                    <th x-show="showAllColumns">Dirección</th>
                                                    <th x-show="showAllColumns">Estado Civil</th>
                                                    <th x-show="showAllColumns">Grupo Étnico</th>
                                                    <th x-show="showAllColumns">Discapacidad</th>
                                                    <th x-show="showAllColumns">Nivel Educativo</th>
                                                    <th x-show="showAllColumns">Ocupación</th>
                                                    <th x-show="showAllColumns">Régimen Salud</th>
                                                    <th x-show="showAllColumns">Nivel Ingresos</th>
                                                    <th x-show="showAllColumns">Situación Laboral</th>
                                                    <th x-show="showAllColumns">Tipo Comunidad</th>
                                                    <th x-show="showAllColumns">Pensión</th>
                                                    <th x-show="showAllColumns">Estrato</th>
                                                    <th x-show="showAllColumns">Observación</th>

                                                    <th>Estado RENEC</th>
                                                    <th>Estado</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <template x-if="loading">
                                                    <tr>
                                                        <td :colspan="showAllColumns ? 36 : 9" class="text-center py-5">
                                                            <div class="spinner-border" role="status"></div>
                                                        </td>
                                                    </tr>
                                                </template>
                                                <template x-if="!loading && Array.isArray(ciudadanos) && ciudadanos.length === 0">
                                                    <tr>
                                                        <td :colspan="showAllColumns ? 36 : 9" class="text-center">No se encontraron ciudadanos. (Total: <span x-text="ciudadanos.length"></span>)</td>
                                                    </tr>
                                                </template>
                                                <template x-for="(c, index) in ciudadanos" :key="c.id">
                                    <tr @dblclick="abrirModalDetalle(c)" 
                                        :class="{
                                            'table-active': expandedId === c.id,
                                            'table-danger': !c.tiene_datos
                                        }" 
                                        style="cursor:pointer; font-size: 0.85rem; font-weight: 300;" 
                                        :title="!c.tiene_datos ? 'Doble clic para ver detalles - FALTAN DATOS CIUDADANOS' : 'Doble clic para ver detalles completos'">
                                                            <td :style="`border-left: 5px solid ${rowColors[index % rowColors.length]} !important;`">
                                                                <div class="btn-group" role="group">
                                                                    <button 
                                                                        type="button" 
                                                                        class="btn btn-sm"
                                                                        :class="!c.tiene_datos ? 'btn-warning' : 'btn-outline-secondary'"
                                                                        @click.stop="irADatosCiudadano(c)" 
                                                                        data-bs-toggle="tooltip" 
                                                                        :title="!c.tiene_datos ? '¡Agregar datos ciudadano!' : 'Gestionar datos ciudadano'">
                                                                        <i class="ti ti-database"></i>
                                                                    </button>
                                                                    <button type="button" class="btn btn-sm btn-outline-success" @click="editCiudadano(c)" data-bs-toggle="tooltip" title="Editar ciudadano">
                                                                        <i class="ti ti-edit"></i>
                                                                    </button>
                                                                    <button type="button" class="btn btn-sm btn-outline-primary" @click.stop="validarRenec(c)" data-bs-toggle="tooltip" title="Validar identidad con RENEC">
                                                                        <i class="ti ti-fingerprint"></i>
                                                                    </button>
                                                                    <button type="button" class="btn btn-sm" :class="c.estado ? 'btn-outline-danger' : 'btn-outline-success'" @click="toggleEstado(c)" data-bs-toggle="tooltip" :title="c.estado ? 'Desactivar ciudadano' : 'Activar ciudadano'">
                                                                        <i :class="c.estado ? 'ti ti-ban' : 'ti ti-check'"></i>
                                                                    </button>
                                                                </div>
                                                            </td>
                                                            <td x-text="c.id"></td>
                                                            <td x-text="c.identificacion"></td>
                                                            <td x-text="getNombreCompleto(c)"></td>
                                                            
                                                            <td x-show="!showAllColumns" x-text="c.genero?.nombre || ''"></td>
                                                            <td x-show="!showAllColumns" x-text="c.ciudad?.nombre || ''"></td>
                                                            <td x-show="!showAllColumns" x-text="c.barrio?.nombre || ''"></td>
                                                            <td x-show="!showAllColumns" x-text="c.email"></td>

                                                            <td x-show="showAllColumns" x-text="c.tipo_identificacion?.nombre"></td>
                                                            <td x-show="showAllColumns" x-text="c.fecha_nacimiento"></td>
                                                            <td x-show="showAllColumns" x-text="c.genero?.nombre"></td>
                                                            <td x-show="showAllColumns" x-text="c.email"></td>
                                                            <td x-show="showAllColumns" x-text="c.telefono"></td>
                                                            <td x-show="showAllColumns" x-text="c.pais?.nombre"></td>
                                                            <td x-show="showAllColumns" x-text="c.departamento?.nombre"></td>
                                                            <td x-show="showAllColumns" x-text="c.ciudad?.nombre"></td>
                                                            <td x-show="showAllColumns" x-text="c.barrio?.nombre"></td>
                                                            <td x-show="showAllColumns" x-text="c.zona?.nombre"></td>
                                                            <td x-show="showAllColumns" x-text="c.comuna?.nombre"></td>
                                                            <td x-show="showAllColumns" x-text="c.corregimiento?.nombre"></td>
                                                            <td x-show="showAllColumns" x-text="c.vereda?.nombre"></td>
                                                            <td x-show="showAllColumns" x-text="c.direccion"></td>
                                                            <td x-show="showAllColumns" x-text="c.estado_civil?.nombre"></td>
                                                            <td x-show="showAllColumns" x-text="c.grupo_etnico?.nombre"></td>
                                                            <td x-show="showAllColumns" x-text="c.discapacidad?.name"></td>
                                                            <td x-show="showAllColumns" x-text="c.nivel_educativo?.name"></td>
                                                            <td x-show="showAllColumns" x-text="c.ocupacion?.nombre"></td>
                                                            <td x-show="showAllColumns" x-text="c.regimen_salud?.name"></td>
                                                            <td x-show="showAllColumns" x-text="c.nivel_ingresos?.name"></td>
                                                            <td x-show="showAllColumns" x-text="c.situacion_laboral?.name"></td>
                                                            <td x-show="showAllColumns" x-text="c.tipo_comunidad?.name"></td>
                                                            <td x-show="showAllColumns" x-text="c.pension?.name"></td>
                                                            <td x-show="showAllColumns" x-text="c.estrato"></td>
                                                            <td x-show="showAllColumns" x-text="c.observacion"></td>
                                                            
                                                            <td>
                                                                <span class="badge" 
                                                                    :class="{
                                                                        'bg-success text-white': c.validacion_renec_estado === 'validado',
                                                                        'bg-danger text-white': c.validacion_renec_estado === 'rechazado' || c.validacion_renec_estado === 'error',
                                                                        'bg-warning text-dark': c.validacion_renec_estado === 'pendiente' || !c.validacion_renec_estado
                                                                    }"
                                                                    x-text="c.validacion_renec_estado ? (c.validacion_renec_estado.charAt(0).toUpperCase() + c.validacion_renec_estado.slice(1)) : 'Pendiente'">
                                                                </span>
                                                            </td>

                                                            <td>
                                                                <span class="badge text-white" :class="c.estado_color" x-text="c.estado_label"></span>
                                                            </td>
                                                        </tr>
                                                        <tr x-show="expandedId === c.id" x-transition class="ciudadano-details-row">
                                                            <td :colspan="showAllColumns ? 36 : 9" class="bg-light-subtle p-3 border-top">
                                                                <div class="d-flex justify-content-between align-items-start mb-2">
                                                                    <h6 class="mb-1">Detalle del Ciudadano</h6>
                                                                    <button type="button" class="btn btn-outline-secondary btn-sm" @click="expandedId = null">Cerrar</button>
                                                                </div>
                                                                <div class="row small g-2 ciudadano-details-grid">
                                                                    <div class="col-md-3" x-show="c.tipo_identificacion?.nombre"><strong>Tipo Doc:</strong> <span x-text="c.tipo_identificacion?.nombre"></span></div>
                                                                    <div class="col-md-3" x-show="c.identificacion"><strong>Identificación:</strong> <span x-text="c.identificacion"></span></div>
                                                                    <div class="col-md-3" x-show="c.fecha_nacimiento"><strong>Fecha Nac.:</strong> <span x-text="c.fecha_nacimiento"></span></div>
                                                                    <div class="col-md-3" x-show="c.genero?.nombre"><strong>Género:</strong> <span x-text="c.genero?.nombre"></span></div>
                                                                    <div class="col-md-4" x-show="c.nombre1"><strong>Nombres:</strong> <span x-text="capitalizeText(`${c.nombre1||''} ${c.nombre2||''}`.trim())"></span></div>
                                                                    <div class="col-md-4" x-show="c.apellido1"><strong>Apellidos:</strong> <span x-text="capitalizeText(`${c.apellido1||''} ${c.apellido2||''}`.trim())"></span></div>
                                                                    <div class="col-md-4" x-show="c.estrato"><strong>Estrato:</strong> <span x-text="c.estrato"></span></div>
                                                                    <div class="col-md-3" x-show="c.email"><strong>Email:</strong> <span x-text="c.email"></span></div>
                                                                    <div class="col-md-3" x-show="c.telefono"><strong>Teléfono:</strong> <span x-text="c.telefono"></span></div>
                                                                    <div class="col-md-3" x-show="c.pais?.nombre"><strong>País:</strong> <span x-text="c.pais?.nombre"></span></div>
                                                                    <div class="col-md-3" x-show="c.departamento?.nombre"><strong>Departamento:</strong> <span x-text="c.departamento?.nombre"></span></div>
                                                                    <div class="col-md-3" x-show="c.ciudad?.nombre"><strong>Ciudad:</strong> <span x-text="c.ciudad?.nombre"></span></div>
                                                                    <div class="col-md-3" x-show="c.barrio?.nombre"><strong>Barrio:</strong> <span x-text="c.barrio?.nombre"></span></div>
                                                                    <div class="col-md-3" x-show="c.zona?.nombre"><strong>Zona:</strong> <span x-text="c.zona?.nombre"></span></div>
                                                                    <div class="col-md-3" x-show="c.comuna?.nombre"><strong>Comuna:</strong> <span x-text="c.comuna?.nombre"></span></div>
                                                                    <div class="col-md-3" x-show="c.corregimiento?.nombre"><strong>Corregimiento:</strong> <span x-text="c.corregimiento?.nombre"></span></div>
                                                                    <div class="col-md-3" x-show="c.vereda?.nombre"><strong>Vereda:</strong> <span x-text="c.vereda?.nombre"></span></div>
                                                                    <div class="col-md-4" x-show="c.direccion"><strong>Dirección:</strong> <span x-text="c.direccion"></span></div>
                                                                    <div class="col-md-4" x-show="c.observacion"><strong>Observación:</strong> <span x-text="c.observacion"></span></div>
                                                                    <div class="col-md-4" x-show="c.estado_civil?.nombre"><strong>Estado Civil:</strong> <span x-text="c.estado_civil?.nombre"></span></div>
                                                                    <div class="col-md-4" x-show="c.grupo_etnico?.nombre"><strong>Grupo Étnico:</strong> <span x-text="c.grupo_etnico?.nombre"></span></div>
                                                                    <div class="col-md-4" x-show="c.discapacidad?.name"><strong>Discapacidad:</strong> <span x-text="c.discapacidad?.name"></span></div>
                                                                    <div class="col-md-4" x-show="c.nivel_educativo?.name"><strong>Nivel Educativo:</strong> <span x-text="c.nivel_educativo?.name"></span></div>
                                                                    <div class="col-md-4" x-show="c.ocupacion?.nombre"><strong>Ocupación:</strong> <span x-text="c.ocupacion?.nombre"></span></div>
                                                                    <div class="col-md-4" x-show="c.regimen_salud?.name"><strong>Régimen Salud:</strong> <span x-text="c.regimen_salud?.name"></span></div>
                                                                    <div class="col-md-4" x-show="c.nivel_ingresos?.name"><strong>Nivel Ingresos:</strong> <span x-text="c.nivel_ingresos?.name"></span></div>
                                                                    <div class="col-md-4" x-show="c.situacion_laboral?.name"><strong>Situación Laboral:</strong> <span x-text="c.situacion_laboral?.name"></span></div>
                                                                    <div class="col-md-4" x-show="c.tipo_comunidad?.name"><strong>Tipo Comunidad:</strong> <span x-text="c.tipo_comunidad?.name"></span></div>
                                                                    <div class="col-md-3" x-show="c.pension?.name"><strong>Pensión:</strong> <span x-text="c.pension?.name"></span></div>
                                                                    <div class="col-md-3"><strong>Estado:</strong> <span class="badge" :class="c.estado_color" x-text="c.estado_label"></span></div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                </template>
                                            </tbody>
                                        </table>
                                    </div>
                                    <!-- Paginación -->
                                    <nav x-show="pagination.last_page > 1" aria-label="Paginación" class="mt-3">
                                        <ul class="pagination justify-content-center">
                                            <li class="page-item" :class="{ disabled: pagination.current_page === 1 }">
                                                <a href="#" class="page-link" @click.prevent="changePage(pagination.current_page - 1)">«</a>
                                            </li>
                                            <template x-for="p in getPageNumbers()" :key="p">
                                                <li class="page-item" :class="{ active: p === pagination.current_page, disabled: p === '...' }">
                                                    <a href="#" class="page-link" @click.prevent="p !== '...' && changePage(p)" x-text="p"></a>
                                                </li>
                                            </template>
                                            <li class="page-item" :class="{ disabled: pagination.current_page === pagination.last_page }">
                                                <a href="#" class="page-link" @click.prevent="changePage(pagination.current_page + 1)">»</a>
                                            </li>
                                        </ul>
                                        <div class="text-center small text-muted" x-text="`Mostrando ${pagination.from || 0} - ${pagination.to || 0} de ${pagination.total}`"></div>
                                    </nav>
                                </div>
                                <!-- /TAB LISTA -->

                                <!-- TAB FORM -->
                                <div class="tab-pane" id="tab-form" role="tabpanel">
                                    <form @submit.prevent="saveCiudadano()" novalidate autocomplete="off">
                                                <div class="row g-3">
                                                    <div class="ciud-section-pair col-12">
                                                    <!-- Identificación -->
                                                    <div class="ciud-section-card">
                                                        <div class="ciud-section-header"><i class="ti ti-id-badge"></i>Identificación</div>
                                                        <div class="ciud-section-body">
                                                        <div class="row g-3">
                                                            <div class="col-md-6">
                                                                <div class="form-floating">
                                                                    <select id="tipo_identificacion_id" class="form-select ts-catalog" x-model="form.tipo_identificacion_id" :class="{ 'is-invalid': errors.tipo_identificacion_id }">
                                                                        <option value=""></option>
                                                                    </select>
                                                                    <label for="tipo_identificacion_id">Tipo Documento *</label>
                                                                    <div x-show="errors.tipo_identificacion_id" class="invalid-feedback" x-text="errors.tipo_identificacion_id?.[0]"></div>
                                                                </div>
                                                            </div>

                                                            <div class="col-md-6">
                                                                <div class="form-floating">
                                                                    <input 
                                                                        id="identificacion" 
                                                                        type="text" 
                                                                        class="form-control" 
                                                                        placeholder="Identificación" 
                                                                        x-model="form.identificacion" 
                                                                        @input.debounce.500ms="checkCiudadanoDuplicado()"
                                                                        :class="{ 'is-invalid': errors.identificacion, 'border-warning': duplicateWarning }" 
                                                                        required 
                                                                        autocomplete="off">
                                                                    <label for="identificacion">
                                                                        Identificación *
                                                                        <span x-show="checkingDuplicate" class="spinner-border spinner-border-sm ms-1" role="status"></span>
                                                                    </label>
                                                                    <div x-show="errors.identificacion" class="invalid-feedback" x-text="errors.identificacion?.[0]"></div>
                                                                    <div x-show="duplicateWarning" class="text-warning small mt-1">
                                                                        <i class="ti ti-alert-triangle me-1"></i>
                                                                        <span x-text="duplicateWarning"></span>
                                                                        <span x-show="duplicateCiudadano">
                                                                            - <strong x-text="duplicateCiudadano ? `${duplicateCiudadano.nombre1 || ''} ${duplicateCiudadano.apellido1 || ''}`.trim() : ''"></strong>
                                                                        </span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="form-floating">
                                                                    <input id="fecha_nacimiento" type="date" class="form-control" placeholder="Fecha nacimiento" x-model="form.fecha_nacimiento" :max="new Date().toISOString().split('T')[0]" :class="{ 'is-invalid': errors.fecha_nacimiento }" required>
                                                                    <label for="fecha_nacimiento">Fecha Nacimiento *</label>
                                                                    <div x-show="errors.fecha_nacimiento" class="invalid-feedback" x-text="errors.fecha_nacimiento?.[0]"></div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="form-floating">
                                                                    <select id="genero_id" class="form-select ts-catalog" x-model="form.genero_id" :class="{ 'is-invalid': errors.genero_id }">
                                                                        <option value=""></option>
                                                                    </select>
                                                                    <label for="genero_id">Género</label>
                                                                    <div x-show="errors.genero_id" class="invalid-feedback" x-text="errors.genero_id?.[0]"></div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        </div>
                                                    </div>
                                                    <!-- Nombres -->
                                                    <div class="ciud-section-card">
                                                        <div class="ciud-section-header"><i class="ti ti-user"></i><span>Nombres</span></div>
                                                        <div class="ciud-section-body">
                                                        <div class="row g-3">
                                                            <div class="col-md-6">
                                                                <div class="form-floating">
                                                                    <input id="nombre1" type="text" class="form-control" placeholder="Nombre 1" x-model="form.nombre1" :class="{ 'is-invalid': errors.nombre1 }" required autocomplete="off">
                                                                    <label for="nombre1">1er Nombre *</label>
                                                                    <div x-show="errors.nombre1" class="invalid-feedback" x-text="errors.nombre1?.[0]"></div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="form-floating">
                                                                    <input id="nombre2" type="text" class="form-control" placeholder="Nombre 2" x-model="form.nombre2" autocomplete="off">
                                                                    <label for="nombre2">2do Nombre</label>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="form-floating">
                                                                    <input id="apellido1" type="text" class="form-control" placeholder="Apellido 1" x-model="form.apellido1" :class="{ 'is-invalid': errors.apellido1 }" required autocomplete="off">
                                                                    <label for="apellido1">1er Apellido *</label>
                                                                    <div x-show="errors.apellido1" class="invalid-feedback" x-text="errors.apellido1?.[0]"></div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="form-floating">
                                                                    <input id="apellido2" type="text" class="form-control" placeholder="Apellido 2" x-model="form.apellido2" autocomplete="off">
                                                                    <label for="apellido2">2do Apellido</label>
                                                                </div>
                                                            </div>
                                                                </div>
                                                                </div>
                                                    </div>
                                                    </div><!-- /ciud-section-pair -->

                                                    <!-- Contacto (estilo especial) -->
                                                    <div class="col-12   ciud-section-card " >
                                                        <div class="ciud-section-header ><i class="ti ti-mail"></i><span>Contacto</span></div>
                                                        <div class="ciud-section-body">
                                                            <div class="row g-3">
                                                                <div class="col-md-4">
                                                                    <div class="form-floating">
                                                                        <input id="email" type="email" class="form-control" placeholder="Email" x-model="form.email" :class="{ 'is-invalid': errors.email }" required autocomplete="off">
                                                                        <label for="email">Email *</label>
                                                                        <div x-show="errors.email" class="invalid-feedback" x-text="errors.email?.[0]"></div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="form-floating">
                                                                        <input id="telefono" type="text" class="form-control" placeholder="Teléfono" x-model="form.telefono" :class="{ 'is-invalid': errors.telefono }" autocomplete="off">
                                                                        <label for="telefono">Teléfono *</label>
                                                                        <div x-show="errors.telefono" class="invalid-feedback" x-text="errors.telefono?.[0]"></div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4">
                                                                    <div class="form-floating">
                                                                        <select id="estrato" class="form-select ts-catalog" x-model="form.estrato" :class="{ 'is-invalid': errors.estrato }">
                                                                            <option value=""></option>
                                                                            <option value="1">1</option>
                                                                            <option value="2">2</option>
                                                                            <option value="3">3</option>
                                                                            <option value="4">4</option>
                                                                            <option value="5">5</option>
                                                                            <option value="6">6</option>
                                                                        </select>
                                                                        <label for="estrato">Estrato</label>
                                                                        <div x-show="errors.estrato" class="invalid-feedback" x-text="errors.estrato?.[0]"></div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <!-- Ubicación -->
                                                    <div class="col-12 ciud-section-card">
                                                        <div class="ciud-section-header"><i class="ti ti-map-pin"></i><span>Ubicación</span></div>
                                                        <div class="ciud-section-body">
                                                        <div class="row g-3">
                                                        <div class="col-md-3">
                                                            <div class="form-floating">
                                                                <select id="pais_id" class="form-select ts-catalog" x-model="form.pais_id" @change="onPaisChange" :class="{ 'is-invalid': errors.pais_id }">
                                                                    <option value=""></option>
                                                                </select>
                                                                <label for="pais_id">País</label>
                                                                <div x-show="errors.pais_id" class="invalid-feedback" x-text="errors.pais_id?.[0]"></div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="form-floating">
                                                                <select id="departamento_id" class="form-select ts-catalog" x-model="form.departamento_id" @change="onDepartamentoChange" :class="{ 'is-invalid': errors.departamento_id }">
                                                                    <option value=""></option>
                                                                </select>
                                                                <label for="departamento_id">Departamento</label>
                                                                <div x-show="errors.departamento_id" class="invalid-feedback" x-text="errors.departamento_id?.[0]"></div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="form-floating">
                                                                <select id="ciudad_id" class="form-select ts-catalog" x-model="form.ciudad_id" @change="onCiudadChange" :class="{ 'is-invalid': errors.ciudad_id }">
                                                                    <option value=""></option>
                                                                </select>
                                                                <label for="ciudad_id">Ciudad</label>
                                                                <div x-show="errors.ciudad_id" class="invalid-feedback" x-text="errors.ciudad_id?.[0]"></div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="form-floating">
                                                                <select id="barrio_id" class="form-select ts-catalog" x-model="form.barrio_id" :class="{ 'is-invalid': errors.barrio_id }">
                                                                    <option value=""></option>
                                                                </select>
                                                                <label for="barrio_id">Barrio</label>
                                                                <div x-show="errors.barrio_id" class="invalid-feedback" x-text="errors.barrio_id?.[0]"></div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="form-floating">
                                                                <select id="id_zona" class="form-select ts-catalog" x-model="form.id_zona" :class="{ 'is-invalid': errors.id_zona }">
                                                                    <option value=""></option>
                                                                </select>
                                                                <label for="id_zona">Zona</label>
                                                                <div x-show="errors.id_zona" class="invalid-feedback" x-text="errors.id_zona?.[0]"></div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="form-floating">
                                                                <select id="id_comuna" class="form-select ts-catalog" x-model="form.id_comuna" :class="{ 'is-invalid': errors.id_comuna }">
                                                                    <option value=""></option>
                                                                </select>
                                                                <label for="id_comuna">Comuna</label>
                                                                <div x-show="errors.id_comuna" class="invalid-feedback" x-text="errors.id_comuna?.[0]"></div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="form-floating">
                                                                <select id="id_corregimiento" class="form-select ts-catalog" x-model="form.id_corregimiento" @change="onCorregimientoChange" :class="{ 'is-invalid': errors.id_corregimiento }">
                                                                    <option value=""></option>
                                                                </select>
                                                                <label for="id_corregimiento">Corregimiento</label>
                                                                <div x-show="errors.id_corregimiento" class="invalid-feedback" x-text="errors.id_corregimiento?.[0]"></div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="form-floating">
                                                                <select id="id_veredad" class="form-select ts-catalog" x-model="form.id_veredad" :class="{ 'is-invalid': errors.id_veredad }">
                                                                    <option value=""></option>
                                                                </select>
                                                                <label for="id_veredad">Vereda</label>
                                                                <div x-show="errors.id_veredad" class="invalid-feedback" x-text="errors.id_veredad?.[0]"></div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-floating" style="padding-top: 5px">
                                                                <textarea id="direccion" class="form-control" placeholder="Dirección" style="height:100px" x-model="form.direccion" :class="{ 'is-invalid': errors.direccion }"></textarea>
                                                                <label for="direccion">Dirección</label>
                                                                <div x-show="errors.direccion" class="invalid-feedback" x-text="errors.direccion?.[0]"></div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-floating" style="padding-top: 15px">
                                                                <textarea id="observacion" class="form-control" placeholder="Observación" style="height:100px" x-model="form.observacion" :class="{ 'is-invalid': errors.observacion }"></textarea>
                                                                <label for="observacion">Observación</label>
                                                                <div x-show="errors.observacion" class="invalid-feedback" x-text="errors.observacion?.[0]"></div>
                                                            </div>
                                                        </div>
                                                        </div>
                                                        </div>
                                                    </div>

                                                    <!-- Otros -->
                                                    <div class="col-12 ciud-section-card">
                                                        <div class="ciud-section-header"><i class="ti ti-stack"></i><span>Otros</span></div>
                                                        <div class="ciud-section-body">
                                                        <div class="row g-3">
                                                        <div class="col-md-3">
                                                            <div class="form-floating">
                                                                <select id="id_estado_civil" class="form-select ts-catalog" x-model="form.id_estado_civil" :class="{ 'is-invalid': errors.id_estado_civil }">
                                                                    <option value=""></option>
                                                                </select>
                                                                <label for="id_estado_civil">Estado Civil</label>
                                                                <div x-show="errors.id_estado_civil" class="invalid-feedback" x-text="errors.id_estado_civil?.[0]"></div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="form-floating">
                                                                <select id="id_grupo_etnico" class="form-select ts-catalog" x-model="form.id_grupo_etnico" :class="{ 'is-invalid': errors.id_grupo_etnico }">
                                                                    <option value=""></option>
                                                                </select>
                                                                <label for="id_grupo_etnico">Grupo Étnico</label>
                                                                <div x-show="errors.id_grupo_etnico" class="invalid-feedback" x-text="errors.id_grupo_etnico?.[0]"></div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="form-floating">
                                                                <select id="discapacidad_id" class="form-select ts-catalog" x-model="form.discapacidad_id" :class="{ 'is-invalid': errors.discapacidad_id }">
                                                                    <option value=""></option>
                                                                </select>
                                                                <label for="discapacidad_id">Discapacidad</label>
                                                                <div x-show="errors.discapacidad_id" class="invalid-feedback" x-text="errors.discapacidad_id?.[0]"></div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="form-floating">
                                                                <select id="id_nivel_educativo" class="form-select ts-catalog" x-model="form.id_nivel_educativo" :class="{ 'is-invalid': errors.id_nivel_educativo }">
                                                                    <option value=""></option>
                                                                </select>
                                                                <label for="id_nivel_educativo">Nivel Educativo</label>
                                                                <div x-show="errors.id_nivel_educativo" class="invalid-feedback" x-text="errors.id_nivel_educativo?.[0]"></div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="form-floating">
                                                                <select id="ocupacion_id" class="form-select ts-catalog" x-model="form.ocupacion_id" :class="{ 'is-invalid': errors.ocupacion_id }">
                                                                    <option value=""></option>
                                                                </select>
                                                                <label for="ocupacion_id">Ocupación *</label>
                                                                <div x-show="errors.ocupacion_id" class="invalid-feedback" x-text="errors.ocupacion_id?.[0]"></div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="form-floating">
                                                                <select id="id_regimen_salud" class="form-select ts-catalog" x-model="form.id_regimen_salud" :class="{ 'is-invalid': errors.id_regimen_salud }">
                                                                    <option value=""></option>
                                                                </select>
                                                                <label for="id_regimen_salud">Régimen Salud</label>
                                                                <div x-show="errors.id_regimen_salud" class="invalid-feedback" x-text="errors.id_regimen_salud?.[0]"></div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="form-floating">
                                                                <select id="id_nivel_ingresos" class="form-select ts-catalog" x-model="form.id_nivel_ingresos" :class="{ 'is-invalid': errors.id_nivel_ingresos }">
                                                                    <option value=""></option>
                                                                </select>
                                                                <label for="id_nivel_ingresos">Nivel Ingresos</label>
                                                                <div x-show="errors.id_nivel_ingresos" class="invalid-feedback" x-text="errors.id_nivel_ingresos?.[0]"></div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="form-floating">
                                                                <select id="id_situacion_laboral" class="form-select ts-catalog" x-model="form.id_situacion_laboral" :class="{ 'is-invalid': errors.id_situacion_laboral }">
                                                                    <option value=""></option>
                                                                </select>
                                                                <label for="id_situacion_laboral">Situación Laboral</label>
                                                                <div x-show="errors.id_situacion_laboral" class="invalid-feedback" x-text="errors.id_situacion_laboral?.[0]"></div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="form-floating">
                                                                <select id="id_comunidades_asociacion" class="form-select ts-catalog" x-model="form.id_comunidades_asociacion" :class="{ 'is-invalid': errors.id_comunidades_asociacion }">
                                                                    <option value=""></option>
                                                                </select>
                                                                <label for="id_comunidades_asociacion">Tipo Comunidad</label>
                                                                <div x-show="errors.id_comunidades_asociacion" class="invalid-feedback" x-text="errors.id_comunidades_asociacion?.[0]"></div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="form-floating">
                                                                <select id="id_pension" class="form-select ts-catalog" x-model="form.id_pension" :class="{ 'is-invalid': errors.id_pension }">
                                                                    <option value=""></option>
                                                                </select>
                                                                <label for="id_pension">Pensión</label>
                                                                <div x-show="errors.id_pension" class="invalid-feedback" x-text="errors.id_pension?.[0]"></div>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3 d-flex flex-column align-items-start justify-content-center">
                                                            <label class="form-label d-block mb-3" style="font-weight: 600; color: #1e293b;">Estado Ciudadano</label>
                                                            <div class="d-flex align-items-center gap-3">
                                                                <label class="switch-ciudadano mb-0">
                                                                    <input type="checkbox" x-model="form.estado" @change="form.id_estado_ciudadano = form.estado ? 1 : 2">
                                                                    <span class="slider-ciudadano"></span>
                                                                </label>
                                                                <span class="fw-bold" 
                                                                      :class="form.estado ? 'text-success' : 'text-danger'" 
                                                                      x-text="form.estado ? 'Activo' : 'Inactivo'"
                                                                      style="font-size: 0.95rem; letter-spacing: 0.3px;"></span>
                                                            </div>
                                                        </div>
                                                        </div>
                                                        </div>
                                                    </div>

                                                    <!-- Acciones -->
                                                    <div class="col-12 ciud-section-card">
                                                        <div class="ciud-section-body">
                                                            <div class="ciud-form-actions d-flex justify-content-between">
                                                                <div class="d-flex gap-2">
                                                                    <button type="button" class="btn btn-outline-secondary btn-sm" @click="resetForm()">Limpiar</button>
                                                                    <button type="button" class="btn btn-outline-info btn-sm" @click="clearTemporaryFormData(); showToast('Datos Temporales', 'Datos temporales eliminados', 'info');" title="Limpiar datos guardados temporalmente">
                                                                        <i class="ti ti-trash"></i> Limpiar Temp.
                                                                    </button>
                                                                </div>
                                                                <div>
                                                                    <button type="submit" class="btn btn-primary btn-sm" :disabled="saving">
                                                                        <div x-show="saving" class="spinner-border spinner-border-sm me-2" role="status"></div>
                                                                        <span x-text="editMode ? (saving ? 'Actualizando...' : 'Actualizar') : (saving ? 'Guardando...' : 'Guardar')"></span>
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                    </form>
                                </div><!-- /tab-pane form -->
                                
                                <!-- TAB DATOS CIUDADANO -->
                                <div class="tab-pane" id="tab-datos-ciudadano" role="tabpanel" x-data="datosCiudadanoManager()">
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="alert alert-info">
                                                <h5><i class="fas fa-database me-2"></i>Gestión de Datos del Ciudadano</h5>
                                               
                                                <span class="form-help" data-bs-toggle="popover" data-bs-placement="top"
                                                    data-bs-html="true" data-bs-content="<p> Aquí podrás registrar y gestionar todos los datos socioeconómicos, demográficos y de derechos básicos del ciudadano seleccionado.
                                                    </p>">?</span>
                                            </div>
                                            
                                            <!-- Información del ciudadano seleccionado -->
                                            <div class="card mb-3 col-md-6" x-show="ciudadanoSeleccionado"  style="border-color: #6c757d;">
                                                <div class="card-header  " style="background-color: #e9ecef; ">
                                                    <h5 class="mb-0">
                                                        <i class="fas fa-user me-2"></i>Ciudadano Seleccionado
                                                    </h5>
                                                </div>
                                                <div class="card-body">
                                                    <div class="row">
                                                        <div class="col-md-4">
                                                            <strong>Identificación:</strong> 
                                                            <span x-text="ciudadanoSeleccionado?.identificacion"></span>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <strong>Nombre:</strong> 
                                                            <span x-text="ciudadanoSeleccionado?.nombre"></span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <!-- Mensaje cuando no hay ciudadano seleccionado -->
                                            <div class="alert alert-warning" x-show="!ciudadanoSeleccionado" >
                                                <i class="fas fa-exclamation-triangle me-2"></i>
                                                <strong>No hay ciudadano seleccionado.</strong><br>
                                                Por favor, selecciona un ciudadano desde el listado usando el botón 
                                                <span class="badge bg-warning text-dark"><i class="ti ti-database"></i></span>
                                            </div>
                                            
                                            <!-- Aquí irá el formulario de datos ciudadanos -->
                                            <div x-show="ciudadanoSeleccionado" >
                                                <!-- Lista de datos registrados -->
                                                <div class="card mb-3" style="border-color: #6c757d;">
                                                    <div class="card-header  d-flex justify-content-between align-items-center">
                                                        <h5 class="mb-0">
                                                            <i class="fas fa-list me-2"></i>Datos Registrados
                                                        </h5>
                                                        <button type="button" class="btn btn-sm btn-light" @click="loadDatosCiudadano()">
                                                            <i class="fas fa-sync-alt"></i> Recargar 3
                                                        </button>
                                                    </div>
                                                    <div class="card-body">
                                                        <div x-show="loading" class="text-center py-4">
                                                            <div class="spinner-border" role="status"></div>
                                                            <p class="mt-2">Cargando datos...</p>
                                                        </div>
                                                        
                                                        <div x-show="!loading && datosCiudadano.length === 0" class="alert alert-info">
                                                            <i class="fas fa-info-circle me-2"></i>
                                                            No hay datos registrados para este ciudadano.
                                                        </div>
                                                        
                                                        <div x-show="!loading && datosCiudadano.length > 0">
                                                            <div class="table-responsive">
                                                                <table class="table table-sm table-hover" style="font-size: 0.85rem;">
                                                                    <thead class="table-dark">
                                                                        <tr>
                                                                            <th>ID</th>
                                                                            <th>Categoría</th>
                                                                            <th>Tipo Dato</th>
                                                                            <th>Opción</th>
                                                                            <th>Origen</th>
                                                                            <th>Estado</th>
                                                                            <th>Evidencia</th>
                                                                            <th>Acciones</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                        <template x-for="dato in datosCiudadano" :key="dato.id">
                                                                            <tr>
                                                                                <td x-text="dato.id"></td>
                                                                                <td x-text="dato.categoria?.name || 'N/A'"></td>
                                                                                <td x-text="dato.tipo_dato?.name || 'N/A'"></td>
                                                                                <td x-text="dato.opcion_seleccionada?.name_opcion || '-'"></td>
                                                                                <td x-text="dato.origen?.origen || 'N/A'"></td>
                                                                                <td x-text="dato.estado?.name || 'N/A'"></td>
                                                                                <td>
                                                                                    <span x-show="dato.file_evidencia" class="badge bg-info">
                                                                                        <i class="fas fa-file"></i>
                                                                                    </span>
                                                                                    <span x-show="!dato.file_evidencia" class="text-muted">-</span>
                                                                                </td>
                                                                                <td>
                                                                                    <button type="button" 
                                                                                            class="btn btn-sm btn-outline-danger"
                                                                                            @click="eliminarDato(dato.id)"
                                                                                            title="Eliminar">
                                                                                        <i class="fas fa-trash"></i>
                                                                                    </button>
                                                                                </td>
                                                                            </tr>
                                                                        </template>
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                                <!-- Formulario para agregar nuevo dato -->
                                                <div class="card" style="border-color: #6c757d;">
                                                    <div class="card-header " style="border-color: #6c757d; background-color: #e9ecef;   ">
                                                        <h5 class="mb-0">
                                                            <i class="fas fa-plus me-2"></i>Agregar Nuevo Dato
                                                        </h5>
                                                    </div>
                                                    <div class="card-body">
                                                        <form @submit.prevent="guardarDato()">
                                                            <div class="row g-3">
                                                                <div class="col-md-4">
                                                                    <label class="form-label">Categoría <span class="text-danger">*</span></label>
                                                                    <select class="form-select" 
                                                                            x-model="formDato.id_categoria_dato" 
                                                                            @change="onCategoriaChange()" 
                                                                            required>
                                                                        <option value="">Seleccionar...</option>
                                                                        <template x-for="cat in catalogos.categorias" :key="cat.id">
                                                                            <option :value="cat.id" x-text="cat.name"></option>
                                                                        </template>
                                                                    </select>
                                                                </div>
                                                                
                                                                <div class="col-md-4">
                                                                    <label class="form-label">Tipo de Dato <span class="text-danger">*</span></label>
                                                                    <select class="form-select" 
                                                                            x-model="formDato.id_tipo_dato" 
                                                                            @change="onTipoDatoChange()"
                                                                            :disabled="!formDato.id_categoria_dato"
                                                                            required>
                                                                        <option value="">Seleccionar...</option>
                                                                        <template x-for="tipo in tiposDatosFiltrados" :key="tipo.id">
                                                                            <option :value="tipo.id" x-text="tipo.name"></option>
                                                                        </template>
                                                                    </select>
                                                                    <small class="text-muted" x-show="!formDato.id_categoria_dato">
                                                                        Primero selecciona una categoría
                                                                    </small>
                                                                </div>
                                                                
                                                                <!-- Opciones del tipo de dato (si existen) -->
                                                                <div class="col-md-4" x-show="opcionesDisponibles.length > 0">
                                                                    <label class="form-label">Opción <span class="text-danger">*</span></label>
                                                                    <select class="form-select" 
                                                                            x-model="formDato.valor_opcion"
                                                                            :required="opcionesDisponibles.length > 0">
                                                                        <option value="">Seleccionar...</option>
                                                                        <template x-for="opcion in opcionesDisponibles" :key="opcion.id">
                                                                            <option :value="opcion.id" x-text="opcion.name_opcion"></option>
                                                                        </template>
                                                                    </select>
                                                                </div>
                                                                
                                                                <div class="col-md-4" :class="{ 'col-md-4': opcionesDisponibles.length > 0 }">
                                                                    <label class="form-label">Origen</label>
                                                                    <select class="form-select" x-model="formDato.id_origen_dato">
                                                                        <template x-for="origen in catalogos.origenes" :key="origen.id">
                                                                            <option :value="origen.id" x-text="origen.origen"></option>
                                                                        </template>
                                                                    </select>
                                                                </div>
                                                                
                                                                <div class="col-md-4">
                                                                    <label class="form-label">Estado</label>
                                                                    <select class="form-select" x-model="formDato.id_estado_dato">
                                                                        <template x-for="estado in catalogos.estados" :key="estado.id">
                                                                            <option :value="estado.id" x-text="estado.name"></option>
                                                                        </template>
                                                                    </select>
                                                                </div>
                                                                
                                                                <div class="col-md-4">
                                                                    <label class="form-label">Evidencia (opcional)</label>
                                                                    <input type="file" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                                                                </div>
                                                                
                                                                <div class="col-12">
                                                                    <div class="d-flex justify-content-between">
                                                                        <button type="button" class="btn btn-outline-secondary btn-sm" @click="resetFormDato()">
                                                                            Limpiar
                                                                        </button>
                                                                        <button type="submit" class="btn btn-primary btn-sm" :disabled="loading">
                                                                            <span x-show="loading"><i class="fas fa-spinner fa-spin"></i></span>
                                                                            <span x-show="!loading"><i class="fas fa-save me-1"></i> Guardar Dato</span>
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div><!-- /tab-pane datos-ciudadano -->
                                
                                <!-- TAB HOGARES -->
                                @include('ciudadanos.partials.hogares-tab')
                                <!-- /TAB HOGARES -->
                                
                            </div><!-- /tab-content -->
                        </div><!-- /card-body -->
                    </div><!-- /card -->
                </div><!-- /col -->
            </div><!-- /row -->
    </div><!-- /page-body -->

    <div class="toast-container position-fixed bottom-0 end-0 p-3" x-cloak>
        <div id="toast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header">
                <strong class="me-auto" id="toast-title">Notificación</strong>
                <button type="button" class="btn-close" data-bs-dismiss="toast"></button>
            </div>
            <div class="toast-body" id="toast-message"></div>
        </div>
    </div>
@endsection

{{-- Incluir el modal de detalles del ciudadano --}}
@include('ciudadanos.partials.detalle-modal')

@push('scripts')
    <script>
        // Hacer las funciones globalmente disponibles para Alpine.js
        window.ciudadanosManager = function() {
            return {
                // Estado de la aplicación
                loading: false,
                saving: false,
                editMode: false,
                initializing: true, // Flag para evitar doble carga inicial
                loadingCiudadanos: false, // Flag para evitar ejecución concurrente
                initStarted: false, // Flag para evitar doble inicialización
                showAllColumns: false, // Estado para mostrar/ocultar columnas
                dropdownExportOpen: false, // Control del dropdown de exportación
                
                // Colores para filas (Estilo Juntas)
                rowColors: ['#f59f00', '#d63939', '#206bc4', '#2fb344', '#6574cd', '#f66d9b'],

                // Datos
                ciudadanos: [],
                catalogos: {
                    tipos_identificacion: [],
                    generos: [],
                    paises: [],
                    departamentos: [],
                    ciudades: [],
                    barrios: [],
                    estado_civil: [],
                    grupos_etnicos: [],
                    discapacidades: [],
                    niveles_educativos: [],
                    ocupaciones: [],
                    comunas: [],
                    corregimientos: [],
                    veredas: [],
                    zonas: [],
                    regimen_salud: [],
                    niveles_ingresos: [],
                    situaciones_laborales: [],
                    tipos_comunidades: [],
                        pensiones: [],
                        estados_ciudadano: []
                },
                selectIdMap: {
                    tipos_identificacion: 'tipo_identificacion_id',
                    generos: 'genero_id',
                    paises: 'pais_id',
                    departamentos: 'departamento_id',
                    ciudades: 'ciudad_id',
                    barrios: 'barrio_id',
                    zonas: 'id_zona',
                    comunas: 'id_comuna',
                    corregimientos: 'id_corregimiento',
                    veredas: 'id_veredad',
                    estado_civil: 'id_estado_civil',
                    grupos_etnicos: 'id_grupo_etnico',
                    discapacidades: 'discapacidad_id',
                    niveles_educativos: 'id_nivel_educativo',
                    ocupaciones: 'ocupacion_id',
                    regimen_salud: 'id_regimen_salud',
                    niveles_ingresos: 'id_nivel_ingresos',
                    situaciones_laborales: 'id_situacion_laboral',
                    tipos_comunidades: 'id_comunidades_asociacion',
                    pensiones: 'id_pension',
                    estados_ciudadano: 'id_estado_ciudadano'
                },
                search: '',
                showFilters: false, // Controla si los filtros están expandidos o no - Inicia contraído
                filters: {
                    estado: '',
                    tipo_identificacion_id: '',
                    identificacion: '',
                    genero_id: '',
                    id_estado_civil: '',
                    pais_id: '',
                    departamento_id: '',
                    ciudad_id: '',
                    barrio_id: '',
                    id_zona: '',
                    id_comuna: '',
                    id_grupo_etnico: '',
                    id_nivel_educativo: '',
                    id_situacion_laboral: '',
                    id_nivel_ingresos: '',
                    estrato: '',
                    discapacidad_id: '',
                    id_regimen_salud: '',
                    id_pension: ''
                },
                
                // Paginación
                pagination: {
                    current_page: 1,
                    last_page: 1,
                    total: 0,
                    from: 0,
                    to: 0
                },
                
                // Formulario
                form: {
                    id: null,
                    tipo_identificacion_id: '',
                    identificacion: '',
                    nombre1: '',
                    nombre2: '',
                    apellido1: '',
                    apellido2: '',
                    fecha_nacimiento: '',
                    genero_id: '',
                    email: '',
                    telefono: '',
                    pais_id: '',
                    departamento_id: '',
                    ciudad_id: '',
                    barrio_id: '',
                    id_zona: '',
                    id_comuna: '',
                    id_corregimiento: '',
                    id_veredad: '',
                    direccion: '',
                    id_estado_civil: '',
                    id_grupo_etnico: '',
                    discapacidad_id: '',
                    id_nivel_educativo: '',
                    ocupacion_id: '',
                    id_regimen_salud: '',
                    id_nivel_ingresos: '',
                    id_situacion_laboral: '',
                    id_comunidades_asociacion: '',
                    id_pension: '',
                    id_estado_ciudadano: 1,
                    estrato: '',
                    observacion: '', // antes observaciones
                    estado: true
                },
                
                // Errores de validación
                errors: {},
                // Fila expandida actual (detalle)
                expandedId: null,
                
                // Control de validación de duplicados
                checkingDuplicate: false,
                duplicateWarning: null,
                duplicateCiudadano: null,
                
                // URLs de la API
                apiUrls: {
                    index: '{{ $api_urls["index"] }}',
                    store: '{{ $api_urls["store"] }}',
                    show: '{{ $api_urls["show"] }}',
                    update: '{{ $api_urls["update"] }}',
                    delete: '{{ $api_urls["delete"] }}',
                    checkExists: '/api/v1/ciudadanos/check-exists'
                },

                // Inicialización
                async init() {
                    // Evitar doble inicialización
                    if (this.initStarted) {
                        //console.log('init() ya fue ejecutado, omitiendo...');
                        return;
                    }
                    this.initStarted = true;
                    
                    //console.log('Iniciando ciudadanosManager...');
                    await this.ensureToken();
                    if (!this.hasValidToken()) {
                        this.showToast('Advertencia', 'No se pudo obtener el token. Revisa tu sesión.', 'error');
                    }
                    
                    // OPTIMIZACIÓN: Cargar PRIMERO el listado de ciudadanos para mejorar percepción de velocidad
                    await this.loadCiudadanos();
                    this.initTooltips();
                    
                    // Cargar catálogos en segundo plano
                    await this.loadCatalogosIniciales();
                    
                    // Intentar cargar datos temporales antes de los defaults
                    const hasTemporaryData = this.loadTemporaryFormData();
                    
                    // Solo prefijar ubicación por defecto si no hay datos temporales
                    if (!hasTemporaryData) {
                        await this.prefillDefaultUbicacion();
                    }
                    
                    this.initSelectEnhancers();
                    
                    // Configurar auto-guardado después de la inicialización
                    this.setupFormAutoSave();
                    
                    this.initializing = false; // Marcar inicialización completa
                    //console.log('Inicialización completa.');
                    
                    // Exponer instancia globalmente para comunicación con modales
                    window.ciudadanosManagerInstance = this;
                },

                async prefillDefaultUbicacion(){
                    try {
                        // Valores fijos solicitados
                        const paisDefault = 9; // Colombia
                        const deptoDefault = 31; // Valle del Cauca
                        const ciudadDefault = 886; // Cali
                        this.form.pais_id = paisDefault;
                        // Cargar departamentos del país si no están cargados
                        if (!this.catalogos.departamentos || this.catalogos.departamentos.length === 0) {
                            await this.fetchTo('departamentos', `/api/v1/catalogos/departamentos?pais_id=${paisDefault}`);
                        }
                        this.form.departamento_id = deptoDefault;
                        // Cargar ciudades del departamento solo si no están cargadas
                        if (!this.catalogos.ciudades || this.catalogos.ciudades.length === 0) {
                            await this.fetchTo('ciudades', `/api/v1/catalogos/ciudades?departamento_id=${deptoDefault}`);
                        }
                        this.form.ciudad_id = ciudadDefault;
                        // Cargar barrios y corregimientos de la ciudad solo si no están cargados
                        if (!this.catalogos.barrios || this.catalogos.barrios.length === 0) {
                            await this.fetchTo('barrios', `/api/v1/catalogos/barrios?ciudad_id=${ciudadDefault}`);
                        }
                        if (!this.catalogos.corregimientos || this.catalogos.corregimientos.length === 0) {
                            await this.fetchTo('corregimientos', `/api/v1/catalogos/corregimientos?ciudad_id=${ciudadDefault}`);
                        }
                        // Refrescar selects afectados
                        this.refreshSelects(['paises','departamentos','ciudades','barrios','corregimientos']);
                    } catch (e) {
                        console.warn('No se pudo prefijar la ubicación por defecto', e);
                    }
                },

                // Cargar catálogos estáticos
                async loadCatalogosIniciales() {
                    try {
                        //console.log('Cargando todos los catálogos en una sola llamada...');
                        // Nueva llamada unificada para todos los catálogos
                        const response = await fetch('/api/v1/catalogos/catalogociudadanos', {
                            headers: { 
                                'Authorization': 'Bearer ' + this.getToken(), 
                                'Accept': 'application/json'
                            }
                        });
                        
                        if (response.ok) {
                            const data = await response.json();
                            if (data.success) {
                                // Limpiar duplicados de todos los arrays recibidos para evitar errores de Alpine "Duplicate key"
                                const cleanedData = {};
                                if (data.data) {
                                    Object.keys(data.data).forEach(key => {
                                        const value = data.data[key];
                                        if (Array.isArray(value)) {
                                            // Si el primer elemento tiene ID, asumimos que es una lista de objetos con ID y filtramos duplicados
                                            if (value.length > 0 && value[0] && typeof value[0] === 'object' && 'id' in value[0]) {
                                                cleanedData[key] = [...new Map(value.map(item => [item.id, item])).values()];
                                            } else {
                                                cleanedData[key] = value;
                                            }
                                        } else {
                                            cleanedData[key] = value;
                                        }
                                    });
                                }

                                // Asignar todos los catálogos de una vez usando los datos limpios
                                this.catalogos = {
                                    tipos_identificacion: cleanedData.tipos_identificacion || [],
                                    generos: cleanedData.generos || [],
                                    paises: cleanedData.paises || [],
                                    departamentos: cleanedData.departamentos || [],
                                    ciudades: cleanedData.ciudades || [],
                                    barrios: cleanedData.barrios || [],
                                    estado_civil: cleanedData.estado_civil || [],
                                    grupos_etnicos: cleanedData.grupos_etnicos || [],
                                    discapacidades: cleanedData.discapacidades || [],
                                    niveles_educativos: cleanedData.niveles_educativos || [],
                                    ocupaciones: cleanedData.ocupaciones || [],
                                    comunas: cleanedData.comunas || [],
                                    corregimientos: cleanedData.corregimientos || [],
                                    veredas: cleanedData.veredas || [],
                                    zonas: cleanedData.zonas || [],
                                    regimen_salud: cleanedData.regimen_salud || [],
                                    niveles_ingresos: cleanedData.niveles_ingresos || [],
                                    situaciones_laborales: cleanedData.situaciones_laborales || [],
                                    tipos_comunidades: cleanedData.tipos_comunidades || [],
                                    pensiones: cleanedData.pensiones || [],
                                    estados_ciudadano: cleanedData.estados_ciudadano || []
                                };
                                
                                /* console.log('Catálogos cargados exitosamente:', {
                                    tipos_identificacion: this.catalogos.tipos_identificacion.length,
                                    generos: this.catalogos.generos.length,
                                    paises: this.catalogos.paises.length,
                                    estado_civil: this.catalogos.estado_civil.length,
                                    grupos_etnicos: this.catalogos.grupos_etnicos.length,
                                    discapacidades: this.catalogos.discapacidades.length,
                                    niveles_educativos: this.catalogos.niveles_educativos.length,
                                    ocupaciones: this.catalogos.ocupaciones.length,
                                    comunas: this.catalogos.comunas.length,
                                    zonas: this.catalogos.zonas.length,
                                    regimen_salud: this.catalogos.regimen_salud.length,
                                    niveles_ingresos: this.catalogos.niveles_ingresos.length,
                                    situaciones_laborales: this.catalogos.situaciones_laborales.length,
                                    tipos_comunidades: this.catalogos.tipos_comunidades.length,
                                    pensiones: this.catalogos.pensiones.length,
                                    estados_ciudadano: this.catalogos.estados_ciudadano.length
                                }); */
                                
                                // Refrescar todos los selects una vez cargados los catálogos
                                this.$nextTick(() => this.refreshSelects());
                            } else {
                                throw new Error(data.message || 'Error al cargar catálogos');
                            }
                        } else {
                            throw new Error('Error de conexión al cargar catálogos');
                        }
                    } catch (e) {
                        console.error('Error cargando catálogos unificados:', e);
                        // Fallback a carga individual si falla la carga unificada
                        //console.log('Intentando carga individual como fallback...');
                        await this.loadCatalogosIndividuales();
                    }
                },

                // Método de fallback para cargar catálogos individualmente
                async loadCatalogosIndividuales() {
                    try {
                        await Promise.all([
                            this.fetchTo('tipos_identificacion','/api/v1/catalogos/tipos-identificacion'),
                            this.fetchTo('generos','/api/v1/catalogos/generos'),
                            this.fetchTo('paises','/api/v1/catalogos/paises'),
                            this.fetchTo('estado_civil','/api/v1/catalogos/estado-civil').catch(()=>{}),
                            this.fetchTo('grupos_etnicos','/api/v1/catalogos/grupos-etnicos').catch(()=>{}),
                            this.fetchTo('discapacidades','/api/v1/catalogos/discapacidades').catch(()=>{}),
                            this.fetchTo('niveles_educativos','/api/v1/catalogos/niveles-educativos').catch(()=>{}),
                            this.fetchTo('ocupaciones','/api/v1/catalogos/ocupaciones').catch(()=>{})
                            ,this.fetchTo('comunas','/api/v1/catalogos/comunas').catch(()=>{})
                            ,this.fetchTo('zonas','/api/v1/catalogos/zonas').catch(()=>{})
                            ,this.fetchTo('regimen_salud','/api/v1/catalogos/regimen-salud').catch(()=>{})
                            ,this.fetchTo('niveles_ingresos','/api/v1/catalogos/niveles-ingresos').catch(()=>{})
                            ,this.fetchTo('situaciones_laborales','/api/v1/catalogos/situaciones-laborales').catch(()=>{})
                            ,this.fetchTo('tipos_comunidades','/api/v1/catalogos/tipos-comunidades').catch(()=>{})
                            ,this.fetchTo('pensiones','/api/v1/catalogos/pensiones').catch(()=>{})
                            ,this.fetchTo('estados_ciudadano','/api/v1/catalogos/estados-ciudadano').catch(()=>{})
                        ]);
                        //console.log('Catálogos cargados individualmente como fallback');
                    } catch (e) {
                        console.error('Error en carga individual de catálogos:', e);
                    }
                },

                async fetchTo(key, url) {
                    const response = await fetch(url, { headers: { 'Authorization': 'Bearer ' + this.getToken(), 'Accept': 'application/json'} });
                    if (response.ok) {
                        const data = await response.json();
                        if (data.success) {
                            // Filtrar duplicados por ID para evitar errores de Alpine "Duplicate key"
                            if (Array.isArray(data.data)) {
                                // Verificar si son objetos con ID antes de filtrar
                                if (data.data.length > 0 && data.data[0] && typeof data.data[0] === 'object' && 'id' in data.data[0]) {
                                    this.catalogos[key] = [...new Map(data.data.map(item => [item.id, item])).values()];
                                } else {
                                    this.catalogos[key] = data.data;
                                }
                            } else {
                                this.catalogos[key] = data.data;
                            }
                            // OPTIMIZACIÓN: No llamar refreshSelects aquí para evitar triggers duplicados
                            // refreshSelects se llamará manualmente solo cuando sea necesario
                        }
                    }
                },

                async onPaisChange() {
                    this.form.departamento_id = ''; this.form.ciudad_id = ''; this.form.barrio_id = '';
                    this.catalogos.departamentos = []; this.catalogos.ciudades = []; this.catalogos.barrios = [];
                    if (!this.form.pais_id) return;
                    await this.fetchTo('departamentos', `/api/v1/catalogos/departamentos?pais_id=${this.form.pais_id}`);
                    this.$nextTick(()=>this.refreshSelects(['departamentos']));
                },
                async onDepartamentoChange() {
                    this.form.ciudad_id=''; this.form.barrio_id='';
                    this.catalogos.ciudades=[]; this.catalogos.barrios=[];
                    if (!this.form.departamento_id) return;
                    await this.fetchTo('ciudades', `/api/v1/catalogos/ciudades?departamento_id=${this.form.departamento_id}`);
                    this.$nextTick(()=>this.refreshSelects(['ciudades']));
                },
                async onCiudadChange() {
                    this.form.barrio_id='';
                    this.form.id_corregimiento=''; this.form.id_veredad='';
                    this.catalogos.barrios=[];
                    this.catalogos.corregimientos=[]; this.catalogos.veredas=[];
                    if (!this.form.ciudad_id) return;
                    await this.fetchTo('barrios', `/api/v1/catalogos/barrios?ciudad_id=${this.form.ciudad_id}`);
                    // corregimientos dependen de ciudad
                    await this.fetchTo('corregimientos', `/api/v1/catalogos/corregimientos?ciudad_id=${this.form.ciudad_id}`);
                    this.$nextTick(()=>this.refreshSelects(['barrios', 'corregimientos']));
                },
                async onCorregimientoChange(){
                    this.form.id_veredad='';
                    this.catalogos.veredas=[];
                    if(!this.form.id_corregimiento) return;
                    await this.fetchTo('veredas', `/api/v1/catalogos/veredas?corregimiento_id=${this.form.id_corregimiento}`);
                    this.$nextTick(()=>this.refreshSelects(['veredas']));
                },

                startCreate() {
                    this.editMode = false;
                    this.resetForm();
                    this.refreshSelects();
                },
                showFormTab(){
                    const trigger = document.querySelector('[data-bs-target="#tab-form"]');
                    if (trigger) {
                        new bootstrap.Tab(trigger).show();
                        // La animación se disparará automáticamente por el event listener
                    }
                },
                startEdit(ciudadano){
                    this.editMode = true;
                    this.form = { ...this.form, ...ciudadano };
                    
                    console.log('Iniciando edición con estos valores:');
                    console.log('Estado Civil ID:', this.form.id_estado_civil);
                    console.log('Grupo Étnico ID:', this.form.id_grupo_etnico);
                    console.log('Nivel Educativo ID:', this.form.id_nivel_educativo);
                    console.log('Discapacidad ID:', this.form.discapacidad_id);
                    console.log('Ocupación ID:', this.form.ocupacion_id);
                    
                    // Sincronizar estado booleano si llega id_estado_ciudadano
                    if (this.form.id_estado_ciudadano) {
                        this.form.estado = (Number(this.form.id_estado_ciudadano) === 1);
                    }
                    
                    // Refrescar todos los selects con los nuevos valores
                    this.$nextTick(()=>{
                        this.refreshSelects();
                        console.log('Selects refrescados después de cargar datos de edición');
                    });
                },

                initSelectEnhancers() {
                    // Inicializa Tom Select sobre cada select cargado dinámicamente
                    document.querySelectorAll('select.ts-catalog').forEach(el => {
                        if (el.tomselect) return; // evitar doble init
                        new TomSelect(el, {
                            allowEmptyOption: true,
                            create: false,
                            maxOptions: 1000,
                            // Deshabilitamos cualquier ordenamiento interno para respetar el orden recibido (id asc desde backend)
                            sortField: [],
                            plugins: ['clear_button','dropdown_input']
                        });
                    });
                },
                refreshSelects(keys = []) {
                    const m = this.selectIdMap;
                    const target = keys.length ? keys : Object.keys(m);
                    target.forEach(key => {
                        const selectId = m[key];
                        if (!selectId) return;
                        const el = document.getElementById(selectId);
                        if (!el) return;
                        if (!el.tomselect) {
                            // inicializar si aún no
                            new TomSelect(el, {
                                allowEmptyOption: true,
                                create: false,
                                maxOptions: 1000,
                                sortField: [],
                                plugins: ['clear_button','dropdown_input']
                            });
                        }
                        const ts = el.tomselect;
                        const currentValue = el.value;
                        const list = this.catalogos[key] || [];
                        try {
                            ts.clearOptions();
                            list.forEach(item => {
                                if (item && item.id !== undefined) {
                                    // Determinar qué campo usar según el catálogo
                                    let texto = '';
                                    if (['discapacidades', 'niveles_educativos', 'regimen_salud', 'niveles_ingresos', 'situaciones_laborales', 'pensiones', 'tipos_comunidades', 'estados_ciudadano'].includes(key)) {
                                        texto = item.name ?? item.nombre ?? item.descripcion ?? ('ID ' + item.id);
                                    } else {
                                        texto = item.nombre ?? item.name ?? item.descripcion ?? ('ID ' + item.id);
                                    }
                                    ts.addOption({ value: item.id, text: texto });
                                }
                            });
                            ts.refreshOptions(false);
                            if (currentValue && list.some(i => String(i.id) === String(currentValue))) {
                                ts.setValue(currentValue, true);
                            } else if (!currentValue) {
                                ts.clear(true);
                            } else {
                                ts.clear(true); // Limpiar si el valor actual ya no existe en las opciones
                            }
                        } catch (e) {
                            console.warn(`Error refrescando select ${key}:`, e);
                        }
                    });
                },

                // Cargar ciudadanos
                async loadCiudadanos(page = 1) {
                    if (this.loadingCiudadanos) {
                        //console.log('loadCiudadanos() ya en ejecución, omitiendo...');
                        return;
                    }
                    this.loading = true;
                    this.loadingCiudadanos = true; // Marcar como en ejecución

                    try {
                        if (!this.hasValidToken()) {
                            await this.ensureToken();
                        }
                        
                        // Construir parámetros de filtrado, solo incluyendo valores no vacíos
                        const paramsObj = {
                            page: page,
                            per_page: 15
                        };
                        
                        // Agregar búsqueda si existe
                        if (this.search && this.search.trim() !== '') {
                            paramsObj.search = this.search.trim();
                        }
                        
                        // Agregar filtros solo si tienen valores
                        Object.keys(this.filters).forEach(key => {
                            const value = this.filters[key];
                            if (value !== '' && value !== null && value !== undefined) {
                                paramsObj[key] = value;
                            }
                        });
                        
                        const params = new URLSearchParams(paramsObj);
                        
                        console.log('Parámetros de búsqueda:', paramsObj);
                        console.log('URL completa:', `${this.apiUrls.index}?${params}`);

                        const response = await fetch(`${this.apiUrls.index}?${params}`, {
                            headers: {
                                'Authorization': 'Bearer ' + this.getToken(),
                                'Accept': 'application/json',
                                'Content-Type': 'application/json'
                            }
                        });

                        

                        if (response.status === 401) {
                            await this.ensureToken();
                            this.handleAuthError();
                            return;
                        }
                        if (response.status === 403) {
                            this.showToast('Permisos', 'No tienes permiso para listar ciudadanos', 'error');
                            return;
                        }

                        if (!response.ok) throw new Error('Error al cargar ciudadanos');

                        const data = await response.json();
                        
                        if (data.success) {
                            // Determinar si data.data es un array directo o un objeto paginado
                            let ciudadanosArr = [];
                            let paginacion = {
                                current_page: 1,
                                last_page: 1,
                                total: 0,
                                from: 0,
                                to: 0
                            };

                            if (Array.isArray(data.data)) {
                                // Si data.data es directamente un array
                                ciudadanosArr = data.data;
                            } else if (data.data && Array.isArray(data.data.data)) {
                                // Si data.data es un objeto paginado con data.data.data
                                ciudadanosArr = data.data.data;
                                paginacion = {
                                    current_page: data.data.current_page || 1,
                                    last_page: data.data.last_page || 1,
                                    total: data.data.total || 0,
                                    from: data.data.from || 0,
                                    to: data.data.to || 0
                                };
                            } else {
                                console.warn('Estructura de datos no reconocida:', data.data);
                            }
                            
                            // Normalizar TODOS los campos usados en la tabla y detalle
                            this.ciudadanos = ciudadanosArr.map(row => {
                                const estadoCatalogo = row.estado_ciudadano?.name ?? null;
                                const estadoLabel = estadoCatalogo ?? (row.estado ? 'Activo' : 'Inactivo');
                                const estadoColor = estadoLabel.toLowerCase().includes('inac') ? 'bg-red' : 'bg-green';
                                return {
                                    id: row.id,
                                    tipo_identificacion_id: row.tipo_identificacion_id ?? row.tipoIdentificacion?.id ?? '',
                                    tipo_identificacion: row.tipo_identificacion ?? row.tipoIdentificacion ?? null,
                                    identificacion: row.identificacion ?? row.numero_identificacion ?? '',
                                    nombre1: row.nombre1 ?? row['1er_nombre'] ?? '',
                                    nombre2: row.nombre2 ?? row['2do_nombre'] ?? '',
                                    apellido1: row.apellido1 ?? row['1er_apellido'] ?? '',
                                    apellido2: row.apellido2 ?? row['2do_apellido'] ?? '',
                                    fecha_nacimiento: row.fecha_nacimiento ?? '',
                                    genero_id: row.genero_id ?? row.genero?.id ?? '',
                                    genero: row.genero ? {
                                        ...row.genero,
                                        nombre: row.genero.nombre ?? row.genero.descripcion ?? ''
                                    } : null,
                                    email: row.email ?? '',
                                    telefono: row.telefono ?? row.numero_contacto ?? '',
                                    pais_id: row.pais_residencia_id ?? row.pais_id ?? '',
                                    pais: row.pais ?? null,
                                    departamento_id: row.id_departamento ?? row.departamento_id ?? '',
                                    departamento: row.departamento ?? null,
                                    ciudad_id: row.id_ciudad_reside ?? row.ciudad_id ?? '',
                                    ciudad: row.ciudad ? {
                                        ...row.ciudad,
                                        nombre: row.ciudad.nombre ?? row.ciudad.nombre_ciudad ?? row.ciudad.descripcion ?? ''
                                    } : null,
                                    barrio_id: row.id_barrio ?? row.barrio_id ?? '',
                                    barrio: row.barrio ? {
                                        ...row.barrio,
                                        nombre: row.barrio.nombre ?? row.barrio.descripcion ?? ''
                                    } : null,
                                    id_zona: row.id_zona ?? '',
                                    zona: row.zona ?? null,
                                    id_comuna: row.id_comuna ?? '',
                                    comuna: row.comuna ?? null,
                                    id_corregimiento: row.id_corregimiento ?? '',
                                    corregimiento: row.corregimiento ?? null,
                                    id_veredad: row.id_veredad ?? '',
                                    vereda: row.vereda ?? null,
                                    direccion: row.direccion ?? '',
                                    id_estado_civil: row.id_estado_civil ?? row.estadoCivil?.id ?? '',
                                    estado_civil: row.estado_civil ?? row.estadoCivil ?? null,
                                    id_grupo_etnico: row.id_grupo_etnico ?? row.grupoEtnico?.id ?? '',
                                    grupo_etnico: row.grupo_etnico ?? row.grupoEtnico ?? null,
                                    discapacidad_id: row.discapacidad_id ?? row.discapacidad?.id ?? '',
                                    discapacidad: row.discapacidad ?? null,
                                    id_nivel_educativo: row.id_nivel_educativo ?? row.nivelEducativo?.id ?? '',
                                    nivel_educativo: row.nivel_educativo ?? row.nivelEducativo ?? null,
                                    ocupacion_id: row.ocupacion_id ?? row.ocupacion?.id ?? '',
                                    ocupacion: row.ocupacion ?? null,
                                    id_regimen_salud: row.id_regimen_salud ?? row.regimenSalud?.id ?? '',
                                    regimen_salud: row.regimen_salud ?? row.regimenSalud ?? null,
                                    id_nivel_ingresos: row.id_nivel_ingresos ?? row.nivelIngresos?.id ?? '',
                                    nivel_ingresos: row.nivel_ingresos ?? row.nivelIngresos ?? null,
                                    id_situacion_laboral: row.id_situacion_laboral ?? row.situacionLaboral?.id ?? '',
                                    situacion_laboral: row.situacion_laboral ?? row.situacionLaboral ?? null,
                                    id_comunidades_asociacion: row.id_comunidades_asociacion ?? row.comunidad_asociacion?.id ?? row.comunidadAsociacion?.id ?? '',
                                    tipo_comunidad: row.tipo_comunidad ?? row.comunidad_asociacion ?? row.comunidadAsociacion ?? null,
                                    id_pension: row.id_pension ?? row.pension?.id ?? '',
                                    pension: row.pension ?? null,
                                    id_estado_ciudadano: row.id_estado_ciudadano ?? row.estadoCiudadano?.id ?? 1,
                                    estrato: row.estrato ?? '',
                                    observacion: row.observacion ?? row.observaciones ?? '',
                                    estado: (row.estado === false ? false : true),
                                    estado_label: estadoLabel,
                                    estado_color: estadoColor,
                                    validacion_renec_estado: row.validacion_renec_estado,
                                    // Verificar si tiene datos ciudadanos
                                    tiene_datos: row.datos_ciudadanos && row.datos_ciudadanos.length > 0
                                };
                            
                            });
                            
                            this.pagination = paginacion;
                            //console.log('Ciudadanos cargados:', this.ciudadanos.length);
                            this.$nextTick(()=> this.initTooltips());
                        } else {
                            throw new Error(data.message);
                        }
                    } catch (error) {
                        console.error('Error:', error);
                        this.showToast('Error', 'No se pudieron cargar los ciudadanos', 'error');
                    } finally {
                        this.loading = false;
                        this.loadingCiudadanos = false; // Liberar el flag
                    }
                },


                // Asegurar token existente (intenta generarlo vía endpoint interno)
                async ensureToken() {
                    if (this.getToken()) return this.getToken();
                    try {
                        const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                        const resp = await fetch('/api/auth/token', {
                            method: 'POST',
                            headers: {
                                'Accept': 'application/json',
                                ...(csrf ? { 'X-CSRF-TOKEN': csrf } : {})
                            }
                        });
                        if (resp.ok) {
                            const data = await resp.json();
                            if (data.success && data.token) {
                                localStorage.setItem('sanctum_token', data.token);
                                return data.token;
                            }
                        }
                    } catch (e) {
                        console.error('ensureToken error', e);
                    }
                    return null;
                },

                // Cambiar página
                changePage(page) {
                    if (page >= 1 && page <= this.pagination.last_page) {
                        this.loadCiudadanos(page);
                    }
                },

                // Generar números de página para la paginación
                getPageNumbers() {
                    const current = this.pagination.current_page;
                    const last = this.pagination.last_page;
                    const delta = 2;
                    const range = [];
                    
                    for (let i = Math.max(2, current - delta); i <= Math.min(last - 1, current + delta); i++) {
                        range.push(i);
                    }

                    if (current - delta > 2) {
                        range.unshift('...');
                    }
                    if (current + delta < last - 1) {
                        range.push('...');
                    }

                    range.unshift(1);
                    if (last !== 1) {
                        range.push(last);
                    }

                    return range;
                },

                // Abrir modal para crear
            openCreateModal() { this.startCreate(); this.showFormTab(); },

                // Editar ciudadano
                async editCiudadano(ciudadano) {
                    this.errors = {};
                    try {
                        const response = await fetch(`${this.apiUrls.show}/${ciudadano.id}`, { headers: { 'Authorization': 'Bearer ' + this.getToken(), 'Accept':'application/json'} });
                        if (!response.ok) throw new Error('Error al cargar ciudadano');
                        const data = await response.json();
                        if (data.success) {
                            console.log('Datos recibidos del backend:', data.data);
                            console.log('Fecha de nacimiento raw:', data.data.fecha_nacimiento);
                            const norm = this.normalizeCiudadano(data.data);
                            console.log('Datos normalizados:', norm);
                            console.log('Fecha de nacimiento normalizada:', norm.fecha_nacimiento);
                            this.startEdit(norm);
                            await this.loadUbicacionForEdit(norm);
                            // Cambiar a tab formulario
                            const trigger = document.querySelector('[data-bs-target="#tab-form"]');
                            if (trigger) new bootstrap.Tab(trigger).show();
                        } else throw new Error(data.message);
                    } catch(e){
                        console.error(e); this.showToast('Error','No se pudo cargar el ciudadano','error');
                    }
                },
                // Normalizar objeto ciudadano recibido del API (show) a nombres de campos usados en el formulario
                normalizeCiudadano(row){
                    if(!row) return {};
                    // Extraer solo la parte de fecha (YYYY-MM-DD) de diferentes formatos
                    let fechaNac = row.fecha_nacimiento ?? row.fecha_nac ?? '';
                    if (fechaNac) {
                        // Si viene con hora (formato: YYYY-MM-DD HH:MM:SS)
                        if (fechaNac.includes(' ')) {
                            fechaNac = fechaNac.split(' ')[0];
                        }
                        // Si viene en formato ISO (formato: YYYY-MM-DDTHH:MM:SS)
                        else if (fechaNac.includes('T')) {
                            fechaNac = fechaNac.split('T')[0];
                        }
                    }
                    console.log('Fecha procesada en normalizar:', fechaNac);
                    return {
                        id: row.id,
                        tipo_identificacion_id: row.tipo_identificacion_id ?? row.tipoIdentificacion?.id ?? '',
                        identificacion: row.numero_identificacion ?? row.identificacion ?? '',
                        nombre1: row['1er_nombre'] ?? row.nombre1 ?? '',
                        nombre2: row['2do_nombre'] ?? row.nombre2 ?? '',
                        apellido1: row['1er_apellido'] ?? row.apellido1 ?? '',
                        apellido2: row['2do_apellido'] ?? row.apellido2 ?? '',
                        fecha_nacimiento: fechaNac,
                        genero_id: row.genero_id ?? row.genero?.id ?? '',
                        email: row.email ?? '',
                        telefono: row.numero_contacto ?? row.telefono ?? '',
                        pais_id: row.pais_residencia_id ?? row.pais_id ?? '',
                        departamento_id: row.id_departamento ?? row.departamento_id ?? '',
                        ciudad_id: row.id_ciudad_reside ?? row.ciudad_id ?? '',
                        barrio_id: row.id_barrio ?? row.barrio_id ?? '',
                        id_zona: row.id_zona ?? '',
                        id_comuna: row.id_comuna ?? '',
                        id_corregimiento: row.id_corregimiento ?? '',
                        id_veredad: row.id_veredad ?? '',
                        direccion: row.direccion ?? '',
                        id_estado_civil: row.id_estado_civil ?? row.estadoCivil?.id ?? '',
                        id_grupo_etnico: row.id_grupo_etnico ?? row.grupoEtnico?.id ?? '',
                        discapacidad_id: row.discapacidad_id ?? row.discapacidad?.id ?? '',
                        id_nivel_educativo: row.id_nivel_educativo ?? row.nivelEducativo?.id ?? '',
                        ocupacion_id: row.ocupacion_id ?? row.ocupacion?.id ?? '',
                        id_regimen_salud: row.id_regimen_salud ?? row.regimenSalud?.id ?? '',
                        id_nivel_ingresos: row.id_nivel_ingresos ?? row.nivelIngresos?.id ?? '',
                        id_situacion_laboral: row.id_situacion_laboral ?? row.situacionLaboral?.id ?? '',
                        id_comunidades_asociacion: row.id_comunidades_asociacion ?? row.comunidad_asociacion?.id ?? row.comunidadAsociacion?.id ?? '',
                        id_pension: row.id_pension ?? row.pension?.id ?? '',
                        id_estado_ciudadano: row.id_estado_ciudadano ?? row.estadoCiudadano?.id ?? 1,
                        estrato: row.estrato ?? '',
                        observacion: row.observacion ?? row.observaciones ?? '',
                        estado: (row.estado === false ? false : true)
                    };
                },
                // Cargar catálogos dependientes para que los selects tengan las opciones correctas antes de refrescar TomSelect
                async loadUbicacionForEdit(ciud){
                    try {
                        const keysToRefresh = [];
                        if(ciud.pais_id){
                            await this.fetchTo('departamentos', `/api/v1/catalogos/departamentos?pais_id=${ciud.pais_id}`);
                            keysToRefresh.push('departamentos');
                        }
                        if(ciud.departamento_id){
                            await this.fetchTo('ciudades', `/api/v1/catalogos/ciudades?departamento_id=${ciud.departamento_id}`);
                            keysToRefresh.push('ciudades');
                        }
                        if(ciud.ciudad_id){
                            await this.fetchTo('barrios', `/api/v1/catalogos/barrios?ciudad_id=${ciud.ciudad_id}`);
                            await this.fetchTo('corregimientos', `/api/v1/catalogos/corregimientos?ciudad_id=${ciud.ciudad_id}`);
                            keysToRefresh.push('barrios', 'corregimientos');
                        }
                        if(ciud.id_corregimiento){
                            await this.fetchTo('veredas', `/api/v1/catalogos/veredas?corregimiento_id=${ciud.id_corregimiento}`);
                            keysToRefresh.push('veredas');
                        }
                        // Refrescar solo los selects que se cargaron
                        this.$nextTick(()=>this.refreshSelects(keysToRefresh));
                    } catch(e){
                        console.warn('Error cargando ubicación para edición', e);
                    }
                },

                // Guardar ciudadano
                async saveCiudadano() {
                    this.saving = true;
                    this.errors = {};
                    
                    try {
                        const url = this.editMode ? `${this.apiUrls.update}/${this.form.id}` : this.apiUrls.store;
                        const method = this.editMode ? 'PUT' : 'POST';

                        const response = await fetch(url, {
                            method: method,
                            headers: {
                                'Authorization': 'Bearer ' + this.getToken(),
                                'Accept': 'application/json',
                                'Content-Type': 'application/json'
                            },
                            body: JSON.stringify(this.form)
                        });

                        const data = await response.json();

                        if (data.success) {
                            this.showToast('Éxito', data.message, 'success');
                            await this.loadCiudadanos();
                            // Limpiar datos temporales al guardar exitosamente
                            this.clearTemporaryFormData();
                            this.startCreate();
                        } else {
                            if (data.errors) {
                                this.errors = data.errors;
                                // Contar cuántos errores hay
                                const errorCount = Object.keys(data.errors).length;
                                const errorFields = Object.keys(data.errors).join(', ');
                                
                                // Mostrar mensaje con los campos que tienen error
                                this.showToast(
                                    'Errores de Validación', 
                                    `Por favor corrige ${errorCount} campo${errorCount > 1 ? 's' : ''} requerido${errorCount > 1 ? 's' : ''}.`, 
                                    'error'
                                );
                                
                                // Hacer scroll al primer campo con error
                                this.scrollToFirstError();
                            } else {
                                throw new Error(data.message);
                            }
                        }
                    } catch (error) {
                        console.error('Error:', error);
                        this.showToast('Error', 'No se pudo guardar el ciudadano', 'error');
                    } finally {
                        this.saving = false;
                    }
                },

                // Hacer scroll al primer campo con error
                scrollToFirstError() {
                    this.$nextTick(() => {
                        // Buscar el primer elemento con la clase 'is-invalid'
                        const firstError = document.querySelector('.is-invalid');
                        if (firstError) {
                            // Hacer scroll suave al elemento
                            firstError.scrollIntoView({ 
                                behavior: 'smooth', 
                                block: 'center' 
                            });
                            
                            // Opcional: dar foco al elemento si es un input
                            setTimeout(() => {
                                if (firstError.tagName === 'INPUT' || firstError.tagName === 'SELECT' || firstError.tagName === 'TEXTAREA') {
                                    firstError.focus();
                                }
                            }, 500); // Esperar a que termine la animación del scroll
                        }
                    });
                },

                // Cambiar estado del ciudadano
                async toggleEstado(ciudadano) {
                    if (!confirm(`¿Estás seguro de ${ciudadano.estado ? 'desactivar' : 'activar'} este ciudadano?`)) {
                        return;
                    }

                    try {
                        const url = ciudadano.estado 
                            ? `${this.apiUrls.delete}/${ciudadano.id}` 
                            : `${this.apiUrls.index}/${ciudadano.id}/activate`;
                        
                        const method = ciudadano.estado ? 'DELETE' : 'PATCH';

                        const response = await fetch(url, {
                            method: method,
                            headers: {
                                'Authorization': 'Bearer ' + this.getToken(),
                                'Accept': 'application/json'
                            }
                        });

                        const data = await response.json();

                        if (data.success) {
                            this.showToast('Éxito', data.message, 'success');
                            await this.loadCiudadanos();
                        } else {
                            throw new Error(data.message);
                        }
                    } catch (error) {
                        console.error('Error:', error);
                        this.showToast('Error', 'No se pudo cambiar el estado', 'error');
                    }
                },

                // Ver detalles del ciudadano
                viewCiudadano(ciudadano) {
                    // Aquí podrías abrir un modal de solo lectura o navegar a una página de detalles
                    alert(`Detalles de ${ciudadano.nombre1} ${ciudadano.apellido1}\nID: ${ciudadano.identificacion}`);
                },

                // Alternar expansión inline (doble clic o botón ver)
                toggleExpand(ciudadano){
                    this.expandedId = this.expandedId === ciudadano.id ? null : ciudadano.id;
                },

                // Ir a gestión de datos del ciudadano
                irADatosCiudadano(ciudadano) {
                    // Guardar temporalmente la identificación del ciudadano
                    const ciudadanoData = {
                        id: ciudadano.id,
                        identificacion: ciudadano.identificacion,
                        nombre: this.getNombreCompleto(ciudadano)
                    };
                    
                    localStorage.setItem('ciudadano_datos_temp', JSON.stringify(ciudadanoData));
                    
                    // Notificar al componente datosCiudadanoManager que cargue el nuevo ciudadano
                    if (window.datosCiudadanoManagerInstance) {
                        window.datosCiudadanoManagerInstance.actualizarCiudadano(ciudadanoData);
                    }
                    
                    // Cambiar al tab de datos ciudadanos
                    const trigger = document.querySelector('[data-bs-target="#tab-datos-ciudadano"]');
                    if (trigger) {
                        new bootstrap.Tab(trigger).show();
                    } else {
                        // Fallback: mostrar mensaje si el tab aún no existe
                        this.showToast('Información', `Gestión de datos para ${this.getNombreCompleto(ciudadano)} en desarrollo`, 'info');
                    }
                },

                // Abrir modal de detalles completos
                async abrirModalDetalle(ciudadano) {
                    try {
                        console.log('Iniciando abrirModalDetalle con ciudadano:', ciudadano);
                        
                        // Validar que el ciudadano tenga ID
                        if (!ciudadano || !ciudadano.id) {
                            console.error('Error: Ciudadano sin ID válido:', ciudadano);
                            this.showToast('Error', 'No se pudo identificar el ciudadano seleccionado', 'error');
                            return;
                        }
                        
                        // Cargar datos completos del ciudadano
                        const response = await fetch(`${this.apiUrls.show}/${ciudadano.id}`, {
                            headers: {
                                'Authorization': 'Bearer ' + this.getToken(),
                                'Accept': 'application/json'
                            }
                        });
                        
                        if (!response.ok) throw new Error('Error al cargar ciudadano');
                        
                        const data = await response.json();
                        console.log('Respuesta del API:', data);
                        
                        if (data.success && data.data) {
                            const ciudadanoCompleto = this.normalizeCiudadano(data.data);
                            console.log('Ciudadano normalizado:', ciudadanoCompleto);
                            
                            // Validar que la normalización fue exitosa
                            if (!ciudadanoCompleto || !ciudadanoCompleto.id) {
                                console.error('Error: Normalización falló, datos incompletos:', ciudadanoCompleto);
                                this.showToast('Error', 'Los datos del ciudadano están incompletos', 'error');
                                return;
                            }
                            
                            // Inicializar el modal con los datos del ciudadano
                            const modalElement = document.getElementById('detalleModal');
                            if (!modalElement) {
                                console.error('Error: No se encontró el elemento modal detalleModal');
                                this.showToast('Error', 'No se pudo encontrar el modal de detalles', 'error');
                                return;
                            }
                            
                            const modalInstance = modalElement._x_dataStack?.[0];
                            console.log('Instancia del modal encontrada:', !!modalInstance);
                            
                            if (modalInstance && typeof modalInstance.inicializarModal === 'function') {
                                await modalInstance.inicializarModal(ciudadanoCompleto);
                                // Exponer la instancia globalmente para comunicación con otros modales
                                window.detalleModalInstance = modalInstance;
                                
                                // Mostrar el modal
                                const bsModal = new bootstrap.Modal(modalElement);
                                bsModal.show();
                            } else {
                                console.error('Error: No se encontró la instancia del modal o el método inicializarModal');
                                this.showToast('Error', 'El modal no está correctamente inicializado', 'error');
                            }
                        } else {
                            throw new Error(data.message || 'No se recibieron datos del ciudadano');
                        }
                    } catch (error) {
                        console.error('Error en abrirModalDetalle:', error);
                        this.showToast('Error', 'No se pudo cargar el detalle del ciudadano: ' + error.message, 'error');
                    }
                },

                // Limpiar todos los filtros
                clearFilters() {
                    this.search = '';
                    this.filters = {
                        estado: '',
                        tipo_identificacion_id: '',
                        identificacion: '',
                        genero_id: '',
                        id_estado_civil: '',
                        pais_id: '',
                        departamento_id: '',
                        ciudad_id: '',
                        barrio_id: '',
                        id_zona: '',
                        id_comuna: '',
                        id_grupo_etnico: '',
                        id_nivel_educativo: '',
                        id_situacion_laboral: '',
                        id_nivel_ingresos: '',
                        estrato: '',
                        discapacidad_id: '',
                        id_regimen_salud: '',
                        id_pension: ''
                    };
                    // Recargar datos sin filtros
                    if (!this.initializing) {
                        this.loadCiudadanos();
                    }
                },

                // Contar filtros activos
                getActiveFiltersCount() {
                    let count = 0;
                    // Contar búsqueda general
                    if (this.search && this.search.trim() !== '') count++;
                    // Contar filtros específicos
                    Object.values(this.filters).forEach(value => {
                        if (value !== '' && value !== null && value !== undefined) count++;
                    });
                    return count;
                },

                // Resetear formulario
                resetForm() {
                    this.editMode = false;
                    this.errors = {};
                    this.duplicateWarning = null;
                    this.duplicateCiudadano = null;
                    this.form = { id:null, tipo_identificacion_id:'', identificacion:'', nombre1:'', nombre2:'', apellido1:'', apellido2:'', fecha_nacimiento:'', genero_id:'', email:'', telefono:'', pais_id:'', departamento_id:'', ciudad_id:'', barrio_id:'', id_zona:'', id_comuna:'', id_corregimiento:'', id_veredad:'', direccion:'', id_estado_civil:'', id_grupo_etnico:'', discapacidad_id:'', id_nivel_educativo:'', ocupacion_id:'', id_regimen_salud:'', id_nivel_ingresos:'', id_situacion_laboral:'', id_comunidades_asociacion:'', id_pension:'', id_estado_ciudadano:1, estrato:'', observacion:'', estado:true };
                    
                    // Limpiar datos temporales guardados
                    this.clearTemporaryFormData();
                    
                    // Limpiar catálogos dependientes
                    this.catalogos.departamentos = [];
                    this.catalogos.ciudades = [];
                    this.catalogos.barrios = [];
                    this.catalogos.veredas = [];
                    
                    // Refrescar TODOS los selects para limpiar las opciones seleccionadas
                    this.$nextTick(() => {
                        this.refreshSelects();
                        // Reaplicar defaults de ubicación después de limpiar
                        this.prefillDefaultUbicacion();
                    });
                },

                // Verificar si existe un ciudadano con la identificación dada
                async checkCiudadanoDuplicado() {
                    // Solo verificar si tenemos identificación y no estamos en modo edición
                    if (!this.form.identificacion || this.editMode) {
                        this.duplicateWarning = null;
                        this.duplicateCiudadano = null;
                        return;
                    }
                    
                    // Limpiar advertencia anterior
                    this.duplicateWarning = null;
                    this.duplicateCiudadano = null;
                    this.checkingDuplicate = true;
                    
                    try {
                        const response = await fetch(`${this.apiUrls.checkExists}?identificacion=${encodeURIComponent(this.form.identificacion)}`, {
                            headers: {
                                'Authorization': 'Bearer ' + this.getToken(),
                                'Accept': 'application/json'
                            }
                        });
                        
                        if (response.ok) {
                            const data = await response.json();
                            
                            if (data.success && data.exists) {
                                this.duplicateWarning = data.message;
                                this.duplicateCiudadano = data.data;
                                
                                // Mostrar toast de advertencia
                                this.showToast(
                                    'Ciudadano Duplicado', 
                                    `Ya existe un ciudadano registrado con identificación ${this.form.identificacion}. Nombre: ${data.data.nombre1 || ''} ${data.data.apellido1 || ''}`, 
                                    'warning'
                                );
                            }
                        }
                    } catch (error) {
                        console.error('Error verificando duplicado:', error);
                    } finally {
                        this.checkingDuplicate = false;
                    }
                },

                // Guardar datos del formulario temporalmente
                saveTemporaryFormData() {
                    try {
                        const formData = { ...this.form };
                        // Agregar timestamp para saber cuándo se guardó
                        formData._timestamp = Date.now();
                        formData._editMode = this.editMode;
                        localStorage.setItem('ciudadanos_form_temp', JSON.stringify(formData));
                    } catch (e) {
                        console.warn('No se pudo guardar datos temporales:', e);
                    }
                },

                // Cargar datos del formulario guardados temporalmente
                loadTemporaryFormData() {
                    try {
                        const saved = localStorage.getItem('ciudadanos_form_temp');
                        if (!saved) return false;
                        
                        const formData = JSON.parse(saved);
                        const timestamp = formData._timestamp;
                        
                        // Solo restaurar si los datos son recientes (máximo 24 horas)
                        const maxAge = 24 * 60 * 60 * 1000; // 24 horas en milisegundos
                        if (timestamp && (Date.now() - timestamp) > maxAge) {
                            this.clearTemporaryFormData();
                            return false;
                        }
                        
                        // Preguntar al usuario si quiere recuperar los datos
                        if (confirm('Se encontraron datos del formulario guardados temporalmente. ¿Deseas recuperarlos?')) {
                            delete formData._timestamp;
                            this.editMode = formData._editMode || false;
                            delete formData._editMode;
                            
                            this.form = { ...this.form, ...formData };
                            
                            // Cargar catálogos dependientes si hay ubicación
                            this.$nextTick(async () => {
                                await this.loadUbicacionForEdit(this.form);
                                this.refreshSelects();
                            });
                            
                            this.showToast('Datos Recuperados', 'Se han restaurado los datos del formulario', 'success');
                            return true;
                        } else {
                            this.clearTemporaryFormData();
                            return false;
                        }
                    } catch (e) {
                        console.warn('Error al cargar datos temporales:', e);
                        this.clearTemporaryFormData();
                        return false;
                    }
                },

                // Limpiar datos temporales
                clearTemporaryFormData() {
                    localStorage.removeItem('ciudadanos_form_temp');
                },

                // Configurar auto-guardado del formulario
                setupFormAutoSave() {
                    // Observar cambios en el formulario y guardar automáticamente
                    this.$watch('form', () => {
                        if (!this.initializing && (this.editMode || this.hasFormData())) {
                            this.saveTemporaryFormData();
                        }
                    }, { deep: true });
                },

                // Verificar si hay datos significativos en el formulario
                hasFormData() {
                    const significantFields = ['identificacion', 'nombre1', 'apellido1', 'email', 'telefono'];
                    return significantFields.some(field => this.form[field] && this.form[field].trim() !== '');
                },

                // Obtener token de autenticación
                getToken() {
                    return localStorage.getItem('sanctum_token') || '';
                },



                // Verificar si hay token válido
                hasValidToken() {
                    return !!this.getToken();
                },

                // Manejar error de autenticación
                handleAuthError() {
                    this.showToast('Error', 'Token de autenticación no válido. Por favor, inicia sesión nuevamente.', 'error');
                    // Opcional: redirigir al login
                    // window.location.href = '/login';
                },

                // Mostrar toast
                showToast(title, message, type = 'info') {
                    const toast = document.getElementById('toast');
                    const toastTitle = document.getElementById('toast-title');
                    const toastMessage = document.getElementById('toast-message');
                    
                    toastTitle.textContent = title;
                    toastMessage.textContent = message;
                    
                    // Cambiar color según el tipo
                    toast.className = `toast ${type === 'error' ? 'bg-danger text-white' : type === 'success' ? 'bg-success text-white' : ''}`;
                    
                    const bsToast = new bootstrap.Toast(toast);
                    bsToast.show();
                },

                // Inicializar tooltips
                initTooltips() {
                    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
                    tooltipTriggerList.map(function (tooltipTriggerEl) {
                        return new bootstrap.Tooltip(tooltipTriggerEl);
                    });
                },

                // Capitalizar texto (primera letra de cada palabra en mayúscula)
                capitalizeText(text) {
                    if (!text) return '';
                    return text.toLowerCase().split(' ').map(word => {
                        return word.charAt(0).toUpperCase() + word.slice(1);
                    }).join(' ');
                },

                // Obtener nombre completo capitalizado
                getNombreCompleto(c) {
                    const parts = [
                        c.nombre1 || '',
                        c.nombre2 || '',
                        c.apellido1 || '',
                        c.apellido2 || ''
                    ].filter(part => part.trim() !== '');
                    
                    return parts.map(part => this.capitalizeText(part)).join(' ');
                },

                // Exportar ciudadanos en diferentes formatos
                async exportarCiudadanos(format) {
                    this.dropdownExportOpen = false;
                    
                    try {
                        // Construir parámetros
                        const params = new URLSearchParams();
                        params.append('format', format);
                        
                        // Agregar búsqueda
                        if (this.search?.trim()) {
                            params.append('search', this.search.trim());
                        }
                        
                        // Agregar filtros activos
                        Object.keys(this.filters).forEach(key => {
                            if (this.filters[key] !== '' && this.filters[key] !== null && this.filters[key] !== undefined) {
                                params.append(key, this.filters[key]);
                            }
                        });
                        
                        // Obtener token
                        const token = this.getToken();
                        if (!token) {
                            this.showToast('Error', 'No se pudo obtener el token de autenticación', 'error');
                            return;
                        }
                        
                        // Construir URL
                        const url = `/api/v1/ciudadanos/export?${params.toString()}`;
                        
                        // Mostrar indicador de carga
                        this.showToast('Información', `Generando archivo ${format.toUpperCase()}...`, 'info');
                        
                        // Realizar petición
                        const response = await fetch(url, {
                            method: 'GET',
                            headers: {
                                'Authorization': `Bearer ${token}`,
                                'Accept': 'application/octet-stream,application/pdf,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,text/csv'
                            },
                            credentials: 'same-origin'
                        });
                        
                        if (!response.ok) {
                            let errorMsg = 'Error al exportar';
                            try {
                                const errorData = await response.json();
                                errorMsg = errorData.message || errorMsg;
                            } catch (e) {
                                const errorText = await response.text();
                                errorMsg = errorText || errorMsg;
                            }
                            throw new Error(errorMsg);
                        }
                        
                        // Obtener blob
                        const blob = await response.blob();
                        
                        // Determinar nombre de archivo con timestamp
                        const timestamp = new Date().toISOString().slice(0,19).replace(/[-:]/g, '').replace('T', '_');
                        const filename = `ciudadanos_${timestamp}.${format}`;
                        
                        // Descargar archivo
                        if (window.navigator && window.navigator.msSaveOrOpenBlob) {
                            // Para IE/Edge
                            window.navigator.msSaveOrOpenBlob(blob, filename);
                        } else {
                            // Para navegadores modernos
                            const link = document.createElement('a');
                            link.href = window.URL.createObjectURL(blob);
                            link.download = filename;
                            document.body.appendChild(link);
                            link.click();
                            document.body.removeChild(link);
                            window.URL.revokeObjectURL(link.href);
                        }
                        
                        this.showToast('Éxito', `Archivo ${format.toUpperCase()} descargado correctamente`, 'success');
                        
                    } catch (error) {
                        console.error('Error exportando:', error);
                        this.showToast('Error', `No se pudo exportar: ${error.message}`, 'error');
                    }
                },

                // Validar ciudadano con RENEC
                async validarRenec(ciudadano) {
                    if (!confirm(`¿Deseas validar la identidad de ${this.getNombreCompleto(ciudadano)} con RENEC?`)) {
                        return;
                    }

                    try {
                        this.showToast('Validando...', 'Conectando con RENEC, por favor espera.', 'info');
                        
                        const token = this.getToken();
                        const response = await fetch(`/api/v1/validation/ciudadanos/${ciudadano.id}`, {
                            method: 'POST',
                            headers: {
                                'Authorization': `Bearer ${token}`,
                                'Accept': 'application/json',
                                'Content-Type': 'application/json'
                            }
                        });

                        const data = await response.json();

                        if (data.success) {
                            this.showToast('Validación Exitosa', data.message, 'success');
                            // Recargar lista para asegurar datos frescos
                            this.loadCiudadanos(this.currentPage);
                        } else {
                            this.showToast('Error de Validación', data.message || 'No se pudo validar el ciudadano', 'error');
                            // Recargar lista para ver si cambió el estado a rechazado/error
                            this.loadCiudadanos(this.currentPage);
                        }

                    } catch (error) {
                        console.error('Error en validación RENEC:', error);
                        this.showToast('Error', 'Ocurrió un error al conectar con el servicio de validación', 'error');
                    }
                }
            }
        }

        // ========================================
        // COMPONENTE: GESTIÓN DE DATOS CIUDADANO
        // ========================================
        window.datosCiudadanoManager = function() {
            return {
                // Estado
                loading: false,
                ciudadanoSeleccionado: null,
                datosCiudadano: [],
                catalogos: {
                    categorias: [],
                    tipos_datos: [],
                    origenes: [],
                    estados: []
                },
                tiposDatosFiltrados: [],
                opcionesDisponibles: [],
                
                // Form
                formDato: {
                    id: null,
                    id_ciudadano: null,
                    id_categoria_dato: '',
                    id_tipo_dato: '',
                    valor_opcion: '',
                    id_origen_dato: 1, // Manual por defecto
                    file_evidencia: null,
                    id_estado_dato: 1 // Validado por defecto
                },
                
                // URLs API
                apiUrls: {
                    catalogos: '/api/v1/datos-ciudadanos/catalogos',
                    index: '/api/v1/datos-ciudadanos',
                    store: '/api/v1/datos-ciudadanos',
                    update: '/api/v1/datos-ciudadanos',
                    destroy: '/api/v1/datos-ciudadanos',
                    verificar: '/api/v1/datos-ciudadanos'
                },
                
                // Inicialización
                async init() {
                    // Cargar catálogos
                    await this.loadCatalogos();
                    
                    // Verificar si hay ciudadano temporal guardado
                    this.loadCiudadanoTemporal();
                    
                    // Si hay ciudadano seleccionado, cargar sus datos
                    if (this.ciudadanoSeleccionado) {
                        await this.loadDatosCiudadano();
                    }
                    
                    // Exponer instancia globalmente para comunicación entre componentes
                    window.datosCiudadanoManagerInstance = this;
                },
                
                // Cargar catálogos
                async loadCatalogos() {
                    try {
                        const response = await fetch(this.apiUrls.catalogos);
                        const data = await response.json();
                        
                        if (data.success) {
                            this.catalogos = data.data;
                        }
                    } catch (error) {
                        console.error('Error cargando catálogos:', error);
                    }
                },
                
                // Cargar ciudadano temporal
                loadCiudadanoTemporal() {
                    const temp = localStorage.getItem('ciudadano_datos_temp');
                    if (temp) {
                        this.ciudadanoSeleccionado = JSON.parse(temp);
                        this.formDato.id_ciudadano = this.ciudadanoSeleccionado.id;
                    }
                },
                
                // Actualizar ciudadano seleccionado (llamado desde otro componente)
                async actualizarCiudadano(ciudadanoData) {
                    console.log('Actualizando ciudadano:', ciudadanoData);
                    this.ciudadanoSeleccionado = ciudadanoData;
                    this.formDato.id_ciudadano = ciudadanoData.id;
                    
                    // Recargar los datos del nuevo ciudadano
                    await this.loadDatosCiudadano();
                },
                
                // Cuando cambia la categoría, filtrar tipos de datos
                async onCategoriaChange() {
                    console.log('Categoría seleccionada:', this.formDato.id_categoria_dato);
                    
                    // Limpiar tipo de dato y opciones
                    this.formDato.id_tipo_dato = '';
                    this.formDato.valor_opcion = '';
                    this.tiposDatosFiltrados = [];
                    this.opcionesDisponibles = [];
                    
                    if (!this.formDato.id_categoria_dato) return;
                    
                    try {
                        const response = await fetch(`/api/v1/datos-ciudadanos/tipos-por-categoria/${this.formDato.id_categoria_dato}`, {
                            headers: {
                                'Authorization': 'Bearer ' + this.getToken(),
                                'Accept': 'application/json'
                            }
                        });
                        const data = await response.json();
                        
                        if (data.success) {
                            this.tiposDatosFiltrados = data.data;
                            console.log('Tipos filtrados:', this.tiposDatosFiltrados);
                        }
                    } catch (error) {
                        console.error('Error cargando tipos por categoría:', error);
                    }
                },
                
                // Cuando cambia el tipo de dato, cargar opciones si existen
                async onTipoDatoChange() {
                    console.log('Tipo dato seleccionado:', this.formDato.id_tipo_dato);
                    
                    // Limpiar opciones
                    this.formDato.valor_opcion = '';
                    this.opcionesDisponibles = [];
                    
                    if (!this.formDato.id_tipo_dato) return;
                    
                    try {
                        const response = await fetch(`/api/v1/datos-ciudadanos/opciones/${this.formDato.id_tipo_dato}`, {
                            headers: {
                                'Authorization': 'Bearer ' + this.getToken(),
                                'Accept': 'application/json'
                            }
                        });
                        const data = await response.json();
                        
                        console.log('Respuesta de opciones:', data);
                        
                        if (data.success) {
                            if (data.data.length > 0) {
                                this.opcionesDisponibles = data.data;
                                console.log('Opciones disponibles:', this.opcionesDisponibles);
                                console.log('Primera opción:', this.opcionesDisponibles[0]);
                            } else {
                                console.log('Este tipo de dato NO tiene opciones predefinidas');
                            }
                        }
                    } catch (error) {
                        console.error('Error cargando opciones:', error);
                    }
                },
                
                // Cargar datos del ciudadano
                async loadDatosCiudadano() {
                    if (!this.ciudadanoSeleccionado) return;
                    
                    this.loading = true;
                    try {
                        const token = localStorage.getItem('sanctum_token');
                        const response = await fetch(
                            `${this.apiUrls.index}/${this.ciudadanoSeleccionado.id}`,
                            {
                                headers: {
                                    'Authorization': `Bearer ${token}`,
                                    'Accept': 'application/json'
                                }
                            }
                        );
                        
                        const data = await response.json();
                        
                        if (data.success) {
                            this.datosCiudadano = data.data;
                        }
                    } catch (error) {
                        console.error('Error cargando datos ciudadano:', error);
                    } finally {
                        this.loading = false;
                    }
                },
                
                // Obtener token
                getToken() {
                    return localStorage.getItem('sanctum_token') || '';
                },
                
                // Guardar nuevo dato
                async guardarDato() {
                    if (!this.formDato.id_categoria_dato || !this.formDato.id_tipo_dato) {
                        alert('Por favor completa los campos obligatorios');
                        return;
                    }
                    
                    this.loading = true;
                    try {
                        const token = this.getToken();
                        const response = await fetch(this.apiUrls.store, {
                            method: 'POST',
                            headers: {
                                'Authorization': `Bearer ${token}`,
                                'Accept': 'application/json',
                                'Content-Type': 'application/json'
                            },
                            body: JSON.stringify(this.formDato)
                        });
                        
                        const data = await response.json();
                        
                        if (data.success) {
                            // Mostrar mensaje de éxito usando la función global
                            if (window.ciudadanosManagerInstance) {
                                window.ciudadanosManagerInstance.showToast('Éxito', data.message, 'success');
                            }
                            
                            // Resetear formulario
                            this.resetFormDato();
                            
                            // Recargar lista
                            await this.loadDatosCiudadano();
                        } else {
                            throw new Error(data.message || 'Error al guardar');
                        }
                    } catch (error) {
                        console.error('Error guardando dato:', error);
                        if (window.ciudadanosManagerInstance) {
                            window.ciudadanosManagerInstance.showToast('Error', error.message, 'error');
                        }
                    } finally {
                        this.loading = false;
                    }
                },
                
                // Eliminar dato
                async eliminarDato(idDato) {
                    if (!confirm('¿Estás seguro de eliminar este dato?')) return;
                    
                    this.loading = true;
                    try {
                        const token = this.getToken();
                        const response = await fetch(`${this.apiUrls.destroy}/${idDato}`, {
                            method: 'DELETE',
                            headers: {
                                'Authorization': `Bearer ${token}`,
                                'Accept': 'application/json'
                            }
                        });
                        
                        const data = await response.json();
                        
                        if (data.success) {
                            if (window.ciudadanosManagerInstance) {
                                window.ciudadanosManagerInstance.showToast('Éxito', data.message, 'success');
                            }
                            await this.loadDatosCiudadano();
                        } else {
                            throw new Error(data.message || 'Error al eliminar');
                        }
                    } catch (error) {
                        console.error('Error eliminando dato:', error);
                        if (window.ciudadanosManagerInstance) {
                            window.ciudadanosManagerInstance.showToast('Error', error.message, 'error');
                        }
                    } finally {
                        this.loading = false;
                    }
                },
                
                // Resetear formulario
                resetFormDato() {
                    this.formDato = {
                        id: null,
                        id_ciudadano: this.ciudadanoSeleccionado?.id,
                        id_categoria_dato: '',
                        id_tipo_dato: '',
                        valor_opcion: '',
                        id_origen_dato: 1,
                        file_evidencia: null,
                        id_estado_dato: 2
                    };
                    this.tiposDatosFiltrados = [];
                    this.opcionesDisponibles = [];
                }
            }
        }

        // Inicializar tooltips cuando se cargue el DOM
        document.addEventListener('DOMContentLoaded', function() {
            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
            // Persistencia de tabs con patrón solicitado
            const stored = localStorage.getItem('ciudadanosTabActiva') || '#tab-lista';
            const $targetLink = document.querySelector(`.nav-tabs button[data-bs-target='${stored}']`);
            if ($targetLink) {
                new bootstrap.Tab($targetLink).show();
            }
            
            // Event listeners para animaciones tipo macOS
            document.querySelectorAll('.nav-tabs button[data-bs-toggle="tab"]').forEach(btn => {
                // Evento ANTES de mostrar el tab
                btn.addEventListener('show.bs.tab', (e) => {
                    const targetId = e.target.getAttribute('data-bs-target');
                    
                    if (targetId === '#tab-form') {
                        // Preparar las secciones para la animación
                        const sections = document.querySelectorAll('#tab-form .ciud-section-card');
                        sections.forEach(section => {
                            section.classList.remove('animate-active');
                            section.classList.add('animate-prepare');
                            // Limpiar cualquier animación previa
                            section.style.animation = 'none';
                        });
                    }
                });
                
                // Evento DESPUÉS de mostrar el tab
                btn.addEventListener('shown.bs.tab', (e) => {
                    const tgt = e.target.getAttribute('data-bs-target');
                    if (tgt) localStorage.setItem('ciudadanosTabActiva', tgt);
                    
                    // Efecto especial para el tab de formulario
                    if (tgt === '#tab-form') {
                        // Pequeño delay para asegurar que el tab esté visible
                        setTimeout(() => {
                            const sections = document.querySelectorAll('#tab-form .ciud-section-card');
                            sections.forEach((section, index) => {
                                // Remover estado de preparación y activar animación
                                section.classList.remove('animate-prepare');
                                section.classList.add('animate-active');
                                
                                // Configurar animación específica
                                section.style.animation = `slideInUp 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94) forwards`;
                                section.style.animationDelay = `${(index + 1) * 0.1}s`;
                            });
                            
                            // Limpiar las clases después de la animación
                            setTimeout(() => {
                                sections.forEach(section => {
                                    section.classList.remove('animate-active');
                                    section.style.animation = '';
                                    section.style.animationDelay = '';
                                });
                            }, 1200); // Tiempo total de todas las animaciones
                        }, 50);
                    }
                });
            });
        });
    </script>
@endpush