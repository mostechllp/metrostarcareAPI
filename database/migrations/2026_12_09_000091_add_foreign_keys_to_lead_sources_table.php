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
        Schema::table('lead_sources', function (Blueprint $table) {
            $table->foreign('created_by', 'lead_sources_created_by_foreign')->references('id')->on('users')->onDelete('set null');
            $table->foreign('updated_by', 'lead_sources_updated_by_foreign')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('lead_sources', function (Blueprint $table) {
            $table->dropForeign('lead_sources_created_by_foreign');
            $table->dropForeign('lead_sources_updated_by_foreign');
        });
    }
};
