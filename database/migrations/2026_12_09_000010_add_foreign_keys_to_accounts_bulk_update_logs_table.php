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
        Schema::table('accounts_bulk_update_logs', function (Blueprint $table) {
            $table->foreign('company_id', 'abul_company_fk')->references('id')->on('companies')->onDelete('set null');
            $table->foreign('destination_account_id', 'abul_destination_account_fk')->references('id')->on('accounts_chart_of_accounts')->onDelete('set null');
            $table->foreign('performed_by', 'abul_performed_by_fk')->references('id')->on('users')->onDelete('set null');
            $table->foreign('source_account_id', 'abul_source_account_fk')->references('id')->on('accounts_chart_of_accounts')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('accounts_bulk_update_logs', function (Blueprint $table) {
            $table->dropForeign('abul_company_fk');
            $table->dropForeign('abul_destination_account_fk');
            $table->dropForeign('abul_performed_by_fk');
            $table->dropForeign('abul_source_account_fk');
        });
    }
};
