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
        Schema::create('lead_qualification_rules', function (Blueprint $table) {
            $table->id();
            $table->string('rule');
            $table->boolean('is_active')->default(true)->comment('Checked / enabled state shown in UI');
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('sort_order', 'lead_qualification_rules_sort_order_index');
            $table->index('created_by', 'lead_qualification_rules_created_by_foreign');
            $table->index('updated_by', 'lead_qualification_rules_updated_by_foreign');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lead_qualification_rules');
    }
};
