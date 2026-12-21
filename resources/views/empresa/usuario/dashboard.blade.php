@extends('layouts.empresa')

@section('content')

@php
$config = $empresa->configuracion ?? null;
$primary   = $config->color_primario   ?? '#2563eb';
$secondary = $config->color_secundario ?? '#16a34a';
@endphp

<style>
/* =========================================================
   GLASSMORPHISM PREMIUM - EMPLEADO/CAJERO DASHBOARD
========================================================= */

.dashboard-container {
    width: 100%;
    max-width: 1400px;
    margin: auto;
    padding-bottom: 2rem;
}

/* Fondo para el empleado, un poco más relajado y brillante */
.cajero-bg {
    position: fixed;
    top: 0; left: 0; right: 0; bottom: 0;
    z-index: -1;
    background: radial-gradient(circle at 80% 10%, {{ $secondary }}15, transparent 40%),
                radial-gradient(circle at 20% 90%, {{ $primary }}15, transparent 40%),
                radial-gradient(circle at 50% 50%, rgba(var(--bs-primary-rgb), 0.05), transparent 50%);
    animation: bgFloat 10s infinite alternate ease-in-out;
}

@keyframes bgFloat {
    0% { transform: scale(1) translate(0,0); }
    100% { transform: scale(1.05) translate(-15px, 15px); }
}

.header-title {
    font-weight: 800;
    letter-spacing: -0.5px;
    text-shadow: 0 2px 10px rgba(0,0,0,0.05);
}

.glass-panel-user {
    background: rgba(var(--bs-body-bg-rgb), 0.65);
    backdrop-filter: blur(25px);
    -webkit-backdrop-filter: blur(25px);
    border: 1px solid rgba(128, 128, 128, 0.15);
    border-radius: 20px;
    padding: 1.8rem;
    box-shadow: 0 10px 30px -10px rgba(0,0,0,0.08);
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    height: 100%;
    position: relative;
    overflow: hidden;
}

.glass-panel-user::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0; height: 4px;
    background: linear-gradient(90deg, {{ $primary }}, {{ $secondary }});
    opacity: 0;
    transition: opacity 0.3s ease;
}

.glass-panel-user:hover {
    transform: translateY(-8px) scale(1.02);
    box-shadow: 0 20px 40px -10px rgba(0,0,0,0.12);
}

.glass-panel-user:hover::before {
    opacity: 1;
}

