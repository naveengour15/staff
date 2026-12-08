<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Kra;
use Illuminate\Http\Request;
use App\Helpers\PermissionHelper;
use App\Repositories\Admin\ActionTrailRepositoryInterface;
use Illuminate\Validation\Rule;

class PerformanceController extends Controller
{

        protected ActionTrailRepositoryInterface $actionTrailRepository;

        public function __construct(
            ActionTrailRepositoryInterface $actionTrailRepository
        ){
            $this->actionTrailRepository = $actionTrailRepository;
        }
    

    public function index()
    {
        
          if (!PermissionHelper::checkPermission('performance', 'view')) {
            abort(403, 'Unauthorized access.');
            }

           $tenantId = getTenantId();
           $allowedEmployeeIds = PermissionHelper::getAllowedEmployeeIds();

           $employees = Employee::where('status', 'active')
                        ->whereIn('id',  $allowedEmployeeIds)
                        ->where('tenant_id', $tenantId)
                        ->with('kras')
                        ->latest()
                        ->paginate(20);

              //$user = auth()->user();
            // $modulePermission = \App\Models\ModuleRolePermission::where('employee_id', $user->id)
            // ->where('module_name', 'performance')
            // ->first();
            $modulePermission = PermissionHelper::getModule('performance');


        return view('admin.performance.index', compact('employees','modulePermission'));
    }

    public function storeKra(Request $request)
    {
        if (!PermissionHelper::checkPermission('performance', 'add')) {
             abort(403, 'Unauthorized access.');
        }

        $tenantId = getTenantId();
        $validated = $request->validate([
            'employee_id' => [
            'required',
                Rule::exists('employees', 'id')->where(function ($query) use ($tenantId) {
                    $query->where('tenant_id', $tenantId);
                }),
            ],
            'month' => 'required|integer|between:1,12',
            'year' => 'required|integer',
            'target_description' => 'required|string',
            'target_value' => 'required|numeric',
        ]);

            // ✅ IMPORTANT: manage permission check
        $manageableIds = PermissionHelper::getManageableEmployeeIds();

        if (!in_array($validated['employee_id'], $manageableIds)) {
            abort(403, 'You are not allowed to assign KRA to this employee.');
        }

        $kra =Kra::create(array_merge($validated, [
            'entered_by' => auth()->id(),
            'tenant_id' => $tenantId,
        ]));

        $this->actionTrailRepository->storeActionTrail([
            'tenant_id' => $tenantId,
            'table_name'   => 'kras',
            'reference_id' => $kra->id,
            'action'       => 'add',
            'details'      => $kra->toArray(),
        ]);

        return back()->with('success', 'KRA created successfully.');
    }

    public function updateKra(Request $request, Kra $kra)
    {
   
         if (!PermissionHelper::checkPermission('performance', 'edit')) {
            abort(403, 'Unauthorized access.');
            }

            $manageableIds = PermissionHelper::getManageableEmployeeIds();

           if (!in_array($kra->employee_id, $manageableIds)) {
                    abort(403, 'You are not allowed to update this KRA.');
        }

        $validated = $request->validate([
            'achieved_value' => 'nullable|numeric',
            'score_percent' => 'nullable|numeric',
            'manager_note' => 'nullable|string',
        ]);

        $oldData = $kra->toArray();

        $kra->update($validated);
        $tenantId = getTenantId();

        $this->actionTrailRepository->storeActionTrail([
            'table_name'   => 'kras',
            'reference_id' => $kra->id,
            'tenant_id'    => $tenantId,
            'action'       => 'edit',
            'old_details'  => $oldData,
            'details'      => $kra->toArray(),
        ]);
        return back()->with('success', 'KRA updated successfully.');
    }

    public function probation()
    {
   
        if (!PermissionHelper::checkPermission('performance', 'view')) {
            abort(403, 'Unauthorized access.');
            }
        
        $tenantId = getTenantId();
        $allowedEmployeeIds = PermissionHelper::getAllowedEmployeeIds();

        $employees = Employee::where('status', 'probation')
            ->whereIn('id', $allowedEmployeeIds)
            ->where('tenant_id', $tenantId)
            ->latest()
            ->paginate(20);

        return view('admin.performance.probation', compact('employees'));
    }

    public function reviewProbation(Request $request, Employee $employee)
    {
       if (!PermissionHelper::checkPermission('performance', 'edit')) {
            abort(403, 'Unauthorized access.');
       }

        /*$manageableIds = PermissionHelper::getManageableEmployeeIds();

        if (!in_array($employee->id, $manageableIds)) {
            abort(403, 'You are not allowed to update this employee.');
        }*/

            // SUPER ADMIN BYPASS
            /*if (auth()->user()->role_id != 1) {

                $manageableIds = PermissionHelper::getManageableEmployeeIds();

                if (!in_array($employee->id, $manageableIds)) {
                    abort(403, 'You are not allowed to update this employee.');
                }
             
            }*/
   
        $validated = $request->validate([
            'status' => 'required|in:active,exited',
            'confirmed_at' => 'nullable|date',
        ]);

        $oldData = $employee->toArray();
        $employee->update($validated);
        $this->actionTrailRepository->storeActionTrail([
            'table_name'   => 'employees',
            'reference_id' => $employee->id,
            'action'       => 'probation_review',
            'old_details'  => $oldData,
            'details'      => $employee->toArray(),
        ]);
        return back()->with('success', 'Employee probation reviewed successfully.');
    }
}
