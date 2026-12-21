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
        Schema::create('accounts_documents', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id')->nullable();
            $table->string('inbox_type', 30)->default('files');
            $table->unsignedBigInteger('folder_id')->nullable();
            $table->string('file_name');
            $table->string('file_path', 500);
            $table->string('file_extension', 20)->nullable();
            $table->string('file_category', 30)->default('other');
            $table->string('mime_type', 150)->nullable();
            $table->unsignedBigInteger('file_size')->default(0);
            $table->string('source', 30)->default('upload');
            $table->unsignedBigInteger('bank_account_id')->nullable();
            $table->unsignedBigInteger('uploaded_by')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['company_id', 'inbox_type'], 'accounts_documents_company_inbox_idx');
            $table->index(['company_id', 'folder_id'], 'accounts_documents_company_folder_idx');
            $table->index(['company_id', 'file_category'], 'accounts_documents_company_category_idx');
            $table->index('folder_id', 'accounts_documents_folder_id_foreign');
            $table->index('bank_account_id', 'accounts_documents_bank_account_id_foreign');
            $table->index('uploaded_by', 'accounts_documents_uploaded_by_foreign');
            $table->index('created_by', 'accounts_documents_created_by_foreign');
            $table->index('updated_by', 'accounts_documents_updated_by_foreign');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accounts_documents');
    }
};
