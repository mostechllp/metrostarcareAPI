<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('leave_requests', function (Blueprint $table) {
            if (!Schema::hasColumn('leave_requests', 'is_lop')) {
                $table->boolean('is_lop')->default(false)->after('claim_salary');
            }
            if (!Schema::hasColumn('leave_requests', 'split_group_id')) {
                $table->string('split_group_id', 64)->nullable()->index()->after('is_lop');
            }
        });
    }

    public function down(): void
    {
        Schema::table('leave_requests', function (Blueprint $table) {
            if (Schema::hasColumn('leave_requests', 'split_group_id')) {
                $table->dropIndex(['split_group_id']);
                $table->dropColumn('split_group_id');
            }
            if (Schema::hasColumn('leave_requests', 'is_lop')) {
                $table->dropColumn('is_lop');
            }
        });
    }
};
