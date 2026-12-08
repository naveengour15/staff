<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\Document;
use App\Models\Compliance;
use App\Repositories\Admin\ActionTrailRepositoryInterface;

use App\Helpers\PermissionHelper;

class DocumentTrackerController extends Controller
{
    protected ActionTrailRepositoryInterface $actionTrailRepository;
    public function __construct(
    ActionTrailRepositoryInterface $actionTrailRepository
    ){
        $this->actionTrailRepository = $actionTrailRepository;
    }
    
    public function index(Request $request)
    { 
           if (!PermissionHelper::checkPermission('document-tracker', 'view')) {
            abort(403, 'Unauthorized access to document-tracker.');
            }
            $tenantId = getTenantId();
        // $query = Employee::query();
           $query = Employee::with(['compliance']); 

           $query ->where('tenant_id', $tenantId);
      
        if (!auth()->user()->isSuperAdmin()) {

            $allowedEmployeeIds = PermissionHelper::getAllowedEmployeeIds();

            $query->whereIn('id', $allowedEmployeeIds);
        }

        //  Search by name OR employee code
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function($q) use ($search) {
                $q->where('full_name', 'like', "%$search%")
                ->orWhere('employee_code', 'like', "%$search%");
            });
        }

        //  Department filter
        if ($request->filled('department')) {
            $depts = array_filter((array) $request->department);
            if (!empty($depts)) {
                $query->whereIn('department', $depts);
            }
        }

        // Employee status filter
        if ($request->filled('emp_status')) {
            $empStatuses = array_filter((array) $request->emp_status);
            if (!empty($empStatuses)) {
                $query->whereIn('status', $empStatuses);
            }
        }else{
             $query->whereIn('status', ['upcoming', 'active', 'probation', 'notice_period']);
        }

         

        if ($request->filled('status')) {
          $status = $request->status;

            $query->whereHas('documents', function ($q) use ($request) {
                $q->where('status', $request->status);
            });
        }


        // $employees = $query->select('id','full_name','employee_code','is_fresher','department')
        //     ->withCount(['documents as verified_docs_count' => function ($q) {
        //         $q->where('status', 'verified');
        //     }])
        //     ->orderBy('verified_docs_count', 'asc')
        //     ->orderBy('id', 'desc')
        //     ->paginate(10);

            $employees = $query
            ->select('id','full_name','employee_code','is_fresher','department','status')
            ->withCount([
                'documents as total_docs_count',
                'documents as uploaded_docs_count' => function ($q) {
                    $q->whereIn('status', ['uploaded', 'verified']);
                },
                'documents as verified_docs_count' => function ($q) {
                    $q->where('status', 'verified');
                }
            ])
            ->orderByRaw("
                CASE 
                    WHEN uploaded_docs_count = 0 THEN 0
                    WHEN uploaded_docs_count < total_docs_count THEN 1
                    ELSE 2
                END
            ")
            ->orderBy('verified_docs_count', 'asc')
            ->orderBy('id', 'desc')
            ->paginate(10);


        // Documents
        $documents = Document::select('employee_id','type','status')
            ->get()
            ->groupBy('employee_id');

        // Departments for dropdown
        // $departments = Employee::distinct()->pluck('department')->filter();
        $departments = Employee::where('tenant_id', $tenantId)->whereNotNull('department')->distinct()->pluck('department');
        $allComplianceData = Compliance::with('employee')->where('tenant_id', $tenantId)->get()->keyBy('employee_id');
        $modulePermission = PermissionHelper::getModule('document-tracker');

        return view('admin.document.index', compact('employees','documents','departments','allComplianceData','modulePermission'));
    }

     public function update(Request $request, Employee $employee)
    {
         if (!PermissionHelper::checkPermission('document-tracker', 'edit')) {
            abort(403, 'Unauthorized access to document-tracker.');
            }

              if (!auth()->user()->isSuperAdmin()) {

            $manageableEmployeeIds = PermissionHelper::getManageableEmployeeIds();

            if (!in_array($employee->id, $manageableEmployeeIds)) {
                abort(403, 'You can only manage your team documents.');
            }
          }

        

        $compliance = $employee->compliance ?? new Compliance(['employee_id' => $employee->id]);

           $oldData = $compliance->exists ? $compliance->toArray() : null;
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
        // $validated['police_verification'] = $request->has('police_verification');

        // DON'T manually set risk_level - it's auto-calculated by the model
        // Remove risk_level from validated data if present
        unset($validated['risk_level']);

        $compliance->fill($validated)->save();

         $this->actionTrailRepository->storeActionTrail([
        'table_name'   => 'document_tracker',
        'reference_id' => $compliance->id,
        'action'       => $oldData ? 'edit' : 'add',
        'old_details'  => $oldData,
        'details'      => $compliance->fresh()->toArray(),
     ]);

        return back()->with('success', 'Compliance updated successfully.');
    }


}
