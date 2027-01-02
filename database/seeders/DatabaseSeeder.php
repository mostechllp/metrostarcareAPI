<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the HRMS application's database.
     *
     * CRM and Accounts tables are intentionally not seeded (migrations only).
     */
    public function run(): void
    {
        // Some tables reference each other (e.g. users <-> employees) and a few
        // reference CRM/Accounts tables that are not seeded, so FK checks are
        // switched off while the data is loaded.
        Schema::disableForeignKeyConstraints();

        try {
            $this->call([
            OrganizationsSeeder::class,
            CompaniesSeeder::class,
            AttendanceLogsSeeder::class,
            AttendanceBreaksSeeder::class,
            EmployeesSeeder::class,
            AttendanceRequestsSeeder::class,
            DepartmentsSeeder::class,
            DesignationsSeeder::class,
            DocumentsSeeder::class,
            EmployeeBankDetailsSeeder::class,
            EmployeePreOnboardingChecklistsSeeder::class,
            EmployeeSalaryComponentsSeeder::class,
            EmployeeVerificationsSeeder::class,
            RolesSeeder::class,
            UsersSeeder::class,
            FoldersSeeder::class,
            HolidaysSeeder::class,
            LeaveTypesSeeder::class,
            LeaveCategoriesSeeder::class,
            LeavePoliciesSeeder::class,
            LeavePriorNoticePolicySeeder::class,
            LeaveAccrualsSeeder::class,
            LeaveAllocationsSeeder::class,
            LeaveRequestsSeeder::class,
            ModulesSeeder::class,
            HospitalPermissionModulesSeeder::class,
            OffboardingsSeeder::class,
            OffboardingAccessRemovalsSeeder::class,
            OffboardingHandoversSeeder::class,
            OffboardingLeaveVerificationsSeeder::class,
            OffboardingLettersSeeder::class,
            OffboardingSettlementsSeeder::class,
            OnboardingEmployeesSeeder::class,
            PayrollsSeeder::class,
            ProjectEmailsSeeder::class,
            ProjectsSeeder::class,
            RolePermissionsSeeder::class,
            TaskEmployeeSeeder::class,
            TaskReportsSeeder::class,
            TasksSeeder::class,
            WarningsSeeder::class,
            WorkingHoursSeeder::class,
            ShiftSeeder::class,
            HospitalMasterDataSeeder::class,
            ]);
        } finally {
            Schema::enableForeignKeyConstraints();
        }
    }
}
