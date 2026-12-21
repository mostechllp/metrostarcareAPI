<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HolidaysSeeder extends Seeder
{
    /**
     * Seed the `holidays` table (16 rows).
     */
    public function run(): void
    {
        $rows = [
            ['id' => 1, 'title' => 'New Year', 'holiday_date' => '2026-01-01', 'description' => 'New Year Holiday', 'is_optional' => 0, 'created_at' => '2026-08-07 13:59:54', 'updated_at' => '2026-08-07 13:59:54'],
            ['id' => 2, 'title' => 'Republic Day', 'holiday_date' => '2026-01-26', 'description' => 'Republic Day', 'is_optional' => 0, 'created_at' => '2026-08-07 13:59:54', 'updated_at' => '2026-08-07 13:59:54'],
            ['id' => 3, 'title' => 'Maha Shivaratri', 'holiday_date' => '2026-02-15', 'description' => 'Maha Shivaratri', 'is_optional' => 0, 'created_at' => '2026-08-07 13:59:54', 'updated_at' => '2026-08-07 13:59:54'],
            ['id' => 4, 'title' => 'Holi', 'holiday_date' => '2026-03-04', 'description' => 'Festival of Colours', 'is_optional' => 0, 'created_at' => '2026-08-07 13:59:54', 'updated_at' => '2026-08-07 13:59:54'],
            ['id' => 5, 'title' => 'Good Friday', 'holiday_date' => '2026-04-03', 'description' => 'Good Friday', 'is_optional' => 0, 'created_at' => '2026-08-07 13:59:54', 'updated_at' => '2026-08-07 13:59:54'],
            ['id' => 6, 'title' => 'Eid-ul-Fitr', 'holiday_date' => '2026-03-20', 'description' => 'Ramzan Eid', 'is_optional' => 0, 'created_at' => '2026-08-07 13:59:54', 'updated_at' => '2026-08-07 13:59:54'],
            ['id' => 7, 'title' => 'Labour Day', 'holiday_date' => '2026-05-01', 'description' => 'International Workers Day', 'is_optional' => 0, 'created_at' => '2026-08-07 13:59:54', 'updated_at' => '2026-08-07 13:59:54'],
            ['id' => 8, 'title' => 'Bakrid (Eid al-Adha)', 'holiday_date' => '2026-05-27', 'description' => 'Bakrid', 'is_optional' => 0, 'created_at' => '2026-08-07 13:59:54', 'updated_at' => '2026-08-07 13:59:54'],
            ['id' => 9, 'title' => 'Muharram', 'holiday_date' => '2026-06-16', 'description' => 'Islamic New Year', 'is_optional' => 0, 'created_at' => '2026-08-07 13:59:54', 'updated_at' => '2026-08-07 13:59:54'],
            ['id' => 10, 'title' => 'Independence Day', 'holiday_date' => '2026-08-15', 'description' => 'Independence Day', 'is_optional' => 0, 'created_at' => '2026-08-07 13:59:54', 'updated_at' => '2026-08-07 13:59:54'],
            ['id' => 11, 'title' => 'Janmashtami', 'holiday_date' => '2026-09-05', 'description' => 'Krishna Janmashtami', 'is_optional' => 0, 'created_at' => '2026-08-07 13:59:54', 'updated_at' => '2026-08-07 13:59:54'],
            ['id' => 12, 'title' => 'Milad-un-Nabi', 'holiday_date' => '2026-09-25', 'description' => 'Prophet Muhammad Birthday', 'is_optional' => 0, 'created_at' => '2026-08-07 13:59:54', 'updated_at' => '2026-08-07 13:59:54'],
            ['id' => 13, 'title' => 'Gandhi Jayanti', 'holiday_date' => '2026-10-02', 'description' => 'Gandhi Jayanti', 'is_optional' => 0, 'created_at' => '2026-08-07 13:59:54', 'updated_at' => '2026-08-07 13:59:54'],
            ['id' => 17, 'title' => 'Christmas', 'holiday_date' => '2026-12-25', 'description' => 'Christmas Day', 'is_optional' => 0, 'created_at' => '2026-08-07 13:59:54', 'updated_at' => '2026-08-07 13:59:54'],
            ['id' => 18, 'title' => 'Vishu', 'holiday_date' => '2026-04-15', 'description' => 'Vishu', 'is_optional' => 0, 'created_at' => '2026-08-07 14:00:10', 'updated_at' => '2026-08-07 14:00:10'],
            ['id' => 19, 'title' => 'Thiruvonam (Onam)', 'holiday_date' => '2026-08-27', 'description' => 'Onam Festival', 'is_optional' => 0, 'created_at' => '2026-08-07 14:00:10', 'updated_at' => '2026-08-07 14:00:10'],
        ];

        foreach (array_chunk($rows, 100) as $chunk) {
            DB::table('holidays')->insert($chunk);
        }
    }
}
