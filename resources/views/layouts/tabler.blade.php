<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title','Panel de Administración')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Favicons -->
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/favicon.svg') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
    <meta name="theme-color" content="#2fb344">

    <link href="https://unpkg.com/@tabler/core@latest/dist/css/tabler.min.css" rel="stylesheet"/>
    <link href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css" rel="stylesheet">
    <!-- Font Awesome para iconos adicionales -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <!-- Alpine.js Plugins (DEBEN cargarse ANTES del core) -->
    <script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/collapse@3.x.x/dist/cdn.min.js"></script>
    
    <!-- Alpine.js Core (DEBE cargarse DESPUÉS de los plugins) -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <!-- Tom Select (reemplaza Select2) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap5.min.css" />

    <style>
        /* ===== VARIABLES Y RESET ===== */
        :root { 
            --nav-h: 64px;
            --primary-color: #206bc4;
            --primary-hover: #1a5aa0;
            --danger-color: #d63939;
            --border-radius: 8px;
            --shadow-sm: 0 2px 8px rgba(0,0,0,.08);
            --shadow-md: 0 4px 16px rgba(0,0,0,.12);
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        /* ===== NAVBAR MEJORADO ===== */
        .navbar {
            min-height: var(--nav-h);
            background: #fff;
            box-shadow: var(--shadow-sm);
            padding: 0.5rem 0;
        }
        
        .navbar-brand-text {
            font-size: 1.25rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary-color), #4299e1);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        /* ===== MENÚ RESPONSIVE MODERNO ===== */
        .navbar-nav {
            gap: 0.25rem;
        }
        
        .nav-link {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            border-radius: var(--border-radius);
            transition: var(--transition);
            color: #374151;
            font-weight: 500;
            position: relative;
        }
        
        .nav-link:hover {
            background: rgba(32, 107, 196, 0.08);
            color: var(--primary-color);
        }
        
        .nav-link.active {
            background: transparent; /* Sin fondo */
            color: var(--primary-color) !important; /* Solo color de texto */
            font-weight: 600;
        }
        
        .nav-link-icon {
            font-size: 1.25rem;
            line-height: 1;
        }
        
        /* ===== DROPDOWN ESTILO MODERNO ===== */
        /* Dropdown menu items */
        .dropdown-menu {
            min-width: 220px;
            border: 1px solid rgba(0, 0, 0, 0.1);
            box-shadow: var(--shadow-md);
            border-radius: var(--border-radius);
            padding: 0.5rem 0;
            margin-top: 0.125rem !important;
            margin-bottom: 0 !important;
            top: 100% !important;
            bottom: auto !important;
            animation: slideDown 0.15s ease-out;
            background: #fff;
            z-index: 1050;
        }
        
        .dropdown-menu[data-bs-popper] {
            top: 100% !important;
            bottom: auto !important;
            transform: translate(0px, 0px) !important;
        }
        
        /* Crear puente invisible entre el botón y el menú */
        .dropdown::before {
            content: '';
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            height: 8px;
            background: transparent;
            z-index: 1049;
        }
        
        .dropdown-item {
            padding: 0.65rem 1.25rem;
            color: var(--text-color);
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-size: 0.925rem;
        }
        
        .dropdown-item:hover {
            background-color: var(--hover-bg);
            color: var(--primary-color);
            padding-left: 1.5rem;
        }
        
        .dropdown-item.active {
            background-color: rgba(32, 107, 196, 0.08);
            color: var(--primary-color);
            font-weight: 500;
        }
        
        .dropdown-item i {
            font-size: 1.1rem;
            width: 1.25rem;
            text-align: center;
            opacity: 0.85;
            flex-shrink: 0;
        }
        
        .dropdown-item span {
            flex: 1;
        }
        
        .dropdown-divider {
            margin: 0.5rem 0;
            border-color: var(--border-color);
        }        /* ===== AVATAR Y PERFIL ===== */
        .user-menu .avatar {
            width: 40px;
            height: 40px;
            border: 2px solid var(--primary-color);
            transition: var(--transition);
        }
        
        .user-menu:hover .avatar {
            transform: scale(1.05);
            box-shadow: 0 0 0 4px rgba(32, 107, 196, 0.1);
        }
        
        /* Asegurar que el dropdown del usuario abra hacia abajo */
        .user-menu .dropdown-menu {
            right: 0;
            left: auto;
            top: 100% !important;
            bottom: auto !important;
            margin-top: 0.25rem !important;
        }
        
        /* Mejorar el comportamiento del menú de usuario */
        .user-menu:hover .dropdown-menu {
            display: block;
        }
        
        /* ===== MOBILE MENU ===== */
        @media (max-width: 991.98px) {
            .navbar-collapse {
                max-height: calc(100vh - 64px);
                overflow-y: auto;
                padding: 1rem 0;
            }
            
            .navbar-nav {
                gap: 0.5rem;
            }
            
            .dropdown-menu {
                position: static !important;
                transform: none !important;
                box-shadow: none;
                border: none;
                margin-top: 0.5rem;
                padding-left: 1.5rem;
                background: rgba(32, 107, 196, 0.05);
                border-radius: 8px;
                display: none; /* Oculto por defecto */
            }
            
            .dropdown-menu.show {
                display: block !important; /* Mostrar cuando tiene clase show */
                animation: slideDown 0.2s ease-out;
            }
            
            .nav-link {
                padding: 0.75rem 1rem;
            }
            
            .dropdown-toggle::after {
                transition: transform 0.3s ease;
            }
            
            .dropdown-toggle[aria-expanded="true"]::after {
                transform: rotate(180deg);
            }
            
            .btn-close {
                position: absolute;
                right: 1rem;
                top: 1rem;
                z-index: 1051;
            }
        }
        
        /* ===== DESKTOP ENHANCEMENTS ===== */
        @media (min-width: 992px) {
            .navbar-nav {
                flex-direction: row;
            }
            
            /* Mejorar el área de hover para que no se cierre al mover el mouse */
            .navbar-nav .dropdown {
                position: relative;
            }
            
            .navbar-nav .dropdown:hover > .dropdown-menu {
                display: block;
                opacity: 1;
            }
            
            /* Mantener el menú abierto cuando el mouse está sobre él */
            .navbar-nav .dropdown-menu:hover {
                display: block;
            }
            
            .dropdown-menu {
                animation: slideDown 0.15s ease-out;
                position: absolute;
                top: calc(100% + 2px);
                left: 0;
            }
            
            /* Asegurar que los dropdowns siempre abran hacia abajo */
            .navbar-nav .dropdown-menu {
                top: calc(100% + 2px);
                bottom: auto;
                transform: none;
            }
            
            /* Delay para cerrar el menú - da tiempo de mover el mouse */
            .navbar-nav .dropdown {
                transition: all 0.1s ease;
            }
        }
        
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-8px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* ===== BOTÓN LOGOUT ===== */
        .btn-logout {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--danger-color);
            transition: var(--transition);
        }
        
        .btn-logout:hover {
            color: #fff;
            background: var(--danger-color);
            transform: translateY(-2px);
        }
        
        /* ===== PROFILE STYLES ===== */
        .profile-card-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .profile-avatar-lg {
            width: 112px;
            height: 112px;
            border-radius: 50%;
            border: 4px solid #fff;
            box-shadow: 0 8px 32px rgba(0,0,0,.18);
            object-fit: cover;
            margin-top: -64px;
            background: #4478df;
        }
        
        .profile-badge {
            font-size: 0.78rem;
            padding: 5px 16px;
            border-radius: 9999px;
            font-weight: 500;
            letter-spacing: 0.05em;
        }
        
        /* ===== UTILITIES ===== */
        .content-wrapper-full {
            width: 100%;
            max-width: 100%;
        }

        /* ========================================
           ESTILOS PARA WIDGETS DE ACCESIBILIDAD GLOBAL
           ======================================== */
        
        /* Botón flotante de accesibilidad */
        .accessibility-toggle {
            position: fixed;
            bottom: 20px;
            right: 20px;
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 20px rgba(102, 126, 234, 0.4);
            cursor: pointer;
            z-index: 9998;
            transition: all 0.3s ease;
            border: 3px solid white;
        }

        .accessibility-toggle:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 30px rgba(102, 126, 234, 0.6);
        }

        .accessibility-toggle i {
            color: white;
            font-size: 1.8rem;
            animation: pulse-accessibility 2s infinite;
        }

        @keyframes pulse-accessibility {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }

        /* Panel de accesibilidad */
        .accessibility-panel {
            position: fixed;
            bottom: 90px;
            right: 20px;
            width: 350px;
            max-width: calc(100vw - 40px);
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            z-index: 9999;
            overflow: hidden;
            transform: translateY(20px);
            opacity: 0;
            pointer-events: none;
            transition: all 0.3s ease;
        }

        .accessibility-panel.show {
            transform: translateY(0);
            opacity: 1;
            pointer-events: auto;
        }

        .accessibility-panel-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 1.25rem;
            font-weight: 600;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .accessibility-panel-header i {
            margin-right: 0.5rem;
        }

        .accessibility-panel-body {
            padding: 1.5rem;
            max-height: 70vh;
            overflow-y: auto;
        }

        /* Control individual */
        .accessibility-control {
            margin-bottom: 1.5rem;
            padding-bottom: 1.5rem;
            border-bottom: 1px solid #e9ecef;
        }

        .accessibility-control:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }

        .accessibility-control-label {
            font-weight: 600;
            color: #344767;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            font-size: 0.95rem;
        }

        .accessibility-control-label i {
            margin-right: 0.5rem;
            color: #667eea;
            font-size: 1.2rem;
        }

        .accessibility-control-description {
            font-size: 0.85rem;
            color: #6c757d;
            margin-bottom: 0.75rem;
        }

        .accessibility-control-actions {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        /* Botones de control */
        .accessibility-btn {
            flex: 1;
            padding: 0.5rem 1rem;
            border: 2px solid #667eea;
            background: white;
            color: #667eea;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .accessibility-btn:hover {
            background: #667eea;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
        }

        .accessibility-btn.active {
            background: #667eea;
            color: white;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.2);
        }

        .accessibility-btn:focus {
            outline: 3px solid #667eea;
            outline-offset: 2px;
        }

        /* Toggle switch */
        .accessibility-toggle-switch {
            position: relative;
            display: inline-block;
            width: 60px;
            height: 30px;
        }

        .accessibility-toggle-switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .accessibility-slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #ccc;
            transition: 0.3s;
            border-radius: 30px;
        }

        .accessibility-slider:before {
            position: absolute;
            content: "";
            height: 22px;
            width: 22px;
            left: 4px;
            bottom: 4px;
            background-color: white;
            transition: 0.3s;
            border-radius: 50%;
        }

        .accessibility-toggle-switch input:checked + .accessibility-slider {
            background-color: #667eea;
        }

        .accessibility-toggle-switch input:checked + .accessibility-slider:before {
            transform: translateX(30px);
        }

        .accessibility-toggle-switch input:focus + .accessibility-slider {
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.3);
        }

        /* Controles de zoom con números */
        .zoom-controls {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .zoom-display {
            min-width: 60px;
            text-align: center;
            font-weight: 600;
            color: #667eea;
            font-size: 1.1rem;
        }

        /* Estado de alto contraste */
        body.high-contrast {
            background-color: #000 !important;
            color: #fff !important;
        }

        body.high-contrast * {
            background-color: #000 !important;
            color: #fff !important;
            border-color: #fff !important;
        }

        body.high-contrast .table thead th {
            background-color: #fff !important;
            color: #000 !important;
        }

        body.high-contrast .btn,
        body.high-contrast .badge {
            background-color: #fff !important;
            color: #000 !important;
            border: 2px solid #fff !important;
        }

        body.high-contrast a {
            color: #ffff00 !important;
            text-decoration: underline !important;
        }

        body.high-contrast .modal-content,
        body.high-contrast .card {
            background-color: #000 !important;
            border: 2px solid #fff !important;
        }

        /* Indicador de atajos de teclado */
        .keyboard-shortcuts-indicator {
            position: fixed;
            top: 10px;
            right: 10px;
            background: rgba(0, 0, 0, 0.8);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            font-size: 0.85rem;
            z-index: 9997;
            display: none;
            animation: fadeIn 0.3s ease;
        }

        .keyboard-shortcuts-indicator.show {
            display: block;
        }

        /* Indicador de voz */
        .voice-indicator {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: rgba(102, 126, 234, 0.95);
            color: white;
            padding: 2rem;
            border-radius: 15px;
            font-size: 1.2rem;
            z-index: 10000;
            display: none;
            text-align: center;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
        }

        .voice-indicator.show {
            display: block;
            animation: pulse 1s infinite;
        }

        .voice-indicator i {
            font-size: 3rem;
            margin-bottom: 1rem;
            display: block;
        }

        /* Modal de atajos de teclado */
        .shortcuts-modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            z-index: 10001;
            display: none;
            align-items: center;
            justify-content: center;
        }

        .shortcuts-modal.show {
            display: flex;
        }

        .shortcuts-modal-content {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            max-width: 600px;
            max-height: 80vh;
            overflow-y: auto;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.4);
        }

        .shortcuts-list {
            list-style: none;
            padding: 0;
            margin: 1rem 0;
        }

        .shortcuts-list li {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.75rem;
            border-bottom: 1px solid #e9ecef;
        }

        .shortcuts-list li:last-child {
            border-bottom: none;
        }

        .shortcut-key {
            background: #667eea;
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 5px;
            font-family: monospace;
            font-weight: 600;
        }

        /* Responsive */
        @media (max-width: 576px) {
            .accessibility-panel {
                width: calc(100vw - 40px);
                bottom: 80px;
            }

            .accessibility-toggle {
                width: 50px;
                height: 50px;
                bottom: 15px;
                right: 15px;
            }

            .accessibility-toggle i {
                font-size: 1.5rem;
            }

            .accessibility-btn {
                font-size: 0.85rem;
                padding: 0.4rem 0.8rem;
            }
        }

        /* Animación de fadeIn */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Estilos para lectura en voz alta */
        .read-aloud-highlight {
            background-color: #ffff00 !important;
            color: #000 !important;
            padding: 2px 4px;
            border-radius: 3px;
            transition: all 0.3s ease;
        }

        /* Badge de estado activo */
        .accessibility-status-badge {
            display: inline-block;
            background: #28a745;
            color: white;
            padding: 0.25rem 0.5rem;
            border-radius: 5px;
            font-size: 0.75rem;
            font-weight: 600;
            margin-left: 0.5rem;
        }
    </style>
    
    @stack('styles')
