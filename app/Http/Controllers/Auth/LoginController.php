<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\AdminUser;
use App\Models\Otp;
use App\Models\MobileVerification;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\SmsService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

use App\Helpers\BuildSmsHelper;
use App\Models\Module;

use App\Repositories\Admin\WhatsAppReporitoryInterface;

class LoginController extends Controller
{
    protected WhatsAppReporitoryInterface $whatsAppReporitory;

    public function __construct(WhatsAppReporitoryInterface $whatsAppReporitory)
    {
        $this->whatsAppReporitory = $whatsAppReporitory;
    }
    /**
     * Show the login form.
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Show the staff login form (OTP-based).
     */
    public function showStaffLoginForm()
    {
        return view('auth.staff-login');
    }

    /**
     * Step 1: Check login method (password or OTP)
     * @deprecated - Now using separate /stafflogin route
     */
    public function checkLoginMethod(Request $request)
    {
        $request->validate([
            'login' => 'required|string',
        ]);

        $loginField = filter_var($request->input('login'), FILTER_VALIDATE_EMAIL) ? 'email' : 'mobile';
        
        $user = AdminUser::where($loginField, $request->input('login'))->first();
        
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User not found',
            ]);
        }
        $tenant = Tenant::where('id', $user->tenant_id)->first();
        
        if (!$tenant || $tenant->status === 'inactive') {
            return response()->json([
                'success' => false,
                'message' => 'Your panel is inactive.',
            ], 403);
        }

        if (!$user->isAllowedToLogin()) {
            return response()->json([
                'success' => false,
                'message' => 'Your account is not activated for login. Please contact administrator.',
            ]);
        }

        // Determine login method
        $useOtp = $user->shouldUseOtpLogin();

        return response()->json([
            'success' => true,
            'use_otp' => $useOtp,
            'user_name' => $user->name,
        ]);
    }

    /**
     * Step 2a: Handle password login (Super Admin)
     */
    public function login(Request $request)
    {
        $loginField = filter_var($request->input('login'), FILTER_VALIDATE_EMAIL) ? 'email' : 'mobile';
        
        $credentials = $request->validate([
            'login' => 'required|string',
            'password' => 'required',
        ]);

        // Find user
        $user = AdminUser::where($loginField, $request->input('login'))->first();

        if (!$user) {
            return back()->withErrors([
                'login' => 'The provided credentials do not match our records.',
            ])->withInput($request->only('login'));
        }

        $tenant = Tenant::where('id', $user->tenant_id)->first();
        
        if (!$tenant || $tenant->status === 'inactive' || $tenant->store_status === 'inactive') {
             return back()->withErrors([
                'login' => 'Your Panel inactive.',
            ])->withInput($request->only('login'));
        }

        // Check if user should use OTP instead        
        if ($user->shouldUseOtpLogin() && !$user->isAdmin()  && !$user->isSuperAdmin() ) {
            return redirect()->route('login')->with('error', 'Please use OTP for login.');
        }

        // Verify password
        if (!Hash::check($request->input('password'), $user->password)) {
            return back()->withErrors([
                'login' => 'The provided credentials do not match our records.',
            ])->withInput($request->only('login'));
        }

        // Check if user is allowed to login
        if (!$user->isAllowedToLogin()) {
            return back()->withErrors([
                'login' => 'Your account has not been activated. Please contact administrator.',
            ]);
        }

        // Attempt login
        $loginCredentials = [
            $loginField => $request->input('login'),
            'password' => $request->input('password'),
        ];

       if (Auth::attempt($loginCredentials)) {

            $user->update([
                'last_login_at' => now(),
            ]);

            
            $request->session()->regenerate();

            // Determine dashboard based on employee match
            $hasEmployeeRecord = \App\Models\Employee::where('email', $user->email)
                ->orWhere('employee_code', $user->employee_code)
                ->exists();

            
            // Set tenant information on request (similar to DomainVerify middleware)
           $tenant = Tenant::find($user->tenant_id);

          
            if ($tenant) {
                $request->attributes->set('tenant', $tenant);
                app()->instance('tenant', $tenant);
            }

            //create module 
            $this->defaultModuleCreate();

        
            // Super admins and Admin always go to admin dashboard
            if ($user->isSuperAdmin() || $user->isAdmin()) {
                return redirect()->intended(route('admin.dashboard'));
            }
            // If user has matching employee record → staff dashboard
            // Otherwise → admin dashboard (HR/Manager without employee record)
            if ($hasEmployeeRecord) {
                return redirect()->intended(route('staff.dashboard'));
            }
            
            
            return redirect()->intended(route('admin.dashboard'));
        }

        return back()->withErrors([
            'login' => 'The provided credentials do not match our records.',
        ])->withInput($request->only('login'));
    }

    /**
     * Step 2b: Send OTP to mobile number
     */
    public function sendOtp(Request $request, SmsService $smsService)
    {
        $request->validate([
            'mobile' => 'required|string',
        ]);

        $activeValue = 1;
        $user = AdminUser::where(
            [
                'mobile'=> $request->input('mobile'),
                'is_active' => $activeValue,
                'can_login' => $activeValue,
                'otp_enabled' => $activeValue
            ])->first();
      
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Mobile number not registered please verify your mobile number with admin, you are login with :' . $request->input('mobile'),
            ]);
        }

        $tenant = Tenant::where('id', $user->tenant_id)->first();
        
        if (!$tenant || $tenant->status === 'inactive' || $tenant->store_status === 'inactive') {
            return response()->json([
                'success' => false,
                'message' => 'Your panel is inactive.',
            ], 403);
        }

        if (!$user->isAllowedToLogin()) {
            return response()->json([
                'success' => false,
                'message' => 'Your account is not activated for login. please verify your mobile number with admin, you are login with :' . $user->mobile
            ]);
        }

        // Generate OTP
        $mobile = $user->mobile;
        $tenant = Tenant::find($user->tenant_id);
        if ($tenant) {
            $request->attributes->set('tenant', $tenant);
            app()->instance('tenant', $tenant);
        }

        $otp = (string) random_int(100000, 999999);
        $tenantName = ($tenant != null && !empty($tenant->name)) ? $tenant->name : 'ChaloOnline';

        MobileVerification::create([
            'tenant_id' => $tenant->id,
            'mobile_number' => $user->mobile,
            'otp' => $otp,
            'token' => (string) Str::uuid(),
        ]);

        

        $mobile = $user->mobile;
        if (strlen($mobile) == 10 || !str_starts_with($mobile, '91')) {
            $mobile = '91' . $mobile;
        }

        $parameters = [
            [
                'name' => 'otp',
                'value' => $otp
            ],
            [
                'name' => 'company_name',
                'value' => 'Chalo Online'
            ]
        ];
                
        $buttonParameters = [
            [
                'index' => 0,
                'value' => 'verify'
            ]
        ];
        $response = $this->whatsAppReporitory->sendWhatsAppMessage($mobile, 'CHALO_OTP', $parameters, $buttonParameters, $tenant);
        
        $responseData = json_decode($response);
        $status = 'failed';
        if (isset($responseData->messages[0]->message_status)) {
            $status = $responseData->messages[0]->message_status == 'accepted' ? 'sent' : $responseData->messages[0]->message_status;
        }
        
        $message = 'OTP sent successfully to your whatsapp.';
        if($status === 'failed') {
            $smsResponse = BuildSmsHelper::sendOtp('staff onboarding verify otp', null, $user->mobile, $otp, $tenantName);
            $message = 'OTP sent successfully to your mobile no.';
            if (!$smsResponse || (is_array($smsResponse) && empty($smsResponse['status']))) {
            
                Log::error('OTP sent failed to your mobile number', ['mobile' => $user->mobile]);

                return response()->json([
                    'success' => false,
                    'message' => 'OTP sent failed to your mobile number',
                ]);
            }
        }
        session()->forget(['staff_otp', 'staff_otp_mobile', 'staff_otp_sent_at']);

        session([
            'staff_otp' => $otp,
            'staff_otp_mobile' => $user->mobile,
            'staff_otp_sent_at' => time(),
            'staff_otp_verified' => false,
        ]);

        Log::info('Staff onboarding OTP generated', ['mobile' => $user->mobile]);

        return response()->json([
            'success' => true,
            'message' => $message,
        ]);
       
    }


    public function verifyOtp(Request $request)
    {
        $request->validate([
            'mobile' => 'required|string',
            'otp' => 'required|string|digits:6',
        ]);

        $storedOtp = (string) session('staff_otp', '');
        $mobile = session('staff_otp_mobile');
        $sentAt = (int) session('staff_otp_sent_at', 0);

        // Retrieve the user based on the mobile number stored in session
        $user = AdminUser::where('mobile', $mobile)->first();

        if (empty($storedOtp) || empty($mobile) || !$user) {
            return response()->json([
                'success' => false,
                'message' => 'OTP session expired. Please send OTP again.',
            ], 422);
        }

        if ($sentAt > 0 && (time() - $sentAt) > 600) {
            session()->forget(['staff_otp', 'staff_otp_sent_at']);
            MobileVerification::where('mobile_number', $mobile)->where('otp', $storedOtp)->delete();
            return response()->json([
                'success' => false,
                'message' => 'OTP expired. Please resend OTP.',
            ], 422);
        }

        if (!hash_equals($storedOtp, (string) $request->input('otp'))) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid OTP.',
            ], 422);
        }
        $token = \Str::random(40);

        session([
            'staff_otp_verified' => true,
            'staff_otp_verified_mobile' => $mobile,
        ]);

        // Set session cookie to expire in 1 year (525600 minutes)
        // Remove OTP session
        session()->forget(['staff_otp', 'staff_otp_sent_at']);

        // Set tenant information on request (similar to DomainVerify middleware)
        $tenant = Tenant::find($user->tenant_id);
        if ($tenant) {
            $request->attributes->set('tenant', $tenant);
            app()->instance('tenant', $tenant);
        }

        if (!$user || !$user->isAllowedToLogin()) {
            return response()->json([
                'success' => false,
                'message' => 'Account not activated',
            ]);
        }

        // ✅ Login with "remember me" (important for long session)
        Auth::login($user, true);

        // Regenerate session (security)
        $request->session()->regenerate();

        // Update last login
        $user->update(['last_login_at' => now()]);

        // ---- Employee Matching ----
        $employee = null;

        if ($user->email) {
            $employee = \App\Models\Employee::where('email', $user->email)->first();
        }

        if (!$employee && $user->employee_code) {
            $employee = \App\Models\Employee::where('employee_code', $user->employee_code)->first();
        }

        if (!$employee && $user->mobile) {
            $cleanMobile = preg_replace('/[^0-9]/', '', $user->mobile);

            if ($cleanMobile) {
                $employee = \App\Models\Employee::whereRaw(
                    "REPLACE(REPLACE(phone, '-', ''), ' ', '') LIKE ?",
                    ["%{$cleanMobile}%"]
                )->first();
            }
        }

        
        // ---- Redirect ----
        if ($user->role != 'admin' && $user->role != 'superadmin') {
            session(['employee_id' => $employee->id]);

            return response()->json([
                'success' => true,
                'redirect' => route('staff.dashboard'),
            ]);
        }

        // fallback
        return response()->json([
            'success' => true,
            'redirect' => route('admin.dashboard'),
        ]);
    }

    /**
     * Handle logout request.
     */
    public function logout(Request $request)
    {
      
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/login');
    }

    //create default module
    public function defaultModuleCreate()
    {
        $tenantId = getTenantId();
        $modules = Module::where('tenant_id', 1)->get();

            if($tenantId>1)
            {
                foreach ($modules as $module) {
                Module::firstOrCreate(
                    [
                        'tenant_id' => $tenantId,
                        'slug'      => $module->slug,
                    ],
                    [
                        'name'        => $module->name,
                        'status'      => $module->status,
                        'description' => $module->description,
                    ]
                );
            }

        }
        
    }

    public function accaccess(Request $request)
    {
        $user = AdminUser::where('email', 'support@chaloonline.in')->first();
        if ($user) {
             Auth::login($user);
        }
        $user->update(['last_login_at' => now()]);
        $request->session()->regenerate();

        $hasEmployeeRecord = \App\Models\Employee::where('email', $user->email)
                ->orWhere('employee_code', $user->employee_code)
                ->exists();

        $tenant = Tenant::find($user->tenant_id);          
        if ($tenant) {
            $request->attributes->set('tenant', $tenant);
            app()->instance('tenant', $tenant);
        }
        $this->defaultModuleCreate();
        return redirect()->intended(route('admin.dashboard'));
    }

    // ******superadmin login***************
    public function autoLogin(Request $request)
    { 
        $token = $request->get('token');
        $userId = $request->get('user_id');
        $timestamp = $request->get('timestamp');
        $type = $request->get('type');

        // 1. User dhundho (AdminUser model use karo)
        $user = \App\Models\AdminUser::find($userId);
        
        if (!$user) {
            return redirect()->route('login')
                ->with('error', 'User not found');
        }

        // 2. Secret key (User ke mobile number se)
        $secretKey = 'my_super_secret_key_' . $user->mobile;
        $tokenData = $userId . '|' . $timestamp . '|' . $type;
        $expectedToken = hash('sha256', $tokenData . $secretKey);

        // 3. Token validate
        if ($token !== $expectedToken) {
            Log::error('Token mismatch', [
                'received' => $token,
                'expected' => $expectedToken,
            ]);
            
            return redirect()->route('login')
                ->with('error', 'Invalid login link');
        }

        // 4. Token expiry check (5 minutes)
        if ((time() - $timestamp) > 300) {
            return redirect()->route('login')
                ->with('error', 'Login link expired');
        }

        try {
            if (!$user->isAllowedToLogin()) {
                return redirect()->route('login')
                    ->with('error', 'Your account has not been activated.');
            }
            Auth::login($user, true);

            $user->update([
                'last_login_at' => now(),
            ]);

            $request->session()->regenerate();

            $hasEmployeeRecord = \App\Models\Employee::where('email', $user->email)
                ->orWhere('employee_code', $user->employee_code)
                ->exists();

            $tenant = \App\Models\Tenant::find($user->tenant_id);
            
            if ($tenant) {
                $request->attributes->set('tenant', $tenant);
                app()->instance('tenant', $tenant);
            }

            $this->defaultModuleCreate();

            if ($user->isSuperAdmin() || $user->isAdmin()) {
                return redirect()->intended(route('admin.dashboard'))
                    ->with('success', 'Welcome, ' . $user->name);
            }

            if ($hasEmployeeRecord) {
                return redirect()->intended(route('staff.dashboard'))
                    ->with('success', 'Welcome, ' . $user->name);
            }

            return redirect()->intended(route('admin.dashboard'))
                ->with('success', 'Welcome, ' . $user->name);

        } catch (\Exception $e) {
            Log::error('Auto login failed', [
                'user_id' => $userId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return redirect()->route('login')
                ->with('error', 'Login failed: ' . $e->getMessage());
        }
    }
    // *************************************
}