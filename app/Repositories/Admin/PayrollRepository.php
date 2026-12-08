<?php

namespace App\Repositories\Admin;

use App\Models\Employee;
use App\Models\Payroll;
use App\Models\Attendance;
use App\Models\Leave;

use App\Models\Tenant;
use App\Models\TravelClaim;
use App\Models\TravelClaimMonthly;
use App\Models\TravelClaimPayment;
use App\Models\Department;
use App\Models\Holiday;
use App\Models\Appraisal;
use App\Models\LopRegister;
use App\Models\PayrollArrearPayment;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

use App\Repositories\Admin\PayrollRepositoryInterface;
use App\Repositories\Admin\ActionTrailRepositoryInterface;

use Carbon\Carbon;
use App\Helpers\AttendanceHelper;

use App\Repositories\Admin\WhatsAppReporitoryInterface;

class PayrollRepository implements PayrollRepositoryInterface
{
    private WhatsAppReporitoryInterface $whatsAppReporitory;
    protected $actionTrailRepository;

    public function __construct(WhatsAppReporitoryInterface $whatsAppReporitory, ActionTrailRepositoryInterface $actionTrailRepository)
    {
        $this->whatsAppReporitory = $whatsAppReporitory;
        $this->actionTrailRepository = $actionTrailRepository;
    }

    public function getDepartments()
    {
        $tenantId = getTenantId();
        return Department::where('is_active', 1)
                ->where('tenant_id', $tenantId)
                ->orderBy('name')
                ->get();
    }

    public function getPayrolls($search, $departmentId, $month, $year , $paymentStatus = null)
    {
        $tenantId = getTenantId();
        return Payroll::with(['employee' => fn($q) => $q->orderBy('full_name')])
            ->whereHas('employee', function ($q) use ($search, $departmentId, $tenantId, $month, $year) {

                $q->whereNull('deleted_at')
                ->where('tenant_id', $tenantId);
               // ->whereNotIn('status', ['notice_period', 'exited']);

                if (!empty($departmentId)) {

                    $depts = array_filter((array) $departmentId);

                    if (!empty($depts)) {
                        $q->whereIn('department_id', $depts);
                    }
                }

                if ($search) {
                    $q->where(function ($qq) use ($search) {
                        $qq->where('full_name', 'like', "%{$search}%")
                           ->orWhere('employee_code', 'like', "%{$search}%");
                    });
                }

                if ($month && $year) {

                    $selectedMonthYear = sprintf('%04d-%02d', $year, $month);

                    $q->where(function ($query) use ($selectedMonthYear) {
                        $query->whereDoesntHave('offboarding')
                              ->orWhereHas('offboarding', function ($offboarding) use ($selectedMonthYear) {
                                  $offboarding->whereRaw(
                                      "DATE_FORMAT(resignation_date,'%Y-%m') > ?",
                                      [$selectedMonthYear]
                                  );
                              });
                    });
                }
                
            })
            ->when($month && $year, function ($q) use ($month, $year) {
                $q->where('month', $month)
                  ->where('year', $year);
            })

            ->when($paymentStatus, function ($q) use ($paymentStatus) {
                $q->where(function($query) use ($paymentStatus) {
                    $pendingRaw = "(payrolls.net_salary + COALESCE((SELECT SUM(amount) FROM payroll_arrear_payments WHERE payroll_arrear_payments.payroll_id = payrolls.id), 0) - COALESCE((SELECT SUM(amount) FROM payroll_payments WHERE payroll_payments.payroll_id = payrolls.id), 0))";
                    $paidRaw = "COALESCE((SELECT SUM(amount) FROM payroll_payments WHERE payroll_payments.payroll_id = payrolls.id), 0)";

                    if ($paymentStatus === 'paid') {
                        $query->whereRaw("$pendingRaw <= 0");
                    } elseif ($paymentStatus === 'partial_payment') {
                        $query->whereRaw("$pendingRaw > 0")
                              ->whereRaw("$paidRaw > 0");
                    } elseif ($paymentStatus === 'on_hold') {
                        $query->whereRaw("$pendingRaw > 0")
                              ->whereRaw("$paidRaw <= 0")
                              ->where('status', 'on_hold');
                    } elseif ($paymentStatus === 'pending') {
                        $query->whereRaw("$pendingRaw > 0")
                              ->whereRaw("$paidRaw <= 0")
                              ->where('status', '!=', 'on_hold');
                    }
                });
            })
            ->where('tenant_id', $tenantId)
            ->latest()
            ->paginate(20)
            ->appends(request()->all());
    }

