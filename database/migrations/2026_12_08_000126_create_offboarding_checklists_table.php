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
        Schema::create('offboarding_checklists', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('offboarding_id');
            $table->integer('category_id')->nullable();
            $table->string('task_name');
            $table->enum('status', ['pending', 'completed', 'not_applicable'])->default('pending');
            $table->string('responsible_role')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('offboarding_id', 'offboarding_checklists_offboarding_id_foreign');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('offboarding_checklists');
    }
};
