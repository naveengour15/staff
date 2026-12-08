<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\PermissionHelper;
use App\Http\Controllers\Controller;
use App\Models\Dispute;
use App\Models\Employee;
use App\Repositories\Admin\ActionTrailRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class DisputeController extends Controller
{
    protected ActionTrailRepositoryInterface $actionTrailRepository;

    public function __construct(
        ActionTrailRepositoryInterface $actionTrailRepository
    ) {
        $this->actionTrailRepository = $actionTrailRepository;
    }

    public function index(Request $request)
    {
        if (! PermissionHelper::checkPermission('disputes', 'view')) {
            abort(403, 'Unauthorized access to disputes.');
        }

        try {

            $user = auth()->user();
            $tenantId = getTenantId();

            $query = Dispute::with('employee')->where('tenant_id', $tenantId);

            /*
            |-------------------------------
            | ROLE BASED ACCESS
            |-------------------------------
            | Super Admin => All
            | Manager => Own + Team
            | Employee => Own only (if allowed)
            */

            $panel = 'admin';
            if (!$user->isSuperAdmin() && !$user->isAdmin()) {
                    $panel = 'staff';

                $employee = Employee::where('phone', $user->mobile)->where('tenant_id', $tenantId)->first();

                if (! $employee) {
                    abort(403, 'Employee not found.');
                }

                $manageableIds = PermissionHelper::getManageableEmployeeIds();

                if (! empty($manageableIds)) {

                    $allowedIds = array_unique(
                        array_merge($manageableIds, [$employee->id])
                    );

                    $query->whereIn('employee_id', $allowedIds);
                    $query->whereHas('employee', function ($q) use ($employee) {
                        $q->where('department_id', $employee->department_id);
                    });

                } else {

                    $query->where('employee_id', $employee->id);
                }
            }

            // SEARCH
            if ($request->filled('search')) {

                $search = $request->search;

                $query->where(function ($q) use ($search) {

                    $q->where('subject', 'like', "%$search%")
                        ->orWhereHas('employee', function ($emp) use ($search) {
                            $emp->where('full_name', 'like', "%$search%");
                        });

                });
            }

            // STATUS
            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }

            // DATE RANGE
            if ($request->filled('start_date')) {
                $query->whereDate('raised_at', '>=', $request->start_date);
            }

            if ($request->filled('end_date')) {
                $query->whereDate('raised_at', '<=', $request->end_date);
            }
            $disputes = $query->latest()->paginate(20)->withQueryString();

            $modulePermission = PermissionHelper::getModule('disputes');

            return view('admin.disputes.index', compact(
                'disputes',
                'modulePermission',
                'panel'
            ));

        } catch (\Exception $e) {

            Log::error('Dispute Index Error', [
                'message' => $e->getMessage(),
                'line' => $e->getLine(),
            ]);

            return back()->with('error', 'Something went wrong.');
        }
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'subject' => 'required|string|max:200',
            'type' => 'required|in:salary,conduct,posh,fnf,general',
            'description' => 'required|string',
        ]);
        $manageableEmployeeIds = PermissionHelper::getManageableEmployeeIds();
       
        $tenantId = getTenantId();
        $user = auth()->user();
        $panel = 'admin';
        if (!$user->isSuperAdmin() && !$user->isAdmin()) {
                $panel = 'staff';
            $employee = Employee::where('phone', $user->mobile)->where('tenant_id', $tenantId)->first();

            $manageableEmployeeIds[] = $employee->id;
        }
        if (! in_array($validated['employee_id'], $manageableEmployeeIds)) {
            abort(403, 'You can only manage your team dispute.');
        }

        $dispute = Dispute::create(array_merge($validated, [
            'raised_at' => now(),
            'tenant_id' => $tenantId,
        ]));

        $this->actionTrailRepository->storeActionTrail([
            'table_name' => 'disputes',
            'reference_id' => $dispute->id,
            'action' => 'add',
            'details' => $dispute->toArray(),
        ]);
      
        return redirect()->route($panel.'.disputes.show', $dispute)
            ->with('success', 'Dispute created successfully.');
    }

    public function show(Dispute $dispute)
    {
     
        if (! PermissionHelper::checkPermission('disputes', 'view')) {
            abort(403, 'Unauthorized access to disputes.');
        }
        $user = auth()->user();
        $panel = 'admin';
        $editPermission = true;
        if (!$user->isSuperAdmin() && !$user->isAdmin()) {
            $panel = 'staff';        
            if (! PermissionHelper::checkPermission('disputes', 'edit')) {
                $editPermission = false;
            }
        }

        return view('admin.disputes.show', compact('dispute', 'panel', 'editPermission'));
    }

    public function update(Request $request, Dispute $dispute)
    {
        if (! PermissionHelper::checkPermission('disputes', 'edit')) {
            abort(403, 'Unauthorized access to disputes.');
        }

        $manageableEmployeeIds = PermissionHelper::getManageableEmployeeIds();

        $tenantId = getTenantId();
        $user = auth()->user();
        $panel = 'admin';
        if (!$user->isSuperAdmin() && !$user->isAdmin()) {
            $panel = 'staff';
            $employee = Employee::where('phone', $user->mobile)->where('tenant_id', $tenantId)->first();

            $manageableEmployeeIds[] = $employee->id;
        }

        if (! in_array($dispute->employee_id, $manageableEmployeeIds)) {
            abort(403, 'You can only manage your team dispute.');
        }

        $validated = $request->validate([
            'status' => 'required|in:open,under_review,resolved,escalated',
            'resolution_notes' => 'nullable|string',
        ]);

        $oldData = $dispute->toArray();

        $dispute->update(array_merge($validated, [
            'resolved_at' => $validated['status'] === 'resolved' ? now() : $dispute->resolved_at,
        ]));
        $this->actionTrailRepository->storeActionTrail([
            'table_name' => 'disputes',
            'reference_id' => $dispute->id,
            'action' => 'edit',
            'old_details' => $oldData,
            'details' => $dispute->fresh()->toArray(),
        ]);

        return redirect()->route($panel.'.disputes.index')
            ->with('success', 'Dispute updated successfully.');
    }
}
