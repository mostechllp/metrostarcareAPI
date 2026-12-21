<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OrganizationsSeeder extends Seeder
{
    /**
     * Seed the `organizations` table (1 rows).
     */
    public function run(): void
    {
        $rows = [
            ['id' => 1, 'name' => 'Infovech', 'phone' => '971581730112', 'email' => 'info@mostech.ae', 'logo' => null, 'has_multiple_companies' => 1, 'address' => 'Dubai, UAE', 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-03 13:00:28', 'updated_at' => '2026-07-28 16:45:05', 'deleted_at' => null],
        ];

        foreach (array_chunk($rows, 100) as $chunk) {
            DB::table('organizations')->insert($chunk);
        }
    }
}
