<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProjectEmailsSeeder extends Seeder
{
    /**
     * Seed the `project_emails` table (8 rows).
     */
    public function run(): void
    {
        $rows = [
            ['id' => 5, 'project_id' => 11, 'email_name' => 'info@mansar-med.com', 'purchase_date' => '2026-08-01', 'expiry_date' => '2027-08-01', 'created_at' => '2026-08-17 16:44:09', 'updated_at' => '2026-08-17 16:44:09'],
            ['id' => 6, 'project_id' => 11, 'email_name' => 'admin@mansar-med.com', 'purchase_date' => '2026-08-01', 'expiry_date' => '2027-08-01', 'created_at' => '2026-08-17 16:44:09', 'updated_at' => '2026-08-17 16:44:09'],
            ['id' => 8, 'project_id' => 13, 'email_name' => 'info@mansar-med.com', 'purchase_date' => '2026-08-01', 'expiry_date' => '2027-08-01', 'created_at' => '2026-08-17 16:59:14', 'updated_at' => '2026-08-17 16:59:14'],
            ['id' => 9, 'project_id' => 13, 'email_name' => 'admin@mansar-med.com', 'purchase_date' => '2026-08-01', 'expiry_date' => '2027-08-01', 'created_at' => '2026-08-17 16:59:14', 'updated_at' => '2026-08-17 16:59:14'],
            ['id' => 12, 'project_id' => 15, 'email_name' => 'hello@gmai.com', 'purchase_date' => '2026-08-17', 'expiry_date' => '2026-09-17', 'created_at' => '2026-08-17 17:18:20', 'updated_at' => '2026-08-17 17:18:20'],
            ['id' => 25, 'project_id' => 16, 'email_name' => 'hello@gmail.com', 'purchase_date' => '2026-08-17', 'expiry_date' => '2026-08-19', 'created_at' => '2026-08-17 17:35:42', 'updated_at' => '2026-08-17 17:35:42'],
            ['id' => 27, 'project_id' => 17, 'email_name' => 'hello@gmail.com', 'purchase_date' => '2026-08-17', 'expiry_date' => '2026-08-19', 'created_at' => '2026-08-17 17:48:10', 'updated_at' => '2026-08-17 17:48:10'],
            ['id' => 29, 'project_id' => 20, 'email_name' => 'anumostech@gmail.com', 'purchase_date' => '2026-09-24', 'expiry_date' => '2027-09-24', 'created_at' => '2026-09-24 19:23:21', 'updated_at' => '2026-09-24 19:23:21'],
        ];

        foreach (array_chunk($rows, 100) as $chunk) {
            DB::table('project_emails')->insert($chunk);
        }
    }
}
