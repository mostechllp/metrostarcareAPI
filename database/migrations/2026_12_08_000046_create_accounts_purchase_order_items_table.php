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
        Schema::create('accounts_purchase_order_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('purchase_order_id');
            $table->unsignedBigInteger('item_id')->nullable();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('account', 150)->nullable();
            $table->decimal('qty', 15, 2)->default('1.00');
            $table->decimal('rate', 15, 2)->default('0.00');
            $table->decimal('discount', 5, 2)->default('0.00');
            $table->string('currency', 20)->default('INR');
            $table->decimal('tax', 5, 2)->default('0.00');
            $table->decimal('tax_amount', 15, 2)->default('0.00');
            $table->decimal('amount', 15, 2)->default('0.00');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index('purchase_order_id', 'accounts_purchase_order_items_purchase_order_id_foreign');
            $table->index('item_id', 'accounts_purchase_order_items_item_id_foreign');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accounts_purchase_order_items');
    }
};
