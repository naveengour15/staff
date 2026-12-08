<?php

namespace App\Http\Controllers\ServiceCenter\Engineer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

use App\Models\servicecenter\ServiceTicket;



use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class EnDashaboardController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            'auth:service-center',
            function ($request, $next) {
                if (!\App\Helpers\PermissionHelper::getServiceCenterStaffPermission('Engineer')) {
                    abort(403, 'Unauthorized access.');
                }
                return $next($request);
            },
        ];
    }


    public function dashboard()
    {
        try {
            $profile = auth()->guard('service-center')->user();
            $tenantId = getTenantId();

            if (!$profile) {
                return redirect()->back()->with('error', 'Service Center not found.');
            }

            $query = ServiceTicket::where('tenant_id', $tenantId)
                ->where('service_center_id', $profile->service_center_id) // Change if required
                ->where('engineer_id', $profile->id);

            $pendingTicket = (clone $query)
                ->where('status', 'open')
                ->count();

            $closeTicket = (clone $query)
                ->where('status', 'close')
                ->count();

            $totalTicket = (clone $query)->count();

            $tickets = (clone $query)
                ->orderByDesc('id')
                ->paginate(5);

            return view('servicecenter.engineer.dashboard', compact(
                'tickets',
                'totalTicket',
                'pendingTicket',
                'closeTicket'
            ));
        } catch (\Throwable $e) {

            Log::error('Engineer Dashboard Error', [
                'message'      => $e->getMessage(),
                'file'         => $e->getFile(),
                'line'         => $e->getLine(),
                'trace'        => $e->getTraceAsString(),
                'engineer_id'  => auth()->guard('service-center')->id(),
                'tenant_id'    => getTenantId(),
                'ip'           => request()->ip(),
                'url'          => request()->fullUrl(),
            ]);

            return redirect()->back()->with('error', 'Something went wrong. Please try again later.');
        }
    }
    


    
    

/********************************************* END *********************************************/ 
}