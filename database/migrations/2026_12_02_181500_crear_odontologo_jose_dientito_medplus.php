<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * Migración idempotente para dar de alta al odontólogo Dr. José Dientito en la clínica MedPlus,
 * habilitarle su perfil profesional y registrar la documentación de rangos dinámicos en el manual y novedades.
 */
return new class extends Migration
{
    public function up(): void
    {
        $now = now();

        // 1. Localizar la clínica MedPlus (por slug o nombre comercial, con respaldo en la primera clínica activa)
        $medplus = DB::table('empresas')
            ->where('slug', 'med-plus')
            ->orWhere('nombre_comercial', 'like', '%MedPlus%')
            ->orWhere('nombre_comercial', 'like', '%Med Plus%')
            ->orderBy('id')
            ->first();

        if (!$medplus) {
            $medplus = DB::table('empresas')->orderBy('id')->first();
        }

        if ($medplus) {
            // Asegurar que la clínica tenga activos los módulos necesarios para Odontología, HCE y Turnos
            if (Schema::hasTable('empresa_config')) {
                $updatesConfig = ['updated_at' => $now];
                if (Schema::hasColumn('empresa_config', 'mod_odontograma')) {
                    $updatesConfig['mod_odontograma'] = 1;
                }
                if (Schema::hasColumn('empresa_config', 'mod_hce')) {
                    $updatesConfig['mod_hce'] = 1;
                }
                if (Schema::hasColumn('empresa_config', 'mod_turnos')) {
                    $updatesConfig['mod_turnos'] = 1;
                }
                DB::table('empresa_config')
                    ->where('empresa_id', $medplus->id)
                    ->update($updatesConfig);
            }

            // 2. Crear o actualizar al Dr. José Dientito en MedPlus
            $emailOdonto = 'dientito@medplus.com';
            $datosUsuario = [
                'name'                  => 'Dr. José Dientito',
                'password'              => Hash::make('123456'),
                'empresa_id'            => $medplus->id,
                'role'                  => 'usuario',
                'sub_role'              => 'cajero', // Rol interno de Profesional Médico / Especialista
                'can_register_expenses' => 1,        // Habilitado para Historia Clínica Digital y Recetas
                'can_manage_purchases'  => 0,
                'can_sell'              => 0,
                'activo'                => 1,
                'status'                => 'activo',
                'updated_at'            => $now,
            ];

            if (Schema::hasColumn('users', 'especialidad_clinica')) {
                $datosUsuario['especialidad_clinica'] = 'odontologia';
            }
            if (Schema::hasColumn('users', 'consultorio')) {
                $datosUsuario['consultorio'] = 'Consultorio Odontológico 1';
            }

            $existente = DB::table('users')->where('email', $emailOdonto)->first();

            if ($existente) {
                DB::table('users')->where('id', $existente->id)->update($datosUsuario);
                $userId = $existente->id;
            } else {
                $datosUsuario['email'] = $emailOdonto;
                $datosUsuario['created_at'] = $now;
                $userId = DB::table('users')->insertGetId($datosUsuario);
            }

            // 3. Crear o asegurar su configuración profesional para que figure en la Agenda de Turnos
            if (Schema::hasTable('profesionales_config')) {
                $configProf = DB::table('profesionales_config')->where('user_id', $userId)->first();
                if (!$configProf) {
                    DB::table('profesionales_config')->insert([
                        'empresa_id'     => $medplus->id,
                        'user_id'        => $userId,
                        'tipo_contrato'  => 'fijo',
                        'sueldo_base'    => 0,
                        'tipo_comision'  => 'porcentaje',
                        'valor_comision' => 0,
                        'token_portal'   => Str::random(32),
                        'especialidades' => json_encode(['Odontología']),
                        'created_at'     => $now,
                        'updated_at'     => $now,
                    ]);
                }
            }
        }

        // 4. Actualizar Manual Interactivo Contextual (HelpArticles)
        if (Schema::hasTable('help_articles')) {
            $articulos = [
                [
                    'title'       => 'Ayuda-Memoria de Rangos Normales en Signos Vitales y Laboratorio',
                    'route_name'  => 'empresa.medical_records.create',
                    'role_target' => 'all',
                    'category'    => 'Historia Clínica & Estudios',
                    'icon'        => 'bi-activity',
                    'order'       => 16,
                    'content'     => '<h6>Indicadores Automáticos en Vivo (▲ / ▼ / ✓)</h6>
<p>Debajo de cada parámetro de <strong>Signos Vitales</strong>, <strong>Laboratorio Clínico</strong> y <strong>Cardiología</strong> el sistema muestra de forma discreta el rango de referencia normal.</p>
<ul>
<li><strong>✓ Dentro de rango normal (verde):</strong> El valor ingresado está dentro de los parámetros esperados.</li>
<li><strong>▲ Por arriba del rango (ámbar/rojo):</strong> Alerta visual inmediata indicando exceso sobre el límite superior aprobado.</li>
<li><strong>▼ Por abajo del rango (celeste/rojo):</strong> Alerta visual inmediata indicando déficit por debajo del límite mínimo aprobado.</li>
</ul>
<p>También puede cargar parámetros adicionales de cualquier estudio externo (indicando valor, unidad y rango de referencia) y el sistema evaluará automáticamente si está en rango.</p>',
                ],
                [
                    'title'       => 'Estación Exclusiva para Odontólogos (Odontograma FDI)',
                    'route_name'  => 'empresa.usuarios.index',
                    'role_target' => 'all',
                    'category'    => 'Personal & Especialidades',
                    'icon'        => 'bi-person-badge',
                    'order'       => 17,
                    'content'     => '<h6>Cómo configurar un Odontólogo o Especialista</h6>
<p>Al crear o editar un profesional en <strong>Personal → Lista de Personal</strong>, seleccione su <strong>Especialidad Clínica</strong> (por ejemplo <em>Odontología — Odontograma FDI</em>) y su <strong>Consultorio / Box</strong>.</p>
<ul>
<li>Cuando ese profesional inicia sesión, ve un menú limpio enfocado exclusivamente en su consultorio, sin paneles administrativos que lo distraigan.</li>
<li>Al abrir una consulta, se despliega automáticamente el <strong>Odontograma FDI interactivo</strong> arrastrando el historial bucal acumulado del paciente.</li>
</ul>',
                ],
                [
                    'title'       => 'Dictado por Voz, Redacción Formal con IA y Receta con Código QR',
                    'route_name'  => 'empresa.medical_records.create',
                    'role_target' => 'all',
                    'category'    => 'Inteligencia Artificial Clínica',
                    'icon'        => 'bi-mic-fill',
                    'order'       => 18,
                    'content'     => '<h6>Redacción Médica Formal y Recetas Verificables por QR</h6>
<ul>
<li><strong>Dictar en Voz Alta:</strong> Pulse el botón de micrófono, relate libremente la consulta y luego presione <em>Redactar Informe Formal (IA)</em> para transformar su borrador en lenguaje médico técnico.</li>
<li><strong>Lectura de Estudios con IA:</strong> Suba un PDF o foto de laboratorio; el sistema lo archiva en el servidor especial de datos pesados y completa automáticamente los parámetros evaluando los rangos (▲ / ▼ / ✓).</li>
<li><strong>Receta Médica con QR:</strong> Cada receta oficial impresa genera un código QR antifalsificación verificable desde cualquier farmacia.</li>
</ul>',
                ],
                [
                    'title'       => 'Facturas de Compra IA y Listas de Precios por Lotes en Farmacia',
                    'route_name'  => 'empresa.ai.purchase-invoice',
                    'role_target' => 'all',
                    'category'    => 'Farmacia & Compras IA',
                    'icon'        => 'bi-receipt-cutoff',
                    'order'       => 19,
                    'content'     => '<h6>Automatización de Compras y Actualización Masiva de Precios</h6>
<ul>
<li><strong>Facturas de Compra IA:</strong> Suba el comprobante de droguería; la IA reconoce si el proveedor es nuevo o existente, actualiza costos y precios respetando exactamente el margen histórico de cada artículo y da de alta artículos nuevos tras su confirmación.</li>
<li><strong>Listas de Precios por Lotes:</strong> Procese listas de 16.000+ artículos en bloques de 250, 500 o 1.000 por ciclo sin saturar el servidor.</li>
</ul>',
                ],
            ];

            foreach ($articulos as $art) {
                $yaExiste = DB::table('help_articles')
                    ->where('route_name', $art['route_name'])
                    ->where('title', $art['title'])
                    ->exists();

                if (!$yaExiste) {
                    DB::table('help_articles')->insert(array_merge($art, [
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]));
                }
            }
        }

        // 5. Registrar Novedad visible para los usuarios (Changelog)
        if (Schema::hasTable('system_updates')) {
            $tituloNov = 'Rangos Normales en Vivo (▲/▼) para Signos Vitales y Estudios de Laboratorio + Menú Limpio por Especialidad';
            $yaExisteNov = DB::table('system_updates')->where('title', $tituloNov)->exists();

            if (!$yaExisteNov) {
                DB::table('system_updates')->insert([
                    'title'        => $tituloNov,
                    'category'     => 'Salud & HCE',
                    'version'      => 'v2.6',
                    'description'  => 'Al cargar signos vitales, laboratorio completo (hemograma, perfil lipídico, glucemia, función renal, tiroides, hepatograma) o estudios libres, el sistema muestra automáticamente debajo de cada campo los valores normales de referencia con flechas discretas (▲ arriba / ▼ abajo / ✓ en rango). Además, cada profesional médico u odontólogo cuenta ahora con un menú lateral limpio adaptado a su especialidad.',
                    'publish_date' => $now->toDateString(),
                    'created_at'   => $now,
                    'updated_at'   => $now,
                ]);
            }
        }
    }

    public function down(): void
    {
        // Migración estrictamente aditiva: no se eliminan usuarios ni artículos en reversión automática.
    }
};
