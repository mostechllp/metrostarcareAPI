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
        Schema::create('accounts_vendor_credit_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('vendor_credit_id');
            $table->unsignedBigInteger('item_id')->nullable();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('account', 150)->nullable();
            $table->decimal('qty', 15, 2)->default('1.00');
            $table->decimal('rate', 15, 2)->default('0.00');
            $table->string('currency', 20)->default('INR');
            $table->decimal('amount', 15, 2)->default('0.00');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index('vendor_credit_id', 'avci_vendor_credit_id_foreign');
            $table->index('item_id', 'avci_item_id_foreign');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accounts_vendor_credit_items');
    }
};
