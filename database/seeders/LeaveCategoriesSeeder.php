<?php

namespace Database\Seeders;

use App\Models\LeaveType;
use Illuminate\Database\Seeder;

class LeaveCategoriesSeeder extends Seeder
{
    /**
     * Ensure all 6 required HR leave categories exist and are active.
     *
     * Safe to run repeatedly on an already-seeded database (idempotent).
     */
    public function run(): void
    {
        $categories = [
            'Paid Holiday Leave',
            'Weekly Off',
            'Annual Leave',
            'Sick Leave',
            'Loss Of Pay',
            'Emergency Leave',
        ];

        foreach ($categories as $name) {
            $existing = LeaveType::whereRaw('LOWER(name) = ?', [strtolower($name)])->first();

            if ($existing) {
                if (!$existing->status) {
                    $existing->update(['status' => 1]);
                }
            } else {
                LeaveType::create([
                    'name' => $name,
                    'status' => 1,
                ]);
            }
        }
    }
}
