<?php

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    $deleted = \App\Models\VirtualTour::where('title', 'Automated Test Tour')->delete();
    echo "Deleted $deleted record(s)\n";
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}
