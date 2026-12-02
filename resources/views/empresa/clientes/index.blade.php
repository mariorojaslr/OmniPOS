@extends('layouts.empresa')

@section('content')

<div class="container-fluid py-3">

    {{-- =========================================================
       CABECERA
    ========================================================== --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h2 class="fw-bold mb-0">Clientes</h2>
            <small class="text-muted">Gestión de clientes y cuentas corrientes</small>
        </div>

        <div class="d-flex gap-2 flex-wrap justify-content-end">
            {{-- BOTONES DE EXCEL (PROMINENTES) --}}
            <a href="{{ route('empresa.clientes.export') }}" class="btn btn-success shadow-sm rounded-pill px-4 d-flex align-items-center gap-2" style="font-size:0.85rem; font-weight:800;">
                <i class="bi bi-file-earmark-excel fs-5"></i> EXPORTAR EXCEL
            </a>
            <button type="button" class="btn btn-info text-white shadow-sm rounded-pill px-4 d-flex align-items-center gap-2" style="font-size:0.85rem; font-weight:800;" data-bs-toggle="modal" data-bs-target="#importModalClientes">
                <i class="bi bi-cloud-arrow-up fs-5"></i> IMPORTAR EXCEL
            </button>

            <div class="vr mx-2 opacity-10"></div>

            <a href="{{ route('empresa.clientes.create') }}" class="btn btn-primary shadow-lg rounded-pill px-4 d-flex align-items-center gap-2" style="font-size:0.85rem; font-weight:800; background: linear-gradient(45deg, #2563eb, #1d4ed8);">
                <i class="bi bi-plus-circle-fill"></i> NUEVO CLIENTE
            </a>
        </div>
    </div>

    {{-- MODAL IMPORTACIÓN CLIENTES --}}
    <div class="modal fade" id="importModalClientes" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form action="{{ route('empresa.clientes.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Importar Clientes</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="alert alert-info small">
                            Suba un archivo CSV con separador de campos <strong>";" (punto y coma)</strong> para actualizar o crear clientes.
                            El sistema detectará duplicados por <strong>DNI/CUIT</strong> o <strong>Email</strong>.
                        </div>
                        <input type="file" name="csv_file" class="form-control" accept=".csv" required>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <button type="submit" class="btn btn-primary">Subir y Procesar</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- =========================================================
       BUSCADOR + PAGINADO
    ========================================================== --}}
    <div class="card shadow-sm border-0 mb-3">
        <div class="card-body d-flex flex-wrap gap-2 align-items-center">

            <input type="text"
                   id="buscarCliente"
                   class="form-control"
                   placeholder="Buscar cliente..."
                   style="max-width:300px"
                   autocomplete="off">

            <select id="perPage" class="form-select" style="width:auto">
                @foreach([5,10,15,20,25,50,100] as $n)
                    <option value="{{ $n }}" {{ request('perPage',15)==$n?'selected':'' }}>
                        {{ $n }} por página
                    </option>
                @endforeach
            </select>

        </div>
    </div>

    {{-- =========================================================
       TABLA DE CLIENTES
    ========================================================== --}}
    <div class="card shadow-sm border-0">
        <div class="card-body p-0">

            <div class="table-responsive">
                <table class="table align-middle mb-0 table-fixed">
                    <thead class="table-light">
                        <tr>
                            <th>Nombre</th>
                            <th>Email</th>
                            <th>Teléfono</th>
                            <th>Documento</th>
                            <th>Condición</th>
                            <th>Límite crédito</th>
                            <th>Estado</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>

                    <tbody id="tablaClientes">

                        @foreach($clientes as $i => $c)
                        <tr class="{{ $i % 2 == 0 ? 'fila-blanca' : 'fila-celeste' }} cliente-row">

                            <td class="fw-semibold text-nowrap">
                                {{ $c->name }}
                                @if($c->is_affiliate)
                                    <span class="ms-1 badge rounded-pill bg-info text-dark" style="font-size: 0.6rem;" title="Afiliado Med Plus">
                                        <i class="bi bi-heart-pulse-fill"></i> MED+
                                    </span>
                                @endif
                            </td>
                            <td class="text-nowrap">{{ $c->email }}</td>
                            <td class="text-nowrap">{{ $c->phone }}</td>
                            <td class="text-nowrap">{{ $c->document }}</td>

                            <td class="text-nowrap">
                                {{ ucfirst(str_replace('_',' ',$c->type)) }}
                            </td>

                            <td class="text-nowrap">
                                ${{ number_format($c->credit_limit ?? 0,2) }}
                            </td>

                            <td>
                                @if($c->active)
                                    <span class="badge bg-success">Activo</span>
                                @else
                                    <span class="badge bg-secondary">Inactivo</span>
                                @endif
                            </td>

                            {{-- ================= ACCIONES ================= --}}
                            <td class="text-end text-nowrap">

                                @if($c->document !== 'CF')

                                    <a href="{{ route('empresa.clientes.edit',$c->id) }}"
                                       class="btn btn-sm btn-outline-primary">
                                       Editar
                                    </a>

                                    <a href="{{ route('empresa.clientes.show',$c->id) }}"
                                       class="btn btn-sm btn-outline-success">
                                       Cuenta corriente
                                    </a>

                                    @php
                                        $token = $c->portalToken?->token;
                                        if (!$token) {
                                            $tokenObj = \App\Models\ClientPortalToken::firstOrCreate(
                                                ['client_id' => $c->id, 'empresa_id' => $c->empresa_id],
                                                ['token' => \Illuminate\Support\Str::random(40)]
                                            );
                                            $token = $tokenObj->token;
                                        }
                                        $urlComercial = route('client.portal', $token);
                                        $urlSalud = route('client.health_portal', $token);
                                        $phoneClean = preg_replace('/[^0-9]/', '', $c->phone ?? '');
                                        if (strlen($phoneClean) === 10) $phoneClean = '549' . $phoneClean;
                                        $msgWsp = urlencode("Hola {$c->name}, te compartimos el acceso a tus portales:\n\n📅 Portal de Turnos y Actividades: {$urlSalud}\n💳 Portal Comercial y Pagos: {$urlComercial}");
                                        $linkWsp = !empty($phoneClean) ? "https://api.whatsapp.com/send?phone={$phoneClean}&text={$msgWsp}" : null;
                                    @endphp

                                    <div class="btn-group btn-group-sm portal-dropdown-group">
                                        <button type="button" class="btn btn-sm btn-outline-info dropdown-toggle fw-bold" data-bs-toggle="dropdown" data-bs-popper-config='{"strategy":"fixed"}' aria-expanded="false">
                                            <i class="bi bi-box-arrow-up-right me-1"></i> Portales
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end shadow-lg border portal-dropdown-menu" style="z-index: 1085; min-width: 245px;">
                                            <li><h6 class="dropdown-header x-small text-uppercase">Acceso del Paciente</h6></li>
                                            <li>
                                                <a class="dropdown-item" href="{{ $urlSalud }}" target="_blank">
                                                    <i class="bi bi-calendar-heart-fill text-primary me-2"></i> Portal Turnos y Actividades
                                                </a>
                                            </li>
                                            <li>
                                                <a class="dropdown-item" href="{{ $urlComercial }}" target="_blank">
                                                    <i class="bi bi-receipt text-success me-2"></i> Portal Comercial y Pagos
                                                </a>
                                            </li>
                                            @if($linkWsp)
                                                <li><hr class="dropdown-divider"></li>
                                                <li>
                                                    <a class="dropdown-item text-success fw-bold" href="{{ $linkWsp }}" target="_blank">
                                                        <i class="bi bi-whatsapp me-2"></i> Enviar Portales por WhatsApp
                                                    </a>
                                                </li>
                                            @endif
                                        </ul>
                                    </div>

                                    @if($c->lat && $c->lng)
                                        <a href="https://www.google.com/maps?q={{ $c->lat }},{{ $c->lng }}"
                                           target="_blank"
                                           class="btn btn-sm btn-dark"
                                           title="Ver en Google Maps">
                                           📍 GPS
                                        </a>
                                    @endif

                                @else

                                    <span class="badge bg-secondary">
                                        Cliente del sistema
                                    </span>

                                @endif

                            </td>

                        </tr>
                        @endforeach

                    </tbody>
                </table>
            </div>

            {{-- PAGINADOR --}}
            <div class="p-3 d-flex justify-content-end w-100">
                {{ $clientes->appends(request()->query())->links('pagination::bootstrap-5') }}
            </div>

        </div>
    </div>
