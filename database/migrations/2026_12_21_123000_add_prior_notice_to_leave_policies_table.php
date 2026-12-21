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
        Schema::table('leave_policies', function (Blueprint $table) {
            if (!Schema::hasColumn('leave_policies', 'min_notice_months')) {
                $table->unsignedTinyInteger('min_notice_months')
                    ->nullable()
                    ->default(null)
                    ->after('maximum_carry_forward');
            }

            if (!Schema::hasColumn('leave_policies', 'min_notice_days')) {
                $table->unsignedSmallInteger('min_notice_days')
                    ->nullable()
                    ->default(null)
                    ->after('min_notice_months');
            }

            if (!Schema::hasColumn('leave_policies', 'cutoff_hours_before_shift')) {
                $table->unsignedTinyInteger('cutoff_hours_before_shift')
                    ->nullable()
                    ->default(null)
                    ->after('min_notice_days');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('leave_policies', function (Blueprint $table) {
            $cols = [];
            foreach (['min_notice_months', 'min_notice_days', 'cutoff_hours_before_shift'] as $col) {
                if (Schema::hasColumn('leave_policies', $col)) {
                    $cols[] = $col;
                }
            }
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
