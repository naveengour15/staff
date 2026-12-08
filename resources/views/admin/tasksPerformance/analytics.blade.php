@extends('layouts.admin')
@section('title', 'Analytics & Insights - Task Dashboard')
@section('page-title', 'Analytics & Insights')
@section('page-sub', 'Data-driven intelligence')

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

        /* ── ANALYTICS CHART (CSS-only bars) ── */
        .bar-chart {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .bar-row {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .bar-label {
            font-size: 12px;
            font-weight: 600;
            min-width: 140px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .bar-track {
            flex: 1;
            background: var(--g2);
            height: 8px;
            border-radius: 10px;
            overflow: hidden;
        }

        .bar-fill {
            height: 100%;
            border-radius: 10px;
            transition: width 0.6s cubic-bezier(0.1, 0, 0, 1);
        }

        .bar-val {
            font-family: 'DM Mono', monospace;
            font-size: 11.5px;
            font-weight: 700;
            min-width: 40px;
            text-align: right;
        }

        /* ── INSIGHT CARDS ── */
        .insight-card {
            background: var(--k);
            color: var(--w);
            border-radius: var(--radius);
            padding: 18px;
            display: flex;
            align-items: center;
            gap: 16px;
            box-shadow: var(--shadow);
            border-bottom: 3px solid var(--y);
        }

        .insight-icon {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .insight-val {
            font-family: 'Syne', sans-serif;
            font-size: 22px;
            font-weight: 800;
            line-height: 1;
        }

        .insight-label {
            font-size: 10px;
            color: rgba(255, 255, 255, 0.5);
            margin-top: 2px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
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

        .btn-outline {
            background: transparent;
            color: var(--text);
            border: 1.5px solid var(--border);
        }

        .btn-sm {
            padding: 5px 12px;
            font-size: 11.5px;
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


        .employee-card-box {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            margin-bottom: 20px;
        }

        .analytics-card-report {
            display: grid;
            grid-template-columns: repeat(2, 1fr) gap:16px;
            margin-bottom: 16px;
        }

        @media(max-width:991px) {
            .modal-body {
                padding: 16px;
            }

            .employee-card-box {
                grid-template-columns: repeat(2, 1fr)
            }

            .analytics-card-report {
                grid-template-columns: repeat(1, 1fr)
            }
        }

        @media (max-width:767px) {

            .priority-report-table,
            .priority-report-table thead,
            .priority-report-table tbody,
            .priority-report-table th,
            .priority-report-table td,
            .priority-report-table tr {
                display: block;
                width: 100%;
            }

            .priority-report-table thead {
                display: none;
            }

            .priority-report-table tr {
                border: 1px solid var(--border);
                border-radius: 10px;
                margin-bottom: 12px;
                background: #fff;
                overflow: hidden;
            }

            .priority-report-table td {
                position: relative;
                padding: 10px 12px 10px 42%;
                border: none;
                border-bottom: 1px solid var(--border);
                text-align: right;
                min-height: 42px;
            }

            .priority-report-table td:last-child {
                border-bottom: none;
            }

            .priority-report-table td::before {
                position: absolute;
                left: 12px;
                top: 10px;
                width: 35%;
                text-align: left;
                font-weight: 600;
                color: #666;
            }

            .priority-report-table td:nth-child(1)::before {
                content: "Priority";
            }

            .priority-report-table td:nth-child(2)::before {
                content: "Total";
            }

            .priority-report-table td:nth-child(3)::before {
                content: "Overdue";
            }

            .priority-report-table td:nth-child(4)::before {
                content: "Breach Rate";
            }

            /* Progress bar row */
            /* Breach Rate */
            .priority-report-table td:nth-child(4) {
                padding-left: 42%;
            }

            .priority-report-table td:nth-child(4)>div {
                display: flex !important;
                align-items: center !important;
                justify-content: flex-end !important;
                gap: 8px !important;
                width: 100%;
            }

            .priority-report-table td:nth-child(4) span {
                min-width: 40px !important;
                text-align: right !important;
                display: inline-block !important;
                line-height: 1 !important;
            }

            .priority-report-table td:nth-child(4)>div>div {
                flex: 1;
                max-width: 140px;
            }

            .priority-report-table td {
                position: relative;
                padding: 12px 12px 12px 38%;
                border: none;
                border-bottom: 1px solid var(--border);
                text-align: right;
                min-height: 44px;
            }

            .priority-report-table td::before {
                position: absolute;
                left: 12px;
                top: 12px;
                width: 30%;
                text-align: left;
                font-weight: 600;
                color: #666;
            }

            /* Breach Rate Row */
            .priority-report-table td:nth-child(4) {
                text-align: right;
            }

            .priority-report-table td:nth-child(4)>div {
                display: flex !important;
                align-items: center !important;
                justify-content: flex-end !important;
                gap: 8px !important;
                width: 100%;
            }

            .priority-report-table td:nth-child(4)>div>div {
                flex: 1;
                min-width: 30px;
                max-width: 50px;
            }

            .priority-report-table td:nth-child(4) span {
                min-width: 20px !important;
                text-align: right !important;
                display: inline-block !important;
                line-height: 1.2 !important;
            }

        }

        @media(max-width:575px) {
            .employee-card-box {
                grid-template-columns: repeat(1, 1fr)
            }

            .insight-val {
                font-size: 18px;
            }
        }
    </style>

    <div class="analytics-inside-section">
        <div class="page-hdr">
            <div>
                <h2>Analytics & Insights</h2>
                <p>Data-driven task performance intelligence</p>
            </div>
            <div style="display:flex;gap:8px;">
                <a href="{{ route($routePrefix . '.tasksPerformance.index') }}" class="btn btn-outline btn-sm">← Back to
                    Dashboard</a>
                <button class="btn btn-outline btn-sm" onclick="exportAnalytics()">↓ Export Report</button>
            </div>
        </div>

        <div class="employee-card-box" id="insight-cards"></div>

        <div class="analytics-card-report">
            <div class="card">
                <div class="card-hdr">
                    <div class="card-hdr-title">🏆 Task Completion Rate — Top Performers</div>
                </div>
                <div class="card-body" id="top-performers"></div>
            </div>
            <div class="card">
                <div class="card-hdr">
                    <div class="card-hdr-title">📊 On-Time Delivery Rate by Department</div>
                </div>
                <div class="card-body" id="dept-ontime"></div>
            </div>
        </div>

        <div class="analytics-card-report">
            <div class="card">
                <div class="card-hdr">
                    <div class="card-hdr-title">🔥 Priority Breach Analysis</div>
                </div>
                <div class="card-body" id="priority-breach"></div>
            </div>
            <div class="card">
                <div class="card-hdr">
                    <div class="card-hdr-title">⏱ Average Task Completion Time (Days)</div>
                </div>
                <div class="card-body" id="avg-tat"></div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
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

        function deptClass(dept) {
            return 'd-' + (dept || '').split(' ')[0];
        }

        function scoreColor(s) {
            if (s >= 85) return 'var(--green)';
            if (s >= 65) return 'var(--blue)';
            if (s >= 45) return 'var(--orange)';
            return 'var(--red)';
        }

        function barHTML(pct, color) {
            return `<div style="display:flex;align-items:center;gap:8px;">
    <div style="flex:1;background:var(--g2);border-radius:20px;height:5px;overflow:hidden;">
      <div style="width:${Math.min(100,pct)}%;height:100%;border-radius:20px;background:${color||scoreColor(pct)};"></div>
    </div>
    <span style="font-family:'DM Mono',monospace;font-size:11px;font-weight:700;color:${color||scoreColor(pct)};min-width:32px;">${Math.round(pct)}%</span>
  </div>`;
        }

        async function renderAnalytics() {
            try {
                const res = await fetch("{{ route('admin.tasksPerformance.analytics') }}", {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });
                const data = await res.json();

                // 1. Insights
                var ins = data.insights;
                document.getElementById('insight-cards').innerHTML = [{
                        icon: '🏆',
                        val: ins.bestEmp ? ins.bestEmp.name.split(' ')[0] : '—',
                        label: 'Best Performer',
                        sub: ins.bestEmp ? ins.bestEmp.rate + '% · ' + ins.bestEmp.done + ' done' : 'No data'
                    },
                    {
                        icon: '⚡',
                        val: ins.avgComp + '%',
                        label: 'Completion Rate',
                        sub: `${ins.doneTasks} of ${ins.totalTasks} tasks`
                    },
                    {
                        icon: '🚨',
                        val: ins.critOD,
                        label: 'Critical Overdue',
                        sub: ins.critOD > 0 ? 'Needs urgent attention' : '✅ All critical on track'
                    },
                ].map(x => `<div class="insight-card">
      <div class="insight-icon">${x.icon}</div>
      <div><div class="insight-val">${x.val}</div><div style="font-size:12px;color:rgba(255,255,255,0.6);margin-top:3px;font-weight:600;">${x.label}</div><div class="insight-label">${x.sub}</div></div>
    </div>`).join('');

                // 2. Top Performers
                document.getElementById('top-performers').innerHTML = data.topPerformers.length === 0 ?
                    '<div style="text-align:center;color:var(--muted);padding:20px;">No rankings available</div>' :
                    `<div class="bar-chart">${data.topPerformers.map((p,i)=>`<div class="bar-row">
                  <div style="display:flex;align-items:center;gap:8px;min-width:140px;">
                    <span style="font-family:'Syne',sans-serif;font-size:13px;font-weight:800;color:${i<3?'var(--yd)':'var(--muted)'};">${i<3?['🥇','🥈','🥉'][i]:i+1}</span>
                    <div class="av" style="width:24px;height:24px;font-size:9px;">${initials(p.name)}</div>
                    <span style="font-size:12px;font-weight:600;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;max-width:100px;">${p.name.split(' ')[0]}</span>
                  </div>
                  <div class="bar-track"><div class="bar-fill" style="width:${p.rate}%;background:${scoreColor(p.rate)};"></div></div>
                  <span class="bar-val" style="color:${scoreColor(p.rate)};">${p.rate}%</span>
                  <span style="font-size:10px;color:var(--muted);min-width:50px;">${p.done}/${p.total}</span>
                </div>`).join('')}</div>`;

                // 3. Dept On-Time Rate
                document.getElementById('dept-ontime').innerHTML = `<div class="bar-chart">${data.deptOnTime.map(d=>{
      return `<div class="bar-row">
                <span class="dept-pill ${deptClass(d.name)}" style="min-width:90px;text-align:center;">${d.name.split(' ')[0]}</span>
                <div class="bar-track"><div class="bar-fill" style="width:${d.rate||0}%;background:${d.rate===null?'var(--g3)':scoreColor(d.rate)};"></div></div>
                <span class="bar-val" style="color:${d.rate===null?'var(--muted)':scoreColor(d.rate)};">${d.rate===null?'N/A':d.rate+'%'}</span>
              </div>`;
    }).join('')}</div>`;

                // 4. Priority Breach
                document.getElementById('priority-breach').innerHTML = `<table class="priority-report-table" style="width:100%;border-collapse:collapse;font-size:12.5px;">
      <thead><tr>${['Priority','Total','Overdue','Breach Rate'].map(h=>`<th style="background:var(--k);color:var(--y);padding:7px 12px;font-size:9.5px;font-weight:700;letter-spacing:0.7px;text-transform:uppercase;text-align:left;">${h}</th>`).join('')}</tr></thead>
      <tbody>${data.priorityBreach.map(p=>{
        return `<tr style="border-bottom:1px solid var(--border);">
                  <td style="padding:8px 12px;"><span class="badge ${PRI_META[p.priority]?.badge}">${PRI_META[p.priority]?.icon} ${PRI_META[p.priority]?.label}</span></td>
                  <td style="padding:8px 12px;font-weight:700;">${p.total}</td>
                  <td style="padding:8px 12px;font-weight:700;color:${p.od>0?'var(--red)':'var(--green)'};">${p.od}</td>
                  <td style="padding:8px 12px;">${barHTML(p.rate, p.rate===0?'var(--green)':'var(--red)')}</td>
                </tr>`;
      }).join('')}</tbody></table>`;

                document.getElementById('avg-tat').innerHTML =
                    '<div style="text-align:center;color:var(--muted);padding:40px;">Average TAT analytics coming soon in next update.</div>';

            } catch (e) {
                console.error(e);
            }
        }

        async function exportAnalytics() {
            try {
                const res = await fetch("{{ route('admin.tasksPerformance.analytics') }}", {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });
                const data = await res.json();

                let csvRows = [];

                // Section 1: Insights
                csvRows.push(['ANALYTICS INSIGHTS SUMMARY']);
                csvRows.push(['Metric', 'Value']);
                csvRows.push(['Total Tasks', data.insights.totalTasks]);
                csvRows.push(['Completed Tasks', data.insights.doneTasks]);
                csvRows.push(['Overall Completion Rate', data.insights.avgComp + '%']);
                csvRows.push(['Critical Overdue Count', data.insights.critOD]);
                csvRows.push([]);

                // Section 2: Top Performers
                csvRows.push(['TOP PERFORMERS RANKING']);
                csvRows.push(['Rank', 'Name', 'Tasks Done', 'Total Assigned', 'Success Rate']);
                data.topPerformers.forEach((p, i) => {
                    csvRows.push([i + 1, p.name, p.done, p.total, p.rate + '%']);
                });
                csvRows.push([]);

                // Section 3: Department Performance
                csvRows.push(['DEPARTMENT PERFORMANCE (On-Time Delivery)']);
                csvRows.push(['Department', 'Performance Rate']);
                data.deptOnTime.forEach(d => {
                    csvRows.push([d.name, d.rate === null ? 'N/A' : d.rate + '%']);
                });
                csvRows.push([]);

                // Section 4: Priority Breach
                csvRows.push(['PRIORITY BREACH ANALYSIS']);
                csvRows.push(['Priority Level', 'Total Tasks', 'Overdue Tasks', 'Breach Rate']);
                data.priorityBreach.forEach(p => {
                    csvRows.push([p.priority.toUpperCase(), p.total, p.od, p.rate + '%']);
                });

                const csvString = csvRows.map(row => row.map(val => `"${String(val).replace(/"/g, '""')}"`).join(","))
                    .join("\n");
                const blob = new Blob([csvString], {
                    type: 'text/csv;charset=utf-8;'
                });
                const url = URL.createObjectURL(blob);
                const link = document.createElement("a");
                link.setAttribute("href", url);
                link.setAttribute("download", `Analytics_DeepDive_${new Date().toISOString().slice(0,10)}.csv`);
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);

            } catch (e) {
                console.error("Export Error:", e);
                Swal.fire('Error', 'Failed to generate the deep-dive report.', 'error');
            }
        }

        // INIT
        renderAnalytics();
    </script>
@endpush
