<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations - Separate Cabarroguis map tours into dedicated table
     */
    public function up(): void
    {
        // Create dedicated Cabarroguis map tours table
        if (!Schema::hasTable('cabarroguis_map_tours')) {
            Schema::create('cabarroguis_map_tours', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->text('description')->nullable();
                $table->string('map_link')->nullable();
                $table->string('preview_image')->nullable();
                $table->integer('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->string('campus')->default('Cabarroguis')->index();
                $table->timestamps();
                
                $table->index('is_active');
                $table->index('sort_order');
                $table->index('created_at');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cabarroguis_map_tours');
    }
};
