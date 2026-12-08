<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Attendance;
use App\Models\Leave;
use App\Models\ShiftTime;
use App\Models\Department;
use App\Models\LeaveTracker;
use App\Models\LeaveCarryForward;
use App\Models\Holiday;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Facades\Log;
use App\Helpers\AttendanceHelper;

use App\Repositories\Admin\OffboardingRepositoryInterface;
use App\Repositories\Admin\AttendanceRepositoryInterface;
use App\Repositories\Admin\ActionTrailRepositoryInterface;
use App\Helpers\PermissionHelper;
use Illuminate\Pagination\LengthAwarePaginator;

class AttendanceController extends Controller
{
    protected $offboardingRepository;
    protected $attendanceRepository;
    protected $actionTrailRepository;

    public function __construct(OffboardingRepositoryInterface $offboardingRepository, AttendanceRepositoryInterface $attendanceRepository, ActionTrailRepositoryInterface $actionTrailRepository)
    {
        $this->offboardingRepository = $offboardingRepository;
        $this->attendanceRepository = $attendanceRepository;
        $this->actionTrailRepository = $actionTrailRepository;
    }
    
    public function getAttendance($fromDate, $toDate)
    {
        $tenantId = getTenantId();
        $allowedEmployeeIds = PermissionHelper::getAllowedEmployeeIds();

        return Attendance::with([
                'employee' => function ($q) use ($tenantId) {
                    $q->where('tenant_id', $tenantId);
                },
                'breaks' => function ($q) use ($tenantId) {
                    $q->where('tenant_id', $tenantId);
                }
            ])
            ->where('tenant_id', $tenantId)
            ->whereBetween('date', [$fromDate, $toDate])
            ->whereIn('employee_id', $allowedEmployeeIds)
            ->latest('day_in')
            ->paginate(20);
    }
   
    public function getAllStatusOfAttendances($fromDate, $toDate, $departmentId, $search = null, $status = null) {
            $tenantId = getTenantId();
             $allowedEmployeeIds = PermissionHelper::getAllowedEmployeeIds();
            return  Attendance::with([
                'employee' => function ($q) use ($tenantId) {
                    $q->where('tenant_id', $tenantId);
                }
            ])
            ->where('tenant_id', $tenantId)
            ->whereBetween('date', [$fromDate, $toDate])
             ->whereIn('employee_id', $allowedEmployeeIds)
            ->when(!empty($departmentId), function ($query) use ($departmentId , $tenantId) {
                $depts = array_filter((array) $departmentId);
                if (!empty($depts)) {
                    $query->whereHas('employee', function ($q) use ($depts, $tenantId) {
                        $q->where('tenant_id', $tenantId);
                        $q->whereIn('department_id', $depts);
                    });
                }
            })
            ->when(!empty($search), function ($query) use ($search,$tenantId) {
                $query->whereHas('employee', function ($q) use ($search, $tenantId) {
                    $q->where('tenant_id', $tenantId);
                    $q->where('full_name', 'like', "%{$search}%")
                      ->orWhere('employee_code', 'like', "%{$search}%");
                });
            })->orderBy('updated_at', 'desc')->get();
       
    }

