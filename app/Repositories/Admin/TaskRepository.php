<?php

namespace App\Repositories\Admin;

use App\Models\Task;
use App\Models\TaskAssignment;
use App\Models\Employee;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

use App\Helpers\PermissionHelper;
use App\Repositories\Admin\TaskRepositoryInterface;

use App\Repositories\Admin\ActionTrailRepositoryInterface;

class TaskRepository implements TaskRepositoryInterface
{
    protected $actionTrailRepository;

    public function __construct(ActionTrailRepositoryInterface $actionTrailRepository)
    {
        $this->actionTrailRepository = $actionTrailRepository;
    }

    public function getTasks($request)
    {
        $tenantId = getTenantId();
        $date = $request->date ?? now()->format('Y-m-d');
        $user = auth()->user();
       
        $employee = Employee::where('tenant_id', $tenantId)
                            ->where(function ($q) use ($user) {
                                $q->where('phone', $user->mobile)
                                ->orWhere('email', $user->email);
                            })
                            ->first();

        $query = Task::query();
        $query->where('tenant_id', $tenantId);

        if ($user->role_id != 1) {
            $query->whereHas('assignments', function($q) use ($user, $employee, $date, $tenantId) {
                $q->where('work_date', $date);
                 $q->where('tenant_id', $tenantId);
                $q->where(function($sub) use ($user, $employee) {
                    $sub->where('assigned_by', $user->id);
                    if ($employee) {
                        $sub->orWhere('employee_id', $employee->id)
                            ->orWhereHas('assignedTo', function($m) use ($employee) {
                                $m->where('reporting_manager_id', $employee->id);
                            });
                    }
                });
            });
        }

        // Eager load relevant assignments
        $query->with(['assignments' => function($q) use ($user, $employee, $date, $tenantId) {
            $q->where('tenant_id', $tenantId);
            $q->where('work_date', $date);
            if ($user->role_id != 1) {
                $q->where(function($sub) use ($user, $employee , $tenantId) {
                    $sub->where('assigned_by', $user->id);
                    if ($employee) {
                        $sub->orWhere('employee_id', $employee->id)
                            ->orWhereHas('assignedTo', function($m) use ($employee , $tenantId) {
                                 $m->where('tenant_id', $tenantId);
                                $m->where('reporting_manager_id', $employee->id);
                            });
                    }
                });
            }
            $q->with('assignedTo');
        }]);

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->priority) {
            $query->where('priority', $request->priority);
        }
 
