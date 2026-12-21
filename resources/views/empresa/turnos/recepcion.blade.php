@extends('layouts.empresa')

@section('content')
<div class="container px-4">
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3">
        <div>
            <h4 class="mb-1 text-primary fw-bold">🏥 Hub de Recepción y Sala de Espera Activa</h4>
            <p class="text-muted small mb-0">Gestión de admisión en tiempo real, digitalización de documentación pre-consulta y flujo de pacientes hacia Smart TV de Sala de Espera.</p>
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <!-- BOTÓN CARGAR ESTUDIOS A CUALQUIER PACIENTE SIN TURNO -->
            <button type="button" onclick="abrirModalEstudioSinTurno()" class="btn btn-info rounded-pill px-3 py-2 fw-bold text-dark d-flex align-items-center gap-2 shadow-sm">
                <i class="bi bi-file-earmark-plus-fill"></i> 📂 Cargar Estudio (Sin Turno)
            </button>
            <a href="{{ route('empresa.turnos.create') }}" class="btn btn-primary rounded-pill px-3 py-2 fw-bold d-flex align-items-center gap-2 shadow-sm">
                <i class="bi bi-calendar-plus"></i> + Turno
            </a>
            <!-- BOTÓN LANZADOR DE TURNERO TV -->
            <a href="{{ route('portal.turnero.index', $empresa->slug ?? 'med-plus') }}" target="_blank" class="btn btn-dark border border-secondary border-opacity-25 rounded-pill px-3 py-2 fw-bold text-white d-flex align-items-center gap-2">
                <i class="bi bi-tv text-warning fs-5"></i> 📺 Abrir Turnero Smart TV
            </a>
            <span id="live_clock" class="badge bg-dark border border-secondary border-opacity-25 text-warning py-2 px-4 rounded-pill fw-bold fs-6 font-monospace">
                🕒 00:00:00
            </span>
        </div>
    </div>

    <!-- BUSCADOR INTELIGENTE EN TIEMPO REAL -->
    <div class="card shadow border-0 bg-white rounded-4 mb-4">
        <div class="card-body p-3">
            <div class="row g-2 align-items-center">
                <div class="col-md-9 col-lg-10">
                    <div class="position-relative">
                        <span class="position-absolute top-50 start-0 translate-middle-y ps-3 text-secondary"><i class="bi bi-search fs-5"></i></span>
                        <input type="text" id="fuzzy_search_input" class="form-control border-secondary border-opacity-25 ps-5 py-3 rounded-pill fw-medium" placeholder="Buscar turno por Nombre, DNI, Teléfono, Email o Médico asignado (Búsqueda inteligente fuzzy)..." oninput="debounceSearch()">
                    </div>
                </div>
                <div class="col-md-3 col-lg-2">
                    <button class="btn btn-primary w-100 py-3 rounded-pill fw-bold" onclick="fetchTodayTurnos()">
                        <i class="bi bi-arrow-clockwise me-1"></i> Actualizar
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- DUAL PANEL -->
    <div class="row g-4">
        <!-- PANEL IZQUIERDO: TURNOS PROGRAMADOS Y ADMISIÓN -->
        <div class="col-lg-6">
            <div class="card shadow border-0 bg-white rounded-4 h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <h5 class="fw-bold text-dark mb-0"><i class="bi bi-calendar-event me-2 text-primary"></i>Turnos de Hoy</h5>
                        <span id="turnos_today_count" class="badge bg-secondary rounded-pill py-1 px-3">0 Turnos</span>
                    </div>

                    <div id="scheduled_list" class="d-flex flex-column gap-3" style="max-height: 600px; overflow-y: auto; padding-right: 5px;">
                        <!-- Se carga asíncronamente -->
                    </div>
                </div>
            </div>
        </div>

        <!-- PANEL DERECHO: SALA DE ESPERA ACTIVA Y CONSULTORIOS -->
        <div class="col-lg-6">
            <div class="card shadow border-0 bg-white rounded-4 h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <h5 class="fw-bold text-dark mb-0"><i class="bi bi-people me-2 text-success"></i>Sala de Espera y Flujo</h5>
                        <span id="waiting_room_count" class="badge bg-success rounded-pill py-1 px-3">0 Pacientes</span>
                    </div>

                    <div id="waiting_list" class="d-flex flex-column gap-3" style="max-height: 600px; overflow-y: auto; padding-right: 5px;">
                        <!-- Se carga asíncronamente -->
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- BITÁCORA DE MOVIMIENTOS DE RECEPCIÓN DEL DÍA (TRAZABILIDAD REAL DE JORNADA) -->
    <div class="card shadow border-0 bg-white rounded-4 mt-4 mb-5">
        <div class="card-body p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div>
                    <h5 class="fw-bold text-dark mb-0"><i class="bi bi-journal-check text-info me-2"></i>Bitácora de Movimientos de Recepción (Hoy)</h5>
                    <p class="x-small text-muted mb-0">Registro automático de estudios digitalizados, arribos fichados, notas de admisión y cobros de coseguros.</p>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <span class="badge bg-info-subtle text-info rounded-pill px-3 py-2 fw-bold" id="kpi_rec_estudios">📁 0 Estudios</span>
                    <span class="badge bg-success-subtle text-success rounded-pill px-3 py-2 fw-bold" id="kpi_rec_arribos">✅ 0 Arribos</span>
                    <span class="badge bg-warning-subtle text-warning rounded-pill px-3 py-2 fw-bold" id="kpi_rec_cobros">💳 0 Cobros</span>
                </div>
            </div>
            <div id="reception_movements_list" class="d-flex flex-column gap-2" style="max-height: 290px; overflow-y: auto;">
                <div class="text-center py-3 text-muted small">Cargando movimientos del día...</div>
            </div>
        </div>
    </div>
