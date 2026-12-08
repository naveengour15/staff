@extends('layouts.admin')

@section('title', 'Attendance History')
@section('page-title', 'Attendance History')
@section('page-sub', $employee->full_name . ' - ' . \Carbon\Carbon::create()->month($month)->format('F') . ' ' . $year)

@section('content')
<div class="page-hdr">
  <div class="page-hdr-left">
    <h1>Attendance History</h1>
    <p>{{ $employee->full_name }} ({{ $employee->employee_code }})</p>
  </div>
  <a href="{{ route('staff.dashboard') }}" class="btn btn-outline">← Back to Dashboard</a>
</div>

{{-- Month Selector --}}
<div class="card" style="margin-bottom:20px;">
  <div class="card-body" style="padding:15px;">
    <form method="GET" style="display:flex;gap:10px;align-items:center;">
      <select name="month" class="btn btn-outline" style="height:36px;">
        @for($m = 1; $m <= 12; $m++)
          <option value="{{ $m }}" {{ $m == $month ? 'selected' : '' }}>
            {{ \Carbon\Carbon::create()->month($m)->format('F') }}
          </option>
        @endfor
      </select>
      <select name="year" class="btn btn-outline" style="height:36px;">
        @for($y = date('Y'); $y >= date('Y') - 2; $y--)
          <option value="{{ $y }}" {{ $y == $year ? 'selected' : '' }}>{{ $y }}</option>
        @endfor
      </select>
      <button type="submit" class="btn btn-primary">View</button>
    </form>
  </div>
</div>

{{-- Attendance Table --}}
<div class="card">
  <div class="card-hdr">
    <span class="card-hdr-title">Attendance Records - {{ \Carbon\Carbon::create()->month($month)->format('F') }} {{ $year }}</span>
  </div>
  <div class="card-body">
    <div class="tbl-wrap">
      <table>
        <thead>
          <tr>
            <th>Date</th>
            <th>Day</th>
            <th>Clock In</th>
            <th>Clock Out</th>
            <th>Break Start</th>
            <th>Break End</th>
            <th>Break Time</th>
            <th>Working Hours</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          @forelse($attendance as $record)
          <tr>
            <td>{{ $record->date->format('d M Y') }}</td>
            <td>{{ $record->date->format('l') }}</td>
            <td>{{ $record->day_in?->format('h:i A') ?? '—' }}</td>
            <td>{{ $record->day_out?->format('h:i A') ?? '—' }}</td>
            <td>{{ $record->break_start?->format('h:i A') ?? '—' }}</td>
            <td>{{ $record->break_end?->format('h:i A') ?? '—' }}</td>
            <td>{{ $record->break_time_formatted ?? '—' }}</td>
            <td>{{ $record->total_hours_formatted ?? '—' }}</td>
            <td>
              @if($record->status === 'present')
                <span class="badge badge-green">Present</span>
              @elseif($record->status === 'absent')
                <span class="badge badge-red">Absent</span>
              @elseif($record->status === 'leave')
                <span class="badge badge-orange">On Leave</span>
              @elseif($record->status === 'half_day')
                <span class="badge badge-blue">Half Day</span>
              @else
                <span class="badge badge-yellow">{{ ucfirst($record->status) }}</span>
              @endif
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="9" style="text-align:center;padding:30px;color:var(--muted);">
              No attendance records found for this month.
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div style="margin-top:18px;">
      {{ $attendance->links() }}
    </div>
  </div>
</div>

{{-- Salary History --}}
@if($salaryHistory->count() > 0)
<div class="card" style="margin-top:20px;">
  <div class="card-hdr">
    <span class="card-hdr-title">💰 Salary History</span>
  </div>
  <div class="card-body">
    <div class="tbl-wrap">
      <table>
        <thead>
          <tr>
            <th>Month</th>
            <th>Year</th>
            <th>Gross Salary</th>
            <th>Working Days</th>
            <th>Days Present</th>
            <th>TA Approved</th>
            <th>Deductions</th>
            <th>Net Salary</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          @foreach($salaryHistory as $payroll)
          <tr>
            <td>{{ \Carbon\Carbon::create()->month($payroll->month)->format('F') }}</td>
            <td>{{ $payroll->year }}</td>
            <td>₹{{ number_format($payroll->gross_salary, 2) }}</td>
            <td>{{ $payroll->working_days }}</td>
            <td>{{ $payroll->days_present }}</td>
            <td>₹{{ number_format($payroll->ta_approved ?? 0, 2) }}</td>
            <td>₹{{ number_format($payroll->deductions ?? 0, 2) }}</td>
            <td><strong>₹{{ number_format($payroll->net_salary, 2) }}</strong></td>
            <td>
              @if($payroll->status === 'processed')
                <span class="badge badge-green">Processed</span>
              @elseif($payroll->status === 'on_hold')
                <span class="badge badge-orange">On Hold</span>
              @else
                <span class="badge badge-yellow">Pending</span>
              @endif
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>
@endif

@endsection
