<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('overtime_claims')) {
            Schema::create('overtime_claims', function (Blueprint $table) {
                $table->id();
                $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->date('claim_date');
                $table->decimal('hours', 5, 2);
                $table->decimal('amount', 10, 2)->nullable();
                $table->text('reason')->nullable();
                $table->string('status', 20)->default('pending'); // pending, approved, rejected
                $table->string('payment_status', 20)->default('unpaid'); // unpaid, paid
                $table->string('payout_month', 7)->nullable(); // e.g., 2027-01 for Dec OT
                $table->date('paid_at')->nullable();
                $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
                $table->text('admin_remark')->nullable();
                $table->timestamps();
                $table->softDeletes();

                $table->index(['employee_id', 'claim_date']);
                $table->index(['status', 'payment_status']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('overtime_claims');
    }
};
