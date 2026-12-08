<?php
namespace App\Http\Controllers\Payment;
use App\Http\Controllers\Controller;


use App\Repositories\Payment\RazorpayRepositoryInterface;
use App\Models\Billing;
use App\Models\Plan;
use App\Models\Tenant;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Razorpay\Api\Api;

class RazorpayController extends Controller
{

   protected $razorpayRepository;

    public function __construct(RazorpayRepositoryInterface $razorpayRepository)
    {    
        $this->razorpayRepository = $razorpayRepository;
    }

      
    public function billingPlanPayments(Request $request)
    {
        $result = $this->razorpayRepository->billingPlanPayments($request);

         if ($result['plan'] == 'free') {
            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'plan' => $result['plan'],
                    'message' => 'Free plan activated successfully',
                    'redirect' => route('admin.billing.index')
                ]);
            }
            return redirect()->route('admin.billing.index')->with('success', 'Free plan activated successfully');
        }
        
        // ❌ error case
        if (!$result['success']) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $result['message']
                ], 400);
            }
            return back()->with('error', $result['message']);
        }

        $data = $result['data'];

        // ✅ AJAX
        if ($request->ajax()) {
            return response()->json($result);
        }

        // ✅ Redirect fallback
        return redirect()
            ->route('admin.billing.index')
            ->with('plan', $result['plan'])
            ->with('razorpay_ready', true)
            ->with('razorpay_billing_id', $data['billing_id'])
            ->with('razorpay_amount', $data['amount'])
            ->with('razorpay_key', $data['key'])
            ->with('razorpay_notes', $data['notes'])
            ->with('success', 'Please complete payment');
    }
    
    public function createOrder(Request $request)
    {
        $result = $this->razorpayRepository->createOrder($request->billing_id);

        if (!$result['success']) {
            return response()->json([
                'success' => false,
                'message' => $result['message']
            ], 500);
        }

        return response()->json([
            'success' => true,
            'order_id' => $result['order_id'],
            'amount' => $result['amount']
        ]);
    }

    public function verifyPayment(Request $request)
    {
        $request->validate([
            'razorpay_payment_id' => 'required',
            'razorpay_order_id' => 'required',
            'razorpay_signature' => 'required',
        ]);

        $result = $this->razorpayRepository->verifyPayment($request->only([
            'razorpay_payment_id',
            'razorpay_order_id',
            'razorpay_signature'
        ]));

        if (!$result['success']) {
            return back()->with('error', $result['message']);
        }

        // 🔥 Redirect handled HERE (not in repo)
        return redirect()->route('admin.payment.invoice', [
            'order_id' => $result['order_id'],
            'redirect_url' => 'website.view-join-us'
        ]);
    }

    public function success(Request $request)
    {
        $orderId = $request->get('order_id');

        $result = $this->razorpayRepository->getPaymentByOrderId($orderId);

        if (!$result['success']) {
            return redirect()->back()->with('error', $result['message']);
        }

        return view('payments.success', [
            'payment' => $result['payment']
        ]);
    }
   
    public function callback(Request $request)
    {
        return $this->verifyPayment($request);
    }

    public function invoice($order_id)
    {
        $result = $this->razorpayRepository->getPaymentByOrderId($order_id);

        if (!$result['success']) {
            return redirect()->back()->with('error', $result['message']);
        }

        return view('payments.invoice', [
            'payment' => $result['payment']
        ]);
    }

  
   
}