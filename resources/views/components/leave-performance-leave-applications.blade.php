@php
  $loginEmployee = \App\Models\Employee::where('phone', auth()->user()->mobile)->first();
  $loginEmployeeId = $loginEmployee ? $loginEmployee->id : null;
@endphp

<div>
  <link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}">
    

<style>
  .leave-filter-form{
    display: flex;
    align-items: end;
    gap: 10px;
  }

  .leave-filter-info{
    width: 100%;
    display:grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 10px;
  }

   .leave-filter-btn{
    display: flex;
    gap: 10px;
  }

  .select2-selection__rendered{
    background: var(--g1);
    border-radius: 7px;
  }

    .select2-container .select2-selection--single {
    height: 38px !important;
     border: 1.5px solid var(--border) !important;
}

  .select2-container--default .select2-selection--single .select2-selection__placeholder {
    display: flex;
    justify-content: start;
    align-items: center;
    padding: 4px;
}

.select2-container--default .select2-selection--single .select2-selection__arrow {
    top: 6px !important;
}

@media (max-width:991px){
    .card-02{
      background: transparent !important;
      box-shadow: none !important;
    }

    .card-02 .card-body{
      padding: 0;
    }

    .card-02 .card-hdr{
      padding: 14px 0px;
      border-bottom: none;
    }
    .leave-filter-form {
      flex-wrap: wrap;
    }
    .leave-filter-info {
      grid-template-columns: repeat(2, 1fr);
    }

    /* Card layout — only for leave-request tables, not balance table */
    .leave-request-table table,
    .leave-request-table thead,
    .leave-request-table tbody,
    .leave-request-table th,
    .leave-request-table td,
    .leave-request-table tr{
      display:block;
      width:100%;
    }

    .leave-request-table thead{
      display:none;
    }

    .leave-request-table tbody{
      display:flex;
      flex-direction:column;
      gap:14px;
    }

    .leave-request-table tr{
      background:#fff;
      border:1px solid #e5e7eb;
      border-radius:12px;
      padding:14px;
      box-shadow:0 2px 8px rgba(0,0,0,0.06);
    }

    .leave-request-table td{
      border:none;
      padding:8px 0;
      display:flex;
      justify-content:space-between;
      gap:10px;
      text-align:right;
    }

    /* employee column stays left */
    .leave-request-table td:first-child{
      display:block;
      text-align:left;
      padding-bottom:12px;
      border-bottom:1px solid #eee;
      margin-bottom:10px;
    }

    /* data-label shown via ::before — scoped only to leave-request-table */
    .leave-request-table td:not(:first-child)::before{
      content: attr(data-label);
      font-weight:600;
      color:#666;
      text-align:left;
      flex-shrink: 0;
    }

    .leave-request-table td:last-child {
        display: flex;
    }
    .action-btns {
      margin-top: 10px;
    }

}

  @media(max-width:575px){
    .leave-filter-btn {
      width: 100%;
    }
    .leave-filter-btn .btn{
      width: 50%;
      justify-content: center;
    }
    .attendance-record-box >div{
    width: 100%
    }
    .form-grid {
    grid-template-columns:1fr;
   }
   .field.span2 {
    grid-column: span 1;
  }
  .modal-footer {
    padding: 16px 12px;
 }
    .leave-filter-info {
        grid-template-columns: repeat(1, 1fr);
     }
  }

</style>


@if(!isset($hideFilters) || !$hideFilters)
<div class="page-hdr">
  <div class="page-hdr-left">
    <h1>Leave Applications</h1>
    <p>Manage employee leave requests</p>
  </div>
</div>
@endif

