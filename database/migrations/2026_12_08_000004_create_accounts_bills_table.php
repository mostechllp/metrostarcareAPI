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
        Schema::create('accounts_bills', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id')->nullable();
            $table->unsignedBigInteger('vendor_id')->nullable();
            $table->unsignedBigInteger('recurring_bill_id')->nullable();
            $table->string('vendor_name');
            $table->string('vendor_email')->nullable();
            $table->string('bill_number', 100);
            $table->string('order_number', 100)->nullable();
            $table->string('subject', 250)->nullable();
            $table->date('bill_date');
            $table->date('due_date')->nullable();
            $table->string('payment_terms', 100)->default('Due on Receipt');
            $table->string('accounts_payable', 150)->default('Accounts Payable');
            $table->string('status', 50)->default('Draft');
            $table->string('currency', 20)->default('INR');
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
            $table->decimal('amount_paid', 15, 2)->default('0.00');
            $table->decimal('balance_due', 15, 2)->default('0.00');
            $table->text('notes')->nullable();
            $table->text('terms')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['company_id', 'bill_number'], 'accounts_bills_company_id_bill_number_unique');
            $table->index(['company_id', 'status'], 'accounts_bills_company_id_status_index');
            $table->index(['company_id', 'bill_date'], 'accounts_bills_company_id_bill_date_index');
            $table->index('vendor_id', 'accounts_bills_vendor_id_foreign');
            $table->index('created_by', 'accounts_bills_created_by_foreign');
            $table->index('updated_by', 'accounts_bills_updated_by_foreign');
            $table->index('recurring_bill_id', 'accounts_bills_recurring_bill_id_foreign');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accounts_bills');
    }
};
