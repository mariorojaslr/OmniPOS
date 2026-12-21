@extends('layouts.admin')

@section('content')
<div class="row justify-content-center mt-4 mb-5">
    <div class="col-lg-9 col-md-10">

        <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
            <div class="card-header bg-white fw-bold text-dark py-3 d-flex justify-content-between align-items-center">
                <span><i class="bi bi-hospital me-2 text-primary"></i>Alta Completa de Nueva Clínica / Empresa</span>
                <a href="{{ route('owner.empresas.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                    <i class="bi bi-arrow-left me-1"></i> Volver
                </a>
            </div>

            <div class="card-body p-4">
                @if ($errors->any())
                    <div class="alert alert-danger rounded-3">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('owner.empresas.store') }}" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="_form_modulos" value="1">

                    {{-- BLOQUE 1: IDENTIDAD VISUAL, LOGO Y ENLACES MARCA BLANCA --}}
                    <div class="p-3 rounded-4 border border-info border-opacity-50 mb-4" style="background: #f0f9ff;">
                        <h6 class="fw-bold text-dark mb-3">
                            <i class="bi bi-palette2 me-2 text-primary"></i>1. Identidad Visual, Logo y Enlaces Exclusivos
                        </h6>
                        <div class="row g-3 align-items-center mb-3">
                            <div class="col-md-3 text-center">
                                <div id="logoPreviewWrapper" class="border rounded-4 bg-white d-flex align-items-center justify-content-center mx-auto text-muted overflow-hidden shadow-sm" style="width: 96px; height: 96px;">
                                    <i class="bi bi-image fs-1" id="logoPlaceholderIcon"></i>
                                    <img id="logoPreviewImg" src="" alt="Vista previa del logo" class="d-none" style="max-width: 100%; max-height: 100%; object-fit: contain;">
                                </div>
                            </div>
                            <div class="col-md-9">
                                <label class="form-label fw-bold small text-dark mb-1">Logo Oficial de la Clínica (PNG / JPG / WEBP)</label>
                                <input type="file" name="logo" id="inputLogoClinica" class="form-control form-control-sm" accept="image/*">
                                <small class="text-muted">Se aplicará automáticamente en la puerta exclusiva de ingreso, recetas con QR, certificados y panel interno.</small>
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label fw-bold small text-dark mb-1">Slug de Acceso Exclusivo</label>
                                <input type="text" name="slug" id="inputSlugClinica" class="form-control form-control-sm" value="{{ old('slug') }}" placeholder="ej: policlinica-camioneros">
                                <small class="text-muted">URL: <code>/clinica/tu-slug</code> (se autogenera si lo dejás vacío).</small>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-bold small text-dark mb-1">Código Corto Smart TV</label>
                                <input type="text" name="tv_code" id="inputTvCode" class="form-control form-control-sm" maxlength="12" value="{{ old('tv_code') }}" placeholder="ej: cami">
                                <small class="text-muted">URL TV: <code>/tv/codigo32</code></small>
                            </div>
                            <div class="col-md-5">
                                <label class="form-label fw-bold small text-dark mb-1">3 Colores Institucionales</label>
                                <div class="d-flex gap-2">
                                    <div class="flex-fill text-center">
                                        <input type="color" name="color_primary" class="form-control form-control-color w-100" value="{{ old('color_primary', '#0ea5e9') }}" title="Color Primario">
                                        <small class="text-muted d-block" style="font-size: 0.7rem;">Primario</small>
                                    </div>
                                    <div class="flex-fill text-center">
                                        <input type="color" name="color_secondary" class="form-control form-control-color w-100" value="{{ old('color_secondary', '#10b981') }}" title="Color Secundario">
                                        <small class="text-muted d-block" style="font-size: 0.7rem;">Secundario</small>
                                    </div>
                                    <div class="flex-fill text-center">
                                        <input type="color" name="color_accent" class="form-control form-control-color w-100" value="{{ old('color_accent', '#f59e0b') }}" title="Color Acento">
                                        <small class="text-muted d-block" style="font-size: 0.7rem;">Acento</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- BLOQUE 2: DATOS COMERCIALES Y CREDENCIALES DEL ADMINISTRADOR --}}
                    <h6 class="fw-bold text-dark mb-3">
                        <i class="bi bi-building-check me-2 text-primary"></i>2. Datos de la Clínica y Administrador Principal
                    </h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-dark">Nombre Comercial <span class="text-danger">*</span></label>
                            <input type="text" name="nombre_comercial" id="inputNombreComercial" class="form-control @error('nombre_comercial') is-invalid @enderror" value="{{ old('nombre_comercial') }}" placeholder="Ej: Policlínica Camioneros" required>
                            @error('nombre_comercial')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-dark">Razón Social</label>
                            <input type="text" name="razon_social" class="form-control" value="{{ old('razon_social') }}" placeholder="Ej: Sindicato de Choferes de Camiones">
                        </div>
                        <div class="col-md-5">
                            <label class="form-label fw-bold small text-dark">Email del Administrador <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="admin@clinica.com" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold small text-dark">Contraseña Inicial</label>
                            <input type="text" name="password" class="form-control @error('password') is-invalid @enderror" value="{{ old('password') }}" placeholder="Opcional (mín. 6 caracteres)">
                            <small class="text-muted">Si la dejás vacía se genera una clave automática segura.</small>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold small text-dark">Teléfono</label>
                            <input type="text" name="telefono" class="form-control" value="{{ old('telefono') }}" placeholder="Ej: 3804-123456">
                        </div>
                    </div>

                    {{-- BLOQUE 3: PLAN DE SUSCRIPCIÓN Y ACTIVACIÓN --}}
                    <h6 class="fw-bold text-dark mb-3">
                        <i class="bi bi-award me-2 text-primary"></i>3. Plan Contratado y Estado de Activación
                    </h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-5">
                            <label class="form-label fw-bold small text-primary">Plan de Suscripción</label>
                            <select name="plan_id" class="form-select border-primary">
                                <option value="">Sin Plan asignado</option>
                                @foreach($planes as $plan)
                                    <option value="{{ $plan->id }}" {{ old('plan_id') == $plan->id ? 'selected' : '' }}>
                                        {{ $plan->name ?? $plan->nombre }} ({{ env('APP_CURRENCY', '$') }}{{ number_format((float)($plan->price ?? $plan->precio ?? 0), 0, ',', '.') }}/mes)
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold small text-dark">Estado Inicial</label>
                            <select name="status" class="form-select">
                                <option value="activa" {{ old('status', 'activa') === 'activa' ? 'selected' : '' }}>🟢 Activa (Operativa de inmediato)</option>
                                <option value="mora" {{ old('status') === 'mora' ? 'selected' : '' }}>🟡 En Mora (Aviso de pago)</option>
                                <option value="suspendida" {{ old('status') === 'suspendida' ? 'selected' : '' }}>🔴 Suspendida</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold small text-dark">Primer Vencimiento</label>
                            <input type="date" name="fecha_vencimiento" class="form-control" value="{{ old('fecha_vencimiento', now()->addDays(30)->format('Y-m-d')) }}">
                        </div>
                    </div>

                    {{-- BLOQUE 4: CONFIGURACIÓN CLÍNICA Y MÓDULOS HABILITADOS --}}
                    <div class="p-3 rounded-4 border bg-light mb-4">
                        <h6 class="fw-bold text-dark mb-3">
                            <i class="bi bi-sliders me-2 text-primary"></i>4. Perfil Clínico y Módulos Habilitados
                        </h6>
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-dark">Tipo de Institución</label>
                                <select name="tipo_clinica" class="form-select">
                                    <option value="clinica_general" {{ old('tipo_clinica', 'clinica_general') === 'clinica_general' ? 'selected' : '' }}>🏥 Clínica General / Policlínica / Consultorios</option>
                                    <option value="clinica_odontologica" {{ old('tipo_clinica') === 'clinica_odontologica' ? 'selected' : '' }}>🦷 Clínica Odontológica Exclusiva</option>
                                    <option value="unidad_coronaria" {{ old('tipo_clinica') === 'unidad_coronaria' ? 'selected' : '' }}>🫀 Centro Cardiológico / Unidad Coronaria</option>
                                    <option value="centro_rehabilitacion" {{ old('tipo_clinica') === 'centro_rehabilitacion' ? 'selected' : '' }}>🏃 Centro de Kinesiología y Rehabilitación</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold small text-dark">Terminología de Espacios</label>
                                <select name="terminologia_espacio" class="form-select">
                                    <option value="consultorio" {{ old('terminologia_espacio', 'consultorio') === 'consultorio' ? 'selected' : '' }}>Consultorios</option>
                                    <option value="sillon" {{ old('terminologia_espacio') === 'sillon' ? 'selected' : '' }}>Sillones Odontológicos</option>
                                    <option value="box" {{ old('terminologia_espacio') === 'box' ? 'selected' : '' }}>Boxes de Atención</option>
                                    <option value="sala" {{ old('terminologia_espacio') === 'sala' ? 'selected' : '' }}>Salas</option>
                                </select>
                            </div>
                        </div>

                        <div class="row g-2">
                            <div class="col-md-4 col-sm-6">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="mod_turnos" id="modTurnos" value="1" checked>
                                    <label class="form-check-label fw-semibold small text-dark" for="modTurnos">📅 Agenda, Turnos y Smart TV</label>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-6">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="mod_hce" id="modHce" value="1" checked>
                                    <label class="form-check-label fw-semibold small text-dark" for="modHce">🩺 Historia Clínica (HCE) + IA</label>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-6">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="mod_odontograma" id="modOdonto" value="1">
                                    <label class="form-check-label fw-semibold small text-dark" for="modOdonto">🦷 Odontograma FDI</label>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-6">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="mod_internaciones" id="modInternacion" value="1">
                                    <label class="form-check-label fw-semibold small text-dark" for="modInternacion">🛏️ Internación y Camas</label>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-6">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="mod_farmacia" id="modFarmacia" value="1">
                                    <label class="form-check-label fw-semibold small text-dark" for="modFarmacia">💊 Farmacia Interna</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center pt-2">
                        <a href="{{ route('owner.empresas.index') }}" class="btn btn-outline-secondary rounded-pill px-4">
                            Cancelar
                        </a>

                        <button type="submit" class="btn btn-primary rounded-pill px-5 py-2 fw-bold shadow-sm">
                            <i class="bi bi-check-circle-fill me-2"></i> Crear y Activar Clínica
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>

