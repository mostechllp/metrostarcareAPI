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
        Schema::create('accounts_bulk_update_log_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('bulk_update_log_id');
            $table->string('transaction_type', 40);
            $table->unsignedBigInteger('transaction_id');
            $table->unsignedBigInteger('line_id')->nullable();
            $table->string('transaction_number', 80)->nullable();
            $table->date('transaction_date')->nullable();
            $table->string('contact_name')->nullable();
            $table->decimal('amount', 15, 2)->default('0.00');
            $table->decimal('base_debit', 15, 2)->default('0.00');
            $table->decimal('base_credit', 15, 2)->default('0.00');
            $table->timestamps();

            $table->index(['bulk_update_log_id', 'transaction_type'], 'abuli_log_type_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accounts_bulk_update_log_items');
    }
};
