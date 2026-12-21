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
        Schema::table('opportunity_attachments', function (Blueprint $table) {
            $table->foreign('opportunity_id', 'opportunity_attachments_opportunity_id_foreign')->references('id')->on('opportunities')->onDelete('cascade');
            $table->foreign('uploaded_by', 'opportunity_attachments_uploaded_by_foreign')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('opportunity_attachments', function (Blueprint $table) {
            $table->dropForeign('opportunity_attachments_opportunity_id_foreign');
            $table->dropForeign('opportunity_attachments_uploaded_by_foreign');
        });
    }
};
