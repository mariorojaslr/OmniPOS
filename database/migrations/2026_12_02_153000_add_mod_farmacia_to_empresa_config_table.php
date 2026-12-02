<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migración aditiva para incorporar el interruptor (switch) de Farmacia Interna
 * en la tabla empresa_config. Por defecto nace apagado (false) para que las clínicas
 * que no contraten farmacia ni siquiera vean la opción en el menú lateral.
 */
return new class extends Migration
{
    /**
     * Agrega la columna booleana mod_farmacia a empresa_config si no existe.
     */
    public function up(): void
    {
        if (!Schema::hasTable('empresa_config')) {
            return;
        }

        Schema::table('empresa_config', function (Blueprint $table) {
            if (!Schema::hasColumn('empresa_config', 'mod_farmacia')) {
                $table->boolean('mod_farmacia')
                    ->default(false)
                    ->after('mod_internaciones')
                    ->comment('Habilita el módulo independiente de Farmacia Interna (dispensario/venta de medicamentos)');
            }
        });
    }

    /**
     * Revierte la columna si se ejecuta rollback.
     */
    public function down(): void
    {
        if (Schema::hasTable('empresa_config') && Schema::hasColumn('empresa_config', 'mod_farmacia')) {
            Schema::table('empresa_config', function (Blueprint $table) {
                $table->dropColumn('mod_farmacia');
            });
        }
    }
};
