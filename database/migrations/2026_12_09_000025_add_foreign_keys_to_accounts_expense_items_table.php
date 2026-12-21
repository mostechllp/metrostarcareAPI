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
        Schema::table('accounts_expense_items', function (Blueprint $table) {
            $table->foreign('expense_id', 'accounts_expense_items_expense_id_foreign')->references('id')->on('accounts_expenses')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('accounts_expense_items', function (Blueprint $table) {
            $table->dropForeign('accounts_expense_items_expense_id_foreign');
        });
    }
};
