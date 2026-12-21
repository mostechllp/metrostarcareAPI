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
        Schema::table('proposals', function (Blueprint $table) {
            $table->foreign('created_by', 'proposals_created_by_foreign')->references('id')->on('users')->onDelete('set null');
            $table->foreign('customer_id', 'proposals_customer_id_foreign')->references('id')->on('customers')->onDelete('set null');
            $table->foreign('deleted_by', 'proposals_deleted_by_foreign')->references('id')->on('users')->onDelete('set null');
            $table->foreign('updated_by', 'proposals_updated_by_foreign')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('proposals', function (Blueprint $table) {
            $table->dropForeign('proposals_created_by_foreign');
            $table->dropForeign('proposals_customer_id_foreign');
            $table->dropForeign('proposals_deleted_by_foreign');
            $table->dropForeign('proposals_updated_by_foreign');
        });
    }
};
