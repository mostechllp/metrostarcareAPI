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
        Schema::create('accounts_payment_made_bills', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('payment_made_id');
            $table->unsignedBigInteger('bill_id')->nullable();
            $table->string('bill_number', 100);
            $table->string('po_number', 100)->nullable();
            $table->date('bill_date')->nullable();
            $table->decimal('bill_amount', 15, 2)->default('0.00');
            $table->decimal('amount_due', 15, 2)->default('0.00');
            $table->date('payment_made_on')->nullable();
            $table->decimal('applied_amount', 15, 2)->default('0.00');
            $table->timestamps();

            $table->index(['payment_made_id', 'bill_id'], 'accounts_payment_made_bills_payment_made_id_bill_id_index');
            $table->index('bill_id', 'accounts_payment_made_bills_bill_id_foreign');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accounts_payment_made_bills');
    }
};
