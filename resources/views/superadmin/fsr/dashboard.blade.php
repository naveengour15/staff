@extends('superadmin.fsr.layouts.template')
@section('content')

<style>

  /* .whatsapp-activity-card-box{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:12px;
  } */

  .whatsapp-activity-card-box{
    display:grid;
    grid-template-columns:repeat(5,minmax(0,1fr));
    gap:12px;
}
  @media(max-width:1199px){
    .two-col{
      grid-template-columns: 1fr;
    }
  }

  @media(max-width:991px){
    .stat-value {
      font-size: 22px;
      }
  }

  @media (max-width:991px){

    .fsr-dashboard-table,
    .fsr-dashboard-table thead,
    .fsr-dashboard-table tbody,
    .fsr-dashboard-table tr,
    .fsr-dashboard-table th,
    .fsr-dashboard-table td{
        display:block;
        width:100%;
    }

    .fsr-dashboard-table thead{
        display:none;
    }

    .fsr-dashboard-table tbody tr{
        background:#fff;
        border:1px solid #e5e7eb;
        border-radius:12px;
        padding:14px;
        margin-bottom:15px;
        box-shadow:0 2px 8px rgba(0,0,0,.05);
    }

    .fsr-dashboard-table tbody td{
        display:flex;
        justify-content:space-between;
        align-items:flex-start;
        gap:12px;
        padding:8px 0;
        border:none;
        text-align:right;
    }

    .fsr-dashboard-table tbody td::before{
        content:attr(data-label);
        font-weight:600;
        color:#555;
        min-width:100px;
        text-align:left;
    }

    /* Customer section */
    .fsr-dashboard-table tbody td:first-child{
        display:block;
        text-align:left;
        border-bottom:1px solid #eee;
        padding-bottom:10px;
        margin-bottom:8px;
    }

    .fsr-dashboard-table tbody td:first-child::before{
        display:none;
    }

    /* View button full width */
    .fsr-dashboard-table .btn{
        width:auto;
    }
}

    @media(max-width:575px){
        .whatsapp-activity-card-box{
          grid-template-columns:repeat(2,1fr);
        }
        .bucket-grid {
          grid-template-columns: repeat(2, 1fr);
        } 
        .add-text-box{
          display: none;
        }
        .content {
          padding: 16px;
      }
    }

    @media (max-width:991px){
    .whatsapp-activity-card-box{
        grid-template-columns:repeat(3,1fr);
        }
    }

    @media (max-width:575px){
        .whatsapp-activity-card-box{
            grid-template-columns:repeat(2,1fr);
        }
    }
</style>

  <div class="topbar">
    <span class="topbar-title" id="topbar-title">  FSR Dashboard</span>
    <div class="topbar-actions">
      <button class="btn btn-sm wa-btn" onclick="window.location='{{ url('/superadmin') }}'">
        <svg width="14" height="14"  xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="512" height="512" x="0" y="0" viewBox="0 0 24 24" style="enable-background:new 0 0 512 512" xml:space="preserve" class=""><g><path d="M22 11H4.414l5.293-5.293a1 1 0 1 0-1.414-1.414l-7 7a1 1 0 0 0 0 1.414l7 7a1 1 0 0 0 1.414-1.414L4.414 13H22a1 1 0 0 0 0-2z" fill="#ffffff" opacity="1" data-original="#ffffff"></path></g></svg>
        <span class="add-text-box">Back to Chaloonline</span>
      </button>
     
    </div>
  </div>
  <div class="content" id="content-area">

    <!-- ═══ DASHBOARD VIEW ═══════════════════════════════════════════ -->
    <div class="view" id="view-dashboard"  style="display: block !important;">
