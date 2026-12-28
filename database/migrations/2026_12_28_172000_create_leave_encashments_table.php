<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('leave_encashments')) {
            Schema::create('leave_encashments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('leave_type_id')->constrained('leave_types')->cascadeOnDelete();
                $table->unsignedSmallInteger('year');
                $table->decimal('days', 6, 2);
                $table->decimal('per_day_rate', 10, 2)->default(0);
                $table->decimal('amount', 12, 2)->default(0);
                $table->text('reason')->nullable();
                $table->string('status', 20)->default('pending'); // pending, approved, rejected
                $table->string('payment_status', 20)->default('unpaid'); // unpaid, paid
                $table->string('payout_month', 7)->nullable(); // e.g., 2027-01
                $table->date('paid_at')->nullable();
                $table->boolean('balance_deducted')->default(false);
                $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
                $table->text('admin_remark')->nullable();
                $table->timestamps();
                $table->softDeletes();

                $table->index(['employee_id', 'leave_type_id', 'year']);
                $table->index(['status', 'payment_status']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('leave_encashments');
    }
};
