<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>{{ $platformName ?? config('app.name', 'OmniPOS') }}</title>
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">

@php
    $user = auth()->user();
    $empresa = $user->empresa ?? null;
    $config  = $empresa?->config ?? null;
    
    // Marca Blanca (Revendedor)
    $resellerConfig = null;
    if ($empresa && $empresa->reseller_id) {
        $resellerConfig = \App\Models\ResellerConfig::where('user_id', $empresa->reseller_id)->first();
    }

    // Determinar Color
    if ($config && $config->color_primary) {
        $colorPrimario = $config->color_primary;
    } elseif ($resellerConfig && $resellerConfig->primary_color) {
        $colorPrimario = $resellerConfig->primary_color;
    } else {
        $colorPrimario = '#0d6efd';
    }

    // El Owner indicó que por defecto los clientes usan formato claro, pero respetamos si activan explícitamente el Modo Nocturno en su config.
    $modoOscuro = ($config?->theme === 'dark');

    // Determinar Logo
    if ($config && $config->logo_url) {
        $logo = $config->logo_url;
    } elseif ($resellerConfig && $resellerConfig->logo_path) {
        $logo = asset('storage/' . $resellerConfig->logo_path);
    } else {
        $logo = asset('images/logo_omnipos.png');
    }

    // Determinar Nombre de Plataforma
    $platformName = $resellerConfig && $resellerConfig->brand_name ? $resellerConfig->brand_name : config('app.name', 'OmniPOS');
@endphp

<style>
:root {
    --sidebar-width: 105px;
    --navbar-height: 70px;
    --color-primario: {{ $colorPrimario }};
    --sidebar-bg: #0b1120;
    --sidebar-border: rgba(255, 255, 255, 0.08);
}

body {
    font-family: 'Plus Jakarta Sans', sans-serif;
    background: {{ $modoOscuro ? '#020617' : '#f8fafc' }};
    color: {{ $modoOscuro ? '#f1f5f9' : '#334155' }};
    overflow-x: hidden;
}

/* FIX LEAFLET PUZZLE EFFECT caused by Bootstrap img max-width */
.leaflet-container img {
    max-width: none !important;
    max-height: none !important;
}

/* SIDEBAR SLIM MEJORADO */
#sidebar {
    width: 105px !important;
    height: 100vh;
    background: var(--sidebar-bg);
    position: fixed;
    top: 0;
    left: 0;
    z-index: 1050; /* Por debajo de modales pero por encima del contenido */
    border-right: 1px solid var(--sidebar-border);
    display: flex;
    flex-direction: column;
    overflow: visible !important;
}

.sidebar-header {
    height: var(--navbar-height);
    display: flex;
    align-items: center;
    justify-content: center;
    border-bottom: 1px solid var(--sidebar-border);
}

.sidebar-nav {
    display: flex;
    flex-direction: column;
    padding: 15px 0;
    overflow-y: auto !important;
    overflow-x: hidden !important;
}

/* Custom Scrollbar for sidebar */
.sidebar-nav::-webkit-scrollbar {
    width: 4px;
}
.sidebar-nav::-webkit-scrollbar-thumb {
    background: rgba(255,255,255,0.2);
    border-radius: 10px;
}

.nav-link-item {
    width: 100%;
    padding: 15px 5px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    color: rgba(255,255,255,0.6);
    text-decoration: none;
    position: relative;
    transition: all 0.2s ease;
    cursor: pointer;
    text-align: center;
}

.nav-link-item i { font-size: 1.6rem; margin-bottom: 6px; transition: transform 0.2s; }
.nav-icon-label { font-size: 0.7rem; font-weight: 700; text-transform: uppercase; line-height: 1.1; }

.nav-link-item:hover, .nav-link-item.active {
    color: #fff;
    background: rgba(255,255,255,0.05);
}
.nav-link-item.active {
    border-left: 3px solid var(--color-primario);
}
.nav-link-item:hover i { transform: scale(1.1); }

/* GLOBO FLOTANTE POSICIÓN FIJA (FIX PARA EL SCROLL) */
.floating-balloon {
    position: fixed;
    left: var(--sidebar-width);
    /* top is set via Javascript on hover */
    transform: translateY(-50%) translateX(10px);
    background: #0f172a;
    border: 1px solid rgba(255,255,255,0.15);
    box-shadow: 20px 0 50px rgba(0,0,0,0.6);
    border-radius: 15px;
    padding: 20px;
    width: 260px;
    opacity: 0;
    visibility: hidden;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    z-index: 1000000;
    pointer-events: none;
}

/* Puente invisible para no perder el hover al mover el mouse al globo */
.floating-balloon::before {
    content: '';
    position: absolute;
    left: -25px; /* Cubre el espacio vacío entre el sidebar y el globo */
    top: -20px;  /* Margen extra arriba para movimientos diagonales */
    bottom: -20px; /* Margen extra abajo para movimientos diagonales */
    width: 25px;
    background: transparent;
}

.nav-link-item:hover .floating-balloon {
    opacity: 1;
    visibility: visible;
    transform: translateY(-50%) translateX(5px);
    pointer-events: auto;
}

.floating-balloon h6 {
    color: var(--color-primario);
    font-size: 0.85rem;
    font-weight: 800;
    margin-bottom: 15px;
    text-transform: uppercase;
    letter-spacing: 1px;
    border-bottom: 1px solid rgba(255,255,255,0.1);
    padding-bottom: 10px;
}

.submenu-list { display: flex; flex-direction: column; gap: 6px; }
.submenu-link {
    color: rgba(255,255,255,0.7);
    text-decoration: none;
    font-size: 0.85rem;
    padding: 10px 14px;
    border-radius: 10px;
    transition: all 0.2s;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 12px;
}
.submenu-link:hover {
    background: rgba(255,255,255,0.1);
    color: #fff;
    padding-left: 20px;
}

/* ESTRUCTURA BASE — FUERZA BRUTA */
body {
    margin: 0;
    padding: 0;
    @if(!isset($posMode))
    padding-left: 105px !important;
    @endif
    overflow-x: hidden;
}

/* CONTENT LAYOUT */
#main-content {
    padding-top: 85px !important;
    min-height: 100vh;
    position: relative;
    display: flex;
    flex-direction: column;
    width: 100%;
}

.top-bar {
    position: fixed;
    top: 0;
    right: 0;
    left: 105px !important;
    background: #ffffff;
    backdrop-filter: blur(15px);
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 30px;
    height: var(--navbar-height);
    z-index: 1040;
    border-bottom: 3px solid var(--color-primario);
    box-sizing: border-box;
    width: calc(100% - 105px) !important;
}

.top-bar h4, .top-bar div, .top-bar i, .top-bar span {
    color: #1e293b;
}

/* BOTÓN DE AYUDA MÁGICA */
#help-trigger {
    position: fixed;
    bottom: 25px;
    right: 25px;
    width: 55px;
    height: 55px;
    background: var(--color-primario);
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    cursor: pointer;
    box-shadow: 0 10px 25px rgba(0,0,0,0.3);
    z-index: 1000001;
}