<div class="sec-title" style="margin-bottom: 20px;">Total Amount </div>
      <!-- Total -->
      <div class="stats-grid">
        
        <div class="stat-card orange">
          <div class="stat-label">Total Portfolio</div>
          <div class="stat-value orange">₹{{ number_format($totalPortfolio ) }}</div>
          <div class="stat-sub">{{ $activeLoans }} active loans</div>
        </div>
        <div class="stat-card red">
          <div class="stat-label">Total Pending </div>
          <div class="stat-value red">₹{{ number_format($totalPending) }}</div>
          <div class="stat-sub">{{ $totalPendingCount }} pending loans</div>
        </div>
      
        <div class="stat-card green">
          <div class="stat-label">Total Recovered </div>
          <div class="stat-value green">₹{{ number_format($totalRecovered) }}</div>
          <div class="stat-sub">{{ $totalRecoveredCount }} payments received</div>
        </div>
        <div class="stat-card blue">
          <div class="stat-label">Total Recovery Rate</div>
          <div class="stat-value blue">{{ $totalRecoveryRate }}%</div>
          <div class="stat-sub">Target: 80%</div>
        </div>
          </div>
      </div>

      <!-- this month -->
      <div class="sec-title" style="margin-bottom: 20px;">Month Amount </div>
      <div class="stats-grid">
        <div class="stat-card orange">
          <div class="stat-label">Current Month Portfolio</div>
          <div class="stat-value orange">₹{{ number_format($currentMonthPortfolio ) }}</div>
          <div class="stat-sub">{{ $currentMonthActiveLoans  }} active loans</div>
        </div>
        <div class="stat-card red">
          <div class="stat-label">Total Pending (This Month)</div>
          <div class="stat-value red">₹{{ number_format($totalPendingCurrentMonth) }}</div>
          {{-- <div class="stat-sub">↑ ₹1.2L from last month</div> --}}
          <div class="stat-sub">
          @if($isIncreased)
            <span style="color:#ef4444;">↑ ₹{{ number_format(abs($pendingDifference) ) }}</span>
          @elseif($pendingDifference < 0)
            <span style="color:#10b981;">↓ ₹{{ number_format(abs($pendingDifference) ) }}</span>
          @else
            <span>→ Same</span>
          @endif
          from last month
        </div>
        </div>
        <div class="stat-card green">
          <div class="stat-label">Recovered This Month</div>
          <div class="stat-value green">₹{{ number_format($recoveredThisMonth) }}</div>
          <div class="stat-sub">{{ $recoveredThisMonthCount }} payments received</div>
        </div>
        <div class="stat-card blue">
          <div class="stat-label">Current Month Recovery Rate</div>
          <div class="stat-value blue">{{ $currentMonthRecoveryRate }}%</div>
          <div class="stat-sub">Target: 80%</div>
        </div>
      </div>

        <!-- Today-->
      <div class="sec-title" style="margin-bottom: 20px;">Today Amount </div>
      <div class="stats-grid">
        <div class="stat-card orange">
          <div class="stat-label">Today Portfolio</div>
          <div class="stat-value orange">₹{{ number_format($todayPortfolio) }}</div>
          <div class="stat-sub">{{ $todayActiveLoans }} active loans</div>
        </div>
        <div class="stat-card red">
          <div class="stat-label">Total Pending (Today)</div>
          <div class="stat-value red">₹{{ number_format($todayPending) }}</div>
          <div class="stat-sub">{{ $todayPendingCount }} pending loans</div>
        </div>

        <div class="stat-card green">
          <div class="stat-label">Today Recovered </div>
          <div class="stat-value green">₹{{ number_format($todayRecovered ) }}</div>
          <div class="stat-sub">{{ $todayRecoveredCount }} payments received</div>
        </div>
        <div class="stat-card blue">
          <div class="stat-label">Today Recovery Rate</div>
          <div class="stat-value blue">{{ $todayRecoveryRate }}%</div>
          <div class="stat-sub">Target: 80%</div>
        </div>
      </div>
     

      <!-- Overdue Buckets -->
      {{-- <div class="sec-hdr" style="margin-bottom:10px">
        <div class="sec-title">Overdue Buckets</div>
        <button class="btn btn-outline btn-sm" onclick="nav('customers',document.getElementById('sbi-customers'))">View All →</button>
      </div> --}}

     {{-- Total --}}
     {{-- <div class="sec-title">Total</div>
      <div class="bucket-grid">
        <div class="bucket-card" onclick="filterByBucket('current')">
          <div class="bucket-label">Total Current</div>
          <div class="bucket-count" style="color:var(--green)">{{ $totalCurrentCount }}</div>
          <div class="bucket-amt">₹{{ number_format($totalCurrentAmount) }} overdue</div>
        </div>
        <div class="bucket-card" onclick="filterByBucket('due-soon')">
          <div class="bucket-label">Total Due in 3 days</div>
          <div class="bucket-count" style="color:var(--amber)">{{ $totalDueIn3DaysCount }}</div>
          <div class="bucket-amt">₹{{ number_format($totalDueIn3DaysAmount ) }} due</div>
        </div>
        <div class="bucket-card" onclick="filterByBucket('due-soon')">
          <div class="bucket-label">Total Overdue 5 Days</div>
          <div class="bucket-count" style="color:var(--amber)">{{ $totalOverdue5DaysCount}}</div>
          <div class="bucket-amt">₹{{ number_format($totalOverdue5DaysAmount ) }} overdue</div>
        </div>
        <div class="bucket-card" onclick="filterByBucket('overdue-30')">
          <div class="bucket-label">Total 1–30 days OD</div>
          <div class="bucket-count" style="color:var(--brand)">{{ $totalOd1to30Count}}</div>
          <div class="bucket-amt">₹{{ number_format($totalOd1to30Amount ) }} overdue</div>
        </div>
        
        <div class="bucket-card" onclick="filterByBucket('defaulted')">
          <div class="bucket-label">Total Defaulted 30+</div>
          <div class="bucket-count" style="color:#991b1b">{{ $totalDefaulted30Count }}</div>
          <div class="bucket-amt">₹{{ number_format($totalDefaulted30Amount) }} overdue</div>
        </div>
        
      </div> --}}

       {{--Month--}}
        {{-- <div class="sec-title">Month</div>
      <div class="bucket-grid">
        <div class="bucket-card" onclick="filterByBucket('current')">
          <div class="bucket-label">Month Current</div>
          <div class="bucket-count" style="color:var(--green)">{{ $currentMonthCurrentCount }}</div>
          <div class="bucket-amt">₹{{ number_format($currentMonthCurrentAmount ) }} overdue</div>
        </div>
        <div class="bucket-card" onclick="filterByBucket('due-soon')">
          <div class="bucket-label">Month Due in 3 days</div>
          <div class="bucket-count" style="color:var(--amber)">{{ $currentMonthDueIn3DaysCount }}</div>
          <div class="bucket-amt">₹{{ number_format($currentMonthDueIn3DaysAmount ) }} due</div>
        </div>
        <div class="bucket-card" onclick="filterByBucket('due-soon')">
          <div class="bucket-label">Month Overdue 5 Days</div>
          <div class="bucket-count" style="color:var(--amber)">{{ $currentMonthOverdue5DaysCount }}</div>
          <div class="bucket-amt">₹{{ number_format($currentMonthOverdue5DaysAmount ) }} overdue</div>
        </div>
        <div class="bucket-card" onclick="filterByBucket('overdue-30')">
          <div class="bucket-label">Month 1–30 days OD</div>
          <div class="bucket-count" style="color:var(--brand)">{{ $currentMonthOd1to30Count }}</div>
          <div class="bucket-amt">₹{{ number_format($currentMonthOd1to30Amount ) }} overdue</div>
        </div>
        
        <div class="bucket-card" onclick="filterByBucket('defaulted')">
          <div class="bucket-label">Month Defaulted 30+</div>
          <div class="bucket-count" style="color:#991b1b">{{ $currentMonthDefaulted30Count }}</div>
          <div class="bucket-amt">₹{{ number_format($currentMonthDefaulted30Amount) }} overdue</div>
        </div>
        
      </div> --}}

      {{-- Today --}}
   
      {{-- <div class="bucket-grid">
        <div class="bucket-card" onclick="filterByBucket('current')">
          <div class="bucket-label">Current</div>
          <div class="bucket-count" style="color:var(--green)">{{ $currentCount }}</div>
          <div class="bucket-amt">₹{{ number_format($currentAmount / 1000, 1) }}K overdue</div>
        </div>
        <div class="bucket-card" onclick="filterByBucket('due-soon')">
          <div class="bucket-label">Due in 3 days</div>
          <div class="bucket-count" style="color:var(--amber)">{{ $dueIn3DaysCount }}</div>
          <div class="bucket-amt">₹{{ number_format($dueIn3DaysAmount / 1000, 1) }}K due</div>
        </div>
        <div class="bucket-card" onclick="filterByBucket('due-soon')">
          <div class="bucket-label">Overdue 5 Days</div>
          <div class="bucket-count" style="color:var(--amber)">{{ $overdue5DaysCount }}</div>
          <div class="bucket-amt">₹{{ number_format($overdue5DaysAmount / 1000, 1) }}K overdue</div>
        </div>
        <div class="bucket-card" onclick="filterByBucket('overdue-30')">
          <div class="bucket-label">1–30 days OD</div>
          <div class="bucket-count" style="color:var(--brand)">{{ $od1to30Count }}</div>
          <div class="bucket-amt">₹{{ number_format($od1to30Amount / 1000, 1) }}K overdue</div>
        </div>
       
        <div class="bucket-card" onclick="filterByBucket('defaulted')">
          <div class="bucket-label">Defaulted 30+</div>
          <div class="bucket-count" style="color:#991b1b">{{ $defaulted30Count }}</div>
          <div class="bucket-amt">₹{{ number_format($defaulted30Amount / 1000, 1) }}K overdue</div>
        </div>
       
      </div> --}}


      <div class="two-col" style="margin-bottom:20px">
        <!-- Upcoming EMIs -->
        <div class="card">
          <div class="sec-hdr">
            <div class="sec-title">Due in Next 7 Days</div>
            <span class="badge badge-amber">{{ $dueInNext7DaysCount }} customers</span>
          </div>
          <div class="tbl-wrap">
            <table class="fsr-dashboard-table">
              <thead><tr><th>Customer</th><th>Amount</th><th>Due Date</th><th>Action</th></tr></thead>
              <tbody id="upcoming-tbody">
                @forelse($dueInNext7Days as $customer)
                <tr>
                  <td data-label="Customer">
                    <div style="font-weight:600">{{ $customer->customer_name }}</div>
                    <div style="font-size:11px;color:var(--muted);font-family:var(--mono)">{{ $customer->mobile }}</div>
                  </td>
                  <td data-label="Amount" class="mono">₹{{ number_format($customer->emi_amount, 0) }}</td>
                  <td data-label="Due Date">
                    @php
                      $daysDiff = \Carbon\Carbon::parse($customer->emi_date)->diffInDays(\Carbon\Carbon::today());
                      $badgeClass = $daysDiff == 0 ? 'badge-amber' : ($daysDiff <= 3 ? 'badge-amber' : 'badge-blue');
                      $badgeText = $daysDiff == 0 ? 'Today' : ($daysDiff == 1 ? 'Tomorrow' : $daysDiff . ' days');
                    @endphp
                    <span class="badge {{ $badgeClass }}">{{ $badgeText }}</span>
                  </td>
                  <td data-label="Action">
                    <button class="btn btn-outline btn-sm" onclick="openDeviceDetail('{{ $customer->customer_name }}')">View</button>
                  </td>
                </tr>
                @empty
                <tr>
                  <td colspan="4" style="text-align:center;padding:30px;color:var(--muted);">
                    No customers due in next 7 days
                  </td>
                </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>

        <!-- Recent Payments -->
        {{-- <div class="card">
          <div class="sec-hdr">
           
            <div class="sec-title">Recent Send Message</div>
            <button class="btn btn-ghost btn-sm" onclick="nav('log',document.getElementById('sbi-log'))">See all</button>
          </div>
          <div id="recent-pays">
            @forelse($recentPayments as $payment)
            <div class="log-item">
              <div class="log-icon pay">💰</div>
              <div class="log-body">
                <div class="log-title">{{ $payment->customer_name }} — EMI Paid</div>
                <div class="log-meta">{{ \Carbon\Carbon::parse($payment->updated_at)->diffForHumans() }}</div>
              </div>
              <div class="log-amount">₹{{ number_format($payment->emi_amount, 0) }}</div>
            </div>
            @empty
            <div style="text-align:center;padding:30px;color:var(--muted);">
              No recent payments
            </div>
            @endforelse
          </div>
        </div> --}}

        <div class="card">

            <div class="sec-hdr">
                <div class="sec-title">
                    Recent Send Message
                </div>

                <button class="btn btn-ghost btn-sm"
                      onclick="window.location.href='{{ route('superadmin.fsr.sendlog') }}'">
                    See all
                </button>
            </div>

            <div id="recent-notification-list">

                <div style="padding:20px;text-align:center">
                    Loading...
                </div>

            </div>

        </div>
      </div>

      <!-- WhatsApp Activity -->
      <div class="card">
        <div class="sec-hdr" style="flex-wrap: wrap; gap:10px;">
          <div class="sec-title">WhatsApp Activity </div>
          <button class="btn btn-primary btn-sm wa-btn"  onclick="window.location='{{ route('superadmin.fsr.sendlog') }}'">
           View All 
          </button>
        </div>
        <div class="whatsapp-activity-card-box">
     

          <div style="background:#dcfce7;border-radius:8px;padding:14px;text-align:center;">
              <div style="font-size:24px;font-weight:800;font-family:var(--mono);color:#16a34a;">{{ $reminder3DaySent }}</div>
              <div style="font-size:11px;color:#15803d;margin-top:4px;font-weight:600;">All 3-Day Reminders Sent </div>
          </div>
         
          <div style="background:#dcfce7;border-radius:8px;padding:14px;text-align:center;">
            <div style="font-size:24px;font-weight:800;font-family:var(--mono);color:#16a34a;">{{ $dueTodayAlerts }}</div>
            <div style="font-size:11px;color:#15803d;margin-top:4px;font-weight:600">All Due Alerts</div>
          </div>
       
          <div style="background:#dcfce7;border-radius:8px;padding:14px;text-align:center;">
            <div style="font-size:24px;font-weight:800;font-family:var(--mono);color:#16a34a;">{{ $overdue5DaySent }}</div>
            <div style="font-size:11px;color:#15803d;margin-top:4px;font-weight:600">All 5-Day Overdue Sent</div>
          </div>
       
          <div style="background:#dcfce7;border-radius:8px;padding:14px;text-align:center;">
            <div style="font-size:24px;font-weight:800;font-family:var(--mono);color:#16a34a">{{ $finalNoticesSent }}</div>
            <div style="font-size:11px;color:#15803d;margin-top:4px;font-weight:600">Total Sent Messages</div>
          </div>
          <div style="background:var(--red-bg);border-radius:8px;padding:14px;text-align:center">
            <div style="font-size:24px;font-weight:800;font-family:var(--mono);color:var(--red)">{{ $totalFailed }}</div>
            <div style="font-size:11px;color:var(--muted);margin-top:4px;font-weight:600">Total Failed Messages</div>
          </div>
          
        </div>
      </div>
    </div>
  </div>

