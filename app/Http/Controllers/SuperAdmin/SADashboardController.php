<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Carbon;
use Illuminate\Http\Request;

use App\Models\appointments\Tenant as AppointmentTenant;
use App\Models\appointments\Income as AppointmentIncome;
use App\Models\appointments\Billing as AppointmentBilling;
use App\Models\restaurant\Tenant as RestaurantTenant;
use App\Models\restaurant\Billing as RestaurantBilling;
use App\Models\restaurant\OrderTransaction;
use App\Models\electronic\EcomBilling;
use App\Models\electronic\EcomTenant;
use App\Models\electronic\Payment;
use App\Models\Tenant;
use App\Models\Billing;
use App\Models\AllWebInquiry;

class SADashboardController extends Controller
{
    /**
     * Display the admin dashboard.
     */
   
public function index(Request $request)
{
    $activeTab = $request->get('tab', 'staff');
    $currentMonthStart = Carbon::now()->startOfMonth();
    $currentMonthEnd   = Carbon::now()->endOfMonth();
    $today = Carbon::today();
    $next7Days = Carbon::today()->copy()->addDays(7);

    $dashboard = [

        'staff' => [
            'total'        => Tenant::count(),
            'active'       => Tenant::where('store_status', 'active')->count(),
            'inactive'     => Tenant::where('store_status', 'inactive')->count(),
           'free_trial' => Billing::where('payable_amount', 0)
                        ->whereRaw('LOWER(plan_name) LIKE ?', ['%free%'])
                        ->count(),
            'revenue' =>Billing::where('payment_status', 'paid')->sum('payable_amount'),
            'today_revenue' => Billing::where('payment_status', 'paid')
                            ->whereDate('created_at', today())
                            ->sum('payable_amount'),

            'weekly_revenue' => Billing::where('payment_status', 'paid')
                            ->whereBetween('created_at', [
                                now()->startOfWeek(),
                                now()->endOfWeek()
                            ])
                            ->sum('payable_amount'),
            'monthly_revenue' => Billing::where('payment_status', 'paid')
                    ->whereBetween('created_at', [$currentMonthStart, $currentMonthEnd])
                    ->sum('payable_amount'),
            'yearly_revenue' => Billing::where('payment_status', 'paid')
                    ->whereYear('created_at', now()->year)
                    ->sum('payable_amount'),
                   
            'expiring'     => Billing::whereMonth('plan_end_date', now()->month)
                            ->whereYear('plan_end_date', now()->year)
                            ->count(),
            $staffExpiryAlerts = Billing::with('tenant')
                                ->whereBetween(
                                    'plan_end_date',
                                    [now()->toDateString(), now()->copy()->addDays(7)->toDateString()]
                                )
                                ->orderBy('plan_end_date')
                                ->get(),
        ],

        'restaurant' => [
            'total'        => RestaurantTenant::count(),
            'active'       => RestaurantTenant::where('store_status', 'active')->count(),
            'inactive'     => RestaurantTenant::where('store_status', 'inactive')->count(),
          
            'free_trial' => RestaurantBilling::where('payable_amount', 0)
                                ->whereRaw('LOWER(plan_name) LIKE ?', ['%free%'])
                                ->count(),

            // 'revenue' => OrderTransaction::where('payment_status', 'paid')->sum('pay_amount'),
            'revenue' => RestaurantBilling::where('payment_status', 'paid')->sum('payable_amount'),

            'today_revenue' => RestaurantBilling::where('payment_status', 'paid')
                            ->whereDate('created_at', today())
                            ->sum('payable_amount'),

            'weekly_revenue' => RestaurantBilling::where('payment_status', 'paid')
                                ->whereBetween('created_at', [
                                    now()->startOfWeek(),
                                    now()->endOfWeek()
                                ])
                                ->sum('payable_amount'),

            'yearly_revenue' => RestaurantBilling::where('payment_status', 'paid')
                                ->whereYear('created_at', now()->year)
                                ->sum('payable_amount'),

            //current monthly
            'monthly_revenue' => RestaurantBilling::where('payment_status', 'paid')
                                ->whereBetween('created_at', [$currentMonthStart, $currentMonthEnd])
                                ->sum('payable_amount'),

             //is month me kitne plans expire hone wale hain uski count nikalna.                   
            'expiring' => RestaurantBilling::whereMonth('plan_end_date', now()->month)
                ->whereYear('plan_end_date', now()->year)
                ->count(),

            $restaurantExpiryAlerts = RestaurantBilling::with('tenant')
                                ->whereBetween(
                                    'plan_end_date',
                                    [now()->toDateString(), now()->copy()->addDays(7)->toDateString()]
                                )
                                ->orderBy('plan_end_date')
                                ->get(),

        ],

        'appointment' => [
            'total'        => AppointmentTenant::count(),
            'active'       => AppointmentTenant::where('store_status', 'active')->count(),
            'inactive'     => AppointmentTenant::where('store_status', 'inactive')->count(),
            'free_trial' => AppointmentBilling::where('payable_amount', 0)
                                ->whereRaw('LOWER(plan_name) LIKE ?', ['%free%'])
                                ->count(),
          
            //  'revenue' => AppointmentIncome::sum('amount'),
            //    'monthly_revenue' => AppointmentIncome::whereBetween(
            //                     'created_at',
            //                     [$currentMonthStart, $currentMonthEnd]
            //                 )->sum('amount'),

            'revenue' => AppointmentBilling::where('payment_status', 'paid')->sum('payable_amount'),
            'today_revenue' => AppointmentBilling::where('payment_status', 'paid')
                    ->whereDate('created_at', today())
                    ->sum('payable_amount'),

            'weekly_revenue' => AppointmentBilling::where('payment_status', 'paid')
                    ->whereBetween('created_at', [
                        now()->startOfWeek(),
                        now()->endOfWeek()
                    ])
                    ->sum('payable_amount'),

            'yearly_revenue' => AppointmentBilling::where('payment_status', 'paid')
                    ->whereYear('created_at', now()->year)
                    ->sum('payable_amount'),
            'monthly_revenue' =>AppointmentBilling::where('payment_status', 'paid')->whereBetween(
                                'created_at',
                                [$currentMonthStart, $currentMonthEnd]
                            )->sum('payable_amount'),

           'expiring' => AppointmentBilling::whereMonth('plan_end_date', now()->month)
                ->whereYear('plan_end_date', now()->year)
                ->count(),

             $appointmentExpiryAlerts = AppointmentBilling::with('tenant')
                                ->whereBetween(
                                    'plan_end_date',
                                    [now()->toDateString(), now()->copy()->addDays(7)->toDateString()]
                                )
                                ->orderBy('plan_end_date')
                                ->get(),
        ],

        'electronic' => [
            'total'        => EcomTenant::count(),
            'active'       => EcomTenant::where('store_status', 'active')->count(),
            'inactive'     => EcomTenant::where('store_status', 'inactive')->count(),
          
            'free_trial' => EcomBilling::where('payable_amount', 0)
                            ->whereRaw('LOWER(plan_name) LIKE ?', ['%free%'])
                            ->count(),
            'revenue' =>  EcomBilling::where('payment_status', 'paid')->sum('payable_amount'),
            'monthly_revenue' =>  EcomBilling::where('payment_status', 'paid')
                                ->whereBetween('created_at', [$currentMonthStart, $currentMonthEnd])
                                ->sum('payable_amount'),
            'today_revenue' => EcomBilling::where('payment_status', 'paid')
                    ->whereDate('created_at', today())
                    ->sum('payable_amount'),

            'weekly_revenue' => EcomBilling::where('payment_status', 'paid')
                    ->whereBetween('created_at', [
                        now()->startOfWeek(),
                        now()->endOfWeek()
                    ])
                    ->sum('payable_amount'),

            'yearly_revenue' => EcomBilling::where('payment_status', 'paid')
                    ->whereYear('created_at', now()->year)
                    ->sum('payable_amount'),                   

            'expiring' => EcomBilling::whereMonth('plan_end_date', now()->month)
                ->whereYear('plan_end_date', now()->year)
                ->count(),
            $electronicExpiryAlerts = EcomBilling::with('tenant')
                                ->whereBetween(
                                    'plan_end_date',
                                    [now()->toDateString(), now()->copy()->addDays(7)->toDateString()]
                                )
                                ->orderBy('plan_end_date')
                                ->get(),
        ],
    ];

    // Overall Dashboard Counts
    $totalStores =
        $dashboard['staff']['total'] +
        $dashboard['restaurant']['total'] +
        $dashboard['appointment']['total'] +
        $dashboard['electronic']['total'];

    $activeStores =
        $dashboard['staff']['active'] +
        $dashboard['restaurant']['active'] +
        $dashboard['appointment']['active'] +
        $dashboard['electronic']['active'];

    $inactiveStores =
        $dashboard['staff']['inactive'] +
        $dashboard['restaurant']['inactive'] +
        $dashboard['appointment']['inactive'] +
        $dashboard['electronic']['inactive'];

    $freeTrialStores =
        $dashboard['staff']['free_trial'] +
        $dashboard['restaurant']['free_trial'] +
        $dashboard['appointment']['free_trial'] +
        $dashboard['electronic']['free_trial'];

    $totalRevenue =
    $dashboard['staff']['revenue'] +
    $dashboard['restaurant']['revenue'] +
    $dashboard['appointment']['revenue'] +
    $dashboard['electronic']['revenue'];

    $monthlyRevenue =
     $dashboard['staff']['monthly_revenue'] +
    $dashboard['restaurant']['monthly_revenue'] +
    $dashboard['appointment']['monthly_revenue'] +
    $dashboard['electronic']['monthly_revenue'];

    $totalEnquiries = AllWebInquiry::count();
      $totalConvertedEnquiries = AllWebInquiry::where('inquiry_status', 'store_created')->count();

    // =========================
    //  7 DAYS EXPIRY ALERTS (ALL MODULES COMBINED)
    // =========================

    /*$restaurantExpiryAlerts = RestaurantBilling::with('tenant')
        ->whereBetween('plan_end_date', [$today, $next7Days])
        ->orderBy('plan_end_date')
        ->get()
        ->map(function ($item) {
            $item->type = 'Restaurant';
            return $item;
        });

    $staffExpiryAlerts = Billing::with('tenant')
        ->whereBetween('plan_end_date', [$today, $next7Days])
        ->orderBy('plan_end_date')
        ->get()
        ->map(function ($item) {
            $item->type = 'Staff';
            return $item;
        });

    $appointmentExpiryAlerts = AppointmentBilling::with('tenant')
        ->whereBetween('plan_end_date', [$today, $next7Days])
        ->orderBy('plan_end_date')
        ->get()
        ->map(function ($item) {
            $item->type = 'Appointment';
            return $item;
        });

    $electronicExpiryAlerts = EcomBilling::with('tenant')
        ->whereBetween('plan_end_date', [$today, $next7Days])
        ->orderBy('plan_end_date')
        ->get()
        ->map(function ($item) {
            $item->type = 'Electronic';
            return $item;
        });

    // merge all alerts
    $allExpiryAlerts = collect()
        ->merge($restaurantExpiryAlerts)
        ->merge($staffExpiryAlerts)
        ->merge($appointmentExpiryAlerts)
        ->merge($electronicExpiryAlerts)
        ->sortBy('plan_end_date')
        ->values();*/


    $dailyRevenueTrend = Billing::selectRaw(
        'DATE(created_at) as date,
         SUM(payable_amount) as revenue'
    )
    ->where('payment_status', 'paid')
    ->whereMonth('created_at', now()->month)
    ->whereYear('created_at', now()->year)
    ->groupBy('date')
    ->orderBy('date')
    ->get(); 

  

    $monthlyRevenueTrend = Billing::selectRaw(
    'DATE(created_at) as date,
     SUM(payable_amount) as revenue'
    )
    ->where('payment_status', 'paid')
    ->whereMonth('created_at', now()->month)
    ->whereYear('created_at', now()->year)
    ->groupBy('date')
    ->orderBy('date')
    ->get();



    $restaurantDailyRevenueTrend = RestaurantBilling::selectRaw(
        'DATE(created_at) as date,
         SUM(payable_amount) as revenue'
    )
    ->where('payment_status', 'paid')
    ->whereMonth('created_at', now()->month)
    ->whereYear('created_at', now()->year)
    ->groupBy('date')
    ->orderBy('date')
    ->get();

    $restaurantMonthlyRevenueTrend = RestaurantBilling::selectRaw(
        'DATE(created_at) as date,
        SUM(payable_amount) as revenue'
    )
    ->where('payment_status', 'paid')
    ->whereMonth('created_at', now()->month)
    ->whereYear('created_at', now()->year)
    ->groupBy('date')
    ->orderBy('date')
    ->get();

   
    $appointmentDailyRevenueTrend = AppointmentBilling::selectRaw(
        'DATE(created_at) as date,
         SUM(payable_amount) as revenue'
    )
    ->where('payment_status', 'paid')
    ->whereMonth('created_at', now()->month)
    ->whereYear('created_at', now()->year)
    ->groupBy('date')
    ->orderBy('date')
    ->get();

    $appointmentMonthlyRevenueTrend = AppointmentBilling::selectRaw(
    'DATE(created_at) as date,
     SUM(payable_amount) as revenue'
        )
        ->where('payment_status', 'paid')
        ->whereMonth('created_at', now()->month)
        ->whereYear('created_at', now()->year)
        ->groupBy('date')
        ->orderBy('date')
        ->get();
    $electronicDailyRevenueTrend = EcomBilling::selectRaw(
        'DATE(created_at) as date,
         SUM(payable_amount) as revenue'
    )
    ->where('payment_status', 'paid')
    ->whereMonth('created_at', now()->month)
    ->whereYear('created_at', now()->year)
    ->groupBy('date')
    ->orderBy('date')
    ->get();

   $electronicMonthlyRevenueTrend = EcomBilling::selectRaw(
    'DATE(created_at) as date,
     SUM(payable_amount) as revenue'
    )
    ->where('payment_status', 'paid')
    ->whereMonth('created_at', now()->month)
    ->whereYear('created_at', now()->year)
    ->groupBy('date')
    ->orderBy('date')
    ->get();
    
    return view('superadmin.dashboard', compact(
        'dashboard',
        'activeTab',
        'totalEnquiries',
        'totalStores',
        'activeStores',
        'inactiveStores',
        'freeTrialStores',
        'totalConvertedEnquiries',
        'totalRevenue' ,
        'monthlyRevenue',
        //  'allExpiryAlerts',
         'staffExpiryAlerts',
        'restaurantExpiryAlerts',
        'appointmentExpiryAlerts',
        'electronicExpiryAlerts',

          'dailyRevenueTrend',
        'monthlyRevenueTrend',

        'restaurantDailyRevenueTrend',
        'restaurantMonthlyRevenueTrend',

        'appointmentDailyRevenueTrend',
        'appointmentMonthlyRevenueTrend',

        'electronicDailyRevenueTrend',
        'electronicMonthlyRevenueTrend'
    ));
}

  
}
