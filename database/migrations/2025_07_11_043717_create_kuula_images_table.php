<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kuula_images', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('kuula_link'); // embed iframe
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kuula_images');
    }
};
