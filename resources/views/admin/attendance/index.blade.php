@extends('layouts.admin')
@php 
    $today = 'Attendance & Leave'  .\Carbon\Carbon::parse($fromDate)->format('d M Y') ; 
    $routePrefix = request()->routeIs('staff.*') ? 'staff' : 'admin';
@endphp
@section('title', 'Attendance & Leave')
@section('page-title', $today)
@section('page-sub', 'Manage daily attendance records')

@section('content')

    <style>
        .page-hdr{
            justify-content: start;
        }
        .card-body {
            padding: 0px;
        }

        .attendance-mark-box {
            padding: 20px 20px 0px 0px;
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .card-hdr {
            flex-direction: column;
            align-items: start;
        }

        .shift-time-box {
            gap: 10px
        }

        .shift-time-btn {
            display: flex;
            gap: 10px;
        }

        .attendance-record-box {
            width: 100%;
        }

        .attendace-filter-main-box{
            display: flex;
            gap: 10px;
            align-items: flex-end;
        }

        .attendace-filter-box {
            width: 100%;
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 10px;
        }

        .filter-btn {
            display: flex;
            gap: 10px;
            justify-content: end;
        }

        .select2-selection__rendered {
            background: var(--g1);
            border-radius: 7px;
        }

        .select2-container .select2-selection--single {
            height: 38px !important;
            border: 1.5px solid var(--border) !important;
        }

        .select2-container--default .select2-selection--single .select2-selection__placeholder {
            display: flex;
            justify-content: start;
            align-items: center;
            padding: 4px;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            top: 6px !important;
        }

        .tbl-wrap {
            overflow-x: auto;
        }

        .tbl-wrap .att-table {
            min-width: 900px;
            white-space: nowrap;
        }

        .att-table th,
        .att-table td {
            padding: 12px;
            border: 1px solid #ddd;
            vertical-align: top;
        }

        .attendance-card-box{
            display:grid;
            grid-template-columns:repeat(5,1fr);
            padding: 20px; 
            gap:15px;
        }

        .attendance-text-box{
           font-size:32px;
           font-weight:700;
        }

        @media(max-width:1400px) {
            .shift-time-box {
                flex-wrap: wrap;
            }

            .attendance-record-box {
                flex-wrap: wrap
            }
        }

        @media(max-width:1299px){
            .attendace-filter-main-box{
               flex-direction: column;
                align-items: start;
            }
        }

        @media (max-width: 1199px) {
            .attendace-filter-box {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media(max-width:991px) {
            .attendance-card-box{
                grid-template-columns:repeat(3,1fr);
            }
            .tbl-wrap .att-table {
                min-width: inherit;
            }

            .att-table td {
                border: none;
                border-bottom: 1px dashed #ddd;
                padding: 10px 0;
                display: flex;
                justify-content: space-between;
                gap: 15px;
                font-size: 14px;
                align-items: flex-start;
            }


            /* sab content right me */
            .att-table td>* {
                text-align: right;
                margin-left: auto;
            }

            /* Employee column left me */
            .att-table td:first-child {
                display: block;
            }

            .att-table td:first-child::before {
                display: block;
                margin-bottom: 10px;
            }

            .att-table td:first-child>* {
                text-align: left;
                margin-left: 0;
            }

            .att-table,
            .att-table thead,
            .att-table tbody,
            .att-table th,
            .att-table td,
            .att-table tr {
                display: block;
                width: 100%;
            }

            .att-table thead {
                display: none;
            }

            .att-table tbody {
                display: flex;
                flex-direction: column;
                gap: 16px;
            }

            .att-table tr {
                border: 1px solid #ddd;
                border-radius: 14px;
                padding: 14px;
                box-shadow: 0 2px 10px rgba(0, 0, 0, 0.06);
            }

            .att-table td {
                border: none;
                border-bottom: 1px dashed #ddd;
                padding: 10px 0;
                display: flex;
                justify-content: space-between;
                gap: 15px;
                font-size: 14px;
            }

            .att-table td:last-child {
                border-bottom: none;
            }

            .att-table td::before {
                content: attr(data-label);
                font-weight: 600;
                /* min-width:110px; */
                color: #555;
            }

            .att-table td>* {
                text-align: right;
            }

            .shift-time-btn {
                display: flex;
                gap: 10px;
                flex-wrap: wrap;
            }

            .attendace-filter-box {
                grid-template-columns: repeat(2, 1fr);
            }
        }


        @media(max-width:575px) {
            .attendance-card-box{
                grid-template-columns:repeat(2,1fr);
            }
            .attendace-filter-box {
                grid-template-columns: repeat(1, 1fr);
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .field.span2 {
                grid-column: span 1;
            }

            .modal-footer {
                padding: 16px 12px;
                justify-content: center;
            }
            .attendance-text-box{
                font-size:24px;
            }
        }
    </style>

    {{-- Stats --}}
    <div class="card" style="margin-bottom:20px;">
        {{-- SUCCESS MESSAGE --}}
        {{-- VALIDATION ERRORS --}}
        @if ($errors->any())
            <div style="background:#f8d7da;color:#721c24;padding:10px;border-radius:6px;margin-bottom:10px;">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif


        {{-- CUSTOM ERROR --}}
        @if (session('error'))
            <div style="background:#f8d7da;color:#721c24;padding:10px;border-radius:6px;margin-bottom:10px;">
                {{ session('error') }}
            </div>
        @endif

        <div class="page-hdr" style="flex-wrap:nowrap;">
            <div class="page-hdr-left">

            </div>
            <div class="attendance-mark-box">
                @if (\App\Helpers\PermissionHelper::checkPermission('leaves-applications', 'view'))
                    <a href="{{ route($routePrefix . '.attendance.leaves') }}" class="btn btn-outline">📋 View Leave Applications</a>
                @endif
                @if (\App\Helpers\PermissionHelper::checkPermission('leaves-applications', 'view'))
                    <a href="{{ route($routePrefix . '.attendance.leave-tracker') }}" class="btn btn-outline"> Leave Balance</a>
                @endif
                @if (\App\Helpers\PermissionHelper::checkPermission('attendance', 'add'))
                    <button class="btn btn-yellow" onclick="openModal('markAttendanceModal')">+ Mark Attendance</button>
                @endif
              @if(auth()->user()->isAdmin() || auth()->user()->isSuperAdmin())
               <a href="{{ route('admin.attendance.export', request()->except('page')) }}" class="btn btn-primary">
                    📥 Export
                </a>
               @endif
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <div class="attendance-card-box">

                <div style="background:var(--greenl);padding:15px;border-radius:8px;text-align:center;">
                    <div class="attendance-text-box" style="color:var(--green);">{{ $todayStats['present'] }} /
                        {{ $todayStats['total_employees'] }}</div>
                    <div style="font-size:12px;color:var(--muted);">Present / Total</div>
                </div>
                <div style="background:var(--redl);padding:15px;border-radius:8px;text-align:center;">
                    <div class="attendance-text-box" style=";color:var(--red);">{{ $todayStats['absent'] }}</div>
                    <div style="font-size:12px;color:var(--muted);">Absent</div>
                </div>
                <div style="background:var(--yl);padding:15px;border-radius:8px;text-align:center;">
                    <div class="attendance-text-box" style="color:var(--yd);">{{ $todayStats['on_leave'] }}</div>
                    <div style="font-size:12px;color:var(--muted);">On Leave</div>
                </div>
                <div style="background:var(--bluel);padding:15px;border-radius:8px;text-align:center;">
                    <div class="attendance-text-box" style="color:var(--blue);">{{ $todayStats['half_day'] }}</div>
                    <div style="font-size:12px;color:var(--muted);">Half Day</div>
                </div>
                <div style="background:var(--redl);padding:15px;border-radius:8px;text-align:center;">
                    <div class="attendance-text-box" style="color:var(--blue);">{{ $todayStats['compensate'] }}</div>
                    <div style="font-size:12px;color:var(--muted);">Compensate</div>
                </div>
            </div>
        </div>
    </div>



    <div>
        <div class="card">
            <div class="card-hdr shift-time-box">
                 @if (auth()->user()->isSuperAdmin() || auth()->user()->isAdmin())
                <span class="card-hdr-title">Shift Time List</span>
                 @endif
                <div class="shift-time-btn">
              
                     @if (auth()->user()->isSuperAdmin()  || auth()->user()->isAdmin())
                        <button class="btn btn-yellow" onclick="openModal('shiftTimeModal')">+ Add Shift Time</button>
                    @endif
                    @if (\App\Helpers\PermissionHelper::checkPermission('attendance', 'view'))
                        <a href="{{ route($routePrefix . '.attendance.late-report') }}" class="btn btn-primary">
                            📊 Late Report
                        </a>
                    @endif
                   
                     @if (auth()->user()->isSuperAdmin()  || auth()->user()->isAdmin())
                        <button id="toggleShiftBtn" class="btn btn-primary " onclick="showShift()">Show</button>
                    @endif
                </div>

            </div>

            <div class="card-body" id="shiftTab" style="display:none;">
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Start Time</th>
                            <th>End Time</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($shiftTimes as $shift)
                            <tr>
                                <td>{{ $shift->name }}
                                </td>
                                <td>{{ \Carbon\Carbon::parse($shift->start_time)->format('h:i A') }}</td>
                                <td>{{ \Carbon\Carbon::parse($shift->end_time)->format('h:i A') }}</td>
                                <td>
                                    @if ($shift->status)
                                        <span class="badge badge-green">Active</span>
                                    @else
                                        <span class="badge badge-red">Inactive</span>
                                    @endif
                                </td>
                                <td>
                                    <!-- EDIT -->
                                    
                                     @if (auth()->user()->isSuperAdmin() || auth()->user()->isAdmin())
                                        <button class="btn btn-sm btn-primary"
                                            onclick="editShift({{ json_encode($shift) }})">
                                            Edit
                                        </button>
                                    @endif
                                </td>

                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>


    {{-- <div class="card" style="   overflow: visible;">
        <div class="card-hdr shift-time-box">
            <span class="card-hdr-title">Attendance Records ({{ $attendances->total() }})</span>
            
            @if ( auth()->user()->isSuperAdmin() || \App\Helpers\PermissionHelper::checkPermission('attendance', 'view'))
                <form method="GET" action="{{ route('admin.attendance.index') }}" class="attendance-record-box">

                 
                    @if (request('view') === 'month')
                        <input type="hidden" name="view" value="month">
                    @endif

                    <div class="attendace-filter-box">
                        <div>
                            <div class="custom-multi-select" style="position: relative;">
                                <button type="button" onclick="toggleDeptDropdown()" style="border:1.5px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px;background:white; width: 100%; text-align: left; display:flex; justify-content:space-between; align-items:center; min-width: 150px;">
                                    <span id="dept-select-text">All Departments</span>
                                    <span style="font-size:10px; color:var(--muted);">▼</span>
                                </button>
                                <div id="dept-dropdown" style="display:none; position:absolute; top:100%; left:0; width:100%; background:white; border:1px solid var(--border); border-radius:8px; box-shadow:0 4px 12px rgba(0,0,0,0.1); z-index:100; max-height:200px; overflow-y:auto; margin-top:4px; padding:8px;">
                                    @php
                                        $selectedDepts = request('department') ? (is_array(request('department')) ? request('department') : [request('department')]) : [];
                                    @endphp
                                    @foreach ($departments as $department)
                                        <label style="display:flex; align-items:center; gap:8px; padding:6px; cursor:pointer; font-size:13px; border-radius:4px; transition:background 0.2s; margin-bottom:2px;" onmouseover="this.style.background='#f3f4f6'" onmouseout="this.style.background='transparent'">
                                            <input style="width: 20px;" type="checkbox" name="department[]" value="{{ $department->id }}" {{ in_array($department->id, $selectedDepts) ? 'checked' : '' }} onchange="updateDeptText()">
                                            {{ $department->name }}
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div>
                            <input type="text" name="search" value="{{ request('search') }}"
                                placeholder="Search name / code">
                        </div>


                        <div>
                            <input type="date" id="from_date" name="from_date" value="{{ $fromDate }}">
                        </div>


                        <div>
                            @php
                               
                                $maxDate = \Carbon\Carbon::now()->endOfMonth()->format('Y-m-d');
                            @endphp

                           
                            <input type="date" id="to_date" name="to_date" value="{{ $toDate }}"
                                max="{{ $maxDate }}">

                            
                        </div>
                    </div>

                    <div class="filter-btn">
                        <button type="submit" name="view" value="table" class="btn btn-primary">Filter</button>

                     
                        <button type="submit" name="view" value="month" class="btn btn-yellow">Month</button>

                        <a href="{{ route('admin.attendance.index') }}" class="btn btn-outline">Reset</a>
                    </div>
                </form>

            @endif
        </div>
    </div> --}}

    {{-- ********calnder filter and month view************ --}}
     @php
    $isMonthView = request('view') === 'month';
    @endphp

    <div class="card" style="overflow: visible;">
        <div class="card-hdr shift-time-box">
            <span class="card-hdr-title">
                Attendance Records ({{ $attendances->total() }})
            </span>

            @if(auth()->user()->isSuperAdmin() || auth()->user()->isAdmin() || \App\Helpers\PermissionHelper::checkPermission('attendance', 'view'))

            <form method="GET"
                action="{{ route($routePrefix . '.attendance.index') }}"
                class="attendance-record-box">

                @if($isMonthView)
                    <input type="hidden" name="view" value="month">
                @endif
                <div class="attendace-filter-main-box">
                    <div class="attendace-filter-box">

                        {{-- Department --}}
                        <div>
                            <div class="custom-multi-select" style="position: relative;">
                                <button type="button"
                                        onclick="toggleDeptDropdown()"
                                        style="border:1.5px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px;background:white;width:100%;text-align:left;display:flex;justify-content:space-between;align-items:center;min-width:150px;">
                                    <span id="dept-select-text">All Departments</span>
                                    <span style="font-size:10px;color:var(--muted);">▼</span>
                                </button>

                                <div id="dept-dropdown"
                                    style="display:none;position:absolute;top:100%;left:0;width:100%;background:white;border:1px solid var(--border);border-radius:8px;box-shadow:0 4px 12px rgba(0,0,0,0.1);z-index:100;max-height:200px;overflow-y:auto;margin-top:4px;padding:8px;">

                                    @php
                                        $selectedDepts = request('department')
                                            ? (is_array(request('department'))
                                                ? request('department')
                                                : [request('department')])
                                            : [];
                                    @endphp

                                    @foreach($departments as $department)
                                        <label style="display:flex;align-items:center;gap:8px;padding:6px;cursor:pointer;font-size:13px;border-radius:4px;margin-bottom:2px;">
                                            <input style="width:20px;"
                                                type="checkbox"
                                                name="department[]"
                                                value="{{ $department->id }}"
                                                {{ in_array($department->id, $selectedDepts) ? 'checked' : '' }}
                                                onchange="updateDeptText()">

                                            {{ $department->name }}
                                        </label>
                                    @endforeach

                                </div>
                            </div>
                        </div>

                        {{-- Search --}}
                        <div>
                            <input type="text"
                                name="search"
                                value="{{ request('search') }}"
                                placeholder="Search name / code">
                        </div>

                        {{-- Status --}}
                        <div>
                            <select name="status">
                                <option value="">All Status</option>

                                <option value="present"
                                    {{ request('status') == 'present' ? 'selected' : '' }}>
                                    Present
                                </option>

                                <option value="absent"
                                    {{ request('status') == 'absent' ? 'selected' : '' }}>
                                    Absent
                                </option>

                                <option value="leave"
                                    {{ request('status') == 'leave' ? 'selected' : '' }}>
                                    Leave
                                </option>

                                <option value="half_day"
                                    {{ request('status') == 'half_day' ? 'selected' : '' }}>
                                    Half Day
                                </option>

                                <option value="week_off"
                                    {{ request('status') == 'week_off' ? 'selected' : '' }}>
                                    Week Off
                                </option>

                                <option value="holiday"
                                    {{ request('status') == 'holiday' ? 'selected' : '' }}>
                                    Holiday
                                </option>

                                <option value="compensate"
                                    {{ request('status') == 'compensate' ? 'selected' : '' }}>
                                    Compensate
                                </option>

                            </select>
                        </div>

                        @if($isMonthView)

                            {{-- Month --}}
                            <div>
                                <select name="month" id="month">
                                    @foreach(range(1,12) as $m)
                                        <option value="{{ $m }}"
                                            {{ request('month', now()->month) == $m ? 'selected' : '' }}>
                                            {{ \Carbon\Carbon::create()->month($m)->format('F') }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Year --}}
                            <div>
                                <select name="year" id="year">
                                    @foreach(range(now()->year - 2, now()->year) as $y)
                                        <option value="{{ $y }}"
                                            {{ request('year', now()->year) == $y ? 'selected' : '' }}>
                                            {{ $y }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Hidden Dates --}}
                            <input type="hidden" name="from_date" id="month_from_date">
                            <input type="hidden" name="to_date" id="month_to_date">

                        @else

                            {{-- From Date --}}
                            <div>
                                <input type="date"
                                    id="from_date"
                                    name="from_date"
                                    value="{{ $fromDate }}">
                            </div>

                            {{-- To Date --}}
                            <div>
                                @php
                                    $maxDate = \Carbon\Carbon::now()->endOfMonth()->format('Y-m-d');
                                @endphp

                                <input type="date"
                                    id="to_date"
                                    name="to_date"
                                    value="{{ $toDate }}"
                                    max="{{ $maxDate }}">
                            </div>

                        @endif

                    </div>

                    <div class="filter-btn">
                        <button type="submit"
                                name="view"
                                value="table"
                                class="btn btn-primary">
                            Filter
                        </button>

                        <button type="submit"
                                name="view"
                                value="month"
                                class="btn btn-yellow">
                            Month
                        </button>

                        <a href="{{ route($routePrefix . '.attendance.index') }}"
                        class="btn btn-outline">
                            Reset
                        </a>
                    </div>
                </div>
            </form>

            @endif
        </div>
    </div>

    @if($isMonthView)
        <script>
        function updateMonthDates() {

            let month = document.getElementById('month').value;
            let year = document.getElementById('year').value;

            let lastDay = new Date(year, month, 0).getDate();

            document.getElementById('month_from_date').value =
                year + '-' + String(month).padStart(2, '0') + '-01';

            document.getElementById('month_to_date').value =
                year + '-' + String(month).padStart(2, '0') + '-' + String(lastDay).padStart(2, '0');
        }

        updateMonthDates();

        document.getElementById('month').addEventListener('change', updateMonthDates);
        document.getElementById('year').addEventListener('change', updateMonthDates);
        </script>
        @endif
    {{-- ********calnder filter and month end************ --}}
    
    <div class="card-body">

        @if (!$isMonthView)

            <div class="tbl-wrap">
                {{-- NORMAL TABLE VIEW --}}
                <table class="att-table" id="attendances_table">
                    <thead>
                        <tr>
                            <th>Employee</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Clock In</th>
                            <th>Selfie</th>
                            <th>Clock Out</th>
                            <th>Break Sessions</th>
                            <th>Total Time</th>

                        </tr>
                    </thead>
                    <tbody>


                        {{-- @foreach ($employees as $emp)
                            @foreach ($period as $date) --}}

                        @foreach ($paginatedRows as $row)
                            @php
                                $emp = $row['employee'];
                                $date = $row['date'];
                                $att = $row['attendance'];

                                $shiftStartTime = $att?->shiftTime?->start_time
                                        ?? $emp?->shiftTime?->start_time;

                                $shiftEndTime = $att?->shiftTime?->end_time
                                    ?? $emp?->shiftTime?->end_time;
                                    

                                // $att = $emp->attendances->first(); // attendance for selected date
                                $att = $emp->attendances->first(function ($a) use ($date) {
                                    return \Carbon\Carbon::parse($a->date)->toDateString() === $date->toDateString();
                                });
                                $textcolor = '#000';
                                $bgcolor = '#fdeaea';
                                if ($att?->status === 'present') {
                                    $bgcolor = '#e6f7ee';
                                } elseif ($att?->status === 'absent' && $date->isSunday() === false) {
                                    $bgcolor = '#fdeaea';
                                } elseif ($att?->status === 'leave') {
                                    $bgcolor = '#fff8d6';
                                } elseif ($att?->status === 'half_day') {
                                    $bgcolor = '#ebf0ff';
                                } elseif ($att?->status === 'week_off' || $date->isSunday()) {
                                    $bgcolor = '#f8f2cd';
                                } elseif ($att?->status === 'holiday') {
                                    $bgcolor = '#fdeaea';
                                } elseif ($att?->status === 'compensate') {
                                    $bgcolor = '#e8dcdc';
                                }

                            @endphp

                            <tr style="background-color: {{ $bgcolor }}; color: {{ $textcolor }}">
                                <td>
                                    <div style="display:flex;align-items:center;gap:10px;">
                                        <span class="av">{{ $emp->initials ?? 'U' }}</span>
                                        <div>
                                            <div style="font-weight:600;">

                                                {{ $emp->full_name ?? 'Unknown' }}
                                            </div>
                                            <div style="font-size:11px;color:var(--muted);">
                                                {{ $emp->employee_code ?? '' }}</div>
                                            <div style="font-size:11px;color:var(--muted);">
                                                {{ $emp['department'] ?? '' }}</div>
                                        </div>
                                    </div>
                                </td>

                                <td data-label="Date">
                                    <div>
                                        {{ $date->format('d M Y') }}<br>
                                        @if ($emp->shiftTime)
                                            <span style="font-size:11px;color:var(--muted);">
                                                {{ \Carbon\Carbon::parse($shiftStartTime)->format('h:i A') }}
                                                -
                                                {{ \Carbon\Carbon::parse($shiftEndTime)->format('h:i A') }}
                                            </span>
                                        @else
                                            <span style="font-size:11px;color:red;">No Shift</span>
                                        @endif
                                    </div>
                                </td>

                                {{-- old code hai status change ab hum ajax se kar raahe hai 
                                
                                <td data-label="Status">
                                    @if ($att)
                                        {{-- @if (auth()->user()->isSuperAdmin()) --}
                                        @if (
                                                auth()->user()->isSuperAdmin() || auth()->user()->isAdmin() ||
                                              \App\Helpers\PermissionHelper::checkPermission('attendance', 'edit')
                                            )
                                            <form method="POST"
                                                action="{{ route($routePrefix . '.attendance.update-status', $att->id) }}"
                                                style="display:inline;">
                                                @csrf @method('PUT')
                                                <input type="hidden" name="employee_id" value="{{ $emp->id }}">
                                                <input type="hidden" name="date" value="{{ $date }}">

                                                <select name="status" onchange="this.form.submit()"
                                                    style="padding:4px 8px;border-radius:4px;border:1px solid var(--border);font-size:12px;cursor:pointer;">
                                                    <option value="present"
                                                        {{ $att->status === 'present' ? 'selected' : '' }}>Present
                                                    </option>
                                                    {{-- <option value="absent" {{ $att->status === 'absent' && $date->isSunday() === false ? 'selected' : '' }}>Absent</option> --}
                                                    <option value="absent"
                                                        {{ $att->status === 'absent' ? 'selected' : '' }}>Absent
                                                    </option>
                                                    <option value="leave"
                                                        {{ $att->status === 'leave' ? 'selected' : '' }}>On Leave
                                                    </option>
                                                    <option value="half_day"
                                                        {{ $att->status === 'half_day' ? 'selected' : '' }}>Half Day
                                                    </option>
                                                    {{-- <option value="week_off" {{ ($att->status === 'week_off' ||  $date->isSunday()) ? 'selected' : '' }}>Week Off</option> --}
                                                    <option value="week_off"
                                                        {{ $att->status === 'week_off' ? 'selected' : '' }}>Week Off
                                                    </option>
                                                    <option value="holiday"
                                                        {{ $att->status === 'holiday' ? 'selected' : '' }}>Holiday
                                                    </option>
                                                    <option value="compensate"
                                                        {{ $att->status === 'compensate' ? 'selected' : '' }}>
                                                        Compensate</option>
                                                </select>
                                            </form>
                                        @else
                                            @if ($att->status === 'present')
                                                <span class="badge badge-green">Present</span>
                                            @elseif($att->status === 'absent' && $date->isSunday() === false)
                                                <span class="badge badge-red">Absent</span>
                                            @elseif($att->status === 'leave')
                                                <span class="badge badge-orange">On Leave</span>
                                            @elseif($att->status === 'half_day')
                                                <span class="badge badge-blue">Half Day</span>
                                            @elseif($att->status === 'week_off' || $date->isSunday())
                                                <span class="badge badge-blue">Week Off</span>
                                            @elseif($att->status === 'holiday')
                                                <span class="badge badge-blue">Holiday</span>
                                            @elseif($att->status === 'compensate')
                                                <span class="badge badge-blue">Compensate</span>
                                            @else
                                                <span class="badge badge-yellow">{{ ucfirst($att->status) }}</span>
                                            @endif
                                        @endif
                                    @else
                                        {{-- @if (auth()->user()->isSuperAdmin()) --}
                                        @if (
                                                auth()->user()->isSuperAdmin() || auth()->user()->isAdmin()||
                                             \App\Helpers\PermissionHelper::checkPermission('attendance', 'add')
                                            )
                                            <form method="POST" action="{{ route($routePrefix . '.attendance.add-status') }}"
                                                style="display:inline;">
                                                @csrf
                                                <input type="hidden" name="employee_id" value="{{ $emp->id }}">
                                                <input type="hidden" name="date" value="{{ $date }}">
                                                <select name="status" onchange="this.form.submit()"
                                                    style="padding:4px 8px;border-radius:4px;border:1px solid var(--border);font-size:12px;cursor:pointer;">
                                                    <option value="present">Present</option>
                                                    <option value="absent"
                                                        {{ $date->isSunday() === false ? 'selected' : '' }}>Absent
                                                    </option>
                                                    <option value="leave">On Leave</option>
                                                    <option value="half_day">Half Day</option>
                                                    <option value="week_off" {{ $date->isSunday() ? 'selected' : '' }}>
                                                        Week Off</option>
                                                    <option value="holiday">Holiday</option>
                                                    <option value="compensate">Compensate</option>
                                                </select>
                                            </form>
                                        @endif
                                    @endif
                                </td> --}}


                                 <td data-label="Status">
                                    @if ($att)
                                      
                                        @if (
                                                auth()->user()->isSuperAdmin() || auth()->user()->isAdmin() ||
                                              \App\Helpers\PermissionHelper::checkPermission('attendance', 'edit')
                                            )
                                                  <input type="hidden" name="employee_id" value="{{ $emp->id }}">
                                                <input type="hidden" name="date" value="{{ $date }}">
                                                   <select 
                                                        class="attendance-status-change"
                                                        data-url="{{ route($routePrefix . '.attendance.update-status', $att->id) }}"
                                                        data-id="{{ $att->id }}"
                                                          data-employee="{{ $emp->id }}"
                                                         data-date="{{ $date }}"
                                                        style="padding:4px 8px;border-radius:4px;border:1px solid var(--border);font-size:12px;cursor:pointer;"
                                                    >
                                                    <option value="present"
                                                        {{ $att->status === 'present' ? 'selected' : '' }}>Present
                                                    </option>
                                                  
                                                    <option value="absent"
                                                        {{ $att->status === 'absent' ? 'selected' : '' }}>Absent
                                                    </option>
                                                    <option value="leave"
                                                        {{ $att->status === 'leave' ? 'selected' : '' }}>On Leave
                                                    </option>
                                                    <option value="half_day"
                                                        {{ $att->status === 'half_day' ? 'selected' : '' }}>Half Day
                                                    </option>
                                                  
                                                    <option value="week_off"
                                                        {{ $att->status === 'week_off' ? 'selected' : '' }}>Week Off
                                                    </option>
                                                    <option value="holiday"
                                                        {{ $att->status === 'holiday' ? 'selected' : '' }}>Holiday
                                                    </option>
                                                    <option value="compensate"
                                                        {{ $att->status === 'compensate' ? 'selected' : '' }}>
                                                        Compensate</option>
                                                </select>
                                            
                                        @else
                                            @if ($att->status === 'present')
                                                <span class="badge badge-green">Present</span>
                                            @elseif($att->status === 'absent' && $date->isSunday() === false)
                                                <span class="badge badge-red">Absent</span>
                                            @elseif($att->status === 'leave')
                                                <span class="badge badge-orange">On Leave</span>
                                            @elseif($att->status === 'half_day')
                                                <span class="badge badge-blue">Half Day</span>
                                            @elseif($att->status === 'week_off' || $date->isSunday())
                                                <span class="badge badge-blue">Week Off</span>
                                            @elseif($att->status === 'holiday')
                                                <span class="badge badge-blue">Holiday</span>
                                            @elseif($att->status === 'compensate')
                                                <span class="badge badge-blue">Compensate</span>
                                            @else
                                                <span class="badge badge-yellow">{{ ucfirst($att->status) }}</span>
                                            @endif
                                        @endif
                                    @else
                                      
                                        @if (
                                                auth()->user()->isSuperAdmin() || auth()->user()->isAdmin()||
                                             \App\Helpers\PermissionHelper::checkPermission('attendance', 'add')
                                            )
                                                <input type="hidden" name="employee_id" value="{{ $emp->id }}">
                                                <input type="hidden" name="date" value="{{ $date }}">
                                                    <select 
                                                        class="attendance-status-add"
                                                        data-url="{{ route($routePrefix . '.attendance.add-status') }}"
                                                        data-employee="{{ $emp->id }}"
                                                        data-date="{{ $date }}"
                                                        style="padding:4px 8px;border-radius:4px;border:1px solid var(--border);font-size:12px;cursor:pointer;"
                                                    >
                                                    <option value="present">Present</option>
                                                    <option value="absent"
                                                        {{ $date->isSunday() === false ? 'selected' : '' }}>Absent
                                                    </option>
                                                    <option value="leave">On Leave</option>
                                                    <option value="half_day">Half Day</option>
                                                    <option value="week_off" {{ $date->isSunday() ? 'selected' : '' }}>
                                                        Week Off</option>
                                                    <option value="holiday">Holiday</option>
                                                    <option value="compensate">Compensate</option>
                                                </select>
                                           
                                        @endif
                                    @endif
                                </td>

                                <td data-label="Clock In">
                                    <div>
                                        <b>{{ $att?->day_in?->format('h:i A') ?? '—' }}</b></br>
                                        @if (auth()->user()->isSuperAdmin() || auth()->user()->isAdmin())
                                            <span
                                                style="max-width:200px;white-space:normal;font-size:11px;">{{ $att?->clock_in_location ?? '' }}</span>
                                        @endif

                                        {{-- Late mark --}}

                                        {{-- @php
                                            $isLate = false;

                                            if (
                                                !empty($att) &&
                                                !empty($att->day_in) &&
                                                !empty($att->shift_time_id) &&
                                                optional($att->shiftTime)->start_time
                                            ) {
                                                $isLate =
                                                    $att->day_in->format('H:i') >
                                                    \Carbon\Carbon::parse(
                                                        optional($att->shiftTime)->start_time,
                                                    )->format('H:i');
                                            }
                                        @endphp --}}
                                        
                                        {{-- // *********is late statrt********** --}}

                                        @php 
                                        $isLate = false;
                                        if (
                                                !empty($att) &&
                                                !empty($att->day_in) &&
                                                !empty($att->shift_time_id) &&
                                                optional($att->shiftTime)->start_time
                                            ) {

                                                $loginTime = $att->day_in->format('H:i');
                                                $shiftTime = \Carbon\Carbon::parse(
                                                    optional($att->shiftTime)->start_time
                                                )->format('H:i');

                                                if ($att->status == 'half_day' && $loginTime >= '12:30') {
                                                    $isLate = $loginTime > '14:30';
                                                } else {
                                                    $isLate = $loginTime > $shiftTime;
                                                }
                                            }
                                            
                                        @endphp
                                    {{-- // ****************is late end**************  --}}

                                        @php
                                            $isHolidayOrSunday = false;

                                            if (!empty($att) && !empty($att->day_in)) {
                                                $attendanceDate = \Carbon\Carbon::parse($att->date); // Use date only

                                                $isHoliday = $holidays->contains(function ($holiday) use (
                                                    $attendanceDate,
                                                ) {
                                                    return $attendanceDate->between(
                                                        \Carbon\Carbon::parse($holiday->from_date)->startOfDay(),
                                                        \Carbon\Carbon::parse($holiday->to_date)->endOfDay(),
                                                    );
                                                });

                                                $isHolidayOrSunday = $attendanceDate->isSunday() || $isHoliday;
                                            }
                                        @endphp

                                        @if ($isLate && !$isHolidayOrSunday && $att->status !== 'holiday' && $att->status !== 'week_off')
                                            <span style="color:red; font-weight:bold;"
                                                title="Late entry: {{ $att->day_in->format('h:i A') }}">
                                                (Late)
                                            </span>
                                        @endif
                                    </div>
                                </td>


                                {{-- ✅ SELFIE COLUMN --}}
                                <td data-label="Selfie">
                                    @if ($att?->login_selfie)
                                        @php
                                            try {
                                                $selfieUrl = config('filesystems.disks.s3.bucket')
                                                    ? \Illuminate\Support\Facades\Storage::disk('s3')->url(
                                                        $att->login_selfie,
                                                    )
                                                    : \Illuminate\Support\Facades\Storage::url($att->login_selfie);
                                            } catch (\Exception $e) {
                                                $selfieUrl = null;
                                            }
                                        @endphp
                                        @if ($selfieUrl)
                                            <img src="{{ $selfieUrl }}"
                                                onclick="zoomSelfie('{{ $selfieUrl }}', '{{ $att->employee->full_name ?? '' }}', '{{ $att->day_in?->format('d M Y, h:i A') ?? '' }}')"
                                                title="Click to zoom"
                                                style="width:42px;height:42px;border-radius:50%;object-fit:cover;cursor:zoom-in;border:2px solid var(--green);box-shadow:0 2px 6px rgba(0,0,0,.15);transition:transform .2s;"
                                                onmouseover="this.style.transform='scale(1.15)'"
                                                onmouseout="this.style.transform='scale(1)'">
                                        @else
                                            <span style="color:var(--muted);font-size:11px;">—</span>
                                        @endif
                                    @else
                                        <span style="color:var(--muted);font-size:11px;">—</span>
                                    @endif
                                </td>

                                <td data-label="Clock Out">
                                    <div>
                                        <b>{{ $att?->day_out?->format('h:i A') ?? '—' }}</b></br>
                                        @if (auth()->user()->isSuperAdmin() || auth()->user()->isAdmin())
                                            <span
                                                style="max-width:200px;white-space:normal;font-size:11px;">{{ $att?->clock_out_location ?? '' }}</span>
                                        @endif
                                    </div>
                                </td>

                                <td data-label="Break Sessions">

                                    @if ($att?->breaks && $att->breaks->count() > 0)
                                        <div style="display:flex;flex-direction:column;gap:4px;">
                                            @foreach ($att->breaks as $break)
                                                <div style="font-size:12px;white-space:nowrap;">
                                                    {{ $break->break_start?->format('h:i:s A') ?? '—' }} -
                                                    {{ $break->break_end?->format('h:i:s A') ?? 'On Going' }}
                                                    @if ($break->break_end)
                                                        <span
                                                            style="color:var(--muted);font-size:11px;">({{ $break->formatted_duration }})</span>
                                                    @else
                                                        <span class="badge badge-orange" style="font-size:10px;">On
                                                            Break</span>
                                                    @endif
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        —
                                    @endif
                                </td>

                                <td data-label="Total Time">
                                   <div>
                                        <b>{{ $att?->break_time_formatted ?? '—' }}</b> <br>
                                        Break <br>
                                        <strong>{{ $att?->total_hours_formatted ?? '—' }}</strong><br>
                                        Working
                                    </div>
                                </td>
                            </tr>
                        @endforeach

                    </tbody>
                </table>
            </div>
            <div style="padding:14px 20px;">{{ $paginatedRows->links() }}</div>

        @endif
        {{-- *********cart view code start ************** --}}
        {{-- @if ($isMonthView)

      <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(270px,1fr));gap:15px;">

        @foreach ($employees as $emp)

          @php
              $present = 0; $absent = 0; $leave = 0; $half = 0; $holiday = 0; $weekoff = 0; $comp = 0;

              foreach($period as $date) {
                  $dateStr = $date->toDateString();
                  
                  // Check if there is an explicit attendance record
                  $att = $emp->attendances->first(function($a) use ($dateStr) {
                      return \Carbon\Carbon::parse($a->date)->toDateString() === $dateStr;
                  });

                  if ($att) {
                      $status = $att->status;
                      if ($status === 'present') $present++;
                      elseif ($status === 'absent') $absent++;
                      elseif ($status === 'leave') $leave++;
                      elseif ($status === 'half_day') $half++;
                      elseif ($status === 'holiday') $holiday++;
                      elseif ($status === 'week_off') $weekoff++;
                      elseif ($status === 'compensate') $comp++;
                  } else {
                      // No record - check for Holiday or Week Off
                      $isHoliday = $holidays->contains(function($h) use ($date) {
                          return $date->between($h->from_date, $h->to_date);
                      });

                      if ($isHoliday) {
                          $holiday++;
                      } elseif ($date->isSunday()) {
                          $weekoff++;
                      } elseif ($date->lte(now())) {
                          // Count as absent only if date is not in future
                          $absent++;
                      }
                  }
              }
          @endphp

        <div class="card" style="padding:15px;border-radius:10px;">
              
          <div style="font-weight:600">{{ $emp->full_name }}</div>
          <div style="font-size:12px;color:gray">{{ $emp->employee_code }}</div>

          <hr>
      

          @php $textcolor = '#000'; @endphp

          <div style="display:flex;flex-direction:column;gap:6px;font-size:13px;">

              <div style="display:flex;justify-content:space-between;background:#e6f7ee;padding:6px 10px;border-radius:6px;">
                  <span>Present </span>
                  <strong>{{ $present }}</strong>
              </div>

              <div style="display:flex;justify-content:space-between;background:#fdeaea;padding:6px 10px;border-radius:6px;">
                  <span>Absent</span>
                  <strong>{{ $absent }}</strong>
              </div>

              <div style="display:flex;justify-content:space-between;background:#fff8d6;padding:6px 10px;border-radius:6px;">
                  <span>Leave</span>
                  <strong>{{ $leave }}</strong>
              </div>

              <div style="display:flex;justify-content:space-between;background:#ebf0ff;padding:6px 10px;border-radius:6px;">
                  <span>Half Day</span>
                  <strong>{{ $half }}</strong>
              </div>

              <div style="display:flex;justify-content:space-between;background:#fdeaea;padding:6px 10px;border-radius:6px;">
                  <span>Holiday</span>
                  <strong>{{ $holiday }}</strong>
              </div>

              <div style="display:flex;justify-content:space-between;background:#f8f2cd;padding:6px 10px;border-radius:6px;">
                  <span>Week Off</span>
                  <strong>{{ $weekoff }}</strong>
              </div>

              <div style="display:flex;justify-content:space-between;background:#e8dcdc;padding:6px 10px;border-radius:6px;">
                  <span>Compensate</span>
                  <strong>{{ $comp }}</strong>
              </div>
          </div>
        </div>

        @endforeach

      </div>

      <div style="margin-top:20px;">
          {{ $employees->appends(request()->query())->links() }}
      </div>

    @endif --}}
        {{-- *********cart view code end ************** --}}

        {{-- *********calander  code start ************** --}}
        @include('admin.attendance.calendarAdmin')

        {{-- *********calander  code end ************** --}}
    </div>
    </div>

    {{-- Mark Attendance Modal --}}
    <div class="modal-overlay" id="markAttendanceModal">
        <div class="modal">
            <div class="modal-hdr">
                <h3>Mark Attendance</h3>
                <span class="modal-close" onclick="closeModal('markAttendanceModal')">&times;</span>
            </div>
            <form method="POST" action="{{ route($routePrefix . '.attendance.mark') }}">
                @csrf
                <div class="modal-body">
                    <div class="form-grid">
                        <x-employee-select name="employee_id" label="Employee" :selected="old('employee_id')" />
                        <div class="field">
                            <label class="lbl">Start Date</label>
                            <input type="date" name="start_date" required value="{{ date('Y-m-d') }}">
                        </div>
                        <div class="field">
                            <label class="lbl">End Date</label>
                            <input type="date" name="end_date" required value="{{ date('Y-m-d') }}">
                        </div>
                        <div class="field">
                            <label class="lbl">Status</label>
                            <select name="status" required>
                                <option value="present">Present</option>
                                <option value="absent">Absent</option>
                                <option value="leave">Leave</option>
                                <option value="holiday">Holiday</option>
                                <option value="half_day">Half Day</option>
                            </select>
                        </div>
                        <div class="field">
                            <label class="lbl">Day In (Optional)</label>
                            <input type="time" name="day_in" value="10:00">
                        </div>
                        <div class="field">
                            <label class="lbl">Day Out (Optional)</label>
                            <input type="time" name="day_out" value="19:00">
                        </div>
                        <div class="field span2">
                            <label class="lbl">Notes (Optional)</label>
                            <textarea name="notes" rows="2" placeholder="Any notes for this attendance record"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline"
                        onclick="closeModal('markAttendanceModal')">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Attendance</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Shift Time Modal --}}
    <div class="modal-overlay" id="shiftTimeModal">
        <div class="modal">
            <div class="modal-hdr">
                <h3>Shift Time</h3>
                <span class="modal-close" onclick="closeModal('shiftTimeModal')">&times;</span>
            </div>
            <form method="POST" action="{{ route('admin.shifttime') }}">
                @csrf
                <input type="hidden" name="id" id="shift_id">
                <div class="modal-body">
                    <div class="form-grid">

                        <div class="field">
                            <label class="lbl">Shift Name</label>
                            <input type="text" name="shift_name" required value=""
                                placeholder="enter shift name" required>
                        </div>
                        <div class="field">
                            <label class="lbl">Status</label>
                            <select name="status" id="shift_status" required>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>


                        <div class="field">
                            <label class="lbl">Start Time</label>
                            <input type="time" name="start_time" required value="{{ date('H:i') }}" required>
                        </div>

                        <div class="field">
                            <label class="lbl">End Time</label>
                            <input type="time" name="end_time" required value="{{ date('H:i') }}" required>
                        </div>



                        <div class="field span2">
                            <label class="lbl">Description</label>
                            <textarea name="description" rows="2" placeholder="description"></textarea>
                        </div>

                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline" onclick="closeModal('shiftTimeModal')">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save </button>
                </div>
            </form>
        </div>
    </div>


@endsection
@push('scripts')
    <script>
        function showShift() {
            var shiftDiv = document.getElementById('shiftTab');
            var btn = document.getElementById('toggleShiftBtn');

            if (shiftDiv.style.display === 'none' || shiftDiv.style.display === '') {
                shiftDiv.style.display = 'block';
                btn.innerText = 'Hide'; //  text change
            } else {
                shiftDiv.style.display = 'none';
                btn.innerText = 'Show'; // text change
            }
        }



        function editShift(shift) {
            openModal('shiftTimeModal');

            document.getElementById('shift_id').value = shift.id;
            document.querySelector('[name="shift_name"]').value = shift.name;
            // document.querySelector('[name="start_time"]').value = shift.start_time;
            // document.querySelector('[name="end_time"]').value = shift.end_time;
            document.querySelector('[name="start_time"]').value = shift.start_time.substring(0, 5);
            document.querySelector('[name="end_time"]').value = shift.end_time.substring(0, 5);
            //  FORCE SELECT FIX
            let statusValue = shift.status == 1 ? 'active' : 'inactive';

            let statusSelect = document.getElementById('shift_status');
            statusSelect.value = statusValue;

            // fallback (important)
            statusSelect.querySelectorAll('option').forEach(opt => {
                opt.selected = (opt.value === statusValue);
            });


            //  DESCRIPTION FIX
            document.querySelector('[name="description"]').value = shift.description ?? '';
        }

        document.getElementById('from_date').addEventListener('change', function() {
            let fromDate = this.value;
            let toDate = document.getElementById('to_date').value;

            if (toDate && fromDate > toDate) {
                document.getElementById('to_date').value = fromDate;
            }
        });

        // Multi-select dropdown logic for department
        function toggleDeptDropdown() {
            const dropdown = document.getElementById('dept-dropdown');
            dropdown.style.display = dropdown.style.display === 'none' ? 'block' : 'none';
        }

        function updateDeptText() {
            const checkboxes = document.querySelectorAll('#dept-dropdown input[type="checkbox"]:checked');
            const textElement = document.getElementById('dept-select-text');
            if (checkboxes.length === 0) {
                textElement.textContent = 'All Departments';
            } else if (checkboxes.length === 1) {
                textElement.textContent = checkboxes[0].parentNode.textContent.trim();
            } else {
                textElement.textContent = checkboxes.length + ' Selected';
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            updateDeptText();
        });

        // Close dropdowns when clicking outside
        document.addEventListener('click', function(event) {
            const deptDropdown = document.getElementById('dept-dropdown');
            
            if (deptDropdown) {
                const deptContainer = deptDropdown.closest('.custom-multi-select');
                if (deptContainer && !deptContainer.contains(event.target)) {
                    deptDropdown.style.display = 'none';
                }
            }
        });
    </script>

    {{-- ── Selfie Zoom Lightbox ──────────────────────────────── --}}
    <div id="selfieZoomModal" onclick="closeSelfieZoom()"
        style="display:none;position:fixed;inset:0;z-index:10000;
         background:rgba(0,0,0,0.88);backdrop-filter:blur(6px);
         justify-content:center;align-items:center;flex-direction:column;gap:14px;cursor:zoom-out;">

        <div style="text-align:center;" onclick="event.stopPropagation()">
            <img id="selfieZoomImg"
                style="max-width:min(480px,90vw);max-height:70vh;border-radius:16px;
             box-shadow:0 20px 60px rgba(0,0,0,.6);object-fit:contain;
             animation:selfieZoomIn .25s ease;">
            <div id="selfieZoomMeta" style="margin-top:12px;color:#fff;font-size:13px;opacity:.85;"></div>
            <button onclick="closeSelfieZoom()"
                style="margin-top:10px;padding:8px 22px;background:#fff;color:#333;
             border:none;border-radius:8px;cursor:pointer;font-size:13px;font-weight:600;">
                ✕ Close
            </button>
        </div>
    </div>

    <style>
        @keyframes selfieZoomIn {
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
        function zoomSelfie(url, name, time) {
            document.getElementById('selfieZoomImg').src = url;
            document.getElementById('selfieZoomMeta').textContent =
                (name ? '👤 ' + name : '') + (time ? '  •  🕐 ' + time : '');
            const modal = document.getElementById('selfieZoomModal');
            modal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }

        function closeSelfieZoom() {
            document.getElementById('selfieZoomModal').style.display = 'none';
            document.getElementById('selfieZoomImg').src = '';
            document.body.style.overflow = '';
        }

        // Close on Escape key
        document.addEventListener('keydown', e => {
            if (e.key === 'Escape') closeSelfieZoom();
        });
    </script>

 <script>

     document.addEventListener('DOMContentLoaded', function () {

        document.querySelectorAll('.attendance-status-change, .attendance-status-add').forEach(function(select){

         select.addEventListener('change', function(){

                let dropdown = this;
                let url = dropdown.dataset.url;
                let status = dropdown.value;

                let method = dropdown.classList.contains('attendance-status-add') 
                    ? 'POST' 
                    : 'PUT';

                dropdown.disabled = true;

                fetch(url, {
                    method: method,
                    headers: {
                        "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content,
                        "Accept": "application/json",
                        "Content-Type": "application/json"
                    },
                    body: JSON.stringify({
                        status: status,
                        employee_id: dropdown.dataset.employee,
                        date: dropdown.dataset.date
                    })
                })
                .then(response => response.json())
                .then(data => {

                    dropdown.disabled = false;


                    if(data.success){

                        // row color update
                        let row = dropdown.closest('tr');

                        if(status === 'present'){
                            row.style.backgroundColor = '#e6f7ee';
                        }
                        else if(status === 'absent'){
                            row.style.backgroundColor = '#fdeaea';
                        }
                        else if(status === 'leave'){
                            row.style.backgroundColor = '#fff8d6';
                        }
                        else if(status === 'half_day'){
                            row.style.backgroundColor = '#ebf0ff';
                        }
                        else if(status === 'week_off' || status === 'holiday'){
                            row.style.backgroundColor = '#f8f2cd';
                        }
                        else if(status === 'compensate'){
                            row.style.backgroundColor = '#e8dcdc';
                        }


                        showToast(data.message ?? 'Status updated');

                    }else{

                        alert(data.message ?? 'Something went wrong');

                    }

                })
                .catch(error=>{

                    dropdown.disabled = false;

                    alert('Unable to update attendance');

                    console.log(error);

                });


            });

        });

    });

    function showToast(message){

        let toast=document.createElement('div');

        toast.innerHTML=message;

        toast.style.position='fixed';
        toast.style.bottom='20px';
        toast.style.right='20px';
        toast.style.background='#198754';
        toast.style.color='#fff';
        toast.style.padding='10px 20px';
        toast.style.borderRadius='6px';
        toast.style.zIndex='99999';

        document.body.appendChild(toast);

        setTimeout(()=>{
            toast.remove();
        },2000);

    }
 </script>
@endpush


