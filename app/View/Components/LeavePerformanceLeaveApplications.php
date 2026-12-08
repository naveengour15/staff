<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

use Illuminate\Http\Request;

use App\Models\Leave;
use App\Models\Employee;


class LeavePerformanceLeaveApplications extends Component
{
    public $leaves;
    public $employees;
    public $hideFilters;

    public function __construct(Request $request, $hideFilters = false)
    {
        $this->hideFilters = $hideFilters;
        $query = Leave::with('employee')->latest()->orderby('created_at', 'desc');

        // Search
        if ($request->filled('search')) {

            $search = $request->search;

            $query->whereHas('employee', function ($q) use ($search) {

                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('employee_code', 'like', "%{$search}%");

            });
        }

      

        // Date Filter
        if ($request->filled('from_date')) {
            $query->whereDate('from_date', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->whereDate('to_date', '<=', $request->to_date);
        }

        // Type
        if ($request->filled('type')) {

            $query->where('type', $request->type);
        }

        // Status
        if ($request->filled('status')) {

            $query->where('status', $request->status);
        }

        $this->leaves = $query
            ->paginate(20)
            ->appends($request->query());

        $this->employees = Employee::whereIn('status', [
                'active',
                'probation',
                'notice_period'
            ])
            ->orderBy('full_name')
            ->get();
    }
    public function render(): View|Closure|string
    {
        return view('components.leave-performance-leave-applications');
    }
}
