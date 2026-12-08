@extends('layouts.admin')

@section('title', 'Leave Performance Dashboard')
@section('page-title', 'Leave Performance')
@section('page-sub', 'Real-time performance analytics')

@section('content')
<style>
/* ═══════════════════════════════════
   DESIGN: Chalo Online Brand System
   Black base · Yellow accent · Clean
═══════════════════════════════════ */
/* :root {
  --y:#F5C400; --yd:#C49A00; --yl:#FFFADC; --yl2:#FFF3A0;
  --k:#0A0A0A; --k2:#141414; --k3:#222222;
  --w:#FFFFFF; --g1:#F5F4F0; --g2:#ECEAE3; --g3:#E0DDD5;
  --text:#1A1A1A; --muted:#7A7672; --border:#E0DDD5;
  --green:#1A9E5C; --greenl:#E6F7EE; --greend:#127240;
  --red:#D93B3B; --redl:#FDEAEA; --redd:#A02020;
  --blue:#2B5CE6; --bluel:#EBF0FF;
  --orange:#E07A00; --orangel:#FFF3E0;
  --radius:12px;
  --shadow:0 2px 14px rgba(0,0,0,0.06);
} */

/* Dashboard specific layout adjustments */
.dashboard-wrap { position: relative; }
.dashboard-tabs { 
    width: 100%;
    display: flex;
    align-items: center;
    gap: 10px; 
    margin-bottom: 20px;
    padding: 10px 14px;
    background: var(--w);
    border-radius: var(--radius);
    box-shadow: var(--shadow); 
}
.tab-item { display: flex; align-items: center; justify-content: center;  gap: 8px; padding: 8px 16px; border-radius: 8px; cursor: pointer; font-size: 13px; font-weight: 600; color: var(--muted); transition: all 0.2s; white-space: nowrap; }
.tab-item:hover { background: var(--g1); color: var(--text); }
.tab-item.active { background: var(--y); color: var(--k); }
.tab-badge { background: var(--red); color: #fff; font-size: 10px; padding: 1px 6px; border-radius: 10px; }

/* ── SCREENS ── */
.screen{display:none;animation:fadeUp 0.2s ease;}
.screen.active{display:block;}
@keyframes fadeUp{from{opacity:0;transform:translateY(6px)}to{opacity:1;transform:translateY(0)}}

/* ── STATS ROW ── */
.stat-row{display:grid;grid-template-columns:repeat(5,1fr);gap:12px;margin-bottom:20px;}
.stat-card{background:var(--w);border-radius:var(--radius);padding:16px 18px;box-shadow:var(--shadow);border-bottom:3px solid var(--g2);position:relative;overflow:hidden;}
.stat-card.y{border-bottom-color:var(--y);}
.stat-card.g{border-bottom-color:var(--green);}
.stat-card.r{border-bottom-color:var(--red);}
.stat-card.b{border-bottom-color:var(--blue);}
.stat-card.o{border-bottom-color:var(--orange);}
.stat-card[onclick]:hover{transform:translateY(-2px);box-shadow:0 4px 20px rgba(0,0,0,0.1);}
.stat-label{font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:0.7px;color:var(--muted);margin-bottom:6px;}
.stat-val{font-family:'Syne',sans-serif;font-size:28px;font-weight:800;line-height:1;}
.stat-sub{font-size:10.5px;color:var(--muted);margin-top:5px;}

/* ── PAGE HEADER ── */
.page-hdr{display:flex;align-items:center;justify-content:space-between;margin-bottom:18px;flex-wrap:wrap;gap:10px;}
.page-hdr h2{font-family:'Syne',sans-serif;font-size:18px;font-weight:800;}
.page-hdr p{font-size:12px;color:var(--muted);margin-top:2px;}

/* ── BUTTONS ── */
.btn-yellow{background:var(--y);color:var(--k);}
.btn-green{background:var(--greenl);color:var(--greend);border:1px solid #b8ebd2;}
.btn-red{background:var(--redl);color:var(--redd);border:1px solid #f5c0c0;}
.btn-outline{background:transparent;color:var(--text);border:1.5px solid var(--border);}
.btn-sm{padding:5px 11px;font-size:11.5px;}
.btn-xs{padding:3px 9px;font-size:11px;border-radius:5px;}
.btn:hover{opacity:0.85;}

/* ── CARD ── */
.card{background:var(--w);border-radius:var(--radius);box-shadow:var(--shadow);overflow:hidden;margin-bottom:16px;}
.card-hdr{padding:13px 18px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;}
.card-hdr-title{font-family:'Syne',sans-serif;font-size:13px;font-weight:700;}
.card-body{padding:18px;}

/* ── TABLE ── */
.tbl-wrap{overflow-x:auto;}
table{width:100%;border-collapse:collapse;font-size:12.5px;}
thead th{background:var(--k);color:var(--y);font-family:'Syne',sans-serif;font-size:9.5px;font-weight:700;letter-spacing:0.7px;text-transform:uppercase;padding:9px 14px;text-align:left;white-space:nowrap;}
tbody tr{border-bottom:1px solid var(--border);transition:background 0.1s;}
tbody tr:hover{background:#fafaf7;}
tbody td{padding:10px 14px;vertical-align:middle;}
.tbl-empty{text-align:center;padding:40px;color:var(--muted);font-size:13px;}

/* ── BADGE ── */
.badge{display:inline-flex;align-items:center;gap:4px;padding:2px 8px;border-radius:20px;font-size:10.5px;font-weight:700;white-space:nowrap;}
.badge-green{background:var(--greenl);color:var(--greend);}
.badge-red{background:var(--redl);color:var(--redd);}
.badge-yellow{background:var(--yl);color:var(--yd);}
.badge-blue{background:var(--bluel);color:var(--blue);}
.badge-orange{background:var(--orangel);color:var(--orange);}
.badge-gray{background:var(--g2);color:var(--muted);}

/* ── AVATAR ── */
.av{width:30px;height:30px;border-radius:50%;background:var(--y);display:inline-flex;align-items:center;justify-content:center;font-weight:700;font-size:11px;color:var(--k);flex-shrink:0;font-family:'Syne',sans-serif;}

/* ── LEAVE BALANCE BAR ── */
.bal-bar{width:100%;height:6px;background:var(--g2);border-radius:10px;overflow:hidden;margin-top:4px;}
.bal-fill{height:100%;border-radius:10px;background:var(--green);transition:width 0.4s;}
.bal-fill.warn{background:var(--orange);}
.bal-fill.low{background:var(--red);}

/* ── FORM ── */
.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:14px;}
.form-grid.cols3{grid-template-columns:1fr 1fr 1fr;}
.field{display:flex;flex-direction:column;gap:5px;}
.field.span2{grid-column:span 2;}
.field.span3{grid-column:span 3;}
label.lbl{font-size:10.5px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:0.4px;}
input,select,textarea{border:1.5px solid var(--border);border-radius:7px;padding:8px 11px;font-family:'DM Sans',sans-serif;font-size:13px;background:var(--g1);color:var(--text);outline:none;transition:all 0.15s;width:100%;}
input:focus,select:focus,textarea:focus{border-color:var(--yd);background:var(--w);box-shadow:0 0 0 3px rgba(245,196,0,0.1);}

/* ── MODAL ── */
.modal-overlay{position:fixed;inset:0;background:rgba(0,0,0,0.5);z-index:200;display:none;align-items:center;justify-content:center;padding:20px;backdrop-filter:blur(2px);}
.modal-overlay.open{display:flex;}
.modal{background:var(--w);border-radius:14px;width:100%;max-width:560px;max-height:90vh;overflow-y:auto;box-shadow:0 20px 60px rgba(0,0,0,0.25);}
.modal-hdr{background:var(--k);padding:16px 22px;display:flex;align-items:center;justify-content:space-between;border-radius:14px 14px 0 0;}
.modal-hdr h3{font-family:'Syne',sans-serif;font-size:14px;font-weight:700;color:var(--w);}
.modal-close{color:rgba(255,255,255,0.4);cursor:pointer;font-size:18px;line-height:1;}
.modal-body{padding:22px;}
.modal-footer{padding:14px 22px;border-top:1px solid var(--border);display:flex;gap:8px;justify-content:flex-end;}

/* ── ALERT ── */
.alert{display:flex;align-items:flex-start;gap:10px;padding:11px 14px;border-radius:8px;font-size:12.5px;margin-bottom:14px;}
.alert-warn{background:var(--orangel);border:1px solid #ffd0a0;color:var(--orange);}
.alert-info{background:var(--bluel);border:1px solid #c0d4ff;color:var(--blue);}
.alert-success{background:var(--greenl);border:1px solid #b8ebd2;color:var(--greend);}
.alert-err{background:var(--redl);border:1px solid #f5c0c0;color:var(--redd);}

/* ── FILTERS ── */
.filter-row{display:flex;gap:10px;align-items:center;flex-wrap:wrap;margin-bottom:14px;}
.search-box{display:flex;align-items:center;gap:8px;background:var(--w);border:1.5px solid var(--border); border-radius:7px;padding:0px 8px;flex:1;min-width:200px;}
.search-box input{border:none;background:transparent;outline:none;font-size:13px;width:100%;}
.filter-select{border:1.5px solid var(--border);border-radius:7px;padding:7px 12px;font-size:12.5px;background:var(--w);outline:none;cursor:pointer;}

/* ── POLICY BOX ── */
.policy-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:10px;margin-bottom:20px;}
.policy-item{background:var(--w);border-radius:8px;padding:14px;border-left:3px solid var(--y);box-shadow:var(--shadow);}
.policy-item-label{font-size:9.5px;font-weight:700;text-transform:uppercase;letter-spacing:0.6px;color:var(--muted);margin-bottom:4px;}
.policy-item-val{font-family:'Syne',sans-serif;font-size:16px;font-weight:800;color:var(--k);}
.policy-item-note{font-size:10.5px;color:var(--muted);margin-top:3px;}

/* ── TOAST ── */
#toast{position:fixed;bottom:24px;right:24px;background:var(--k);color:var(--w);padding:12px 18px;border-radius:10px;font-size:13px;font-weight:500;z-index:999;transform:translateY(80px);opacity:0;transition:all 0.3s;max-width:320px;border-left:4px solid var(--y);}
#toast.show{transform:translateY(0);opacity:1;}
#toast.err{border-left-color:var(--red);}
#toast.ok{border-left-color:var(--green);}

/* ── CALENDAR VIEW ── */
.cal-grid{display:grid;grid-template-columns:repeat(7,1fr);gap:2px;margin-top:8px;}
.cal-day-hdr{text-align:center;font-size:9px;font-weight:700;text-transform:uppercase;color:var(--muted);padding:4px;}
.cal-day{text-align:center;padding:6px 4px;border-radius:5px;font-size:11.5px;cursor:default;position:relative;}
.cal-day.today{background:var(--y);font-weight:700;color:var(--k);}
.cal-day.leave{background:var(--greenl);color:var(--greend);font-weight:600;}
.cal-day.lop{background:var(--redl);color:var(--redd);}
.cal-day.weekend{color:var(--muted);background:var(--g1);}
.cal-day.other-month{color:var(--g3);}
.cal-nav{display:flex;align-items:center;justify-content:space-between;margin-bottom:10px;}
.cal-nav-btn{background:var(--k);color:var(--y);border:none;border-radius:5px;padding:5px 12px;cursor:pointer;font-size:13px;}
.cal-title{font-family:'Syne',sans-serif;font-size:14px;font-weight:700;}

  /* Hide redundant component parts on dashboard */
  #dash-full-list-section .page-hdr,
  #dash-full-list-section .card:has(.leave-filter-form),
  #dash-middle-section {
    display: none !important;
  }

  .dashboard-tabs-inner{
    width: 100%;
    display: flex;
    gap: 10px;
    overflow-x: auto;
  }

  @media(max-width:1199px){
    .dashboard-tabs{
        flex-wrap: wrap;
    }
  }

    @media(max-width:991px){
   .dashboard-tabs-inner{
      overflow: hidden;
      flex-wrap: wrap;
    }

    .stat-row {
        grid-template-columns:repeat(3,1fr);
    }
  }


    @media(max-width:575px){
   .stat-row {
        grid-template-columns:repeat(2,1fr);
    }
    }

</style>

<div class="dashboard-wrap">
    <div class="dashboard-tabs">
        <div class="dashboard-tabs-inner">
            @if(\App\Helpers\PermissionHelper::checkPermission('leaves-applications', 'view'))
            <div class="tab-item active" onclick="showScreen('dashboard')">📊 Dashboard</div>
            <div class="tab-item" onclick="showScreen('balances')">💰 Balances</div>
            @endif

            @if(\App\Helpers\PermissionHelper::checkPermission('leaves-applications', 'add'))
              <div class="tab-item" onclick="openModal('modal-apply')">📝 Apply Leave</div>
            @endif

            <div class="tab-item" style="display: none;" onclick="showScreen('pending')">⏳ Pending <span id="pending-count" class="tab-badge" style="display:none;">0</span></div>
            <div class="tab-item" style="display: none;" onclick="showScreen('history')">📋 History</div>

            @if(\App\Helpers\PermissionHelper::checkPermission('leaves-applications', 'view'))
            <div class="tab-item" onclick="showScreen('lop')">📉 LOP</div>
            @endif
            <!-- <div class="tab-item" onclick="window.location.href='{{ route('admin.employees.index') }}'">👥 Employees</div> -->
            <div class="tab-item" onclick="showScreen('reports')">📈 Reports</div>
        </div>    

          <div style="margin-left:auto;display:flex;align-items:center;gap:10px;">
                @if(\App\Helpers\PermissionHelper::checkPermission('leaves-applications', 'edit'))
                    <a href="{{ route('admin.leavePerformance.updateLeavesBalance') }}"
                        class="btn btn-primary" style="white-space: nowrap";>
                            Update Leave Balance
                        </a>
                    @endif
                </div>
            </div>
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif


        <div style="margin-left:auto;display:flex;align-items:center;gap:10px;  display:none">
            <span style="font-size:11px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:0.5px;">Year:</span>
            <select id="year-select" class="filter-select" style="min-width:120px;height:32px;padding:0 8px;font-weight:700;" onchange="changeYear(this.value)">
                <option value="" selected>All Years</option>
                @php $thisYear = date('Y'); @endphp
                @for($y = $thisYear - 2; $y <= $thisYear + 1; $y++)
                    <option value="{{ $y }}">{{ $y }}</option>
                @endfor
            </select>
        </div>
    </div>

    @include('admin.leavePerformance.modals')
</div>
@endsection

@push('scripts')

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
  const currentEmployeeId = {{ \App\Models\Employee::where('phone', auth()->user()->mobile)->where('tenant_id',getTenantId())->first()?->id ?? 'null' }};

  // ════════════════════════════════════════════════
  // POLICY CONSTANTS
  // ════════════════════════════════════════════════
  const POLICY = {
    // TOTAL_PL: 18,
    TOTAL_PL: {{ getTenantPaidLeave() * 12}},
    CARRY_FWD_MAX: 6,
    ADVANCE_NOTICE_DAYS: 7,
    PROBATION_DAYS: 90,
    FULL_DAY_HRS: 8,
    HALF_DAY_HRS: 4.5,
  };

  let currentYear = '';
  let pendingActionId = null;

  // ════════════════════════════════════════════════
  // LOCAL STORAGE HELPERS
  // ════════════════════════════════════════════════
  function save(key, val) { try { localStorage.setItem('co_lms_' + key, JSON.stringify(val)); } catch(e){} }
  function load(key, def) { try { const v = localStorage.getItem('co_lms_' + key); return v ? JSON.parse(v) : def; } catch(e){ return def; } }



  // ════════════════════════════════════════════════
  // DATA INIT
  // ════════════════════════════════════════════════
  const DEFAULT_EMPLOYEES = [];
  function getEmployees() {
    let emps = load('employees', null);
    if (!emps) { emps = DEFAULT_EMPLOYEES; save('employees', emps); }
    return emps;
  }
  function getLeaves() { return load('leaves', []); }
  function getLops() { return load('lops', []); }
  function saveLeaves(l) { save('leaves', l); }
  function saveLops(l) { save('lops', l); }

  // ════════════════════════════════════════════════
  // UTILITY
  // ════════════════════════════════════════════════
  function fmt(d) {
    if (!d) return '—';
    const dt = new Date(d);
    return dt.toLocaleDateString('en-IN', {day:'2-digit', month:'short', year:'numeric'});
  }
  function fmtMoney(n) { return '₹' + Math.round(n).toLocaleString('en-IN'); }
  function initials(name) { return name.split(' ').map(w=>w[0]).join('').toUpperCase().slice(0,2); }
  function daysBetween(a, b) {
    const d1 = new Date(a), d2 = new Date(b);
    return Math.round((d2-d1)/(1000*60*60*24)) + 1;
  }
  function workingDaysBetween(a, b) {
    let count = 0;
    const d = new Date(a);
    const end = new Date(b);
    while (d <= end) { if (d.getDay() !== 0) count++; d.setDate(d.getDate()+1); }
    return count;
  }
  function genId() { return 'LV' + Date.now().toString(36).toUpperCase(); }
  function toast(msg, type='ok') {
    const t = document.getElementById('toast');
    t.textContent = msg; t.className = 'show ' + type;
    setTimeout(()=>t.className='', 3000);
  }

  // ════════════════════════════════════════════════
  // LEAVE BALANCE CALCULATION
  // ════════════════════════════════════════════════
  function getEmpBalance(emp, year) {
    year = year || currentYear;
    const doj = new Date(emp.doj);
    const probEnd = new Date(doj);
    probEnd.setDate(probEnd.getDate() + POLICY.PROBATION_DAYS);
    const today = new Date();

    if (!year) {
        return { 
            entitled: (emp.total !== undefined ? emp.total : 0) - (emp.cf !== undefined ? emp.cf : 0), 
            cf: emp.cf !== undefined ? emp.cf : 0, 
            total: emp.total !== undefined ? emp.total : 0, 
            used: emp.used !== undefined ? emp.used : 0, 
            pending: emp.pending !== undefined ? emp.pending : 0, 
            balance: emp.balance !== undefined ? emp.balance : 0, 
            onProbation: emp.status === 'probation' || probEnd > today
        };
    }

    const yearStart = new Date(year + '-01-01');
    const yearEnd   = new Date(year + '-12-31');

    // On probation for entire year?
    const isFullYearProbation = probEnd > yearEnd;

    // Entitled leaves (prorated if joined mid-year in entitlement year)
    let entitled = 0;
    if (!isFullYearProbation) {
      const leaveStartDate = probEnd > yearStart ? probEnd : yearStart;
      const monthsLeft = (yearEnd.getFullYear() - leaveStartDate.getFullYear()) * 12
        + (yearEnd.getMonth() - leaveStartDate.getMonth()) + 1;
      entitled = Math.min(POLICY.TOTAL_PL, Math.round((POLICY.TOTAL_PL / 12) * Math.min(12, monthsLeft)));
    }

    // Used & pending from leave records
    let used = emp.used !== undefined ? emp.used : 0;
    let pending = emp.pending !== undefined ? emp.pending : 0;
    let balance = emp.balance !== undefined ? emp.balance : 0;
    let total = emp.total !== undefined ? emp.total : 0;
    let cf = emp.cf !== undefined ? emp.cf : 0;
    entitled = total - cf;

    if (emp.used === undefined || year != currentYear) {
        const leaves = getLeaves().filter(l => l.empId === emp.id && l.year == year);
        used = leaves.filter(l => l.status === 'approved').reduce((s,l)=>s+l.days,0);
        pending = leaves.filter(l => l.status === 'pending').reduce((s,l)=>s+l.days,0);
        
        // Recalculate everything else if mock
        cf = Math.min(emp.cf || 0, POLICY.CARRY_FWD_MAX);
    }

    if (year == currentYear && emp.balance !== undefined) {
        return { 
            entitled: emp.total - emp.cf, 
            cf: emp.cf, 
            total: emp.total, 
            used: emp.used, 
            pending: emp.pending, 
            balance: emp.balance, 
            onProbation: !emp.confirmed_at 
        };
    }

    return { entitled, cf, total, used, pending, balance, onProbation: probEnd > today };
  }

  // ════════════════════════════════════════════════
  // NAVIGATION
  // ════════════════════════════════════════════════
  var SCREEN_TITLES = {
    dashboard: ['Dashboard', currentYear ? 'Overview — Leave year ' + currentYear : 'Overview — All Years'],
    balances:  ['Leave Balances', 'Employee-wise PL balance'],
    apply:     ['Apply Leave', 'Raise a leave request'],
    pending:   ['Pending Approvals', 'Awaiting HR decision'],
    history:   ['Leave History', 'All requests'],
    lop:       ['LOP Register', 'Loss of Pay incidents'],
    employees: ['Employees', 'Manage team in leave system'],
    reports:   ['Reports & Analytics', 'Leave summaries'],
  };

  function showScreen(name) {
    document.querySelectorAll('.screen').forEach(s => {
      s.classList.remove('active');
      s.style.display = ''; // Reset any forced inline display
    });
    document.querySelectorAll('.tab-item').forEach(s=>s.classList.remove('active'));
    document.getElementById('screen-' + name).classList.add('active');
    document.querySelectorAll('.tab-item').forEach(s=>{
      if (s.getAttribute('onclick') && s.getAttribute('onclick').includes("'"+name+"'")) s.classList.add('active');
    });
    refreshScreen(name);
  }

  function refreshScreen(name) {
    if (name === 'dashboard')  renderDashboard();
    if (name === 'balances')   renderBalances();
    if (name === 'pending')    renderPending();
    if (name === 'history')    renderHistory();
    if (name === 'lop')        renderLop();
    if (name === 'employees')  renderEmployees();
    if (name === 'reports')    renderReports();
    if (name === 'apply')      populateApplyEmp();
    updatePendingCount();
  }

  function changeYear(y) {
    currentYear = y ? parseInt(y) : '';
    document.querySelectorAll('.yr-label').forEach(el => {
      el.textContent = currentYear ? '(Year: ' + currentYear + ')' : '(All Years)';
    });
    
    if (typeof SCREEN_TITLES !== 'undefined' && SCREEN_TITLES.dashboard) {
      SCREEN_TITLES.dashboard[1] = currentYear ? 'Overview — Leave year ' + currentYear : 'Overview — All Years';
    }

    const activeScreenEl = document.querySelector('.screen.active');
    if (activeScreenEl) {
        const activeName = activeScreenEl.id.replace('screen-','');
        const subEl = document.getElementById('topbar-sub');
        if (activeName === 'dashboard' && subEl) {
          subEl.textContent = SCREEN_TITLES.dashboard[1];
        }
        refreshScreen(activeName);
    }
  }

  // ════════════════════════════════════════════════
  // DASHBOARD
  // ════════════════════════════════════════════════
  function refreshDashboard(params = '') {
    const year = currentYear;
    const statsContainer = document.getElementById('dash-stats');
    if (statsContainer) statsContainer.style.opacity = '0.5';

    let url = `{{ route('admin.leavePerformance.index') }}?year=${year}`;
    if (params) url += `&${params}`;

    fetch(url, {
        headers: { 
          'X-Requested-With': 'XMLHttpRequest',
          'Accept': 'application/json'
        }
    })
    .then(res => {
      if (!res.ok) throw new Error('Server error');
      return res.json();
    })
    .then(data => {
        if (statsContainer) statsContainer.style.opacity = '1';
        // Update stats
        const stats = [
            {label:'Total Employees', val:data.stats.total_employees, sub:'in system', cls:'y'},
            {label:'PL Used (YTD)', val:data.stats.pl_used, sub:'approved leaves', cls:'g'},
            {label:'Pending Approvals', val:data.stats.pending_approvals, sub:'awaiting decision', cls:'o', screen:'pending'},
            {label:'LOP Days (YTD)', val:data.stats.lop_days, sub:'loss of pay entries', cls:'r', screen:'lop'},
            {label:'On Probation', val:data.stats.on_probation, sub:'no leaves allowed', cls:'b'},
        ];
        if (statsContainer) {
            statsContainer.innerHTML = stats.map(s=>`
              <div class="stat-card ${s.cls}" ${s.screen ? `onclick="showScreen('${s.screen}')" style="cursor:pointer;"` : ''}>
                <div class="stat-label">${s.label}</div>
                <div class="stat-val">${s.val}</div>
                <div class="stat-sub">${s.sub}</div>
              </div>`).join('');
        }

        // Update pending
        const pending = data.pendingLeaves;
        const pendingHtml = pending.length === 0
          ? '<div class="tbl-empty">✅ No pending approvals</div>'
          : `<table style="width:100%;border-collapse:collapse;font-size:12px;">
              <thead><tr>
                ${['Employee','Dates','Days','Reason'].map(h=>`<th style="background:var(--k);color:var(--y);padding:8px 12px;text-align:left;font-size:9px;font-weight:700;letter-spacing:0.7px;text-transform:uppercase;">${h}</th>`).join('')}
                <th style="background:var(--k);color:var(--y);padding:8px 12px;text-align:left;font-size:9px;font-weight:700;letter-spacing:0.7px;text-transform:uppercase;">Actions</th>
              </tr></thead><tbody>
              ${pending.map(l=>`<tr style="border-bottom:1px solid var(--border);">
                <td style="padding:9px 12px;"><strong>${l.empName}</strong><br><span style="font-size:10px;color:var(--muted);">${l.dept}</span></td>
                <td style="padding:9px 12px;font-size:11.5px;">${fmt(l.from)}<br>${fmt(l.to)}</td>
                <td style="padding:9px 12px;font-weight:700;">${l.days}</td>
                <td style="padding:9px 12px;">${l.reason}</td>


             <td style="padding:9px 12px;">
                ${l.employee_id !== currentEmployeeId ? `
                <button 
                    type="button"
                    class="btn btn-green btn-xs"
                    onclick="event.stopPropagation(); quickAction('${l.id}','approve')">
                    ✓
                </button>

                <button 
                    type="button"
                    class="btn btn-red btn-xs"
                    style="margin-left:4px;"
                    onclick="event.stopPropagation(); quickAction('${l.id}','reject')">
                    ✕
                </button>` : `<span style="color:var(--muted); font-size:11.5px;">⏳ Pending Approval</span>`}
            </td>


              </tr>`).join('')}
            </tbody></table>`;
        const pendingWrap = document.getElementById('dash-pending') || document.getElementById('dash-pending-wrap');
        if (pendingWrap) pendingWrap.innerHTML = pendingHtml;

        // Update recent
        const recent = data.recentLeaves;
        const statusMap = { approved:'badge-green', rejected:'badge-red', pending:'badge-yellow' };
        document.getElementById('dash-recent-body').innerHTML = recent.length === 0
          ? `<tr><td colspan="7" class="tbl-empty">No leaves recorded for ${currentYear}</td></tr>`
          : recent.map(l=>`<tr>
              <td><div style="display:flex;align-items:center;gap:7px;"><div class="av" style="width:26px;height:26px;font-size:10px;">${initials(l.empName)}</div><div><div style="font-weight:600;font-size:12.5px;">${l.empName}</div></div></div></td>
              <td>${l.dept}</td>
              <td>${fmt(l.from)}</td>
              <td>${fmt(l.to)}</td>
              <td style="font-weight:700;text-align:center;">${l.days}</td>
              <td><span class="badge ${statusMap[l.status]}">${l.status}</span></td>
              <td style="font-size:11px;color:var(--muted);">${fmt(l.appliedOn)}</td>
            </tr>`).join('');
            
        updatePendingCount(data.stats.pending_approvals);
        if (data.departments) populateDepartments(data.departments);
        if (data.employees) {
            save('employees', data.employees);
            populateApplyEmp(data.employeeFilter);
        }
    })
    .catch(err => {
        const statsContainer = document.getElementById('dash-stats');
        if (statsContainer) statsContainer.style.opacity = '1';
        toast('Failed to load dashboard data', 'err');
    });
  }


  function renderDashboard() {
    refreshDashboard();
    renderPending();
  }

  function populateDepartments(depts) {
    const selects = document.querySelectorAll('.dept-dynamic');
    selects.forEach(sel => {
      if (sel.options.length > 1) return; // Only populate once
      depts.forEach(d => {
        const opt = document.createElement('option');
        opt.value = d.id;
        opt.textContent = d.name;
        sel.appendChild(opt);
      });
    });
  }

  // ════════════════════════════════════════════════
  // BALANCES
  // ════════════════════════════════════════════════
  let balCurrentPage = 1;
  let histCurrentPage = 1;
  let lopCurrentPage = 1;
  let cfCurrentPage = 1;
  let balDatesInitialized = false;

  function renderBalances(page = 1) {
    balCurrentPage = page;
    
    // Check if dates are uninitialized and initialize them if needed (only once)
    const fromInput = document.getElementById('bal-from');
    if (fromInput && !balDatesInitialized) {
        initBalDates();
        balDatesInitialized = true;
    }
    
    const q = document.getElementById('bal-search')?.value || '';
    const dept = document.getElementById('bal-dept')?.value || '';
    const sf = document.getElementById('bal-status-filter')?.value || '';
    const from = document.getElementById('bal-from')?.value || '';
    const to = document.getElementById('bal-to')?.value || '';
    const month = document.getElementById('bal-month')?.value || '';
    const year = document.getElementById('bal-year')?.value || '';

    const tbody = document.getElementById('balances-body');
    if (tbody) tbody.style.opacity = '0.5';

    fetch(`{{ route('admin.leavePerformance.balances') }}?year=${year}&search=${q}&dept=${dept}&status=${sf}&from_date=${from}&to_date=${to}&month=${month}&page=${page}`, {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(res => res.json())
    .then(data => {
        if (tbody) {
            tbody.style.opacity = '1';
            tbody.innerHTML = data.balances.length === 0
              ? `<tr><td colspan="12" class="tbl-empty">No records found</td></tr>`
              : data.balances.map(b => {
                const pct = b.total > 0 ? Math.round((b.used / b.total) * 100) : 0;
                const cls = pct > 80 ? 'low' : pct > 60 ? 'warn' : '';
                return `<tr>
                  <td data-label="Employee"><div style="display:flex;align-items:center;gap:8px;">
                    <div class="av">${initials(b.name)}</div>
                    <div><div style="font-weight:600;">${b.name}</div><div style="font-size:10.5px;color:var(--muted);">${b.desg}</div></div>
                  </div></td>
                  <td data-label="ID" style="font-family:'DM Mono',monospace;font-size:11px;">${b.code}</td>
                  <td data-label="Dept">${b.dept}</td>
                  <td data-label="Status"><span class="badge ${b.status==='active'?'badge-green':'badge-orange'}">${b.status}</span></td>
                  <td data-label="Joining Date" style="font-size:11.5px;">${fmt(b.doj)}</td>
                  <td data-label="Confirm Date" style="font-size:11.5px;">${fmt(b.cfd)}</td>
                  <td data-label="Month" style="text-align:center;font-weight:700;">${b.month} ${b.year}</td>
                  <td data-label="Carried Fwd" style="text-align:center;font-weight:700;">${b.cf}</td>
                  <td data-label="Total Entitled" style="text-align:center;font-weight:700;color:var(--blue);">${b.total}</td>
                  <td data-label="Used" style="text-align:center;font-weight:700;color:var(--greend);">${b.used}</td>
                  <td data-label="Pending" style="text-align:center;font-weight:700;color:var(--orange);">${b.pending}</td>
                  <td data-label="Balance" style="text-align:center;">
                    <span style="font-family:'Syne',sans-serif;font-size:15px;font-weight:800;color:${b.balance<=3?'var(--red)':b.balance<=8?'var(--orange)':'var(--greend)'};">${b.balance}</span>
                  </td>
                  <td data-label="Bar" style="min-width:80px;">
                    <div>
                        <div class="bal-bar"><div class="bal-fill ${cls}" style="width:${pct}%;"></div></div>
                        <div style="font-size:9px;color:var(--muted);margin-top:2px;">${pct}% used</div>
                   </div>
                    </td>
                   <!-- <td>
                   <button class="btn btn-outline btn-xs" onclick="openApplyFor('${b.id}')">Apply</button>
                  </td>  -->
                </tr>`;
              }).join('');
            
            renderPagination(data.pagination);
        }
    })
    .catch(err => {
        if (tbody) tbody.style.opacity = '1';
        toast('Failed to load balances', 'err');
    });
  }

  function renderPagination(pg) {
    const el = document.getElementById('bal-pagination');
    if (!el) return;
    
    if (pg.last_page <= 1) {
        el.innerHTML = `<div style="font-size:12px;color:var(--muted);">Showing ${pg.total} records</div>`;
        return;
    }

    let html = `<div style="font-size:12px;color:var(--muted);">Page ${pg.current_page} of ${pg.last_page} (${pg.total} total)</div>`;
    html += `<div style="display:flex;gap:5px;">`;
    
    if (pg.current_page > 1) {
        html += `<button class="btn btn-outline btn-xs" onclick="renderBalances(${pg.current_page - 1})">Prev</button>`;
    }
    
    // Simple pagination logic
    let start = Math.max(1, pg.current_page - 2);
    let end = Math.min(pg.last_page, pg.current_page + 2);
    
    for (let i = start; i <= end; i++) {
        html += `<button class="btn ${i === pg.current_page ? 'btn-yellow' : 'btn-outline'} btn-xs" onclick="renderBalances(${i})">${i}</button>`;
    }
    
    if (pg.current_page < pg.last_page) {
        html += `<button class="btn btn-outline btn-xs" onclick="renderBalances(${pg.current_page + 1})">Next</button>`;
    }
    
    html += `</div>`;
    el.innerHTML = html;
  }

  function initBalDates() {
    const fromEl = document.getElementById('bal-from');
    const toEl = document.getElementById('bal-to');
    
    if (fromEl) fromEl.value = '';
    if (toEl) toEl.value = '';
  }

  function resetBalances() {
    if (document.getElementById('bal-search')) document.getElementById('bal-search').value = '';
    if (document.getElementById('bal-dept')) document.getElementById('bal-dept').selectedIndex = 0;
    if (document.getElementById('bal-status-filter')) document.getElementById('bal-status-filter').selectedIndex = 0;
    if (document.getElementById('bal-month')) document.getElementById('bal-month').selectedIndex = 0;
    if (document.getElementById('bal-from')) document.getElementById('bal-from').value = '';
    if (document.getElementById('bal-to')) document.getElementById('bal-to').value = '';
    renderBalances(1);
  }

  // ════════════════════════════════════════════════
  // APPLY LEAVE
  // ════════════════════════════════════════════════
  function populateApplyEmp(emps) {
    if (!emps) emps = getEmployees();
    const sel = document.getElementById('apply-emp');
    sel.innerHTML = '<option value="">Select employee…</option>' +
      emps.map(e=>`<option value="${e.id}">${e.name} — ${e.desg} (${e.dept})</option>`).join('');

    // Also populate LOP emp select
    const lopSel = document.getElementById('lop-emp');
    if (lopSel) {
      lopSel.innerHTML = '<option value="">Select…</option>' +
        emps.map(e=>`<option value="${e.id}">${e.name}</option>`).join('');
    }
  }

  function openApplyFor(empId) {
    openModal('modal-apply');
    setTimeout(()=>{ document.getElementById('apply-emp').value = empId; onEmpSelect(); }, 100);
  }

  function updateLeaveCategoryDropdown() {
    const empId = document.getElementById('apply-emp').value;
    const fromVal = document.getElementById('apply-from').value;
    const toVal = document.getElementById('apply-to').value;
    const applyTypeSelect = document.getElementById('apply-type');
    
    if (!applyTypeSelect) return;
    if (!applyTypeSelect.dataset.originalOptionsHtml) {
        applyTypeSelect.dataset.originalOptionsHtml = applyTypeSelect.innerHTML;
    }
    
    // Save current selection first!
    const currentVal = applyTypeSelect.value;
    
    // Restore options first
    applyTypeSelect.innerHTML = applyTypeSelect.dataset.originalOptionsHtml;
    
    if (!empId) {
        applyTypeSelect.value = currentVal;
        return;
    }
    
    const emps = getEmployees();
    const emp = emps.find(e => String(e.id) === String(empId));
    if (!emp) {
        applyTypeSelect.value = currentVal;
        return;
    }
    
    const b = getEmpBalance(emp, currentYear);
    
    let hidePaid = false;
    
    // 1. Hide paid if balance is 0 or less
    if (b.balance <= 0) {
        hidePaid = true;
    }
    
    // 2. Hide paid if any selected date falls in the confirmation month or registration month of the employee
    let targetMonths = [];
    if (fromVal && toVal) {
        targetMonths.push(fromVal.substring(0, 7));
        targetMonths.push(toVal.substring(0, 7));
    } else {
        // Fallback: check current calendar month if dates are not selected yet
        const todayStr = new Date().toISOString().split('T')[0];
        targetMonths.push(todayStr.substring(0, 7));
    }
    
    if (emp.confirmed_at) {
        const confirmYearMonth = emp.confirmed_at.substring(0, 7);
        if (targetMonths.includes(confirmYearMonth)) {
            hidePaid = true;
        }
    }
    
    if (emp.created_at) {
        const createdYearMonth = emp.created_at.substring(0, 7);
        if (targetMonths.includes(createdYearMonth)) {
            hidePaid = true;
        }
    }
    
    if (hidePaid) {
        for (let i = applyTypeSelect.options.length - 1; i >= 0; i--) {
            const opt = applyTypeSelect.options[i];
            if (opt.value === 'paid' || opt.value === 'halfday_paid') {
                applyTypeSelect.remove(i);
            }
        }
        
        if (currentVal === 'paid' || currentVal === 'halfday_paid') {
            applyTypeSelect.selectedIndex = 0;
        } else {
            applyTypeSelect.value = currentVal;
        }
    } else {
        // Restore saved selection
        applyTypeSelect.value = currentVal;
    }
  }

  function onEmpSelect() {
    const empId = document.getElementById('apply-emp').value;
    if (!empId) { document.getElementById('apply-bal-info').style.display='none'; return; }
    
    const emps = getEmployees();
    const emp = emps.find(e => String(e.id) === String(empId));
    
    if (!emp) {
        console.error('Employee not found in local storage:', empId);
        document.getElementById('apply-bal-info').style.display='none'; 
        return; 
    }

    const b = getEmpBalance(emp, currentYear);
    
    // Dynamic Leave Category filtering
    updateLeaveCategoryDropdown();

    const balBox = document.getElementById('apply-bal-box');
    const info = document.getElementById('apply-bal-info');
    info.style.display='block';

    balBox.style.background='var(--yl)'; balBox.style.borderColor='var(--y)';
    balBox.innerHTML = `<strong>${emp.name}</strong> · ${emp.desg} · ${emp.dept}<br>
      Total Entitled: <strong>${b.total} days</strong> (${b.entitled} earned + ${b.cf} CF) &nbsp;|&nbsp;
      Used: <strong>${b.used}</strong> &nbsp;|&nbsp; Pending: <strong>${b.pending}</strong> &nbsp;|&nbsp;
      <span style="color:${b.balance<=3?'var(--red)':'var(--greend)'};">Balance: <strong>${b.balance} days</strong></span>`;
  }

  function calcLeaveDays() {
    const from = document.getElementById('apply-from').value;
    const to = document.getElementById('apply-to').value;
    const type = document.getElementById('apply-type').value;
    
    // Update category dropdown if dates change (e.g. falls in confirmation month)
    updateLeaveCategoryDropdown();

    if (!from || !to) return;
    const box = document.getElementById('leave-calc-box');

    const isHalfDay = (type === 'halfday_paid' || type === 'halfday_unpaid');
    
    if (isHalfDay && from !== to) {
        document.getElementById('apply-to').value = from;
        calcLeaveDays(); // Recalculate after fixing
        return;
    }

    const calDays = daysBetween(from, to);
    const wDays = workingDaysBetween(from, to);
    const leaveDays = isHalfDay ? 0.5 : wDays;

    const advanceDays = workingDaysBetween(new Date().toISOString().split('T')[0], from) - 1;
    const advanceOk = advanceDays >= POLICY.ADVANCE_NOTICE_DAYS;

    box.style.display = 'block';
    box.innerHTML = `
      📅 <strong>${calDays} calendar days</strong> selected · <strong>${wDays} working days</strong> · <strong>${leaveDays} PL day(s)</strong> will be deducted<br>
      ${advanceOk
        ? `✅ <span style="color:var(--greend);">Submitted with ${advanceDays} working days advance — meets 7-day notice requirement.</span>`
        : `⚠️ <span style="color:var(--orange);">Only ${advanceDays} working day(s) advance notice. Policy requires 7 working days. Manager approval recommended.</span>`}
    `;
    box.style.marginTop = '14px';
  }

  function submitLeave() {
    const empId = document.getElementById('apply-emp').value;
    const from = document.getElementById('apply-from').value;
    const to = document.getElementById('apply-to').value;
    const type = document.getElementById('apply-type').value;
    const reason = document.getElementById('apply-reason').value;
    const notes = document.getElementById('apply-notes').value;
    const leaveAlert = document.getElementById('apply-alert');

    if (!empId) { leaveAlert.innerHTML='<div class="alert alert-err">❌ Select an employee.</div>'; return; }
    if (!from || !to) { leaveAlert.innerHTML='<div class="alert alert-err">❌ Select both from and to dates.</div>'; return; }
    if (new Date(to) < new Date(from)) { leaveAlert.innerHTML='<div class="alert alert-err">❌ To date cannot be before from date.</div>'; return; }

    const emp = getEmployees().find(e => String(e.id) === String(empId));
    if (!emp) { leaveAlert.innerHTML='<div class="alert alert-err">❌ Employee not found.</div>'; return; }
    const b = getEmpBalance(emp, currentYear);


    const wDays = workingDaysBetween(from, to);
    const isHalfDay = (type === 'halfday_paid' || type === 'halfday_unpaid');

    if (isHalfDay && from !== to) {
        leaveAlert.innerHTML='<div class="alert alert-err">❌ Half-day leaves can only be applied for a single date.</div>';
        return;
    }

    const leaveDays = isHalfDay ? 0.5 : wDays;
    const isUnpaid = (type === 'unpaid' || type === 'halfday_unpaid');

    if (!isUnpaid && leaveDays > b.balance) {
      leaveAlert.innerHTML=`<div class="alert alert-err">❌ Insufficient balance. Employee has <strong>${b.balance} days</strong> but requested <strong>${leaveDays} days</strong>.</div>`;
      return;
    }

    leaveAlert.innerHTML = '<div class="alert alert-info">⏳ Submitting request...</div>';

    fetch('{{ route('admin.leavePerformance.store') }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: JSON.stringify({
            employee_id: empId,
            from_date: from,
            to_date: to,
            type: type,
            reason: reason,
            notes: notes
        })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            leaveAlert.innerHTML=`<div class="alert alert-success">✅ ${data.message}</div>`;
            setTimeout(() => {
                closeModal('modal-apply');
                clearApplyForm();
            }, 1500);
            toast('Leave request submitted!', 'ok');
            refreshDashboard();
            if (typeof renderHistory === 'function') renderHistory();
            if (typeof renderBalances === 'function') renderBalances();
        } else {
            leaveAlert.innerHTML=`<div class="alert alert-err">❌ ${data.message}</div>`;
        }
    })
    .catch(err => {
        leaveAlert.innerHTML='<div class="alert alert-err">❌ Something went wrong. Please try again.</div>';
    });
}

  function clearApplyForm() {
    ['apply-emp','apply-type','apply-reason'].forEach(id => { const el=document.getElementById(id); if(el) el.selectedIndex=0; });
    ['apply-from','apply-to','apply-notes'].forEach(id => { const el=document.getElementById(id); if(el) el.value=''; });
    document.getElementById('apply-bal-info').style.display='none';
    document.getElementById('leave-calc-box').style.display='none';
  }

  // ════════════════════════════════════════════════
  // PENDING & HISTORY
  // ════════════════════════════════════════════════
  function leaveRow(l, showActions=true) {
    const statusMap = { approved:'badge-green', rejected:'badge-red', pending:'badge-yellow' };
    return `<tr>
      <td><div style="display:flex;align-items:center;gap:7px;"><div class="av" style="width:26px;height:26px;font-size:10px;">${initials(l.empName)}</div><div><div style="font-weight:600;font-size:12.5px;">${l.empName}</div></div></div></td>
      <td>${l.dept}</td>
      <td>${fmt(l.from)}</td>
      <td>${fmt(l.to)}</td>
      <td style="font-weight:700;text-align:center;">${l.days}</td>
      <td><span class="badge badge-blue">${l.type}</span></td>
      <td>${l.reason}</td>
      <td style="font-size:11px;color:var(--muted);">${fmt(l.appliedOn)}</td>
      <td><span class="badge ${statusMap[l.status]}">${l.status}</span></td>
      ${showActions ? `<td><div style="display:flex;gap:4px;">
        <button class="btn btn-green btn-xs" onclick="openAction('${l.id}')">Review</button>
      </div></td>` : `<td style="font-size:11px;color:var(--muted);">${l.actionedBy||'—'}</td>`}
    </tr>`;
  }

  function renderPending(page = 1) {
    const year = currentYear;
    const isDash = document.getElementById('screen-dashboard')?.classList.contains('active');
    const prefix = isDash ? 'dash-' : '';
    const bodyId = isDash ? 'dash-pending-body' : 'pending-list-body';
    const countId = isDash ? 'dash-pending-total-count' : 'pending-list-total-count';

    const tbody = document.getElementById(bodyId);
    if (!tbody) return;
    
    tbody.style.opacity = '0.5';

    const q = document.getElementById(prefix + 'pending-search')?.value || '';
    const d = document.getElementById(prefix + 'pending-from-date')?.value || '';
    const to = document.getElementById(prefix + 'pending-to-date')?.value || '';
    const t = document.getElementById(prefix + 'pending-type')?.value || '';
    const dept = document.getElementById(prefix + 'pending-dept')?.value || '';
    const status = document.getElementById(prefix + 'pending-status')?.value || '';

    // Dashboard section visibility logic (Hide middle section on filter)
    const midSec = document.getElementById('dash-middle-section');
    if (midSec && isDash) {
        if (q || d || to || t || dept || status) {
            midSec.style.display = 'none';
        } 
        else {
            midSec.style.display = 'grid';
        }
    }

    // Refresh Dashboard stats too
    const params = `search=${q}&from_date=${d}&to_date=${to}&type=${t}&dept=${dept}&status=${status}`;
    refreshDashboard(params);

    fetch(`{{ route('admin.leavePerformance.pending') }}?year=${year}&${params}&page=${page}`, {
        headers: { 
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
    .then(res => res.json())
    .then(data => {
        tbody.style.opacity = '1';
        const countEl = document.getElementById(countId);
        if (countEl) countEl.textContent = data.total;
        // updatePendingCount(data.total); // No longer just pending
        
        if (data.data.length === 0) {
            tbody.innerHTML = '<tr><td colspan="6" class="tbl-empty">No leave applications found</td></tr>';
            document.getElementById('pending-pagination').innerHTML = '';
            return;
        }

        tbody.innerHTML = data.data.map(l => {
            const types = ['casual','sick','privilege','medical','unpaid','compensate','paid','halfday_paid','halfday_unpaid'];
            const typeOptions = types.map(typ => `<option value="${typ}" ${l.type === typ ? 'selected' : ''}>${typ.replace('_',' ')}</option>`).join('');
            const statusMap = { approved:'badge-green', rejected:'badge-red', pending:'badge-yellow', cancelled:'badge-gray' };
            const statusLabel = l.status === 'pending' ? '⏳ Pending' : l.status === 'approved' ? '✅ Approved' : l.status === 'rejected' ? '❌ Rejected' : '⛔ Cancelled';

            return `<tr>
                <td data-label="Employee">
                    <div style="display:flex;align-items:center;gap:10px;">
                        <div class="av">${initials(l.employee.full_name)}</div>
                        <div>
                            <div style="font-weight:600;">${l.employee.full_name}</div>
                            <div style="font-size:11px;color:var(--muted);">${fmt(l.from_date)} - ${fmt(l.to_date)}</div>
                        </div>
                    </div>
                </td>
                <td data-label="Days" style="font-weight:700;text-align:center;">${l.days}</td>
                @if(\App\Helpers\PermissionHelper::checkPermission('leaves-applications', 'edit'))
                <td data-label="Type">
                    ${((l.status === 'pending' || l.status === 'approved') && l.employee_id !== currentEmployeeId) ? `
                    <select class="filter-select" onchange="updateLeaveType(${l.id}, this.value)" style="padding: 4px 8px; font-size: 12px; height: auto;">
                        ${typeOptions}
                    </select>` : `<span class="badge badge-blue">${l.type.replace('_',' ')}</span>`}
                </td>
                @endif
                <td data-label="Reason">
                    <div style="max-width:200px;">
                        ${l.reason.substring(0, 40)}${l.reason.length > 40 ? '...' : ''}
                        <a href="javascript:void(0)" onclick='viewLeaveDetails(${JSON.stringify({
                            name: l.employee.full_name,
                            type: l.type.replace("_"," "),
                            from: fmt(l.from_date),
                            to: fmt(l.to_date),
                            days: l.days,
                            reason: l.reason || ''
                        }).replace(/&/g, "&amp;").replace(/'/g, "&#39;")})'>view</a>
                    </div>
                </td>
                <td data-label="Status"><span class="badge ${statusMap[l.status]}">${statusLabel}</span></td>
                @if(\App\Helpers\PermissionHelper::checkPermission('leaves-applications', 'edit'))
                <td data-label="Actions">
                    <div>
                    ${(l.status === 'pending' && l.employee_id !== currentEmployeeId) ? `
                    <div class="action-btns" style="display:flex;gap:6px;">
                        <button class="btn btn-green btn-xs" onclick="quickAction('${l.id}', 'approve')">✅ Approve</button>
                        <button class="btn btn-red btn-xs" onclick="openAction('${l.id}', '${l.employee.full_name.replace(/'/g, "\\'")}')">❌ Reject</button>
                    </div>` : l.status === 'pending' ? `<div style="font-size:11.5px;font-weight:600;color:var(--muted);">⏳ Pending Approval</div>` : `<div style="font-size:11.5px;font-weight:600;">${l.status === 'approved' ? 'Approved' : 'Rejected'}</div>`}
                    <div style="font-size:10px;color:var(--muted);margin-top:4px;">
                        <b>Applied:</b> ${fmt(l.created_at)}
                    </div>
                    </div>
                </td>
                 @endif
            </tr>`;
        }).join('');

        renderPendingPagination(data);
    })
    .catch(err => {
        tbody.style.opacity = '1';
        toast('Failed to load pending leaves', 'err');
    });
  }

  function renderPendingPagination(pg) {
    const el = document.getElementById('pending-pagination');
    if (!el) return;
    if (pg.last_page <= 1) { el.innerHTML = ''; return; }

    let html = `<div style="font-size:12px;color:var(--muted);">Page ${pg.current_page} of ${pg.last_page}</div><div style="display:flex;gap:5px;">`;
    if (pg.current_page > 1) html += `<button class="btn btn-outline btn-xs" onclick="renderPending(${pg.current_page - 1})">Prev</button>`;
    
    let start = Math.max(1, pg.current_page - 1);
    let end = Math.min(pg.last_page, pg.current_page + 1);
    for (let i = start; i <= end; i++) {
        html += `<button class="btn ${i === pg.current_page ? 'btn-yellow' : 'btn-outline'} btn-xs" onclick="renderPending(${i})">${i}</button>`;
    }
    
    if (pg.current_page < pg.last_page) html += `<button class="btn btn-outline btn-xs" onclick="renderPending(${pg.current_page + 1})">Next</button>`;
    html += `</div>`;
    el.innerHTML = html;
  }

  function resetPendingFilters() {
    ['pending-search','pending-from-date','pending-to-date','pending-type','pending-dept'].forEach(id => {
        const el = document.getElementById(id);
        if (el) {
            el.value = '';
            if (el.tagName === 'SELECT') {
                el.selectedIndex = 0;
            }
        }
    });
    renderPending(1);
  }

  function updateLeaveType(leaveId, newType) {
    fetch(`{{ route('admin.attendance.leaves.update-type', ':id') }}`.replace(':id', leaveId), {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: JSON.stringify({ type: newType })
    })
    .then(res => res.json())
    .then(data => {
        toast('Leave type updated', 'ok');
        renderPending();
    })
    .catch(err => toast('Failed to update type', 'err'));
  }

  function viewLeaveDetails(data) {
    document.getElementById('lv_name').textContent = data.name;
    document.getElementById('lv_type').textContent = data.type;
    document.getElementById('lv_period').textContent = `${data.from} → ${data.to}`;
    document.getElementById('lv_days').textContent = data.days;
    
    const reasonEl = document.getElementById('lv_reason');
    reasonEl.textContent = data.reason;
    
    // ✅ FIX: Teacher ne Enter dabakar line break di ho, toh modal me bhi waise hi dikhane ke liye:
    reasonEl.style.whiteSpace = 'pre-wrap'; 
    
    openModal('leaveViewModal');
}

  function renderHistory(page = 1) {
    histCurrentPage = page;
    const q = document.getElementById('hist-search').value;
    const dept = document.getElementById('hist-dept').value;
    const status = document.getElementById('hist-status').value;
    const from = document.getElementById('hist-from').value;
    const to = document.getElementById('hist-to').value;
    const year = currentYear;

    const tbody = document.getElementById('history-body');
    if (tbody) tbody.style.opacity = '0.5';

    fetch(`{{ route('admin.leavePerformance.history') }}?year=${year}&search=${q}&dept=${dept}&status=${status}&from_date=${from}&to_date=${to}&page=${page}`, {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(res => res.json())
    .then(data => {
        if (tbody) {
            tbody.style.opacity = '1';
            tbody.innerHTML = data.data.length === 0
              ? `<tr><td colspan="10" class="tbl-empty">No records found</td></tr>`
              : data.data.map(l => leaveRow(l, false)).join('');
            
            renderHistoryPagination(data);
        }
    })
    .catch(err => {
        if (tbody) tbody.style.opacity = '1';
        toast('Failed to load history', 'err');
    });
  }

  function renderHistoryPagination(pg) {
    const el = document.getElementById('hist-pagination');
    if (!el) return;
    
    if (pg.last_page <= 1) {
        el.innerHTML = `<div style="font-size:12px;color:var(--muted);">Showing ${pg.total} records</div>`;
        return;
    }

    let html = `<div style="font-size:12px;color:var(--muted);">Page ${pg.current_page} of ${pg.last_page} (${pg.total} total)</div>`;
    html += `<div style="display:flex;gap:5px;">`;
    
    if (pg.current_page > 1) {
        html += `<button class="btn btn-outline btn-xs" onclick="renderHistory(${pg.current_page - 1})">Prev</button>`;
    }
    
    let start = Math.max(1, pg.current_page - 2);
    let end = Math.min(pg.last_page, pg.current_page + 2);
    
    for (let i = start; i <= end; i++) {
        html += `<button class="btn ${i === pg.current_page ? 'btn-yellow' : 'btn-outline'} btn-xs" onclick="renderHistory(${i})">${i}</button>`;
    }
    
    if (pg.current_page < pg.last_page) {
        html += `<button class="btn btn-outline btn-xs" onclick="renderHistory(${pg.current_page + 1})">Next</button>`;
    }
    
    html += `</div>`;
    el.innerHTML = html;
  }

  function resetHistory() {
    document.getElementById('hist-search').value = '';
    document.getElementById('hist-dept').value = '';
    document.getElementById('hist-status').value = '';
    initHistoryDates();
    renderHistory();
  }

  function initHistoryDates() {
    const fromEl = document.getElementById('hist-from');
    const toEl = document.getElementById('hist-to');
    
    if (fromEl) fromEl.value = '';
    if (toEl) toEl.value = '';
  }

  // ════════════════════════════════════════════════
  // APPROVE / REJECT
  // ════════════════════════════════════════════════
  // Obsolete localStorage functions removed

  // ════════════════════════════════════════════════
  // LOP
  // ════════════════════════════════════════════════


  function addLop() {
    const empId = document.getElementById('lop-emp').value;
    const date = document.getElementById('lop-date').value;
    const type = document.getElementById('lop-type');
    const hours = document.getElementById('lop-hours').value;
    const days = parseFloat(document.getElementById('lop-days').value) || 1;
    const reason = document.getElementById('lop-reason').value;

    if (!empId || !date) { toast('Select employee and date', 'err'); return; }
    const emp = getEmployees().find(e=>e.id===empId);
    const lops = getLops();
    lops.push({
      id: genId(), empId, empName: emp.name, dept: emp.dept,
      date, type: type.options[type.selectedIndex].text,
      hours: hours||null, days, reason, addedBy: 'HR Manager',
    });
    saveLops(lops);
    closeModal('modal-lop');
    renderLop();
    toast('LOP entry added', 'ok');
  }

  // ════════════════════════════════════════════════
  // EMPLOYEES
  // ════════════════════════════════════════════════
  function renderEmployees() {
    const q = (document.getElementById('emp-search').value||'').toLowerCase();
    const emps = getEmployees().filter(e=>e.name.toLowerCase().includes(q)||e.id.toLowerCase().includes(q));
    document.getElementById('employees-body').innerHTML = emps.map(e=>{
      const doj = new Date(e.doj);
      const probEnd = new Date(doj); probEnd.setDate(probEnd.getDate()+90);
      const today = new Date();
      const autoConfirmed = probEnd <= today && e.status === 'probation';
      return `<tr>
        <td><div style="display:flex;align-items:center;gap:8px;">
          <div class="av">${initials(e.name)}</div>
          <div><div style="font-weight:600;">${e.name}</div><div style="font-size:10.5px;color:var(--muted);">${e.desg}</div></div>
        </div></td>
        <td style="font-family:'DM Mono',monospace;font-size:11px;">${e.id}</td>
        <td>${e.desg}</td>
        <td>${e.dept}</td>
        <td style="font-size:11.5px;">${fmt(e.doj)}</td>
        <td><span class="badge ${e.status==='active'?'badge-green':'badge-orange'}">${e.status==='active'?'Active':'Probation'}</span>
            ${autoConfirmed?'<span class="badge badge-blue" style="margin-left:4px;font-size:9px;">Confirm?</span>':''}</td>
        <td style="font-size:11.5px;color:${probEnd<=today?'var(--greend)':'var(--orange)'};">${fmt(probEnd.toISOString().split('T')[0])}</td>
        <td>
          ${e.status==='probation'&&autoConfirmed?`<button class="btn btn-green btn-xs" onclick="confirmEmp('${e.id}')">Confirm</button>`:''}
          <button class="btn btn-outline btn-xs" onclick="deleteEmp('${e.id}')" style="margin-left:4px;">✕</button>
        </td>
      </tr>`;
    }).join('');
  }

  function addEmployee() {
    const name = document.getElementById('nemp-name').value.trim();
    const id = document.getElementById('nemp-id').value.trim();
    const doj = document.getElementById('nemp-doj').value;
    if (!name || !id || !doj) { toast('Name, ID & Joining Date are required', 'err'); return; }

    const emps = getEmployees();
    if (emps.find(e=>e.id===id)) { toast('Employee ID already exists', 'err'); return; }
    emps.push({
      id, name,
      desg: document.getElementById('nemp-desg').value,
      dept: document.getElementById('nemp-dept').value,
      doj, status: document.getElementById('nemp-status').value,
      sal: parseInt(document.getElementById('nemp-sal').value)||25000,
      cf: Math.min(6, parseInt(document.getElementById('nemp-cf').value)||0),
    });
    save('employees', emps);
    closeModal('modal-emp');
    renderEmployees();
    populateApplyEmp();
    toast('Employee added!', 'ok');
  }

  function confirmEmp(id) {
    const emps = getEmployees();
    const e = emps.find(e=>e.id===id);
    if(e) e.status='active';
    save('employees', emps);
    renderEmployees();
    toast(e.name + ' confirmed as permanent employee!', 'ok');
  }

  function deleteEmp(id) {
    if (!confirm('Remove this employee from the leave system?')) return;
    save('employees', getEmployees().filter(e=>e.id!==id));
    renderEmployees();
    toast('Employee removed', 'ok');
  }

  // ════════════════════════════════════════════════
  // REPORTS (Obsolete local storage version removed, handled by server-side reports function)
  // ════════════════════════════════════════════════

  // ════════════════════════════════════════════════
  // EXPORTS
  // ════════════════════════════════════════════════
  function exportBalances() {
    const q = document.getElementById('bal-search').value;
    const dept = document.getElementById('bal-dept').value;
    const sf = document.getElementById('bal-status-filter').value;
    const year = currentYear;

    toast('Preparing export...', 'ok');
    
    fetch(`{{ route('admin.leavePerformance.balances') }}?year=${year}&search=${q}&dept=${dept}&status=${sf}&per_page=5000`, {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(res => res.json())
    .then(data => {
        const rows = [['Name','ID','Department','Designation','Status','Joining Date','CF','Total Entitled','Used','Pending','Balance']];
        data.balances.forEach(b => {
            rows.push([
                b.name,
                b.code,
                b.dept,
                b.desg,
                b.status,
                b.doj,
                b.cf,
                b.total,
                b.used,
                b.pending,
                b.balance
            ]);
        });
        downloadCSV(rows, 'Leave_Balances_' + currentYear + '.csv');
        toast('Export complete', 'ok');
    })
    .catch(err => {
        toast('Export failed', 'err');
    });
  }

  function exportHistory() {
    const year = currentYear;
    const dept = document.getElementById('hist-dept').value;
    const st = document.getElementById('hist-status').value;
    const from = document.getElementById('hist-from').value;
    const to = document.getElementById('hist-to').value;
    const q = document.getElementById('hist-search').value;

    toast('Preparing history export...', 'ok');
    
    fetch(`{{ route('admin.leavePerformance.history') }}?year=${year}&dept=${dept}&status=${st}&from_date=${from}&to_date=${to}&search=${q}&page=${histCurrentPage}`, {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(res => res.json())
    .then(data => {
        const rows = [['Employee','Dept','From','To','Days','Type','Reason','Applied On','Status','Actioned By']];
        data.data.forEach(l => {
            rows.push([
                l.empName,
                l.dept,
                l.from,
                l.to,
                l.days,
                l.type,
                l.reason,
                l.appliedOn,
                l.status,
                l.actionedBy
            ]);
        });
        downloadCSV(rows, 'Leave_History_' + year + '.csv');
        toast('Export complete', 'ok');
    })
    .catch(err => {
        toast('Export failed', 'err');
    });
  }

  function exportLop() {
    const year = currentYear;
    toast('Preparing LOP export...', 'ok');
    
    fetch(`{{ route('admin.leavePerformance.lopData') }}?year=${year}`, {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(res => res.json())
    .then(data => {
        const rows = [['Employee','Dept','Date','Type','Hours','Days','Reason','Salary Impact','Added By']];
        data.forEach(l => {
            rows.push([
                l.name,
                l.dept,
                l.date,
                l.type,
                l.hours,
                l.days,
                l.reason,
                l.salary_impact,
                l.added_by
            ]);
        });
        downloadCSV(rows, 'LOP_Register_' + year + '.csv');
        toast('Export complete', 'ok');
    })
    .catch(err => {
        toast('Export failed', 'err');
    });
  }

  function downloadCSV(rows, filename) {
    const csv = rows.map(r=>r.map(c=>'"'+String(c).replace(/"/g,'""')+'"').join(',')).join('\n');
    const a = document.createElement('a');
    a.href = 'data:text/csv;charset=utf-8,' + encodeURIComponent(csv);
    a.download = filename; a.click();
  }

  // ════════════════════════════════════════════════
  // MODAL & MISC
  // ════════════════════════════════════════════════
  function openModal(id) { document.getElementById(id).classList.add('open'); }
  function closeModal(id) { document.getElementById(id).classList.remove('open'); }
  document.querySelectorAll('.modal-overlay').forEach(m=>m.addEventListener('click',e=>{if(e.target===m)m.classList.remove('open');}));

  function updatePendingCount(count) {
    const n = count !== undefined ? count : getLeaves().filter(l=>l.status==='pending'&&(!currentYear || l.year==currentYear)).length;
    document.getElementById('pending-count').textContent = n;
    document.getElementById('pending-count').style.display = n>0 ? 'inline-block' : 'none';
  }

  let lopDatesInitialized = false;
  
  function renderLop(page = 1) {
    lopCurrentPage = page;
    const year = currentYear;
    
    // Check if dates are uninitialized and initialize them if needed (only once)
    const fromInput = document.getElementById('lop-from');
    if (fromInput && !lopDatesInitialized) {
        initLopDates();
        lopDatesInitialized = true;
    }
    
    const q = document.getElementById('lop-search')?.value || '';
    const from = document.getElementById('lop-from')?.value || '';
    const to = document.getElementById('lop-to')?.value || '';
    const type = document.getElementById('lop-type-filter')?.value || '';
    const dept = document.getElementById('lop-dept')?.value || '';
    const month = document.getElementById('lop-month')?.value || '';
    
    const body = document.getElementById('lop-body');
    if (body) body.style.opacity = '0.5';

    fetch(`{{ route('admin.leavePerformance.lopData') }}?year=${year}&page=${page}&search=${q}&from_date=${from}&to_date=${to}&type=${type}&dept=${dept}&month=${month}`, {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(res => res.json())
    .then(data => {
        let html = '';
        if (data.data.length === 0) {
            html = `<tr><td colspan="9" class="tbl-empty">No LOP entries found</td></tr>`;
        } else {
            data.data.forEach(l => {
                html += `<tr>
                    <td><div style="display:flex;align-items:center;gap:7px;"><div class="av" style="width:26px;height:26px;font-size:10px;">${initials(l.name)}</div><div><strong>${l.name}</strong></div></div></td>
                    <td>${l.dept}</td>
                    <td>${l.date}</td>
                    <td><span class="badge badge-gray">${l.type}</span></td>
                    <td style="text-align:center;">${l.hours}</td>
                    <td style="text-align:center;font-weight:700;color:var(--red);">${l.days}</td>
                    <td><span title="${l.reason}">${l.reason}</span></td>
                    <td style="font-weight:700;color:var(--redd);">${l.salary_impact} </td>
                    <td style="font-size:11px;color:var(--muted);">${l.added_by}</td>
                </tr>`;
            });
        }
        if (body) {
            body.style.opacity = '1';
            body.innerHTML = html;
            renderLopPagination(data);
        }
    })
    .catch(err => {
        console.error('LOP fetch error:', err);
        if (body) body.style.opacity = '1';
        toast('Failed to load LOP data', 'err');
    });
  }
  
  function initLopDates() {
    const fromEl = document.getElementById('lop-from');
    const toEl = document.getElementById('lop-to');
    
    if (fromEl) fromEl.value = '';
    if (toEl) toEl.value = '';
  }

  function resetLop() {
    if (document.getElementById('lop-search')) document.getElementById('lop-search').value = '';
    if (document.getElementById('lop-dept')) document.getElementById('lop-dept').selectedIndex = 0;
    if (document.getElementById('lop-type-filter')) document.getElementById('lop-type-filter').selectedIndex = 0;
    if (document.getElementById('lop-month')) document.getElementById('lop-month').selectedIndex = 0;
    if (document.getElementById('lop-from')) document.getElementById('lop-from').value = '';
    if (document.getElementById('lop-to')) document.getElementById('lop-to').value = '';
    renderLop(1);
  }

  function renderLopPagination(pg) {
    const el = document.getElementById('lop-pagination');
    if (!el) return;
    
    if (pg.last_page <= 1) {
        el.innerHTML = `<div style="font-size:12px;color:var(--muted);">Showing ${pg.total} records</div>`;
        return;
    }

    let html = `<div style="font-size:12px;color:var(--muted);">Page ${pg.current_page} of ${pg.last_page} (${pg.total} total)</div>`;
    html += `<div style="display:flex;gap:5px;">`;
    
    if (pg.current_page > 1) {
        html += `<button class="btn btn-outline btn-xs" onclick="renderLop(${pg.current_page - 1})">Prev</button>`;
    }
    
    let start = Math.max(1, pg.current_page - 2);
    let end = Math.min(pg.last_page, pg.current_page + 2);
    
    for (let i = start; i <= end; i++) {
        html += `<button class="btn ${i === pg.current_page ? 'btn-yellow' : 'btn-outline'} btn-xs" onclick="renderLop(${i})">${i}</button>`;
    }
    
    if (pg.current_page < pg.last_page) {
        html += `<button class="btn btn-outline btn-xs" onclick="renderLop(${pg.current_page + 1})">Next</button>`;
    }
    
    html += `</div>`;
    el.innerHTML = html;
  }

  function renderReports(page = 1) {
    cfCurrentPage = page;
    const months = [
        'JAN', 'FEB', 'MAR', 'APR', 'MAY', 'JUN',
        'JUL', 'AUG', 'SEP', 'OCT', 'NOV', 'DEC'
    ];
    const month = months[new Date().getMonth()]
    const year = currentYear;
    const screen = document.getElementById('screen-reports');
    if (!screen) { console.error('Reports screen not found'); return; }
    
    screen.style.opacity = '0.5';

    console.log('Fetching reports for year:', year);

    fetch(`{{ route('admin.leavePerformance.reports') }}?year=${year}&month=${month}&page=${page}`, {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(res => {
        if (!res.ok) throw new Error('Network response was not ok: ' + res.status);
        return res.json();
    })
    .then(data => {
        console.log('Reports data received:', data);
        screen.style.opacity = '1';
        
        // 1. Stats
        try {
            document.getElementById('rep-total-pl').textContent = parseFloat(data.stats.totalPL || 0).toFixed(1);
            document.getElementById('rep-total-lop').textContent = parseFloat(data.stats.totalLOP || 0).toFixed(1);
            document.getElementById('rep-avg-bal').textContent = parseFloat(data.stats.avgBal || 0).toFixed(1);
            document.getElementById('rep-active-emp').textContent = data.stats.activeEmps;
        } catch(e) { console.warn('Stats elements error:', e); }

        // 2. Dept Summary
        let deptHtml = '';
        data.deptData.forEach(d => {
            deptHtml += `<tr>
                <td><strong>${d.name}</strong></td>
                <td style="text-align:center;">${d.emps}</td>
                <td style="text-align:center;font-weight:700;color:var(--greend);">${d.used}</td>
                <td style="text-align:center;font-weight:700;color:var(--orange);">${d.pending}</td>
                <td style="text-align:center;font-weight:700;color:var(--red);">${d.lop}</td>
                <td style="text-align:center;font-weight:700;">${d.avg_bal}</td>
            </tr>`;
        });
        document.getElementById('dept-report-body').innerHTML = deptHtml || '<tr><td colspan="6" class="tbl-empty">No data</td></tr>';

        // 3. Top Takers
        let topHtml = '';
        data.topTakers.forEach(t => {
            const riskClass = t.risk === 'High' ? 'badge-red' : (t.risk === 'Medium' ? 'badge-orange' : 'badge-green');
            topHtml += `<tr>
                <td><strong>${t.name}</strong></td>
                <td>${t.dept}</td>
                <td style="text-align:center;font-weight:700;color:var(--greend);">${t.used}</td>
                <td style="text-align:center;font-weight:700;">${t.bal}</td>
                <td><span class="badge ${riskClass}">${t.risk}</span></td>
            </tr>`;
        });
        document.getElementById('top-takers-body').innerHTML = topHtml || '<tr><td colspan="5" class="tbl-empty">No data</td></tr>';

        // 4. CF Preview
        let cfHtml = '';
        data.cfPreview.data.forEach(p => {
            cfHtml += `<tr>
                <td><strong>${p.name}</strong> <span style="font-size:10px;color:var(--muted);">${p.dept}</span></td>
                <td style="text-align:center;font-weight:700;">${p.bal}</td>
                <td style="text-align:center;font-weight:700;color:var(--greend);">${p.allowed}</td>
                <td style="text-align:center;font-weight:700;color:var(--red);">${p.lapsing}</td>
                <td style="text-align:center;font-weight:700;color:var(--blue);">${p.opening}</td>
            </tr>`;
        });
        document.getElementById('cf-preview-body').innerHTML = cfHtml || '<tr><td colspan="5" class="tbl-empty">No data</td></tr>';
        renderCfPagination(data.cfPreview);
    })
    .catch(err => {
        console.error('Fetch error:', err);
        screen.style.opacity = '1';
        toast('Failed to load reports: ' + err.message, 'err');
    });
  }

  function renderCfPagination(pg) {
    const el = document.getElementById('cf-pagination');
    if (!el) return;
    
    if (pg.last_page <= 1) {
        el.innerHTML = `<div style="font-size:12px;color:var(--muted);">Showing ${pg.total} records</div>`;
        return;
    }

    let html = `<div style="font-size:12px;color:var(--muted);">Page ${pg.current_page} of ${pg.last_page} (${pg.total} total)</div>`;
    html += `<div style="display:flex;gap:5px;">`;
    
    if (pg.current_page > 1) {
        html += `<button class="btn btn-outline btn-xs" onclick="renderReports(${pg.current_page - 1})">Prev</button>`;
    }
    
    let start = Math.max(1, pg.current_page - 2);
    let end = Math.min(pg.last_page, pg.current_page + 2);
    
    for (let i = start; i <= end; i++) {
        html += `<button class="btn ${i === pg.current_page ? 'btn-yellow' : 'btn-outline'} btn-xs" onclick="renderReports(${i})">${i}</button>`;
    }
    
    if (pg.current_page < pg.last_page) {
        html += `<button class="btn btn-outline btn-xs" onclick="renderReports(${pg.current_page + 1})">Next</button>`;
    }
    
    html += `</div>`;
    el.innerHTML = html;
  }
  

  // ════════════════════════════════════════════════
  // LEAVE ACTIONS (AJAX)
  // ════════════════════════════════════════════════
  async function quickAction(id, status) {
    if (status === 'approve') {
        const result = await Swal.fire({
            title: 'Approve Leave?',
            text: "Are you sure you want to approve this request?",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: 'var(--green)',
            cancelButtonColor: 'var(--muted)',
            confirmButtonText: '✅ Yes, Approve',
            cancelButtonText: 'Cancel'
        });

        if (!result.isConfirmed) return;
    }
    if (status === 'reject') {
        // For quick reject, we open the modal to get a reason
        openAction(id);
        return;
    }
    
    const url = status === 'approve' 
        ? `{{ route('admin.attendance.leaves.approve', ':id') }}`.replace(':id', id)
        : `{{ route('admin.attendance.leaves.reject', ':id') }}`.replace(':id', id);

    fetch(url, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
        }
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            Swal.fire({
                title: 'Success!',
                text: data.message || 'Leave processed successfully.',
                icon: 'success',
                timer: 2000,
                showConfirmButton: false
            });
            if (typeof renderPending === 'function') renderPending();
            if (typeof refreshDashboard === 'function') refreshDashboard();
            updatePendingCount();
        } else {
            Swal.fire('Error', data.message || 'Failed to process action', 'error');
        }
    })
    .catch(err => Swal.fire('Error', 'Server communication failed', 'error'));
  }

  function showRejectModal(id, name) {
      openAction(id, name);
  }

  function openAction(id, name = 'this employee') {
      const modal = document.getElementById('modal-action');
      if (!modal) return;
      
      const details = document.getElementById('action-details');
      if (details) {
          details.innerHTML = `Are you sure you want to reject leave for <strong>${name}</strong>?`;
      }
      
      modal.dataset.id = id;
      openModal('modal-action');
  }

  function processAction(status) {
      const id = document.getElementById('modal-action').dataset.id;
      const remarks = document.getElementById('action-remarks').value.trim();

      if (status === 'rejected' && !remarks) {
          toast('Please enter a rejection reason', 'err');
          document.getElementById('action-remarks').focus();
          return;
      }

      const formData = new FormData();
      formData.append('_token', '{{ csrf_token() }}');
      formData.append('rejection_reason', remarks);

      fetch(`{{ route('admin.attendance.leaves.reject', ':id') }}`.replace(':id', id), {
          method: 'POST',
          body: formData,
          headers: {
              'X-Requested-With': 'XMLHttpRequest',
              'Accept': 'application/json'
          }
      })
      .then(res => res.json())
      .then(data => {
          if (data.success) {
              toast(data.message, 'ok');
              closeModal('modal-action');
              document.getElementById('action-remarks').value = '';
              if (typeof renderPending === 'function') renderPending();
              if (typeof refreshDashboard === 'function') refreshDashboard();
              updatePendingCount();
          } else {
              toast(data.message || 'Error processing action', 'err');
          }
      })
      .catch(err => toast('Server error', 'err'));
  }

  function updateLeaveType(id, type) {
      const formData = new FormData();
      formData.append('_token', '{{ csrf_token() }}');
      formData.append('type', type);

      fetch(`{{ route('admin.attendance.leaves.update-type', ':id') }}`.replace(':id', id), {
          method: 'POST',
          body: formData,
          headers: {
              'X-Requested-With': 'XMLHttpRequest',
              'Accept': 'application/json'
          }
      })
      .then(res => res.json())
      .then(data => {
          if (data.success) {
              toast('Leave type updated', 'ok');
          } else {
              toast('Failed to update type', 'err');
          }
      })
      .catch(err => toast('Server error', 'err'));
  }
  // ════════════════════════════════════════════════
  // BOOT
  // ════════════════════════════════════════════════
  initHistoryDates();
  renderDashboard();
  populateApplyEmp();
  updatePendingCount();
  </script>

@endpush




