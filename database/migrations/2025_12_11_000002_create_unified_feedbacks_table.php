<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations - Create unified feedbacks table with campus column
     */
    public function up(): void
    {
        // Create unified feedbacks table with campus column
        if (!Schema::hasTable('feedbacks')) {
            Schema::create('feedbacks', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('email');
                $table->string('department_or_office')->nullable();
                $table->string('subject')->nullable();
                $table->longText('message')->nullable();
                $table->integer('rating')->default(5);
                $table->boolean('is_read')->default(false);
                $table->timestamp('read_at')->nullable();
                $table->string('campus')->nullable()->index();
                $table->timestamps();

                $table->index('email');
                $table->index('rating');
                $table->index('is_read');
                $table->index('created_at');
            });
        }

        // Migrate data from separate tables if they exist
        if (Schema::hasTable('cab_feedbacks')) {
            $feedbacks = DB::table('cab_feedbacks')->get();
            if ($feedbacks->count() > 0) {
                foreach ($feedbacks->chunk(500) as $chunk) {
                    $data = $chunk->map(function ($item) {
                        $item->campus = 'Cabarroguis';
                        return (array) $item;
                    })->toArray();
                    DB::table('feedbacks')->insert($data);
                }
            }
        }

        if (Schema::hasTable('maddela_feedbacks')) {
            $feedbacks = DB::table('maddela_feedbacks')->get();
            if ($feedbacks->count() > 0) {
                foreach ($feedbacks->chunk(500) as $chunk) {
                    $data = $chunk->map(function ($item) {
                        $item->campus = 'Maddela';
                        return (array) $item;
                    })->toArray();
                    DB::table('feedbacks')->insert($data);
                }
            }
        }

        if (Schema::hasTable('cabarroguis_feedbacks')) {
            $feedbacks = DB::table('cabarroguis_feedbacks')->get();
            if ($feedbacks->count() > 0) {
                foreach ($feedbacks->chunk(500) as $chunk) {
                    $data = $chunk->map(function ($item) {
                        $item->campus = 'Cabarroguis';
                        return (array) $item;
                    })->toArray();
                    DB::table('feedbacks')->insert($data);
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('feedbacks');
    }
};
