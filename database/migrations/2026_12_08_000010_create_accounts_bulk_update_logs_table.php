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
        Schema::create('accounts_bulk_update_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id')->nullable();
            $table->unsignedBigInteger('source_account_id')->nullable();
            $table->string('source_account_name');
            $table->unsignedBigInteger('destination_account_id')->nullable();
            $table->string('destination_account_name');
            $table->json('filters')->nullable();
            $table->unsignedInteger('affected_count')->default(0);
            $table->decimal('total_amount', 15, 2)->default('0.00');
            $table->string('status', 20)->default('completed');
            $table->unsignedBigInteger('performed_by')->nullable();
            $table->timestamps();

            $table->index(['company_id', 'created_at'], 'abul_company_created_idx');
            $table->index('source_account_id', 'abul_source_account_fk');
            $table->index('destination_account_id', 'abul_destination_account_fk');
            $table->index('performed_by', 'abul_performed_by_fk');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accounts_bulk_update_logs');
    }
};
