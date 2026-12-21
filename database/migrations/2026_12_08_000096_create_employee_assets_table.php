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
        Schema::create('employee_assets', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('employee_id');
            $table->unsignedBigInteger('offboarding_id')->nullable();
            $table->string('asset_name');
            $table->string('asset_code')->nullable();
            $table->date('issued_on')->nullable();
            $table->string('status')->default('Issued');
            $table->string('condition')->nullable();
            $table->timestamps();

            $table->index('employee_id', 'employee_assets_employee_id_foreign');
            $table->index('offboarding_id', 'employee_assets_offboarding_id_foreign');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_assets');
    }
};
