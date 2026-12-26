<?php

namespace App\Imports;

use App\Models\AttendanceLog;
use App\Models\AttendancePunch;
use App\Models\Employee;
use App\Services\AttendanceCalculationService;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class AttendanceImport implements ToCollection, WithHeadingRow
{
    protected $uploadId;

    public function __construct($uploadId = null)
    {
        $this->uploadId = $uploadId;
    }

    public function collection(Collection $rows): void
    {
        $tz = config('app.timezone', 'Asia/Kolkata');

        $allEmployees = Employee::with('user')->get();
        $byCode = [];
        $byUserId = [];
        $byId = [];

        foreach ($allEmployees as $emp) {
            if (!empty($emp->employee_id)) {
                $byCode[strtolower(trim($emp->employee_id))] = $emp;
            }
            if (!empty($emp->user_id)) {
                $byUserId[(string) $emp->user_id] = $emp;
            }
            $byId[(string) $emp->id] = $emp;
        }

        $calculator = app(AttendanceCalculationService::class);
        $touchedDays = [];

        foreach ($rows as $row) {
            $rawId = trim((string) ($row['employee_id'] ?? $row['id'] ?? $row['userid'] ?? ''));
            $date = $row['date'] ?? $row['log_date'] ?? null;
            $punchIn = $row['punch_in'] ?? $row['check_in'] ?? $row['in'] ?? null;
            $punchOut = $row['punch_out'] ?? $row['check_out'] ?? $row['out'] ?? null;

            if ($rawId === '' || !$date) {
                continue;
            }

            $employee = $byCode[strtolower($rawId)] ?? $byUserId[$rawId] ?? $byId[$rawId] ?? null;
            if (!$employee || !$employee->user_id) {
                continue;
            }

            $companyId = $employee->user?->company_id ?? null;

            try {
                $formattedDate = Carbon::parse($date, $tz)->format('Y-m-d');
                $formattedIn = $punchIn ? Carbon::parse($formattedDate . ' ' . $punchIn, $tz) : null;
                $formattedOut = $punchOut ? Carbon::parse($formattedDate . ' ' . $punchOut, $tz) : null;

                $log = AttendanceLog::firstOrCreate(
                    [
                        'userid' => $employee->user_id,
                        'log_date' => $formattedDate,
                    ],
                    [
                        'company_id' => $companyId,
                        'status' => 1,
                        'log_status' => 'IN',
                        'timezone' => $tz,
                    ]
                );

                foreach ([['type' => 'in', 'ts' => $formattedIn], ['type' => 'out', 'ts' => $formattedOut]] as $p) {
                    if (!$p['ts']) {
                        continue;
                    }
                    $exists = AttendancePunch::where('employee_id', $employee->id)
                        ->whereDate('log_date', $formattedDate)
                        ->where('punched_at', $p['ts']->format('Y-m-d H:i:s'))
                        ->exists();
                    if ($exists) {
                        continue;
                    }

                    AttendancePunch::create([
                        'attendance_log_id' => $log->id,
                        'user_id' => $employee->user_id,
                        'employee_id' => $employee->id,
                        'log_date' => $formattedDate,
                        'punch_type' => $p['type'],
                        'punched_at' => $p['ts'],
                        'source' => 'biometric_upload',
                        'timezone' => $tz,
                        'notes' => 'Imported via Excel/CSV upload #' . $this->uploadId,
                    ]);
                }

                $touchedDays[$employee->id . '|' . $formattedDate] = [
                    'employee' => $employee,
                    'date' => $formattedDate,
                    'log' => $log,
                    'company_id' => $companyId,
                ];
            } catch (\Throwable $e) {
                Log::error("Attendance Import Error for ID {$rawId}: " . $e->getMessage());
            }
        }

        // Recalculate & sync summaries for every imported employee-day
        foreach ($touchedDays as $item) {
            $summary = $calculator->calculateDailySummary($item['employee'], $item['date'], $tz);
            $item['log']->update([
                'company_id' => $item['company_id'],
                'punch_in' => $summary['first_punch_in'] ?? $item['log']->punch_in,
                'punch_out' => $summary['is_currently_in'] ? null : ($summary['last_punch_out'] ?? null),
                'working_hours' => (int) ($summary['closed_worked_minutes'] ?? $summary['total_worked_minutes'] ?? 0),
                'log_status' => $summary['is_currently_in'] ? 'IN' : 'OUT',
                'attendance_status' => ($summary['late_minutes'] ?? 0) > 0 ? 'late' : 'present',
            ]);
        }
    }
}
