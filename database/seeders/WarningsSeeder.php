<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WarningsSeeder extends Seeder
{
    /**
     * Seed the `warnings` table (9 rows).
     */
    public function run(): void
    {
        $rows = [
            ['id' => 1, 'employee_id' => 3, 'title' => 'verbal warning', 'subject' => 'late arrival', 'description' => 'Always late', 'attachment_path' => null, 'attachment_name' => '', 'status' => 'sent', 'issued_date' => '2026-09-15', 'created_by' => 1, 'email_sent_at' => '2026-09-16 14:40:20', 'created_at' => '2026-09-16 14:31:05', 'updated_at' => '2026-09-16 14:41:13', 'deleted_at' => '2026-09-16 14:41:13'],
            ['id' => 2, 'employee_id' => 2, 'title' => 'Verbal', 'subject' => 'Late arrivals', 'description' => 'Always late', 'attachment_path' => null, 'attachment_name' => '', 'status' => 'sent', 'issued_date' => '2026-09-16', 'created_by' => 1, 'email_sent_at' => '2026-09-17 10:20:08', 'created_at' => '2026-09-16 14:44:12', 'updated_at' => '2026-09-18 17:34:51', 'deleted_at' => '2026-09-18 17:34:51'],
            ['id' => 3, 'employee_id' => 2, 'title' => 'Verbal Warning', 'subject' => 'late arrival', 'description' => 'Always late', 'attachment_path' => null, 'attachment_name' => '', 'status' => 'sent', 'issued_date' => '2026-09-18', 'created_by' => 1, 'email_sent_at' => '2026-09-18 17:35:44', 'created_at' => '2026-09-18 17:34:35', 'updated_at' => '2026-09-19 10:26:52', 'deleted_at' => '2026-09-19 10:26:52'],
            ['id' => 4, 'employee_id' => 2, 'title' => 'Warning', 'subject' => 'repeated late arrival', 'description' => 'ddddddddddddd', 'attachment_path' => null, 'attachment_name' => '', 'status' => 'issued', 'issued_date' => '2026-09-19', 'created_by' => 1, 'email_sent_at' => null, 'created_at' => '2026-09-19 10:28:14', 'updated_at' => '2026-09-19 10:32:25', 'deleted_at' => '2026-09-19 10:32:25'],
            ['id' => 5, 'employee_id' => 2, 'title' => 'nnnnn', 'subject' => 'yyyyy', 'description' => 'yyyyyyy', 'attachment_path' => null, 'attachment_name' => '', 'status' => 'issued', 'issued_date' => '2026-09-19', 'created_by' => 1, 'email_sent_at' => null, 'created_at' => '2026-09-19 10:35:04', 'updated_at' => '2026-09-19 11:09:13', 'deleted_at' => '2026-09-19 11:09:13'],
            ['id' => 6, 'employee_id' => 3, 'title' => 'hhhh', 'subject' => 'fghgrh', 'description' => 'hhtththt', 'attachment_path' => 'warnings/attachments/vt5fxL8uIZpCuUWLn47SRw9nFJfEJaPdiqeVSx1H.png', 'attachment_name' => 'ChatGPT Image Sep 3, 2026, 10_38_12 AM.png', 'status' => 'issued', 'issued_date' => '2026-09-19', 'created_by' => 1, 'email_sent_at' => null, 'created_at' => '2026-09-19 11:19:17', 'updated_at' => '2026-09-19 11:19:17', 'deleted_at' => null],
            ['id' => 7, 'employee_id' => 3, 'title' => 'hhhh', 'subject' => 'fghgrh', 'description' => 'hhtththt', 'attachment_path' => 'warnings/attachments/Hq8D8RKAxAQVY6B2EcQUZx1p5eCmJJ6oAbEw32E5.png', 'attachment_name' => 'ChatGPT Image Sep 3, 2026, 10_38_12 AM.png', 'status' => 'issued', 'issued_date' => '2026-09-19', 'created_by' => 1, 'email_sent_at' => null, 'created_at' => '2026-09-19 11:26:51', 'updated_at' => '2026-09-19 11:26:51', 'deleted_at' => null],
            ['id' => 8, 'employee_id' => 36, 'title' => 'verbal', 'subject' => 'late arrival', 'description' => 'hhhhhhhhhhhhhhhhhhhhhh', 'attachment_path' => 'warnings/attachments/RbadFIcjWWtZeFrzpegx3e8mD9V58gZ3xEdusyzQ.jpg', 'attachment_name' => 'sm_5afb1035655ac.jpg', 'status' => 'issued', 'issued_date' => '2026-09-22', 'created_by' => 1, 'email_sent_at' => null, 'created_at' => '2026-09-22 09:54:36', 'updated_at' => '2026-09-22 09:54:36', 'deleted_at' => null],
            ['id' => 9, 'employee_id' => 2, 'title' => 'test warning', 'subject' => 'test', 'description' => 'jnnjjlnjnjnjnj', 'attachment_path' => null, 'attachment_name' => null, 'status' => 'issued', 'issued_date' => '2026-11-04', 'created_by' => 1, 'email_sent_at' => null, 'created_at' => '2026-11-04 06:22:01', 'updated_at' => '2026-11-04 06:22:01', 'deleted_at' => null],
        ];

        foreach (array_chunk($rows, 100) as $chunk) {
            DB::table('warnings')->insert($chunk);
        }
    }
}
