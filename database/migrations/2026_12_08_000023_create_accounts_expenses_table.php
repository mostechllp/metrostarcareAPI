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
        Schema::create('accounts_expenses', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id')->nullable();
            $table->unsignedBigInteger('vendor_id')->nullable();
            $table->unsignedBigInteger('recurring_expense_id')->nullable();
            $table->string('vendor_name')->nullable();
            $table->unsignedBigInteger('customer_id')->nullable();
            $table->string('customer_name')->nullable();
            $table->unsignedBigInteger('employee_id')->nullable();
            $table->string('employee_name')->nullable();
            $table->string('expense_type', 30)->default('standard');
            $table->date('expense_date');
            $table->string('expense_account', 150);
            $table->string('paid_through', 150)->nullable();
            $table->decimal('amount', 15, 2)->default('0.00');
            $table->string('currency', 20)->default('INR');
            $table->string('invoice_number', 100)->nullable();
            $table->string('project')->nullable();
            $table->boolean('is_billable')->default(false);
            $table->string('status', 50)->default('Paid');
            $table->text('notes')->nullable();
            $table->string('mileage_calculation_method', 30)->nullable();
            $table->decimal('distance', 10, 2)->nullable();
            $table->decimal('rate_per_km', 10, 2)->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['company_id', 'expense_date'], 'accounts_expenses_company_id_expense_date_index');
            $table->index(['company_id', 'is_billable'], 'accounts_expenses_company_id_is_billable_index');
            $table->index(['company_id', 'status'], 'accounts_expenses_company_id_status_index');
            $table->index('vendor_id', 'accounts_expenses_vendor_id_foreign');
            $table->index('customer_id', 'accounts_expenses_customer_id_foreign');
            $table->index('employee_id', 'accounts_expenses_employee_id_foreign');
            $table->index('created_by', 'accounts_expenses_created_by_foreign');
            $table->index('updated_by', 'accounts_expenses_updated_by_foreign');
            $table->index('recurring_expense_id', 'accounts_expenses_recurring_expense_id_foreign');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accounts_expenses');
    }
};