        return $query->latest()->paginate(10);
    }

    public function getEmployees()
    {
        $user = auth()->user();
        $tenantId = getTenantId();
        $query = Employee::where('tenant_id', $tenantId)->whereNotIn('status', ['exited']);

        $modulePermission = PermissionHelper::getModule('tasks');
        if (($user->role_id != 1) && optional($modulePermission)->add)
        {
            $allowedEmployeeIds = PermissionHelper::getAllowedEmployeeIds();
            $query->whereIn('id', $allowedEmployeeIds);
        }elseif($user->role_id != 1){

            $query->where(function ($q) use ($user) {
                $q->Where('email', $user->email)
                ; // 👈 khud ko include kiya
            });
        }
        
        return $query->select('id', 'full_name')
            ->orderBy('full_name', 'asc')
            ->get();
    }

    public function createTasks($request)
    {
        DB::beginTransaction();
         $tenantId = getTenantId();
        try {
            foreach ($request->tasks as $taskData) {

                $task = Task::create([
                    'title' => $taskData['title'],
                    'tenant_id' => $tenantId,
                    'description' => $taskData['description'] ?? null,
                    'work_date' => $request->start_date,
                    'due_date' => $request->end_date,
                    'approve_status' => 'pending',
                    'priority' => 'medium',
                    'assigned_by' => auth()->id(),
                ]);

                $this->addActionTrail(null, $task, 'tasks', 'add');
                    
                $taskAssignment = TaskAssignment::create([
                    'task_id' => $task->id,
                    'tenant_id' => $tenantId,
                    'employee_id' => $request->employee_id,
                    'work_date' => $request->start_date,
                    'status' => 'pending',
                    'assigned_by' => auth()->id(),
                    
                ]);
                
                $this->addActionTrail(null, $taskAssignment, 'task_assignments', 'add');
            }

            DB::commit();

            return ['status' => true, 'message' => 'Task created successfully'];

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Task Store Error', ['error' => $e->getMessage()]);

            return ['status' => false, 'message' => 'Something went wrong'];
        }
    }

    public function createPerformanceTask($request)
    {
        DB::beginTransaction();
        $tenantId = getTenantId();

        try {
            foreach ($request->tasks as $taskData) {

                $task = Task::create([
                    'title' => $taskData['title'],
                    'tenant_id' => $tenantId,
                    'description' => $taskData['description'] ?? null,
                    'work_date' => $request->start_date,
                    'start_date' => $request->start_date,
                    'due_date' => $request->end_date,
                    'approve_status' => 'pending',
                    'priority' => $taskData['priority'] ?? 'medium',
                    'assigned_by' => auth()->id(),
                    'category' => $taskData['category'] ?? null,
                    'estimated_hours' => $taskData['estimated_hours'] ?? null,
                    'recurring' => $taskData['recurring'] ?? 'no',
                    'tags' => $taskData['tags'] ?? null,
                    'success_criteria' => $taskData['success_criteria'] ?? null,
                   
                ]);
                
                $this->addActionTrail(null, $task, 'tasks', 'add');

                $taskAssignment = TaskAssignment::create([
                    'task_id' => $task->id,
                    'tenant_id' => $tenantId,
                    'employee_id' => $request->employee_id,
                    'work_date' => $request->start_date,
                    'status' => 'pending',
                    'assigned_by' => auth()->id(),
                    'department_id' => $request->department_id,
             
                ]);
                
                $this->addActionTrail(null, $taskAssignment, 'task_assignments', 'pending');
            }

            DB::commit();

            return ['status' => true, 'message' => 'Performance Task created successfully'];

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Performance Task Store Error', ['error' => $e->getMessage()]);

            return ['status' => false, 'message' => 'Something went wrong'];
        }
    }

    public function updateTask($id, $request)
    {
        try {
            $task = Task::findOrFail($id);
            $oldData = $task->toArray();

            $task->update([
                'title' => $request->title,
                'description' => $request->description,
            ]);

            $this->addActionTrail($oldData, $task, 'tasks', 'edit');

            return ['status' => true, 'message' => 'Task updated successfully'];

        } catch (\Exception $e) {
            Log::error('Task Update Error', ['error' => $e->getMessage()]);

            return ['status' => false];
        }
    }

    public function updateAssignment($id, $request)
    {
        try {
            $tenantId = getTenantId();
            $assignment = TaskAssignment::findOrFail($id);
            $oldData = $assignment->toArray();

            // $assignment->update([
            //     'status' => $request->status,
            // ]);

        $user = auth()->user();
        $currentEmployee = Employee::where('phone', $user->mobile)
            ->where('tenant_id', $tenantId)
            ->orWhere('email', $user->email)
            ->first();    
        $currentEmployeeId = $currentEmployee ? $currentEmployee->id : null;
        $updateData = [
            'status' => $request->status,
        ];

        switch ($request->status) {
            case 'in_progress':
                $updateData['inprogress_date'] = now();
                $updateData['inprogress_updated_by'] = $currentEmployeeId;
                break;

            case 'completed':
                $updateData['completed_date'] = now();
                $updateData['completed_updated_by'] = $currentEmployeeId;
                break;

            case 'cancelled':
                $updateData['cancelled_date'] = now();
                $updateData['cancelled_updated_by'] = $currentEmployeeId;
                break;
        }

        $assignment->update($updateData);
            
            $this->addActionTrail($oldData, $assignment, 'task_assignments', $request->status);

            return ['status' => true, 'message' => 'Assignment updated'];

        } catch (\Exception $e) {
            Log::error('Assignment Update Error', ['error' => $e->getMessage()]);

            return ['status' => false];
        }
    }

    public function reassignTask($id, $request)
    {
        DB::beginTransaction();
         $tenantId = getTenantId();
        try {
            $old = TaskAssignment::findOrFail($id);
            $oldData = $old->toArray();

            $old->update(['status' => 'reassigned']);

            $this->addActionTrail($oldData, $old, 'task_assignments', 'reassigned');

            $oldTask = Task::findOrFail($old->task_id);
            
            $oldTaskData = $oldTask->toArray();

            $oldTask->update([
                'approve_status' => 'pending',
                'work_date' => $request->start_date,
                'due_date' => $request->end_date
            ]);
            
            $this->addActionTrail($oldTaskData, $oldTask, 'tasks', 'pending');

            $employee = Employee::find($request->assigned_to);

            $new = TaskAssignment::create([
                'task_id' => $old->task_id,
                'tenant_id' => $tenantId,
                'employee_id' => $request->assigned_to,
                'assigned_by' => auth()->id(),
                'work_date' => $request->start_date, 
                'status' => 'pending',
                'reassigned_from' => $old->id,
                'department_id' => $request->department_id ?: ($employee->department_id ?: ($old->department_id ?: null)),
            ]);

            DB::commit();
            
            $this->addActionTrail(null, $new, 'task_assignments', 'add');

            return ['status' => true, 'data' => $new];

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Reassign Error', ['error' => $e->getMessage()]);

            return ['status' => false];
        }
    }

    public function deleteTask($taskId)
    {
        $task = Task::findOrFail($taskId);
        
        $oldData = $task->toArray();
        
        $task->delete();
        
        $this->addActionTrail($oldData, null, 'tasks', 'delete');

    }

    public function approveTask($id, $approveStatus)
    {
        try {
            $task = Task::findOrFail($id);
            $oldData = $task->toArray();

            $task->update([
                'approve_status' => $approveStatus
            ]);
            $this->addActionTrail($oldData, $task, 'tasks', $approveStatus);

            return ['status' => true, 'message' => 'Task ' . $approveStatus];
        } catch (\Exception $e) {
            Log::error('Task Approval Error', ['error' => $e->getMessage()]);
            return ['status' => false];
        }
    }

     public function addActionTrail($oldData, $table, $tableName='leaves', $action='edit')
    { 
        if (!$table) {
            return;
        }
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

    /*************************************** END ***************************************/ 

}