    public function autoUpdateEmployeeExited(){
        $this->offboardingRepository->autoUpdateEmployeeExited();
    }

     
    public function index(Request $request)
    {
          if (!PermissionHelper::checkPermission('attendance', 'view')) {
            abort(403, 'Unauthorized access to attendance.');
        }
        $tenantId = getTenantId();
        $this->offboardingRepository->autoUpdateEmployeeExited();
        $allowedEmployeeIds = PermissionHelper::getAllowedEmployeeIds();
        $fromDate = $request->input('from_date', now()->toDateString());
        $toDate   = $request->input('to_date', now()->toDateString());

        $period = CarbonPeriod::create($fromDate, $toDate);

        $search = $request->input('search');
        $departmentId = $request->input('department');
        $status = $request->input('status');

        // 🔥 Detect View Mode
        $isMonthView = $request->input('view') === 'month';

        $dpQry = Department::where('tenant_id', $tenantId)->where('is_active', 1);
        $admin = auth()->user();

        if ($admin->role_id != 1) {
            $employee = Employee::where('tenant_id', $tenantId)->where('phone', $admin->mobile)->first();
            $dpQry->where('id', $employee->department_id);
            $departmentId = $employee->department_id;
            request()->merge([
                'department' => $departmentId
            ]);
        }
        $departments = $dpQry->orderBy('name')->get();
      
        $attendances = $this->getAttendance($fromDate, $toDate);
       
        $shiftTimes = ShiftTime::where('tenant_id', $tenantId)->latest()->get();

        $dateAttendances = $this->getAllStatusOfAttendances($fromDate, $toDate, $departmentId, $search, $status);
   
        $totalEmployee = Employee::with('adminUser')
            ->where('tenant_id', $tenantId)
            ->whereIn('id', $allowedEmployeeIds)
            ->whereNull('deleted_at')
            ->whereIn('status', ['active', 'probation', 'notice_period'])
            ->when($departmentId, function ($q) use ($departmentId) {
                $depts = array_filter((array) $departmentId);
                if (!empty($depts)) {
                    $q->whereIn('department_id', $depts);
                }
            })
            ->when($search, function ($q) use ($search) {
                $q->where(function ($qq) use ($search) {
                    $qq->where('full_name', 'like', "%{$search}%")
                    ->orWhere('employee_code', 'like', "%{$search}%");
                });
            })
            ->count();
           
        $holidays = \App\Models\Holiday::where('tenant_id', $tenantId)
              ->where(function($q) use ($fromDate, $toDate) {
            $q->whereBetween('from_date', [$fromDate, $toDate])
              ->orWhereBetween('to_date', [$fromDate, $toDate])
              ->orWhere(function($qq) use ($fromDate, $toDate) {
                  $qq->where('from_date', '<=', $fromDate)
                     ->where('to_date', '>=', $toDate);
              });
        })->get();   
        $present = $dateAttendances->where('status', 'present')->count();
        $on_leave = $dateAttendances->where('status', 'leave')->count();
        $half_day = $dateAttendances->where('status', 'half_day')->count();
        $compensate = $dateAttendances->where('status', 'compensate')->count();
        $holiday_marked = $dateAttendances->where('status', 'holiday')->count();
        $week_off_marked = $dateAttendances->where('status', 'week_off')->count();
        $absent_marked = $dateAttendances->where('status', 'absent')->count();

        $missingAbsent = 0;
        $missingHoliday = 0;
        $missingWeekoff = 0;
 
        foreach ($period as $date) {
            $dateStr = $date->toDateString();
            $isHoliday = $holidays->contains(function($h) use ($date) {
                return $date->between($h->from_date, $h->to_date);
            });
            $isSunday = $date->isSunday();
            $isPastOrToday = $date->lte(now());

            $recordsOnDate = $dateAttendances->filter(function($att) use ($dateStr) {
                return \Carbon\Carbon::parse($att->date)->toDateString() === $dateStr;
            })->count();

            $missingRecords = $totalEmployee - $recordsOnDate;

            if ($missingRecords > 0) {
                if ($isHoliday) {
                    $missingHoliday += $missingRecords;
                } elseif ($isSunday) {
                    $missingWeekoff += $missingRecords;
                } elseif ($isPastOrToday) {
                    $missingAbsent += $missingRecords;
                }
            }
        }

        $holiday = $holiday_marked + $missingHoliday;
        $absent = $absent_marked + $missingAbsent;
        $week_off = $week_off_marked + $missingWeekoff;
        
        $total_days = $period->count();

        $todayStats = [
            'total_employees' => $totalEmployee * $total_days, 
            'present' => $present,
            'absent' => $absent,
            'on_leave' => $on_leave,
            'half_day' => $half_day,
            'total_hours_worked' => round($dateAttendances->sum('total_hours'), 2),
            'total_break_minutes' => $dateAttendances->sum('total_break_minutes'),
            'compensate' => $compensate,
            'holiday' => $holiday,
        ];
         
        // *******Calander code star here*********
        if ($isMonthView) { 

            $employees = Employee::with([
                'attendances' => function ($q) use ($fromDate, $toDate, $tenantId) {
                     $q->where('tenant_id', $tenantId);
                    $q->whereBetween('date', [$fromDate, $toDate]);
                }
            ])
            ->where('tenant_id', $tenantId)
            ->whereIn('id', $allowedEmployeeIds)

            // Sirf wahi employee jinki attendance selected period me hai
            // ->whereHas('attendances', function ($q) use ($fromDate, $toDate) {
            //     $q->whereBetween('date', [$fromDate, $toDate]);
            // })
            ->where(function ($query) use ($fromDate, $toDate, $tenantId) {

                $query->where(function ($q) use ($fromDate, $toDate, $tenantId) {

                    $q->where('status', 'exited')
                    ->whereHas('attendances', function ($att) use ($fromDate, $toDate, $tenantId) {
                        $att->where('tenant_id', $tenantId);
                        $att->whereBetween('date', [$fromDate, $toDate]);
                    });

                })->orWhere('status', '!=', 'exited');

            })

            ->where(function ($query) use ($fromDate) {
                $query->whereNull('deleted_at')
                    ->orWhereDate('deleted_at', '>=', $fromDate);
            })

            ->when($departmentId, function ($q) use ($departmentId) {
                $depts = array_filter((array) $departmentId);

                if (!empty($depts)) {
                    $q->whereIn('department_id', $depts);
                }
            })

            ->when($search, function ($q) use ($search) {
                $q->where(function ($qq) use ($search) {
                    $qq->where('full_name', 'like', "%{$search}%")
                    ->orWhere('employee_code', 'like', "%{$search}%");
                });
            })
                ->when(
                    !empty($status) && !in_array($status,['holiday','week_off','absent']),
                    function ($q) use ($status,$fromDate,$toDate) {

                        $q->whereHas('attendances', function($att) use ($status,$fromDate,$toDate){

                            $att->whereBetween('date',[$fromDate,$toDate])
                                ->where('status',$status);

                        });

                    }
                )

            ->paginate(20)
            ->appends($request->query());    
                

            // 📅 Calendar ke liye: Period generate karein
            $period = \Carbon\CarbonPeriod::create($fromDate, $toDate);
            $monthLabel = \Carbon\Carbon::parse($fromDate)->format('F Y');
            
            // Navigation ke liye dates
            $currentDate = \Carbon\Carbon::parse($fromDate);
            $prevMonth = $currentDate->copy()->subMonth()->startOfMonth()->format('Y-m-d');
            $nextMonth = $currentDate->copy()->addMonth()->startOfMonth()->format('Y-m-d');
            $prevToDate = $currentDate->copy()->subMonth()->endOfMonth()->format('Y-m-d');
            $nextToDate = $currentDate->copy()->addMonth()->endOfMonth()->format('Y-m-d');

            return view('admin.attendance.index', compact(
                'attendances','employees', 'todayStats', 'fromDate', 'toDate', 'shiftTimes', 
                'period', 'departments', 'search', 'departmentId', 'isMonthView', 
                'holidays', 'monthLabel', 'prevMonth', 'nextMonth', 'prevToDate', 'nextToDate','status',
            ));            
        }
         // *******Calander code end here*********

        // ===============================
        // ✅ TABLE VIEW (DAILY)
        // ===============================

       
        $employees = Employee::with([
            'offboarding' => function ($q) use ($tenantId) {
                $q->where('tenant_id', $tenantId);
            },
            'shiftTime' => function ($q) use ($tenantId) {
                $q->where('tenant_id', $tenantId);
            },
            'department' => function ($q) use ($tenantId) {
                    $q->where('tenant_id', $tenantId);
            },
            'attendances' => function ($q) use ($fromDate, $toDate, $tenantId) {
                 $q->where('tenant_id', $tenantId);
                $q->whereBetween('date', [$fromDate, $toDate])
                 ->with([
                        'breaks' => function ($b) use ($tenantId) {
                            $b->where('tenant_id', $tenantId);
                        },
                        'shiftTime' => function ($s) use ($tenantId) {
                            $s->where('tenant_id', $tenantId);
                        }
                    ])
                ->orderBy('date');
            }
        ])
        ->where('tenant_id', $tenantId)
        ->whereIn('id', $allowedEmployeeIds) 
        ->where(function ($q) use ($fromDate) {
         
            $q->whereNull('deleted_at')
            ->orWhereDate('deleted_at', '>=', $fromDate);
        })
        ->when($departmentId, function ($q) use ($departmentId) {
            $depts = array_filter((array) $departmentId);
            if (!empty($depts)) {
                $q->whereIn('department_id', $depts);
            }
        })
        ->when(!empty($search), function ($q) use ($search) {

            $search = trim($search);

            $q->where(function ($qq) use ($search) {
                $qq->where('full_name', 'LIKE', "%{$search}%")
                ->orWhere('employee_code', 'LIKE', "%{$search}%");
            });
        })
       
        ->get();

       
        $rows = collect();

        foreach ($employees as $emp) {
            foreach ($period as $date) {
                // Skip dates after last working day
                if (
                    $emp->offboarding &&
                    $emp->offboarding->last_working_day &&
                    $date->gt(
                        \Carbon\Carbon::parse($emp->offboarding->last_working_day)
                    )
                ) {
                    continue;
                }
                $att = $emp->attendances->first(function ($a) use ($date) {
                    return \Carbon\Carbon::parse($a->date)->toDateString() === $date->toDateString();
                });


                // ===============================
                // STATUS FILTER APPLY HERE
                // ===============================
               if (!empty($status)) {

                $isHoliday = $holidays->contains(function($h) use ($date){

                    return $date->between(
                        Carbon::parse($h->from_date),
                        Carbon::parse($h->to_date)
                    );

                });

                $isSunday = $date->isSunday();

                // HOLIDAY FILTER
                if($status == 'holiday'){

                    if(
                        (!$att || $att->status != 'holiday')
                        &&
                        !$isHoliday
                    ){

                        continue;

                    }

                }

                // WEEK OFF FILTER
                elseif($status == 'week_off'){

                    if(
                        (!$att || $att->status != 'week_off')
                        &&
                        !$isSunday
                    ){

                        continue;

                    }

                }

                // ABSENT FILTER
                elseif($status == 'absent'){


                    if($att && $att->status != 'absent'){

                        continue;

                    }


                    if($isHoliday || $isSunday){

                        continue;

                    }


                }

                // NORMAL STATUS
                else{


                    if(!$att || $att->status != $status){

                        continue;

                    }


                }

            }

                $rows->push([
                'employee' => $emp,
                'date' => $date,
                'attendance' => $att,
                ]);
            }
        }

        $page = request()->get('page', 1);
        $perPage = 20;

        $currentItems = $rows->slice(($page - 1) * $perPage, $perPage)->values();

        $paginatedRows = new LengthAwarePaginator(
            $currentItems,
            $rows->count(),
            $perPage,
            $page,
            [
                'path' => request()->url(),
                'query' => request()->query(),
            ]
        );
        
        $modulePermission = PermissionHelper::getModule('attendance');
         
        return view('admin.attendance.index', compact('attendances',
            'employees', 'paginatedRows', 'todayStats', 'fromDate','toDate','shiftTimes', 'period','departments','search','departmentId','isMonthView','shiftTimes', 'holidays','modulePermission','status'
        ));
    }

