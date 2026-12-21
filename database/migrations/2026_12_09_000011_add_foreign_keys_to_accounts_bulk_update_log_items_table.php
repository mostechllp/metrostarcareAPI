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
        Schema::table('accounts_bulk_update_log_items', function (Blueprint $table) {
            $table->foreign('bulk_update_log_id', 'abuli_log_fk')->references('id')->on('accounts_bulk_update_logs')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('accounts_bulk_update_log_items', function (Blueprint $table) {
            $table->dropForeign('abuli_log_fk');
        });
    }
};
