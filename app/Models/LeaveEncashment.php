<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LeaveEncashment extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'employee_id',
        'user_id',
        'leave_type_id',
        'year',
        'days',
        'per_day_rate',
        'amount',
        'reason',
        'status',
        'payment_status',
        'payout_month',
        'paid_at',
        'balance_deducted',
        'approved_by',
        'admin_remark',
    ];

    protected $casts = [
        'year' => 'integer',
        'days' => 'decimal:2',
        'per_day_rate' => 'decimal:2',
        'amount' => 'decimal:2',
        'paid_at' => 'date:Y-m-d',
        'balance_deducted' => 'boolean',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function leaveType()
    {
        return $this->belongsTo(LeaveType::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
