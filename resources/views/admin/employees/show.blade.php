{{-- ══════════════════════════════════════════════════════ --}}
{{-- resources/views/admin/employees/show.blade.php       --}}
{{-- ══════════════════════════════════════════════════════ --}}
@extends('layouts.admin')
@section('title', $employee->full_name)
@section('page-title', $employee->full_name)
@section('page-sub', $employee->position . ' • ' . $employee->department)

@section('content')
    @php
        $routePrefix = request()->routeIs('staff.*') ? 'staff' : 'admin';
    @endphp
    <style>
        .employee-edit-topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            gap: 10px;
            flex-wrap: wrap;
        }

        .appraisal-table-wrap {
            width: 100%;
            overflow-x: auto !important;
            -webkit-overflow-scrolling: touch;
        }

        .appraisal-table thead tr {
            border-bottom: 2px solid var(--border);
            background: var(--light);
        }

        .appraisal-table th,
        .appraisal-table td {
            padding: 12px 10px;
        }

        .appraisal-table tbody tr {
            border-bottom: 1px solid var(--border);
        }

        .status-badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: capitalize;
            display: inline-block;
        }

        /* .documentbx table tbody{
                display: flex;
                flex-wrap: wrap;
                gap: 10px;
            } */

        /* .documentbx .tbl-wrap tbody tr{
                width: calc(33.333% - 7px);
                box-sizing: border-box;
            }

            .tbl-wrap {
                overflow-x: unset;
            }

            .tbl-wrap table {
                min-width: unset;
                width: 100%;
            } */

        /* .tbl-wrap table,
            .tbl-wrap thead,
            .tbl-wrap tbody,
            .tbl-wrap tr {
                display: block;
            } */

        /* .tbl-wrap thead {
                display: none;
            } */

        /* .tbl-wrap tbody tr {
                border: 1px solid #e5e7eb;
                border-radius: 12px;
                margin-bottom: 14px;
                padding: 12px 14px;
                background: var(--w);
            } */

        /* Pehla td - Employee header */
        /* .tbl-wrap tbody td:first-child {
                display: flex;
                align-items: center;
                justify-content: flex-start;
                padding-bottom: 10px;
                margin-bottom: 6px;
                border-bottom: 1px solid #e5e7eb;
            } */

        /* .tbl-wrap tbody td:first-child::before {
                display: none;
            } */

        /* Baaki saare td */
        /* .tbl-wrap tbody td:not(:first-child) {
                display: flex;
                justify-content: space-between;
                align-items: center;
                justify-content: space-between;
                padding: 8px 0;
                border-bottom: 0.5px solid #f3f4f6;
                font-size: 13px;
                gap: 8px;
            } */
        /*
            .tbl-wrap tbody td:not(:first-child):last-child {
                border-bottom: none;
            } */

        /* .tbl-wrap tbody td:not(:first-child)::before {
                content: attr(data-label);
                font-size: 12px;
                color: #6b7280;
                font-weight: 600;
                white-space: nowrap;
                padding-top: 3px;
            } */

        /* .tbl-wrap tbody td:not(:first-child)>* {
                justify-self: end;
                text-align: right;
            } */

        .employee-layout {
            display: flex;
            gap: 18px;
            align-items: flex-start;
        }

        /* Sidebar */

        .employee-sidebar {
            width: 280px;
            flex-shrink: 0;
            background: var(--w);
            border: 1px solid #e6e6e6;
            border-radius: 14px;
            padding: 14px;
            position: sticky;
            top: 20px;
        }

        .employee-sidebar .tab-btn {
            width: 100%;
            border: 1px solid #e6d8dc;
            background: var(--w);
            color: var(--text);
            text-align: left;
            padding: 12px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 12px;
            transition: .3s;
        }

        .employee-sidebar .tab-btn:last-child {
            margin-bottom: 0;
        }

        .employee-sidebar .tab-btn:hover {
            background: #f8f8f8;
        }

        .employee-sidebar .tab-btn.active {
            background: var(--k);
            color: var(--w);
            border-color: var(--k);
        }

        /* Right */

        .employee-content {
            flex: 1;
            border: 1px solid var(--border);
            border-radius: 14px;
            background: ;
            padding: 16px;
            min-height: 600px;
        }

        .card {
            box-shadow: none;
            border: 1px solid var(--border);
        }

        /* Tabs */

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
        }

        .compliance-status-box {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
            font-size: 13px;
        }

        /* Responsive */

        @media(max-width:1199px) {

            .appraisal-table,
            .appraisal-table tbody,
            .appraisal-table tr,
            .appraisal-table td {
                display: block;
                width: 100%;
            }

            .appraisal-table thead {
                display: none;
            }

            .appraisal-table tr {
                background: var(--w);
                border: 1px solid var(--border);
                border-radius: 14px;
                padding: 10px;
                margin-bottom: 16px;
            }

            .appraisal-table td {
                display: flex;
                justify-content: space-between;
                align-items: center;
                gap: 15px;
                padding: 12px 10px;
                border-bottom: 1px dashed #e5e7eb;
                text-align: right;
            }

            /* 1 number left me */
            .appraisal-table td:first-child {
                justify-content: flex-start;
                text-align: left;
                font-weight: 700;
            }

            .appraisal-table td:first-child::before {
                display: none;
            }

            .appraisal-table td:last-child {
                border-bottom: none;
            }

            .appraisal-table td::before {
                content: attr(data-label);
                font-weight: 600;
                color: #111827;
                text-align: left;
            }

            .appraisal-table form {
                margin-left: auto;
            }

            .compliance-status-box {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 992px) {
            .documentbx .tbl-wrap tbody tr {
                width: calc(50% - 5px);
            }

            .education-grid {
                grid-template-columns: repeat(2, 1fr) !important;
            }
        }

        @media(max-width:991px) {
            .employee-layout {
                flex-direction: column;
            }

            .employee-sidebar {
                width: 100%;
                position: static;
            }

            .employee-content {
                width: 100%;
            }

            .appraisal-table {
                min-width: inherit;
            }

            .card-02 {
                background: transparent;
                box-shadow: none;
                border: none;
            }

            .card-02 .card-hdr {
                padding: 14px 0px;
                border-bottom: none;
            }

            .card-02 .card-body {
                padding: 0px;
            }

            .employee-content {
                padding: 0px;
                border: none;
            }

            .employee-sidebar .tab-btn {
                width: 49%;
            }
        }

        @media (max-width: 576px) {
            .documentbx .tbl-wrap tbody tr {
                width: 100%;
            }

            .employee-sidebar .tab-btn {
                width: 100%;
            }

            .education-grid {
                grid-template-columns: 1fr !important;
            }
        }

        @media(max-width:400px) {
            .compliance-status-box {
                grid-template-columns: repeat(1, 1fr);
            }
        }
    </style>

    <div class="employee-edit-topbar">
        <div class="employee-edit-left-btn">
            <a href="{{ route($routePrefix . '.employees.index') }}" class="btn btn-outline">← Back to List</a>
        </div>


    </div>

    <div class="employee-layout">
        <!-- Left Sidebar -->
        <div class="employee-sidebar">

            <button class="tab-btn active" data-tab="employee-details">
                Employee Details
            </button>

            <button class="tab-btn" data-tab="personal-details">
                Personal & Address
            </button>

            <button class="tab-btn" data-tab="identity-details">
                Identity, Bank & Emergency
            </button>

            <button class="tab-btn" data-tab="employment-details">
                Employment
            </button>

            <button class="tab-btn" data-tab="metadata-details">
                Metadata
            </button>

            <button class="tab-btn" data-tab="background-details">
                Background Check
            </button>

            <button class="tab-btn" data-tab="compliance-details">
                Compliance
            </button>

            <button class="tab-btn" data-tab="appraisal-details">
                Appraisal
            </button>

            <button class="tab-btn" data-tab="documents-details">
                Documents ({{ $documents->count() }})
            </button>

            <button class="tab-btn" data-tab="sales-details">
                Sales Target
            </button>

        </div>

        <!-- Right Side -->
        <div class="employee-content">
            {{-- Employee Details Card --}}
            <div id="employee-details" class="tab-content active">
                <div class="card" style="margin-bottom:16px;">
                    <div class="card-hdr">
                        <div class="card-hdr-title">Employee Details</div>
                    </div>
                    <div class="card-body">
                        <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(250px, 1fr));gap:16px;">
                            <div>
                                <div
                                    style="font-size:11px;color:var(--muted);text-transform:uppercase;font-weight:600;margin-bottom:4px;">
                                    Employee Code</div>
                                <div style="font-size:14px;font-weight:600;">{{ $employee->employee_code ?? '—' }}</div>
                            </div>
                            <div>
                                <div
                                    style="font-size:11px;color:var(--muted);text-transform:uppercase;font-weight:600;margin-bottom:4px;">
                                    Full Name</div>
                                <div style="font-size:14px;">{{ $employee->full_name }}</div>
                            </div>
                            <div>
                                <div
                                    style="font-size:11px;color:var(--muted);text-transform:uppercase;font-weight:600;margin-bottom:4px;">
                                    Email</div>
                                <div style="font-size:14px;">{{ $employee->email }}</div>
                            </div>
                            <div>
                                <div
                                    style="font-size:11px;color:var(--muted);text-transform:uppercase;font-weight:600;margin-bottom:4px;">
                                    Phone</div>
                                <div style="font-size:14px;">{{ $employee->phone ?? '—' }}</div>
                            </div>
                            <div>
                                <div
                                    style="font-size:11px;color:var(--muted);text-transform:uppercase;font-weight:600;margin-bottom:4px;">
                                    Date of Joining</div>
                                <div style="font-size:14px;">{{ $employee->date_of_joining?->format('d M Y') }}</div>
                            </div>
                            <div>
                                <div
                                    style="font-size:11px;color:var(--muted);text-transform:uppercase;font-weight:600;margin-bottom:4px;">
                                    Date of Birth</div>
                                <div style="font-size:14px;">{{ $employee->date_of_birth?->format('d M Y') }}</div>
                            </div>
                            <div>
                                <div
                                    style="font-size:11px;color:var(--muted);text-transform:uppercase;font-weight:600;margin-bottom:4px;">
                                    Tenure</div>
                                <div style="font-size:14px;">{{ $employee->tenure }}</div>
                            </div>
                            <div>
                                <div
                                    style="font-size:11px;color:var(--muted);text-transform:uppercase;font-weight:600;margin-bottom:4px;">
                                    Designation</div>
                                <div style="font-size:14px;">{{ $employee->position }}</div>
                            </div>
                            <div>
                                <div
                                    style="font-size:11px;color:var(--muted);text-transform:uppercase;font-weight:600;margin-bottom:4px;">
                                    Department</div>
                                <div style="font-size:14px;">{{ $employee->department }}</div>
                            </div>
                            <div>
                                <div
                                    style="font-size:11px;color:var(--muted);text-transform:uppercase;font-weight:600;margin-bottom:4px;">
                                    Employment Type</div>
                                <div style="font-size:14px;">{{ $employee->employment_type }}</div>
                            </div>
                            <div>
                                <div
                                    style="font-size:11px;color:var(--muted);text-transform:uppercase;font-weight:600;margin-bottom:4px;">
                                    Gross Salary</div>
                                <div style="font-size:14px;">₹{{ number_format($employee->gross_salary, 2) }}</div>
                            </div>
                            <div>
                                <div
                                    style="font-size:11px;color:var(--muted);text-transform:uppercase;font-weight:600;margin-bottom:4px;">
                                    Status</div>
                                <div>
                                    @php
                                        $statusMap = [
                                            'active' => 'badge-green',
                                            'probation' => 'badge-blue',
                                            'notice_period' => 'badge-orange',
                                            'exited' => 'badge-gray',
                                        ];
                                    @endphp
                                    <span
                                        class="badge {{ $statusMap[$employee->status] ?? 'badge-gray' }}">{{ ucfirst(str_replace('_', ' ', $employee->status)) }}</span>
                                </div>
                            </div>
                            <div>
                                <div
                                    style="font-size:11px;color:var(--muted);text-transform:uppercase;font-weight:600;margin-bottom:4px;">
                                    Reporting Manager</div>
                                <div style="font-size:14px;">{{ $employee->reporting_manager ?? '—' }}</div>
                            </div>
                            <div>
                                <div
                                    style="font-size:11px;color:var(--muted);text-transform:uppercase;font-weight:600;margin-bottom:4px;">
                                    Probation End Date</div>
                                <div style="font-size:14px;">{{ $employee->probation_end_date?->format('d M Y') }}</div>
                            </div>
                            <div>
                                <div
                                    style="font-size:11px;color:var(--muted);text-transform:uppercase;font-weight:600;margin-bottom:4px;">
                                    Confirmed At</div>
                                <div style="font-size:14px;">{{ $employee->confirmed_at?->format('d M Y') }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Employee Personal & Address Details --}}
            <div id="personal-details" class="tab-content">
                <div class="card" style="margin-bottom:16px;">
                    <div class="card-hdr">
                        <div class="card-hdr-title">Personal & Address Details</div>
                    </div>
                    <div class="card-body">
                        <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(250px, 1fr));gap:16px;">
                            <div>
                                <div
                                    style="font-size:11px;color:var(--muted);text-transform:uppercase;font-weight:600;margin-bottom:4px;">
                                    Gender</div>
                                <div style="font-size:14px;font-weight:600;">{{ $employee->gender ?? '—' }}</div>
                            </div>
                            <div>
                                <div
                                    style="font-size:11px;color:var(--muted);text-transform:uppercase;font-weight:600;margin-bottom:4px;">
                                    Category</div>
                                <div style="font-size:14px;">{{ $employee->category ?? '-' }}</div>
                            </div>
                            <div>
                                <div
                                    style="font-size:11px;color:var(--muted);text-transform:uppercase;font-weight:600;margin-bottom:4px;">
                                    Blood Group</div>
                                <div style="font-size:14px;">{{ $employee->blood_group ?? '-' }}</div>
                            </div>
                            <div>
                                <div
                                    style="font-size:11px;color:var(--muted);text-transform:uppercase;font-weight:600;margin-bottom:4px;">
                                    Current Address</div>
                                <div style="font-size:14px;">{{ $employee->current_address ?? '—' }}</div>
                            </div>
                            <div>
                                <div
                                    style="font-size:11px;color:var(--muted);text-transform:uppercase;font-weight:600;margin-bottom:4px;">
                                    Current City</div>
                                <div style="font-size:14px;">{{ $employee->current_city ?? '—' }}</div>
                            </div>
                            <div>
                                <div
                                    style="font-size:11px;color:var(--muted);text-transform:uppercase;font-weight:600;margin-bottom:4px;">
                                    Current State</div>
                                <div style="font-size:14px;">{{ $employee->current_state ?? '—' }}</div>
                            </div>
                            <div>
                                <div
                                    style="font-size:11px;color:var(--muted);text-transform:uppercase;font-weight:600;margin-bottom:4px;">
                                    Current ZIP</div>
                                <div style="font-size:14px;">{{ $employee->current_zip ?? '-' }}</div>
                            </div>
                            <div>
                                <div
                                    style="font-size:11px;color:var(--muted);text-transform:uppercase;font-weight:600;margin-bottom:4px;">
                                    Current Country</div>
                                <div style="font-size:14px;">{{ $employee->current_country ?? '-' }}</div>
                            </div>
                            <div>
                                <div
                                    style="font-size:11px;color:var(--muted);text-transform:uppercase;font-weight:600;margin-bottom:4px;">
                                    Permanent Address</div>
                                <div style="font-size:14px;">{{ $employee->permanent_address ?? '-' }}</div>
                            </div>
                            <div>
                                <div
                                    style="font-size:11px;color:var(--muted);text-transform:uppercase;font-weight:600;margin-bottom:4px;">
                                    Permanent City</div>
                                <div style="font-size:14px;">{{ $employee->permanent_city ?? '-' }}</div>
                            </div>
                            <div>
                                <div
                                    style="font-size:11px;color:var(--muted);text-transform:uppercase;font-weight:600;margin-bottom:4px;">
                                    Permanent State</div>
                                <div style="font-size:14px;">{{ $employee->permanent_state ?? '-' }}</div>
                            </div>

                            <div>
                                <div
                                    style="font-size:11px;color:var(--muted);text-transform:uppercase;font-weight:600;margin-bottom:4px;">
                                    Permanent ZIP</div>
                                <div style="font-size:14px;">{{ $employee->permanent_zip ?? '-' }}</div>
                            </div>
                            <div>
                                <div
                                    style="font-size:11px;color:var(--muted);text-transform:uppercase;font-weight:600;margin-bottom:4px;">
                                    Permanent Country</div>
                                <div style="font-size:14px;">{{ $employee->permanent_country ?? '-' }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            {{-- Identity, Bank & Emergency --}}
            <div id="identity-details" class="tab-content">
                <div class="card" style="margin-bottom:16px;">
                    <div class="card-hdr">
                        <div class="card-hdr-title">Identity, Bank & Emergency</div>
                    </div>
                    <div class="card-body">
                        <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(250px, 1fr));gap:16px;">
                            <div>
                                <div
                                    style="font-size:11px;color:var(--muted);text-transform:uppercase;font-weight:600;margin-bottom:4px;">
                                    Aadhaar Number</div>
                                <div style="font-size:14px;font-weight:600;">{{ $employee->aadhaar_number ?? '—' }}</div>
                            </div>
                            <div>
                                <div
                                    style="font-size:11px;color:var(--muted);text-transform:uppercase;font-weight:600;margin-bottom:4px;">
                                    PAN Number</div>
                                <div style="font-size:14px;">{{ $employee->pan_number ?? '-' }}</div>
                            </div>
                            <div>
                                <div
                                    style="font-size:11px;color:var(--muted);text-transform:uppercase;font-weight:600;margin-bottom:4px;">
                                    Passport Number</div>
                                <div style="font-size:14px;">{{ $employee->passport_number ?? '-' }}</div>
                            </div>
                            <div>
                                <div
                                    style="font-size:11px;color:var(--muted);text-transform:uppercase;font-weight:600;margin-bottom:4px;">
                                    Driving License Number</div>
                                <div style="font-size:14px;">{{ $employee->driving_license_number ?? '—' }}</div>
                            </div>
                            <div>
                                <div
                                    style="font-size:11px;color:var(--muted);text-transform:uppercase;font-weight:600;margin-bottom:4px;">
                                    Bank Name</div>
                                <div style="font-size:14px;">{{ $employee->bank_name ?? '—' }}</div>
                            </div>
                            <div>
                                <div
                                    style="font-size:11px;color:var(--muted);text-transform:uppercase;font-weight:600;margin-bottom:4px;">
                                    Account Holder</div>
                                <div style="font-size:14px;">{{ $employee->account_holder ?? '—' }}</div>
                            </div>
                            <div>
                                <div
                                    style="font-size:11px;color:var(--muted);text-transform:uppercase;font-weight:600;margin-bottom:4px;">
                                    Account Number</div>
                                <div style="font-size:14px;">{{ $employee->account_number ?? '-' }}</div>
                            </div>
                            <div>
                                <div
                                    style="font-size:11px;color:var(--muted);text-transform:uppercase;font-weight:600;margin-bottom:4px;">
                                    IFSC Code</div>
                                <div style="font-size:14px;">{{ $employee->ifsc_code ?? '-' }}</div>
                            </div>
                            <div>
                                <div
                                    style="font-size:11px;color:var(--muted);text-transform:uppercase;font-weight:600;margin-bottom:4px;">
                                    Nominee Name</div>
                                <div style="font-size:14px;">{{ $employee->nominee_name ?? '-' }}</div>
                            </div>
                            <div>
                                <div
                                    style="font-size:11px;color:var(--muted);text-transform:uppercase;font-weight:600;margin-bottom:4px;">
                                    Nominee Relation</div>
                                <div style="font-size:14px;">{{ $employee->nominee_relation ?? '-' }}</div>
                            </div>
                            <div>
                                <div
                                    style="font-size:11px;color:var(--muted);text-transform:uppercase;font-weight:600;margin-bottom:4px;">
                                    Emergency Contact Name</div>
                                <div style="font-size:14px;">{{ $employee->emergency_name ?? '-' }}</div>
                            </div>

                            <div>
                                <div
                                    style="font-size:11px;color:var(--muted);text-transform:uppercase;font-weight:600;margin-bottom:4px;">
                                    Emergency Contact Phone</div>
                                <div style="font-size:14px;">{{ $employee->emergency_phone ?? '-' }}</div>
                            </div>
                            <div>
                                <div
                                    style="font-size:11px;color:var(--muted);text-transform:uppercase;font-weight:600;margin-bottom:4px;">
                                    Emergency Contact Relation</div>
                                <div style="font-size:14px;">{{ $employee->emergency_relation ?? '-' }}</div>
                            </div>
                             <div>
                                <div
                                    style="font-size:11px;color:var(--muted);text-transform:uppercase;font-weight:600;margin-bottom:4px;">
                                  PF Number</div>
                                <div style="font-size:14px;">{{ $employee->pf_number ?? '-' }}</div>
                            </div>
                             <div>
                                <div
                                    style="font-size:11px;color:var(--muted);text-transform:uppercase;font-weight:600;margin-bottom:4px;">
                                   UAN Number</div>
                                <div style="font-size:14px;">{{ $employee->uan_number ?? '-' }}</div>
                            </div>
                             <div>
                                <div
                                    style="font-size:11px;color:var(--muted);text-transform:uppercase;font-weight:600;margin-bottom:4px;">
                                  ESIC Number</div>
                                <div style="font-size:14px;">{{ $employee->esic_number ?? '-' }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            {{-- Previous Employment & Onboarding --}}
            <div id="employment-details" class="tab-content">
                <div class="card" style="margin-bottom:16px;">
                    <div class="card-hdr">
                        <div class="card-hdr-title">Previous Employment & Onboarding</div>
                    </div>
                    <div class="card-body">
                        <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(250px, 1fr));gap:16px;">
                            <div>
                                <div
                                    style="font-size:11px;color:var(--muted);text-transform:uppercase;font-weight:600;margin-bottom:4px;">
                                    Is Fresher</div>
                                <div style="font-size:14px;font-weight:600;">{{ $employee->is_fresher ?? '—' }}</div>
                            </div>
                            <div>
                                <div
                                    style="font-size:11px;color:var(--muted);text-transform:uppercase;font-weight:600;margin-bottom:4px;">
                                    Last Employer</div>
                                <div style="font-size:14px;">{{ $employee->last_employer ?? '-' }}</div>
                            </div>
                            <div>
                                <div
                                    style="font-size:11px;color:var(--muted);text-transform:uppercase;font-weight:600;margin-bottom:4px;">
                                    Last Job Title</div>
                                <div style="font-size:14px;">{{ $employee->last_job_title ?? '-' }}</div>
                            </div>
                            <div>
                                <div
                                    style="font-size:11px;color:var(--muted);text-transform:uppercase;font-weight:600;margin-bottom:4px;">
                                    Previous Employer Address</div>
                                <div style="font-size:14px;">{{ $employee->previous_employer_address ?? '—' }}</div>
                            </div>
                            <div>
                                <div
                                    style="font-size:11px;color:var(--muted);text-transform:uppercase;font-weight:600;margin-bottom:4px;">
                                    Previous Employment Start</div>
                                <div style="font-size:14px;">{{ $employee->emp_start_date?->format('d M Y') }}</div>
                            </div>
                            <div>
                                <div
                                    style="font-size:11px;color:var(--muted);text-transform:uppercase;font-weight:600;margin-bottom:4px;">
                                    Previous Employment End</div>
                                <div style="font-size:14px;">{{ $employee->emp_end_date?->format('d M Y') }}</div>
                            </div>
                            <div>
                                <div
                                    style="font-size:11px;color:var(--muted);text-transform:uppercase;font-weight:600;margin-bottom:4px;">
                                    Responsibilities</div>
                                <div style="font-size:14px;">{{ $employee->responsibilities ?? '-' }}</div>
                            </div>
                            <div>
                                <div
                                    style="font-size:11px;color:var(--muted);text-transform:uppercase;font-weight:600;margin-bottom:4px;">
                                    Reason for Leaving</div>
                                <div style="font-size:14px;">{{ $employee->reason_for_leaving ?? '-' }}</div>
                            </div>
                            {{-- <div>
                                <div style="font-size:11px;color:var(--muted);text-transform:uppercase;font-weight:600;margin-bottom:4px;">Education Details</div>
                                <div style="font-size:14px;">{{ $employee->education_details ?? '-' }}</div>
                            </div> --}}

                            <div>
                                <div
                                    style="font-size:11px;color:var(--muted);text-transform:uppercase;font-weight:600;margin-bottom:4px;">
                                    Current Step</div>
                                <div style="font-size:14px;">{{ $employee->current_step ?? '-' }}</div>
                            </div>
                            <div>
                                <div
                                    style="font-size:11px;color:var(--muted);text-transform:uppercase;font-weight:600;margin-bottom:4px;">
                                    Onboarding Completed At</div>
                                <div style="font-size:14px;">{{ $employee->onboarding_completed_at?->format('d M Y') }}
                                </div>
                            </div>

                            <div>
                                <div
                                    style="font-size:11px;color:var(--muted);text-transform:uppercase;font-weight:600;margin-bottom:4px;">
                                    Notes</div>
                                <div style="font-size:14px;">{{ $employee->notes ?? '-' }}</div>
                            </div>



                            @php
                                $educationDetails = json_decode($employee->education_details, true);
                            @endphp

                            <div style="grid-column:1/-1;">
                                <div
                                    style="font-size:11px;color:var(--muted);text-transform:uppercase;font-weight:600;margin-bottom:10px;">
                                    Education Details
                                </div>

                                @if (!empty($educationDetails) && is_array($educationDetails))

                                    <div
                                        style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:16px;">

                                        @foreach ($educationDetails as $index => $education)
                                            <div style="border:1px solid #e5e7eb;border-radius:8px;padding:12px;">

                                                {{-- <div style="font-weight:600;margin-bottom:10px;border-bottom:1px solid #eee;padding-bottom:8px;">
                                                    Education {{ $index + 1 }}
                                                </div> --}}

                                                <table style="width:100%;font-size:13px;">
                                                    <tr>
                                                        <td style="font-weight:600;width:90px;">Degree</td>
                                                        <td>{{ $education['degree'] ?? '-' }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td style="font-weight:600;">Institute</td>
                                                        <td>{{ $education['institute'] ?? '-' }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td style="font-weight:600;">Year</td>
                                                        <td>{{ $education['year'] ?? '-' }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td style="font-weight:600;">Grade</td>
                                                        <td>{{ $education['grade'] ?? '-' }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td style="font-weight:600;">City</td>
                                                        <td>{{ $education['city'] ?? '-' }}</td>
                                                    </tr>
                                                </table>

                                            </div>
                                        @endforeach

                                    </div>
                                @else
                                    <div>-</div>
                                @endif
                            </div>

                            {{-- @php
                                $educationDetails = json_decode($employee->education_details, true);
                                $count = count($educationDetails ?? []);
                            @endphp

                            <div style="grid-column:1/-1;">
                                <div style="font-size:11px;color:var(--muted);text-transform:uppercase;font-weight:600;margin-bottom:10px;">
                                    Education Details
                                </div>

                                @if ($count)

                                    <div class="education-grid"
                                        style="display:grid;grid-template-columns:repeat({{ $count }},1fr);gap:16px;">

                                        @foreach ($educationDetails as $education)

                                            <div style="border:1px solid #e5e7eb;border-radius:8px;padding:12px;">
                                                <table style="width:100%;font-size:13px;">
                                                    <tr>
                                                        <td style="font-weight:600;width:90px;">Degree</td>
                                                        <td>{{ $education['degree'] ?? '-' }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td style="font-weight:600;">Institute</td>
                                                        <td>{{ $education['institute'] ?? '-' }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td style="font-weight:600;">Year</td>
                                                        <td>{{ $education['year'] ?? '-' }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td style="font-weight:600;">Grade</td>
                                                        <td>{{ $education['grade'] ?? '-' }}</td>
                                                    </tr>
                                                    <tr>
                                                        <td style="font-weight:600;">City</td>
                                                        <td>{{ $education['city'] ?? '-' }}</td>
                                                    </tr>
                                                </table>
                                            </div>

                                        @endforeach

                                    </div>

                                @else
                                    <div>-</div>
                                @endif
                            </div> --}}
                        </div>
                    </div>
                </div>
            </div>

            {{-- Imported Metadata & Document Paths --}}
            <div id="metadata-details" class="tab-content">
                <div class="card" style="margin-bottom:16px;">
                    <div class="card-hdr">
                        <div class="card-hdr-title">Imported Metadata & Document Paths</div>
                    </div>
                    <div class="card-body">
                        <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(250px, 1fr));gap:16px;">
                            <div>
                                <div
                                    style="font-size:11px;color:var(--muted);text-transform:uppercase;font-weight:600;margin-bottom:4px;">
                                    IP Address</div>
                                <div style="font-size:14px;font-weight:600;">{{ $employee->ip_address ?? '—' }}</div>
                            </div>
                            <div>
                                <div
                                    style="font-size:11px;color:var(--muted);text-transform:uppercase;font-weight:600;margin-bottom:4px;">
                                    Latitude</div>
                                <div style="font-size:14px;">{{ $employee->latitude ?? '-' }}</div>
                            </div>
                            <div>
                                <div
                                    style="font-size:11px;color:var(--muted);text-transform:uppercase;font-weight:600;margin-bottom:4px;">
                                    Longitude</div>
                                <div style="font-size:14px;">{{ $employee->longitude ?? '-' }}</div>
                            </div>
                            <div>
                                <div
                                    style="font-size:11px;color:var(--muted);text-transform:uppercase;font-weight:600;margin-bottom:4px;">
                                    Device</div>
                                <div style="font-size:14px;">{{ $employee->device ?? '—' }}</div>
                            </div>
                            <div>
                                <div
                                    style="font-size:11px;color:var(--muted);text-transform:uppercase;font-weight:600;margin-bottom:4px;">
                                    Aadhaar Document</div>
                                {{-- <div style="font-size:14px;">{{ $employee->aadhar_document ?? '-' }}</div> --}}
                                @if ($employee->aadhar_document)
                                    <a href="{{ Storage::disk('s3')->url($employee->aadhar_document) }}" target="_blank">
                                        <img src="{{ Storage::disk('s3')->url($employee->aadhar_document) }}"
                                            alt="Aadhaar"
                                            style="width:80px;height:80px;object-fit:cover;border-radius:6px;border:1px solid #ddd;">
                                    </a>
                                @else
                                    -
                                @endif
                            </div>
                            <div>
                                <div
                                    style="font-size:11px;color:var(--muted);text-transform:uppercase;font-weight:600;margin-bottom:4px;">
                                    PAN Document</div>
                                {{-- <div style="font-size:14px;">{{ $employee->pan_document ?? '-' }}</div> --}}
                                @if ($employee->pan_document)
                                    <a href="{{ Storage::disk('s3')->url($employee->pan_document) }}" target="_blank">
                                        <img src="{{ Storage::disk('s3')->url($employee->pan_document) }}"
                                            alt="PAN Document"
                                            style="width:80px;height:80px;object-fit:cover;border-radius:6px;border:1px solid #ddd;">
                                    </a>
                                @else
                                    -
                                @endif
                            </div>
                            <div>
                                <div
                                    style="font-size:11px;color:var(--muted);text-transform:uppercase;font-weight:600;margin-bottom:4px;">
                                    Passport Document</div>
                                {{-- <div style="font-size:14px;">{{ $employee->passport_document ?? '-'}}</div> --}}
                                @if ($employee->passport_document)
                                    <a href="{{ Storage::disk('s3')->url($employee->passport_document) }}"
                                        target="_blank">
                                        <img src="{{ Storage::disk('s3')->url($employee->passport_document) }}"
                                            alt="Passport Document"
                                            style="width:80px;height:80px;object-fit:cover;border-radius:6px;border:1px solid #ddd;">
                                    </a>
                                @else
                                    -
                                @endif
                            </div>
                            <div>
                                <div
                                    style="font-size:11px;color:var(--muted);text-transform:uppercase;font-weight:600;margin-bottom:4px;">
                                    Driving License Document</div>
                                {{-- <div style="font-size:14px;">{{ $employee->driving_license_document ?? '-' }}</div> --}}


                                @if ($employee->driving_license_document)
                                    <a href="{{ Storage::disk('s3')->url($employee->driving_license_document) }}"
                                        target="_blank">
                                        <img src="{{ Storage::disk('s3')->url($employee->driving_license_document) }}"
                                            alt="Driving License"
                                            style="width:80px;height:80px;object-fit:cover;border-radius:6px;border:1px solid #ddd;">
                                    </a>
                                @else
                                    -
                                @endif
                            </div>
                            <div>
                                <div
                                    style="font-size:11px;color:var(--muted);text-transform:uppercase;font-weight:600;margin-bottom:4px;">
                                    Degree Certificate</div>
                                {{-- <div style="font-size:14px;">{{ $employee->degree_certificate ?? '-' }}</div> --}}
                                @if ($employee->degree_certificate)
                                    <a href="{{ Storage::disk('s3')->url($employee->degree_certificate) }}"
                                        target="_blank">
                                        <img src="{{ Storage::disk('s3')->url($employee->degree_certificate) }}"
                                            alt="Degree Certificate"
                                            style="width:80px;height:80px;object-fit:cover;border-radius:6px;border:1px solid #ddd;">
                                    </a>
                                @else
                                    -
                                @endif

                            </div>
                            <div>
                                <div
                                    style="font-size:11px;color:var(--muted);text-transform:uppercase;font-weight:600;margin-bottom:4px;">
                                    Work Permit</div>
                                <div style="font-size:14px;">{{ $employee->work_permit ?? '-' }}</div>
                            </div>
                            <div>
                                <div
                                    style="font-size:11px;color:var(--muted);text-transform:uppercase;font-weight:600;margin-bottom:4px;">
                                    Profile Image</div>
                                {{-- <div style="font-size:14px;">{{ $employee->profile_image ?? '-' }}</div> --}}

                                @if ($employee->profile_image)
                                    <a href="{{ Storage::disk('s3')->url($employee->profile_image) }}" target="_blank">
                                        <img src="{{ Storage::disk('s3')->url($employee->profile_image) }}"
                                            alt="Profile Image"
                                            style="width:80px;height:80px;object-fit:cover;border-radius:6px;border:1px solid #ddd;">
                                    </a>
                                @else
                                    -
                                @endif
                            </div>

                            <div>
                                <div
                                    style="font-size:11px;color:var(--muted);text-transform:uppercase;font-weight:600;margin-bottom:4px;">
                                    Shift Time</div>
                                <div style="font-size:14px;">
                                    @if ($employee->shiftTime)
                                        {{ \Carbon\Carbon::parse($employee->shiftTime->start_time)->format('h:i A') }}
                                        -
                                        {{ \Carbon\Carbon::parse($employee->shiftTime->end_time)->format('h:i A') }}
                                    @else
                                        -
                                    @endif
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>


            {{-- Background Check Status --}}
            <div id="background-details" class="tab-content">
                <div class="card" style="margin-bottom:16px;">
                    <div class="card-hdr">
                        <div class="card-hdr-title">Background Check Status</div>
                    </div>
                    <div class="card-body">
                        <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(250px, 1fr));gap:16px;">
                            <div>
                                <div
                                    style="font-size:11px;color:var(--muted);text-transform:uppercase;font-weight:600;margin-bottom:4px;">
                                    Background Check Status</div>
                                <div style="font-size:14px;font-weight:600;">
                                    {{ $employee->compliance?->bg_check_status ?? '-' }}</div>
                            </div>
                            <div>
                                <div
                                    style="font-size:11px;color:var(--muted);text-transform:uppercase;font-weight:600;margin-bottom:4px;">
                                    Background Check Notes</div>
                                <div style="font-size:14px;">{{ $employee->compliance?->bg_check_notes ?? '-' }}</div>
                            </div>


                        </div>
                    </div>
                </div>
            </div>

            {{-- Compliance Status --}}
            <div id="compliance-details" class="tab-content">
                <div class="card" style="margin-bottom:16px;">
                    <div class="card-hdr">
                        <div class="card-hdr-title">Compliance Status</div>
                    </div>
                    <div class="card-body">
                        @if ($employee->compliance)
                            @php $score = $employee->compliance->score; @endphp
                            <div style="margin-bottom:12px;">
                                <div style="font-size:13px;font-weight:600;margin-bottom:8px;">Compliance Score:
                                    {{ $score }}%
                                </div>
                                <div style="background:var(--border);height:8px;border-radius:4px;overflow:hidden;">
                                    <div
                                        style="width:{{ $score }}%;height:100%;background:{{ $score >= 80 ? 'var(--green)' : ($score >= 50 ? 'var(--yellow)' : 'var(--red)') }};">
                                    </div>
                                </div>
                            </div>
                            <div class="compliance-status-box">
                                <div>
                                    <strong>NDA Signed:</strong> {{ $employee->compliance->nda_signed ? '✅ Yes' : '❌ No' }}
                                </div>
                                <div>
                                    <strong>Rule Book:</strong>
                                    {{ $employee->compliance->rule_book_signed ? '✅ Yes' : '❌ No' }}
                                </div>
                                <div>
                                    <strong>Police Verification:</strong>
                                    {{ $employee->compliance->police_verification ? '✅ Yes' : '❌ No' }}
                                </div>
                                <div>
                                    <strong>POSH Completed:</strong>
                                    {{ $employee->compliance->posh_completed ? '✅ Yes' : '❌ No' }}
                                </div>
                            </div>
                        @else
                            <div style="color:var(--muted);">No compliance record found.</div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Appraisal History --}}
            <div id="appraisal-details" class="tab-content">
                <div class="card card-02" style="margin-bottom:16px;">
                    <div class="card-hdr">
                        <div class="card-hdr-title">Appraisal History</div>
                    </div>
                    <div class="card-body">
                        @if ($employee->appraisals->isNotEmpty())
                            <div class="appraisal-table-wrap">
                                <table class="appraisal-table">
                                    <thead>
                                        <tr style="border-bottom:2px solid var(--border); background:var(--light);">
                                            <th style="padding:12px 10px;">#</th>
                                            <th style="padding:12px 10px;">Effective Date</th>
                                            <th style="padding:12px 10px;">Salary</th>
                                            {{-- <th style="padding:12px 10px;">New Salary</th> --}}
                                            {{-- <th style="padding:12px 10px;">Status</th> --}}
                                            <th style="padding:12px 10px;">Detail</th>
                                            {{-- <th style="padding:12px 10px;">Updated On</th> --}}
                                            <th style="padding:12px 10px;">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($employee->appraisals->sortByDesc('effective_date') as $index => $appraisal)
                                            <tr style="border-bottom:1px solid var(--border);">
                                                <td style="padding:12px 10px;">
                                                    {{ $index + 1 }}
                                                </td>
                                                <td data-label="Effective Date" style="padding:12px 10px;">
                                                    <div class="text-end-box">
                                                        <div>
                                                            <strong>Date:</strong>
                                                            {{ \Carbon\Carbon::parse($appraisal->effective_date)->format('d M, Y') }}
                                                        </div>
                                                        <div style=" margin:5px 0; display: inline-block;">
                                                            <strong>Status:</strong>
                                                            @php
                                                                $statusColor = match ($appraisal->status) {
                                                                    'approved' => 'var(--green)',
                                                                    'rejected' => 'var(--red)',
                                                                    default => 'var(--yellow)',
                                                                };
                                                            @endphp
                                                            <span
                                                                style="background:{{ $statusColor }}15; color:{{ $statusColor }}; padding:5px 12px; border-radius:20px; font-size:12px; font-weight:600; text-transform:capitalize; border:1px solid {{ $statusColor }}30;">
                                                                {{ $appraisal->status }}
                                                            </span>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td data-label="Current Salary" style="padding:12px 10px;">
                                                    <div class="text-end-box">
                                                        <div>
                                                            <strong>Current:</strong>
                                                            ₹ {{ number_format($appraisal->current_salary ?? 0, 2) }}
                                                        </div>
                                                        <div style=" margin:5px 0; display: inline-block;">
                                                            <strong>new:</strong>
                                                            ₹ {{ number_format($appraisal->new_salary ?? 0, 2) }}
                                                        </div>
                                                    </div>
                                                </td>

                                                <td data-label="Updated By" style="padding:12px 10px;">
                                                    <div class="text-end-box">
                                                        <div>
                                                            <strong>Updated By:</strong>
                                                            {{ $appraisal->updated_by_name ?? 'System' }}
                                                        </div>
                                                        <div>
                                                            <strong>Updated On:</strong>
                                                            {{ \Carbon\Carbon::parse($appraisal->updated_date)->format('d M, Y') }}
                                                        </div>
                                                    </div>
                                                </td>

                                                <td data-label="Action" style="padding:12px 10px;">

                                                    {{-- Edit --}}

                                                    @if (\App\Helpers\PermissionHelper::checkPermission('employees', 'delete'))
                                                        {{-- Delete --}}
                                                        <form
                                                            action="{{ route($routePrefix . '.appraisal.delete', $appraisal->id) }}"
                                                            method="POST" class="delete-appraisal-form"
                                                            style="display:inline-block;">

                                                            @csrf
                                                            @method('DELETE')

                                                            <button type="submit" class="btn btn-sm btn-danger">
                                                                Delete
                                                            </button>

                                                        </form>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div style="color:var(--muted); text-align:center; padding:24px 0; font-size:14px;">
                                📄 No appraisal history found for this employee.
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Status Update Modal --}}
            <div id="documents-details" class="tab-content">
                <div id="statusModal"
                    style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.6);z-index:1000;align-items:center;justify-content:center;">
                    <div
                        style="background:white;border-radius:12px;padding:24px;max-width:400px;width:90%;box-shadow:0 20px 60px rgba(0,0,0,0.3);">
                        <h3 style="margin:0 0 8px;font-size:18px;">Update Document Status</h3>
                        <p style="color:var(--muted);font-size:13px;margin:0 0 16px;" id="modalDocType"></p>

                        <form id="statusForm" method="POST">
                            @csrf
                            @method('PATCH')

                            <label class="lbl"
                                style="display:block;margin-bottom:8px;font-size:13px;font-weight:600;">Status</label>
                            <select name="status" id="statusSelect"
                                style="width:100%;padding:10px;border:1px solid var(--border);border-radius:8px;margin-bottom:16px;font-size:14px;">
                                <option value="uploaded">📄 Uploaded (Pending Review)</option>
                                <option value="verified">✅ Verified</option>
                                <option value="rejected">❌ Rejected</option>
                            </select>

                            <div id="rejectionReasonField" style="display:none;margin-bottom:16px;">
                                <label class="lbl"
                                    style="display:block;margin-bottom:8px;font-size:13px;font-weight:600;">Rejection
                                    Reason
                                    (Optional)</label>
                                <textarea name="rejection_reason" id="rejectionReason" rows="3"
                                    style="width:100%;padding:10px;border:1px solid var(--border);border-radius:8px;font-size:13px;resize:vertical;"
                                    placeholder="Provide reason for rejection..."></textarea>
                            </div>

                            <div style="display:flex;gap:10px;">
                                <button type="button" onclick="closeStatusModal()" class="btn btn-outline"
                                    style="flex:1; justify-content:center;">Cancel</button>
                                <button type="submit" class="btn btn-primary"
                                    style="flex:1; justify-content:center;">Update Status</button>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="card">
                    <div class="card-hdr">
                        <span class="card-hdr-title">Uploaded Documents ({{ $documents->count() }})</span>
                    </div>
                    <div class="card-body documentbx">
                        @if ($documents->count() > 0)
                            <div class="tbl-wrap">
                                <table>
                                    <thead>
                                        <tr>
                                            <th>Type</th>
                                            <th>File Name</th>
                                            <th>Upload Date</th>
                                            {{-- <th>Status</th> --}}
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $groupedDocs = $documents->groupBy('type');
                                        @endphp

                                        @foreach ($groupedDocs as $type => $docs)
                                            <tr>
                                                <td data-label="Type">
                                                    <span class="badge badge-blue">
                                                        {{ ucfirst(str_replace('_', ' ', $type)) }}
                                                    </span>
                                                </td>

                                                <td data-label="File Name">
                                                    <div style="display:flex;gap:12px;flex-wrap:wrap;">
                                                        @foreach ($docs as $doc)
                                                            @php
                                                                $isImage = in_array(
                                                                    strtolower(
                                                                        pathinfo(
                                                                            $doc->original_name,
                                                                            PATHINFO_EXTENSION,
                                                                        ),
                                                                    ),
                                                                    ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp'],
                                                                );
                                                                $temporaryUrl = null;

                                                                if ($isImage) {
                                                                    try {
                                                                        $temporaryUrl = \Illuminate\Support\Facades\Storage::disk(
                                                                            's3',
                                                                        )->temporaryUrl(
                                                                            $doc->file_path,
                                                                            now()->addMinutes(5),
                                                                        );
                                                                    } catch (\Exception $e) {
                                                                    }
                                                                }

                                                            @endphp
                                                            <a href="{{ route($routePrefix . '.employees.documents.download', $doc->id) }}"
                                                                target="_blank" titile="{{ $doc->original_name }}"
                                                                style="text-decoration:none;color:inherit;">
                                                                @if ($isImage && $temporaryUrl)
                                                                    <img src="{{ $temporaryUrl }}"
                                                                        style="width:60px;height:60px;object-fit:cover;border-radius:4px;border:1px solid var(--border);cursor:pointer;"
                                                                        onclick="window.open('{{ $temporaryUrl }}', '_blank')">
                                                                @else
                                                                    <div
                                                                        style="width:60px;height:60px;display:flex;align-items:center;justify-content:center;background:var(--border);border-radius:4px;">
                                                                        📄
                                                                    </div>
                                                                @endif
                                                            </a>
                                                        @endforeach
                                                    </div>
                                                </td>

                                                <td data-label="Upload Date">
                                                    <div>
                                                        {{ $docs->first()->created_at?->format('d M Y, h:i A') ?? 'N/A' }}
                                                    </div>

                                                    <div style="margin-top: 6px">
                                                        @php $status = $docs->first()->status; @endphp

                                                        @if ($status === 'verified')
                                                            <span class="badge badge-green">✅ Verified</span>
                                                        @elseif($status === 'uploaded')
                                                            <span class="badge badge-yellow">📄 Uploaded</span>
                                                        @elseif($status === 'rejected')
                                                            <span class="badge badge-red">❌ Rejected</span>
                                                        @else
                                                            <span class="badge badge-gray">{{ ucfirst($status) }}</span>
                                                        @endif
                                                    </div>
                                                </td>

                                                {{-- <td data-label="Status">
                                        @php $status = $docs->first()->status; @endphp

                                        @if ($status === 'verified')
                                            <span class="badge badge-green">✅ Verified</span>
                                        @elseif($status === 'uploaded')
                                            <span class="badge badge-yellow">📄 Uploaded</span>
                                        @elseif($status === 'rejected')
                                            <span class="badge badge-red">❌ Rejected</span>
                                        @else
                                            <span class="badge badge-gray">{{ ucfirst($status) }}</span>
                                        @endif
                                    </td> --}}

                                                <td data-label="Actions">
                                                    @if (\App\Helpers\PermissionHelper::checkPermission('employees', 'edit'))
                                                        <button
                                                            onclick="openStatusModal({{ $doc->id }}, '{{ $doc->type }}', '{{ $doc->status }}')"
                                                            class="btn btn-xs"
                                                            style="background:var(--black);color:var(--white);border:none;">
                                                            ✏️ Update
                                                            Status </button>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="alert-strip info">
                                ℹ️ No documents have been uploaded yet.
                            </div>
                        @endif
                    </div>
                </div>
            </div>


            <div id="sales-details" class="tab-content">
                <div class="card" style="margin-bottom:16px;">
                    <div class="card-hdr">
                        <div class="card-hdr-title">Sales Target</div>
                    </div>
                    <div class="card-body">
                        <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(250px, 1fr));gap:16px;">
                            <div>
                                <div style="font-size:11px;color:var(--muted);text-transform:uppercase;font-weight:600;margin-bottom:4px;">Target</div>
                                <div style="font-size:14px;font-weight:600;">{{   $employee->saleDetails->target ?? '—' }}</div>
                            </div>
                            <div>
                                <div style="font-size:11px;color:var(--muted);text-transform:uppercase;font-weight:600;margin-bottom:4px;">Sale For</div>
                                <div style="font-size:14px;">{{  $employee->saleDetails->sale_for ?? '-' }}</div>
                            </div>
                            <div>
                                <div style="font-size:11px;color:var(--muted);text-transform:uppercase;font-weight:600;margin-bottom:4px;">Value Amount</div>
                                <div style="font-size:14px;">{{  $employee->saleDetails->value_amount ?? '-' }}</div>
                            </div>
                            <div>
                                <div style="font-size:11px;color:var(--muted);text-transform:uppercase;font-weight:600;margin-bottom:4px;">Area Location</div>
                                <div style="font-size:14px;">{{  $employee->saleDetails->area_location ?? '—' }}</div>
                            </div>
                        </div>
                    </div>
                </div>
           </div>

        </div>
    </div>
    @include('admin.employees.appraisal')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.querySelectorAll('.delete-appraisal-form').forEach(form => {

            form.addEventListener('submit', function(e) {

                e.preventDefault();

                Swal.fire({
                    title: 'Are you sure?',
                    text: "You want to delete this appraisal?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, Delete'
                }).then((result) => {

                    if (result.isConfirmed) {
                        form.submit();
                    }

                });

            });

        });
    </script>



    {{-- Quick Actions --}}
    {{-- <div class="card">
  <div class="card-hdr"><div class="card-hdr-title">Quick Actions</div></div>
  <div class="card-body">
    <div style="display:flex;gap:8px;flex-wrap:wrap;">
      <a href="{{ route('admin.employees.documents', $employee) }}" class="btn btn-outline btn-sm">📄 View Documents</a>
      <form method="POST" action="{{ route('admin.employees.send-link', $employee) }}" style="display:inline;">
        @csrf
        <button type="submit" class="btn btn-outline btn-sm">📧 Send Onboarding Link</button>
      </form>
    </div>
  </div>
</div> --}}


