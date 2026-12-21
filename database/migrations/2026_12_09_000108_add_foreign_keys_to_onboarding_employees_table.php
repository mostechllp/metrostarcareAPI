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
        Schema::table('onboarding_employees', function (Blueprint $table) {
            $table->foreign('company_id', 'onboarding_employees_company_id_foreign')->references('id')->on('companies')->onDelete('set null');
            $table->foreign('department_id', 'onboarding_employees_department_id_foreign')->references('id')->on('departments')->onDelete('set null');
            $table->foreign('designation_id', 'onboarding_employees_designation_id_foreign')->references('id')->on('designations')->onDelete('set null');
            $table->foreign('employee_id', 'onboarding_employees_employee_id_foreign')->references('id')->on('employees')->onDelete('set null');
            $table->foreign('organization_id', 'onboarding_employees_organization_id_foreign')->references('id')->on('organizations')->onDelete('set null');
            $table->foreign('role_id', 'onboarding_employees_role_id_foreign')->references('id')->on('roles')->onDelete('set null');
            $table->foreign('user_id', 'onboarding_employees_user_id_foreign')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('onboarding_employees', function (Blueprint $table) {
            $table->dropForeign('onboarding_employees_company_id_foreign');
            $table->dropForeign('onboarding_employees_department_id_foreign');
            $table->dropForeign('onboarding_employees_designation_id_foreign');
            $table->dropForeign('onboarding_employees_employee_id_foreign');
            $table->dropForeign('onboarding_employees_organization_id_foreign');
            $table->dropForeign('onboarding_employees_role_id_foreign');
            $table->dropForeign('onboarding_employees_user_id_foreign');
        });
    }
};
