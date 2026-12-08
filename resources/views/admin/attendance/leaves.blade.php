@extends('layouts.admin')

@section('title', 'Leave Applications')
@section('page-title', 'Leave Applications')
@section('page-sub', 'Review and manage leave requests')

@section('content')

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
      .leave-filter-form {
          flex-wrap: wrap;
      }
      .leave-filter-info {
        grid-template-columns: repeat(2, 1fr);
       }
    .tbl-wrap table,
    .tbl-wrap thead,
    .tbl-wrap tbody,
    .tbl-wrap th,
    .tbl-wrap td,
    .tbl-wrap tr{
      display:block;
      width:100%;
    }

    .tbl-wrap thead{
      display:none;
    }

    .tbl-wrap tbody{
      display:flex;
      flex-direction:column;
      gap:14px;
    }

    .tbl-wrap tr{
      background:#fff;
      border:1px solid #e5e7eb;
      border-radius:12px;
      padding:14px;
      box-shadow:0 2px 8px rgba(0,0,0,0.06);
    }

    .tbl-wrap td{
      border:none;
      padding:8px 0;
      display:flex;
      justify-content:space-between;
      gap:10px;
      text-align:right;
    }

    /* employee column left me hi rahega */
    .tbl-wrap td:first-child{
      display:block;
      text-align:left;
      padding-bottom:12px;
      border-bottom:1px solid #eee;
      margin-bottom:10px;
    }

    .tbl-wrap td:not(:first-child)::before{
      content:attr(data-label);
      font-weight:600;
      color:#666;
      text-align:left;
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


<div class="page-hdr">
  <div class="page-hdr-left">
    <h1>Leave Applications</h1>
    <p>Manage employee leave requests</p>
  </div>
 
   @if(\App\Helpers\PermissionHelper::checkPermission('leaves-applications', 'add'))
  <button class="btn btn-yellow" onclick="openModal('applyLeaveModal')">+ Apply Leave</button>
  @endif
</div>

<div class="card" style="margin-bottom: 20px;">
  <div class="card-body">
    <form method="GET" action="{{ route('admin.attendance.leaves') }}" class="leave-filter-form">
       <div class="leave-filter-info">
          <div class="field">
            <label class="lbl">Search Name</label>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Employee name..." class="form-control" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
          </div>
          <div class="field">
            <label class="lbl">Date</label>
            <input type="date" name="date" value="{{ request('date') }}" class="form-control" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
          </div>
          <div class="field">
            <label class="lbl">Leave Type</label>
            <select name="type" class="form-control" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
              <option value="">All Types</option>
              <option value="casual" {{ request('type') == 'casual' ? 'selected' : '' }}>Casual</option>
              <option value="sick" {{ request('type') == 'sick' ? 'selected' : '' }}>Sick</option>
              <option value="privilege" {{ request('type') == 'privilege' ? 'selected' : '' }}>Privilege</option>
              <option value="medical" {{ request('type') == 'medical' ? 'selected' : '' }}>Medical</option>
              <option value="unpaid" {{ request('type') == 'unpaid' ? 'selected' : '' }}>Unpaid</option>
              <option value="paid" {{ request('type') == 'paid' ? 'selected' : '' }}>Paid</option>
              <option value="compensate" {{ request('type') == 'compensate' ? 'selected' : '' }}>Compensate</option>
              <!-- ✅ New options -->
              <option value="halfday_paid" {{ request('type') == 'halfday_paid' ? 'selected' : '' }}>
                Halfday Paid
              </option>
              <option value="halfday_unpaid" {{ request('type') == 'halfday_unpaid' ? 'selected' : '' }}>
                Halfday Unpaid
              </option>

            </select>
          </div>
          <div class="field">
            <label class="lbl">Status</label>
            <select name="status" class="form-control" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
              <option value="">All Statuses</option>
              <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
              <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
              <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
              <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
            </select>
          </div>
        </div>  
      <div class="leave-filter-btn">
        <button type="submit" class="btn btn-primary" style="padding: 8px 16px;">Filter</button>
        <a href="{{ route('admin.attendance.leaves') }}" class="btn btn-outline" style="padding: 8px 16px;">Clear</a>
      </div>
    </form>
  </div>
</div>

<div class="card">
  <div class="card-hdr">
    <span class="card-hdr-title">Leave Requests ({{ $leaves->total() }})</span>
  </div>
  <div class="card-body">
    <div class="tbl-wrap leave-request-table">
      <table class="leave-request-table-wrapper">
        <thead>
          <tr>
            <th>Employee</th>
              <th>Days</th>
            <th>Type</th>
            <!-- <th>Date</th> -->
            <!-- <th>To</th> -->
          
            <th>Reason</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach($leaves as $leave)
          <tr>
            <td>
              <div style="display:flex;align-items:center;gap:10px;">
                <span class="av">{{ $leave->employee->initials ?? 'U' }}</span>
                <div>
                  <div style="font-weight:600;">{{ $leave->employee->full_name ?? 'Unknown' }}</div>
                   <p style="text-align:start; padding:2px 0;"> {{ $leave->from_date->format('d M Y') }} - {{ $leave->to_date->format('d M Y') }}</p>
                </div>
              </div>

             
            </td>
             <td data-label="Days">{{ $leave->days }}</td>
            <td data-label="Type">
               @if(\App\Helpers\PermissionHelper::checkPermission('leaves-applications', 'edit'))
              @if($leave->status === 'pending')
                <form method="POST" action="{{ route('admin.attendance.leaves.update-type', $leave) }}">
                  @csrf
                  <select name="type" class="form-select" onchange="this.form.submit()" style="padding: 4px 8px; font-size: 13px; border-radius: 4px; border: 1px solid #ddd; background-color: #fff;">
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
                   @endif 
            </td>
            <!-- <td></td> -->
           
            <td data-label="Reason">
              <div>
              <div style="max-width:200px;" title="{{ $leave->reason }}">
                {{ Str::limit($leave->reason, 40) }}   <a href="javascript:void(0)" 
                class="view-leave"
                data-name="{{ $leave->employee->full_name ?? 'Unknown' }}"
                data-type=" {{ ucfirst(str_replace('_', ' ', $leave->type)) }}"
                data-from="{{ $leave->from_date->format('d M Y') }}"
                data-to="{{ $leave->to_date->format('d M Y') }}"
                data-days="{{ $leave->days }}"
                data-reason="{{ $leave->reason }}"> view </a>
              </div>
              @if($leave->status === 'rejected' && $leave->rejection_reason)
                <div style="font-size:11px;color:var(--red);margin-top:4px;" title="Rejection: {{ $leave->rejection_reason }}">
                  ❌ {{ Str::limit($leave->rejection_reason, 30) }}
                </div>
              @endif
              </div>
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
              <div class="leave-request-action">
                @if(\App\Helpers\PermissionHelper::checkPermission('leaves-applications', 'edit'))
                @if($leave->status === 'pending')
                <div class="action-btns" style="display:flex;gap:6px;">
                  <form method="POST" action="{{ route('admin.attendance.leaves.approve', $leave) }}">
                    @csrf
                    <button type="submit" class="btn btn-green btn-xs">✅ Approve</button>
                  </form>
                  <button type="button" class="btn btn-danger btn-xs" onclick="showRejectModal({{ $leave->id }}, '{{ addslashes($leave->employee->full_name ?? 'Unknown') }}')">❌ Reject</button>
                </div>
                <br>
                @endif
              
                <div>
                  <b>Apply Date:</b>{{ $leave->created_at->format('Y-m-d') }}
                </div>
                    @endif 
              </div>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    <div style="margin-top:18px;">
      {{ $leaves->links() }}
    </div>
  </div>
</div>



{{-- Show Leave Detail --}}
<div class="modal-overlay" id="leaveViewModal" style="display:none;">
  <div class="modal" style="max-width:600px;border-radius:10px;overflow:hidden;">

    <!-- MAIL HEADER -->
    <div style="background:#f1f3f4;padding:12px 16px;border-bottom:1px solid #ddd;display:flex;justify-content:space-between;">
      <div>
        <div style="font-weight:600;font-size:16px;">Leave Application</div>
      </div>
      <span onclick="closeLeaveModal()" style="cursor:pointer;font-size:18px;">✖</span>
    </div>

    <!-- MAIL META -->
    <div style="padding:12px 16px;border-bottom:1px solid #eee;">
     
      <div><b> <span id="lv_name"></span></b></div>
      <div><b>Type:</b> <span id="lv_type"></span> Leave</div>
      <div><b>Date:</b> <span id="lv_from"></span> → <span id="lv_to"></span></div>
    </div>

    <!-- MAIL BODY -->
    <div style="padding:16px;">
      <div id="lv_reason" style="line-height:1.6;color:#333;"></div>
    </div>

    <!-- MAIL FOOTER -->
    <div style="padding:10px 16px;background:#fafafa;border-top:1px solid #eee;text-align:right;">
      <button onclick="closeLeaveModal()" class="btn btn-outline">Close</button>
    </div>

  </div>
</div>


{{-- Apply Leave Modal --}}
<div class="modal-overlay" id="applyLeaveModal">
  <div class="modal">
    <div class="modal-hdr">
      <h3>Apply Leave</h3>
      <span class="modal-close" onclick="closeModal('applyLeaveModal')">&times;</span>
    </div>
    <form method="POST" action="{{ route('admin.attendance.leaves.apply') }}">
      @csrf
      <div class="modal-body">
        <div class="form-grid">
          <x-employee-select 
            name="employee_id" 
            label="Employee" 
            :selected="old('employee_id')"
            :employees="$employees"
          />
          <div class="field">
            <label class="lbl">Leave Type</label>
            <select name="type" class="leaveType" required>
              <option value="casual">Casual</option>
              <option value="sick">Sick</option>
              <option value="privilege">Privilege</option>
              <option value="medical">Medical</option>
              <option value="unpaid">Unpaid</option>
              <option value="paid" id="optionPaid">Paid</option>
              <option value="compensate">Compensate</option>
              <option value="halfday_paid">Halfday Paid</option>
              <option value="halfday_unpaid">Halfday Unpaid</option>
            </select>
          </div>
          <div class="field">
            <label class="lbl">From Date</label>
            <input type="date" name="from_date" class="fromDate" required>
          </div>
          <div class="field">
            <label class="lbl">To Date</label>
            <input type="date" name="to_date" class="toDate" required>
          </div>
          <div class="field span2">
            <label class="lbl">Reason</label>
            <textarea name="reason" rows="3" required placeholder="Reason for leave"></textarea>
          </div>
        </div>

        <div class="leaveError"
            style="
                {{ $errors->has('leave_error') ? 'display:block;' : 'display:none;' }}
                color:#dc2626;
                font-size:13px;
                margin-top:12px;
                font-weight:500;
                text-align:center;
                width:100%;
            ">
            @if($errors->has('leave_error'))
                {{ $errors->first('leave_error') }}
            @endif
        </div>
      </div>
      <div class="modal-footer" style="display: flex; justify-content: flex-end; align-items: center; gap: 10px;">
        <div id="employeeBalanceInfo" style="display:none; background: #fef3c7; color: #92400e; padding: 6px 12px; border-radius: 6px; font-size: 13px; font-weight: 600; margin-right: auto;">
          Remaining Paid Leaves: <span id="remainingBalance">0</span>
        </div>
        <button type="button" class="btn btn-outline" onclick="closeModal('applyLeaveModal')">Cancel</button>
        <button type="submit" class="btn btn-primary">Submit Application</button>
      </div>
    </form>
  </div>
</div>

{{-- Reject Leave Modal --}}
<div class="modal-overlay" id="rejectLeaveModal">
  <div class="modal">
    <div class="modal-hdr">
      <h3>Reject Leave Application</h3>
      <span class="modal-close" onclick="closeModal('rejectLeaveModal')">&times;</span>
    </div>
    <form method="POST" id="rejectForm">
      @csrf
      <div class="modal-body">
        <p style="margin-bottom:16px;color:var(--muted);">
          Are you sure you want to reject leave for <strong id="rejectEmployeeName"></strong>?
        </p>
        <div class="field">
          <label class="lbl">Rejection Reason <span style="color:var(--red);">*</span></label>
          <textarea name="rejection_reason" id="rejectionReason" rows="3" required placeholder="Please provide a reason for rejection..."></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline" onclick="closeModal('rejectLeaveModal')">Cancel</button>
        <button type="submit" class="btn btn-danger">Reject Leave</button>
      </div>
    </form>
  </div>
</div>

@push('scripts')
<script>
function showRejectModal(leaveId, employeeName) {
  document.getElementById('rejectEmployeeName').textContent = employeeName;
  document.getElementById('rejectForm').action = "{{ url('admin/attendance/leaves') }}/" + leaveId + "/reject";
  document.getElementById('rejectionReason').value = '';
  openModal('rejectLeaveModal');
}

// Keep the old confirmRejectLeave function for backward compatibility
function confirmRejectLeave() {
  return confirm('Are you sure you want to reject this leave?');
}




document.addEventListener('DOMContentLoaded', function () {
    // View leave details
    document.querySelectorAll('.view-leave').forEach(btn => {
        btn.addEventListener('click', function () {
            document.getElementById('lv_name').innerText = this.dataset.name;
            document.getElementById('lv_type').innerText = this.dataset.type;
            document.getElementById('lv_from').innerText = this.dataset.from;
            document.getElementById('lv_to').innerText = this.dataset.to;
            document.getElementById('lv_reason').innerText = this.dataset.reason;

            document.getElementById('leaveViewModal').style.display = 'flex';
        });
    });

    // Half day leave validation
    const leaveType = document.querySelector('.leaveType');
    const fromDate  = document.querySelector('.fromDate');
    const toDate    = document.querySelector('.toDate');
    const errorBox  = document.querySelector('.leaveError');

    function validateHalfDayLeave() {
        let type = leaveType.value;
        let from = fromDate.value;
        let to   = toDate.value;

        if (errorBox) {
            errorBox.style.display = 'none';
            errorBox.innerText = '';
        }

        if (type === 'halfday_paid' || type === 'halfday_unpaid') {
            if (from && to && from !== to) {
                if (errorBox) {
                    errorBox.style.display = 'block';
                    errorBox.innerText = 'Half day leave can only be applied for a single day.';
                }
                toDate.value = from;
            }
        }
    }

    if (leaveType) leaveType.addEventListener('change', validateHalfDayLeave);
    if (fromDate) fromDate.addEventListener('change', validateHalfDayLeave);
    if (toDate) toDate.addEventListener('change', validateHalfDayLeave);

    // Reopen modal on error
    @if($errors->has('leave_error'))
        setTimeout(() => {
            openModal('applyLeaveModal');
        }, 300);
    @endif

    // Fetch Employee Balance
    const employeeSelect = document.querySelector('select[name="employee_id"]');
    const balanceInfo = document.getElementById('employeeBalanceInfo');
    const balanceSpan = document.getElementById('remainingBalance');
    const optionPaid  = document.getElementById('optionPaid');

    function fetchEmployeeBalance(employeeId) {
        if (!employeeId) {
            balanceInfo.style.display = 'none';
            return;
        }

        fetch(`{{ url('admin/attendance/employee-balance') }}/${employeeId}`)
            .then(response => response.json())
            .then(data => {
                balanceSpan.innerText = data.balance;
                balanceInfo.style.display = 'block';
                
                // Show/Hide Paid Option
                if (optionPaid) {
                    if (data.allow_paid) {
                        optionPaid.style.display = 'block';
                        optionPaid.disabled = false;
                    } else {
                        optionPaid.style.display = 'none';
                        optionPaid.disabled = true;
                        
                        // If "Paid" was selected, reset to "Casual"
                        if (leaveType.value === 'paid') {
                            leaveType.value = 'casual';
                        }
                    }
                }
            })
            .catch(error => {
                console.error('Error fetching balance:', error);
                balanceInfo.style.display = 'none';
            });
    }

    if (employeeSelect) {
        employeeSelect.addEventListener('change', function() {
            fetchEmployeeBalance(this.value);
        });

        // If employee is already selected (e.g. after validation error)
        if (employeeSelect.value) {
            fetchEmployeeBalance(employeeSelect.value);
        }
    }
});

function closeLeaveModal() {
    document.getElementById('leaveViewModal').style.display = 'none';
}
</script>
@endpush

@endsection
