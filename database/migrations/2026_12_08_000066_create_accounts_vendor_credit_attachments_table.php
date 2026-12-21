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
        Schema::create('accounts_vendor_credit_attachments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('vendor_credit_id');
            $table->string('file_name');
            $table->string('file_path', 500);
            $table->string('mime_type', 150)->nullable();
            $table->unsignedBigInteger('file_size')->default(0);
            $table->unsignedBigInteger('uploaded_by')->nullable();
            $table->timestamps();

            $table->index('vendor_credit_id', 'avca_vendor_credit_id_foreign');
            $table->index('uploaded_by', 'avca_uploaded_by_foreign');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accounts_vendor_credit_attachments');
    }
};
