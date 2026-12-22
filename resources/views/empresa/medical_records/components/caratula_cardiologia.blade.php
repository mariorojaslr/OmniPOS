{{--
    COMPONENTE VISUAL ESPECIALIZADO: CARÁTULA CARDIOLÓGICA INTEGRAL (GAUGE FEVI + TRAZADO ECG + RIESGO CV)
    Muestra a primer golpe de vista los parámetros críticos para el Cardiólogo:
    FEVI (%), Riesgo Cardiovascular, Clase NYHA, Ritmo ECG/QTc, Presión Arterial, Frecuencia Cardíaca y Síntomas Cardinales.
--}}
@php
    $cardio = is_array($cardio ?? null) ? $cardio : [];
    $vitals = is_array($vitals ?? null) ? $vitals : [];
    $fechaCardio = $fechaCardio ?? null;
    $doctorCardio = $doctorCardio ?? null;
    $feviNum = isset($cardio['fevi']) && $cardio['fevi'] !== '' ? (int) $cardio['fevi'] : null;

    // Color de semaforización clínica para FEVI (Fracción de Eyección Ventricular Izquierda)
    $feviColor = '#64748b';
    $feviEstado = 'Sin registro';
    $feviPct = 0;
    if ($feviNum !== null) {
        $feviPct = max(0, min(100, $feviNum));
        if ($feviNum >= 55) {
            $feviColor = '#22c55e';
            $feviEstado = 'Conservada (Normal)';
        } elseif ($feviNum >= 41) {
            $feviColor = '#f59e0b';
            $feviEstado = 'Levemente Reducida';
        } else {
            $feviColor = '#ef4444';
            $feviEstado = 'Reducida (Alerta)';
        }
    }
    $dashTotal = 188.5; // Semicírculo r=60
    $dashFilled = $dashTotal * ($feviPct / 100);
@endphp

