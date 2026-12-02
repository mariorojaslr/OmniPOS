<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OmniHealth | Plataforma Integral para Clínicas, Hospitales y Consultorios</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        /* =====================================================================
         * VARIABLES VISUALES DE ALTO CONTRASTE (MODO OSCURO CLÍNICO PREMIUM)
         * Fondo oscuro profundo (#0b0f19) con tipografía blanca nítida (#ffffff)
         * ===================================================================== */
        :root {
            --color-primario: #0ea5e9;
            --color-acento: #10b981;
            --bg-deep: #0b0f19;
            --bg-surface: #111827;
            --bg-card: #161f33;
            --border-soft: rgba(255, 255, 255, 0.12);
            --text-main: #ffffff;
            --text-muted-light: #cbd5e1;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-deep);
            color: var(--text-main);
            overflow-x: hidden;
        }

        /* BARRA DE NAVEGACIÓN FIJA */
        .navbar-health {
            background: rgba(11, 15, 25, 0.92);
            backdrop-filter: blur(18px);
            border-bottom: 1px solid var(--border-soft);
        }

        /* SECCIÓN PRINCIPAL (HERO CLÍNICO) */
        .hero-health {
            position: relative;
            min-height: 92vh;
            padding: 130px 0 80px;
            display: flex;
            align-items: center;
            background:
                radial-gradient(circle at 18% 25%, rgba(14, 165, 233, 0.18), transparent 42%),
                radial-gradient(circle at 82% 75%, rgba(16, 185, 129, 0.15), transparent 45%),
                linear-gradient(180deg, #0b0f19 0%, #0f172a 100%);
            border-bottom: 1px solid var(--border-soft);
        }

        .hero-title {
            font-size: clamp(2.4rem, 5vw, 4.4rem);
            font-weight: 800;
            line-height: 1.08;
            letter-spacing: -1.5px;
            color: #ffffff;
        }

        .hero-highlight {
            background: linear-gradient(90deg, #38bdf8, #34d399);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero-subtitle {
            font-size: clamp(1.05rem, 1.5vw, 1.3rem);
            color: var(--text-muted-light);
            line-height: 1.65;
        }

        .hero-image-frame {
            border-radius: 26px;
            overflow: hidden;
            border: 1px solid rgba(56, 189, 248, 0.3);
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.65);
            background: #0f172a;
        }

        /* TARJETAS DE SOLUCIONES Y MÓDULOS */
        .section-block {
            padding: 90px 0;
            border-bottom: 1px solid var(--border-soft);
        }

        .section-title {
            font-size: clamp(1.9rem, 3.2vw, 2.9rem);
            font-weight: 800;
            color: #ffffff;
        }

        .section-subtitle {
            color: var(--text-muted-light);
            font-size: 1.1rem;
            line-height: 1.6;
        }

        .module-card {
            background: var(--bg-card);
            border: 1px solid var(--border-soft);
            border-radius: 22px;
            padding: 28px;
            height: 100%;
            transition: transform 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease;
        }

        .module-card:hover {
            transform: translateY(-5px);
            border-color: rgba(56, 189, 248, 0.55);
            box-shadow: 0 18px 40px rgba(0, 0, 0, 0.45);
        }

        .module-icon {
            width: 54px;
            height: 54px;
            border-radius: 15px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.55rem;
            margin-bottom: 18px;
        }

        /* TARJETAS DE PLANES ACOTADOS */
        .plan-card {
            background: var(--bg-card);
            border: 1px solid var(--border-soft);
            border-radius: 24px;
            padding: 30px 26px;
            height: 100%;
            display: flex;
            flex-direction: column;
            transition: transform 0.25s ease, border-color 0.25s ease;
        }

        .plan-card:hover {
            transform: translateY(-6px);
            border-color: rgba(56, 189, 248, 0.6);
        }

        .plan-card-featured {
            background: linear-gradient(180deg, rgba(14, 165, 233, 0.14) 0%, #161f33 48%);
            border: 2px solid #38bdf8;
            box-shadow: 0 20px 50px rgba(14, 165, 233, 0.18);
        }

        .plan-price {
            font-size: 2.15rem;
            font-weight: 800;
            color: #34d399;
            line-height: 1.1;
        }

        .plan-spec-list {
            list-style: none;
            padding: 0;
            margin: 18px 0 24px;
        }

        .plan-spec-list li {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 7px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.07);
            font-size: 0.93rem;
            color: #f1f5f9;
        }

        .plan-spec-list li:last-child {
            border-bottom: none;
        }

        .btn-cta-primary {
            background: linear-gradient(135deg, #0ea5e9, #10b981);
            border: none;
            color: #ffffff;
            font-weight: 800;
            padding: 14px 30px;
            border-radius: 999px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .btn-cta-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 28px rgba(14, 165, 233, 0.35);
            color: #ffffff;
        }

        .badge-neon-blue {
            background: rgba(14, 165, 233, 0.16);
            color: #7dd3fc;
            border: 1px solid rgba(56, 189, 248, 0.35);
        }

        .badge-neon-green {
            background: rgba(16, 185, 129, 0.16);
            color: #6ee7b7;
            border: 1px solid rgba(52, 211, 153, 0.35);
        }

        .text-soft {
            color: var(--text-muted-light);
        }
    </style>
</head>
<body>

    {{-- BARRA DE NAVEGACIÓN PRINCIPAL --}}
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top navbar-health py-3">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="#">
                <img src="{{ asset('images/logo_omnipos.png') }}" alt="OmniHealth" style="height: 38px;">
                <div class="lh-1">
                    <span class="fw-extrabold fs-5 text-white d-block">OMNIHEALTH</span>
                    <small class="text-info fw-semibold" style="font-size: 0.68rem; letter-spacing: 1px;">CLÍNICAS, HOSPITALES Y CONSULTORIOS</small>
                </div>
            </a>

            <button class="navbar-toggler border-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#navHealthMenu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navHealthMenu">
                <ul class="navbar-nav mx-auto gap-lg-3 my-3 my-lg-0">
                    <li class="nav-item"><a class="nav-link text-white fw-semibold" href="#modulos">Módulos Clínicos</a></li>
                    <li class="nav-item"><a class="nav-link text-white fw-semibold" href="#infraestructura">Doble Servidor e IA</a></li>
                    <li class="nav-item"><a class="nav-link text-white fw-semibold" href="#planes">Planes y Precios</a></li>
                    <li class="nav-item"><a class="nav-link text-info fw-bold" href="{{ route('portal.turnero.demo_size', ['pulgadas' => '32']) }}" target="_blank">📺 Ver TV Demo</a></li>
                </ul>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('login') }}" class="btn btn-outline-light rounded-pill px-4 fw-bold">Ingresar</a>
                    <a href="{{ route('demo.mode') }}" class="btn btn-info text-dark rounded-pill px-4 fw-bold">Demo en Vivo</a>
                </div>
            </div>
        </div>
    </nav>

    {{-- HERO PRINCIPAL ESPECIALIZADO EN SALUD --}}
    <section class="hero-health">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <span class="badge badge-neon-green rounded-pill px-3 py-2 fw-bold mb-4">
                        <i class="bi bi-hospital me-1"></i> PLATAFORMA MULTIEMPRESA PARA SALUD
                    </span>
                    <h1 class="hero-title mb-4">
                        Gestión Integral para <span class="hero-highlight">Clínicas, Hospitales y Consultorios</span>
                    </h1>
                    <p class="hero-subtitle mb-4">
                        Centralizá turnos web 24/7, recepción con escaneo de estudios, <strong>Monitor Smart TV de Sala</strong> con llamado por voz y fader de audio, Historia Clínica Electrónica multi-especialidad, Obras Sociales e Inteligencia Artificial en una sola plataforma segura.
                    </p>
                    <div class="d-flex flex-wrap gap-3 mb-4">
                        <a href="#planes" class="btn btn-cta-primary">
                            <i class="bi bi-grid-1x2-fill me-2"></i>Ver Planes y Capacidades
                        </a>
                        <a href="{{ route('demo.mode') }}" class="btn btn-outline-light rounded-pill px-4 py-3 fw-bold">
                            <i class="bi bi-play-circle me-2"></i>Probar Demo Clínica
                        </a>
                    </div>
                    <div class="d-flex flex-wrap gap-4 pt-2 text-soft small">
                        <span><i class="bi bi-check-circle-fill text-success me-1"></i> Consultorios particulares (1 a 3 médicos)</span>
                        <span><i class="bi bi-check-circle-fill text-success me-1"></i> Policlínicas sindicales</span>
                        <span><i class="bi bi-check-circle-fill text-success me-1"></i> Sanatorios y hospitales</span>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="hero-image-frame">
                        <img src="{{ asset('images/h_health.png') }}" alt="Plataforma Clínica OmniHealth" class="img-fluid w-100">
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- MÓDULOS CLÍNICOS PRINCIPALES --}}
    <section id="modulos" class="section-block" style="background: #0f172a;">
        <div class="container">
            <div class="text-center mx-auto mb-5" style="max-width: 780px;">
                <span class="badge badge-neon-blue rounded-pill px-3 py-2 fw-bold mb-3">ECOSISTEMA MÉDICO COMPLETO</span>
                <h2 class="section-title mb-3">Todo el circuito del paciente, sin papel y sin fricción</h2>
                <p class="section-subtitle mb-0">
                    Cada especialidad trabaja en su entorno limpio y personalizado, mientras la Historia Clínica Única resguarda toda la trazabilidad de punta a punta.
                </p>
            </div>

            <div class="row g-4">
                {{-- Módulo 1: HCE Multi-Especialidad --}}
                <div class="col-md-6 col-lg-4">
                    <div class="module-card">
                        <div class="module-icon bg-primary bg-opacity-25 text-info"><i class="bi bi-file-medical-fill"></i></div>
                        <h5 class="fw-bold text-white mb-2">Historia Clínica Unificada</h5>
                        <p class="text-soft small mb-0">
                            Clínica Médica, <strong>Odontograma Interactivo FDI</strong>, Cardiología (ECG, NYHA, FEVI) y Kinesiología (escala EVA y movilidad). Acceso interdisciplinario bajo demanda en solo lectura sin recargar la pantalla.
                        </p>
                    </div>
                </div>

                {{-- Módulo 2: Perfil Farmacológico Inteligente --}}
                <div class="col-md-6 col-lg-4">
                    <div class="module-card">
                        <div class="module-icon bg-success bg-opacity-25 text-success"><i class="bi bi-capsule-pill"></i></div>
                        <h5 class="fw-bold text-white mb-2">Medicación Crónica vs Temporal</h5>
                        <p class="text-soft small mb-0">
                            Diferenciación automática entre fármacos permanentes y tratamientos agudos con duración en días y fecha de finalización. Visibilidad transversal de recetas entre especialistas para máxima seguridad del paciente.
                        </p>
                    </div>
                </div>

                {{-- Módulo 3: Monitor Smart TV de Sala --}}
                <div class="col-md-6 col-lg-4">
                    <div class="module-card">
                        <div class="module-icon bg-warning bg-opacity-25 text-warning"><i class="bi bi-tv-fill"></i></div>
                        <h5 class="fw-bold text-white mb-2">Monitor Smart TV con Fader de Audio</h5>
                        <p class="text-soft small mb-0">
                            Llamador de pacientes en televisor con acceso corto sin contraseñas, calibrado para <strong>32", 40", 50" y 55"+</strong>. Atenúa suavemente la música ambiental, emite el llamado por voz y vuelve a subir el audio solo.
                        </p>
                    </div>
                </div>

                {{-- Módulo 4: Recepción, Turnos y Multi-Obra Social --}}
                <div class="col-md-6 col-lg-4">
                    <div class="module-card">
                        <div class="module-icon bg-info bg-opacity-25 text-info"><i class="bi bi-calendar2-check-fill"></i></div>
                        <h5 class="fw-bold text-white mb-2">Turnos 24/7 y Multi-Obra Social</h5>
                        <p class="text-soft small mb-0">
                            Agenda web, recepción con check-in y escaneo de estudios, programación de próximos turnos por médico o asistente con autoría registrada, obras sociales múltiples (PAMI, sindicatos, prepagas) y membresías privadas.
                        </p>
                    </div>
                </div>

                {{-- Módulo 5: Inteligencia Artificial Clínica --}}
                <div class="col-md-6 col-lg-4">
                    <div class="module-card">
                        <div class="module-icon bg-danger bg-opacity-25 text-danger"><i class="bi bi-cpu-fill"></i></div>
                        <h5 class="fw-bold text-white mb-2">Inteligencia Artificial Aplicada</h5>
                        <p class="text-soft small mb-0">
                            Migración y normalización automática de padrones históricos, escaneo visual de odontogramas en papel, alertas cromáticas de signos vitales e interconsulta privada confidencial para el profesional.
                        </p>
                    </div>
                </div>

                {{-- Módulo 6: Módulos Switchables por Institución --}}
                <div class="col-md-6 col-lg-4">
                    <div class="module-card">
                        <div class="module-icon bg-secondary bg-opacity-25 text-light"><i class="bi bi-sliders"></i></div>
                        <h5 class="fw-bold text-white mb-2">Arquitectura Modular Activable</h5>
                        <p class="text-soft small mb-0">
                            Activá o desactivá módulos según tu institución: <strong>Internación y Camas</strong>, <strong>Farmacia Interna</strong>, Odontograma, Certificados Médicos con QR verificable y branding propio con logo y colores.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ARQUITECTURA DE DOBLE SERVIDOR (SIN MENCIONAR PROVEEDORES INTERNOS) --}}
    <section id="infraestructura" class="section-block" style="background: #0b0f19;">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-7">
                    <span class="badge badge-neon-green rounded-pill px-3 py-2 fw-bold mb-3">INFRAESTRUCTURA CLÍNICA DEDICADA</span>
                    <h2 class="section-title mb-3">Doble Servidor: velocidad en mostrador y bóveda para archivos pesados</h2>
                    <p class="section-subtitle mb-4">
                        Separamos la operación diaria del almacenamiento de estudios pesados para que tu clínica nunca pierda velocidad, incluso con miles de radiografías, análisis y videos médicos.
                    </p>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="p-4 rounded-4 border border-info border-opacity-25" style="background: #161f33;">
                                <h6 class="fw-bold text-info mb-2"><i class="bi bi-speedometer2 me-2"></i>Servidor 1: Datos y Operación</h6>
                                <p class="text-soft small mb-0">Dedicado a turnos, recepción, historias clínicas, obras sociales y facturación con copias de seguridad diarias encriptadas.</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-4 rounded-4 border border-success border-opacity-25" style="background: #161f33;">
                                <h6 class="fw-bold text-success mb-2"><i class="bi bi-hdd-network-fill me-2"></i>Servidor 2: Datos Pesados</h6>
                                <p class="text-soft small mb-0"><strong>Servidor especial de datos pesados</strong> para alojar y entregar al instante archivos, radiografías, tomografías, imágenes y videos clínicos.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5 text-center">
                    <img src="{{ asset('images/v_security.png') }}" alt="Seguridad y Doble Servidor Clínico" class="img-fluid rounded-4 shadow-lg" style="max-width: 360px;">
                </div>
            </div>
        </div>
    </section>

    {{-- PLANES Y PRECIOS ACOTADOS DINÁMICOS DESDE BASE DE DATOS --}}
    <section id="planes" class="section-block" style="background: linear-gradient(180deg, #0f172a 0%, #0b0f19 100%);">
        <div class="container">
            <div class="text-center mx-auto mb-5" style="max-width: 820px;">
                <span class="badge badge-neon-blue rounded-pill px-3 py-2 fw-bold mb-3">PLANES TRANSPARENTES Y ACOTADOS</span>
                <h2 class="section-title mb-3">Planes diseñados desde 1 médico hasta grandes sanatorios</h2>
                <p class="section-subtitle mb-0">
                    Todos los planes cuentan con capacidades claras y garantizadas (sin falsos "ilimitados"), doble servidor incluido y posibilidad de ampliar bloques de pacientes, Smart TVs o almacenamiento en cualquier momento.
                </p>
            </div>

            <div class="row g-4 justify-content-center">
                @forelse($plans as $index => $plan)
                    @php
                        // Destacar el plan Policlínica / Sindical como recomendado
                        $esDestacado = stripos($plan->name, 'Policlínica') !== false || $index === 2;
                        $storageGb = $plan->max_storage_mb > 0 ? round($plan->max_storage_mb / 1024, 1) : 0;
                        $tvCount = (int)($plan->max_smart_tvs ?? 1);
                        $consultoriosCount = (int)($plan->max_consultorios ?? 1);
                        $aiQueries = (int)($plan->max_ai_queries ?? 100);
                        $installFee = (float)($plan->installation_fee ?? 0);
                    @endphp
                    <div class="col-md-6 col-xl-3">
                        <div class="plan-card {{ $esDestacado ? 'plan-card-featured' : '' }}">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h5 class="fw-bold text-white mb-0">{{ $plan->name }}</h5>
                                @if($esDestacado)
                                    <span class="badge bg-info text-dark fw-bold rounded-pill px-2 py-1">Más elegido</span>
                                @endif
                            </div>

                            <div class="my-3">
                                <div class="plan-price">${{ number_format((float)$plan->price, 0, '.', ',') }}</div>
                                <small class="text-soft fw-semibold">por mes (ARS)</small>
                                @if($installFee > 0)
                                    <div class="mt-2 small text-info fw-semibold">
                                        <i class="bi bi-wrench-adjustable me-1"></i>Instalación (pago único): <strong>${{ number_format($installFee, 0, '.', ',') }}</strong>
                                    </div>
                                @endif
                            </div>

                            <p class="text-soft small mb-2" style="min-height: 60px;">
                                {{ $plan->description }}
                            </p>

                            {{-- Lista de requisitos y capacidades acotadas --}}
                            <ul class="plan-spec-list flex-grow-1">
                                <li>
                                    <i class="bi bi-people-fill text-info"></i>
                                    <span>Hasta <strong>{{ number_format((int)$plan->max_products, 0, '.', ',') }} pacientes</strong> activos</span>
                                </li>
                                <li>
                                    <i class="bi bi-person-badge-fill text-info"></i>
                                    <span>Hasta <strong>{{ number_format((int)$plan->max_users, 0, '.', ',') }} usuarios</strong> / profesionales</span>
                                </li>
                                <li>
                                    <i class="bi bi-door-open-fill text-info"></i>
                                    <span>Hasta <strong>{{ number_format($consultoriosCount, 0, '.', ',') }} {{ $consultoriosCount === 1 ? 'consultorio' : 'consultorios' }}</strong></span>
                                </li>
                                <li>
                                    <i class="bi bi-tv-fill text-warning"></i>
                                    <span>Hasta <strong>{{ number_format($tvCount, 0, '.', ',') }} {{ $tvCount === 1 ? 'Smart TV' : 'Smart TVs' }}</strong> en sala de espera</span>
                                </li>
                                <li>
                                    <i class="bi bi-hdd-stack-fill text-success"></i>
                                    <span><strong>{{ number_format($storageGb, $storageGb == floor($storageGb) ? 0 : 1, '.', ',') }} GB</strong> en servidor especial de datos pesados (archivos y videos)</span>
                                </li>
                                <li>
                                    <i class="bi bi-stars text-primary"></i>
                                    <span>Hasta <strong>{{ number_format($aiQueries, 0, '.', ',') }}</strong> consultas/escaneos IA al mes</span>
                                </li>
                            </ul>

                            <a href="{{ route('login') }}" class="btn {{ $esDestacado ? 'btn-cta-primary' : 'btn-outline-light rounded-pill py-2 fw-bold' }} w-100 text-center">
                                Solicitar este Plan
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center text-soft py-4">
                        Consultá nuestros planes institucionales para clínicas, hospitales y consultorios particulares.
                    </div>
                @endforelse
            </div>

            {{-- Nota transparente de ampliaciones y hardware opcional --}}
            <div class="mt-5 p-4 rounded-4 border border-secondary border-opacity-25 text-center" style="background: rgba(255,255,255,0.03);">
                <p class="text-white fw-semibold mb-1">
                    <i class="bi bi-shield-check text-success me-2"></i>¿Necesitás más pacientes, más Smart TVs en pasillos o mayor capacidad de almacenamiento para estudios?
                </p>
                <p class="text-soft small mb-0">
                    Cada parámetro se amplía por bloques transparentes según el crecimiento real de tu institución. Las terminales hardware dedicadas <strong>ESP32</strong> (fichaje y lectores QR) son opcionales y se cotizan aparte.
                </p>
            </div>
        </div>
    </section>

    {{-- PIE DE PÁGINA CORPORATIVO --}}
    <footer class="py-5" style="background: #050811; border-top: 1px solid var(--border-soft);">
        <div class="container text-center">
            <img src="{{ asset('images/logo_omnipos.png') }}" alt="OmniHealth" style="height: 44px; margin-bottom: 14px;">
            <p class="text-soft small mb-3">© 2026 OmniHealth / OmniPOS Salud — Plataforma Profesional para Clínicas, Hospitales y Consultorios.</p>
            <div class="d-flex justify-content-center flex-wrap gap-4 small">
                <a href="{{ route('login') }}" class="text-white text-decoration-none opacity-75">Acceso al Sistema</a>
                <a href="{{ route('demo.mode') }}" class="text-info text-decoration-none">Demo Clínica</a>
                <a href="{{ route('portal.turnero.demo_size', ['pulgadas' => '32']) }}" target="_blank" class="text-success text-decoration-none">Monitor Smart TV (32")</a>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
