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
        Schema::create('accounts_projects', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id')->nullable();
            $table->string('project_name');
            $table->string('project_code', 100)->nullable();
            $table->unsignedBigInteger('customer_id')->nullable();
            $table->string('customer_name')->nullable();
            $table->string('billing_method', 100)->default('Hourly Rate Per Project');
            $table->decimal('rate_per_hour', 15, 2)->default('0.00');
            $table->text('description')->nullable();
            $table->decimal('cost_budget', 15, 2)->nullable();
            $table->decimal('revenue_budget', 15, 2)->nullable();
            $table->decimal('budget_hours', 10, 2)->nullable();
            $table->boolean('watchlist')->default(true);
            $table->string('status', 20)->default('active');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('company_id', 'accounts_projects_company_id_foreign');
            $table->index('customer_id', 'accounts_projects_customer_id_foreign');
            $table->index('created_by', 'accounts_projects_created_by_foreign');
            $table->index('updated_by', 'accounts_projects_updated_by_foreign');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accounts_projects');
    }
};
