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
        Schema::table('lead_follow_ups', function (Blueprint $table) {
            $table->foreign('created_by', 'lead_follow_ups_created_by_foreign')->references('id')->on('users')->onDelete('set null');
            $table->foreign('lead_id', 'lead_follow_ups_lead_id_foreign')->references('id')->on('leads')->onDelete('cascade');
            $table->foreign('performed_by', 'lead_follow_ups_performed_by_foreign')->references('id')->on('employees')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('lead_follow_ups', function (Blueprint $table) {
            $table->dropForeign('lead_follow_ups_created_by_foreign');
            $table->dropForeign('lead_follow_ups_lead_id_foreign');
            $table->dropForeign('lead_follow_ups_performed_by_foreign');
        });
    }
};
