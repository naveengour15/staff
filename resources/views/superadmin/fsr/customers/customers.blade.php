@extends('superadmin.fsr.layouts.template')
@section('content')

<style>
    /* Existing styles same rahenge */
    .fsr-customer-search-box{
        width: 100%;
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 10px;
    }

    .fsr-customer-search-filter-box{
      display: flex;
      gap: 10px;
      align-items: flex-end;
      flex-wrap: wrap;
      justify-content: end;
    }

    .fsr-customer-filter-btn{
      display: flex;
      gap: 10px;
    }

    .customer-field {
        display: flex;
        flex-direction: column;
        gap: 5px;
    }

    .customer-field label {
        font-size: 10.5px;
        font-weight: 700;
        color: var(--muted);
        text-transform: uppercase;
        letter-spacing: 0.4px;
    }

    .customer-field input,select{
      border: 1.5px solid var(--border);
      border-radius: 7px;
      padding: 9px 12px;
      font-family: 'DM Sans', sans-serif;
      font-size: 13px;
      background: var(--w);
      transition: all 0.15s;
      outline: none;
      width: 100%;
    }

    .fsr-customers-table-box{
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    @media (max-width: 1199px){
       .fsr-customer-search-box{
        grid-template-columns: repeat(3, 1fr);
       }
    }

    @media (max-width:991px){
        .card-02{
          background: transparent;
          box-shadow: none;
          border: none;
        }
        .fsr-customers-table-box {
          overflow-x: visible !important;
        }

        .fsr-customers-table-wrapper thead{
            display:none;
        }

        .text-end{
            text-align: end;
        }

        .fsr-customers-table-wrapper,
        .fsr-customers-table-wrapper tbody,
        .fsr-customers-table-wrapper tr,
        .fsr-customers-table-wrapper td{
            display:block;
            width:100%;
        }

        .fsr-customers-table-wrapper tr{
            border:1px solid #e5e7eb;
            border-radius:12px;
            padding:12px;
            margin-bottom:12px;
            background:#fff;
        }

        .fsr-customers-table-wrapper td{
            display:flex;
            justify-content:space-between;
            gap:10px;
            padding:6px 0 !important;
            border:none;
        }

        .fsr-customers-table-wrapper td::before{
            content:attr(data-label);
            font-weight:600;
            color:#666;
        }

        .fsr-customers-table-wrapper td:last-child{
            border-top:1px solid #eee;
            margin-top:8px;
            padding-top:10px !important;
        }

        .fsr-customer-search-filter-box{
            flex-direction: column;
        }

        .fsr-customer-search-box{
            grid-template-columns: repeat(2, 1fr);
        }
    }

    .reminder-status {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 24px;
        height: 24px;
        border-radius: 50%;
        font-size: 12px;
        font-weight: 600;
    }

    .reminder-status {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 24px;
      height: 24px;
      border-radius: 50%;
      font-size: 12px;
      font-weight: 600;
      cursor: help;
  }

  /* Sent - Green with checkmark */
  .reminder-sent {
      background: #10b981;
      color: white;
  }

  /* Failed - Red with cross */
  .reminder-failed {
      background: #ef4444;
      color: white;
      font-size: 14px;
  }

  /* Pending - Gray */
  .reminder-pending {
      background: #e5e7eb;
      color: #9ca3af;
  }

  /* Not Sent - Light Gray */
  .reminder-not-sent {
      background: #f3f4f6;
      color: #d1d5db;
  }

    /* Modal Styles */
    .custom-modal-overlay {
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.6);
        z-index: 99999;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 20px;
    }

    .custom-modal-box {
        background: #fff;
        border-radius: 12px;
        width: 100%;
        max-width: 600px;
        max-height: 90vh;
        overflow-y: auto;
    }

    .modal-header-custom {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 16px 20px;
        border-bottom: 1px solid #e5e7eb;
    }

    .modal-body-custom {
        padding: 20px;
    }

    .modal-footer-custom {
        padding: 16px 20px;
        border-top: 1px solid #e5e7eb;
        display: flex;
        justify-content: flex-end;
    }

    .close-btn {
        background: none;
        border: none;
        font-size: 24px;
        cursor: pointer;
        color: #666;
    }

    /* Reminder Cards */
    .reminder-cards {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 12px;
        margin-top: 16px;
    }

    .reminder-card {
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        padding: 12px;
        background: #f9fafb;
    }

    .reminder-card-title {
        font-size: 12px;
        font-weight: 700;
        color: #374151;
        margin-bottom: 8px;
        text-transform: uppercase;
    }

    .reminder-card-content {
        font-size: 11px;
        color: #6b7280;
    }

    .reminder-card-content .sent {
        color: #059669;
        font-weight: 600;
    }

    .reminder-card-content .not-sent {
        color: #9ca3af;
        font-style: italic;
    }

    @media (max-width: 575px) {
        .reminder-cards {
            grid-template-columns: 1fr;
        }

        .icon-btn-box{
          height: 30px;
          width: 30px;
          justify-content: center;
          align-items: center;
          display: flex;
          padding: 0px;
        }

       .add-text-box{
          display: none;
        }
        .content {
            padding: 16px;
        }
        .fsr-customer-search-box{
            grid-template-columns: 1fr;
        }
        .fsr-customer-filter-btn{
            width: 100%;
        }
        .fsr-customer-filter-btn .btn{
            width: 50%;
            justify-content: center;
        }
    }
