<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolesSeeder extends Seeder
{
    /**
     * Seed the `roles` table (10 rows).
     */
    public function run(): void
    {
        $rows = [
            ['id' => 1, 'name' => 'Super Admin', 'guard_name' => 'api', 'description' => 'Full access to all modules and system settings', 'status' => 'active', 'created_at' => '2026-06-03 13:00:28', 'updated_at' => '2026-06-03 13:00:28'],
            ['id' => 2, 'name' => 'Sub Admin', 'guard_name' => 'api', 'description' => 'Administrative access to all system modules', 'status' => 'active', 'created_at' => '2026-06-03 13:00:28', 'updated_at' => '2026-06-03 13:00:28'],
            ['id' => 3, 'name' => 'HR Manager', 'guard_name' => 'api', 'description' => 'Manage leaves, payroll, documents & onboarding', 'status' => 'active', 'created_at' => '2026-06-03 13:00:28', 'updated_at' => '2026-06-03 13:00:28'],
            ['id' => 4, 'name' => 'Department Head', 'guard_name' => 'api', 'description' => 'Manage department staff, attendance & reports', 'status' => 'active', 'created_at' => '2026-06-03 13:00:28', 'updated_at' => '2026-06-03 13:00:28'],
            ['id' => 5, 'name' => 'Employee', 'guard_name' => 'api', 'description' => 'Standard staff access — self-service only', 'status' => 'active', 'created_at' => '2026-06-03 13:00:28', 'updated_at' => '2026-06-03 13:00:28'],
            ['id' => 6, 'name' => 'Task Manager', 'guard_name' => 'api', 'description' => 'Managing all the tasks assigned to the employees', 'status' => 'active', 'created_at' => '2026-07-28 17:00:23', 'updated_at' => '2026-07-28 17:00:23'],
            ['id' => 7, 'name' => 'Task Employee', 'guard_name' => 'api', 'description' => 'Employee who see their task', 'status' => 'active', 'created_at' => '2026-07-28 17:13:17', 'updated_at' => '2026-07-28 17:13:17'],
            ['id' => 8, 'name' => 'cdd', 'guard_name' => 'api', 'description' => null, 'status' => 'active', 'created_at' => '2026-10-01 10:36:12', 'updated_at' => '2026-10-01 10:36:12'],
            ['id' => 9, 'name' => 'CRM Tester', 'guard_name' => 'api', 'description' => null, 'status' => 'active', 'created_at' => '2026-10-20 14:12:08', 'updated_at' => '2026-10-20 14:12:08'],
            ['id' => 10, 'name' => 'accounts', 'guard_name' => 'api', 'description' => null, 'status' => 'active', 'created_at' => '2026-11-10 08:47:11', 'updated_at' => '2026-11-10 08:47:11'],
        ];

        foreach (array_chunk($rows, 100) as $chunk) {
            DB::table('roles')->insert($chunk);
        }
    }
}
