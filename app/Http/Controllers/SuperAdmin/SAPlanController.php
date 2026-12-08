<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\restaurant\RestaurantPlan;
use App\Models\appointments\AppointmentPlan;
use App\Models\electronic\EcomPlan;
use App\Models\electronic\EcomTenant;
use App\Models\electronic\EcomBilling;

use App\Models\electronic\PosPlan;
use App\Models\electronic\Payment as EcomPayment;
use App\Models\restaurant\Payment as RestaurantPayment;
use App\Models\restaurant\Tenant  as RestaurantTenant;
use App\Models\restaurant\Billing as RestaurantBilling;
use App\Models\appointments\Payment as AppointmentPayment;
use App\Models\appointments\Tenant  as AppointmentTenant;
use App\Models\appointments\Billing as AppointmentBilling;
use App\Models\Plan;

use App\Models\quiz\PosPlan as QuizPosPlan;
use App\Models\quiz\Tenant as QuizTenant;
use App\Models\quiz\Payment as QuizPayment;
use App\Models\quiz\Billing as QuizBilling;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon; 
use App\Models\appointments\BusinessCategory;
use App\Models\appointments\BusinessType;
use Illuminate\Http\JsonResponse;
use ZipArchive;
use App\Models\electronic\EcomNotificationMsgWalletHistory;
use App\Models\electronic\EcomNotificationMsgWallet;
use App\Repositories\Admin\ActionTrailRepositoryInterface;




class SAPlanController extends Controller
{

  protected ActionTrailRepositoryInterface $actionTrailRepository;
    public function __construct(ActionTrailRepositoryInterface $actionTrailRepository)
    {
        $this->actionTrailRepository = $actionTrailRepository;
    }
    private function getModelByType($type)
    {
        switch ($type) {

            case 'staff':
                return Plan::query();

            case 'resturant':
                return RestaurantPlan::query();

            case 'electronic':
                return EcomPlan::query();

            case 'appointment':
                return AppointmentPlan::query();

            case 'electronic-pos':
                return PosPlan::query();    
            
            case 'quiz-pos':
                  return QuizPosPlan::query();    

            default:
                return Plan::query();
        }
    }
        
    public function index(Request $request)
    {
        $type = $request->type ?? 'staff';

        $filters = $request->only([
        'search'
        ]);

        $query = $this->getModelByType($type);
            if (!empty($filters['search'])) {
                $query->where('plan_name', 'like', '%' . $filters['search'] . '%');
            }

        $plans = $query->latest()->paginate(10);

        $PlanCount = $plans->total();
        
        $posPlans = collect();
        $posPlanCount = 0;

        if($type == 'electronic')
        {
            $posQuery = PosPlan::query();
            if (!empty($filters['search'])) {
                $posQuery->where('plan_name', 'like', '%' . $filters['search'] . '%');
            }

            $posPlans = $posQuery->latest()->paginate(10);

            $posPlanCount = $posPlans->total();
        }

         // Quiz POS Plans
        $quizPosPlans = collect();
        $quizPosPlanCount = 0;

        if ($type == 'quiz') {
            $quizPosQuery = QuizPosPlan::query();
            if (!empty($filters['search'])) { $quizPosQuery->where('plan_name','like','%' . $filters['search'] . '%');}
            $quizPosPlans = $quizPosQuery->latest()->paginate(10);
            $quizPosPlanCount = $quizPosPlans->total();
        }

        return view('superadmin.plan.index',compact('plans', 'type', 'PlanCount', 'posPlans', 'posPlanCount' , 'quizPosPlans','quizPosPlanCount'));
    }


    public function create(Request $request)
    {
        $type = $request->type ?? 'staff';
        $businessCategories = BusinessCategory::where('status', 'active')
            ->orderBy('name')
            ->get(['id', 'name']);
        return view('superadmin.plan.create', compact('type','businessCategories'));
    }


    
   
    public function store(Request $request)
    {
        $type = $request->type ?? 'resturant';

        switch ($type) {

            case 'electronic':
                $model = new EcomPlan();
                break;

            case 'appointment':
                $model = new AppointmentPlan();
                break;

            case 'resturant':
                $model = new RestaurantPlan();
                break;

            case 'staff':
            default:
                $model = new Plan();
                break;
        }

        $data = [
            'plan_name' => $request->plan_name,
            'monthly_plan_price' => $request->monthly_plan_price,
            'monthly_offer_price' => $request->monthly_offer_price,
            'quarterly_plan_price' => $request->quarterly_plan_price,
            'quarterly_offer_price' => $request->quarterly_offer_price,
            'annually_plan_price' => $request->annually_plan_price,
            'annually_offer_price' => $request->annually_offer_price,
            'sms' => $request->sms ?? 0,
            'email' => $request->email ?? 0,
            'whatsapp' => $request->whatsapp ?? 0,
        ];

        if ($type != 'staff') {
            $data['plan_for'] = $request->plan_for;
        }

        if ($type == 'appointment') {
            $data['business_category_id'] = $request->business_category_id;
            $data['business_type_id'] = $request->business_type_id;
        }

        $model->create($data);

        return redirect()
            ->route('superadmin.plan.index', ['type' => $type])
            ->with('success', 'Plan created successfully');
    }

   

