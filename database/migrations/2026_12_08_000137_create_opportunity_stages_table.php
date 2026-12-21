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
        Schema::create('opportunity_stages', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('color', 30)->default('#6366F1');
            $table->decimal('default_probability', 5, 2)->default('0.00');
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique('name', 'opportunity_stages_name_unique');
            $table->index('sort_order', 'opportunity_stages_sort_order_index');
            $table->index('created_by', 'opportunity_stages_created_by_foreign');
            $table->index('updated_by', 'opportunity_stages_updated_by_foreign');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('opportunity_stages');
    }
};
