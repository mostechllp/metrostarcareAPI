<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LeaveRequestsSeeder extends Seeder
{
    /**
     * Seed the `leave_requests` table (13 rows).
     */
    public function run(): void
    {
        $rows = [
            ['id' => 1, 'employee_id' => 30, 'leave_type_id' => 1, 'start_date' => '2026-10-13', 'end_date' => '2026-10-15', 'session1' => 'morning', 'session2' => 'afternoon', 'reason' => 'saaaaaaaaa', 'duration_days' => 3, 'claim_salary' => 0, 'document' => null, 'status' => 'approved', 'approved_by' => 1, 'admin_remark' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-10-03 11:26:26', 'updated_at' => '2026-10-03 11:26:29', 'deleted_at' => null],
            ['id' => 2, 'employee_id' => 30, 'leave_type_id' => 1, 'start_date' => '2026-10-24', 'end_date' => '2026-10-24', 'session1' => 'morning', 'session2' => 'morning', 'reason' => 'yyyyyyyyyyyyyy', 'duration_days' => 1, 'claim_salary' => 0, 'document' => null, 'status' => 'rejected', 'approved_by' => 1, 'admin_remark' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-10-03 11:26:51', 'updated_at' => '2026-10-03 11:42:09', 'deleted_at' => null],
            ['id' => 3, 'employee_id' => 30, 'leave_type_id' => 5, 'start_date' => '2026-10-25', 'end_date' => '2026-10-26', 'session1' => 'morning', 'session2' => 'morning', 'reason' => 'yyyyyyyyyyyyyy (Auto-split LOP)', 'duration_days' => 0.5, 'claim_salary' => 0, 'document' => null, 'status' => 'rejected', 'approved_by' => 1, 'admin_remark' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-10-03 11:26:51', 'updated_at' => '2026-10-03 11:42:13', 'deleted_at' => null],
            ['id' => 4, 'employee_id' => 30, 'leave_type_id' => 1, 'start_date' => '2026-10-24', 'end_date' => '2026-10-24', 'session1' => 'morning', 'session2' => 'morning', 'reason' => 'eeeeeeeeeeeeeeeee', 'duration_days' => 1, 'claim_salary' => 0, 'document' => null, 'status' => 'pending', 'approved_by' => null, 'admin_remark' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-10-03 11:44:36', 'updated_at' => '2026-10-03 11:44:36', 'deleted_at' => null],
            ['id' => 5, 'employee_id' => 30, 'leave_type_id' => 5, 'start_date' => '2026-10-26', 'end_date' => '2026-10-26', 'session1' => 'morning', 'session2' => 'morning', 'reason' => 'eeeeeeeeeeeeeeeee (Auto-split LOP)', 'duration_days' => 0.5, 'claim_salary' => 0, 'document' => null, 'status' => 'pending', 'approved_by' => null, 'admin_remark' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-10-03 11:44:36', 'updated_at' => '2026-10-03 11:44:36', 'deleted_at' => null],
            ['id' => 6, 'employee_id' => 30, 'leave_type_id' => 1, 'start_date' => '2026-10-31', 'end_date' => '2026-10-31', 'session1' => 'morning', 'session2' => 'afternoon', 'reason' => 'sssssssssss', 'duration_days' => 1, 'claim_salary' => 0, 'document' => null, 'status' => 'pending', 'approved_by' => null, 'admin_remark' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-10-03 12:44:40', 'updated_at' => '2026-10-03 12:44:40', 'deleted_at' => null],
            ['id' => 7, 'employee_id' => 30, 'leave_type_id' => 5, 'start_date' => '2026-11-02', 'end_date' => '2026-11-04', 'session1' => 'morning', 'session2' => 'afternoon', 'reason' => 'sssssssssss (Auto-split LOP)', 'duration_days' => 3, 'claim_salary' => 0, 'document' => null, 'status' => 'pending', 'approved_by' => null, 'admin_remark' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-10-03 12:44:40', 'updated_at' => '2026-10-03 12:44:40', 'deleted_at' => null],
            ['id' => 8, 'employee_id' => 30, 'leave_type_id' => 5, 'start_date' => '2026-11-11', 'end_date' => '2026-11-13', 'session1' => 'morning', 'session2' => 'afternoon', 'reason' => 'kmml,kkkkkkkkkkkkk', 'duration_days' => 3, 'claim_salary' => 0, 'document' => null, 'status' => 'pending', 'approved_by' => null, 'admin_remark' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-10-03 12:47:23', 'updated_at' => '2026-10-03 12:47:23', 'deleted_at' => null],
            ['id' => 9, 'employee_id' => 30, 'leave_type_id' => 1, 'start_date' => '2026-10-20', 'end_date' => '2026-10-20', 'session1' => 'morning', 'session2' => 'afternoon', 'reason' => 'eeceeceeececec', 'duration_days' => 1, 'claim_salary' => 0, 'document' => null, 'status' => 'pending', 'approved_by' => null, 'admin_remark' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-10-03 12:51:12', 'updated_at' => '2026-10-03 12:51:12', 'deleted_at' => null],
            ['id' => 10, 'employee_id' => 30, 'leave_type_id' => 5, 'start_date' => '2026-10-21', 'end_date' => '2026-10-21', 'session1' => 'morning', 'session2' => 'morning', 'reason' => 'eeceeceeececec (Auto-split LOP)', 'duration_days' => 0.5, 'claim_salary' => 0, 'document' => null, 'status' => 'pending', 'approved_by' => null, 'admin_remark' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-10-03 12:51:12', 'updated_at' => '2026-10-03 12:51:12', 'deleted_at' => null],
            ['id' => 11, 'employee_id' => 124, 'leave_type_id' => 5, 'start_date' => '2026-11-28', 'end_date' => '2026-11-28', 'session1' => 'morning', 'session2' => 'morning', 'reason' => 'sick sick sick sick (LOP)', 'duration_days' => 0.5, 'claim_salary' => 0, 'document' => null, 'status' => 'pending', 'approved_by' => null, 'admin_remark' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-11-28 06:27:21', 'updated_at' => '2026-11-28 06:27:21', 'deleted_at' => null],
            ['id' => 12, 'employee_id' => 126, 'leave_type_id' => 5, 'start_date' => '2026-11-28', 'end_date' => '2026-11-28', 'session1' => 'afternoon', 'session2' => 'afternoon', 'reason' => 'test test test test (LOP)', 'duration_days' => 0.5, 'claim_salary' => 0, 'document' => null, 'status' => 'pending', 'approved_by' => null, 'admin_remark' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-11-28 06:40:13', 'updated_at' => '2026-11-28 06:43:03', 'deleted_at' => '2026-11-28 06:43:03'],
            ['id' => 13, 'employee_id' => 126, 'leave_type_id' => 5, 'start_date' => '2026-11-28', 'end_date' => '2026-11-28', 'session1' => 'afternoon', 'session2' => 'afternoon', 'reason' => 'sick sick sick sick (LOP)', 'duration_days' => 0.5, 'claim_salary' => 0, 'document' => null, 'status' => 'pending', 'approved_by' => null, 'admin_remark' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-11-28 06:43:47', 'updated_at' => '2026-11-28 06:43:47', 'deleted_at' => null],
        ];

        foreach (array_chunk($rows, 100) as $chunk) {
            DB::table('leave_requests')->insert($chunk);
        }
    }
}
