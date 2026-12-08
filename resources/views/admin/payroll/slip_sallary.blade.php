
{{-- @extends('layouts.admin')

@section('content')

<div class="payroll-slip-box">
    {!! $salarySlip !!}
</div>

@endsection --}}


@extends('layouts.admin')
@section('title', 'Payroll Slip')
@section('page-title', 'Payroll Slip')
@section('page-sub', 'Detailed salary breakdown')

@section('content')

<div class="payroll-slip-box">

    @if(!empty($salarySlip))

        {{-- Custom Template --}}
        {!! $salarySlip !!}

    @else


     @include('layouts.colour_theme')


        @php
            $tenantId = getTenantId();
            $tenant = \App\Models\Tenant::where('id', $tenantId)->first();
        @endphp

        <style>

            /* :root {
                --y: var(--y);
                --yd: #C49A00;
                --yl: #FFFADC;
                --k: #0A0A0A;
                --k2: #141414;
                --k3: #1E1E1E;
                --w: #FFFFFF;
                --g1: #F5F4F0;
                --g2: #E8E6DF;
                --text: #1A1A1A;
                --muted: #7A7672;
                --border: #E0DDD5;
                --green: #1A9E5C;
                --red: #D93B3B;
                --radius: 10px;
            } */

            * {
                box-sizing: border-box;
                margin: 0;
                padding: 0;
            }

            body {
                font-family: 'DM Sans', sans-serif;
                background: var(--g1);
                color: var(--text);
            }

            /* ── GENERATOR PANEL ── */
            .gen-wrap {
                max-width: 1200px;
                margin: 0 auto;
                padding: 28px 20px;
                display: grid;
                grid-template-columns: 420px 1fr;
                gap: 24px;
                align-items: start;
            }

            .gen-panel {
                background: var(--w);
                border-radius: 14px;
                box-shadow: 0 4px 24px rgba(0, 0, 0, 0.08);
                overflow: hidden;
                position: sticky;
                top: 20px;
            }

            .gen-panel-hdr {
                background: var(--k);
                padding: 18px 22px;
            }

            .gen-panel-hdr h2 {
                font-family: 'Syne', sans-serif;
                font-size: 16px;
                font-weight: 800;
                color: var(--y);
            }

            .gen-panel-hdr p {
                font-size: 11.5px;
                color: rgba(255, 255, 255, 0.45);
                margin-top: 3px;
            }

            .gen-body {
                padding: 20px;
                max-height: calc(100vh - 120px);
                overflow-y: auto;
            }

            .field-group {
                margin-bottom: 16px;
            }

            .field-group-title {
                font-size: 10px;
                font-weight: 700;
                letter-spacing: 1.2px;
                text-transform: uppercase;
                color: var(--yd);
                padding: 8px 0 10px;
                border-bottom: 1.5px solid var(--yl);
                margin-bottom: 12px;
                display: flex;
                align-items: center;
                gap: 6px;
            }

            .field {
                margin-bottom: 10px;
            }

            .field label {
                display: block;
                font-size: 11px;
                font-weight: 600;
                color: var(--muted);
                text-transform: uppercase;
                letter-spacing: 0.4px;
                margin-bottom: 5px;
            }

            .field input,
            .field select {
                width: 100%;
                border: 1.5px solid var(--border);
                border-radius: 7px;
                padding: 8px 11px;
                font-family: 'DM Sans', sans-serif;
                font-size: 13px;
                background: var(--g1);
                color: var(--text);
                outline: none;
                transition: all 0.15s;
            }

            .field input:focus,
            .field select:focus {
                border-color: var(--yd);
                background: var(--w);
                box-shadow: 0 0 0 3px rgba(245, 196, 0, 0.12);
            }

            .field-row {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 8px;
            }

            .calc-box {
                background: var(--yl);
                border: 1.5px solid var(--y);
                border-radius: 8px;
                padding: 12px 14px;
                margin-top: 14px;
            }

            .calc-row {
                display: flex;
                justify-content: space-between;
                font-size: 12.5px;
                padding: 3px 0;
            }

            .calc-row.total {
                font-weight: 700;
                font-size: 13.5px;
                border-top: 1.5px solid var(--yd);
                margin-top: 6px;
                padding-top: 8px;
                color: var(--green);
            }

            .calc-row.deduct {
                color: var(--red);
            }

            .calc-row.net {
                color: var(--k);
                font-size: 15px;
                font-family: 'Syne', sans-serif;
                border-top: 2px solid var(--k);
                margin-top: 6px;
                padding-top: 8px;
            }

            .btn-generate {
                width: 100%;
                padding: 13px;
                background: var(--y);
                color: var(--k);
                border: none;
                border-radius: 8px;
                font-family: 'Syne', sans-serif;
                font-size: 14px;
                font-weight: 800;
                cursor: pointer;
                margin-top: 14px;
                transition: all 0.2s;
                letter-spacing: 0.3px;
            }

            .btn-generate:hover {
                background: var(--yd);
                color: var(--w);
            }

            /* ── SLIP PREVIEW ── */
            .slip-preview-wrap {
                position: relative;
            }

            .preview-toolbar {
                background: var(--k3);
                border-radius: 10px 10px 0 0;
                padding: 12px 18px;
                display: flex;
                align-items: center;
                justify-content: space-between;
            }

            .preview-toolbar span {
                font-size: 12px;
                color: rgba(255, 255, 255, 0.5);
            }

            .btn-print,
            .btn-download {
                padding: 8px 16px;
                border-radius: 6px;
                font-family: 'DM Sans', sans-serif;
                font-size: 12px;
                font-weight: 600;
                cursor: pointer;
                border: none;
                transition: all 0.15s;
            }

            .btn-print {
                background: rgba(255, 255, 255, 0.08);
                color: rgba(255, 255, 255, 0.7);
                margin-right: 6px;
            }

            .btn-download {
                background: var(--y);
                color: var(--k);
            }

            /* ── LEGAL NOTE ── */
            .legal-note {
                background: #fff8e1;
                border: 1.5px solid var(--y);
                border-radius: 8px;
                padding: 12px 14px;
                margin-top: 14px;
                font-size: 11.5px;
                color: #7a5c00;
                line-height: 1.6;
            }

            .legal-note strong {
                color: var(--k);
            }

            /* ═══════════════════════════════════════
                                                                                SALARY SLIP DOCUMENT STYLES
                                                                                (Print-ready — do not change)
                                                                            ═══════════════════════════════════════ */
            #salary-slip {
                background: var(--w);
                width: 100%;
                font-family: 'DM Sans', sans-serif;
                font-size: 12px;
                color: #111;
                border-radius: 0 0 10px 10px;
                overflow: hidden;
            }

            /* LETTERHEAD */
            .slip-header {
                background: var(--k2);
                padding: 22px 30px 18px;
                display: flex;
                align-items: center;
                justify-content: space-between;
            }

            .slip-logo-block {
                display: flex;
                align-items: center;
                gap: 14px;
            }

            .slip-logo-icon {
                width: 42px;
                height: 42px;
                background: var(--y);
                border-radius: 10px;
                display: flex;
                align-items: center;
                justify-content: center;
                font-family: 'Syne', sans-serif;
                font-size: 18px;
                font-weight: 800;
                color: #0A0A0A;
            }

            .slip-company-name {
                font-family: 'Syne', sans-serif;
                font-size: 18px;
                font-weight: 800;
                color: var(--y);
            }

            .slip-company-sub {
                font-size: 10px;
                color: rgba(255, 255, 255, 0.45);
                margin-top: 2px;
                letter-spacing: 0.3px;
            }

            .slip-header-right {
                text-align: right;
            }

            .slip-payslip-label {
                background: var(--y);
                color: #0A0A0A;
                font-family: 'Syne', sans-serif;
                font-size: 11px;
                font-weight: 800;
                padding: 4px 12px;
                border-radius: 20px;
                letter-spacing: 0.8px;
                text-transform: uppercase;
            }

            .slip-period {
                font-size: 11px;
                color: rgba(255, 255, 255, 0.5);
                margin-top: 6px;
            }

            /* EMPLOYEE INFO BAR */
            .slip-emp-bar {
                background: #F5F4F0;
                padding: 14px 30px;
                display: grid;
                grid-template-columns: repeat(4, 1fr);
                gap: 14px;
                border-bottom: 2px solid var(--y);
            }

            .slip-emp-field {}

            .slip-emp-label {
                font-size: 9px;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: 0.8px;
                color: #7A7672;
                margin-bottom: 3px;
            }

            .slip-emp-val {
                font-size: 12.5px;
                font-weight: 600;
                color: #0A0A0A;
            }

            /* EARNINGS / DEDUCTIONS TABLE */
            .slip-body {
                padding: 20px 30px;
            }

            .slip-tables {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 16px;
            }

            .slip-table-title {
                font-family: 'Syne', sans-serif;
                font-size: 11px;
                font-weight: 800;
                text-transform: uppercase;
                letter-spacing: 0.8px;
                padding: 8px 12px;
                color: #fff;
                margin-bottom: 0;
            }

            .earnings-title {
                background: var(--k2);
            }

            .deductions-title {
                background: #D93B3B;
            }

            .slip-table {
                width: 100%;
                border-collapse: collapse;
            }

            .slip-table thead th {
                background: var(--y);
                color: #0A0A0A;
                font-size: 9px;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: 0.6px;
                padding: 6px 10px;
                text-align: left;
            }

            .slip-table thead th:last-child {
                text-align: right;
            }

            .slip-table tbody tr {
                border-bottom: 1px solid #E8E6DF;
            }

            .slip-table tbody tr:last-child {
                border-bottom: none;
            }

            .slip-table tbody td {
                padding: 7px 10px;
                font-size: 12px;
            }

            .slip-table tbody td:last-child {
                text-align: right;
                font-family: 'DM Mono', monospace;
                font-size: 11.5px;
            }

            .slip-table tfoot td {
                padding: 8px 10px;
                font-weight: 700;
                font-size: 12.5px;
                background: #F5F4F0;
                border-top: 2px solid #E0DDD5;
            }

            .slip-table tfoot td:last-child {
                text-align: right;
                font-family: 'DM Mono', monospace;
            }

            /* NET PAY BOX */
            .slip-net {
                margin-top: 16px;
                background: var(--k2);
                border-radius: 10px;
                padding: 16px 20px;
                display: flex;
                align-items: center;
                justify-content: space-between;
            }

            .slip-net-label {
                font-size: 11px;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: 1px;
                color: rgba(255, 255, 255, 0.5);
            }

            .slip-net-amount {
                font-family: 'Syne', sans-serif;
                font-size: 26px;
                font-weight: 800;
                color: var(--y);
            }

            .slip-net-words {
                font-size: 11.5px;
                color: rgba(255, 255, 255, 0.6);
                margin-top: 3px;
                font-style: italic;
            }

            .slip-net-breakdown {
                text-align: right;
            }

            /* WORKING DAYS ROW */
            .slip-days-row {
                display: grid;
                grid-template-columns: repeat(4, 1fr);
                gap: 10px;
                margin-top: 14px;
                background: #F5F4F0;
                border-radius: 8px;
                padding: 12px 16px;
            }

            .slip-day-item {
                text-align: center;
            }

            .slip-day-label {
                font-size: 9px;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: 0.6px;
                color: #7A7672;
                margin-bottom: 3px;
            }

            .slip-day-val {
                font-family: 'DM Mono', monospace;
                font-size: 16px;
                font-weight: 500;
                color: #0A0A0A;
            }

            /* TAX REGIME + FOOTER */
            .slip-footer {
                padding: 14px 30px 20px;
                border-top: 1px solid #E8E6DF;
                margin-top: 4px;
            }

            .slip-regime-tag {
                display: inline-block;
                background: #E8F5E9;
                color: #1A9E5C;
                border: 1px solid #b8ebd2;
                border-radius: 20px;
                font-size: 10px;
                font-weight: 700;
                padding: 2px 10px;
                text-transform: uppercase;
                letter-spacing: 0.4px;
            }

            .slip-notice {
                font-size: 10px;
                color: #7A7672;
                margin-top: 8px;
                line-height: 1.6;
            }

            .slip-sig-row {
                display: grid;
                grid-template-columns: 1fr 1fr 1fr;
                gap: 20px;
                margin-top: 20px;
                padding-top: 14px;
                border-top: 1px dashed #E0DDD5;
            }

            .slip-sig-box {
                text-align: center;
            }

            .slip-sig-line {
                border-top: 1.5px solid #111;
                width: 80%;
                margin: 28px auto 6px;
            }

            .slip-sig-label {
                font-size: 10px;
                color: #7A7672;
                font-weight: 600;
                text-transform: uppercase;
                letter-spacing: 0.4px;
            }

            .slip-watermark {
                text-align: center;
                padding: 10px;
                font-size: 9.5px;
                color: #aaa;
                background: #fafafa;
                border-top: 1px solid #eee;
                font-style: italic;
                letter-spacing: 0.2px;
            }

            .badge-pf {
                background: #fff3e0;
                var(--w)-space: wrap;
                color: #e07a00;
                border: 1px solid #ffd0a0;
                font-size: 9px;
                font-weight: 700;
                padding: 2px 8px;
                border-radius: 10px;
                text-transform: uppercase;
            }

            .badge-esi {
                background: #fff3e0;
                color: #e07a00;
                border: 1px solid #ffd0a0;
                font-size: 9px;
                font-weight: 700;
                padding: 2px 8px;
                border-radius: 10px;
                text-transform: uppercase;
            }

            /* ── PRINT STYLES ── */
            @media print {

                /* ── BASIC RESET ── */
                body {
                    background: var(--w) !important;
                }

                html,
                body {
                    height: auto !important;
                    overflow: visible !important;
                }

                /* ── HIDE UI ELEMENTS ── */
                .gen-wrap {
                    display: block !important;
                    padding: 0 !important;
                }

                .gen-panel,
                .preview-toolbar,
                .legal-note {
                    display: none !important;
                }

                .topbar {
                    display: none !important;
                }

                .gen-body {
                    max-height: none !important;
                    overflow: visible !important;
                }

                /* ── SLIP CONTAINER ── */
                .payroll-slip-box,
                .slip-preview-wrap {
                    height: auto !important;
                    overflow: visible !important;
                    display: block !important;
                    box-shadow: none !important;
                }

                #salary-slip {
                    font-size: 11px !important;
                    width: 100% !important;
                    max-width: 100% !important;
                    height: auto !important;
                    overflow: visible !important;
                    display: block !important;
                }

                /* ── DESKTOP LAYOUT FORCE ── */
                .slip-header {
                    flex-direction: row !important;
                    align-items: center !important;
                }

                .slip-header-right {
                    text-align: right !important;
                }

                .slip-emp-bar {
                    grid-template-columns: repeat(4, 1fr) !important;
                    padding: 14px 30px !important;
                }

                .slip-tables {
                    grid-template-columns: 1fr 1fr !important;
                }

                .slip-days-row {
                    grid-template-columns: repeat(4, 1fr) !important;
                }

                .slip-day-item {
                    text-align: center !important;
                }

                .slip-body {
                    padding: 20px 30px !important;
                }

                .slip-sig-row {
                    grid-template-columns: repeat(3, 1fr) !important;
                }

                .slip-table tbody td:last-child {
                    text-align: right !important;
                }

                .slip-net {
                    flex-wrap: nowrap !important;
                }

                /* ── PAGE BREAK CONTROL ── */
                .slip-footer {
                    padding: 14px 30px 20px !important;
                    page-break-inside: avoid !important;
                    break-inside: avoid !important;
                }

                .slip-sig-row {
                    page-break-inside: avoid !important;
                    break-inside: avoid !important;
                }

                .slip-watermark {
                    page-break-before: avoid !important;
                    break-before: avoid !important;
                }

                .slip-net {
                    page-break-inside: avoid !important;
                    break-inside: avoid !important;
                }

                /* ── COLOR PRINT FIX ── */
                .slip-header,
                .slip-emp-bar,
                .slip-table thead th,
                .slip-net,
                .earnings-title,
                .deductions-title {
                    -webkit-print-color-adjust: exact !important;
                    print-color-adjust: exact !important;
                }
            }
        </style>

        <style>
            .content,
            .main-content,
            .page-content,
            .payroll-slip-box {
                overflow-y: auto;
            }

            /* responsive css start  */

            @media(max-width:1199px) {
                .slip-net {
                    flex-wrap: wrap;
                    gap: 10px;
                }
            }

            @media(max-width:991px) {
                .slip-tables {
                    grid-template-columns: 1fr;
                }

                .slip-body {
                    padding: 20px 20px;
                }

                .slip-header {
                    flex-direction: column;
                    align-items: start;
                    gap: 10px;
                }

                .slip-header-right {
                    text-align: left;
                }

                .slip-footer {
                    padding: 14px 20px 20px;
                }

                .slip-emp-bar {
                    grid-template-columns: repeat(2, 1fr);
                    padding: 14px 14px;
                }

                .slip-days-row {
                    grid-template-columns: repeat(2, 1fr);
                }

                .slip-day-item {
                    text-align: start;
                }
            }


            @media(max-width:575px) {
                .preview-toolbar {
                    flex-wrap: wrap;
                    gap: 10px;
                }

                .slip-sig-row {
                    grid-template-columns: repeat(2, 1fr);
                    gap: 10px;
                }

                .slip-table tbody td:last-child {
                    text-align: left;
                }

                .badge-pf {
                    var(--w)-space: nowrap;
                }

                .slip-logo-block {
                    flex-wrap: wrap;
                }
            }
        </style>

        <div class="payroll-slip-box">
            <div class="slip-preview-wrap">
                {{-- <div class="preview-toolbar">
                    <span>📄 Live Preview — Salary Slip</span>
                    <div>
                        <button class="btn-print" onclick="printSlip()">🖨 Print</button>
                        <button class="btn-download" onclick="downloadPDF()">↓ Download PDF</button>
                    </div>
                </div> --}}
                @include('admin.components.salary_slip')

                <!-- THE ACTUAL SLIP -->
                <div id="salary-slip">

                    <!-- LETTERHEAD -->
                    <div class="slip-header">
                        <div class="slip-logo-block">
                            <div>
                                <div class="slip-company-name">
                                
                    
                                    {{-- @if($tenant && $tenant?->logo)
                                        <img src="{{ Storage::disk('s3')->url($tenant->logo) }}"
                                            style="height:30px;width:auto;"
                                            alt="Logo">
                                    @endif --}}

                                    @if(!empty($companyLogo))
                                        <img src="{{ $companyLogo }}"
                                            style="height:30px;width:auto;"
                                            alt="Logo">
                                    @endif
                                    {{-- *******FDfdsfsdf*****dfd --}}
                                </div>
                                <div class="slip-company-sub">{{ $tenant->address ?? '' }}</div>
                                <div class="slip-company-sub">{{ $tenant->email ?? ''}}</div>
                            </div>
                        </div>
                        <div class="slip-header-right">
                            <div class="slip-payslip-label">Pay Slip</div>
                            <div class="slip-period" id="slip-period">
                                {{ date('F Y', mktime(0, 0, 0, $payroll->month, 1, $payroll->year)) }}</div>
                            <div style="font-size:10px;color:rgba(255,255,255,0.3);margin-top:4px;">Confidential — For Employee
                                Use Only</div>
                        </div>
                    </div>

                    <!-- EMPLOYEE INFO BAR -->
                    <div class="slip-emp-bar">
                        <div class="slip-emp-field">
                            <div class="slip-emp-label">Employee Name</div>
                            <div class="slip-emp-val" id="slip-name">{{ $payroll->employee->full_name }}</div>
                        </div>
                        <div class="slip-emp-field">
                            <div class="slip-emp-label">Employee ID</div>
                            <div class="slip-emp-val" id="slip-empid">{{ $payroll->employee->employee_code }}</div>
                        </div>
                        <div class="slip-emp-field">
                            <div class="slip-emp-label">Designation</div>
                            <div class="slip-emp-val" id="slip-desg">{{ $payroll->employee->position ?? 'N/A' }}</div>
                        </div>
                        <div class="slip-emp-field">
                            <div class="slip-emp-label">Department</div>
                            <div class="slip-emp-val" id="slip-dept"> {{ $payroll->employee->department ?? 'N/A' }}</div>
                        </div>
                        <div class="slip-emp-field">
                            <div class="slip-emp-label">Date of Joining</div>
                            <div class="slip-emp-val" id="slip-doj">
                                {{ \Carbon\Carbon::parse($payroll->employee->date_of_joining)->format('d M Y') }}</div>
                        </div>

                        <div class="slip-emp-field">
                            <div class="slip-emp-label">Location</div>
                            <div class="slip-emp-val" id="slip-loc">
                                {{ $payroll->employee->current_city ?? 'N/A' }},{{ $payroll->employee->current_state ?? 'N/A' }}
                            </div>
                        </div>
                        <div class="slip-emp-field">
                            <div class="slip-emp-label">Bank Account</div>
                            <div class="slip-emp-val" id="slip-bank">{{ $payroll->employee->bank_name ?? 'N/A' }} —
                                {{ $payroll->employee->account_number ? 'XXXX' . substr($payroll->employee->account_number, -4) : 'N/A' }}
                            </div>
                        </div>
                        <div class="slip-emp-field">
                            <div class="slip-emp-label">PAN Number</div>
                            <div class="slip-emp-val" id="slip-pan">{{ $payroll->employee->pan_number ?? 'N/A' }}</div>
                        </div>
                    </div>

                    <!-- BODY -->
                    <div class="slip-body">

                        <!-- WORKING DAYS SUMMARY -->
                        <div class="slip-days-row">
                            <div class="slip-day-item">
                                <div class="slip-day-label">Month Days</div>
                                <div class="slip-day-val" id="slip-wdays">{{ $payroll->working_days ?? '-' }}</div>
                            </div>
                            <div class="slip-day-item">
                                <div class="slip-day-label">Days Present</div>
                                <div class="slip-day-val" id="slip-present">{{ $payroll->days_present ?? '0' }}</div>
                            </div>
                            <div class="slip-day-item">
                                <div class="slip-day-label">Half Days </div>
                                <div class="slip-day-val" id="slip-half-days">{{ $payroll->half_days ?? '0' }}</div>
                            </div>
                            <div class="slip-day-item">
                                <div class="slip-day-label">Paid Leave</div>
                                <div class="slip-day-val" id="slip-pl">{{ $payroll->paid_leave ?? '0' }}</div>
                            </div>
                            <div class="slip-day-item">
                                <div class="slip-day-label">Leave Days</div>
                                <div class="slip-day-val" id="slip-pl">{{ $payroll->leave_days ?? '0' }}</div>
                            </div>
                            <div class="slip-day-item">
                                <div class="slip-day-label">Working Days</div>
                                <div class="slip-day-val" id="slip-pl">
                                    {{ $payroll->total_earned_days ?? $payroll->days_present }}</div>
                            </div>
                            <div class="slip-day-item">
                                <div class="slip-day-label">Absent Days</div>
                                <div class="slip-day-val" id="slip-pl">{{ $payroll->absent_days ?? 0 }}</div>
                            </div>
                            <div class="slip-day-item">
                                <div class="slip-day-label">Daily Rate</div>
                                <div class="slip-day-val" id="slip-pl">
                                    ₹{{ number_format($payroll->daily_salary ?? $payroll->gross_salary / $payroll->working_days, 2) }}
                                </div>
                            </div>
                        </div>

                        @php
                            $arrear = \App\Models\PayrollArrearPayment::where('payroll_id', $payroll->id)
                                ->where('employee_id', $payroll->employee_id)
                                ->first();
                        @endphp
                        @php
                            // Calculate earnings components based on gross salary

                            $basic = number_format($payroll->net_salary * 0.4, 2, '.', '');
                            $hra = number_format($basic * 0.4, 2, '.', '');
                            $conv = number_format(1600, 2, '.', ''); // Fixed conveyance allowance
                            $med = number_format(1250, 2, '.', ''); // Fixed medical allowance

                            $special = number_format($payroll->net_salary - ($basic + $hra + $conv + $med), 2, '.', '');
                            if ($special < 0) {
                                $special = 0;
                            }
                            // Calculate deductions
                            $lop_days = $payroll->working_days - ($payroll->total_earned_days ?? $payroll->days_present);

                            $lop_amount = number_format(
                                ($payroll->gross_salary / $payroll->working_days) * $lop_days,
                                2,
                                '.',
                                '',
                            );

                            // Total deductions
                            $total_deductions = $lop_amount;

                            // Net Pay
                            // $net_pay = number_format(
                            //     $payroll->gross_salary - $total_deductions, 2, '.', '' );

                            $net_pay = number_format(
                                $basic + $hra + $conv + $med + $special + ($arrear->amount ?? 0),
                                2,
                                '.',
                                '',
                            );
                        @endphp

                        <!-- EARNINGS + DEDUCTIONS -->
                        <div class="slip-tables" style="margin-top:14px;">

                            <!-- EARNINGS -->
                            <div>
                                <div class="slip-table-title earnings-title">Earnings</div>
                                <table class="slip-table">
                                    <thead>
                                        <tr>
                                            <th>Component</th>
                                            <th>Monthly (₹)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>Basic Salary<br><span style="font-size:9px;color:#999;">(40% of Gross
                                                    CTC)</span></td>
                                            <td id="s-basic">₹{{ number_format($basic, 2) }}</td>
                                        </tr>
                                        <tr>
                                            <td>HRA — House Rent Allowance<br><span style="font-size:9px;color:#999;">(40% of
                                                    Basic)</span></td>
                                            <td id="s-hra">₹{{ number_format($hra, 2) }}</td>
                                        </tr>
                                        <tr>
                                            <td>Conveyance Allowance<br><span style="font-size:9px;color:#999;">(Fixed — Sec
                                                    10(14))</span></td>
                                            <td id="s-conv">₹{{ number_format($conv, 2) }}</td>
                                        </tr>
                                        <tr>
                                            <td>Medical Allowance<br><span style="font-size:9px;color:#999;">(Fixed —
                                                    reimbursement basis)</span></td>
                                            <td id="s-med">₹{{ number_format($med, 2) }}</td>
                                        </tr>
                                        <tr>
                                            <td>Special Allowance<br><span style="font-size:9px;color:#999;">(Balance — fully
                                                    taxable)</span></td>
                                            <td id="s-special">₹{{ number_format($special, 2) }}</td>
                                        </tr>
                                        <tr>
                                            <td>Arrear</td>
                                            <td id="s-gross-total">₹{{ number_format($arrear->amount ?? 0, 2) }}</td>
                                        </tr>
                                    </tbody>
                                    <tfoot>

                                        <tr>
                                            <td>Gross Earnings</td>
                                            <td id="s-gross-total">₹{{ number_format($net_pay, 2) }}</td>
                                        </tr>


                                    </tfoot>
                                </table>
                            </div>

                            <!-- DEDUCTIONS -->
                            <div>
                                <div class="slip-table-title deductions-title">Deductions</div>
                                <table class="slip-table">
                                    <thead>
                                        <tr>
                                            <th>Component</th>
                                            <th>Amount (₹)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $lop_days = $payroll->absent_days ?? 0;

                                            $lop_amount =
                                                $payroll->working_days > 0
                                                    ? ($payroll->gross_salary / $payroll->working_days) * $lop_days
                                                    : 0;
                                        @endphp

                                        <tr>
                                            <td>
                                                Loss of Pay (LOP)<br>
                                                <span style="font-size:9px;color:#999;" id="s-lop-formula">
                                                    Gross ÷ {{ $payroll->working_days ?? 0 }} days × {{ $lop_days }} LOP
                                                    days
                                                </span>
                                            </td>

                                            <td id="s-lop-amt" style="color:#D93B3B;">
                                                ₹{{ number_format($lop_amount, 2) }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Provident Fund (PF)<br><span style="font-size:9px;color:#999;">Not applicable —
                                                    current policy</span></td>
                                            <td><span class="badge-pf">Not Deducted</span></td>
                                        </tr>
                                        <tr>
                                            <td>ESI / Health Insurance<br><span style="font-size:9px;color:#999;">Not
                                                    applicable — current policy</span></td>
                                            <td><span class="badge-esi">Not Deducted</span></td>
                                        </tr>
                                        <tr>
                                            <td>Professional Tax<br><span style="font-size:9px;color:#999;">MP — consult CA for
                                                    applicability</span></td>
                                            <td><span class="badge-esi">Not Deducted</span></td>
                                        </tr>
                                        <tr>
                                            <td>TDS (Income Tax)<br><span style="font-size:9px;color:#999;">New Tax Regime — if
                                                    applicable</span></td>
                                            <td>—</td>
                                        </tr>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td>Total Deductions</td>
                                            <td id="s-deduct-total" style="color:#D93B3B;">
                                                ₹{{ number_format($total_deductions, 2) }}</td>
                                        </tr>
                                    </tfoot>
                                </table>

                                <!-- NET PAY -->
                                <div class="slip-net" style="margin-top:10px;">
                                    <div>
                                        <div class="slip-net-label">Net Pay (Take Home)</div>
                                        <div class="slip-net-words" id="slip-words">Rupees Twenty Three Thousand Seventy Seven
                                            Only</div>
                                    </div>
                                    <div class="slip-net-breakdown">
                                        <div class="slip-net-amount" id="slip-net"> ₹{{ number_format($net_pay, 2) }} </div>
                                        <div style="font-size:9px;color:rgba(255,255,255,0.4);margin-top:3px;">Credited to
                                            <span id="slip-bank2">HDFC XXXX4829</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- FOOTER -->
                    <div class="slip-footer">
                        <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
                            <span class="slip-regime-tag">✓ New Tax Regime (Default)</span>
                            <span
                                style="background:#e8f0ff;color:#2B5CE6;border:1px solid #c0d4ff;border-radius:20px;font-size:10px;font-weight:700;padding:2px 10px;text-transform:uppercase;letter-spacing:0.4px;">FY
                                2024-25</span>
                            <span
                                style="background:#fdeaea;color:#D93B3B;border:1px solid #f5c0c0;border-radius:20px;font-size:10px;font-weight:700;padding:2px 10px;text-transform:uppercase;letter-spacing:0.4px;">PF
                                Exempt</span>
                        </div>
                        <div class="slip-notice">
                            This is a computer-generated payslip and does not require a physical signature unless stated
                            otherwise.<br>
                            All salary components comply with applicable labour laws. Disputes, if any, must be raised within 15
                            days of receipt via email to <strong>{{ $tenant->email }}</strong>.<br>
                            Employees are advised to retain this document for income tax filing purposes.
                        </div>
                        <div class="slip-sig-row">
                            <div class="slip-sig-box">
                                <div class="slip-sig-line"></div>
                                <div class="slip-sig-label">Employee Signature</div>
                                <div style="font-size:9px;color:#aaa;margin-top:2px;" id="slip-sig-name">Amit Kumar Pandey
                                </div>
                            </div>
                            <div class="slip-sig-box">
                                <div class="slip-sig-line"></div>
                                <div class="slip-sig-label">HR Manager</div>
                                <div style="font-size:9px;color:#aaa;margin-top:2px;">{{ getTenantName() }}</div>
                            </div>
                            <div class="slip-sig-box">
                                <div class="slip-sig-line"></div>
                                <div class="slip-sig-label">Authorized Signatory</div>
                                <div style="font-size:9px;color:#aaa;margin-top:2px;">Founder & Director</div>
                            </div>
                        </div>
                    </div>

                    <div class="slip-watermark">
                        Generated by {{ getTenantName() }} HR System · {{ $tenant->email }} · This document is confidential
                    </div>
                </div><!-- #salary-slip -->
            </div><!-- .slip-preview-wrap -->
    
        </div>

        


    @endif

</div>

@endsection