    public function shifttime(Request $request)
    {
        //   if (!PermissionHelper::checkPermission('attendance', 'add')) {
        //     abort(403, 'Unauthorized access to attendance.');
        // }
        $tenantId = getTenantId();
        $validated = $request->validate([
           
            'shift_name' => [
            'required',
            'string',
            'max:255',
            Rule::unique('shift_times', 'name')->ignore($request->id)
        ],
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
            'status' => 'required|in:active,inactive',
            'description' => 'nullable|string|max:500',
            'id' => 'nullable|exists:shift_times,id'
        ]);

        try {
            //  SAME TIME CHECK ONLY (no overlap)
            $exists = ShiftTime::where('start_time', $validated['start_time'])
                ->where('end_time', $validated['end_time'])
                 ->where('tenant_id', $tenantId)
                ->when($request->id, function ($q) use ($request) {
                    $q->where('id', '!=', $request->id);
                })
                ->exists();

            if ($exists) {
                return back()->with('error', 'Same shift time already exists!');
            }

            if (!empty($validated['id'])) {
                // UPDATE
                $oldData = $shift = ShiftTime::where('tenant_id', $tenantId)->findOrFail($validated['id']);
              
                $shift->update([
                    'name' => $validated['shift_name'],
                    'start_time' => $validated['start_time'],
                    'end_time' => $validated['end_time'],
                    'status' => $validated['status'] == 'active' ? 1 : 0,
                    'description' => $validated['description'] ?? null,
                    'updated_by' => auth()->id(),
                ]);
                
                $this->addActionTrail($oldData, $shift, 'shift_times', 'edit');

                return back()->with('success', 'Shift updated successfully');
            } else {
                // CREATE
                $shift = ShiftTime::create([
                    'tenant_id' =>  $tenantId,
                    'name' => $validated['shift_name'],
                    'start_time' => $validated['start_time'],
                    'end_time' => $validated['end_time'],
                    'status' => $validated['status'] == 'active' ? 1 : 0,
                    'description' => $validated['description'] ?? null,
                    'updated_by' => auth()->id(),
                ]);
                
                $this->addActionTrail(null, $shift, 'shift_times', 'add');
                return back()->with('success', 'Shift created successfully');
            }
        } catch (\Exception $e) {
            return back()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }

    
    public function deleteShift($id)
    {
        //   if (!PermissionHelper::checkPermission('attendance', 'delete')) {
        //     abort(403, 'Unauthorized access to attendance.');
        // }
        try {
            $tenantId = getTenantId();
            $shift = ShiftTime::where('tenant_id', $tenantId)->findOrFail($id);
            
            $oldData = $shift;

            $shift->delete();
            
            $this->addActionTrail($oldData, null, 'shift_times', 'delete');

            return back()->with('success', 'Shift deleted successfully');
        } catch (\Exception $e) {
            return back()->with('error', 'Something went wrong');
        }
    }


    public function lateReport(Request $request)
    {
        if (!PermissionHelper::checkPermission('attendance', 'view')) {
            abort(403, 'Unauthorized access to attendance.');
         }
             try { 
                $tenantId = getTenantId();

                $month  = $request->input('month');
                $year   = $request->input('year', now()->format('Y'));
                $search = $request->input('search');

                 $allowedEmployeeIds = PermissionHelper::getAllowedEmployeeIds();

                $records = Attendance::
                // with(['employee.shiftTime', 'shiftTime', 'breaks'])
                with([
                    'employee' => function ($q) use ($tenantId) {
                        $q->where('tenant_id', $tenantId);
                    },
                    'shiftTime' => function ($q) use ($tenantId) {
                        $q->where('tenant_id', $tenantId);
                    },
                    'breaks' => function ($q) use ($tenantId) {
                        $q->where('tenant_id', $tenantId);
                    }
                ])
                ->where('tenant_id', $tenantId)

                ->whereIn('employee_id', $allowedEmployeeIds)
                    ->whereYear('date', $year)
                    ->when($month, function ($q) use ($month) {
                        $q->whereMonth('date', $month);
                    })
                    ->whereNotNull('day_in')
                    ->get();

                $holidays = \App\Models\Holiday::where('tenant_id', $tenantId)->where(function($q) use ($year) {
                    $q->whereYear('from_date', $year)
                      ->orWhereYear('to_date', $year);
                })->get();
                 
                $data = [];

                foreach ($records as $att) {

                    if (!$att->employee || !$att->day_in) continue;

                    $empId = $att->employee_id;

                    // Use shift from attendance record if available, fallback to employee's current shift
                    $shift = $att->shiftTime ?? optional($att->employee)->shiftTime;
                    
                    if (!$shift) continue;

                    // Late Rule: After shift start time
                    $actualIn = $att->day_in;
                    $isLate = false;
                    if ($shift && $shift->start_time) {
                        $isLate = $actualIn->format('H:i') > $shift->start_time->format('H:i');
                    }

                    if ($isLate) {
                        $attDate = \Carbon\Carbon::parse($att->date);
                        $isHoliday = $holidays->contains(function($h) use ($attDate) {
                            return $attDate->between(
                                \Carbon\Carbon::parse($h->from_date)->startOfDay(),
                                \Carbon\Carbon::parse($h->to_date)->endOfDay()
                            );
                        });
                        // Also exclude Sundays and records already marked as holiday/week_off
                        if ($isHoliday || $attDate->isSunday() || $att->status === 'holiday' || $att->status === 'week_off') {
                            $isLate = false;
                        }
                    }
   
                    $monthName = \Carbon\Carbon::parse($att->date)->format('F');

                    // INIT EMPLOYEE
                    if (!isset($data[$empId])) {
                        $data[$empId] = [
                            'employee' => $att->employee,
                            'late_count' => 0,
                            'overtime_count' => 0,
                            'months' => [],
                        ];
                    }

                    // INIT MONTH
                    if (!isset($data[$empId]['months'][$monthName])) {
                        $data[$empId]['months'][$monthName] = [
                            'late' => 0,
                            'overtime_count' => 0,
                        ];
                    }

                    // ======================
                    // LATE LOGIC
                    // ======================
                    if ($isLate) {
                        $data[$empId]['late_count']++;
                        $data[$empId]['months'][$monthName]['late']++;
                    }

                    // ======================
                    // OVERTIME LOGIC
                    // ======================
                    if ($att->day_in && $att->day_out) {
                        $in  = \Carbon\Carbon::parse($att->day_in);
                        $out = \Carbon\Carbon::parse($att->day_out);

                        $presenceSeconds = $in->diffInSeconds($out);
                        
                        // Calculate actual break minutes from multiple sessions
                        $actualBreakMinutes = $att->breaks->sum(function($b) {
                            if ($b->break_start && $b->break_end) {
                                return $b->break_start->diffInMinutes($b->break_end);
                            }
                            return 0;
                        });

                        // Use actual break minutes from logged sessions
                        $breakMinutes = $actualBreakMinutes;
                        
                        // Actual Work = Presence - Break
                        $actualWorkSeconds = $presenceSeconds - ($breakMinutes * 60);
                        
                        // Required Work = 8 hours = 28800 seconds
                        $requiredWorkSeconds = (8 * 3600);

                        if ($actualWorkSeconds > $requiredWorkSeconds) {
                            $otHours = round(($actualWorkSeconds - $requiredWorkSeconds) / 3600, 2);

                            // TOTAL HOURS
                            $data[$empId]['overtime_count'] += $otHours;

                            // MONTH WISE HOURS
                            $data[$empId]['months'][$monthName]['overtime_count'] += $otHours;
                        }
                    }
                }

                // ======================
                // SORT
                // ======================
                $collection = collect($data)
                    ->sortByDesc('late_count')
                    ->values();

                // ======================
                // SEARCH
                // ======================
                if (!empty($search)) {
                    $collection = $collection->filter(function ($item) use ($search) {
                        return str_contains(strtolower($item['employee']->full_name), strtolower($search)) ||
                            str_contains(strtolower($item['employee']->employee_code), strtolower($search));
                    })->values();
                }

                // ======================
                // PAGINATION
                // ======================
                $page = \Illuminate\Pagination\LengthAwarePaginator::resolveCurrentPage();
                $perPage = 10;

                $paginated = new \Illuminate\Pagination\LengthAwarePaginator(
                    $collection->slice(($page - 1) * $perPage, $perPage)->values(),
                    $collection->count(),
                    $perPage,
                    $page,
                    [
                        'path' => request()->url(),
                        'query' => request()->query(),
                    ]
                );
        
                return view('admin.attendance.late-report', [
                    'records' => $paginated,
                    'month'   => $month,
                    'year'    => $year,
                    'search'  => $search,
                ]);

            } catch (\Exception $e) {
                Log::error('Late Report Error: ' . $e->getMessage());

                return back()->with('error', 'Something went wrong while generating report.');
            }
    }

    
    public function addStatus(Request $request)
    {
        if (!PermissionHelper::checkPermission('attendance', 'add')) {
            abort(403, 'Unauthorized access to attendance.');
        }
        $tenantId = getTenantId();

        try {

            $validated = $request->validate([
                'date' => 'required|date',
                'employee_id' => 'required|exists:employees,id',
                'status' => 'required|in:present,absent,leave,week_off,holiday,half_day,compensate',
            ]);

             //  Reporting Manager Restriction
             //$allowedEmployeeIds = PermissionHelper::getAllowedEmployeeIds();

            //  if (!in_array($validated['employee_id'], $allowedEmployeeIds)) {
            // abort(403, 'You can only manage your own/team attendance.');
            //  }

             $manageableIds = PermissionHelper::getManageableEmployeeIds();

            if (!in_array($validated['employee_id'], $manageableIds)) {
                abort(403, 'Unauthorized action.');
            }

            $employee = Employee::where('tenant_id', $tenantId)->with('shiftTime')
                ->find($validated['employee_id']);

            if (!$employee) {
                Log::warning('Employee not found', ['employee_id' => $validated['employee_id']]);
                return back()->with('error', 'Employee not found');
            }

            $data = [
                'employee_id' => $validated['employee_id'],
                'date' => $validated['date'],
                'status' => $validated['status'],
                'marked_by' => auth()->id(),
                'tenant_id' => $tenantId,
            ];

            $date = Carbon::parse($validated['date'])->toDateString();

            if ($validated['status'] === 'present' && $employee->shiftTime) {

                $startTime = Carbon::parse($employee->shiftTime->start_time)->format('H:i:s');
                $endTime   = Carbon::parse($employee->shiftTime->end_time)->format('H:i:s');

                $data['day_in']  = Carbon::parse($date . ' ' . $startTime)->format('Y-m-d H:i:s');
                $data['day_out'] = Carbon::parse($date . ' ' . $endTime)->format('Y-m-d H:i:s');

                $start = Carbon::parse($data['day_in']);
                $end   = Carbon::parse($data['day_out']);

                $totalMinutes = $start->diffInMinutes($end);

                $data['total_hours'] = round($totalMinutes / 60, 2);
            } else {
                Log::info('Non-present status or no shift assigned', [
                    'employee_id' => $validated['employee_id'],
                    'status' => $validated['status']
                ]);
            }

            $oldAttendance = Attendance::where([
                'employee_id' => $validated['employee_id'],
                'date' => $validated['date'],
            ])->where('tenant_id', $tenantId)->first();

            $oldData = $oldAttendance ? $oldAttendance->toArray() : null;

            $attendance = Attendance::updateOrCreate(
                [
                    'employee_id' => $validated['employee_id'],
                    'date' => $validated['date'],
                     'tenant_id' => $tenantId,
                ],
                $data
            );

             $this->updateAttenedenceTimeStatus($attendance);

            //  $this->actionTrailRepository->storeActionTrail([
            //     'table_name' => 'attendances',
            //     'reference_id' => $attendance->id,
            //     'action' => 'add',
            //     'old_details' => $oldData,
            //     'details' => $attendance->fresh()->toArray(),
              
            //     'status' => 'success',
            // ]);

           // return back()->with('success', 'Attendance marked successfully.');

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Attendance marked successfully.'
                ]);
            }

