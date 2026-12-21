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
        if (!Schema::hasTable('shifts')) {
            Schema::create('shifts', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('code', 50)->nullable()->unique();
                $table->time('start_time');
                $table->time('end_time');
                $table->unsignedInteger('break_minutes')->default(0);
                $table->decimal('required_hours', 4, 2)->default(9.00);
                $table->string('employee_category', 32)->default('all')->index(); // all, doctor, non_doctor
                $table->boolean('is_split_duty')->default(false);
                $table->json('shift_segments')->nullable();
                $table->unsignedInteger('grace_period_minutes')->default(15);
                $table->text('description')->nullable();
                $table->boolean('is_active')->default(true)->index();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (!Schema::hasTable('employee_shifts')) {
            Schema::create('employee_shifts', function (Blueprint $table) {
                $table->id();
                $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
                $table->foreignId('shift_id')->constrained('shifts')->cascadeOnDelete();
                $table->unsignedBigInteger('department_id')->nullable()->index();
                $table->unsignedBigInteger('designation_id')->nullable()->index();
                $table->date('effective_from')->index();
                $table->date('effective_to')->nullable()->index();
                $table->text('notes')->nullable();
                $table->boolean('is_active')->default(true)->index();
                $table->unsignedBigInteger('assigned_by')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_shifts');
        Schema::dropIfExists('shifts');
    }
};
