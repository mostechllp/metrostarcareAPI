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
        Schema::table('delivery_challan_items', function (Blueprint $table) {
            $table->foreign('delivery_challan_id', 'delivery_challan_items_delivery_challan_id_foreign')->references('id')->on('delivery_challans')->onDelete('cascade');
            $table->foreign('item_id', 'delivery_challan_items_item_id_foreign')->references('id')->on('accounts_items')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('delivery_challan_items', function (Blueprint $table) {
            $table->dropForeign('delivery_challan_items_delivery_challan_id_foreign');
            $table->dropForeign('delivery_challan_items_item_id_foreign');
        });
    }
};
