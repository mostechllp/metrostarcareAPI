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
        Schema::create('accounts_credit_notes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id')->nullable();
            $table->unsignedBigInteger('customer_id')->nullable();
            $table->string('customer_name');
            $table->string('credit_note_number', 50);
            $table->string('reference_number', 100)->nullable();
            $table->string('subject', 500)->nullable();
            $table->date('credit_note_date');
            $table->string('accounts_receivable', 100)->default('Accounts Receivable');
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
            $table->decimal('credits_used', 15, 2)->default('0.00');
            $table->decimal('credits_remaining', 15, 2)->default('0.00');
            $table->string('status', 30)->default('draft');
            $table->text('customer_notes')->nullable();
            $table->text('terms_and_conditions')->nullable();
            $table->string('source', 50)->default('user');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['company_id', 'credit_note_number'], 'acn_company_cn_number_idx');
            $table->index(['company_id', 'status'], 'acn_company_status_idx');
            $table->index(['company_id', 'credit_note_date'], 'acn_company_date_idx');
            $table->index(['company_id', 'total'], 'acn_company_total_idx');
            $table->index(['company_id', 'credits_remaining'], 'acn_company_remaining_idx');
            $table->index('customer_id', 'acn_customer_fk');
            $table->index('salesperson_id', 'acn_salesperson_fk');
            $table->index('created_by', 'acn_created_by_fk');
            $table->index('updated_by', 'acn_updated_by_fk');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accounts_credit_notes');
    }
};
