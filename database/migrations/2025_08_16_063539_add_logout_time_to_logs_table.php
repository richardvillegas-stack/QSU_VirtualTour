<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Fix migration: Change table from 'logs' to 'admin_logs' where 'logout_time' column should be added
        Schema::table('admin_logs', function (Blueprint $table) {
            if (!Schema::hasColumn('admin_logs', 'logout_time')) {
                $table->timestamp('logout_time')->nullable()->after('time'); // or after 'action'
            }
        });
    }

    public function down(): void
    {
        Schema::table('admin_logs', function (Blueprint $table) {
            if (Schema::hasColumn('admin_logs', 'logout_time')) {
                $table->dropColumn('logout_time');
            }
        });
    }
};
