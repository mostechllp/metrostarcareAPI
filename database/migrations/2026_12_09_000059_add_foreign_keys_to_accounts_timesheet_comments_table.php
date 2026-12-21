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
        Schema::table('accounts_timesheet_comments', function (Blueprint $table) {
            $table->foreign('time_log_id', 'accounts_timesheet_comments_time_log_id_foreign')->references('id')->on('accounts_project_time_logs')->onDelete('cascade');
            $table->foreign('user_id', 'accounts_timesheet_comments_user_id_foreign')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('accounts_timesheet_comments', function (Blueprint $table) {
            $table->dropForeign('accounts_timesheet_comments_time_log_id_foreign');
            $table->dropForeign('accounts_timesheet_comments_user_id_foreign');
        });
    }
};
