<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Convert cab_homepage_virtual_tours.status enum to is_active boolean
        if (Schema::hasTable('cab_homepage_virtual_tours') && Schema::hasColumn('cab_homepage_virtual_tours', 'status')) {
            Schema::table('cab_homepage_virtual_tours', function (Blueprint $table) {
                // Add new is_active column as boolean
                $table->boolean('is_active')->default(true)->after('description');
            });

            // Copy data: status='active' -> is_active=1
            DB::table('cab_homepage_virtual_tours')
                ->where('status', 'active')
                ->update(['is_active' => true]);

            DB::table('cab_homepage_virtual_tours')
                ->where('status', 'inactive')
                ->update(['is_active' => false]);

            // Drop old status column
            Schema::table('cab_homepage_virtual_tours', function (Blueprint $table) {
                $table->dropColumn('status');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('cab_homepage_virtual_tours') && !Schema::hasColumn('cab_homepage_virtual_tours', 'status')) {
            Schema::table('cab_homepage_virtual_tours', function (Blueprint $table) {
                $table->enum('status', ['active', 'inactive'])->default('active')->after('description');
            });

            // Reverse: is_active=1 -> status='active'
            DB::table('cab_homepage_virtual_tours')
                ->where('is_active', true)
                ->update(['status' => 'active']);

            DB::table('cab_homepage_virtual_tours')
                ->where('is_active', false)
                ->update(['status' => 'inactive']);

            // Drop is_active column
            Schema::table('cab_homepage_virtual_tours', function (Blueprint $table) {
                $table->dropColumn('is_active');
            });
        }
    }
};
