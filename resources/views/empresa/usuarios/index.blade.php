@extends('layouts.empresa')

@php
    $empresa = auth()->user()->empresa;
    $config = $empresa?->config;
@endphp

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-0">Usuarios de la empresa</h2>
        <p class="text-muted small">Gestión integral de empleados y puntos de fichaje.</p>
    </div>

    <div class="d-flex gap-2">
        <a href="{{ route('empresa.personal.asistencia.qr') }}" class="btn btn-dark shadow-sm border-2">
            📲 QR ASISTENCIA
        </a>
        <a href="{{ route('empresa.usuarios.create') }}" class="btn btn-primary shadow-sm">
            + Nuevo Usuario
        </a>
    </div>
</div>


{{-- ======================================================
FILTRO Y BUSCADOR INTELIGENTE EN TIEMPO REAL (NUEVO)
====================================================== --}}
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div class="d-flex gap-2">
        <a href="{{ route('empresa.usuarios.index', ['estado'=>'activos']) }}"
           class="btn btn-sm fw-bold px-3 {{ $estado=='activos' ? 'btn-primary shadow-sm' : 'btn-outline-primary' }}">
            Activos
        </a>

        <a href="{{ route('empresa.usuarios.index', ['estado'=>'inactivos']) }}"
           class="btn btn-sm fw-bold px-3 {{ $estado=='inactivos' ? 'btn-secondary shadow-sm' : 'btn-outline-secondary' }}">
            Inactivos
        </a>

        <a href="{{ route('empresa.usuarios.index', ['estado'=>'todos']) }}"
           class="btn btn-sm fw-bold px-3 {{ $estado=='todos' ? 'btn-dark shadow-sm' : 'btn-outline-dark' }}">
            Todos
        </a>
    </div>

    <div style="max-width: 420px; width: 100%;">
        <div class="input-group shadow-sm border-2 rounded-3 overflow-hidden">
            <span class="input-group-text bg-white border-end-0 text-muted">
                <i class="bi bi-search"></i>
            </span>
            <input type="text" id="usuarioSearchInput" class="form-control border-start-0 ps-0 form-control-sm py-2" placeholder="Buscar por nombre, especialidad, mail o rol...">
        </div>
    </div>
</div>

@if(session('credenciales_usuario'))
    @php $cred = session('credenciales_usuario'); @endphp
    <div class="card border-success shadow-sm rounded-4 mb-4 overflow-hidden" style="border-width: 2px;">
        <div class="card-body p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <span class="badge bg-success text-white rounded-pill px-3 py-1 mb-2 fw-bold">✅ CREDENCIALES LISTAS PARA ENTREGAR</span>
                    <h5 class="fw-bold text-dark mb-1">{{ $cred['nombre'] }} ({{ $cred['especialidad'] }})</h5>
                    <div class="small text-muted">
                        <strong>URL de ingreso:</strong> <code>{{ $cred['url_acceso'] }}</code> ·
                        <strong>Email:</strong> <code>{{ $cred['email'] }}</code> ·
                        <strong>Contraseña:</strong> <code class="fs-6 fw-bold text-success">{{ $cred['password'] }}</code>
                        @if(!empty($cred['consultorio'])) · <strong>Box:</strong> {{ $cred['consultorio'] }} @endif
                    </div>
                </div>
                <button type="button" class="btn btn-success rounded-pill px-4 fw-bold shadow-sm"
                        onclick="copiarCredencialesUsuario({{ json_encode($cred) }})">
                    <i class="bi bi-clipboard-check me-1"></i> Copiar para WhatsApp
                </button>
            </div>
        </div>
    </div>
    <script>
        function copiarCredencialesUsuario(c) {
            const txt = `Hola ${c.nombre}, ya tenés activo tu acceso al sistema de la clínica:\n` +
                `🔗 Ingreso: ${c.url_acceso}\n` +
                `👤 Usuario: ${c.email}\n` +
                `🔑 Contraseña: ${c.password}\n` +
                `🩺 Especialidad: ${c.especialidad}\n` +
                `🚪 Consultorio: ${c.consultorio}`;
            navigator.clipboard.writeText(txt).then(() => {
                alert('¡Credenciales copiadas al portapapeles! Pegalas directo en WhatsApp.');
            });
        }
    </script>
