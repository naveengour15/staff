<?php

namespace App\Http\Controllers\ServiceCenter;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

use App\Models\Tenant;
use App\Models\servicecenter\ServiceCenter;
use App\Models\servicecenter\ServiceCenterStaff;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;



class AuthController extends Controller
{
    public function adminLogin()
    {
        $data = '';
        return view('servicecenter.admin.login', compact('data'));
    }


    
    public function scLogin()
    {
          $data = '';
        return view('servicecenter.service-center.login', compact('data'));
    }


    public function doLogin(Request $request)
    {
        try {
            $loginField = filter_var($request->input('login'), FILTER_VALIDATE_EMAIL)
                ? 'email'
                : 'mobile_no';

            $credentials = $request->validate([
                'login' => 'required|string',
                'password' => 'required',
            ]);

            // Find user
            $serviceCenterStaff = ServiceCenterStaff::where($loginField, $request->input('login'))->first();

            if (!$serviceCenterStaff) {
                return back()->withErrors([
                    'login' => 'The provided credentials do not match our records.',
                ])->withInput($request->only('login'));
            }

            // Check tenant
            $tenant = Tenant::find($serviceCenterStaff->tenant_id);

            if (!$tenant || $tenant->status === 'inactive' || $tenant->store_status === 'inactive') {
                return back()->withErrors([
                    'login' => 'Your Panel inactive.',
                ])->withInput($request->only('login'));
            }

            // Check service center
            $serviceCenter = ServiceCenter::find($serviceCenterStaff->service_center_id);

            if (!$serviceCenter || $serviceCenter->status === 'inactive') {
                return back()->withErrors([
                    'login' => 'Your Service Center inactive.',
                ])->withInput($request->only('login'));
            }

            // Verify password
            if (!Hash::check($request->input('password'), $serviceCenterStaff->password)) {
                return back()->withErrors([
                    'login' => 'The provided credentials do not match our records.',
                ])->withInput($request->only('login'));
            }

            // Check login permission
            if (!$serviceCenterStaff->isAllowedToLogin()) {
                return back()->withErrors([
                    'login' => 'Your account has not been activated. Please contact administrator.',
                ]);
            }

            // Login
            $loginCredentials = [
                $loginField => $request->input('login'),
                'password' => $request->input('password'),
            ];

            if (Auth::guard('service-center')->attempt($loginCredentials)) {

                $serviceCenterStaff->update([
                    'last_login_at' => now(),
                ]);

                $request->session()->regenerate();

                // Set tenant
                if ($tenant) {
                    $request->attributes->set('tenant', $tenant);
                    app()->instance('tenant', $tenant);
                }

                $designation = strtolower($serviceCenterStaff->designation);

                if ($designation === 'admin') {
                    return redirect()->intended(route('service-center.sc.dashboard'));
                }

                if ($designation === 'engineer') {
                    return redirect()->intended(route('service-center.engineer.dashboard'));
                }

                Auth::guard('service-center')->logout();

                return back()->withErrors([
                    'login' => 'You are not authorized to login. User designation not found. Please contact administrator.',
                ])->withInput($request->only('login'));
            }

            return back()->withErrors([
                'login' => 'The provided credentials do not match our records.',
            ])->withInput($request->only('login'));

        } catch (\Throwable $e) {

            Log::error('Service Center Login Error', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
                'login' => $request->input('login'),
                'ip' => $request->ip(),
                'url' => $request->fullUrl(),
            ]);

            return back()->withErrors([
                'login' => 'Something went wrong. Please try again later.',
            ])->withInput($request->only('login'));
        }
    }

    public function logout(Request $request)
    {
        $serviceCenter = auth()->guard('service-center')->user(); 
        $url = 'service-center.sc.login';
        if($serviceCenter->designation == 'Engineer'){
            $url = 'service-center.engineer.login';
        }
        
        Auth::guard('service-center')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route($url)->with('success', 'You have been logged out.');
    }
}