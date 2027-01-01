<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanySurveyResponse extends Model
{
    protected $fillable = [
        'survey_id',
        'employee_id',
        'answers',
        'submitted_at',
    ];

    protected $casts = [
        'answers' => 'array',
        'submitted_at' => 'datetime',
    ];

    public function survey()
    {
        return $this->belongsTo(CompanySurvey::class, 'survey_id');
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }
}
