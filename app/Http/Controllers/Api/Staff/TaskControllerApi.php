<?php

namespace App\Http\Controllers\Api\Staff;

use App\Http\Controllers\Controller;
use App\Repositories\Employee\TaskRepositoryInterfaceApi;
use App\Repositories\Employee\StaffAuthRepository;
use Illuminate\Http\Request;
use App\Models\AdminUser;
use App\Models\Employee;
use Illuminate\Support\Facades\Log;

class TaskControllerApi extends Controller
{
    protected StaffAuthRepository $authRepo;
    protected TaskRepositoryInterfaceApi $repo;

    private const ERR = [
        'TOKEN_INVALID' => 'TOKEN_INVALID',
        'USER_NOT_FOUND' => 'USER_NOT_FOUND',
        'EMPLOYEE_NOT_FOUND' => 'EMPLOYEE_NOT_FOUND',
        'VALIDATION_ERROR' => 'VALIDATION_ERROR',
        'SERVER_ERROR' => 'SERVER_ERROR',
    ];

    public function __construct(StaffAuthRepository $authRepo, TaskRepositoryInterfaceApi $repo)
    {
        $this->authRepo = $authRepo;
        $this->repo = $repo;
    }

    private function verifyToken(Request $req): array
    {
        $token = $this->authRepo->extractBearerToken($req);
        if (!$token) return ['valid' => false, 'code' => self::ERR['TOKEN_INVALID'], 'msg' => 'Authorization token required.'];

        $decoded = $this->authRepo->validateJwtToken($token);
        if (!$decoded || !isset($decoded->data->user_id)) {
            return ['valid' => false, 'code' => self::ERR['TOKEN_INVALID'], 'msg' => 'Invalid or expired token.'];
        }

        $user = AdminUser::find($decoded->data->user_id);
        if (!$user || !$this->authRepo->verifyTokenInDb($user, $token)) {
            return ['valid' => false, 'code' => self::ERR['TOKEN_INVALID'], 'msg' => 'Token mismatch.'];
        }

        return ['valid' => true, 'user_id' => $decoded->data->user_id];
    }

    // ─────────────────────────────────────────
    // 🔹 Helper: Format Date to YYYY-MM-DD
    // ─────────────────────────────────────────
    private function formatDate($date): ?string
    {
        if (!$date) return null;
        
        if ($date instanceof \DateTimeInterface) {
            return $date->format('Y-m-d');
        }
        
        if (is_string($date)) {
            return \Carbon\Carbon::parse($date)->format('Y-m-d');
        }
        
        return null;
    }

    // 🔹 Helper: Format DateTime to ISO (for timestamps like created_at)
    private function formatDateTime($date): ?string
    {
        if (!$date) return null;
        return $date instanceof \DateTimeInterface ? $date->format('Y-m-d H:i:s') : null;
    }

    private function getEmployee(AdminUser $user): ?Employee
    {
        return Employee::where('tenant_id', $user->tenant_id)
            ->where(function ($query) use ($user) {
                $query->where('phone', $user->mobile)
                    ->orWhere('email', $user->email);
            })
            ->first();
    }

    private function ok(string $msg, $data = null, int $status = 200)
    {
        return response()->json(['success' => true, 'message' => $msg, 'data' => $data], $status);
    }

    private function err(int $status, string $code, string $msg, array $extra = [])
    {
        $r = ['success' => false, 'message' => $msg, 'error_code' => $code];
        if (!empty($extra['fields'])) $r['required_fields'] = $extra['fields'];
        if (!empty($extra['errors'])) $r['errors'] = $extra['errors'];
        if (app()->environment('local') && !empty($extra['debug'])) $r['debug'] = $extra['debug'];
        return response()->json($r, $status);
    }

