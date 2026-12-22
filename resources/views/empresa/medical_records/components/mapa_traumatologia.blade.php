{{--
    COMPONENTE INTERACTIVO: MAPA OSTEOARTICULAR DE TRAUMATOLOGÍA Y ORTOPEDIA (SVG)
    Equivalente al Odontograma FDI para Traumatólogos y Ortopedistas.
    Permite marcar articulaciones y segmentos óseos con Fractura, Esguince/Desgarro, Luxación, Cirugía/Prótesis o Consolidado.
--}}
@php
    $readonly = $readonly ?? false;
    $containerId = $containerId ?? 'mapa_trauma_' . uniqid();
    $initialData = is_array($initialData ?? null) ? $initialData : [];

    $zonasOseas = [
        ['id' => 'columna_cervical', 'label' => 'Columna Cervical',     'cx' => 110, 'cy' => 54,  'r' => 11],
        ['id' => 'clavicula_der',    'label' => 'Clavícula / Hombro Der','cx' => 68,  'cy' => 78,  'r' => 12],
        ['id' => 'clavicula_izq',    'label' => 'Clavícula / Hombro Izq','cx' => 152, 'cy' => 78,  'r' => 12],
        ['id' => 'columna_dorsal',   'label' => 'Columna Dorsal',       'cx' => 110, 'cy' => 104, 'r' => 12],
        ['id' => 'codo_der',         'label' => 'Húmero / Codo Der.',   'cx' => 50,  'cy' => 136, 'r' => 11],
        ['id' => 'codo_izq',         'label' => 'Húmero / Codo Izq.',   'cx' => 170, 'cy' => 136, 'r' => 11],
        ['id' => 'columna_lumbar',   'label' => 'Columna Lumbar',       'cx' => 110, 'cy' => 148, 'r' => 13],
        ['id' => 'muneca_der',       'label' => 'Muñeca / Mano Der.',   'cx' => 36,  'cy' => 186, 'r' => 11],
        ['id' => 'muneca_izq',       'label' => 'Muñeca / Mano Izq.',   'cx' => 184, 'cy' => 186, 'r' => 11],
        ['id' => 'pelvis_cadera_der','label' => 'Pelvis / Cadera Der.', 'cx' => 84,  'cy' => 186, 'r' => 13],
        ['id' => 'pelvis_cadera_izq','label' => 'Pelvis / Cadera Izq.', 'cx' => 136, 'cy' => 186, 'r' => 13],
        ['id' => 'femur_der',        'label' => 'Fémur Derecho',        'cx' => 84,  'cy' => 228, 'r' => 11],
        ['id' => 'femur_izq',        'label' => 'Fémur Izquierdo',      'cx' => 136, 'cy' => 228, 'r' => 11],
        ['id' => 'rodilla_der',      'label' => 'Rodilla Derecha',      'cx' => 84,  'cy' => 266, 'r' => 13],
        ['id' => 'rodilla_izq',      'label' => 'Rodilla Izquierda',    'cx' => 136, 'cy' => 266, 'r' => 13],
        ['id' => 'tibia_der',        'label' => 'Tibia / Peroné Der.',  'cx' => 84,  'cy' => 302, 'r' => 10],
        ['id' => 'tibia_izq',        'label' => 'Tibia / Peroné Izq.',  'cx' => 136, 'cy' => 302, 'r' => 10],
        ['id' => 'tobillo_der',      'label' => 'Tobillo / Pie Der.',   'cx' => 84,  'cy' => 334, 'r' => 12],
        ['id' => 'tobillo_izq',      'label' => 'Tobillo / Pie Izq.',   'cx' => 136, 'cy' => 334, 'r' => 12],
    ];
@endphp

