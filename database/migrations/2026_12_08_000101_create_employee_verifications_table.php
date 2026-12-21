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
        Schema::create('employee_verifications', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('employee_id');
            $table->string('linkedin_url')->nullable();
            $table->string('github_url')->nullable();
            $table->string('portfolio_url')->nullable();
            $table->string('other_professional_url')->nullable();
            $table->boolean('identity_verified')->default(false);
            $table->boolean('credentials_verified')->default(false);
            $table->boolean('employment_info_verified')->default(false);
            $table->text('verification_notes')->nullable();
            $table->timestamps();

            $table->index('employee_id', 'employee_verifications_employee_id_foreign');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_verifications');
    }
};
