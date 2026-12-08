<?php

namespace App\Repositories\Payment;
use Illuminate\Http\Request;

interface RazorpayRepositoryInterface
{
  
    public function billingPlanPayments(Request $request);
    public function createOrder($billingId);
    public function verifyPayment(array $data);
    public function getPaymentByOrderId($orderId);
    
    
}