</head>
@yield('scripts')
<body>
<div class="page">
    <header class="navbar navbar-expand-md d-print-none">
        <div class="container-xl">
            <a class="navbar-brand" href="/">
                <span class="navbar-brand-text">{{ env('APP_NAME') }}</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar-menu"
                    aria-controls="navbar-menu" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbar-menu">
                <!-- Botón de cierre solo visible en móvil -->
                <button type="button" class="btn-close d-lg-none" aria-label="Cerrar menú" id="btn-close-navbar-menu"></button>
                
                <!-- Menú principal dinámico (Server-Side Rendered) -->
                <ul id="topMenus" class="navbar-nav flex-grow-1">
                    @if(isset($topMenuItems))
                        @foreach($topMenuItems as $item)
                            @php
                                $hasChildren = isset($item['children']) && count($item['children']) > 0;
                                $isActive = false;
                                if (isset($item['route']) && Route::has($item['route'])) {
                                    $isActive = request()->routeIs($item['route']);
                                }
                                // Check children active state
                                if ($hasChildren) {
                                    foreach ($item['children'] as $child) {
                                        if (isset($child['route']) && Route::has($child['route']) && request()->routeIs($child['route'])) {
                                            $isActive = true;
                                            break;
                                        }
                                    }
                                }
                            @endphp

                            @if($hasChildren)
                                <li class="nav-item dropdown {{ $isActive ? 'active' : '' }}">
                                    <a class="nav-link dropdown-toggle" href="#navbar-extra" data-bs-toggle="dropdown" data-bs-auto-close="outside" role="button" aria-expanded="false">
                                        @if(isset($item['icon']))
                                            <span class="nav-link-icon d-md-none d-lg-inline-block">
                                                <i class="{{ $item['icon'] }}"></i>
                                            </span>
                                        @endif
                                        <span class="nav-link-title">
                                            {{ $item['label'] }}
                                        </span>
                                    </a>
                                    <div class="dropdown-menu">
                                        @foreach($item['children'] as $child)
                                            @php
                                                $childUrl = '#';
                                                if (isset($child['route'])) {
                                                    if ($child['route'] === 'accesibilidad') {
                                                        $childUrl = 'javascript:accessibilityManager.togglePanel()';
                                                    } elseif (Route::has($child['route'])) {
                                                        $childUrl = route($child['route']);
                                                    } else {
                                                        // Fallback for raw paths if needed, or keep #
                                                        $childUrl = url($child['route']);
                                                    }
                                                }
                                                $isChildActive = isset($child['route']) && Route::has($child['route']) && request()->routeIs($child['route']);
                                            @endphp
                                            <a class="dropdown-item {{ $isChildActive ? 'active' : '' }}" href="{{ $childUrl }}">
                                                @if(isset($child['icon']))
                                                    <i class="{{ $child['icon'] }} me-2"></i>
                                                @endif
                                                {{ $child['label'] }}
                                            </a>
                                        @endforeach
                                    </div>
                                </li>
                            @else
                                <li class="nav-item {{ $isActive ? 'active' : '' }}">
                                    <a class="nav-link" href="{{ isset($item['route']) && Route::has($item['route']) ? route($item['route']) : '#' }}">
                                        @if(isset($item['icon']))
                                            <span class="nav-link-icon d-md-none d-lg-inline-block">
                                                <i class="{{ $item['icon'] }}"></i>
                                            </span>
                                        @endif
                                        <span class="nav-link-title">
                                            {{ $item['label'] }}
                                        </span>
                                    </a>
                                </li>
                            @endif
                        @endforeach
                    @endif
                </ul>
            </div>
            {{-- ---------------------------------------------------- --}}
            <div class="navbar-nav flex-row order-md-last">
                <div class="nav-item dropdown user-menu">
                    <a href="#" class="nav-link d-flex lh-1 text-reset p-0" data-bs-toggle="dropdown" aria-expanded="false">
                        @php
                            $user = Auth::user();
                            $defaultAvatar = 'https://api.dicebear.com/8.x/initials/svg?seed=' . urlencode($user ? $user->name : 'Invitado');
                            
                            if ($user && $user->avatar) {
                                if (str_starts_with($user->avatar, 'http://') || str_starts_with($user->avatar, 'https://')) {
                                    $avatarUrl = $user->avatar;
                                } else {
                                    $avatarPath = str_replace('/storage/', '', $user->avatar);
                                    if (Storage::disk('public')->exists($avatarPath)) {
                                        $avatarUrl = asset($user->avatar);
                                    } else {
                                        $avatarUrl = $defaultAvatar;
                                    }
                                }
                            } else {
                                $avatarUrl = $defaultAvatar;
                            }
                            
                            $roles = $user ? $user->getRoleNames()->implode(', ') : 'Invitado';
                        @endphp
                        <span class="avatar avatar-sm" style="background-image: url('{{ $avatarUrl }}')"></span>
                        <div class="d-none d-xl-block ps-2">
                            <div id="user-name" class="fw-semibold">{{ $user ? $user->name : 'Usuario' }}</div>
                            <div id="user-email" class="mt-1 small text-muted">{{ $roles }}</div>
                        </div>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end">
                        <a class="dropdown-item" href="#" onclick="abrirModalPerfil(event)">
                            <i class="ti ti-user me-2"></i>
                            Mi Perfil
                        </a>
                      {{--   <a class="dropdown-item" href="#">
                            <i class="ti ti-settings me-2"></i>
                            Configuración
                        </a> --}}
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item text-danger" href="#" onclick="event.preventDefault(); cerrarSesion();">
                            <i class="ti ti-logout me-2"></i>
                            Cerrar Sesión
                        </a>
                    </div>
                </div>
            </div>
            {{-- ---------------------------------------------------- --}}
        </div>
    </header>
    
    <main class="page-wrapper">
        <!-- Contenido a ancho completo -->
        <div class="content-wrapper-full mt-3 px-3 px-md-4">
            @yield('content')
        </div>
    </main>
    <div class="modal fade" id="modalPerfil" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width:430px;">
            <div class="modal-content border-0 shadow-lg" id="perfilModalContent"></div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/@tabler/core@latest/dist/js/tabler.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>