    private function getCreateTaskFields(): array
    {
        return [
            'body' => [
                'employee_id' => ['type' => 'integer', 'required' => true, 'description' => 'Employee ID', 'example' => 30],
                'start_date' => ['type' => 'string', 'required' => true, 'description' => 'Start Date', 'example' => '2026-05-21'],
                'end_date' => ['type' => 'string', 'required' => true, 'description' => 'End Date', 'example' => '2026-05-25'],
                'title' => ['type' => 'string', 'required' => true, 'description' => 'Task Title', 'example' => 'Complete Report'],
                'department_id' => ['type' => 'integer', 'required' => false, 'example' => 6],
                'priority' => ['type' => 'string', 'required' => false, 'allowed_values' => ['low','medium','high','urgent'], 'default' => 'medium'],
                'description' => ['type' => 'string', 'required' => false],
                'category' => ['type' => 'string', 'required' => false],
                'estimated_hours' => ['type' => 'number', 'required' => false],
                'recurring' => ['type' => 'string', 'required' => false, 'allowed_values' => ['yes','no','daily','weekly','monthly'], 'default' => 'no'],
                'tags' => ['type' => 'array', 'required' => false, 'example' => ['urgent','report']],
                'success_criteria' => ['type' => 'string', 'required' => false],
            ],
            'content_type' => 'application/json'
        ];
    }

    private function getUpdateStatusFields(): array
    {
        return [
            'body' => [
                'status' => ['type' => 'string', 'required' => true, 'allowed_values' => ['pending','in_progress','completed','blocked']]
            ],
            'path_params' => ['id' => ['type' => 'integer', 'required' => true, 'description' => 'Task ID']],
            'content_type' => 'application/json'
        ];
    }

