<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\Attendance;
use App\Models\Leave;
use App\Models\ShiftTime;
use App\Models\Department;
use App\Models\LeaveTracker;
use App\Models\LeaveCarryForward;
use App\Models\Holiday;
use App\Models\LopRegister;
use App\Models\ModuleRolePermission;
use App\Models\Offboarding;

use App\Models\LeaveTrackerHistory;

use Illuminate\Validation\Rule;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Facades\Log;
use App\Helpers\AttendanceHelper;
use App\Helpers\PermissionHelper;
use App\Models\Tenant;


class LeavePerfomanceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $year = $request->get('year');
            $search = $request->get('search');
            $fromDate = $request->get('from_date');
            $toDate = $request->get('to_date');
            $type = $request->get('type');
            $dept = $request->get('dept');

            $tenantId = getTenantId();
            
            $empQuery = Employee::where('tenant_id', $tenantId);
            
            if ($search) {
                $empQuery->where(function($q) use ($search) {
                    $q->where('full_name', 'like', "%$search%")
                      ->orWhere('employee_code', 'like', "%$search%");
                });
            }


            if ($dept) {
                $empQuery->where('department_id', $dept);
            }

            if ($fromDate) {
                $empQuery->whereDate('date_of_joining', '>=', $fromDate);
            }
            if ($toDate) {
                $empQuery->whereDate('date_of_joining', '<=', $toDate);
            }

            if ($year && !$fromDate && !$toDate) {
                $empQuery->whereYear('created_at', $year);
            }
            $departmentId = '';
            $allowedEmployeeIds='';
            $dpQry = Department::where('is_active', 1)->where('tenant_id', $tenantId);
            $admin = auth()->user();

            
            if ($admin->role_id != 1) {
                $employee = Employee::where('phone', $admin->mobile)->where('tenant_id', $tenantId)->first();
                $dpQry->where('id', $employee->department_id);
                $departmentId = $employee->department_id;
                $empQuery->where('department_id', $departmentId);
                $dept = $departmentId;
                request()->merge([
                    'dept' => $dept
                ]);

                $allowedEmployeeIds = PermissionHelper::getAllowedEmployeeIds();
                $empQuery->whereIn('id', $allowedEmployeeIds);
               
            }

            $departments = $dpQry->orderBy('name')->get(['id', 'name']);      

            $employees = $empQuery->get();
            $employeeFilter = $employees;

            if(PermissionHelper::checkPermission('leaves-applications', 'add') === false) {
                
                $employeeFilter = Employee::where('phone', $admin->mobile)->where('tenant_id', $tenantId)->get();
            } 
            
            
            // Stats calculation
            $plQuery = Leave::where('status', 'approved')->where('tenant_id', $tenantId)
                 ->whereIn('type', ['paid', 'halfday_paid']);
            $pendingQuery = Leave::where('status', 'pending')->where('tenant_id', $tenantId);
            $lopQuery = LopRegister::where('tenant_id', $tenantId);

            if(!empty($allowedEmployeeIds))
            {
                $empQuery->whereIn('employee_id', $allowedEmployeeIds);
                $pendingQuery->whereIn('employee_id', $allowedEmployeeIds);
                $lopQuery->whereIn('employee_id', $allowedEmployeeIds);
            }
            if ($fromDate) {
                $plQuery->whereDate('from_date', '>=', $fromDate);
                $pendingQuery->whereDate('from_date', '>=', $fromDate);
                $lopQuery->whereDate('date', '>=', $fromDate);
            }
            if ($toDate) {
                $plQuery->whereDate('to_date', '<=', $toDate);
                $pendingQuery->whereDate('to_date', '<=', $toDate);
                $lopQuery->whereDate('date', '<=', $toDate);
            }
            if ($year && !$fromDate && !$toDate) {
                $plQuery->whereYear('from_date', $year);
                $pendingQuery->whereYear('from_date', $year);
                $lopQuery->whereYear('date', $year);
            }

            if ($dept) {
                $plQuery->whereHas('employee', function($q) use ($dept) { $q->where('department_id', $dept); });
                $pendingQuery->whereHas('employee', function($q) use ($dept) { $q->where('department_id', $dept); });
                $lopQuery->whereHas('employee', function($q) use ($dept) { $q->where('department_id', $dept); });
            }

            if ($search) {
                $plQuery->whereHas('employee', function($q) use ($search) {
                    $q->where('full_name', 'like', "%$search%")->orWhere('employee_code', 'like', "%$search%");
                });
                $pendingQuery->whereHas('employee', function($q) use ($search) {
                    $q->where('full_name', 'like', "%$search%")->orWhere('employee_code', 'like', "%$search%");
                });
                $lopQuery->whereHas('employee', function($q) use ($search) {
                    $q->where('full_name', 'like', "%$search%")->orWhere('employee_code', 'like', "%$search%");
                });
            }

            $stats = [
                'total_employees' => $employees->count(),
                 'pl_used' => $plQuery->get()->sum(function ($leave) {

                    return $leave->type === 'halfday_paid'
                        ? 0.5
                        : $leave->days;

                }),
                'pending_approvals' => $pendingQuery->count(),
                'lop_days' => $lopQuery->sum('lop_days'),
                'on_probation' => $employees->where('status', 'probation')->count(),
            ];

            $pendingLeaves = (clone $pendingQuery)
                ->with('employee.department')
                ->latest()
                ->limit(5)
                ->get()
                ->map(function($l) {
                    return [
                        'id' => $l->id,
                        'employee_id' => $l->employee_id,
                        'empName' => $l->employee->full_name ?? 'N/A',
                        'dept' => is_object($l->employee->department) ? ($l->employee->department->name ?? 'N/A') : ($l->employee->department ?? 'N/A'),
                        'from' => $l->from_date ? $l->from_date->format('Y-m-d') : 'N/A',
                        'to' => $l->to_date ? $l->to_date->format('Y-m-d') : 'N/A',
                        'days' => $l->days,
                        'reason' => $l->reason,
                    ];
                });

            $recentQuery = Leave::with([
                'employee.department',
                'approver'
            ])
            ->where('tenant_id', $tenantId)
            ->latest()
            ->when(!empty($allowedEmployeeIds), function ($query) use ($allowedEmployeeIds) {

                $query->whereIn(
                    'employee_id',
                    $allowedEmployeeIds
                );
            });
            
            if ($dept) {
                $recentQuery->whereHas('employee', function($q) use ($dept) { $q->where('department_id', $dept); });
            }


            if ($fromDate) $recentQuery->whereDate('from_date', '>=', $fromDate);
            if ($toDate) $recentQuery->whereDate('to_date', '<=', $toDate);
            if ($year && !$fromDate && !$toDate) $recentQuery->whereYear('from_date', $year);
            if ($search) {
                $recentQuery->whereHas('employee', function($q) use ($search) {
                    $q->where('full_name', 'like', "%$search%")->orWhere('employee_code', 'like', "%$search%");
                });
            }

            $recentLeaves = $recentQuery->limit(8)->get()
                ->map(function($l) {
                    return [
                        'id' => $l->id,
                        'employee_id' => $l->employee_id,
                        'empName' => $l->employee->full_name ?? 'N/A',
                        'dept' => is_object($l->employee->department) ? ($l->employee->department->name ?? 'N/A') : ($l->employee->department ?? 'N/A'),
                        'from' => $l->from_date ? $l->from_date->format('Y-m-d') : 'N/A',
                        'to' => $l->to_date ? $l->to_date->format('Y-m-d') : 'N/A',
                        'days' => $l->days,
                        'type' => $l->type,
                        'reason' => $l->reason,
                        'appliedOn' => $l->created_at->format('Y-m-d'),
                        'status' => $l->status,
                        'actionedBy' => $l->approver->name ?? '—',
                    ];
                });

                
                
          
            return response()->json([
                'stats' => $stats,
                'pendingLeaves' => $pendingLeaves,
                'recentLeaves' => $recentLeaves,
                'departments' => $departments,
                'employeeFilter' => $employeeFilter->map(function($e) {
                     return [
                        'id' => $e->id,
                        'code' => $e->employee_code,
                        'name' => $e->full_name,
                        'desg' => is_object($e->position) ? ($e->position->name ?? 'N/A') : ($e->position ?? 'N/A'),
                        'dept' => is_object($e->department) ? ($e->department->name ?? 'N/A') : ($e->department ?? 'N/A'),
                        'doj' => $e->date_of_joining ? $e->date_of_joining->format('Y-m-d') : null,
                        'confirmed_at' => $e->confirmed_at ? $e->confirmed_at->format('Y-m-d') : null,
                        'status' => $e->status,
                        'created_at' => $e->created_at ? $e->created_at->format('Y-m-d') : null,
                    ];
                }),
                // 'employees' => $employees->map(function($e,$tenantId) {
                //     $tracker = LeaveTracker::where('employee_id', $e->id)->where('tenant_id', $tenantId)->first();
                //     return [
                //         'id' => $e->id,
                //         'code' => $e->employee_code,
                //         'name' => $e->full_name,
                //         'desg' => is_object($e->position) ? ($e->position->name ?? 'N/A') : ($e->position ?? 'N/A'),
                //         'dept' => is_object($e->department) ? ($e->department->name ?? 'N/A') : ($e->department ?? 'N/A'),
                //         'doj' => $e->date_of_joining ? $e->date_of_joining->format('Y-m-d') : null,
                //         'confirmed_at' => $e->confirmed_at ? $e->confirmed_at->format('Y-m-d') : null,
                //         'status' => $e->status,
                //         'created_at' => $e->created_at ? $e->created_at->format('Y-m-d') : null,
                //         'cf' => $tracker->carried_fwd ?? 0,
                //         'balance' => $tracker->balance ?? 0,
                //         'used' => $tracker->used ?? 0,
                //         'pending' => $tracker->pending ?? 0,
                //         'total' => $tracker->total_entitled ?? 0,
                //     ];
                // })

                'employees' => $employees->map(function ($e) use ($tenantId) {

                        $tracker = LeaveTracker::where('tenant_id', $tenantId)
                            ->where('employee_id', $e->id)
                            ->first();

                        return [
                            'id' => $e->id,
                            'code' => $e->employee_code,
                            'name' => $e->full_name,
                            'desg' => is_object($e->position) ? ($e->position->name ?? 'N/A') : ($e->position ?? 'N/A'),
                            'dept' => is_object($e->department) ? ($e->department->name ?? 'N/A') : ($e->department ?? 'N/A'),
                            'doj' => $e->date_of_joining ? $e->date_of_joining->format('Y-m-d') : null,
                            'confirmed_at' => $e->confirmed_at ? $e->confirmed_at->format('Y-m-d') : null,
                            'status' => $e->status,
                            'created_at' => $e->created_at ? $e->created_at->format('Y-m-d') : null,
                            'cf' => $tracker?->carried_fwd ?? 0,
                            'balance' => $tracker?->balance ?? 0,
                            'used' => $tracker?->used ?? 0,
                            'pending' => $tracker?->pending ?? 0,
                            'total' => $tracker?->total_entitled ?? 0,
                        ];
                    }),
            ]);
        }
        

        
        return view('admin.leavePerformance.index');
    }

   
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'type' => 'required|in:casual,sick,privilege,medical,unpaid,compensate,paid,halfday_paid,halfday_unpaid',
            'from_date' => 'required|date',
            'to_date' => 'required|date|after_or_equal:from_date',
            'reason' => 'required|string|max:1000',
            'notes' => 'nullable|string|max:1000',
        ]);

        $tenantId = getTenantId();
        $employee = Employee::where('tenant_id', $tenantId)->find($validated['employee_id']);
        
        if (!$employee) {
            return response()->json(['success' => false, 'message' => 'Employee not found.'], 422);
        }

        $from = \Carbon\Carbon::parse($validated['from_date']);
        $to = \Carbon\Carbon::parse($validated['to_date']);
        $days = $from->diffInDays($to) + 1;

        // Fetch pending paid leave from leave_trackers table
        $leaveTracker = LeaveTracker::where('tenant_id', $tenantId)->where('employee_id', $employee->id)->first();
        $paid_leave_remaining = $leaveTracker?->balance ?? 0;



        // Hide paid leave if balance finished
        if (in_array($validated['type'], ['paid', 'halfday_paid']) && $paid_leave_remaining <= 0) {
            return response()->json(['success' => false, 'message' => 'The selected employee does not have any paid leave balance remaining.'], 422);
        }

        // ✅ First check sufficient balance
        if ($validated['type'] === 'paid' && $days > $paid_leave_remaining) {
            return response()->json(['success' => false, 'message' => 'The selected employee does not have sufficient leave balance.'], 422);
        }

        if ($validated['type'] === 'halfday_paid' && $paid_leave_remaining < 0.5) {
            return response()->json(['success' => false, 'message' => 'The selected employee does not have sufficient leave balance.'], 422);
        }

        // Paid leave limit check
        // $max_apply_leave = 3;
     
         $tenant = Tenant::find($tenantId);

           $max_apply_leave = $tenant->max_paid_leave_apply;

        if ($validated['type'] === 'paid' && $days > $max_apply_leave) {
            return response()->json(['success' => false, 'message' => "You cannot apply more than {$max_apply_leave} paid leave days."], 422);
        }

        // Half-day restriction
        if (in_array($validated['type'], ['halfday_paid', 'halfday_unpaid']) && $validated['from_date'] !== $validated['to_date']) {
            return response()->json(['success' => false, 'message' => 'Half-day leaves can only be applied for a single date.'], 422);
        }

        // Paid leave restriction (confirmation or registration month block)
        if (in_array($validated['type'], ['paid', 'halfday_paid'])) {
            $fromYearMonth = \Carbon\Carbon::parse($validated['from_date'])->format('Y-m');
            $toYearMonth = \Carbon\Carbon::parse($validated['to_date'])->format('Y-m');

            if (!empty($employee->confirmed_at)) {
                $confirmMonth = \Carbon\Carbon::parse($employee->confirmed_at)->format('Y-m');
                if ($confirmMonth === $fromYearMonth || $confirmMonth === $toYearMonth) {
                    return response()->json(['success' => false, 'message' => 'Paid leave cannot be applied in the employee\'s confirmation month.'], 422);
                }
            }

            if (!empty($employee->created_at)) {
                $createdMonth = \Carbon\Carbon::parse($employee->created_at)->format('Y-m');
                if ($createdMonth === $fromYearMonth || $createdMonth === $toYearMonth) {
                    return response()->json(['success' => false, 'message' => 'Paid leave cannot be applied in the employee\'s registration month.'], 422);
                }
            }
        }

        Leave::create([
            'employee_id' => $validated['employee_id'],
            'tenant_id' => $tenantId,
            'type' => $validated['type'],
            'from_date' => $validated['from_date'],
            'to_date' => $validated['to_date'],
            'days' => $days,
            'reason' => $validated['reason'],
            'notes'  => $validated['notes'] ?? null,
            'status' => 'pending',
        ]);

        return response()->json(['success' => true, 'message' => 'Leave application submitted.']);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

   
    public function destroy(string $id)
    {
        //
    }
   
    

    public function balances(Request $request)
    {
        $year = $request->get('year', date('Y'));

        $tenantId = getTenantId();

        $departmentId = '';
        $allowedEmployeeIds='';
        $dpQry = Department::where('is_active', 1)->where('tenant_id', $tenantId);
        $admin = auth()->user();

        $currentMonth = strtoupper($request->month ?? now()->format('M'));

        $query = Employee::with([
            'department',
            'LeaveTrackerHistory' => function ($q) use ($currentMonth, $tenantId,$year) {
                $q->where('month', $currentMonth)
                ->where('year', $year)
                ->where('tenant_id', $tenantId);
            }
        ])->whereHas('LeaveTrackerHistory', function ($q) use ($currentMonth, $tenantId,$year) {
            $q->where('month', $currentMonth)
                ->where('year', $year)
            ->where('tenant_id', $tenantId);
        });


        if ($admin->role_id != 1) {
            $employee = Employee::where('phone', $admin->mobile)->where('tenant_id', $tenantId)->first();
            $dpQry->where('id', $employee->department_id);
            $departmentId = $employee->department_id;
            $query->where('department_id', $departmentId);
            $dept = $departmentId;
            request()->merge([
                'dept' => $dept
            ]);

            $allowedEmployeeIds = PermissionHelper::getAllowedEmployeeIds();
            $query->whereIn('id', $allowedEmployeeIds);

        }

        if ($request->filled('dept')) {

            $query->where('department_id', $request->dept);

        }

        if ($request->filled('status')) {

            $query->where('status', $request->status);

        }else {
                $query->whereIn('status', [ 'active', 'probation', 'notice_period']);
            }

        if ($request->filled('search')) {

            $s = $request->search;

            $query->where(function ($q) use ($s) {

                $q->where('full_name', 'like', "%$s%")
                ->orWhere('employee_code', 'like', "%$s%");

            });
        }


        $perPage = $request->get('per_page', 20);

        $paginated = $query->paginate($perPage);

        $balances = $paginated->getCollection()->map(function ($employee) {

            $t = $employee->LeaveTrackerHistory;

        
            return [

                'id' => $employee->id ?? 'N/A',

                'code' => $employee->employee_code ?? 'N/A',

                'name' => $employee->full_name ?? 'N/A',

                'dept' => is_object($employee->department) ? ($employee->department->name ?? 'N/A') : ($employee->department ?? 'N/A'),

                'status' => $employee->status ?? 'N/A',

                'doj' => $employee->date_of_joining
                    ? $employee->date_of_joining->format('Y-m-d')
                    : 'N/A',

                'cfd' => $employee->confirmed_at
                    ? $employee->confirmed_at->format('Y-m-d')
                    : 'N/A',    

                'month' => $t->month ?? 'N/A',
                'year' => $t->year ?? 'N/A',
                'cf' => $t->carried_fwd ?? 0,

                'total' => $t->total_entitled ?? 0,

                'used' => $t->used ?? 0,

                'pending' => $t->pending ?? 0,

                'balance' => $t->balance ?? 0,

                'onProbation' => ($employee->status ?? '') === 'probation',

                'desg' => is_object($employee->position) ? ($employee->position->name ?? 'N/A') : ($employee->position ?? 'N/A'),

            ];
        });

        return response()->json([
            'balances' => $balances,
            'pagination' => [
                'current_page' => $paginated->currentPage(),
                'last_page' => $paginated->lastPage(),
                'total' => $paginated->total(),
            ]
        ]);
    }

    
    public function reportsOld(Request $request)
    {
        $year = $request->get('year');
        $tenantId = getTenantId();

        // 1. Stats Data
        $activeEmpsQuery = Employee::where('tenant_id', $tenantId)->whereIn('status', ['active', 'probation', 'notice_period']);
        if ($year) {
            $activeEmpsQuery->whereYear('created_at', $year);
        }
        $activeEmps = $activeEmpsQuery->count();

        // $totalPLQuery = Leave::where('status', 'approved')->where('type', '=', 'paid');
        // if ($year) {
        //     $totalPLQuery->whereYear('from_date', $year);
        // }
        // $totalPL = $totalPLQuery->sum('days');

        $totalPLQuery = Leave::where('tenant_id', $tenantId)->where('status', 'approved')
            ->whereIn('type', ['paid', 'halfday_paid']);

        if ($year) {

            $totalPLQuery->whereYear('from_date', $year);

        }

        $totalPL = $totalPLQuery->get()->sum(function ($leave) {

            return $leave->type === 'halfday_paid'
                ? 0.5
                : $leave->days;

        });
        $totalLOPQuery = LopRegister::where('tenant_id', $tenantId);
        if ($year) {
            $totalLOPQuery->whereYear('date', $year);
        }
        $totalLOP = $totalLOPQuery->sum('lop_days');
        
        $allTrackers = LeaveTracker::where('tenant_id', $tenantId)->whereHas('employee', function($q) use ($year) {
            $q->whereIn('status', ['active', 'probation']);
            if ($year) {
                $q->whereYear('created_at', $year);
            }
        })->get();

        $avgBal = $allTrackers->count() > 0 ? round($allTrackers->avg('balance'), 1) : 0;

        // 2. Dept-wise Summary
        $depts = Department::where('tenant_id', $tenantId)->get();
        $deptData = [];
        foreach ($depts as $d) {
           $empIdsQuery = Employee::where('tenant_id', $tenantId)->where(function ($q) use ($d) {

            // department_id match
            $q->where('department_id', $d->id);

            // OR department name match
            $q->orWhere('department', $d->name);

        });

            if ($year) {
                $empIdsQuery->whereYear('created_at', $year);
            }
            $empIds = $empIdsQuery->pluck('id');

            $trackerQuery = LeaveTracker::where('tenant_id', $tenantId)->whereIn('employee_id', $empIds);
            if ($year) {
                $trackerQuery->whereYear('created_at', $year);
            }

            $used = (clone $trackerQuery)->sum('used');
            $pending = (clone $trackerQuery)->sum('pending');
            $balAvg = (clone $trackerQuery)->avg('balance') ?: 0;

            $lopQuery = LopRegister::where('tenant_id', $tenantId)->whereIn('employee_id', $empIds);
            if ($year) {
                $lopQuery->whereYear('date', $year);
            }
            $lop = $lopQuery->sum('lop_days');

            $deptData[] = [
                'name' => $d->name,
                'emps' => $empIds->count(),
                'used' => $used,
                'pending' => $pending,
                'lop' => $lop,
                'avg_bal' => round($balAvg, 1)
            ];
        }

        // 3. Top Leave Takers
        $topTakersQuery = Leave::where('tenant_id', $tenantId)->where('status', 'approved');
        if ($year) {
            $topTakersQuery->whereYear('from_date', $year);
        }
        $topTakers = $topTakersQuery
            ->selectRaw('employee_id, SUM(days) as total')
            ->groupBy('employee_id')
            ->orderByDesc('total')
            ->take(8)
            ->get()
            ->map(function ($l) use ($tenantId) {
                $tracker = LeaveTracker::where('tenant_id', $tenantId)->where('employee_id', $l->employee_id)->first();
                $emp = Employee::where('tenant_id', $tenantId)->find($l->employee_id);
                $bal = $tracker->balance ?? 0;
                $risk = 'Good';
                if ($bal < 3) $risk = 'High';
                elseif ($bal < 7) $risk = 'Medium';

                $deptName = is_object($emp->department) ? $emp->department->name : ($emp->department ?? 'N/A');

                return [
                    'name' => $emp->full_name ?? 'N/A',
                    'dept' => $deptName,
                    'used' => $tracker->used ?? 0,
                    'bal' => $bal,
                    'risk' => $risk
                ];
            });

        // 4. Carry Forward Preview
        $cfQuery = LeaveTracker::where('tenant_id', $tenantId)->whereHas('employee', function ($q) use ($year) {
            // $q->whereIn('status', ['active', 'probation']);
            if ($year) {
                $q->whereYear('created_at', $year);
            }
        })
        ->orderByDesc('balance'); // Sorting by balance as an approximation for lapsing

        $paginatedCf = $cfQuery->paginate(20);
        $cfPreview = $paginatedCf->getCollection()->map(function($t) {
            $balNow = $t->balance;
            $allowed = min($balNow, 6);
            $lapsing = max(0, $balNow - 6);
            $deptName = is_object($t->employee->department) ? ($t->employee->department->name ?? 'N/A') : ($t->employee->department ?? 'N/A');
            return [
                'name' => $t->employee->full_name ?? 'N/A',
                'dept' => $deptName,
                'bal' => $balNow,
                'allowed' => $allowed,
                'lapsing' => $lapsing,
                'opening' => $allowed 
            ];
        });

        return response()->json([
            'stats' => [
                'totalPL' => (float)$totalPL,
                'totalLOP' => (float)$totalLOP,
                'avgBal' => (float)$avgBal,
                'activeEmps' => $activeEmps,
            ],
            'deptData' => $deptData,
            'topTakers' => $topTakers,
            'cfPreview' => [
                'data' => $cfPreview,
                'current_page' => $paginatedCf->currentPage(),
                'last_page' => $paginatedCf->lastPage(),
                'total' => $paginatedCf->total()
            ]
        ]);
    }



    public function reports(Request $request)
    {
        $tenantId = getTenantId();
        $year = !empty($request->year)? $request->year: date('Y');
        $month = $request->get('month');

        $monthMap = [
                    'JAN' => 1,
                    'FEB' => 2,
                    'MAR' => 3,
                    'APR' => 4,
                    'MAY' => 5,
                    'JUN' => 6,
                    'JUL' => 7,
                    'AUG' => 8,
                    'SEP' => 9,
                    'OCT' => 10,
                    'NOV' => 11,
                    'DEC' => 12,
                ];



        $departmentId = '';
        $allowedEmployeeIds = [];

        $dpQry = Department::where('tenant_id', $tenantId)->where('is_active', 1);
        $admin = auth()->user();

        // Base employee query for permission filtering
        $employeeQuery = Employee::where('tenant_id', $tenantId);

        if ($admin->role_id != 1) {

            $employee = Employee::where('phone', $admin->mobile)->where('tenant_id', $tenantId)->first();

            if ($employee) {

                $departmentId = $employee->department_id;

                $dpQry->where('id', $departmentId);

                $dept = $departmentId;

                request()->merge([
                    'dept' => $dept
                ]);

                $allowedEmployeeIds = PermissionHelper::getAllowedEmployeeIds();

                $employeeQuery->where('department_id', $departmentId)
                    ->whereIn('id', $allowedEmployeeIds);
            }
        }

        // Get employee IDs accessible to current user
        $filteredEmployeeIds = $employeeQuery->pluck('id')->toArray();

        /*
        |--------------------------------------------------------------------------
        | 1. Stats Data
        |--------------------------------------------------------------------------
        */

        $activeEmps = LeaveTrackerHistory::where('tenant_id', $tenantId)

                ->when($month, function ($q) use ($month) {
                    $q->where('month', $month);
                })

                ->when($year, function ($q) use ($year) {
                    $q->where('year', $year);
                })

                ->whereHas('employee', function ($q) use ($admin, $filteredEmployeeIds) {

                    $q->whereIn('status', ['active', 'probation', 'notice_period','exited']);

                    if ($admin->role_id != 1) {
                        $q->whereIn('id', $filteredEmployeeIds);
                    }
                })

                ->distinct('employee_id')
                ->count('employee_id');

        $totalPLQuery = Leave::where('tenant_id', $tenantId)->where('status', 'approved')
            ->whereIn('type', ['paid', 'halfday_paid']);

        if ($admin->role_id != 1) {
            $totalPLQuery->whereIn('employee_id', $filteredEmployeeIds);
        }

        if ($year) {
            $totalPLQuery->whereYear('from_date', $year);
        }

        $totalPL = $totalPLQuery->get()->sum(function ($leave) {
            return $leave->type === 'halfday_paid'
                ? 0.5
                : $leave->days;
        });

        $totalLOPQuery = LopRegister::where('tenant_id', $tenantId);

        if ($admin->role_id != 1) {
            $totalLOPQuery->whereIn('employee_id', $filteredEmployeeIds);
        }

        if ($year) {
                $totalLOPQuery->whereYear('date', $year);
            }

            if ($month) {
                $monthMap = [
                    'JAN' => 1,
                    'FEB' => 2,
                    'MAR' => 3,
                    'APR' => 4,
                    'MAY' => 5,
                    'JUN' => 6,
                    'JUL' => 7,
                    'AUG' => 8,
                    'SEP' => 9,
                    'OCT' => 10,
                    'NOV' => 11,
                    'DEC' => 12,
                ];

                $totalLOPQuery->whereMonth('date', $monthMap[strtoupper($month)]);
            }

        $totalLOP = $totalLOPQuery->sum('lop_days');

        $allTrackers = LeaveTrackerHistory::where('tenant_id', $tenantId)

            ->when($month, function ($q) use ($month) {
                $q->where('month', $month);
            })

            ->when($year, function ($q) use ($year) {
                $q->where('year', $year);
            })

            ->whereHas('employee', function ($q) use ($admin, $filteredEmployeeIds) {

                if ($admin->role_id != 1) {
                    $q->whereIn('id', $filteredEmployeeIds);
                }
            })

            ->get();

        $avgBal = $allTrackers->count() > 0
            ? round($allTrackers->avg('balance'), 1)
            : 0;

        /*
        |--------------------------------------------------------------------------
        | 2. Department-wise Summary
        |--------------------------------------------------------------------------
        */

        $depts = $dpQry->get();

        $deptData = [];

        foreach ($depts as $d) {

            $trackerQuery = LeaveTrackerHistory::where('tenant_id', $tenantId)
                ->whereHas('employee', function ($q) use ($d, $admin, $filteredEmployeeIds) {

                    $q->where(function ($subQ) use ($d) {
                        $subQ->where('department_id', $d->id)
                            ->orWhere('department', $d->name);
                    });

                    if ($admin->role_id != 1) {
                        $q->whereIn('id', $filteredEmployeeIds);
                    }
                });

            if ($year) {
                $trackerQuery->where('year', $year);
            }

            if ($month) {
                $trackerQuery->where('month', strtoupper($month));
            }

            $employeeIds = (clone $trackerQuery)
                ->distinct()
                ->pluck('employee_id');

            $used = (clone $trackerQuery)->sum('used');

            $pending = (clone $trackerQuery)->sum('pending');

            // $balAvg = (clone $trackerQuery)->avg('balance') ?: 0;
            $balAvg = (clone $trackerQuery)->avg('balance') ?: 0;

            $lopQuery = LopRegister::where('tenant_id', $tenantId)
                ->whereIn('employee_id', $employeeIds);

            if ($year) {
                $lopQuery->whereYear('date', $year);
            }

            if ($month) {
                

                $lopQuery->whereMonth('date', $monthMap[strtoupper($month)]);
            }

            $lop = $lopQuery->sum('lop_days');

            $deptData[] = [
                'name'     => $d->name,
                'emps'     => $employeeIds->count(),
                'used'     => $used,
                'pending'  => $pending,
                'lop'      => $lop,
                'avg_bal'  => round($balAvg, 1),
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | 3. Top Leave Takers
        |--------------------------------------------------------------------------
        */


        $topTakersQuery = Leave::where('tenant_id', $tenantId)->where('status', 'approved');

        if ($admin->role_id != 1) {
            $topTakersQuery->whereIn('employee_id', $filteredEmployeeIds);
        }

        if ($year) {
            $topTakersQuery->whereYear('from_date', $year);
        }

        if ($month) {
            $topTakersQuery->whereMonth('from_date', $monthMap[strtoupper($month)]);
        }

        $topTakers = $topTakersQuery
            ->selectRaw('employee_id, SUM(days) as total')
            ->groupBy('employee_id')
            ->orderByDesc('total')
            ->take(8)
            ->get()
            ->map(function ($l) use ($tenantId, $month, $year) {

                $tracker = LeaveTrackerHistory::where('tenant_id', $tenantId)
                    ->where('employee_id', $l->employee_id)
                    ->when($month, function ($q) use ($month) {
                        $q->where('month', strtoupper($month));
                    })
                    ->when($year, function ($q) use ($year) {
                        $q->where('year', $year);
                    })
                    ->first();

                $emp = Employee::where('tenant_id', $tenantId)
                    ->with('department')
                    ->find($l->employee_id);

                $bal = $tracker->balance ?? 0;

                $risk = 'Good';

                if ($bal < 3) {
                    $risk = 'High';
                } elseif ($bal < 7) {
                    $risk = 'Medium';
                }

                return [
                    'name' => $emp->full_name ?? 'N/A',
                    'dept' => optional($emp->department)->name
                        ?? $emp->department
                        ?? 'N/A',

                    'used' => $tracker->used ?? $l->total,

                    'bal' => $bal,

                    'risk' => $risk,
                ];
            });

        /*
        |--------------------------------------------------------------------------
        | 4. Carry Forward Preview
        |--------------------------------------------------------------------------
        */

        $cfQuery = LeaveTrackerHistory::where('tenant_id', $tenantId)

            ->whereHas('employee', function ($q) use ($admin, $filteredEmployeeIds) {

                if ($admin->role_id != 1) {
                    $q->whereIn('id', $filteredEmployeeIds);
                }
            });

        if ($year) {
            $cfQuery->where('year', $year);
        }

        if ($month) {
            $cfQuery->where('month', strtoupper($month));
        }

        $cfQuery->orderByDesc('balance');

        $paginatedCf = $cfQuery->paginate(20);

        $cfPreview = $paginatedCf->getCollection()->map(function ($t) {

            $balNow = $t->balance;

            $allowed = min($balNow, 6);

            $lapsing = max(0, $balNow - 6);

            $deptName = is_object($t->employee->department)
                ? ($t->employee->department->name ?? 'N/A')
                : ($t->employee->department ?? 'N/A');

            return [
                'name' => $t->employee->full_name ?? 'N/A',
                'dept' => $deptName,
                'bal' => $balNow,
                'allowed' => $allowed,
                'lapsing' => $lapsing,
                'opening' => $allowed
            ];
        });

        return response()->json([
            'stats' => [
                'totalPL' => (float) $totalPL,
                'totalLOP' => (float) $totalLOP,
                'avgBal' => (float) $avgBal,
                'activeEmps' => $activeEmps,
            ],
            'deptData' => $deptData,
            'topTakers' => $topTakers,
            'cfPreview' => [
                'data' => $cfPreview,
                'current_page' => $paginatedCf->currentPage(),
                'last_page' => $paginatedCf->lastPage(),
                'total' => $paginatedCf->total()
            ]
        ]);
    }


    public function lopData(Request $request)
    {
        $year = $request->get('year');
        $tenantId = getTenantId();
        
        $query = LopRegister::with(['employee.department', 'adder'])->where('tenant_id', $tenantId)->orderBy('date', 'desc');

        $admin = auth()->user();

      if ($admin->role_id != 1) {

            $employee = Employee::where('phone', $admin->mobile)->where('tenant_id', $tenantId)->first();

            if ($employee) {

                $departmentId = $employee->department_id;

                // Restrict by department
                $query->whereHas('employee', function ($q) use ($departmentId) {
                    $q->where('department_id', $departmentId);
                });

                // Restrict by allowed employees
                $allowedEmployeeIds = PermissionHelper::getAllowedEmployeeIds();

                if (!empty($allowedEmployeeIds)) {
                    $query->whereIn('employee_id', $allowedEmployeeIds);
                }

                // Set default department filter in request
                $request->merge([
                    'dept' => [$departmentId]
                ]);
            }
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('employee', function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('employee_code', 'like', "%{$search}%");
            });
        }

        if ($request->filled('from_date')) {
            $query->whereDate('date', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->whereDate('date', '<=', $request->to_date);
        }

        if ($year && !$request->filled('from_date') && !$request->filled('to_date')) {
             $query->whereYear('date', $year);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('dept')) {
            $dept = $request->dept;
            $query->whereHas('employee', function($q) use ($dept) {
                $q->where('department_id', $dept);
            });
        }
        
        if ($request->filled('month')) {
            $query->whereMonth('date', $request->month);
        }

        $paginated = $query->paginate(20);
        
        $lopEntries = $paginated->getCollection()->map(function($l) {
            return [
                'id' => $l->id,
                'name' => $l->employee->full_name ?? 'N/A',
                'dept' => is_object($l->employee->department) ? ($l->employee->department->name ?? 'N/A') : ($l->employee->department ?? 'N/A'),
                'date' => date('d M Y', strtotime($l->date)),
                'type' => ucwords(str_replace('_', ' ', $l->type)),
                'hours' => $l->hours_worked ?? '-',
                'days' => $l->lop_days,
                'reason' => $l->reason ?: '-',
                'salary_impact' => $l->salary_impact ?? '-',
                'added_by' => $l->adder->name ?? 'System'
            ];
        });

        return response()->json([
            'data' => $lopEntries,
            'current_page' => $paginated->currentPage(),
            'last_page' => $paginated->lastPage(),
            'total' => $paginated->total(),
        ]);
    }

    public function history(Request $request)
    {
        $year = $request->get('year');
        $dept = $request->get('dept');
        $status = $request->get('status');
        $search = $request->get('search');
        $fromDate = $request->get('from_date');
        $toDate = $request->get('to_date');

        $tenantId = getTenantId();

        $query = Leave::with(['employee.department', 'approver'])->where('tenant_id', $tenantId)
            ->latest();

        if ($fromDate) {
            $query->whereDate('from_date', '>=', $fromDate);
        }
        if ($toDate) {
            $query->whereDate('to_date', '<=', $toDate);
        }
        
        // Year filter only if dates aren't provided (optional, but dates are more specific)
        if ($year && !$fromDate && !$toDate) {
            $query->whereYear('from_date', $year);
        }
   

        if ($dept) {
            $query->whereHas('employee', function($q) use ($dept) {
               return $q->where('department_id', $dept);
            });
        }

        if ($status) {
            $query->where('status', $status);
        }

        if ($search) {
            $query->whereHas('employee', function($q) use ($search) {
                $q->where('full_name', 'like', "%$search%")
                  ->orWhere('employee_code', 'like', "%$search%");
            });
        }

        $perPage = $request->get('per_page', 20);
        $paginated = $query->paginate($perPage);
        $leaves = $paginated->getCollection()->map(function($l) {
            return [
                'id' => $l->id,
                'empName' => $l->employee->full_name ?? 'N/A',
                'dept' => is_object($l->employee->department) ? ($l->employee->department->name ?? 'N/A') : ($l->employee->department ?? 'N/A'),
                'from' => $l->from_date ? $l->from_date->format('Y-m-d') : 'N/A',
                'to' => $l->to_date ? $l->to_date->format('Y-m-d') : 'N/A',
                'days' => $l->days,
                'type' => $l->type,
                'reason' => $l->reason,
                'appliedOn' => $l->created_at->format('Y-m-d'),
                'status' => $l->status,
                'actionedBy' => $l->approver->name ?? '—',
            ];
        });

        return response()->json([
            'data' => $leaves,
            'current_page' => $paginated->currentPage(),
            'last_page' => $paginated->lastPage(),
            'total' => $paginated->total(),
        ]);
    }

    public function pendingLeaves(Request $request)
    {
        $tenantId = getTenantId();
        $year = $request->get('year');
        $query = Leave::with(['employee.department'])
            ->where('tenant_id', $tenantId)
            ->latest();
        $admin = auth()->user();
        
        $allowedEmployeeIds = '';
        if ($admin->role_id != 1) {
            $employee = Employee::where('phone', $admin->mobile)->where('tenant_id', $tenantId)->first();
        
            $departmentId = $employee->department_id;
            
            $dept = $departmentId;
            request()->merge([
                'dept' => $dept
            ]);

            $allowedEmployeeIds = PermissionHelper::getAllowedEmployeeIds();
            $query->whereIn('employee_id', $allowedEmployeeIds);
          
        }

  
        if ($year) {
            $query->whereYear('from_date', $year);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('employee', function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('employee_code', 'like', "%{$search}%");
            });
        }

        if ($request->filled('from_date')) {
            $query->whereDate('from_date', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->whereDate('to_date', '<=', $request->to_date);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('dept')) {
            $dept = $request->dept;
            $query->whereHas('employee', function($q) use ($dept) {
                $q->where('department_id', $dept);
            });
        }

        $leaves = $query->paginate(20);
        
        return response()->json($leaves);
    }


    // *******udpate leave tracker start***********
    public function updateLeavesBalance()
    {
        $tenantId = getTenantId();

        // Fetch employees with their department and leaves
        // Only 'paid' and 'halfday_paid' leaves are loaded to optimize performance
        $employees = Employee::with([
                'department' => function ($query) use ($tenantId) {
                    $query->where('tenant_id', $tenantId);
                },
                'leaves' => function ($query) use ($tenantId) {
                    $query->where('tenant_id', $tenantId)
                        ->whereIn('type', ['paid', 'halfday_paid']);
                }
            ])
            ->where('tenant_id', $tenantId)
            ->latest()
            ->get();

        foreach ($employees as $employee) {
            
            // Determine the base date for leave accrual (Joining Date or Probation End Date)
            // if ($employee->status !== 'active') {
            //     continue;
            // }
            if (!in_array($employee->status, ['active', 'exited'])) {
                continue;
            }

            if ($employee->status === 'exited') {

                $offboarding = Offboarding::where('employee_id', $employee->id)
                    ->where('tenant_id', $employee->tenant_id)
                    ->latest('id')
                    ->first();

                if (!$offboarding || !$offboarding->last_working_day) {
                    continue;
                }

                $lastWorkingDate = \Carbon\Carbon::parse($offboarding->last_working_day);

                // Current processing month
                $processingDate = now();

                // Exit date after leave entry not create
                if ($processingDate->startOfMonth()->gt($lastWorkingDate->copy()->endOfMonth())) {
                    continue;
                }
            }



            $confirmDate = $employee->confirmed_at
                        ? \Carbon\Carbon::parse($employee->confirmed_at)
                        : null;


            if (!$confirmDate) {
                continue; // Skip if no joining date is found
            }

            // Filter leaves in PHP for better performance instead of running multiple DB queries
            $allLeaves = $employee->leaves;
            $approvedLeaves = $allLeaves->where('status', 'approved');
            $pendingLeaves = $allLeaves->where('status', 'pending');

            // Rule: Leaves are usable from the next month of joining
            $usableDate = $confirmDate->copy()->addMonth()->startOfMonth();

            // Calculate total pending leaves (only from the usable date onwards)
            $totalPending = $pendingLeaves->filter(function ($leave) use ($usableDate) {
                return \Carbon\Carbon::parse($leave->from_date)->gte($usableDate);
            })->sum(function ($leave) {
                return $leave->type === 'halfday_paid' ? 0.5 : $leave->days;
            });

            // =====================================
            // MONTHLY LEAVE ACCRUAL & HISTORY LOOP
            // =====================================
            $startMonth = $confirmDate->copy()->startOfMonth();
            $currentMonth = now()->startOfMonth();
            $monthCursor = $startMonth->copy();

            $previousBalance = 0;
            $runningTotalEntitled = 0;
            $runningTotalUsed = 0;
            $yearlyCarryForward = 0;

            // Create or update the main LeaveTracker first to get its ID for the history table
            $tracker = LeaveTracker::updateOrCreate(
                [
                    'tenant_id'   => $tenantId,
                    'employee_id' => $employee->id
                ],
                [
                    'status' => $employee->status == 'active' ? 'active' : 'inactive',
                ]
            );

            // Loop from the joining month up to the current month
            while ($monthCursor->lessThanOrEqualTo($currentMonth)) {
                
                $isJoiningMonth = $monthCursor->isSameMonth($confirmDate, false);
                
                // Check if this is the anniversary month (1 year, 2 years, etc. completion)
                $isAnniversaryMonth = ($monthCursor->month == $confirmDate->month && $monthCursor->year > $confirmDate->year);
                
                // ✅ RULE: No leave entitlement in the joining month. Leaves start from the next month.
                // $monthlyEntitled = $isJoiningMonth ? 0 : 1.5;
              
               $monthlyEntitled = $isJoiningMonth ? 0 : getTenantPaidLeave();
                
                $runningTotalEntitled += $monthlyEntitled;
                
                // Calculate used leaves for this specific month ONLY
                $usedInMonth = 0;
                
                // Rule: Leaves cannot be used in the joining month
                if (!$isJoiningMonth) {
                    $usedInMonth = $approvedLeaves->filter(function ($leave) use ($monthCursor) {
                        $fromDate = \Carbon\Carbon::parse($leave->from_date);
                        return $fromDate->month == $monthCursor->month && $fromDate->year == $monthCursor->year;
                    })->sum(function ($leave) {
                        return $leave->type === 'halfday_paid' ? 0.5 : $leave->days;
                    });
                }
                
                // Add to cumulative total for main tracker
                $runningTotalUsed += $usedInMonth;
                
                // Determine carry forward into this month
                $cfIntoMonth = $previousBalance;
                
                // Rule: After 1 year of service, max 6 leaves carry forward from the previous year
                if ($isAnniversaryMonth) {
                    $cfIntoMonth = min($previousBalance, 6);
                    $yearlyCarryForward = $cfIntoMonth;
                    
                    // =====================================
                    // ✅ SAVE TO LEAVE CARRY FORWARD TABLE (1 YEAR BAD)
                    // =====================================
                    LeaveCarryForward::updateOrCreate(
                        [
                            'tenant_id'   => $tenantId,
                            'employee_id' => $employee->id,
                            'start_date'  => $monthCursor->format('Y-m-d'), // Anniversary Date
                        ],
                        [
                            'end_date'      => $monthCursor->copy()->addYear()->subDay()->format('Y-m-d'),
                            'carried_leave' => $cfIntoMonth, // Max 6 leaves saved
                        ]
                    );
                }
                
                // ✅ total_entitled = carry forward from previous month + current month entitlement
                $totalEntitledForMonth = $cfIntoMonth + $monthlyEntitled;
                
                // Calculate balance at the end of this month
                $balanceAtEndOfMonth = $totalEntitledForMonth - $usedInMonth;
                
                // =====================================
                // ✅ SAVE LEAVE TRACKER HISTORY
                // =====================================
                // if ($employee->status == 'active') {
                    $isCurrentMonth = $monthCursor->isSameMonth($currentMonth);
                    
                    $historyData = [
                        'leave_tracker_id' => $tracker->id,
                        'total_entitled'   => $totalEntitledForMonth, // ✅ Carry forward + current month only
                        'used'             => $usedInMonth,           // ✅ ONLY this month's used leaves
                        'carried_fwd'      => $cfIntoMonth,           // Carry forward into this specific month
                        'balance'          => $balanceAtEndOfMonth,   // Final balance at the end of this month
                        'pending'          => $totalPending,          // Current total pending leaves
                        'status'           => 'Active',
                    ];

                    if ($isCurrentMonth) {
                        // ✅ CURRENT MONTH: Always Update or Create (with latest data)
                        LeaveTrackerHistory::updateOrCreate(
                            [
                                'tenant_id'   => $tenantId,
                                'employee_id' => $employee->id,
                                'month'       => strtoupper($monthCursor->format('M')), // e.g., JAN, FEB
                                'year'        => $monthCursor->year,
                            ],
                            $historyData
                        );
                    } else {
                        // ✅ PREVIOUS MONTHS: Only Insert if not exists (One-time insert, NO UPDATE)
                        LeaveTrackerHistory::firstOrCreate(
                            [
                                'tenant_id'   => $tenantId,
                                'employee_id' => $employee->id,
                                'month'       => strtoupper($monthCursor->format('M')),
                                'year'        => $monthCursor->year,
                            ],
                            $historyData
                        );
                    }
                // }
                
                // Update previous balance for the next iteration
                $previousBalance = $balanceAtEndOfMonth;
                
                // Move to the next month
                $monthCursor->addMonth();
            }

            // =====================================
            // ✅ FINAL UPDATE TO MAIN LEAVE TRACKER TABLE
            // =====================================
            LeaveTracker::updateOrCreate(
                [
                    'tenant_id'   => $tenantId,
                    'employee_id' => $employee->id
                ],
                [
                    'carried_fwd'    => $yearlyCarryForward,
                    'total_entitled' => $runningTotalEntitled,
                    'used'           => $runningTotalUsed,
                    'pending'        => $totalPending,
                    'balance'        => $previousBalance,
                    'status'         => $employee->status == 'active' ? 'active' : 'inactive',
                ]
            );
        }

        return redirect()->back()->with('success', 'Leave balance and history updated successfully.');
    }
    // *******************update leave tracker update end*********

    

    


}
