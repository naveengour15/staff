<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Employee;
use Illuminate\Support\Facades\Log;
use App\Helpers\PermissionHelper;

use App\Repositories\Admin\TaskRepositoryInterface;

class EmployeeTaskAssignmentController extends Controller
{
    private $repo;
    public function __construct(TaskRepositoryInterface $repo)
    {
        $this->repo = $repo;
    }

    public function index(Request $request)
    {
         $tenantId = getTenantId();
        $tasks = $this->repo->getTasks($request);
        $employees = $this->repo->getEmployees();
        $date = $request->date ?? now()->format('Y-m-d');

        $user = auth()->user();
        $currentEmployee = Employee::where('phone', $user->mobile)
                        ->where('tenant_id', $tenantId)
                        ->orWhere('email', $user->email)
                        ->first();
        $currentEmployeeId = $currentEmployee ? $currentEmployee->id : null;

        // $modulePermission = \App\Models\ModuleRolePermission::where('employee_id', $user->id)
        //     ->where('module_name', 'tasks')
        //     ->first();
           $modulePermission = PermissionHelper::getModule('tasks');

        return view('admin.tasks.index', compact('tasks','employees', 'date', 'currentEmployeeId', 'modulePermission'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date',
            'tasks' => 'required|array',
            'tasks.*.title' => 'required|string|max:255',
        ]);

        $result = $this->repo->createTasks($request);

        return response()->json($result, $result['status'] ? 200 : 500);
    }
   
    public function update(Request $request, $id)
    {
        if (!PermissionHelper::checkPermission('tasks', 'edit')) {
            abort(403, 'Unauthorized access to task.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
        ]);

        $result = $this->repo->updateTask($id, $request);

        return response()->json($result, $result['status'] ? 200 : 500);
    }

    public function updateAssignment(Request $request, $id)
    {
        Log::info("Updating assignment $id with status: " . $request->status);
        $request->validate([
            'status' => 'required|in:pending,in_progress,completed,on_hold,reassigned,cancelled',
        ]);

        $result = $this->repo->updateAssignment($id, $request);

        return response()->json($result, $result['status'] ? 200 : 500);
    }

    public function reassign(Request $request, $id)
    {
        if (!PermissionHelper::checkPermission('tasks', 'edit')) {
            abort(403, 'Unauthorized access to task.');
        }

        $request->validate([
            'assigned_to' => 'required|exists:employees,id',
            'start_date' => 'required|date',
        ]);

        $result = $this->repo->reassignTask($id, $request);

        return response()->json($result, $result['status'] ? 200 : 500);
    }

    public function destroy($taskId)
    {
        if (!PermissionHelper::checkPermission('tasks', 'delete')) {
            abort(403, 'Unauthorized access to task.');
        }

        $this->repo->deleteTask($taskId);

        return back()->with('success', 'Task deleted successfully.');
    }

    public function approveTask(Request $request, $id)
    {
        if (!PermissionHelper::checkPermission('tasks', 'edit')) {
            abort(403, 'Unauthorized access to task.');
        }

        $request->validate([
            'approve_status' => 'required|in:approved,rejected,pending',
        ]);

        $result = $this->repo->approveTask($id, $request->approve_status);

        return response()->json($result, $result['status'] ? 200 : 500);
    }


    /************************ END OF CLASS ************************/ 
}