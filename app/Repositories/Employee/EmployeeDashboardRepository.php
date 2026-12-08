<?php

namespace App\Repositories\Employee;

use Illuminate\Http\Request;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Facades\Auth;

use App\Models\{    
    Employee,
    Attendance,
    Leave,
    Payroll,
    Kra,
    Offboarding,
    Holiday,
    Department,
    TodayVisit,
    Document,
    LeaveTracker,
    Dispute,
    Ticket,
    TaskAssignment,
    HrBroadcast,
    TravelClaim,
    Client,
};

use App\Helpers\AttendanceHelper;
use App\Helpers\PermissionHelper;

use Illuminate\Pagination\LengthAwarePaginator;
use App\Repositories\Employee\EmployeeDashboardRepositoryInterface;


class EmployeeDashboardRepository implements EmployeeDashboardRepositoryInterface
{
    // public function getDashboardData(Employee $employee, Request $request): array
    // {
        
    //     // ── TIMEZONE SETUP ──────────────────────────────
    //     config(['app.timezone' => 'Asia/Kolkata']);
    //     date_default_timezone_set('Asia/Kolkata');
        
    //     $isTodayHoliday = AttendanceHelper::isTodayHoliday();
    //     $today = Carbon::now('Asia/Kolkata');

    //     // ── DATE PARAMS ──────────────────────────────
    //     $currentMonth = (int) $request->input('month', $today->month);
    //     $currentYear = (int) $request->input('year', $today->year);

    //     $selectedDate = Carbon::create($currentYear, $currentMonth, 1)->startOfMonth();
    //     if ($selectedDate->gt($today->copy()->startOfMonth())) {
    //         $currentMonth = $today->month;
    //         $currentYear = $today->year;
    //     }

    //     // ── TODAY'S ATTENDANCE ──────────────────────────────
    //     $todayAttendanceData = $this->getTodayAttendance($employee, $today);
        
    //     // ── LEAVE STATS FOR MONTH ──────────────────────────
    //     $leaveStats = $this->getMonthLeaveStats($employee, $currentMonth, $currentYear);
        
    //     // ── LEAVE BALANCE ─────────────────────────────
    //     $leaveBalance = $this->getLeaveBalanceData($employee, $currentYear);
        
    //     // ── SALARY CALCULATION ───────────────────────────
    //     $salaryInfo = $this->calculateSalary($employee, $currentMonth, $currentYear);
        
    //     // ── KRA DATA ──────────────────────────────
    //     $kraData = $this->getKRAData($employee);
        
    //     // ── DATE RANGE FOR ATTENDANCE ─────────────────────────
    //     $dateRange = $this->calculateDateRange($employee, $currentMonth, $currentYear, $today);
    //     $startDate = $dateRange['startDate'];
    //     $endDate = $dateRange['endDate'];
        
    //     // ── ATTENDANCE STATS ─────────────────────────
    //     $attendanceStats = $this->getAttendanceStats($employee, $startDate, $endDate, $currentMonth, $currentYear);
    //     $monthAttendance = $this->getMonthAttendanceCollection($employee, $startDate, $endDate);
        
    //     // ── CALENDAR DATA ────────────────────────────
    //     $calendarData = $this->getCalendarData($employee, $currentMonth, $currentYear, $startDate, $endDate);
        
    //     // ── OTHER DATA ──────────────────────────────
    //     $rejectedDocsCount = $this->getRejectedDocsCount($employee);
    //     $todayVisits = $this->getFilteredVisits($employee, $request);
    //     $department = $this->getDepartment('SALES');

    //     // ── ✅ RETURN ALL VARIABLES FOR BLADE ──────────
    //     return array_merge(
    //         [
    //             'employee' => $employee,
    //             'isTodayHoliday' => $isTodayHoliday,
    //             'todayAttendance' => $todayAttendanceData['todayAttendance'],
    //             'todayStats' => $todayAttendanceData['todayStats'],
    //             'totalMonthLeaves' => $leaveStats['totalMonthLeaves'],
    //             'approvedLeaves' => $leaveStats['approvedLeaves'],
    //             'pendingLeaves' => $leaveStats['pendingLeaves'],
    //             'totalPaidLeavesAccrued' => $leaveBalance['totalPaidLeavesAccrued'],
    //             'allApprovedLeaves' => $leaveBalance['allApprovedLeaves'],
    //             'compensateLeaveDays' => $leaveBalance['compensateLeaveDays'],
    //             'remainingPaidLeaves' => $leaveBalance['remainingPaidLeaves'],
    //             'monthPaidLeavesUsed' => $leaveBalance['monthPaidLeavesUsed'],
    //             'monthPaidLeavesRemaining' => $leaveBalance['monthPaidLeavesRemaining'],
    //             'salaryInfo' => $salaryInfo,
    //             'kraRecords' => $kraData['records'],
    //             'kraStats' => $kraData['stats'],
    //             'monthAttendance' => $monthAttendance,
    //             'attendanceStats' => $attendanceStats,
    //             'currentMonth' => $currentMonth,
    //             'currentYear' => $currentYear,
    //             'rejectedDocsCount' => $rejectedDocsCount,
    //             'startDate' => $startDate,
    //             'endDate' => $endDate,
    //             'todayVisits' => $todayVisits,
    //             'visitFromDate' => $request->input('visit_from_date'),
    //             'visitToDate' => $request->input('visit_to_date'),
    //             'department' => $department,
    //         ],
    //         $calendarData
    //     );
    // }

    // ── PRIVATE HELPER METHODS ──────────────────────────────

    //  private function getTodayAttendance(Employee $employee, Carbon $today): array
    // {
    //     $attendance = Attendance::where('employee_id', $employee->id)
    //         ->whereDate('date', $today)
    //         ->first();

    //     // Default values - sab keys yahan define karein
    //     $defaultStats = [
    //         'is_checked_in' => false,
    //         'is_checked_out' => false,
    //         'is_on_break' => false,              // ✅ MUST HAVE
    //         'break_started_at' => null,
    //         'clock_in' => null,
    //         'clock_out' => null,
    //         'login_time' => '-',
    //         'logout_time' => '-',
    //         'total_hours' => '0 hrs 0 mins',
    //         'formatted_break_time' => '0 mins',
    //         'break_minutes' => 0,
    //         'status' => 'Absent',
    //         'late_minutes' => 0,
    //     ];

    //     if (!$attendance) {
    //         return ['todayAttendance' => null, 'todayStats' => $defaultStats];
    //     }

