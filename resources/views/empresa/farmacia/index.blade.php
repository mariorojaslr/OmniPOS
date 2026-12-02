@extends('layouts.empresa')

@section('content')
<div class="container-fluid px-4 py-4">

    {{-- CABECERA DEL SECTOR INDEPENDIENTE DE FARMACIA --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <span class="badge bg-success bg-opacity-15 text-success border border-success border-opacity-25 px-3 py-1 rounded-pill fw-bold mb-2">
                <i class="bi bi-capsule-pill me-1"></i> SECTOR INDEPENDIENTE DE FARMACIA
            </span>
            <h2 class="fw-bold text-dark mb-0">Farmacia Interna & Dispensario</h2>
            <p class="text-muted small mb-0">Despacho de recetas médicas, venta o entrega sin cargo a afiliados, control de stock y caja exclusiva de farmacia.</p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('empresa.pos.index') }}" class="btn btn-success fw-bold rounded-pill px-4 shadow-sm">
                <i class="bi bi-cart-check-fill me-2"></i> Caja / Despacho Farmacia (POS)
            </a>
            <a href="{{ route('empresa.ventas.manual') }}" class="btn btn-outline-success fw-bold rounded-pill px-4">
                <i class="bi bi-receipt me-2"></i> Entrega / Factura Manual
            </a>
            {{-- Accesos rápidos de Inteligencia Artificial para compras y listas masivas de Farmacia --}}
            <a href="{{ route('empresa.ai.purchase-invoice') }}" class="btn btn-primary fw-bold rounded-pill px-3 shadow-sm">
                <i class="bi bi-stars me-1"></i> Factura Compra IA
            </a>
            <a href="{{ route('empresa.ai.price-list') }}" class="btn btn-outline-primary fw-bold rounded-pill px-3">
                <i class="bi bi-lightning-charge-fill me-1"></i> Lista Precios IA (Lotes)
            </a>
        </div>
    </div>

    {{-- ACCESOS DIRECTOS DEL SECTOR FARMACIA --}}
    <div class="row g-3 mb-4">
        <div class="col-md-3 col-sm-6">
            {{-- Acceso directo al catálogo y stock de medicamentos activos --}}
            <a href="{{ route('empresa.products.index') }}" class="text-decoration-none">
                <div class="card border-0 shadow-sm rounded-4 p-3 h-100 bg-white">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-3 bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                            <i class="bi bi-capsule fs-3"></i>
                        </div>
                        <div>
                            <div class="text-muted small fw-bold">Medicamentos Activos</div>
                            <div class="fs-3 fw-bold text-dark">{{ number_format($totalMedicamentos, 0, '.', ',') }}</div>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-3 col-sm-6">
            <div class="card border-0 shadow-sm rounded-4 p-3 h-100 bg-white">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                        <i class="bi bi-file-earmark-medical fs-3"></i>
                    </div>
                    <div>
                        <div class="text-muted small fw-bold">Recetas Recientes</div>
                        <div class="fs-3 fw-bold text-dark">{{ count($recetasRecientes) }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6">
            <a href="{{ route('empresa.stock.index') }}" class="text-decoration-none">
                <div class="card border-0 shadow-sm rounded-4 p-3 h-100 bg-white">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-3 bg-warning bg-opacity-15 text-warning d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                            <i class="bi bi-exclamation-triangle-fill fs-3"></i>
                        </div>
                        <div>
                            <div class="text-muted small fw-bold">Stock Bajo / Crítico</div>
                            <div class="fs-3 fw-bold text-danger">{{ $stockCritico->count() }}</div>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-3 col-sm-6">
            <a href="{{ route('empresa.proveedores.index') }}" class="text-decoration-none">
                <div class="card border-0 shadow-sm rounded-4 p-3 h-100 bg-white">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-3 bg-info bg-opacity-10 text-info d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                            <i class="bi bi-truck fs-3"></i>
                        </div>
                        <div>
                            <div class="text-muted small fw-bold">Droguerías & Compras</div>
                            <div class="small fw-bold text-primary">Gestionar reposición →</div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <div class="row g-4">
        {{-- BANDEJA DE RECETAS EMITIDAS POR LOS MÉDICOS PARA DESPACHO --}}
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
                <div class="card-header bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold text-dark mb-0">
                        <i class="bi bi-prescription2 text-success me-2"></i>Recetas Médicas Listas para Despacho
                    </h5>
                    <span class="badge bg-success-subtle text-success rounded-pill px-3 py-1 fw-bold">Sincronizado con Consultorios</span>
                </div>
                <div class="card-body p-0">
                    @if(count($recetasRecientes) > 0)
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr class="small text-uppercase text-muted">
                                        <th class="ps-4">Fecha / Paciente</th>
                                        <th>Médico Prescriptor</th>
                                        <th>Medicamentos Indicados</th>
                                        <th class="text-end pe-4">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recetasRecientes as $item)
                                        @php $rec = $item['record']; @endphp
                                        <tr>
                                            <td class="ps-4">
                                                <div class="fw-bold text-dark">{{ $rec->patient?->name ?? 'Paciente' }}</div>
                                                <small class="text-muted d-block">
                                                    📅 {{ $rec->created_at->format('d/m/Y H:i') }}
                                                    @if($rec->patient?->obraSocial)
                                                        · <span class="text-primary fw-semibold">{{ $rec->patient->obraSocial->nombre }}</span>
                                                    @endif
                                                </small>
                                            </td>
                                            <td>
                                                <div class="fw-semibold text-dark small">{{ $rec->doctor?->name ?? 'Profesional' }}</div>
                                                <span class="badge bg-light text-secondary border x-small">{{ $rec->specialty ?? 'Clínica' }}</span>
                                            </td>
                                            <td>
                                                <div class="d-flex flex-column gap-1">
                                                    @foreach($item['medications'] as $m)
                                                        <div class="small">
                                                            <strong class="text-dark">{{ $m['name'] ?? 'Medicamento' }}</strong>
                                                            <span class="text-muted">({{ $m['dose'] ?? '' }} {{ $m['frequency'] ?? '' }})</span>
                                                            @if(($m['type'] ?? 'permanente') === 'temporal')
                                                                <span class="badge bg-warning text-dark x-small rounded-pill">{{ $m['duration_days'] ?? 15 }}d</span>
                                                            @else
                                                                <span class="badge bg-success text-white x-small rounded-pill">Crónico</span>
                                                            @endif
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </td>
                                            <td class="text-end pe-4 text-nowrap">
                                                <a href="{{ route('empresa.medical_records.prescription', $rec->id) }}" target="_blank" class="btn btn-sm btn-outline-primary rounded-pill fw-semibold">
                                                    <i class="bi bi-printer me-1"></i> Receta
                                                </a>
                                                <a href="{{ route('empresa.pos.index') }}" class="btn btn-sm btn-success rounded-pill fw-semibold ms-1">
                                                    <i class="bi bi-bag-check me-1"></i> Despachar
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5 text-muted">
                            <i class="bi bi-prescription2 fs-1 opacity-25 d-block mb-2"></i>
                            <p class="mb-0 fw-semibold">Aún no hay recetas emitidas con medicamentos cargados.</p>
                            <small>Apenas un médico u odontólogo indique medicación en una consulta, aparecerá aquí automáticamente.</small>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- ALERTAS DE STOCK CRÍTICO EN FARMACIA --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
                <div class="card-header bg-white border-bottom py-3 px-4">
                    <h6 class="fw-bold text-dark mb-0">
                        <i class="bi bi-bell-fill text-warning me-2"></i>Alertas de Reposición (Stock Bajo)
                    </h6>
                </div>
                <div class="card-body">
                    @forelse($stockCritico as $prod)
                        <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                            <div>
                                <div class="fw-bold text-dark small">{{ $prod->name }}</div>
                                <small class="text-muted">Mínimo: {{ $prod->stock_min ?? 0 }}</small>
                            </div>
                            <span class="badge bg-danger rounded-pill px-3 py-1 fw-bold">Stock: {{ $prod->stock }}</span>
                        </div>
                    @empty
                        <div class="text-center py-4 text-muted small">
                            <i class="bi bi-check-circle-fill text-success fs-2 d-block mb-2"></i>
                            Todo el stock de medicamentos está en niveles saludables.
                        </div>
                    @endforelse
                </div>
                <div class="card-footer bg-white border-top p-3 d-grid">
                    {{-- Acceso directo para dar de alta un nuevo medicamento o insumo --}}
                    <a href="{{ route('empresa.products.create') }}" class="btn btn-outline-success btn-sm rounded-pill fw-bold">
                        <i class="bi bi-plus-lg me-1"></i> Cargar Nuevo Medicamento / Insumo
                    </a>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
