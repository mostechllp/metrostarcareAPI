<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LeaveAllocationsSeeder extends Seeder
{
    /**
     * Seed the `leave_allocations` table (22 rows).
     */
    public function run(): void
    {
        $rows = [
            ['id' => 12, 'employee_id' => 10, 'leave_type_id' => 1, 'year' => '2026', 'allocated_days' => '13.50', 'created_at' => '2026-06-09 08:02:33', 'updated_at' => '2026-11-30 18:25:03'],
            ['id' => 15, 'employee_id' => 3, 'leave_type_id' => 1, 'year' => '2026', 'allocated_days' => '10.50', 'created_at' => '2026-06-09 08:25:35', 'updated_at' => '2026-11-30 18:25:03'],
            ['id' => 16, 'employee_id' => 7, 'leave_type_id' => 1, 'year' => '2026', 'allocated_days' => '15.00', 'created_at' => '2026-06-17 17:24:58', 'updated_at' => '2026-10-01 00:05:02'],
            ['id' => 18, 'employee_id' => 4, 'leave_type_id' => 1, 'year' => '2026', 'allocated_days' => '12.00', 'created_at' => '2026-06-17 17:25:13', 'updated_at' => '2026-11-30 18:25:03'],
            ['id' => 20, 'employee_id' => 6, 'leave_type_id' => 1, 'year' => '2026', 'allocated_days' => '0.00', 'created_at' => '2026-06-17 17:25:13', 'updated_at' => '2026-06-17 17:25:13'],
            ['id' => 24, 'employee_id' => 2, 'leave_type_id' => 1, 'year' => '2026', 'allocated_days' => '16.50', 'created_at' => '2026-06-17 18:45:08', 'updated_at' => '2026-11-30 18:25:03'],
            ['id' => 25, 'employee_id' => 23, 'leave_type_id' => 1, 'year' => '2026', 'allocated_days' => '0.00', 'created_at' => '2026-07-22 15:02:05', 'updated_at' => '2026-07-22 15:02:05'],
            ['id' => 27, 'employee_id' => 31, 'leave_type_id' => 1, 'year' => '2026', 'allocated_days' => '0.00', 'created_at' => '2026-08-21 15:33:00', 'updated_at' => '2026-08-21 15:33:00'],
            ['id' => 28, 'employee_id' => 35, 'leave_type_id' => 1, 'year' => '2026', 'allocated_days' => '6.00', 'created_at' => '2026-09-11 11:07:51', 'updated_at' => '2026-11-30 18:25:03'],
            ['id' => 29, 'employee_id' => 30, 'leave_type_id' => 1, 'year' => '2026', 'allocated_days' => '7.00', 'created_at' => '2026-09-19 10:16:54', 'updated_at' => '2026-11-30 18:25:03'],
            ['id' => 30, 'employee_id' => 36, 'leave_type_id' => 1, 'year' => '2026', 'allocated_days' => '2.50', 'created_at' => '2026-09-21 17:02:00', 'updated_at' => '2026-10-01 00:05:02'],
            ['id' => 31, 'employee_id' => 1, 'leave_type_id' => 1, 'year' => '2026', 'allocated_days' => '0.00', 'created_at' => '2026-09-24 13:36:25', 'updated_at' => '2026-09-24 15:20:07'],
            ['id' => 37, 'employee_id' => 28, 'leave_type_id' => 1, 'year' => '2026', 'allocated_days' => '9.00', 'created_at' => '2026-09-24 13:36:25', 'updated_at' => '2026-11-30 18:25:03'],
            ['id' => 38, 'employee_id' => 56, 'leave_type_id' => 1, 'year' => '2026', 'allocated_days' => '3.50', 'created_at' => '2026-09-24 13:36:25', 'updated_at' => '2026-11-30 18:25:03'],
            ['id' => 39, 'employee_id' => 72, 'leave_type_id' => 1, 'year' => '2026', 'allocated_days' => '2.50', 'created_at' => '2026-09-24 13:36:25', 'updated_at' => '2026-10-01 00:05:02'],
            ['id' => 40, 'employee_id' => 7, 'leave_type_id' => 1, 'year' => '2025', 'allocated_days' => '1.50', 'created_at' => '2026-09-24 16:39:06', 'updated_at' => '2026-09-25 12:57:03'],
            ['id' => 41, 'employee_id' => 2, 'leave_type_id' => 1, 'year' => '2025', 'allocated_days' => '1.50', 'created_at' => '2026-09-24 16:39:06', 'updated_at' => '2026-09-25 12:57:03'],
            ['id' => 42, 'employee_id' => 77, 'leave_type_id' => 1, 'year' => '2026', 'allocated_days' => '3.00', 'created_at' => '2026-10-31 18:25:03', 'updated_at' => '2026-11-30 18:25:03'],
            ['id' => 43, 'employee_id' => 103, 'leave_type_id' => 1, 'year' => '2026', 'allocated_days' => '2.00', 'created_at' => '2026-10-31 18:25:03', 'updated_at' => '2026-11-30 18:25:03'],
            ['id' => 44, 'employee_id' => 104, 'leave_type_id' => 1, 'year' => '2026', 'allocated_days' => '1.00', 'created_at' => '2026-11-30 18:25:03', 'updated_at' => '2026-11-30 18:25:03'],
            ['id' => 45, 'employee_id' => 124, 'leave_type_id' => 1, 'year' => '2026', 'allocated_days' => '1.00', 'created_at' => '2026-11-30 18:25:03', 'updated_at' => '2026-11-30 18:25:03'],
            ['id' => 46, 'employee_id' => 126, 'leave_type_id' => 1, 'year' => '2026', 'allocated_days' => '1.00', 'created_at' => '2026-11-30 18:25:03', 'updated_at' => '2026-11-30 18:25:03'],
        ];

        foreach (array_chunk($rows, 100) as $chunk) {
            DB::table('leave_allocations')->insert($chunk);
        }
    }
}
