<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\ApiController;
use App\Models\LeaveRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class LeaveApiController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $status = $request->get('status');
        $employee_id = $request->get('employee_id');
        $authUser = auth('api')->user();

        $query = LeaveRequest::with([
            'employee.user',
            'leaveType',
            'approver',
            'teamLead',
            'manager',
        ])->latest();

        // Scope Team Lead / Department Head to their own department only
        if ($authUser && strtolower((string) $authUser->type) === 'team_lead' && $authUser->department_id) {
            $deptId = $authUser->department_id;
            $query->whereHas('employee.user', function ($q) use ($deptId) {
                $q->where('department_id', $deptId);
            });
        }

        if ($status) {
            $query->where('status', $status);
        }

        if ($employee_id) {
            $query->where('employee_id', $employee_id);
        }

        $perPage = $request->has('per_page')
            ? max(1, $request->integer('per_page'))
            : max($query->count(), 1);

        $leaveRequests = $query->paginate($perPage);

        return $this->success($leaveRequests);
    }

    public function show(LeaveRequest $leaveRequest): JsonResponse
    {
        return $this->success($leaveRequest->load(['employee.user', 'leaveType', 'approver', 'teamLead', 'manager']));
    }

    public function recommend(Request $request, LeaveRequest $leaveRequest): JsonResponse
    {
        $request->validate([
            'remark' => 'required|string|max:1000',
            'action' => 'nullable|in:forward,recommend',
        ]);

        $authUser = auth('api')->user();
        $userType = strtolower((string) ($authUser?->type ?? ''));

        if ($userType === 'team_lead') {
            if ($authUser->department_id && $leaveRequest->employee?->user?->department_id !== $authUser->department_id) {
                return $this->error('You can only review leave requests for your own department.', 403);
            }

            $leaveRequest->update([
                'team_lead_id' => $authUser->id,
                'team_lead_remark' => $request->remark,
                'team_lead_action_at' => now(),
                'approval_stage' => 'pending_manager',
            ]);
        } else {
            // Manager / HR forwarding to Super Admin for final approval
            $leaveRequest->update([
                'manager_id' => $authUser?->id,
                'manager_remark' => $request->remark,
                'manager_action_at' => now(),
                'approval_stage' => 'pending_super_admin',
            ]);
        }

        return $this->success(
            $leaveRequest->load(['employee.user', 'leaveType', 'approver', 'teamLead', 'manager']),
            'Leave recommendation forwarded successfully.'
        );
    }

    public function updateStatus(Request $request, LeaveRequest $leaveRequest): JsonResponse
    {
        $request->validate([
            'status' => 'required|in:approved,rejected',
            'admin_remark' => 'nullable|string',
            'is_lop' => 'nullable|boolean',
        ]);

        $update = [
            'status' => $request->status,
            'approval_stage' => $request->status,
            'admin_remark' => $request->admin_remark,
            'approved_by' => auth('api')->id(),
        ];

        if ($request->has('is_lop')) {
            $update['is_lop'] = $request->boolean('is_lop');
        }

        $leaveRequest->update($update);

        return $this->success($leaveRequest->load(['employee.user', 'leaveType', 'approver', 'teamLead', 'manager']), "Leave request {$request->status} successfully.");
    }
}