    public function getFnfPayrolls($search, $departmentId, $month, $year, $paymentStatus = null)
    {
        $tenantId = getTenantId();
        return Payroll::with(['employee' => fn($q) => $q->orderBy('full_name')])
            ->whereHas('employee', function ($q) use ($search, $departmentId, $tenantId, $month, $year) {

                $q->whereNull('deleted_at')
                  ->where('tenant_id', $tenantId)
                  ->whereIn('status', ['notice_period', 'exited']);

                  if (!empty($departmentId)) {

                    $depts = array_filter((array) $departmentId);

                    if (!empty($depts)) {
                        $q->whereIn('department_id', $depts);
                    }
                }


                if ($search) {
                    $q->where(function ($qq) use ($search) {
                        $qq->where('full_name', 'like', "%{$search}%")
                           ->orWhere('employee_code', 'like', "%{$search}%");
                    });
                }

                if ($month && $year) {

                    $selectedMonthYear = sprintf('%04d-%02d', $year, $month);

                    $q->whereHas('offboarding', function ($offboarding) use ($selectedMonthYear) {

                        $offboarding->whereRaw(
                            "DATE_FORMAT(resignation_date,'%Y-%m') <= ?",
                            [$selectedMonthYear]
                        );

                    });
                }
                
            })
            
            ->when($month && $year, function ($q) use ($month, $year) {
                $q->where('month', $month)
                  ->where('year', $year);
            })
            ->when($paymentStatus, function ($q) use ($paymentStatus) {
                $q->where(function($query) use ($paymentStatus) {
                    $pendingRaw = "(payrolls.net_salary + COALESCE((SELECT SUM(amount) FROM payroll_arrear_payments WHERE payroll_arrear_payments.payroll_id = payrolls.id), 0) - COALESCE((SELECT SUM(amount) FROM payroll_payments WHERE payroll_payments.payroll_id = payrolls.id), 0))";
                    $paidRaw = "COALESCE((SELECT SUM(amount) FROM payroll_payments WHERE payroll_payments.payroll_id = payrolls.id), 0)";

                    if ($paymentStatus === 'paid') {
                        $query->whereRaw("$pendingRaw <= 0");
                    } elseif ($paymentStatus === 'partial_payment') {
                        $query->whereRaw("$pendingRaw > 0")
                              ->whereRaw("$paidRaw > 0");
                    } elseif ($paymentStatus === 'on_hold') {
                        $query->whereRaw("$pendingRaw > 0")
                              ->whereRaw("$paidRaw <= 0")
                              ->where('status', 'on_hold');
                    } elseif ($paymentStatus === 'pending') {
                        $query->whereRaw("$pendingRaw > 0")
                              ->whereRaw("$paidRaw <= 0")
                              ->where('status', '!=', 'on_hold');
                    }
                });
            })
            ->latest()
            ->where('tenant_id', $tenantId)
            ->paginate(20)
            ->appends(request()->all());
    }

    public function getClaims()
    {
        $tenantId = getTenantId();
        return TravelClaim::with(['employee', 'payments'])
            ->where('tenant_id', $tenantId)
            ->latest()
            ->paginate(20);
    }

    public function getAppraisalSalary($employeeId, $month, $year)
    {
        $tenantId = getTenantId();
        // selected month last date
        $selectedDate = \Carbon\Carbon::create($year, $month, 1)->endOfMonth();

        // selected date tak ka latest approved appraisal
        $appraisal = Appraisal::where('employee_id', $employeeId)
            ->where('status', 'Approved')
            ->where('tenant_id', $tenantId)
            ->whereDate('effective_date', '<=', $selectedDate)
            ->latest('effective_date')
            ->latest('id')
            ->first();

        // appraisal mila
        if ($appraisal) {
            return $appraisal->new_salary ?? 0;
        }

        // appraisal nahi mila
        return 0;
    }

