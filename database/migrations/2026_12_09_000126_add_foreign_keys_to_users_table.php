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
        Schema::table('users', function (Blueprint $table) {
            $table->foreign('company_id', 'users_company_id_foreign')->references('id')->on('companies')->onDelete('set null');
            $table->foreign('organization_id', 'users_organization_id_foreign')->references('id')->on('organizations')->onDelete('set null');
            $table->foreign('role_id', 'users_role_id_foreign')->references('id')->on('roles')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign('users_company_id_foreign');
            $table->dropForeign('users_organization_id_foreign');
            $table->dropForeign('users_role_id_foreign');
        });
    }
};
