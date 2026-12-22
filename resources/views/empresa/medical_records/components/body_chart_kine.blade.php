{{--
    COMPONENTE INTERACTIVO: MAPA CORPORAL DE KINESIOLOGÍA Y REHABILITACIÓN (BODY CHART SVG)
    Equivalente al Odontograma FDI para Kinesiólogos y Fisioterapeutas.
    Permite marcar zonas anatómicas (Frente y Dorso) por tipo de hallazgo (Dolor, Contractura, ROM limitado, Edema, En recuperación).
    Soporta modo interactivo (readonly = false) y modo consolidado de lectura (readonly = true), en Modo Claro y Modo Oscuro.
--}}
@php
    $readonly = $readonly ?? false;
    $containerId = $containerId ?? 'body_chart_kine_' . uniqid();
    $initialData = is_array($initialData ?? null) ? $initialData : [];

    // Catálogo anatómico estándar para mapa corporal kinésico (Frente y Dorso)
    $zonasFrente = [
        ['id' => 'cervical_ant', 'label' => 'Cuello / Cervical Ant.', 'cx' => 90, 'cy' => 54, 'r' => 11],
        ['id' => 'hombro_der',   'label' => 'Hombro Derecho',        'cx' => 54, 'cy' => 82, 'r' => 12],
        ['id' => 'hombro_izq',   'label' => 'Hombro Izquierdo',      'cx' => 126, 'cy' => 82, 'r' => 12],
        ['id' => 'torax',        'label' => 'Tórax / Pectoral',      'cx' => 90, 'cy' => 104, 'r' => 15],
        ['id' => 'codo_der',     'label' => 'Codo Derecho',          'cx' => 42, 'cy' => 136, 'r' => 10],
        ['id' => 'codo_izq',     'label' => 'Codo Izquierdo',        'cx' => 138, 'cy' => 136, 'r' => 10],
        ['id' => 'abdomen',      'label' => 'Abdomen / Core',        'cx' => 90, 'cy' => 144, 'r' => 14],
        ['id' => 'muneca_der',   'label' => 'Muñeca / Mano Der.',    'cx' => 30, 'cy' => 182, 'r' => 10],
        ['id' => 'muneca_izq',   'label' => 'Muñeca / Mano Izq.',    'cx' => 150, 'cy' => 182, 'r' => 10],
        ['id' => 'cadera_der',   'label' => 'Cadera / Ingle Der.',   'cx' => 70, 'cy' => 184, 'r' => 12],
        ['id' => 'cadera_izq',   'label' => 'Cadera / Ingle Izq.',   'cx' => 110, 'cy' => 184, 'r' => 12],
        ['id' => 'muslo_der',    'label' => 'Cuádriceps Derecho',    'cx' => 70, 'cy' => 222, 'r' => 12],
        ['id' => 'muslo_izq',    'label' => 'Cuádriceps Izquierdo',  'cx' => 110, 'cy' => 222, 'r' => 12],
        ['id' => 'rodilla_der',  'label' => 'Rodilla Derecha',       'cx' => 70, 'cy' => 262, 'r' => 12],
        ['id' => 'rodilla_izq',  'label' => 'Rodilla Izquierda',     'cx' => 110, 'cy' => 262, 'r' => 12],
        ['id' => 'tobillo_der',  'label' => 'Tobillo / Pie Der.',    'cx' => 70, 'cy' => 324, 'r' => 11],
        ['id' => 'tobillo_izq',  'label' => 'Tobillo / Pie Izq.',    'cx' => 110, 'cy' => 324, 'r' => 11],
    ];

    $zonasDorso = [
        ['id' => 'cervical_post', 'label' => 'Columna Cervical',     'cx' => 90, 'cy' => 54, 'r' => 12],
        ['id' => 'trapecio_izq',  'label' => 'Trapecio / Escáp. Izq','cx' => 60, 'cy' => 86, 'r' => 12],
        ['id' => 'trapecio_der',  'label' => 'Trapecio / Escáp. Der','cx' => 120, 'cy' => 86, 'r' => 12],
        ['id' => 'dorsal',        'label' => 'Columna Dorsal',       'cx' => 90, 'cy' => 112, 'r' => 14],
        ['id' => 'lumbar',        'label' => 'Columna Lumbar',       'cx' => 90, 'cy' => 152, 'r' => 15],
        ['id' => 'sacro_gluteo',  'label' => 'Sacro / Glúteo',       'cx' => 90, 'cy' => 188, 'r' => 14],
        ['id' => 'isquio_izq',    'label' => 'Isquiotibial Izq.',    'cx' => 70, 'cy' => 228, 'r' => 12],
        ['id' => 'isquio_der',    'label' => 'Isquiotibial Der.',    'cx' => 110, 'cy' => 228, 'r' => 12],
        ['id' => 'gemelo_izq',    'label' => 'Gemelo / Aquiles Izq.','cx' => 70, 'cy' => 290, 'r' => 12],
        ['id' => 'gemelo_der',    'label' => 'Gemelo / Aquiles Der.','cx' => 110, 'cy' => 290, 'r' => 12],
    ];
