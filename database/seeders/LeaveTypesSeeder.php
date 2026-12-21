<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LeaveTypesSeeder extends Seeder
{
    /**
     * Seed the `leave_types` table (3 rows).
     */
    public function run(): void
    {
        $rows = [
            ['id' => 1, 'name' => 'Annual Leave', 'status' => 1, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-09 13:29:19', 'updated_at' => '2026-09-24 11:52:49', 'deleted_at' => null],
            ['id' => 3, 'name' => 'Sick Leave', 'status' => 0, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-09-24 11:22:33', 'updated_at' => '2026-09-24 11:26:50', 'deleted_at' => null],
            ['id' => 5, 'name' => 'Loss Of Pay', 'status' => 1, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-09-25 10:43:00', 'updated_at' => '2026-09-25 10:43:00', 'deleted_at' => null],
        ];

        foreach (array_chunk($rows, 100) as $chunk) {
            DB::table('leave_types')->insert($chunk);
        }
    }
}