@if(!isset($hideFilters) || !$hideFilters)
<div class="card" style="margin-bottom: 20px;">
  <div class="card-body">
    <div class="leave-filter-form">
       <div class="leave-filter-info">
          <div class="field">
            <label class="lbl">Search Name</label>
            <input type="text" id="pending-search" value="{{ request('search') }}" placeholder="Employee name..." class="form-control" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;" oninput="renderPending()">
          </div>
          <div class="field">
            <label class="lbl"> From Date</label>
            <input type="date" id="pending-from-date" value="{{ request('from_date') }}" class="form-control" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;" onchange="renderPending()">
          </div>

           <div class="field">
            <label class="lbl"> To Date</label>
            <input type="date" id="pending-to-date" value="{{ request('to_date') }}" class="form-control" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;" onchange="renderPending()">
          </div>


          <div class="field">
            <label class="lbl">Leave Type</label>
            <select id="pending-type" class="form-control" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;" onchange="renderPending()">
              <option value="">All Types</option>
              <option value="casual" {{ request('type') == 'casual' ? 'selected' : '' }}>Casual</option>
              <option value="sick" {{ request('type') == 'sick' ? 'selected' : '' }}>Sick</option>
              <option value="privilege" {{ request('type') == 'privilege' ? 'selected' : '' }}>Privilege</option>
              <option value="medical" {{ request('type') == 'medical' ? 'selected' : '' }}>Medical</option>
              <option value="unpaid" {{ request('type') == 'unpaid' ? 'selected' : '' }}>Unpaid</option>
              <option value="paid" {{ request('type') == 'paid' ? 'selected' : '' }}>Paid</option>
              <option value="compensate" {{ request('type') == 'compensate' ? 'selected' : '' }}>Compensate</option>
              <option value="halfday_paid" {{ request('type') == 'halfday_paid' ? 'selected' : '' }}>Halfday Paid</option>
              <option value="halfday_unpaid" {{ request('type') == 'halfday_unpaid' ? 'selected' : '' }}>Halfday Unpaid</option>
            </select>
          </div>
        </div>  
      <div class="leave-filter-btn">
        <button type="button" class="btn btn-primary" style="padding: 8px 16px;" onclick="renderPending()">Filter</button>
        <button type="button" class="btn btn-outline" style="padding: 8px 16px;" onclick="resetPendingFilters()">Clear</button>
      </div>
    </div>
  </div>
</div>
@endif

