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

class ProcessAttendanceChunkJob implements ShouldQueue
{
    use Queueable;

    public $timeout = 300;

    protected $lines;
    protected $uploadId;

    public function __construct($lines, $uploadId)
    {
        $this->lines = $lines;
        $this->uploadId = $uploadId;
    }

    public function handle(): void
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

        $grouped = [];

        foreach ($this->lines as $line) {
            $parts = preg_split('/[\s,;]+/', trim($line));
            if (count($parts) < 3) {
                continue;
            }

            $rawId = trim($parts[0]);
            $timestampStr = trim($parts[1] . ' ' . $parts[2]);

            try {
                $ts = Carbon::parse($timestampStr, $tz);
            } catch (\Throwable $e) {
                continue;
            }

            $employee = $byCode[strtolower($rawId)] ?? $byUserId[$rawId] ?? $byId[$rawId] ?? null;
            if (!$employee || !$employee->user_id) {
                continue;
            }

            $date = $ts->toDateString();
            $grouped[$employee->id][$date][] = ['ts' => $ts, 'employee' => $employee];
        }

        $calculator = app(AttendanceCalculationService::class);

        foreach ($grouped as $empId => $dates) {
            foreach ($dates as $date => $entries) {
                usort($entries, fn($a, $b) => $a['ts']->getTimestamp() <=> $b['ts']->getTimestamp());
                $employee = $entries[0]['employee'];
                $companyId = $employee->user?->company_id ?? null;

                $log = AttendanceLog::firstOrCreate(
                    ['userid' => $employee->user_id, 'log_date' => $date],
                    ['company_id' => $companyId, 'status' => 1, 'log_status' => 'IN', 'timezone' => $tz]
                );

                $lastPunch = AttendancePunch::where('employee_id', $employee->id)
                    ->whereDate('log_date', $date)
                    ->orderByDesc('punched_at')
                    ->first();
                $nextType = $lastPunch ? ($lastPunch->punch_type === 'in' ? 'out' : 'in') : 'in';

                foreach ($entries as $entry) {
                    $ts = $entry['ts'];
                    $exists = AttendancePunch::where('employee_id', $employee->id)
                        ->whereDate('log_date', $date)
                        ->where('punched_at', $ts->format('Y-m-d H:i:s'))
                        ->exists();
                    if ($exists) {
                        continue;
                    }

                    AttendancePunch::create([
                        'attendance_log_id' => $log->id,
                        'user_id' => $employee->user_id,
                        'employee_id' => $employee->id,
                        'log_date' => $date,
                        'punch_type' => $nextType,
                        'punched_at' => $ts,
                        'source' => 'biometric_upload',
                        'timezone' => $tz,
                        'notes' => 'Imported via biometric chunk upload #' . $this->uploadId,
                    ]);
                    $nextType = $nextType === 'in' ? 'out' : 'in';
                }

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

        $upload = AttendanceUpload::find($this->uploadId);
        if ($upload) {
            $upload->increment('processed_records', count($this->lines));
            if ($upload->total_records > 0) {
                $progress = round(($upload->processed_records / $upload->total_records) * 100);
                $upload->update(['progress' => min($progress, 95)]);
            }
            if ($upload->processed_records >= $upload->total_records) {
                $upload->update(['status' => 'completed', 'progress' => 100]);
            }
        }
    }
}
