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
        Schema::create('payrolls', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('user_id');
            $table->integer('pay_period_month')->nullable();
            $table->integer('pay_period_year')->nullable();
            $table->string('status', 225)->nullable()->default('draft');
            $table->integer('current_step')->nullable()->default(1);
            $table->json('data')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->double('gross_salary')->nullable();
            $table->double('net_pay')->nullable();
            $table->double('overtime')->nullable();
            $table->double('deductions')->nullable();
            $table->string('currency', 20)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payrolls');
    }
};
