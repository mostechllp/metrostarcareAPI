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
        Schema::create('opportunities', function (Blueprint $table) {
            $table->id();
            $table->string('opportunity_id', 50)->nullable();
            $table->string('name');
            $table->unsignedBigInteger('customer_id');
            $table->string('contact_person')->nullable();
            $table->string('lead_source', 100)->nullable();
            $table->json('products')->nullable();
            $table->string('product', 100)->nullable();
            $table->text('description')->nullable();
            $table->decimal('estimated_value', 15, 2)->default('0.00');
            $table->string('currency', 10)->default('INR');
            $table->string('stage', 50)->default('New');
            $table->decimal('probability', 5, 2)->default('20.00');
            $table->date('expected_closing_date')->nullable();
            $table->unsignedBigInteger('assigned_salesperson_id');
            $table->string('sales_team', 100)->nullable();
            $table->string('priority', 50)->default('Medium');
            $table->string('competitor')->nullable();
            $table->string('decision_maker')->nullable();
            $table->text('customer_requirements')->nullable();
            $table->string('next_action')->nullable();
            $table->text('notes')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique('opportunity_id', 'opportunity_id');
            $table->index('customer_id', 'opportunities_customer_id_foreign');
            $table->index('assigned_salesperson_id', 'opportunities_assigned_salesperson_id_foreign');
            $table->index('created_by', 'opportunities_created_by_foreign');
            $table->index('updated_by', 'opportunities_updated_by_foreign');
            $table->index('deleted_by', 'opportunities_deleted_by_foreign');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('opportunities');
    }
};
