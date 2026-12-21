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
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('project_name');
            $table->text('description')->nullable();
            $table->string('client_name', 225)->nullable();
            $table->string('client_contact', 225)->nullable();
            $table->integer('department_id')->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->date('website_live_date')->nullable();
            $table->date('client_contacted_date')->nullable();
            $table->string('domain_name', 225)->nullable();
            $table->date('domain_purchased_date')->nullable();
            $table->string('website_url', 225)->nullable();
            $table->date('domain_expiry_date')->nullable();
            $table->string('domain_purchased_from', 225)->nullable();
            $table->boolean('is_email_purchased')->nullable()->default(false);
            $table->text('special_dates')->nullable();
            $table->enum('status', ['Active', 'Completed', 'On-hold', 'In-progress', 'Proposal Created', 'Proposal Sent', 'Proposal Approved', 'Quotation Created', 'Quotation Sent', 'Quotation Approved', 'Invoice Created', 'Invoice Sent', 'Invoice Received', 'Payment Pending', 'Payment Received', 'Project Started', 'Project In Progress', 'Project Completed'])->default('Active');
            $table->unsignedBigInteger('project_manager_id')->nullable();
            $table->unsignedBigInteger('team_lead_id')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('project_manager_id', 'projects_project_manager_id_foreign');
            $table->index('team_lead_id', 'projects_team_lead_id_foreign');
            $table->index('created_by', 'projects_created_by_foreign');
            $table->index('deleted_by', 'projects_deleted_by_foreign');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
