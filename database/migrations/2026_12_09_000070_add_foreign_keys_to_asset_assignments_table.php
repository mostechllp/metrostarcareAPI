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
        Schema::table('asset_assignments', function (Blueprint $table) {
            $table->foreign('asset_id', 'asset_assignments_asset_id_foreign')->references('id')->on('assets')->onDelete('cascade');
            $table->foreign('employee_id', 'asset_assignments_employee_id_foreign')->references('id')->on('employees')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('asset_assignments', function (Blueprint $table) {
            $table->dropForeign('asset_assignments_asset_id_foreign');
            $table->dropForeign('asset_assignments_employee_id_foreign');
        });
    }
};
