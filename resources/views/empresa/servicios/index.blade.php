@extends('layouts.empresa')

@section('content')
<div class="container-fluid px-4 pb-5">

    <div class="d-flex justify-content-between align-items-center mb-4 mt-3 flex-wrap gap-3">
        <div>
            <h2 class="fw-bold text-dark mb-0">🏥 Configuración de Especialidades & Prestaciones</h2>
            <p class="text-muted small mb-0">Gestione los aranceles, duración de turnos y comisiones médicas de su clínica.</p>
        </div>
        <button class="btn btn-primary fw-bold rounded-pill px-4 shadow-sm" style="background: linear-gradient(135deg, #2563eb, #1d4ed8); border: none;" onclick="abrirNuevoServicio()">
            <i class="bi bi-plus-lg me-2"></i> NUEVA PRESTACIÓN / SERVICIO
        </button>
    </div>

    @php
        // Construir listado ordenado de especialidades con su conteo real de prestaciones para los filtros
        $conteoPorCategoria = [];
        foreach ($servicios as $srv) {
            $catNombre = trim((string) ($srv->categoria ?? ''));
            $claveCat = $catNombre !== '' ? mb_strtolower($catNombre) : '__sin_categoria__';
            if (!isset($conteoPorCategoria[$claveCat])) {
                $conteoPorCategoria[$claveCat] = [
                    'key'   => $claveCat,
                    'label' => $catNombre !== '' ? mb_strtoupper($catNombre) : 'SIN CATEGORÍA',
                    'raw'   => $catNombre,
                    'count' => 0,
                ];
            }
            $conteoPorCategoria[$claveCat]['count']++;
        }
        ksort($conteoPorCategoria);
    @endphp

    {{-- BARRA DE FILTROS POR ESPECIALIDAD Y BUSCADOR INSTANTÁNEO --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4 p-3 p-md-4">
        <div class="row g-3 align-items-center mb-3">
            <div class="col-lg-5 col-md-6">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-primary"></i></span>
                    <input type="text" id="filtroTextoServicio" class="form-control border-start-0" placeholder="Buscar prestación, práctica o especialidad..." oninput="aplicarFiltrosServicios()">
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <select id="filtroSelectEspecialidad" class="form-select fw-semibold" onchange="seleccionarEspecialidadDesdeSelect(this.value)">
                    <option value="todas">Todas las especialidades ({{ $servicios->count() }})</option>
                    @foreach($conteoPorCategoria as $cat)
                        <option value="{{ $cat['key'] }}">{{ $cat['label'] }} ({{ $cat['count'] }})</option>
                    @endforeach
                </select>
            </div>
            <div class="col-lg-3 col-md-12 d-flex justify-content-lg-end align-items-center gap-2">
                <span id="contadorServiciosVisibles" class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 rounded-pill px-3 py-2 fw-bold small">
                    Mostrando {{ $servicios->count() }} de {{ $servicios->count() }}
                </span>
                <button type="button" id="btnLimpiarFiltrosServicios" class="btn btn-sm btn-outline-secondary rounded-pill px-3 fw-bold d-none" onclick="limpiarFiltrosServicios()">
                    <i class="bi bi-x-lg me-1"></i>Limpiar
                </button>
            </div>
        </div>

        {{-- PASTILLAS CLICABLES POR ESPECIALIDAD EN 1 CLIC --}}
        <div class="d-flex flex-wrap gap-2" id="chipsEspecialidadesServicios">
            <button type="button" class="btn btn-sm btn-primary rounded-pill px-3 fw-bold chip-esp-servicio" data-esp="todas" onclick="seleccionarEspecialidadChip('todas', this)">
                Todas <span class="badge bg-white text-primary ms-1 rounded-pill">{{ $servicios->count() }}</span>
            </button>
            @foreach($conteoPorCategoria as $cat)
                <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3 fw-semibold chip-esp-servicio" data-esp="{{ $cat['key'] }}" data-raw="{{ $cat['raw'] }}" onclick="seleccionarEspecialidadChip('{{ addslashes($cat['key']) }}', this)">
                    {{ $cat['label'] }} <span class="badge bg-secondary bg-opacity-25 text-dark ms-1 rounded-pill">{{ $cat['count'] }}</span>
                </button>
            @endforeach
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table align-middle mb-0" id="tablaServiciosEspecialidades">
                <thead class="bg-light">
                    <tr class="x-small text-muted text-uppercase">
                        <th class="ps-4 py-3">Categoría / Especialidad</th>
                        <th class="py-3">Práctica / Prestación</th>
                        <th class="py-3 text-center">Duración</th>
                        <th class="py-3 text-end">Precio</th>
                        <th class="py-3 text-center">Comisión Médica</th>
                        <th class="py-3 text-center" width="80">Editar</th>
                        <th class="py-3 text-center pe-4" width="80">Borrar</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($servicios as $s)
                        @php
                            $catKeyRow = trim((string) ($s->categoria ?? '')) !== '' ? mb_strtolower(trim((string) $s->categoria)) : '__sin_categoria__';
                            $searchRow = mb_strtolower(trim(($s->categoria ?? '') . ' ' . ($s->nombre ?? '')));
                        @endphp
                        <tr class="fila-servicio-item" data-esp="{{ $catKeyRow }}" data-search="{{ $searchRow }}">
                            <td class="ps-4">
                                @if($s->categoria)
                                    <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-bold" style="font-size: 0.7rem; cursor: pointer;" title="Filtrar por {{ $s->categoria }}" onclick="seleccionarEspecialidadPorClave('{{ addslashes($catKeyRow) }}')">
                                        {{ strtoupper($s->categoria) }}
                                    </span>
                                @else
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary px-3 py-2 rounded-pill fw-bold" style="font-size: 0.7rem;">
                                        SIN CATEGORÍA
                                    </span>
                                @endif
                            </td>
                            <td class="fw-bold text-dark">{{ $s->nombre }}</td>
                            <td class="text-center small">{{ $s->duracion_minutos }} min</td>
                            <td class="text-end fw-bold text-success">$ {{ number_format($s->precio, 0, ',', '.') }}</td>
                            <td class="text-center">
                                <span class="fw-bold text-muted small">{{ number_format($s->comision_porcentaje, 1) }}%</span>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-sm text-dark border-0" onclick="editarServicio({{ $s }})" title="Editar">
                                    <i class="bi bi-pencil-square fs-5 text-primary"></i>
                                </button>
                            </td>
                            <td class="text-center pe-4">
                                <form action="{{ route('empresa.servicios.destroy', $s->id) }}" method="POST" class="d-inline m-0">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm text-danger border-0" onclick="return confirm('¿Eliminar servicio?')" title="Borrar">
                                        <i class="bi bi-trash fs-5"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">No hay prestaciones ni servicios configurados.</td>
                        </tr>
                    @endforelse
                    {{-- Fila informativa cuando el filtro no arroja coincidencias --}}
                    <tr id="filaSinResultadosServicios" class="d-none">
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="bi bi-funnel fs-2 d-block mb-2 opacity-50"></i>
                            No se encontraron prestaciones para la especialidad o búsqueda seleccionada.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- MODAL CREAR/EDITAR --}}
