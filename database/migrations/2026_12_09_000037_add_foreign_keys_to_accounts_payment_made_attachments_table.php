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
        Schema::table('accounts_payment_made_attachments', function (Blueprint $table) {
            $table->foreign('payment_made_id', 'accounts_payment_made_attachments_payment_made_id_foreign')->references('id')->on('accounts_payments_made')->onDelete('cascade');
            $table->foreign('uploaded_by', 'accounts_payment_made_attachments_uploaded_by_foreign')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('accounts_payment_made_attachments', function (Blueprint $table) {
            $table->dropForeign('accounts_payment_made_attachments_payment_made_id_foreign');
            $table->dropForeign('accounts_payment_made_attachments_uploaded_by_foreign');
        });
    }
};
