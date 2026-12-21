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
        Schema::table('products', function (Blueprint $table) {
            $table->foreign('created_by', 'products_created_by_foreign')->references('id')->on('users')->onDelete('set null');
            $table->foreign('deleted_by', 'products_deleted_by_foreign')->references('id')->on('users')->onDelete('set null');
            $table->foreign('updated_by', 'products_updated_by_foreign')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropForeign('products_created_by_foreign');
            $table->dropForeign('products_deleted_by_foreign');
            $table->dropForeign('products_updated_by_foreign');
        });
    }
};
