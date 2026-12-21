<?php

namespace Database\Seeders;

use App\Models\LeavePolicy;
use App\Models\LeaveType;
use Illuminate\Database\Seeder;

class LeavePriorNoticePolicySeeder extends Seeder
{
    /**
     * Configure default prior-notice & cutoff rules for Annual Leave,
     * Paid Holiday Leave (PH Availing), and Emergency Leave.
     *
     * Idempotent: safe to run repeatedly on an already-seeded database.
     */
    public function run(): void
    {
        $rules = [
            'annual leave' => [
                'min_notice_months' => 3,
                'min_notice_days' => null,
                'cutoff_hours_before_shift' => null,
                'annual_allocation' => 18.00,
            ],
            'paid holiday leave' => [
                'min_notice_months' => null,
                'min_notice_days' => 7,
                'cutoff_hours_before_shift' => null,
                'annual_allocation' => 0.00,
            ],
            'emergency leave' => [
                'min_notice_months' => null,
                'min_notice_days' => null,
                'cutoff_hours_before_shift' => 1,
                'annual_allocation' => 0.00,
            ],
        ];

        foreach ($rules as $nameLower => $config) {
            $leaveType = LeaveType::whereRaw('LOWER(name) = ?', [$nameLower])->first();
            if (!$leaveType) {
                continue;
            }

            $policy = LeavePolicy::where('leave_type_id', $leaveType->id)->first();
            if ($policy) {
                $policy->update([
                    'min_notice_months' => $config['min_notice_months'],
                    'min_notice_days' => $config['min_notice_days'],
                    'cutoff_hours_before_shift' => $config['cutoff_hours_before_shift'],
                ]);
            } else {
                LeavePolicy::create([
                    'leave_type_id' => $leaveType->id,
                    'annual_allocation' => $config['annual_allocation'],
                    'enable_accrual' => false,
                    'accrual_type' => null,
                    'accrual_days' => null,
                    'apply_during_probation' => true,
                    'probation_action' => null,
                    'release_after_probation' => false,
                    'enable_carry_forward' => false,
                    'unlimited_carry_forward' => false,
                    'maximum_carry_forward' => null,
                    'min_notice_months' => $config['min_notice_months'],
                    'min_notice_days' => $config['min_notice_days'],
                    'cutoff_hours_before_shift' => $config['cutoff_hours_before_shift'],
                    'status' => true,
                ]);
            }
        }
    }
}