            return back()->with('success', 'Attendance marked successfully.');

        } catch (\Exception $e) {

            Log::error('Attendance Error', [
                'message' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile(),
                'request' => $request->all()
            ]);

            return back()->with('error', 'Something went wrong! Check logs.');
        }
    }
    
    public function mark(Request $request)
    {
          if (!PermissionHelper::checkPermission('attendance', 'add')) {
            abort(403, 'Unauthorized access to attendance.');
        }
        $tenantId = getTenantId();

        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'status' => 'required|in:present,absent,leave,awoi,holiday,half_day',
            'day_in' => 'nullable|date_format:H:i',
            'day_out' => 'nullable|date_format:H:i|after:day_in',
            'notes' => 'nullable|string|max:500',
        ]);

            // $allowedEmployeeIds = PermissionHelper::getAllowedEmployeeIds();

            // if (!in_array($validated['employee_id'], $allowedEmployeeIds)) {
            //     abort(403, 'You can only manage your own/team attendance.');
            // }

            $manageableEmployeeIds = PermissionHelper::getManageableEmployeeIds();

            if (!in_array($validated['employee_id'], $manageableEmployeeIds)) {
                abort(403, 'You can only manage your team attendance.');
            }

        $period = \Carbon\CarbonPeriod::create($validated['start_date'], $validated['end_date']);

        $holidays = \App\Models\Holiday::where('tenant_id', $tenantId)
              ->where(function($q) use ($validated) {
            $q->whereBetween('from_date', [$validated['start_date'], $validated['end_date']])
              ->orWhereBetween('to_date', [$validated['start_date'], $validated['end_date']])
              ->orWhere(function($qq) use ($validated) {
                  $qq->where('from_date', '<=', $validated['start_date'])
                     ->where('to_date', '>=', $validated['end_date']);
              });
        })->get();

        foreach ($period as $dateObj) {
            $dateStr = $dateObj->toDateString();

            $currentStatus = $validated['status'];

            $isHoliday = $holidays->contains(function($h) use ($dateObj) {
                return $dateObj->between(\Carbon\Carbon::parse($h->from_date), \Carbon\Carbon::parse($h->to_date));
            });

            if ($isHoliday) {
                $currentStatus = 'holiday';
            } elseif ($dateObj->isSunday()) {
                $currentStatus = 'week_off';
            }
            

            $data = [
                'employee_id' => $validated['employee_id'],
                'date' => $dateStr,
                'status' => $currentStatus,
                'marked_by' => auth()->id(),
            ];

             $employee = Employee::where('tenant_id', $tenantId)->find($validated['employee_id']);
             if($employee){
                $data['shift_time_id']= $employee->shift_time_id;
             }

            if ($currentStatus === $validated['status'] && !empty($validated['day_in'])) {
                $data['day_in'] = \Carbon\Carbon::parse($dateStr . ' ' . $validated['day_in'])->format('Y-m-d H:i:s');
            }

            if ($currentStatus === $validated['status'] && !empty($validated['day_out'])) {
                $data['day_out'] = \Carbon\Carbon::parse($dateStr . ' ' . $validated['day_out'])->format('Y-m-d H:i:s');
            }

            if (!empty($validated['notes'])) {
                $data['notes'] = $validated['notes'];
            }

            $oldAttendance = Attendance::where('tenant_id', $tenantId)
                        ->where('employee_id', $validated['employee_id'])
                        ->where('date', $dateStr)
                        ->first();


           $oldData = $oldAttendance ? $oldAttendance->toArray() : null;

            $attendance = Attendance::updateOrCreate(
                        [
                            'tenant_id'   => $tenantId,
                            'employee_id' => $validated['employee_id'],
                            'date'        => $dateStr,
                        ],
                        array_merge($data, [
                            'tenant_id' => $tenantId
                        ])
                    );

            $this->actionTrailRepository->storeActionTrail([
                'table_name' => 'attendances',
                 'reference_id' => $attendance->id,
                'action' => 'add',
                'old_details' => $oldData,
                'details' => [
                    'employee_id' => $validated['employee_id'],
                    'date' => $dateStr,
                    'status' => $currentStatus,
                ]
            ]);
        }

        return back()->with('success', 'Attendance marked successfully for the selected date range.');
    }

    public function leaves(Request $request)
    {
         if (!PermissionHelper::checkPermission('leaves-applications', 'view')) {
            abort(403, 'Unauthorized access to leaves-applications.');
        }
        $tenantId = getTenantId();
         $query = Leave::with([
            'employee' => function ($q) use ($tenantId) {
                $q->where('tenant_id', $tenantId);
            }
        ])
        ->where('tenant_id', $tenantId)
        ->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('employee', function ($q) use ($search , $tenantId) {
                $q->where('tenant_id', $tenantId);
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('employee_code', 'like', "%{$search}%");
            });
        }

        if ($request->filled('date')) {
            $date = $request->date;
            $query->where(function ($q) use ($date) {
                $q->whereDate('from_date', '<=', $date)
                  ->whereDate('to_date', '>=', $date);
            });
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $leaves = $query->paginate(20)->appends($request->query());
        $employees = Employee::where('tenant_id', $tenantId)
                   ->whereIn('status', ['active', 'probation', 'notice_period'])->orderBy('full_name')->get();

        
        return view('admin.attendance.leaves', compact('leaves', 'employees'));
    }

    public function applyLeave(Request $request)
    {
         if (!PermissionHelper::checkPermission('leaves-applications', 'add')) {
            abort(403, 'Unauthorized access to leaves-applications.');
        }
        $tenantId = getTenantId();

        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'type' => 'required|in:casual,sick,privilege,medical,unpaid,compensate,paid,halfday_paid,halfday_unpaid',
            'from_date' => 'required|date',
            'to_date' => 'required|date|after_or_equal:from_date',
            'reason' => 'required|string|max:1000',
        ]);

        // $allowedEmployeeIds = PermissionHelper::getAllowedEmployeeIds();

            // if (!in_array($validated['employee_id'], $allowedEmployeeIds)) {
            //     abort(403, 'You can only apply leave for your own/team members.');
            // }

        $employee = Employee::where('tenant_id', $tenantId)
                ->where('id', $validated['employee_id'])
                ->first();
        
        if (!$employee) {
            return back()->withErrors(['leave_error' => 'Employee not found.'])->withInput();
        }

        $from = \Carbon\Carbon::parse($validated['from_date']);
        $to = \Carbon\Carbon::parse($validated['to_date']);
        $days = $from->diffInDays($to) + 1;

        // Fetch pending paid leave from leave_trackers table
        $leaveTracker = LeaveTracker::where('tenant_id', $tenantId)->where('employee_id', $employee->id)->first();
        $paid_leave_remaining = $leaveTracker?->balance ?? 0;

        // ✅ First check sufficient balance
         if ($validated['type'] === 'paid' && $days > $paid_leave_remaining) {
            
            return back()->withErrors([
                'leave_error' => 'The selected employee does not have sufficient leave balance.'
            ])->withInput();
        }

        // Paid leave limit check
        $max_apply_leave = 3;
        if ($validated['type'] === 'paid' && $days > $max_apply_leave) {
            return back()->withErrors([
                'leave_error' => "You cannot apply more than {$max_apply_leave} paid leave days."
            ])->withInput();
        }

        // Paid leave restriction (confirmation month block)
        if (in_array($validated['type'], ['paid']) && !empty($employee->confirmed_at)) {
            $confirmMonth = \Carbon\Carbon::parse($employee->confirmed_at)->format('Y-m');
            $period = \Carbon\CarbonPeriod::create($validated['from_date'], $validated['to_date']);

            foreach ($period as $date) {
                if ($date->format('Y-m') === $confirmMonth) {
                    return back()->withErrors([
                        'leave_error' => 'Paid leave cannot be applied in the employee\'s confirmation month.'
                    ])->withInput();
                }
            }
        }

        $leave =Leave::create([
            'employee_id' => $validated['employee_id'],
            'type' => $validated['type'],
            'from_date' => $validated['from_date'],
            'to_date' => $validated['to_date'],
            'days' => $days,
            'tenant_id' => $tenantId,
            'reason' => $validated['reason'],
            'status' => 'pending',
        ]);
        
        $leave = Leave::where('tenant_id', $tenantId)->find($leave->id);
        
        $this->addActionTrail(null, $leave, 'leaves', 'add');

        $this->actionTrailRepository->storeActionTrail([
            'table_name'   => 'leaves',
            'reference_id' => $leave->id,
            'action'       => 'leave_applied',
        
            'details'      => $leave->toArray(),
        ]);

        return back()->with('success', 'Leave application submitted.');
    }

    public function approveLeave(Leave $leave)
    {
         if (!PermissionHelper::checkPermission('leaves-applications', 'edit')) {
            abort(403, 'Unauthorized access to leaves-applications.');
        }

        $oldData = $leave->toArray();

        $oldData = $leave;
        $leave->update([
            'status' => 'approved',
            'approved_at' => now(),
            'approved_by' => auth()->id(),
        ]);
        $this->actionTrailRepository->storeActionTrail([
            'table_name'   => 'leaves',
            'reference_id' => $leave->id,
            'action'       => 'leave_approved',
            'old_details'  => $oldData,
            'details'      => $leave->fresh()->toArray(),
        ]);
        $this->attendanceRepository->updateLeaveOnAttendance($leave);
           
        $this->addActionTrail($oldData, $leave, 'leaves', 'edit');

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Leave approved successfully.']);
        }
        
        return back()->with('success', 'Leave approved successfully.');
    }

    public function rejectLeave(Leave $leave, Request $request)
    {
         if (!PermissionHelper::checkPermission('leaves-applications', 'edit')) {
            abort(403, 'Unauthorized access to leaves-applications.');
        }
        $request->validate([
            'rejection_reason' => 'required|string|max:500',
        ]);
        
        $oldData = $leave;

        $leave->update([
            'status' => 'rejected',
            'rejection_reason' => $request->input('rejection_reason'),
        ]);
   
        $this->addActionTrail($oldData, $leave, 'leaves');

        if ($request->ajax() || $request->wantsJson()) {
        return response()->json(['success' => true, 'message' => 'Leave rejected successfully.']);
     }
    

        return back()->with('success', 'Leave rejected.');
    }

    /**
     * Update attendance status (Super Admin only)
     */

    public function updateStatus(Request $request, Attendance $attendance)
    {
        if (!PermissionHelper::checkPermission('attendance', 'edit')) {
            abort(403, 'Unauthorized access to attendance.');
        }

        $manageableEmployeeIds = PermissionHelper::getManageableEmployeeIds();

        if (!in_array($attendance->employee_id, $manageableEmployeeIds)) {
            abort(403, 'You can only manage your team attendance.');
        }

        $validated = $request->validate([
            'status' => 'required|in:present,absent,leave,week_off,holiday,half_day,compensate',
        ]);
         
        $oldData = $attendance;
        
        $attendance->update(['status' => $validated['status']]);
        
        $this->addActionTrail($oldData, $attendance, 'attendances');

        $this->updateAttenedenceTimeStatus($attendance);        
        

        // return back()->with('success', 'Attendance status updated to ' . ucfirst(str_replace('_', ' ', $validated['status'])));
        return response()->json([
            'success' => true,
            'message' => 'Attendance status updated to '.ucfirst(str_replace('_',' ', $validated['status']))
        ]);
    }
  

    public function updateAttenedenceTimeStatus($attendance)
    {
        $tenantId = getTenantId();
        $employee = Employee::where('tenant_id', $tenantId)->with('shiftTime')->find($attendance->employee_id);

        $dataStatus = [
            'day_in'      => null,
            'day_out'     => null,
            'total_hours' => 0,
        ];

        $validStatuses = ['present', 'half_day'];
        $oldData = $attendance;
       
        if (in_array($attendance->status, $validStatuses, true) && $employee?->shiftTime) {
            
            $startCarbon = Carbon::parse($employee->shiftTime->start_time);
            $endCarbon   = Carbon::parse($employee->shiftTime->end_time);

            // Half Day: End time ko start time + 4:30 hrs set karein
            if ($attendance->status === 'half_day') {
                $endCarbon = $startCarbon->copy()->addHours(4)->addMinutes(30);
            }

            $startTime = $startCarbon->format('H:i:s');
            $endTime   = $endCarbon->format('H:i:s');

            // ✅ FIX: Sirf DATE part nikalein (Y-m-d), taaki double time error na aaye
            $dateOnly = Carbon::parse($attendance->date)->format('Y-m-d');

            // ✅ SAFE: Date + Time combine karein bina string concatenation ke
            $dayIn  = Carbon::parse($dateOnly)->setTimeFromTimeString($startTime);
            $dayOut = Carbon::parse($dateOnly)->setTimeFromTimeString($endTime);

            $dataStatus['day_in']      = $dayIn->format('Y-m-d H:i:s');
            $dataStatus['day_out']     = $dayOut->format('Y-m-d H:i:s');
            $dataStatus['total_hours'] = round($dayIn->diffInMinutes($dayOut) / 60, 2);
        }
       
        $attendance->update($dataStatus);

        $this->addActionTrail($oldData, $attendance, 'attendances', $attendance->status);
    }

    public function updateType(Request $request, Leave $leave)
    {
        if (!PermissionHelper::checkPermission('leaves-applications', 'edit')) {
            abort(403, 'Unauthorized access to leaves-applications.');
        }
        // if ($leave->status !== 'pending') {
        //     return back()->with('error', 'Only pending leaves can be modified.');
        // }

        $validated = $request->validate([
            'type' => 'required|in:casual,sick,privilege,medical,unpaid,compensate,paid,halfday_paid,halfday_unpaid',
        ]);

        $oldData = $leave;

        $leave->update(['type' => $validated['type']]);
        
        $this->addActionTrail($oldData, $leave, 'leaves');
        
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Leave type updated successfully.']);
        }
        
        return back()->with('success', 'Leave type updated successfully.');
    }

    //working code
    /*public function leaveTracker(Request $request)
    {
        try {

            $query = Employee::with(['department', 'leaves']);

            // =====================================
            // SEARCH FILTER
            // =====================================

            if ($request->filled('search')) {

                $search = $request->search;

                $query->where(function ($q) use ($search) {

                    $q->where('full_name', 'like', "%{$search}%")
                    ->orWhere('employee_code', 'like', "%{$search}%");

                });
            }

            // =====================================
            // DEPARTMENT FILTER
            // =====================================

            if ($request->filled('department')) {

                $query->where('department_id', $request->department);

            }

            // =====================================
            // STATUS FILTER
            // =====================================

            if ($request->filled('status')) {

                $query->where('status', $request->status);

            }

            // =====================================
            // EMPLOYEE DATA
            // =====================================

            $trackers = $query
                ->latest()
                ->paginate(20)
                ->appends($request->query());

            // =====================================
            // LEAVE CALCULATIONS
            // =====================================

            foreach ($trackers as $employee) {

                // Joining Date
                // $joiningDate = \Carbon\Carbon::parse($employee->date_of_joining);
                // // 90 Days Probation End
                // $probationEnd = $joiningDate->copy()->addDays(90);

                // =====================================
                // PROBATION END DATE
                // =====================================

                $probationEnd = $employee->probation_end_date
                ? \Carbon\Carbon::parse($employee->probation_end_date)
                : null;

                // Default Values
                $employee->carried_fwd = 0;
                $employee->total_entitled = 0;
                $employee->used = 0;
                $employee->pending = 0;
                $employee->balance = 0;
                $employee->percent = 0;

                // =====================================
                // AFTER PROBATION ONLY
                // =====================================

              if ($probationEnd && now()->gte($probationEnd)) {

                    // Complete Months
                    $months = floor($probationEnd->diffInDays(now()) / 30);

                    // 1.5 Leave Per Month
                    $employee->total_entitled = $months * 1.5;

                    // =====================================
                    // USED LEAVE COUNT
                    // =====================================

                    $employee->used = $employee->leaves()
                        ->where('type', 'paid')
                        ->where('status', 'approved')
                        ->sum('days');

                    // =====================================
                    // PENDING LEAVE COUNT
                    // =====================================

                    $employee->pending = $employee->leaves()
                        ->where('type', 'paid')
                        ->where('status', 'pending')
                        ->sum('days');

                    // =====================================
                    // UNUSED LEAVE
                    // =====================================

                    $unusedLeave =
                        $employee->total_entitled - $employee->used;

                    // =====================================
                    // CARRY FORWARD
                    // MAX 6
                    // =====================================

                
                    $employee->carried_fwd =
                        $unusedLeave > 0
                            ? min($unusedLeave, 6)
                            : 0;

                    // =====================================
                    // BALANCE
                    // =====================================

                    $employee->balance =
                        $employee->total_entitled - $employee->used;

                    // =====================================
                    // PROGRESS BAR %
                    // =====================================

                    $employee->percent =
                        $employee->total_entitled > 0
                            ? ($employee->used / $employee->total_entitled) * 100
                            : 0;
                }

                // =====================================
                // SAVE / UPDATE LEAVE TRACKER
                // =====================================

                LeaveTracker::updateOrCreate(

                    [
                        'employee_id' => $employee->id
                    ],

                    [
                        'tenant_id'      => $employee->tenant_id ?? null,

                        'carried_fwd'    => $employee->carried_fwd,

                        'total_entitled' => $employee->total_entitled,

                        'used'           => $employee->used,

                        'pending'        => $employee->pending,

                        'balance'        => $employee->balance,

                        'status'         => $employee->status == 'active'
                                                ? 'active'
                                                : 'inactive',
                    ]
                );
            }

            // =====================================
            // DEPARTMENTS
            // =====================================

            $departments = Department::pluck('name', 'id');

            return view(
                'admin.attendance.leaves-tracker',
                compact('trackers', 'departments')
            );

        } catch (\Exception $e) {

            return back()->with(
                'error',
                $e->getMessage()
            );
        }
    }*/


    public function leaveTracker(Request $request)
    {
          if (!PermissionHelper::checkPermission('leaves-applications', 'view')) {
            abort(403, 'Unauthorized access to leaves-applications.');
         }
        try {

        $tenantId = getTenantId();

        $query = Employee::with([
            'department' => function ($q) use ($tenantId) {
                $q->where('tenant_id', $tenantId);
            },
            'leaves' => function ($q) use ($tenantId) {
                $q->where('tenant_id', $tenantId);
            }
        ])->where('tenant_id', $tenantId);

            // =====================================
            // SEARCH FILTER
            // =====================================
            if ($request->filled('search')) {

                $search = $request->search;

                $query->where(function ($q) use ($search) {
                    $q->where('full_name', 'like', "%{$search}%")
                    ->orWhere('employee_code', 'like', "%{$search}%");
                });
            }

            // =====================================
            // DEPARTMENT FILTER
            // =====================================
            if ($request->filled('department')) {
                $query->where('department_id', $request->department);
            }

            // =====================================
            // STATUS FILTER
            // =====================================
            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }

            // =====================================
            // EMPLOYEE DATA
            // =====================================
            $trackers = $query->latest()
                ->paginate(20)
                ->appends($request->query());



            // =================================================

            // $employees = Employee::with(['department', 'leaves']);
            $employees = Employee::with([
                    'department' => function ($q) use ($tenantId) {
                        $q->where('tenant_id', $tenantId);
                    },
                    'leaves' => function ($q) use ($tenantId) {
                        $q->where('tenant_id', $tenantId);
                    }
                ])
                ->where('tenant_id', $tenantId);

            $trackersupdates = $employees->latest()->get();

                // =================================================
            // =====================================
            // LEAVE CALCULATION
            // =====================================
            foreach ($trackersupdates as $employee) {

                    $probationEnd = $employee->probation_end_date
                        ? \Carbon\Carbon::parse($employee->probation_end_date)
                        : null;

                    // Default values
                    $employee->carried_fwd = 0;
                    $employee->total_entitled = 0;
                    $employee->used = 0;
                    $employee->pending = 0;
                    $employee->balance = 0;
                    $employee->percent = 0;

                    if ($probationEnd && now()->gte($probationEnd)) {

                        // =====================================
                        // LEAVE USABLE FROM NEXT MONTH
                        // Example:
                        // Probation End = 1 Feb
                        // Leave usable from = 1 March
                        // =====================================
                        $usableDate = (clone $probationEnd)
                            ->addMonth()
                            ->startOfMonth();

                        // =====================================
                        // CURRENT YEAR ENTITLEMENT
                        // =====================================
                        $months = floor($probationEnd->diffInDays(now()) / 30);

                        $employee->total_entitled = $months * 1.5;

                    // =====================================
                    // USED LEAVES
                    // =====================================
                    $employee->used = $employee->leaves()
                        ->whereIn('type', ['paid', 'halfday_paid'])
                        ->where('status', 'approved')
                        ->whereDate('from_date', '>=', $usableDate)
                        ->get()
                        ->sum(function ($leave) {

                            return $leave->type === 'halfday_paid'
                                ? 0.5
                                : $leave->days;

                        });


                    // =====================================
                    // PENDING LEAVES
                    // =====================================

                    $employee->pending = $employee->leaves()
                        ->whereIn('type', ['paid', 'halfday_paid'])
                        ->where('status', 'pending')
                        ->whereDate('from_date', '>=', $usableDate)
                        ->get()
                        ->sum(function ($leave) {

                            return $leave->type === 'halfday_paid'
                                ? 0.5
                                : $leave->days;

                        });

                    // =====================================
                    // UPDATE MAIN TRACKER TABLE
                    // =====================================
                    $unusedLeave = $employee->total_entitled - $employee->used;

                    // =====================================
                    // CARRY FORWARD (MAX 6)
                    // =====================================
                    // $carryForward = $unusedLeave > 0 ? min($unusedLeave, 6) : 0;

                    // $employee->carried_fwd = $carryForward;

                    $probationEnd = $employee->probation_end_date
                            ? \Carbon\Carbon::parse($employee->probation_end_date)
                            : null;

                        // Default
                        $carryForward = 0;

                        // Carry forward only after 1 year from probation end date
                        if (
                            $probationEnd &&
                            now()->greaterThanOrEqualTo(
                                (clone $probationEnd)->addYear()
                            )
                        ) {

                            $carryForward = $unusedLeave > 0
                                ? min($unusedLeave, 6)
                                : 0;
                        }

                        $employee->carried_fwd = $carryForward;


                    // =====================================
                    // BALANCE
                    // // =====================================
                    $employee->balance = $employee->total_entitled - $employee->used;
                        //             $employee->balance =
                        // ($employee->total_entitled + $employee->carried_fwd) - $employee->used;

                    // =====================================
                    // PERCENT
                    // =====================================
                    $employee->percent = $employee->total_entitled > 0
                        ? ($employee->used / $employee->total_entitled) * 100
                        : 0;

                    // =====================================
                    // YEAR RANGE (IMPORTANT)
                    // =====================================
                    $startDate = $probationEnd;
                    $endDate = \Carbon\Carbon::parse($probationEnd)->addYear();

                    // =====================================
                    // SAVE CARRY FORWARD HISTORY
                    // =====================================
                    $oldCF = LeaveCarryForward::where([
                        'employee_id' => $employee->id,
                        'tenant_id'   => $tenantId,
                        'start_date'  => $startDate,
                    ])->first();

                    $cfRecord = LeaveCarryForward::updateOrCreate(
                        [
                            'employee_id' => $employee->id,
                            'start_date'  => $startDate,
                             'tenant_id'   => $tenantId,
                        ],
                        [
                            'end_date'      => $endDate,
                            'carried_leave' => $carryForward,
                        ]
                    );

                    $this->addActionTrail($oldCF, $cfRecord, 'leave_carry_forwards', 'update');

                    // =====================================
                    // UPDATE MAIN TRACKER TABLE
                    // =====================================
                    $oldTracker = LeaveTracker::where('employee_id', $employee->id)->where('tenant_id', $tenantId)->first();

                    $trackerRecord = LeaveTracker::updateOrCreate(
                        [
                            'employee_id' => $employee->id
                        ],
                        [
                            'tenant_id'      => $employee->tenant_id ?? null,
                            'carried_fwd'    => $employee->carried_fwd,
                            'total_entitled' => $employee->total_entitled,
                            'used'           => $employee->used,
                            'pending'        => $employee->pending,
                            'balance'        => $employee->balance,
                            'status'         => $employee->status == 'active' ? 'active' : 'inactive',
                        ]
                    );

                    $this->addActionTrail($oldTracker, $trackerRecord, 'leave_trackers', 'update');
        
                }
            }

            // =====================================
            // DEPARTMENTS
            // =====================================
            $departments = Department::where('tenant_id', $tenantId)->pluck('name', 'id');

            return view('admin.attendance.leaves-tracker', compact('trackers', 'departments'));

        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }


    public function getEmployeeBalance(Employee $employee)
    {
        $tenantId = getTenantId();
        $tracker = LeaveTracker::where('tenant_id', $tenantId)->where('employee_id', $employee->id)->first();
        $balance = $tracker?->balance ?? 0;
        
        $allowPaid = true;
        
        // Hide paid leave if employee is on probation
        if ($employee->status === 'probation') {
            $allowPaid = false;
        }
        
        // Hide paid leave if balance is 0 or less
        if ($balance <= 0) {
            $allowPaid = false;
        }

        // Hide paid leave in confirmation month
        if (!empty($employee->confirmed_at)) {
            if (Carbon::parse($employee->confirmed_at)->format('Y-m') === now()->format('Y-m')) {
                $allowPaid = false;
            }
        }
        
        return response()->json([
            'balance' => $balance,
            'allow_paid' => $allowPaid
        ]);
    }
    
    public function addActionTrail($oldData, $table, $tableName='leaves', $action='edit')
    {
        $table = $table->fresh();

        $this->actionTrailRepository->storeActionTrail([
            'table_name' => $tableName,
            'reference_id' => $table->id,
            'action' => $action,
            'old_details' => is_array($oldData)
                            ? $oldData
                            : ($oldData ? $oldData->toArray() : null),
            'details' => $table->toArray(),
            'status' => 'success',
        ]);
    }


    /*public function export(Request $request)
    {
        // if (!PermissionHelper::checkPermission('attendance', 'view')) {
        //     abort(403, 'Unauthorized access to attendance.');
        // }

        try {


            $user = auth()->user();

            if (!$user->isAdmin() && !$user->isSuperAdmin()) {
                abort(403, 'Unauthorized access.');
            }

            $tenantId = getTenantId();
            $fromDate = $request->input('from_date', now()->toDateString());
            $toDate   = $request->input('to_date', now()->toDateString());
            $search = $request->input('search');
            $departmentId = $request->input('department');
            // $allowedEmployeeIds = PermissionHelper::getAllowedEmployeeIds();
            $period = CarbonPeriod::create($fromDate, $toDate);

              // Holidays same as index
                $holidays = Holiday::where('tenant_id',$tenantId)
                ->where(function($q) use($fromDate,$toDate){

                    $q->whereBetween('from_date',[$fromDate,$toDate])
                    ->orWhereBetween('to_date',[$fromDate,$toDate])
                    ->orWhere(function($qq) use($fromDate,$toDate){

                        $qq->where('from_date','<=',$fromDate)
                        ->where('to_date','>=',$toDate);

                    });

                })->get();
            $employees = Employee::with([
                'department' => function($q) use($tenantId){
                    $q->where('tenant_id',$tenantId);
                },

                'shiftTime' => function($q) use($tenantId){
                    $q->where('tenant_id',$tenantId);
                },

                'attendances' => function ($q) use ($fromDate,$toDate,$tenantId){

                    $q->where('tenant_id',$tenantId)
                    ->whereBetween('date',[$fromDate,$toDate])
                    ->with([
                        'breaks'=>function($b) use($tenantId){
                            $b->where('tenant_id',$tenantId);
                        },
                        'shiftTime'=>function($s) use($tenantId){
                            $s->where('tenant_id',$tenantId);
                        }
                    ])
                    ->orderBy('date');

                }

            ])

            ->where('tenant_id',$tenantId)
            ->where('status', '!=', 'exited')
            // ->whereIn('id',$allowedEmployeeIds)

            ->where(function($q) use($fromDate){
                $q->whereNull('deleted_at')
                ->orWhereDate('deleted_at','>=',$fromDate);

            })

            ->when($departmentId,function($q) use($departmentId){
                $depts=array_filter((array)$departmentId);
                if(!empty($depts)){
                    $q->whereIn('department_id',$depts);
                }

            })

            ->when($search,function($q) use($search){
                $q->where(function($qq) use($search){
                    $qq->where('full_name','LIKE',"%{$search}%")
                    ->orWhere('employee_code','LIKE',"%{$search}%");
                });
            })
            ->get();

            $filename = "attendance_".now()->format('Y-m-d_H-i-s').".csv";
            $headers=[
                "Content-Type"=>"text/csv",
                "Content-Disposition"=>"attachment; filename=$filename",
                "Cache-Control"=>"no-cache"
            ];

            $columns=[
                'Employee',
                'Date',
                'Status',
                'Clock In',
                'Clock Out',
                'Break Sessions',
                'Total Time'
            ];

            // $callback=function() use($employees,$period,$columns){
                $callback=function() use($employees,$period,$columns,$holidays){

                $file=fopen('php://output','w');

                fputs($file,"\xEF\xBB\xBF");

                fputcsv($file,$columns);
                foreach($employees as $emp){

                    foreach($period as $date){

                        // employee offboarding check
                        if(
                            $emp->offboarding &&
                            $emp->offboarding->last_working_day &&
                            $date->gt(
                                Carbon::parse($emp->offboarding->last_working_day)
                            )
                        ){
                            continue;
                        }

                        $att=$emp->attendances->first(function($a) use($date){

                            return Carbon::parse($a->date)->toDateString()
                            ==
                            $date->toDateString();

                        });

                        // same as index status logic

                    $isHoliday=$holidays->contains(function($h) use($date){

                        return $date->between(
                            Carbon::parse($h->from_date),
                            Carbon::parse($h->to_date)
                        );

                    });



                    if($att){

                        $status=ucfirst(
                            str_replace('_',' ',$att->status)
                        );

                    }
                    elseif($isHoliday){

                        $status="Holiday";

                    }
                    elseif($date->isSunday()){

                        $status="Week Off";

                    }
                    else{

                        $status="Absent";

                    }

                        // shift time
                        $shift='-';

                        if($att?->shiftTime){

                            $shift =
                            Carbon::parse($att->shiftTime->start_time)->format('h:i A')
                            .' - '.
                            Carbon::parse($att->shiftTime->end_time)->format('h:i A');

                        }
                        elseif($emp->shiftTime){

                            $shift =
                            Carbon::parse($emp->shiftTime->start_time)->format('h:i A')
                            .' - '.
                            Carbon::parse($emp->shiftTime->end_time)->format('h:i A');

                        }

                        // break time

                        // $breakTime='-';

                        // if($att && $att->breaks->count()){

                        //     $minutes=$att->breaks->sum('duration_minutes');

                        //     $breakTime=$minutes.' Minutes';

                        // }

                        $breakSessions = '-';

                        if($att && $att->breaks->count()){

                            $breakSessions = $att->breaks->map(function($break){

                                return 
                                ($break->break_start 
                                    ? Carbon::parse($break->break_start)->format('h:i:s A') 
                                    : '-')
                                .' - '.
                                ($break->break_end 
                                    ? Carbon::parse($break->break_end)->format('h:i:s A') 
                                    : 'On Going')
                                .
                                ($break->formatted_duration 
                                    ? ' ('.$break->formatted_duration.')'
                                    : '');

                            })->implode("\n");

                        }



                        fputcsv($file,[


                            // Employee column
                            ($emp->full_name ?? '-')
                            .' | Code: '
                            .($emp->employee_code ?? '-')
                            .' | Dept: '
                            .($emp->department ?? '-'),

                            // Date column
                            $date->format('d M Y')
                            .' | Shift: '.$shift,

                            // $att
                            // ? ucfirst(str_replace('_',' ',$att->status))
                            // :'Absent',

                               $status,


                            

                            ($att && $att->day_in)
                            ? Carbon::parse($att->day_in)->format('h:i A')
                            :'-',

                            ($att && $att->day_out)
                            ? Carbon::parse($att->day_out)->format('h:i A')
                            :'-',

                            // Break Time
                            // $breakTime,
                            $breakSessions,

                            // Working Time
                            // ($att && $att->total_hours)
                            // ? $att->total_hours.' Hours'
                            // :'-'

                            ($att)
                                ?
                                "Break: ".($att->break_time_formatted ?? '-')
                                ."\nWorking: ".($att->total_hours_formatted ?? '-')
                                :
                                '-'

                        ]);

                    }

                }


                fclose($file);

            };


            return response()->stream($callback,200,$headers);


        }catch(\Exception $e){

            Log::error('Attendance Export Error : '.$e->getMessage());

            return back()->with(
                'error',
                'Unable to export attendance.'
            );

        }
    }*/

        
  
    public function export(Request $request)
    {
        try {
            $user = auth()->user();
                if (!$user->isAdmin() && !$user->isSuperAdmin()) {
                    abort(403, 'Unauthorized access.');
                }

            $tenantId = getTenantId();

            $fromDate = $request->input('from_date', now()->toDateString());
            $toDate   = $request->input('to_date', now()->toDateString());

            $period = CarbonPeriod::create($fromDate, $toDate);

            $search = $request->input('search');
            $departmentId = $request->input('department');
            $filterStatus = $request->input('status');

            /*
            |--------------------------------------------------------------------------
            | Holidays Same As Index
            |--------------------------------------------------------------------------
            */

            $holidays = \App\Models\Holiday::where('tenant_id', $tenantId)
                ->where(function($q) use ($fromDate, $toDate) {
                    $q->whereBetween('from_date', [$fromDate, $toDate])
                    ->orWhereBetween('to_date', [$fromDate, $toDate])
                    ->orWhere(function($qq) use ($fromDate, $toDate) {
                        $qq->where('from_date', '<=', $fromDate)
                        ->where('to_date', '>=', $toDate);
                    });
                })
                ->get();
            
            $attendanceHolidays = Attendance::where('tenant_id', $tenantId)
                ->where('status', 'holiday')
                ->where(function($q) use ($fromDate, $toDate) {
                    $q->whereBetween('date', [$fromDate, $toDate])
                    ->orWhereBetween('date', [$fromDate, $toDate])
                    ->orWhere(function($qq) use ($fromDate, $toDate) {
                        $qq->where('date', '<=', $fromDate)
                        ->where('date', '>=', $toDate);
                    });
                })
                ->get();

            /*
            |--------------------------------------------------------------------------
            | Employee Query Same As Index Table View
            |--------------------------------------------------------------------------
            */

            // $employees = Employee::with([
            //     'offboarding' => function ($q) use ($tenantId) {
            //         $q->where('tenant_id', $tenantId);
            //     },

            //     'shiftTime' => function ($q) use ($tenantId) {
            //         $q->where('tenant_id', $tenantId);
            //     },

            //     'department' => function ($q) use ($tenantId) {
            //         $q->where('tenant_id', $tenantId);
            //     },


            //     'attendances' => function ($q) use ($fromDate, $toDate, $tenantId, $filterStatus) {
            //         $q->where('tenant_id', $tenantId);
            //         if (!empty($filterStatus)) {
            //         $q->where('status', $filterStatus);
            //     }
            //         $q->whereBetween('date', [$fromDate, $toDate])
            //         ->with([
            //             'breaks' => function ($b) use ($tenantId) {
            //                 $b->where('tenant_id', $tenantId);
            //             },
            //             'shiftTime' => function ($s) use ($tenantId) {
            //                 $s->where('tenant_id', $tenantId);
            //             }
            //         ])
            //         ->orderBy('date');
            //     }
            // ])
            // ->where('tenant_id',$tenantId)

            //  ->where(function ($query) use ($fromDate, $toDate, $tenantId) {
            //     $query->where(function ($q) use ($fromDate, $toDate, $tenantId) {
            //         $q->where('status','exited')
            //         ->whereHas('attendances', function($att) use ($fromDate,$toDate,$tenantId){
            //             $att->where('tenant_id',$tenantId)
            //                 ->whereBetween('date',[$fromDate,$toDate]);
            //         });
            //     })
            //     ->orWhere('status','!=','exited');
            // })

            // ->where(function($q) use ($fromDate){
            //     $q->whereNull('deleted_at')
            //     ->orWhereDate('deleted_at','>=',$fromDate);
            // })

            // ->when($departmentId,function($q) use($departmentId){
            //     $depts = array_filter((array)$departmentId);
            //     if(!empty($depts)){
            //         $q->whereIn('department_id',$depts);
            //     }
            // })

            // ->when($search,function($q) use($search){
            //     $q->where(function($qq) use($search){
            //         $qq->where('full_name','LIKE',"%{$search}%")
            //         ->orWhere('employee_code','LIKE',"%{$search}%");
            //     });
            // })
            // ->get();

            $employees = Employee::with([
                'offboarding' => function ($q) use ($tenantId) {
                    $q->where('tenant_id', $tenantId);
                },

                'shiftTime' => function ($q) use ($tenantId) {
                    $q->where('tenant_id', $tenantId);
                },

                'department' => function ($q) use ($tenantId) {
                    $q->where('tenant_id', $tenantId);
                },

                'attendances' => function ($q) use ($fromDate, $toDate, $tenantId, $filterStatus) {

                    $q->where('tenant_id', $tenantId)
                        ->whereBetween('date', [$fromDate, $toDate])

                        ->when($filterStatus, function ($query) use ($filterStatus) {
                            $query->where('status', $filterStatus);
                        })

                        ->with([
                            'breaks' => function ($b) use ($tenantId) {
                                $b->where('tenant_id', $tenantId);
                            },

                            'shiftTime' => function ($s) use ($tenantId) {
                                $s->where('tenant_id', $tenantId);
                            }
                        ])

                        ->orderBy('date');
                }

            ])

            ->where('tenant_id', $tenantId)

            ->where(function ($query) use ($fromDate, $toDate, $tenantId) {

                $query->where(function ($q) use ($fromDate, $toDate, $tenantId) {

                    $q->where('status', 'exited')

                        ->whereHas('attendances', function ($att) use ($fromDate, $toDate, $tenantId) {

                            $att->where('tenant_id', $tenantId)
                                ->whereBetween('date', [$fromDate, $toDate]);

                        });

                })

                ->orWhere('status', '!=', 'exited');

            })

            ->where(function ($q) use ($fromDate) {

                $q->whereNull('deleted_at')
                    ->orWhereDate('deleted_at', '>=', $fromDate);

            })

            ->when($departmentId, function ($q) use ($departmentId) {

                $depts = array_filter((array) $departmentId);

                if (!empty($depts)) {
                    $q->whereIn('department_id', $depts);
                }

            })

            ->when($search, function ($q) use ($search) {

                $q->where(function ($qq) use ($search) {

                    $qq->where('full_name', 'LIKE', "%{$search}%")
                        ->orWhere('employee_code', 'LIKE', "%{$search}%");

                });

            })

            ->when($filterStatus, function ($q) use ($tenantId, $fromDate, $toDate, $filterStatus) {

                $q->whereHas('attendances', function ($att) use ($tenantId, $fromDate, $toDate, $filterStatus) {

                    $att->where('tenant_id', $tenantId)
                        ->whereBetween('date', [$fromDate, $toDate])
                        ->where('status', $filterStatus);

                });

            })

            ->get();




            $filename = "attendance_".now()->format('Y-m-d_H-i-s').".csv";


            $headers = [

                "Content-Type" => "text/csv",

                "Content-Disposition" => "attachment; filename=$filename",

                "Cache-Control" => "no-cache"

            ];


           $callback = function() use($employees, $period, $holidays, $attendanceHolidays, $filterStatus){


                $file = fopen('php://output','w');


                fputs($file,"\xEF\xBB\xBF");


                fputcsv($file,[

                    'Employee',
                    'Date',
                    'Status',
                    'Clock In',
                    'Clock Out',
                    'Break Sessions',
                    'Total Time'

                ]);

                foreach($employees as $emp){
                    $status = '';
                    foreach($period as $date){

                        // same as index
                        if(
                            $emp->offboarding &&
                            $emp->offboarding->last_working_day &&
                            $date->gt(
                                Carbon::parse($emp->offboarding->last_working_day)
                            )
                        ){
                            continue;
                        }
                        // same attendance find

                        $att = $emp->attendances->first(function($a) use($date){
                            return Carbon::parse($a->date)->toDateString()
                                ==
                            $date->toDateString();
                        });

                        $isHoliday = $holidays->contains(function($h) use($date){
                            return $date->between(
                                Carbon::parse($h->from_date),
                                Carbon::parse($h->to_date)
                            );
                        });

                        if(empty($isHoliday) && !empty($attendanceHolidays)) {
                            $isHoliday = $attendanceHolidays->contains(function ($h) use ($date) {
                                return $date->isSameDay(Carbon::parse($h->date));
                            });
                        }

                        // same status logic
                        if($att){
                            $status = ucfirst(
                                str_replace('_',' ',$att->status)
                            );
                        } elseif($date->isSunday()){
                            $status = "Week Off";
                        } elseif($isHoliday){
                            $status = "Holiday";
                        } else{
                            $status = "Absent";
                        }
                       if(!empty($filterStatus) && ucfirst($filterStatus) !== $status){
                        continue;
                       }
                        $breakSessions = '-';
                        if($att && $att->breaks->count()){

                            $breakSessions = $att->breaks->map(function($break){
                                return
                                ($break->break_start 
                                    ? Carbon::parse($break->break_start)->format('h:i:s A')
                                    : '-')

                                .' - '.

                                ($break->break_end
                                    ? Carbon::parse($break->break_end)->format('h:i:s A')
                                    : 'On Going')
                                .
                                ($break->formatted_duration
                                    ? ' ('.$break->formatted_duration.')'
                                    : '');
                            })->implode("\n");


                        }



                        fputcsv($file,[
                            ($emp->full_name ?? '-')
                            .' | Code: '
                            .($emp->employee_code ?? '-')
                            .' | Dept: '
                            .($emp->department ?? '-'),

                            $date->format('d M Y'),


                            $status,


                            $att?->day_in
                                ? Carbon::parse($att->day_in)->format('h:i A')
                                : '-',


                            $att?->day_out
                                ? Carbon::parse($att->day_out)->format('h:i A')
                                : '-',


                            $breakSessions,


                            $att
                            ?
                            "Break: ".($att->break_time_formatted ?? '-')
                            ."\nWorking: ".($att->total_hours_formatted ?? '-')
                            :
                            '-'

                        ]);

                    }                   
                }

               fclose($file);


            };



            return response()->stream(
                $callback,
                200,
                $headers
            );



        } catch(\Exception $e){


            Log::error(
                'Attendance Export Error : '.$e->getMessage()
            );


            return back()->with(
                'error',
                'Unable to export attendance.'
            );

        }
    }

   

    /****************************** END ****************************/ 
}
