<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use App\Models\User;

/**
 * Migración de restauración de acceso OWNER para Mario Rojas.
 *
 * Motivo: La migración de demostración anterior (unify_demo_credentials_and_access)
 * sobrescribió temporalmente la contraseña del propietario con 'demo1234'.
 * Esta migración restablece la contraseña habitual de Mario Rojas y garantiza
 * que su cuenta esté activa con rol 'owner' sin eliminar ningún dato existente.
 */
return new class extends Migration
{
    /**
     * Ejecuta la restauración del usuario OWNER principal.
     */
    public function up(): void
    {
        try {
            // Definir correo y contraseña habitual de confianza del propietario
            $emailOwner = 'mario.rojas.coach@gmail.com';
            $passwordHash = Hash::make('Rojas*250007');

            // Preparar los atributos obligatorios verificando columnas existentes en la tabla users
            $datosOwner = [
                'name' => 'Mario Rojas',
                'password' => $passwordHash,
                'role' => 'owner',
                'activo' => 1,
                'email_verified_at' => now(),
                'updated_at' => now(),
            ];

            // Agregar columnas opcionales solo si existen en el esquema actual
            if (Schema::hasColumn('users', 'status')) {
                $datosOwner['status'] = 'activo';
            }
            if (Schema::hasColumn('users', 'must_change_password')) {
                $datosOwner['must_change_password'] = 0;
            }

            // 1. Buscar si Mario Rojas ya existe por su correo institucional
            $mario = User::where('email', $emailOwner)->first();

            if ($mario) {
                // Actualizar contraseña y asegurar privilegios OWNER y estado activo
                DB::table('users')
                    ->where('id', $mario->id)
                    ->update($datosOwner);
            } else {
                // 2. Si no existe por correo, verificar si el registro ID = 1 está libre
                $existeIdUno = DB::table('users')->where('id', 1)->exists();

                $nuevoRegistro = array_merge($datosOwner, [
                    'email' => $emailOwner,
                    'created_at' => now(),
                ]);

                if (!$existeIdUno) {
                    // Insertar explícitamente con ID = 1 según la arquitectura del sistema
                    $nuevoRegistro['id'] = 1;
                }

                DB::table('users')->insert($nuevoRegistro);
            }
        } catch (\Exception $e) {
            // Registrar cualquier incidencia sin frenar despliegues posteriores
            \Log::error('Error al restaurar acceso OWNER de Mario Rojas: ' . $e->getMessage());
        }
    }

    /**
     * Reversión vacía por seguridad para no dejar sin acceso al propietario.
     */
    public function down(): void
    {
        // Intencionalmente vacío: el acceso del OWNER nunca debe revocarse automáticamente.
    }
};
