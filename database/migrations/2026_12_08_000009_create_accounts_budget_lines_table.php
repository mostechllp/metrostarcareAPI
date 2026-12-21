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
        Schema::create('accounts_budget_lines', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('budget_id');
            $table->unsignedBigInteger('account_id')->nullable();
            $table->string('account_name');
            $table->string('account_type', 100);
            $table->string('account_category', 50);
            $table->string('section_key', 40);
            $table->json('period_amounts');
            $table->decimal('total_amount', 15, 2)->default('0.00');
            $table->timestamps();

            $table->index(['budget_id', 'section_key'], 'abl_budget_section_idx');
            $table->index('account_id', 'abl_account_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accounts_budget_lines');
    }
};
