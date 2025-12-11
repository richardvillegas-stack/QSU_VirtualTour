<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('abouts', 'campus')) {
            Schema::table('abouts', function (Blueprint $table) {
                $table->enum('campus', ['cabarroguis', 'maddela'])->default('cabarroguis')->after('description');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('abouts', 'campus')) {
            Schema::table('abouts', function (Blueprint $table) {
                $table->dropColumn('campus');
            });
        }
    }
};
