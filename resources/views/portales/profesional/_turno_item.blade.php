{{-- Tarjeta clínica de turno del paciente en el Portal Móvil del Profesional --}}
<div class="turno-card mb-3 p-3 border rounded-4 bg-white shadow-sm">
    <div class="d-flex align-items-start gap-3">
        <div class="time-badge bg-primary bg-opacity-10 text-primary fw-bold p-2 rounded-3 text-center" style="min-width: 68px;">
            {{ \Carbon\Carbon::parse($turno->hora_inicio)->format('H:i') }}
            <div style="font-size: 0.62rem;" class="text-muted fw-normal">hs</div>
        </div>
        <div class="flex-grow-1">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-1">
                <h6 class="fw-bold mb-0 text-dark">
                    {{ $turno->cliente ? $turno->cliente->name : ($turno->cliente_nombre_manual ?? 'Paciente') }}
                </h6>
                <div class="d-flex gap-1 align-items-center">
                    @if($turno->estado_cola === 'sala_espera')
                        <span class="badge rounded-pill bg-warning text-dark" style="font-size: 0.65rem;">⏳ En Sala</span>
                    @elseif($turno->estado_cola === 'llamado')
                        <span class="badge rounded-pill bg-info text-dark" style="font-size: 0.65rem;">📢 Llamado TV</span>
                    @elseif($turno->estado_cola === 'en_consulta')
                        <span class="badge rounded-pill bg-primary text-white" style="font-size: 0.65rem;">🩺 En Consulta</span>
                    @endif
                    <span class="badge rounded-pill x-small bg-{{ $turno->estado == 'finalizado' || $turno->estado == 'confirmado' ? 'success' : ($turno->estado == 'cancelado' ? 'danger' : 'secondary') }} bg-opacity-15 text-{{ $turno->estado == 'finalizado' || $turno->estado == 'confirmado' ? 'success' : ($turno->estado == 'cancelado' ? 'danger' : 'dark') }}">
                        {{ strtoupper($turno->estado) }}
                    </span>
                </div>
            </div>

            {{-- Práctica médica y cobertura (Obra Social / Particular) --}}
            <div class="text-muted mt-1 mb-2" style="font-size: 0.8rem;">
                <i class="bi bi-heart-pulse-fill text-primary me-1"></i>
                <strong>{{ $turno->servicio ? $turno->servicio->nombre : 'Consulta Médica' }}</strong>
                <span class="ms-1">· {{ $turno->obraSocial?->nombre ?? 'Particular' }}</span>
                @if($turno->nro_afiliado_os)
                    <span class="text-secondary"> (Afil: {{ $turno->nro_afiliado_os }})</span>
                @endif
            </div>

            @if(!empty($turno->notas))
                <div class="small text-secondary bg-light rounded-3 px-2 py-1 mb-2 border">
                    <i class="bi bi-journal-medical me-1 text-primary"></i>{{ $turno->notas }}
                </div>
            @endif

            {{-- Acciones clínicas rápidas del profesional --}}
            <div class="d-flex flex-wrap gap-2 mt-2">
                @if(!empty($token) && $turno->estado !== 'cancelado')
                    <button type="button" onclick="llamarPacientePortalTv({{ $turno->id }}, this)" class="btn btn-sm btn-warning text-dark fw-bold py-2">
                        📢 Llamar TV
                    </button>
                @endif

                @if($turno->client_id)
                    <a href="{{ route('empresa.medical_records.create', ['patient_id' => $turno->client_id]) }}" class="btn btn-sm btn-primary fw-bold py-2">
                        🩺 Atender / HCE
                    </a>
                    <a href="{{ route('empresa.medical_records.patient_history', $turno->client_id) }}" class="btn btn-sm btn-outline-primary fw-bold py-2">
                        📋 Historial
                    </a>
                @endif

                @if($turno->cliente && $turno->cliente->phone)
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $turno->cliente->phone) }}" target="_blank" class="btn btn-sm btn-outline-success fw-bold py-2">
                        <i class="bi bi-whatsapp"></i> WhatsApp
                    </a>
                @endif

                @if($turno->estado == 'pendiente')
                    <button type="button" onclick="finalizarTurno({{ $turno->id }})" class="btn btn-sm btn-success fw-bold py-2">
                        <i class="bi bi-check-lg"></i> Finalizar
                    </button>
                @endif
            </div>
        </div>
    </div>
</div>