<script>


    // Estilos adicionales para Tom Select + form-floating
    const tomSelectStyle = document.createElement('style');
    tomSelectStyle.textContent = `
    /* Altura y adaptación a form-floating */
    .form-floating > .ts-wrapper{height:3.5rem;}
    .form-floating .ts-wrapper.single .ts-control{height:100%;padding-top:1.55rem;padding-left:.75rem;background:transparent;}
    .form-floating .ts-wrapper.multi .ts-control{min-height:3.5rem;padding-top:1.2rem;}
    .form-floating .ts-wrapper.single.input-active .ts-control{padding-top:1.2rem;}
    .form-floating .ts-wrapper .ts-control{border:1px solid var(--tblr-border-color);box-shadow:none;}
    .form-floating .ts-wrapper.focus .ts-control{border-color:#2fb344;box-shadow:0 0 0 .15rem rgba(47,179,68,.25);} 
    .form-floating label{z-index:10;}

    /* Z-index elevado para que el dropdown aparezca sobre otros componentes */
    .ts-wrapper{position:relative;}
    .ts-dropdown{z-index:3100 !important; box-shadow:0 .5rem 1rem rgba(0,0,0,.15); background:#ffffffee; backdrop-filter: blur(2px);}
    .ts-dropdown .option{position:relative;padding:.45rem .75rem;line-height:1.2;font-size:.86rem;display:flex;align-items:center;gap:.35rem;}
    .ts-dropdown .option:hover{background:#f1f5f9;color:#111;}
    .ts-dropdown .option.active{background:#2fb344; color:#fff;}
    .ts-dropdown .option:not(.active){color:#222;}
    .ts-dropdown .no-results, .ts-dropdown .create{padding:.55rem .75rem;font-size:.75rem;}
    .ts-dropdown .create{background:#f8fff9;border-top:1px solid #dcf5e3;}
    .ts-dropdown .ts-dropdown-content{max-height:280px;}
    .ts-wrapper.multi .ts-control .item{background:#2fb344;color:#fff;border:0;padding:.25rem .5rem;font-size:.7rem;border-radius:3px;}
    .ts-wrapper.multi .ts-control .item .remove{color:#fff;}
    .ts-wrapper.single.has-items .ts-control{color:#111;}
    .dark-mode .ts-dropdown{background:#1f2429ee;color:#e5e5e5;}
    .dark-mode .ts-dropdown .option{color:#e5e5e5;}
    .dark-mode .ts-dropdown .option:hover{background:#2a3036;color:#fff;}
    .dark-mode .ts-dropdown .option.active{background:#2fb344;color:#fff;}
    .dark-mode .ts-wrapper .ts-control{background:#1f2429;color:#e5e5e5;border-color:#3a424a;}
    .dark-mode .ts-wrapper.focus .ts-control{border-color:#2fb344;}

    /* Asegurar que contenedores no recorten el dropdown */
    .card, .card-body, .tab-content, .tab-pane{overflow:visible !important;}

    /* Estética adicional */
    .ts-dropdown .create{color:#2fb344;}
    .ts-wrapper.plugin-clear_button .clear-button{color:#888;padding-right:.35rem;}
    `;
    document.head.appendChild(tomSelectStyle);
    // Forzar ancho completo eliminando restricciones de containers estándar
    const fullWidthStyle = document.createElement('style');
    fullWidthStyle.textContent = `
        .content-wrapper-full{width:100%;max-width:100%;}
        /* Si alguna vista aún incluye accidentalmente .container-xl dentro de content, lo forzamos a ancho completo allí */
        .content-wrapper-full .container-xl{max-width:100%!important;width:100%!important;padding-left:0!important;padding-right:0!important;}
    `;
    document.head.appendChild(fullWidthStyle);

    // Prevenir navegación hacia atrás después del logout
    window.addEventListener('load', function() {
        if (performance.navigation.type === 2) { // 2 = navegación hacia atrás
            if (!getToken()) {
                window.location.href = '{{ route("login") }}';
            }
        }
    });

    // Cerrar menú móvil al hacer clic en la X
    $(document).on('click', '#btn-close-navbar-menu', function(){
        $('.navbar-collapse').collapse('hide');
    });   

    function getToken() {return localStorage.getItem('sanctum_token'); }
    
    // Función mejorada para cerrar sesión
    function cerrarSesion() {
        Swal.fire({
            title: '¿Cerrar sesión?',
            text: 'Se cerrará completamente tu sesión en el sistema',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Sí, cerrar sesión',
            cancelButtonText: 'Cancelar',
            confirmButtonColor: '#d33'
        }).then((result) => {
            if (result.isConfirmed) {
                // Limpiar almacenamiento local y sesión
                localStorage.clear();
                sessionStorage.clear();

                // Limpiar todas las cookies
                document.cookie.split(';').forEach(cookie => {
                    const name = cookie.split('=')[0].trim();
                    document.cookie = `${name}=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;`;
                });

                // Limpiar token de Sanctum si existe
                if (getToken()) {
                    // Hacer una llamada a la API para invalidar el token
                    $.ajax({
                        url: '{{ config("app.api_url") }}/logout',
                        method: 'POST',
                        headers: { 'Authorization': 'Bearer ' + getToken() },
                        complete: function() {
                            // Continuar con el proceso de logout independientemente de la respuesta
                            finalizarLogout();
                        }
                    });
                } else {
                    finalizarLogout();
                }
            }
        });
    }

    function finalizarLogout() {
        // Crear y enviar formulario de logout
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '{{ route("logout") }}';
        
        // Agregar token CSRF
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = '{{ csrf_token() }}';
        form.appendChild(csrfToken);
        
        // Enviar formulario
        document.body.appendChild(form);
        form.submit();
    }
    
    


     // Mostrar avatar del usuario en el menú superior
      let user = JSON.parse(localStorage.getItem('user'));
      if(user && user.name){
          // Puedes usar una imagen o iniciales
          let avatarUrl = user.avatar || 'https://api.dicebear.com/8.x/initials/svg?seed=' + encodeURIComponent(user.name);
          let defaultAvatar = 'https://api.dicebear.com/8.x/initials/svg?seed=' + encodeURIComponent(user.name);
          $('#user-avatar').html(`<img src="${avatarUrl}" onerror="this.src='${defaultAvatar}'" alt="Avatar" style="width:32px;height:32px;border-radius:50%;">`);
          $('#user-name').text(user.name);
          $('#user-email').text(user.email);
      }


       $(document).on('click', '#logout-btn', function(e){
            e.preventDefault();
            localStorage.clear();
            sessionStorage.clear();
            window.location.href = '/apilogin';
        });

        //_______________________________________________________________________
        // ===== MENÚ DINÁMICO MODERNO (SERVER-SIDE) =====
        // La lógica de renderizado se ha movido al servidor (Blade)
        // usando MenuService y MenuComposer.

        
        /**
         * Inicializa los dropdowns de Bootstrap
         */
        function initializeDropdowns() {
            // Configurar dropdowns para que siempre abran hacia abajo
            const dropdowns = document.querySelectorAll('.dropdown-toggle');
            dropdowns.forEach(dropdown => {
                dropdown.addEventListener('show.bs.dropdown', function() {
                    const menu = this.nextElementSibling;
                    if (menu && menu.classList.contains('dropdown-menu')) {
                        // Forzar posición debajo del botón
                        menu.style.top = '';
                        menu.style.bottom = '';
                        menu.style.transform = '';
                    }
                });
            });
            
            // Comportamiento específico para MÓVIL
            if (window.innerWidth < 992) {
                // En móvil, asegurar que los dropdowns funcionen con click
                document.querySelectorAll('.navbar-nav .dropdown-toggle').forEach(toggle => {
                    // Eliminar cualquier evento previo
                    toggle.removeEventListener('click', handleMobileDropdown);
                    // Agregar evento de click para móvil
                    toggle.addEventListener('click', handleMobileDropdown);
                });
            } else {
                // Comportamiento para DESKTOP con hover
                let closeTimer;
                document.querySelectorAll('.navbar-nav .dropdown').forEach(dropdown => {
                    const toggle = dropdown.querySelector('.dropdown-toggle');
                    const menu = dropdown.querySelector('.dropdown-menu');
                    
                    if (!toggle || !menu) return;
                    
                    // Abrir al hacer hover
                    dropdown.addEventListener('mouseenter', () => {
                        clearTimeout(closeTimer);
                        if (!menu.classList.contains('show')) {
                            toggle.click();
                        }
                    });
                    
                    // Cerrar con delay al salir
                    dropdown.addEventListener('mouseleave', () => {
                        closeTimer = setTimeout(() => {
                            if (menu.classList.contains('show')) {
                                toggle.click();
                            }
                        }, 300); // 300ms de delay antes de cerrar
                    });
                    
                    // Mantener abierto si el mouse está sobre el menú
                    menu.addEventListener('mouseenter', () => {
                        clearTimeout(closeTimer);
                    });
                });
            }
            
            // Inicializar tooltips si es necesario
            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        }
        
        /**
         * Manejador de dropdowns en móvil
         */
        function handleMobileDropdown(e) {
            e.preventDefault();
            e.stopPropagation();
            
            const dropdownMenu = this.nextElementSibling;
            if (dropdownMenu && dropdownMenu.classList.contains('dropdown-menu')) {
                // Cerrar otros dropdowns abiertos
                document.querySelectorAll('.navbar-nav .dropdown-menu.show').forEach(menu => {
                    if (menu !== dropdownMenu) {
                        menu.classList.remove('show');
                    }
                });
                
                // Toggle del dropdown actual
                dropdownMenu.classList.toggle('show');
            }
        }
        
        /**
         * Cerrar menú móvil al hacer clic en un enlace (solo en items sin dropdown)
         */
        $(document).on('click', '#topMenus a:not(.dropdown-toggle)', function() {
            if (window.innerWidth < 992) {
                // Cerrar todos los dropdowns abiertos
                $('.navbar-nav .dropdown-menu.show').removeClass('show');
                // Cerrar el menú principal móvil
                $('.navbar-collapse').collapse('hide');
            }
        });
        
        // Cerrar dropdowns al hacer clic fuera del menú
        $(document).on('click', function(e) {
            if (window.innerWidth < 992) {
                if (!$(e.target).closest('.navbar-nav').length) {
                    $('.navbar-nav .dropdown-menu.show').removeClass('show');
                }
            }
        });
        
        // Inicializar al cargar la página
        $(function() { 
            // cargarTopMenus(); // Eliminado: ahora se carga desde el servidor
            initializeDropdowns(); // Asegurar que los dropdowns funcionen
        });


   
    //_______________________________________________________________________
    //     PERFIL
    //_______________________________________________________________________
            function abrirModalPerfil(e){
                    if(e) e.preventDefault();
                    $.ajax({
                        url:'/api/perfil',
                        headers:{ 'Authorization':'Bearer '+getToken() }
                    }).done(user=>{
                        const html = `
                        <div class="profile-card-gradient rounded-top-3 position-relative pb-0 pt-4 text-center">
                        <button onclick="cerrarSesion()" class="btn btn-link text-white position-absolute end-0 top-0 mt-2 me-3 px-1 py-0" style="font-size:1.2rem" title="Cerrar sesión">
                            <i class="ti ti-logout"></i>
                        </button>
                        <div class="d-flex flex-column align-items-center">
                            <img src="${user.avatar || 'https://api.dicebear.com/8.x/initials/svg?seed=' + encodeURIComponent(user.name)}"
                                onerror="this.src='https://api.dicebear.com/8.x/initials/svg?seed=' + encodeURIComponent('${user.name}')"
                                alt="Avatar" class="profile-avatar-lg shadow" onclick="abrirInputAvatar()" title="Cambiar foto de perfil" style="cursor:pointer;">
                            <input type="file" id="inputAvatar" class="d-none" accept="image/*">
                        </div>
                        <h3 class="mt-2 mb-1 text-white fw-bold">${user.name}</h3>
                        <div class="text-white mb-1">${user.email}</div>
                        <div class="text-white-50 small mb-2">Última conexión: <span class="fw-semibold">${user.last_login || '-'}</span></div>
                        <div class="mb-2">
                            <span class="profile-badge ${user.estado === 'activo' ? 'bg-green' : 'bg-danger'} text-white">${user.estado}</span>
                        </div>
                        </div>
                        <div class="bg-white rounded-bottom-3 py-4 px-4 text-center shadow-sm">
                        <div class="profile-stats d-flex justify-content-around mb-3">
                            <div class="stat"><div class="fs-3 fw-bold">${user.reservas ?? 0}</div><div class="text-muted small">Reservas</div></div>
                            <div class="stat"><div class="fs-3 fw-bold">${user.comentarios ?? 0}</div><div class="text-muted small">Comentarios</div></div>
                            <div class="stat"><div class="fs-3 fw-bold">${user.intentos_fallidos ?? 0}</div><div class="text-muted small">Fallos</div></div>
                        </div>
                        <button onclick="abrirEditarPerfil()" class="btn btn-primary rounded-pill px-4 mt-2">
                            <i class="ti ti-edit"></i> Editar perfil
                        </button>
                        </div>`;
                        $('#perfilModalContent').html(html);
                        new bootstrap.Modal(document.getElementById('modalPerfil')).show();
                    });
            }

            function abrirInputAvatar(){ $('#inputAvatar').click(); }

            $(document).on('change','#inputAvatar', function(){
                const file=this.files[0]; if(!file) return;
                const fd=new FormData(); fd.append('avatar', file);
                $.ajax({
                    url:'/api/perfil/avatar', method:'POST',
                    headers:{ 'Authorization':'Bearer '+getToken() },
                    processData:false, contentType:false, data:fd
                }).done(()=>{ Swal.fire('¡Foto actualizada!','', 'success'); abrirModalPerfil(); })
                    .fail(()=>{ Swal.fire('Error','No se pudo actualizar la foto.','error'); });
            });

            function abrirEditarPerfil(){
                    $.ajax({
                        url:'/api/perfil',
                        headers:{ 'Authorization':'Bearer '+getToken() }
                    }).done(user=>{
                        const html = `
                        <div class="modal-header bg-primary text-white">
                            <h5 class="modal-title"><i class="ti ti-user-edit"></i> Editar perfil</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <form id="formEditarPerfil">
                            <div class="modal-body">
                            <div class="text-center mb-3">
                                <img src="${user.avatar || 'https://api.dicebear.com/8.x/initials/svg?seed=' + encodeURIComponent(user.name)}" class="profile-avatar-lg mb-2">
                            </div>
                            <div class="mb-3"><label class="form-label">Nombre</label>
                                <input type="text" class="form-control" name="name" value="${user.name}" required></div>
                            <div class="mb-3"><label class="form-label">Correo</label>
                                <input type="email" class="form-control" name="email" value="${user.email}" required></div>
                            <hr>
                            <div class="mb-2 fw-bold">Cambiar contraseña <small class="text-muted fw-normal">(Opcional)</small></div>
                            <div class="mb-3"><label class="form-label">Nueva contraseña</label>
                                <input type="password" class="form-control" name="password" autocomplete="new-password" minlength="8"></div>
                            <div class="mb-3"><label class="form-label">Confirmar nueva contraseña</label>
                                <input type="password" class="form-control" name="password_confirmation" autocomplete="new-password" minlength="8"></div>
                            <div id="editarPerfilAlert" class="alert d-none"></div>
                            </div>
                            <div class="modal-footer bg-light">
                            <button type="button" class="btn btn-secondary" onclick="abrirModalPerfil()">Cancelar</button>
                            <button type="submit" class="btn btn-primary"><i class="ti ti-check"></i> Guardar cambios</button>
                            </div>
                        </form>`;
                        $('#perfilModalContent').html(html);
                    });
            }


            $(document).on('submit','#formEditarPerfil', function(e){
                e.preventDefault();
                const $f=$(this);
                const data={
                    name:$f.find('[name="name"]').val(),
                    email:$f.find('[name="email"]').val(),
                    password:$f.find('[name="password"]').val(),
                    password_confirmation:$f.find('[name="password_confirmation"]').val(),
                };
                let call;
                if(data.password && data.password.length>=8){
                    call=$.ajax({
                    url:'/api/perfil', method:'PUT', headers:{'Authorization':'Bearer '+getToken()},
                    contentType:'application/json', data:JSON.stringify({name:data.name,email:data.email})
                    }).then(()=>$.ajax({
                    url:'/api/perfil/password', method:'PUT', headers:{'Authorization':'Bearer '+getToken()},
                    contentType:'application/json', data:JSON.stringify({password:data.password,password_confirmation:data.password_confirmation})
                    }));
                }else{
                    call=$.ajax({
                    url:'/api/perfil', method:'PUT', headers:{'Authorization':'Bearer '+getToken()},
                    contentType:'application/json', data:JSON.stringify({name:data.name,email:data.email})
                    });
                }
                call.then(()=>{ Swal.fire('¡Perfil actualizado!','','success'); abrirModalPerfil(); })
                    .catch(xhr=>{ const msg=xhr.responseJSON?.message||'Error'; $('#editarPerfilAlert').removeClass('d-none').addClass('alert-danger').text(msg); });
            });

    //_______________________________________________________________________
    
             const API_URLXX = '{{ config("app.api_url") }}';
            function cargarEcoparques(selectorId,permisorequerido) {
                $.ajax({
                    headers: { 'Accept': 'application/json', 'Authorization': 'Bearer ' + getToken() },
                    url: `${API_URLXX}/get_ecoparque_relacion_user`,             
                    data: {
                            permisorequerido: permisorequerido
                        },
                    type: 'GET',
                    success: function(res) {
                        const $selector = $(selectorId);
                        $selector.empty();
                        if (res.length > 0) {
                            $selector.append('<option value="">Seleccione un Ecoparque</option>');
                            res.forEach(item => {
                                $selector.append(new Option(item.name, item.id));
                            });
                        } else {
                            $selector.append('<option value="">No tiene permisos</option>').prop('disabled', true);
                        }
                    }
                });
            }
    
    
    //_______________________________________________________________________




