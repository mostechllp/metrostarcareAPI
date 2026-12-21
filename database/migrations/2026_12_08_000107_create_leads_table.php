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
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->string('lead_id', 50)->nullable();
            $table->string('lead_type', 50)->default('Company');
            $table->string('lead_name');
            $table->string('company_name')->nullable();
            $table->string('designation')->nullable();
            $table->string('industry')->nullable();
            $table->string('website')->nullable();
            $table->string('lead_source', 100)->nullable();
            $table->string('lead_status', 100)->default('New');
            $table->string('priority', 50)->default('Medium');
            $table->string('email')->nullable();
            $table->string('primary_phone', 50)->nullable();
            $table->string('alternate_phone', 50)->nullable();
            $table->string('postal_code', 20)->nullable();
            $table->text('address')->nullable();
            $table->string('city', 100)->nullable();
            $table->string('state', 100)->nullable();
            $table->string('country', 100)->nullable()->default('India');
            $table->unsignedBigInteger('assigned_salesperson_id')->nullable();
            $table->string('sales_team', 100)->nullable();
            $table->decimal('expected_value', 15, 2)->default('0.00');
            $table->date('expected_closing_date')->nullable();
            $table->json('interested_products')->nullable();
            $table->text('notes')->nullable();
            $table->dateTime('next_follow_up_at')->nullable();
            $table->string('follow_up_type', 50)->nullable();
            $table->text('follow_up_notes')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique('lead_id', 'lead_id');
            $table->index('assigned_salesperson_id', 'leads_assigned_salesperson_id_foreign');
            $table->index('created_by', 'leads_created_by_foreign');
            $table->index('updated_by', 'leads_updated_by_foreign');
            $table->index('deleted_by', 'leads_deleted_by_foreign');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};
