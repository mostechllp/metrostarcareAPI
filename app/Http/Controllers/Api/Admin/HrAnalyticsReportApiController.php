<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\ApiController;
use App\Models\Employee;
use App\Services\AttendanceCalculationService;
use App\Services\PayrollCalculationService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class HrAnalyticsReportApiController extends ApiController
{
    public function __construct(
        private AttendanceCalculationService $attendanceCalculator,
        private PayrollCalculationService $payrollCalculator
    ) {}

    private function streamCsv(string $filename, array $headers, array $rows): StreamedResponse
    {
        return response()->streamDownload(function () use ($headers, $rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, $headers);
            foreach ($rows as $row) {
                fputcsv($out, $row);
            }
            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Shift-wise Daily Attendance Report (JSON or CSV).
     * GET /api/admin/hr-reports/shift-wise?date=YYYY-MM-DD&shift_id=&export=csv
     */
    public function shiftWiseAttendance(Request $request)
    {
        $date = $request->get('date', Carbon::today()->toDateString());
        $shiftIdFilter = $request->get('shift_id');

        $employees = Employee::with('user')
            ->whereHas('user', fn($q) => $q->where('status', 'active')->where('type', '!=', 'admin'))
            ->get();

        $records = [];
        $grouped = [];

        foreach ($employees as $employee) {
            $daily = $this->attendanceCalculator->calculateDailySummary($employee, $date);
            if ($shiftIdFilter && (string) ($daily['schedule']['shift_id'] ?? '') !== (string) $shiftIdFilter) {
                continue;
            }

            $shiftName = $daily['schedule']['shift_name'] ?? 'Default';
            $row = [
                'employee_id' => $daily['employee_id'],
                'employee_name' => $daily['employee_name'],
                'employee_category' => $daily['employee_category'],
                'shift_id' => $daily['schedule']['shift_id'],
                'shift_name' => $shiftName,
                'is_split_duty' => (bool) ($daily['schedule']['is_split_duty'] ?? false),
                'total_punches' => $daily['total_punches'],
                'first_punch_in' => $daily['first_punch_in_formatted'] ?? '--',
                'last_punch_out' => $daily['last_punch_out_formatted'] ?? '--',
                'worked_hours' => $daily['total_worked_hours'],
                'outside_hours' => $daily['total_outside_hours'],
                'required_hours' => $daily['required_hours'],
                'late_minutes' => $daily['late_minutes'],
                'shortage_hours' => round($daily['shortage_minutes'] / 60, 2),
                'overtime_hours' => round($daily['overtime_minutes'] / 60, 2),
                'has_missing_punch' => $daily['has_missing_punch'],
            ];

            $records[] = $row;
            $grouped[$shiftName][] = $row;
        }

        if ($request->get('export') === 'csv') {
            $headers = [
                'Employee ID', 'Employee Name', 'Category', 'Shift', 'Split Duty',
                'Total Punches', 'First IN', 'Last OUT', 'Worked Hrs', 'Outside Hrs',
                'Required Hrs', 'Late (min)', 'Shortage Hrs', 'Overtime Hrs', 'Missing Punch',
            ];
            $csvRows = array_map(fn($r) => [
                $r['employee_id'], $r['employee_name'], $r['employee_category'], $r['shift_name'],
                $r['is_split_duty'] ? 'Yes' : 'No', $r['total_punches'], $r['first_punch_in'],
                $r['last_punch_out'], $r['worked_hours'], $r['outside_hours'], $r['required_hours'],
                $r['late_minutes'], $r['shortage_hours'], $r['overtime_hours'],
                $r['has_missing_punch'] ? 'Yes' : 'No',
            ], $records);

            return $this->streamCsv("shift-wise-attendance-{$date}.csv", $headers, $csvRows);
        }

        return $this->success([
            'date' => $date,
            'total_records' => count($records),
            'grouped_by_shift' => $grouped,
            'records' => $records,
        ]);
    }

    /**
     * Monthly LOP & Overtime Report (JSON or CSV).
     * GET /api/admin/hr-reports/lop-overtime?month=12&year=2026&export=csv
     */
    public function lopAndOvertime(Request $request)
    {
        $month = (int) $request->get('month', date('n'));
        $year = (int) $request->get('year', date('Y'));

        $employees = Employee::with('user')
            ->whereHas('user', fn($q) => $q->where('status', 'active')->where('type', '!=', 'admin'))
            ->get();

        $records = $employees->map(
            fn($emp) => $this->payrollCalculator->calculateMonthlyPayroll($emp, $month, $year)
        )->values()->all();

        if ($request->get('export') === 'csv') {
            $headers = [
                'Employee ID', 'Code', 'Employee Name', 'Category', 'Working Days',
                'Present Days', 'Paid Leave Days', 'LOP Days', 'Missing Punch Days',
                'Worked Hrs', 'Late (min)', 'Overtime Hrs', 'Gross Salary',
                'Leave Encashment Days', 'Leave Encashment Amount',
                'LOP Deduction', 'Overtime Amount (Separate)', 'Net Pay',
            ];
            $csvRows = array_map(fn($r) => [
                $r['employee_id'], $r['employee_code'], $r['employee_name'], $r['employee_category'],
                $r['working_days'], $r['present_days'], $r['paid_leave_days'], $r['lop_days'],
                $r['missing_punch_days'], $r['total_worked_hours'], $r['total_late_minutes'],
                $r['overtime_hours'], $r['gross_salary'],
                $r['leave_encashment_days'] ?? 0, $r['leave_encashment_amount'] ?? 0,
                $r['lop_deduction'], $r['overtime_amount'], $r['net_pay'],
            ], $records);

            return $this->streamCsv("lop-overtime-{$year}-{$month}.csv", $headers, $csvRows);
        }

        return $this->success([
            'month' => $month,
            'year' => $year,
            'total_employees' => count($records),
            'total_lop_days' => round(array_sum(array_column($records, 'lop_days')), 2),
            'total_lop_deduction' => round(array_sum(array_column($records, 'lop_deduction')), 2),
            'total_overtime_hours' => round(array_sum(array_column($records, 'overtime_hours')), 2),
            'total_overtime_amount' => round(array_sum(array_column($records, 'overtime_amount')), 2),
            'records' => $records,
        ]);
    }

    /**
     * Missing Punches & Attendance Irregularities Report (JSON or CSV).
     * GET /api/admin/hr-reports/missing-punches?date=YYYY-MM-DD&export=csv
     */
    public function missingPunches(Request $request)
    {
        $date = $request->get('date', Carbon::today()->toDateString());

        $employees = Employee::with('user')
            ->whereHas('user', fn($q) => $q->where('status', 'active')->where('type', '!=', 'admin'))
            ->get();

        $flagged = [];
        foreach ($employees as $employee) {
            $daily = $this->attendanceCalculator->calculateDailySummary($employee, $date);
            if ($daily['has_missing_punch'] || $daily['late_minutes'] > 0 || $daily['early_departure_minutes'] > 0) {
                $flagged[] = [
                    'employee_id' => $daily['employee_id'],
                    'employee_name' => $daily['employee_name'],
                    'employee_category' => $daily['employee_category'],
                    'shift_name' => $daily['schedule']['shift_name'] ?? 'Default',
                    'total_punches' => $daily['total_punches'],
                    'missing_punch_count' => $daily['missing_punch_count'],
                    'late_minutes' => $daily['late_minutes'],
                    'early_departure_minutes' => $daily['early_departure_minutes'],
                    'shortage_hours' => round($daily['shortage_minutes'] / 60, 2),
                ];
            }
        }

        if ($request->get('export') === 'csv') {
            $headers = [
                'Employee ID', 'Employee Name', 'Category', 'Shift',
                'Total Punches', 'Missing Punches', 'Late (min)', 'Early Departure (min)', 'Shortage Hrs',
            ];
            $csvRows = array_map(fn($r) => [
                $r['employee_id'], $r['employee_name'], $r['employee_category'], $r['shift_name'],
                $r['total_punches'], $r['missing_punch_count'], $r['late_minutes'],
                $r['early_departure_minutes'], $r['shortage_hours'],
            ], $flagged);

            return $this->streamCsv("missing-punches-{$date}.csv", $headers, $csvRows);
        }

        return $this->success([
            'date' => $date,
            'irregularities_count' => count($flagged),
            'records' => $flagged,
        ]);
    }

    /**
     * Monthly Duty Roster Summary Report (Employee-wise & Department-wise, JSON or CSV).
     * GET /api/admin/hr-reports/roster-summary?month=12&year=2026&export=csv
     */
    public function rosterSummary(Request $request)
    {
        $month = (int) $request->get('month', date('n'));
        $year = (int) $request->get('year', date('Y'));

        $startOfMonth = Carbon::createFromDate($year, $month, 1)->startOfDay();
        $endOfMonth = $startOfMonth->copy()->endOfMonth()->startOfDay();
        $daysInMonth = $startOfMonth->daysInMonth;

        $employees = Employee::with(['user.department:id,name', 'user.designation:id,name'])
            ->whereHas('user', fn($q) => $q->where('status', 'active')->where('type', '!=', 'admin'))
            ->orderBy('first_name')
            ->get();

        $empIds = $employees->pluck('id')->all();
        $assignments = \App\Models\EmployeeShift::with('shift')
            ->whereIn('employee_id', $empIds)
            ->where('is_active', true)
            ->whereDate('effective_from', '<=', $endOfMonth->toDateString())
            ->where(function ($q) use ($startOfMonth) {
                $q->whereNull('effective_to')
                    ->orWhereDate('effective_to', '>=', $startOfMonth->toDateString());
            })
            ->orderByDesc('effective_from')
            ->get()
            ->groupBy('employee_id');

        $records = [];
        $deptTotals = [];

        foreach ($employees as $emp) {
            $empAssignments = $assignments->get($emp->id, collect());
            $deptName = $emp->user?->department?->name ?? 'Unassigned';
            $assignedDays = 0;
            $splitDays = 0;
            $shiftCounts = [];

            $cursor = $startOfMonth->copy();
            while ($cursor->lte($endOfMonth)) {
                $dateStr = $cursor->toDateString();
                $match = $empAssignments->first(function ($a) use ($dateStr) {
                    $from = $a->effective_from ? Carbon::parse($a->effective_from)->toDateString() : null;
                    $to = $a->effective_to ? Carbon::parse($a->effective_to)->toDateString() : null;
                    return $from && $from <= $dateStr && (!$to || $to >= $dateStr);
                });

                if ($match && $match->shift) {
                    $assignedDays++;
                    if ($match->shift->is_split_duty) {
                        $splitDays++;
                    }
                    $sName = $match->shift->name;
                    $shiftCounts[$sName] = ($shiftCounts[$sName] ?? 0) + 1;
                }
                $cursor->addDay();
            }

            arsort($shiftCounts);
            $primaryShift = !empty($shiftCounts) ? array_key_first($shiftCounts) : 'Not Assigned';
            $unassignedDays = max(0, $daysInMonth - $assignedDays);

            $row = [
                'employee_id' => $emp->id,
                'employee_code' => $emp->employee_id,
                'employee_name' => trim(($emp->first_name ?? '') . ' ' . ($emp->last_name ?? '')),
                'employee_category' => $emp->employee_category ?? 'non_doctor',
                'department' => $deptName,
                'designation' => $emp->user?->designation?->name ?? '-',
                'days_in_month' => $daysInMonth,
                'assigned_days' => $assignedDays,
                'split_duty_days' => $splitDays,
                'unassigned_days' => $unassignedDays,
                'primary_shift' => $primaryShift,
            ];
            $records[] = $row;

            if (!isset($deptTotals[$deptName])) {
                $deptTotals[$deptName] = [
                    'department' => $deptName,
                    'employees' => 0,
                    'assigned_days' => 0,
                    'split_duty_days' => 0,
                    'unassigned_days' => 0,
                ];
            }
            $deptTotals[$deptName]['employees']++;
            $deptTotals[$deptName]['assigned_days'] += $assignedDays;
            $deptTotals[$deptName]['split_duty_days'] += $splitDays;
            $deptTotals[$deptName]['unassigned_days'] += $unassignedDays;
        }

        if ($request->get('export') === 'csv') {
            $headers = [
                'Employee ID', 'Code', 'Employee Name', 'Category', 'Department',
                'Designation', 'Days in Month', 'Assigned Days', 'Split Duty Days',
                'Unassigned Days', 'Primary Shift',
            ];
            $csvRows = array_map(fn($r) => [
                $r['employee_id'], $r['employee_code'], $r['employee_name'], $r['employee_category'],
                $r['department'], $r['designation'], $r['days_in_month'], $r['assigned_days'],
                $r['split_duty_days'], $r['unassigned_days'], $r['primary_shift'],
            ], $records);

            return $this->streamCsv("roster-summary-{$year}-{$month}.csv", $headers, $csvRows);
        }

        return $this->success([
            'month' => $month,
            'year' => $year,
            'days_in_month' => $daysInMonth,
            'total_employees' => count($records),
            'department_summary' => array_values($deptTotals),
            'records' => $records,
        ]);
    }
}