</script>

<!-- ========================================
     PANEL DE ACCESIBILIDAD GLOBAL
     ======================================== -->

<!-- Panel de accesibilidad -->
<div class="accessibility-panel" id="accessibilityPanel" role="dialog" aria-labelledby="accessibilityTitle">
    <div class="accessibility-panel-header">
        <div>
            <i class="fas fa-universal-access"></i>
            <span id="accessibilityTitle">Opciones de Accesibilidad</span>
        </div>
        <button onclick="accessibilityManager.togglePanel()" 
                class="btn-close btn-close-white" 
                aria-label="Cerrar panel de accesibilidad"></button>
    </div>
    
    <div class="accessibility-panel-body">
        
        <!-- Control 1: Alto Contraste -->
        <div class="accessibility-control">
            <div class="accessibility-control-label">
                <i class="fas fa-adjust"></i>
                Alto Contraste
                <span class="accessibility-status-badge" id="contrastBadge" style="display: none;">ACTIVO</span>
            </div>
            <div class="accessibility-control-description">
                Activa colores de alto contraste para mejorar la visibilidad del texto
            </div>
            <div class="accessibility-control-actions">
                <label class="accessibility-toggle-switch" title="Activar/Desactivar alto contraste">
                    <input type="checkbox" 
                           id="highContrastToggle" 
                           onchange="accessibilityManager.toggleHighContrast()"
                           aria-label="Toggle alto contraste">
                    <span class="accessibility-slider"></span>
                </label>
            </div>
        </div>

        <!-- Control 2: Tamaño de Fuente -->
        <div class="accessibility-control">
            <div class="accessibility-control-label">
                <i class="fas fa-text-height"></i>
                Tamaño de Fuente
            </div>
            <div class="accessibility-control-description">
                Ajusta el tamaño del texto para facilitar la lectura
            </div>
            <div class="zoom-controls">
                <button class="accessibility-btn" 
                        onclick="accessibilityManager.decreaseFontSize()"
                        aria-label="Disminuir tamaño de fuente"
                        title="Disminuir texto (Alt+-)">
                    <i class="fas fa-minus"></i>
                    Reducir
                </button>
                <div class="zoom-display" id="fontSizeDisplay" aria-live="polite">100%</div>
                <button class="accessibility-btn" 
                        onclick="accessibilityManager.increaseFontSize()"
                        aria-label="Aumentar tamaño de fuente"
                        title="Aumentar texto (Alt++)">
                    <i class="fas fa-plus"></i>
                    Aumentar
                </button>
            </div>
            <div class="mt-2">
                <button class="accessibility-btn" 
                        onclick="accessibilityManager.resetFontSize()"
                        style="width: 100%;"
                        aria-label="Restablecer tamaño de fuente"
                        title="Restablecer tamaño (Alt+0)">
                    <i class="fas fa-undo"></i>
                    Restablecer
                </button>
            </div>
        </div>

        <!-- Control 3: Lectura en Voz Alta (Browse Aloud) -->
        <div class="accessibility-control">
            <div class="accessibility-control-label">
                <i class="fas fa-volume-up"></i>
                Lectura en Voz Alta
                <span class="accessibility-status-badge" id="ttsBadge" style="display: none;">ACTIVO</span>
            </div>
            <div class="accessibility-control-description">
                Lee el contenido de la página en voz alta
            </div>
            <div class="accessibility-control-actions">
                <button class="accessibility-btn" 
                        id="ttsStartBtn"
                        onclick="accessibilityManager.startTextToSpeech()"
                        aria-label="Iniciar lectura en voz alta"
                        title="Leer página (Alt+L)">
                    <i class="fas fa-play"></i>
                    Iniciar
                </button>
                <button class="accessibility-btn" 
                        id="ttsStopBtn"
                        onclick="accessibilityManager.stopTextToSpeech()"
                        style="display: none;"
                        aria-label="Detener lectura"
                        title="Detener lectura (Alt+S)">
                    <i class="fas fa-stop"></i>
                    Detener
                </button>
            </div>
        </div>

        <!-- Control 4: Voz a Texto (Speech to Text) -->
        <div class="accessibility-control">
            <div class="accessibility-control-label">
                <i class="fas fa-microphone"></i>
                Voz a Texto (STT)
                <span class="accessibility-status-badge" id="sttBadge" style="display: none;">ESCUCHANDO</span>
            </div>
            <div class="accessibility-control-description">
                Usa tu voz para buscar y navegar por el sistema
            </div>
            <div class="accessibility-control-actions">
                <button class="accessibility-btn" 
                        id="sttStartBtn"
                        onclick="accessibilityManager.startSpeechRecognition()"
                        aria-label="Iniciar reconocimiento de voz"
                        title="Activar micrófono (Alt+M)">
                    <i class="fas fa-microphone"></i>
                    Activar Micrófono
                </button>
                <button class="accessibility-btn active" 
                        id="sttStopBtn"
                        onclick="accessibilityManager.stopSpeechRecognition()"
                        style="display: none;"
                        aria-label="Detener reconocimiento de voz"
                        title="Detener micrófono (Alt+M)">
                    <i class="fas fa-microphone-slash"></i>
                    Detener
                </button>
            </div>
        </div>

        <!-- Control 5: Atajos de Teclado -->
        <div class="accessibility-control">
            <div class="accessibility-control-label">
                <i class="fas fa-keyboard"></i>
                Atajos de Teclado
            </div>
            <div class="accessibility-control-description">
                Accede rápidamente a funciones mediante el teclado
            </div>
            <div class="accessibility-control-actions">
                <button class="accessibility-btn" 
                        onclick="accessibilityManager.showKeyboardShortcuts()"
                        style="width: 100%;"
                        aria-label="Ver lista de atajos de teclado"
                        title="Ver atajos (Alt+H)">
                    <i class="fas fa-question-circle"></i>
                    Ver Lista de Atajos
                </button>
            </div>
        </div>

        <!-- Control 6: Restablecer Todo -->
        <div class="accessibility-control">
            <div class="accessibility-control-label">
                <i class="fas fa-sync-alt"></i>
                Restablecer Configuración
            </div>
            <div class="accessibility-control-description">
                Volver a la configuración predeterminada
            </div>
            <div class="accessibility-control-actions">
                <button class="accessibility-btn" 
                        onclick="accessibilityManager.resetAll()"
                        style="width: 100%; background: #dc3545; color: white; border-color: #dc3545;"
                        aria-label="Restablecer todas las opciones de accesibilidad"
                        title="Restablecer todo (Alt+R)">
                    <i class="fas fa-redo"></i>
                    Restablecer Todo
                </button>
            </div>
        </div>

    </div>
