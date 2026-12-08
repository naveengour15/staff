<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PjpMonth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\PjpActionTrail;
use App\Models\Department;
use App\Models\Employee;
use Illuminate\Support\Facades\Auth;
use App\Helpers\PermissionHelper;
use App\Repositories\Admin\ActionTrailRepositoryInterface;


class PjpController extends Controller
{
    /**
     * Display a listing of all PJPs for admin.
     */
    protected $actionTrailRepository;

    public function __construct( ActionTrailRepositoryInterface $actionTrailRepository)
    {
    $this->actionTrailRepository = $actionTrailRepository;
    }

    public function index(Request $request)
    {
        if (!PermissionHelper::checkPermission('pjp', 'view')) {
            abort(403, 'Unauthorized access to PJP.');
        }
        
        try {
            $tenantId = getTenantId();
            $query = PjpMonth::with(['employee', 'details', 'trails'])->where('tenant_id',$tenantId)->orderBy('created_at', 'desc');
        
            if (!auth()->user()->isSuperAdmin()) {
                $allowedEmployeeIds = PermissionHelper::getAllowedEmployeeIds();

               if (!empty($allowedEmployeeIds)) {
                 $query->whereIn('employees_id', $allowedEmployeeIds);
                }
            }

            if ($request->filled('month')) {
                $query->where('month', $request->month);
            }

            if ($request->filled('search')) {
                $search = $request->search;
                $query->whereHas('employee', function ($q) use ($search) {
                    $q->where('full_name', 'like', "%{$search}%")
                      ->orWhere('employee_code', 'like', "%{$search}%");
                });
            }

            $months = $query->paginate(20)->appends($request->all());

            $modulePermission = PermissionHelper::getModule('pjp');

            return view('admin.pjp.index', compact('months','modulePermission'));
        } catch (\Exception $e) {
            Log::error('Admin PJP Index Failed', [
                'message' => $e->getMessage(),
            ]);

            return back()->with('error', 'Something went wrong');
        }
    }

    /**
     * Update PJP status
     */
    public function updateStatus(Request $request, $id)
    {
        
        if (!PermissionHelper::checkPermission('pjp', 'edit')) {
            abort(403, 'Unauthorized access to update PJP.');
        }

        try {
            $validated = $request->validate([
                'status' => 'required|in:approve,reject,pending',
                'reject_reason' => 'nullable|string',
            ]);

            $tenantId = getTenantId();
            //$month = PjpMonth::findOrFail($id);
            $month = PjpMonth::where('tenant_id', $tenantId)->where('id', $id)->firstOrFail();

            $user = auth()->user();
             

            // =========================
            // ROLE BASED ACCESS CHECK
            // =========================
          if (!$user->isSuperAdmin()) {

            $employee = Employee::where('phone', $user->mobile)->where('tenant_id', $tenantId)->first();
             
            if (!$employee) {
                abort(403, 'Employee not found.');
            }

            $manageableEmployeeIds = PermissionHelper::getManageableEmployeeIds();
        
            if (empty($manageableEmployeeIds) || !in_array($month->employees_id, $manageableEmployeeIds)) {
                    abort(403, 'You are not allowed to update this PJP.');
            }
          
        }

          
            //  OLD DATA STORE
            $oldData = $month->toArray();
            $month->status = $validated['status'];
            if ($validated['status'] == 'reject') {
                $month->reject_reason = $validated['reject_reason'];
            } else {
                $month->reject_reason = null;
            }
            $month->save();

                 //  NEW DATA
            $newData = $month->fresh()->toArray();

            //  TRAIL INSERT
            $PjpActionTrail=PjpActionTrail::create([
                'tenant_id' => $month->tenant_id,
                'pjp_month_id' => $month->id,
                'table_name' => 'pjp_month',
                'action' => $validated['status'], // approve/reject/pending

                'updated_by' => Auth::id(),
                'updated_by_name' => Auth::user()->name ?? null,
                'updated_by_role_id' => Auth::user()->role_id ?? null,

                'old_details' => $oldData,
                'details' => $newData,
            ]);


            $this->actionTrailRepository->storeActionTrail([
                'table_name'   => 'pjp_action_trails',
                'reference_id' => $PjpActionTrail->id,
                'action'       => 'add',
                'old_details'  => $oldData,
                'details'      => $newData,
            ]);


            return redirect()->route('admin.pjp.index')->with('success', 'PJP status updated successfully');
        } catch (\Exception $e) {
            Log::error('Admin PJP Status Update Failed', [
                'pjp_month_id' => $id,
                'message' => $e->getMessage(),
            ]);

            return back()->with('error', 'Something went wrong');
        }
    }

    public function history($id)
    {
        if (!PermissionHelper::checkPermission('pjp', 'view')) {
            abort(403, 'Unauthorized access to update PJP.');
        }

        try {
            $tenantId = getTenantId();
            $history = PjpActionTrail::where('pjp_month_id', $id)
                        ->where('tenant_id', $tenantId)
                        ->orderBy('created_at', 'desc')
                        ->get();

            return response()->json([
                'status' => true,
                'message' => 'History fetched successfully',
                'data' => $history
            ]);

        } catch (\Exception $e) {

            Log::error('PJP History Fetch Failed', [
                'pjp_month_id' => $id,
                'message' => $e->getMessage(),
            ]);

            return response()->json([
                'status' => false,
                'message' => 'Something went wrong while fetching history',
                'error' => $e->getMessage()
            ], 500);
        }
    }


}
