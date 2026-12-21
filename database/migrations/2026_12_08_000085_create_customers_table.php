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
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('customer_id', 50)->nullable();
            $table->string('customer_type', 50)->default('Company');
            $table->string('company_name');
            $table->string('industry')->nullable();
            $table->string('company_registration_no', 100)->nullable();
            $table->string('tax_gst_no', 100)->nullable();
            $table->string('website')->nullable();
            $table->string('customer_status', 50)->default('Active');
            $table->date('customer_since')->nullable();
            $table->unsignedBigInteger('account_manager_id')->nullable();
            $table->text('billing_address')->nullable();
            $table->text('shipping_address')->nullable();
            $table->string('city', 100)->nullable();
            $table->string('state', 100)->nullable();
            $table->string('country', 100)->nullable()->default('India');
            $table->string('postal_code', 20)->nullable();
            $table->string('contact_person_name');
            $table->string('contact_designation')->nullable();
            $table->string('contact_email')->nullable();
            $table->string('contact_phone', 50)->nullable();
            $table->string('contact_alternate_phone', 50)->nullable();
            $table->string('preferred_communication', 50)->default('Email');
            $table->string('customer_category', 100)->default('Customer');
            $table->string('customer_source', 100)->nullable();
            $table->string('payment_terms', 100)->default('Net 30');
            $table->decimal('credit_limit', 15, 2)->default('0.00');
            $table->text('notes')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique('customer_id', 'customer_id');
            $table->index('account_manager_id', 'customers_account_manager_id_foreign');
            $table->index('created_by', 'customers_created_by_foreign');
            $table->index('updated_by', 'customers_updated_by_foreign');
            $table->index('deleted_by', 'customers_deleted_by_foreign');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
