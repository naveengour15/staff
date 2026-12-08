<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\AdminUser;
use App\Models\CheckoutSetting;
use App\Models\SocialMediaSetting;
use App\Models\Tenant;
use App\Models\TenantWhatsappSetting;
use App\Models\CommunicationConfig;
use App\Models\WhatsAppTemplateSetting;
use App\Models\StoreDefaultLimit;
use App\Models\Plan;
use App\Models\Billing as StaffBilling;

use App\Models\electronic\EcomCheckoutSetting;
use App\Models\electronic\EcomSocialMediaSettings;
use App\Models\electronic\EcomTenant;
use App\Models\electronic\EcomCategory;
use App\Models\electronic\EcomTenantWhatsappSetting;
use App\Models\electronic\User as ElectronicUser;

use App\Models\electronic\ElectronicWhatsAppTemplateSetting;
use App\Models\electronic\EcomCommunicationConfig;
use App\Models\electronic\EcomPlan;
use App\Models\electronic\EcomNotificationHistory;
use App\Models\electronic\EcomBilling;
use App\Models\electronic\StoreDefaultLimit as EcomStoreDefaultLimit;

use App\Models\restaurant\RestaurantPlan;
use App\Models\restaurant\Tenant as RestaurantTenant;
use App\Models\restaurant\CrCategory;
use App\Models\restaurant\User;
use App\Models\restaurant\ResCommunicationConfig;
use App\Models\restaurant\RestaurantWhatsAppTemplateSetting;
use App\Models\restaurant\RestaurantTenantWhatsappSetting;
use App\Models\restaurant\StoreDefaultLimit as RestaurantDefaultLimit;
use App\Models\restaurant\Theme  as RestaurantTheme;
use App\Models\restaurant\Billing  as  RestaurantBilling;

use App\Models\appointments\Category;
use App\Models\appointments\Billing;
use App\Models\appointments\NotificationHistory;
use App\Models\appointments\Tenant as AppointmentTenant;
use App\Models\appointments\User as  AppointmentUser ;
use App\Models\appointments\AppointmentCommunicationConfig;
use App\Models\appointments\AppointmentWhatsAppTemplateSetting;
use App\Models\appointments\AppointmentTenantWhatsappSettings;
use App\Models\appointments\AppointmentPlan;
use App\Models\appointments\StoreDefaultLimit as AppointmentStoreDefaultLimit;
use App\Models\appointments\Theme as  AppointmentTheme;


use App\Models\quiz\Tenant as QuizTenant;
use App\Models\quiz\Plan as QuizPlan;
use App\Models\quiz\Billing as QuizBilling;
use App\Models\quiz\NotificationHistory as QuizNotificationHistory;
use App\Models\quiz\User as  QuizUser;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Encoders\WebpEncoder;
use Intervention\Image\Laravel\Facades\Image;
use Barryvdh\DomPDF\Facade\Pdf;

use App\Repositories\Admin\WhatsAppTemplateSettingInterface;


class TenantController extends Controller
{
    protected $repo;

    public function __construct(
        WhatsAppTemplateSettingInterface $repo
    ) {
        $this->repo = $repo;
    }

    private function getCommunicationModel($type)
    {
        return match ($type) {
            'resturant'  => ResCommunicationConfig::class,
            'appointment' => AppointmentCommunicationConfig::class,
            'electronic' => EcomCommunicationConfig::class,
            //    'quiz'        => QuizCommunicationConfig::class,
            default      => CommunicationConfig::class,
        };
    }

