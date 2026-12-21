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
        Schema::table('accounts_invoice_items', function (Blueprint $table) {
            $table->foreign('invoice_id', 'accounts_invoice_items_invoice_id_foreign')->references('id')->on('accounts_invoices')->onDelete('cascade');
            $table->foreign('item_id', 'accounts_invoice_items_item_id_foreign')->references('id')->on('accounts_items')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('accounts_invoice_items', function (Blueprint $table) {
            $table->dropForeign('accounts_invoice_items_invoice_id_foreign');
            $table->dropForeign('accounts_invoice_items_item_id_foreign');
        });
    }
};