    public function edit(Request $request, $id)
    {
        $type = $request->type ?? 'resturant';
        $businessCategories = collect();
        switch ($type) {
            case 'electronic':
                $plan =  EcomPlan::findOrFail($id);
                break;
            case 'appointment':
                $plan = AppointmentPlan::findOrFail($id);
                $businessCategories = BusinessCategory::where('status', 'active')
            ->orderBy('name')
            ->get(['id', 'name']);
                break;

            case 'resturant':
                $plan = RestaurantPlan::findOrFail($id);
                break;

            case 'staff':
            default:
                $plan = Plan::findOrFail($id);
                break;
        }

        return view('superadmin.plan.edit', compact('plan', 'type','businessCategories'));
    }

    public function update(Request $request, $id)
    {
        $type = $request->type ?? 'resturant';

        switch ($type) {
            case 'electronic':
                $plan =  EcomPlan::findOrFail($id);
                break;
            case 'appointment':
                $plan = AppointmentPlan::findOrFail($id);
                break;

            case 'resturant':
                $plan = RestaurantPlan::findOrFail($id);
                break;

            case 'staff':
            default:
                $plan = Plan::findOrFail($id);
                break;
        }

        $data = [
            'plan_name' => $request->plan_name,
            'monthly_plan_price' => $request->monthly_plan_price,
            'monthly_offer_price' => $request->monthly_offer_price,
            'quarterly_plan_price' => $request->quarterly_plan_price,
            'quarterly_offer_price' => $request->quarterly_offer_price,
            'annually_plan_price' => $request->annually_plan_price,
            'annually_offer_price' => $request->annually_offer_price,
            'sms' => $request->sms ?? 0,
            'email' => $request->email ?? 0,
            'whatsapp' => $request->whatsapp ?? 0,
        ];

        if ($type != 'staff') {
            $data['plan_for'] = $request->plan_for;
        }

        if ($type == 'appointment') {
            $data['business_category_id'] = $request->business_category_id;
            $data['business_type_id'] = $request->business_type_id;
        }

        $plan->update($data);

        return redirect()
            ->route('superadmin.plan.index', ['type' => $type])
            ->with('success', 'Plan updated successfully');
    }



     // Superadmin/Tenant/ElectronicController.php ya jo bhi controller hai

    // ===== NEW METHOD: Get Plans by Tenant Type =====
    public function getPlansByType(Request $request)
    {
        $tenantType = $request->tenant_type ?? 'staff';
        
        // Type ko clean karo (agar "restaurantTenants" aaya to "resturant" banao)
        $tenantType = $this->cleanTenantType($tenantType);
        
        // getModelByType() se sahi model ka query lo
        $query = $this->getModelByType($tenantType);
        
        // Active plans fetch karo
        $plans = $query
                    ->get();
        
        return response()->json([
            'plans' => $plans,
            'tenant_type' => $tenantType
        ]);
    }

    // ===== Helper: Type Clean Karne Ke Liye =====
    private function cleanTenantType($type)
    {
        if (str_contains(strtolower($type), 'restaurant')) {
            return 'resturant';
        } elseif (str_contains(strtolower($type), 'electronic')) {
            return 'electronic';
        } elseif (str_contains(strtolower($type), 'appointment')) {
            return 'appointment';
        } elseif (str_contains(strtolower($type), 'staff')) {
            return 'staff';
        }elseif (str_contains(strtolower($type), 'electronic-pos')) {
            return 'electronic-pos';
        }
        return 'staff';
    }

