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
        Schema::table('accounts_purchase_order_items', function (Blueprint $table) {
            $table->foreign('item_id', 'accounts_purchase_order_items_item_id_foreign')->references('id')->on('accounts_items')->onDelete('set null');
            $table->foreign('purchase_order_id', 'accounts_purchase_order_items_purchase_order_id_foreign')->references('id')->on('accounts_purchase_orders')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('accounts_purchase_order_items', function (Blueprint $table) {
            $table->dropForeign('accounts_purchase_order_items_item_id_foreign');
            $table->dropForeign('accounts_purchase_order_items_purchase_order_id_foreign');
        });
    }
};
