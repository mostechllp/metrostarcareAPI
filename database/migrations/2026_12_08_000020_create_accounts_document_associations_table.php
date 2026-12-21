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
        Schema::create('accounts_document_associations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('document_id');
            $table->string('associable_type', 150);
            $table->unsignedBigInteger('associable_id');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();

            $table->unique(['document_id', 'associable_type', 'associable_id'], 'accounts_doc_assoc_unique');
            $table->index(['associable_type', 'associable_id'], 'accounts_doc_assoc_morph_idx');
            $table->index('created_by', 'accounts_document_associations_created_by_foreign');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accounts_document_associations');
    }
};
