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
        Schema::create('payment_receipts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id')->nullable();
            $table->unsignedBigInteger('customer_id')->nullable();
            $table->string('customer_name')->nullable();
            $table->string('payment_number', 100);
            $table->date('payment_date');
            $table->decimal('amount_received', 15, 2)->default('0.00');
            $table->string('currency', 20)->default('INR');
            $table->decimal('bank_charges', 15, 2)->default('0.00');
            $table->string('payment_mode', 100)->default('Cash');
            $table->string('deposit_to', 150)->default('Petty cash');
            $table->string('reference_number', 150)->nullable();
            $table->boolean('is_tds_deducted')->default(false);
            $table->decimal('tds_amount', 15, 2)->default('0.00');
            $table->decimal('applied_amount', 15, 2)->default('0.00');
            $table->decimal('refunded_amount', 15, 2)->default('0.00');
            $table->decimal('excess_amount', 15, 2)->default('0.00');
            $table->text('internal_notes')->nullable();
            $table->json('attachments')->nullable();
            $table->string('status', 50)->default('received');
            $table->string('source', 50)->default('user');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('company_id', 'payment_receipts_company_id_foreign');
            $table->index('customer_id', 'payment_receipts_customer_id_foreign');
            $table->index('created_by', 'payment_receipts_created_by_foreign');
            $table->index('updated_by', 'payment_receipts_updated_by_foreign');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_receipts');
    }
};
