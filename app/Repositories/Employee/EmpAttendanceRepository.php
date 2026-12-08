<?php

namespace App\Repositories\Employee;

use Carbon\Carbon;
use Carbon\CarbonPeriod;
use App\Models\Attendance;
use App\Models\Employee;
use App\Models\EmployeeBreak;
use App\Models\AdminUser;
use App\Models\Payroll;
use App\Models\LeaveTracker;
use App\Models\Leave;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

use App\Repositories\Admin\ActionTrailRepositoryInterface;

class EmpAttendanceRepository implements EmpAttendanceRepositoryInterface
{
    public function __construct(protected  ActionTrailRepositoryInterface $actionTrailRepository){
    }

    public function clockIn(
        Request $request,
        int $employeeId,
        int $shiftTimeId,
        ?string $selfiePath = null
    ): Attendance
    {
        $tenantId = getTenantId();

        $now = $this->getTime($tenantId, $employeeId, $shiftTimeId);
        
        $attendance = Attendance::firstOrCreate(
            [
                'employee_id' => $employeeId,
                'date' => $now->toDateString(),
                'tenant_id' => $tenantId,
            ],
            [
                'day_in' => $now,
                'clock_in_location' => $request->location,
                'login_selfie' => $selfiePath,
                'status' => 'present',
                'marked_by' => Auth::id(),
                'shift_time_id' => $shiftTimeId,
            ]
        );

        if (!$attendance->wasRecentlyCreated && !$attendance->day_in) {
            $attendance->update([
                'day_in' => $now,
                'clock_in_location' => $request->location,
                'login_selfie' => $selfiePath,
                'shift_time_id' => $shiftTimeId,
            ]);

            $action = 'check-in-edit';
        } else {
            $action = 'check-in';
        }

        $this->actionTrailRepository->storeActionTrail([
            'table_name' => 'attendances',
            'tenant_id' => $tenantId,
            'reference_id' => $attendance->id,
            'action' => $action,
            'details' => $attendance->fresh()->toArray(),
        ]);

        Log::info('Clock-in success', [
            'attendance_id' => $attendance->id,
            'employee_id' => $employeeId,
            'time' => $now->format('H:i:s'),
            'location' => $request->location,
            'selfie' => $selfiePath,
        ]);

        return $attendance;
    }

    public function getTime($tenantId, $employeeId, $shiftTimeId)
    {
        $employees = Employee::where([
            'tenant_id' => $tenantId,
            'sp' => 1,
        ])->pluck('id')->toArray();
        
        $now = Carbon::now('Asia/Kolkata');
        
        if (!in_array($employeeId, $employees)) {
            return $now;
        }
       
        $shift = \App\Models\ShiftTime::find($shiftTimeId);

        // If shift doesn't exist, return current time
        if (!$shift) {
            return $now;
        }

        $shiftStartTime = $now->copy()->setTimeFromTimeString($shift->start_time);

        if ($shiftStartTime->lt($now)) {
            return $shiftStartTime;
        }

        return $now;
    }


