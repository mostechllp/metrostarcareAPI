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
        Schema::create('accounts_manual_journals', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id')->nullable();
            $table->string('journal_number', 60);
            $table->date('journal_date');
            $table->date('reverse_date')->nullable();
            $table->boolean('publish_reverse_only')->default(false);
            $table->unsignedBigInteger('reversed_from_id')->nullable();
            $table->unsignedBigInteger('reverse_journal_id')->nullable();
            $table->string('reference_number', 100)->nullable();
            $table->text('notes');
            $table->string('reporting_method', 40)->default('Accrual and Cash');
            $table->string('currency_code', 10)->default('INR');
            $table->string('currency_label', 100)->default('INR- Indian Rupee');
            $table->decimal('exchange_rate', 18, 6)->default('1.000000');
            $table->decimal('sub_total', 15, 2)->default('0.00');
            $table->decimal('total_debit', 15, 2)->default('0.00');
            $table->decimal('total_credit', 15, 2)->default('0.00');
            $table->decimal('total', 15, 2)->default('0.00');
            $table->decimal('base_total', 15, 2)->default('0.00');
            $table->string('status', 20)->default('draft');
            $table->timestamp('published_at')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['company_id', 'journal_date'], 'amj_company_date_idx');
            $table->index(['company_id', 'status'], 'amj_company_status_idx');
            $table->index(['company_id', 'journal_number'], 'amj_company_number_idx');
            $table->index('reversed_from_id', 'amj_reversed_from_fk');
            $table->index('reverse_journal_id', 'amj_reverse_journal_fk');
            $table->index('created_by', 'amj_created_by_fk');
            $table->index('updated_by', 'amj_updated_by_fk');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accounts_manual_journals');
    }
};
