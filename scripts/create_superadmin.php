<?php

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';

use Illuminate\Support\Facades\Hash;
use App\Models\User;

$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$user = User::updateOrCreate(
    ['email' => 'superadmin@2025gmail.com'],
    [
        'name' => 'Super Admin',
        'password' => Hash::make('SuperAdmin@2025'),
        'role' => 'superadmin',
        'email_verified_at' => now(),
        'created_at' => now(),
        'updated_at' => now(),
    ]
);

print_r($user->toArray());
echo "Superadmin user created or updated.\n";