.stat-label-user {
    font-size: 0.95rem;
    font-weight: 600;
    color: #6c757d;
    margin-bottom: 0.5rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.stat-value-user {
    font-size: 2.8rem;
    font-weight: 800;
    line-height: 1.1;
    letter-spacing: -1.5px;
    background: linear-gradient(135deg, {{ $primary }}, {{ $secondary }});
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    display: inline-block;
}

/* Cajas de atajos directos */
.shortcut-box {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 2.5rem 1rem;
    border-radius: 20px;
    background: rgba(var(--bs-body-bg-rgb), 0.5);
    backdrop-filter: blur(10px);
    border: 1px dashed rgba(128, 128, 128, 0.3);
    color: var(--bs-body-color);
    text-decoration: none;
    transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
    position: relative;
    overflow: hidden;
}

.shortcut-box::after {
    content: '';
    position: absolute;
    top: 50%; left: 50%;
    width: 0; height: 0;
    background: rgba(var(--bs-primary-rgb), 0.05);
    border-radius: 50%;
    transform: translate(-50%, -50%);
    transition: width 0.4s ease, height 0.4s ease;
    z-index: -1;
}

.shortcut-box:hover::after {
    width: 300px;
    height: 300px;
}

.shortcut-box:hover {
    border-color: {{ $primary }};
    border-style: solid;
    transform: translateY(-5px);
    box-shadow: 0 15px 30px -10px rgba(var(--bs-primary-rgb), 0.2);
}

.shortcut-icon {
    font-size: 3rem;
    margin-bottom: 15px;
    transition: transform 0.3s ease;
}

.shortcut-box:hover .shortcut-icon {
    transform: scale(1.15) rotate(5deg);
}

.progress-container {
    background: rgba(128,128,128,0.1);
    border-radius: 10px;
    height: 8px;
    width: 100%;
    overflow: hidden;
    margin-top: 15px;
}

.progress-bar {
    height: 100%;
    background: linear-gradient(90deg, {{ $primary }}, {{ $secondary }});
    border-radius: 10px;
    transition: width 1s ease-in-out;
}
</style>

{{-- Fondo inyectado --}}
<div class="cajero-bg"></div>

@if(!empty($esSalud) && $esSalud)
    {{-- =====================================================================
         ESTACIÓN PROFESIONAL CLÍNICA / ODONTOLÓGICA / RECEPCIÓN
         Se adapta automáticamente a la especialidad del usuario logueado
    ====================================================================== --}}
    @php
        $usuario = auth()->user();
        $espEfectiva = $usuario->especialidad_clinica_efectiva ?? 'clinica_general';
        $espLabel = $usuario->especialidad_clinica_label ?? 'Clínica Médica General';
        $esOdontoUser = ($espEfectiva === 'odontologia');
        $esCardioUser = ($espEfectiva === 'cardiologia');
        $esKineUser   = ($espEfectiva === 'kinesiologia');
        $iconoEsp = $esRecepcion ? '🏢' : ($esOdontoUser ? '🦷' : ($esCardioUser ? '🫀' : ($esKineUser ? '🏃' : '🩺')));
        $pasarelas = is_array($empresa->config_pasarelas) ? $empresa->config_pasarelas : [];
        $codigoTv = !empty($pasarelas['tv_code']) ? $pasarelas['tv_code'] : $empresa->slug;
    @endphp

    <div class="dashboard-container px-3 px-md-4 pt-3">

        {{-- CABECERA DE CONSULTORIO / ESTACIÓN --}}
        <div class="mb-4 d-flex justify-content-between align-items-center flex-wrap gap-3 glass-panel-user p-4" style="height: auto;">
            <div>
                <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 rounded-pill px-3 py-1 fw-bold mb-2">
                    {{ $iconoEsp }} {{ $esRecepcion ? 'Recepción & Admisión' : $espLabel }}
                    @if($usuario->consultorio) · {{ $usuario->consultorio }} @endif
                </span>
                <h2 class="header-title mb-1 text-dark">
                    Hola, <span style="background: linear-gradient(135deg, {{ $primary }}, {{ $secondary }}); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">{{ $usuario->name }}</span>
                </h2>
                <p class="text-muted mb-0">
                    @if($esRecepcion)
                        Estación de admisión, agenda de turnos, cobro de coseguros y sala de espera en <strong>{{ $empresa->nombre_comercial }}</strong>.
                    @elseif($esOdontoUser)
                        Tu consultorio dental en <strong>{{ $empresa->nombre_comercial }}</strong>. Odontograma interactivo FDI, recetas y pacientes del día.
                    @else
                        Tu consultorio en <strong>{{ $empresa->nombre_comercial }}</strong>. Historia Clínica Electrónica, recetas y pacientes del día.
                    @endif
                </p>
            </div>

            <div class="d-flex flex-wrap gap-2">
                @if(!$esRecepcion)
                    <a href="{{ route('empresa.medical_records.create') }}" class="btn text-white shadow px-4 py-2 fw-bold rounded-pill"
                       style="background: linear-gradient(135deg, {{ $primary }}, {{ $secondary }});">
                        {{ $esOdontoUser ? '🦷 Abrir Odontograma / Consulta' : '🩺 Nueva Evolución Clínica' }}
                    </a>
                @else
                    <a href="{{ route('empresa.recepcion.index') }}" class="btn btn-success shadow px-4 py-2 fw-bold rounded-pill">
                        🏢 Abrir Hub de Recepción
                    </a>
                    <a href="{{ route('empresa.turnos.create') }}" class="btn btn-primary shadow px-4 py-2 fw-bold rounded-pill">
                        📅 Agendar Turno
                    </a>
                @endif
            </div>
        </div>

        {{-- INDICADORES OPERATIVOS DEL DÍA --}}
        <div class="row g-3 mb-4">
            <div class="col-md-4 col-sm-6">
                <div class="glass-panel-user text-center p-4">
                    <div class="stat-label-user">{{ $esRecepcion ? 'Turnos de Hoy (Clínica)' : 'Mis Turnos de Hoy' }}</div>
                    <div class="stat-value-user">{{ $turnosHoy->count() }}</div>
                </div>
            </div>
            <div class="col-md-4 col-sm-6">
                <div class="glass-panel-user text-center p-4">
                    <div class="stat-label-user">{{ $esRecepcion ? 'Cobros / Coseguros Hoy' : 'Atenciones Registradas Hoy' }}</div>
                    <div class="stat-value-user">
                        {{ $esRecepcion ? '$' . number_format($ventasHoy, 0, '.', ',') : $evolucionesHoy }}
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-sm-12">
                <div class="glass-panel-user text-center p-4">
                    <div class="stat-label-user">{{ $esRecepcion ? 'Operaciones de Caja (Mes)' : 'Atenciones del Mes' }}</div>
                    <div class="stat-value-user">
                        {{ $esRecepcion ? $cantidadVentasMes : $evolucionesMes }}
                    </div>
                </div>
            </div>
        </div>

        {{-- AGENDA DE PACIENTES DE HOY CON ACCIONES EN 1 CLIC --}}
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4 bg-white">
            <div class="card-header bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold text-dark mb-0">
                    <i class="bi bi-calendar2-check-fill text-primary me-2"></i>
                    {{ $esRecepcion ? 'Agenda de Turnos de Hoy — Toda la Clínica' : 'Mis Pacientes Programados para Hoy' }}
                </h5>
                <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-1 fw-bold">{{ now()->format('d/m/Y') }}</span>
            </div>
            <div class="card-body p-0">
                @if($turnosHoy->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr class="small text-uppercase text-muted">
                                    <th class="ps-4">Hora</th>
                                    <th>Paciente / Obra Social</th>
                                    <th>Práctica / Profesional</th>
                                    <th>Estado</th>
                                    <th class="text-end pe-4">Acciones Rápidas</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($turnosHoy as $t)
                                    <tr>
                                        <td class="ps-4 fw-bold text-primary text-nowrap">
                                            {{ \Carbon\Carbon::parse($t->hora_inicio)->format('H:i') }} hs
                                        </td>
                                        <td>
                                            <div class="fw-bold text-dark">{{ $t->cliente?->name ?? $t->cliente_nombre_manual ?? 'Paciente' }}</div>
                                            <small class="text-muted">
                                                {{ $t->obraSocial?->nombre ?? 'Particular' }}
                                                @if($t->nro_afiliado_os) · Afil: {{ $t->nro_afiliado_os }} @endif
                                            </small>
                                        </td>
                                        <td>
                                            <div class="small fw-semibold text-dark">{{ $t->servicio?->nombre ?? 'Consulta' }}</div>
                                            <small class="text-muted">{{ $t->user?->name ?? 'Sin asignar' }}</small>
                                        </td>
                                        <td>
                                            @if($t->estado_cola === 'sala_espera')
                                                <span class="badge bg-warning text-dark rounded-pill px-2 py-1 fw-bold">⏳ En Sala de Espera</span>
                                            @elseif($t->estado_cola === 'llamado')
                                                <span class="badge bg-info text-dark rounded-pill px-2 py-1 fw-bold">📢 Llamado en TV</span>
                                            @elseif($t->estado_cola === 'en_consulta')
                                                <span class="badge bg-primary text-white rounded-pill px-2 py-1 fw-bold">🩺 En Consulta</span>
                                            @elseif($t->estado === 'confirmado')
                                                <span class="badge bg-success text-white rounded-pill px-2 py-1 fw-bold">✅ Atendido</span>
                                            @else
                                                <span class="badge bg-secondary-subtle text-secondary rounded-pill px-2 py-1 fw-bold">Pendiente</span>
                                            @endif
                                        </td>
                                        <td class="text-end pe-4 text-nowrap">
                                            @if(!$esRecepcion && $t->client_id)
                                                <button type="button" class="btn btn-sm btn-outline-warning text-dark fw-bold rounded-pill" onclick="llamarPacienteTv({{ $t->id }}, this)" title="Anunciar paciente en el televisor de sala">
                                                    📢 Llamar TV
                                                </button>
                                                <a href="{{ route('empresa.medical_records.create', ['patient_id' => $t->client_id]) }}" class="btn btn-sm btn-primary fw-bold rounded-pill ms-1">
                                                    {{ $esOdontoUser ? '🦷 Atender' : '🩺 Atender' }}
                                                </a>
                                                <a href="{{ route('empresa.medical_records.patient_history', $t->client_id) }}" class="btn btn-sm btn-outline-secondary rounded-pill ms-1">
                                                    HCE
                                                </a>
                                            @else
                                                @if(!$t->venta_id && ($usuario->can_sell || $esRecepcion))
                                                    <a href="{{ route('empresa.turnos.checkout', $t->id) }}" class="btn btn-sm btn-success fw-bold rounded-pill">
                                                        💳 Cobrar Coseguro
                                                    </a>
                                                @elseif($t->venta_id)
                                                    <span class="badge bg-success-subtle text-success rounded-pill px-2 py-1">Cobrado</span>
                                                @endif
                                                @if($t->client_id)
                                                    <a href="{{ route('empresa.medical_records.patient_history', $t->client_id) }}" class="btn btn-sm btn-outline-primary rounded-pill ms-1">
                                                        HCE
                                                    </a>
                                                @endif
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-calendar2-heart fs-1 opacity-25 d-block mb-2"></i>
                        <p class="fw-semibold mb-1">No hay turnos agendados para hoy todavía.</p>
                        <small>Podés atender un paciente espontáneo desde <strong>{{ $esOdontoUser ? 'Abrir Odontograma / Consulta' : 'Nueva Evolución Clínica' }}</strong> o agendar desde la Agenda.</small>
                    </div>
                @endif
            </div>
        </div>

        {{-- BUSCADOR LIBRE DE PACIENTES SIN TURNO (REVISIÓN NOCTURNA / ATENCIÓN ESPONTÁNEA) --}}
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4 bg-white" style="border-left: 5px solid #0ea5e9 !important;">
            <div class="card-body p-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <div>
                        <h5 class="fw-bold text-dark mb-0">
                            <i class="bi bi-search-heart text-primary me-2"></i>Buscar Cualquier Paciente (Sin Turno / Revisión Libre)
                        </h5>
                        <p class="x-small text-muted mb-0">
                            Buscá por Nombre, DNI o Teléfono para revisar tranquilos estudios pasados, presión arterial, medicación o cargar una atención espontánea fuera de agenda.
                        </p>
                    </div>
                    <a href="{{ route('empresa.medical_records.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-bold">
                        Ver Padrón Completo
                    </a>
                </div>

                <div class="input-group mb-3">
                    <span class="input-group-text bg-white border-end-0 text-primary"><i class="bi bi-search"></i></span>
                    <input type="text" id="doctorQuickPatientSearch" class="form-control border-start-0 py-2"
                           placeholder="Escribí nombre, apellido o DNI del paciente para abrir su Historia Clínica al instante..."
                           oninput="buscarPacienteLibreMedico(this.value)">
                </div>

                <div id="doctorQuickPatientResults" class="row g-2">
                    @foreach($ultimosPacientes ?? [] as $pac)
                        <div class="col-md-6 col-xl-4">
                            <div class="p-3 rounded-3 border d-flex flex-column justify-content-between h-100" style="background: rgba(14, 165, 233, 0.04);">
                                <div class="mb-2">
                                    <div class="fw-bold text-dark">{{ $pac->name }}</div>
                                    <div class="x-small text-muted">
                                        DNI: {{ $pac->document ?? 'S/D' }} · {{ $pac->obraSocial?->nombre ?? 'Particular' }}
                                    </div>
                                    <div class="x-small text-muted mt-1">
                                        <span class="badge bg-primary-subtle text-primary rounded-pill">{{ $pac->medical_records_count ?? 0 }} evoluciones</span>
                                        @if($pac->latestMedicalRecord)
                                            <span class="ms-1">Última: {{ $pac->latestMedicalRecord->created_at->format('d/m/Y') }}</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="d-flex gap-2 mt-1">
                                    <a href="{{ route('empresa.medical_records.patient_history', $pac->id) }}" class="btn btn-sm btn-primary rounded-pill fw-bold flex-fill">
                                        📂 Ver Historia
                                    </a>
                                    @if(!$esRecepcion)
                                        <a href="{{ route('empresa.medical_records.create', ['patient_id' => $pac->id]) }}" class="btn btn-sm btn-outline-success rounded-pill fw-bold">
                                            ➕ Atender
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <script>
            // Búsqueda instantánea de cualquier paciente sin turno previo (revisión libre / nocturna)
            let quickSearchTimer = null;
            function buscarPacienteLibreMedico(texto) {
                clearTimeout(quickSearchTimer);
                quickSearchTimer = setTimeout(() => {
                    const contenedor = document.getElementById('doctorQuickPatientResults');
                    if (!contenedor) return;
                    fetch(`{{ route('empresa.medical_records.quick_search') }}?q=${encodeURIComponent(texto)}`, {
                        headers: { 'Accept': 'application/json' }
                    })
                    .then(r => r.json())
                    .then(data => {
                        if (!data.success || !data.patients || data.patients.length === 0) {
                            contenedor.innerHTML = '<div class="col-12 text-center py-3 text-muted small">No se encontraron pacientes que coincidan con esa búsqueda.</div>';
                            return;
                        }
                        const esRec = {{ $esRecepcion ? 'true' : 'false' }};
                        contenedor.innerHTML = data.patients.map(p => `
                            <div class="col-md-6 col-xl-4">
                                <div class="p-3 rounded-3 border d-flex flex-column justify-content-between h-100" style="background: rgba(14, 165, 233, 0.04);">
                                    <div class="mb-2">
                                        <div class="fw-bold text-dark">${p.name}</div>
                                        <div class="x-small text-muted">DNI: ${p.document} · ${p.obra_social}</div>
                                        <div class="x-small text-muted mt-1 d-flex flex-wrap gap-1 align-items-center">
                                            <span class="badge bg-primary-subtle text-primary rounded-pill">${p.records_count} evoluciones</span>
                                            ${p.studies_count > 0 ? `<span class="badge bg-info-subtle text-info rounded-pill">📁 ${p.studies_count} estudios</span>` : ''}
                                            <span>Última: ${p.last_visit}</span>
                                        </div>
                                    </div>
                                    <div class="d-flex gap-2 mt-1">
                                        <a href="${p.history_url}" class="btn btn-sm btn-primary rounded-pill fw-bold flex-fill">📂 Ver Historia</a>
                                        ${!esRec ? `<a href="${p.create_url}" class="btn btn-sm btn-outline-success rounded-pill fw-bold">➕ Atender</a>` : ''}
                                    </div>
                                </div>
                            </div>
                        `).join('');
                    });
                }, 220);
            }
        </script>

        {{-- ACCESOS RÁPIDOS ADAPTADOS AL PERFIL --}}
        <div class="row g-3">
            <div class="col-md-3 col-6">
                <a href="{{ route('empresa.medical_records.index') }}" class="shortcut-box py-4">
                    <div class="shortcut-icon mb-2">📋</div>
                    <h6 class="fw-bold m-0 text-dark">Historias Clínicas</h6>
                    <p class="text-muted x-small mt-1 mb-0 text-center">Buscar pacientes y recetas</p>
                </a>
            </div>
            <div class="col-md-3 col-6">
                <a href="{{ route('empresa.turnos.index') }}" class="shortcut-box py-4">
                    <div class="shortcut-icon mb-2">📅</div>
                    <h6 class="fw-bold m-0 text-dark">Agenda de Turnos</h6>
                    <p class="text-muted x-small mt-1 mb-0 text-center">Calendario y próximas citas</p>
                </a>
            </div>
            <div class="col-md-3 col-6">
                <a href="{{ route('empresa.certificados.index') }}" class="shortcut-box py-4">
                    <div class="shortcut-icon mb-2">📜</div>
                    <h6 class="fw-bold m-0 text-dark">Certificados QR</h6>
                    <p class="text-muted x-small mt-1 mb-0 text-center">Emitir constancias oficiales</p>
                </a>
            </div>
            @if($config?->mod_farmacia)
                <div class="col-md-3 col-6">
                    <a href="{{ route('empresa.farmacia.index') }}" class="shortcut-box py-4">
                        <div class="shortcut-icon mb-2">💊</div>
                        <h6 class="fw-bold m-0 text-success">Farmacia Interna</h6>
                        <p class="text-muted x-small mt-1 mb-0 text-center">Recetas y despacho de stock</p>
                    </a>
                </div>
            @elseif($usuario->can_sell || $esRecepcion)
                <div class="col-md-3 col-6">
                    <a href="{{ route('empresa.ventas.manual') }}" class="shortcut-box py-4">
                        <div class="shortcut-icon mb-2">💳</div>
                        <h6 class="fw-bold m-0 text-success">Cobro de Coseguros</h6>
                        <p class="text-muted x-small mt-1 mb-0 text-center">Caja y comprobantes</p>
                    </a>
                </div>
            @else
                <div class="col-md-3 col-6">
                    <a href="{{ url('/tv/' . $codigoTv . '32') }}" target="_blank" class="shortcut-box py-4">
                        <div class="shortcut-icon mb-2">📺</div>
                        <h6 class="fw-bold m-0 text-info">Monitor de Sala TV</h6>
                        <p class="text-muted x-small mt-1 mb-0 text-center">Abrir llamador de pasillo</p>
                    </a>
                </div>
            @endif
        </div>
    </div>

    <script>
        /**
         * Dispara el llamado audiovisual del paciente en el Monitor Smart TV de sala de espera
         * usando la API existente del Hub de Recepción.
         */
        function llamarPacienteTv(turnoId, btn) {
            const originalHtml = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '⏳ Llamando...';

            fetch(`{{ url('empresa/api/recepcion/estado') }}/${turnoId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ estado_cola: 'llamado' })
            })
            .then(res => res.json())
            .then(() => {
                btn.classList.remove('btn-outline-warning');
                btn.classList.add('btn-info', 'text-dark');
                btn.innerHTML = '✅ Anunciado en TV';
                setTimeout(() => {
                    btn.disabled = false;
                    btn.innerHTML = originalHtml;
                }, 4000);
            })
            .catch(() => {
                btn.disabled = false;
                btn.innerHTML = originalHtml;
            });
        }
    </script>
@else
<div class="dashboard-container">

    {{-- CABECERA USUARIO --}}
    <div class="mb-5 d-flex justify-content-between align-items-center flex-wrap gap-3 glass-panel-user p-4" style="height: auto;">
        <div>
            <h2 class="header-title mb-2">
                Hola, <span style="background: linear-gradient(135deg, {{ $primary }}, {{ $secondary }}); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">{{ auth()->user()->name }}</span> 👋
            </h2>
            <p class="text-muted mb-0 fs-5">Bienvenido a tu estación de trabajo en <strong class="text-body">{{ $empresa->nombre_comercial }}</strong>.</p>
        </div>
        
        <div>
            <a href="{{ route('empresa.pos.index') }}" class="btn text-white shadow-lg px-4 py-3 d-flex align-items-center gap-2" 
               style="background: linear-gradient(135deg, {{ $primary }}, {{ $secondary }}); border-radius: 15px; font-weight: 700; font-size: 1.1rem; border: none; transition: transform 0.2s ease;">
                <i class="fs-4">🛒</i> <span>Abrir Terminal POS</span>
            </a>
        </div>
    </div>


    {{-- BLOQUE 1 · MIS VENTAS GLOBALES --}}
    <div class="row g-4 mb-5">
        
        @php
            // Simularemos una meta diaria por ahora
            $metaDiaria = 10000;
            $ventasHoy = $ventasHoy ?? 6500; // Valor dummy para visualización
            $porcentajeMeta = min(($ventasHoy / $metaDiaria) * 100, 100);
        @endphp

        {{-- Ventas hoy con meta --}}
        <div class="col-md-6">
            <div class="glass-panel-user text-center d-flex flex-column justify-content-center">
                <div class="stat-label-user">Mi Recaudación (Hoy)</div>
                <div class="stat-value-user mt-2">
                    $ {{ number_format($ventasHoy, 2) }}
                </div>
                
                <div class="mt-4 px-3 w-100">
                    <div class="d-flex justify-content-between text-muted small mb-1">
                        <span>Progreso Meta Diaria</span>
                        <span class="fw-bold">{{ number_format($porcentajeMeta, 1) }}%</span>
                    </div>
                    <div class="progress-container">
                        <div class="progress-bar" style="width: {{ $porcentajeMeta }}%;"></div>
                    </div>
                    <div class="text-end text-muted small mt-1">Meta: ${{ number_format($metaDiaria, 2) }}</div>
                </div>
            </div>
        </div>

        {{-- Cantidad operaciones y resumen mes --}}
        <div class="col-md-6">
            <div class="row g-4 h-100">
                <div class="col-6">
                    <div class="glass-panel-user text-center d-flex flex-column justify-content-center">
                        <div class="stat-label-user">Operaciones (Hoy)</div>
                        <div class="stat-value-user mt-2" style="-webkit-text-fill-color: initial; color: {{ $primary }};">
                            {{ $cantidadHoy ?? 0 }}
                        </div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="glass-panel-user text-center d-flex flex-column justify-content-center opacity-75">
                        <div class="stat-label-user">Operaciones (Mes)</div>
                        <div class="stat-value-user mt-2" style="-webkit-text-fill-color: initial; color: {{ $primary }};">
                            {{ $cantidadMes ?? 0 }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>


    {{-- BLOQUE 2 · ATAJOS OPERATIVOS Y ESTADO DE TURNO --}}
    <div class="d-flex align-items-center mb-4">
        <h4 class="fw-bold m-0" style="color: {{ $primary }};">Mi Turno y Atajos Rápidos</h4>
        <div class="flex-grow-1 ms-3" style="height: 1px; background: linear-gradient(90deg, rgba(var(--bs-primary-rgb), 0.2), transparent);"></div>
    </div>
    
    <div class="row g-4">
        
        {{-- Estado turno --}}
        <div class="col-md-6">
            <div class="glass-panel-user d-flex align-items-center justify-content-between" style="border-left: 5px solid {{ $secondary }};">
                <div>
                    <h5 class="fw-bold mb-2">Estado de Caja</h5>
                    <p class="text-muted mb-0">Gestión de apertura y cierres.</p>
                </div>
                <div class="text-end">
                    <div class="px-4 py-2 rounded-pill" style="background: rgba(22, 163, 74, 0.1); border: 1px solid rgba(22, 163, 74, 0.2);">
                        <h5 class="fw-bold text-success mb-0 d-flex align-items-center gap-2">
                            <span class="spinner-grow spinner-grow-sm text-success" role="status"></span>
                            Turno Activo
                        </h5>
                    </div>
                </div>
            </div>
        </div>

        {{-- Accesos Rápidos --}}
        <div class="col-md-3">
            <a href="{{ route('empresa.clientes.index') }}" class="shortcut-box">
                <div class="shortcut-icon" style="text-shadow: 0 5px 15px rgba(var(--bs-primary-rgb), 0.3);">👥</div>
                <h5 class="fw-bold m-0">Mis Clientes</h5>
                <p class="text-muted small mt-2 mb-0 text-center">Ver o registrar nuevos</p>
            </a>
        </div>

        <div class="col-md-3">
            <a href="{{ route('empresa.reportes.panel') }}" class="shortcut-box">
                <div class="shortcut-icon" style="text-shadow: 0 5px 15px rgba(var(--bs-secondary-rgb), 0.3);">📊</div>
                <h5 class="fw-bold m-0">Mis Reportes</h5>
                <p class="text-muted small mt-2 mb-0 text-center">Rendimiento y comisiones</p>
            </a>
        </div>

    </div>

</div>
@endif

@endsection