</div>

<!-- Indicador de atajos de teclado -->
<div class="keyboard-shortcuts-indicator" id="shortcutIndicator" role="status" aria-live="polite">
    <i class="fas fa-keyboard"></i>
    <span id="shortcutText">Atajo activado</span>
</div>

<!-- Indicador de voz activa -->
<div class="voice-indicator" id="voiceIndicator" role="status" aria-live="assertive">
    <i class="fas fa-microphone"></i>
    <div id="voiceText">Escuchando...</div>
    <div style="font-size: 0.9rem; margin-top: 0.5rem; opacity: 0.9;">Di "buscar" o "ayuda"</div>
</div>

<!-- Modal de atajos de teclado -->
<div class="shortcuts-modal" id="shortcutsModal" onclick="accessibilityManager.hideKeyboardShortcuts()">
    <div class="shortcuts-modal-content" onclick="event.stopPropagation()">
        <h4 style="color: #667eea; margin-bottom: 1.5rem;">
            <i class="fas fa-keyboard"></i>
            Atajos de Teclado Globales
        </h4>
        <ul class="shortcuts-list">
            <li>
                <span>Abrir panel de accesibilidad</span>
                <span class="shortcut-key">Alt + A</span>
            </li>
            <li>
                <span>Ver atajos de teclado</span>
                <span class="shortcut-key">Alt + H</span>
            </li>
            <li>
                <span>Aumentar tamaño de fuente</span>
                <span class="shortcut-key">Alt + +</span>
            </li>
            <li>
                <span>Disminuir tamaño de fuente</span>
                <span class="shortcut-key">Alt + -</span>
            </li>
            <li>
                <span>Restablecer tamaño de fuente</span>
                <span class="shortcut-key">Alt + 0</span>
            </li>
            <li>
                <span>Activar/Desactivar alto contraste</span>
                <span class="shortcut-key">Alt + C</span>
            </li>
            <li>
                <span>Iniciar lectura en voz alta</span>
                <span class="shortcut-key">Alt + L</span>
            </li>
            <li>
                <span>Detener lectura</span>
                <span class="shortcut-key">Alt + S</span>
            </li>
            <li>
                <span>Activar reconocimiento de voz</span>
                <span class="shortcut-key">Alt + M</span>
            </li>
            <li>
                <span>Restablecer todo</span>
                <span class="shortcut-key">Alt + R</span>
            </li>
            <li>
                <span>Buscar en la página</span>
                <span class="shortcut-key">Ctrl + F</span>
            </li>
        </ul>
        <div style="margin-top: 1.5rem; text-align: center;">
            <button class="accessibility-btn" 
                    onclick="accessibilityManager.hideKeyboardShortcuts()"
                    style="background: #667eea; color: white; border-color: #667eea;">
                <i class="fas fa-check"></i>
                Entendido
            </button>
        </div>
    </div>
