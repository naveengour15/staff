<?php

namespace App\Repositories\Payment;

use App\Models\Billing;
use App\Models\Plan;
use App\Models\Tenant;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Razorpay\Api\Api;

use App\Repositories\Payment\RazorpayRepositoryInterface;


class RazorpayRepository implements RazorpayRepositoryInterface
{
    public function billingPlanPayments(Request $request)
    {
        $planId = $request->plan_id;
        $duration = $request->duration;
        $free_notification = $request->notification;
        

        $plan = Plan::findOrFail($planId);


        // 💰 Price Calculation
        $offerPrice = match ($duration) {
            'yearly', 'annually' => $plan->annually_plan_price,
            'quarterly' => $plan->quarterly_offer_price,
            default => $plan->monthly_offer_price > 0 
                ? $plan->monthly_offer_price 
                : $plan->monthly_plan_price,
        };

        $originalPrice = match ($duration) {
            'yearly', 'annually' => $plan->annually_price ?? $plan->annually_plan_price,
            'quarterly' => $plan->quarterly_price ?? $plan->quarterly_offer_price,
            default => $plan->monthly_price ?? $plan->monthly_plan_price,
        };

        $payableAmount = $offerPrice;
        $payment_status= 'pending';
        if($payableAmount<=0){
         $payment_status = 'paid';
        }

        // 📅 Duration
        $durationDaysMap = [
            'monthly' => 30,
            'quarterly' => 90,
            'yearly' => 365,
            'annually' => 365,
        ];

        $tenant = Auth::user()->tenant;

        $planStartDate = now();
        $planEndDate = now()->addDays($durationDaysMap[$duration] ?? 30);

        // Extend existing plan
        $existingBilling = Billing::where('tenant_id', $tenant->id)
            ->where('plan_end_date', '>', now())
            ->latest('plan_end_date')
            ->first();

        if ($existingBilling) {
            $planStartDate = $existingBilling->plan_end_date->addDay();
            $planEndDate = $planStartDate->copy()->addDays($durationDaysMap[$duration] ?? 30);
        }

        // 🗄️ Create Billing
        $billing = Billing::create([
            'tenant_id' => $tenant->id,
            'contact' => $tenant->phone,
            'plan_id' => $planId,
            'plan_name' => $plan->plan_name,
            'plan_for' => $plan->plan_for,
            'plan_duration' => $duration,
            'plan_amount' => $originalPrice,
            'offer_amount' => $offerPrice,
            'payable_amount' => $payableAmount,
            'plan_start_date' => $planStartDate,
            'plan_end_date' => $planEndDate,
            'payment_method' => 'online',
            'payment_status' => $payment_status,
            'free_notification' => $free_notification,
            'pay_to' => 'Super',
            'tax' => 0,
            'sms' => 0,
        ]);
        
        $billingData = [];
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
        if (!empty($billingData)) {
            $billing->update($billingData);
        }    

        // 💳 Razorpay Order
        try {
            $api = new \Razorpay\Api\Api(
                env('RAZORPAY_KEY'),
                env('RAZORPAY_SECRET')
            );

            $order = $api->order->create([
                'receipt' => 'billing_'.$billing->id.'_'.time(),
                'amount' => (int) ($payableAmount * 100),
                'currency' => 'INR',
                'notes' => [
                    'billing_id' => $billing->id,
                    'tenant_id' => $tenant->id,
                    'plan_id' => $planId,
                ]
            ]);

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage(),
                'plan' => 'free',
            ];
        }

        // 📦 Final data (RETURN ONLY ARRAY)
        return [
            'success' => true,
            'plan' => 'paid',
            'data' => [
                'billing_id' => $billing->id,
                'plan_name' => $billing->plan_name,
                'duration' => $duration,
                'plan_for' => $billing->plan_for,
                'amount' => $payableAmount,
                'amount_paise' => (int) ($payableAmount * 100),
                'order_id' => $order['id'],
                'key' => env('RAZORPAY_KEY'),
                'contact' => $tenant->phone,
                'notes' => [
                    'billing_id' => $billing->id,
                    'tenant_id' => $tenant->id,
                    'plan_id' => $planId,
                    'plan_name' => $billing->plan_name,
                    'duration' => $duration,
                ]
            ]
        ];
    }


    public function createOrder($billingId)
    {
        try {
            $billing = Billing::findOrFail($billingId);

            $amountInPaise = (int) ($billing->payable_amount * 100);

            $api = new \Razorpay\Api\Api(
                env('RAZORPAY_KEY'),
                env('RAZORPAY_SECRET')
            );

            $order = $api->order->create([
                'receipt' => 'billing_'.$billing->id.'_'.time(),
                'amount' => $amountInPaise,
                'currency' => 'INR',
                'notes' => [
                    'billing_id' => $billing->id,
                    'tenant_id' => $billing->tenant_id,
                    'plan_id' => $billing->plan_id,
                    'plan_name' => $billing->plan_name,
                    'plan_for' => $billing->plan_for,
                    'plan_duration' => $billing->plan_duration,
                    'contact' => $billing->contact,
                    'email' => auth()->user()?->email,
                    'from_page' => 'website',
                    'free_notification' => $billing->free_notification,
                    'addon_services_amount' => $billing->addon_service_amount ?? 0,
                    'plan_price' => $billing->plan_amount,
                    'offer_price' => $billing->offer_amount,
                    'payable_price' => $billing->payable_amount,
                    'tax' => $billing->tax ?? 0,
                ]
            ]);

            return [
                'success' => true,
                'order_id' => $order['id'],
                'amount' => $order['amount']
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    public function verifyPayment(array $data)
    {
        DB::beginTransaction();

        try {
            $api = new \Razorpay\Api\Api(
                env('RAZORPAY_KEY'),
                env('RAZORPAY_SECRET')
            );

            $api->utility->verifyPaymentSignature([
                'razorpay_order_id' => $data['razorpay_order_id'],
                'razorpay_payment_id' => $data['razorpay_payment_id'],
                'razorpay_signature' => $data['razorpay_signature'],
            ]);

            $paymentDetails = $api->payment->fetch($data['razorpay_payment_id']);

            $billingId = $paymentDetails->notes['billing_id'] ?? null;
            $billing = Billing::findOrFail($billingId);

            // Prevent duplicate
            if (Payment::where('payment_id', $data['razorpay_payment_id'])->exists()) {
                return [
                    'success' => true,
                    'order_id' => $data['razorpay_order_id'],
                    'message' => 'Already processed'
                ];
            }

            $payment = Payment::create([
                'tenant_id' => $billing->tenant_id,
                'plan_id' => $billing->plan_id,
                'order_id' => $data['razorpay_order_id'],
                'payment_id' => $data['razorpay_payment_id'],
                'signature' => $data['razorpay_signature'],
                'contact' => $billing->contact,
                'payment_amount' => $billing->payable_amount,
                'status' => 'success',
            ]);

            $billing->update([
                'payment_table_id' => $payment->id,
                'payment_status' => 'paid',
                'payment_method' => 'online',
            ]);

            DB::commit();

            return [
                'success' => true,
                'order_id' => $payment->order_id,
                'message' => 'Payment verified'
            ];

        } catch (\Exception $e) {
            DB::rollBack();

            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    public function getPaymentByOrderId($orderId)
    {
        $payment = Payment::where('order_id', $orderId)->first();

        if (!$payment) {
            return [
                'success' => false,
                'message' => 'Payment record not found'
            ];
        }

        return [
            'success' => true,
            'payment' => $payment
        ];
    }

    
   
   

    
}
