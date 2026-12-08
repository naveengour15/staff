<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\electronic\EcomTenant;
use App\Models\electronic\EcomBilling;
use App\Models\electronic\EcomWebEnquiry;
use App\Models\electronic\Payment as ElectronicPayment;
use App\Models\restaurant\Tenant as RestaurantTenant;
use App\Models\restaurant\OrderTransaction;
use App\Models\restaurant\Billing as RestaurantBilling;
use App\Models\restaurant\Payment as RestaurantPayment;
use App\Models\restaurant\WebEnquiry as RestaurantWebEnquiry;
use App\Models\restaurant\PosOrder as RestaurantPosOrder;
use App\Models\appointments\Tenant as AppointmentTenant;
use App\Models\appointments\Billing as AppointmentBilling;
use App\Models\appointments\Income as AppointmentIncome;
use App\Models\appointments\WebEnquiry as AppointmentWebEnquiry;
use App\Models\Tenant;
use App\Models\Billing;
use App\Models\Payment;
use App\Models\AllWebInquiry;
use Carbon\Carbon;
use App\Models\electronic\EcomCommunicationConfig;
use App\Models\restaurant\ResCommunicationConfig;
use App\Models\appointments\AppointmentCommunicationConfig;
use App\Models\CommunicationConfig;
use App\Models\NotificationHistory;
use App\Models\restaurant\NotificationHistory as RestaurantNotificationHistory;
use App\Models\appointments\NotificationHistory as AppointmentsNotificationHistory;
use App\Models\electronic\EcomNotificationHistory;

class SAReportController extends Controller
{
     
