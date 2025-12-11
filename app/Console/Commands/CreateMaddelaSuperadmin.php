<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class CreateMaddelaSuperadmin extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'maddela:create-superadmin';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create Maddela superadmin user (idempotent)';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $email = 'superadminmaddela2025@gmail.com';
        $password = 'SuperAdminMaddela@2025';

        $this->info("Checking for existing user: {$email}");

        $existing = User::where('email', $email)->first();
        if ($existing) {
            $this->info("User already exists (ID: {$existing->id}). No action taken.");
            return 0;
        }

        $user = User::create([
            'name' => 'Maddela Super Admin',
            'email' => $email,
            'password' => $password,
            'role' => 'maddela_superadmin',
            'email_verified_at' => now(),
        ]);

        if ($user) {
            $this->info('Maddela Super Admin created successfully.');
            $this->line("Email: {$email}");
            $this->line("Password: {$password}");
            $this->line("User ID: {$user->id}");
            return 0;
        }

        $this->error('Failed to create user.');
        return 1;
    }
}
