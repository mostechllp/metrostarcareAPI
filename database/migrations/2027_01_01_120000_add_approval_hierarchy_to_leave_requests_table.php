<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('leave_requests', function (Blueprint $table) {
            if (!Schema::hasColumn('leave_requests', 'approval_stage')) {
                $table->string('approval_stage')->default('pending_team_lead')->after('status');
            }
            if (!Schema::hasColumn('leave_requests', 'team_lead_id')) {
                $table->unsignedBigInteger('team_lead_id')->nullable()->after('approval_stage');
            }
            if (!Schema::hasColumn('leave_requests', 'team_lead_remark')) {
                $table->text('team_lead_remark')->nullable()->after('team_lead_id');
            }
            if (!Schema::hasColumn('leave_requests', 'team_lead_action_at')) {
                $table->timestamp('team_lead_action_at')->nullable()->after('team_lead_remark');
            }
            if (!Schema::hasColumn('leave_requests', 'manager_id')) {
                $table->unsignedBigInteger('manager_id')->nullable()->after('team_lead_action_at');
            }
            if (!Schema::hasColumn('leave_requests', 'manager_remark')) {
                $table->text('manager_remark')->nullable()->after('manager_id');
            }
            if (!Schema::hasColumn('leave_requests', 'manager_action_at')) {
                $table->timestamp('manager_action_at')->nullable()->after('manager_remark');
            }
        });
    }

    public function down(): void
    {
        Schema::table('leave_requests', function (Blueprint $table) {
            $cols = [
                'approval_stage',
                'team_lead_id',
                'team_lead_remark',
                'team_lead_action_at',
                'manager_id',
                'manager_remark',
                'manager_action_at',
            ];
            foreach ($cols as $col) {
                if (Schema::hasColumn('leave_requests', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
