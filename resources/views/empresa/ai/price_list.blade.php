@extends('layouts.empresa')

@section('content')
<div class="container-fluid px-4 py-4">

    {{-- CABECERA DE ACTUALIZACIÓN MASIVA DE LISTAS DE PRECIOS POR LOTES CON IA --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <span class="badge bg-info bg-opacity-15 text-info border border-info border-opacity-25 rounded-pill px-3 py-1 fw-bold mb-2">
                <i class="bi bi-lightning-charge-fill me-1"></i> PROCESAMIENTO POR LOTES SIN BLOQUEOS (250 / 500 / 1.000)
            </span>
            <h2 class="fw-bold mb-0 {{ $modoOscuro ? 'text-white' : 'text-dark' }}">
                📊 Actualización Masiva de Listas de Precios con IA
            </h2>
            <p class="text-muted small mb-0">
                Suba listas de droguerías o proveedores (aunque tengan 16.000+ artículos). La IA procesa renglón por renglón en lotes controlados, respetando el margen histórico exacto de cada producto.
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('empresa.ai.index') }}" class="btn btn-outline-secondary rounded-pill px-3 fw-bold">
                <i class="bi bi-arrow-left me-1"></i> Sector IA
            </a>
            @if($config?->mod_farmacia)
                <a href="{{ route('empresa.farmacia.index') }}" class="btn btn-outline-success rounded-pill px-3 fw-bold">
                    💊 Volver a Farmacia
                </a>
            @endif
        </div>
    </div>

    {{-- PASO 1: SUBIR LISTA DE PRECIOS --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4 {{ $modoOscuro ? 'bg-dark text-white border border-secondary border-opacity-25' : 'bg-white' }}">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0"><i class="bi bi-file-earmark-spreadsheet-fill text-info me-2"></i>1. Cargar Lista de Precios del Proveedor</h5>
                <span class="badge bg-secondary rounded-pill px-3">Catálogo actual: {{ number_format($totalProductos, 0, ',', '.') }} artículos</span>
            </div>

            <div class="row g-3 align-items-end">
                <div class="col-md-8">
                    <label class="form-label small fw-bold text-muted">Archivo de Lista (Excel .xlsx/.xls, CSV, TXT, PDF o Imagen)</label>
                    <input type="file" id="priceListFileInput" class="form-control" accept=".xlsx,.xls,.csv,.txt,.pdf,.jpg,.jpeg,.png,.webp">
                </div>
                <div class="col-md-4 d-grid">
                    <button type="button" id="btnAnalizarLista" class="btn btn-primary fw-bold rounded-pill py-2 shadow-sm" onclick="analizarListaPreciosIA()">
                        🔍 Leer y Preparar Lotes
                    </button>
                </div>
            </div>
            <div id="plStatusBox" class="d-none mt-3 p-3 rounded-3 small" style="background-color: #0b0f19; color: #ffffff; border: 1px solid rgba(56, 189, 248, 0.45);"></div>
        </div>
    </div>

    {{-- PASO 2: CONFIGURACIÓN DE LOTES Y BARRA DE PROGRESO EN VIVO --}}
    <div id="batchConfigSection" class="d-none">
        <div class="card border-0 shadow-sm rounded-4 mb-4 {{ $modoOscuro ? 'bg-dark text-white border border-secondary border-opacity-25' : 'bg-white' }}">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3"><i class="bi bi-sliders text-success me-2"></i>2. Configurar Procesamiento por Grupos</h5>

                <div class="row g-3 mb-4">
                    <div class="col-md-3">
                        <label class="form-label small fw-bold text-muted">Tamaño de Lote por Ciclo</label>
                        <select id="selChunkSize" class="form-select fw-bold">
                            <option value="250">250 artículos por lote (Ultra seguro)</option>
                            <option value="500" selected>500 artículos por lote (Recomendado)</option>
                            <option value="1000">1.000 artículos por lote (Rápido)</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold text-muted">Asociar a Proveedor (opcional)</label>
                        <select id="selPlSupplier" class="form-select">
                            <option value="">Mantener proveedor actual</option>
                            @foreach($suppliers as $sup)
                                <option value="{{ $sup->id }}">{{ $sup->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold text-muted">Margen para Artículos Nuevos (%)</label>
                        <input type="number" step="0.5" id="inpPlMargin" class="form-control" value="{{ $defaultMargin }}">
                        <div class="x-small text-muted mt-1">Para existentes se respeta su margen histórico real.</div>
                    </div>
                    <div class="col-md-3 d-flex align-items-center">
                        <div class="form-check form-switch mt-3">
                            <input class="form-check-input" type="checkbox" id="chkCreateMissing">
                            <label class="form-check-label small fw-bold" for="chkCreateMissing">
                                Crear artículos nuevos que no existan en catálogo
                            </label>
                        </div>
                    </div>
                </div>

                {{-- VISTA PREVIA DE LOS PRIMEROS 10 RENGLONES --}}
                <div class="table-responsive mb-4">
                    <table class="table table-sm table-hover align-middle">
                        <thead class="table-light">
                            <tr class="small text-uppercase text-muted">
                                <th>SKU / Código</th>
                                <th>Descripción Detectada</th>
                                <th class="text-end">Nuevo Costo / Lista ($)</th>
                            </tr>
                        </thead>
                        <tbody id="tbodyPreviewPL"></tbody>
                    </table>
                </div>

                {{-- BARRA DE PROGRESO POR LOTES --}}
                <div id="progressArea" class="d-none mb-4 p-3 rounded-4" style="background-color: #0b0f19; color: #ffffff; border: 1px solid rgba(56, 189, 248, 0.4);">
                    <div class="d-flex justify-content-between align-items-center mb-2 small fw-bold">
                        <span id="lblProgresoTexto" style="color: #7dd3fc;">Iniciando procesamiento por lotes...</span>
                        <span id="lblProgresoPct" class="text-white">0%</span>
                    </div>
                    <div class="progress" style="height: 16px; background: rgba(255,255,255,0.12);">
                        <div id="barProgreso" class="progress-bar progress-bar-striped progress-bar-animated bg-success fw-bold" style="width: 0%;"></div>
                    </div>
                    <div class="row text-center mt-3 g-2 small">
                        <div class="col-4">
                            <div style="color: #94a3b8;">Actualizados</div>
                            <div class="fs-5 fw-bold" style="color: #4ade80;" id="cntUpdated">0</div>
                        </div>
                        <div class="col-4">
                            <div style="color: #94a3b8;">Creados</div>
                            <div class="fs-5 fw-bold" style="color: #38bdf8;" id="cntCreated">0</div>
                        </div>
                        <div class="col-4">
                            <div style="color: #94a3b8;">Omitidos</div>
                            <div class="fs-5 fw-bold" style="color: #fbbf24;" id="cntSkipped">0</div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end">
                    <button type="button" id="btnIniciarLotes" class="btn btn-success btn-lg fw-bold rounded-pill px-5 shadow" onclick="iniciarProcesamientoPorLotes()">
                        🚀 Iniciar Actualización por Lotes
                    </button>
                </div>
            </div>
        </div>
    </div>

</div>

<script>
let activeBatchId = null;
let totalBatchItems = 0;

/**
 * Sube la lista de precios al servidor, la parsea en una cola temporal y muestra la vista previa.
 */
function analizarListaPreciosIA() {
    const fileInput = document.getElementById('priceListFileInput');
    const statusBox = document.getElementById('plStatusBox');
    const btn = document.getElementById('btnAnalizarLista');

    if (!fileInput.files || !fileInput.files.length) {
        alert('Seleccione un archivo de lista de precios.');
        return;
    }

    const fd = new FormData();
    fd.append('pricelist_file', fileInput.files[0]);

    btn.disabled = true;
    btn.innerHTML = '⏳ Leyendo archivo...';
    statusBox.classList.remove('d-none');
    statusBox.innerHTML = '🤖 Interpretando renglones y preparando cola por lotes...';

    fetch('{{ route("empresa.ai.price-list.analyze") }}', {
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
        btn.innerHTML = '🔍 Leer y Preparar Lotes';

        if (!data.success) {
            statusBox.innerHTML = '<span style="color:#fca5a5;">⚠️ ' + (data.message || 'No se pudo leer la lista.') + '</span>';
            return;
        }

        activeBatchId = data.batch_id;
        totalBatchItems = data.total_items;

        statusBox.innerHTML = `<span style="color:#4ade80; font-weight:700;">✅ Se detectaron ${totalBatchItems.toLocaleString('es-AR')} artículos listos para procesar en lotes seguros.</span>`;

        const tbody = document.getElementById('tbodyPreviewPL');
        tbody.innerHTML = '';
        (data.preview || []).forEach(it => {
            tbody.innerHTML += `
                <tr>
                    <td class="small text-muted">${it.sku || '—'}</td>
                    <td class="fw-semibold">${it.name}</td>
                    <td class="text-end fw-bold text-primary">$ ${Number(it.cost).toLocaleString('es-AR', { minimumFractionDigits: 2 })}</td>
                </tr>
            `;
        });

        document.getElementById('batchConfigSection').classList.remove('d-none');
    })
    .catch(() => {
        btn.disabled = false;
        btn.innerHTML = '🔍 Leer y Preparar Lotes';
        statusBox.innerHTML = '<span style="color:#fca5a5;">⚠️ Error de comunicación con el servidor.</span>';
    });
}

/**
 * Ejecuta ciclos secuenciales de 250 / 500 / 1.000 artículos hasta completar la lista sin trabar el servidor.
 */
async function iniciarProcesamientoPorLotes() {
    if (!activeBatchId) return;

    const btn = document.getElementById('btnIniciarLotes');
    const chunkSize = parseInt(document.getElementById('selChunkSize').value) || 500;
    const createMissing = document.getElementById('chkCreateMissing').checked;
    const defaultMargin = parseFloat(document.getElementById('inpPlMargin').value) || 35;
    const supplierId = document.getElementById('selPlSupplier').value || null;

    btn.disabled = true;
    btn.innerHTML = '⏳ Procesando lotes...';
    document.getElementById('progressArea').classList.remove('d-none');

    let offset = 0;
    let totalUpdated = 0;
    let totalCreated = 0;
    let totalSkipped = 0;
    let finished = false;

    try {
        while (!finished) {
            const resp = await fetch('{{ route("empresa.ai.price-list.process-batch") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    batch_id: activeBatchId,
                    offset: offset,
                    chunk_size: chunkSize,
                    create_missing: createMissing,
                    default_margin: defaultMargin,
                    supplier_id: supplierId
                })
            });

            const data = await resp.json();
            if (!resp.ok || !data.success) {
                throw new Error(data.message || 'Error en procesamiento del lote.');
            }

            totalUpdated += data.updated || 0;
            totalCreated += data.created || 0;
            totalSkipped += data.skipped || 0;
            offset = data.next_offset;
            finished = Boolean(data.finished);

            const pct = totalBatchItems > 0 ? Math.min(100, Math.round((data.processed / totalBatchItems) * 100)) : 100;
            document.getElementById('barProgreso').style.width = pct + '%';
            document.getElementById('lblProgresoPct').textContent = pct + '%';
            document.getElementById('lblProgresoTexto').textContent = finished
                ? `✅ ¡Lista completada! ${data.processed.toLocaleString('es-AR')} de ${totalBatchItems.toLocaleString('es-AR')} artículos procesados.`
                : `Procesando lote... ${data.processed.toLocaleString('es-AR')} / ${totalBatchItems.toLocaleString('es-AR')} artículos`;

            document.getElementById('cntUpdated').textContent = totalUpdated.toLocaleString('es-AR');
            document.getElementById('cntCreated').textContent = totalCreated.toLocaleString('es-AR');
            document.getElementById('cntSkipped').textContent = totalSkipped.toLocaleString('es-AR');
        }

        btn.innerHTML = '✅ Actualización Completada';
    } catch (err) {
        btn.disabled = false;
        btn.innerHTML = '🚀 Reintentar Procesamiento';
        document.getElementById('lblProgresoTexto').textContent = '⚠️ ' + err.message;
    }
}
</script>
@endsection
