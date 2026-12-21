<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OffboardingLettersSeeder extends Seeder
{
    /**
     * Seed the `offboarding_letters` table (13 rows).
     */
    public function run(): void
    {
        $rows = [
            ['id' => 9, 'offboarding_id' => 5, 'letter_type' => 'relieving_letter', 'document_path' => 'offboarding/letters/relieving_letter_offboarding_5_20260916181124.pdf', 'status' => 'generated', 'created_at' => '2026-09-16 18:11:25', 'updated_at' => '2026-09-16 18:11:25'],
            ['id' => 10, 'offboarding_id' => 5, 'letter_type' => 'experience_letter', 'document_path' => 'offboarding/letters/experience_letter_offboarding_5_20260916181126.pdf', 'status' => 'generated', 'created_at' => '2026-09-16 18:11:26', 'updated_at' => '2026-09-16 18:11:26'],
            ['id' => 11, 'offboarding_id' => 5, 'letter_type' => 'resignation_acceptance', 'document_path' => 'offboarding/letters/offboarding_5_resignation_acceptance_20260917140339.pdf', 'status' => 'uploaded', 'created_at' => '2026-09-16 18:11:34', 'updated_at' => '2026-09-17 14:03:39'],
            ['id' => 12, 'offboarding_id' => 5, 'letter_type' => 'full_final_settlement', 'document_path' => 'offboarding/letters/offboarding_5_full_final_settlement_20260916181137.pdf', 'status' => 'uploaded', 'created_at' => '2026-09-16 18:11:37', 'updated_at' => '2026-09-16 18:11:37'],
            ['id' => 17, 'offboarding_id' => 5, 'letter_type' => 'final_settlement', 'document_path' => 'offboarding/letters/offboarding_5_final_settlement_20260917133812.pdf', 'status' => 'uploaded', 'created_at' => '2026-09-17 13:34:55', 'updated_at' => '2026-09-17 13:38:12'],
            ['id' => 22, 'offboarding_id' => 22, 'letter_type' => 'relieving_letter', 'document_path' => 'offboarding/letters/relieving_letter_offboarding_22_20260917141029.pdf', 'status' => 'generated', 'created_at' => '2026-09-17 14:10:30', 'updated_at' => '2026-09-17 14:10:30'],
            ['id' => 23, 'offboarding_id' => 22, 'letter_type' => 'experience_letter', 'document_path' => 'offboarding/letters/experience_letter_offboarding_22_20260917141030.pdf', 'status' => 'generated', 'created_at' => '2026-09-17 14:10:30', 'updated_at' => '2026-09-17 14:10:30'],
            ['id' => 24, 'offboarding_id' => 22, 'letter_type' => 'resignation_acceptance', 'document_path' => 'offboarding/letters/offboarding_22_resignation_acceptance_20260917141036.pdf', 'status' => 'uploaded', 'created_at' => '2026-09-17 14:10:30', 'updated_at' => '2026-09-17 14:10:36'],
            ['id' => 25, 'offboarding_id' => 22, 'letter_type' => 'final_settlement', 'document_path' => 'offboarding/letters/offboarding_22_final_settlement_20260917141039.pdf', 'status' => 'uploaded', 'created_at' => '2026-09-17 14:10:31', 'updated_at' => '2026-09-17 14:10:39'],
            ['id' => 38, 'offboarding_id' => 30, 'letter_type' => 'relieving_letter', 'document_path' => 'offboarding/letters/relieving_letter_offboarding_30_20260922111927.pdf', 'status' => 'generated', 'created_at' => '2026-09-22 11:19:27', 'updated_at' => '2026-09-22 11:19:27'],
            ['id' => 39, 'offboarding_id' => 30, 'letter_type' => 'experience_letter', 'document_path' => 'offboarding/letters/experience_letter_offboarding_30_20260922111927.pdf', 'status' => 'generated', 'created_at' => '2026-09-22 11:19:27', 'updated_at' => '2026-09-22 11:19:27'],
            ['id' => 40, 'offboarding_id' => 30, 'letter_type' => 'resignation_acceptance', 'document_path' => 'offboarding/letters/offboarding_30_resignation_acceptance_20260922111934.pdf', 'status' => 'uploaded', 'created_at' => '2026-09-22 11:19:27', 'updated_at' => '2026-09-22 11:19:34'],
            ['id' => 41, 'offboarding_id' => 30, 'letter_type' => 'final_settlement', 'document_path' => 'offboarding/letters/offboarding_30_final_settlement_20260922111938.pdf', 'status' => 'uploaded', 'created_at' => '2026-09-22 11:19:28', 'updated_at' => '2026-09-22 11:19:38'],
        ];

        foreach (array_chunk($rows, 100) as $chunk) {
            DB::table('offboarding_letters')->insert($chunk);
        }
    }
}
