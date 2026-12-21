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
        Schema::create('asset_assignments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('asset_id');
            $table->unsignedBigInteger('employee_id');
            $table->date('assigned_date');
            $table->date('returned_date')->nullable();
            $table->string('return_condition')->nullable();
            $table->text('notes')->nullable();
            $table->enum('status', ['Active', 'Returned'])->default('Active');
            $table->timestamps();

            $table->index('asset_id', 'asset_assignments_asset_id_foreign');
            $table->index('employee_id', 'asset_assignments_employee_id_foreign');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asset_assignments');
    }
};
