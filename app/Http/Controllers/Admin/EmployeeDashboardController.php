<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Leave;
use App\Models\Payroll;
use App\Models\LeaveTracker;
use App\Models\Kra;
use App\Models\Employee;
use App\Models\Dispute;
use App\Models\Ticket;
use App\Models\Task;
use App\Models\TaskAssignment;
use App\Models\TravelClaim;
use App\Models\TodayVisit;
use App\Models\Client;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;

use App\Models\Department;
use App\Models\HrBroadcast;
use App\Models\HrBroadcastRead;
use App\Models\Holiday;
use App\Models\Offboarding;
use App\Models\AdminUser;
use App\Models\ModuleRolePermission;
use App\Models\EmployeeBreak;
use App\Models\Tenant;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Helpers\AttendanceHelper;
use App\Helpers\PermissionHelper;
use App\Repositories\Employee\EmployeeDashboardRepositoryInterface;

use App\Repositories\Employee\EmpAttendanceRepositoryInterface;

use App\Repositories\Admin\WhatsAppReporitoryInterface;
use App\Repositories\Admin\ActionTrailRepositoryInterface;

class EmployeeDashboardController extends Controller
{
    /**
     * Check module permission
     */
    private function checkPermission($permission)
    {
        $user = auth()->user();

        // Super admin bypass
        if ($user->role_id == 1) {
            return true;
        }

        $modulePermission = ModuleRolePermission::where('employee_id', $user->id)
            ->where('module_name', 'disputes')
            ->first();

        if (!$modulePermission) {
            return false;
        }

        return $modulePermission->$permission == 1;
    } 
    /**
     * Display employee personalized dashboard
     */

    
    public function __construct(
        private WhatsAppReporitoryInterface $whatsAppReporitory,
        private EmployeeDashboardRepositoryInterface $dashboardRepo,
        protected  ActionTrailRepositoryInterface $actionTrailRepository,
        protected EmpAttendanceRepositoryInterface $attendance
    ) {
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
    
    public function index(Request $request)
    {
        // Set timezone to IST for all operations in this controller
        config(['app.timezone' => 'Asia/Kolkata']);
        date_default_timezone_set('Asia/Kolkata');
        $isTodayHoliday = AttendanceHelper::isTodayHoliday();
        $user = Auth::user();
        $tenantId = getTenantId();
        
        // if ($user->isSuperAdmin()) {
        //     return redirect()->route('admin.dashboard')
        //         ->with('error', 'Please use the admin dashboard.');
        // }
        // Get employee from session first, then try to find by user fields
        $employee = $this->getEmployee($user);

        $employee->load('shiftTime');

         $startTime = $employee->shiftTime?->start_time;
         $endTime   = $employee->shiftTime?->end_time;
                
        // if (!$employee) {
        //     return redirect()->route('admin.dashboard')->with('error', 'Employee record not found. Please contact administrator.');
        // }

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
        // $currentMonthPayroll = Payroll::where('employee_id', $employee->id)
        //     ->where('month', $currentMonth)
        //     ->where('year', $currentYear)
        //     ->first();
        $currentMonthPayroll = Payroll::where('employee_id', $employee->id)->where('tenant_id', $tenantId)
                            ->where(function($q) use ($currentMonth, $currentYear) 
                            { $q->where('year', '>', $currentYear)
                              ->orWhere(function($sub) use ($currentMonth, $currentYear) {
                                $sub->where('year', $currentYear)
                                ->where('month', '>=', $currentMonth);

                                });

                            })
                             ->first();

           

        $grossSalary = $employee->gross_salary ?? 0;
        if($currentMonthPayroll){
            $grossSalary = $currentMonthPayroll->gross_salary ?? 0;
        }
        $workingDays = Carbon::create($currentYear, $currentMonth, 1)->daysInMonth;
        
        // Calculate earned salary based on attendance
        // Only count days where employee has BOTH clocked in AND clocked out
        $monthAttendance = Attendance::where('employee_id', $employee->id)->where('tenant_id', $tenantId)
            ->whereYear('date', $currentYear)
            ->whereMonth('date', $currentMonth)
            ->get();
        $spEmployees = array(1, 2);        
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

        // $subordinateIds = PermissionHelper::getSubordinateIds($employee->id);
        // $totalEmployees = 1 + count($subordinateIds);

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
     
        // $departmentName = 'SALES';

        // $department = Department::whereRaw('LOWER(name) = ?', [strtolower($departmentName)])
        //     ->first();

            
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


            //permission check for manager level stats

              // ═══ STAT CARDS DATA CALCULATION ═══════════════════════════
        // Get subordinate IDs for manager-level stats
        $subordinateIds = PermissionHelper::getSubordinateIds($employee->id);
        // $allowedEmployeeIds = array_merge([$employee->id], $subordinateIds);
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
       // $todayAttendanceCount = Attendance::whereIn('employee_id', $subordinateIds)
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
           // ->where('status', 'active')
            ->count();
        
        // 8. TRAVEL CLAIMS - Count pending travel claims (for sales dept)
        $travelClaimCount = TravelClaim::where('tenant_id', $tenantId)->whereIn('employee_id', $allowedEmployeeIds)
           // ->where('status', TravelClaim::STATUS_PENDING)
           ->whereDate('created_at', Carbon::today())
            ->count();
        
     
        // Prepare stat card data
        $statCards = [
            'total_employees' => [
                'count' => count($allowedEmployeeIds),
                'label' => 'Total Employees',
                'icon' => '👥',
                // 'show' => true,
                'show' => PermissionHelper::checkPermission('employees', 'view'),
                'route' => 'admin.employees.index'
            ],
            'late_logins' => [
                'count' => $lateLoginCount,
                'label' => 'Late Logins',
                'icon' => '👥',
                //  'show' => true,
                 'show' => PermissionHelper::checkPermission('attendance', 'view'),
                'route' => 'admin.attendance.late-report'
            ],
            'attendance' => [
                'count' => $todayAttendanceCount,
                'label' => 'Attendance',
                'icon' => '👥',
                //  'show' => true,
                'show' => PermissionHelper::checkPermission('attendance', 'view'),
                'route' => 'admin.attendance.index'
            ],
            'dispute_tracker' => [
                'count' => $disputeCount,
                'label' => 'Dispute Tracker',
                'icon' => '🎯',
                // 'show' => true,
                 'show' => PermissionHelper::checkPermission('disputes', 'view'),
                'color' => 'blue',
                'route' => 'admin.disputes.index'
            ],
            'tickets' => [
                'count' => $ticketCount,
                'label' => 'Tickets',
                'icon' => '🎫',
                // 'show' => true,
                 'show' => PermissionHelper::checkPermission('tickets', 'view'),
                'route' => 'admin.ticket.index'
            ],
            'tasks' => [
                'count' => $taskCount,
                'label' => 'Tasks',
                'icon' => '✓',
                // 'show' => true,
                  'show' => PermissionHelper::checkPermission('tasks', 'view'),
                'route' => 'admin.tasksPerformance.index'
            ],
            'leaves' => [
                'count' => $leaveCount,
                'label' => 'Leaves',
                'icon' => '✅',
                // 'show' => true,
                'show' => PermissionHelper::checkPermission('leaves-applications', 'view'),
                'color' => 'green',
                // 'route' => 'admin.attendance.leaves'
                'route' => 'admin.leavePerformance.index'
            ],
            'communication' => [
                'count' => $communicationCount,
                'label' => 'Communication',
                'icon' => '⚠️',
                // 'show' => true,
                 'show' => PermissionHelper::checkPermission('communication', 'view'),
                'color' => 'red',
                'route' => 'admin.communication.index'
            ],
            'travel_claims' => [
                'count' => $travelClaimCount,
                'label' => 'Travel Claims',
                'icon' => '👥',
                // 'show' => $department && $department->name === 'SALES',
                'show' => $isSalesDepartment,
                'route' => 'admin.payroll.ta'
            ],
        ];

        // *****************sale only*************
        // $departmentName = 'SALES';

        // $department = Department::whereRaw('LOWER(name) = ?', [strtolower($departmentName)])
        //     ->first();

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
        


        //dahboard count paid leave new 
        // Total Paid Leave configured for tenant (e.g. 18)
        /*$totalPaidLeaves = (float) getTenantPaidLeave();

        // Paid Leaves Used (approved paid leaves)
        $paidLeavesUsed = Leave::where('employee_id', $employee->id)
            ->where('tenant_id', $tenantId)
            ->where('status', 'approved')
            ->where('type', 'paid')
            ->count();

        Remaining Paid Leaves
       $paidLeavesRemaining = max(0, $totalPaidLeaves - $paidLeavesUsed);*/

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
        
        return view('admin.employee-dashboard', compact(
            'employee',
            'todayAttendance',
            'todayStats',
            'totalMonthLeaves',
            'approvedLeaves',
            'pendingLeaves',
            'totalPaidLeavesAccrued',
            'allApprovedLeaves',
            'compensateLeaveDays',
            'remainingPaidLeaves',
            'monthPaidLeavesUsed',
            'monthPaidLeavesRemaining',
            'salaryInfo',
          
            'kraRecords',
            'kraStats',
            'monthAttendance',
            'attendanceStats',
            'currentMonth',
            'currentYear',
            'rejectedDocsCount','startDate', 'endDate', 'todayVisits',
            'visitFromDate', 'visitToDate','department','isTodayHoliday',
            // 🆕 Calendar ke liye naye variablesss
            'isMonthView',
            'fromDate', 'toDate',
            'prevMonth', 'prevToDate',
            'nextMonth', 'nextToDate',
            'monthLabel',
            'period',
            'employees',
            'holidays',
            'spEmployees',
             'statCards', 'hasSubordinates','canViewVisits', 'startTime','endTime','totalPaidLeaves','paidLeavesUsed','paidLeavesRemaining',
             'clients',
        ));
    }


  


    // public function index_repo(Request $request)
    // {
    //     $user = Auth::user();

    //     if ($user->isSuperAdmin()) {
    //         return redirect()->route('admin.dashboard')
    //             ->with('error', 'Please use the admin dashboard.');
    //     }

    //     $employee = $this->getEmployee($user);
    
    //     if (!$employee) {
    //         return redirect()->route('admin.dashboard')
    //             ->with('error', 'Employee record not found. Please contact administrator.');
    //     }

    //     // 📦 Repository se sab data array me
    //     $viewData = $this->dashboardRepo->getDashboardData($employee, $request);

    //     // ✅ Agar koi extra variable add karna ho to array_merge use karein
    //     $viewData = array_merge($viewData, [
    //         // Example: 'extra_var' => $someValue,
    //     ]);

    //     // ✅ Direct array pass karein - blade me sab variables available honge
    //     return view('admin.employee-dashboard', $viewData);
    // }

    private function getEmployeeUser($user)
    {
        // Aapka existing logic - session/database se employee fetch
        return $user->employee ?? null;
    }


     
    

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


    public function getHolidays($startDate, $endDate)
    {   
        $tenantId = getTenantId(); 
        $holidays = Holiday::where('tenant_id', $tenantId)->where(function ($q) use ($startDate, $endDate) {
            $q->whereBetween('from_date', [$startDate, $endDate])
            ->orWhereBetween('to_date', [$startDate, $endDate]);
        })->get();

        $holidayDates = [];
        $totalHoliday = count($holidays);
        foreach ($holidays as $holiday) {
            $period = CarbonPeriod::create($holiday->from_date, $holiday->to_date);
            foreach ($period as $date) {
                $holidayDates[] = $date->format('Y-m-d');
            }
        }

        $holidayDates = array_unique($holidayDates);
        return array(
            'holidayDates' => $holidayDates,
            'totalHoliday' => $totalHoliday,
        );
    }

    public function getPeriodData($startDate, $endDate, $holidayDates, $monthAttendance)
    {
        $period = CarbonPeriod::create($startDate, $endDate);

        $week_off = 0;
        $holiday  = 0;
        $totalWeekOff = 0;
        foreach ($period as $date) {
            $key = $date->format('Y-m-d');

            $isSunday  = $date->isSunday();
            $isHoliday = in_array($key, $holidayDates);

            $attendance = $monthAttendance[$key] ?? null;

            $status = $attendance->status ?? null;

            $workedFull = in_array($status, ['present', 'paid']);
            $workedHalf = $status === 'half_day';

            // Count total Sundays
            if ($isSunday) {
                $totalWeekOff++;
            }

            /**
             * Priority:
             * 1. Holiday
             * 2. Sunday
             * (Avoid double counting)
             */

            // ===== HOLIDAY =====
            if ($isHoliday) {
                if ($workedFull) {
                    // worked → no holiday
                } elseif ($workedHalf) {
                    $holiday += 0.5;
                } else {
                    $holiday += 1;
                }
                continue; // 🔥 prevents Sunday double count
            }

            // ===== SUNDAY =====
            if ($isSunday) {
                if ($workedFull) {
                    // worked → no week off
                } elseif ($workedHalf) {
                    $week_off += 0.5;
                } else {
                    $week_off += 1;
                }
            }
        }

        return array(
            'totalWeekOff' => $totalWeekOff,
            'week_off' => $week_off,
            'holiday' => $holiday,
        );
    }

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

   



    public function clockIn(Request $request)
    {
        try {
            $tenantId = getTenantId();


            $request->validate([
                'selfie_data' => 'required|string|min:1000',
                'location' => 'required|string|min:5',
            ]);
            Log::info('ClockIn started', [
                'employee_id' => session('employee_id'),
                'has_selfie' => $request->has('selfie_data'),
            ]);

            $employeeId = session('employee_id');
            $employee = Employee::where('tenant_id', $tenantId)->find($employeeId);
            
            if (!$employee) {
                $user = Auth::user();
                $employee = $this->findEmployeeByUser($user);
            }

            if (!$employee) {
                Log::warning('Employee not found in clockIn', [
                    'employee_id' => $employeeId
                ]);
                return back()->with('error', 'Employee record not found.');
            }

            $now = Carbon::now('Asia/Kolkata');

            // ── SELFIE UPLOAD (AWS STYLE) ─────────────────────────
            $selfiePath = null;
            $selfieData = $request->input('selfie_data');

            if ($selfieData && str_starts_with($selfieData, 'data:image')) {

                try {

                    Log::info('Processing selfie upload', [
                        'employee_id' => $employee->id
                    ]);

                    $base64 = preg_replace('/^data:image\/\w+;base64,/', '', $selfieData);
                    $decoded = base64_decode($base64);

                    $filename = 'attendance-selfies/' . uniqid() . '_emp_' . $employee->id . '.jpg';

                    Log::info('Uploading selfie to S3', [
                        'path' => $filename
                    ]);

                    Storage::disk('s3')->put(
                        $filename,
                        $decoded,
                        ['visibility' => 'public']
                    );

                    $selfiePath = $filename;

                    Log::info('Selfie uploaded successfully', [
                        'path' => $filename
                    ]);

                } catch (\Exception $e) {

                    Log::error('Selfie upload failed during clock-in', [
                        'employee_id' => $employee->id,
                        'error' => $e->getMessage(),
                    ]);
                }
            } else {
                Log::warning('No selfie data received in clock-in');
            }

            
            // ─────────────────────────────────────────────────────
            $this->attendance->store($request, $employee->id, $employee->shift_time_id, $selfiePath);

            // $tenantId = getTenantId();

            // $attendance = Attendance::firstOrCreate(
            //     ['employee_id' => $employee->id, 'date' => $now->toDateString(), 'tenant_id' => $tenantId],
            //     [
            //         'day_in'            => $now,
            //         'clock_in_location' => $request->input('location'),
            //         'login_selfie'      => $selfiePath,
            //         'status'            => 'present',
            //         'marked_by'         => Auth::id(),
            //         'shift_time_id'     => $employee->shift_time_id,
            //     ]
            // );

            // if (!$attendance->wasRecentlyCreated && !$attendance->day_in) {
            //     $attendance->update([
            //         'day_in'            => $now,
            //         'clock_in_location' => $request->input('location'),
            //         'login_selfie'      => $selfiePath,
            //         'shift_time_id'     => $employee->shift_time_id,
            //     ]);

            //      $this->actionTrailRepository->storeActionTrail([
            //         'table_name'   => 'attendances',
            //         'tenant_id'    => $tenantId,
            //         'reference_id' => $attendance->id,
            //         'action'       => 'check-in-edit',
            //         'details'      => $attendance->toArray(),
            //     ]);
            // } else {
            //      $this->actionTrailRepository->storeActionTrail([
            //         'table_name'   => 'attendances',
            //         'tenant_id'    => $tenantId,
            //         'reference_id' => $attendance->id,
            //         'action'       => 'check-in',
            //         'details'      => $attendance->toArray(),
            //     ]);
            // }

            // Log::info('Clock-in success', [
            //     'employee_id' => $employee->id,
            //     'time' => $now->format('H:i:s'),
            //     'location' => $request->input('location'),
            //     'selfie' => $selfiePath
            // ]);

            return back()->with('success', 'Clocked in at ' . $now->format('h:i A'));

        } catch (\Exception $e) {

            Log::error('Error in clockIn()', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return back()->with('error', 'Something went wrong during clock-in.');
        }
    }
    /**
     * Attendance clock-out (logout)
     */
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

        return back()->with('success', 'Clocked out at ' . $now->format('h:i A'));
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

    /**
     * Start break (supports multiple breaks per day)
     */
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

        return back()->with('success', 'Break started at ' . $now->format('h:i A'));
    }

    /**
     * End break (ends the latest open break)
     */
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

        return back()->with('success', 'Break ended at ' . $now->format('h:i A') . ' (Duration: ' . $openBreak->formatted_duration . ')');
    }