    public function storeIndex(Request $request)
    {
        $activeTab = $request->get('tab', 'staff');
       
        $startDate = null;
        $endDate = null;

        if ($request->filled('year')) {

            $startDate = Carbon::create($request->year, 1, 1)->startOfYear();
            $endDate = Carbon::create($request->year, 12, 31)->endOfYear();
        }

        
      switch ($activeTab) {

                case 'restaurant':

                    $tenantModel = RestaurantTenant::class;
                    $billingModel = RestaurantBilling::class;

                     $stores = RestaurantTenant::when(
                        $startDate,
                        fn($q) => $q->whereBetween('created_at', [$startDate, $endDate])
                    )
                    ->latest()
                    ->get();
                   

                    $stats['totalStores'] = RestaurantTenant::when($startDate,
                        fn($q) => $q->whereBetween('created_at', [$startDate, $endDate])
                    )->count();

                    $stats['activeStores'] = RestaurantTenant::where('store_status', 'active')
                        ->when($startDate,
                            fn($q) => $q->whereBetween('created_at', [$startDate, $endDate])
                        )->count();

                    $stats['inactiveStores'] = RestaurantTenant::where('store_status', 'inactive')
                        ->when($startDate,
                            fn($q) => $q->whereBetween('created_at', [$startDate, $endDate])
                        )->count();


                    $stats['freeTrialStores'] = RestaurantBilling::where('payable_amount', 0)
                    ->whereRaw('LOWER(plan_name) LIKE ?', ['%free%'])
                    ->when(
                        $startDate,
                        fn ($q) => $q->whereBetween('created_at', [$startDate, $endDate])
                    )
                    ->count();

                   
                    // $stats['expiredStores'] = RestaurantTenant::where('store_status', 'inactive')
                    //     ->when($startDate,
                    //         fn($q) => $q->whereBetween('created_at', [$startDate, $endDate])
                    //     )->count();

                    $stats['expiredStores'] = RestaurantBilling::whereDate('plan_end_date', '<', now())
                        ->when(
                            $startDate,
                            fn($q) => $q->whereBetween('plan_end_date', [$startDate, $endDate])
                        )
                        ->distinct('tenant_id')
                        ->count('tenant_id');

                    $stats['cancelledSubscriptions'] = RestaurantBilling::where('payment_status', 'cancelled')
                        ->when($startDate,
                            fn($q) => $q->whereBetween('created_at', [$startDate, $endDate])
                        )->count();
                    break;

                case 'appointment':

                    $tenantModel = AppointmentTenant::class;
                    $billingModel = AppointmentBilling::class;

                     $stores = AppointmentTenant::when(
                        $startDate,
                        fn($q) => $q->whereBetween('created_at', [$startDate, $endDate])
                    )
                    ->latest()
                    ->get();

                    $stats['totalStores'] = AppointmentTenant::when($startDate,
                        fn($q) => $q->whereBetween('created_at', [$startDate, $endDate])
                    )->count();

                    $stats['activeStores'] = AppointmentTenant::where('store_status', 'active')
                        ->when($startDate,
                            fn($q) => $q->whereBetween('created_at', [$startDate, $endDate])
                        )->count();

                    $stats['inactiveStores'] = AppointmentTenant::where('store_status', 'inactive')
                        ->when($startDate,
                            fn($q) => $q->whereBetween('created_at', [$startDate, $endDate])
                        )->count();

                    $stats['freeTrialStores'] = AppointmentBilling::where('payable_amount', 0)
                    ->whereRaw('LOWER(plan_name) LIKE ?', ['%free%'])
                    ->when(
                        $startDate,
                        fn ($q) => $q->whereBetween('created_at', [$startDate, $endDate])
                    )
                    ->count();

                    // $stats['expiredStores'] = AppointmentTenant::where('store_status', 'inactive')
                    //     ->when($startDate,
                    //         fn($q) => $q->whereBetween('created_at', [$startDate, $endDate])
                    //     )->count();

                   $stats['expiredStores'] = AppointmentBilling::whereDate('plan_end_date', '<', now())
                    ->when(
                        $startDate,
                        fn ($q) => $q->whereBetween('plan_end_date', [$startDate, $endDate])
                    )
                    ->distinct('tenant_id')
                    ->count('tenant_id');
                    $stats['cancelledSubscriptions'] = AppointmentBilling::where('payment_status', 'cancelled')
                        ->when($startDate,
                            fn($q) => $q->whereBetween('created_at', [$startDate, $endDate])
                        )->count();
                    break;

                case 'electronic':

                    $tenantModel = EcomTenant::class;
                    $billingModel = EcomBilling::class;

                     $stores = EcomTenant::when(
                        $startDate,
                        fn($q) => $q->whereBetween('created_at', [$startDate, $endDate])
                    )
                    ->latest()
                    ->get();

                    $stats['totalStores'] = EcomTenant::when($startDate,
                        fn($q) => $q->whereBetween('created_at', [$startDate, $endDate])
                    )->count();

                    $stats['activeStores'] = EcomTenant::where('store_status', 'active')
                        ->when($startDate,
                            fn($q) => $q->whereBetween('created_at', [$startDate, $endDate])
                        )->count();

                    $stats['inactiveStores'] = EcomTenant::where('store_status', 'inactive')
                        ->when($startDate,
                            fn($q) => $q->whereBetween('created_at', [$startDate, $endDate])
                        )->count();

                  
                    $stats['freeTrialStores'] = EcomBilling::where('payable_amount', 0)
                    ->whereRaw('LOWER(plan_name) LIKE ?', ['%free%'])
                    ->when(
                        $startDate,
                        fn ($q) => $q->whereBetween('created_at', [$startDate, $endDate])
                    )
                    ->count();
                    // $stats['expiredStores'] = EcomTenant::where('store_status', 'inactive')
                    //     ->when($startDate,
                    //         fn($q) => $q->whereBetween('created_at', [$startDate, $endDate])
                    //     )->count();
                  $stats['expiredStores'] = EcomBilling::whereDate('plan_end_date', '<', now())
                    ->when(
                        $startDate,
                        fn ($q) => $q->whereBetween('plan_end_date', [$startDate, $endDate])
                    )
                    ->distinct('tenant_id')
                    ->count('tenant_id');

                        
                    $stats['cancelledSubscriptions'] = EcomBilling::where('payment_status', 'cancelled')
                        ->when($startDate,
                            fn($q) => $q->whereBetween('created_at', [$startDate, $endDate])
                        )->count();
                    break;

                default: // Staff

                $tenantModel = Tenant::class;
                $billingModel = Billing::class;
                  $stores = Tenant::when(
                        $startDate,
                        fn($q) => $q->whereBetween('created_at', [$startDate, $endDate])
                    )
                    ->latest()
                    ->get();

                    $stats['totalStores'] = Tenant::when($startDate,
                        fn($q) => $q->whereBetween('created_at', [$startDate, $endDate])
                    )->count();

                    $stats['activeStores'] = Tenant::where('store_status', 'active')
                        ->when($startDate,
                            fn($q) => $q->whereBetween('created_at', [$startDate, $endDate])
                        )->count();

                    $stats['inactiveStores'] = Tenant::where('store_status', 'inactive')
                        ->when($startDate,
                            fn($q) => $q->whereBetween('created_at', [$startDate, $endDate])
                        )->count();

                    $stats['freeTrialStores'] = Billing::where('payable_amount', 0)
                    ->whereRaw('LOWER(plan_name) LIKE ?', ['%free%'])
                    ->when(
                        $startDate,
                        fn ($q) => $q->whereBetween('created_at', [$startDate, $endDate])
                    )
                    ->count();

                   $stats['expiredStores'] = $billingModel::whereDate('plan_end_date', '<', now())
                    ->when(
                        $startDate,
                        fn ($q) => $q->whereBetween('plan_end_date', [$startDate, $endDate])
                    )
                    ->distinct('tenant_id')
                    ->count('tenant_id');
                    // $stats['expiredStores'] = Tenant::where('store_status', 'inactive')
                    //     ->when($startDate,
                    //         fn($q) => $q->whereBetween('created_at', [$startDate, $endDate])
                    //     )->count();

                    $stats['cancelledSubscriptions'] = Billing::where('payment_status', 'cancelled')
                        ->when($startDate,
                            fn($q) => $q->whereBetween('created_at', [$startDate, $endDate])
                        )->count();
                    break;
            }

            $monthlyStats = [];

            $selectedYear = $request->year ?? now()->year;

            for ($month = 1; $month <= 12; $month++) {

                $monthStart = Carbon::create($selectedYear, $month, 1)->startOfMonth();
                $monthEnd = Carbon::create($selectedYear, $month, 1)->endOfMonth();

                $monthlyStats[] = [

                    'month' => $monthStart->format('F'),

                    'totalStores' => $tenantModel::whereBetween(
                        'created_at',
                        [$monthStart, $monthEnd]
                    )->count(),

                    'activeStores' => $tenantModel::where('store_status', 'active')
                        ->whereBetween('created_at', [$monthStart, $monthEnd])
                        ->count(),

                    'inactiveStores' => $tenantModel::where('store_status', 'inactive')
                        ->whereBetween('created_at', [$monthStart, $monthEnd])
                        ->count(),

                   
                   'freeTrialStores' => $billingModel::where('payable_amount', 0)
                    ->whereRaw('LOWER(plan_name) LIKE ?', ['%free%'])
                    ->whereBetween('created_at', [$monthStart, $monthEnd])
                    ->count(),

                   'expiredStores' => $billingModel::whereDate('plan_end_date', '<', now())
                    ->whereBetween('plan_end_date', [$monthStart, $monthEnd])
                    ->distinct('tenant_id')
                    ->count('tenant_id'),
                     // 'expiredStores' => $tenantModel::where('store_status', 'inactive')
                    //     ->whereBetween('created_at', [$monthStart, $monthEnd])
                    //     ->count(),
                
                    'cancelledSubscriptions' => $billingModel::where('payment_status', 'cancelled')
                        ->whereBetween('created_at', [$monthStart, $monthEnd])
                        ->count(),
                ];
            }

        return view('superadmin.report.store', compact('stats','activeTab','stores','monthlyStats'));
    }

  
    public function revenueIndex(Request $request)
    {
        $activeTab = $request->get('tab', 'staff');
        
        $startDate = null;
        $endDate = null;

        if ($request->filled('year')) {

            $startDate = Carbon::create($request->year, 1, 1)->startOfYear();
            $endDate = Carbon::create($request->year, 12, 31)->endOfYear();
        }

        $nextMonthStart = Carbon::now()->addMonth()->startOfMonth();
        $nextMonthEnd = Carbon::now()->addMonth()->endOfMonth();
        // Total Revenue
        switch ($activeTab) {

            case 'restaurant':

                $stats['totalRevenue'] = (float) RestaurantBilling::where('payment_status', 'paid')
                ->when(
                    $startDate,
                    fn ($q) => $q->whereBetween('created_at', [$startDate, $endDate])
                )
                ->sum('payable_amount');

                $stats['totalSubscriptions'] =
                    RestaurantTenant::when(
                        $startDate,
                        fn($q) => $q->whereBetween('created_at', [$startDate, $endDate])
                    )->where('store_status', 'active')->count();

                $stats['pendingSubscriptions'] = RestaurantTenant::when(
                        $startDate,
                        fn($q) => $q->whereBetween('created_at', [$startDate, $endDate])
                    )->where('store_status', 'inactive')->count();

                $stats['upcomingNextMonth'] =
                    RestaurantBilling::whereBetween('plan_end_date', [$nextMonthStart, $nextMonthEnd])->count();

                $stats['expiredStores'] =
                    RestaurantBilling::whereDate('plan_end_date', '<', now())->count();

                break;

            case 'appointment':

                $stats['totalRevenue'] =
                    (float) AppointmentBilling::where('payment_status', 'paid')
                ->when(
                    $startDate,
                    fn ($q) => $q->whereBetween('created_at', [$startDate, $endDate])
                )
                ->sum('payable_amount');

                $stats['totalSubscriptions'] =
                    AppointmentTenant::when(
                        $startDate,
                        fn($q) => $q->whereBetween('created_at', [$startDate, $endDate])
                    )->where('store_status', 'active')->count();

                $stats['pendingSubscriptions'] = AppointmentTenant::when(
                        $startDate,
                        fn($q) => $q->whereBetween('created_at', [$startDate, $endDate])
                    )->where('store_status', 'inactive')->count();

                $stats['upcomingNextMonth'] =
                    AppointmentBilling::whereBetween('plan_end_date', [$nextMonthStart, $nextMonthEnd])->count();

                $stats['expiredStores'] =
                    AppointmentBilling::whereDate('plan_end_date', '<', now())->count();

                break;

            case 'electronic':

               $stats['totalRevenue'] = (float) EcomBilling::where('payment_status', 'paid')
                ->when(
                    $startDate,
                    fn ($q) => $q->whereBetween('created_at', [$startDate, $endDate])
                )
                ->sum('payable_amount');


                $stats['totalSubscriptions'] =
                    EcomTenant::when(
                        $startDate,
                        fn($q) => $q->whereBetween('created_at', [$startDate, $endDate])
                    )->where('store_status', 'active')->count();

                 
               $stats['pendingSubscriptions'] = EcomTenant::where(function ($q) {
                        $q->where('status', 'inactive')
                        ->orWhere('store_status', 'inactive');
                    })
                    ->when(
                        $startDate,
                        fn ($q) => $q->whereBetween('created_at', [$startDate, $endDate])
                    )
                    ->count();
                $stats['upcomingNextMonth'] =
                    EcomBilling::whereBetween('plan_end_date', [$nextMonthStart, $nextMonthEnd])->count();

                $stats['expiredStores'] =
                    EcomBilling::whereDate('plan_end_date', '<', now())->count();

                break;

            default: // staff

                $stats['totalRevenue'] = Billing::where('payment_status', 'paid')->sum('payable_amount');
                $stats['totalSubscriptions'] =
                    Tenant::where('store_status', 'active')
                        ->when($startDate, fn($q) => $q->whereBetween('created_at', [$startDate, $endDate]))
                        ->count();

                $stats['pendingSubscriptions'] =
                    Tenant::where('store_status', 'inactive')
                        ->when($startDate, fn($q) => $q->whereBetween('created_at', [$startDate, $endDate]))
                        ->count();

                $stats['upcomingNextMonth'] = Billing::where('payment_status', 'paid')
                ->whereBetween(
                    'plan_end_date',
                    [
                        now()->addMonth()->startOfMonth(),
                        now()->addMonth()->endOfMonth()
                    ]
                )
                ->count();

                $stats['expiredStores'] = Billing::whereMonth('plan_end_date', now()->month)
                            ->whereYear('plan_end_date', now()->year)
                            ->count();

                break;
        }

        $monthlyStats = [];

    $selectedYear = $request->year ?? now()->year;

    for ($month = 1; $month <= 12; $month++) {

        $monthStart = Carbon::create($selectedYear, $month, 1)->startOfMonth();
        $monthEnd = Carbon::create($selectedYear, $month, 1)->endOfMonth();

        switch ($activeTab) {

            case 'restaurant':

                $monthlyStats[] = [
                    'month' => $monthStart->format('F'),

                    'totalRevenue' => (float) RestaurantBilling::where('payment_status', 'paid')
                    ->whereBetween('created_at', [$monthStart, $monthEnd])
                    ->sum('payable_amount'),

                        
                    'totalSubscriptions' => RestaurantTenant::whereBetween(
                        'created_at',
                        [$monthStart, $monthEnd]
                    )->where('store_status', 'active')->count(),


                    'pendingSubscriptions' => RestaurantTenant::whereBetween(
                        'created_at',
                        [$monthStart, $monthEnd]
                    )->where('store_status', 'inactive')->count(),

                    'upcomingNextMonth' => RestaurantBilling::whereBetween(
                        'plan_end_date',
                        [$monthStart, $monthEnd]
                    )->count(),

                    'expiredStores' => RestaurantBilling::whereDate('plan_end_date', '<', now())
                        ->whereBetween('created_at', [$monthStart, $monthEnd])
                        ->count(),
                ];
                break;

            case 'appointment':

                $monthlyStats[] = [
                    'month' => $monthStart->format('F'),

                    'totalRevenue' => (float) AppointmentBilling::where('payment_status', 'paid')
                    ->whereBetween('created_at', [$monthStart, $monthEnd])
                    ->sum('payable_amount'),

                    'totalSubscriptions' => AppointmentTenant::whereBetween(
                        'created_at',
                        [$monthStart, $monthEnd]
                    )->where('store_status', 'active')->count(),

                    'pendingSubscriptions' => AppointmentTenant::whereBetween(
                        'created_at',
                        [$monthStart, $monthEnd]
                    )->where('store_status', 'inactive')->count(),

                    'upcomingNextMonth' => AppointmentBilling::whereBetween(
                        'plan_end_date',
                        [$monthStart, $monthEnd]
                    )->count(),

                    'expiredStores' => AppointmentBilling::whereDate('plan_end_date', '<', now())
                        ->whereBetween('created_at', [$monthStart, $monthEnd])
                        ->count(),
                ];
                break;

            case 'electronic':

                $monthlyStats[] = [
                    'month' => $monthStart->format('F'),

                    'totalRevenue' => (float) EcomBilling::where('payment_status', 'paid')
                    ->whereBetween('created_at', [$monthStart, $monthEnd])
                    ->sum('payable_amount'),

                    'totalSubscriptions' => EcomTenant::whereBetween(
                        'created_at',
                        [$monthStart, $monthEnd]
                    )->where('store_status', 'active')->count(),

                    'pendingSubscriptions' => EcomTenant::whereBetween(
                        'created_at',
                        [$monthStart, $monthEnd]
                    )->where('store_status', 'inactive')->count(),

                    'upcomingNextMonth' => EcomBilling::whereBetween(
                        'plan_end_date',
                        [$monthStart, $monthEnd]
                    )->count(),

                    'expiredStores' => EcomBilling::whereDate('plan_end_date', '<', now())
                        ->whereBetween('created_at', [$monthStart, $monthEnd])
                        ->count(),
                ];
                break;

            default: // staff

                $monthlyStats[] = [
                    'month' => $monthStart->format('F'),

                    'totalRevenue' => Billing::where('payment_status', 'paid')
                        ->whereBetween('created_at', [$monthStart, $monthEnd])
                        ->sum('payable_amount'),

                    'totalSubscriptions' => Tenant::whereBetween(
                        'created_at',
                        [$monthStart, $monthEnd]
                    )->where('store_status', 'active')->count(),

                    'pendingSubscriptions' => Tenant::whereBetween(
                        'created_at',
                        [$monthStart, $monthEnd]
                    )->where('store_status', 'inactive')->count(),

                    'upcomingNextMonth' => Billing::where('payment_status', 'paid')
                        ->whereBetween('plan_end_date', [$monthStart, $monthEnd])
                        ->count(),

                    'expiredStores' => Billing::whereDate('plan_end_date', '<', now())
                        ->whereBetween('created_at', [$monthStart, $monthEnd])
                        ->count(),
                ];
                break;
        }
    }
        return view('superadmin.report.revenue', compact('stats','activeTab','monthlyStats'));
    }

