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
        Schema::table('folders', function (Blueprint $table) {
            $table->foreign('created_by', 'folders_created_by_foreign')->references('id')->on('users')->onDelete('set null');
            $table->foreign('deleted_by', 'folders_deleted_by_foreign')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('folders', function (Blueprint $table) {
            $table->dropForeign('folders_created_by_foreign');
            $table->dropForeign('folders_deleted_by_foreign');
        });
    }
};
