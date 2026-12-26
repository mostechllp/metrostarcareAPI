<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OvertimeClaim extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'employee_id',
        'user_id',
        'claim_date',
        'hours',
        'amount',
        'reason',
        'status',
        'payment_status',
        'payout_month',
        'paid_at',
        'approved_by',
        'admin_remark',
    ];

    protected $casts = [
        'claim_date' => 'date:Y-m-d',
        'paid_at' => 'date:Y-m-d',
        'hours' => 'decimal:2',
        'amount' => 'decimal:2',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
