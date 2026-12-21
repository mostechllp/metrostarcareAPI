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
        Schema::table('accounts_invoice_payments', function (Blueprint $table) {
            $table->foreign('company_id', 'aip_company_fk')->references('id')->on('companies')->onDelete('set null');
            $table->foreign('created_by', 'aip_created_by_fk')->references('id')->on('users')->onDelete('set null');
            $table->foreign('customer_id', 'aip_customer_fk')->references('id')->on('accounts_customers')->onDelete('set null');
            $table->foreign('invoice_id', 'aip_invoice_fk')->references('id')->on('accounts_invoices')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('accounts_invoice_payments', function (Blueprint $table) {
            $table->dropForeign('aip_company_fk');
            $table->dropForeign('aip_created_by_fk');
            $table->dropForeign('aip_customer_fk');
            $table->dropForeign('aip_invoice_fk');
        });
    }
};
