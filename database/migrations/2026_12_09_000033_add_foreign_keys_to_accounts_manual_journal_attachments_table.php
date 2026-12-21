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
        Schema::table('accounts_manual_journal_attachments', function (Blueprint $table) {
            $table->foreign('journal_id', 'amja_journal_fk')->references('id')->on('accounts_manual_journals')->onDelete('cascade');
            $table->foreign('uploaded_by', 'amja_uploaded_by_fk')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('accounts_manual_journal_attachments', function (Blueprint $table) {
            $table->dropForeign('amja_journal_fk');
            $table->dropForeign('amja_uploaded_by_fk');
        });
    }
};
