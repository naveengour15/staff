@extends('layouts.admin')

@section('title', 'My Leave Applications')
@section('page-title', 'My Leave Applications')
@section('page-sub', 'Apply and track your leave requests')

@section('content')
<style>
  .leave-table{
    min-width: 900px;
  }
  @media (max-width: 991px) {
    .leave-table thead {
      display: none;
    }

      .leave-table{
      min-width: inherit;
    }

    .leave-table,
    .leave-table tbody,
    .leave-table tr,
    .leave-table td {
      display: block;
      width: 100%;
    }

    .leave-table tr {
      background: #fff;
      border-radius: 10px;
      padding: 12px;
      margin-bottom: 15px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }

    .leave-table td {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 6px 0;
      font-size: 13px;
      border-bottom: 1px solid #eee;
    }

    .leave-table td:last-child {
      border-bottom: none;
    }

    .leave-table td::before {
      content: attr(data-label);
      font-weight: 600;
      color: #666;
      flex: 1;
      text-align: left;
    }


    .leave-table .btn {
      width: auto;
    }


    .leave-table td {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 6px 0;
      font-size: 13px;
      border-bottom: 1px solid #eee;
      gap: 10px;
      flex-wrap: wrap;
    }

    .leave-table td::before {
      content: attr(data-label);
      font-weight: 600;
      color: #666;
      min-width: 90px;   /* fixed label width */
    }

    .leave-table td > * {
      text-align: right;
    }

  }

  @media(max-width:575px){
      .form-grid {
          grid-template-columns: 1fr; /* 🔥 full width */
      }
        .field.span2 {
          grid-column: span 1; /* 🔥 reset */
      }
      .modal-body {
      padding: 14px;
      }
    .modal-footer {
      padding: 16px 14px;
     }
    .btn {
        padding: 9px 14px;
    }
  }

</style>

<div class="page-hdr">
  <div class="page-hdr-left">
    <h1>My Leave Applications</h1>
    <p>Apply for leave and track your requests</p>
  </div>
  <button class="btn btn-yellow" onclick="openModal('applyLeaveModal')">+ Apply Leave</button>
</div>

<!-- @if(session('success'))
<div class="alert-strip success">
  ✅ {{ session('success') }}
</div>
@endif

@if(session('error'))
<div class="alert-strip error">
  ⚠️ {{ session('error') }}
</div>
@endif

@if($errors->any())
<div class="alert-strip error">
  ⚠️ {{ $errors->first() }}
</div>
@endif -->

<div class="card">
  <div class="card-hdr">
    <span class="card-hdr-title">My Leave Requests ({{ $leaves->total() }})</span>
  </div>
  <div class="card-body">
    <div class="tbl-wrap">
      <table class="leave-table"> 
        <thead>
          <tr>
            <th>Type</th>
            <th>From</th>
            <th>To</th>
            <th>Days</th>
            <th>Reason</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($leaves as $leave)
          <tr>
            <td data-label="Type"><span class="badge badge-blue">{{ ucwords(str_replace('_', ' ', strtolower($leave->type))) }}</span></td>
            <td data-label="From">{{ $leave->from_date->format('d M Y') }}</td>
            <td data-label="To">{{ $leave->to_date->format('d M Y') }}</td>
            <td data-label="Days">{{ $leave->days }}</td>
            <td data-label="Reason">{{ Str::limit($leave->reason, 50) }} <a href="javascript:void(0)" 
                class="view-leave"
                data-name="{{ $leave->employee->full_name ?? 'Unknown' }}"
              data-type="{{ ucwords(str_replace('_', ' ', strtolower($leave->type))) }}"
                data-from="{{ $leave->from_date->format('d M Y') }}"
                data-to="{{ $leave->to_date->format('d M Y') }}"
                data-days="{{ $leave->days }}"
                data-reason="{{ $leave->reason }}"> view </a>
                </div>
            </td>
            <td data-label="Status">
              @if($leave->status === 'pending')
                <span class="badge badge-yellow">⏳ Pending</span>
              @elseif($leave->status === 'approved')
                <span class="badge badge-green">✅ Approved</span>
              @elseif($leave->status === 'rejected')
                <span class="badge badge-red">❌ Rejected</span>
                @if($leave->rejection_reason)
                  <div style="font-size:11px;color:var(--red);margin-top:4px;" title="{{ $leave->rejection_reason }}">
                    Reason: {{ Str::limit($leave->rejection_reason, 30) }} 
                  </div>
                @endif
              @elseif($leave->status === 'cancelled')
                <span class="badge badge-grey">⛔ Cancelled</span>
              @endif
              </div>
            </td>
            <td data-label="Actions">
               <div class="leave-request-action">
                  @if($leave->status === 'pending')
                  <form method="POST" action="{{ route('staff.leaves.cancel', $leave) }}" onsubmit="return confirm('Are you sure you want to cancel this leave application?');">
                    @csrf
                    <button type="submit" class="btn btn-outline btn-xs">Cancel</button>
                  </form>
                  @else
                    <span style="color:var(--muted);font-size:12px;">-</span>
                  @endif
               </div>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="7" style="text-align:center;padding:30px;color:var(--muted);">
              No leave applications found. Click "Apply Leave" to submit a new request.
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    @if($leaves->hasPages())
    <div style="margin-top:18px;">
      {{ $leaves->links() }}
    </div>
    @endif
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
    <div style="padding:12px 16px; border-bottom:1px solid #eee;">
      <div style="margin-bottom: 10px;"><b> <span id="lv_name"></span></b></div>
      <div style="margin-bottom: 10px;"><b>Type:</b> <span id="lv_type"></span> Leave</div>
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
    <div class="modal-hdr" style="flex-wrap:wrap; align-items:center; gap:10px;">
      <h3>Apply for Leave</h3>
         <p style="color:white; font-size:13px; margin-top:6px; font-weight:500;">
              Remaining Paid Leaves: {{ $paid_leave_remaining }}
          </p>
      <span class="modal-close" onclick="closeModal('applyLeaveModal')">&times;</span>
    </div>
    
      <div id="paidLeaveError"
          style="
              display:none;
              color:#dc2626;
              font-size:13px;
              margin-top:12px;
              font-weight:500;
              text-align:center;
              width:100%;
          ">
      </div>

    <form   id="leaveApplyForm" method="POST" action="{{ route('staff.leaves.apply') }}">
      @csrf
      
      <div class="modal-body">
        <div class="form-grid">
          <div class="field">
            <label class="lbl">Leave Type</label>
            <select name="type" class="leaveType" required>
              @foreach ($leaveTypes as $leaveType)
                             
              <option value="{{ $leaveType }}"> {{ ucfirst(str_replace('_', ' ', $leaveType)) }} Leave</option>
               @endforeach
            </select>
          </div>
          <div class="field">
            <label class="lbl">From Date</label>
            <!-- <input type="date" name="from_date" required min="{{ now()->toDateString() }}">
              -->
          <input type="date" name="from_date" class="fromDate" required>

            </div>
          <div class="field">
            <label class="lbl">To Date</label>
            <!-- <input type="date" name="to_date" required min="{{ now()->toDateString() }}"> -->
             <input type="date" name="to_date" class="toDate" required>

          </div>
          <div class="field span2">
            <label class="lbl">Reason</label>
            <textarea name="reason" rows="3" required placeholder="Please provide reason for leave..."></textarea>
          </div>
        </div>
      </div>
      
        <div class="leaveError"
          style="
              display:none;
              color:#dc2626;
              font-size:13px;
              margin-top:12px;
              font-weight:500;
              text-align:center;
              width:100%;
          ">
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

    


      <div class="modal-footer">
        <button type="button" class="btn btn-outline" onclick="closeModal('applyLeaveModal')">Cancel</button>
        <button type="submit" class="btn btn-primary">Submit Application</button>
      </div>
    </form>
  </div>
