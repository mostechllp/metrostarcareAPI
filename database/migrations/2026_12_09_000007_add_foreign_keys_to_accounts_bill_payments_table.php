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
        Schema::table('accounts_bill_payments', function (Blueprint $table) {
            $table->foreign('bill_id', 'accounts_bill_payments_bill_id_foreign')->references('id')->on('accounts_bills')->onDelete('cascade');
            $table->foreign('company_id', 'accounts_bill_payments_company_id_foreign')->references('id')->on('companies')->onDelete('set null');
            $table->foreign('created_by', 'accounts_bill_payments_created_by_foreign')->references('id')->on('users')->onDelete('set null');
            $table->foreign('vendor_id', 'accounts_bill_payments_vendor_id_foreign')->references('id')->on('accounts_vendors')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('accounts_bill_payments', function (Blueprint $table) {
            $table->dropForeign('accounts_bill_payments_bill_id_foreign');
            $table->dropForeign('accounts_bill_payments_company_id_foreign');
            $table->dropForeign('accounts_bill_payments_created_by_foreign');
            $table->dropForeign('accounts_bill_payments_vendor_id_foreign');
        });
    }
};
