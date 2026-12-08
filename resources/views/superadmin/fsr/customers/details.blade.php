@extends('admin.fsr.layouts.template')
@section('content')

   <div class="topbar">
    <span class="topbar-title" id="topbar-title">    Device Detail </span>
    <div class="topbar-actions">
      <!-- <button class="btn btn-outline btn-sm" onclick="nav('customers',document.getElementById('sbi-customers'))">
        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
       Device Detail 
      </button> -->
          <button class="btn btn-sm wa-btn" onclick="window.location='{{ url('/superadmin') }}'">
       
       Back to Chaloonline
      </button>
      <button class="btn btn-primary btn-sm" onclick="openModal('m-add-customer')">
        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
        Add Customer
      </button>
    </div>
  </div>
      <div class="content" id="content-area">
<!-- ═══ DEVICE DETAIL VIEW ════════════════════════════════════════ -->
<div class="view" id="view-device"  style="display: block !important;">
  <div style="margin-bottom:12px">
    <button class="btn btn-ghost btn-sm" onclick="nav('customers',document.getElementById('sbi-customers'))">
      ← Back to Customers
    </button>
  </div>

  <!-- Customer Hero Card -->
  <div class="customer-hero">
    <div class="ch-avatar" id="dd-avatar">RK</div>
    <div>
      <div class="ch-name" id="dd-name">Ravi Kumar</div>
      <div class="ch-meta" id="dd-phone">📞 9826000001 &nbsp;|&nbsp; Retailer: Mobile Zone, Vijay Nagar</div>
      <div class="ch-device" id="dd-device">📱 Samsung Galaxy A54 5G &nbsp;|&nbsp; IMEI: 35XXXXXXXXXX</div>
    </div>
    <div class="ch-stats">
      <div class="ch-stat">
        <div class="ch-stat-val" id="dd-total">₹21,000</div>
        <div class="ch-stat-lbl">Loan Amount</div>
      </div>
      <div class="ch-stat">
        <div class="ch-stat-val" style="color:#86efac" id="dd-paid">₹12,600</div>
        <div class="ch-stat-lbl">Paid</div>
      </div>
      <div class="ch-stat">
        <div class="ch-stat-val" style="color:#fca5a5" id="dd-pending">₹8,400</div>
        <div class="ch-stat-lbl">Pending</div>
      </div>
      <div class="ch-stat">
        <div class="ch-stat-val" id="dd-emi">₹2,100</div>
        <div class="ch-stat-lbl">EMI/Month</div>
      </div>
    </div>
  </div>

  <div class="two-col" style="margin-bottom:20px;align-items:start">

    <!-- EMI Schedule -->
    <div style="grid-column:1/-1">
      <div class="card" style="padding:0;overflow:hidden">
        <div class="sec-hdr" style="padding:16px 20px 0">
          <div class="sec-title">EMI Schedule</div>
          <div style="display:flex;gap:8px">
            <button class="btn btn-outline btn-sm" onclick="sendWAForCustomer()">
              <svg width="13" height="13" viewBox="0 0 24 24" fill="#25d366"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/></svg>
              Send Reminder
            </button>
            <button class="btn btn-primary btn-sm" onclick="openModal('m-pay-update')">+ Record Payment</button>
          </div>
        </div>
        <!-- Progress bar -->
        <div style="padding:12px 20px">
          <div style="display:flex;justify-content:space-between;font-size:12px;color:var(--muted);margin-bottom:6px">
            <span>EMI Progress: 6 of 10 paid</span>
            <span class="mono">60%</span>
          </div>
          <div class="prog-bar" style="height:8px">
            <div class="prog-fill green" style="width:60%"></div>
          </div>
        </div>
        <div id="emi-schedule-list"></div>
      </div>
    </div>
  </div>

  <div class="two-col" style="margin-bottom:20px">
    <!-- Guarantors -->
    <div class="card">
      <div class="sec-hdr">
        <div class="sec-title">Guarantors <span style="font-size:12px;color:var(--muted);font-weight:500">(3 of max 5)</span></div>
        <button class="btn btn-outline btn-sm" onclick="T('Guarantor add coming in full build')">+ Add</button>
      </div>
      <div style="display:flex;flex-direction:column;gap:10px" id="guarantors-list">
        <div class="guarantor-card">
          <div>
            <div class="guarantor-name">Suresh Kumar <span style="font-size:11px;background:#e0f2fe;color:#0369a1;padding:2px 7px;border-radius:99px;margin-left:4px;font-weight:600">Father</span></div>
            <div class="guarantor-meta">9826000010</div>
            <div class="guarantor-docs">
              <span class="doc-badge present" onclick="openModal('m-doc-viewer')">✓ Aadhar</span>
              <span class="doc-badge present" onclick="openModal('m-doc-viewer')">✓ PAN</span>
            </div>
          </div>
          <button class="btn btn-ghost btn-sm btn-icon" onclick="T('Calling Suresh Kumar...')">📞</button>
        </div>
        <div class="guarantor-card">
          <div>
            <div class="guarantor-name">Meena Devi <span style="font-size:11px;background:#f0fdf4;color:#15803d;padding:2px 7px;border-radius:99px;margin-left:4px;font-weight:600">Mother</span></div>
            <div class="guarantor-meta">9981000020</div>
            <div class="guarantor-docs">
              <span class="doc-badge present" onclick="openModal('m-doc-viewer')">✓ Aadhar</span>
              <span class="doc-badge missing">✗ PAN</span>
            </div>
          </div>
          <button class="btn btn-ghost btn-sm btn-icon" onclick="T('Calling Meena Devi...')">📞</button>
        </div>
        <div class="guarantor-card">
          <div>
            <div class="guarantor-name">Vikram Singh <span style="font-size:11px;background:#fef3c7;color:#b45309;padding:2px 7px;border-radius:99px;margin-left:4px;font-weight:600">Employer</span></div>
            <div class="guarantor-meta">7880000030</div>
            <div class="guarantor-docs">
              <span class="doc-badge present" onclick="openModal('m-doc-viewer')">✓ Aadhar</span>
              <span class="doc-badge present" onclick="openModal('m-doc-viewer')">✓ PAN</span>
            </div>
          </div>
          <button class="btn btn-ghost btn-sm btn-icon" onclick="T('Calling Vikram Singh...')">📞</button>
        </div>
      </div>
    </div>

    <!-- WhatsApp History -->
    <div class="card">
      <div class="sec-hdr">
        <div class="sec-title">WhatsApp History</div>
        <button class="btn btn-primary btn-sm wa-btn" onclick="openModal('m-wa-compose')">Compose</button>
      </div>
      <div id="wa-history">
        <div class="log-item">
          <div class="log-icon wa">💬</div>
          <div class="log-body">
            <div class="log-title">3-Day Reminder Sent</div>
            <div class="log-meta">Auto-triggered · Today 10:00 AM · Delivered ✓</div>
          </div>
        </div>
        <div class="log-item">
          <div class="log-icon wa">💬</div>
          <div class="log-body">
            <div class="log-title">Due Today Alert</div>
            <div class="log-meta">Auto-triggered · 15 May · Read ✓✓</div>
          </div>
        </div>
        <div class="log-item">
          <div class="log-icon wa">💬</div>
          <div class="log-body">
            <div class="log-title">Manual Message by Shivani</div>
            <div class="log-meta">"Please pay your EMI..." · 10 May · Delivered ✓</div>
          </div>
        </div>
        <div class="log-item">
          <div class="log-icon wa">💬</div>
          <div class="log-body">
            <div class="log-title">3-Day Reminder Sent</div>
            <div class="log-meta">Auto-triggered · 12 Apr · Read ✓✓</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
</div>

@endsection