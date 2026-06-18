<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\User;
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

        for ($i = 0; $i < 30; $i++) {
            // 1. Crear el usuario ciudadano
            // Genera emails como maria.gonzales0@ejemplo.com
            $email = strtolower(explode(' ', $nombres[$i])[0] . '.' . explode(' ', $apellidos[$i])[0]) . $i . '@ejemplo.com';
            
            $user = User::firstOrCreate(
                ['email' => $email],
                [
                    'name' => $nombres[$i],
                    'apellidos' => $apellidos[$i],
                    'password' => Hash::make('ciudadano123'),
                    'dni' => '700' . str_pad($i, 5, '0', STR_PAD_LEFT),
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

            // Fechas aleatorias en los últimos 30 días
            $fecha = Carbon::now()->subDays(rand(0, 30))->subHours(rand(0, 24));
            
            // Código único
            $codigo = 'INC-' . date('Ym') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT) . $i;
            
            $incidencia = [
                'codigo_incidencia' => $codigo, // <-- Corregido para que coincida con la base de datos real
                'usuario_id' => $user->id,
                'tipo_incidencia_id' => $tipo_id,
                'estado' => $estado,
                'descripcion' => $descripciones[$i],
                'latitud' => $lat,
                'longitud' => $lon,
                'precision_gps' => 'alta',
                'fecha_registro' => $fecha,
                'created_at' => $fecha,
                'updated_at' => $fecha,
            ];

            // Simular el ciclo de vida según el estado
            if ($estado != 'pendiente') {
                $incidencia['fecha_asignacion'] = (clone $fecha)->addMinutes(rand(5, 30));
            }
            if ($estado == 'en_proceso' || $estado == 'atendido') {
                $incidencia['fecha_llegada'] = (clone $fecha)->addMinutes(rand(10, 45));
            }
            if ($estado == 'atendido') {
                $incidencia['fecha_cierre'] = (clone $fecha)->addMinutes(rand(30, 120));
            }

            // Insertar en la base de datos
            DB::table('incidencias')->insert($incidencia);
            $incidenciasAgregadas++;
        }

        $this->command->info("✅ IncidenciasSeeder: Se crearon 30 cuentas de ciudadanos nuevos.");
        $this->command->info("✅ IncidenciasSeeder: Se registraron $incidenciasAgregadas incidencias de prueba en La Victoria, Chiclayo.");
    }
}
