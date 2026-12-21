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
        Schema::create('accounts_purchase_orders', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id')->nullable();
            $table->unsignedBigInteger('vendor_id')->nullable();
            $table->string('vendor_name');
            $table->string('vendor_email')->nullable();
            $table->text('delivery_address');
            $table->string('po_number', 100);
            $table->string('reference_number', 100)->nullable();
            $table->date('po_date');
            $table->date('delivery_date')->nullable();
            $table->string('payment_terms', 100)->default('Due on receipt');
            $table->string('shipment_preference', 150)->nullable();
            $table->string('status', 50)->default('Draft');
            $table->string('currency', 20)->default('INR');
            $table->string('source', 50)->default('user');
            $table->decimal('subtotal', 15, 2)->default('0.00');
            $table->decimal('discount', 15, 2)->default('0.00');
            $table->string('discount_type', 20)->default('percentage');
            $table->decimal('discount_amount', 15, 2)->default('0.00');
            $table->string('tax_type', 10)->nullable();
            $table->string('tax_name', 100)->nullable();
            $table->decimal('tax_rate', 5, 2)->default('0.00');
            $table->decimal('tax_total', 15, 2)->default('0.00');
            $table->decimal('adjustment', 15, 2)->default('0.00');
            $table->decimal('total', 15, 2)->default('0.00');
            $table->text('notes')->nullable();
            $table->text('terms')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['company_id', 'po_number'], 'accounts_purchase_orders_company_id_po_number_index');
            $table->index(['company_id', 'status'], 'accounts_purchase_orders_company_id_status_index');
            $table->index(['company_id', 'po_date'], 'accounts_purchase_orders_company_id_po_date_index');
            $table->index('vendor_id', 'accounts_purchase_orders_vendor_id_foreign');
            $table->index('created_by', 'accounts_purchase_orders_created_by_foreign');
            $table->index('updated_by', 'accounts_purchase_orders_updated_by_foreign');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accounts_purchase_orders');
    }
};
