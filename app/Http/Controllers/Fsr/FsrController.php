<?php

namespace App\Http\Controllers\Fsr;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\fsr\FsrCustomerEmiPending;
use App\Models\fsr\FsrNotificationHistory;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use App\Repositories\Admin\CustomerRepositoryInterface;
use App\Repositories\Admin\ActionTrailRepositoryInterface;
use Illuminate\Support\Facades\DB;
use App\Models\fsr\FsrDayMessageReportCount;


class FsrController extends Controller
{

    protected $customerRepository;
    protected $actionTrailRepository;

    public function __construct(CustomerRepositoryInterface $customerRepository, ActionTrailRepositoryInterface $actionTrailRepository)
    {
        $this->customerRepository = $customerRepository;
        $this->actionTrailRepository = $actionTrailRepository;
    }
   

    public function dashboard()
    {
        $today = Carbon::today();
        $currentMonthStart = Carbon::now()->startOfMonth();
        $currentMonthEnd = Carbon::now()->endOfMonth();
        $lastMonthStart = Carbon::now()->subMonth()->startOfMonth();
        $lastMonthEnd = Carbon::now()->subMonth()->endOfMonth();

        // ===== Top Stats =====
       

        $totalPending = FsrCustomerEmiPending::where('emi_status', 'PENDING')->sum('emi_amount');
      
        $totalPendingCount = FsrCustomerEmiPending::where('emi_status', 'PENDING')->count();
        
        // Current Month Pending
        $totalPendingCurrentMonth = FsrCustomerEmiPending::where('emi_status', 'PENDING')
            ->whereBetween('emi_date', [$currentMonthStart, $currentMonthEnd])
            ->sum('emi_amount');
        
        $totalPendingCurrentMonthCount = FsrCustomerEmiPending::where('emi_status', 'PENDING')
            ->whereBetween('emi_date', [$currentMonthStart, $currentMonthEnd])
            ->count();


        $todayPending = FsrCustomerEmiPending::where('emi_status', 'PENDING')->whereDate('emi_date', $today)->sum('emi_amount');
        $todayPendingCount = FsrCustomerEmiPending::where('emi_status', 'PENDING')->whereDate('emi_date', $today)->count();
        
        // Last Month Pending
        $totalPendingLastMonth = FsrCustomerEmiPending::where('emi_status', 'PENDING')
            ->whereBetween('emi_date', [$lastMonthStart, $lastMonthEnd])
            ->sum('emi_amount');
        
        // Difference
        $pendingDifference = $totalPendingCurrentMonth - $totalPendingLastMonth;
        $isIncreased = $pendingDifference > 0;
        
        // Total Pending (for backward compatibility)
        // $totalPending = $totalPendingCurrentMonth;

        

        // Recovered this month (PAID status in current month)
        // $recoveredThisMonth = FsrCustomerEmiPending::where('emi_status', 'PAID')
        //     ->whereBetween('updated_at', [$currentMonthStart, $currentMonthEnd])
        //     ->sum('emi_amount');
        
        // $recoveredThisMonthCount = FsrCustomerEmiPending::where('emi_status', 'PAID')
        //     ->whereBetween('updated_at', [$currentMonthStart, $currentMonthEnd])
        //     ->count();
        
        // // Recovery Rate
        // $recoveryRate = $totalPortfolio > 0 ? round(($recoveredThisMonth / $totalPortfolio) * 100, 2) : 0;

        // ===== Overdue Buckets =====
        //Total
            // Current 
            // $totalCurrentCount = FsrCustomerEmiPending::where('emi_status', 'PENDING')
            //     ->count();

            // $totalCurrentAmount = FsrCustomerEmiPending::where('emi_status', 'PENDING')
            //     ->sum('emi_amount');

            // // Due in 3 Days
            // $totalDueIn3DaysCount = FsrCustomerEmiPending::where('emi_status', 'PENDING')
            //     ->whereBetween('emi_date', [Carbon::today(), Carbon::today()->addDays(3)])
            //     ->count();

            // $totalDueIn3DaysAmount = FsrCustomerEmiPending::where('emi_status', 'PENDING')
            //     ->whereBetween('emi_date', [Carbon::today(), Carbon::today()->addDays(3)])
            //     ->sum('emi_amount');

            // // Overdue 5 Days
            // $totalOverdue5DaysCount = FsrCustomerEmiPending::where('emi_status', 'PENDING')
            //     ->whereDate('emi_date', '<=', Carbon::today()->subDays(5))
            //     ->count();

            // $totalOverdue5DaysAmount = FsrCustomerEmiPending::where('emi_status', 'PENDING')
            //     ->whereDate('emi_date', '<=', Carbon::today()->subDays(5))
            //     ->sum('emi_amount');

            // // 1-30 OD
            // $totalOd1to30Count = FsrCustomerEmiPending::where('emi_status', 'PENDING')
            //     ->whereBetween('emi_date', [Carbon::today()->subDays(30), Carbon::today()->subDays(6)])
            //     ->count();

            // $totalOd1to30Amount = FsrCustomerEmiPending::where('emi_status', 'PENDING')
            //     ->whereBetween('emi_date', [Carbon::today()->subDays(30), Carbon::today()->subDays(6)])
            //     ->sum('emi_amount');

            // // 30+
            // $totalDefaulted30Count = FsrCustomerEmiPending::where('emi_status', 'PENDING')
            //     ->whereDate('emi_date', '<=', Carbon::today()->subDays(30))
            //     ->count();

            // $totalDefaulted30Amount = FsrCustomerEmiPending::where('emi_status', 'PENDING')
            //     ->whereDate('emi_date', '<=', Carbon::today()->subDays(30))
            //     ->sum('emi_amount');




                // ================= CURRENT MONTH OVERDUE BUCKETS =================

                    // // Current (Current Month)
                    // $currentMonthCurrentCount = FsrCustomerEmiPending::where('emi_status', 'PENDING')
                    //     ->whereBetween('emi_date', [$currentMonthStart, $currentMonthEnd])
                    //      ->whereDate('emi_date', '>=', $today)
                    //     ->count();

                    // $currentMonthCurrentAmount = FsrCustomerEmiPending::where('emi_status', 'PENDING')
                    //     ->whereBetween('emi_date', [$currentMonthStart, $currentMonthEnd])
                    //  ->whereDate('emi_date', '>=', $today)
                    //     ->sum('emi_amount');


                    // // Due in 3 Days (Current Month)
                    // $currentMonthDueIn3DaysCount = FsrCustomerEmiPending::where('emi_status', 'PENDING')
                    //     ->whereBetween('emi_date', [$today, Carbon::now()->addDays(3)])
                    //     ->whereBetween('emi_date', [$currentMonthStart, $currentMonthEnd])
                    //     ->count();

                    // $currentMonthDueIn3DaysAmount = FsrCustomerEmiPending::where('emi_status', 'PENDING')
                    //     ->whereBetween('emi_date', [$today, Carbon::now()->addDays(3)])
                    //     ->whereBetween('emi_date', [$currentMonthStart, $currentMonthEnd])
                    //     ->sum('emi_amount');


                    // // Overdue 5 Days (Current Month)
                    // $currentMonthOverdue5DaysCount = FsrCustomerEmiPending::where('emi_status', 'PENDING')
                    //     ->whereBetween('emi_date', [$currentMonthStart, $currentMonthEnd])
                    //     ->whereDate('emi_date', '<=', Carbon::now()->subDays(5))
                    //     ->count();

                    // $currentMonthOverdue5DaysAmount = FsrCustomerEmiPending::where('emi_status', 'PENDING')
                    //     ->whereBetween('emi_date', [$currentMonthStart, $currentMonthEnd])
                    //     ->whereDate('emi_date', '<=', Carbon::now()->subDays(5))
                    //     ->sum('emi_amount');


                    // // 1–30 Days OD (Current Month)
                    // $currentMonthOd1to30Count = FsrCustomerEmiPending::where('emi_status', 'PENDING')
                    //     ->whereBetween('emi_date', [$currentMonthStart, $currentMonthEnd])
                    //     ->whereBetween('emi_date', [Carbon::now()->subDays(30), Carbon::now()->subDays(6)])
                    //     ->count();

                    // $currentMonthOd1to30Amount = FsrCustomerEmiPending::where('emi_status', 'PENDING')
                    //     ->whereBetween('emi_date', [$currentMonthStart, $currentMonthEnd])
                    //     ->whereBetween('emi_date', [Carbon::now()->subDays(30), Carbon::now()->subDays(6)])
                    //     ->sum('emi_amount');


                    // // Defaulted 30+ (Current Month)
                    // $currentMonthDefaulted30Count = FsrCustomerEmiPending::where('emi_status', 'PENDING')
                    //     ->whereBetween('emi_date', [$currentMonthStart, $currentMonthEnd])
                    //     ->whereDate('emi_date', '<=', Carbon::now()->subDays(30))
                    //     ->count();

                    // $currentMonthDefaulted30Amount = FsrCustomerEmiPending::where('emi_status', 'PENDING')
                    //     ->whereBetween('emi_date', [$currentMonthStart, $currentMonthEnd])
                    //     ->whereDate('emi_date', '<=', Carbon::now()->subDays(30))
                    //     ->sum('emi_amount');



                // Current (EMI date is today or future)
                $currentCount = FsrCustomerEmiPending::where('emi_status', 'PENDING')
                     ->whereDate('emi_date', '>=', $today)
                    ->count();
                
                $currentAmount = FsrCustomerEmiPending::where('emi_status', 'PENDING')
                     ->whereDate('emi_date', '>=', $today)
                    ->sum('emi_amount');

                // Due in 3 days
                $dueIn3DaysCount = FsrCustomerEmiPending::where('emi_status', 'PENDING')
                    ->whereBetween('emi_date', [$today, Carbon::now()->addDays(3)])
                    ->count();
        
                $dueIn3DaysAmount = FsrCustomerEmiPending::where('emi_status', 'PENDING')
                    ->whereBetween('emi_date', [$today, Carbon::now()->addDays(3)])
                    ->sum('emi_amount');

                // Overdue 5 days (emi_date is 5 or more days ago)
                $overdue5DaysCount = FsrCustomerEmiPending::where('emi_status', 'PENDING')
                    ->whereDate('emi_date', '<=', Carbon::now()->subDays(5))
                    ->count();
        
                $overdue5DaysAmount = FsrCustomerEmiPending::where('emi_status', 'PENDING')
                    ->whereDate('emi_date', '<=', Carbon::now()->subDays(5))
                    ->sum('emi_amount');

                // 1-30 days OD
                $od1to30Count = FsrCustomerEmiPending::where('emi_status', 'PENDING')
                    ->whereBetween('emi_date', [Carbon::now()->subDays(30), Carbon::now()->subDays(6)])
                    ->count();
        
                $od1to30Amount = FsrCustomerEmiPending::where('emi_status', 'PENDING')
                    ->whereBetween('emi_date', [Carbon::now()->subDays(30), Carbon::now()->subDays(6)])
                    ->sum('emi_amount');

                // 90+ days OD (Defaulted)
                $defaulted30Count = FsrCustomerEmiPending::where('emi_status', 'PENDING')
                    ->whereDate('emi_date', '<=', Carbon::now()->subDays(30))
                    ->count();
                
                $defaulted30Amount = FsrCustomerEmiPending::where('emi_status', 'PENDING')
                    ->whereDate('emi_date', '<=', Carbon::now()->subDays(30))
                    ->sum('emi_amount');

        // ===== Due in Next 7 Days =====
        $dueInNext7Days = FsrCustomerEmiPending::where('emi_status', 'PENDING')
            ->whereBetween('emi_date', [$today, Carbon::now()->addDays(7)])
            ->orderBy('emi_date', 'asc')
            ->limit(5)
            ->get();
        
        $dueInNext7DaysCount = $dueInNext7Days->count();

        // ===== Recent Payments =====
        $recentPayments = FsrCustomerEmiPending::where('emi_status', 'PAID')
            ->whereBetween('updated_at', [Carbon::now()->subDays(7), $today])
            ->orderBy('updated_at', 'desc')
            ->limit(5)
            ->get();

        // ===== WhatsApp Activity Today =====
        $reminder3DaySent = FsrNotificationHistory::where('notification_type', 'fsrscore_before_due_date_new')
            ->where('status', 'sent')
            ->count();

        $dueTodayAlerts = FsrNotificationHistory::where('notification_type', 'fsrscore_due_today_reminder')
            ->where('status', 'sent')
            ->count();

        $overdue5DaySent = FsrNotificationHistory::where('notification_type', 'fsrscore_emi_overdue_5_days')
            ->where('status', 'sent')
            ->count();

        /*$finalNoticesSent = FsrNotificationHistory::whereDate('created_at', $today)
            ->where('notification_type', 'like', '%final%')
            ->where('status', 'sent')
            ->count();*/

        $finalNoticesSent = FsrNotificationHistory::where('status', 'sent')->count();
        $totalFailed= FsrNotificationHistory::where('status', 'failed')->count();

        // =====Portfolio total today month =====
          $totalPortfolio = FsrCustomerEmiPending::sum('emi_amount');
            $activeLoans = FsrCustomerEmiPending::count();

            $currentMonthPortfolio = FsrCustomerEmiPending::whereBetween('emi_date', [
                $currentMonthStart,
                $currentMonthEnd
            ])->sum('emi_amount');

            $currentMonthActiveLoans = FsrCustomerEmiPending::whereBetween('emi_date', [
                $currentMonthStart,
                $currentMonthEnd
            ])->count();

            $todayPortfolio = FsrCustomerEmiPending::whereDate('emi_date', $today)->sum('emi_amount');

            $todayActiveLoans = FsrCustomerEmiPending::whereDate('emi_date', $today)->count();

          //============= Total Recovered
            $totalRecovered = FsrCustomerEmiPending::where('emi_status', 'PAID')->sum('emi_amount');

            $totalRecoveredCount = FsrCustomerEmiPending::where('emi_status', 'PAID')->count();
              
            //============,month
            $recoveredThisMonth = FsrCustomerEmiPending::where('emi_status', 'PAID')
                ->whereBetween('updated_at', [$currentMonthStart, $currentMonthEnd])
                ->sum('emi_amount');

            $recoveredThisMonthCount = FsrCustomerEmiPending::where('emi_status', 'PAID')
                ->whereBetween('updated_at', [$currentMonthStart, $currentMonthEnd])
                ->count();

            //=============== today 
            $todayRecovered = FsrCustomerEmiPending::where('emi_status', 'PAID')
                    ->whereDate('updated_at', $today)
                    ->sum('emi_amount');

            $todayRecoveredCount = FsrCustomerEmiPending::where('emi_status', 'PAID')
                    ->whereDate('updated_at', $today)
                    ->count();

         
            // ========= Recovery Rate
            $totalRecoveryRate = $totalPortfolio > 0 ? round(($totalRecovered / $totalPortfolio) * 100, 2) : 0;
            $currentMonthRecoveryRate = $currentMonthPortfolio > 0 ? round(($recoveredThisMonth / $currentMonthPortfolio) * 100, 2) : 0;
            $todayRecoveryRate = $todayPortfolio > 0 ? round(($todayRecovered / $todayPortfolio) * 100, 2) : 0;


        return view('superadmin.fsr.dashboard', compact(
            // Top Stats
            'totalPending',
            'totalPendingCount',
            'todayPending',
            'todayPendingCount',
            'totalPendingCurrentMonth',
            'totalPendingCurrentMonthCount',
            'totalPendingLastMonth',
            'pendingDifference',
            'isIncreased',
            'totalFailed',
            
            // Overdue Buckets
            // 'totalCurrentCount', 
            // 'totalCurrentAmount',
            // 'totalDueIn3DaysCount',
            // 'totalDueIn3DaysAmount',
            // 'totalOverdue5DaysCount',
            // 'totalOverdue5DaysAmount',
            // 'totalOd1to30Count',
            // 'totalOd1to30Amount',
            // 'totalDefaulted30Count',
            // 'totalDefaulted30Amount',

            // 'currentMonthCurrentCount',
            // 'currentMonthCurrentAmount',

            // 'currentMonthDueIn3DaysCount',
            // 'currentMonthDueIn3DaysAmount',

            // 'currentMonthOverdue5DaysCount',
            // 'currentMonthOverdue5DaysAmount',

            // 'currentMonthOd1to30Count',
            // 'currentMonthOd1to30Amount',

            // 'currentMonthDefaulted30Count',
            // 'currentMonthDefaulted30Amount',

            'currentCount',
            'currentAmount',
            'dueIn3DaysCount',
            'dueIn3DaysAmount',
            'overdue5DaysCount',
            'overdue5DaysAmount',
            'od1to30Count',
            'od1to30Amount',
            'defaulted30Count',
            'defaulted30Amount',
            
            // Tables
            'dueInNext7Days',
            'dueInNext7DaysCount',
            'recentPayments',
            
            // WhatsApp Activity
            'reminder3DaySent',
            'dueTodayAlerts',
            'overdue5DaySent',
            'finalNoticesSent',

            //Portfolio
            'totalPortfolio',
            'activeLoans',
            'currentMonthPortfolio',
            'currentMonthActiveLoans',
            'todayPortfolio',
            'todayActiveLoans',

            // Total Recovered
            'totalRecovered',
            'totalRecoveredCount',
            'recoveredThisMonth',
            'recoveredThisMonthCount',
            'todayRecovered',
            'todayRecoveredCount',
            
            //RecoveryRate
            'totalRecoveryRate',
            'currentMonthRecoveryRate',
            'todayRecoveryRate',
          

        ));
    }