</style>

<div class="topbar">
  <!-- Mobile Hamburger -->
  <button class="btn btn-icon menu-toggle" onclick="openSidebar()">
       ☰
  </button>
  <span class="topbar-title">Customers</span>
  <div class="topbar-actions">
    <button class="btn icon-btn-box wa-btn" onclick="window.location='{{ url('/superadmin') }}'">
      <svg width="14" height="14" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
        <path d="M22 11H4.414l5.293-5.293a1 1 0 1 0-1.414-1.414l-7 7a1 1 0 0 0 0 1.414l7 7a1 1 0 0 0 1.414-1.414L4.414 13H22a1 1 0 0 0 0-2z" fill="#ffffff"></path>
      </svg>
      <span class="add-text-box">Back to Chaloonline</span>
    </button>
  </div>
</div>

<div class="content">

  
  {{-- *****************box today  3 day before 5 day over due  total 3 card box start************** --}}
  {{-- <div class="stats-grid">
    <div class="stat-card orange">
      <div class="stat-label">3 Days Before Due Date</div>
      <div class="stat-value orange">{{ $threedaybeforeCustomersTotal }}</div>
      <div class="stat-sub">Amount - ₹{{ number_format($threedaybeforeCustomersTotalEmiAmount ?? 0, 0) }}</div>
    </div>
    <div class="stat-card green">
      <div class="stat-label">Due Today Reminder</div>
      <div class="stat-value green">{{ $todaytotalCustomersTotal }}</div>
      <div class="stat-sub">Amount - ₹{{ number_format($todaytotalCustomersTotalEmiAmount ?? 0, 0) }}</div>
    </div>
    <div class="stat-card red">
      <div class="stat-label">5 Days Overdue</div>
      <div class="stat-value red">{{ $fiveDayOverdueCustomersTotal }}</div>
      <div class="stat-sub">Amount - ₹{{ number_format($fiveDayOverdueCustomersTotalEmiAmount ?? 0, 0) }}</div>  
    </div>
    
    <div class="stat-card blue">
      <div class="stat-label">Total Customers</div>
      <div class="stat-value blue">{{ $totalCustomers }}</div>
      <div class="stat-sub">Amount - ₹{{ $totalEmiAmount }}</div>
    </div>
  </div> --}}
  {{-- *****************box today  3 day before 5 day over due  total 3 card box end**************** --}}
  {{-- Filter Card --}}
  <div class="performance-card" style="margin-bottom: 25px; border-radius:12px; padding: 20px; background: #fff;">
    <form method="GET" action="{{ url()->current() }}">
      <div class="fsr-customer-search-filter-box">
        <div class="fsr-customer-search-box">
           <div class="customer-field">
            <label class="lbl">Search</label>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search name or mobile...">
          </div>

          <div class="customer-field">
            <label class="lbl">Reminder Status</label>
            <select name="reminder" class="form-control">
              <option value="">All</option>
              <option value="pending" {{ request('reminder') == 'pending' ? 'selected' : '' }}>Pending (No Reminder)</option>
              <option value="reminder1" {{ request('reminder') == 'reminder1' ? 'selected' : '' }}>3 Days Before Due Date</option>
              <option value="reminder2" {{ request('reminder') == 'reminder2' ? 'selected' : '' }}>Due Today Reminder</option>
              <option value="reminder3" {{ request('reminder') == 'reminder3' ? 'selected' : '' }}>Overdue by 5 Days</option>
              <option value="allsend" {{ request('reminder') == 'allsend' ? 'selected' : '' }}>All Sent Reminders</option>
            </select>
          </div>

          <div class="customer-field">
            <label class="lbl">EMI Date From</label>
            <input type="date" name="emi_date_from" value="{{ request('emi_date_from') }}">
          </div>

          <div class="customer-field">
            <label class="lbl">EMI Date To</label>
            <input type="date" name="emi_date_to" value="{{ request('emi_date_to') }}">
          </div>

          <div class="customer-field">
            <label class="lbl">EMI Month</label>
            <select name="emi_month" class="form-control">
              <option value="">All Months</option>
              @php
                $months = [
                  '01' => 'January', '02' => 'February', '03' => 'March',
                  '04' => 'April', '05' => 'May', '06' => 'June',
                  '07' => 'July', '08' => 'August', '09' => 'September',
                  '10' => 'October', '11' => 'November', '12' => 'December'
                ];
              @endphp
              @foreach($months as $num => $name)
                <option value="{{ $num }}" {{ request('emi_month') == $num ? 'selected' : '' }}>{{ $name }}</option>
              @endforeach
            </select>
          </div>

          <div class="customer-field">
            <label class="lbl">EMI Year</label>
            <select name="emi_year" class="form-control">
              <option value="">All Years</option>
              @php
                $currentYear = date('Y');
                $startYear = 2025;
                $endYear = $currentYear + 1;
              @endphp
              @for($year = $startYear; $year <= $endYear; $year++)
                <option value="{{ $year }}" {{ request('emi_year') == $year ? 'selected' : '' }}>{{ $year }}</option>
              @endfor
            </select>
          </div>

          <div class="customer-field">
            <label class="lbl">Reminder Date</label>
            <select name="reminder_date" class="form-control">
              <option value="">All</option>
              <option value="reminder1" {{ request('reminder_date') == 'reminder1' ? 'selected' : '' }}>3 Days Before Due Date</option>
              <option value="reminder2" {{ request('reminder_date') == 'reminder2' ? 'selected' : '' }}>Due Today Reminder</option>
              <option value="reminder3" {{ request('reminder_date') == 'reminder3' ? 'selected' : '' }}>Overdue by 5 Days</option>
              <option value="all_message_send" {{ request('reminder_date') == 'all_message_send' ? 'selected' : '' }}>All Messages Sent</option>
            </select>
          </div>
        </div>
        <div class="fsr-customer-filter-btn">
          <button type="submit" class="btn btn-primary" style="height: 39px;">🔍 Filter</button>
          <a href="{{ url()->current() }}" class="btn btn-outline" style="height: 39px; text-decoration: none;">🧹 Reset</a>
        </div>
      </div>
    </form>
  </div>

  {{-- Customers Table --}}
   <div class="d-flex gap-3 mb-3" style="margin:15px 0;"> 
     
    <span class="badge badge-blue">
       Customers - {{ $totalCustomers }}
    </span>
     <span class="badge badge-green">
        Amount - ₹{{ number_format($totalEmiAmount, 0) }}
    </span> 
  </div>
  <div class="card card-02" style="padding:0;overflow:hidden">
    <div class="tbl-wrap fsr-customers-table-box">
      <table class="fsr-customers-table-wrapper">
        <thead>
          <tr>
            <th style="padding-left:20px">No</th>
            <th>Customer</th>
            <th>Contact</th>
            <th>IMEI</th>
            <th>EMI Amount</th>
            <th>EMI Date</th>
            <th>Reminders</th>
            <th>Status</th>
            <th>Details</th>
          </tr>
        </thead>
        <tbody>
          @forelse($customers as $customer)
          <tr>
            <td style="padding-left:20px">{{ $customers->firstItem() + $loop->index }}</td>
            <td data-label="Customer">
             <div class="text-end">
                <div style="font-weight:600;">{{ $customer->customer_name }}</div>
                <div style="font-size:11px;color:#666;">ID: {{ $customer->customer_id }}</div>
              </div>
            </td>
            <td data-label="Contact">
            <div class="text-end">
                <div style="font-size:13px;">{{ $customer->mobile ?? '—' }}</div>
                <div style="font-size:11px;color:#666;">{{ $customer->email ?? '—' }}</div>
              </div>
            </td>
            <td data-label="IMEI">
              <div class="text-end" style="font-family:monospace;font-size:11px;">
                @if($customer->imei1)
                  <div>IMEI 1: {{ $customer->imei1 }}</div>
                @endif
                @if($customer->imei2)
                  <div>IMEI 2: {{ $customer->imei2 }}</div>
                @endif
                @if(!$customer->imei1 && !$customer->imei2)
                  —
                @endif
              </>
            </td>
            <td data-label="EMI Amount">
              <span style="font-weight:600;color:#059669;">₹{{ number_format($customer->emi_amount ?? 0, 0) }}</span>
            </td>
            <td data-label="EMI Date">
               <div class="text-end">
                @if($customer->emi_date)
                  <div style="font-size:13px;">{{ \Carbon\Carbon::parse($customer->emi_date)->format('d M Y') }}</div>
                  <div style="font-size:11px;color:#666;">{{ \Carbon\Carbon::parse($customer->emi_date)->diffForHumans() }}</div>
                @else
                  —
                @endif
              </div>
            </td>
            {{-- <td data-label="Reminders">
              <div style="display:flex;gap:6px;align-items:center;">
                <span class="reminder-status {{ $customer->reminder_1 == 1 ? 'reminder-sent' : 'reminder-pending' }}">
                  {{ $customer->reminder_1 == 1 ? '✓' : '1' }}
                </span>
                <span class="reminder-status {{ $customer->reminder_2 == 1 ? 'reminder-sent' : 'reminder-pending' }}">
                  {{ $customer->reminder_2 == 1 ? '✓' : '2' }}
                </span>
                <span class="reminder-status {{ $customer->reminder_3 == 1 ? 'reminder-sent' : 'reminder-pending' }}">
                  {{ $customer->reminder_3 == 1 ? '✓' : '3' }}
                </span>
              </div>
              <div style="font-size:11px;color:#666;margin-top:4px;">
                @php
                  $reminderCount = ($customer->reminder_1 == 1 ? 1 : 0) + 
                                  ($customer->reminder_2 == 1 ? 1 : 0) + 
                                  ($customer->reminder_3 == 1 ? 1 : 0);
                @endphp
                {{ $reminderCount }}/3 Sent
              </div>
            </td> --}}

            <td data-label="Reminders">
              <div class="text-end">
              <div style="display:flex;gap:6px;align-items:center;">
                {{-- Reminder 1 --}}
                @if($customer->notif1)
                  @if($customer->notif1->status === 'sent')
                    <span class="reminder-status reminder-sent" title="Sent: {{ $customer->notif1->created_at }}">✓</span>
                  @elseif($customer->notif1->status === 'failed')
                    <span class="reminder-status reminder-failed" title="Failed: {{ $customer->notif1->created_at }}">✗</span>
                  @else
                    <span class="reminder-status reminder-pending" title="Pending">1</span>
                  @endif
                @else
                  <span class="reminder-status reminder-not-sent" title="Not Sent">1</span>
                @endif

                {{-- Reminder 2 --}}
                @if($customer->notif2)
                  @if($customer->notif2->status === 'sent')
                    <span class="reminder-status reminder-sent" title="Sent: {{ $customer->notif2->created_at }}">✓</span>
                  @elseif($customer->notif2->status === 'failed')
                    <span class="reminder-status reminder-failed" title="Failed: {{ $customer->notif2->created_at }}">✗</span>
                  @else
                    <span class="reminder-status reminder-pending" title="Pending">2</span>
                  @endif
                @else
                  <span class="reminder-status reminder-not-sent" title="Not Sent">2</span>
                @endif

                {{-- Reminder 3 --}}
                @if($customer->notif3)
                  @if($customer->notif3->status === 'sent')
                    <span class="reminder-status reminder-sent" title="Sent: {{ $customer->notif3->created_at }}">✓</span>
                  @elseif($customer->notif3->status === 'failed')
                    <span class="reminder-status reminder-failed" title="Failed: {{ $customer->notif3->created_at }}">✗</span>
                  @else
                    <span class="reminder-status reminder-pending" title="Pending">3</span>
                  @endif
                @else
                  <span class="reminder-status reminder-not-sent" title="Not Sent">3</span>
                @endif
              </div>
              
              <div style="font-size:11px;color:#666;margin-top:4px;">
                @php
                  $sentCount = 0;
                  if($customer->notif1 && $customer->notif1->status === 'sent') $sentCount++;
                  if($customer->notif2 && $customer->notif2->status === 'sent') $sentCount++;
                  if($customer->notif3 && $customer->notif3->status === 'sent') $sentCount++;
                @endphp
                {{ $sentCount }}/3 Sent
              </div>
            </div>
            </td>
            <td data-label="Status">
              @php
                $statusClass = $customer->emi_status === 'confirmed' ? 'badge-green' : 'badge-yellow';
              @endphp
              <span class="badge {{ $statusClass }}">{{ ucfirst($customer->emi_status ?? 'pending') }}</span>
            </td>
            <td data-label="Actions">
              <button class="btn btn-outline btn-sm" onclick="openNotificationModal({{ $customer->id }})">
                View Details
              </button>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="9" style="text-align:center;padding:40px;color:#666;">No customers found.</td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <br>
  <div class="pagination-section">
    @include('common.pagination.admin_pagination', ['pageData' => $customers])
  </div>