<div class="card card-02">
  <div class="card-hdr">
    <span class="card-hdr-title">Leave Requests (<span id="dash-pending-total-count">{{ $leaves->total() }}</span>)</span>
  </div>
  <div class="card-body">
    <div class="tbl-wrap leave-request-table">
      <table class="leave-request-table-wrapper">
        <thead>
          <tr>
            <th>Employee1111</th>
              <th>Days</th>
            @if(\App\Helpers\PermissionHelper::checkPermission('leaves-applications', 'edit'))  
            <th>Type</th>
            @endif
            <th>Reason</th>
            <th>Status</th>
            @if(\App\Helpers\PermissionHelper::checkPermission('leaves-applications', 'edit'))
            <th>Actions</th>
            @endif
          </tr>
        </thead>
        <tbody id="dash-pending-body">
          @foreach($leaves as $leave)
          <tr>
            <td data-label="Employee">
              <div style="display:flex;align-items:center;gap:10px;">
                <span class="av">{{ $leave->employee->initials ?? 'U' }}</span>
                <div>
                  <div style="font-weight:600;">{{ $leave->employee->full_name ?? 'Unknown' }}</div>
                   <p style="text-align: center; padding:2px 0;"> {{ $leave->from_date->format('d M Y') }} - {{ $leave->to_date->format('d M Y') }}</p>
                </div>
              </div>

             
            </td>
             <td data-label="Days">{{ $leave->days }}</td>
            <td data-label="Type">
              @if($leave->status === 'pending' && (auth()->user()->role_id == 1 || $leave->employee_id !== $loginEmployeeId))
                <form method="POST" action="{{ route('admin.attendance.leaves.update-type', $leave) }}">
                  @csrf
                  <select name="type" class="form-select" onchange="this.form.submit()" style="width:auto; padding: 4px 8px; font-size: 13px; border-radius: 4px; border: 1px solid #ddd; background-color: #fff;">
                    <option value="casual" {{ $leave->type === 'casual' ? 'selected' : '' }}>Casual</option>
                    <option value="sick" {{ $leave->type === 'sick' ? 'selected' : '' }}>Sick</option>
                    <option value="privilege" {{ $leave->type === 'privilege' ? 'selected' : '' }}>Privilege</option>
                    <option value="medical" {{ $leave->type === 'medical' ? 'selected' : '' }}>Medical</option>
                    <option value="unpaid" {{ $leave->type === 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                    <option value="paid" {{ $leave->type === 'paid' ? 'selected' : '' }}>Paid</option>
                    <option value="compensate" {{ $leave->type === 'compensate' ? 'selected' : '' }}>Compensate</option>
                    <option value="halfday_paid" {{ $leave->type === 'halfday_paid' ? 'selected' : '' }}>Halfday Paid</option>
                    <option value="halfday_unpaid" {{ $leave->type === 'halfday_unpaid' ? 'selected' : '' }}>Halfday Unpaid</option>
                  </select>
                </form>
              @else
                <span class="badge badge-blue"> {{ ucfirst(str_replace('_', ' ', $leave->type)) }}</span>
              @endif
            </td>
           
            <td data-label="Reason">
              <div style="max-width:200px;" title="{{ $leave->reason }}">
                {{ Str::limit($leave->reason, 40) }}&nbsp;<a href="javascript:void(0)" 
                class="view-leave"
                data-name="{{ $leave->employee->full_name ?? 'Unknown' }}"
                data-type=" {{ ucfirst(str_replace('_', ' ', $leave->type)) }}"
                data-from="{{ $leave->from_date->format('d M Y') }}"
                data-to="{{ $leave->to_date->format('d M Y') }}"
                data-days="{{ $leave->days }}"
                data-reason="{{ $leave->reason }}">view</a>
              </div>
              @if($leave->status === 'rejected' && $leave->rejection_reason)
                <div style="font-size:11px;color:var(--red);margin-top:4px;" title="Rejection: {{ $leave->rejection_reason }}">
                  ❌ {{ Str::limit($leave->rejection_reason, 30) }}
                </div>
              @endif
            </td>
            <td data-label="Status">
              @if($leave->status === 'pending')
                <span class="badge badge-yellow">⏳ Pending</span>
              @elseif($leave->status === 'approved')
                <span class="badge badge-green">✅ Approved</span>
              @elseif($leave->status === 'rejected')
                <span class="badge badge-red">❌ Rejected</span>
              @elseif($leave->status === 'cancelled')
                <span class="badge badge-grey">⛔ Cancelled</span>
              @endif
            </td>
            <td data-label="Actions">
              <div class="leave-action-btn">
                @if($leave->status === 'pending')
                  @if(auth()->user()->role_id == 1 || $leave->employee_id !== $loginEmployeeId)
                    <div class="action-btns" style="display:flex;gap:6px;">
                      <form method="POST" action="{{ route('admin.attendance.leaves.approve', $leave) }}">
                        @csrf
                        <button type="submit" class="btn btn-green btn-xs">✅ Approve</button>
                      </form>
                      <button type="button" class="btn btn-danger btn-xs" onclick="showRejectModal({{ $leave->id }}, '{{ addslashes($leave->employee->full_name ?? 'Unknown') }}')">❌ Reject</button>
                    </div>
                  @else
                    <span style="color:var(--muted); font-size:11.5px; font-weight:600;">⏳ Pending Approval</span>
                  @endif
                <br>
                @endif
                <div class="apply-date-box">
                  <b>Apply Date:</b>{{ $leave->created_at->format('Y-m-d') }}
                </div>
              </div>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    <div id="pending-pagination" style="padding:12px 20px; border-top:1px solid var(--border); display:flex; justify-content:space-between; align-items:center; background:var(--g1); border-radius:0 0 14px 14px;">
      {{ $leaves->links() }}
    </div>
  </div>
</div>

</div>