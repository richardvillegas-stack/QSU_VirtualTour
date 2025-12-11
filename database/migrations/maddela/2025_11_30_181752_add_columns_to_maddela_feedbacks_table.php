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
        Schema::table('maddela_feedbacks', function (Blueprint $table) {
            if (!Schema::hasColumn('maddela_feedbacks', 'name')) {
                $table->string('name');
            }
            if (!Schema::hasColumn('maddela_feedbacks', 'email')) {
                $table->string('email');
            }
            if (!Schema::hasColumn('maddela_feedbacks', 'department_or_office')) {
                $table->string('department_or_office');
            }
            if (!Schema::hasColumn('maddela_feedbacks', 'subject')) {
                $table->string('subject');
            }
            if (!Schema::hasColumn('maddela_feedbacks', 'message')) {
                $table->text('message');
            }
            if (!Schema::hasColumn('maddela_feedbacks', 'rating')) {
                $table->integer('rating');
            }
            if (!Schema::hasColumn('maddela_feedbacks', 'is_read')) {
                $table->boolean('is_read')->default(false);
            }
            if (!Schema::hasColumn('maddela_feedbacks', 'read_at')) {
                $table->timestamp('read_at')->nullable();
            }
            if (!Schema::hasColumn('maddela_feedbacks', 'campus')) {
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
        Schema::table('maddela_feedbacks', function (Blueprint $table) {
            //
        });
    }
};
