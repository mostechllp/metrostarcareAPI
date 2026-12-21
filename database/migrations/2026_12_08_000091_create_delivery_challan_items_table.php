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
        Schema::create('delivery_challan_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('delivery_challan_id');
            $table->unsignedBigInteger('item_id')->nullable();
            $table->string('item_name');
            $table->text('description')->nullable();
            $table->decimal('quantity', 15, 2)->default('1.00');
            $table->decimal('rate', 15, 2)->default('0.00');
            $table->string('currency', 20)->default('INR');
            $table->decimal('gst_rate', 5, 2)->default('0.00');
            $table->decimal('gst_amount', 15, 2)->default('0.00');
            $table->decimal('amount', 15, 2)->default('0.00');
            $table->timestamps();

            $table->index('delivery_challan_id', 'delivery_challan_items_delivery_challan_id_foreign');
            $table->index('item_id', 'delivery_challan_items_item_id_foreign');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('delivery_challan_items');
    }
};
