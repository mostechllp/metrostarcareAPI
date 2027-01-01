<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CompanySurvey extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title',
        'description',
        'quarter_label',
        'questions',
        'start_date',
        'end_date',
        'status',
        'created_by',
    ];

    protected $casts = [
        'questions' => 'array',
        'start_date' => 'date:Y-m-d',
        'end_date' => 'date:Y-m-d',
    ];

    public function responses()
    {
        return $this->hasMany(CompanySurveyResponse::class, 'survey_id');
    }
}
