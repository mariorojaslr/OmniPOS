<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso Exclusivo — {{ $empresa->nombre_comercial }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">

    @php
        // Tomar colores y logo propios de la clínica para experiencia 100% marca blanca
        $cfg = $empresa->config;
        $colorPrimario = $cfg?->color_primary ?? '#0ea5e9';
        $colorSecundario = $cfg?->color_secondary ?? '#10b981';

        // Resolver URL segura del logo de la empresa (local-media o ruta pública)
        $logoUrl = null;
        if (!empty($empresa->logo)) {
            if (str_starts_with($empresa->logo, 'http')) {
                $logoUrl = $empresa->logo;
            } else {
                $logoUrl = route('local.media', ['path' => ltrim($empresa->logo, '/')]);
            }
        } elseif (!empty($cfg?->logo_path)) {
            $logoUrl = str_starts_with($cfg->logo_path, 'http')
                ? $cfg->logo_path
                : route('local.media', ['path' => ltrim($cfg->logo_path, '/')]);
        }
    @endphp

    <style>
        /* Fondo oscuro elegante con alto contraste y acentos de la clínica */
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            margin: 0;
            background:
                radial-gradient(circle at 20% 20%, {{ $colorPrimario }}28, transparent 45%),
                radial-gradient(circle at 80% 80%, {{ $colorSecundario }}22, transparent 45%),
                #0b0f19;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .clinic-login-card {
            width: 100%;
            max-width: 440px;
            background: #111827;
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-top: 4px solid {{ $colorPrimario }};
            border-radius: 24px;
            padding: 36px 32px;
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.65);
        }

        .clinic-logo-box {
            width: 96px;
            height: 96px;
            border-radius: 50%;
            background: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 18px;
            overflow: hidden;
            padding: 10px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.45);
        }

        .clinic-logo-box img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }

        .form-control-clinic {
            background: #f8fafc !important;
            color: #0f172a !important;
            border: 2px solid transparent;
            border-radius: 12px;
            padding: 12px 14px;
            font-weight: 600;
        }

        .form-control-clinic:focus {
            border-color: {{ $colorPrimario }};
            box-shadow: 0 0 0 4px {{ $colorPrimario }}33;
        }

        .btn-clinic-submit {
            background: linear-gradient(135deg, {{ $colorPrimario }}, {{ $colorSecundario }});
            border: none;
            color: #ffffff;
            font-weight: 800;
            padding: 13px;
            border-radius: 12px;
            font-size: 1rem;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .btn-clinic-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px {{ $colorPrimario }}44;
            color: #ffffff;
        }
    </style>
</head>
<body>

    <div class="clinic-login-card">
        {{-- Logo e identidad exclusiva de la clínica --}}
        <div class="text-center mb-4">
            <div class="clinic-logo-box">
                @if($logoUrl)
                    <img src="{{ $logoUrl }}" alt="Logo {{ $empresa->nombre_comercial }}">
                @else
                    <i class="bi bi-hospital-fill fs-1" style="color: {{ $colorPrimario }};"></i>
                @endif
            </div>
            <span class="badge rounded-pill px-3 py-1 mb-2 fw-bold" style="background: {{ $colorPrimario }}22; color: #ffffff; border: 1px solid {{ $colorPrimario }}66;">
                <i class="bi bi-shield-lock-fill me-1"></i> Portal Exclusivo del Personal
            </span>
            <h4 class="fw-extrabold text-white mb-1">{{ $empresa->nombre_comercial }}</h4>
            <p class="small mb-0" style="color: #cbd5e1;">Ingresá con tu usuario institucional autorizado</p>
        </div>

        {{-- Errores de validación / aislamiento --}}
        @if($errors->any())
            <div class="alert alert-danger border-0 rounded-3 py-2 px-3 small fw-semibold mb-3" style="background: rgba(239, 68, 68, 0.18); color: #fecaca; border: 1px solid rgba(239, 68, 68, 0.4) !important;">
                <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('clinic.login.submit', $empresa->slug) }}">
            @csrf

            <div class="mb-3">
                <label class="form-label small fw-bold text-white">Correo Electrónico</label>
                <input type="email" name="email" value="{{ old('email') }}" class="form-control form-control-clinic" placeholder="profesional@clinica.com" required autofocus>
            </div>

            <div class="mb-3">
                <label class="form-label small fw-bold text-white">Contraseña</label>
                <input type="password" name="password" class="form-control form-control-clinic" placeholder="••••••••" required>
            </div>

            <div class="form-check mb-4">
                <input class="form-check-input" type="checkbox" name="remember" id="rememberClinic">
                <label class="form-check-label small" style="color: #cbd5e1;" for="rememberClinic">
                    Mantener sesión iniciada en este puesto
                </label>
            </div>

            <button type="submit" class="btn btn-clinic-submit w-100 mb-3">
                <i class="bi bi-box-arrow-in-right me-2"></i> INGRESAR A {{ strtoupper($empresa->nombre_comercial) }}
            </button>

            <div class="text-center pt-2 border-top border-secondary border-opacity-25">
                <small style="color: #94a3b8;">
                    <i class="bi bi-lock-fill me-1"></i> Entorno aislado exclusivo • Tus datos no se comparten con ninguna otra institución.
                </small>
            </div>
        </form>
    </div>

</body>
</html>