</div>

<script>
// ========================================
// GESTOR DE ACCESIBILIDAD GLOBAL
// ========================================
const accessibilityManager = {
    // Estado
    highContrastEnabled: false,
    currentFontSize: 100,
    ttsActive: false,
    sttActive: false,
    synth: window.speechSynthesis,
    recognition: null,
    panelVisible: false,

    // Inicialización
    init() {
        console.log('🔧 Inicializando gestor de accesibilidad global...');
        
        // Cargar configuración guardada
        this.loadSettings();
        
        // Configurar reconocimiento de voz
        this.setupSpeechRecognition();
        
        // Configurar atajos de teclado
        this.setupKeyboardShortcuts();
        
        // Aplicar configuración guardada
        this.applySettings();
        
        console.log('✅ Gestor de accesibilidad global inicializado');
    },

    // Cargar configuración desde localStorage
    loadSettings() {
        try {
            const settings = JSON.parse(localStorage.getItem('accessibility_settings') || '{}');
            this.highContrastEnabled = settings.highContrast || false;
            this.currentFontSize = settings.fontSize || 100;
        } catch (error) {
            console.error('Error cargando configuración de accesibilidad:', error);
        }
    },

    // Guardar configuración en localStorage
    saveSettings() {
        try {
            const settings = {
                highContrast: this.highContrastEnabled,
                fontSize: this.currentFontSize
            };
            localStorage.setItem('accessibility_settings', JSON.stringify(settings));
        } catch (error) {
            console.error('Error guardando configuración de accesibilidad:', error);
        }
    },

    // Aplicar configuración
    applySettings() {
        // Aplicar alto contraste
        if (this.highContrastEnabled) {
            document.body.classList.add('high-contrast');
            const toggle = document.getElementById('highContrastToggle');
            if (toggle) toggle.checked = true;
            const badge = document.getElementById('contrastBadge');
            if (badge) badge.style.display = 'inline-block';
        }
        
        // Aplicar tamaño de fuente
        if (this.currentFontSize !== 100) {
            document.documentElement.style.fontSize = this.currentFontSize + '%';
            const display = document.getElementById('fontSizeDisplay');
            if (display) display.textContent = this.currentFontSize + '%';
        }
    },

    // Toggle panel
    togglePanel() {
        this.panelVisible = !this.panelVisible;
        const panel = document.getElementById('accessibilityPanel');
        
        if (this.panelVisible) {
            panel.classList.add('show');
            this.announce('Panel de accesibilidad abierto');
        } else {
            panel.classList.remove('show');
            this.announce('Panel de accesibilidad cerrado');
        }
    },

    // Alto Contraste
    toggleHighContrast() {
        this.highContrastEnabled = !this.highContrastEnabled;
        
        if (this.highContrastEnabled) {
            document.body.classList.add('high-contrast');
            document.getElementById('contrastBadge').style.display = 'inline-block';
            this.announce('Alto contraste activado');
            this.showShortcutIndicator('Alto contraste: ACTIVADO');
        } else {
            document.body.classList.remove('high-contrast');
            document.getElementById('contrastBadge').style.display = 'none';
            this.announce('Alto contraste desactivado');
            this.showShortcutIndicator('Alto contraste: DESACTIVADO');
        }
        
        this.saveSettings();
    },

    // Aumentar tamaño de fuente
    increaseFontSize() {
        if (this.currentFontSize < 200) {
            this.currentFontSize += 10;
            this.applyFontSize();
            this.announce(`Tamaño de fuente aumentado a ${this.currentFontSize}%`);
            this.showShortcutIndicator(`Fuente: ${this.currentFontSize}%`);
        } else {
            this.announce('Tamaño máximo alcanzado');
            this.showShortcutIndicator('Tamaño máximo: 200%');
        }
    },

    // Disminuir tamaño de fuente
    decreaseFontSize() {
        if (this.currentFontSize > 80) {
            this.currentFontSize -= 10;
            this.applyFontSize();
            this.announce(`Tamaño de fuente reducido a ${this.currentFontSize}%`);
            this.showShortcutIndicator(`Fuente: ${this.currentFontSize}%`);
        } else {
            this.announce('Tamaño mínimo alcanzado');
            this.showShortcutIndicator('Tamaño mínimo: 80%');
        }
    },

    // Restablecer tamaño de fuente
    resetFontSize() {
        this.currentFontSize = 100;
        this.applyFontSize();
        this.announce('Tamaño de fuente restablecido');
        this.showShortcutIndicator('Fuente: 100% (Normal)');
    },

    // Aplicar tamaño de fuente
    applyFontSize() {
        document.documentElement.style.fontSize = this.currentFontSize + '%';
        document.getElementById('fontSizeDisplay').textContent = this.currentFontSize + '%';
        this.saveSettings();
    },

    // Text-to-Speech (Lectura en voz alta)
    startTextToSpeech() {
        if (this.ttsActive) return;
        
        this.ttsActive = true;
        document.getElementById('ttsStartBtn').style.display = 'none';
        document.getElementById('ttsStopBtn').style.display = 'flex';
        document.getElementById('ttsBadge').style.display = 'inline-block';
        
        // Obtener contenido principal de la página
        const content = document.querySelector('.page-body, main, .container-xl, .content');
        if (!content) {
            this.announce('No hay contenido para leer');
            this.stopTextToSpeech();
            return;
        }
        
        const textToRead = this.extractTextContent(content);
        
        if (!textToRead || textToRead.trim().length === 0) {
            this.announce('No hay contenido para leer');
            this.stopTextToSpeech();
            return;
        }
        
        // Crear utterance
        const utterance = new SpeechSynthesisUtterance(textToRead);
        utterance.lang = 'es-ES';
        utterance.rate = 0.9;
        utterance.pitch = 1;
        utterance.volume = 1;
        
        // Eventos
        utterance.onend = () => {
            this.stopTextToSpeech();
            this.announce('Lectura finalizada');
        };
        
        utterance.onerror = (error) => {
            console.error('Error en TTS:', error);
            this.stopTextToSpeech();
            this.announce('Error en la lectura');
        };
        
        // Iniciar lectura
        this.synth.speak(utterance);
        this.announce('Iniciando lectura en voz alta');
        this.showShortcutIndicator('Leyendo contenido...');
    },

    stopTextToSpeech() {
        this.synth.cancel();
        this.ttsActive = false;
        document.getElementById('ttsStartBtn').style.display = 'flex';
        document.getElementById('ttsStopBtn').style.display = 'none';
        document.getElementById('ttsBadge').style.display = 'none';
        this.showShortcutIndicator('Lectura detenida');
    },

    // Extraer texto limpio
    extractTextContent(element) {
        const clone = element.cloneNode(true);
        
        // Remover elementos no deseados
        const unwanted = clone.querySelectorAll('script, style, button, .btn, .d-none, nav, .navbar, .accessibility-panel');
        unwanted.forEach(el => el.remove());
        
        // Obtener texto
        let text = clone.textContent || clone.innerText || '';
        
        // Limpiar texto
        text = text.replace(/\s+/g, ' ').trim();
        text = text.substring(0, 5000); // Limitar a 5000 caracteres
        
        return text;
    },

    // Speech-to-Text (Reconocimiento de voz)
    setupSpeechRecognition() {
        if (!('webkitSpeechRecognition' in window) && !('SpeechRecognition' in window)) {
            console.warn('⚠️ Speech Recognition no soportado en este navegador');
            return;
        }
        
        const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
        this.recognition = new SpeechRecognition();
        this.recognition.lang = 'es-ES';
        this.recognition.continuous = false;
        this.recognition.interimResults = false;
        
        this.recognition.onstart = () => {
            console.log('🎤 Reconocimiento de voz iniciado');
            document.getElementById('voiceIndicator').classList.add('show');
        };
        
        this.recognition.onresult = (event) => {
            const transcript = event.results[0][0].transcript.toLowerCase();
            console.log('🗣️ Reconocido:', transcript);
            
            document.getElementById('voiceText').textContent = `"${transcript}"`;
            
            // Procesar comando
            this.processVoiceCommand(transcript);
        };
        
        this.recognition.onerror = (event) => {
            console.error('Error en reconocimiento de voz:', event.error);
            this.stopSpeechRecognition();
            
            if (event.error === 'no-speech') {
                this.announce('No se detectó voz');
            } else if (event.error === 'not-allowed') {
                this.announce('Permiso de micrófono denegado');
            }
        };
        
        this.recognition.onend = () => {
            console.log('🎤 Reconocimiento de voz finalizado');
            document.getElementById('voiceIndicator').classList.remove('show');
            
            if (this.sttActive) {
                // Reiniciar automáticamente si sigue activo
                setTimeout(() => {
                    if (this.sttActive) {
                        this.recognition.start();
                    }
                }, 100);
            }
        };
    },

    startSpeechRecognition() {
        if (!this.recognition) {
            alert('⚠️ Reconocimiento de voz no disponible en tu navegador.\n\nPrueba con Google Chrome o Microsoft Edge.');
            return;
        }
        
        this.sttActive = true;
        document.getElementById('sttStartBtn').style.display = 'none';
        document.getElementById('sttStopBtn').style.display = 'flex';
        document.getElementById('sttBadge').style.display = 'inline-block';
        
        try {
            this.recognition.start();
            this.announce('Reconocimiento de voz activado. Di tu comando.');
            this.showShortcutIndicator('Micrófono activado');
        } catch (error) {
            console.error('Error iniciando reconocimiento:', error);
            this.stopSpeechRecognition();
        }
    },

    stopSpeechRecognition() {
        this.sttActive = false;
        document.getElementById('sttStartBtn').style.display = 'flex';
        document.getElementById('sttStopBtn').style.display = 'none';
        document.getElementById('sttBadge').style.display = 'none';
        document.getElementById('voiceIndicator').classList.remove('show');
        
        if (this.recognition) {
            this.recognition.stop();
        }
        
        this.showShortcutIndicator('Micrófono desactivado');
    },

    // Procesar comandos de voz
    processVoiceCommand(command) {
        const cmd = command.toLowerCase().trim();
        
        // Comandos de búsqueda
        if (cmd.includes('buscar') || cmd.includes('busca')) {
            const searchTerm = cmd.replace(/buscar|busca/gi, '').trim();
            if (searchTerm) {
                const searchInput = document.querySelector('input[type="search"], input[placeholder*="Buscar"], input[placeholder*="buscar"]');
                if (searchInput) {
                    searchInput.value = searchTerm;
                    searchInput.dispatchEvent(new Event('input', { bubbles: true }));
                    this.announce(`Buscando: ${searchTerm}`);
                }
            }
        }
        // Comandos de navegación
        else if (cmd.includes('inicio') || cmd.includes('principal')) {
            window.location.href = '/';
            this.announce('Navegando a inicio');
        }
        else if (cmd.includes('siguiente') || cmd.includes('próxima')) {
            const nextBtn = document.querySelector('.pagination .page-link[rel="next"]');
            if (nextBtn) {
                nextBtn.click();
                this.announce('Página siguiente');
            }
        }
        else if (cmd.includes('anterior') || cmd.includes('atrás')) {
            const prevBtn = document.querySelector('.pagination .page-link[rel="prev"]');
            if (prevBtn) {
                prevBtn.click();
                this.announce('Página anterior');
            }
        }
        // Comandos de accesibilidad
        else if (cmd.includes('contraste')) {
            this.toggleHighContrast();
        }
        else if (cmd.includes('aumentar texto') || cmd.includes('texto grande')) {
            this.increaseFontSize();
        }
        else if (cmd.includes('reducir texto') || cmd.includes('texto pequeño')) {
            this.decreaseFontSize();
        }
        else if (cmd.includes('leer') || cmd.includes('lectura')) {
            this.startTextToSpeech();
        }
        else if (cmd.includes('ayuda')) {
            this.showKeyboardShortcuts();
            this.announce('Mostrando ayuda de comandos');
        }
        else {
            this.announce('Comando no reconocido. Di "ayuda" para ver comandos disponibles.');
        }
        
        // Cerrar indicador después de 2 segundos
        setTimeout(() => {
            document.getElementById('voiceIndicator').classList.remove('show');
        }, 2000);
    },

    // Atajos de teclado
    setupKeyboardShortcuts() {
        document.addEventListener('keydown', (e) => {
            // Alt + A: Abrir panel
            if (e.altKey && e.key === 'a') {
                e.preventDefault();
                this.togglePanel();
            }
            // Alt + H: Ver ayuda
            else if (e.altKey && e.key === 'h') {
                e.preventDefault();
                this.showKeyboardShortcuts();
            }
            // Alt + +: Aumentar fuente
            else if (e.altKey && (e.key === '+' || e.key === '=')) {
                e.preventDefault();
                this.increaseFontSize();
            }
            // Alt + -: Disminuir fuente
            else if (e.altKey && e.key === '-') {
                e.preventDefault();
                this.decreaseFontSize();
            }
            // Alt + 0: Restablecer fuente
            else if (e.altKey && e.key === '0') {
                e.preventDefault();
                this.resetFontSize();
            }
            // Alt + C: Toggle contraste
            else if (e.altKey && e.key === 'c') {
                e.preventDefault();
                const toggle = document.getElementById('highContrastToggle');
                if (toggle) toggle.click();
            }
            // Alt + L: Lectura
            else if (e.altKey && e.key === 'l') {
                e.preventDefault();
                this.startTextToSpeech();
            }
            // Alt + S: Detener lectura
            else if (e.altKey && e.key === 's') {
                e.preventDefault();
                this.stopTextToSpeech();
            }
            // Alt + M: Micrófono
            else if (e.altKey && e.key === 'm') {
                e.preventDefault();
                if (this.sttActive) {
                    this.stopSpeechRecognition();
                } else {
                    this.startSpeechRecognition();
                }
            }
            // Alt + R: Restablecer todo
            else if (e.altKey && e.key === 'r') {
                e.preventDefault();
                this.resetAll();
            }
        });
    },

    // Mostrar modal de atajos
    showKeyboardShortcuts() {
        document.getElementById('shortcutsModal').classList.add('show');
        this.announce('Mostrando lista de atajos de teclado');
    },

    hideKeyboardShortcuts() {
        document.getElementById('shortcutsModal').classList.remove('show');
    },

    // Mostrar indicador temporal de atajo
    showShortcutIndicator(text) {
        const indicator = document.getElementById('shortcutIndicator');
        document.getElementById('shortcutText').textContent = text;
        indicator.classList.add('show');
        
        setTimeout(() => {
            indicator.classList.remove('show');
        }, 2000);
    },

    // Anunciar para lectores de pantalla
    announce(message) {
        let liveRegion = document.getElementById('aria-live-region');
        if (!liveRegion) {
            liveRegion = document.createElement('div');
            liveRegion.id = 'aria-live-region';
            liveRegion.setAttribute('role', 'status');
            liveRegion.setAttribute('aria-live', 'polite');
            liveRegion.setAttribute('aria-atomic', 'true');
            liveRegion.style.position = 'absolute';
            liveRegion.style.left = '-10000px';
            liveRegion.style.width = '1px';
            liveRegion.style.height = '1px';
            liveRegion.style.overflow = 'hidden';
            document.body.appendChild(liveRegion);
        }
        
        liveRegion.textContent = message;
        console.log('📢 Anuncio:', message);
    },

    // Restablecer todo
    resetAll() {
        if (!confirm('¿Deseas restablecer todas las opciones de accesibilidad a sus valores predeterminados?')) {
            return;
        }
        
        // Detener TTS y STT
        this.stopTextToSpeech();
        this.stopSpeechRecognition();
        
        // Restablecer contraste
        if (this.highContrastEnabled) {
            document.getElementById('highContrastToggle').click();
        }
        
        // Restablecer fuente
        this.resetFontSize();
        
        // Limpiar localStorage
        localStorage.removeItem('accessibility_settings');
        
        this.announce('Configuración de accesibilidad restablecida');
        this.showShortcutIndicator('Todo restablecido');
        
        // Mostrar notificación
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'success',
                title: 'Restablecido',
                text: 'La configuración de accesibilidad ha sido restablecida',
                timer: 2000,
                showConfirmButton: false
            });
        }
    }
};

// Inicializar al cargar el DOM
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', function() {
        accessibilityManager.init();
    });
} else {
    accessibilityManager.init();
}

// Limpiar al salir
window.addEventListener('beforeunload', function() {
    accessibilityManager.stopTextToSpeech();
    accessibilityManager.stopSpeechRecognition();
});
</script>

<!-- FIN PANEL DE ACCESIBILIDAD GLOBAL -->

@yield('js')
@stack('scripts')
</body>
</html>