<style>
    .trauma-map-wrapper {
        background: #f8fafc;
        border: 1.5px solid #cbd5e1;
        border-radius: 18px;
        padding: 18px;
    }
    body.dark-mode .trauma-map-wrapper {
        background: linear-gradient(145deg, #0b1222 0%, #131c31 100%) !important;
        border-color: rgba(251, 191, 36, 0.35) !important;
        color: #ffffff !important;
    }
    .trauma-svg-panel {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 14px;
        padding: 12px;
    }
    body.dark-mode .trauma-svg-panel {
        background: #0d1629 !important;
        border-color: rgba(148, 163, 184, 0.25) !important;
    }
    .trauma-bone-line {
        stroke: #475569;
        stroke-width: 5;
        stroke-linecap: round;
        fill: none;
    }
    body.dark-mode .trauma-bone-line {
        stroke: #94a3b8;
    }
    .trauma-hotspot {
        cursor: {{ $readonly ? 'default' : 'pointer' }};
        transition: all 0.18s ease;
        stroke: #334155;
        stroke-width: 2.2;
        fill: rgba(226, 232, 240, 0.85);
    }
    body.dark-mode .trauma-hotspot {
        stroke: #e2e8f0;
        fill: rgba(30, 41, 59, 0.9);
    }
    .trauma-hotspot:hover {
        stroke: #f59e0b;
        stroke-width: 3;
        filter: drop-shadow(0 0 6px rgba(251, 191, 36, 0.7));
    }
    .trauma-tool-btn.active {
        transform: scale(1.04);
        box-shadow: 0 0 0 2px #ffffff, 0 0 0 4px #f59e0b;
    }
</style>

<div class="trauma-map-wrapper" id="{{ $containerId }}">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h6 class="fw-bold mb-0 text-dark d-flex align-items-center gap-2">
                <span>🦴</span> Mapa Osteoarticular / Esquelético de Traumatología
            </h6>
            <small class="text-muted">
                {{ $readonly ? 'Registro osteoarticular acumulado del paciente (fracturas, lesiones ligamentarias, prótesis y altas).' : 'Elegí el tipo de lesión y tocá la articulación o hueso correspondiente.' }}
            </small>
        </div>
        @if(!$readonly)
            <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3 fw-bold" onclick="window.traumaClear('{{ $containerId }}')">
                <i class="bi bi-eraser me-1"></i> Limpiar Mapa
            </button>
        @endif
    </div>

    @if(!$readonly)
        <div class="d-flex flex-wrap gap-2 mb-3" data-trauma-tools="{{ $containerId }}">
            <button type="button" class="btn btn-sm rounded-pill fw-bold trauma-tool-btn active" data-tool="fractura"
                    style="background:#ef4444; color:#ffffff;" onclick="window.traumaSelectTool('{{ $containerId }}', 'fractura', this)">
                🔴 Fractura
            </button>
            <button type="button" class="btn btn-sm rounded-pill fw-bold trauma-tool-btn" data-tool="esguince"
                    style="background:#f59e0b; color:#0f172a;" onclick="window.traumaSelectTool('{{ $containerId }}', 'esguince', this)">
                🟠 Esguince / Desgarro
            </button>
            <button type="button" class="btn btn-sm rounded-pill fw-bold trauma-tool-btn" data-tool="luxacion"
                    style="background:#a855f7; color:#ffffff;" onclick="window.traumaSelectTool('{{ $containerId }}', 'luxacion', this)">
                🟣 Luxación / Inestab.
            </button>
            <button type="button" class="btn btn-sm rounded-pill fw-bold trauma-tool-btn" data-tool="cirugia"
                    style="background:#0ea5e9; color:#ffffff;" onclick="window.traumaSelectTool('{{ $containerId }}', 'cirugia', this)">
                🔵 Prótesis / Cirugía
            </button>
            <button type="button" class="btn btn-sm rounded-pill fw-bold trauma-tool-btn" data-tool="consolidado"
                    style="background:#22c55e; color:#0f172a;" onclick="window.traumaSelectTool('{{ $containerId }}', 'consolidado', this)">
                🟢 Consolidado / Alta
            </button>
            <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill fw-bold trauma-tool-btn" data-tool="borrar"
                    onclick="window.traumaSelectTool('{{ $containerId }}', 'borrar', this)">
                ⬜ Borrar
            </button>
        </div>
    @endif

    <div class="row g-3 align-items-stretch">
        <div class="col-md-5 text-center">
            <div class="trauma-svg-panel h-100">
                <div class="x-small fw-bold text-uppercase text-warning mb-1">Esquema Esquelético (Der / Izq)</div>
                <svg viewBox="0 0 220 360" style="max-height: 300px; width: 100%;" aria-label="Mapa esquelético traumatológico">
                    {{-- Cráneo y esqueleto esquemático --}}
                    <circle cx="110" cy="24" r="16" class="trauma-bone-line"/>
                    {{-- Columna vertebral --}}
                    <line x1="110" y1="40" x2="110" y2="178" class="trauma-bone-line"/>
                    {{-- Clavículas y caja torácica --}}
                    <line x1="68" y1="78" x2="152" y2="78" class="trauma-bone-line"/>
                    <ellipse cx="110" cy="106" rx="28" ry="22" stroke="#64748b" stroke-width="2" stroke-dasharray="4 3" fill="none"/>
                    {{-- Brazos --}}
                    <line x1="68" y1="78" x2="50" y2="136" class="trauma-bone-line"/>
                    <line x1="50" y1="136" x2="36" y2="186" class="trauma-bone-line"/>
                    <line x1="152" y1="78" x2="170" y2="136" class="trauma-bone-line"/>
                    <line x1="170" y1="136" x2="184" y2="186" class="trauma-bone-line"/>
                    {{-- Pelvis --}}
                    <path d="M78,176 Q110,202 142,176" class="trauma-bone-line"/>
                    {{-- Piernas --}}
                    <line x1="84" y1="186" x2="84" y2="334" class="trauma-bone-line"/>
                    <line x1="136" y1="186" x2="136" y2="334" class="trauma-bone-line"/>
                    <text x="20" y="25" font-size="10" fill="#94a3b8" font-weight="bold">DER</text>
                    <text x="180" y="25" font-size="10" fill="#94a3b8" font-weight="bold">IZQ</text>

                    @foreach($zonasOseas as $z)
                        <circle cx="{{ $z['cx'] }}" cy="{{ $z['cy'] }}" r="{{ $z['r'] }}"
                                class="trauma-hotspot"
                                data-zone="{{ $z['id'] }}"
                                data-label="{{ $z['label'] }}"
                                @if(!$readonly) onclick="window.traumaToggleZone('{{ $containerId }}', '{{ $z['id'] }}', '{{ $z['label'] }}')" @endif>
                            <title>{{ $z['label'] }}</title>
                        </circle>
                    @endforeach
                </svg>
            </div>
        </div>
        <div class="col-md-7">
            <div class="trauma-svg-panel h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="x-small fw-bold text-uppercase text-muted mb-2">Lesiones / Antecedentes Osteoarticulares Marcados</div>
                    <div class="d-flex flex-wrap gap-2 mb-3" id="{{ $containerId }}_summary">
                        <span class="x-small text-muted fst-italic">Sin segmentos óseos marcados aún.</span>
                    </div>
                </div>
                <div class="pt-2 border-top small">
                    <div class="x-small fw-bold text-muted mb-1">Convención Traumatológica:</div>
                    <div class="d-flex flex-wrap gap-3 x-small">
                        <span>🔴 Fractura</span>
                        <span>🟠 Esguince / Desgarro</span>
                        <span>🟣 Luxación</span>
                        <span>🔵 Prótesis / Cirugía</span>
                        <span>🟢 Consolidado / Alta</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if(!$readonly)
        <input type="hidden" name="trauma_map_data" id="{{ $containerId }}_input" value='@json($initialData)'>
    @endif
</div>

<script>
(function () {
    window.traumaMapRegistry = window.traumaMapRegistry || {};
    const COLORES_TRAUMA = {
        fractura:    { fill: '#ef4444', stroke: '#991b1b', label: 'Fractura',           icon: '🔴' },
        esguince:    { fill: '#f59e0b', stroke: '#92400e', label: 'Esguince/Desgarro',  icon: '🟠' },
        luxacion:    { fill: '#a855f7', stroke: '#6b21a8', label: 'Luxación/Inestab.',  icon: '🟣' },
        cirugia:     { fill: '#0ea5e9', stroke: '#075985', label: 'Prótesis/Cirugía',   icon: '🔵' },
        consolidado: { fill: '#22c55e', stroke: '#166534', label: 'Consolidado / Alta', icon: '🟢' }
    };

    window.traumaSelectTool = function (cid, tool, btn) {
        if (!window.traumaMapRegistry[cid]) return;
        window.traumaMapRegistry[cid].tool = tool;
        const wrap = document.querySelector(`[data-trauma-tools="${cid}"]`);
        if (wrap) wrap.querySelectorAll('.trauma-tool-btn').forEach(b => b.classList.remove('active'));
        if (btn) btn.classList.add('active');
    };

    window.traumaRender = function (cid) {
        const reg = window.traumaMapRegistry[cid];
        if (!reg) return;
        const root = document.getElementById(cid);
        if (!root) return;

        root.querySelectorAll('.trauma-hotspot').forEach(el => {
            const z = el.getAttribute('data-zone');
            const entry = reg.data[z];
            if (entry && COLORES_TRAUMA[entry.estado]) {
                el.style.fill = COLORES_TRAUMA[entry.estado].fill;
                el.style.stroke = COLORES_TRAUMA[entry.estado].stroke;
            } else {
                el.style.fill = '';
                el.style.stroke = '';
            }
        });

        const summary = document.getElementById(cid + '_summary');
        const entries = Object.values(reg.data || {});
        if (summary) {
            if (!entries.length) {
                summary.innerHTML = '<span class="x-small text-muted fst-italic">Sin segmentos óseos marcados aún.</span>';
            } else {
                summary.innerHTML = entries.map(e => {
                    const meta = COLORES_TRAUMA[e.estado] || { fill: '#64748b', icon: '•', label: e.estado };
                    return `<span class="badge rounded-pill px-3 py-2 fw-bold" style="background:${meta.fill}22; color:${meta.fill}; border:1px solid ${meta.fill}88; font-size:0.74rem;">${meta.icon} ${e.label} — ${meta.label}</span>`;
                }).join('');
            }
        }

        const input = document.getElementById(cid + '_input');
        if (input) input.value = JSON.stringify(reg.data);
    };

    window.traumaToggleZone = function (cid, zoneId, label) {
        const reg = window.traumaMapRegistry[cid];
        if (!reg) return;
        if (reg.tool === 'borrar' || (reg.data[zoneId] && reg.data[zoneId].estado === reg.tool)) {
            delete reg.data[zoneId];
        } else {
            reg.data[zoneId] = { zone: zoneId, label: label, estado: reg.tool };
        }
        window.traumaRender(cid);
    };

    window.traumaClear = function (cid) {
        if (!window.traumaMapRegistry[cid]) return;
        window.traumaMapRegistry[cid].data = {};
        window.traumaRender(cid);
    };

    window.traumaMapRegistry['{{ $containerId }}'] = {
        tool: 'fractura',
        data: @json($initialData)
    };
    window.traumaRender('{{ $containerId }}');
})();
</script>
