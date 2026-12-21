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
        Schema::table('accounts_vendor_credit_bills', function (Blueprint $table) {
            $table->foreign('bill_id', 'avcb_bill_id_foreign')->references('id')->on('accounts_bills')->onDelete('set null');
            $table->foreign('company_id', 'avcb_company_id_foreign')->references('id')->on('companies')->onDelete('set null');
            $table->foreign('created_by', 'avcb_created_by_foreign')->references('id')->on('users')->onDelete('set null');
            $table->foreign('vendor_credit_id', 'avcb_vendor_credit_id_foreign')->references('id')->on('accounts_vendor_credits')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('accounts_vendor_credit_bills', function (Blueprint $table) {
            $table->dropForeign('avcb_bill_id_foreign');
            $table->dropForeign('avcb_company_id_foreign');
            $table->dropForeign('avcb_created_by_foreign');
            $table->dropForeign('avcb_vendor_credit_id_foreign');
        });
    }
};