</div>

@push('scripts')
<script>
// Auto-calculate minimum to_date when from_date changes
document.querySelector('input[name="from_date"]').addEventListener('change', function() {
  const toDateInput = document.querySelector('input[name="to_date"]');
  toDateInput.min = this.value;
  if (toDateInput.value && toDateInput.value < this.value) {
    toDateInput.value = this.value;
  }
});



document.addEventListener('DOMContentLoaded', function () {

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

});

function closeLeaveModal() {
    document.getElementById('leaveViewModal').style.display = 'none';
}
</script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
@if($errors->has('error') || session('error'))
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: '{{ $errors->first('error') ?: session('error') }}',
            confirmButtonColor: '#F5C400'
        });
    });
@endif


</script>

<!--  for half day paid leave and unpaid leave condition -->
<script>
  document.addEventListener('DOMContentLoaded', function () {

      const leaveType = document.querySelector('.leaveType');
      const fromDate  = document.querySelector('.fromDate');
      const toDate    = document.querySelector('.toDate');
      const errorBox  = document.querySelector('.leaveError');
      

      function validateHalfDayLeave() {

          let type = leaveType.value;
          let from = fromDate.value;
          let to   = toDate.value;

          // Reset error
          errorBox.style.display = 'none';
          errorBox.innerText = '';

          //  Only for halfday leave
          if (type === 'halfday_paid' || type === 'halfday_unpaid') {

              //  Dates mismatch
              if (from && to && from !== to) {

                  errorBox.style.display = 'block';
                  errorBox.innerText = 'Half day leave can only be applied for a one day.';

                  //  Auto reset
                  toDate.value = from;
              }
          }
      }

      leaveType.addEventListener('change', validateHalfDayLeave);
      fromDate.addEventListener('change', validateHalfDayLeave);
      toDate.addEventListener('change', validateHalfDayLeave);

  });

  
</script>




@if($errors->has('leave_error'))
<script>
document.addEventListener('DOMContentLoaded', function () {

    setTimeout(() => {
        openModal('applyLeaveModal');
    }, 300);

});
</script>
@endif

<script>
document.addEventListener('DOMContentLoaded', function () {

    const leaveType = document.querySelector('.leaveType');
    const fromDate  = document.querySelector('.fromDate');
    const toDate    = document.querySelector('.toDate');
const errorBox = document.getElementById('paidLeaveError');
    const form      = document.getElementById('leaveApplyForm');

    const maxPaidLeave = {{ $max_apply_leave }};

    function validatePaidLeave() {

        // Error reset
        errorBox.style.display = 'none';
        errorBox.innerText = '';

        // Sirf Paid Leave ke liye
        if (leaveType.value !== 'paid') {
            return true;
        }

        if (!fromDate.value || !toDate.value) {
            return true;
        }

        let start = new Date(fromDate.value);
        let end   = new Date(toDate.value);

        let days = Math.floor((end - start) / (1000 * 60 * 60 * 24)) + 1;

        if (days > maxPaidLeave) {

            errorBox.style.display = 'block';
            errorBox.innerText = `Maximum ${maxPaidLeave} paid leave allowed at a time.`;

            return false;
        }

        return true;
    }

    leaveType.addEventListener('change', validatePaidLeave);
    fromDate.addEventListener('change', validatePaidLeave);
    toDate.addEventListener('change', validatePaidLeave);

    form.addEventListener('submit', function (e) {
        if (!validatePaidLeave()) {
            e.preventDefault();
        }
    });

});
</script>
@endpush

@endsection