    //     $isCheckedIn = !empty($attendance->day_in);
    //     $isCheckedOut = !empty($attendance->day_out);
        
    //     // Break logic: agar break_start hai aur break_end nahi = on break
    //     $isOnBreak = !empty($attendance->break_start) && empty($attendance->break_end);
        
    //     // Helper functions for formatting
    //     $formatTime = fn($t) => $t ? \Carbon\Carbon::parse($t)->format('h:i A') : '-';
    //     $formatHours = fn($h) => sprintf('%d hrs %d mins', floor($h), round(($h - floor($h)) * 60));
    //     $formatBreak = fn($m) => $m > 0 ? sprintf('%d mins', $m) : '0 mins';

    //     return [
    //         'todayAttendance' => $attendance,
    //         'todayStats' => array_merge($defaultStats, [
    //             'is_checked_in' => $isCheckedIn,
    //             'is_checked_out' => $isCheckedOut,
    //             'is_on_break' => $isOnBreak,              // ✅ MUST HAVE
    //             'break_started_at' => $attendance->break_start,
    //             'clock_in' => $attendance->day_in,
    //             'clock_out' => $attendance->day_out,
    //             'login_time' => $formatTime($attendance->day_in),
    //             'logout_time' => $formatTime($attendance->day_out),
    //             'total_hours' => $formatHours($attendance->total_hours ?? 0),
    //             'formatted_break_time' => $formatBreak($attendance->break_minutes ?? 0),
    //             'break_minutes' => $attendance->break_minutes ?? 0,
    //             'status' => ucfirst($attendance->status ?? 'Present'),
    //             'late_minutes' => $attendance->late_minutes ?? 0,
    //         ])
    //     ];
    // }

    // private function getMonthLeaveStats(Employee $employee, int $month, int $year): array
    // {
    //     $monthStart = Carbon::create($year, $month, 1)->startOfMonth();
    //     $monthEnd = Carbon::create($year, $month, 1)->endOfMonth();
    //     $today = Carbon::today();

    //     if ($monthEnd->gt($today)) {
    //         $monthEnd = $today;
    //     }

    //     $monthLeaves = Leave::where('employee_id', $employee->id)
    //         ->where(function($q) use ($monthStart, $monthEnd) {
    //             $q->whereBetween('from_date', [$monthStart, $monthEnd])
    //               ->orWhereBetween('to_date', [$monthStart, $monthEnd])
    //               ->orWhere(function($q2) use ($monthStart, $monthEnd) {
    //                   $q2->where('from_date', '<=', $monthStart)
    //                      ->where('to_date', '>=', $monthEnd);
    //               });
    //         })
    //         ->get();

    //     return [
    //         'totalMonthLeaves' => $monthLeaves->count(),
    //         'approvedLeaves' => $monthLeaves->where('status', 'approved')->count(),
    //         'pendingLeaves' => $monthLeaves->where('status', 'pending')->count(),
    //     ];
    // }

    // private function getLeaveBalanceData(Employee $employee, int $year): array
    // {
    //     $yearStart = Carbon::create($year, 1, 1)->startOfYear();
    //     $yearEnd = Carbon::create($year, 1, 1)->endOfYear();

    //     // 1.5 paid leaves per month = 18 per year
    //     $totalPaidLeavesAccrued = 18;
        
    //     // ✅ Get all approved leaves collection (internal use ke liye)
    //     $allApprovedLeavesCollection = Leave::where('employee_id', $employee->id)
    //         ->where('status', 'approved')
    //         ->whereYear('from_date', $year)
    //         ->get();
        
    //     // ✅ Count of ALL approved leaves (paid + unpaid + sick + etc.)
    //     $allApprovedLeavesCount = $allApprovedLeavesCollection->count();
        
    //     // ✅ Count of only PAID leaves used this year
    //     $paidLeavesUsed = $allApprovedLeavesCollection->where('type', 'paid')->count();
        
    //     // ✅ Count of paid leaves used in current month
    //     $currentMonth = now()->month;
    //     $monthPaidLeavesUsed = $allApprovedLeavesCollection->where('type', 'paid')
    //         ->filter(fn($leave) => 
    //             Carbon::parse($leave->from_date)->month == $currentMonth ||
    //             Carbon::parse($leave->to_date)->month == $currentMonth
    //         )->count();
        
    //     // ✅ Count of compensate leaves
    //     $compensateLeaveDays = $allApprovedLeavesCollection->where('type', 'compensate')->count();

    //     return [
    //         'remainingPaidLeaves' => max(0, $totalPaidLeavesAccrued - $paidLeavesUsed),
    //         'monthPaidLeavesUsed' => $monthPaidLeavesUsed,
    //         'monthPaidLeavesRemaining' => max(0, 1.5 - $monthPaidLeavesUsed),
            
    //         // ✅ FIX: Return COUNT (integer), not collection
    //         'allApprovedLeaves' => $allApprovedLeavesCount,  // ← Ye number hoga, JSON nahi
            
    //         'totalPaidLeavesAccrued' => $totalPaidLeavesAccrued,
    //         'compensateLeaveDays' => $compensateLeaveDays,
    //     ];
    // }
    
    // private function calculateSalary(Employee $employee, int $month, int $year): array
    // {
    //     $currentMonthPayroll = Payroll::where('employee_id', $employee->id)
    //         ->where(function($q) use ($month, $year) { 
    //             $q->where('year', '>', $year)
    //             ->orWhere(function($sub) use ($month, $year) {
    //                 $sub->where('year', $year)->where('month', '>=', $month);
    //             });
    //         })->first();

    //     $grossSalary = $currentMonthPayroll?->gross_salary ?? $employee->gross_salary ?? 0;
    //     $workingDays = Carbon::create($year, $month, 1)->daysInMonth;
        
    //     $monthAttendance = Attendance::where('employee_id', $employee->id)
    //         ->whereYear('date', $year)
    //         ->whereMonth('date', $month)
    //         ->get();

    //     $fullDays = $monthAttendance->filter(fn($a) => 
    //         $a->status === 'present' && $a->day_in && $a->day_out
    //     )->count();
        
    //     $halfDaysCount = $monthAttendance->filter(fn($a) => 
    //         $a->status === 'half_day' && $a->day_in && $a->day_out
    //     )->count();
    //     $halfDays = $halfDaysCount * 0.5;

    //     $approvedLeaveDays = Leave::where('employee_id', $employee->id)
    //         ->where('status', 'approved')
    //         ->whereIn('type', ['casual','sick','privilege','medical','unpaid','paid'])
    //         ->whereYear('from_date', $year)
    //         ->whereMonth('from_date', $month)
    //         ->count();

