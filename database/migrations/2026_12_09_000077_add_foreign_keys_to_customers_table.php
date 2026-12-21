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
        Schema::table('customers', function (Blueprint $table) {
            $table->foreign('account_manager_id', 'customers_account_manager_id_foreign')->references('id')->on('employees')->onDelete('set null');
            $table->foreign('created_by', 'customers_created_by_foreign')->references('id')->on('users')->onDelete('set null');
            $table->foreign('deleted_by', 'customers_deleted_by_foreign')->references('id')->on('users')->onDelete('set null');
            $table->foreign('updated_by', 'customers_updated_by_foreign')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->dropForeign('customers_account_manager_id_foreign');
            $table->dropForeign('customers_created_by_foreign');
            $table->dropForeign('customers_deleted_by_foreign');
            $table->dropForeign('customers_updated_by_foreign');
        });
    }
};
