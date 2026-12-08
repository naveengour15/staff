@extends('layouts.admin')

@section('title', 'WhatsApp Templates')
@section('page-title', 'WhatsApp Templates')
@section('page-sub', 'Monitor regulatory WhatsApp Templates requirements')

@section('content')

    <style>
        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.6);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            padding: 15px;
        }

        .modal-overlay.active {
            display: flex;
        }

        .custom-modal {
            background: #fff;
            width: 700px;
            max-width: 100%;
            border-radius: 12px;
            overflow: hidden;
            animation: modalFade .25s ease;
        }

        @keyframes modalFade {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .modal-header {
            padding: 16px 20px;
            border-bottom: 1px solid #ddd;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-title {
            margin: 0;
            font-size: 18px;
            font-weight: 600;
        }

        .modal-close {
            cursor: pointer;
            font-size: 22px;
            font-weight: bold;
        }

        .modal-body {
            padding: 20px;
        }

        .modal-footer {
            padding: 16px 20px;
            border-top: 1px solid #ddd;
            display: flex;
            justify-content: end;
            gap: 10px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
        }

        .form-control {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }


        .btn-secondary {
            background: #6c757d;
            color: #fff;
        }

         .switch {
            position: relative;
            display: inline-block;
            width: 52px;
            height: 28px;
        }

        .switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .slider {
            position: absolute;
            cursor: pointer;
            inset: 0;
            background-color: #dc3545;
            transition: .4s;
            border-radius: 34px;
        }

        .slider:before {
            content: "";
            position: absolute;
            height: 22px;
            width: 22px;
            left: 3px;
            bottom: 3px;
            background-color: white;
            transition: .4s;
            border-radius: 50%;
        }

        input:checked+.slider {
            background-color: #28a745;
        }

        input:checked+.slider:before {
            transform: translateX(24px);
        }

        .compliance-filter-wrapper{
            display: flex;
            gap: 10px;
            align-items: end;
        }

        .compliance-filter-form-box{
            width: 100%;
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
        }

        /* Mobile */
        @media (max-width:991px){
            .compliance-table,
            .compliance-table thead,
            .compliance-table tbody,
            .compliance-table tr,
            .compliance-table td,
            .compliance-table th{
                display:block;
                width:100%;
            }

            .compliance-table thead{
                display:none;
            }

            .compliance-table tbody tr{
                background:#fff;
                border:1px solid #e5e7eb;
                border-radius:12px;
                padding:14px;
                margin-bottom:15px;
                box-shadow:0 2px 8px rgba(0,0,0,.05);
            }

            .compliance-table tbody td{
                display:flex;
                justify-content:space-between;
                align-items:flex-start;
                gap:12px;
                padding:8px 0;
                border:none;
                text-align:right;
                word-break:break-word;
            }

            .compliance-table tbody td::before{
                content:attr(data-label);
                font-weight:600;
                color:#555;
                min-width:120px;
                text-align:left;
            }

            /* First row (#) */
            .compliance-table tbody td:first-child{
                font-size:16px;
                font-weight:700;
                border-bottom:1px solid #eee;
                padding-bottom:10px;
                margin-bottom:8px;
            }

            .compliance-table tbody td:first-child::before{
                content:"Record";
            }

            /* Action button */
            .compliance-table .btn{
                width:auto;
                justify-content:center;
            }

            /* Toggle alignment */
            .compliance-table .switch{
                margin-left:auto;
            }

            .compliance-filter-wrapper {
               flex-direction: column;
            }
        }

           @media(max-width:575px){
            .compliance-filter-form-box {
                    grid-template-columns: repeat(1, 1fr);
                }

            .form-grid {
                grid-template-columns: 1fr;
            }
            .field.span2 {
                    grid-column: span 1;
                }
            }

    </style>

    <div class="page-hdr">
        <div class="page-hdr-left">
            <h1>WhatsApp Templates</h1>
            <p>Track whatsapp template documentation</p>
        </div>
        <div style="display:flex;gap:10px; flex-wrap:wrap;">
            <a href="{{ route('admin.whatsapp-template-settings.export') }}" class="btn btn-primary" style="background:var(--primary-color, #0d6efd);color:#fff;padding:8px 15px;border-radius:5px;text-decoration:none;">Export</a>
            <a href="javascript:void(0);" onclick="openModal('importTemplateModal')" class="btn btn-secondary" style="background:#6c757d;color:#fff;padding:8px 15px;border-radius:5px;text-decoration:none;">Import</a>
            <a href="javascript:void(0);" onclick="addTemplate()" class="btn btn-yellow">+
                Create Template</a>
        </div>
    </div>

    {{-- Filter Card --}}
    <div class="card" style="margin-bottom:20px;">

        <div class="card-body">
            <form method="GET" action="{{ route('admin.whatsapp-template-settings.index') }}" id="filterForm">
                <div class="compliance-filter-wrapper">
                    <div class="compliance-filter-form-box">
                    <div class="field">
                        <label class="lbl">Select Template</label>
                        <select name="template_id" id="template_id">
                            <option value="">All Templates</option>
                            @foreach ($templates as $temp)
                                <option value="{{ $temp->id }}"
                                    {{ request('template_id') == $temp->id ? 'selected' : '' }}>
                                    {{ $temp->template_name }}
                                </option>
                            @endforeach
                        </select>
                        
                    </div>

                    <div class="field">
                        <label class="lbl">Template Status</label>
                        <select name="status" id="filter_status">
                            <option value="">All Status</option>
                            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive
                            </option>
                        </select>
                    </div>
                 </div>

                    <div class="compliance-filter-btn" style="display:flex;gap:10px; margin-top: 20px;">
                        <button type="submit" class="btn btn-primary" style="white-space: nowrap">Apply Filters</button>
                        <a href="{{ route('admin.whatsapp-template-settings.index') }}" style="white-space: nowrap" class="btn btn-outline">Clear Filters</a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-hdr">
            <span class="card-hdr-title">Templates Records ()</span>
        </div>
        <div class="card-body">
            <div class="tbl-wrap">
                <table class="compliance-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Template Code </th>
                            <th>Message Format</th>
                            <th>Phone No</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($templates as $template)
                            <tr>
                                <td data-label="#">{{ $loop->iteration }}</td>
                                <td data-label="Template Code">{{ $template->template_code }}
                                    <br>
                                    {{ $template->language_code }}
                                </td>
                                <td data-label="Message Format">
                                    <div>
                                       <b>{{ $template->template_name }}</b>
                                        <br>
                                        {{ $template->description }}
                                    </div>
                                </td>
                                <td data-label="Phone No">
                                    {{ $template->phone_no }}
                                </td>
                                <td data-label="Status">

                                    <label class="switch">

                                    <input type="checkbox" onchange="changeStatus({{ $template->id }}, this.checked)"
                                        {{ $template->status == 'active' ? 'checked' : '' }}>

                                    <span class="slider round"></span>

                                </label>

                                </td>
                                <td data-label="Actions">
                                    <button class="btn btn-warning" onclick="openEditModal({{ $template }})">
                                        <i class="fas fa-edit"></i>edit</button>
                                    {{-- <button class="btn btn-outline btn-xs" onclick="deleteTemplate({{ $template->id }})">
                                        <i class="fas fa-trash"></i>delete</button> --}}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div style="margin-top:18px;">
                {{-- {{ $templates->links() }} --}}
            </div>
        </div>
    </div>


    {{-- Import Template Modal --}}
    <div class="modal-overlay" id="importTemplateModal">
        <div class="modal">
            <form action="{{ route('admin.whatsapp-template-settings.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-hdr">
                    <h3>Import WhatsApp Templates</h3>
                    <span class="modal-close" onclick="closeModal('importTemplateModal')">&times;</span>
                </div>
                <div class="modal-body">
                    <div class="form-group mb-3">
                        <label for="target_tenant_id">Target Tenant ID</label>
                        <input type="number" name="target_tenant_id" id="target_tenant_id" class="form-control" required placeholder="Enter Target Tenant ID">
                    </div>
                    <div class="form-group mb-3">
                        <label for="excel_file">Excel/CSV File</label>
                        <input type="file" name="excel_file" id="excel_file" class="form-control" required accept=".csv, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel">
                    </div>
                </div>
                <div class="modal-footer" style="display:flex; justify-content:flex-end; gap:10px; margin-top:20px;">
                    <button type="button" class="btn btn-outline" onclick="closeModal('importTemplateModal')">Cancel</button>
                    <button type="submit" class="btn btn-primary" style="background:var(--primary-color, #0d6efd);color:#fff;">Import Templates</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Add Template Modal --}}
    <div class="modal-overlay" id="addTemplateModal">
        <div class="modal">

            <form method="POST" id="templateAddForm">
                @csrf

                <div class="modal-hdr">
                    <h3>Add Template</h3>
                    <span class="modal-close" onclick="closeModal('addTemplateModal')">&times;</span>
                </div>

                <div class="modal-body">

                    <div class="form-grid">
                        <div class="field">
                            <label class="lbl">Template Name</label>

                            <input type="text" name="template_name" id="template_name">
                        </div>

                        <div class="field">
                            <label class="lbl">Language Code</label>

                            <select name="language_code" id="language_code">
                                <option value="en">en (English)</option>
                                <option value="en_US">en_US (English US)</option>
                            </select>
                        </div>

                        <div class="field span2">
                            <label class="lbl">Phone No</label>

                            <input type="tel" placeholder="Enter 10 digit mobile number" required
                                pattern="[6-9]{1}[0-9]{9}" inputmode="numeric" maxlength="10" name="phone_no"
                                id="phone_no">
                        </div>
                        <div class="field span2">
                            <label class="lbl">Discription</label>
                            <textarea name="description" id="description" rows="4"></textarea>
                        </div>
                    </div>

                    <hr style="margin:20px 0;">

                    <div class="field">
                        <label class="lbl">Parameters</label>
                    </div>

                    <div id="parameter_fields">

                        <div class="parameter-row" style="display:flex;gap:10px;margin-bottom:10px;align-items:center;">

                            <input type="text" name="parameter_name[]" placeholder="Parameter Name" class="form-control"
                                style="width:50%;">

                            <input type="text" name="parameter_value[]" placeholder="Parameter Value"
                                class="form-control" style="width:50%;">

                            <button type="button" class="btn btn-danger remove-parameter">
                                Remove
                            </button>

                        </div>

                    </div>

                    <button class="btn btn-primary" id="add_more_parameter" type="button">
                        Add More Parameters
                    </button>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline" onclick="closeModal('addTemplateModal')">
                        Cancel
                    </button>

                    <button type="button" onclick="submitTemplate()" class="btn btn-primary">
                        Save Template
                    </button>
                </div>

            </form>

        </div>
    </div>



    {{-- Edit Template Modal --}}

    {{-- Add Template Modal --}}
    <div class="modal-overlay" id="editTemplateModal">
        <div class="modal">

            <form method="POST" id="templateUpdateForm">
                @csrf

                <div class="modal-hdr">
                    <h3>Edit Template</h3>
                    <span class="modal-close" onclick="closeModal('editTemplateModal')">&times;</span>
                </div>

                <div class="modal-body">
                    <div class="form-grid">
                        <div class="field">
                            <label class="lbl">Template Name</label>
                            <input type="hidden" name="template_id" id="edit_template_id">
                            <input type="text" name="template_name" id="template_name">
                        </div>

                        <div class="field">
                            <label class="lbl">Language Code</label>

                            <select name="language_code" id="edit_language_code">
                                <option value="en">en (English)</option>
                                <option value="en_US">en_US (English US)</option>
                            </select>
                        </div>

                        <div class="field">
                            <label class="lbl">Phone No</label>

                            <input type="tel" placeholder="Enter 10 digit mobile number" required
                                pattern="[6-9]{1}[0-9]{9}" inputmode="numeric" maxlength="10" name="phone_no"
                                id="phone_no">
                        </div>

                        <div class="field">
                            <label class="lbl">Discription</label>

                            <textarea name="description" id="edit_description" rows="4"></textarea>
                        </div>
                    </div>

                    <hr style="margin:20px 0;">

                    <div class="field" style="margin-bottom: 6px;">
                        <label class="lbl">Parameters</label>
                    </div>

                    <div id="edit_parameter_fields">

                        <div class="parameter-row" style="display:flex;gap:10px;margin-bottom:10px;align-items:center;">

                            <input type="text" name="parameter_name[]" placeholder="Parameter Name"
                                class="form-control" style="width:50%;">

                            <input type="text" name="parameter_value[]" placeholder="Parameter Value"
                                class="form-control" style="width:50%;">

                            <button type="button" class="btn btn-danger remove-parameter">
                                Remove
                            </button>

                        </div>

                    </div>

                    <button class="btn btn-primary" id="edit_add_more_parameter" type="button">
                        Add More Parameters
                    </button>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline" onclick="closeModal('editTemplateModal')">
                        Cancel
                    </button>

                    <button type="button" onclick="submitEditTemplate()" class="btn btn-primary">
                        Update Template
                    </button>
                </div>

            </form>

        </div>
    </div>



    @push('scripts')
        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            document.addEventListener('click', function(e) {

                if (e.target.classList.contains('remove-parameter')) {
                    e.target.closest('.parameter-row').remove();
                }

            });

            //Add Template Function
            function addTemplate() {
                parameterCounter = 1;

                // Show modal
                openModal('addTemplateModal');
            }

            
            function openModal(id) { 

                document
                    .getElementById(id)
                    .classList
                    .add('active');
            }

            // CLOSE MODAL
            function closeModal(id) {

                document
                    .getElementById(id)
                    .classList
                    .remove('active');
            }

            // CLOSE ON OUTSIDE CLICK
            document.addEventListener('click', function(e) {

                if (e.target.classList.contains('modal-overlay')) {

                    e.target.classList.remove('active');
                }

            });

            // ESC KEY CLOSE
            document.addEventListener('keydown', function(e) {

                if (e.key === "Escape") {

                    document
                        .querySelectorAll('.modal-overlay.active')
                        .forEach(modal => {

                            modal.classList.remove('active');

                        });
                }

            });


            document.getElementById('phone_no').addEventListener('input', function() {
                this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);
            });


            $(document).ready(function() {

                // CSRF Token Setup
                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                // ADD MORE PARAMETERS
                $('#add_more_parameter').click(function() {

                    let html = `
                        <div class="parameter-row" style="display:flex;gap:10px;margin-bottom:10px;align-items:center;">

                            <input type="text" name="parameter_name[]" 
                                placeholder="Parameter Name" 
                                class="form-control" 
                                style="width:50%;">

                            <input type="text" name="parameter_value[]" 
                                placeholder="Parameter Value"
                                class="form-control" 
                                style="width:50%;">

                            <button type="button" class="btn btn-danger remove-parameter">
                                Remove
                            </button>

                        </div>
                    `;

                    $('#parameter_fields').append(html);
                });

                // REMOVE PARAMETER
                $(document).on('click', '.remove-parameter', function() {
                    $(this).closest('.parameter-row').remove();
                });


                $('#edit_add_more_parameter').click(function() {

                    let html = `
                        <div class="parameter-row" style="display:flex;gap:10px;margin-bottom:10px;align-items:center;">

                            <input type="text" name="parameter_name[]" 
                                placeholder="Parameter Name" 
                                class="form-control" 
                                style="width:50%;">

                            <input type="text" name="parameter_value[]" 
                                placeholder="Parameter Value"
                                class="form-control" 
                                style="width:50%;">

                            <button type="button" class="btn btn-danger edit-remove-parameter">
                                Remove
                            </button>

                        </div>
                    `;

                    $('#edit_parameter_fields').append(html);
                });

                // REMOVE PARAMETER
                $(document).on('click', '.edit-remove-parameter', function() {
                    $(this).closest('.parameter-row').remove();
                });


                // FORM SUBMIT AJAX


            });





            async function submitTemplate() {

                const form = document.getElementById('templateAddForm');

                const formData = new FormData(form);

                const submitBtn = document.querySelector(
                    'button[onclick="submitTemplate()"]'
                );

                submitBtn.disabled = true;
                submitBtn.innerText = 'Saving...';

                try {

                    const response = await fetch(
                        "{{ route('admin.whatsapp-template-settings.store') }}", {
                            method: "POST",
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector(
                                    'meta[name="csrf-token"]'
                                ).getAttribute('content')
                            },
                            body: formData
                        }
                    );

                    const result = await response.json();

                    submitBtn.disabled = false;
                    submitBtn.innerText = 'Save Template';

                    // VALIDATION ERROR
                    if (!response.ok) {

                        if (response.status === 422) {

                            let errorMsg = '';

                            Object.keys(result.errors).forEach(key => {
                                errorMsg += result.errors[key][0] + '\n';
                            });

                            Swal.fire({
                                icon: 'error',
                                title: 'Validation Error',
                                text: errorMsg
                            });

                            return;
                        }

                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Something went wrong'
                        });

                        return;
                    }

                    // SUCCESS
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: result.message || 'Template Saved Successfully',
                        confirmButtonColor: '#3085d6'
                    });

                    // RESET FORM
                    setTimeout(() => {
                        form.reset();
                    }, 3000);

                    // RESET PARAMETERS
                    document.getElementById('parameter_fields').innerHTML = `
                        <div class="parameter-row"
                            style="display:flex;gap:10px;margin-bottom:10px;align-items:center;">

                            <input type="text"
                                name="parameter_name[]"
                                placeholder="Parameter Name"
                                class="form-control"
                                style="width:50%;">

                            <input type="text"
                                name="parameter_value[]"
                                placeholder="Parameter Value"
                                class="form-control"
                                style="width:50%;">

                            <button type="button"
                                class="btn btn-danger remove-parameter">
                                Remove
                            </button>

                        </div>
                    `;

                    // CLOSE MODAL
                    closeModal('addTemplateModal');

                    // OPTIONAL RELOAD
                    location.reload();

                } catch (error) {

                    submitBtn.disabled = false;
                    submitBtn.innerText = 'Save Template';

                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: error.message || 'Something went wrong'
                    });

                    console.error(error);
                }
            }

            //Edit Template Function
            function openEditModal(template) {
                // Populate template_name input
                $('#editTemplateModal input[name="template_name"]').val(template.template_name);
                $('#editTemplateModal input[name="template_id"]').val(template.id);

                // Clear other fields
                $('#edit_language_code').val(template.language_code).change();
                $('#editTemplateModal input[name="phone_no"]').val(template.phone_no);
                $('#editTemplateModal #edit_parameter_fields').empty();
                $('#edit_description').val(template.description);

                //Add data fields
                if (template.data) {
                    let data = typeof template.data === 'string' ? JSON.parse(template.data) : template.data;
                    if (Array.isArray(data)) {
                        data.forEach(function(item) {
                            $('#editTemplateModal #edit_parameter_fields').append(`
                                <div class="parameter-row"
                                    style="display:flex;gap:10px;margin-bottom:10px;align-items:center;">

                                    <input type="text"
                                        name="parameter_name[]"
                                        placeholder="Parameter Name"
                                        class="form-control"
                                        style="width:50%;"
                                        value="${item.name}">
                        
                                    <input type="text"
                                        name="parameter_value[]"
                                        placeholder="Parameter Value"
                                        class="form-control"
                                        style="width:50%;"
                                        value="${item.value}">

                                    <button type="button"
                                        class="btn btn-danger remove-parameter">
                                        Remove
                                    </button>

                                </div>
                            `);
                        });
                    }
                }
                parameterCounter = 1;

                // Show modal
                openModal('editTemplateModal');
            }

            async function submitEditTemplate() {

                const form = document.getElementById('templateUpdateForm');

                const formData = new FormData(form);

                const templateId = document.getElementById('edit_template_id').value;

                formData.append('_method', 'PUT');

                const submitBtn = document.querySelector(
                    'button[onclick="submitEditTemplate()"]'
                );

                submitBtn.disabled = true;
                submitBtn.innerText = 'Updating...';

                try {

                    const url = `{{ route('admin.whatsapp-template-settings.update', ':id') }}`
                        .replace(':id', templateId);

                    const response = await fetch(url, {

                        method: "POST",

                        headers: {
                            'X-CSRF-TOKEN': document.querySelector(
                                'meta[name="csrf-token"]'
                            ).getAttribute('content'),

                            'Accept': 'application/json'
                        },

                        body: formData
                    });

                    const result = await response.json();

                    submitBtn.disabled = false;
                    submitBtn.innerText = 'Update Template';


                    if (response.ok) {

                        Swal.fire({
                            icon: 'success',
                            title: 'Success',
                            text: result.message || 'Template Updated Successfully'
                        });

                        closeModal('editTemplateModal');

                        setTimeout(() => {
                            location.reload();
                        }, 1500);

                    } else {

                        // Validation Errors
                        if (response.status === 422) {

                            let errorMsg = '';

                            Object.keys(result.errors).forEach(key => {
                                errorMsg += result.errors[key][0] + '\n';
                            });

                            Swal.fire({
                                icon: 'error',
                                title: 'Validation Error',
                                text: errorMsg
                            });

                        } else {

                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: result.message || 'Something went wrong'
                            });
                        }
                    }


                    closeModal('editTemplateModal');

                    setTimeout(() => {
                        location.reload();
                    }, 3000);

                } catch (error) {

                    submitBtn.disabled = false;
                    submitBtn.innerText = 'Update Template';

                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: error.message
                    });

                    console.error(error);
                }
            }

            async function changeStatus(id, checked) {

                const status = checked ? 'active' : 'inactive';

                try {
                    const url = `{{ route('admin.whatsapp-template-settings.status', ':id') }}`
                        .replace(':id', id);

                    const response = await fetch(url, {
                        method: "POST",

                        headers: {
                            'Content-Type': 'application/json',

                            'X-CSRF-TOKEN': document
                                .querySelector('meta[name="csrf-token"]')
                                .getAttribute('content')
                        },

                        body: JSON.stringify({
                            status: status
                        })
                    });

                    const result = await response.json();

                    if (!response.ok) {

                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: result.message || 'Status update failed'
                        });

                        return;
                    }

                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: result.message || 'Status updated successfully',
                        timer: 1200,
                        showConfirmButton: false
                    });

                } catch (error) {

                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: error.message
                    });

                    console.error(error);
                }
            }

            async function deleteTemplate(id) {

                const confirmDelete = await Swal.fire({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, delete it!'
                });

                if (!confirmDelete.isConfirmed) {
                    return;
                }

                try {

                    const url = `{{ route('admin.whatsapp-template-settings.destroy', ':id') }}`
                        .replace(':id', id);

                    const response = await fetch(url, {
                        method: 'DELETE',

                        headers: {
                            'X-CSRF-TOKEN': document
                                .querySelector('meta[name="csrf-token"]')
                                .getAttribute('content'),

                            'Accept': 'application/json'
                        }
                    });

                    const result = await response.json();

                    if (!response.ok) {

                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: result.message || 'Delete failed'
                        });

                        return;
                    }

                    Swal.fire({
                        icon: 'success',
                        title: 'Deleted!',
                        text: result.message || 'Template deleted successfully',
                        timer: 1500,
                        showConfirmButton: false
                    });

                    setTimeout(() => {
                        location.reload();
                    }, 1500);

                } catch (error) {

                    console.error(error);

                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Something went wrong'
                    });
                }
            }
        </script>
    @endpush
@endsection
