<?php

namespace App\Services;

use App\Models\AttendanceLog;
use App\Models\Employee;
use App\Models\EmployeeSalaryComponent;
use App\Models\Holiday;
use App\Models\LeaveEncashment;
use App\Models\LeaveRequest;
use App\Models\LeaveType;
use Carbon\Carbon;

class PayrollCalculationService
{
    public function __construct(
        private AttendanceCalculationService $attendanceCalculator
    ) {}

    /**
     * Calculate complete monthly payroll preview integrating:
     * - Employee Category (Doctor 8h / Non-Doctor 9h)
     * - Assigned Shift & Multiple Punches (worked, outside, late, shortage, overtime, missing)
     * - Approved Leaves (Paid vs Loss Of Pay)
     * - Public Holidays & Weekly Offs (Sundays)
     * - Salary Components (basic + allowances)
     */
    public function calculateMonthlyPayroll(Employee $employee, int $month, int $year): array
    {
        $startOfMonth = Carbon::createFromDate($year, $month, 1)->startOfDay();
        $endOfMonth = $startOfMonth->copy()->endOfMonth()->endOfDay();
        $daysInMonth = $startOfMonth->daysInMonth;

        // Salary components breakdown
        $components = EmployeeSalaryComponent::where('employee_id', $employee->id)->get();
        $grossSalary = (float) $components->sum(fn($c) => (float) ($c->value ?? $c->amount ?? 0));

        // Holidays in this month
        $holidayDates = Holiday::whereBetween('holiday_date', [$startOfMonth->toDateString(), $endOfMonth->toDateString()])
            ->pluck('holiday_date')
            ->map(fn($d) => Carbon::parse($d)->toDateString())
            ->all();

        // LOP leave type IDs
        $lopTypeIds = LeaveType::where(function ($q) {
            $q->where('name', 'LIKE', '%LOP%')
                ->orWhere('name', 'LIKE', '%Loss Of Pay%')
                ->orWhere('name', 'LIKE', '%Loss of Pay%')
                ->orWhere('name', 'LIKE', '%Unpaid%');
        })->pluck('id')->all();

        // Approved leaves overlapping this month
        $approvedLeaves = LeaveRequest::with('leaveType')
            ->where('employee_id', $employee->id)
            ->where('status', 'approved')
            ->whereDate('start_date', '<=', $endOfMonth->toDateString())
            ->whereDate('end_date', '>=', $startOfMonth->toDateString())
            ->get();

        $lopLeaveDays = 0.0;
        $paidLeaveDays = 0.0;

        foreach ($approvedLeaves as $leave) {
            // Clip leave date range to the current month so cross-month leaves are never double-counted
            $leaveStart = Carbon::parse($leave->start_date)->startOfDay();
            $leaveEnd = Carbon::parse($leave->end_date)->startOfDay();
            $effStart = $leaveStart->lt($startOfMonth) ? $startOfMonth->copy() : $leaveStart->copy();
            $effEnd = $leaveEnd->gt($endOfMonth) ? $endOfMonth->copy() : $leaveEnd->copy();

            $days = 0.0;
            if ($effStart->lte($effEnd)) {
                if ($effStart->isSameDay($effEnd)) {
                    if (!$effStart->isSunday()) {
                        $s1 = $effStart->isSameDay($leaveStart) ? $leave->session1 : null;
                        $s2 = $effEnd->isSameDay($leaveEnd) ? $leave->session2 : null;
                        if ((empty($s1) && empty($s2)) || ($s1 === 'morning' && $s2 === 'afternoon')) {
                            $days = 1.0;
                        } else {
                            $days = 0.5;
                        }
                    }
                } else {
                    $c = $effStart->copy();
                    while ($c->lte($effEnd)) {
                        if (!$c->isSunday()) {
                            if ($c->isSameDay($leaveStart) && $leave->session1 === 'afternoon') {
                                $days += 0.5;
                            } elseif ($c->isSameDay($leaveEnd) && $leave->session2 === 'morning') {
                                $days += 0.5;
                            } else {
                                $days += 1.0;
                            }
                        }
                        $c->addDay();
                    }
                }
            }

            if ((bool) ($leave->is_lop ?? false) || in_array($leave->leave_type_id, $lopTypeIds, true)) {
                $lopLeaveDays += $days;
            } else {
                $paidLeaveDays += $days;
            }
        }

        // Daily attendance aggregation
        $workingDays = 0;
        $presentDays = 0;
        $totalWorkedMinutes = 0;
        $totalOutsideMinutes = 0;
        $totalLateMinutes = 0;
        $totalShortageMinutes = 0;
        $totalOvertimeMinutes = 0;
        $missingPunchDays = 0;

        $cursor = $startOfMonth->copy();
        while ($cursor->lte($endOfMonth)) {
            $dateStr = $cursor->toDateString();
            $isWeeklyOff = $cursor->isSunday();
            $isHoliday = in_array($dateStr, $holidayDates, true);

            if (!$isWeeklyOff && !$isHoliday) {
                $workingDays++;
            }

            $daily = $this->attendanceCalculator->calculateDailySummary($employee, $dateStr);

            if ($daily['total_punches'] > 0) {
                $presentDays++;
                $totalWorkedMinutes += $daily['total_worked_minutes'];
                $totalOutsideMinutes += $daily['total_outside_minutes'];
                $totalLateMinutes += $daily['late_minutes'];
                $totalShortageMinutes += $daily['shortage_minutes'];
                $totalOvertimeMinutes += $daily['overtime_minutes'];
                if ($daily['has_missing_punch']) {
                    $missingPunchDays++;
                }
            } else {
                // Fallback to legacy attendance_logs if employee didn't use multi-punch yet
                $legacyLog = AttendanceLog::where('userid', $employee->user_id)
                    ->whereDate('log_date', $dateStr)
                    ->first();
                if ($legacyLog) {
                    $presentDays++;
                    $rawWh = $legacyLog->working_hours ?? 0;
                    if (is_string($rawWh) && str_contains($rawWh, ':')) {
                        [$h, $m] = array_pad(explode(':', $rawWh), 2, 0);
                        $totalWorkedMinutes += ((int) $h * 60) + (int) $m;
                    } else {
                        $totalWorkedMinutes += (int) $rawWh;
                    }
                }
            }

            $cursor->addDay();
        }

        $dailyHours = $employee->getRequiredDailyHours();
        $perDayRate = $workingDays > 0 ? ($grossSalary / $workingDays) : 0.0;
        $hourlyRate = (float) ($employee->hourly_rate ?? 0) > 0
            ? (float) $employee->hourly_rate
            : ($dailyHours > 0 ? ($perDayRate / $dailyHours) : 0.0);

        $totalLopDays = round($lopLeaveDays, 2);
        $lopDeduction = round($totalLopDays * $perDayRate, 2);
        $overtimeHours = round($totalOvertimeMinutes / 60, 2);
        $overtimeAmount = round($overtimeHours * $hourlyRate, 2);

        // Include Approved & Unpaid Leave Encashment scheduled for this payout month
        $payoutMonth = sprintf('%04d-%02d', $year, $month);
        $encashments = LeaveEncashment::where('employee_id', $employee->id)
            ->where('status', 'approved')
            ->where('payment_status', 'unpaid')
            ->where('payout_month', $payoutMonth)
            ->get();
        $leaveEncashmentDays = round((float) $encashments->sum('days'), 2);
        $leaveEncashmentAmount = round((float) $encashments->sum('amount'), 2);

        // Overtime is excluded from the regular monthly payslip and paid separately next month
        $netPay = round(max(0, $grossSalary + $leaveEncashmentAmount - $lopDeduction), 2);

        return [
            'employee_id' => $employee->id,
            'employee_code' => $employee->employee_id,
            'employee_name' => trim(($employee->first_name ?? '') . ' ' . ($employee->last_name ?? '')),
            'employee_category' => $employee->employee_category ?? 'non_doctor',
            'default_daily_hours' => $dailyHours,
            'month' => $month,
            'year' => $year,
            'days_in_month' => $daysInMonth,
            'working_days' => $workingDays,
            'public_holidays' => count($holidayDates),
            'present_days' => $presentDays,
            'paid_leave_days' => round($paidLeaveDays, 2),
            'lop_days' => $totalLopDays,
            'missing_punch_days' => $missingPunchDays,
            'total_worked_hours' => round($totalWorkedMinutes / 60, 2),
            'total_outside_hours' => round($totalOutsideMinutes / 60, 2),
            'total_late_minutes' => $totalLateMinutes,
            'total_shortage_hours' => round($totalShortageMinutes / 60, 2),
            'overtime_hours' => $overtimeHours,
            'currency' => $employee->currency ?? 'INR',
            'gross_salary' => round($grossSalary, 2),
            'per_day_rate' => round($perDayRate, 2),
            'hourly_rate' => round($hourlyRate, 2),
            'overtime_amount' => $overtimeAmount,
            'ot_included_in_payroll' => false,
            'leave_encashment_days' => $leaveEncashmentDays,
            'leave_encashment_amount' => $leaveEncashmentAmount,
            'lop_deduction' => $lopDeduction,
            'net_pay' => $netPay,
            'salary_components' => $components->map(fn($c) => [
                'name' => $c->component_name ?? $c->name ?? 'Component',
                'value' => (float) ($c->value ?? $c->amount ?? 0),
            ])->values(),
        ];
    }
}
