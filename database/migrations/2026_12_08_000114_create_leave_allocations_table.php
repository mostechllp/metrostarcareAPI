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
        Schema::create('leave_allocations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('employee_id');
            $table->unsignedBigInteger('leave_type_id');
            $table->year('year');
            $table->decimal('allocated_days', 8, 2)->default('0.00');
            $table->timestamps();

            $table->unique(['employee_id', 'leave_type_id', 'year'], 'leave_allocations_employee_id_leave_type_id_year_unique');
            $table->index('leave_type_id', 'leave_allocations_leave_type_id_foreign');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leave_allocations');
    }
};