    public function getAppraisalEmployee($employeeId)
    {
        $tenantId = getTenantId();
        $appraisal = Appraisal::where('employee_id', $employeeId)
            ->where('tenant_id', $tenantId)
            ->latest('id')
            ->first();
        if ($appraisal) {
            return $appraisal;
        }

        $employee = Employee::where('tenant_id', $tenantId)->find($employeeId);

        if (!$employee) {
            return null;
        }

        return $this->createEmployeeAppraisal($employee);
    }

    public function createEmployeeAppraisal($employee)
    {
        $tenantId = getTenantId();
        $appraisal = new Appraisal();

        $appraisal->tenant_id       = $tenantId;
        $appraisal->employee_id     = $employee->id;
        $appraisal->employee_code   = $employee->employee_code;
        $appraisal->current_salary  = $employee->gross_salary ?? 0;
        $appraisal->new_salary      = $employee->gross_salary ?? 0;
        $appraisal->effective_date  = $employee->date_of_joining ?? now()->format('Y-m-d');
        $appraisal->status          = 'approved';

        $appraisal->save();

        return $appraisal;
    }

    

    public function runPayroll($month, $year)
    {
        $now = Carbon::now();
        $currentMonth = $now->month;
        $currentYear = $now->year;

        $previous = $now->copy()->subMonth();
        $previousMonth = $previous->month; // Previous month
        $previousYear = $previous->year; // Previous year

        // Only allow processing when the provided month/year is either
        // the current month or the previous month. Otherwise return false.
        $isCurrent = ($year == $currentYear && $month == $currentMonth);
        $isPrevious = ($year == $previousYear && $month == $previousMonth);

        if (! ($isCurrent || $isPrevious)) {
            return ['status' => false, 'message' => 'Payroll can only be processed for the current or previous month.'];
        }

        $startDate = Carbon::create($year, $month)->startOfMonth();
        $endDate   = Carbon::create($year, $month)->endOfMonth();

        $startDate = $startDate->format('Y-m-d');
        
        $endDate1 = $endDate->format('Y-m-d');
      
        $totalDays = Carbon::parse($startDate)->diffInDays(Carbon::parse($endDate1)) + 1;
   
        $today = Carbon::today();

        if ($endDate->gt($today)) {
            $endDate = $today;
        }
        $endDate = $endDate->format('Y-m-d');
        $tenantId = getTenantId();
        
        $employees = Employee::with([
        'offboarding' => function ($q) use ($tenantId) {
            $q->where('tenant_id', $tenantId);
        }
        ])->where(function($q) use ($startDate, $endDate) {
                $q->where('status', '!=', 'exited')
                  ->orWhere(function($sq) use ($startDate, $endDate) {
                      $sq->whereIn('status', ['exited','upcoming'])
                         ->whereHas('offboarding', function($osq) use ($startDate, $endDate) {
                             $osq->whereBetween('last_working_day', [$startDate, $endDate]);
                         });
                  });
            })
            ->whereDate('date_of_joining', '<=', $endDate)
            ->whereNull('deleted_at')
            ->where('tenant_id', $tenantId)
            ->where('position', '!=', 'superadmin')
            ->get();
            
        /*** Holidays (only once) */
        $holidayData  = AttendanceHelper::getHolidays($startDate, $endDate);
        $holidayDates = $holidayData['holidayDates'];

        /*** Preload ALL attendance (single query) */
        $allAttendance = Attendance::whereBetween('date', [$startDate, $endDate])
            ->where('tenant_id', $tenantId)
            ->get()
            ->groupBy('employee_id');

          
        /*** Preload Travel Claims*/
        $allTA = TravelClaim::where('status', 'approved')
            ->whereBetween('travel_date', [$startDate, $endDate])
            ->where('tenant_id', $tenantId)
            ->get()
            ->groupBy('employee_id');
        
        /*** Preload ALL leave (single query) */
        $allLeave = Leave::where('tenant_id', $tenantId)
            ->where(function ($query) use ($startDate, $endDate) {
                $query->whereBetween('from_date', [$startDate, $endDate])
                    ->orWhereBetween('to_date', [$startDate, $endDate])
                    ->orWhere(function ($q) use ($startDate, $endDate) {
                        $q->where('from_date', '<=', $startDate)
                            ->where('to_date', '>=', $endDate);
                    });
            })
            ->get()
            ->groupBy('employee_id');

        foreach ($employees as $employee) {

            $empId = $employee->id;
             
            /*** Attendance (from memory, not DB)*/
            $monthAttendance = ($allAttendance[$empId] ?? collect())
                ->keyBy(fn($item) => $item->date->format('Y-m-d'));

            if(empty($monthAttendance)){
              continue;
            }
            // Adjust calculation period for employees leaving this month
           
            $empTotalDays = $totalDays;
            $offboarding = $employee->offboarding;
           
           
            $joiningData = AttendanceHelper::dateJoining($employee, $startDate, $endDate, $empTotalDays);
            $empStartDate = $joiningData['startDate'];
            $empTotalDays = $joiningData['empTotalDays'];
           
            $joiningData = AttendanceHelper::getOffboarding($offboarding, $empStartDate, $endDate, $empTotalDays);
            $empEndDate = $joiningData['empEndDate'];
            $empTotalDays = $joiningData['empTotalDays'];
         
          
            // ✅ CALL HERE (per employee)
            $periodData = AttendanceHelper::getPeriodData($empStartDate, $empEndDate, $holidayDates, $monthAttendance);
          
            $week_off = $periodData['week_off'];
            $holiday  = $periodData['holiday'];
            $totalWeekOff  = $periodData['totalWeekOff'];
            $totalHoliday  = $periodData['totalHoliday'];

            // ✅ NOW correct per employee
            $fullDays = 0;
            $halfDays = 0;
            $grossSalary = $employee->gross_salary;

            $getAppraisalEmployee = $this->getAppraisalEmployee($empId);

            $appraisalSalary = $this->getAppraisalSalary($empId, $month, $year);

            if ($appraisalSalary > 0) {

                $grossSalary = $appraisalSalary;
                $selectedDate = \Carbon\Carbon::create($year, $month, 1);
                $currentDate = now()->startOfMonth();
                if ($selectedDate >= $currentDate) {
                    $employee->gross_salary = $appraisalSalary;
                    $employee->save();
                }
            }
            
           
            $dailySalary = $totalDays > 0 ? $grossSalary / $totalDays : 0;
          

            foreach ($monthAttendance as $attendance) {
                // Skip Sundays and Holidays
                 $dateStr = $attendance->date->format('Y-m-d');
                // if ($attendance->date->isSunday() || in_array($dateStr, $holidayDates)) {
                //     continue;
                // }

                if ($attendance->day_in && $attendance->day_out) {
                    $loginMinutes = $attendance->day_in->diffInMinutes($attendance->day_out);
                    $workingMinutes = $loginMinutes - ($attendance->total_break_minutes ?? 0);
                    
                    $working_hours = get_working_hours();
                    if ($attendance->status ==='present' && $workingMinutes >= $working_hours['full_day_minutes']) { // 7 hours 30 minutes
                        $fullDays++;
                    } elseif ($attendance->status==='half_day' || $workingMinutes >= $working_hours['half_day_minutes']) { // 4 hours 30 minutes
                        $halfDays++;
                          
                        $this->addHalfLopRegister($empId, $dateStr, 'Half day', 0.5, $workingMinutes, $dailySalary);
                    }else {
                        
                        $this->addLopRegister($empId, $dateStr, 'Full day', 1, $workingMinutes, $dailySalary);
                    }
                }
            }

            $compensate = $monthAttendance
                ->where('status', 'compensate')
                ->count();

            $paidLeave = 0;
            $unpaidLeave = 0;
            $monthLeave = $allLeave[$empId] ?? collect();

            foreach ($monthLeave as $leaveRecord) {
                if ($leaveRecord->status === 'approved') {
                    $lStart = \Carbon\Carbon::parse($leaveRecord->from_date);
                    $lEnd   = \Carbon\Carbon::parse($leaveRecord->to_date);
                    
                    $calcStart = \Carbon\Carbon::parse($empStartDate);
                    $calcEnd   = \Carbon\Carbon::parse($empEndDate);
                    
                    if ($lStart->lt($calcStart)) $lStart = clone $calcStart;
                    if ($lEnd->gt($calcEnd)) $lEnd = clone $calcEnd;
                    
                    if ($lStart->lte($lEnd)) {
                        $days = $lStart->diffInDays($lEnd) + 1;
                        if ($leaveRecord->type === 'paid') {
                            $paidLeave += $days;
                        }
                    }
                }
            }

            // $paidLeave = $monthAttendance
            //     ->where('status', 'paid')
            //     ->count();
            
            $leave = $monthAttendance->whereIn('type', ['unpaid', 'casual', 'sick', 'privilege', 'medical'])->count();
            
            $this->addLeaveLopRegister($empId, $dailySalary, $empStartDate, $empEndDate);
            $this->addAttendanceLopRegister($empId, $dailySalary, $empStartDate, $empEndDate);
          
            /*** Earned Days */            
            $workingDays = $empTotalDays;
            $totalEarnedDays = $fullDays + round($halfDays/2, 1) + $paidLeave + $compensate + $holiday + $week_off;
            
            $absent = max(0, round($workingDays - $totalEarnedDays, 1));
             
            /*** Salary */

          
            $totalCompensate = ($totalEarnedDays > $workingDays) ? $totalEarnedDays - $workingDays : 0;
            $totalEarnedDays = ($totalEarnedDays > $workingDays) ? $workingDays : $totalEarnedDays;
          
            $earnedSalary = $dailySalary * $totalEarnedDays;
            $earnedSalary = round($earnedSalary);
            $earnedSalary = number_format($earnedSalary, 2, '.', '');
            $proratedSalary = ($grossSalary < $earnedSalary ) ? $grossSalary :  $earnedSalary;
            
            /** * Travel Allowance */
            $approvedTA = 0;//($allTA[$empId] ?? collect())->sum('amount_claimed');

            $netSalary = $proratedSalary + $approvedTA;

            // is final check here..............
            $payroll = Payroll::where([
                'tenant_id'   => $tenantId,
                'employee_id' => $empId,
                'month'       => $month,
                'year'        => $year,
            ])->first();

            $status = 'pending';

            if ($payroll && $payroll->is_final == '1') {
                $status = $payroll->status;
            }

            /*** Save Payroll */
            Payroll::updateOrCreate(
                [
                    'tenant_id'   => $tenantId,
                    'employee_id' => $empId,
                    'month' => $month,
                    'year' => $year,
                ],
                [
                    'tenant_id'    => $tenantId,
                    'gross_salary' => $grossSalary,
                    'working_days' => $workingDays, // ✅ fixed (you were saving week_off)
                    'days_present' => $fullDays,
                    'half_days' => $halfDays,
                    'leave_days' => $leave,
                    'approved_leave_days' => $paidLeave,
                    'compensate_days' => $compensate,
                    'total_compensate_days' => $totalCompensate,
                    'absent_days' => $absent,
                    'week_off' => $week_off,
                    'total_week_off' => $totalWeekOff,
                    'holiday_days' => $holiday,
                    'total_holiday_days' => $totalHoliday,
                    'total_earned_days' => round($totalEarnedDays, 1),
                    'daily_salary' => round($dailySalary, 2),
                    'prorated_salary' => round($proratedSalary, 2),
                    'ta_approved' => $approvedTA,
                    'net_salary' => round($netSalary, 2),
                    'status' => $status,
                    'processed_at' => now(),
                    'processed_by' => auth()->id(),
                ]
            );
        }

        return  ['status' => true, 'message' => 'Payroll processed successfully'];
    } 

