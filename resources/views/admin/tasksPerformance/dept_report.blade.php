@extends('layouts.admin')
@section('title', 'Department Report - Task Dashboard')
@section('page-title', 'Department Report')
@section('page-sub', 'Organization health metrics')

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

        .department-report-card {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
            margin-bottom: 14px;
            "

        }

        @media(max-width:575px) {
            .department-report-card {
                grid-template-columns: repeat(2, 1fr);
            }
        }
    </style>

    <div class="department-report-section">
        <div class="page-hdr">
            <div>
                <h2>Department Report</h2>
                <p>Task health and delivery metrics by department</p>
            </div>
            <div>
                <a href="{{ route($routePrefix . '.tasksPerformance.index') }}" class="btn btn-outline btn-sm">← Back to
                    Dashboard</a>
            </div>
        </div>

        <div id="dept-report-cards"></div>
    </div>
@endsection

@push('scripts')
    @push('scripts')
        <script>
            var DEPARTMENTS = @json($departments);

            function deptClass(dept) {
                return 'd-' + (dept || '').split(' ')[0];
            }

            function scoreColor(s) {
                if (s >= 85) return 'var(--green)';
                if (s >= 65) return 'var(--blue)';
                if (s >= 45) return 'var(--orange)';
                return 'var(--red)';
            }

            function renderDeptReport() {
                document.getElementById('dept-report-cards').innerHTML = DEPARTMENTS.map(d => {
                    const dept = d.name;
                    const done = d.done;
                    const overdue = d.overdue;
                    const inprog = d.inprog;
                    const total = d.total;
                    const comp = d.completion;
                    const empCount = d.empCount;
                    const critOD = d.critOD;

                    return `<div class="card" style="border-left:4px solid ${overdue>0?'var(--red)':comp>80?'var(--green)':'var(--y)'};">
      <div class="card-hdr">
        <div style="display:flex;align-items:center;gap:10px;">
          <span class="dept-pill ${deptClass(dept)}">${dept}</span>
          <div class="card-hdr-title"></div>
        </div>
        <div style="display:flex;gap:10px;align-items:center;">
          <span style="font-size:11.5px;color:var(--muted);">${empCount} employees · ${total} tasks</span>
          ${critOD>0?`<span class="badge badge-red" style="font-size:9.5px;">${critOD} critical OD</span>`:''}
          ${comp>=80?'<span class="badge badge-green" style="font-size:9.5px;">On Track</span>':overdue>0?'<span class="badge badge-red" style="font-size:9.5px;">Needs Attention</span>':''}
        </div>
      </div>
      <div class="card-body" style="padding:14px 18px;">
        <div class="department-report-card">
          ${[['Total',total,''],['Done',done,'color:var(--greend)'],['In Progress',inprog,'color:var(--blue)'],['Overdue',overdue,`color:${overdue>0?'var(--red)':'var(--muted)'}`]].map(([l,v,s])=>`<div style="text-align:center;background:var(--g1);border-radius:8px;padding:10px;">
                                            <div style="font-size:9.5px;font-weight:700;text-transform:uppercase;color:var(--muted);margin-bottom:4px;">${l}</div>
                                            <div style="font-family:'Syne',sans-serif;font-size:18px;font-weight:800;${s};">${v}</div>
                                          </div>`).join('')}
        </div>
        <div style="display:flex;align-items:center;gap:10px;">
            <div style="flex:1;background:var(--g2);height:8px;border-radius:20px;overflow:hidden;">
                <div style="width:${comp}%;height:100%;background:${scoreColor(comp)};"></div>
            </div>
            <span style="font-family:'Syne',sans-serif;font-weight:800;font-size:14px;color:${scoreColor(comp)};">${comp}%</span>
        </div>
      </div>
    </div>`;
                }).join('');
            }

            renderDeptReport();
        </script>
    @endpush