    /**
     * Display the admin dashboard.
     */
    public function index(Request $request)
    {
            $activeTab = $request->tab ?? 'staff';
        // $tenant = Tenant::get();
       
        $tenant = Tenant::with([
            'inquiries',
            'users',
             'latestBilling'
         ])
         ->when($request->filled('staff_search'), function ($q) use ($request) {

            $search = $request->staff_search;

            $q->where(function ($query) use ($search) {

                $query->whereHas('users', function ($user) use ($search) {
                    $user->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                })

                ->orWhere('phone', 'like', "%{$search}%")

                ->orWhere('domain', 'like', "%{$search}%")

                ->orWhere('sub_domain', 'like', "%{$search}%")

                ->orWhereHas('inquiries', function ($inq) use ($search) {
                    $inq->where('business_name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('tenant_id', 'like', "%{$search}%");
                });
            });
        })->when($request->filled('staff_plan_filter'), function ($q) use ($request) {

            $plan = $request->staff_plan_filter;

            if ($plan == 'month_expire') {

                $q->whereHas('latestBilling', function ($billing) {

                    $billing->whereMonth('plan_end_date', now()->month)
                            ->whereYear('plan_end_date', now()->year);

                });

            } else {

                $q->whereHas('latestBilling', function ($billing) use ($plan) {

                    // $billing->where('plan_name', $plan);
                    $billing->where('plan_id', $plan);

                });

            }

        })
        ->when($request->filled('staff_status_filter'), function ($q) use ($request) {

            switch ($request->staff_status_filter) {

                case 'store_active':
                    $q->where('store_status', 'active');
                    break;

                case 'store_inactive':
                    $q->where('store_status', 'inactive');
                    break;

                case 'payment_active':
                    $q->where('payment_option', 'active');
                    break;

                case 'payment_inactive':
                    $q->where('payment_option', 'inactive');
                    break;
            }

        })->paginate(10, ['*'], 'staff_page');
            
 
        $restaurantTenants = RestaurantTenant::with([
            'user',
            'latestBilling',
         ])->when($request->filled('restaurant_search'), function ($q) use ($request) {

                $search = $request->restaurant_search;

                $q->where(function ($query) use ($search) {

                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('website', 'like', "%{$search}%")

                        ->orWhereHas('user', function ($user) use ($search) {
                            $user->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%")
                                ->orWhere('mobile_number', 'like', "%{$search}%");
                        });
                });
        })
        ->when($request->filled('restaurant_plan_filter'), function ($q) use ($request) {

            $plan = $request->restaurant_plan_filter;

            if ($plan == 'month_expire') {

                $q->whereHas('latestBilling', function ($billing) {

                    $billing->whereMonth('plan_end_date', now()->month)
                            ->whereYear('plan_end_date', now()->year);

                });

            } else {

                $q->whereHas('latestBilling', function ($billing) use ($plan) {

                    // $billing->where('plan_name', $plan);
                    $billing->where('plan_id', $plan);

                });

            }

        })
        ->when($request->filled('restaurant_status_filter'), function ($q) use ($request) {

            switch ($request->restaurant_status_filter) {

                case 'store_active':
                    $q->where('store_status', 'active');
                    break;

                case 'store_inactive':
                    $q->where('store_status', 'inactive');
                    break;

                case 'payment_active':
                    $q->where('payment_option', 'active');
                    break;

                case 'payment_inactive':
                    $q->where('payment_option', 'inactive');
                    break;
            }

        })->orderBy('id', 'DESC')->paginate(10, ['*'], 'restaurant_page');
        foreach ($restaurantTenants as $restaurantTenant) {

            $billing = \App\Models\restaurant\Billing::where('tenant_id', $restaurantTenant->id)
                ->where('payment_status', 'paid')
                ->whereDate('plan_end_date', '>=', now()->toDateString())
                ->latest('id')
                ->first();

            if ($billing) {

                $usedEmail = \App\Models\restaurant\NotificationHistory::where('tenant_id', $restaurantTenant->id)
                    ->whereRaw("LOWER(type) = 'email'")
                    ->where('status', 'sent')
                    ->count();

                $usedSms = \App\Models\restaurant\NotificationHistory::where('tenant_id', $restaurantTenant->id)
                    ->whereRaw("LOWER(type) = 'sms'")
                    ->where('status', 'sent')
                    ->count();

                $usedWhatsapp = \App\Models\restaurant\NotificationHistory::where('tenant_id', $restaurantTenant->id)
                    ->whereRaw("LOWER(type) = 'whatsapp'")
                    ->where('status', 'sent')
                    ->count();

                $restaurantTenant->remaining_email = max(($billing->email ?? 0) - $usedEmail, 0);
                $restaurantTenant->remaining_sms = max(($billing->sms ?? 0) - $usedSms, 0);
                $restaurantTenant->remaining_whatsapp = max(($billing->whatsapp ?? 0) - $usedWhatsapp, 0);

            } else {

                $restaurantTenant->remaining_email = 0;
                $restaurantTenant->remaining_sms = 0;
                $restaurantTenant->remaining_whatsapp = 0;
            }
        }
        
        $electronicTenants = EcomTenant::with([
                'user',
                'latestBilling',
            ])
            ->when($request->filled('electronic_search'), function ($q) use ($request) {

                $search = $request->electronic_search;

                $q->where(function ($query) use ($search) {

                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('website', 'like', "%{$search}%")

                        ->orWhereHas('user', function ($user) use ($search) {
                            $user->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%")
                                ->orWhere('mobile_number', 'like', "%{$search}%");
                        });
                });
        })
        ->when($request->filled('electronic_plan_filter'), function ($q) use ($request) {

            $plan = $request->electronic_plan_filter;

            if ($plan == 'month_expire') {

                $q->whereHas('latestBilling', function ($billing) {

                    $billing->whereMonth('plan_end_date', now()->month)
                            ->whereYear('plan_end_date', now()->year);

                });

            } else {

                $q->whereHas('latestBilling', function ($billing) use ($plan) {

                    // $billing->where('plan_name', $plan);
                        $billing->where('plan_id', $plan);

                });

            }

        })
        ->when($request->filled('electronic_status_filter'), function ($q) use ($request) {

            switch ($request->electronic_status_filter) {

                case 'store_active':
                    $q->where('store_status', 'active');
                    break;

                case 'store_inactive':
                    $q->where('store_status', 'inactive');
                    break;

                case 'payment_active':
                    $q->where('payment_option', 'active');
                    break;

                case 'payment_inactive':
                    $q->where('payment_option', 'inactive');
                    break;
            }

        })
        ->orderBy('id', 'DESC')->paginate(10, ['*'], 'electronic_page');
        
        foreach ($electronicTenants as $electronicTenant) {

            $billing = EcomBilling::where('tenant_id', $electronicTenant->id)
                ->where('payment_status', 'paid')
                ->whereDate('plan_end_date', '>=', now()->toDateString())
                ->latest('id')
                ->first();

            if ($billing) {

                $usedEmail = EcomNotificationHistory::where('tenant_id', $electronicTenant->id)
                    ->whereRaw("LOWER(type) = 'email'")
                    ->where('status', 'sent')
                    ->count();

                $usedSms = EcomNotificationHistory::where('tenant_id', $electronicTenant->id)
                    ->whereRaw("LOWER(type) = 'sms'")
                    ->where('status', 'sent')
                    ->count();

                $usedWhatsapp = EcomNotificationHistory::where('tenant_id', $electronicTenant->id)
                    ->whereRaw("LOWER(type) = 'whatsapp'")
                    ->where('status', 'sent')
                    ->count();

                $electronicTenant->remaining_email = max(($billing->email ?? 0) - $usedEmail, 0);
                $electronicTenant->remaining_sms = max(($billing->sms ?? 0) - $usedSms, 0);
                $electronicTenant->remaining_whatsapp = max(($billing->whatsapp ?? 0) - $usedWhatsapp, 0);

            } else {

                $electronicTenant->remaining_email = 0;
                $electronicTenant->remaining_sms = 0;
                $electronicTenant->remaining_whatsapp = 0;
            }
        }

    
        $appointmentUsers = AppointmentTenant::with([
            'user',
            'latestBilling',
         ])->when($request->filled('appointment_search'), function ($q) use ($request) {

            $search = $request->appointment_search;

            $q->where(function ($query) use ($search) {

                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('website', 'like', "%{$search}%")

                    ->orWhereHas('user', function ($user) use ($search) {
                        $user->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%")
                            ->orWhere('mobile_number', 'like', "%{$search}%");
                    });
            });
        })
        ->when($request->filled('appointment_plan_filter'), function ($q) use ($request) {

            $plan = $request->appointment_plan_filter;

            if ($plan == 'month_expire') {

                $q->whereHas('latestBilling', function ($billing) {

                    $billing->whereMonth('plan_end_date', now()->month)
                            ->whereYear('plan_end_date', now()->year);

                });

            } else {

                $q->whereHas('latestBilling', function ($billing) use ($plan) {

                    // $billing->where('plan_name', $plan);
                    $billing->where('plan_id', $plan);

                });

            }

        })

        ->when($request->filled('appointment_status_filter'), function ($q) use ($request) {

            switch ($request->appointment_status_filter) {

                case 'store_active':
                    $q->where('store_status', 'active');
                    break;

                case 'store_inactive':
                    $q->where('store_status', 'inactive');
                    break;

                case 'payment_active':
                    $q->where('payment_option', 'active');
                    break;

                case 'payment_inactive':
                    $q->where('payment_option', 'inactive');
                    break;
            }

        })->orderBy('id', 'DESC')->paginate(10, ['*'], 'appointment_page');
        foreach ($appointmentUsers as $appointmentUser) {

            $billing = Billing::where('tenant_id', $appointmentUser->id)
                ->where('payment_status', 'paid')
                ->whereDate('plan_end_date', '>=', now()->toDateString())
                ->latest('id')
                ->first();

            if ($billing) {

                $usedEmail = NotificationHistory::where('tenant_id', $appointmentUser->id)
                    ->whereRaw("LOWER(type) = 'email'")
                    ->where('status', 'sent')
                    ->count();

                $usedSms = NotificationHistory::where('tenant_id', $appointmentUser->id)
                    ->whereRaw("LOWER(type) = 'sms'")
                    ->where('status', 'sent')
                    ->count();

                $usedWhatsapp = NotificationHistory::where('tenant_id', $appointmentUser->id)
                    ->whereRaw("LOWER(type) = 'whatsapp'")
                    ->where('status', 'sent')
                    ->count();

                $appointmentUser->remaining_email = max(($billing->email ?? 0) - $usedEmail, 0);
                $appointmentUser->remaining_sms = max(($billing->sms ?? 0) - $usedSms, 0);
                $appointmentUser->remaining_whatsapp = max(($billing->whatsapp ?? 0) - $usedWhatsapp, 0);

            } else {

                $appointmentUser->remaining_email = 0;
                $appointmentUser->remaining_sms = 0;
                $appointmentUser->remaining_whatsapp = 0;
            }
        }




        $quizTenants = QuizTenant::with([
            'user',
            'latestBilling'
        ])->when($request->filled('quiz_search'), function ($q) use ($request) {

            $search = $request->quiz_search;

            $q->where(function ($query) use ($search) {

                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('website', 'like', "%{$search}%")
                    ->orWhere('domain', 'like', "%{$search}%")
                    ->orWhere('sub_domain', 'like', "%{$search}%")

                    ->orWhereHas('user', function ($user) use ($search) {
                        $user->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%")
                            ->orWhere('mobile', 'like', "%{$search}%");
                    });
            });

        }) 
        ->when($request->filled('quiz_plan_filter'), function ($q) use ($request) {

            $plan = $request->quiz_plan_filter;

            if ($plan == 'month_expire') {

                $q->whereHas('latestBilling', function ($billing) {
                    $billing->whereMonth('plan_end_date', now()->month)
                            ->whereYear('plan_end_date', now()->year);
                });

            } else {

                $q->whereHas('latestBilling', function ($billing) use ($plan) {
                    $billing->where('plan_id', $plan);
                });

            }

        })
        ->when($request->filled('quiz_status_filter'), function ($q) use ($request) {

            switch ($request->quiz_status_filter) {

                case 'active':
                    $q->where('status', 'active');
                    break;

                case 'inactive':
                    $q->where('status', 'inactive');
                    break;

                case 'payment_active':
                    $q->where('payment_option', 'active');
                    break;

                case 'payment_inactive':
                    $q->where('payment_option', 'inactive');
                    break;

                case 'store_active':
                    $q->where('store_status', 'active');
                    break;

                case 'store_inactive':
                    $q->where('store_status', 'inactive');
                    break;
            }

        })->orderBy('id', 'DESC')->paginate(10, ['*'], 'quiz_page');
        foreach ($quizTenants as $quizTenant) {

            $billing = QuizBilling::where('tenant_id', $quizTenant->id)
                ->where('payment_status', 'paid')
                ->whereDate('plan_end_date', '>=', now()->toDateString())
                ->latest('id')
                ->first();

            if ($billing) {

                $usedEmail = QuizNotificationHistory::where('tenant_id', $quizTenant->id)
                    ->whereRaw("LOWER(type) = 'email'")
                    ->where('status', 'sent')
                    ->count();

                $usedSms = QuizNotificationHistory::where('tenant_id', $quizTenant->id)
                    ->whereRaw("LOWER(type) = 'sms'")
                    ->where('status', 'sent')
                    ->count();

                $usedWhatsapp = QuizNotificationHistory::where('tenant_id', $quizTenant->id)
                    ->whereRaw("LOWER(type) = 'whatsapp'")
                    ->where('status', 'sent')
                    ->count();

                $quizTenant->remaining_email = max(($billing->email ?? 0) - $usedEmail, 0);
                $quizTenant->remaining_sms = max(($billing->sms ?? 0) - $usedSms, 0);
                $quizTenant->remaining_whatsapp = max(($billing->whatsapp ?? 0) - $usedWhatsapp, 0);

            } else {

                $quizTenant->remaining_email = 0;
                $quizTenant->remaining_sms = 0;
                $quizTenant->remaining_whatsapp = 0;
            }
        }




        $plans = Plan::select('id', 'plan_name')
            ->orderBy('plan_name')
            ->get();

        $restaurantPlans = RestaurantPlan::select('id', 'plan_name')
            ->orderBy('plan_name')
            ->get();

        $ecomPlans = EcomPlan::select('id', 'plan_name')
            ->orderBy('plan_name')
            ->get();

        $appointmentPlans = AppointmentPlan::select('id', 'plan_name')
            ->orderBy('plan_name')
            ->get();
        $quizPlans = QuizPlan::select('id', 'name')
                    ->orderBy('name')
                    ->get();    
                  
       // return view('superadmin.tenant.index', compact(['tenant',  'restaurantTenants', 'electronicTenants',  'appointmentUsers']));
   
            return view('superadmin.tenant.index', compact(
                'tenant',
                'restaurantTenants',
                'electronicTenants',
                'appointmentUsers',
                'activeTab',
                'plans',
                'restaurantPlans',
                'ecomPlans',
                'appointmentPlans',
                 'quizTenants',
                 'quizPlans',
            ));
   
    }

   
    public function updateDefaultSetting(Request $request, $id, $type)
    {
        $tenantModel = match ($type) {
            'staff'       => Tenant::class,
            'resturant'   => RestaurantTenant::class,
            'electronic'  => EcomTenant::class,
            'appointment' => AppointmentTenant::class,
        };

        $tenant = $tenantModel::findOrFail($request->tenant_id);

        $tenant->update([
            'gateway_charges'        => $request->payment_gateway_charge,
        ]);
       
        return redirect()->to(
            route('superadmin.tenant.setting', [
                'id' => $tenant->id,
                'type' => $type
            ]) . '#paymentTab'
        )->with('success', 'Payment gateway updated successfully');
    }
    public function Setting($type, $id)
    {
        if ($type == 'staff') {
            $tenant = Tenant::findOrFail($id);
            $setting = CommunicationConfig::where('tenant_id', $id)->where('type', 'email')->first();
            $whatsappSetting = CommunicationConfig::where('tenant_id', $id)
            ->where('type', 'whatsapp')
            ->first();

            $smsSetting = CommunicationConfig::where('tenant_id', $id)->where('type', 'sms')->first();
            $checkoutSetting = CheckoutSetting::where('tenant_id', $id)->first();

            $whatsappTemplates = WhatsAppTemplateSetting::latest()
                ->with('tenant')
                ->where('status', 'active')
                ->whereIn('tenant_id', [1, $id])
                ->whereNotIn('template_name', ['account_information', 'daily_report'])
                ->get();
            
            $activeTemplates = TenantWhatsappSetting::where('tenant_id', $id)
                ->where('status', 'active')
                ->pluck('template_id')
                ->toArray();
          
           
        } elseif ($type == 'resturant') {
            $tenant = RestaurantTenant::findOrFail($id);
             $setting = ResCommunicationConfig::where('tenant_id', $id)->where('type', 'email')->first();
            $whatsappSetting = ResCommunicationConfig::where('tenant_id', $id)
            ->where('type', 'whatsapp')
            ->first();

            $smsSetting = ResCommunicationConfig::where('tenant_id', $id)->where('type', 'sms')->first();

            $checkoutSetting = CheckoutSetting::where('tenant_id', $id)->first();

            $whatsappTemplates = RestaurantWhatsAppTemplateSetting::latest()
                ->where('status', 'active')
                ->get();

            $activeTemplates = RestaurantTenantWhatsappSetting::where('tenant_id', $id)
                ->where('status', 'active')
                ->pluck('template_id')
                ->toArray();

        } elseif ($type == 'electronic') {
            $tenant = EcomTenant::findOrFail($id);
            $setting = EcomCommunicationConfig::where('tenant_id', $id)->first();
            $whatsappSetting = EcomCommunicationConfig::where('tenant_id', $id)
            ->where('type', 'whatsapp')
            ->first();

            $smsSetting = EcomCommunicationConfig::where('tenant_id', $id)->where('type', 'sms')->first();

            $checkoutSetting = EcomCheckoutSetting::where('tenant_id', $id)->first();

            $whatsappTemplates = ElectronicWhatsAppTemplateSetting::latest()
                ->where('status', 'active')
                ->whereNotIn('template_name', ['account_information', 'daily_report'])
                ->get();

            $activeTemplates = EcomTenantWhatsappSetting::where('tenant_id', $id)
                ->where('status', 'active')
                ->pluck('template_id')
                ->toArray();
            
        } elseif ($type == 'appointment') {
            $tenant = AppointmentTenant::findOrFail($id);
            $setting = AppointmentCommunicationConfig::where('tenant_id', $id)->where('type', 'email')->first();
            $whatsappSetting = AppointmentCommunicationConfig::where('tenant_id', $id)
            ->where('type', 'whatsapp')
            ->first();

            $smsSetting = AppointmentCommunicationConfig::where('tenant_id', $id)->where('type', 'sms')->first();

            $checkoutSetting = CheckoutSetting::where('tenant_id', $id)->first();

            $whatsappTemplates = AppointmentWhatsAppTemplateSetting::latest()
                ->where('status', 'active')
                ->get();

            $activeTemplates = AppointmentTenantWhatsappSettings::where('tenant_id', $id)
                ->where('status', 'active')
                ->pluck('template_id')
                ->toArray();
           
                
        } else {
            abort(404);
        }

        return view('superadmin.tenant.setting', compact('tenant', 'setting', 'checkoutSetting', 'type', 'whatsappTemplates', 'activeTemplates','whatsappSetting','smsSetting'));
    }

    public function updateGatewayStatus(Request $request, $id)
    {
        $tenantModel = match ($request->store_type) {
            'staff'       => Tenant::class,
            'resturant'   => RestaurantTenant::class,
            'electronic'  => EcomTenant::class,
            'appointment' => AppointmentTenant::class,
        };

        $tenant = $tenantModel::findOrFail($request->tenant_id);

        $tenant->update([
            'gateway_charges_status' => $request->status == 1
                ? 'active'
                : 'inactive',
        ]);

        return back()->with('success', 'Gateway status updated successfully');
    }


    public function storeMail(Request $request)
    {
        $validated = $request->validate([
            'tenant_id' => 'required',
            'mail_host' => 'required|string|max:255',
            'mail_port' => 'required',
            'mail_user_name' => 'required|string|max:255',
            'mail_password' => 'required|string|max:255',
            'mail_encription_type' => 'required|string',
            'mail_from_name' => 'required|string|max:255',
            'mail_limit' => 'nullable|integer',
        ]);

        try {

            $configData = [
                'mail_host'            => $validated['mail_host'],
                'mail_port'            => $validated['mail_port'],
                'mail_user_name'       => $validated['mail_user_name'],
                'mail_password'        => $validated['mail_password'],
                'mail_encription_type' => $validated['mail_encription_type'],
                'mail_from_name'       => $validated['mail_from_name'],
                'mail_limit'           => $validated['mail_limit'] ?? 0,
            ];

            $configModel = $this->getCommunicationModel($request->type);

            // $configModel = $request->type == 'resturant'
            // ? ResCommunicationConfig::class
            // : CommunicationConfig::class;

            $configModel::updateOrCreate(
                [
                    'tenant_id' => $validated['tenant_id'],
                    'type'      => 'email',
                ],
                [
                    'provider'  => $validated['mail_host'],
                    'config'    => $configData,
                    'is_active' => 1,
                ]
            );

            return response()->json([
                'status' => true,
                'message' => 'Mail settings saved successfully',
            ]);

        } catch (\Exception $e) {

            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    // color theme generator
    public function getThemeArray($primary, $bg){
        $theme = [

                // Background
                "bg" => $bg,
                "bg2" => $this->shade($bg, -10),

                // Cards
                "card" => $this->shade($bg, 15),
                "card2" => $this->shade($bg, 25),

                // Primary color
                "orange" => $primary,
                "orange_l" => $this->shade($primary, 10),
                "orange_b" => $this->shade($primary, 20),

                // Fixed colors
                "green" => "#22C55E",
                "green_l" => $this->shade("#22C55E", 40),

                "red" => "#EF4444",
                "gold" => "#F59E0B",

                // Text auto
                "text" => $this->getTextColor($primary),
                "text2" => $this->shade($this->getTextColor($primary), 40),
                "text3" => $this->shade($this->getTextColor($primary), 70),

                // Borders
                "border" => $this->shade($bg, 30),
                "border2" => $this->shade($bg, 50),

                // UI
                "radius" => "14px",

                // Fonts
                "font" => "'DM Sans', sans-serif",
                "font_hi" => "'Noto Sans Devanagari', sans-serif",
                "font_disp" => "'Playfair Display', serif",
            ];
            return $theme;
    }
   

    
    function shade($hex, $percent) {
        $hex = str_replace('#', '', $hex);

        $r = hexdec(substr($hex, 0, 2));
        $g = hexdec(substr($hex, 2, 2));
        $b = hexdec(substr($hex, 4, 2));

        if ($percent > 0) {
            // LIGHTER (white mix)
            $r = $r + (255 - $r) * $percent / 100;
            $g = $g + (255 - $g) * $percent / 100;
            $b = $b + (255 - $b) * $percent / 100;
        } else {
            // DARKER (black mix)
            $r = $r * (100 + $percent) / 100;
            $g = $g * (100 + $percent) / 100;
            $b = $b * (100 + $percent) / 100;
        }

        return sprintf("#%02x%02x%02x", $r, $g, $b);
    }


    function getTextColor($bg) {
        $hex = str_replace('#', '', $bg);

        $r = hexdec(substr($hex,0,2));
        $g = hexdec(substr($hex,2,2));
        $b = hexdec(substr($hex,4,2));

        $brightness = (($r*299)+($g*587)+($b*114))/1000;

        return ($brightness > 128) ? '#000000' : '#ffffff';
    }
   
    public function edit($type, $id)
    {
        $data = [];

        if ($type == 'staff') {

            // $tenant = Tenant::with('employee')->findOrFail($id);
            $tenant = Tenant::with([
                'inquiries',
                'users',
            ])->findOrFail($id);

            $data['tenant'] = $tenant;
            // $data['employee'] = $tenant->employee;

        } elseif ($type == 'electronic') {
         
            $tenant = EcomTenant::with('user')->findOrFail($id);
            $data['tenant'] = $tenant;

        } elseif ($type == 'restaurant') {

           
         $tenant = RestaurantTenant::with('user')->findOrFail($id);
             
         $activeThemes =RestaurantTheme::where('status', 'active')
                      ->where('theme_type', 'webapp')
                     ->pluck('name', 'id');  // id => name
         $qractiveThemes = RestaurantTheme::where('status', 'active')
                      ->where('theme_type', 'qrmenu')
                     ->pluck('name', 'id');  // id => name
         $menuThemes = RestaurantTheme::where('status', 'active')
                      ->where('theme_type', 'generalmenu')
                     ->pluck('name', 'id');  // id => name
         
            $data['tenant'] = $tenant;
            $data['activeThemes'] = $activeThemes;
            $data['qractiveThemes'] = $qractiveThemes;
            $data['menuThemes'] = $menuThemes;
          
        } elseif ($type == 'appointment') {

            $tenant = AppointmentTenant::with('user')->findOrFail($id);
            $activeThemes = AppointmentTheme::where('status', 'active')
                     ->where('theme_type', 'webapp')
                     ->pluck('name', 'id');  // id => name

            $qractiveThemes = AppointmentTheme::where('status', 'active')
                        ->where('theme_type', 'qrmenu')
                        ->pluck('name', 'id');  // id => name
            $menuThemes = AppointmentTheme::where('status', 'active')
                        ->where('theme_type', 'generalmenu')
                        ->pluck('name', 'id');  // id => name
            $data['tenant'] = $tenant;
             $data['activeThemes'] = $activeThemes;
            $data['qractiveThemes'] = $qractiveThemes;
            $data['menuThemes'] = $menuThemes;
         

        } elseif ($type == 'quiz') {

            $tenant = QuizTenant::with('user')->findOrFail($id);
            $data['tenant'] = $tenant;
        }
        
        else {
            abort(404);
        }

        $data['type'] = $type;

        return view('superadmin.tenant.edit', $data);
    }

   
    public function update(Request $request, $type, $id)
    {
        DB::beginTransaction();

        try {

            switch ($type) {

                case 'staff':
                    $tenant = Tenant::findOrFail($id);
                    break;

                case 'electronic':
                    $tenant = EcomTenant::findOrFail($id);
                    break;

                case 'restaurant':
                    $tenant = RestaurantTenant::findOrFail($id);
                    break;

                case 'appointment':
                    $tenant = AppointmentTenant::findOrFail($id);
                    break;
                
                case 'quiz':
                    $tenant = QuizTenant::findOrFail($id);
                    break;    

                default:
                    abort(404);
            }

            $validated = $request->validate([
                'business_name' => 'required|string|max:255',
                'business_email' => 'nullable|email',
               // 'business_phone' => 'nullable|string|max:20',
                'business_phone' => 'nullable|digits:10',
                'domain' => 'nullable|string|max:255',
                'sub_domain' => 'nullable|string|max:255',
                'pan_number' => 'nullable|string|max:100',
                'gstin' => 'nullable|string|max:50',
                'is_gst' => 'nullable',
                'address' => 'nullable|string',
                'landmark' => 'nullable|string',
                'pincode' => 'nullable|string|max:10',
                'city' => 'nullable|string|max:100',
                'state' => 'nullable|string|max:100',
                'website' => 'nullable|string|max:255',
                'status' => 'nullable',
                'theme' => 'nullable|string',
                'css_theme' => 'nullable|array',
                'qr_theme' => 'nullable|string',
                'menu_theme' => 'nullable|string',
            ]);

            // Generate CSS theme for Restaurant & Appointment
                if (in_array($type, ['restaurant', 'appointment'])) {

                    $primary = $request->primary_color ?? '#F97316';
                    $bg      = $request->background_color ?? '#1A0A00';

                    $cssTheme = $this->getThemeArray($primary, $bg);

                } else {

                    $cssTheme = $request->css_theme;
                }

            $data = [
                'name' => $request->business_name,
                'email' => $request->business_email,
                'phone' => $request->business_phone,
                'domain' => $request->domain,
                'sub_domain' => $request->sub_domain,
                'slug' => $request->sub_domain,
                'pan_number' => $request->pan_number,
                'gstin' => $request->gstin,
                'is_gst' => $request->is_gst,
                'address' => $request->address,
                'landmark' => $request->landmark,
                'pincode' => $request->pincode,
                'city' => $request->city,
                'state' => $request->state,
                'website' => $request->website,
                'status' => $request->status,
                'theme' => $request->theme ?? 'webapp',
                // 'css_theme' => $request->css_theme,
                'css_theme' => $cssTheme,
                // 'qr_theme' =>  $request->qr_theme ?? 'qrmenu2' ,
                // 'menu_theme' => $request->menu_theme ?? 'generalmenu1',
                'qr_theme' => $type == 'staff' ? null: ($request->qr_theme ?? 'qrmenu2'),
                'menu_theme' => $type == 'staff' ? null : ($request->menu_theme ?? 'generalmenu1'),
                'system_type' => $request->input('system_type'),
            ];

                /*
            |--------------------------------------------------------------------------
            | QR CODE
            |--------------------------------------------------------------------------
            */

            if ($request->hasFile('qrcodeimage')) {

                $file = $request->file('qrcodeimage');

                if ($file && $file->isValid()) {

                    $imageName = uniqid(time(), true).'.webp';

                    // Load Image
                    $img = Image::decode($file);

                    // Resize
                    $img->resize(512, 512);

                    $imgPath = $tenant->id."/qrcode/{$imageName}";

                    // Encode WebP
                    $encoded = $img->encode(
                        new WebpEncoder(quality: 90)
                    );

                    Storage::disk('s3')->put(
                        $imgPath,
                        (string) $encoded,
                        'public'
                    );

                    $data['qr_code'] = $imgPath;
                }
            }

            /*
            |--------------------------------------------------------------------------
            | LOGO
            |--------------------------------------------------------------------------
            */
          
            if ($request->hasFile('images')) {

                $file = $request->file('images');

                if ($file && $file->isValid()) {
                    $imageName = uniqid(time(), true).'.webp';
                    $img = Image::decode($file);
                    $imgPath = $tenant->id."/logo/{$imageName}";

                    $encoded = $img->encode(
                        new WebpEncoder(quality: 90)
                    );

                    Storage::disk('s3')->put(
                        $imgPath,
                        (string) $encoded,
                        'public'
                    );

                    $data['logo'] = $imgPath;
                }
            }

            /*
            |--------------------------------------------------------------------------
            | DARK LOGO
            |--------------------------------------------------------------------------
            */
            
            if ($request->hasFile('dark_logo')) 
            {
                 $file = $request->file('dark_logo');

                if ($file && $file->isValid()) {
             
                $imageName = uniqid(time(), true).'.webp';

                $img = Image::decode($file);
                $imgPath = $tenant->id."/dark_logo/{$imageName}";

                $encoded = $img->encode(
                    new WebpEncoder(quality: 90)
                );

                Storage::disk('s3')->put(
                    $imgPath,
                    (string) $encoded,
                    'public'
                );

                $data['dark_logo'] = $imgPath;
             }
            }

            /*
            |--------------------------------------------------------------------------
            | FAVICON
            |--------------------------------------------------------------------------
            */
     
            if ($request->hasFile('favicon')) {
                $file = $request->file('favicon');
              if ($file && $file->isValid()) {

                  $imageName = uniqid(time(), true).'.webp';

                 $img = Image::decode($file);
                  $imgPath = $tenant->id."/favicon/{$imageName}";

                $encoded = $img->encode(
                    new WebpEncoder(quality: 90)
                );

                Storage::disk('s3')->put(
                    $imgPath,
                    (string) $encoded,
                    'public'
                );

                $data['favicon'] = $imgPath;
             }
            }

            $tenant->update($data);

            // Admin User update
            if ($type == 'staff') {

                $adminUser = AdminUser::find($tenant->user_id);

                if ($adminUser) {

                    $userData = [
                        'name' => $request->name,
                        'email' => $request->email,
                        'mobile' => $request->mobile_number,
                    ];

                    if (! empty($request->user_password)) {
                        $userData['password'] = Hash::make($request->user_password);

                    }

                    $adminUser->update($userData);
                }
            }

            // Electronic User Update
            if ($type == 'electronic') {

                $electronicUser = ElectronicUser::find($tenant->user_id);

                if ($electronicUser) {

                    $userData = [
                        'name'          => $request->name,
                        'email'         => $request->email,
                        'mobile_number' => $request->mobile_number,
                    ];

                    if (!empty($request->user_password)) {
                        $userData['password'] = Hash::make($request->user_password);
                    }

                    $electronicUser->update($userData);
                }
            }


            // Restaurant User Update
            if ($type == 'restaurant') {

                $restaurantUser =  User::find($tenant->user_id);

                if ($restaurantUser) {

                    $userData = [
                        'name'          => $request->name,
                        'email'         => $request->email,
                        'mobile_number' => $request->mobile_number,
                    ];

                    if (!empty($request->user_password)) {
                        $userData['password'] = Hash::make($request->user_password);
                    }

                    $restaurantUser->update($userData);
                }
            }

            // Appointment User Update
            if ($type == 'appointment') {

                $AppointmentTenant =  AppointmentUser::find($tenant->user_id);

                if ($AppointmentTenant) {

                    $userData = [
                        'name'          => $request->name,
                        'email'         => $request->email,
                        'mobile_number' => $request->mobile_number,
                    ];

                    if (!empty($request->user_password)) {
                        $userData['password'] = Hash::make($request->user_password);
                    }

                    $AppointmentTenant->update($userData);
                }
            }

            if ($type == 'quiz') {

                $quizUser = QuizUser::find($tenant->user_id);

                if ($quizUser) {

                    $userData = [
                        'name'   => $request->name,
                        'email'  => $request->email,
                        'mobile' => $request->mobile_number,
                    ];

                    if (!empty($request->user_password)) {
                        $userData['password'] = Hash::make($request->user_password);
                    }

                    $quizUser->update($userData);
                }
            }

            DB::commit();

            // return redirect()
            //     ->back()
            //     ->with('success', ucfirst($type).' tenant updated successfully.');

                // $tab = $type == 'restaurant' ? 'restaurant' : $type;

                // return redirect()
                //     ->route('superadmin.tenant.index', [
                //         'tab' => $tab
                //     ])
                //     ->with('success', ucfirst($type).' tenant updated successfully.');

                    $tab = $type == 'restaurant' ? 'restaurant' : $type;

                        $page = $request->current_page ?? 1;

                        $params = [
                            'tab' => $tab
                        ];

                        if ($type == 'staff') {
                            $params['staff_page'] = $page;
                        }

                        if ($type == 'restaurant') {
                            $params['restaurant_page'] = $page;
                        }

                        if ($type == 'electronic') {
                            $params['electronic_page'] = $page;
                        }

                        if ($type == 'appointment') {
                            $params['appointment_page'] = $page;
                        }

                        if ($type == 'quiz') {
                            $params['quiz_page'] = $page;
                        }

                        return redirect()
                            ->route('superadmin.tenant.index', $params)
                            ->with('success', ucfirst($type).' tenant updated successfully.');

        } catch (\Exception $e) {

            DB::rollBack();

            return redirect()
                ->back()
                ->with('error', $e->getMessage());
        }
    }

 


    public function storeWhatsapp(Request $request)
    {
        $validated = $request->validate([
            'tenant_id' => 'required',
            'type' => 'required',
            'whatsapp_api_url' => 'required|string|max:255',
            'token' => 'required|string',
            'whatsapp_bussiness_number' => 'required|string|max:255',
            'sender_id' => 'nullable|string|max:255',
            'whatsapp_limit' => 'nullable|integer',
        ]);
    
        try {
    
            $configData = [
                'whatsapp_api_url' => $validated['whatsapp_api_url'],
                'token' => $validated['token'],
                'whatsapp_bussiness_number' => $validated['whatsapp_bussiness_number'],
                'sender_id' => $validated['sender_id'] ?? null,
                'whatsapp_limit' => $validated['whatsapp_limit'] ?? 0,
            ];
    
    
        $configModel = $this->getCommunicationModel($request->type);
    
            $configModel::updateOrCreate(
                [
                    'tenant_id' => $validated['tenant_id'],
                    'type'      => 'whatsapp',
                ],
                [
                    'provider'  => 'whatsapp',
                    'config'    => $configData,
                    'is_active' => 1,
                ]
            );
    
            return response()->json([
                'status' => true,
                'message' => 'Whatsapp settings saved successfully',
            ]);
    
        } catch (\Exception $e) {
    
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }



    public function storeSms(Request $request)
    {
        // echo"<pre>";print_r($request->all());die;
        $validated = $request->validate([
            'tenant_id'      => 'required',
            'type'           => 'required',
            'sms_provider'   => 'required|string|max:255',
            'base_url'    => 'required|string|max:255',
            'api_key'    => 'required|string',
            'sms_encription_type'  => 'required|string',
            'sms_limit'      => 'nullable|integer',
            'sender_id'      => 'nullable|integer',
            'sms_route'            => 'nullable|string|max:255',
            'sms_entity_id'        => 'nullable|string|max:255',
        ]);
    
        try {
    
            $configData = [
                'sms_provider'  => $validated['sms_provider'],
                'base_url'   => $validated['base_url'],
                'api_key'   => $validated['api_key'],
                'sms_encription_type' => $validated['sms_encription_type'],
                'sender_id' => $validated['sender_id'],
                'sms_limit'     => $validated['sms_limit'] ?? 0,
                'sms_route'            => $validated['sms_route'] ?? '',
                'sms_entity_id'        => $validated['sms_entity_id'] ?? '',
            ];
    
            $configModel = $this->getCommunicationModel($request->type);
            $configModel::updateOrCreate(
                [
                    'tenant_id' => $validated['tenant_id'],
                    'type'      => 'sms',
                ],
                [
                    'provider'  => $validated['sms_provider'],
                    'config'    => $configData,
                    'is_active' => 1,
                ]
            );
    
            return response()->json([
                'status' => true,
                'message' => 'SMS settings saved successfully',
            ]);
    
        } catch (\Exception $e) {
    
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
    
    // gateway only show vlaue
    public function storeGatewayCharges(Request $request)
    {
        $validated = $request->validate([
            'tenant_id' => 'required',
            'type' => 'required',
            'gateway_charges' => 'required',
        ]);

        try {

            DB::beginTransaction();

            if ($validated['type'] == 'electronic') {

                $tenant = EcomTenant::find($validated['tenant_id']);

                if (! $tenant) {
                    return response()->json([
                        'status' => false,
                        'message' => 'Tenant not found',
                    ], 404);
                }

                $gatewaySetting = EcomSocialMediaSettings::updateOrCreate(
                    ['tenant_id' => $validated['tenant_id']],
                    $validated
                );

            } else {

                $tenant = Tenant::find($validated['tenant_id']);

                if (! $tenant) {
                    return response()->json([
                        'status' => false,
                        'message' => 'Tenant not found',
                    ], 404);
                }

                $gatewaySetting = SocialMediaSetting::updateOrCreate(
                    ['tenant_id' => $validated['tenant_id']],
                    $validated
                );
            }

            DB::commit();

            Log::info('Gateway settings saved successfully', [
                'tenant_id' => $validated['tenant_id'],
                'id' => $gatewaySetting->id,
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Gateway settings saved successfully',
            ]);

        } catch (\Exception $e) {

            DB::rollBack();

            Log::error('Error saving gateway settings', [
                'tenant_id' => $request->tenant_id ?? null,
                'error' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile(),
            ]);

            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    //new update status
    public function updateStatus(Request $request, $tenantId)
    {
        $request->validate([
            'type'       => 'required|in:mail,whatsapp,sms,gateway',
            'status'     => 'required|in:active,inactive',
            'store_type' => 'required',
        ]);

        
        try {

            // Mail / WhatsApp / SMS
            if (in_array($request->type, ['mail', 'whatsapp', 'sms'])) {

                $configModel = $this->getCommunicationModel($request->store_type);

                $typeMap = [
                    'mail'     => 'email',
                    'whatsapp' => 'whatsapp',
                    'sms'      => 'sms',
                ];

                $configModel::updateOrCreate(
                    [
                        'tenant_id' => $tenantId,
                        'type'      => $typeMap[$request->type],
                    ],
                    [
                        'is_active' => $request->status === 'active' ? 1 : 0,
                    ]
                );
            
            }

            // Gateway
            elseif ($request->type === 'gateway') {

                $setting = SocialMediaSetting::firstOrCreate([
                    'tenant_id' => $tenantId,
                ]);

                $setting->gateway_charges_status = $request->status;
                $setting->save();
            }

            return back()->with(
                'success',
                ucfirst($request->type) . ' status updated successfully.'
            );

        } catch (\Exception $e) {

            return back()->with('error', $e->getMessage());
        }
    }
    

    // checkout statue
    /*public function updateCheckoutSetting(Request $request, $tenantId)
    {
        $request->validate([
            'field' => 'required',
            'status' => 'required|in:active,inactive',
            'type' => 'required',
        ]);

        try {

            if ($request->type == 'electronic') {

                $setting = EcomCheckoutSetting::firstOrCreate([
                    'tenant_id' => $tenantId,
                ]);

            } else {

                $setting = CheckoutSetting::firstOrCreate([
                    'tenant_id' => $tenantId,
                ]);
            }

            $setting->update([
                $request->field => $request->status,
            ]);

            Log::info('Checkout setting updated successfully', [
                'tenant_id' => $tenantId,
                'project_type' => $request->project_type,
                'field' => $request->field,
                'status' => $request->status,
            ]);

          return back()->with('success', 'Checkout option updated successfully');
         

        } catch (\Exception $e) {

            Log::error('Checkout setting update failed', [
                'tenant_id' => $tenantId,
                'project_type' => $request->project_type ?? null,
                'field' => $request->field ?? null,
                'status' => $request->status ?? null,
                'error' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile(),
            ]);

            return back()->with('error', $e->getMessage());
        }
    }*/

    public function updateCheckoutSetting(Request $request, $tenantId)
    {
        $request->validate([
            'field' => 'required',
            'status' => 'required|in:active,inactive',
            'type' => 'required',
        ]);

        try {

            if ($request->type == 'electronic') {

                $setting = EcomCheckoutSetting::firstOrCreate([
                    'tenant_id' => $tenantId,
                ]);

            } else {

                $setting = CheckoutSetting::firstOrCreate([
                    'tenant_id' => $tenantId,
                ]);
            }

            $setting->update([
                $request->field => $request->status,
            ]);

            Log::info('Checkout setting updated successfully', [
                'tenant_id' => $tenantId,
                'project_type' => $request->project_type,
                'field' => $request->field,
                'status' => $request->status,
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Checkout option updated successfully'
            ]);

        } catch (\Exception $e) {

            Log::error('Checkout setting update failed', [
                 'tenant_id' => $tenantId,
                'project_type' => $request->project_type ?? null,
                'field' => $request->field ?? null,
                'status' => $request->status ?? null,
                'error' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile(),
            ]);

            return response()->json([
                'status' => false,
                'message' => 'Something went wrong',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // WhatsApp template status update for tenant

    public function updateWhatsappTemplateStatus(Request $request)
    {
        $request->validate([
            'tenant_id' => 'required',
            'template_id' => 'required',
            'status' => 'required|in:active,inactive',
            'type' => 'required',
        ]);

        try {

            DB::beginTransaction();
            
            $temaplate = WhatsAppTemplateSetting::class;
            // staff or electronic check
            if ($request->type == 'electronic') {
                $temaplate = ElectronicWhatsAppTemplateSetting::class;
                $settingModel = EcomTenantWhatsappSetting::class;

            }elseif ($request->type == 'appointment') {

                $settingModel = AppointmentTenantWhatsappSettings::class;

            }elseif ($request->type == 'resturant') {

                $settingModel = RestaurantTenantWhatsappSetting::class;

            }else {
                $settingModel = TenantWhatsappSetting::class;
            }

            $settingModel::updateOrCreate(
                [
                    'tenant_id' => $request->new_tenant_id,
                    'template_id' => $request->template_id,
                ],
                [
                    'status' => $request->status,
                ]
            );

            DB::commit();

            Log::info('WhatsApp template status updated', [
                'tenant_id' => $request->new_tenant_id,
                'template_id' => $request->template_id,
                'status' => $request->status,
                'type' => $request->type,
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Template status updated successfully',
            ]);

        } catch (\Exception $e) {

            DB::rollBack();

            Log::error('WhatsApp template status update failed', [
                'tenant_id' => $request->tenant_id ?? null,
                'template_id' => $request->template_id ?? null,
                'type' => $request->type ?? null,
                'error' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile(),
            ]);

            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    // All statu Active in active whatsapp templates
    public function activateAllWhatsappTemplates(Request $request)
    {
        // echo"<pre>";print_r($request->all());die;
        $request->validate([
            'tenant_id' => 'required',
            'status'    => 'required|in:active,inactive',
            'type'      => 'required',
        ]);

        try {

            DB::beginTransaction();

            switch ($request->type) {

                case 'electronic':
                    $settingModel = EcomTenantWhatsappSetting::class;
                    $templates = ElectronicWhatsAppTemplateSetting::pluck('id');
                    break;

                case 'resturant':
                    $settingModel = RestaurantTenantWhatsappSetting::class;
                    $templates = RestaurantWhatsAppTemplateSetting::pluck('id');
                    break;

                case 'appointment':
                    $settingModel = AppointmentTenantWhatsappSettings::class;
                    $templates = AppointmentWhatsAppTemplateSetting::pluck('id');
                    break;

                default: // staff
                    $settingModel = TenantWhatsappSetting::class;
                    $templates = WhatsAppTemplateSetting::pluck('id');
                    break;
            }

            foreach ($templates as $templateId) {

                $settingModel::updateOrCreate(
                    [
                        'tenant_id'  => $request->tenant_id,
                        'template_id'=> $templateId,
                    ],
                    [
                        'status' => $request->status,
                    ]
                );
            }

            DB::commit();

            return response()->json([
                'status'  => true,
                'message' => 'All templates updated successfully',
            ]);

        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'status'  => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
   

    //payment status
    public function changeStatus(Request $request, $type, $id)
    {
        try {

            $status = $request->payment_option;

            if (!$status) {
                return response()->json([
                    'success' => false,
                    'message' => 'Payment option not received.'
                ], 422);
            }

            $tenant = match ($type) {
                'staff'       => Tenant::findOrFail($id),
                'restaurant'  => RestaurantTenant::findOrFail($id),
                'electronic'  => EcomTenant::findOrFail($id),
                'appointment' => AppointmentTenant::findOrFail($id),
                'quiz'        => QuizTenant::findOrFail($id),
                default       => abort(404),
            };

            $tenant->update([
                'payment_option' => $status,
            ]);

            return response()->json([
                'success' => true,
                'status'  => $tenant->payment_option,
                'message' => 'Payment option updated successfully.'
            ]);

        } catch (\Exception $e) {

            \Log::error('Payment Option Update Failed', [
                'type'  => $type,
                'id'    => $id,
                'error' => $e->getMessage(),
                'line'  => $e->getLine(),
            ]);

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }


      // store status
    public function changeStoreStatus(Request $request, $type, $id)
    {
        try {

            $status = $request->store_status;

            if (!$status) {
                return response()->json([
                    'success' => false,
                    'message' => 'Store status not received.'
                ], 422);
            }

            $tenant = match ($type) {
                'staff'       => Tenant::findOrFail($id),
                'restaurant'  => RestaurantTenant::findOrFail($id),
                'electronic'  => EcomTenant::findOrFail($id),
                'appointment' => AppointmentTenant::findOrFail($id),
                'quiz'        => QuizTenant::findOrFail($id),
                default       => abort(404),
            };

            $tenant->update([
                'store_status' => $status
            ]);

            return response()->json([
                'success' => true,
                'status'  => $tenant->store_status,
                'message' => 'Store status updated successfully.'
            ]);

        } catch (\Exception $e) {

            \Log::error('Store Status Update Failed', [
                'type'  => $type,
                'id'    => $id,
                'error' => $e->getMessage(),
                'line'  => $e->getLine(),
            ]);

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    //status
     public function changeTenantStatus(Request $request, $type, $id)
    {
        try {

            $status = $request->status;

            if (!$status) {
                return response()->json([
                    'success' => false,
                    'message' => 'Status not received.'
                ], 422);
            }

            $tenant = match ($type) {
                // 'staff'       => Tenant::findOrFail($id),
                // 'restaurant'  => RestaurantTenant::findOrFail($id),
                // 'electronic'  => EcomTenant::findOrFail($id),
                // 'appointment' => AppointmentTenant::findOrFail($id),
                'quiz'        => QuizTenant::findOrFail($id),
                default       => abort(404),
            };

            $tenant->update([
                'status' => $status,
            ]);

            return response()->json([
                'success' => true,
                'status'  => $tenant->status,
            ]);

        } catch (\Exception $e) {

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ],500);
        }
    }

    public function destroy(Request $request, $type, $id)
    {
        try {

            switch ($type) {

                case 'staff':

                    $tenant = Tenant::findOrFail($id);

                    if ($tenant->user_id) {
                       AdminUser::find($tenant->user_id)?->delete();
                    }

                    $tenant->delete();
                    break;

                case 'electronic':

                    $tenant = EcomTenant::findOrFail($id);

                    if ($tenant->user_id) {
                        \App\Models\electronic\User::find($tenant->user_id)?->delete();
                    }

                    $tenant->delete();
                    break;

                case 'restaurant':

                    $tenant = RestaurantTenant::findOrFail($id);

                    if ($tenant->user_id) {
                        \App\Models\restaurant\User::find($tenant->user_id)?->delete();
                    }

                    $tenant->delete();
                    break;

                case 'appointment':

                    $tenant = AppointmentTenant::findOrFail($id);

                    if ($tenant->user_id) {
                        \App\Models\appointments\User::find($tenant->user_id)?->delete();
                    }

                    $tenant->delete();
                    break;

                case 'quiz':

                    $tenant = QuizTenant::findOrFail($id);

                    if ($tenant->user_id) {
                        QuizUser::find($tenant->user_id)?->delete();
                    }

                    $tenant->delete();

                    break;

                default:
                    abort(404);
            }

            // return back()->with(
            //     'success',
            //     'Tenant deleted successfully.'
            // );

            // $tab = $type == 'restaurant' ? 'restaurant' : $type;

            // return redirect()
            //     ->route('superadmin.tenant.index', [
            //         'tab' => $tab
            //     ])
            //     ->with('success', 'Tenant deleted successfully.');

                $page = $request->current_page ?? 1;

                $params = ['tab' => $type];

                $params[$type . '_page'] = $page;

                return redirect()
                    ->route('superadmin.tenant.index', $params)
                    ->with('success', 'Tenant deleted successfully.');

                

        } catch (\Exception $e) {

            return back()->with(
                'error',
                $e->getMessage()
            );
        }
    }

    public function show($type, $id)
    {
        try {

            $data = [
                'projects'   => [],
                'categories' => collect(),
                'type'       => $type,
            ];

            switch ($type) {

                case 'electronic':

                    $data['tenant'] = EcomTenant::with([
                        'user',
                        'latestBilling',
                    ])->findOrFail($id);

                    $data['user'] = $data['tenant']->user;

                    $data['categories'] = EcomCategory::with([
                        'products.brand'
                    ])->where('tenant_id', $data['tenant']->id)
                    ->get();

                    break;

                case 'restaurant':

                    $data['tenant'] = RestaurantTenant::with([
                        'user',
                        'latestBilling',
                    ])->findOrFail($id);

                    $data['user'] = $data['tenant']->user;

                    $data['categories'] = CrCategory::with([
                        'items'
                    ])->where('tenant_id', $data['tenant']->id)
                    ->get();

                    break;

                case 'appointment':

                    $data['tenant'] = AppointmentTenant::with([
                        'user',
                        'latestBilling',
                    ])->findOrFail($id);

                    $data['user'] = $data['tenant']->user;

                    // $data['categories'] = Category::with([
                    //     'brand'
                    // ])->where('tenant_id', $data['tenant']->id)
                    // ->get();

                    Category::where('tenant_id', $data['tenant']->id)->get();

                    break;

                case 'staff':

                    $data['tenant'] = Tenant::with([
                        'inquiries',
                        'users',
                    
                    ])->findOrFail($id);

                    $data['user'] = $data['tenant']->users->first();

                    break;

                case 'quiz':

                        $data['tenant'] = QuizTenant::with('user')->findOrFail($id);
                        $data['user'] = $data['tenant']->user;
                     break;

                default:
                    abort(404);
            }

            return view('superadmin.tenant.show', $data);

        } catch (\Exception $e) {

            Log::error('Tenant Show Failed', [
                'type'  => $type,
                'id'    => $id,
                'error' => $e->getMessage(),
                'line'  => $e->getLine(),
                'file'  => $e->getFile(),
            ]);

            return redirect()
                ->route('superadmin.tenant.index')
                ->with('error', $e->getMessage());
        }
    }



    // ****************login tenant all panel*******************
    public function loginAsTenant(Request $request, $tenantId, $type = 'electronic')
    {
        try {
            $tenantType = $this->cleanTenantType($type);
            
            // Direct model select karo
            if ($tenantType == 'electronic') {
                $tenant = EcomTenant::find($tenantId);
                $user = ElectronicUser::where('email', $tenant->email)->first();
            }
            elseif ($tenantType == 'retailersadmin') {
                $tenant = EcomTenant::find($tenantId);
                $user = ElectronicUser::where('email', $tenant->email)->first();
            } 
            elseif ($tenantType == 'resturant') {
                $tenant = RestaurantTenant::find($tenantId);
                $user = \App\Models\restaurant\User::where('email', $tenant->email)->first();
            }
            elseif ($tenantType == 'appointment') {
                $tenant = AppointmentTenant::find($tenantId);
                $user =  AppointmentUser::where('email', $tenant->email)->first();
            } elseif ($tenantType == 'quiz') {

            $tenant = QuizTenant::find($tenantId);
            // $user = QuizUser::where('email', $tenant->email)->first();

            if ($tenant) 
                {
                    $user = QuizUser::where( 'email', $tenant->email )->first();
                } 
                else {
                $user = null;
                }

            } 
            else { // staff
                $tenant = Tenant::find($tenantId);
                $user = \App\Models\AdminUser::where('email', $tenant->email)->first();
            }
            
            if (!$tenant || !$user) {
                return back()->with('error', 'Tenant or User not found');
            }

            // Token generate
            $timestamp = time();
            $secretKey = 'my_super_secret_key_'.$tenant->phone;
            $token = hash('sha256', $user->id . '|' . $timestamp . '|' . $tenantType . $secretKey);
           
            if ($tenantType == 'staff') {
               $baseUrl = url('/'); 
            } 
            elseif ($tenantType == 'electronic') {
                // if (app()->environment('local')) {
                //     $baseUrl = 'http://localhost/expensemanager/public/admin';
                // } else {
                //     $baseUrl = 'https://chaloonline.in/admin';
                // }
                $baseUrl = 'https://chaloonline.in/admin';
            }
            elseif ($tenantType == 'retailersadmin') {
                // if (app()->environment('local')) {
                //     $baseUrl = 'http://localhost/expensemanager/public/retailersadmin';
                // } else {
                //     $baseUrl = 'https://chaloonline.in/retailersadmin';
                // }
                 $baseUrl = 'https://chaloonline.in/retailersadmin';
            }  
            elseif ($tenantType == 'appointment') {
                // if (app()->environment('local')) {
                //     $baseUrl = 'http://localhost/appointment/public/admin';
                // } else {
                //     $baseUrl = 'https://appointment.chaloonline.in/admin';
                // }
                 $baseUrl = 'https://appointment.chaloonline.in/admin';
            } 
            elseif ($tenantType == 'resturant') {
                // if (app()->environment('local')) {
                //     $baseUrl = 'http://localhost/restaurant/public/admin';
                // } else {
                //     $baseUrl = 'https://restaurant.chaloonline.in/admin';
                // }
                  $baseUrl = 'https://restaurant.chaloonline.in/admin';
            }
             /*elseif ($tenantType == 'quiz') {
             $baseUrl = 'https://fsrquiz.chaloonline.in';
             
              //$baseUrl = 'http://127.0.0.1:8000';
            }*/

            else {
               $baseUrl = url('/'); 
            }

            // Auto-login redirect
            $finalUrl = $baseUrl . '/auto-login?' . http_build_query([
                'token' => $token,
                'user_id' => $user->id,
                'timestamp' => $timestamp,
                'type' => $tenantType,
            ]);

            /*if ($tenantType == 'quiz') {

                $finalUrl = $baseUrl . '/login?' . http_build_query([
                    'token'     => $token,
                    'user_id'   => $user->id,
                    'timestamp' => $timestamp,
                    'type'      => $tenantType,
                ]);

            } else {

                $finalUrl = $baseUrl . '/auto-login?' . http_build_query([
                    'token'     => $token,
                    'user_id'   => $user->id,
                    'timestamp' => $timestamp,
                    'type'      => $tenantType,
                ]);
            }
            */
  
            return redirect($finalUrl);

        } catch (\Exception $e) {
            Log::error('Login failed: ' . $e->getMessage());
            return back()->with('error', 'Failed: ' . $e->getMessage());
        }
    }

    private function cleanTenantType($type)
    {
        $type = strtolower($type);
        if (str_contains($type, 'electronic')) return 'electronic';
        if (str_contains($type, 'retailersadmin')) return 'retailersadmin';
        if (str_contains($type, 'restaurant') || str_contains($type, 'resturant')) return 'resturant';
        if (str_contains($type, 'appointment')) return 'appointment';
        if (str_contains($type, 'quiz'))  { return 'quiz'; }

        return 'staff';
    }

    public function changePosStatus(Request $request, $type, $id)
    {
        try {

            $tenant = match ($type) {
                'electronic' => EcomTenant::findOrFail($id),
                default => abort(404),
            };

            $tenant->update([
                'pos_status' => $request->status
            ]);

            return response()->json([
                'success' => true,
                'message' => 'POS Status Updated Successfully'
            ]);

        } catch (\Exception $e) {

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get Billing Model based on tenant type
     */
    private function getBillingModel($type)
    {
        return match ($type) {
            'electronic' => EcomBilling::class,
            'restaurant' => RestaurantBilling::class,
            'appointment' => Billing::class,
            'quiz' => QuizBilling::class,
            default => StaffBilling::class,
        };
    }

    /**
     * Get Billing History for tenant (AJAX)
     */
    public function getBillingHistory(Request $request, $type, $tenant)
    {
       
        try {
            Log::info('=== GET BILLING HISTORY ===', [
                'type' => $type,
                'tenant' => $tenant,
                'page' => $request->page,
                'search' => $request->search,
            ]);

            $model = $this->getBillingModel($type);
            Log::info('Billing Model:', ['model' => $model]);

            // $query = $model::where('tenant_id', $tenant);
            $query = $model::with('plan')->where('tenant_id', $tenant);
            Log::info('Query before search:', ['count' => $query->count()]);

            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('plan_name', 'like', "%{$search}%")
                        ->orWhere('plan_duration', 'like', "%{$search}%")
                        ->orWhere('plan_for', 'like', "%{$search}%")
                          // Amount Columns
                        ->orWhere('plan_amount', 'like', "%{$search}%")
                        ->orWhere('offer_amount', 'like', "%{$search}%")
                        ->orWhere('payable_amount', 'like', "%{$search}%")

                        // Date Columns
                        ->orWhereDate('plan_start_date', $search)
                        ->orWhereDate('plan_end_date', $search)

                        // Agar user partial date type kare (2026-07)
                        ->orWhere('plan_start_date', 'like', "%{$search}%")
                        ->orWhere('plan_end_date', 'like', "%{$search}%");
                });
                Log::info('Query after search:', ['count' => $query->count()]);
            }

           

            $billings = $query->latest()->get();

          
            // Log::info('=== BILLING RECORDS FOUND ===', [
            //     'total' => $billings->total(),
            //     'current_page' => $billings->currentPage(),
            //     'per_page' => $billings->perPage(),
            // ]);

            // return response()->json([
            //     'success' => true,
            //     'data' => $billings->items(),
            //     'pagination' => [
            //         'current_page' => $billings->currentPage(),
            //         'last_page' => $billings->lastPage(),
            //         'total' => $billings->total(),
            //         'per_page' => $billings->perPage(),
            //     ],
            //     'debug' => [
            //         'type' => $type,
            //         'tenant' => $tenant,
            //         'model' => $model,
            //         'total_records' => $billings->total(),
            //     ]
            // ]);

            
            return response()->json([
                'success' => true,
                'data' => $billings,
                'debug' => [
                    'type' => $type,
                    'tenant' => $tenant,
                    'model' => $model,
                    'total_records' => $billings->count(),
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('=== GET BILLING HISTORY FAILED ===', [
                'type' => $type,
                'tenant' => $tenant,
                'error' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'error_type' => get_class($e),
            ], 500);
        }
    }

    /**
     * Download Billing Invoice (Tenant Wise)
     */
    public function downloadBillingTenant($type, $billing)
    {
        try {
            $model = $this->getBillingModel($type);
            $billing = $model::findOrFail($billing);

            $clientName = '';
            $clientAddress = '';

            switch ($type) {
                case 'staff':
                    $billing->load('tenant.users');
                    $clientName = $billing->tenant->users?->name ?? '';
                    $clientAddress = $billing->tenant->address ?? '';
                  
                    break;

                case 'electronic':
                    $billing->load('tenant.user');
                    $clientName = $billing->tenant->user->name ?? '';
                    $clientAddress = $billing->tenant->address ?? '';
                    break;

                case 'restaurant':
                    $billing->load('tenant.user');
                    $clientName = $billing->tenant->user->name ?? '';
                    $clientAddress = $billing->tenant->address ?? '';
                    break;

                case 'appointment':
                    $billing->load('tenant.user');
                    $clientName = $billing->tenant->user->name ?? '';
                    $clientAddress = $billing->tenant->address ?? '';
                    break;

                case 'quiz':
                    $billing->load('tenant.user');
                    $clientName = $billing->tenant->user->name ?? '';
                    $clientAddress = $billing->tenant->address ?? '';
                    break;
            }

            $data = [
                'date' => $billing->created_at->format('d M Y'),
                'client_name' => $clientName,
                'client_address' => $clientAddress,
                'client_city' => optional($billing->tenant)->city ?? '',
                'client_state' => optional($billing->tenant)->state ?? '',
                'client_pincode' => optional($billing->tenant)->pincode ?? '',
                'client_phone' => optional($billing->tenant)->phone ?? '',
                'client_email' => optional($billing->tenant)->email ?? '',
                'plan_name' => $billing->plan_name,
                'plan_duration' => $billing->plan_duration,
                'plan_for' => $billing->plan_for,
                'plan_amount' => $billing->plan_amount,
                'offer_amount' => $billing->offer_amount,
                'addon_service_amount' => $billing->addon_service_amount,
                'payable_amount' => $billing->payable_amount,
                'plan_start_date' => optional($billing->plan_start_date)->format('d M Y'),
                'plan_end_date' => optional($billing->plan_end_date)->format('d M Y'),
                'payment_status' => $billing->payment_status,
                 'validity_days' => $billing->validity_days ?? null,
                'extra_days'    => $billing->extra_days ?? null,
                'invoice_id' => 'INV-' . date('Y') . '-' . str_pad($billing->id, 4, '0', STR_PAD_LEFT),
               
            ];

            ob_start();
            extract($data);
            include public_path('htmltemplate/plan_billing.php');
            $html = ob_get_clean();

            $pdf = Pdf::loadHTML($html)->setPaper('A4', 'landscape');

            return $pdf->download('plan_invoice.pdf');

        } catch (\Exception $e) {
            Log::error('Download Billing Failed', [
                'type' => $type,
                'billing' => $billing,
                'error' => $e->getMessage(),
                'line' => $e->getLine(),
            ]);

            return back()->with('error', $e->getMessage());
        }
    }

    // // ****************login tenat end*******************

    

     
 
}
