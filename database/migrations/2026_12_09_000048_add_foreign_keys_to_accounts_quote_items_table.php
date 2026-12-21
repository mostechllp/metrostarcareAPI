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
        Schema::table('accounts_quote_items', function (Blueprint $table) {
            $table->foreign('item_id', 'accounts_quote_items_item_id_foreign')->references('id')->on('accounts_items')->onDelete('set null');
            $table->foreign('quote_id', 'accounts_quote_items_quote_id_foreign')->references('id')->on('accounts_quotes')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('accounts_quote_items', function (Blueprint $table) {
            $table->dropForeign('accounts_quote_items_item_id_foreign');
            $table->dropForeign('accounts_quote_items_quote_id_foreign');
        });
    }
};
