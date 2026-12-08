@extends('layouts.admin')

@section('title', 'Payroll Slip')
@section('page-title', 'Payroll Slip')
@section('page-sub', 'Detailed salary breakdown')

@section('content')
<div class="page-hdr">
  <div class="page-hdr-left">
    <h1>Payroll Slip</h1>
    <p>Salary breakdown for {{ $payroll->employee->full_name }}</p>
  </div>
  <a href="{{ route('admin.payroll.index') }}" class="btn btn-outline">← Back to Payroll</a>
</div>

<div class="card" style="max-width:800px;margin:0 auto;">
  <div class="card-hdr">
    <span class="card-hdr-title">Pay Slip - {{ date('F Y', mktime(0, 0, 0, $payroll->month, 1, $payroll->year)) }}</span>
    <span class="badge {{ $payroll->status === 'processed' ? 'badge-green' : 'badge-yellow' }}">
      {{ ucfirst($payroll->status) }}
    </span>
  </div>
  <div class="card-body">
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:24px;">
      <div>
        <div style="font-size:11px;font-weight:700;text-transform:uppercase;color:var(--muted);margin-bottom:6px;">Employee Details</div>
        <div style="font-size:13px;line-height:1.8;">
          <div><strong>Name:</strong> {{ $payroll->employee->full_name }}</div>
          <div><strong>Employee Code:</strong> {{ $payroll->employee->employee_code }}</div>
          <div><strong>Department:</strong> {{ $payroll->employee->department ?? 'N/A' }}</div>
          <div><strong>Position:</strong> {{ $payroll->employee->position ?? 'N/A' }}</div>
        </div>
      </div>
      <div>
        <div style="font-size:11px;font-weight:700;text-transform:uppercase;color:var(--muted);margin-bottom:6px;">Payroll Details</div>
        <div style="font-size:13px;line-height:1.8;">
          <div><strong>Pay Period:</strong> {{ date('F Y', mktime(0, 0, 0, $payroll->month, 1, $payroll->year)) }}</div>
          <div><strong>Status:</strong> <span class="badge {{ $payroll->status === 'processed' ? 'badge-green' : 'badge-yellow' }}">{{ ucfirst($payroll->status) }}</span></div>
          <div><strong>Processed On:</strong> {{ $payroll->processed_at?->format('d M Y, h:i A') ?? 'N/A' }}</div>
          <div><strong>Processed By:</strong> {{ $payroll->processor?->name ?? 'N/A' }}</div>
        </div>
      </div>
    </div>

    {{-- Attendance Summary --}}
    <div style="background:var(--g1);padding:16px;border-radius:8px;margin-bottom:20px;">
      <div style="font-size:14px;font-weight:700;margin-bottom:12px;">📅 Attendance Summary</div>
      <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(150px, 1fr));gap:12px;">
        <div style="background:white;padding:12px;border-radius:6px;text-align:center;">
          <div style="font-size:11px;color:var(--muted);text-transform:uppercase;">Total Working Days</div>
          <div style="font-size:24px;font-weight:700;color:var(--text);margin-top:4px;">{{ $payroll->working_days }}</div>
        </div>
        <div style="background:var(--greenl);padding:12px;border-radius:6px;text-align:center;">
          <div style="font-size:11px;color:var(--muted);text-transform:uppercase;">Full Days Worked</div>
          <div style="font-size:24px;font-weight:700;color:var(--green);margin-top:4px;">{{ $payroll->days_present ?? 0 }}</div>
        </div>
        <div style="background:var(--yl);padding:12px;border-radius:6px;text-align:center;">
          <div style="font-size:11px;color:var(--muted);text-transform:uppercase;">Half Days</div>
          <div style="font-size:24px;font-weight:700;color:var(--yd);margin-top:4px;">{{ $payroll->half_days ?? 0 }}</div>
        </div>
        <div style="background:var(--bluel);padding:12px;border-radius:6px;text-align:center;">
          <div style="font-size:11px;color:var(--muted);text-transform:uppercase;">Leave Days</div>
          <div style="font-size:24px;font-weight:700;color:var(--blue);margin-top:4px;">{{ $payroll->leave_days ?? 0 }}</div>
        </div>
        <div style="background:var(--greenl);padding:12px;border-radius:6px;text-align:center;">
          <div style="font-size:11px;color:var(--muted);text-transform:uppercase;">Total Earned Days</div>
          <div style="font-size:24px;font-weight:700;color:var(--green);margin-top:4px;">{{ $payroll->total_earned_days ?? $payroll->days_present }}</div>
        </div>
        <div style="background:white;padding:12px;border-radius:6px;text-align:center;">
          <div style="font-size:11px;color:var(--muted);text-transform:uppercase;">Daily Rate</div>
          <div style="font-size:24px;font-weight:700;color:var(--text);margin-top:4px;">₹{{ number_format($payroll->daily_salary ?? ($payroll->gross_salary / $payroll->working_days), 2) }}</div>
        </div>
      </div>
    </div>

    <table style="margin-bottom:24px;">
      <thead>
        <tr>
          <th>Description</th>
          <th style="text-align:right;">Amount</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>Monthly Gross Salary</td>
          <td style="text-align:right;font-weight:600;">₹{{ number_format($payroll->gross_salary, 2) }}</td>
        </tr>
        <tr>
          <td>Daily Salary Rate</td>
          <td style="text-align:right;font-weight:600;">₹{{ number_format($payroll->daily_salary ?? ($payroll->gross_salary / $payroll->working_days), 2) }}</td>
        </tr>
        <tr>
          <td>Earned Days ({{ $payroll->days_present ?? 0 }} Full + {{ $payroll->half_days ?? 0 }} Half + {{ $payroll->leave_days ?? 0 }} Leave)</td>
          <td style="text-align:right;font-weight:600;">{{ $payroll->total_earned_days ?? $payroll->days_present }} days</td>
        </tr>
        <tr style="background:var(--greenl);">
          <td style="font-weight:700;">Prorated Salary</td>
          <td style="text-align:right;font-weight:700;">₹{{ number_format($payroll->prorated_salary, 2) }}</td>
        </tr>
        @if($payroll->ta_approved > 0)
        <tr>
          <td>Travel Allowance (Approved)</td>
          <td style="text-align:right;font-weight:600;color:var(--blue);">+ ₹{{ number_format($payroll->ta_approved, 2) }}</td>
        </tr>
        @endif
        @if($payroll->incentive > 0)
        <tr>
          <td>Incentives</td>
          <td style="text-align:right;font-weight:600;color:var(--green);">+ ₹{{ number_format($payroll->incentive, 2) }}</td>
        </tr>
        @endif
        @if($payroll->deductions > 0)
        <tr>
          <td>Deductions</td>
          <td style="text-align:right;font-weight:600;color:var(--red);">- ₹{{ number_format($payroll->deductions, 2) }}</td>
        </tr>
        @endif
        <tr style="background:var(--g1);">
          <td style="font-weight:700;font-size:16px;">Net Salary</td>
          <td style="text-align:right;font-weight:800;font-size:18px;color:var(--green);">₹{{ number_format($payroll->net_salary, 2) }}</td>
        </tr>
      </tbody>
    </table>

    <div style="text-align:center;margin-top:24px;">
      <button class="btn btn-primary" onclick="window.print()">🖨️ Print Slip</button>
    </div>
  </div>
</div>
@endsection
