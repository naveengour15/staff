<?php

namespace App\Http\Controllers\ServiceCenter;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use App\Models\AdminUser;
use App\Models\servicecenter\ServiceTicket;
use App\Models\servicecenter\ServiceCenter;
use App\Models\servicecenter\ServiceCenterStaff;
use App\Models\servicecenter\ProductPartApproval;


use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;


use App\Models\Tenant;



class AdminController extends Controller
{

    public function adminLogin()
    {
        $data = '';
        return view('servicecenter.admin.login', compact('data'));
    }

    public function login(Request $request)
    {
        $loginField = filter_var($request->input('login'), FILTER_VALIDATE_EMAIL)
            ? 'email'
            : 'mobile';

        $credentials = $request->validate([
            'login' => 'required|string',
            'password' => 'required',
        ]);

        // Find Admin User
        $user = AdminUser::where($loginField, $request->input('login'))->first();

        if (!$user) {
            return back()->withErrors([
                'login' => 'The provided credentials do not match our records.',
            ])->withInput($request->only('login'));
        }

        // Tenant Check
        $tenant = Tenant::find($user->tenant_id);

        if (!$tenant || $tenant->status === 'inactive' || $tenant->store_status === 'inactive') {
            return back()->withErrors([
                'login' => 'Your Panel inactive.',
            ])->withInput($request->only('login'));
        }

        // OTP Check
        if ($user->shouldUseOtpLogin() && !$user->isAdmin() && !$user->isSuperAdmin()) {
            return redirect()->route('service-center.admin.login')
                ->with('error', 'Please use OTP for login.');
        }

        // Password Check
        if (!Hash::check($request->input('password'), $user->password)) {
            return back()->withErrors([
                'login' => 'The provided credentials do not match our records.',
            ])->withInput($request->only('login'));
        }

        // Account Status
        if (!$user->isAllowedToLogin()) {
            return back()->withErrors([
                'login' => 'Your account has not been activated. Please contact administrator.',
            ]);
        }

        // Login Attempt
        $loginCredentials = [
            $loginField => $request->input('login'),
            'password'  => $request->input('password'),
        ];

        if (Auth::attempt($loginCredentials)) {

            $user->update([
                'last_login_at' => now(),
            ]);

            $request->session()->regenerate();

            // Set Tenant
            app()->instance('tenant', $tenant);
            $request->attributes->set('tenant', $tenant);

        

            // Service Center Session
            session([
                'service_center_login' => true,
            ]);

            // Redirect to Service Center Dashboard
            return redirect()->intended(route('admin.dashboard'));
        }

        return back()->withErrors([
            'login' => 'The provided credentials do not match our records.',
        ])->withInput($request->only('login'));
    }

    
    
    // public function dashboard()
    // {
    //     $data = '';
    //     return view('servicecenter.admin.dashboard', compact('data'));
    // }

    public function dashboard()
    {
        try {

            $tenantId = getTenantId();

            $ticketQuery = ServiceTicket::where('tenant_id', $tenantId);

            // Dashboard Counts
            $totalTickets     = (clone $ticketQuery)->count();
            $openTickets      = (clone $ticketQuery)->where('status', 'open')->count();
            $closedTickets    = (clone $ticketQuery)->where('status', 'closed')->count();
            $awaitingEngineer = (clone $ticketQuery)->where('status', 'in_progress')->count();

            $engineersCount = ServiceCenterStaff::where('tenant_id', $tenantId)
                ->where('designation', 'Engineer')
                ->count();

            // Recent Tickets
            $tickets = ServiceTicket::with([
                    'serviceCenter',
                    'engineer'
                ])
                ->where('tenant_id', $tenantId)
                ->latest()
                ->take(5)
                ->get();


            // Service Center Performance
            $serviceCenters = ServiceCenter::with('cityData')
                  ->withCount([
                    'engineers as engineers_count' => function ($q) {
                        $q->where('designation', 'Engineer');
                    },
                    'tickets as total_tickets',
                    'tickets as open_tickets' => function ($q) {
                        $q->where('status', 'Open');
                    },
                    'tickets as closed_tickets' => function ($q) {
                        $q->where('status', 'Closed');
                    }
                ])
                ->where('tenant_id', $tenantId)
                ->latest()
                 ->take(10)
                ->get();

            return view('servicecenter.admin.dashboard', compact(
                'totalTickets',
                'openTickets',
                'closedTickets',
                'awaitingEngineer',
                'engineersCount',
                'tickets',
                'serviceCenters'
            ));

        } catch (\Exception $e) {

            Log::error('Admin Dashboard Error', [
                'message' => $e->getMessage(),
                'file'    => $e->getFile(),
                'line'    => $e->getLine(),
            ]);

            return back()->with('error', 'Something went wrong.');
        }
        

    }
    
    


}