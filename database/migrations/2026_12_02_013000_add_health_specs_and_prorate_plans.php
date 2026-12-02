<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Models\Plan;

/**
 * Migración aditiva para incorporar parámetros clínicos y de Smart TVs en la tabla plans,
 * re-prorratear los 4 planes médicos acotados (mínimo $60,000/mes) sin mencionar proveedores internos
 * y ocultar planes comerciales antiguos de $25,000 que no aplican al vertical Salud.
 */
return new class extends Migration
{
    /**
     * Agrega columnas de capacidad clínica/TV y actualiza los 4 planes médicos prorrateados.
     */
    public function up(): void
    {
        if (!Schema::hasTable('plans')) {
            return;
        }

        // 1. Agregar nuevas columnas acotadas de infraestructura clínica y Smart TVs (estrictamente aditivo)
        Schema::table('plans', function (Blueprint $table) {
            if (!Schema::hasColumn('plans', 'installation_fee')) {
                $table->decimal('installation_fee', 12, 2)->default(0)->after('price');
            }
            if (!Schema::hasColumn('plans', 'max_smart_tvs')) {
                $table->unsignedInteger('max_smart_tvs')->default(1)->after('max_products');
            }
            if (!Schema::hasColumn('plans', 'max_consultorios')) {
                $table->unsignedInteger('max_consultorios')->default(1)->after('max_smart_tvs');
            }
            if (!Schema::hasColumn('plans', 'max_ai_queries')) {
                $table->unsignedInteger('max_ai_queries')->default(100)->after('max_consultorios');
            }
        });

        // 2. Ocultar planes antiguos de $25,000 (como 'Plan Pro' o 'Básico') sin borrarlos para preservar relaciones
        DB::table('plans')
            ->where('price', '<', 50000)
            ->update(['is_active' => false]);

        // 3. Reemplazar/actualizar los 4 planes médicos creados previamente evitando duplicados
        // Mapeo por nombre previo para actualizar en el mismo ID si ya existían
        $mapaActualizacion = [
            'Salud Consultorio' => [
                'name' => 'Salud Consultorio Individual',
                'description' => 'Ideal para 1 profesional independiente con su secretaria. Incluye Historia Clínica Electrónica, agenda de turnos, recetas diferenciadas (crónicas/temporales), 1 Monitor Smart TV en sala y almacenamiento en servidor especial de datos pesados (archivos, estudios y videos).',
                'price' => 60000.00,
                'installation_fee' => 350000.00,
                'max_users' => 2,
                'max_products' => 80,
                'max_smart_tvs' => 1,
                'max_consultorios' => 1,
                'max_ai_queries' => 80,
                'max_storage_mb' => 10240.00, // 10 GB
                'is_active' => true,
            ],
            'Salud Policlínica' => [
                'name' => 'Salud Policlínica / Sindical',
                'description' => 'Plan base propuesta sindical (pago único instalación $2,000,000). Hasta 300 pacientes/afiliados activos, 15 usuarios, 6 consultorios, hasta 2 Smart TVs en sala, servidor especial de datos pesados para estudios, radiografías y videos, Odontograma FDI, Portal Web 24/7, Certificados QR y motor de IA activo.',
                'price' => 300000.00,
                'installation_fee' => 2000000.00,
                'max_users' => 15,
                'max_products' => 300,
                'max_smart_tvs' => 2,
                'max_consultorios' => 6,
                'max_ai_queries' => 400,
                'max_storage_mb' => 51200.00, // 50 GB
                'is_active' => true,
            ],
            'Salud Clínica Integral' => [
                'name' => 'Salud Equipo Médico (2 a 3 Médicos)',
                'description' => 'Diseñado para consultorios compartidos de 2 a 3 profesionales con recepción. Incluye Historia Clínica multi-especialidad, agenda sincronizada, 1 Monitor Smart TV de sala (ampliable), servidor especial de datos pesados para imágenes y videos médicos, portal de turnos y asistencia IA.',
                'price' => 140000.00,
                'installation_fee' => 850000.00,
                'max_users' => 5,
                'max_products' => 180,
                'max_smart_tvs' => 1,
                'max_consultorios' => 3,
                'max_ai_queries' => 200,
                'max_storage_mb' => 25600.00, // 25 GB
                'is_active' => true,
            ],
            'Salud Sanatorio / Red' => [
                'name' => 'Salud Clínica Integral / Sanatorio',
                'description' => 'Para clínicas medianas, sanatorios y redes médicas con múltiples especialidades y obras sociales. Incluye hasta 1,500 pacientes activos, 50 usuarios, 20 consultorios, hasta 6 Smart TVs en salas, 200 GB en servidor especial de datos pesados (archivos, estudios y videos), módulos activables de Farmacia Interna e Internación, membresías privadas y soporte prioritario.',
                'price' => 680000.00,
                'installation_fee' => 4200000.00,
                'max_users' => 50,
                'max_products' => 1500,
                'max_smart_tvs' => 6,
                'max_consultorios' => 20,
                'max_ai_queries' => 1500,
                'max_storage_mb' => 204800.00, // 200 GB
                'is_active' => true,
            ],
        ];

        foreach ($mapaActualizacion as $nombreAnterior => $datosNuevos) {
            // Buscar por nombre nuevo o por el nombre anterior para no duplicar registros
            $plan = Plan::where('name', $datosNuevos['name'])->first()
                ?? Plan::where('name', $nombreAnterior)->first();

            if ($plan) {
                $plan->update($datosNuevos);
            } else {
                Plan::create($datosNuevos);
            }
        }
    }

    /**
     * Reversión segura: no elimina datos productivos ni planes en uso.
     */
    public function down(): void
    {
        // Intencionalmente vacío para resguardar planes asociados a clínicas activas.
    }
};