    //     $compensateLeaveDays = Leave::where('employee_id', $employee->id)
    //         ->where('status', 'approved')
    //         ->where('type', 'compensate')
    //         ->whereYear('from_date', $year)
    //         ->whereMonth('from_date', $month)
    //         ->count();

    //     // ✅ Get Holiday & Week Off data (AttendanceHelper se)
    //     $monthStart = Carbon::create($year, $month, 1)->startOfMonth();
    //     $monthEnd = Carbon::create($year, $month, 1)->endOfMonth();
        
    //     $holidayData = AttendanceHelper::getHolidays($monthStart, $monthEnd);
    //     $holidayDates = $holidayData['holidayDates'] ?? [];
        
    //     $periodData = AttendanceHelper::getPeriodData(
    //         $monthStart, 
    //         $monthEnd, 
    //         $holidayDates, 
    //         $monthAttendance->keyBy(fn($i) => $i->date->format('Y-m-d'))
    //     );
        
    //     $week_off = $periodData['week_off'] ?? 0;
    //     $holiday = $periodData['holiday'] ?? 0;
    //     $totalWeekOff = $periodData['totalWeekOff'] ?? 0;
    //     $totalHoliday = $periodData['totalHoliday'] ?? 0;

    //     $totalEarnedDays = min($workingDays, $fullDays + $halfDays + $approvedLeaveDays + $compensateLeaveDays);
    //     $dailySalary = $workingDays > 0 ? $grossSalary / $workingDays : 0; 
    //     $earnedSalary = min($grossSalary, $dailySalary * $totalEarnedDays);

    //     $payrollSalary = round((float) $currentMonthPayroll?->net_salary);
    //     $earnedSalaryRounded = round((float) $earnedSalary);
    //     $netSalary = ($payrollSalary === $earnedSalaryRounded)
    //         ? '₹' . number_format($currentMonthPayroll?->net_salary, 2)
    //         : 'Not Yet';

    //     return [
    //         'gross_monthly' => $grossSalary,
    //         'earned_so_far' => round($earnedSalary, 2),
    //         'full_days' => $fullDays,
    //         'half_days' => $halfDaysCount,
    //         'leave_days' => $approvedLeaveDays,
    //         'total_earned_days' => $totalEarnedDays,
    //         'daily_salary' => round($dailySalary, 2),
    //         'total_working_days' => $workingDays,
            
    //         // ✅ ADD THESE MISSING KEYS:
    //         'holiday' => $holiday,
    //         'total_holiday' => $totalHoliday,
    //         'week_off' => $week_off,
    //         'total_week_off' => $totalWeekOff,
            
    //         'payroll_status' => $currentMonthPayroll?->status ?? 'Not processed',
    //         'net_salary' => $netSalary,
    //     ];
    // }
        

    // private function getKRAData(Employee $employee): array
    // {
    //     $kraRecords = Kra::where('employee_id', $employee->id)
    //         ->with('adminUser')
    //         ->orderBy('created_at', 'desc')
    //         ->get();

    //     return [
    //         'records' => $kraRecords,
    //         'stats' => [
    //             'total' => $kraRecords->count(),
    //             'completed' => $kraRecords->where('status', 'completed')->count(),
    //             'in_progress' => $kraRecords->where('status', 'in_progress')->count(),
    //             'pending' => $kraRecords->where('status', 'pending')->count(),
    //         ]
    //     ];
    // }

    // private function calculateDateRange(Employee $employee, int $month, int $year, Carbon $today): array
    // {
    //     $startDate = Carbon::create($year, $month, 1)->startOfMonth();
    //     $endDate = Carbon::create($year, $month, 1)->endOfMonth();
        
    //     if ($startDate->isCurrentMonth()) {
    //         $endDate = Carbon::now('Asia/Kolkata');
    //     }

    //     $totalDays = $startDate->diffInDays($endDate) + 1;
    //     $joiningData = AttendanceHelper::dateJoining($employee, $startDate, $endDate, $totalDays);
    //     $startDate = $joiningData['startDate'];
        
    //     $offboarding = Offboarding::where('employee_id', $employee->id)->first();
    //     if($offboarding){
    //         $joiningData = AttendanceHelper::getOffboarding($offboarding, $startDate, $endDate, $joiningData['empTotalDays']);
    //         $endDate = $joiningData['empEndDate'];
    //     }

    //     return ['startDate' => $startDate, 'endDate' => $endDate];
    // }

    // private function getAttendanceStats(Employee $employee, Carbon $startDate, Carbon $endDate, int $currentMonth, int $currentYear): array
    // {
    //     $monthAttendance = Attendance::where('employee_id', $employee->id)
    //         ->whereBetween('date', [$startDate, $endDate])
    //         ->get();

    //     $present = $monthAttendance->where('status', 'present')->count();
    //     $halfday = $monthAttendance->where('status', 'half_day')->count();
        
    //     $holidayData = AttendanceHelper::getHolidays($startDate, $endDate);
    //     $periodData = AttendanceHelper::getPeriodData($startDate, $endDate, $holidayData['holidayDates'], 
    //         $monthAttendance->keyBy(fn($i) => $i->date->format('Y-m-d')));

    //     $paidLeave = $monthAttendance->where('status', 'paid')->count();
    //     $compensate = $monthAttendance->where('status', 'compensate')->count();
    //     $totalEarnedDays = min(
    //         Carbon::create($currentYear, $currentMonth, 1)->daysInMonth,
    //         $present + round($halfday/2, 1) + $paidLeave + $compensate + $periodData['totalWeekOff'] + $periodData['totalHoliday']
    //     );
        
    //     $absent = max(0, round(Carbon::create($currentYear, $currentMonth, 1)->daysInMonth - $totalEarnedDays, 1));

    //     return [
    //         'present' => $present,
    //         'absent' => $absent,
    //         'leave' => $monthAttendance->whereIn('type', ['unpaid', 'casual', 'sick', 'privilege', 'medical'])->count(),
    //         'half_day' => $halfday,
    //         'holiday' => $periodData['totalHoliday'],
    //         'compensate' => $compensate,
    //         'week_off' => $periodData['week_off'],
    //         'total_hours_worked' => round($monthAttendance->sum('total_hours'), 2),
    //     ];
    // }

    // private function getMonthAttendanceCollection(Employee $employee, Carbon $startDate, Carbon $endDate)
    // {
    //     return Attendance::where('employee_id', $employee->id)
    //         ->whereBetween('date', [$startDate, $endDate])
    //         ->get()
    //         ->keyBy(fn($item) => $item->date->format('Y-m-d'));
    // }

