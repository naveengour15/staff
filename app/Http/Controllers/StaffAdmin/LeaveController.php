<?php

namespace App\Http\Controllers\StaffAdmin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Leave;
use App\Models\LeaveTracker;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\ModuleRolePermission;
use App\Repositories\Admin\ActionTrailRepositoryInterface;

class LeaveController extends Controller
{
       protected ActionTrailRepositoryInterface $actionTrailRepository;
        public function __construct(
        ActionTrailRepositoryInterface $actionTrailRepository
        ){
            $this->actionTrailRepository = $actionTrailRepository;
        }
      private function checkPermission($permission)
    {
        $user = auth()->user();

        if ($user->role_id == 1) {
            return true;
        }

        $modulePermission = \App\Models\ModuleRolePermission::where('employee_id', $user->id)
            ->where('module_name', 'leaves-applications')
            ->first();

        if (!$modulePermission) {
            return false;
        }

        return $modulePermission->$permission == 1;
    }
    /**
     * Display leave applications for the logged-in employee
     */
    public function index()
    {

    //    echo "hello world";
    //     die;
          if (!$this->checkPermission('view')) {
                abort(403, 'Unauthorized access to departments.');
            }
        $user = auth()->user();
        
        // Try to find employee by session first, then by email or employee_code
        $employee = Employee::find(session('employee_id'));
        
        if (!$employee) {
            if ($user->email) {
                $employee = Employee::where('email', $user->email)->first();
            }
            
            if (!$employee && $user->employee_code) {
                $employee = Employee::where('employee_code', $user->employee_code)->first();
            }
            
            if (!$employee && $user->mobile) {
                $cleanMobile = preg_replace('/[^0-9]/', '', $user->mobile);
                if ($cleanMobile) {
                    $employee = Employee::whereRaw("REPLACE(REPLACE(phone, '-', ''), ' ', '') LIKE ?", ["%{$cleanMobile}%"])->first();
                }
            }
        }
        
        if (!$employee) {
            return redirect()->route('staffadmin.dashboard')
                ->with('error', 'No employee record found for your account. Please contact HR to create your employee profile.');
        }
        
        // Store employee_id in session for future requests
        session(['employee_id' => $employee->id]);
            $modulePermission = ModuleRolePermission::where('employee_id', auth()->id())
        ->where('module_name', 'leaves-applications')
        ->first();

        $leaveTypes = ["casual", "sick", "privilege", "medical", "paid", "unpaid","compensate","halfday_paid", "halfday_unpaid"];

        if ($employee->status === 'probation') {
            // remove 'paid'
            $leaveTypes = array_diff($leaveTypes, ['paid','halfday_paid']);
            
            // optional: reindex array
            $leaveTypes = array_values($leaveTypes);
        }

          
        // Default value
       $paid_leave_remaining = 0;


        // Fetch pending paid leave from leave_trackers table
        $leaveTracker = LeaveTracker::where('employee_id', $employee->id)->first();

   
        // If record exists then assign pending column value
        if ($leaveTracker) {
            $paid_leave_remaining = $leaveTracker->balance ?? 0;
        }


         if (
            Carbon::parse($employee->confirmed_at)->format('Y-m') === now()->format('Y-m')
        ) {
            $paid_leave_remaining = $leaveTracker->balance ?? 0;
        }

           $paid_leave_remaining;
        //  Hide paid leave if balance finished
        if ($paid_leave_remaining <= 0 ) {

            $leaveTypes = array_diff($leaveTypes, ['paid','halfday_paid']);
            $leaveTypes = array_values($leaveTypes);
        }


        $leaves = Leave::where('employee_id', $employee->id)
            ->with('approver')
            ->latest()
            ->paginate(20);


            

        return view('staffadmin.leaves.index', compact('leaves', 'leaveTypes', 'employee' ,'paid_leave_remaining',  'modulePermission'));
    }

