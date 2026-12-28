<?php

namespace App\Http\Controllers\Api;

use App\Models\Employee;
use App\Models\EmployeeSalaryComponent;
use App\Models\LeaveAllocation;
use App\Models\LeaveEncashment;
use App\Models\LeaveRequest;
use App\Models\LeaveType;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LeaveEncashmentApiController extends ApiController
{
    /**
     * Compute employee's per-day salary rate (monthly salary / 30 or working days).
     */
    private function getPerDayRate(Employee $employee): float
    {
        $monthlySalary = (float) EmployeeSalaryComponent::where('employee_id', $employee->id)->sum('value');
        if ($monthlySalary <= 0) {
            return 0.0;
        }
        return round($monthlySalary / 30, 2);
    }

    /**
     * Calculate available encashable balance for an employee + leave type.
     */
    private function getAvailableBalance(Employee $employee, int $leaveTypeId, int $year): float
    {
        $allocated = (float) LeaveAllocation::where('employee_id', $employee->id)
            ->where('leave_type_id', $leaveTypeId)
            ->where('year', $year)
            ->sum('allocated_days');

        $used = (float) LeaveRequest::where('employee_id', $employee->id)
            ->where('leave_type_id', $leaveTypeId)
            ->whereYear('start_date', $year)
            ->whereRaw('LOWER(status) = ?', ['approved'])
            ->sum('duration_days');

        $pendingEncash = (float) LeaveEncashment::where('employee_id', $employee->id)
            ->where('leave_type_id', $leaveTypeId)
            ->where('year', $year)
            ->where('status', 'pending')
            ->sum('days');

        return max(0, round($allocated - $used - $pendingEncash, 2));
    }

    /**
     * Employee: list own leave encashment requests + eligible balances.
     */
    public function myEncashments(Request $request): JsonResponse
    {
        $user = $request->user();
        $employee = $user ? Employee::where('user_id', $user->id)->first() : null;

        if (!$employee) {
            return $this->error('Employee profile not found.', 404);
        }

        $year = (int) $request->input('year', date('Y'));
        $perDayRate = $this->getPerDayRate($employee);

        $claims = LeaveEncashment::with(['leaveType:id,name', 'approver:id,username,email'])
            ->where('employee_id', $employee->id)
            ->orderByDesc('created_at')
            ->get();

        // Build encashable leave balances (exclude LOP / Unpaid)
        $leaveTypes = LeaveType::where('status', true)->get()->filter(function ($lt) {
            $name = strtolower($lt->name ?? '');
            return !str_contains($name, 'loss of pay')
                && !str_contains($name, 'lop')
                && !str_contains($name, 'unpaid')
                && !str_contains($name, 'weekly off');
        });

        $balances = $leaveTypes->map(function ($lt) use ($employee, $year) {
            return [
                'leave_type_id' => $lt->id,
                'name' => $lt->name,
                'available' => $this->getAvailableBalance($employee, $lt->id, $year),
            ];
        })->values();

        return $this->success([
            'year' => $year,
            'per_day_rate' => $perDayRate,
            'balances' => $balances,
            'requests' => $claims,
        ], 'Leave encashments fetched successfully.');
    }

    /**
     * Employee: submit a leave encashment request.
     */
    public function storeEncashment(Request $request): JsonResponse
    {
        $user = $request->user();
        $employee = $user ? Employee::where('user_id', $user->id)->first() : null;

        if (!$employee) {
            return $this->error('Employee profile not found.', 404);
        }

        $data = $request->validate([
            'leave_type_id' => 'required|exists:leave_types,id',
            'days' => 'required|numeric|min:0.5|max:60',
            'year' => 'nullable|integer|min:2020|max:2100',
            'reason' => 'nullable|string|max:1000',
        ]);

        $leaveType = LeaveType::findOrFail($data['leave_type_id']);
        $ltName = strtolower($leaveType->name ?? '');
        if (str_contains($ltName, 'loss of pay') || str_contains($ltName, 'lop') || str_contains($ltName, 'unpaid')) {
            return $this->error('Loss Of Pay / Unpaid leave cannot be encashed.', 422);
        }

        $year = (int) ($data['year'] ?? date('Y'));
        $available = $this->getAvailableBalance($employee, $leaveType->id, $year);

        if ((float) $data['days'] > $available) {
            return $this->error(
                "Requested {$data['days']} day(s) exceeds available {$leaveType->name} balance ({$available} day(s)).",
                422
            );
        }

        $perDayRate = $this->getPerDayRate($employee);
        $amount = round($perDayRate * (float) $data['days'], 2);

        $encashment = LeaveEncashment::create([
            'employee_id' => $employee->id,
            'user_id' => $user->id,
            'leave_type_id' => $leaveType->id,
            'year' => $year,
            'days' => $data['days'],
            'per_day_rate' => $perDayRate,
            'amount' => $amount,
            'reason' => $data['reason'] ?? null,
            'status' => 'pending',
            'payment_status' => 'unpaid',
            'payout_month' => Carbon::now()->format('Y-m'),
        ]);

        return $this->success(
            $encashment->load('leaveType:id,name'),
            'Leave encashment request submitted successfully.',
            201
        );
    }

    /**
     * Employee: delete own pending encashment request.
     */
    public function deleteEncashment(Request $request, $id): JsonResponse
    {
        $user = $request->user();
        $employee = $user ? Employee::where('user_id', $user->id)->first() : null;

        if (!$employee) {
            return $this->error('Employee profile not found.', 404);
        }

        $encashment = LeaveEncashment::where('employee_id', $employee->id)->find($id);
        if (!$encashment) {
            return $this->error('Encashment request not found.', 404);
        }

        if ($encashment->status !== 'pending') {
            return $this->error('Only pending encashment requests can be deleted.', 422);
        }

        $encashment->delete();

        return $this->success(null, 'Encashment request deleted successfully.');
    }

    /**
     * Admin / HR: list all leave encashment requests.
     */
    public function index(Request $request): JsonResponse
    {
        $query = LeaveEncashment::with([
            'employee.user.department:id,name',
            'leaveType:id,name',
            'approver:id,username,email',
        ]);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        if ($request->filled('leave_type_id')) {
            $query->where('leave_type_id', $request->leave_type_id);
        }

        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }

        $items = $query->orderByDesc('created_at')->get();

        return $this->success($items, 'Leave encashments fetched successfully.');
    }

    /**
     * Admin / HR: approve or reject a leave encashment request.
     * On approve, deducts days from leave_allocations inside a DB transaction.
     */
    public function updateStatus(Request $request, $id): JsonResponse
    {
        $encashment = LeaveEncashment::find($id);
        if (!$encashment) {
            return $this->error('Encashment request not found.', 404);
        }

        if ($encashment->status !== 'pending') {
            return $this->error('This encashment request has already been processed.', 422);
        }

        $data = $request->validate([
            'status' => 'required|in:approved,rejected',
            'amount' => 'nullable|numeric|min:0',
            'payout_month' => 'nullable|date_format:Y-m',
            'admin_remark' => 'nullable|string|max:1000',
        ]);

        DB::transaction(function () use ($encashment, $data, $request) {
            $update = [
                'status' => $data['status'],
                'admin_remark' => $data['admin_remark'] ?? $encashment->admin_remark,
                'approved_by' => $request->user()?->id,
            ];

            if (array_key_exists('amount', $data) && $data['amount'] !== null && $data['amount'] !== '') {
                $update['amount'] = $data['amount'];
            }

            if (!empty($data['payout_month'])) {
                $update['payout_month'] = $data['payout_month'];
            }

            // Deduct from employee's LeaveAllocation balance upon approval (only once)
            if ($data['status'] === 'approved' && !$encashment->balance_deducted) {
                $allocation = LeaveAllocation::where('employee_id', $encashment->employee_id)
                    ->where('leave_type_id', $encashment->leave_type_id)
                    ->where('year', $encashment->year)
                    ->first();

                if ($allocation) {
                    $newAllocated = max(0, (float) $allocation->allocated_days - (float) $encashment->days);
                    $allocation->update(['allocated_days' => $newAllocated]);
                }
                $update['balance_deducted'] = true;
            }

            $encashment->update($update);
        });

        return $this->success(
            $encashment->fresh(['employee.user.department:id,name', 'leaveType:id,name', 'approver:id,username,email']),
            "Leave encashment {$data['status']} successfully."
        );
    }

    /**
     * Admin / HR: mark an approved leave encashment as paid/unpaid.
     */
    public function updatePaymentStatus(Request $request, $id): JsonResponse
    {
        $encashment = LeaveEncashment::find($id);
        if (!$encashment) {
            return $this->error('Encashment request not found.', 404);
        }

        if ($encashment->status !== 'approved') {
            return $this->error('Only approved encashment requests can be marked as paid.', 422);
        }

        $data = $request->validate([
            'payment_status' => 'required|in:paid,unpaid',
            'payout_month' => 'nullable|date_format:Y-m',
            'paid_at' => 'nullable|date',
            'amount' => 'nullable|numeric|min:0',
        ]);

        $update = [
            'payment_status' => $data['payment_status'],
            'payout_month' => $data['payout_month'] ?? $encashment->payout_month,
            'paid_at' => $data['payment_status'] === 'paid'
                ? ($data['paid_at'] ?? Carbon::today()->toDateString())
                : null,
        ];

        if (array_key_exists('amount', $data) && $data['amount'] !== null && $data['amount'] !== '') {
            $update['amount'] = $data['amount'];
        }

        $encashment->update($update);

        return $this->success(
            $encashment->fresh(['employee.user.department:id,name', 'leaveType:id,name', 'approver:id,username,email']),
            "Leave encashment marked as {$data['payment_status']}."
        );
    }
}
