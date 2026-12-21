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
        Schema::create('onboarding_employees', function (Blueprint $table) {
            $table->id();
            $table->string('onboarding_id')->nullable();
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('personal_email')->nullable();
            $table->string('company_email')->nullable();
            $table->string('personal_number')->nullable();
            $table->string('nationality')->nullable();
            $table->text('address')->nullable();
            $table->date('joining_date')->nullable();
            $table->date('dob')->nullable();
            $table->string('gender')->nullable();
            $table->string('marital_status')->nullable();
            $table->string('experience_level')->nullable();
            $table->text('key_skills')->nullable();
            $table->string('highest_education')->nullable();
            $table->unsignedBigInteger('department_id')->nullable();
            $table->unsignedBigInteger('designation_id')->nullable();
            $table->unsignedBigInteger('role_id')->nullable();
            $table->unsignedBigInteger('company_id')->nullable();
            $table->unsignedBigInteger('organization_id')->nullable();
            $table->json('verification_data')->nullable();
            $table->json('salary_data')->nullable();
            $table->json('bank_data')->nullable();
            $table->json('checklist_data')->nullable();
            $table->string('resume_path')->nullable();
            $table->enum('status', ['onboarding', 'active'])->default('onboarding');
            $table->timestamp('activated_at')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('employee_id')->nullable();
            $table->timestamps();

            $table->unique('onboarding_id', 'onboarding_id');
            $table->index('department_id', 'onboarding_employees_department_id_foreign');
            $table->index('designation_id', 'onboarding_employees_designation_id_foreign');
            $table->index('role_id', 'onboarding_employees_role_id_foreign');
            $table->index('company_id', 'onboarding_employees_company_id_foreign');
            $table->index('organization_id', 'onboarding_employees_organization_id_foreign');
            $table->index('user_id', 'onboarding_employees_user_id_foreign');
            $table->index('employee_id', 'onboarding_employees_employee_id_foreign');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('onboarding_employees');
    }
};
