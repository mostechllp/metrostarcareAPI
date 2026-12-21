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
        Schema::create('accounts_quotes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id')->nullable();
            $table->unsignedBigInteger('customer_id')->nullable();
            $table->string('customer_name');
            $table->string('quote_number', 50);
            $table->string('reference_number', 100)->nullable();
            $table->date('quote_date');
            $table->date('expiry_date')->nullable();
            $table->string('currency', 20)->default('INR');
            $table->decimal('subtotal', 15, 2)->default('0.00');
            $table->string('discount_type', 20)->default('fixed');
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

            $table->unique(['company_id', 'quote_number'], 'aq_company_quote_number_unique');
            $table->index(['company_id', 'status'], 'aq_company_status_idx');
            $table->index(['company_id', 'quote_date'], 'aq_company_date_idx');
            $table->index(['company_id', 'total'], 'aq_company_total_idx');
            $table->index('customer_id', 'accounts_quotes_customer_id_foreign');
            $table->index('created_by', 'accounts_quotes_created_by_foreign');
            $table->index('updated_by', 'accounts_quotes_updated_by_foreign');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accounts_quotes');
    }
};
