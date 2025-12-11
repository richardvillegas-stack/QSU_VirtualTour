<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Create virtual_tours table if it doesn't exist
        if (!Schema::hasTable('virtual_tours')) {
            Schema::create('virtual_tours', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->text('description');
                $table->enum('category', ['academic', 'administrative', 'facilities']);
                $table->string('kuula_link');
                $table->string('image')->nullable();
                $table->integer('sort_order')->default(0);
                $table->enum('status', ['active', 'inactive'])->default('active');
                $table->timestamps();
                $table->softDeletes();
            });
        }

        // Ensure cab_homepage_virtual_tours table exists
        if (!Schema::hasTable('cab_homepage_virtual_tours')) {
            Schema::create('cab_homepage_virtual_tours', function (Blueprint $table) {
                $table->id();
                $table->string('kuula_link');
                $table->string('title');
                $table->text('description');
                $table->enum('status', ['active', 'inactive'])->default('active');
                $table->softDeletes();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Don't drop tables to preserve data
    }
};
