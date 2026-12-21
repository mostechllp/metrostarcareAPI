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
        Schema::table('offboardings', function (Blueprint $table) {
            $table->foreign('employee_id', 'offboardings_employee_id_foreign')->references('id')->on('employees')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('offboardings', function (Blueprint $table) {
            $table->dropForeign('offboardings_employee_id_foreign');
        });
    }
};
