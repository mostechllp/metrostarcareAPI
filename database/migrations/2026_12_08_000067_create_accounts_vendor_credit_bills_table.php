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
        Schema::create('accounts_vendor_credit_bills', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id')->nullable();
            $table->unsignedBigInteger('vendor_credit_id');
            $table->unsignedBigInteger('bill_id')->nullable();
            $table->string('bill_number', 100);
            $table->date('bill_date')->nullable();
            $table->date('applied_date');
            $table->decimal('amount_applied', 15, 2)->default('0.00');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();

            $table->index(['vendor_credit_id', 'bill_id'], 'avcb_credit_bill_idx');
            $table->index('company_id', 'avcb_company_id_foreign');
            $table->index('bill_id', 'avcb_bill_id_foreign');
            $table->index('created_by', 'avcb_created_by_foreign');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accounts_vendor_credit_bills');
    }
};
