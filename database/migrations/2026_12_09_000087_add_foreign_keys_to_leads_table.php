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
        Schema::table('leads', function (Blueprint $table) {
            $table->foreign('assigned_salesperson_id', 'leads_assigned_salesperson_id_foreign')->references('id')->on('employees')->onDelete('set null');
            $table->foreign('created_by', 'leads_created_by_foreign')->references('id')->on('users')->onDelete('set null');
            $table->foreign('deleted_by', 'leads_deleted_by_foreign')->references('id')->on('users')->onDelete('set null');
            $table->foreign('updated_by', 'leads_updated_by_foreign')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            $table->dropForeign('leads_assigned_salesperson_id_foreign');
            $table->dropForeign('leads_created_by_foreign');
            $table->dropForeign('leads_deleted_by_foreign');
            $table->dropForeign('leads_updated_by_foreign');
        });
    }
};