@elseif(session('ok'))
    <div class="alert alert-success">
        {{ session('ok') }}
    </div>
@endif

<div class="card shadow-sm border-0">
    <div class="card-body p-0">

        <table class="table mb-0 align-middle">
            <thead class="table-light">
                <tr class="x-small text-muted text-uppercase">
                    <th class="ps-4">Personal</th>
                    <th>Estado</th>
                    <th>Tipo / Rol</th>
                    <th class="text-center" width="80">Editar</th>
                    <th class="text-center" width="80">Switch</th>
                    <th class="text-center" width="80">Clave</th>
                    <th class="text-center" width="100">Reporte</th>
                    @if($config->mod_turnos)
                        <th class="text-center border-start bg-primary bg-opacity-10 text-primary" width="120">
                            <i class="bi bi-calendar-check me-1"></i> Turnos
                        </th>
                    @endif
                </tr>
            </thead>
            <tbody>

                @forelse($usuarios as $usuario)
                <tr>
                    <td class="ps-4">
                        <div class="fw-bold text-dark">{{ $usuario->name }}</div>
                        <div class="x-small text-muted">{{ $usuario->email }}</div>
                    </td>

                    <td>
                        @if($usuario->activo)
                            <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3">ACTIVO</span>
                        @else
                            <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill px-3">OFF</span>
                        @endif
                    </td>

                    <td>
                        @if($usuario->role === 'empresa')
                            <span class="small fw-bold text-dark"><i class="bi bi-shield-lock me-1"></i> ADMIN / DIRECTOR</span>
                        @else
                            @php
                                $subRoleLabels = [
                                    'cajero' => '🩺 Profesional Médico',
                                    'operativo' => '🏥 Enfermería / Triaje',
                                    'empleado' => '🏢 Recepción / Admisión'
                                ];
                                $label = $subRoleLabels[$usuario->sub_role] ?? 'Personal Asistencial';
                            @endphp
                            <span class="small fw-bold text-primary text-uppercase d-block">{{ $label }}</span>
                            {{-- Mostrar insignia visible de la especialidad clínica y consultorio asignado --}}
                            @if($usuario->especialidad_clinica)
                                <span class="badge bg-info bg-opacity-15 text-dark border border-info border-opacity-25 x-small mt-1">
                                    {{ $usuario->especialidad_clinica_label }}
                                </span>
                            @endif
                            @if($usuario->consultorio)
                                <span class="badge bg-light text-secondary border x-small mt-1">
                                    🚪 {{ $usuario->consultorio }}
                                </span>
                            @endif
                        @endif
                    </td>

                    {{-- COLUMNAS DE ACCIÓN INDIVIDUALES --}}
                    <td class="text-center">
                        <button type="button" class="btn btn-sm btn-light border-0 text-dark" data-bs-toggle="modal" data-bs-target="#modalEdit{{ $usuario->id }}" title="Editar Datos">
                            <i class="bi bi-pencil-square fs-6"></i>
                        </button>
                    </td>

                    <td class="text-center">
                        <form method="POST" action="{{ route('empresa.usuarios.toggle', $usuario->id) }}" class="d-inline m-0">
                            @csrf @method('PATCH')
                            <button class="btn btn-sm {{ $usuario->activo ? 'text-warning' : 'text-success' }} border-0">
                                <i class="bi bi-power fs-5"></i>
                            </button>
                        </form>
                    </td>

                    <td class="text-center">
                        <form method="POST" action="{{ route('empresa.usuarios.reset', $usuario->id) }}" class="d-inline m-0">
                            @csrf @method('PATCH')
                            <button class="btn btn-sm text-danger border-0" title="Resetear Contraseña">
                                <i class="bi bi-key-fill"></i>
                            </button>
                        </form>
                    </td>

                    <td class="text-center">
                        <a href="{{ route('empresa.usuarios.desempeno', $usuario->id) }}" class="btn btn-sm text-info border-0" title="Ver Desempeño">
                            <i class="bi bi-bar-chart-fill"></i>
                        </a>
                    </td>

                    {{-- SECCIÓN MODULAR DE TURNOS --}}
                    @if($config->mod_turnos)
                        <td class="text-center border-start bg-primary bg-opacity-10">
                            <div class="d-flex justify-content-center gap-2">
                                <a href="{{ route('empresa.usuarios.config-profesional.edit', $usuario->id) }}" 
                                   class="btn btn-sm btn-primary rounded-pill px-2 shadow-sm" title="Configurar Pagos">
                                    <i class="bi bi-wallet2"></i>
                                </a>
                                @if($usuario->profesionalConfig)
                                   <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-2" 
                                       onclick="copiarLinkRapido('{{ url('/portal/profesional') }}/{{ $usuario->profesionalConfig->token_portal }}')" 
                                       title="Copiar Link del Portal">
                                       <i class="bi bi-link-45deg"></i>
                                   </button>
                                @endif
                            </div>
                        </td>
                    @endif
                </tr>

                        {{-- ========================================================
                           MODAL DE EDICIÓN DE FACULTADES Y DATOS
                           ======================================================== --}}
                        <div class="modal fade" id="modalEdit{{ $usuario->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content border-0 shadow-lg bg-white overflow-hidden" style="border-radius: 12px; color: #1e293b !important;">
                                    <div class="modal-header bg-dark text-white py-3 border-0">
                                        <h5 class="modal-title fw-bold">⚙️ Gestionar Personal: {{ $usuario->name }}</h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form action="{{ route('empresa.usuarios.update', $usuario->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <div class="modal-body p-4 text-start">
                                            
                                            <div class="row g-3">
                                                <div class="col-md-6">
                                                    <label class="form-label fw-bold small text-primary">Nombre del Personal</label>
                                                    <input type="text" name="name" class="form-control" value="{{ $usuario->name }}" required>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label fw-bold small text-primary">Correo Electrónico</label>
                                                    <input type="email" name="email" class="form-control" value="{{ $usuario->email }}" required>
                                                </div>
                                            </div>

                                            <hr class="my-4 opacity-10">

                                            <div class="mb-3">
                                                <label class="form-label fw-bold small text-dark">Nivel de Acceso</label>
                                                <select name="role" class="form-select border-2" required id="roleSelectEdit{{ $usuario->id }}" onchange="toggleSubRoleEdit({{ $usuario->id }})">
                                                    <option value="usuario" {{ $usuario->role === 'usuario' ? 'selected' : '' }}>👤 Personal Médico & Asistencial (Consultorios, Guardia, Recepción)</option>
                                                    <option value="empresa" {{ $usuario->role === 'empresa' ? 'selected' : '' }}>🛡️ Director Médico / Administrador (Acceso Total)</option>
                                                </select>
                                                <small class="text-muted small d-block mt-1">Los directores médicos pueden ver reportes globales, liquidaciones y gestionar todo el personal.</small>
                                            </div>

                                            <div class="mb-3" id="subRoleContainerEdit{{ $usuario->id }}">
                                                <label class="form-label fw-bold small text-info">Rol Operativo del Personal</label>
                                                <select name="sub_role" class="form-select border-2">
                                                    <option value="cajero" {{ $usuario->sub_role === 'cajero' ? 'selected' : '' }}>🩺 Profesional Médico (Médicos, Especialistas, Odontólogos)</option>
                                                    <option value="operativo" {{ $usuario->sub_role === 'operativo' ? 'selected' : '' }}>🏥 Personal de Enfermería (Portal de Enfermería y Triaje)</option>
                                                    <option value="empleado" {{ $usuario->sub_role === 'empleado' ? 'selected' : '' }}>🏢 Personal de Recepción (Admisión, Cajas y Llamado de Sala)</option>
                                                </select>
                                                <small class="text-muted small d-block mt-1">Define qué herramientas asistenciales y paneles verá en su día a día.</small>
                                            </div>

                                            {{-- Selector de especialidad clínica y consultorio/box físico del profesional --}}
                                            <div class="row g-3 mb-4">
                                                <div class="col-md-7">
                                                    <label class="form-label fw-bold small text-primary">Especialidad Clínica</label>
                                                    <select name="especialidad_clinica" class="form-select border-primary">
                                                        <option value="clinica_general" {{ ($usuario->especialidad_clinica ?? 'clinica_general') === 'clinica_general' ? 'selected' : '' }}>🩺 Clínica Médica General</option>
                                                        <option value="odontologia" {{ $usuario->especialidad_clinica === 'odontologia' ? 'selected' : '' }}>🦷 Odontología (Odontograma FDI)</option>
                                                        <option value="cardiologia" {{ $usuario->especialidad_clinica === 'cardiologia' ? 'selected' : '' }}>🫀 Cardiología (ECG / NYHA / FEVI)</option>
                                                        <option value="kinesiologia" {{ $usuario->especialidad_clinica === 'kinesiologia' ? 'selected' : '' }}>🏃 Kinesiología (EVA / ROM)</option>
                                                        <option value="ginecologia" {{ $usuario->especialidad_clinica === 'ginecologia' ? 'selected' : '' }}>🌸 Ginecología y Obstetricia</option>
                                                        <option value="pediatria" {{ $usuario->especialidad_clinica === 'pediatria' ? 'selected' : '' }}>👶 Pediatría</option>
                                                        <option value="traumatologia" {{ $usuario->especialidad_clinica === 'traumatologia' ? 'selected' : '' }}>🦴 Traumatología</option>
                                                        <option value="multi_especialidad" {{ $usuario->especialidad_clinica === 'multi_especialidad' ? 'selected' : '' }}>🛡️ Dirección Médica / Multi-especialidad</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-5">
                                                    <label class="form-label fw-bold small text-primary">Consultorio / Box</label>
                                                    <input type="text" name="consultorio" class="form-control" value="{{ $usuario->consultorio }}" placeholder="Ej: Box Dental 1">
                                                </div>
                                            </div>

                                            <div class="bg-light p-3 rounded-3">
                                                <h6 class="fw-bold mb-3 small text-uppercase text-dark ls-1">Facultades y Permisos Médicos</h6>

                                                <div class="form-check form-switch mb-3">
                                                    <input class="form-check-input" type="checkbox" name="can_register_expenses" id="flexSwitchExpenses{{ $usuario->id }}" {{ $usuario->can_register_expenses ? 'checked' : '' }}>
                                                    <label class="form-check-label fw-bold text-dark" for="flexSwitchExpenses{{ $usuario->id }}">🔐 Habilitar historial clínico digital (HCE) & recetas</label>
                                                    <small class="text-muted d-block small">Permite registrar evoluciones médicas, emitir recetas electrónicas y firmar certificados con validación QR.</small>
                                                </div>

                                                <div class="form-check form-switch mb-3">
                                                    <input class="form-check-input" type="checkbox" name="can_manage_purchases" id="flexSwitchPurchases{{ $usuario->id }}" {{ $usuario->can_manage_purchases ? 'checked' : '' }}>
                                                    <label class="form-check-label fw-bold text-dark" for="flexSwitchPurchases{{ $usuario->id }}">🏥 Habilitar gestión de internación & mapa de camas</label>
                                                    <small class="text-muted d-block small">Habilita el acceso para asignar pacientes a salas de internación, camas calientes/frías y el dossier de enfermería.</small>
                                                </div>

                                                <div class="form-check form-switch mb-0">
                                                    <input class="form-check-input" type="checkbox" name="can_sell" id="flexSwitchSell{{ $usuario->id }}" {{ $usuario->can_sell ? 'checked' : '' }}>
                                                    <label class="form-check-label fw-bold text-dark" for="flexSwitchSell{{ $usuario->id }}">💰 Habilitar facultad de cobro de co-seguros & copagos</label>
                                                    <small class="text-muted d-block small">Faculta al usuario para cobrar copagos de obras sociales, emitir comprobantes de pago y auditoría de cajas.</small>
                                                </div>
                                            </div>

                                        </div>
                                        <div class="modal-footer bg-light border-0">
                                            <button type="button" class="btn btn-secondary fw-bold" data-bs-dismiss="modal">Cancelar</button>
                                            <button type="submit" class="btn btn-dark px-4 fw-bold shadow">GUARDAR AJUSTES 💾</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                    </td>
                </tr>

                @empty
                <tr>
                    <td colspan="100" class="text-center py-4 text-muted">
                        No hay usuarios cargados
                    </td>
                </tr>
                @endforelse

                {{-- Fila dinámica para cuando la búsqueda no da resultados --}}
                <tr id="no-results-row" style="display: none;">
                    <td colspan="100" class="text-center py-4 text-muted bg-light bg-opacity-50">
                        <div class="py-3">
                            <i class="bi bi-person-x fs-2 text-secondary d-block mb-2"></i>
                            <span class="fw-bold">No se encontraron usuarios</span>
                            <p class="small text-muted mb-0 mt-1">Prueba escribiendo otras palabras clave (nombre, rol, especialidad o mail)</p>
                        </div>
                    </td>
                </tr>

            </tbody>
        </table>

    </div>
