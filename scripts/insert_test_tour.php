<?php

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    \App\Models\VirtualTour::create([
        'title' => 'Automated Test Tour',
        'description' => 'Inserted by automated test script',
        'category' => 'facilities',
        'image' => 'test.jpg',
        'kuula_link' => 'https://kuula.co/test',
        'sort_order' => 1,
        'is_active' => true,
    ]);
    echo "OK\n";
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}