</div>

{{-- Simple Notification Modal --}}
{{-- Notification Modal - All Entries Table --}}
<div id="notificationModal" class="custom-modal-overlay" style="display:none;">
  <div class="custom-modal-box" style="max-width:1000px;">
    
    <div class="modal-header-custom">
      <div>
        <h3 style="margin:0;font-size:16px;">🔔 Notification History</h3>
        <p id="modalCustomerInfo" style="margin:4px 0 0 0;font-size:12px;color:#666;">—</p>
      </div>
      <button type="button" class="close-btn" onclick="closeNotificationModal()">×</button>
    </div>

    <div class="modal-body-custom">
      
      {{-- Customer Info Box --}}
      <div style="margin-bottom:16px;padding:12px;background:#f9fafb;border-radius:8px;border:1px solid #e5e7eb;">
        <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:12px;">
          <div>
            <div style="font-size:10px;color:#6b7280;font-weight:600;text-transform:uppercase;">Name</div>
            <div style="font-size:13px;font-weight:600;margin-top:2px;" id="modalCustomerName">—</div>
          </div>
          <div>
            <div style="font-size:10px;color:#6b7280;font-weight:600;text-transform:uppercase;">Mobile</div>
            <div style="font-size:13px;margin-top:2px;" id="modalCustomerMobile">—</div>
          </div>
          <div>
            <div style="font-size:10px;color:#6b7280;font-weight:600;text-transform:uppercase;">EMI Amount</div>
            <div style="font-size:13px;font-weight:600;color:#059669;margin-top:2px;" id="modalEmiAmount">—</div>
          </div>
          <div>
            <div style="font-size:10px;color:#6b7280;font-weight:600;text-transform:uppercase;">EMI Date</div>
            <div style="font-size:13px;margin-top:2px;" id="modalEmiDate">—</div>
          </div>
        </div>
      </div>

      {{-- Stats Cards --}}
      <div id="statsCardsContainer" style="display:none;margin-bottom:16px;">
        <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:10px;">
          <div style="padding:10px;background:#f0f9ff;border-radius:8px;border:1px solid #bae6fd;">
            <div style="font-size:10px;color:#0369a1;font-weight:600;text-transform:uppercase;">Total</div>
            <div style="font-size:18px;font-weight:700;color:#0369a1;margin-top:2px;" id="statTotal">0</div>
          </div>
          <div style="padding:10px;background:#f0fdf4;border-radius:8px;border:1px solid #bbf7d0;">
            <div style="font-size:10px;color:#15803d;font-weight:600;text-transform:uppercase;">Before Due</div>
            <div style="font-size:18px;font-weight:700;color:#15803d;margin-top:2px;" id="statReminder1">0</div>
          </div>
          <div style="padding:10px;background:#fefce8;border-radius:8px;border:1px solid #fef08a;">
            <div style="font-size:10px;color:#a16207;font-weight:600;text-transform:uppercase;">Due Today</div>
            <div style="font-size:18px;font-weight:700;color:#a16207;margin-top:2px;" id="statReminder2">0</div>
          </div>
          <div style="padding:10px;background:#fef2f2;border-radius:8px;border:1px solid #fecaca;">
            <div style="font-size:10px;color:#b91c1c;font-weight:600;text-transform:uppercase;">Overdue 5 Days</div>
            <div style="font-size:18px;font-weight:700;color:#b91c1c;margin-top:2px;" id="statReminder3">0</div>
          </div>
        </div>
      </div>

      {{-- Loading State --}}
      <div id="notificationLoading" style="text-align:center;padding:30px;color:#666;">
        <div style="font-size:14px;">Loading notifications...</div>
      </div>

      {{-- Notifications Table - All Entries --}}
      <div id="notificationTableContainer" style="display:none;">
        <div style="overflow-x:auto;">
          <table class="notification-table-simple">
            <thead>
              <tr>
                <th style="width:40px;">#</th>
                <th>Reminder Type</th>
                <th>Status</th>
                <th>Channel</th>
                <th>Sent To</th>
                <th>Title</th>
                <th>Sent Date & Time</th>
              </tr>
            </thead>
            <tbody id="notificationTableBody">
              <!-- Dynamic rows -->
            </tbody>
          </table>
        </div>
        
        <div id="noNotifications" style="display:none;text-align:center;padding:40px;color:#666;">
          <div style="font-size:40px;margin-bottom:10px;">📭</div>
          <div style="font-size:14px;">No notifications sent yet.</div>
        </div>
      </div>

    </div>

    <div class="modal-footer-custom">
      <button type="button" class="btn btn-outline" onclick="closeNotificationModal()">Close</button>
    </div>

  </div>
