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
        Schema::create('quotations', function (Blueprint $table) {
            $table->id();
            $table->string('quotation_number', 50)->nullable();
            $table->unsignedBigInteger('customer_id')->nullable();
            $table->string('contact_person')->nullable();
            $table->string('contact_email')->nullable();
            $table->string('contact_phone', 50)->nullable();
            $table->text('billing_address')->nullable();
            $table->unsignedBigInteger('lead_id')->nullable();
            $table->unsignedBigInteger('opportunity_id')->nullable();
            $table->date('quotation_date')->nullable();
            $table->date('valid_until')->nullable();
            $table->string('currency', 10)->default('INR');
            $table->string('payment_terms', 100)->nullable();
            $table->string('delivery_timeline')->nullable();
            $table->decimal('subtotal', 15, 2)->default('0.00');
            $table->decimal('discount_total', 15, 2)->default('0.00');
            $table->decimal('tax_total', 15, 2)->default('0.00');
            $table->decimal('additional_charges', 15, 2)->default('0.00');
            $table->decimal('grand_total', 15, 2)->default('0.00');
            $table->text('notes')->nullable();
            $table->text('terms_and_conditions')->nullable();
            $table->string('status', 50)->default('draft');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique('quotation_number', 'quotation_number');
            $table->index('customer_id', 'quotations_customer_id_foreign');
            $table->index('lead_id', 'quotations_lead_id_foreign');
            $table->index('created_by', 'quotations_created_by_foreign');
            $table->index('updated_by', 'quotations_updated_by_foreign');
            $table->index('deleted_by', 'quotations_deleted_by_foreign');
            $table->index('opportunity_id', 'quotations_opportunity_id_foreign');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quotations');
    }
};