<div class="modal fade" id="modalServicio" tabindex="-1">
    <div class="modal-dialog">
        <form id="formServicio" action="{{ route('empresa.servicios.store') }}" method="POST" class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            @csrf
            <div style="height: 6px; background: linear-gradient(90deg, #2563eb, #10b981);"></div>
            <div id="methodField"></div>
            <div class="modal-header border-0 p-4 pb-0">
                <h5 class="modal-title fw-bold text-dark" id="tituloModal">Nueva Práctica / Servicio</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3">
                    <label class="form-label fw-bold small text-secondary">Categoría / Especialidad</label>
                    <div class="input-group">
                        <select name="categoria" id="categoria" class="form-select border-slate" required>
                            <option value="">-- Seleccione una Especialidad --</option>
                            @foreach($especialidades as $esp)
                                <option value="{{ $esp->nombre }}">{{ $esp->nombre }}</option>
                            @endforeach
                        </select>
                        <a href="{{ route('empresa.especialidades.index') }}" class="btn btn-outline-secondary d-flex align-items-center" title="Gestionar Especialidades">
                            <i class="bi bi-gear-fill"></i>
                        </a>
                    </div>
                    <small class="text-muted x-small">Haga clic en el engranaje para crear o editar la lista de especialidades.</small>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold small text-secondary">Nombre de la Práctica / Servicio</label>
                    <input type="text" name="nombre" id="nombre" class="form-control border-slate" placeholder="Ej: Consulta Médica General, Ecografía" required>
                </div>
                <div class="row g-3">
                    <div class="col-6">
                        <label class="form-label fw-bold small text-secondary">Precio de Venta ($)</label>
                        <input type="number" name="precio" id="precio" step="0.01" class="form-control border-slate" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-bold small text-secondary">Duración (min)</label>
                        <input type="number" name="duracion_minutos" id="duracion_minutos" class="form-control border-slate" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-bold small text-secondary">Comisión para el Profesional (%)</label>
                        <div class="input-group">
                            <input type="number" name="comision_porcentaje" id="comision_porcentaje" step="0.1" class="form-control border-slate" required>
                            <span class="input-group-text bg-light">%</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 p-4 pt-0">
                <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold" style="background: linear-gradient(135deg, #2563eb, #1d4ed8); border: none;">GUARDAR SERVICIO</button>
            </div>
        </form>
    </div>
</div>

<script>
    // Estado actual del filtro de especialidad seleccionado
    let especialidadActivaServicios = 'todas';

    /**
     * Filtra la tabla de prestaciones en tiempo real combinando especialidad y texto buscado.
     */
    function aplicarFiltrosServicios() {
        const texto = (document.getElementById('filtroTextoServicio')?.value || '').trim().toLowerCase();
        const filas = document.querySelectorAll('.fila-servicio-item');
        const total = filas.length;
        let visibles = 0;

        filas.forEach(tr => {
            const espFila = tr.getAttribute('data-esp') || '';
            const textoFila = tr.getAttribute('data-search') || '';
            const coincideEsp = (especialidadActivaServicios === 'todas' || espFila === especialidadActivaServicios);
            const coincideTexto = (texto === '' || textoFila.includes(texto));

            if (coincideEsp && coincideTexto) {
                tr.classList.remove('d-none');
                visibles++;
            } else {
                tr.classList.add('d-none');
            }
        });

        // Actualizar contador visible y botón de limpieza
        const contador = document.getElementById('contadorServiciosVisibles');
        if (contador) {
            contador.textContent = `Mostrando ${visibles} de ${total}`;
        }

        const btnLimpiar = document.getElementById('btnLimpiarFiltrosServicios');
        if (btnLimpiar) {
            const hayFiltro = (especialidadActivaServicios !== 'todas' || texto !== '');
            btnLimpiar.classList.toggle('d-none', !hayFiltro);
        }

        const filaVacia = document.getElementById('filaSinResultadosServicios');
        if (filaVacia) {
            filaVacia.classList.toggle('d-none', !(total > 0 && visibles === 0));
        }
    }

    /**
     * Activa un chip de especialidad y sincroniza el desplegable.
     */
    function seleccionarEspecialidadChip(clave, btn) {
        especialidadActivaServicios = clave;

        document.querySelectorAll('.chip-esp-servicio').forEach(b => {
            b.classList.remove('btn-primary', 'fw-bold');
            b.classList.add('btn-outline-secondary', 'fw-semibold');
        });
        if (btn) {
            btn.classList.remove('btn-outline-secondary', 'fw-semibold');
            btn.classList.add('btn-primary', 'fw-bold');
        }

        const sel = document.getElementById('filtroSelectEspecialidad');
        if (sel) sel.value = clave;

        aplicarFiltrosServicios();
    }

    function seleccionarEspecialidadDesdeSelect(clave) {
        const chip = document.querySelector(`.chip-esp-servicio[data-esp="${CSS.escape(clave)}"]`);
        seleccionarEspecialidadChip(clave, chip);
    }

    function seleccionarEspecialidadPorClave(clave) {
        seleccionarEspecialidadDesdeSelect(clave);
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function limpiarFiltrosServicios() {
        const inp = document.getElementById('filtroTextoServicio');
        if (inp) inp.value = '';
        seleccionarEspecialidadDesdeSelect('todas');
    }

    /**
     * Abre el modal en modo alta limpia (preseleccionando la especialidad filtrada si corresponde).
     */
    function abrirNuevoServicio() {
        const form = document.getElementById('formServicio');
        form.action = '{{ route("empresa.servicios.store") }}';
        document.getElementById('methodField').innerHTML = '';
        document.getElementById('tituloModal').innerText = 'Nueva Práctica / Servicio';
        form.reset();

        if (especialidadActivaServicios !== 'todas' && especialidadActivaServicios !== '__sin_categoria__') {
            const chipActivo = document.querySelector(`.chip-esp-servicio[data-esp="${CSS.escape(especialidadActivaServicios)}"]`);
            const rawCat = chipActivo?.getAttribute('data-raw') || '';
            if (rawCat) {
                document.getElementById('categoria').value = rawCat;
            }
        }

        new bootstrap.Modal(document.getElementById('modalServicio')).show();
    }

    function editarServicio(servicio) {
        const form = document.getElementById('formServicio');
        form.action = `/empresa/servicios/${servicio.id}`;
        document.getElementById('methodField').innerHTML = '<input type="hidden" name="_method" value="PUT">';
        document.getElementById('tituloModal').innerText = 'Editar Servicio';
        
        document.getElementById('categoria').value = servicio.categoria;
        document.getElementById('nombre').value = servicio.nombre;
        document.getElementById('precio').value = servicio.precio;
        document.getElementById('duracion_minutos').value = servicio.duracion_minutos;
        document.getElementById('comision_porcentaje').value = servicio.comision_porcentaje;
        
        new bootstrap.Modal(document.getElementById('modalServicio')).show();
    }
</script>
@endsection