     public function transactionIndex(Request $request)
    {
        $activeTab = $request->get('tab', 'staff');
        
        $startDate = null;
        $endDate = null;
        
        if ($request->filled('year')) {

            $startDate = Carbon::create($request->year, 1, 1)->startOfYear();
            $endDate = Carbon::create($request->year, 12, 31)->endOfYear();
        }
             // Restaurant Transactions
             $restaurantCash = RestaurantBilling::whereHas('payment', function ($q) {
                $q->where('payment_type', 'cash');
            })
            ->when($startDate, fn($q) =>
                $q->whereBetween('created_at', [$startDate, $endDate]))
            ->with('payment')
            ->get()
            ->sum(fn($billing) => $billing->payment->payment_amount ?? 0);

            
            $restaurantUpi = RestaurantBilling::whereHas('payment', function ($q) {
                    $q->where('payment_type', 'upi');
                })
                ->when($startDate, fn($q) =>
                    $q->whereBetween('created_at', [$startDate, $endDate]))
                ->with('payment')
                ->get()
                ->sum(fn($billing) => $billing->payment->payment_amount ?? 0);
            $restaurantBank = RestaurantBilling::whereHas('payment', function ($q) {
                    $q->where('payment_type', 'bank');
                })
                ->when($startDate, fn($q) =>
                    $q->whereBetween('created_at', [$startDate, $endDate]))
                ->with('payment')
                ->get()
                ->sum(fn($billing) => $billing->payment->payment_amount ?? 0);

            $restaurantDiscount = RestaurantBilling::when($startDate, fn($q) =>
                        $q->whereBetween('created_at', [$startDate, $endDate]))
                    ->sum('offer_amount');

            $appointmentCash = AppointmentBilling::whereHas('payment', function ($q) {
                    $q->where('payment_type', 'cash');
                })
                ->when($startDate, fn($q) =>
                    $q->whereBetween('created_at', [$startDate, $endDate]))
                ->with('payment')
                ->get()
                ->sum(fn($billing) => $billing->payment->payment_amount ?? 0);

            $appointmentUpi = AppointmentBilling::whereHas('payment', function ($q) {
                    $q->where('payment_type', 'upi');
                })
                ->when($startDate, fn($q) =>
                    $q->whereBetween('created_at', [$startDate, $endDate]))
                ->with('payment')
                ->get()
                ->sum(fn($billing) => $billing->payment->payment_amount ?? 0);

            $appointmentBank = AppointmentBilling::whereHas('payment', function ($q) {
                    $q->where('payment_type', 'bank');
                })
                ->when($startDate, fn($q) =>
                    $q->whereBetween('created_at', [$startDate, $endDate]))
                ->with('payment')
                ->get()
                ->sum(fn($billing) => $billing->payment->payment_amount ?? 0);

            $appointmenDiscount = AppointmentBilling::when($startDate, fn($q) =>
                        $q->whereBetween('created_at', [$startDate, $endDate]))
                    ->sum('offer_amount');


            $ecomCash = EcomBilling::whereHas('payment', function ($q) {
                $q->where('payment_type', 'cash');
            })
            ->when($startDate, fn($q) =>
                $q->whereBetween('created_at', [$startDate, $endDate]))
            ->with('payment')
            ->get()
            ->sum(fn($billing) => $billing->payment->payment_amount ?? 0);

            
            $ecomUpi = EcomBilling::whereHas('payment', function ($q) {
                    $q->where('payment_type', 'upi');
                })
                ->when($startDate, fn($q) =>
                    $q->whereBetween('created_at', [$startDate, $endDate]))
                ->with('payment')
                ->get()
                ->sum(fn($billing) => $billing->payment->payment_amount ?? 0);

                
            $ecomBank = EcomBilling::whereHas('payment', function ($q) {
                    $q->where('payment_type', 'bank');
                })
                ->when($startDate, fn($q) =>
                    $q->whereBetween('created_at', [$startDate, $endDate]))
                ->with('payment')
                ->get()
                ->sum(fn($billing) => $billing->payment->payment_amount ?? 0);


           $ecomDiscount = EcomBilling::when($startDate, fn($q) =>
                    $q->whereBetween('created_at', [$startDate, $endDate]))
                ->sum('offer_amount');
            //staff
             $staffCash = Billing::whereHas('payment', function ($q) {
                $q->where('payment_type', 'cash');
            })
            ->when($startDate, fn($q) =>
                $q->whereBetween('created_at', [$startDate, $endDate]))
            ->with('payment')
            ->get()
            ->sum(fn($billing) => $billing->payment->payment_amount ?? 0);

            
            $staffUpi = Billing::whereHas('payment', function ($q) {
                    $q->where('payment_type', 'upi');
                })
                ->when($startDate, fn($q) =>
                    $q->whereBetween('created_at', [$startDate, $endDate]))
                ->with('payment')
                ->get()
                ->sum(fn($billing) => $billing->payment->payment_amount ?? 0);

                
            $staffBank = Billing::whereHas('payment', function ($q) {
                    $q->where('payment_type', 'bank');
                })
                ->when($startDate, fn($q) =>
                    $q->whereBetween('created_at', [$startDate, $endDate]))
                ->with('payment')
                ->get()
                ->sum(fn($billing) => $billing->payment->payment_amount ?? 0);


            $staffDiscount = Billing::when($startDate, fn($q) =>
                    $q->whereBetween('created_at', [$startDate, $endDate]))
                ->sum('offer_amount');

            switch ($activeTab) {

                case 'restaurant':

                    $stats['cash'] = $restaurantCash;
                    $stats['upi'] = $restaurantUpi;

                    $stats['bank'] = $restaurantBank;

                    $stats['discount'] = $restaurantDiscount;
 
                    $stats['freeTrialStores'] = RestaurantBilling::where('payable_amount', 0)
                    ->whereRaw('LOWER(plan_name) LIKE ?', ['%free%'])
                    ->when(
                        $startDate,
                        fn ($q) => $q->whereBetween('created_at', [$startDate, $endDate])
                    )
                    ->count();  

                    break;

                case 'appointment':

                    $stats['cash'] = $appointmentCash;
                    $stats['upi'] = $appointmentUpi;

                    $stats['bank'] = $appointmentBank;

                    $stats['discount'] = $appointmenDiscount;

                    $stats['freeTrialStores'] = AppointmentBilling::where('payable_amount', 0)
                    ->whereRaw('LOWER(plan_name) LIKE ?', ['%free%'])
                    ->when(
                        $startDate,
                        fn ($q) => $q->whereBetween('created_at', [$startDate, $endDate])
                    )
                    ->count();
                    break;

                case 'electronic':

                    $stats['cash'] = $ecomCash;
                    $stats['upi'] = $ecomUpi;

                    
                    $stats['bank'] = $ecomBank;

                    $stats['discount'] = $ecomDiscount;

                    $stats['freeTrialStores'] = EcomBilling::where('payable_amount', 0)
                    ->whereRaw('LOWER(plan_name) LIKE ?', ['%free%'])
                    ->when(
                        $startDate,
                        fn ($q) => $q->whereBetween('created_at', [$startDate, $endDate])
                    )
                    ->count();
                        
                    break;

                default: // staff

                    $stats['cash'] = $staffCash;
                    $stats['upi'] = $staffUpi;
                    $stats['bank'] = $staffBank;
                    $stats['discount'] = $staffDiscount;
   
                    $stats['freeTrialStores'] = Billing::where('payable_amount', 0)
                    ->whereRaw('LOWER(plan_name) LIKE ?', ['%free%'])
                    ->when(
                        $startDate,
                        fn ($q) => $q->whereBetween('created_at', [$startDate, $endDate])
                    )
                    ->count();
                      
                    break;
            }

            $monthlyStats = [];

            $selectedYear = $request->year ?? now()->year;

            for ($month = 1; $month <= 12; $month++) {

                $monthStart = Carbon::create($selectedYear, $month, 1)->startOfMonth();
                $monthEnd = Carbon::create($selectedYear, $month, 1)->endOfMonth();

                switch ($activeTab) {

                    case 'restaurant':

                        $monthlyStats[] = [
                            'month' => $monthStart->format('F'),

                            'cash' => RestaurantBilling::whereHas('payment', function ($q) {
                                    $q->where('payment_type', 'cash');
                                })
                                ->whereBetween('created_at', [$monthStart, $monthEnd])
                                ->with('payment')
                                ->get()
                                ->sum(fn($billing) => $billing->payment->payment_amount ?? 0),

                            'upi' => RestaurantBilling::whereHas('payment', function ($q) {
                                    $q->where('payment_type', 'upi');
                                })
                                ->whereBetween('created_at', [$monthStart, $monthEnd])
                                ->with('payment')
                                ->get()
                                ->sum(fn($billing) => $billing->payment->payment_amount ?? 0),

                            'bank' => RestaurantBilling::whereHas('payment', function ($q) {
                                $q->where('payment_type', 'bank');
                            })
                            ->whereBetween('created_at', [$monthStart, $monthEnd])
                            ->with('payment')
                            ->get()
                            ->sum(fn($billing) => $billing->payment->payment_amount ?? 0),

                            'discount' => RestaurantBilling::whereBetween('created_at', [$monthStart, $monthEnd])
                                ->sum('offer_amount'),

                            'freeTrialStores' => RestaurantBilling::where('payable_amount', 0)
                            ->whereRaw('LOWER(plan_name) LIKE ?', ['%free%'])
                            ->whereBetween('created_at', [$monthStart, $monthEnd])
                            ->count(),
                        ];

                        break;

                    case 'appointment':

                        $monthlyStats[] = [
                            'month' => $monthStart->format('F'),

                            'cash' => AppointmentBilling::whereHas('payment', function ($q) {
                                $q->where('payment_type', 'cash');
                            })
                            ->whereBetween('created_at', [$monthStart, $monthEnd])
                            ->with('payment')
                            ->get()
                            ->sum(fn($billing) => $billing->payment->payment_amount ?? 0),

                            'upi' => AppointmentBilling::whereHas('payment', function ($q) {
                                $q->where('payment_type', 'upi');
                            })
                            ->whereBetween('created_at', [$monthStart, $monthEnd])
                            ->with('payment')
                            ->get()
                            ->sum(fn($billing) => $billing->payment->payment_amount ?? 0),

                            'bank' => AppointmentBilling::whereHas('payment', function ($q) {
                                $q->where('payment_type', 'bank');
                            })
                            ->whereBetween('created_at', [$monthStart, $monthEnd])
                            ->with('payment')
                            ->get()
                            ->sum(fn($billing) => $billing->payment->payment_amount ?? 0),

                            'discount' => AppointmentBilling::whereBetween('created_at', [$monthStart, $monthEnd])
                                ->sum('offer_amount'),

                            'freeTrialStores' => AppointmentBilling::where('payable_amount', 0)
                            ->whereRaw('LOWER(plan_name) LIKE ?', ['%free%'])
                            ->whereBetween('created_at', [$monthStart, $monthEnd])
                            ->count(),
                        ];

                        break;

                    case 'electronic':

                        $monthlyStats[] = [
                            'month' => $monthStart->format('F'),
                            'cash' => EcomBilling::whereHas('payment', function ($q) {
                                    $q->where('payment_type', 'cash');
                                })
                                ->whereBetween('created_at', [$monthStart, $monthEnd])
                                ->with('payment')
                                ->get()
                                ->sum(fn($billing) => $billing->payment->payment_amount ?? 0),

                            'upi' => EcomBilling::whereHas('payment', function ($q) {
                                    $q->where('payment_type', 'upi');
                                })
                                ->whereBetween('created_at', [$monthStart, $monthEnd])
                                ->with('payment')
                                ->get()
                                ->sum(fn($billing) => $billing->payment->payment_amount ?? 0),
                            'bank' => EcomBilling::whereHas('payment', function ($q) {
                                    $q->where('payment_type', 'bank');
                                })
                                ->whereBetween('created_at', [$monthStart, $monthEnd])
                                ->with('payment')
                                ->get()
                                ->sum(fn($billing) => $billing->payment->payment_amount ?? 0),

                            'discount' => EcomBilling::whereBetween('created_at', [$monthStart, $monthEnd])
                                ->sum('offer_amount'),

                            'freeTrialStores' => EcomBilling::where('payable_amount', 0)
                            ->whereRaw('LOWER(plan_name) LIKE ?', ['%free%'])
                            ->whereBetween('created_at', [$monthStart, $monthEnd])
                            ->count(),
                        ];

                        break;

                    default:

                        $monthlyStats[] = [
                            'month' => $monthStart->format('F'),
                            'cash' => Billing::whereHas('payment', function ($q) {
                                    $q->where('payment_type', 'cash');
                                })
                                ->whereBetween('created_at', [$monthStart, $monthEnd])
                                ->with('payment')
                                ->get()
                                ->sum(fn($billing) => $billing->payment->payment_amount ?? 0),

                            'upi' => Billing::whereHas('payment', function ($q) {
                                    $q->where('payment_type', 'upi');
                                })
                                ->whereBetween('created_at', [$monthStart, $monthEnd])
                                ->with('payment')
                                ->get()
                                ->sum(fn($billing) => $billing->payment->payment_amount ?? 0),

                            'bank' => Billing::whereHas('payment', function ($q) {
                                    $q->where('payment_type', 'bank');
                                })
                                ->whereBetween('created_at', [$monthStart, $monthEnd])
                                ->with('payment')
                                ->get()
                                ->sum(fn($billing) => $billing->payment->payment_amount ?? 0),
                                
                            'discount' => Billing::whereBetween('created_at', [$monthStart, $monthEnd])
                                ->sum('offer_amount'),

                            

                            'freeTrialStores' => Billing::where('payable_amount', 0)
                                ->whereRaw('LOWER(plan_name) LIKE ?', ['%free%'])
                                ->whereBetween('created_at', [$monthStart, $monthEnd])
                                ->count(),
                         ];
                        break;
                }
            }
        return view(
            'superadmin.report.transaction',
            compact('stats','activeTab','monthlyStats')
        );
    }


