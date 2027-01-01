<?php

namespace App\Http\Controllers\Api;

use App\Models\Employee;
use App\Models\ProfileUpdateRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProfileUpdateRequestApiController extends ApiController
{
    private const ALLOWED_FIELDS = ['personal_number', 'personal_email', 'address'];

    public function employeeIndex(): JsonResponse
    {
        $employee = Employee::where('user_id', auth('api')->id())->first();
        if (!$employee) {
            return $this->success([]);
        }

        $list = ProfileUpdateRequest::where('employee_id', $employee->id)
            ->with('reviewer:id,username,email')
            ->latest()
            ->get();

        return $this->success([
            'current_profile' => [
                'personal_number' => $employee->personal_number,
                'personal_email' => $employee->personal_email,
                'address' => $employee->address,
            ],
            'requests' => $list,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $employee = Employee::where('user_id', auth('api')->id())->first();
        if (!$employee) {
            return $this->error('Employee profile not found.', 404);
        }

        // Prevent duplicate pending requests
        $hasPending = ProfileUpdateRequest::where('employee_id', $employee->id)
            ->where('status', 'pending')
            ->exists();
        if ($hasPending) {
            return $this->error('You already have a pending profile update request. Please wait for Manager / Super Admin approval.', 422);
        }

        $validated = $request->validate([
            'personal_number' => 'nullable|string|max:50',
            'personal_email' => 'nullable|email|max:255',
            'address' => 'nullable|string|max:1000',
            'reason' => 'nullable|string|max:500',
        ]);

        $changes = [];
        $current = [];
        foreach (self::ALLOWED_FIELDS as $field) {
            if (!array_key_exists($field, $validated)) {
                continue;
            }
            $newVal = trim((string) ($validated[$field] ?? ''));
            $oldVal = trim((string) ($employee->$field ?? ''));
            if ($newVal !== '' && $newVal !== $oldVal) {
                $changes[$field] = $newVal;
                $current[$field] = $employee->$field;
            }
        }

        if (empty($changes)) {
            return $this->error('Please change at least one field (Phone, Email, or Address).', 422);
        }

        $record = ProfileUpdateRequest::create([
            'employee_id' => $employee->id,
            'user_id' => auth('api')->id(),
            'current_values' => $current,
            'requested_changes' => $changes,
            'reason' => $validated['reason'] ?? null,
            'status' => 'pending',
        ]);

        return $this->success($record, 'Profile update request submitted for approval.', 201);
    }

    public function adminIndex(Request $request): JsonResponse
    {
        $query = ProfileUpdateRequest::with(['employee:id,first_name,last_name,employee_id', 'reviewer:id,username,email'])->latest();
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        return $this->success($query->get());
    }

    public function review(Request $request, ProfileUpdateRequest $profileUpdateRequest): JsonResponse
    {
        $data = $request->validate([
            'status' => 'required|in:approved,rejected',
            'reviewer_remark' => 'nullable|string|max:500',
        ]);

        if ($profileUpdateRequest->status !== 'pending') {
            return $this->error('This request has already been reviewed.', 422);
        }

        $profileUpdateRequest->update([
            'status' => $data['status'],
            'reviewer_remark' => $data['reviewer_remark'] ?? null,
            'reviewed_by' => auth('api')->id(),
            'reviewed_at' => now(),
        ]);

        if ($data['status'] === 'approved' && $profileUpdateRequest->employee) {
            $safeUpdates = [];
            foreach (self::ALLOWED_FIELDS as $field) {
                if (isset($profileUpdateRequest->requested_changes[$field])) {
                    $safeUpdates[$field] = $profileUpdateRequest->requested_changes[$field];
                }
            }
            if (!empty($safeUpdates)) {
                $profileUpdateRequest->employee->update($safeUpdates);
            }
        }

        return $this->success(
            $profileUpdateRequest->load(['employee:id,first_name,last_name,employee_id', 'reviewer:id,username,email']),
            "Profile update request {$data['status']} successfully."
        );
    }
}
