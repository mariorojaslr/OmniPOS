<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    protected $fillable = [
        'name',
        'description',
        'price',
        'installation_fee',
        'max_users',
        'max_products',
        'max_smart_tvs',
        'max_consultorios',
        'max_ai_queries',
        'max_storage_mb',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'price' => 'decimal:2',
        'installation_fee' => 'decimal:2',
        'max_smart_tvs' => 'integer',
        'max_consultorios' => 'integer',
        'max_ai_queries' => 'integer',
        'max_storage_mb' => 'decimal:2',
    ];

    public function empresas()
    {
        return $this->hasMany(Empresa::class);
    }
}
