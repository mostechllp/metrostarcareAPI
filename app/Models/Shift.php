<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Shift extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'code',
        'start_time',
        'end_time',
        'break_minutes',
        'break_type',
        'required_hours',
        'employee_category',
        'is_split_duty',
        'shift_segments',
        'grace_period_minutes',
        'description',
        'is_active',
    ];

    protected $casts = [
        'required_hours' => 'decimal:2',
        'break_minutes' => 'integer',
        'grace_period_minutes' => 'integer',
        'is_split_duty' => 'boolean',
        'shift_segments' => 'array',
        'is_active' => 'boolean',
    ];

    public function employeeShifts()
    {
        return $this->hasMany(EmployeeShift::class);
    }

    /**
     * Calculate scheduled working minutes for this shift.
     * Supports both regular shifts and split-duty segments.
     */
    public function getScheduledMinutes(): int
    {
        if ($this->is_split_duty && is_array($this->shift_segments) && count($this->shift_segments) > 0) {
            $total = 0;
            foreach ($this->shift_segments as $segment) {
                if (!empty($segment['start_time']) && !empty($segment['end_time'])) {
                    $start = Carbon::parse($segment['start_time']);
                    $end = Carbon::parse($segment['end_time']);
                    if ($end->lessThan($start)) {
                        $end->addDay();
                    }
                    $segMinutes = $start->diffInMinutes($end);
                    $segBreak = (int) ($segment['break_minutes'] ?? 0);
                    $total += max(0, $segMinutes - $segBreak);
                }
            }
            return $total;
        }

        $start = Carbon::parse($this->start_time);
        $end = Carbon::parse($this->end_time);
        if ($end->lessThan($start)) {
            $end->addDay();
        }

        return max(0, $start->diffInMinutes($end) - (int) $this->break_minutes);
    }
}
