<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSessionIdToAdminLogsTable extends Migration
{
    public function up()
    {
        Schema::table('admin_logs', function (Blueprint $table) {
            if (!Schema::hasColumn('admin_logs', 'session_id')) {
                $table->string('session_id')->nullable()->after('user_id');
            }
            if (!Schema::hasColumn('admin_logs', 'logout_time')) {
                $table->timestamp('logout_time')->nullable()->after('time');
            }
        });
    }

    public function down()
    {
        Schema::table('admin_logs', function (Blueprint $table) {
            if (Schema::hasColumn('admin_logs', 'session_id')) {
                $table->dropColumn('session_id');
            }
            if (Schema::hasColumn('admin_logs', 'logout_time')) {
                $table->dropColumn('logout_time');
            }
        });
    }
}