    public function addAttendanceLopRegister($empId, $dailySalary, $empStartDate, $empEndDate)
    {
        $tenantId = getTenantId();
        $monthAttendance = Attendance::where('employee_id', $empId)
            ->where('tenant_id', $tenantId)
            ->where('status', 'absent')
            ->whereBetween('date', [$empStartDate, $empEndDate])
            ->get();
        
        foreach($monthAttendance as $attendance) {            
            $this->addLopRegister($empId, $attendance->date, 'Absent', 1, 450, $dailySalary);  
        }
    }

    public function addHalfLopRegister($empId, $dateStr, $lopType, $lopDays,  $workingMinutes, $dailySalary)
    {
        $tenantId = getTenantId();
        $leaves = Leave::where('status', 'approved')
            ->where('employee_id', $empId)
            ->whereIn('type', ['halfday_unpaid'])
            ->where('from_date', $dateStr)
            ->where('tenant_id', $tenantId)
            ->get();
        foreach($leaves as $leave) {
            $this->addLopRegister($empId, $dateStr, $lopType, $lopDays, $workingMinutes, $dailySalary);
        }
    }

    public function addLeaveLopRegister($empId, $dailySalary, $empStartDate, $empEndDate)
    {   
        $tenantId = getTenantId();
        $leaves = Leave::where('status', 'approved')
                ->where('tenant_id', $tenantId)
                ->where('employee_id', $empId)
                ->whereIn('type', ['unpaid', 'casual', 'sick', 'privilege', 'medical'])
                ->where(function ($q) use ($empStartDate, $empEndDate) {
                    $q->whereBetween('from_date', [$empStartDate, $empEndDate])
                    ->orWhereBetween('to_date', [$empStartDate, $empEndDate])
                    ->orWhere(function ($qq) use ($empStartDate, $empEndDate) {
                        $qq->where('from_date', '<=', $empStartDate)
                            ->where('to_date', '>=', $empEndDate);
                    });
                })
                ->get();

        foreach($leaves as $leave) {
            $startDate = $leave->from_date->format('Y-m-d');        
            $endDate = $leave->to_date->format('Y-m-d');        
            $lopDays = Carbon::parse($startDate)->diffInDays(Carbon::parse($endDate)) + 1;
            $totalMinutes = $lopDays * 450;           
            $this->addLopRegister($empId, $leave->from_date, ucfirst($leave->type).' Leave', $lopDays, $totalMinutes, $dailySalary);            
        }
    }
    