</div>

@endsection


{{-- =========================================================
   ESTILOS LOCALES
========================================================== --}}
@push('styles')
<style>

.table-fixed td, .table-fixed th {
    white-space: nowrap;
}

.fila-blanca {
    background: #ffffff;
}

.fila-celeste {
    background: #f2f8ff;
}

.cliente-row:hover {
    background: #e6f0ff;
}

mark {
    background: #fff3cd;
    padding: 0 2px;
}

</style>
@endpush


{{-- =========================================================
   BUSCADOR EN VIVO
========================================================== --}}
@section('scripts')

<script>

const input   = document.getElementById('buscarCliente');
const tabla   = document.getElementById('tablaClientes');
const perPage = document.getElementById('perPage');

const baseUrl = "{{ url('empresa/clientes') }}";

/* Cambio de paginado */
perPage.addEventListener('change',()=>{
    const q = input.value;
    window.location = `?perPage=${perPage.value}&q=${encodeURIComponent(q)}`;
});

/* Buscador dinámico */
input.addEventListener('input', function(){

    let q = this.value.trim();

    fetch(`?ajax=1&q=${encodeURIComponent(q)}&perPage=${perPage.value}`)
    .then(res=>res.json())
    .then(data=>{

        tabla.innerHTML='';

        data.forEach((c,i)=>{

            let nombre = c.name ?? '';
            
            if(q.length>0){
                const regex = new RegExp(`(${q})`,'gi');
                nombre = nombre.replace(regex, `<mark>$1</mark>`);
            }

            if(c.is_affiliate){
                nombre += ` <span class="ms-1 badge rounded-pill bg-info text-dark" style="font-size: 0.6rem;" title="Afiliado Med Plus"><i class="bi bi-heart-pulse-fill"></i> MED+</span>`;
            }

            let tipo = c.type
                ? c.type.replace('_',' ').replace(/\b\w/g,l=>l.toUpperCase())
                : '';

            let limite = c.credit_limit
                ? parseFloat(c.credit_limit).toFixed(2)
                : "0.00";

            let acciones = '';

            if(c.document !== 'CF'){
                acciones = `
                    <a href="${baseUrl}/${c.id}/edit"
                       class="btn btn-sm btn-outline-primary">Editar</a>
                    <a href="${baseUrl}/${c.id}"
                       class="btn btn-sm btn-outline-success">Cuenta corriente</a>
                    ${(c.lat && c.lng) ? `<a href="https://www.google.com/maps?q=${c.lat},${c.lng}" target="_blank" class="btn btn-sm btn-dark">📍 GPS</a>` : ''}
                `;
            } else {
                acciones = `<span class="badge bg-secondary">Cliente del sistema</span>`;
            }

            tabla.innerHTML += `
            <tr class="${i%2==0?'fila-blanca':'fila-celeste'} cliente-row">
                <td class="fw-semibold text-nowrap">${nombre}</td>
                <td class="text-nowrap">${c.email ?? ''}</td>
                <td class="text-nowrap">${c.phone ?? ''}</td>
                <td class="text-nowrap">${c.document ?? ''}</td>
                <td class="text-nowrap">${tipo}</td>
                <td class="text-nowrap">$${limite}</td>
                <td>
                    ${c.active
                        ? '<span class="badge bg-success">Activo</span>'
                        : '<span class="badge bg-secondary">Inactivo</span>'
                    }
                </td>
                <td class="text-end text-nowrap">${acciones}</td>
            </tr>`;
        });

    });

});

