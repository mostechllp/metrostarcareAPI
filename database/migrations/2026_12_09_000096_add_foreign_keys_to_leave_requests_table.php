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
        Schema::table('leave_requests', function (Blueprint $table) {
            $table->foreign('approved_by', 'leave_requests_approved_by_foreign')->references('id')->on('users')->onDelete('set null');
            $table->foreign('employee_id', 'leave_requests_employee_id_foreign')->references('id')->on('employees')->onDelete('cascade');
            $table->foreign('leave_type_id', 'leave_requests_leave_type_id_foreign')->references('id')->on('leave_types')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('leave_requests', function (Blueprint $table) {
            $table->dropForeign('leave_requests_approved_by_foreign');
            $table->dropForeign('leave_requests_employee_id_foreign');
            $table->dropForeign('leave_requests_leave_type_id_foreign');
        });
    }
};
