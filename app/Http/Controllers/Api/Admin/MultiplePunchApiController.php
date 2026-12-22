<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\ApiController;
use App\Models\AttendanceLog;
use App\Models\AttendancePunch;
use App\Models\Employee;
use App\Services\AttendanceCalculationService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MultiplePunchApiController extends ApiController
{
    public function __construct(
        private AttendanceCalculationService $calculator
    ) {}

    /**
     * Sync daily summary into legacy attendance_logs table so existing reports keep working.
     */
    private function syncAttendanceLog(Employee $employee, string $date, array $summary, ?string $tz = null): ?AttendanceLog
    {
        if ($summary['total_punches'] === 0) {
            return null;
        }

        $log = AttendanceLog::firstOrNew([
            'userid' => $employee->user_id,
            'log_date' => $date,
        ]);

        $log->company_id = $employee->user?->company_id;
        $log->punch_in = $summary['first_punch_in'] ?? $log->punch_in;
        $log->punch_out = $summary['is_currently_in'] ? null : $summary['last_punch_out'];
        $log->log_status = $summary['is_currently_in'] ? 'IN' : 'OUT';
        $log->working_hours = (int) ($summary['closed_worked_minutes'] ?? $summary['total_worked_minutes']);
        $log->is_overtime = $summary['overtime_minutes'] > 0;
        $log->attendance_status = $summary['late_minutes'] > 0 ? 'late' : 'present';
        $log->status = 'present';
        if ($tz) {
            $log->timezone = $tz;
        }
        $log->save();

        AttendancePunch::where('employee_id', $employee->id)
            ->whereDate('log_date', $date)
            ->whereNull('attendance_log_id')
            ->update(['attendance_log_id' => $log->id]);

        return $log;
    }

    /**
     * Employee Self-Service: record an unlimited IN or OUT punch.
     * POST /api/employee/multi-punch
     */
    public function employeePunch(Request $request): JsonResponse
    {
        $request->validate([
            'punch_type' => 'nullable|in:in,out',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'address' => 'nullable|string|max:500',
            'device_id' => 'nullable|string|max:100',
            'notes' => 'nullable|string|max:500',
        ]);

        $user = auth('api')->user();
        $employee = Employee::with('user')->where('user_id', $user->id)->first();
        if (!$employee) {
            return $this->error('Employee profile not found.', 404);
        }

        $tz = $request->header('X-Timezone') ?? $request->input('timezone') ?? config('app.timezone', 'Asia/Kolkata');
        $now = Carbon::now($tz);
        $today = $now->toDateString();

        // Auto-toggle IN/OUT if punch_type not explicitly sent
        $punchType = $request->punch_type;
        if (!$punchType) {
            $lastPunch = AttendancePunch::where('employee_id', $employee->id)
                ->whereDate('log_date', $today)
                ->orderByDesc('punched_at')
                ->orderByDesc('id')
                ->first();
            $punchType = ($lastPunch && $lastPunch->punch_type === 'in') ? 'out' : 'in';
        }

        $punch = AttendancePunch::create([
            'user_id' => $user->id,
            'employee_id' => $employee->id,
            'log_date' => $today,
            'punch_type' => $punchType,
            'punched_at' => $now->format('Y-m-d H:i:s'),
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'address' => $request->address,
            'device_id' => $request->device_id,
            'source' => $request->input('source', 'web'),
            'timezone' => $tz,
            'notes' => $request->notes,
            'created_by' => $user->id,
        ]);

        $summary = $this->calculator->calculateDailySummary($employee, $today, $tz);
        $this->syncAttendanceLog($employee, $today, $summary, $tz);

        return $this->success([
            'punch' => $punch,
            'summary' => $summary,
        ], 'Punch ' . strtoupper($punchType) . ' recorded successfully.', 201);
    }

    /**
     * Employee Self-Service: fetch daily multi-punch summary.
     * GET /api/employee/multi-punch/summary?date=YYYY-MM-DD
     */
    public function employeeSummary(Request $request): JsonResponse
    {
        $user = auth('api')->user();
        $employee = Employee::with('user')->where('user_id', $user->id)->first();
        if (!$employee) {
            return $this->error('Employee profile not found.', 404);
        }

        $tz = $request->header('X-Timezone') ?? config('app.timezone', 'Asia/Kolkata');
        $date = $request->get('date', Carbon::now($tz)->toDateString());

        $summary = $this->calculator->calculateDailySummary($employee, $date, $tz);

        return $this->success($summary);
    }

    /**
     * Admin / HR: fetch daily multi-punch summaries for one employee or all active employees.
     * GET /api/admin/multi-punch/summary?date=YYYY-MM-DD&employee_id=...
     */
    public function adminSummary(Request $request): JsonResponse
    {
        $date = $request->get('date', Carbon::today()->toDateString());

        if ($request->filled('employee_id')) {
            $employee = Employee::with('user')->find($request->employee_id);
            if (!$employee) {
                return $this->error('Employee not found.', 404);
            }
            return $this->success($this->calculator->calculateDailySummary($employee, $date));
        }

        $employees = Employee::with('user')
            ->whereHas('user', fn($q) => $q->where('status', 'active'))
            ->get();

        $summaries = $employees->map(
            fn($emp) => $this->calculator->calculateDailySummary($emp, $date)
        )->values();

        return $this->success([
            'date' => $date,
            'total_employees' => $summaries->count(),
            'records' => $summaries,
        ]);
    }

    /**
     * Admin / HR: manually add a missing punch entry (correction).
     * POST /api/admin/multi-punch
     */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'log_date' => 'required|date',
            'punch_type' => 'required|in:in,out',
            'punched_at' => 'required|date',
            'notes' => 'nullable|string|max:500',
        ]);

        $employee = Employee::with('user')->findOrFail($data['employee_id']);

        $punch = AttendancePunch::create([
            'user_id' => $employee->user_id,
            'employee_id' => $employee->id,
            'log_date' => Carbon::parse($data['log_date'])->toDateString(),
            'punch_type' => $data['punch_type'],
            'punched_at' => Carbon::parse($data['punched_at'])->format('Y-m-d H:i:s'),
            'source' => 'hr_correction',
            'notes' => $data['notes'] ?? 'Added by HR',
            'created_by' => auth('api')->id(),
        ]);

        $summary = $this->calculator->calculateDailySummary($employee, Carbon::parse($data['log_date'])->toDateString());
        $this->syncAttendanceLog($employee, Carbon::parse($data['log_date'])->toDateString(), $summary);

        return $this->success(['punch' => $punch, 'summary' => $summary], 'Punch entry added by HR.', 201);
    }

    /**
     * Admin / HR: update/correct an existing punch timestamp or type.
     * PUT /api/admin/multi-punch/{punch}
     */
    public function update(Request $request, AttendancePunch $punch): JsonResponse
    {
        $data = $request->validate([
            'punch_type' => 'sometimes|required|in:in,out',
            'punched_at' => 'sometimes|required|date',
            'notes' => 'nullable|string|max:500',
        ]);

        if (isset($data['punched_at'])) {
            $dt = Carbon::parse($data['punched_at']);
            $data['punched_at'] = $dt->format('Y-m-d H:i:s');
            $data['log_date'] = $dt->toDateString();
        }
        $data['source'] = 'hr_correction';

        $punch->update($data);

        $employee = Employee::with('user')->find($punch->employee_id);
        $summary = $employee
            ? $this->calculator->calculateDailySummary($employee, Carbon::parse($punch->log_date)->toDateString())
            : null;
        if ($employee && $summary) {
            $this->syncAttendanceLog($employee, Carbon::parse($punch->log_date)->toDateString(), $summary);
        }

        return $this->success(['punch' => $punch, 'summary' => $summary], 'Punch updated successfully.');
    }

    /**
     * Admin / HR: delete an erroneous punch entry.
     * DELETE /api/admin/multi-punch/{punch}
     */
    public function destroy(AttendancePunch $punch): JsonResponse
    {
        $employee = Employee::with('user')->find($punch->employee_id);
        $date = Carbon::parse($punch->log_date)->toDateString();
        $punch->delete();

        $summary = $employee ? $this->calculator->calculateDailySummary($employee, $date) : null;
        if ($employee && $summary) {
            $this->syncAttendanceLog($employee, $date, $summary);
        }

        return $this->success(['summary' => $summary], 'Punch deleted successfully.');
    }
}
