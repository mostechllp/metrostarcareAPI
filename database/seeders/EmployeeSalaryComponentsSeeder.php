<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EmployeeSalaryComponentsSeeder extends Seeder
{
    /**
     * Seed the `employee_salary_components` table (65 rows).
     */
    public function run(): void
    {
        $rows = [
            ['id' => 301, 'employee_id' => 30, 'component_name' => 'Basic Salary', 'value' => '10000.00', 'created_at' => '2026-09-02 12:00:07', 'updated_at' => '2026-09-02 12:00:07'],
            ['id' => 302, 'employee_id' => 30, 'component_name' => 'Housing Allowance', 'value' => '4000.00', 'created_at' => '2026-09-02 12:00:07', 'updated_at' => '2026-09-02 12:00:07'],
            ['id' => 303, 'employee_id' => 30, 'component_name' => 'Transport Allowance', 'value' => '1000.00', 'created_at' => '2026-09-02 12:00:07', 'updated_at' => '2026-09-02 12:00:07'],
            ['id' => 304, 'employee_id' => 30, 'component_name' => 'Other Allowance', 'value' => '500.00', 'created_at' => '2026-09-02 12:00:07', 'updated_at' => '2026-09-02 12:00:07'],
            ['id' => 305, 'employee_id' => 31, 'component_name' => 'testing', 'value' => '250.00', 'created_at' => '2026-09-02 17:43:26', 'updated_at' => '2026-09-02 17:51:27'],
            ['id' => 307, 'employee_id' => 2, 'component_name' => 'Basic', 'value' => '10000.00', 'created_at' => '2026-09-02 17:57:05', 'updated_at' => '2026-09-04 12:00:53'],
            ['id' => 308, 'employee_id' => 2, 'component_name' => 'Allowance', 'value' => '2500.00', 'created_at' => '2026-09-02 17:58:02', 'updated_at' => '2026-09-03 12:59:56'],
            ['id' => 309, 'employee_id' => 3, 'component_name' => 'Basic', 'value' => '1000.00', 'created_at' => '2026-09-04 11:16:26', 'updated_at' => '2026-09-04 11:16:26'],
            ['id' => 310, 'employee_id' => 3, 'component_name' => 'Allowance', 'value' => '5000.00', 'created_at' => '2026-09-05 10:54:59', 'updated_at' => '2026-09-05 10:54:59'],
            ['id' => 311, 'employee_id' => 35, 'component_name' => 'basic', 'value' => '20000.00', 'created_at' => '2026-09-11 11:16:43', 'updated_at' => '2026-09-11 11:16:43'],
            ['id' => 312, 'employee_id' => 50, 'component_name' => 'ffff', 'value' => '44.00', 'created_at' => '2026-09-18 10:01:08', 'updated_at' => '2026-09-18 10:01:08'],
            ['id' => 313, 'employee_id' => 51, 'component_name' => 'nnnnnnnn', 'value' => '7777.00', 'created_at' => '2026-09-18 12:49:41', 'updated_at' => '2026-09-18 12:49:41'],
            ['id' => 314, 'employee_id' => 52, 'component_name' => 'Basic', 'value' => '30000.00', 'created_at' => '2026-09-18 13:17:13', 'updated_at' => '2026-09-18 13:17:13'],
            ['id' => 315, 'employee_id' => 53, 'component_name' => 'Basic Salary', 'value' => '30000.00', 'created_at' => '2026-09-18 13:30:10', 'updated_at' => '2026-09-18 13:30:10'],
            ['id' => 316, 'employee_id' => 55, 'component_name' => 'Basic Salary', 'value' => '10000.00', 'created_at' => '2026-09-18 14:50:12', 'updated_at' => '2026-09-18 14:50:12'],
            ['id' => 317, 'employee_id' => 56, 'component_name' => 'Basic', 'value' => '10000.00', 'created_at' => '2026-09-18 16:16:36', 'updated_at' => '2026-09-18 16:16:36'],
            ['id' => 318, 'employee_id' => 56, 'component_name' => 'Allowance', 'value' => '3000.00', 'created_at' => '2026-09-18 16:16:36', 'updated_at' => '2026-09-18 16:16:36'],
            ['id' => 319, 'employee_id' => 57, 'component_name' => 'nnn', 'value' => '77.00', 'created_at' => '2026-09-18 16:24:06', 'updated_at' => '2026-09-18 16:24:06'],
            ['id' => 320, 'employee_id' => 58, 'component_name' => 'vvvv', 'value' => '44.00', 'created_at' => '2026-09-18 17:18:09', 'updated_at' => '2026-09-18 17:18:09'],
            ['id' => 321, 'employee_id' => 59, 'component_name' => 'www', 'value' => '22.00', 'created_at' => '2026-09-19 11:46:29', 'updated_at' => '2026-09-19 11:46:29'],
            ['id' => 322, 'employee_id' => 7, 'component_name' => 'basic', 'value' => '10000.00', 'created_at' => '2026-09-21 09:35:22', 'updated_at' => '2026-09-22 10:29:38'],
            ['id' => 323, 'employee_id' => 60, 'component_name' => 'basic', 'value' => '122.00', 'created_at' => '2026-09-21 09:40:36', 'updated_at' => '2026-09-21 09:40:36'],
            ['id' => 324, 'employee_id' => 61, 'component_name' => 'Salary', 'value' => '100.00', 'created_at' => '2026-09-21 10:01:42', 'updated_at' => '2026-09-21 10:01:42'],
            ['id' => 325, 'employee_id' => 62, 'component_name' => 'salary', 'value' => '100.00', 'created_at' => '2026-09-21 10:04:29', 'updated_at' => '2026-09-21 10:04:29'],
            ['id' => 326, 'employee_id' => 63, 'component_name' => 'cccc', 'value' => '111.00', 'created_at' => '2026-09-21 11:33:16', 'updated_at' => '2026-09-21 11:33:16'],
            ['id' => 328, 'employee_id' => 64, 'component_name' => 'wwww', 'value' => '22.00', 'created_at' => '2026-09-21 11:54:06', 'updated_at' => '2026-09-21 11:54:06'],
            ['id' => 329, 'employee_id' => 64, 'component_name' => 'xxxx', 'value' => '22.00', 'created_at' => '2026-09-21 11:54:06', 'updated_at' => '2026-09-21 11:54:06'],
            ['id' => 330, 'employee_id' => 66, 'component_name' => 'sss', 'value' => '123.00', 'created_at' => '2026-09-21 12:30:27', 'updated_at' => '2026-09-21 12:30:27'],
            ['id' => 331, 'employee_id' => 67, 'component_name' => 'dddd', 'value' => '33.00', 'created_at' => '2026-09-21 13:51:41', 'updated_at' => '2026-09-21 13:51:41'],
            ['id' => 332, 'employee_id' => 68, 'component_name' => 'Basic', 'value' => '25000.00', 'created_at' => '2026-09-21 16:29:50', 'updated_at' => '2026-09-21 16:29:50'],
            ['id' => 333, 'employee_id' => 68, 'component_name' => 'Hosuing', 'value' => '3000.00', 'created_at' => '2026-09-21 16:29:50', 'updated_at' => '2026-09-21 16:29:50'],
            ['id' => 334, 'employee_id' => 69, 'component_name' => 'basic', 'value' => '20000.00', 'created_at' => '2026-09-21 16:39:33', 'updated_at' => '2026-09-21 16:39:33'],
            ['id' => 335, 'employee_id' => 69, 'component_name' => 'housing', 'value' => '3000.00', 'created_at' => '2026-09-21 16:39:33', 'updated_at' => '2026-09-21 16:39:33'],
            ['id' => 336, 'employee_id' => 36, 'component_name' => 'Basic', 'value' => '25000.00', 'created_at' => '2026-09-21 17:23:11', 'updated_at' => '2026-09-21 17:27:58'],
            ['id' => 337, 'employee_id' => 70, 'component_name' => 'dddd', 'value' => '22.00', 'created_at' => '2026-09-22 10:20:24', 'updated_at' => '2026-09-22 10:20:24'],
            ['id' => 338, 'employee_id' => 4, 'component_name' => 'Basic', 'value' => '15000.00', 'created_at' => '2026-09-22 10:28:39', 'updated_at' => '2026-09-22 10:28:39'],
            ['id' => 339, 'employee_id' => 4, 'component_name' => 'Allowance', 'value' => '2000.00', 'created_at' => '2026-09-22 10:28:53', 'updated_at' => '2026-09-22 10:28:53'],
            ['id' => 345, 'employee_id' => 10, 'component_name' => 'Basic', 'value' => '15000.00', 'created_at' => '2026-09-22 10:30:52', 'updated_at' => '2026-09-22 10:30:52'],
            ['id' => 350, 'employee_id' => 28, 'component_name' => 'Basic', 'value' => '10000.00', 'created_at' => '2026-09-22 10:32:34', 'updated_at' => '2026-09-22 10:32:34'],
            ['id' => 351, 'employee_id' => 35, 'component_name' => 'Transportation', 'value' => '2000.00', 'created_at' => '2026-09-22 10:33:08', 'updated_at' => '2026-09-22 10:33:08'],
            ['id' => 352, 'employee_id' => 72, 'component_name' => 'dddd', 'value' => '22.00', 'created_at' => '2026-09-22 10:59:36', 'updated_at' => '2026-09-22 10:59:36'],
            ['id' => 353, 'employee_id' => 74, 'component_name' => 'vvv', 'value' => '44.00', 'created_at' => '2026-09-22 11:03:06', 'updated_at' => '2026-09-22 11:03:06'],
            ['id' => 356, 'employee_id' => 75, 'component_name' => 'Basic', 'value' => '18000.00', 'created_at' => '2026-09-22 12:49:39', 'updated_at' => '2026-09-22 12:49:39'],
            ['id' => 357, 'employee_id' => 75, 'component_name' => 'Allowance', 'value' => '10000.00', 'created_at' => '2026-09-22 12:49:39', 'updated_at' => '2026-09-22 12:49:39'],
            ['id' => 358, 'employee_id' => 89, 'component_name' => 'dddd', 'value' => '11.00', 'created_at' => '2026-09-22 14:39:49', 'updated_at' => '2026-09-22 14:39:49'],
            ['id' => 360, 'employee_id' => 77, 'component_name' => 'Basic', 'value' => '1000.00', 'created_at' => '2026-09-22 15:00:02', 'updated_at' => '2026-09-22 15:00:02'],
            ['id' => 361, 'employee_id' => 77, 'component_name' => 'Allowance', 'value' => '800.00', 'created_at' => '2026-09-22 15:00:02', 'updated_at' => '2026-09-22 15:00:02'],
            ['id' => 362, 'employee_id' => 91, 'component_name' => 'vvv', 'value' => '33.00', 'created_at' => '2026-09-22 16:00:43', 'updated_at' => '2026-09-22 16:00:43'],
            ['id' => 363, 'employee_id' => 92, 'component_name' => 'vbvvb', 'value' => '22.00', 'created_at' => '2026-09-23 17:12:56', 'updated_at' => '2026-09-23 17:12:56'],
            ['id' => 364, 'employee_id' => 93, 'component_name' => 'ww', 'value' => '2222.00', 'created_at' => '2026-09-23 17:16:18', 'updated_at' => '2026-09-23 17:16:18'],
            ['id' => 365, 'employee_id' => 94, 'component_name' => 'b cfbf', 'value' => '333.00', 'created_at' => '2026-09-23 17:20:01', 'updated_at' => '2026-09-23 17:20:01'],
            ['id' => 366, 'employee_id' => 95, 'component_name' => 'hhhh', 'value' => '66.00', 'created_at' => '2026-09-23 17:22:47', 'updated_at' => '2026-09-23 17:22:47'],
            ['id' => 367, 'employee_id' => 96, 'component_name' => 'ss', 'value' => '22.00', 'created_at' => '2026-09-23 17:26:22', 'updated_at' => '2026-09-23 17:26:22'],
            ['id' => 368, 'employee_id' => 99, 'component_name' => 'cccc', 'value' => '555.00', 'created_at' => '2026-10-01 10:22:46', 'updated_at' => '2026-10-01 10:22:46'],
            ['id' => 369, 'employee_id' => 102, 'component_name' => 'cd', 'value' => '3333.00', 'created_at' => '2026-10-03 13:06:03', 'updated_at' => '2026-10-03 13:06:03'],
            ['id' => 370, 'employee_id' => 116, 'component_name' => 'basic', 'value' => '10000.00', 'created_at' => '2026-11-26 10:56:50', 'updated_at' => '2026-11-26 10:56:50'],
            ['id' => 371, 'employee_id' => 117, 'component_name' => '1000', 'value' => '1000.00', 'created_at' => '2026-11-26 11:20:24', 'updated_at' => '2026-11-26 11:20:24'],
            ['id' => 372, 'employee_id' => 118, 'component_name' => 'test', 'value' => '34456.00', 'created_at' => '2026-11-26 11:27:47', 'updated_at' => '2026-11-26 11:27:47'],
            ['id' => 373, 'employee_id' => 120, 'component_name' => 'test', 'value' => '2222.00', 'created_at' => '2026-11-26 11:44:28', 'updated_at' => '2026-11-26 11:44:28'],
            ['id' => 374, 'employee_id' => 122, 'component_name' => 'test', 'value' => '5655665.00', 'created_at' => '2026-11-26 11:54:49', 'updated_at' => '2026-11-26 11:54:49'],
            ['id' => 375, 'employee_id' => 123, 'component_name' => 'test', 'value' => '5600.00', 'created_at' => '2026-11-26 12:56:21', 'updated_at' => '2026-11-26 12:56:21'],
            ['id' => 376, 'employee_id' => 125, 'component_name' => 'test', 'value' => '4555.00', 'created_at' => '2026-11-28 03:57:29', 'updated_at' => '2026-11-28 03:57:29'],
            ['id' => 377, 'employee_id' => 126, 'component_name' => 'test', 'value' => '34455.00', 'created_at' => '2026-11-28 06:12:34', 'updated_at' => '2026-11-28 06:12:34'],
            ['id' => 378, 'employee_id' => 127, 'component_name' => 'Basic', 'value' => '30000.00', 'created_at' => '2026-12-07 08:47:48', 'updated_at' => '2026-12-07 08:47:48'],
            ['id' => 379, 'employee_id' => 127, 'component_name' => 'Housing', 'value' => '6000.00', 'created_at' => '2026-12-07 08:47:48', 'updated_at' => '2026-12-07 08:47:48'],
        ];

        foreach (array_chunk($rows, 100) as $chunk) {
            DB::table('employee_salary_components')->insert($chunk);
        }
    }
}
