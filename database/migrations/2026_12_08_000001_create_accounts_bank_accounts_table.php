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
        Schema::create('accounts_bank_accounts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id')->nullable();
            $table->string('account_type', 30)->default('bank');
            $table->string('account_name');
            $table->string('account_code', 100)->nullable();
            $table->string('currency', 20)->default('INR');
            $table->string('account_number', 100)->nullable();
            $table->string('bank_name')->nullable();
            $table->string('ifsc', 20)->nullable();
            $table->string('description', 500)->nullable();
            $table->boolean('is_primary')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['company_id', 'account_type'], 'accounts_bank_accounts_company_type_idx');
            $table->index(['company_id', 'is_primary'], 'accounts_bank_accounts_company_primary_idx');
            $table->index('created_by', 'accounts_bank_accounts_created_by_foreign');
            $table->index('updated_by', 'accounts_bank_accounts_updated_by_foreign');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accounts_bank_accounts');
    }
};
