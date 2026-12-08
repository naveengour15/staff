@extends('layouts.admin')

@section('title', 'Travel Claims')
@section('page-title', 'Travel & Conveyance Claims')
@section('page-sub', 'Review and approve TA requests')
  <link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}">
@section('content')

    <style>
        .modal-overlay {
            z-index: 99999;
        }
    </style>
    <div class="page-hdr">
        <div class="page-hdr-left">
            <h1>Travel & Conveyance Claims</h1>
            <p>Manage employee travel reimbursement requests</p>
        </div>
    </div>

    <div class="card" style="margin-bottom: 20px;">
    <div class="card-body">
        <form method="GET" action="" style="display: flex; gap: 15px; flex-wrap: wrap; align-items: flex-end;">
        <div class="field" style="flex: 1; min-width: 200px;">
            <label class="lbl">Search Name</label>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Employee name..." class="form-control" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
        </div>

        {{--  Month --}}
        <div class="field" style="flex: 1; min-width: 150px;">
            <label  class="lbl" >Month</label>
            <select name="month">
                <option value="">All</option>
                @foreach(range(1,12) as $m)
                    <option value="{{ $m }}" {{ request('month') == $m ? 'selected' : '' }}>
                        {{ \Carbon\Carbon::create()->month($m)->format('F') }}
                    </option>
                @endforeach
            </select>
        </div>

        {{--  Year --}}
        <div class="field" style="flex: 1; min-width: 150px;">
            <label  class="lbl" >Year</label>
            {{-- <select name="year">
                <option value="">All</option>
                @for($y = now()->year; $y >= now()->year - 5; $y--)
                    <option value="{{ $y }}" {{ request('year') == $y ? 'selected' : '' }}>
                        {{ $y }}
                    </option>
                @endfor
            </select> --}}
            <select name="year">
                <option value="">All</option>
                @foreach($years as $y)
                    <option value="{{ $y }}" {{ request('year') == $y ? 'selected' : '' }}>
                        {{ $y }}
                    </option>
                @endforeach
            </select>
        </div>
        
        <div style="display: flex; gap: 10px; margin-bottom: 5px;">
            <button type="submit" class="btn btn-primary" style="padding: 8px 16px;">Filter</button>
            <a href="{{ route('admin.payroll.taview') }}" class="btn btn-outline" style="padding: 8px 16px;">Clear</a>
        
        </div>
        </form>
    </div>
    </div>
    <div class="card">
        <div class="card-hdr">
            {{-- <span class="card-hdr-title">TA Claims ({{ $claims->total() }})</span> --}}
        </div>
        <div class="card-body">
            <div class="tbl-wrap travel-conveyance-table">
                <table class="travel-conveyance-table-wrapper">
                    <thead>
                        <tr>
                           <th>Employee</th>
                            <th>Month</th>
                            <th>Total Claim</th>
                            <th>Approved Amount</th>
                            <th>Note</th>
                            <th>Status</th>
                            <th>Action</th>
                            <th>view</th>
                        </tr>
                    </thead>
                    <tbody>
                       @foreach($claims as $claim)
                            <tr>
                                <td data-label="Employee">
                                    <div style="display:flex;align-items:center;gap:10px;">
                                        <span class="av">{{ $claim->employee->initials ?? 'U' }}</span>
                                        <div>
                                            <div style="font-weight:600;">{{ $claim->employee->full_name ?? 'Unknown' }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td data-label="Month">
                                    {{ \Carbon\Carbon::create()->month($claim->month)->format('F') }}
                                    {{ $claim->year }}  ({{ $claim->total_claims }})
                                </td>
                                <td data-label="Total Claim" style="font-weight:700;">₹{{ number_format($claim->total_amount, 2) }}</td>
                                <td data-label="Approved Amount"style="font-weight:700;">₹{{ number_format($claim->last_approved_amount, 2) }}</td>
                                <td data-label="Note"style="font-weight:700;">{{ $claim->last_note ?? '-' }}</td>
                                <td data-label="Status">
                                   

                                    @if ($claim->last_status === 'pending')
                                        <span class="badge badge-yellow">⏳ Pending</span>
                                    @elseif($claim->last_status === 'approved')
                                        <span class="badge badge-green">✅ Approved</span>
                                    @else
                                        <span class="badge badge-red">❌ Rejected</span>
                                    @endif
                                </td>

                                <td data-label="Action">
                                  <div class="travel-conveyance-action-btn">
                                    @if ($claim->last_status === 'pending')
                                        @if(\App\Helpers\PermissionHelper::checkPermission('travel-claims', 'edit'))
                                            <button class="btn btn-green btn-xs"
                                          onclick="openApproveModal({{ $claim->employee_id }}, {{ $claim->month }}, {{ $claim->year }})">✅ Approve</button>

                                      
                                            <button class="btn btn-danger btn-xs"
                                            onclick="openRejectModal({{ $claim->employee_id }}, {{ $claim->month }}, {{ $claim->year }})">❌ Reject</button>
                                  
                                        @endif

                                            @else
                                        <span style="color: #888; font-size: 12px;">No Action</span>
                                    @endif
                                    </div>
                                </td>

                                  
                              <td data-label="View">
                                  @if(\App\Helpers\PermissionHelper::checkPermission('travel-claims', 'view'))
                                <a href="{{ route('admin.payroll.ta', [
                                    'employee_id' => $claim->employee_id,
                                    'month' => $claim->month,
                                    'year' => $claim->year
                                ]) }}" class="btn btn-primary btn-xs">👁️</a>
                                 </td> 
                                 @endif     

                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div style="margin-top:18px;">
                {{$claims->links() }}
            </div>
        </div>
    </div>

     <div id="imgPopup" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%; background:rgba(0,0,0,0.8);z-index:9999;align-items:center;justify-content:center;">

        <span onclick="closeImg()" style="position:absolute;top:20px;right:30px;font-size:30px;color:#fff;cursor:pointer;">
            &times;
        </span>

        <img id="popupImg" style="max-width:90%;max-height:90%;border-radius:10px;">
    </div> 

     <div class="modal-overlay" id="ApprovedclaimsModal">
        <div class="modal">
            <div class="modal-hdr">
                <h3>Approve Travel & Conveyance</h3>
                <span class="modal-close" onclick="this.closest('.modal-overlay').style.display='none'">&times;</span>
            </div>
            <form method="POST" id="approveForm">
                @csrf
                <input type="hidden" name="employee_id" id="emp_id">
                <input type="hidden" name="month" id="month">
                <input type="hidden" name="year" id="year">
                <div class="modal-body">
                    <div class="form-grid">
                        <div class="field span2">
                            <label class="lbl">Approve Amount</label>
                            <input type="text" name="approved_amount">
                        </div>
                        <div class="field span2">
                            <label class="lbl">Notes (Optional)</label>
                            <textarea name="note" rows="2" placeholder="Any notes for this approved claims amount"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline"
                        onclick="this.closest('.modal-overlay').style.display='none'">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div> 

    <div class="modal-overlay" id="RejectedclaimsModal">
        <div class="modal">
            <div class="modal-hdr">
                <h3>Rejected Travel & Conveyance</h3>
                <span class="modal-close" onclick="this.closest('.modal-overlay').style.display='none'">&times;</span>
            </div>
            <form method="POST" id="rejectForm">
                @csrf
                <input type="hidden" name="employee_id" id="emp_id_reject">
                <input type="hidden" name="month" id="month_reject">
                <input type="hidden" name="year" id="year_reject">
                <div class="modal-body">
                    <div class="form-grid">
                     
                        <div class="field span2">
                            <label class="lbl">Notes (Optional)</label>
                            <textarea name="note" rows="2" placeholder="Any notes for this rejected claims amount"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline"
                        onclick="this.closest('.modal-overlay').style.display='none'">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div> 

     <script>

      

        function openApproveModal(employee_id, month, year) {
            let url = "{{ route('admin.payroll.taview.approve') }}";

            document.getElementById('approveForm').action = url;

            // hidden inputs set karo
            document.getElementById('emp_id').value = employee_id;
            document.getElementById('month').value = month;
            document.getElementById('year').value = year;

            document.getElementById('ApprovedclaimsModal').style.display = 'flex';
        }

       

        function openRejectModal(employee_id, month, year) {
                let url = "{{ route('admin.payroll.taview.reject') }}";

                document.getElementById('rejectForm').action = url;

                document.getElementById('emp_id_reject').value = employee_id;
                document.getElementById('month_reject').value = month;
                document.getElementById('year_reject').value = year;

                document.getElementById('RejectedclaimsModal').style.display = 'flex';
            }
    </script>

    <script>
        function showImage(src) {
            document.getElementById('imgPopup').style.display = 'flex';
            document.getElementById('popupImg').src = src;
        }

        function closeImg() {
            document.getElementById('imgPopup').style.display = 'none';
        }
    </script> 


@endsection
