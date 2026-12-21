<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OffboardingHandoversSeeder extends Seeder
{
    /**
     * Seed the `offboarding_handovers` table (7 rows).
     */
    public function run(): void
    {
        $rows = [
            ['id' => 1, 'offboarding_id' => 1, 'task_and_projects' => 1, 'files_and_contents' => 1, 'reporting_manager_confirmation' => 0, 'notes' => 'All ongoing projects and required files have been handed over.', 'created_at' => '2026-09-11 12:41:09', 'updated_at' => '2026-09-11 12:41:09'],
            ['id' => 2, 'offboarding_id' => 4, 'task_and_projects' => 1, 'files_and_contents' => 1, 'reporting_manager_confirmation' => 1, 'notes' => null, 'created_at' => '2026-09-11 13:58:24', 'updated_at' => '2026-09-11 13:58:24'],
            ['id' => 3, 'offboarding_id' => 5, 'task_and_projects' => 1, 'files_and_contents' => 1, 'reporting_manager_confirmation' => 1, 'notes' => null, 'created_at' => '2026-09-11 14:07:40', 'updated_at' => '2026-09-14 13:04:21'],
            ['id' => 5, 'offboarding_id' => 7, 'task_and_projects' => 1, 'files_and_contents' => 1, 'reporting_manager_confirmation' => 1, 'notes' => null, 'created_at' => '2026-09-15 16:21:00', 'updated_at' => '2026-09-15 16:21:00'],
            ['id' => 13, 'offboarding_id' => 22, 'task_and_projects' => 1, 'files_and_contents' => 1, 'reporting_manager_confirmation' => 0, 'notes' => null, 'created_at' => '2026-09-17 14:09:38', 'updated_at' => '2026-09-17 14:09:38'],
            ['id' => 20, 'offboarding_id' => 30, 'task_and_projects' => 0, 'files_and_contents' => 0, 'reporting_manager_confirmation' => 0, 'notes' => null, 'created_at' => '2026-09-22 11:19:00', 'updated_at' => '2026-09-22 11:19:00'],
            ['id' => 21, 'offboarding_id' => 31, 'task_and_projects' => 0, 'files_and_contents' => 0, 'reporting_manager_confirmation' => 0, 'notes' => null, 'created_at' => '2026-09-25 12:31:59', 'updated_at' => '2026-09-25 12:31:59'],
        ];

        foreach (array_chunk($rows, 100) as $chunk) {
            DB::table('offboarding_handovers')->insert($chunk);
        }
    }
}
