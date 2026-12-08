@extends('layouts.admin')

@section('title', 'PJP Management')
@section('page-title', 'Project/Plan (PJP)')
@section('page-sub', 'Add, view and edit PJP months and details')

@section('content')
<style>
  .pjp-table { //min-width: 900px; }
  @media (max-width: 991px) {
    .pjp-table thead { display: none; }
    .pjp-table, .pjp-table tbody, .pjp-table tr, .pjp-table td { display: block; width: 100%; }
    .pjp-table tr { background:#fff; border-radius:10px; padding:12px; margin-bottom:15px; box-shadow:0 2px 8px rgba(0,0,0,0.05); }
    .pjp-table td { display:flex; justify-content:space-between; align-items:center; padding:6px 0; font-size:13px; border-bottom:1px solid #eee; }
    .pjp-table td:last-child { border-bottom:none; }
    .pjp-table td::before { content:attr(data-label); font-weight:600; color:#666; min-width:90px; }
  }
</style>

<div class="page-hdr">
  <div class="page-hdr-left">
    <h1>PJP Months</h1>
    <p>Manage monthly PJP entries and their day‑wise details.</p>
  </div>
  <a href="{{ route('staff.pjp_staff.create') }}" class="btn btn-primary">Manage PJP</a>
</div> 

<div class="card">
  <div class="card-hdr">
    <span class="card-hdr-title">PJP Months ({{ $months->total() }})</span>
  </div>
  <div class="card-body">
    <div class="tbl-wrap">
      <table class="pjp-table">
        <thead>
          <tr>
            <th>Month</th>
            <th>Status</th>
           <th>Reject Reason</th>
            <th>Created At</th>
            <th>Details</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($months as $month)
          <tr>
            <td data-label="Month">{{ $month->created_at->format('F Y') }}</td>
            <td data-label="Status">
              @php
                $statusClass = [
                  'pending' => 'badge-yellow',
                  'approve' => 'badge-green',
                  'reject'  => 'badge-red',
                ][$month->status] ?? 'badge-grey';
              @endphp
              <span class="badge {{ $statusClass }}">{{ ucfirst($month->status) }} </span>
            </td>
            <td data-label="Reject Reason">
                @if($month->status === 'reject' && $month->reject_reason)
                    <span style="color:#b00020; font-size:13px;">
                        {{ $month->reject_reason }}
                    </span>
                @else
                    <span style="color:#999;">-</span>
                @endif
            </td>
            
            <td data-label="Created">{{ $month->created_at->format('d M Y') }}</td>
            <td data-label="Details">
              <button onclick="document.getElementById('pjpModal{{ $month->id }}').style.display='flex'" class="btn btn-outline btn-xs" type="button">View Details</button>
            </td>
            <td data-label="Actions">
              <a href="{{ route('staff.pjp_staff.create', ['month' => $month->month]) }}" class="btn btn-outline btn-xs">Manage</a>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="5" style="text-align:center; padding:30px; color:var(--muted);">No PJP months found. Click "Add New PJP" to create one.</td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
    @if($months->hasPages())
    <div style="margin-top:18px;">
      {{ $months->links() }}
    </div>
    @endif
  </div>
</div>

@foreach($months as $month)
<div class="modal-overlay" id="pjpModal{{ $month->id }}" style="display:none;">
  <div class="modal" style="max-width:500px;border-radius:10px;overflow:hidden;">
    <!-- HEADER -->
    <div style="background:#f1f3f4;padding:12px 16px;border-bottom:1px solid #ddd;display:flex;justify-content:space-between;align-items:center;">
      <div style="font-weight:600;font-size:16px;">PJP Details - {{ $month->created_at->format('F Y') }}</div>
      <span onclick="document.getElementById('pjpModal{{ $month->id }}').style.display='none'" style="cursor:pointer;font-size:18px;">✖</span>
    </div>
    
    <!-- BODY -->
    <div style="padding:16px; max-height:60vh; overflow-y:auto; background:#fff;">
      @if($month->details->count() > 0)
        @foreach($month->details as $detail)
        @php
            $isWeekOff = strtolower(trim($detail->location)) === 'week off';
        @endphp
        <div style="padding:10px; border-bottom:1px solid #eee; display:flex; gap:15px; align-items:flex-start; {{ $isWeekOff ? 'background-color: #f8f2cd;' : '' }}">
            <div style="min-width:70px; font-weight:600; color:#333; font-size:14px; padding-top:2px;">
                {{ $detail->date->format('d M') }}
            </div>
            <div style="flex:1; font-size:13px; color:#555;">
                <div style="font-weight:600; color:#222; margin-bottom:4px; font-size:14px;">{{ $detail->location }}</div>
                @if($detail->remark)
                <div style="color:#777; font-size:13px; line-height:1.4;">{{ $detail->remark }}</div>
                @endif
            </div>
        </div>
        @endforeach
      @else
      <div style="text-align:center; color:var(--muted); padding:30px 0;">No details found for this month.</div>
      @endif
    </div>
    
    <!-- FOOTER -->
    <div style="padding:10px 16px;background:#fafafa;border-top:1px solid #eee;text-align:right;">
      <button onclick="document.getElementById('pjpModal{{ $month->id }}').style.display='none'" class="btn btn-outline" type="button">Close</button>
    </div>
  </div>
</div>
@endforeach

@endsection