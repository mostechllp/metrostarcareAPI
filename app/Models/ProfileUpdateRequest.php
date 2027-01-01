<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfileUpdateRequest extends Model
{
    protected $fillable = [
        'employee_id',
        'user_id',
        'current_values',
        'requested_changes',
        'reason',
        'status',
        'reviewed_by',
        'reviewer_remark',
        'reviewed_at',
    ];

    protected $casts = [
        'current_values' => 'array',
        'requested_changes' => 'array',
        'reviewed_at' => 'datetime',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
