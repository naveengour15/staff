<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('app:auto-clock-out')]
#[Description('Command description')]
class AutoClockOut extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        // 1. Skip if today is Sunday (Week-off)
        if (now()->isSunday()) {
            $this->info('Today is Sunday (Week-off). Skipping auto clock-out.');
            return;
        }

        $attendances = \App\Models\Attendance::whereNull('day_out')
            ->whereNotNull('day_in')
            ->whereIn('status', ['present', 'half_day', 'late']) // Only clock out working statuses
            ->where('date', '<=', now()->toDateString())
            ->get();

        $count = 0;
        foreach ($attendances as $attendance) {


            $shift = $attendance->shiftTime;
            
            // Fallback to employee's current shift if attendance doesn't have one
            if (!$shift && $attendance->employee) {
                $shift = $attendance->employee->shiftTime;
            }

            if ($shift && $shift->end_time) {
                // Parse the end time and set it to the attendance date
                $shiftEndTime = \Carbon\Carbon::parse($shift->getRawOriginal('end_time'));
                $endTime = \Carbon\Carbon::parse($attendance->date->format('Y-m-d') . ' ' . $shiftEndTime->format('H:i:s'));
            } else {
                // Fallback to 11:59:59 PM
                $endTime = \Carbon\Carbon::parse($attendance->date)->endOfDay();
            }

            // 2. ONLY clock out if current time has passed the shift end time
            // (If running at 11:59 PM this usually passes, but protects night shifts or early runs)
            if (now()->lt($endTime)) {
                continue;
            }
            
            
             // 3. Close any open breaks
            $openBreaks = $attendance->breaks()->whereNull('break_end')->get();
            foreach ($openBreaks as $break) {
                $break->break_end = $endTime;
                $break->duration_minutes = $break->break_start->diffInMinutes($endTime);
                $break->save();
            }

            // 4. Set clock out to Shift End Time (or 11:59 PM)
            $attendance->day_out = $endTime;
            $attendance->clock_out_location = 'System Logout';
            
            // 5. Update total break minutes
            $attendance->total_break_minutes = $attendance->breaks()->sum('duration_minutes');
            
            // 6. Calculate total work hours
            $attendance->calculateTotalHours();


            /*
            |--------------------------------------------------------------------------
            | Set Attendance Status According to Working Hours
            |--------------------------------------------------------------------------
            | >= 7 hr 30 min  => present
            | >= 4 hr 30 min  => half_day
            | <  4 hr 30 min  => absent
            |--------------------------------------------------------------------------
            */

            // Convert total hours to minutes
            $totalMinutes = 0;

            if ($attendance->total_hours) {

                // Example total_hours format: 07:30:00
                $timeParts = explode(':', $attendance->total_hours);

                $hours = (int) ($timeParts[0] ?? 0);
                $minutes = (int) ($timeParts[1] ?? 0);

                $totalMinutes = ($hours * 60) + $minutes;
            }
            
            $working_hours = get_working_hours();
            // Status logic
            if ($totalMinutes >= $working_hours['full_day_minutes']) { // 7:30 hrs 450 
                $attendance->status = 'present';

            } elseif ($totalMinutes >= $working_hours['half_day_minutes']) { // 4:30 hrs  270
                $attendance->status = 'half_day';

            } else {
                $attendance->status = 'absent';
            }
            
            $attendance->save();
            $count++;
        }

        $this->info('Auto clocked out ' . $count . ' records.');
    }
}
