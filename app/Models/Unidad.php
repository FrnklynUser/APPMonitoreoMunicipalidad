<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Unidad extends Model
{
    protected $table = 'unidades';

    protected $fillable = [
        'nombre',
        'tipo',
        'latitud',
        'longitud',
        'disponible',
    ];

    protected $casts = [
        'latitud' => 'decimal:8',
        'longitud' => 'decimal:8',
        'disponible' => 'boolean',
    ];

    public function asignaciones(): HasMany
    {
        return $this->hasMany(Asignacion::class, 'unidad_id');
    }
}