/* =====================================================================
   MODO OSCURO GLOBAL DE ALTO CONTRASTE (#0b0f19) — SIN COLORES LAVADOS
   Se activa en 1 clic desde el botón de la barra superior o perfil.
===================================================================== */
body.dark-mode {
    background-color: #0b0f19 !important;
    color: #ffffff !important;
}
body.dark-mode .top-bar {
    background-color: #111827 !important;
    border-bottom: 1px solid #1e293b !important;
    color: #ffffff !important;
}
body.dark-mode .top-bar h4,
body.dark-mode .top-bar .bi-bell,
body.dark-mode .top-bar .text-dark {
    color: #ffffff !important;
}
body.dark-mode .btn-novedades-top {
    color: #7dd3fc !important;
    border-color: rgba(125, 211, 252, 0.55) !important;
    background-color: rgba(56, 189, 248, 0.14) !important;
}
body.dark-mode .card,
body.dark-mode .glass-card,
body.dark-mode .glass-panel-user,
body.dark-mode .modal-content,
body.dark-mode .dropdown-menu {
    background-color: #111827 !important;
    border: 1px solid #334155 !important;
    color: #ffffff !important;
}
body.dark-mode .card-header,
body.dark-mode .card-footer,
body.dark-mode .modal-header,
body.dark-mode .modal-footer {
    background-color: #0f172a !important;
    border-color: #334155 !important;
    color: #ffffff !important;
}
body.dark-mode .bg-white,
body.dark-mode .bg-light,
body.dark-mode .table-light,
body.dark-mode .list-group-item,
body.dark-mode .accordion-button,
body.dark-mode .accordion-collapse,
body.dark-mode .accordion-body {
    background-color: #161f32 !important;
    color: #ffffff !important;
    border-color: #334155 !important;
}
body.dark-mode .accordion-button:not(.collapsed) {
    background-color: #1e293b !important;
    color: #7dd3fc !important;
}
body.dark-mode .text-dark,
body.dark-mode h1, body.dark-mode h2, body.dark-mode h3,
body.dark-mode h4, body.dark-mode h5, body.dark-mode h6,
body.dark-mode strong, body.dark-mode label {
    color: #ffffff !important;
}
body.dark-mode .text-muted,
body.dark-mode .text-secondary {
    color: #cbd5e1 !important;
}
body.dark-mode .table {
    --bs-table-bg: transparent;
    --bs-table-color: #f8fafc;
    --bs-table-hover-bg: rgba(56, 189, 248, 0.08);
    --bs-table-hover-color: #ffffff;
    border-color: #334155 !important;
}
body.dark-mode .form-control,
body.dark-mode .form-select,
body.dark-mode .input-group-text {
    background-color: #0f172a !important;
    border-color: #475569 !important;
    color: #ffffff !important;
}
body.dark-mode .form-control::placeholder {
    color: #94a3b8 !important;
}
/* Contraste blindado para el botón Modo Oscuro / Claro en ambos temas */
#btnThemeToggle.theme-btn-light-state {
    background-color: #111827 !important;
    border: 1px solid #334155 !important;
    color: #ffffff !important;
}
#btnThemeToggle.theme-btn-light-state span {
    color: #ffffff !important;
}
#btnThemeToggle.theme-btn-dark-state {
    background-color: #facc15 !important;
    border: 1px solid #eab308 !important;
    color: #0f172a !important;
}
#btnThemeToggle.theme-btn-dark-state span {
    color: #0f172a !important;
}

body.dark-mode .top-bar .x-small,
body.dark-mode .top-bar .opacity-50,
body.dark-mode .top-bar .opacity-75 {
    color: #cbd5e1 !important;
    opacity: 1 !important;
}
body.dark-mode .dropdown-menu .dropdown-header {
    color: #94a3b8 !important;
    opacity: 1 !important;
}
body.dark-mode .dropdown-menu .dropdown-item,
body.dark-mode .dropdown-menu .dropdown-item span {
    color: #ffffff !important;
    opacity: 1 !important;
}
body.dark-mode .dropdown-menu .dropdown-item.text-danger,
body.dark-mode .dropdown-menu .dropdown-item.text-danger span {
    color: #fca5a5 !important;
}
body.dark-mode .dropdown-menu .dropdown-item.text-warning,
body.dark-mode .dropdown-menu .dropdown-item.text-warning span {
    color: #fde047 !important;
}
body.dark-mode .dropdown-menu .dropdown-item.text-primary,
body.dark-mode .dropdown-menu .dropdown-item.text-primary span {
    color: #7dd3fc !important;
}
body.dark-mode .dropdown-item:hover {
    background-color: #1e293b !important;
    color: #ffffff !important;
}
/* Flechitas / angulitos desplegables de acordeones y selects en blanco puro (#ffffff) en Modo Oscuro */
body.dark-mode .accordion-button::after,
body.dark-mode .accordion-button:not(.collapsed)::after {
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='none' stroke='%23ffffff' stroke-linecap='round' stroke-linejoin='round' stroke-width='2.2'%3e%3cpath d='m2 5 6 6 6-6'/%3e%3c/svg%3e") !important;
    filter: none !important;
    opacity: 1 !important;
}
/* Utilidades de opacidad compatibles (Bootstrap 5 no trae 15 ni 20 por defecto) */
.bg-opacity-15 { --bs-bg-opacity: 0.15 !important; }
.bg-opacity-20 { --bs-bg-opacity: 0.20 !important; }

/* Pastillas de especialidad y badges de estado con contraste garantizado en Modo Oscuro */
body.dark-mode .badge.text-primary,
body.dark-mode .badge.bg-primary-subtle {
    color: #7dd3fc !important;
    background-color: rgba(56, 189, 248, 0.16) !important;
    border: 1px solid rgba(56, 189, 248, 0.42) !important;
}
body.dark-mode .badge.text-success,
body.dark-mode .badge.bg-success-subtle {
    color: #86efac !important;
    background-color: rgba(34, 197, 94, 0.18) !important;
    border: 1px solid rgba(74, 222, 128, 0.48) !important;
}
body.dark-mode .badge.text-danger,
body.dark-mode .badge.bg-danger-subtle {
    color: #fca5a5 !important;
    background-color: rgba(239, 68, 68, 0.18) !important;
    border: 1px solid rgba(248, 113, 113, 0.48) !important;
}
body.dark-mode .badge.text-warning,
body.dark-mode .badge.bg-warning-subtle {
    color: #fde047 !important;
    background-color: rgba(234, 179, 8, 0.18) !important;
    border: 1px solid rgba(250, 204, 21, 0.48) !important;
}
body.dark-mode .badge.text-info,
body.dark-mode .badge.bg-info-subtle {
    color: #67e8f9 !important;
    background-color: rgba(6, 182, 212, 0.18) !important;
    border: 1px solid rgba(34, 211, 238, 0.48) !important;
}
body.dark-mode .badge.text-secondary,
body.dark-mode .badge.bg-secondary-subtle {
    color: #e2e8f0 !important;
    background-color: rgba(148, 163, 184, 0.18) !important;
    border: 1px solid rgba(148, 163, 184, 0.42) !important;
}
body.dark-mode .form-select {
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23ffffff' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m2 5 6 6 6-6'/%3e%3c/svg%3e") !important;
}
body.dark-mode .btn-light,
body.dark-mode .btn-white {
    background-color: #1e293b !important;
    border-color: #475569 !important;
    color: #ffffff !important;
}
body.dark-mode .btn-outline-primary {
    color: #7dd3fc !important;
    border-color: #38bdf8 !important;
}
body.dark-mode .btn-outline-primary:hover {
    background-color: #0284c7 !important;
    color: #ffffff !important;
}
body.dark-mode .btn-outline-secondary {
    color: #e2e8f0 !important;
    border-color: #64748b !important;
}
body.dark-mode .btn-outline-secondary:hover {
    background-color: #334155 !important;
    color: #ffffff !important;
}
body.dark-mode .badge.bg-light,
body.dark-mode .badge.bg-white {
    background-color: #1e293b !important;
    color: #e2e8f0 !important;
    border-color: #475569 !important;
}
body.dark-mode .btn-close {
    filter: invert(1) grayscale(100%) brightness(200%);
}

</style>
@yield('styles')
@stack('styles')
</head>

<body>

