<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Incidencia extends Model
{
    protected $table = 'incidencias';

    protected $fillable = [
        'codigo',
        'usuario_id',
        'tipo_incidencia_id',
        'estado',
        'descripcion',
        'latitud',
        'longitud',
        'precision_gps',
        'fecha_registro',
        'fecha_asignacion',
        'fecha_llegada',
        'fecha_cierre',
    ];

    protected $casts = [
        'latitud' => 'decimal:8',
        'longitud' => 'decimal:8',
        'fecha_registro' => 'datetime',
        'fecha_asignacion' => 'datetime',
        'fecha_llegada' => 'datetime',
        'fecha_cierre' => 'datetime',
    ];

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function tipoIncidencia(): BelongsTo
    {
        return $this->belongsTo(TipoIncidencia::class, 'tipo_incidencia_id');
    }

    public function asignaciones(): HasMany
    {
        return $this->hasMany(Asignacion::class, 'incidencia_id');
    }

    public function evidencias(): HasMany
    {
        return $this->hasMany(Evidencia::class, 'incidencia_id');
    }
}
