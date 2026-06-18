<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Unidad extends Model
{
    protected $table = 'unidades';

    protected $fillable = [
        'nombre',
        'tipo_unidad',
        'latitud',
        'longitud',
        'estado_actual',
        'ubicacion_actual',
        'disponible',
        'usuario_id',
    ];

    protected $casts = [
        'latitud' => 'decimal:8',
        'longitud' => 'decimal:8',
        'disponible' => 'boolean',
        'ubicacion_actual' => 'array',
    ];

    public function asignaciones(): HasMany
    {
        return $this->hasMany(Asignacion::class, 'unidad_id');
    }

    public function getTipoUnidadFormattedAttribute(): string
    {
        return ucfirst(str_replace('_', ' ', $this->tipo_unidad ?? ''));
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    /**
     * Get the operational availability status label.
     */
    public function getDisponibilidadEstadoAttribute(): string
    {
        return $this->disponible ? 'LIBERADO' : 'OCUPADO';
    }

    /**
     * Get the abbreviated name if the name is too long.
     */
    public function getNombreAbreviadoAttribute(): string
    {
        $nombre = $this->nombre ?? '';
        if (strlen($nombre) > 30) {
            return substr($nombre, 0, 27) . '...';
        }
        return $nombre;
    }
}
