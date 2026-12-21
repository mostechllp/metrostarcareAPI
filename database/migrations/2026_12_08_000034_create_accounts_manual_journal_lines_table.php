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
        Schema::create('accounts_manual_journal_lines', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('journal_id');
            $table->unsignedSmallInteger('line_order')->default(0);
            $table->unsignedBigInteger('account_id')->nullable();
            $table->string('account_name');
            $table->text('description')->nullable();
            $table->string('contact_type', 20)->nullable();
            $table->unsignedBigInteger('contact_id')->nullable();
            $table->string('contact_name')->nullable();
            $table->decimal('debit', 15, 2)->default('0.00');
            $table->decimal('credit', 15, 2)->default('0.00');
            $table->decimal('base_debit', 15, 2)->default('0.00');
            $table->decimal('base_credit', 15, 2)->default('0.00');
            $table->timestamps();

            $table->index(['journal_id', 'line_order'], 'amjl_journal_order_idx');
            $table->index('account_id', 'amjl_account_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accounts_manual_journal_lines');
    }
};