</div>

<style>
    .card-turno {
        border: 1px solid rgba(0, 0, 0, 0.08);
        border-radius: 16px;
        padding: 16px;
        transition: all 0.2s ease;
    }
    body.dark-mode .card-turno {
        background-color: #0f1a2e !important;
        border-color: rgba(125, 211, 252, 0.22) !important;
        color: #ffffff !important;
    }
    .card-turno:hover {
        border-color: rgba(59, 130, 246, 0.3);
        box-shadow: 0 4px 15px rgba(59, 130, 246, 0.05);
    }
    .badge-compliance {
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        padding: 5px 12px;
        border-radius: 50px;
    }
    .x-small {
        font-size: 0.75rem;
    }
    .btn-arribo {
        background: linear-gradient(135deg, #10b981, #059669);
        color: white;
        border: none;
        font-weight: 700;
        transition: all 0.2s ease;
    }
    .btn-arribo:hover {
        background: linear-gradient(135deg, #059669, #047857);
        transform: translateY(-1px);
        box-shadow: 0 4px 10px rgba(16, 185, 129, 0.2);
    }
</style>

<!-- WEB AUDIO CHIMES AND RECEP ACTION JAVASCRIPT -->
<script>
    // Base API URL autogenerada de forma dinámica por Laravel para soportar subdirectorios en XAMPP y puertos alternativos
    const API_BASE = "{{ url('/empresa/api') }}";

    // Live Clock
    function updateClock() {
        const now = new Date();
        const timeString = now.toTimeString().split(' ')[0];
        document.getElementById('live_clock').innerText = '🕒 ' + timeString;
    }
    setInterval(updateClock, 1000);
    updateClock();

    // Debounce search to avoid hammer requests
    let searchTimeout = null;
    function debounceSearch() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(fetchTodayTurnos, 250);
    }

    // Web Audio API Sound Generator
    function playQueueChime(type) {
        try {
            const audioCtx = new (window.AudioContext || window.webkitAudioContext)();
            
            if (type === 'arribo') {
                const tones = [523.25, 659.25, 783.99]; // C5, E5, G5
                tones.forEach((freq, idx) => {
                    setTimeout(() => {
                        const osc = audioCtx.createOscillator();
                        const gain = audioCtx.createGain();
                        osc.type = 'sine';
                        osc.frequency.value = freq;
                        gain.gain.setValueAtTime(0.01, audioCtx.currentTime);
                        gain.gain.exponentialRampToValueAtTime(0.2, audioCtx.currentTime + 0.05);
                        gain.gain.exponentialRampToValueAtTime(0.0001, audioCtx.currentTime + 0.6);
                        osc.connect(gain);
                        gain.connect(audioCtx.destination);
                        osc.start();
                        osc.stop(audioCtx.currentTime + 0.8);
                    }, idx * 120);
                });
            } else if (type === 'llamado') {
                const osc = audioCtx.createOscillator();
                const gain = audioCtx.createGain();
                osc.type = 'triangle';
                osc.frequency.value = 880; // A5
                gain.gain.setValueAtTime(0.01, audioCtx.currentTime);
                gain.gain.exponentialRampToValueAtTime(0.3, audioCtx.currentTime + 0.05);
                gain.gain.exponentialRampToValueAtTime(0.0001, audioCtx.currentTime + 1.2);
                osc.connect(gain);
                gain.connect(audioCtx.destination);
                osc.start();
                osc.stop(audioCtx.currentTime + 1.4);
            }
        } catch (e) {
            console.warn('Audio Context no disponible en navegador.', e);
        }
    }

    // Traer turnos del servidor y renderizar dinámicamente
    function fetchTodayTurnos() {
        const query = document.getElementById('fuzzy_search_input').value.trim();
        const schedList = document.getElementById('scheduled_list');
        const waitList = document.getElementById('waiting_list');

        fetch(`${API_BASE}/recepcion/buscar?search=${encodeURIComponent(query)}`)
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    let totalTurnos = data.turnos.length;
                    document.getElementById('turnos_today_count').innerText = `${totalTurnos} Turnos`;

                    let schedHtml = '';
                    let waitHtml = '';
                    let waitingCount = 0;

                    if (totalTurnos === 0) {
                        schedList.innerHTML = `
                            <div class="text-center py-5 text-muted small">
                                <i class="bi bi-calendar-x display-4 opacity-25 d-block mb-2"></i>
                                No se encontraron turnos programados para hoy que coincidan.
                            </div>
                        `;
                        waitList.innerHTML = `
                            <div class="text-center py-5 text-muted small">
                                <i class="bi bi-people display-4 opacity-25 d-block mb-2"></i>
                                Sala de espera vacía en este momento.
                            </div>
                        `;
                        document.getElementById('waiting_room_count').innerText = '0 Pacientes';
                        return;
                    }

                    data.turnos.forEach(turno => {
                        if (turno.estado_cola === 'finalizado') {
                            return; // Ocultar y remover turnos ya atendidos/completados
                        }
                        let studiesHtml = '';
                        if (turno.estudios && turno.estudios.length > 0) {
                            studiesHtml += '<div class="d-flex flex-wrap gap-1 mt-2">';
                            turno.estudios.forEach(st => {
                                const studyUrl = st.url || ('/' + st.file_path);
                                const shortName = st.file_name.length > 26 ? (st.file_name.substring(0, 26) + '...') : st.file_name;
                                studiesHtml += `
                                    <a href="${studyUrl}" target="_blank" class="badge bg-dark border border-info border-opacity-50 text-white text-decoration-none py-1 px-2" style="font-size: 0.7rem;" title="${st.file_name}">
                                        📄 ${shortName} <i class="bi bi-box-arrow-up-right ms-1 text-info"></i>
                                    </a>
                                `;
                            });
                            studiesHtml += '</div>';
                        }

                        const notasHtml = turno.notas
                            ? `<div class="x-small mt-2 p-2 rounded-3 border" style="background: rgba(56, 189, 248, 0.08); border-color: rgba(56, 189, 248, 0.25) !important; white-space: pre-line;"><strong>📝 Admisión:</strong> ${turno.notas}</div>`
                            : '';

                        // 1. RENDERIZAR LISTA IZQUIERDA (Admisión y Digitalización)
                        const arriboBtn = turno.hora_arribo 
                            ? `<div class="d-flex flex-column align-items-end gap-1">
                                   <span class="badge-compliance ${turno.puntualidad_class}">${turno.puntualidad}</span>
                                   <span class="x-small text-muted font-monospace">Llegó: ${turno.hora_arribo}</span>
                               </div>`
                            : `<button class="btn btn-sm btn-arribo rounded-pill px-3 py-2" onclick="markArribo(${turno.id})">
                                   <i class="bi bi-check-circle-fill me-1"></i> Fichar Arribo
                               </button>`;

                        const pacNombreSafe = String(turno.paciente_nombre || '').replace(/'/g, "\\'");
                        const uploadBtn = `
                            <button class="btn btn-sm btn-outline-primary rounded-pill px-2 mt-1 py-1 fw-bold" style="font-size: 0.72rem;" onclick="abrirModalEstudios(${turno.id}, '${pacNombreSafe}')">
                                <i class="bi bi-file-earmark-arrow-up me-1"></i> 📁 Digitalizar Estudio
                            </button>
                        `;
                        const notaBtn = `
                            <button class="btn btn-sm btn-outline-info rounded-pill px-2 mt-1 py-1 fw-bold" style="font-size: 0.72rem;" onclick="abrirModalNotaAdmision(${turno.id}, '${pacNombreSafe}')">
                                <i class="bi bi-journal-text me-1"></i> 📝 Nota Admisión
                            </button>
                        `;
                        const cobroBtn = turno.cobrado
                            ? `<span class="badge bg-success-subtle text-success rounded-pill px-2 py-1 mt-1" style="font-size: 0.7rem;">✅ Cobrado</span>`
                            : `<a href="${turno.checkout_url}" class="btn btn-sm btn-outline-success rounded-pill px-2 mt-1 py-1 fw-bold text-decoration-none" style="font-size: 0.72rem;">
                                   💳 Cobrar Coseguro
                               </a>`;

                        const schedCard = `
                            <div class="card-turno bg-light bg-opacity-25 d-flex justify-content-between align-items-center mb-3 gap-2">
                                <div class="flex-grow-1">
                                    <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                                        <span class="badge bg-primary text-white rounded font-monospace">${turno.hora_turno}</span>
                                        <h6 class="fw-bold text-dark mb-0">${turno.paciente_nombre}</h6>
                                        <span class="badge bg-info-subtle text-info rounded-pill" style="font-size: 0.68rem;">${turno.obra_social || 'Particular'}</span>
                                    </div>
                                    <div class="x-small text-muted">
                                        <span class="me-2"><i class="bi bi-person-vcard"></i> ${turno.paciente_documento}</span>
                                        <span><i class="bi bi-telephone"></i> ${turno.paciente_telefono}</span>
                                    </div>
                                    <div class="x-small text-dark fw-bold mt-1 d-flex align-items-center gap-1 flex-wrap">
                                        👨‍⚕️ ${turno.doctor_nombre}
                                        <span class="badge bg-secondary bg-opacity-10 text-muted ms-1 font-monospace">📍 ${turno.consultorio}</span>
                                    </div>
                                    ${notasHtml}
                                    ${studiesHtml}
                                    <div class="d-flex align-items-center gap-2 flex-wrap mt-1">
                                        ${uploadBtn}
                                        ${notaBtn}
                                        ${cobroBtn}
                                        ${turno.whatsapp_url ? `
                                            <a href="${turno.whatsapp_url}" target="_blank" class="btn btn-sm btn-outline-success rounded-pill px-2 py-1 mt-1 text-decoration-none fw-bold" style="font-size: 0.7rem;" title="Enviar recordatorio por WhatsApp">
                                                <i class="bi bi-whatsapp text-success me-1"></i> WhatsApp
                                            </a>
                                        ` : ''}
                                    </div>
                                </div>
                                <div class="flex-shrink-0">
                                    ${arriboBtn}
                                </div>
                            </div>
                        `;
                        schedHtml += schedCard;

                        // 2. RENDERIZAR LISTA DERECHA (Sala de Espera Activa y Flujos)
                        const estadosActivos = ['sala_espera', 'llamado', 'en_consulta'];
                        if (estadosActivos.includes(turno.estado_cola)) {
                            waitingCount++;

                            let borderClass = 'border-secondary';
                            let glowClass = '';
                            if (turno.estado_cola === 'llamado') {
                                borderClass = 'border-warning border-2';
                                glowClass = 'shadow-sm animate-pulse';
                            } else if (turno.estado_cola === 'en_consulta') {
                                borderClass = 'border-success border-2';
                            }

                            const stateSelector = `
                                <div class="btn-group btn-group-sm rounded-pill border" role="group">
                                    <input type="radio" class="btn-check" name="status-${turno.id}" id="state-wait-${turno.id}" autocomplete="off" ${turno.estado_cola === 'sala_espera' ? 'checked' : ''} onclick="updateEstadoCola(${turno.id}, 'sala_espera')">
                                    <label class="btn btn-outline-secondary border-0 text-dark small" for="state-wait-${turno.id}" title="Esperando en Sala">🛋️</label>

                                    <input type="radio" class="btn-check" name="status-${turno.id}" id="state-call-${turno.id}" autocomplete="off" ${turno.estado_cola === 'llamado' ? 'checked' : ''} onclick="updateEstadoCola(${turno.id}, 'llamado')">
                                    <label class="btn btn-outline-warning border-0 text-dark small" for="state-call-${turno.id}" title="Llamar al Paciente">🔊</label>

                                    <input type="radio" class="btn-check" name="status-${turno.id}" id="state-office-${turno.id}" autocomplete="off" ${turno.estado_cola === 'en_consulta' ? 'checked' : ''} onclick="updateEstadoCola(${turno.id}, 'en_consulta')">
                                    <label class="btn btn-outline-success border-0 text-dark small" for="state-office-${turno.id}" title="Entrar al Consultorio">🩺</label>

                                    <input type="radio" class="btn-check" name="status-${turno.id}" id="state-done-${turno.id}" autocomplete="off" onclick="updateEstadoCola(${turno.id}, 'finalizado')">
                                    <label class="btn btn-outline-info border-0 text-dark small" for="state-done-${turno.id}" title="Atendido / Finalizar">✅</label>
                                </div>
                            `;

                            const consultorioBtn = `
                                <button class="btn btn-sm btn-dark border border-secondary border-opacity-25 rounded px-2 py-0 x-small text-white" onclick="editarConsultorioMedico(${turno.id}, '${turno.doctor_nombre}')">
                                    📍 Asignar Consultorio / Box
                                </button>
                            `;

                            const waitCard = `
                                <div class="card-turno bg-white border ${borderClass} ${glowClass} d-flex justify-content-between align-items-center mb-3">
                                    <div class="flex-grow-1">
                                        <div class="d-flex align-items-center gap-2 mb-1">
                                            <span class="badge bg-secondary font-monospace text-white">${turno.hora_turno}</span>
                                            <h6 class="fw-bold text-dark mb-0">${turno.paciente_nombre}</h6>
                                        </div>
                                        <div class="x-small text-muted">
                                            Médico: <strong>Dr. ${turno.doctor_nombre}</strong>
                                        </div>
                                        <div class="x-small mt-1 text-muted">
                                            Fichado: <strong class="text-primary">${turno.hora_arribo}</strong> (${turno.puntualidad})
                                        </div>
                                        <div class="mt-2">
                                            ${consultorioBtn}
                                        </div>
                                        ${studiesHtml}
                                    </div>
                                    <div class="text-end d-flex flex-column align-items-end gap-2">
                                        ${stateSelector}
                                        <span class="x-small fw-bold text-uppercase ${turno.estado_cola === 'llamado' ? 'text-warning' : (turno.estado_cola === 'en_consulta' ? 'text-success' : 'text-muted')}">
                                            ${turno.estado_cola === 'llamado' ? '🔊 Llamado a Box' : (turno.estado_cola === 'en_consulta' ? '🩺 En Consulta' : '🛋️ Esperando')}
                                        </span>
                                    </div>
                                </div>
                            `;
                            waitHtml += waitCard;
                        }
                    });

                    // Modificar DOM una única vez al final (Cero Parpadeos)
                    schedList.innerHTML = schedHtml || `
                        <div class="text-center py-5 text-muted small">
                            <i class="bi bi-calendar-x display-4 opacity-25 d-block mb-2"></i>
                            No se encontraron turnos programados para hoy que coincidan.
                        </div>
                    `;
                    waitList.innerHTML = waitHtml || `
                        <div class="text-center py-5 text-muted small">
                            <i class="bi bi-people display-4 opacity-25 d-block mb-2"></i>
                            Sala de espera vacía en este momento.
                        </div>
                    `;
                    document.getElementById('waiting_room_count').innerText = `${waitingCount} Pacientes`;
                }
            })
            .catch(err => {
                console.error(err);
                schedList.innerHTML = `<div class="alert alert-danger small">Error de conexión al cargar turnos.</div>`;
            });
    }

    // Modal enriquecido para digitalizar estudios médicos en recepción (con Tipo de Estudio + Observación)
    function abrirModalEstudios(turnoId, pacienteNombre) {
        Swal.fire({
            title: '📁 Digitalizar Estudio del Paciente',
            html: `
                <div class="text-start">
                    <p class="small mb-3" style="color:#cbd5e1;">Cargá los resultados que entregó <strong>${pacienteNombre}</strong> en recepción. Quedarán visibles de inmediato en su Historia Clínica para el médico.</p>
                    <label class="form-label small fw-bold" style="color:#7dd3fc;">Tipo de Estudio / Documento</label>
                    <select id="swal_tipo_estudio" class="form-select form-select-sm mb-2" style="background:#1e293b; color:#ffffff; border-color:#475569;">
                        <option value="Laboratorio">🧪 Análisis de Laboratorio</option>
                        <option value="Radiografía">🦴 Radiografía (Rx)</option>
                        <option value="Ecografía / RMN / TAC">🧲 Ecografía / Resonancia / TAC</option>
                        <option value="Electrocardiograma / Cardio">🫀 ECG / Holter / Ecocardiograma</option>
                        <option value="Orden / Derivación">📋 Orden Médica / Derivación</option>
                        <option value="Obra Social / Carnet">🪪 Carnet / Autorización Obra Social</option>
                        <option value="Otro Estudio">📄 Otro Documento Clínico</option>
                    </select>
                    <label class="form-label small fw-bold" style="color:#7dd3fc;">Observación breve (opcional)</label>
                    <input type="text" id="swal_obs_estudio" class="form-control form-control-sm mb-3" placeholder="Ej: Hemograma en ayunas del 18/12" style="background:#1e293b; color:#ffffff; border-color:#475569;">
                    <label class="form-label small fw-bold" style="color:#7dd3fc;">Archivo (PDF, JPG, PNG)</label>
                    <input type="file" id="swal_file_estudio" class="form-control form-control-sm" accept="image/*,application/pdf" style="background:#1e293b; color:#ffffff; border-color:#475569;">
                </div>
            `,
            showCancelButton: true,
            confirmButtonText: '📤 Cargar a Historia Clínica',
            cancelButtonText: 'Cancelar',
            background: '#0f172a',
            color: '#f3f4f6',
            confirmButtonColor: '#10b981',
            preConfirm: () => {
                const fileInput = document.getElementById('swal_file_estudio');
                const file = fileInput && fileInput.files ? fileInput.files[0] : null;
                if (!file) {
                    Swal.showValidationMessage('Debe seleccionar un archivo físico en PDF o Imagen');
                    return false;
                }
                const formData = new FormData();
                formData.append('file', file);
                formData.append('tipo_estudio', document.getElementById('swal_tipo_estudio')?.value || 'Estudio');
                formData.append('observacion', document.getElementById('swal_obs_estudio')?.value || '');

                return fetch(`${API_BASE}/recepcion/estudios/${turnoId}/subir`, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: formData
                })
                .then(async res => {
                    if (!res.ok) {
                        const text = await res.text();
                        try { throw new Error(JSON.parse(text).message || 'Error al subir'); }
                        catch(e) { throw new Error('Error de servidor (' + res.status + ')'); }
                    }
                    return res.json();
                })
                .then(data => {
                    if (!data.success) throw new Error(data.message || 'Error al procesar subida');
                    return data;
                })
                .catch(err => {
                    Swal.showValidationMessage(`Fallo la subida: ${err.message || err}`);
                });
            }
        }).then((result) => {
            if (result.isConfirmed) {
                playQueueChime('arribo');
                Swal.fire({ toast: true, position: 'top-end', showConfirmButton: false, timer: 2500, background: '#0f172a', color: '#f3f4f6', icon: 'success', title: '¡Estudio cargado y enviado al médico!' });
                fetchTodayTurnos();
                fetchReceptionMovements();
            }
        });
    }

    // Modal para cargar estudios a CUALQUIER paciente sin necesidad de turno hoy
    function abrirModalEstudioSinTurno() {
        Swal.fire({
            title: '📂 Cargar Estudio (Sin Turno Previo)',
            html: `
                <div class="text-start">
                    <p class="small mb-2" style="color:#cbd5e1;">Buscá al paciente que trajo sus resultados y subilos directo a su Historia Clínica.</p>
                    <label class="form-label small fw-bold" style="color:#7dd3fc;">1. Buscar Paciente (Nombre o DNI)</label>
                    <input type="text" id="swal_buscar_pac" class="form-control form-control-sm mb-2" placeholder="Escribí nombre o DNI..." style="background:#1e293b; color:#ffffff; border-color:#475569;" oninput="filtrarPacientesModalRecep(this.value)">
                    <select id="swal_pac_select" class="form-select form-select-sm mb-3" style="background:#1e293b; color:#ffffff; border-color:#475569;">
                        <option value="">Cargando pacientes...</option>
                    </select>
                    <label class="form-label small fw-bold" style="color:#7dd3fc;">2. Tipo de Estudio</label>
                    <select id="swal_tipo_sinturno" class="form-select form-select-sm mb-2" style="background:#1e293b; color:#ffffff; border-color:#475569;">
                        <option value="Laboratorio">🧪 Análisis de Laboratorio</option>
                        <option value="Radiografía">🦴 Radiografía (Rx)</option>
                        <option value="Ecografía / RMN / TAC">🧲 Ecografía / Resonancia / TAC</option>
                        <option value="Electrocardiograma / Cardio">🫀 ECG / Holter / Ecocardiograma</option>
                        <option value="Orden / Derivación">📋 Orden Médica / Derivación</option>
                        <option value="Otro Estudio">📄 Otro Documento Clínico</option>
                    </select>
                    <label class="form-label small fw-bold" style="color:#7dd3fc;">3. Observación (opcional)</label>
                    <input type="text" id="swal_obs_sinturno" class="form-control form-control-sm mb-2" placeholder="Ej: Trajo estudios previos para revisión del médico" style="background:#1e293b; color:#ffffff; border-color:#475569;">
                    <label class="form-label small fw-bold" style="color:#7dd3fc;">4. Archivo (PDF, JPG, PNG)</label>
                    <input type="file" id="swal_file_sinturno" class="form-control form-control-sm" accept="image/*,application/pdf" style="background:#1e293b; color:#ffffff; border-color:#475569;">
                </div>
            `,
            didOpen: () => { filtrarPacientesModalRecep(''); },
            showCancelButton: true,
            confirmButtonText: '📤 Guardar en Historia Clínica',
            cancelButtonText: 'Cancelar',
            background: '#0f172a',
            color: '#f3f4f6',
            confirmButtonColor: '#0ea5e9',
            preConfirm: () => {
                const clientId = document.getElementById('swal_pac_select')?.value;
                const file = document.getElementById('swal_file_sinturno')?.files?.[0];
                if (!clientId) { Swal.showValidationMessage('Seleccioná un paciente de la lista'); return false; }
                if (!file) { Swal.showValidationMessage('Seleccioná el archivo PDF o imagen del estudio'); return false; }

                const fd = new FormData();
                fd.append('file', file);
                fd.append('tipo_estudio', document.getElementById('swal_tipo_sinturno')?.value || 'Estudio');
                fd.append('observacion', document.getElementById('swal_obs_sinturno')?.value || '');

                return fetch(`${API_BASE}/recepcion/paciente/${clientId}/estudios`, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: fd
                })
                .then(r => r.json())
                .then(d => { if (!d.success) throw new Error(d.message || 'Error'); return d; })
                .catch(err => Swal.showValidationMessage(err.message || err));
            }
        }).then(res => {
            if (res.isConfirmed) {
                playQueueChime('arribo');
                Swal.fire({ toast: true, position: 'top-end', showConfirmButton: false, timer: 2800, background: '#0f172a', color: '#f3f4f6', icon: 'success', title: res.value.message || 'Estudio guardado' });
                fetchReceptionMovements();
            }
        });
    }

    function filtrarPacientesModalRecep(q) {
        fetch(`${API_BASE}/recepcion/pacientes?q=${encodeURIComponent(q || '')}`)
            .then(r => r.json())
            .then(data => {
                const sel = document.getElementById('swal_pac_select');
                if (!sel) return;
                if (!data.patients || !data.patients.length) {
                    sel.innerHTML = '<option value="">No se encontraron pacientes</option>';
                    return;
                }
                sel.innerHTML = data.patients.map(p => `<option value="${p.id}">${p.name} (DNI: ${p.document} · ${p.obra_social})</option>`).join('');
            });
    }

    // Modal para cargar nota de admisión / pre-consulta de recepción
    function abrirModalNotaAdmision(turnoId, pacienteNombre) {
        Swal.fire({
            title: '📝 Nota de Admisión / Pre-Consulta',
            text: `Registrá novedades administrativas o documentación entregada por ${pacienteNombre}`,
            input: 'textarea',
            inputPlaceholder: 'Ej: Entregó orden de OSDE, análisis en papel ya escaneados y abonó coseguro.',
            showCancelButton: true,
            confirmButtonText: '💾 Guardar Nota',
            cancelButtonText: 'Cancelar',
            background: '#0f172a',
            color: '#f3f4f6',
            confirmButtonColor: '#0ea5e9',
            preConfirm: (nota) => {
                if (!nota || !nota.trim()) {
                    Swal.showValidationMessage('Escribí una breve nota de admisión');
                    return false;
                }
                return fetch(`${API_BASE}/recepcion/nota-admision/${turnoId}`, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Content-Type': 'application/json' },
                    body: JSON.stringify({ nota: nota.trim() })
                }).then(r => r.json()).then(d => { if (!d.success) throw new Error(d.message); return d; })
                  .catch(err => Swal.showValidationMessage(err.message || err));
            }
        }).then(res => {
            if (res.isConfirmed) {
                Swal.fire({ toast: true, position: 'top-end', showConfirmButton: false, timer: 2000, background: '#0f172a', color: '#f3f4f6', icon: 'success', title: 'Nota de admisión guardada' });
                fetchTodayTurnos();
                fetchReceptionMovements();
            }
        });
    }

    // Cargar Bitácora de Movimientos del Día de Recepción
    function fetchReceptionMovements() {
        fetch(`${API_BASE}/recepcion/movimientos`)
            .then(r => r.json())
            .then(data => {
                if (!data.success) return;
                document.getElementById('kpi_rec_estudios').innerText = `📁 ${data.resumen.estudios_hoy} Estudios`;
                document.getElementById('kpi_rec_arribos').innerText = `✅ ${data.resumen.arribos_hoy} Arribos`;
                document.getElementById('kpi_rec_cobros').innerText = `💳 ${data.resumen.cobros_hoy} Cobros`;

                const list = document.getElementById('reception_movements_list');
                if (!data.movimientos || data.movimientos.length === 0) {
                    list.innerHTML = '<div class="text-center py-3 text-muted small">Todavía no hay movimientos registrados hoy en recepción.</div>';
                    return;
                }
                list.innerHTML = data.movimientos.map(m => {
                    const icon = m.tipo === 'estudio' ? '📁' : (m.tipo === 'cobro' ? '💳' : '✅');
                    const badge = m.tipo === 'estudio' ? 'bg-info-subtle text-info' : (m.tipo === 'cobro' ? 'bg-warning-subtle text-warning' : 'bg-success-subtle text-success');
                    const link = m.url ? `<a href="${m.url}" target="_blank" class="btn btn-sm btn-outline-info rounded-pill py-0 px-2 x-small fw-bold">Ver archivo</a>` : '';
                    return `
                        <div class="d-flex align-items-center justify-content-between gap-2 p-2 px-3 rounded-3 border">
                            <div class="d-flex align-items-center gap-2 text-truncate">
                                <span class="badge ${badge} rounded-pill font-monospace">${m.hora}</span>
                                <span class="fw-bold small text-dark">${icon} ${m.paciente}</span>
                                <span class="x-small text-muted text-truncate">— ${m.detalle}</span>
                            </div>
                            <div class="flex-shrink-0">${link}</div>
                        </div>
                    `;
                }).join('');
            })
            .catch(err => console.error('Error bitácora recepción:', err));
    }

    // Modal para asignar y editar consultorio del médico en tiempo real
    function editarConsultorioMedico(turnoId, doctorNombre) {
        Swal.fire({
            title: '📍 Asignar Consultorio / Box',
            text: `Asigna o modifica el número de Box/Consultorio físico del Dr. ${doctorNombre}`,
            input: 'text',
            inputPlaceholder: 'Ej: Consultorio 3, Box B, Planta Alta...',
            showCancelButton: true,
            confirmButtonText: '💾 Guardar Consultorio',
            cancelButtonText: 'Cancelar',
            background: '#0f172a',
            color: '#f3f4f6',
            confirmButtonColor: '#3b82f6',
            preConfirm: (val) => {
                if (!val) {
                    Swal.showValidationMessage('Debe ingresar un Box o Consultorio válido');
                    return false;
                }
                // Obtener ID del doctor desde el turno asignado
                return fetch(`${API_BASE}/recepcion/buscar`)
                    .then(res => res.json())
                    .then(data => {
                        const targetTurno = data.turnos.find(t => t.id === turnoId);
                        if (!targetTurno) throw new Error('Turno no encontrado');
                        if (!targetTurno.doctor_id) throw new Error('Médico no asignado a este turno');
                        
                        // Encontrar doctor
                        return fetch(`${API_BASE}/recepcion/doctor/${targetTurno.doctor_id}/consultorio`, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Content-Type': 'application/json'
                            },
                            body: JSON.stringify({ consultorio: val })
                        });
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (!data.success) throw new Error(data.message);
                        return data;
                    })
                    .catch(err => Swal.showValidationMessage(err));
            }
        }).then((result) => {
            if (result.isConfirmed) {
                const toast = Swal.mixin({
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 2000,
                    background: '#0f172a',
                    color: '#f3f4f6'
                });
                toast.fire({
                    icon: 'success',
                    title: '¡Consultorio guardado!'
                });
                fetchTodayTurnos();
            }
        });
    }

    // Fichar Arribo del Paciente
    function markArribo(id) {
        fetch(`${API_BASE}/recepcion/arribo/${id}`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                playQueueChime('arribo');
                const toast = Swal.mixin({
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 2000,
                    background: '#0f172a',
                    color: '#f3f4f6'
                });
                toast.fire({
                    icon: 'success',
                    title: data.message
                });
                fetchTodayTurnos();
            }
        })
        .catch(err => console.error(err));
    }

    // Cambiar estado en Sala de Espera (llamado, en_consulta, finalizado)
    function updateEstadoCola(id, nuevoEstado) {
        fetch(`${API_BASE}/recepcion/estado/${id}`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ estado_cola: nuevoEstado })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                if (nuevoEstado === 'llamado') {
                    playQueueChime('llamado');
                }
                
                const toast = Swal.mixin({
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 1500,
                    timerProgressBar: true,
                    background: '#0f172a',
                    color: '#f3f4f6'
                });
                toast.fire({
                    icon: 'success',
                    title: data.message
                });
                
                fetchTodayTurnos();
            }
        })
        .catch(err => console.error(err));
    }

    // Carga inicial de turnos y bitácora de movimientos de recepción
    document.addEventListener('DOMContentLoaded', function () {
        fetchTodayTurnos();
        fetchReceptionMovements();
    });
</script>
@endsection
