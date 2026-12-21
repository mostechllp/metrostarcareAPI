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
        Schema::create('accounts_sales_orders', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id')->nullable();
            $table->unsignedBigInteger('customer_id')->nullable();
            $table->string('customer_name');
            $table->unsignedBigInteger('quote_id')->nullable();
            $table->string('sales_order_number', 50);
            $table->string('reference_number', 100)->nullable();
            $table->date('order_date');
            $table->date('shipment_date')->nullable();
            $table->string('payment_terms', 100)->default('Due on receipt');
            $table->string('delivery_method', 150)->nullable();
            $table->unsignedBigInteger('salesperson_id')->nullable();
            $table->string('salesperson_name')->nullable();
            $table->string('currency', 20)->default('INR');
            $table->decimal('subtotal', 15, 2)->default('0.00');
            $table->string('discount_type', 20)->default('percent');
            $table->decimal('discount_value', 15, 2)->default('0.00');
            $table->decimal('discount_amount', 15, 2)->default('0.00');
            $table->decimal('gst_total', 15, 2)->default('0.00');
            $table->decimal('adjustment', 15, 2)->default('0.00');
            $table->decimal('total', 15, 2)->default('0.00');
            $table->string('status', 30)->default('draft');
            $table->text('customer_notes')->nullable();
            $table->text('terms_and_conditions')->nullable();
            $table->string('source', 50)->default('user');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['company_id', 'sales_order_number'], 'aso_company_so_number_unique');
            $table->index(['company_id', 'status'], 'aso_company_status_idx');
            $table->index(['company_id', 'order_date'], 'aso_company_order_date_idx');
            $table->index(['company_id', 'shipment_date'], 'aso_company_shipment_date_idx');
            $table->index(['company_id', 'total'], 'aso_company_total_idx');
            $table->index('customer_id', 'accounts_sales_orders_customer_id_foreign');
            $table->index('quote_id', 'accounts_sales_orders_quote_id_foreign');
            $table->index('salesperson_id', 'accounts_sales_orders_salesperson_id_foreign');
            $table->index('created_by', 'accounts_sales_orders_created_by_foreign');
            $table->index('updated_by', 'accounts_sales_orders_updated_by_foreign');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accounts_sales_orders');
    }
};
