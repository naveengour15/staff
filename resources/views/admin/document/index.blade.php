@extends('layouts.admin')

@section('title', 'Document Tracker')
@section('page-title', 'Document Tracker')
@section('page-sub', 'Track employee Document progress')

@section('content')

    @php
        $routePrefix = request()->routeIs('staff.*') ? 'staff' : 'admin';
    @endphp
    <style>
        .card-hdr-title {
            white-space: nowrap;
        }

        .document-tracker-filter .document-tracker-filter-inner {
            width: 100%;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            /* display: flex; */
            gap: 10px;
        }

        @media (max-width:991px) {

            .card-02{
                background: transparent;
                box-shadow: none;
            }

            .card-02 .card-hdr{
                padding: 14px 0px;
                border-bottom: none;
            }

            .card-02 .card-body{
                padding: 0;
            }
            .document-tracker-filter .document-tracker-filter-inner {
                grid-template-columns: repeat(2, 1fr)
            }

            .tbl-wrap tbody{
                display: flex;
                flex-direction: column;
                gap: 14px;
            }

            .tbl-wrap table,
            .tbl-wrap thead,
            .tbl-wrap tbody,
            .tbl-wrap th,
            .tbl-wrap td,
            .tbl-wrap tr {
                display: block;
                width: 100%;
            }

            /* Hide table header */
            .tbl-wrap thead {
                display: none;
            }

            /* Each row becomes card */
            .tbl-wrap tr {
                background: #fff;
                /* border-radius:10px; */
                padding: 12px;
                margin-bottom: 14px;
                /* box-shadow:0 2px 8px rgba(0,0,0,0.05); */
            }

            /* Each cell full width */
            .tbl-wrap td {
                padding: 8px 0;
                border: none;
            }

            /* Employee section */
            /* .tbl-wrap td:first-child{
                    border-bottom:1px solid #eee;
                    margin-bottom:10px;
                    padding-bottom:10px;
                } */

            /* Inner tables (documents) */
            .tbl-wrap td table {
                width: 100%;
            }

            .tbl-wrap td table tr {
                display: flex;
                justify-content: space-between;
                padding: 6px 0;
                /* border-bottom:1px solid #f2f2f2; */
            }

            .tbl-wrap td table td {
                padding: 0;
                font-size: 13px;
            }

            /* Status alignment */
            .tbl-wrap td table td:last-child {
                text-align: right;
            }

            /* Progress bar spacing */
            .tbl-wrap small {
                font-size: 12px;
            }

            /* Buttons */
            .btn-xs {
                font-size: 11px;
                padding: 4px 8px;
            }
        }

        @media(max-width:575px) {
            .document-tracker-filter .document-tracker-filter-inner {
                grid-template-columns: repeat(1, 1fr)
            }

            .document-tracker-filter-btn .btn {
                width: 50%;
                justify-content: center;
            }

            .form-grid {
                display: grid;
                grid-template-columns: 1fr;
                gap: 14px;
            }

            .modal-footer {
                padding: 16px 10px;
                border-top: 1px solid var(--border);
                display: flex;
                gap: 10px;
                justify-content: flex-end;
            }
        }
    </style>

    <div class="page-hdr">
        <div class="page-hdr-left">
            <h1>Document Tracker</h1>
            <p>Track employee documentation</p>
        </div>
        <div style="display:flex;gap:10px;">
        </div>
    </div>

    {{-- Filter Card --}}
    <div class="card" style="margin-bottom:20px;     overflow: visible;">
        <div class="card-hdr">
            <span class="card-hdr-title">🔍 Filter & Bulk Actions</span>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route($routePrefix . '.document.index') }}" id="filterForm">
                {{-- <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(200px, 1fr));gap:15px;"> --}}
                <div class="document-tracker-filter">
                    <div class="document-tracker-filter-inner">
                        <div class="field">
                            <label class="lbl">Search Employee</label>
                            <input type="text" name="search" placeholder="Name or Code" class="search-emloyee-input" value="{{ request('search') }}">
                        </div>

                        <div class="field">
                            <label class="lbl">Department</label>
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
                                            <input style="width: 20px;" type="checkbox" name="department[]"
                                                value="{{ $dept }}"
                                                {{ in_array($dept, $selectedDepts) ? 'checked' : '' }}
                                                onchange="updateDeptText()">
                                            {{ $dept }}
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div class="field">
                            <label class="lbl">Employee Status</label>
                            <div class="custom-multi-select" style="position: relative;">
                                <button type="button" onclick="toggleEmpStatusDropdown()"
                                    style="border:1.5px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px;background:white; width: 100%; text-align: left; display:flex; justify-content:space-between; align-items:center; min-width: 150px;">
                                    <span id="emp-status-select-text">All Statuses</span>
                                    <span style="font-size:10px; color:var(--muted);">▼</span>
                                </button>
                                <div id="emp-status-dropdown"
                                    style="display:none; position:absolute; top:100%; left:0; width:100%; background:white; border:1px solid var(--border); border-radius:8px; box-shadow:0 4px 12px rgba(0,0,0,0.1); z-index:100; max-height:200px; overflow-y:auto; margin-top:4px; padding:8px;">
                                    @php
                                        $selectedEmpStatuses = request('emp_status')
                                            ? (is_array(request('emp_status'))
                                                ? request('emp_status')
                                                : [request('emp_status')])
                                            : [];
                                    @endphp
                                    @foreach (['active' => 'Active', 'probation' => 'Probation', 'notice_period' => 'Notice Period', 'exited' => 'Exited','upcoming' => 'Upcoming'] as $val => $label)
                                        <label
                                            style="display:flex; align-items:center; gap:8px; padding:6px; cursor:pointer; font-size:13px; border-radius:4px; transition:background 0.2s; margin-bottom:2px;"
                                            onmouseover="this.style.background='#f3f4f6'"
                                            onmouseout="this.style.background='transparent'">
                                            <input style="width:20px;" type="checkbox" name="emp_status[]"
                                                value="{{ $val }}"
                                                {{ in_array($val, $selectedEmpStatuses) ? 'checked' : '' }}
                                                onchange="updateEmpStatusText()">
                                            {{ $label }}
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div class="field">
                            <label class="lbl">Document Status</label>
                            <select name="status" id="filter_status"
                                style="border:1.5px solid var(--border);border-radius:8px;padding:9px 12px;font-size:13px;background:white;width:100%;">
                                <option value="">All Statuses</option>
                                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending
                                </option>
                                <option value="verified" {{ request('status') == 'verified' ? 'selected' : '' }}>Verified
                                </option>
                            </select>
                        </div>
                    </div>

                    <div class="document-tracker-filter-btn">
                        <button type="submit" class="btn btn-primary" style="white-space: nowrap;">Apply Filters</button>
                        <a href="{{ route($routePrefix . '.document.index') }}" style="white-space: nowrap;" class="btn btn-outline">Clear Filters</a>
                    </div>

                </div>


            </form>
        </div>
    </div>

    @php
        if (!function_exists('getDoc')) {
            function getDoc($docs, $type)
            {
                // Accept arrays or collections
                if (is_array($docs)) {
                    $docs = collect($docs);
                }
                return $docs->firstWhere('type', $type);
            }
        }

        if (!function_exists('hasVerified')) {
            function hasVerified($docs, $type)
            {
                if (is_array($docs)) {
                    $docs = collect($docs);
                }
                $doc = $docs->firstWhere('type', $type);
                return $doc && $doc->status === 'verified';
            }
        }

        if (!function_exists('allVerified')) {
            function allVerified($docs, $types)
            {
                if (is_array($docs)) {
                    $docs = collect($docs);
                }
                foreach ($types as $t) {
                    $doc = $docs->firstWhere('type', $t);
                    if (!$doc || $doc->status !== 'verified') {
                        return false;
                    }
                }
                return true;
            }
        }

        if (!function_exists('docStatus')) {
            function docStatus($doc)
            {
                // Returns HTML -- use {!! !!} when printing
                if (!$doc) {
                    return '<span class="badge badge-gray">Not uploaded</span>';
                }

                if ($doc->status === 'verified') {
                    return '<span class="badge badge-green">✅ Verified</span>';
                } elseif ($doc->status === 'uploaded') {
                    return '<span class="badge badge-yellow">Review Pending</span>';
                } elseif ($doc->status === 'pending') {
                    return '<span class="badge badge-yellow">Pending</span>';
                } elseif ($doc->status === 'rejected') {
                    return '<span class="badge badge-red">Rejected</span>';
                }

                // Fallback: show status text
                return '<span class="badge badge-gray">' . e($doc->status) . '</span>';
            }
        }

        $docTypes = [
            'aadhaar_document',
            'pan_document',
            'passport_document',
            'bank_passbook_document',
            'address_proof_document',
            'academic_certificates',
            'offer_letter',
            'last_company_proof',
            'last_company_salary_slips',
        ];
    @endphp


    <div class="card card-02">
        <div class="card-hdr">
            <span class="card-hdr-title"> Records</span>
        </div>
        <div class="card-body">
            <div class="tbl-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Employee</th>
                            <th>Documents</th>
                            <th>Documents</th>
                            {{-- <th>Aadhaar Card</th>
                            <th>Pan Card</th>
                            <th>Passport Photo</th>
                            <th>Bank Passbook</th>
                            <th>Address Proof</th>
                            <th>Academic Certificate</th>
                            <th>Offer Letter</th>
                            <th>Experiences</th>
                            <th>Salary Slips</th> --}}
                            {{-- <th>Police Verification</th> --}}
                            {{-- <th>Status</th> --}}
                        </tr>
                    </thead>
                    <tbody>

                        @foreach ($employees as $emp)
                            @php

                                $empDocs = $documents[$emp->id] ?? collect();
                                $compliance = $emp->compliance;
                            @endphp
                            <tr>
                                <td>
                                    <div style="display:flex;align-items:center;gap:10px;">
                                        <span class="av">{{ strtoupper(substr($emp->full_name, 0, 1)) }}</span>
                                        <div>
                                            <div style="font-weight:600; margin-top:5px;">{{ $emp->full_name }}</div>
                                            <small style="color:#666; margin-top:5px;">{{ $emp->employee_code }}</small> <br>
                                            <span class="badge rounded-pill text-dark" style="background-color: #fed7aa; margin-top:5px;">{{ $emp->status }}</span>
                                        </div>
                                    </div>

                                    @php
                                        $total = count($docTypes);
                                        if ($emp->is_fresher == 1) {
                                            $total = $total - 2;
                                        }
                                        $completed = 0;

                                        foreach ($docTypes as $type) {
                                            $doc = getDoc($empDocs, $type);
                                            if ($doc && $doc->status === 'verified') {
                                                $completed++;
                                            }
                                        }

                                        $percent = $total > 0 ? round(($completed / $total) * 100) : 0;
                                    @endphp

                                    <div
                                        style="background:#eee;border-radius:6px;height:10px;   width: 100%; margin: 20px 0 6px 0;">
                                        <div
                                            style="background:#4caf50;height:8px;border-radius:6px;width:{{ $percent }}%">
                                        </div>
                                    </div>
                                    <small>{{ $percent }}%</small>

                                    @php
                                        $requiredDocs = [
                                            'aadhaar_document',
                                            'pan_document',
                                            'passport_document',
                                            'bank_passbook_document',
                                            'address_proof_document',
                                            'academic_certificates',
                                            'offer_letter',
                                            'police_verification',
                                            'last_company_proof',
                                            'last_company_salary_slips',
                                        ];
                                        if ($emp->is_fresher == 1) {
                                            $requiredDocs = array_diff($requiredDocs, [
                                                'last_company_proof',
                                                'last_company_salary_slips',
                                            ]);
                                        }
                                        $requiredOk = allVerified($empDocs, $requiredDocs);
                                    @endphp

                                    <div style="margin-top:8px;">
                                        @if ($requiredOk)
                                            <span class="badge badge-green">All required docs verified</span>
                                        @else
                                            <span class="badge badge-red">Required docs incomplete</span>
                                        @endif
                                        <br><br>
                                        <small>Risk Level :</small>

                                        @if (!!$compliance && $compliance->risk_level === 'low')
                                            <span class="badge badge-green">Low Risk</span>
                                        @elseif(!!$compliance && $compliance->risk_level === 'medium')
                                            <span class="badge badge-orange">Medium Risk</span>
                                        @else
                                            <span class="badge badge-red">High Risk</span>
                                        @endif
                                        @if (\App\Helpers\PermissionHelper::checkPermission('document-tracker', 'edit'))
                                            <button class="btn btn-outline btn-xs"
                                                onclick="openEditCompliance({{ $emp->id }})">Edit</button>
                                        @endif
                                    </div>
                                    <div style="margin-top:8px;">
                                        <p><strong>Verified Documents:</strong>
                                            {{ $emp->verified_docs_count }}/{{ count($requiredDocs) }}</p>
                                    </div>
                                </td>


                                <td>
                                    <table>
                                        <tr>
                                            <td>Aadhaar Card:</td>
                                            <td style="text-align:right;">{!! docStatus(getDoc($empDocs, 'aadhaar_document')) !!}</td>
                                        </tr>
                                        <tr>
                                            <td>Pan Card:</td>
                                            <td style="text-align:right;">{!! docStatus(getDoc($empDocs, 'pan_document')) !!}</td>
                                        </tr>
                                        <tr>
                                            <td>Passport Photo:</td>
                                            <td style="text-align:right;">{!! docStatus(getDoc($empDocs, 'passport_document')) !!}</td>
                                        </tr>
                                        <tr>
                                            <td>Bank Passbook:</td>
                                            <td style="text-align:right;">{!! docStatus(getDoc($empDocs, 'bank_passbook_document')) !!}</td>
                                        </tr>
                                        <tr>
                                            <td>Address Proof:</td>
                                            <td style="text-align:right;">{!! docStatus(getDoc($empDocs, 'address_proof_document')) !!}</td>
                                        </tr>

                                        <tr>
                                            <td>NDA:</td>
                                            <td style="text-align:right;">
                                                {!! $compliance && $compliance->nda_signed ? '✅' : '❌' !!}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>T&C:</td>
                                            <td style="text-align:right;">
                                                {!! $compliance && $compliance->tnc_signed ? '✅' : '❌' !!}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Rule Book:</td>
                                            <td style="text-align:right;">
                                                {!! $compliance && $compliance->rule_book_signed ? '✅' : '❌' !!}
                                            </td>
                                        </tr>
                                    </table>

                                </td>
                                <td>
                                    <table>
                                        <tr>
                                            <td>Academic Certificate:</td>
                                            <td style="text-align:right;">{!! docStatus(getDoc($empDocs, 'academic_certificates')) !!}</td>
                                        </tr>
                                        <tr>
                                            <td>Offer Letter:</td>
                                            <td style="text-align:right;">{!! docStatus(getDoc($empDocs, 'offer_letter')) !!}</td>
                                        </tr>
                                        <tr>
                                            <td>Experiences:</td>
                                            <td style="text-align:right;">{!! docStatus(getDoc($empDocs, 'last_company_proof')) !!}</td>
                                        </tr>
                                        <tr>
                                            <td>Salary Slips:</td>
                                            <td style="text-align:right;">{!! docStatus(getDoc($empDocs, 'last_company_salary_slips')) !!}</td>
                                        </tr>
                                        <tr>
                                            <td>Police Verification:</td>
                                            <td style="text-align:right;">

                                                @php $police = getDoc($empDocs,'police_verification'); @endphp

                                                @if (!$police)
                                                    ❌
                                                @elseif($police->status === 'verified')
                                                    ✅
                                                @elseif($police->status === 'uploaded')
                                                    <span class="badge badge-yellow">Review Pending</span>
                                                @else
                                                    ❌
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Travel Policy:</td>
                                            <td style="text-align:right;">
                                                {!! $compliance && $compliance->travel_policy_signed ? '✅' : '❌' !!}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>POSH:</td>
                                            <td style="text-align:right;">
                                                {!! $compliance && $compliance->posh_completed ? '✅' : '❌' !!}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td>Background Check:</td>
                                            <td style="text-align:right;">
                                                {{ $compliance->bg_check_status ?? 'pending' }}
                                            </td>
                                        </tr>
                                    </table>
                                </td>

                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div style="margin-top:18px;">
                {{ $employees->links() }}
            </div>
        </div>
    </div>


    {{-- Edit Compliance Modal --}}
    <div class="modal-overlay" id="editDocumentModal">
        <div class="modal">
            <div class="modal-hdr">
                <h3>Update Compliance</h3>
                <span class="modal-close" onclick="closeModal('editDocumentModal')">&times;</span>
            </div>
            <form method="POST" id="complianceUpdateForm">
                @csrf
                @method('POST')
                <div class="modal-body">
                    <div class="form-grid">
                        <div class="field">
                            <label class="lbl">Employee</label>
                            <input type="text" id="comp_employee_name" readonly
                                style="background:#f5f5f5;font-weight:600;">
                            <input type="hidden" name="employee_id" id="comp_employee_id">
                        </div>
                        <div class="field">
                            <label class="lbl">Background Check Status</label>
                            <select name="bg_check_status" id="comp_bg_status">
                                <option value="pending">Pending</option>
                                <option value="in_progress">In Progress</option>
                                <option value="clear">Clear</option>
                                <option value="adverse">Adverse</option>
                            </select>
                        </div>
                        <div class="field">
                            <label class="lbl" style="display:flex;align-items:center;gap:8px;cursor:pointer;">
                                <input type="checkbox" name="nda_signed" id="comp_nda" value="1"
                                    style="width:18px;height:18px;cursor:pointer;">
                                <span style="font-weight:500;">✅ NDA Signed</span>
                            </label>
                        </div>
                        <div class="field">
                            <label class="lbl" style="display:flex;align-items:center;gap:8px;cursor:pointer;">
                                <input type="checkbox" name="tnc_signed" id="comp_tnc" value="1"
                                    style="width:18px;height:18px;cursor:pointer;">
                                <span style="font-weight:500;">✅ Terms & Conditions</span>
                            </label>
                        </div>
                        <div class="field">
                            <label class="lbl" style="display:flex;align-items:center;gap:8px;cursor:pointer;">
                                <input type="checkbox" name="rule_book_signed" id="comp_rulebook" value="1"
                                    style="width:18px;height:18px;cursor:pointer;">
                                <span style="font-weight:500;">✅ Rule Book</span>
                            </label>
                        </div>
                        <div class="field">
                            <label class="lbl" style="display:flex;align-items:center;gap:8px;cursor:pointer;">
                                <input type="checkbox" name="travel_policy_signed" id="comp_travel" value="1"
                                    style="width:18px;height:18px;cursor:pointer;">
                                <span style="font-weight:500;">✅ Travel Policy</span>
                            </label>
                        </div>
                        <div class="field">
                            <label class="lbl" style="display:flex;align-items:center;gap:8px;cursor:pointer;">
                                <input type="checkbox" name="posh_completed" id="comp_posh" value="1"
                                    style="width:18px;height:18px;cursor:pointer;">
                                <span style="font-weight:500;">✅ POSH Completed</span>
                            </label>
                        </div>
                        {{-- <div class="field">
                            <label class="lbl" style="display:flex;align-items:center;gap:8px;cursor:pointer;">
                                <input type="checkbox" name="police_verification" id="comp_police" value="1"
                                    style="width:18px;height:18px;cursor:pointer;">
                                <span style="font-weight:500;">✅ Police Verified</span>
                            </label>
                        </div> --}}
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline"
                        onclick="closeModal('editDocumentModal')">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Compliance</button>
                </div>
            </form>
        </div>
    </div>

@endsection


@push('scripts')
    <script>
        // Store all compliance data in JavaScript for modal population
        const complianceData = @json($allComplianceData);
        const complianceUpdateUrl = "{{ route('admin.document.update', ':id') }}";

        function openEditCompliance(empId) {
            console.log('Opening edit for employee:', empId);
            console.log('Available compliance data:', complianceData);

            // Set employee ID and form action
            document.getElementById('comp_employee_id').value = empId;
            document.getElementById('complianceUpdateForm').action = complianceUpdateUrl.replace(':id', empId);

            // Get employee name from compliance data and display it
            const data = complianceData[empId] || complianceData[String(empId)];
            if (data && data.employee) {
                document.getElementById('comp_employee_name').value = data.employee.employee_code + ' - ' + data.employee
                    .full_name;
            } else {
                // If employee data not in compliance object, find it from the table
                const row = document.querySelector(`button[onclick="openEditCompliance(${empId})"]`).closest('tr');
                const empName = row.querySelector('td:nth-child(1) div div').textContent;
                const empCode = row.querySelector('td:nth-child(1) div small').textContent;
                document.getElementById('comp_employee_name').value = empCode + ' - ' + empName;
            }

            // Populate checkboxes with current compliance data
            if (data) {
                document.getElementById('comp_nda').checked = data.nda_signed == 1 || data.nda_signed === true;
                document.getElementById('comp_tnc').checked = data.tnc_signed == 1 || data.tnc_signed === true;
                document.getElementById('comp_rulebook').checked = data.rule_book_signed == 1 || data.rule_book_signed ===
                    true;
                document.getElementById('comp_travel').checked = data.travel_policy_signed == 1 || data
                    .travel_policy_signed === true;
                document.getElementById('comp_posh').checked = data.posh_completed == 1 || data.posh_completed === true;
                // document.getElementById('comp_police').checked = data.police_verification == 1 || data.police_verification === true;
                document.getElementById('comp_bg_status').value = data.bg_check_status || 'pending';
            } else {
                // Reset all checkboxes if no data exists
                document.getElementById('comp_nda').checked = false;
                document.getElementById('comp_tnc').checked = false;
                document.getElementById('comp_rulebook').checked = false;
                document.getElementById('comp_travel').checked = false;
                document.getElementById('comp_posh').checked = false;
                // document.getElementById('comp_police').checked = false;
                document.getElementById('comp_bg_status').value = 'pending';
            }

            openModal('editDocumentModal');
        }

        // Multi-select dropdown logic
        function toggleDeptDropdown() {
            const dropdown = document.getElementById('dept-dropdown');
            dropdown.style.display = dropdown.style.display === 'none' ? 'block' : 'none';
        }

        function toggleEmpStatusDropdown() {
            const dropdown = document.getElementById('emp-status-dropdown');
            dropdown.style.display = dropdown.style.display === 'none' ? 'block' : 'none';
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

        function updateEmpStatusText() {
            const checkboxes = document.querySelectorAll('#emp-status-dropdown input[type="checkbox"]:checked');
            const textElement = document.getElementById('emp-status-select-text');
            if (checkboxes.length === 0) {
                textElement.textContent = 'All Statuses';
            } else if (checkboxes.length === 1) {
                textElement.textContent = checkboxes[0].parentNode.textContent.trim();
            } else {
                textElement.textContent = checkboxes.length + ' Selected';
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            updateDeptText();
            updateEmpStatusText();
        });

        // Close dropdowns when clicking outside
        document.addEventListener('click', function(event) {
            const deptDropdown = document.getElementById('dept-dropdown');
            const empStatusDropdown = document.getElementById('emp-status-dropdown');

            if (deptDropdown) {
                const deptContainer = deptDropdown.closest('.custom-multi-select');
                if (deptContainer && !deptContainer.contains(event.target)) {
                    deptDropdown.style.display = 'none';
                }
            }

            if (empStatusDropdown) {
                const empStatusContainer = empStatusDropdown.closest('.custom-multi-select');
                if (empStatusContainer && !empStatusContainer.contains(event.target)) {
                    empStatusDropdown.style.display = 'none';
                }
            }
        });
    </script>
@endpush
