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
        Schema::table('accounts_purchase_order_attachments', function (Blueprint $table) {
            $table->foreign('purchase_order_id', 'accounts_purchase_order_attachments_purchase_order_id_foreign')->references('id')->on('accounts_purchase_orders')->onDelete('cascade');
            $table->foreign('uploaded_by', 'accounts_purchase_order_attachments_uploaded_by_foreign')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('accounts_purchase_order_attachments', function (Blueprint $table) {
            $table->dropForeign('accounts_purchase_order_attachments_purchase_order_id_foreign');
            $table->dropForeign('accounts_purchase_order_attachments_uploaded_by_foreign');
        });
    }
};
