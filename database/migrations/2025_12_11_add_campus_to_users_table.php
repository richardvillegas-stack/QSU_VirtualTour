<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations - Add campus column to users table
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Add campus column if it doesn't exist
            if (!Schema::hasColumn('users', 'campus')) {
                $table->string('campus')->nullable()->after('role')->default(null);
                $table->index('campus');
            }
        });

        // Update existing users with their campus based on their role
        \DB::table('users')->where('role', 'superadmin')->orWhere('role', 'admin')->update(['campus' => 'Cabarroguis']);
        \DB::table('users')->where('role', 'maddela_superadmin')->orWhere('role', 'maddela_admin')->update(['campus' => 'Maddela']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'campus')) {
                $table->dropIndex(['campus']);
                $table->dropColumn('campus');
            }
        });
    }
};
