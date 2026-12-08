<link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}">

<style>
  .leave-performance-filter-section{
    display: flex; 
    align-items: flex-end;
    gap: 10px;
  }
  
  .leave-filter-form-box{
    width: 100%;
    display: grid;
    grid-template-columns: repeat(6,1fr);
    gap: 10px;
  }

    .leave-balance-filter-form-box{
    width: 100%;
    display: grid;
    grid-template-columns: repeat(5,1fr);
    gap: 10px;
  }

  .stat-row-box{
    grid-template-columns:repeat(4,1fr);
  }

  .report-middle-card-box{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:16px;
    margin-bottom:16px;
  }

  .leave-filter-main-box{
     flex-wrap:nowrap;
    align-items: end;
  }

  @media(max-width:1199px){
      .leave-filter-form-box{
        grid-template-columns: repeat(3,1fr);
      }

    .leave-balance-filter-form-box{
      grid-template-columns: repeat(3,1fr);
    }
      .leave-performance-filter-section {
          flex-direction: column;
      }

      .report-middle-card-box {
        grid-template-columns: 1fr;
    }
  }

  @media(max-width:991px){
    .leave-filter-form-box{
       grid-template-columns: repeat(2,1fr);
    }

        .leave-balance-filter-form-box{
      grid-template-columns: repeat(2,1fr);
    }
      
    .tbl-wrap{
      overflow-x: hidden !important;
    }

      .card-02{
        background: transparent !important;
        box-shadow: none !important;
    }

    .card-02 .card-body{
        padding: 0;
    }

    .card-02 .card-hdr{
        padding: 14px 0px;
        border-bottom: none;
    }

    .leave-balance-table,
    .leave-balance-table thead,
    .leave-balance-table tbody,
    .leave-balance-table th,
    .leave-balance-table td,
    .leave-balance-table tr{
          display:block;
          width:100%;
      }

      .leave-balance-table thead{
          display:none;
      }

    .leave-balance-table tbody tr{
          background:#fff;
          border:1px solid #e5e7eb;
          border-radius:12px;
          margin-bottom:15px;
          padding:12px;
          box-shadow:0 2px 8px rgba(0,0,0,.05);
    }

    .leave-balance-table tbody td{
      display:flex;
      justify-content:space-between;
      align-items:flex-start;
      gap:10px;
      padding:8px 0;
      border:none;
      text-align:right !important;
      position:relative;
    }

    .leave-balance-table tbody td::before{
      font-weight:600;
      color:#555;
      text-align:left;
      flex:0 0 80px;        
    }
    .leave-balance-table tbody td:nth-child(1)::before{content:"Employee";}
    .leave-balance-table tbody td:nth-child(2)::before{content:"ID";}
    .leave-balance-table tbody td:nth-child(3)::before{content:"Dept";}
    .leave-balance-table tbody td:nth-child(4)::before{content:"Status";}
    .leave-balance-table tbody td:nth-child(5)::before{content:"Joining Date";}
    .leave-balance-table tbody td:nth-child(6)::before{content:"Confirm Date";}
    .leave-balance-table tbody td:nth-child(7)::before{content:"Month";}
    .leave-balance-table tbody td:nth-child(8)::before{content:"Carried Fwd";}
     .leave-balance-table tbody td:nth-child(9)::before{content:"Total Entitled";}
    .leave-balance-table tbody td:nth-child(10)::before{content:"Used";}
    .leave-balance-table tbody td:nth-child(11)::before{content:"Pending";}
    .leave-balance-table tbody td:nth-child(12)::before{content:"Balance";}
     .leave-balance-table tbody td:nth-child(13)::before{content:"Bar";}

    /* Employee row */
    .leave-balance-table tbody td:first-child{
      display:block;
      text-align:left !important;
      padding-bottom:12px;
      border-bottom:1px solid #eee;
      margin-bottom:8px;
    }

    .leave-balance-table tbody td:first-child::before{
      display:none;
    }

    .leave-balance-table .bal-bar{
      width:120px;
    }   
    .leave-balance-table-box td:last-child {
        display: flex !important;
        text-align: left;
    }


  }

  @media(max-width:767px){
    .report-middle-card-box{
      grid-template-columns: 1fr;
    }
  }

   @media(max-width:575px){
    .leave-filter-form-box{
      grid-template-columns: repeat(1,1fr);
      }

      .leave-balance-filter-form-box{
        grid-template-columns: repeat(1,1fr);
      }

      .stat-row-box{
        grid-template-columns:repeat(2,1fr);
      }
   }
  
     
    </style>
    
    
    <!-- ══ DASHBOARD ══ -->
    <div class="screen active" id="screen-dashboard">
      
      <!-- Dashboard Filters -->
      <div class="card" style="margin-bottom: 20px;">
        <div class="card-body leave-performance-filter-section">
          <div class="leave-filter-form-box">
            <div class="field">
              <label class="lbl">Search Name</label>
              <input type="text" id="dash-pending-search" placeholder="Employee name..." class="form-control" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;" oninput="renderPending()">
            </div>
          <div class="field">
              <label class="lbl">From Date</label>
              <input type="date" id="dash-pending-from-date" class="form-control" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;" onchange="renderPending()">
            </div>
            <div class="field">
              <label class="lbl">To Date</label>
              <input type="date" id="dash-pending-to-date" class="form-control" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;" onchange="renderPending()">
            </div>
          <div class="field">
              <label class="lbl">Leave Type</label>
              <select id="dash-pending-type" class="form-control" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;" onchange="renderPending()">
                <option value="">All Types</option>
                <option value="casual">Casual</option>
                <option value="sick">Sick</option>
                <option value="privilege">Privilege</option>
                <option value="medical">Medical</option>
                <option value="unpaid">Unpaid</option>
                <option value="paid">Paid</option>
                <option value="compensate">Compensate</option>
                <option value="halfday_paid">Halfday Paid</option>
                <option value="halfday_unpaid">Halfday Unpaid</option>
              </select>
            </div>
            <div class="field">
              <label class="lbl">Department</label>
              <select id="dash-pending-dept" class="form-control dept-dynamic" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;" onchange="renderPending()">
                <option value="">All Departments</option>
              </select>
            </div>
            <div class="field">
              <label class="lbl">Status</label>
              <select id="dash-pending-status" class="form-control" style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;" onchange="renderPending()">
                <option value="">All Status</option>
                <option value="pending">Pending</option>
                <option value="approved">Approved</option>
                <option value="rejected">Rejected</option>
              </select>
            </div>
          </div>
            <div class="leave-performance-filter-btn" style="display: flex; gap: 8px;">
              <button type="button" class="btn btn-outline" style="padding: 8px 16px;" onclick="resetPendingFilters()">Clear</button>
            </div>
        </div>
      </div>

      <div class="stat-row" id="dash-stats">
        <!-- Dynamic Stats -->
      </div>

      <!-- Dashboard Default View (Middle Section) -->
      <div id="dash-middle-section" style="display:grid;grid-template-columns:1.3fr 1fr;gap:16px;">
        <!-- Pending Approvals -->
        <div class="card">
          <div class="card-hdr">
            <div class="card-hdr-title">⏳ Pending Approvals</div>
            <button class="btn btn-outline btn-sm" onclick="showScreen('pending')">View All →</button>
          </div>
          <div class="card-body" id="dash-pending" style="padding:0;">
            <div class="tbl-empty">Loading pending approvals...</div>
          </div>
        </div>

        <!-- Policy Summary -->
        <div class="card">
          <div class="card-hdr"><div class="card-hdr-title">📌 Leave Policy at a Glance</div></div>
          <div class="card-body" style="padding:14px;">
            <div class="policy-grid" style="grid-template-columns:1fr 1fr;gap:8px;margin-bottom:0;">
              <div class="policy-item"><div class="policy-item-label">Total Paid Leaves</div><div class="policy-item-val">{{ getTenantPaidLeave() * 12 }}</div><div class="policy-item-note">Per calendar year</div></div>
              <div class="policy-item"><div class="policy-item-label">Carry Forward</div><div class="policy-item-val">Max 6</div><div class="policy-item-note">Excess lapses Dec 31</div></div>
              <div class="policy-item"><div class="policy-item-label">Advance Notice</div><div class="policy-item-val">7 days</div><div class="policy-item-note">Working days</div></div>
              <div class="policy-item"><div class="policy-item-label">Probation Leave</div><div class="policy-item-val">None</div><div class="policy-item-note">Starts after 90 days</div></div>
              <div class="policy-item" style="grid-column:span 2;border-left-color:var(--red);"><div class="policy-item-label">Cash Encashment</div><div class="policy-item-val" style="color:var(--red);font-size:13px;">Not Allowed</div><div class="policy-item-note">Including FNF — no reimbursement</div></div>
            </div>
            <div style="margin-top:12px;padding:10px;background:var(--yl);border-radius:7px;font-size:11.5px;color:#5a4a00;line-height:1.6;">
              <strong>Working Hours:</strong> Full day = min 8 hrs · Half day = min 4.5 hrs · Below 4.5 hrs = LOP · 6-day work week
            </div>
          </div>
        </div>
      </div>

      <!-- Dashboard Filtered View (Full List Section) -->
      <div id="dash-full-list-section" style="display:block; margin-top: 16px;">
          <x-leave-performance-leave-applications :hideFilters="true" />
      </div>

      <!-- Recent Leave Activity -->
      <div class="card" style="display:none; margin-top: 16px;" id="dash-recent">
        <div class="card-hdr">
          <div class="card-hdr-title">📋 Recent Leave Activity</div>
          <button class="btn btn-outline btn-sm" onclick="showScreen('history')">View All →</button>
        </div>
        <div class="tbl-wrap"><table id="dash-recent-table">
          <thead><tr><th>Employee</th><th>Department</th><th>From</th><th>To</th><th>Days</th><th>Status</th><th>Applied On</th></tr></thead>
          <tbody id="dash-recent-body">
            <tr><td colspan="7" class="tbl-empty">Loading recent activity...</td></tr>
          </tbody>
        </table></div>
      </div>
    </div>

    <!-- ══ LEAVE BALANCES ══ -->
    <div class="screen" id="screen-balances">
      <div class="page-hdr">
        <div><h2>Leave Balances</h2><p>Employee-wise PL balance  <span class="yr-label"></span></p></div>
        <button class="btn btn-outline btn-sm" onclick="exportBalances()">↓ Export CSV</button>
      </div>
      <div class="filter-row leave-filter-main-box">
        <div class="leave-balance-filter-form-box">
          <div class="field">
            <label class="lbl">Search Name</label>
            <div class="search-box" style="margin-bottom:0;">🔍 <input type="text" id="bal-search" placeholder="Search employee..." oninput="renderBalances()"></div>
          </div>
          {{-- <div class="field">
            <label class="lbl">From Date</label>
            <input type="date" id="bal-from" class="filter-select" onchange="renderBalances()">
          </div>
          <div class="field">
            <label class="lbl">To Date</label>
            <input type="date" id="bal-to" class="filter-select" onchange="renderBalances()">
          </div> --}}
          <div class="field">
            <label class="lbl">Department</label>
            <select class="filter-select dept-dynamic" id="bal-dept" onchange="renderBalances()">
              <option value="">All Departments</option>
            </select>
          </div>
          <div class="field">
            <label class="lbl">Status</label>
            <select class="filter-select" id="bal-status-filter" onchange="renderBalances()">
              <option value="">All Statuses</option>
              <option value="active">Active</option>
              <option value="probation">On Probation</option>
              <option value="notice_period">Notice Period</option>
              <option value="exited">Exited</option>
              <option value="upcoming">Upcoming</option>
            </select>
          </div>
          
          <div class="field">
            <label class="lbl">Month</label>
            <select class="filter-select" id="bal-month" onchange="renderBalances()">
              {{-- <option value="">All Months</option> --}}
              <option value="JAN">January</option>
              <option value="FEB">February</option>
              <option value="MAR">March</option>
              <option value="APR">April</option>
              <option value="MAY">May</option>
              <option value="JUN">June</option>
              <option value="JUL">July</option>
              <option value="AUG">August</option>
              <option value="SEP">September</option>
              <option value="OCT">October</option>
              <option value="NOV">November</option>
              <option value="DEC">December</option>
            </select>
          </div>
          <script>
          
                document.addEventListener('DOMContentLoaded', function () {
                    const months = [
                        'JAN', 'FEB', 'MAR', 'APR', 'MAY', 'JUN',
                        'JUL', 'AUG', 'SEP', 'OCT', 'NOV', 'DEC'
                    ];

                    const currentMonth = months[new Date().getMonth()];
                    document.getElementById('bal-month').value = currentMonth;
                });
          
          </script>

          <div class="field">
              <label class="lbl">Year</label>
              <select class="filter-select" id="bal-year" onchange="renderBalances()"></select>
          </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const yearSelect = document.getElementById('bal-year');
                const currentYear = new Date().getFullYear();

                for (let year = currentYear; year >= 2025; year--) {
                    yearSelect.innerHTML += `
                        <option value="${year}" ${year === currentYear ? 'selected' : ''}>
                            ${year}
                        </option>
                    `;
                }
            });
            </script>

        


        <div class="leave-performance-filter-btn">
          <button class="btn btn-outline" style="height:36px; white-space:nowrap; padding: 0 15px;" onclick="resetBalances()">↺ Reset</button>
        </div>
      </div>
      <div class="card card-02">
        <div class="tbl-wrap leave-balance-table-box">
          <table class="leave-balance-table">
          <thead>
            <tr>
                <th>Employee</th>
                <th>ID</th>
                <th>Dept</th>
                <th>Status</th>
                <th>Joining Date</th>
                <th>Confirm Date</th>
                <th>Month</th>
                <th>Carried Fwd</th>
                <th>Total Entitled</th>
                <th>Used</th>
                <th>Pending</th>
                <th>Balance</th>
                <th>Bar</th>
                <!-- <th>Action</th> -->
            </tr>
          </thead>
          <tbody id="balances-body">
            <tr><td colspan="12" class="tbl-empty">Loading balances...</td></tr>
          </tbody>
        </table></div>
        <div id="bal-pagination" style="padding:12px 20px; border-top:1px solid var(--border); display:flex; justify-content:space-between; align-items:center; background:var(--g1); border-radius:0 0 14px 14px;">
            <!-- Dynamic Pagination -->
        </div>
    </div>
    </div>

    <!-- ══ REPORTS ══ -->
    <div class="screen" id="screen-reports">
      <div class="page-hdr">
        <div><h2>Reports</h2><p>Leave analytics & summaries</p></div>
      </div>
      <div class="stat-row  report-card-box" id="report-stats">
        <div class="stat-card g"><div class="stat-label">Total PL Used (YTD)</div><div class="stat-val" id="rep-total-pl">0.0</div></div>
        <div class="stat-card r"><div class="stat-label">Total LOP Days</div><div class="stat-val" id="rep-total-lop">0.0</div></div>
        <div class="stat-card y"><div class="stat-label">Avg Leave Balance</div><div class="stat-val" id="rep-avg-bal">0.0</div></div>
        <div class="stat-card b"><div class="stat-label">Active Employees</div><div class="stat-val" id="rep-active-emp">0</div></div>
      </div>
      <div class="report-middle-card-box">
        <div class="card card-02">
          <div class="card-hdr"><div class="card-hdr-title">📊 Department-wise Leave Summary</div></div>
          <div class="tbl-wrap department-wise-table-box">
            <table class="department-wise-table-wrapper">
            <thead>
              <tr>
                <th>Department</th>
                <th style="text-align:center;">Emps</th>
                <th style="text-align:center;">PL Used</th>
                <th style="text-align:center;">Pending</th>
                <th style="text-align:center;">LOP Days</th>
                <th style="text-align:center;">Avg Bal</th>
              </tr>
            </thead>
            <tbody id="dept-report-body">
              <tr>
              <td colspan="6" class="tbl-empty">Loading...</td>
              </tr>
            </tbody>
          </table>
        </div>
        </div>
        <div class="card card-02">
          <div class="card-hdr"><div class="card-hdr-title">⚠️ Top Leave Takers (YTD)</div></div>
          <div class="tbl-wrap top-leave-table-box">
            <table class="top-leave-table-wrapper">
            <thead><tr><th>Employee</th><th>Dept</th><th style="text-align:center;">Used</th><th style="text-align:center;">Balance</th><th>Risk</th></tr></thead>
            <tbody id="top-takers-body"><tr><td colspan="5" class="tbl-empty">Loading...</td></tr></tbody>
          </table></div>
        </div>
      </div>
      <div class="card card-02">
        <div class="card-hdr"><div class="card-hdr-title">📅 Carry Forward Preview </div></div>
        <div class="tbl-wrap carry-forward-table-box">
          <table class="carry-forward-table-wrapper">
          <thead><tr><th>Employee</th><th style="text-align:center;">Balance Now</th><th style="text-align:center;">CF Allowed (max 6)</th><th style="text-align:center;">Lapsing</th><th style="text-align:center;">Next Year Opening</th></tr></thead>
          <tbody id="cf-preview-body"><tr><td colspan="5" class="tbl-empty">Loading...</td></tr></tbody>
        </table></div>
        <div id="cf-pagination" style="padding:12px 20px; border-top:1px solid var(--border); display:flex; justify-content:space-between; align-items:center; background:var(--g1); border-radius:0 0 14px 14px;">
            <!-- Dynamic Pagination -->
        </div>
      </div>
    </div>

    <!-- ══ APPLY LEAVE MODAL ══ -->
    <div class="modal-overlay" id="modal-apply">
      <div class="modal" style="max-width: 680px;">
        <div class="modal-hdr">
          <h3>📝 New Leave Request</h3>
          <span class="modal-close" onclick="closeModal('modal-apply')">✕</span>
        </div>
        <div class="modal-body">
          <div id="apply-alert"></div>
          <div class="form-grid">
            <div class="field span2">
              <label class="lbl">Employee *</label>
              <select id="apply-emp" onchange="onEmpSelect()" class="form-control">
                <option value="">Select employee…</option>
              </select>
            </div>
            <div class="field" id="apply-bal-info" style="display:none;grid-column:span 2;">
              <div id="apply-bal-box" style="background:var(--yl);border:1.5px solid var(--y);border-radius:8px;padding:12px 14px;font-size:12.5px;line-height:1.8;"></div>
            </div>
            <div class="field">
              <label class="lbl">Leave Category</label>
              <select id="apply-type" class="form-control">
                <option value="casual">Casual Leave</option>
                <option value="sick">Sick Leave</option>
                 <option value="privilege">Privilege Leave</option>
                <option value="medical">Medical Leave</option>
                <option value="unpaid">Unpaid Leave (LOP)</option>
                <option value="compensate">Compensate </option>
                <option value="paid">Paid Leave</option>
                <option value="halfday_paid">Half Day (Paid)</option>
                <option value="halfday_unpaid">Half Day (Unpaid)</option>
              </select>
            </div>
            <div class="field">
              <label class="lbl">Reason / Nature</label>
              <select id="apply-reason" class="form-control">
                <option>Personal</option><option>Medical / Health</option><option>Family Emergency</option>
                <option>Travel</option><option>Bereavement</option><option>Other</option>
              </select>
            </div>
            <div class="field">
              <label class="lbl">From Date *</label>
              <input type="date" id="apply-from" class="form-control" onchange="calcLeaveDays()">
            </div>
            <div class="field">
              <label class="lbl">To Date *</label>
              <input type="date" id="apply-to" class="form-control" onchange="calcLeaveDays()">
            </div>
            <div class="field span2">
              <label class="lbl">Notes / Additional Details</label>
              <textarea id="apply-notes" class="form-control" rows="2" placeholder="Optional — any context for the approver…"></textarea>
            </div>
          </div>
          <div id="leave-calc-box" style="display:none;background:var(--g1);border-radius:8px;padding:12px 14px;margin-top:14px;font-size:12.5px;line-height:1.9;"></div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-outline" onclick="closeModal('modal-apply')">Cancel</button>
          <button class="btn btn-yellow" onclick="submitLeave()">Submit Leave Request</button>
        </div>
      </div>
    </div>

    <!-- ══ PENDING APPROVALS ══ -->
    <div class="screen" id="screen-pending">
      <x-leave-performance-pending-list />
    </div>

    <!-- ══ HISTORY ══ -->
    <div class="screen" id="screen-history">
      <div class="page-hdr">
        <div><h2>Leave History</h2><p>All approved, rejected & pending requests</p></div>
        <button class="btn btn-outline btn-sm" onclick="exportHistory()">↓ Export CSV</button>
      </div>
      <div class="filter-row" style="gap:10px; margin-bottom:16px; align-items: flex-end;">
        <div class="field" style="width: 250px;">
          <label class="lbl">Search Employee</label>
          <div class="search-box">🔍 <input type="text" id="hist-search" placeholder="Name or code…" oninput="renderHistory()"></div>
        </div>
        <div class="field" style="width: 150px;">
          <label class="lbl">From Date</label>
          <input type="date" id="hist-from" class="filter-select" onchange="renderHistory()">
        </div>
        <div class="field" style="width: 150px;">
          <label class="lbl">To Date</label>
          <input type="date" id="hist-to" class="filter-select" onchange="renderHistory()">
        </div>
        <div class="field" style="width: 180px;">
          <label class="lbl">Department</label>
          <select class="filter-select dept-dynamic" id="hist-dept" onchange="renderHistory()">
            <option value="">All Departments</option>
          </select>
        </div>
        <div class="field" style="width: 130px;">
          <label class="lbl">Status</label>
          <select class="filter-select" id="hist-status" onchange="renderHistory()">
            <option value="">All Status</option>
            <option value="approved">Approved</option>
            <option value="rejected">Rejected</option>
            <option value="pending">Pending</option>
          </select>
        </div>
        <button class="btn btn-outline" style="height:36px; padding: 0 15px;" onclick="resetHistory()">↺ Reset</button>
      </div>
      <div class="card">
        <div class="tbl-wrap"><table>
          <thead>
            <tr>
              <th>Employee</th>
              <th>Dept</th>
              <th>From</th>
              <th>To</th>
              <th>Days</th>
              <th>Type</th>
              <th>Reason</th>
              <th>Applied On</th>
              <th>Status</th>
              <th>Actioned By</th>
            </tr>
          </thead>
          <tbody id="history-body"><tr><td colspan="10" class="tbl-empty">No records found</td></tr></tbody>
        </table></div>
        <div id="hist-pagination" style="padding:12px 20px; border-top:1px solid var(--border); display:flex; justify-content:space-between; align-items:center; background:var(--g1); border-radius:0 0 14px 14px;">
            <!-- Dynamic Pagination -->
        </div>
      </div>
    </div>

    <!-- ══ LOP REGISTER ══ -->
    <div class="screen" id="screen-lop">
      <div class="page-hdr">
        <div><h2>LOP Register</h2><p>Loss of Pay incidents — unapproved absences & below-threshold hours</p></div>
        <button class="btn btn-outline btn-sm" onclick="exportLop()">↓ Export CSV</button>
      </div>
      <div class="filter-row lop-register-filter">
        <div class="leave-filter-form-box">
          <div class="field">
            <label class="lbl">Search Name</label>
            <div class="search-box">🔍 <input type="text" id="lop-search" placeholder="Name or code…" oninput="renderLop()"></div>
          </div>
          <div class="field">
            <label class="lbl">From Date</label>
            <input type="date" id="lop-from" class="filter-select" onchange="renderLop()">
          </div>
          <div class="field">
            <label class="lbl">To Date</label>
            <input type="date" id="lop-to" class="filter-select" onchange="renderLop()">
          </div>
          <div class="field">
            <label class="lbl">Leave Type</label>
            <select class="filter-select" id="lop-type-filter" onchange="renderLop()">
              <option value="">All Types</option>
              <option value="casual">Casual</option>
              <option value="Sick Leave">Sick</option>
              <option value="privilege">Privilege</option>
              <option value="medical">Medical</option>
              <option value="unpaid">Unpaid</option>
              <option value="compensate">Compensate</option>
              <option value="paid">Paid</option>
              <option value="halfday_paid">Half Day Paid</option>
              <option value="halfday_unpaid">Half Day Unpaid</option>
                <option value="other">Other</option>
            </select>
          </div>
          <div class="field">
            <label class="lbl">Department</label>
            <select class="filter-select dept-dynamic" id="lop-dept" onchange="renderLop()">
              <option value="">All Departments</option>
            </select>
          </div>
          <div class="field">
            <label class="lbl">Month</label>
            <select class="filter-select" id="lop-month" onchange="renderLop()">
              <option value="">All Months</option>
              <option value="1">January</option>
              <option value="2">February</option>
              <option value="3">March</option>
              <option value="4">April</option>
              <option value="5">May</option>
              <option value="6">June</option>
              <option value="7">July</option>
              <option value="8">August</option>
              <option value="9">September</option>
              <option value="10">October</option>
              <option value="11">November</option>
              <option value="12">December</option>
            </select>
          </div>
        </div>
        <div class="leave-performance-filter-btn" style="justify-content: end; display: flex; width: 100%;">
           <button class="btn btn-outline" style="height:36px; padding: 0 15px;" onclick="resetLop()">↺ Reset</button>
        </div>
      </div>
      <div class="alert alert-warn">⚠️ LOP is applied when: (a) leave taken without approval, (b) working hours &lt;4.5 hrs/day, or (c) absence during probation period.</div>
      <div class="card card-02">
        <div class="tbl-wrap lop-register-table-info-box">
          <table class="lop-register-table-info-wrapper">
          <thead>
            <tr>
              <th>Employee</th>
              <th>Dept</th>
              <th>Date</th>
              <th>Type</th>
              <th>Hours Worked</th>
              <th>LOP Days</th>
              <th>Reason</th>
              <th>Salary Impact</th>
              <th>Added By</th>
            </tr>
          </thead>
          <tbody id="lop-body"><tr><td colspan="9" class="tbl-empty">No LOP entries for 2025</td></tr></tbody>
        </table></div>
        <div id="lop-pagination" style="padding:12px 20px; border-top:1px solid var(--border); display:flex; justify-content:space-between; align-items:center; background:var(--g1); border-radius:0 0 14px 14px;">
            <!-- Dynamic Pagination -->
        </div>
      </div>
    </div>

