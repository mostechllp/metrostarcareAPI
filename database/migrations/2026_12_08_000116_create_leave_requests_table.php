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
        Schema::create('leave_requests', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('employee_id');
            $table->unsignedBigInteger('leave_type_id');
            $table->date('start_date');
            $table->date('end_date');
            $table->enum('session1', ['morning', 'afternoon', ''])->default('morning');
            $table->enum('session2', ['morning', 'afternoon', ''])->default('morning');
            $table->text('reason');
            $table->float('duration_days', 24)->nullable();
            $table->boolean('claim_salary')->default(false);
            $table->string('document')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->text('admin_remark')->nullable();
            $table->integer('created_by')->nullable();
            $table->integer('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('employee_id', 'leave_requests_employee_id_foreign');
            $table->index('leave_type_id', 'leave_requests_leave_type_id_foreign');
            $table->index('approved_by', 'leave_requests_approved_by_foreign');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leave_requests');
    }
};
