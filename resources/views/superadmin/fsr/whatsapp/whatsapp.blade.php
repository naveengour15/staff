@extends('superadmin.fsr.layouts.template')
@section('content')

<style>
  .wa-template-card-box{
    display:flex;
    flex-direction:column;
    gap:10px;
  }

    @media (max-width:991px){
        .tody-sent-log-table{
          padding:16px;
        }
      .tody-sent-log-table thead{
          display:none;
      }

      .tody-sent-log-table,
      .tody-sent-log-table tbody,
      .tody-sent-log-table tr,
      .tody-sent-log-table td{
          display:block;
          width:100%;
      }

      .tody-sent-log-table tr{
          border:1px solid #e5e7eb;
          border-radius:12px;
          padding:12px;
          margin-bottom:12px;
          background:#fff;
      }

      .tody-sent-log-table td{
          display:flex;
          justify-content:space-between;
          align-items:flex-start;
          gap:10px;
          padding:6px 0;
          border:none;
      }

      .tody-sent-log-table td::before{
          content:attr(data-label);
          font-weight:600;
          color:#666;
          flex-shrink:0;
      }
    }
    @media (max-width:575px){
       .add-text-box{
          display: none;
        }
        .content {
            padding: 16px;
        }
        .wa-template-text{
          word-break:break-word;
          overflow-wrap:anywhere;
      }
    }
