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
        Schema::table('employee_bank_details', function (Blueprint $table) {
            $table->foreign('employee_id', 'employee_bank_details_employee_id_foreign')->references('id')->on('employees')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employee_bank_details', function (Blueprint $table) {
            $table->dropForeign('employee_bank_details_employee_id_foreign');
        });
    }
};