{{-- Previsualización del logo y autogeneración inteligente del slug y código TV --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const inputLogo = document.getElementById('inputLogoClinica');
    const previewImg = document.getElementById('logoPreviewImg');
    const placeholderIcon = document.getElementById('logoPlaceholderIcon');
    const inputNombre = document.getElementById('inputNombreComercial');
    const inputSlug = document.getElementById('inputSlugClinica');
    const inputTv = document.getElementById('inputTvCode');

    let slugEditadoManualmente = false;
    let tvEditadoManualmente = false;

    if (inputSlug) inputSlug.addEventListener('input', () => { slugEditadoManualmente = inputSlug.value.trim() !== ''; });
    if (inputTv) inputTv.addEventListener('input', () => { tvEditadoManualmente = inputTv.value.trim() !== ''; });

    if (inputNombre) {
        inputNombre.addEventListener('input', function () {
            const normalizado = this.value
                .toLowerCase()
                .normalize('NFD').replace(/[\u0300-\u036f]/g, '')
                .replace(/[^a-z0-9]+/g, '-')
                .replace(/^-+|-+$/g, '');
            if (!slugEditadoManualmente && inputSlug) {
                inputSlug.value = normalizado;
            }
            if (!tvEditadoManualmente && inputTv) {
                inputTv.value = normalizado.replace(/-/g, '').substring(0, 6);
            }
        });
    }

    if (inputLogo) {
        inputLogo.addEventListener('change', function (e) {
            const file = e.target.files && e.target.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = function (ev) {
                previewImg.src = ev.target.result;
                previewImg.classList.remove('d-none');
                if (placeholderIcon) placeholderIcon.classList.add('d-none');
            };
            reader.readAsDataURL(file);
        });
    }
});
</script>
@endsection