@endphp

<style>
    .kine-chart-wrapper {
        background: #f8fafc;
        border: 1.5px solid #cbd5e1;
        border-radius: 18px;
        padding: 18px;
    }
    body.dark-mode .kine-chart-wrapper {
        background: linear-gradient(145deg, #0b1222 0%, #101d35 100%) !important;
        border-color: rgba(56, 189, 248, 0.35) !important;
        color: #ffffff !important;
    }
    .kine-svg-panel {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 14px;
        padding: 12px;
        text-align: center;
    }
    body.dark-mode .kine-svg-panel {
        background: #0d1629 !important;
        border-color: rgba(125, 211, 252, 0.25) !important;
    }
    .kine-silhouette {
        fill: #e2e8f0;
        stroke: #64748b;
        stroke-width: 2;
    }
    body.dark-mode .kine-silhouette {
        fill: #1e293b;
        stroke: #94a3b8;
    }
    .kine-hotspot {
        cursor: {{ $readonly ? 'default' : 'pointer' }};
        transition: all 0.18s ease;
        stroke: #334155;
        stroke-width: 2;
        fill: rgba(148, 163, 184, 0.32);
    }
    body.dark-mode .kine-hotspot {
        stroke: #cbd5e1;
        fill: rgba(148, 163, 184, 0.28);
    }
    .kine-hotspot:hover {
        stroke: #0284c7;
        stroke-width: 3;
        filter: drop-shadow(0 0 5px rgba(56, 189, 248, 0.65));
    }
    .kine-tool-btn.active {
        transform: scale(1.04);
        box-shadow: 0 0 0 2px #ffffff, 0 0 0 4px #0284c7;
    }
</style>

<div class="kine-chart-wrapper" id="{{ $containerId }}">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h6 class="fw-bold mb-0 text-dark d-flex align-items-center gap-2">
                <span>🏃</span> Mapa Corporal Kinésico (Body Chart Frente y Dorso)
            </h6>
            <small class="text-muted">
                {{ $readonly ? 'Zonas anatómicas acumuladas con hallazgos kinésicos registrados.' : 'Seleccioná un tipo de hallazgo y tocá las zonas del cuerpo del paciente para marcarlas.' }}
            </small>
        </div>
        @if(!$readonly)
            <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3 fw-bold" onclick="window.kineChartClear('{{ $containerId }}')">
                <i class="bi bi-eraser me-1"></i> Limpiar Mapa
            </button>
        @endif
    </div>

    @if(!$readonly)
        {{-- Selector de herramientas kinésicas --}}
        <div class="d-flex flex-wrap gap-2 mb-3" data-kine-tools="{{ $containerId }}">
            <button type="button" class="btn btn-sm rounded-pill fw-bold kine-tool-btn active" data-tool="dolor"
                    style="background:#ef4444; color:#ffffff;" onclick="window.kineSelectTool('{{ $containerId }}', 'dolor', this)">
                🔴 Dolor / Punto Gatillo
            </button>
            <button type="button" class="btn btn-sm rounded-pill fw-bold kine-tool-btn" data-tool="contractura"
                    style="background:#f97316; color:#ffffff;" onclick="window.kineSelectTool('{{ $containerId }}', 'contractura', this)">
                🟠 Contractura
            </button>
            <button type="button" class="btn btn-sm rounded-pill fw-bold kine-tool-btn" data-tool="rom"
                    style="background:#0ea5e9; color:#ffffff;" onclick="window.kineSelectTool('{{ $containerId }}', 'rom', this)">
                🔵 Limitación ROM
            </button>
            <button type="button" class="btn btn-sm rounded-pill fw-bold kine-tool-btn" data-tool="edema"
                    style="background:#a855f7; color:#ffffff;" onclick="window.kineSelectTool('{{ $containerId }}', 'edema', this)">
                🟣 Edema / Inflamación
            </button>
            <button type="button" class="btn btn-sm rounded-pill fw-bold kine-tool-btn" data-tool="recuperacion"
                    style="background:#22c55e; color:#0f172a;" onclick="window.kineSelectTool('{{ $containerId }}', 'recuperacion', this)">
                🟢 En Recuperación
            </button>
            <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill fw-bold kine-tool-btn" data-tool="borrar"
                    onclick="window.kineSelectTool('{{ $containerId }}', 'borrar', this)">
                ⬜ Borrar Zona
            </button>
        </div>
    @endif

    <div class="row g-3 align-items-stretch">
        {{-- VISTA ANTERIOR (FRENTE) --}}
        <div class="col-md-4 col-sm-6">
            <div class="kine-svg-panel h-100">
                <div class="x-small fw-bold text-uppercase text-primary mb-2">Vista Anterior (Frente)</div>
                <svg viewBox="0 0 180 355" style="max-height: 295px; width: 100%;" aria-label="Mapa corporal anterior">
                    {{-- Silueta anatómica esquemática anterior --}}
                    <circle cx="90" cy="24" r="18" class="kine-silhouette"/>
                    <rect x="82" y="42" width="16" height="18" rx="6" class="kine-silhouette"/>
                    <path d="M52,68 Q90,58 128,68 L138,108 L156,184 L144,190 L126,118 L120,174 L122,265 L120,336 L102,336 L98,256 L92,198 L88,198 L82,256 L78,336 L60,336 L58,265 L60,174 L54,118 L36,190 L24,184 L42,108 Z" class="kine-silhouette"/>
                    @foreach($zonasFrente as $z)
                        <circle cx="{{ $z['cx'] }}" cy="{{ $z['cy'] }}" r="{{ $z['r'] }}"
                                class="kine-hotspot"
                                data-zone="{{ $z['id'] }}"
                                data-label="{{ $z['label'] }}"
                                @if(!$readonly) onclick="window.kineToggleZone('{{ $containerId }}', '{{ $z['id'] }}', '{{ $z['label'] }}')" @endif>
                            <title>{{ $z['label'] }}</title>
                        </circle>
                    @endforeach
                </svg>
            </div>
        </div>

        {{-- VISTA POSTERIOR (DORSO) --}}
        <div class="col-md-4 col-sm-6">
            <div class="kine-svg-panel h-100">
                <div class="x-small fw-bold text-uppercase text-info mb-2">Vista Posterior (Dorso)</div>
                <svg viewBox="0 0 180 355" style="max-height: 295px; width: 100%;" aria-label="Mapa corporal posterior">
                    {{-- Silueta anatómica esquemática posterior con línea espinal --}}
                    <circle cx="90" cy="24" r="18" class="kine-silhouette"/>
                    <rect x="82" y="42" width="16" height="18" rx="6" class="kine-silhouette"/>
                    <path d="M52,68 Q90,58 128,68 L138,108 L156,184 L144,190 L126,118 L120,174 L122,265 L120,336 L102,336 L98,256 L92,198 L88,198 L82,256 L78,336 L60,336 L58,265 L60,174 L54,118 L36,190 L24,184 L42,108 Z" class="kine-silhouette"/>
                    <line x1="90" y1="54" x2="90" y2="188" stroke="#94a3b8" stroke-width="2" stroke-dasharray="4 3"/>
                    @foreach($zonasDorso as $z)
                        <circle cx="{{ $z['cx'] }}" cy="{{ $z['cy'] }}" r="{{ $z['r'] }}"
                                class="kine-hotspot"
                                data-zone="{{ $z['id'] }}"
                                data-label="{{ $z['label'] }}"
                                @if(!$readonly) onclick="window.kineToggleZone('{{ $containerId }}', '{{ $z['id'] }}', '{{ $z['label'] }}')" @endif>
                            <title>{{ $z['label'] }}</title>
                        </circle>
                    @endforeach
                </svg>
            </div>
        </div>

        {{-- RESUMEN DE ZONAS MARCADAS Y LEYENDA --}}
        <div class="col-md-4 col-12">
            <div class="kine-svg-panel h-100 text-start d-flex flex-column justify-content-between">
                <div>
                    <div class="x-small fw-bold text-uppercase text-muted mb-2">Hallazgos Marcados en Mapa</div>
                    <div class="d-flex flex-wrap gap-1 mb-3" id="{{ $containerId }}_summary">
                        <span class="x-small text-muted fst-italic">Sin zonas marcadas todavía.</span>
                    </div>
                </div>
                <div class="pt-2 border-top small">
                    <div class="x-small fw-bold text-muted mb-1">Convención Kinésica:</div>
                    <div class="d-flex flex-wrap gap-2 x-small">
                        <span>🔴 Dolor</span>
                        <span>🟠 Contractura</span>
                        <span>🔵 ROM</span>
                        <span>🟣 Edema</span>
                        <span>🟢 Recuperación</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if(!$readonly)
        <input type="hidden" name="kine_body_chart_data" id="{{ $containerId }}_input" value='@json($initialData)'>
    @endif
</div>

<script>
(function () {
    // Registro global por contenedor para soportar múltiples mapas (editable y consolidado)
    window.kineChartRegistry = window.kineChartRegistry || {};
    const COLORES_KINE = {
        dolor:        { fill: '#ef4444', stroke: '#991b1b', label: 'Dolor / P. Gatillo', icon: '🔴' },
        contractura:  { fill: '#f97316', stroke: '#9a3412', label: 'Contractura',        icon: '🟠' },
        rom:          { fill: '#0ea5e9', stroke: '#075985', label: 'Limitación ROM',     icon: '🔵' },
        edema:        { fill: '#a855f7', stroke: '#6b21a8', label: 'Edema / Inflam.',    icon: '🟣' },
        recuperacion: { fill: '#22c55e', stroke: '#166534', label: 'En Recuperación',    icon: '🟢' }
    };

    window.kineSelectTool = function (cid, tool, btn) {
        if (!window.kineChartRegistry[cid]) return;
        window.kineChartRegistry[cid].tool = tool;
        const wrap = document.querySelector(`[data-kine-tools="${cid}"]`);
        if (wrap) {
            wrap.querySelectorAll('.kine-tool-btn').forEach(b => b.classList.remove('active'));
        }
        if (btn) btn.classList.add('active');
    };

    window.kineRender = function (cid) {
        const reg = window.kineChartRegistry[cid];
        if (!reg) return;
        const root = document.getElementById(cid);
        if (!root) return;

        root.querySelectorAll('.kine-hotspot').forEach(el => {
            const z = el.getAttribute('data-zone');
            const entry = reg.data[z];
            if (entry && COLORES_KINE[entry.estado]) {
                el.style.fill = COLORES_KINE[entry.estado].fill;
                el.style.stroke = COLORES_KINE[entry.estado].stroke;
                el.style.fillOpacity = '0.88';
            } else {
                el.style.fill = '';
                el.style.stroke = '';
                el.style.fillOpacity = '';
            }
        });

        const summary = document.getElementById(cid + '_summary');
        const entries = Object.values(reg.data || {});
        if (summary) {
            if (!entries.length) {
                summary.innerHTML = '<span class="x-small text-muted fst-italic">Sin zonas marcadas todavía.</span>';
            } else {
                summary.innerHTML = entries.map(e => {
                    const meta = COLORES_KINE[e.estado] || { fill: '#64748b', icon: '•', label: e.estado };
                    return `<span class="badge rounded-pill px-2 py-1 fw-bold" style="background:${meta.fill}22; color:${meta.fill}; border:1px solid ${meta.fill}88; font-size:0.7rem;">${meta.icon} ${e.label}: ${meta.label}</span>`;
                }).join('');
            }
        }

        const input = document.getElementById(cid + '_input');
        if (input) input.value = JSON.stringify(reg.data);
    };

    window.kineToggleZone = function (cid, zoneId, label) {
        const reg = window.kineChartRegistry[cid];
        if (!reg) return;
        if (reg.tool === 'borrar' || (reg.data[zoneId] && reg.data[zoneId].estado === reg.tool)) {
            delete reg.data[zoneId];
        } else {
            reg.data[zoneId] = { zone: zoneId, label: label, estado: reg.tool };
        }
        window.kineRender(cid);
    };

    window.kineChartClear = function (cid) {
        if (!window.kineChartRegistry[cid]) return;
        window.kineChartRegistry[cid].data = {};
        window.kineRender(cid);
    };

    // Inicializar instancia actual con datos acumulados
    window.kineChartRegistry['{{ $containerId }}'] = {
        tool: 'dolor',
        data: @json($initialData)
    };
    window.kineRender('{{ $containerId }}');
})();
</script>