     public function clockOut(Request $request)
    {
        
        if (!$request->location) {
            return back()->with('error', 'Location is required for clock out');
        }
        $tenantId = getTenantId();


        $employeeId = session('employee_id');
        
        $employee = Employee::where('id', $employeeId)->where('tenant_id', $tenantId)->first();
        
        if (!$employee) {
            $user = Auth::user();
            $employee = $this->findEmployeeByUser($user);
        }

        if (!$employee) {
            return back()->with('error', 'Employee record not found.');
        }

        $now = Carbon::now('Asia/Kolkata');
        $attendance = Attendance::with('shiftTime')
            ->where('employee_id', $employee->id)
            ->where('tenant_id', $tenantId)
            ->whereDate('date', $now->toDateString())
            ->first();

        if (!$attendance) {
            return back()->with('error', 'Please clock in first.');
        }
        $oldData = $attendance->toArray();

        $shiftReduceTime = 30; // Minutes to reduce

        $shiftWorkingHours = [
            'full_day_hours'   => '00:00:00',
            'full_day_minutes' => 0,
            'half_day_hours'   => '00:00:00',
            'half_day_minutes' => 0,
        ];

        if ($attendance && $attendance->shiftTime) {

            $startTime = Carbon::parse($attendance->shiftTime->start_time);
            $endTime   = Carbon::parse($attendance->shiftTime->end_time);

            // Night Shift Handle
            if ($endTime->lessThan($startTime)) {
                $endTime->addDay();
            }

            // Total Working Minutes
            $fullDayMinutes = $startTime->diffInMinutes($endTime);

            // Reduce Minutes
            $fullDayMinutes = max(0, $fullDayMinutes - $shiftReduceTime);

            // Half Day
            $halfDayMinutes = floor($fullDayMinutes / 2);

            // Full Day HH:MM:SS
            $fullHours = floor($fullDayMinutes / 60);
            $fullMinutes = $fullDayMinutes % 60;

            // Half Day HH:MM:SS
            $halfHours = floor($halfDayMinutes / 60);
            $halfMinutes = $halfDayMinutes % 60;

            $shiftWorkingHours = [
                'full_day_hours'   => sprintf('%02d:%02d:00', $fullHours, $fullMinutes),
                'full_day_minutes' => $fullDayMinutes,
                'half_day_hours'   => sprintf('%02d:%02d:00', $halfHours, $halfMinutes),
                'half_day_minutes' => $halfDayMinutes,
            ];
        }
  

        $attendance->update([
            'day_out' => $now,
            'clock_out_location' => $request->input('location'),
        ]);


        $this->closeBreakTimeWithCheckOut($attendance, $now);

        $attendance->calculateBreakTime();
        $attendance->calculateTotalHours();
        // **************udpated attendence staus*******
        $totalMinutes = 0;

        if ($attendance->total_hours) {
            $totalMinutes = $attendance->total_hours * 60;               
            $hours = floor($totalMinutes / 60);
            $minutes = round($totalMinutes % 60);
        }

        $working_hours = get_working_hours();
        $shiftTimeAccrodingUpdate=$working_hours;
        if($working_hours['full_day_minutes']>=$shiftWorkingHours['full_day_minutes'])
        {
            $shiftTimeAccrodingUpdate=$shiftWorkingHours;
        }

        

        if ($totalMinutes >= $shiftTimeAccrodingUpdate['full_day_minutes']) { // 7:30 hrs  450
            $attendance->status = 'present';

        } elseif ($totalMinutes >= $shiftTimeAccrodingUpdate['half_day_minutes']) { // 4:30 hrs 270
            $attendance->status = 'half_day';

        } else {
            $attendance->status = 'absent';
        }
        // **************udpated attendence staus*******

        $attendance->save();

        $this->actionTrailRepository->storeActionTrail([
            'table_name'   => 'attendances',
            'tenant_id'    => $tenantId,
            'reference_id' => $attendance->id,
            'action'       => 'check-out', 
            'old_details'  => $oldData,
            'details'      => $attendance->toArray(),
        ]);

        return ['success'=> 'Clocked out at ' . $now->format('h:i A')];
    }

    function closeBreakTimeWithCheckOut($attendance, $now){
        $tenantId = getTenantId();

        $openBreak = EmployeeBreak::where('attendance_id', $attendance->id)
            ->where('tenant_id', $tenantId)
            ->whereNull('break_end')
            ->orderBy('break_start', 'desc')
            ->first();

        if (!$openBreak) {
            return;
        }
        $oldData = $openBreak->toArray();

        // End the break and calculate duration
        $openBreak->update([
            'break_end' => $now,
        ]);
        $openBreak->calculateDuration();
        $openBreak->save();

        $this->actionTrailRepository->storeActionTrail([
            'table_name'   => 'employee_breaks',
            'tenant_id'    => $tenantId,
            'reference_id' => $openBreak->id,
            'action'       => 'break-end',
            'old_details'  => $oldData,
            'details'      => $openBreak->toArray(),
        ]);
    }

    private function findEmployeeByUser(AdminUser $user): ?Employee
    {
        return Employee::where('tenant_id', $user->tenant_id)
            ->where(function ($query) use ($user) {
                $query->where('phone', $user->mobile)
                    ->orWhere('email', $user->email);
            })
            ->first();
    }


