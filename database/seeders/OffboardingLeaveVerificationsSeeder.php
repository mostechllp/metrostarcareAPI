<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OffboardingLeaveVerificationsSeeder extends Seeder
{
    /**
     * Seed the `offboarding_leave_verifications` table (4 rows).
     */
    public function run(): void
    {
        $rows = [
            ['id' => 1, 'offboarding_id' => 7, 'leave_history_verified' => 1, 'process_for_encashment' => 0, 'remarks' => null, 'created_at' => '2026-09-15 17:33:25', 'updated_at' => '2026-09-15 17:33:25'],
            ['id' => 4, 'offboarding_id' => 5, 'leave_history_verified' => 1, 'process_for_encashment' => 0, 'remarks' => null, 'created_at' => '2026-09-16 18:10:40', 'updated_at' => '2026-09-16 18:10:40'],
            ['id' => 10, 'offboarding_id' => 22, 'leave_history_verified' => 1, 'process_for_encashment' => 1, 'remarks' => 'lllll', 'created_at' => '2026-09-17 14:09:46', 'updated_at' => '2026-09-17 14:09:46'],
            ['id' => 14, 'offboarding_id' => 30, 'leave_history_verified' => 1, 'process_for_encashment' => 1, 'remarks' => null, 'created_at' => '2026-09-22 11:19:07', 'updated_at' => '2026-09-22 11:19:07'],
        ];

        foreach (array_chunk($rows, 100) as $chunk) {
            DB::table('offboarding_leave_verifications')->insert($chunk);
        }
    }
}
