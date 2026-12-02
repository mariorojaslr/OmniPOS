<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use App\Models\Plan;

/**
 * Migración aditiva de carga de los 4 Planes Médicos Acotados (MultiPOS Salud).
 *
 * Basados en la propuesta comercial real de referencia (acuerdo/Propuesta_Clinica_Camioneros.docx):
 * - Plan 2 (Salud Policlínica): $300.000/mes + $2.000.000 instalación (hasta 300 afiliados activos).
 * Todos los planes tienen límites estrictamente acotados (sin recursos ilimitados)
 * para proteger infraestructura, almacenamiento en Bunny.net, cupo de IA y soporte.
 *
 * Regla aditiva: NO elimina ni altera los planes comerciales existentes de MultiPOS.
 */
return new class extends Migration
{
    /**
     * Inserta o actualiza los 4 planes de salud acotados en la tabla plans.
     */
    public function up(): void
    {
        if (!Schema::hasTable('plans')) {
            return;
        }

        // Definición de los 4 planes médicos acotados (almacenamiento expresado en MB)
        $planesMedicos = [
            [
                'name' => 'Salud Consultorio',
                'description' => 'Instalación pago único: $650.000 | Tope: hasta 120 pacientes activos, 5 usuarios/profesionales, 2 consultorios, 1 Smart TV de sala, 15 GB almacenamiento Bunny, 50 GB tráfico/mes, 100 consultas IA/mes, hasta 3 obras sociales. Excedentes cotizados por bloque (sin ilimitados).',
                'price' => 120000.00,
                'max_users' => 5,
                'max_products' => 120,
                'max_storage_mb' => 15360.00, // 15 GB
                'is_active' => true,
            ],
            [
                'name' => 'Salud Policlínica',
                'description' => 'Plan base propuesta sindical | Instalación pago único: $2.000.000 | Tope: hasta 300 pacientes/afiliados activos, 15 usuarios/profesionales, 6 consultorios, hasta 2 Smart TVs, 50 GB almacenamiento Bunny, 150 GB tráfico/mes, 400 consultas IA/mes, hasta 10 obras sociales. Incluye Odontograma FDI, Portal Web 24/7 y Certificados QR.',
                'price' => 300000.00,
                'max_users' => 15,
                'max_products' => 300,
                'max_storage_mb' => 51200.00, // 50 GB
                'is_active' => true,
            ],
            [
                'name' => 'Salud Clínica Integral',
                'description' => 'Instalación pago único: $3.500.000 | Tope: hasta 1.000 pacientes activos, 40 usuarios/profesionales, 15 consultorios, hasta 5 Smart TVs, 150 GB almacenamiento Bunny, 400 GB tráfico/mes, 1.200 consultas IA/mes, hasta 30 obras sociales. Incluye multi-especialidad completa, membresías privadas y liquidaciones multi-OS.',
                'price' => 580000.00,
                'max_users' => 40,
                'max_products' => 1000,
                'max_storage_mb' => 153600.00, // 150 GB
                'is_active' => true,
            ],
            [
                'name' => 'Salud Sanatorio / Red',
                'description' => 'Instalación pago único: $5.500.000 | Tope: hasta 3.000 pacientes activos, 100 usuarios/profesionales, 35 consultorios, hasta 12 Smart TVs, 400 GB almacenamiento Bunny, 1 TB tráfico/mes, 3.500 consultas IA/mes, hasta 80 obras sociales. Incluye módulos switchables de Farmacia Interna e Internación + soporte VIP.',
                'price' => 980000.00,
                'max_users' => 100,
                'max_products' => 3000,
                'max_storage_mb' => 409600.00, // 400 GB
                'is_active' => true,
            ],
        ];

        foreach ($planesMedicos as $datosPlan) {
            Plan::updateOrCreate(
                ['name' => $datosPlan['name']],
                $datosPlan
            );
        }
    }

    /**
     * Reversión segura: no borra planes asignados a empresas activas.
     */
    public function down(): void
    {
        // Intencionalmente vacío para preservar integridad con empresas vinculadas.
    }
};
