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
        Schema::create('accounts_recurring_expenses', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id')->nullable();
            $table->unsignedBigInteger('vendor_id')->nullable();
            $table->string('vendor_name')->nullable();
            $table->unsignedBigInteger('customer_id')->nullable();
            $table->string('customer_name')->nullable();
            $table->string('profile_name');
            $table->string('repeat_every', 50)->default('Week');
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->boolean('never_expires')->default(true);
            $table->date('next_expense_date')->nullable();
            $table->timestamp('last_generated_at')->nullable();
            $table->string('expense_account', 150);
            $table->string('paid_through', 150)->nullable();
            $table->decimal('amount', 15, 2)->default('0.00');
            $table->string('currency', 20)->default('INR');
            $table->boolean('is_billable')->default(false);
            $table->string('status', 50)->default('Active');
            $table->text('notes')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['company_id', 'status'], 'accounts_recurring_expenses_company_id_status_index');
            $table->index(['company_id', 'next_expense_date'], 'accounts_recurring_expenses_company_id_next_expense_date_index');
            $table->index('vendor_id', 'accounts_recurring_expenses_vendor_id_foreign');
            $table->index('customer_id', 'accounts_recurring_expenses_customer_id_foreign');
            $table->index('created_by', 'accounts_recurring_expenses_created_by_foreign');
            $table->index('updated_by', 'accounts_recurring_expenses_updated_by_foreign');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accounts_recurring_expenses');
    }
};
