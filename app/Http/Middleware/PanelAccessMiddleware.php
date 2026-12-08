<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Employee;
use App\Models\Tenant;

class PanelAccessMiddleware
{
    /**
     * Handle an incoming request.
     * Prevents cross-panel access between admin and staff.
     */
    public function handle(Request $request, Closure $next, string $panel): Response
    {
        if ($panel === 'service-center') {
            $user = auth('service-center')->user();
            if (!$user) {
                return redirect()->route('service-center.sc.login')->with('error', 'Please login to continue.');
            }
            
            $tenant = Tenant::where('id', $user->tenant_id)->first();
            if (!$tenant || $tenant->status === 'inactive' || $tenant->store_status === 'inactive') {
                return redirect()->route('service-center.sc.login')->with('error', 'Your panel is inactive.');
            }

            $serviceCenter = \App\Models\servicecenter\ServiceCenter::where('id', $user->service_center_id)->first();
            if (!$serviceCenter || $serviceCenter->status === 'inactive') {
                return redirect()->route('service-center.sc.login')->with('error', 'Your Service Center is inactive.');
            }
            
            return $next($request);
        }

        $user = auth()->user();

        if (!$user) {
            return redirect()->route('login')->with('error', 'Please login to continue.');
        }

        $isSuperAdmin = $user->isSuperAdmin();
        $isAdmin = $user->isAdmin();

        // Check if user has a matching employee record
        $hasEmployeeRecord = false;
        if ($user->email) {
            $hasEmployeeRecord = Employee::where('email', $user->email)->exists();
        }
        if (!$hasEmployeeRecord && $user->employee_code) {
            $hasEmployeeRecord = Employee::where('employee_code', $user->employee_code)->exists();
        }
        if (!$hasEmployeeRecord && $user->mobile) {
            $cleanMobile = preg_replace('/[^0-9]/', '', $user->mobile);
            if ($cleanMobile) {
                $hasEmployeeRecord = Employee::whereRaw("REPLACE(REPLACE(phone, '-', ''), ' ', '') LIKE ?", ["%{$cleanMobile}%"])->exists();
            }
        }

        $isStaff = !$isSuperAdmin && !$isAdmin && $hasEmployeeRecord;

        // Panel access rules
        if ($panel === 'admin' || $panel === 'superadmin') {
            // Super Admin AND Admin always has access

            if($panel == 'admin'){
                $tenant = Tenant::where('id', $user->tenant_id)->first();
                
                if (!$tenant || $tenant->status === 'inactive' || $tenant->store_status === 'inactive') {
                     return redirect()->route('login')
                    ->with('error', 'Your panel is inactive.');
                }
            }

            if ($isAdmin || $isSuperAdmin) {
                return $next($request);
            }

            // Staff can access admin routes ONLY if they have manual_module_access for the current module
            if ($isStaff) {
                // Reload user to ensure we have fresh data
                $user->load('assignedRole');
                $manualModules = $user->manual_module_access ?? [];
                
                // Extract module from route
                $route = $request->route();
                $routeName = $route ? $route->getName() : '';
                // Map route prefixes to module keys

                $moduleMap = [                    
                    // 'admin.access' => 'access',
                    'admin.assets' => 'asset-assign',
                    'admin.attendance' => 'attendance',
                    'admin.clients' => 'clients',
                    'admin.communication' => 'communication',
                    'admin.compliance' => 'compliance',
                    'admin.departments' => 'departments',
                    'admin.disputes' => 'disputes',
                    'admin.document' => 'document-tracker',
                    'admin.employees' => 'employees',
                    'staff.profile' => 'employees',
                    'admin.holiday' => 'holiday',
                    'admin.attendance.leaves' => 'leaves-applications',
                    'admin.leavePerformance' => 'leaves-applications',
                    // 'admin.onboarding' => 'onboarding',
                    'admin.onboarding' => 'onboarding-tracker',
                    'admin.offboarding' => 'offboarding',
                    'admin.performance' => 'performance',
                    'admin.permissions' => 'permissions',
                    'admin.payroll' => 'payroll',
                    'admin.reports' => 'reports',
                    'admin.roles' => 'roles',
                    'admin.access' => 'roles-access',
                    'admin.tasks' => 'tasks',
                    'staff.tasks' => 'tasks',
                    'admin.ticket-trails' => 'tickets',
                    'admin.payroll.ta' => 'travel-claims',
                    'admin.payroll.taview' => 'travel-claims',
                    'admin.travel-claims' => 'travel-claims',
                    'admin.visits' => 'visits',
                    'admin.pjp' => 'pjp',
                ];

                uksort($moduleMap, function ($a, $b) {
                    return strlen($b) - strlen($a);
                });

              
                $currentModule = null;
                foreach ($moduleMap as $prefix => $module) {
                    if (str_starts_with($routeName, $prefix)) {
                        $currentModule = $module;
                        break;
                    }
                }

                // Holiday sab employees dekh sakte hain
                if (($currentModule === 'holiday')  || ($currentModule === 'tasks') ){
                    return $next($request);
                }
                
                // Check if user has access to this module
                if ($currentModule && in_array($currentModule, $manualModules)) {
                    return $next($request);
                }
                
                // Special case: employees can always access their own profile
                if ($currentModule === 'employees' && $request->route('employee')) {
                    $routeEmployeeId = $request->route('employee');
                    $employee = Employee::where('email', $user->email)
                        ->orWhere('employee_code', $user->employee_code)
                        ->first();
                    if ($employee && $routeEmployeeId == $employee->id) {
                        return $next($request);
                    }
                }
                
                // Access denied
                return redirect()->route('staff.dashboard')
                    ->with('error', 'Access denied. You do not have permission to access ' . ($currentModule ?? 'this module') . '.');
            }
            
            // HR/Manager without employee record - allow access
            return $next($request);
        } elseif ($panel === 'staff') {
            if(!$isSuperAdmin){
                $tenant = Tenant::where('id', $user->tenant_id)->first();
                
                if (!$tenant || $tenant->status === 'inactive' || $tenant->store_status === 'inactive') {
                   
                    return redirect()->route('staff.login')
                    ->with('error', 'Your panel is inactive.');
                }
            }
            // Super admin always has access to staff panel
            if ($isAdmin || $isSuperAdmin) {
                return $next($request);
            }

            // Employees with matching record can access staff panel
            if ($hasEmployeeRecord) {
                return $next($request);
            }

            // Non-employee users cannot access staff panel → send to admin or login
            return redirect()->route('admin.dashboard')
                ->with('error', 'Access denied. You do not have an employee record to access the Staff panel.');
        }
        return $next($request);
    }
}
