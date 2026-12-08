<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Billing;
use App\Models\Plan;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class BillingController extends Controller
{
     public function index(Request $request)
    {
        
        $tenant = getTenantId();
        $today = Carbon::today();

        // Get active billing for the tenant (if any)
       
            $activeBilling = Billing::where('tenant_id',$tenant)
            ->whereDate('plan_start_date', '<=', $today)
            ->whereDate('plan_end_date', '>=', $today)
            ->where('payment_status','paid')
            ->latest()
            ->first();


         $activePlanId = $activeBilling ? $activeBilling->plan_id : null;
         $plans = Plan::orderBy('id', 'asc')->get();
         // $query = Billing::where('tenant_id',  $tenant) ->orderBy('id', 'desc');
            $query = Billing::where('tenant_id',  $tenant);
            if ($request->filled('search')) {

                $search = $request->search;

                $query->where(function ($q) use ($search) {
                    $q->where('plan_name', 'like', "%{$search}%")
                        ->orWhere('plan_duration', 'like', "%{$search}%")
                        ->orWhere('plan_for', 'like', "%{$search}%");
                });
            }
            $query->orderBy('id', 'desc');

      
            $perPage = $request->get('per_page', 10);
            $billings = $query->paginate($perPage)->withQueryString();
        
        return view('admin.billing.index', compact('billings','plans', 'tenant', 'activePlanId', 'activeBilling'));
 
    }

     public function getPlan(Request $request)
    {
        $planDuration = $request->plan_duaration; // e.g. monthly, yearly

        // $plans = Plan::where('plan_for', 'website')
        //     ->orderBy('id', 'asc')
        //     ->get();


         $plans = Plan::orderBy('id', 'asc')
            ->get();


        $starter = $growPro = $growPremium = 0;

        foreach ($plans as $plan) {
            $priceColumn = $planDuration . '_offer_price';

            if (!isset($plan->$priceColumn)) {
                continue;
            }

            if ($plan->plan_name === 'GROWTH STARTER') {
                $starter = (int) $plan->$priceColumn;
            }

            if ($plan->plan_name === 'GROWTH PRO') {
                $growPro = (int) $plan->$priceColumn;
            }

            if ($plan->plan_name === 'GROWTH PREMIUM') {
                $growPremium = (int) $plan->$priceColumn;
            }
        }

        return response()->json([
            'success' => true,
            'status' => true,
            'starter' => $starter,
            'growPro' => $growPro,
            'growPremium' => $growPremium,
        ]);
    }

    public function downloadBilling($id)
    {
        $billing = Billing::with([
            'tenant.users:id,name,email,mobile'
        ])->findOrFail($id);

        $data = [
            'date'                 => $billing->created_at->format('d M Y'),
            'client_name'          => $billing->tenant->users?->name ?? '',
            'client_address'       => $billing->tenant->address ?? '',
            'client_city'       => $billing->tenant->city ?? '',
            'client_state'       => $billing->tenant->state ?? '',
            'client_pincode'       => $billing->tenant->pincode ?? '',
            'client_phone'       => $billing->tenant->phone ?? '',
            'client_email'       => $billing->tenant->email ?? '',
            'plan_name'            => $billing->plan_name,
            'plan_duration'        => $billing->plan_duration,
            'plan_for'             => $billing->plan_for,
            'plan_amount'          => $billing->plan_amount,
            'offer_amount'         => $billing->offer_amount,
            'addon_service_amount' => $billing->addon_service_amount,
            'payable_amount'       => $billing->payable_amount,
            'plan_start_date'      => $billing->plan_start_date
                                        ? $billing->plan_start_date->format('d M Y')
                                        : '',
            'plan_end_date'        => $billing->plan_end_date
                                        ? $billing->plan_end_date->format('d M Y')
                                        : '',
            'payment_status'       => $billing->payment_status,
            
            // deepak 27/26

            'invoice_id'           => 'INV-' . date('Y') . '-' . str_pad($billing->id, 4, '0', STR_PAD_LEFT),
        ];

        ob_start();
        extract($data);
        include public_path('htmltemplate/plan_billing.php');
        $html = ob_get_clean();

     $pdf = Pdf::loadHTML($html)->setPaper('A4', 'portrait');

        return $pdf->download('plan_invoice.pdf');
    }

   

    /*************************** END ***************************/ 
}