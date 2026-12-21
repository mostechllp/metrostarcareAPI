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
        Schema::create('accounts_budgets', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id')->nullable();
            $table->string('name', 150);
            $table->string('fiscal_year', 50);
            $table->date('start_date');
            $table->date('end_date');
            $table->string('budget_period', 20)->default('monthly');
            $table->boolean('include_balance_sheet')->default(false);
            $table->string('currency_code', 10)->default('INR');
            $table->decimal('total_income', 15, 2)->default('0.00');
            $table->decimal('total_expense', 15, 2)->default('0.00');
            $table->decimal('net_profit_loss', 15, 2)->default('0.00');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['company_id', 'fiscal_year'], 'ab_company_fy_idx');
            $table->index(['company_id', 'budget_period'], 'ab_company_period_idx');
            $table->index('created_by', 'ab_created_by_fk');
            $table->index('updated_by', 'ab_updated_by_fk');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accounts_budgets');
    }
};
