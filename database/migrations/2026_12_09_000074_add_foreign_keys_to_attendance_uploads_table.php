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
        Schema::table('attendance_uploads', function (Blueprint $table) {
            $table->foreign('company_id', 'attendance_uploads_company_id_foreign')->references('id')->on('companies')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('attendance_uploads', function (Blueprint $table) {
            $table->dropForeign('attendance_uploads_company_id_foreign');
        });
    }
};
