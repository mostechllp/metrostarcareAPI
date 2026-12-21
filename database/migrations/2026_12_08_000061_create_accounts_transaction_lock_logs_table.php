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
        Schema::create('accounts_transaction_lock_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id')->nullable();
            $table->string('module', 30);
            $table->string('action', 40);
            $table->date('lock_date')->nullable();
            $table->date('previous_lock_date')->nullable();
            $table->date('partial_unlock_from')->nullable();
            $table->date('partial_unlock_to')->nullable();
            $table->text('reason')->nullable();
            $table->unsignedBigInteger('performed_by')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['company_id', 'created_at'], 'atll_company_created_idx');
            $table->index(['company_id', 'module'], 'atll_company_module_idx');
            $table->index('performed_by', 'atll_performed_by_fk');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accounts_transaction_lock_logs');
    }
};
