<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Compliance;
use Illuminate\Http\Request;
use App\Helpers\PermissionHelper;
use App\Repositories\Admin\ActionTrailRepositoryInterface;

class ComplianceController extends Controller
{

   protected ActionTrailRepositoryInterface $actionTrailRepository;
    public function __construct(
    ActionTrailRepositoryInterface $actionTrailRepository
    ){
        $this->actionTrailRepository = $actionTrailRepository;
    }
    public function index(Request $request)
    {
           if (!PermissionHelper::checkPermission('compliance', 'view')) {
                abort(403, 'Unauthorized access to compliance.');
            }

            $tenantId = getTenantId();

             $allowedEmployeeIds = PermissionHelper::getAllowedEmployeeIds();

        $query = Compliance::where('tenant_id', $tenantId)->with('employee')->whereIn('employee_id', $allowedEmployeeIds);


        // Filter by employee if selected
        if ($request->filled('employee_id')) {

           // Security check
            if (!in_array($request->employee_id, $allowedEmployeeIds)) {
                abort(403, 'Unauthorized employee.');
            }

            $query->where('employee_id', $request->employee_id);
        }

        // Filter by department if selected
        if ($request->filled('department')) {
            $query->whereHas('employee', function ($q) use ($request) {
                $q->where('department', $request->department);
            });
        }

        // Filter by risk level if selected
        if ($request->filled('risk_level')) {
            $query->where('risk_level', $request->risk_level);
        }

        // Filter by employment status if selected
        if ($request->filled('status')) {
            $query->whereHas('employee', function ($q) use ($request) {
                $q->where('status', $request->status);
            });
        }

        $compliances = $query->latest()->paginate(20);
        
        // Get all departments for filter dropdown
        $departments = Employee::where('tenant_id', $tenantId)->whereIn('id', $allowedEmployeeIds)->distinct()->pluck('department')->filter()->sort()->values();
        
        // Get all employees for selection dropdown
        $allEmployees = Employee::where('tenant_id', $tenantId)->whereIn('id', $allowedEmployeeIds)->orderBy('employee_code')->get();
        
        // Get all compliance data for JavaScript (without pagination)
        $allComplianceData = Compliance::where('tenant_id', $tenantId)->with('employee')->whereIn('employee_id', $allowedEmployeeIds)->get()->keyBy('employee_id');
           
        $manageableEmployeeIds = PermissionHelper::getManageableEmployeeIds();

        $modulePermission = PermissionHelper::getModule('compliance');

        return view('admin.compliance.index', compact('compliances', 'departments', 'allEmployees', 'allComplianceData','modulePermission', 'manageableEmployeeIds'));
    }

    public function massReminder()
    {
         if (!PermissionHelper::checkPermission('compliance', 'add')) {
        abort(403, 'Unauthorized action.');
        }
        $tenantId = getTenantId();
        // $employees = Employee::where('tenant_id', $tenantId)->whereHas('compliance', function ($q) {
        //     $q->where('risk_level', 'high');
        // })->get();

        $employees = Employee::where('tenant_id', $tenantId)
                ->where('status', '!=', 'exited')
                ->whereHas('compliance', function ($q) {
                    $q->where(function ($query) {
                        $query->where('nda_signed', 0)
                            ->orWhere('tnc_signed', 0)
                            ->orWhere('rule_book_signed', 0)
                            ->orWhere('travel_policy_signed', 0);
                    });
                })
                ->get();

        $sent = 0;
        $failed = 0;

        foreach ($employees as $employee) {
            try {
                \Mail::to($employee->email)->send(
                    new \App\Mail\ComplianceReminder($employee, $employee->compliance)
                );
                $sent++;
            } catch (\Exception $e) {
                $failed++;
                \Log::error("Compliance reminder failed for {$employee->email}: " . $e->getMessage());
            }
        }

        $msg = "Reminder sent to {$sent} employees.";
        if ($failed > 0) {
            $msg .= " {$failed} failed (check logs).";
        }

        return back()->with('success', $msg);
    }

    public function update(Request $request, Employee $employee)
    {
         if (!PermissionHelper::checkPermission('compliance', 'edit')) {
        abort(403, 'Unauthorized action.');
       }

          $manageableEmployeeIds = PermissionHelper::getManageableEmployeeIds();

            if (!in_array($employee->id, $manageableEmployeeIds)) {
                abort(403, 'You can only manage your team data.');
            }

        $compliance = $employee->compliance ?? new Compliance(['employee_id' => $employee->id]);


        $oldData = $compliance->exists
            ? $compliance->toArray()
            : [];

        // Validate only the fields we allow to update
        $validated = $request->validate([
            'nda_signed' => 'nullable|boolean',
            'tnc_signed' => 'nullable|boolean',
            'rule_book_signed' => 'nullable|boolean',
            'travel_policy_signed' => 'nullable|boolean',
            'posh_completed' => 'nullable|boolean',
            'police_verification' => 'nullable|boolean',
            'bg_check_status' => 'nullable|string|in:pending,in_progress,clear,adverse',
        ]);

        // Convert checkbox values to proper booleans (unchecked checkboxes don't send values)
        $validated['nda_signed'] = $request->has('nda_signed');
        $validated['tnc_signed'] = $request->has('tnc_signed');
        $validated['rule_book_signed'] = $request->has('rule_book_signed');
        $validated['travel_policy_signed'] = $request->has('travel_policy_signed');
        $validated['posh_completed'] = $request->has('posh_completed');
        $validated['police_verification'] = $request->has('police_verification');

        // DON'T manually set risk_level - it's auto-calculated by the model
        // Remove risk_level from validated data if present
        unset($validated['risk_level']);

        $compliance->fill($validated)->save();

        $this->actionTrailRepository->storeActionTrail([
            'table_name'   => 'compliances',
            'reference_id' => $compliance->id,
            'action'       => $oldData ? 'edit' : 'add',
            'old_details'  => $oldData,
            'details'      => $compliance->fresh()->toArray(),
        ]);

        return back()->with('success', 'Compliance updated successfully.');
    }

    public function bulkUpdate(Request $request)
    {
         if (!PermissionHelper::checkPermission('compliance', 'edit')) {
        abort(403, 'Unauthorized action.');
     }
        $tenantId = getTenantId();
        $validated = $request->validate([
            'employee_ids' => 'required|array|min:1',
            'employee_ids.*' => 'exists:employees,id',
            'action' => 'required|in:check,uncheck',
            'field' => 'required|in:nda_signed,tnc_signed,rule_book_signed,travel_policy_signed,posh_completed,police_verification',
        ]);

        $employeeIds = $validated['employee_ids'];
        $field = $validated['field'];
        $value = $validated['action'] === 'check' ? 1 : 0;

        // Update or create compliance records for selected employees
        foreach ($employeeIds as $employeeId) {
            $compliance = Compliance::where('tenant_id', $tenantId)->firstOrCreate(['employee_id' => $employeeId]);
            $compliance->$field = $value;
            $compliance->save();
        }

        return back()->with('success', "Bulk update successful for " . count($employeeIds) . " employees.");
    }

    public function auditTrail()
    {
         if (!PermissionHelper::checkPermission('compliance', 'view')) {
        abort(403, 'Unauthorized access.');
     }  
        $tenantId = getTenantId();
    

        $logs = \App\Models\AuditLog::where('tenant_id', $tenantId)->orderBy('id', 'desc')->paginate(50);
        //     echo "<pre>";
        // print_r($logs);
        // die;
        return view('admin.compliance.audit', compact('logs'));
    }
}
