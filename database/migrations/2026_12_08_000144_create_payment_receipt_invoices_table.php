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
        Schema::create('payment_receipt_invoices', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('payment_receipt_id');
            $table->string('invoice_number', 100);
            $table->date('invoice_date')->nullable();
            $table->decimal('invoice_amount', 15, 2)->default('0.00');
            $table->decimal('amount_due', 15, 2)->default('0.00');
            $table->decimal('applied_amount', 15, 2)->default('0.00');
            $table->timestamps();

            $table->index('payment_receipt_id', 'payment_receipt_invoices_payment_receipt_id_foreign');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_receipt_invoices');
    }
};
