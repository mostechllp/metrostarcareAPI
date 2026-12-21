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
        Schema::table('opportunity_lost_reasons', function (Blueprint $table) {
            $table->foreign('created_by', 'opportunity_lost_reasons_created_by_foreign')->references('id')->on('users')->onDelete('set null');
            $table->foreign('updated_by', 'opportunity_lost_reasons_updated_by_foreign')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('opportunity_lost_reasons', function (Blueprint $table) {
            $table->dropForeign('opportunity_lost_reasons_created_by_foreign');
            $table->dropForeign('opportunity_lost_reasons_updated_by_foreign');
        });
    }
};
