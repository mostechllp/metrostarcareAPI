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
        Schema::table('opportunities', function (Blueprint $table) {
            $table->foreign('assigned_salesperson_id', 'opportunities_assigned_salesperson_id_foreign')->references('id')->on('employees')->onDelete('cascade');
            $table->foreign('created_by', 'opportunities_created_by_foreign')->references('id')->on('users')->onDelete('set null');
            $table->foreign('customer_id', 'opportunities_customer_id_foreign')->references('id')->on('customers')->onDelete('cascade');
            $table->foreign('deleted_by', 'opportunities_deleted_by_foreign')->references('id')->on('users')->onDelete('set null');
            $table->foreign('updated_by', 'opportunities_updated_by_foreign')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('opportunities', function (Blueprint $table) {
            $table->dropForeign('opportunities_assigned_salesperson_id_foreign');
            $table->dropForeign('opportunities_created_by_foreign');
            $table->dropForeign('opportunities_customer_id_foreign');
            $table->dropForeign('opportunities_deleted_by_foreign');
            $table->dropForeign('opportunities_updated_by_foreign');
        });
    }
};
