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
        Schema::table('accounts_credit_notes', function (Blueprint $table) {
            $table->foreign('company_id', 'acn_company_fk')->references('id')->on('companies')->onDelete('set null');
            $table->foreign('created_by', 'acn_created_by_fk')->references('id')->on('users')->onDelete('set null');
            $table->foreign('customer_id', 'acn_customer_fk')->references('id')->on('accounts_customers')->onDelete('set null');
            $table->foreign('salesperson_id', 'acn_salesperson_fk')->references('id')->on('employees')->onDelete('set null');
            $table->foreign('updated_by', 'acn_updated_by_fk')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('accounts_credit_notes', function (Blueprint $table) {
            $table->dropForeign('acn_company_fk');
            $table->dropForeign('acn_created_by_fk');
            $table->dropForeign('acn_customer_fk');
            $table->dropForeign('acn_salesperson_fk');
            $table->dropForeign('acn_updated_by_fk');
        });
    }
};
