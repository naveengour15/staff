@extends('layouts.admin')

@section('title', 'Review & Edit PJP Month')
@section('page-title', 'Review PJP')
@section('page-sub', 'Review and update PJP month details')

@section('content')
<style>
  .details-table { //min-width: 800px; }
  .weekoff { background:#f9f9f9; color:#999; }
  @media (max-width: 991px) {
    .details-table thead { display: none; }
    .details-table, .details-table tbody, .details-table tr, .details-table td { display: block; width: 100%; }
    .details-table tr { background:#fff; border-radius:10px; padding:12px; margin-bottom:15px; box-shadow:0 2px 8px rgba(0,0,0,0.05); }
    .details-table td { display:flex; justify-content:space-between; align-items:center; padding:6px 0; font-size:13px; border-bottom:1px solid #eee; }
    .details-table td:last-child { border-bottom:none; }
    .details-table td::before { content:attr(data-label); font-weight:600; color:#666; min-width:90px; }
  }
</style>

<div class="page-hdr">
  <div class="page-hdr-left">
    <h1>Review & Edit PJP Month</h1>
    <p>Modify details, approve or reject this PJP.</p>
  </div>
</div>

<div class="card">
  <div class="card-body">
    <form method="POST" action="{{ route('staff.pjp_staff.update', $month->id) }}">
      @csrf
      @method('PUT')

      <div class="form-grid" style="grid-template-columns: repeat(2, 1fr); gap: 15px; margin-bottom:20px;">
        <div class="field">
          <label class="lbl" for="status">Status</label>
          <select name="status" id="status" class="form-control" onchange="toggleRejectReason()">
            <option value="pending" {{ $month->status == 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="approve" {{ $month->status == 'approve' ? 'selected' : '' }}>Approve</option>
            <option value="reject" {{ $month->status == 'reject' ? 'selected' : '' }}>Reject</option>
          </select>
        </div>
        <div class="field" id="reject_reason_field" style="display: {{ $month->status == 'reject' ? 'block' : 'none' }};">
          <label class="lbl" for="reject_reason">Reject Reason</label>
          <input type="text" name="reject_reason" id="reject_reason" class="form-control" value="{{ $month->reject_reason }}">
        </div>
      </div>

      <h3>Details for {{ $month->created_at->format('F Y') }}</h3>
      <div class="tbl-wrap" style="overflow-x:auto;">
        <table class="details-table">
          <thead>
            <tr>
              <th>Date</th>
              <th>Location</th>
              <th>Remark</th>
            </tr>
          </thead>
          <tbody>
            @foreach($month->details as $i => $detail)
            @php
              $isSunday = $detail->date->isSunday();
            @endphp
            <tr class="{{ $isSunday ? 'weekoff' : '' }}">
              <input type="hidden" name="details[{{ $i }}][id]" value="{{ $detail->id }}">
              <td data-label="Date">
                <input type="date" name="details[{{ $i }}][date]" class="form-control" value="{{ $detail->date->format('Y-m-d') }}" readonly>
              </td>
              <td data-label="Location">
                <input type="text" name="details[{{ $i }}][location]" class="form-control" value="{{ $detail->location }}" {{ $isSunday ? 'readonly' : 'required' }} placeholder="{{ $isSunday ? 'Week Off' : '' }}">
              </td>
              <td data-label="Remark">
                <input type="text" name="details[{{ $i }}][remark]" class="form-control" value="{{ $detail->remark }}" {{ $isSunday ? 'readonly' : '' }}>
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      <div style="margin-top:30px;">
        <button type="submit" class="btn btn-success">Update PJP Month</button>
        <a href="{{ route('staff.pjp.index') }}" class="btn btn-outline">Cancel</a>
      </div>
    </form>
  </div>
</div>

@push('scripts')
<script>
function toggleRejectReason() {
  const status = document.getElementById('status').value;
  const reasonField = document.getElementById('reject_reason_field');
  if (status === 'reject') {
    reasonField.style.display = 'block';
  } else {
    reasonField.style.display = 'none';
    document.getElementById('reject_reason').value = '';
  }
}
</script>
@endpush
@endsection
