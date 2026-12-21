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
        Schema::table('accounts_document_folder_users', function (Blueprint $table) {
            $table->foreign('folder_id', 'accounts_document_folder_users_folder_id_foreign')->references('id')->on('accounts_document_folders')->onDelete('cascade');
            $table->foreign('user_id', 'accounts_document_folder_users_user_id_foreign')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('accounts_document_folder_users', function (Blueprint $table) {
            $table->dropForeign('accounts_document_folder_users_folder_id_foreign');
            $table->dropForeign('accounts_document_folder_users_user_id_foreign');
        });
    }
};
