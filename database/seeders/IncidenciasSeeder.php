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
        $sereno = User::where('email', 'oficial1@serenazgo.gob.pe')->first();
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

        // Siempre poblar/actualizar asignaciones para garantizar fecha_recepcion
        if (Incidencia::where('usuario_id', $ciudadano->id)->count() >= 8) {
            $this->actualizarAsignacionesConRecepcion();
            $this->command->warn('Las incidencias de demostración ya existen. Actualizando recepciones de Serenazgo.');
            return;
        }

        $secuenciasPorDia = [];
        $latBase = -6.7865;
        $lonBase = -79.8430;

        // ── INCIDENCIAS DEL CIUDADANO PRINCIPAL (Juan Carlos) ───────────────
        $casosCiudadano = [
            ['tipo' => 'Hurto',               'estado' => 'pendiente',   'prioridad' => 'media',   'desc' => 'Me robaron el celular mientras esperaba el micro en Av. Los Incas. El sujeto huyó hacia el pasaje lateral.', 'horas' => 3],
            ['tipo' => 'Ruido Excesivo',      'estado' => 'pendiente',   'prioridad' => 'baja',    'desc' => 'Vecinos con música a volumen alto desde medianoche en la cuadra 4 de Bolognesi. Ya no podemos dormir.', 'horas' => 5],
            ['tipo' => 'Vandalismo',          'estado' => 'pendiente',   'prioridad' => 'alta',    'desc' => 'Jóvenes rompieron tres faroles del parque y pintaron grafitis en las bancas del sector.', 'horas' => 8],
            ['tipo' => 'Robo',                'estado' => 'pendiente',   'prioridad' => 'urgente', 'desc' => 'Asalto a mano armada en la botica de la esquina. Tres sujetos encapuchados se llevaron el dinero del día.', 'horas' => 10],
            ['tipo' => 'Violencia Familiar',  'estado' => 'atendido',    'prioridad' => 'urgente', 'desc' => 'Se escuchan gritos y golpes en el segundo piso de la casa verde. Posible agresión a la pareja.', 'horas' => 14],
            ['tipo' => 'Disturbios',          'estado' => 'atendido',    'prioridad' => 'alta',    'desc' => 'Pelea callejera entre vecinos con piedras y palos. Están afectando vehículos estacionados.', 'horas' => 18],
            ['tipo' => 'Accidente de Tránsito','estado' => 'atendido',   'prioridad' => 'alta',    'desc' => 'Choque entre moto y mototaxi en el cruce de Los Incas con Haya de la Torre. Un conductor con heridas leves.', 'horas' => 30],
            ['tipo' => 'Emergencia Médica',   'estado' => 'atendido',    'prioridad' => 'urgente', 'desc' => 'Adulto mayor se desmayó en la vereda frente al mercado. Necesitaba atención inmediata.', 'horas' => 36],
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

        // ── DISTRIBUCIÓN BALANCEADA: todos los ciudadanos, controles y serenos ─
        $descripcionesExtra = [
            'Vendedores informales bloquearon el paradero de buses impidiendo el acceso seguro.',
            'Perros callejeros agresivos intentaron morder a escolares en el parque.',
            'Han quemado un contenedor de basura y el humo entra a las viviendas.',
            'Taller mecánico reparando vehículos en vía pública y derramando aceite.',
            'Fiesta clandestina con ruido insoportable después de las 2 AM.',
            'Ocupación de vereda con materiales de construcción por semanas.',
            'Caballo suelto caminando por la avenida principal asustando a los vecinos.',
            'Robo de llanta de repuesto en vehículo estacionado en la calle.',
            'Choque entre dos motos, uno no puede mover la pierna.',
            'Discoteca funcionando sin licencia con puertas abiertas a toda la calle.',
            'Pelea entre ebrios fuera de una bodega con botellas rotas.',
            'Atropello en cruce peatonal, conductor se dio a la fuga.',
            'Sujeto en estado de ebriedad insultando y amenazando a transeúntes.',
            'Robo de celular a escolar a las salida del colegio.',
            'Persona abandonada en la vía pública con signos de desmayo.',
            'Incendio de basura acumulada en la esquina del jirón.',
            'Camión de carga bloqueando el tránsito por más de 2 horas.',
            'Intento de robo a local comercial, vecinos alertaron a los residentes.',
            'Niño perdido llorando en el parque sin acompañante.',
            'Ruido de disparos reportado cerca del mercado central.',
            'Vecino amenazando con arma blanca a su inquilino en una disputa.',
            'Maltrato animal: perro atado sin agua ni comida hace días.',
            'Grupo de jóvenes consumiendo alcohol en la vía pública de madrugada.',
            'Poste de alumbrado público caído sobre la pista tras el viento.',
            'Derrame de aceite de cocina en la pista generando peligro de accidente.',
            'Obra de construcción sin señalización invadiendo la vereda.',
            'Vehículo abandonado hace semanas bloqueando el garaje del vecino.',
            'Señora adulta mayor siendo víctima de acoso por parte de vendedores.',
            'Gritos de auxilio provenientes de una vivienda a las 3 AM.',
            'Jóvenes rayando con pintura los muros del colegio.',
        ];

        $estados         = ['asignado', 'en_proceso', 'atendido']; // Sin pendiente (solo 4 del ciudadano principal)
        $prioridades     = ['baja', 'media', 'alta', 'urgente'];
        $tiposNombres    = array_keys($tiposId);

        // Obtener TODOS los ciudadanos (incluyendo Juan Carlos para que también aparezca en el pool)
        $todosCiudadanos = User::where('rol', 'ciudadano')->get()->values();
        // Obtener controles y unidades con sereno asignado para distribución balanceada
        $todosControles  = User::where('rol', 'control_municipal')->get()->values();
        $todasUnidades   = Unidad::all()->values();

        $totalCiudadanos = $todosCiudadanos->count(); // 30
        $totalControles  = $todosControles->count();  // 5
        $totalUnidades   = $todasUnidades->count();   // 15

        // Generar 19 incidencias adicionales para tener un total de 27 (8 del ciudadano principal + 19 adicionales)
        $incidenciasAdicionales = [];

        // Generar 19 incidencias distribuidas para mostrar el flujo completo
        for ($i = 0; $i < 19; $i++) {
            $incidenciasAdicionales[] = [
                'ciudadano_idx' => $i % $totalCiudadanos,
                'control_idx'   => ($i + 2) % $totalControles,  // Offset para variar
                'unidad_idx'    => ($i + 3) % $totalUnidades,
                'estado'        => $estados[array_rand($estados)], // Solo asignado, en_proceso o atendido
                'prioridad'     => $prioridades[array_rand($prioridades)],
            ];
        }

        foreach ($incidenciasAdicionales as $idx => $datos) {
            $user         = $todosCiudadanos[$datos['ciudadano_idx']];
            $controlUser  = $todosControles[$datos['control_idx']];
            $unidad       = $todasUnidades[$datos['unidad_idx']];
            $estado       = $datos['estado'];
            $prioridad    = $datos['prioridad'];
            $tipoNombre   = $tiposNombres[$idx % count($tiposNombres)];
            $descripcion  = $descripcionesExtra[$idx % count($descripcionesExtra)];
            $horasAtras   = rand(1, 120); // Hasta 5 días atrás

            $this->crearIncidencia(
                usuario: $user,
                controlMunicipalId: $controlUser->id,
                unidadAsignacionId: $unidad->id,
                serenoId: $unidad->usuario_id,
                tiposId: $tiposId,
                secuenciasPorDia: $secuenciasPorDia,
                tipoNombre: $tipoNombre,
                estado: $estado,
                prioridad: $prioridad,
                descripcion: $descripcion,
                lat: $latBase + (rand(-1500, 1500) / 100000),
                lon: $lonBase + (rand(-1500, 1500) / 100000),
                horasAtras: $horasAtras,
                conEvidenciaSereno: $estado === 'atendido' && $unidad->usuario_id !== null,
            );
        }

        // Resumen por rol
        $totalIncidencias = Incidencia::count();
        $pendientes = Incidencia::where('estado', 'pendiente')->count();
        $this->command->info('');
        $this->command->info("✅ IncidenciasSeeder completado. Total incidencias: {$totalIncidencias}");
        $this->command->info("   Pendientes: {$pendientes} (para asignar por control municipal)");
        $this->command->info("   En proceso/atendido: " . ($totalIncidencias - $pendientes) . " (carga previa con flujo completo)");
        $this->command->info('── Distribución ──');
        foreach ($todosControles as $ctrl) {
            $count = DB::table('asignaciones')->where('usuario_registro_id', $ctrl->id)->count();
            $this->command->info("   Control [{$ctrl->name} {$ctrl->apellidos}]: {$count} asignaciones");
        }
        foreach ($todasUnidades->whereNotNull('usuario_id') as $u) {
            $count = DB::table('asignaciones')->where('unidad_id', $u->id)->count();
            $serUsuario = User::find($u->usuario_id);
            $nombre = $serUsuario ? "{$serUsuario->name} {$serUsuario->apellidos}" : 'Sin sereno';
            $this->command->info("   Unidad [{$u->nombre}] → Sereno [{$nombre}]: {$count} asignaciones");
        }
        $this->command->info('');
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
            'notificado_control' => $estado !== 'pendiente', // Marcar como notificadas las que no son pendientes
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
                'recibido'             => true,
                'fecha_recepcion'      => (clone $fechaAsignacion)->addMinutes(rand(1, 4)),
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

    private function actualizarAsignacionesConRecepcion(): void
    {
        $asignaciones = DB::table('asignaciones')
            ->join('incidencias', 'asignaciones.incidencia_id', '=', 'incidencias.id')
            ->whereNull('asignaciones.fecha_recepcion')
            ->select('asignaciones.*', 'incidencias.fecha_asignacion as inc_fecha_asignacion')
            ->get();

        foreach ($asignaciones as $asignacion) {
            $fechaRecepcion = null;
            if ($asignacion->fecha_asignacion) {
                $fechaRecepcion = Carbon::parse($asignacion->fecha_asignacion)->addMinutes(rand(1, 4));
            }

            DB::table('asignaciones')
                ->where('id', $asignacion->id)
                ->update([
                    'recibido'        => true,
                    'fecha_recepcion' => $fechaRecepcion,
                ]);
        }
    }
}
