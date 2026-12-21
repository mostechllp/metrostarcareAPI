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
        Schema::create('accounts_transaction_locks', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id')->nullable();
            $table->string('module', 30);
            $table->boolean('is_locked')->default(false);
            $table->date('lock_date')->nullable();
            $table->text('reason')->nullable();
            $table->date('partial_unlock_from')->nullable();
            $table->date('partial_unlock_to')->nullable();
            $table->text('partial_unlock_reason')->nullable();
            $table->unsignedBigInteger('locked_by')->nullable();
            $table->timestamp('locked_at')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();

            $table->unique(['company_id', 'module'], 'atl_company_module_unique');
            $table->index('locked_by', 'atl_locked_by_fk');
            $table->index('updated_by', 'atl_updated_by_fk');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accounts_transaction_locks');
    }
};
