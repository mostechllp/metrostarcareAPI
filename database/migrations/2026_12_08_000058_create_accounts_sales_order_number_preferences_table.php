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
        Schema::create('accounts_sales_order_number_preferences', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id')->nullable();
            $table->boolean('is_auto_generate')->default(true);
            $table->string('prefix', 30)->default('SO-');
            $table->unsignedBigInteger('next_number')->default(1);
            $table->boolean('restart_fiscal_year')->default(false);
            $table->unsignedTinyInteger('fiscal_year_start_month')->default(4);
            $table->string('last_fiscal_year', 10)->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();

            $table->unique('company_id', 'aso_num_pref_company_unique');
            $table->index('updated_by', 'accounts_sales_order_number_preferences_updated_by_foreign');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accounts_sales_order_number_preferences');
    }
};