/* =========================================================
 * POSICIONAMIENTO FLOTANTE DE MENÚS "PORTALES" FUERA DE LA TABLA
 * Evita que el borde/scroll de .table-responsive corte las opciones
 * ========================================================= */
document.addEventListener('shown.bs.dropdown', function (event) {
    const toggleBtn = event.target;
    const group = toggleBtn.closest('.portal-dropdown-group');
    if (!group) return;

    const menu = group.querySelector('.portal-dropdown-menu');
    if (!menu) return;

    // Guardar referencia del contenedor original para devolverlo al cerrar
    menu._originalParent = group;
    document.body.appendChild(menu);

    const btnRect = toggleBtn.getBoundingClientRect();
    const menuRect = menu.getBoundingClientRect();
    const espacioAbajo = window.innerHeight - btnRect.bottom;

    // Calcular posición fija exacta (abre hacia arriba si no entra abajo)
    let topPos = btnRect.bottom + 6;
    if (espacioAbajo < menuRect.height + 12 && btnRect.top > menuRect.height + 12) {
        topPos = btnRect.top - menuRect.height - 6;
    }

    let leftPos = btnRect.right - menuRect.width;
    if (leftPos < 10) leftPos = 10;

    menu.style.position = 'fixed';
    menu.style.inset = 'auto';
    menu.style.top = topPos + 'px';
    menu.style.left = leftPos + 'px';
    menu.style.transform = 'none';
    menu.style.zIndex = '99999';
});

document.addEventListener('hide.bs.dropdown', function (event) {
    const toggleBtn = event.target;
    const group = toggleBtn.closest('.portal-dropdown-group');
    if (!group) return;

    // Devolver cualquier menú flotante de este botón a su contenedor original
    document.querySelectorAll('body > .portal-dropdown-menu').forEach(menu => {
        if (menu._originalParent === group) {
            menu.style.position = '';
            menu.style.inset = '';
            menu.style.top = '';
            menu.style.left = '';
            menu.style.transform = '';
            group.appendChild(menu);
        }
    });
});

</script>

@endsection
