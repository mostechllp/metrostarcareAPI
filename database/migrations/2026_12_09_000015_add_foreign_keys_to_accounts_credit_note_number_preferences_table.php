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
        Schema::table('accounts_credit_note_number_preferences', function (Blueprint $table) {
            $table->foreign('company_id', 'acn_num_pref_company_fk')->references('id')->on('companies')->onDelete('set null');
            $table->foreign('updated_by', 'acn_num_pref_updated_by_fk')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('accounts_credit_note_number_preferences', function (Blueprint $table) {
            $table->dropForeign('acn_num_pref_company_fk');
            $table->dropForeign('acn_num_pref_updated_by_fk');
        });
    }
};
