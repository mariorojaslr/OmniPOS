@extends('layouts.empresa')

@php
    $config = auth()->user()->empresa?->config;
    $modoOscuro = ($config?->theme === 'dark');
    $colorPrimario = $config?->color_primario ?? '#0d6efd';
@endphp

@section('content')
<style>
    .medical-bg {
        position: relative;
        padding: 40px 0;
    }
    .glass-card {
        background: {{ $modoOscuro ? 'rgba(11, 17, 32, 0.7)' : 'rgba(255, 255, 255, 0.75)' }};
        backdrop-filter: blur(15px);
        border: 1px solid {{ $modoOscuro ? 'rgba(255, 255, 255, 0.06)' : 'rgba(255, 255, 255, 0.4)' }} !important;
        border-radius: 24px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, {{ $modoOscuro ? '0.4' : '0.04' }});
    }
    .form-label-premium {
        font-size: 0.75rem;
        font-weight: 800;
        color: {{ $modoOscuro ? '#94a3b8' : '#64748b' }};
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 8px;
    }
    .form-control-premium {
        background: {{ $modoOscuro ? 'rgba(255,255,255,0.02)' : '#ffffff' }} !important;
        border-radius: 14px !important;
        border: 1px solid {{ $modoOscuro ? 'rgba(255, 255, 255, 0.08)' : 'rgba(0, 0, 0, 0.12)' }} !important;
        padding: 12px 16px !important;
        color: {{ $modoOscuro ? '#f8fafc' : '#1e293b' }} !important;
        transition: all 0.3s;
    }
    .form-control-premium:focus {
        border-color: var(--color-primario, #0d6efd) !important;
        box-shadow: 0 0 15px {{ $colorPrimario }}30 !important;
        background: {{ $modoOscuro ? 'rgba(255,255,255,0.04)' : '#ffffff' }} !important;
    }
    .form-control-premium option {
        background: {{ $modoOscuro ? '#0b1120' : '#ffffff' }};
        color: {{ $modoOscuro ? '#f8fafc' : '#1e293b' }};
    }
    .btn-save-medical {
        background: linear-gradient(135deg, var(--color-primario, #0d6efd), #3b82f6);
        border: none;
        border-radius: 15px;
        padding: 16px;
        font-weight: 800;
        transition: transform 0.3s;
    }
    .btn-save-medical:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(13, 110, 253, 0.3);
    }

    /* Estilo premium de Pestañas Nav Pills */
    .nav-pills .nav-link {
        color: {{ $modoOscuro ? '#94a3b8' : '#64748b' }};
        background: transparent;
        border-radius: 12px;
        transition: all 0.3s;
        border: 1px solid {{ $modoOscuro ? 'rgba(255, 255, 255, 0.08)' : 'rgba(0, 0, 0, 0.08)' }} !important;
    }
    .nav-pills .nav-link.active {
        background: linear-gradient(135deg, var(--color-primario, #0d6efd), #3b82f6) !important;
        color: white !important;
        box-shadow: 0 4px 12px rgba(13, 110, 253, 0.15);
        border: none !important;
    }
    .tab-content {
        background: {{ $modoOscuro ? 'rgba(15, 23, 42, 0.4)' : '#ffffff' }} !important;
        border: 1px solid {{ $modoOscuro ? 'rgba(255, 255, 255, 0.06)' : 'rgba(0, 0, 0, 0.08)' }} !important;
        color: {{ $modoOscuro ? '#f8fafc' : '#1e293b' }} !important;
    }
    .table th {
        color: {{ $modoOscuro ? '#94a3b8' : '#64748b' }} !important;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.7rem;
        letter-spacing: 0.5px;
    }
    .table td {
        color: {{ $modoOscuro ? '#cbd5e1' : '#334155' }} !important;
    }
    .table input, .table select {
        background: {{ $modoOscuro ? 'rgba(255,255,255,0.02)' : '#ffffff' }} !important;
        color: {{ $modoOscuro ? '#f8fafc' : '#1e293b' }} !important;
        border: 1px solid {{ $modoOscuro ? 'rgba(255,255,255,0.08)' : 'rgba(0,0,0,0.12)' }} !important;
        border-radius: 8px !important;
    }

    /* Ayuda-memoria discreta de rangos normales debajo de cada parámetro clínico y de laboratorio */
    .ref-hint {
        font-size: 0.76rem;
        margin-top: 4px;
        line-height: 1.3;
        font-weight: 600;
        color: {{ $modoOscuro ? '#94a3b8' : '#64748b' }};
        transition: color 0.2s ease;
    }
    .ref-hint.ref-ok { color: {{ $modoOscuro ? '#4ade80' : '#15803d' }}; }
    .ref-hint.ref-high { color: {{ $modoOscuro ? '#fbbf24' : '#b45309' }}; }
    .ref-hint.ref-high-crit { color: {{ $modoOscuro ? '#f87171' : '#b91c1c' }}; }
    .ref-hint.ref-low { color: {{ $modoOscuro ? '#38bdf8' : '#0369a1' }}; }
    .ref-hint.ref-low-crit { color: {{ $modoOscuro ? '#f87171' : '#b91c1c' }}; }
</style>

<div class="container medical-bg">
    <div class="row justify-content-center">
        <div class="col-lg-12">
            <div class="d-flex justify-content-between align-items-center mb-5 flex-wrap gap-3">
                @php
                    $espTitulo = auth()->user()->especialidad_clinica_efectiva ?? 'clinica_general';
                    $esOdontoTitulo = ($espTitulo === 'odontologia');
                @endphp
                <div>
                    <h2 class="fw-extrabold mb-1" style="color: {{ $modoOscuro ? '#ffffff' : '#1e293b' }};">
                        {{ $esOdontoTitulo ? '🦷 Nueva Consulta Odontológica' : '🩺 Nueva Evolución Médica' }}
                    </h2>
                    <p class="small mb-0 {{ $modoOscuro ? 'text-muted' : 'text-secondary' }}">
                        {{ $esOdontoTitulo ? 'Entorno exclusivo de Odontología: Odontograma FDI interactivo y Recetas.' : 'Registro oficial estructurado para la Historia Clínica del paciente.' }}
                    </p>
                </div>
                <a href="{{ route('empresa.medical_records.index') }}" class="btn btn-outline-secondary rounded-pill px-4 fw-bold shadow-sm">
                    <i class="bi bi-arrow-left me-2"></i> VOLVER AL LISTADO
                </a>
            </div>

            {{-- BARRA DIRECTA DE SWITCH DE PERSPECTIVA CLÍNICA PARA OWNER / DIRECTOR (1 CLIC) --}}
            @if(auth()->user()->puedeSimularVistaClinica())
                @php
                    $vistaCreateBar = auth()->user()->especialidad_clinica_efectiva;
                    $botonesCreateOwner = [
                        'multi_especialidad' => '👁️ Todo (Owner)',
                        'clinica_general'    => '🩺 Clínico (Presión Arterial)',
                        'odontologia'        => '🦷 Odontólogo',
                        'kinesiologia'       => '🏃 Kinesiólogo',
                        'traumatologia'      => '🦴 Traumatólogo',
                        'cardiologia'        => '🫀 Cardiólogo',
                    ];
                @endphp
                <div class="glass-card p-3 mb-4 d-flex flex-wrap align-items-center justify-content-between gap-2" style="border-left: 5px solid #0ea5e9 !important;">
                    <div class="small fw-bold d-flex align-items-center gap-2">
                        <i class="bi bi-eye-fill text-info fs-5"></i>
                        <span>Control Owner — Probar formulario como:</span>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($botonesCreateOwner as $claveVista => $textoVista)
                            <button type="button"
                                    onclick="cambiarVistaClinicaOwner('{{ $claveVista }}')"
                                    class="btn btn-sm rounded-pill fw-bold px-3 {{ $vistaCreateBar === $claveVista ? 'btn-primary shadow-sm' : 'btn-outline-primary' }}">
                                {{ $textoVista }}
                            </button>
                        @endforeach
                    </div>
                </div>
            @endif

            <form action="{{ route('empresa.medical_records.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row g-4">
                    <div class="col-lg-8 col-md-12">
                        <div class="glass-card p-4 p-md-5">
                            <div class="mb-4">
                                <label class="form-label-premium">Paciente / Afiliado *</label>
                                <select name="client_id" class="form-select form-control-premium @error('client_id') is-invalid @enderror" required>
                                    <option value="">Seleccione un paciente...</option>
                                    @foreach($patients as $p)
                                        <option value="{{ $p->id }}" {{ $selectedPatientId == $p->id ? 'selected' : '' }}>
                                            {{ $p->name }} (Doc: {{ $p->document ?? 'Sin DNI' }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('client_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            {{-- ASISTENTE DE DICTADO POR VOZ Y REDACCIÓN MÉDICA FORMAL CON IA --}}
                            <div class="mb-4 p-3 rounded-4 border border-primary border-opacity-25" style="background: {{ $modoOscuro ? 'rgba(14, 165, 233, 0.08)' : 'rgba(13, 110, 253, 0.04)' }};">
                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                                    <div class="fw-bold small" style="color: {{ $modoOscuro ? '#7dd3fc' : '#0d6efd' }};">
                                        <i class="bi bi-mic-fill me-1"></i> Dictado por Voz & Redacción de Informe Médico Formal (IA)
                                    </div>
                                    <div class="d-flex gap-2">
                                        <button type="button" id="btnDictarVoz" class="btn btn-sm btn-outline-primary rounded-pill fw-bold px-3" onclick="toggleDictadoVoz()">
                                            🎙️ Dictar en Voz Alta
                                        </button>
                                        <button type="button" id="btnFormalizarIA" class="btn btn-sm btn-primary rounded-pill fw-bold px-3" onclick="formalizarInformeIA()">
                                            ✨ Redactar Informe Formal (IA)
                                        </button>
                                    </div>
                                </div>
                                <textarea id="ai_voice_draft" class="form-control form-control-sm form-control-premium" rows="2" placeholder="Hable por el micrófono o escriba su idea en lenguaje común (ej: vino con dolor de pecho al caminar, presión alta 150/95, indico control y reposo) y pulse 'Redactar Informe Formal'..."></textarea>
                                <div id="ai_voice_status" class="x-small mt-1" style="color: {{ $modoOscuro ? '#cbd5e1' : '#64748b' }};">
                                    La IA redacta automáticamente Motivo, Diagnóstico e Indicaciones con terminología médica técnica.
                                </div>
                            </div>

                            <div class="row mb-4 g-3">
                                <div class="col-md-6 col-sm-12">
                                    <label class="form-label-premium">Especialidad</label>
                                    <input type="text" name="specialty" class="form-control form-control-premium" placeholder="Ej: Clínica General" value="{{ old('specialty', auth()->user()->especialidad_clinica_label ?? '') }}">
                                </div>
                                <div class="col-md-6 col-sm-12">
                                    <label class="form-label-premium">Motivo de la Visita</label>
                                    <input type="text" name="reason_for_visit" class="form-control form-control-premium" placeholder="Ej: Control de rutina" value="{{ old('reason_for_visit') }}">
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label-premium">Diagnóstico y Evolución *</label>
                                <textarea name="diagnosis" class="form-control form-control-premium" rows="6" placeholder="Describa el estado del paciente y hallazgos..." required>{{ old('diagnosis') }}</textarea>
                            </div>

                            <div class="mb-4">
                                <label class="form-label-premium">Tratamiento / Plan de Acción</label>
                                <textarea name="treatment" class="form-control form-control-premium" rows="3" placeholder="Indicaciones médicas generales o próximos pasos...">{{ old('treatment') }}</textarea>
                            </div>

                            <div class="mb-4 p-4 rounded-4 border border-primary border-opacity-10 shadow-sm" style="background: {{ $modoOscuro ? 'rgba(13, 110, 253, 0.03)' : 'rgba(13, 110, 253, 0.01)' }};">
                                <label class="form-label-premium text-primary"><i class="bi bi-tags-fill me-1"></i> Campos Dinámicos & Tags HCE</label>
                                <p class="x-small text-muted mb-3">Agrega etiquetas personalizadas con valores clave para adaptar la consulta (ej. Odontología, Kinesiología, Oftalmología).</p>
                                
                                <div class="row g-2 mb-3">
                                    <div class="col-md-5 col-sm-12">
                                        <input type="text" id="dyn_key" class="form-control form-control-premium py-2" placeholder="Propiedad (Ej: Piezas Dentales, Dolor)">
                                    </div>
                                    <div class="col-md-5 col-sm-12">
                                        <input type="text" id="dyn_value" class="form-control form-control-premium py-2" placeholder="Valor (Ej: 14 y 15, Lumbar, 8/10)">
                                    </div>
                                    <div class="col-md-2 col-sm-12">
                                        <button type="button" class="btn btn-primary w-100 py-2 fw-bold" onclick="addDynamicField()" style="border-radius: 12px; height: 48px;">
                                            <i class="bi bi-plus-lg fs-5"></i>
                                        </button>
                                    </div>
                                </div>

                                <div class="d-flex flex-wrap gap-2" id="dynamicFieldsContainer">
                                    <!-- Aquí se inyectarán las cápsulas de tags -->
                                </div>
                            </div>

                            <!-- Barra de Acceso Interdisciplinario Bajo Demanda (Solo si el paciente tiene historial en otras áreas) -->
                            <div id="interdisciplinary_bar" class="mb-4 d-none">
                                <div class="p-3 rounded-4 border border-secondary border-opacity-25" style="background: {{ $modoOscuro ? 'rgba(30, 41, 59, 0.4)' : '#f8fafc' }};">
                                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                                        <div class="d-flex align-items-center gap-2">
                                            <i class="bi bi-diagram-3-fill text-primary fs-5"></i>
                                            <div>
                                                <strong class="text-dark small d-block" style="color: {{ $modoOscuro ? '#f1f5f9' : '#1e293b' }} !important;">
                                                    Historial Interdisciplinario del Paciente
                                                </strong>
                                                <span class="x-small text-muted">
                                                    Consulte las intervenciones de otros especialistas solo si lo necesita clínicamente (modo solo lectura).
                                                </span>
                                            </div>
                                        </div>
                                        <div class="d-flex flex-wrap gap-2" id="interdisciplinary_buttons">
                                            <!-- Botones inyectados dinámicamente si hay actividad registrada -->
                                        </div>
                                    </div>

                                    <!-- Panel Desplegable de Consulta Interdisciplinaria -->
                                    <div id="interdisciplinary_viewer_box" class="d-none mt-3 pt-3 border-top border-light">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span class="badge bg-secondary-subtle text-secondary px-2 py-1 x-small fw-bold" id="interdisciplinary_viewer_title">Detalle</span>
                                            <button type="button" class="btn btn-xs btn-outline-secondary rounded-pill py-0 px-2 x-small" onclick="cerrarVisorInterdisciplinario()">
                                                <i class="bi bi-x-lg me-1"></i> Cerrar visor
                                            </button>
                                        </div>
                                        <div id="interdisciplinary_viewer_content" class="p-3 bg-white rounded-3 border small shadow-sm text-dark">
                                            <!-- Contenido cargado al pulsar el botón -->
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <hr class="my-4" style="opacity: 0.15;">

                            <!-- Módulo de Pestañas de Carga Especializada Estructurada (Filtrado por Especialidad del Profesional) -->
                            @php
                                $espUsuario = auth()->user()->especialidad_clinica_efectiva ?? 'clinica_general';
                                $esMulti = ($espUsuario === 'multi_especialidad');
                                $clinicaTieneOdonto = $config?->isOdontologica() || $config?->hasOdontograma();

                                // Separación estricta por especialidad: cada profesional ve EXCLUSIVAMENTE su área clínica
                                $verOdonto = ($espUsuario === 'odontologia') || ($esMulti && $clinicaTieneOdonto);
                                $verVitals = ($espUsuario !== 'odontologia' && $espUsuario !== 'kinesiologia') || $esMulti;
                                $verMeds   = ($espUsuario !== 'kinesiologia') || $esMulti;
                                $verLabs   = in_array($espUsuario, ['clinica_general', 'cardiologia', 'ginecologia', 'pediatria', 'traumatologia', 'multi_especialidad']);
                                $verCardio = ($espUsuario === 'cardiologia') || $esMulti;
                                $verKine   = ($espUsuario === 'kinesiologia') || $esMulti;
                                $verTrauma = ($espUsuario === 'traumatologia') || $esMulti;

                                // Pestaña activa inicial según la especialidad (en Dirección/Multi abre en Signos Vitales, nunca fuerza Odontograma)
                                $activeTab = 'vitals';
                                if ($espUsuario === 'odontologia') {
                                    $activeTab = 'odonto';
                                } elseif ($espUsuario === 'cardiologia') {
                                    $activeTab = 'cardio';
                                } elseif ($espUsuario === 'kinesiologia') {
                                    $activeTab = 'kine';
                                } elseif ($espUsuario === 'traumatologia') {
                                    $activeTab = 'trauma';
                                }
                            @endphp
                            <div class="mb-0">
                                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
                                    <label class="form-label-premium mb-0"><i class="bi bi-braces-asterisk me-1 text-primary"></i> Data Especializada Estructurada</label>
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-3 py-1 fw-bold x-small">
                                        Entorno activo: {{ auth()->user()->especialidad_clinica_label }}
                                    </span>
                                </div>
                                
                                <ul class="nav nav-pills nav-justified gap-2 mb-4" id="specializedTabs" role="tablist">
                                    @if($verOdonto)
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link {{ $activeTab === 'odonto' ? 'active' : '' }} fw-bold border py-2" id="odonto-tab" data-bs-toggle="tab" data-bs-target="#odonto-pane" type="button" role="tab">
                                                <span class="fs-6 me-1">🦷</span> Odontograma Clínico
                                            </button>
                                        </li>
                                    @endif
                                    @if($verVitals)
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link {{ $activeTab === 'vitals' ? 'active' : '' }} fw-bold border py-2" id="vitals-tab" data-bs-toggle="tab" data-bs-target="#vitals-pane" type="button" role="tab"><i class="bi bi-heart-pulse-fill me-2"></i>Signos Vitales</button>
                                        </li>
                                    @endif
                                    @if($verMeds)
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link fw-bold border py-2" id="meds-tab" data-bs-toggle="tab" data-bs-target="#meds-pane" type="button" role="tab"><i class="bi bi-capsule me-2"></i>Receta / Meds</button>
                                        </li>
                                    @endif
                                    @if($verLabs)
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link fw-bold border py-2" id="labs-tab" data-bs-toggle="tab" data-bs-target="#labs-pane" type="button" role="tab"><i class="bi bi-clipboard2-pulse-fill me-2"></i>Laboratorio</button>
                                        </li>
                                    @endif
                                    @if($verCardio)
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link {{ $activeTab === 'cardio' ? 'active' : '' }} fw-bold border py-2" id="cardio-tab" data-bs-toggle="tab" data-bs-target="#cardio-pane" type="button" role="tab"><span class="fs-6 me-1">🫀</span>Cardiología</button>
                                        </li>
                                    @endif
                                    @if($verKine)
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link {{ $activeTab === 'kine' ? 'active' : '' }} fw-bold border py-2" id="kine-tab" data-bs-toggle="tab" data-bs-target="#kine-pane" type="button" role="tab"><span class="fs-6 me-1">🏃</span>Kinesiología</button>
                                        </li>
                                    @endif
                                    @if($verTrauma)
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link {{ $activeTab === 'trauma' ? 'active' : '' }} fw-bold border py-2" id="trauma-tab" data-bs-toggle="tab" data-bs-target="#trauma-pane" type="button" role="tab"><span class="fs-6 me-1">🦴</span>Traumatología</button>
                                        </li>
                                    @endif
                                </ul>

                                <div class="tab-content p-3 p-md-4 rounded-4 border" id="specializedTabsContent">
                                    @if($verOdonto)
                                        <!-- PESTAÑA: ODONTOGRAMA CLÍNICO -->
                                        <div class="tab-pane fade {{ $activeTab === 'odonto' ? 'show active' : '' }}" id="odonto-pane" role="tabpanel">
                                            <div id="odontograma_history_alert" class="alert alert-info py-2 px-3 rounded-3 d-flex align-items-center justify-content-between mb-3 {{ empty($odontogramaAcumulado) ? 'd-none' : '' }}" style="background: rgba(13, 110, 253, 0.08); border: 1px solid rgba(13, 110, 253, 0.2);">
                                                <div class="d-flex align-items-center gap-2">
                                                    <i class="bi bi-clock-history fs-5 text-primary"></i>
                                                    <span class="small text-primary fw-bold" id="odontograma_history_msg">
                                                        Arrastrando estado bucal acumulado de consultas anteriores. Registre nuevos tratamientos o hallazgos sobre la gráfica.
                                                    </span>
                                                </div>
                                                <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2 rounded-pill x-small fw-bold" onclick="recargarOdontoPaciente()">
                                                    <i class="bi bi-arrow-repeat me-1"></i> Re-sincronizar
                                                </button>
                                            </div>

                                            @include('empresa.medical_records.components.odontograma', [
                                                'readonly' => false, 
                                                'initialData' => $odontogramaAcumulado ?? [],
                                                'containerId' => 'odontograma_create'
                                            ])
                                        </div>
                                    @endif

                                    @if($verVitals)
                                    <!-- PESTAÑA: SIGNOS VITALES CON ALERTAS CROMÁTICAS INTELIGENTES -->
                                    <div class="tab-pane fade {{ $activeTab === 'vitals' ? 'show active' : '' }}" id="vitals-pane" role="tabpanel">
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <span class="small text-muted"><i class="bi bi-shield-check text-success me-1"></i>Los valores se analizan en tiempo real indicando normalidad o alertas críticas.</span>
                                            <div id="vitals_general_badge" class="badge bg-success-subtle text-success border border-success-subtle px-3 py-1 fw-bold rounded-pill">Parámetros Normales</div>
                                        </div>
                                        <div class="row g-3">
                                            <div class="col-md-6 col-sm-12">
                                                <div class="d-flex justify-content-between">
                                                    <label class="form-label text-muted small fw-bold">Presión Arterial Sistólica (mmHg)</label>
                                                    <span id="badge_sys" class="badge bg-secondary-subtle text-secondary small">--</span>
                                                </div>
                                                <input type="number" id="vital_sys" class="form-control form-control-premium" placeholder="Ej: 120" min="0" oninput="evaluarSignosVitales()">
                                                <div id="hint_vital_sys" class="ref-hint">Ref. normal: 90 – 120 mmHg</div>
                                            </div>
                                            <div class="col-md-6 col-sm-12">
                                                <div class="d-flex justify-content-between">
                                                    <label class="form-label text-muted small fw-bold">Presión Arterial Diastólica (mmHg)</label>
                                                    <span id="badge_dia" class="badge bg-secondary-subtle text-secondary small">--</span>
                                                </div>
                                                <input type="number" id="vital_dia" class="form-control form-control-premium" placeholder="Ej: 80" min="0" oninput="evaluarSignosVitales()">
                                                <div id="hint_vital_dia" class="ref-hint">Ref. normal: 60 – 80 mmHg</div>
                                            </div>
                                            <div class="col-md-4 col-sm-12">
                                                <div class="d-flex justify-content-between">
                                                    <label class="form-label text-muted small fw-bold">Glucemia (mg/dL)</label>
                                                    <span id="badge_glucose" class="badge bg-secondary-subtle text-secondary small">--</span>
                                                </div>
                                                <input type="number" id="vital_glucose" class="form-control form-control-premium" placeholder="Ej: 95" min="0" oninput="evaluarSignosVitales()">
                                                <div id="hint_vital_glucose" class="ref-hint">Ref. normal (ayunas): 70 – 99 mg/dL</div>
                                            </div>
                                            <div class="col-md-4 col-sm-12">
                                                <div class="d-flex justify-content-between">
                                                    <label class="form-label text-muted small fw-bold">Frecuencia Cardíaca (lpm)</label>
                                                    <span id="badge_heart" class="badge bg-secondary-subtle text-secondary small">--</span>
                                                </div>
                                                <input type="number" id="vital_heart" class="form-control form-control-premium" placeholder="Ej: 72" min="0" oninput="evaluarSignosVitales()">
                                                <div id="hint_vital_heart" class="ref-hint">Ref. normal: 60 – 100 lpm</div>
                                            </div>
                                            <div class="col-md-4 col-sm-12">
                                                <div class="d-flex justify-content-between">
                                                    <label class="form-label text-muted small fw-bold">Peso Corporal (kg)</label>
                                                    <span id="badge_weight" class="badge bg-secondary-subtle text-secondary small">--</span>
                                                </div>
                                                <input type="number" step="0.1" id="vital_weight" class="form-control form-control-premium" placeholder="Ej: 75.5" min="0" oninput="evaluarSignosVitales()">
                                                <div id="hint_vital_weight" class="ref-hint">Control antropométrico evolutivo (kg)</div>
                                            </div>
                                            <div class="col-md-6 col-sm-12">
                                                <div class="d-flex justify-content-between">
                                                    <label class="form-label text-muted small fw-bold">Saturación de Oxígeno SpO₂ (%)</label>
                                                    <span id="badge_spo2" class="badge bg-secondary-subtle text-secondary small">--</span>
                                                </div>
                                                <input type="number" id="vital_spo2" class="form-control form-control-premium" placeholder="Ej: 98" min="50" max="100" oninput="evaluarSignosVitales()">
                                                <div id="hint_vital_spo2" class="ref-hint">Ref. normal: 95 – 100 %</div>
                                            </div>
                                            <div class="col-md-6 col-sm-12">
                                                <div class="d-flex justify-content-between">
                                                    <label class="form-label text-muted small fw-bold">Temperatura Corporal (°C)</label>
                                                    <span id="badge_temp" class="badge bg-secondary-subtle text-secondary small">--</span>
                                                </div>
                                                <input type="number" step="0.1" id="vital_temp" class="form-control form-control-premium" placeholder="Ej: 36.5" min="30" max="43" oninput="evaluarSignosVitales()">
                                                <div id="hint_vital_temp" class="ref-hint">Ref. normal: 36.0 – 37.2 °C</div>
                                            </div>
                                        </div>

                                        <!-- Panel Interactivo Privado con la IA para el Médico -->
                                        <div class="mt-4 p-3 rounded-4 border border-info border-opacity-25" style="background: rgba(14, 165, 233, 0.04);">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <h6 class="fw-bold mb-0 text-info d-flex align-items-center gap-2">
                                                    <i class="bi bi-robot fs-5"></i> Interconsulta Privada con Asistente IA
                                                </h6>
                                                <span class="badge bg-info-subtle text-info border border-info-subtle px-2 py-1 x-small">100% Confidencial</span>
                                            </div>
                                            <p class="x-small text-muted mb-2">Consulte sugerencias diferenciales, interacciones farmacológicas o análisis de antecedentes en base a los datos registrados.</p>
                                            <div class="input-group mb-2">
                                                <input type="text" id="ai_clinical_query" class="form-control form-control-premium" placeholder="Ej: ¿Qué conducta seguir con glucemia 190 y dolor lumbar?">
                                                <button class="btn btn-info text-white fw-bold px-3 d-flex align-items-center gap-1" type="button" onclick="consultarIAClinica()">
                                                    <i class="bi bi-stars"></i> Consultar
                                                </button>
                                            </div>
                                            {{-- Contenedor de respuesta de IA clínica con fondo oscuro de alto contraste (#0b0f19) y texto blanco nítido --}}
                                            <div id="ai_clinical_response_box" class="d-none mt-2 p-3 rounded-3 border border-info border-opacity-50 small shadow-sm" style="background-color: #0b0f19; color: #ffffff; line-height: 1.65;">
                                            </div>
                                        </div>
                                    </div>
                                    @endif

                                    @if($verMeds)
                                    <!-- PESTAÑA: RECETA / MEDICAMENTOS -->
                                    <div class="tab-pane fade" id="meds-pane" role="tabpanel">
                                        <p class="small text-muted mb-3"><i class="bi bi-info-circle me-1 text-primary"></i>Agrega las prescripciones correspondientes para esta consulta, diferenciando entre <strong>tratamiento permanente/crónico</strong> o <strong>temporal con duración en días</strong>.</p>
                                        <div class="table-responsive">
                                            <table class="table align-middle" id="tableMeds">
                                                <thead>
                                                    <tr class="small text-secondary fw-bold border-bottom">
                                                        <th style="min-width: 170px;">Medicamento</th>
                                                        <th style="width: 130px;">Tipo de Toma</th>
                                                        <th style="width: 100px;">Duración (días)</th>
                                                        <th style="width: 120px;">Dosis</th>
                                                        <th style="width: 120px;">Frecuencia</th>
                                                        <th style="width: 130px;">Vía</th>
                                                        <th style="width: 40px;"></th>
                                                    </tr>
                                                </thead>
                                                <tbody id="medsRows">
                                                    <tr class="med-row">
                                                        <td><input type="text" class="form-control form-control-sm med-name" placeholder="Ej: Valsartán 160mg"></td>
                                                        <td>
                                                            <select class="form-select form-select-sm med-type" onchange="toggleMedDuration(this)">
                                                                <option value="permanente">Permanente / Crónico</option>
                                                                <option value="temporal">Tratamiento Temporal</option>
                                                            </select>
                                                        </td>
                                                        <td>
                                                            <input type="number" class="form-control form-control-sm med-duration" placeholder="Días" min="1" disabled>
                                                        </td>
                                                        <td><input type="text" class="form-control form-control-sm med-dose" placeholder="Ej: 1 comp"></td>
                                                        <td><input type="text" class="form-control form-control-sm med-freq" placeholder="Ej: cada 24 hs"></td>
                                                        <td>
                                                            <select class="form-select form-select-sm med-route">
                                                                <option value="Oral">Vía Oral</option>
                                                                <option value="Sublingual">Vía Sublingual</option>
                                                                <option value="Intravenosa">Vía Intravenosa</option>
                                                                <option value="Intramuscular">Vía Intramuscular</option>
                                                                <option value="Cutánea">Vía Tópica/Cutánea</option>
                                                                <option value="Inhalatoria">Vía Inhalatoria</option>
                                                            </select>
                                                        </td>
                                                        <td><button type="button" class="btn btn-sm btn-outline-danger border-0 rounded-circle" onclick="removeMedRow(this)"><i class="bi bi-trash"></i></button></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <button type="button" class="btn btn-sm btn-outline-primary fw-bold rounded-pill mt-2" onclick="addMedRow()">
                                            <i class="bi bi-plus-lg me-1"></i> Agregar Fármaco
                                        </button>
                                    </div>
                                    @endif

                                    @if($verLabs)
                                    <!-- PESTAÑA: LABORATORIO Y LECTURA DE ESTUDIOS CON RANGOS DINÁMICOS -->
                                    <div class="tab-pane fade" id="labs-pane" role="tabpanel">
                                        {{-- Bloque de carga y lectura automática de estudios con IA (guarda en servidor de archivos pesados) --}}
                                        <div class="p-3 rounded-4 border border-info border-opacity-50 mb-4" style="background: {{ $modoOscuro ? 'rgba(14, 165, 233, 0.08)' : 'rgba(14, 165, 233, 0.05)' }};">
                                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                                                <div class="fw-bold small" style="color: {{ $modoOscuro ? '#7dd3fc' : '#0284c7' }};">
                                                    <i class="bi bi-file-earmark-medical-fill me-1"></i> Leer Estudio de Laboratorio con IA y Resguardar Archivo
                                                </div>
                                                <span class="badge bg-info bg-opacity-15 text-info border border-info border-opacity-25 x-small">Servidor de Datos Pesados + IA</span>
                                            </div>
                                            <p class="x-small text-muted mb-2">Suba el PDF o foto del estudio que trajo el paciente: el sistema lo archiva, extrae los valores automáticamente y marca con flechas (▲ / ▼) los parámetros fuera de rango.</p>
                                            <div class="row g-2 align-items-center">
                                                <div class="col-md-8">
                                                    <input type="file" id="ai_study_file" class="form-control form-control-sm form-control-premium" accept=".pdf,.jpg,.jpeg,.png,.webp,.txt,.csv">
                                                </div>
                                                <div class="col-md-4 d-grid">
                                                    <button type="button" id="btnLeerEstudioIA" class="btn btn-info btn-sm text-white fw-bold rounded-pill" onclick="leerEstudioConIA()">
                                                        🤖 Leer y Cargar Valores
                                                    </button>
                                                </div>
                                            </div>
                                            <div id="ai_study_result_box" class="d-none mt-2 p-2 rounded-3 small" style="background-color: #0b0f19; color: #ffffff; border: 1px solid rgba(56, 189, 248, 0.4);"></div>
                                        </div>

                                        <p class="small text-muted mb-3"><i class="bi bi-info-circle me-1 text-primary"></i>Al escribir cada valor, debajo aparece automáticamente la referencia normal con flechas discretas (▲ arriba / ▼ abajo / ✓ en rango).</p>

                                        <div class="row g-3">
                                            <div class="col-md-4 col-sm-6">
                                                <label class="form-label text-muted small fw-bold">Hemoglobina (g/dL)</label>
                                                <input type="number" step="0.1" id="lab_hemo" class="form-control form-control-premium" placeholder="Ej: 14.2" oninput="evaluarLaboratorio('hemo')">
                                                <div id="hint_lab_hemo" class="ref-hint">Ref. normal: 12.0 – 17.5 g/dL</div>
                                            </div>
                                            <div class="col-md-4 col-sm-6">
                                                <label class="form-label text-muted small fw-bold">Glóbulos Rojos (M/µL)</label>
                                                <input type="number" step="0.01" id="lab_red" class="form-control form-control-premium" placeholder="Ej: 4.8" oninput="evaluarLaboratorio('red')">
                                                <div id="hint_lab_red" class="ref-hint">Ref. normal: 4.2 – 5.9 M/µL</div>
                                            </div>
                                            <div class="col-md-4 col-sm-6">
                                                <label class="form-label text-muted small fw-bold">Glóbulos Blancos (/µL)</label>
                                                <input type="number" id="lab_white" class="form-control form-control-premium" placeholder="Ej: 6500" oninput="evaluarLaboratorio('white')">
                                                <div id="hint_lab_white" class="ref-hint">Ref. normal: 4.500 – 11.000 /µL</div>
                                            </div>
                                            <div class="col-md-4 col-sm-6">
                                                <label class="form-label text-muted small fw-bold">Plaquetas (/µL)</label>
                                                <input type="number" id="lab_platelets" class="form-control form-control-premium" placeholder="Ej: 250000" oninput="evaluarLaboratorio('platelets')">
                                                <div id="hint_lab_platelets" class="ref-hint">Ref. normal: 150.000 – 450.000 /µL</div>
                                            </div>
                                            <div class="col-md-4 col-sm-6">
                                                <label class="form-label text-muted small fw-bold">Colesterol Total (mg/dL)</label>
                                                <input type="number" id="lab_chol" class="form-control form-control-premium" placeholder="Ej: 185" oninput="evaluarLaboratorio('chol')">
                                                <div id="hint_lab_chol" class="ref-hint">Ref. normal: 120 – 200 mg/dL</div>
                                            </div>
                                            <div class="col-md-4 col-sm-6">
                                                <label class="form-label text-muted small fw-bold">Colesterol HDL (mg/dL)</label>
                                                <input type="number" id="lab_hdl" class="form-control form-control-premium" placeholder="Ej: 52" oninput="evaluarLaboratorio('hdl')">
                                                <div id="hint_lab_hdl" class="ref-hint">Ref. normal: ≥ 40 mg/dL</div>
                                            </div>
                                            <div class="col-md-4 col-sm-6">
                                                <label class="form-label text-muted small fw-bold">Colesterol LDL (mg/dL)</label>
                                                <input type="number" id="lab_ldl" class="form-control form-control-premium" placeholder="Ej: 92" oninput="evaluarLaboratorio('ldl')">
                                                <div id="hint_lab_ldl" class="ref-hint">Ref. normal: &lt; 100 mg/dL</div>
                                            </div>
                                            <div class="col-md-4 col-sm-6">
                                                <label class="form-label text-muted small fw-bold">Triglicéridos (mg/dL)</label>
                                                <input type="number" id="lab_trig" class="form-control form-control-premium" placeholder="Ej: 120" oninput="evaluarLaboratorio('trig')">
                                                <div id="hint_lab_trig" class="ref-hint">Ref. normal: 30 – 150 mg/dL</div>
                                            </div>
                                            <div class="col-md-4 col-sm-6">
                                                <label class="form-label text-muted small fw-bold">HbA1c Glicosilada (%)</label>
                                                <input type="number" step="0.1" id="lab_hba1c" class="form-control form-control-premium" placeholder="Ej: 5.4" oninput="evaluarLaboratorio('hba1c')">
                                                <div id="hint_lab_hba1c" class="ref-hint">Ref. normal: 4.0 – 5.7 %</div>
                                            </div>
                                            <div class="col-md-4 col-sm-6">
                                                <label class="form-label text-muted small fw-bold">Creatinina (mg/dL)</label>
                                                <input type="number" step="0.01" id="lab_creatinine" class="form-control form-control-premium" placeholder="Ej: 0.95" oninput="evaluarLaboratorio('creatinine')">
                                                <div id="hint_lab_creatinine" class="ref-hint">Ref. normal: 0.60 – 1.30 mg/dL</div>
                                            </div>
                                            <div class="col-md-4 col-sm-6">
                                                <label class="form-label text-muted small fw-bold">Urea (mg/dL)</label>
                                                <input type="number" step="0.1" id="lab_urea" class="form-control form-control-premium" placeholder="Ej: 32" oninput="evaluarLaboratorio('urea')">
                                                <div id="hint_lab_urea" class="ref-hint">Ref. normal: 10 – 50 mg/dL</div>
                                            </div>
                                            <div class="col-md-4 col-sm-6">
                                                <label class="form-label text-muted small fw-bold">Ácido Úrico (mg/dL)</label>
                                                <input type="number" step="0.1" id="lab_uric_acid" class="form-control form-control-premium" placeholder="Ej: 5.1" oninput="evaluarLaboratorio('uric_acid')">
                                                <div id="hint_lab_uric_acid" class="ref-hint">Ref. normal: 3.5 – 7.2 mg/dL</div>
                                            </div>
                                            <div class="col-md-4 col-sm-6">
                                                <label class="form-label text-muted small fw-bold">TSH Tiroides (µUI/mL)</label>
                                                <input type="number" step="0.01" id="lab_tsh" class="form-control form-control-premium" placeholder="Ej: 2.1" oninput="evaluarLaboratorio('tsh')">
                                                <div id="hint_lab_tsh" class="ref-hint">Ref. normal: 0.40 – 4.00 µUI/mL</div>
                                            </div>
                                            <div class="col-md-4 col-sm-6">
                                                <label class="form-label text-muted small fw-bold">GOT / AST (U/L)</label>
                                                <input type="number" id="lab_got" class="form-control form-control-premium" placeholder="Ej: 24" oninput="evaluarLaboratorio('got')">
                                                <div id="hint_lab_got" class="ref-hint">Ref. normal: 10 – 40 U/L</div>
                                            </div>
                                            <div class="col-md-4 col-sm-6">
                                                <label class="form-label text-muted small fw-bold">GPT / ALT (U/L)</label>
                                                <input type="number" id="lab_gpt" class="form-control form-control-premium" placeholder="Ej: 28" oninput="evaluarLaboratorio('gpt')">
                                                <div id="hint_lab_gpt" class="ref-hint">Ref. normal: 7 – 56 U/L</div>
                                            </div>
                                        </div>

                                        {{-- PARÁMETROS LIBRES DE OTROS ESTUDIOS CON RANGO PERSONALIZADO --}}
                                        <div class="mt-4 pt-3 border-top">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <span class="small fw-bold text-primary"><i class="bi bi-plus-circle-dotted me-1"></i>Otros Parámetros de Estudios (Carga Libre con Rango)</span>
                                                <button type="button" class="btn btn-sm btn-outline-primary rounded-pill fw-bold" onclick="addCustomStudyRow()">
                                                    <i class="bi bi-plus-lg me-1"></i> Agregar Parámetro
                                                </button>
                                            </div>
                                            <div id="customStudiesContainer" class="d-flex flex-column gap-2"></div>
                                        </div>
                                    </div>
                                    @endif

                                    @if($verCardio)
                                    <!-- PESTAÑA: CARDIOLOGÍA ESPECIALIZADA -->
                                    <div class="tab-pane fade {{ $activeTab === 'cardio' ? 'show active' : '' }}" id="cardio-pane" role="tabpanel">
                                        <p class="small text-muted mb-3"><i class="bi bi-info-circle me-1 text-danger"></i>Módulo cardiovascular: estratificación de riesgo, ECG, ecocardiograma y capacidad funcional.</p>
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label class="form-label text-muted small fw-bold">Riesgo Cardiovascular Global (Framingham / SCORE)</label>
                                                <select id="cardio_riesgo" class="form-select form-select-premium">
                                                    <option value="">Seleccionar nivel...</option>
                                                    <option value="Bajo (<5%)">Bajo (< 5%)</option>
                                                    <option value="Moderado (5-10%)">Moderado (5-10%)</option>
                                                    <option value="Alto (10-20%)">Alto (10-20%)</option>
                                                    <option value="Muy Alto (>20% o evento previo)">Muy Alto (> 20% o evento previo)</option>
                                                </select>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label text-muted small fw-bold">Clase Funcional Insuficiencia Cardíaca (NYHA)</label>
                                                <select id="cardio_nyha" class="form-select form-select-premium">
                                                    <option value="">No aplica / Asintomático</option>
                                                    <option value="Clase I: Actividad habitual sin disnea">Clase I: Actividad habitual sin disnea</option>
                                                    <option value="Clase II: Limitación leve en actividad ordinaria">Clase II: Limitación leve en actividad ordinaria</option>
                                                    <option value="Clase III: Limitación marcada con actividad menor">Clase III: Limitación marcada con actividad menor</option>
                                                    <option value="Clase IV: Síntomas y disnea en reposo">Clase IV: Síntomas y disnea en reposo</option>
                                                </select>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label text-muted small fw-bold">Ritmo Electrocardiográfico (ECG)</label>
                                                <select id="cardio_ecg_ritmo" class="form-select form-select-premium">
                                                    <option value="Sinusal regular">Sinusal regular</option>
                                                    <option value="Fibrilación Auricular (FA)">Fibrilación Auricular (FA)</option>
                                                    <option value="Flutter Auricular">Flutter Auricular</option>
                                                    <option value="Ritmo de Marcapasos">Ritmo de Marcapasos</option>
                                                    <option value="Taquicardia Supraventricular">Taquicardia Supraventricular</option>
                                                    <option value="Extrasístoles frecuentes">Extrasístoles frecuentes</option>
                                                </select>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label text-muted small fw-bold">Intervalo PR / QTc (ms)</label>
                                                <input type="text" id="cardio_ecg_qtc" class="form-control form-control-premium" placeholder="Ej: PR 160ms / QTc 420ms">
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label text-muted small fw-bold">FEVI - Fracción de Eyección (%)</label>
                                                <input type="number" id="cardio_fevi" class="form-control form-control-premium" placeholder="Ej: 58 (Normal >50%)" min="10" max="85" oninput="evaluarCardioFevi()">
                                                <div id="hint_cardio_fevi" class="ref-hint">Ref. normal: 55 – 70 %</div>
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label text-muted small fw-bold d-block mb-2">Síntomas Cardinales Cardiovasculares</label>
                                                <div class="d-flex flex-wrap gap-2">
                                                    @foreach(['Disnea de esfuerzo', 'Dolor precordial / Angor', 'Palpitaciones', 'Edemas en MMII', 'Síncope / Mareos', 'Ortopnea'] as $sintCardio)
                                                        <label class="btn btn-sm btn-outline-danger rounded-pill px-3 py-1 fw-semibold d-inline-flex align-items-center gap-1" style="cursor:pointer;">
                                                            <input type="checkbox" class="form-check-input m-0 cardio-sintoma-check" value="{{ $sintCardio }}">
                                                            <span>{{ $sintCardio }}</span>
                                                        </label>
                                                    @endforeach
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label text-muted small fw-bold">Hallazgos Ecocardiográficos / Holter / Ergometría</label>
                                                <textarea id="cardio_hallazgos" class="form-control form-control-premium" rows="2" placeholder="Ej: Motilidad parietal conservada, sin valvulopatías severas ni signos de sobrecarga ventricular."></textarea>
                                            </div>
                                        </div>
                                    </div>
                                    @endif

                                    @if($verKine)
                                    <!-- PESTAÑA: KINESIOLOGÍA Y REHABILITACIÓN (CON MAPA CORPORAL INTERACTIVO SVG) -->
                                    <div class="tab-pane fade {{ $activeTab === 'kine' ? 'show active' : '' }}" id="kine-pane" role="tabpanel">
                                        <p class="small text-muted mb-3"><i class="bi bi-info-circle me-1 text-success"></i>Módulo de Fisioterapia y Kinesiología: Mapa Corporal interactivo (Body Chart), Escala de dolor EVA, Fuerza Muscular (Daniels), ROM y control de sesiones.</p>

                                        {{-- Mapa Corporal Anatómico Interactivo SVG --}}
                                        <div class="mb-4">
                                            @include('empresa.medical_records.components.body_chart_kine', [
                                                'readonly' => false,
                                                'initialData' => $kineMapaAcumulado ?? [],
                                                'containerId' => 'kine_create'
                                            ])
                                        </div>

                                        <div class="row g-3">
                                            <div class="col-md-5">
                                                <label class="form-label text-muted small fw-bold">Zona Anatómica / Lesión Evaluada</label>
                                                <input type="text" id="kine_region" class="form-control form-control-premium" placeholder="Ej: Manguito rotador derecho / Región Lumbar">
                                            </div>
                                            <div class="col-md-2 col-6">
                                                <label class="form-label text-muted small fw-bold">Sesión Nº</label>
                                                <input type="number" id="kine_sesion_actual" class="form-control form-control-premium" min="1" placeholder="Ej: 3">
                                            </div>
                                            <div class="col-md-2 col-6">
                                                <label class="form-label text-muted small fw-bold">De Total</label>
                                                <input type="number" id="kine_sesiones_totales" class="form-control form-control-premium" min="1" placeholder="Ej: 10">
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label text-muted small fw-bold">Fuerza Muscular (Daniels)</label>
                                                <select id="kine_daniels" class="form-select form-control-premium">
                                                    <option value="">Seleccionar...</option>
                                                    <option value="5/5 Normal">5/5 — Normal</option>
                                                    <option value="4/5 Buena">4/5 — Buena (resiste)</option>
                                                    <option value="3/5 Regular">3/5 — Vence gravedad</option>
                                                    <option value="2/5 Mala">2/5 — Sin gravedad</option>
                                                    <option value="1/5 Vestigios">1/5 — Contracción leve</option>
                                                    <option value="0/5 Nula">0/5 — Sin contracción</option>
                                                </select>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label text-muted small fw-bold">Escala Visual Analógica de Dolor (EVA 0 - 10)</label>
                                                <div class="d-flex align-items-center gap-3">
                                                    <input type="range" class="form-range" id="kine_eva" min="0" max="10" step="1" value="4" oninput="document.getElementById('eva_val_label').innerText = this.value + '/10'">
                                                    <span id="eva_val_label" class="badge bg-danger px-3 py-2 fw-bold fs-6">4/10</span>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label text-muted small fw-bold d-block mb-1">Agentes Físicos Aplicados</label>
                                                <div class="d-flex flex-wrap gap-1">
                                                    @foreach(['Magnetoterapia', 'Ultrasonido', 'TENS / Electro', 'Crioterapia', 'Láser', 'Terapia Manual', 'Ejercicios / Propiocepción'] as $agente)
                                                        <label class="btn btn-sm btn-outline-success rounded-pill px-2 py-1 x-small fw-semibold d-inline-flex align-items-center gap-1" style="cursor:pointer;">
                                                            <input type="checkbox" class="form-check-input m-0 kine-agente-check" value="{{ $agente }}">
                                                            <span>{{ $agente }}</span>
                                                        </label>
                                                    @endforeach
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label text-muted small fw-bold">Rango de Movilidad Articular (ROM) y Palpación</label>
                                                <textarea id="kine_rom" class="form-control form-control-premium" rows="2" placeholder="Ej: Flexión limitada a 110°, dolor en rotación externa. Contractura moderada en paravertebrales."></textarea>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label text-muted small fw-bold">Plan Kinésico / Evolución de Sesión</label>
                                                <textarea id="kine_plan" class="form-control form-control-premium" rows="2" placeholder="Ej: Magnetoterapia 20 min, ultrasonido 1MHz, ejercicios de propiocepción y fortalecimiento excéntrico."></textarea>
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                    @if($verTrauma)
                                    <!-- PESTAÑA: TRAUMATOLOGÍA Y ORTOPEDIA (CON MAPA OSTEOARTICULAR INTERACTIVO SVG) -->
                                    <div class="tab-pane fade {{ $activeTab === 'trauma' ? 'show active' : '' }}" id="trauma-pane" role="tabpanel">
                                        <p class="small text-muted mb-3"><i class="bi bi-info-circle me-1 text-warning"></i>Módulo de Traumatología y Ortopedia: Mapa Osteoarticular interactivo, mecanismo de lesión, inmovilización e imágenes diagnósticas.</p>

                                        {{-- Mapa Osteoarticular Interactivo SVG --}}
                                        <div class="mb-4">
                                            @include('empresa.medical_records.components.mapa_traumatologia', [
                                                'readonly' => false,
                                                'initialData' => $traumaMapaAcumulado ?? [],
                                                'containerId' => 'trauma_create'
                                            ])
                                        </div>

                                        <div class="row g-3">
                                            <div class="col-md-4">
                                                <label class="form-label text-muted small fw-bold">Zona Anatómica / Articulación</label>
                                                <input type="text" id="trauma_zona" class="form-control form-control-premium" placeholder="Ej: Rodilla derecha / Muñeca / Columna lumbar">
                                            </div>
                                            <div class="col-md-2">
                                                <label class="form-label text-muted small fw-bold">Lateralidad</label>
                                                <select id="trauma_lateralidad" class="form-select form-control-premium">
                                                    <option value="">Seleccionar...</option>
                                                    <option value="Derecha">Derecha</option>
                                                    <option value="Izquierda">Izquierda</option>
                                                    <option value="Bilateral">Bilateral</option>
                                                    <option value="Axial / Central">Axial / Central</option>
                                                </select>
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label text-muted small fw-bold">Tipo / Mecanismo</label>
                                                <select id="trauma_mecanismo" class="form-select form-control-premium">
                                                    <option value="">Seleccionar...</option>
                                                    <option value="Traumatismo directo / Caída">Traumatismo / Caída</option>
                                                    <option value="Esguince / Distensión">Esguince / Distensión</option>
                                                    <option value="Fractura">Fractura</option>
                                                    <option value="Luxación">Luxación</option>
                                                    <option value="Sobrecarga / Degenerativo">Sobrecarga / Degenerativo</option>
                                                    <option value="Control Post-Quirúrgico">Control Post-Quirúrgico</option>
                                                </select>
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label text-muted small fw-bold">Inmovilización / Órtesis</label>
                                                <select id="trauma_inmovilizacion" class="form-select form-control-premium">
                                                    <option value="">Sin inmovilización</option>
                                                    <option value="Yeso / Valva">Yeso / Valva</option>
                                                    <option value="Bota Walker">Bota Walker</option>
                                                    <option value="Férula / Inmovilizador">Férula / Inmovilizador</option>
                                                    <option value="Cabestrillo">Cabestrillo</option>
                                                    <option value="Collar Cervical">Collar Cervical</option>
                                                    <option value="Indicación Quirúrgica">Indicación Quirúrgica</option>
                                                </select>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label text-muted small fw-bold">Hallazgos en Imágenes (Rx / RMN / TAC / Eco)</label>
                                                <textarea id="trauma_imagenes" class="form-control form-control-premium" rows="2" placeholder="Ej: Rx frente y perfil sin trazo fracturario evidente. RMN informa desgarro parcial de LCA."></textarea>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label text-muted small fw-bold">Conducta Terapéutica / Rehabilitación</label>
                                                <textarea id="trauma_conducta" class="form-control form-control-premium" rows="2" placeholder="Ej: Bota Walker 15 días, crioterapia local, AINEs y derivación a 10 sesiones de kinesiología."></textarea>
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                </div>

                                <!-- Entrada oculta que recibirá la serialización JSON del formulario antes de submit -->
                                <input type="hidden" name="specialized_data" id="specialized_data">
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-12">
                        {{-- Estudios entregados por el paciente y digitalizados en Recepción --}}
                        <div class="glass-card p-4 mb-4" id="reception_studies_card" style="background: {{ $modoOscuro ? 'rgba(15, 23, 42, 0.55)' : 'rgba(240, 249, 255, 0.9)' }}; border-left: 4px solid #0ea5e9 !important;">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h6 class="fw-bold mb-0" style="color: {{ $modoOscuro ? '#ffffff' : '#0f172a' }};">
                                    <i class="bi bi-folder-check me-2 text-info"></i>Estudios de Recepción
                                </h6>
                                <span id="reception_studies_count" class="badge bg-info text-dark rounded-pill fw-bold">{{ isset($receptionStudies) ? $receptionStudies->count() : 0 }}</span>
                            </div>
                            <p class="x-small text-muted mb-2">Análisis, radiografías y órdenes que el paciente entregó en Admisión/Recepción.</p>
                            <div id="reception_studies_list" class="d-flex flex-column gap-2">
                                @if(isset($receptionStudies) && $receptionStudies->count() > 0)
                                    @foreach($receptionStudies as $st)
                                        <a href="{{ \App\Http\Controllers\Empresa\MedicalRecordController::resolveStudyUrl($st->file_path) }}" target="_blank"
                                           class="d-flex align-items-center justify-content-between p-2 rounded-3 border text-decoration-none"
                                           style="background: rgba(14, 165, 233, 0.08); border-color: rgba(14, 165, 233, 0.25) !important;">
                                            <div class="text-truncate pe-2">
                                                <div class="small fw-bold text-dark text-truncate">📄 {{ $st->file_name }}</div>
                                                <div class="x-small text-muted">{{ $st->created_at?->format('d/m/Y H:i') }}</div>
                                            </div>
                                            <span class="badge bg-info text-dark rounded-pill flex-shrink-0">Abrir</span>
                                        </a>
                                    @endforeach
                                @else
                                    <div class="x-small text-muted fst-italic">Sin estudios cargados por recepción para este paciente.</div>
                                @endif
                            </div>
                        </div>

                        <div class="glass-card p-4 mb-4" style="background: {{ $modoOscuro ? 'rgba(30, 41, 59, 0.3)' : 'rgba(248, 250, 252, 0.8)' }};">
                            <h6 class="fw-bold mb-3" style="color: {{ $modoOscuro ? '#ffffff' : '#1e293b' }};"><i class="bi bi-paperclip me-2 text-primary"></i>Archivos y Estudios</h6>
                            <p class="x-small text-muted mb-3">Adjunte radiografías, informes externos o PDFs. Se guardarán de forma segura.</p>
                            <input type="file" name="attachments[]" class="form-control form-control-premium bg-white mb-2" multiple>
                            <div class="d-flex flex-wrap gap-1">
                                <span class="badge bg-white text-muted border x-small">PDF</span>
                                <span class="badge bg-white text-muted border x-small">JPG</span>
                                <span class="badge bg-white text-muted border x-small">PNG</span>
                            </div>
                        </div>

                        <!-- Tarjeta para Programar Próxima Cita / Turno -->
                        <div class="glass-card p-4 mb-4" style="background: {{ $modoOscuro ? 'rgba(30, 41, 59, 0.3)' : 'rgba(248, 250, 252, 0.8)' }}; border-left: 4px solid var(--color-primario, #0d6efd);">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h6 class="fw-bold mb-0" style="color: {{ $modoOscuro ? '#ffffff' : '#1e293b' }};">
                                    <i class="bi bi-calendar-plus me-2 text-primary"></i>Próxima Visita / Turno
                                </h6>
                                <div class="form-check form-switch m-0">
                                    <input class="form-check-input" type="checkbox" id="proximo_turno_activo" name="proximo_turno_activo" value="1" onchange="toggleProximoTurno(this)">
                                </div>
                            </div>
                            <p class="x-small text-muted mb-3">El médico puede programar directamente el turno de control. Quedará registrado con su autoría médica.</p>

                            <div id="seccion_proximo_turno" class="d-none">
                                <div class="row g-2 mb-2">
                                    <div class="col-7">
                                        <label class="x-small text-muted fw-bold">Fecha</label>
                                        <input type="date" name="proximo_turno_fecha" class="form-control form-control-sm form-control-premium" min="{{ date('Y-m-d') }}">
                                    </div>
                                    <div class="col-5">
                                        <label class="x-small text-muted fw-bold">Hora</label>
                                        <input type="time" name="proximo_turno_hora" class="form-control form-control-sm form-control-premium" value="09:00">
                                    </div>
                                </div>
                                <div class="mb-2">
                                    <label class="x-small text-muted fw-bold">Profesional a Cargo</label>
                                    <select name="proximo_turno_user_id" class="form-select form-select-sm form-select-premium">
                                        @foreach($profesionales ?? [] as $prof)
                                            <option value="{{ $prof->id }}" {{ $prof->id == auth()->id() ? 'selected' : '' }}>
                                                {{ $prof->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-2">
                                    <label class="x-small text-muted fw-bold">Servicio / Motivo de Turno</label>
                                    <select name="proximo_turno_servicio_id" class="form-select form-select-sm form-select-premium">
                                        @foreach($servicios ?? [] as $serv)
                                            <option value="{{ $serv->id }}">{{ $serv->nombre }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="x-small text-muted fw-bold">Indicaciones para el Turno</label>
                                    <input type="text" name="proximo_turno_notas" class="form-control form-control-sm form-control-premium" placeholder="Ej: Control post-tratamiento 15 días">
                                </div>
                            </div>
                        </div>

                        <div class="glass-card p-4 mb-4" style="background: {{ $modoOscuro ? 'rgba(30, 41, 59, 0.3)' : 'rgba(248, 250, 252, 0.8)' }};">
                            <h6 class="fw-bold mb-3" style="color: {{ $modoOscuro ? '#ffffff' : '#1e293b' }};"><i class="bi bi-shield-lock me-2 text-primary"></i>Notas Internas Privadas</h6>
                            <p class="x-small text-muted mb-3">Información confidencial para el equipo médico. No se imprime en informes para el paciente.</p>
                            <textarea name="internal_notes" class="form-control form-control-premium" rows="6" placeholder="Escriba notas privadas aquí...">{{ old('internal_notes') }}</textarea>
                        </div>

                        <div class="d-grid gap-3">
                            <button type="submit" class="btn btn-primary btn-save-medical shadow-lg text-white">
                                <i class="bi bi-cloud-arrow-up-fill me-2"></i> GUARDAR REGISTRO DE HCE
                            </button>
                            <a href="{{ route('empresa.medical_records.index') }}" class="btn btn-link text-muted text-decoration-none text-center small">Descartar cambios</a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Sincronización en vivo del Odontograma e Historial Interdisciplinario al seleccionar paciente
    document.addEventListener('DOMContentLoaded', function() {
        const patientSelect = document.querySelector('select[name="client_id"]');
        if (patientSelect) {
            // Si ya viene preseleccionado por URL
            if (patientSelect.value) {
                cargarHistorialOdontograma(patientSelect.value);
                cargarResumenInterdisciplinario(patientSelect.value);
            }

            patientSelect.addEventListener('change', function() {
                const patientId = this.value;
                if (!patientId) {
                    const alertBox = document.getElementById('odontograma_history_alert');
                    if (alertBox) alertBox.classList.add('d-none');
                    if (typeof window.cargarOdontogramaData === 'function') {
                        window.cargarOdontogramaData('odontograma_create', {});
                    }
                    ocultarBarraInterdisciplinaria();
                    return;
                }
                cargarHistorialOdontograma(patientId);
                cargarResumenInterdisciplinario(patientId);
            });
        }
    });

    let currentInterSummary = null;

    function cargarResumenInterdisciplinario(patientId) {
        fetch(`/empresa/api/patients/${patientId}/interdisciplinary-summary`, {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(res => res.json())
        .then(data => {
            currentInterSummary = data;
            renderInterdisciplinaryButtons(data);
            renderReceptionStudies(data.reception_studies || []);
            // Sincronizar mapas acumulados de Kinesiología y Traumatología al cambiar paciente
            if (window.kineChartRegistry && window.kineChartRegistry['kine_create']) {
                window.kineChartRegistry['kine_create'].data = data.consolidated_kine_map || {};
                if (typeof window.kineRender === 'function') window.kineRender('kine_create');
            }
            if (window.traumaMapRegistry && window.traumaMapRegistry['trauma_create']) {
                window.traumaMapRegistry['trauma_create'].data = data.consolidated_trauma_map || {};
                if (typeof window.traumaRender === 'function') window.traumaRender('trauma_create');
            }
        })
        .catch(err => {
            console.error('Error al cargar resumen interdisciplinario:', err);
        });
    }

    /**
     * Renderiza en tiempo real los estudios digitalizados por Recepción para el paciente seleccionado
     */
    function renderReceptionStudies(studies) {
        const listEl = document.getElementById('reception_studies_list');
        const countEl = document.getElementById('reception_studies_count');
        if (!listEl) return;
        if (countEl) countEl.innerText = studies.length;
        if (!studies.length) {
            listEl.innerHTML = '<div class="x-small text-muted fst-italic">Sin estudios cargados por recepción para este paciente.</div>';
            return;
        }
        listEl.innerHTML = studies.map(st => `
            <a href="${st.url}" target="_blank"
               class="d-flex align-items-center justify-content-between p-2 rounded-3 border text-decoration-none"
               style="background: rgba(14, 165, 233, 0.08); border-color: rgba(14, 165, 233, 0.25) !important;">
                <div class="text-truncate pe-2">
                    <div class="small fw-bold text-dark text-truncate">📄 ${st.file_name}</div>
                    <div class="x-small text-muted">${st.date || ''}</div>
                </div>
                <span class="badge bg-info text-dark rounded-pill flex-shrink-0">Abrir</span>
            </a>
        `).join('');
    }

    function renderInterdisciplinaryButtons(data) {
        const bar = document.getElementById('interdisciplinary_bar');
        const container = document.getElementById('interdisciplinary_buttons');
        if (!bar || !container) return;

        container.innerHTML = '';
        let countButtons = 0;

        const especialidadPropia = "{{ auth()->user()->especialidad_clinica_efectiva ?? 'clinica_general' }}";

        // Botón Clínica Médica (visible para odontólogos, cardiólogos, kinesiólogos si el paciente tiene controles clínicos)
        if (data.has_clinica && especialidadPropia !== 'clinica_general') {
            countButtons++;
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'btn btn-sm btn-outline-primary rounded-pill fw-bold d-flex align-items-center gap-1 shadow-sm';
            btn.innerHTML = `<span class="fs-6">🩺</span> Actividad Clínica Médica <span class="badge bg-primary text-white rounded-pill ms-1">${data.clinica_count}</span>`;
            btn.onclick = () => mostrarDetalleInterdisciplinario('clinica');
            container.appendChild(btn);
        }

        // Botón Odontología (visible si no es odontólogo y el paciente tiene actividad dental)
        if (data.has_odonto && especialidadPropia !== 'odontologia') {
            countButtons++;
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'btn btn-sm btn-outline-info rounded-pill fw-bold d-flex align-items-center gap-1 shadow-sm';
            btn.innerHTML = `<span class="fs-6">🦷</span> Actividad Odontología <span class="badge bg-info text-white rounded-pill ms-1">${data.odonto_count}</span>`;
            btn.onclick = () => mostrarDetalleInterdisciplinario('odonto');
            container.appendChild(btn);
        }

        // Botón Cardiología
        if (data.has_cardio && especialidadPropia !== 'cardiologia') {
            countButtons++;
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'btn btn-sm btn-outline-danger rounded-pill fw-bold d-flex align-items-center gap-1 shadow-sm';
            btn.innerHTML = `<span class="fs-6">🫀</span> Actividad Cardiología <span class="badge bg-danger text-white rounded-pill ms-1">${data.cardio_count}</span>`;
            btn.onclick = () => mostrarDetalleInterdisciplinario('cardio');
            container.appendChild(btn);
        }

        // Botón Kinesiología
        if (data.has_kine && especialidadPropia !== 'kinesiologia') {
            countButtons++;
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'btn btn-sm btn-outline-success rounded-pill fw-bold d-flex align-items-center gap-1 shadow-sm';
            btn.innerHTML = `<span class="fs-6">🏃</span> Actividad Kinesiología <span class="badge bg-success text-white rounded-pill ms-1">${data.kine_count}</span>`;
            btn.onclick = () => mostrarDetalleInterdisciplinario('kine');
            container.appendChild(btn);
        }

        // Si tiene al menos una actividad de otra área, mostramos la barra; si no, queda totalmente oculta
        if (countButtons > 0) {
            bar.classList.remove('d-none');
        } else {
            bar.classList.add('d-none');
        }
        cerrarVisorInterdisciplinario();
    }

    function mostrarDetalleInterdisciplinario(tipo) {
        if (!currentInterSummary) return;

        const box = document.getElementById('interdisciplinary_viewer_box');
        const title = document.getElementById('interdisciplinary_viewer_title');
        const content = document.getElementById('interdisciplinary_viewer_content');

        box.classList.remove('d-none');

        if (tipo === 'clinica') {
            const last = currentInterSummary.last_clinica;
            const v = (last && last.vitals) ? last.vitals : {};
            title.className = 'badge bg-primary text-white px-2 py-1 x-small fw-bold';
            title.innerHTML = '🩺 Historial de Clínica Médica';
            content.innerHTML = `
                <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                    <div>
                        <strong class="text-dark">Último Control Clínico: ${last ? last.date : 'S/D'}</strong>
                        <div class="x-small text-muted">Profesional: <strong>${last ? last.doctor : 'Médico Clínico'}</strong></div>
                    </div>
                </div>
                <div class="d-flex flex-wrap gap-2 mb-2">
                    ${v.sys ? `<span class="badge bg-light text-dark border">PA: <strong>${v.sys}/${v.dia || ''} mmHg</strong></span>` : ''}
                    ${v.glucose ? `<span class="badge bg-light text-dark border">Glucemia: <strong>${v.glucose} mg/dL</strong></span>` : ''}
                    ${v.heart ? `<span class="badge bg-light text-dark border">FC: <strong>${v.heart} lpm</strong></span>` : ''}
                    ${v.weight ? `<span class="badge bg-light text-dark border">Peso: <strong>${v.weight} kg</strong></span>` : ''}
                </div>
                <div>
                    <span class="x-small text-muted fw-bold d-block">Diagnóstico / Evolución Clínica:</span>
                    <p class="mb-0 small text-dark">${last && last.diagnosis ? last.diagnosis : 'Sin diagnóstico registrado'}</p>
                </div>
            `;
        } else if (tipo === 'odonto') {
            const last = currentInterSummary.last_odonto;
            title.className = 'badge bg-info text-white px-2 py-1 x-small fw-bold';
            title.innerHTML = '🦷 Historial Odontológico';
            content.innerHTML = `
                <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                    <div>
                        <strong class="text-dark">Última Atención Odontológica: ${last ? last.date : 'S/D'}</strong>
                        <div class="x-small text-muted">Profesional: <strong>${last ? last.doctor : 'Odontólogo'}</strong></div>
                    </div>
                    <span class="badge bg-info-subtle text-info border border-info-subtle fw-bold">${last ? last.piezas_count : 0} piezas registradas</span>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-md-6">
                        <span class="x-small text-muted fw-bold d-block">Diagnóstico / Hallazgos Bucomaxilofaciales:</span>
                        <p class="mb-0 small text-dark">${last && last.diagnosis ? last.diagnosis : 'Sin diagnóstico registrado'}</p>
                    </div>
                    <div class="col-md-6">
                        <span class="x-small text-muted fw-bold d-block">Tratamiento Odontológico Realizado:</span>
                        <p class="mb-0 small text-dark">${last && last.treatment ? last.treatment : 'Sin tratamiento registrado'}</p>
                    </div>
                </div>
                <div class="p-2 rounded bg-light border x-small text-muted">
                    <i class="bi bi-shield-check text-success me-1"></i>
                    Información en solo lectura para soporte clínico. No altera el odontograma ni la evolución dental actual.
                </div>
            `;
        } else if (tipo === 'cardio') {
            const last = currentInterSummary.last_cardio;
            title.className = 'badge bg-danger text-white px-2 py-1 x-small fw-bold';
            title.innerHTML = '🫀 Historial Cardiológico';
            content.innerHTML = `
                <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                    <div>
                        <strong class="text-dark">Última Evaluación Cardiológica: ${last ? last.date : 'S/D'}</strong>
                        <div class="x-small text-muted">Profesional: <strong>${last ? last.doctor : 'Cardiólogo'}</strong></div>
                    </div>
                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle fw-bold">FEVI: ${last && last.fevi ? last.fevi + '%' : 'S/D'}</span>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-md-4">
                        <span class="x-small text-muted fw-bold d-block">Riesgo Cardiovascular:</span>
                        <strong class="text-danger small">${last && last.riesgo ? last.riesgo : 'No estratificado'}</strong>
                    </div>
                    <div class="col-md-4">
                        <span class="x-small text-muted fw-bold d-block">Clase NYHA:</span>
                        <span class="text-dark small">${last && last.nyha ? last.nyha : 'Asintomático / No aplica'}</span>
                    </div>
                    <div class="col-md-4">
                        <span class="x-small text-muted fw-bold d-block">Ritmo ECG:</span>
                        <strong class="text-primary small">${last && last.ecg ? last.ecg : 'Sin ECG cargado'}</strong>
                    </div>
                    <div class="col-12 mt-2">
                        <span class="x-small text-muted fw-bold d-block">Estudios / Eco / Holter:</span>
                        <p class="mb-0 small text-dark">${last && last.hallazgos ? last.hallazgos : 'Sin observaciones adicionales'}</p>
                    </div>
                </div>
            `;
        } else if (tipo === 'kine') {
            const last = currentInterSummary.last_kine;
            title.className = 'badge bg-success text-white px-2 py-1 x-small fw-bold';
            title.innerHTML = '🏃 Historial Kinésico / Fisioterapia';
            content.innerHTML = `
                <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                    <div>
                        <strong class="text-dark">Última Sesión de Kinesiología: ${last ? last.date : 'S/D'}</strong>
                        <div class="x-small text-muted">Profesional: <strong>${last ? last.doctor : 'Kinesiólogo'}</strong></div>
                    </div>
                    <span class="badge bg-danger text-white fw-bold">Dolor EVA: ${last && last.eva ? last.eva + '/10' : 'S/D'}</span>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-md-6">
                        <span class="x-small text-muted fw-bold d-block">Zona Anatómica / Lesión:</span>
                        <strong class="text-dark small">${last && last.region ? last.region : 'No especificada'}</strong>
                    </div>
                    <div class="col-md-6">
                        <span class="x-small text-muted fw-bold d-block">Movilidad (ROM) y Palpación:</span>
                        <p class="mb-0 small text-dark">${last && last.rom ? last.rom : 'Sin datos de movilidad'}</p>
                    </div>
                    <div class="col-12 mt-2">
                        <span class="x-small text-muted fw-bold d-block">Plan Fisiokinésico / Agentes:</span>
                        <p class="mb-0 small text-dark">${last && last.plan ? last.plan : 'Sin plan registrado'}</p>
                    </div>
                </div>
            `;
        }
    }

    function cerrarVisorInterdisciplinario() {
        const box = document.getElementById('interdisciplinary_viewer_box');
        if (box) box.classList.add('d-none');
    }

    function ocultarBarraInterdisciplinaria() {
        const bar = document.getElementById('interdisciplinary_bar');
        if (bar) bar.classList.add('d-none');
        cerrarVisorInterdisciplinario();
    }

    function cargarHistorialOdontograma(patientId) {
        const alertBox = document.getElementById('odontograma_history_alert');
        const alertMsg = document.getElementById('odontograma_history_msg');

        fetch(`/empresa/api/patients/${patientId}/odontograma`, {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(res => res.json())
        .then(data => {
            const odonto = data.odontograma || {};
            const keysCount = Object.keys(odonto).length;

            if (typeof window.cargarOdontogramaData === 'function') {
                window.cargarOdontogramaData('odontograma_create', odonto);
            }

            if (alertBox && alertMsg) {
                if (keysCount > 0) {
                    alertMsg.innerHTML = `<strong>¡Historial cargado!</strong> Se arrastraron <strong>${keysCount} piezas con antecedentes</strong> de visitas previas. Modifique o agregue las novedades clínicas de esta consulta.`;
                    alertBox.classList.remove('d-none');
                } else {
                    alertMsg.innerHTML = `El paciente no tiene registros odontológicos previos. Se inicia con odontograma limpio (boca sana).`;
                    alertBox.classList.remove('d-none');
                }
            }
        })
        .catch(err => {
            console.error('Error al sincronizar odontograma histórico:', err);
        });
    }

    function recargarOdontoPaciente() {
        const patientSelect = document.querySelector('select[name="client_id"]');
        if (patientSelect && patientSelect.value) {
            cargarHistorialOdontograma(patientSelect.value);
        }
    }
    function toggleProximoTurno(checkbox) {
        const sec = document.getElementById('seccion_proximo_turno');
        if (checkbox.checked) {
            sec.classList.remove('d-none');
        } else {
            sec.classList.add('d-none');
        }
    }

    function toggleMedDuration(select) {
        const row = select.closest('tr');
        const durationInput = row.querySelector('.med-duration');
        if (select.value === 'temporal') {
            durationInput.disabled = false;
            if (!durationInput.value) durationInput.value = '15';
            durationInput.focus();
        } else {
            durationInput.disabled = true;
            durationInput.value = '';
        }
    }

    function addMedRow() {
        const tbody = document.getElementById('medsRows');
        const tr = document.createElement('tr');
        tr.className = 'med-row';
        tr.innerHTML = `
            <td><input type="text" class="form-control form-control-sm med-name" placeholder="Ej: Valsartán 160mg / Amoxicilina 875mg"></td>
            <td>
                <select class="form-select form-select-sm med-type" onchange="toggleMedDuration(this)">
                    <option value="permanente">Permanente / Crónico</option>
                    <option value="temporal">Tratamiento Temporal</option>
                </select>
            </td>
            <td>
                <input type="number" class="form-control form-control-sm med-duration" placeholder="Días" min="1" disabled>
            </td>
            <td><input type="text" class="form-control form-control-sm med-dose" placeholder="Ej: 1 comp"></td>
            <td><input type="text" class="form-control form-control-sm med-freq" placeholder="Ej: cada 8 hs"></td>
            <td>
                <select class="form-select form-select-sm med-route">
                    <option value="Oral">Vía Oral</option>
                    <option value="Sublingual">Vía Sublingual</option>
                    <option value="Intravenosa">Vía Intravenosa</option>
                    <option value="Intramuscular">Vía Intramuscular</option>
                    <option value="Cutánea">Vía Tópica/Cutánea</option>
                    <option value="Inhalatoria">Vía Inhalatoria</option>
                </select>
            </td>
            <td><button type="button" class="btn btn-sm btn-outline-danger border-0 rounded-circle" onclick="removeMedRow(this)"><i class="bi bi-trash"></i></button></td>
        `;
        tbody.appendChild(tr);
    }

    function removeMedRow(button) {
        const rows = document.querySelectorAll('.med-row');
        if (rows.length > 1) {
            button.closest('tr').remove();
        } else {
            // Limpiar valores de la única fila restante si es la última
            const row = button.closest('tr');
            row.querySelector('.med-name').value = '';
            row.querySelector('.med-dose').value = '';
            row.querySelector('.med-freq').value = '';
        }
    }

    // Función para agregar Campos Dinámicos / Tags
    function addDynamicField() {
        const keyInput = document.getElementById('dyn_key');
        const valInput = document.getElementById('dyn_value');
        if (!keyInput || !valInput) return;

        const key = keyInput.value.trim();
        const val = valInput.value.trim();

        if (!key || !val) {
            alert('Por favor, ingresa tanto la propiedad como el detalle del campo.');
            return;
        }

        const container = document.getElementById('dynamicFieldsContainer');
        
        // Crear elemento badge
        const badge = document.createElement('span');
        badge.className = 'badge bg-primary text-white d-flex align-items-center gap-2 px-3 py-2 dynamic-field-badge rounded-pill shadow-sm';
        badge.setAttribute('data-key', key);
        badge.setAttribute('data-value', val);
        badge.style.fontSize = '0.85rem';
        badge.style.border = '1px solid rgba(255,255,255,0.1)';
        badge.innerHTML = `
            <strong>${key}:</strong> ${val}
            <i class="bi bi-x-circle-fill text-white-50 ms-1 fs-6" style="cursor:pointer;" onclick="this.parentElement.remove()" title="Eliminar"></i>
        `;

        container.appendChild(badge);

        // Limpiar inputs
        keyInput.value = '';
        valInput.value = '';
        keyInput.focus();
    }

    // Interceptar el envío del formulario para serializar la data estructurada
    document.querySelector('form').addEventListener('submit', function(e) {
        // Signos Vitales (incluye SpO2 y Temperatura)
        const vitals = {
            sys: document.getElementById('vital_sys')?.value || '',
            dia: document.getElementById('vital_dia')?.value || '',
            glucose: document.getElementById('vital_glucose')?.value || '',
            heart: document.getElementById('vital_heart')?.value || '',
            weight: document.getElementById('vital_weight')?.value || '',
            spo2: document.getElementById('vital_spo2')?.value || '',
            temp: document.getElementById('vital_temp')?.value || ''
        };

        // Recetas / Medicamentos
        const medications = [];
        document.querySelectorAll('.med-row').forEach(row => {
            const name = row.querySelector('.med-name').value.trim();
            if (name) {
                const type = row.querySelector('.med-type')?.value || 'permanente';
                const duration = row.querySelector('.med-duration')?.value ? parseInt(row.querySelector('.med-duration').value) : null;
                medications.push({
                    name: name,
                    type: type,
                    duration_days: duration,
                    dose: row.querySelector('.med-dose').value.trim(),
                    frequency: row.querySelector('.med-freq').value.trim(),
                    route: row.querySelector('.med-route').value
                });
            }
        });

        // Laboratorio Completo
        const labs = obtenerValoresLaboratorio();

        // Parámetros Libres de Otros Estudios
        const customStudies = obtenerEstudiosLibres();

        // Cardiología Especializada (incluye síntomas cardinales seleccionados)
        const cardioSintomas = [];
        document.querySelectorAll('.cardio-sintoma-check:checked').forEach(chk => cardioSintomas.push(chk.value));
        const cardio = {
            riesgo_cardiovascular: document.getElementById('cardio_riesgo')?.value || '',
            nyha: document.getElementById('cardio_nyha')?.value || '',
            ecg_ritmo: document.getElementById('cardio_ecg_ritmo')?.value || '',
            ecg_qtc: document.getElementById('cardio_ecg_qtc')?.value || '',
            fevi: document.getElementById('cardio_fevi')?.value || '',
            sintomas: cardioSintomas,
            hallazgos: document.getElementById('cardio_hallazgos')?.value || ''
        };

        // Kinesiología Especializada (incluye Mapa Corporal SVG, sesiones, Escala Daniels y agentes físicos)
        const kineAgentes = [];
        document.querySelectorAll('.kine-agente-check:checked').forEach(chk => kineAgentes.push(chk.value));
        let kineMapa = null;
        const kineMapaInput = document.getElementById('kine_create_input');
        if (kineMapaInput && kineMapaInput.value) {
            try { kineMapa = JSON.parse(kineMapaInput.value); } catch (e) { kineMapa = null; }
        }
        const kinesio = {
            region: document.getElementById('kine_region')?.value || '',
            sesion_actual: document.getElementById('kine_sesion_actual')?.value || '',
            sesiones_totales: document.getElementById('kine_sesiones_totales')?.value || '',
            daniels: document.getElementById('kine_daniels')?.value || '',
            eva: document.getElementById('kine_eva')?.value || '',
            agentes: kineAgentes,
            rom: document.getElementById('kine_rom')?.value || '',
            plan: document.getElementById('kine_plan')?.value || '',
            mapa_corporal: kineMapa
        };

        // Traumatología y Ortopedia Especializada (incluye Mapa Osteoarticular SVG e inmovilización)
        let traumaMapa = null;
        const traumaMapaInput = document.getElementById('trauma_create_input');
        if (traumaMapaInput && traumaMapaInput.value) {
            try { traumaMapa = JSON.parse(traumaMapaInput.value); } catch (e) { traumaMapa = null; }
        }
        const traumatologia = {
            zona: document.getElementById('trauma_zona')?.value || '',
            lateralidad: document.getElementById('trauma_lateralidad')?.value || '',
            mecanismo: document.getElementById('trauma_mecanismo')?.value || '',
            inmovilizacion: document.getElementById('trauma_inmovilizacion')?.value || '',
            imagenes: document.getElementById('trauma_imagenes')?.value || '',
            conducta: document.getElementById('trauma_conducta')?.value || '',
            mapa_oseo: traumaMapa
        };

        // Obtener Campos Dinámicos / Tags si el contenedor existe
        const dynamicFields = {};
        document.querySelectorAll('.dynamic-field-badge').forEach(badge => {
            const key = badge.getAttribute('data-key');
            const val = badge.getAttribute('data-value');
            if (key && val) {
                dynamicFields[key] = val;
            }
        });

        // Combinar en un único objeto estructurado
        let odontogramaData = null;
        const odontoInput = document.querySelector('input[name="odontograma_data"]');
        if (odontoInput && odontoInput.value) {
            try {
                odontogramaData = JSON.parse(odontoInput.value);
            } catch(e) {
                odontogramaData = null;
            }
        }

        const specializedData = {
            vitals: vitals,
            medications: medications,
            labs: labs,
            custom_studies: customStudies,
            ai_uploaded_studies: window.aiUploadedStudies || [],
            cardio: cardio,
            kinesio: kinesio,
            traumatologia: traumatologia,
            dynamic_fields: dynamicFields,
            odontograma: odontogramaData
        };

        // Inyectar en el input oculto en formato string JSON
        document.getElementById('specialized_data').value = JSON.stringify(specializedData);
    });

    // Almacén de estudios subidos y analizados con IA durante esta consulta
    window.aiUploadedStudies = [];

    // Catálogo de rangos normales de referencia para ayuda-memoria discreta en vivo (▲ arriba / ▼ abajo / ✓ en rango)
    const RANGOS_LAB = {
        hemo:       { min: 12.0,   max: 17.5,   unit: 'g/dL',   refText: '12.0 – 17.5 g/dL' },
        red:        { min: 4.2,    max: 5.9,    unit: 'M/µL',   refText: '4.2 – 5.9 M/µL' },
        white:      { min: 4500,   max: 11000,  unit: '/µL',    refText: '4.500 – 11.000 /µL' },
        platelets:  { min: 150000, max: 450000, unit: '/µL',    refText: '150.000 – 450.000 /µL' },
        chol:       { min: 120,    max: 200,    unit: 'mg/dL',  refText: '120 – 200 mg/dL' },
        hdl:        { min: 40,     max: 120,    unit: 'mg/dL',  refText: '≥ 40 mg/dL' },
        ldl:        { min: 0,      max: 100,    unit: 'mg/dL',  refText: '< 100 mg/dL' },
        trig:       { min: 30,     max: 150,    unit: 'mg/dL',  refText: '30 – 150 mg/dL' },
        hba1c:      { min: 4.0,    max: 5.7,    unit: '%',      refText: '4.0 – 5.7 %' },
        creatinine: { min: 0.60,   max: 1.30,   unit: 'mg/dL',  refText: '0.60 – 1.30 mg/dL' },
        urea:       { min: 10,     max: 50,     unit: 'mg/dL',  refText: '10 – 50 mg/dL' },
        uric_acid:  { min: 3.5,    max: 7.2,    unit: 'mg/dL',  refText: '3.5 – 7.2 mg/dL' },
        tsh:        { min: 0.40,   max: 4.00,   unit: 'µUI/mL', refText: '0.40 – 4.00 µUI/mL' },
        got:        { min: 10,     max: 40,     unit: 'U/L',    refText: '10 – 40 U/L' },
        gpt:        { min: 7,      max: 56,     unit: 'U/L',    refText: '7 – 56 U/L' }
    };

    /**
     * Actualiza la ayuda-memoria discreta debajo de un campo numérico con flecha ▲ (arriba), ▼ (abajo) o ✓ (en rango).
     */
    function actualizarAyudaRango(hintId, valor, min, max, refTexto, critHigh = null, critLow = null) {
        const el = document.getElementById(hintId);
        if (!el) return;

        if (isNaN(valor)) {
            el.className = 'ref-hint';
            el.textContent = 'Ref. normal: ' + refTexto;
            return;
        }

        if (max !== null && valor > max) {
            const esCritico = (critHigh !== null && valor >= critHigh);
            el.className = 'ref-hint ' + (esCritico ? 'ref-high-crit' : 'ref-high');
            el.textContent = (esCritico ? '▲▲ Muy por arriba del rango' : '▲ Por arriba del rango') + ' (Ref: ' + refTexto + ')';
        } else if (min !== null && valor < min) {
            const esCritico = (critLow !== null && valor <= critLow);
            el.className = 'ref-hint ' + (esCritico ? 'ref-low-crit' : 'ref-low');
            el.textContent = (esCritico ? '▼▼ Muy por abajo del rango' : '▼ Por abajo del rango') + ' (Ref: ' + refTexto + ')';
        } else {
            el.className = 'ref-hint ref-ok';
            el.textContent = '✓ Dentro de rango normal (Ref: ' + refTexto + ')';
        }
    }

    /**
     * Evalúa en vivo un campo específico de laboratorio y pinta su ayuda-memoria discreta debajo.
     */
    function evaluarLaboratorio(clave) {
        const meta = RANGOS_LAB[clave];
        if (!meta) return;
        const val = parseFloat(document.getElementById('lab_' + clave)?.value);
        actualizarAyudaRango('hint_lab_' + clave, val, meta.min, meta.max, meta.refText);
    }

    /**
     * Evalúa el campo FEVI de Cardiología en tiempo real.
     */
    function evaluarCardioFevi() {
        const val = parseFloat(document.getElementById('cardio_fevi')?.value);
        actualizarAyudaRango('hint_cardio_fevi', val, 55, 70, '55 – 70 %', null, 45);
    }

    /**
     * Recolecta todos los valores de laboratorio cargados en el formulario.
     */
    function obtenerValoresLaboratorio() {
        const data = {};
        Object.keys(RANGOS_LAB).forEach(k => {
            const v = document.getElementById('lab_' + k)?.value;
            if (v !== undefined && v !== '') data[k] = v;
        });
        return data;
    }

    /**
     * Agrega una fila de estudio libre con evaluación automática de rango (mín / máx).
     */
    function addCustomStudyRow(name = '', value = '', unit = '', min = '', max = '') {
        const container = document.getElementById('customStudiesContainer');
        if (!container) return;
        const uid = 'cs_' + Date.now() + '_' + Math.floor(Math.random() * 1000);
        const div = document.createElement('div');
        div.className = 'custom-study-row p-2 rounded-3 border bg-light bg-opacity-50';
        div.innerHTML = `
            <div class="row g-2 align-items-center">
                <div class="col-md-4">
                    <input type="text" class="form-control form-control-sm cs-name" placeholder="Parámetro (Ej: Vitamina D, Ferritina)" value="${name}">
                </div>
                <div class="col-md-2">
                    <input type="number" step="0.01" class="form-control form-control-sm cs-value" placeholder="Valor" value="${value}" oninput="evaluarFilaEstudioLibre('${uid}')">
                </div>
                <div class="col-md-2">
                    <input type="text" class="form-control form-control-sm cs-unit" placeholder="Unidad (ng/mL)" value="${unit}" oninput="evaluarFilaEstudioLibre('${uid}')">
                </div>
                <div class="col-md-1">
                    <input type="number" step="0.01" class="form-control form-control-sm cs-min" placeholder="Mín" value="${min}" oninput="evaluarFilaEstudioLibre('${uid}')">
                </div>
                <div class="col-md-2">
                    <input type="number" step="0.01" class="form-control form-control-sm cs-max" placeholder="Máx" value="${max}" oninput="evaluarFilaEstudioLibre('${uid}')">
                </div>
                <div class="col-md-1 text-end">
                    <button type="button" class="btn btn-sm btn-outline-danger border-0" onclick="this.closest('.custom-study-row').remove()"><i class="bi bi-trash"></i></button>
                </div>
            </div>
            <div id="hint_${uid}" class="ref-hint">Ingrese valor y rango opcional (Mín / Máx) para ver alerta automática</div>
        `;
        div.dataset.uid = uid;
        container.appendChild(div);
        if (value !== '') evaluarFilaEstudioLibre(uid);
    }

    function evaluarFilaEstudioLibre(uid) {
        const row = document.querySelector(`.custom-study-row[data-uid="${uid}"]`);
        if (!row) return;
        const val = parseFloat(row.querySelector('.cs-value')?.value);
        const min = parseFloat(row.querySelector('.cs-min')?.value);
        const max = parseFloat(row.querySelector('.cs-max')?.value);
        const unit = row.querySelector('.cs-unit')?.value.trim() || '';
        const refTexto = (!isNaN(min) || !isNaN(max))
            ? `${!isNaN(min) ? min : '0'} – ${!isNaN(max) ? max : '∞'} ${unit}`.trim()
            : 'rango cargado';
        actualizarAyudaRango('hint_' + uid, val, isNaN(min) ? null : min, isNaN(max) ? null : max, refTexto);
    }

    function obtenerEstudiosLibres() {
        const list = [];
        document.querySelectorAll('.custom-study-row').forEach(row => {
            const name = row.querySelector('.cs-name')?.value.trim();
            const value = row.querySelector('.cs-value')?.value;
            if (name && value !== '') {
                list.push({
                    name: name,
                    value: value,
                    unit: row.querySelector('.cs-unit')?.value.trim() || '',
                    min: row.querySelector('.cs-min')?.value || null,
                    max: row.querySelector('.cs-max')?.value || null
                });
            }
        });
        return list;
    }

    /**
     * Sube un estudio de laboratorio (PDF/Foto/TXT) al servidor de datos pesados,
     * lo analiza con IA, completa automáticamente los campos y evalúa los rangos al instante.
     */
    function leerEstudioConIA() {
        const fileInput = document.getElementById('ai_study_file');
        const box = document.getElementById('ai_study_result_box');
        const btn = document.getElementById('btnLeerEstudioIA');
        if (!fileInput || !fileInput.files || !fileInput.files.length) {
            alert('Seleccione primero el archivo del estudio (PDF, foto o texto).');
            return;
        }

        const fd = new FormData();
        fd.append('study_file', fileInput.files[0]);

        btn.disabled = true;
        btn.innerHTML = '⏳ Analizando...';
        box.classList.remove('d-none');
        box.innerHTML = '🤖 Resguardando archivo en servidor de datos pesados y leyendo valores clínicos...';

        fetch('{{ route("empresa.ai.read-study") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: fd
        })
        .then(r => r.json())
        .then(data => {
            btn.disabled = false;
            btn.innerHTML = '🤖 Leer y Cargar Valores';
            if (!data.success) {
                box.innerHTML = '<span style="color:#fca5a5;">⚠️ ' + (data.message || 'No se pudo procesar el archivo.') + '</span>';
                return;
            }

            if (data.stored_path) {
                window.aiUploadedStudies.push({
                    file_name: data.file_name,
                    path: data.stored_path,
                    disk: data.storage_disk
                });
            }

            // Autocompletar campos de laboratorio y disparar ayuda-memoria de rangos en vivo
            if (data.labs) {
                Object.keys(data.labs).forEach(k => {
                    const inp = document.getElementById('lab_' + k);
                    if (inp) {
                        inp.value = data.labs[k];
                        evaluarLaboratorio(k);
                    }
                });
            }

            // Agregar estudios libres detectados
            if (Array.isArray(data.custom_studies)) {
                data.custom_studies.forEach(st => {
                    addCustomStudyRow(st.name || '', st.value || '', st.unit || '', st.min ?? '', st.max ?? '');
                });
            }

            let html = '<div style="color:#7dd3fc; font-weight:700;">✅ Estudio resguardado (' + (data.file_name || 'archivo') + ')</div>';
            html += '<div style="color:#ffffff;" class="mt-1">' + (data.summary || '') + '</div>';
            if (Array.isArray(data.alerts) && data.alerts.length > 0) {
                html += '<div class="mt-2 p-2 rounded-2 fw-bold" style="background:#7f1d1d; color:#ffffff;">' + data.alerts.join('<br>') + '</div>';
            }
            box.innerHTML = html;
        })
        .catch(() => {
            btn.disabled = false;
            btn.innerHTML = '🤖 Leer y Cargar Valores';
            box.innerHTML = '<span style="color:#fca5a5;">⚠️ Error de comunicación al analizar el estudio.</span>';
        });
    }

    /**
     * Dictado por voz en español (Web Speech API) para que el médico hable libremente y luego la IA formalice el informe.
     */
    let speechRec = null;
    let dictandoActivo = false;
    function toggleDictadoVoz() {
        const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
        const btn = document.getElementById('btnDictarVoz');
        const status = document.getElementById('ai_voice_status');
        const draftArea = document.getElementById('ai_voice_draft');

        if (!SpeechRecognition) {
            alert('Tu navegador no soporta dictado por voz nativo. Usá Chrome o Edge, o escribí el borrador directo y pulsá Redactar Informe Formal.');
            return;
        }

        if (dictandoActivo && speechRec) {
            speechRec.stop();
            return;
        }

        speechRec = new SpeechRecognition();
        speechRec.lang = 'es-AR';
        speechRec.continuous = true;
        speechRec.interimResults = false;

        speechRec.onstart = () => {
            dictandoActivo = true;
            btn.className = 'btn btn-sm btn-danger rounded-pill fw-bold px-3';
            btn.innerHTML = '⏹️ Detener Dictado';
            status.textContent = '🎙️ Escuchando en vivo... Hable con naturalidad; al terminar pulse "Redactar Informe Formal (IA)".';
        };

        speechRec.onresult = (event) => {
            for (let i = event.resultIndex; i < event.results.length; i++) {
                if (event.results[i].isFinal) {
                    const frase = event.results[i][0].transcript.trim();
                    draftArea.value = (draftArea.value ? draftArea.value + ' ' : '') + frase;
                }
            }
        };

        speechRec.onend = () => {
            dictandoActivo = false;
            btn.className = 'btn btn-sm btn-outline-primary rounded-pill fw-bold px-3';
            btn.innerHTML = '🎙️ Dictar en Voz Alta';
            status.textContent = 'Dictado finalizado. Pulse "✨ Redactar Informe Formal (IA)" para estructurar la evolución médica.';
        };

        speechRec.start();
    }

    /**
     * Transforma el borrador hablado o escrito en un informe médico formal y completa los campos de la HCE.
     */
    function formalizarInformeIA() {
        const draft = document.getElementById('ai_voice_draft')?.value.trim();
        const btn = document.getElementById('btnFormalizarIA');
        const status = document.getElementById('ai_voice_status');
        if (!draft) {
            alert('Dictá por micrófono o escribí primero un borrador breve para que la IA lo convierta en informe formal.');
            return;
        }

        btn.disabled = true;
        btn.innerHTML = '⏳ Redactando...';

        fetch('{{ route("empresa.ai.draft-report") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                draft: draft,
                specialty: document.querySelector('input[name="specialty"]')?.value || '',
                patient_id: document.querySelector('select[name="client_id"]')?.value || null,
                vitals: {
                    sys: document.getElementById('vital_sys')?.value || '',
                    dia: document.getElementById('vital_dia')?.value || '',
                    glucose: document.getElementById('vital_glucose')?.value || '',
                    heart: document.getElementById('vital_heart')?.value || '',
                    spo2: document.getElementById('vital_spo2')?.value || '',
                    temp: document.getElementById('vital_temp')?.value || ''
                },
                labs: obtenerValoresLaboratorio()
            })
        })
        .then(r => r.json())
        .then(data => {
            btn.disabled = false;
            btn.innerHTML = '✨ Redactar Informe Formal (IA)';
            if (data.success) {
                const reasonEl = document.querySelector('input[name="reason_for_visit"]');
                const diagEl = document.querySelector('textarea[name="diagnosis"]');
                const treatEl = document.querySelector('textarea[name="treatment"]');
                if (reasonEl && data.reason_for_visit) reasonEl.value = data.reason_for_visit;
                if (diagEl && data.diagnosis) diagEl.value = data.diagnosis;
                if (treatEl && data.treatment) treatEl.value = data.treatment;
                status.textContent = '✅ Informe médico formal redactado con terminología técnica. Revíselo y guárdelo cuando guste.';
            } else {
                status.textContent = '⚠️ ' + (data.message || 'No se pudo formalizar el informe.');
            }
        })
        .catch(() => {
            btn.disabled = false;
            btn.innerHTML = '✨ Redactar Informe Formal (IA)';
            status.textContent = '⚠️ Error de conexión al formalizar el informe.';
        });
    }

    /**
     * Evaluación cromática en tiempo real de Signos Vitales + ayuda-memoria discreta con flechas ▲ / ▼ / ✓
     */
    function evaluarSignosVitales() {
        const sys = parseFloat(document.getElementById('vital_sys')?.value);
        const dia = parseFloat(document.getElementById('vital_dia')?.value);
        const glucose = parseFloat(document.getElementById('vital_glucose')?.value);
        const heart = parseFloat(document.getElementById('vital_heart')?.value);
        const spo2 = parseFloat(document.getElementById('vital_spo2')?.value);
        const temp = parseFloat(document.getElementById('vital_temp')?.value);

        let hayAlertaCritica = false;
        let hayPrecaucion = false;

        // Ayuda-memoria discreta debajo de cada campo de signos vitales
        actualizarAyudaRango('hint_vital_sys', sys, 90, 120, '90 – 120 mmHg', 140, 85);
        actualizarAyudaRango('hint_vital_dia', dia, 60, 80, '60 – 80 mmHg', 90, 55);
        actualizarAyudaRango('hint_vital_glucose', glucose, 70, 99, '70 – 99 mg/dL', 180, 65);
        actualizarAyudaRango('hint_vital_heart', heart, 60, 100, '60 – 100 lpm', 120, 50);
        actualizarAyudaRango('hint_vital_spo2', spo2, 95, 100, '95 – 100 %', null, 90);
        actualizarAyudaRango('hint_vital_temp', temp, 36.0, 37.2, '36.0 – 37.2 °C', 38.5, 35.0);

        // Sistólica
        const badgeSys = document.getElementById('badge_sys');
        if (!isNaN(sys)) {
            if (sys >= 140) {
                badgeSys.className = 'badge bg-danger text-white'; badgeSys.innerText = '▲ Crisis / HTA II'; hayAlertaCritica = true;
            } else if (sys > 120) {
                badgeSys.className = 'badge bg-warning text-dark'; badgeSys.innerText = '▲ Elevada'; hayPrecaucion = true;
            } else if (sys < 90) {
                badgeSys.className = 'badge bg-danger text-white'; badgeSys.innerText = '▼ Hipotensión'; hayAlertaCritica = true;
            } else {
                badgeSys.className = 'badge bg-success text-white'; badgeSys.innerText = '✓ Normal';
            }
        }

        // Diastólica
        const badgeDia = document.getElementById('badge_dia');
        if (!isNaN(dia)) {
            if (dia >= 90) {
                badgeDia.className = 'badge bg-danger text-white'; badgeDia.innerText = '▲ Elevada / HTA'; hayAlertaCritica = true;
            } else if (dia > 80) {
                badgeDia.className = 'badge bg-warning text-dark'; badgeDia.innerText = '▲ Limítrofe'; hayPrecaucion = true;
            } else if (dia < 60) {
                badgeDia.className = 'badge bg-danger text-white'; badgeDia.innerText = '▼ Baja'; hayAlertaCritica = true;
            } else {
                badgeDia.className = 'badge bg-success text-white'; badgeDia.innerText = '✓ Normal';
            }
        }

        // Glucemia
        const badgeGluc = document.getElementById('badge_glucose');
        if (!isNaN(glucose)) {
            if (glucose > 180) {
                badgeGluc.className = 'badge bg-danger text-white'; badgeGluc.innerText = '▲ Hiperglucemia'; hayAlertaCritica = true;
            } else if (glucose > 99) {
                badgeGluc.className = 'badge bg-warning text-dark'; badgeGluc.innerText = '▲ Elevada'; hayPrecaucion = true;
            } else if (glucose < 70) {
                badgeGluc.className = 'badge bg-danger text-white'; badgeGluc.innerText = '▼ Hipoglucemia'; hayAlertaCritica = true;
            } else {
                badgeGluc.className = 'badge bg-success text-white'; badgeGluc.innerText = '✓ Normal';
            }
        }

        // Frecuencia Cardíaca
        const badgeHeart = document.getElementById('badge_heart');
        if (!isNaN(heart)) {
            if (heart > 100) {
                badgeHeart.className = 'badge bg-danger text-white'; badgeHeart.innerText = '▲ Taquicardia'; hayAlertaCritica = true;
            } else if (heart < 60) {
                badgeHeart.className = 'badge bg-warning text-dark'; badgeHeart.innerText = '▼ Bradicardia'; hayPrecaucion = true;
            } else {
                badgeHeart.className = 'badge bg-success text-white'; badgeHeart.innerText = '✓ Normal';
            }
        }

        // Saturación O2
        const badgeSpo2 = document.getElementById('badge_spo2');
        if (badgeSpo2 && !isNaN(spo2)) {
            if (spo2 < 92) {
                badgeSpo2.className = 'badge bg-danger text-white'; badgeSpo2.innerText = '▼ Hipoxemia'; hayAlertaCritica = true;
            } else if (spo2 < 95) {
                badgeSpo2.className = 'badge bg-warning text-dark'; badgeSpo2.innerText = '▼ Limítrofe'; hayPrecaucion = true;
            } else {
                badgeSpo2.className = 'badge bg-success text-white'; badgeSpo2.innerText = '✓ Normal';
            }
        }

        // Temperatura
        const badgeTemp = document.getElementById('badge_temp');
        if (badgeTemp && !isNaN(temp)) {
            if (temp >= 38.0) {
                badgeTemp.className = 'badge bg-danger text-white'; badgeTemp.innerText = '▲ Fiebre'; hayAlertaCritica = true;
            } else if (temp > 37.2) {
                badgeTemp.className = 'badge bg-warning text-dark'; badgeTemp.innerText = '▲ Febrícula'; hayPrecaucion = true;
            } else if (temp < 36.0) {
                badgeTemp.className = 'badge bg-info text-dark'; badgeTemp.innerText = '▼ Baja'; hayPrecaucion = true;
            } else {
                badgeTemp.className = 'badge bg-success text-white'; badgeTemp.innerText = '✓ Normal';
            }
        }

        // Insignia General
        const badgeGeneral = document.getElementById('vitals_general_badge');
        if (badgeGeneral) {
            if (hayAlertaCritica) {
                badgeGeneral.className = 'badge bg-danger text-white px-3 py-1 fw-bold rounded-pill animate__animated animate__pulse animate__infinite';
                badgeGeneral.innerHTML = '<i class="bi bi-exclamation-triangle-fill me-1"></i> Alertas Críticas Detectadas';
            } else if (hayPrecaucion) {
                badgeGeneral.className = 'badge bg-warning text-dark px-3 py-1 fw-bold rounded-pill';
                badgeGeneral.innerHTML = '<i class="bi bi-exclamation-circle-fill me-1"></i> Parámetros en Observación';
            } else {
                badgeGeneral.className = 'badge bg-success-subtle text-success border border-success-subtle px-3 py-1 fw-bold rounded-pill';
                badgeGeneral.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i> Parámetros Normales';
            }
        }
    }

    /**
     * Consulta confidencial de interconsulta médica asistida por IA (evalúa signos vitales + laboratorio + estudios libres)
     */
    function consultarIAClinica() {
        const query = document.getElementById('ai_clinical_query')?.value.trim();
        const responseBox = document.getElementById('ai_clinical_response_box');
        const patientSelect = document.querySelector('select[name="client_id"]');
        const specialtyInput = document.querySelector('input[name="specialty"]');

        if (!query) {
            alert('Por favor redacte la consulta clínica para la IA.');
            return;
        }

        responseBox.classList.remove('d-none');
        responseBox.innerHTML = '<div class="d-flex align-items-center gap-2 text-info"><div class="spinner-border spinner-border-sm text-info"></div><span>Analizando signos vitales, laboratorio y antecedentes con Inteligencia Artificial...</span></div>';

        const vitalsData = {
            sys: document.getElementById('vital_sys')?.value,
            dia: document.getElementById('vital_dia')?.value,
            glucose: document.getElementById('vital_glucose')?.value,
            heart: document.getElementById('vital_heart')?.value,
            weight: document.getElementById('vital_weight')?.value,
            spo2: document.getElementById('vital_spo2')?.value,
            temp: document.getElementById('vital_temp')?.value
        };

        fetch('{{ route("empresa.ai.clinical-consultation") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                query: query,
                patient_id: patientSelect ? patientSelect.value : null,
                specialty: specialtyInput ? specialtyInput.value : null,
                vitals: vitalsData,
                labs: obtenerValoresLaboratorio(),
                custom_studies: obtenerEstudiosLibres()
            })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                let alertHtml = '';
                if (data.alerts && data.alerts.length > 0) {
                    alertHtml = '<div class="alert alert-danger py-2 px-3 mb-2 x-small fw-bold text-dark" style="background-color: #fee2e2; border-color: #f87171;">⚠️ ' + data.alerts.join(' | ') + '</div>';
                }
                // Sanitizar texto de la IA y convertir negritas markdown (**texto**) a etiquetas HTML de alto contraste
                const textoSeguro = String(data.response || '')
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/\*\*(.+?)\*\*/g, '<strong style="color: #7dd3fc;">$1</strong>')
                    .replace(/\n/g, '<br>');

                // Aviso legal final en blanco/gris claro nítido (#e2e8f0) para lectura perfecta sobre fondo oscuro (#0b0f19)
                responseBox.innerHTML = alertHtml
                    + '<div style="color: #ffffff;">' + textoSeguro + '</div>'
                    + '<div class="x-small mt-3 pt-2" style="color: #e2e8f0; border-top: 1px solid rgba(255, 255, 255, 0.25);">'
                    + '<i class="bi bi-info-circle me-1 text-info"></i>' + (data.disclaimer || '')
                    + '</div>';
            } else {
                responseBox.innerHTML = '<div style="color: #fca5a5;">⚠️ No se pudo procesar la consulta: ' + (data.message || 'Error del servidor') + '</div>';
            }
        })
        .catch(err => {
            responseBox.innerHTML = '<div style="color: #fca5a5;">⚠️ Error de comunicación con el motor de IA.</div>';
        });
    }
</script>
@endpush
