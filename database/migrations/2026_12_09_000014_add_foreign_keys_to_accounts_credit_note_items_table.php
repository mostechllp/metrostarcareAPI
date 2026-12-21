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
        Schema::table('accounts_credit_note_items', function (Blueprint $table) {
            $table->foreign('credit_note_id', 'acni_credit_note_fk')->references('id')->on('accounts_credit_notes')->onDelete('cascade');
            $table->foreign('item_id', 'acni_item_fk')->references('id')->on('accounts_items')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('accounts_credit_note_items', function (Blueprint $table) {
            $table->dropForeign('acni_credit_note_fk');
            $table->dropForeign('acni_item_fk');
        });
    }
};
