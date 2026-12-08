<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Employee;
use Illuminate\Http\Request;
use App\Helpers\PermissionHelper;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpKernel\Exception\HttpException;
use App\Repositories\Admin\ActionTrailRepositoryInterface;
use Illuminate\Validation\Rule;

class DepartmentController extends Controller
{

    protected ActionTrailRepositoryInterface $actionTrailRepository;
    public function __construct(
    ActionTrailRepositoryInterface $actionTrailRepository
    ){
        $this->actionTrailRepository = $actionTrailRepository;
    }
  
    public function index(Request $request)
    {
        if (!PermissionHelper::checkPermission('departments', 'view')) {
            abort(403, 'Unauthorized access to departments.');
        }

        $user = auth()->user();
        $tenantId = getTenantId();

        $employee = Employee::where('phone', $user->mobile)->where('tenant_id', $tenantId)->first();
        

        // if (!$employee && !$user->isSuperAdmin()) {
        if (!$employee && !$user->isSuperAdmin() && !$user->isAdmin()) {
            abort(403, 'Employee not found.');
        }

       //$department = Department::withCount('activeEmployees')->find(1);

        //dd($department->active_employees_count);

        $query = Department::withCount('activeEmployees')->where('tenant_id', $tenantId)->ordered();
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                ->orWhere('code', 'like', "%{$search}%")
                ->orWhere('head_name', 'like', "%{$search}%");
            });
        }
        if ($request->filled('status')) {
            $query->where('is_active', $request->status);
        }
        $query->where('tenant_id', $tenantId);

        // SUPER ADMIN → ALL
        if (!$user->isSuperAdmin() && $user->role_id!=1) {
            $manageableEmployeeIds = PermissionHelper::getManageableEmployeeIds();
            $allowedEmployeeIds = array_merge(
                [$employee->id],
                $manageableEmployeeIds
            );

            $allowedDepartmentNames = Employee::whereIn('id', $allowedEmployeeIds)->where('tenant_id', $tenantId)
                ->pluck('department')
                ->filter()
                ->unique()
                ->toArray();

           $query->whereIn('name', $allowedDepartmentNames);
        }

         $departments = $query->paginate(10)->withQueryString();

       // print_r($allowedEmployeeIds);die;

        $modulePermission = PermissionHelper::getModule('departments');
        
 
        return view('admin.departments.index', compact(
            'departments',
            'modulePermission'
        ));
    }

    public function create()
    { 
        if (!PermissionHelper::checkPermission('departments', 'add')) {
            abort(403, 'Unauthorized access to departments.');
        }
        return view('admin.departments.create');
    }

    public function store(Request $request)
    {
        try {

            if (!PermissionHelper::checkPermission('departments', 'add')) {
                abort(403, 'Unauthorized access to departments.');
            }

            $tenantId = getTenantId();

            $validated = $request->validate([
                'name' => [
                    'required',
                    'string',
                    'max:255',
                    Rule::unique('departments', 'name')
                        ->where(fn ($q) => $q->where('tenant_id', $tenantId)),
                ],
                'code' => [
                    'nullable',
                    'string',
                    'max:50',
                    Rule::unique('departments', 'code')
                        ->where(fn ($q) => $q->where('tenant_id', $tenantId)),
                ],
                'head_name' => 'nullable|string|max:200',
                'description' => 'nullable|string',
                'is_active' => 'nullable|boolean',
            ]);

            $validated['tenant_id'] = $tenantId;
            $validated['is_active'] = $request->has('is_active') ? 1 : 0;

            $department = Department::create($validated);

            $this->actionTrailRepository->storeActionTrail([
                'tenant_id'    => $tenantId,
                'table_name'   => 'departments',
                'reference_id' => $department->id,
                'action'       => 'add',
                'details'      => $department->toArray(),
            ]);

            $routePrefix = request()->routeIs('staff.*') ? 'staff' : 'admin';

            return redirect()
                ->route($routePrefix . '.departments.index')
                ->with('success', 'Department created successfully.');

        } catch (\Symfony\Component\HttpKernel\Exception\HttpException $e) {

            throw $e;

        } catch (\Exception $e) {

            Log::error('Department Create Failed', [
                'tenant_id'    => $tenantId ?? null,
                'user_id'      => auth()->id(),
                'request_data' => $request->except(['_token']),
                'message'      => $e->getMessage(),
                'file'         => $e->getFile(),
                'line'         => $e->getLine(),
                'trace'        => $e->getTraceAsString(),
            ]);

            return back()
                ->withInput()
                ->with('error', 'Failed to create department. Please try again.');
        }
    }

    public function edit(Department $department)
    {
        if (!PermissionHelper::checkPermission('departments', 'edit')) {
            abort(403, 'Unauthorized access.');
        }

        $user = auth()->user();
        $tenantId = getTenantId();

        // if (!$user->isSuperAdmin()) {
            if (!$user->isSuperAdmin() && !$user->isAdmin()) {

            $employee = Employee::where('phone', $user->mobile)->where('tenant_id', $tenantId)->first();

            if (!$employee) {
                abort(403, 'Employee not found.');
            }

            $manageableEmployeeIds = PermissionHelper::getManageableEmployeeIds();

            $allowedEmployeeIds = array_merge(
                [$employee->id],
                $manageableEmployeeIds
            );

            $allowedDepartments = Employee::whereIn('id', $allowedEmployeeIds)
                ->where('tenant_id', $tenantId)
                ->pluck('department')
                ->filter()
                ->unique()
                ->toArray();

            if (!in_array($department->name, $allowedDepartments)) {
                abort(403, 'You can only manage your own/team departments.');
            }
        }

       $employees = Employee::where('tenant_id', $tenantId)
        ->where('status', '!=', 'exited')
        ->orderBy('full_name')
        ->get();


        return view('admin.departments.edit', compact('department','employees'));
    }

    public function update(Request $request, Department $department)
    {
        try {

            if (!PermissionHelper::checkPermission('departments', 'edit')) {
                abort(403, 'Unauthorized access.');
            }

            $user = auth()->user();
            $tenantId = getTenantId();

            if (!$user->isSuperAdmin()) {

                $employee = Employee::where('phone', $user->mobile)->where('tenant_id', $tenantId)->first();

                if (!$employee) {
                    abort(403, 'Employee not found.');
                }

                $manageableEmployeeIds = PermissionHelper::getManageableEmployeeIds();

                $allowedEmployeeIds = array_merge(
                    [$employee->id],
                    $manageableEmployeeIds
                );

                $allowedDepartments = Employee::whereIn('id', $allowedEmployeeIds)
                    ->where('tenant_id', $tenantId)
                    ->pluck('department')
                    ->filter()
                    ->unique()
                    ->toArray();

                if (!in_array($department->name, $allowedDepartments)) {
                    abort(403, 'You can only manage your own/team departments.');
                }
            }

            $validated = $request->validate([
                'name' => 'required|string|max:200|unique:departments,name,' . $department->id,
                'code' => 'nullable|string|max:50|unique:departments,code,' . $department->id,
                'head_name' => 'nullable|string|max:200',
                'description' => 'nullable|string',
                'is_active' => 'nullable|boolean',
            ]);

            $validated['is_active'] = $request->has('is_active') ? 1 : 0;

            $oldData = $department->toArray();

            $department->update($validated);

            Employee::where('department_id', $department->id)
            ->update([
                'department' => $validated['name']
            ]);

            $this->actionTrailRepository->storeActionTrail([
                'table_name'   => 'departments',
                'reference_id' => $department->id,
                'action'       => 'edit',
                'old_details'  => $oldData,
                'details'      => $department->fresh()->toArray(),
            ]);

            $routePrefix = request()->routeIs('staff.*') ? 'staff' : 'admin';

            return redirect()
                ->route($routePrefix . '.departments.index')
                ->with('success', 'Department updated successfully.');

        } catch (HttpException $e) {

            throw $e;

        } catch (\Exception $e) {

            Log::error('Department Update Failed', [
                'department_id' => $department->id ?? null,
                'user_id'       => auth()->id(),
                'request_data'  => $request->except(['_token']),
                'message'       => $e->getMessage(),
                'file'          => $e->getFile(),
                'line'          => $e->getLine(),
                'trace'         => $e->getTraceAsString(),
            ]);

            return back()
                ->withInput()
                ->with('error', 'Failed to update department. Please try again.');
        }
    }
    
    
    public function destroy(Department $department)
    {
        try {
            if (!PermissionHelper::checkPermission('departments', 'delete')) {
                abort(403, 'Unauthorized access.');
            }

            $user = auth()->user();
            $tenantId = getTenantId();

            if (!$user->isSuperAdmin()) {

                $employee = Employee::where('phone', $user->mobile)->where('tenant_id', $tenantId)->first();

                if (!$employee) {
                    abort(403, 'Employee not found.');
                }

                $manageableEmployeeIds = PermissionHelper::getManageableEmployeeIds();

                $allowedEmployeeIds = array_merge(
                    [$employee->id],
                    $manageableEmployeeIds
                );

                $allowedDepartments = Employee::whereIn('id', $allowedEmployeeIds)
                    ->where('tenant_id', $tenantId)
                    ->pluck('department')
                    ->filter()
                    ->unique()
                    ->toArray();

                if (!in_array($department->name, $allowedDepartments)) {
                    abort(403, 'You can only manage your own/team departments.');
                }
            }

            $employeeCount = Employee::where('department', $department->name)->where('tenant_id', $tenantId)->count();

            if ($employeeCount > 0) {
                return back()->with(
                    'error',
                    "Cannot delete department. {$employeeCount} employee(s) assigned."
                );
            }

            $oldData = $department->toArray();

            $department->delete();

            $this->actionTrailRepository->storeActionTrail([
                'table_name'   => 'departments',
                'reference_id' => $department->id,
                'action'       => 'delete',
                'old_details'  => $oldData,
                'details'      => $oldData,
            ]);

            $routePrefix = request()->routeIs('staff.*') ? 'staff' : 'admin';

            return redirect()
                ->route($routePrefix . '.departments.index')
                ->with('success', 'Department deleted successfully.');

        } catch (\Exception $e) {

            Log::error('Department Delete Failed', [
                'department_id' => $department->id ?? null,
                'department_name' => $department->name ?? null,
                'user_id' => auth()->id(),
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);

            return back()->with(
                'error',
                'Failed to delete department. Please try again.'
            );
        }
    }

    public function syncCounts()
    {
        if (!PermissionHelper::checkPermission('departments', 'view')) {
            abort(403, 'Unauthorized access.');
        }
        $tenantId = getTenantId();
        $departments = Department::where('tenant_id', $tenantId)->get();

        foreach ($departments as $dept) {
            $count = Employee::where('department', $dept->name)->where('tenant_id', $tenantId)->count();
            $dept->update(['employee_count' => $count]);
        }
        return back()->with('success', 'Department employee counts synchronized.');
    }

    /************************* END *************************/ 
}