@endsection

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script>

function timeAgo(dateString){

    const date = new Date(dateString);
    const now = new Date();

    const seconds = Math.floor((now-date)/1000);

    if(seconds < 60)
        return seconds + " sec ago";

    const minutes = Math.floor(seconds/60);

    if(minutes < 60)
        return minutes + " min ago";

    const hours = Math.floor(minutes/60);

    if(hours < 24)
        return hours + " hr ago";

    const days = Math.floor(hours/24);

    return days + " day ago";
}

function loadRecentNotifications(){

   
    $.ajax({

        url:"{{ route('superadmin.fsr.recentNotifications')  }}",

        type:"GET",

        success:function(response){

            let html='';

            if(response.status && response.data.length){

                response.data.forEach(function(item){

                    html += `
                    <div class="log-item">

                        <div class="log-icon pay">
                            📩
                        </div>

                        <div class="log-body">

                            <div class="log-title">
                               ${item.customer ? item.customer.customer_name : 'N/A'} <br>
                                 ${item.send_to}
                               
                            </div>

                            <div class="log-meta">
                                ${item.notification_type.replaceAll('_',' ')}
                                <br>
                                ${timeAgo(item.created_at)}
                            </div>

                        </div>

                        <div class="log-amount">
                            <span style="color:green;font-weight:bold">
                                Sent
                            </span>
                        </div>

                    </div>`;
                });

            }else{

                html=`
                <div style="padding:25px;text-align:center;color:#888">
                    No recent notifications
                </div>`;
            }

            $('#recent-notification-list').html(html);

        },

        error:function(){

            $('#recent-notification-list').html(`
                <div style="padding:25px;text-align:center;color:red">
                    Failed to load notifications.
                </div>
            `);

        }

    });

}

loadRecentNotifications();

setInterval(loadRecentNotifications,3000);

</script>