    public function startBreak(Request $request)
    {
        $tenantId = getTenantId();
        
        $employeeId = session('employee_id');
        $employee = Employee::where('id', $employeeId)->where('tenant_id', $tenantId)->first();

        if (!$employee) {
            $user = Auth::user();
            $employee = $this->findEmployeeByUser($user);
        }

        if (!$employee) {
            return back()->with('error', 'Employee record not found.');
        }

        $now = Carbon::now('Asia/Kolkata');
        $attendance = Attendance::where('employee_id', $employee->id)
            ->where('tenant_id', $tenantId)
            ->whereDate('date', $now->toDateString())
            ->first();

        if (!$attendance) {
            return back()->with('error', 'Please clock in first.');
        }

        // Check if there's already an open break session
        $openBreak = EmployeeBreak::where('attendance_id', $attendance->id)
            ->where('tenant_id', $tenantId)
            ->whereNull('break_end')
            ->first();

        if ($openBreak) {
            return back()->with('error', 'You are already on a break. End the current break first.');
        }
 
        // Create new break session
        $openBreak = EmployeeBreak::create([
            'attendance_id' => $attendance->id,
            'employee_id' => $employee->id,
            'break_start' => $now,
            'tenant_id' => $tenantId,
        ]);

        $this->actionTrailRepository->storeActionTrail([
            'table_name'   => 'employee_breaks',
            'tenant_id'    => $tenantId,
            'reference_id' => $openBreak->id,
            'action'       => 'break-end',
            'details'      => $openBreak->toArray(),
        ]);

        return array('success' => 'Break started at ' . $now->format('h:i A'));
    }


    public function endBreak(Request $request)
    {
        $tenantId = getTenantId();
        
        $employeeId = session('employee_id');
        $employee = Employee::where('id', $employeeId)->where('tenant_id', $tenantId)->first();

        if (!$employee) {
            $user = Auth::user();
            $employee = $this->findEmployeeByUser($user);
        }

        if (!$employee) {
            return back()->with('error', 'Employee record not found.');
        }
       

        $now = Carbon::now('Asia/Kolkata');
        $attendance = Attendance::where('employee_id', $employee->id)
            ->where('tenant_id', $tenantId)
            ->whereDate('date', $now->toDateString())
            ->first();

        if (!$attendance) {
            return back()->with('error', 'Please clock in first.');
        }

        // Find the latest open break
        $openBreak = EmployeeBreak::where('attendance_id', $attendance->id)
            ->where('tenant_id', $tenantId)
            ->whereNull('break_end')
            ->orderBy('break_start', 'desc')
            ->first();
           
        if (!$openBreak) {
            return back()->with('error', 'No active break session found.');
        }

        // End the break and calculate duration
        $openBreak->update([
            'break_end' => $now,
        ]);
        $openBreak->calculateDuration();
        $openBreak->save();
        
        $this->actionTrailRepository->storeActionTrail([
            'table_name'   => 'employee_breaks',
            'tenant_id'    => $tenantId,
            'reference_id' => $openBreak->id,
            'action'       => 'break-end',
            'details'      => $openBreak->toArray(),
        ]);

        // Update total break minutes in attendance
        $totalBreakMinutes = $attendance->breaks()->where('tenant_id', $tenantId)->sum('duration_minutes');
        $attendance->update(['total_break_minutes' => $totalBreakMinutes]);
        $attendance->calculateTotalHours();
        $attendance->save();

        $this->actionTrailRepository->storeActionTrail([
            'table_name'   => 'attendances',
            'tenant_id'    => $tenantId,
            'reference_id' => $attendance->id,
            'action'       => 'break-update',
            'details'      => $attendance->toArray(),
        ]);

         return 'Break ended at ' . $now->format('h:i A'). ' (Duration: ' . $openBreak->formatted_duration . ')';
    }


