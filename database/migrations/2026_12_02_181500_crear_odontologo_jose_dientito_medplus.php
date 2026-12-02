<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use App\Models\HelpArticle;
use App\Models\SystemUpdate;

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

        // 4. Actualizar Manual Interactivo Contextual (HelpArticles con las columnas reales de la tabla)
        if (Schema::hasTable('help_articles')) {
            $articulos = [
                [
                    'route_name' => 'empresa.usuarios.index',
                    'title'      => '🦷 Personal Médico, Especialidades y Estación Exclusiva para Odontólogos',
                    'content'    => '<p>Al crear o editar un profesional en <strong>Personal → Lista de Personal</strong>, seleccioná su <strong>Especialidad Clínica</strong> (por ejemplo <em>Odontología — Odontograma FDI</em>) y su <strong>Consultorio / Box</strong>.</p>
<ul>
<li>Cuando ese profesional inicia sesión, ve un menú limpio enfocado exclusivamente en su consultorio, sin paneles administrativos que lo distraigan.</li>
<li>Al abrir una consulta, se despliega automáticamente el <strong>Odontograma FDI interactivo</strong> arrastrando el historial bucal acumulado del paciente.</li>
</ul>',
                    'video_url'  => null,
                ],
                [
                    'route_name' => 'empresa.ai.purchase-invoice',
                    'title'      => '🤖 Facturas de Compra con Inteligencia Artificial (Farmacia)',
                    'content'    => '<p>Subí la factura de tu droguería o proveedor (PDF, foto, Excel o CSV) y dejá que la IA trabaje por vos:</p>
<ul>
<li><strong>Proveedor Automático:</strong> Si es un proveedor existente lo reconoce; si es nuevo lo da de alta al grabar.</li>
<li><strong>Respeto del Margen Histórico:</strong> Para cada medicamento existente calcula tu modalidad previa de precios y propone el nuevo precio de venta actualizado.</li>
<li><strong>Revisión en 1 Clic:</strong> Verificás la tabla editable y pulsás <em>Aceptar y Grabar en Stock</em> para actualizar stock, Kardex y Compras automáticamente.</li>
</ul>',
                    'video_url'  => null,
                ],
                [
                    'route_name' => 'empresa.ai.price-list',
                    'title'      => '📊 Actualización Masiva de Listas de Precios por Lotes con IA',
                    'content'    => '<p>Actualizá listas gigantes de proveedores (incluso de 16.000+ artículos) sin trabar el servidor:</p>
<ul>
<li><strong>Lotes Controlados:</strong> Elegí bloques de 250, 500 o 1.000 artículos por ciclo con barra de progreso en vivo.</li>
<li><strong>Fórmula Histórica Preservada:</strong> Respeta el margen real de cada artículo existente y permite opcionalmente dar de alta los artículos nuevos.</li>
</ul>',
                    'video_url'  => null,
                ],
            ];

            foreach ($articulos as $art) {
                HelpArticle::updateOrCreate(
                    ['route_name' => $art['route_name']],
                    [
                        'title'     => $art['title'],
                        'content'   => $art['content'],
                        'video_url' => $art['video_url'],
                        'is_active' => true,
                    ]
                );
            }

            // Enriquecer el manual de Consulta Clínica (HCE) sin borrar el contenido previo
            $manualHce = HelpArticle::where('route_name', 'empresa.medical_records.create')->first();
            $bloqueNuevoHce = '<hr><h6>🤖 Rangos Normales en Vivo (▲/▼), Dictado por Voz, Lectura IA y Receta con QR</h6>
<ul>
<li><strong>Ayuda-Memoria Discreta (✓ / ▲ / ▼):</strong> Debajo de cada campo de Signos Vitales, Laboratorio (15 marcadores + estudios libres) y Cardiología aparece el rango normal y flechas automáticas al escribir.</li>
<li><strong>Lectura de Estudios con IA:</strong> Subí el PDF o foto del estudio; el sistema lo archiva en el servidor especial de datos pesados y autocompleta los parámetros.</li>
<li><strong>Dictado por Voz + Redacción Formal IA:</strong> Dictá en voz alta y convertí tu borrador en un informe médico formal con terminología técnica.</li>
<li><strong>Receta Electrónica con QR:</strong> Cada receta impresa incluye código QR verificable públicamente desde cualquier farmacia.</li>
</ul>';

            if ($manualHce && !str_contains((string) $manualHce->content, 'Rangos Normales en Vivo')) {
                $manualHce->content = $manualHce->content . $bloqueNuevoHce;
                $manualHce->save();
            }
        }

        // 5. Registrar Novedad visible para los usuarios (system_updates con columnas reales)
        if (Schema::hasTable('system_updates')) {
            $novedadesNuevas = [
                [
                    'title'        => '🩺 Rangos Normales en Vivo (▲/▼), Dictado Médico Formal IA y Receta con Código QR',
                    'description'  => 'Al cargar Signos Vitales, Laboratorio completo (15 marcadores + estudios libres) o Cardiología, el sistema muestra debajo de cada campo la referencia normal con flechas discretas (▲ arriba / ▼ abajo / ✓ en rango). Además, podés subir estudios para lectura IA, dictar consultas en voz alta para que la IA redacte un informe médico formal e imprimir Recetas con Código QR verificable.',
                    'image'        => '/images/logo_omnipos.png',
                    'type'         => 'Salud & IA Clínica',
                    'publish_date' => $now->toDateString(),
                    'link_tutorial'=> null,
                ],
                [
                    'title'        => '💊 Facturas de Compra IA y Listas de Precios por Lotes en Farmacia',
                    'description'  => 'Incorporamos carga automática de facturas de droguerías con IA (alta de proveedores nuevos, cruce de medicamentos y respeto de margen histórico) y actualización masiva de listas de precios por lotes de 250, 500 o 1.000 artículos sin saturar el sistema.',
                    'image'        => '/images/logo_omnipos.png',
                    'type'         => 'Farmacia & IA',
                    'publish_date' => $now->toDateString(),
                    'link_tutorial'=> null,
                ],
            ];

            foreach ($novedadesNuevas as $nov) {
                SystemUpdate::updateOrCreate(
                    ['title' => $nov['title']],
                    $nov
                );
            }
        }
    }

    public function down(): void
    {
        // Migración estrictamente aditiva: no se eliminan usuarios ni artículos en reversión automática.
    }
};
