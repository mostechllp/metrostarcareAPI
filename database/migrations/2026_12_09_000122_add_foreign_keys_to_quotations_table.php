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
        Schema::table('quotations', function (Blueprint $table) {
            $table->foreign('created_by', 'quotations_created_by_foreign')->references('id')->on('users')->onDelete('set null');
            $table->foreign('customer_id', 'quotations_customer_id_foreign')->references('id')->on('customers')->onDelete('set null');
            $table->foreign('deleted_by', 'quotations_deleted_by_foreign')->references('id')->on('users')->onDelete('set null');
            $table->foreign('lead_id', 'quotations_lead_id_foreign')->references('id')->on('leads')->onDelete('set null');
            $table->foreign('opportunity_id', 'quotations_opportunity_id_foreign')->references('id')->on('opportunities')->onDelete('set null');
            $table->foreign('updated_by', 'quotations_updated_by_foreign')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('quotations', function (Blueprint $table) {
            $table->dropForeign('quotations_created_by_foreign');
            $table->dropForeign('quotations_customer_id_foreign');
            $table->dropForeign('quotations_deleted_by_foreign');
            $table->dropForeign('quotations_lead_id_foreign');
            $table->dropForeign('quotations_opportunity_id_foreign');
            $table->dropForeign('quotations_updated_by_foreign');
        });
    }
};
