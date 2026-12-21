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
        Schema::create('accounts_bill_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('bill_id');
            $table->unsignedBigInteger('item_id')->nullable();
            $table->unsignedBigInteger('customer_id')->nullable();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('account', 150)->nullable();
            $table->string('customer')->nullable();
            $table->decimal('qty', 15, 2)->default('1.00');
            $table->decimal('rate', 15, 2)->default('0.00');
            $table->decimal('discount', 5, 2)->default('0.00');
            $table->string('currency', 20)->default('INR');
            $table->decimal('tax', 5, 2)->default('0.00');
            $table->decimal('tax_amount', 15, 2)->default('0.00');
            $table->decimal('amount', 15, 2)->default('0.00');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index('bill_id', 'accounts_bill_items_bill_id_foreign');
            $table->index('item_id', 'accounts_bill_items_item_id_foreign');
            $table->index('customer_id', 'accounts_bill_items_customer_id_foreign');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accounts_bill_items');
    }
};