    public function attendanceHistory(Request $request)
    {
        $tenantId = getTenantId();
        
        $user = Auth::user();
        $employee = Employee::where('email', $user->email)
            ->where('tenant_id', $tenantId)
            ->orWhere('employee_code', $user->employee_code)
            ->first();

        if (!$employee) {
            return back()->with('error', 'Employee record not found.');
        }

        $month = (int) $request->get('month', now()->month);
        $year = (int) $request->get('year', now()->year);

        $attendance = Attendance::where('employee_id', $employee->id)
            ->where('tenant_id', $tenantId)
            ->whereYear('date', $year)
            ->whereMonth('date', $month)
            ->orderBy('date', 'desc')
            ->paginate(31);

        // Salary history
        $salaryHistory = Payroll::where('employee_id', $employee->id)
            ->where('tenant_id', $tenantId)
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->get();

        return array(
            'employee' => $employee, 'attendance' => $attendance, 'salaryHistory' => $salaryHistory, 'month' => $month, 'year' => $year
        );
    }


    public function myLeaves()
    {
        $user = Auth::user();
        
        $tenantId = getTenantId();

        // Get employee from session or user attributes
        $employee = Employee::where('email', $user->email)
            ->where('tenant_id', $tenantId)
            ->orWhere('employee_code', $user->employee_code)
            ->first();

        
        if (!$employee) {
            if ($user->email) {
                $employee = Employee::where('email', $user->email)->where('tenant_id', $tenantId)->first();
            }
            
            if (!$employee) {
                return redirect()->route('staff.dashboard')
                    ->with('error', 'Employee record not found.');
            }
            
            session(['employee_id' => $employee->id]);
        } 

        //addedcode by p   
         $leaveTypes = ["casual", "sick", "privilege", "medical", "paid", "unpaid","compensate","halfday_paid", "halfday_unpaid"];

        if ($employee->status === 'probation') {
            // remove 'paid'
       
            $leaveTypes = array_diff($leaveTypes, ['paid', 'halfday_paid']);
            // optional: reindex array
            $leaveTypes = array_values($leaveTypes);
        }

          
        // Default value
        $paid_leave_remaining = 0;


        // Fetch pending paid leave from leave_trackers table
        $leaveTracker = LeaveTracker::where('employee_id', $employee->id)->where('tenant_id', $tenantId)->first();
   
        // If record exists then assign pending column value
        if ($leaveTracker) {
            $paid_leave_remaining = $leaveTracker->balance ?? 0;
        }


         if (
            Carbon::parse($employee->confirmed_at)->format('Y-m') === now()->format('Y-m')
        ) {
            $paid_leave_remaining = $leaveTracker->balance ?? 0;
        }

           $paid_leave_remaining;
        //  Hide paid leave if balance finished
        if ($paid_leave_remaining <= 0 ) {

            $leaveTypes = array_diff($leaveTypes, ['paid','halfday_paid']);
            $leaveTypes = array_values($leaveTypes);
        }

        // added code by p end

        $leaves = Leave::where('employee_id', $employee->id)
            ->where('tenant_id', $tenantId)
            ->with('approver')
            ->latest()
            ->paginate(20);

            $tenant = Tenant::find($tenantId);

           $max_apply_leave = $tenant->max_paid_leave_apply;

        return array('leaves' => $leaves, 'leaveTypes' => $leaveTypes, 'employee'  => $employee, 'paid_leave_remaining'  => $paid_leave_remaining, 'max_apply_leave'  => $max_apply_leave);
       

    }