    public function addLopRegister($empId, $dateStr, $lopType, $lopDays, $workingMinutes, $dailySalary){
        $tenantId = getTenantId();
        //  $workingMinutes = round($workingMinutes / 60, 2);
        $lop = LopRegister::where([
            'tenant_id'   => $tenantId,
            'employee_id'=> $empId,
            'date'=> $dateStr])->first();
            if(!$lop){
            LopRegister::create([
                'tenant_id'  => $tenantId,
                'employee_id'=> $empId,
                'date'=> $dateStr,
                'type' => $lopType,
                'lop_days' => $lopDays,
                'hours_worked' => $workingMinutes,                            
                'reason' => ucfirst($lopType).' payment deduction',
                'salary_impact' => round($dailySalary * $lopDays, 2),
                'added_by' => auth()->id(),
            ]);
        }
    }
 

    public function updateStatus($payroll, $status)
    {
         $oldData = $payroll->toArray(); 

        $data = $payroll->update([
            'status' => $status
        ]);
       
        $newData = Payroll::find($payroll->id);
        $this->actionTrailRepository->storeActionTrail([
            'table_name'   => 'payrolls',
            'reference_id' => $payroll->id,
            'action'       => 'edit',
            'old_details'  => $oldData,
            'details'      =>  $newData->toArray(),
        ]);

        return $data;
    }

