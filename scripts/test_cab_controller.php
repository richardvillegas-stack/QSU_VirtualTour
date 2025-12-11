<?php

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    $result = \App\Http\Controllers\CabController::class;
    echo "Controller loaded OK\n";
    
    // Test the query
    $homepageTour = \App\Models\CabHomepageVirtualTour::active()
        ->whereNull('deleted_at')
        ->first();
    
    if ($homepageTour) {
        echo "Homepage tour found: " . $homepageTour->title . "\n";
    } else {
        echo "No active homepage tour found (OK)\n";
    }
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}
