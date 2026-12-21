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
        Schema::table('accounts_customer_contact_persons', function (Blueprint $table) {
            $table->foreign('customer_id', 'accounts_customer_contact_persons_customer_id_foreign')->references('id')->on('accounts_customers')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('accounts_customer_contact_persons', function (Blueprint $table) {
            $table->dropForeign('accounts_customer_contact_persons_customer_id_foreign');
        });
    }
};
