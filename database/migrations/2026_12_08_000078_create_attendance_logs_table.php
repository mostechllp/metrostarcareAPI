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
        Schema::create('attendance_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('organization_id')->nullable();
            $table->unsignedBigInteger('company_id')->nullable();
            $table->string('userid');
            $table->date('log_date')->nullable();
            $table->dateTime('punch_in')->nullable();
            $table->dateTime('punch_out')->nullable();
            $table->integer('status')->nullable();
            $table->string('device_id')->nullable();
            $table->enum('log_status', ['in', 'out'])->nullable();
            $table->string('timezone', 225)->nullable();
            $table->enum('attendance_status', ['present', 'absent', 'late', 'early_out', 'half_day', 'wfh']);
            $table->decimal('punch_in_latitude', 10, 8)->nullable();
            $table->decimal('punch_in_longitude', 11, 8)->nullable();
            $table->text('punch_in_address')->nullable();
            $table->decimal('punch_out_latitude', 10, 8)->nullable();
            $table->decimal('punch_out_longitude', 11, 8)->nullable();
            $table->text('punch_out_address')->nullable();
            $table->integer('working_hours')->nullable()->default(0);
            $table->boolean('is_overtime')->default(false);
            $table->integer('created_by')->nullable();
            $table->integer('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('organization_id', 'attendance_logs_organization_id_foreign');
            $table->index('company_id', 'attendance_logs_company_id_foreign');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendance_logs');
    }
};
