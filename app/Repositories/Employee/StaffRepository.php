<?php
namespace App\Repositories\Employee;

use App\Models\Employee;
use App\Models\AdminUser;
use App\Models\Leave;
use App\Models\Attendance;
use App\Models\Payroll;
use App\Models\EmployeeBreak;
use App\Models\Offboarding;
use App\Helpers\AttendanceHelper;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class StaffRepository implements StaffRepositoryInterface
{
    public function getProfile(int $userId): ?array
    {
        $user = AdminUser::find($userId);
        if (!$user) return null;

        $emp = $this->findEmployeeByUser($user);
        if (!$emp) return null;

        return $this->mapProfileData($emp);
    }

    // private function findEmployeeByUser(AdminUser $user): ?Employee
    // {
    //     if ($user->email && $e = Employee::where('email', $user->email)->first()) return $e;
    //     if ($user->employee_code && $e = Employee::where('employee_code', $user->employee_code)->first()) return $e;
    //     if ($user->mobile) {
    //         $clean = preg_replace('/[^0-9]/', '', $user->mobile);
    //         if ($clean && $e = Employee::whereRaw("REPLACE(REPLACE(phone,'-',''),' ','') LIKE ?", ["%{$clean}%"])->first()) return $e;
    //     }
    //     return null;
    // }
    private function findEmployeeByUser(AdminUser $user): ?Employee
    {
        return Employee::with('shiftTime')->where('tenant_id', $user->tenant_id)
            ->where(function ($query) use ($user) {
                $query->where('phone', $user->mobile)
                    ->orWhere('email', $user->email);
            })
            ->first();
    }

    private function mapProfileData(Employee $e): array
    {
        return [
            'id' => $e->id, 'tenant_id' => $e->tenant_id, 'employee_code' => $e->employee_code,
            'full_name' => $e->full_name, 'date_of_birth' => $e->date_of_birth, 'gender' => $e->gender,
            'category' => $e->category, 'blood_group' => $e->blood_group, 'phone' => $e->phone,
            'email' => $e->email, 'ip_address' => $e->ip_address, 'device' => $e->device,
            'latitude' => $e->latitude, 'longitude' => $e->longitude, 'profile_image' => $e->profile_image,
            'current_address' => $e->current_address, 'current_city' => $e->current_city,
            'current_state' => $e->current_state, 'current_zip' => $e->current_zip,
            'current_country' => $e->current_country, 'permanent_address' => $e->permanent_address,
            'permanent_city' => $e->permanent_city, 'permanent_state' => $e->permanent_state,
            'permanent_zip' => $e->permanent_zip, 'permanent_country' => $e->permanent_country,
            'aadhaar_number' => $this->maskGov($e->aadhaar_number),
            'pan_number' => $this->maskGov($e->pan_number),
            'passport_number' => $e->passport_number ? 'XXXX'.substr(preg_replace('/[^0-9A-Z]/i','',$e->passport_number),-4) : null,
            'driving_license_number' => $e->driving_license_number,
            'aadhar_document' => $e->aadhar_document, 'pan_document' => $e->pan_document,
            'passport_document' => $e->passport_document, 'driving_license_document' => $e->driving_license_document,
            'address_proof_document' => $e->address_proof_document, 'offer_letter_document' => $e->offer_letter_document,
            'police_clearance_document' => $e->police_clearance_document, 'degree_certificate' => $e->degree_certificate,
            'work_permit' => $e->work_permit, 'bank_name' => $e->bank_name,
            'account_holder' => $e->account_holder,
            'account_number' => $e->account_number ? 'XXXX'.substr(preg_replace('/[^0-9]/','',$e->account_number),-4) : null,
            'ifsc_code' => $e->ifsc_code, 'bank_document' => $e->bank_document,
            'nominee_name' => $e->nominee_name, 'nominee_relation' => $e->nominee_relation,
            'emergency_name' => $e->emergency_name, 'emergency_phone' => $e->emergency_phone,
            'emergency_relation' => $e->emergency_relation, 'role_id' => $e->role_id,
            'department_id' => $e->department_id, 'position' => $e->position,
            'department' => $e->department, 'employment_type' => $e->employment_type,
            'date_of_joining' => $e->date_of_joining, 'reporting_manager_id' => $e->reporting_manager_id,
            'reporting_manager' => $e->reporting_manager, 'gross_salary' => $e->gross_salary ? '***' : null,
            'status' => $e->status, 'shift_time_id' => $e->shift_time_id, 'is_fresher' => $e->is_fresher,
            'last_employer' => $e->last_employer, 'last_job_title' => $e->last_job_title,
            'previous_employer_address' => $e->previous_employer_address, 'emp_start_date' => $e->emp_start_date,
            'emp_end_date' => $e->emp_end_date, 'responsibilities' => $e->responsibilities,
            'reason_for_leaving' => $e->reason_for_leaving, 'education_details' => $e->education_details,
            'joining_form_declared' => $e->joining_form_declared, 'employment_history_ack' => $e->employment_history_ack,
            'government_id_ack' => $e->government_id_ack, 'bank_details_ack' => $e->bank_details_ack,
            'nominee_emergency_ack' => $e->nominee_emergency_ack, 'current_step' => $e->current_step,
            'notes' => $e->notes, 'offer_deadline' => $e->offer_deadline,
            'onboarding_token' => $e->onboarding_token, 'onboarding_completed_at' => $e->onboarding_completed_at,
            'probation_end_date' => $e->probation_end_date, 'confirmed_at' => $e->confirmed_at,
            'actions' => [
                'can_apply_leave' => $e->status === 'active',
                'can_view_payslip' => $e->status === 'active',
                'can_update_profile' => $e->status === 'probation',
            ]
        ];
    }

    private function maskGov(?string $value): ?string
    {
        if (!$value) return null;
        $clean = preg_replace('/[^0-9A-Z]/i', '', $value);
        return strlen($clean) > 4 ? 'XXXX-XXXX-' . substr($clean, -4) : 'XXXX';
    }

    // ************LeaveInformation api new method here*******
    
    // ─────────────────────────────────────────
    // 🔹 Repository: Get Leave Information Only
    // ─────────────────────────────────────────
    public function getLeaveInformationOnly(int $userId, int $month, int $year): ?array
    {
        try {
            $user = AdminUser::find($userId);
            if (!$user) return null;

            $employee = $this->findEmployeeByUser($user);
            if (!$employee) return null;
            $tenantId = $employee->tenant_id;

            config(['app.timezone' => 'Asia/Kolkata']);
            date_default_timezone_set('Asia/Kolkata');
            $today = Carbon::now('Asia/Kolkata');

            $selectedDate = Carbon::create($year, $month, 1)->startOfMonth();
            if ($selectedDate->gt($today->copy()->startOfMonth())) {
                $month = $today->month;
                $year = $today->year;
            }

            $monthStart = Carbon::create($year, $month, 1)->startOfMonth();
            $monthEnd = Carbon::create($year, $month, 1)->endOfMonth();
            $calcMonthEnd = $monthEnd->gt($today) ? $today : $monthEnd;

            $monthLeaves = $this->getMonthLeaves($employee, $monthStart, $calcMonthEnd);
            $leaveInfo = $this->calculateLeaveInfo($monthLeaves, $employee, $year, $month);

            return [
                'leave_information' => $leaveInfo,
                'period' => [
                    'month' => $month,
                    'year' => $year,
                    'month_name' => Carbon::create()->month($month)->format('F')
                ]
            ];

        } catch (\Exception $e) {
            Log::error('LeaveInfoOnly Repository Error', ['user_id' => $userId, 'error' => $e->getMessage()]);
            return null;
        }
    }

    // ─────────────────────────────────────────
    // 🔹 Repository: Get Salary Information Only
    // ─────────────────────────────────────────
    public function getSalaryInformationOnly(int $userId, int $month, int $year): ?array
    {
        try {
            $user = AdminUser::find($userId);
            if (!$user) return null;

            $employee = $this->findEmployeeByUser($user);
            if (!$employee) return null;
            $tenantId = $employee->tenant_id;

            config(['app.timezone' => 'Asia/Kolkata']);
            date_default_timezone_set('Asia/Kolkata');
            $today = Carbon::now('Asia/Kolkata');

            $selectedDate = Carbon::create($year, $month, 1)->startOfMonth();
            if ($selectedDate->gt($today->copy()->startOfMonth())) {
                $month = $today->month;
                $year = $today->year;
            }

            $salaryInfo = $this->calculateSalaryInfo($employee, $month, $year, $today);

            return [
                'salary_information' => $salaryInfo,
                'period' => [
                    'month' => $month,
                    'year' => $year,
                    'month_name' => Carbon::create()->month($month)->format('F')
                ]
            ];

        } catch (\Exception $e) {
            Log::error('SalaryInfoOnly Repository Error', ['user_id' => $userId, 'error' => $e->getMessage()]);
            return null;
        }
    }

    // ─────────────────────────────────────────
    // 🔹 Repository: Get Attendance Stats Only
    // ─────────────────────────────────────────
    public function getAttendanceStatsOnly(int $userId, int $month, int $year): ?array
    {
        try {
            $user = AdminUser::find($userId);
            if (!$user) return null;

            $employee = $this->findEmployeeByUser($user);
            if (!$employee) return null;
            $tenantId = $employee->tenant_id;

            config(['app.timezone' => 'Asia/Kolkata']);
            date_default_timezone_set('Asia/Kolkata');
            $today = Carbon::now('Asia/Kolkata');

            $selectedDate = Carbon::create($year, $month, 1)->startOfMonth();
            if ($selectedDate->gt($today->copy()->startOfMonth())) {
                $month = $today->month;
                $year = $today->year;
            }

            $monthStart = Carbon::create($year, $month, 1)->startOfMonth();
            $monthEnd = Carbon::create($year, $month, 1)->endOfMonth();
            $calcEnd = $monthEnd->gt($today) ? $today : $monthEnd;

            $attendanceStats = $this->calculateAttendanceStats($employee, $monthStart, $calcEnd);

            return [
                'attendance_stats' => $attendanceStats,
                'period' => [
                    'month' => $month,
                    'year' => $year,
                    'month_name' => Carbon::create()->month($month)->format('F')
                ]
            ];

        } catch (\Exception $e) {
            Log::error('AttendanceStatsOnly Repository Error', ['user_id' => $userId, 'error' => $e->getMessage()]);
            return null;
        }
    }

    // 🔹 Helper: Get leaves overlapping with month
    private function getMonthLeaves(Employee $employee, Carbon $start, Carbon $end)
    {
        return Leave::where('employee_id', $employee->id)
            ->where('tenant_id', $employee->tenant_id)
            ->where(function($q) use ($start, $end) {
                $q->whereBetween('from_date', [$start, $end])
                  ->orWhereBetween('to_date', [$start, $end])
                  ->orWhere(function($q2) use ($start, $end) {
                      $q2->where('from_date', '<=', $start)
                         ->where('to_date', '>=', $end);
                  });
            })
            ->get();
    }

    // 🔹 Helper: Calculate Leave Info
    private function calculateLeaveInfo($monthLeaves, Employee $employee, int $year, int $month): array
    {
        $totalMonthLeaves = $monthLeaves->count();
        $approvedLeaves = $monthLeaves->where('status', 'approved')->count();
        $pendingLeaves = $monthLeaves->where('status', 'pending')->count();

        // Paid Leave Balance Logic
        $paidLeavesPerMonth = 1.5;
        $totalPaidLeavesAccrued = $employee->status === 'active' ? $paidLeavesPerMonth * 12 : 0;
        
        $yearStart = Carbon::create($year, 1, 1)->startOfYear();
        $yearEnd = Carbon::create($year, 1, 1)->endOfYear();
        $today = Carbon::today();
        if ($yearEnd->gt($today)) $yearEnd = $today;

        $allApprovedLeaves = $employee->status === 'active' 
            ? Leave::where('employee_id', $employee->id)
                ->where('tenant_id', $employee->tenant_id)
                ->where('status', 'approved')
                ->where('type', 'paid')
                ->where(function($q) use ($yearStart, $yearEnd) {
                    $q->whereBetween('from_date', [$yearStart, $yearEnd])
                      ->orWhereBetween('to_date', [$yearStart, $yearEnd])
                      ->orWhere(function($q2) use ($yearStart, $yearEnd) {
                          $q2->where('from_date', '<=', $yearStart)
                             ->where('to_date', '>=', $yearEnd);
                      });
                })
                ->count()
            : 0;

            

        $remainingPaidLeaves = max(0, $totalPaidLeavesAccrued - $allApprovedLeaves);
        $monthPaidLeavesUsed = $allApprovedLeaves;
        $monthPaidLeavesRemaining = max(0, $paidLeavesPerMonth - $monthPaidLeavesUsed);
 
       
        // Compensate leaves used this year (month-specific)
        $compensateLeaveDays = Leave::where('employee_id', $employee->id)
            ->where('tenant_id', $employee->tenant_id)
            ->where('status', 'approved')
            ->where('type', 'compensate')
            ->whereYear('from_date', $year)
            ->whereMonth('from_date', $month)
            ->count();
 
        
        return [
            'this_month_total_leaves' => $totalMonthLeaves,
            'approved_leaves_this_month' => $approvedLeaves,
            'pending_leaves_this_month' => $pendingLeaves,
            'paid_leaves_accrued_year' => $totalPaidLeavesAccrued,
            'paid_leaves_used_year' => $allApprovedLeaves,
            'compensate_leaves_used_year' => $compensateLeaveDays,
            'paid_leaves_remaining' => $remainingPaidLeaves,
            'month_paid_leave_quota' => $paidLeavesPerMonth,
            'paid_leaves_remaining_month' => round($monthPaidLeavesRemaining, 1),
        ];
    }

    // 🔹 Helper: Calculate Salary Info
    private function calculateSalaryInfo(Employee $employee, int $month, int $year, Carbon $today): array
    {
        // Get payroll if exists
        $currentMonthPayroll = Payroll::where('employee_id', $employee->id)->where('tenant_id', $employee->tenant_id)
            ->where(function($q) use ($month, $year) { 
                $q->where('year', '>', $year)
                  ->orWhere(function($sub) use ($month, $year) {
                    $sub->where('year', $year)->where('month', '>=', $month);
                });
            })
            ->first();

        $grossSalary = $currentMonthPayroll?->gross_salary ?? $employee->gross_salary ?? 0;
        $workingDays = Carbon::create($year, $month, 1)->daysInMonth;

        // Get attendance for month
        $monthStart = Carbon::create($year, $month, 1)->startOfMonth();
        $monthEnd = Carbon::create($year, $month, 1)->endOfMonth();
        $calcEnd = $monthEnd->gt($today) ? $today : $monthEnd;

        $monthAttendance = Attendance::where('employee_id', $employee->id)
            ->where('tenant_id', $employee->tenant_id)
            ->whereBetween('date', [$monthStart, $calcEnd])
            ->get();

        // Calculate days
        $fullDays = $monthAttendance->filter(fn($a) => $a->day_in && $a->day_out && $a->status === 'present')->count();
        $halfDaysCount = $monthAttendance->where('status', 'half_day')->count();
        $halfDays = $halfDaysCount * 0.5;

        // Approved leaves count
        $approvedLeaveDays = Leave::where('employee_id', $employee->id)
            ->where('tenant_id', $employee->tenant_id)
            ->where('status', 'approved')
            ->whereIn('type', ['casual','sick','privilege','medical','unpaid','paid'])
            ->whereYear('from_date', $year)
            ->whereMonth('from_date', $month)
            ->count();

        $compensateDays = Attendance::where('employee_id', $employee->id)
            ->where('tenant_id', $employee->tenant_id)
            ->where('status', 'compensate')
            ->whereYear('date', $year)
            ->whereMonth('date', $month)
            ->count();

        $paidLeaveDays = Attendance::where('employee_id', $employee->id)
            ->where('tenant_id', $employee->tenant_id)
            ->where('status', 'paid')
            ->whereYear('date', $year)
            ->whereMonth('date', $month)
            ->count();

        // Holiday & Week Off
        $holidayData = AttendanceHelper::getHolidays($monthStart, $calcEnd);
        $periodData = AttendanceHelper::getPeriodData($monthStart, $calcEnd, $holidayData['holidayDates'] ?? [], $monthAttendance);
        
        $weekOff = $periodData['week_off'] ?? 0;
        $holiday = $periodData['holiday'] ?? 0;
        $totalWeekOff = $periodData['totalWeekOff'] ?? 0;
        $totalHoliday = $periodData['totalHoliday'] ?? 0;

        // Total Earned Days Calculation
        $totalEarnedDays = $fullDays + $halfDays + $paidLeaveDays + $compensateDays + $weekOff + $holiday;
        $totalEarnedDays = min($workingDays, round($totalEarnedDays, 1));

        $dailySalary = $workingDays > 0 ? $grossSalary / $workingDays : 0;
        $earnedSalary = min($grossSalary, round($dailySalary * $totalEarnedDays, 2));

        // Net Salary Logic
        $payrollSalary = $currentMonthPayroll?->net_salary;
        $earnedRounded = round($earnedSalary);
        $netSalary = ($payrollSalary && round($payrollSalary) === $earnedRounded) 
            ? number_format($payrollSalary, 2) 
            : 'Not Yet';

        return [
            'monthly_gross_salary' => number_format($grossSalary, 2),
            'daily_salary' => number_format($dailySalary, 2),
            'full_days_worked' => $fullDays,
            'half_days_worked' => $halfDaysCount,
            'approved_leave_days' => $approvedLeaveDays,
            'compensate_days' => $compensateDays,
            'week_off' => $weekOff,
            'total_week_off' => $totalWeekOff,
            'holiday' => $holiday,
            'total_holiday' => $totalHoliday,
            'total_earned_days' => $totalEarnedDays,
            'total_working_days' => $workingDays,
            'salary_earned_so_far' => number_format($earnedSalary, 2),
            'payroll_status' => $currentMonthPayroll?->status ?? 'not_processed',
            'net_salary' => $netSalary,
            'currency' => '₹'
        ];
    }

    // 🔹 Helper: Calculate Attendance Stats
    // 🔹 Helper: Calculate Attendance Stats (UPDATED - Matches Controller Logic)
    // 🔹 Helper: Calculate Attendance Stats (EXACT DASHBOARD MATCH)
    private function calculateAttendanceStats(Employee $employee, Carbon $start, Carbon $end): array
    {
        // ── 1. Fetch Attendance Records ────────────────────────
        $monthAttendance = Attendance::where('employee_id', $employee->id)
            ->where('tenant_id', $employee->tenant_id)
            ->whereBetween('date', [$start, $end])
            ->get();

        // ── 2. Working Days in Month ───────────────────────────
        $workingDays = Carbon::create($start->year, $start->month, 1)->daysInMonth;

        // ── 3. Basic Counts (Same as Dashboard Controller) ─────
        $present = $monthAttendance->where('status', 'present')->count();
        $halfDaysCount = $monthAttendance->where('status', 'half_day')->count();
        
        // 🔹 LEAVE: Count by 'type' field (NOT status) - EXACT MATCH
        $leave = $monthAttendance->whereIn('type', [
            'unpaid', 'casual', 'sick', 'privilege', 'medical'
        ])->count();
        
        // 🔹 COMPENSATE & PAID: Count by 'status'
        $compensate = $monthAttendance->where('status', 'compensate')->count();
        $paidLeave = $monthAttendance->where('status', 'paid')->count();

        // ── 4. Holiday & Week Off via AttendanceHelper ─────────
        $holidayData = AttendanceHelper::getHolidays($start, $end);
        $holidayDates = $holidayData['holidayDates'] ?? [];
        
        $periodData = AttendanceHelper::getPeriodData(
            $start, 
            $end, 
            $holidayDates, 
            $monthAttendance
        );
        
        $weekOff = $periodData['week_off'] ?? 0;        // Actual week-offs in period
        $holiday = $periodData['holiday'] ?? 0;          // Actual holidays in period
        $totalWeekOff = $periodData['totalWeekOff'] ?? 0; // Total week-offs in month
        $totalHoliday = $periodData['totalHoliday'] ?? 0; // Total holidays in month

        // ── 5. Calculate Earned Days (EXACT FORMULA) ───────────
        // Half days = 0.5 for earned calculation, but display full count
        $earnedFromPresent = $present;
        $earnedFromHalf = round($halfDaysCount / 2, 1);  // 🔹 Half = 0.5 each
        $earnedFromPaid = $paidLeave;
        $earnedFromComp = $compensate;
        $earnedFromWeekOff = $weekOff;
        $earnedFromHoliday = $holiday;

        $totalEarnedDays = $earnedFromPresent 
            + $earnedFromHalf 
            + $earnedFromPaid 
            + $earnedFromComp 
            + $earnedFromWeekOff 
            + $earnedFromHoliday;
        
        // Cap to max working days
        $totalEarnedDays = min($workingDays, round($totalEarnedDays, 1));

        // ── 6. Calculate Absent (EXACT FORMULA) ────────────────
        $absent = max(0, round($workingDays - $totalEarnedDays, 1));

        // ── 7. Return Response (EXACT DASHBOARD STRUCTURE) ─────
        return [
            'present' => (int) $present,
            'absent' => (int) $absent,              // Calculated: workingDays - earned
            'leave' => (int) $leave,                // By 'type' field
            'half_day' => (int) $halfDaysCount,     // Display full count
            'holiday' => (int) $totalHoliday,       // From AttendanceHelper
            'week_off' => (int) $totalWeekOff,      // From AttendanceHelper  
            'compensate' => (int) $compensate,
            'total_hours_worked' => round($monthAttendance->sum('total_hours'), 2),
            
        
        ];
    }

   
    // ─────────────────────────────────────────
    // 🔹 Repository: Get Today's Attendance with Breaks
    // ─────────────────────────────────────────
    public function getTodayAttendanceWithBreaks(int $userId): ?array
    {
        try {
            $user = AdminUser::find($userId);
            if (!$user) return null;

            $employee = $this->findEmployeeByUser($user);
            if (!$employee) return null;
            $tenantId = $employee->tenant_id;
            
            // Set timezone to IST
            config(['app.timezone' => 'Asia/Kolkata']);
            date_default_timezone_set('Asia/Kolkata');
            $today = Carbon::now('Asia/Kolkata');

            // 🔹 Fetch Today's Attendance with Breaks
            $todayAttendance = Attendance::with('breaks')
                ->where('tenant_id', $employee->tenant_id)
                ->where('employee_id', $employee->id)
                ->whereDate('date', $today)
                ->first();

            $shiftFormatted = null;
            
            if ($employee->shiftTime) { 
                $shift = $employee->shiftTime;
                
                // Format times (10:00:00 -> 10:00 AM)
                $startTime = \Carbon\Carbon::parse($shift->start_time)->format('h:i A');
                $endTime = \Carbon\Carbon::parse($shift->end_time)->format('h:i A');
                
                // Calculate total shift hours
                $shiftStart = \Carbon\Carbon::parse($shift->start_time);
                $shiftEnd = \Carbon\Carbon::parse($shift->end_time);
                $totalShiftHours = round($shiftStart->diffInMinutes($shiftEnd) / 60, 2);
                
                $shiftFormatted = [
                    'id' => $shift->id,
                    'name' => $shift->name, // e.g., "10-07", "10:30-7:30"
                    'start_time' => $startTime, // "10:00 AM"
                    'end_time' => $endTime, // "07:00 PM"
                    'formatted' => "{$startTime} to {$endTime}", // "10:00 AM to 07:00 PM"
                    'total_hours' => $totalShiftHours, // 9.0
                    'description' => $shift->description,
                    'status' => $shift->status == 1 ? 'Active' : 'Inactive',
                ];
            }    

            if (!$todayAttendance) {
                // Return empty structure if no attendance marked yet
                return $this->formatTodayAttendanceResponse(null, $today,$shiftFormatted);
            }

            // 🔹 Calculate Break Stats (Same as Controller Logic)
            $isOnBreak = $todayAttendance->breaks()->whereNull('break_end')->exists();
            
            $totalBreakSeconds = 0;
            $breakSessions = [];

            foreach ($todayAttendance->breaks as $index => $break) {
                $breakStart = $break->break_start;
                $breakEnd = $break->break_end;
                $isActive = is_null($breakEnd);
                
                // Calculate duration
                if ($breakStart) {
                    $end = $isActive ? Carbon::now('Asia/Kolkata') : $breakEnd;
                    $durationSeconds = $breakStart->diffInSeconds($end);
                    $totalBreakSeconds += $durationSeconds;
                    
                    // Format duration like dashboard
                    $hours = floor($durationSeconds / 3600);
                    $minutes = floor(($durationSeconds % 3600) / 60);
                    $seconds = $durationSeconds % 60;
                    
                    if ($hours > 0) {
                        $formattedDuration = sprintf("%dh %02dm %02ds", $hours, $minutes, $seconds);
                    } elseif ($minutes > 0) {
                        $formattedDuration = sprintf("%dm %02ds", $minutes, $seconds);
                    } else {
                        $formattedDuration = sprintf("%ds", $seconds);
                    }
                } else {
                    $formattedDuration = '—';
                }

                // 🔹 Break Session Array (Exact Dashboard Format)
                $breakSessions[] = [
                    'break_number' => $index + 1,
                    'break_start' => $breakStart ? $breakStart->format('h:i:s A') : '—',
                    'break_end' => $breakEnd ? $breakEnd->format('h:i:s A') : '—',
                    'duration' => $formattedDuration,
                    'is_active' => $isActive,
                    'status' => $isActive ? 'On Break' : 'Completed'
                ];
            }

            // Format total break time
            $hours = floor($totalBreakSeconds / 3600);
            $minutes = floor(($totalBreakSeconds % 3600) / 60);
            $seconds = $totalBreakSeconds % 60;
            
            if ($hours > 0) {
                $formattedBreakTime = sprintf("%dh %02dm %02ds", $hours, $minutes, $seconds);
            } elseif ($minutes > 0) {
                $formattedBreakTime = sprintf("%dm %02ds", $minutes, $seconds);
            } else {
                $formattedBreakTime = sprintf("%ds", $seconds);
            }

            // 🔹 Today Stats (Same as Dashboard)
            $totalHours = round($todayAttendance?->total_hours ?? 0, 2);
            if ($todayAttendance && $todayAttendance->day_in && !$todayAttendance->day_out) {
                $now = Carbon::now('Asia/Kolkata');
                $totalSeconds = $todayAttendance->day_in->diffInSeconds($now);
                foreach ($todayAttendance->breaks as $break) {
                    if ($break->break_start) {
                        $end = $break->break_end ?? $now;
                        $totalSeconds -= $break->break_start->diffInSeconds($end);
                    }
                }
                $totalHours = round(max(0, $totalSeconds) / 3600, 2);
            }

            $todayStats = [
                'login_time' => $todayAttendance?->day_in?->format('h:i A') ?? '—',
                'logout_time' => $todayAttendance?->day_out?->format('h:i A') ?? '—',
                'total_hours' => $totalHours,
                'total_break_minutes' => $todayAttendance?->breaks()->sum('duration_minutes') ?? 0,
                'formatted_break_time' => $formattedBreakTime,
                'status' => $todayAttendance?->status ?? 'Not marked',
                'is_checked_in' => $todayAttendance?->day_in ? true : false,
                'is_checked_out' => $todayAttendance?->day_out ? true : false,
                'is_on_break' => $isOnBreak,
            ];


            

            return [
                // 🔹 NEW: Shift Data Added Here
                 'shift' => $shiftFormatted,
                'today_attendance' => $todayStats,
                'break_sessions' => $breakSessions,
                'break_summary' => [
                    'total_breaks' => count($breakSessions),
                    'active_break' => $isOnBreak,
                    'total_break_duration' => $formattedBreakTime
                ],
                'period' => [
                    'date' => $today->format('Y-m-d'),
                    'day_name' => $today->format('l'),
                    'formatted_date' => $today->format('d F, Y')
                ]
            ];

        } catch (\Exception $e) {
            Log::error('TodayAttendance Repository Error', [
                'user_id' => $userId, 
                'error' => $e->getMessage()
            ]);
            return null;
        }
    }

    // 🔹 Helper: Format Empty Response (No Attendance Marked)
    private function formatTodayAttendanceResponse(?Attendance $attendance, Carbon $today ,$shiftFormatted): array
    {
        $todayStats = [
            'login_time' => '—',
            'logout_time' => '—',
            'total_hours' => 0,
            'total_break_minutes' => 0,
            'formatted_break_time' => '0s',
            'status' => 'Not marked',
            'is_checked_in' => false,
            'is_checked_out' => false,
            'is_on_break' => false,
        ];

        return [
            'shift' => $shiftFormatted,
            'today_attendance' => $todayStats,
            'break_sessions' => [],
            'break_summary' => [
                'total_breaks' => 0,
                'active_break' => false,
                'total_break_duration' => '0s'
            ],
            'period' => [
                'date' => $today->format('Y-m-d'),
                'day_name' => $today->format('l'),
                'formatted_date' => $today->format('d F, Y')
            ]
        ];
    }

    // ─────────────────────────────────────────
    // 🔹 Repository: Get My Leaves (Full Data, No Pagination)
    // ─────────────────────────────────────────
    public function getMyLeaves(int $userId): ?array
    {
        try {
            $user = AdminUser::find($userId);
            if (!$user) return null;

            $employee = $this->findEmployeeByUser($user);
            if (!$employee) return null;
            $tenantId = $employee->tenant_id;

            // 🔹 Fetch ALL Leaves with Approver - Latest First (DESC)
            // Same as web: ->with('approver')->latest()
            $leaves = Leave::where('employee_id', $employee->id)
                ->where('tenant_id', $employee->tenant_id)
                ->with('approver:id,name,email')  // Load only needed fields
                ->latest()  // ORDER BY created_at DESC (latest on top)
                ->get();

            // 🔹 Transform Collection to API Response Format
            $transformedLeaves = $leaves->map(function ($leave) {
                return [
                    'id' => (int) $leave->id,
                    'type' => $leave->type,
                    'from_date' => $leave->from_date,
                    'to_date' => $leave->to_date,
                    'days' => (int) $leave->days,
                    'reason' => $leave->reason,
                    'status' => $leave->status,
                    'approved_by' => $leave->approved_by,
                    'approved_at' => $leave->approved_at 
                        ? Carbon::parse($leave->approved_at)->format('Y-m-d H:i:s') 
                        : null,
                    'rejection_reason' => $leave->rejection_reason,
                    'created_at' => Carbon::parse($leave->created_at)->format('Y-m-d H:i:s'),
                    'updated_at' => Carbon::parse($leave->updated_at)->format('Y-m-d H:i:s'),
                    
                    // 🔹 Approver Details (Nested Object)
                    'approver' => $leave->approver ? [
                        'id' => (int) $leave->approver->id,
                        'name' => $leave->approver->name,
                        'email' => $leave->approver->email,
                    ] : null,
                    
                    // 🔹 Helper Flags for Frontend
                    'is_approved' => $leave->status === 'approved',
                    'is_pending' => $leave->status === 'pending',
                    'is_rejected' => $leave->status === 'rejected',
                    'is_single_day' => $leave->from_date === $leave->to_date,
                ];
            })->values()->all();  // Re-index array

            return [
                'leaves' => $transformedLeaves,
            ];

        } catch (\Exception $e) {
            Log::error('GetMyLeaves Repository Error', [
                'user_id' => $userId, 
                'error' => $e->getMessage()
            ]);
            return null;
        }
    }

    // ─────────────────────────────────────────
    // 🔹start break
    // ─────────────────────────────────────────

    public function startBreak(int $userId): ?array
    {
        try {
            $user = AdminUser::find($userId);
            if (!$user) return null;

            $employee = $this->findEmployeeByUser($user);
            if (!$employee) return null;
            $tenantId = $employee->tenant_id;

            // Set timezone to IST
            config(['app.timezone' => 'Asia/Kolkata']);
            date_default_timezone_set('Asia/Kolkata');
            $now = Carbon::now('Asia/Kolkata');

            // 🔹 Check: Attendance exists for today
            $attendance = Attendance::where('employee_id', $employee->id)
                ->where('tenant_id', $tenantId)
                ->whereDate('date', $now->toDateString())
                ->first();

            if (!$attendance) return null;

            // 🔹 Check: No open break already exists
            $openBreak = EmployeeBreak::where('attendance_id', $attendance->id)
                ->where('tenant_id', $tenantId)
                ->whereNull('break_end')
                ->first();

            if ($openBreak) return null;

            // 🔹 Create New Break Session
            $newBreak = EmployeeBreak::create([
                'tenant_id' => $employee->tenant_id ?? null,
                'attendance_id' => $attendance->id,
                'employee_id' => $employee->id,
                'break_start' => $now,
                'break_end' => null,
                'duration_minutes' => 0,
            ]);

            // 🔹 Transform to API Response Format (Same style as getMyLeaves)
            return [
                'break' => [
                    'break_id' => (int) $newBreak->id,
                    'attendance_id' => (int) $attendance->id,
                    'break_start' => $newBreak->break_start->format('Y-m-d H:i:s'),
                    'break_start_formatted' => $newBreak->break_start->format('h:i A'),
                    'status' => 'active',
                ],
                
                // 🔹 Employee Details (As Requested)
                'employee' => [
                    'employee_id' => (int) $employee->id,
                    'employee_code' => $employee->employee_code ?? $employee->emp_code ?? null,
                    'full_name' => $employee->full_name ?? $employee->name ?? null,
                    'phone' => $employee->phone ?? $employee->mobile ?? $employee->contact_number ?? null,
                    'department' => $employee->department ?? null,
                    'designation' => $employee->designation ?? null,
                ],
                
                'message' => 'Break started at ' . $newBreak->break_start->format('h:i A'),
            ];

        } catch (\Exception $e) {
            Log::error('StartBreak Repository Error', [
                'user_id' => $userId, 
                'error' => $e->getMessage()
            ]);
            return null;
        }
    }

     // ─────────────────────────────────────────
    // 🔹end break
    // ─────────────────────────────────────────
    public function endBreak(int $userId): ?array
    {
        try {
            $user = AdminUser::find($userId);
            if (!$user) return null;

            $employee = $this->findEmployeeByUser($user);
            
            if (!$employee) return null;
            $tenantId = $employee->tenant_id;

            // Set timezone to IST
            config(['app.timezone' => 'Asia/Kolkata']);
            date_default_timezone_set('Asia/Kolkata');
            $now = Carbon::now('Asia/Kolkata');

            // 🔹 Check: Attendance exists for today
            $attendance = Attendance::where('employee_id', $employee->id)
                ->where('tenant_id', $tenantId)
                ->whereDate('date', $now->toDateString())
                ->first();

            if (!$attendance) return null;

            // 🔹 Find Latest Open Break
            $openBreak = EmployeeBreak::where('attendance_id', $attendance->id)
                ->where('tenant_id', $tenantId)
                ->whereNull('break_end')
                ->orderBy('break_start', 'desc')
                ->first();

            if (!$openBreak) return null;

            // 🔹 Calculate Duration
            $breakStart = Carbon::parse($openBreak->break_start);
            $durationSeconds = $breakStart->diffInSeconds($now);
            $durationMinutes = round($durationSeconds / 60, 2);

            // Format duration: "Xm Ys" or "Xh Ym Zs"
            $hours = floor($durationSeconds / 3600);
            $minutes = floor(($durationSeconds % 3600) / 60);
            $seconds = $durationSeconds % 60;
            
            if ($hours > 0) {
                $formattedDuration = sprintf("%dh %02dm %02ds", $hours, $minutes, $seconds);
            } elseif ($minutes > 0) {
                $formattedDuration = sprintf("%dm %02ds", $minutes, $seconds);
            } else {
                $formattedDuration = sprintf("%ds", $seconds);
            }

            // 🔹 Update Break Record
            $openBreak->update([
                'break_end' => $now,
                'duration_minutes' => $durationMinutes,
            ]);

            // 🔹 Update Attendance: Total Break Minutes
            $totalBreakMinutes = $attendance->breaks()->sum('duration_minutes');
            $attendance->update(['total_break_minutes' => $totalBreakMinutes]);

            // 🔹 Recalculate Total Hours (if method exists)
            if (method_exists($attendance, 'calculateTotalHours')) {
                $attendance->calculateTotalHours();
                $attendance->save();
            }

            // 🔹 Transform to API Response Format (Same style as getMyLeaves)
            return [
                'break' => [
                    'break_id' => (int) $openBreak->id,
                    'attendance_id' => (int) $attendance->id,
                    'break_start' => $openBreak->break_start->format('Y-m-d H:i:s'),
                    'break_end' => $openBreak->break_end->format('Y-m-d H:i:s'),
                    'break_start_formatted' => $breakStart->format('h:i A'),
                    'break_end_formatted' => $now->format('h:i A'),
                    'duration_minutes' => $durationMinutes,
                    'formatted_duration' => $formattedDuration,
                    'status' => 'completed',
                ],
                
                // 🔹 Employee Details (As Requested)
                'employee' => [
                    'employee_id' => (int) $employee->id,
                    'employee_code' => $employee->employee_code ?? $employee->emp_code ?? null,
                    'full_name' => $employee->full_name ?? $employee->name ?? null,
                    'phone' => $employee->phone ?? $employee->mobile ?? $employee->contact_number ?? null,
                    'department' => $employee->department ?? null,
                    'designation' => $employee->designation ?? null,
                ],
                
                // 🔹 Summary
                'summary' => [
                    'total_break_minutes_today' => $totalBreakMinutes,
                    'message' => 'Break ended at ' . $now->format('h:i A') . ' (Duration: ' . $formattedDuration . ')'
                ],
            ];

        } catch (\Exception $e) {
            Log::error('EndBreak Repository Error', [
                'user_id' => $userId, 
                'error' => $e->getMessage()
            ]);
            return null;
        }
    }


    // ─────────────────────────────────────────
    // 🔹 Repository: Get Monthly Attendance (Full Month, Calendar Style)
    // ─────────────────────────────────────────
    public function getMonthlyAttendance(int $userId, int $month, int $year): ?array
    {
        try {
            $user = AdminUser::find($userId);
            if (!$user) return null;

            $employee = $this->findEmployeeByUser($user);
            if (!$employee) return null;
            $tenantId = $employee->tenant_id;

            // Set timezone to IST
            config(['app.timezone' => 'Asia/Kolkata']);
            date_default_timezone_set('Asia/Kolkata');
            $today = Carbon::now('Asia/Kolkata');

            // 🔹 Prevent future month selection (same as dashboard)
            $selectedDate = Carbon::create($year, $month, 1)->startOfMonth();
            if ($selectedDate->gt($today->copy()->startOfMonth())) {
                $month = $today->month;
                $year = $today->year;
            }

            // ── Month Boundaries ──────────────────────────────
            $startDate = Carbon::create($year, $month, 1)->startOfMonth();
            $endDate   = Carbon::create($year, $month, 1)->endOfMonth();
            
            // If current month, end date = today
            if ($startDate->isCurrentMonth()) {
                $endDate = Carbon::now('Asia/Kolkata');
            }

            // ── Calculate Total Days ──────────────────────────
            $startDate1 = $startDate->format('Y-m-d');        
            $endDate1 = $endDate->format('Y-m-d');
            $totalDays = Carbon::parse($startDate1)->diffInDays(Carbon::parse($endDate1)) + 1;
            
            // ── Apply Joining Date Adjustment (Same as Dashboard) ─
            $joiningData = AttendanceHelper::dateJoining($employee, $startDate, $endDate, $totalDays);
            $startDate = $joiningData['startDate'];
            $totalDays = $joiningData['empTotalDays'];
            
            // ── Apply Offboarding Date Adjustment (Same as Dashboard) ─
            $offboarding = Offboarding::where('employee_id', $employee->id)->where('tenant_id', $tenantId)->first();
            if ($offboarding) {
                $offboardData = AttendanceHelper::getOffboarding($offboarding, $startDate, $endDate, $totalDays);
                $endDate = $offboardData['empEndDate'];
                $totalDays = $offboardData['empTotalDays'];
            }

            // ── Fetch Attendance & Key by Date (EXACT LIKE DASHBOARD) ─
            $monthAttendance = Attendance::where('employee_id', $employee->id)
                ->where('tenant_id', $tenantId)
                ->whereBetween('date', [$startDate, $endDate])
                ->get()
                ->keyBy(function ($item) {
                    return $item->date->format('Y-m-d');  // 🔹 KEY BY DATE - Critical
                });

            // ── Basic Counts ──────────────────────────────────
            $present = $monthAttendance->where('status', 'present')->count();
            $halfDaysCount = $monthAttendance->where('status', 'half_day')->count();
            
            // 🔹 LEAVE: Count by TYPE field (NOT status) - Same as dashboard
            $leave = $monthAttendance->whereIn('type', [
                'unpaid', 'casual', 'sick', 'privilege', 'medical'
            ])->count();
            
            $compensate = $monthAttendance->where('status', 'compensate')->count();
            $paidLeave = $monthAttendance->where('status', 'paid')->count();

            // ── Holiday & Week Off via AttendanceHelper ───────
            $holidayData = AttendanceHelper::getHolidays($startDate, $endDate);
            $holidayDates = $holidayData['holidayDates'] ?? [];
            
            $periodData = AttendanceHelper::getPeriodData(
                $startDate, 
                $endDate, 
                $holidayDates, 
                $monthAttendance  // 🔹 Must be keyed collection
            );
            
            $week_off = $periodData['week_off'] ?? 0;
            $holiday = $periodData['holiday'] ?? 0;
            $totalWeekOff = $periodData['totalWeekOff'] ?? 0;
            $totalHoliday = $periodData['totalHoliday'] ?? 0;

            // ── Working Days ──────────────────────────────────
            $workingDays = Carbon::create($year, $month, 1)->daysInMonth;

            // ── Calculate Earned Days (EXACT FORMULA) ─────────
            $totalEarnedDays = $present 
                + round($halfDaysCount / 2, 1)   // Half days = 0.5 each
                + $paidLeave 
                + $compensate 
                + $week_off 
                + $holiday;
            
            $totalEarnedDays = min($totalDays, round($totalEarnedDays, 1));

            // ── Calculate Absent (EXACT FORMULA) ──────────────
            $absent = max(0, round($totalDays - $totalEarnedDays, 1));

            // ── Transform Attendance by Date (For Calendar Display) ─
            $attendanceList = [];  // 🔹 Simple array, no date keys
            
            // Generate all dates in month for calendar display
            $daysInMonth = Carbon::create($year, $month, 1)->daysInMonth;
            
            for ($i = 1; $i <= $daysInMonth; $i++) {
                $date = Carbon::create($year, $month, $i, 0, 0, 0, 'Asia/Kolkata');
                $dateStr = $date->toDateString();
                
                // Skip dates outside adjusted range (joining/offboarding)
                if (!$date->between($startDate, $endDate)) {
                    continue;
                }
                
                $att = $monthAttendance->get($dateStr);
                
                // Determine status for each date
                if ($att) {
                    $status = $att->status;
                } else {
                    $isHol = collect($holidayDates)->contains(fn($h) => 
                        $date->between($h['date'] ?? $h, $h['date'] ?? $h)
                    );
                    if ($isHol) {
                        $status = 'holiday';
                    } elseif ($date->isSunday()) {
                        $status = 'week_off';
                    } elseif ($date->lte($today)) {
                        $status = 'absent';
                    } else {
                        $status = 'future';
                    }
                }
                
                // 🔹 Push as simple array item (NO date key)
                $attendanceList[] = [
                    'date' => $dateStr,                    // Date string inside object
                    'day_name' => $date->format('D'),
                    'day_number' => (int) $date->format('d'),  // Numeric day
                    'status' => $status,
                    'is_today' => $dateStr === $today->toDateString(),
                    'is_weekend' => $date->isSunday(),
                    'attendance_id' => $att?->id,
                    'check_in' => $att?->day_in?->format('h:i A'),
                    'check_out' => $att?->day_out?->format('h:i A'),
                    'total_hours' => $att?->total_hours ? round($att->total_hours, 2) : null,
                    'type' => $att?->type,
                ];
            }

            // ── Employee Details (As Requested) ───────────────
            $employeeDetails = [
                'employee_id' => (int) $employee->id,
                'employee_code' => $employee->employee_code ?? $employee->emp_code ?? null,
                'full_name' => $employee->full_name ?? $employee->name ?? null,
                'phone' => $employee->phone ?? $employee->mobile ?? $employee->contact_number ?? null,
                'department' => $employee->department ?? null,
                'designation' => $employee->designation ?? null,
            ];

            // ── Return Response (Calendar-Compatible Structure) ─
                    // ── Return Response (Calendar-Compatible Structure) ─
            return [
                'attendance_by_date' => $attendanceList,  // 🔹 Simple array now
                'attendance_summary' => [
                    'present' => (int) $present,
                    'absent' => (int) $absent,
                    'leave' => (int) $leave,
                    'half_day' => (int) $halfDaysCount,
                    'holiday' => (int) $totalHoliday,
                    'week_off' => (int) $totalWeekOff,
                    'compensate' => (int) $compensate,
                    'paid_leave' => (int) $paidLeave,
                    'total_hours_worked' => round($monthAttendance->sum('total_hours'), 2),
                ],
                'period' => [
                    'month' => $month,
                    'year' => $year,
                    'month_name' => Carbon::create()->month($month)->format('F'),
                    'start_date' => $startDate->format('Y-m-d'),
                    'end_date' => $endDate->format('Y-m-d'),
                    'total_days' => $totalDays,
                    'working_days' => $workingDays,
                ],
                'employee' => $employeeDetails,
                'holidays' => collect($holidayDates)->map(fn($h) => [
                    'date' => $h['date'] ?? $h,
                    'name' => $h['name'] ?? 'Holiday',
                    'type' => $h['type'] ?? 'public',
                ])->values()->all(),
            ];

        } catch (\Exception $e) {
            Log::error('GetMonthlyAttendance Repository Error', [
                'user_id' => $userId, 
                'error' => $e->getMessage()
            ]);
            return null;
        }
    }

    // ************LeaveInformation end***********************
}