    // ===== UPDATED: getPlanDetail Method =====
    public function getPlanDetail(Request $request)
    {
        $tenantType = $this->cleanTenantType($request->tenant_type ?? 'staff');
        
        // getModelByType() se sahi model ka query lo
        $query = $this->getModelByType($tenantType);
        $plan = $query->find($request->plan_id);
        
        $amount = 0;

        if(!empty($plan)) {
            if($request->duration == 'monthly'){
                $amount = $plan->monthly_offer_price ?? $plan->monthly_plan_price ?? 0;
            }
            elseif($request->duration == 'quarterly'){
                $amount = $plan->quarterly_offer_price ?? $plan->quarterly_plan_price ?? 0;
            }
            elseif($request->duration == 'annually'){
                $amount = $plan->annually_offer_price ?? $plan->annually_plan_price ?? 0;
            }
        }

        return response()->json([
            'amount' => $amount,
            'tenant_type' => $tenantType
        ]);
    }

   
    // ********renew plan all tenenat start*************
    public function renewPlan(Request $request)
    {
        try {
            // 1. Validation
            $request->validate([
                'tenant_id'         => 'required|integer',
                'tenant_type'       => 'required|string',
                'billing_id'        => 'nullable|integer',
                'plan_id'           => 'required|integer',
                'plan_duration'     => 'required|in:monthly,quarterly,annually',
                'total_amount'      => 'required|numeric|min:0',
                'payment_type'      => 'required|in:bank,cash,card,emi,exchange,upi,online',
                'pay_to'            => 'required|string|max:255',
                'free_notification' => 'required|in:email,sms,whatsapp',
            ]);

            DB::beginTransaction();

            // 2. Tenant Type Clean Karo
            $tenantType = $this->cleanTenantType($request->tenant_type);

            // 3. Configuration Mapping (Type ke according)
            $config = $this->getTenantConfig($tenantType);
            
            $dbConn = $config['connection'];
            $tenantModel = $config['tenant_model'];
            $planModel = $config['plan_model'];
            $paymentModel = $config['payment_model'];
            $billingModel = $config['billing_model'];




            // 4. Fetch Data (Dynamic Model & Connection)
            $tenant = $tenantModel::on($dbConn)->findOrFail($request->tenant_id);
            $plan = $planModel::on($dbConn)->findOrFail($request->plan_id);

            // 5. Duration & Amount Calculation
            $durationMap = [
                'monthly'   => ['plan_price' => $plan->monthly_plan_price, 'offer_price' => $plan->monthly_offer_price],
                'quarterly' => ['plan_price' => $plan->quarterly_plan_price, 'offer_price' => $plan->quarterly_offer_price],
                'annually'  => ['plan_price' => $plan->annually_plan_price, 'offer_price' => $plan->annually_offer_price],
            ];

            $selectedPlan = $durationMap[$request->plan_duration] ?? $durationMap['annually'];
            $planAmount = $selectedPlan['plan_price'];
            $offerAmount = $selectedPlan['offer_price'];
            $payableAmount = $offerAmount ?? $planAmount;

            // 6. Date Calculation
            $daysMap = ['monthly' => 30, 'quarterly' => 90, 'annually' => 365];
            $startDate = Carbon::now();
            $endDate = Carbon::now()->addDays($daysMap[$request->plan_duration] ?? 30)->toDateString();

            // 7. Payment Table Entry - Always NEW ENTRY
            $payment = $paymentModel::on($dbConn)->create([
                'tenant_id'      => $request->tenant_id,
                'user_id'        => $tenant->user_id ?? null,
                'plan_id'        => $plan->id,
                'contact'        => $tenant->phone ?? $tenant->contact_number ?? null,
                'status'         => 'success',
                'payment_type'   => $request->payment_type,
                'payment_amount' => $payableAmount,
            ]);

            // 8. Billing Table Entry - Always NEW ENTRY
            
            

            $free_notification = $request->free_notification;

            $billingData = [
                'tenant_id'        => $request->tenant_id,
                'payment_table_id' => $payment->id,
                'contact'          => $tenant->phone ?? $tenant->contact_number ?? null,
                'plan_id'          => $plan->id,
                'plan_name'        => $plan->plan_name,
                'plan_duration'    => $request->plan_duration,
                'plan_amount'      => $planAmount,
                'offer_amount'     => $offerAmount,
                'payable_amount'   => $payableAmount,
                'tax'              => 0,
                'plan_start_date'  => $startDate,
                'plan_end_date'    => $endDate,
                'payment_status'   => 'paid',
                'payment_method'   => $request->payment_type,
                'pay_to'           => $request->pay_to,
                'free_notification'=> $free_notification,
            ];

            
            switch($free_notification) {
                case 'sms':
                    $billingData['sms'] = $plan->sms ?? 0;
                    $billingData['sms_status'] = '1';
                    break;
                case 'email':
                    $billingData['email'] = $plan->email ?? 0;
                    $billingData['email_status'] = '1';
                    break;
                case 'whatsapp':
                    $billingData['whatsapp'] = $plan->whatsapp ?? 0;
                    $billingData['whatsapp_status'] = '1';
                    break;
            }

            if ($dbConn == 'mysql_appointments') {
                $billingData['business_category_id'] = $plan?->business_category_id;
                $billingData['business_type_id'] = $plan?->business_type_id;
            }

            // ✅ Always NEW ENTRY CREATE (No Update)
            $billing = $billingModel::on($dbConn)->create($billingData);

            if ($dbConn == 'mysql_electronic') {
                $this->updateNotificationMsgWalletHistory($billing->id);
            }

            DB::commit();

            Log::info('Plan renewed successfully - New entries created', [
                'tenant_id'   => $request->tenant_id,
                'tenant_type' => $tenantType,
                'payment_id'  => $payment->id,
                'billing_id'  => $billing->id,
                'amount'      => $payableAmount,
            ]);

            return redirect()->back()->with('success', 
                '✅ Plan renewed for ' . ($tenant->retailer_name ?? $tenant->name) . 
                ' | Type: ' . ucfirst($tenantType) .
                ' | Amount: ₹' . $payableAmount . 
                ' | Valid till: ' . Carbon::parse($endDate)->format('d M Y')
            );

        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Renew failed: ' . $e->getMessage(), [
                'request_data' => $request->all(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);
            
            return redirect()->back()
                ->with('error', '❌ Failed: ' . $e->getMessage())
                ->withInput();
        }
    }


