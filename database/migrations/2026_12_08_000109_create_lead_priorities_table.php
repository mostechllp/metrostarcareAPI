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
        Schema::create('lead_priorities', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('color', 30)->default('#F59E0B')->comment('Hex colour for the dot indicator');
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique('name', 'lead_priorities_name_unique');
            $table->index('sort_order', 'lead_priorities_sort_order_index');
            $table->index('created_by', 'lead_priorities_created_by_foreign');
            $table->index('updated_by', 'lead_priorities_updated_by_foreign');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lead_priorities');
    }
};
