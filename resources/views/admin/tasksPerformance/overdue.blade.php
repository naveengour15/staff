@extends('layouts.admin')
@section('title', 'Overdue Tasks - Task Dashboard')
@section('page-title', 'Overdue Tasks')
@section('page-sub', 'Tasks past their due date')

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

        .badge-pink {
            background: var(--pinkl);
            color: var(--pink);
        }

        .badge-teal {
            background: var(--teall);
            color: var(--teal);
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

        /* ── ALERT ── */
        .alert {
            display: flex;
            gap: 10px;
            padding: 11px 14px;
            border-radius: 8px;
            font-size: 12.5px;
            margin-bottom: 14px;
            align-items: flex-start;
        }

        .alert-danger {
            background: var(--redl);
            border: 1px solid #f5c0c0;
            color: var(--redd);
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

        /* ── TOAST ── */
        #toast {
            position: fixed;
            bottom: 24px;
            right: 24px;
            background: var(--k);
            color: var(--w);
            padding: 12px 18px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 500;
            z-index: 999;
            transform: translateY(80px);
            opacity: 0;
            transition: all 0.3s;
            border-left: 4px solid var(--y);
            max-width: 320px;
        }

        #toast.show {
            transform: translateY(0);
            opacity: 1;
        }

        @media (max-width:991px) {
            .card {
                background-color: transparent;
                box-shadow: none;
            }

            .overdue-table,
            .overdue-table thead,
            .overdue-table tbody,
            .overdue-table tr,
            .overdue-table th,
            .overdue-table td {
                display: block;
                width: 100%;
            }

            .overdue-table thead {
                display: none;
            }

            .overdue-table tbody tr {
                background: #fff !important;
                border: 1px solid #e5e7eb;
                border-radius: 12px;
                padding: 12px;
                margin-bottom: 15px;
                box-shadow: 0 2px 8px rgba(0, 0, 0, .05);
            }

            .overdue-table tbody td {
                display: flex;
                justify-content: space-between;
                align-items: flex-start;
                gap: 12px;
                padding: 8px 0;
                border: none;
                text-align: right;
            }

            .overdue-table tbody td::before {
                font-weight: 600;
                color: #555;
                text-align: left;
                min-width: 90px;
                flex-shrink: 0;
            }

            .overdue-table tbody td:nth-child(1)::before {
                content: "Task";
            }

            .overdue-table tbody td:nth-child(2)::before {
                content: "Assigned To";
            }

            .overdue-table tbody td:nth-child(3)::before {
                content: "Dept";
            }

            .overdue-table tbody td:nth-child(4)::before {
                content: "Priority";
            }

            .overdue-table tbody td:nth-child(5)::before {
                content: "Due Date";
            }

            .overdue-table tbody td:nth-child(6)::before {
                content: "Days Overdue";
            }

            .overdue-table tbody td:nth-child(7)::before {
                content: "Progress";
            }

            .overdue-table tbody td:nth-child(8)::before {
                content: "Action";
            }

            /* Progress bar column */
            .overdue-table tbody td:nth-child(7)>div {
                width: 100%;
                max-width: 180px;
            }

            #overdue-alert {
                flex-wrap: wrap;
            }

            #overdue-alert strong {
                white-space: nowrap;
            }
        }
    </style>

    <div class="overdue-section">
        <div class="page-hdr">
            <div>
                <h2>Overdue Tasks</h2>
                <p>Tasks past their due date — immediate action required</p>
            </div>
            <div style="display:flex;gap:8px;">
                <a href="{{ route($routePrefix . '.tasksPerformance.index') }}" class="btn btn-outline btn-sm">← Back to
                    Dashboard</a>
            </div>
        </div>

        <div class="alert alert-danger" id="overdue-alert"></div>

        <div class="card">
            <div class="tbl-wrap">
                <table class="overdue-table">
                    <thead>
                        <tr>
                            <th>Task</th>
                            <th>Assigned To</th>
                            <th>Dept</th>
                            <th>Priority</th>
                            <th>Due Date</th>
                            <th>Days Overdue</th>
                            <th>Progress</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="overdue-body"></tbody>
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
        // DATA LAYER
        var K = 'co_tm_';
        var ld = (k, d) => {
            try {
                const v = localStorage.getItem(K + k);
                return v ? JSON.parse(v) : d;
            } catch (e) {
                return d;
            }
        };
        var getTasks = () => ld('tasks', []);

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
            review: {
                label: 'In Review',
                color: 'var(--purple)',
                badge: 'badge-purple',
                col: 2
            },
            done: {
                label: 'Done',
                color: 'var(--green)',
                badge: 'badge-green',
                col: 3
            },
            overdue: {
                label: 'Overdue',
                color: 'var(--red)',
                badge: 'badge-red',
                col: 0
            },
        };

        var allTasks = [];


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

        function daysLeft(due) {
            const d = new Date(due) - new Date();
            return Math.ceil(d / (1000 * 60 * 60 * 24));
        }

        function isOverdue(task) {
            return task.status !== 'done' && task.due && new Date(task.due) < new Date();
        }

        function taskStatus(task) {
            if (isOverdue(task)) return 'overdue';
            return task.status;
        }

        function deptClass(dept) {
            return 'd-' + (dept || '').split(' ')[0];
        }

        function toast(msg, type = 'ok') {
            const t = document.getElementById('toast');
            t.textContent = msg;
            t.className = 'show ' + type;
            setTimeout(() => t.className = '', 3000);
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

        // RENDER OVERDUE
        async function renderOverdue(page = 1) {
            currentPage = page;
            try {
                if (allTasks.length === 0) {
                    const res = await fetch("{{ route('admin.tasksPerformance.overdue') }}", {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });
                    allTasks = await res.json();
                }

                const totalTasks = allTasks.length;
                const totalPages = Math.ceil(totalTasks / pageSize);
                const start = (currentPage - 1) * pageSize;
                const end = start + pageSize;
                const tasksToShow = allTasks.slice(start, end);

                const critical = allTasks.filter(t => t.priority === 'critical').length;
                document.getElementById('overdue-alert').innerHTML =
                    `⚠️ <strong>${totalTasks} task(s) overdue.</strong>${critical>0?` ${critical} are <strong>Critical priority</strong> — immediate escalation required.`:''} Update status or extend due date.`;

                document.getElementById('overdue-body').innerHTML = tasksToShow.length === 0 ?
                    `<tr><td colspan="8" class="tbl-empty">✅ No overdue tasks!</td></tr>` :
                    tasksToShow.map(t => `<tr style="background:${t.priority==='critical'?'#fff0f0':''};">
          <td>
            <div>
                <div style="font-weight:600;">${t.title}</div>
                <div style="font-size:10px;color:var(--muted);">${t.category || 'NA'}</div>
            </div>
          </td>
          <td><div style="display:flex;align-items:center;gap:7px;"><div class="av" style="width:26px;height:26px;font-size:10px;">${initials(t.empName)}</div>${t.empName}</div></td>
          <td><span class="dept-pill ${deptClass(t.dept)}">${(t.dept || 'NA').split(' ')[0]}</span></td>
          <td><span class="badge ${PRI_META[t.priority]?.badge || 'badge-gray'}">${PRI_META[t.priority]?.icon || ''} ${PRI_META[t.priority]?.label || t.priority}</span></td>
          <td style="color:var(--red);font-weight:700;">${fmt(t.due)}</td>
          <td style="color:var(--red);font-weight:800;font-family:'Syne',sans-serif;">${Math.abs(daysLeft(t.due))} days</td>
          <td style="min-width:100px;">${progBar(t.progress||0)}</td>
          <td>
            <div style="display:flex;gap:4px;">
              <button class="btn btn-outline btn-xs" onclick='openReassignModal(${JSON.stringify(t)})'>Reassign</button>
            </div>
          </td>
        </tr>`).join('');

                renderPagination(totalPages);
            } catch (e) {
                console.error("Error fetching overdue tasks:", e);
                document.getElementById('overdue-body').innerHTML =
                    `<tr><td colspan="8" class="tbl-empty">❌ Error loading tasks from database</td></tr>`;
            }
        }

        function renderPagination(totalPages) {
            const container = document.getElementById('pagination-controls');
            if (totalPages <= 1) {
                container.innerHTML = '';
                return;
            }

            let html = '';
            html +=
                `<button class="btn btn-outline btn-xs" ${currentPage === 1 ? 'disabled' : ''} onclick="renderOverdue(${currentPage - 1})">Previous</button>`;

            for (let i = 1; i <= totalPages; i++) {
                if (i === 1 || i === totalPages || (i >= currentPage - 2 && i <= currentPage + 2)) {
                    html +=
                        `<button class="btn ${i === currentPage ? 'btn-yellow' : 'btn-outline'} btn-xs" onclick="renderOverdue(${i})">${i}</button>`;
                } else if (i === currentPage - 3 || i === currentPage + 3) {
                    html += `<span style="color:var(--muted)">...</span>`;
                }
            }

            html +=
                `<button class="btn btn-outline btn-xs" ${currentPage === totalPages ? 'disabled' : ''} onclick="renderOverdue(${currentPage + 1})">Next</button>`;

            container.innerHTML = html;
        }


        // REASSIGN LOGIC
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
            document.getElementById('reassign_end_date').value = data.due;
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

        // INIT
        renderOverdue();
    </script>
@endpush
