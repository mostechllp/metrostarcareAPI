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
        Schema::create('leave_accruals', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('employee_id');
            $table->unsignedBigInteger('leave_type_id');
            $table->unsignedBigInteger('leave_policy_id');
            $table->string('period', 7);
            $table->date('accrual_date');
            $table->decimal('accrual_days', 5, 2);
            $table->enum('status', ['credited', 'held', 'released', 'cancelled'])->default('credited');
            $table->text('remarks')->nullable();
            $table->timestamps();

            $table->unique(['employee_id', 'leave_type_id', 'period'], 'unique_employee_leave_period');
            $table->index('leave_type_id', 'leave_accruals_leave_type_id_foreign');
            $table->index('leave_policy_id', 'leave_accruals_leave_policy_id_foreign');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leave_accruals');
    }
};
