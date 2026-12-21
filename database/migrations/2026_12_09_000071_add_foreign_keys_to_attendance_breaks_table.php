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
        Schema::table('attendance_breaks', function (Blueprint $table) {
            $table->foreign('attendance_log_id', 'attendance_breaks_attendance_log_id_foreign')->references('id')->on('attendance_logs')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('attendance_breaks', function (Blueprint $table) {
            $table->dropForeign('attendance_breaks_attendance_log_id_foreign');
        });
    }
};