    /**
     * View attendance history for all months
     */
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

        return view('admin.employee-attendance-history', compact(
            'employee', 'attendance', 'salaryHistory', 'month', 'year'
        ));
    }

    /**
     * Display employee leave applications
     */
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

        return view('staff.leaves.index', compact('leaves', 'leaveTypes', 'employee' ,'paid_leave_remaining','max_apply_leave'));
       

    }

    /**
     * Submit a new leave application
     */
    public function applyLeave(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|in:casual,sick,privilege,medical,unpaid,compensate,paid,halfday_paid,halfday_unpaid',
            'from_date' => 'required|date',
            'to_date' => 'required|date|after_or_equal:from_date',
            'reason' => 'required|string|max:1000',
        ]);
        $tenantId = getTenantId();
       
        $user = Auth::user();  

        $employee = Employee::where('email', $user->email)->where('tenant_id', $tenantId)->first();
        
        if (!$employee) {
            return back()->withErrors(['error' => 'Employee record not found.']);
        }

           session(['employee_id' => $employee->id]);

        $from = Carbon::parse($validated['from_date']);
        $to = Carbon::parse($validated['to_date']);
        $days = $from->diffInDays($to) + 1;

        // added by p start
        
           // Fetch pending paid leave from leave_trackers table
            $leaveTracker = LeaveTracker::where('employee_id', $employee->id)->where('tenant_id', $tenantId)->first();

            $paid_leave_remaining = $leaveTracker->balance ?? 0;

            // ✅ First check sufficient balance
             if ($validated['type'] === 'paid' && $days > $paid_leave_remaining) {
                
                return back()->withErrors([
                    'leave_error' => 'You have not sufficient leave balance.'
                ])->withInput();
            }

              //  Paid leave limit check
                // $max_apply_leave = 3;

                $tenant = Tenant::find($tenantId);

                $max_apply_leave = $tenant->max_paid_leave_apply;

            if ($validated['type'] === 'paid' && $days > $max_apply_leave) {
                return back()->withErrors([
                    'leave_error' => "You cannot apply more than {$max_apply_leave} paid leave days."
                ])->withInput();
            }

                //  Existing confirmation month logic (as it is)


            //  Paid leave restriction (confirmation month block)
            if (in_array($validated['type'], ['paid','halfday_paid']) && !empty($employee->confirmed_at)) {
                $confirmMonth = \Carbon\Carbon::parse($employee->confirmed_at)->format('Y-m');
                $period = \Carbon\CarbonPeriod::create($validated['from_date'], $validated['to_date']);

                foreach ($period as $date) {
                    if ($date->format('Y-m') === $confirmMonth) {
                        return back()->withErrors([
                            'leave_error' => 'Paid leave cannot be applied in your confirmation month.'
                        ])->withInput();
                    }
                }
            }
            // added by p end
        $leave = Leave::create([
            'employee_id' => $employee->id,
            'tenant_id' => $tenantId,
            'type' => $validated['type'],
            'from_date' => $validated['from_date'],
            'to_date' => $validated['to_date'],
            'days' => $days,
            'reason' => $validated['reason'],
            'status' => 'pending',
        ]);

        $this->actionTrailRepository->storeActionTrail([
            'table_name'   => 'leaves',
            'tenant_id'    => $tenantId,
            'reference_id' => $leave->id,
            'action'       => 'add',
            'details'      => $leave->toArray(),
        ]);

        return redirect()->route('staff.leaves.index')
            ->with('success', 'Leave application submitted successfully.');
    }


    // public function myLeaves()
    // {
    //         //   echo "helllllll";
    //         //     die;

    //         $user = Auth::user();
    //         // Get employee from session or user attributes
    //         $employee = Employee::find(session('employee_id'));
            
    //         if (!$employee) {
    //             if ($user->email) {
    //                 $employee = Employee::where('email', $user->email)->first();
    //             }
                
    //             if (!$employee) {
    //                 return redirect()->route('staff.dashboard')
    //                     ->with('error', 'Employee record not found.');
    //             }
                
    //             session(['employee_id' => $employee->id]);
    //         } 

    //         //addedcode by p   
    //         $leaveTypes = ["casual", "sick", "privilege", "medical", "paid", "unpaid","compensate","halfday_paid", "halfday_unpaid"];

    //         if ($employee->status === 'probation') {
    //             // remove 'paid'
        
    //             $leaveTypes = array_diff($leaveTypes, ['paid', 'halfday_paid']);
    //             // optional: reindex array
    //             $leaveTypes = array_values($leaveTypes);
    //         }

            
    //         // Default value
    //     $paid_leave_remaining = 0;


    //         // Fetch pending paid leave from leave_trackers table
    //         // $leaveTracker = LeaveTracker::where('employee_id', $employee->id)->first();

    
    //         // // If record exists then assign pending column value
    //         // if ($leaveTracker) {
    //         //     $paid_leave_remaining = $leaveTracker->balance ?? 0;
    //         // }


    //         //  if (
    //         //     Carbon::parse($employee->confirmed_at)->format('Y-m') === now()->format('Y-m')
    //         // ) {
    //         //     $paid_leave_remaining = $leaveTracker->balance ?? 0;
    //         // }

    //         //    $paid_leave_remaining;
    //         // //  Hide paid leave if balance finished
    //         // if ($paid_leave_remaining <= 0 ) {

    //         //     $leaveTypes = array_diff($leaveTypes, ['paid','halfday_paid']);
    //         //     $leaveTypes = array_values($leaveTypes);
    //         // }

    //         // added code by p end

    //         $leaves = Leave::where('employee_id', $employee->id)
    //             ->with('approver')
    //             ->latest()
    //             ->paginate(20);

    //         return view('staff.leaves.index', compact('leaves', 'leaveTypes', 'employee' ,'paid_leave_remaining'));
        
    // }

    // /**
    //  * Submit a new leave application
    //  */
    // public function applyLeave(Request $request)
    // {
    //     $validated = $request->validate([
    //         'type' => 'required|in:casual,sick,privilege,medical,unpaid,compensate,paid,halfday_paid,halfday_unpaid',
    //         'from_date' => 'required|date',
    //         'to_date' => 'required|date|after_or_equal:from_date',
    //         'reason' => 'required|string|max:1000',
    //     ]);

    //       $user = auth()->user();

    //     $employee = Employee::find(session('employee_id'));
        
    //     if (!$employee) {
    //         return back()->withErrors(['error' => 'Employee record not found.']);
    //     }

    //        session(['employee_id' => $employee->id]);

    //     $from = Carbon::parse($validated['from_date']);
    //     $to = Carbon::parse($validated['to_date']);
    //     $days = $from->diffInDays($to) + 1;

    //     // added by p start
        
    //        // Fetch pending paid leave from leave_trackers table
    //         // $leaveTracker = LeaveTracker::where('employee_id', $employee->id)->first();

    //         // $paid_leave_remaining = $leaveTracker->balance ?? 0;

    //         // // ✅ First check sufficient balance
    //         //  if ($validated['type'] === 'paid' && $days > $paid_leave_remaining) {
                
    //         //     return back()->withErrors([
    //         //         'leave_error' => 'You have not sufficient leave balance.'
    //         //     ])->withInput();
    //         // }


    //         //   //  Paid leave limit check
    //              $max_apply_leave = 3;

    //             if ($validated['type'] === 'paid' && $days > $max_apply_leave) {
    //                 return back()->withErrors([
    //                     'leave_error' => "You cannot apply more than {$max_apply_leave} paid leave days."
    //                 ])->withInput();
    //             }

    //             //  Existing confirmation month logic (as it is)


    //         //  Paid leave restriction (confirmation month block)
    //         if (in_array($validated['type'], ['paid','halfday_paid']) && !empty($employee->confirmed_at)) {
    //             $confirmMonth = \Carbon\Carbon::parse($employee->confirmed_at)->format('Y-m');
    //             $period = \Carbon\CarbonPeriod::create($validated['from_date'], $validated['to_date']);

    //             foreach ($period as $date) {
    //                 if ($date->format('Y-m') === $confirmMonth) {
    //                     return back()->withErrors([
    //                         'leave_error' => 'Paid leave cannot be applied in your confirmation month.'
    //                     ])->withInput();
    //                 }
    //             }
    //         }
    //         // added by p end
    //     Leave::create([
    //         'employee_id' => $employee->id,
    //         'type' => $validated['type'],
    //         'from_date' => $validated['from_date'],
    //         'to_date' => $validated['to_date'],
    //         'days' => $days,
    //         'reason' => $validated['reason'],
    //         'status' => 'pending',
    //     ]);

    //     return redirect()->route('staff.leaves.index')
    //         ->with('success', 'Leave application submitted successfully.');
    // }

    /**
     * Cancel a pending leave application
     */
    public function cancelLeave(Leave $leave)
    {
        $tenantId = getTenantId();
        $user = Auth::user();  
       
        $employee = Employee::where('email', $user->email)->where('tenant_id', $tenantId)->first();
        
        if (!$employee || $leave->employee_id !== $employee->id) {
            abort(403, 'Unauthorized action.');
        }

        if ($leave->status !== 'pending') {
            return back()->withErrors(['error' => 'Only pending leaves can be cancelled.']);
        }

        $leave->update(['status' => 'cancelled']);

         $this->actionTrailRepository->storeActionTrail([
            'table_name'   => 'leaves',
            'tenant_id'    => $tenantId,
            'reference_id' => $leave->id,
            'action'       => 'cancel',
            'details'      => $leave->toArray(),
        ]);
        return redirect()->route('staff.leaves.index')
            ->with('success', 'Leave application cancelled successfully.');
    }

    /**
     * Display employee's dispute register
     */
    public function myDisputes()
    {
        $tenantId = getTenantId();
        $user = Auth::user();
        
        // Get employee from session or user attributes
        $employee = Employee::where('email', $user->email)->where('tenant_id', $tenantId)->first();
        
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

        $disputes = Dispute::where('employee_id', $employee->id)
            ->where('tenant_id', $tenantId)
            ->with('assignee')
            ->latest('raised_at')
            ->paginate(20);

        //     $modulePermission = \App\Models\ModuleRolePermission::where('employee_id', $user->id)
        // ->where('module_name', 'disputes')
        // ->first();
        $modulePermission = PermissionHelper::getModule('disputes');
 

        return view('staff.disputes.index', compact('disputes','modulePermission'));
    }

    /**
     * Submit a new dispute
     */
    public function submitDispute(Request $request)
    {    
        $validated = $request->validate([
            'subject' => 'required|string|max:200',
            'type' => 'required|in:salary,conduct,posh,fnf,general',
            'description' => 'required|string|max:2000',
        ]);
        $user = Auth::user();  

        $tenantId = getTenantId();    
        $employee = Employee::where('email', $user->email)->where('tenant_id', $tenantId)->first();
        
        if (!$employee) {
            return back()->withErrors(['error' => 'Employee record not found.']);
        }

        $dispute = Dispute::create([
            'tenant_id' => $tenantId,
            'employee_id' => $employee->id,
            'subject' => $validated['subject'],
            'type' => $validated['type'],
            'description' => $validated['description'],
            'status' => 'open',
            'raised_at' => now(),
        ]);

        $this->actionTrailRepository->storeActionTrail([
            'table_name'   => 'disputes',
            'tenant_id'    => $tenantId,
            'reference_id' => $dispute->id,
            'action'       => 'add',
            'details'      => $dispute->toArray(),
        ]);

        return redirect()->route('staff.my_disputes.index')
            ->with('success', 'Dispute registered successfully. HR will review your case.');
    }

    /**
     * View a   dispute
     */
    public function viewDispute(Dispute $dispute)
    {
        $tenantId = getTenantId();    
        $user = Auth::user();  
        $employee = Employee::where('email', $user->email)->where('tenant_id', $tenantId)->first();
        
        if (!$employee || $dispute->employee_id !== $employee->id) {
            abort(403, 'Unauthorized action.');
        }

        return view('staff.disputes.show', compact('dispute'));
    }



    
    public function broadcasts(Request $request): JsonResponse
    {
        $tenantId = getTenantId();  
        $user = Auth::user();  
        
        $employee = Employee::where('email', $user->email)->where('tenant_id', $tenantId)->first();

        if (! $employee) {
            return response()->json([
                'status' => false,
                'message' => 'No employee record found for your account.',
                'data' => [],
            ], 404);
        }

        $departmentId = Department::where('name', $employee->department)->where('tenant_id', $tenantId)->value('id');

        $query = HrBroadcast::query()
            ->where('tenant_id', $tenantId)
            ->where(function ($q) use ($employee, $departmentId) {
                $q->where('recipient_type', 'all')
                    ->orWhere(function ($sub) use ($employee) {
                        $sub->where('recipient_type', 'individual')
                            ->where('employee_id', $employee->id);
                    });

                if ($departmentId) {
                    $q->orWhere(function ($sub) use ($departmentId) {
                        $sub->where('recipient_type', 'department')
                            ->where('department_id', $departmentId);
                    });
                }
            })
            ->whereDoesntHave('reads', function ($q) use ($employee) {
                $q->where('employee_id', $employee->id);
            });

        // Optional strict filters if passed through query params.
        if ($request->filled('employee_id') && (int) $request->employee_id === (int) $employee->id) {
            $query->where('employee_id', $employee->id);
        }

        if ($request->filled('department_id') && $departmentId && (int) $request->department_id === (int) $departmentId) {
            $query->where('department_id', $departmentId);
        }

        $broadcasts = $query->latest()->limit(20)->get([
            'id',
            'tenant_id',
            'subject',
            'message',
            'recipient_type',
            'department_id',
            'employee_id',
            'sender_name',
            'status',
            'created_at',
        ])->map(function ($item) {
            return [
                'id' => $item->id,
                'tenant_id' => $item->tenant_id,
                'subject' => $item->subject,
                'message' => $item->message,
                'recipient_type' => $item->recipient_type,
                'department_id' => $item->department_id,
                'employee_id' => $item->employee_id,
                'sender_name' => $item->sender_name,
                'status' => $item->status,
                'created_at' => optional($item->created_at)->format('d M Y h:i A'),
            ];
        });

        return response()->json([
            'status' => true,
            'employee_id' => $employee->id,
            'department_id' => $departmentId,
            'data' => $broadcasts,
        ]);
    }

    

    public function markBroadcastRead(Request $request, HrBroadcast $broadcast): JsonResponse
    {
        // 1. Validate status
        $validated = $request->validate([
            'status' => 'required|in:accept,reject',
        ]);
        $user = Auth::user();  
        
        $tenantId = getTenantId();    
        $employee = Employee::where('email', $user->email)->where('tenant_id', $tenantId)->first();

        if (! $employee) {
            return response()->json([
                'success' => false,
                'message' => 'Employee record not found.',
            ], 404);
        }

        if (! $this->isVisibleToEmployee($broadcast, $employee)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized broadcast access.',
            ], 403);
        }

        // 2. Create or Update status in hr_broadcast_reads
        HrBroadcastRead::updateOrCreate(
            [
                'hr_broadcast_id' => $broadcast->id,
                'employee_id'     => $employee->id,
                'tenant_id'     => $tenantId,
            ],
            [
                'read_at' => now(),
                'status'  => $validated['status'], // 👈 New column update
            ]
        );

        // 3. Response
        return response()->json([
            'success' => true,
            'message' => "Broadcast {$validated['status']}ed successfully.",
            'status'  => $validated['status'],
        ]);
    }

    private function isVisibleToEmployee(HrBroadcast $broadcast, Employee $employee): bool
    {
        if ($broadcast->recipient_type === 'all') {
            return true;
        }

        if ($broadcast->recipient_type === 'individual') {
            return (int) $broadcast->employee_id === (int) $employee->id;
        }

        if ($broadcast->recipient_type === 'department') {
            $tenantId = getTenantId();    
            $departmentId = Department::where('name', $employee->department)->where('tenant_id', $tenantId)->value('id');
            return $departmentId && (int) $broadcast->department_id === (int) $departmentId;
        }

        return false;
    }

    /**
     * Resolve logged-in employee from session/email/employee code/mobile.
     */
    private function resolveEmployee(): ?Employee
    {
        $user = Auth::user();
        $tenantId = getTenantId();    
        $employee = Employee::where('email', $user->email)->where('tenant_id', $tenantId)->first();

        if (! $employee && empty($user?->employee_code)) {
            $employee = Employee::where('employee_code', $user->employee_code)->where('tenant_id', $tenantId)->first();
        }

        if (! $employee && empty($user?->mobile)) {
            $cleanMobile = preg_replace('/[^0-9]/', '', $user->mobile);

            if ($cleanMobile) {
                $employee = Employee::whereRaw("REPLACE(REPLACE(phone, '-', ''), ' ', '') LIKE ?", ["%{$cleanMobile}%"])->first();
            }
        }

        if ($employee) {
            session(['employee_id' => $employee->id]);
        }

        return $employee;
    }

    public function submitTodayVisit(Request $request)
    {
        try {
            $request->validate([
                'shopname' => 'required|string|max:255',
                'mobile_number' => 'required|string|max:20',
                'short_note' => 'nullable|string',
                'selfie_data' => 'required|string|min:1000',
                'location' => 'required|string',
                'latitude' => 'nullable|numeric',
                'longitude' => 'nullable|numeric',
            ]);

            // Robust employee lookup (same as index method)
            $user = Auth::user();
            $tenantId = getTenantId();    
            $employee = Employee::where('email', $user->email)->where('tenant_id', $tenantId)->first();

            if (!$employee && $user->email) {
                $employee = Employee::where('email', $user->email)->where('tenant_id', $tenantId)->first();
            }

            if (!$employee && $user->name) {
                $employee = Employee::where('full_name', $user->name)->where('tenant_id', $tenantId)->first();
            }

            if ($employee) {
                session(['employee_id' => $employee->id]);
            }

            if (!$employee) {
                return back()->with('error', 'Employee record not found. Please contact admin.');
            }

            // Upload photo — same as clock-in selfie logic
            $photoPath = null;
            $selfieData = $request->input('selfie_data');

            if ($selfieData && str_starts_with($selfieData, 'data:image')) {
                try {
                    $base64 = preg_replace('/^data:image\/\w+;base64,/', '', $selfieData);
                    $decoded = base64_decode($base64);

                    $filename = 'visit-photos/' . uniqid() . '_emp_' . $employee->id . '.jpg';

                    Storage::disk('s3')->put($filename, $decoded, ['visibility' => 'public']);

                    $photoPath = $filename;
                } catch (\Exception $e) {
                    Log::error('Photo upload failed for today visit', [
                        'employee_id' => $employee->id,
                        'error'       => $e->getMessage(),
                    ]);
                }
            }

            $TodayVisit=TodayVisit::create([
                'tenant_id' => $employee->tenant_id ?? null,
                'staff_id' => $employee->id,
                'shopname' => $request->shopname,
                'mobile_number' => $request->mobile_number,
                'short_note' => $request->short_note,
                'photo_path' => $photoPath,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'address' => $request->location,
            ]);

            $this->actionTrailRepository->storeActionTrail([
                'table_name'   => 'today_visits',
                'tenant_id'    => $tenantId,
                'reference_id' => $TodayVisit->id,
                'action'       => 'add',
                'details'      => $TodayVisit->toArray(),
            ]);

            // If mobile number is new, automatically add to clients table
            $cleanMobile = preg_replace('/[^0-9]/', '', $request->mobile_number);
            if ($cleanMobile) {
                $existingClient = Client::where('tenant_id', $tenantId)
                    ->where(function ($q) use ($cleanMobile, $request) {
                        $q->where('mobile', $request->mobile_number)
                          ->orWhere('mobile', $cleanMobile)
                          ->orWhereRaw("REPLACE(REPLACE(mobile, '-', ''), ' ', '') = ?", [$cleanMobile]);
                    })
                    ->first();

                if (!$existingClient) {
                    $newClient = Client::create([
                        'tenant_id'       => $tenantId,
                        'shop_name'       => $request->shopname,
                        'full_name'       => $request->shopname,
                        'username'        => $cleanMobile,
                        'password'        => bcrypt('123456'),
                        'mobile'          => $cleanMobile,
                        'address'         => $request->location,
                        'status'          => 'active',
                        'updated_by_id'   => $user?->id ?? null,
                        'updated_by_role' => $user?->role_id ?? null,
                    ]);

                    $this->actionTrailRepository->storeActionTrail([
                        'table_name'   => 'clients',
                        'tenant_id'    => $tenantId,
                        'reference_id' => $newClient->id,
                        'action'       => 'add',
                        'details'      => $newClient->toArray(),
                    ]);
                }
            }


            $parameters = [
                [
                    'name' => 'retailer_name',
                    'value' => $request->shopname
                ],
            ];
               
            $this->whatsAppReporitory->sendWhatsAppMessage($request->mobile_number, 'CHALO_VISITED_OUTLET', $parameters, []);
            return back()->with('success', 'Visit data submitted successfully.');
        } catch (\Exception $e) {
            Log::error('Error in submitTodayVisit()', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return back()->with('error', 'Something went wrong during visit submission.');
        }
    }


    public function attUpdateStatus(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:employees,id',
            'status' => 'required|boolean',
        ]);

        $employee = Employee::findOrFail($request->id);

        $employee->sp = $request->status;
        $employee->save();

        return response()->json([
            'success' => true,
            'message' => 'Status updated successfully.',
        ]);
    }
}
