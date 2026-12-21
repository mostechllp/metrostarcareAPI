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
        Schema::create('accounts_chart_of_accounts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id')->nullable();
            $table->string('account_name');
            $table->string('account_code', 50)->nullable();
            $table->string('account_type', 100);
            $table->string('account_category', 50);
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->text('description')->nullable();
            $table->string('currency', 10)->default('INR');
            $table->decimal('balance', 15, 2)->default('0.00');
            $table->boolean('watchlist')->default(false);
            $table->boolean('is_system')->default(false);
            $table->string('status', 20)->default('active');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['company_id', 'account_category'], 'acoa_company_category_idx');
            $table->index(['company_id', 'account_type'], 'acoa_company_type_idx');
            $table->index(['company_id', 'status'], 'acoa_company_status_idx');
            $table->index('parent_id', 'acoa_parent_fk');
            $table->index('created_by', 'acoa_created_by_fk');
            $table->index('updated_by', 'acoa_updated_by_fk');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accounts_chart_of_accounts');
    }
};
