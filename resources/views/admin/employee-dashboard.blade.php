@extends('layouts.admin')

@section('title', 'My Dashboard')
@section('page-title', 'Welcome, ' . $employee->full_name)
@section('page-sub', 'Your personal dashboard')

@section('content')
    <style>
        .girdformobilegap {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 20px;
        }

        .dashboard-filter-box {
            display: flex;
            gap: 15px;
            align-items: flex-end;
        }

        .filter-date {
            width: 100%;
            display: flex;
            gap: 10px;
        }

        .filter-input {
            width: 100%;
        }

        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 10px;
            text-align: left;
        }

        .cal-card-compact {
            margin: 10px;
        }

        .tody-visit-box {
            width: 100%;
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin-bottom: 15px;
        }

        .dashboard-filter-btn-box {
            display: flex;
            gap: 15px;
        }

        .add-visit-detail-box {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 9999;
            background: rgba(0, 0, 0, 0.75);
            backdrop-filter: blur(4px);
            justify-content: center;
            align-items: center;
        }

        .add-visit-detail-wrapper {
            background: #fff;
            border-radius: 16px;
            padding: 24px;
            width: min(420px, 95vw);
            box-shadow: 0 20px 60px rgba(0, 0, 0, .4);
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        @media(max-width:991px) {
            .filter-date {
                width: 100%;
            }

            .filter-input {
                width: 100%;
            }

            .dashboard-filter-box {
                width: 100%;
                flex-direction: column;
            }
        }

        /* Mobile Responsive Styles for Employee Panel */
        @media (max-width: 768px) {
            .page-hdr {
                flex-direction: column !important;
                gap: 8px !important;
            }

            .page-hdr h1 {
                font-size: 20px !important;
            }

            .page-hdr p {
                font-size: 12px !important;
            }

            .card-hdr {
                flex-direction: column !important;
                gap: 6px !important;
            }

            .card-body {
                padding: 12px !important;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr) !important;
                gap: 8px !important;
            }

            .stats-grid>div {
                padding: 10px !important;
            }

            .stats-grid>div>div[style*="font-size:24px"] {
                font-size: 18px !important;
            }

            .stats-grid>div>div[style*="font-size:11px"] {
                font-size: 10px !important;
            }

            .action-btns {
                flex-direction: column !important;
                gap: 8px !important;
            }

            .action-btns form,
            .action-btns .badge {
                width: 100% !important;
            }

            .action-btns button {
                width: 100% !important;
                justify-content: center !important;
            }

            .info-row {
                flex-direction: column !important;
                gap: 4px !important;
                padding: 10px !important;
            }

            .info-row>span:first-child {
                font-size: 11px !important;
                color: var(--muted) !important;
            }

            .info-row>strong {
                font-size: 15px !important;
            }

            .break-row {
                flex-direction: column !important;
                gap: 6px !important;
                align-items: flex-start !important;
            }

            .break-info {
                flex-wrap: wrap !important;
                gap: 6px !important;
                font-size: 12px !important;
            }

            .kra-stats {
                grid-template-columns: repeat(2, 1fr) !important;
                gap: 8px !important;
            }

            .kra-stats>div {
                padding: 10px !important;
            }

            .kra-stats>div>div[style*="font-size:32px"] {
                font-size: 22px !important;
            }

            .tbl-wrap {
                overflow-x: auto !important;
                -webkit-overflow-scrolling: touch !important;
            }

            table {
                font-size: 11px !important;
            }

            th,
            td {
                padding: 3px 4px !important;
                white-space: nowrap !important;
            }

            .badge {
                font-size: 10px !important;
                padding: 2px 5px !important;
            }

            table thead {
                display: none;
            }

            table,
            tbody,
            tr,
            td {
                display: block;
                width: 100%;
            }

            tr {
                margin-bottom: 10px;
                border: 1px solid #ddd;
                border-radius: 8px;
                padding: 10px;
                background: #fff;
            }

            td {
                text-align: right;
                padding-left: 50%;
                position: relative;
            }

            td::before {
                content: attr(data-label);
                position: absolute;
                left: 10px;
                width: 45%;
                font-weight: bold;
                text-align: left;
            }
        }

        @media(max-width:575px) {
            .card-02 {
                background: transparent;
                box-shadow: none;
                margin-bottom: 0px;
            }

            .card-02 .card-hdr {
                border-bottom: none;
                padding: 0px;
            }

            .dashboard-filter-btn-box {
                width: 100%;
            }

            .dashboard-filter-btn-box .btn {
                width: 50%;
                justify-content: center;
            }
        }

        @media (max-width: 480px) {
            .page-hdr h1 {
                font-size: 18px !important;
            }

            .stats-grid {
                grid-template-columns: 1fr 1fr !important;
            }

            [style*="font-size:24px"] {
                font-size: 18px !important;
            }

            .card-body {
                padding: 10px !important;
            }

            .girdformobile {
                grid-template-columns: repeat(2, 1fr) !important;
            }

            .girdformobilegap {
                gap: 0 !important;
                grid-template-columns: repeat(1, 1fr);
                margin-bottom: 0 !important;
            }

            .filter-date {
                flex-wrap: wrap;
            }
        }

        .btn {
            padding: 12px 18px;
        }


        /* attendance-toggle-header{
                width:100%;
                display:flex;
                justify-content:space-between;
                align-items:center;
                padding:12px 14px;
                border:1px solid #e5e5e5;
                border-radius:10px;
                background:#fff;
                cursor:pointer;
                margin-bottom:12px;
                transition:0.3s ease;
            }

            .attendance-toggle-header:hover{
                background:#f8f9fa;
            }

            .attendance-toggle-title{
                font-size:14px;
                font-weight:600;
                color:#222;
            }

            .attendance-toggle-icon{
                font-size:14px;
                transition:0.3s ease;
                color:#444;
            }

            .attendance-toggle-icon.rotate{
                transform:rotate(180deg);
            } */


        .attendance-toggle-wrap {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            padding: 10px;
            background: #fff;
            margin-bottom: 20px;
            border-radius: 8px;
        }

        .attendance-toggle-title {
            font-size: 14px;
            font-weight: 600;
            color: #222;
        }

        .attendance-toggle-btn {
            width: 28px;
            height: 28px;
            border: none;
            border-radius: 6px;
            background: #f1f1f1;
            cursor: pointer;
            display: flex;
            justify-content: center;
            align-items: center;
            transition: 0.3s ease;
        }

        .attendance-toggle-btn:hover {
            background: #e2e2e2;
        }

        .attendance-toggle-btn span {
            font-size: 12px;
            transition: 0.3s ease;
        }

        .attendance-toggle-btn.active span {
            transform: rotate(180deg);
        }
    </style>

    {{-- Today's Date & Attendance Clock --}}
    <div class="page-hdr" style="margin-bottom:10px;">
        <div class="page-hdr-left">
            <h1>Welcome, {{ $employee->full_name }}</h1>
            <p>{{ now()->format('l, F d, Y') }} | Employee Code: {{ $employee->employee_code }}</p>
        </div>
        @if ($rejectedDocsCount > 0)
            <a href="{{ route('staff.profile') }}" class="btn btn-outline"
                style="border:2px solid var(--red);color:var(--red);">
                ⚠️ {{ $rejectedDocsCount }} Document(s) Rejected - Click to Resubmit
            </a>
        @endif
    </div>

    @if ($rejectedDocsCount > 0)
        <div style="background:var(--redl);border:2px solid var(--red);border-radius:8px;padding:15px;margin-bottom:10px;">
            <div style="display:flex;align-items:center;gap:10px;">
                <span style="font-size:24px;">⚠️</span>
                <div>
                    <div style="font-weight:700;color:var(--red);font-size:14px;">Action Required: Rejected Documents</div>
                    <div style="font-size:13px;color:var(--muted);margin-top:4px;">
                        You have <strong>{{ $rejectedDocsCount }}</strong> rejected document(s) that need resubmission.
                        <a href="{{ route('staff.profile') }}" style="color:var(--blue);font-weight:600;">View & Resubmit
                            →</a>
                    </div>
                </div>
            </div>
        </div>
    @endif




    <div class="stat-grid">
        {{-- Total Employees - Only show if has subordinates --}}
        @if ($hasSubordinates && $statCards['total_employees']['show'])
            <a href="{{ route($statCards['total_employees']['route']) }}" class="stat-card"
                style="text-decoration:none;color:inherit;">
                <div style="position:absolute;top:16px;right:16px;font-size:22px;opacity:0.15;">
                    {{ $statCards['total_employees']['icon'] }}</div>
                <div class="stat-label">{{ $statCards['total_employees']['label'] }}</div>
                <div class="stat-val">{{ $statCards['total_employees']['count'] }}</div>
                <div class="stat-sub">Total · employees</div>
            </a>
        @endif

        {{-- Late Logins - Only show if has subordinates --}}
        @if ($hasSubordinates && $statCards['late_logins']['show'])
            <a href="{{ route($statCards['late_logins']['route']) }}" class="stat-card"
                style="text-decoration:none;color:inherit;">
                <div style="position:absolute;top:16px;right:16px;font-size:22px;opacity:0.15;">
                    {{ $statCards['late_logins']['icon'] }}</div>
                <div class="stat-label">{{ $statCards['late_logins']['label'] }}</div>
                <div class="stat-val">{{ $statCards['late_logins']['count'] }}</div>
                <div class="stat-sub">Total · as of today</div>
            </a>
        @endif

        {{-- Attendance - Only show if has subordinates --}}
        @if ($hasSubordinates && $statCards['attendance']['show'])
            <a href="{{ route($statCards['attendance']['route']) }}" class="stat-card"
                style="text-decoration:none;color:inherit;">
                <div style="position:absolute;top:16px;right:16px;font-size:22px;opacity:0.15;">
                    {{ $statCards['attendance']['icon'] }}</div>
                <div class="stat-label">{{ $statCards['attendance']['label'] }}</div>
                <div class="stat-val">{{ $statCards['attendance']['count'] }}</div>
                <div class="stat-sub">All · as of today present</div>
            </a>
        @endif

        {{-- Dispute Tracker --}}
        @if ($statCards['dispute_tracker']['show'])
            <a href="{{ route($statCards['dispute_tracker']['route']) }}"
                class="stat-card {{ $statCards['dispute_tracker']['color'] ?? '' }}"
                style="text-decoration:none;color:inherit;">
                <div style="position:absolute;top:16px;right:16px;font-size:22px;opacity:0.15;">
                    {{ $statCards['dispute_tracker']['icon'] }}</div>
                <div class="stat-label">{{ $statCards['dispute_tracker']['label'] }}</div>
                <div class="stat-val"
                    style="color:{{ isset($statCards['dispute_tracker']['color']) && $statCards['dispute_tracker']['color'] === 'blue' ? 'var(--blue)' : 'inherit' }};">
                    {{ $statCards['dispute_tracker']['count'] }}</div>
                <div class="stat-sub">Total dispute</div>
            </a>
        @endif

        {{-- Tickets --}}
        @if ($statCards['tickets']['show'])
            <a href="{{ route($statCards['tickets']['route']) }}" class="stat-card"
                style="text-decoration:none;color:inherit;">
                <div style="position:absolute;top:16px;right:16px;font-size:22px;opacity:0.15;">
                    {{ $statCards['tickets']['icon'] }}</div>
                <div class="stat-label">{{ $statCards['tickets']['label'] }}</div>
                <div class="stat-val">{{ $statCards['tickets']['count'] }}</div>
                <div class="stat-sub">Today's ticket</div>
            </a>
        @endif

        {{-- Tasks --}}
        @if ($statCards['tasks']['show'])
            <a href="{{ route($statCards['tasks']['route']) }}" class="stat-card"
                style="text-decoration:none;color:inherit;">
                <div style="position:absolute;top:16px;right:16px;font-size:22px;opacity:0.15;">
                    {{ $statCards['tasks']['icon'] }}</div>
                <div class="stat-label">{{ $statCards['tasks']['label'] }}</div>
                <div class="stat-val">{{ $statCards['tasks']['count'] }}</div>
                <div class="stat-sub">Today's tasks</div>
            </a>
        @endif

        {{-- Leaves --}}
        @if ($statCards['leaves']['show'])
            <a href="{{ route($statCards['leaves']['route']) }}"
                class="stat-card {{ $statCards['leaves']['color'] ?? '' }}" style="text-decoration:none;color:inherit;">
                <div style="position:absolute;top:16px;right:16px;font-size:22px;opacity:0.15;">
                    {{ $statCards['leaves']['icon'] }}</div>
                <div class="stat-label">{{ $statCards['leaves']['label'] }}</div>
                <div class="stat-val"
                    style="color:{{ isset($statCards['leaves']['color']) && $statCards['leaves']['color'] === 'green' ? 'var(--green)' : 'inherit' }};">
                    {{ $statCards['leaves']['count'] }}</div>
                <div class="stat-sub">Today's leaves</div>
            </a>
        @endif

        {{-- Communication --}}
        @if ($statCards['communication']['show'])
            <a href="{{ route($statCards['communication']['route']) }}"
                class="stat-card {{ $statCards['communication']['color'] ?? '' }}"
                style="text-decoration:none;color:inherit;">
                <div style="position:absolute;top:16px;right:16px;font-size:22px;opacity:0.15;">
                    {{ $statCards['communication']['icon'] }}</div>
                <div class="stat-label">{{ $statCards['communication']['label'] }}</div>
                <div class="stat-val"
                    style="color:{{ isset($statCards['communication']['color']) && $statCards['communication']['color'] === 'red' ? 'var(--red)' : 'inherit' }};">
                    {{ $statCards['communication']['count'] }}</div>
                <div class="stat-sub">Total Communications</div>
            </a>
        @endif

        {{-- Travel Claims - Only show for Sales department --}}
        @if ($statCards['travel_claims']['show'])
            <a href="{{ route($statCards['travel_claims']['route']) }}" class="stat-card"
                style="text-decoration:none;color:inherit;">
                <div style="position:absolute;top:16px;right:16px;font-size:22px;opacity:0.15;">
                    {{ $statCards['travel_claims']['icon'] }}</div>
                <div class="stat-label">{{ $statCards['travel_claims']['label'] }}</div>
                <div class="stat-val">{{ $statCards['travel_claims']['count'] }}</div>
                <div class="stat-sub">Today's travel claims</div>
            </a>
        @endif

    </div>


    {{-- 1️⃣ Ye DIV apne `hr-broadcast-card` ke UPER paste karo --}}
    <div id="policy-alert"
        style="display:none; background:#fef2f2; border-left:4px solid #ef4444; color:#b91c1c; padding:12px; margin-bottom:15px; font-weight:600; text-align:center;">
        ⚠️ Note: Please accept the pending policy below. You will not be able to Clock In Clock Out until this is accepted.
    </div>
    <div class="card" style="display:none;" id="hr-broadcast-card">
        <div class="card-hdr">
            <span class="card-hdr-title">Notification</span>
        </div>
        <div class="card-body">
            <div id="broadcast-loading" style="color:#7A7672;font-size:13px;">Loading notifications...</div>
            <div id="broadcast-empty" style="display:none;color:#7A7672;font-size:13px;">No notifications found for your
                employee or department.</div>
            <div id="broadcast-list" style="display:grid;gap:10px;"></div>
        </div>
    </div>

    @php
        use Carbon\Carbon;
        $isToDay = Carbon::today()->isSunday();
        //  $isToDay = Carbon::today()->isThursday();
        $isTodayHoliday = $isTodayHoliday ?? false;
        // $showlogin = $isToDay || $isTodayHoliday;

        $joiningDate = Carbon::parse($employee->date_of_joining);
        $isFutureJoining = $joiningDate->isFuture();
        $isFutureJoining = $isFutureJoining ?? false;

        $showlogin = $isToDay || $isTodayHoliday || $isFutureJoining;

    @endphp

    @if (!$showlogin)
        {{-- Today's Attendance Card --}}
        <div class="card" id="policy_login" style="margin-bottom:20px;">
            <div class="card-hdr">
                <span class="card-hdr-title">⏰ Today's Attendance</span>
                <span class="badge badge-blue">{{ $todayStats['status'] }}
                    @if ($spEmployees && in_array($employee->id, $spEmployees))
                        <label class="switch">
                            <input type="checkbox" class="status-toggle" data-id="{{ $employee->id }}"
                                {{ $employee->sp ? 'checked' : '' }}>
                            <span class="slider"></span>
                        </label>
                    @endif
                </span>


            </div>
            <div class="card-body">
                @if (session('success'))
                    <div
                        style="background:var(--greenl);border:1px solid #b0e6cc;color:var(--green);padding:12px;border-radius:8px;margin-bottom:15px;">
                        ✅ {{ session('success') }}
                    </div>
                @endif

                {{-- Action Buttons --}}
                <div class="action-btns" style="display:flex;gap:10px;margin-bottom:20px;flex-wrap:wrap;">
                    @if (!$todayStats['is_checked_in'])
                        {{-- Clock-In triggers selfie modal first --}}
                        <button type="button" class="btn btn-primary" style="background:var(--green);"
                            onclick="openSelfieModal()">
                            📷 Clock In
                        </button>

                        {{-- Hidden form submitted by JS after selfie captured --}}

                        <form method="POST" action="{{ route('staff.clock-in') }}" id="clockInForm"
                            onsubmit="return false;">
                            @csrf
                            <input type="hidden" name="location" id="clockInLocation">
                            <input type="hidden" name="selfie_data" id="selfieDataInput">
                        </form>

                        {{-- ── SELFIE MODAL ─────────────────────────────────── --}}
                        <div id="selfieModal"
                            style="
            display:none;position:fixed;inset:0;z-index:9999;
            background:rgba(0,0,0,0.75);backdrop-filter:blur(4px);
            justify-content:center;align-items:center;">
                            <div
                                style="
              background:#fff;border-radius:16px;padding:24px;
              width:min(420px,95vw);box-shadow:0 20px 60px rgba(0,0,0,.4);
              display:flex;flex-direction:column;align-items:center;gap:14px;">

                                <h2 style="margin:0;font-size:18px;font-weight:700;color:#1a1a2e;">📷 Selfie for Clock In
                                </h2>
                                <p style="margin:0;font-size:13px;color:#888;text-align:center;">Please take a quick selfie
                                    to verify your attendance.</p>

                                {{-- Live camera --}}
                                {{-- <video id="selfieVideo"
              style="width:100%;border-radius:12px;background:#000;max-height:260px;object-fit:cover;"
              autoplay playsinline muted></video> --}}

                                <video id="selfieVideo" autoplay playsinline muted webkit-playsinline
                                    style="width:100%;border-radius:12px;background:#000;max-height:260px;object-fit:cover;">
                                </video>

                                {{-- Captured preview (hidden until snap) --}}
                                <canvas id="selfieCanvas" style="display:none;"></canvas>
                                <img id="selfiePreview"
                                    style="display:none;width:100%;border-radius:12px;border:3px solid var(--green);max-height:260px;object-fit:cover;">

                                <div style="display:flex;gap:10px;flex-wrap:wrap;justify-content:center;">
                                    <button type="button" id="snapBtn" onclick="snapSelfie()"
                                        style="padding:10px 22px;background:var(--green);color:#fff;border:none;border-radius:8px;font-size:14px;cursor:pointer;font-weight:600;">
                                        📸 Take Selfie
                                    </button>
                                    <button type="button" id="retakeBtn" onclick="retakeSelfie()"
                                        style="display:none;padding:10px 22px;background:#f5f5f5;color:#333;border:1px solid #ddd;border-radius:8px;font-size:14px;cursor:pointer;font-weight:600;">
                                        🔄 Retake
                                    </button>
                                    <button type="button" id="confirmClockInBtn" onclick="confirmClockIn()"
                                        style="display:none;padding:10px 22px;background:#0d6efd;color:#fff;border:none;border-radius:8px;font-size:14px;cursor:pointer;font-weight:600;">
                                        ⏱️ Confirm Clock In
                                    </button>
                                </div>

                                <!-- <button type="button"
                          onclick="skipSelfieClockIn()"
                          style="background:none;border:none;color:#aaa;font-size:12px;cursor:pointer;text-decoration:underline;">
                          Skip selfie & clock in anyway
                        </button> -->
                            </div>
                        </div>
                    @elseif(!$todayStats['is_checked_out'])
                        @if (!$todayStats['is_on_break'])
                            <form method="POST" action="{{ route('staff.start-break') }}" style="display:inline;">
                                @csrf
                                <button type="submit" class="btn btn-outline">☕ Start Break</button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('staff.end-break') }}" style="display:inline;">
                                @csrf
                                <button type="submit" class="btn btn-yellow">☕ End Break</button>
                            </form>
                        @endif

                        {{-- <form method="POST" action="{{ route('staff.clock-out') }}" id="clockOutForm">
          @csrf
          <input type="hidden" name="location" id="clockOutLocation">
          <button type="submit" class="btn btn-outline" style="background:var(--red);color:white;">🚪 Clock Out</button>
        </form> --}}

                        <form method="POST" action="{{ route('staff.clock-out') }}" id="clockOutForm">
                            @csrf
                            <input type="hidden" name="location" id="clockOutLocation">

                            <button type="button" id="clockOutBtn" class="btn btn-outline"
                                style="background:var(--red);color:white;">
                                🚪 Clock Out
                            </button>
                        </form>
                    @else
                        <span class="badge badge-green">✅ Attendance completed for today</span>
                    @endif
                </div>

                {{-- Stats Grid --}}
                <div class="stats-grid"
                    style="display:grid;grid-template-columns:repeat(auto-fit, minmax(200px, 1fr));gap:15px;">
                    <div style="background:var(--g1);padding:15px;border-radius:8px;">
                        <div style="font-size:11px;color:var(--muted);text-transform:uppercase;">Login Time</div>
                        <div style="font-size:24px;font-weight:700;margin-top:5px;">{{ $todayStats['login_time'] }}</div>
                    </div>

                    <div style="background:var(--g1);padding:15px;border-radius:8px;">
                        <div style="font-size:11px;color:var(--muted);text-transform:uppercase;">Logout Time</div>
                        <div style="font-size:24px;font-weight:700;margin-top:5px;">{{ $todayStats['logout_time'] }}</div>
                    </div>

                    @php
                        $activeBreak = $todayAttendance?->breaks->first(function ($break) {
                            return $break->break_end === null;
                        });
                        $completedBreakSeconds = 0;
                        if ($todayAttendance?->breaks) {
                            foreach ($todayAttendance->breaks as $break) {
                                if ($break->break_start && $break->break_end) {
                                    $completedBreakSeconds += $break->break_start->diffInSeconds($break->break_end);
                                }
                            }
                        }
                    @endphp

                    <div style="background:var(--g1);padding:15px;border-radius:8px;">
                        <div style="font-size:11px;color:var(--muted);text-transform:uppercase;">Today's Working Hours
                        </div>
                        <div id="today-working-hours"
                            data-login-time="{{ $todayAttendance?->day_in?->format('Y-m-d H:i:s') ?? '' }}"
                            data-active="{{ $todayStats['is_checked_in'] && !$todayStats['is_checked_out'] ? '1' : '0' }}"
                            data-break-active="{{ $todayStats['is_on_break'] ? '1' : '0' }}"
                            data-break-completed-seconds="{{ $completedBreakSeconds }}"
                            style="font-size:24px;font-weight:700;margin-top:5px;color:var(--blue);">
                            {{ $todayStats['total_hours'] }}h
                        </div>
                    </div>

                    <div id="today-break-card"
                        style="background:{{ $completedBreakSeconds > 2700 ? 'var(--red)' : 'var(--g1)' }};padding:15px;border-radius:8px;">
                        <div id="today-break-label"
                            style="font-size:11px;color:{{ $completedBreakSeconds > 2700 ? '#fff' : 'var(--muted)' }};text-transform:uppercase;">
                            Today's Break Time</div>
                        <div id="today-break-time" data-break-active="{{ $todayStats['is_on_break'] ? '1' : '0' }}"
                            data-break-start-time="{{ $activeBreak?->break_start?->format('Y-m-d H:i:s') ?? '' }}"
                            data-break-completed-seconds="{{ $completedBreakSeconds }}"
                            style="font-size:24px;font-weight:700;margin-top:5px;color:{{ $completedBreakSeconds > 2700 ? '#fff' : 'var(--yellow)' }};">
                            {{ $todayStats['formatted_break_time'] }}
                        </div>
                    </div>

                </div>

                <div style="text-align: center;margin-top: 10px;font-weight: bold;">

                    @if ($startTime && $endTime)
                        {{ \Carbon\Carbon::parse($startTime)->format('h:i A') }}
                        -
                        {{ \Carbon\Carbon::parse($endTime)->format('h:i A') }}
                    @else
                        <span class="text-muted">Shift Not Assigned</span>
                    @endif
                </div>

                {{-- All Break Sessions Today --}}
                @if ($todayAttendance && $todayAttendance->breaks->count() > 0)
                    <div style="margin-top:20px;">
                        <h3 style="font-size:14px;font-weight:700;margin-bottom:10px;">☕ Break Sessions Today
                            ({{ $todayAttendance->breaks->count() }})</h3>
                        <div style="display:grid;gap:8px;">
                            @foreach ($todayAttendance->breaks as $break)
                                <div class="break-row"
                                    style="background:var(--g1);padding:12px;border-radius:6px;display:flex;justify-content:space-between;align-items:center;">
                                    <div class="break-info" style="display:flex;gap:15px;align-items:center;">
                                        <span style="font-weight:600;">Break {{ $loop->iteration }}</span>
                                        <span>{{ $break->break_start?->format('h:i:s A') ?? '—' }}</span>
                                        <span>→</span>
                                        <span>{{ $break->break_end?->format('h:i:s A') ?? '—' }}</span>
                                    </div>
                                    <div style="font-weight:700;color:var(--yellow);">
                                        @if ($break->break_end)
                                            {{ $break->formatted_duration }}
                                        @else
                                            <span class="badge badge-orange">On Break</span>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    @endif




    @php
        $visitShow = false;

        $emp_department_id = $employee->department_id ?? 0;

        if ($department) {
            if ($department->id == $emp_department_id) {
                $visitShow = true;
            }
        }
    @endphp
    {{-- Today Visit Card --}}
    {{-- @if ($visitShow) --}}
    @if ($canViewVisits ?? false)
        <div class="card" style="margin-bottom:20px;">
            <div class="card-hdr">
                <span class="card-hdr-title">🏢 Today Visit</span>
            </div>
            <div class="card-body">
                <div class="tody-visit-box">
                    <div class="add-btn">
                        <button type="button" class="btn btn-primary" onclick="openVisitModal()">
                            ➕ Add Today Visit
                        </button>
                    </div>

                    <form method="GET" class="dashboard-filter-box" action="{{ route('staff.dashboard') }}">
                        <div class="filter-date">
                            <div class="filter-input">
                                <label
                                    style="font-size:12px; color:var(--muted); font-weight:600; display:block; margin-bottom:4px;">From
                                    Date</label>
                                <input type="date" name="visit_from_date" class="form-control"
                                    style="padding:8px; border:1px solid #ddd; border-radius:6px;"
                                    value="{{ $visitFromDate }}">
                            </div>
                            <div class="filter-input">
                                <label
                                    style="font-size:12px; color:var(--muted); font-weight:600; display:block; margin-bottom:4px;">To
                                    Date</label>
                                <input type="date" name="visit_to_date" class="form-control"
                                    style="padding:8px; border:1px solid #ddd; border-radius:6px;"
                                    value="{{ $visitToDate }}">
                            </div>
                        </div>
                        <div class="dashboard-filter-btn-box">
                            <button type="submit" class="btn btn-outline"
                                style="padding:8px 16px; white-space: nowrap; background:#f0f0f0;">🔍 Filter</button>
                            <a href="{{ route('staff.dashboard') }}" class="btn btn-outline"
                                style="padding:8px 16px; white-space: nowrap; text-decoration:none;">🔄 Reset</a>
                        </div>
                    </form>
                </div>

                @if ($todayVisits->count() > 0)
                    <div class="tbl-wrap table-responsive" style="margin-top: 15px;">
                        <table>
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Shop / Client Name</th>
                                    <th>Mobile Number</th>
                                    <th>Short Note</th>
                                    <th>Photo</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($todayVisits as $visit)
                                    <tr>
                                        <td data-label="Date">{{ $visit->created_at->format('d M Y, h:i A') }}</td>
                                        <td data-label="Shop / Client Name">{{ $visit->shopname }}</td>
                                        <td data-label="Mobile Number">{{ $visit->mobile_number }}</td>
                                        <td data-label="Short Note">{{ $visit->short_note ?? '—' }}</td>
                                        <td data-label="Photo">
                                            @if ($visit->photo_path)
                                                @php
                                                    try {
                                                        $visitPhotoUrl = config('filesystems.disks.s3.bucket')
                                                            ? Storage::disk('s3')->url($visit->photo_path)
                                                            : Storage::url($visit->photo_path);
                                                    } catch (\Exception $e) {
                                                        $visitPhotoUrl = null;
                                                    }
                                                @endphp
                                                @if ($visitPhotoUrl)
                                                    <img src="{{ $visitPhotoUrl }}"
                                                        onclick="openVisitPhotoZoom('{{ $visitPhotoUrl }}')"
                                                        title="Click to zoom"
                                                        style="width:42px;height:42px;border-radius:8px;object-fit:cover;cursor:zoom-in;border:2px solid var(--green);box-shadow:0 2px 6px rgba(0,0,0,.15);transition:transform .2s;"
                                                        onmouseover="this.style.transform='scale(1.15)'"
                                                        onmouseout="this.style.transform='scale(1)'">
                                                @else
                                                    —
                                                @endif
                                            @else
                                                —
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div
                        style="padding:15px;background:var(--g1);border-radius:8px;text-align:center;color:var(--muted);font-size:13px;margin-top:15px;">
                        No visits recorded for this month.
                    </div>
                @endif

                <form method="POST" action="{{ route('staff.today-visit') }}" id="todayVisitForm"
                    style="display:none;">
                    @csrf
                    <input type="hidden" name="shopname" id="visitShopname">
                    <input type="hidden" name="mobile_number" id="visitMobileNumber">
                    <input type="hidden" name="short_note" id="visitShortNote">
                    <input type="hidden" name="selfie_data" id="visitSelfieData">
                    <input type="hidden" name="location" id="visitLocation">
                    <input type="hidden" name="latitude" id="visitLatitude">
                    <input type="hidden" name="longitude" id="visitLongitude">
                </form>

                {{-- Visit Modal --}}
                <div id="visitModal" class="add-visit-detail-box">
                    <div class="add-visit-detail-wrapper">
                        <div id="visitFormStep">
                            <h2 style="margin:0 0 15px 0;font-size:18px;font-weight:700;color:#1a1a2e;text-align:start;">🏢
                                Add Visit Details</h2>
                            <div style="margin-bottom:10px;">
                                <label
                                    style="font-size:12px;display:block;margin-bottom:6px;color:var(--muted);font-weight:600;">Shop/Client
                                    Name <span style="color:red;">*</span></label>
                                <div id="visitClientComboboxWrapper" style="position:relative;width:100%;">
                                    <div style="position:relative;display:flex;align-items:center;">
                                        <input type="text" id="visitShopnameInput" class="form-control"
                                            style="width:100%;padding:10px 48px 10px 12px;border:1px solid #ddd;border-radius:8px;font-size:13px;background:#fff;"
                                            placeholder="🔍 Search or Select Client (Name, City or Mobile)..."
                                            autocomplete="off"
                                            onfocus="openVisitClientDropdown()"
                                            onclick="openVisitClientDropdown()"
                                            oninput="handleVisitClientSearch(this.value)">
                                        
                                        <button type="button" id="visitClientClearBtn" onclick="clearVisitClientSelection(event)"
                                            style="display:none;position:absolute;right:26px;top:50%;transform:translateY(-50%);border:none;background:none;color:#999;font-size:15px;cursor:pointer;padding:2px 4px;line-height:1;"
                                            title="Clear">✕</button>

                                        <span id="visitDropdownArrow" onclick="toggleVisitClientDropdown(event)"
                                            style="position:absolute;right:8px;top:50%;transform:translateY(-50%);cursor:pointer;color:#777;font-size:11px;padding:4px 6px;user-select:none;transition:transform 0.2s ease;">▼</span>
                                    </div>

                                    <!-- Dropdown options list popover -->
                                    <div id="visitClientDropdownList"
                                        style="display:none;position:absolute;top:calc(100% + 4px);left:0;right:0;max-height:220px;overflow-y:auto;background:#fff;border:1px solid #ddd;border-radius:8px;box-shadow:0 8px 24px rgba(0,0,0,0.18);z-index:99999;padding:4px 0;">
                                    </div>
                                </div>
                            </div>
                            <div style="margin-bottom:10px;">
                                <label
                                    style="font-size:12px;display:block;margin-bottom:6px;color:var(--muted);font-weight:600;">Mobile
                                    Number <span style="color:red;">*</span></label>
                                <input type="text" id="visitMobileNumberInput" class="form-control"
                                    style="width:100%;padding:10px;border:1px solid #ddd;border-radius:8px;"
                                    maxlength="10" pattern="[0-9]{10}"
                                    oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);" required
                                    placeholder="10 digit mobile number">
                            </div>
                            <div style="margin-bottom:15px;">
                                <label
                                    style="font-size:12px;display:block;margin-bottom:6px;color:var(--muted);font-weight:600;">Short
                                    Note</label>
                                <textarea id="visitShortNoteInput" class="form-control"
                                    style="width:100%;padding:10px;border:1px solid #ddd;border-radius:8px;" rows="2"
                                    placeholder="Optional notes about the visit"></textarea>
                            </div>
                            <div style="display:flex;gap:10px;justify-content:end;">
                                <button type="button" onclick="closeVisitModal()" class="btn btn-outline"
                                    style="padding:10px 22px;">Cancel</button>
                                <button type="button" onclick="goToVisitCamera()" class="btn btn-primary"
                                    style="padding:10px 22px;">Next ➡</button>
                            </div>
                        </div>

                        <div id="visitCameraStep" style="display:none;flex-direction:column;align-items:center;gap:14px;">
                            <h2 style="margin:0;font-size:18px;font-weight:700;color:#1a1a2e;">📷 Capture Visit Photo</h2>
                            <p style="margin:0;font-size:13px;color:#888;text-align:center;">Take a photo at the location
                                to verify your visit.</p>

                            <video id="visitVideo" autoplay playsinline muted webkit-playsinline
                                style="width:100%;border-radius:12px;background:#000;max-height:260px;object-fit:cover;"></video>
                            <canvas id="visitCanvas" style="display:none;"></canvas>
                            <img id="visitPreview"
                                style="display:none;width:100%;border-radius:12px;border:3px solid var(--blue);max-height:260px;object-fit:cover;">

                            <div style="display:flex;gap:10px;flex-wrap:wrap;justify-content:center;">
                                <button type="button" id="switchVisitCameraBtn" onclick="switchVisitCamera()"
                                    style="padding:10px 22px;background:#f5f5f5;color:#333;border:1px solid #ddd;border-radius:8px;font-size:14px;cursor:pointer;font-weight:600;">🔄
                                    Switch Camera</button>
                                <button type="button" id="snapVisitBtn" onclick="snapVisitSelfie()"
                                    style="padding:10px 22px;background:var(--blue);color:#fff;border:none;border-radius:8px;font-size:14px;cursor:pointer;font-weight:600;">📸
                                    Take Photo</button>
                                <button type="button" id="retakeVisitBtn" onclick="retakeVisitSelfie()"
                                    style="display:none;padding:10px 22px;background:#f5f5f5;color:#333;border:1px solid #ddd;border-radius:8px;font-size:14px;cursor:pointer;font-weight:600;">🔄
                                    Retake</button>
                                <button type="button" id="confirmVisitBtn" onclick="confirmVisit()"
                                    style="display:none;padding:10px 22px;background:var(--green);color:#fff;border:none;border-radius:8px;font-size:14px;cursor:pointer;font-weight:600;">🚀
                                    Submit Visit</button>
                            </div>
                            <button type="button" onclick="backToVisitForm()"
                                style="background:none;border:none;color:#888;text-decoration:underline;cursor:pointer;margin-top:10px;">⬅
                                Back to details</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
    {{-- Leave & Salary Stats --}}
    <div class="girdformobilegap">
        {{-- Leave Information --}}
        <div class="card">
            <div class="card-hdr">
                <span class="card-hdr-title">🏖️ Leave Information</span>
            </div>
            <div class="card-body ">
                <div class="girdformobile" style="display:grid;gap:12px;">
                    {{-- <div class="info-row" style="display:flex;justify-content:space-between;padding:10px;background:var(--g1);border-radius:6px;">
          <span>This Month's Total Leaves</span>
          <strong>{{ $totalMonthLeaves }}</strong>
        </div>
        <div class="info-row" style="display:flex;justify-content:space-between;padding:10px;background:var(--greenl);border-radius:6px;">
          <span>Approved Leaves (This Month)</span>
          <strong style="color:var(--green);">{{ $approvedLeaves }}</strong>
        </div>
        <div class="info-row" style="display:flex;justify-content:space-between;padding:10px;background:var(--yl);border-radius:6px;">
          <span>Pending Leaves (This Month)</span>
          <strong style="color:var(--yd);">{{ $pendingLeaves }}</strong>
        </div>
        <div class="info-row" style="display:flex;justify-content:space-between;padding:10px;background:var(--bluel);border-radius:6px;">
          <span>Paid Leaves Accrued (Year)</span>
          <strong style="color:var(--blue);">{{ $totalPaidLeavesAccrued }}</strong>
        </div>
        <div class="info-row" style="display:flex;justify-content:space-between;padding:10px;background:var(--g1);border-radius:6px;">
          <span>Paid Leaves Used (This Year)</span>
          <strong>{{ $allApprovedLeaves }}</strong>
        </div>
        <div class="info-row" style="display:flex;justify-content:space-between;padding:10px;background:var(--g1);border-radius:6px;">
          <span>Compensate Leaves Used (This Year)</span>
          <strong>{{ $compensateLeaveDays }}</strong>
        </div>
        <div class="info-row" style="display:flex;justify-content:space-between;padding:10px;background:var(--redl);border-radius:6px;">
          <span>Paid Leaves Remaining</span>
          <strong style="color:var(--red);">{{ $remainingPaidLeaves }}</strong>
        </div>
        <div class="info-row" style="display:flex;justify-content:space-between;padding:10px;background:var(--g1);border-radius:6px;">
          <span>This Month's Paid Leave Quota</span>
         
          <strong>{{ getTenantPaidLeave() }}</strong>
        </div>
        <div class="info-row" style="display:flex;justify-content:space-between;padding:10px;background:var(--g1);border-radius:6px;">
          <span>Paid Leaves Remaining (This Month)</span>
          <strong style="color:var(--blue);">{{ number_format($monthPaidLeavesRemaining, 1) }}</strong>
        </div> --}}


                    <div class="info-row"
                        style="display:flex;justify-content:space-between;padding:10px;background:var(--bluel);border-radius:6px;">
                        <span>Total Paid Leaves</span>
                        <strong style="color:var(--blue);">{{ $totalPaidLeaves }}</strong>
                    </div>

                    <div class="info-row"
                        style="display:flex;justify-content:space-between;padding:10px;background:var(--greenl);border-radius:6px;">
                        <span>Paid Leaves Used</span>
                        <strong style="color:var(--green);">{{ $paidLeavesUsed }}</strong>
                    </div>

                    <div class="info-row"
                        style="display:flex;justify-content:space-between;padding:10px;background:var(--redl);border-radius:6px;">
                        <span>Paid Leaves Remaining</span>
                        <strong style="color:var(--red);">{{ $paidLeavesRemaining }}</strong>
                    </div>

                </div>
            </div>
        </div>

        {{-- Salary Information --}}
        <div class="card">
            <div class="card-hdr">
                <span class="card-hdr-title">💰 Salary Information
                    ({{ \Carbon\Carbon::create()->month($currentMonth)->format('F') }} {{ $currentYear }})</span>
            </div>
            <div class="card-body">
                <div class="girdformobile" style="display:grid;gap:12px;">
                    <div class="info-row"
                        style="display:flex;justify-content:space-between;padding:10px;background:var(--g1);border-radius:6px;">
                        <span>Monthly Gross Salary</span>
                        <strong>₹{{ number_format($salaryInfo['gross_monthly'], 2) }}</strong>
                    </div>
                    <div class="info-row"
                        style="display:flex;justify-content:space-between;padding:10px;background:var(--g1);border-radius:6px;">
                        <span>Daily Salary</span>
                        <strong>₹{{ number_format($salaryInfo['daily_salary'], 2) }}</strong>
                    </div>
                    <div class="info-row"
                        style="display:flex;justify-content:space-between;padding:10px;background:var(--greenl);border-radius:6px;">
                        <span>Full Days Worked</span>
                        <strong style="color:var(--green);">{{ $salaryInfo['full_days'] }} days</strong>
                    </div>
                    <div class="info-row"
                        style="display:flex;justify-content:space-between;padding:10px;background:var(--yl);border-radius:6px;">
                        <span>Half Days Worked</span>
                        <strong style="font-size:12px;color:var(--muted);">{{ $salaryInfo['half_days'] }} days</strong>
                    </div>
                    <div class="info-row"
                        style="display:flex;justify-content:space-between;padding:10px;background:var(--bluel);border-radius:6px;">
                        <span>Approved Leave Days</span>
                        <strong style="color:var(--blue);">{{ $salaryInfo['leave_days'] }} days</strong>
                    </div>
                    <div class="info-row"
                        style="display:flex;justify-content:space-between;padding:10px;background:var(--bluel);border-radius:6px;">
                        <span>Compensate Days</span>
                        <strong style="color:var(--blue);">{{ $attendanceStats['compensate'] }} days</strong>
                    </div>
                    <div class="info-row"
                        style="display:flex;justify-content:space-between;padding:10px;background:var(--yl);border-radius:6px;">
                        <span>Week Off</span>
                        <strong style="color:var(--yd);">{{ $salaryInfo['week_off'] }} /
                            {{ $salaryInfo['total_week_off'] }} days</strong>
                    </div>
                    <div class="info-row"
                        style="display:flex;justify-content:space-between;padding:10px;background:var(--yl);border-radius:6px;">
                        <span>Holiday</span>
                        <strong style="color:var(--yd);">{{ $salaryInfo['holiday'] }} /
                            {{ $salaryInfo['total_holiday'] }} days</strong>
                    </div>
                    <div class="info-row"
                        style="display:flex;justify-content:space-between;padding:10px;background:var(--g1);border-radius:6px;">
                        <span>Total Earned Days</span>
                        <strong>{{ $salaryInfo['total_earned_days'] }} /
                            {{ $salaryInfo['total_working_days'] }}</strong>
                    </div>
                    <div class="info-row"
                        style="display:flex;justify-content:space-between;padding:10px;background:var(--greenl);border-radius:6px;">
                        <span>Salary Earned So Far</span>
                        <strong
                            style="color:var(--green);font-size:18px;">₹{{ number_format($salaryInfo['earned_so_far'], 2) }}</strong>
                    </div>
                    <div class="info-row"
                        style="display:flex;justify-content:space-between;padding:10px;background:var(--g1);border-radius:6px;">
                        <span>Payroll Status</span>
                        <span
                            class="badge {{ $salaryInfo['payroll_status'] == 'processed' ? 'badge-green' : 'badge-yellow' }}">
                            {{ ucfirst($salaryInfo['payroll_status']) }}
                        </span>
                    </div>
                    @if ($salaryInfo['net_salary'] > 0)
                        {{-- <div class="info-row"
                            style="display:flex;justify-content:space-between;padding:10px;background:var(--bluel);border-radius:6px;">
                            <span>Net Salary</span>
                            <strong style="color:var(--blue);">{{ $salaryInfo['net_salary'] }}</strong>
                        </div> --}}
                        
                        <div class="info-row"
                            style="display:flex;justify-content:space-between;align-items:center;padding:10px;background:var(--bluel);border-radius:6px;">

                            <span>Net Salary</span>

                            <div style="text-align:right;">
                                @if (($salaryInfo['is_final'] ?? '0') == '1')
                                    <div style="color:#dc3545;text-decoration:line-through;">
                                        {{ $salaryInfo['net_salary'] }}
                                    </div>

                                    <div style="display:flex;align-items:center;justify-content:flex-end;gap:6px;margin-top:3px;">
                                        <small style="color:#198754;font-weight:600;">Final Settlement:</small>
                                        <strong style="color:#198754;">
                                            ₹{{ number_format($salaryInfo['final_payment'] ?? 0, 2) }}
                                        </strong>
                                    </div>
                                @else
                                    <strong style="color:var(--blue);">
                                        {{ $salaryInfo['net_salary'] }}
                                    </strong>
                                @endif
                            </div>

                        </div>

                    @endif
                </div>
                <div
                    style="background:var(--yl);border:1px solid var(--yd);border-radius:6px;padding:10px;font-size:12px;color:var(--muted); margin-top:15px;">
                    ℹ️ Salary is calculated only after you <strong>clock out</strong>. Half days count as 0.5 day's salary.
                </div>

            </div>
        </div>
    </div>

    {{-- Performance & KRA --}}
    @if ($kraRecords->count() > 0)
        <div class="card" style="margin-bottom:20px;">
            <div class="card-hdr">
                <span class="card-hdr-title">🎯 Performance & KRA</span>
                <span class="badge badge-blue">{{ $kraStats['completed'] }}/{{ $kraStats['total'] }} Completed</span>
            </div>
            <div class="card-body">
                <div class="kra-stats"
                    style="display:grid;grid-template-columns:repeat(auto-fit, minmax(200px, 1fr));gap:15px;margin-bottom:20px;">
                    <div style="background:var(--g1);padding:15px;border-radius:8px;text-align:center;">
                        <div style="font-size:32px;font-weight:700;color:var(--blue);">{{ $kraStats['total'] }}</div>
                        <div style="font-size:12px;color:var(--muted);">Total KRAs</div>
                    </div>
                    <div style="background:var(--greenl);padding:15px;border-radius:8px;text-align:center;">
                        <div style="font-size:32px;font-weight:700;color:var(--green);">{{ $kraStats['completed'] }}
                        </div>
                        <div style="font-size:12px;color:var(--muted);">Completed</div>
                    </div>
                    <div style="background:var(--yl);padding:15px;border-radius:8px;text-align:center;">
                        <div style="font-size:32px;font-weight:700;color:var(--yd);">{{ $kraStats['in_progress'] }}</div>
                        <div style="font-size:12px;color:var(--muted);">In Progress</div>
                    </div>
                    <div style="background:var(--redl);padding:15px;border-radius:8px;text-align:center;">
                        <div style="font-size:32px;font-weight:700;color:var(--red);">{{ $kraStats['pending'] }}</div>
                        <div style="font-size:12px;color:var(--muted);">Pending</div>
                    </div>
                </div>

                <div class="tbl-wrap kra-table-wrapper">
                    <table class="kra-table-wrapper">
                        <thead>
                            <tr>
                                <th>KRA / Goal</th>
                                <th>Target</th>
                                <th>Status</th>
                                <th>Progress</th>
                                <th>Assigned Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($kraRecords as $kra)
                                <tr>
                                    <td data-label="KRA / Goal">{{ $kra->kra_name ?? ($kra->title ?? 'N/A') }}</td>
                                    <td data-label="Target">{{ $kra->target ?? 'N/A' }}</td>
                                    <td data-label="Status">
                                        @if ($kra->status === 'completed')
                                            <span class="badge badge-green">Completed</span>
                                        @elseif($kra->status === 'in_progress')
                                            <span class="badge badge-orange">In Progress</span>
                                        @else
                                            <span class="badge badge-red">Pending</span>
                                        @endif
                                    </td>
                                    <td data-label="Progress">
                                        <div style="background:var(--g1);border-radius:4px;height:8px;overflow:hidden;">
                                            <div
                                                style="background:{{ $kra->status === 'completed' ? 'var(--green)' : ($kra->status === 'in_progress' ? 'var(--yellow)' : 'var(--red)') }};height:100%;width:{{ $kra->progress ?? 0 }}%;">
                                            </div>
                                        </div>
                                        <small>{{ $kra->progress ?? 0 }}%</small>
                                    </td>
                                    <td data-label="Assigned Date">{{ $kra->created_at->format('d M Y') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif

    {{-- Attendance History Filter --}}
    <div class="card" style="margin-bottom:20px;">
        <div class="card-body">
            <form method="GET" class="dashboard-filter-box" action="{{ route('staff.dashboard') }}">
                <div class="filter-date">
                    <div class="filter-input">
                        <label
                            style="display:block;font-size:12px;color:var(--muted);margin-bottom:5px;font-weight:600;">Select
                            Month</label>
                        <select name="month" class="form-control"
                            style="width:100%;height:38px;padding:10px;border:1px solid #ddd;border-radius:8px;">
                            @php
                                $maxMonth = $currentYear == now()->year ? now()->month : 12;
                            @endphp
                            @foreach (range(1, $maxMonth) as $m)
                                <option value="{{ $m }}" {{ $currentMonth == $m ? 'selected' : '' }}>
                                    {{ \Carbon\Carbon::create()->month($m)->format('F') }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="filter-input">
                        <label
                            style="display:block;font-size:12px;color:var(--muted);margin-bottom:5px;font-weight:600;">Select
                            Year</label>
                        <select name="year" class="form-control"
                            style="width:100%;height:38px; padding:10px;border:1px solid #ddd;border-radius:8px;">
                            @foreach (range(now()->year - 2, now()->year) as $y)
                                <option value="{{ $y }}" {{ $currentYear == $y ? 'selected' : '' }}>
                                    {{ $y }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="dashboard-filter-btn-box">
                    <button type="submit" class="btn btn-primary"
                        style="padding:10px 25px; white-space:nowrap;height:38px;">🔍 Filter</button>
                    <a href="{{ route('staff.dashboard') }}" class="btn btn-outline"
                        style="padding:10px 25px;height:38px; white-space:nowrap;">🔄 Reset</a>
                </div>
            </form>
        </div>
    </div>

    {{-- Attendance History (Current Month) --}}
    <div class="card card-02">
        <div class="card-hdr">
            <span class="card-hdr-title" style="text-align: center;">📊 Attendance Records -
                {{ \Carbon\Carbon::create()->month($currentMonth)->format('F') }} {{ $currentYear }}</span>
            <span class="badge badge-blue">{{ $monthAttendance->count() }} records</span>
        </div>
        <div class="card-body">
            {{-- <div class="stats-grid" style="display:grid;grid-template-columns:repeat(auto-fit, minmax(150px, 1fr));gap:15px;margin-bottom:20px;">
      <div style="background:var(--greenl);padding:15px;border-radius:8px;text-align:center;">
        <div style="font-size:24px;font-weight:700;color:var(--green);">{{ $attendanceStats['present'] }}</div>
        <div style="font-size:12px;color:var(--muted);">Present</div>
      </div>
      <div style="background:var(--redl);padding:15px;border-radius:8px;text-align:center;">
        <div style="font-size:24px;font-weight:700;color:var(--red);">{{ $attendanceStats['absent'] }}</div>
        <div style="font-size:12px;color:var(--muted);">Absent</div>
      </div>
      <div style="background:var(--yl);padding:15px;border-radius:8px;text-align:center;">
        <div style="font-size:24px;font-weight:700;color:var(--yd);">{{ $attendanceStats['leave'] }}</div>
        <div style="font-size:12px;color:var(--muted);">On Leave</div>
      </div>
      <div style="background:var(--g1);padding:15px;border-radius:8px;text-align:center;">
        <div style="font-size:24px;font-weight:700;color:var(--blue);">{{ $attendanceStats['half_day'] }}</div>
        <div style="font-size:12px;color:var(--muted);">Half Day</div>
      </div>
      <div style="background:var(--bluel);padding:15px;border-radius:8px;text-align:center;">
        <div style="font-size:24px;font-weight:700;color:var(--blue);">{{ $attendanceStats['total_hours_worked'] }}h</div>
        <div style="font-size:12px;color:var(--muted);">Total Hours</div>
      </div>

       <div style="background:var(--redl);padding:15px;border-radius:8px;text-align:center;">
        <div style="font-size:24px;font-weight:700;color:var(--yd);">{{ $attendanceStats['compensate'] }}</div>
        <div style="font-size:12px;color:var(--muted);">Compensate</div>
      </div>

       <div style="background:var(--yl);padding:15px;border-radius:8px;text-align:center;">
        <div style="font-size:24px;font-weight:700;color:var(--yd);">{{ $attendanceStats['holiday'] }} - {{ $attendanceStats['week_off'] }}</div>
        <div style="font-size:12px;color:var(--muted);">Holiday - Week Off</div>
      </div>

    </div>  --}}
            <!-- <div class="card-body">
                <form method="GET" action="{{ route('staff.dashboard') }}" style="display:flex;gap:15px;align-items:flex-end;flex-wrap:wrap;">
                  <div style="flex:1;min-width:150px;">
                    <label style="display:block;font-size:12px;color:var(--muted);margin-bottom:5px;font-weight:600;">Select Month</label>
                    <select name="month" class="form-control" style="width:100%;padding:10px;border:1px solid #ddd;border-radius:8px;">
                      @php
                          $maxMonth = $currentYear == now()->year ? now()->month : 12;
                      @endphp
                      @foreach (range(1, $maxMonth) as $m)
    <option value="{{ $m }}" {{ $currentMonth == $m ? 'selected' : '' }}>
                          {{ \Carbon\Carbon::create()->month($m)->format('F') }}
                        </option>
    @endforeach
                    </select>
                  </div>
                  <div style="flex:1;min-width:150px;">
                    <label style="display:block;font-size:12px;color:var(--muted);margin-bottom:5px;font-weight:600;">Select Year</label>
                    <select name="year" class="form-control" style="width:100%;padding:10px;border:1px solid #ddd;border-radius:8px;">
                      @foreach (range(now()->year - 2, now()->year) as $y)
    <option value="{{ $y }}" {{ $currentYear == $y ? 'selected' : '' }}>
                          {{ $y }}
                        </option>
    @endforeach
                    </select>
                  </div>
                  <button type="submit" class="btn btn-primary" style="padding:10px 25px;">🔍 Filter</button>
                  <a href="{{ route('staff.dashboard') }}" class="btn btn-outline" style="padding:10px 25px;">🔄 Reset</a>
                </form>
              </div> -->


            {{-- *********calander  code start ************** --}}
            <div class="card mb-4">
                <style>
                    .calendar-show {
                        display: none !important;
                    }
                </style>

                <div class="card-body p-3">
                    <div class="text-center mb-3">
                        <h5 class="fw-bold m-0"
                            style="color: #0d6efd; margin-bottom:10px; display:flex; justify-content:space-between;">
                            {{ \Carbon\Carbon::create()->month($currentMonth)->format('F') }} {{ $currentYear }}
                            <span>Total Hours:- {{ $attendanceStats['total_hours_worked'] }}h
                        </h5>
                    </div></span>


                </div>

                @include('admin.attendance.calendar')
            </div>
        </div>
        {{-- *********calander  code end ************** --}}




        {{-- ===== Toggle Header ===== --}}
        <div class="attendance-toggle-wrap">
            <div class="attendance-toggle-title">
                Attendance Details
            </div>
            {{-- <button type="button"
            class="attendance-toggle-btn"
            id="toggleAttendanceBtn">
        <span id="attendanceArrow">▼</span>
    </button> --}}

            <button type="button" class="attendance-toggle-btn" onclick="toggleAttendanceBox()">
                <span id="attendanceArrow">▼</span>
            </button>
        </div>

        {{-- ===== Attendance Content ===== --}}
        <div id="attendanceDetailsWrapper" style="display:none;">
            <div class="tbl-wrap table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Clock In</th>
                            <th>Clock Out</th>
                            <th>Break Sessions</th>
                            <th>Working Hours</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>


                        {{-- ✅ Step 1: Pehle dates ko Carbon instance mein convert karein --}}
                        @php
                            // Agar date string hai to Carbon object banao, nahi to same raho
                            $start =
                                $startDate instanceof \Carbon\Carbon ? $startDate : \Carbon\Carbon::parse($startDate);
                            $end = $endDate instanceof \Carbon\Carbon ? $endDate : \Carbon\Carbon::parse($endDate);
                        @endphp

                        {{-- ✅ Step 2: Ab safe loop chalayein --}}
                        @if ($start && $end)
                            @for ($date = $end->copy(); $date->gte($start); $date->subDay())
                                @php
                                    $att = $monthAttendance[$date->format('Y-m-d')] ?? null;
                                @endphp

                                <tr>
                                    <td data-label="Date">{{ $date->format('d M Y') }}</td>

                                    <td data-label="Clock In">{{ $att?->day_in?->format('h:i A') ?? '—' }}</td>
                                    <td data-label="Clock Out">{{ $att?->day_out?->format('h:i A') ?? '—' }}</td>
                                    <td data-label="Break Sessions">
                                        @if ($att && $att->breaks->isNotEmpty())
                                            @foreach ($att->breaks as $break)
                                                <div style="font-size:12px;color:var(--muted);">
                                                    {{ $break->break_start?->format('h:i A') ?? '—' }} -
                                                    {{ $break->break_end?->format('h:i A') ?? '—' }}
                                                </div>
                                            @endforeach
                                            <br>
                                            <strong>Total Break Time: {{ $att?->total_break_minutes ?? '—' }}
                                                mins</strong>
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td data-label="Working Hours">

                                        <strong>{{ $att?->total_hours_formatted ?? '—' }}</strong>
                                    </td>

                                    <td data-label="Status">
                                        @if ($att)
                                            @if ($att->status === 'present')
                                                <span class="badge badge-green">Present</span>
                                            @elseif($att->status === 'absent')
                                                <span class="badge badge-red">Absent</span>
                                            @elseif($att->status === 'leave')
                                                <span class="badge badge-orange">On Leave</span>
                                            @elseif($att->status === 'half_day')
                                                <span class="badge badge-blue">Half Day</span>
                                            @elseif($att->status === 'compensate')
                                                <span class="badge badge-red">Compensate</span>
                                            @else
                                                <span class="badge badge-yellow">{{ ucfirst($att->status) }}</span>
                                            @endif
                                        @else
                                            @if ($date->isSunday())
                                                <span class="badge badge-yellow">Week Off</span>
                                            @else
                                                <span class="badge badge-red">Absent</span>
                                            @endif
                                        @endif
                                    </td>
                                </tr>
                            @endfor
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    </div>

@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Function to get current location coordinates
        function getCurrentLocation() {
            return new Promise((resolve, reject) => {
                if (!navigator.geolocation) {
                    reject('Location not supported');
                } else {
                    navigator.geolocation.getCurrentPosition(
                        (position) => {
                            const location = {
                                lat: position.coords.latitude.toFixed(6),
                                lng: position.coords.longitude.toFixed(6)
                            };
                            resolve(location);
                        },
                        (error) => {
                            let errorMsg = '';
                            if (error.code === 1) {
                                errorMsg =
                                    'Location access denied. Please enable location permission in your browser settings to clock in/out.';
                            } else if (error.code === 2) {
                                errorMsg = 'Location unavailable. Please check your device GPS settings.';
                            } else if (error.code === 3) {
                                errorMsg = 'Location request timed out. Please try again.';
                            } else {
                                errorMsg = `Location error: ${error.message}`;
                            }
                            reject(errorMsg);
                        }, {
                            enableHighAccuracy: true,
                            timeout: 10000,
                            maximumAge: 0
                        }
                    );
                }
            });
        }

        // Function to convert coordinates to address using reverse geocoding
        function getAddressFromCoords(lat, lng) {
            return new Promise((resolve, reject) => {
                const url =
                    `https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&zoom=18&addressdetails=1`;

                const controller = new AbortController();
                const timeoutId = setTimeout(() => controller.abort(), 5000);

                fetch(url, {
                        signal: controller.signal,
                        headers: {
                            'User-Agent': 'HRSystem/1.0'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        clearTimeout(timeoutId);
                        if (data && data.display_name) {
                            const address = data.address;
                            let conciseAddress = '';
                            if (address.road) conciseAddress += address.road + ', ';
                            if (address.suburb) conciseAddress += address.suburb + ', ';
                            if (address.city || address.town) conciseAddress += (address.city || address.town) +
                                ', ';
                            if (address.state) conciseAddress += address.state + ', ';
                            if (address.country) conciseAddress += address.country;
                            resolve(conciseAddress || data.display_name);
                        } else {
                            resolve(`${lat}, ${lng}`);
                        }
                    })
                    .catch(error => {
                        clearTimeout(timeoutId);
                        resolve(`${lat}, ${lng}`);
                    });
            });
        }

        // Handle Clock In form submission
        const clockInForm = document.getElementById('clockInForm');
        if (clockInForm) {
            clockInForm.addEventListener('submit', async function(e) {
                e.preventDefault();
                const locationInput = document.getElementById('clockInLocation');
                const submitBtn = this.querySelector('button[type="submit"]');

                try {
                    submitBtn.disabled = true;
                    submitBtn.textContent = '⏳ Loading...';

                    const location = await getCurrentLocation();
                    submitBtn.textContent = '⏳ Loading...';

                    const address = await getAddressFromCoords(location.lat, location.lng);
                    locationInput.value = address;
                    this.submit();
                } catch (error) {
                    submitBtn.disabled = false;
                    submitBtn.textContent = '⏱️ Clock In';
                    alert('❌ ' + error +
                        '\n\n⚠️ Clock In is not allowed without location access.\nPlease enable location permission and try again.'
                    );
                }
            });
        }

        // Handle Clock Out form submission
        const clockOutForm = document.getElementById('clockOutForm');
        if (clockOutForm) {
            clockOutForm.addEventListener('submit', async function(e) {
                e.preventDefault();
                const locationInput = document.getElementById('clockOutLocation');
                const submitBtn = this.querySelector('button[type="submit"]');

                try {
                    submitBtn.disabled = true;
                    submitBtn.textContent = '⏳ Loading...';

                    const location = await getCurrentLocation();
                    submitBtn.textContent = '⏳ Loading...';

                    const address = await getAddressFromCoords(location.lat, location.lng);
                    locationInput.value = address;
                    this.submit();
                } catch (error) {
                    submitBtn.disabled = false;
                    submitBtn.textContent = '🚪 Clock Out';
                    alert('❌ ' + error +
                        '\n\n⚠️ Clock Out is not allowed without location access.\nPlease enable location permission and try again.'
                    );
                }
            });
        }

        function formatElapsedHours(seconds) {
            const hours = Math.floor(seconds / 3600);
            const minutes = Math.floor((seconds % 3600) / 60);
            const secs = seconds % 60;

            return `${hours.toString().padStart(2, '0')}:${minutes.toString().padStart(2, '0')}:${secs.toString().padStart(2, '0')}`;
        }

        function updateTodayWorkingHours() {
            const element = document.getElementById('today-working-hours');
            if (!element) {
                return;
            }

            const isActive = element.dataset.active === '1';
            const isBreakActive = element.dataset.breakActive === '1';
            const loginTime = element.dataset.loginTime;
            const completedBreakSeconds = Number(element.dataset.breakCompletedSeconds) || 0;
            if (!isActive || isBreakActive || !loginTime) {
                return;
            }

            const loginDate = new Date(loginTime.replace(' ', 'T'));
            if (Number.isNaN(loginDate.getTime())) {
                return;
            }

            const rawElapsedSeconds = Math.max(0, Math.floor((new Date().getTime() - loginDate.getTime()) / 1000) -
                completedBreakSeconds);
            element.textContent = formatElapsedHours(rawElapsedSeconds);
        }

        updateTodayWorkingHours();
        setInterval(updateTodayWorkingHours, 1000);

        function setBreakCardWarning(totalSeconds) {
            const card = document.getElementById('today-break-card');
            const element = document.getElementById('today-break-time');
            const label = document.getElementById('today-break-label');
            if (!card || !element || !label) {
                return;
            }

            if (totalSeconds > 2700) {
                card.style.background = 'var(--red)';
                element.style.color = '#fff';
                label.style.color = '#fff';
            } else {
                card.style.background = 'var(--g1)';
                element.style.color = 'var(--yellow)';
                label.style.color = 'var(--muted)';
            }
        }

        function updateTodayBreakTime() {
            const element = document.getElementById('today-break-time');
            if (!element) {
                return;
            }

            const isActive = element.dataset.breakActive === '1';
            const breakStartTime = element.dataset.breakStartTime;
            const completedSeconds = Number(element.dataset.breakCompletedSeconds) || 0;

            const initialSeconds = completedSeconds;
            setBreakCardWarning(initialSeconds);

            if (!isActive || !breakStartTime) {
                return;
            }

            const breakStartDate = new Date(breakStartTime.replace(' ', 'T'));
            if (Number.isNaN(breakStartDate.getTime())) {
                return;
            }

            const elapsedBreakSeconds = Math.max(0, Math.floor((new Date().getTime() - breakStartDate.getTime()) / 1000));
            const totalBreakSeconds = completedSeconds + elapsedBreakSeconds;

            element.textContent = formatElapsedHours(totalBreakSeconds);
            setBreakCardWarning(totalBreakSeconds);
        }

        updateTodayBreakTime();
        setInterval(updateTodayBreakTime, 1000);
    </script>


    <script>
        async function loadHrBroadcasts() {
            const loadingEl = document.getElementById('broadcast-loading');
            const emptyEl = document.getElementById('broadcast-empty');
            const listEl = document.getElementById('broadcast-list');
            const cardTemplate = document.getElementById('hr-broadcast-card');


            try {
                const response = await fetch("{{ route('staff.broadcasts') }}", {
                    method: 'GET',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                });

                const payload = await response.json();

                const alertBox = document.getElementById('policy-alert');
                const policyLogin = document.getElementById('policy_login');
                alertBox.style.display = 'none';
                policyLogin.style.display = 'block';
                if (payload.data && payload.data.length > 0) {
                    alertBox.style.display = 'block';
                    policyLogin.style.display = 'none';
                }

                loadingEl.style.display = 'none';
                listEl.innerHTML = '';

                if (!response.ok || !payload.status) {
                    emptyEl.style.display = 'block';
                    return;
                }

                if (!payload.data || payload.data.length === 0) {
                    emptyEl.style.display = 'block';
                    return;
                }

                emptyEl.style.display = 'none';
                cardTemplate.style.display = 'block';
                payload.data.forEach(function(item) {
                    const typeLabel = item.recipient_type === 'individual' ?
                        'Employee' :
                        (item.recipient_type === 'department' ? 'Department' : 'All');

                    const row = document.createElement('div');
                    row.setAttribute('data-broadcast-id', item.id);
                    row.style.border = '1px solid #E0DDD5';
                    row.style.borderRadius = '8px';
                    row.style.padding = '12px';
                    row.style.background = '#FFFFFF';
                    row.innerHTML = `
          <div style="display:flex;justify-content:space-between;gap:8px;align-items:flex-start;">
            <div style="font-weight:700;font-size:14px;line-height:1.3;flex:1;">${escapeHtml(item.subject || '')}</div>
            <div style="display:flex;align-items:center;gap:6px;">
              <span style="font-size:11px;padding:3px 8px;border-radius:999px;background:#EBF0FF;color:#2B5CE6;white-space:nowrap;">${typeLabel}</span>
              <button type="button" data-action="mark-read" data-id="${item.id}" class="btn btn-green btn-xs" style="padding:4px 12px;border-radius:4px;font-weight:600;">Accept</button>
            </div>
          </div>
          <div style="margin-top:8px;color:#1A1A1A;font-size:13px;line-height:1.5;white-space:pre-wrap;">${escapeHtml(item.message || '')}</div>
          <div style="margin-top:12px;color:#7A7672;font-size:11px;display:flex;justify-content:space-between;align-items:center;gap:8px;">
            <span style="flex:1;">By: ${escapeHtml(item.sender_name || 'HR Team')}</span>            
            <span style="flex:1;text-align:right;">${escapeHtml(item.created_at || '')}</span>
          </div>
        `;

                    listEl.appendChild(row);
                });

                bindBroadcastReadActions();

                if (listEl.children.length === 0) {
                    cardTemplate.style.display = 'none';
                }
            } catch (error) {
                loadingEl.style.display = 'none';
                emptyEl.style.display = 'block';
            }
        }


        function bindBroadcastReadActions() {
            const listEl = document.getElementById('broadcast-list');
            if (!listEl) return;

            listEl.querySelectorAll('[data-action="mark-read"]').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    const broadcastId = this.getAttribute('data-id');

                    Swal.fire({
                        title: 'Accept Broadcast?',
                        text: "Are you sure you want to accept this broadcast?",
                        icon: 'question',
                        showCloseButton: true, // Top close icon
                        showConfirmButton: true,
                        showDenyButton: true,
                        showCancelButton: false, // Default cancel remove
                        confirmButtonText: 'Yes, accept it!',
                        confirmButtonColor: '#28a745',
                        denyButtonText: 'Reject',
                        denyButtonColor: '#dc3545',
                        reverseButtons: true, // Accept left, Reject right
                    }).then(async (result) => {
                        if (result.isConfirmed || result.isDenied) {
                            const status = result.isConfirmed ? 'accept' : 'reject';
                            const row = listEl.querySelector(
                                `[data-broadcast-id="${broadcastId}"]`);
                            this.disabled = true;

                            try {
                                const response = await fetch(
                                    `{{ url('staff/broadcasts') }}/${broadcastId}/read`, {
                                        method: 'POST',
                                        headers: {
                                            'X-Requested-With': 'XMLHttpRequest',
                                            'X-CSRF-TOKEN': document.querySelector(
                                                'meta[name="csrf-token"]').getAttribute(
                                                'content'),
                                            'Accept': 'application/json',
                                            'Content-Type': 'application/json'
                                        },
                                        body: JSON.stringify({
                                            status: status
                                        })
                                    });

                                const payload = await response.json();

                                if (response.ok && payload.success) {
                                    row.remove();
                                    if (status === 'accept') {
                                        Swal.fire('Accepted!',
                                            'The broadcast has been accepted.', 'success');
                                    } else {
                                        Swal.fire('Rejected!',
                                            'The broadcast has been rejected.', 'info');
                                    }


                                    if (listEl.children.length === 0) {
                                        const card = document.getElementById(
                                            'hr-broadcast-card');
                                        if (card) card.style.display = 'none';
                                    }
                                } else {
                                    Swal.fire('Error', payload.message || 'Action failed.',
                                        'error');
                                    this.disabled = false;
                                }
                            } catch (error) {
                                Swal.fire('Error', 'Network ya server error aaya hai.',
                                    'error');
                                this.disabled = false;
                            }
                        }

                    });
                });
            });
        }

        function escapeHtml(value) {
            return String(value)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/\"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        let hrBroadcastIntervalId = null;

        document.addEventListener('DOMContentLoaded', function() {
            loadHrBroadcasts();

            if (!hrBroadcastIntervalId) {
                hrBroadcastIntervalId = setInterval(loadHrBroadcasts, 3000);
            }
        });
    </script>

    <script>
        document.getElementById('clockOutBtn').addEventListener('click', async function() {
            const btn = this;

            try {
                if (!navigator.geolocation) {
                    alert("❌ Geolocation not supported");
                    return;
                }

                btn.disabled = true;
                btn.innerHTML = '⌛ Checking Location...';

                await new Promise((resolve, reject) => {
                    navigator.geolocation.getCurrentPosition(resolve, reject, {
                        timeout: 8000
                    });
                });

                btn.disabled = false;
                btn.innerHTML = '🚪 Clock Out';

                Swal.fire({
                    title: 'Are you sure?',
                    text: "You are about to clock out!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Yes, Clock Out',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (result.isConfirmed) {
                        submitClockOut();
                    }
                });

            } catch (err) {
                btn.disabled = false;
                btn.innerHTML = '🚪 Clock Out';
                alert("❌ Location access is required to clock out.");
            }
        });

        async function submitClockOut() {
            const form = document.getElementById('clockOutForm');
            const locationInput = document.getElementById('clockOutLocation');

            Swal.fire({
                title: 'Processing...',
                text: 'Fetching your current location',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            navigator.geolocation.getCurrentPosition(async (pos) => {
                try {
                    const address = await getAddressFromCoords(pos.coords.latitude, pos.coords.longitude);
                    locationInput.value = address || (pos.coords.latitude + ',' + pos.coords.longitude);
                    form.submit();
                } catch (e) {
                    locationInput.value = pos.coords.latitude + ',' + pos.coords.longitude;
                    form.submit();
                }
            }, () => {
                Swal.fire('Error', 'Unable to get location', 'error');
            });
        }
    </script>

    <script>
        // ── Selfie Camera Logic ───────────────────────────────────────
        let selfieStream = null;

        // async function openSelfieModal() {
        //   document.getElementById('selfieModal').style.display = 'flex';
        //   document.getElementById('selfiePreview').style.display = 'none';
        //   document.getElementById('selfieVideo').style.display = 'block';
        //   document.getElementById('snapBtn').style.display = 'inline-block';
        //   document.getElementById('retakeBtn').style.display = 'none';
        //   document.getElementById('confirmClockInBtn').style.display = 'none';

        //   try {
        //     selfieStream = await navigator.mediaDevices.getUserMedia({
        //       video: { facingMode: 'user', width: { ideal: 640 }, height: { ideal: 480 } },
        //       audio: false
        //     });
        //     document.getElementById('selfieVideo').srcObject = selfieStream;
        //   } catch (err) {
        //     console.warn('Camera permission denied:', err);
        //     // If no camera, just submit directly
        //     closeSelfieModal();
        //     submitClockIn();
        //   }
        // }
        async function openSelfieModal() {
            const modal = document.getElementById('selfieModal');
            const video = document.getElementById('selfieVideo');
            const clockInBtn = document.querySelector('button[onclick="openSelfieModal()"]');

            try {
                clockInBtn.disabled = true;
                clockInBtn.innerHTML = '⌛ Accessing...';

                // 1. Request Camera FIRST (usually faster)
                selfieStream = await navigator.mediaDevices.getUserMedia({
                    video: {
                        facingMode: "user"
                    },
                    audio: false
                });

                // 2. Request Location (trigger prompt)
                if (navigator.geolocation) {
                    await new Promise((resolve, reject) => {
                        navigator.geolocation.getCurrentPosition(resolve, reject, {
                            enableHighAccuracy: true,
                            timeout: 10000,
                            maximumAge: 0
                        });
                    });
                } else {
                    throw new Error("Geolocation not supported");
                }

                // Success -> Show Modal
                video.srcObject = selfieStream;
                await video.play();

                modal.style.display = 'flex';
                clockInBtn.disabled = false;
                clockInBtn.innerHTML = '📷 Clock In';

            } catch (err) {
                console.error("Permission error:", err);
                clockInBtn.disabled = false;
                clockInBtn.innerHTML = '📷 Clock In';

                let msg = "Camera and Location access are required.";
                if (err.code === 1) msg = "❌ Location access denied. Please allow it.";
                else if (err.code === 3) msg = "❌ Location timeout. Please check your GPS.";
                else if (err.name === "NotAllowedError" || err.name === "PermissionDeniedError") msg =
                    "❌ Camera access denied. Please allow it.";

                alert(msg);
                if (selfieStream) {
                    selfieStream.getTracks().forEach(t => t.stop());
                    selfieStream = null;
                }
            }
        }

        // function snapSelfie() {
        //   const video   = document.getElementById('selfieVideo');
        //   const canvas  = document.getElementById('selfieCanvas');
        //   const preview = document.getElementById('selfiePreview');

        //   canvas.width  = video.videoWidth  || 640;
        //   canvas.height = video.videoHeight || 480;

        //   const ctx = canvas.getContext('2d');
        //   // Mirror the image to match what the user sees
        //   ctx.translate(canvas.width, 0);
        //   ctx.scale(-1, 1);
        //   ctx.drawImage(video, 0, 0, canvas.width, canvas.height);

        //   const dataUrl = canvas.toDataURL('image/jpeg', 0.85);
        //   preview.src = dataUrl;

        //   video.style.display   = 'none';
        //   preview.style.display = 'block';
        //   document.getElementById('snapBtn').style.display          = 'none';
        //   document.getElementById('retakeBtn').style.display        = 'inline-block';
        //   document.getElementById('confirmClockInBtn').style.display = 'inline-block';
        // }

        function snapSelfie() {
            const video = document.getElementById('selfieVideo');
            const canvas = document.getElementById('selfieCanvas');
            const preview = document.getElementById('selfiePreview');

            // 🔥 FIX: fallback width/height for iPhone
            const width = video.videoWidth || video.clientWidth;
            const height = video.videoHeight || video.clientHeight;

            canvas.width = width;
            canvas.height = height;

            const ctx = canvas.getContext('2d');

            // mirror effect
            ctx.translate(width, 0);
            ctx.scale(-1, 1);

            ctx.drawImage(video, 0, 0, width, height);

            const dataUrl = canvas.toDataURL('image/jpeg', 0.9);

            preview.src = dataUrl;

            video.style.display = 'none';
            preview.style.display = 'block';

            document.getElementById('snapBtn').style.display = 'none';
            document.getElementById('retakeBtn').style.display = 'inline-block';
            document.getElementById('confirmClockInBtn').style.display = 'inline-block';
        }

        function retakeSelfie() {
            document.getElementById('selfieVideo').style.display = 'block';
            document.getElementById('selfiePreview').style.display = 'none';
            document.getElementById('snapBtn').style.display = 'inline-block';
            document.getElementById('retakeBtn').style.display = 'none';
            document.getElementById('confirmClockInBtn').style.display = 'none';
        }

        function confirmClockIn() {
            const canvas = document.getElementById('selfieCanvas');
            document.getElementById('selfieDataInput').value = canvas.toDataURL('image/jpeg', 0.85);
            closeSelfieModal();
            submitClockIn();
        }

        function skipSelfieClockIn() {
            closeSelfieModal();
            submitClockIn();
        }

        function closeSelfieModal() {
            document.getElementById('selfieModal').style.display = 'none';
            if (selfieStream) {
                selfieStream.getTracks().forEach(t => t.stop());
                selfieStream = null;
            }
        }

        // function submitClockIn() {
        //   // Geolocation (same logic as before)
        //   const form = document.getElementById('clockInForm');
        //   if (navigator.geolocation) {
        //     navigator.geolocation.getCurrentPosition(
        //       pos => {
        //         document.getElementById('clockInLocation').value =
        //           pos.coords.latitude + ',' + pos.coords.longitude;
        //         form.submit();
        //       },
        //       () => form.submit() // submit even if location denied
        //     );
        //   } else {
        //     form.submit();
        //   }
        // }


        function submitClockIn1() {
            const form = document.getElementById('clockInForm');

            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    async (pos) => {
                            const lat = pos.coords.latitude.toFixed(6);
                            const lng = pos.coords.longitude.toFixed(6);

                            try {
                                // 👉 Reverse geocoding (same as clock out)
                                const address = await getAddressFromCoords(lat, lng);

                                document.getElementById('clockInLocation').value = address; // ✅ address set
                                form.submit();

                            } catch (err) {
                                // fallback → lat,lng
                                document.getElementById('clockInLocation').value = lat + ',' + lng;
                                form.submit();
                            }
                        },
                        () => {
                            form.submit(); // location denied
                        }
                );
            } else {
                form.submit();
            }
        }

        // function submitClockIn() {
        //   const form = document.getElementById('clockInForm');
        //   const selfieInput = document.getElementById('selfieDataInput');
        //   const locationInput = document.getElementById('clockInLocation');

        //   // ✅ 1. Selfie validation (proper base64 check)
        //   const selfieData = selfieInput ? selfieInput.value.trim() : '';

        //   if (!selfieData || !selfieData.startsWith('data:image') || selfieData.length < 1000) {
        //     alert('Please capture selfie before clock in.');
        //     return false;
        //   }

        //   // ✅ 2. Prevent multiple submissions (important)
        //   if (form.dataset.submitting === 'true') {
        //     return false;
        //   }
        //   form.dataset.submitting = 'true';

        //   // ✅ 3. Location handling
        //   if (navigator.geolocation) {
        //     navigator.geolocation.getCurrentPosition(
        //       async (pos) => {
        //         try {
        //           const lat = pos.coords.latitude.toFixed(6);
        //           const lng = pos.coords.longitude.toFixed(6);

        //           let address = lat + ',' + lng; // fallback default

        //           try {
        //             // reverse geocode
        //             const result = await getAddressFromCoords(lat, lng);
        //             if (result) address = result;
        //           } catch (e) {
        //             console.warn('Reverse geocoding failed:', e);
        //           }

        //           locationInput.value = address;
        //           form.submit();

        //         } catch (err) {
        //           console.error('Location processing error:', err);
        //           locationInput.value = '';
        //           form.submit();
        //         }
        //       },
        //       (error) => {
        //         console.warn('Location denied or failed:', error);
        //         locationInput.value = '';
        //         form.submit();
        //       },
        //       {
        //         enableHighAccuracy: true,
        //         timeout: 10000,
        //         maximumAge: 0
        //       }
        //     );
        //   } else {
        //     locationInput.value = '';
        //     form.submit();
        //   }
        // }
        function submitClockIn() {
            const form = document.getElementById('clockInForm');
            const selfieInput = document.getElementById('selfieDataInput');
            const locationInput = document.getElementById('clockInLocation');

            const selfieData = selfieInput ? selfieInput.value.trim() : '';
            if (!selfieData || selfieData.length < 1000) {
                alert('❌ Please capture selfie first.');
                return;
            }

            if (form.dataset.submitting === 'true') return;
            form.dataset.submitting = 'true';

            // Show a loader
            Swal.fire({
                title: 'Verifying Location...',
                text: 'Please wait while we fetch your address.',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            navigator.geolocation.getCurrentPosition(
                async (pos) => {
                        try {
                            const lat = pos.coords.latitude;
                            const lng = pos.coords.longitude;

                            const address = await getAddressFromCoords(lat, lng);

                            if (address) {
                                locationInput.value = address;
                                form.submit();
                            } else {
                                throw new Error("Address empty");
                            }
                        } catch (err) {
                            console.error("Address fetch error:", err);
                            // Fallback to coordinates if geocoding fails
                            locationInput.value = pos.coords.latitude + ',' + pos.coords.longitude;
                            form.submit();
                        }
                    },
                    (err) => {
                        Swal.close();
                        alert("❌ Location access lost. Please ensure GPS is ON.");
                        form.dataset.submitting = 'false';
                    }, {
                        enableHighAccuracy: true,
                        timeout: 10000
                    }
            );
        }

        // ── Today Visit Logic ──────────────────────────────────────────
        let visitStream = null;
        let currentVisitFacingMode = "environment";

        async function switchVisitCamera() {
            if (visitStream) {
                visitStream.getTracks().forEach(t => t.stop());
                visitStream = null;
            }
            currentVisitFacingMode = currentVisitFacingMode === "environment" ? "user" : "environment";
            try {
                visitStream = await navigator.mediaDevices.getUserMedia({
                    video: {
                        facingMode: currentVisitFacingMode
                    },
                    audio: false
                });
                document.getElementById('visitVideo').srcObject = visitStream;
            } catch (err) {
                console.error("Camera switch error:", err);
                alert("Failed to switch camera. It might not be available.");
            }
        }

        // ── Today Visit Combobox & Clients Data ────────────────────────
        const visitClientsList = [
            @foreach ($clients ?? [] as $clientItem)
                {
                    shop_name: @json($clientItem->shop_name ?: ($clientItem->full_name ?? '')),
                    full_name: @json($clientItem->full_name ?? ''),
                    city: @json($clientItem->city?->name ?? ''),
                    mobile: @json($clientItem->mobile ?? '')
                },
            @endforeach
        ];

        function renderVisitClientOptions(keyword = '') {
            const listEl = document.getElementById('visitClientDropdownList');
            if (!listEl) return;

            const trimmed = (keyword || '').toLowerCase().trim();
            let matches = [];

            if (!trimmed) {
                matches = visitClientsList;
            } else {
                matches = visitClientsList.filter(c => {
                    const combined = `${c.shop_name} ${c.full_name} ${c.city} ${c.mobile}`.toLowerCase();
                    return combined.includes(trimmed);
                });
            }

            let html = '';

            if (matches.length > 0) {
                matches.forEach(client => {
                    const safeShop = (client.shop_name || '').replace(/\\/g, '\\\\').replace(/'/g, "\\'").replace(/"/g, '&quot;');
                    const safeMobile = (client.mobile || '').replace(/\\/g, '\\\\').replace(/'/g, "\\'").replace(/"/g, '&quot;');
                    const displayName = client.shop_name || client.full_name;
                    const subtitleParts = [];
                    if (client.full_name && client.full_name !== client.shop_name) subtitleParts.push(client.full_name);
                    if (client.city) subtitleParts.push('📍 ' + client.city);
                    if (client.mobile) subtitleParts.push('📱 ' + client.mobile);

                    html += `
                        <div class="visit-client-opt-item" 
                             onclick="selectVisitClient('${safeShop}', '${safeMobile}')"
                             style="padding:8px 12px;cursor:pointer;border-bottom:1px solid #f0f0f0;transition:background 0.15s ease;"
                             onmouseover="this.style.background='#f0f7ff'"
                             onmouseout="this.style.background='#fff'">
                            <div style="font-weight:600;font-size:13px;color:#1a1a2e;">${displayName}</div>
                            ${subtitleParts.length ? `<div style="font-size:11px;color:#666;margin-top:2px;">${subtitleParts.join(' • ')}</div>` : ''}
                        </div>
                    `;
                });
            }

            const isNumeric = /^[0-9+\s\-]+$/.test(trimmed);
            const safeKeyword = trimmed.replace(/\\/g, '\\\\').replace(/'/g, "\\'").replace(/"/g, '&quot;');

            if (trimmed.length > 0 && matches.length === 0) {
                html += `
                    <div class="visit-client-opt-item"
                         onclick="selectOtherVisitClient('${safeKeyword}')"
                         style="padding:10px 12px;cursor:pointer;background:#fff8e6;border-top:1px solid #ffeeba;color:#856404;font-size:12px;font-weight:600;"
                         onmouseover="this.style.background='#fff3cd'"
                         onmouseout="this.style.background='#fff8e6'">
                        ➕ No client found. Click to use "<strong>${keyword}</strong>" as ${isNumeric ? 'Mobile Number' : 'Shop/Client Name'}
                    </div>
                `;

                // Automatically populate field on no match
                const mobileInput = document.getElementById('visitMobileNumberInput');
                if (isNumeric && mobileInput) {
                    mobileInput.value = trimmed.replace(/[^0-9]/g, '').slice(0, 10);
                }
            } else {
                html += `
                    <div class="visit-client-opt-item"
                         onclick="selectOtherVisitClient()"
                         style="padding:9px 12px;cursor:pointer;background:#fafafa;border-top:1px solid #eee;color:#0d6efd;font-size:12px;font-weight:600;"
                         onmouseover="this.style.background='#e7f1ff'"
                         onmouseout="this.style.background='#fafafa'">
                        ➕ Other / Enter Custom Name
                    </div>
                `;
            }

            listEl.innerHTML = html;
        }

        function openVisitClientDropdown() {
            const listEl = document.getElementById('visitClientDropdownList');
            const inputEl = document.getElementById('visitShopnameInput');
            const arrowEl = document.getElementById('visitDropdownArrow');
            if (!listEl) return;
            
            renderVisitClientOptions(inputEl ? inputEl.value : '');
            listEl.style.display = 'block';
            if (arrowEl) arrowEl.style.transform = 'translateY(-50%) rotate(180deg)';
            updateVisitClearBtn();
        }

        function closeVisitClientDropdown() {
            const listEl = document.getElementById('visitClientDropdownList');
            const arrowEl = document.getElementById('visitDropdownArrow');
            if (listEl) listEl.style.display = 'none';
            if (arrowEl) arrowEl.style.transform = 'translateY(-50%) rotate(0deg)';
        }

        function toggleVisitClientDropdown(e) {
            if (e) e.stopPropagation();
            const listEl = document.getElementById('visitClientDropdownList');
            if (listEl && listEl.style.display === 'block') {
                closeVisitClientDropdown();
            } else {
                const inputEl = document.getElementById('visitShopnameInput');
                if (inputEl) inputEl.focus();
                openVisitClientDropdown();
            }
        }

        function handleVisitClientSearch(keyword) {
            openVisitClientDropdown();
            updateVisitClearBtn();
        }

        function selectVisitClient(shopName, mobile) {
            const inputEl = document.getElementById('visitShopnameInput');
            const mobileEl = document.getElementById('visitMobileNumberInput');
            if (inputEl) inputEl.value = shopName;
            if (mobileEl) mobileEl.value = mobile || '';
            closeVisitClientDropdown();
            updateVisitClearBtn();
        }

        function selectOtherVisitClient(customValue = '') {
            const inputEl = document.getElementById('visitShopnameInput');
            const mobileEl = document.getElementById('visitMobileNumberInput');
            
            if (customValue) {
                const isNumeric = /^[0-9+\s\-]+$/.test(customValue);
                if (isNumeric) {
                    const digits = customValue.replace(/[^0-9]/g, '').slice(0, 10);
                    if (mobileEl) mobileEl.value = digits;
                    if (inputEl) {
                        inputEl.value = '';
                        inputEl.focus();
                    }
                } else {
                    if (inputEl) inputEl.value = customValue;
                    if (mobileEl && !mobileEl.value) mobileEl.focus();
                }
            } else {
                if (inputEl) {
                    inputEl.value = '';
                    inputEl.focus();
                }
            }
            closeVisitClientDropdown();
            updateVisitClearBtn();
        }

        function clearVisitClientSelection(e) {
            if (e) e.stopPropagation();
            const inputEl = document.getElementById('visitShopnameInput');
            const mobileEl = document.getElementById('visitMobileNumberInput');
            if (inputEl) {
                inputEl.value = '';
                inputEl.focus();
            }
            if (mobileEl) mobileEl.value = '';
            renderVisitClientOptions('');
            openVisitClientDropdown();
            updateVisitClearBtn();
        }

        function updateVisitClearBtn() {
            const inputEl = document.getElementById('visitShopnameInput');
            const clearBtn = document.getElementById('visitClientClearBtn');
            if (clearBtn && inputEl) {
                clearBtn.style.display = inputEl.value.trim().length > 0 ? 'block' : 'none';
            }
        }

        document.addEventListener('click', function(e) {
            const wrapper = document.getElementById('visitClientComboboxWrapper');
            if (wrapper && !wrapper.contains(e.target)) {
                closeVisitClientDropdown();
            }
        });

        function getSelectedVisitShopName() {
            const inputEl = document.getElementById('visitShopnameInput');
            return inputEl ? inputEl.value.trim() : '';
        }

        function openVisitModal() {
            const inputEl = document.getElementById('visitShopnameInput');
            if (inputEl) inputEl.value = '';
            const mobileEl = document.getElementById('visitMobileNumberInput');
            if (mobileEl) mobileEl.value = '';
            const noteEl = document.getElementById('visitShortNoteInput');
            if (noteEl) noteEl.value = '';
            
            closeVisitClientDropdown();
            updateVisitClearBtn();

            document.getElementById('visitFormStep').style.display = 'block';
            document.getElementById('visitCameraStep').style.display = 'none';
            document.getElementById('visitModal').style.display = 'flex';
        }

        function closeVisitModal() {
            document.getElementById('visitModal').style.display = 'none';
            if (visitStream) {
                visitStream.getTracks().forEach(t => t.stop());
                visitStream = null;
            }
        }

        function backToVisitForm() {
            if (visitStream) {
                visitStream.getTracks().forEach(t => t.stop());
                visitStream = null;
            }
            document.getElementById('visitFormStep').style.display = 'block';
            document.getElementById('visitCameraStep').style.display = 'none';
        }

        async function goToVisitCamera() {
            const shopname = getSelectedVisitShopName();
            const mobile = document.getElementById('visitMobileNumberInput').value.trim();

            if (!shopname || !mobile) {
                alert("Shop/Client Name and Mobile Number are required!");
                return;
            }

            const btn = document.querySelector('button[onclick="goToVisitCamera()"]');
            try {
                btn.disabled = true;
                btn.innerHTML = '⌛ Accessing Camera & Location...';

                // Check permissions
                if (!navigator.geolocation) throw new Error("Geolocation not supported");

                await new Promise((resolve, reject) => {
                    navigator.geolocation.getCurrentPosition(resolve, reject, {
                        enableHighAccuracy: true,
                        timeout: 10000
                    });
                });

                currentVisitFacingMode = "environment";
                visitStream = await navigator.mediaDevices.getUserMedia({
                    video: {
                        facingMode: currentVisitFacingMode
                    }, // prefer rear camera for visits if possible
                    audio: false
                });

                document.getElementById('visitVideo').srcObject = visitStream;
                document.getElementById('visitVideo').style.display = 'block';
                document.getElementById('visitPreview').style.display = 'none';
                document.getElementById('snapVisitBtn').style.display = 'inline-block';
                document.getElementById('switchVisitCameraBtn').style.display = 'inline-block';
                document.getElementById('retakeVisitBtn').style.display = 'none';
                document.getElementById('confirmVisitBtn').style.display = 'none';

                document.getElementById('visitFormStep').style.display = 'none';
                document.getElementById('visitCameraStep').style.display = 'flex';
                btn.disabled = false;
                btn.innerHTML = 'Next ➡';

            } catch (err) {
                console.error("Permission error:", err);
                btn.disabled = false;
                btn.innerHTML = 'Next ➡';
                alert("❌ Camera and Location access are STRICTLY required for submitting a visit.");
                if (visitStream) {
                    visitStream.getTracks().forEach(t => t.stop());
                    visitStream = null;
                }
            }
        }

        function snapVisitSelfie() {
            const video = document.getElementById('visitVideo');
            const canvas = document.getElementById('visitCanvas');
            const preview = document.getElementById('visitPreview');

            const width = video.videoWidth || video.clientWidth;
            const height = video.videoHeight || video.clientHeight;
            canvas.width = width;
            canvas.height = height;

            const ctx = canvas.getContext('2d');
            ctx.drawImage(video, 0, 0, width, height);

            const dataUrl = canvas.toDataURL('image/jpeg', 0.9);
            preview.src = dataUrl;

            video.style.display = 'none';
            preview.style.display = 'block';

            document.getElementById('snapVisitBtn').style.display = 'none';
            document.getElementById('switchVisitCameraBtn').style.display = 'none';
            document.getElementById('retakeVisitBtn').style.display = 'inline-block';
            document.getElementById('confirmVisitBtn').style.display = 'inline-block';
        }

        function retakeVisitSelfie() {
            document.getElementById('visitVideo').style.display = 'block';
            document.getElementById('visitPreview').style.display = 'none';
            document.getElementById('snapVisitBtn').style.display = 'inline-block';
            document.getElementById('switchVisitCameraBtn').style.display = 'inline-block';
            document.getElementById('retakeVisitBtn').style.display = 'none';
            document.getElementById('confirmVisitBtn').style.display = 'none';
        }

        function confirmVisit() {
            const form = document.getElementById('todayVisitForm');
            const canvas = document.getElementById('visitCanvas');
            const photoData = canvas.toDataURL('image/jpeg', 0.85);

            document.getElementById('visitShopname').value = getSelectedVisitShopName();
            document.getElementById('visitMobileNumber').value = document.getElementById('visitMobileNumberInput').value;
            document.getElementById('visitShortNote').value = document.getElementById('visitShortNoteInput').value;
            document.getElementById('visitSelfieData').value = photoData;

            Swal.fire({
                title: 'Verifying Location...',
                text: 'Fetching exact address',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            navigator.geolocation.getCurrentPosition(
                async (pos) => {
                        try {
                            const lat = pos.coords.latitude;
                            const lng = pos.coords.longitude;
                            document.getElementById('visitLatitude').value = lat;
                            document.getElementById('visitLongitude').value = lng;

                            const address = await getAddressFromCoords(lat, lng);
                            document.getElementById('visitLocation').value = address || (lat + ',' + lng);

                            closeVisitModal();
                            form.submit();
                        } catch (err) {
                            document.getElementById('visitLocation').value = pos.coords.latitude + ',' + pos.coords
                                .longitude;
                            closeVisitModal();
                            form.submit();
                        }
                    },
                    (err) => {
                        Swal.close();
                        alert("❌ Location access lost. Cannot submit visit.");
                    }, {
                        enableHighAccuracy: true,
                        timeout: 10000
                    }
            );
        }
    </script>

    {{-- ── Visit Photo Zoom Modal ──────────────────────────────── --}}
    <div id="visitPhotoZoomModal" onclick="closeVisitPhotoZoom()"
        style="display:none;position:fixed;inset:0;z-index:10000;
         background:rgba(0,0,0,0.88);backdrop-filter:blur(6px);
         justify-content:center;align-items:center;flex-direction:column;gap:14px;cursor:zoom-out;">

        <div style="   text-align: center;
    display: flex;
    flex-direction: column;
    align-items: center;"
            onclick="event.stopPropagation()">
            <img id="visitPhotoZoomImg"
                style="max-width:min(480px,90vw);max-height:70vh;border-radius:16px;
             box-shadow:0 20px 60px rgba(0,0,0,.6);object-fit:contain;
             animation:visitPhotoZoomIn .25s ease;">
            <button onclick="closeVisitPhotoZoom()"
                style="margin-top:14px;padding:8px 22px;background:#fff;color:#333;
             border:none;border-radius:8px;cursor:pointer;font-size:13px;font-weight:600;">
                ✕ Close
            </button>
        </div>
    </div>

    <style>
        @keyframes visitPhotoZoomIn {
            from {
                transform: scale(.7);
                opacity: 0;
            }

            to {
                transform: scale(1);
                opacity: 1;
            }
        }
    </style>

    <script>
        function openVisitPhotoZoom(url) {
            document.getElementById('visitPhotoZoomImg').src = url;
            const modal = document.getElementById('visitPhotoZoomModal');
            modal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }

        function closeVisitPhotoZoom() {
            document.getElementById('visitPhotoZoomModal').style.display = 'none';
            document.getElementById('visitPhotoZoomImg').src = '';
            document.body.style.overflow = '';
        }

        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') closeVisitPhotoZoom();
        });
    </script>


    {{-- <script> 
document.addEventListener('DOMContentLoaded', function () {

    const btn = document.getElementById('toggleAttendanceBtn');
    const wrapper = document.getElementById('attendanceDetailsWrapper');

    btn.addEventListener('click', function () {

        if (wrapper.style.display === 'none') {

            wrapper.style.display = 'block';
            btn.classList.add('active');

        } else {

            wrapper.style.display = 'none';
            btn.classList.remove('active');

        }

    });

});

</script>  --}}

    <script>
        window.toggleAttendanceBox = function() {

            const wrapper = document.getElementById('attendanceDetailsWrapper');
            const arrow = document.getElementById('attendanceArrow');

            if (!wrapper) return;

            if (
                wrapper.style.display === 'none' ||
                getComputedStyle(wrapper).display === 'none'
            ) {

                wrapper.style.display = 'block';

                if (arrow) {
                    arrow.innerHTML = '▲';
                }

            } else {

                wrapper.style.display = 'none';

                if (arrow) {
                    arrow.innerHTML = '▼';
                }
            }
        };

        document.addEventListener('change', function(e) {

            if (!e.target.classList.contains('status-toggle')) return;

            const checkbox = e.target;

            if (checkbox.disabled) return;

            checkbox.disabled = true;

            const id = checkbox.dataset.id;
            const status = checkbox.checked ? 1 : 0;

            fetch("{{ route('staff.att-update-status') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content,
                        "Accept": "application/json"
                    },
                    body: JSON.stringify({
                        id: id,
                        status: status
                    })
                })
                .then(res => res.json())
                .then(response => {

                    checkbox.disabled = false;

                    if (response.success) {
                        // Keep the checkbox state
                        console.log("Updated");
                    } else {
                        // Revert only on failure
                        checkbox.checked = !status;
                        alert(response.message);
                    }

                })
                .catch(error => {

                    checkbox.disabled = false;
                    checkbox.checked = !status;
                    console.error(error);

                });

        });
    </script>
@endpush
