<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('maddela_map_tours', function (Blueprint $table) {
            // Check if columns exist before adding - this migration is redundant with the previous one
            if (!Schema::hasColumn('maddela_map_tours', 'title')) {
                $table->string('title');
            }
            if (!Schema::hasColumn('maddela_map_tours', 'description')) {
                $table->text('description')->nullable();
            }
            if (!Schema::hasColumn('maddela_map_tours', 'image')) {
                $table->string('image')->nullable();
            }
            if (!Schema::hasColumn('maddela_map_tours', 'position')) {
                $table->json('position')->nullable();
            }
            if (!Schema::hasColumn('maddela_map_tours', 'sort_order')) {
                $table->integer('sort_order')->default(0);
            }
            if (!Schema::hasColumn('maddela_map_tours', 'status')) {
                $table->boolean('status')->default(true);
            }
            if (!Schema::hasColumn('maddela_map_tours', 'campus')) {
                $table->string('campus')->default('Maddela');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('maddela_map_tours', function (Blueprint $table) {
            //
        });
    }
};
