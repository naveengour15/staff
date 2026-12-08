<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminUser;
use Illuminate\Http\Request;
use App\Models\AllWebInquiry;
use App\Models\State;
use App\Models\City;
use App\Models\Tenant;
use App\Models\Employee;
use App\Models\electronic\EcomWebEnquiry;
use App\Models\electronic\EcomTenant;
use App\Models\electronic\User as EcomUser;
use App\Models\electronic\EcomBilling;
use App\Models\electronic\EcomCustomerCategory;
use App\Models\restaurant\User as RestaurantUser;
use App\Models\restaurant\Tenant as RestaurantTenant;
use App\Models\restaurant\WebEnquiry as RestaurantWebEnquiry;
use App\Models\restaurant\Billing as RestaurantBilling;
use App\Models\appointments\Billing as AppointmentBilling;
use App\Models\appointments\Tenant as AppointmentTenant;
use App\Models\appointments\User as AppointmentUser;
use App\Models\appointments\WebEnquiry as AppointmentWebEnquiry;
use App\Models\quiz\Tenant as QuizTenant;
use App\Models\quiz\WebEnquiry as QuizWebEnquiry;
use App\Models\quiz\User as QuizUser;
use App\Models\quiz\Billing as QuizBilling;

use App\Models\Attendance;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

use App\Repositories\Admin\WhatsAppReporitoryInterface;
use PhpParser\Node\Expr\FuncCall;
use Carbon\Carbon;
use App\Models\Billing;

class AllWebInquiryController extends Controller
{
    protected WhatsAppReporitoryInterface $whatsAppReporitory;

    public function __construct(WhatsAppReporitoryInterface $whatsAppReporitory)
    {
        $this->whatsAppReporitory = $whatsAppReporitory;
    }

    public function getCities(Request $request)
    {
        $request->validate([
            'state_id' => 'required|exists:states,id'
        ]);

        $cities = City::where('state_id', $request->state_id)
            ->orderBy('name')
            ->get();

        return response()->json([
            'status' => true,
            'data' => $cities
        ]);
    }
   

    public function createstore()
    {
        try {
            $states = State::where('status','active')
                ->orderBy('name')
                ->wherenull('deleted_at')
                ->get();

        
            return view('admin.webInquiry.createstore', compact('states'));

        } catch (\Throwable $e) {

            Log::error('CreateStore Error: '.$e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);

            return back()->with('error', 'Something went wrong');
        }
    }

    /* ================= SEND OTP ================= */

