@extends('layouts.admin')

@section('title', 'Task Performance Dashboard')
@section('page-title', 'Task Performance')
@section('page-sub', 'Real-time performance analytics')

@section('content')

    @php
        $routePrefix = request()->routeIs('staff.*') ? 'staff' : 'admin';
    @endphp
    <style>
        /* ── THEME TOKENS (Matching your provided HTML) ── */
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

        /* ── STATS (Matching your grid-template-columns:repeat(6,1fr)) ── */
        .stat-row {
            display: grid;
            grid-template-columns: repeat(6, 1fr);
            gap: 12px;
            margin-bottom: 20px;
        }

        .stat-card {
            background: var(--w);
            border-radius: var(--radius);
            padding: 16px 18px;
            box-shadow: var(--shadow);
            border-bottom: 3px solid var(--g2);
            text-decoration: none;
            color: inherit;
            transition: transform 0.15s;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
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

        /* ── CARDS ── */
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
            text-decoration: none;
        }

        .btn-outline {
            background: transparent;
            color: var(--text);
            border: 1.5px solid var(--border);
        }

        .btn-yellow {
            background: var(--y);
            color: var(--k);
        }

        /* .btn-sm {
            padding: 5px 12px;
            font-size: 11.5px;
        } */

        .btn-xs {
            padding: 3px 9px;
            font-size: 11px;
            border-radius: 5px;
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

        /* ── FORM GRID EXTENSIONS ── */
        .form-grid.cols3 {
            grid-template-columns: repeat(3, 1fr);
        }

        .field.span2 {
            grid-column: span 2;
        }

        .field.span3 {
            grid-column: span 3;
        }

        label.lbl {
            font-size: 10.5px;
            font-weight: 700;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        .dashboard-wrapper {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-bottom: 16px;
        }



        @media (max-width: 1200px) {
            .stat-row {
                grid-template-columns: repeat(3, 1fr);
            }

            .form-grid.cols3 {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 1024px) {
            .stat-row {
                grid-template-columns: repeat(3, 1fr);
            }

            .nav-grid {
                grid-template-columns: repeat(2, 1fr) !important;
            }

            .form-grid.cols3 {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 991px) {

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
                background: var(--w);
                border: 1.5px solid var(--border);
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
                border-bottom: 1px solid var(--border);
                font-size: 13px;
            }

            .tbl-wrap td:last-child {
                border-bottom: none;
                padding-bottom: 0;
                flex-wrap: wrap;
                justify-content: flex-end;
            }

            .tbl-wrap td::before {
                content: attr(data-label);
                font-size: 10px;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: 0.5px;
                color: var(--muted);
                white-space: nowrap;
                flex-shrink: 0;
            }

            #dash-recent {
                padding: 20px;
            }

            /* dash-recent specific */
            #dash-recent td[data-label="Task"] {
                justify-content: flex-start;
                border-bottom: none;
                padding-bottom: 4px;
            }

            #dash-recent td[data-label="Task"]::before {
                display: none;
            }

            #dash-recent td[data-label="Assigned To"] {
                justify-content: flex-start;
            }

            #dash-recent td[data-label="Assigned To"]::before {
                display: none;
            }

            #dash-recent td[data-label="Progress"] {
                flex-direction: column;
                align-items: flex-start;
                gap: 4px;
            }

            #dash-recent td[data-label="Progress"]>div {
                width: 100%;
            }

            .dashboard-wrapper {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .stat-row {
                grid-template-columns: repeat(2, 1fr);
            }

            .nav-grid {
                grid-template-columns: 1fr !important;
            }

            .form-grid.cols3 {
                grid-template-columns: 1fr;
            }

            .field.span2,
            .field.span3 {
                grid-column: span 1;
            }

            /* Fix nested content padding in AJAX */
            #ajax-subpage-container .content {
                padding: 0 !important;
                margin: 0 !important;
                background: transparent !important;
                box-shadow: none !important;
                min-height: auto !important;
            }

            #ajax-subpage-container .page-hdr {
                margin-top: 10px;
            }
        }
    </style>

    <div class="page-hdr" style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
        <div>
            <h2 style="font-family:'Syne',sans-serif; font-size:18px; font-weight:800;">Task Performance Dashboard</h2>
            <p style="font-size:12px; color:var(--muted);">Real-time performance analytics</p>
        </div>
        <button class="btn btn-yellow btn-sm" onclick="openModal('addTaskModalAdmin')">➕ Assign Task</button>
    </div>

    <!-- <div class="dashboard-wrap">
                    
                    <div class="stat-row" id="dash-stats">
                        <a href="{{ route($routePrefix . '.tasksPerformance.tasklist') }}" class="stat-card y">
                            <div class="stat-label">Total Tasks</div>
                            <div class="stat-val" id="val-total">0</div>
                            <div class="stat-sub">All time</div>
                        </a> -->

    <div class="dashboard-wrap">
        <div class="stat-row" id="dash-stats">
            <a href="javascript:void(0)" class="stat-card y"
                onclick="loadSubPage('{{ route($routePrefix . '.tasksPerformance.tasklist') }}')">
                <div class="stat-label">Total Tasks</div>
                <div class="stat-val" id="val-total">0</div>
                <div class="stat-sub">All time</div>
            </a>


            <a href="{{ route($routePrefix . '.tasksPerformance.tasklist', ['status' => 'done']) }}" class="stat-card g">
                <div class="stat-label">Completed</div>
                <div class="stat-val" id="val-completed">0</div>
                <div class="stat-sub" id="sub-rate-completed">0% completion rate</div>
            </a>
            <a href="{{ route($routePrefix . '.tasksPerformance.tasklist', ['status' => 'inprogress']) }}"
                class="stat-card b">
                <div class="stat-label">In Progress</div>
                <div class="stat-val" id="val-inprogress">0</div>
                <div class="stat-sub">Active tasks</div>
            </a>
            <!-- <a href="{{ route($routePrefix . '.tasksPerformance.overdue') }}" class="stat-card r">
                            <div class="stat-label">Overdue</div>
                            <div class="stat-val" id="val-overdue">0</div>
                            <div class="stat-sub">Past due date</div>
                        </a> -->


            <a href="javascript:void(0)" class="stat-card r"
                onclick="loadSubPage('{{ route($routePrefix . '.tasksPerformance.overdue') }}')">
                <div class="stat-label">Overdue</div>
                <div class="stat-val" id="val-overdue">0</div>
                <div class="stat-sub">Past due date</div>
            </a>

            <a href="{{ route($routePrefix . '.tasksPerformance.tasklist', ['priority' => 'high']) }}" class="stat-card p">
                <div class="stat-label">Critical Pending</div>
                <div class="stat-val" id="val-critical">0</div>
                <div class="stat-sub">Urgent attention</div>
            </a>
            <div class="stat-card o">
                <div class="stat-label">Completion Rate</div>
                <div class="stat-val" id="val-rate">0%</div>
                <div class="stat-sub">Done vs total</div>
            </div>
        </div>

        <!-- QUICK NAVIGATION -->
        <div class="nav-grid" style="display:grid; grid-template-columns:repeat(4, 1fr); gap:16px; margin-bottom:24px;">

            <a href="javascript:void(0)" onclick="loadSubPage('{{ route($routePrefix . '.tasks.index') }}')"
                class="stat-card o">
                <div class="stat-label">Task Board</div>
                <div class="stat-val" style="font-size:18px; margin-top:8px;">📋 Task Board</div>
                <div class="stat-sub">Visual management</div>
            </a>
            <a href="javascript:void(0)" onclick="loadSubPage('{{ route($routePrefix . '.tasksPerformance.empReport') }}')"
                class="stat-card b">
                <div class="stat-label">Employee Report</div>
                <div class="stat-val" style="font-size:18px; margin-top:8px;">👤 Individual</div>
                <div class="stat-sub">Track performance logs</div>
            </a>
            <a href="javascript:void(0)" onclick="loadSubPage('{{ route($routePrefix . '.tasksPerformance.deptReport') }}')"
                class="stat-card g">
                <div class="stat-label">Department Report</div>
                <div class="stat-val" style="font-size:18px; margin-top:8px;">🏢 Team-wise</div>
                <div class="stat-sub">Productivity by dept</div>
            </a>
            <a href="javascript:void(0)" onclick="loadSubPage('{{ route($routePrefix . '.tasksPerformance.analytics') }}')"
                class="stat-card p">
                <div class="stat-label">Analytics & Insight</div>
                <div class="stat-val" style="font-size:18px; margin-top:8px;">📊 Insights</div>
                <div class="stat-sub">Trend analysis & data</div>
            </a>
            
        </div>

        <div class="dashboard-sections">
            <!-- MAIN GRID -->
            <div class="dashboard-wrapper">
                <!-- Dept health -->
                <div class="card">
                    <div class="card-hdr">
                        <div class="card-hdr-title">🏢 Department Task Health</div>
                    </div>
                    <div class="card-body" id="dept-health" style="padding:14px 18px;">
                        <div style="text-align:center; padding:40px; color:var(--muted);">Loading department health...
                        </div>
                    </div>
                </div>

                <!-- Overdue alerts -->
                <div class="card">
                    <div class="card-hdr">
                        <div class="card-hdr-title">⚠️ Overdue & At-Risk Tasks</div>
                        <a href="javascript:void(0)"
                            onclick="loadSubPage('{{ route($routePrefix . '.tasksPerformance.overdue') }}')"
                            class="btn btn-outline btn-sm">View All →</a>
                    </div>
                    <div id="dash-overdue-list" style="padding:0;">
                        <div style="text-align:center; padding:40px; color:var(--muted);">Loading overdue tasks...</div>
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="card">
                <div class="card-hdr">
                    <div class="card-hdr-title">🕐 Recent Task Activity</div>
                    <a href="javascript:void(0)"
                        onclick="loadSubPage('{{ route($routePrefix . '.tasksPerformance.tasklist') }}')"
                        class="btn btn-outline btn-sm">All Tasks →</a>
                </div>
                <div class="tbl-wrap" id="dash-recent">
                    <div style="text-align:center; padding:40px; color:var(--muted);">Loading recent activity...</div>
                </div>
            </div>
        </div>

        <div id="ajax-subpage-container" style="display:none; margin-top:20px;"></div>
    </div>


    @include('admin.tasksPerformance.modals')


