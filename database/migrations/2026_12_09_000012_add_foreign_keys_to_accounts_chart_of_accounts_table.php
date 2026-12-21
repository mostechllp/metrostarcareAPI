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
        Schema::table('accounts_chart_of_accounts', function (Blueprint $table) {
            $table->foreign('company_id', 'acoa_company_fk')->references('id')->on('companies')->onDelete('set null');
            $table->foreign('created_by', 'acoa_created_by_fk')->references('id')->on('users')->onDelete('set null');
            $table->foreign('parent_id', 'acoa_parent_fk')->references('id')->on('accounts_chart_of_accounts')->onDelete('set null');
            $table->foreign('updated_by', 'acoa_updated_by_fk')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('accounts_chart_of_accounts', function (Blueprint $table) {
            $table->dropForeign('acoa_company_fk');
            $table->dropForeign('acoa_created_by_fk');
            $table->dropForeign('acoa_parent_fk');
            $table->dropForeign('acoa_updated_by_fk');
        });
    }
};
