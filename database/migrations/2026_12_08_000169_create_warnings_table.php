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
        Schema::create('warnings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('employee_id');
            $table->string('title');
            $table->string('subject');
            $table->text('description');
            $table->text('attachment_path')->nullable();
            $table->string('attachment_name', 500)->nullable();
            $table->string('status')->default('draft');
            $table->date('issued_date')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamp('email_sent_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('employee_id', 'warnings_employee_id_foreign');
            $table->index('created_by', 'warnings_created_by_foreign');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('warnings');
    }
};
