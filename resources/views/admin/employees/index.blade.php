{{-- ══════════════════════════════════════════════════════ --}}
{{-- resources/views/admin/employees/index.blade.php      --}}
{{-- ══════════════════════════════════════════════════════ --}}
@extends('layouts.admin')
@section('title', 'Employees')
@section('page-title', 'Employee Master')
@section('page-sub', 'All Records')
<link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}">
@section('content')
    @php
        $routePrefix = request()->routeIs('staff.*') ? 'staff' : 'admin';
    @endphp
    <style>
        .content{
            overflow-y: auto;
        }
        .state-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 20px;
        }

        .alert-strip {
            display: inline-block;
        }


        /* search box styling */
        .search-box {
            display: flex;
            align-items: center;
            gap: 8px;
            background: white;
            border: 1.5px solid var(--border);
            border-radius: 8px;
            padding: 8px 12px;
        }

        .search-box input {
            border: none;
            outline: none;
            background: transparent;
            font-size: 13px;
            width: 100%;
        }

        .download-sample-box {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }

        .download-sample-box .btn {
            width: auto;
        }


        .tbl-wrap {
            width: 100%;
            overflow-x: auto;
            /* 992px+ pe scrollbar */
        }

        .emp-list-table {
            width: 100%;
            min-width: 900px;
            /* 992px+ pe horizontal scroll force */
            border-collapse: collapse;
        }

        .emp-filter-info {
            display: flex;
            align-items: start;
            gap: 10px;
            margin-bottom: 20px;
        }

        .emp-filter-inner {
            width: 100%;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
        }

        .emp-filter-btn {
            display: flex;
            gap: 10px;
        }

        /* alert */

        .alert {
            #position: relative;
            padding: 14px 18px;
            border-radius: 10px;
            margin-bottom: 16px;
            font-size: 14px;
            font-weight: 500;
            display: flex;

        }

        .alert-success {
            background: #ecfdf3;
            color: #027a48;
            border-color: #abefc6;
        }

        .alert-danger {
            background: #fef3f2;
            color: #b42318;
            border-color: #fecdca;
        }

        .alert-warning {
            background: #fffaeb;
            color: #b54708;
            border-color: #fedf89;
        }

        .alert-close {
            background: none;
            border: none;
            font-size: 18px;
            cursor: pointer;
            color: inherit;
            line-height: 1;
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

        .Offboarding-form {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .stat-val-text{
            font-size: 22px;
        }

        @media(max-width:1400px){
              .stat-val-text {
                font-size:  18px !important;
            }
        }

        @media (max-width: 991px) {
            .card {
                background: transparent;
                box-shadow: none;
            }

            .state-grid {
                grid-template-columns: repeat(2, 1fr);
            }


            .emp-filter-inner {
                grid-template-columns: repeat(2, 1fr);
            }

            .emp-list {
                text-align: right;
            }

            .tbl-wrap {
                overflow-x: unset;
            }

            .emp-list-table {
                min-width: unset;
                width: 100%;
            }

            .emp-list-table,
            thead,
            tbody,
            tr {
                display: block;
            }

            thead {
                display: none;
            }

            tbody tr {
                border: 1px solid #e5e7eb;
                border-radius: 10px;
                margin-bottom: 14px;
                padding: 12px;
                background: #fff;
            }

            tbody td {
                display: flex;
                align-items: center;
                justify-content: space-between;
                padding: 7px 4px;
                border-bottom: none;
                font-size: 13px;
                gap: 8px;
            }

            tbody td::before {
                content: attr(data-label);
                font-size: 11px;
                color: #6b7280;
                font-weight: 600;
                white-space: nowrap;
                flex-shrink: 0;
                text-align: start;
            }

            /* Pehla td (Employee info) - header style */
            tbody td:first-child {
                flex-direction: row;
                align-items: center;
                justify-content: flex-start;
                padding-bottom: 10px;
                margin-bottom: 4px;
                border-bottom: 1px solid #e5e7eb;
            }

            tbody td:first-child::before {
                display: none;
            }

            .emp-filter-info {
                flex-wrap: wrap;
            }

            .price-box {
                text-align: end;
            }
        }

        @media(max-width:767px) {
            .emp-filter-inner {
                width: 100%;
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width:575px) {
            .emp-filter-inner {
                grid-template-columns: repeat(1, 1fr);
            }

            .emp-filter-btn .btn {
                width: 50%;
                justify-content: center;
            }

            .emp-filter-btn {
                width: 100%;
            }

            .emplyee-filter-btn {
                flex-wrap: wrap;
                justify-content: end;
            }

            .state-grid {
                grid-template-columns: repeat(1, 1fr);
            }
        }
    </style>



    <div class="page-hdr">
        <div class="page-hdr-left">
            <h1>Employee Master</h1>
            <p>{{ $employees->total() }} employees on record</p>
        </div>

        <div class="page-hdr-right" style="display:flex;gap:8px; flex-wrap:wrap;">
             {{-- 🆕 NEW: Bank Details Button --}}
            

            @if (\App\Helpers\PermissionHelper::checkPermission('employees', 'export'))
                <a href="{{ route($routePrefix . '.employees.index') }}?export=1" class="btn btn-outline btn-sm">↓ Export</a>
            @endif
            @if (\App\Helpers\PermissionHelper::checkPermission('employees', 'add'))
                <a href="{{ route($routePrefix .'.employees.create') }}" class="btn btn-yellow">＋ Add Employee</a>
            @endif
            <a href="{{ route('staff-onboarding.tenantname', ['tenantname' => $tenantSlug]) }}"
            class="btn btn-yellow" target="_blank">
            On-boarding Link
            </a>
             
            @if (\App\Helpers\PermissionHelper::checkPermission('offboarding', 'add'))
                <button class="btn btn-yellow" onclick="openModal('initiateOffboardingModal')">+ Initiate Off-boarding</button>
            @endif
        </div>
    </div>

    <div class="alert-strip warn">
        📌 Since your team has been working 1+ year, use <strong style="display: inline-block; white-space:nowrap;">"Date of
            Joining"</strong> accurately when adding existing employees to maintain correct records and tenure calculations.
    </div>



    {{-- Success Message --}}
    @if (session('success'))
        <div class="alert alert-success">
            <span>✅ {{ session('success') }}</span>
            <button type="button" class="alert-close" onclick="this.parentElement.remove()">×</button>
        </div>
    @endif

    {{-- Error Message --}}
    @if (session('error'))
        <div class="alert alert-danger">
            <span>❌ {{ session('error') }}</span>
            <button type="button" class="alert-close" onclick="this.parentElement.remove()">×</button>
        </div>
    @endif

    {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="alert alert-warning">
            <button type="button" class="alert-close" onclick="this.parentElement.remove()">×</button>

            <ul style="margin:0;padding-left:18px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    {{-- Search & Filter --}}
    <form method="GET" action="{{ route($routePrefix . '.employees.index') }}" class="emp-filter-box">
        <div class="emp-filter-info">
            <div class="emp-filter-inner">
                <div
                    style="display:flex;align-items:center;gap:8px;background:white;border:1.5px solid var(--border);border-radius:8px;padding:0px 12px;flex:1;;">
                    <span style="color:var(--muted);">🔍</span>
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Search by name, ID, designation…"
                        style="border:none;outline:none;background:transparent;font-size:13px;width:100%;">
                </div>
                <div class="custom-multi-select" style="position: relative;">
                    <button type="button" onclick="toggleDeptDropdown()"
                        style="border:1.5px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px;background:white; width: 100%; text-align: left; display:flex; justify-content:space-between; align-items:center; min-width: 150px;">
                        <span id="dept-select-text">All Departments</span>
                        <span style="font-size:10px; color:var(--muted);">▼</span>
                    </button>
                    <div id="dept-dropdown"
                        style="display:none; position:absolute; top:100%; left:0; width:100%; background:white; border:1px solid var(--border); border-radius:8px; box-shadow:0 4px 12px rgba(0,0,0,0.1); z-index:100; max-height:200px; overflow-y:auto; margin-top:4px; padding:8px;">
                        @php
                            $selectedDepts = request('department')
                                ? (is_array(request('department'))
                                    ? request('department')
                                    : [request('department')])
                                : [];
                        @endphp
                        @foreach ($departments as $dept)
                            <label
                                style="display:flex; align-items:center; gap:8px; padding:6px; cursor:pointer; font-size:13px; border-radius:4px; transition:background 0.2s; margin-bottom:2px;"
                                onmouseover="this.style.background='#f3f4f6'"
                                onmouseout="this.style.background='transparent'">
                                <input style="    width: 20px;" type="checkbox" name="department[]"
                                    value="{{ $dept }}" {{ in_array($dept, $selectedDepts) ? 'checked' : '' }}
                                    onchange="updateDeptText()">
                                {{ $dept }}
                            </label>
                        @endforeach
                    </div>
                </div>
                <div class="custom-multi-select" style="position: relative;">
                    <button type="button" onclick="toggleStatusDropdown()"
                        style="border:1.5px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px;background:white; width: 100%; text-align: left; display:flex; justify-content:space-between; align-items:center; min-width: 150px;">
                        <span id="status-select-text">All Statuses</span>
                        <span style="font-size:10px; color:var(--muted);">▼</span>
                    </button>
                    <div id="status-dropdown"
                        style="display:none; position:absolute; top:100%; left:0; width:100%; background:white; border:1px solid var(--border); border-radius:8px; box-shadow:0 4px 12px rgba(0,0,0,0.1); z-index:100; max-height:200px; overflow-y:auto; margin-top:4px; padding:8px;">
                        @php
                            $selectedStatuses = request('status')
                                ? (is_array(request('status'))
                                    ? request('status')
                                    : [request('status')])
                                : [];
                        @endphp
                        @foreach (['upcoming' => 'Upcoming', 'active' => 'Active', 'probation' => 'Probation', 'notice_period' => 'Notice Period', 'exited' => 'Exited'] as $val => $label)
                            <label
                                style="display:flex; align-items:center; gap:8px; padding:6px; cursor:pointer; font-size:13px; border-radius:4px; transition:background 0.2s; margin-bottom:2px;"
                                onmouseover="this.style.background='#f3f4f6'"
                                onmouseout="this.style.background='transparent'">
                                <input style="width:20px;" type="checkbox" name="status[]" value="{{ $val }}"
                                    {{ in_array($val, $selectedStatuses) ? 'checked' : '' }} onchange="updateStatusText()">
                                {{ $label }}
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>
               @php
                    $routePrefix = request()->routeIs('staff.*') ? 'staff' : 'admin';
                @endphp

            <div class="emp-filter-btn">
                <button type="submit" class="btn btn-primary">Filter</button>
                <a href="{{ route("$routePrefix.employees.index") }}" class="btn btn-outline">
                    Reset
                </a>
            </div>
        </div>

        <div class="download-sample-box">
            @if (\App\Helpers\PermissionHelper::checkPermission('employees', 'import'))
                <button type="button" class="btn btn-outline" onclick="openModal()">Upload Excel</button>
            @endif
            @if (\App\Helpers\PermissionHelper::checkPermission('employees', 'export'))
                <a href="{{ route("$routePrefix.employees.sample") }}" class="btn btn-primary">
                    Download Sample
                </a>
            @endif
        </div>
    </form>



    {{-- ********payroll cart show*************** --}}
    @php
        function formatCurrency($amount)
        {
            return floor($amount) == $amount
                ? number_format($amount, 0)
                : number_format($amount, 2);
        }
    @endphp

    <div class="state-grid">
        <div class="stat-card">
            <div style="position:absolute;top:16px;right:16px;font-size:22px;opacity:0.15;"></div>
            <div class="stat-label">Last Month Employees</div>
            <div class="stat-val stat-val-text">{{ $lastMonthPayrollSummary['employee_count'] ?? '0' }}</div>
            <div class="stat-sub"> {{ $lastMonthPayrollSummary['month_name'] ?? '-' }}</div>
        </div>
        <div class="stat-card red">
            <div style="position:absolute;top:16px;right:16px;font-size:22px;opacity:0.15;"></div>
            <div class="stat-label">Gross Salary</div>
            <div class="stat-val stat-val-text" style="color:var(--red);">
                ₹{{ formatCurrency($lastMonthPayrollSummary['total_gross_salary'] ?? 0) }}</div>
            <div class="stat-sub">Last Month Payroll</div>
        </div>
        <div class="stat-card green">
            <div style="position:absolute;top:16px;right:16px;font-size:22px;opacity:0.15;"></div>
            <div class="stat-label">Net Salary</div>
            <div class="stat-val stat-val-text" style="color:var(--green);">
                ₹{{ formatCurrency($lastMonthPayrollSummary['total_net_salary'] ?? 0) }}</div>
            <div class="stat-sub">Last Month Payroll</div>
        </div>

        <div class="stat-card blue">
            <div style="position:absolute;top:16px;right:16px;font-size:22px;opacity:0.15;"></div>
            <div class="stat-label">Total Salary</div>
            <div class="stat-val stat-val-text" style="color:var(--blue);">
                ₹{{ formatCurrency($total_employee_salary ?? 0) }}</div>
            <div class="stat-sub">Employees (Except Upcoming & Exited)</div>
        </div>

    </div>


  @include('admin.employees.tab-employee')
    {{-- ******************************* --}}

    <div class="card">
        <div class="tbl-wrap">
            <table class="emp-list-table">
                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Employee ID</th>
                        <th>Designation</th>
                        <!-- <th>Department</th> -->
                        <th>Joining Date / Shift Time</th>
                        <th>Status</th>
                        <!-- <th>Compliance</th> -->
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($employees as $emp)
                        <tr id="emp-row-{{ $emp->id }}">
                            <td>
                                <div style="display:flex;align-items:center;gap:10px; font-size:11px;color:var(--muted);">
                                    <div class="av" style="font-size:12px;">{{ $emp->initials }}</div>
                                    <div>
                                        <div style="font-weight:600;font-size:13px; color:#000;">{{ $emp->full_name }}</div>
                                        <div style="font-size:12px;">{{ $emp->email }}</div>
                                        <div style=" margin:5px 0; display: inline-block;">
                                               Department:  
                                        <span
                                            style="background:var(--g2);color:var(--muted);font-size:10px;font-weight:700;padding:2px 7px;border-radius:4px;text-transform:uppercase;">
                                            {{ Str::words($emp->department, 1, '') }}
                                        </span>
                                    </div>

                                    <div data-label="Compliance" style="font-size:11px;color:var(--muted);">
                                        Compliance: 
                                @if ($emp->compliance)
                                    @php $score = $emp->compliance->score; @endphp
                                    <span
                                        class="badge {{ $score >= 80 ? 'badge-green' : ($score >= 50 ? 'badge-orange' : 'badge-red') }}">
                                        {{ $score }}%
                                    </span>
                                @else
                                    <span class="badge badge-red">Not set</span>
                                @endif
                            </div>
                                    </div>
                                </div>
                            </td>
                            <td data-label="Employee ID" style="font-family:monospace;font-size:11.5px; ">
                                <div class="emp-list">
                                    {{ $emp->employee_code ?? '—' }}

                                    <div style="font-size:10px;margin-top:3px; display: block;">
                                        <strong style="font-size:11px;color:var(--muted);">Employee login :</strong>
                                        @php
                                            $admin = $emp->adminUser;
                                        @endphp

                                        @if ($admin && $admin->login_method === 'otp')
                                            <span style="color:green;font-weight:600;">Active</span>
                                        @else
                                            <span style="color:red;font-weight:600;">Inactive</span>
                                        @endif
                                    </div>
                                    <div class="field" style="width: 170px; margin-top:5px;">
                                        {{-- class aur data-employee-id add kiya hai --}}
                                        <select name="shift_time_id" class="form-control shift-time-select" data-employee-id="{{ $emp->id }}" required>
                                            <option value="">Select</option>
                                            @foreach($shiftTimes as $shift)
                                                <option value="{{ $shift->id }}"
                                                    {{ old('shift_time_id', $emp->shift_time_id ?? '') == $shift->id ? 'selected' : '' }}>
                                                    {{ \Carbon\Carbon::parse($shift->start_time)->format('h:i A') }} to {{ \Carbon\Carbon::parse($shift->end_time)->format('h:i A') }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                </div>
                            </td>
                            <td data-label="Designation" style="font-size:12.5px; text-align: center;">
                                <div class="designation-box">
                                    <div class="emp-list">
                                        <p style="margin-bottom:5px;">{{ $emp->position }}</p>
                                        @if (\App\Helpers\PermissionHelper::checkPermission('employees', 'view'))
                                            <a href="{{ route('admin.employees.offer.letter', $emp->id) }}"
                                                class="badge badge-blue">Offer Letter</a>
                                        @endif
                                    </div>
                                    <div class="price-box" style="font-size:11px; font-weight:bold; margin-top: 5px;">
                                     ₹  {{ $emp->gross_salary }}
                                    </div>
                                </div>
                            </td>
                            <!-- <td data-label="Department">
                                <span
                                    style="background:var(--g2);color:var(--muted);font-size:10px;font-weight:700;padding:2px 7px;border-radius:4px;text-transform:uppercase;">
                                    {{ Str::words($emp->department, 1, '') }}
                                </span>
                            </td> -->
                            <td data-label="Joining / Shift" style="font-size:12px;">
                                <div class="emp-list">
                                    {{ $emp->date_of_joining?->format('d M Y') }}
                                    <div style="font-size:10px;color:var(--muted);">{{ $emp->tenure }}</div>
                                    <br>
                                    @foreach ($shiftTimes as $shift)
                                        @if ($emp->shift_time_id == $shift->id)
                                            {{ \Carbon\Carbon::parse($shift->start_time)->format('h:i A') }} to
                                            {{ \Carbon\Carbon::parse($shift->end_time)->format('h:i A') }}
                                        @endif
                                    @endforeach
                                </div>
                            </td>
                            <td data-label="Status">
                                <div>
                                    @php
                                        $statusMap = [
                                            'upcoming' => 'badge-yellow',
                                            'active' => 'badge-green',
                                            'probation' => 'badge-blue',
                                            'notice_period' => 'badge-orange',
                                            'exited' => 'badge-gray',
                                        ];
                                    @endphp
                                    <span
                                        class="badge {{ $statusMap[$emp->status] ?? 'badge-gray' }}">{{ ucfirst(str_replace('_', ' ', $emp->status)) }}</span>
                                    @if ($emp->status === 'upcoming' && \App\Helpers\PermissionHelper::checkPermission('employees', 'edit'))
                                        <br><button type="button" class="btn btn-outline btn-xs" style="margin-top: 5px;"
                                            onclick='confirmJoinedToProbation({{ $emp->id }}, @json($emp->full_name), @json($emp->employee_code), @json(optional($emp->date_of_joining)->format('Y-m-d')))'>
                                            Join Now
                                        </button>
                                    @endif
                                </div>
                                   @if(auth()->user()->isAdmin() || auth()->user()->role_id == 1)
                                        <a href="{{ route('admin.employees.salary.history', $emp->id) }}" class="btn btn-sm btn-outline-primary">
                                            Salary History
                                        </a>
                                     @endif
                            </td>
                            <!-- <td data-label="Compliance">
                                @if ($emp->compliance)
                                    @php $score = $emp->compliance->score; @endphp
                                    <span
                                        class="badge {{ $score >= 80 ? 'badge-green' : ($score >= 50 ? 'badge-orange' : 'badge-red') }}">
                                        {{ $score }}%
                                    </span>
                                @else
                                    <span class="badge badge-red">Not set</span>
                                @endif


                            </td> -->
                            <td data-label="Actions">
                                <div class="emplyee-filter-btn" style="display:flex;gap:4px;">
                                    @if (\App\Helpers\PermissionHelper::checkPermission('employees', 'view'))
                                        <a href="{{ route($routePrefix . '.employees.show', $emp) }}"
                                            class="btn btn-outline btn-xs">View</a>
                                    @endif
                                    @if (\App\Helpers\PermissionHelper::checkPermission('employees', 'edit'))
                                        <a href="{{ route($routePrefix . '.employees.edit', $emp) }}"
                                            class="btn btn-outline btn-xs">Edit</a>
                                        {{-- Button --}}

                                        <!-- Button -->
                                        <button type="button" class="btn btn-outline btn-xs appraisalBtn"
                                            onclick='openModalAprisal(@json($emp))'>
                                            Appraisal
                                        </button>
                                    @endif


                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" style="text-align:center;padding:40px;color:var(--muted);">No employees
                                found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div style="padding:14px 20px;">{{ $employees->withQueryString()->links() }}</div>
    </div>


    {{-- Run Payroll Modal --}}
    <div class="modal-overlay" id="employeeExcelModal" style="z-index:9999">
        <div class="modal">
            <div class="modal-hdr">
                <h3>Upload Employee</h3>
                <span class="modal-close" onclick="closeModal('employeeExcelModal')">&times;</span>
            </div>
            <form action="{{ route($routePrefix . '.employees.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="form-grid upload-employee-img">
                        <div class="field">
                            <label class="lbl">Upload Employee Excel</label>

                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <input type="file" name="file" required class="form-control">
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline"
                        onclick="closeModal('employeeExcelModal')">Cancel</button>
                    <button type="submit" class="btn btn-primary">Upload</button>
                </div>
            </form>
        </div>
    </div>
    </div>

    {{-- *********aprasail  code start ************** --}}
    {{-- ********* Appraisal Modal Start ************** --}}
    @include('admin.employees.appraisal')

    {{-- *********aprasail  code end ************** --}}

    @include('admin.component-modal.initiate_offboarding')



@endsection


@push('scripts')
    <!-- jQuery -->
    {{-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        function toggleDeptDropdown() {
            const dropdown = document.getElementById('dept-dropdown');
            dropdown.style.display = dropdown.style.display === 'none' ? 'block' : 'none';
        }

        function toggleStatusDropdown() {
            const dropdown = document.getElementById('status-dropdown');
            dropdown.style.display = dropdown.style.display === 'none' ? 'block' : 'none';
        }

        function updateStatusText() {
            const checkboxes = document.querySelectorAll('#status-dropdown input[type="checkbox"]:checked');
            const textElement = document.getElementById('status-select-text');
            if (checkboxes.length === 0) {
                textElement.textContent = 'All Statuses';
            } else if (checkboxes.length === 1) {
                textElement.textContent = checkboxes[0].value;
            } else {
                textElement.textContent = checkboxes.length + ' Selected';
            }
        }

        function updateDeptText() {
            const checkboxes = document.querySelectorAll('#dept-dropdown input[type="checkbox"]:checked');
            const textElement = document.getElementById('dept-select-text');
            if (checkboxes.length === 0) {
                textElement.textContent = 'All Departments';
            } else if (checkboxes.length === 1) {
                textElement.textContent = checkboxes[0].value;
            } else {
                textElement.textContent = checkboxes.length + ' Selected';
            }
        }

        document.addEventListener('DOMContentLoaded', updateDeptText);

        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            const deptDropdown = document.getElementById('dept-dropdown');
            const statusDropdown = document.getElementById('status-dropdown');

            if (deptDropdown) {
                const deptContainer = deptDropdown.closest('.custom-multi-select');
                if (deptContainer && !deptContainer.contains(event.target)) {
                    deptDropdown.style.display = 'none';
                }
            }

            if (statusDropdown) {
                const statusContainer = statusDropdown.closest('.custom-multi-select');
                if (statusContainer && !statusContainer.contains(event.target)) {
                    statusDropdown.style.display = 'none';
                }
            }
        });

        function toggleMenu(id) {
            const menu = document.getElementById(id);
            const allMenus = document.querySelectorAll('.dropdown-menu');

            allMenus.forEach(m => {
                if (m.id !== id) m.style.display = 'none';
            });

            menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
        }

        document.addEventListener('click', function(event) {
            if (!event.target.closest('.dropdown')) {
                document.querySelectorAll('.dropdown-menu').forEach(m => m.style.display = 'none');
            }
        });
    </script>

    <script>
        const probationRoute = "{{ url('/admin/employees/:id/set-probation') }}";

        function confirmJoinedToProbation(employeeId, employeeName, employeeCode, currentJoinDate) {
            const defaultDate = currentJoinDate || new Date().toISOString().slice(0, 10);
            Swal.fire({
                title: 'Move employee to probation?',
                html: `
                    <p style="margin-bottom: 16px;">${employeeName} (${employeeCode}) will be moved from Upcoming to Probation.</p>
                    <label for="joinDateInput" style="display:block; text-align:left; margin-bottom:8px; font-weight:600;">Join Date</label>
                    <input id="joinDateInput" type="date" class="swal2-input" value="${defaultDate}" style="width:auto; margin:0 auto; max-width:250px;">`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Yes, save and move',
                cancelButtonText: 'Cancel',
                didOpen: () => {
                    const input = document.getElementById('joinDateInput');

                    validateJoinDate();

                    input.addEventListener('change', validateJoinDate);
                    input.addEventListener('input', validateJoinDate);
                },
                preConfirm: () => {
                    const joinDate = document.getElementById('joinDateInput').value;
                    if (!joinDate) {
                        Swal.showValidationMessage('Please select a join date');
                    }
                    return joinDate;
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    setJoinedEmployeeToProbation(employeeId, result.value);
                }
            });
        }

        function validateJoinDate() {
            const input = document.getElementById('joinDateInput');
            const confirmBtn = Swal.getConfirmButton();

            if (!input || !confirmBtn) return;

            const today = new Date().toISOString().slice(0, 10);
            confirmBtn.disabled = !input.value || input.value > today;
        }

        

        async function setJoinedEmployeeToProbation(employeeId, joinDate) {
            const url = probationRoute.replace(':id', employeeId);

            try {
                const response = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute(
                            'content'),
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        join_date: joinDate,
                    }),
                });

                const result = await response.json();

                if (response.ok && result.success) {
                    await Swal.fire('Moved to probation', result.message, 'success');
                    window.location.reload();
                } else {
                    Swal.fire('Failed', result.message || 'Unable to change status.', 'error');
                }
            } catch (error) {
                console.error(error);
                Swal.fire('Error', 'Network error. Please try again.', 'error');
            }
        }

        function openModal(modalId = 'employeeExcelModal') {
            document.getElementById(modalId).style.display = 'flex';
        }

        function closeModal(id) {
            document.getElementById(id).style.display = 'none';
        }

        function openModalAprisal(emp) {
            // Open Modal
            document.getElementById('appraisalModal').style.display = 'flex';

            // Form
            let form = document.getElementById('appraisalForm');

            // Fill Data
            form.querySelector('[name="employee_id"]').value = emp.id || '';

            form.querySelector('[name="employee_code"]').value =
                emp.employee_code || '';

            form.querySelector('[name="department_id"]').value =
                emp.department || '';

            form.querySelector('[name="current_salary"]').value =
                emp.gross_salary || '';

            form.querySelector('[name="new_salary"]').value =
                emp.gross_salary || '';

            // Title
            document.getElementById('appraisalEmployeeTitle').innerHTML =
                'Employee Appraisal - ' + (emp.full_name || emp.name || 'Employee');
        }






        $(document).ready(function() {
            let modal = new bootstrap.Modal(document.getElementById('employeeExcelModal'));
            modal.hide();
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.ajax({
                url: "{{ route('admin.employees.auto_update_employee') }}",
                type: "POST",
                success: function(res) {

                    console.log(res.message);

                },
                error: function(xhr) {
                    console.log(xhr.responseText);
                }
            });
        });
    </script>
    <script>
        // Shift Time Update via AJAX on Change
        $(document).on('change', '.shift-time-select', function() {
            var $select = $(this);
            var employeeId = $select.data('employee-id');
            var shiftTimeId = $select.val();

            // Request ke dauran select box ko disable kar dein (double click rokne ke liye)
            $select.prop('disabled', true);

            $.ajax({
                url: "{{ route('admin.employees.updateShiftTime') }}", // Backend route
                type: "POST",
                data: {
                    employee_id: employeeId,
                    shift_time_id: shiftTimeId
                },
                success: function(response) {
                    if(response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Updated!',
                            text: response.message || 'Shift time updated successfully.',
                            toast: true,
                            position: 'top-end',
                            showConfirmButton: false,
                            timer: 2000
                        });
                    } else {
                        Swal.fire('Error', response.message || 'Failed to update.', 'error');
                    }
                },
                error: function(xhr) {
                    Swal.fire('Error', 'Something went wrong! Please try again.', 'error');
                    console.error(xhr.responseText);
                },
                complete: function() {
                    // Request complete hone ke baad select box ko wapas enable kar dein
                    $select.prop('disabled', false);
                }
            });
        });
    </script>
@endpush
