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
        Schema::table('warnings', function (Blueprint $table) {
            $table->foreign('created_by', 'warnings_created_by_foreign')->references('id')->on('users')->onDelete('set null');
            $table->foreign('employee_id', 'warnings_employee_id_foreign')->references('id')->on('employees')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('warnings', function (Blueprint $table) {
            $table->dropForeign('warnings_created_by_foreign');
            $table->dropForeign('warnings_employee_id_foreign');
        });
    }
};
