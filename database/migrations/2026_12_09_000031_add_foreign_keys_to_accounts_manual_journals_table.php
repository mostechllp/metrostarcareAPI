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
        Schema::table('accounts_manual_journals', function (Blueprint $table) {
            $table->foreign('company_id', 'amj_company_fk')->references('id')->on('companies')->onDelete('set null');
            $table->foreign('created_by', 'amj_created_by_fk')->references('id')->on('users')->onDelete('set null');
            $table->foreign('reverse_journal_id', 'amj_reverse_journal_fk')->references('id')->on('accounts_manual_journals')->onDelete('set null');
            $table->foreign('reversed_from_id', 'amj_reversed_from_fk')->references('id')->on('accounts_manual_journals')->onDelete('set null');
            $table->foreign('updated_by', 'amj_updated_by_fk')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('accounts_manual_journals', function (Blueprint $table) {
            $table->dropForeign('amj_company_fk');
            $table->dropForeign('amj_created_by_fk');
            $table->dropForeign('amj_reverse_journal_fk');
            $table->dropForeign('amj_reversed_from_fk');
            $table->dropForeign('amj_updated_by_fk');
        });
    }
};
