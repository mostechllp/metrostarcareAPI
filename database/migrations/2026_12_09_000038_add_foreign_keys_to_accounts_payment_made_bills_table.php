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
        Schema::table('accounts_payment_made_bills', function (Blueprint $table) {
            $table->foreign('bill_id', 'accounts_payment_made_bills_bill_id_foreign')->references('id')->on('accounts_bills')->onDelete('set null');
            $table->foreign('payment_made_id', 'accounts_payment_made_bills_payment_made_id_foreign')->references('id')->on('accounts_payments_made')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('accounts_payment_made_bills', function (Blueprint $table) {
            $table->dropForeign('accounts_payment_made_bills_bill_id_foreign');
            $table->dropForeign('accounts_payment_made_bills_payment_made_id_foreign');
        });
    }
};