</style>


   <div class="topbar">
    <span class="topbar-title" id="topbar-title">   WhatsApp Reminders</span>
    <div class="topbar-actions">
     <!-- <button class="btn btn-outline btn-sm" onclick="nav('customers',document.getElementById('sbi-customers'))">
        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
    WhatsApp Reminders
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
<!-- ═══ WHATSAPP VIEW ══════════════════════════════════════════════ -->
<div class="view" id="view-whatsapp"  style="display: block !important;">
  <div class="two-col" style="margin-bottom:20px;align-items:start">

    <!-- Templates -->
    <div>
      <div class="sec-hdr"><div class="sec-title">Message Templates</div></div>
        <div class="wa-template-card-box">
          <div class="wa-template-card" onclick="selectTemplate(this,'t1')">
            <div class="wa-select-indicator" id="sel-t1">✓</div>
            <div class="wa-trigger-label">Trigger 1 — 3 Days Before Due</div>
            <div class="wa-trigger-name">🔔 Friendly Reminder</div>
            <div class="wa-template-text">Namaste {name} ji! Aapki FSR Score EMI ₹{amount} ki due date {date} hai. Samay par payment karne ke liye UPI/Cash se payment karein. Suvidha ke liye sampark karein: 9303305404</div>
            <div class="wa-stats">
              <div class="wa-stat">Sent today: <b>34</b></div>
              <div class="wa-stat">Delivered: <b>32</b></div>
              <div class="wa-stat">Read: <b>28</b></div>
            </div>
          </div>

          <div class="wa-template-card" onclick="selectTemplate(this,'t2')">
            <div class="wa-select-indicator" id="sel-t2" style="background:transparent;border-color:#ddd"></div>
            <div class="wa-trigger-label">Trigger 2 — Due Date</div>
            <div class="wa-trigger-name">⚠️ Due Today Alert</div>
            <div class="wa-template-text">Namaste {name} ji! Aaj aapki EMI ₹{amount} due hai. Please aaj hi payment karein taaki aapka device lock na ho. Help: 9303305404</div>
            <div class="wa-stats">
              <div class="wa-stat">Sent today: <b>18</b></div>
              <div class="wa-stat">Delivered: <b>17</b></div>
              <div class="wa-stat">Read: <b>15</b></div>
            </div>
          </div>

          <div class="wa-template-card" onclick="selectTemplate(this,'t3')">
            <div class="wa-select-indicator" id="sel-t3" style="background:transparent;border-color:#ddd"></div>
            <div class="wa-trigger-label">Trigger 3 — 7 Days Overdue</div>
            <div class="wa-trigger-name">🚨 First Escalation</div>
            <div class="wa-template-text">Namaste {name} ji! Aapki EMI ₹{amount} 7 din se overdue hai. Abhi payment karein. Delay se aapka device suspend ho sakta hai. Turant sampark karein: 9303305404</div>
            <div class="wa-stats">
              <div class="wa-stat">Sent today: <b>12</b></div>
              <div class="wa-stat">Delivered: <b>11</b></div>
              <div class="wa-stat">Read: <b>9</b></div>
            </div>
          </div>

          <div class="wa-template-card" onclick="selectTemplate(this,'t4')">
            <div class="wa-select-indicator" id="sel-t4" style="background:transparent;border-color:#ddd"></div>
            <div class="wa-trigger-label">Trigger 4 — 30 Days Overdue</div>
            <div class="wa-trigger-name">🔴 Final Notice</div>
            <div class="wa-template-text">NOTICE: {name} ji, aapki EMI 30 din overdue hai. Yeh aapka antim notice hai. Abhi payment karein warna legal action liya jaayega aur guarantor ko bhi notice bheja jaayega.</div>
            <div class="wa-stats">
              <div class="wa-stat">Sent today: <b>7</b></div>
              <div class="wa-stat">Delivered: <b>6</b></div>
              <div class="wa-stat">Read: <b>5</b></div>
            </div>
          </div>
        </div>
    </div>

    <!-- Bulk Send Panel -->
    <div>
      <div class="sec-hdr"><div class="sec-title">Bulk Send</div></div>
      <div class="card" style="margin-bottom:16px">
        <div style="font-size:13px;font-weight:700;margin-bottom:12px;color:var(--muted)">SEND TO SEGMENT</div>
        <div class="wa-send-row">
          <div>
            <div class="wa-send-label">Due in 3 days</div>
            <div class="wa-send-count">18 customers</div>
          </div>
          <button class="btn btn-sm wa-btn" onclick="bulkSend('3-day','18')">Send T1</button>
        </div>
        <div class="wa-send-row">
          <div>
            <div class="wa-send-label">Due today</div>
            <div class="wa-send-count">6 customers</div>
          </div>
          <button class="btn btn-sm wa-btn" onclick="bulkSend('due-today','6')">Send T2</button>
        </div>
        <div class="wa-send-row">
          <div>
            <div class="wa-send-label">1–7 days overdue</div>
            <div class="wa-send-count">14 customers</div>
          </div>
          <button class="btn btn-sm wa-btn" onclick="bulkSend('overdue-7','14')">Send T3</button>
        </div>
        <div class="wa-send-row">
          <div>
            <div class="wa-send-label">30+ days overdue</div>
            <div class="wa-send-count">9 customers</div>
          </div>
          <button class="btn btn-sm wa-btn" onclick="bulkSend('overdue-30','9')">Send T4</button>
        </div>
        <div style="margin-top:12px">
          <button class="btn btn-primary" style="width:100%" onclick="bulkSend('all','47')">
            Send All Pending Reminders (47 customers)
          </button>
        </div>
      </div>

      <!-- Sent Log -->
      <div class="card" style="padding:0;overflow:hidden">
        <div class="sec-hdr" style="padding:14px 16px 0"><div class="sec-title">Today's Sent Log</div></div>
        <div class="tbl-wrap">
          <table class="tody-sent-log-table">
            <thead><tr><th>Customer</th><th>Template</th><th>Time</th><th>Status</th></tr></thead>
            <tbody>
              <tr>
                <td data-label="Customer">
                  <div class="customer-name">
                    <div style="font-size:13px;font-weight:600">Ravi Kumar</div>
                    <div style="font-size:11px;color:var(--muted);font-family:var(--mono)">9826000001</div>
                  </div>
                </td>
                <td data-label="Template"><span class="badge badge-green">T1 Reminder</span></td>
                <td data-label="Time" class="mono" style="font-size:12px">10:00 AM</td>
                <td><span class="badge badge-green">Read ✓✓</span></td>
              </tr>
              <tr>
                <td data-label="Customer">
                  <div class="customer-name">
                    <div style="font-size:13px;font-weight:600">Priya Sharma</div>
                    <div style="font-size:11px;color:var(--muted);font-family:var(--mono)">9754000002</div>
                  </div>
                </td>
                <td data-label="Template"><span class="badge badge-green">T1 Reminder</span></td>
                <td data-label="Time" class="mono" style="font-size:12px">10:01 AM</td>
                <td data-label="Status"><span class="badge badge-amber">Delivered ✓</span></td>
              </tr>
              <tr>
                <td data-label="Customer">
                    <div class="customer-name">
                      <div style="font-size:13px;font-weight:600">Mohan Das</div>
                      <div style="font-size:11px;color:var(--muted);font-family:var(--mono)">9303000003</div>
                    </div>
                </td>
                <td data-label="Template"><span class="badge badge-amber">T2 Due Today</span></td>
                <td data-label="Time" class="mono" style="font-size:12px">09:30 AM</td>
                <td data-label="Status"><span class="badge badge-green">Read ✓✓</span></td>
              </tr>
              <tr>
                <td data-label="Customer">
                  <div class="customer-name">
                    <div style="font-size:13px;font-weight:600">Deepak Singh</div>
                    <div style="font-size:11px;color:var(--muted);font-family:var(--mono)">9407000004</div>
                  </div>
                </td>
                <td data-label="Template"><span class="badge badge-red">T4 Final</span></td>
                <td data-label="Time" class="mono" style="font-size:12px">09:15 AM</td>
                <td data-label="Status"><span class="badge badge-gray">Sent</span></td>
              </tr>
              <tr>
                <td data-label="Customer">
                    <div class="customer-name">
                      <div style="font-size:13px;font-weight:600">Mohan Das</div>
                      <div style="font-size:11px;color:var(--muted);font-family:var(--mono)">9303000003</div>
                    </div>
                </td>
                <td data-label="Template"><span class="badge badge-amber">T2 Due Today</span></td>
                <td data-label="Time" class="mono" style="font-size:12px">09:30 AM</td>
                <td data-label="Status"><span class="badge badge-green">Read ✓✓</span></td>
              </tr>
              <tr>
                <td data-label="Customer">
                  <div class="customer-name">
                    <div style="font-size:13px;font-weight:600">Deepak Singh</div>
                    <div style="font-size:11px;color:var(--muted);font-family:var(--mono)">9407000004</div>
                  </div>
                </td>
                <td data-label="Template"><span class="badge badge-red">T4 Final</span></td>
                <td data-label="Time" class="mono" style="font-size:12px">09:15 AM</td>
                <td data-label="Status"><span class="badge badge-gray">Sent</span></td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
</div>
@endsection