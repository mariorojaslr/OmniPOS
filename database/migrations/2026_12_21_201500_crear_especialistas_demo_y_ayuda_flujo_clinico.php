<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\Empresa;
use App\Models\User;
use App\Models\ProfesionalConfig;
use App\Models\HelpArticle;
use App\Models\SystemUpdate;

return new class extends Migration
{
    /**
     * Crea el equipo completo de Especialistas Demo en las clínicas de demostración
     * (Clínico, Odontólogo, Kinesiólogo, Traumatólogo, Cardiólogo y Recepcionista),
     * y actualiza el Manual Interactivo y el Registro de Novedades.
     */
    public function up(): void
    {
        // Buscar la clínica principal de prueba (MedPlus o primera clínica activa)
        $medplus = Empresa::whereIn('slug', ['medplus', 'med-plus'])->first()
            ?? Empresa::where('nombre_comercial', 'like', '%Med%Plus%')->first()
            ?? Empresa::where('activo', true)->first();

        if ($medplus) {
            $especialistasDemo = [
                [
                    'name' => 'Dr. Clínico Demo',
                    'email' => 'clinico.demo@medplus.com',
                    'sub_role' => 'cajero',
                    'especialidad_clinica' => 'clinica_general',
                    'consultorio' => 'Consultorio Clínico 1',
                    'can_register_expenses' => true,
                    'can_sell' => false,
                ],
                [
                    'name' => 'Dr. Odontólogo Demo',
                    'email' => 'odontologo.demo@medplus.com',
                    'sub_role' => 'cajero',
                    'especialidad_clinica' => 'odontologia',
                    'consultorio' => 'Consultorio Odontológico 1',
                    'can_register_expenses' => true,
                    'can_sell' => false,
                ],
                [
                    'name' => 'Lic. Kinesiólogo Demo',
                    'email' => 'kinesiologo.demo@medplus.com',
                    'sub_role' => 'cajero',
                    'especialidad_clinica' => 'kinesiologia',
                    'consultorio' => 'Box Kinesiología 1',
                    'can_register_expenses' => true,
                    'can_sell' => false,
                ],
                [
                    'name' => 'Dr. Traumatólogo Demo',
                    'email' => 'traumatologo.demo@medplus.com',
                    'sub_role' => 'cajero',
                    'especialidad_clinica' => 'traumatologia',
                    'consultorio' => 'Consultorio Traumatología 1',
                    'can_register_expenses' => true,
                    'can_sell' => false,
                ],
                [
                    'name' => 'Dr. Cardiólogo Demo',
                    'email' => 'cardiologo.demo@medplus.com',
                    'sub_role' => 'cajero',
                    'especialidad_clinica' => 'cardiologia',
                    'consultorio' => 'Consultorio Cardiología 1',
                    'can_register_expenses' => true,
                    'can_sell' => false,
                ],
                [
                    'name' => 'Recepcionista Demo',
                    'email' => 'recepcion.demo@medplus.com',
                    'sub_role' => 'empleado',
                    'especialidad_clinica' => 'recepcion',
                    'consultorio' => 'Recepción Central',
                    'can_register_expenses' => false,
                    'can_sell' => true,
                ],
            ];

            foreach ($especialistasDemo as $esp) {
                $user = User::updateOrCreate(
                    ['email' => $esp['email']],
                    [
                        'name' => $esp['name'],
                        'password' => Hash::make('123456'),
                        'role' => 'usuario',
                        'sub_role' => $esp['sub_role'],
                        'empresa_id' => $medplus->id,
                        'especialidad_clinica' => $esp['especialidad_clinica'],
                        'consultorio' => $esp['consultorio'],
                        'can_register_expenses' => $esp['can_register_expenses'],
                        'can_manage_purchases' => false,
                        'can_sell' => $esp['can_sell'],
                        'activo' => true,
                        'status' => 'activo',
                        'email_verified_at' => now(),
                    ]
                );

                // Crear configuración de profesional con token de portal móvil para los médicos
                if ($esp['sub_role'] === 'cajero') {
                    ProfesionalConfig::firstOrCreate(
                        ['user_id' => $user->id],
                        [
                            'empresa_id' => $medplus->id,
                            'tipo_contrato' => 'porcentaje',
                            'sueldo_base' => 0,
                            'tipo_comision' => 'porcentaje',
                            'valor_comision' => 30,
                            'token_portal' => Str::random(32),
                            'especialidades' => [$esp['especialidad_clinica']],
                        ]
                    );
                }
            }
        }

        // Actualizar Manual Interactivo Flotante (usando columnas reales: route_name, title, content, is_active)
        HelpArticle::updateOrCreate(
            ['route_name' => 'empresa.recepcion.index'],
            [
                'title' => 'Hub de Recepción, Pre-Consulta y Bitácora Diaria',
                'content' => "<h5>¿Cómo trabajar en Recepción?</h5>
                    <ul>
                        <li><strong>Fichar Arribo:</strong> Con 1 clic marcás la llegada del paciente y lo ingresás a Sala de Espera con auditoría automática de puntualidad.</li>
                        <li><strong>Digitalizar Estudios (con o sin turno):</strong> Subí análisis, radiografías, ecografías u órdenes médicas eligiendo el tipo de estudio y una nota. <strong>Aparecen al instante en la Historia Clínica y en la pantalla de consulta del médico.</strong></li>
                        <li><strong>Nota de Admisión y Cobro de Coseguro:</strong> Registrá novedades administrativas en el turno y cobrá el coseguro directo desde la tarjeta.</li>
                        <li><strong>Bitácora del Día:</strong> Abajo queda el registro completo de estudios digitalizados, arribos y cobros realizados en la jornada.</li>
                    </ul>",
                'is_active' => true,
            ]
        );

        HelpArticle::updateOrCreate(
            ['route_name' => 'empresa.medical_records.patient_history'],
            [
                'title' => 'Dossier Clínico por Especialidad y Switch de Vista Owner',
                'content' => "<h5>Historia Clínica Aislada por Especialidad</h5>
                    <ul>
                        <li><strong>Médico Clínico / Especialistas:</strong> Ven arriba el resumen de Últimos Signos Vitales (Presión Arterial, Glucemia, FC, SpO₂, Temp, Peso), la Curva de Evolución Clínica y los Estudios Digitalizados por Recepción.</li>
                        <li><strong>Odontólogo:</strong> Ve arriba directamente el Odontograma Integral Acumulado FDI y sus evoluciones dentales.</li>
                        <li><strong>Switch de Perspectiva (Owner / Director):</strong> Desde el selector <em>👁️ Vista</em> de la barra superior podés alternar en vivo entre Clínico, Odontólogo, Traumatólogo, Kinesiólogo, Cardiólogo y Recepcionista para auditar exactamente qué ve cada rol.</li>
                    </ul>",
                'is_active' => true,
            ]
        );

        HelpArticle::updateOrCreate(
            ['route_name' => 'owner.empresas.create'],
            [
                'title' => 'Alta Completa de Nueva Clínica (Logo, Colores y Módulos)',
                'content' => "<h5>Activación de Clínica Lista en Minutos</h5>
                    <p>Desde esta pantalla cargás en un solo paso el <strong>Logo Oficial</strong>, el <strong>Slug único</strong> (<code>/clinica/tu-slug</code>), el <strong>Código de Smart TV</strong>, los <strong>3 colores institucionales</strong>, el <strong>Plan contratado</strong>, la <strong>contraseña inicial</strong> del administrador y los <strong>módulos activos</strong> (Turnos, HCE, Odontograma, Internación y Farmacia Interna).</p>",
                'is_active' => true,
            ]
        );

        // Registrar Novedad pública visible en el Changelog del sistema
        SystemUpdate::updateOrCreate(
            ['title' => 'v2.7 — Switch de Vista Clínica para Owner, Traumatología, Buscador Libre sin Turno y Recepción Profunda'],
            [
                'description' => 'Se incorporó el selector de perspectiva clínica en vivo para el Owner/Director (Clínico, Odontólogo, Traumatólogo, Kinesiólogo, Cardiólogo y Recepción), alta completa de clínicas con logo y 3 colores desde la creación, pestaña estructurada de Traumatología, tarjeta superior de Presión Arterial y Signos Vitales en Historia Clínica, buscador instantáneo de pacientes sin turno para revisiones libres, conexión directa de estudios digitalizados por Recepción hacia la pantalla del médico, bitácora diaria de recepción y equipo completo de Especialistas Demo.',
                'type' => 'feature',
                'publish_date' => now()->toDateString(),
            ]
        );
    }

    public function down(): void
    {
        // Migración aditiva y no destructiva
    }
};
