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
        'usuario_registro_id',
        'mensaje',
        'apoyo_policial',
        'apoyo_bomberos',
        'fecha_asignacion',
        'hora_asignacion',
        'ubicacion_gps',
        'estado_actual',
        'linea_tiempo',
        'recibido',
        'fecha_recepcion',
    ];

    protected $casts = [
        'apoyo_policial' => 'boolean',
        'apoyo_bomberos' => 'boolean',
        'fecha_asignacion' => 'datetime',
        'hora_asignacion' => 'datetime',
        'linea_tiempo' => 'array',
        'recibido' => 'boolean',
        'fecha_recepcion' => 'datetime',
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
        return $this->belongsTo(User::class, 'usuario_registro_id');
    }

    public function usuarioRegistro(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_registro_id');
    }

    /** Alias para compatibilidad en vistas que usan $asignacion->usuario */
    public function getUsuarioAttribute()
    {
        return $this->usuarioRegistro;
    }
}