@if(!isset($posMode))
<div id="sidebar">
    <div class="sidebar-header">
        <img src="{{ $logo }}" style="height: 45px; border-radius: 8px;" alt="Logo">
    </div>

    <div class="sidebar-nav">
        @php
            // Determinar el nivel de perfil para ofrecer una barra lateral limpia a profesionales médicos y odontólogos
            $esAdminEmpresa = in_array($user->role, ['empresa', 'owner'], true);
            $espEfectivaNav = $user->especialidad_clinica_efectiva ?? 'clinica_general';
            $esOdontoNav    = (!$esAdminEmpresa && $espEfectivaNav === 'odontologia');
            $esMedicoNav    = (!$esAdminEmpresa && ($user->sub_role ?? 'cajero') === 'cajero');
        @endphp

        {{-- INICIO --}}
        <a href="{{ route('empresa.dashboard') }}" class="nav-link-item {{ Route::is('empresa.dashboard') || Route::is('empresa.usuario.dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i>
            <span class="nav-icon-label">{{ $esAdminEmpresa ? 'Inicio' : 'Mi Consultorio' }}</span>
        </a>

        {{-- ACCESO DIRECTO AL ODONTOGRAMA / CONSULTA PARA PROFESIONALES --}}
        @if(!$esAdminEmpresa && $esMedicoNav && ($config?->mod_hce ?? true))
            <a href="{{ route('empresa.medical_records.create') }}" class="nav-link-item {{ Route::is('empresa.medical_records.create') ? 'active' : '' }}" title="{{ $esOdontoNav ? 'Abrir Odontograma FDI y Consulta' : 'Nueva Evolución Clínica' }}">
                <i class="bi {{ $esOdontoNav ? 'bi-grid-1x2-fill' : 'bi-clipboard2-pulse-fill' }}" style="color: #38bdf8;"></i>
                <span class="nav-icon-label text-center">{{ $esOdontoNav ? 'Odontograma' : 'Atender' }}</span>
            </a>
        @endif

        {{-- PORTAL PÚBLICO: AGENDAR CITA / CATÁLOGO --}}
        @php
            $esClinica = $config?->isOdontologica() || ($config?->mod_turnos ?? false);
        @endphp
        @if($esAdminEmpresa || ($user->sub_role ?? '') === 'empleado')
        <div class="nav-link-item" onclick="window.open('{{ $empresa ? ($esClinica ? route('catalog.booking', $empresa->slug ?? $empresa->id) : route('catalog.index', $empresa->slug ?? $empresa->id)) : '#' }}', '_blank')" style="cursor: pointer;" title="{{ $esClinica ? 'Portal de Citas y Turnos Online' : 'Ver mi tienda online' }}">
            <i class="bi {{ $esClinica ? 'bi-calendar2-check-fill' : 'bi-shop-window' }}" style="color: #ffc107;"></i>
            <span class="nav-icon-label text-center lh-sm mt-1">
                @if($esClinica)
                    Agendar Cita<br><small style="font-size:0.6rem; opacity:0.8;">(Web Pacientes)</small>
                @else
                    Mi Catálogo<br>(Store)
                @endif
            </span>
            <div class="floating-balloon" onclick="event.stopPropagation()" style="width: 290px;">
                <h6 style="color: #ffc107;">🌐 {{ $esClinica ? 'PORTAL WEB DEL PACIENTE' : 'CATÁLOGO ONLINE PÚBLICO' }}</h6>
                <div class="submenu-list">
                    @if($esClinica)
                        <a href="{{ $empresa ? route('catalog.booking', $empresa->slug ?? $empresa->id) : '#' }}" target="_blank" class="submenu-link fw-bold text-white">
                            📅 Agendar Cita Online (24/7)
                        </a>
                        <a href="{{ $empresa ? route('catalog.index', $empresa->slug ?? $empresa->id) : '#' }}" target="_blank" class="submenu-link">
                            💼 Aranceles & Tratamientos
                        </a>
                        <a href="{{ $empresa ? route('portal.turnero.index', $empresa->slug ?? $empresa->id) : '#' }}" target="_blank" class="submenu-link text-warning fw-bold">
                            📺 Monitor de Sala (Smart TV)
                        </a>
                    @else
                        <a href="{{ $empresa ? route('catalog.index', $empresa->slug ?? $empresa->id) : '#' }}" target="_blank" class="submenu-link fw-bold text-white">
                            🛍️ Tienda Pública Online
                        </a>
                    @endif
                </div>
            </div>
        </div>
        @endif

        {{-- ADMINISTRACIÓN (SOLO DIRECTORES / ADMINISTRADORES DE CLÍNICA) --}}
        @if($esAdminEmpresa)
        <div class="nav-link-item">
            <i class="bi bi-briefcase" style="color: #4da3ff;"></i>
            <span class="nav-icon-label text-center">Administración</span>
            <div class="floating-balloon" style="width: 290px;">
                <h6>💼 DEPARTAMENTO ADMINISTRATIVO</h6>
                <div class="submenu-list">
                    <a href="{{ route('empresa.products.index') }}" class="submenu-link">📦 Artículos & Categorías</a>
                    <a href="{{ route('empresa.stock.index') }}" class="submenu-link">🔄 Inventario & Stock</a>
                    @if($config?->mod_ventas)
                        <a href="{{ route('empresa.ventas.index') }}" class="submenu-link">🛒 Ventas (POS / Manual)</a>
                    @endif
                    @if($config?->mod_compras)
                        <a href="{{ route('empresa.compras.index') }}" class="submenu-link">📥 Abasto / Compras</a>
                    @endif
                    <a href="{{ route('empresa.clientes.index') }}" class="submenu-link">👥 Cartera de Clientes</a>
                    <a href="{{ route('empresa.proveedores.index') }}" class="submenu-link">🚚 Proveedores</a>
                </div>
            </div>
        </div>
        @endif

        {{-- LOGÍSTICA (SOLO ADMIN) --}}
        @if($esAdminEmpresa && $config?->mod_logistica)
        <div onclick="window.location='{{ route('empresa.gps.index') }}'" class="nav-link-item" style="cursor: pointer;">
            <i class="bi bi-truck-flatbed" style="color: #fff;"></i>
            <span class="nav-icon-label">Logística</span>
            <div class="floating-balloon" onclick="event.stopPropagation()">
                <h6>🚚 GPS & ENTREGAS</h6>
                <div class="submenu-list">
                    <a href="{{ route('empresa.gps.index') }}" class="submenu-link text-primary fw-bold">🗺️ Centro de Control GPS</a>
                    <a href="{{ route('empresa.gps.rutas') }}" class="submenu-link">🚛 Smart Delivery</a>
                    <a href="{{ route('empresa.remitos.index') }}" class="submenu-link">📜 Historial Remitos</a>
                </div>
            </div>
        </div>
        @endif

        {{-- FINANZAS (SOLO ADMIN) --}}
        @if($esAdminEmpresa && $config?->mod_tesoreria)
        <div onclick="window.location='{{ route('empresa.tesoreria.index') }}'" class="nav-link-item" style="cursor: pointer;">
            <i class="bi bi-bank" style="color: #20c997;"></i>
            <span class="nav-icon-label">Finanzas</span>
            <div class="floating-balloon" onclick="event.stopPropagation()">
                <h6>🏦 CAJA & FINANZAS</h6>
                <div class="submenu-list">
                    <a href="{{ route('empresa.tesoreria.index') }}" class="submenu-link">🏦 Cuentas & Billeteras</a>
                    <a href="{{ route('empresa.gastos.index') }}" class="submenu-link text-danger">💸 Gestión de Gastos</a>
                </div>
            </div>
        </div>
        @endif

        {{-- PERSONAL (SOLO ADMIN) --}}
        @if($esAdminEmpresa)
        <div class="nav-link-item">
            <i class="bi bi-person-badge" style="color: #ff8c00;"></i>
            <span class="nav-icon-label text-center">Personal</span>
            <div class="floating-balloon">
                <h6>👥 GESTIÓN DE EQUIPO</h6>
                <div class="submenu-list">
                    <a href="{{ route('empresa.usuarios.index') }}" class="submenu-link">👥 Lista de Personal</a>
                    <a href="{{ route('empresa.personal.asistencia.qr') }}" class="submenu-link">📱 Fichaje QR</a>
                </div>
            </div>
        </div>
        @endif

        {{-- CONSULTORIOS (ATENCIÓN PRIMARIA) --}}
        @if($config?->mod_turnos)
            <div onclick="window.location='{{ route('empresa.turnos.index') }}'" class="nav-link-item" style="cursor: pointer;">
                <i class="bi bi-heart-pulse" style="color: #00d2ff;"></i>
                <span class="nav-icon-label text-center">Consultorios</span>
                <div class="floating-balloon" onclick="event.stopPropagation()" style="width: 310px;">
                    <h6>🏥 ATENCIÓN PRIMARIA</h6>
                    <div class="submenu-list">
                        <a href="{{ route('empresa.clientes.create') }}" class="submenu-link text-warning fw-bold"><i class="bi bi-person-plus-fill me-1"></i> Registrar Nuevo Paciente</a>
                        <a href="{{ route('empresa.turnos.index') }}" class="submenu-link">📅 Agenda de Turnos</a>
                        <a href="{{ route('empresa.recepcion.index') }}" class="submenu-link text-success fw-bold"><i class="bi bi-people-fill me-1"></i> Hub de Recepción & Cola</a>
                        @if($config?->mod_hce)
                            <a href="{{ route('empresa.medical_records.index') }}" class="submenu-link text-info">🩺 Historia Clínica (HCE)</a>
                        @endif
                        @if($config?->mod_afiliados)
                            <a href="{{ route('empresa.affiliates.index') }}" class="submenu-link text-success">👥 Plan Afiliados & Obras</a>
                        @endif
                        <a href="{{ route('empresa.obras_sociales.index') }}" class="submenu-link text-info fw-bold"><i class="bi bi-shield-plus me-1"></i> Obras Sociales & Prepagas</a>
                        <a href="{{ route('empresa.servicios.index') }}" class="submenu-link">💆 Servicios & Prestaciones</a>
                        <a href="{{ route('empresa.especialidades.index') }}" class="submenu-link text-info fw-bold"><i class="bi bi-tags-fill me-1"></i> Especialidades Médicas</a>
                        <a href="{{ route('empresa.liquidaciones.index') }}" class="submenu-link">💰 Liquidaciones & Pagos</a>
                        <hr class="my-1 border-white border-opacity-10">
                        <a href="{{ route('empresa.certificados.index') }}" class="submenu-link text-warning fw-bold"><i class="bi bi-patch-check-fill me-1"></i> Certificados QR</a>
                        <a href="{{ route('empresa.turnos.online-config') }}" class="submenu-link text-warning fw-bold"><i class="bi bi-globe2 me-1"></i> Turnos Online & Pago</a>
                    </div>
                </div>
            </div>
        @endif

        {{-- FARMACIA INTERNA (INDEPENDIENTE Y SWITCHABLE POR EL OWNER) --}}
        @if($config?->mod_farmacia && ($esAdminEmpresa || $user->can_sell || ($user->sub_role ?? '') === 'empleado'))
            <div onclick="window.location='{{ route('empresa.farmacia.index') }}'" class="nav-link-item" style="cursor: pointer;">
                <i class="bi bi-capsule-pill" style="color: #10b981;"></i>
                <span class="nav-icon-label text-center">Farmacia</span>
                <div class="floating-balloon" onclick="event.stopPropagation()" style="width: 300px;">
                    <h6>💊 FARMACIA INTERNA</h6>
                    <div class="submenu-list">
                        <a href="{{ route('empresa.farmacia.index') }}" class="submenu-link text-success fw-bold"><i class="bi bi-prescription2 me-1"></i> Panel & Recetas del Día</a>
                        <a href="{{ route('empresa.pos.index') }}" class="submenu-link text-warning fw-bold"><i class="bi bi-cart-check-fill me-1"></i> Caja / Despacho Farmacia</a>
                        <a href="{{ route('empresa.ventas.manual') }}" class="submenu-link"><i class="bi bi-receipt me-1"></i> Entrega / Facturación</a>
                        <hr class="my-1 border-white border-opacity-10">
                        {{-- Enlace al catálogo y stock de medicamentos del módulo de farmacia --}}
                        <a href="{{ route('empresa.products.index') }}" class="submenu-link"><i class="bi bi-box-seam me-1"></i> Stock de Medicamentos</a>
                        <a href="{{ route('empresa.proveedores.index') }}" class="submenu-link"><i class="bi bi-truck me-1"></i> Droguerías & Proveedores</a>
                        <hr class="my-1 border-white border-opacity-10">
                        {{-- Accesos rápidos de IA para Farmacia --}}
                        <a href="{{ route('empresa.ai.purchase-invoice') }}" class="submenu-link text-info fw-bold"><i class="bi bi-stars me-1"></i> Cargar Factura Compra (IA)</a>
                        <a href="{{ route('empresa.ai.price-list') }}" class="submenu-link text-warning fw-bold"><i class="bi bi-lightning-charge-fill me-1"></i> Lista de Precios IA (Lotes)</a>
                    </div>
                </div>
            </div>
        @endif

        {{-- INTERNACIÓN (HOSPITAL) --}}
        @if($config?->mod_internaciones)
            <div onclick="window.location='{{ route('empresa.hospitalization.dashboard') }}'" class="nav-link-item" style="cursor: pointer;">
                <i class="bi bi-hospital" style="color: #10b981;"></i>
                <span class="nav-icon-label text-center">Internación</span>
                <div class="floating-balloon" onclick="event.stopPropagation()" style="width: 280px;">
                    <h6>🏥 HOSPITALIZACIÓN</h6>
                    <div class="submenu-list">
                        <a href="{{ route('empresa.hospitalization.dashboard') }}" class="submenu-link text-success"><i class="bi bi-grid-3x3-gap-fill me-1"></i> Mapa de Camas</a>
                        <a href="{{ route('empresa.hospitalization.rooms') }}" class="submenu-link"><i class="bi bi-door-open-fill me-1"></i> Habitaciones y Camas</a>
                        <a href="{{ route('empresa.hospitalization.index') }}" class="submenu-link"><i class="bi bi-clock-history me-1"></i> Historial Clínico</a>
                        <hr class="my-1 border-white border-opacity-10">
                        <a href="{{ route('empresa.hospitalization.billing') }}" class="submenu-link text-info fw-bold"><i class="bi bi-receipt-cutoff me-1"></i> Facturación & Costos</a>
                    </div>
                </div>
            </div>
        @endif

        {{-- SECTOR DE INTELIGENCIA ARTIFICIAL (IA) --}}
        <div onclick="window.location='{{ route('empresa.ai.index') }}'" class="nav-link-item {{ Route::is('empresa.ai.*') ? 'active' : '' }}" style="cursor: pointer;">
            <i class="bi bi-cpu" style="color: #a855f7;"></i>
            <span class="nav-icon-label text-center" style="color: #c084fc;">Sector IA</span>
            <div class="floating-balloon" onclick="event.stopPropagation()" style="width: 325px;">
                <h6 style="color: #c084fc;">🤖 SECTOR INTELIGENCIA ARTIFICIAL</h6>
                <div class="submenu-list">
                    <a href="{{ route('empresa.ai.index') }}" class="submenu-link fw-bold text-white"><i class="bi bi-stars me-1 text-warning"></i> Panel Central de IA</a>
                    @if($esAdminEmpresa || ($user->sub_role ?? '') === 'empleado')
                        <a href="{{ route('empresa.ai.import-patients') }}" class="submenu-link text-info"><i class="bi bi-file-earmark-spreadsheet me-1"></i> Carga de Pacientes con IA</a>
                    @endif
                    @if($esAdminEmpresa || $esOdontoNav)
                        <a href="{{ route('empresa.ai.scan-odontogram') }}" class="submenu-link text-warning"><i class="bi bi-camera-fill me-1"></i> Escaneo de Odontogramas Antiguos</a>
                    @endif
                    @if($esAdminEmpresa || $config?->mod_farmacia)
                        <hr class="my-1 border-white border-opacity-10">
                        <a href="{{ route('empresa.ai.purchase-invoice') }}" class="submenu-link text-success fw-bold"><i class="bi bi-receipt-cutoff me-1"></i> Facturas de Compra IA (Farmacia)</a>
                        <a href="{{ route('empresa.ai.price-list') }}" class="submenu-link text-info fw-bold"><i class="bi bi-list-ol me-1"></i> Listas de Precios IA (Por Lotes)</a>
                    @endif
                </div>
            </div>
        </div>

        {{-- REPORTES (SOLO ADMIN) --}}
        @if($esAdminEmpresa)
        <div onclick="window.location='{{ route('empresa.reportes.panel') }}'" class="nav-link-item" style="cursor: pointer;">
            <i class="bi bi-bar-chart-line" style="color: #adb5bd;"></i>
            <span class="nav-icon-label">Reportes</span>
            <div class="floating-balloon" onclick="event.stopPropagation()">
                <h6>📊 INTELIGENCIA</h6>
                <div class="submenu-list">
                    <a href="{{ route('empresa.reportes.panel') }}" class="submenu-link">📈 Dashboard Global</a>
                    <a href="{{ route('empresa.reportes.caja_diaria') }}" class="submenu-link">💵 Auditoría de Caja</a>
                    <a href="{{ route('empresa.reportes.rentabilidad') }}" class="submenu-link">💎 Rentabilidad</a>
                </div>
            </div>
        </div>

        {{-- AJUSTES (SOLO ADMIN) --}}
        <div onclick="window.location='{{ route('empresa.configuracion.index') }}'" class="nav-link-item" style="cursor: pointer;">
            <i class="bi bi-gear" style="color: #f1f5f9;"></i>
            <span class="nav-icon-label">Ajustes</span>
            <div class="floating-balloon" onclick="event.stopPropagation()">
                <h6>⚙️ AJUSTES DE APP</h6>
                <div class="submenu-list">
                    <a href="{{ route('empresa.configuracion.index') }}" class="submenu-link">🛠️ Configurar App</a>
                    <a href="{{ route('empresa.backup.index') }}" class="submenu-link">🛡️ Bóveda de Backups</a>
                    <a href="{{ route('empresa.soporte.index') }}" class="submenu-link text-warning fw-bold">🎫 Generar Ticket</a>
                </div>
            </div>
        </div>
        @endif

        <div class="mt-auto px-2 pb-3">
             <a href="{{ route('logout.get') }}" class="text-danger d-flex flex-column align-items-center text-decoration-none py-2" style="border: 1px solid rgba(220,53,69,0.3); border-radius: 12px;">
                <i class="bi bi-power fs-4"></i>
                <span class="nav-icon-label x-small">SALIR</span>
            </a>
        </div>
    </div>