</div>

<script>
function openNotificationModal(customerId) {
    const modal = document.getElementById('notificationModal');
    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
    
    // Reset states
    document.getElementById('notificationLoading').style.display = 'block';
    document.getElementById('notificationTableContainer').style.display = 'none';
    document.getElementById('statsCardsContainer').style.display = 'none';
    document.getElementById('noNotifications').style.display = 'none';
    document.getElementById('notificationTableBody').innerHTML = '';
    
    // Fetch data
    fetch(`{{ route('superadmin.fsr.customers.notifications', ':customerId') }}`.replace(':customerId', customerId))
    .then(response => response.json())
    .then(data => {
        document.getElementById('notificationLoading').style.display = 'none';
        
        if (data.success) {
            // Customer info
            document.getElementById('modalCustomerInfo').textContent = 
                `${data.customer.customer_name} | ${data.customer.mobile}`;
            document.getElementById('modalCustomerName').textContent = data.customer.customer_name;
            document.getElementById('modalCustomerMobile').textContent = data.customer.mobile;
            document.getElementById('modalEmiAmount').textContent = 
                data.customer.emi_amount ? '₹' + parseFloat(data.customer.emi_amount).toLocaleString('en-IN') : '—';
            document.getElementById('modalEmiDate').textContent = 
                data.customer.emi_date ? formatDate(data.customer.emi_date) : '—';
            
            // Stats
            document.getElementById('statTotal').textContent = data.stats.total;
            document.getElementById('statReminder1').textContent = data.stats.reminder1_count;
            document.getElementById('statReminder2').textContent = data.stats.reminder2_count;
            document.getElementById('statReminder3').textContent = data.stats.reminder3_count;
            document.getElementById('statsCardsContainer').style.display = 'block';
            
            // Table populate karein
            if (data.notifications.length === 0) {
                document.getElementById('noNotifications').style.display = 'block';
            } else {
                populateNotificationTable(data.notifications);
            }
            
            document.getElementById('notificationTableContainer').style.display = 'block';
        }
    })
    .catch(error => {
        console.error('Error:', error);
        document.getElementById('notificationLoading').innerHTML = 'Error loading data';
    });
}

