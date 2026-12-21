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
        Schema::table('accounts_vendor_credit_attachments', function (Blueprint $table) {
            $table->foreign('uploaded_by', 'avca_uploaded_by_foreign')->references('id')->on('users')->onDelete('set null');
            $table->foreign('vendor_credit_id', 'avca_vendor_credit_id_foreign')->references('id')->on('accounts_vendor_credits')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('accounts_vendor_credit_attachments', function (Blueprint $table) {
            $table->dropForeign('avca_uploaded_by_foreign');
            $table->dropForeign('avca_vendor_credit_id_foreign');
        });
    }
};
