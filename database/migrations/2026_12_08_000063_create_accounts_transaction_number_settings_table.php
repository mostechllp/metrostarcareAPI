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
        Schema::create('accounts_transaction_number_settings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id')->nullable();
            $table->string('module', 50);
            $table->boolean('auto_generate')->default(true);
            $table->string('prefix', 30)->default('INV-');
            $table->string('next_number', 30)->default('000001');
            $table->boolean('restart_fiscal_year')->default(false);
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();

            $table->unique(['company_id', 'module'], 'accounts_transaction_number_settings_company_id_module_unique');
            $table->index('updated_by', 'accounts_transaction_number_settings_updated_by_foreign');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accounts_transaction_number_settings');
    }
};
