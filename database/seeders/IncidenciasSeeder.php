<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Incidencia;
use Carbon\Carbon;

class IncidenciasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // ─────────────────────────────────────────────────────────────────
        // NUEVOS DATOS: 30 EJEMPLOS REALES DE INCIDENCIAS
        // Ubicación: Distrito de La Victoria, Chiclayo
        // Se crean cuentas nuevas para los reportantes.
        // ─────────────────────────────────────────────────────────────────
        
        $nombres = ['María', 'Carlos', 'Ana', 'Luis', 'Rosa', 'Jorge', 'Carmen', 'Pedro', 'Julia', 'Miguel', 'Lucía', 'José', 'Elena', 'Diego', 'Laura', 'Fernando', 'Sofía', 'Manuel', 'Patricia', 'Roberto', 'Marta', 'Javier', 'Teresa', 'Ricardo', 'Beatriz', 'Andrés', 'Gloria', 'Alejandro', 'Silvia', 'Raúl'];
        $apellidos = ['Gonzales Díaz', 'Pérez Silva', 'Rodríguez Vega', 'García Flores', 'Sánchez Torres', 'Romero Castro', 'Flores Mendoza', 'Fernández Ruiz', 'Díaz Castillo', 'Torres Rojas', 'Vásquez Vargas', 'Rojas Quispe', 'Mendoza Sánchez', 'Castillo Rivera', 'Gómez Salazar', 'Cruz Peña', 'Salazar Cruz', 'Vargas Herrera', 'Espinoza León', 'Ríos Ramos', 'Silva Paredes', 'Vega Espinoza', 'Peña Ríos', 'Herrera Santos', 'León Aguilar', 'Ramos Navarro', 'Paredes Cruz', 'Aguilar Pinto', 'Navarro Ortiz', 'Santos Luna'];
        
        $tipos_id = DB::table('tipos_incidencias')->pluck('id')->toArray();
        if (empty($tipos_id)) {
            $this->command->error('No hay tipos de incidencias creados. Ejecute TiposIncidenciasSeeder primero.');
            return;
        }

        // Casos detallados por tipo de incidencia (mezclados, muy reales)
        $descripciones = [
            "Un sujeto con polera negra arrebató el celular a una joven que estaba esperando el microbús. Huyó corriendo por el pasaje.",
            "Dejamos la bicicleta encadenada fuera de la panadería por 5 minutos y al salir ya no estaba. Hay cámaras en el local de al lado.",
            "Aprovecharon el descuido de la dueña de la tienda para sustraer la caja registradora pequeña. Fue un hombre alto con gorra.",
            "Dos delincuentes a bordo de una moto lineal negra interceptaron a un estudiante, lo amenazaron con arma de fuego y le quitaron su mochila.",
            "Asalto a mano armada en la botica de la esquina. Entraron tres sujetos encapuchados y se llevaron el dinero del día.",
            "Se escuchan gritos fuertes y golpes desde hace 20 minutos en el segundo piso de la casa verde. Al parecer el esposo está agrediendo a su pareja.",
            "Vecinos reportan que un padre de familia está golpeando a su hijo menor en plena vía pública, el niño está llorando desconsoladamente.",
            "Un señor de la tercera edad se ha desvanecido en la vereda, al parecer sufrió un infarto. Está inconsciente y necesita ambulancia urgente.",
            "Choque múltiple, uno de los conductores tiene un corte profundo en la cabeza y está perdiendo mucha sangre.",
            "Un grupo de jóvenes en estado de ebriedad están rompiendo los faroles del parque principal y pintando grafitis en las bancas.",
            "Están lanzando piedras a las ventanas del colegio nacional de la zona. Ya rompieron tres lunas del primer pabellón.",
            "Un camión repartidor chocó contra un mototaxi en la intersección. El conductor del mototaxi está atrapado entre los fierros.",
            "Atropello en el cruce peatonal. Un vehículo particular se pasó la luz roja y embistió a una señora. El conductor se dio a la fuga.",
            "Pelea callejera entre barristas con piedras y palos, están afectando los vehículos estacionados y los vecinos tienen miedo de salir.",
            "Un grupo de más de 30 personas está realizando una fiesta en la calle con toldos, bloqueando el tránsito y con música a volumen insoportable.",
            "Han dejado desmonte y materiales de construcción ocupando toda la vereda y parte de la pista, impidiendo el paso peatonal y vehicular.",
            "Taller mecánico reparando vehículos en plena vía pública, derramando aceite en la pista y bloqueando el acceso a las cocheras vecinas.",
            "Han instalado varios puestos de venta de comida de manera informal en el parque, generando acumulación de basura y bloqueando los caminos.",
            "Vendedores informales han bloqueado completamente el paradero de buses, impidiendo que los pasajeros puedan subir de manera segura.",
            "Fiesta clandestina en un local sin licencia. El ruido de los parlantes hace vibrar las ventanas de los vecinos. Ya pasaron de las 3 AM.",
            "Trabajos de construcción con maquinaria pesada (taladro neumático) en pleno día domingo a las 6:00 AM, prohibido por ordenanza.",
            "Una jauría de perros callejeros (más de 6 perros) está agresiva e intentó morder a unos escolares que pasaban por el parque.",
            "Hay un caballo suelto caminando por el medio de la avenida principal, generando grave peligro de accidente de tránsito.",
            "Se robaron la llanta de repuesto de mi camioneta que estaba estacionada frente a mi casa. Ocurrió de madrugada.",
            "Sacaron la batería de un tico amarillo estacionado en el pasaje. El dueño recién se da cuenta al intentar arrancar.",
            "Sujeto con cuchillo robó la cartera a una señora mayor cuando salía del mercado. El ladrón vestía buzo azul y gorra blanca.",
            "Han quemado un contenedor de basura de la municipalidad en la esquina. El humo está entrando a las casas.",
            "Choque entre dos motos lineales. Ambos conductores están en el pavimento con raspones, pero uno no puede mover la pierna.",
            "Local funcionando como discoteca con puertas abiertas, el ruido es insoportable. Ya se ha denunciado múltiples veces.",
            "Dos personas en evidente estado de ebriedad se están peleando a golpes fuera de la bodega, rompiendo envases de vidrio."
        ];

        // Coordenadas aproximadas para La Victoria, Chiclayo
        // Centro aproximado: -6.7865, -79.8430
        $latBase = -6.7865;
        $lonBase = -79.8430;

        $incidenciasAgregadas = 0;

        $controlMunicipalId = DB::table('users')->where('rol', 'control_municipal')->value('id') ?? 1;
        $unidades_id = DB::table('unidades')->pluck('id')->toArray();

        for ($i = 0; $i < 30; $i++) {
            // 1. Crear el usuario ciudadano
            $email = strtolower(explode(' ', $nombres[$i])[0] . '.' . explode(' ', $apellidos[$i])[0]) . $i . '@ejemplo.com';
            
            // DNI aleatorio peruano real-looking (empieza con 4 o 7)
            $prefijoDni = rand(0, 1) ? '4' : '7';
            $restoDni = str_pad(rand(0, 9999999), 7, '0', STR_PAD_LEFT);
            $dni = $prefijoDni . $restoDni;

            $user = User::firstOrCreate(
                ['email' => $email],
                [
                    'name' => $nombres[$i],
                    'apellidos' => $apellidos[$i],
                    'password' => Hash::make('ciudadano123'),
                    'dni' => $dni,
                    'domicilio' => 'Av. Los Incas ' . rand(100, 900) . ', La Victoria',
                    'rol' => 'ciudadano',
                    'email_verified_at' => now(),
                ]
            );

            // 2. Crear la incidencia
            // Variación aleatoria para esparcirlas por La Victoria
            $lat = $latBase + (rand(-1500, 1500) / 100000); 
            $lon = $lonBase + (rand(-1500, 1500) / 100000);
            
            // Elegir tipo aleatorio
            $tipo_id = $tipos_id[array_rand($tipos_id)];
            
            // Asignar un estado aleatorio para dar variedad al sistema
            $estados = ['pendiente', 'asignado', 'en_proceso', 'atendido'];
            $estado = $estados[array_rand($estados)];

            // Fechas recientes: en las últimas 48 horas (para que salgan en horas y minutos en la tabla)
            $fecha = Carbon::now()->subHours(rand(1, 48))->subMinutes(rand(0, 59));
            
            // Código en el mismo formato que el sistema real: INC-YYYYMMDD-0001
            $fechaFormatoYmd = $fecha->format('Ymd');
            $codigo = 'INC-' . $fechaFormatoYmd . '-' . str_pad($i + 1, 4, '0', STR_PAD_LEFT);
            
            $zona = Incidencia::determinarZona($lat, $lon);

            $incidencia = [
                'codigo_incidencia' => $codigo, 
                'usuario_id' => $user->id,
                'tipo_incidencia_id' => $tipo_id,
                'estado' => $estado,
                'descripcion' => $descripciones[$i],
                'latitud' => $lat,
                'longitud' => $lon,
                'precision_gps' => 'alta',
                'zona' => $zona,
                'area_intervencion' => $zona,
                'fecha_registro' => $fecha,
                'created_at' => $fecha,
                'updated_at' => $fecha,
            ];

            // Tiempos cortos simulando reacción rápida
            if ($estado != 'pendiente') {
                $fechaAsignacion = (clone $fecha)->addMinutes(rand(2, 10));
                $incidencia['fecha_asignacion'] = $fechaAsignacion;
            }
            if ($estado == 'en_proceso' || $estado == 'atendido') {
                $fechaLlegada = (clone $fechaAsignacion ?? clone $fecha)->addMinutes(rand(5, 15));
                $incidencia['fecha_llegada'] = $fechaLlegada;
            }
            if ($estado == 'atendido') {
                $fechaCierre = (clone $fechaLlegada ?? clone $fecha)->addMinutes(rand(15, 60));
                $incidencia['fecha_cierre'] = $fechaCierre;
                $incidencia['updated_at'] = $fechaCierre;
            }

            // Insertar y obtener ID
            $incidenciaId = DB::table('incidencias')->insertGetId($incidencia);
            
            // Crear asignación real si no está pendiente y hay unidades disponibles
            if ($estado != 'pendiente' && !empty($unidades_id)) {
                $unidadAleatoria = $unidades_id[array_rand($unidades_id)];
                
                // Línea de tiempo
                $lineaTiempo = [
                    'asignacion' => $fechaAsignacion->toISOString()
                ];
                if ($estado == 'en_proceso' || $estado == 'atendido') {
                    $lineaTiempo['inicio_atencion'] = $fechaLlegada->toISOString();
                }
                if ($estado == 'atendido') {
                    $lineaTiempo['cierre'] = $fechaCierre->toISOString();
                }

                DB::table('asignaciones')->insert([
                    'incidencia_id' => $incidenciaId,
                    'unidad_id' => $unidadAleatoria,
                    'usuario_registro_id' => $controlMunicipalId,
                    'mensaje' => 'Asignación automática desde seeder para pruebas de tesis',
                    'apoyo_policial' => rand(0, 1),
                    'apoyo_bomberos' => 0,
                    'fecha_asignacion' => $fechaAsignacion,
                    'hora_asignacion' => $fechaAsignacion,
                    'estado_actual' => $estado,
                    'linea_tiempo' => json_encode($lineaTiempo),
                    'created_at' => $fechaAsignacion,
                    'updated_at' => isset($fechaCierre) ? $fechaCierre : (isset($fechaLlegada) ? $fechaLlegada : $fechaAsignacion),
                ]);
            }

            $incidenciasAgregadas++;
        }

        $this->command->info("✅ IncidenciasSeeder: Se crearon 30 cuentas de ciudadanos nuevos.");
        $this->command->info("✅ IncidenciasSeeder: Se registraron $incidenciasAgregadas incidencias de prueba en La Victoria, Chiclayo.");
    }
}
