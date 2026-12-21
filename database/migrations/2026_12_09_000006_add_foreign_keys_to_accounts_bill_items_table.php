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
        Schema::table('accounts_bill_items', function (Blueprint $table) {
            $table->foreign('bill_id', 'accounts_bill_items_bill_id_foreign')->references('id')->on('accounts_bills')->onDelete('cascade');
            $table->foreign('customer_id', 'accounts_bill_items_customer_id_foreign')->references('id')->on('accounts_customers')->onDelete('set null');
            $table->foreign('item_id', 'accounts_bill_items_item_id_foreign')->references('id')->on('accounts_items')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('accounts_bill_items', function (Blueprint $table) {
            $table->dropForeign('accounts_bill_items_bill_id_foreign');
            $table->dropForeign('accounts_bill_items_customer_id_foreign');
            $table->dropForeign('accounts_bill_items_item_id_foreign');
        });
    }
};
