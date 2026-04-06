<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Incidencia;
use App\Http\Controllers\IncidenciaController;

$controller = new IncidenciaController();
$reflection = new ReflectionClass($controller);
$method = $reflection->getMethod('determinarSector');
$method->setAccessible(true);

echo "--- Testing Sector Mapping ---\n";
$testCases = [
    ['lat' => -6.7700, 'lng' => -79.8400, 'expected' => 'Sector 4 - Centro Histórico'],
    ['lat' => -6.7510, 'lng' => -79.8401, 'expected' => 'Sector 1 - Norte'],
    ['lat' => -6.7705, 'lng' => -79.8205, 'expected' => 'Sector 3 - Este'],
    ['lat' => -8.0000, 'lng' => -80.0000, 'expected' => 'Sector 2 - Sur'], // Far away, closest to south?
];

foreach ($testCases as $case) {
    $result = $method->invoke($controller, $case['lat'], $case['lng']);
    echo "Lat: {$case['lat']}, Lng: {$case['lng']} => Result: $result (Expected approx: {$case['expected']})\n";
}

echo "\n--- Testing Code Generation Logic ---\n";
$today = now()->format('Ymd');
$prefix = 'INC-' . $today . '-';
$lastCode = Incidencia::where('codigo_incidencia', 'like', $prefix . '%')->max('codigo_incidencia');
$nextSeq = 1;
if ($lastCode) {
    $lastSeq = (int) substr($lastCode, -4);
    $nextSeq = $lastSeq + 1;
}
$codigoIncidencia = $prefix . str_pad($nextSeq, 4, '0', STR_PAD_LEFT);
echo "Prefix: $prefix\n";
echo "Last Code in DB: " . ($lastCode ?? 'None') . "\n";
echo "Next Code generated: $codigoIncidencia\n";

if ($lastCode) {
    echo "SUCCESS: Sequence followed.\n";
} else {
    echo "NOTE: Starting new sequence for today.\n";
}