</div>
@endif


<div id="main-content">
    <div class="top-bar" style="{{ isset($posMode) ? 'left: 0;' : '' }}">
        <div class="d-flex align-items-center gap-3">
            @if(isset($posMode))
                <a href="{{ route('empresa.dashboard') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-bold d-flex align-items-center gap-2">
                    <i class="bi bi-grid-fill"></i> PANEL DE GESTIÓN
                </a>
                <h4 class="mb-0 fw-bold ms-2">📦 Terminal de Ventas (POS)</h4>
            @else
                <h4 class="mb-0 fw-bold d-none d-md-block">{{ $empresa?->nombre_comercial ?? $platformName }}</h4>
                {{-- Novedades con Contraste Blindado en Claro y Oscuro --}}
                <a href="{{ route('empresa.novedades') }}" class="btn btn-sm btn-outline-primary btn-novedades-top rounded-pill px-3 ms-2 d-none d-lg-flex align-items-center gap-2 fw-bold" style="font-size: 0.72rem; border-color: var(--color-primario)60; color: var(--color-primario);">
                    <span class="d-flex align-items-center justify-content-center bg-primary rounded-circle" style="width: 8px; height: 8px; background-color: var(--color-primario) !important;"></span>
                    Novedades v2.7
                </a>
            @endif
        </div>

        <div class="d-flex align-items-center gap-3">
            @if(!isset($posMode) && (in_array($user->role, ['empresa', 'owner'], true) || $user->can_sell))
                <a href="{{ route('empresa.pos.index') }}" class="btn btn-success btn-sm fw-bold px-3 shadow-sm d-none d-md-flex align-items-center gap-2" title="Abrir Punto de Venta / Caja">
                    <i class="bi bi-pc-display"></i>
                    {{ ($config?->mod_farmacia || $config?->mod_turnos) ? 'CAJA / COSEGUROS' : 'PUNTO DE VENTA (POS)' }}
                </a>
            @elseif(!isset($posMode) && ($user->especialidad_clinica_efectiva ?? '') === 'odontologia')
                {{-- Acceso rápido en barra superior para odontólogos --}}
                <a href="{{ route('empresa.medical_records.create') }}" class="btn btn-primary btn-sm fw-bold px-3 shadow-sm d-none d-md-flex align-items-center gap-2 rounded-pill">
                    🦷 ABRIR ODONTOGRAMA / CONSULTA
                </a>
            @endif

            {{-- SWITCH DE PERSPECTIVA CLÍNICA EN VIVO (EXCLUSIVO OWNER / DIRECTOR DE CLÍNICA) --}}
            @if(!isset($posMode) && $user->puedeSimularVistaClinica() && ($config?->mod_hce || $config?->mod_turnos))
                @php
                    $vistaSimuladaActual = session('owner_vista_clinica', '');
                    $hayVistaSimulada = $vistaSimuladaActual !== '';
                @endphp
                <div class="d-flex align-items-center gap-1 rounded-pill px-2 py-1 shadow-sm"
                     style="background: {{ $hayVistaSimulada ? 'linear-gradient(135deg, #0284c7, #2563eb)' : '#0f172a' }}; border: 1.5px solid {{ $hayVistaSimulada ? '#7dd3fc' : '#334155' }};"
                     title="Control Owner: cambia en vivo la vista de especialidad para auditar qué ve cada profesional">
                    <span class="small fw-bold ps-1 d-none d-xl-inline" style="color: #ffffff; font-size: 0.72rem; white-space: nowrap;">👁️ Vista:</span>
                    <select id="ownerClinicalViewSwitcher"
                            onchange="cambiarVistaClinicaOwner(this.value)"
                            class="form-select form-select-sm border-0 fw-bold py-0 ps-1 pe-4 rounded-pill"
                            style="background-color: transparent !important; color: #ffffff !important; font-size: 0.75rem; max-width: 175px; cursor: pointer; box-shadow: none;">
                        <option value="real" style="background:#0f172a; color:#ffffff;" {{ $vistaSimuladaActual === '' ? 'selected' : '' }}>🔄 Mi rol real</option>
                        <option value="clinica_general" style="background:#0f172a; color:#ffffff;" {{ $vistaSimuladaActual === 'clinica_general' ? 'selected' : '' }}>🩺 Médico Clínico</option>
                        <option value="odontologia" style="background:#0f172a; color:#ffffff;" {{ $vistaSimuladaActual === 'odontologia' ? 'selected' : '' }}>🦷 Odontólogo</option>
                        <option value="traumatologia" style="background:#0f172a; color:#ffffff;" {{ $vistaSimuladaActual === 'traumatologia' ? 'selected' : '' }}>🦴 Traumatólogo</option>
                        <option value="kinesiologia" style="background:#0f172a; color:#ffffff;" {{ $vistaSimuladaActual === 'kinesiologia' ? 'selected' : '' }}>🏃 Kinesiólogo</option>
                        <option value="cardiologia" style="background:#0f172a; color:#ffffff;" {{ $vistaSimuladaActual === 'cardiologia' ? 'selected' : '' }}>🫀 Cardiólogo</option>
                        <option value="recepcion" style="background:#0f172a; color:#ffffff;" {{ $vistaSimuladaActual === 'recepcion' ? 'selected' : '' }}>🏢 Recepcionista</option>
                        <option value="multi_especialidad" style="background:#0f172a; color:#ffffff;" {{ $vistaSimuladaActual === 'multi_especialidad' ? 'selected' : '' }}>👁️ Dirección (Todo)</option>
                    </select>
                </div>
                <script>
                    // Permite al Owner / Director alternar la perspectiva clínica en vivo sin usar etiquetas <form> en la barra superior
                    function cambiarVistaClinicaOwner(vista) {
                        fetch('{{ route("empresa.vista_clinica.switch") }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({ vista_clinica: vista })
                        }).finally(() => {
                            window.location.reload();
                        });
                    }
                </script>
            @endif

            {{-- BOTÓN INTERRUPTOR MODO OSCURO / MODO CLARO EN 1 CLIC --}}
            <button type="button" id="btnThemeToggle" onclick="alternarModoVisual()"
                    class="btn btn-sm btn-outline-secondary rounded-pill px-3 fw-bold d-flex align-items-center gap-1 shadow-sm"
                    title="Cambiar entre Modo Claro y Modo Oscuro">
                <span id="themeToggleIcon">🌙</span>
                <span id="themeToggleText" class="d-none d-sm-inline">Modo Oscuro</span>
            </button>

            {{-- BOTÓN REGRESAR A OWNER (MIMETIZACIÓN) --}}
            @if(session()->has('impersonator_id'))
                <a href="{{ route('owner.return-to-owner') }}" class="btn btn-warning btn-sm fw-bold px-3 shadow-sm d-flex align-items-center gap-2 animate__animated animate__pulse animate__infinite">
                    <i class="bi bi-person-badge-fill"></i>
                    VOLVER A MI PANEL
                </a>
            @endif

            {{-- NOTIFICACIONES DINÁMICAS --}}
            @php
                $totalNotif = ($lowStockCount ?? 0) + 1; // +1 por el backup (siempre presente como recordatorio)
            @endphp
            <div class="dropdown">
                <div class="position-relative cursor-pointer" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-bell fs-5 text-dark opacity-75"></i>
                    @if($totalNotif > 0)
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger border border-white shadow-sm" style="font-size: 0.65rem; padding: 0.3em 0.5em;">
                            {{ $totalNotif }}
                        </span>
                    @endif
                </div>
                <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 rounded-4 p-0 mt-3 overflow-hidden bg-black border border-secondary border-opacity-25" style="min-width: 320px;">
                    <li class="bg-dark bg-opacity-50 p-3 border-bottom border-secondary border-opacity-25">
                        <div class="d-flex justify-content-between align-items-center">
                            <h6 class="mb-0 fw-bold small text-uppercase text-white tracking-wider">Centro de Alertas</h6>
                            <span class="badge bg-primary text-white rounded-pill px-3" style="font-size: 0.6rem;">{{ $totalNotif }} ACTIVAS</span>
                        </div>
                    </li>
                    <li class="p-1">
                        {{-- ALERTA: STOCK BAJO --}}
                        @if(($lowStockCount ?? 0) > 0)
                            <a class="dropdown-item rounded-3 p-3 d-flex gap-3 align-items-center border-bottom border-secondary border-opacity-10 hover-bright" href="{{ route('empresa.stock.faltantes') }}">
                                <div class="bg-danger text-white rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="height: 40px; width: 40px; flex-shrink: 0;">
                                    <i class="bi bi-exclamation-triangle-fill"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="fw-bold small text-white">Stock Crítico</div>
                                    <div class="x-small text-white opacity-75">Hay <strong>{{ $lowStockCount }} artículos</strong> por debajo del mínimo.</div>
                                </div>
                                <i class="bi bi-chevron-right text-white opacity-25"></i>
                            </a>
                        @endif

                        {{-- ALERTA: BACKUP (ESTÁTICA PERO ÚTIL) --}}
                        <a class="dropdown-item rounded-3 p-3 d-flex gap-3 align-items-center hover-bright" href="{{ route('empresa.backup.index') }}">
                            <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="height: 40px; width: 40px; flex-shrink: 0;">
                                <i class="bi bi-shield-check"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div class="fw-bold small text-white">Bóveda de Seguridad</div>
                                <div class="x-small text-white opacity-75">Tu información está resguardada. Haz un backup manual aquí.</div>
                            </div>
                            <i class="bi bi-chevron-right text-white opacity-25"></i>
                        </a>
                    </li>
                    <li class="bg-dark bg-opacity-50 p-2 text-center border-top border-secondary border-opacity-25">
                        <a href="{{ route('empresa.dashboard') }}" class="x-small fw-bold text-white text-decoration-none opacity-75 hover-opacity-100">CERRAR PANEL</a>
                    </li>
                </ul>
            </div>

            <div class="dropdown">
                <div class="d-flex align-items-center gap-3 cursor-pointer" data-bs-toggle="dropdown" aria-expanded="false" style="cursor: pointer;">
                    <div class="text-end d-none d-md-block">
                        <div class="small fw-bold lh-1 text-dark">{{ $user->name }}</div>
                        <div class="x-small opacity-50">{{ $user->email }}</div>
                    </div>
                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold shadow-sm" style="width:42px; height:42px; font-size: 1.2rem; border: 3px solid rgba(255,255,255,0.8);">
                        {{ substr($user->name, 0, 1) }}
                    </div>
                </div>
                <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 rounded-4 p-2 mt-2" style="min-width: 220px;">
                    <li><h6 class="dropdown-header small text-uppercase fw-800 opacity-50">Mi Usuario</h6></li>
                    <li><a class="dropdown-item rounded-3 py-2" href="#"><i class="bi bi-person me-2"></i> Mi Perfil</a></li>
                    <li><a class="dropdown-item rounded-3 py-2" href="#"><i class="bi bi-bell me-2"></i> Mis Notificaciones</a></li>
                    <li><a class="dropdown-item rounded-3 py-2 fw-bold" href="javascript:void(0)" onclick="alternarModoVisual()"><i class="bi bi-moon-stars me-2 text-info"></i> <span id="themeMenuLabel">Cambiar a Modo Oscuro</span></a></li>
                    <li><a class="dropdown-item rounded-3 py-2" href="{{ route('password.edit') }}"><i class="bi bi-key me-2"></i> Cambiar Contraseña</a></li>
                    <li><a class="dropdown-item rounded-3 py-2" href="{{ route('empresa.configuracion.index') }}"><i class="bi bi-gear me-2"></i> Ajustes App</a></li>
                    <li><a class="dropdown-item rounded-3 py-2 text-warning fw-bold" href="{{ route('empresa.soporte.index') }}"><i class="bi bi-headset me-2"></i> Soporte / Tickets</a></li>
                    @if($user->role === 'owner')
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item rounded-3 py-2 text-primary fw-bold" href="{{ route('owner.dashboard') }}"><i class="bi bi-shield-check me-2"></i> Panel Owner</a></li>
                    @endif
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <a class="dropdown-item rounded-3 py-2 text-danger fw-bold" href="{{ route('logout.get') }}">
                            <i class="bi bi-power me-2"></i> Cerrar Sesión
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <style>
        .pulse-dot {
            width: 8px;
            height: 8px;
            background-color: var(--color-primario);
            border-radius: 50%;
            display: inline-block;
            box-shadow: 0 0 0 rgba(var(--color-primario-rgb), 0.4);
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(13, 110, 253, 0.4); }
            70% { box-shadow: 0 0 0 10px rgba(13, 110, 253, 0); }
            100% { box-shadow: 0 0 0 0 rgba(13, 110, 253, 0); }
        }
        .cursor-pointer { cursor: pointer; }

        @if(isset($posMode))
        #main-content { width: 100% !important; }
        .top-bar { left: 0 !important; width: 100% !important; }
        @endif
    </style>

    {{-- AREA DE TRABAJO (CONTENIDO REAL) --}}
    <main class="flex-grow-1" style="padding: 20px 30px 20px 30px;">
        @yield('content')
    </main>
