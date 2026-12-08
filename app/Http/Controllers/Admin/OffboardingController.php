<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Offboarding;
use Illuminate\Http\Request;
use App\Helpers\PermissionHelper;
use App\Models\AdminUser;
use Illuminate\Support\Facades\Log;
use App\Repositories\Admin\ActionTrailRepositoryInterface;
use Illuminate\Validation\Rule;

class OffboardingController extends Controller
{
    protected ActionTrailRepositoryInterface $actionTrailRepository;
    public function __construct(
    ActionTrailRepositoryInterface $actionTrailRepository
    ){
        $this->actionTrailRepository = $actionTrailRepository;
    }

    public function index(Request $request)
    {
        try {

            if (!PermissionHelper::checkPermission('offboarding', 'view')) {
                abort(403, 'Unauthorized access to offboarding.');
            }

            $tenantId = getTenantId();

            $query = Offboarding::with('employee')->where('tenant_id', $tenantId);

            
            if (auth()->user()?->role_id != 1) {
                $allowedIds = PermissionHelper::getAllowedEmployeeIds();

                $query->whereIn('employee_id', $allowedIds);
            }

                   // Search Filter
        if ($request->filled('search')) {

            $search = $request->search;

            $query->whereHas('employee', function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('position', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Start Date Filter
        if ($request->filled('start_date')) {
            $query->whereDate('resignation_date', '>=', $request->start_date);
        }

        // End Date Filter
        if ($request->filled('end_date')) {
            $query->whereDate('resignation_date', '<=', $request->end_date);
        }

        $offboardings = $query->latest()
            ->paginate(20)
            ->withQueryString();
            // $offboardings = $query->latest()->paginate(20);

            $modulePermission = PermissionHelper::getModule('offboarding');

            return view('admin.offboarding.index', compact(
                'offboardings',
                'modulePermission'
            ));

        } catch (\Symfony\Component\HttpKernel\Exception\HttpException $e) {

            throw $e;

        } catch (\Exception $e) {

            Log::error('Offboarding Index Failed', [
                'user_id' => auth()->id(),
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);

            return back()->with(
                'error',
                'Unable to load offboarding records.'
            );
        }
    }

    public function initiate(Request $request)
    {
        if (!PermissionHelper::checkPermission('offboarding', 'add')) {
            abort(403, 'Unauthorized access to offboarding.');
        }

        $tenantId = getTenantId();
       
        $validated = $request->validate([
            'employee_id' => [
                'required',
                Rule::exists('employees', 'id')->where(function ($query) use ($tenantId) {
                    $query->where('tenant_id', $tenantId);
                }),
            ],
            'resignation_date' => 'required|date',
            'last_working_day' => 'required|date|after_or_equal:resignation_date',
            'notes' => 'nullable|string', 
        ]);
        
        
        $manageableIds = PermissionHelper::getManageableEmployeeIds();

        if (!in_array($validated['employee_id'], $manageableIds)) {
            abort(403, 'You can only manage your team data.');
        }

        $exists = Offboarding::where('employee_id', $validated['employee_id'])->where('tenant_id', $tenantId)->exists();

        if ($exists) {
            return back()->with('error', 'Offboarding already initiated for this employee.');
        }

        $employee = Employee::where('tenant_id', $tenantId)->findOrFail($validated['employee_id']);
        
        $resignationDate = \Carbon\Carbon::parse($validated['resignation_date']);
        $lastWorkingDay = \Carbon\Carbon::parse($validated['last_working_day']);
        $noticeDays = $resignationDate->diffInDays($lastWorkingDay);

        $offboarding = Offboarding::create(array_merge($validated, [
            'notes' => $validated['notes'] ?? null,
            'notice_days' => $noticeDays,
            'tenant_id' => $tenantId,
            'status' => 'initiated',
            'initiated_by' => auth()->id(),
        ]));

        $this->actionTrailRepository->storeActionTrail([
            'table_name'   => 'offboardings',
            'reference_id' => $offboarding->id,
            'action'       => 'add',
            'details'      => $offboarding->toArray(),
        ]);


        $lastDate = $request->input('last_working_day');
        $currentDate = now()->toDateString();
        if($lastDate > $currentDate){
              $oldData = $offboarding->toArray();
            $offboarding->update(['status' => 'notice_period']);
             $employee->update(['status' => 'notice_period']);
            $this->actionTrailRepository->storeActionTrail([
                'table_name'   => 'offboardings',
                'reference_id' => $offboarding->id,
                'action'       => 'edit',
                'old_details'  => $oldData,
                'details'      => $offboarding->fresh()->toArray(),
            ]);
        } else {
            $oldData = $employee->toArray();
            $employee->update(['status' => 'exited']);
             $this->actionTrailRepository->storeActionTrail([
                'table_name'   => 'employees',
                'reference_id' => $employee->id,
                'action'       => 'edit',
                'old_details'  => $oldData,
                'details'      => $employee->fresh()->toArray(),
            ]);

            AdminUser::where('mobile', $employee->phone)->delete();
        }
        return redirect(url()->previous())
        ->with('success', 'Offboarding initiated successfully.');
    }

    public function updateoffboarding(Request $request, $id)
    {
        if (!PermissionHelper::checkPermission('offboarding', 'add')) {
            abort(403, 'Unauthorized access to offboarding.');
        }

        $tenantId = getTenantId();

        $validated = $request->validate([
            'employee_id' => [
                'required',
                Rule::exists('employees', 'id')->where(function ($query) use ($tenantId) {
                    $query->where('tenant_id', $tenantId);
                }),
            ],
            'status' => 'required|in:active,notice_period,initiated',
            'resignation_date' => 'required|date',
            'last_working_day' => 'required|date|after_or_equal:resignation_date',
            'notes' => 'nullable|string',
        ]);

        $manageableIds = PermissionHelper::getManageableEmployeeIds();

        if (!in_array($validated['employee_id'], $manageableIds)) {
            abort(403, 'You can only manage your team data.');
        }

        // Offboarding find karein
        $offboarding = Offboarding::where('tenant_id', $tenantId)->findOrFail($id);
        $oldOffboardingData = $offboarding->toArray();
        

        $employee = Employee::where('tenant_id', $tenantId)->findOrFail($validated['employee_id']);
        $oldEmployeeData = $employee->toArray();

        // Notice days calculate karein
        $resignationDate = \Carbon\Carbon::parse($validated['resignation_date']);
        $lastWorkingDay = \Carbon\Carbon::parse($validated['last_working_day']);
        $noticeDays = $resignationDate->diffInDays($lastWorkingDay);

        // Offboarding update karein
        $offboarding->update([
            'employee_id' => $validated['employee_id'],
            'status' => $validated['status'],
            'resignation_date' => $validated['resignation_date'],
            'last_working_day' => $validated['last_working_day'],
            'notice_days' => $noticeDays,
            'notes' => $validated['notes'] ?? null,
        ]);

        // Action Trail - Offboarding Update
        $this->actionTrailRepository->storeActionTrail([
            'table_name'   => 'offboardings',
            'reference_id' => $offboarding->id,
            'action'       => 'edit',
            'old_details'  => $oldOffboardingData,
            'details'      => $offboarding->fresh()->toArray(),
        ]);

        // Status ke according employee update karein
        if ($validated['status'] === 'initiated') {
            // Employee ko exited mark karein
            $employee->update(['status' => 'exited']);

            // Action Trail - Employee Update
            $this->actionTrailRepository->storeActionTrail([
                'table_name'   => 'employees',
                'reference_id' => $employee->id,
                'action'       => 'edit',
                'old_details'  => $oldEmployeeData,
                'details'      => $employee->fresh()->toArray(),
            ]);

            // Admin user delete karein
            AdminUser::where('mobile', $employee->phone)->delete();

        } 
        return redirect(url()->previous())
            ->with('success', 'Offboarding updated successfully.');
    }

    public function show(Offboarding $offboarding)
    {  
        if (!PermissionHelper::checkPermission('offboarding', 'view')) {
            abort(403, 'Unauthorized access to offboarding.');
        }
            $allowedIds = PermissionHelper::getAllowedEmployeeIds();
        if (!in_array($offboarding->employee_id, $allowedIds)) {
            abort(403, 'Unauthorized access to this offboarding record.');
        }

        return view('admin.offboarding.show', compact('offboarding'));
    }

    public function approveFnf(Offboarding $offboarding)
    {
        if (!PermissionHelper::checkPermission('offboarding', 'edit')) {
            abort(403);
        }
            $manageableIds = PermissionHelper::getManageableEmployeeIds();
        if (!in_array($offboarding->employee_id, $manageableIds)) {
            abort(403);
        }
           $oldData = $offboarding->toArray();

        $offboarding->update([
            'fnf_processed_at' => now(),
            'status' => 'settled',
        ]);

        $this->actionTrailRepository->storeActionTrail([
        'table_name'   => 'offboardings',
        'reference_id' => $offboarding->id,
        'action'       => 'edit',
        'old_details'  => $oldData,
        'details'      => $offboarding->fresh()->toArray(),
    ]);

        return back()->with('success', 'F&N approved and processed.');
    }

    public function fnfCheck()
    {
        if (!PermissionHelper::checkPermission('offboarding', 'view')) {
            abort(403);
        }

        $tenantId = getTenantId();
        
        $allowedIds = PermissionHelper::getAllowedEmployeeIds();
        
        $employees = Employee::whereIn('status', ['notice_period', 'exited'])->whereIn('id', $allowedIds)->where('tenant_id', $tenantId)->get();

        return view('admin.offboarding.fnf-check', compact('employees'));
    }


}
