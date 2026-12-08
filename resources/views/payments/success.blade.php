@extends('layouts.admin')

@section('content')

<div class="container" style="max-width:700px; margin:50px auto;">

    <div style="
        background:#fff;
        border-radius:12px;
        padding:30px;
        box-shadow:0 5px 20px rgba(0,0,0,0.08);
        text-align:center;
    ">

        <!-- ✅ Success Icon -->
        <div style="font-size:60px; color:#22c55e;">
            ✔
        </div>

        <h2 style="margin-top:10px;">Payment Successful 🎉</h2>
        <p style="color:#6b7280;">Your payment has been completed successfully.</p>

        <hr style="margin:25px 0;">

        <!-- ✅ Payment Details -->
        <div style="text-align:left;">

            <p><strong>Order ID:</strong> {{ $payment->order_id }}</p>
            <p><strong>Payment ID:</strong> {{ $payment->payment_id }}</p>
            <p><strong>Amount Paid:</strong> ₹{{ number_format($payment->amount) }}</p>
            <p><strong>Status:</strong> 
                <span style="color:#22c55e; font-weight:600;">
                    {{ ucfirst($payment->status) }}
                </span>
            </p>

            @if(isset($payment->created_at))
                <p><strong>Date:</strong> 
                    {{ \Carbon\Carbon::parse($payment->created_at)->format('d M Y, h:i A') }}
                </p>
            @endif

        </div>

        <hr style="margin:25px 0;">

        <!-- ✅ Actions -->
        <div style="display:flex; gap:10px; justify-content:center; flex-wrap:wrap;">

            <a href="{{ route('admin.dashboard') }}" 
               style="
                padding:10px 20px;
                background:#111827;
                color:#fff;
                border-radius:6px;
                text-decoration:none;
               ">
               Go to Dashboard
            </a>

            {{-- <a href="{{ route('admin.payment.invoice', $payment->order_id) }}"  --}}
            <a href="" 
               style="
                padding:10px 20px;
                background:#f97316;
                color:#fff;
                border-radius:6px;
                text-decoration:none;
               ">
               Download Invoice
            </a>

        </div>

    </div>
</div>

@endsection