</div> {{-- cierre #main-content --}}



{{-- ASISTENTE INTELIGENTE MULTIPOS (VENTANA MAESTRA AL INICIO PARA EVITAR DESPLAZAMIENTOS) --}}
<div id="helpPanel" class="multipos-window-pro shadow-lg" style="display:none; position:fixed; right:30px; top:90px; z-index:1000005;">
    <div class="multipos-header-pro d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-robot text-white"></i>
            <h6 class="mb-0 fw-bold small text-uppercase tracking-wider text-white">Centro de Ayuda {{ $platformName ?? 'OmniPOS' }}</h6>
        </div>
        <div class="d-flex align-items-center gap-1">
            <button class="btn-multipos-tool" id="btnEditHelp" title="Editar Manual"><i class="bi bi-pencil-square"></i></button>
            <button class="btn-multipos-tool" onclick="openHelp()" title="Cerrar"><i class="bi bi-x-lg"></i></button>
        </div>
    </div>
    
    <div class="multipos-body-pro" id="helpContentArea">
        {{-- Contenido --}}
    </div>

    {{-- ZONA DE EDICIÓN --}}
    <div id="helpEditorArea" style="display:none;" class="p-3 bg-white text-dark">
        <div class="mb-2">
            <label class="x-small fw-bold text-muted text-uppercase mb-1">Título del Manual</label>
            <input type="text" id="editHelpTitle" class="form-control form-control-sm border-secondary fw-bold" placeholder="Ej: Guía de Ventas...">
        </div>
        <div id="summernoteHelp"></div>
        <div class="mt-3">
            <label class="x-small fw-bold text-muted text-uppercase mb-1">URL de Video (Youtube)</label>
            <input type="text" id="editHelpVideo" class="form-control form-control-sm border-secondary x-small" placeholder="https://www.youtube.com/watch?v=...">
        </div>
        <div class="d-flex justify-content-end gap-2 mt-3 pt-2 border-top">
            <button class="btn btn-sm btn-light border fw-bold" onclick="cancelEditHelp()">CANCELAR</button>
            <button class="btn btn-sm btn-primary fw-bold px-4" onclick="saveHelpContent()">GUARDAR CAMBIOS</button>
        </div>
    </div>

    <div class="arti-footer-pro">
        Ruta operativa: <span class="fw-bold" style="color: var(--color-primario);">{{ Route::currentRouteName() }}</span>
    </div>
</div>

{{-- BOTÓN MÁGICO DE AYUDA --}}
<div id="help-trigger-fixed" onclick="openHelp()" style="cursor:pointer;"><i class="bi bi-magic"></i></div>

<style>
    #help-trigger-fixed {
        position: fixed;
        bottom: 25px;
        right: 25px;
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, var(--color-primario), #333);
        color: white;
        border-radius: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
        cursor: pointer;
        z-index: 1000001;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        border: 2px solid rgba(255,255,255,0.2);
        backdrop-filter: blur(10px);
    }
    #help-trigger-fixed:hover {
        transform: scale(1.1) rotate(15deg);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
    }

    .multipos-window-pro {
        position: fixed;
        right: 30px;
        top: 90px;
        width: 450px;
        height: 650px;
        min-width: 300px;
        min-height: 200px;
        background: rgba(255, 255, 255, 0.98);
        backdrop-filter: blur(25px);
        -webkit-backdrop-filter: blur(25px);
        border: 1px solid rgba(0, 0, 0, 0.1);
        border-radius: 20px;
        z-index: 1000005;
        display: none;
        flex-direction: column;
        color: #333;
        box-shadow: 0 25px 80px rgba(0,0,0,0.15);
    }

    .multipos-header-pro {
        padding: 15px 22px;
        background: var(--color-primario);
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        cursor: move;
        border-radius: 20px 20px 0 0;
        color: #fff;
    }

    /* TIRADORES DE REDIMENSIONADO */
    .ui-resizable-handle { 
        z-index: 1000006 !important; 
        opacity: 0.5;
        transition: opacity 0.2s;
        background: transparent !important;
    }
    .ui-resizable-handle:hover { opacity: 1; }
    
    .ui-resizable-e { width: 10px !important; right: -5px !important; cursor: ew-resize !important; }
    .ui-resizable-s { height: 10px !important; bottom: -5px !important; cursor: ns-resize !important; }

    .btn-multipos-tool {
        background: transparent;
        border: none;
        color: rgba(255,255,255,0.8);
        font-size: 1.2rem;
        cursor: pointer;
        padding: 0 8px;
        transition: all 0.2s;
    }
    .btn-multipos-tool:hover { color: #fff; transform: scale(1.2); }

    .multipos-body-pro {
        flex-grow: 1;
        overflow-y: auto;
        padding: 25px;
        line-height: 1.6;
        color: #475569;
    }

    .multipos-footer-pro {
        padding: 12px 25px;
        background: #f8fafc;
        font-size: 0.75rem;
        border-top: 1px solid rgba(0, 0, 0, 0.05);
        border-radius: 0 0 20px 20px;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    #helpEditorArea {
        border-radius: 0 0 20px 20px;
        flex-grow: 1;
        overflow-y: auto;
        background: #f8fafc !important;
        color: #000 !important;
    }

    .arti-footer-pro {
        padding: 10px 20px;
        text-align: center;
        border-top: 1px solid rgba(0,0,0,0.05);
        font-size: 10px;
        color: #94a3b8;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .manual-body h1, .manual-body h2, .manual-body h3, .manual-body h4 { color: var(--color-primario) !important; margin-top: 1.2rem; font-weight: 800; }
    .manual-body img { max-width: 100%; border-radius: 12px; margin: 15px 0; border: 1px solid rgba(0,0,0,0.1); }
</style>

{{-- LIBRERIAS MASTER --}}
<link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    /* FORZAR VISIBILIDAD Y AGARRE DE REDIMENSIONADO */
    .ui-resizable-handle { 
        z-index: 1000006 !important; 
        background: transparent !important;
    }
    .ui-resizable-e { width: 10px !important; right: -5px !important; }
    .ui-resizable-s { height: 10px !important; bottom: -5px !important; }
    .ui-resizable-w { width: 10px !important; left: -5px !important; }
    .ui-resizable-n { height: 10px !important; top: -5px !important; }
    .ui-resizable-se { 
        width: 20px !important; height: 20px !important; 
        right: 0 !important; bottom: 0 !important; 
        background: linear-gradient(135deg, transparent 50%, var(--color-primario) 50%) !important;
        opacity: 0.5;
        border-bottom-right-radius: 18px;
    }
    .ui-resizable-se:hover { opacity: 1; }
</style>

<script>
    const userRole = "{{ auth()->user()->role }}";
    const isImpersonated = {{ session('impersonator_id') ? 'true' : 'false' }};

    $(function() {
        // HABILITAR ARRASTRE Y REDIMENSIONADO TOTAL (LIBRE)
        $("#helpPanel").draggable({ 
            handle: ".multipos-header-pro", 
            containment: "window",
            scroll: false 
        }).resizable({ 
            minWidth: 350, 
            minHeight: 250, 
            handles: "all",
            resize: function(event, ui) {
                const editor = $('#summernoteHelp');
                if (editor.next('.note-editor').length) {
                    const newHeight = ui.size.height - 280;
                    editor.summernote('height', newHeight > 100 ? newHeight : 100);
                }
            }
        });
    });

    // Variable global para rastrear el contexto (Ruta + Pestaña si existe)
    let currentContext = '{{ Route::currentRouteName() }}';

    function updateContext() {
        const route = '{{ Route::currentRouteName() }}';
        // Detectar si hay una pestaña activa de Bootstrap
        const activeTab = document.querySelector('.nav-link.active[data-bs-toggle="tab"]');
        const tabId = activeTab ? activeTab.getAttribute('data-bs-target').replace('#', '') : null;
        
        currentContext = tabId ? `${route}__${tabId}` : route;
        return currentContext;
    }

    function openHelp() {
        const panel = $("#helpPanel");
        if (panel.is(':visible')) {
            panel.fadeOut(200);
        } else {
            panel.fadeIn(200).css('display', 'flex');
            fetchHelpContent();
        }
    }

    function fetchHelpContent() {
        const context = updateContext();
        const area = $("#helpContentArea");
        area.html('<div class="text-center py-5"><div class="spinner-border text-primary spinner-border-sm"></div><p class="mt-2 text-muted x-small">MultiPOS está pensando...</p></div>');
        $("#btnEditHelp").addClass('d-none');

        $.get(`/help/fetch?route=${context}`, function(res) {
            if(res.success && res.data) {
                if(userRole === 'owner' || isImpersonated) $("#btnEditHelp").removeClass('d-none');
                
                let videoHtml = "";
                if(res.data.video_url) {
                    let embed = res.data.video_url.replace("watch?v=", "embed/");
                    videoHtml = `<div class="mt-4 border rounded-4 overflow-hidden shadow-sm"><iframe width="100%" height="220" src="${embed}" frameborder="0" allowfullscreen></iframe></div>`;
                }

                area.html(`
                    <h3 class="fw-bold mb-3" style="color:var(--color-primario);">${res.data.title}</h3>
                    <div class="manual-body small">${res.data.content}</div>
                    ${videoHtml}
                `);
            } else {
                area.html(`
                    <div class="text-center py-5 opacity-40">
                        <i class="bi bi-robot fs-1"></i>
                        <p class="mt-2 mb-0 fw-bold">No hay instrucciones registradas para esta sección.</p>
                        ${(userRole === 'owner' || userRole === 'revendedor' || userRole === 'reseller' || isImpersonated) ? '<button class="btn btn-sm btn-primary rounded-pill px-4 mt-3" onclick="activateEditor()">REGISTRAR MANUAL</button>' : ''}
                    </div>
                `);
            }
        });
    }

    function activateEditor() {
        const context = updateContext();
        $("#helpContentArea").hide();
        $("#helpEditorArea").show();
        const currentTitle = $("#helpContentArea h3").text() || "Manual de " + context;
        const currentContent = $("#helpContentArea .manual-body").html() || "";
        const panelHeight = $("#helpPanel").height();

        $("#editHelpTitle").val(currentTitle);
        $('#summernoteHelp').summernote({ 
            height: panelHeight - 350, 
            lang: 'es-ES',
            placeholder: 'Escribe aquí las instrucciones maestras...',
            toolbar: [
                ['style', ['style', 'bold', 'italic', 'underline', 'clear']],
                ['font', ['strikethrough', 'superscript', 'subscript']],
                ['fontsize', ['fontsize']],
                ['color', ['color']],
                ['para', ['ul', 'ol', 'paragraph', 'height']],
                ['table', ['table']],
                ['insert', ['link', 'picture', 'video', 'hr']],
                ['view', ['fullscreen', 'codeview', 'help']]
            ]
        });
        $('#summernoteHelp').summernote('code', currentContent);
    }

    function cancelEditHelp() {
        $("#helpContentArea").show();
        $("#helpEditorArea").hide();
        $('#summernoteHelp').summernote('destroy');
    }

    function saveHelpContent() {
        const context = updateContext();
        const title = $("#editHelpTitle").val();
        const content = $('#summernoteHelp').summernote('code');
        const video = $("#editHelpVideo").val();

        if(!title || !content) {
            Swal.fire({ icon: 'warning', title: 'Arti necesita datos', text: 'Por favor completa título y contenido.', toast: true, position: 'top-end', showConfirmButton: false, timer: 3000 });
            return;
        }

        $.post('/help/save', {
            _token: "{{ csrf_token() }}",
            route_name: context,
            title: title,
            content: content,
            video_url: video
        }, function(res) {
            if(res.success) {
                Swal.fire({ icon: 'success', title: '¡Manual Guardado!', toast: true, position: 'top-end', showConfirmButton: false, timer: 2500 });
                cancelEditHelp();
                fetchHelpContent();
            }
        });
    }

    $("#btnEditHelp").on('click', activateEditor);

    // Listener para cambios de pestaña: si el panel de ayuda está abierto, se actualiza el contenido
    $(document).on('shown.bs.tab', 'button[data-bs-toggle="tab"]', function (e) {
        if ($("#helpPanel").is(':visible')) {
            fetchHelpContent();
        }
    });

    // JS para posicionar los globos flotantes
    document.querySelectorAll('.nav-link-item').forEach(item => {
        item.addEventListener('mouseenter', function() {
            const balloon = this.querySelector('.floating-balloon');
            if(balloon) {
                const rect = this.getBoundingClientRect();
                balloon.style.top = (rect.top + (rect.height / 2)) + 'px';
            }
        });
    });
    // =========================================================================
    // INTERRUPTOR GLOBAL DE MODO OSCURO / MODO CLARO (PERSISTENTE EN NAVEGADOR)
    // =========================================================================
    function aplicarModoVisual(esOscuro) {
        document.body.classList.toggle('dark-mode', esOscuro);
        document.documentElement.setAttribute('data-theme', esOscuro ? 'dark' : 'light');

        const icon = document.getElementById('themeToggleIcon');
        const text = document.getElementById('themeToggleText');
        const btn  = document.getElementById('btnThemeToggle');
        const menuLabel = document.getElementById('themeMenuLabel');

        if (icon) icon.textContent = esOscuro ? '☀️' : '🌙';
        if (text) text.textContent = esOscuro ? 'Modo Claro' : 'Modo Oscuro';
        if (menuLabel) menuLabel.textContent = esOscuro ? 'Cambiar a Modo Claro' : 'Cambiar a Modo Oscuro';
        if (btn) {
            btn.className = esOscuro
                ? 'btn btn-sm theme-btn-dark-state rounded-pill px-3 fw-bold d-flex align-items-center gap-1 shadow-sm'
                : 'btn btn-sm theme-btn-light-state rounded-pill px-3 fw-bold d-flex align-items-center gap-1 shadow-sm';
        }
    }

    function alternarModoVisual() {
        const nuevoOscuro = !document.body.classList.contains('dark-mode');
        localStorage.setItem('salud_theme_mode', nuevoOscuro ? 'dark' : 'light');
        aplicarModoVisual(nuevoOscuro);
    }

    // Restaurar preferencia guardada del usuario al cargar cada pantalla
    (function inicializarTemaVisual() {
        const guardado = localStorage.getItem('salud_theme_mode');
        const porDefectoServidor = {{ $modoOscuro ? 'true' : 'false' }};
        const usarOscuro = guardado ? (guardado === 'dark') : porDefectoServidor;
        aplicarModoVisual(usarOscuro);
    })();
</script>

@yield('scripts')
@stack('scripts')
</body>
</html>
