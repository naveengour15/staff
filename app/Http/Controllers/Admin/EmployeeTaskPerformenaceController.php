<?php

namespace App\Http\Controllers\Admin;

use App\Models\Task;
use App\Models\Employee;
use App\Models\Department;
use Illuminate\Http\Request;
use App\Models\TaskAssignment;
use App\Helpers\PermissionHelper;
use App\Http\Controllers\Controller;

use App\Repositories\Admin\TaskRepositoryInterface;

class EmployeeTaskPerformenaceController extends Controller
{

    private $repo;

    public function __construct(TaskRepositoryInterface $repo)
    {
        $this->repo = $repo;
    }

    /**
     * Check if user has permission for the tasks module
     */
    private function checkPermission($permission)
    {
        $user = auth()->user();
        if ($user->role_id == 1) {
            return true;
        }

        $modulePermission = \App\Models\ModuleRolePermission::where('employee_id', $user->id)
            ->where('module_name', 'tasks')
            ->first();

        if (!$modulePermission) {
            return false;
        }

        return $modulePermission->$permission == 1;
    }

    public function index(Request $request)
    {
        if (!PermissionHelper::checkPermission('tasks', 'view')) {
            abort(403, 'Unauthorized access to tasks.');
        }
        $tenantId = getTenantId();

        //  if ($request->has('type')) {
        //     return redirect()->route('admin.tasks.index', ['type' => $request->type]);
        // }
        

        if ($request->ajax()) {
            $allowedEmployeeIds = PermissionHelper::getAllowedEmployeeIds();
            $stats = [
                'total' => Task::where('tenant_id', $tenantId)
                           ->whereHas('assignments', function($q) use ($allowedEmployeeIds,$tenantId) {
                        $q->where('tenant_id', $tenantId);
                        if ($allowedEmployeeIds && count($allowedEmployeeIds)) {
                            $q->whereIn('employee_id', $allowedEmployeeIds);
                        }
                    })->count(),
                'completed' => TaskAssignment::where('tenant_id', $tenantId)->where('status', 'completed')
                    ->when($allowedEmployeeIds && count($allowedEmployeeIds), function($q) use ($allowedEmployeeIds,$tenantId) {
                         $q->where('tenant_id', $tenantId);
                        $q->whereIn('employee_id', $allowedEmployeeIds);
                    })->count(),
                'in_progress' => TaskAssignment::where('tenant_id', $tenantId)->where('status', 'in_progress')
                    ->when($allowedEmployeeIds && count($allowedEmployeeIds), function($q) use ($allowedEmployeeIds,$tenantId) {
                         $q->where('tenant_id', $tenantId);
                        $q->whereIn('employee_id', $allowedEmployeeIds);
                    })->count(),
            'overdue' => TaskAssignment::where('tenant_id', $tenantId)->when($allowedEmployeeIds && count($allowedEmployeeIds), function($q) use ($allowedEmployeeIds,$tenantId) {
                     $q->where('tenant_id', $tenantId);
                    $q->whereIn('employee_id', $allowedEmployeeIds);
                })
                // ->where('status', '!=', 'completed')
                // ->whereHas('task', function ($q) {
                //     $q->whereDate('due_date', '<', today());
                // })
                ->whereHas('task', function ($q) {
                        $q->whereRaw("
                            (
                                task_assignments.completed_date IS NOT NULL
                                AND DATE(task_assignments.completed_date) > DATE(tasks.due_date)
                            )
                            OR
                            (
                                task_assignments.completed_date IS NULL
                                AND DATE(tasks.due_date) < CURDATE()
                            )
                        ");
                    })
                ->count(),
                'critical' => Task::where('tenant_id', $tenantId)->where('priority', 'high')
                    ->whereHas('assignments', function ($q) use ($allowedEmployeeIds ,$tenantId) {
                        $q->where('status', '!=', 'completed');
                        $q->where('tenant_id', $tenantId);
                        if ($allowedEmployeeIds && count($allowedEmployeeIds)) {
                            $q->whereIn('employee_id', $allowedEmployeeIds);
                        }
                    })->count(),
            ];

            // Get user's department if they are an employee (non-admin)
            $userDepartmentId = null;
            $user = auth()->user();
            if ($user->role_id != 1) {  // Not admin
                $userDepartmentId = PermissionHelper::getEmployeeDepartmentId();
            }

            // Get departments to display: all for admin, employee's department only for non-admin
            $departments = $userDepartmentId 
                ? Department::where('id', $userDepartmentId)->where('tenant_id', $tenantId)->get()
                : Department::where('tenant_id', $tenantId)->get();
           
            $deptHealth = $departments->map(function($dept) use ($allowedEmployeeIds,$tenantId) {
                $total = Task::where('tenant_id', $tenantId)
                    ->whereHas('assignments', function($q) use ($dept, $allowedEmployeeIds,$tenantId) {
                         $q->where('tenant_id', $tenantId);
                    $q->whereHas('assignedTo', function($q2) use ($dept) {
                         $q2
                        ->where('department_id', $dept->id);
                    });
                    if ($allowedEmployeeIds && count($allowedEmployeeIds)) {
                        $q->whereIn('employee_id', $allowedEmployeeIds);
                    }
                })->count();

                $done = Task::where('tenant_id', $tenantId)
                         ->whereHas('assignments', function ($q) use ($dept, $allowedEmployeeIds,$tenantId) {
                            $q->where('tenant_id', $tenantId)
                            ->where('status', 'completed')
                          ->whereHas('assignedTo', function($q2) use ($dept,$tenantId) {
                            $q2
                              ->where('department_id', $dept->id);
                          });
                        if ($allowedEmployeeIds && count($allowedEmployeeIds)) {
                            $q->whereIn('employee_id', $allowedEmployeeIds);
                        }
                    })->count();

                $overdue = Task::where('tenant_id', $tenantId)
                    ->where('due_date', '<', now())
                    ->whereHas('assignments', function ($q) use ($dept, $allowedEmployeeIds,$tenantId) {
                        
                        $q->where('status', '!=', 'completed')
                          ->whereHas('assignedTo', function($q2) use ($dept,$tenantId) {
                     
                              $q2->where('department_id', $dept->id);
                          });
                        if ($allowedEmployeeIds && count($allowedEmployeeIds)) {
                            $q->whereIn('employee_id', $allowedEmployeeIds);
                        }
                    })->count();

                return [
                    'dept' => $dept->name,
                    'total' => $total,
                    'done' => $done,
                    'overdue' => $overdue,
                    'rate' => $total ? round(($done / $total) * 100) : 0
                ];
            });

            $overdueTasks = Task::where('tenant_id', $tenantId)
                ->where('due_date', '<', today())
                ->whereHas('assignments', function ($q) use ($allowedEmployeeIds,$tenantId) {
                    $q->where('tenant_id', $tenantId);
                    $q->where('status', '!=', 'completed');
                    if ($allowedEmployeeIds && count($allowedEmployeeIds)) {
                        $q->whereIn('employee_id', $allowedEmployeeIds);
                    }
                })
                ->with([
                    'assignments' => function ($q) use ($allowedEmployeeIds,$tenantId) {
                        $q->where('tenant_id', $tenantId);
                        $q->where('status', '!=', 'completed');
                        if ($allowedEmployeeIds && count($allowedEmployeeIds)) {
                            $q->whereIn('employee_id', $allowedEmployeeIds);
                        }
                    },
                    'assignments.assignedTo'
                ])
                ->limit(6)
                ->get()
                ->map(function($t) {
                    return [
                        'title' => $t->title,
                        'emp_name' => $t->assignments->first()?->assignedTo?->full_name ?? 'N/A',
                        'days_overdue' => (int) now()->diffInDays($t->due_date)
                    ];
                });

            $recentTasks = Task::where('tenant_id', $tenantId)
                 ->with('assignments.assignedTo.department')
                ->when($allowedEmployeeIds && count($allowedEmployeeIds), function($q) use ($allowedEmployeeIds) {
                    $q->whereHas('assignments', function($q2) use ($allowedEmployeeIds) {
                        $q2->whereIn('employee_id', $allowedEmployeeIds);
                    });
                })
                ->latest()
                ->limit(8)
                ->get()
                ->map(function($t) {

                $assignment = $t->assignments->first();
                $emp = $assignment?->assignedTo;

                return [
                    'title' => $t->title,

                    'emp_name' => $emp->full_name ?? 'N/A',

                    'dept' => $emp
                        ? (is_object($emp->department)
                            ? ($emp->department->name ?? 'N/A')
                            : ($emp->department ?? 'N/A'))
                        : 'N/A',

                    'due_date' => $t->due_date
                        ? $t->due_date->format('Y-m-d')
                        : null,

                    // status from assignment table
                    'status' => $assignment->status ?? 'N/A',

                    // progress from assignment table
                    'progress' => $assignment->progress ?? 0
                ];
            });

            return response()->json([
                'stats' => $stats,
                'dept_health' => $deptHealth,
                'overdue_tasks' => $overdueTasks,
                'recent_tasks' => $recentTasks
            ]);
        }

        $allowedEmployeeIds = PermissionHelper::getAllowedEmployeeIds();

         $employees = Employee::whereIn('status', ['active', 'probation', 'notice_period'])->where('tenant_id', $tenantId)->with('department')->get();

        // $employees = Employee::whereIn('status', ['active', 'probation', 'notice_period'])
        //     ->when($allowedEmployeeIds && count($allowedEmployeeIds), function($q) use ($allowedEmployeeIds) {
        //         $q->whereIn('id', $allowedEmployeeIds);
        //     })
        //     ->with('department')
        //     ->get();
        $departments = Department::where('tenant_id', $tenantId)->get();
        $modulePermission = PermissionHelper::getModule('tasks');

        return view('admin.tasksPerformance.index', compact('employees', 'departments', 'modulePermission'));
    }

    public function tasklist(Request $request)
    {  
         $tenantId = getTenantId();
        $allowedEmployeeIds = PermissionHelper::getAllowedEmployeeIds();
        
        // Get user's department if they are an employee (non-admin)
        $userDepartmentId = null;
        $user = auth()->user();
        if ($user->role_id != 1) {  // Not admin
            $userDepartmentId = PermissionHelper::getEmployeeDepartmentId();
        }

        // Filter tasks by allowed employees
        $tasks = Task::where('tenant_id', $tenantId)
              
        ->with([
                'assignments' => function ($q) use ($tenantId) {
                    $q->where('tenant_id', $tenantId);
                },
                'assignments.assignedTo.department'
            ])
            ->when($allowedEmployeeIds && count($allowedEmployeeIds), function($q) use ($allowedEmployeeIds,$tenantId) {
                $q->whereHas('assignments', function($q2) use ($allowedEmployeeIds, $tenantId) {
                    $q2->whereIn('employee_id', $allowedEmployeeIds);
                     $q2->where('tenant_id', $tenantId);
                });
            })
            ->get();

        // Filter employees by department (if non-admin) and allowed IDs
        $employees = Employee::where('tenant_id', $tenantId)->where('status', 'active')
            ->when($userDepartmentId, function($q) use ($userDepartmentId) {
                $q->where('department_id', $userDepartmentId);
            })
            ->when($allowedEmployeeIds && count($allowedEmployeeIds), function($q) use ($allowedEmployeeIds) {
                $q->whereIn('id', $allowedEmployeeIds);
            })
            ->get();

        // Filter departments: show all for admin, only user's dept for non-admin
        $departments = $userDepartmentId 
            ? Department::where('tenant_id', $tenantId)->where('id', $userDepartmentId)->orderBy('name')->get()
            : Department::where('tenant_id', $tenantId)->orderBy('name')->get();

        $statuses = ['pending', 'in_progress', 'completed', 'reassigned', 'cancelled'];

        return view('admin.tasksPerformance.tasklist', compact('tasks', 'employees', 'departments', 'statuses'));
    }

    public function overdue(Request $request)
    { 
        $tenantId = getTenantId();
        $allowedEmployeeIds = PermissionHelper::getAllowedEmployeeIds();
        
        // Get user's department if they are an employee (non-admin)
        $userDepartmentId = null;
        $user = auth()->user();
        if ($user->role_id != 1) {  // Not admin
            $userDepartmentId = PermissionHelper::getEmployeeDepartmentId();
        }

        if ($request->ajax()) {
            $tasks = TaskAssignment::where('tenant_id', $tenantId)->when($allowedEmployeeIds && count($allowedEmployeeIds), function($q) use ($allowedEmployeeIds) {
                        $q->whereIn('employee_id', $allowedEmployeeIds);
                    })
                    // ->where('status', '!=', 'completed')
                ->with(['task' => function ($q) use ($tenantId) {
                        $q->where('tenant_id', $tenantId);
                    }, 
                 'assignedTo.department', 'assignedBy'])
                ->get()
            //    ->filter(function($a) {
            //             $due = $a->due_date ?? ($a->task->due_date ?? null);

            //             return $due &&
            //                 \Carbon\Carbon::parse($due)->lt(now()->startOfDay());
            //         })
            ->filter(function ($a) {
                $due = $a->task->due_date ?? today();
                    if (!$due) {
                        return false;
                    }
                    $dueDate = \Carbon\Carbon::parse($due)->startOfDay();

                    return (
                        // completed_date IS NOT NULL
                        $a->completed_date &&
                        \Carbon\Carbon::parse($a->completed_date)->startOfDay()->gt($dueDate)
                    ) || (
                        // completed_date IS NULL
                        !$a->completed_date &&
                        $dueDate->lt(now()->startOfDay())
                    );
                })
                ->map(function($t) {
                    $due = $t->due_date ?? ($t->task->due_date ?? null);
                    return [
                        'id' => $t->id,
                        'title' => $t->task->title ?? 'NA',
                        'category' => $t->task->category ?? 'NA',
                        'empName' => $t->assignedTo->full_name ?? 'NA',
                        'emp_id' => $t->employee_id,
                        'dept' => is_object($t->assignedTo->department ?? null) ? ($t->assignedTo->department->name ?? 'N/A') : ($t->assignedTo->department ?? 'N/A'),
                        'dept_id' => $t->department_id,
                        'priority' => $t->priority ?? ($t->task->priority ?? 'medium'),
                        'due' => $due ? \Carbon\Carbon::parse($due)->format('Y-m-d') : null,
                        'work_date' => $t->work_date ? \Carbon\Carbon::parse($t->work_date)->format('Y-m-d') : null,
                        'progress' => $t->progress ?? 0,
                        'status' => $t->status,
                        'desc' => $t->description ?? ($t->task->description ?? 'NA'),
                        'assigner' => $t->assignedBy->name ?? ($t->task->assignedBy->name ?? 'NA'),
                        'assignedOn' => $t->created_at->format('Y-m-d'),
                    ];
                })->values();

            return response()->json($tasks);
        }

        $employees = Employee::where('tenant_id', $tenantId)->where('status', 'active')
                ->when($allowedEmployeeIds && count($allowedEmployeeIds), function($q) use ($allowedEmployeeIds) {
                    $q->whereIn('id', $allowedEmployeeIds);
                })
                ->with('department')->get();
        $departments = Department::where('tenant_id', $tenantId)->when($userDepartmentId, function($q) use ($userDepartmentId) {
                $q->where('id', $userDepartmentId);
            })->orderBy('name')->get();

        return view('admin.tasksPerformance.overdue', compact('employees', 'departments'));
    }


    public function empReport(Request $request)
    {  
        $tenantId = getTenantId();
        $allowedEmployeeIds = PermissionHelper::getAllowedEmployeeIds();
        $employees = Employee::where('tenant_id', $tenantId)
            ->whereIn('status', ['active', 'probation', 'notice_period'])
            ->when($allowedEmployeeIds && count($allowedEmployeeIds), function($q) use ($allowedEmployeeIds) {
                $q->whereIn('id', $allowedEmployeeIds);
            })
            ->with(['department'])
            ->get()
            ->map(function ($emp) use ($tenantId) {
                $assignments = TaskAssignment::where('tenant_id', $tenantId)->where('employee_id', $emp->id)->with('task')->get();
                
                $total = $assignments->count();
                $done = $assignments->where('status', 'completed')->count();
                $inprog = $assignments->whereIn('status', ['in_progress', 'pending'])->count();
                $overdue = $assignments->where('status', '!=', 'completed')
                    ->filter(function($a) {
                        $due = $a->due_date ?? ($a->task->due_date ?? null);
                        return $due && \Carbon\Carbon::parse($due)->isPast();
                    })->count();

                $completion = $total ? round(($done / $total) * 100) : 0;
                
                return [
                    'id' => $emp->id,
                    'name' => $emp->full_name,
                    'desg' => $emp->position ?? 'Staff',
                    'dept' => is_object($emp->department) ? ($emp->department->name ?? 'N/A') : ($emp->department ?? 'N/A'),
                    'total' => $total,
                    'done' => $done,
                    'inprog' => $inprog,
                    'overdue' => $overdue,
                    'completion' => $completion,
                    'ontime' => 100, // Optional: logic for on-time delivery
                    'avgTat' => '—', // Optional: average turnaround time
                    'tasks' => $assignments->map(function($a) {
                        return [
                            'title' => $a->task->title ?? 'N/A',
                            'category' => $a->task->category ?? 'General',
                            'priority' => $a->priority ?? ($a->task->priority ?? 'medium'),
                            'due' => $a->due_date ? $a->due_date->format('Y-m-d') : ($a->task->due_date ? $a->task->due_date->format('Y-m-d') : null),
                            'status' => $a->status,
                            'progress' => $a->progress ?? 0
                        ];
                    })
                ];
            });
        $userDepartmentId = null;
        $user = auth()->user();
        if ($user->role_id != 1) { // Not admin
        $userDepartmentId = PermissionHelper::getEmployeeDepartmentId();
        }
        $departments = Department::where('tenant_id', $tenantId)
            ->when($userDepartmentId, function($q) use ($userDepartmentId) {
                $q->where('id', $userDepartmentId);
            })
            ->orderBy('name')->get();

        return view('admin.tasksPerformance.emp_report', compact('employees', 'departments'));
    }

    public function deptReport(Request $request)
    {   
         $tenantId = getTenantId();
        $allowedEmployeeIds = PermissionHelper::getAllowedEmployeeIds();
        $userDepartmentId = null;
        $user = auth()->user();
        if ($user->role_id != 1) {  // Not admin
            $userDepartmentId = PermissionHelper::getEmployeeDepartmentId();
        }

        $departmentsQuery = $userDepartmentId
            ? Department::where('tenant_id', $tenantId)->where('id', $userDepartmentId)
            : Department::where('tenant_id', $tenantId);

        $departments = $departmentsQuery->get()->map(function($dept) use ($allowedEmployeeIds, $tenantId) {
            $assignmentsQuery = TaskAssignment::where('tenant_id', $tenantId)
            ->where('department_id', $dept->id)
            ->with([
                'task' => function ($q) use ($tenantId) {
                    $q->where('tenant_id', $tenantId);
                }
            ]);
            if ($allowedEmployeeIds && count($allowedEmployeeIds)) {
                $assignmentsQuery->whereIn('employee_id', $allowedEmployeeIds);
            }
            $assignments = $assignmentsQuery->get();

            $total = $assignments->count();
            $done = $assignments->where('status', 'completed')->count();
            $inprog = $assignments->whereIn('status', ['in_progress', 'pending'])->count();
            $overdue = $assignments->where('status', '!=', 'completed')
                ->filter(function($a) {
                    $due = $a->due_date ?? ($a->task->due_date ?? null);
                    return $due && \Carbon\Carbon::parse($due)->isPast();
                })->count();

            $critOD = $assignments->where('status', '!=', 'completed')
                ->filter(function($a) {
                    $due = $a->due_date ?? ($a->task->due_date ?? null);
                    $priority = $a->priority ?? ($a->task->priority ?? 'medium');
                    return $due && \Carbon\Carbon::parse($due)->isPast() && $priority === 'critical';
                })->count();

            $empCountQuery = Employee::where('tenant_id', $tenantId)
             ->where('department_id', $dept->id)
                ->whereIn('status', ['active', 'probation', 'notice_period']);
            if ($allowedEmployeeIds && count($allowedEmployeeIds)) {
                $empCountQuery->whereIn('id', $allowedEmployeeIds);
            }
            $empCount = $empCountQuery->count();

            $completion = $total ? round(($done / $total) * 100) : 0;

            return [
                'name' => $dept->name,
                'total' => $total,
                'done' => $done,
                'inprog' => $inprog,
                'overdue' => $overdue,
                'critOD' => $critOD,
                'empCount' => $empCount,
                'completion' => $completion
            ];
        });

        return view('admin.tasksPerformance.dept_report', compact('departments'));
    }

    public function analytics(Request $request)
    {   
        $tenantId = getTenantId();
        if ($request->ajax()) {
            $allowedEmployeeIds = PermissionHelper::getAllowedEmployeeIds();
            $tasks = Task::where('tenant_id', $tenantId)
             ->with(['assignments' => function($q) use ($allowedEmployeeIds, $tenantId) {
                 $q->where('tenant_id', $tenantId);
                if ($allowedEmployeeIds && count($allowedEmployeeIds)) {
                    $q->whereIn('employee_id', $allowedEmployeeIds);
                }
            }]);
            if ($allowedEmployeeIds && count($allowedEmployeeIds)) {
                $tasks = $tasks->whereHas('assignments', function($q) use ($allowedEmployeeIds , $tenantId) {
                    $q->whereIn('employee_id', $allowedEmployeeIds);
                      $q->where('tenant_id', $tenantId);
                });
            }
            $tasks = $tasks->get();

            $assignmentsQuery = TaskAssignment::where('tenant_id', $tenantId)
                            ->with([
                                    'assignedTo.department',
                                    'task' => function ($q) use ($tenantId) {
                                        $q->where('tenant_id', $tenantId);
                                    }
                                ]);
            if ($allowedEmployeeIds && count($allowedEmployeeIds)) {
                $assignmentsQuery->whereIn('employee_id', $allowedEmployeeIds);
            }
            $assignments = $assignmentsQuery->get();

            $employeesQuery = Employee::where('tenant_id', $tenantId)
             ->whereIn('status', ['active', 'probation', 'notice_period'])->with('department');
            if ($allowedEmployeeIds && count($allowedEmployeeIds)) {
                $employeesQuery->whereIn('id', $allowedEmployeeIds);
            }
            $employees = $employeesQuery->get();

            $departments = Department::where('tenant_id', $tenantId)->get();

            $doneAssignments = $assignments->where('status', 'completed');

            // 1. Insights
            $avgComp = $assignments->count() ? round(($doneAssignments->count() / $assignments->count()) * 100) : 0;
            $critOD = $assignments->where('status', '!=', 'completed')
                ->filter(function($a) {
                    $due = $a->due_date ?? ($a->task->due_date ?? null);
                    $priority = $a->priority ?? ($a->task->priority ?? 'medium');
                    return $due && \Carbon\Carbon::parse($due)->isPast() && $priority === 'critical';
                })->count();

            // 2. Top Performers
            $topPerformers = $employees->map(function($emp) use ($assignments) {
                $myTasks = $assignments->where('employee_id', $emp->id);
                $done = $myTasks->where('status', 'completed')->count();
                $total = $myTasks->count();
                $rate = $total ? round(($done / $total) * 100) : 0;
                return [
                    'name' => $emp->full_name,
                    'total' => $total,
                    'done' => $done,
                    'rate' => $rate
                ];
            })->filter(fn($x) => $x['total'] > 0)->sortByDesc('rate')->take(10)->values();

            $bestEmp = $topPerformers->first();

            // 3. Dept On-Time Rate
            $deptOnTime = $departments->map(function($dept) use ($assignments) {
                $dTasks = $assignments->where('department_id', $dept->id)->where('status', 'completed');
                // For now, let's assume all completed are "on-time" unless we have a completed_at column
                // We can improve this if the schema has a completion date
                $rate = $dTasks->count() ? 100 : null; 
                return [
                    'name' => $dept->name,
                    'rate' => $rate
                ];
            });

            // 4. Priority Breach
            $priorityBreach = collect(['critical', 'high', 'medium', 'low'])->map(function($pri) use ($assignments) {
                $priTasks = $assignments->filter(fn($a) => ($a->priority ?? ($a->task->priority ?? 'medium')) === $pri);
                $total = $priTasks->count();
                $od = $priTasks->where('status', '!=', 'completed')->filter(function($a) {
                    $due = $a->due_date ?? ($a->task->due_date ?? null);
                    return $due && \Carbon\Carbon::parse($due)->isPast();
                })->count();
                $rate = $total ? round(($od / $total) * 100) : 0;
                return [
                    'priority' => $pri,
                    'total' => $total,
                    'od' => $od,
                    'rate' => $rate
                ];
            });

            return response()->json([
                'insights' => [
                    'bestEmp' => $bestEmp,
                    'avgComp' => $avgComp,
                    'critOD' => $critOD,
                    'totalTasks' => $assignments->count(),
                    'doneTasks' => $doneAssignments->count()
                ],
                'topPerformers' => $topPerformers,
                'deptOnTime' => $deptOnTime,
                'priorityBreach' => $priorityBreach,
                'avgTat' => [] // Average Turnaround Time would need a completed_at column
            ]);
        }

        return view('admin.tasksPerformance.analytics');
    }

    public function board(Request $request)
    {
        return view('admin.tasksPerformance.board');
    }

    public function store(Request $request)
    {
        if (!$this->checkPermission('add')) {
            return response()->json(['status' => false, 'message' => 'Unauthorized to add tasks.'], 403);
        }

        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date',
            'tasks' => 'required|array',
            'tasks.*.title' => 'required|string|max:255',
        ]);

        $result = $this->repo->createPerformanceTask($request);

        return response()->json($result, $result['status'] ? 200 : 500);
    }
   
    public function taskupdate(Request $request, $id)
    {
        if (!$this->checkPermission('edit')) {
            return response()->json(['status' => false, 'message' => 'Unauthorized to edit tasks.'], 403);
        }

        $request->validate([
            'title' => 'required|string|max:255',
        ]);

        $result = $this->repo->updateTask($id, $request);

        return response()->json($result, $result['status'] ? 200 : 500);
    }

}
