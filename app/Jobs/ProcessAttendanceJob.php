<?php

namespace App\Jobs;

use App\Models\AttendanceLog;
use App\Models\AttendancePunch;
use App\Models\AttendanceUpload;
use App\Models\Employee;
use App\Services\AttendanceCalculationService;
use Carbon\Carbon;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class ProcessAttendanceJob implements ShouldQueue
{
    use Queueable;

    public $timeout = 600;

    protected $uploadId;

    public function __construct($uploadId)
    {
        $this->uploadId = $uploadId;
    }

    public function handle(): void
    {
        $upload = AttendanceUpload::find($this->uploadId);
        if (!$upload) {
            return;
        }

        $upload->update([
            'status' => 'processing',
            'progress' => 10,
        ]);

        $path = storage_path('app/private/' . $upload->file_path);
        if (!file_exists($path)) {
            $upload->update([
                'status' => 'failed',
                'progress' => 0,
            ]);
            Log::error("Biometric upload file missing: {$path}");
            return;
        }

        $tz = config('app.timezone', 'Asia/Kolkata');

        // Build lookup maps for employees (never skip when company_id is null)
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

        $handle = fopen($path, 'r');
        if (!$handle) {
            $upload->update(['status' => 'failed', 'progress' => 0]);
            return;
        }

        $totalLines = 0;
        $processedLines = 0;
        $skippedLines = 0;
        // Nested array: [$employeeId][$date] => [['ts' => Carbon, 'mode' => 'in'|'out'|null], ...]
        $grouped = [];

        while (($line = fgets($handle)) !== false) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }
            $totalLines++;

            $parts = preg_split('/[\s,;]+/', $line);
            if (count($parts) < 3) {
                $skippedLines++;
                continue;
            }

            $rawId = trim($parts[0]);
            $timestampStr = trim($parts[1] . ' ' . $parts[2]);

            try {
                $ts = Carbon::parse($timestampStr, $tz);
            } catch (\Throwable $e) {
                $skippedLines++;
                continue;
            }

            // Resolve employee by employee_id code first, then user_id, then primary id
            $empKey = strtolower($rawId);
            $employee = $byCode[$empKey] ?? $byUserId[$rawId] ?? $byId[$rawId] ?? null;

            if (!$employee || !$employee->user_id) {
                $skippedLines++;
                continue;
            }

            // Optional punch mode detection (ZKTeco/eSSL standard: 0=IN, 1=OUT, 4=OT IN, 5=OT OUT)
            $mode = null;
            if (isset($parts[3])) {
                $statusToken = strtolower(trim($parts[3]));
                if (in_array($statusToken, ['0', 'in', 'check-in', 'checkin', '4'], true)) {
                    $mode = 'in';
                } elseif (in_array($statusToken, ['1', 'out', 'check-out', 'checkout', '5'], true)) {
                    $mode = 'out';
                }
            }

            $date = $ts->toDateString();
            $grouped[$employee->id][$date][] = [
                'ts' => $ts,
                'mode' => $mode,
                'employee' => $employee,
            ];
            $processedLines++;
        }

        fclose($handle);

        $calculator = app(AttendanceCalculationService::class);
        $insertedPunches = 0;

        foreach ($grouped as $empId => $dates) {
            foreach ($dates as $date => $entries) {
                usort($entries, fn($a, $b) => $a['ts']->getTimestamp() <=> $b['ts']->getTimestamp());
                $employee = $entries[0]['employee'];
                $companyId = $employee->user?->company_id ?? null;

                // Ensure AttendanceLog row exists first (using users.id as userid)
                $log = AttendanceLog::firstOrCreate(
                    [
                        'userid' => $employee->user_id,
                        'log_date' => $date,
                    ],
                    [
                        'company_id' => $companyId,
                        'status' => 1,
                        'log_status' => 'IN',
                        'timezone' => $tz,
                    ]
                );

                // Determine last punch type already stored for this day (for auto-toggle)
                $lastPunch = AttendancePunch::where('employee_id', $employee->id)
                    ->whereDate('log_date', $date)
                    ->orderByDesc('punched_at')
                    ->orderByDesc('id')
                    ->first();
                $nextType = $lastPunch ? ($lastPunch->punch_type === 'in' ? 'out' : 'in') : 'in';

                foreach ($entries as $entry) {
                    $punchedAt = $entry['ts'];

                    // Duplicate protection (exact same employee + timestamp)
                    $exists = AttendancePunch::where('employee_id', $employee->id)
                        ->whereDate('log_date', $date)
                        ->where('punched_at', $punchedAt->format('Y-m-d H:i:s'))
                        ->exists();
                    if ($exists) {
                        continue;
                    }

                    $punchType = $entry['mode'] ?? $nextType;
                    $nextType = $punchType === 'in' ? 'out' : 'in';

                    AttendancePunch::create([
                        'attendance_log_id' => $log->id,
                        'user_id' => $employee->user_id,
                        'employee_id' => $employee->id,
                        'log_date' => $date,
                        'punch_type' => $punchType,
                        'punched_at' => $punchedAt,
                        'source' => 'biometric_upload',
                        'timezone' => $tz,
                        'notes' => 'Imported via biometric log upload #' . $upload->id,
                    ]);
                    $insertedPunches++;
                }

                // Recalculate & sync summary to attendance_logs (shift, split duty, late, OT, working_hours in integer minutes)
                $summary = $calculator->calculateDailySummary($employee, $date, $tz);
                $log->update([
                    'company_id' => $companyId,
                    'punch_in' => $summary['first_punch_in'] ?? $log->punch_in,
                    'punch_out' => $summary['is_currently_in'] ? null : ($summary['last_punch_out'] ?? null),
                    'working_hours' => (int) ($summary['closed_worked_minutes'] ?? $summary['total_worked_minutes'] ?? 0),
                    'log_status' => $summary['is_currently_in'] ? 'IN' : 'OUT',
                    'attendance_status' => ($summary['late_minutes'] ?? 0) > 0 ? 'late' : 'present',
                ]);
            }
        }

        $upload->update([
            'total_records' => $totalLines,
            'processed_records' => $processedLines,
            'status' => 'completed',
            'progress' => 100,
        ]);

        Log::info("Biometric upload #{$upload->id} completed: total={$totalLines}, matched={$processedLines}, skipped={$skippedLines}, punches_inserted={$insertedPunches}");
    }
}
