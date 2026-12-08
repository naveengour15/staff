<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Offboarding;
use App\Models\Payroll;
use App\Models\Compliance;
use App\Models\Department;
use Illuminate\Http\Request;
use App\Helpers\PermissionHelper;

class ReportController extends Controller
{
   
    public function index()
    {

       if (!PermissionHelper::checkPermission('reports', 'view')) {
            abort(403, 'Unauthorized access to reports.');
        }

        $modulePermission = PermissionHelper::getModule('reports');
        return view('admin.reports.index', compact('modulePermission'));
    }

    public function headcount(Request $request)
    {
        
        if (!PermissionHelper::checkPermission('reports', 'view')) {
            abort(403, 'Unauthorized access to reports.');
        }

        $tenantId = getTenantId();
        $allowedEmployeeIds = PermissionHelper::getAllowedEmployeeIds();

        $query = Employee::selectRaw('department, COUNT(*) as count, status')
            ->whereIn('id', $allowedEmployeeIds)
            ->where('tenant_id', $tenantId);

        if ($request->filled('search')) {
            $query->where('department', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $headcount = $query
            ->groupBy('department', 'status')
            ->get();

        // Department Dropdown Data
        $departments = Employee::where('tenant_id', $tenantId)
            ->whereIn('id', $allowedEmployeeIds)
            ->whereNotNull('department')
            ->distinct()
            ->pluck('department');

        $modulePermission = PermissionHelper::getModule('reports');

        return view('admin.reports.headcount', compact(
            'headcount',
            'modulePermission',
            'departments'
        ));
    }
   

    public function payroll(Request $request)
    {
   
     if (!PermissionHelper::checkPermission('reports', 'view')) {
            abort(403, 'Unauthorized access to reports.');
            }

        $tenantId = getTenantId();

        $query = Payroll::query();

        if (!auth()->user()->isSuperAdmin()) {
            $allowedEmployeeIds = PermissionHelper::getAllowedEmployeeIds();
            $query->whereIn('employee_id', $allowedEmployeeIds);
        }

        // 🔹 Department Filter (Employee table se join karega) 
        if ($request->filled('department')) {
            $query->join('employees', 'payrolls.employee_id', '=', 'employees.id')
                ->where('employees.department', $request->department);
        }

        // 🔹 Month Filter
        if ($request->filled('month')) {
            $query->where('payrolls.month', $request->month);
        }

        // 🔹 Year Filter
        if ($request->filled('year')) {
            $query->where('payrolls.year', $request->year);
        }

        $query->where('payrolls.tenant_id', $tenantId);

        // 🔹 Final Query Execution — ✅ Added COUNT(DISTINCT employee_id)
        $payrollSummary = $query->selectRaw('payrolls.month,payrolls.year, 
                COUNT(DISTINCT payrolls.employee_id) as employee_count,
                SUM(payrolls.gross_salary) as total_gross, 
                SUM(payrolls.net_salary) as total_net
            ')
            ->groupBy('payrolls.month', 'payrolls.year')
            ->orderBy('payrolls.year', 'desc')
            ->orderBy('payrolls.month', 'desc')
            ->get();

        // 🔹 Dropdown Options ke liye data
        $departments = Employee::where('tenant_id', $tenantId)->distinct()->pluck('department')->filter()->sort()->values();
        $years       = Payroll::where('tenant_id', $tenantId)->distinct()->pluck('year')->sortDesc()->values();
        $months      = collect(range(1, 12));
     
        $modulePermission = PermissionHelper::getModule('reports');

        return view('admin.reports.payroll', compact(
            'payrollSummary',
            'departments',
            'years',
            'months',
            'modulePermission'
        ));
    }

    public function compliance()
    {
   
        if (!PermissionHelper::checkPermission('reports', 'view')) {
          abort(403, 'Unauthorized access to reports.');
        }

        $tenantId = getTenantId();
        $query = Compliance::where('tenant_id', $tenantId);
        
        if (!auth()->user()->isSuperAdmin()) {
          $allowedEmployeeIds = PermissionHelper::getAllowedEmployeeIds();
          $query->whereIn('employee_id', $allowedEmployeeIds);
        }

        //  $complianceStats = Compliance::selectRaw('risk_level, COUNT(*) as count')
        //  ->groupBy('risk_level')
        //     ->get();

        $complianceStats = $query
            ->selectRaw('risk_level, COUNT(*) as count')
            ->groupBy('risk_level')
            ->get();


        return view('admin.reports.compliance', compact('complianceStats'));
    }

    

   /* public function attrition(Request $request)
    {
  
     if (!PermissionHelper::checkPermission('reports', 'view')) {
            abort(403, 'Unauthorized access to reports.');
            }
        $year = $request->input('year', date('Y'));
        $department = $request->input('department');
        
        $years = range(date('Y') - 3, date('Y') + 0);
        $activeStatuses = ['active', 'notice_period', 'probation'];

        // 🔹 Current Date Reference
        $currentYear = (int)date('Y');
        $currentMonth = (int)date('n');

        // 🔹 Base Query with Department Filter
        $baseQuery = Employee::query();

        // if (!auth()->user()->isSuperAdmin()) {

        //     $allowedEmployeeIds = PermissionHelper::getAllowedEmployeeIds();

        //     $baseQuery->whereIn('id', $allowedEmployeeIds);
        // }


        if ($department) {
            $baseQuery->where('department', $department);
        }

        // 🔹 Departments List for Dropdown
        $departments = Department::orderBy('name')->get();

        // 🔹 Monthly Exits from Offboardings
        $monthlyExits = Offboarding::selectRaw('MONTH(last_working_day) as month, COUNT(*) as count')
            ->whereYear('last_working_day', $year)
            ->whereNotNull('last_working_day')
            //  ->when(
            //     !auth()->user()->isSuperAdmin(),
            //     function ($q) {

            //         $allowedEmployeeIds = PermissionHelper::getAllowedEmployeeIds();

            //         $q->whereIn('employee_id', $allowedEmployeeIds);
            //     }
            // )
            ->when($department, fn($q) => $q->whereHas('employee', fn($q2) => $q2->where('department', $department)))
            ->groupByRaw('MONTH(last_working_day)')
            ->pluck('count', 'month');

        // 🔹 Monthly Joinings
        $monthlyJoinings = (clone $baseQuery)
            ->selectRaw('MONTH(date_of_joining) as month, COUNT(*) as count')
            ->whereYear('date_of_joining', $year)
            ->groupByRaw('MONTH(date_of_joining)')
            ->pluck('count', 'month');

        $monthlyBreakdown = [];
        $previousClosing = null;

        for ($m = 1; $m <= 12; $m++) {
            $monthName = date('F', mktime(0, 0, 0, $m, 1));
            $shortName = date('M', mktime(0, 0, 0, $m, 1));

            // 🔹 Check if month is in FUTURE
            $isFuture = false;
            if ($year > $currentYear) {
                $isFuture = true; // Pure future year
            } elseif ($year == $currentYear && $m > $currentMonth) {
                $isFuture = true; // Current year ka future month
            }

            if ($isFuture) {
                // 🔹 Future month: sab "--"
                $monthlyBreakdown[] = [
                    'month' => $m,
                    'month_name' => $monthName,
                    'short_name' => $shortName,
                    'opening_hc' => null,
                    'closing_hc' => null,
                    'average_hc' => null,
                    'exits' => null,
                    'attrition_rate' => null,
                    'is_future' => true,
                ];
            } else {
                // 🔹 Past/Current month: Actual calculation
                if ($m === 1) {
                    $openingHc = (clone $baseQuery)
                        ->whereIn('status', $activeStatuses)
                        ->where('date_of_joining', '<', "{$year}-01-01")
                        ->whereDoesntHave('offboarding', function($q) use ($year) {
                            $q->where('last_working_day', '<', "{$year}-01-01");
                        })
                        ->count();
                } else {
                    $openingHc = $previousClosing;
                }

                $joiningsInMonth = $monthlyJoinings->get($m, 0);
                $exitsInMonth = $monthlyExits->get($m, 0);
                $closingHc = max(0, $openingHc + $joiningsInMonth - $exitsInMonth);
                $averageHc = round(($openingHc + $closingHc) / 2, 2);
                
                $attritionRate = $averageHc > 0
                    ? round(($exitsInMonth / $averageHc) * 100, 2)
                    : 0;

                $monthlyBreakdown[] = [
                    'month' => $m,
                    'month_name' => $monthName,
                    'short_name' => $shortName,
                    'opening_hc' => $openingHc,
                    'closing_hc' => $closingHc,
                    'average_hc' => $averageHc,
                    'exits' => $exitsInMonth,
                    'attrition_rate' => $attritionRate, // ✅ Yeh ab show hoga!
                    'is_future' => false,
                ];

                $previousClosing = $closingHc;
            }
        }

        // 🔹 Yearly Summary (only from non-future months)
        $displayedData = array_filter($monthlyBreakdown, fn($item) => !$item['is_future']);
        
        $totalExits = array_sum(array_column($displayedData, 'exits'));
        $avgHeadcount = !empty($displayedData) 
            ? round(array_sum(array_column($displayedData, 'average_hc')) / count($displayedData), 2) 
            : 0;
        $yearlyAttrition = $avgHeadcount > 0 ? round(($totalExits / $avgHeadcount) * 100, 2) : 0;

        $firstDisplayed = reset($displayedData);
        $lastDisplayed = end($displayedData);

        $data = [
            'year' => $year,
            'years' => $years,
            'monthly_breakdown' => $monthlyBreakdown,
            'opening_hc' => $firstDisplayed['opening_hc'] ?? 0,
            'closing_hc' => $lastDisplayed['closing_hc'] ?? 0,
            'average_hc' => $avgHeadcount,
            'exited' => $totalExits,
            'attrition_rate' => $yearlyAttrition,
            'has_data' => !empty($displayedData),
            'current_year' => $currentYear,
            'current_month' => $currentMonth,
        ];

        return view('admin.reports.attrition', compact('data', 'departments'));
    }
*/


    public function attrition(Request $request)
    {
  
     if (!PermissionHelper::checkPermission('reports', 'view')) {
            abort(403, 'Unauthorized access to reports.');
            }

        $year = $request->input('year', date('Y'));
        $department = $request->input('department');
        
        $years = range(date('Y') - 3, date('Y') + 0);
        $activeStatuses = ['active', 'notice_period', 'probation'];

        // 🔹 Current Date Reference
        $currentYear = (int)date('Y');
        $currentMonth = (int)date('n');

        $tenantId = getTenantId();

        // 🔹 Base Query with Department Filter
        $baseQuery = Employee::where('tenant_id', $tenantId);
        

        if (!auth()->user()->isSuperAdmin()) {

            $allowedEmployeeIds = PermissionHelper::getAllowedEmployeeIds();

            $baseQuery->whereIn('id', $allowedEmployeeIds);
        }


        if ($department) {
            $baseQuery->where('department', $department);
        }

        // 🔹 Departments List for Dropdown
        $departments = Department::where('tenant_id', $tenantId)->orderBy('name')->get();

        // 🔹 Monthly Exits from Offboardings
        $monthlyExits = Offboarding::selectRaw('MONTH(last_working_day) as month, COUNT(*) as count')
            ->whereYear('last_working_day', $year)
            ->where('tenant_id', $tenantId)
            ->whereNotNull('last_working_day')
             ->when(
                !auth()->user()->isSuperAdmin(),
                function ($q) {

                    $allowedEmployeeIds = PermissionHelper::getAllowedEmployeeIds();

                    $q->whereIn('employee_id', $allowedEmployeeIds);
                }
            )
            ->when($department, fn($q) => $q->whereHas('employee', fn($q2) => $q2->where('department', $department)))
            ->groupByRaw('MONTH(last_working_day)')
            ->pluck('count', 'month');

        // 🔹 Monthly Joinings
        $monthlyJoinings = (clone $baseQuery)
            ->selectRaw('MONTH(date_of_joining) as month, COUNT(*) as count')
            ->whereYear('date_of_joining', $year)
            ->groupByRaw('MONTH(date_of_joining)')
            ->pluck('count', 'month');

        $monthlyBreakdown = [];
        $previousClosing = null;

        for ($m = 1; $m <= 12; $m++) {
            $monthName = date('F', mktime(0, 0, 0, $m, 1));
            $shortName = date('M', mktime(0, 0, 0, $m, 1));

            // 🔹 Check if month is in FUTURE
            $isFuture = false;
            if ($year > $currentYear) {
                $isFuture = true; // Pure future year
            } elseif ($year == $currentYear && $m > $currentMonth) {
                $isFuture = true; // Current year ka future month
            }

            if ($isFuture) {
                // 🔹 Future month: sab "--"
                $monthlyBreakdown[] = [
                    'month' => $m,
                    'month_name' => $monthName,
                    'short_name' => $shortName,
                    'opening_hc' => null,
                    'closing_hc' => null,
                    'average_hc' => null,
                    'exits' => null,
                    'attrition_rate' => null,
                    'is_future' => true,
                ];
            } else {
                // 🔹 Past/Current month: Actual calculation
                if ($m === 1) {
                    $openingHc = (clone $baseQuery)
                        ->whereIn('status', $activeStatuses)
                        ->where('date_of_joining', '<', "{$year}-01-01")
                        ->whereDoesntHave('offboarding', function($q) use ($year) {
                            $q->where('last_working_day', '<', "{$year}-01-01");
                        })
                        ->count();
                } else {
                    $openingHc = $previousClosing;
                }

                $joiningsInMonth = $monthlyJoinings->get($m, 0);
                $exitsInMonth = $monthlyExits->get($m, 0);
                $closingHc = max(0, $openingHc + $joiningsInMonth - $exitsInMonth);
                $averageHc = round(($openingHc + $closingHc) / 2, 2);
                
                $attritionRate = $averageHc > 0
                    ? round(($exitsInMonth / $averageHc) * 100, 2)
                    : 0;

                $monthlyBreakdown[] = [
                    'month' => $m,
                    'month_name' => $monthName,
                    'short_name' => $shortName,
                    'opening_hc' => $openingHc,
                    'closing_hc' => $closingHc,
                    'average_hc' => $averageHc,
                    'exits' => $exitsInMonth,
                    'attrition_rate' => $attritionRate, // ✅ Yeh ab show hoga!
                    'is_future' => false,
                ];

                $previousClosing = $closingHc;
            }
        }

        // 🔹 Yearly Summary (only from non-future months)
        $displayedData = array_filter($monthlyBreakdown, fn($item) => !$item['is_future']);
        
        $totalExits = array_sum(array_column($displayedData, 'exits'));
        $avgHeadcount = !empty($displayedData) 
            ? round(array_sum(array_column($displayedData, 'average_hc')) / count($displayedData), 2) 
            : 0;
        $yearlyAttrition = $avgHeadcount > 0 ? round(($totalExits / $avgHeadcount) * 100, 2) : 0;

        $firstDisplayed = reset($displayedData);
        $lastDisplayed = end($displayedData);

        $data = [
            'year' => $year,
            'years' => $years,
            'monthly_breakdown' => $monthlyBreakdown,
            'opening_hc' => $firstDisplayed['opening_hc'] ?? 0,
            'closing_hc' => $lastDisplayed['closing_hc'] ?? 0,
            'average_hc' => $avgHeadcount,
            'exited' => $totalExits,
            'attrition_rate' => $yearlyAttrition,
            'has_data' => !empty($displayedData),
            'current_year' => $currentYear,
            'current_month' => $currentMonth,
        ];

        return view('admin.reports.attrition', compact('data', 'departments'));
    }

   


    public function export($type)
    {
   
     if (!PermissionHelper::checkPermission('reports', 'view')) {
            abort(403, 'Unauthorized access to reports.');
            }
        // Implementation for export functionality
        return back()->with('success', "{$type} report exported successfully.");
    }
}
