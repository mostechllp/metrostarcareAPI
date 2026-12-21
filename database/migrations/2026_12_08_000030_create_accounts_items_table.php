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
        Schema::create('accounts_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id')->nullable();
            $table->string('name');
            $table->string('type', 50)->default('Goods');
            $table->string('usage_unit', 100)->nullable();
            $table->decimal('selling_price', 15, 2)->default('0.00');
            $table->string('selling_currency', 20)->default('INR');
            $table->string('sales_account', 150)->default('Sales');
            $table->text('sales_description')->nullable();
            $table->decimal('cost_price', 15, 2)->default('0.00');
            $table->string('cost_currency', 20)->default('INR');
            $table->string('purchase_account', 150)->default('Cost of Goods Sold');
            $table->unsignedBigInteger('preferred_vendor_id')->nullable();
            $table->string('preferred_vendor_name')->nullable();
            $table->text('purchase_description')->nullable();
            $table->string('status', 20)->default('active');
            $table->string('source', 50)->default('user');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('company_id', 'accounts_items_company_id_foreign');
            $table->index('preferred_vendor_id', 'accounts_items_preferred_vendor_id_foreign');
            $table->index('created_by', 'accounts_items_created_by_foreign');
            $table->index('updated_by', 'accounts_items_updated_by_foreign');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accounts_items');
    }
};
