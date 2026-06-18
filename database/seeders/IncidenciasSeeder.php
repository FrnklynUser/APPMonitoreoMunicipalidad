<?php

namespace Database\Seeders;

use App\Models\Incidencia;
use App\Models\Unidad;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class IncidenciasSeeder extends Seeder
{
    public function run(): void
    {
        $tiposId = DB::table('tipos_incidencias')->pluck('id', 'nombre')->toArray();
        if (empty($tiposId)) {
            $this->command->error('No hay tipos de incidencias. Ejecute TiposIncidenciasSeeder primero.');
            return;
        }

        $ciudadano = User::where('email', 'juan.perez@outlook.com')->first();
        $sereno = User::where('email', 'oficial1@serenazgo-chiclayo.gob.pe')->first();
        $controlMunicipal = User::where('rol', 'control_municipal')->first();

        if (!$ciudadano || !$sereno || !$controlMunicipal) {
            $this->command->error('Ejecute UserSeeder primero (ciudadano y serenazgo).');
            return;
        }

        $unidadSereno = Unidad::where('usuario_id', $sereno->id)->first();
        if (!$unidadSereno) {
            $this->command->error('El sereno no tiene unidad. Ejecute UnidadesSeeder primero.');
            return;
        }

        if (Incidencia::where('usuario_id', $ciudadano->id)->count() >= 8) {
            $this->command->warn('Las incidencias de demostración ya existen. Omitiendo IncidenciasSeeder.');
            return;
        }

        $secuenciasPorDia = [];
        $otrasUnidades = Unidad::where('id', '!=', $unidadSereno->id)->pluck('id')->toArray();
        $latBase = -6.7865;
        $lonBase = -79.8430;

        // ── INCIDENCIAS DEL CIUDADANO PRINCIPAL (Juan Carlos) ───────────────
        // Conectadas con la unidad del sereno Jorge Javier para pruebas reales.
        $casosCiudadano = [
            ['tipo' => 'Hurto',               'estado' => 'pendiente',   'prioridad' => 'media',  'desc' => 'Me robaron el celular mientras esperaba el micro en Av. Los Incas. El sujeto huyó hacia el pasaje lateral.', 'horas' => 3],
            ['tipo' => 'Ruido Excesivo',      'estado' => 'pendiente',   'prioridad' => 'baja',   'desc' => 'Vecinos con música a volumen alto desde medianoche en la cuadra 4 de Bolognesi. Ya no podemos dormir.', 'horas' => 5],
            ['tipo' => 'Vandalismo',          'estado' => 'asignado',    'prioridad' => 'alta',   'desc' => 'Jóvenes rompieron tres faroles del parque y pintaron grafitis en las bancas del sector.', 'horas' => 8],
            ['tipo' => 'Robo',                'estado' => 'asignado',    'prioridad' => 'urgente','desc' => 'Asalto a mano armada en la botica de la esquina. Tres sujetos encapuchados se llevaron el dinero del día.', 'horas' => 10],
            ['tipo' => 'Violencia Familiar',  'estado' => 'en_proceso',  'prioridad' => 'urgente','desc' => 'Se escuchan gritos y golpes en el segundo piso de la casa verde. Posible agresión a la pareja.', 'horas' => 14],
            ['tipo' => 'Disturbios',          'estado' => 'en_proceso',  'prioridad' => 'alta',   'desc' => 'Pelea callejera entre vecinos con piedras y palos. Están afectando vehículos estacionados.', 'horas' => 18],
            ['tipo' => 'Accidente de Tránsito','estado' => 'atendido',   'prioridad' => 'alta',   'desc' => 'Choque entre moto y mototaxi en el cruce de Los Incas con Haya de la Torre. Un conductor con heridas leves.', 'horas' => 30],
            ['tipo' => 'Emergencia Médica',   'estado' => 'atendido',    'prioridad' => 'urgente','desc' => 'Adulto mayor se desmayó en la vereda frente al mercado. Necesitaba atención inmediata.', 'horas' => 36],
        ];

        foreach ($casosCiudadano as $caso) {
            $this->crearIncidencia(
                usuario: $ciudadano,
                controlMunicipalId: $controlMunicipal->id,
                unidadAsignacionId: $unidadSereno->id,
                serenoId: $sereno->id,
                tiposId: $tiposId,
                secuenciasPorDia: $secuenciasPorDia,
                tipoNombre: $caso['tipo'],
                estado: $caso['estado'],
                prioridad: $caso['prioridad'],
                descripcion: $caso['desc'],
                lat: $latBase + (rand(-800, 800) / 100000),
                lon: $lonBase + (rand(-800, 800) / 100000),
                horasAtras: $caso['horas'],
                conEvidenciaSereno: $caso['estado'] === 'atendido',
            );
        }

        // Marcar unidad del sereno como ocupada si tiene casos activos
        $tieneActivos = Incidencia::where('usuario_id', $ciudadano->id)
            ->whereIn('estado', ['asignado', 'en_proceso'])
            ->exists();
        if ($tieneActivos) {
            $unidadSereno->update(['disponible' => false]);
        }

        // ── INCIDENCIAS ADICIONALES DE OTROS CIUDADANOS (volumen del sistema) ─
        $nombres = ['María', 'Carlos', 'Ana', 'Luis', 'Rosa', 'Carmen', 'Pedro', 'Julia', 'Miguel', 'Lucía', 'José', 'Elena'];
        $apellidos = ['Gonzales Díaz', 'Pérez Silva', 'Rodríguez Vega', 'García Flores', 'Sánchez Torres', 'Romero Castro', 'Flores Mendoza', 'Fernández Ruiz', 'Díaz Castillo', 'Torres Rojas', 'Vásquez Vargas', 'Rojas Quispe'];
        $descripcionesExtra = [
            'Vendedores informales bloquearon el paradero de buses impidiendo el acceso seguro.',
            'Perros callejeros agresivos intentaron morder a escolares en el parque.',
            'Han quemado un contenedor de basura y el humo entra a las viviendas.',
            'Taller mecánico reparando vehículos en vía pública y derramando aceite.',
            'Fiesta clandestina con ruido insoportable después de las 2 AM.',
            'Ocupación de vereda con materiales de construcción.',
            'Caballo suelto caminando por la avenida principal.',
            'Robo de llanta de repuesto en vehículo estacionado.',
            'Choque entre dos motos, uno no puede mover la pierna.',
            'Discoteca funcionando sin licencia con puertas abiertas.',
            'Pelea entre ebrios fuera de una bodega.',
            'Atropello en cruce peatonal, conductor se dio a la fuga.',
        ];
        $estados = ['pendiente', 'asignado', 'en_proceso', 'atendido'];

        for ($i = 0; $i < 12; $i++) {
            $email = strtolower($nombres[$i] . '.' . str_replace(' ', '', $apellidos[$i])) . '@ejemplo.com';
            $user = User::firstOrCreate(
                ['email' => $email],
                [
                    'name'      => $nombres[$i],
                    'apellidos' => $apellidos[$i],
                    'password'  => Hash::make('ciudadano123'),
                    'dni'       => '4' . str_pad((string) rand(1000000, 9999999), 7, '0', STR_PAD_LEFT),
                    'domicilio' => 'Av. Los Incas ' . rand(100, 900) . ', La Victoria',
                    'rol'       => 'ciudadano',
                    'email_verified_at' => now(),
                ]
            );

            $estado = $estados[array_rand($estados)];
            $tipoNombre = array_rand($tiposId);
            $lat = $latBase + (rand(-1500, 1500) / 100000);
            $lon = $lonBase + (rand(-1500, 1500) / 100000);
            $fecha = Carbon::now()->subHours(rand(2, 72));
            $unidadId = !empty($otrasUnidades) ? $otrasUnidades[array_rand($otrasUnidades)] : $unidadSereno->id;

            // 3 casos extra también asignados al sereno para que tenga más historial
            if ($i < 3 && $estado !== 'pendiente') {
                $unidadId = $unidadSereno->id;
            }

            $this->crearIncidencia(
                usuario: $user,
                controlMunicipalId: $controlMunicipal->id,
                unidadAsignacionId: $unidadId,
                serenoId: $unidadId === $unidadSereno->id ? $sereno->id : null,
                tiposId: $tiposId,
                secuenciasPorDia: $secuenciasPorDia,
                tipoNombre: $tipoNombre,
                estado: $estado,
                prioridad: ['baja', 'media', 'alta', 'urgente'][array_rand(['baja', 'media', 'alta', 'urgente'])],
                descripcion: $descripcionesExtra[$i],
                lat: $lat,
                lon: $lon,
                horasAtras: (int) $fecha->diffInHours(now()),
                conEvidenciaSereno: $estado === 'atendido' && $unidadId === $unidadSereno->id,
            );
        }

        $incidenciasJuan = Incidencia::where('usuario_id', $ciudadano->id)->count();
        $incidenciasSereno = Incidencia::whereHas('asignaciones', fn ($q) => $q->where('unidad_id', $unidadSereno->id))->count();

        $this->command->info("✅ Incidencias de demostración creadas para Juan Carlos: {$incidenciasJuan}");
        $this->command->info("✅ Incidencias asignadas a la unidad de Jorge Javier: {$incidenciasSereno}");
        $this->command->info('   Ciudadano  → juan.perez@outlook.com / ciudadano123');
        $this->command->info('   Serenazgo  → oficial1@serenazgo-chiclayo.gob.pe / serenazgo123');
    }

    /**
     * Mismo formato que el sistema: INC-YYYYMMDD-0001 (secuencial por día).
     */
    private function siguienteCodigo(Carbon $fecha, array &$secuenciasPorDia): string
    {
        $dia = $fecha->format('Ymd');
        $prefix = 'INC-' . $dia . '-';

        if (!isset($secuenciasPorDia[$dia])) {
            $lastCode = Incidencia::where('codigo_incidencia', 'like', $prefix . '%')
                ->max('codigo_incidencia');
            $secuenciasPorDia[$dia] = $lastCode ? (int) substr($lastCode, -4) : 0;
        }

        $secuenciasPorDia[$dia]++;

        return $prefix . str_pad((string) $secuenciasPorDia[$dia], 4, '0', STR_PAD_LEFT);
    }

    private function crearIncidencia(
        User $usuario,
        int $controlMunicipalId,
        int $unidadAsignacionId,
        ?int $serenoId,
        array $tiposId,
        array &$secuenciasPorDia,
        string $tipoNombre,
        string $estado,
        string $prioridad,
        string $descripcion,
        float $lat,
        float $lon,
        int $horasAtras,
        bool $conEvidenciaSereno = false,
    ): void {
        $fecha = Carbon::now()->subHours($horasAtras)->subMinutes(rand(0, 59));
        $codigo = $this->siguienteCodigo($fecha, $secuenciasPorDia);
        $zona = Incidencia::determinarZona($lat, $lon);

        $incidencia = [
            'codigo_incidencia'  => $codigo,
            'usuario_id'         => $usuario->id,
            'tipo_incidencia_id' => $tiposId[$tipoNombre] ?? reset($tiposId),
            'estado'             => $estado,
            'prioridad'          => $prioridad,
            'descripcion'        => $descripcion,
            'latitud'            => $lat,
            'longitud'           => $lon,
            'precision_gps'      => 'alta',
            'zona'               => $zona,
            'area_intervencion'  => $zona,
            'tipo_usuario'       => 'ciudadano',
            'codigo_usuario'     => $usuario->email,
            'fecha_registro'     => $fecha,
            'created_at'         => $fecha,
            'updated_at'         => $fecha,
        ];

        $fechaAsignacion = null;
        $fechaLlegada = null;
        $fechaCierre = null;

        if ($estado !== 'pendiente') {
            $fechaAsignacion = (clone $fecha)->addMinutes(rand(3, 12));
            $incidencia['fecha_asignacion'] = $fechaAsignacion;
        }
        if (in_array($estado, ['en_proceso', 'atendido'], true)) {
            $fechaLlegada = (clone ($fechaAsignacion ?? $fecha))->addMinutes(rand(8, 20));
            $incidencia['fecha_llegada'] = $fechaLlegada;
        }
        if ($estado === 'atendido') {
            $fechaCierre = (clone ($fechaLlegada ?? $fecha))->addMinutes(rand(20, 90));
            $incidencia['fecha_cierre'] = $fechaCierre;
            $incidencia['updated_at'] = $fechaCierre;
        }

        $incidenciaId = DB::table('incidencias')->insertGetId($incidencia);

        if ($estado !== 'pendiente') {
            $lineaTiempo = ['asignacion' => $fechaAsignacion->toISOString()];
            if (in_array($estado, ['en_proceso', 'atendido'], true)) {
                $lineaTiempo['inicio_atencion'] = $fechaLlegada->toISOString();
            }
            if ($estado === 'atendido') {
                $lineaTiempo['cierre'] = $fechaCierre->toISOString();
            }

            DB::table('asignaciones')->insert([
                'incidencia_id'        => $incidenciaId,
                'unidad_id'            => $unidadAsignacionId,
                'usuario_registro_id'  => $controlMunicipalId,
                'mensaje'              => 'Derivación desde Control Municipal para atención de Serenazgo.',
                'apoyo_policial'       => in_array($estado, ['en_proceso', 'atendido']) ? rand(0, 1) : 0,
                'apoyo_bomberos'       => $tipoNombre === 'Emergencia Médica' ? 1 : 0,
                'fecha_asignacion'     => $fechaAsignacion,
                'hora_asignacion'      => $fechaAsignacion,
                'estado_actual'        => $estado === 'atendido' ? 'atendido' : $estado,
                'linea_tiempo'         => json_encode($lineaTiempo),
                'created_at'           => $fechaAsignacion,
                'updated_at'           => $fechaCierre ?? $fechaLlegada ?? $fechaAsignacion,
            ]);
        }

        if ($conEvidenciaSereno && $serenoId && $fechaCierre) {
            DB::table('evidencias')->insert([
                'incidencia_id'   => $incidenciaId,
                'usuario_id'      => $serenoId,
                'unidad_id'       => $unidadAsignacionId,
                'tipo'            => 'nota',
                'ruta_archivo'    => null,
                'descripcion'     => 'Intervención registrada por Serenazgo. Se atendió la incidencia, se tomaron declaraciones y se restableció el orden en la zona.',
                'fecha_registro'  => $fechaCierre,
                'created_at'      => $fechaCierre,
                'updated_at'      => $fechaCierre,
            ]);
        }
    }
}
