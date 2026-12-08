@extends('layouts.admin')
@section('title', 'Employee Task Report - Task Dashboard')
@section('page-title', 'Employee Report')
@section('page-sub', 'Performance by individual')
<link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}">
@section('content')

    @php
        $routePrefix = request()->routeIs('staff.*') ? 'staff' : 'admin';
    @endphp
    <style>
        /* :root {
            --y: #F5C400;
            --yd: #C49A00;
            --yl: #FFFADC;
            --k: #0A0A0A;
            --k2: #141414;
            --k3: #222;
            --w: #fff;
            --g1: #F5F4F0;
            --g2: #ECEAE3;
            --g3: #E0DDD5;
            --text: #1A1A1A;
            --muted: #7A7672;
            --border: #E0DDD5;
            --green: #1A9E5C;
            --greenl: #E6F7EE;
            --greend: #127240;
            --red: #D93B3B;
            --redl: #FDEAEA;
            --redd: #A02020;
            --blue: #2B5CE6;
            --bluel: #EBF0FF;
            --radius: 10px;
            --shadow: 0 2px 16px rgba(0, 0, 0, 0.07);
        } */

        /* ── PAGE HDR ── */
        .page-hdr {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            margin-bottom: 18px;
            flex-wrap: wrap;
            gap: 10px;
        }

        .page-hdr h2 {
            font-family: 'Syne', sans-serif;
            font-size: 18px;
            font-weight: 800;
        }

        .page-hdr p {
            font-size: 12px;
            color: var(--muted);
            margin-top: 2px;
        }

        /* ── BTNS ── */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            border-radius: 7px;
            font-family: 'DM Sans', sans-serif;
            font-size: 12.5px;
            font-weight: 600;
            cursor: pointer;
            border: none;
            transition: all 0.15s;
        }

        .btn-yellow {
            background: var(--y);
            color: var(--k);
        }

        .btn-outline {
            background: transparent;
            color: var(--text);
            border: 1.5px solid var(--border);
        }

        .btn-sm {
            padding: 5px 12px;
            font-size: 11.5px;
        }

        .btn-xs {
            padding: 3px 9px;
            font-size: 11px;
            border-radius: 5px;
        }

        /* ── CARD ── */
        .card {
            background: var(--w);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            overflow: hidden;
            margin-bottom: 16px;
        }

        .card-hdr {
            padding: 13px 18px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .card-hdr-title {
            font-family: 'Syne', sans-serif;
            font-size: 13px;
            font-weight: 700;
        }

        /* ── TABLE ── */
        .tbl-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12.5px;
        }

        thead th {
            background: var(--k);
            color: var(--y);
            font-family: 'Syne', sans-serif;
            font-size: 9.5px;
            font-weight: 700;
            letter-spacing: 0.7px;
            text-transform: uppercase;
            padding: 9px 14px;
            text-align: left;
            white-space: nowrap;
        }

        tbody tr {
            border-bottom: 1px solid var(--border);
            transition: background 0.1s;
        }

        tbody tr:hover {
            background: #fafaf7;
        }

        tbody td {
            padding: 10px 14px;
            vertical-align: middle;
        }

        .tbl-empty {
            text-align: center;
            padding: 40px;
            color: var(--muted);
            font-size: 13px;
        }

        /* ── AVATAR ── */
        .av {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: var(--y);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 11px;
            color: var(--k);
            flex-shrink: 0;
            font-family: 'Syne', sans-serif;
        }

        /* ── DEPT PILL ── */
        .dept-pill {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 20px;
            font-size: 9.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .d-Sales {
            background: #fff0e0;
            color: #b05000;
        }

        .d-Digital {
            background: var(--purplel);
            color: var(--purple);
        }

        .d-Technology {
            background: var(--bluel);
            color: var(--blue);
        }

        .d-Operations {
            background: var(--teall);
            color: var(--teal);
        }

        .d-HR {
            background: var(--pinkl);
            color: var(--pink);
        }

        .d-Finance {
            background: var(--greenl);
            color: var(--greend);
        }

        .d-Admin {
            background: var(--g2);
            color: var(--muted);
        }

        /* ── BADGE ── */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 2px 9px;
            border-radius: 20px;
            font-size: 10.5px;
            font-weight: 700;
            white-space: nowrap;
        }

        .badge-green {
            background: var(--greenl);
            color: var(--greend);
        }

        .badge-red {
            background: var(--redl);
            color: var(--redd);
        }

        .badge-gray {
            background: var(--g2);
            color: var(--muted);
        }

        /* ── FILTER ROW ── */
        .filter-row {
            display: flex;
            justify-content: end;
            gap: 10px;
            margin-bottom: 20px;
        }

        .search-box {
            display: flex;
            align-items: center;
            gap: 8px;
            background: var(--w);
            border: 1.5px solid var(--border);
            border-radius: 7px;
            padding: 7px 12px;
            flex: 2;
        }

        .search-box input {
            border: none;
            background: transparent;
            outline: none;
            font-size: 13px;
            width: 100%;
            padding: 0;
        }

        .filter-sel {
            border: 1.5px solid var(--border);
            border-radius: 7px;
            padding: 7px 12px;
            font-size: 12.5px;
            background: var(--w);
            outline: none;
            cursor: pointer;
            flex: 1;
        }

        /* ── MODAL ── */
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.55);
            z-index: 9999;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
            backdrop-filter: blur(2px);
        }

        .modal-overlay.open {
            display: flex;
        }

        .modal {
            background: var(--w);
            border-radius: 14px;
            width: 100%;
            max-width: 850px;
            max-height: 92vh;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            display: flex;
            flex-direction: column;
        }

        .modal-hdr {
            background: var(--k);
            padding: 16px 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .modal-hdr h3 {
            font-family: 'Syne', sans-serif;
            font-size: 14px;
            font-weight: 700;
            color: var(--y);
            margin: 0;
        }

        .modal-close {
            color: rgba(255, 255, 255, 0.4);
            cursor: pointer;
            font-size: 18px;
        }

        .modal-body {
            padding: 22px;
            overflow-y: auto;
        }

        .filter-sel {
            padding: 9px 12px;
        }

        .reset-btn-box {
            padding: 9px 12px;
        }

        .filter-input-box {
            width: 100%;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
        }

         .emp-all-task-card-box{
            display:grid;grid-template-columns:repeat(3,1fr);
            gap:10px;
            margin-bottom:18px;
            }


        @media (max-width: 1199px) {
            .filter-input-box {
                grid-template-columns: repeat(2, 1fr);
            }

            .filter-row {
                flex-wrap: wrap;
            }
        }

        @media (max-width:991px) {
            .card {
                background: transparent;
                box-shadow: none;
            }

            .employee-task-table,
            .employee-task-table thead,
            .employee-task-table tbody,
            .employee-task-table th,
            .employee-task-table td,
            .employee-task-table tr {
                display: block;
                width: 100%;
            }

            .employee-task-table thead {
                display: none;
            }

            .employee-task-table tr {
                background: #fff;
                border: 1px solid #ddd;
                border-radius: 10px;
                margin-bottom: 15px;
                padding: 10px;
            }

            .employee-task-table td {
                position: relative;
                padding: 10px 10px 10px 42%;
                border: none;
                border-bottom: 1px solid #eee;
                text-align: right !important;
                /* Content right side */
                min-height: 42px;
            }

            .employee-task-table td:last-child {
                border-bottom: none;
            }

            .employee-task-table td::before {
                position: absolute;
                left: 10px;
                top: 10px;
                width: 35%;
                text-align: left;
                font-weight: 600;
                color: #555;
            }

            .employee-task-table td:nth-of-type(1)::before {
                content: "Employee";
            }

            .employee-task-table td:nth-of-type(2)::before {
                content: "Dept";
            }

            .employee-task-table td:nth-of-type(3)::before {
                content: "Total Assigned";
            }

            .employee-task-table td:nth-of-type(4)::before {
                content: "Completed";
            }

            .employee-task-table td:nth-of-type(5)::before {
                content: "In Progress";
            }

            .employee-task-table td:nth-of-type(6)::before {
                content: "Completion Rate";
            }

            .employee-task-table td:nth-of-type(7)::before {
                content: "On-Time Rate";
            }

            .employee-task-table td:nth-of-type(8)::before {
                content: "Avg TAT";
            }

            .employee-task-table td:nth-of-type(9)::before {
                content: "Workload";
            }

            .employee-task-table td:nth-of-type(10)::before {
                content: "Action";
            }

            /* Employee column */
            .employee-task-table td:first-child>div {
                justify-content: flex-end;
            }

            /* Progress bar columns */
            /* .employee-task-table td:nth-child(6),
                        .employee-task-table td:nth-child(7),
                        .employee-task-table td:nth-child(9){
                            text-align:left !important;
                        } */

            .employee-task-table td:nth-child(10) button {
                width: auto;
                float: right;
            }

            @media (max-width: 991px){
                .emp-report-table-box,
                .emp-report-table-box tbody,
                .emp-report-table-box tr,
                .emp-report-table-box td{
                    display:block;
                    width:100%;
                }

                .emp-report-table-box thead{
                    display:none;
                }

                .emp-report-table-box tr{
                    border:1px solid var(--border);
                    border-radius:10px;
                    margin-bottom:15px;
                    padding:10px;
                    background:#fff;
                }

                .emp-report-table-box td{
                    display:flex;
                    justify-content:space-between;
                    align-items:center;
                    gap:15px;
                    padding:8px 0 !important;
                    border:none;
                    text-align:right;
                    max-width:100% !important;
                    white-space:normal !important;
                }

                .emp-report-table-box td::before{
                    content:attr(data-label);
                    font-weight:700;
                    color:var(--k);
                    text-align:left;
                    flex-shrink:0;
                }

                .emp-report-table-box td[data-label="Task"]{
                    flex-direction:column;
                    align-items:flex-start;
                    text-align:left;
                }

                .emp-report-table-box td[data-label="Task"]::before{
                    margin-bottom:4px;
                }

                .emp-report-table-box td[data-label="Progress"]{
                    flex-direction:column;
                    align-items:flex-start;
                }

                .emp-report-table-box td[data-label="Progress"] > *{
                    width:100%;
                }
            }
        }

        @media (max-width: 767px) {
            .filter-input-box {
                grid-template-columns: repeat(1, 1fr);
            }
        }

        @media (max-width: 575px) {
            .input-02 {
                flex-wrap: wrap;
            }
            .emp-all-task-card-box{
            display:grid;grid-template-columns:repeat(2,1fr);
            }
        }
    </style>

    <div class="emplyee-task-report-section">
        <div class="page-hdr">
            <div>
                <h2>Employee Task Report</h2>
                <p>Individual task load, delivery rate and performance</p>
            </div>
            <div style="display:flex;gap:8px;">
                <a href="{{ route($routePrefix . '.tasksPerformance.index') }}" class="btn btn-outline btn-sm">← Back to
                    Dashboard</a>
                <button class="btn btn-outline btn-sm" onclick="exportEmpReport()">↓ Export</button>
            </div>
        </div>

        <div class="filter-row">
            <div class="filter-input-box">
                <div class="search-box">
                    🔍<input type="text" id="er-search" placeholder="Search employee…" oninput="renderEmpReport()">
                </div>

                <div class="input-02"
                    style="display:flex; align-items:center; gap:5px; background:var(--w); border:1.5px solid var(--border); border-radius:7px; padding:3px 8px;">
                    <span style="font-size:9px; font-weight:800; color:var(--muted); text-transform:uppercase;">From</span>
                    <input type="date" id="er-from"
                        style="border:none; background:transparent; padding:7px 2px; font-size:11.5px; width:115px; outline:none;"
                        onchange="renderEmpReport()">
                    <span
                        style="font-size:9px; font-weight:800; color:var(--muted); text-transform:uppercase; margin-left:4px;">To</span>
                    <input type="date" id="er-to"
                        style="border:none; background:transparent; padding:7px 2px; font-size:11.5px; width:115px; outline:none;"
                        onchange="renderEmpReport()">
                </div>

                <select class="filter-sel" id="er-dept" onchange="renderEmpReport()">
                    <option value="">All Depts</option>
                    @foreach ($departments as $dept)
                        <option>{{ $dept->name }}</option>
                    @endforeach
                </select>

                <select class="filter-sel" id="er-sort" onchange="renderEmpReport()">
                    <option value="completion">Sort: Completion Rate</option>
                    <option value="ontime">Sort: On-Time Rate</option>
                    <option value="total">Sort: Total Tasks</option>
                    <option value="overdue">Sort: Overdue Count</option>
                </select>
            </div>

            <div class="reset-btn">
                <button class="btn btn-outline btn-sm reset-btn-box" onclick="resetFilters()"
                    style="flex-shrink:0; white-space:nowrap;">🔄 Reset</button>
            </div>
        </div>

        <div class="card">
            <div class="tbl-wrap">
                <table class="employee-task-table">
                    <thead>
                        <tr>
                            <th>Employee</th>
                            <th>Dept</th>
                            <th>Total Assigned</th>
                            <th>Completed</th>
                            <th>In Progress</th>
                            <th>Completion Rate</th>
                            <th>On-Time Rate</th>
                            <th>Avg TAT (days)</th>
                            <th>Workload</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="emp-report-body"></tbody>
                </table>
            </div>
            <div id="pagination-controls"
                style="padding:15px; display:flex; justify-content:center; gap:10px; border-top:1px solid var(--border);">
            </div>
        </div>
        <!-- EMP TASKS MODAL -->
        <div class="modal-overlay" id="modal-emp-tasks" onclick="if(event.target===this)closeModal('modal-emp-tasks')">
            <div class="modal">
                <div class="modal-hdr">
                    <h3 id="emp-tasks-title">Employee Tasks</h3>
                    <span class="modal-close" onclick="closeModal('modal-emp-tasks')">✕</span>
                </div>
                <div class="modal-body" id="emp-tasks-body">
                    <!-- Dynamic content -->
                </div>
            </div>
        </div>
    </div>


@endsection

@push('scripts')
    <script>
        var EMPLOYEES = Object.values(@json($employees));
        var currentFilteredEmps = EMPLOYEES;
        var currentVisibleEmps = [];

        var STATUS_META = {
            todo: {
                label: 'To Do',
                color: 'var(--muted)',
                badge: 'badge-gray',
                col: 0
            },
            inprogress: {
                label: 'In Progress',
                color: 'var(--blue)',
                badge: 'badge-blue',
                col: 1
            },
            pending: {
                label: 'Pending',
                color: 'var(--muted)',
                badge: 'badge-gray',
                col: 0
            },
            in_progress: {
                label: 'In Progress',
                color: 'var(--blue)',
                badge: 'badge-blue',
                col: 1
            },
            review: {
                label: 'In Review',
                color: 'var(--purple)',
                badge: 'badge-purple',
                col: 2
            },
            done: {
                label: 'Completed',
                color: 'var(--green)',
                badge: 'badge-green',
                col: 3
            },
            completed: {
                label: 'Completed',
                color: 'var(--green)',
                badge: 'badge-green',
                col: 3
            },
            reassigned: {
                label: 'Reassigned',
                color: 'var(--muted)',
                badge: 'badge-gray',
                col: 0
            },
            cancelled: {
                label: 'Cancelled',
                color: 'var(--red)',
                badge: 'badge-red',
                col: 0
            },
        };

        var PRI_META = {
            critical: {
                label: 'Critical',
                badge: 'pri-critical',
                card: 'pri-critical-card',
                icon: '🔴'
            },
            high: {
                label: 'High',
                badge: 'pri-high',
                card: 'pri-high-card',
                icon: '🟠'
            },
            medium: {
                label: 'Medium',
                badge: 'pri-medium',
                card: 'pri-medium-card',
                icon: '🔵'
            },
            low: {
                label: 'Low',
                badge: 'pri-low',
                card: 'pri-low-card',
                icon: '🟢'
            },
        };

        // UTILS
        function initials(n) {
            return n.split(' ').map(w => w[0]).join('').toUpperCase().slice(0, 2);
        }

        function fmt(d) {
            if (!d) return '—';
            return new Date(d).toLocaleDateString('en-IN', {
                day: '2-digit',
                month: 'short',
                year: 'numeric'
            });
        }

        function isOverdue(task) {
            return task.status !== 'completed' && task.due && new Date(task.due) < new Date();
        }

        function taskStatus(task) {
            return task.status;
        }

        function deptClass(dept) {
            return 'd-' + (dept || '').split(' ')[0];
        }

        function scoreColor(s) {
            if (s >= 85) return 'var(--green)';
            if (s >= 65) return 'var(--blue)';
            if (s >= 45) return 'var(--orange)';
            return 'var(--red)';
        }

        function closeModal(id) {
            document.getElementById(id).classList.remove('open');
        }

        function openModal(id) {
            document.getElementById(id).classList.add('open');
        }

        function barHTML(pct, color) {
            return `<div style="display:flex;align-items:center;gap:8px;">
    <div style="flex:1;background:var(--g2);border-radius:20px;height:5px;overflow:hidden;">
      <div style="width:${Math.min(100,pct)}%;height:100%;border-radius:20px;background:${color||scoreColor(pct)};"></div>
    </div>
    <span style="font-family:'DM Mono',monospace;font-size:11px;font-weight:700;color:${color||scoreColor(pct)};min-width:32px;">${Math.round(pct)}%</span>
  </div>`;
        }

        function progBar(pct) {
            const c = pct >= 100 ? 'var(--green)' : pct >= 60 ? 'var(--blue)' : pct >= 30 ? 'var(--orange)' : 'var(--red)';
            return `<div style="display:flex;align-items:center;gap:6px;">
    <div style="flex:1;background:var(--g2);border-radius:20px;height:5px;overflow:hidden;">
      <div style="width:${pct}%;height:100%;border-radius:20px;background:${c};"></div>
    </div>
    <span style="font-family:'DM Mono',monospace;font-size:10px;font-weight:700;">${pct}%</span>
  </div>`;
        }

        var currentPage = 1;
        var pageSize = 20;

        function renderEmpReport(page = 1) {
            if (typeof page !== 'number') page = 1;
            currentPage = page;

            const q = (document.getElementById('er-search')?.value || '').toLowerCase();
            const dept = document.getElementById('er-dept')?.value || '';
            const sort = document.getElementById('er-sort')?.value || 'completion';
            const from = document.getElementById('er-from').value;
            const to = document.getElementById('er-to').value;

            // Process data based on dates
            let processed = EMPLOYEES.map(emp => {
                const tasks = emp.tasks || [];
                const filteredTasks = tasks.filter(t => {
                    const d = t.due;
                    return (!from || d >= from) && (!to || d <= to);
                });

                const total = filteredTasks.length;
                const done = filteredTasks.filter(t => t.status === 'completed').count || filteredTasks.filter(t =>
                    t.status === 'completed').length;
                const inprog = filteredTasks.filter(t => ['in_progress', 'pending'].includes(t.status)).length;
                const overdue = filteredTasks.filter(t => {
                    return t.status !== 'completed' && t.due && new Date(t.due) < new Date();
                }).length;

                return {
                    ...emp,
                    total,
                    done,
                    inprog,
                    overdue,
                    completion: total ? Math.round((done / total) * 100) : 0,
                    tasks: filteredTasks
                };
            });

            let filtered = processed.filter(e =>
                (e.name || '').toLowerCase().includes(q) &&
                (!dept || e.dept === dept)
            );

            const sortFns = {
                completion: (a, b) => (b.completion || 0) - (a.completion || 0),
                ontime: (a, b) => (b.ontime || 0) - (a.ontime || 0),
                total: (a, b) => (b.total || 0) - (a.total || 0),
                overdue: (a, b) => (b.overdue || 0) - (a.overdue || 0)
            };
            filtered.sort(sortFns[sort] || sortFns.completion);

            const totalTasks = filtered.length;
            const totalPages = Math.ceil(totalTasks / pageSize) || 0;

            if (currentPage > totalPages && totalPages > 0) currentPage = totalPages;
            if (currentPage < 1) currentPage = 1;

            const start = (currentPage - 1) * pageSize;
            const empsToShow = filtered.slice(start, start + pageSize);

            const body = document.getElementById('emp-report-body');
            if (!body) return;

            body.innerHTML = empsToShow.length === 0 ?
                `<tr><td colspan="10" class="tbl-empty">No employees found.</td></tr>` :
                empsToShow.map(e => {
                    const wl = e.total === 0 ? 0 : e.inprog === 0 ? 0 : Math.min(100, Math.round((e.inprog / 5) * 100));
                    return `<tr>
          <td><div style="display:flex;align-items:center;gap:8px;"><div class="av">${initials(e.name || 'NA')}</div>
            <div><div style="font-weight:600;">${e.name || 'N/A'}</div><div style="font-size:10.5px;color:var(--muted);">${e.desg || 'Staff'}</div></div></div></td>
          <td><span class="dept-pill ${deptClass(e.dept)}">${(e.dept || 'N/A').split(' ')[0]}</span></td>
          <td style="text-align:center;font-weight:700;">${e.total || 0}</td>
          <td style="text-align:center;font-weight:700;color:var(--greend);">${e.done || 0}</td>
          <td style="text-align:center;font-weight:700;color:var(--blue);">${e.inprog || 0}</td>
          <td style="min-width:120px;">${barHTML(e.completion || 0)}</td>
          <td style="min-width:120px;">${barHTML(e.ontime || 0)}</td>
          <td style="font-family:'DM Mono',monospace;font-size:12px;text-align:center;">${e.avgTat || '—'}</td>
          <td style="min-width:100px;">
            <div style="font-size:9.5px;color:var(--muted);margin-bottom:3px;">${e.inprog || 0} active</div>
            <div style="background:var(--g2);border-radius:20px;height:5px;overflow:hidden;"><div style="width:${wl}%;height:100%;background:${wl > 80 ? 'var(--red)' : wl > 50 ? 'var(--orange)' : 'var(--green)'};border-radius:20px;"></div></div>
          </td>
          <td><button class="btn btn-outline btn-xs" onclick="showEmpTasks('${e.id}')">Tasks</button></td>
        </tr>`;
                }).join('');

            currentVisibleEmps = empsToShow;
            currentFilteredEmps = filtered;
            renderPagination(totalPages);
        }

        function renderPagination(totalPages) {
            const container = document.getElementById('pagination-controls');
            if (totalPages <= 1) {
                container.innerHTML = '';
                return;
            }

            let html = '';
            html +=
                `<button class="btn btn-outline btn-xs" ${currentPage === 1 ? 'disabled' : ''} onclick="renderEmpReport(${currentPage - 1})">Previous</button>`;

            for (let i = 1; i <= totalPages; i++) {
                if (i === 1 || i === totalPages || (i >= currentPage - 2 && i <= currentPage + 2)) {
                    html +=
                        `<button class="btn ${i === currentPage ? 'btn-yellow' : 'btn-outline'} btn-xs" onclick="renderEmpReport(${i})">${i}</button>`;
                } else if (i === currentPage - 3 || i === currentPage + 3) {
                    html += `<span style="color:var(--muted)">...</span>`;
                }
            }

            html +=
                `<button class="btn btn-outline btn-xs" ${currentPage === totalPages ? 'disabled' : ''} onclick="renderEmpReport(${currentPage + 1})">Next</button>`;

            container.innerHTML = html;
        }

        function showEmpTasks(empId) {
            const e = EMPLOYEES.find(e => String(e.id) === String(empId));
            if (!e) return;
            const tasks = e.tasks || [];
            const s = e;
            document.getElementById('emp-tasks-title').textContent = e.name + ' — All Tasks';
            document.getElementById('emp-tasks-body').innerHTML = `
    <div class="emp-all-task-card-box">
      ${[['Total',s.total,'var(--k)'],['Completed',s.done,'var(--greend)'],['Completion',s.completion+'%','var(--blue)']].map(([l,v,c])=>`<div style="background:var(--g1);border-radius:8px;padding:12px;text-align:center;"><div style="font-size:9.5px;font-weight:700;text-transform:uppercase;color:var(--muted);margin-bottom:4px;">${l}</div><div style="font-family:'Syne',sans-serif;font-size:20px;font-weight:800;color:${c};">${v}</div></div>`).join('')}
    </div>
    
    <table class="emp-report-table-box" style="width:100%;border-collapse:collapse;font-size:12.5px;">
      <thead><tr>${['Task','Category','Priority','Due','Status','Progress'].map(h=>`<th style="background:var(--k);color:var(--y);padding:7px 12px;font-size:9px;font-weight:700;letter-spacing:0.7px;text-transform:uppercase;text-align:left;">${h}</th>`).join('')}</tr></thead>
      <tbody>${tasks.map(t=>`
        <tr style="border-bottom:1px solid var(--border);">
            <td data-label="Task" style="padding:9px 12px;font-weight:600;max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">${t.title}</td>
            <td data-label="Category" style="padding:9px 12px;font-size:11px;color:var(--muted);">${t.category||'—'}</td>
            <td data-label="Priority" style="padding:9px 12px;"><span class="badge ${PRI_META[t.priority]?.badge}" style="font-size:9px;">${PRI_META[t.priority]?.label}</span></td>
            <td data-label="Due" style="padding:9px 12px;font-size:11.5px;${isOverdue(t)?'color:var(--red);font-weight:700;':''}">${fmt(t.due)}</td>
            <td data-label="Status" style="padding:9px 12px;"><span class="badge ${STATUS_META[taskStatus(t)]?.badge}" style="font-size:9.5px;">${STATUS_META[taskStatus(t)]?.label}</span></td>
            <td data-label="Progress" style="padding:9px 12px;min-width:100px;">${progBar(t.progress||0)}</td>
        </tr>`).join('')||`<tr><td colspan="6" class="tbl-empty">No tasks assigned yet</td></tr>`}</tbody>
    </table>`;
            openModal('modal-emp-tasks');
        }

        function exportEmpReport() {
            const rows = [
                ['Employee', 'Dept', 'Total', 'Done', 'In Progress', 'Overdue', 'Completion %', 'On-Time %', 'Avg TAT']
            ];
            currentVisibleEmps.forEach(e => {
                rows.push([e.name, e.dept, e.total, e.done, e.inprog, e.overdue, e.completion, e.ontime, e.avgTat]);
            });
            const csv = rows.map(r => r.map(c => '"' + String(c).replace(/"/g, '""') + '"').join(',')).join('\n');
            const a = document.createElement('a');
            a.href = 'data:text/csv;charset=utf-8,' + encodeURIComponent(csv);
            a.download = 'Employee_Performance_Report.csv';
            a.click();
        }

        // DATE UTILS
        function getLocalDate(d) {
            const y = d.getFullYear();
            const m = String(d.getMonth() + 1).padStart(2, '0');
            const day = String(d.getDate()).padStart(2, '0');
            return `${y}-${m}-${day}`;
        }

        function resetFilters() {
            if (document.getElementById('er-search')) document.getElementById('er-search').value = '';
            if (document.getElementById('er-dept')) document.getElementById('er-dept').value = '';
            if (document.getElementById('er-sort')) document.getElementById('er-sort').value = 'completion';

            document.getElementById('er-from').value = '';
            document.getElementById('er-to').value = '';

            renderEmpReport(1);
        }

        // Default dates on load
        var now = new Date();
        document.getElementById('er-from').value = getLocalDate(new Date(now.getFullYear(), now.getMonth(), 1));
        document.getElementById('er-to').value = getLocalDate(now);

        renderEmpReport();
    </script>
@endpush
