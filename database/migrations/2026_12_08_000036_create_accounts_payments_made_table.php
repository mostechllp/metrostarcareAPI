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
        Schema::create('accounts_payments_made', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id')->nullable();
            $table->unsignedBigInteger('vendor_id')->nullable();
            $table->string('vendor_name');
            $table->string('vendor_email')->nullable();
            $table->string('payment_type', 30)->default('bill_payment');
            $table->string('payment_number', 100);
            $table->date('payment_date');
            $table->string('reference_number', 150)->nullable();
            $table->string('currency', 20)->default('INR');
            $table->decimal('amount_paid', 15, 2)->default('0.00');
            $table->string('payment_mode', 100)->default('Cash');
            $table->string('paid_through', 150)->default('Petty cash');
            $table->string('tds_tax_name', 100)->nullable();
            $table->decimal('tds_rate', 5, 2)->default('0.00');
            $table->decimal('tds_amount', 15, 2)->default('0.00');
            $table->string('deposit_to', 150)->nullable();
            $table->decimal('applied_amount', 15, 2)->default('0.00');
            $table->decimal('refunded_amount', 15, 2)->default('0.00');
            $table->decimal('excess_amount', 15, 2)->default('0.00');
            $table->text('internal_notes')->nullable();
            $table->string('status', 30)->default('Draft');
            $table->string('source', 30)->default('user');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['company_id', 'payment_date'], 'accounts_payments_made_company_id_payment_date_index');
            $table->index(['company_id', 'status'], 'accounts_payments_made_company_id_status_index');
            $table->index(['company_id', 'payment_number'], 'accounts_payments_made_company_id_payment_number_index');
            $table->index('vendor_id', 'accounts_payments_made_vendor_id_foreign');
            $table->index('created_by', 'accounts_payments_made_created_by_foreign');
            $table->index('updated_by', 'accounts_payments_made_updated_by_foreign');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accounts_payments_made');
    }
};
