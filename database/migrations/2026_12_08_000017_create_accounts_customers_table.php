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
        Schema::create('accounts_customers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id')->nullable();
            $table->string('customer_type', 50)->default('Business');
            $table->string('salutation', 20)->nullable();
            $table->string('first_name', 100)->nullable();
            $table->string('last_name', 100)->nullable();
            $table->string('company_name')->nullable();
            $table->string('display_name');
            $table->string('email')->nullable();
            $table->string('country', 100)->default('India');
            $table->string('work_phone', 50)->nullable();
            $table->string('mobile', 50)->nullable();
            $table->string('gstin_pan', 50)->nullable();
            $table->string('pan', 50)->nullable();
            $table->json('currencies')->nullable();
            $table->string('base_currency', 20)->default('INR');
            $table->json('exchange_rates')->nullable();
            $table->decimal('opening_balance', 15, 2)->default('0.00');
            $table->decimal('unused_credits', 15, 2)->default('0.00');
            $table->string('payment_terms', 100)->default('Due on receipt');
            $table->string('receivable_account', 100)->default('Accounts Receivable');
            $table->boolean('portal_access')->default(false);
            $table->string('billing_attention')->nullable();
            $table->string('billing_country', 100)->nullable();
            $table->string('billing_street1')->nullable();
            $table->string('billing_street2')->nullable();
            $table->string('billing_city', 100)->nullable();
            $table->string('billing_state', 100)->nullable();
            $table->string('billing_pin_code', 30)->nullable();
            $table->string('billing_phone', 50)->nullable();
            $table->string('billing_fax', 50)->nullable();
            $table->string('shipping_attention')->nullable();
            $table->string('shipping_country', 100)->nullable();
            $table->string('shipping_street1')->nullable();
            $table->string('shipping_street2')->nullable();
            $table->string('shipping_city', 100)->nullable();
            $table->string('shipping_state', 100)->nullable();
            $table->string('shipping_pin_code', 30)->nullable();
            $table->string('shipping_phone', 50)->nullable();
            $table->string('shipping_fax', 50)->nullable();
            $table->json('contact_persons')->nullable();
            $table->text('remarks')->nullable();
            $table->string('source', 50)->default('user');
            $table->string('status', 20)->default('active');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('company_id', 'accounts_customers_company_id_foreign');
            $table->index('created_by', 'accounts_customers_created_by_foreign');
            $table->index('updated_by', 'accounts_customers_updated_by_foreign');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accounts_customers');
    }
};
