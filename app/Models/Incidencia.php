<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Incidencia extends Model
{
    protected $table = 'incidencias';

    protected $fillable = [
        'codigo_incidencia',
        'fecha_registro',
        'hora_registro',
        'tipo_usuario',
        'codigo_usuario',
        'latitud',
        'longitud',
        'precision_gps',
        'tipo_incidencia_id',
        'estado',
        'notificado_control',
        'prioridad',
        'zona',
        'descripcion',
        'fecha_asignacion',
        'fecha_llegada',
        'fecha_cierre',
        'area_intervencion',
        'usuario_id',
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

    public function getHoraRegistroAttribute()
    {
        return $this->fecha_registro ? $this->fecha_registro->format('H:i') : null;
    }

    /**
     * Zona horaria para cálculos de tiempo (Perú).
     */
    protected static function tz(): string
    {
        return 'America/Lima';
    }

    /**
     * Eventos de la línea de tiempo con fecha/hora y duración desde el evento anterior.
     * Formato: [ ['label' => ..., 'fecha' => ..., 'fecha_iso' => ..., 'duracion_anterior' => 'Xh Ym'|null], ... ]
     */
    public function getTimelineEvents(): array
    {
        $events = [];
        $tz = self::tz();
        $prev = null;

        $registro = $this->fecha_registro ? $this->fecha_registro->copy()->setTimezone($tz) : null;
        if ($registro) {
            $events[] = [
                'label' => 'Incidencia registrada',
                'fecha' => $registro->format('d/m/Y h:i:s A'),
                'fecha_iso' => $registro->toIso8601String(),
                'duracion_anterior' => null,
                'completado' => true,
            ];
            $prev = $registro;
        }

        $primeraAsignacion = $this->asignaciones->sortBy('fecha_asignacion')->first();
        $fechaAsignacion = $primeraAsignacion && $primeraAsignacion->fecha_asignacion
            ? Carbon::parse($primeraAsignacion->fecha_asignacion)->setTimezone($tz)
            : null;
        if ($fechaAsignacion) {
            $duracion = $prev ? $this->formatDuracion($prev->diffInMinutes($fechaAsignacion)) : null;
            $events[] = [
                'label' => 'Revisada por Control Municipal / Derivada a Serenazgo',
                'fecha' => $fechaAsignacion->format('d/m/Y h:i:s A'),
                'fecha_iso' => $fechaAsignacion->toIso8601String(),
                'duracion_anterior' => $duracion,
                'completado' => true,
            ];
            $prev = $fechaAsignacion;
        }

        $fechaRecepcion = $primeraAsignacion && $primeraAsignacion->fecha_recepcion
            ? Carbon::parse($primeraAsignacion->fecha_recepcion)->setTimezone($tz)
            : null;
        if ($fechaRecepcion) {
            $duracion = $prev ? $this->formatDuracion($prev->diffInMinutes($fechaRecepcion)) : null;
            $events[] = [
                'label' => 'Revisada por Serenazgo / Derivada a Unidad',
                'fecha' => $fechaRecepcion->format('d/m/Y h:i:s A'),
                'fecha_iso' => $fechaRecepcion->toIso8601String(),
                'duracion_anterior' => $duracion,
                'completado' => true,
            ];
            $prev = $fechaRecepcion;
        }

        $fechaLlegada = $this->fecha_llegada ? Carbon::parse($this->fecha_llegada)->setTimezone($tz) : null;
        if ($fechaLlegada) {
            $duracion = $prev ? $this->formatDuracion($prev->diffInMinutes($fechaLlegada)) : null;
            $events[] = [
                'label' => 'En intervención',
                'fecha' => $fechaLlegada->format('d/m/Y h:i:s A'),
                'fecha_iso' => $fechaLlegada->toIso8601String(),
                'duracion_anterior' => $duracion,
                'completado' => true,
            ];
            $prev = $fechaLlegada;
        }

        $fechaCierre = $this->fecha_cierre ? Carbon::parse($this->fecha_cierre)->setTimezone($tz) : null;
        if ($fechaCierre) {
            $duracion = $prev ? $this->formatDuracion($prev->diffInMinutes($fechaCierre)) : null;
            $events[] = [
                'label' => 'Cerrada / Atendida',
                'fecha' => $fechaCierre->format('d/m/Y h:i:s A'),
                'fecha_iso' => $fechaCierre->toIso8601String(),
                'duracion_anterior' => $duracion,
                'completado' => true,
            ];
        }

        return $events;
    }

    /**
     * Métricas de tiempo por rol (tiempos en formato legible, zona America/Lima).
     */
    public function getTiemposResumen(): array
    {
        $tz = self::tz();
        $registro = $this->fecha_registro ? $this->fecha_registro->copy()->setTimezone($tz) : null;
        $primeraAsignacion = $this->asignaciones->sortBy('fecha_asignacion')->first();
        $fechaAsignacion = $primeraAsignacion && $primeraAsignacion->fecha_asignacion
            ? Carbon::parse($primeraAsignacion->fecha_asignacion)->setTimezone($tz)
            : null;
        $fechaRecepcion = $primeraAsignacion && $primeraAsignacion->fecha_recepcion
            ? Carbon::parse($primeraAsignacion->fecha_recepcion)->setTimezone($tz)
            : null;
        $fechaLlegada = $this->fecha_llegada ? Carbon::parse($this->fecha_llegada)->setTimezone($tz) : null;
        $fechaCierre = $this->fecha_cierre ? Carbon::parse($this->fecha_cierre)->setTimezone($tz) : null;
        $ahora = Carbon::now($tz);

        $tiempo_desde_registro = $registro ? $registro->diffInMinutes($fechaCierre ?? $ahora) : 0;
        $tiempo_revision_control = ($registro && $fechaAsignacion) ? $registro->diffInMinutes($fechaAsignacion) : null;
        $tiempo_respuesta_sereno = ($fechaAsignacion && $fechaRecepcion) ? $fechaAsignacion->diffInMinutes($fechaRecepcion) : null;
        $tiempo_hasta_inicio_intervencion = ($fechaAsignacion && $fechaLlegada) ? $fechaAsignacion->diffInMinutes($fechaLlegada) : null;
        $tiempo_total_resolucion = ($registro && $fechaCierre) ? $registro->diffInMinutes($fechaCierre) : null;

        return [
            'fecha_registro_iso' => $registro ? $registro->toIso8601String() : null,
            'tiempo_transcurrido_minutos' => $tiempo_desde_registro,
            'tiempo_transcurrido_formato' => $this->formatDuracion($tiempo_desde_registro),
            'tiempo_revision_control' => $tiempo_revision_control !== null ? $this->formatDuracion($tiempo_revision_control) : null,
            'tiempo_respuesta_sereno' => $tiempo_respuesta_sereno !== null ? $this->formatDuracion($tiempo_respuesta_sereno) : null,
            'tiempo_hasta_inicio_intervencion' => $tiempo_hasta_inicio_intervencion !== null ? $this->formatDuracion($tiempo_hasta_inicio_intervencion) : null,
            'tiempo_total_resolucion' => $tiempo_total_resolucion !== null ? $this->formatDuracion($tiempo_total_resolucion) : null,
            'tiempo_empleado' => $tiempo_revision_control !== null ? $this->formatDuracion($tiempo_revision_control) : $this->formatDuracion($tiempo_desde_registro),
        ];
    }

    protected function formatDuracion(int $minutes): string
    {
        return self::formatDuracionLegible($minutes);
    }

    /**
     * Formato legible: "3 días, 23 horas y 31 minutos" / "5 horas y 20 minutos" / "45 minutos"
     */
    public static function formatDuracionLegible(int $minutes): string
    {
        $d = (int) floor($minutes / 1440);
        $h = (int) floor(($minutes % 1440) / 60);
        $m = $minutes % 60;

        $partes = [];
        if ($d > 0) {
            $partes[] = $d . ' ' . ($d === 1 ? 'día' : 'días');
        }
        if ($h > 0) {
            $partes[] = $h . ' ' . ($h === 1 ? 'hora' : 'horas');
        }
        
        $partes[] = $m . ' ' . ($m === 1 ? 'minuto' : 'minutos');

        if (count($partes) === 1) {
            return $partes[0];
        }
        if (count($partes) === 2) {
            return $partes[0] . ' y ' . $partes[1];
        }
        return $partes[0] . ', ' . $partes[1] . ' y ' . $partes[2];
    }

    /**
     * Zonas geográficas del distrito La Victoria (Chiclayo) con sus centroides aproximados.
     */
    public static function zonasGeograficas(): array
    {
        return [
            'Centro Histórico'            => [-6.7714, -79.8409],
            'La Victoria Centro'          => [-6.7865, -79.8430],
            'Urbanización Santa Victoria' => [-6.7780, -79.8350],
            'Urbanización Villarreal'     => [-6.7840, -79.8480],
            'Pueblo Joven San Antonio'    => [-6.7920, -79.8380],
        ];
    }

    /**
     * Determina la zona geográfica más cercana según coordenadas GPS (Haversine).
     */
    public static function determinarZona(float $lat, float $lng): string
    {
        $zonas = self::zonasGeograficas();
        $zonaMasCercana = 'La Victoria Centro';
        $distanciaMinima  = PHP_FLOAT_MAX;

        foreach ($zonas as $nombre => [$zLat, $zLng]) {
            $dLat = deg2rad($lat - $zLat);
            $dLng = deg2rad($lng - $zLng);
            $a = sin($dLat / 2) ** 2 +
                 cos(deg2rad($zLat)) * cos(deg2rad($lat)) * sin($dLng / 2) ** 2;
            $distancia = 2 * asin(sqrt($a)) * 6371;

            if ($distancia < $distanciaMinima) {
                $distanciaMinima  = $distancia;
                $zonaMasCercana = $nombre;
            }
        }

        return $zonaMasCercana;
    }

    /** @deprecated Usar determinarZona() */
    public static function determinarSector(float $lat, float $lng): string
    {
        return self::determinarZona($lat, $lng);
    }

    /**
     * Etiquetas cortas para tablas y gráficas (sin perder el nombre real del lugar).
     */
    public static function etiquetasZonaCorta(): array
    {
        return [
            'Centro Histórico'            => 'Centro Histórico',
            'La Victoria Centro'          => 'La Victoria Centro',
            'Urbanización Santa Victoria' => 'Urb. Santa Victoria',
            'Urbanización Villarreal'     => 'Urb. Villarreal',
            'Pueblo Joven San Antonio'    => 'P.J. San Antonio',
        ];
    }

    public static function etiquetaZonaCorta(?string $zona): string
    {
        if (!$zona) {
            return 'N/A';
        }

        return self::etiquetasZonaCorta()[$zona] ?? $zona;
    }

    /**
     * Nombre completo de la zona (zona, área o cálculo por GPS).
     */
    public function getZonaGeograficaAttribute(): string
    {
        $zona = $this->zona ?? $this->area_intervencion;

        if (!$zona && $this->latitud && $this->longitud) {
            $zona = self::determinarZona((float) $this->latitud, (float) $this->longitud);
        }

        return $zona ?? 'N/A';
    }

    /**
     * Etiqueta legible y compacta para listados (ej. Urb. Santa Victoria).
     */
    public function getUbicacionCortaAttribute(): string
    {
        return self::etiquetaZonaCorta(
            $this->zona_geografica !== 'N/A' ? $this->zona_geografica : null
        );
    }

    /** @deprecated Usar zona_geografica */
    public function getSectorIntervencionAttribute(): string
    {
        return $this->zona_geografica;
    }

    /** @deprecated Usar ubicacion_corta */
    public function getUbicacionAbreviadaAttribute(): string
    {
        return $this->ubicacion_corta;
    }
}
