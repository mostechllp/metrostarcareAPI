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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code', 100)->comment('Code / SKU');
            $table->enum('type', ['Product', 'Service'])->default('Product');
            $table->integer('category_id')->nullable();
            $table->text('description')->nullable();
            $table->string('unit', 50)->default('Unit');
            $table->decimal('default_price', 15, 2)->default('0.00');
            $table->string('currency', 10)->default('INR');
            $table->decimal('tax_rate', 5, 2)->default('18.00')->comment('Tax Rate %');
            $table->enum('status', ['Active', 'Inactive'])->default('Active');
            $table->text('notes')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique('code', 'products_code_unique');
            $table->index('name', 'products_name_index');
            $table->index('type', 'products_type_index');
            $table->index('category_id', 'products_category_index');
            $table->index('status', 'products_status_index');
            $table->index('created_by', 'products_created_by_foreign');
            $table->index('updated_by', 'products_updated_by_foreign');
            $table->index('deleted_by', 'products_deleted_by_foreign');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