    public function approveTa($id, $data)
    {
        $claim = TravelClaim::findOrFail($id);

        return $claim->update([
            'approved_amount' => $data['approved_amount'],
            'note' => $data['note'] ?? null,
            'status' => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);
    }

    public function rejectTa($id, $data)
    {
        $claim = TravelClaim::findOrFail($id);

        return $claim->update([
            'status' => 'rejected',
            'note' => $data['note']
        ]);
    }

    public function recordPayment($payrollId, $data)
    {
        $payroll = Payroll::findOrFail($payrollId);
        $tenantId = getTenantId();
        $tenant = Tenant::where('id', $tenantId)->first();
        
        $payment = \App\Models\PayrollPayment::create([
            'tenant_id'      => $tenantId,
            'payroll_id'     => $payroll->id,
            'amount'         => $data['amount'],
            'payment_date'   => $data['payment_date'] ?? now()->format('Y-m-d'),
            'payment_method' => $data['payment_method'] ?? 'cash',
            'paid_by'        => auth()->id(),
            'notes'          => $data['notes'] ?? null,
        ]);

        $this->actionTrailRepository->storeActionTrail([
            'table_name'   => 'payroll_payments',
            'reference_id' => $payment->id,
            'action'       => 'add',
            
            'details'      => $payment->toArray(),
        ]);

        $arrearAmount = PayrollArrearPayment::where([
            'tenant_id' => $payroll->tenant_id,
            'payroll_id' => $payroll->id,
        ])->sum('amount');

        $remainingAmount = 0;
        if($data['amount'] > 0){
            $employee = Employee::where('id', $payroll->employee_id)->where('tenant_id', $tenantId)->first();
            

            $remainingAmount = $payroll->net_salary + $arrearAmount - ($data['amount'] + $data['alreadyPaid']);

            if( $data['is_final'] =='1'){
                $remainingAmount = 0;
            }

           
            
            $templateCode = 'CHALO_PAYROLL_SALARY';
            $parameters =  [
                [
                    "name" => "customer_name",
                    "value" => $employee->full_name ?? 'Employee'
                ],
                [
                    "name" => "salary",
                    "value" => $data['amount']
                ]
            ];      
            if($remainingAmount > 0){
                $templateCode = 'CHALO_PAYROLL_PATIAL_SALARY';
                $parameters =  [
                    [
                        "name" => "name",
                        "value" => $employee->full_name ?? 'Employee'
                    ],
                    [
                        "name" => "salary",
                        "value" => $data['amount']
                    ],
                    [
                        "name" => "remaining_amount",
                        "value" => $remainingAmount
                    ]
                ];
            }
          
            $this->whatsAppReporitory->sendWhatsAppMessage(
                $employee->phone,
                $templateCode,
                $parameters,
                [],
                $tenant,
            );
        }
        if (isset($data['status'])) {
            if($remainingAmount == 0) {
                PayrollArrearPayment::where([
                    'tenant_id' => $payroll->tenant_id,
                    'payroll_id' => $payroll->id,
                ])->update([
                    'status' => 'paid'
                ]);
            }

            $payroll->update([
                'status' => $data['status'],
                'is_final' => $data['is_final'],
                'final_payment' => $data['final_payment'],
            ]);
        }

        return $payment;
    }

    public function recordClaimPayment($claimId, $data)
    {
        try {
          
            DB::beginTransaction();

            $tenantId = getTenantId();

            $monthlyClaim = TravelClaimMonthly::findOrFail($claimId);

            // Update all related claims
            TravelClaim::where('employee_id', $monthlyClaim->employee_id)
                ->whereMonth('travel_date', $monthlyClaim->month)
                ->whereYear('travel_date', $monthlyClaim->year)
                ->where('tenant_id', $tenantId)
                ->update([
                    'status' => $data['status']
                ]);
            

            // Create payment entry
            $payment = TravelClaimPayment::create([
                'tenant_id'       => $tenantId,
                'travel_claim_id' => $monthlyClaim->id,
                'amount'          => $data['amount'],
                'payment_date'    => $data['payment_date'] ?? now()->toDateString(),
                'payment_method'  => $data['payment_method'] ?? 'cash',
                'paid_by'         => auth()->id(),
                'notes'           => $data['notes'] ?? null,
            ]);

            // Update monthly claim
            $monthlyClaim->update([
                'status' => $data['status'],
            ]);

            DB::commit();

            return $payment;

        } catch (\Exception $e) {

            DB::rollBack();

            Log::error('Travel Claim Payment Failed', [
                'claim_id' => $claimId,
                'message' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile(),
            ]);

            throw $e;
        }
    }
}