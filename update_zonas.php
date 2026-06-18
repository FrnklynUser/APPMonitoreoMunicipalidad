<?php

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$zonas = ['Centro Histórico', 'Urbanización Santa Victoria', 'Pueblo Joven San Antonio', 'Urbanización Villarreal', 'La Victoria Centro'];

foreach (\App\Models\Incidencia::all() as $inc) {
    if (!$inc->zona) {
        $inc->zona = $zonas[array_rand($zonas)];
        $inc->save();
    }
}

echo "Zonas actualizadas correctamente.\n";
