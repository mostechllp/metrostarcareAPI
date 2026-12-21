<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AttendancePunch extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'attendance_log_id',
        'user_id',
        'employee_id',
        'log_date',
        'punch_type',
        'punched_at',
        'latitude',
        'longitude',
        'address',
        'device_id',
        'source',
        'timezone',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'log_date' => 'date',
        'punched_at' => 'datetime',
        'latitude' => 'float',
        'longitude' => 'float',
    ];

    public function attendanceLog()
    {
        return $this->belongsTo(AttendanceLog::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function scopeForDate($query, string $date)
    {
        return $query->whereDate('log_date', $date);
    }

    public function scopeForEmployee($query, int $employeeId)
    {
        return $query->where('employee_id', $employeeId);
    }
}
