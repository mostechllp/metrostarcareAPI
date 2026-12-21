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
        Schema::table('accounts_bank_account_users', function (Blueprint $table) {
            $table->foreign('bank_account_id', 'accounts_bank_account_users_bank_account_id_foreign')->references('id')->on('accounts_bank_accounts')->onDelete('cascade');
            $table->foreign('user_id', 'accounts_bank_account_users_user_id_foreign')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('accounts_bank_account_users', function (Blueprint $table) {
            $table->dropForeign('accounts_bank_account_users_bank_account_id_foreign');
            $table->dropForeign('accounts_bank_account_users_user_id_foreign');
        });
    }
};