function populateNotificationTable(notifications) {
    const tbody = document.getElementById('notificationTableBody');
    tbody.innerHTML = '';
    
    notifications.forEach((notif, index) => {
        const row = document.createElement('tr');
        
        // Status badge
        let statusBadge = '';
        if (notif.status === 'sent') {
            statusBadge = '<span style="color:#198754;font-weight:600;">✓ Sent</span>';
        } else if (notif.status === 'failed') {
            statusBadge = '<span style="color:#dc3545;font-weight:600;">✗ Failed</span>';
        } else {
            statusBadge = '<span style="color:#ffc107;font-weight:600;">' + (notif.status || 'Pending') + '</span>';
        }
        
        // Reminder type badge
        let reminderBadge = '';
        if (notif.reminder_number === 1) {
            reminderBadge = '<span class="reminder-badge reminder-badge-1">3 Days Before Due Date</span>';
        } else if (notif.reminder_number === 2) {
            reminderBadge = '<span class="reminder-badge reminder-badge-2">Due Today Reminder</span>';
        } else if (notif.reminder_number === 3) {
            reminderBadge = '<span class="reminder-badge reminder-badge-3">Overdue by 5 Days</span>';
        } else {
            reminderBadge = '<span class="reminder-badge">Unknown</span>';
        }
        
        // Channel badge
        let channelBadge = '<span class="channel-badge">' + (notif.type || '—') + '</span>';
        
        // Title (truncate if too long)
        let title = notif.title || '—';
        if (title.length > 30) {
            title = title.substring(0, 30) + '...';
        }
        
        row.innerHTML = `
            <td style="font-weight:600;color:#6b7280;">${index + 1}</td>
            <td>${reminderBadge}</td>
            <td>${statusBadge}</td>
            <td>${channelBadge}</td>
            <td style="font-family:monospace;font-size:11px;">${notif.send_to || '—'}</td>
            <td style="font-size:11px;" title="${notif.title || ''}">${title}</td>
            <td style="font-size:11px;white-space:nowrap;">${notif.created_at ? formatDateTime(notif.created_at) : '—'}</td>
        `;
        
        tbody.appendChild(row);
    });
}

function formatDate(dateString) {
    if (!dateString) return '—';
    const date = new Date(dateString);
    return date.toLocaleDateString('en-IN', { day: '2-digit', month: 'short', year: 'numeric' });
}

function formatDateTime(dateString) {
    if (!dateString) return '—';
    const date = new Date(dateString);
    return date.toLocaleDateString('en-IN', { 
        day: '2-digit', month: 'short', year: 'numeric',
        hour: '2-digit', minute: '2-digit'
    });
}

function closeNotificationModal() {
    document.getElementById('notificationModal').style.display = 'none';
    document.body.style.overflow = 'auto';
}

// Outside click close
document.addEventListener('click', function(e) {
    const modal = document.getElementById('notificationModal');
    if (modal && e.target === modal) closeNotificationModal();
});

// Escape key close
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeNotificationModal();
});
</script>
@endsection