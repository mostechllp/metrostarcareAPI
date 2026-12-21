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
        Schema::table('accounts_purchase_orders', function (Blueprint $table) {
            $table->foreign('company_id', 'accounts_purchase_orders_company_id_foreign')->references('id')->on('companies')->onDelete('set null');
            $table->foreign('created_by', 'accounts_purchase_orders_created_by_foreign')->references('id')->on('users')->onDelete('set null');
            $table->foreign('updated_by', 'accounts_purchase_orders_updated_by_foreign')->references('id')->on('users')->onDelete('set null');
            $table->foreign('vendor_id', 'accounts_purchase_orders_vendor_id_foreign')->references('id')->on('accounts_vendors')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('accounts_purchase_orders', function (Blueprint $table) {
            $table->dropForeign('accounts_purchase_orders_company_id_foreign');
            $table->dropForeign('accounts_purchase_orders_created_by_foreign');
            $table->dropForeign('accounts_purchase_orders_updated_by_foreign');
            $table->dropForeign('accounts_purchase_orders_vendor_id_foreign');
        });
    }
};
