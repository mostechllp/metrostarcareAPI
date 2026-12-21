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
        Schema::table('accounts_vendor_credit_items', function (Blueprint $table) {
            $table->foreign('item_id', 'avci_item_id_foreign')->references('id')->on('accounts_items')->onDelete('set null');
            $table->foreign('vendor_credit_id', 'avci_vendor_credit_id_foreign')->references('id')->on('accounts_vendor_credits')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('accounts_vendor_credit_items', function (Blueprint $table) {
            $table->dropForeign('avci_item_id_foreign');
            $table->dropForeign('avci_vendor_credit_id_foreign');
        });
    }
};
