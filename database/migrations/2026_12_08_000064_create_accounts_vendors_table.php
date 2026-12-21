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
        Schema::create('accounts_vendors', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id')->nullable();
            $table->string('salutation', 20)->nullable();
            $table->string('first_name', 100)->nullable();
            $table->string('last_name', 100)->nullable();
            $table->string('name');
            $table->string('company_name')->nullable();
            $table->string('display_name')->nullable();
            $table->string('email')->nullable();
            $table->string('country', 100)->default('India');
            $table->string('work_phone', 50)->nullable();
            $table->string('phone', 50)->nullable();
            $table->string('mobile', 50)->nullable();
            $table->string('vendor_language', 50)->default('English');
            $table->string('gstin_pan', 50)->nullable();
            $table->string('currency', 20)->default('INR');
            $table->decimal('opening_balance', 15, 2)->default('0.00');
            $table->string('payment_terms', 100)->default('Due on receipt');
            $table->string('status', 20)->default('active');
            $table->text('remarks')->nullable();
            $table->string('source', 50)->default('user');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('company_id', 'accounts_vendors_company_id_foreign');
            $table->index('created_by', 'accounts_vendors_created_by_foreign');
            $table->index('updated_by', 'accounts_vendors_updated_by_foreign');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accounts_vendors');
    }
};
