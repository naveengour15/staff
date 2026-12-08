<?php

namespace App\Http\Controllers\ServiceCenter\SC;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use App\Models\AdminUser;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;


use App\Helpers\PermissionHelper;
use App\Models\Tenant;
use App\Models\servicecenter\ServiceCenterStaff;
use App\Models\servicecenter\ServiceCenter;
use App\Models\servicecenter\ServiceTicket;


use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class SCDashboardController extends Controller implements HasMiddleware
{

    public static function middleware(): array
    {
        return [
            'auth:service-center',
            function ($request, $next) {
                if (!\App\Helpers\PermissionHelper::getServiceCenterStaffPermission('Admin')) {
                    abort(403, 'Unauthorized access.');
                }
                return $next($request);
            },
        ];
    }
    
    // public function dashboard()
    // {
    //     try {

    //         $serviceCenter = auth()->guard('service-center')->user();
    //         $tenantId = getTenantId();

            

    //         if (!$serviceCenter) {
    //             return redirect()->back()->with('error', 'Service Center not found.');
    //         }

    //         $staffs = ServiceCenterStaff::where('tenant_id', $tenantId)
    //             ->where('service_center_id', $serviceCenter->service_center_id)
    //             ->where('designation', '!=', 'Admin')
    //             ->orderBy('full_name')
    //             ->get();

    //         $tickets = ServiceTicket::where('tenant_id', $tenantId)
    //             ->where('service_center_id', $serviceCenter->service_center_id)
    //             ->orderByDesc('id')
    //             ->get();

    //         return view('servicecenter.service-center.dashboard', compact(
    //             'staffs',
    //             'serviceCenter',
    //             'tickets'
    //         ));

    //     } catch (\Exception $e) {

    //         Log::error('Service Center Dashboard Error', [
    //             'message' => $e->getMessage(),
    //             'file'    => $e->getFile(),
    //             'line'    => $e->getLine(),
    //         ]);

    //         return redirect()->back()->with('error', 'Something went wrong. Please try again.');
    //         $serviceCenter = auth()->guard('service-center')->user(); 
    //         $tenantId = getTenantId();
            
    //         if (!$serviceCenter) {
    //             return [];
    //         }
    //     }
    // }

    public function dashboard()
    {
        try {

            $serviceCenter = auth()->guard('service-center')->user();
            $tenantId = getTenantId();

            if (!$serviceCenter) {
                return redirect()->back()->with('error', 'Service Center not found.');
            }

            $serviceCenterId = $serviceCenter->service_center_id;

            $staffs = ServiceCenterStaff::where('tenant_id', $tenantId)
                ->where('service_center_id', $serviceCenterId)
                ->where('designation', '!=', 'Admin')
                ->orderBy('full_name')
                ->get();

            $ticketQuery = ServiceTicket::where('tenant_id', $tenantId)
                ->where('service_center_id', $serviceCenterId);

            // Dashboard Counts
            $totalTickets      = (clone $ticketQuery)->count();
            $openTickets       = (clone $ticketQuery)->where('status', 'open')->count();
            $closedTickets     = (clone $ticketQuery)->where('status', 'Closed')->count();
            $awaitingEngineer  = (clone $ticketQuery)->where('status', 'in_progress')->count();
            $engineersCount    = $staffs->count();

            // Recent Tickets
            $tickets = (clone $ticketQuery)
                ->latest()
                ->take(5)
                ->get();

            return view('servicecenter.service-center.dashboard', compact(
                'staffs',
                'serviceCenter',
                'tickets',
                'totalTickets',
                'openTickets',
                'closedTickets',
                'awaitingEngineer',
                'engineersCount'
            ));

        } catch (\Exception $e) {

            Log::error('Service Center Dashboard Error', [
                    'message' => $e->getMessage(),
                    'file'    => $e->getFile(),
                    'line'    => $e->getLine(),
                ]);

                return redirect()->back()->with('error', 'Something went wrong. Please try again.');
                $serviceCenter = auth()->guard('service-center')->user(); 
                $tenantId = getTenantId();
                
                if (!$serviceCenter) {
                    return [];
                }
        }
    }
}
