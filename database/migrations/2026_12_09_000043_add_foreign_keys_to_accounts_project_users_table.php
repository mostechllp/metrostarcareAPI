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
        Schema::table('accounts_project_users', function (Blueprint $table) {
            $table->foreign('project_id', 'accounts_project_users_project_id_foreign')->references('id')->on('accounts_projects')->onDelete('cascade');
            $table->foreign('user_id', 'accounts_project_users_user_id_foreign')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('accounts_project_users', function (Blueprint $table) {
            $table->dropForeign('accounts_project_users_project_id_foreign');
            $table->dropForeign('accounts_project_users_user_id_foreign');
        });
    }
};
