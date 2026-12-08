<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Employee;

use App\Models\LopRegister;
use App\Models\Department;
use Illuminate\Support\Facades\Auth;
use App\Repositories\Admin\ActionTrailRepositoryInterface;

class LopRegisterController extends Controller
{
    protected $actionTrailRepository;

    public function __construct( ActionTrailRepositoryInterface $actionTrailRepository)
    {

    $this->actionTrailRepository = $actionTrailRepository;
    }
    public function index(Request $request)
    {
        //$tenantId = Auth::user()->tenant_id;
        $tenantId = getTenantId();
        
        $employees = Employee::where('status', 'active')
            ->where('tenant_id', $tenantId)
            ->get();
        
        $query = LopRegister::with(['employee.department', 'adder'])
            ->where('tenant_id', $tenantId);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('employee', function($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('employee_code', 'like', "%{$search}%");
            });
        }

        if ($request->filled('start_date')) {
            $query->where('date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->where('date', '<=', $request->end_date);
        }

        if ($request->filled('department')) {
            $depts = array_filter((array) $request->department);
            if (!empty($depts)) {
                $deptNames = Department::whereIn('id', $depts)->where('tenant_id', $tenantId)->pluck('name')->toArray();
                
                $allDeptNames = $deptNames;
                foreach ($deptNames as $name) {
                    if (strcasecmp($name, 'Human Resources') === 0 || strcasecmp($name, 'HR') === 0) {
                        $allDeptNames[] = 'HR';
                        $allDeptNames[] = 'Human Resources';
                    }
                }
                $allDeptNames = array_unique($allDeptNames);

                $query->whereHas('employee', function($q) use ($depts, $allDeptNames) {
                    $q->where(function($sub) use ($depts, $allDeptNames) {
                        $sub->whereIn('department_id', $depts)
                            ->orWhereIn('department', $allDeptNames);
                    });
                });
            }
        }

        $lopEntries = $query->latest()->paginate(20)->withQueryString();
        
        $departments = Department::where('is_active', 1)->where('tenant_id', $tenantId)->orderBy('name')->get();
        
        return view('admin.payroll.lop', compact('employees', 'lopEntries', 'departments'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'date' => 'required|date',
            'type' => 'required|string',
            'hours_worked' => 'nullable|numeric',
            'lop_days' => 'required|numeric',
            'reason' => 'nullable|string',
        ]);

        $validated['added_by'] = Auth::id();
        $validated['tenant_id'] = getTenantId();

        $LopRegister = LopRegister::create($validated);

        $this->actionTrailRepository->storeActionTrail([
            'table_name'   => 'lop_registers',
            'reference_id' => $LopRegister->id,
            'action'       => 'add',
            
            'details'      => $LopRegister->toArray(),
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'LOP entry added successfully.'
            ]);
        }

        return redirect()->back()->with('success', 'LOP entry added successfully.');
    }
}
