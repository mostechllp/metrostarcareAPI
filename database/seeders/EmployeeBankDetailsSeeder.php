<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EmployeeBankDetailsSeeder extends Seeder
{
    /**
     * Seed the `employee_bank_details` table (31 rows).
     */
    public function run(): void
    {
        $rows = [
            ['id' => 1, 'employee_id' => 2, 'bank_country' => 'India', 'bank_name' => 'Federal Bank', 'account_number' => '8790000001222', 'iban_number' => null, 'swift_code' => null, 'branch_name' => 'Kannur', 'ifsc_code' => 'FDRL0001111', 'created_at' => '2026-09-02 09:16:37', 'updated_at' => '2026-09-04 11:47:42'],
            ['id' => 3, 'employee_id' => 35, 'bank_country' => 'India', 'bank_name' => 'HDFC', 'account_number' => '12365478954', 'iban_number' => null, 'swift_code' => null, 'branch_name' => 'Kerala', 'ifsc_code' => 'HDFC0000JHGF', 'created_at' => '2026-09-11 11:17:04', 'updated_at' => '2026-09-11 11:17:04'],
            ['id' => 4, 'employee_id' => 50, 'bank_country' => 'India', 'bank_name' => 'fffff', 'account_number' => '44433333333333333', 'iban_number' => null, 'swift_code' => null, 'branch_name' => 'fffffffff', 'ifsc_code' => 'HDFC0000123', 'created_at' => '2026-09-18 10:01:34', 'updated_at' => '2026-09-18 10:01:34'],
            ['id' => 5, 'employee_id' => 51, 'bank_country' => 'India', 'bank_name' => 'hhhhhhhhhhhh', 'account_number' => 'yyyyyyyyyyyyyyyyyy', 'iban_number' => null, 'swift_code' => null, 'branch_name' => 'jjjjjj', 'ifsc_code' => 'HDFC0000123', 'created_at' => '2026-09-18 12:49:55', 'updated_at' => '2026-09-18 12:49:55'],
            ['id' => 6, 'employee_id' => 52, 'bank_country' => 'India', 'bank_name' => 'Federal', 'account_number' => '100000000000', 'iban_number' => null, 'swift_code' => null, 'branch_name' => 'Kannur', 'ifsc_code' => 'FDRL0001545', 'created_at' => '2026-09-18 13:17:34', 'updated_at' => '2026-09-18 13:17:34'],
            ['id' => 7, 'employee_id' => 53, 'bank_country' => 'India', 'bank_name' => 'Federal', 'account_number' => '1000000000', 'iban_number' => null, 'swift_code' => null, 'branch_name' => 'Kannur', 'ifsc_code' => 'FDRL0001111', 'created_at' => '2026-09-18 13:30:25', 'updated_at' => '2026-09-18 13:30:25'],
            ['id' => 8, 'employee_id' => 55, 'bank_country' => 'India', 'bank_name' => 'Federal', 'account_number' => '10000000000', 'iban_number' => null, 'swift_code' => null, 'branch_name' => 'Kannur', 'ifsc_code' => 'FDRL0001111', 'created_at' => '2026-09-18 14:50:33', 'updated_at' => '2026-09-18 14:50:33'],
            ['id' => 9, 'employee_id' => 56, 'bank_country' => 'India', 'bank_name' => 'SBI', 'account_number' => '234323432', 'iban_number' => null, 'swift_code' => null, 'branch_name' => 'Kozhikode', 'ifsc_code' => 'SBIN0543543', 'created_at' => '2026-09-18 16:16:59', 'updated_at' => '2026-09-18 16:16:59'],
            ['id' => 10, 'employee_id' => 57, 'bank_country' => 'India', 'bank_name' => 'jjjj', 'account_number' => '7777777777777', 'iban_number' => null, 'swift_code' => null, 'branch_name' => 'ggggg', 'ifsc_code' => 'HDFC0000123', 'created_at' => '2026-09-18 16:24:21', 'updated_at' => '2026-09-18 16:24:21'],
            ['id' => 11, 'employee_id' => 58, 'bank_country' => 'India', 'bank_name' => 'fffff', 'account_number' => '44444444444444', 'iban_number' => null, 'swift_code' => null, 'branch_name' => 'fff', 'ifsc_code' => 'HDFC0000123', 'created_at' => '2026-09-18 17:18:20', 'updated_at' => '2026-09-18 17:18:20'],
            ['id' => 12, 'employee_id' => 59, 'bank_country' => 'India', 'bank_name' => 'wwww', 'account_number' => '222222222222', 'iban_number' => null, 'swift_code' => null, 'branch_name' => 'dddddd', 'ifsc_code' => 'HDFC0000123', 'created_at' => '2026-09-19 11:46:42', 'updated_at' => '2026-09-19 11:46:42'],
            ['id' => 13, 'employee_id' => 61, 'bank_country' => 'UAE', 'bank_name' => 'Emirates', 'account_number' => '10000000000000000', 'iban_number' => 'AE000000000000111111111', 'swift_code' => 'DDJIEIKOWEK', 'branch_name' => null, 'ifsc_code' => null, 'created_at' => '2026-09-21 10:01:23', 'updated_at' => '2026-09-21 10:01:23'],
            ['id' => 14, 'employee_id' => 64, 'bank_country' => 'India', 'bank_name' => 'ssss', 'account_number' => '22222222222222', 'iban_number' => null, 'swift_code' => null, 'branch_name' => 'ddddd', 'ifsc_code' => 'HDFC0000123', 'created_at' => '2026-09-21 11:35:24', 'updated_at' => '2026-09-21 11:35:24'],
            ['id' => 15, 'employee_id' => 66, 'bank_country' => 'India', 'bank_name' => 'ggj', 'account_number' => '866783333333333', 'iban_number' => null, 'swift_code' => null, 'branch_name' => 'xxx', 'ifsc_code' => 'HDFC0000123', 'created_at' => '2026-09-21 12:31:32', 'updated_at' => '2026-09-21 12:31:32'],
            ['id' => 16, 'employee_id' => 67, 'bank_country' => 'India', 'bank_name' => 'jjj', 'account_number' => '777', 'iban_number' => null, 'swift_code' => null, 'branch_name' => null, 'ifsc_code' => 'MMMM', 'created_at' => '2026-09-21 14:23:48', 'updated_at' => '2026-09-21 14:23:48'],
            ['id' => 17, 'employee_id' => 68, 'bank_country' => 'India', 'bank_name' => 'HDFC', 'account_number' => '1010102585', 'iban_number' => null, 'swift_code' => null, 'branch_name' => 'Kochi', 'ifsc_code' => 'HDFC0000254', 'created_at' => '2026-09-21 16:29:45', 'updated_at' => '2026-09-21 16:29:45'],
            ['id' => 18, 'employee_id' => 69, 'bank_country' => 'India', 'bank_name' => 'HDFC', 'account_number' => '102345785ffff', 'iban_number' => null, 'swift_code' => null, 'branch_name' => 'Kochi', 'ifsc_code' => 'ssdfffffffffffffff', 'created_at' => '2026-09-21 16:39:58', 'updated_at' => '2026-09-21 17:26:10'],
            ['id' => 19, 'employee_id' => 36, 'bank_country' => 'India', 'bank_name' => 'HDFC', 'account_number' => 'ggggggggggggggg', 'iban_number' => null, 'swift_code' => null, 'branch_name' => 'ddd', 'ifsc_code' => 'EEEEEEEEEEEEEEE', 'created_at' => '2026-09-21 17:23:24', 'updated_at' => '2026-09-21 17:23:24'],
            ['id' => 20, 'employee_id' => 70, 'bank_country' => 'India', 'bank_name' => 'dddd', 'account_number' => '2222222222', 'iban_number' => null, 'swift_code' => null, 'branch_name' => 'xxxxxx', 'ifsc_code' => 'SSSSSSSSS', 'created_at' => '2026-09-22 10:21:08', 'updated_at' => '2026-09-22 10:21:08'],
            ['id' => 21, 'employee_id' => 3, 'bank_country' => 'India', 'bank_name' => 'SBI', 'account_number' => '65009898789', 'iban_number' => null, 'swift_code' => null, 'branch_name' => 'Kannur', 'ifsc_code' => 'SBIN0RES898', 'created_at' => '2026-09-22 13:05:00', 'updated_at' => '2026-09-22 13:05:00'],
            ['id' => 23, 'employee_id' => 99, 'bank_country' => 'India', 'bank_name' => 'uuuuu', 'account_number' => '666666666666', 'iban_number' => null, 'swift_code' => null, 'branch_name' => 'tt', 'ifsc_code' => 'HDFC0000123', 'created_at' => '2026-10-01 10:23:01', 'updated_at' => '2026-10-01 10:23:01'],
            ['id' => 24, 'employee_id' => 102, 'bank_country' => 'India', 'bank_name' => 'scsc', 'account_number' => 'wwwwwwwwwwwwww', 'iban_number' => null, 'swift_code' => null, 'branch_name' => 'dddddddd', 'ifsc_code' => 'HDFC0000123', 'created_at' => '2026-10-03 13:06:15', 'updated_at' => '2026-10-03 13:06:15'],
            ['id' => 25, 'employee_id' => 116, 'bank_country' => 'India', 'bank_name' => 'hdfc', 'account_number' => '10100023838333333', 'iban_number' => null, 'swift_code' => null, 'branch_name' => 'idukki', 'ifsc_code' => 'HDFC0000240', 'created_at' => '2026-11-26 10:58:35', 'updated_at' => '2026-11-26 10:58:35'],
            ['id' => 26, 'employee_id' => 117, 'bank_country' => 'India', 'bank_name' => 'HDFC', 'account_number' => '342342342343', 'iban_number' => null, 'swift_code' => null, 'branch_name' => 'sdfsdf', 'ifsc_code' => 'HDFC0000001', 'created_at' => '2026-11-26 11:20:21', 'updated_at' => '2026-11-26 11:20:21'],
            ['id' => 27, 'employee_id' => 118, 'bank_country' => 'India', 'bank_name' => 'hdfc', 'account_number' => '1010023374', 'iban_number' => null, 'swift_code' => null, 'branch_name' => 'test', 'ifsc_code' => 'HDFC0000240', 'created_at' => '2026-11-26 11:27:32', 'updated_at' => '2026-11-26 11:27:32'],
            ['id' => 28, 'employee_id' => 120, 'bank_country' => 'India', 'bank_name' => 'hdfc', 'account_number' => '1020237363', 'iban_number' => null, 'swift_code' => null, 'branch_name' => 'test', 'ifsc_code' => 'HDFC0000234', 'created_at' => '2026-11-26 11:44:47', 'updated_at' => '2026-11-26 11:44:47'],
            ['id' => 29, 'employee_id' => 122, 'bank_country' => 'India', 'bank_name' => 'hdfc', 'account_number' => '101003457', 'iban_number' => null, 'swift_code' => null, 'branch_name' => 'test', 'ifsc_code' => 'HDFC0000234', 'created_at' => '2026-11-26 11:55:20', 'updated_at' => '2026-11-26 11:55:20'],
            ['id' => 30, 'employee_id' => 123, 'bank_country' => 'India', 'bank_name' => 'Hdfc', 'account_number' => '101000234', 'iban_number' => null, 'swift_code' => null, 'branch_name' => 'test', 'ifsc_code' => 'HDFC0000238', 'created_at' => '2026-11-26 12:56:43', 'updated_at' => '2026-11-26 12:56:43'],
            ['id' => 31, 'employee_id' => 125, 'bank_country' => 'India', 'bank_name' => 'hdfc', 'account_number' => '102002303', 'iban_number' => null, 'swift_code' => null, 'branch_name' => 'test', 'ifsc_code' => 'HDFC0000234', 'created_at' => '2026-11-28 03:57:59', 'updated_at' => '2026-11-28 03:57:59'],
            ['id' => 32, 'employee_id' => 126, 'bank_country' => 'India', 'bank_name' => 'hdfc', 'account_number' => '101004545', 'iban_number' => null, 'swift_code' => null, 'branch_name' => 'tesr', 'ifsc_code' => 'HDFC0000655', 'created_at' => '2026-11-28 06:12:57', 'updated_at' => '2026-11-28 06:12:57'],
            ['id' => 33, 'employee_id' => 127, 'bank_country' => 'India', 'bank_name' => 'HDFC', 'account_number' => '102465898554', 'iban_number' => null, 'swift_code' => null, 'branch_name' => 'Kochi', 'ifsc_code' => 'HDFC0000459', 'created_at' => '2026-12-07 08:48:18', 'updated_at' => '2026-12-07 08:48:18'],
        ];

        foreach (array_chunk($rows, 100) as $chunk) {
            DB::table('employee_bank_details')->insert($chunk);
        }
    }
}
