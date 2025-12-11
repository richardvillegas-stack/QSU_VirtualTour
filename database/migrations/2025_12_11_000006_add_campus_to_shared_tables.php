<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations - Add campus column to contacts and campus_gallery tables for filtering
     */
    public function up(): void
    {
        // Add campus column to contacts table if it doesn't exist
        if (Schema::hasTable('contacts')) {
            if (!Schema::hasColumn('contacts', 'campus')) {
                Schema::table('contacts', function (Blueprint $table) {
                    $table->string('campus')->nullable()->default('Cabarroguis')->after('fb_page')->index();
                });
                
                // Set existing contacts to Cabarroguis by default
                \DB::table('contacts')->whereNull('campus')->update(['campus' => 'Cabarroguis']);
            }
        }

        // Add campus column to campus_gallery table if it doesn't exist
        if (Schema::hasTable('campus_gallery')) {
            if (!Schema::hasColumn('campus_gallery', 'campus')) {
                Schema::table('campus_gallery', function (Blueprint $table) {
                    $table->string('campus')->nullable()->default('Cabarroguis')->after('image')->index();
                });
                
                // Set existing gallery items to Cabarroguis by default
                \DB::table('campus_gallery')->whereNull('campus')->update(['campus' => 'Cabarroguis']);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Migrations cannot be safely rolled back - data would be lost
        // Leave the campus columns in place
    }
};