    // private function getCalendarData(Employee $employee, int $month, int $year, Carbon $startDate, Carbon $endDate): array
    // {
    //     $currentDate = Carbon::create($year, $month, 1, 0, 0, 0, 'Asia/Kolkata');
        
    //     $employeeAttendance = Attendance::where('employee_id', $employee->id)
    //         ->whereBetween('date', [$startDate, $endDate])
    //         ->get();

    //     $empClone = clone $employee;
    //     $empClone->setRelation('attendances', $employeeAttendance);

    //     $employees = new LengthAwarePaginator(
    //         [$empClone], 1, 1, 1,
    //         ['path' => request()->url(), 'query' => request()->query(), 'pageName' => 'emp_page']
    //     );

    //     $holidayData = AttendanceHelper::getHolidays($startDate, $endDate);
    //     $holidays = collect($holidayData['holidayDates'])->map(fn($h) => (object)[
    //         'from_date' => $h['date'] ?? $h,
    //         'to_date' => $h['date'] ?? $h,
    //     ]);

    //     $period = collect();
    //     for ($i = 1; $i <= $currentDate->daysInMonth; $i++) {
    //         $period->push(Carbon::create($year, $month, $i, 0, 0, 0, 'Asia/Kolkata'));
    //     }

    //     return [
    //         'isMonthView' => true,
    //         'fromDate' => $currentDate->format('Y-m-d'),
    //         'toDate' => $currentDate->copy()->endOfMonth()->format('Y-m-d'),
    //         'prevMonth' => $currentDate->copy()->subMonth()->format('Y-m-d'),
    //         'prevToDate' => $currentDate->copy()->subMonth()->endOfMonth()->format('Y-m-d'),
    //         'nextMonth' => $currentDate->copy()->addMonth()->format('Y-m-d'),
    //         'nextToDate' => $currentDate->copy()->addMonth()->endOfMonth()->format('Y-m-d'),
    //         'monthLabel' => $currentDate->format('F Y'),
    //         'period' => $period,
    //         'employees' => $employees,
    //         'holidays' => $holidays,
    //     ];
    // }

    // private function getRejectedDocsCount(Employee $employee): int
    // {
    //     return Document::where('employee_id', $employee->id)
    //         ->where('status', Document::STATUS_REJECTED)
    //         ->whereNull('resubmitted_at')
    //         ->count();
    // }

    // private function getFilteredVisits(Employee $employee, Request $request)
    // {
    //     $visitFromDate = $request->input('visit_from_date');
    //     $visitToDate = $request->input('visit_to_date');

    //     $visitsQuery = TodayVisit::where('staff_id', $employee->id);

    //     if ($visitFromDate && $visitToDate) {
    //         $visitsQuery->whereBetween('created_at', [
    //             Carbon::parse($visitFromDate)->startOfDay(),
    //             Carbon::parse($visitToDate)->endOfDay()
    //         ]);
    //     } else {
    //         $visitsQuery->whereYear('created_at', now()->year)
    //                     ->whereMonth('created_at', now()->month);
    //     }

    //     return $visitsQuery->latest()->get();
    // }

