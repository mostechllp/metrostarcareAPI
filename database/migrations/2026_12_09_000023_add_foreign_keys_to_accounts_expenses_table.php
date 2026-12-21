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
        Schema::table('accounts_expenses', function (Blueprint $table) {
            $table->foreign('company_id', 'accounts_expenses_company_id_foreign')->references('id')->on('companies')->onDelete('set null');
            $table->foreign('created_by', 'accounts_expenses_created_by_foreign')->references('id')->on('users')->onDelete('set null');
            $table->foreign('customer_id', 'accounts_expenses_customer_id_foreign')->references('id')->on('accounts_customers')->onDelete('set null');
            $table->foreign('employee_id', 'accounts_expenses_employee_id_foreign')->references('id')->on('employees')->onDelete('set null');
            $table->foreign('recurring_expense_id', 'accounts_expenses_recurring_expense_id_foreign')->references('id')->on('accounts_recurring_expenses')->onDelete('set null');
            $table->foreign('updated_by', 'accounts_expenses_updated_by_foreign')->references('id')->on('users')->onDelete('set null');
            $table->foreign('vendor_id', 'accounts_expenses_vendor_id_foreign')->references('id')->on('accounts_vendors')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('accounts_expenses', function (Blueprint $table) {
            $table->dropForeign('accounts_expenses_company_id_foreign');
            $table->dropForeign('accounts_expenses_created_by_foreign');
            $table->dropForeign('accounts_expenses_customer_id_foreign');
            $table->dropForeign('accounts_expenses_employee_id_foreign');
            $table->dropForeign('accounts_expenses_recurring_expense_id_foreign');
            $table->dropForeign('accounts_expenses_updated_by_foreign');
            $table->dropForeign('accounts_expenses_vendor_id_foreign');
        });
    }
};