<!-- Add Employee Modal -->
<div class="modal-overlay" id="modal-emp">
  <div class="modal">
    <div class="modal-hdr"><h3>Add Employee</h3><span class="modal-close" onclick="closeModal('modal-emp')">✕</span></div>
    <div class="modal-body">
      <div class="form-grid">
        <div class="field"><label class="lbl">Full Name *</label><input type="text" id="nemp-name" placeholder="As per ID"></div>
        <div class="field"><label class="lbl">Employee ID *</label><input type="text" id="nemp-id" placeholder="CHALO00XXX"></div>
        <div class="field"><label class="lbl">Designation</label><input type="text" id="nemp-desg"></div>
        <div class="field"><label class="lbl">Department</label>
          <select id="nemp-dept"><option>Sales</option><option>Digital Marketing</option><option>Technology</option><option>Operations</option><option>Human Resources</option><option>Finance</option><option>Admin</option></select>
        </div>
        <div class="field"><label class="lbl">Date of Joining *</label><input type="date" id="nemp-doj"></div>
        <div class="field"><label class="lbl">Gross Salary (₹)</label><input type="number" id="nemp-sal" placeholder="25000"></div>
        <div class="field"><label class="lbl">Carry Forward Balance</label><input type="number" id="nemp-cf" value="0" min="0" max="6" placeholder="0-6 days from last year"></div>
        <div class="field"><label class="lbl">Status</label>
          <select id="nemp-status"><option value="probation">On Probation</option><option value="active">Active (Confirmed)</option></select>
        </div>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-outline" onclick="closeModal('modal-emp')">Cancel</button>
      <button class="btn btn-yellow" onclick="addEmployee()">Save Employee</button>
    </div>
  </div>
