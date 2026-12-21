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
        Schema::table('attendance_logs', function (Blueprint $table) {
            $table->foreign('company_id', 'attendance_logs_company_id_foreign')->references('id')->on('companies')->onDelete('set null');
            $table->foreign('organization_id', 'attendance_logs_organization_id_foreign')->references('id')->on('organizations')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('attendance_logs', function (Blueprint $table) {
            $table->dropForeign('attendance_logs_company_id_foreign');
            $table->dropForeign('attendance_logs_organization_id_foreign');
        });
    }
};
