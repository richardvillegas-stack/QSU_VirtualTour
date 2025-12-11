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
        Schema::table('cab_homepage_virtual_tours', function (Blueprint $table) {
            if (!Schema::hasColumn('cab_homepage_virtual_tours', 'status')) {
                $table->enum('status', ['active', 'inactive'])->default('active')->after('description');
            }
            if (!Schema::hasColumn('cab_homepage_virtual_tours', 'deleted_at')) {
                $table->softDeletes();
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
        Schema::table('cab_homepage_virtual_tours', function (Blueprint $table) {
            $table->dropColumn('status');
            $table->dropSoftDeletes();
        });
    }
};
