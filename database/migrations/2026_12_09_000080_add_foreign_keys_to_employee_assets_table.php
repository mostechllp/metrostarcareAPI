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
        Schema::table('employee_assets', function (Blueprint $table) {
            $table->foreign('employee_id', 'employee_assets_employee_id_foreign')->references('id')->on('employees')->onDelete('cascade');
            $table->foreign('offboarding_id', 'employee_assets_offboarding_id_foreign')->references('id')->on('offboardings')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employee_assets', function (Blueprint $table) {
            $table->dropForeign('employee_assets_employee_id_foreign');
            $table->dropForeign('employee_assets_offboarding_id_foreign');
        });
    }
};
