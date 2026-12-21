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
        Schema::table('accounts_budget_lines', function (Blueprint $table) {
            $table->foreign('account_id', 'abl_account_fk')->references('id')->on('accounts_chart_of_accounts')->onDelete('set null');
            $table->foreign('budget_id', 'abl_budget_fk')->references('id')->on('accounts_budgets')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('accounts_budget_lines', function (Blueprint $table) {
            $table->dropForeign('abl_account_fk');
            $table->dropForeign('abl_budget_fk');
        });
    }
};
