@extends('layouts.empresa')

@section('content')
<!-- Cargar CDN de Chart.js y Bootstrap Icons -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
    .patient-header-card {
        background: linear-gradient(135deg, #1e293b, #0f172a);
        border-radius: 24px;
        color: white;
        padding: 40px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
    }
    /* Tarjetas del Dossier Histórico con bordes bien definidos, profundidad y contraste alto */
    .glass-card {
        background: #ffffff;
        border: 1.5px solid #cbd5e1;
        border-radius: 20px;
        box-shadow: 0 10px 28px rgba(15, 23, 42, 0.08);
    }
    .quick-vitals-card {
        border-radius: 18px;
        border: 1.5px solid #cbd5e1;
        box-shadow: 0 6px 18px rgba(15, 23, 42, 0.06);
    }
    .timeline-accordion .accordion-item {
        border: 1.5px solid #cbd5e1;
        border-left: 5px solid #0d6efd;
        border-radius: 18px !important;
        background: #ffffff;
        margin-bottom: 18px;
        overflow: hidden;
        box-shadow: 0 8px 22px rgba(15, 23, 42, 0.07);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .timeline-accordion .accordion-item:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 28px rgba(13, 110, 253, 0.14);
    }
    .timeline-accordion .accordion-button {
        border-radius: 0 !important;
        background: #f8fafc;
        border: none;
        border-bottom: 1px solid #e2e8f0;
        padding: 18px 22px;
        transition: all 0.2s;
    }
    .timeline-accordion .accordion-button:not(.collapsed) {
        color: #0d6efd;
        background: rgba(13, 110, 253, 0.07);
        box-shadow: none;
    }
    .timeline-accordion .accordion-collapse {
        background: #ffffff;
        border: none;
    }
    .timeline-accordion .accordion-button.collapsed {
        border-bottom: none;
    }
    .badge-clinical {
        font-size: 0.75rem;
        font-weight: 700;
        padding: 6px 14px;
        border-radius: 8px;
    }
    .vitals-indicator {
        font-size: 0.85rem;
        font-weight: 700;
        background: #f1f5f9;
        border: 1.5px solid #cbd5e1;
        border-radius: 12px;
        padding: 10px 15px;
    }
    /* Refuerzo de alto contraste en Modo Oscuro para el Dossier Clínico */
    body.dark-mode .glass-card,
    body.dark-mode .timeline-accordion .accordion-item {
        background: #111827 !important;
        border-color: #334155 !important;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.45) !important;
    }
    body.dark-mode .timeline-accordion .accordion-item {
        border-left: 5px solid #38bdf8 !important;
    }
    body.dark-mode .timeline-accordion .accordion-button {
        background: #162033 !important;
        border-bottom-color: #334155 !important;
        color: #ffffff !important;
    }
    body.dark-mode .timeline-accordion .accordion-button:not(.collapsed) {
        background: #1e293b !important;
        color: #7dd3fc !important;
    }
    body.dark-mode .vitals-indicator {
        background: #1e293b !important;
        border-color: #475569 !important;
        color: #ffffff !important;
    }
    .chart-container {
        position: relative;
        height: 320px;
        width: 100%;
    }
</style>

<div class="container-fluid py-4">
    <!-- Botón Volver y Cabecera -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-800 mb-1">Dossier Clínico Histórico</h1>
            <p class="text-muted mb-0">Evolución, diagnóstico y constantes vitales del paciente.</p>
        </div>
        <a href="{{ route('empresa.medical_records.index') }}" class="btn btn-light rounded-pill px-4 fw-bold border">
            <i class="bi bi-arrow-left me-2"></i> VOLVER
        </a>
    </div>

    <!-- 1. Cabecera del Paciente -->
    <div class="patient-header-card mb-4">
        <div class="row align-items-center g-4">
            <div class="col-md-auto text-center">
                @if($client->photo_path)
                    @if(str_starts_with($client->photo_path, 'local:'))
                        <img src="{{ asset('storage/' . str_replace('local:', '', $client->photo_path)) }}" class="rounded-circle border border-white border-4 shadow-lg" style="width: 120px; height: 120px; object-fit: cover;">
                    @elseif(str_starts_with($client->photo_path, 'bunny:'))
                        <img src="{{ config('filesystems.disks.bunny_storage.url') }}/{{ str_replace('bunny:', '', $client->photo_path) }}" class="rounded-circle border border-white border-4 shadow-lg" style="width: 120px; height: 120px; object-fit: cover;">
                    @else
                        <img src="{{ config('filesystems.disks.bunny_storage.url') }}/{{ $client->photo_path }}" class="rounded-circle border border-white border-4 shadow-lg" style="width: 120px; height: 120px; object-fit: cover;">
                    @endif
                @else
                    <div class="rounded-circle border border-white border-4 shadow-lg bg-light text-dark d-flex align-items-center justify-content-center fw-bold fs-1 mx-auto" style="width: 120px; height: 120px;">
                        {{ substr($client->name, 0, 1) }}
                    </div>
                @endif
            </div>
            <div class="col-md">
                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                    <h2 class="fw-bold mb-0 me-2">{{ $client->name }}</h2>
                    @if($client->is_affiliate)
                        <span class="badge bg-success bg-opacity-25 text-success border border-success border-opacity-25 rounded-pill px-3 py-1">Afiliado Activo</span>
                    @else
                        <span class="badge bg-secondary bg-opacity-25 text-secondary border border-secondary border-opacity-25 rounded-pill px-3 py-1">Paciente Particular</span>
                    @endif

                    @if($client->affiliatePlan)
                        <span class="badge bg-warning bg-opacity-25 text-warning border border-warning border-opacity-25 rounded-pill px-3 py-1">⭐ Plan: {{ $client->affiliatePlan->name }}</span>
                    @endif

                    @if($client->obraSocial)
                        <span class="badge bg-info bg-opacity-25 text-info border border-info border-opacity-25 rounded-pill px-3 py-1">🏥 {{ $client->obraSocial->nombre }}</span>
                    @endif
                </div>
                <div class="row g-3 small text-white text-opacity-75">
                    <div class="col-sm-6 col-md-4">
                        <i class="bi bi-card-text me-2"></i><strong>DNI:</strong> {{ $client->document ?? 'N/A' }}
                    </div>
                    <div class="col-sm-6 col-md-4">
                        <i class="bi bi-envelope me-2"></i><strong>Email:</strong> {{ $client->email ?? 'N/A' }}
                    </div>
                    <div class="col-sm-6 col-md-4">
                        <i class="bi bi-telephone me-2"></i><strong>Teléfono:</strong> {{ $client->phone ?? 'N/A' }}
                    </div>
                    <div class="col-sm-6 col-md-4">
                        <i class="bi bi-building me-2"></i><strong>Trabajo:</strong> {{ $client->workplace ?? 'N/A' }}
                    </div>
                    <div class="col-sm-6 col-md-4">
                        <i class="bi bi-hash me-2"></i><strong>Nro Afiliado OS:</strong> {{ $client->affiliate_number ?? 'N/A' }}
                    </div>
                    <div class="col-sm-6 col-md-4">
                        <i class="bi bi-wallet2 me-2"></i><strong>Cuota Mensual:</strong> ${{ number_format($client->monthly_fee ?? 0, 2) }}
                    </div>
                </div>
            </div>
            <div class="col-md-auto text-end">
                <a href="{{ route('empresa.medical_records.create', ['patient_id' => $client->id]) }}" class="btn btn-primary px-4 py-3 fw-bold rounded-pill shadow-lg border-0" style="background: linear-gradient(135deg, #3b82f6, #0d6efd);">
                    <i class="bi bi-plus-lg me-2"></i> NUEVA CONSULTA
                </a>
            </div>
        </div>
    </div>

    <!-- Alertas -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-4 mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- BARRA DIRECTA DE SWITCH DE PERSPECTIVA CLÍNICA PARA OWNER / DIRECTOR (1 CLIC) --}}
    @if(auth()->user()->puedeSimularVistaClinica())
        @php
            $vistaActualBar = auth()->user()->especialidad_clinica_efectiva;
            $botonesVistaOwner = [
                'multi_especialidad' => '👁️ Vista Integral (Todo)',
                'clinica_general'    => '🩺 Médico Clínico (Presión Arterial)',
                'odontologia'        => '🦷 Odontólogo',
                'kinesiologia'       => '🏃 Kinesiólogo',
                'traumatologia'      => '🦴 Traumatólogo',
                'cardiologia'        => '🫀 Cardiólogo',
            ];
        @endphp
        <div class="glass-card p-3 mb-4 d-flex flex-wrap align-items-center justify-content-between gap-2" style="border-left: 5px solid #0ea5e9 !important;">
            <div class="small fw-bold text-dark d-flex align-items-center gap-2">
                <i class="bi bi-eye-fill text-info fs-5"></i>
                <span>Control Owner — Ver esta Historia Clínica como:</span>
            </div>
            <div class="d-flex flex-wrap gap-2">
                @foreach($botonesVistaOwner as $claveVista => $textoVista)
                    <button type="button"
                            onclick="cambiarVistaClinicaOwner('{{ $claveVista }}')"
                            class="btn btn-sm rounded-pill fw-bold px-3 {{ $vistaActualBar === $claveVista ? 'btn-primary shadow-sm' : 'btn-outline-primary' }}">
                        {{ $textoVista }}
                    </button>
                @endforeach
            </div>
        </div>
    @endif

    @php
        $config = auth()->user()->empresa?->config;
        $espVista = auth()->user()->especialidad_clinica_efectiva ?? 'clinica_general';
        $esOdontoVista = ($espVista === 'odontologia');
        $esKineVista   = ($espVista === 'kinesiologia');
        $esTraumaVista = ($espVista === 'traumatologia');
        $esCardioVista = ($espVista === 'cardiologia');
        $esMultiVista  = ($espVista === 'multi_especialidad');

        // Clasificadores por especialidad para aislar cada entorno sin mezclar evoluciones
        $esRegistroOdonto = function($rec) {
            $esp = mb_strtolower((string) ($rec->specialty ?? ''));
            $data = $rec->specialized_data ?? [];
            if (is_string($data)) $data = json_decode($data, true) ?? [];
            $tienePiezas = !empty($data['odontograma']) && is_array($data['odontograma']);
            return $tienePiezas || str_contains($esp, 'odont') || str_contains($esp, 'dental') || str_contains($esp, 'endodon') || str_contains($esp, 'ortodon');
        };
        $esRegistroKine = function($rec) {
            $esp = mb_strtolower((string) ($rec->specialty ?? ''));
            $data = $rec->specialized_data ?? [];
            if (is_string($data)) $data = json_decode($data, true) ?? [];
            $k = $data['kinesio'] ?? [];
            $tieneKine = is_array($k) && (!empty($k['region']) || (isset($k['eva']) && $k['eva'] !== '') || !empty($k['rom']) || !empty($k['plan']) || !empty($k['mapa_corporal']));
            return $tieneKine || str_contains($esp, 'kine') || str_contains($esp, 'fisio') || str_contains($esp, 'rehab');
        };
        $esRegistroTrauma = function($rec) {
            $esp = mb_strtolower((string) ($rec->specialty ?? ''));
            $data = $rec->specialized_data ?? [];
            if (is_string($data)) $data = json_decode($data, true) ?? [];
            $t = $data['traumatologia'] ?? [];
            $tieneTrauma = is_array($t) && (!empty($t['zona']) || !empty($t['mecanismo']) || !empty($t['imagenes']) || !empty($t['conducta']) || !empty($t['mapa_oseo']));
            return $tieneTrauma || str_contains($esp, 'traumat') || str_contains($esp, 'ortoped');
        };
        $esRegistroCardio = function($rec) {
            $esp = mb_strtolower((string) ($rec->specialty ?? ''));
            $data = $rec->specialized_data ?? [];
            if (is_string($data)) $data = json_decode($data, true) ?? [];
            $c = $data['cardio'] ?? [];
            $tieneCardio = is_array($c) && (!empty($c['riesgo_cardiovascular']) || !empty($c['nyha']) || !empty($c['ecg_ritmo']) || !empty($c['fevi']) || !empty($c['hallazgos']));
            return $tieneCardio || str_contains($esp, 'cardio');
        };

        $odontogramaConsolidado = [];
        foreach ($records->reverse() as $r) {
            $data = $r->specialized_data ?? [];
            if (is_string($data)) $data = json_decode($data, true) ?? [];
            if (!empty($data['odontograma']) && is_array($data['odontograma'])) {
                foreach ($data['odontograma'] as $pieza => $info) {
                    $odontogramaConsolidado[$pieza] = $info;
                }
            }
        }
        $tieneOdonto = !empty($odontogramaConsolidado) || ($config?->isOdontologica() ?? false);

        // Filtrado estricto de cronología por rama (las demás especialidades quedan abajo colapsadas solo lectura)
        if ($esMultiVista) {
            $recordsPrincipales = $records;
            $recordsOtrasAreas  = collect();
        } elseif ($esOdontoVista) {
            $recordsPrincipales = $records->filter(fn($r) => $esRegistroOdonto($r))->values();
            $recordsOtrasAreas  = $records->reject(fn($r) => $esRegistroOdonto($r))->values();
        } elseif ($esKineVista) {
            $recordsPrincipales = $records->filter(fn($r) => $esRegistroKine($r))->values();
            $recordsOtrasAreas  = $records->reject(fn($r) => $esRegistroKine($r))->values();
        } elseif ($esTraumaVista) {
            $recordsPrincipales = $records->filter(fn($r) => $esRegistroTrauma($r))->values();
            $recordsOtrasAreas  = $records->reject(fn($r) => $esRegistroTrauma($r))->values();
        } elseif ($esCardioVista) {
            $recordsPrincipales = $records->filter(fn($r) => $esRegistroCardio($r) || !$esRegistroOdonto($r))->values();
            $recordsOtrasAreas  = $records->filter(fn($r) => $esRegistroOdonto($r))->values();
        } else {
            $recordsPrincipales = $records->reject(fn($r) => $esRegistroOdonto($r))->values();
            $recordsOtrasAreas  = $records->filter(fn($r) => $esRegistroOdonto($r))->values();
        }

        // Reglas de carátula superior según especialidad activa
        $mostrarOdontoPrincipal  = $esOdontoVista;
        $mostrarKinePrincipal    = $esKineVista;
        $mostrarTraumaPrincipal  = $esTraumaVista;
        $mostrarCardioPrincipal  = $esCardioVista;
        $mostrarOdontoColapsable = ($esMultiVista && $tieneOdonto);
        // Signos Vitales generales arriba solo para Clínico o Dirección (Cardiología ya los trae en su carátula especializada)
        $mostrarSignosGenerales  = (!$esOdontoVista && !$esKineVista && !$esTraumaVista && !$esCardioVista);
        // Curva de evolución vital (Presión Arterial / Glucemia / Peso) para Clínico, Cardiólogo y Dirección
        $mostrarCurvaClinica     = (!$esOdontoVista && !$esKineVista && !$esTraumaVista);

        $tituloCronologia = 'Cronología de Evoluciones Clínicas';
        if ($esOdontoVista) $tituloCronologia = 'Cronología de Evoluciones Odontológicas';
        elseif ($esKineVista) $tituloCronologia = 'Cronología de Sesiones de Kinesiología y Rehabilitación';
        elseif ($esTraumaVista) $tituloCronologia = 'Cronología de Consultas de Traumatología y Ortopedia';
        elseif ($esCardioVista) $tituloCronologia = 'Cronología de Evaluaciones Cardiológicas y Clínicas';
    @endphp

    <div class="row g-4">
        <!-- 2. Carátula Especializada e Historial Clínico Filtrado por Rama (Columna Izquierda 8/12) -->
        <div class="col-lg-8">
            @if($mostrarOdontoPrincipal)
                <!-- CARÁTULA 1: ODONTOLOGÍA (ODONTOGRAMA FDI INTERACTIVO CON GUARDADO DIRECTO UNIFICADO) -->
                <div class="glass-card p-4 mb-4 bg-white border border-primary border-opacity-10 shadow-sm">
                    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                        <div>
                            <h5 class="fw-bold text-dark mb-0"><span class="fs-4 me-2">🦷</span>Odontograma Integral Acumulado del Paciente</h5>
                            <p class="x-small text-muted mb-0">Marcá las caras dentales y tocá <strong>💾 Guardar Cambios</strong> para actualizar directamente la Historia Clínica.</p>
                        </div>
                        <a href="{{ route('empresa.medical_records.create', ['patient_id' => $client->id]) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-bold">
                            <i class="bi bi-plus-lg me-1"></i> Consulta Completa
                        </a>
                    </div>
                    @include('empresa.medical_records.components.odontograma', [
                        'readonly' => false,
                        'initialData' => $odontogramaConsolidado,
                        'containerId' => 'odontograma_consolidado_' . $client->id,
                        'saveUrl' => route('empresa.medical_records.save_specialty_map', $client->id),
                    ])
                </div>
            @endif

            @if($mostrarKinePrincipal)
                <!-- CARÁTULA 2: KINESIOLOGÍA Y REHABILITACIÓN (MAPA CORPORAL + EVA + SESIONES + ROM) -->
                @php $ku = $kineUltimo ?? []; @endphp
                <div class="glass-card p-4 mb-4 bg-white" style="border-left: 5px solid #10b981 !important;">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                        <div>
                            <h5 class="fw-bold text-dark mb-0"><span class="fs-4 me-2">🏃</span>Carátula de Kinesiología y Rehabilitación</h5>
                            <p class="x-small text-muted mb-0">
                                @if(!empty($ku['date']))
                                    Última sesión registrada: <strong>{{ $ku['date'] }}</strong> · {{ $ku['doctor'] ?? 'Kinesiología' }}
                                @else
                                    Aún sin sesiones de kinesiología cargadas. Registrá la evaluación inicial y marcá el Mapa Corporal.
                                @endif
                            </p>
                        </div>
                        <a href="{{ route('empresa.medical_records.create', ['patient_id' => $client->id]) }}" class="btn btn-sm btn-success rounded-pill px-3 fw-bold">
                            <i class="bi bi-plus-lg me-1"></i> Nueva Sesión Kinésica
                        </a>
                    </div>

                    {{-- Indicadores clave del Kinesiólogo --}}
                    <div class="row g-2 mb-3">
                        <div class="col-6 col-md-3">
                            <div class="vitals-indicator text-center h-100">
                                <div class="x-small text-muted fw-semibold">Dolor Actual (EVA)</div>
                                <div class="fs-4 fw-extrabold {{ isset($ku['eva']) && (int)$ku['eva'] >= 7 ? 'text-danger' : (isset($ku['eva']) && (int)$ku['eva'] >= 4 ? 'text-warning' : 'text-success') }}">
                                    {{ (isset($ku['eva']) && $ku['eva'] !== '') ? $ku['eva'] . '/10' : '--' }}
                                </div>
                                <div class="x-small text-muted">Escala 0 a 10</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="vitals-indicator text-center h-100">
                                <div class="x-small text-muted fw-semibold">Progreso Sesiones</div>
                                <div class="fs-4 fw-extrabold text-primary">
                                    {{ (!empty($ku['sesion_actual']) || !empty($ku['sesiones_totales'])) ? (($ku['sesion_actual'] ?? '1') . ' / ' . ($ku['sesiones_totales'] ?? '10')) : '--' }}
                                </div>
                                <div class="x-small text-muted">Ciclo kinésico</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="vitals-indicator text-center h-100">
                                <div class="x-small text-muted fw-semibold">Fuerza (Daniels)</div>
                                <div class="fs-4 fw-extrabold text-info">
                                    {{ !empty($ku['daniels']) ? $ku['daniels'] : '--' }}
                                </div>
                                <div class="x-small text-muted">Escala 0/5 a 5/5</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="vitals-indicator text-center h-100">
                                <div class="x-small text-muted fw-semibold">Zona Principal</div>
                                <div class="small fw-bold text-dark mt-1 text-truncate" title="{{ $ku['region'] ?? 'Sin definir' }}">
                                    {{ !empty($ku['region']) ? $ku['region'] : 'Sin definir' }}
                                </div>
                            </div>
                        </div>
                    </div>

                    @if(!empty($ku['agentes']) && is_array($ku['agentes']))
                        <div class="mb-3 d-flex flex-wrap align-items-center gap-1">
                            <span class="x-small fw-bold text-muted me-1">Agentes físicos aplicados:</span>
                            @foreach($ku['agentes'] as $ag)
                                <span class="badge bg-success-subtle text-success rounded-pill px-2 py-1 x-small fw-bold">⚡ {{ $ag }}</span>
                            @endforeach
                        </div>
                    @endif

                    {{-- Mapa Corporal Acumulado SVG Interactivo (Editable y guardable directo desde Historia Clínica) --}}
                    @include('empresa.medical_records.components.body_chart_kine', [
                        'readonly' => false,
                        'initialData' => $kineMapaConsolidado ?? [],
                        'containerId' => 'kine_consolidado_' . $client->id,
                        'saveUrl' => route('empresa.medical_records.save_specialty_map', $client->id),
                    ])

                    {{-- Curva de Evolución del Dolor (EVA 0-10) --}}
                    @if(!empty($evaHistory))
                        <div class="mt-4 pt-3 border-top">
                            <h6 class="fw-bold text-dark mb-2"><i class="bi bi-graph-down-arrow text-success me-2"></i>Evolución del Dolor (EVA) por Sesión</h6>
                            <div style="height: 210px; position: relative;">
                                <canvas id="evaEvolutionChart"></canvas>
                            </div>
                        </div>
                        <script>
                            document.addEventListener('DOMContentLoaded', function () {
                                const ctxEva = document.getElementById('evaEvolutionChart');
                                if (!ctxEva || typeof Chart === 'undefined') return;
                                const evaData = @json($evaHistory);
                                const isDark = document.body.classList.contains('dark-mode');
                                new Chart(ctxEva, {
                                    type: 'line',
                                    data: {
                                        labels: evaData.map(x => x.date),
                                        datasets: [{
                                            label: 'Dolor EVA (0-10)',
                                            data: evaData.map(x => x.eva),
                                            borderColor: '#ef4444',
                                            backgroundColor: 'rgba(239, 68, 68, 0.16)',
                                            fill: true,
                                            tension: 0.35,
                                            borderWidth: 3,
                                            pointRadius: 5
                                        }]
                                    },
                                    options: {
                                        responsive: true,
                                        maintainAspectRatio: false,
                                        scales: {
                                            y: { min: 0, max: 10, ticks: { stepSize: 2, color: isDark ? '#cbd5e1' : '#475569' } },
                                            x: { ticks: { color: isDark ? '#cbd5e1' : '#475569' } }
                                        },
                                        plugins: { legend: { labels: { color: isDark ? '#ffffff' : '#1e293b' } } }
                                    }
                                });
                            });
                        </script>
                    @endif
                </div>
            @endif

            @if($mostrarTraumaPrincipal)
                <!-- CARÁTULA 3: TRAUMATOLOGÍA Y ORTOPEDIA (MAPA OSTEOARTICULAR + LESIÓN + INMOVILIZACIÓN + IMÁGENES) -->
                @php $tu = $traumaUltimo ?? []; @endphp
                <div class="glass-card p-4 mb-4 bg-white" style="border-left: 5px solid #f59e0b !important;">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                        <div>
                            <h5 class="fw-bold text-dark mb-0"><span class="fs-4 me-2">🦴</span>Carátula de Traumatología y Ortopedia</h5>
                            <p class="x-small text-muted mb-0">
                                @if(!empty($tu['date']))
                                    Último control traumatológico: <strong>{{ $tu['date'] }}</strong> · {{ $tu['doctor'] ?? 'Traumatología' }}
                                @else
                                    Aún sin evaluaciones traumatológicas cargadas. Registrá la lesión y marcá el Mapa Osteoarticular.
                                @endif
                            </p>
                        </div>
                        <a href="{{ route('empresa.medical_records.create', ['patient_id' => $client->id]) }}" class="btn btn-sm btn-warning text-dark rounded-pill px-3 fw-bold">
                            <i class="bi bi-plus-lg me-1"></i> Nueva Consulta Traumatológica
                        </a>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6 col-md-3">
                            <div class="vitals-indicator text-center h-100">
                                <div class="x-small text-muted fw-semibold">Zona / Articulación</div>
                                <div class="small fw-bold text-dark mt-1">{{ !empty($tu['zona']) ? $tu['zona'] : 'Sin definir' }}</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="vitals-indicator text-center h-100">
                                <div class="x-small text-muted fw-semibold">Lateralidad</div>
                                <div class="fs-6 fw-extrabold text-primary mt-1">{{ !empty($tu['lateralidad']) ? $tu['lateralidad'] : '--' }}</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="vitals-indicator text-center h-100">
                                <div class="x-small text-muted fw-semibold">Tipo / Mecanismo</div>
                                <div class="small fw-bold text-warning mt-1">{{ !empty($tu['mecanismo']) ? $tu['mecanismo'] : '--' }}</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="vitals-indicator text-center h-100">
                                <div class="x-small text-muted fw-semibold">Inmovilización / Órtesis</div>
                                <div class="small fw-bold text-info mt-1">{{ !empty($tu['inmovilizacion']) ? $tu['inmovilizacion'] : 'Sin inmovilización' }}</div>
                            </div>
                        </div>
                    </div>

                    @if(!empty($tu['imagenes']) || !empty($tu['conducta']))
                        <div class="row g-2 mb-3">
                            @if(!empty($tu['imagenes']))
                                <div class="col-md-6">
                                    <div class="p-3 rounded-3 border small h-100" style="background: rgba(245, 158, 11, 0.08);">
                                        <div class="x-small fw-bold text-warning text-uppercase mb-1">📷 Último Hallazgo en Imágenes (Rx/RMN/TAC)</div>
                                        <div class="text-dark">{{ $tu['imagenes'] }}</div>
                                    </div>
                                </div>
                            @endif
                            @if(!empty($tu['conducta']))
                                <div class="col-md-6">
                                    <div class="p-3 rounded-3 border small h-100" style="background: rgba(14, 165, 233, 0.08);">
                                        <div class="x-small fw-bold text-info text-uppercase mb-1">🩹 Conducta Terapéutica / Quirúrgica</div>
                                        <div class="text-dark">{{ $tu['conducta'] }}</div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endif

                    {{-- Mapa Osteoarticular Acumulado SVG Interactivo (Editable y guardable directo desde Historia Clínica) --}}
                    @include('empresa.medical_records.components.mapa_traumatologia', [
                        'readonly' => false,
                        'initialData' => $traumaMapaConsolidado ?? [],
                        'containerId' => 'trauma_consolidado_' . $client->id,
                        'saveUrl' => route('empresa.medical_records.save_specialty_map', $client->id),
                    ])
                </div>
            @endif

            @if($mostrarCardioPrincipal)
                <!-- CARÁTULA 4: CARDIOLOGÍA (GAUGE FEVI + ECG + RIESGO CV + NYHA + PRESIÓN ARTERIAL CON GUARDADO UNIFICADO) -->
                @include('empresa.medical_records.components.caratula_cardiologia', [
                    'cardio' => $cardioUltimo ?? [],
                    'vitals' => $latestVitals['vitals'] ?? [],
                    'fechaCardio' => $cardioUltimo['date'] ?? null,
                    'doctorCardio' => $cardioUltimo['doctor'] ?? null,
                    'createUrl' => route('empresa.medical_records.create', ['patient_id' => $client->id]),
                    'saveUrl' => route('empresa.medical_records.save_specialty_map', $client->id),
                ])
            @endif

            @if($mostrarSignosGenerales)
            <!-- Resumen Ejecutivo + Guardado Rápido Unificado de Signos Vitales y Presión Arterial -->
            @php $lv = $latestVitals['vitals'] ?? []; @endphp
            <div class="glass-card p-4 mb-4 bg-white">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                    <div>
                        <h5 class="fw-bold text-dark mb-0"><i class="bi bi-heart-pulse-fill text-danger me-2"></i>Últimos Signos Vitales y Presión Arterial</h5>
                        <p class="x-small text-muted mb-0">
                            @if(!empty($latestVitals))
                                Último registro: <strong>{{ $latestVitals['date'] }}</strong> · {{ $latestVitals['specialty'] }} ({{ $latestVitals['doctor'] }})
                            @else
                                Cargá aquí mismo tu Presión Arterial y Signos Vitales y tocá <strong>💾 Guardar Cambios</strong>.
                            @endif
                        </p>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <button type="button" id="vitals_quick_save_btn"
                                class="btn btn-sm btn-success rounded-pill px-3 fw-bold shadow-sm"
                                onclick="window.guardarVitalesDirecto('{{ route('empresa.medical_records.save_specialty_map', $client->id) }}')">
                            💾 Guardar Cambios
                        </button>
                        <a href="{{ route('empresa.medical_records.create', ['patient_id' => $client->id]) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-bold">
                            <i class="bi bi-plus-circle me-1"></i> Consulta Completa
                        </a>
                    </div>
                </div>

                <div class="rounded-3 px-3 py-2 mb-3 d-flex justify-content-between align-items-center flex-wrap gap-2 small fw-bold"
                     style="background: rgba(14, 165, 233, 0.10); border: 1px solid rgba(14, 165, 233, 0.28);">
                    <span class="text-info">🎯 Escribí tus mediciones y tocá <strong>💾 Guardar Cambios</strong> para actualizar directo la Historia Clínica y la curva</span>
                    <span id="vitals_quick_save_status"></span>
                </div>

                <div class="row g-2">
                    <div class="col-6 col-md-4 col-xl-2">
                        <div class="vitals-indicator text-center h-100">
                            <div class="x-small text-muted fw-semibold mb-1">Presión Arterial</div>
                            <div class="d-flex align-items-center justify-content-center gap-1">
                                <input type="number" id="qv_sys" class="form-control form-control-sm text-center fw-bold px-1" value="{{ $lv['sys'] ?? '' }}" placeholder="120" oninput="window.marcarVitalesPendiente()">
                                <span class="fw-bold">/</span>
                                <input type="number" id="qv_dia" class="form-control form-control-sm text-center fw-bold px-1" value="{{ $lv['dia'] ?? '' }}" placeholder="80" oninput="window.marcarVitalesPendiente()">
                            </div>
                            <div class="x-small text-muted mt-1">mmHg</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-4 col-xl-2">
                        <div class="vitals-indicator text-center h-100">
                            <div class="x-small text-muted fw-semibold mb-1">Glucemia</div>
                            <input type="number" id="qv_glucose" class="form-control form-control-sm text-center fw-bold" value="{{ $lv['glucose'] ?? '' }}" placeholder="95" oninput="window.marcarVitalesPendiente()">
                            <div class="x-small text-muted mt-1">mg/dL</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-4 col-xl-2">
                        <div class="vitals-indicator text-center h-100">
                            <div class="x-small text-muted fw-semibold mb-1">Frec. Cardíaca</div>
                            <input type="number" id="qv_heart" class="form-control form-control-sm text-center fw-bold" value="{{ $lv['heart'] ?? '' }}" placeholder="72" oninput="window.marcarVitalesPendiente()">
                            <div class="x-small text-muted mt-1">lpm</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-4 col-xl-2">
                        <div class="vitals-indicator text-center h-100">
                            <div class="x-small text-muted fw-semibold mb-1">Saturación SpO₂</div>
                            <input type="number" id="qv_spo2" class="form-control form-control-sm text-center fw-bold" value="{{ $lv['spo2'] ?? '' }}" placeholder="98" oninput="window.marcarVitalesPendiente()">
                            <div class="x-small text-muted mt-1">% O₂</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-4 col-xl-2">
                        <div class="vitals-indicator text-center h-100">
                            <div class="x-small text-muted fw-semibold mb-1">Temperatura</div>
                            <input type="number" step="0.1" id="qv_temp" class="form-control form-control-sm text-center fw-bold" value="{{ $lv['temp'] ?? '' }}" placeholder="36.5" oninput="window.marcarVitalesPendiente()">
                            <div class="x-small text-muted mt-1">°C</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-4 col-xl-2">
                        <div class="vitals-indicator text-center h-100">
                            <div class="x-small text-muted fw-semibold mb-1">Peso</div>
                            <input type="number" step="0.1" id="qv_weight" class="form-control form-control-sm text-center fw-bold" value="{{ $lv['weight'] ?? '' }}" placeholder="75.0" oninput="window.marcarVitalesPendiente()">
                            <div class="x-small text-muted mt-1">kg</div>
                        </div>
                    </div>
                </div>
            </div>
            <script>
                window.marcarVitalesPendiente = function () {
                    const st = document.getElementById('vitals_quick_save_status');
                    if (st) st.innerHTML = '<span style="color:#f59e0b;">● Cambios sin guardar</span>';
                };
                window.guardarVitalesDirecto = function (url) {
                    const btn = document.getElementById('vitals_quick_save_btn');
                    const st = document.getElementById('vitals_quick_save_status');
                    if (btn) { btn.disabled = true; btn.innerText = 'Guardando...'; }
                    fetch(url, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            tipo: 'vitals',
                            vitals: {
                                sys: document.getElementById('qv_sys')?.value || '',
                                dia: document.getElementById('qv_dia')?.value || '',
                                glucose: document.getElementById('qv_glucose')?.value || '',
                                heart: document.getElementById('qv_heart')?.value || '',
                                spo2: document.getElementById('qv_spo2')?.value || '',
                                temp: document.getElementById('qv_temp')?.value || '',
                                weight: document.getElementById('qv_weight')?.value || ''
                            }
                        })
                    })
                    .then(r => r.json())
                    .then(d => {
                        if (d.success) {
                            if (st) st.innerHTML = '<span style="color:#22c55e;">✅ Guardado — Actualizando curva clínica...</span>';
                            setTimeout(() => window.location.reload(), 650);
                        } else {
                            if (st) st.innerHTML = '<span style="color:#ef4444;">⚠️ Error al guardar</span>';
                        }
                    })
                    .catch(() => { if (st) st.innerHTML = '<span style="color:#ef4444;">⚠️ Error de conexión</span>'; })
                    .finally(() => { if (btn) { btn.disabled = false; btn.innerText = '💾 Guardar Cambios'; } });
                };
            </script>
            @endif

            @if($mostrarCurvaClinica)
            <!-- Bloque de Gráficos Clínicos (Clínica Médica, Cardiología y Dirección) -->
            <div class="glass-card p-4 mb-4 bg-white">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h5 class="fw-bold text-dark mb-0"><i class="bi bi-graph-up text-primary me-2"></i>{{ $esCardioVista ? 'Curva de Presión Arterial y Constantes Cardiovasculares' : 'Curva de Evolución Clínica' }}</h5>
                        <p class="x-small text-muted mb-0">Monitoreo histórico de constantes vitales en consulta.</p>
                    </div>
                    <!-- Selector de Variable a Mostrar -->
                    <select class="form-select form-select-sm rounded-pill border" style="width: auto;" id="chartSelector" onchange="updateChartType()">
                        <option value="all" {{ !$esCardioVista ? 'selected' : '' }}>Todas las Variables</option>
                        <option value="bp" {{ $esCardioVista ? 'selected' : '' }}>Presión Arterial (Sys/Dia)</option>
                        <option value="glucose">Glucemia (mg/dL)</option>
                        <option value="weight">Peso Corporal (kg)</option>
                    </select>
                </div>
                
                <div class="chart-container">
                    <canvas id="evolutionChart"></canvas>
                </div>
            </div>
            @endif

            @if($mostrarOdontoColapsable)
                <!-- Para Dirección Médica / Multi: Odontograma disponible bajo demanda sin tapar los signos vitales -->
                <div class="glass-card p-3 mb-4 bg-white">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <div class="d-flex align-items-center gap-2">
                            <span class="fs-5">🦷</span>
                            <div>
                                <div class="fw-bold text-dark small">Odontograma Integral Acumulado (Vista Dirección)</div>
                                <div class="x-small text-muted">Colapsado para priorizar signos vitales; desplegalo cuando necesites auditar odontología.</div>
                            </div>
                        </div>
                        <button class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOdontoDirector">
                            Ver Odontograma
                        </button>
                    </div>
                    <div class="collapse mt-3" id="collapseOdontoDirector">
                        @include('empresa.medical_records.components.odontograma', [
                            'readonly' => false,
                            'initialData' => $odontogramaConsolidado,
                            'containerId' => 'odontograma_consolidado_' . $client->id,
                            'saveUrl' => route('empresa.medical_records.save_specialty_map', $client->id),
                        ])
                    </div>
                </div>
            @endif

            @if(isset($receptionStudies) && $receptionStudies->count() > 0)
                <!-- Estudios y Documentación Digitalizados por Recepción / Pre-Consulta -->
                <div class="glass-card p-4 mb-4 bg-white" style="border-left: 5px solid #0ea5e9 !important;">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                        <div>
                            <h5 class="fw-bold text-dark mb-0"><i class="bi bi-folder-check text-info me-2"></i>Estudios Digitalizados por Recepción ({{ $receptionStudies->count() }})</h5>
                            <p class="x-small text-muted mb-0">Resultados de laboratorio, imágenes y órdenes entregadas por el paciente en Admisión.</p>
                        </div>
                    </div>
                    <div class="row g-2">
                        @foreach($receptionStudies as $st)
                            <div class="col-md-6">
                                <a href="{{ \App\Http\Controllers\Empresa\MedicalRecordController::resolveStudyUrl($st->file_path) }}" target="_blank"
                                   class="d-flex align-items-center justify-content-between p-3 rounded-3 border text-decoration-none h-100"
                                   style="background: rgba(14, 165, 233, 0.06); border-color: rgba(14, 165, 233, 0.25) !important;">
                                    <div class="text-truncate pe-2">
                                        <div class="fw-bold small text-dark text-truncate">📄 {{ $st->file_name }}</div>
                                        <div class="x-small text-muted">Subido el {{ $st->created_at?->format('d/m/Y H:i') }}</div>
                                    </div>
                                    <span class="badge bg-info text-dark rounded-pill px-3 py-1 fw-bold flex-shrink-0">Ver / Abrir</span>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Bloque de Acordeón Cronológico Exclusivo de la Especialidad del Profesional -->
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <h4 class="fw-bold text-dark mb-0">
                    <i class="bi bi-clock-history text-secondary me-2"></i>
                    {{ $tituloCronologia }}
                </h4>
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-3 py-1 fw-bold small">
                    Entorno exclusivo: {{ auth()->user()->especialidad_clinica_label }}
                </span>
            </div>

            <!-- Filtro de Especialidad Premium -->
            <div class="mb-4 p-3 rounded-4 bg-white border border-opacity-10 d-flex flex-wrap align-items-center gap-3">
                <span class="fw-bold text-muted small uppercase text-spacing"><i class="bi bi-funnel-fill me-1 text-primary"></i> Filtrar por Especialidad:</span>
                <div class="d-flex flex-wrap gap-2" id="specialtyFilterTags">
                    <button class="btn btn-sm btn-primary rounded-pill px-3 py-1 fw-bold specialty-filter-btn" data-filter="all">Todas</button>
                    @php
                        $uniqueSpecialties = $recordsPrincipales->pluck('specialty')->unique()->filter();
                    @endphp
                    @foreach($uniqueSpecialties as $spec)
                        <button class="btn btn-sm btn-outline-secondary rounded-pill px-3 py-1 fw-bold specialty-filter-btn" data-filter="{{ strtolower(trim($spec)) }}">{{ $spec }}</button>
                    @endforeach
                </div>
            </div>
            
            <div class="accordion timeline-accordion" id="accordionHistory">
                @forelse($recordsPrincipales as $index => $rec)
                    <!-- Extraer variables estructuradas -->
                    @php
                        $specData = $rec->specialized_data ?? [];
                        if (is_string($specData)) {
                            $specData = json_decode($specData, true) ?? [];
                        }
                        if (!is_array($specData)) {
                            $specData = [];
                        }
                        $vitals = (isset($specData['vitals']) && is_array($specData['vitals'])) ? $specData['vitals'] : [];
                        $meds = (isset($specData['medications']) && is_array($specData['medications'])) ? $specData['medications'] : [];
                        $labs = (isset($specData['labs']) && is_array($specData['labs'])) ? $specData['labs'] : [];
                    @endphp
                    <div class="accordion-item medical-record-card" data-specialty="{{ strtolower(trim($rec->specialty ?? 'General')) }}">
                        <h2 class="accordion-header">
                            <button class="accordion-button {{ $index > 0 ? 'collapsed' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#collapse{{ $rec->id }}" aria-expanded="{{ $index == 0 ? 'true' : 'false' }}">
                                <div class="d-flex flex-wrap align-items-center justify-content-between w-100 pe-3 gap-2">
                                    <div>
                                        <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-10 rounded-pill me-2 px-3 py-1">
                                            {{ $rec->specialty ?? 'General' }}
                                        </span>
                                        <strong class="text-dark">{{ $rec->created_at->format('d/m/Y') }}</strong>
                                        <span class="text-muted small ms-2">({{ $rec->created_at->format('H:i') }} Hs)</span>
                                    </div>
                                    <div class="text-muted small fw-semibold">
                                        Atendido por: <span class="text-dark font-semibold">{{ str_starts_with(strtolower($rec->doctor->name), 'dr') ? $rec->doctor->name : 'Dr. ' . $rec->doctor->name }}</span>
                                    </div>
                                </div>
                            </button>
                        </h2>
                        <div id="collapse{{ $rec->id }}" class="accordion-collapse collapse {{ $index == 0 ? 'show' : '' }}" data-bs-parent="#accordionHistory">
                            <div class="accordion-body p-4 bg-white">
                                <!-- Diagnóstico Principal -->
                                <div class="mb-4 d-flex justify-content-between align-items-start gap-3">
                                    <div>
                                        <h6 class="fw-bold text-dark mb-2"><i class="bi bi-file-text-fill text-muted me-2"></i>Diagnóstico y Evolución</h6>
                                        <p class="text-secondary mb-0" style="white-space: pre-wrap; font-size: 0.95rem;">{{ $rec->diagnosis ?? 'Sin diagnóstico registrado.' }}</p>
                                    </div>
                                    <div class="d-flex gap-2 flex-shrink-0">
                                        <button type="button" class="btn btn-xs btn-outline-success fw-bold rounded-pill px-3 py-2 text-uppercase shadow-sm border-2 border-opacity-25" style="font-size: 0.7rem; border-color: rgba(16, 185, 129, 0.25);" onclick="openDirectAttachModal('{{ $rec->id }}', '{{ $rec->specialty ?? 'General' }} - {{ $rec->created_at->format('d/m/Y') }}', '{{ route('empresa.medical_records.attach', $rec->id) }}')">
                                            <i class="bi bi-paperclip me-1"></i> Adjuntar Estudio
                                        </button>
                                        <a href="{{ route('empresa.medical_records.edit', $rec->id) }}" class="btn btn-xs btn-outline-primary fw-bold rounded-pill px-3 py-2 text-uppercase shadow-sm border-2 border-opacity-25" style="font-size: 0.7rem; border-color: rgba(13, 110, 253, 0.25);">
                                            <i class="bi bi-pencil-square me-1"></i> Editar
                                        </a>
                                    </div>
                                </div>

                                <!-- Tratamiento -->
                                @if($rec->treatment)
                                <div class="mb-4">
                                    <h6 class="fw-bold text-dark mb-2"><i class="bi bi-clipboard2-check text-muted me-2"></i>Tratamiento e Indicaciones</h6>
                                    <p class="text-secondary mb-0" style="white-space: pre-wrap; font-size: 0.95rem;">{{ $rec->treatment }}</p>
                                </div>
                                @endif

                                <!-- Fila de Data Estructurada (Mediciones y Recetas) -->
                                <div class="row g-4 mb-4">
                                    <!-- Signos Vitales de esta evolución -->
                                    @if(!empty($vitals['sys']) || !empty($vitals['dia']) || !empty($vitals['glucose']) || !empty($vitals['heart']) || !empty($vitals['weight']))
                                    <div class="col-md-6">
                                        <div class="p-3 bg-light rounded-4 border">
                                            <h6 class="fw-bold text-dark mb-3"><i class="bi bi-activity text-primary me-2"></i>Signos Vitales en Consulta</h6>
                                            <div class="row g-2">
                                                @if(!empty($vitals['sys']) && !empty($vitals['dia']))
                                                <div class="col-6">
                                                    <div class="bg-white p-2 rounded-3 border small">
                                                        <span class="text-muted d-block">P. Arterial</span>
                                                        <strong>{{ $vitals['sys'] }}/{{ $vitals['dia'] }} <span class="x-small text-muted font-normal">mmHg</span></strong>
                                                    </div>
                                                </div>
                                                @endif
                                                @if(!empty($vitals['glucose']))
                                                <div class="col-6">
                                                    <div class="bg-white p-2 rounded-3 border small">
                                                        <span class="text-muted d-block">Glucemia</span>
                                                        <strong>{{ $vitals['glucose'] }} <span class="x-small text-muted font-normal">mg/dL</span></strong>
                                                    </div>
                                                </div>
                                                @endif
                                                @if(!empty($vitals['heart']))
                                                <div class="col-6">
                                                    <div class="bg-white p-2 rounded-3 border small">
                                                        <span class="text-muted d-block">Frec. Cardíaca</span>
                                                        <strong>{{ $vitals['heart'] }} <span class="x-small text-muted font-normal">lpm</span></strong>
                                                    </div>
                                                </div>
                                                @endif
                                                @if(!empty($vitals['weight']))
                                                <div class="col-6">
                                                    <div class="bg-white p-2 rounded-3 border small">
                                                        <span class="text-muted d-block">Peso Corporal</span>
                                                        <strong>{{ $vitals['weight'] }} <span class="x-small text-muted font-normal">kg</span></strong>
                                                    </div>
                                                </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    @endif

                                    <!-- Receta Médica -->
                                    @if(count($meds) > 0)
                                    <div class="col-md-6">
                                        <div class="p-3 bg-light rounded-4 border">
                                            <div class="d-flex justify-content-between align-items-center mb-3 gap-2">
                                                <h6 class="fw-bold text-dark mb-0"><i class="bi bi-capsule-pill text-success me-2"></i>Medicamentos Recetados en esta Consulta</h6>
                                                <div class="d-flex gap-1">
                                                    <a href="{{ route('empresa.medical_records.edit', ['medical_record' => $rec->id, 'tab' => 'meds']) }}" class="btn btn-xs btn-outline-primary rounded-pill px-2 py-1 fw-bold" style="font-size: 0.7rem;" title="Corregir dosis, frecuencia o duración">
                                                        <i class="bi bi-pencil me-1"></i>Corregir
                                                    </a>
                                                    <a href="{{ route('empresa.medical_records.prescription', $rec->id) }}" target="_blank" class="btn btn-xs btn-success rounded-pill px-2 py-1 fw-bold" style="font-size: 0.7rem;">
                                                        <i class="bi bi-printer me-1"></i>Imprimir Receta
                                                    </a>
                                                </div>
                                            </div>
                                            <div class="d-flex flex-column gap-2">
                                                @foreach($meds as $m)
                                                @php
                                                    $mType = $m['type'] ?? 'permanente';
                                                    $mDuration = $m['duration_days'] ?? null;
                                                @endphp
                                                <div class="bg-white p-2 rounded-3 border small">
                                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                                        <div>
                                                            <strong class="text-dark">{{ $m['name'] }}</strong>
                                                            @if($mType === 'permanente')
                                                                <span class="badge bg-success text-white x-small py-0 px-2 rounded-pill ms-1" style="font-size: 0.6rem;">Permanente</span>
                                                            @else
                                                                <span class="badge bg-warning text-dark x-small py-0 px-2 rounded-pill ms-1" style="font-size: 0.6rem;">Tratamiento ({{ $mDuration ?: 15 }} d)</span>
                                                            @endif
                                                        </div>
                                                        <span class="badge bg-secondary bg-opacity-10 text-secondary x-small py-1 rounded-pill">{{ $m['route'] ?? 'Oral' }}</span>
                                                    </div>
                                                    <div class="text-muted x-small">
                                                        Dosis: <strong>{{ $m['dose'] ?? '—' }}</strong> | Frecuencia: <strong>{{ $m['frequency'] ?? '—' }}</strong>
                                                    </div>
                                                </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                </div>

                                <!-- Odontograma de la Sesión -->
                                @if(!empty($specData['odontograma']) && is_array($specData['odontograma']))
                                <div class="p-3 bg-light rounded-4 border mb-4">
                                    <h6 class="fw-bold text-dark mb-3"><span class="fs-5 me-1">🦷</span> Odontograma Registrado en esta Visita</h6>
                                    @include('empresa.medical_records.components.odontograma', [
                                        'readonly' => true,
                                        'initialData' => $specData['odontograma'],
                                        'containerId' => 'odontograma_visita_' . $rec->id
                                    ])
                                </div>
                                @endif

                                <!-- Campos Dinámicos / Etiquetas de Especialidad -->
                                @php
                                    $dynamicFields = $specData['dynamic_fields'] ?? [];
                                @endphp
                                @if(!empty($dynamicFields))
                                <div class="p-3 bg-light rounded-4 border mb-4">
                                    <h6 class="fw-bold text-dark mb-2" style="font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.5px; color: var(--color-primario, #0d6efd) !important;"><i class="bi bi-tags-fill me-2"></i>Campos Personalizados / Tags HCE</h6>
                                    <div class="d-flex flex-wrap gap-2">
                                        @foreach($dynamicFields as $key => $val)
                                            <span class="badge bg-white text-dark border px-3 py-2 rounded-pill shadow-sm small" style="font-size: 0.8rem;">
                                                <strong class="text-primary">{{ $key }}:</strong> {{ $val }}
                                            </span>
                                        @endforeach
                                    </div>
                                </div>
                                @endif

                                <!-- Laboratorios e Informes Clínicos -->
                                @if(!empty($labs['hemo']) || !empty($labs['red']) || !empty($labs['white']) || !empty($labs['chol']))
                                <div class="p-3 bg-light rounded-4 border mb-4">
                                    <h6 class="fw-bold text-dark mb-3"><i class="bi bi-clipboard2-pulse text-info me-2"></i>Resultados de Laboratorio</h6>
                                    <div class="row g-3">
                                        @if(!empty($labs['hemo']))
                                        <div class="col-sm-6 col-md-3">
                                            <div class="bg-white p-2 rounded-3 border small">
                                                <span class="text-muted d-block x-small">Hemoglobina</span>
                                                <strong>{{ $labs['hemo'] }} <span class="x-small text-muted">g/dL</span></strong>
                                                <span class="d-block x-small text-opacity-50 text-secondary" style="font-size: 0.65rem;">Ref: 12-16 g/dL</span>
                                            </div>
                                        </div>
                                        @endif
                                        @if(!empty($labs['red']))
                                        <div class="col-sm-6 col-md-3">
                                            <div class="bg-white p-2 rounded-3 border small">
                                                <span class="text-muted d-block x-small">Glóbulos Rojos</span>
                                                <strong>{{ $labs['red'] }} <span class="x-small text-muted">M/uL</span></strong>
                                                <span class="d-block x-small text-opacity-50 text-secondary" style="font-size: 0.65rem;">Ref: 4.2-5.4 M/uL</span>
                                            </div>
                                        </div>
                                        @endif
                                        @if(!empty($labs['white']))
                                        <div class="col-sm-6 col-md-3">
                                            <div class="bg-white p-2 rounded-3 border small">
                                                <span class="text-muted d-block x-small">Glóbulos Blancos</span>
                                                <strong>{{ $labs['white'] }} <span class="x-small text-muted">/uL</span></strong>
                                                <span class="d-block x-small text-opacity-50 text-secondary" style="font-size: 0.65rem;">Ref: 4k-10k /uL</span>
                                            </div>
                                        </div>
                                        @endif
                                        @if(!empty($labs['chol']))
                                        <div class="col-sm-6 col-md-3">
                                            <div class="bg-white p-2 rounded-3 border small">
                                                <span class="text-muted d-block x-small">Colesterol Total</span>
                                                <strong class="{{ $labs['chol'] > 200 ? 'text-danger' : '' }}">{{ $labs['chol'] }} <span class="x-small text-muted">mg/dL</span></strong>
                                                <span class="d-block x-small text-opacity-50 text-secondary" style="font-size: 0.65rem;">Ref: < 200 mg/dL</span>
                                            </div>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                                @endif

                                <!-- Cardiología Especializada -->
                                @php
                                    $cardio = $specData['cardio'] ?? [];
                                @endphp
                                @if(!empty($cardio['riesgo_cardiovascular']) || !empty($cardio['nyha']) || !empty($cardio['ecg_ritmo']) || !empty($cardio['fevi']) || !empty($cardio['hallazgos']))
                                <div class="p-3 bg-light rounded-4 border mb-4">
                                    <h6 class="fw-bold text-dark mb-3"><span class="fs-5 me-1">🫀</span>Evaluación Cardiológica Registrada</h6>
                                    <div class="row g-2 mb-2">
                                        @if(!empty($cardio['riesgo_cardiovascular']))
                                            <div class="col-sm-6">
                                                <div class="bg-white p-2 rounded-3 border small">
                                                    <span class="text-muted d-block x-small">Riesgo Cardiovascular</span>
                                                    <span class="badge bg-danger-subtle text-danger fw-bold">{{ $cardio['riesgo_cardiovascular'] }}</span>
                                                </div>
                                            </div>
                                        @endif
                                        @if(!empty($cardio['nyha']))
                                            <div class="col-sm-6">
                                                <div class="bg-white p-2 rounded-3 border small">
                                                    <span class="text-muted d-block x-small">Clase Funcional NYHA</span>
                                                    <strong class="text-dark">{{ $cardio['nyha'] }}</strong>
                                                </div>
                                            </div>
                                        @endif
                                        @if(!empty($cardio['ecg_ritmo']))
                                            <div class="col-sm-6">
                                                <div class="bg-white p-2 rounded-3 border small">
                                                    <span class="text-muted d-block x-small">Ritmo ECG / Intervalo</span>
                                                    <strong class="text-primary">{{ $cardio['ecg_ritmo'] }}</strong> 
                                                    @if(!empty($cardio['ecg_qtc'])) <span class="text-muted x-small">({{ $cardio['ecg_qtc'] }})</span> @endif
                                                </div>
                                            </div>
                                        @endif
                                        @if(!empty($cardio['fevi']))
                                            <div class="col-sm-6">
                                                <div class="bg-white p-2 rounded-3 border small">
                                                    <span class="text-muted d-block x-small">FEVI (Fracción Eyección)</span>
                                                    <strong class="{{ (int)$cardio['fevi'] < 50 ? 'text-danger' : 'text-success' }}">{{ $cardio['fevi'] }}%</strong>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                    @if(!empty($cardio['hallazgos']))
                                        <div class="bg-white p-2 rounded-3 border small">
                                            <span class="text-muted d-block x-small">Ecocardiograma / Ergometría / Holter:</span>
                                            <p class="mb-0 text-dark" style="font-size: 0.82rem;">{{ $cardio['hallazgos'] }}</p>
                                        </div>
                                    @endif
                                </div>
                                @endif

                                <!-- Kinesiología y Fisioterapia -->
                                @php
                                    $kinesio = $specData['kinesio'] ?? [];
                                @endphp
                                @if(!empty($kinesio['region']) || !empty($kinesio['eva']) || !empty($kinesio['rom']) || !empty($kinesio['plan']))
                                <div class="p-3 bg-light rounded-4 border mb-4">
                                    <h6 class="fw-bold text-dark mb-3"><span class="fs-5 me-1">🏃</span>Sesión Kinésica y Fisioterapia</h6>
                                    <div class="row g-2 mb-2">
                                        @if(!empty($kinesio['region']))
                                            <div class="col-sm-8">
                                                <div class="bg-white p-2 rounded-3 border small">
                                                    <span class="text-muted d-block x-small">Zona / Lesión Evaluada</span>
                                                    <strong class="text-dark">{{ $kinesio['region'] }}</strong>
                                                </div>
                                            </div>
                                        @endif
                                        @if(isset($kinesio['eva']) && $kinesio['eva'] !== '')
                                            <div class="col-sm-4">
                                                <div class="bg-white p-2 rounded-3 border small text-center">
                                                    <span class="text-muted d-block x-small">Escala de Dolor (EVA)</span>
                                                    <span class="badge bg-danger fw-bold fs-6">{{ $kinesio['eva'] }}/10</span>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                    @if(!empty($kinesio['rom']))
                                        <div class="bg-white p-2 rounded-3 border small mb-2">
                                            <span class="text-muted d-block x-small">Movilidad Articular (ROM) y Evaluación Física:</span>
                                            <p class="mb-0 text-dark" style="font-size: 0.82rem;">{{ $kinesio['rom'] }}</p>
                                        </div>
                                    @endif
                                    @if(!empty($kinesio['plan']))
                                        <div class="bg-white p-2 rounded-3 border small">
                                            <span class="text-muted d-block x-small">Plan Fisiokinésico Aplicado:</span>
                                            <p class="mb-0 text-dark" style="font-size: 0.82rem;">{{ $kinesio['plan'] }}</p>
                                        </div>
                                    @endif
                                </div>
                                @endif

                                <!-- Traumatología y Ortopedia -->
                                @php
                                    $trauma = $specData['traumatologia'] ?? [];
                                @endphp
                                @if(!empty($trauma['zona']) || !empty($trauma['mecanismo']) || !empty($trauma['imagenes']) || !empty($trauma['conducta']))
                                <div class="p-3 bg-light rounded-4 border mb-4">
                                    <h6 class="fw-bold text-dark mb-3"><span class="fs-5 me-1">🦴</span>Evaluación Traumatológica y Ortopédica</h6>
                                    <div class="row g-2 mb-2">
                                        @if(!empty($trauma['zona']))
                                            <div class="col-sm-5">
                                                <div class="bg-white p-2 rounded-3 border small">
                                                    <span class="text-muted d-block x-small">Zona Anatómica</span>
                                                    <strong class="text-dark">{{ $trauma['zona'] }}</strong>
                                                </div>
                                            </div>
                                        @endif
                                        @if(!empty($trauma['lateralidad']))
                                            <div class="col-sm-3">
                                                <div class="bg-white p-2 rounded-3 border small">
                                                    <span class="text-muted d-block x-small">Lateralidad</span>
                                                    <strong class="text-primary">{{ $trauma['lateralidad'] }}</strong>
                                                </div>
                                            </div>
                                        @endif
                                        @if(!empty($trauma['mecanismo']))
                                            <div class="col-sm-4">
                                                <div class="bg-white p-2 rounded-3 border small">
                                                    <span class="text-muted d-block x-small">Mecanismo / Tipo</span>
                                                    <span class="badge bg-warning-subtle text-warning fw-bold">{{ $trauma['mecanismo'] }}</span>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                    @if(!empty($trauma['imagenes']))
                                        <div class="bg-white p-2 rounded-3 border small mb-2">
                                            <span class="text-muted d-block x-small">Imágenes Diagnósticas (Rx / RMN / TAC / Eco):</span>
                                            <p class="mb-0 text-dark" style="font-size: 0.82rem;">{{ $trauma['imagenes'] }}</p>
                                        </div>
                                    @endif
                                    @if(!empty($trauma['conducta']))
                                        <div class="bg-white p-2 rounded-3 border small">
                                            <span class="text-muted d-block x-small">Inmovilización / Conducta Terapéutica:</span>
                                            <p class="mb-0 text-dark" style="font-size: 0.82rem;">{{ $trauma['conducta'] }}</p>
                                        </div>
                                    @endif
                                </div>
                                @endif

                                <!-- Adjuntos e Imágenes médicas -->
                                @if($rec->attachments->count() > 0)
                                <div class="mb-0">
                                    <h6 class="fw-bold text-dark mb-2"><i class="bi bi-paperclip text-muted me-2"></i>Archivos y Estudios Adjuntos</h6>
                                    <div class="d-flex flex-wrap gap-2">
                                        @foreach($rec->attachments as $att)
                                            @php
                                                $path = str_replace('bunny:', '', $att->file_path);
                                                $url = config('filesystems.disks.bunny_storage.url') . '/' . $path;
                                            @endphp
                                            <a href="{{ $url }}" target="_blank" class="btn btn-sm btn-white border px-3 rounded-pill d-inline-flex align-items-center shadow-sm text-secondary small fw-bold">
                                                <i class="bi bi-file-earmark-medical me-2 text-primary"></i>Ver Estudio Clinico ({{ $att->file_type ?? 'PDF' }})
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                                @endif

                                @if($rec->internal_notes)
                                <div class="mt-4 p-3 rounded-4 border bg-light bg-opacity-50">
                                    <h6 class="fw-bold text-dark mb-2"><i class="bi bi-lock-fill text-primary me-2"></i>Notas Médicas Internas (Confidencial)</h6>
                                    <p class="text-muted small mb-0">{{ $rec->internal_notes }}</p>
                                </div>
                                @endif

                                {{-- Visor JSON Clínico Puro --}}
                                @if(!empty($specData))
                                    <div class="mt-4 pt-3 border-top border-light">
                                        <button class="btn btn-xs btn-outline-secondary border-dashed px-2 py-1 text-uppercase fw-bold rounded-2 font-monospace" type="button" data-bs-toggle="collapse" data-bs-target="#jsonCollapse-{{ $rec->id }}" aria-expanded="false" style="font-size: 0.65rem; letter-spacing: 0.5px;">
                                            <i class="bi bi-braces me-1"></i> Ver JSON Clínico Puro
                                        </button>
                                        <div class="collapse mt-2" id="jsonCollapse-{{ $rec->id }}">
                                            <div class="card card-body bg-dark text-success p-3 border-0 rounded-3 position-relative shadow-inner" style="background-color: #0c0f16 !important;">
                                                <button class="btn btn-link btn-xs text-secondary position-absolute top-0 end-0 m-2 p-0 text-decoration-none" type="button" onclick="copyToClipboardInHistory('{{ addslashes(json_encode($specData)) }}', this)" title="Copiar al portapapeles">
                                                    <i class="bi bi-clipboard"></i>
                                                </button>
                                                <pre class="mb-0 font-monospace text-success" style="font-size: 0.75rem; white-space: pre-wrap; overflow-x: auto; line-height: 1.3; color: #10b981 !important;"><code>{{ json_encode($specData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</code></pre>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-5 glass-card bg-white">
                        <i class="bi bi-journal-medical fs-1 text-muted opacity-25 d-block mb-3"></i>
                        <h5 class="text-muted fw-bold">
                            {{ $esOdontoVista ? 'Sin evoluciones odontológicas registradas' : 'Sin evoluciones clínicas registradas' }}
                        </h5>
                        <p class="text-muted small mb-0">
                            {{ $esOdontoVista ? 'Aún no se han guardado consultas de odontología para este paciente.' : 'Aún no se han guardado visitas médicas para este paciente.' }}
                        </p>
                    </div>
                @endforelse
            </div>

            {{-- ACCESO INTERDISCIPLINARIO OPCIONAL EN SOLO LECTURA (COLAPSADO POR DEFECTO, CERO MEZCLA) --}}
            @if($recordsOtrasAreas->count() > 0)
                <div class="mt-4 p-3 rounded-4 bg-white border border-secondary border-opacity-25 shadow-sm">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div class="small text-muted">
                            <i class="bi bi-diagram-3 me-1 text-primary"></i>
                            Este paciente también registra <strong>{{ $recordsOtrasAreas->count() }}</strong> consulta(s) en
                            <strong>{{ $esOdontoVista ? 'otras especialidades médicas' : 'Odontología' }}</strong> (separadas de su entorno).
                        </div>
                        <button class="btn btn-sm btn-outline-secondary rounded-pill fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOtrasAreas">
                            👁️ Ver en solo lectura
                        </button>
                    </div>
                    <div class="collapse mt-3 pt-3 border-top" id="collapseOtrasAreas">
                        @foreach($recordsOtrasAreas as $otra)
                            <div class="p-3 mb-2 rounded-3 bg-light border small">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="badge bg-secondary-subtle text-dark rounded-pill">{{ $otra->specialty ?? 'Especialidad' }}</span>
                                    <span class="text-muted">{{ $otra->created_at->format('d/m/Y H:i') }} · {{ $otra->doctor?->name ?? 'Profesional' }}</span>
                                </div>
                                <div class="text-dark fw-semibold">{{ \Illuminate\Support\Str::limit($otra->diagnosis ?? 'Sin diagnóstico', 220) }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <!-- 3. Columna Derecha (4/12) -->
        <div class="col-lg-4">
            <!-- Perfil Farmacológico Consolidado (Crónicos Permanentes vs Tratamientos Temporales) -->
            @php
                $chronicMeds = [];
                $tempMeds = [];

                foreach($records as $rec) {
                    $specData = $rec->specialized_data ?? [];
                    if (is_string($specData)) {
                        $specData = json_decode($specData, true) ?? [];
                    }
                    if (!is_array($specData)) {
                        $specData = [];
                    }

                    $meds = (isset($specData['medications']) && is_array($specData['medications'])) ? $specData['medications'] : [];
                    
                    // Fallback de retrocompatibilidad: si en visitas previas no existía el array 'medications', extraer de receta o texto
                    if (empty($meds) && !empty($rec->treatment)) {
                        // Si no tiene medications estructurado pero tiene tratamiento en texto
                    }

                    foreach($meds as $m) {
                        $rawName = $m['name'] ?? '';
                        if (empty($rawName)) continue;

                        $medKey = trim(strtolower($rawName));
                        $isPermanent = isset($m['type']) && $m['type'] === 'permanente';
                        $durationDays = isset($m['duration_days']) ? (int)$m['duration_days'] : null;

                        // Determinar si por defecto o nombre es típicamente crónico si no venía tipeado
                        if (!isset($m['type'])) {
                            // Si contiene nombres habituales crónicos o no tiene días indicados
                            $esCronicoHabitual = preg_match('/(valsartan|losartan|metformina|enalapril|levotiroxina|atorvastatina|amlodipina|aspirina|carvedilol|bisoprolol)/i', $rawName);
                            $isPermanent = $esCronicoHabitual || (empty($durationDays) && empty($m['days']));
                        }

                        $medEntry = [
                            'name' => $rawName,
                            'route' => $m['route'] ?? 'Oral',
                            'dose' => $m['dose'] ?? '—',
                            'frequency' => $m['frequency'] ?? '—',
                            'type' => $isPermanent ? 'permanente' : 'temporal',
                            'duration_days' => $durationDays,
                            'date' => $rec->created_at->format('d/m/Y'),
                            'raw_date' => $rec->created_at,
                            'doctor' => $rec->doctor ? $rec->doctor->name : 'Médico Tratante',
                            'record_id' => $rec->id
                        ];

                        if ($isPermanent) {
                            if (!isset($chronicMeds[$medKey])) {
                                $chronicMeds[$medKey] = $medEntry;
                            }
                        } else {
                            // Tratamiento temporal: calcular si finalizó o sigue activo
                            $recDate = $rec->created_at->copy();
                            $dias = $durationDays ?: 15; // default 15 días si no fue especificado
                            $endDate = $recDate->copy()->addDays($dias);
                            $isFinished = now()->greaterThan($endDate);

                            $medEntry['days'] = $dias;
                            $medEntry['end_date'] = $endDate->format('d/m/Y');
                            $medEntry['is_finished'] = $isFinished;

                            // Almacenar en la lista de temporales (por clave y fecha)
                            $tempKey = $medKey . '_' . $rec->id;
                            $tempMeds[$tempKey] = $medEntry;
                        }
                    }
                }
                $totalMedsCount = count($chronicMeds) + count($tempMeds);
            @endphp
            
            <div class="glass-card p-4 quick-vitals-card bg-white mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold text-dark mb-0">
                        <i class="bi bi-capsule-pill text-success me-2"></i>Perfil Farmacológico
                    </h5>
                    <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-10 px-2 py-1 rounded-pill small fw-bold">
                        {{ $totalMedsCount }} {{ $totalMedsCount == 1 ? 'fármaco' : 'fármacos' }}
                    </span>
                </div>
                <p class="small text-muted mb-3">Consolidado diferencial entre <strong>medicación permanente</strong> y <strong>tratamientos agudos finalizados o en curso</strong>.</p>

                @if($totalMedsCount > 0)
                    <div class="d-flex flex-column gap-3" style="max-height: 480px; overflow-y: auto; padding-right: 5px;">
                        
                        {{-- 1. MEDICACIÓN CRÓNICA / PERMANENTE --}}
                        @if(count($chronicMeds) > 0)
                            <div class="d-flex align-items-center gap-2 mt-1 mb-1">
                                <span class="badge bg-success text-white px-2 py-1 rounded-pill x-small fw-bold">
                                    <i class="bi bi-arrow-repeat me-1"></i> Medicación Crónica / Permanente ({{ count($chronicMeds) }})
                                </span>
                            </div>
                            @foreach($chronicMeds as $med)
                                <div class="p-3 rounded-4 border" style="background: rgba(16, 185, 129, 0.04); border-color: rgba(16, 185, 129, 0.2) !important;">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <div>
                                            <strong class="text-dark" style="font-size: 0.95rem;">{{ $med['name'] }}</strong>
                                            <span class="badge bg-success text-white ms-1 x-small py-0 px-2 rounded-pill" style="font-size: 0.65rem;">Permanente</span>
                                        </div>
                                        <span class="badge bg-secondary bg-opacity-10 text-secondary x-small py-1 px-2 rounded-pill fw-bold" style="font-size: 0.65rem;">{{ $med['route'] }}</span>
                                    </div>
                                    <div class="text-muted small mb-2" style="font-size: 0.78rem;">
                                        Dosis: <strong>{{ $med['dose'] }}</strong> | Frecuencia: <strong>{{ $med['frequency'] }}</strong>
                                    </div>
                                    <div class="pt-2 border-top border-light d-flex justify-content-between align-items-center text-muted" style="font-size: 0.68rem;">
                                        <span>📅 Indicado: <strong>{{ $med['date'] }}</strong> · 🩺 {{ str_starts_with(strtolower($med['doctor']), 'dr') ? $med['doctor'] : 'Dr. ' . $med['doctor'] }}</span>
                                        <a href="{{ route('empresa.medical_records.edit', ['medical_record' => $med['record_id'], 'tab' => 'meds']) }}" class="btn btn-xs btn-outline-primary rounded-pill px-2 py-0 fw-bold" style="font-size: 0.68rem;" title="Corregir error de carga en esta receta">
                                            ✏️ Corregir
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        @endif

                        {{-- 2. TRATAMIENTOS TEMPORALES / OCASIONALES --}}
                        @if(count($tempMeds) > 0)
                            <div class="d-flex align-items-center gap-2 mt-2 mb-1">
                                <span class="badge bg-warning bg-opacity-25 text-dark px-2 py-1 rounded-pill x-small fw-bold">
                                    <i class="bi bi-clock-history me-1"></i> Tratamientos Temporales / Agudos ({{ count($tempMeds) }})
                                </span>
                            </div>
                            @foreach($tempMeds as $med)
                                <div class="p-3 rounded-4 border {{ $med['is_finished'] ? 'bg-light opacity-75' : 'bg-warning bg-opacity-10' }}" style="border-color: {{ $med['is_finished'] ? '#e2e8f0' : 'rgba(245, 158, 11, 0.3)' }} !important;">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <div>
                                            <strong class="text-dark" style="font-size: 0.9rem;">{{ $med['name'] }}</strong>
                                            @if($med['is_finished'])
                                                <span class="badge bg-secondary text-white ms-1 x-small py-0 px-2 rounded-pill" style="font-size: 0.65rem;">
                                                    <i class="bi bi-check2-circle me-1"></i>Tratamiento Finalizado
                                                </span>
                                            @else
                                                <span class="badge bg-warning text-dark ms-1 x-small py-0 px-2 rounded-pill fw-bold" style="font-size: 0.65rem;">
                                                    <i class="bi bi-hourglass-split me-1"></i>En Curso ({{ $med['days'] }} días)
                                                </span>
                                            @endif
                                        </div>
                                        <span class="badge bg-secondary bg-opacity-10 text-secondary x-small py-1 px-2 rounded-pill fw-bold" style="font-size: 0.65rem;">{{ $med['route'] }}</span>
                                    </div>
                                    <div class="text-muted small mb-2" style="font-size: 0.78rem;">
                                        Dosis: <strong>{{ $med['dose'] }}</strong> | Frecuencia: <strong>{{ $med['frequency'] }}</strong>
                                    </div>
                                    <div class="pt-2 border-top border-light d-flex justify-content-between align-items-center text-muted" style="font-size: 0.68rem;">
                                        <span>📅 {{ $med['is_finished'] ? 'Finalizó: ' . $med['end_date'] : 'Finaliza: ' . $med['end_date'] }} ({{ $med['days'] }} d)</span>
                                        <a href="{{ route('empresa.medical_records.edit', ['medical_record' => $med['record_id'], 'tab' => 'meds']) }}" class="btn btn-xs btn-outline-primary rounded-pill px-2 py-0 fw-bold" style="font-size: 0.68rem;" title="Corregir error de carga en esta receta">
                                            ✏️ Corregir
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        @endif

                    </div>
                @else
                    <div class="text-center py-4 bg-light rounded-4 border">
                        <i class="bi bi-shield-slash fs-2 text-muted opacity-25 d-block mb-2"></i>
                        <span class="text-muted small fw-semibold">Sin medicamentos recetados en el historial</span>
                    </div>
                @endif
            </div>

            <!-- Estudios y Archivos Adjuntos Consolidados (Radiografías, resonancias, análisis, etc.) -->
            @php
                $allAttachments = [];
                foreach($records as $rec) {
                    foreach($rec->attachments as $att) {
                        $allAttachments[] = [
                            'name' => $att->file_name,
                            'type' => strtoupper($att->file_type ?? 'PDF'),
                            'date' => $rec->created_at->format('d/m/Y'),
                            'doctor' => $rec->doctor->name,
                            'file_path' => $att->file_path
                        ];
                    }
                }
            @endphp

            <div class="glass-card p-4 quick-vitals-card bg-white mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold text-dark mb-0">
                        <i class="bi bi-file-earmark-medical text-primary me-2"></i>Estudios y Reportes
                    </h5>
                    <div class="d-flex align-items-center gap-2">
                        <button type="button" class="btn btn-xs btn-primary fw-bold px-2 py-1 rounded-3" data-bs-toggle="modal" data-bs-target="#uploadStudyModal" style="font-size: 0.75rem;">
                            <i class="bi bi-cloud-arrow-up-fill me-1"></i> Subir
                        </button>
                        <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-10 px-2 py-1 rounded-pill small fw-bold">
                            {{ count($allAttachments) }}
                        </span>
                    </div>
                </div>
                <p class="small text-muted mb-3">Consolidado de radiografías, resonancias, análisis de laboratorio y reportes clínicos adjuntos.</p>

                @if(count($allAttachments) > 0)
                    <div class="d-flex flex-column gap-2" style="max-height: 250px; overflow-y: auto; padding-right: 5px;">
                        @foreach($allAttachments as $file)
                            @php
                                $path = str_replace('bunny:', '', $file['file_path']);
                                $url = config('filesystems.disks.bunny_storage.url') . '/' . $path;
                            @endphp
                            <a href="{{ $url }}" target="_blank" class="p-3 bg-light rounded-4 border text-decoration-none d-block hover-shadow transition-all" style="transition: all 0.2s;">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <strong class="text-dark d-block text-truncate pe-2" style="font-size: 0.85rem; max-width: 80%;">
                                        <i class="bi bi-file-earmark-arrow-down-fill text-primary me-1"></i>{{ $file['name'] }}
                                    </strong>
                                    <span class="badge bg-primary bg-opacity-10 text-primary x-small py-1 px-2 rounded-pill fw-bold" style="font-size: 0.6rem;">{{ $file['type'] }}</span>
                                </div>
                                <div class="pt-2 border-top border-white d-flex justify-content-between text-muted" style="font-size: 0.65rem;">
                                    <span>📅 Subido: <strong>{{ $file['date'] }}</strong></span>
                                    <span>🩺 {{ str_starts_with(strtolower($file['doctor']), 'dr') ? $file['doctor'] : 'Dr. ' . $file['doctor'] }}</span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-4 bg-light rounded-4 border">
                        <i class="bi bi-folder-symlink fs-2 text-muted opacity-25 d-block mb-2"></i>
                        <span class="text-muted small fw-semibold d-block mb-3">Sin estudios o archivos cargados</span>
                        <button type="button" class="btn btn-sm btn-outline-primary fw-bold px-3 rounded-pill" data-bs-toggle="modal" data-bs-target="#uploadStudyModal">
                            <i class="bi bi-cloud-arrow-up-fill me-1"></i> Subir Primer Estudio
                        </button>
                    </div>
                @endif
            </div>

            <!-- Formulario de Carga Rápida (Columna Derecha 4/12) -->
            <div class="glass-card p-4 quick-vitals-card bg-white position-sticky" style="top: 24px;">
                <h5 class="fw-bold text-dark mb-3"><i class="bi bi-lightning-charge-fill text-warning me-2"></i>Control de Constantes Rápido</h5>
                <p class="small text-muted mb-4">Ingresa signos vitales directos para sumarlos instantáneamente a la curva evolutiva del paciente.</p>

                <form action="{{ route('empresa.medical_records.store') }}" method="POST" id="formQuickVitals">
                    @csrf
                    <!-- Campos por defecto para que funcione nativamente en el store actual -->
                    <input type="hidden" name="client_id" value="{{ $client->id }}">
                    <input type="hidden" name="specialty" value="Signos Vitales">
                    <input type="hidden" name="reason_for_visit" value="Control Rápido">
                    <input type="hidden" name="diagnosis" value="Control rápido de constantes vitales en consultorio.">
                    <input type="hidden" name="specialized_data" id="quick_specialized_data">

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Presión Arterial Sistólica (mmHg)</label>
                        <input type="number" id="quick_sys" class="form-control form-control-premium" placeholder="Ej: 120" min="0" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Presión Arterial Diastólica (mmHg)</label>
                        <input type="number" id="quick_dia" class="form-control form-control-premium" placeholder="Ej: 80" min="0" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Glucemia (mg/dL)</label>
                        <input type="number" id="quick_glucose" class="form-control form-control-premium" placeholder="Ej: 95" min="0">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">Frecuencia Cardíaca (lpm)</label>
                        <input type="number" id="quick_heart" class="form-control form-control-premium" placeholder="Ej: 72" min="0">
                    </div>
                    <div class="mb-4">
                        <label class="form-label text-muted small fw-bold">Peso Corporal (kg)</label>
                        <input type="number" step="0.1" id="quick_weight" class="form-control form-control-premium" placeholder="Ej: 75.5" min="0">
                    </div>

                    <button type="submit" class="btn btn-warning w-100 py-3 fw-bold rounded-pill shadow d-flex align-items-center justify-content-center text-dark">
                        <i class="bi bi-save me-2"></i> REGISTRAR CONSTANTES
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal de Carga Rápida de Estudios -->
<div class="modal fade" id="uploadStudyModal" tabindex="-1" aria-labelledby="uploadStudyModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            <div class="modal-header bg-primary text-white border-0 py-3" style="border-top-left-radius: 20px; border-top-right-radius: 20px;">
                <h5 class="modal-title fw-bold" id="uploadStudyModalLabel">
                    <i class="bi bi-cloud-arrow-up-fill me-2"></i>Subir Estudio o Reporte Clínico
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('empresa.medical_records.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="client_id" value="{{ $client->id }}">
                <input type="hidden" name="redirect_to_history" value="1">
                <input type="hidden" name="specialty" value="Estudio / Reporte">
                <input type="hidden" name="reason_for_visit" value="Carga de Archivo Adjunto">

                <div class="modal-body p-4">
                    <div class="mb-4 text-center">
                        <div class="p-3 bg-light rounded-4 border d-inline-block mb-3">
                            <i class="bi bi-file-earmark-medical fs-1 text-primary"></i>
                        </div>
                        <p class="small text-muted mb-0">Seleccione los archivos (radiografías, análisis de sangre, informes en PDF) para subirlos directamente a la ficha del paciente.</p>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold text-uppercase" style="letter-spacing: 0.5px; font-size: 0.75rem;"><i class="bi bi-paperclip me-1 text-primary"></i> Seleccionar Archivos</label>
                        <input type="file" name="attachments[]" class="form-control form-control-premium" multiple required>
                        <div class="form-text x-small text-muted mt-1">Soporta múltiples archivos como PDFs, imágenes (JPG, PNG). Se guardarán en Bunny.net.</div>
                    </div>

                    <div class="mb-0">
                        <label class="form-label text-muted small fw-bold text-uppercase" style="letter-spacing: 0.5px; font-size: 0.75rem;"><i class="bi bi-chat-left-text me-1 text-primary"></i> Descripción / Comentario</label>
                        <textarea name="diagnosis" class="form-control form-control-premium" rows="3" placeholder="Ej: Radiografía de tórax de control. Sin hallazgos patológicos relevantes..." required></textarea>
                    </div>
                </div>

                <div class="modal-footer border-0 p-3 bg-light" style="border-bottom-left-radius: 20px; border-bottom-right-radius: 20px;">
                    <button type="button" class="btn btn-light rounded-pill px-4 fw-bold border" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">
                        <i class="bi bi-upload me-2"></i>Comenzar Carga
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal de Adjuntar Estudio Directo a una Consulta Específica -->
<div class="modal fade" id="directAttachModal" tabindex="-1" aria-labelledby="directAttachModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            <div class="modal-header bg-success text-white border-0 py-3" style="border-top-left-radius: 20px; border-top-right-radius: 20px; background: linear-gradient(135deg, #10b981, #059669) !important;">
                <h5 class="modal-title fw-bold" id="directAttachModalLabel">
                    <i class="bi bi-paperclip me-2"></i>Adjuntar Estudios a esta Visita
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="directAttachForm" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-4 text-center">
                        <div class="p-3 bg-light rounded-4 border d-inline-block mb-3">
                            <i class="bi bi-file-earmark-arrow-up fs-1 text-success"></i>
                        </div>
                        <p class="small text-muted mb-0">Suba los archivos del estudio (radiografías, análisis de sangre, etc.) solicitados en esta evolución.</p>
                        <div class="mt-2 bg-light p-2 rounded-3 border">
                            <span class="x-small text-secondary d-block">Visita Seleccionada:</span>
                            <strong id="directAttachVisitName" class="text-dark small">-</strong>
                        </div>
                    </div>

                    <div class="mb-0">
                        <label class="form-label text-muted small fw-bold text-uppercase" style="letter-spacing: 0.5px; font-size: 0.75rem;"><i class="bi bi-paperclip me-1 text-success"></i> Seleccionar Archivos</label>
                        <input type="file" name="attachments[]" class="form-control form-control-premium" multiple required>
                        <div class="form-text x-small text-muted mt-1">Soporta múltiples archivos como PDFs o imágenes. Se guardarán en Bunny.net.</div>
                    </div>
                </div>

                <div class="modal-footer border-0 p-3 bg-light" style="border-bottom-left-radius: 20px; border-bottom-right-radius: 20px;">
                    <button type="button" class="btn btn-light rounded-pill px-4 fw-bold border" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-success rounded-pill px-4 fw-bold shadow-sm" style="background: linear-gradient(135deg, #10b981, #059669); border: none;">
                        <i class="bi bi-upload me-2"></i>Subir Archivos
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Generar JSON al enviar constantes rápidas
    document.getElementById('formQuickVitals').addEventListener('submit', function(e) {
        const vitals = {
            sys: document.getElementById('quick_sys').value,
            dia: document.getElementById('quick_dia').value,
            glucose: document.getElementById('quick_glucose').value,
            heart: document.getElementById('quick_heart').value,
            weight: document.getElementById('quick_weight').value
        };

        const specializedData = {
            vitals: vitals,
            medications: [],
            labs: {}
        };

        document.getElementById('quick_specialized_data').value = JSON.stringify(specializedData);
    });

    // -------------------------------------------------------------
    // GESTIÓN DEL GRÁFICO EVOLUTIVO DE CONSTANTES (CHART.JS)
    // -------------------------------------------------------------
    
    // Parsear datos de evoluciones históricas desde Laravel a Javascript
    const historicalData = [];
    
    @foreach($records->reverse() as $rec)
        @php
            $specData = $rec->specialized_data ?? [];
            if (is_string($specData)) {
                $specData = json_decode($specData, true) ?? [];
            }
            if (!is_array($specData)) {
                $specData = [];
            }
            $vitals = (isset($specData['vitals']) && is_array($specData['vitals'])) ? $specData['vitals'] : [];
        @endphp
        
        @if(!empty($vitals['sys']) || !empty($vitals['dia']) || !empty($vitals['glucose']) || !empty($vitals['weight']))
            historicalData.push({
                date: "{{ $rec->created_at->format('d/m/Y') }}",
                sys: parseFloat("{{ $vitals['sys'] ?? 0 }}") || null,
                dia: parseFloat("{{ $vitals['dia'] ?? 0 }}") || null,
                glucose: parseFloat("{{ $vitals['glucose'] ?? 0 }}") || null,
                weight: parseFloat("{{ $vitals['weight'] ?? 0 }}") || null
            });
        @endif
    @endforeach

    const labels = historicalData.map(d => d.date);
    let chartInstance = null;

    function renderChart(type = 'all') {
        const ctx = document.getElementById('evolutionChart').getContext('2d');
        
        if (chartInstance) {
            chartInstance.destroy();
        }

        const datasets = [];

        if (type === 'all' || type === 'bp') {
            datasets.push({
                label: 'Tensión Sistólica (mmHg)',
                data: historicalData.map(d => d.sys),
                borderColor: '#ef4444',
                backgroundColor: 'rgba(239, 68, 68, 0.1)',
                tension: 0.4,
                borderWidth: 3,
                pointRadius: 5,
                fill: true
            }, {
                label: 'Tensión Diastólica (mmHg)',
                data: historicalData.map(d => d.dia),
                borderColor: '#3b82f6',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                tension: 0.4,
                borderWidth: 3,
                pointRadius: 5,
                fill: true
            });
        }

        if (type === 'all' || type === 'glucose') {
            datasets.push({
                label: 'Glucemia (mg/dL)',
                data: historicalData.map(d => d.glucose),
                borderColor: '#f59e0b',
                backgroundColor: 'rgba(245, 158, 11, 0.1)',
                tension: 0.4,
                borderWidth: 3,
                pointRadius: 5,
                fill: true
            });
        }

        if (type === 'all' || type === 'weight') {
            datasets.push({
                label: 'Peso (kg)',
                data: historicalData.map(d => d.weight),
                borderColor: '#10b981',
                backgroundColor: 'rgba(16, 185, 129, 0.1)',
                tension: 0.4,
                borderWidth: 3,
                pointRadius: 5,
                fill: true
            });
        }

        chartInstance = new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: datasets
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            font: {
                                size: 11,
                                weight: 'bold'
                            }
                        }
                    },
                    tooltip: {
                        padding: 12,
                        cornerRadius: 10,
                        backgroundColor: '#1e293b'
                    }
                },
                scales: {
                    y: {
                        grid: {
                            color: 'rgba(0,0,0,0.03)'
                        },
                        ticks: {
                            font: { size: 10 }
                        }
                    },
                    x: {
                        grid: {
                            color: 'rgba(0,0,0,0.03)'
                        },
                        ticks: {
                            font: { size: 10 }
                        }
                    }
                }
            }
        });
    }

    function updateChartType() {
        const value = document.getElementById('chartSelector').value;
        renderChart(value);
    }

    // Inicializar gráfico clínico (solo si el canvas existe en pantalla, p.ej. oculto para Odontólogos)
    document.addEventListener('DOMContentLoaded', function() {
        const evolutionCanvas = document.getElementById('evolutionChart');
        if (evolutionCanvas) {
            if (historicalData.length > 0) {
                renderChart('all');
            } else {
                // Reemplazar el canvas vacío por un aviso HTML centrado con contraste nítido en claro y oscuro
                const container = evolutionCanvas.parentElement;
                if (container) {
                    container.innerHTML = '<div class="d-flex flex-column align-items-center justify-content-center h-100 text-center py-5 text-muted"><i class="bi bi-activity fs-2 mb-2 opacity-50"></i><div class="fw-semibold">Aún no hay mediciones de signos vitales cargadas para trazar la curva evolutiva.</div></div>';
                }
            }
        }

        // Filtrado Reactivo de Especialidades
        document.querySelectorAll('.specialty-filter-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                // Actualizar clases activas de los botones de filtro
                document.querySelectorAll('.specialty-filter-btn').forEach(b => {
                    b.classList.remove('btn-primary');
                    b.classList.add('btn-outline-secondary');
                });
                this.classList.add('btn-primary');
                this.classList.remove('btn-outline-secondary');

                const filterValue = this.getAttribute('data-filter');
                
                // Filtrar las tarjetas de evolución
                let countVisible = 0;
                document.querySelectorAll('.medical-record-card').forEach(card => {
                    const cardSpecialty = card.getAttribute('data-specialty');
                    if (filterValue === 'all' || cardSpecialty === filterValue) {
                        card.style.display = 'block';
                        countVisible++;
                    } else {
                        card.style.display = 'none';
                    }
                });

                // Si no hay registros visibles, mostrar un mensaje de estado vacío
                const emptyState = document.getElementById('filterEmptyState');
                if (countVisible === 0) {
                    if (!emptyState) {
                        const container = document.getElementById('accordionHistory');
                        const div = document.createElement('div');
                        div.id = 'filterEmptyState';
                        div.className = 'text-center py-5 glass-card bg-white border rounded-4';
                        div.innerHTML = `
                            <i class="bi bi-folder-x fs-1 text-muted opacity-25 d-block mb-3"></i>
                            <h5 class="text-muted fw-bold">Sin evoluciones para esta especialidad</h5>
                            <p class="text-muted small mb-0">No se encontraron atenciones registradas bajo la especialidad elegida.</p>
                        `;
                        container.appendChild(div);
                    } else {
                        emptyState.style.display = 'block';
                    }
                } else {
                    if (emptyState) {
                        emptyState.style.display = 'none';
                    }
                }
            });
        });
    });

    function copyToClipboardInHistory(text, btn) {
        navigator.clipboard.writeText(text).then(() => {
            const icon = btn.querySelector('i');
            icon.classList.replace('bi-clipboard', 'bi-check-lg');
            icon.classList.add('text-success');
            setTimeout(() => {
                icon.classList.replace('bi-check-lg', 'bi-clipboard');
                icon.classList.remove('text-success');
            }, 2000);
        });
    }

    function openDirectAttachModal(recordId, name, actionUrl) {
        document.getElementById('directAttachVisitName').innerText = name;
        document.getElementById('directAttachForm').setAttribute('action', actionUrl);
        const modal = new bootstrap.Modal(document.getElementById('directAttachModal'));
        modal.show();
    }
</script>
@endpush
