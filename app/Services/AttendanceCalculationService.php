<?php

namespace App\Services;

use App\Models\AttendancePunch;
use App\Models\Employee;
use App\Models\EmployeeShift;
use App\Models\WorkingHour;
use Carbon\Carbon;

class AttendanceCalculationService
{
    /**
     * Resolve the effective shift (or fallback working hours) for an employee on a given date.
     */
    public function resolveScheduleForDate(Employee $employee, string $date): array
    {
        $assignment = EmployeeShift::with('shift')
            ->where('employee_id', $employee->id)
            ->activeOn($date)
            ->orderByDesc('effective_from')
            ->first();

        if ($assignment && $assignment->shift) {
            $shift = $assignment->shift;
            $requiredMinutes = $shift->getScheduledMinutes();
            if ($requiredMinutes <= 0) {
                $requiredMinutes = (int) round(((float) $shift->required_hours) * 60);
            }

            return [
                'source' => 'shift',
                'shift_id' => $shift->id,
                'shift_name' => $shift->name,
                'is_split_duty' => (bool) $shift->is_split_duty,
                'shift_segments' => $shift->shift_segments,
                'start_time' => $shift->start_time,
                'end_time' => $shift->end_time,
                'grace_period_minutes' => (int) ($shift->grace_period_minutes ?? 15),
                'required_minutes' => $requiredMinutes,
                'required_hours' => round($requiredMinutes / 60, 2),
            ];
        }

        // Fallback to global WorkingHour + Employee category default daily hours (Doctor: 8h, Non-Doctor: 9h)
        $dayName = Carbon::parse($date)->format('l');
        $wh = WorkingHour::where('day', $dayName)->where('is_enabled', true)->first();
        $requiredHours = $employee->getRequiredDailyHours();

        return [
            'source' => 'default',
            'shift_id' => null,
            'shift_name' => $employee->employee_category === 'doctor' ? 'Doctor Default (8h)' : 'General Default (9h)',
            'is_split_duty' => false,
            'shift_segments' => null,
            'start_time' => $wh?->start_time ?: '09:00:00',
            'end_time' => $wh?->end_time ?: ($employee->employee_category === 'doctor' ? '17:00:00' : '18:00:00'),
            'grace_period_minutes' => 15,
            'required_minutes' => (int) round($requiredHours * 60),
            'required_hours' => round($requiredHours, 2),
        ];
    }