    public function sendOtp(Request $request)
    {
        try {

            $request->validate([
                'phone' => 'required|digits:10'
            ]);

            $phone = $request->phone;
            $otp = rand(100000, 999999);

            //$existing = AllWebInquiry::where('phone', $phone)->first();
           
            // /* ================= BLOCK IF COMPLETED ================= */
            // if ($existing && $existing->current_step >= 5) {
            //     return response()->json([
            //         'status' => 'blocked',
            //         'message' => 'Aapki inquiry pehle se submit ho chuki hai.'
            //     ]);
            // }

            /* ================= RESUME FLOW ================= */
            // if ($existing && $existing->otp_verify === 'confirm' && $existing->current_step < 5) {

            //     return response()->json([
            //         'status' => 'resume',
            //         'message' => 'Resume data fetched',
            //         'enquiry_id' => $existing->id,
            //         'current_step' => $existing->current_step,
            //         'data' => $existing
            //     ]);
            // }

            // /* ================= EXISTING (pending user) ================= */
            // if ($existing) {

            //     $existing->update([
            //         'otp' => $otp,
            //         'otp_verify' => 'pending',
            //     ]);

            //     $inquiry = $existing;

            // } else {

                $inquiry = AllWebInquiry::create([
                    'phone' => $phone,
                    'otp' => $otp,
                    'otp_verify' => 'pending',
                    'current_step' => 1,
                ]);
           // }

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
            $tenant = Tenant::find(1);

            $this->whatsAppReporitory->sendWhatsAppMessage($phone, 'CHALO_OTP', $parameters, $buttonParameters, $tenant);
            

            /* ================= SEND OTP ================= */

            return response()->json([
                'status' => true,
                'message' => 'OTP sent successfully',
                'enquiry_id' => $inquiry->id,
                'current_step' => $inquiry->current_step
            ]);

        } catch (\Throwable $e) {

            Log::error('Send OTP Error: '.$e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'status' => false,
                'message' => 'OTP send failed'
            ], 500);
        }
    }

    public function verifyOtp(Request $request)
    {
        try {

            $request->validate([
                'phone' => 'required|digits:10',
                'otp' => 'required|digits:6'
            ]);

            $inquiry = AllWebInquiry::where('phone', $request->phone)
                ->where('otp', $request->otp)
                ->first();

            if (!$inquiry) {
                return response()->json([
                    'status' => false,
                    'message' => 'Invalid OTP'
                ]);
            }

            // IMPORTANT FIX
            $inquiry->otp_verify = 'confirm';

            if ($inquiry->current_step < 2) {
                $inquiry->current_step = 2;
            }

            $inquiry->otp = null;
            $inquiry->save();

            return response()->json([
                'status' => true,
                'enquiry_id' => $inquiry->id,
                'current_step' => $inquiry->current_step,
                'data' => $inquiry
            ]);

        } catch (\Throwable $e) {

            return response()->json([
                'status' => false,
                'message' => 'OTP verification failed'
            ], 500);
        }
    }

    /* ================= SAVE STEP ================= */
    public function saveStep(Request $request)
    {
        try {

            $request->validate([
                'id' => 'required|exists:all_web_inquiries,id',
                'step' => 'required|integer'
            ]);

            $inquiry = AllWebInquiry::findOrFail($request->id);

            switch($request->step){

                case 2:
                    $request->validate([
                        'business_name' => 'required|string|max:255',
                        'email' => 'required|email|max:255',
                    ]);
                    $inquiry->update([
                        'business_name' => $request->business_name,
                        'email' => $request->email,
                        'current_step' => 3
                    ]);
                    break;

                case 3:
                     $request->validate([
                        'business_type' => 'required|in:staff,electronic,restaurant,appointment,quiz',
                    ]);
                    $inquiry->update([
                        'business_type' => $request->business_type,
                        'current_step' => 4
                    ]);
                    break;

                /*case 4:
                    $inquiry->update([
                        'state' => $request->state,
                        'city' => $request->city,
                        'address' => $request->address,
                        'current_step' => 5,
                        'inquiry_status' => 'pending',
                        'updated_by_name' => $inquiry->business_name
                    ]);
                    $this->createTenant($inquiry);
                    break;*/


                    case 4:
                      $request->validate([
                                'state'   => 'required|exists:states,id',
                                'city'    => 'required|string|max:255',
                                'address' => 'required|string|max:500',
                        ]);
                        $inquiry->update([
                            'state' => $request->state,
                            'city' => $request->city,
                            'address' => $request->address,
                            'current_step' => 5,
                            'inquiry_status' => 'pending',
                            'updated_by_name' => $inquiry->business_name
                        ]);

                        // Fresh inquiry data load karo
                        $inquiry = AllWebInquiry::find($request->id);

                        $alreadyExists = $this->checkAlreadyRegistered($inquiry);

                           
                        if ($alreadyExists) {

                            $inquiry->update([
                                'tenant_id'      =>  $alreadyExists->id,
                                'inquiry_status' => 'store_created'
                           ]);

                            return response()->json([
                                'status' => false,
                                'message' => 'This mobile number is already registered for selected business type.'
                            ]);
                        }

                        $this->createTenant($inquiry);

                        break;
            }

            // ******login url*************
            $loginUrl = route('login');

            switch ($inquiry->business_type) {
                case 'restaurant':
                    $loginUrl = 'https://restaurant.chaloonline.in/admin';
                    break;

                case 'electronic':
                    $loginUrl =  'https://chaloonline.in/retailersadmin/login';
                    break;

                case 'staff':
                    $loginUrl = 'https://staff.chaloonline.in/login';
                    break;

                case 'appointment':
                    $loginUrl = 'https://appointment.chaloonline.in/admin';
                    break;
                case 'quiz':
                    $loginUrl = 'https://fsrquiz.chaloonline.in/login';
                    break;
            }
            // ******login url udpate*************

            return response()->json([
                'status' => true,
                'login_url' => $loginUrl,
                'message' => 'Step saved successfully'
            ]);

        } catch (\Throwable $e) {

            Log::error('Save Step Error: '.$e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'status' => false,
                'message' => 'Step save failed'
            ], 500);
        }
    }

    public function generateEmployeeCode($name)
    {
        $prefix = strtoupper(substr($name, 0, 5));
        return $prefix . '0001';     
    }

    public function adminIndex(Request $request)
    {
        $query = AllWebInquiry::query();

       

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('phone', 'like', "%{$search}%")
                  ->orWhere('business_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('city', 'like', "%{$search}%")
                  ->orWhere('state', 'like', "%{$search}%");
            });
        }

        if ($request->filled('inquiry_status')) {
            $query->where('inquiry_status', $request->inquiry_status);
        }

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereDate('created_at', '>=', $request->start_date)
                  ->whereDate('created_at', '<=', $request->end_date);
        }

        //$inquiries = $query->orderBy('created_at', 'desc')->paginate(20);
         $inquiries = $query
            ->with('stateRelation')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('admin.webInquiry.index', compact('inquiries'));
    }

    public function activeUser(Request $request)
    {
        try {
            $active = $request->active ?? 0;

            $query = \App\Models\Attendance::whereNotNull('day_in')
                ->whereIn('status', ['present', 'half_day', 'late'])
                ->where('date', '<=', now()->toDateString());

            if ($active != 1) {
                $query->whereNull('day_out');
            }

            $attendances = $query->get();
            
            foreach ($attendances as $attendance) {
                $attendance->deactivateAdminUser($active);
            }          

        } catch (\Throwable $e) {

            return response()->json([
                'status' => false,
                'message' => 'failed'
            ], 500);
        }
    }


    private function checkAlreadyRegistered($inquiry)
    {
        if ($inquiry->business_type == 'staff') {
            // return Tenant::where('phone', $inquiry->phone)->exists();
            return Tenant::where('phone', $inquiry->phone)->first();
        } elseif ($inquiry->business_type == 'electronic') {
            return EcomTenant::where('phone', $inquiry->phone)->first();
        } elseif ($inquiry->business_type == 'restaurant') {
            return RestaurantTenant::where('phone', $inquiry->phone)->first();
        }elseif ($inquiry->business_type == 'appointment') {   
            return AppointmentTenant::where('phone', $inquiry->phone)->first();
        }elseif ($inquiry->business_type == 'quiz') {   
            return QuizTenant::where('phone', $inquiry->phone)->first();
        }

        return false;
    }

    public function createTenant($inquiry)
    {
        if ($inquiry->business_type == 'staff') {
           $this->createStaff($inquiry);
        }elseif ($inquiry->business_type == 'electronic') {  
           $this->createElectronic($inquiry); 
        }
        elseif ($inquiry->business_type == 'restaurant') {   
            $this->createRestaurant($inquiry); 
        }
        elseif ($inquiry->business_type == 'appointment') {   
            $this->createAppointment($inquiry); 
        }elseif ($inquiry->business_type == 'quiz') {   
             $this->createQuiz($inquiry); 
        } else {
            Log::error('Tenant Creation Failed', [
                'message' => 'business type not found',
                'line' => '321',
                'file' => 'AllWebInquiryController',
            ]);
            return [
                'success' => false,
                'message' => 'business type not found',
            ];
        }
    }

    public function createStaff($inquiry)
    {
        try {
        
            DB::beginTransaction();

            $subDomain = Str::slug($inquiry->business_name);
            $domain = $subDomain . '.chaloonline.in';

            $passKey = 'Admin@00';
            $password = Hash::make($passKey);

            $employeeCode = $this->generateEmployeeCode($inquiry->business_name);

            $adminUser = AdminUser::create([               
                'name' => $inquiry->business_name,
                'email' => $inquiry->email,
                'mobile' => $inquiry->phone,
                'login_method' => 'otp',
                'password' => $password,
                'role' => 'admin',
                'role_id' => 1,
                'employee_code' => $employeeCode,
                'is_active' => 1,
                'can_login' => 1,
                'otp_enabled' => 1,
            ]);

            $tenant = Tenant::create([
                'user_id' => $adminUser->id,
                'name' => $inquiry->business_name,
                'slug' => $subDomain,
                'email' => $inquiry->email,
                'phone' => $inquiry->phone,
                'domain' => $domain,
                'sub_domain' => $subDomain,
                'address' => $inquiry->address,
                'state' => $inquiry->state,
                'city' => $inquiry->city,
                'status' => 'active',
                'online_status' => 'offline',
                'store_status' => 'active',
                'theme' => 'webapp',
                'updated_by_name' => $inquiry->business_name,
                'updated_by_role' => 1,
            ]);
        
            Employee::create([
                'tenant_id' => $tenant->id,
                'employee_code' => $employeeCode,
                'full_name' => $inquiry->business_name,
                'email' => $inquiry->email,
                'phone' => $inquiry->phone,
                'current_address' => $inquiry->address,
                'current_state' => $inquiry->state,
                'current_city' => $inquiry->city,
                'permanent_address' => $inquiry->address,
                'permanent_state' => $inquiry->state,
                'permanent_city' => $inquiry->city,
                'current_step' => 6,
                'role_id' => 1,
                'position' => 'admin',
                'department' => 'admin',
                'status' => 'active',
                'date_of_joining' => now()->toDateString(),
                'emp_start_date' => now()->toDateString(),
            ]);

            $adminUser->update([
                'tenant_id' => $tenant->id,
            ]);

            $updatedInquiry = AllWebInquiry::where('id', $inquiry->id)->update([
                'inquiry_status' => 'store_created',
                'tenant_id' => $tenant->id]);

            $this->updateOrCreateBilling($tenant->id, $inquiry);

            DB::commit();
            
            $parameters = [
                [
                    'name' => 'store_or_user_name',
                    'value' => $inquiry->business_name
                ],
                [
                    'name' => 'email',
                    'value' => $inquiry->email
                ],

                [
                    'name' => 'password',
                    'value' => $passKey
                ],
                [
                    'name' => 'url',
                    'value' => $domain
                ]
            ];
                    
            $buttonParameters = [];
            
            $this->whatsAppReporitory->sendWhatsAppMessage($inquiry->phone, 'CHALO_ACCOUNT_CREATED', $parameters, $buttonParameters);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Tenant Creation Failed', [
                'message' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile(),
            ]);
            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    public function createElectronic($inquiry)
    {
        try {
            DB::beginTransaction();

            $subDomain = Str::slug($inquiry->business_name);
            $domain = $subDomain . '.chaloonline.in';

            $prefix = strtoupper(substr($subDomain, 0, 3));

            $passKey = 'Admin@00';
            $password = Hash::make($passKey);
                    
            $ecomInquiry = EcomWebEnquiry::create([
                'name'                => $inquiry->business_name,
                'google_email'        => $inquiry->email,
                'phone'              => $inquiry->phone,
                'otp_verify'          => 'confirm',
                'shop'                => 'shop',
                'state'               => $inquiry->state,
                'city'                => $inquiry->city,
                'address'             => $inquiry->address,
                'website_theme'       => 'webapp6',
                'website_theme_name'  => 'webapp6',
                'domain'              => $domain,
            ]);

            $user = EcomUser::create([
                'name'          => $inquiry->business_name,
                'email'         => $inquiry->email,
                'mobile_number' => $inquiry->phone,
                'username'      => $inquiry->business_name,
                'password'      => $password,
            ]);

            $tenant = EcomTenant::create([
                'user_id'        => $user->id,
                'name'           => $inquiry->business_name,
                'slug'           => $domain,
                'domain'         => $domain,
                'sub_domain'     => $subDomain,
                'prefix'         => $prefix,
                'email'          => $inquiry->email,
                'phone'          => $inquiry->phone,
                'state'          => $inquiry->state,
                'city'           => $inquiry->city,
                'address'        => $inquiry->address,
                'status'         => 'active',
                'payment_option' => 'inactive',
                'store_status'   => 'active',
                'theme'          => 'webapp6',
            ]);

            $user->update([
                'org_id' => $tenant->id,
            ]);

            $ecomInquiry->update([
                'inquiry_status' => 'completed',
            ]);
         

            $updatedInquiry = AllWebInquiry::where('id', $inquiry->id)->update([
                'inquiry_status' => 'store_created',
                'tenant_id' => $tenant->id]);

            $this->updateOrCreateBilling($tenant->id, $inquiry);

            $this->createTenantCustomerCategory($tenant->id);


            DB::commit();

        } catch (\Exception $e) {

            DB::rollBack();

            Log::error('Electronic Tenant Creation Failed', [
                'message' => $e->getMessage(),
                'line'    => $e->getLine(),
                'file'    => $e->getFile(),
            ]);

            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    public function createRestaurant($inquiry)
    {
        try {
            DB::beginTransaction();

            $subDomain = Str::slug($inquiry->business_name);
            $domain = $subDomain . '.chaloonline.in';

            $prefix = strtoupper(substr($subDomain, 0, 3));

            $passKey = 'Admin@00';
            $password = Hash::make($passKey);
                    
            $restInquiry = RestaurantWebEnquiry::create([
                'restaurant_name'     => $inquiry->business_name,
                'google_email'        => $inquiry->email,
                'phone'               => $inquiry->phone,
                'otp_verify'          => 'confirm',
                // 'shop'                => 'shop',
                'state'               => $inquiry->state,
                'city'                => $inquiry->city,
                'address'             => $inquiry->address,
                // 'website_theme'       => 'webapp6',
                'website_theme_name'  => 'webapp6',
                'domain'              => $domain,
            ]);

            $user = RestaurantUser::create([
                'name'          => $inquiry->business_name,
                'email'         => $inquiry->email,
                'mobile_number' => $inquiry->phone,
                'username'      => $inquiry->business_name,
                'password'      => $password,
            ]);

            $tenant = RestaurantTenant::create([
                'user_id'        => $user->id,
                'name'           => $inquiry->business_name,
                'slug'           => $domain,
                'domain'         => $domain,
                'sub_domain'     => $subDomain,
               // 'prefix'         => $prefix,
                'email'          => $inquiry->email,
                'phone'          => $inquiry->phone,
                'state'          => $inquiry->state,
                'city'           => $inquiry->city,
                'address'        => $inquiry->address,
                'status'         => 'active',
                'payment_option' => 'inactive',
                'store_status'   => 'active',
                'theme'          => 'webapp6',
                'qr_theme'       => 'qrmenu2',
            ]);

            $user->update([
                'org_id' => $tenant->id,
                'tenant_id' => $tenant->id,
            ]);

            $restInquiry->update([
                'inquiry_status' => 'completed',
            ]);
         

            $updatedInquiry = AllWebInquiry::where('id', $inquiry->id)->update([
                'inquiry_status' => 'store_created',
                'tenant_id' => $tenant->id]);

            $this->updateOrCreateBilling($tenant->id, $inquiry);

            DB::commit();

        } catch (\Exception $e) {

            DB::rollBack();

            Log::error('Restaurant Tenant Creation Failed', [
                'message' => $e->getMessage(),
                'line'    => $e->getLine(),
                'file'    => $e->getFile(),
            ]);

            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    public function createAppointment($inquiry)
    {
        try {
            DB::beginTransaction();

            $subDomain = Str::slug($inquiry->business_name);
            $domain = $subDomain . '.chaloonline.in';

            $prefix = strtoupper(substr($subDomain, 0, 3));

            $passKey = 'Admin@00';
            $password = Hash::make($passKey);
                    
            $restInquiry = AppointmentWebEnquiry::create([
                'business_name'     => $inquiry->business_name,
                'google_email'        => $inquiry->email,
                'phone'               => $inquiry->phone,
                'otp_verify'          => 'confirm',
                // 'shop'                => 'shop',
                'state'               => $inquiry->state,
                'city'                => $inquiry->city,
                'address'             => $inquiry->address,
                // 'website_theme'       => 'webapp6',
                'website_theme_name'  => 'webapp6',
                'domain'              => $domain,
            ]);

            $user = AppointmentUser::create([
                'name'          => $inquiry->business_name,
                'email'         => $inquiry->email,
                'mobile_number' => $inquiry->phone,
                'password'      => $password,
                'username'      => $inquiry->business_name,
                'status'        => 'active',
            ]);

            $tenant = AppointmentTenant::create([
                'user_id'        => $user->id,
                'name'           => $inquiry->business_name,
                'slug'           => $domain,
                'domain'         => $domain,
                'sub_domain'     => $subDomain,
               // 'prefix'         => $prefix,
                'email'          => $inquiry->email,
                'phone'          => $inquiry->phone,
                'state'          => $inquiry->state,
                'city'           => $inquiry->city,
                'address'        => $inquiry->address,
                'status'         => 'active',
                'payment_option' => 'inactive',
                'store_status'   => 'active',
                'theme'          => 'webapp6',
                'qr_theme'       => 'qrmenu2',
                'menu_theme'     => 'generalmenu',
            ]);

            $user->update([
                'org_id' => $tenant->id,
                'tenant_id' => $tenant->id,
            ]);

            $restInquiry->update([
                'inquiry_status' => 'completed',
            ]);
         

            $updatedInquiry = AllWebInquiry::where('id', $inquiry->id)->update([
                'inquiry_status' => 'store_created',
                'tenant_id' => $tenant->id]);

            $this->updateOrCreateBilling($tenant->id, $inquiry);

            DB::commit();

        } catch (\Exception $e) {

            DB::rollBack();

            Log::error('Appointment Tenant Creation Failed', [
                'message' => $e->getMessage(),
                'line'    => $e->getLine(),
                'file'    => $e->getFile(),
            ]);

            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    public function createQuiz($inquiry)
    {
        try {
            DB::beginTransaction();

            $subDomain = Str::slug($inquiry->business_name);
            $domain = $subDomain . '.chaloonline.in';

            $prefix = strtoupper(substr($subDomain, 0, 3));

            $passKey = 'Admin@00';
            $password = Hash::make($passKey);
                    
            $restInquiry = QuizWebEnquiry::create([
                'business_name'     => $inquiry->business_name,
                'google_email'        => $inquiry->email,
                'phone'               => $inquiry->phone,
                'otp_verify'          => 'confirm',
                'state'               => $inquiry->state,
                'city'                => $inquiry->city,
                'address'             => $inquiry->address,
                'website_theme_name'  => 'webapp6',
                'domain'              => $domain,
            ]);

            $user = QuizUser::create([
                'name'          => $inquiry->business_name,
                'email'         => $inquiry->email,
                'mobile'        => $inquiry->phone,
                'password'      => $password,
                'login_method'  => 'otp',
                'role'          => 'admin',
                'role_id'       => 2,
                'is_active'     => 1,
                'can_login'     => 1,
                'otp_enabled'   => 1,
            ]);

            $tenant = QuizTenant::create([
                'user_id'        => $user->id,
                'name'           => $inquiry->business_name,
                'slug'           => $domain,
                'domain'         => $domain,
                'sub_domain'     => $subDomain,
               // 'prefix'         => $prefix,
                'email'          => $inquiry->email,
                'phone'          => $inquiry->phone,
                'state'          => $inquiry->state,
                'city'           => $inquiry->city,
                'address'        => $inquiry->address,
                'status'         => 'active',
                'payment_option' => 'inactive',
                'store_status'   => 'active',
                'theme'          => 'webapp6',
                'qr_theme'       => 'qrmenu2',
                'menu_theme'     => 'generalmenu',
            ]);

            $user->update([
                'tenant_id' => $tenant->id,
            ]);

            $restInquiry->update([
                'inquiry_status' => 'completed',
            ]);
         

            AllWebInquiry::where('id', $inquiry->id)->update([
                'inquiry_status' => 'store_created',
                'tenant_id' => $tenant->id]);

            $this->updateOrCreateBilling($tenant->id, $inquiry);

            DB::commit();

        } catch (\Exception $e) {

            DB::rollBack();

            Log::error('Quiz Tenant Creation Failed', [
                'message' => $e->getMessage(),
                'line'    => $e->getLine(),
                'file'    => $e->getFile(),
            ]);

            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }


    private function updateOrCreateBilling($tenantId, $inquiry)
    {
        try {
            $contact = $inquiry->phone;
            $startDate = Carbon::now();
            $plan_for = '';
            $billing = null;

            if ($inquiry->business_type == 'staff') {
                $billing = Billing::where('contact', $contact)->first();
            } elseif ($inquiry->business_type == 'electronic') {
                $plan_for = 'pos';
                $billing = EcomBilling::where('contact', $contact)->first();
            } elseif ($inquiry->business_type == 'restaurant') {
                $plan_for = 'pos';
                $billing = RestaurantBilling::where('contact', $contact)->first();
            } elseif ($inquiry->business_type == 'appointment') {
                $billing = AppointmentBilling::where('contact', $contact)->first();
            }

            // CASE 1: Billing already exists
            if ($billing) {

                switch (strtolower($billing->plan_duration)) {
                    case 'free':
                        $endDate = $startDate->copy()->addDays(7)->toDateString();
                        break;

                    case 'monthly':
                        $endDate = $startDate->copy()->addMonth()->toDateString();
                        break;

                    case 'quarterly':
                        $endDate = $startDate->copy()->addMonths(3)->toDateString();
                        break;

                    case 'yearly':
                        $endDate = $startDate->copy()->addYear()->toDateString();
                        break;

                    default:
                        $billing->update([
                            'tenant_id' => $tenantId
                        ]);

                        Log::info('Billing linked with tenant only due to unknown plan duration.', [
                            'tenant_id'     => $tenantId,
                            'contact'       => $contact,
                            'business_type' => $inquiry->business_type,
                            'plan_duration' => $billing->plan_duration,
                        ]);

                        return;
                }

                $billing->update([
                    'tenant_id'       => $tenantId,
                    'plan_start_date' => $startDate->toDateString(),
                    'plan_end_date'   => $endDate,
                ]);

                Log::info('Billing updated successfully.', [
                    'tenant_id'     => $tenantId,
                    'contact'       => $contact,
                    'business_type' => $inquiry->business_type,
                    'billing_id'    => $billing->id,
                ]);
            }
            // CASE 2: Create Free Trial
            else {

                $billingData = [
                    'tenant_id'         => $tenantId,
                    'contact'           => $contact,
                    'plan_for'          => $plan_for,
                    'plan_id'           => 0,
                    'plan_name'         => 'Free Trial',
                    'plan_duration'     => 'free',
                    'plan_amount'       => 0,
                    'offer_amount'      => 0,
                    'payable_amount'    => 0,
                    'payment_status'    => 'paid',
                    'email_status'      => 'active',
                    'email'             => 0,
                    'sms_status'        => 'active',
                    'sms'               => 0,
                    'whatsapp_status'   => 'active',
                    'whatsapp'          => 25,
                    'tax'               => 0,
                    'payment_table_id'  => null,
                    'payment_method'    => 'trial',
                    'plan_start_date'   => $startDate->toDateString(),
                    'plan_end_date'     => $startDate->copy()->addDays(6)->toDateString(),
                    'free_notification' => 1,
                ];

                if ($inquiry->business_type == 'staff') {
                    $billing = Billing::create($billingData);
                } elseif ($inquiry->business_type == 'electronic') {
                    $billing = EcomBilling::create($billingData);
                } elseif ($inquiry->business_type == 'restaurant') {
                    $billing = RestaurantBilling::create($billingData);
                } elseif ($inquiry->business_type == 'appointment') {
                    $billing = AppointmentBilling::create(array_merge($billingData, [
                        'business_category_id' => 1,
                        'business_type_id'     => 1,
                    ]));
                } elseif ($inquiry->business_type == 'quiz') {
                    $billing = QuizBilling::create(array_merge($billingData, [
                        'business_category_id' => 1,
                        'business_type_id'     => 1,
                    ]));
                }

                Log::info('Free trial billing created successfully.', [
                    'tenant_id'     => $tenantId,
                    'contact'       => $contact,
                    'business_type' => $inquiry->business_type,
                    'billing_id'    => $billing?->id,
                ]);
            }
        } catch (\Throwable $e) {

            Log::error('Failed to update/create billing.', [
                'tenant_id'     => $tenantId,
                'contact'       => $inquiry->phone ?? null,
                'business_type' => $inquiry->business_type ?? null,
                'message'       => $e->getMessage(),
                'file'          => $e->getFile(),
                'line'          => $e->getLine(),
                'trace'         => $e->getTraceAsString(),
            ]);

            throw $e; // Remove this if you don't want the exception to propagate.
        }
    }

    public function createTenantCustomerCategory($tenantId)
    {
        $categories = [
            [
                'name' => 'Premium',
                'slug' => 'premium',
            ],
            [
                'name' => 'Average',
                'slug' => 'average',
            ],
            [
                'name' => 'Normal',
                'slug' => 'normal',
            ],
        ];

        foreach ($categories as $category) {
            EcomCustomerCategory::create([
                'tenant_id'   => $tenantId,
                'name'        => $category['name'],
                'slug'        => $category['slug'],
                'description' => $category['name'],
                'status'      => 'active',
            ]);
        }
    }


   
    /******************************************* END ********************************************/ 
}