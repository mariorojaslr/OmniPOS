@extends('layouts.empresa')

@section('content')
<div class="container-fluid px-4 py-4">

    {{-- CABECERA DEL MÓDULO DE CARGA DE FACTURAS DE COMPRA CON IA --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <span class="badge bg-success bg-opacity-15 text-success border border-success border-opacity-25 rounded-pill px-3 py-1 fw-bold mb-2">
                <i class="bi bi-stars me-1"></i> INTELIGENCIA ARTIFICIAL · FARMACIA & COMPRAS
            </span>
            <h2 class="fw-bold mb-0 {{ $modoOscuro ? 'text-white' : 'text-dark' }}">
                🤖 Carga Automática de Facturas de Compra con IA
            </h2>
            <p class="text-muted small mb-0">
                Suba la factura de su droguería o proveedor (PDF, foto, Excel o CSV). La IA detecta proveedor nuevo/existente, cruza medicamentos y respeta exactamente su margen histórico de precios.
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

    {{-- PASO 1: SUBIR FACTURA --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4 {{ $modoOscuro ? 'bg-dark text-white border border-secondary border-opacity-25' : 'bg-white' }}">
        <div class="card-body p-4">
            <h5 class="fw-bold mb-3"><i class="bi bi-cloud-arrow-up-fill text-success me-2"></i>1. Lanzar Comprobante al Motor de IA</h5>
            <div class="row g-3 align-items-end">
                <div class="col-md-8">
                    <label class="form-label small fw-bold text-muted">Archivo de Factura (PDF, JPG, PNG, Excel .xlsx/.xls o CSV)</label>
                    <input type="file" id="invoiceFileInput" class="form-control" accept=".pdf,.jpg,.jpeg,.png,.webp,.xlsx,.xls,.csv,.txt">
                </div>
                <div class="col-md-4 d-grid">
                    <button type="button" id="btnAnalizarFactura" class="btn btn-success fw-bold rounded-pill py-2 shadow-sm" onclick="analizarFacturaIA()">
                        🤖 Analizar Factura con IA
                    </button>
                </div>
            </div>
            <div id="invoiceStatusBox" class="d-none mt-3 p-3 rounded-3 small" style="background-color: #0b0f19; color: #ffffff; border: 1px solid rgba(16, 185, 129, 0.45);"></div>
        </div>
    </div>

    {{-- PASO 2: REVISIÓN, CONFIRMACIÓN Y GRABADO AUTOMÁTICO --}}
    <div id="reviewSection" class="d-none">
        <div class="card border-0 shadow-sm rounded-4 mb-4 {{ $modoOscuro ? 'bg-dark text-white border border-secondary border-opacity-25' : 'bg-white' }}">
            <div class="card-header bg-transparent border-bottom py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
                <h5 class="fw-bold mb-0"><i class="bi bi-check2-square text-primary me-2"></i>2. Revisar Datos Detectados y Aceptar</h5>
                <span id="supplierBadge" class="badge bg-info text-dark rounded-pill px-3 py-2 fw-bold"></span>
            </div>
            <div class="card-body p-4">
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-muted">Proveedor Existente (opcional)</label>
                        <select id="selSupplierId" class="form-select" onchange="onSupplierSelectChange()">
                            <option value="">✨ Dar de alta como Proveedor Nuevo</option>
                            @foreach($suppliers as $sup)
                                <option value="{{ $sup->id }}">{{ $sup->name }} {{ $sup->cuit ? "({$sup->cuit})" : '' }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-muted">Razón Social / Droguería</label>
                        <input type="text" id="inpSupplierName" class="form-control" placeholder="Ej: Droguería del Sud S.A.">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-muted">CUIT Proveedor</label>
                        <input type="text" id="inpSupplierCuit" class="form-control" placeholder="30-00000000-0">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-bold text-muted">Tipo</label>
                        <select id="inpInvoiceType" class="form-select">
                            <option value="A">Factura A</option>
                            <option value="B">Factura B</option>
                            <option value="C">Factura C</option>
                            <option value="X">Remito / X</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-muted">N° Comprobante</label>
                        <input type="text" id="inpInvoiceNumber" class="form-control" placeholder="0001-00001234">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold text-muted">Fecha Factura</label>
                        <input type="date" id="inpPurchaseDate" class="form-control" value="{{ date('Y-m-d') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold text-muted">Condición de Pago</label>
                        <select id="inpPaymentType" class="form-select">
                            <option value="contado">Contado (Pagada)</option>
                            <option value="credito">Cuenta Corriente (Crédito)</option>
                        </select>
                    </div>
                </div>

                {{-- TABLA EDITABLE DE ARTÍCULOS CON FÓRMULA HISTÓRICA RESPETADA --}}
                <div class="table-responsive">
                    <table class="table align-middle table-hover" id="tablaItemsIA">
                        <thead class="table-light">
                            <tr class="small text-uppercase text-muted">
                                <th>Estado</th>
                                <th>SKU / Código</th>
                                <th style="min-width: 220px;">Artículo / Medicamento</th>
                                <th width="95">Cant.</th>
                                <th width="125">Costo Nuevo ($)</th>
                                <th width="105">Margen (%)</th>
                                <th width="135">Precio Venta ($)</th>
                                <th>Criterio Detectado</th>
                                <th width="45"></th>
                            </tr>
                        </thead>
                        <tbody id="tbodyItemsIA"></tbody>
                    </table>
                </div>

                <div class="d-flex flex-wrap justify-content-between align-items-center mt-3 gap-3">
                    <button type="button" class="btn btn-outline-primary btn-sm rounded-pill fw-bold" onclick="agregarRenglonFactura()">
                        <i class="bi bi-plus-lg me-1"></i> Agregar Renglón Manual
                    </button>

                    <div class="d-flex align-items-center gap-3">
                        <div class="text-end">
                            <div class="small text-muted">Total Compra</div>
                            <div class="fs-4 fw-bold text-success" id="lblTotalFacturaIA">$ 0,00</div>
                        </div>
                        <button type="button" id="btnGuardarFacturaIA" class="btn btn-success btn-lg fw-bold rounded-pill px-4 shadow" onclick="guardarFacturaIA()">
                            ✅ Aceptar y Grabar en Stock
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<script>
const DEFAULT_MARGIN_FARMACIA = {{ (float) $defaultMargin }};

/**
 * Envía el archivo de factura al motor de IA para lectura, cruce de proveedor y cálculo respetando márgenes históricos.
 */
function analizarFacturaIA() {
    const fileInput = document.getElementById('invoiceFileInput');
    const statusBox = document.getElementById('invoiceStatusBox');
    const btn = document.getElementById('btnAnalizarFactura');

    if (!fileInput.files || !fileInput.files.length) {
        alert('Seleccione el archivo de la factura de compra para analizar.');
        return;
    }

    const fd = new FormData();
    fd.append('invoice_file', fileInput.files[0]);

    btn.disabled = true;
    btn.innerHTML = '⏳ Leyendo comprobante...';
    statusBox.classList.remove('d-none');
    statusBox.innerHTML = '🤖 Analizando proveedor, renglones y modalidad histórica de precios...';

    fetch('{{ route("empresa.ai.purchase-invoice.analyze") }}', {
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
        btn.innerHTML = '🤖 Analizar Factura con IA';

        if (!data.success) {
            statusBox.innerHTML = '<span style="color:#fca5a5;">⚠️ ' + (data.message || 'No se pudo analizar el comprobante.') + '</span>';
            return;
        }

        statusBox.innerHTML = '<span style="color:#4ade80; font-weight:700;">✅ ' + (data.notice || 'Factura procesada.') + '</span>';

        // Cargar datos de proveedor detectado
        const sup = data.supplier || {};
        document.getElementById('selSupplierId').value = sup.id || '';
        document.getElementById('inpSupplierName').value = sup.name || '';
        document.getElementById('inpSupplierCuit').value = sup.cuit || '';

        const badge = document.getElementById('supplierBadge');
        if (sup.is_new) {
            badge.className = 'badge bg-warning text-dark rounded-pill px-3 py-2 fw-bold';
            badge.textContent = '✨ PROVEEDOR NUEVO (Se dará de alta automáticamente)';
        } else {
            badge.className = 'badge bg-success text-white rounded-pill px-3 py-2 fw-bold';
            badge.textContent = '✓ PROVEEDOR EXISTENTE RECONOCIDO';
        }

        // Cargar cabecera de comprobante
        const inv = data.invoice || {};
        document.getElementById('inpInvoiceType').value = inv.type || 'A';
        document.getElementById('inpInvoiceNumber').value = inv.number || '';
        if (inv.date) document.getElementById('inpPurchaseDate').value = inv.date;

        // Renderizar renglones
        const tbody = document.getElementById('tbodyItemsIA');
        tbody.innerHTML = '';
        const items = Array.isArray(data.items) ? data.items : [];
        if (items.length > 0) {
            items.forEach(it => agregarRenglonFactura(it));
        } else {
            agregarRenglonFactura();
        }

        document.getElementById('reviewSection').classList.remove('d-none');
        recalcularTotalFacturaIA();
    })
    .catch(() => {
        btn.disabled = false;
        btn.innerHTML = '🤖 Analizar Factura con IA';
        statusBox.innerHTML = '<span style="color:#fca5a5;">⚠️ Error de comunicación con el servidor.</span>';
    });
}

function onSupplierSelectChange() {
    const sel = document.getElementById('selSupplierId');
    const badge = document.getElementById('supplierBadge');
    if (sel.value) {
        badge.className = 'badge bg-success text-white rounded-pill px-3 py-2 fw-bold';
        badge.textContent = '✓ PROVEEDOR EXISTENTE SELECCIONADO';
    } else {
        badge.className = 'badge bg-warning text-dark rounded-pill px-3 py-2 fw-bold';
        badge.textContent = '✨ PROVEEDOR NUEVO (Se dará de alta automáticamente)';
    }
}

/**
 * Inserta una fila editable de artículo en la tabla de revisión de factura.
 */
function agregarRenglonFactura(it = null) {
    const tbody = document.getElementById('tbodyItemsIA');
    const isExistente = it && it.status === 'existente';
    const margin = (it && it.margin_percent !== undefined) ? it.margin_percent : DEFAULT_MARGIN_FARMACIA;
    const tr = document.createElement('tr');
    tr.className = 'ia-item-row';
    tr.dataset.productId = (it && it.product_id) ? it.product_id : '';
    tr.innerHTML = `
        <td>
            <span class="badge ${isExistente ? 'bg-primary' : 'bg-warning text-dark'} rounded-pill">
                ${isExistente ? 'ACTUALIZAR' : 'NUEVO'}
            </span>
        </td>
        <td><input type="text" class="form-control form-control-sm f-sku" value="${it?.sku || ''}" placeholder="SKU"></td>
        <td><input type="text" class="form-control form-control-sm f-name fw-semibold" value="${(it?.name || '').replace(/"/g, '&quot;')}" placeholder="Nombre del medicamento"></td>
        <td><input type="number" step="0.01" min="0.01" class="form-control form-control-sm f-qty text-center" value="${it?.quantity || 1}" oninput="recalcularTotalFacturaIA()"></td>
        <td><input type="number" step="0.01" min="0" class="form-control form-control-sm f-cost text-end" value="${it?.new_cost || 0}" oninput="recalcularFilaPrecio(this)"></td>
        <td><input type="number" step="0.1" min="0" class="form-control form-control-sm f-margin text-center" value="${margin}" oninput="recalcularFilaPrecio(this)"></td>
        <td><input type="number" step="0.01" min="0" class="form-control form-control-sm f-price text-end fw-bold text-success" value="${it?.new_price || 0}"></td>
        <td class="small text-muted">${it?.formula_note || ('Aplica margen +' + margin + '%')}</td>
        <td class="text-end"><button type="button" class="btn btn-sm btn-outline-danger border-0" onclick="this.closest('tr').remove(); recalcularTotalFacturaIA();"><i class="bi bi-trash"></i></button></td>
    `;
    tbody.appendChild(tr);
    recalcularTotalFacturaIA();
}

function recalcularFilaPrecio(input) {
    const tr = input.closest('tr');
    const cost = parseFloat(tr.querySelector('.f-cost').value) || 0;
    const margin = parseFloat(tr.querySelector('.f-margin').value) || 0;
    tr.querySelector('.f-price').value = (cost * (1 + margin / 100)).toFixed(2);
    recalcularTotalFacturaIA();
}

function recalcularTotalFacturaIA() {
    let total = 0;
    document.querySelectorAll('.ia-item-row').forEach(tr => {
        const q = parseFloat(tr.querySelector('.f-qty').value) || 0;
        const c = parseFloat(tr.querySelector('.f-cost').value) || 0;
        total += q * c;
    });
    document.getElementById('lblTotalFacturaIA').textContent = '$ ' + total.toLocaleString('es-AR', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}

/**
 * Graba definitivamente proveedor, artículos nuevos/actualizados, stock y factura de compra.
 */
function guardarFacturaIA() {
    const btn = document.getElementById('btnGuardarFacturaIA');
    const items = [];
    document.querySelectorAll('.ia-item-row').forEach(tr => {
        const name = tr.querySelector('.f-name').value.trim();
        if (!name) return;
        items.push({
            product_id: tr.dataset.productId || null,
            sku: tr.querySelector('.f-sku').value.trim(),
            name: name,
            quantity: parseFloat(tr.querySelector('.f-qty').value) || 1,
            new_cost: parseFloat(tr.querySelector('.f-cost').value) || 0,
            new_price: parseFloat(tr.querySelector('.f-price').value) || 0
        });
    });

    if (items.length === 0) {
        alert('Debe haber al menos un artículo para grabar.');
        return;
    }

    btn.disabled = true;
    btn.innerHTML = '⏳ Grabando en Stock y Compras...';

    fetch('{{ route("empresa.ai.purchase-invoice.store") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            supplier_id: document.getElementById('selSupplierId').value || null,
            supplier_name: document.getElementById('inpSupplierName').value.trim(),
            supplier_cuit: document.getElementById('inpSupplierCuit').value.trim(),
            invoice_type: document.getElementById('inpInvoiceType').value,
            invoice_number: document.getElementById('inpInvoiceNumber').value.trim(),
            purchase_date: document.getElementById('inpPurchaseDate').value,
            payment_type: document.getElementById('inpPaymentType').value,
            items: items
        })
    })
    .then(r => r.json())
    .then(data => {
        btn.disabled = false;
        btn.innerHTML = '✅ Aceptar y Grabar en Stock';
        if (data.success) {
            alert('✅ ' + data.message);
            window.location.href = '{{ route("empresa.compras.index") }}';
        } else {
            alert('⚠️ ' + (data.message || 'No se pudo guardar la compra.'));
        }
    })
    .catch(() => {
        btn.disabled = false;
        btn.innerHTML = '✅ Aceptar y Grabar en Stock';
        alert('⚠️ Error de red al grabar la factura.');
    });
}
</script>
@endsection
