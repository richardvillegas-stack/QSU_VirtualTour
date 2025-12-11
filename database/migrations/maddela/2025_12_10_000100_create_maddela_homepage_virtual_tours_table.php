<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations - Create Maddela Homepage Virtual Tours Table
     *
     * @return void
     */
    public function up()
    {
        Schema::create('maddela_homepage_virtual_tours', function (Blueprint $table) {
            $table->id();
            $table->string('kuula_link');
            $table->string('title');
            $table->text('description');
            $table->boolean('is_active')->default(true);
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('maddela_homepage_virtual_tours');
    }
};
