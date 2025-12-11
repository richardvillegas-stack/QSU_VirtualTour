<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';

$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

try {
    Schema::table('campus_gallery', function (Blueprint $table) {
        $table->string('campus')->nullable();
    });
    echo "Column 'campus' added successfully to campus_gallery table.\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
