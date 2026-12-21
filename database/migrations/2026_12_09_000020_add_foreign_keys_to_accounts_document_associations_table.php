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
        Schema::table('accounts_document_associations', function (Blueprint $table) {
            $table->foreign('created_by', 'accounts_document_associations_created_by_foreign')->references('id')->on('users')->onDelete('set null');
            $table->foreign('document_id', 'accounts_document_associations_document_id_foreign')->references('id')->on('accounts_documents')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('accounts_document_associations', function (Blueprint $table) {
            $table->dropForeign('accounts_document_associations_created_by_foreign');
            $table->dropForeign('accounts_document_associations_document_id_foreign');
        });
    }
};
