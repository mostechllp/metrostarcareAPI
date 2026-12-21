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
        Schema::create('leave_policies', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('leave_type_id');
            $table->decimal('annual_allocation', 5, 2)->default('0.00');
            $table->boolean('enable_accrual')->default(false);
            $table->enum('accrual_type', ['monthly', 'quarterly', 'half_yearly', 'yearly', 'daily'])->nullable();
            $table->decimal('accrual_days', 5, 2)->nullable();
            $table->boolean('apply_during_probation')->default(false);
            $table->enum('probation_action', ['hold', 'accrue', 'accrue_and_restrict_usage'])->nullable();
            $table->boolean('release_after_probation')->default(false);
            $table->boolean('enable_carry_forward')->default(false);
            $table->boolean('unlimited_carry_forward')->default(false);
            $table->decimal('maximum_carry_forward', 5, 2)->nullable();
            $table->boolean('status')->default(true);
            $table->timestamps();

            $table->unique('leave_type_id', 'leave_policies_leave_type_id_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leave_policies');
    }
};