    /**
     * Submit a new leave application
     */
    public function apply(Request $request)
    {
         if (!$this->checkPermission('add')) {
            abort(403, 'Unauthorized access.');
        }
        // return $request->all();
        $validated = $request->validate([
            'type' => 'required|in:casual,sick,privilege,medical,unpaid,compensate,paid,halfday_paid,halfday_unpaid',
            'from_date' => 'required|date',
            'to_date' => 'required|date|after_or_equal:from_date',
            'reason' => 'required|string|max:1000',
        ]);

        $user = auth()->user();
        $employee = Employee::find(session('employee_id'));
        
        if (!$employee) {
            if ($user->email) {
                $employee = Employee::where('email', $user->email)->first();
            }
            
            if (!$employee && $user->employee_code) {
                $employee = Employee::where('employee_code', $user->employee_code)->first();
            }
        }

        if (!$employee) {
            return back()->withErrors(['error' => 'No employee record found for your account. Please contact HR to create your employee profile.']);
        }
        
            session(['employee_id' => $employee->id]);

            $from = \Carbon\Carbon::parse($validated['from_date']);
            $to = \Carbon\Carbon::parse($validated['to_date']);
            $days = $from->diffInDays($to) + 1;


           // Fetch pending paid leave from leave_trackers table
            $leaveTracker = LeaveTracker::where('employee_id', $employee->id)->first();

            $paid_leave_remaining = $leaveTracker->balance ?? 0;

            // ✅ First check sufficient balance
             if ($validated['type'] === 'paid' && $days > $paid_leave_remaining) {
                
                return back()->withErrors([
                    'leave_error' => 'You have not sufficient leave balance.'
                ])->withInput();
            }



              //  Paid leave limit check
                 $max_apply_leave = 3;

                if ($validated['type'] === 'paid' && $days > $max_apply_leave) {
                    return back()->withErrors([
                        'leave_error' => "You cannot apply more than {$max_apply_leave} paid leave days."
                    ])->withInput();
                }

                //  Existing confirmation month logic (as it is)


            //  Paid leave restriction (confirmation month block)
            if (in_array($validated['type'], ['paid','halfday_paid']) && !empty($employee->confirmed_at)) {
                $confirmMonth = \Carbon\Carbon::parse($employee->confirmed_at)->format('Y-m');
                $period = \Carbon\CarbonPeriod::create($validated['from_date'], $validated['to_date']);

                foreach ($period as $date) {
                    if ($date->format('Y-m') === $confirmMonth) {
                        return back()->withErrors([
                            'leave_error' => 'Paid leave cannot be applied in your confirmation month.'
                        ])->withInput();
                    }
                }
            }



       $leave =  Leave::create([
            'employee_id' => $employee->id,
            'type' => $validated['type'],
            'from_date' => $validated['from_date'],
            'to_date' => $validated['to_date'],
            'days' => $days,
            'reason' => $validated['reason'],
            'status' => 'pending',
        ]);

        $this->actionTrailRepository->storeActionTrail([
            'table_name'   => 'leaves',
            'reference_id' => $leave->id,
            'action'       => 'apply_leave',
        
            'details'      => $leave->toArray(),
        ]);

        return redirect()->route('staffadmin.leaves.index')
            ->with('success', 'Leave application submitted successfully.');
    }

    /**
     * Cancel a pending leave application
     */
    public function cancel(Leave $leave)
    {
       
        $user = auth()->user();
        $employee = Employee::find(session('employee_id'));
        
        if (!$employee) {
            if ($user->email) {
                $employee = Employee::where('email', $user->email)->first();
            }
        }
        
        // Verify the leave belongs to the logged-in employee
        if (!$employee || $leave->employee_id !== $employee->id) {
            abort(403, 'Unauthorized action.');
        }

        // Only allow cancellation of pending leaves
        if ($leave->status !== 'pending') {
            return back()->withErrors(['error' => 'Only pending leaves can be cancelled.']);
        }

        $oldData = $leave->toArray();
        $leave->update(['status' => 'cancelled']);
        $this->actionTrailRepository->storeActionTrail([
            'table_name'   => 'leaves',
            'reference_id' => $leave->id,
            'action'       => 'cancel_leave',
            'old_details'  => $oldData,
            'details'      => $leave->fresh()->toArray(),
        ]);

        return redirect()->route('staffadmin.leaves.index')
            ->with('success', 'Leave application cancelled successfully.');
    }
}
