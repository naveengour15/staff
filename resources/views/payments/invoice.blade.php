```blade
@extends('layouts.admin')

@section('content')

<div class="container" style="max-width:850px;margin:40px auto;">

    <div style="
        background:#fff;
        padding:40px;
        border-radius:10px;
        box-shadow:0 5px 20px rgba(0,0,0,.08);
    ">

        <div style="display:flex;justify-content:space-between;align-items:center;border-bottom:2px solid #eee;padding-bottom:20px;margin-bottom:25px;">

            <div>
                <h2 style="margin:0;">INVOICE</h2>
                <small>#{{ $payment->order_id }}</small>
            </div>

            <div style="text-align:right;">
                <h3 style="margin:0;">{{ config('app.name') }}</h3>
                <small>{{ date('d M Y') }}</small>
            </div>

        </div>

        <h4>Payment Details</h4>

        <table style="width:100%;border-collapse:collapse;margin-top:20px;">
            <tbody>

                <tr>
                    <td style="padding:12px;border:1px solid #ddd;"><strong>Order ID</strong></td>
                    <td style="padding:12px;border:1px solid #ddd;">{{ $payment->order_id }}</td>
                </tr>

                <tr>
                    <td style="padding:12px;border:1px solid #ddd;"><strong>Payment ID</strong></td>
                    <td style="padding:12px;border:1px solid #ddd;">{{ $payment->payment_id }}</td>
                </tr>

                <tr>
                    <td style="padding:12px;border:1px solid #ddd;"><strong>Amount</strong></td>
                    <td style="padding:12px;border:1px solid #ddd;">
                        ₹{{ number_format($payment->amount,2) }}
                    </td>
                </tr>

                <tr>
                    <td style="padding:12px;border:1px solid #ddd;"><strong>Status</strong></td>
                    <td style="padding:12px;border:1px solid #ddd;color:green;">
                        {{ ucfirst($payment->status) }}
                    </td>
                </tr>

                <tr>
                    <td style="padding:12px;border:1px solid #ddd;"><strong>Payment Date</strong></td>
                    <td style="padding:12px;border:1px solid #ddd;">
                        {{ \Carbon\Carbon::parse($payment->created_at)->format('d M Y h:i A') }}
                    </td>
                </tr>

            </tbody>
        </table>

        <div style="margin-top:35px;text-align:right;">
            <h3>Total Paid : ₹{{ number_format($payment->amount,2) }}</h3>
        </div>

        <hr>

        <p style="text-align:center;color:#666;">
            Thank you for your payment.
        </p>

        <div style="text-align:center;margin-top:30px;">

            <button onclick="window.print()"
                style="padding:10px 25px;background:#2563eb;color:#fff;border:none;border-radius:6px;cursor:pointer;">
                Print Invoice
            </button>

            <a href="{{ route('admin.dashboard') }}"
                style="padding:10px 25px;background:#16a34a;color:#fff;border-radius:6px;text-decoration:none;margin-left:10px;">
                Dashboard
            </a>

        </div>

    </div>

</div>

@endsection
```
