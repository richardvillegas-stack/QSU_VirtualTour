<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations - Separate Cabarroguis admin logs into dedicated table
     */
    public function up(): void
    {
        // Create dedicated Cabarroguis admin logs table
        if (!Schema::hasTable('cabarroguis_admin_logs')) {
            Schema::create('cabarroguis_admin_logs', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->nullable();
                $table->string('name');
                $table->string('email');
                $table->string('role')->default('admin');
                $table->string('action')->nullable();
                $table->timestamp('login_time')->nullable();
                $table->timestamp('logout_time')->nullable();
                $table->timestamp('time')->nullable();
                $table->string('session_id')->nullable();
                $table->timestamps();
                
                $table->index('user_id');
                $table->index('email');
                $table->index('created_at');
            });
        }

        // Migrate existing admin_logs data to cabarroguis_admin_logs if admin_logs exists
        if (Schema::hasTable('admin_logs')) {
            $logs = DB::table('admin_logs')->get();
            if ($logs->count() > 0) {
                foreach ($logs->chunk(500) as $chunk) {
                    $data = $chunk->map(function ($item) {
                        return (array) $item;
                    })->toArray();
                    DB::table('cabarroguis_admin_logs')->insert($data);
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cabarroguis_admin_logs');
    }
};
