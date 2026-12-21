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
        Schema::table('product_categories', function (Blueprint $table) {
            $table->foreign('created_by', 'product_categories_created_by_foreign')->references('id')->on('users')->onDelete('set null');
            $table->foreign('deleted_by', 'product_categories_deleted_by_foreign')->references('id')->on('users')->onDelete('set null');
            $table->foreign('updated_by', 'product_categories_updated_by_foreign')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('product_categories', function (Blueprint $table) {
            $table->dropForeign('product_categories_created_by_foreign');
            $table->dropForeign('product_categories_deleted_by_foreign');
            $table->dropForeign('product_categories_updated_by_foreign');
        });
    }
};