    // private function getDepartment(string $name)
    // {
    //     return Department::whereRaw('LOWER(name) = ?', [strtolower($name)])->first();
    // }

    
    /*************************** New Function *************************/ 
    public function getDashboardData(Request $request): array
    {
        // Set timezone to IST for all operations in this controller

        config(['app.timezone' => 'Asia/Kolkata']);
        date_default_timezone_set('Asia/Kolkata');
        $isTodayHoliday = AttendanceHelper::isTodayHoliday();
        $user = Auth::user();

        
        $tenantId = getTenantId();
        
        $employee = $this->getEmployee($user);

        $employee->load('shiftTime');

        $startTime = $employee->shiftTime?->start_time;
        $endTime   = $employee->shiftTime?->end_time;
            
        $today = Carbon::now('Asia/Kolkata');
        $currentMonth = (int) $request->input('month', $today->month);
        $currentYear = (int) $request->input('year', $today->year);

        // Prevent selecting future months/years
        $selectedDate = Carbon::create($currentYear, $currentMonth, 1)->startOfMonth();
        if ($selectedDate->gt($today->copy()->startOfMonth())) {
            $currentMonth = $today->month;
            $currentYear = $today->year;
        } 
        // ── TODAY'S ATTENDANCE ──────────────────────────────
        $getTodayAttendance = $this->getTodayAttendance($employee, $today);
        $todayAttendance = $getTodayAttendance['todayAttendance'];
        $todayStats = $getTodayAttendance['todayStats'];


        // ── SELECTED MONTH LEAVE INFO ──────────────────────────
        // Get leaves that overlap with the selected month
        $monthStart = Carbon::create($currentYear, $currentMonth, 1)->startOfMonth();
        $monthEnd = Carbon::create($currentYear, $currentMonth, 1)->endOfMonth();
        $today = Carbon::today();

        if ($monthEnd->gt($today)) {
            $monthEnd = $today;
        }
        $monthLeaves = Leave::where('employee_id', $employee->id)->where('tenant_id', $tenantId)
            ->where(function($q) use ($monthStart, $monthEnd) {
                $q->whereBetween('from_date', [$monthStart, $monthEnd])
                  ->orWhereBetween('to_date', [$monthStart, $monthEnd])
                  ->orWhere(function($q2) use ($monthStart, $monthEnd) {
                      $q2->where('from_date', '<=', $monthStart)
                         ->where('to_date', '>=', $monthEnd);
                  });
            })
            ->get();

        $totalMonthLeaves = $monthLeaves->count();
        $approvedLeaves = $monthLeaves->where('status', 'approved')->count();
        $pendingLeaves = $monthLeaves->where('status', 'pending')->count();

        // ── PAID LEAVE BALANCE ─────────────────────────────
        // 1.5 paid leaves per month = 18 per year
        $yearStart = Carbon::create($currentYear, 1, 1)->startOfYear();
        $yearEnd = Carbon::create($currentYear, 1, 1)->endOfYear();

        // ── GET ALL APPROVED LEAVE ───────────────────────────
        $alltypeLeave = $this->getAllApprovedLeave($yearStart, $yearEnd, $employee);
        $remainingPaidLeaves = $alltypeLeave['remainingPaidLeaves'];
        $monthPaidLeavesUsed = $alltypeLeave['monthPaidLeavesUsed'];
        $monthPaidLeavesRemaining = $alltypeLeave['monthPaidLeavesRemaining'];
        $allApprovedLeaves = $alltypeLeave['allApprovedLeaves'];
        $totalPaidLeavesAccrued = $alltypeLeave['totalPaidLeavesAccrued'];

        // ── CURRENT MONTH SALARY ───────────────────────────
        $currentMonthPayroll = Payroll::where('employee_id', $employee->id)->where('tenant_id', $tenantId)
            ->where(function($q) use ($currentMonth, $currentYear) 
            { $q->where('year', '>', $currentYear)
                ->orWhere(function($sub) use ($currentMonth, $currentYear) {
                $sub->where('year', $currentYear)
                ->where('month', '>=', $currentMonth);

                });

            })->first();

        $grossSalary = $employee->gross_salary ?? 0;
        if($currentMonthPayroll){
            $grossSalary = $currentMonthPayroll->gross_salary ?? 0;
        }
        $workingDays = Carbon::create($currentYear, $currentMonth, 1)->daysInMonth;
        
        // Only count days where employee has BOTH clocked in AND clocked out
        $monthAttendance = Attendance::where('employee_id', $employee->id)->where('tenant_id', $tenantId)
            ->whereYear('date', $currentYear)
            ->whereMonth('date', $currentMonth)
            ->get();
        $spEmployees = array(1, 2, 15, 38, 35);        
        $fullDays = 0;
        $halfDays = 0;

        foreach ($monthAttendance as $attendance) {
            // Only count if employee has clocked out (attendance is complete)
            if ($attendance->day_in && $attendance->day_out) {
                if ($attendance->status === 'half_day') {
                    $halfDays += 0.5;
                } elseif ($attendance->status === 'present') {
                    $fullDays += 1;
                }
            }
        }

        // Approved leaves also count as full days
        $approvedLeaveDays = Leave::where('employee_id', $employee->id)
            ->where('status', 'approved')
            ->where('tenant_id', $tenantId)
            ->whereIn('type', ['casual','sick','privilege','medical','unpaid','paid'])
            ->whereYear('from_date', $currentYear)
            ->whereMonth('from_date', $currentMonth)
            ->count();
        $compensateLeaveDays = Leave::where('employee_id', $employee->id)
            ->where('status', 'approved')
            ->where('tenant_id', $tenantId)
            ->where('type', 'compensate')
            ->whereYear('from_date', $currentYear)
            ->whereMonth('from_date', $currentMonth)
            ->count();
        $paidLeaveDays = Leave::where('employee_id', $employee->id)
            ->where('status', 'approved')
            ->where('tenant_id', $tenantId)
            ->where('type', 'paid')
            ->whereYear('from_date', $currentYear)
            ->whereMonth('from_date', $currentMonth)
            ->count();
        
       
        // ── PERFORMANCE & KRA ──────────────────────────────
        $kraRecords = Kra::where('employee_id', $employee->id)->where('tenant_id', $tenantId)
            ->with('adminUser')
            ->orderBy('created_at', 'desc')
            ->get();

        $kraStats = [
            'total' => $kraRecords->count(),
            'completed' => $kraRecords->where('status', 'completed')->count(),
            'in_progress' => $kraRecords->where('status', 'in_progress')->count(),
            'pending' => $kraRecords->where('status', 'pending')->count(),
        ];

        // ── ALL ATTENDANCE HISTORY (Selected Month) ─────────
       
        $startDate = Carbon::create($currentYear, $currentMonth, 1)->startOfMonth();
        $endDate   = Carbon::create($currentYear, $currentMonth, 1)->endOfMonth();
        
        // If selected month is current month, set end date to today
        if ($startDate->isCurrentMonth()) {
            $endDate = Carbon::now('Asia/Kolkata');
        }
        $startDate1 = $startDate->format('Y-m-d');        
        $endDate1 = $endDate->format('Y-m-d');
        
        $totalDays = Carbon::parse($startDate1)->diffInDays(Carbon::parse($endDate1)) + 1;
        
        
        $joiningData = AttendanceHelper::dateJoining($employee, $startDate, $endDate, $totalDays);
        $startDate = $joiningData['startDate'];
        $totalDays = $joiningData['empTotalDays'];
        
        $offboarding = Offboarding::where('employee_id', $employee->id)->where('tenant_id', $tenantId)->first();
        if($offboarding){
            $joiningData = AttendanceHelper::getOffboarding($offboarding, $startDate, $endDate, $totalDays);
            $endDate = $joiningData['empEndDate'];
            $totalDays = $joiningData['empTotalDays'];
        }
        
        $monthAttendance = Attendance::where('employee_id', $employee->id)->where('tenant_id', $tenantId)
            ->whereBetween('date', [$startDate, $endDate])
            ->get()
            ->keyBy(function ($item) {
                return $item->date->format('Y-m-d');
            });
       
        $present = $monthAttendance->where('status', 'present')->count();
        $halfday = $monthAttendance->where('status', 'half_day')->count();
        $leave   = $monthAttendance->where('status', 'leave')->count();

        $holidayData  = AttendanceHelper::getHolidays($startDate, $endDate);
        
        $holidayDates = $holidayData['holidayDates'];

        $periodData = AttendanceHelper::getPeriodData($startDate, $endDate, $holidayDates, $monthAttendance);
            
        $week_off = $periodData['week_off'];
        $holiday  = $periodData['holiday'];
        $totalWeekOff  = $periodData['totalWeekOff'];
        $totalHoliday  = $periodData['totalHoliday'];       

        // ✅ NOW correct per employee

        $halfDays = $monthAttendance->where('status', 'half_day')->count();

        $compensate = $monthAttendance
            ->where('status', 'compensate')
            ->count();
        $paidLeave = $monthAttendance
            ->where('status', 'paid')
            ->count();
        $leave = $monthAttendance->whereIn('type', ['unpaid', 'casual', 'sick', 'privilege', 'medical'])->count();

        
        /*** Compensate / Paid*/
        $compensate = $monthAttendance->whereIn('status', ['compensate'])->count();

        /*** Absent  */
        $totalEarnedDays = $present + round($halfDays/2, 1) + $paidLeave + $compensate +  $week_off + $holiday;
    
        $absent = max(0, round($workingDays - $totalEarnedDays, 1));
            
        $totalEarnedDays = ($totalEarnedDays > $workingDays) ? $workingDays : $totalEarnedDays;
        $dailySalary = $workingDays > 0 ? $grossSalary / $workingDays : 0; 
     
        $earnedSalary = $dailySalary * $totalEarnedDays;
        $earnedSalary = ($grossSalary < $earnedSalary ) ? $grossSalary :  $earnedSalary;
    

        $payrollSalary = round((float) $currentMonthPayroll?->net_salary);
        $earnedSalaryRounded = round((float) $earnedSalary);
           
        $netSalary = ($payrollSalary === $earnedSalaryRounded)
            ? '₹' . number_format($currentMonthPayroll?->net_salary, 2)
            : 'Not Yet';

        $isFinal = $currentMonthPayroll?->is_final ?? '0';

        $finalAmount = $currentMonthPayroll?->final_payment ?? 0;    
        
        $salaryInfo = [
            'gross_monthly' => $grossSalary,
            'earned_so_far' => round($earnedSalary, 2),
            'full_days' => $present,
            'half_days' => $halfday,
            'leave_days' => $approvedLeaveDays,
            'total_earned_days' => $totalEarnedDays,
            'daily_salary' => round($dailySalary, 2),
            'total_working_days' => $totalDays,
            'holiday' => $holiday,
            'total_holiday' => $totalHoliday,
            'week_off' => $week_off,    
            'total_week_off' => $totalWeekOff,
            'payroll_status' => $currentMonthPayroll?->status ?? 'Not processed',
            'net_salary' => $netSalary,
            'final_payment' => $finalAmount,
            'is_final' => $isFinal,
        ];
      
        $attendanceStats = [
            'present' => $present,
            'absent' => $absent,
            'leave' => $leave,
            'half_day' => $halfday,
            'holiday' => $totalHoliday,
            'compensate' => $compensate,
            'week_off' => $week_off,
            'total_hours_worked' => round($monthAttendance->sum('total_hours'), 2),
            
        ];

        // ── REJECTED DOCUMENTS COUNT ───────────────────────
        $rejectedDocsCount = \App\Models\Document::where('employee_id', $employee->id)
            ->where('tenant_id', $tenantId)
            ->where('status', \App\Models\Document::STATUS_REJECTED)
            ->whereNull('resubmitted_at')
            ->count();
    

        // ── TODAY VISITS (Filtered) ─────────────────────────
        $visitFromDate = $request->input('visit_from_date');
        $visitToDate = $request->input('visit_to_date');

       
       $visitsQuery = TodayVisit::where('staff_id', $employee->id)->where('tenant_id', $tenantId);

        if ($visitFromDate && $visitToDate) {
            $visitsQuery->whereBetween('created_at', [
                Carbon::parse($visitFromDate)->startOfDay(),
                Carbon::parse($visitToDate)->endOfDay()
            ]);
        } else {
            $visitsQuery->whereYear('created_at', now()->year)
                        ->whereMonth('created_at', now()->month);
        }

        $todayVisits = $visitsQuery->latest()->get();

        // *******Canldender code here start****************
        $isMonthView = true;
 
        // Current selected month
        $currentDate = Carbon::create($currentYear, $currentMonth, 1, 0, 0, 0, 'Asia/Kolkata');
 
        // ✅ fromDate & toDate (calendar ke liye required)
        $fromDate = $currentDate->format('Y-m-d');
        $toDate = $currentDate->copy()->endOfMonth()->format('Y-m-d');
 
        // ✅ Previous Month Links
        $prevMonthDate = $currentDate->copy()->subMonth();
        $prevMonth = $prevMonthDate->format('Y-m-d');
        $prevToDate = $prevMonthDate->copy()->endOfMonth()->format('Y-m-d');
 
        // ✅ Next Month Links
        $nextMonthDate = $currentDate->copy()->addMonth();
        $nextMonth = $nextMonthDate->format('Y-m-d');
        $nextToDate = $nextMonthDate->copy()->endOfMonth()->format('Y-m-d');
 
        // ✅ Month Label (e.g., "April 2026")
        $monthLabel = $currentDate->format('F Y');
 
        // ✅ Period (all dates of month)
        $period = collect();
        for ($i = 1; $i <= $currentDate->daysInMonth; $i++) {
            $period->push(Carbon::create($currentYear, $currentMonth, $i, 0, 0, 0, 'Asia/Kolkata'));
        }
 
        // ✅ Employee Attendance
        $employeeAttendance = Attendance::where('employee_id', $employee->id)
            ->where('tenant_id', $tenantId)
            ->whereBetween('date', [$startDate, $endDate])
            ->get();
 
        // ✅ Employees as Paginator (for calendar compatibility)
       
        $empClone = clone $employee;
        $empClone->setRelation('attendances', $employeeAttendance);
 
        $employees = new LengthAwarePaginator(
            [$empClone], 1, 1, 1,
            ['path' => request()->url(), 'query' => request()->query(), 'pageName' => 'emp_page']
        );
 
        // ✅ Holidays
        $holidays = collect($holidayDates)->map(fn($h) => (object)[
            'from_date' => $h['date'] ?? $h,
            'to_date' => $h['date'] ?? $h,
        ]);
     

            
        // Use the logged-in employee's department for visibility checks.
        $department = Department::where('tenant_id', $tenantId)->find($employee->department_id);
        if (!$department && $employee->department) {
            $department = Department::where('tenant_id', $tenantId)->whereRaw('LOWER(name) = ?', [strtolower($employee->department)])
                ->first();
        }

        $isSalesDepartment = false;
        if (!empty($employee->department)) {
            $isSalesDepartment = strcasecmp(trim($employee->department), 'sales') === 0;
        } elseif ($department) {
            $isSalesDepartment = strcasecmp(trim($department->name), 'sales') === 0;
        }

        // ═══ STAT CARDS DATA CALCULATION ═══════════════════════════
        // Get subordinate IDs for manager-level stats
        $subordinateIds = PermissionHelper::getSubordinateIds($employee->id);
        
        $allowedEmployeeIds = Employee::whereIn('id', array_merge([$employee->id], $subordinateIds))
                            ->where('department_id', $employee->department_id)
                            ->whereIn('status', ['upcoming','probation','active','notice_period'])
                            ->pluck('id')
                            ->toArray();
        $hasSubordinates = count($subordinateIds) > 0;
        
        // 1. LATE LOGINS - Count today's attendance with late check-in for subordinates only khud ka bhi ho raha 
        $lateLoginCount = 0;
        if (!empty($subordinateIds)) {
            $employeeIds = array_merge([$employee->id], $subordinateIds);
            $todayAttendances = Attendance::with(['shiftTime', 'employee.shiftTime'])
                ->where('tenant_id', $tenantId)
                // ->whereIn('employee_id', $subordinateIds)
                 ->whereIn('employee_id',  $allowedEmployeeIds )
                ->whereDate('date', Carbon::today())
                ->whereNotNull('day_in')
                ->get();

            foreach ($todayAttendances as $attendance) {
                $shift = $attendance->shiftTime ?? $attendance->employee?->shiftTime;
                if (!$shift || !$shift->start_time) {
                    continue;
                }

                $lateStart = Carbon::parse($shift->start_time)->format('H:i:s');
                $actualIn = Carbon::parse($attendance->day_in)->format('H:i:s');

                if ($actualIn > $lateStart) {
                    $lateLoginCount++;
                }
            }
        }
        
        // 2. TODAY'S ATTENDANCE - Present count for today (subordinates only + khud ka bhi )
      
        $todayAttendanceCount = Attendance::whereIn('employee_id', $allowedEmployeeIds)
            ->where('tenant_id', $tenantId)
            ->whereDate('date', Carbon::today())
            ->where('status', 'present')
            ->count();
        
        // 3. DISPUTES - Count open/under_review disputes
        $disputeCount = Dispute::where('tenant_id', $tenantId)->whereIn('employee_id', $allowedEmployeeIds)
           // ->whereIn('status', ['open', 'under_review'])
            ->count();
        
        // 4. TICKETS - Count open tickets
          $ticketCount =Ticket::where('tenant_id', $tenantId)->whereIn('created_by_id', $allowedEmployeeIds)
            ->where('status', '!=', 'closed')
            ->whereDate('created_at', Carbon::today())
            ->count();
        
        // 5. TASKS - Count  task assignments
        $taskCount = TaskAssignment::where('tenant_id', $tenantId)->whereIn('employee_id', $allowedEmployeeIds)
            ->whereDate('created_at', Carbon::today())
         ->count();
          
        // 6. LEAVES - Count today's leave requests for this department only
        $leaveCount = Leave::where('tenant_id', $tenantId)->whereIn('employee_id', $allowedEmployeeIds)
            ->whereDate('from_date', '<=', Carbon::today())
            ->whereDate('to_date', '>=', Carbon::today())
            ->whereHas('employee', function ($query) use ($employee) {
                if (!empty($employee->department_id)) {
                    $query->where('department_id', $employee->department_id);
                } elseif (!empty($employee->department)) {
                    $query->whereRaw('LOWER(department) = ?', [strtolower($employee->department)]);
                }
            })
            ->count();
        
        // 7. COMMUNICATIONS - Count broadcasts accessible to manager and team
        $communicationCount = HrBroadcast::where('tenant_id', $tenantId)->where(function($q) use ($allowedEmployeeIds) {
                $q->whereIn('employee_id', $allowedEmployeeIds)
                  ->orWhere(function ($qq) use ($allowedEmployeeIds) {
                      $qq->where('recipient_type', 'all')
                         ->whereHas('reads', function ($r) use ($allowedEmployeeIds) {
                             $r->whereIn('employee_id', $allowedEmployeeIds);
                         });
                  });
            })
            ->count();
        
        // 8. TRAVEL CLAIMS - Count pending travel claims (for sales dept)
        $travelClaimCount = TravelClaim::where('tenant_id', $tenantId)->whereIn('employee_id', $allowedEmployeeIds)
           
           ->whereDate('created_at', Carbon::today())
            ->count();
        
     
        // Prepare stat card data
        $statCards = [
            'total_employees' => [
                'count' => count($allowedEmployeeIds),
                'label' => 'Total Employees',
                'icon' => '👥',                
                'show' => PermissionHelper::checkPermission('employees', 'view'),
                'route' => 'admin.employees.index'
            ],
            'late_logins' => [
                'count' => $lateLoginCount,
                'label' => 'Late Logins',
                'icon' => '👥',
                 'show' => PermissionHelper::checkPermission('attendance', 'view'),
                'route' => 'admin.attendance.late-report'
            ],
            'attendance' => [
                'count' => $todayAttendanceCount,
                'label' => 'Attendance',
                'icon' => '👥',
                'show' => PermissionHelper::checkPermission('attendance', 'view'),
                'route' => 'admin.attendance.index'
            ],
            'dispute_tracker' => [
                'count' => $disputeCount,
                'label' => 'Dispute Tracker',
                'icon' => '🎯',                
                'show' => PermissionHelper::checkPermission('disputes', 'view'),
                'color' => 'blue',
                'route' => 'admin.disputes.index'
            ],
            'tickets' => [
                'count' => $ticketCount,
                'label' => 'Tickets',
                'icon' => '🎫',                
                'show' => PermissionHelper::checkPermission('tickets', 'view'),
                'route' => 'admin.ticket.index'
            ],
            'tasks' => [
                'count' => $taskCount,
                'label' => 'Tasks',
                'icon' => '✓',
                'show' => PermissionHelper::checkPermission('tasks', 'view'),
                'route' => 'admin.tasksPerformance.index'
            ],
            'leaves' => [
                'count' => $leaveCount,
                'label' => 'Leaves',
                'icon' => '✅',
                'show' => PermissionHelper::checkPermission('leaves-applications', 'view'),
                'color' => 'green',
                'route' => 'admin.leavePerformance.index'
            ],
            'communication' => [
                'count' => $communicationCount,
                'label' => 'Communication',
                'icon' => '⚠️',
                
                 'show' => PermissionHelper::checkPermission('communication', 'view'),
                'color' => 'red',
                'route' => 'admin.communication.index'
            ],
            'travel_claims' => [
                'count' => $travelClaimCount,
                'label' => 'Travel Claims',
                'icon' => '👥',
                'show' => $isSalesDepartment,
                'route' => 'admin.payroll.ta'
            ],
        ];

        // *****************sale only*************
        $departmentName = 'SALES';
        $department = Department::where('tenant_id', $tenantId)->whereRaw('LOWER(name) = ?', [strtolower($departmentName)])->first();

        $canViewVisits = false;

        // Condition 1: Sales department employee
        if ($department && $employee && $employee->department_id == $department->id) {
            $canViewVisits = true;
        }

        // Condition 2: Permission hai
        if (PermissionHelper::checkPermission('visits', 'view')) {
            $canViewVisits = true;
        }    
        

        $leaveTracker = LeaveTracker::where('employee_id', $employee->id)
                    ->where('tenant_id', $tenantId)
                    ->first();
      
        $totalPaidLeaves = $leaveTracker?->total_entitled ?? 0;
        $paidLeavesUsed = $leaveTracker?->used ?? 0;
       
        $paidLeavesRemaining = $leaveTracker?->balance ?? 0;

        // Fetch active clients for tenant
        $clients = Client::with('city')->where('tenant_id', $tenantId)
            ->where('status', 'active')
            ->orderBy('shop_name', 'asc')
            ->get(['id', 'city_id', 'shop_name', 'full_name', 'mobile']);

        //**************calender code end here******************* */
        
        return [
            'employee' => $employee, 'todayAttendance' => $todayAttendance, 'todayStats' => $todayStats,
            'totalMonthLeaves' => $totalMonthLeaves, 'approvedLeaves' => $approvedLeaves, 'pendingLeaves' => $pendingLeaves,
            'totalPaidLeavesAccrued' => $totalPaidLeavesAccrued, 'allApprovedLeaves' => $allApprovedLeaves,
            'compensateLeaveDays' => $compensateLeaveDays, 'remainingPaidLeaves' => $remainingPaidLeaves,
            'monthPaidLeavesUsed' => $monthPaidLeavesUsed, 'monthPaidLeavesRemaining' => $monthPaidLeavesRemaining,
            'salaryInfo' => $salaryInfo, 'kraRecords' => $kraRecords, 'kraStats' => $kraStats, 'monthAttendance' => $monthAttendance,
            'attendanceStats' => $attendanceStats, 'currentMonth' => $currentMonth, 'currentYear' => $currentYear,
            'rejectedDocsCount' => $rejectedDocsCount, 'startDate' => $startDate, 'endDate' => $endDate,
            'todayVisits' => $todayVisits, 'visitFromDate' => $visitFromDate, 'visitToDate' => $visitToDate,
            'department' => $department, 'isTodayHoliday' => $isTodayHoliday,
            // 🆕 Calendar ke liye naye variablesss
            'isMonthView' => $isMonthView, 'fromDate' => $fromDate, 'toDate' => $toDate, 'prevMonth' => $prevMonth,
            'prevToDate' => $prevToDate, 'nextMonth' => $nextMonth, 'nextToDate' => $nextToDate, 'monthLabel' => $monthLabel,
            'period' => $period, 'employees' => $employees, 'holidays' => $holidays,  'spEmployees' => $spEmployees,
            'statCards' => $statCards, 'hasSubordinates' => $hasSubordinates,
            'canViewVisits' => $canViewVisits, 'startTime' => $startTime,'endTime' => $endTime,'totalPaidLeaves' => $totalPaidLeaves,
            'paidLeavesUsed' => $paidLeavesUsed,'paidLeavesRemaining' => $paidLeavesRemaining,
            'clients' => $clients,
        ];
        
       
    }
    
    

