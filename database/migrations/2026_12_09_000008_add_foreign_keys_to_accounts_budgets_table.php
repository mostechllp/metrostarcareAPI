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
        Schema::table('accounts_budgets', function (Blueprint $table) {
            $table->foreign('company_id', 'ab_company_fk')->references('id')->on('companies')->onDelete('set null');
            $table->foreign('created_by', 'ab_created_by_fk')->references('id')->on('users')->onDelete('set null');
            $table->foreign('updated_by', 'ab_updated_by_fk')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('accounts_budgets', function (Blueprint $table) {
            $table->dropForeign('ab_company_fk');
            $table->dropForeign('ab_created_by_fk');
            $table->dropForeign('ab_updated_by_fk');
        });
    }
};
