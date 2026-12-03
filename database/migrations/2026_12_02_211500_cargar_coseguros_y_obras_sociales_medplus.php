<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Models\HelpArticle;
use App\Models\SystemUpdate;

/**
 * Migración idempotente que carga en la clínica MedPlus:
 * 1) Conceptos reales de Caja / Coseguros con la terminología oficial legal de Argentina
 *    (Copago, Coseguro, Arancel Diferenciado, Consulta Particular y Certificado QR).
 * 2) Obras Sociales y Prepagas habituales de Argentina para pruebas inmediatas en Turnos y HCE.
 * 3) Novedad y documentación del interruptor global de Modo Oscuro / Modo Claro.
 */
return new class extends Migration
{
    public function up(): void
    {
        $now = now();

        // 1. Localizar la clínica MedPlus (por slug o nombre comercial, respaldo primera empresa)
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
            // 2. Cargar conceptos oficiales de Copagos, Coseguros y Aranceles Diferenciados en Caja (tabla products)
            if (Schema::hasTable('products')) {
                $rubroId = null;
                if (Schema::hasTable('rubros')) {
                    // La tabla rubros usa las columnas en español: nombre y activo
                    $colRubroNombre = Schema::hasColumn('rubros', 'nombre') ? 'nombre' : 'name';
                    $rubro = DB::table('rubros')
                        ->where('empresa_id', $medplus->id)
                        ->where($colRubroNombre, 'Coseguros & Copagos')
                        ->first();
                    if ($rubro) {
                        $rubroId = $rubro->id;
                    } else {
                        $rubroData = [
                            'empresa_id'    => $medplus->id,
                            $colRubroNombre => 'Coseguros & Copagos',
                            'created_at'    => $now,
                            'updated_at'    => $now,
                        ];
                        if (Schema::hasColumn('rubros', 'activo')) {
                            $rubroData['activo'] = 1;
                        } elseif (Schema::hasColumn('rubros', 'active')) {
                            $rubroData['active'] = 1;
                        }
                        $rubroId = DB::table('rubros')->insertGetId($rubroData);
                    }
                }

                $conceptosCaja = [
                    [
                        'sku'   => 'COP-CLI-001',
                        'name'  => 'Copago Consulta Médica General (Obra Social / Prepaga)',
                        'price' => 6000,
                        'desc'  => 'Monto fijo estipulado por plan de obra social o prepaga para consulta de clínica médica.',
                    ],
                    [
                        'sku'   => 'COP-ESP-002',
                        'name'  => 'Copago Consulta Especialista (Cardiología / Pediatría / Ginecología)',
                        'price' => 8500,
                        'desc'  => 'Monto fijo estipulado por plan para consultas médicas de especialidad.',
                    ],
                    [
                        'sku'   => 'ARD-MED-003',
                        'name'  => 'Arancel Diferenciado Consulta Médica (Convenio Colegio Médico)',
                        'price' => 12000,
                        'desc'  => 'Diferencial arancelario formal autorizado por convenio institucional con comprobante oficial.',
                    ],
                    [
                        'sku'   => 'COS-ODO-004',
                        'name'  => 'Coseguro Práctica Odontológica (Consulta / Obturación)',
                        'price' => 9500,
                        'desc'  => 'Coseguro correspondiente a prácticas odontológicas cubiertas parcialmente por convenio.',
                    ],
                    [
                        'sku'   => 'ARD-ODO-005',
                        'name'  => 'Arancel Diferenciado Odontología (Endodoncia / Prótesis)',
                        'price' => 18000,
                        'desc'  => 'Honorario complementario regulado para prácticas odontológicas complejas.',
                    ],
                    [
                        'sku'   => 'COS-EST-006',
                        'name'  => 'Coseguro Electrocardiograma (ECG) / Estudio Complementario',
                        'price' => 7500,
                        'desc'  => 'Coseguro de práctica diagnóstica o estudio complementario realizado en clínica.',
                    ],
                    [
                        'sku'   => 'COS-KIN-007',
                        'name'  => 'Coseguro Sesión de Kinesiología y Fisioterapia',
                        'price' => 5500,
                        'desc'  => 'Coseguro por sesión de rehabilitación o fisioterapia ambulatoria.',
                    ],
                    [
                        'sku'   => 'PAR-CLI-008',
                        'name'  => 'Consulta Médica Particular (Sin Obra Social)',
                        'price' => 25000,
                        'desc'  => 'Arancel particular completo para pacientes sin cobertura o fuera de cartilla.',
                    ],
                    [
                        'sku'   => 'PAR-ODO-009',
                        'name'  => 'Consulta Odontológica Particular (Sin Obra Social)',
                        'price' => 28000,
                        'desc'  => 'Arancel particular completo de consulta y diagnóstico odontológico.',
                    ],
                    [
                        'sku'   => 'CER-QR-010',
                        'name'  => 'Certificado Médico / Apto Físico con Validación QR',
                        'price' => 8000,
                        'desc'  => 'Emisión de certificado médico oficial o apto físico laboral/deportivo verificable por QR.',
                    ],
                ];

                foreach ($conceptosCaja as $c) {
                    $existe = DB::table('products')
                        ->where('empresa_id', $medplus->id)
                        ->where('sku', $c['sku'])
                        ->exists();

                    if (!$existe) {
                        $row = [
                            'empresa_id'        => $medplus->id,
                            'name'              => $c['name'],
                            'sku'               => $c['sku'],
                            'barcode'           => $c['sku'],
                            'descripcion_corta' => $c['desc'],
                            'price'             => $c['price'],
                            'cost'              => 0,
                            'stock'             => 9999,
                            'stock_min'         => 0,
                            'active'            => 1,
                            'is_sellable'       => 1,
                            'usage_type'        => 'sell',
                            'created_at'        => $now,
                            'updated_at'        => $now,
                        ];
                        if ($rubroId !== null && Schema::hasColumn('products', 'rubro_id')) {
                            $row['rubro_id'] = $rubroId;
                        }
                        if (Schema::hasColumn('products', 'stock_actual')) {
                            $row['stock_actual'] = 9999;
                        }
                        DB::table('products')->insert($row);
                    }
                }
            }

            // 3. Cargar Obras Sociales y Prepagas habituales de Argentina si no existen en MedPlus
            if (Schema::hasTable('obras_sociales')) {
                $obras = [
                    ['nombre' => 'APOS (Obra Social Provincial)', 'cuit' => '30-67185920-1'],
                    ['nombre' => 'OSDE',                          'cuit' => '30-54674125-3'],
                    ['nombre' => 'Swiss Medical',                 'cuit' => '30-65485516-8'],
                    ['nombre' => 'PAMI (INSSJP)',                 'cuit' => '30-52276392-2'],
                    ['nombre' => 'OSCHOCA (Camioneros)',          'cuit' => '30-53216629-4'],
                    ['nombre' => 'OSECAC (Comercio)',             'cuit' => '30-55027599-8'],
                    ['nombre' => 'Galeno',                        'cuit' => '30-52242816-3'],
                    ['nombre' => 'OSPRERA',                       'cuit' => '30-53064587-0'],
                ];

                foreach ($obras as $os) {
                    $existeOs = DB::table('obras_sociales')
                        ->where('empresa_id', $medplus->id)
                        ->where('nombre', $os['nombre'])
                        ->exists();

                    if (!$existeOs) {
                        DB::table('obras_sociales')->insert([
                            'empresa_id' => $medplus->id,
                            'nombre'     => $os['nombre'],
                            'cuit'       => $os['cuit'],
                            'activo'     => 1,
                            'created_at' => $now,
                            'updated_at' => $now,
                        ]);
                    }
                }
            }
        }

        // 4. Actualizar Manual Interactivo y Novedades visibles
        if (Schema::hasTable('help_articles')) {
            HelpArticle::updateOrCreate(
                ['route_name' => 'empresa.pos.index'],
                [
                    'title'     => '💳 Caja de Coseguros, Copagos, Aranceles Diferenciados y Particulares',
                    'content'   => '<p>Utilizá esta caja rápida para cobrar con terminología oficial de salud en Argentina:</p>
<ul>
<li><strong>Copago:</strong> Monto fijo estipulado por la obra social o prepaga al momento de la consulta.</li>
<li><strong>Coseguro:</strong> Porcentaje o suma variable sobre prácticas odontológicas, estudios o sesiones de kinesiología.</li>
<li><strong>Arancel Diferenciado:</strong> Valor complementario blanqueado por convenio institucional con comprobante oficial.</li>
<li><strong>Consulta Particular:</strong> Arancel total para pacientes sin obra social.</li>
</ul>
<p>Además, recordá que podés alternar entre <strong>🌙 Modo Oscuro</strong> y <strong>☀️ Modo Claro</strong> en 1 clic desde el botón superior derecho.</p>',
                    'video_url' => null,
                    'is_active' => true,
                ]
            );
        }

        if (Schema::hasTable('system_updates')) {
            SystemUpdate::updateOrCreate(
                ['title' => '🌙 Interruptor Modo Oscuro / Claro en 1 Clic + Tarjetas Clínicas Mejoradas + Coseguros Oficiales'],
                [
                    'title'        => '🌙 Interruptor Modo Oscuro / Claro en 1 Clic + Tarjetas Clínicas Mejoradas + Coseguros Oficiales',
                    'description'  => 'Sumamos un botón directo en la barra superior y en el menú de perfil para alternar al instante entre Modo Claro y Modo Oscuro de alto contraste (#0b0f19). Renovamos las tarjetas de la Historia Clínica con bordes definidos y acentos por especialidad, e incorporamos conceptos oficiales de Copagos, Coseguros y Aranceles Diferenciados listos para operar en Caja.',
                    'image'        => '/images/logo_omnipos.png',
                    'type'         => 'UX/UI & Facturación Salud',
                    'publish_date' => $now->toDateString(),
                    'link_tutorial'=> null,
                ]
            );
        }
    }

    public function down(): void
    {
        // Migración estrictamente aditiva: no elimina conceptos ni obras sociales existentes.
    }
};
