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
        Schema::create('accounts_timesheet_comments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('time_log_id');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('user_name')->nullable();
            $table->text('comment');
            $table->timestamps();

            $table->index('time_log_id', 'accounts_timesheet_comments_time_log_id_foreign');
            $table->index('user_id', 'accounts_timesheet_comments_user_id_foreign');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accounts_timesheet_comments');
    }
};
