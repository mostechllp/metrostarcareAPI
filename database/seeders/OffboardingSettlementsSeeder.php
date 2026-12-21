<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OffboardingSettlementsSeeder extends Seeder
{
    /**
     * Seed the `offboarding_settlements` table (3 rows).
     */
    public function run(): void
    {
        $rows = [
            ['id' => 2, 'offboarding_id' => 5, 'total_payable' => '4375.04', 'total_deductions' => '100.00', 'net_payable' => '4275.04', 'status' => 'approved', 'remarks' => null, 'deductions' => '[{"name":"Warning Pay","amount":100,"currency":"INR","sort_order":1}]', 'created_at' => '2026-09-11 14:32:45', 'updated_at' => '2026-09-17 13:34:33'],
            ['id' => 7, 'offboarding_id' => 22, 'total_payable' => '0.00', 'total_deductions' => '0.00', 'net_payable' => '0.00', 'status' => 'approved', 'remarks' => null, 'deductions' => '[]', 'created_at' => '2026-09-17 14:10:25', 'updated_at' => '2026-09-17 14:10:25'],
            ['id' => 11, 'offboarding_id' => 30, 'total_payable' => '3200.00', 'total_deductions' => '0.00', 'net_payable' => '3200.00', 'status' => 'approved', 'remarks' => null, 'deductions' => '[]', 'created_at' => '2026-09-22 11:19:20', 'updated_at' => '2026-09-22 11:19:20'],
        ];

        foreach (array_chunk($rows, 100) as $chunk) {
            DB::table('offboarding_settlements')->insert($chunk);
        }
    }
}
