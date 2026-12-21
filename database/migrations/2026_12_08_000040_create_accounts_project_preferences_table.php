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
        Schema::create('accounts_project_preferences', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id')->nullable();
            $table->string('default_billing_method', 100)->default('Hourly Rate Per Project');
            $table->decimal('default_rate_per_hour', 15, 2)->default('0.00');
            $table->boolean('default_billable')->default(true);
            $table->unsignedSmallInteger('round_time_to_minutes')->default(0);
            $table->boolean('auto_add_to_watchlist')->default(true);
            $table->string('time_format', 20)->default('HH:MM');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();

            $table->index('company_id', 'accounts_project_preferences_company_id_foreign');
            $table->index('updated_by', 'accounts_project_preferences_updated_by_foreign');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accounts_project_preferences');
    }
};
