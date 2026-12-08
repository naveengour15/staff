@extends('superadmin.fsr.layouts.template')
@section('content')

<style>
    .notification-history-filter-box{
        width: 100%;
        display: flex;
        align-items: flex-end;
        gap: 10px;
        margin-bottom: 25px;
        border-radius: 12px;
        padding: 20px;
        background: #fff;
    }

    .filter-input-field{
        display: flex;
        flex-direction: column;
        gap: 5px;
    }

    .notification-history-filter-wrapper{
        width: 100%;
        display: grid;
        grid-template-columns: repeat(6, 1fr);
        gap: 10px;
    }

    .filter-input, .filter-select {
        width: 100%;
    }

    /* responsive css start  */

    @media(max-width:1199px){
        .notification-history-filter-box {
           flex-direction: column;
        }
        .notification-history-filter-wrapper {
            grid-template-columns: repeat(3, 1fr);
        }
    }

    @media(max-width:991px){
        .card-02{
            background: transparent;
            border: none;
            box-shadow: none;
        }

        .recoverylog-table thead{
            display:none;
        }

        .recoverylog-table,
        .recoverylog-table tbody,
        .recoverylog-table tr,
        .recoverylog-table td{
            display:block;
            width:100%;
        }

        .recoverylog-table tr{
            background:#fff;
            border:1px solid #e5e7eb;
            border-radius:12px;
            padding:12px;
            margin-bottom:12px;
        }

        .recoverylog-table td{
            display:flex;
            justify-content:space-between;
            gap:12px;
            padding:6px 0 !important;
            border:none;
        }

        .recoverylog-table td::before{
            content:attr(data-label);
            font-weight:600;
            color:var(--muted);
            flex-shrink:0;
        }

        .recoverylog-table td:last-child{
            border-top:1px solid #eee;
            margin-top:8px;
            padding-top:8px !important;
        }
    }

    @media(max-width:767px){
        .notification-history-filter-wrapper {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width:575px){
       .add-text-box{
          display: none;
        }
        .content {
            padding: 16px;
        }
        .filter-input,.filter-select {
          width: 100%;
        }
        .export-btn{
          text-align: end;
        }
        .filter-bar {
            justify-content: end;
        }
        .text-note{
          text-align: end;
        }
        .notification-table-box{
            flex-wrap: wrap;
        }
        .notification-history-filter-wrapper {
            grid-template-columns: repeat(1, 1fr);
        }
    }
</style>


   <div class="topbar">
     <!-- Mobile Hamburger -->
        <button class="btn btn-icon menu-toggle" onclick="openSidebar()">
            ☰
        </button>
    <span class="topbar-title" id="topbar-title"> Send Log</span>
    <div class="topbar-actions">
    <button class="btn btn-sm wa-btn" onclick="window.location='{{ url('/superadmin') }}'">
      <svg width="14" height="14" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
        <path d="M22 11H4.414l5.293-5.293a1 1 0 1 0-1.414-1.414l-7 7a1 1 0 0 0 0 1.414l7 7a1 1 0 0 0 1.414-1.414L4.414 13H22a1 1 0 0 0 0-2z" fill="#ffffff"></path>
      </svg>
      <span class="add-text-box">Back to Chaloonline</span>
    </button>
    </div>
  </div>
    <div class="content" id="content-area">
<!-- ═══ RECOVERY LOG VIEW ════════════════════════════════════════ -->
<div class="view" id="view-log"  style="display: block !important;">
  <div class="notification-history-filter-box">
    <div class="notification-history-filter-wrapper">
        <div class="filter-input-field">
            <input style="padding: 10px 12px;flex:1;" type="text" id="search" name="search" value="{{ request('search') }}" class="filter-input" placeholder="Search...">
        </div>

        <div class="filter-input-field">
            <div class="customer-field">
                    {{-- <label>Reminder Status</label> --}}
                    <select id="reminder" class="filter-select" style="height: 38px;">
                        <option value="">All Reminder</option>
                        <option value="reminder1" {{ request('reminder')=='reminder1' ? 'selected' : '' }}> 3 Days Before Due Date </option>
                        <option value="reminder2" {{ request('reminder')=='reminder2' ? 'selected' : '' }}> Due Today Reminder </option>
                        <option value="reminder3" {{ request('reminder')=='reminder3' ? 'selected' : '' }}> Overdue by 5 Days </option>
                    </select>
            </div>
        </div>

        <div class="filter-input-field">
            <select id="status" class="filter-select" style="padding: 9px 12px; ">

                <option value="">All Status</option>

                <option value="sent"
                {{ request('status')=='sent'?'selected':'' }}>
                Sent
                </option>

                <option value="failed"
                {{ request('status')=='failed'?'selected':'' }}>
                Failed
                </option>

            </select>
        </div>

        <div class="filter-input-field">
            <select id="month" name="month" class="filter-select" style="height: 38px;">
                @for($i = 1; $i <= 12; $i++)
                    <option value="{{ $i }}"
                        {{ request('month', now()->month) == $i ? 'selected' : '' }}>
                        {{ \Carbon\Carbon::create()->month($i)->format('F') }}
                    </option>
                @endfor
            </select>
        </div>

        <div class="filter-input-field">
            <input type="date" id="from_date" value="{{ request('from_date') }}" style="padding: 9px 12px;" class="filter-input" >
        </div>

        <div class="filter-input-field">
            <input type="date" id="to_date" value="{{ request('to_date') }}" style="padding: 9px 12px;" class="filter-input" >
        </div>
    </div>
    <div class="notification-history-filter-btn">
        <button   id="resetFilter" class="btn btn-outline btn-sm" style="padding: 10px 12px;">Reset</button>
    </div>
  </div>
  <div class="d-flex gap-3 mb-3" style="margin:15px 0;"> 
     <span class="badge badge-secondary">
        Total : {{ $totalCount }}
    </span>  
    <span class="badge badge-green">
        Sent : {{ $sentCount }}
    </span>
     <span class="badge badge-red">
        Failed : {{ $failedCount }}
    </span> 
  </div>
    <div id="tableData">
        <div class="card card-02" style="padding:0;overflow:hidden">
            <div class="tbl-wrap">
            <table class="recoverylog-table">
                <thead>
                <tr>
                    <th style="padding-left:20px">Date / Time</th>
                    <th>Customer</th>
                    <th>EMI Amount</th>
                    <th>Type</th>
                    <th>Send To</th>
                    <th>WhatsApp Type</th>
                    <th>Status</th>
                    <th style="padding-right:16px">Notification Type</th>

                </tr>
                </thead>
                <tbody id="log-tbody">
                    @forelse($logs as $log)
                <tr>
                   
                    <td data-label="Date/Time" style="padding-left:20px">
                        <div class="date-time-box">
                            <div>{{ $log->created_at->format('d M Y') }}</div>
                            <div style="font-size:11px;color:#6b7280;">
                                {{ $log->created_at->format('h:i:s A') }}
                            </div>
                        </div>
                    </td>
                    
                    
                    <td data-label="Customer">
                    <div class="customer-name">
                        <div style="font-weight:600;font-size:13px">{{ $log->customer_name ?? '-' }}</div>
                        <div style="font-size:11px;color:var(--muted);font-family:var(--mono)">{{ $log->mobile ?? '-' }}</div>
                        <div style="font-size:11px;color:var(--muted)">{{ $log->email ?? '-' }}</div>
                    </div>
                    </td>
                    <td data-label="EMI Amount" class="mono" style="font-size:13px">{{ number_format($log->emi_amount ?? 0,2) }}</td>
                    <td data-label="Type"><span class="badge badge-green">{{ $log->type ?? '-' }}</span></td>
                    <td data-label="Send To" class="mono">{{ $log->send_to ?? '-' }}</td>
                    <td data-label="WhatsApp Type"><span class="badge badge-gray">{{ $log->whatsapp_type ?? '-' }}</span></td>
                    {{-- <td data-label="Status"><span class="badge badge-blue"> {{ $log->status ?? '-' }}</span></td> --}}
                    <td data-label="Status">
                    @if($log->status == 'sent')
                        <span class="badge badge-green">Sent</span>
                    @elseif($log->status == 'failed')
                        <span class="badge badge-red">Failed</span>
                    @else
                        <span class="badge badge-blue">{{ $log->status ?? '-' }}</span>
                    @endif
                </td>
                    <td data-label="Notification" class="notification-table-box">
                        <span class="badge badge-blue"> {{ $log->notification_type ?? '-' }}</span>
                    </td>

                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center py-4">
                        No Notification History Found.
                    </td>
                </tr>
                @endforelse
                </tbody>
            </table>
            </div>
           
             <div style="padding:12px 20px;border-top:1px solid var(--border);display:flex;justify-content:space-between;font-size:13px;color:var(--muted) class="pagination-section">
               @include('common.pagination.admin_pagination', ['pageData' => $logs])   
            </div>
        </div>
    </div>
</div>
</div>
 

@endsection

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
 <script>

  $(function () {

    function applyFilter(){

        let url = "{{ route('superadmin.fsr.sendlog') }}";

        url += "?search="+$('#search').val();

        url += "&status="+$('#status').val();

        url += "&month="+$('#month').val();

        url += "&from_date="+$('#from_date').val();

        url += "&to_date="+$('#to_date').val();

        url += "&reminder="+$('#reminder').val();

        window.location = url;

    }

    $('#search').keyup(function(){

        applyFilter();

    });

    $('#status').change(function(){

        applyFilter();

    });

    $('#month').change(function(){

        applyFilter();

    });

    $('#from_date').change(function(){

        applyFilter();

    });

    $('#to_date').change(function(){

        applyFilter();

    });

    $('#reminder').change(function () {
        applyFilter();
    });

    $('#resetFilter').click(function () {

        window.location = "{{ route('superadmin.fsr.sendlog') }}";

    });

});



$('#resetFilter').click(function () {

    $('#search').val('');
    $('#status').val('');
    $('#from_date').val('');
    $('#to_date').val('');
    $('#month').val('{{ now()->month }}');
    $('#reminder').val('');

    window.location = "{{ route('superadmin.fsr.sendlog') }}";

});

</script>