@endsection


@push('scripts')
    <script>
        function openStatusModal(docId, docType, currentStatus) {
            document.getElementById('statusModal').style.display = 'flex';
            document.getElementById('modalDocType').textContent = 'Document: ' + docType.replace(/_/g, ' ').toUpperCase();
            document.getElementById('statusForm').action = '/admin/employees/documents/' + docId + '/status';
            document.getElementById('statusSelect').value = currentStatus;

            // Show/hide rejection reason field
            toggleRejectionReason(currentStatus);

            // Listen for status change
            document.getElementById('statusSelect').addEventListener('change', function() {
                toggleRejectionReason(this.value);
            });
        }

        document.getElementById('statusSelect').addEventListener('change', function() {
            const rejectionField = document.getElementById('rejectionReasonField');
            if (this.value === 'rejected') {
                rejectionField.style.display = 'block';
            } else {
                rejectionField.style.display = 'none';
            }
        });

        function closeStatusModal() {
            document.getElementById('statusModal').style.display = 'none';
            document.getElementById('statusForm').reset();
            document.getElementById('rejectionReasonField').style.display = 'none';
        }

        function toggleRejectionReason(status) {
            const field = document.getElementById('rejectionReasonField');
            if (status === 'rejected') {
                field.style.display = 'block';
                document.getElementById('rejectionReason').setAttribute('required', 'required');
            } else {
                field.style.display = 'none';
                document.getElementById('rejectionReason').removeAttribute('required');
            }
        }

        // Close modal on outside click
        document.getElementById('statusModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeStatusModal();
            }
        });
    </script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const buttons = document.querySelectorAll(".tab-btn");
            const tabs = document.querySelectorAll(".tab-content");
            buttons.forEach(button => {
                button.addEventListener("click", function() {
                    buttons.forEach(btn => btn.classList.remove("active"));
                    tabs.forEach(tab => tab.classList.remove("active"));

                    this.classList.add("active");
                    document
                        .getElementById(this.dataset.tab)
                        .classList.add("active");
                });
            });
        });
    </script>
@endpush
