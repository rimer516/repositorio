<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Documento;

$docs = Documento::where('anio', 2026)->get();
echo "Total docs with anio 2026: " . $docs->count() . "\n";
foreach($docs as $d) {
    echo "ID: {$d->idDocumento} | Carrera: {$d->idCarrera} | Estado: " . ($d->estado ? 'Visible' : 'Oculto') . "\n";
}
