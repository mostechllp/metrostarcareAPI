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
        Schema::create('quotation_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('quotation_id');
            $table->string('product_service');
            $table->text('description')->nullable();
            $table->decimal('quantity', 10, 2)->default('1.00');
            $table->decimal('unit_price', 15, 2)->default('0.00');
            $table->decimal('discount', 10, 2)->default('0.00');
            $table->string('discount_type', 10)->default('percent');
            $table->decimal('tax_percent', 5, 2)->default('0.00');
            $table->decimal('line_total', 15, 2)->default('0.00');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index('quotation_id', 'quotation_items_quotation_id_foreign');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quotation_items');
    }
};
