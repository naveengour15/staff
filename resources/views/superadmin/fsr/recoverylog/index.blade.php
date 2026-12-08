@extends('superadmin.fsr.layouts.template')
@section('content')

<style>
    @media(max-width:991px){
        .recoverylog-table{
          padding:16px;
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
    }
</style>


   <div class="topbar">
    <span class="topbar-title" id="topbar-title">    Recovery Log</span>
    <div class="topbar-actions">
     <!-- <button class="btn btn-outline btn-sm" onclick="nav('customers',document.getElementById('sbi-customers'))">
        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
  Recovery Log
      </button>  -->
       <button class="btn btn-sm wa-btn" onclick="window.location='{{ url('/superadmin') }}'">
           <svg width="14" height="14"  xmlns="http://www.w3.org/2000/svg" version="1.1" xmlns:xlink="http://www.w3.org/1999/xlink" width="512" height="512" x="0" y="0" viewBox="0 0 24 24" style="enable-background:new 0 0 512 512" xml:space="preserve" class=""><g><path d="M22 11H4.414l5.293-5.293a1 1 0 1 0-1.414-1.414l-7 7a1 1 0 0 0 0 1.414l7 7a1 1 0 0 0 1.414-1.414L4.414 13H22a1 1 0 0 0 0-2z" fill="#ffffff" opacity="1" data-original="#ffffff"></path></g></svg>
          <span class="add-text-box">Back to Chaloonline</span>
      </button>
      <button class="btn btn-primary btn-sm" onclick="openModal('m-add-customer')">
        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
        <span class="add-text-box">Add Customer</span>
      </button>
    </div>
  </div>
      <div class="content" id="content-area">
<!-- ═══ RECOVERY LOG VIEW ════════════════════════════════════════ -->
<div class="view" id="view-log"  style="display: block !important;">
  <div class="filter-bar">
    <input class="filter-input" placeholder="🔍 Search customer or note..." style="padding: 10px 12px;flex:1;">
    <select class="filter-select" style="padding: 9px 12px;">
      <option>All Types</option>
      <option>Payment Received</option>
      <option>Partial Payment</option>
      <option>WhatsApp Sent</option>
      <option>Record Updated</option>
    </select>
    <input class="filter-input" type="date" value="2026-05-01" style="padding: 9px 12px;">
    <input class="filter-input" type="date" value="2026-05-16" style="padding: 9px 12px;">
    <button class="btn btn-outline btn-sm" style="padding: 10px 12px;">Export</button>
  </div>

  <div class="card" style="padding:0;overflow:hidden">
    <div class="tbl-wrap">
      <table class="recoverylog-table">
        <thead>
          <tr>
            <th style="padding-left:20px">Date/Time</th>
            <th>Customer</th>
            <th>EMI #</th>
            <th>Type</th>
            <th>Amount</th>
            <th>Payment Mode</th>
            <th>Recorded By</th>
            <th style="padding-right:16px">Note</th>
          </tr>
        </thead>
        <tbody id="log-tbody">
          <tr>
            <td data-label="Date/Time" style="padding-left:20px" class="mono" style="font-size:12px">16 May 14:32</td>
            <td data-label="Customer">
              <div class="customer-name">
                <div style="font-weight:600;font-size:13px">Rajan Mehta</div>
                <div style="font-size:11px;color:var(--muted);font-family:var(--mono)">9826000011</div>
              </div>
            </td>
            <td data-label="EMI #" class="mono" style="font-size:13px">#4</td>
            <td data-label="Type"><span class="badge badge-green">Full Payment</span></td>
            <td data-label="Amount" class="mono" style="font-weight:700;color:var(--green)">₹2,100</td>
            <td data-label="Payment Mode"><span class="badge badge-blue">UPI</span></td>
            <td data-label="Recorded By" style="font-size:13px">Shivani</td>
            <td data-label="Note" style="font-size:12px;color:var(--muted)"><span class="text-note"> Paid via PhonePe</span></td></tr>
          <tr>
            <td data-label="Date/Time" style="padding-left:20px" class="mono" style="font-size:12px">16 May 13:15</td>
            <td data-label="Customer">
                <div class="customer-name">
                  <div style="font-weight:600;font-size:13px">Kavita Joshi</div>
                  <div style="font-size:11px;color:var(--muted);font-family:var(--mono)">9754000012</div>
                </div>
            </td>
            <td data-label="EMI #" class="mono" style="font-size:13px">#2</td>
            <td data-label="Type"><span class="badge badge-amber">Partial</span></td>
            <td data-label="Amount" class="mono" style="font-weight:700;color:var(--amber)">₹1,000</td>
            <td data-label="Payment Mode"><span class="badge badge-gray">Cash</span></td>
            <td data-label="Recorded By" style="font-size:13px">Radhika</td>
            <td data-label="Note" style="font-size:12px;color:var(--muted)"><span class="text-note">Remaining ₹850 promised by 20th</span></td></tr>
          <tr>
            <td data-label="Date/Time" style="padding-left:20px" class="mono" style="font-size:12px">16 May 11:00</td>
            <td data-label="Customer">
              <div class="customer-name">
                <div style="font-weight:600;font-size:13px">Deepak Singh</div>
                <div style="font-size:11px;color:var(--muted);font-family:var(--mono)">9303000013</div>
              </div>
            </td>
            <td data-label="EMI #" class="mono" style="font-size:13px">#6</td>
            <td data-label="Type"><span class="badge badge-green">Full Payment</span></td>
            <td data-label="Amount" class="mono" style="font-weight:700;color:var(--green)">₹3,500</td>
            <td data-label="Payment Mode"><span class="badge badge-blue">Bank Transfer</span></td>
            <td data-label="Recorded By" style="font-size:13px">Nikita</td>
            <td data-label="Note" style="font-size:12px;color:var(--muted)"><span class="text-note">NEFT from SBI</span></td></tr>

          <tr>
            <td data-label="Date/Time" style="padding-left:20px" class="mono" style="font-size:12px">15 May 16:45</td>
            <td data-label="Customer">
              <div class="customer-name">
                <div style="font-weight:600;font-size:13px">Suman Yadav</div>
                <div style="font-size:11px;color:var(--muted);font-family:var(--mono)">9981000014</div>
              </div>
            </td>
            <td data-label="EMI #" class="mono" style="font-size:13px">#1</td>
            <td data-label="Type"><span class="badge badge-green">Full Payment</span></td>
            <td data-label="Amount" class="mono" style="font-weight:700;color:var(--green)">₹1,850</td>
            <td data-label="Payment Mode"><span class="badge badge-blue">UPI</span></td>
            <td data-label="Recorded By" style="font-size:13px">Smita</td>
            <td data-label="Note" style="font-size:12px;color:var(--muted)">—</td></tr>
          <tr>
            <td data-label="Date/Time" style="padding-left:20px" class="mono" style="font-size:12px">15 May 14:00</td>
            <td data-label="Customer">
              <div class="customer-name">
                <div style="font-weight:600;font-size:13px">Anita Verma</div>
                <div style="font-size:11px;color:var(--muted);font-family:var(--mono)">9407000015</div>
              </div>
            </td>
            <td data-label="EMI #" class="mono" style="font-size:13px">#3</td>
            <td data-label="Type"><span class="badge badge-orange">WA Sent</span></td>
            <td data-label="Amount" class="mono" style="color:var(--muted)">—</td>
            <td data-label="Payment Mode"><span class="badge badge-gray">WhatsApp</span></td>
            <td data-label="Recorded By" style="font-size:13px">Auto</td>
            <td data-label="Note" style="font-size:12px;color:var(--muted)"><span class="text-note">T3 Escalation sent</span></td></tr>
          <tr>
            <td data-label="Date/Time" style="padding-left:20px" class="mono" style="font-size:12px">14 May 10:30</td>
            <td data-label="Customer">
              <div class="customer-name">
                <div style="font-weight:600;font-size:13px">Suresh Patel</div>
                <div style="font-size:11px;color:var(--muted);font-family:var(--mono)">9109000016</div>
              </div>
            </td>
            <td data-label="EMI #" class="mono" style="font-size:13px">#5</td>
            <td data-label="Type"><span class="badge badge-green">Full Payment</span></td>
            <td data-label="Amount" class="mono" style="font-weight:700;color:var(--green)">₹2,750</td>
            <td data-label="Payment Mode"><span class="badge badge-blue">UPI</span></td>
            <td data-label="Recorded By" style="font-size:13px">Gayatri</td>
            <td data-label="Note" style="font-size:12px;color:var(--muted)"><span class="text-note">Self-initiated payment</span></td></tr>
          <tr>
            <td data-label="Date/Time" style="padding-left:20px" class="mono" style="font-size:12px">13 May 09:00</td>
            <td data-label="Customer">
              <div class="customer-name">
                <div style="font-weight:600;font-size:13px">Ram Prasad</div>
                <div style="font-size:11px;color:var(--muted);font-family:var(--mono)">7000000017</div>
              </div>
            </td>
            <td data-label="EMI #" class="mono" style="font-size:13px">#7</td>
            <td data-label="Type"><span class="badge badge-red">Defaulted</span></td>
            <td data-label="Amount" class="mono" style="color:var(--muted)">—</td>
            <td data-label="Payment Mode"><span class="badge badge-gray">—</span></td>
            <td data-label="Recorded By" style="font-size:13px">Hitakshi</td>
            <td data-label="Note" style="font-size:12px;color:var(--muted)"><span class="text-note">Escalated to legal, guarantor contacted</span></td></tr>
        </tbody>
      </table>
    </div>
    <div style="padding:12px 20px;border-top:1px solid var(--border);display:flex;justify-content:space-between;font-size:13px;color:var(--muted)">
      <span>Showing 7 of 248 records</span>
      <div style="display:flex;gap:8px">
        <button class="btn btn-outline btn-sm">← Prev</button>
        <button class="btn btn-outline btn-sm">Next →</button>
      </div>
    </div>
  </div>
</div>
</div>
@endsection