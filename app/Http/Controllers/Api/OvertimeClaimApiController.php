<?php

namespace App\Http\Controllers\Api;

use App\Models\Employee;
use App\Models\OvertimeClaim;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OvertimeClaimApiController extends ApiController
{
    /**
     * Employee: list own overtime claims.
     */
    public function myClaims(Request $request): JsonResponse
    {
        $user = $request->user();
        $employee = $user ? Employee::where('user_id', $user->id)->first() : null;

        if (!$employee) {
            return $this->error('Employee profile not found.', 404);
        }

        $query = OvertimeClaim::with(['approver:id,username,email'])
            ->where('employee_id', $employee->id);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        if ($request->filled('month')) {
            try {
                $dt = Carbon::createFromFormat('Y-m', $request->month);
                $query->whereYear('claim_date', $dt->year)->whereMonth('claim_date', $dt->month);
            } catch (\Throwable $e) {
                // ignore invalid filter
            }
        }

        $claims = $query->orderByDesc('claim_date')->orderByDesc('id')->get();

        return $this->success($claims, 'Overtime claims fetched successfully.');
    }

    /**
     * Employee: submit a new overtime claim (tracked separately from regular monthly payroll).
     */
    public function storeClaim(Request $request): JsonResponse
    {
        $user = $request->user();
        $employee = $user ? Employee::where('user_id', $user->id)->first() : null;

        if (!$employee) {
            return $this->error('Employee profile not found.', 404);
        }

        $data = $request->validate([
            'claim_date' => 'required|date',
            'hours' => 'required|numeric|min:0.25|max:24',
            'reason' => 'required|string|max:1000',
        ]);

        // Default payout month = following month (e.g., Dec OT -> Jan payout)
        $defaultPayoutMonth = Carbon::parse($data['claim_date'])->addMonthNoOverflow()->format('Y-m');

        $claim = OvertimeClaim::create([
            'employee_id' => $employee->id,
            'user_id' => $user->id,
            'claim_date' => $data['claim_date'],
            'hours' => $data['hours'],
            'reason' => $data['reason'],
            'status' => 'pending',
            'payment_status' => 'unpaid',
            'payout_month' => $defaultPayoutMonth,
        ]);

        return $this->success($claim, 'Overtime claim submitted successfully.', 201);
    }

    /**
     * Employee: delete own pending overtime claim.
     */
    public function deleteClaim(Request $request, $id): JsonResponse
    {
        $user = $request->user();
        $employee = $user ? Employee::where('user_id', $user->id)->first() : null;

        if (!$employee) {
            return $this->error('Employee profile not found.', 404);
        }

        $claim = OvertimeClaim::where('employee_id', $employee->id)->find($id);
        if (!$claim) {
            return $this->error('Overtime claim not found.', 404);
        }

        if ($claim->status !== 'pending') {
            return $this->error('Only pending overtime claims can be deleted.', 422);
        }

        $claim->delete();

        return $this->success(null, 'Overtime claim deleted successfully.');
    }

    /**
     * Admin / HR: list all overtime claims with filters.
     */
    public function index(Request $request): JsonResponse
    {
        $query = OvertimeClaim::with([
            'employee.user.department:id,name',
            'employee.user.designation:id,name',
            'approver:id,username,email',
        ]);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }

        if ($request->filled('month')) {
            try {
                $dt = Carbon::createFromFormat('Y-m', $request->month);
                $query->whereYear('claim_date', $dt->year)->whereMonth('claim_date', $dt->month);
            } catch (\Throwable $e) {
                // ignore invalid filter
            }
        }

        if ($request->filled('payout_month')) {
            $query->where('payout_month', $request->payout_month);
        }

        $claims = $query->orderByDesc('claim_date')->orderByDesc('id')->get();

        return $this->success($claims, 'Overtime claims fetched successfully.');
    }

    /**
     * Admin / HR: approve or reject an overtime claim.
     */
    public function updateStatus(Request $request, $id): JsonResponse
    {
        $claim = OvertimeClaim::find($id);
        if (!$claim) {
            return $this->error('Overtime claim not found.', 404);
        }

        $data = $request->validate([
            'status' => 'required|in:approved,rejected',
            'amount' => 'nullable|numeric|min:0',
            'payout_month' => 'nullable|date_format:Y-m',
            'admin_remark' => 'nullable|string|max:1000',
        ]);

        $update = [
            'status' => $data['status'],
            'admin_remark' => $data['admin_remark'] ?? $claim->admin_remark,
            'approved_by' => $request->user()?->id,
        ];

        if (array_key_exists('amount', $data) && $data['amount'] !== null && $data['amount'] !== '') {
            $update['amount'] = $data['amount'];
        }

        if (!empty($data['payout_month'])) {
            $update['payout_month'] = $data['payout_month'];
        }

        $claim->update($update);

        return $this->success(
            $claim->fresh(['employee.user.department:id,name', 'approver:id,username,email']),
            "Overtime claim {$data['status']} successfully."
        );
    }

    /**
     * Admin / HR: mark an approved overtime claim as paid/unpaid (separate payout cycle).
     */
    public function updatePaymentStatus(Request $request, $id): JsonResponse
    {
        $claim = OvertimeClaim::find($id);
        if (!$claim) {
            return $this->error('Overtime claim not found.', 404);
        }

        if ($claim->status !== 'approved') {
            return $this->error('Only approved overtime claims can be marked as paid.', 422);
        }

        $data = $request->validate([
            'payment_status' => 'required|in:paid,unpaid',
            'payout_month' => 'nullable|date_format:Y-m',
            'paid_at' => 'nullable|date',
            'amount' => 'nullable|numeric|min:0',
        ]);

        $update = [
            'payment_status' => $data['payment_status'],
            'payout_month' => $data['payout_month'] ?? $claim->payout_month,
            'paid_at' => $data['payment_status'] === 'paid'
                ? ($data['paid_at'] ?? Carbon::today()->toDateString())
                : null,
        ];

        if (array_key_exists('amount', $data) && $data['amount'] !== null && $data['amount'] !== '') {
            $update['amount'] = $data['amount'];
        }

        $claim->update($update);

        return $this->success(
            $claim->fresh(['employee.user.department:id,name', 'approver:id,username,email']),
            "Overtime claim marked as {$data['payment_status']}."
        );
    }
}
