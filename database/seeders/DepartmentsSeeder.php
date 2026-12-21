<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DepartmentsSeeder extends Seeder
{
    /**
     * Seed the `departments` table (11 rows).
     */
    public function run(): void
    {
        $rows = [
            ['id' => 1, 'name' => 'Web Development', 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-03 13:00:28', 'updated_at' => '2026-06-03 13:00:28', 'deleted_at' => null],
            ['id' => 2, 'name' => 'SEO', 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-03 13:00:28', 'updated_at' => '2026-06-03 13:00:28', 'deleted_at' => null],
            ['id' => 3, 'name' => 'Graphic Designing', 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-03 13:00:28', 'updated_at' => '2026-06-03 13:00:28', 'deleted_at' => null],
            ['id' => 4, 'name' => 'Project Management', 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-03 13:00:28', 'updated_at' => '2026-06-03 13:00:28', 'deleted_at' => null],
            ['id' => 5, 'name' => 'HR', 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-03 13:00:28', 'updated_at' => '2026-06-03 13:00:28', 'deleted_at' => null],
            ['id' => 6, 'name' => 'Sales & Marketing', 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-03 13:00:28', 'updated_at' => '2026-06-03 13:00:28', 'deleted_at' => null],
            ['id' => 7, 'name' => 'Content Development', 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-03 13:00:28', 'updated_at' => '2026-06-03 13:00:28', 'deleted_at' => null],
            ['id' => 8, 'name' => 'Business Development', 'created_by' => null, 'deleted_by' => null, 'created_at' => null, 'updated_at' => null, 'deleted_at' => null],
            ['id' => 10, 'name' => 'Digital Marketing', 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-01 12:39:23', 'updated_at' => '2026-07-01 12:39:23', 'deleted_at' => null],
            ['id' => 11, 'name' => 'hh', 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-10-01 09:23:29', 'updated_at' => '2026-10-01 09:23:29', 'deleted_at' => null],
            ['id' => 12, 'name' => 'yy', 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-10-01 10:35:20', 'updated_at' => '2026-10-01 10:35:20', 'deleted_at' => null],
        ];

        foreach (array_chunk($rows, 100) as $chunk) {
            DB::table('departments')->insert($chunk);
        }
    }
}
