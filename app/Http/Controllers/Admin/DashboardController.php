<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Attendance;
use App\Models\Leave;
use App\Models\Payroll;
use App\Models\Compliance;
use App\Models\Dispute;
use App\Models\TravelClaim;
use App\Models\Document;
use App\Models\TicketTrail;
use Illuminate\Support\Carbon;
use App\Repositories\Admin\ActionTrailRepositoryInterface;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard.
     */

    protected ActionTrailRepositoryInterface $actionTrailRepository;
    public function __construct(
    ActionTrailRepositoryInterface $actionTrailRepository
    ){
        $this->actionTrailRepository = $actionTrailRepository;
    }
    public function index(Request $request)
    {
        
        $tenantId = getTenantId();
       
        $totalEmployees = Employee::where('tenant_id', $tenantId)->count();
   
        $stats = [
            'total_employees' => $totalEmployees,

            'working_employees' => Employee::where('tenant_id', $tenantId)->whereIn('status', ['active', 'probation', 'notice_period'])->count(),
            'active_employees' => Employee::where('tenant_id', $tenantId)->where('status', 'active')->count(),
            'probation' => Employee::where('tenant_id', $tenantId)->where('status', 'probation')->count(),
            'notice_period' => Employee::where('tenant_id', $tenantId)->where('status', 'notice_period')->count(),
            'exited' => Employee::where('tenant_id', $tenantId)->where('status', 'exited')->count(),
            'on_probation' => Employee::where('tenant_id', $tenantId)->where('status', 'probation')->count(),
            'pending_leaves' => Leave::where('tenant_id', $tenantId)->where('status', 'pending')->count(),
            'pending_payroll' => Payroll::where('tenant_id', $tenantId)->where('status', 'pending')->count(),
            // Count employees who have at least one pending/unsigned compliance item
            'compliance_gaps' => Compliance::where('tenant_id', $tenantId)->where(function ($q) {
                $q->where('nda_signed', false)
                  ->orWhere('tnc_signed', false)
                  ->orWhere('rule_book_signed', false)
                  ->orWhere('travel_policy_signed', false)
                  ->orWhere('posh_completed', false)
                  ->orWhere('police_verification', false)
                  ->orWhere('bg_check_status', 'pending')
                  ->orWhereNull('bg_check_status');
            })->count(),
            'fully_onboarded' => Employee::whereNotNull('onboarding_completed_at')->where('tenant_id', $tenantId)->count(),
            'open_disputes' => Dispute::where('tenant_id', $tenantId)->where('status', 'open')->count(),
            'pending_onboarding' => Employee::where('tenant_id', $tenantId)->whereNull('onboarding_completed_at')->count(),
        ];

        // Probation reviews due in next 30 days
        $probation_due = Employee::where('status', 'probation')
            ->where('tenant_id', $tenantId)
            ->where('probation_end_date', '<=', now()->addDays(90))
            ->get();
        // Payroll deadline
        $payroll_deadline = now()->endOfMonth()->addDays(5);

        // Pending TA claims
        $pending_ta = TravelClaim::where('tenant_id', $tenantId)->where('status', 'pending')->get();

        // Fetch today's activities
        $today = now()->startOfDay();
        
        $todayLeaves = Leave::with('employee')->where('tenant_id', $tenantId)->where('created_at', '>=', $today)->latest()->get();
        $todayAttendances = Attendance::with('employee')->where('tenant_id', $tenantId)->where('created_at', '>=', $today)->latest()->get();
        $todayEmployees = Employee::where('tenant_id', $tenantId)->where('created_at', '>=', $today)->latest()->get();
        $today = Carbon::today();

        $today_birth_days = Employee::select(
            'full_name',
            'employee_code',
            'position',
            'department'
        )
        ->where('tenant_id', $tenantId)
        ->whereIn('status', ['active', 'probation', 'notice_period'])
        ->whereMonth('date_of_birth', $today->month)
        ->whereDay('date_of_birth', $today->day)
        ->get();
       
        $todayActivities = collect()
            ->merge($todayLeaves->map(fn($item) => (object)[
                'action' => "Leave applied ({$item->type})",
                'performed_at' => $item->created_at,
                'adminUser' => (object)['name' => $item->employee->full_name ?? 'Employee']
            ]))
            ->merge($todayAttendances->map(fn($item) => (object)[
                'action' => "Attendance marked ({$item->status})",
                'performed_at' => $item->created_at,
                'adminUser' => (object)['name' => $item->employee->full_name ?? 'Employee']
            ]))
            ->merge($todayEmployees->map(fn($item) => (object)[
                'action' => "New employee added: {$item->full_name}",
                'performed_at' => $item->created_at,
                'adminUser' => (object)['name' => 'HR']
            ]))
            ->sortByDesc('performed_at');

        if ($todayActivities->isNotEmpty()) {
            $recent_activities = $todayActivities;
        } else {
            
            $leaves = Leave::with([
                'employee' => function ($q) use ($tenantId) {
                    $q->where('tenant_id', $tenantId);
                }
            ])
                ->where('tenant_id', $tenantId)->latest()->take(10)->get();

            $attendances = Attendance::with([
                    'employee' => function ($q) use ($tenantId) {
                        $q->where('tenant_id', $tenantId);
                    }
                ])
                ->where('tenant_id', $tenantId)->latest()->take(10)->get();

            $employees = Employee::where('tenant_id', $tenantId)->latest()->take(10)->get();

            $tickettrails = TicketTrail::with([
                    'assignedEmployee' => function ($q) use ($tenantId) {
                        $q->where('tenant_id', $tenantId);
                    },
                    'ticket' => function ($q) use ($tenantId) {
                        $q->where('tenant_id', $tenantId);
                    },
                    'createdByName' => function ($q) use ($tenantId) {
                        $q->where('tenant_id', $tenantId);
                    }
                ])
                ->where('tenant_id', $tenantId)->latest()->take(10)->get();

            $recent_activities = collect()
                ->merge($leaves->map(fn($item) => (object)[
                    'action' => "Leave applied ({$item->type})",
                    'performed_at' => $item->created_at,
                    'adminUser' => (object)['name' => $item->employee->full_name ?? 'Employee']
                ]))
                ->merge($attendances->map(fn($item) => (object)[
                    'action' => "Attendance marked ({$item->status})",
                    'performed_at' => $item->created_at,
                    'adminUser' => (object)['name' => $item->employee->full_name ?? 'Employee']
                ]))
                ->merge($employees->map(fn($item) => (object)[
                    'action' => "New employee added: {$item->full_name}",
                    'performed_at' => $item->created_at,
                    'adminUser' => (object)['name' => 'HR']
                ]))
               ->merge($tickettrails->map(function ($item) {
                        $ticketNo = $item->ticket?->ticket_no ?? $item->ticket_id;

                        return (object) [
                            'action' => match ($item->status) {
                                'open' => "Ticket {$ticketNo} opened" .
                                    ($item->assignedEmployee
                                        ? " and assigned to {$item->assignedEmployee->full_name}"
                                        : ''),

                                'close' => "Ticket {$ticketNo} closed by " .
                                    ($item->createdByName->name ?? ''),

                                default => "Ticket {$ticketNo} updated" .
                                    ($item->assignedEmployee
                                        ? " and assigned to {$item->assignedEmployee->full_name}"
                                        : ''),
                            },

                            'performed_at' => $item->created_at,

                            'adminUser' => (object) [
                                'name' => ($item->createdByName->name ?? 'System') . ' - ' . match ($item->status) {
                                    'open' => 'Ticket opened',
                                    'close' => 'Ticket closed',
                                    default => 'Ticket updated',
                                }
                            ]
                        ];
                    }))
                ->sortByDesc('performed_at')
                ->take(10)
                ->values();
        }

        // Compliance health
        $compliance_health = [
            'nda' => [
                Compliance::where('nda_signed', true)->where('tenant_id', $tenantId)->count(),
                $totalEmployees
            ],
            'terms_conditions' => [
                Compliance::where('tnc_signed', true)->where('tenant_id', $tenantId)->count(),
                $totalEmployees
            ],
            'rule_book' => [
                Compliance::where('rule_book_signed', true)->where('tenant_id', $tenantId)->count(),
                $totalEmployees
            ],
            'travel_policy' => [
                Compliance::where('travel_policy_signed', true)->where('tenant_id', $tenantId)->count(),
                $totalEmployees
            ],
            'posh' => [
                Compliance::where('posh_completed', true)->where('tenant_id', $tenantId)->count(),
                $totalEmployees
            ],
            'police_verification' => [
                Compliance::where('police_verification', true)->where('tenant_id', $tenantId)->count(),
                $totalEmployees
            ],
        ];
         $documents = Document::with([
                'employee' => function ($q) use ($tenantId) {
                    $q->where('tenant_id', $tenantId);
                }
            ])
            ->where('tenant_id', $tenantId)
            ->where('status', 'uploaded')
            ->orderBy('updated_at', 'asc')
            ->get()
            ->groupBy('employee_id');

        $expired_probation_employees = Employee::where('status', 'probation')
            ->where('tenant_id', $tenantId)
            ->whereDate('probation_end_date', '<=', Carbon::today())
            ->orderBy('probation_end_date', 'asc')
            // ->limit(5)  
            ->get();

                

        return view('admin.dashboard', compact(
            'stats',
            'probation_due',
            'payroll_deadline',
            'pending_ta',
            'recent_activities',
            'compliance_health',
            'documents',
            'expired_probation_employees',
            'today_birth_days'
        ));
    }

    public function confirmProbation(Request $request, $id)
    { 
        $tenantId = getTenantId();
        try {
            $employee = Employee::where('tenant_id', $tenantId)->find($id);
            
            if($employee->status !== 'probation') {
                return response()->json([
                    'success' => false, 
                    'message' => 'Employee is not in probation status'
                ], 400);
            }
            $oldData = $employee->only([
                'status',
                'confirmed_at'
            ]);
            
            $employee->update([
                'status' => 'active',  
                'confirmed_at' => now(), 
                'updated_at' => now() 
            ]);

            $newData = $employee->only([
                'status',
                'confirmed_at'
            ]);

            $this->actionTrailRepository->storeActionTrail([
                    'table_name'   => 'employees',
                    'reference_id' => $employee->id,
                    'action'       => 'set_active',
                    'old_details'  => $oldData,
                    'details'      => $newData,
                ]);
            
    
            return response()->json([
                'success' => true, 
                'message' => 'Employee confirmed successfully',
                'data' => [
                    'id' => $employee->id,
                    'status' => $employee->status,
                    'confirmed_at' => $employee->confirmed_at // Will return full timestamp
                ]
            ]);
            
        } catch(\Exception $e) {
            return response()->json([
                'success' => false, 
                'message' => 'Failed to confirm employee: ' . $e->getMessage()
            ], 500);
        }
    }
}
