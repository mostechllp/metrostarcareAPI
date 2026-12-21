<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Designation;
use App\Models\Employee;
use App\Models\EmployeeShift;
use App\Models\LeaveAllocation;
use App\Models\LeaveType;
use App\Models\Shift;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TestDoctorSeeder extends Seeder
{
    /**
     * Create a ready-to-test active Doctor account with assigned Doctor 8h shift
     * and Annual Leave balance.
     *
     * Login: doctor@yopmail.com / Metro@2026
     */
    public function run(): void
    {
        $email = 'doctor@yopmail.com';
        $department = Department::first();
        $designation = Designation::first();

        $user = User::updateOrCreate(
            ['email' => $email],
            [
                'username' => $email,
                'password' => Hash::make('Metro@2026'),
                'organization_id' => 1,
                'company_id' => 1,
                'department_id' => $department?->id,
                'designation_id' => $designation?->id,
                'type' => 'employee',
                'status' => 'active',
                'agree_to_terms' => 1,
                'role_id' => 5,
            ]
        );

        $employee = Employee::updateOrCreate(
            ['user_id' => $user->id],
            [
                'first_name' => 'Dr. Arjun',
                'last_name' => 'Nair',
                'employee_id' => 'DOC-TEST-001',
                'employee_category' => 'doctor',
                'default_daily_hours' => 8.00,
                'company_email' => $email,
                'personal_email' => $email,
                'joining_date' => Carbon::today()->subMonths(6)->toDateString(),
                'status' => 'active',
                'gender' => 'male',
                'currency' => 'INR',
                'payment_cycle' => 'Monthly',
            ]
        );

        // Assign the Doctor 8h shift if available
        $doctorShift = Shift::where('code', 'SH-DOC-0900-1700')->first()
            ?? Shift::where('employee_category', 'doctor')->first();

        if ($doctorShift) {
            EmployeeShift::updateOrCreate(
                [
                    'employee_id' => $employee->id,
                    'shift_id' => $doctorShift->id,
                    'effective_from' => Carbon::today()->subDays(7)->toDateString(),
                ],
                [
                    'department_id' => $user->department_id,
                    'designation_id' => $user->designation_id,
                    'effective_to' => null,
                    'is_active' => true,
                    'notes' => 'Auto-assigned test doctor shift',
                ]
            );
        }

        // Allocate Annual Leave balance for testing Request Leave
        $annualLeave = LeaveType::whereRaw('LOWER(name) = ?', ['annual leave'])->first();
        if ($annualLeave) {
            LeaveAllocation::firstOrCreate(
                [
                    'employee_id' => $employee->id,
                    'leave_type_id' => $annualLeave->id,
                    'year' => (int) date('Y'),
                ],
                [
                    'allocated_days' => 18,
                ]
            );
        }
    }
}
