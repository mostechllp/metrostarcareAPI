<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CompaniesSeeder extends Seeder
{
    /**
     * Seed the `companies` table (5 rows).
     */
    public function run(): void
    {
        $rows = [
            ['id' => 1, 'organization_id' => 1, 'company_name' => 'Infovech Business Solutions LLP', 'company_type' => 'llp', 'country' => 'IN', 'phone' => '918547557283', 'email' => 'info@mostech.ae', 'logo' => null, 'address' => 'Kannur, Kerala, India', 'trade_license' => 'mainland', 'trade_license_expiry' => '2026-08-01', 'establishment_card_expiry' => '2026-11-01', 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-03 13:00:28', 'updated_at' => '2026-09-12 09:39:24', 'deleted_at' => null],
            ['id' => 2, 'organization_id' => 1, 'company_name' => 'Infovech Business Solutions LLC', 'company_type' => 'other', 'country' => 'AE', 'phone' => '0585792020', 'email' => 'info@mostech.ae', 'logo' => null, 'address' => 'Dubai, UAE', 'trade_license' => 'mainland', 'trade_license_expiry' => '2026-08-19', 'establishment_card_expiry' => '2026-10-14', 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-24 12:59:42', 'updated_at' => '2026-07-30 11:29:04', 'deleted_at' => null],
            ['id' => 3, 'organization_id' => 1, 'company_name' => 'Infovech Corporate Services FZC', 'company_type' => 'other', 'country' => 'AE', 'phone' => '0581730112', 'email' => 'info@mosbizuae.com', 'logo' => null, 'address' => 'Dubai, UAE', 'trade_license' => 'freezone', 'trade_license_expiry' => '2026-08-06', 'establishment_card_expiry' => '2026-09-03', 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-06-24 13:06:12', 'updated_at' => '2026-09-07 18:05:20', 'deleted_at' => null],
            ['id' => 6, 'organization_id' => 1, 'company_name' => 'ddd', 'company_type' => 'llp', 'country' => 'AF', 'phone' => '3333333', 'email' => null, 'logo' => null, 'address' => null, 'trade_license' => 'freezone', 'trade_license_expiry' => '2026-07-07', 'establishment_card_expiry' => '2026-07-24', 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-07-30 10:29:12', 'updated_at' => '2026-07-30 10:58:38', 'deleted_at' => '2026-07-30 10:58:38'],
            ['id' => 7, 'organization_id' => 1, 'company_name' => 'dddd', 'company_type' => 'llp', 'country' => 'DZ', 'phone' => null, 'email' => null, 'logo' => 'logos/companies/d7HlIQB8EQJdu13Gddr5CFiIZYmm4hgBmDwKWd5o.png', 'address' => null, 'trade_license' => null, 'trade_license_expiry' => null, 'establishment_card_expiry' => null, 'created_by' => null, 'deleted_by' => null, 'created_at' => '2026-09-07 09:41:05', 'updated_at' => '2026-09-07 09:41:12', 'deleted_at' => '2026-09-07 09:41:12'],
        ];

        foreach (array_chunk($rows, 100) as $chunk) {
            DB::table('companies')->insert($chunk);
        }
    }
}
