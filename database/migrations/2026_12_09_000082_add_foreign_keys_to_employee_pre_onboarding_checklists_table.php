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
        Schema::table('employee_pre_onboarding_checklists', function (Blueprint $table) {
            $table->foreign('employee_id', 'employee_pre_onboarding_checklists_employee_id_foreign')->references('id')->on('employees')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employee_pre_onboarding_checklists', function (Blueprint $table) {
            $table->dropForeign('employee_pre_onboarding_checklists_employee_id_foreign');
        });
    }
};
