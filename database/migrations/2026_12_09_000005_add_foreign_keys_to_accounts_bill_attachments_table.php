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
        Schema::table('accounts_bill_attachments', function (Blueprint $table) {
            $table->foreign('bill_id', 'accounts_bill_attachments_bill_id_foreign')->references('id')->on('accounts_bills')->onDelete('cascade');
            $table->foreign('uploaded_by', 'accounts_bill_attachments_uploaded_by_foreign')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('accounts_bill_attachments', function (Blueprint $table) {
            $table->dropForeign('accounts_bill_attachments_bill_id_foreign');
            $table->dropForeign('accounts_bill_attachments_uploaded_by_foreign');
        });
    }
};
