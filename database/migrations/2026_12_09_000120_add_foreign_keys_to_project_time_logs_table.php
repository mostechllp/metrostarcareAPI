<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('project_time_logs', function (Blueprint $table) {
            $table->foreign('employee_id', 'project_time_logs_employee_id_foreign')->references('id')->on('employees')->onDelete('cascade');
            $table->foreign('project_id', 'project_time_logs_project_id_foreign')->references('id')->on('projects')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('project_time_logs', function (Blueprint $table) {
            $table->dropForeign('project_time_logs_employee_id_foreign');
            $table->dropForeign('project_time_logs_project_id_foreign');
        });
    }
};
