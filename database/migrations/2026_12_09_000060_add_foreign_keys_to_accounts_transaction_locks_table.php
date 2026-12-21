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
        Schema::table('accounts_transaction_locks', function (Blueprint $table) {
            $table->foreign('company_id', 'atl_company_fk')->references('id')->on('companies')->onDelete('set null');
            $table->foreign('locked_by', 'atl_locked_by_fk')->references('id')->on('users')->onDelete('set null');
            $table->foreign('updated_by', 'atl_updated_by_fk')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('accounts_transaction_locks', function (Blueprint $table) {
            $table->dropForeign('atl_company_fk');
            $table->dropForeign('atl_locked_by_fk');
            $table->dropForeign('atl_updated_by_fk');
        });
    }
};
