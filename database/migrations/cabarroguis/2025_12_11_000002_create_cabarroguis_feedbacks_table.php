<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations - Separate Cabarroguis feedbacks into dedicated table
     */
    public function up(): void
    {
        // Create dedicated Cabarroguis feedbacks table
        if (!Schema::hasTable('cabarroguis_feedbacks')) {
            Schema::create('cabarroguis_feedbacks', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('email');
                $table->string('department_or_office')->nullable();
                $table->string('subject')->nullable();
                $table->longText('message')->nullable();
                $table->integer('rating')->default(5);
                $table->boolean('is_read')->default(false);
                $table->timestamp('read_at')->nullable();
                $table->string('campus')->default('Cabarroguis')->index();
                $table->timestamps();
                
                $table->index('email');
                $table->index('rating');
                $table->index('is_read');
                $table->index('created_at');
            });
        }

        // Migrate existing cab_feedbacks data if it exists
        if (Schema::hasTable('cab_feedbacks')) {
            $feedbacks = DB::table('cab_feedbacks')->get();
            if ($feedbacks->count() > 0) {
                foreach ($feedbacks->chunk(500) as $chunk) {
                    $data = $chunk->map(function ($item) {
                        $item->campus = 'Cabarroguis';
                        return (array) $item;
                    })->toArray();
                    DB::table('cabarroguis_feedbacks')->insert($data);
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cabarroguis_feedbacks');
    }
};
