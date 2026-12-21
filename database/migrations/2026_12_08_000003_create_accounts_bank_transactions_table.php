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
        Schema::create('accounts_bank_transactions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id')->nullable();
            $table->unsignedBigInteger('bank_account_id');
            $table->unsignedBigInteger('document_id')->nullable();
            $table->date('transaction_date');
            $table->string('description', 500)->nullable();
            $table->string('reference_number', 100)->nullable();
            $table->string('transaction_type', 20)->default('debit');
            $table->decimal('amount', 15, 2);
            $table->decimal('running_balance', 15, 2)->nullable();
            $table->string('currency', 20)->default('INR');
            $table->string('status', 30)->default('uncategorized');
            $table->string('matched_type', 150)->nullable();
            $table->unsignedBigInteger('matched_id')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['company_id', 'bank_account_id', 'transaction_date'], 'accounts_bank_txn_lookup_idx');
            $table->index('document_id', 'accounts_bank_transactions_document_id_index');
            $table->index('bank_account_id', 'accounts_bank_transactions_bank_account_id_foreign');
            $table->index('created_by', 'accounts_bank_transactions_created_by_foreign');
            $table->index('updated_by', 'accounts_bank_transactions_updated_by_foreign');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accounts_bank_transactions');
    }
};