    /**
     * Calculate complete daily attendance metrics from unlimited IN/OUT punches.
     */
    public function calculateDailySummary(Employee $employee, string $date, ?string $tz = null): array
    {
        $tz = $tz ?: config('app.timezone', 'Asia/Kolkata');
        $schedule = $this->resolveScheduleForDate($employee, $date);

        $punches = AttendancePunch::where(function ($q) use ($employee) {
                $q->where('employee_id', $employee->id)
                    ->orWhere('user_id', $employee->user_id);
            })
            ->whereDate('log_date', $date)
            ->orderBy('punched_at', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $totalWorkedMinutes = 0;
        $totalOutsideMinutes = 0;
        $scheduledBreakMinutes = 0;
        $punchInCount = 0;
        $punchOutCount = 0;
        $firstPunchIn = null;
        $lastPunchOut = null;
        $missingPunchCount = 0;
        $openInTime = null;
        $openInTz = null;
        $lastOutTime = null;

        // Build scheduled break windows for Split Duty shifts (gaps between consecutive segments)
        $scheduledBreakWindows = [];
        if (!empty($schedule['is_split_duty']) && is_array($schedule['shift_segments']) && count($schedule['shift_segments']) >= 2) {
            $segments = array_values($schedule['shift_segments']);
            usort($segments, fn($a, $b) => strcmp($a['start_time'] ?? '', $b['start_time'] ?? ''));
            for ($i = 0; $i < count($segments) - 1; $i++) {
                $segEnd = $segments[$i]['end_time'] ?? null;
                $nextStart = $segments[$i + 1]['start_time'] ?? null;
                if ($segEnd && $nextStart) {
                    $bStart = Carbon::parse($date . ' ' . $segEnd);
                    $bEnd = Carbon::parse($date . ' ' . $nextStart);
                    if ($bEnd->gt($bStart)) {
                        $scheduledBreakWindows[] = [$bStart, $bEnd];
                    }
                }
            }
        }

        foreach ($punches as $punch) {
            $punchTime = Carbon::parse($punch->punched_at);

            if ($punch->punch_type === 'in') {
                $punchInCount++;
                if ($firstPunchIn === null) {
                    $firstPunchIn = $punchTime->copy();
                }

                // If previous punch was also an IN, that session had a missing OUT
                if ($openInTime !== null) {
                    $missingPunchCount++;
                }

                // Outside time = gap between previous OUT and this IN (minus any scheduled Split Duty break overlap)
                if ($lastOutTime !== null && $punchTime->gt($lastOutTime)) {
                    $gapMinutes = $lastOutTime->diffInMinutes($punchTime);
                    $overlapBreak = 0;
                    foreach ($scheduledBreakWindows as [$bStart, $bEnd]) {
                        $oStart = $lastOutTime->gt($bStart) ? $lastOutTime : $bStart;
                        $oEnd = $punchTime->lt($bEnd) ? $punchTime : $bEnd;
                        if ($oEnd->gt($oStart)) {
                            $overlapBreak += $oStart->diffInMinutes($oEnd);
                        }
                    }
                    $scheduledBreakMinutes += $overlapBreak;
                    $totalOutsideMinutes += max(0, $gapMinutes - $overlapBreak);
                }

                $openInTime = $punchTime->copy();
                $openInTz = $punch->timezone ?: $tz;
            } else {
                $punchOutCount++;
                $lastPunchOut = $punchTime->copy();

                if ($openInTime !== null) {
                    if ($punchTime->gt($openInTime)) {
                        $totalWorkedMinutes += $openInTime->diffInMinutes($punchTime);
                    }
                    $openInTime = null;
                    $lastOutTime = $punchTime->copy();
                } else {
                    // OUT without a preceding IN
                    $missingPunchCount++;
                    $lastOutTime = $punchTime->copy();
                }
            }
        }

        $isCurrentlyIn = $openInTime !== null;
        $closedWorkedMinutes = $totalWorkedMinutes;
        $activeSessionMinutes = 0;

        try {
            $todayInTz = Carbon::now($tz)->toDateString();
        } catch (\Throwable $e) {
            $tz = 'Asia/Kolkata';
            $todayInTz = Carbon::now($tz)->toDateString();
        }
        $isToday = ($date === $todayInTz);

        if ($isCurrentlyIn) {
            if (!$isToday) {
                // On past dates, an unclosed IN at end of day is a genuine missing punch-out
                $missingPunchCount++;
            } else {
                // On today, employee is actively working — include live elapsed time (unless late approval is pending/rejected)
                $lateReq = \App\Models\AttendanceRequest::where('employee_id', $employee->id)
                    ->where('request_date', $date)
                    ->where('type', 'late_check_in')
                    ->latest()
                    ->first();

                $blockedByLateReq = $lateReq && in_array($lateReq->status, ['pending', 'rejected'], true);

                if (!$blockedByLateReq) {
                    $sessionTz = $openInTz ?: $tz;
                    try {
                        $openInWall = Carbon::createFromFormat('Y-m-d H:i:s', $openInTime->format('Y-m-d H:i:s'), $sessionTz);
                        $nowInWall = Carbon::now($sessionTz);
                        if ($nowInWall->gt($openInWall)) {
                            $activeSessionMinutes = (int) $openInWall->diffInMinutes($nowInWall);
                        }
                    } catch (\Throwable $e) {
                        // Ignore timezone parse edge cases
                    }
                }

                $totalWorkedMinutes = $closedWorkedMinutes + $activeSessionMinutes;
            }
        }

        // Late arrival check against shift start_time + grace_period_minutes
        $lateMinutes = 0;
        if ($firstPunchIn !== null && !empty($schedule['start_time'])) {
            $scheduledStart = Carbon::parse($date . ' ' . $schedule['start_time']);
            $graceEnd = $scheduledStart->copy()->addMinutes($schedule['grace_period_minutes']);
            if ($firstPunchIn->gt($graceEnd)) {
                $lateMinutes = $scheduledStart->diffInMinutes($firstPunchIn);
            }
        }

        // Early departure check against shift end_time (only when closed with an OUT)
        $earlyDepartureMinutes = 0;
        if (!$isCurrentlyIn && $lastPunchOut !== null && !empty($schedule['end_time'])) {
            $scheduledEnd = Carbon::parse($date . ' ' . $schedule['end_time']);
            if ($scheduledEnd->lt(Carbon::parse($date . ' ' . $schedule['start_time']))) {
                $scheduledEnd->addDay();
            }
            if ($lastPunchOut->lt($scheduledEnd)) {
                $earlyDepartureMinutes = $lastPunchOut->diffInMinutes($scheduledEnd);
            }
        }

        $requiredMinutes = (int) $schedule['required_minutes'];
        $shortageMinutes = max(0, $requiredMinutes - $totalWorkedMinutes);
        $overtimeMinutes = max(0, $totalWorkedMinutes - $requiredMinutes);

        return [
            'employee_id' => $employee->id,
            'employee_name' => trim(($employee->first_name ?? '') . ' ' . ($employee->last_name ?? '')),
            'employee_category' => $employee->employee_category ?? 'non_doctor',
            'date' => $date,
            'schedule' => $schedule,
            'total_punches' => $punches->count(),
            'punch_in_count' => $punchInCount,
            'punch_out_count' => $punchOutCount,
            'is_currently_in' => $isCurrentlyIn,
            'next_suggested_type' => $isCurrentlyIn ? 'out' : 'in',
            'first_punch_in' => $firstPunchIn?->format('Y-m-d H:i:s'),
            'first_punch_in_formatted' => $firstPunchIn?->format('h:i A'),
            'last_punch_out' => $lastPunchOut?->format('Y-m-d H:i:s'),
            'last_punch_out_formatted' => $lastPunchOut?->format('h:i A'),
            'closed_worked_minutes' => $closedWorkedMinutes,
            'active_session_minutes' => $activeSessionMinutes,
            'total_worked_minutes' => $totalWorkedMinutes,
            'total_worked_hours' => round($totalWorkedMinutes / 60, 2),
            'total_outside_minutes' => $totalOutsideMinutes,
            'total_outside_hours' => round($totalOutsideMinutes / 60, 2),
            'scheduled_break_minutes' => $scheduledBreakMinutes,
            'scheduled_break_hours' => round($scheduledBreakMinutes / 60, 2),
            'required_minutes' => $requiredMinutes,
            'required_hours' => round($requiredMinutes / 60, 2),
            'late_minutes' => $lateMinutes,
            'early_departure_minutes' => $earlyDepartureMinutes,
            'shortage_minutes' => $shortageMinutes,
            'overtime_minutes' => $overtimeMinutes,
            'has_missing_punch' => $missingPunchCount > 0,
            'missing_punch_count' => $missingPunchCount,
            'punches' => $punches->map(fn($p) => [
                'id' => $p->id,
                'punch_type' => $p->punch_type,
                'punched_at' => Carbon::parse($p->punched_at)->format('Y-m-d H:i:s'),
                'time_formatted' => Carbon::parse($p->punched_at)->format('h:i:s A'),
                'source' => $p->source,
                'address' => $p->address,
                'notes' => $p->notes,
            ])->values(),
        ];
    }
}
