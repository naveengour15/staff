<?php

namespace App\Repositories\Employee;

use App\Models\Task;
use App\Models\TaskAssignment;
use App\Models\Employee;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;

class TaskRepositoryApi implements TaskRepositoryInterfaceApi
{
    public function createTask(array $taskData, int $assignedByUserId): array
    {
       
        DB::beginTransaction();
        try {
             $employee = Employee::find($assignedByUserId);
           
            if (!$employee) {
                return ['success' => false, 'error' => 'Employee not found', 'code' => 'EMPLOYEE_NOT_FOUND'];
            }
          
            $tenantId = $employee->tenant_id;

            // ✅ Fix 1: Handle tags safely (Array → JSON)
            $tags = $taskData['tags'] ?? null;
            if (is_array($tags)) {
                $tags = json_encode(array_filter($tags));
            } elseif (is_string($tags) && !empty($tags)) {
                // Already string, keep as is
            } else {
                $tags = null;
            }

            // ✅ Fix 2: Convert empty strings to null for nullable fields
            $category = !empty($taskData['category']) ? trim($taskData['category']) : null;
            $description = !empty($taskData['description']) ? trim($taskData['description']) : null;
            $successCriteria = !empty($taskData['success_criteria']) ? trim($taskData['success_criteria']) : null;

            // ✅ Create Task
            $task = Task::create([
                'title'            => trim($taskData['title']),
                'description'      => $description,
                'tenant_id'      => $tenantId,
                'work_date'        => $taskData['start_date'],
                'start_date'       => $taskData['start_date'],
                'due_date'         => $taskData['end_date'],
                'approve_status'   => 'pending',
                'priority'         => $taskData['priority'] ?? 'medium',
                'assigned_by'      => $employee->id, // ✅ Passed from Controller (Fixes auth()->id() null)
                'category'         => $category,
                'estimated_hours'  => $taskData['estimated_hours'] ?? null,
                'recurring'        => $taskData['recurring'] ?? 'no',
                'tags'             => $tags,
                'success_criteria' => $successCriteria,
            ]);

            // ✅ Create Assignment
            $assignment = TaskAssignment::create([
                'task_id'       => $task->id,
                 'tenant_id'      => $tenantId,
                'employee_id'   => $taskData['employee_id'],
                'work_date'     => $taskData['start_date'],
                'status'        => 'pending',
                'assigned_by'   => $employee->id,
                'department_id' => !empty($taskData['department_id']) ? $taskData['department_id'] : null,
            ]);

            DB::commit();

            return [
                'success' => true,
                'message' => 'Task created successfully',
                'task' => $task,
                'assignment' => $assignment
            ];

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('TaskRepository::createTask Error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return ['success' => false, 'message' => 'Database error: ' . $e->getMessage()];
        }
    }

   // ─────────────────────────────────────────
    // 🔹 Get Tasks (Manager sees own + subordinates, Employee sees only own)
    // ─────────────────────────────────────────
    public function getTasks(Request $request, int $employeeId): array
    {
        try {
            
            $employee = Employee::find($employeeId);
            if (!$employee) {
                return ['success' => false, 'error' => 'Employee not found', 'code' => 'EMPLOYEE_NOT_FOUND'];
            }
            $tenantId = $employee->tenant_id;
            $query = Task::where('tenant_id', $tenantId)->query()->with([
                'assignments' => fn($q) => $q->with([
                    'assignedTo' => fn($eq) => $eq->select('id', 'full_name', 'employee_code', 'phone')
                ]),
                'assignedBy' => fn($q) => $q->select('id', 'name', 'email')
            ]);

            // 🔹 Step 1: Find all employee IDs that this user can see tasks for
            $visibleEmployeeIds = [$employeeId]; // Always include self
            
            // 🔹 Step 2: Check if this employee is a manager (has subordinates)
            $subordinates = Employee::where('tenant_id', $tenantId)->where('reporting_manager_id', $employeeId)
                ->whereNotIn('status', ['exited', 'inactive'])
                ->pluck('id');
            
            if ($subordinates->isNotEmpty()) {
                // ✅ Manager: Can see own + subordinates' tasks
                $visibleEmployeeIds = array_merge($visibleEmployeeIds, $subordinates->toArray());
            }
            // ✅ Employee: Only sees own tasks (visibleEmployeeIds already has self)

            // 🔹 Step 3: Filter tasks by visible employee IDs via assignments
            $query->whereHas('assignments', function($q) use ($visibleEmployeeIds) {
                $q->whereIn('employee_id', $visibleEmployeeIds);
            });

            // 🔹 Step 4: Apply Filters
            if ($request->has('date') && !empty($request->date)) {
                $query->where('work_date', $request->date);
            }
            if ($request->has('priority') && !empty($request->priority)) {
                $query->where('priority', $request->priority);
            }
            if ($request->has('status') && !empty($request->status)) {
                $query->whereHas('assignments', function($q) use ($visibleEmployeeIds, $request) {
                    $q->whereIn('employee_id', $visibleEmployeeIds)
                    ->where('status', $request->status);
                });
            }
            if ($request->has('employee_id') && !empty($request->employee_id)) {
                // ✅ Allow manager to filter by specific subordinate
                $filterEmpId = (int) $request->employee_id;
                if (in_array($filterEmpId, $visibleEmployeeIds)) {
                    $query->whereHas('assignments', function($q) use ($filterEmpId) {
                        $q->where('employee_id', $filterEmpId);
                    });
                }
            }

            $tasks = $query->latest()->paginate(15);

            return ['success' => true, 'tasks' => $tasks, 'can_see_subordinates' => $subordinates->isNotEmpty()];

        } catch (\Exception $e) {
            Log::error('TaskRepository::getTasks Error', ['error' => $e->getMessage()]);
            return ['success' => false, 'message' => 'Failed to fetch tasks'];
        }
    }

    public function updateAssignmentStatus(int $taskId, int $authEmployee_id, string $status): array
    {
        try {
            $employee = Employee::find($authEmployee_id);
            if (!$employee) {
                return ['success' => false, 'error' => 'Employee not found', 'code' => 'EMPLOYEE_NOT_FOUND'];
            }
            $tenantId = $employee->tenant_id;

            $assignment = TaskAssignment::where('task_id', $taskId)->where('tenant_id', $tenantId)
                 ->orderBy('id', 'desc')
                ->first();

            if (!$assignment) {
                return ['success' => false, 'message' => 'Assignment not found or access denied'];
            }

            $updateData = [
                'status' => $status,
            ];

            if ($status === 'in_progress') {
                $updateData['inprogress_updated_by'] = $authEmployee_id; // ya auth user id
                $updateData['inprogress_date'] = now();
            }

            if ($status === 'completed') {
                $updateData['completed_updated_by'] = $authEmployee_id; // ya auth user id
                $updateData['completed_date'] = now();
            }
            $assignment->update($updateData);

            // $assignment->update(['status' => $status]);

            return ['success' => true, 'message' => 'Status updated successfully', 'assignment' => $assignment];

        } catch (\Exception $e) {
            Log::error('TaskRepository::updateStatus Error', ['error' => $e->getMessage()]);
            return ['success' => false, 'message' => 'Failed to update status'];
        }
    }
}