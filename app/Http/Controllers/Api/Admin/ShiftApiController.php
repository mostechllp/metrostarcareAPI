<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\ApiController;
use App\Models\Employee;
use App\Models\EmployeeShift;
use App\Models\Shift;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ShiftApiController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $query = Shift::query()->withCount([
            'employeeShifts as active_assignments_count' => function ($q) {
                $q->activeOn(Carbon::today()->toDateString());
            },
        ]);

        if ($request->filled('employee_category') && in_array($request->employee_category, ['all', 'doctor', 'non_doctor'], true)) {
            $query->where('employee_category', $request->employee_category);
        }

        if ($request->has('is_split_duty')) {
            $query->where('is_split_duty', $request->boolean('is_split_duty'));
        }

        if ($request->has('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        $shifts = $query->orderBy('is_split_duty')->orderBy('start_time')->get();

        return $this->success($shifts);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:50|unique:shifts,code',
            'start_time' => 'required|date_format:H:i,H:i:s',
            'end_time' => 'required|date_format:H:i,H:i:s',
            'break_minutes' => 'nullable|integer|min:0|max:720',
            'required_hours' => 'nullable|numeric|min:1|max:24',
            'employee_category' => 'nullable|in:all,doctor,non_doctor',
            'is_split_duty' => 'nullable|boolean',
            'shift_segments' => 'nullable|array',
            'shift_segments.*.label' => 'required_with:shift_segments|string|max:100',
            'shift_segments.*.start_time' => 'required_with:shift_segments|date_format:H:i,H:i:s',
            'shift_segments.*.end_time' => 'required_with:shift_segments|date_format:H:i,H:i:s',
            'grace_period_minutes' => 'nullable|integer|min:0|max:120',
            'description' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);

        $data['employee_category'] = $data['employee_category'] ?? 'all';
        $data['break_minutes'] = $data['break_minutes'] ?? 0;
        $data['grace_period_minutes'] = $data['grace_period_minutes'] ?? 15;
        $data['is_split_duty'] = $request->boolean('is_split_duty', false);
        $data['is_active'] = $request->boolean('is_active', true);

        if (!isset($data['required_hours'])) {
            $data['required_hours'] = $data['employee_category'] === 'doctor' ? 8.00 : 9.00;
        }

        $shift = Shift::create($data);

        return $this->success($shift, 'Shift created successfully', 201);
    }

    public function show(Shift $shift): JsonResponse
    {
        $shift->loadCount([
            'employeeShifts as active_assignments_count' => function ($q) {
                $q->activeOn(Carbon::today()->toDateString());
            },
        ]);

        return $this->success($shift);
    }

    public function update(Request $request, Shift $shift): JsonResponse
    {
        $data = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'code' => ['nullable', 'string', 'max:50', Rule::unique('shifts', 'code')->ignore($shift->id)],
            'start_time' => 'sometimes|required|date_format:H:i,H:i:s',
            'end_time' => 'sometimes|required|date_format:H:i,H:i:s',
            'break_minutes' => 'nullable|integer|min:0|max:720',
            'required_hours' => 'nullable|numeric|min:1|max:24',
            'employee_category' => 'nullable|in:all,doctor,non_doctor',
            'is_split_duty' => 'nullable|boolean',
            'shift_segments' => 'nullable|array',
            'shift_segments.*.label' => 'required_with:shift_segments|string|max:100',
            'shift_segments.*.start_time' => 'required_with:shift_segments|date_format:H:i,H:i:s',
            'shift_segments.*.end_time' => 'required_with:shift_segments|date_format:H:i,H:i:s',
            'grace_period_minutes' => 'nullable|integer|min:0|max:120',
            'description' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);

        $shift->update($data);

        return $this->success($shift, 'Shift updated successfully');
    }

    public function destroy(Shift $shift): JsonResponse
    {
        $shift->delete();

        return $this->success(null, 'Shift deleted successfully');
    }

    /**
     * List employee shift assignments (supports rotating schedules & filters).
     */
    public function assignments(Request $request): JsonResponse
    {
        $query = EmployeeShift::with([
            'shift',
            'employee.user.department',
            'employee.user.designation',
        ])->where('is_active', true);

        if ($request->filled('shift_id')) {
            $query->where('shift_id', $request->shift_id);
        }

        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }

        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }

        if ($request->filled('date')) {
            $query->activeOn($request->date);
        }

        $assignments = $query->orderByDesc('effective_from')->paginate(50);

        return $this->success($assignments);
    }

    /**
     * Assign a shift to one or multiple employees, or all active employees in a department/designation.
     */
    public function assignShift(Request $request): JsonResponse
    {
        $data = $request->validate([
            'shift_id' => 'required|exists:shifts,id',
            'employee_ids' => 'nullable|array',
            'employee_ids.*' => 'integer|exists:employees,id',
            'department_id' => 'nullable|integer|exists:departments,id',
            'designation_id' => 'nullable|integer|exists:designations,id',
            'effective_from' => 'required|date',
            'effective_to' => 'nullable|date|after_or_equal:effective_from',
            'notes' => 'nullable|string|max:500',
        ]);

        $employeesQuery = Employee::with('user')->whereHas('user', function ($q) {
            $q->where('status', 'active');
        });

        if (!empty($data['employee_ids'])) {
            $employeesQuery->whereIn('id', $data['employee_ids']);
        } elseif (!empty($data['department_id']) || !empty($data['designation_id'])) {
            $employeesQuery->whereHas('user', function ($q) use ($data) {
                if (!empty($data['department_id'])) {
                    $q->where('department_id', $data['department_id']);
                }
                if (!empty($data['designation_id'])) {
                    $q->where('designation_id', $data['designation_id']);
                }
            });
        } else {
            return $this->error('Please select at least one employee, department, or designation.', 422);
        }

        $employees = $employeesQuery->get();

        if ($employees->isEmpty()) {
            return $this->error('No matching active employees found.', 404);
        }

        $assignedBy = auth('api')->id();
        $created = [];

        DB::transaction(function () use ($employees, $data, $assignedBy, &$created) {
            foreach ($employees as $employee) {
                // Close any open-ended assignment that overlaps strictly before the new start date
                EmployeeShift::where('employee_id', $employee->id)
                    ->where('is_active', true)
                    ->whereNull('effective_to')
                    ->whereDate('effective_from', '<', $data['effective_from'])
                    ->update([
                        'effective_to' => Carbon::parse($data['effective_from'])->subDay()->toDateString(),
                    ]);

                $created[] = EmployeeShift::create([
                    'employee_id' => $employee->id,
                    'shift_id' => $data['shift_id'],
                    'department_id' => $employee->user?->department_id,
                    'designation_id' => $employee->user?->designation_id,
                    'effective_from' => $data['effective_from'],
                    'effective_to' => $data['effective_to'] ?? null,
                    'notes' => $data['notes'] ?? null,
                    'is_active' => true,
                    'assigned_by' => $assignedBy,
                ]);
            }
        });

        return $this->success(
            ['assigned_count' => count($created)],
            'Shift assigned to ' . count($created) . ' employee(s) successfully',
            201
        );
    }

    public function deleteAssignment(EmployeeShift $assignment): JsonResponse
    {
        $assignment->delete();

        return $this->success(null, 'Shift assignment removed successfully');
    }

    /**
     * Employee Self-Service: fetch logged-in employee's current & upcoming assigned shifts.
     */
    public function myShift(Request $request): JsonResponse
    {
        $user = auth('api')->user();
        $employee = Employee::where('user_id', $user->id)->first();

        if (!$employee) {
            return $this->error('Employee profile not found.', 404);
        }

        $today = Carbon::today()->toDateString();

        $current = EmployeeShift::with('shift')
            ->where('employee_id', $employee->id)
            ->activeOn($today)
            ->orderByDesc('effective_from')
            ->first();

        $upcoming = EmployeeShift::with('shift')
            ->where('employee_id', $employee->id)
            ->where('is_active', true)
            ->whereDate('effective_from', '>', $today)
            ->orderBy('effective_from')
            ->get();

        return $this->success([
            'employee_category' => $employee->employee_category ?? 'non_doctor',
            'default_daily_hours' => $employee->getRequiredDailyHours(),
            'current_shift' => $current,
            'upcoming_shifts' => $upcoming,
        ]);
    }
}