@endsection

@push('scripts')
    <script>
        // UTILS from your provided HTML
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

        function deptClass(dept) {
            return 'd-' + (dept || '').split(' ')[0];
        }

        function barHTML(pct, color) {
            const c = color || (pct >= 85 ? 'var(--green)' : pct >= 65 ? 'var(--blue)' : pct >= 45 ? 'var(--orange)' :
                'var(--red)');
            return `<div style="display:flex;align-items:center;gap:8px;">
    <div style="flex:1;background:var(--g2);border-radius:20px;height:5px;overflow:hidden;">
      <div style="width:${Math.min(100,pct)}%;height:100%;border-radius:20px;background:${c};"></div>
    </div>
    <span style="font-family:'DM Mono',monospace;font-size:11px;font-weight:700;color:${c};min-width:32px;">${Math.round(pct)}%</span>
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

        async function refreshDashboard() {
            try {
                const res = await fetch(window.location.href, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });
                const data = await res.json();

                if (data) {
                    const stats = data.stats || data;
                    document.getElementById('val-total').textContent = stats.total || 0;
                    document.getElementById('val-completed').textContent = stats.completed || 0;
                    document.getElementById('val-inprogress').textContent = stats.in_progress || 0;
                    document.getElementById('val-overdue').textContent = stats.overdue || 0;
                    document.getElementById('val-critical').textContent = stats.critical || 0;

                    const rate = stats.total ? Math.round((stats.completed / stats.total) * 100) : 0;
                    document.getElementById('val-rate').textContent = rate + '%';
                    document.getElementById('sub-rate-completed').textContent = rate + '% completion rate';

                    // Populate Dept Health (Sample logic, replace with real data from controller if available)
                    if (data.dept_health) {
                        document.getElementById('dept-health').innerHTML = data.dept_health.map(d => `
                    <div style="display:flex;align-items:center;gap:10px;padding:8px 0;border-bottom:1px solid var(--g2);">
                        <span class="dept-pill ${deptClass(d.dept)}">${d.dept.split(' ')[0]}</span>
                        <div style="flex:1;">${barHTML(d.rate)}</div>
                        <span style="font-size:11px;color:var(--muted);white-space:nowrap;">${d.done}/${d.total}</span>
                        ${d.overdue > 0 ? `<span class="badge badge-red" style="font-size:9px; background:var(--redl); color:var(--redd); padding:2px 6px; border-radius:10px;">${d.overdue} OD</span>` : ''}
                    </div>
                `).join('');
                    } else {
                        document.getElementById('dept-health').innerHTML =
                            '<div style="text-align:center; padding:20px; color:var(--muted);">Department data coming soon...</div>';
                    }

                    // Populate Overdue List
                    if (data.overdue_tasks && data.overdue_tasks.length > 0) {
                        document.getElementById('dash-overdue-list').innerHTML = data.overdue_tasks.map(t => `
                    <div style="display:flex;align-items:center;gap:10px;padding:9px 16px;border-bottom:1px solid var(--g2);">
                        <div style="width:6px;height:6px;border-radius:50%;background:var(--red);flex-shrink:0;"></div>
                        <div style="flex:1;min-width:0;">
                            <div style="font-size:12.5px;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">${t.title}</div>
                            <div style="font-size:10.5px;color:var(--muted);">${t.emp_name}</div>
                        </div>
                        <span style="font-size:10px;color:var(--red);font-weight:700;white-space:nowrap;">${Math.abs(Math.round(t.days_overdue))}d ago</span>
                    </div>
                `).join('');
                    } else {
                        document.getElementById('dash-overdue-list').innerHTML =
                            '<div style="text-align:center; padding:40px; color:var(--muted);">✅ No overdue tasks</div>';
                    }

                    // Recent Activity
                    if (data.recent_tasks && data.recent_tasks.length > 0) {
                        document.getElementById('dash-recent').innerHTML = `
                    <table>
                        <thead>
                            <tr>
                                <th>Task</th><th>Assigned To</th><th>Dept</th><th>Due</th><th>Status</th><th>Progress</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${data.recent_tasks.map(t => `
                                                <tr>
                                                    <td data-label="Task"><div style="font-weight:600;max-width:200px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">${t.title}</div></td>
                                                    <td data-label="Assigned To"><div style="display:flex;align-items:center;gap:7px;"><div class="av" style="width:26px;height:26px;font-size:10px;">${initials(t.emp_name)}</div>${t.emp_name}</div></td>
                                                    <td data-label="Dept"><span class="dept-pill ${deptClass(t.dept)}">${t.dept.split(' ')[0]}</span></td>
                                                    <td data-label="Due" style="font-size:11.5px;">${fmt(t.due_date)}</td>
                                                    <td data-label="Status"><span class="badge" style="background:var(--g2); padding:2px 8px; border-radius:10px;">${t.status}</span></td>
                                                    <td data-label="Progress" style="min-width:100px;">${progBar(t.progress || 0)}</td>
                                                </tr>
                                            `).join('')}
                        </tbody>
                    </table>
                `;
                    } else {
                        document.getElementById('dash-recent').innerHTML =
                            '<div style="text-align:center; padding:40px; color:var(--muted);">No recent tasks found.</div>';
                    }
                }
            } catch (e) {
                console.error("Dashboard Refresh Error:", e);
            }
        }

        function openModal(id) {
            document.getElementById(id).classList.add('open');
        }

        function closeModal(id) {
            document.getElementById(id).classList.remove('open');
        }

        /* ── TASK FORM LOGIC ── */
        const DEPT_CATS = {
            'Sales': ['Client Visit', 'Lead Generation', 'Target Achievement', 'Market Report', 'Team Management',
                'Training', 'Admin'
            ],
            'Digital Marketing': ['Content Creation', 'Social Media Post', 'Campaign Management', 'SEO Task',
                'Reporting', 'Design Asset', 'Video Production'
            ],
            'Technology': ['Feature Development', 'Bug Fix', 'Code Review', 'Testing/QA', 'Documentation', 'Deployment',
                'Research'
            ],
            'Operations': ['Client Onboarding', 'SLA Follow-up', 'Client Call', 'Process Update', 'MIS Report',
                'Escalation', 'Coordination'
            ],
            'Human Resources': ['Recruitment', 'Documentation', 'Payroll Processing', 'Policy Update', 'Employee Query',
                'Compliance', 'Training'
            ],
            'Finance': ['Invoice Processing', 'Reconciliation', 'Report Preparation', 'Filing/Compliance',
                'Budget Review', 'Audit Support', 'Vendor Payment'
            ],
            'Admin': ['Procurement', 'Vendor Management', 'Asset Management', 'Office Coordination', 'Travel Booking',
                'Facility Task', 'Correspondence'
            ],
        };

        function onTaskEmpChange() {
            const empSel = document.getElementById('t-emp');
            const opt = empSel.options[empSel.selectedIndex];
            const dept = opt.getAttribute('data-dept') || 'Admin';
            const deptId = opt.getAttribute('data-dept-id') || '';

            document.getElementById('t-dept').value = dept;
            document.getElementById('t-dept-id').value = deptId;

            const catSel = document.getElementById('t-cat');
            const cats = DEPT_CATS[dept] || ['General'];
            catSel.innerHTML = cats.map(c => `<option value="${c}">${c}</option>`).join('');
        }

        document.getElementById('taskForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            const alertBox = document.getElementById('assign-alert');
            alertBox.innerHTML =
                '<div style="color:var(--blue); margin-bottom:10px;">⏳ Assigning task...</div>';

            const formData = new FormData(this);
            const data = Object.fromEntries(formData.entries());
            console.log("Form Data Collected:", data);


            // Map to current backend structure
            const payload = {
                employee_id: data.employee_id,
                department_id: data.department_id,
                start_date: data.start_date,
                end_date: data.due_date,
                tasks: [{
                    title: data.title,
                    priority: data.priority,
                    description: data.description,
                    category: data.category,
                    success_criteria: data.success_criteria,
                    tags: data.tags,
                    estimated_hours: data.estimated_hours,
                    recurring: data.recurring
                }]
            };
            console.log("Submitting Task Payload:", payload);

            try {
                const response = await fetch("{{ route('admin.tasksPerformance.store') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify(payload)
                });

                const res = await response.json();
                if (res.status) {
                    alertBox.innerHTML =
                        `<div class="alert alert-info" style="background:var(--greenl); color:var(--greend); border:1px solid #b8ebd2; padding:10px; border-radius:8px; margin-bottom:15px;">✅ Task assigned successfully!</div>`;
                    setTimeout(() => {
                        closeModal('addTaskModalAdmin');
                        this.reset();
                        refreshDashboard();
                        alertBox.innerHTML = '';
                    }, 1500);
                } else {
                    alertBox.innerHTML =
                        `<div class="alert alert-danger" style="background:var(--redl); color:var(--redd); border:1px solid #f5c0c0; padding:10px; border-radius:8px; margin-bottom:15px;">❌ Error: ${res.message || 'Could not assign task'}</div>`;
                }
            } catch (err) {
                alertBox.innerHTML =
                    `<div class="alert alert-danger" style="background:var(--redl); color:var(--redd); border:1px solid #f5c0c0; padding:10px; border-radius:8px; margin-bottom:15px;">❌ Server error occurred.</div>`;
            }
        });

        document.addEventListener('DOMContentLoaded', refreshDashboard);
    </script>



    <script>
        let isLoadingSubPage = false;

        function loadSubPage(url) {
            if (isLoadingSubPage) return;
            isLoadingSubPage = true;
            // Update URL in browser for filters and back-button support
            window.history.pushState({
                path: url
            }, '', url);
            // Hide only the main dashboard content sections, keep stats/nav permanent
            const dashSections = document.querySelector('.dashboard-sections');
            if (dashSections) dashSections.style.display = 'none';

            const container = document.getElementById('ajax-subpage-container');
            container.innerHTML = `
            <div style="text-align:center; padding:60px; font-family:'Syne', sans-serif; background:var(--w); border-radius:var(--radius); box-shadow:var(--shadow);">
                <div style="font-size:40px; margin-bottom:15px;">⏳</div>
                <h3 style="font-weight:800;">Loading template...</h3>
                <p style="color:var(--muted); font-size:13px;">Updating report view with real-time data.</p>
            </div>
        `;
            container.style.display = 'block';

            // Scroll to the container so user sees the change
            container.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });

            fetch(url)
                .then(res => res.text())
                .then(html => {
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, 'text/html');

                    // Find the main content area
                    let content = doc.querySelector('.content .content') ||
                        doc.querySelector('.main-wrap .content') ||
                        doc.querySelector('.content') ||
                        doc.querySelector('.main-task-board') ||
                        doc.querySelector('.page-content');

                    let hdr = doc.querySelector('.page-hdr');
                    let styles = doc.querySelectorAll('style');

                    if (content) {
                        // Inject styles first
                        let styleHtml = '';
                        styles.forEach(s => styleHtml += s.outerHTML);

                        // Inject content
                        if (hdr && !content.querySelector('.page-hdr')) {
                            container.innerHTML = styleHtml + hdr.outerHTML + content.outerHTML;
                        } else {
                            container.innerHTML = styleHtml + content.outerHTML;
                        }

                        // Intercept "Back to Dashboard" buttons
                        container.querySelectorAll('a').forEach(link => {
                            const href = link.getAttribute('href');
                            if (href && (href.includes('tasksPerformance') && !href.includes('tasklist') && !
                                    href.includes('overdue') && !href.includes('Report') && !href.includes(
                                        'analytics'))) {
                                if (link.textContent.toLowerCase().includes('back') || href.endsWith(
                                        '/tasksPerformance')) {
                                    link.addEventListener('click', (e) => {
                                        e.preventDefault();
                                        goBackToDashboard();
                                    });
                                }
                            }
                        });
                    } else {
                        container.innerHTML = doc.body.innerHTML;
                    }

                    // Execute scripts
                    const scripts = doc.querySelectorAll('script');
                    scripts.forEach(script => {
                        const s = document.createElement('script');
                        s.setAttribute('data-ajax', 'true');
                        if (script.src) {
                            // For external scripts, don't double-load common ones if possible
                            if (!document.querySelector(`script[src^="${script.src.split('?')[0]}"]`)) {
                                s.src = script.src + '?v=' + Date.now();
                                document.body.appendChild(s);
                            }
                        } else {
                            // For inline scripts, we use a blob to ensure they execute in a fresh global-like context
                            // while still allowing them to define global functions.
                            // Or simply append them. To avoid "already declared" errors for let/const, 
                            // we can try to wrap them or just use eval.
                            try {
                                const blob = new Blob([script.textContent], {
                                    type: 'application/javascript'
                                });
                                const url = URL.createObjectURL(blob);
                                const tempScript = document.createElement('script');
                                tempScript.src = url;
                                tempScript.onload = () => URL.revokeObjectURL(url);
                                document.body.appendChild(tempScript);
                            } catch (e) {
                                // Fallback
                                s.textContent = script.textContent;
                                document.body.appendChild(s);
                            }
                        }
                    });
                })
                .catch(err => {
                    console.error("AJAX Load Error:", err);
                    container.innerHTML =
                        '<div class="alert alert-danger" style="margin:20px; padding:20px; background:var(--redl); color:var(--redd); border-radius:10px;">❌ Failed to load. Please try again.</div>';
                })
                .finally(() => {
                    isLoadingSubPage = false;
                });
        }

        function goBackToDashboard() {
            document.getElementById('ajax-subpage-container').style.display = 'none';
            document.getElementById('ajax-subpage-container').innerHTML = '';
            const dashSections = document.querySelector('.dashboard-sections');
            if (dashSections) dashSections.style.display = 'block';
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        }
    </script>
@endpush
