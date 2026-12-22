<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /*
    |--------------------------------------------------------------------------
    | MASS ASSIGNMENT
    |--------------------------------------------------------------------------
    */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'empresa_id',
        'activo',
        'email_verified_at',
        'must_change_password', 
        'sub_role',
        'can_register_expenses',
        'can_manage_purchases',
        'can_sell',
        'status',
        'lead_source',
        'country',
        'crm_notes',
        'payment_voucher',
        'consultorio',
        'especialidad_clinica',
    ];

    /*
    |--------------------------------------------------------------------------
    | HIDDEN
    |--------------------------------------------------------------------------
    */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /*
    |--------------------------------------------------------------------------
    | CASTS
    |--------------------------------------------------------------------------
    */
    protected $casts = [
        'email_verified_at'     => 'datetime',
        'activo'                => 'boolean',
        'must_change_password'  => 'boolean',
        'can_register_expenses' => 'boolean',
        'can_manage_purchases'  => 'boolean',
        'can_sell'              => 'boolean',
    ];

    /*
    |--------------------------------------------------------------------------
    | ROLES
    |--------------------------------------------------------------------------
    */
    public const ROLE_OWNER = 'owner';
    public const ROLE_REVENDEDOR = 'revendedor';
    public const ROLE_EMPRESA = 'empresa';
    public const ROLE_USUARIO = 'usuario';


    public function isOwner(): bool
    {
        return $this->role === self::ROLE_OWNER;
    }

    public function isRevendedor(): bool
    {
        return $this->role === self::ROLE_REVENDEDOR;
    }

    public function isEmpresa(): bool
    {
        return $this->role === 'empresa';
    }

    public function isUsuario(): bool
    {
        return $this->role === 'usuario';
    }

    public function trabajaEnEmpresa(): bool
    {
        return in_array($this->role, ['empresa', 'usuario']);
    }

    public function esCajero(): bool
    {
        return $this->sub_role === 'cajero';
    }

    public function esEmpleado(): bool
    {
        return $this->sub_role === 'empleado';
    }

    public function esEnfermero(): bool
    {
        if ($this->sub_role === 'enfermero') {
            return true;
        }
        $config = $this->profesionalConfig;
        if ($config && is_array($config->especialidades)) {
            foreach ($config->especialidades as $esp) {
                // Si la especialidad cargada contiene la palabra "enfermeria"
                if (stripos((string)$esp, 'enfermer') !== false) {
                    return true;
                }
            }
        }
        return false;
    }

    /*
    |--------------------------------------------------------------------------
    | ESTADO
    |--------------------------------------------------------------------------
    */

    public function estaActivo(): bool
    {
        return (bool)$this->activo && (empty($this->status) || $this->status === 'activo');
    }

    public function esProspecto(): bool
    {
        return $this->status === 'prospecto';
    }

    public function pendientePago(): bool
    {
        return $this->status === 'pendiente_pago';
    }

    /*
    |--------------------------------------------------------------------------
    | READ NOTIFICATIONS
    |--------------------------------------------------------------------------
    */

    public function readOwnerNotifications()
    {
        return $this->belongsToMany(OwnerNotification::class, 'owner_notification_reads');
    }

    /*
    |--------------------------------------------------------------------------
    | RELACIONES
    |--------------------------------------------------------------------------
    */

    public function empresa()
    {
        return $this->belongsTo(Empresa::class);
    }

    public function getEmpresaAttribute()
    {
        if ($this->relationLoaded('empresa')) {
            $rel = $this->getRelationValue('empresa');
            if ($rel) return $rel;
        }

        if ($this->empresa_id) {
            $rel = $this->getRelationValue('empresa');
            if ($rel) return $rel;
        }

        if ($this->role === 'owner') {
            $empresa = \App\Models\Empresa::whereIn('slug', ['medplus', 'med-plus'])->first()
                    ?? \App\Models\Empresa::whereHas('config', fn($q) => $q->where('tipo_clinica', 'clinica_general'))->first()
                    ?? \App\Models\Empresa::where('activo', true)->first()
                    ?? \App\Models\Empresa::first();
            if ($empresa) {
                $this->setRelation('empresa', $empresa);
                return $empresa;
            }
        }

        return null;
    }

    public function profesionalConfig()
    {
        return $this->hasOne(ProfesionalConfig::class);
    }

    public function asistencias()
    {
        return $this->hasMany(Asistencia::class);
    }

    public function turnosProfesional()
    {
        return $this->hasMany(Turno::class, 'user_id');
    }

    public function empresasAsignadas()
    {
        return $this->hasMany(Empresa::class, 'reseller_id');
    }
    public function resellerConfig()
    {
        return $this->hasOne(ResellerConfig::class, 'user_id');
    }

    /**
     * Indica si el usuario autenticado puede usar el Switch de Perspectiva Clínica
     * (disponible para el Owner Supremo, su sesión mimetizada o el Director de Clínica).
     */
    public function puedeSimularVistaClinica(): bool
    {
        return $this->role === 'owner'
            || $this->role === 'empresa'
            || session()->has('impersonator_id');
    }

    /**
     * Devuelve la especialidad clínica efectiva del profesional (normalizada)
     * para filtrar su pantalla de consulta e historia clínica sin mezclar herramientas de otras áreas.
     */
    public function getEspecialidadClinicaEfectivaAttribute(): string
    {
        // Si el Owner/Director activó el switch de perspectiva clínica en sesión, priorizar esa vista simulada
        if ($this->puedeSimularVistaClinica()) {
            $simulada = session('owner_vista_clinica');
            $validas = [
                'clinica_general',
                'odontologia',
                'traumatologia',
                'kinesiologia',
                'cardiologia',
                'ginecologia',
                'pediatria',
                'recepcion',
                'multi_especialidad',
            ];
            if (!empty($simulada) && in_array($simulada, $validas, true)) {
                return $simulada;
            }
        }

        // Si es Owner Supremo o Director/Admin de Clínica (sin vista simulada), tiene vista integral multi-especialidad
        // (evita que nombres como "Director Dental" lo encierren solo en odontología y le oculten presión arterial)
        if ($this->role === 'owner' || ($this->role === 'empresa' && empty($this->especialidad_clinica))) {
            return 'multi_especialidad';
        }

        // Si el rol operativo es recepción y no tiene otra especialidad explícita
        if ($this->sub_role === 'empleado' && empty($this->especialidad_clinica)) {
            return 'recepcion';
        }

        if (!empty($this->especialidad_clinica)) {
            return $this->especialidad_clinica;
        }

        // Detección inteligente por nombre solo para médicos individuales previos sin columna cargada
        $nombre = mb_strtolower($this->name ?? '');
        if (str_contains($nombre, 'odont') || str_contains($nombre, 'dental') || str_contains($nombre, 'dient') || str_contains($nombre, 'endodon') || str_contains($nombre, 'implante')) {
            return 'odontologia';
        }
        if (str_contains($nombre, 'traumat') || str_contains($nombre, 'ortoped')) {
            return 'traumatologia';
        }
        if (str_contains($nombre, 'cardio')) {
            return 'cardiologia';
        }
        if (str_contains($nombre, 'kine') || str_contains($nombre, 'fisio') || str_contains($nombre, 'rehab')) {
            return 'kinesiologia';
        }
        if (str_contains($nombre, 'recep')) {
            return 'recepcion';
        }
        if (str_contains($nombre, 'clinico') || str_contains($nombre, 'clínico') || str_contains($nombre, 'medico') || str_contains($nombre, 'médico')) {
            return 'clinica_general';
        }

        return 'clinica_general';
    }

    /**
     * Etiqueta legible en español de la especialidad clínica asignada al profesional.
     */
    public function getEspecialidadClinicaLabelAttribute(): string
    {
        $mapa = [
            'clinica_general' => 'Clínica Médica General',
            'odontologia' => 'Odontología',
            'cardiologia' => 'Cardiología',
            'kinesiologia' => 'Kinesiología y Rehabilitación',
            'ginecologia' => 'Ginecología y Obstetricia',
            'pediatria' => 'Pediatría',
            'traumatologia' => 'Traumatología y Ortopedia',
            'recepcion' => 'Recepción y Admisión',
            'multi_especialidad' => 'Dirección Médica / Multi-especialidad',
        ];

        $clave = $this->especialidad_clinica_efectiva;
        return $mapa[$clave] ?? ucfirst(str_replace('_', ' ', $clave));
    }
}