    // ===== Helper: Configuration Mapping (Models, Connections, Tables) =====
    private function getTenantConfig($type)
    {
        $configs = [
            'electronic' => [
                'connection'     => 'mysql_electronic',
                'tenant_model'   => EcomTenant::class,
                'plan_model'     => EcomPlan::class,
                'payment_model'  => EcomPayment::class,
                'billing_model'  => EcomBilling::class,
            ],
            'resturant' => [
                'connection'     => 'mysql_restaurant', 
                'tenant_model'   => RestaurantTenant::class,
                'plan_model'     => RestaurantPlan::class,
                'payment_model'  => RestaurantPayment::class,
                'billing_model'  => RestaurantBilling::class,
            ],
            'appointment' => [
                'connection'     => 'mysql_appointments', 
                'tenant_model'   => AppointmentTenant::class,
                'plan_model'     => AppointmentPlan::class,
                'payment_model'  => AppointmentPayment::class, 
                'billing_model'  => AppointmentBilling::class,
            ],
            'staff' => [
                'connection'     => 'mysql', 
                'tenant_model'   => \App\Models\Tenant::class,
                'plan_model'     => \App\Models\Plan::class,
                'payment_model'  => \App\Models\Payment::class,
                'billing_model'  => \App\Models\Billing::class,
            ],
            'electronic-pos' => [
                'connection'     => 'mysql_electronic',
                'tenant_model'   => EcomTenant::class,
                'plan_model'     => PosPlan::class,
                'payment_model'  => EcomPayment::class,
                'billing_model'  => EcomBilling::class,
            ],
        ];
        
        return $configs[$type] ?? $configs['staff'];
    }

   
   
    // ********renew plan all tenenat end***************


    public function getBusinessTypesByCategory($categoryId): JsonResponse
    {
        $types = BusinessType::where('business_category_id', $categoryId)
            ->where('status', 'active')
            ->orderBy('name')
            ->get(['id', 'name']);
        return response()->json($types);
    }
    // *********update notifiacation wallet data***********
    //  public function updateNotificationWalletAllTenant()
    // {
    //     // All billing records loop
    //     $billingId=68;
    //     $this->updateNotificationMsgWalletHistory($billingId);
    // }

    public function updateNotificationWalletAllTenant()
    {
        $billings = EcomBilling::select('tenant_id', DB::raw('MAX(id) as billing_id'))
            ->groupBy('tenant_id')
            ->get();

        $success = 0;
        $failed = 0;

        foreach ($billings as $billing) {

            try {

                $this->updateNotificationMsgWalletHistory($billing->billing_id);

                $success++;

            } catch (\Exception $e) {

                $failed++;

                \Log::error('Wallet Update Failed', [
                    'billing_id' => $billing->billing_id,
                    'tenant_id'  => $billing->tenant_id,
                    'error'      => $e->getMessage(),
                ]);
            }
        }

        return response()->json([
            'status' => true,
            'total_tenants' => $billings->count(),
            'success' => $success,
            'failed' => $failed,
        ]);
    }
    