    // ─────────────────────────────────────────
    // 🔹 CREATE TASK
    // ─────────────────────────────────────────
    public function createTask(Request $request)
    {
        try {
            $auth = $this->verifyToken($request);
            if (!$auth['valid']) return $this->err(401, $auth['code'], $auth['msg'], ['fields' => $this->getCreateTaskFields()]);

            $user = AdminUser::find($auth['user_id']);
            if (!$user) return $this->err(404, self::ERR['USER_NOT_FOUND'], 'User not found.', ['fields' => $this->getCreateTaskFields()]);

            $validated = $request->validate([
                'employee_id' => ['required', 'integer', 'exists:employees,id'],
                'start_date' => ['required', 'date', 'date_format:Y-m-d'],
                'end_date' => ['required', 'date', 'date_format:Y-m-d', 'after_or_equal:start_date'],
                'title' => ['required', 'string', 'min:3', 'max:255'],
                'department_id' => ['nullable', 'integer', 'exists:departments,id'],
                'priority' => ['nullable', 'string', 'in:low,medium,high,urgent'],
                'description' => ['nullable', 'string', 'max:1000'],
                'category' => ['nullable', 'string', 'max:100'],
                'estimated_hours' => ['nullable', 'numeric', 'min:0'],
                'recurring' => ['nullable', 'string', 'in:yes,no,daily,weekly,monthly'],
                'tags' => ['nullable', 'array'],
                'tags.*' => ['string', 'max:50'],
                'success_criteria' => ['nullable', 'string', 'max:500'],
            ], [
                'employee_id.required' => 'Employee ID is required.',
                'start_date.required' => 'Start date is required.',
                'end_date.after_or_equal' => 'End date must be >= start date.',
                'title.required' => 'Task title is required.',
                'title.min' => 'Title must be at least 3 characters.',
            ]);
            $authEmployee = $this->getEmployee($user);
            // ✅ Pass authenticated user ID to repository
            $result = $this->repo->createTask($validated, $authEmployee->id);

            if (!$result['success']) {
                return $this->err(500, self::ERR['SERVER_ERROR'], $result['message'], ['fields' => $this->getCreateTaskFields()]);
            }

            $task = $result['task'];
            $assignment = $result['assignment'];
            $targetEmployee = Employee::find($validated['employee_id']);
            
            $isSelf = $authEmployee && $targetEmployee && $authEmployee->id == $targetEmployee->id;

            // ✅ Return formatted response
            return $this->ok('Task created successfully.', [
                'task' => [
                    'id' => $task->id,
                    'title' => $task->title,
                    'description' => $task->description,
                    'priority' => $task->priority,
                    'category' => $task->category,
                    'estimated_hours' => $task->estimated_hours,
                    'recurring' => $task->recurring,
                    'tags' => is_string($task->tags) ? json_decode($task->tags, true) : $task->tags, // ✅ Decode JSON tags
                    'success_criteria' => $task->success_criteria,
                    'approve_status' => $task->approve_status,
                    
                    // ✅ FORMATTED DATES
                    'start_date' => $this->formatDate($task->start_date),
                    'due_date' => $this->formatDate($task->due_date),
                    'work_date' => $this->formatDate($task->work_date),
                    'created_at' => $this->formatDateTime($task->created_at),
                    'updated_at' => $this->formatDateTime($task->updated_at),
                    
                    'assigned_by' => $task->assigned_by ? [
                        'id' => $task->assigned_by,
                        'name' => $authEmployee->full_name
                    ] : null
                ],
                
                'assignment' => [
                    'id' => $assignment->id,
                    'employee_id' => $assignment->employee_id,
                    'employee_name' => $targetEmployee?->full_name,
                    'department_id' => $assignment->department_id,
                    'status' => $assignment->status,
                    
                    // ✅ FORMATTED DATE
                    'work_date' => $this->formatDate($assignment->work_date),
                    'created_at' => $this->formatDateTime($assignment->created_at)
                ],
                
                'assignment_info' => [
                    'assigned_to_self' => $isSelf,
                    'message' => $isSelf 
                        ? 'Task assigned to yourself' 
                        : 'Assigned to ' . ($targetEmployee?->full_name ?? 'Employee')
                ]
                
            ], 201);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return $this->err(422, self::ERR['VALIDATION_ERROR'], 'Please check input fields.', [
                'errors' => $e->errors(), 'fields' => $this->getCreateTaskFields()
            ]);
        } catch (\Exception $e) {
            Log::error('CreateTask Error: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return $this->err(500, self::ERR['SERVER_ERROR'], 'Server error.', ['fields' => $this->getCreateTaskFields()]);
        }
    }

    // ─────────────────────────────────────────
    // 🔹 GET TASKS
    // ─────────────────────────────────────────
   
    public function getTasks(Request $request)
    {
        try {
            $auth = $this->verifyToken($request);
            if (!$auth['valid']) return $this->err(401, $auth['code'], $auth['msg']);

            $user = AdminUser::find($auth['user_id']);
            $employee = $user ? $this->getEmployee($user) : null;
            if (!$employee) return $this->err(404, self::ERR['EMPLOYEE_NOT_FOUND'], 'Employee not found.');

            $result = $this->repo->getTasks($request, $employee->id);
            if (!$result['success']) return $this->err(500, self::ERR['SERVER_ERROR'], $result['message']);

            // ✅ Format tasks response with clear employee info
            $formattedTasks = collect($result['tasks']->items())->map(function($task) use ($employee) {
                // Get the assignment for this task (there could be multiple, but we show the relevant one)
                $assignment = $task->assignments->first();
                
                // Determine if this task belongs to current user or a subordinate
                $isOwnTask = $assignment && $assignment->employee_id == $employee->id;
                $assignedEmployee = $assignment?->assignedTo;

                return [
                    'id' => $task->id,
                    'title' => $task->title,
                    'description' => $task->description,
                    'priority' => $task->priority,
                    'category' => $task->category,
                    'approve_status' => $task->approve_status,
                    'progress' => $task->progress,
                    
                    // ✅ FORMATTED DATES
                    'start_date' => $this->formatDate($task->start_date),
                    'due_date' => $this->formatDate($task->due_date),
                    'work_date' => $this->formatDate($task->work_date),
                    'created_at' => $this->formatDateTime($task->created_at),
                    
                    // ✅ Decode tags from JSON string to array
                    'tags' => is_string($task->tags) ? json_decode($task->tags, true) : $task->tags,
                    
                    'assigned_by' => $task->assignedBy ? [
                        'id' => $task->assignedBy->id,
                        'name' => $task->assignedBy->name
                    ] : null,
                    
                    // ✅ CLEAR EMPLOYEE INFO (Always show who this task is for)
                    'assigned_to' => $assignedEmployee ? [
                        'id' => $assignedEmployee->id,
                        'full_name' => $assignedEmployee->full_name,
                        'employee_code' => $assignedEmployee->employee_code ?? 'N/A',
                        'phone' => $assignedEmployee->phone ?? null,
                        'is_self' => $isOwnTask,  // ✅ Flag: true if this is your task
                        'hint' => $isOwnTask ? '(Your Task)' : ''
                    ] : null,
                    
                    // ✅ Assignment details (status, department, etc.)
                    'assignment_details' => $assignment ? [
                        'id' => $assignment->id,
                        'status' => $assignment->status,
                        'department_id' => $assignment->department_id,
                        'work_date' => $this->formatDate($assignment->work_date),
                        'can_update_status' => $isOwnTask || $this->isManagerOf($employee->id, $assignment->employee_id)
                    ] : null
                ];
            });

            // ✅ Check if user is manager (has subordinates)
            $hasSubordinates = Employee::where('reporting_manager_id', $employee->id)->exists();

            return $this->ok('Tasks fetched successfully.', [
                'tasks' => $formattedTasks,
                'user_context' => [
                    'my_employee_id' => $employee->id,
                    'my_name' => $employee->full_name,
                    'is_manager' => $hasSubordinates,
                    'can_filter_by_employee' => $hasSubordinates  // Manager can filter by subordinate
                ],
                'filters_applied' => [
                    'date' => $request->date ?? null,
                    'priority' => $request->priority ?? null,
                    'status' => $request->status ?? null,
                    'employee_id' => $request->employee_id ?? null
                ],
                'pagination' => [
                    'total' => $result['tasks']->total(),
                    'per_page' => $result['tasks']->perPage(),
                    'current_page' => $result['tasks']->currentPage(),
                    'last_page' => $result['tasks']->lastPage(),
                    'has_more' => $result['tasks']->hasMorePages()
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('GetTasks Error: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return $this->err(500, self::ERR['SERVER_ERROR'], 'Failed to fetch tasks.');
        }
    }


    // ─────────────────────────────────────────
    // 🔹 Required Fields: Manager Employee List
    // ─────────────────────────────────────────
    private function getManagerEmployeeListFields(): array
    {
        return [
            'headers' => [
                'Authorization' => [
                    'type' => 'string',
                    'required' => true,
                    'example' => 'Bearer eyJ0eXAiOiJKV1QiLCJhbGc...',
                    'description' => 'JWT Bearer Token of logged-in employee'
                ]
            ],
            'response' => [
                'success' => 'boolean',
                'message' => 'string',
                'data' => [
                    'current_user' => [
                        'id' => 'integer',
                        'full_name' => 'string',
                        'employee_code' => 'string',
                        'is_manager' => 'boolean'
                    ],
                    'manager_info' => [
                        'id' => 'integer|null',
                        'full_name' => 'string|null',
                        'note' => 'Your reporting manager (for verification)'
                    ],
                    'assignable_employees' => [
                        'type' => 'array',
                        'items' => [
                            'id' => 'integer',
                            'full_name' => 'string',
                            'employee_code' => 'string',
                            'is_self' => 'boolean (true if this is you)'
                        ]
                    ],
                    'total_count' => 'integer'
                ]
            ],
            'note' => 'Returns employees who report to you + yourself. Use "id" field for task assignment.'
        ];
    }

    // ─────────────────────────────────────────
    // 🔹 API: Get Manager Employee List (For Task Assignment)
    // ─────────────────────────────────────────
    public function getManagerEmployeeList(Request $request)
    {
        try {
            // 🔹 Step 1: Verify Token
            $auth = $this->verifyToken($request);
            if (!$auth['valid']) {
                return $this->err(401, $auth['code'], $auth['msg'], [
                    'fields' => $this->getManagerEmployeeListFields()
                ]);
            }

            // 🔹 Step 2: Get Authenticated User & Employee
            $user = AdminUser::find($auth['user_id']);
            if (!$user) {
                return $this->err(404, self::ERR['USER_NOT_FOUND'], 'User not found.', [
                    'fields' => $this->getManagerEmployeeListFields()
                ]);
            }

            $authEmployee = $this->getEmployee($user);
            if (!$authEmployee) {
                return $this->err(404, self::ERR['EMPLOYEE_NOT_FOUND'], 'Employee record not found.', [
                    'fields' => $this->getManagerEmployeeListFields()
                ]);
            }
            $tenantId = $authEmployee->tenant_id;
         


            // 🔹 Step 3: Get Manager Info (for verification)
            $managerInfo = null;
            if ($authEmployee->reporting_manager_id) {
                $manager = Employee::select('id', 'full_name', 'employee_code')
                     ->where('tenant_id', $tenantId)
                    ->find($authEmployee->reporting_manager_id);
                
                if ($manager) {
                    $managerInfo = [
                        'id' => $manager->id,
                        'full_name' => $manager->full_name,
                        'employee_code' => $manager->employee_code ?? null,
                        'note' => 'Your reporting manager (for verification)'
                    ];
                }
            }

            // 🔹 Step 4: Fetch Employees who report to this user + Self
            // Logic: reporting_manager_id = authEmployee->id OR id = authEmployee->id (self)
            $employees = Employee::select('id', 'full_name', 'employee_code', 'reporting_manager_id')
                 ->where('tenant_id', $tenantId)
                ->where(function($query) use ($authEmployee) {
                    $query->where('reporting_manager_id', $authEmployee->id)  // Subordinates
                        ->orWhere('id', $authEmployee->id);                  // Self
                })
                ->whereNotIn('status', ['exited', 'inactive'])  // Exclude exited employees
                ->orderBy('full_name', 'asc')
                ->get();

            // 🔹 Step 5: Format Response
            $formattedEmployees = $employees->map(function($emp) use ($authEmployee) {
                return [
                    'id' => $emp->id,
                    'full_name' => $emp->full_name,
                    'employee_code' => $emp->employee_code ?? 'N/A',
                    'is_self' => $emp->id == $authEmployee->id,  // ✅ Flag for self
                    'hint' => $emp->id == $authEmployee->id ? '(You)' : ''
                ];
            });

            Log::info('Manager Employee List Fetched', [
                'user_id' => $auth['user_id'],
                'auth_employee_id' => $authEmployee->id,
                'total_assignable' => $formattedEmployees->count(),
                'is_manager' => $formattedEmployees->count() > 1  // If count > 1, user has subordinates
            ]);

            // 🔹 Step 6: Return Response
            return $this->ok('Employee list fetched successfully.', [
                'current_user' => [
                    'id' => $authEmployee->id,
                    'full_name' => $authEmployee->full_name,
                    'employee_code' => $authEmployee->employee_code ?? 'N/A',
                    'is_manager' => $formattedEmployees->count() > 1  // Has subordinates
                ],
                'manager_info' => $managerInfo,
                'assignable_employees' => $formattedEmployees,
                'total_count' => $formattedEmployees->count(),
                'usage_hint' => 'Use "id" field from assignable_employees for task assignment. You can assign to yourself too.'
            ]);

        } catch (\Exception $e) {
            Log::error('getManagerEmployeeList Error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            return $this->err(500, self::ERR['SERVER_ERROR'], 'Failed to fetch employee list.', [
                'fields' => $this->getManagerEmployeeListFields(),
                'debug' => app()->environment('local') ? ['msg' => $e->getMessage()] : null
            ]);
        }
    }

    // ─────────────────────────────────────────
    // 🔹 UPDATE STATUS
    // ─────────────────────────────────────────
    // ─────────────────────────────────────────
// 🔹 API: UPDATE TASK STATUS (Employee OR Manager can update)
// ─────────────────────────────────────────
public function updateStatus(Request $request, int $id)
{
    try {
        // 🔹 Step 1: Verify Token
        $auth = $this->verifyToken($request);
        if (!$auth['valid']) {
            return $this->err(401, $auth['code'], $auth['msg'], ['fields' => $this->getUpdateStatusFields()]);
        }

        $user = AdminUser::find($auth['user_id']);
        if (!$user) {
            return $this->err(404, self::ERR['USER_NOT_FOUND'], 'User not found.', ['fields' => $this->getUpdateStatusFields()]);
        }

        $authEmployee = $this->getEmployee($user);
        if (!$authEmployee) {
            return $this->err(404, self::ERR['EMPLOYEE_NOT_FOUND'], 'Employee record not found.', ['fields' => $this->getUpdateStatusFields()]);
        }
        $tenantId = $authEmployee->tenant_id;
        $authEmployee_id = $authEmployee->id;

        // 🔹 Step 2: Find Assignment & Get Assigned Employee ID
        $assignment = \App\Models\TaskAssignment::where('tenant_id', $tenantId)->with(['task', 'assignedTo'])->where('task_id', $id)->first();
        if (!$assignment) {
            return $this->err(404, self::ERR['DATA_NOT_FOUND'], 'Task assignment not found.', ['fields' => $this->getUpdateStatusFields()]);
        }

        $taskEmployeeId = $assignment->employee_id;
        $canUpdate = false;
        $updateRole = 'none';

        // 🔹 Step 3: Permission Check
        if ($authEmployee->id == $taskEmployeeId) {
            $canUpdate = true;
            $updateRole = 'self';
        } elseif ($this->isManagerOf($authEmployee->id, $taskEmployeeId)) {
            $canUpdate = true;
            $updateRole = 'manager';
        } elseif ($user->role_id == 1) {
            $canUpdate = true;
            $updateRole = 'admin';
        }

        if (!$canUpdate) {
            return $this->err(403, self::ERR['FORBIDDEN'], 'You are not authorized to update this task status.', ['fields' => $this->getUpdateStatusFields()]);
        }

        // 🔹 Step 4: Validate Input
        $validated = $request->validate([
            'status' => ['required', 'string', 'in:pending,in_progress,completed,blocked,review'],
        ], [
            'status.required' => 'Status field is required.',
            'status.in' => 'Status must be one of: pending, in_progress, completed, blocked, review.',
        ]);

        // 🔹 Step 5: Call Repository (Exact Signature Match)
        // Signature: updateAssignmentStatus(int $taskId, int $employeeId, string $status)
        $result = $this->repo->updateAssignmentStatus($id, $authEmployee_id, $validated['status']);

        if (!$result['success']) {
            return $this->err(500, self::ERR['SERVER_ERROR'], $result['message'], ['fields' => $this->getUpdateStatusFields()]);
        }

        Log::info('Task Status Updated', [
            'task_id' => $id,
            'updated_by_employee_id' => $authEmployee->id,
            'update_role' => $updateRole,
            'new_status' => $validated['status']
        ]);

        // 🔹 Step 6: Return Formatted Response
        return $this->ok('Status updated successfully.', [
            'task_id' => $id,
            'task_title' => $assignment->task?->title ?? null,
            'assigned_to' => [
                'id' => $assignment->assignedTo?->id,
                'full_name' => $assignment->assignedTo?->full_name,
                'employee_code' => $assignment->assignedTo?->employee_code ?? null
            ],
            'updated_by' => [
                'employee_id' => $authEmployee->id,
                'full_name' => $authEmployee->full_name,
                'role' => $updateRole  // 'self' | 'manager' | 'admin'
            ],
            'new_status' => $validated['status'],
            'updated_at' => $this->formatDateTime(now())
        ]);

    } catch (\Illuminate\Validation\ValidationException $e) {
        return $this->err(422, self::ERR['VALIDATION_ERROR'], 'Please check input fields.', [
            'errors' => $e->errors(),
            'fields' => $this->getUpdateStatusFields()
        ]);
    } catch (\Exception $e) {
        Log::error('UpdateStatus Error: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
        return $this->err(500, self::ERR['SERVER_ERROR'], 'Failed to update status.', [
            'fields' => $this->getUpdateStatusFields(),
            'debug' => app()->environment('local') ? ['msg' => $e->getMessage()] : null
        ]);
    }
}

// ─────────────────────────────────────────
// 🔹 Helper: Check if manager manages employee
// ─────────────────────────────────────────
private function isManagerOf(int $managerId, int $employeeId): bool
{
    $employee = \App\Models\Employee::select('reporting_manager_id')->find($employeeId);
    return $employee && $employee->reporting_manager_id == $managerId;
}
}