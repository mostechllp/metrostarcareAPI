<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LeavePoliciesSeeder extends Seeder
{
    /**
     * Seed the `leave_policies` table (1 rows).
     */
    public function run(): void
    {
        $rows = [
            ['id' => 1, 'leave_type_id' => 1, 'annual_allocation' => '18.00', 'enable_accrual' => 1, 'accrual_type' => 'monthly', 'accrual_days' => '1.50', 'apply_during_probation' => 1, 'probation_action' => 'hold', 'release_after_probation' => 1, 'enable_carry_forward' => 1, 'unlimited_carry_forward' => 1, 'maximum_carry_forward' => null, 'status' => 1, 'created_at' => '2026-09-24 13:36:13', 'updated_at' => '2026-09-24 13:36:26'],
        ];

        foreach (array_chunk($rows, 100) as $chunk) {
            DB::table('leave_policies')->insert($chunk);
        }
    }
}
