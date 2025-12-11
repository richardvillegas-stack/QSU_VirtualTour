#!/usr/bin/env php
<?php

// Create Maddela Superadmin Account
// This script creates a Maddela superadmin user with hardened credentials

$autoload = __DIR__ . '/../vendor/autoload.php';
$bootstrap = __DIR__ . '/../bootstrap/app.php';

if (!file_exists($autoload) || !file_exists($bootstrap)) {
    echo "✗ Required bootstrap files not found. Run composer install from project root.\n";
    exit(1);
}

require $autoload;
$app = require_once $bootstrap;
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

try {
    // Check if user already exists
    $existingUser = User::where('email', 'superadminmaddela2025@gmail.com')->first();
    
    if ($existingUser) {
        echo "✗ User already exists with email: superadminmaddela2025@gmail.com\n";
        exit(1);
    }
    
    // Create new Maddela Super Admin user
    // Note: `users` table does not include `campus` column in this project
    $user = User::create([
        'name' => 'Maddela Super Admin',
        'email' => 'superadminmaddela2025@gmail.com',
        'password' => Hash::make('SuperAdminMaddela@2025'),
        'role' => 'maddela_superadmin',
        'email_verified_at' => now(),
    ]);
    
    echo "✓ Maddela Super Admin created successfully!\n";
    echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
    echo "Name: " . $user->name . "\n";
    echo "Email: superadminmaddela2025@gmail.com\n";
    echo "Password: SuperAdminMaddela@2025\n";
    echo "Role: maddela_superadmin\n";
    echo "Campus: Maddela\n";
    echo "User ID: " . $user->id . "\n";
    echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
    echo "\nLogin URL: /superadmin/maddela/dashboard\n";
    
} catch (\Exception $e) {
    echo "✗ Error creating Maddela Super Admin: " . $e->getMessage() . "\n";
    exit(1);
}
