<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class SuperAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Delete existing users
        User::where('email', 'superadmin2025@gmail.com')->delete();
        User::where('email', 'superadminmaddela2025@gmail.com')->delete();

        // Create Cabarroguis superadmin user
        $cabUser = User::create([
            'name' => 'Cabarroguis Super Admin',
            'email' => 'superadmin2025@gmail.com',
            'password' => Hash::make('SuperAdmin@2025'),
            'role' => 'superadmin',
            'email_verified_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Create Maddela superadmin user
        $maddelaUser = User::create([
            'name' => 'Maddela Super Admin',
            'email' => 'superadminmaddela2025@gmail.com',
            'password' => Hash::make('SuperAdminMaddela@2025'),
            'role' => 'maddela_superadmin',
            'email_verified_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->command->info('Super Admin Users Created:');
        $this->command->info('Cabarroguis - Email: superadmin2025@gmail.com, Password: SuperAdmin@2025, User ID: ' . $cabUser->id);
        $this->command->info('Maddela - Email: superadminmaddela2025@gmail.com, Password: SuperAdminMaddela@2025, User ID: ' . $maddelaUser->id);
    }
}