    public function activationIndex(Request $request)
    {
        $activeTab = $request->get('tab', 'staff');

        $startDate = null;
        $endDate = null;

        if ($request->filled('year')) {
            $startDate = Carbon::create($request->year, 1, 1)->startOfYear();
            $endDate = Carbon::create($request->year, 12, 31)->endOfYear();
        }

        switch ($activeTab) {

            case 'restaurant':
                $tenantModel = RestaurantTenant::class;
                $communicationModel = ResCommunicationConfig::class;
                break;

            case 'appointment':
                $tenantModel = AppointmentTenant::class;
                $communicationModel = AppointmentCommunicationConfig::class;
                break;

            case 'electronic':
                $tenantModel = EcomTenant::class;
                $communicationModel = EcomCommunicationConfig::class;
                break;

            default:
                $tenantModel = Tenant::class;
                $communicationModel = CommunicationConfig::class;
                break;
        }

        // Top Statistics
        $communicationStats = $communicationModel::query()
            ->when(
                $startDate,
                fn($q) => $q->whereBetween('created_at', [$startDate, $endDate])
            )
            ->where('is_active', 1)
            ->select('type', DB::raw('COUNT(*) as total'))
            ->groupBy('type')
            ->pluck('total', 'type');

        $stats = [];

        $stats['paymentGateway'] = $tenantModel::query()
        ->when(
            $startDate,
            fn($q) => $q->whereBetween('created_at', [$startDate, $endDate])
        )
        ->where('payment_option', 'active')
        ->count();
        $stats['sms'] = $communicationStats['sms'] ?? 0;
        $stats['whatsapp'] = $communicationStats['whatsapp'] ?? 0;
        $stats['email'] = $communicationStats['email'] ?? 0;

        // Monthly Report
        $monthlyStats = [];

        $selectedYear = $request->year ?? now()->year;

        for ($month = 1; $month <= 12; $month++) {

            $monthStart = Carbon::create($selectedYear, $month, 1)->startOfMonth();
            $monthEnd = Carbon::create($selectedYear, $month, 1)->endOfMonth();

            $monthlyCommunication = $communicationModel::query()
                ->where('is_active', 1)
                ->whereBetween('created_at', [$monthStart, $monthEnd])
                ->select('type', DB::raw('COUNT(*) as total'))
                ->groupBy('type')
                ->pluck('total', 'type');

            $monthlyStats[] = [
                'month' => $monthStart->format('F'),
                'paymentGateway' => $tenantModel::where('payment_option', 'active')
                ->whereBetween('created_at', [$monthStart, $monthEnd])
                ->count(),
                'sms' => $monthlyCommunication['sms'] ?? 0,
                'whatsapp' => $monthlyCommunication['whatsapp'] ?? 0,
                'email' => $monthlyCommunication['email'] ?? 0,
            ];
        }

        return view(
            'superadmin.report.activation',
            compact('stats', 'activeTab', 'monthlyStats')
        );
    }

