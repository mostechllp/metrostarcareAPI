<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\ApiController;
use App\Models\Employee;
use App\Services\PayrollCalculationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PayrollIntegrationApiController extends ApiController
{
    public function __construct(
        private PayrollCalculationService $calculator
    ) {}

    /**
     * Preview auto-calculated monthly LOP, Overtime, Attendance & Net Pay breakdown.
     * GET /api/admin/payroll-integration/preview?month=12&year=2026&employee_id=1
     */
    public function preview(Request $request): JsonResponse
    {
        $data = $request->validate([
            'month' => 'required|integer|min:1|max:12',
            'year' => 'required|integer|min:2020|max:2100',
            'employee_id' => 'nullable|exists:employees,id',
        ]);

        if (!empty($data['employee_id'])) {
            $employee = Employee::findOrFail($data['employee_id']);
            return $this->success(
                $this->calculator->calculateMonthlyPayroll($employee, (int) $data['month'], (int) $data['year'])
            );
        }

        $employees = Employee::whereHas('user', fn($q) => $q->where('status', 'active')->where('type', '!=', 'admin'))->get();
        $records = $employees->map(
            fn($emp) => $this->calculator->calculateMonthlyPayroll($emp, (int) $data['month'], (int) $data['year'])
        )->values();

        return $this->success([
            'month' => (int) $data['month'],
            'year' => (int) $data['year'],
            'total_employees' => $records->count(),
            'total_lop_deduction' => round($records->sum('lop_deduction'), 2),
            'total_overtime_amount' => round($records->sum('overtime_amount'), 2),
            'total_net_pay' => round($records->sum('net_pay'), 2),
            'records' => $records,
        ]);
    }
}