<style>
    .cardio-hero-card {
        background: #ffffff;
        border: 1.5px solid #cbd5e1;
        border-left: 5px solid #ef4444 !important;
        border-radius: 20px;
        padding: 22px;
        box-shadow: 0 10px 26px rgba(15, 23, 42, 0.08);
    }
    body.dark-mode .cardio-hero-card {
        background: linear-gradient(145deg, #111827 0%, #1a1025 100%) !important;
        border-color: rgba(248, 113, 113, 0.35) !important;
        border-left: 5px solid #f87171 !important;
        color: #ffffff !important;
    }
    .cardio-kpi-tile {
        background: #f8fafc;
        border: 1px solid #cbd5e1;
        border-radius: 14px;
        padding: 12px 14px;
        height: 100%;
    }
    body.dark-mode .cardio-kpi-tile {
        background: #0f172a !important;
        border-color: rgba(148, 163, 184, 0.25) !important;
    }
    .ecg-strip-box {
        background: #06131c;
        border: 1px solid rgba(34, 211, 238, 0.35);
        border-radius: 14px;
        padding: 10px 14px;
        position: relative;
        overflow: hidden;
    }
</style>

<div class="cardio-hero-card mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h5 class="fw-bold text-dark mb-0 d-flex align-items-center gap-2">
                <span class="fs-4">🫀</span> Carátula Cardiológica Integral del Paciente
            </h5>
            <p class="x-small text-muted mb-0">
                @if($fechaCardio)
                    Última evaluación cardiológica: <strong>{{ $fechaCardio }}</strong> · {{ $doctorCardio ?? 'Cardiología' }}
                @else
                    Aún sin evaluación cardiológica específica registrada. Cargala en Nueva Consulta Cardiológica.
                @endif
            </p>
        </div>
        <div class="d-flex flex-wrap align-items-center gap-2">
            @if(!empty($saveUrl))
                <button type="button" id="cardio_quick_save_btn"
                        class="btn btn-sm btn-success rounded-pill px-3 fw-bold shadow-sm"
                        onclick="window.guardarCardioDirecto('{{ $saveUrl }}')">
                    💾 Guardar Cambios
                </button>
            @endif
            @if(!empty($createUrl))
                <a href="{{ $createUrl }}" class="btn btn-sm btn-outline-danger rounded-pill px-3 fw-bold">
                    <i class="bi bi-heart-pulse me-1"></i> Consulta Completa
                </a>
            @endif
        </div>
    </div>

    @if(!empty($saveUrl))
        <div class="rounded-3 px-3 py-2 mb-3 d-flex justify-content-between align-items-center flex-wrap gap-2 small fw-bold"
             style="background: rgba(14, 165, 233, 0.10); border: 1px solid rgba(14, 165, 233, 0.28);">
            <span class="text-info">🎯 Podés actualizar Presión Arterial, FC, FEVI, Riesgo CV, NYHA o ECG aquí mismo y tocar <strong>💾 Guardar Cambios</strong></span>
            <span id="cardio_quick_save_status"></span>
        </div>
    @endif

    <div class="row g-3 align-items-stretch">
        {{-- GAUGE VISUAL DE FEVI (%) + MONITOR ECG --}}
        <div class="col-md-5">
            <div class="cardio-kpi-tile d-flex flex-column justify-content-between">
                <div class="text-center">
                    <div class="x-small fw-bold text-uppercase text-muted mb-1">Fracción de Eyección (FEVI)</div>
                    <svg viewBox="0 0 160 95" style="max-width: 190px; width: 100%;">
                        <path d="M 20 80 A 60 60 0 0 1 140 80" fill="none" stroke="#334155" stroke-width="14" stroke-linecap="round" opacity="0.25"/>
                        <path d="M 20 80 A 60 60 0 0 1 140 80" fill="none" stroke="{{ $feviColor }}" stroke-width="14" stroke-linecap="round"
                              stroke-dasharray="{{ number_format($dashFilled, 1, '.', '') }} {{ $dashTotal }}"/>
                        <text x="80" y="66" text-anchor="middle" font-size="24" font-weight="800" fill="{{ $feviColor }}">
                            {{ $feviNum !== null ? $feviNum . '%' : '--' }}
                        </text>
                        <text x="80" y="84" text-anchor="middle" font-size="9.5" font-weight="700" fill="#94a3b8">
                            {{ $feviEstado }}
                        </text>
                    </svg>
                </div>

                {{-- Banda visual estilo monitor ECG con ritmo actual --}}
                <div class="ecg-strip-box mt-2">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="x-small fw-bold" style="color: #4ade80;">ECG · {{ $cardio['ecg_ritmo'] ?? 'Sin ritmo registrado' }}</span>
                        <span class="x-small font-monospace" style="color: #7dd3fc;">{{ $cardio['ecg_qtc'] ?? 'PR/QTc --' }}</span>
                    </div>
                    <svg viewBox="0 0 260 36" style="width: 100%; height: 34px;">
                        <polyline fill="none" stroke="#22c55e" stroke-width="2" stroke-linejoin="round"
                            points="0,20 28,20 35,14 42,20 52,20 56,26 62,4 68,30 74,20 88,20 96,12 106,20 140,20 147,14 154,20 164,20 168,26 174,4 180,30 186,20 200,20 208,12 218,20 260,20"/>
                    </svg>
                </div>
            </div>
        </div>

        {{-- TARJETAS DE PARÁMETROS CRÍTICOS CARDIOVASCULARES --}}
        <div class="col-md-7">
            <div class="row g-2 h-100">
                <div class="col-6">
                    <div class="cardio-kpi-tile">
                        <div class="x-small text-muted fw-bold">Presión Arterial</div>
                        <div class="fs-4 fw-extrabold text-primary">
                            {{ (!empty($vitals['sys']) || !empty($vitals['dia'])) ? (($vitals['sys'] ?? '--') . '/' . ($vitals['dia'] ?? '--')) : '--/--' }}
                        </div>
                        <div class="x-small text-muted">mmHg (Ref: 120/80)</div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="cardio-kpi-tile">
                        <div class="x-small text-muted fw-bold">Frecuencia Cardíaca</div>
                        <div class="fs-4 fw-extrabold text-danger">
                            {{ !empty($vitals['heart']) ? $vitals['heart'] . ' lpm' : '--' }}
                        </div>
                        <div class="x-small text-muted">Ref: 60 – 100 lpm</div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="cardio-kpi-tile">
                        <div class="x-small text-muted fw-bold">Riesgo Cardiovascular</div>
                        <div class="mt-1">
                            <span class="badge bg-danger-subtle text-danger rounded-pill px-3 py-1 fw-bold">
                                {{ $cardio['riesgo_cardiovascular'] ?? 'No clasificado' }}
                            </span>
                        </div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="cardio-kpi-tile">
                        <div class="x-small text-muted fw-bold">Clase Funcional NYHA</div>
                        <div class="fw-bold text-dark mt-1 small">
                            {{ $cardio['nyha'] ?? 'No registrada' }}
                        </div>
                    </div>
                </div>
                @if(!empty($cardio['sintomas']) && is_array($cardio['sintomas']))
                    <div class="col-12">
                        <div class="cardio-kpi-tile py-2">
                            <div class="x-small text-muted fw-bold mb-1">Síntomas Cardinales Detectados:</div>
                            <div class="d-flex flex-wrap gap-1">
                                @foreach($cardio['sintomas'] as $sint)
                                    <span class="badge bg-warning-subtle text-warning rounded-pill px-2 py-1 x-small fw-bold">⚠️ {{ $sint }}</span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif
                @if(!empty($cardio['hallazgos']))
                    <div class="col-12">
                        <div class="cardio-kpi-tile py-2">
                            <div class="x-small text-muted fw-bold">Último Ecocardiograma / Holter / Ergometría:</div>
                            <div class="small text-dark">{{ $cardio['hallazgos'] }}</div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    @if(!empty($saveUrl))
        {{-- Carga rápida unificada de parámetros cardiológicos sin salir de la Historia Clínica --}}
        <div class="mt-3 pt-3 border-top">
            <div class="row g-2">
                <div class="col-6 col-md-2">
                    <label class="x-small fw-bold text-muted">Sistólica (mmHg)</label>
                    <input type="number" id="qc_sys" class="form-control form-control-sm" value="{{ $vitals['sys'] ?? '' }}" placeholder="120" oninput="window.marcarCardioPendiente()">
                </div>
                <div class="col-6 col-md-2">
                    <label class="x-small fw-bold text-muted">Diastólica (mmHg)</label>
                    <input type="number" id="qc_dia" class="form-control form-control-sm" value="{{ $vitals['dia'] ?? '' }}" placeholder="80" oninput="window.marcarCardioPendiente()">
                </div>
                <div class="col-6 col-md-2">
                    <label class="x-small fw-bold text-muted">FC (lpm)</label>
                    <input type="number" id="qc_heart" class="form-control form-control-sm" value="{{ $vitals['heart'] ?? '' }}" placeholder="72" oninput="window.marcarCardioPendiente()">
                </div>
                <div class="col-6 col-md-2">
                    <label class="x-small fw-bold text-muted">FEVI (%)</label>
                    <input type="number" id="qc_fevi" class="form-control form-control-sm" value="{{ $cardio['fevi'] ?? '' }}" placeholder="60" oninput="window.marcarCardioPendiente()">
                </div>
                <div class="col-6 col-md-2">
                    <label class="x-small fw-bold text-muted">Riesgo CV</label>
                    <select id="qc_riesgo" class="form-select form-select-sm" onchange="window.marcarCardioPendiente()">
                        <option value="">--</option>
                        @foreach(['Bajo', 'Moderado', 'Alto', 'Muy Alto'] as $opR)
                            <option value="{{ $opR }}" {{ ($cardio['riesgo_cardiovascular'] ?? '') === $opR ? 'selected' : '' }}>{{ $opR }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-2">
                    <label class="x-small fw-bold text-muted">Ritmo ECG</label>
                    <select id="qc_ecg" class="form-select form-select-sm" onchange="window.marcarCardioPendiente()">
                        <option value="">--</option>
                        @foreach(['Sinusal regular', 'Fibrilación Auricular (FA)', 'Flutter Auricular', 'Ritmo de Marcapasos', 'Taquicardia Supraventricular', 'Extrasístoles frecuentes'] as $opE)
                            <option value="{{ $opE }}" {{ ($cardio['ecg_ritmo'] ?? '') === $opE ? 'selected' : '' }}>{{ $opE }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
        <script>
            window.marcarCardioPendiente = function () {
                const st = document.getElementById('cardio_quick_save_status');
                if (st) st.innerHTML = '<span style="color:#f59e0b;">● Cambios sin guardar</span>';
            };
            window.guardarCardioDirecto = function (url) {
                const btn = document.getElementById('cardio_quick_save_btn');
                const st = document.getElementById('cardio_quick_save_status');
                if (btn) { btn.disabled = true; btn.innerText = 'Guardando...'; }
                fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        tipo: 'cardiologia',
                        vitals: {
                            sys: document.getElementById('qc_sys')?.value || '',
                            dia: document.getElementById('qc_dia')?.value || '',
                            heart: document.getElementById('qc_heart')?.value || ''
                        },
                        cardio: {
                            fevi: document.getElementById('qc_fevi')?.value || '',
                            riesgo_cardiovascular: document.getElementById('qc_riesgo')?.value || '',
                            ecg_ritmo: document.getElementById('qc_ecg')?.value || ''
                        }
                    })
                })
                .then(r => r.json())
                .then(d => {
                    if (d.success) {
                        if (st) st.innerHTML = '<span style="color:#22c55e;">✅ Guardado — Actualizando vista...</span>';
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
</div>
