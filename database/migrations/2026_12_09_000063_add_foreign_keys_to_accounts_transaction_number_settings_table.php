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
        Schema::table('accounts_transaction_number_settings', function (Blueprint $table) {
            $table->foreign('company_id', 'accounts_transaction_number_settings_company_id_foreign')->references('id')->on('companies')->onDelete('set null');
            $table->foreign('updated_by', 'accounts_transaction_number_settings_updated_by_foreign')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('accounts_transaction_number_settings', function (Blueprint $table) {
            $table->dropForeign('accounts_transaction_number_settings_company_id_foreign');
            $table->dropForeign('accounts_transaction_number_settings_updated_by_foreign');
        });
    }
};