    // *************update notifiacation wallet data***********
    public function updateNotificationMsgWalletHistory($billingId)
    {
        try {

            $billing = EcomBilling::find($billingId);
          

            // Duplicate check
            $existingEntry = EcomNotificationMsgWalletHistory::where('ecom_billing_id', $billingId)->first();

            if ($existingEntry) {
                return response()->json([
                    'status' => false,
                    'message' => 'Wallet history already exists.'
                ], 409);
            }
            
          
           

            $type = $billing->free_notification ?: 'whatsapp';

            switch ($type) {

                case 'sms':
                    $msgQty = $billing->sms ?? 0;
                    break;

                case 'email':
                    $msgQty = $billing->email ?? 0;
                    $type = 'mail';
                    break;

                case 'whatsapp':
                default:
                    $type = 'whatsapp';
                    $msgQty = $billing->whatsapp ?? 0;
                    break;
            }
         
            $walletHistory = EcomNotificationMsgWalletHistory::create([

                'tenant_id'       => $billing->tenant_id,
                'ecom_billing_id' => $billing->id,
                'plan_id'         => $billing->plan_id,
                'payments_id'     => $billing->payment_table_id,
                'date'            => $billing->created_at? $billing->created_at->toDateString(): now()->toDateString(),

                'type'            => $type,
                'msg_qty'         => $msgQty,

                'expiry_date'     => $billing->plan_end_date,

                'amount'          => $billing->payable_amount ?? 0,

                'msg_pack_id'     => null,

                'updated_by_id'   => auth()->id(),
            ]);

            $this->updateTenantNotificationWallet($walletHistory->id);

            Log::info('Notification wallet history created', [
                'billing_id' => $billing->id,
                'history_id' => $walletHistory->id,
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Wallet history created successfully.',
                'data' => $walletHistory
            ]);

        } catch (\Exception $e) {

            Log::error('Wallet history error', [
                'billing_id' => $billingId,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
    // ********************update notifiacation wallet data end****************
    public function updateTenantNotificationWallet($walletHistoryId)
    {
        $history = EcomNotificationMsgWalletHistory::findOrFail($walletHistoryId);

        $wallet = EcomNotificationMsgWallet::firstOrNew([
            'tenant_id' => $history->tenant_id,
        ]);

        switch ($history->type) {

            case 'sms':
                $wallet->sms = ($wallet->sms ?? 0) + $history->msg_qty;
                $wallet->sms_status = 'active';
                break;

            case 'mail':
                $wallet->email = ($wallet->mail ?? 0) + $history->msg_qty;
                $wallet->email_status = 'active';
                break;

            case 'whatsapp':
            default:
                $wallet->whatsapp = ($wallet->whatsapp ?? 0) + $history->msg_qty;
                $wallet->whatsapp_status = 'active';
                break;
        }

        $wallet->status = 'active';
        $wallet->last_update_date = now();
        $wallet->last_wallet_history_id = $history->id;

        $wallet->save();

        return $wallet;
    }

  
    // plan status
    public function changeStatus(Request $request, $type, $id)
    {
        try {

            $status = $request->status;

            if(!$status){
                return response()->json([
                    'success'=>false,
                    'message'=>'Status not received'
                ],422);
            }


            switch ($type) {

                case 'staff':
                    $plan = Plan::findOrFail($id);
                    $tableName = 'plans';
                    break;

                case 'resturant':
                    $plan = RestaurantPlan::findOrFail($id);
                    $tableName = 'cr_plans';
                    break;

                case 'electronic':
                    $plan = EcomPlan::findOrFail($id);
                    $tableName = 'ecom_plan';
                    break;

                case 'appointment':
                    $plan = AppointmentPlan::findOrFail($id);
                    $tableName = 'plans';
                    break;

                default:
                    abort(404);
            }


            // OLD DATA
            $oldData = $plan->only([
                'id',
                'plan_name',
                'status'
            ]);


            // UPDATE STATUS
            $plan->update([
                'status'=>$status
            ]);


            // NEW DATA
            $newData = $plan->fresh()->only([
                'id',
                'plan_name',
                'status'
            ]);



            // ACTION TRAIL
            $this->actionTrailRepository->storeActionTrail([

                'table_name'   => $tableName,

                'reference_id' => $plan->id,

                // superadmin me tenant nahi hota
                'tenant_id'    => null,

                'action'       => 'edit',

                'old_details'  => $oldData,

                'details'      => $newData,

            ]);



            Log::info('Plan status updated successfully',[
                'type'=>$type,
                'plan_id'=>$plan->id,
                'old_status'=>$oldData['status'] ?? null,
                'new_status'=>$status,
                'updated_by'=>auth()->id(),
            ]);



            return response()->json([
                'success'=>true,
                'status'=>$plan->status,
                'message'=>'Plan status updated successfully'
            ]);


        } catch(\Exception $e){


            Log::error('Plan Status Update Failed',[

                'type'=>$type,

                'id'=>$id,

                'user_id'=>auth()->id(),

                'error'=>$e->getMessage(),

                'file'=>$e->getFile(),

                'line'=>$e->getLine(),

            ]);


            return response()->json([
                'success'=>false,
                'message'=>$e->getMessage()
            ],500);
        }
    }



    public function createPos(Request $request)
    {
        $type = $request->type ?? 'electronic';

        if (!in_array($type, ['electronic', 'quiz'])) {
            abort(404);
        }

        return view('superadmin.plan.create_pos', compact('type'));
    }
        
    
    public function storePos(Request $request)
    {
        try {

            $type = $request->type ?? 'electronic';

            if (!in_array($type, ['electronic', 'quiz'])) {
                abort(404);
            }

            $data = [
                'plan_name'     => $request->plan_name,
                'validity_days' => $request->validity_days,
                'extra_days'    => $request->extra_days,
                'price'         => $request->price,
                'offer_price'   => $request->offer_price,
                'sms'           => $request->sms ?? 0,
                'email'         => $request->email ?? 0,
                'whatsapp'      => $request->whatsapp ?? 0,
                'view_for'      => $request->view_for ?? 'retailer',
                'create_by'     => 'SuperAdmin',
                'update_by'     => 'SuperAdmin',
            ];

            if ($type === 'quiz') {

                $pos = QuizPosPlan::create($data);

                $tableName = 'quiz_pos_plans';

            } else {

                $pos = PosPlan::create($data);

                $tableName = 'pos_plans';
            }

            // Action Trail
            $this->actionTrailRepository->storeActionTrail([
                'table_name'   => $tableName,
                'reference_id' => $pos->id,
                'tenant_id'    => null,
                'action'       => 'add',
                'old_details'  => null,
                'details'      => $pos->toArray(),
            ]);

            return redirect()
                ->route('superadmin.plan.index', ['type' => $type])
                ->with('success', 'Plan created successfully');

        } catch (\Throwable $e) {

            Log::error('Failed to create POS Plan.', [
                'message' => $e->getMessage(),
                'file'    => $e->getFile(),
                'line'    => $e->getLine(),
                'trace'   => $e->getTraceAsString(),
                'request' => $request->all(),
            ]);

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Something went wrong while creating the plan.');
        }
    }

    
    public function editPos(Request $request)
    {
        $type = $request->type ?? 'electronic';

        if (!in_array($type, ['electronic', 'quiz'])) {
            abort(404);
        }

        if ($type === 'quiz') {
            $plan = QuizPosPlan::findOrFail($request->id);
        } else {
            $plan = PosPlan::findOrFail($request->id);
        }

        return view('superadmin.plan.edit_pos', compact('plan', 'type'));
    }

   
    public function updatePos(Request $request)
    {
        try {

            $type = $request->type ?? 'electronic';

            if (!in_array($type, ['electronic', 'quiz'])) {
                abort(404);
            }

            // Correct table/model select
            if ($type === 'quiz') {

                $plan = QuizPosPlan::findOrFail($request->id);
                $tableName = 'quiz_pos_plans';

            } else {

                $plan = PosPlan::findOrFail($request->id);
                $tableName = 'pos_plans';
            }

            // OLD DATA
            $oldData = $plan->toArray();

            $data = [
                'plan_name'     => $request->plan_name,
                'validity_days' => $request->validity_days,
                'extra_days'    => $request->extra_days,
                'price'         => $request->price,
                'offer_price'   => $request->offer_price,
                'sms'           => $request->sms ?? 0,
                'email'         => $request->email ?? 0,
                'whatsapp'      => $request->whatsapp ?? 0,
                'view_for'      => $request->view_for ?? 'retailer',
                'update_by'     => 'SuperAdmin',
            ];

            // UPDATE
            $plan->update($data);

            // NEW DATA
            $newData = $plan->fresh()->toArray();

            // ACTION TRAIL
            $this->actionTrailRepository->storeActionTrail([
                'table_name'   => $tableName,
                'reference_id' => $plan->id,
                'tenant_id'    => null,
                'action'       => 'edit',
                'old_details'  => $oldData,
                'details'      => $newData,
            ]);

            // Same tab par wapas
            return redirect()
                ->route('superadmin.plan.index', ['type' => $type])
                ->with('success', 'Plan updated successfully');

        } catch (\Throwable $e) {

            Log::error('Failed to update POS Plan.', [
                'message' => $e->getMessage(),
                'file'    => $e->getFile(),
                'line'    => $e->getLine(),
                'trace'   => $e->getTraceAsString(),
                'request' => $request->all(),
            ]);

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Something went wrong while updating the plan.');
        }
    }

 
    public function changeStatusPos(Request $request, $type, $id)
    {
         try {

                $status = $request->status;

                if (!$status) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Status not received'
                    ], 422);
                }

                if ($type === 'quiz') {

                    $plan = QuizPosPlan::findOrFail($id);
                    $tableName = 'quiz_pos_plans';

                } elseif ($type === 'electronic') {

                    $plan = PosPlan::findOrFail($id);
                    $tableName = 'pos_plans';

                } else {

                    abort(404);
                }

                $oldData = $plan->only([
                    'id',
                    'plan_name',
                    'status'
                ]);

                $plan->update([
                    'status' => $status
                ]);

                $newData = $plan->fresh()->only([
                    'id',
                    'plan_name',
                    'status'
                ]);

                $this->actionTrailRepository->storeActionTrail([
                    'table_name'   => $tableName,
                    'reference_id' => $plan->id,
                    'tenant_id'    => null,
                    'action'       => 'edit',
                    'old_details'  => $oldData,
                    'details'      => $newData,
                ]);

                return response()->json([
                    'success' => true,
                    'status'  => $plan->status,
                    'message' => 'Plan status updated successfully'
                ]);

            } catch (\Exception $e) {

                Log::error('Plan Status Update Failed', [
                    'type'  => $type,
                    'id'    => $id,
                    'error' => $e->getMessage(),
                ]);

                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], 500);
            }
    }

    // ***********pos plan electronic*******************

    //  public function getPlansByTypePos(Request $request)
    // {
        
    //     $tenantType = $request->tenant_type ?? 'electronic-pos';
        
    //     // Type ko clean karo (agar "restaurantTenants" aaya to "resturant" banao)
    //     // $tenantType = $this->cleanTenantType($tenantType);
        
    //     // getModelByType() se sahi model ka query lo
    //     $query = $this->getModelByType($tenantType);
        
    //     // Active plans fetch karo
    //     $plans = $query
    //                 ->get();       
                 
        
    //     return response()->json([
    //         'plans' => $plans,
    //         'tenant_type' => $tenantType
    //     ]);
    // }

    /*public function getPlansByTypePos(Request $request)
    {
         $tenantType = $request->tenant_type ?? 'electronic-pos';
        $plans = PosPlan::where('status', 'active')
            ->orderBy('offer_price', 'asc')
            ->get();

        return response()->json([
            'plans' => $plans,
            'tenant_type' => $tenantType
        ]);
    }*/

    public function getPlansByTypePos(Request $request)
    {
        $tenantType = $request->tenant_type ?? 'electronic-pos';

        if ($tenantType === 'quiz-pos') {

            $plans = QuizPosPlan::where('status', 'active')
                ->orderBy('offer_price', 'asc')
                ->get();

        } else {

            // Existing Electronic POS code
            $plans = PosPlan::where('status', 'active')
                ->orderBy('offer_price', 'asc')
                ->get();
        }

        return response()->json([
            'plans' => $plans,
            'tenant_type' => $tenantType
        ]);
    }

    /*public function renewPlanPos(Request $request)
    {
        try {
            // 1. Validation
            $request->validate([
                'tenant_id'         => 'required|integer',
                'plan_id'           => 'required|integer',
                'total_amount'      => 'required|numeric|min:0',
                'start_date'        => 'required|date',
                'expiry_date'       => 'required|date|after:start_date',
                'payment_type'      => 'required|in:bank,cash,card,emi,exchange,upi,online',
                'pay_to'            => 'required|string|max:255',
            ]);

            DB::beginTransaction();

            // 2. Direct Models (No Config)
            $tenant = EcomTenant::on('mysql_electronic')->findOrFail($request->tenant_id);
            $plan = PosPlan::on('mysql_electronic')->findOrFail($request->plan_id);

            // 3. Amount & Days Calculation
            $planAmount = $plan->price;
            $offerAmount = $plan->offer_price;
            $payableAmount = $request->total_amount;
            
            $startDate = Carbon::parse($request->start_date);
            $endDate = Carbon::parse($request->expiry_date);
            $totalDays = $startDate->diffInDays($endDate);

            // 4. Payment Entry
            $payment = EcomPayment::on('mysql_electronic')->create([
                'tenant_id'      => $request->tenant_id,
                'user_id'        => $tenant->user_id ?? null,
                'plan_id'        => $plan->id,
                'contact'        => $tenant->phone ?? $tenant->contact_number ?? null,
                'status'         => 'success',
                'payment_type'   => $request->payment_type,
                'payment_amount' => $payableAmount,
            ]);

            // 5. Billing Entry (EcommerceBilling)
            $free_notification = $request->free_notification ?? 'whatsapp';

            $billingData = [
                'tenant_id'        => $request->tenant_id,
                'payment_table_id' => $payment->id,
                'contact'          => $tenant->phone ?? $tenant->contact_number ?? null,
                'plan_id'          => $plan->id,
                'plan_name'        => $plan->plan_name,
                'plan_duration'    => $totalDays,
                'plan_amount'      => $planAmount,
                'offer_amount'     => $offerAmount,
                'payable_amount'   => $payableAmount,
                'tax'              => 0,
                'plan_start_date'  => $startDate->toDateString(),
                'plan_end_date'    => $endDate->toDateString(),
                'payment_status'   => 'paid',
                'payment_method'   => $request->payment_type,
                'pay_to'           => $request->pay_to,
                'free_notification'=> $free_notification,
                'plan_for'         => 'pos',
                'validity_days'    => $plan->validity_days ?? 0,
                'extra_days'       => $plan->extra_days ?? 0,
                'sms'              => $plan->sms ?? 0,
                'whatsapp'         => $plan->whatsapp ?? 0,
                'email'            => $plan->email ?? 0,
            ];

            // Notification status
            $billingData['sms_status'] = '1';
            $billingData['email_status'] = '1';
            $billingData['whatsapp_status'] = '1';

            $billing = EcomBilling::on('mysql_electronic')->create($billingData);

            // 6. Update Wallet History
            $this->updateNotificationMsgWalletHistory($billing->id);

            DB::commit();

            Log::info('POS Plan renewed successfully', [
                'tenant_id'   => $request->tenant_id,
                'payment_id'  => $payment->id,
                'billing_id'  => $billing->id,
                'amount'      => $payableAmount,
                'total_days'  => $totalDays,
            ]);

            return redirect()->back()->with('success', 
                '✅ POS Plan renewed for ' . ($tenant->retailer_name ?? $tenant->name) . 
                ' | Plan: ' . $plan->plan_name .
                ' | Amount: ₹' . $payableAmount . 
                ' | Valid: ' . $startDate->format('d M Y') . ' to ' . $endDate->format('d M Y') .
                ' (' . $totalDays . ' days)'
            );

        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('POS Plan Renew failed: ' . $e->getMessage(), [
                'request' => $request->all(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);
            
            return redirect()->back()
                ->with('error', '❌ Failed: ' . $e->getMessage())
                ->withInput();
        }
    }*/

    public function renewPlanPos(Request $request)
    {
        try {

            // 1. Validation
            $request->validate([
                'tenant_id'    => 'required|integer',
                'plan_id'      => 'required|integer',
                'total_amount' => 'required|numeric|min:0',
                'start_date'   => 'required|date',
                'expiry_date'  => 'required|date|after:start_date',
                'payment_type' => 'required|in:bank,cash,card,emi,exchange,upi,online',
                'pay_to'       => 'required|string|max:255',
            ]);

            DB::beginTransaction();

            $tenantType = $request->tenant_type ?? 'electronic-pos';

            /*
            |--------------------------------------------------------------------------
            | 2. Tenant & Plan
            |--------------------------------------------------------------------------
            */

            if ($tenantType === 'quiz-pos') {

                // QUIZ
                $tenant = QuizTenant::on('mysql_quiz')
                    ->findOrFail($request->tenant_id);

                $plan = QuizPosPlan::on('mysql_quiz')
                    ->findOrFail($request->plan_id);

            } else {

                // EXISTING ELECTRONIC POS
                $tenant = EcomTenant::on('mysql_electronic')
                    ->findOrFail($request->tenant_id);

                $plan = PosPlan::on('mysql_electronic')
                    ->findOrFail($request->plan_id);
            }

            /*
            |--------------------------------------------------------------------------
            | 3. Amount & Days Calculation
            |--------------------------------------------------------------------------
            */

            $planAmount = $plan->price;
            $offerAmount = $plan->offer_price;
            $payableAmount = $request->total_amount;

            $startDate = Carbon::parse($request->start_date);
            $endDate = Carbon::parse($request->expiry_date);

            $totalDays = $startDate->diffInDays($endDate);

            /*
            |--------------------------------------------------------------------------
            | 4. Payment Entry
            |--------------------------------------------------------------------------
            */

            if ($tenantType === 'quiz-pos') {

                $payment = QuizPayment::on('mysql_quiz')->create([
                    'tenant_id'      => $request->tenant_id,
                    'user_id'        => $tenant->user_id ?? null,
                    'plan_id'        => $plan->id,
                    'contact'        => $tenant->phone ?? null,
                    'status'         => 'success',
                    'payment_type'   => $request->payment_type,
                    'payment_amount' => $payableAmount,
                ]);

            } else {

                // EXISTING ELECTRONIC PAYMENT
                $payment = EcomPayment::on('mysql_electronic')->create([
                    'tenant_id'      => $request->tenant_id,
                    'user_id'        => $tenant->user_id ?? null,
                    'plan_id'        => $plan->id,
                    'contact'        => $tenant->phone ?? $tenant->contact_number ?? null,
                    'status'         => 'success',
                    'payment_type'   => $request->payment_type,
                    'payment_amount' => $payableAmount,
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | 5. Billing Data
            |--------------------------------------------------------------------------
            */

            $free_notification = $request->free_notification ?? 'whatsapp';

            $billingData = [
                'tenant_id'         => $request->tenant_id,
                'payment_table_id'  => $payment->id,
                'contact'           => $tenant->phone ?? $tenant->contact_number ?? null,
                'plan_id'           => $plan->id,
                'plan_name'         => $plan->plan_name,
                'plan_duration'     => $totalDays,
                'plan_amount'       => $planAmount,
                'offer_amount'      => $offerAmount,
                'payable_amount'    => $payableAmount,
                'tax'               => 0,
                'plan_start_date'   => $startDate->toDateString(),
                'plan_end_date'     => $endDate->toDateString(),
                'payment_status'    => 'paid',
                'payment_method'    => $request->payment_type,
                'pay_to'            => $request->pay_to,
                'free_notification' => $free_notification,
                'plan_for'          => 'pos',
                'sms'               => $plan->sms ?? 0,
                'whatsapp'          => $plan->whatsapp ?? 0,
                'email'             => $plan->email ?? 0,
            ];

            /*
            |--------------------------------------------------------------------------
            | 6. Billing Entry
            |--------------------------------------------------------------------------
            */

            if ($tenantType === 'quiz-pos') {

                $billingData['sms_status'] = '1';
                $billingData['email_status'] = '1';
                $billingData['whatsapp_status'] = '1';

                $billing = QuizBilling::on('mysql_quiz')
                    ->create($billingData);

            } else {

                // EXISTING ELECTRONIC BILLING
                $billingData['validity_days'] = $plan->validity_days ?? 0;
                $billingData['extra_days'] = $plan->extra_days ?? 0;

                $billingData['sms_status'] = '1';
                $billingData['email_status'] = '1';
                $billingData['whatsapp_status'] = '1';

                $billing = EcomBilling::on('mysql_electronic')
                    ->create($billingData);
            }

            /*
            |--------------------------------------------------------------------------
            | 7. Update Wallet History
            |--------------------------------------------------------------------------
            */

            if ($tenantType !== 'quiz-pos') {
                $this->updateNotificationMsgWalletHistory($billing->id);
            }

            DB::commit();

            /*
            |--------------------------------------------------------------------------
            | 8. Success Log
            |--------------------------------------------------------------------------
            */

            Log::info('POS Plan renewed successfully', [
                'tenant_type' => $tenantType,
                'tenant_id'   => $request->tenant_id,
                'payment_id'  => $payment->id,
                'billing_id'  => $billing->id,
                'amount'      => $payableAmount,
                'total_days'  => $totalDays,
            ]);

            return redirect()->back()->with(
                'success',
                '✅ POS Plan renewed for ' .
                ($tenant->retailer_name ?? $tenant->name) .
                ' | Plan: ' . $plan->plan_name .
                ' | Amount: ₹' . $payableAmount .
                ' | Valid: ' . $startDate->format('d M Y') .
                ' to ' . $endDate->format('d M Y') .
                ' (' . $totalDays . ' days)'
            );

        } catch (\Exception $e) {

            DB::rollBack();

            Log::error('POS Plan Renew failed: ' . $e->getMessage(), [
                'request' => $request->all(),
                'file'    => $e->getFile(),
                'line'    => $e->getLine(),
            ]);

            return redirect()->back()
                ->with('error', '❌ Failed: ' . $e->getMessage())
                ->withInput();
        }
    }


}
