<?php

namespace Database\Seeders;

use App\Models\Shift;
use Illuminate\Database\Seeder;

class ShiftSeeder extends Seeder
{
    /**
     * Seed the 10 predefined HR duty timings, Split Duty schedule, and Doctor 8h shift.
     *
     * Idempotent: safe to run multiple times without creating duplicates.
     */
    public function run(): void
    {
        $shifts = [
            // 10 Predefined Duty Timings (9 hours/day)
            ['code' => 'SH-0600-1500', 'name' => '6:00 AM – 3:00 PM',   'start_time' => '06:00:00', 'end_time' => '15:00:00', 'required_hours' => 9.00, 'employee_category' => 'all'],
            ['code' => 'SH-0630-1530', 'name' => '6:30 AM – 3:30 PM',   'start_time' => '06:30:00', 'end_time' => '15:30:00', 'required_hours' => 9.00, 'employee_category' => 'all'],
            ['code' => 'SH-0700-1600', 'name' => '7:00 AM – 4:00 PM',   'start_time' => '07:00:00', 'end_time' => '16:00:00', 'required_hours' => 9.00, 'employee_category' => 'all'],
            ['code' => 'SH-0800-1700', 'name' => '8:00 AM – 5:00 PM',   'start_time' => '08:00:00', 'end_time' => '17:00:00', 'required_hours' => 9.00, 'employee_category' => 'all'],
            ['code' => 'SH-0900-1800', 'name' => '9:00 AM – 6:00 PM',   'start_time' => '09:00:00', 'end_time' => '18:00:00', 'required_hours' => 9.00, 'employee_category' => 'non_doctor'],
            ['code' => 'SH-1000-1900', 'name' => '10:00 AM – 7:00 PM',  'start_time' => '10:00:00', 'end_time' => '19:00:00', 'required_hours' => 9.00, 'employee_category' => 'all'],
            ['code' => 'SH-1030-1930', 'name' => '10:30 AM – 7:30 PM',  'start_time' => '10:30:00', 'end_time' => '19:30:00', 'required_hours' => 9.00, 'employee_category' => 'all'],
            ['code' => 'SH-1100-2000', 'name' => '11:00 AM – 8:00 PM',  'start_time' => '11:00:00', 'end_time' => '20:00:00', 'required_hours' => 9.00, 'employee_category' => 'all'],
            ['code' => 'SH-1200-2100', 'name' => '12:00 PM – 9:00 PM',  'start_time' => '12:00:00', 'end_time' => '21:00:00', 'required_hours' => 9.00, 'employee_category' => 'all'],
            ['code' => 'SH-1300-2200', 'name' => '1:00 PM – 10:00 PM',  'start_time' => '13:00:00', 'end_time' => '22:00:00', 'required_hours' => 9.00, 'employee_category' => 'all'],

            // Doctor Default 8-hour Shift
            [
                'code' => 'SH-DOC-0900-1700',
                'name' => 'Doctor Shift (9:00 AM – 5:00 PM)',
                'start_time' => '09:00:00',
                'end_time' => '17:00:00',
                'required_hours' => 8.00,
                'employee_category' => 'doctor',
                'description' => 'Standard 8-hour daily duty schedule for Doctors.',
            ],

            // Split Duty Schedule (Morning 9–1, Break 1–5, Evening 5–10)
            [
                'code' => 'SH-SPLIT-0900-2200',
                'name' => 'Split Duty (9:00 AM – 1:00 PM & 5:00 PM – 10:00 PM)',
                'start_time' => '09:00:00',
                'end_time' => '22:00:00',
                'break_minutes' => 240,
                'required_hours' => 9.00,
                'employee_category' => 'all',
                'is_split_duty' => true,
                'shift_segments' => [
                    ['label' => 'Morning', 'start_time' => '09:00', 'end_time' => '13:00'],
                    ['label' => 'Evening', 'start_time' => '17:00', 'end_time' => '22:00'],
                ],
                'description' => 'Morning: 9:00 AM – 1:00 PM | Break: 1:00 PM – 5:00 PM | Evening: 5:00 PM – 10:00 PM',
            ],
        ];

        foreach ($shifts as $data) {
            Shift::updateOrCreate(
                ['code' => $data['code']],
                array_merge([
                    'break_minutes' => 0,
                    'is_split_duty' => false,
                    'shift_segments' => null,
                    'grace_period_minutes' => 15,
                    'is_active' => true,
                    'description' => null,
                ], $data)
            );
        }
    }
}
