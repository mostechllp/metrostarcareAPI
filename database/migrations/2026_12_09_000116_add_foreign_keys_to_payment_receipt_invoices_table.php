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
        Schema::table('payment_receipt_invoices', function (Blueprint $table) {
            $table->foreign('payment_receipt_id', 'payment_receipt_invoices_payment_receipt_id_foreign')->references('id')->on('payment_receipts')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payment_receipt_invoices', function (Blueprint $table) {
            $table->dropForeign('payment_receipt_invoices_payment_receipt_id_foreign');
        });
    }
};