    /**
     * Customers List Page
     */
    // public function customers(Request $request)
    // {
    //      if ($request->ajax()) {
    //         //, 'from_date', 'to_date'
    //         $filters = $request->only(['search', 'status']);
    //         $sortBy = $request->get('sort_by', 'created_at');
    //         $sortDir = $request->get('sort_dir', 'desc');

    //         $clients = $this->customerRepository->paginate(20, $filters, $sortBy, $sortDir);

    //         return response()->json($clients);
    //     }
    //     $customers = FsrCustomerEmiPending::limit(20)
    //     ->get();
    //     return view('superadmin.fsr.customers.customers', compact('customers'));
    // }


     
    public function customers(Request $request)
    {
        $query = FsrCustomerEmiPending::query();

        // Search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('customer_name', 'like', '%' . $search . '%')
                ->orWhere('mobile', 'like', '%' . $search . '%')
                ->orWhere('imei1', 'like', '%' . $search . '%')
                ->orWhere('email', 'like', '%' . $search . '%');
            });
        }

        // Status filter (Pending / Confirmed)
        if ($request->filled('status')) {
            $query->where('emi_status', $request->status);
        }

        // ✅ FIXED Reminder filter (1 = sent, 0 = not sent)
        if ($request->filled('reminder')) {
            if ($request->reminder === 'pending') {

                $query->where('reminder_1', 0)
                    ->where('reminder_2', 0)
                    ->where('reminder_3', 0);
                
            } elseif ($request->reminder === 'reminder1') {
                $query->where('reminder_1', 1);
                
                    
            } elseif ($request->reminder === 'reminder2') {
  
                $query->where('reminder_2', 1);
                    
                    
            } elseif ($request->reminder === 'reminder3') {
     
                $query->where('reminder_3', 1);
            }elseif ($request->reminder === 'reminder3') {
     
                $query->where('reminder_3', 1);
            }elseif ($request->reminder === 'allsend') {
                $query->where(function($q) {
                    $q->where('reminder_1', 1)
                      ->Where('reminder_2', 1)
                      ->Where('reminder_3', 1);
                });
            }
        }

        // EMI Date From filter
        if ($request->filled('emi_date_from')) {
            $query->whereDate('emi_date', '>=', $request->emi_date_from);
        }

        // EMI Date To filter
        if ($request->filled('emi_date_to')) {
            $query->whereDate('emi_date', '<=', $request->emi_date_to);
        }

        if ($request->filled('emi_month')) {
            $query->whereMonth('emi_date', $request->emi_month);
        }

        if ($request->filled('emi_year')) {
            $query->whereYear('emi_date', $request->emi_year);
        }

        if ($request->filled('reminder_date')) {

            $today = Carbon::today();

            if ($request->reminder_date === 'reminder1') {

                // EMI due after 3 days
                $query->whereDate('emi_date', $today->copy()->addDays(3));

            } elseif ($request->reminder_date === 'reminder2') {

                // EMI due today
                $query->whereDate('emi_date', $today);

            } elseif ($request->reminder_date === 'reminder3') {

                // EMI overdue by 5 days
                $query->whereDate('emi_date', $today->copy()->subDays(4));

            } elseif ($request->reminder_date === 'all_message_send') {

                // EMI overdue by 5 days
                $query->where(function ($q) use ($today) {
                        $q->whereDate('emi_date', $today)
                        ->orWhereDate('emi_date', $today->copy()->addDays(3))
                        ->orWhereDate('emi_date', $today->copy()->subDays(4));
                });

            }
        }

        // Sort
        $today = Carbon::today();
        // $threedaybeforeCustomersTotal = (clone $query) ->whereBetween('emi_date', [$today, Carbon::now()->addDays(3)])->count();
        // $threedaybeforeCustomersTotalEmiAmount = (clone $query) ->whereBetween('emi_date', [$today, Carbon::now()->addDays(3)])->sum('emi_amount');

        // $todaytotalCustomersTotal = (clone $query)->whereDate('emi_date', '>=', $today)->count();
        // $todaytotalCustomersTotalEmiAmount = (clone $query) ->whereDate('emi_date', '>=', $today)->sum('emi_amount');

        // $fiveDayOverdueCustomersTotal = (clone $query)->whereDate('emi_date', '<=', Carbon::now()->subDays(5))->count();
        // $fiveDayOverdueCustomersTotalEmiAmount = (clone $query)->whereDate('emi_date', '<=', Carbon::now()->subDays(5))->sum('emi_amount');

        // $totalCustomers = (clone $query)->count();
        // $totalEmiAmount = (clone $query)->sum('emi_amount');

        $threedaybeforeCustomersTotal = 0;
        $threedaybeforeCustomersTotalEmiAmount = 0;

        $todaytotalCustomersTotal =0;
        $todaytotalCustomersTotalEmiAmount = 0;

        $fiveDayOverdueCustomersTotal = 0;
        $fiveDayOverdueCustomersTotalEmiAmount = 0;

        $totalCustomers = (clone $query)->count();
        $totalEmiAmount = (clone $query)->sum('emi_amount');

        $query->orderBy('id', 'desc');
        $perPage = $request->get('per_page', 20);
        // Paginate
        $customers = $query->paginate($perPage)->appends($request->query());
                $customerIds = $customers->pluck('id');

        $notifications = FsrNotificationHistory::whereIn('reference_id', $customerIds)
            ->whereIn('notification_type', [
                'fsrscore_before_due_date_new',
                'fsrscore_due_today_reminder',
                'fsrscore_emi_overdue_5_days'
            ])
            ->orderByDesc('id')
            ->get()
            ->groupBy(function ($item) {
                return $item->reference_id . '_' . $item->notification_type;
            });

        foreach ($customers as $customer) {
            $customer->notif1 = optional($notifications->get($customer->id.'_fsrscore_before_due_date_new'))->first();
            $customer->notif2 = optional($notifications->get($customer->id.'_fsrscore_due_today_reminder'))->first();
            $customer->notif3 = optional($notifications->get($customer->id.'_fsrscore_emi_overdue_5_days'))->first();
        }

        // AJAX request
        if ($request->ajax()) {
            return response()->json([
                'data' => $customers->items(),
                'pagination' => [
                    'total' => $customers->total(),
                    'per_page' => $customers->perPage(),
                    'current_page' => $customers->currentPage(),
                    'last_page' => $customers->lastPage(),
                ]
            ]);
        }
        // echo "<pre>";
        // print_r($customers);
        // die;

        // $totalCustomers = FsrCustomerEmiPending::count();
        return view('superadmin.fsr.customers.customers', compact('customers', 'totalCustomers', 'totalEmiAmount',
            'threedaybeforeCustomersTotal', 'threedaybeforeCustomersTotalEmiAmount',
            'todaytotalCustomersTotal', 'todaytotalCustomersTotalEmiAmount',
            'fiveDayOverdueCustomersTotal', 'fiveDayOverdueCustomersTotalEmiAmount'
        ));
    }

    public function getCustomerNotifications($customerId)
    {
        try {
            // Customer fetch karein
            $customer = FsrCustomerEmiPending::findOrFail($customerId);

            // All notifications fetch karein - saari entries
            $notifications = DB::table('fsr_notification_histories')
                ->where('reference_id', $customer->id)
                ->orderBy('created_at', 'desc')
                ->get()
                ->map(function($notif) {
                    // Notification type ko readable reminder type me convert karein
                    $reminderType = 'Unknown';
                    $reminderNumber = 0;
                    
                    if ($notif->notification_type === 'fsrscore_before_due_date_new') {
                        $reminderType = 'Before Due Date';
                        $reminderNumber = 1;
                    } elseif ($notif->notification_type === 'fsrscore_due_today_reminder') {
                        $reminderType = 'Due Today';
                        $reminderNumber = 2;
                    } elseif ($notif->notification_type === 'fsrscore_emi_overdue_5_days') {
                        $reminderType = 'Overdue 5 Days';
                        $reminderNumber = 3;
                    }
                    
                    $notif->reminder_type = $reminderType;
                    $notif->reminder_number = $reminderNumber;
                    
                    return $notif;
                });

            // Stats calculate karein
            $stats = [
                'total' => $notifications->count(),
                'reminder1_count' => $notifications->where('reminder_number', 1)->count(),
                'reminder2_count' => $notifications->where('reminder_number', 2)->count(),
                'reminder3_count' => $notifications->where('reminder_number', 3)->count(),
            ];

            return response()->json([
                'success' => true,
                'customer' => $customer,
                'notifications' => $notifications,
                'stats' => $stats
            ]);

        } catch (\Exception $e) {
            Log::error('Notification fetch failed', [
                'customer_id' => $customerId,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Customer not found'
            ], 404);
        }
    }

    /**
     * Customer Details Page
     */
    public function details()
    {
        return view('superadmin.fsr.customers.details');
    }

    /**
     * WhatsApp Page
     */
    public function whatsapp()
    {
        return view('superadmin.fsr.whatsapp.whatsapp');
    }

    /**
     * Recovery Log Page
     */
    public function recoverylog()
    {
        return view('superadmin.fsr.recoverylog.index');
    }

       /*** send Log Page*/

    public function sendlog(Request $request)
    {
        try {

            $query = FsrNotificationHistory::leftJoin(
                    'fsr_customer_emi_pendings',
                    'fsr_notification_histories.reference_id',
                    '=',
                    'fsr_customer_emi_pendings.id'
                )
                ->select(
                    'fsr_notification_histories.*',
                    'fsr_customer_emi_pendings.customer_name',
                    'fsr_customer_emi_pendings.mobile',
                    'fsr_customer_emi_pendings.email',
                    'fsr_customer_emi_pendings.emi_amount'
                );

            /*
            |--------------------------------------------------------------------------
            | Default Current Month
            |--------------------------------------------------------------------------
            */

            if (
                !$request->filled('month') &&
                !$request->filled('from_date') &&
                !$request->filled('to_date')
            ) {

                $query->whereMonth(
                    'fsr_notification_histories.created_at',
                    now()->month
                );

                $query->whereYear(
                    'fsr_notification_histories.created_at',
                    now()->year
                );
            }
            $query->where('notification_type', '!=', 'otp');
            /*
            |--------------------------------------------------------------------------
            | Month Filter
            |--------------------------------------------------------------------------
            */

            if ($request->filled('month')) {

                $query->whereMonth(
                    'fsr_notification_histories.created_at',
                    $request->month
                );

                $query->whereYear(
                    'fsr_notification_histories.created_at',
                    now()->year
                );
            }

            /*
            |--------------------------------------------------------------------------
            | Search
            |--------------------------------------------------------------------------
            */

            if ($request->filled('search')) {

                $search = trim($request->search);

                $query->where(function ($q) use ($search) {

                    $q->where('fsr_customer_emi_pendings.customer_name', 'like', "%{$search}%")
                        ->orWhere('fsr_customer_emi_pendings.mobile', 'like', "%{$search}%")
                        ->orWhere('fsr_customer_emi_pendings.email', 'like', "%{$search}%")
                        ->orWhere('fsr_customer_emi_pendings.emi_amount', 'like', "%{$search}%")
                        ->orWhere('fsr_notification_histories.send_to', 'like', "%{$search}%")
                        ->orWhere('fsr_notification_histories.whatsapp_type', 'like', "%{$search}%")
                        ->orWhere('fsr_notification_histories.notification_type', 'like', "%{$search}%")
                        ->orWhere('fsr_notification_histories.type', 'like', "%{$search}%")
                        ->orWhere('fsr_notification_histories.status', 'like', "%{$search}%");
                });
            }

            /*
            |--------------------------------------------------------------------------
            | Status
            |--------------------------------------------------------------------------
            */

            if ($request->filled('status')) {

                $query->where(
                    'fsr_notification_histories.status',
                    $request->status
                );
            }

            /*
            |--------------------------------------------------------------------------
            | Date Filter
            |--------------------------------------------------------------------------
            */

            if ($request->filled('from_date')) {

                $query->whereDate(
                    'fsr_notification_histories.created_at',
                    '>=',
                    $request->from_date
                );
            }

            if ($request->filled('to_date')) {

                $query->whereDate(
                    'fsr_notification_histories.created_at',
                    '<=',
                    $request->to_date
                );
            }

            /*
            |--------------------------------------------------------------------------
            | Reminder Filter
            |--------------------------------------------------------------------------
            */

            if ($request->filled('reminder')) {

                if ($request->reminder === 'reminder1') {

                    $query->where(
                        'fsr_notification_histories.notification_type',
                        'fsrscore_before_due_date_new'
                    );

                } elseif ($request->reminder === 'reminder2') {

                    $query->where(
                        'fsr_notification_histories.notification_type',
                        'fsrscore_due_today_reminder'
                    );

                } elseif ($request->reminder === 'reminder3') {

                    $query->where(
                        'fsr_notification_histories.notification_type',
                        'fsrscore_emi_overdue_5_days'
                    );

                }
            }

            /*
            |--------------------------------------------------------------------------
            | Counts
            |--------------------------------------------------------------------------
            */

            $totalCount = (clone $query)->count();

            $sentCount = (clone $query)
                ->where('fsr_notification_histories.status', 'sent')
                ->count();

            $failedCount = (clone $query)
                ->where('fsr_notification_histories.status', 'failed')
                ->count();

            /*
            |--------------------------------------------------------------------------
            | Pagination
            |--------------------------------------------------------------------------
            */

            $perPage = $request->get('per_page', 20);

            $logs = $query
                ->orderBy('fsr_notification_histories.created_at', 'desc')
                ->paginate($perPage)
                ->appends($request->query());

            return view(
                'superadmin.fsr.sendlog.index',
                compact(
                    'logs',
                    'totalCount',
                    'sentCount',
                    'failedCount'
                )
            );

        } catch (\Exception $e) {

            Log::error($e);

            return back()->with('error', $e->getMessage());
        }
    }

    // **************send history report******************
   public function sendReport(Request $request)
    {
        // Get initial data for first load
        $reports = FsrDayMessageReportCount::orderBy('date', 'desc')
            ->paginate(20);

        return view('superadmin.fsr.sendreport.report', compact('reports'));
    }

    /**
     * AJAX: Load Report Data (Auto-refresh)
     */
    // public function loadReportData(Request $request)
    // {
    //     try {
    //         $query = FsrDayMessageReportCount::query();

    //         // Date filter
    //         if ($request->filled('date_from')) {
    //             $query->whereDate('date', '>=', $request->date_from);
    //         }

    //         if ($request->filled('date_to')) {
    //             $query->whereDate('date', '<=', $request->date_to);
    //         }

    //         // Month filter
    //         if ($request->filled('month')) {
    //             $query->whereMonth('date', $request->month);
    //         }

    //         // Year filter
    //         if ($request->filled('year')) {
    //             $query->whereYear('date', $request->year);
    //         }

    //         // Status filter
    //         if ($request->filled('status')) {
    //             $query->where('status', $request->status);
    //         }

    //         // Get paginated data
    //         $perPage = $request->get('per_page', 20);
    //         $reports = $query->orderBy('date', 'desc')->paginate($perPage);

    //         // Calculate totals
    //         $totalMessages = (clone $query)->sum('total_message');
    //         $totalSent = (clone $query)->sum('sent_message');
    //         $totalFailed = (clone $query)->sum('failed_message');
    //         $totalBefore = (clone $query)->sum('before_message');
    //         $totalToday = (clone $query)->sum('today_message');
    //         $totalAfter = (clone $query)->sum('after_message');
    //         // if ($totalMessages != $totalSent) { }
            
    //             $notificationStats = $this->updateNotificationMessage();
    //             if($notificationStats){
    //                 $UpdatetotalSent = $notificationStats['sendt_message'];
    //                 $UpdatetotalFailed = $notificationStats['failed_message'];
    //                 $currentDate     = now()->toDateString();

    //                 $reportCount = FsrDayMessageReportCount::updateOrCreate(
    //                     ['date' => $currentDate],
    //                     [
    //                         'sent_message'   => $UpdatetotalSent,
    //                         'failed_message' => $UpdatetotalFailed,
    //                     ]
    //                 );
    //             }
            

           

    //         return response()->json([
    //             'success' => true,
    //             'reports' => $reports->items(),
    //             'pagination' => [
    //                 'current_page' => $reports->currentPage(),
    //                 'last_page' => $reports->lastPage(),
    //                 'per_page' => $reports->perPage(),
    //                 'total' => $reports->total(),
    //             ],
    //             'totals' => [
    //                 'messages' => $totalMessages,
    //                 'sent' => $totalSent,
    //                 'failed' => $totalFailed,
    //                 'before' => $totalBefore,
    //                 'today' => $totalToday,
    //                 'after' => $totalAfter,
    //             ],
    //             'timestamp' => now()->format('H:i:s')
    //         ]);

    //     } catch (\Exception $e) {
    //         Log::error('Report data load failed', ['error' => $e->getMessage()]);
            
    //         return response()->json([
    //             'success' => false,
    //             'message' => 'Failed to load data'
    //         ], 500);
    //     }
    // }

    //*********new chagne for repeat messages start  
    public function loadReportData(Request $request)
    {
        try {
            $query = FsrDayMessageReportCount::query();

            // Date filter
            if ($request->filled('date_from')) {
                $query->whereDate('date', '>=', $request->date_from);
            }

            if ($request->filled('date_to')) {
                $query->whereDate('date', '<=', $request->date_to);
            }

            // Month filter
            if ($request->filled('month')) {
                $query->whereMonth('date', $request->month);
            }

            // Year filter
            if ($request->filled('year')) {
                $query->whereYear('date', $request->year);
            }

            // Status filter
            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }

            // Get paginated data
            $perPage = $request->get('per_page', 20);
            $reports = $query->orderBy('date', 'desc')->paginate($perPage);

            // Calculate totals
            $totalMessages = (clone $query)->sum('total_message');
            $totalSent = (clone $query)->sum('sent_message');
            $totalFailed = (clone $query)->sum('failed_message');
            $totalBefore = (clone $query)->sum('before_message');
            $totalToday = (clone $query)->sum('today_message');
            $totalAfter = (clone $query)->sum('after_message');

            // Update sent/failed counts if mismatch
            if ($totalMessages != $totalSent) {
                $notificationStats = $this->updateNotificationMessage();
                if ($notificationStats) {
                    $currentDate = now()->toDateString();
                    FsrDayMessageReportCount::updateOrCreate(
                        ['date' => $currentDate],
                        [
                            'sent_message' => $notificationStats['sendt_message'],
                            'failed_message' => $notificationStats['failed_message'],
                        ]
                    );
                    $totalSent = $notificationStats['sendt_message'];
                    $totalFailed = $notificationStats['failed_message'];
                }
            }

            // ✅ NEW: Calculate repeat message count for date range
            $repeatCount = $this->getRepeatMessageCount($request);

            return response()->json([
                'success' => true,
                'reports' => $reports->items(),
                'pagination' => [
                    'current_page' => $reports->currentPage(),
                    'last_page' => $reports->lastPage(),
                    'per_page' => $reports->perPage(),
                    'total' => $reports->total(),
                ],
                'totals' => [
                    'messages' => $totalMessages,
                    'sent' => $totalSent,
                    'failed' => $totalFailed,
                    'before' => $totalBefore,
                    'today' => $totalToday,
                    'after' => $totalAfter,
                    'repeat' => $repeatCount, // ✅ NEW
                ],
                'timestamp' => now()->format('H:i:s')
            ]);

        } catch (\Exception $e) {
            Log::error('Report data load failed', ['error' => $e->getMessage()]);
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to load data'
            ], 500);
        }
    }

    //   NEW: Get Repeat Message Count
    
    private function getRepeatMessageCount($request)
    {
        $query = FsrNotificationHistory::query();

        // Date filters apply karein
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        if ($request->filled('month')) {
            $query->whereMonth('created_at', $request->month);
        }
        if ($request->filled('year')) {
            $query->whereYear('created_at', $request->year);
        }

        // Group by reference_id + notification_type, count > 1 matlab repeat
        $repeated = $query->select('reference_id', 'notification_type')
            ->groupBy('reference_id', 'notification_type')
            ->havingRaw('COUNT(*) > 1')
            ->get();

        return $repeated->count();
    }

    //  NEW: Get Repeat Message List (for modal)
    
    public function getRepeatMessageList(Request $request)
    {
        try {
            $query = FsrNotificationHistory::query();

            // Date filters
            if ($request->filled('date_from')) {
                $query->whereDate('created_at', '>=', $request->date_from);
            }
            if ($request->filled('date_to')) {
                $query->whereDate('created_at', '<=', $request->date_to);
            }
            if ($request->filled('month')) {
                $query->whereMonth('created_at', $request->month);
            }
            if ($request->filled('year')) {
                $query->whereYear('created_at', $request->year);
            }

            // Group by reference_id + notification_type, count > 1
            $repeated = $query->select(
                    'reference_id', 
                    'notification_type',
                    DB::raw('COUNT(*) as message_count'),
                    DB::raw('MIN(created_at) as first_sent'),
                    DB::raw('MAX(created_at) as last_sent')
                )
                ->groupBy('reference_id', 'notification_type')
                ->havingRaw('COUNT(*) > 1')
                ->get();

            // Customer details fetch karein
            $referenceIds = $repeated->pluck('reference_id')->unique()->toArray();
            $customers = FsrCustomerEmiPending::whereIn('id', $referenceIds)
                ->get()
                ->keyBy('id');

            // Format data
            $list = $repeated->map(function($item) use ($customers) {
                $customer = $customers->get($item->reference_id);
                
                // Notification type ko readable name me convert karein
                $typeLabel = 'Unknown';
                if ($item->notification_type === 'fsrscore_before_due_date_new') {
                    $typeLabel = 'Before Due Date';
                } elseif ($item->notification_type === 'fsrscore_due_today_reminder') {
                    $typeLabel = 'Due Today';
                } elseif ($item->notification_type === 'fsrscore_emi_overdue_5_days') {
                    $typeLabel = 'Overdue 5 Days';
                }

                return [
                    'customer_name' => $customer->customer_name ?? 'Unknown',
                    'mobile' => $customer->mobile ?? '—',
                    'customer_id' => $customer->customer_id ?? '—',
                    'notification_type' => $typeLabel,
                    'message_count' => $item->message_count,
                    'first_sent' => $item->first_sent,
                    'last_sent' => $item->last_sent,
                ];
            });

            return response()->json([
                'success' => true,
                'data' => $list,
                'total' => $list->count()
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to get repeat message list', ['error' => $e->getMessage()]);
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to load list'
            ], 500);
        }
    }
    //*********new chagne for repeat messages end   

    public function updateNotificationMessage()
    {
          $today = now()->toDateString();

        // Today's Sent Messages Count
        $sentCount = FsrNotificationHistory::whereDate('created_at', $today)
            ->where('status', 'sent')
            ->count();

        // Today's Failed Messages Count
        $failedCount = FsrNotificationHistory::whereDate('created_at', $today)
            ->where('status', 'failed')
            ->count();

        $data['sendt_message'] = $sentCount;
        $data['failed_message'] = $failedCount;
        return $data;
    }

    // ************genrate send message today************
 
    public function createMessageReportCount()
    {
        try {
            $currentDate     = now()->toDateString();
            $before5DaysDate = now()->subDays(4)->toDateString();
            $after3DaysDate  = now()->addDays(3)->toDateString();
 
            // Today's messages
            $todayCount = FsrCustomerEmiPending::where('emi_status', 'PENDING')
                ->where('emi_date', $currentDate)
                ->count();
 
            // After 3 days
            $afterCount = FsrCustomerEmiPending::where('emi_status', 'PENDING')
                ->where('emi_date', $after3DaysDate)
                ->count();
 
            // Before 4 days
            $beforeCount = FsrCustomerEmiPending::where('emi_status', 'PENDING')
                ->where('emi_date', $before5DaysDate)
                ->count();
 
            $totalMessages = $todayCount + $beforeCount + $afterCount;
 
            $reportCount = FsrDayMessageReportCount::updateOrCreate(
                ['date' => $currentDate],
                [
                    'total_message'  => $totalMessages,
                    'before_message' => $beforeCount,
                    'today_message'  => $todayCount,
                    'after_message'  => $afterCount,
                    // 'sent_message'   => 0,
                    // 'failed_message' => 0,
                    'status'         => 'active',
                    'created_by'     => 1,
                    'updated_by'     => 1,
                ]
            );
 
            Log::info('Message Report Count Created/Updated', [
                'date' => $currentDate,
                'report_count_id' => $reportCount->id,
            ]);
            return redirect()->back()->with('success', 'Report generated successfully!');
        } catch (\Throwable $e) {
            Log::error('Failed to Create Message Report Count', [
                'error' => $e->getMessage(),
                'line'  => $e->getLine(),
                'file'  => $e->getFile(),
            ]);
            return redirect()->back()->with('error', 'Failed to generate report!');
        }
    }


  
   // ************genrate send message today************
    public function recentNotifications()
    {
        try {

            $notifications = FsrNotificationHistory::with('customer')->where('status', 'sent')
                ->latest()
                ->limit(5)
                ->get();

            return response()->json([
                'status' => true,
                'data'   => $notifications
            ]);

        } catch (\Exception $e) {

            Log::error('Recent Notification Error', [
                'message' => $e->getMessage(),
                'line'    => $e->getLine(),
                'file'    => $e->getFile(),
            ]);

            return response()->json([
                'status' => false,
                'message' => 'Something went wrong.'
            ], 500);
        }
    }

    //*****************end genrate mesage code********** */

    // *******************
    // *******************

    


}