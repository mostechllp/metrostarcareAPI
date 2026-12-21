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
        Schema::table('accounts_manual_journal_lines', function (Blueprint $table) {
            $table->foreign('account_id', 'amjl_account_fk')->references('id')->on('accounts_chart_of_accounts')->onDelete('set null');
            $table->foreign('journal_id', 'amjl_journal_fk')->references('id')->on('accounts_manual_journals')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('accounts_manual_journal_lines', function (Blueprint $table) {
            $table->dropForeign('amjl_account_fk');
            $table->dropForeign('amjl_journal_fk');
        });
    }
};
