<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OffboardingAccessRemovalsSeeder extends Seeder
{
    /**
     * Seed the `offboarding_access_removals` table (3 rows).
     */
    public function run(): void
    {
        $rows = [
            ['id' => 3, 'offboarding_id' => 5, 'hrms_access_revoke' => 1, 'deactivate_company_email' => 1, 'other_access' => null, 'notes' => 'Removed all access', 'created_at' => '2026-09-16 18:11:02', 'updated_at' => '2026-09-17 13:27:31'],
            ['id' => 7, 'offboarding_id' => 22, 'hrms_access_revoke' => 1, 'deactivate_company_email' => 1, 'other_access' => null, 'notes' => null, 'created_at' => '2026-09-17 14:10:02', 'updated_at' => '2026-09-17 14:10:10'],
            ['id' => 11, 'offboarding_id' => 30, 'hrms_access_revoke' => 1, 'deactivate_company_email' => 0, 'other_access' => null, 'notes' => null, 'created_at' => '2026-09-22 11:19:13', 'updated_at' => '2026-09-22 11:19:13'],
        ];

        foreach (array_chunk($rows, 100) as $chunk) {
            DB::table('offboarding_access_removals')->insert($chunk);
        }
    }
}
