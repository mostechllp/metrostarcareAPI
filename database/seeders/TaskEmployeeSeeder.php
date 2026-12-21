<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TaskEmployeeSeeder extends Seeder
{
    /**
     * Seed the `task_employee` table (51 rows).
     */
    public function run(): void
    {
        $rows = [
            ['id' => 1, 'task_id' => 1, 'employee_id' => 4, 'status' => 'assigned', 'created_at' => null, 'updated_at' => null],
            ['id' => 2, 'task_id' => 2, 'employee_id' => 4, 'status' => 'assigned', 'created_at' => null, 'updated_at' => null],
            ['id' => 3, 'task_id' => 3, 'employee_id' => 4, 'status' => 'assigned', 'created_at' => null, 'updated_at' => null],
            ['id' => 4, 'task_id' => 4, 'employee_id' => 4, 'status' => 'assigned', 'created_at' => null, 'updated_at' => null],
            ['id' => 5, 'task_id' => 5, 'employee_id' => 4, 'status' => 'assigned', 'created_at' => null, 'updated_at' => null],
            ['id' => 6, 'task_id' => 6, 'employee_id' => 2, 'status' => 'assigned', 'created_at' => null, 'updated_at' => null],
            ['id' => 7, 'task_id' => 7, 'employee_id' => 4, 'status' => 'assigned', 'created_at' => null, 'updated_at' => null],
            ['id' => 8, 'task_id' => 8, 'employee_id' => 4, 'status' => 'in_progress', 'created_at' => '2026-07-13 10:48:54', 'updated_at' => '2026-07-13 12:13:34'],
            ['id' => 15, 'task_id' => 14, 'employee_id' => 2, 'status' => 'on_hold', 'created_at' => '2026-07-27 15:45:06', 'updated_at' => '2026-08-03 11:31:07'],
            ['id' => 16, 'task_id' => 13, 'employee_id' => 4, 'status' => 'assigned', 'created_at' => '2026-07-28 16:55:29', 'updated_at' => '2026-07-28 16:55:29'],
            ['id' => 17, 'task_id' => 12, 'employee_id' => 5, 'status' => 'assigned', 'created_at' => '2026-07-28 16:56:33', 'updated_at' => '2026-07-28 16:56:33'],
            ['id' => 18, 'task_id' => 11, 'employee_id' => 10, 'status' => 'assigned', 'created_at' => '2026-07-28 16:56:58', 'updated_at' => '2026-07-28 16:56:58'],
            ['id' => 19, 'task_id' => 10, 'employee_id' => 6, 'status' => 'assigned', 'created_at' => '2026-07-28 16:57:26', 'updated_at' => '2026-07-28 16:57:26'],
            ['id' => 20, 'task_id' => 9, 'employee_id' => 3, 'status' => 'assigned', 'created_at' => '2026-07-28 16:57:56', 'updated_at' => '2026-07-28 16:57:56'],
            ['id' => 21, 'task_id' => 15, 'employee_id' => 2, 'status' => 'in_progress', 'created_at' => '2026-07-29 10:52:03', 'updated_at' => '2026-07-29 10:54:48'],
            ['id' => 22, 'task_id' => 16, 'employee_id' => 2, 'status' => 'in_progress', 'created_at' => '2026-07-29 10:56:58', 'updated_at' => '2026-07-29 10:57:20'],
            ['id' => 23, 'task_id' => 17, 'employee_id' => 2, 'status' => 'on_hold', 'created_at' => '2026-07-29 10:58:30', 'updated_at' => '2026-07-29 11:02:09'],
            ['id' => 24, 'task_id' => 18, 'employee_id' => 2, 'status' => 'assigned', 'created_at' => '2026-07-29 12:46:49', 'updated_at' => '2026-07-29 13:22:25'],
            ['id' => 25, 'task_id' => 19, 'employee_id' => 2, 'status' => 'assigned', 'created_at' => '2026-07-29 13:24:20', 'updated_at' => '2026-07-29 13:33:39'],
            ['id' => 26, 'task_id' => 20, 'employee_id' => 3, 'status' => 'assigned', 'created_at' => '2026-07-30 11:00:09', 'updated_at' => '2026-08-03 12:44:05'],
            ['id' => 27, 'task_id' => 21, 'employee_id' => 2, 'status' => 'assigned', 'created_at' => '2026-07-30 11:22:18', 'updated_at' => '2026-07-30 11:22:18'],
            ['id' => 28, 'task_id' => 21, 'employee_id' => 4, 'status' => 'assigned', 'created_at' => '2026-07-30 11:22:18', 'updated_at' => '2026-07-30 11:22:18'],
            ['id' => 29, 'task_id' => 21, 'employee_id' => 5, 'status' => 'assigned', 'created_at' => '2026-07-30 11:22:18', 'updated_at' => '2026-07-30 11:22:18'],
            ['id' => 30, 'task_id' => 22, 'employee_id' => 6, 'status' => null, 'created_at' => '2026-07-30 11:25:44', 'updated_at' => '2026-07-30 12:33:27'],
            ['id' => 31, 'task_id' => 22, 'employee_id' => 7, 'status' => null, 'created_at' => '2026-07-30 11:25:44', 'updated_at' => '2026-07-30 12:33:27'],
            ['id' => 32, 'task_id' => 22, 'employee_id' => 8, 'status' => null, 'created_at' => '2026-07-30 12:33:27', 'updated_at' => '2026-07-30 12:33:27'],
            ['id' => 33, 'task_id' => 14, 'employee_id' => 4, 'status' => 'in_progress', 'created_at' => '2026-07-30 12:33:42', 'updated_at' => '2026-07-30 12:49:49'],
            ['id' => 34, 'task_id' => 14, 'employee_id' => 5, 'status' => 'assigned', 'created_at' => '2026-07-30 12:48:11', 'updated_at' => '2026-07-30 12:49:22'],
            ['id' => 35, 'task_id' => 14, 'employee_id' => 28, 'status' => 'assigned', 'created_at' => '2026-07-30 12:49:22', 'updated_at' => '2026-07-30 12:49:22'],
            ['id' => 36, 'task_id' => 23, 'employee_id' => 2, 'status' => 'in_progress', 'created_at' => '2026-08-03 11:13:50', 'updated_at' => '2026-08-03 11:31:16'],
            ['id' => 37, 'task_id' => 24, 'employee_id' => 4, 'status' => 'assigned', 'created_at' => '2026-08-03 11:34:05', 'updated_at' => '2026-08-03 11:34:25'],
            ['id' => 38, 'task_id' => 24, 'employee_id' => 5, 'status' => 'assigned', 'created_at' => '2026-08-03 11:34:05', 'updated_at' => '2026-08-03 11:34:25'],
            ['id' => 39, 'task_id' => 24, 'employee_id' => 2, 'status' => 'assigned', 'created_at' => '2026-08-03 11:34:25', 'updated_at' => '2026-08-03 11:34:25'],
            ['id' => 40, 'task_id' => 24, 'employee_id' => 10, 'status' => 'assigned', 'created_at' => '2026-08-03 11:34:25', 'updated_at' => '2026-08-03 11:34:25'],
            ['id' => 41, 'task_id' => 25, 'employee_id' => 2, 'status' => 'completed', 'created_at' => '2026-08-03 12:43:12', 'updated_at' => '2026-08-03 12:43:33'],
            ['id' => 42, 'task_id' => 26, 'employee_id' => 2, 'status' => 'completed', 'created_at' => '2026-08-03 13:03:38', 'updated_at' => '2026-08-03 13:10:42'],
            ['id' => 43, 'task_id' => 26, 'employee_id' => 4, 'status' => 'completed', 'created_at' => '2026-08-03 13:03:38', 'updated_at' => '2026-08-03 13:10:42'],
            ['id' => 44, 'task_id' => 27, 'employee_id' => 4, 'status' => 'on_hold', 'created_at' => '2026-08-03 13:06:05', 'updated_at' => '2026-08-03 13:08:46'],
            ['id' => 45, 'task_id' => 28, 'employee_id' => 4, 'status' => 'in_progress', 'created_at' => '2026-08-03 13:13:40', 'updated_at' => '2026-08-03 13:23:15'],
            ['id' => 46, 'task_id' => 28, 'employee_id' => 2, 'status' => 'completed', 'created_at' => '2026-08-03 13:13:40', 'updated_at' => '2026-08-03 13:15:35'],
            ['id' => 47, 'task_id' => 29, 'employee_id' => 2, 'status' => 'in_progress', 'created_at' => '2026-08-03 13:14:43', 'updated_at' => '2026-08-03 13:16:17'],
            ['id' => 48, 'task_id' => 30, 'employee_id' => 4, 'status' => 'completed', 'created_at' => '2026-08-03 13:20:10', 'updated_at' => '2026-08-03 13:20:33'],
            ['id' => 49, 'task_id' => 31, 'employee_id' => 2, 'status' => 'completed', 'created_at' => '2026-08-03 13:22:31', 'updated_at' => '2026-08-03 13:22:55'],
            ['id' => 50, 'task_id' => 31, 'employee_id' => 4, 'status' => 'in_progress', 'created_at' => '2026-08-03 13:22:31', 'updated_at' => '2026-08-03 13:23:13'],
            ['id' => 51, 'task_id' => 32, 'employee_id' => 2, 'status' => 'assigned', 'created_at' => '2026-08-03 14:04:12', 'updated_at' => '2026-08-03 14:04:17'],
            ['id' => 52, 'task_id' => 33, 'employee_id' => 6, 'status' => 'assigned', 'created_at' => '2026-08-03 14:08:17', 'updated_at' => '2026-08-03 14:08:17'],
            ['id' => 53, 'task_id' => 34, 'employee_id' => 2, 'status' => 'assigned', 'created_at' => '2026-08-03 14:09:32', 'updated_at' => '2026-08-03 14:10:11'],
            ['id' => 54, 'task_id' => 35, 'employee_id' => 30, 'status' => 'on_hold', 'created_at' => '2026-08-18 13:04:26', 'updated_at' => '2026-08-18 13:05:10'],
            ['id' => 55, 'task_id' => 36, 'employee_id' => 35, 'status' => 'completed', 'created_at' => '2026-09-11 10:57:53', 'updated_at' => '2026-09-11 15:33:49'],
            ['id' => 56, 'task_id' => 37, 'employee_id' => 35, 'status' => 'assigned', 'created_at' => '2026-09-21 17:20:58', 'updated_at' => '2026-09-21 17:20:58'],
            ['id' => 57, 'task_id' => 37, 'employee_id' => 36, 'status' => 'in_progress', 'created_at' => '2026-09-21 17:20:58', 'updated_at' => '2026-09-21 17:21:09'],
        ];

        foreach (array_chunk($rows, 100) as $chunk) {
            DB::table('task_employee')->insert($chunk);
        }
    }
}
