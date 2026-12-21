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
        Schema::create('delivery_challans', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id')->nullable();
            $table->unsignedBigInteger('customer_id')->nullable();
            $table->string('customer_name')->nullable();
            $table->string('challan_number', 100);
            $table->date('challan_date');
            $table->string('challan_type', 100)->default('Job work');
            $table->text('subject')->nullable();
            $table->text('customer_notes')->nullable();
            $table->text('terms_and_conditions')->nullable();
            $table->decimal('subtotal', 15, 2)->default('0.00');
            $table->decimal('gst_amount', 15, 2)->default('0.00');
            $table->decimal('total', 15, 2)->default('0.00');
            $table->string('currency', 20)->default('INR');
            $table->string('status', 50)->default('draft');
            $table->string('source', 50)->default('user');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('company_id', 'delivery_challans_company_id_foreign');
            $table->index('customer_id', 'delivery_challans_customer_id_foreign');
            $table->index('created_by', 'delivery_challans_created_by_foreign');
            $table->index('updated_by', 'delivery_challans_updated_by_foreign');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('delivery_challans');
    }
};
