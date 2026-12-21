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
        Schema::table('projects', function (Blueprint $table) {
            $table->foreign('created_by', 'projects_created_by_foreign')->references('id')->on('users')->onDelete('set null');
            $table->foreign('deleted_by', 'projects_deleted_by_foreign')->references('id')->on('users')->onDelete('set null');
            $table->foreign('project_manager_id', 'projects_project_manager_id_foreign')->references('id')->on('users')->onDelete('set null');
            $table->foreign('team_lead_id', 'projects_team_lead_id_foreign')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropForeign('projects_created_by_foreign');
            $table->dropForeign('projects_deleted_by_foreign');
            $table->dropForeign('projects_project_manager_id_foreign');
            $table->dropForeign('projects_team_lead_id_foreign');
        });
    }
};
