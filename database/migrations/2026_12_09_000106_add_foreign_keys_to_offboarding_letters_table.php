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
        Schema::table('offboarding_letters', function (Blueprint $table) {
            $table->foreign('offboarding_id', 'offboarding_letters_offboarding_id_foreign')->references('id')->on('offboardings')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('offboarding_letters', function (Blueprint $table) {
            $table->dropForeign('offboarding_letters_offboarding_id_foreign');
        });
    }
};
