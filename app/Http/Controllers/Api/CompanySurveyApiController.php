<?php

namespace App\Http\Controllers\Api;

use App\Models\CompanySurvey;
use App\Models\CompanySurveyResponse;
use App\Models\Employee;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CompanySurveyApiController extends ApiController
{
    public function adminIndex(): JsonResponse
    {
        $surveys = CompanySurvey::withCount('responses')->latest()->get();
        return $this->success($surveys);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'quarter_label' => 'nullable|string|max:50',
            'questions' => 'required|array|min:1',
            'questions.*.text' => 'required|string|max:500',
            'questions.*.type' => 'nullable|in:rating,text,yes_no',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
        ]);

        $normalized = [];
        foreach (array_values($data['questions']) as $i => $q) {
            $normalized[] = [
                'id' => $i + 1,
                'text' => $q['text'],
                'type' => $q['type'] ?? 'rating',
            ];
        }

        $survey = CompanySurvey::create([
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'quarter_label' => $data['quarter_label'] ?? ('Q' . now()->quarter . ' ' . now()->year),
            'questions' => $normalized,
            'start_date' => $data['start_date'] ?? now()->toDateString(),
            'end_date' => $data['end_date'] ?? now()->addDays(14)->toDateString(),
            'status' => 'active',
            'created_by' => auth('api')->id(),
        ]);

        return $this->success($survey, 'Quarterly survey created successfully.', 201);
    }

    public function toggleStatus(CompanySurvey $survey): JsonResponse
    {
        $survey->update([
            'status' => $survey->status === 'active' ? 'closed' : 'active',
        ]);
        return $this->success($survey, 'Survey status updated.');
    }

    public function responses(CompanySurvey $survey): JsonResponse
    {
        $list = $survey->responses()->with('employee:id,first_name,last_name,employee_id')->latest('submitted_at')->get();
        return $this->success([
            'survey' => $survey,
            'responses' => $list,
        ]);
    }

    public function employeeIndex(): JsonResponse
    {
        $employee = Employee::where('user_id', auth('api')->id())->first();
        $surveys = CompanySurvey::where('status', 'active')->latest()->get()->map(function ($s) use ($employee) {
            $submitted = $employee
                ? CompanySurveyResponse::where('survey_id', $s->id)->where('employee_id', $employee->id)->exists()
                : false;
            $s->already_submitted = $submitted;
            return $s;
        });

        return $this->success($surveys);
    }

    public function submit(Request $request, CompanySurvey $survey): JsonResponse
    {
        $employee = Employee::where('user_id', auth('api')->id())->first();
        if (!$employee) {
            return $this->error('Employee profile not found.', 404);
        }

        if ($survey->status !== 'active') {
            return $this->error('This survey is closed.', 422);
        }

        $exists = CompanySurveyResponse::where('survey_id', $survey->id)
            ->where('employee_id', $employee->id)
            ->exists();
        if ($exists) {
            return $this->error('You have already submitted this survey.', 422);
        }

        $data = $request->validate([
            'answers' => 'required|array|min:1',
        ]);

        $response = CompanySurveyResponse::create([
            'survey_id' => $survey->id,
            'employee_id' => $employee->id,
            'answers' => $data['answers'],
            'submitted_at' => now(),
        ]);

        return $this->success($response, 'Survey submitted successfully. Thank you!', 201);
    }
}