</div>

<!-- Approve / Reject Modal -->
<div class="modal-overlay" id="modal-action">
  <div class="modal">
    <div class="modal-hdr"><h3 id="action-modal-title">Action</h3><span class="modal-close" onclick="closeModal('modal-action')">✕</span></div>
    <form onsubmit="event.preventDefault(); processAction('rejected');">
      <div class="modal-body">
        <div id="action-details" style="background:var(--g1);border-radius:8px;padding:14px;margin-bottom:14px;font-size:13px;line-height:1.9;">Are you sure you want to reject leave ?</div>
        <div class="field">
          <label class="lbl">Rejection Reason <span style="color:var(--red);">*</span></label>
          <textarea id="action-remarks" rows="2" placeholder="Please provide a reason for rejection..." required></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline" onclick="closeModal('modal-action')">Cancel</button>
        <button type="submit" class="btn btn-red" id="btn-reject">✕ Reject</button>
      </div>
    </form>
  </div>
</div>

<!-- LOP Entry Modal -->
{{-- <div class="modal-overlay" id="modal-lop">
  <div class="modal">
    <div class="modal-hdr"><h3>Add LOP Entry</h3><span class="modal-close" onclick="closeModal('modal-lop')">✕</span></div>
    <div class="modal-body">
      <div class="form-grid">
        <div class="field span2"><label class="lbl">Employee *</label><select id="lop-emp"><option value="">Select…</option>
          <option value="CHALO00010">Ajaz Khan</option>
          <option value="CHALO00016">Nihal Mahto</option>
          <option value="CHALO00017">Sahil Tazi</option>
          <option value="CHALO00018">Mohammad Anwar</option>
          <option value="CHALO00028">Imran Khan</option>
          <option value="CHALO00030">Hasim Ali</option>
          <option value="CHALO00031">Lavkush Choudhary</option>
          <option value="CHALO00032">Shameem Hussain</option>
          <option value="CHALO00033">Piyush Agrawal</option>
          <option value="CHALO00038">Mohammad Waqar</option>
          <option value="CHALO00044">Mohammad Javed</option>
          <option value="CHALO00053">Sourav Soni</option>
          <option value="CHALO00065">Sankalp Kohre</option>
          <option value="CHALO00066">Tousif Khan</option>
          <option value="CHALO00068">Zaki Khan</option>
          <option value="CHALO00076">Amit Kumar Pandey</option>
          <option value="CHALO00078">Laxman Yadav</option>
          <option value="CHALO00084">Rahul Bhalse</option>
          <option value="CHALO00091">Jagrati Keshre</option>
          <option value="CHALO00092">Satendra Chauhan</option>
          <option value="CHALO00093">Digambar Singh</option>
          <option value="CHALO00094">Rishi Kumar</option>
          <option value="CHALO00095">Kishan Kumar Namdev</option>
          </select>
        </div>
        <div class="field"><label class="lbl">Date *</label><input type="date" id="lop-date"></div>
        <div class="field"><label class="lbl">LOP Type</label>
          <select id="lop-type">
            <option value="unapproved_absence">Unapproved Absence (1 day)</option>
            <option value="half_lop">Below 4.5 hrs (0.5 day)</option>
            <option value="probation_absence">Probation Absence (1 day)</option>
            <option value="other">Other</option>
          </select>
        </div>
        <div class="field"><label class="lbl">Hours Worked (if partial)</label><input type="number" id="lop-hours" step="0.5" min="0" max="8" placeholder="e.g. 3.5"></div>
        <div class="field"><label class="lbl">LOP Days</label><input type="number" id="lop-days" step="0.5" min="0.5" max="1" value="1"></div>
        <div class="field span2"><label class="lbl">Reason / Notes</label><textarea id="lop-reason" rows="2"></textarea></div>
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-outline" onclick="closeModal('modal-lop')">Cancel</button>
      <button class="btn btn-red" onclick="addLop()">Add LOP Entry</button>
    </div>
  </div>
</div> --}}

