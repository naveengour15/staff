<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;

class Attendance extends Model
{
    use HasFactory;

    protected $with = ['breaks'];

    protected $fillable = [
        'tenant_id','employee_id', 'date', 'day_in', 'day_out',
        'clock_in_location', 'clock_out_location',
        'login_selfie',
        'break_start', 'break_end', 'total_break_minutes', 'total_hours',
        'status', 'notes', 'marked_by', 'shift_time_id',
    ];

    protected $casts = [
        'date'        => 'date',
        'day_in'      => 'datetime',
        'day_out'     => 'datetime',
        'break_start' => 'datetime',
        'break_end'   => 'datetime',
        'total_break_minutes' => 'integer',
        'total_hours' => 'decimal:2',
    ];

    const STATUS_PRESENT = 'present';
    const STATUS_ABSENT  = 'absent';
    const STATUS_LEAVE   = 'leave';
    const STATUS_AWOI    = 'awoi';
    const STATUS_HOLIDAY = 'holiday';
    const STATUS_HALF_DAY = 'half_day';

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function markedBy()
    {
        return $this->belongsTo(AdminUser::class, 'marked_by');
    }

    public function breaks()
    {
        return $this->hasMany(EmployeeBreak::class);
    }

    /**
     * Get total break minutes from all break sessions
     */
    public function getTotalBreakMinutesAttribute(): int
    {
        return $this->breaks()->sum('duration_minutes');
    }

    /**
     * Get hours worked between day_in and day_out (excluding all breaks).
     */
    public function getHoursWorkedAttribute(): ?float
    {
        if ($this->day_in && $this->day_out) {
            $totalMinutes = $this->day_in->diffInMinutes($this->day_out);
            $breakMinutes = $this->total_break_minutes ?? 0;
            $workMinutes = $totalMinutes - $breakMinutes;
            
            return round(max(0, $workMinutes / 60), 2);
        }
        return null;
    }

    /**
     * Get formatted day_in time.
     */
    public function getDayInTimeAttribute(): ?string
    {
        return $this->day_in ? $this->day_in->format('h:i A') : null;
    }

    /**
     * Get formatted day_out time.
     */
    public function getDayOutTimeAttribute(): ?string
    {
        return $this->day_out ? $this->day_out->format('h:i A') : null;
    }

    /**
     * Get break start time formatted.
     */
    public function getBreakStartTimeAttribute(): ?string
    {
        return $this->break_start ? $this->break_start->format('h:i A') : null;
    }

    /**
     * Get break end time formatted.
     */
    public function getBreakEndTimeAttribute(): ?string
    {
        return $this->break_end ? $this->break_end->format('h:i A') : null;
    }

    /**
     * Get total break time in human readable format.
     */
    public function getBreakTimeFormattedAttribute(): ?string
    {
        if ($this->breaks && $this->breaks->count() > 0) {
            $totalSeconds = 0;
            foreach ($this->breaks as $break) {
                if ($break->break_start && $break->break_end) {
                    $totalSeconds += $break->break_start->diffInSeconds($break->break_end);
                }
            }
            
            $hours = floor($totalSeconds / 3600);
            $minutes = floor(($totalSeconds % 3600) / 60);
            $seconds = $totalSeconds % 60;

            if ($hours > 0) {
                return sprintf("%dh %02dm %02ds", $hours, $minutes, $seconds);
            }
            if ($minutes > 0) {
                return sprintf("%dm %02ds", $minutes, $seconds);
            }
            return sprintf("%ds", $seconds);
        }
        
        if ($this->total_break_minutes) {
            $hours = floor($this->total_break_minutes / 60);
            $minutes = $this->total_break_minutes % 60;

            if ($hours > 0 && $minutes > 0) {
                return "{$hours}h {$minutes}m";
            }
            if ($hours > 0) {
                return "{$hours}h";
            }
            return "{$minutes}m";
        }
        return null;
    }

    /**
     * Get total hours worked in human readable format.
     */
    public function getTotalHoursFormattedAttribute(): ?string
    {
        if ($this->day_in && $this->day_out) {
            $totalSeconds = $this->day_in->diffInSeconds($this->day_out);
            $breakSeconds = 0;
            
            if ($this->breaks && $this->breaks->count() > 0) {
                foreach ($this->breaks as $break) {
                    if ($break->break_start && $break->break_end) {
                        $breakSeconds += $break->break_start->diffInSeconds($break->break_end);
                    }
                }
            }
            
            $workSeconds = $totalSeconds - $breakSeconds;
            $hours = floor($workSeconds / 3600);
            $minutes = floor(($workSeconds % 3600) / 60);
            $seconds = $workSeconds % 60;

            if ($hours > 0) {
                return sprintf("%dh %02dm %02ds", $hours, $minutes, $seconds);
            }
            if ($minutes > 0) {
                return sprintf("%dm %02ds", $minutes, $seconds);
            }
            return sprintf("%ds", $seconds);
        }
        
        if ($this->total_hours) {
            $hours = floor($this->total_hours);
            $minutes = round(($this->total_hours - $hours) * 60);

            if ($hours > 0 && $minutes > 0) {
                return "{$hours}h {$minutes}m";
            }
            if ($hours > 0) {
                return "{$hours}h";
            }
            return "{$minutes}m";
        }
        return null;
    }

    /**
     * Calculate and save total break minutes.
     */
    public function calculateBreakTime(): void
    {
        if ($this->break_start && $this->break_end) {
            $this->total_break_minutes = $this->break_start->diffInMinutes($this->break_end);
        }
    }

    /**
     * Calculate and save total hours worked.
     */
    public function calculateTotalHours(): void
    {
        if ($this->day_in && $this->day_out) {
            $totalMinutes = $this->day_in->diffInMinutes($this->day_out) - $this->total_break_minutes;
            $this->total_hours = round($totalMinutes / 60, 2);
        }
    }

    public function deactivateAdminUser($status=0)
    {
        $query = \App\Models\AdminUser::where('mobile', $this->employee->phone);

        if ($status == 1) {
            $query->where(function ($q) {
                $q->where('is_active', 0)
                ->orWhereNull('is_active');
            })->where(function ($q) {
                $q->where('can_login', 0)
                ->orWhereNull('can_login');
            })->where(function ($q) {
                $q->where('otp_enabled', 0)
                ->orWhereNull('otp_enabled');
            });
        }

        $au = $query->first();
        
        if ($au) {
           
            $au->timestamps = false;
            $au->is_active = $status;
            $au->can_login = $status;
            $au->otp_enabled = $status;

            $au->save();
            
            $au->timestamps = true;
            echo 'success';
        }
    }

    /**
     * Scope to filter by employee
     */
    public function scopeForEmployee($query, $employeeId)
    {
        return $query->where('employee_id', $employeeId);
    }

    /**
     * Scope to filter by month and year
     */
    public function scopeForMonth($query, $month, $year = null)
    {
        $year = $year ?? date('Y');
        return $query->whereYear('date', $year)
                     ->whereMonth('date', $month);
    }

    /**
     * Scope to filter by status
     */
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Get attendance for a specific date
     */
    public static function getForDate($employeeId, $date)
    {
        return self::where('employee_id', $employeeId)
                   ->whereDate('date', $date)
                   ->first();
    }



   //  Attendance → Employee
    public function employees()
    {
        return $this->belongsTo(Employee::class);
    }

    public function shiftTime()
    {
        return $this->belongsTo(ShiftTime::class, 'shift_time_id');
    }

    protected static function booted()
    {
        static::deleting(function ($attendances) {
            throw new \Exception('Attendances records cannot be deleted.');
        });
    }
  
}
