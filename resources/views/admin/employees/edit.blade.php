{{-- ══════════════════════════════════════════════════════ --}}

{{-- resources/views/admin/employees/edit.blade.php       --}}

{{-- ══════════════════════════════════════════════════════ --}}

@extends('layouts.admin')

@section('title', 'Edit Employee')

@section('page-title', 'Edit Employee')

@section('page-sub', $employee->full_name)

<link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}">

@section('content')

    @php
        $routePrefix = request()->routeIs('staff.*') ? 'staff' : 'admin';
    @endphp

    @php
        $employee = $employee ?? null;
        $departments = $departments ?? collect();
        $employmentTypes = ['Full-Time', 'Part-Time', 'Contractual', 'Intern', 'Probation'];
        $statuses = ['active' => 'Active', 'probation' => 'Probation', 'notice_period' => 'Notice Period', 'exited' => 'Exited' , 'upcoming' => 'Upcoming'];
        $genders = ['Male', 'Female', 'Non-Binary', 'Prefer not to say'];
        $bloodGroups = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];
        $compliance = $employee?->compliance;
        $documents = $employee?->documents?->keyBy('type') ?? collect();
        $resolveS3Url = function (?string $path): ?string {
            if (!$path) {
            return null;
            }
            try {
            return Storage::disk('s3')->temporaryUrl($path, now()->addMinutes(20));
            } catch (\Throwable $e) {

            try {
                return Storage::disk('s3')->url($path);
            } catch (\Throwable $e) {
                return null;
            }
            }
        };

        $documentLabels = [
            'id_proof' => 'ID Proof',
            'pan_card' => 'PAN Card',
            'address_proof' => 'Address Proof',
            'bank_document' => 'Bank Document',
            'driving_license' => 'Driving License',
            'passport_photo' => 'Passport Photo',
            'offer_letter' => 'Offer Letter',
            'employer_proof' => 'Employer Proof',
            'academic_certificates' => 'Academic Certificates',
            'police_verification' => 'Police Verification',
            'profile_image' => 'Profile Image',
             'experience_letter' => 'Experience Letter',
            'salary_slip' => 'Salary Slip',
            // 'nda_signed' => 'NDA Signed',
            // 'rule_book_ack' => 'Rule Book Ack',
            // 'travel_policy_ack' => 'Travel Policy Ack',
            // 'tnc_signed' => 'T&C Signed',
            // 'signature' => 'Signature',
        ];

        @endphp

    <style>

        input {

            width: auto

        }

        .setting-wrapper{
            display:flex;
            border:1px solid #e4e4e4;
            border-radius:18px;
            overflow:hidden;
            background:#fff;
            margin: 20px;
        }

        .edit-employee-tab-sidebar{
            width:250px;
            padding:15px;
            border-right:1px solid #eee;
            background:#fafafa;

        }

        .edit-tab-box{
            width:100%;
            padding:15px 20px;
            margin-bottom:14px;
             background:#fff; 
            border:1px solid #ead7dd;
            border-radius:8px;
            text-align:left;
            font-weight:600;
            cursor:pointer;
            transition:.3s;

        }

        .edit-tab-box.active{
            background:var(--k); 
            color:#fff;
            border-color:var(--k);
        }

        .edit-employee-tab-content{
            flex:1;
            padding:20px;
        }

        .document-field-01{
            flex:1;
            min-width:200px;
            margin:0;
        }

        .tab-pane{
            display:none;
        }

        .tab-pane.active{
            display:block;
        }

        .update-btn-box{
            display: flex;
            justify-content: end;
            align-items: flex-end;
            margin-top: 20px;
        }

        /* .employee-action-btn{
            display:flex;
            gap:6px;
            flex-wrap:wrap;
        } */

        .compliance-check-box{
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
        }


        @media (max-width:1199px){
            .compliance-check-box{
                grid-template-columns: repeat(2, 1fr);
            }
            .employee-record-table-wrapper{
                width:100%;
                border-collapse:separate;
                border-spacing:0;
            }

            .employee-record-table-wrapper thead{
                display:none;
            }

            .employee-record-table-wrapper,
            .employee-record-table-wrapper tbody,
            .employee-record-table-wrapper tr,
            .employee-record-table-wrapper td{
                display:block;
                width:100%;
            }

            .employee-record-table-wrapper tbody{
                display:flex;
                flex-direction:column;
                gap:16px;
            }

            .employee-record-table-wrapper tr{
                background:#fff;
                border:1px solid #e6e9ef;
                border-radius:12px;
                padding:16px;
                box-shadow:0 2px 8px rgba(0,0,0,.06);
            }

            .employee-record-table-wrapper td{
                display:flex;
                justify-content:space-between;
                align-items:flex-start;
                gap:15px;
                padding:10px 0;
                border-bottom:1px dashed #ececec;
                text-align:right;
                font-size:14px;
            }

            .employee-record-table-wrapper td:last-child{
                border-bottom:none;
                padding-bottom:0;
            }

            .employee-record-table-wrapper td::before{
                content:attr(data-label);
                font-weight:600;
                color:#344054;
                text-align:left;
                min-width:80px;
            }

            /* Type Badge */
            .employee-record-table-wrapper td:first-child::before{
                content:"Type";
            }

            /* Upload Date */
            .employee-record-table-wrapper td:nth-child(4) div{
                text-align:right;
            }

            /* Action Buttons */
            /* .employee-record-table-wrapper td:last-child{
                flex-direction:column;
                align-items:stretch;
                text-align:left;
            } */

            .employee-record-table-wrapper td:last-child::before{
                margin-bottom:8px;
            }

            .employee-record-table-wrapper td:last-child > div{
                display:flex !important;
                flex-wrap:wrap;
                gap:10px;
                width:100%;
                justify-content: end;
            }

            .employee-record-table-wrapper td:last-child .btn{
                justify-content:center;
                display:flex;
                align-items:center;
            }
        }

        @media(max-width:991px){
            .setting-wrapper{
                flex-direction:column;
                border: none;
                border-radius: 0;
            }

            .edit-employee-tab-sidebar{
                width:100%;
                padding: 10px 10px 0px 10px;
                border-radius: 8px;
                border: 1px solid var(--border);
            }
            
            .edit-employee-tab-content {
                padding: 0px;
                margin-top: 20px;
            }
        }

        @media(max-width:991px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
        }

        @media(max-width:575px) {
            .field-02 {
                width: 100%;
                min-width: inherit !important;
            }
             .compliance-check-box{
                grid-template-columns: repeat(1, 1fr);
            }

            .btn {
                padding: 9px 14px;
            }

            .document-field-01{
                min-width:100%;
            }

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
             position: fixed;
             right: 83px;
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
        /* alert */
    </style>
        <div id="ajaxMessage"></div>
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
    <div class="card">
        <div class="page-hdr Edit employee-record-box">
            <div class="page-hdr-left">
                <div class="card-hdr-title">Edit Employee Record</div>
            </div>

            <div class="page-hdr-right" style="display:flex;gap:8px; flex-wrap:wrap;">
                <a href="{{ route($routePrefix . '.employees.index') }}" class="btn btn-outline btn-sm">← Back to List</a>
            </div>
        </div>

        {{-- tab section start  --}}

        <div class="setting-wrapper">
            <!-- Left Sidebar -->
            <div class="edit-employee-tab-sidebar">
                <button class="edit-tab-box active" data-tab="panel">
                    Employment Details
                </button>

                <button class="edit-tab-box" data-tab="profile">
                    Personal & Address Details
                </button>

                <button class="edit-tab-box" data-tab="password">
                    Identity, Bank & Emergency
                </button>

                <button class="edit-tab-box" data-tab="terms">
                    Previous Employment & Onboarding
                </button>

                <button class="edit-tab-box" data-tab="rulebook">
                   Imported Metadata & Document Paths
                </button>

                <button class="edit-tab-box" data-tab="posh">
                    Compliance Details
                </button>

                <button class="edit-tab-box" data-tab="travel">
                   Documents Table Entries
                </button>

                <button class="edit-tab-box" data-tab="sales-target">
                    Sales Target
                </button>

            </div>

            <!-- Right Content -->

            <div class="edit-employee-tab-content">
           <form id="employeeEditForm" method="POST" action="{{ route('admin.employees.update',$employee) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div id="panel" class="tab-pane active">
                    <div class="edit-employee-form">
                        <div class="form-grid">
                            <div class="field">
                                <label class="lbl">Employee Code</label>
                                <input type="text" name="employee_code" value="{{ old('employee_code', $employee->employee_code ?? $employeeCode) }}" placeholder="e.g. CHALO0001">
                                 @error('employee_code')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
                            </div>

                            <div class="field">
                               <label class="lbl">Full Name *</label>
                              <input type="text" name="full_name" value="{{ old('full_name', $employee->full_name ?? '') }}" required placeholder="As per ID proof">
                               @error('full_name')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
                            </div>

                            <div class="field">
                                <label class="lbl">Personal Email *</label>
                                 <input type="email" name="email" value="{{ old('email', $employee->email ?? '') }}" required placeholder="employee@email.com">
                                 @error('email')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
                            </div>

                            <div class="field">
                                <label class="lbl">Mobile Number *</label>
                                <input type="tel" name="phone" value="{{ old('phone', $employee->phone ?? '') }}"  required   maxlength="10"  minlength="10"  pattern="[0-9]{10}" placeholder="+91 XXXXX XXXXX"  oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0,10);">
                                 @error('phone')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
                            </div>

                            <div class="field">
                                <label class="lbl">Date of Joining *</label>
                                <input type="date" name="date_of_joining" value="{{ old('date_of_joining', isset($employee) && $employee->date_of_joining ? $employee->date_of_joining->format('Y-m-d') : '') }}" required>
                                 @error('date_of_joining')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
                            </div>


                            <div class="field">
                                <label class="lbl">Date of Birth</label>
                                 <input type="date" name="date_of_birth" value="{{ old('date_of_birth', isset($employee) && $employee->date_of_birth ? $employee->date_of_birth->format('Y-m-d') : '') }}">
                                  @error('date_of_birth')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
                            </div>

                            <div class="field">
                                <label class="lbl">Department *</label>
                                <select name="department_id" id="department_id" required>
                                    <option value="">Select</option>
                                        @foreach($departments as $dept)
                                            <option value="{{ $dept->id }}"
                                                {{ old('department_id', $employee->department_id ?? '') == $dept->id ? 'selected' : '' }}>
                                                {{ $dept->name }}
                                            </option>
                                        @endforeach
                                </select>
                            </div>

                            <div class="field">
                                <label class="lbl">Designation *</label>
                                <select name="role_id" id="role_id" required>
                                    <option value="">Select Role</option>
                                     @foreach($roles as $role)
                                            <option value="{{ $role->id }}"
                                                data-department="{{ $role->department_id }}"
                                                {{ old('role_id', $employee->role_id ?? '') == $role->id ? 'selected' : '' }}>
                                                {{ $role->name }}
                                            </option>
                                     @endforeach
                                </select>
                                 @error('role_id')
                                    <span style="color:var(--red);font-size:11px;">
                                        {{ $message }}
                                    </span>
                                @enderror
                            </div>

                            <div class="field">
                                <label class="lbl">Employment Type *</label>
                                <select name="employment_type" required>
                                    @foreach($employmentTypes as $type)
                                        <option value="{{ $type }}" {{ old('employment_type', $employee->employment_type ?? 'Full-Time') === $type ? 'selected' : '' }}>{{ $type }}</option>
                                    @endforeach
                                </select>
                             @error('employment_type')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
                            </div>

                            <div class="field">
                                <label class="lbl">Gross Salary (₹/month) *</label>
                               <input type="number" name="gross_salary" value="{{ old('gross_salary', $employee->gross_salary ?? '') }}" required step="0.01" min="0">
                               @error('gross_salary')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
                            </div>

                            <div class="field">
                                <label class="lbl">Status *</label>
                                <select name="status" id="emp_status" required>
                                    @foreach($statuses as $key => $label)
                                        @if($employee?->status == 'exited')
                                    
                                        <option value="{{ $key }}" {{ old('status', $employee->status ?? '') === $key ? 'selected' : '' }}>{{ $label }}</option>
                                        @elseif($key !== 'exited')
                                    
                                        <option value="{{ $key }}" {{ old('status', $employee->status ?? 'probation') === $key ? 'selected' : '' }}>{{ $label }}</option>
                                        @endif
                                    @endforeach
                                </select>
                                @error('status')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
                            </div>

                            <input type="hidden" name="reporting_manager" id="reportingManagerName">
                            <div class="field">
                                <label class="lbl">Reporting Manager</label>
                                <select name="reporting_manager_id" id="reportingManager">
                                    <option value="">Select Manager</option>
                                        @foreach($employees as $emp)
                                            <option 
                                                value="{{ $emp->id }}" 
                                                data-name="{{ $emp->full_name }}"
                                                data-role="{{ $emp->role_id }}"
                                                data-department="{{ $emp->department_id }}"
                                                {{ old('reporting_manager_id', $employee->reporting_manager_id ?? '') == $emp->id ? 'selected' : '' }}>
                                                {{ $emp->full_name }}
                                            </option>
                                        @endforeach
                                </select>
                               @error('reporting_manager_id')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
                            </div>

                            <div class="field">
                                <label class="lbl">Probation End Date</label>
                               <input type="date" id="probation_end_date" name="probation_end_date" value="{{ old('probation_end_date', isset($employee) && $employee->probation_end_date ? $employee->probation_end_date->format('Y-m-d') : '') }}">
                               @error('probation_end_date')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
                            </div>

                            <div class="field">
                                <label class="lbl">Confirmed At</label>
                                  <input type="datetime-local" id="confirmed_at" name="confirmed_at" value="{{ old('confirmed_at', isset($employee) && $employee->confirmed_at ? $employee->confirmed_at->format('Y-m-d\\TH:i') : '') }}">
                                 @error('confirmed_at')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
                            </div>

                        </div>

                        <div class="update-btn-box">
                         

                            <button type="button" class="btn btn-primary updateEmployeeBtn">
                                Update
                            </button>
                        </div>

                    </div>

                </div>

                <div id="profile" class="tab-pane">
                    <div class="edit-employee-form">
                        <div class="form-grid">

                            <div class="field">
                                <label class="lbl">Gender</label>
                                <select name="gender">
                                <option value="">Select</option>
                                 @foreach($genders as $gender)
                                    <option value="{{ $gender }}" {{ old('gender', $employee->gender ?? '') === $gender ? 'selected' : '' }}>{{ $gender }}</option>
                                 @endforeach
                                </select>
                              @error('gender')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
                            </div>

                            <div class="field">
                                <label class="lbl">Category</label>
                                <input type="text" name="category" value="{{ old('category', $employee->category ?? '') }}" placeholder="General / OBC / SC / ST">
                                @error('category')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
                            </div>

                            <div class="field">
                                <label class="lbl">Blood Group</label>
                                <select name="blood_group">
                                    <option value="">Select</option>
                                    @foreach($bloodGroups as $group)
                                        <option value="{{ $group }}" {{ old('blood_group', $employee->blood_group ?? '') === $group ? 'selected' : '' }}>{{ $group }}</option>
                                    @endforeach
                                </select>
                             @error('blood_group')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
                            </div>

                            <div class="field">
                                <label class="lbl">Current Address</label>
                               <textarea name="current_address" rows="3" placeholder="Current address">{{ old('current_address', $employee->current_address ?? '') }}</textarea>
                               @error('current_address')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
                            </div>

                            <div class="field">
                                <label class="lbl">Current City</label>
                                  <input type="text" name="current_city" value="{{ old('current_city', $employee->current_city ?? '') }}">
                                  @error('current_city')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
                            </div>
 
                            <div class="field">
                             <label class="lbl">Current State</label>
                              <input type="text" name="current_state" value="{{ old('current_state', $employee->current_state ?? '') }}">
                              @error('current_state')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
                            </div>

                            <div class="field">
                                <label class="lbl">Current ZIP</label>
                                <input type="text" name="current_zip" value="{{ old('current_zip', $employee->current_zip ?? '') }}">
                                 @error('current_zip')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
                            </div>

                            <div class="field">
                                <label class="lbl">Current Country</label>
                                 <input type="text" name="current_country" value="{{ old('current_country', $employee->current_country ?? 'India') }}">
                                 @error('current_country')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
                            </div>

                            <div class="field">
                                <label class="lbl">Permanent Address</label>
                                <textarea name="permanent_address" rows="3" placeholder="Permanent address">{{ old('permanent_address', $employee->permanent_address ?? '') }}</textarea>
                               @error('permanent_address')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
                            </div>

                            <div class="field">
                                <label class="lbl">Permanent City</label>
                                <input type="text" name="permanent_city" value="{{ old('permanent_city', $employee->permanent_city ?? '') }}">
                                @error('permanent_city')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
                            </div>

                            <div class="field">
                                <label class="lbl">Permanent State</label>
                                 <input type="text" name="permanent_state" value="{{ old('permanent_state', $employee->permanent_state ?? '') }}">
                                 @error('permanent_state')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
                            </div>

                            <div class="field">
                                <label class="lbl">Permanent ZIP</label>
                                <input type="text" name="permanent_zip" value="{{ old('permanent_zip', $employee->permanent_zip ?? '') }}">
                                 @error('permanent_zip')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
                            </div>

                            <div class="field">
                               <label class="lbl">Permanent Country</label>
                                <input type="text" name="permanent_country" value="{{ old('permanent_country', $employee->permanent_country ?? 'India') }}">
                                @error('permanent_country')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
                            </div>

                        </div>

                        <div class="update-btn-box">
                          

                            <button type="button" class="btn btn-primary updateEmployeeBtn">
                                Update
                            </button>
                        </div>
                    </div>
                </div>

                <div id="password" class="tab-pane">

                    <div class="edit-employee-form">

                        <div class="form-grid">

                            <div class="field">
                                <label class="lbl">Aadhaar Number</label>
                              <input type="text" name="aadhaar_number" value="{{ old('aadhaar_number', $employee->aadhaar_number ?? '') }}">
                              @error('aadhaar_number')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
                            </div>

                            <div class="field">
                                <label class="lbl">PAN Number</label>
                                <input type="text" name="pan_number" value="{{ old('pan_number', $employee->pan_number ?? '') }}">
                                @error('pan_number')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
                            </div>

                            <div class="field">
                               <label class="lbl">Passport Number</label>
                              <input type="text" name="passport_number" value="{{ old('passport_number', $employee->passport_number ?? '') }}">
                               @error('passport_number')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
                            </div>

                            <div class="field">
                                <label class="lbl">Driving License Number</label>
                                <input type="text" name="driving_license_number" value="{{ old('driving_license_number', $employee->driving_license_number ?? '') }}">
                               @error('driving_license_number')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
                            </div>

                            <div class="field">
                                <label class="lbl">Bank Name</label>
                                <input type="text" name="bank_name" value="{{ old('bank_name', $employee->bank_name ?? '') }}">
                                @error('bank_name')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
                            </div>

                            <div class="field">
                                <label class="lbl">Account Holder</label>
                                <input type="text" name="account_holder" value="{{ old('account_holder', $employee->account_holder ?? '') }}">
                                @error('account_holder')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
                            </div>

                            <div class="field">
                                <label class="lbl">Account Number</label>
                                 <input type="text" name="account_number" value="{{ old('account_number', $employee->account_number ?? '') }}">
                                  @error('account_number')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
                            </div>

                            <div class="field">
                                <label class="lbl">IFSC Code</label>
                                  <input type="text" name="ifsc_code" value="{{ old('ifsc_code', $employee->ifsc_code ?? '') }}">
                                  @error('ifsc_code')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
                            </div>

                            <div class="field">
                                <label class="lbl">Nominee Name</label>
                                 <input type="text" name="nominee_name" value="{{ old('nominee_name', $employee->nominee_name ?? '') }}">
                                 @error('nominee_name')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
                            </div>

                            <div class="field">
                                <label class="lbl">Nominee Relation</label>
                                <input type="text" name="nominee_relation" value="{{ old('nominee_relation', $employee->nominee_relation ?? '') }}">
                               @error('nominee_relation')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
                            </div>

                            <div class="field">
                                <label class="lbl">Emergency Contact Name</label>
                                 <input type="text" name="emergency_name" value="{{ old('emergency_name', $employee->emergency_name ?? '') }}">
                                 @error('emergency_name')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
                            </div>

                            <div class="field">
                                <label class="lbl">Emergency Contact Phone</label>
                                 <input type="tel" name="emergency_phone" value="{{ old('emergency_phone', $employee->emergency_phone ?? '') }}" maxlength="10"  minlength="10"  pattern="[0-9]{10}" placeholder="+91 XXXXX XXXXX" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0,10);">
                                 @error('emergency_phone')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
                            </div>


                            <div class="field">
                                <label class="lbl">Emergency Contact Relation</label>
                                <input type="text" name="emergency_relation" value="{{ old('emergency_relation', $employee->emergency_relation ?? '') }}">
                                @error('emergency_relation')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
                            </div>

                            <div class="field">
                                <label class="lbl">PF Number</label>
                                <input type="text" name="pf_number" value="{{ old('pf_number', $employee->pf_number ?? '') }}">
                                @error('pf_number')
                                    <span style="color:var(--red);font-size:11px;">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="field">
                                <label class="lbl">UAN Number</label>
                                <input type="text" name="uan_number" value="{{ old('uan_number', $employee->uan_number ?? '') }}">
                                @error('uan_number')
                                    <span style="color:var(--red);font-size:11px;">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="field">
                                <label class="lbl">ESIC Number</label>
                                <input type="text" name="esic_number" value="{{ old('esic_number', $employee->esic_number ?? '') }}">
                                @error('esic_number')
                                    <span style="color:var(--red);font-size:11px;">{{ $message }}</span>
                                @enderror
                            </div>

                        </div>

                          <div class="update-btn-box">
                        
                            <button type="button" class="btn btn-primary updateEmployeeBtn">
                                Update
                            </button>
                        </div>
                    </div>
                </div>

                <div id="terms" class="tab-pane">
                    <div class="edit-employee-form">
                        <div class="field">
                                <label class="lbl">Is Fresher</label>

                                <label style="display:flex;align-items:center;gap:8px;font-size:13px;cursor:pointer;margin-top:5px;">
                                  <input type="checkbox" name="is_fresher" value="1" {{ old('is_fresher', $employee->is_fresher ?? false) ? 'checked' : '' }} style="accent-color:var(--yd);">
                                    Mark employee as fresher
                                </label>
                                @error('is_fresher')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
                            </div>
                        <div class="form-grid" style="margin-top:20px;">
                            <div class="field">
                                <label class="lbl">Last Employer</label>
                                <input type="text" name="last_employer" value="{{ old('last_employer', $employee->last_employer ?? '') }}">
                                @error('last_employer')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
                            </div>

                            <div class="field">
                                <label class="lbl">Last Job Title</label>
                                <input type="text" name="last_job_title" value="{{ old('last_job_title', $employee->last_job_title ?? '') }}">
                                 @error('last_job_title')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
                            </div>
                        </div>

                            <div class="field" style="margin: 10px 0px">
                                <label class="lbl">Previous Employer Address</label>
                                 <textarea name="previous_employer_address" rows="3">{{ old('previous_employer_address', $employee->previous_employer_address ?? '') }}</textarea>
                                @error('previous_employer_address')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
                            </div>

                        <div class="form-grid" style="margin: 10px 0px">
                            <div class="field">
                                <label class="lbl">Previous Employment Start</label>
                                <input type="date" name="emp_start_date" value="{{ old('emp_start_date', isset($employee) && $employee->emp_start_date ? $employee->emp_start_date->format('Y-m-d') : '') }}">
                                 @error('emp_start_date')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
                            </div>

                            <div class="field">
                                <label class="lbl">Previous Employment End</label>
                                <input type="date" name="emp_end_date" value="{{ old('emp_end_date', isset($employee) && $employee->emp_end_date ? $employee->emp_end_date->format('Y-m-d') : '') }}">
                                @error('emp_end_date')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
                            </div>
                         </div>
                         <div class="form-grid" style="margin: 10px 0px">
                            <div class="field">
                                <label class="lbl">Responsibilities</label>
                                <textarea name="responsibilities" rows="3">{{ old('responsibilities', $employee->responsibilities ?? '') }}</textarea>
                                @error('responsibilities')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
                            </div>

                            <div class="field">
                                <label class="lbl">Reason for Leaving</label>
                               <textarea name="reason_for_leaving" rows="3">{{ old('reason_for_leaving', $employee->reason_for_leaving ?? '') }}</textarea>
                               @error('reason_for_leaving')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
                            </div>
                        </div>

                            <div class="field">
                                <label class="lbl">Education Details</label>
                               <textarea name="education_details" rows="6">{{ old('education_details', 
                                    is_array($employee->education_details ?? null) 
                                        ? collect($employee->education_details)->map(function($edu){
                                            return "Degree: ".$edu['degree'].
                                            "\nInstitute: ".$edu['institute'].
                                            "\nYear: ".$edu['year'].
                                            "\nGrade: ".$edu['grade'].
                                            "\nCity: ".$edu['city'];
                                        })->implode("\n\n")
                                        : (is_string($employee->education_details ?? null) 
                                            ? collect(json_decode($employee->education_details, true))->map(function($edu){
                                                return "Degree: ".$edu['degree'].
                                                "\nInstitute: ".$edu['institute'].
                                                "\nYear: ".$edu['year'].
                                                "\nGrade: ".$edu['grade'].
                                                "\nCity: ".$edu['city'];
                                            })->implode("\n\n")
                                            : ''
                                        )
                                ) }}</textarea>
                                @error('education_details')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
                            </div>

                             <div class="form-grid" style="margin: 10px 0px">
                            <div class="field">
                                <label class="lbl">Current Step</label>
                                <input type="number" name="current_step" min="0" value="{{ old('current_step', $employee->current_step ?? '') }}">
                                @error('current_step')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
                            </div>

                            <div class="field">
                                <label class="lbl">Onboarding Completed At</label>
                                <input type="datetime-local" name="onboarding_completed_at" value="{{ old('onboarding_completed_at', isset($employee) && $employee->onboarding_completed_at ? $employee->onboarding_completed_at->format('Y-m-d\\TH:i') : '') }}">
                                 @error('onboarding_completed_at')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
                            </div>
                             </div>

                            <div class="field">
                                <label class="lbl">Notes</label>
                                <textarea name="notes" rows="3">{{ old('notes', $employee->notes ?? '') }}</textarea>
                                @error('notes')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
                            </div>

                        <div class="update-btn-box">
                          

                            <button type="button" class="btn btn-primary updateEmployeeBtn">
                                Update
                            </button>
                        </div>
                     </div>
                </div>

                <div id="rulebook" class="tab-pane">

                    <div class="edit-employee-form">

                        <div class="form-grid">

                            <div class="field">

                                <label class="lbl">IP Address</label>

                                <input type="text" name="ip_address" value="{{ old('ip_address', $employee->ip_address ?? '') }}">

                                @error('ip_address')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror

                            </div>



                            <div class="field">

                                <label class="lbl">Latitude</label>

                                <input type="number" step="0.0000001" name="latitude" value="{{ old('latitude', $employee->latitude ?? '') }}">

                                @error('latitude')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror

                            </div>



                            <div class="field">

                                <label class="lbl">Longitude</label>

                                <input type="number" step="0.0000001" name="longitude" value="{{ old('longitude', $employee->longitude ?? '') }}">

                                @error('longitude')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror

                            </div>

                            
                            <div class="field">

                                <label class="lbl">Work Permit</label>

                                <input type="text" name="work_permit" value="{{ old('work_permit', $employee->work_permit ?? '') }}">

                                @error('work_permit')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror

                            </div>




                            <div class="field">

                                <label class="lbl">Device</label>

                                <textarea name="device" rows="3">{{ old('device', $employee->device ?? '') }}</textarea>

                                @error('device')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror

                            </div>



                            {{-- <div class="field">
                                <label class="lbl">Aadhaar Document</label>
                                <input type="text" name="aadhar_document" value="{{ old('aadhar_document', $employee->aadhar_document ?? '') }}">
                                @error('aadhar_document')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
                            </div>

                            <div class="field">
                                <label class="lbl">PAN Document</label>
                                <input type="text" name="pan_document" value="{{ old('pan_document', $employee->pan_document ?? '') }}">
                                @error('pan_document')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror

                            </div>

                            <div class="field">
                                <label class="lbl">Passport Document</label>
                                <input type="text" name="passport_document" value="{{ old('passport_document', $employee->passport_document ?? '') }}">
                                @error('passport_document')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror

                            </div>

                            <div class="field">
                                <label class="lbl">Driving License Document</label>
                                <input type="text" name="driving_license_document" value="{{ old('driving_license_document', $employee->driving_license_document ?? '') }}">
                                @error('driving_license_document')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror

                            </div>

                            <div class="field">
                                <label class="lbl">Degree Certificate</label>
                                <input type="text" name="degree_certificate" value="{{ old('degree_certificate', $employee->degree_certificate ?? '') }}">
                                @error('degree_certificate')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
                            </div> --}}




                            {{-- <div class="field">
                                <label class="lbl">Profile Image</label>
                                <input type="text" name="profile_image" value="{{ old('profile_image', $employee->profile_image ?? '') }}">
                                @error('profile_image')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
                            </div> --}}



                            <div class="field">

                                <label class="lbl">Shift Time</label>

                                <select name="shift_time_id" required>

                                <option value="">Select</option>

                                @foreach($shiftTimes as $shift)

                                <option value="{{ $shift->id }}"

                                    {{ old('shift_time_id', $employee->shift_time_id ?? '') == $shift->id ? 'selected' : '' }}>

                                {{ \Carbon\Carbon::parse($shift->start_time)->format('h:i A') }} to {{\Carbon\Carbon::parse($shift->end_time)->format('h:i A')  }}

                                </option>

                                @endforeach
                            </select>
                            </div>
                        </div>

                          <div class="update-btn-box">
                         

                            <button type="button" class="btn btn-primary updateEmployeeBtn">
                                Update
                            </button>
                        </div>

                     </div>

                </div>

                <div id="posh" class="tab-pane">

                    <div class="edit-employee-form">

                        <div class="compliance-detail-form">
                            <div class="field" style="margin:10px 0px">
                                <label class="lbl">Background Check Status</label>
                                <select name="compliance[bg_check_status]">
                                @foreach(['pending' => 'Pending', 'in_progress' => 'In Progress', 'clear' => 'Clear', 'adverse' => 'Adverse'] as $value => $label)
                                    <option value="{{ $value }}" {{ old('compliance.bg_check_status', $compliance?->getAttributes()['bg_check_status'] ?? 'pending') === $value ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                                </select>
                                @error('compliance.bg_check_status')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
                            </div>

                            <div class="field">
                                <label class="lbl">Background Check Notes</label>
                                <textarea name="compliance[bg_check_notes]" rows="3">{{ old('compliance.bg_check_notes', $compliance?->bg_check_notes ?? '') }}</textarea>
                                @error('compliance.bg_check_notes')<span style="color:var(--red);font-size:11px;">{{ $message }}</span>@enderror
                            </div>

                            <div class="field compliance-check-box" style="margin:10px 0px">
                                @foreach([
                                    'nda_signed' => 'NDA signed',
                                    'tnc_signed' => 'T&C signed',
                                    'rule_book_signed' => 'Rule book signed',
                                    'travel_policy_signed' => 'Travel policy signed',
                                    'posh_completed' => 'POSH completed',
                                    'police_verification' => 'Police verification completed',
                                ] as $field => $label)
                                    <label style="display:flex;align-items:center;gap:8px;font-size:13px;cursor:pointer;">
                                    <input type="checkbox" name="compliance[{{ $field }}]" value="1" {{ old('compliance.' . $field, $compliance?->{$field} ?? false) ? 'checked' : '' }} style="accent-color:var(--yd);">
                                    {{ $label }}
                                    </label>
                                @endforeach
                            </div>
                        </div>
                          <div class="update-btn-box">
                           

                            <button type="button" class="btn btn-primary updateEmployeeBtn">
                                Update
                            </button>
                        </div>
                    </div>
                </div>

                <div id="sales-target" class="tab-pane">
                    <div class="edit-employee-form">

                        <div class="form-grid">

                            <div class="field">
                                <label class="lbl">Target</label>
                                <select name="target">
                                    <option value="">Select Target</option>

                                    @foreach([
                                        'daily' => 'Daily',
                                        'weekly' => 'Weekly',
                                        '1 monthly' => '1 Monthly',
                                        '3 monthly' => '3 Monthly',
                                        '6 monthly' => '6 Monthly',
                                        '1 year' => '1 Year'
                                    ] as $value => $label)

                                        <option value="{{ $value }}"
                                            {{ old('target', $saleDetail->target ?? '') == $value ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>

                                    @endforeach
                                </select>
                            </div>

                            <div class="field">
                                <label class="lbl">Sale For</label>
                                <input
                                    type="text"
                                    name="sale_for"
                                    value="{{ old('sale_for', $saleDetail->sale_for ?? '') }}">
                            </div>

                            <div class="field">
                                <label class="lbl">Value Amount</label>
                                <input
                                    type="text"
                                    name="value_amount"
                                    placeholder="50 LAKH / 1 CRORE"
                                    value="{{ old('value_amount', $saleDetail->value_amount ?? '') }}">
                            </div>

                            <div class="field">
                                <label class="lbl">Area Location</label>
                                <input
                                    type="text"
                                    name="area_location"
                                    value="{{ old('area_location', $saleDetail->area_location ?? '') }}">
                            </div>

                        </div>

                        <div class="update-btn-box">
                            <button type="button" class="btn btn-primary updateEmployeeBtn">
                                Update
                            </button>
                        </div>

                    </div>
                </div>
           </form>
           
                <div id="travel" class="tab-pane">

                    <div class="document-table-box">

                        <div style="font-size:11px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:12px;">Documents Table Entries</div>

                        {{-- Upload Section --}}

                        <div style="background:#f8f9fa;border:1px solid var(--border);border-radius:8px;padding:16px;margin-bottom:16px;">

                        <div style="font-size:13px;font-weight:600;margin-bottom:12px;">Upload Document</div>

                        <div style="display:flex;gap:12px;align-items:flex-end;flex-wrap:wrap;">
                            <div class="field document-field-01">
                            <label class="lbl">Document Type</label>
                            <select id="documentTypeSelect" style="width:100%;">
                                <option value="">Select document type</option>
                                @foreach($documentLabels as $type => $label)
                                <option value="{{ $type }}">{{ $label }}</option>
                                @endforeach
                            </select>
                            </div>

                            <div class="field field-02" style="flex:2;min-width:300px;margin:0;">
                            <label class="lbl">File</label>
                             <input style="font-size:11px" type="file" id="documentFileInput" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.gif,.webp,.bmp,.tif,.tiff,.svg">
                            </div>

                            <div style="flex:0;">
                             @if(\App\Helpers\PermissionHelper::checkPermission('employees', 'edit'))
                            <button type="button" id="uploadDocumentBtn" class="btn btn-primary" style="white-space:nowrap;padding: 10px 18px;">
                                📤 Upload
                            </button>
                            @endif
                            </div>
                        </div>

                        <div id="uploadProgress" style="display:none;margin-top:12px;">
                            <div style="background:#e9ecef;border-radius:4px;height:8px;overflow:hidden;">
                            <div id="uploadProgressBar" style="background:var(--primary);height:100%;width:0%;transition:width 0.3s;"></div>
                            </div>
                            <div id="uploadProgressText" style="font-size:11px;color:var(--muted);margin-top:4px;">Uploading...</div>
                        </div>
                        </div>

                        {{-- Documents Table --}}

                        <div class="tbl-wrap employee-record-table-box">
                        <table id="documentsTable" class="employee-record-table-wrapper">
                            <thead>
                            <tr>
                                <th>Type</th>
                                <th>File Name</th>
                                <th>Size</th>
                                <th>Upload Date</th>
                              
                                <th>Actions</th>
                            </tr>
                            </thead>
                            <tbody id="documentsTableBody">

                            @if($documents->count() > 0)

                                @foreach($documents as $doc)

                                <tr data-document-id="{{ $doc->id }}">

                                    <td><span class="badge badge-blue">{{ $documentLabels[$doc->type] ?? ucfirst(str_replace('_', ' ', $doc->type)) }}</span></td>
                                    <td data-label="File Name">{{ $doc->original_name }}</td>
                                    <td data-label="Size">{{ $doc->file_size ? number_format($doc->file_size / 1024, 2) . ' KB' : 'N/A' }}</td>
                                    <td data-label="Upload Date">
                                        <div>
                                            <div>
                                                {{ $doc->created_at?->format('d M Y, h:i A') ?? 'N/A' }}
                                            </div>
                                        
                                            <div style="margin-top: 5px;">
                                                @if($doc->status === 'verified')
                                                    <span class="badge badge-green">✅ Verified</span>
                                                @elseif($doc->status === 'uploaded')
                                                    <span class="badge badge-yellow">📄 Uploaded</span>
                                                @elseif($doc->status === 'rejected')
                                                    <span class="badge badge-red">❌ Rejected</span>
                                                    @if($doc->rejection_reason)
                                                    <div style="font-size:10px;color:var(--red);margin-top:2px;" title="{{ $doc->rejection_reason }}">⚠️ {{ Str::limit($doc->rejection_reason, 30) }}</div>
                                                    @endif
                                                @else
                                                    <span class="badge badge-gray">{{ ucfirst($doc->status) }}</span>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                  
                                    <td data-label="Actions" class="employee-action-btn">
                                    <div style="display: flex; gap:10px;">
                                        @php
                                            $documentUrl = $resolveS3Url($doc->file_path);
                                        @endphp

                                        @if($documentUrl)
                                            <a style="white-space: nowrap;" href="{{ $documentUrl }}" target="_blank" rel="noopener" class="btn btn-primary">
                                            👁️ View
                                            </a>
                                        @endif

                                       <button type="button" style="white-space: nowrap;" onclick="deleteDocument({{ $doc->id }}, '{{ $documentLabels[$doc->type] ?? ucfirst(str_replace('_', ' ', $doc->type)) }}')"    class="btn btn-sm btn-danger"> 
                                       
                                            🗑️ Delete
                                        </button>
                                    </div>
                                    </td>
                                </tr>
                                @endforeach
                            @else
                                <tr>
                                <td colspan="6" style="text-align:center;color:var(--muted);padding:24px;">
                                    No documents uploaded yet. Use the form above to upload documents.
                                </td>
                                </tr>
                            @endif
                            </tbody>
                        </table>
                        </div>
                        <div style="font-size:11px;color:var(--muted);margin-top:8px;">Upload PDF, DOC, DOCX, or image files (max 10MB). Each document type can only have one file at a time.</div>
                    </div>
                </div>
           
            </div>
        </div>
    </div>

@endsection


@push('scripts')

   
<script>

    // document.querySelectorAll('.updateEmployeeBtn').forEach(button => {
    //     button.addEventListener('click', function(e){
            
    //         e.preventDefault();
    //         let form = document.querySelector('#employeeEditForm');
    //         let formData = new FormData(form);
            
    //         fetch(form.action, {
    //             method: "POST",
    //             headers:{
    //                 "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content,
    //                 "Accept":"application/json",
    //                 "X-Requested-With":"XMLHttpRequest"
    //             },
    //             body: formData
    //         })
    //         .then(response => response.json())
    //         .then(data => {

    //             if(data.success){

    //                 document.getElementById('ajaxMessage').innerHTML = `
    //                     <div class="alert alert-success">
    //                         <span>✅ ${data.message}</span>
    //                         <button type="button" class="alert-close" onclick="this.parentElement.remove()">×</button>
    //                     </div>
    //                 `;

    //             }
    //             else{
    //                 alert("❌ " + (data.message ?? 'Update failed'));
    //             }

    //         })
    //         .catch(error=>{
    //             console.log(error);
    //            // alert('Something went wrong');
    //         });

    //     });

    // });


    document.addEventListener("DOMContentLoaded", function () {

    // Agar script dobara load ho jaye to listener dobara register na ho
    if (window.employeeUpdateInitialized) {
        return;
    }
    window.employeeUpdateInitialized = true;

    let isSubmitting = false;

    document.querySelectorAll(".updateEmployeeBtn").forEach(button => {

        button.addEventListener("click", function (e) {

            e.preventDefault();
            e.stopPropagation();

            // Duplicate request stop
            if (isSubmitting) {
                return;
            }

            isSubmitting = true;

            button.disabled = true;
            button.innerHTML = "Updating...";

            const form = document.getElementById("employeeEditForm");
            const formData = new FormData(form);

            fetch(form.action, {
                method: "POST",
                headers: {
                    "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content,
                    "Accept": "application/json",
                    "X-Requested-With": "XMLHttpRequest"
                },
                body: formData
            })
            .then(async response => {

                const data = await response.json();

                if (!response.ok) {
                    throw data;
                }

                return data;
            })
            .then(data => {

                if (data.success) {

                    document.getElementById("ajaxMessage").innerHTML = `
                        <div class="alert alert-success">
                            <span>✅ ${data.message}</span>
                            <button type="button"
                                    class="alert-close"
                                    onclick="this.parentElement.remove()">×</button>
                        </div>
                    `;
                } else {

                    document.getElementById("ajaxMessage").innerHTML = `
                        <div class="alert alert-danger">
                            <span>❌ ${data.message ?? 'Update failed.'}</span>
                        </div>
                    `;
                }

            })
            .catch(error => {

                console.log(error);

                if (error.errors) {

                    let html = '<div class="alert alert-danger"><ul style="margin:0;padding-left:18px;">';

                    Object.values(error.errors).forEach(messages => {
                        messages.forEach(message => {
                            html += `<li>${message}</li>`;
                        });
                    });

                    html += "</ul></div>";

                    document.getElementById("ajaxMessage").innerHTML = html;

                } else {

                    document.getElementById("ajaxMessage").innerHTML = `
                        <div class="alert alert-danger">
                            <span>❌ Something went wrong.</span>
                        </div>
                    `;
                }

            })
            .finally(() => {

                isSubmitting = false;

                button.disabled = false;
                button.innerHTML = "Update";

            });

        }, { once: false });

    });

});

</script>

    
   <script>
        (function() {
            'use strict';

            const employeeId = {{ $employee->id }};
            const deleteBaseUrl = "{{ url($routePrefix.'/employees') }}"; 
            const  routePrefix =  "{{ $routePrefix }}";

             const uploadUrl = "{{ route($routePrefix.'.employees.documents.upload', $employee) }}";
         
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ||
                '{{ csrf_token() }}';

            const documentTypeSelect = document.getElementById('documentTypeSelect');
            const documentFileInput = document.getElementById('documentFileInput');
            const uploadDocumentBtn = document.getElementById('uploadDocumentBtn');
            const uploadProgress = document.getElementById('uploadProgress');
            const uploadProgressBar = document.getElementById('uploadProgressBar');
            const uploadProgressText = document.getElementById('uploadProgressText');
            const documentsTableBody = document.getElementById('documentsTableBody');

            const documentLabels = @json($documentLabels ?? []);
            const uploadedDocumentTypes = @json($documents->pluck('type')->toArray() ?? []);

            // Remove already-uploaded document types from dropdown
            function filterDocumentDropdown() {
                const options = documentTypeSelect.querySelectorAll('option');
                options.forEach(function(option) {
                    const value = option.value;
                    if (value && uploadedDocumentTypes.includes(value)) {
                        option.remove();
                    }
                });
            }

            // Run on page load
            filterDocumentDropdown();

            // Upload document via AJAX
            if (uploadDocumentBtn) {
                uploadDocumentBtn.addEventListener('click', function() {
                    const documentType = documentTypeSelect.value;
                    const file = documentFileInput.files[0];

                    // Validation
                    if (!documentType) {
                        alert('Please select a document type');
                        return;
                    }

                    if (!file) {
                        alert('Please select a file to upload');
                        return;
                    }

                    // Check file size (10MB max)
                    if (file.size > 10 * 1024 * 1024) {
                        alert('File size must be less than 10MB');
                        return;
                    }

                    // Prepare FormData
                    const formData = new FormData();
                    formData.append('document_type', documentType);
                    formData.append('file', file);

                    // Show progress
                    uploadProgress.style.display = 'block';
                    uploadProgressBar.style.width = '0%';
                    uploadProgressText.textContent = 'Uploading...';
                    uploadDocumentBtn.disabled = true;

                    // Upload using XMLHttpRequest for progress tracking
                    const xhr = new XMLHttpRequest();
                    xhr.open('POST', uploadUrl, true);
                    xhr.setRequestHeader('X-CSRF-TOKEN', csrfToken);
                    xhr.setRequestHeader('Accept', 'application/json');

                    // Progress handler
                    xhr.upload.addEventListener('progress', function(e) {
                        if (e.lengthComputable) {
                            const percentComplete = Math.round((e.loaded / e.total) * 100);
                            uploadProgressBar.style.width = percentComplete + '%';
                            uploadProgressText.textContent = 'Uploading... ' + percentComplete + '%';
                        }
                    });

                    // Load handler (success/error)
                    xhr.addEventListener('load', function() {
                        try {
                            const response = JSON.parse(xhr.responseText);

                            if (xhr.status === 200 && response.success) {
                                // Success
                                // addDocumentToTable(response.document);
                              
                               uploadProgressText.textContent = '✅ ' + response.message;
                                // Reset form
                                documentTypeSelect.value = '';
                                documentFileInput.value = '';

                                //  uploadedDocumentTypes.push(response.document.type);
                                  addDocumentToTable(response.document);
                                // Check if empty table message exists and remove it
                                const emptyRow = documentsTableBody.querySelector('tr td[colspan="6"]');
                                if (emptyRow) {
                                    emptyRow.parentElement.remove();
                                }
                            } else {
                                // Error from server
                                const errorMsg = response.error || response.message || 'Upload failed';
                                uploadProgressText.textContent = '❌ ' + errorMsg;
                                alert('Upload failed: ' + errorMsg);
                            }
                        } catch (e) {
                            uploadProgressText.textContent = '❌ Upload failed';
                            alert('Error processing server response');
                        }

                        uploadDocumentBtn.disabled = false;

                        // Hide progress after 3 seconds
                        setTimeout(function() {
                            uploadProgress.style.display = 'none';
                        }, 3000);
                    });

                    // Error handler
                    xhr.addEventListener('error', function() {
                        uploadProgressText.textContent = '❌ Network error';
                        uploadDocumentBtn.disabled = false;
                        alert('Network error during upload');

                        setTimeout(function() {
                            uploadProgress.style.display = 'none';
                        }, 3000);
                    });

                    // Send request
                    xhr.send(formData);
                });
            }

            // Add document row to table
            function addDocumentToTable(doc) {
                const existingRow = documentsTableBody.querySelector(
                    `tr[data-document-id="${doc.id}"]`
                );

                if(existingRow){
                    return;
                }
                const fileSize = doc.file_size ? (doc.file_size / 1024).toFixed(2) + ' KB' : 'N/A';
                const typeLabel = documentLabels[doc.type] || doc.type.replace(/_/g, ' ').replace(/\b\w/g, l => l
                    .toUpperCase());

                let statusBadge = '';
                if (doc.status === 'verified') {
                    statusBadge = '<span class="badge badge-green">✅ Verified</span>';
                } else if (doc.status === 'uploaded') {
                    statusBadge = '<span class="badge badge-yellow">📄 Uploaded</span>';
                } else if (doc.status === 'rejected') {
                    statusBadge = '<span class="badge badge-red">❌ Rejected</span>';
                } else {
                    statusBadge = '<span class="badge badge-gray">' + doc.status.charAt(0).toUpperCase() + doc.status
                        .slice(1) + '</span>';
                }

                const row = document.createElement('tr');
                row.setAttribute('data-document-id', doc.id);
                row.innerHTML = `
      <td><span class="badge badge-blue">${typeLabel}</span></td>
      <td>${doc.original_name}</td>
      <td>${fileSize}</td>
      <td>${doc.created_at || 'N/A'}</td>
      <td>${statusBadge}</td>
      <td style="display:flex;gap:6px;flex-wrap:wrap;">
       
        <a href="/admin/employees/documents/${doc.id}/download"
        class="btn btn-primary">
        View
        </a>

        <button type="button"
        onclick="deleteDocument(${doc.id}, '${typeLabel}')"
        class="btn btn-sm btn-danger">
        Delete
        </button>
      </td>
    `;

                // If first document, clear the empty message
                if (documentsTableBody.children.length === 1 && documentsTableBody.querySelector(
                        'tr td[colspan="6"]')) {
                    documentsTableBody.innerHTML = '';
                }

                documentsTableBody.insertBefore(row, documentsTableBody.firstChild);

                // Remove uploaded type from dropdown
                const optionToRemove = documentTypeSelect.querySelector(`option[value="${doc.type}"]`);
                if (optionToRemove) {
                    optionToRemove.remove();
                }
            }

            // Delete document
            window.deleteDocument = function(documentId, documentType) {
                if (!confirm(`Are you sure you want to delete "${documentType}"? This action cannot be undone.`)) {
                    return;
                }

            
                const deleteUrl = `${deleteBaseUrl}/${employeeId}/documents/${documentId}`;
                const row = documentsTableBody.querySelector(`tr[data-document-id="${documentId}"]`);

                if (row) {
                    row.style.opacity = '0.5';
                }

                // Find the document type to re-add to dropdown
                const deletedType = row?.getAttribute('data-document-id') ? documentType : null;

                fetch(deleteUrl, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            if (row) {
                                row.remove();
                            }

                            // Remove deleted document type from uploaded list
                                const index = uploadedDocumentTypes.indexOf(
                                    documentType.toLowerCase().replace(/ /g, '_')
                                );
                                  
                                //const index = uploadedDocumentTypes.indexOf(documentType);

                                if (index > -1) {
                                    uploadedDocumentTypes.splice(index, 1);
                                }

                            // Check if table is empty now
                            if (documentsTableBody.children.length === 0) {
                                documentsTableBody.innerHTML = `
            <tr>
              <td colspan="6" style="text-align:center;color:var(--muted);padding:24px;">
                No documents uploaded yet. Use the form above to upload documents.
              </td>
            </tr>
          `;
                            }

                            // Re-add document type to dropdown
                            readdDocumentTypeToDropdown(documentType);

                            alert('✅ Document deleted successfully');
                        } else {
                            alert('❌ Delete failed: ' + (data.message || 'Unknown error'));
                            if (row) {
                                row.style.opacity = '1';
                            }
                        }
                    })
                    .catch(error => {
                        alert('❌ Delete failed: Network error');
                        if (row) {
                            row.style.opacity = '1';
                        }
                    });
            };

            // Re-add document type to dropdown after deletion
            function readdDocumentTypeToDropdown(type) {
                const label = documentLabels[type];
                if (!label) return;

                const existingOption = documentTypeSelect.querySelector(`option[value="${type}"]`);
                if (existingOption) return; // Already exists

                const options = documentTypeSelect.querySelectorAll('option');
                let inserted = false;

                for (let i = 1; i < options.length; i++) {
                    const currentLabel = options[i].textContent;
                    if (label < currentLabel) {
                        const newOption = document.createElement('option');
                        newOption.value = type;
                        newOption.textContent = label;
                        options[i].before(newOption);
                        inserted = true;
                        break;
                    }
                }

                if (!inserted) {
                    const newOption = document.createElement('option');
                    newOption.value = type;
                    newOption.textContent = label;
                    documentTypeSelect.appendChild(newOption);
                }
            }

        })();
    </script>


    <script>
        setTimeout(() => {
            document.querySelectorAll('.alert').forEach(el => {
                el.style.transition = '0.4s';
                el.style.opacity = '0';
                el.style.transform = 'translateY(-10px)';

                setTimeout(() => el.remove(), 400);
            });
        }, 7000);
    </script>

    <script>
        document.querySelectorAll('.edit-tab-box').forEach(function(tab){
            tab.addEventListener('click',function(){

                document.querySelectorAll('.edit-tab-box').forEach(function(btn){
                    btn.classList.remove('active');
                });

                document.querySelectorAll('.tab-pane').forEach(function(content){
                    content.classList.remove('active');
                });

                this.classList.add('active');

                document.getElementById(this.dataset.tab).classList.add('active');

            });
        });

    </script>

@endpush
