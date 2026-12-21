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
        Schema::table('accounts_quotes', function (Blueprint $table) {
            $table->foreign('company_id', 'accounts_quotes_company_id_foreign')->references('id')->on('companies')->onDelete('set null');
            $table->foreign('created_by', 'accounts_quotes_created_by_foreign')->references('id')->on('users')->onDelete('set null');
            $table->foreign('customer_id', 'accounts_quotes_customer_id_foreign')->references('id')->on('accounts_customers')->onDelete('set null');
            $table->foreign('updated_by', 'accounts_quotes_updated_by_foreign')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('accounts_quotes', function (Blueprint $table) {
            $table->dropForeign('accounts_quotes_company_id_foreign');
            $table->dropForeign('accounts_quotes_created_by_foreign');
            $table->dropForeign('accounts_quotes_customer_id_foreign');
            $table->dropForeign('accounts_quotes_updated_by_foreign');
        });
    }
};
