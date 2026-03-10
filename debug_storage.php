<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$doc = \App\Models\Documento::first();
if ($doc) {
    echo "Document ID: " . $doc->idDocumento . "\n";
    echo "DB Path: " . $doc->archivo_pdf . "\n";
    $fullPath = storage_path('app/public/' . $doc->archivo_pdf);
    echo "Full Path: " . $fullPath . "\n";
    
    if (file_exists($fullPath)) {
        echo "File STATUS: EXISTS\n";
    } else {
        echo "File STATUS: MISSING\n";
    }

    $publicPath = public_path('storage/' . $doc->archivo_pdf);
    echo "Public Link Path: " . $publicPath . "\n";
    if (file_exists($publicPath)) {
        echo "Link STATUS: EXISTS\n";
    } else {
        echo "Link STATUS: MISSING (or broken)\n";
    }
} else {
    echo "No documents in DB.\n";
}
