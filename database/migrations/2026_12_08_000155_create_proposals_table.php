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
        Schema::create('proposals', function (Blueprint $table) {
            $table->id();
            $table->integer('serial_no')->nullable()->comment('S.No for sorting & display');
            $table->date('date');
            $table->string('customer');
            $table->unsignedBigInteger('customer_id')->nullable();
            $table->string('proposal_reference_no', 100);
            $table->text('drive_link');
            $table->enum('status', ['Preparing', 'Pending', 'Sent', 'Approved', 'Reject'])->default('Preparing');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('serial_no', 'proposals_serial_no_index');
            $table->index('proposal_reference_no', 'proposals_proposal_reference_no_index');
            $table->index('status', 'proposals_status_index');
            $table->index('date', 'proposals_date_index');
            $table->index('customer_id', 'proposals_customer_id_foreign');
            $table->index('created_by', 'proposals_created_by_foreign');
            $table->index('updated_by', 'proposals_updated_by_foreign');
            $table->index('deleted_by', 'proposals_deleted_by_foreign');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('proposals');
    }
};
