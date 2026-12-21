<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AttendanceRequestsSeeder extends Seeder
{
    /**
     * Seed the `attendance_requests` table (13 rows).
     */
    public function run(): void
    {
        $rows = [
            ['id' => 1, 'employee_id' => 1, 'type' => 'missed_punch_in', 'request_date' => '2026-07-17', 'request_time' => '13:57:00', 'reason' => 'hgfhgdgfdgf', 'status' => 'rejected', 'created_at' => '2026-07-17 16:57:24', 'updated_at' => '2026-07-23 13:34:56'],
            ['id' => 3, 'employee_id' => 4, 'type' => 'late_check_in', 'request_date' => '2026-07-24', 'request_time' => '14:51:00', 'reason' => 'sick', 'status' => 'approved', 'created_at' => '2026-07-23 10:47:15', 'updated_at' => '2026-07-23 12:20:41'],
            ['id' => 4, 'employee_id' => 27, 'type' => 'early_check_in', 'request_date' => '2026-07-24', 'request_time' => '08:00:00', 'reason' => 'I need to logout early', 'status' => 'approved', 'created_at' => '2026-07-23 11:59:28', 'updated_at' => '2026-07-23 12:20:25'],
            ['id' => 17, 'employee_id' => 4, 'type' => 'missed_punch_in', 'request_date' => '2026-07-22', 'request_time' => '14:51:00', 'reason' => 'jgfutfy', 'status' => 'rejected', 'created_at' => '2026-07-23 13:50:12', 'updated_at' => '2026-07-23 13:50:53'],
            ['id' => 18, 'employee_id' => 30, 'type' => 'early_check_in', 'request_date' => '2026-08-20', 'request_time' => '15:57:00', 'reason' => 'rrrrrrrrrrrrrr', 'status' => 'pending', 'created_at' => '2026-08-28 15:54:55', 'updated_at' => '2026-08-28 15:54:55'],
            ['id' => 19, 'employee_id' => 2, 'type' => 'early_check_in', 'request_date' => '2026-09-13', 'request_time' => '09:57:00', 'reason' => 'dcdvddv', 'status' => 'pending', 'created_at' => '2026-09-12 09:54:10', 'updated_at' => '2026-09-12 09:54:10'],
            ['id' => 20, 'employee_id' => 2, 'type' => 'early_check_out', 'request_date' => '2026-11-01', 'request_time' => '15:38:00', 'reason' => 'cdcsc', 'status' => 'pending', 'created_at' => '2026-11-02 09:08:30', 'updated_at' => '2026-11-02 09:08:30'],
            ['id' => 21, 'employee_id' => 106, 'type' => 'late_check_in', 'request_date' => '2026-11-24', 'request_time' => '15:41:26', 'reason' => 'sick sck', 'status' => 'approved', 'created_at' => '2026-11-24 11:41:26', 'updated_at' => '2026-11-24 11:43:46'],
            ['id' => 22, 'employee_id' => 107, 'type' => 'late_check_in', 'request_date' => '2026-11-25', 'request_time' => '15:28:29', 'reason' => 'sick sick sick', 'status' => 'approved', 'created_at' => '2026-11-25 11:28:29', 'updated_at' => '2026-11-25 11:40:02'],
            ['id' => 23, 'employee_id' => 109, 'type' => 'late_check_in', 'request_date' => '2026-11-25', 'request_time' => '16:58:40', 'reason' => 'testing late punchin', 'status' => 'approved', 'created_at' => '2026-11-25 12:58:40', 'updated_at' => '2026-11-25 13:00:48'],
            ['id' => 24, 'employee_id' => 114, 'type' => 'late_check_in', 'request_date' => '2026-11-26', 'request_time' => '14:29:43', 'reason' => 'late arrival testing', 'status' => 'approved', 'created_at' => '2026-11-26 10:29:43', 'updated_at' => '2026-11-26 10:43:00'],
            ['id' => 25, 'employee_id' => 121, 'type' => 'late_check_in', 'request_date' => '2026-11-26', 'request_time' => '16:44:19', 'reason' => 'testing late arrival', 'status' => 'approved', 'created_at' => '2026-11-26 12:44:19', 'updated_at' => '2026-11-26 12:52:14'],
            ['id' => 26, 'employee_id' => 124, 'type' => 'late_check_in', 'request_date' => '2026-11-28', 'request_time' => '10:08:33', 'reason' => 'testing late punch in', 'status' => 'approved', 'created_at' => '2026-11-28 06:08:33', 'updated_at' => '2026-11-28 06:10:16'],
        ];

        foreach (array_chunk($rows, 100) as $chunk) {
            DB::table('attendance_requests')->insert($chunk);
        }
    }
}
