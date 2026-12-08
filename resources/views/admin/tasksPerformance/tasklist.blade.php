@extends('layouts.admin')
@section('title', 'All Tasks - Task Dashboard')
@section('page-title', 'All Tasks')
@section('page-sub', 'Complete Task Registry')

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
            --purple: #7C3AED;
            --purplel: #F3EEFF;
            --orange: #E07A00;
            --orangel: #FFF3E0;
            --teal: #0D9488;
            --teall: #E6FAFA;
            --pink: #DB2777;
            --pinkl: #FCE7F3;
            --radius: 10px;
            --shadow: 0 2px 16px rgba(0, 0, 0, 0.07);
        } */

        /* ── STATS ── */
        .stat-row {
            display: grid;
            gap: 12px;
            margin-bottom: 20px;
        }

        .stat-card {
            background: var(--w);
            border-radius: var(--radius);
            padding: 16px 18px;
            box-shadow: var(--shadow);
            border-bottom: 3px solid var(--g2);
        }

        .stat-card.y {
            border-bottom-color: var(--y);
        }

        .stat-card.g {
            border-bottom-color: var(--green);
        }

        .stat-card.r {
            border-bottom-color: var(--red);
        }

        .stat-card.b {
            border-bottom-color: var(--blue);
        }

        .stat-card.o {
            border-bottom-color: var(--orange);
        }

        .stat-card.p {
            border-bottom-color: var(--purple);
        }

        .stat-label {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.7px;
            color: var(--muted);
            margin-bottom: 5px;
        }

        .stat-val {
            font-family: 'Syne', sans-serif;
            font-size: 26px;
            font-weight: 800;
            line-height: 1;
        }

        .stat-sub {
            font-size: 10.5px;
            color: var(--muted);
            margin-top: 5px;
        }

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

        .btn-primary {
            background: var(--k);
            color: var(--w);
        }

        .btn-green {
            background: var(--greenl);
            color: var(--greend);
            border: 1px solid #b8ebd2;
        }

        .btn-red {
            background: var(--redl);
            color: var(--redd);
            border: 1px solid #f5c0c0;
        }

        .btn-blue {
            background: var(--bluel);
            color: var(--blue);
            border: 1px solid #c0d4ff;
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

        .btn:hover {
            opacity: 0.85;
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

        .card-body {
            padding: 18px;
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

        .badge-yellow {
            background: var(--yl);
            color: var(--yd);
        }

        .badge-blue {
            background: var(--bluel);
            color: var(--blue);
        }

        .badge-orange {
            background: var(--orangel);
            color: var(--orange);
        }

        .badge-purple {
            background: var(--purplel);
            color: var(--purple);
        }

        .badge-gray {
            background: var(--g2);
            color: var(--muted);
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

        /* ── FILTER ROW ── */
        .filter-row {
            display: flex;
            justify-content: end;
            gap: 10px;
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

        /* ── FORM ── */
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }

        .field {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        label.lbl {
            font-size: 10.5px;
            font-weight: 700;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        input,
        select,
        textarea {
            border: 1.5px solid var(--border);
            border-radius: 7px;
            padding: 8px 11px;
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            background: var(--g1);
            color: var(--text);
            outline: none;
            transition: all 0.15s;
            width: 100%;
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: var(--yd);
            background: var(--w);
            box-shadow: 0 0 0 3px rgba(245, 196, 0, 0.1);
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
            max-width: 680px;
            max-height: 92vh;
            overflow-y: auto;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }

        .modal-hdr {
            background: var(--k);
            padding: 16px 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-radius: 14px 14px 0 0;
        }

        .modal-hdr h3 {
            font-family: 'Syne', sans-serif;
            font-size: 14px;
            font-weight: 700;
            color: var(--w);
            margin: 0;
        }

        .modal-close {
            color: rgba(255, 255, 255, 0.4);
            cursor: pointer;
            font-size: 18px;
        }

        .modal-body {
            padding: 22px;
        }

        .modal-footer {
            padding: 14px 22px;
            border-top: 1px solid var(--border);
            display: flex;
            gap: 8px;
            justify-content: flex-end;
            background: var(--w);
        }

        .content-box {
            padding: 0px;
        }

        .input-02 {
            display: flex;
            align-items: center;
            gap: 5px;
            background: var(--w);
            border: 1.5px solid var(--border);
            border-radius: 7px;
            padding: 0 8px;
        }

        .filter-row {
            margin-bottom: 20px;
        }

        .filter-input-box {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 10px;
        }

        .filter-sel {
            padding: 9px 12px;
        }

        @media(max-width:1199px) {
            .filter-input-box {
                width: 100%;
                grid-template-columns: repeat(3, 1fr);
            }

            .filter-row {
                flex-wrap: wrap;
            }
        }

        @media (max-width: 991px) {
            .card {
                background: transparent;
                box-shadow: none;
            }

            .tbl-wrap table,
            .tbl-wrap thead,
            .tbl-wrap tbody,
            .tbl-wrap tr,
            .tbl-wrap th,
            .tbl-wrap td {
                display: block;
                width: 100%;
            }

            .tbl-wrap thead tr {
                position: absolute;
                top: -9999px;
                left: -9999px;
            }

            .tbl-wrap tbody tr {
                position: relative;
                background: var(--w, #fff);
                border: 1.5px solid var(--border, #E0DDD5);
                border-radius: 12px;
                padding: 14px 16px;
                margin-bottom: 12px;
            }

            .tbl-wrap td {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 10px;
                padding: 7px 0;
                border: none;
                border-bottom: 1px solid var(--border, #E0DDD5);
                font-size: 13px;
            }

            .tbl-wrap td:last-child {
                border-bottom: none;
                padding-bottom: 0;
                flex-wrap: wrap;
                align-items: center;
            }

            .tbl-wrap td::before {
                content: attr(data-label);
                font-size: 10px;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: 0.5px;
                color: var(--muted, #7A7672);
                white-space: nowrap;
                flex-shrink: 0;
            }

            /* # number chhupao */
            .tbl-wrap td[data-label="#"] {
                display: none;
            }

            /* Task left mein */
            .tbl-wrap td[data-label="Task"] {
                justify-content: flex-start;
                border-bottom: none;
                padding-bottom: 4px;
            }

            .tbl-wrap td[data-label="Task"]::before {
                display: none;
            }

            /* Assigned To left mein */
            .tbl-wrap td[data-label="Assigned To"] {
                justify-content: flex-start;
                padding-bottom: 8px;
            }

            .tbl-wrap td[data-label="Assigned To"]::before {
                display: none;
            }

            /* Progress bar full width */
            .tbl-wrap td[data-label="Progress"] {
                flex-direction: column;
                align-items: flex-start;
                gap: 4px;
            }

            .tbl-wrap td[data-label="Progress"]>div {
                width: 100%;
            }

            .filter-input-box {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width:767px) {
            .filter-input-box {
                grid-template-columns: repeat(1, 1fr);
            }
        }

        @media(max-width:575px) {
            .input-02 {
                flex-wrap: wrap;
            }
        }
    </style>

    <div class="content content-box">
        <div class="page-hdr">
            <div>
                <h2>All Tasks</h2>
                <p id="all-tasks-sub">Complete task registry from database</p>
            </div>
            <div style="display:flex;gap:8px;">
                <a href="{{ route($routePrefix . '.tasksPerformance.index') }}" class="btn btn-outline btn-sm">← Back to
                    Dashboard</a>
                <button class="btn btn-outline btn-sm" onclick="exportTasks()">↓ Export CSV</button>
            </div>
        </div>

        <div class="filter-row">
            <div class="filter-input-box">
                <div class="search-box input-box">🔍<input type="text" id="at-search"
                        placeholder="Search task or employee…" oninput="renderAllTasks()"></div>

                <div class="input-box input-02">
                    <span style="font-size:9px; font-weight:800; color:var(--muted); text-transform:uppercase;">From</span>
                    <input type="date" id="at-from"
                        style="border:none; background:transparent; padding:7px 2px; font-size:11.5px; width:115px; outline:none;"
                        onchange="renderAllTasks()">
                    <span
                        style="font-size:9px; font-weight:800; color:var(--muted); text-transform:uppercase; margin-left:4px;">To</span>
                    <input type="date" id="at-to"
                        style="border:none; background:transparent; padding:7px 2px; font-size:11.5px; width:115px; outline:none;"
                        onchange="renderAllTasks()">
                </div>

                <div class="input-box">
                    <select class="filter-sel" id="at-dept" onchange="renderAllTasks()">
                        <option value="">All Depts</option>
                        @foreach ($departments as $dept)
                            <option>{{ $dept->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="input-box">
                    <select class="filter-sel" id="at-status" onchange="renderAllTasks()">
                        <option value="">All Status</option>
                        @foreach ($statuses as $status)
                            <option value="{{ $status }}">{{ ucwords(str_replace('_', ' ', $status)) }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="input-box">
                    <select class="filter-sel" id="at-priority" onchange="renderAllTasks()">
                        <option value="">All Priorities</option>
                        <option value="high">High</option>
                        <option value="medium">Medium</option>
                        <option value="low">Low</option>
                    </select>
                </div>
            </div>
            <div class="reset-btn">
                <button class="btn btn-outline" onclick="resetFilters()" style="flex-shrink:0; white-space:nowrap">🔄
                    Reset</button>
            </div>
        </div>

        <div class="card">
            <div class="tbl-wrap">
                <table>
                    <thead>
                        <tr>
                            <th style="width:32px;">#</th>
                            <th>Task</th>
                            <th>Assigned To</th>
                            <th>Dept</th>
                            <th>Priority</th>
                            <th>Due Date</th>
                            <th>Status</th>
                            <th>Progress</th>
                            <th>Estimated Hours</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="all-tasks-body"></tbody>
                </table>
            </div>
            <div id="pagination-controls"
                style="padding:15px; display:flex; justify-content:center; gap:10px; border-top:1px solid var(--border);">
            </div>
        </div>
        @include('admin.tasksPerformance.modals')
    </div>

@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // RAW DATA FROM PHP
        @php
            $tasksData = $tasks->map(function ($t) {
                $assignment = $t->assignments->sortByDesc('id')->first();
                return [
                    'id' => $assignment->id ?? 0,
                    'task_id' => $t->id,
                    'title' => $t->title,
                    'description' => $t->description,
                    'emp_id' => $assignment->employee_id ?? 0,
                    'emp_name' => $assignment->assignedTo->full_name ?? 'Unassigned',
                    'dept' => $assignment && $assignment->assignedTo ? (is_object($assignment->assignedTo->department) ? $assignment->assignedTo->department->name ?? 'N/A' : $assignment->assignedTo->department ?? 'N/A') : 'N/A',
                    'dept_id' => $assignment->department_id ?? ($assignment->assignedTo->department_id ?? null),
                    'priority' => $assignment->priority ?? $t->priority,
                    'due_date' => $assignment->due_date ?? $t->due_date ? ($assignment->due_date ?? $t->due_date)->format('Y-m-d') : null,
                    'status' => $assignment->status ?? 'pending',
                    'progress' => $t->progress ?? 0,
                    'est_hours' => $t->est_hours ?? 0,
                    'work_date' => $assignment && $assignment->work_date ? $assignment->work_date->format('Y-m-d') : null,
                ];
            });
        @endphp

        var tasks = @json($tasksData);
        var currentFilteredTasks = tasks;
        var currentVisibleTasks = [];

        var STATUS_META = {
            pending: {
                label: 'Pending',
                color: 'var(--muted)',
                badge: 'badge-gray'
            },
            in_progress: {
                label: 'In Progress',
                color: 'var(--blue)',
                badge: 'badge-blue'
            },
            completed: {
                label: 'Completed',
                color: 'var(--green)',
                badge: 'badge-green'
            },
            reassigned: {
                label: 'Reassigned',
                color: 'var(--muted)',
                badge: 'badge-gray'
            },
            cancelled: {
                label: 'Cancelled',
                color: 'var(--red)',
                badge: 'badge-red'
            },
        };

        var PRI_META = {
            critical: {
                label: 'Critical',
                badge: 'pri-critical',
                icon: '🔴'
            },
            high: {
                label: 'High',
                badge: 'pri-high',
                icon: '🟠'
            },
            medium: {
                label: 'Medium',
                badge: 'pri-medium',
                icon: '🔵'
            },
            low: {
                label: 'Low',
                badge: 'pri-low',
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
            return task.status !== 'completed' && task.due_date && new Date(task.due_date) < new Date();
        }

        function deptClass(dept) {
            return 'd-' + (dept || '').split(' ')[0];
        }

        function openModal(id) {
            document.getElementById(id).classList.add('open');
        }

        function closeModal(id) {
            document.getElementById(id).classList.remove('open');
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

        // RENDER ALL TASKS
        function renderAllTasks(page = 1) {
            // If page is an event, default to 1
            if (typeof page !== 'number') page = 1;
            currentPage = page;
            const q = (document.getElementById('at-search').value || '').toLowerCase();
            const dept = document.getElementById('at-dept').value;
            const status = document.getElementById('at-status').value;
            const pri = document.getElementById('at-priority').value;
            const from = document.getElementById('at-from').value;
            const to = document.getElementById('at-to').value;

            let filtered = tasks.filter(t => {
                const searchMatch = (t.title.toLowerCase().includes(q) || t.emp_name.toLowerCase().includes(q));
                const deptMatch = (!dept || t.dept === dept);
                const priMatch = (!pri || t.priority === pri);

                // Filter by work_date or created date if applicable, fallback to due_date
                const tDate = t.work_date || t.due_date;
                const dateMatch = (!from || tDate >= from) && (!to || tDate <= to);

                return searchMatch && deptMatch && priMatch && dateMatch;
            });

            if (status) {
                filtered = filtered.filter(t => t.status === status);
            }

            currentFilteredTasks = filtered;

            const totalTasks = filtered.length;
            const totalPages = Math.ceil(totalTasks / pageSize) || 0;

            if (currentPage > totalPages && totalPages > 0) currentPage = totalPages;
            if (currentPage < 1) currentPage = 1;

            const start = (currentPage - 1) * pageSize;
            const tasksToShow = filtered.slice(start, start + pageSize);
            currentVisibleTasks = tasksToShow;

            document.getElementById('all-tasks-sub').textContent = `${totalTasks} task(s) found`;
            document.getElementById('all-tasks-body').innerHTML = tasksToShow.length === 0 ?
                `<tr><td colspan="10" class="tbl-empty">No tasks found.</td></tr>` :
                tasksToShow.map((t, i) => `<tr>
      <td data-label="#">${start + i + 1}</td>
  <td data-label="Task"><div style="font-weight:600;">${t.title}</div></td>
  <td data-label="Assigned To"><div style="display:flex;align-items:center;gap:7px;"><div class="av" style="width:26px;height:26px;font-size:10px;">${initials(t.emp_name)}</div>${t.emp_name}</div></td>
  <td data-label="Dept"><span class="dept-pill ${deptClass(t.dept)}">${t.dept}</span></td>
  <td data-label="Priority"><span class="badge ${PRI_META[t.priority]?.badge}">${PRI_META[t.priority]?.icon} ${PRI_META[t.priority]?.label}</span></td>
  <td data-label="Due Date" style="${isOverdue(t)?'color:var(--red);font-weight:700;':''}">${fmt(t.due_date)}</td>
  <td data-label="Status"><span class="badge ${STATUS_META[t.status]?.badge}">${STATUS_META[t.status]?.label}</span></td>
  <td data-label="Progress" style="min-width:100px;">${progBar(t.progress)}</td>
  <td data-label="Est. Hours"><span class="badge">${t.est_hours}</span></td>
  <td data-label="Action">
    <button class="btn btn-outline btn-xs" onclick='openReassignModal(${JSON.stringify(t)})'>Reassign</button>
  </td>
    </tr>`).join('');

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
                `<button class="btn btn-outline btn-xs" ${currentPage === 1 ? 'disabled' : ''} onclick="renderAllTasks(${currentPage - 1})">Previous</button>`;

            for (let i = 1; i <= totalPages; i++) {
                if (i === 1 || i === totalPages || (i >= currentPage - 2 && i <= currentPage + 2)) {
                    html +=
                        `<button class="btn ${i === currentPage ? 'btn-yellow' : 'btn-outline'} btn-xs" onclick="renderAllTasks(${i})">${i}</button>`;
                } else if (i === currentPage - 3 || i === currentPage + 3) {
                    html += `<span style="color:var(--muted)">...</span>`;
                }
            }

            html +=
                `<button class="btn btn-outline btn-xs" ${currentPage === totalPages ? 'disabled' : ''} onclick="renderAllTasks(${currentPage + 1})">Next</button>`;

            container.innerHTML = html;
        }

        // REASSIGN LOGIC (AS REQUESTED)
        function openReassignModal(data) {
            const dept = data.dept || 'N/A';
            document.getElementById('reassign_dept_label').textContent = '(' + dept + ')';

            const select = document.getElementById('reassign_user');
            const options = select.options;
            for (let i = 0; i < options.length; i++) {
                const optDept = options[i].getAttribute('data-dept');
                if (optDept === dept) {
                    options[i].style.display = '';
                } else {
                    options[i].style.display = 'none';
                }
            }

            document.getElementById('reassign_id').value = data.id;

            let deptId = data.dept_id;
            if (!deptId || deptId == '0' || deptId == 0) {
                for (let i = 0; i < options.length; i++) {
                    if (options[i].style.display !== 'none') {
                        deptId = options[i].getAttribute('data-dept-id');
                        if (deptId) break;
                    }
                }
            }
            document.getElementById('reassign_dept_id').value = deptId || '';

            document.getElementById('reassign_user').value = data.emp_id;
            document.getElementById('reassign_start_date').value = data.work_date;
            document.getElementById('reassign_end_date').value = data.due_date;
            openModal('reassignModal');
        }

        document.getElementById('reassignForm').onsubmit = function(e) {
            e.preventDefault();

            let id = document.getElementById('reassign_id').value;

            let url = "{{ route('admin.tasks.assignment.reassign', ':id') }}".replace(':id', id);
            fetch(url, {
                    method: "POST",
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        assigned_to: document.getElementById('reassign_user').value,
                        department_id: document.getElementById('reassign_dept_id').value,
                        start_date: document.getElementById('reassign_start_date').value,
                        end_date: document.getElementById('reassign_end_date').value
                    })
                })
                .then(async res => {
                    if (!res.ok) {
                        const err = await res.json();
                        alert(err.message || "An error occurred");
                        throw new Error(err.message);
                    }
                    return res.json();
                })
                .then(() => location.reload()).catch(err => console.error(err));
        };

        function exportTasks() {
            const filtered = currentVisibleTasks;

            if (filtered.length === 0) {
                Swal.fire('No Data', 'There are no tasks to export with the current filters.', 'info');
                return;
            }

            const headers = ['Task Title', 'Assigned To', 'Department', 'Priority', 'Due Date', 'Status', 'Progress (%)',
                'Est. Hours'
            ];
            const rows = filtered.map(t => [
                t.title,
                t.emp_name,
                t.dept,
                t.priority,
                t.due_date ? t.due_date.split('-').reverse().join('/') : 'N/A',
                (STATUS_META[t.status]?.label || t.status),
                t.progress + '%',
                t.est_hours
            ]);

            // Use BOM for Excel compatibility
            const csvContent = "\uFEFF" + [headers, ...rows].map(e => e.map(val => `"${String(val).replace(/"/g, '""')}"`)
                .join(",")).join("\n");
            const blob = new Blob([csvContent], {
                type: 'text/csv;charset=utf-8;'
            });
            const url = URL.createObjectURL(blob);
            const link = document.createElement("a");
            link.setAttribute("href", url);
            link.setAttribute("download", `Task_Report_${new Date().toISOString().slice(0,10)}.csv`);
            link.style.visibility = 'hidden';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }

        // DATE UTILS
        function getLocalDate(d) {
            const y = d.getFullYear();
            const m = String(d.getMonth() + 1).padStart(2, '0');
            const day = String(d.getDate()).padStart(2, '0');
            return `${y}-${m}-${day}`;
        }

        function resetFilters() {
            document.getElementById('at-search').value = '';
            document.getElementById('at-dept').value = '';
            document.getElementById('at-status').value = '';
            document.getElementById('at-priority').value = '';

            document.getElementById('at-from').value = '';
            document.getElementById('at-to').value = '';

            renderAllTasks(1);
        }

        // INIT
        var params = new URLSearchParams(window.location.search);
        if (params.has('status')) {
            const s = params.get('status');
            const map = {
                'done': 'completed',
                'inprogress': 'in_progress',
                'todo': 'pending'
            };
            document.getElementById('at-status').value = map[s] || s;
        }
        if (params.has('priority')) {
            let pri = params.get('priority');
            document.getElementById('at-priority').value = pri;
        }
        if (params.has('dept')) {
            document.getElementById('at-dept').value = params.get('dept');
        }

        // Default dates on load
        var now = new Date();
        document.getElementById('at-from').value = getLocalDate(new Date(now.getFullYear(), now.getMonth(), 1));
        document.getElementById('at-to').value = getLocalDate(now);

        renderAllTasks();
    </script>
@endpush
