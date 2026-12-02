<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Receta Médica #{{ $record->id }} — {{ $empresa->nombre_comercial }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        /* Formato limpio y formal listo para imprimir en hoja A5 o A4 */
        body {
            background: #e2e8f0;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            color: #0f172a;
            padding: 24px 12px;
        }
        .rx-sheet {
            max-width: 780px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 16px;
            padding: 36px 40px;
            box-shadow: 0 12px 35px rgba(15, 23, 42, 0.14);
            border-top: 6px solid #0d6efd;
        }
        .rx-symbol {
            font-size: 2.2rem;
            font-weight: 800;
            color: #0d6efd;
            line-height: 1;
        }
        .med-item {
            border-left: 4px solid #0d6efd;
            background: #f8fafc;
            border-radius: 10px;
            padding: 12px 16px;
            margin-bottom: 10px;
        }
        .med-item.temporal {
            border-left-color: #f59e0b;
        }
        .med-item.permanente {
            border-left-color: #10b981;
        }
        .firma-linea {
            border-top: 1px solid #334155;
            width: 240px;
            margin-top: 52px;
            padding-top: 6px;
            text-align: center;
        }
        @media print {
            body {
                background: #ffffff;
                padding: 0;
            }
            .no-print {
                display: none !important;
            }
            .rx-sheet {
                box-shadow: none;
                border-radius: 0;
                max-width: 100%;
                padding: 16px 24px;
            }
        }
    </style>
