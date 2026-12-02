<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Validación Oficial de Receta Médica — {{ $empresa?->nombre_comercial ?? 'Clínica' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        /* Diseño de alto contraste para validación móvil inmediata en farmacias */
        body {
            background: #0b0f19;
            color: #ffffff;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
        }
        .verify-card {
            max-width: 620px;
            width: 100%;
            background: #111827;
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.55);
        }
        .verify-header-ok {
            background: linear-gradient(135deg, #059669, #10b981);
            color: #ffffff;
        }
        .verify-header-fail {
            background: linear-gradient(135deg, #b91c1c, #ef4444);
            color: #ffffff;
        }
        .info-row {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 12px;
            padding: 12px 16px;
        }
    </style>
</head>
<body>
    <div class="verify-card">
        {{-- Cabecera de resultado de verificación criptográfica --}}
        <div class="p-4 text-center {{ $isValid ? 'verify-header-ok' : 'verify-header-fail' }}">
            <i class="bi {{ $isValid ? 'bi-patch-check-fill' : 'bi-shield-x' }} fs-1 d-block mb-2"></i>
            <h4 class="fw-bold mb-1">
                {{ $isValid ? 'RECETA MÉDICA AUTÉNTICA' : 'CÓDIGO DE VALIDACIÓN INVÁLIDO' }}
            </h4>
            <div class="small opacity-90">
                {{ $isValid ? 'Documento clínico emitido oficialmente y verificado en tiempo real.' : 'El código escaneado no corresponde a una receta emitida por esta institución.' }}
            </div>
        </div>

        @if($isValid)
            <div class="p-4">
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="info-row">
                            <div class="small" style="color: #94a3b8;">Institución Emisora</div>
                            <div class="fw-bold text-white">{{ $empresa?->nombre_comercial ?? 'Centro Médico' }}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-row">
                            <div class="small" style="color: #94a3b8;">N° Receta & Código</div>
                            <div class="fw-bold text-info">#{{ str_pad($record->id, 6, '0', STR_PAD_LEFT) }} · {{ $codigoQr }}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-row">
                            <div class="small" style="color: #94a3b8;">Profesional Prescriptor</div>
                            <div class="fw-bold text-white">{{ $doctor?->name ?? 'Médico Tratante' }}</div>
                            <div class="small" style="color: #cbd5e1;">{{ $record->specialty ?: ($doctor?->especialidad_clinica_label ?? 'Clínica') }}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-row">
                            <div class="small" style="color: #94a3b8;">Fecha de Emisión</div>
                            <div class="fw-bold text-white">{{ $record->created_at->format('d/m/Y H:i') }} hs</div>
                            <div class="small" style="color: #cbd5e1;">Paciente: {{ $patient?->name ?? 'Registrado' }}</div>
                        </div>
                    </div>
                </div>

                <h6 class="fw-bold text-uppercase small mb-3" style="color: #7dd3fc;">
                    <i class="bi bi-capsule-pill me-1"></i> Medicación Prescripta (Rp/)
                </h6>

                @forelse($medications as $idx => $med)
                    <div class="info-row mb-2">
                        <div class="d-flex justify-content-between align-items-center">
                            <strong class="text-white">{{ $idx + 1 }}. {{ $med['name'] ?? 'Medicamento' }}</strong>
                            @if(($med['type'] ?? 'permanente') === 'temporal')
                                <span class="badge bg-warning text-dark rounded-pill">Temporal ({{ $med['duration_days'] ?? 15 }} días)</span>
                            @else
                                <span class="badge bg-success text-white rounded-pill">Crónico / Permanente</span>
                            @endif
                        </div>
                        <div class="small mt-1" style="color: #cbd5e1;">
                            Dosis: {{ $med['dose'] ?: 'Según indicación' }} · Frecuencia: {{ $med['frequency'] ?: 'Según indicación' }} · Vía: {{ $med['route'] ?? 'Oral' }}
                        </div>
                    </div>
                @empty
                    <div class="info-row small" style="color: #cbd5e1;">
                        Receta de indicaciones clínicas generales sin medicamentos tabulados.
                    </div>
                @endforelse

                <div class="text-center mt-4 pt-3 small" style="border-top: 1px solid rgba(255,255,255,0.12); color: #94a3b8;">
                    Validación digital antifalsificación · Las notas clínicas privadas nunca se exhiben en este comprobante.
                </div>
            </div>
        @endif
    </div>
</body>
</html>
