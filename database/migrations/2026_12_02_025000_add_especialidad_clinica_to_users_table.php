<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migración aditiva para registrar la especialidad clínica principal de cada profesional
 * en la tabla users (clínica médica, odontología, cardiología, kinesiología, etc.),
 * permitiendo adaptar la interfaz de consulta de forma individual por médico.
 */
return new class extends Migration
{
    /**
     * Agrega la columna especialidad_clinica a la tabla users si aún no existe.
     */
    public function up(): void
    {
        if (!Schema::hasTable('users')) {
            return;
        }

        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'especialidad_clinica')) {
                $table->string('especialidad_clinica', 60)
                    ->nullable()
                    ->after('consultorio')
                    ->comment('Especialidad médica principal del profesional: clinica_general, odontologia, cardiologia, kinesiologia, etc.');
            }
        });
    }

    /**
     * Revierte la columna agregada si se solicita rollback.
     */
    public function down(): void
    {
        if (Schema::hasTable('users') && Schema::hasColumn('users', 'especialidad_clinica')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('especialidad_clinica');
            });
        }
    }
};