</head>
<body>

    {{-- Barra de acciones fuera de impresión --}}
    <div class="no-print text-center mb-3 d-flex justify-content-center gap-2">
        <button type="button" onclick="window.print()" class="btn btn-primary fw-bold rounded-pill px-4 shadow-sm">
            <i class="bi bi-printer-fill me-2"></i>Imprimir / Guardar PDF
        </button>
        <button type="button" onclick="window.close()" class="btn btn-light border rounded-pill px-4">
            Cerrar ventana
        </button>
    </div>

    @php
        // Resolver URL del logo institucional
        $logoUrl = null;
        if (!empty($empresa->logo)) {
            $logoUrl = str_starts_with($empresa->logo, 'http')
                ? $empresa->logo
                : route('local.media', ['path' => ltrim($empresa->logo, '/')]);
        }
    @endphp

    <div class="rx-sheet">
        {{-- CABECERA DE LA CLÍNICA --}}
        <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-4">
            <div class="d-flex align-items-center gap-3">
                @if($logoUrl)
                    <img src="{{ $logoUrl }}" alt="Logo" style="max-height: 64px; max-width: 120px; object-fit: contain;">
                @endif
                <div>
                    <h4 class="fw-bold mb-0 text-dark">{{ $empresa->nombre_comercial }}</h4>
                    <div class="small text-muted">
                        @if($empresa->telefono) Tel: {{ $empresa->telefono }} @endif
                        @if($empresa->email) · {{ $empresa->email }} @endif
                    </div>
                </div>
            </div>
            <div class="text-end">
                <span class="badge bg-primary rounded-pill px-3 py-2 fw-bold">RECETA MÉDICA</span>
                <div class="small text-muted mt-1">N° <strong>#{{ str_pad($record->id, 6, '0', STR_PAD_LEFT) }}</strong></div>
                <div class="small text-muted">Fecha: <strong>{{ $record->created_at->format('d/m/Y') }}</strong></div>
            </div>
        </div>

        {{-- DATOS DEL PACIENTE Y OBRA SOCIAL --}}
        <div class="row g-2 p-3 rounded-3 bg-light border mb-4 small">
            <div class="col-md-6">
                <span class="text-muted">Paciente:</span>
                <strong class="text-dark ms-1 text-uppercase">{{ $patient?->name ?? 'Sin especificar' }}</strong>
            </div>
            <div class="col-md-6">
                <span class="text-muted">DNI / Documento:</span>
                <strong class="text-dark ms-1">{{ $patient?->document ?? 'S/D' }}</strong>
            </div>
            <div class="col-md-6">
                <span class="text-muted">Obra Social / Cobertura:</span>
                <strong class="text-dark ms-1">{{ $patient?->obraSocial?->nombre ?? 'Particular' }}</strong>
            </div>
            <div class="col-md-6">
                <span class="text-muted">N° Afiliado:</span>
                <strong class="text-dark ms-1">{{ $patient?->affiliate_number ?? '—' }}</strong>
            </div>
        </div>

        {{-- PRESCRIPCIÓN FARMACOLÓGICA (Rp/) --}}
        <div class="d-flex align-items-center gap-2 mb-3">
            <span class="rx-symbol">Rp/</span>
            <span class="text-muted small fw-bold text-uppercase">Prescripción Farmacológica</span>
        </div>

        @if(count($medications) > 0)
            @foreach($medications as $idx => $med)
                @php
                    $tipo = $med['type'] ?? 'permanente';
                    $esTemporal = ($tipo === 'temporal');
                    $dias = $med['duration_days'] ?? null;
                @endphp
                <div class="med-item {{ $esTemporal ? 'temporal' : 'permanente' }}">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <strong class="fs-6 text-dark">{{ $idx + 1 }}. {{ $med['name'] ?? 'Medicamento' }}</strong>
                        @if($esTemporal)
                            <span class="badge bg-warning text-dark rounded-pill px-2 py-1">
                                Tratamiento Temporal ({{ $dias ?: 15 }} días)
                            </span>
                        @else
                            <span class="badge bg-success text-white rounded-pill px-2 py-1">
                                Medicación Permanente / Crónica
                            </span>
                        @endif
                    </div>
                    <div class="small text-secondary">
                        <strong>Dosis:</strong> {{ $med['dose'] ?: 'Según indicación' }} ·
                        <strong>Frecuencia:</strong> {{ $med['frequency'] ?: 'Según indicación' }} ·
                        <strong>Vía:</strong> {{ $med['route'] ?? 'Oral' }}
                    </div>
                </div>
            @endforeach
        @else
            <div class="p-3 bg-light rounded-3 border text-muted small mb-3">
                Sin medicamentos estructurados cargados en esta consulta. Ver indicaciones generales abajo.
            </div>
        @endif

        {{-- INDICACIONES GENERALES AL PACIENTE (NUNCA INCLUYE NOTAS INTERNAS PRIVADAS) --}}
        @if(!empty($record->treatment))
            <div class="mt-4 p-3 rounded-3 border bg-white">
                <div class="small fw-bold text-uppercase text-primary mb-1">Indicaciones y Plan Terapéutico</div>
                <div class="small text-dark" style="white-space: pre-line;">{{ $record->treatment }}</div>
            </div>
        @endif

        @if(!empty($record->diagnosis))
            <div class="mt-3 small text-muted">
                <strong>Diagnóstico presuntivo / motivo:</strong> {{ \Illuminate\Support\Str::limit($record->diagnosis, 220) }}
            </div>
        @endif

        {{-- FIRMA DEL PROFESIONAL Y CÓDIGO QR DE VALIDACIÓN OFICIAL --}}
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mt-5 pt-3 border-top">
            <div class="d-flex align-items-center gap-3">
                @if(!empty($qrVerifyUrl))
                    <div class="p-2 bg-white border rounded-3 text-center shadow-sm">
                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=110x110&margin=4&data={{ urlencode($qrVerifyUrl) }}"
                             alt="QR Validación Receta"
                             width="96"
                             height="96"
                             style="display: block;">
                        <div style="font-size: 0.62rem; letter-spacing: 0.5px;" class="fw-bold text-dark mt-1">
                            {{ $qrHash ?? '' }}
                        </div>
                    </div>
                @endif
                <div class="small text-muted" style="max-width: 280px;">
                    <div class="fw-bold text-primary mb-1"><i class="bi bi-qr-code-scan me-1"></i>Receta Electrónica Verificable</div>
                    Escanee el código QR desde cualquier farmacia o celular para comprobar su autenticidad oficial.<br>
                    Válido para Farmacia Interna o farmacias externas.
                </div>
            </div>
            <div class="firma-linea">
                <div class="fw-bold text-dark">{{ $doctor?->name ?? 'Profesional Tratante' }}</div>
                <div class="small text-muted">{{ $record->specialty ?: ($doctor?->especialidad_clinica_label ?? 'Médico') }}</div>
            </div>
        </div>
    </div>

</body>
</html>
