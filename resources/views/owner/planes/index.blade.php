@extends('layouts.app')

@section('content')
{{-- Encabezado principal con contraste nítido --}}
<div class="row align-items-center mb-4">
    <div class="col-md-7">
        <h3 class="fw-bold mb-1 text-dark">Gestión de Planes de Suscripción</h3>
        <p class="text-secondary mb-0">Administrá bandas de precios acotadas, cantidad de Smart TVs autorizados y almacenamiento en servidor especial de datos pesados.</p>
    </div>
    <div class="col-md-5 text-md-end mt-3 mt-md-0">
        <a href="{{ route('owner.planes.create') }}" class="btn btn-primary fw-bold px-4 rounded-3 shadow-sm">
            + Nuevo Plan
        </a>
    </div>
</div>

{{-- Alertas de operación --}}
@if(session('success'))
    <div class="alert alert-success rounded-3 shadow-sm">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert alert-danger rounded-3 shadow-sm">{{ session('error') }}</div>
@endif

<div class="card shadow-sm border-0 rounded-4 overflow-hidden">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light border-bottom">
                    <tr class="text-dark small text-uppercase">
                        <th class="ps-4">Plan (Nombre)</th>
                        <th>Precio Mensual</th>
                        <th>Instalación (Único)</th>
                        <th>Usuarios</th>
                        <th>Pacientes / Prod.</th>
                        <th>Smart TVs</th>
                        <th>Servidor Datos Pesados</th>
                        <th>Estado</th>
                        <th>Clientes</th>
                        <th class="pe-4 text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody class="border-top-0">
                    @forelse($planes as $plan)
                    @php
                        // Convertir almacenamiento de MB a GB legible con separador de miles por coma
                        $storageGb = $plan->max_storage_mb > 0 ? round($plan->max_storage_mb / 1024, 1) : 0;
                    @endphp
                    <tr>
                        <td class="ps-4" style="max-width: 280px;">
                            <div class="fw-bold text-dark">{{ $plan->name }}</div>
                            @if(!empty($plan->description))
                                <small class="text-muted d-block text-truncate" title="{{ $plan->description }}">{{ $plan->description }}</small>
                            @endif
                        </td>
                        <td class="text-nowrap">
                            <span class="text-success fw-bold fs-6">${{ number_format((float)$plan->price, 2, '.', ',') }}</span>
                            <small class="text-muted d-block">/ mes</small>
                        </td>
                        <td class="text-nowrap">
                            @if(($plan->installation_fee ?? 0) > 0)
                                <span class="fw-semibold text-dark">${{ number_format((float)$plan->installation_fee, 2, '.', ',') }}</span>
                            @else
                                <span class="text-muted small">Según convenio</span>
                            @endif
                        </td>
                        <td class="text-nowrap fw-semibold text-dark">
                            {{ number_format((int)$plan->max_users, 0, '.', ',') }}
                        </td>
                        <td class="text-nowrap fw-semibold text-dark">
                            {{ number_format((int)$plan->max_products, 0, '.', ',') }}
                        </td>
                        <td class="text-nowrap">
                            <span class="badge bg-info-subtle text-dark border border-info-subtle px-2 py-1 rounded-pill fw-bold">
                                📺 {{ number_format((int)($plan->max_smart_tvs ?? 1), 0, '.', ',') }} {{ ($plan->max_smart_tvs ?? 1) == 1 ? 'TV' : 'TVs' }}
                            </span>
                        </td>
                        <td class="text-nowrap">
                            <span class="fw-bold text-dark">{{ number_format($storageGb, $storageGb == floor($storageGb) ? 0 : 1, '.', ',') }} GB</span>
                            <small class="text-muted d-block">({{ number_format((float)$plan->max_storage_mb, 0, '.', ',') }} MB)</small>
                        </td>
                        <td>
                            @if($plan->is_active)
                                <span class="badge bg-success-subtle text-success border border-success border-opacity-25 px-2 py-1 rounded-pill fw-bold">Activo</span>
                            @else
                                <span class="badge bg-secondary-subtle text-secondary border border-secondary border-opacity-25 px-2 py-1 rounded-pill fw-bold">Oculto</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-primary rounded-pill">{{ $plan->empresas_count }}</span>
                        </td>
                        <td class="pe-4 text-end">
                            <a href="{{ route('owner.planes.edit', $plan) }}" class="btn btn-sm btn-outline-primary fw-semibold rounded-3">Editar</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="text-center py-5 text-muted">
                            <div style="font-size: 3rem; opacity: 0.5;">👑</div>
                            Aún no has creado ningún plan de suscripción.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