</div>

@endsection

@section('scripts')
<script>
function toggleSubRoleEdit(userId) {
    const role = document.getElementById('roleSelectEdit' + userId).value;
    const container = document.getElementById('subRoleContainerEdit' + userId);
    if (container) {
        container.style.opacity = (role === 'empresa') ? '0.4' : '1';
        container.querySelector('select').disabled = (role === 'empresa');
    }
}

function copiarLinkRapido(url) {
    navigator.clipboard.writeText(url).then(() => {
        Swal.fire({
            icon: 'success',
            title: 'Link copiado',
            text: 'Ya puedes enviarlo por WhatsApp al profesional',
            timer: 2000,
            showConfirmButton: false,
            toast: true,
            position: 'top-end'
        });
    });
}

// Inicializar todos los modales al cargar
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('[id^="roleSelectEdit"]').forEach(function(sel) {
        const userId = sel.id.replace('roleSelectEdit', '');
        toggleSubRoleEdit(userId);
    });

    // MOTOR DE BÚSQUEDA MULTI-PALABRA EN TIEMPO REAL
    const searchInput = document.getElementById('usuarioSearchInput');
    const tableRows = document.querySelectorAll('table tbody tr');

    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const query = this.value.toLowerCase().trim();
            
            if (query === '') {
                tableRows.forEach(row => {
                    if (row.id !== 'no-results-row') {
                        row.style.display = '';
                    }
                });
                const noResultsRow = document.getElementById('no-results-row');
                if (noResultsRow) noResultsRow.style.display = 'none';
                return;
            }

            // Dividir los términos por espacios
            const searchWords = query.split(/\s+/);
            let visibleRowsCount = 0;

            tableRows.forEach(row => {
                if (row.id === 'no-results-row') return;

                // Capturar el contenido de búsqueda (nombres, roles, email, etc.)
                const searchableText = row.textContent.toLowerCase();

                // CADA término buscado debe estar en el contenido de la fila
                const matches = searchWords.every(word => searchableText.includes(word));

                if (matches) {
                    row.style.display = '';
                    visibleRowsCount++;
                } else {
                    row.style.display = 'none';
                }
            });

            // Mostrar u ocultar la fila de "sin resultados"
            const noResultsRow = document.getElementById('no-results-row');
            if (noResultsRow) {
                noResultsRow.style.display = (visibleRowsCount === 0) ? '' : 'none';
            }
        });
    }
});
</script>
@endsection
