@extends('layouts.admin')
@section('title', 'Task Board - Task Dashboard')
@section('page-title', 'Task Board')
@section('page-sub', 'Kanban visualization')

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

        /* ── KANBAN ── */
        .board {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            min-height: 400px;
        }

        .lane {
            background: var(--g1);
            border-radius: var(--radius);
            padding: 14px;
            border: 1px solid var(--border);
        }

        .lane-hdr {
            font-family: 'Syne', sans-serif;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.7px;
            color: var(--muted);
            margin-bottom: 12px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .task-card {
            background: var(--w);
            border-radius: 8px;
            padding: 12px;
            margin-bottom: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
            border-left: 3px solid var(--border);
            cursor: pointer;
            transition: transform 0.1s;
        }

        .task-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        .task-title {
            font-size: 12.5px;
            font-weight: 600;
            margin-bottom: 6px;
            line-height: 1.4;
        }

        .task-meta {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 10px;
            color: var(--muted);
        }
    </style>

    <div class="content">
        <div class="page-hdr">
            <div>
                <h2>Task Board</h2>
                <p>Visual workflow management</p>
            </div>
            <div>
                <a href="{{ route($routePrefix . '.tasksPerformance.index') }}" class="btn btn-outline btn-sm">← Back to
                    Dashboard</a>
            </div>
        </div>

        <div class="board" id="kanban-board">
            <div class="lane">
                <div class="lane-hdr"><span>To Do</span><span class="lane-count" id="count-todo">0</span></div>
                <div class="lane-body" id="lane-todo"></div>
            </div>
            <div class="lane">
                <div class="lane-hdr"><span>In Progress</span><span class="lane-count" id="count-inprogress">0</span></div>
                <div class="lane-body" id="lane-inprogress"></div>
            </div>
            <div class="lane">
                <div class="lane-hdr"><span>In Review</span><span class="lane-count" id="count-review">0</span></div>
                <div class="lane-body" id="lane-review"></div>
            </div>
            <div class="lane">
                <div class="lane-hdr"><span>Done</span><span class="lane-count" id="count-done">0</span></div>
                <div class="lane-body" id="lane-done"></div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const K = 'co_tm_';
        const ld = (k, d) => {
            try {
                const v = localStorage.getItem(K + k);
                return v ? JSON.parse(v) : d;
            } catch (e) {
                return d;
            }
        };
        const getTasks = () => ld('tasks', []);

        function renderBoard() {
            const tasks = getTasks();
            const lanes = ['todo', 'inprogress', 'review', 'done'];

            lanes.forEach(l => {
                const lt = tasks.filter(t => t.status === l);
                document.getElementById('count-' + l).textContent = lt.length;
                document.getElementById('lane-' + l).innerHTML = lt.length === 0 ?
                    `<div style="text-align:center;padding:20px;font-size:11px;color:var(--muted);border:1px dashed var(--border);border-radius:8px;">No tasks</div>` :
                    lt.map(t => `
        <div class="task-card">
            <div class="task-title">${t.title}</div>
            <div class="task-meta">
                <span>👤 ${t.empName?.split(' ')[0]}</span>
                <span>📅 ${t.due?.split('-').slice(1).join('/')}</span>
            </div>
        </div>
      `).join('');
            });
        }
        renderBoard();
    </script>
@endpush
