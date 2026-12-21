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
        Schema::create('offboarding_leave_verifications', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('offboarding_id');
            $table->boolean('leave_history_verified')->default(false);
            $table->boolean('process_for_encashment')->default(false);
            $table->text('remarks')->nullable();
            $table->timestamps();

            $table->index('offboarding_id', 'offboarding_leave_verifications_offboarding_id_foreign');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('offboarding_leave_verifications');
    }
};
