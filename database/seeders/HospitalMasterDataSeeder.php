<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HospitalMasterDataSeeder extends Seeder
{
    /**
     * Safely seed hospital-specific Departments and Designations (idempotent).
     * Does NOT delete existing rows so foreign key relationships remain intact.
     */
    public function run(): void
    {
        $now = now();

        $departments = [
            'General Medicine',
            'Cardiology',
            'Pediatrics',
            'Orthopedics',
            'Gynecology & Obstetrics',
            'Emergency & Casualty',
            'ICU',
            'Operation Theatre',
            'Nursing',
            'Pharmacy',
            'Laboratory & Diagnostics',
            'Radiology',
            'Physiotherapy',
            'Reception & Front Office',
            'Billing & Insurance',
            'Human Resources',
            'Administration',
            'Housekeeping & Maintenance',
            'Security & Transport',
        ];

        foreach ($departments as $name) {
            $exists = DB::table('departments')
                ->whereRaw('LOWER(name) = ?', [strtolower($name)])
                ->whereNull('deleted_at')
                ->exists();

            if (! $exists) {
                DB::table('departments')->insert([
                    'name' => $name,
                    'created_by' => null,
                    'deleted_by' => null,
                    'created_at' => $now,
                    'updated_at' => $now,
                    'deleted_at' => null,
                ]);
            }
        }

        $designations = [
            ['name' => 'Medical Director', 'default_punch_access' => 1],
            ['name' => 'Chief Medical Officer (CMO)', 'default_punch_access' => 1],
            ['name' => 'Senior Consultant Doctor', 'default_punch_access' => 0],
            ['name' => 'Consultant Physician', 'default_punch_access' => 0],
            ['name' => 'Resident Medical Officer (RMO)', 'default_punch_access' => 0],
            ['name' => 'Duty Doctor', 'default_punch_access' => 0],
            ['name' => 'Nursing Superintendent', 'default_punch_access' => 1],
            ['name' => 'Head Nurse', 'default_punch_access' => 0],
            ['name' => 'ICU Nurse', 'default_punch_access' => 0],
            ['name' => 'Staff Nurse', 'default_punch_access' => 0],
            ['name' => 'OT Technician', 'default_punch_access' => 0],
            ['name' => 'Chief Pharmacist', 'default_punch_access' => 0],
            ['name' => 'Pharmacist', 'default_punch_access' => 0],
            ['name' => 'Lab Technician', 'default_punch_access' => 0],
            ['name' => 'Radiology Technician', 'default_punch_access' => 0],
            ['name' => 'Physiotherapist', 'default_punch_access' => 0],
            ['name' => 'Front Office Executive', 'default_punch_access' => 0],
            ['name' => 'Receptionist', 'default_punch_access' => 0],
            ['name' => 'Billing Executive', 'default_punch_access' => 0],
            ['name' => 'HR Manager', 'default_punch_access' => 0],
            ['name' => 'HR Executive', 'default_punch_access' => 0],
            ['name' => 'Hospital Administrator', 'default_punch_access' => 1],
            ['name' => 'Ward Boy / Nursing Assistant', 'default_punch_access' => 0],
            ['name' => 'Ambulance Driver', 'default_punch_access' => 1],
            ['name' => 'Housekeeping Staff', 'default_punch_access' => 0],
            ['name' => 'Security Guard', 'default_punch_access' => 0],
        ];

        foreach ($designations as $item) {
            $exists = DB::table('designations')
                ->whereRaw('LOWER(name) = ?', [strtolower($item['name'])])
                ->whereNull('deleted_at')
                ->exists();

            if (! $exists) {
                DB::table('designations')->insert([
                    'name' => $item['name'],
                    'default_punch_access' => $item['default_punch_access'],
                    'created_by' => null,
                    'deleted_by' => null,
                    'created_at' => $now,
                    'updated_at' => $now,
                    'deleted_at' => null,
                ]);
            }
        }
    }
}
