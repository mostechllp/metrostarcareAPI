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
        Schema::create('offboardings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('employee_id');
            $table->enum('status', ['draft', 'pending_handover', 'pending_leave_check', 'pending_access', 'pending_settlement', 'pending_documentation', 'completed'])->default('draft');
            $table->date('last_working_day')->nullable();
            $table->string('separation_type')->nullable();
            $table->date('resignation_date')->nullable();
            $table->integer('notice_period_days')->nullable();
            $table->date('notice_start_date')->nullable();
            $table->date('exit_initiation_date')->nullable();
            $table->integer('reporting_manager_id')->nullable();
            $table->string('acceptance_status', 50)->nullable();
            $table->text('reason_for_leaving')->nullable();
            $table->string('resignation_reason', 500)->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('employee_id', 'offboardings_employee_id_foreign');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('offboardings');
    }
};
