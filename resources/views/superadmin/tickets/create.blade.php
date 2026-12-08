@extends('layouts.super_admin')
@section('title', 'Create Ticket')
@section('page-title', 'Create Ticket')
@section('page-sub', 'Create a new support ticket')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        .form-section {
            border: 1px solid #e5e9f2;
            border-radius: 12px;
            padding: 24px;
            background: var(--white);
            margin-bottom: 20px;
        }

        .form-group{
            display: flex;
            gap:6px;
            flex-direction: column;
        }
        .form-section-title {
            border-left: 4px solid var(--yellow);
            padding-left: 12px;
            margin-bottom: 20px;
            font-size: 14px;
            font-weight: 700;
            color: #364a63;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .platform-card {
            border: 2px solid #e5e9f2;
            border-radius: 12px;
            padding: 16px;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
            text-align: center;
        }

        /* CSS Grid container: always 4 equal columns, wraps to 2 on phones */
        .platform-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
        }

        .platform-card:hover {
            border-color: var(--yellow);
            background: #f5f6ff;
        }

        .platform-card.active {
            border-color: var(--yellow);
             background: var(--gray-01)
            box-shadow: 0 4px 20px rgba(101, 118, 255, 0.2);
            transform: translateY(-2px);
        }

        .platform-card.active h6 {
            color:  var(--yellow);
        }

        .platform-card.staff-card.active .platform-icon {
            background: #6576ff;
            color: var(--white);
        }

        .platform-card.ecom-card.active .platform-icon {
            background: #1ee0ac;
            color: var(--white);
        }

        .platform-card .platform-icon {
            width: 46px;
            height: 46px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }

        .platform-card.staff-card .platform-icon {
            background: #e9efff;
            color: #6576ff;
        }

        .platform-card.ecom-card .platform-icon {
            background: #e8f9f0;
            color: #1ee0ac;
        }

        .platform-card h6 {
            margin: 0;
            font-size: 14px;
            font-weight: 700;
        }

        .platform-card small {
            color: #8094ae;
            font-size: 12px;
        }

        .form-control:focus {
            border-color: #6576ff;
            box-shadow: 0 0 0 3px rgba(101, 118, 255, 0.1);
        }

        textarea.form-control {
            resize: vertical;
        }

        .dynamic-fields {
            background: #f8f9fc;
            border: 1px dashed #c8d1e8;
            border-radius: 10px;
            padding: 20px;
            margin-top: 20px;
        }

        .priority-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .file-upload-area {
            border: 2px dashed #c8d1e8;
            border-radius: 10px;
            padding: 30px;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s;
            background: #f8f9fc;
        }

        .file-upload-area:hover {
            border-color: #6576ff;
            background: #f5f6ff;
        }

        .file-upload-area i {
            font-size: 30px;
            color: #8094ae;
            margin-bottom: 8px;
            display: block;
        }

        .platform-card.coming-soon-card {
            opacity: 0.55;
            cursor: not-allowed;
            background: #f8f9fc;
        }

        .platform-card.coming-soon-card .platform-icon {
            background: #f1f3f6;
            color: #8094ae;
        }

        .staff-detail-form{
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
        }

         .staff-detail-form .form-group{
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .create-btn{
            display: flex;
            gap: 10px;
            align-items: center;
            padding: 20px;
        }

        .electronic-detail-form{
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
        }

        .create-ticket-box{
            display: flex;
            gap: 20px;
        }

        .create-ticket-left-box{
            width: 70%;
        }

          .create-ticket-right-box{
            width: 30%;
        }


        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 37px !important;
            font-size: 13px !important;
            height: 37px !important;
            background: var(--gray-01) !important;
            border-radius: 7px !important;
            border: 1.5px solid var(--border-01) !important;
        }

        .select2-container--default .select2-selection--single {
            border: none !important; 
            height: 37px !important;
            border-radius: 7px !important;
        }


        /* responsive css start  */
        @media(max-width:1199px){
        .create-ticket-box {
           flex-direction: column;
        }
         .create-ticket-left-box{
            width: 100%;
        }

          .create-ticket-right-box{
            width: 100%;
        }
        }

        @media(max-width:991px){
            .platform-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .form-section {
                padding: 16px;
            }

            .platform-card {
                padding: 12px 14px;
                gap: 10px;
            }

            .platform-card .platform-icon {
                width: 38px;
                height: 38px;
                font-size: 16px;
            }

            .platform-card h6 {
                font-size: 13px;
            }
        }

        @media (max-width: 576px) {
            .staff-detail-form {
                grid-template-columns: repeat(1, 1fr);
            }
            .electronic-detail-form{
                grid-template-columns: repeat(1, 1fr);
            }
        }

    </style>

    <div class="nk-block-head nk-block-head-sm">
        <div class="card">
            <div class="card-body">
                <div class="nk-block-between" style="display: flex;
                justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
            <div class="nk-block-head-content">
                <h3 class="nk-block-title page-title">Create Ticket</h3>
                <p class="text-muted mt-1" style="font-size:13px;">Fill in the details to open a new support ticket</p>
            </div>
            <div class="nk-block-head-content">
                <a href="{{ route('superadmin.tickets.index') }}"
                    class="btn btn-sm btn-outline bg-white d-none d-sm-inline-flex">
                    <em class="icon ni ni-arrow-left"></em>
                    <span>Back to Tickets</span>
                </a>
            </div>
        </div>
            </div>
        </div>
    </div>

    <div class="nk-block">
        @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
            <strong><em class="icon ni ni-cross-circle me-1"></em>Validation Errors</strong>
            <ul class="mb-0 mt-1">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        <form action="{{ route('superadmin.tickets.store') }}" method="POST" enctype="multipart/form-data"
            id="createTicketForm">
            @csrf

            <div class="create-ticket-box">
                <div class="create-ticket-left-box">
                    {{-- STEP 1: Platform --}}
                    <div class="form-section">
                        <div class="form-section-title">Step 1 &mdash; Select Platform</div>
                        {{-- Platform grid: always 4 side-by-side, wraps to 2 on mobile --}}
                        <div class="platform-grid">
                            {{-- Staff --}}
                            <div class="platform-card staff-card" id="staff_card" onclick="selectPlatform('staff')">
                                <div class="platform-icon"><i class="fa fa-users"></i></div>
                                <div>
                                    <h6>Staff Module</h6>
                                    <small>HR, Payroll, Employees</small>
                                </div>
                            </div>

                            {{-- Electronic Shop --}}
                            <div class="platform-card ecom-card" id="ecom_card" onclick="selectPlatform('electronic')">
                                <div class="platform-icon"><i class="fa fa-shopping-cart"></i></div>
                                <div>
                                    <h6>Electronic Shop</h6>
                                    <small>E-commerce, Orders</small>
                                </div>
                            </div>

                            {{-- Restaurant (Coming Soon) —— remove coming-soon-card to activate --}}
                            <div class="platform-card coming-soon-card" title="Coming Soon">
                                <div class="platform-icon"><i class="fa fa-cutlery"></i></div>
                                <div>
                                    <h6>Restaurant</h6>
                                    <small>Menu, Orders, Tables</small>
                                    <span class="badge mt-1"
                                        style="background:#f1f3f6;color:#8094ae;font-size:10px;">Soon</span>
                                </div>
                            </div>

                            {{-- Appointment (Coming Soon) —— remove coming-soon-card to activate --}}
                            <div class="platform-card coming-soon-card" title="Coming Soon">
                                <div class="platform-icon"><i class="fa fa-calendar"></i></div>
                                <div>
                                    <h6>Appointment</h6>
                                    <small>Booking, Scheduling</small>
                                    <span class="badge mt-1"
                                        style="background:#f1f3f6;color:#8094ae;font-size:10px;">Soon</span>
                                </div>
                            </div>

                        </div>
                        <input type="hidden" name="platform" id="platform" value="{{ old('platform') }}" required>

                        {{-- Staff Dynamic Fields --}}
                        <div id="staff_fields" class="dynamic-fields mt-3"
                            style="{{ old('platform') == 'staff' ? '' : 'display:none;' }}">
                            <p class="form-section-title mb-3" style="font-size:12px;">Staff Details</p>
                            <div class="staff-detail-form">
                                <div class="form-group">
                                    <label class="form-label">Tenant</label>
                                         <select class="ticket-select2 form-control"
                                            name="staff_tenant_id"
                                            id="staff_tenant_id">
                                            <option value="">Select Tenant</option>
                                        <option value="">Select Tenant</option>
                                        @foreach ($staffTenants as $tenant)
                                        <option value="{{ $tenant->id }}" {{ old('staff_tenant_id')==$tenant->id ?
                                            'selected' : '' }}>
                                            {{ $tenant->name ?? 'Tenant #' . $tenant->id }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label class="form-label">Raised By (Employee)</label>
                                         <select class="ticket-select2 form-control"
                                                name="staff_employee_id"
                                                id="staff_employee_id">
                                        <option value="">Select Employee</option>
                                        @foreach ($staffEmployees as $employee)
                                        <option value="{{ $employee->id }}" {{ old('staff_employee_id')==$employee->id ?
                                            'selected' : '' }}>
                                            {{ $employee->full_name }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label class="form-label">Department</label>
                                        <select class="ticket-select2 form-control"
                                            name="staff_department_id"
                                            id="staff_department_id">
                                        <option value="">Select Department</option>
                                        @foreach ($staffDepartments as $dept)
                                        <option value="{{ $dept->id }}" {{ old('staff_department_id')==$dept->id ?
                                            'selected' : '' }}>
                                            {{ $dept->name }}
                                        </option>
                                        @endforeach

                                    </select>
                                </div>

                                <div class="form-group">
                                    <label class="form-label searchable-select">Assign To (Employee)</label>
                                     
                                    <select class="ticket-select2 form-control"
                                        name="staff_assigned_to"
                                        id="staff_assigned_to">
                                        <option value="">Select Employee</option>
                                        @foreach ($staffEmployees as $employee)
                                        <option value="{{ $employee->id }}" {{ old('staff_assigned_to')==$employee->id ?
                                            'selected' : '' }}>
                                            {{ $employee->full_name }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        {{-- Electronic Dynamic Fields --}}
                        <div id="electronic_fields" class="dynamic-fields mt-3"
                            style="{{ old('platform') == 'electronic' ? '' : 'display:none;' }}">
                            <p class="form-section-title mb-3" style="font-size:12px;">Electronic Shop Details</p>
                            <div class="electronic-detail-form">
                                <div class="form-group">
                                    <label class="form-label">Shop / Tenant</label>
                                 
                                    <select class="form-control  ticket-select2"  name="ecom_tenant_id" id="ecom_tenant_id">
                                        <option value="">Select Shop</option>
                                        @foreach ($ecomTenants as $tenant)
                                        <option value="{{ $tenant->id }}" {{ old('ecom_tenant_id')==$tenant->id ?
                                            'selected' : '' }}>
                                            {{ $tenant->name ?? 'Shop #' . $tenant->id }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label class="form-label">Department</label>
                                   
                                    <select class="form-control  ticket-select2" name="ecom_department_id" id="ecom_department_id">
                                        <option value="">Select Department</option>
                                        @foreach ($ecomDepartments as $dept)
                                        <option value="{{ $dept->id }}" {{ old('ecom_department_id')==$dept->id ?
                                            'selected' : '' }}>
                                            {{ $dept->title }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label class="form-label">Assign To</label>
                                   
                                    <select class="form-control  ticket-select2  " name="ecom_assigned_to" id="ecom_assigned_to">
                                        <option value="">Select Staff</option>
                                    
                                        @foreach ($ecomEmployees as $employee)
                                        <option value="{{ $employee->id }}" {{ old('ecom_assigned_to')==$employee->id ?
                                            'selected' : '' }}>
                                            {{ $employee->full_name }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- STEP 2: Ticket Info --}}
                    <div class="form-section">
                        <div class="form-section-title">Step 2 &mdash; Ticket Information</div>
                        <div class="staff-detail-form">
                            <div class="form-group">
                                <label class="form-label" for="subject">Subject <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="subject" id="subject"
                                    value="{{ old('subject') }}" required placeholder="Brief summary of the issue">
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="type">Ticket Type <span
                                        class="text-danger">*</span></label>
                                <select class="form-control" name="type" id="type" required>
                                    <option value="">Select Type</option>
                                    @foreach (['Bug Report', 'Feature Request', 'Incident', 'Maintenance', 'Question',
                                    'Service Request'] as $t)
                                    <option value="{{ $t }}" {{ old('type')==$t ? 'selected' : '' }}>{{ $t }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="bussiness_impact">Priority / Impact</label>
                                <select class="form-control" name="bussiness_impact" id="bussiness_impact">
                                    <option value="">Select Priority</option>
                                    <option value="low" {{ old('bussiness_impact')=='low' ? 'selected' : '' }}>🟢
                                        Low</option>
                                    <option value="medium" {{ old('bussiness_impact')=='medium' ? 'selected' : '' }}>🟡
                                        Medium</option>
                                    <option value="high" {{ old('bussiness_impact')=='high' ? 'selected' : '' }}>
                                        🟠 High</option>
                                    <option value="critical" {{ old('bussiness_impact')=='critical' ? 'selected' : ''
                                        }}>🔴 Critical
                                    </option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="status">Status <span class="text-danger">*</span></label>
                                <select class="form-control" name="status" id="status" required>
                                    <option value="open" {{ old('status', 'open' )=='open' ? 'selected' : '' }}>
                                        Open
                                    </option>
                                    <option value="in_progress" {{ old('status')=='in_progress' ? 'selected' : '' }}>In
                                        Progress</option>
                                    <option value="resolved" {{ old('status')=='resolved' ? 'selected' : '' }}>
                                        Resolved</option>
                                    <option value="closed" {{ old('status')=='closed' ? 'selected' : '' }}>Closed
                                    </option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="expected_resolution_time">Expected Resolution</label>
                                <input type="text" class="form-control" name="expected_resolution_time"
                                    id="expected_resolution_time" value="{{ old('expected_resolution_time') }}"
                                    placeholder="e.g. 24 Hours, 2 Days">
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="request_details">Description</label>
                                <textarea class="form-control" name="request_details" id="request_details" rows="5"
                                    placeholder="Describe the issue in detail...">{{ old('request_details') }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="create-ticket-right-box">
                    {{-- STEP 3: Attachments --}}
                    <div class="form-section">
                        <div class="form-section-title">Step 3 &mdash; Attachments</div>
                        <div class="file-upload-area" onclick="document.getElementById('file').click()">
                            <i class="fa fa-cloud-upload"></i>
                            <p class="mb-1 fw-semibold" style="color:#364a63;">Click to upload files</p>
                            <small class="text-muted">Images, PDF, Word documents supported</small>
                            <div id="file-list" class="mt-2 text-muted" style="font-size:13px;"></div>
                        </div>
                        <input type="file" name="file[]" id="file" multiple hidden>
                    </div>
                    {{-- Summary Card --}}
                    <div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
                        <div class="card-body">
                            <h6 style="color:var(--black); margin-bottom:6px; font-weight:600;font-size: 13px;">
                                <em class="icon ni ni-info-fill me-2 text-primary"></em>Quick Guide
                            </h6>
                            <ul class="list-unstyled mb-0"
                                style="font-size:13px; color:#8094ae; display: flex; flex-direction: column;gap: 6px;">
                                <li class="mb-2" style="list-style: none;"><em
                                        class="icon ni ni-check-circle text-success me-2"></em>Select a
                                    platform first</li>
                                <li class="mb-2" style="list-style: none;"><em
                                        class="icon ni ni-check-circle text-success me-2"></em>Fill in
                                    ticket type & priority</li>
                                <li class="mb-2" style="list-style: none;"><em
                                        class="icon ni ni-check-circle text-success me-2"></em>Write a
                                    clear description</li>
                                <li class="mb-0" style="list-style: none;"><em
                                        class="icon ni ni-check-circle text-success me-2"></em>Attach
                                    relevant files (optional)</li>
                            </ul>
                        </div>
                    </div>

                    {{-- Status Preview --}}
                    <div class="card border-0 shadow-sm mb-4" style="border-radius:12px;">
                        <div class="card-body">
                            <h6 style="color:var(--black); margin-bottom:6px; font-weight:600;font-size: 13px;">
                                <em class="icon ni ni-layers me-2 text-primary"></em>Ticket Summary
                            </h6>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted" style="font-size:13px;">Platform</span>
                                <span id="preview_platform" class="badge bg-light text-dark" style="font-size:12px;">Not
                                    selected</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted" style="font-size:13px;">Status</span>
                                <span class="badge bg-warning text-dark" style="font-size:12px;">Open</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="text-muted" style="font-size:13px;">Priority</span>
                                <span id="preview_priority" class="badge bg-light text-dark" style="font-size:12px;">Not
                                    set</span>
                            </div>
                        </div>
                    </div>

                    {{-- Submit --}}
                    <div class="card border-0 shadow-sm" style="border-radius:12px;">
                        <div class="create-btn">
                            <button type="submit" class="btn btn-primary w-100 mb-2">
                                <em class="icon ni ni-send me-1"></em> Create Ticket
                            </button>
                            <a href="{{ route('superadmin.tickets.index') }}" class="btn btn-outline w-100">
                                Cancel
                            </a>
                        </div>
                    </div>

                </div>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
    $(document).ready(function () {

        console.log('jQuery Loaded:', typeof $);
        console.log('Select2 Loaded:', typeof $.fn.select2);

        $('.ticket-select2').select2({
            placeholder: "Search & Select",
            allowClear: true,
            width: '100%'
        });

    });
    </script>

    <script>
        function selectPlatform(platform) {
            document.getElementById('platform').value = platform;
            console.log(platform);

            document.querySelectorAll('.platform-card').forEach(card => {
                card.classList.remove('active');
            });

            if (platform === 'staff') {
                document.getElementById('staff_card').classList.add('active');
                document.getElementById('staff_fields').style.display = 'block';
                document.getElementById('electronic_fields').style.display = 'none';
            } else {
                document.getElementById('ecom_card').classList.add('active');
                document.getElementById('electronic_fields').style.display = 'block';
                document.getElementById('staff_fields').style.display = 'none';
            }
        }

        // Restore active state on page load (after validation error)
        document.addEventListener('DOMContentLoaded', function() {

            let oldPlatform = "{{ old('platform') }}";
            if (oldPlatform) {
                selectPlatform(oldPlatform);
            }

            // File preview
            const fileInput = document.getElementById('file');
            const fileList = document.getElementById('file-list');

            if (fileInput) {
                fileInput.addEventListener('change', function() {
                    let html = '';

                    Array.from(this.files).forEach(file => {
                        html += `
                            <span class="badge bg-light text-dark me-1 mb-1">
                                <i class="fa fa-file me-1"></i>${file.name}
                            </span>
                        `;
                    });

                    fileList.innerHTML = html;
                });
            }

            // Priority preview
            const impact = document.getElementById('bussiness_impact');

            if (impact) {
                impact.addEventListener('change', function() {
                    const labels = {
                        low: '🟢 Low',
                        medium: '🟡 Medium',
                        high: '🟠 High',
                        critical: '🔴 Critical'
                    };

                    document.getElementById('preview_priority').textContent =
                        labels[this.value] || 'Not set';
                });
            }

        });

    
  
    </script>
@endpush
