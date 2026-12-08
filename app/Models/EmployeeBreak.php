<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class EmployeeBreak extends Model
{
    use HasFactory;

    protected $fillable = [
           'tenant_id',
        'attendance_id',
        'employee_id',
        'break_start',
        'break_end',
        'duration_minutes',
    ];

    protected $casts = [
        'break_start' => 'datetime',
        'break_end' => 'datetime',
        'duration_minutes' => 'integer',
    ];

    public function attendance()
    {
        return $this->belongsTo(Attendance::class);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function calculateDuration(): void
    {
        if ($this->break_start && $this->break_end) {
            $this->duration_minutes = $this->break_start->diffInMinutes($this->break_end);
        }
    }

    public function getFormattedDurationAttribute(): string
    {
        if ($this->break_start && $this->break_end) {
            $totalSeconds = $this->break_start->diffInSeconds($this->break_end);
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
        return '';
    }
}
