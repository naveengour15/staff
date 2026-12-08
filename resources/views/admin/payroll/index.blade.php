@extends('layouts.admin')

@section('title', 'Payroll Management')
@section('page-title', 'Payroll Management')
@section('page-sub', 'Process and manage employee salaries')
<link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}">
@section('content')

    <style>
        .payroll-filter-box {
            width: 100%;
            display: flex;
            align-items: end;
            gap: 10px;
        }

        .payroll-filter-info {
            width: 100%;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
        }

        .payroll-filter-btn {
            display: flex;
            gap: 10px;
        }

        .travel-claim-table {
            width: 100%;
            overflow-x: auto;
        }

        .travel-claim-wrapper {
            width: 100%;
            min-width: 1200px;
            border-collapse: collapse;
        }

        .travel-claim-wrapper th,
        .travel-claim-wrapper td {
            padding: 12px 14px;
            vertical-align: middle;
            white-space: nowrap;
        }

        .payRole-table-box {
            width: 100%;
            overflow-x: auto;
        }

        /* ===============================
                                                                                                                                                                                                                                                        TABLE BASE STYLE
                                                                                                                                                                                                                                                      ================================ */
        .payRole-table {
            min-width: 1200px;
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .payRole-table th,
        .payRole-table td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid var(--border);
        }

        /* ACTION BUTTONS */
        .payRoll-action {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .fnf-records-table-box {
            overflow-x: auto;
            width: 100%;
        }

        .fnf-records-table-wrapper {
            min-width: 1100px;
            /* apne columns ke hisab se adjust kar lo */
            width: 100%;
        }

        @media(max-width:1199px) {
            .payroll-filter-info {
                grid-template-columns: repeat(2, 1fr);
            }

            .payroll-filter-box {
                flex-wrap: wrap;
                justify-content: end;
            }
        }


        @media (min-width: 991px) {
            .payRole-table {
                display: table;
            }

            .payRole-table thead {
                display: table-header-group;
            }

            .payRole-table tbody {
                display: table-row-group;
            }

            .payRole-table tr {
                display: table-row;
            }

            .payRole-table th,
            .payRole-table td {
                display: table-cell;
            }

            .payRole-table td[data-label="Days"] {
                flex-direction: column;
                align-items: flex-start;
            }

        }

        @media (max-width:991px) {

            .travel-claim-table {
                overflow: visible;
            }

            .travel-claim-wrapper,
            .travel-claim-wrapper thead,
            .travel-claim-wrapper tbody,
            .travel-claim-wrapper tr,
            .travel-claim-wrapper td {
                display: block;
                width: 100%;
            }

            .travel-claim-wrapper {
                min-width: 100%;
            }

            /* hide heading */
            .travel-claim-wrapper thead {
                display: none;
            }

            /* card */
            .travel-claim-wrapper tbody tr {
                background: #fff;
                border: 1px solid #e5e7eb;
                border-radius: 14px;
                padding: 14px;
                margin-bottom: 16px;
                box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            }

            /* rows */
            .travel-claim-wrapper tbody td {
                display: flex;
                justify-content: space-between;
                align-items: center;
                gap: 12px;
                padding: 10px 0;
                border: none;
                border-bottom: 1px solid #f1f1f1;
                white-space: normal;
                text-align: right;
            }

            .travel-claim-wrapper tbody td:last-child {
                border-bottom: none;
                padding-bottom: 0;
            }

            /* labels */
            .travel-claim-wrapper tbody td::before {
                font-size: 13px;
                font-weight: 600;
                color: #6b7280;
                text-align: left;
            }

            .travel-claim-wrapper tbody td:nth-child(1)::before {
                content: "Employee";
            }

            .travel-claim-wrapper tbody td:nth-child(2)::before {
                content: "Images";
            }

            .travel-claim-wrapper tbody td:nth-child(3)::before {
                content: "Mode";
            }

            .travel-claim-wrapper tbody td:nth-child(4)::before {
                content: "Purpose";
            }

            .travel-claim-wrapper tbody td:nth-child(5)::before {
                content: "Amount";
            }

            .travel-claim-wrapper tbody td:nth-child(6)::before {
                content: "Approved Amount";
            }

            .travel-claim-wrapper tbody td:nth-child(7)::before {
                content: "Paid";
            }

            .travel-claim-wrapper tbody td:nth-child(8)::before {
                content: "Pending";
            }

            .travel-claim-wrapper tbody td:nth-child(9)::before {
                content: "Note";
            }

            .travel-claim-wrapper tbody td:nth-child(10)::before {
                content: "Status";
            }

            .travel-claim-wrapper tbody td:nth-child(11)::before {
                content: "Actions";
            }

            /* employee section top */
            .travel-claim-wrapper tbody td:first-child {
                display: block;
                text-align: left;
                border-bottom: 1px dashed #ddd;
                padding-bottom: 14px;
                margin-bottom: 10px;
            }

            .travel-claim-wrapper tbody td:first-child::before {
                display: none;
            }

            /* actions */
            .payRoll-action {
                display: flex;
                justify-content: flex-end;
                gap: 8px;
                flex-wrap: wrap;
            }

            .payRoll-action .btn {
                min-width: 110px;
            }

            /* reports css  */

            .fnf-records-table-box {
                overflow-x: hidden !important;
            }

            .fnf-records-table-wrapper,
            .fnf-records-table-wrapper thead,
            .fnf-records-table-wrapper tbody,
            .fnf-records-table-wrapper th,
            .fnf-records-table-wrapper td,
            .fnf-records-table-wrapper tr {
                display: block;
                width: 100%;
            }

            .fnf-records-table-wrapper thead {
                display: none;
            }

            .fnf-records-table-wrapper tbody tr {
                background: #fff;
                border: 1px solid #e5e7eb;
                border-radius: 12px;
                padding: 14px;
                margin-bottom: 15px;
                box-shadow: 0 2px 10px rgba(0, 0, 0, .05);
            }

            .fnf-records-table-wrapper tbody td {
                display: flex;
                justify-content: space-between;
                align-items: flex-start;
                gap: 12px;
                padding: 8px 0;
                border: none;
                text-align: right;
            }

            .fnf-records-table-wrapper tbody td::before {
                font-weight: 600;
                color: #555;
                text-align: left;
                flex-shrink: 0;
            }

            .fnf-records-table-wrapper td::before {
                content: attr(data-label);
                font-weight: 600;
                color: #555;
                flex-shrink: 0;
                text-align: left;
            }

            /* Employee block */
            .fnf-records-table-wrapper tbody td:first-child {
                display: block;
                text-align: left;
                border-bottom: 1px solid #eee;
                padding-bottom: 12px;
                margin-bottom: 8px;
            }

            .fnf-records-table-wrapper tbody td:first-child::before {
                display: none;
            }

            /* Button full width */
            .payRoll-action {
                width: 100%;
            }

            .payRoll-action .btn {
                width: auto;
                text-align: center;
            }
        }

        @media (max-width: 991px) {
            .card-02 {
                background: transparent;
                box-shadow: none;
            }

            .card-02 .card-body {
                padding: 0;
            }

            .card-02 .card-hdr {
                padding: 14px 0px;
                border-bottom: none;
            }

            .payroll-filter-info {
                width: 100%;
                grid-template-columns: repeat(2, 1fr);
            }

            .card-hdr {
                display: block;
            }

            .payroll-filter-box {
                flex-wrap: wrap;
            }

            .payRole-table {
                min-width: 100%;
            }

            .payRole-table thead {
                display: none;
            }

            .payRole-table,
            .payRole-table tbody,
            .payRole-table tr,
            .payRole-table td {
                display: block;
                width: 100%;
            }

            .payRole-table tr {
                background: #fff;
                border: 1px solid var(--border);
                border-radius: 10px;
                padding: 12px;
                margin-bottom: 12px;
            }

            .payRole-table td {
                display: flex;
                justify-content: space-between;
                align-items: flex-start;
                padding: 6px 0;
                border: none;
                gap: 10px;
            }

            .payRole-table td::before {
                content: attr(data-label);
                font-weight: 600;
                color: var(--muted);
                font-size: 12px;
                min-width: 110px;
            }

            /* Employee section */
            .payRole-table td:first-child {
                flex-direction: column;
                align-items: flex-start;
            }

            /* Actions */
            .payRole-table td:last-child {
                /* flex-direction: column; */
                gap: 6px;
                align-items: center;
            }

            .payRole-table td:last-child select {
                width: 100%;
            }

            .payRole-table td[data-label="Days"] {
                display: flex;
                justify-content: space-between;
                align-items: flex-start;
            }

            .payRole-table td[data-label="Days"] span {
                text-align: right;
            }
        }

        @media(max-width:575px) {
            .payroll-filter-btn {
                width: 100%;
            }

            .payroll-filter-btn .btn {
                width: 50%;
                justify-content: center;
            }

            .payroll-filter-info {
                width: 100%;
                grid-template-columns: repeat(1, 1fr);
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .modal-footer {
                padding: 16px 14px;
            }

            .modal-body {
                padding: 16px;
            }

            .payRoll-action {
                justify-content: end;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }
        }

        /* processing pay roll button load*/
        .processPayrollBtn {
            position: relative;
            min-width: 170px;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
        }

        .processPayrollBtn:disabled {
            opacity: .85;
            cursor: not-allowed;
        }

        /* Loader Circle */
        .loader-circle {
            width: 16px;
            height: 16px;
            border: 2px solid rgba(255, 255, 255, 0.4);
            border-top: 2px solid #fff;
            border-radius: 50%;
            animation: payrollSpin .7s linear infinite;
        }

        @keyframes payrollSpin {
            100% {
                transform: rotate(360deg);
            }
        }

        .btn-loading {
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
    </style>

    <div class="page-hdr">
        <div class="page-hdr-left">
            <h1>Payroll Management</h1>
            <p>Process monthly payroll and view salary details</p>
        </div>

        <div style="display:flex;gap:10px;flex-wrap:wrap;">
            @php
                $payrollClass = request()->view == 'payroll' ? 'btn btn-yellow' : 'btn btn-outline';
                $travelClass = request()->view == 'travel' ? 'btn btn-yellow' : 'btn btn-outline';
                $fnfClass = request()->view == 'fnf' ? 'btn btn-yellow' : 'btn btn-outline';

            @endphp
            <a href="{{ request()->fullUrlWithQuery(['view' => 'payroll']) }}" class="{{ $payrollClass }}">💰 Payroll</a>
            <a href="{{ request()->fullUrlWithQuery(['view' => 'travel']) }}" class="{{ $travelClass }}">🚗 Travel
                Claims</a>
            <a href="{{ request()->fullUrlWithQuery(['view' => 'fnf']) }}" class="{{ $fnfClass }}">🧾 FNF</a>
            <button class="btn btn-outline" onclick="openModal('runPayrollModal')">⚙️ Run Payroll</button>
        </div>
    </div>

    @php
        $view = request('view', 'payroll');

        $current = \Carbon\Carbon::now();
        $start = \Carbon\Carbon::create(2026, 4); // change start year if needed
    @endphp

    {{-- ========= SUMMARY CARDS ========= --}}
    <style>
        .summary-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }

        .summary-card {
            background: #fff;
            border-radius: 14px;
            padding: 18px 20px;
            border: 1px solid var(--border);
            position: relative;
            overflow: hidden;
            transition: transform 0.18s, box-shadow 0.18s;
        }

        .summary-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 28px rgba(0, 0, 0, 0.10);
        }

        .summary-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            border-radius: 14px 14px 0 0;
        }

        .summary-card.sc-blue::before {
            background: linear-gradient(90deg, #3b82f6, #6366f1);
        }

        .summary-card.sc-green::before {
            background: linear-gradient(90deg, #10b981, #059669);
        }

        .summary-card.sc-red::before {
            background: linear-gradient(90deg, #ef4444, #f97316);
        }

        .summary-card.sc-purple::before {
            background: linear-gradient(90deg, #8b5cf6, #6366f1);
        }

        .summary-card.sc-amber::before {
            background: linear-gradient(90deg, #f59e0b, #f97316);
        }

        .summary-card.sc-teal::before {
            background: linear-gradient(90deg, #14b8a6, #0ea5e9);
        }

        .summary-card.sc-rose::before {
            background: linear-gradient(90deg, #f43f5e, #e11d48);
        }

        .summary-card.sc-indigo::before {
            background: linear-gradient(90deg, #6366f1, #8b5cf6);
        }

        .sc-icon {
            font-size: 28px;
            margin-bottom: 8px;
            display: block;
        }

        .sc-label {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--muted);
            margin-bottom: 4px;
        }

        .sc-value {
            font-size: 20px;
            font-weight: 800;
            color: var(--dark);
            line-height: 1.1;
        }

        .sc-value.green {
            color: #059669;
        }

        .sc-value.red {
            color: #ef4444;
        }

        .sc-sub {
            font-size: 11px;
            color: var(--muted);
            margin-top: 5px;
        }

        .sc-divider {
            grid-column: 1 / -1;
            height: 1px;
            background: var(--border);
            margin: 4px 0;
        }

        .sc-section-label {
            grid-column: 1 / -1;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--muted);
            padding: 4px 0 2px;
        }
    </style>

    @php
        $filterLabel = request('month_year')
            ? \Carbon\Carbon::createFromFormat('m-Y', request('month_year'))->format('F Y')
            : \Carbon\Carbon::now()->subMonth()->format('F Y');
    @endphp

    <div class="summary-cards">
        {{-- PAYROLL SECTION --}}
        <div class="sc-section-label">💰 Payroll — {{ $filterLabel }}</div>

        <div class="summary-card sc-blue">
            <span class="sc-icon">🧾</span>
            <div class="sc-label">Net Salary</div>
            <div class="sc-value">₹{{ number_format($totalNetSalary, 0) }}</div>
            <div class="sc-sub">Total payable this period</div>
        </div>

        <div class="summary-card sc-green">
            <span class="sc-icon">✅</span>
            <div class="sc-label">Paid Salary</div>
            <div class="sc-value green">₹{{ number_format($totalPaidSalary, 0) }}</div>
            <div class="sc-sub">Disbursed to employees</div>
        </div>

        <div class="summary-card sc-red">
            <span class="sc-icon">⏳</span>
            <div class="sc-label">Pending Salary</div>
            <div class="sc-value {{ $totalPendingSalary > 0 ? 'red' : 'green' }}">
                ₹{{ number_format($totalPendingSalary, 0) }}</div>
            <div class="sc-sub">Yet to be disbursed</div>
        </div>

        <!-- {{-- TRAVEL CLAIMS SECTION --}}
                                                                                                                                                                                                                                                      <div class="sc-section-label">🚗 Travel Claims — {{ $filterLabel }}</div> -->

        <div class="summary-card sc-purple">
            <span class="sc-icon">📋</span>
            <div class="sc-label"> Approved / Total</div>

            <div class="sc-value">{{ $approvedClaimsCount }} <span
                    style="font-size:14px;font-weight:500;color:var(--muted);">/ {{ $totalClaimsCount }}</span></div>
            <div class="sc-value">{{ $totalPaidClaims }} <span style="font-size:14px;font-weight:500;color:var(--muted);">/
                    {{ $totalClaimsAmount }}</span></div>

        </div>
        <!--
                                                                       <div class="summary-card sc-teal">
                                                                            <span class="sc-icon">💰</span>
                                                                            <div class="sc-label">Approved Amount</div>
                                                                            <div class="sc-value">₹{{ number_format($totalApprovedAmount, 0) }}</div>
                                                                            <div class="sc-sub">Total approved for payout</div>
                                                                        </div> -->

        <div class="summary-card sc-amber">
            <span class="sc-icon">💸</span>
            <div class="sc-label">Paid Claims</div>
            <div class="sc-value green">₹{{ number_format($totalPaidClaims, 0) }}</div>
            <div class="sc-sub">Reimbursed to employees</div>
        </div>

        <div class="summary-card sc-rose">
            <span class="sc-icon">🔴</span>
            <div class="sc-label">Pending Claims</div>
            <div class="sc-value {{ $totalPendingClaims > 0 ? 'red' : 'green' }}">
                ₹{{ number_format($totalPendingClaims, 0) }}</div>
            <div class="sc-sub">Yet to be reimbursed</div>
        </div>
    </div>
    {{-- ========= END SUMMARY CARDS ========= --}}

    <div class="card" style="overflow: visible">

        {{-- FILTER --}}
        <div class="card-hdr">
            <form method="GET" class="payroll-filter-box" action="{{ route('admin.payroll.index') }}">
                <input type="hidden" name="view" value="{{ $view }}">
                <div class="payroll-filter-info">
                    <div>
                        {{-- <select name="month_year">
                            @while ($start <= $current)
                                @php
                                    $value = $start->format('m-Y'); // 04-2026
                                    $label = $start->format('F Y'); // April 2026
                                @endphp

                                <option value="{{ $value }}"
                                    {{ request('month_year') == $value ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>

                                @php $start->addMonth(); @endphp
                            @endwhile
                        </select> --}}
                        @php
                            $previousMonth = now()->subMonth()->format('m-Y');
                        @endphp

                        <select name="month_year">
                            @while ($start <= $current)
                                @php
                                    $value = $start->format('m-Y');
                                    $label = $start->format('F Y');
                                @endphp

                                <option value="{{ $value }}"
                                    {{ request('month_year', $previousMonth) == $value ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>

                                @php $start->addMonth(); @endphp
                            @endwhile
                        </select>
                    </div>
                    {{-- <div>
                        <select name="department">
                            <option value="">All Departments</option>
                            @foreach ($departments as $department)
                                <option value="{{ $department->id }}"
                                    {{ request('department') == $department->id ? 'selected' : '' }}>
                                    {{ $department->name }}
                                </option>
                            @endforeach
                        </select>
                    </div> --}}
                    {{-- ********* --}}
                    <div>
                        @if ($view === 'travel')

                            <div>
                                <input type="text" value="Salse" readonly>
                            </div>
                        @else
                            <div class="custom-multi-select" style="position: relative;">
                                <button type="button" onclick="toggleDeptDropdown()"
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

                                    @foreach ($departments as $department)
                                        <label
                                            style="display:flex;align-items:center;gap:8px;padding:6px;cursor:pointer;font-size:13px;border-radius:4px;margin-bottom:2px;">
                                            <input style="width:20px;" type="checkbox" name="department[]"
                                                value="{{ $department->id }}"
                                                {{ in_array($department->id, $selectedDepts) ? 'checked' : '' }}
                                                onchange="updateDeptText()">

                                            {{ $department->name }}
                                        </label>
                                    @endforeach

                                </div>
                            </div>

                        @endif
                    </div>

                    <script>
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
                    </script>
                    {{-- ************ --}}
                    <div>
                        <select name="payment_status" id="payment_status">
                            <option value="">All Payments</option>
                            <option value="pending" {{ request('payment_status') == 'pending' ? 'selected' : '' }}>Pending
                            </option>
                            <option value="paid" {{ request('payment_status') == 'paid' ? 'selected' : '' }}>Cleared
                            </option>
                            <option value="on_hold" {{ request('payment_status') == 'on_hold' ? 'selected' : '' }}>On Hold
                            </option>
                            <option value="partial_payment"
                                {{ request('payment_status') == 'partial_payment' ? 'selected' : '' }}>Partial Payment
                            </option>
                        </select>
                    </div>

                    <div>
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Search name / code">
                    </div>
                </div>
                {{-- <input type="hidden" name="page" value="1"> --}}

                <div class="payroll-filter-btn">
                    <button type="submit" class="btn btn-primary">Filter</button>
                    <a href="{{ route('admin.payroll.index', ['view' => $view]) }}" class="btn btn-outline">Reset</a>
                </div>
            </form>
        </div>
    </div>

    {{-- ================= PAYROLL ================= --}}
    <div class="card card-02">
        @if ($view === 'payroll')
            <div class="card-body">
                <h3 style="margin-bottom:10px;">Payroll Records ({{ $payrolls->total() }})</h3>

                <div class="payRole-table-box">
                    <table class="payRole-table">
                        <thead>
                            <tr>
                                <th>Employee</th>
                                <th>Month/Year</th>
                                <th>Gross Salary</th>
                                <th> Days</th>
                                <th>Arrear Amount</th>
                                <th>Net Salary</th>
                                <th>Paid</th>
                                <th>Total Pending</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($payrolls as $payroll)
                                @php
                                    $paid = $payroll->payments()->sum('amount');
                                    $arrear = $payroll->arrearPayment;
                                    $arrearAmount = $arrear ? $arrear->amount : 0;
                                    $netSalary = $payroll->net_salary + $arrearAmount;
                                    $pending = $netSalary - $paid;

                                    $isFinal = $payroll->is_final == '1';
                                    $finalAmount = $payroll->final_payment;

                                    if ($isFinal) {
                                        $pending = 0;
                                    }

                                    if ($pending <= 0) {
                                        $rowStatus = 'paid';
                                    } elseif ($paid > 0) {
                                        // $rowStatus = 'partial';
                                        $rowStatus = 'partial_payment';
                                    } elseif ($payroll->status === 'on_hold') {
                                        $rowStatus = 'on_hold';
                                    } else {
                                        $rowStatus = 'pending';
                                    }

                                    $unpaidLeave = $payroll->leave_days
                                        ? $payroll->leave_days - ($payroll->approved_leave_days ?? 0)
                                        : 0;
                                @endphp
                                <tr data-status="{{ $rowStatus }}">
                                    <td data-label="Employee">
                                        <div style="display:flex;align-items:center;gap:10px;">
                                            <span class="av">{{ $payroll->employee->initials ?? 'U' }}</span>
                                            <div>
                                                <div style="font-weight:600;">
                                                    {{ $payroll->employee->full_name ?? 'Unknown' }}</div>
                                                <div style="font-size:11px;color:var(--muted);">
                                                    {{ $payroll->employee->employee_code ?? '' }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td data-label="Month/Year">{{ date('M', mktime(0, 0, 0, $payroll->month, 1)) }}
                                        {{ $payroll->year }}</td>
                                    <td data-label="Gross Salary">₹{{ number_format($payroll->gross_salary, 2) }}</td>
                                    <td data-label="Days"><span class="days-info" style="font-weight:600;">Present :
                                            {{ $payroll->days_present }}
                                            <br> Week Off : {{ $payroll->week_off ?? 0 }} /
                                            {{ $payroll->total_week_off ?? 0 }}
                                            @if ($payroll->holiday > 0 || $payroll->total_holiday_days > 0)
                                                <br>Holiday : {{ $payroll->holiday ?? 0 }} /
                                                {{ $payroll->total_holiday_days ?? 0 }}
                                            @endif
                                            @if ($payroll->half_days > 0)
                                                <br> Half Days : {{ round($payroll->half_days ?? 0, 1) }}
                                            @endif
                                            @if ($payroll->leave_days > 0)
                                                <br> Unpaid Leave : {{ $unpaidLeave }}
                                            @endif
                                            @if ($payroll->approved_leave_days > 0)
                                                <br> Paid Leave : {{ $payroll->approved_leave_days ?? 0 }}
                                            @endif
                                            @if ($payroll->compensate_days > 0 || $payroll->total_compensate_days > 0)
                                                <br> Compensate : {{ round($payroll->compensate_days, 1) ?? 0 }} /
                                                {{ round($payroll->total_compensate_days, 1) ?? 0 }}
                                            @endif
                                            @if ($payroll->absent_days > 0)
                                                <br> Absent : {{ round($payroll->absent_days ?? 0, 1) }}
                                            @endif

                                            <br> Earned Days :
                                            {{ round($payroll->total_earned_days ?? $payroll->days_present, 1) }}
                                            <br> Earned Amount :
                                            {{ $payroll->net_salary ? '₹ ' . round($payroll->net_salary, 0) : 0 }}
                                        </span></td>
                                    <td data-label="Arrear Amount">
                                        @if ($arrear)
                                            <div style="display:flex;align-items:center;gap:8px;">
                                                <span
                                                    style="font-weight:700;color:var(--red);">₹{{ number_format($arrear->amount, 2) }}</span>
                                                <button type="button" class="btn btn-outline btn-xs"
                                                    onclick="editArrear({{ $payroll->id }}, {{ $arrear->id }}, {{ $arrear->amount }}, '{{ addslashes($arrear->description) }}')">
                                                    ✏️</button>
                                            </div>
                                        @else
                                            <button type="button" class="btn btn-primary btn-xs"
                                                onclick="openAddArrearModal({{ $payroll->id }}, '{{ $payroll->employee->full_name ?? 'Employee' }}')">➕
                                                Arrear</button>
                                        @endif
                                    </td>

                                    {{-- <td data-label="Net Salary" style="font-weight:700;">
                                        ₹{{ number_format($netSalary, 2) }}</td> --}}

                                    
                                    <td data-label="Net Salary" style="font-weight:700;">
                                        @if ($isFinal)
                                            <div style="color:#dc3545; text-decoration:line-through;">
                                                ₹{{ number_format($netSalary, 2) }}
                                            </div>

                                            <div style="color:#198754; font-weight:700; margin-top:4px;">
                                                ₹{{ number_format($finalAmount, 2) }}
                                                <small style="text-decoration:none;">(Final Payment)</small>
                                            </div>
                                        @else
                                            ₹{{ number_format($netSalary, 2) }}
                                        @endif
                                    </td>
    

                                    <td data-label="Paid" style="color:var(--green); font-weight:600;">
                                        ₹{{ number_format($paid, 2) }}</td>
                                    <td data-label="Pending"
                                        style="color:{{ $pending > 0 ? 'var(--red)' : 'var(--green)' }}; font-weight:600;">
                                        ₹{{ number_format($pending, 2) }}</td>
                                    <td data-label="Status">
                                        @if ($pending <= 0)
                                            <span class="badge badge-green">✅ Paid</span>
                                        @elseif($paid > 0)
                                            <span class="badge badge-blue">💸 Partial</span>
                                        @elseif($payroll->status === 'on_hold')
                                            <span class="badge badge-orange">⏸️ On Hold</span>
                                        @else
                                            <span class="badge badge-yellow">⏳ Pending</span>
                                        @endif
                                    </td>
                                    <td data-label="Actions">

                                        <div class="payRoll-action">
                                            <a href="{{ route('admin.payroll.slip', $payroll) }}"
                                                class="btn btn-outline btn-xs">📄 View Slip</a>
                                            @if ($pending > 0)
                                                <form method="POST"
                                                    action="{{ route('admin.payroll.update', $payroll->id) }}">
                                                    @csrf
                                                    @method('PUT')

                                                    <select name="status" class="form-control status-change"
                                                        data-id="{{ $payroll->id }}" data-net="{{ $netSalary }}"
                                                        data-paid="{{ $payroll->payments()->sum('amount') }}"
                                                        data-name="{{ $payroll->employee->full_name ?? 'Employee' }}">
                                                        <option value="pending">Pending</option>
                                                        <option value="partial_payment">Partial Payment</option>
                                                        <option value="processed">Cleared</option>
                                                        <option value="on_hold">Hold</option>

                                                    </select>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{ $payrolls->appends(request()->query())->links() }}
            </div>
        @endif

        {{-- ================= FNF ================= --}}
        @if ($view === 'fnf')
            <div class="card-body">
                <h3 style="margin-bottom:10px;">FNF Records ({{ $fnfPayrolls->total() }})</h3>
                <div class="fnf-records-table-box">
                    <table class="fnf-records-table-wrapper">
                        <thead>
                            <tr>
                                <th>Employee</th>
                                <th>Month/Year</th>
                                <th>Gross Salary</th>
                                <th> Days</th>
                                <th>Arrear Amount</th>
                                <th>Net Salary</th>
                                <th>Paid</th>
                                <th>Pending</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($fnfPayrolls as $payroll)
                                @php
                                    $paid = $payroll->payments()->sum('amount');
                                    $arrear = $payroll->arrearPayment;
                                    $arrearAmount = $arrear ? $arrear->amount : 0;
                                    $netSalary = $payroll->net_salary + $arrearAmount;
                                    $pending = $netSalary - $paid;

                                    if ($pending <= 0) {
                                        $rowStatus = 'paid';
                                    } elseif ($paid > 0) {
                                        $rowStatus = 'partial';
                                    } elseif ($payroll->status === 'on_hold') {
                                        $rowStatus = 'on_hold';
                                    } else {
                                        $rowStatus = 'pending';
                                    }
                                @endphp
                                <tr data-status="{{ $rowStatus }}">
                                    <td data-label="Employee">
                                        <div style="display:flex;align-items:center;gap:10px;">
                                            <span class="av">{{ $payroll->employee->initials ?? 'U' }}</span>
                                            <div>
                                                <div style="font-weight:600;">
                                                    {{ $payroll->employee->full_name ?? 'Unknown' }}</div>
                                                <div style="font-size:11px;color:var(--muted);">
                                                    {{ $payroll->employee->employee_code ?? '' }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td data-label="Month/Year">{{ date('M', mktime(0, 0, 0, $payroll->month, 1)) }}
                                        {{ $payroll->year }}</td>
                                    <td data-label="Gross Salary">₹{{ number_format($payroll->gross_salary, 2) }}</td>
                                    <td data-label="Days"><span style="font-weight:600;">
                                            Present : {{ $payroll->days_present }}
                                            <br> Week Off : {{ $payroll->week_off ?? 0 }} /
                                            {{ $payroll->total_week_off ?? 0 }}
                                            @if ($payroll->holiday > 0 || $payroll->total_holiday_days > 0)
                                                <br>Holiday : {{ $payroll->holiday ?? 0 }} /
                                                {{ $payroll->total_holiday_days ?? 0 }}
                                            @endif
                                            @if ($payroll->half_days > 0)
                                                <br> Half Days : {{ round($payroll->half_days ?? 0, 1) }}
                                            @endif
                                            @if ($payroll->leave_days > 0)
                                                <br> Unpaid Leave : {{ $payroll->leave_days ?? 0 }}
                                            @endif
                                            @if ($payroll->approved_leave_days > 0)
                                                <br> Paid Leave : {{ $payroll->approved_leave_days ?? 0 }}
                                            @endif
                                            @if ($payroll->compensate_days > 0 || $payroll->total_compensate_days > 0)
                                                <br> Compensate : {{ round($payroll->compensate_days, 1) ?? 0 }} /
                                                {{ round($payroll->total_compensate_days, 1) ?? 0 }}
                                            @endif
                                            @if ($payroll->absent_days > 0)
                                                <br> Absent : {{ round($payroll->absent_days ?? 0, 1) }}
                                            @endif
                                            <br> Earned Days :
                                            {{ round($payroll->total_earned_days ?? $payroll->days_present, 1) }}
                                            <br> Earning Amount :
                                            ₹ {{ round($payroll->net_salary, 1) }}
                                        </span>
                                    </td>




                                    <td data-label="Arrear Amount">
                                        @if ($arrear)
                                            <div style="display:flex;align-items:center;gap:8px;">
                                                <span
                                                    style="font-weight:700;color:var(--red);">₹{{ number_format($arrear->amount, 2) }}</span>
                                                <button type="button" class="btn btn-outline btn-xs"
                                                    onclick="editArrear({{ $payroll->id }}, {{ $arrear->id }}, {{ $arrear->amount }}, '{{ addslashes($arrear->description) }}')">✏️
                                                    Edit</button>
                                            </div>
                                        @else
                                            <button type="button" class="btn btn-primary btn-xs"
                                                onclick="openAddArrearModal({{ $payroll->id }}, '{{ $payroll->employee->full_name ?? 'Employee' }}')">➕
                                                Add Arrear</button>
                                        @endif
                                    </td>

                                    <td data-label="Net Salary" style="font-weight:700;">
                                        ₹{{ number_format($netSalary, 2) }}</td>
                                    <td data-label="Paid" style="color:var(--green); font-weight:600;">
                                        ₹{{ number_format($paid, 2) }}</td>
                                    <td data-label="Pending"
                                        style="color:{{ $pending > 0 ? 'var(--red)' : 'var(--green)' }}; font-weight:600;">
                                        ₹{{ number_format($pending, 2) }}</td>
                                    <td data-label="Status">
                                        @if ($pending <= 0)
                                            <span class="badge badge-green">✅ Paid</span>
                                        @elseif($paid > 0)
                                            <span class="badge badge-blue">💸 Partial</span>
                                        @elseif($payroll->status === 'on_hold')
                                            <span class="badge badge-orange">⏸️ On Hold</span>
                                        @else
                                            <span class="badge badge-yellow">⏳ Pending</span>
                                        @endif
                                    </td>
                                    <td data-label="Actions">

                                        <div class="payRoll-action">
                                            <a href="{{ route('admin.payroll.slip', $payroll) }}"
                                                class="btn btn-outline btn-xs" style="white-space: nowrap">📄 View
                                                Slip</a>
                                            @if ($pending > 0)
                                                <form method="POST"
                                                    action="{{ route('admin.payroll.update', $payroll->id) }}">
                                                    @csrf
                                                    @method('PUT')

                                                    <select name="status" class="form-control status-change"
                                                        data-id="{{ $payroll->id }}"
                                                        data-net="{{ $payroll->net_salary }}"
                                                        data-paid="{{ $payroll->payments()->sum('amount') }}"
                                                        data-name="{{ $payroll->employee->full_name ?? 'Employee' }}">
                                                        <option value="pending">Pending</option>
                                                        <option value="partial_payment">Partial Payment</option>
                                                        <option value="processed">Cleared</option>
                                                        <option value="on_hold">Hold</option>

                                                    </select>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                {{ $fnfPayrolls->appends(request()->query())->links() }}
            </div>
        @endif

        {{-- ================= TRAVEL ================= --}}
        @if ($view === 'travel')
            <div class="card-body">
                <h3 style="margin-bottom: 10px;">Travel Claims ({{ $monthlyClaims->total() }})</h3>

                <div class="travel-claim-table">
                    <table class="travel-claim-wrapper">
                        <thead>
                            <tr>
                                <th>Employee</th>
                                <th>Month / Year</th>
                                <th>Claims</th>
                                <th>Total Claimed (₹)</th>
                                <th>Approved Amount</th>
                                <th>Paid</th>
                                <th>Pending</th>
                                <th>Note</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($monthlyClaims as $summary)
                                @php
                                    $name = optional($summary->employee)->full_name ?? 'Unknown';

                                    $paid = optional($summary->payments)->sum('amount') ?? 0;
                                    $pending = $summary->approved_amount_claimed
                                        ? $summary->approved_amount_claimed - $paid
                                        : $summary->amount_claimed;
                                    if ($pending <= 0) {
                                        $rowStatus = 'paid';
                                    } elseif ($paid > 0) {
                                        $rowStatus = 'partial';
                                    } elseif ($summary->status === 'approved') {
                                        $rowStatus = 'approved';
                                    } elseif ($summary->status === 'pending') {
                                        $rowStatus = 'pending';
                                    } else {
                                        $rowStatus = $summary->status ?? 'other';
                                    }
                                @endphp
                                <tr>
                                    <td>{{ $name }}</td>
                                    <td>{{ date('M', mktime(0, 0, 0, $summary->month, 1)) }}/{{ $summary->year }}</td>
                                    <td>{{ $summary->claim_count }}</td>
                                    <td>₹{{ number_format($summary->amount_claimed, 2) }}</td>
                                    <td>₹{{ number_format($summary->approved_amount_claimed, 2) }}</td>
                                    <td>₹{{ number_format($paid, 2) }}</td>
                                    <td>₹{{ number_format($pending, 2) }}</td>
                                    <td>{{ $summary->note ?? '-' }}</td>
                                    <td>
                                        @if ($summary->status === 'pending')
                                            <span class="badge badge-yellow">⏳ Pending</span>
                                        @elseif($pending <= 0)
                                            <span class="badge badge-green">✅ Paid</span>
                                        @elseif($paid > 0)
                                            <span class="badge badge-blue">💸 Partial</span>
                                        @elseif($summary->status === 'approved')
                                            <span class="badge badge-green">✅ Approved</span>
                                        @else
                                            <span class="badge badge-red">❌ Rejected</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="payRoll-action">
                                            @if ($summary->status === 'pending')
                                                <button class="btn btn-green btn-xs"
                                                    onclick="openApproveClaimModal({{ $summary->employee_id }}, {{ $summary->month }}, {{ $summary->year }}, {{ $summary->amount_claimed }})">✅
                                                    Approve</button>

                                                <button class="btn btn-danger btn-xs"
                                                    onclick="openRejectClaimModal({{ $summary->employee_id }}, {{ $summary->month }}, {{ $summary->year }})">❌
                                                    Reject</button>
                                            @elseif($summary->status === 'approved' || $paid > 0)
                                                <button type="button" class="btn btn-outline btn-xs"
                                                    onclick="viewClaimPaymentHistory({{ $summary->id }}, '{{ $summary->employee->full_name ?? 'Employee' }}')">📜
                                                    History</button>
                                                @if ($pending > 0)
                                                    <form method="POST"
                                                        action="{{ route('admin.payroll.update.claim', $summary->employee_id) }}">
                                                        @csrf
                                                        @method('PUT')
                                                        <select name="status" class="form-control claim-status-change"
                                                            data-id="{{ $summary->id }}"
                                                            data-empid="{{ $summary->employee_id }}"
                                                            data-net="{{ $summary->approved_amount_claimed }}"
                                                            data-paid="{{ $paid }}"
                                                            data-name="{{ $summary->employee->full_name ?? 'Employee' }}">
                                                            <option value="approved" selected>Approved</option>
                                                            <option value="partial_payment">Partial Payment</option>
                                                            <option value="cleared">Cleared</option>
                                                        </select>
                                                    </form>
                                                @endif
                                            @else
                                                <span style="color: #888; font-size: 12px;">No Action</span>
                                            @endif

                                            <button class="btn btn-sm btn-primary"
                                                onclick="openDetailsModal('{{ $name }}', {{ $summary->employee_id }}, {{ $summary->month }}, {{ $summary->year }})">
                                                View Details
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    {{ $monthlyClaims->appends(request()->query())->links() }}
                </div>

                {{-- <div class="travel-claim-table">
                    <table class="travel-claim-wrapper">
                        <thead>
                            <tr>
                                <th>Employee</th>
                                <th>Images</th>
                                <th>Mode</th>
                                <th>Purpose</th>
                                <th>Amount</th>
                                <th>Approved Amount</th>
                                <th>Paid</th>
                                <th>Pending</th>
                                <th>Note</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($claims as $claim)
                                @php
                                    $paid = $claim->payments->sum('amount');
                                    $pending = $claim->approved_amount - $paid;
                                    if ($pending <= 0) {
                                        $rowStatus = 'paid';
                                    } elseif ($paid > 0) {
                                        $rowStatus = 'partial';
                                    } elseif ($claim->status === 'approved') {
                                        $rowStatus = 'approved';
                                    } elseif ($claim->status === 'pending') {
                                        $rowStatus = 'pending';
                                    } else {
                                        $rowStatus = $claim->status ?? 'other';
                                    }
                                @endphp
                                <tr data-status="{{ $rowStatus }}">
                                    <td>
                                        <div style="display:flex;align-items:center;gap:10px;">
                                            <span class="av">{{ $claim->employee->initials ?? 'U' }}</span>
                                            <div>
                                                <div style="font-weight:600;">
                                                    {{ $claim->employee->full_name ?? 'Unknown' }}</div>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <div style="display:flex;gap:6px;flex-wrap:wrap;">
                                            @foreach ($claim->receipt_path as $file)
                                                @php
                                                    $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                                                    $isImage = in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                                                    $url = null;

                                                    try {
                                                        if (config('filesystems.disks.s3.bucket')) {
                                                            $url = Storage::disk('s3')->url($file);
                                                        }
                                                    } catch (\Exception $e) {
                                                        $url = null;
                                                    }
                                                @endphp

                                                @if ($isImage && $url)
                                                    <img src="{{ $url }}"
                                                        onclick="zoomSelfie('{{ $url }}')"
                                                        title="Click to view"
                                                        style="width:45px;height:45px;object-fit:cover;border-radius:6px;cursor:pointer;border:1px solid #ddd;">
                                                @else
                                                    <div
                                                        style="width:45px;height:45px;display:flex;align-items:center;justify-content:center;background:#eee;border-radius:6px;cursor:pointer;">
                                                        📄</div>
                                                @endif
                                            @endforeach

                                        </div>
                                    </td>
                                    <td>{{ ucfirst($claim->mode) }} <br>

                                        {{ $claim->travel_date ? $claim->travel_date->format('d M Y') : '-' }}
                                    </td>

                                    <td>{{ $claim->purpose ?? '-' }}</td>
                                    <td style="font-weight:700;">₹{{ number_format($claim->amount_claimed, 2) }}</td>

                                    <td style="font-weight:700;">₹{{ number_format($claim->approved_amount, 2) }}</td>
                                    <td style="color:var(--green); font-weight:600;">₹{{ number_format($paid, 2) }}</td>
                                    <td
                                        style="color:{{ $pending > 0 ? 'var(--red)' : 'var(--green)' }}; font-weight:600;">
                                        ₹{{ number_format($pending, 2) }}</td>
                                    <td style="font-weight:700;">{{ $claim->note }}</td>
                                    <td>
                                        @if ($claim->status === 'pending')
                                            <span class="badge badge-yellow">⏳ Pending</span>
                                        @elseif($pending <= 0)
                                            <span class="badge badge-green">✅ Paid</span>
                                        @elseif($paid > 0)
                                            <span class="badge badge-blue">💸 Partial</span>
                                        @elseif($claim->status === 'approved')
                                            <span class="badge badge-green">✅ Approved</span>
                                        @else
                                            <span class="badge badge-red">❌ Rejected</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="payRoll-action">
                                            @if ($claim->status === 'pending')
                                                <button class="btn btn-green btn-xs"
                                                    onclick="openApproveModal({{ $claim->id }}, {{ $claim->amount_claimed }})">✅ Approve</button>

                                                <button class="btn btn-danger btn-xs"
                                                    onclick="openRejectModal({{ $claim->id }})">❌ Reject</button>
                                            @elseif($claim->status === 'approved' || $paid > 0)
                                                <button type="button" class="btn btn-outline btn-xs"
                                                    onclick="viewClaimPaymentHistory({{ $claim->id }}, '{{ $claim->employee->full_name ?? 'Employee' }}')">📜
                                                    History</button>
                                                @if ($pending > 0)
                                                    <form method="POST"
                                                        action="{{ route('admin.payroll.update.claim', $claim->id) }}">
                                                        @csrf
                                                        @method('PUT')
                                                        <select name="status" class="form-control claim-status-change"
                                                            data-id="{{ $claim->id }}"
                                                            data-net="{{ $claim->approved_amount }}"
                                                            data-paid="{{ $paid }}"
                                                            data-name="{{ $claim->employee->full_name ?? 'Employee' }}">
                                                            <option value="approved" selected>Approved</option>
                                                            <option value="partial_payment">Partial Payment</option>
                                                            <option value="cleared">Cleared</option>
                                                        </select>
                                                    </form>
                                                @endif
                                            @else
                                                <span style="color: #888; font-size: 12px;">No Action</span>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div> 
                 {{ $claims->appends(request()->query())->links() }} --}}
            </div>
        @endif

    </div>


    {{-- Run Payroll Modal --}}
    <div class="modal-overlay" id="runPayrollModal">
        <div class="modal">
            <div class="modal-hdr">
                <h3>Run Payroll</h3>
                <span class="modal-close" onclick="closeModal('runPayrollModal')">&times;</span>
            </div>
            <form method="POST" action="{{ route('admin.payroll.run') }}">
                @csrf
                <div class="modal-body">
                    <div class="form-grid">
                        @php
                            $now = \Carbon\Carbon::now();
                            $default = $now->copy()->subMonth();
                            $defaultMonth = $default->month; // previous month
                            $defaultYear = $default->year; // use previous year if month rolled over
                            $currentMonth = $now->month;
                        @endphp

                        <div class="field">
                            <label class="lbl">Month</label>
                            <select name="month" required>
                                {{-- Show only previous and current month, previous selected by default --}}
                                <option value="{{ $defaultMonth }}" selected>{{ $default->format('F') }}</option>
                                <option value="{{ $currentMonth }}">{{ $now->format('F') }}</option>
                            </select>
                        </div>
                        <div class="field">
                            <label class="lbl">Year</label>
                            <input type="number" name="year" value="{{ $defaultYear }}" required>
                        </div>
                    </div>
                    <div class="alert-strip info" style="margin-top:14px;">
                        ℹ️ This will generate payroll for all active employees based on their configured salaries.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline"
                        onclick="closeModal('runPayrollModal')">Cancel</button>
                    {{-- <button type="submit" class="btn btn-primary">Process Payroll</button> --}}
                    <button type="submit" class="btn btn-primary processPayrollBtn">

                        <span class="btn-label">
                            Process Payroll
                        </span>

                        <span class="btn-loading" style="display:none;">
                            <span class="loader-circle"></span>
                            Processing...
                        </span>

                    </button>
                </div>
            </form>
        </div>
    </div>


    {{-- Run ApprovedclaimsModal --}}
    <div class="modal-overlay" id="ApprovedclaimsModal">
        <div class="modal">
            <div class="modal-hdr">
                <h3>Approve Travel & Conveyance</h3>
                <span class="modal-close" onclick="this.closest('.modal-overlay').style.display='none'">&times;</span>
            </div>
            <form method="POST" id="approveForm">
                @csrf
                <div class="modal-body">
                    <div class="form-grid">
                        <div class="field span2">
                            <label class="lbl">Approve Amount</label>
                            <input type="text" name="approved_amount" id="approveFormAmount">
                        </div>
                        <div class="field span2">
                            <label class="lbl">Notes (Optional)</label>
                            <textarea name="note" rows="2" placeholder="Any notes for this approved claims amount"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline"
                        onclick="this.closest('.modal-overlay').style.display='none'">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>


    {{-- Run RejectedclaimsModal --}}
    <div class="modal-overlay" id="RejectedclaimsModal">
        <div class="modal">
            <div class="modal-hdr">
                <h3>Rejected Travel & Conveyance</h3>
                <span class="modal-close" onclick="this.closest('.modal-overlay').style.display='none'">&times;</span>
            </div>
            <form method="POST" id="rejectForm">
                @csrf
                <div class="modal-body">
                    <div class="form-grid">
                        <!-- <div class="field span2">
                                                                                                                                                                                                                                                                <label class="lbl"> Rejected Amount</label>
                                                                                                                                                                                                                                                                <input type="text" name="rejectedclaimsamount">
                                                                                                                                                                                                                                                              </div> -->
                        <div class="field span2">
                            <label class="lbl">Notes (Optional)</label>
                            <textarea name="note" rows="2" placeholder="Any notes for this rejected claims amount"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline"
                        onclick="this.closest('.modal-overlay').style.display='none'">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>


    {{-- Run Employee ApprovedclaimsModal --}}
    <div class="modal-overlay" id="ApprovedEmpClaimsModal">
        <div class="modal">
            <div class="modal-hdr">
                <h3>Approve Travel & Conveyance</h3>
                <span class="modal-close" onclick="this.closest('.modal-overlay').style.display='none'">&times;</span>
            </div>
            <form method="POST" id="approveEmpClaimForm">

                @csrf

                <input type="hidden" id="ac_month" name="month" value="">
                <input type="hidden" id="ac_year" name="year" value="">

                <input type="hidden" name="status" value="approved">
                <div class="modal-body">
                    <div class="form-grid">
                        <div class="field span2">
                            <label class="lbl">Approve Amount</label>
                            <input type="text" name="approved_amount" id="approved_amount_form">
                        </div>
                        <div class="field span2">
                            <label class="lbl">Notes (Optional)</label>
                            <textarea name="note" rows="2" placeholder="Any notes for this approved claims amount"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline"
                        onclick="this.closest('.modal-overlay').style.display='none'">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>


    {{-- Run Employee RejectedclaimsModal --}}
    <div class="modal-overlay" id="RejectedEmpClaimsModal">
        <div class="modal">
            <div class="modal-hdr">
                <h3>Rejected Travel & Conveyance</h3>
                <span class="modal-close" onclick="this.closest('.modal-overlay').style.display='none'">&times;</span>
            </div>
            <form method="POST" id="rejectEmpClaimForm">
                @csrf
                <input type="hidden" id="ac_month" name="month" value="">
                <input type="hidden" id="ac_year" name="year" value="">
                <input type="hidden" name="status" value="rejected">
                <div class="modal-body">
                    <div class="form-grid">
                        <!-- <div class="field span2">                                                                                                                                                        </div> -->
                        <div class="field span2">
                            <label class="lbl">Notes (Optional)</label>
                            <textarea name="note" rows="2" placeholder="Any notes for this rejected claims amount"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline"
                        onclick="this.closest('.modal-overlay').style.display='none'">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>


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

    {{-- Add/Edit Arrear Modal --}}
    <div class="modal-overlay" id="arrearModal">
        <div class="modal">
            <div class="modal-hdr">
                <h3 id="arrearModalTitle">Add Arrear Payment</h3>
                <span class="modal-close" onclick="closeModal('arrearModal')">&times;</span>
            </div>
            <form id="arrearForm">
                @csrf
                <input type="hidden" id="arrear_payroll_id" name="payroll_id">
                <input type="hidden" id="arrear_id" name="arrear_id">
                <div class="modal-body">
                    <div
                        style="background:#f8fafc; padding:15px; border-radius:8px; margin-bottom:20px; border-left:4px solid var(--primary);">
                        <div style="font-weight:600; color:var(--dark); font-size:15px;" id="arrearEmpName"></div>
                        <div style="font-size:12px; color:var(--muted); margin-top:4px;" id="arrearMonthYear"></div>
                    </div>

                    <div class="form-grid">
                        <div class="field span2">
                            <label class="lbl">Arrear Amount (₹)</label>
                            <input type="number" id="arrear_amount" name="amount" step="0.01" required
                                placeholder="Enter arrear amount">
                        </div>
                        <div class="field span2">
                            <label class="lbl">Description</label>
                            <textarea id="arrear_description" name="description" rows="3"
                                placeholder="Reason for arrear (e.g., bonus, previous month adjustment, etc.)"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline" onclick="closeModal('arrearModal')">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Arrear</button>
                    <button type="button" class="btn btn-danger " id="deleteArrearBtn">Delete Arrear</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Payment History Modal --}}
    <div class="modal-overlay" id="paymentHistoryModal">
        <div class="modal">
            <div class="modal-hdr">
                <h3>Payment History - <span id="hist_emp_name"></span></h3>
                <span class="modal-close" onclick="closeModal('paymentHistoryModal')">&times;</span>
            </div>
            <div class="modal-body">
                <div class="tbl-wrap">
                    <table class="payRole-table" style="min-width: 100%;">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Amount</th>
                                <th>Method</th>
                                <th>Notes</th>
                                <th>Paid By</th>
                            </tr>
                        </thead>
                        <tbody id="paymentHistoryBody">
                            {{-- Loaded via AJAX --}}
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('paymentHistoryModal')">Close</button>
            </div>
        </div>
    </div>

    <div class="modal-overlay" id="partialPaymentModal">
        <div class="modal">
            <div class="modal-hdr">
                <h3>Record Partial Payment</h3>
                <span class="modal-close" onclick="closeModal('partialPaymentModal')">&times;</span>
            </div>
            <form id="partialPaymentForm">
                @csrf
                <input type="hidden" name="payroll_id" id="partial_payroll_id">
                <div class="modal-body">
                    <div style="margin-bottom: 15px; padding: 10px; background: #f8fafc; border-radius: 8px;">
                        <div style="font-weight: 600; font-size: 14px;" id="partial_emp_name">Employee Name</div>
                        <div style="font-size: 12px; color: #64748b;">Net Salary: ₹<span
                                id="partial_net_salary">0.00</span></div>
                        <div style="font-size: 12px; color: #64748b;">Paid Already: ₹<span
                                id="partial_paid_already">0.00</span></div>
                        <div style="font-size: 14px; font-weight: 700; color: #e11d48; margin-top: 4px;">Pending: ₹<span
                                id="partial_pending_amount">0.00</span></div>
                    </div>

                    <div class="form-grid">
                        <div class="field span2">
                            <label class="lbl">Partial Amount to Pay</label>
                            <input type="number" name="amount" id="partial_pay_amount" step="0.01" required
                                placeholder="Enter amount">
                        </div>
                        <div class="field span2">
                            <label class="lbl">Payment Date</label>
                            <input type="date" name="payment_date" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="field span2">
                            <label class="lbl">Notes (Optional)</label>
                            <textarea name="notes" rows="2" placeholder="Any notes for this payment"></textarea>
                        </div>
                        <div class="field span2" style="display: flex; align-items: center; gap: 8px;">
                            <input type="checkbox" name="is_final" id="is_final" value="1">
                            <label for="is_final" style="font-size: 12px; cursor: pointer;">Mark as final payment (Status
                                will become Cleared)</label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline"
                        onclick="closeModal('partialPaymentModal')">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Payment</button>
                </div>
            </form>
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

        .badge-blue {
            background: #dbeafe;
            color: #1e40af;
        }
    </style>
    {{-- Travel Claim Payment History Modal --}}
    <div class="modal-overlay" id="claimPaymentHistoryModal">
        <div class="modal">
            <div class="modal-hdr">
                <h3>Claim Payment Trail - <span id="cl_hist_emp_name"></span></h3>
                <span class="modal-close" onclick="closeModal('claimPaymentHistoryModal')">&times;</span>
            </div>
            <div class="modal-body">
                <div class="tbl-wrap">
                    <table class="payRole-table" style="min-width: 100%;">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Amount</th>
                                <th>Method</th>
                                <th>Notes</th>
                                <th>Paid By</th>
                            </tr>
                        </thead>
                        <tbody id="claimPaymentHistoryBody">
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline"
                    onclick="closeModal('claimPaymentHistoryModal')">Close</button>
            </div>
        </div>
    </div>

    {{-- Travel Claim Partial Payment Modal --}}
    <div class="modal-overlay" id="claimPartialPaymentModal">
        <div class="modal">
            <div class="modal-hdr">
                <h3>Record Travel Payment</h3>
                <span class="modal-close" onclick="closeModal('claimPartialPaymentModal')">&times;</span>
            </div>
            <form id="claimPartialPaymentForm">
                <div class="modal-body">
                    <input type="hidden" id="cl_partial_claim_id">
                    <div
                        style="background:#f8f9fa; padding:15px; border-radius:8px; margin-bottom:20px; border-left:4px solid var(--primary);">
                        <div style="font-weight:600; color:var(--dark); font-size:16px;" id="cl_partial_emp_name"></div>
                        <div style="display:flex; justify-content:space-between; margin-top:10px;">
                            <span>Total Approved: <strong id="cl_partial_net"></strong></span>
                            <span>Paid So Far: <strong id="cl_partial_paid" style="color:var(--green);"></strong></span>
                        </div>
                        <div style="margin-top:5px; font-size:15px;">
                            Pending Balance: <strong id="cl_partial_pending" style="color:var(--red);"></strong>
                        </div>
                    </div>

                    <div class="form-grid">
                        <div class="field">
                            <label class="lbl">Amount to Pay (₹)</label>
                            <input type="number" id="cl_partial_amount" step="0.01" required
                                placeholder="Enter amount">
                        </div>
                        <div class="field">
                            <label class="lbl">Payment Date</label>
                            <input type="date" id="cl_partial_date" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="field">
                            <label class="lbl">Payment Method</label>
                            <select id="cl_partial_method">
                                <option value="Bank Transfer">Bank Transfer</option>
                                <option value="Cash">Cash</option>
                                <option value="UPI">UPI</option>
                                <option value="Cheque">Cheque</option>
                            </select>
                        </div>
                        <div class="field">
                            <label class="lbl">Notes</label>
                            <textarea id="cl_partial_notes" placeholder="Any remarks..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline"
                        onclick="closeModal('claimPartialPaymentModal')">Cancel</button>
                    <button type="submit" class="btn btn-primary">Confirm Payment</button>
                </div>
            </form>
        </div>
    </div>


    <div class="modal-overlay" id="claimHistoryModal">
        <div class="modal">
            <div class="modal-hdr">
                <h3>Travel Claim History - <span id="claim_emp_name"></span></h3>
                <span class="modal-close" onclick="closeModal('claimHistoryModal')">&times;</span>
            </div>
            <div class="modal-body">
                <div class="tbl-wrap">
                    <table class="payRole-table" style="min-width: 100%;">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Purpose</th>
                                <th>Mode</th>
                                <th>Amount</th>
                                <th>Method</th>
                                <th>Notes</th>
                                <th>Create By</th>
                            </tr>
                        </thead>
                        <tbody id="claimHistoryBody">
                            {{-- Loaded via AJAX --}}
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('claimHistoryModal')">Close</button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function updateQueryString(key, value) {
            let url = new URL(window.location.href);
            url.searchParams.set(key, value);
            return url.toString();
        }

        document.addEventListener('DOMContentLoaded', function() {

            const payrollView = document.querySelector('.payroll-view');
            const fnfView = document.querySelector('.fnf-view');
            const travelView = document.querySelector('.travel-claims-view');

            const btnPayroll = document.querySelector('.runPayroll');
            const btnTravel = document.querySelector('.runTravelPayroll');
            const btnFnf = document.querySelector('.runFnfPayroll');

            // 🔥 Detect current view from URL
            const view = new URLSearchParams(window.location.search).get('view') || 'payroll';

            // Hide all first
            payrollView.style.display = 'none';
            fnfView.style.display = 'none';
            travelView.style.display = 'none';

            // Show active view
            if (view === 'travel') {
                travelView.style.display = 'block';
            } else if (view === 'fnf') {
                fnfView.style.display = 'block';
            } else {
                payrollView.style.display = 'block';
            }

            // Button click → update URL
            btnPayroll.addEventListener('click', function() {
                window.location.href = updateQueryString('view', 'payroll');
            });

            btnTravel.addEventListener('click', function() {
                window.location.href = updateQueryString('view', 'travel');
            });

            btnFnf.addEventListener('click', function() {
                window.location.href = updateQueryString('view', 'fnf');
            });

        });

        function openApproveModal(id, amount) {
            let url = "{{ url('admin/payroll/claim') }}/" + id + "/approve";
            document.getElementById('approveForm').action = url;
            document.getElementById('approveFormAmount').value = amount;

            closeModal('claimHistoryModal');
            document.getElementById('ApprovedclaimsModal').style.display = 'flex';
        }

        function openRejectModal(id) {
            let url = "{{ url('admin/payroll/claim') }}/" + id + "/reject";
            document.getElementById('rejectForm').action = url;

            closeModal('claimHistoryModal');
            document.getElementById('RejectedclaimsModal').style.display = 'flex';
        }

        function openApproveClaimModal(id, month, year, amount) {
            let url = "{{ route('staff.payroll.emp-claim.approve', ':id') }}"
                .replace(':id', id);
            document.getElementById('approveEmpClaimForm').action = url;
            document.getElementById('ac_month').value = month;
            document.getElementById('ac_year').value = year;
            document.getElementById('approved_amount_form').value = amount;
            document.getElementById('ApprovedEmpClaimsModal').style.display = 'flex';
        }

        function openRejectCLaimModal(id, month, year) {
            let url = "{{ url('admin/payroll/emp-claim') }}/" + id + "/reject";
            document.getElementById('rejectEmpClaimForm').action = url;

            document.getElementById('rc_month').value = month;
            document.getElementById('rc_year').value = year;

            document.getElementById('RejectedEmpClaimsModal').style.display = 'flex';
        }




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


        @if (session('success'))
            Swal.fire({
                title: 'Success!',
                text: "{{ session('success') }}",
                icon: 'success',
                timer: 3000,
                showConfirmButton: false
            });
        @endif

        @if (session('error'))
            Swal.fire({
                title: 'Error!',
                text: "{{ session('error') }}",
                icon: 'error'
            });
        @endif

        document.querySelectorAll('.status-change').forEach(function(select) {
            select.addEventListener('change', function() {
                let status = this.value;
                let payrollId = this.dataset.id;
                let netSalary = parseFloat(this.dataset.net);
                let paidAmount = parseFloat(this.dataset.paid);
                let empName = this.dataset.name;
                let pending = netSalary - paidAmount;
                let prevValue = this.getAttribute('data-prev') || 'pending';

                if (status === 'partial_payment') {
                    document.getElementById('partial_payroll_id').value = payrollId;
                    document.getElementById('partial_emp_name').textContent = empName;
                    document.getElementById('partial_net_salary').textContent = netSalary.toLocaleString();
                    document.getElementById('partial_paid_already').textContent = paidAmount
                        .toLocaleString();
                    document.getElementById('partial_pending_amount').textContent = pending
                        .toLocaleString();
                    document.getElementById('partial_pay_amount').max = pending;

                    openModal('partialPaymentModal');
                    this.value = prevValue;
                    return;
                }

                let confirmTitle = 'Update status?';
                let confirmText = `Are you sure you want to change status to ${status}?`;
                let confirmBtn = 'Yes, Update';

                if (status === 'processed') {
                    confirmTitle = 'Confirm Full Payment?';
                    confirmText =
                        `You are marking this payroll for ${empName} as Cleared. A payment record of ₹${pending.toLocaleString()} will be created.`;
                    confirmBtn = 'Yes, Confirm Payment';
                }

                Swal.fire({
                    title: confirmTitle,
                    text: confirmText,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: status === 'processed' ? '#10b981' : '#3085d6',
                    confirmButtonText: confirmBtn
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Use AJAX for status update too
                        let url = "{{ url('admin/payroll') }}/" + payrollId;
                        let formData = new FormData();
                        formData.append('_token', '{{ csrf_token() }}');
                        formData.append('_method', 'PUT');
                        formData.append('status', status);

                        fetch(url, {
                                method: 'POST', // Method spoofing via _method
                                headers: {
                                    'Accept': 'application/json'
                                },
                                body: formData
                            })
                            .then(res => res.json())
                            .then(data => {

                                Swal.fire('Success', 'Status updated successfully', 'success')
                                    .then(() => location.reload());
                            })
                            .catch(err => {
                                console.error(err);
                                Swal.fire('Error', 'Failed to update status', 'error');
                                this.value = prevValue;
                            });
                    } else {
                        this.value = prevValue;
                    }
                });
            });

            select.setAttribute('data-prev', select.value);
        });

        // Handle Partial Payment Submission
        document.getElementById('partialPaymentForm').onsubmit = function(e) {
            e.preventDefault();
            let id = document.getElementById('partial_payroll_id').value;
            let url = "{{ url('admin/payroll') }}/" + id + "/payment";

            fetch(url, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: new FormData(this)
                })
                .then(res => res.json())
                .then(data => {
                    if (data.status) {
                        closeModal('partialPaymentModal');
                        Swal.fire('Success', data.message, 'success').then(() => location.reload());
                    } else {
                        // Close modal first as requested, then show alert, then show modal again
                        closeModal('partialPaymentModal');
                        Swal.fire('Error', data.message, 'error').then(() => {
                            openModal('partialPaymentModal');
                        });
                    }
                })
                .catch(err => {
                    console.error(err);
                    closeModal('partialPaymentModal');
                    Swal.fire('Error', 'Something went wrong', 'error').then(() => {
                        openModal('partialPaymentModal');
                    });
                });
        };


        // View Payment History
        function viewPaymentHistory(id, name) {
            document.getElementById('hist_emp_name').textContent = name;
            const body = document.getElementById('paymentHistoryBody');
            body.innerHTML = '<tr><td colspan="5" style="text-align:center;">Loading history...</td></tr>';

            openModal('paymentHistoryModal');

            fetch("{{ url('admin/payroll') }}/" + id + "/payments")
                .then(res => res.json())
                .then(data => {
                    if (data.status && data.data.length > 0) {
                        let html = '';
                        data.data.forEach(p => {
                            html += `
                    <tr>
                        <td>${new Date(p.payment_date).toLocaleDateString()}</td>
                        <td style="font-weight:700;">₹${parseFloat(p.amount).toLocaleString()}</td>
                        <td>${p.payment_method || '-'}</td>
                        <td>${p.notes || '-'}</td>
                        <td>${p.payer ? (p.payer.name || 'Admin') : '-'}</td>
                    </tr>
                `;
                        });
                        body.innerHTML = html;
                    } else {
                        body.innerHTML =
                            '<tr><td colspan="5" style="text-align:center; padding: 20px;">No payment records found.</td></tr>';
                    }
                })
                .catch(err => {
                    console.error(err);
                    body.innerHTML =
                        '<tr><td colspan="5" style="text-align:center; color: red;">Failed to load history.</td></tr>';
                });
        }


        document.addEventListener('DOMContentLoaded', function() {

            const payrollForm = document.querySelector('#runPayrollModal form');

            if (payrollForm) {

                payrollForm.addEventListener('submit', function() {

                    const btn = this.querySelector('.processPayrollBtn');

                    if (btn) {

                        btn.disabled = true;

                        btn.querySelector('.btn-label').style.display = 'none';

                        btn.querySelector('.btn-loading').style.display = 'inline-flex';
                    }

                });

            }

        });

        // Travel Claim Status Change Handler
        document.querySelectorAll('.claim-status-change').forEach(select => {
            select.addEventListener('change', function() {
                const claimId = this.getAttribute('data-id');
                const net = parseFloat(this.getAttribute('data-net'));
                const paid = parseFloat(this.getAttribute('data-paid'));
                const pending = net - paid;
                const employeeName = this.getAttribute('data-name');
                const newStatus = this.value;
                const url = "{{ url('admin/payroll/claim') }}/" + claimId;

                if (newStatus === 'partial_payment') {
                    document.getElementById('cl_partial_claim_id').value = claimId;
                    document.getElementById('cl_partial_emp_name').textContent = employeeName;
                    document.getElementById('cl_partial_net').textContent = '₹' + net.toLocaleString();
                    document.getElementById('cl_partial_paid').textContent = '₹' + paid.toLocaleString();
                    document.getElementById('cl_partial_pending').textContent = '₹' + pending
                        .toLocaleString();
                    document.getElementById('cl_partial_amount').value = pending;
                    document.getElementById('cl_partial_amount').max = pending;

                    openModal('claimPartialPaymentModal');
                    this.value = 'approved';
                    return;
                }

                if (newStatus === 'cleared') {
                    Swal.fire({
                        title: 'Confirm Full Clearance?',
                        text: `You are marking this claim for ${employeeName} as fully paid. A payment of ₹${pending.toLocaleString()} will be recorded automatically.`,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Yes, Mark as Paid'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            updateClaimStatus(url, 'cleared');
                        } else {
                            this.value = 'approved';
                        }
                    });
                    return;
                }

                if (newStatus === 'approved') {
                    updateClaimStatus(url, 'approved');
                }
            });
        });


        function updateClaimStatus(url, status) {
            fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        _method: 'PUT',
                        status: status
                    })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.status) {
                        Swal.fire('Success', data.message, 'success').then(() => location.reload());
                    } else {
                        Swal.fire('Error', data.message, 'error');
                    }
                });
        }

        // Travel Claim Partial Payment Submission
        document.getElementById('claimPartialPaymentForm').onsubmit = function(e) {
            e.preventDefault();
            let id = document.getElementById('cl_partial_claim_id').value;
            let url = "{{ url('admin/payroll/claim') }}/" + id + "/payment";

            fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        amount: document.getElementById('cl_partial_amount').value,
                        payment_date: document.getElementById('cl_partial_date').value,
                        payment_method: document.getElementById('cl_partial_method').value,
                        notes: document.getElementById('cl_partial_notes').value,
                        status: 'partial_payment'
                    })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.status) {
                        closeModal('claimPartialPaymentModal');
                        Swal.fire('Success', data.message, 'success').then(() => location.reload());
                    } else {
                        Swal.fire('Error', data.message, 'error');
                    }
                });
        };

        function viewClaimPaymentHistory(id, name) {
            document.getElementById('cl_hist_emp_name').textContent = name;
            const body = document.getElementById('claimPaymentHistoryBody');
            body.innerHTML = '<tr><td colspan="5" style="text-align:center;">Loading history...</td></tr>';

            openModal('claimPaymentHistoryModal');

            fetch("{{ url('admin/payroll/claim') }}/" + id + "/payments")
                .then(res => res.json())
                .then(data => {
                    if (data.status && data.data.length > 0) {
                        let html = '';
                        data.data.forEach(p => {
                            html += `
                    <tr>
                        <td>${new Date(p.payment_date).toLocaleDateString()}</td>
                        <td style="font-weight:700;">₹${parseFloat(p.amount).toLocaleString()}</td>
                        <td>${p.payment_method || '-'}</td>
                        <td>${p.notes || '-'}</td>
                        <td>${p.payer ? (p.payer.name || 'Admin') : '-'}</td>
                    </tr>
                `;
                        });
                        body.innerHTML = html;
                    } else {
                        body.innerHTML =
                            '<tr><td colspan="5" style="text-align:center; padding: 20px;">No payment records found.</td></tr>';
                    }
                });
        }
        // Open Travel Claim Details Modal
        function openDetailsModal(name, employee_id, month, year) {
            const body = document.getElementById('claimHistoryBody');
            body.innerHTML = '<tr><td colspan="6" style="text-align:center;">Loading claims...</td></tr>';
            document.getElementById('claim_emp_name').textContent = name;
            openModal('claimHistoryModal');

            const url = "{{ route('admin.payroll.ta.detail') }}?employee_id=" + employee_id + '&month=' + month +
                '&year=' + year;
            fetch(url, {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json'
                    }
                })
                .then(res => res.json())
                .then(data => {
                    if (data.status && data.claims && data.claims.length > 0) {
                        let html = '';
                        data.claims.forEach(c => {
                            // let btn = '';
                            // if(c.status == 'pending'){

                            //     btn = `
                        //         <button class="btn btn-green btn-xs"
                        //             onclick="openApproveModal(${c.id}, ${parseFloat(c.amount_claimed).toLocaleString()})">✅ Approve</button>

                        //         <button class="btn btn-danger btn-xs"
                        //             onclick="openRejectModal(${c.id})">❌ Reject</button>
                        //     `;
                            // }
                            html += `
                <tr>
                    <td>${c.travel_date}</td>
                    <td>${c.purpose}</td>
                    <td>${c.mode}</td>                    
                    <td>₹${parseFloat(c.amount_claimed).toLocaleString()}</td>
                    <td>${c.status}</td>
                    <td>${c.note ?? ''}</td>
                    <td>${c.employee_name ?? ''}</td>                    
                </tr>`;
                        });
                        body.innerHTML = html;
                    } else {
                        body.innerHTML =
                            '<tr><td colspan="5" style="text-align:center; padding:20px;">No claim records found.</td></tr>';
                    }
                })
                .catch(err => {
                    console.error(err);
                    body.innerHTML =
                        '<tr><td colspan="5" style="text-align:center; color:red;">Failed to load claims.</td></tr>';
                });
        }
        // Payment status filter: apply client-side on load and submit form on change
        document.addEventListener('DOMContentLoaded', function() {
            const statusSelect = document.getElementById('payment_status');

            function filterRowsByStatus(status) {
                document.querySelectorAll('.payRole-table tbody tr').forEach(function(tr) {
                    if (!status) {
                        tr.style.display = '';
                        return;
                    }
                    const row = tr.dataset.status || tr.getAttribute('data-status') || '';
                    if (row === status) tr.style.display = '';
                    else tr.style.display = 'none';
                });
            }

            if (statusSelect) {
                // Apply initial filter for the selected value
                filterRowsByStatus(statusSelect.value);

                // When user changes selection, submit form so server can persist/filter server-side
                statusSelect.addEventListener('change', function() {
                    const form = this.closest('form');
                    if (form) form.submit();
                });
            }

        });

        // ==================== ARREAR FUNCTIONS ====================

        function openAddArrearModal(payrollId, employeeName) {
            document.getElementById('arrear_payroll_id').value = payrollId;
            document.getElementById('arrear_id').value = '';
            document.getElementById('arrear_amount').value = '';
            document.getElementById('arrear_description').value = '';
            document.getElementById('arrearModalTitle').textContent = 'Add Arrear Payment';
            document.getElementById('arrearEmpName').textContent = employeeName;
            document.getElementById('deleteArrearBtn').style.display = 'none';

            // Get month/year from table row
            const row = document.querySelector(`tr[data-payroll-id="${payrollId}"]`) ||
                event.target.closest('tr');
            if (row) {
                const monthYear = row.querySelector('td:nth-child(2)')?.textContent || '';
                document.getElementById('arrearMonthYear').textContent = 'Month: ' + monthYear.trim();
            }

            openModal('arrearModal');
        }

        function editArrear(payrollId, arrearId, amount, description) {
            document.getElementById('arrear_payroll_id').value = payrollId;
            document.getElementById('arrear_id').value = arrearId;
            document.getElementById('arrear_amount').value = amount;
            document.getElementById('arrear_description').value = description;
            document.getElementById('arrearModalTitle').textContent = 'Edit Arrear Payment';
            document.getElementById('deleteArrearBtn').style.display = 'inline-block';

            // Get employee name from table row
            const row = event.target.closest('tr');
            if (row) {
                const empName = row.querySelector('td:first-child')?.textContent || 'Employee';
                const monthYear = row.querySelector('td:nth-child(2)')?.textContent || '';
                document.getElementById('arrearEmpName').textContent = empName.trim();
                document.getElementById('arrearMonthYear').textContent = 'Month: ' + monthYear.trim();
            }

            openModal('arrearModal');
        }

        // Handle Arrear Form Submission
        document.getElementById('arrearForm').onsubmit = function(e) {
            e.preventDefault();

            const payrollId = document.getElementById('arrear_payroll_id').value;
            const arrearId = document.getElementById('arrear_id').value;

            let basePayrollUrl = "{{ request()->is('staff/*') ? url('staff/payroll') : url('admin/payroll') }}";
            let url = basePayrollUrl + "/" + payrollId + "/arrear";

            let formData = new FormData(this);

            if (arrearId) {
                url = basePayrollUrl + "/arrear/" + arrearId;

                // Laravel PUT method spoofing
                formData.append('_method', 'PUT');
            }

            fetch(url, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: formData
                })
                .then(res => res.json())
                .then(data => {
                    if (data.status) {
                        closeModal('arrearModal');

                        Swal.fire(
                            'Success',
                            data.message,
                            'success'
                        ).then(() => location.reload());
                    } else {
                        Swal.fire(
                            'Error',
                            data.message || 'Failed to save arrear',
                            'error'
                        );
                    }
                })
                .catch(err => {
                    console.error(err);
                    Swal.fire(
                        'Error',
                        'Something went wrong',
                        'error'
                    );
                });
        };

        // Delete Arrear Payment
        document.getElementById('deleteArrearBtn').onclick = function() {
            const arrearId = document.getElementById('arrear_id').value;
            if (!arrearId) return;
            closeModal('arrearModal');

            Swal.fire({
                title: 'Are you sure?',
                text: "You want to delete this arrear payment?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    let basePayrollUrl =
                        "{{ request()->is('staff/*') ? url('staff/payroll') : url('admin/payroll') }}";
                    let url = basePayrollUrl + "/arrear/" + arrearId;

                    fetch(url, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json',
                                'Content-Type': 'application/json'
                            }
                        })
                        .then(res => res.json())
                        .then(data => {
                            if (data.status) {
                                closeModal('arrearModal');
                                Swal.fire(
                                    'Deleted!',
                                    data.message,
                                    'success'
                                ).then(() => location.reload());
                            } else {
                                Swal.fire(
                                    'Error',
                                    data.message || 'Failed to delete arrear',
                                    'error'
                                );
                            }
                        })
                        .catch(err => {
                            console.error(err);
                            Swal.fire(
                                'Error',
                                'Something went wrong',
                                'error'
                            );
                        });
                }
            });
        };
    </script>
@endpush
