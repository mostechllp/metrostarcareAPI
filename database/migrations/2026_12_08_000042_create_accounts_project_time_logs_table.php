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
        Schema::create('accounts_project_time_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('company_id')->nullable();
            $table->unsignedBigInteger('project_id');
            $table->unsignedBigInteger('task_id')->nullable();
            $table->string('task_name')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('user_name')->nullable();
            $table->date('date');
            $table->timestamp('started_at')->nullable();
            $table->timestamp('ended_at')->nullable();
            $table->unsignedInteger('duration_seconds')->default(0);
            $table->boolean('is_running')->default(false);
            $table->boolean('billable')->default(true);
            $table->boolean('billed')->default(false);
            $table->string('status', 30)->default('unbilled');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('company_id', 'accounts_project_time_logs_company_id_foreign');
            $table->index('project_id', 'accounts_project_time_logs_project_id_foreign');
            $table->index('task_id', 'accounts_project_time_logs_task_id_foreign');
            $table->index('user_id', 'accounts_project_time_logs_user_id_foreign');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accounts_project_time_logs');
    }
};
