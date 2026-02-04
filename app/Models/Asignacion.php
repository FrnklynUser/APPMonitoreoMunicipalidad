<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Asignacion extends Model
{
    protected $table = 'asignaciones';

    protected $fillable = [
        'incidencia_id',
        'unidad_id',
        'operador_id',
        'mensaje',
        'apoyo_policial',
        'apoyo_bomberos',
        'fecha_asignacion',
    ];

    protected $casts = [
        'apoyo_policial' => 'boolean',
        'apoyo_bomberos' => 'boolean',
        'fecha_asignacion' => 'datetime',
    ];

    public function incidencia(): BelongsTo
    {
        return $this->belongsTo(Incidencia::class, 'incidencia_id');
    }

    public function unidad(): BelongsTo
    {
        return $this->belongsTo(Unidad::class, 'unidad_id');
    }

    public function operador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'operador_id');
    }
}