    public function applyLeave(Request $request)
    {
        try {

            $validated = $request->validate([
                'type' => 'required|in:casual,sick,privilege,medical,unpaid,compensate,paid,halfday_paid,halfday_unpaid',
                'from_date' => 'required|date',
                'to_date' => 'required|date|after_or_equal:from_date',
                'reason' => 'required|string|max:1000',
            ]);

            $tenantId = getTenantId();
            $user = Auth::user();

            $employee = Employee::where('email', $user->email)
                ->where('tenant_id', $tenantId)
                ->first();

            if (!$employee) {
                return back()->withErrors([
                    'error' => 'Employee record not found.'
                ]);
            }

            session(['employee_id' => $employee->id]);

            $from = Carbon::parse($validated['from_date']);
            $to = Carbon::parse($validated['to_date']);
            $days = $from->diffInDays($to) + 1;

            // Leave Balance
            $leaveTracker = LeaveTracker::where('employee_id', $employee->id)
                ->where('tenant_id', $tenantId)
                ->first();

            $paidLeaveRemaining = $leaveTracker->balance ?? 0;

            if ($validated['type'] === 'paid' && $days > $paidLeaveRemaining) {

                return back()->withErrors([
                    'leave_error' => 'You have not sufficient leave balance.'
                ])->withInput();
            }

            // Max Paid Leave Check
            $tenant = Tenant::find($tenantId);
            $maxApplyLeave = $tenant->max_paid_leave_apply ?? 0;

            if ($validated['type'] === 'paid' && $days > $maxApplyLeave) {

                return back()->withErrors([
                    'leave_error' => "You cannot apply more than {$maxApplyLeave} paid leave days."
                ])->withInput();
            }

            // Confirmation Month Restriction
            if (
                in_array($validated['type'], ['paid', 'halfday_paid']) &&
                !empty($employee->confirmed_at)
            ) {

                $confirmMonth = Carbon::parse($employee->confirmed_at)->format('Y-m');

                $period = CarbonPeriod::create(
                    $validated['from_date'],
                    $validated['to_date']
                );

                foreach ($period as $date) {

                    if ($date->format('Y-m') === $confirmMonth) {

                        return back()->withErrors([
                            'leave_error' => 'Paid leave cannot be applied in your confirmation month.'
                        ])->withInput();
                    }
                }
            }

            // Create Leave
            $leave = Leave::create([
                'employee_id' => $employee->id,
                'tenant_id'   => $tenantId,
                'type'        => $validated['type'],
                'from_date'   => $validated['from_date'],
                'to_date'     => $validated['to_date'],
                'days'        => $days,
                'reason'      => $validated['reason'],
                'status'      => 'pending',
            ]);

            // Action Trail
            $this->actionTrailRepository->storeActionTrail([
                'table_name'   => 'leaves',
                'tenant_id'    => $tenantId,
                'reference_id' => $leave->id,
                'action'       => 'add',
                'details'      => $leave->toArray(),
            ]);

            return [
                'status' => 'success',
                'message' => 'Leave application submitted successfully.'
            ];

        } catch (\Illuminate\Validation\ValidationException $e) {

            throw $e;

        } catch (\Exception $e) {

            Log::error('Leave Apply Error', [
                'employee_id' => $employee->id ?? null,
                'tenant_id'   => $tenantId ?? null,
                'message'     => $e->getMessage(),
                'file'        => $e->getFile(),
                'line'        => $e->getLine(),
                'trace'       => $e->getTraceAsString(),
            ]);

            return back()->withErrors([
                'error' => 'Something went wrong while applying leave. Please try again.'
            ])->withInput();
        }
    }

    public function cancelLeave(Leave $leave)
    {
        try {
            $tenantId = getTenantId();
            $user = Auth::user();

            $employee = Employee::where('email', $user->email)
                ->where('tenant_id', $tenantId)
                ->first();

            if (!$employee || $leave->employee_id != $employee->id) {
                return [
                    'status' => 'error',
                    'message' => 'Unauthorized action.'
                ];
            }

            if ($leave->status !== 'pending') {
                return [
                    'status' => 'error',
                    'message' => 'Only pending leaves can be cancelled.'
                ];
            }

            $leave->update([
                'status' => 'cancelled'
            ]);

            $this->actionTrailRepository->storeActionTrail([
                'table_name'   => 'leaves',
                'tenant_id'    => $tenantId,
                'reference_id' => $leave->id,
                'action'       => 'cancel',
                'details'      => $leave->toArray(),
            ]);

            return [
                'status'  => 'success',
                'message' => 'Leave cancelled successfully.'
            ];

        } catch (\Exception $e) {

            Log::error('Leave cancellation failed.', [
                'tenant_id' => getTenantId(),
                'leave_id'  => $leave->id ?? null,
                'user_id'   => Auth::id(),
                'message'   => $e->getMessage(),
                'file'      => $e->getFile(),
                'line'      => $e->getLine(),
                'trace'     => $e->getTraceAsString(),
            ]);

            return [
                'status'  => 'error',
                'message' => 'Something went wrong while cancelling the leave. Please try again.'
            ];
        }
    }

    /******************* END ********************/ 
}