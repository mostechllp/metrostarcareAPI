<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('company_surveys')) {
            Schema::create('company_surveys', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->text('description')->nullable();
                $table->string('quarter_label')->nullable(); // e.g., Q1 2027
                $table->json('questions'); // [{ id, text, type: 'rating'|'text'|'yes_no' }]
                $table->date('start_date')->nullable();
                $table->date('end_date')->nullable();
                $table->string('status')->default('active'); // active, closed
                $table->unsignedBigInteger('created_by')->nullable();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (!Schema::hasTable('company_survey_responses')) {
            Schema::create('company_survey_responses', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('survey_id');
                $table->unsignedBigInteger('employee_id');
                $table->json('answers');
                $table->timestamp('submitted_at')->nullable();
                $table->timestamps();

                $table->unique(['survey_id', 'employee_id']);
                $table->foreign('survey_id')->references('id')->on('company_surveys')->onDelete('cascade');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('company_survey_responses');
        Schema::dropIfExists('company_surveys');
    }
};
