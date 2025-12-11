<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations - Separate Cabarroguis virtual tours into dedicated table
     */
    public function up(): void
    {
        // Create dedicated Cabarroguis virtual tours table
        if (!Schema::hasTable('cabarroguis_virtual_tours')) {
            Schema::create('cabarroguis_virtual_tours', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->text('description')->nullable();
                $table->string('kuula_link');
                $table->string('category')->nullable();
                $table->integer('sort_order')->default(0);
                $table->boolean('is_active')->default(true);
                $table->string('campus')->default('Cabarroguis')->index();
                $table->timestamps();
                
                $table->index('category');
                $table->index('is_active');
                $table->index('sort_order');
                $table->index('created_at');
            });
        }

        // Migrate existing cab_virtual_tours data if it exists
        if (Schema::hasTable('cab_virtual_tours')) {
            $tours = DB::table('cab_virtual_tours')->get();
            if ($tours->count() > 0) {
                foreach ($tours->chunk(500) as $chunk) {
                    $data = $chunk->map(function ($item) {
                        $item->campus = 'Cabarroguis';
                        return (array) $item;
                    })->toArray();
                    DB::table('cabarroguis_virtual_tours')->insert($data);
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cabarroguis_virtual_tours');
    }
};
