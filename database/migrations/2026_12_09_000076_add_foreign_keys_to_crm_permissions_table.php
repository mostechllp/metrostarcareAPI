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
        Schema::table('crm_permissions', function (Blueprint $table) {
            $table->foreign('role_id', 'crm_permissions_role_id_foreign')->references('id')->on('roles')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('crm_permissions', function (Blueprint $table) {
            $table->dropForeign('crm_permissions_role_id_foreign');
        });
    }
};