      public function usagesIndex(Request $request)
    {
        $activeTab = $request->get('tab', 'staff');

        $startDate = null;
        $endDate = null;

        if ($request->filled('year')) {
            $startDate = Carbon::create($request->year, 1, 1)->startOfYear();
            $endDate = Carbon::create($request->year, 12, 31)->endOfYear();
        }

        switch ($activeTab) {

            case 'restaurant':
                $tenantModel = RestaurantTenant::class;
                $communicationModel = RestaurantNotificationHistory::class;
                break;

            case 'appointment':
                $tenantModel = AppointmentTenant::class;
                $communicationModel = AppointmentsNotificationHistory::class;
                break;

            case 'electronic':
                $tenantModel = EcomTenant::class;
                $communicationModel = EcomNotificationHistory::class;
                break;

            default:
                $tenantModel = Tenant::class;
                $communicationModel = NotificationHistory::class;
                break;
        }

        // Top Statistics
        $communicationStats = collect();

        if ($communicationModel) {

            $query = $communicationModel::query();

            if ($startDate && $endDate) {
                $query->whereBetween('created_at', [$startDate, $endDate]);
            }

            $communicationStats = $query
                ->selectRaw('LOWER(type) as type, COUNT(*) as total')
                ->groupBy(DB::raw('LOWER(type)'))
                ->pluck('total', 'type');
        }
        // $communicationStats = $communicationModel::query()
        // ->selectRaw('LOWER(type) as type, COUNT(*) as total')
        // ->groupBy(DB::raw('LOWER(type)'))
        // ->pluck('total', 'type');

        $stats = [];

        $stats['paymentGateway'] = $tenantModel::query()
        ->when(
            $startDate,
            fn($q) => $q->whereBetween('created_at', [$startDate, $endDate])
        )
        ->where('payment_option', 'active')
        ->count();
        $stats['sms'] = $communicationStats['sms'] ?? 0;
        $stats['whatsapp'] = $communicationStats['whatsapp'] ?? 0;
        $stats['email'] = $communicationStats['email'] ?? 0;

        // Monthly Report
        $monthlyStats = [];

        $selectedYear = $request->year ?? now()->year;

        for ($month = 1; $month <= 12; $month++) {

            $monthStart = Carbon::create($selectedYear, $month, 1)->startOfMonth();
            $monthEnd = Carbon::create($selectedYear, $month, 1)->endOfMonth();
            
             $monthlyCommunication = collect();

            if ($communicationModel) {
                $monthlyCommunication = $communicationModel::query()
                    ->whereBetween('created_at', [$monthStart, $monthEnd])
                    ->selectRaw('LOWER(type) as type, COUNT(*) as total')
                    ->groupBy(DB::raw('LOWER(type)'))
                    ->pluck('total', 'type');
            }
     
                $topStores = collect();

            if ($communicationModel) {

                $notificationTable = (new $communicationModel)->getTable();
                $tenantTable = (new $tenantModel)->getTable();

               $topStores = $communicationModel::query()
            ->join($tenantTable, "$notificationTable.tenant_id", '=', "$tenantTable.id")
            ->whereBetween("$notificationTable.created_at", [$monthStart, $monthEnd])
            ->selectRaw("
                $tenantTable.name as tenant_name,
                SUM(CASE WHEN LOWER(type) = 'sms' THEN 1 ELSE 0 END) as sms_count,
                SUM(CASE WHEN LOWER(type) = 'whatsapp' THEN 1 ELSE 0 END) as whatsapp_count,
                SUM(CASE WHEN LOWER(type) = 'email' THEN 1 ELSE 0 END) as email_count,
                COUNT(*) as total_notifications
            ")
            ->groupBy("$tenantTable.id", "$tenantTable.name")
            ->orderByDesc('total_notifications')
            ->limit(10)
            ->get();
            }
            $monthlyStats[] = [
                'month' => $monthStart->format('F'),
                'paymentGateway' => $tenantModel::where('payment_option', 'active')
                ->whereBetween('created_at', [$monthStart, $monthEnd])
                ->count(),
                'sms' => $monthlyCommunication['sms'] ?? 0,
                'whatsapp' => $monthlyCommunication['whatsapp'] ?? 0,
                'email' => $monthlyCommunication['email'] ?? 0,
                'topStores' => $topStores,
            ];
        }

        return view(
            'superadmin.report.usages',
            compact('stats', 'activeTab', 'monthlyStats')
        );
    }

   

   
    


    

  

}
