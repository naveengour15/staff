@extends('layouts.admin')

@section('title', 'PJP Management (Admin)')
@section('page-title', 'Project/Plan (PJP)')
@section('page-sub', 'View and manage employee PJP months and details')
<link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}">
@section('content')
 @php
        $routePrefix = request()->routeIs('staff.*') ? 'staff' : 'admin';
    @endphp
<style>
  .pjp-table { 
    /* min-width: 900px;  */
    width: 100%; 
    border-collapse: collapse; 
  }

  .pjp-table th, .pjp-table td { 
    padding: 10px;
    border-bottom: 1px solid #eee;
    text-align: left; 
  }

  .pjp-manegment-filter-form{
    width: 100%;
    display:flex; 
    gap:10px; 
    align-items:flex-end;
  }

  .pjp-manegment-inner{
    width: 100%;
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 10px;
  }



  @media (max-width: 991px) {
      .card-02{
      background: transparent;
      box-shadow: none;
    }

    .card-02 .card-body{
      padding: 0;
    }

    .card-02 .card-hdr{
      padding: 14px 0px;
      border-bottom: none;
    }
    .pjp-table thead { display: none; }
    .pjp-table, .pjp-table tbody, .pjp-table tr, .pjp-table td { display: block; width: 100%; }
    .pjp-table tr { background:var(--w); border-radius:10px; padding:12px; margin-bottom:15px; box-shadow:0 2px 8px rgba(0,0,0,0.05); }
    .pjp-table td { display:flex; justify-content:space-between; align-items:center; padding:6px 0; font-size:13px; border-bottom:1px solid #eee; }
    .pjp-table td:last-child { border-bottom:none; }
    .pjp-table td::before { content:attr(data-label); font-weight:600; color:#666; min-width:70px; }
    .pjp-manegment-filter-form{
      flex-direction: column;
    }

    .emloyee-name,.pjp-action-btn{
      text-align: right;
    }
    .detail-btn{
      display: flex;
      flex-wrap: wrap;
      gap: 5px;
      justify-content: end;
    }
  }

    @media(max-width:575px){
      .pjp-manegment-inner {
        grid-template-columns: repeat(1, 1fr);
      } 
      .pjp-manegment-filter-btn{
        width: 100%;
      }
      .pjp-manegment-filter-btn .btn{
         width: 50%;
         justify-content: center;
      }
    }
</style>

<?php 
$tenantId = getTenantId();
$currentEmployeeId = \App\Models\Employee::where('phone', auth()->user()->mobile)->where('tenant_id', $tenantId)->first()?->id ?? null;
 ?>

<div class="page-hdr">
  <div class="page-hdr-left">
    <h1>All Employee PJP Months</h1>
    <p>Manage and review employee monthly PJP entries and their day‑wise details.</p>
  </div>
  @if($routePrefix == 'staff')
    <a href="{{ route('staff.pjp_staff.create') }}" class="btn btn-primary">Manage PJP</a>
  @endif
</div>

<div class="card" style="margin-bottom: 20px;">
  <div class="card-body">
    <form action="{{ route('admin.pjp.index') }}" method="GET">
      <div class="pjp-manegment-filter-form">
        <div class="pjp-manegment-inner">
          <div class="field">
            <label style="font-size:13px; font-weight:600; color:#555; margin-bottom:5px; display:block;">Search</label>
            <input type="text" name="search" class="form-control" placeholder="Emp Name or Code..." value="{{ request('search') }}">
          </div>
          <div class="field">
            <label style="font-size:13px; font-weight:600; color:#555; margin-bottom:5px; display:block;">Month</label>
            <input type="month" name="month" class="form-control" value="{{ request('month') }}">
          </div>
        </div>

        <div class="pjp-manegment-filter-btn" style="display:flex; gap:10px;">
          <button type="submit" class="btn btn-primary">Filter</button>
          <a href="{{ route('admin.pjp.index') }}" class="btn btn-outline">Reset</a>
        </div>
      </div>
    </form>
  </div>
</div>

<div class="card card-02">
  <div class="card-hdr">
    <span class="card-hdr-title">PJP Months ({{ $months->total() }})</span>
  </div>
  <div class="card-body">
    <div class="tbl-wrap">
      <table class="pjp-table">
        <thead>
          <tr>
            <th>Employee</th>
            <th>Month</th>
            <th>Status</th>
            <th>Created At</th>
            <th>Details</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($months as $month)
          <tr>
            <td data-label="Employee">
              <div class="emloyee-name">
                  @if($month->employee)
                      <strong>{{ $month->employee->full_name }} </strong><br>
                      <small>{{ $month->employee->employee_code }}</small>
                  @else
                      N/A
                  @endif
                </div>
            </td>
            <td data-label="Month">{{ \Carbon\Carbon::parse($month->month)->format('F Y') }}</td>
            <td data-label="Status">
              @php
                $statusClass = [
                  'pending' => 'badge-yellow',
                  'approve' => 'badge-green',
                  'reject'  => 'badge-red',
                ][$month->status] ?? 'badge-grey';
              @endphp
              <span class="badge {{ $statusClass }}">{{ ucfirst($month->status) }}</span>
            </td>
            <td data-label="Created">{{ $month->created_at->format('d M Y') }}</td>
            <td data-label="Details">
                 <div class="detail-btn">
                    <button onclick="document.getElementById('pjpModal{{ $month->id }}').style.display='flex'" class="btn btn-outline btn-xs" type="button">View Details</button>
                    <button onclick="document.getElementById('trailModal{{ $month->id }}').style.display='flex'" class="btn btn-outline btn-xs" type="button" style="margin-left:5px;">Update History</button>
                 </div>
            </td>

            <td data-label="Actions">
              <div class="pjp-action-btn">
              @if(\App\Helpers\PermissionHelper::checkPermission('pjp', 'edit'))
                   @if(($month->status == 'pending' || $month->status == 'approve') && !($month->employee && $month->employee->id == $currentEmployeeId))
                    <form action="{{ route('admin.pjp.updateStatus', $month->id) }}" method="POST" style="display:inline-block;" id="approveForm{{ $month->id }}">
                        @csrf
                        <input type="hidden" name="status" value="approve">
                        <button type="button" class="btn btn-success btn-xs" onclick="if(confirm('Are you sure you want to approve this PJP?')) document.getElementById('approveForm{{ $month->id }}').submit();" {{ $month->status == 'approve' ? 'disabled style=opacity:0.6;' : '' }}>Approve</button>
                    </form>
                @endif
                 @if(($month->status == 'pending' || $month->status == 'reject') && !($month->employee && $month->employee->id == $currentEmployeeId))
                   <button type="button" class="btn btn-danger btn-xs" onclick="document.getElementById('rejectModal{{ $month->id }}').style.display='flex'" {{ $month->status == 'reject' ? 'disabled style=opacity:0.6;' : '' }}>Reject</button>
                @endif
             @endif
                @if(\App\Helpers\PermissionHelper::checkPermission('pjp', 'view'))
                <button type="button"
                    class="btn btn-info btn-xs"
                    onclick="openHistory({{ $month->id }}, '{{ route('admin.pjp.history', $month->id) }}')">
                    History
                </button>
                @endif
                 
                @if(($routePrefix == 'staff') && ((!empty($employee) && $employee->id == $month->employee->id) || (auth()->user()?->role_id == 1)))
                <a href="{{ route('staff.pjp_staff.create', ['month' => $month->month]) }}" class="btn btn-outline btn-xs">Manage</a>
                @endif
               </div>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="6" style="text-align:center; padding:30px; color:var(--muted);">No PJP months found.</td>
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
<!-- View Details Modal -->
<div class="modal-overlay" id="pjpModal{{ $month->id }}" style="display:none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center;">
  <div class="modal" style="width: 100%; max-width:500px; border-radius:10px; overflow:hidden; background: var(--w); position: relative;">
    <!-- HEADER -->
    <div style="background:var(--k);padding:12px 16px;color:var(--w); border-bottom:1px solid #ddd;display:flex;justify-content:space-between;align-items:center;">
      <div style="font-weight:600;font-size:16px; display:flex; flex-direction:column; gap:5px;">
        PJP Details - {{ \Carbon\Carbon::parse($month->month)->format('F Y') }}<br>
        <small style="font-size: 13px; font-weight: 400; color: var(--w);">{{ $month->employee ? $month->employee->full_name : 'Unknown Employee' }}</small>
      </div>
      <span onclick="document.getElementById('pjpModal{{ $month->id }}').style.display='none'" style="cursor:pointer;font-size:18px;">✖</span>
    </div>
    
    <!-- BODY -->
    <div style="padding:16px; max-height:60vh; overflow-y:auto; background:var(--w);">
      @if($month->details->count() > 0)
        @foreach($month->details as $detail)
        @php
            $isWeekOff = strtolower(trim($detail->location)) === 'week off';
        @endphp
        <div style="padding:10px; border-bottom:1px solid #eee; display:flex; gap:15px; align-items:flex-start; {{ $isWeekOff ? 'background-color: #f8f2cd;' : '' }}">
            <div style="min-width:70px; font-weight:600; color:#333; font-size:14px; padding-top:2px;">
                {{ \Carbon\Carbon::parse($detail->date)->format('d M') }}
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

<!-- Update History Modal -->
<div class="modal-overlay" id="trailModal{{ $month->id }}" style="display:none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center;">
  <div class="modal" style="width: 100%; max-width:750px; border-radius:10px; overflow:hidden; background: var(--w); position: relative;">
    <!-- HEADER -->
    <div style="background:var(--k);padding:12px 16px;color:var(--w); border-bottom:1px solid #ddd;display:flex;justify-content:space-between;align-items:center;">
      <div style="font-weight:600;font-size:16px; display:flex; flex-direction:column; gap:5px;">
        Update History - {{ \Carbon\Carbon::parse($month->month)->format('F Y') }}<br>
        <small style="font-size: 13px; font-weight: 400; color: var(--w);">{{ $month->employee ? $month->employee->full_name : 'Unknown Employee' }}</small>
      </div>
      <span onclick="document.getElementById('trailModal{{ $month->id }}').style.display='none'" style="cursor:pointer;font-size:18px;">✖</span>
    </div>
    
    <!-- BODY -->
    <div style="padding:16px; max-height:60vh; overflow-y:auto; background:var(--w);">
      @if($month->trails->count() > 0)
        <div class="pjp-update-history-table">
        <table class="pjp-update-history-table-wrapper" style="width:100%; border-collapse:collapse; font-size:13px;">
          <thead>
            <tr style="background:#f8f9fa;">
              <th style="padding:8px; border-bottom:2px solid #dee2e6; text-align:left;">Date</th>
              <th style="padding:8px; border-bottom:2px solid #dee2e6; text-align:left;">Location</th>
              <th style="padding:8px; border-bottom:2px solid #dee2e6; text-align:left;">Remark</th>
              <th style="padding:8px; border-bottom:2px solid #dee2e6; text-align:left;">Action</th>
              <th style="padding:8px; border-bottom:2px solid #dee2e6; text-align:left;">Updated At</th>
            </tr>
          </thead>
          <tbody>
            @foreach($month->trails as $trail)
            <tr style="border-bottom:1px solid #eee;">
              <td style="padding:8px;">{{ $trail->date ? $trail->date->format('d M Y') : '-' }}</td>
              <td style="padding:8px;">{{ $trail->location ?? '-' }}</td>
              <td style="padding:8px;">{{ $trail->remark ?? '-' }}</td>
              <td style="padding:8px;">
                @php
                  $actionColor = ['created' => '#28a745', 'updated' => '#ffc107', 'deleted' => '#dc3545'];
                @endphp
                <span style="padding:2px 8px; border-radius:4px; font-size:11px; font-weight:600; color:var(--w); background:{{ $actionColor[$trail->action] ?? '#6c757d' }};">{{ ucfirst($trail->action ?? 'N/A') }}</span>
              </td>
              <td style="padding:8px; font-size:12px; color:#777;">{{ $trail->created_at ? $trail->created_at->format('d M Y h:i A') : '-' }}</td>
            </tr>
            @endforeach
          </tbody>
        </table>
        </div>
      @else
      <div style="text-align:center; color:var(--muted); padding:30px 0;">No update history found for this PJP month.</div>
      @endif
    </div>
    
    <!-- FOOTER -->
    <div style="padding:10px 16px;background:#fafafa;border-top:1px solid #eee;text-align:right;">
      <button onclick="document.getElementById('trailModal{{ $month->id }}').style.display='none'" class="btn btn-outline" type="button">Close</button>
    </div>
  </div>
</div>

<!-- Reject Modal -->
<div class="modal-overlay" id="rejectModal{{ $month->id }}" style="display:none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center;">
    <div class="modal" style="width: 100%; max-width:400px; border-radius:10px; overflow:hidden; background: var(--w); position: relative;">
        <!-- HEADER -->
        <div style="background:var(--k);padding:12px 16px; color:var(--w); border-bottom:1px solid #ddd;display:flex;justify-content:space-between;align-items:center;">
          <div style="font-weight:600;font-size:16px;">Reject PJP - {{ \Carbon\Carbon::parse($month->month)->format('F Y') }}</div>
          <span onclick="document.getElementById('rejectModal{{ $month->id }}').style.display='none'" style="cursor:pointer;font-size:18px;">✖</span>
        </div>
        
        <form action="{{ route('admin.pjp.updateStatus', $month->id) }}" method="POST">
            @csrf
            <input type="hidden" name="status" value="reject">
            <!-- BODY -->
            <div style="padding:16px; background:var(--w);">
                <div class="form-group mb-3">
                    <label style="display:block; margin-bottom:5px; font-weight:500;">Reason for Rejection <span style="color:red;">*</span></label>
                    <textarea name="reject_reason" class="form-control" rows="3" required style="width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px;"></textarea>
                </div>
            </div>
            
            <!-- FOOTER -->
            <div style="padding:10px 16px;background:#fafafa;border-top:1px solid #eee;text-align:right;">
              <button onclick="document.getElementById('rejectModal{{ $month->id }}').style.display='none'" class="btn btn-outline" type="button" style="margin-right: 5px;">Cancel</button>
              <button type="submit" class="btn btn-danger">Submit Rejection</button>
            </div>
        </form>
    </div>
</div>


<!-- HISTORY MODAL -->
<div id="historyModal" class="modal-overlay" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); z-index:9999; align-items:center; justify-content:center;">

    <div style="background:var(--w); width:90%; max-width:900px; border-radius:10px; max-height: 90vh;
    overflow-y: auto;">

        <div style="padding:12px 16px; background:var(--k); color:var(--w); display:flex; justify-content:space-between;">
            <strong>PJP Action History</strong>
            <span style="cursor:pointer;" onclick="closeHistory()">✖</span>
        </div>

        <div class="pjp-action-history-table" style="padding:15px; max-height:70vh; overflow:auto;">
            <table class="pjp-action-history-table-wrapper" style="width:100%; border-collapse:collapse;">
                <thead>
                    <tr>
                        <th>Action</th>
                        <th>Updated By</th>
                        <th>Reject Reason</th>
                         <th>Date</th>
                   
                    </tr>
                </thead>

                <tbody id="historyBody">
                    <!-- AJAX DATA LOAD HERE -->
                </tbody> 

                 
            </table>
        </div>

    </div>
</div>


@endforeach

@endsection

@push('scripts')
<script>
function formatDate(dateString) {
    if (!dateString) return '-';

    const date = new Date(dateString);

    return date.toLocaleString('en-IN', {
        day: '2-digit',
        month: 'short',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
        hour12: true
    });
}

function openHistory(monthId, url) {
    document.getElementById('historyModal').style.display = 'flex';

    fetch(url)
        .then(res => res.json())
        .then(res => {

            console.log(res);

            if (!res.status) {
                alert(res.message);
                return;
            }

            let html = '';

            (res.data || []).forEach(row => {

              let details = row.details;

              if (typeof details === 'string') {
                  try {
                      details = JSON.parse(details);
                  } catch (e) {
                      details = {};
                  }
              }

              html += `
                  <tr>
                      <td data-label="Action">${row.action ?? '-'}</td>
                      <td data-label="Updated By">${row.updated_by_name ?? '-'}</td>
                      <td data-label="Reject Reason">${details?.reject_reason ?? '-'}</td>
                      <td data-label="Date">${formatDate(row.created_at)}</td>
                  </tr>
              `;
          });

            document.getElementById('historyBody').innerHTML =
                html || `<tr><td colspan="4">No data</td></tr>`;
        })
        .catch(err => {
            console.error(err);
            alert('API error');
        });
}

function closeHistory() {
    document.getElementById('historyModal').style.display = 'none';
}
</script>
@endpush