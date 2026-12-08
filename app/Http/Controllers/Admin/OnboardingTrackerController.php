<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Department;
use App\Models\Role;
use Illuminate\Http\Request;
use App\Helpers\PermissionHelper;

class OnboardingTrackerController extends Controller
{
    public function index(Request $request)
    {
        // if (!PermissionHelper::checkPermission('onboarding-tracker', 'view')) {
        //     abort(403, 'Unauthorized access to onboarding tracker.');
        // }
        $tenantId = getTenantId();
        $query = Employee::where(function ($q) {
            $q->whereNull('onboarding_completed_at')
              ->orWhere('status', 'probation');
        });
        $query->where('tenant_id', $tenantId);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('employee_code', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('department')) {
            $query->where('department_id', $request->department);
        }

        if ($request->filled('position')) {
            $query->where('role_id', $request->position);
        }

        if ($request->filled('status')) {
            $status = $request->status;
            if ($status === 'completed') {
                $query->whereNotNull('onboarding_completed_at');
            } elseif ($status === 'probation') {
                $query->whereNull('onboarding_completed_at')->where('status', 'probation');
            } elseif ($status === 'pending') {
                $query->whereNull('onboarding_completed_at')->where('status', '!=', 'probation');
            }
        }

        $employees = $query->latest()->paginate(20)->appends($request->query());

        $departments = Department::orderBy('name')->where('tenant_id', $tenantId)->get();
        $roles = Role::where('tenant_id', $tenantId)->orderBy('name')->get();
          //$modulePermission = PermissionHelper::getModule('onboarding-tracker');


        return view('admin.onboarding.index', compact('employees', 'departments', 'roles'));
    }

    public function sendReminder(Employee $employee)
    {
        //  if (!PermissionHelper::checkPermission('onboarding-tracker', 'edit')) {
        //     abort(403, 'Unauthorized access to onboarding tracker.');
        // }
        if ($employee->onboarding_token) {
            $url = route('onboarding.show', $employee->onboarding_token);
            // Send reminder email
            \Mail::to($employee->email)->send(new \App\Mail\OnboardingReminder($employee, $url));
        }

        return back()->with('success', 'Reminder sent successfully.');
    }

    public function markComplete(Employee $employee)
    {
        // if (!PermissionHelper::checkPermission('onboarding-tracker', 'edit')) {
        //     abort(403, 'Unauthorized access to onboarding tracker.');
        // }
        $employee->update([
            'onboarding_completed_at' => now(),
            'status' => 'probation',
        ]);

        return back()->with('success', 'Employee onboarding marked as complete.');
    }
}
