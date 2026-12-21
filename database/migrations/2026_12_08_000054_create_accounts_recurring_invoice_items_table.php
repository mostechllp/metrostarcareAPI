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
        Schema::create('accounts_recurring_invoice_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('recurring_invoice_id');
            $table->unsignedBigInteger('item_id')->nullable();
            $table->string('name');
            $table->text('description')->nullable();
            $table->decimal('qty', 15, 2)->default('1.00');
            $table->decimal('rate', 15, 2)->default('0.00');
            $table->string('currency', 20)->default('INR');
            $table->decimal('tax', 5, 2)->default('0.00');
            $table->decimal('tax_amount', 15, 2)->default('0.00');
            $table->decimal('amount', 15, 2)->default('0.00');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index('recurring_invoice_id', 'accounts_recurring_invoice_items_recurring_invoice_id_foreign');
            $table->index('item_id', 'accounts_recurring_invoice_items_item_id_foreign');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accounts_recurring_invoice_items');
    }
};
