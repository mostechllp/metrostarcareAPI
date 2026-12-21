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
        Schema::create('accounts_recurring_invoices', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id')->nullable();
            $table->unsignedBigInteger('customer_id')->nullable();
            $table->string('customer_name');
            $table->string('customer_email')->nullable();
            $table->string('profile_name');
            $table->string('order_number', 100)->nullable();
            $table->text('subject')->nullable();
            $table->string('repeat_every', 30)->default('Week');
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->boolean('never_expires')->default(true);
            $table->date('next_invoice_date')->nullable();
            $table->timestamp('last_generated_at')->nullable();
            $table->string('payment_terms', 100)->default('Due on Receipt');
            $table->string('accounts_receivable', 150)->default('Accounts Receivable');
            $table->unsignedBigInteger('salesperson_id')->nullable();
            $table->string('salesperson')->nullable();
            $table->string('status', 50)->default('Active');
            $table->string('currency', 20)->default('INR');
            $table->decimal('subtotal', 15, 2)->default('0.00');
            $table->decimal('discount', 15, 2)->default('0.00');
            $table->string('discount_type', 20)->default('percentage');
            $table->decimal('discount_amount', 15, 2)->default('0.00');
            $table->decimal('tax_total', 15, 2)->default('0.00');
            $table->decimal('adjustment', 15, 2)->default('0.00');
            $table->decimal('total', 15, 2)->default('0.00');
            $table->text('notes')->nullable();
            $table->text('terms')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['company_id', 'status'], 'accounts_recurring_invoices_company_id_status_index');
            $table->index(['company_id', 'next_invoice_date'], 'accounts_recurring_invoices_company_id_next_invoice_date_index');
            $table->index('customer_id', 'accounts_recurring_invoices_customer_id_foreign');
            $table->index('salesperson_id', 'accounts_recurring_invoices_salesperson_id_foreign');
            $table->index('created_by', 'accounts_recurring_invoices_created_by_foreign');
            $table->index('updated_by', 'accounts_recurring_invoices_updated_by_foreign');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accounts_recurring_invoices');
    }
};
