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
        Schema::table('accounts_documents', function (Blueprint $table) {
            $table->foreign('bank_account_id', 'accounts_documents_bank_account_id_foreign')->references('id')->on('accounts_bank_accounts')->onDelete('set null');
            $table->foreign('company_id', 'accounts_documents_company_id_foreign')->references('id')->on('companies')->onDelete('set null');
            $table->foreign('created_by', 'accounts_documents_created_by_foreign')->references('id')->on('users')->onDelete('set null');
            $table->foreign('folder_id', 'accounts_documents_folder_id_foreign')->references('id')->on('accounts_document_folders')->onDelete('set null');
            $table->foreign('updated_by', 'accounts_documents_updated_by_foreign')->references('id')->on('users')->onDelete('set null');
            $table->foreign('uploaded_by', 'accounts_documents_uploaded_by_foreign')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('accounts_documents', function (Blueprint $table) {
            $table->dropForeign('accounts_documents_bank_account_id_foreign');
            $table->dropForeign('accounts_documents_company_id_foreign');
            $table->dropForeign('accounts_documents_created_by_foreign');
            $table->dropForeign('accounts_documents_folder_id_foreign');
            $table->dropForeign('accounts_documents_updated_by_foreign');
            $table->dropForeign('accounts_documents_uploaded_by_foreign');
        });
    }
};
