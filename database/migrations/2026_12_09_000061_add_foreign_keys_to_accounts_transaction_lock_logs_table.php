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
        Schema::table('accounts_transaction_lock_logs', function (Blueprint $table) {
            $table->foreign('company_id', 'atll_company_fk')->references('id')->on('companies')->onDelete('set null');
            $table->foreign('performed_by', 'atll_performed_by_fk')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('accounts_transaction_lock_logs', function (Blueprint $table) {
            $table->dropForeign('atll_company_fk');
            $table->dropForeign('atll_performed_by_fk');
        });
    }
};
