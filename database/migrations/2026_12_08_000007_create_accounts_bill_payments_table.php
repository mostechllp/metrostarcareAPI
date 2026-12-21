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
        Schema::create('accounts_bill_payments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id')->nullable();
            $table->unsignedBigInteger('bill_id');
            $table->unsignedBigInteger('vendor_id')->nullable();
            $table->string('payment_number', 100)->nullable();
            $table->date('payment_date');
            $table->decimal('amount', 15, 2);
            $table->string('payment_mode', 100)->default('Bank Transfer');
            $table->string('reference_number', 150)->nullable();
            $table->string('paid_through', 150)->nullable();
            $table->text('notes')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();

            $table->index(['bill_id', 'payment_date'], 'accounts_bill_payments_bill_id_payment_date_index');
            $table->index('company_id', 'accounts_bill_payments_company_id_foreign');
            $table->index('vendor_id', 'accounts_bill_payments_vendor_id_foreign');
            $table->index('created_by', 'accounts_bill_payments_created_by_foreign');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accounts_bill_payments');
    }
};
