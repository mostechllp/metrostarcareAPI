<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LeaveRequest extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'employee_id',
        'leave_type_id',
        'start_date',
        'end_date',
        'reason',
        'duration_days',
        'claim_salary',
        'is_lop',
        'split_group_id',
        'document',
        'status',
        'approval_stage',
        'team_lead_id',
        'team_lead_remark',
        'team_lead_action_at',
        'manager_id',
        'manager_remark',
        'manager_action_at',
        'approved_by',
        'admin_remark',
        'session1',
        'session2'
    ];

    protected $casts = [
        'start_date'          => 'date:Y-m-d',
        'end_date'            => 'date:Y-m-d',
        'is_lop'              => 'boolean',
        'team_lead_action_at' => 'datetime',
        'manager_action_at'   => 'datetime',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function leaveType()
    {
        return $this->belongsTo(LeaveType::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function teamLead()
    {
        return $this->belongsTo(User::class, 'team_lead_id');
    }

    public function manager()
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    public function attributesToArray()
    {
        $attributes = parent::attributesToArray();

        if (isset($attributes['start_date']) && $this->start_date) {
            $attributes['start_date'] = $this->start_date->format('Y-m-d');
        }
        if (isset($attributes['end_date']) && $this->end_date) {
            $attributes['end_date'] = $this->end_date->format('Y-m-d');
        }

        return $attributes;
    }
}