    /*************************** Employee *************************/ 
    public function getEmployee($user){

        $tenantId = getTenantId(); 
         $employee = Employee::find(session('employee_id'));
        
        // If not in session, try to find by user attributes
        if (!$employee) {
            if ($user->email) {
                $employee = Employee::where('email', $user->email)->where('tenant_id', $tenantId)->first();
            }
            
            if (!$employee && $user->employee_code) {
                $employee = Employee::where('employee_code', $user->employee_code)->where('tenant_id', $tenantId)->first();
            }
            
            if (!$employee && $user->mobile) {
                $cleanMobile = preg_replace('/[^0-9]/', '', $user->mobile);
                if ($cleanMobile) {
                    $employee = Employee::where('tenant_id', $tenantId)->whereRaw("REPLACE(REPLACE(phone, '-', ''), ' ', '') LIKE ?", ["%{$cleanMobile}%"])->first();
                }
            }
        }
          // Store in session for future requests
        if ($employee) {
            session(['employee_id' => $employee->id]);
        }

        return $employee;
    }

    /*************************** Today Attendance *************************/ 
    public function getTodayAttendance($employee, $today)
    {
        $tenantId = getTenantId(); 
        $todayAttendance = Attendance::with('breaks')->where('employee_id', $employee->id)
            ->where('tenant_id', $tenantId)
            ->whereDate('date', $today)
            ->first();

        // Check if there's an active open break
        $isOnBreak = false;
        $totalBreakSeconds = 0;
        
        if ($todayAttendance) {
            $isOnBreak = $todayAttendance->breaks()->whereNull('break_end')->exists();
            
            foreach($todayAttendance->breaks as $break) {
                if ($break->break_start) {
                    $end = $break->break_end ?? \Carbon\Carbon::now('Asia/Kolkata');
                    $totalBreakSeconds += $break->break_start->diffInSeconds($end);
                }
            }
        }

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

        $totalHours = round($todayAttendance?->total_hours ?? 0, 2);
        if ($todayAttendance && $todayAttendance->day_in && !$todayAttendance->day_out) {
            $now = \Carbon\Carbon::now('Asia/Kolkata');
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
        return array(
            'todayAttendance' => $todayAttendance,
            'todayStats' => $todayStats
        );
    }

    /*************************** Approved Leave *************************/ 
    public function getAllApprovedLeave($yearStart, $yearEnd, $employee)
    {  
        $tenantId = getTenantId(); 
        $paidLeavesPerMonth = 0;
        $totalPaidLeavesAccrued = 0; 
        $allApprovedLeaves = $remainingPaidLeaves = $monthPaidLeavesUsed = $monthPaidLeavesRemaining = 0;
        
        if($employee->status == 'active') {
            // $paidLeavesPerMonth = 1.5;
              $paidLeavesPerMonth =getTenantPaidLeave();
              
            $totalPaidLeavesAccrued = $paidLeavesPerMonth * 12; // 18 per year
            $today = Carbon::today();

            if ($yearEnd->gt($today)) {
                $yearEnd = $today;
            }
            $allApprovedLeaves = Leave::where('employee_id', $employee->id)->where('tenant_id', $tenantId)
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
                ->count();
            
            $remainingPaidLeaves = max(0, $totalPaidLeavesAccrued - $allApprovedLeaves);
            $monthPaidLeavesUsed = $allApprovedLeaves;
            $monthPaidLeavesRemaining = max(0, $paidLeavesPerMonth - $monthPaidLeavesUsed);
        }
        return array(
            'remainingPaidLeaves' => $remainingPaidLeaves,
            'monthPaidLeavesUsed' => $monthPaidLeavesUsed,
            'monthPaidLeavesRemaining' => $monthPaidLeavesRemaining,
            'allApprovedLeaves' => $allApprovedLeaves,
            'paidLeavesPerMonth' => $paidLeavesPerMonth,
            'totalPaidLeavesAccrued' => $totalPaidLeavesAccrued,
        );
    }
    
    /*************************** END *************************/ 


}