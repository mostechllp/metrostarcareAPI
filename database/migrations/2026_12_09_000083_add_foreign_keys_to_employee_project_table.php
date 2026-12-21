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
        Schema::table('employee_project', function (Blueprint $table) {
            $table->foreign('assigned_by', 'employee_project_assigned_by_foreign')->references('id')->on('users')->onDelete('set null');
            $table->foreign('deleted_by', 'employee_project_deleted_by_foreign')->references('id')->on('users')->onDelete('set null');
            $table->foreign('employee_id', 'employee_project_employee_id_foreign')->references('id')->on('employees')->onDelete('cascade');
            $table->foreign('project_id', 'employee_project_project_id_foreign')->references('id')->on('projects')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employee_project', function (Blueprint $table) {
            $table->dropForeign('employee_project_assigned_by_foreign');
            $table->dropForeign('employee_project_deleted_by_foreign');
            $table->dropForeign('employee_project_employee_id_foreign');
            $table->dropForeign('employee_project_project_id_foreign');
        });
    }
};
