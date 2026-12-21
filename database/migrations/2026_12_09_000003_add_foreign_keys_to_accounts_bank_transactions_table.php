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
        Schema::table('accounts_bank_transactions', function (Blueprint $table) {
            $table->foreign('bank_account_id', 'accounts_bank_transactions_bank_account_id_foreign')->references('id')->on('accounts_bank_accounts')->onDelete('cascade');
            $table->foreign('company_id', 'accounts_bank_transactions_company_id_foreign')->references('id')->on('companies')->onDelete('set null');
            $table->foreign('created_by', 'accounts_bank_transactions_created_by_foreign')->references('id')->on('users')->onDelete('set null');
            $table->foreign('document_id', 'accounts_bank_transactions_document_id_foreign')->references('id')->on('accounts_documents')->onDelete('set null');
            $table->foreign('updated_by', 'accounts_bank_transactions_updated_by_foreign')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('accounts_bank_transactions', function (Blueprint $table) {
            $table->dropForeign('accounts_bank_transactions_bank_account_id_foreign');
            $table->dropForeign('accounts_bank_transactions_company_id_foreign');
            $table->dropForeign('accounts_bank_transactions_created_by_foreign');
            $table->dropForeign('accounts_bank_transactions_document_id_foreign');
            $table->dropForeign('accounts_bank_transactions_updated_by_foreign');
        });
    }
};
