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
        Schema::table('maddela_virtual_tours', function (Blueprint $table) {
            $table->string('title');
            $table->text('description');
            $table->enum('category', ['academic', 'administrative', 'facilities']);
            $table->string('image');
            $table->text('kuula_link');
            $table->integer('sort_order')->default(0);
            $table->boolean('status')->default(true);
            $table->string('campus')->default('Maddela');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('maddela_virtual_tours', function (Blueprint $table) {
            $table->dropColumn(['title', 'description', 'category', 'image', 'kuula_link', 'sort_order', 'status', 'campus']);
        });
    }
};
