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
        Schema::table('payment_receipts', function (Blueprint $table) {
            $table->foreign('company_id', 'payment_receipts_company_id_foreign')->references('id')->on('companies')->onDelete('set null');
            $table->foreign('created_by', 'payment_receipts_created_by_foreign')->references('id')->on('users')->onDelete('set null');
            $table->foreign('customer_id', 'payment_receipts_customer_id_foreign')->references('id')->on('accounts_customers')->onDelete('set null');
            $table->foreign('updated_by', 'payment_receipts_updated_by_foreign')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payment_receipts', function (Blueprint $table) {
            $table->dropForeign('payment_receipts_company_id_foreign');
            $table->dropForeign('payment_receipts_created_by_foreign');
            $table->dropForeign('payment_receipts_customer_id_foreign');
            $table->dropForeign('payment_receipts_updated_by_foreign');
        });
    }
};