<!-- View Leave Application Modal -->
<div class="modal-overlay" id="leaveViewModal">
  <div class="modal" style="max-width:600px;">
    <div class="modal-hdr">
      <h3>Leave Application Detail</h3>
      <span class="modal-close" onclick="closeModal('leaveViewModal')">&times;</span>
    </div>
    <div class="modal-body">
      <div style="border-bottom:1px solid var(--border); padding-bottom:15px; margin-bottom:15px;">
        <div style="font-size:18px; font-weight:700; color:var(--k);" id="lv_name"></div>
        <div style="font-size:13px; color:var(--muted); margin-top:4px;">
           <span id="lv_type" style="font-weight:700; color:var(--blue);"></span> Leave Application
        </div>
      </div>
      
      <div style="display:grid; grid-template-columns:1fr 1fr; gap:20px; margin-bottom:20px;">
        <div>
          <label class="lbl">Duration</label>
          <div style="font-weight:600;" id="lv_period"></div>
        </div>
        <div>
          <label class="lbl">Total Days</label>
          <div style="font-weight:600;" id="lv_days"></div>
        </div>
      </div>

      <div class="field">
        <label class="lbl">Reason</label>
        <div id="lv_reason" style="line-height:1.6; background:var(--g1); padding:12px; border-radius:8px; font-size:13px; color:var(--text);"></div>
      </div>
    </div>
    <div class="modal-footer">
      <button onclick="closeModal('leaveViewModal')" class="btn btn-outline">Close</button>
    </div>
  </div>
</div>



<div id="toast"></div>
