<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DesignationsSeeder extends Seeder
{
    /**
     * Seed the `designations` table (40 rows).
     */
    public function run(): void
    {
        $rows = [
            ['id' => 1, 'name' => 'Chief Executive Officer (CEO)', 'default_punch_access' => 1, 'created_by' => 1, 'deleted_by' => null, 'created_at' => '2026-06-08 01:17:46', 'updated_at' => '2026-06-08 01:17:46', 'deleted_at' => null],
            ['id' => 2, 'name' => 'Chief Technology Officer (CTO)', 'default_punch_access' => 1, 'created_by' => 1, 'deleted_by' => null, 'created_at' => '2026-06-08 01:17:46', 'updated_at' => '2026-06-08 01:17:46', 'deleted_at' => null],
            ['id' => 3, 'name' => 'Chief Operating Officer (COO)', 'default_punch_access' => 1, 'created_by' => 1, 'deleted_by' => null, 'created_at' => '2026-06-08 01:17:46', 'updated_at' => '2026-06-08 01:17:46', 'deleted_at' => null],
            ['id' => 4, 'name' => 'Director of Engineering', 'default_punch_access' => 1, 'created_by' => 1, 'deleted_by' => null, 'created_at' => '2026-06-08 01:17:46', 'updated_at' => '2026-06-08 01:17:46', 'deleted_at' => null],
            ['id' => 5, 'name' => 'Engineering Manager', 'default_punch_access' => 1, 'created_by' => 1, 'deleted_by' => null, 'created_at' => '2026-06-08 01:17:46', 'updated_at' => '2026-06-08 01:17:46', 'deleted_at' => null],
            ['id' => 6, 'name' => 'Project Manager', 'default_punch_access' => 1, 'created_by' => 1, 'deleted_by' => null, 'created_at' => '2026-06-08 01:17:46', 'updated_at' => '2026-06-08 01:17:46', 'deleted_at' => null],
            ['id' => 7, 'name' => 'Product Manager', 'default_punch_access' => 1, 'created_by' => 1, 'deleted_by' => null, 'created_at' => '2026-06-08 01:17:46', 'updated_at' => '2026-06-08 01:17:46', 'deleted_at' => null],
            ['id' => 8, 'name' => 'Team Lead', 'default_punch_access' => 1, 'created_by' => 1, 'deleted_by' => null, 'created_at' => '2026-06-08 01:17:46', 'updated_at' => '2026-06-08 01:17:46', 'deleted_at' => null],
            ['id' => 9, 'name' => 'Senior Software Engineer', 'default_punch_access' => 0, 'created_by' => 1, 'deleted_by' => null, 'created_at' => '2026-06-08 01:17:46', 'updated_at' => '2026-06-08 01:17:46', 'deleted_at' => null],
            ['id' => 10, 'name' => 'Software Engineer', 'default_punch_access' => 0, 'created_by' => 1, 'deleted_by' => null, 'created_at' => '2026-06-08 01:17:46', 'updated_at' => '2026-06-08 01:17:46', 'deleted_at' => null],
            ['id' => 11, 'name' => 'Junior Software Engineer', 'default_punch_access' => 0, 'created_by' => 1, 'deleted_by' => null, 'created_at' => '2026-06-08 01:17:46', 'updated_at' => '2026-06-08 01:17:46', 'deleted_at' => null],
            ['id' => 12, 'name' => 'Senior Frontend Developer', 'default_punch_access' => 0, 'created_by' => 1, 'deleted_by' => null, 'created_at' => '2026-06-08 01:17:46', 'updated_at' => '2026-06-08 01:17:46', 'deleted_at' => null],
            ['id' => 13, 'name' => 'Frontend Developer', 'default_punch_access' => 0, 'created_by' => 1, 'deleted_by' => null, 'created_at' => '2026-06-08 01:17:46', 'updated_at' => '2026-06-08 01:17:46', 'deleted_at' => null],
            ['id' => 14, 'name' => 'Senior Backend Developer', 'default_punch_access' => 0, 'created_by' => 1, 'deleted_by' => null, 'created_at' => '2026-06-08 01:17:46', 'updated_at' => '2026-06-08 01:17:46', 'deleted_at' => null],
            ['id' => 15, 'name' => 'Backend Developer', 'default_punch_access' => 0, 'created_by' => 1, 'deleted_by' => null, 'created_at' => '2026-06-08 01:17:46', 'updated_at' => '2026-06-08 01:17:46', 'deleted_at' => null],
            ['id' => 16, 'name' => 'Full Stack Developer', 'default_punch_access' => 0, 'created_by' => 1, 'deleted_by' => null, 'created_at' => '2026-06-08 01:17:46', 'updated_at' => '2026-06-08 01:17:46', 'deleted_at' => null],
            ['id' => 17, 'name' => 'Mobile App Developer', 'default_punch_access' => 0, 'created_by' => 1, 'deleted_by' => null, 'created_at' => '2026-06-08 01:17:46', 'updated_at' => '2026-06-08 01:17:46', 'deleted_at' => null],
            ['id' => 18, 'name' => 'UI/UX Designer', 'default_punch_access' => 0, 'created_by' => 1, 'deleted_by' => null, 'created_at' => '2026-06-08 01:17:46', 'updated_at' => '2026-06-08 01:17:46', 'deleted_at' => null],
            ['id' => 19, 'name' => 'Graphic Designer', 'default_punch_access' => 0, 'created_by' => 1, 'deleted_by' => null, 'created_at' => '2026-06-08 01:17:46', 'updated_at' => '2026-06-08 01:17:46', 'deleted_at' => null],
            ['id' => 20, 'name' => 'QA Lead', 'default_punch_access' => 0, 'created_by' => 1, 'deleted_by' => null, 'created_at' => '2026-06-08 01:17:46', 'updated_at' => '2026-06-08 01:17:46', 'deleted_at' => null],
            ['id' => 21, 'name' => 'QA Engineer', 'default_punch_access' => 0, 'created_by' => 1, 'deleted_by' => null, 'created_at' => '2026-06-08 01:17:46', 'updated_at' => '2026-06-08 01:17:46', 'deleted_at' => null],
            ['id' => 22, 'name' => 'Software Tester', 'default_punch_access' => 0, 'created_by' => 1, 'deleted_by' => null, 'created_at' => '2026-06-08 01:17:46', 'updated_at' => '2026-06-08 01:17:46', 'deleted_at' => null],
            ['id' => 23, 'name' => 'DevOps Engineer', 'default_punch_access' => 0, 'created_by' => 1, 'deleted_by' => null, 'created_at' => '2026-06-08 01:17:46', 'updated_at' => '2026-06-08 01:17:46', 'deleted_at' => null],
            ['id' => 24, 'name' => 'Cloud Engineer', 'default_punch_access' => 0, 'created_by' => 1, 'deleted_by' => null, 'created_at' => '2026-06-08 01:17:46', 'updated_at' => '2026-06-08 01:17:46', 'deleted_at' => null],
            ['id' => 25, 'name' => 'System Administrator', 'default_punch_access' => 0, 'created_by' => 1, 'deleted_by' => null, 'created_at' => '2026-06-08 01:17:46', 'updated_at' => '2026-06-08 01:17:46', 'deleted_at' => null],
            ['id' => 26, 'name' => 'Business Analyst', 'default_punch_access' => 0, 'created_by' => 1, 'deleted_by' => null, 'created_at' => '2026-06-08 01:17:46', 'updated_at' => '2026-06-08 01:17:46', 'deleted_at' => null],
            ['id' => 27, 'name' => 'Technical Support Engineer', 'default_punch_access' => 0, 'created_by' => 1, 'deleted_by' => null, 'created_at' => '2026-06-08 01:17:46', 'updated_at' => '2026-06-08 01:17:46', 'deleted_at' => null],
            ['id' => 28, 'name' => 'Digital Marketing Executive', 'default_punch_access' => 0, 'created_by' => 1, 'deleted_by' => null, 'created_at' => '2026-06-08 01:17:46', 'updated_at' => '2026-06-08 01:17:46', 'deleted_at' => null],
            ['id' => 29, 'name' => 'SEO Specialist', 'default_punch_access' => 0, 'created_by' => 1, 'deleted_by' => null, 'created_at' => '2026-06-08 01:17:46', 'updated_at' => '2026-06-08 01:17:46', 'deleted_at' => null],
            ['id' => 30, 'name' => 'Content Creator', 'default_punch_access' => 0, 'created_by' => 1, 'deleted_by' => null, 'created_at' => '2026-06-08 01:17:46', 'updated_at' => '2026-06-08 01:17:46', 'deleted_at' => null],
            ['id' => 31, 'name' => 'HR Manager', 'default_punch_access' => 0, 'created_by' => 1, 'deleted_by' => null, 'created_at' => '2026-06-08 01:17:46', 'updated_at' => '2026-06-08 01:17:46', 'deleted_at' => null],
            ['id' => 32, 'name' => 'HR Executive', 'default_punch_access' => 0, 'created_by' => 1, 'deleted_by' => null, 'created_at' => '2026-06-08 01:17:46', 'updated_at' => '2026-06-08 01:17:46', 'deleted_at' => null],
            ['id' => 33, 'name' => 'Finance Manager', 'default_punch_access' => 0, 'created_by' => 1, 'deleted_by' => null, 'created_at' => '2026-06-08 01:17:46', 'updated_at' => '2026-06-08 01:17:46', 'deleted_at' => null],
            ['id' => 34, 'name' => 'Accountant', 'default_punch_access' => 0, 'created_by' => 1, 'deleted_by' => null, 'created_at' => '2026-06-08 01:17:46', 'updated_at' => '2026-06-08 01:17:46', 'deleted_at' => null],
            ['id' => 35, 'name' => 'Administrative Officer', 'default_punch_access' => 0, 'created_by' => 1, 'deleted_by' => null, 'created_at' => '2026-06-08 01:17:46', 'updated_at' => '2026-06-08 01:17:46', 'deleted_at' => null],
            ['id' => 36, 'name' => 'Business Development', 'default_punch_access' => 0, 'created_by' => null, 'deleted_by' => null, 'created_at' => null, 'updated_at' => '2026-07-09 18:23:01', 'deleted_at' => null],
            ['id' => 37, 'name' => 'Performance Marketing Specialist', 'default_punch_access' => 0, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-01 12:38:42', 'updated_at' => '2026-07-09 18:22:54', 'deleted_at' => null],
            ['id' => 38, 'name' => 'Product Engineer', 'default_punch_access' => 0, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-09 18:22:24', 'updated_at' => '2026-07-09 18:22:24', 'deleted_at' => null],
            ['id' => 39, 'name' => 'cc', 'default_punch_access' => 0, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-10-01 09:23:21', 'updated_at' => '2026-10-01 09:23:21', 'deleted_at' => null],
            ['id' => 40, 'name' => 'yyyyu', 'default_punch_access' => 0, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-10-01 10:35:26', 'updated_at' => '2026-10-01 10:35:26', 'deleted_at' => null],
        ];

        foreach (array_chunk($rows, 100) as $chunk) {
            DB::table('designations')->insert($chunk);
        }
    }
}
