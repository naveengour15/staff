@extends('layouts.admin')

@section('title', 'Assets')
@section('page-title', 'Assets')
@section('page-sub', 'Manage company assets')

@section('content')

<style>
    

    .assets-filter-form{
        width: 100%;
        grid-template-columns: repeat(3, 1fr)
    }

    .assts-filter-form-box{
        display: flex;
        gap: 10px;
        align-items: end;
    }

    @media(max-width:991px){
        .card{
            background: transparent;
            box-shadow: none;
        }
        .assts-filter-form-box {
            flex-wrap: wrap;
            justify-content: end;
        }
    }

    @media(max-width:767px){
         .edit-assign-box{
         padding: 14px;
        }
        .assets-detail-form{
            padding: 14px;
        }
        .assets-history-box{
        padding: 14px;
        }
        .submit-assets-box{
            padding: 14px;
        }
        .assign-assets-box{
            padding: 14px;
        }

        .add-assets-table,
        .add-assets-table thead,
        .add-assets-table tbody,
        .add-assets-table tr,
        .add-assets-table td{
            display:block;
            width:100%;
        }

    /* Header hide */
    .add-assets-table thead{
        display:none;
    }

    /* Card */
    .add-assets-table tbody tr{
        background:#fff;
        border:1px solid #e5e7eb;
        border-radius:12px;
        /* padding:14px; */
        margin-bottom:15px;
        box-shadow:0 2px 8px rgba(0,0,0,.05);
    }

    /* Rows */
    .add-assets-table tbody td{
        display:flex;
        justify-content:space-between;
        align-items:center;
        gap:10px;
        padding:10px 0;
        border:none !important;
        border-bottom:1px solid #f1f1f1;
        text-align:right !important;
    }

    .add-assets-table tbody td:last-child{
        border-bottom:none;
        padding-bottom:0;
    }

    /* Labels */
    .add-assets-table tbody td:nth-child(1)::before{
        content:"Name";
        font-weight:600;
        color:#111827;
    }

    .add-assets-table tbody td:nth-child(2)::before{
        content:"Qty";
        font-weight:600;
        color:#111827;
    }

    .add-assets-table tbody td:nth-child(3)::before{
        content:"Action";
        font-weight:600;
        color:#111827;
    }

    /* Action buttons */
    .add-assets-table tbody td:nth-child(3){
        /* flex-direction:column; */
        align-items:flex-end;
        gap:8px;
    }

    .add-assets-table tbody td:nth-child(3) button{
       justify-content: end;
    }
    }

    @media(max-width:575px){
        .asstes-filter-btn {
            width: 100%;
        }
        .asstes-filter-btn .btn{
            width: 50%;
            justify-content: center;
        }
    }
</style>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <style>
        .asset-table-wrap{
            width:100%;
            overflow-x:auto;
        }
        .form-grid {
            display: grid;
            gap: 14px;
            /* grid-auto-flow: column !important; */
        }

        /* Select all row */
        .select-all-label{
            display:inline-flex;
            align-items:center;
            gap:8px;
            font-weight:600;
            margin:0;
        }

        td label{
          justify-content:flex-start !important;
        }
        .asset-badge {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .asset-pending {
            background: #fff3cd;
            color: #856404;
        }

        .asset-assign {
            background: #d1ecf1;
            color: #0c5460;
        }

        .asset-accept {
            background: #d4edda;
            color: #155724;
        }

        .asset-reject {
            background: #f8d7da;
            color: #721c24;
        }

        .view-grid {
            display: grid;
            grid-template-columns: repeat(1, 1fr);
            gap: 15px;
        }

        .view-item {
            background: #f8f9fa;
            padding: 12px;
            border-radius: 10px;
            border: 1.5px solid var(--border);
        }

        .view-item label {
            font-size: 13px;
            font-weight: 700;
            display: block;
            margin-bottom: 5px;
            color: #555;
        }

        .view-item p {
            margin: 0;
            font-size: 14px;
        }

        .action-btn {
            display: flex;
            gap: 10px;
        }

        .asset-table-wrap td[data-label="Action"]::before {
            width: 70px;
            margin-bottom: 8px;
        }

        .asset-table-wrap td[data-label="Action"] button,
        .asset-table-wrap td[data-label="Action"] .btn,
        .asset-table-wrap td[data-label="Action"] form {
            width: auto !important;
        }

        .asset-table-wrap td[data-label="Action"] {
            gap: 8px;
        }

        .save-assets-btn{
           display: flex;
           justify-content: flex-end;
           align-items: flex-end;
           margin-top: 12px;
        }

        .collect-assets-table{
          width:100%;
        }

        .collect-assets-table th,
        .collect-assets-table td{
            vertical-align:middle;
        }

        @media (min-width:992px) {

            .asset-table-wrap {
                overflow-x: auto;
            }

            .asset-table-wrap table {
                min-width: 1100px;
                width: 100%;
                border-collapse: collapse;
            }
        }

        @media (max-width:991px) {

            
            .card-body {
                padding: 0px;
            }

            .asset-table thead{
                display:none;
            }

            .asset-table,
            .asset-table tbody,
            .asset-table tr,
            .asset-table td{
                display:block;
                width:100%;
            }

            .asset-table tr{
                margin-bottom:15px;
                border:1px solid #ddd;
                border-radius:10px;
                overflow:hidden;
                background:#fff;
            }

            .asset-table td{
                position:relative;
                padding:12px 12px 12px 45%;
                min-height:50px;
                border:none !important;
                border-bottom:1px solid #eee !important;
                text-align:left !important;
                display:flex;
                align-items:center;
            }

            .asset-table td:last-child{
                border-bottom:none !important;
            }

            .asset-table td::before{
                content:attr(data-label);
                position:absolute;
                left:12px;
                top:50%;
                transform:translateY(-50%);
                font-weight:600;
                width:40%;
                white-space:nowrap;
            }

            /* Select all row normal */
            .select-all-row td{
                padding:12px !important;
                display:block !important;
            }

            .select-all-row td::before{
                display:none;
            }

            .asset-table-wrap {
                overflow: visible !important;
            }

            .asset-table-wrap table,
            .asset-table-wrap thead,
            .asset-table-wrap tbody,
            .asset-table-wrap th,
            .asset-table-wrap td,
            .asset-table-wrap tr {
                display: block;
                width: 100%;
            }

            .asset-table-wrap thead {
                display: none;
            }

            .asset-table-wrap tbody {
                display: flex;
                flex-direction: column;
                gap: 18px;
            }

            .asset-table-wrap tr {
                background: #fff;
                border: 1px solid #e5e7eb;
                border-radius: 14px;
                padding: 16px;
                box-shadow: 0 2px 10px rgba(0, 0, 0, 0.06);
            }

            .asset-table-wrap td {
                border: none !important;
                padding: 10px 0;
                display: flex;
                justify-content: space-between;
                align-items: flex-start;
                gap: 12px;
                font-size: 14px;
            }

            .asset-table-wrap td::before {
                content: attr(data-label);
                font-weight: 600;
                color: #111827;
                min-width: inherit;
                text-align: left;
            }

            .asset-table-wrap td>* {
                min-width: 0;
                text-align: right;
                justify-content: end;
            }

            .asset-table-wrap td[data-label="Action"]::before {
                margin-bottom: 8px;
            }

            
        }

        @media (max-width:767px){
            .collect-assets-table{
                border:0 !important;
            }

            .collect-assets-table thead{
                display:none;
            }

            .collect-assets-table,
            .collect-assets-table tbody,
            .collect-assets-table tr,
            .collect-assets-table td{
                display:block;
                width:100%;
            }

            .collect-assets-table tbody tr{
                background:#fff;
                border:1px solid #ddd;
                border-radius:12px;
                margin-bottom:15px;
                overflow:hidden;
            }

            .collect-assets-table tbody tr td{
                position:relative;
                padding:14px 12px 14px 42%;
                border:none !important;
                border-bottom:1px solid #eee !important;
                text-align:left !important;
                display:flex;
                align-items:end;
                justify-content: end;
            }

            .collect-assets-table tbody tr td:last-child{
                border-bottom:none !important;
            }

                /* Labels */
            .collect-assets-table tbody tr td::before{
                content:attr(data-label);
                position:absolute;
                left:12px;
                top:50%;
                transform:translateY(-50%);
                width:35%;
                font-weight:700;
                color:#222;
                white-space:nowrap;
            }

                /* Select all row */
            .collect-assets-table tbody tr:first-child td{
                padding:14px !important;
                display:flex !important;
                align-items:center;
                justify-content:flex-start;
            }

            .collect-assets-table tbody tr:first-child td::before{
                display:none;
            }

            /* Checkbox */
            .collect-assets-table input[type="checkbox"]{
                margin:0;
                width:auto;
            }

            /* Badge */
            .asset-badge{
                 font-size:13px;
            }
            .collect-assets-table tbody tr td[data-label="Asset"]{
                text-align: right;
            }
            .assets-name{
                text-align: end;
            }

            .history-table,
            .history-table thead,
            .history-table tbody,
            .history-table th,
            .history-table td,
            .history-table tr{
                display:block;
                width:100%;
            }

            .history-table thead{
                display:none;
            }

            .history-table tbody tr{
                background:#fff;
                border:1px solid #ddd;
                border-radius:12px;
                margin-bottom:15px;
                overflow:hidden;
                padding:10px;
            }

            .history-table tbody td{
                position:relative;
                border:none !important;
                border-bottom:1px solid #eee !important;
                padding:12px 12px 12px 45% !important;
                min-height:50px;
                display:flex;
                align-items:center;
                text-align:left !important;
            }

            .history-table tbody td:last-child{
                 border-bottom:none !important;
            }

            /* Labels */
            .history-table tbody td:nth-child(1)::before{
                content:"Employee";
            }

            .history-table tbody td:nth-child(2)::before{
                content:"Status";
            }

            .history-table tbody td:nth-child(3)::before{
                content:"Assign Date";
            }

            .history-table tbody td:nth-child(4)::before{
                content:"Accept Date";
            }

            .history-table tbody td:nth-child(5)::before{
                content:"Submit Date";
            }

            .history-table tbody td::before{
                position:absolute;
                left:12px;
                top:50%;
                transform:translateY(-50%);
                width:38%;
                font-weight:700;
                color:#444;
                white-space:nowrap;
            }

            /* Badge */
            .asset-badge{
                font-size:12px;
            }

            .history-table tbody td{
                justify-content:flex-end;
                text-align:right !important;
                padding-right:15px !important;
            }

            .history-table tbody td::before{
                left:12px;
                text-align:left;
            }
        }

        @media(max-width:575px) {
            .form-grid {
                grid-template-columns: 1fr;
            }

            .field.span2 {
                grid-column: span 1;
            }

            .view-grid {
                grid-template-columns: 1fr;
            }

            .asset-table-wrap td>* {
                flex-wrap: wrap;
            }
        }
    </style>

    <div class="page-hdr">
        <div class="page-hdr-left">
            <h1>Assets</h1>
        </div>

        <div style="display:flex;gap:10px;">
            @if(\App\Helpers\PermissionHelper::checkPermission('asset-assign', 'add'))
             <button class="btn btn-yellow" onclick="openAddModalAsset()">
                + Add 
            </button>
            <button class="btn btn-yellow" onclick="openAddModal()">
                + Assign Asset
            </button>
            @endif
        </div>
    </div>

     <div class="card" style="margin-bottom: 20px; overflow:initial;">

    <div class="card-body">

        <form method="GET" action="">
            <div class="assts-filter-form-box">
                <div class="form-grid assets-filter-form">
                    {{-- SEARCH --}}
                    <div class="field">
                        <label class="lbl">Search</label>
                        <input type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Employee / Asset name"
                            class="form-control">
                    </div>

                    {{-- DEPARTMENT MULTI-SELECT --}}
                    <div class="field">
                        <label class="lbl">Department</label>
                        <div class="custom-multi-select" style="position:relative;">
                            <button type="button" onclick="toggleAssetDeptDropdown()"
                                style="border:1.5px solid var(--border);border-radius:8px;padding:10px 12px;font-size:13px;background:var(--g1);width:100%;text-align:left;display:flex;justify-content:space-between;align-items:center;">
                                <span id="asset-dept-select-text">All Departments</span>
                                <span style="font-size:10px;color:var(--muted);">▼</span>
                            </button>
                            <div id="asset-dept-dropdown"
                                style="display:none;position:absolute;top:100%;left:0;width:100%;background:var(--g1);border:1px solid var(--border);border-radius:8px;box-shadow:0 4px 12px rgba(0,0,0,0.1);z-index:200;max-height:200px;overflow-y:auto;margin-top:4px;padding:8px;">
                                @php
                                    $selectedDeptIds = request('department_id') ? (is_array(request('department_id')) ? request('department_id') : [request('department_id')]) : [];
                                @endphp
                                @foreach($departments as $dept)
                                    <label style="display:flex;align-items:center;gap:8px;padding:6px;cursor:pointer;font-size:13px;border-radius:4px;transition:background 0.2s;margin-bottom:2px;"
                                        onmouseover="this.style.background='#f3f4f6'" onmouseout="this.style.background='transparent'">
                                        <input style="width:20px;" type="checkbox" name="department_id[]" value="{{ $dept->id }}"
                                            {{ in_array($dept->id, $selectedDeptIds) ? 'checked' : '' }}
                                            onchange="updateAssetDeptText()">
                                        {{ $dept->name }}
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    {{-- STATUS --}}
                    <div class="field">
                        <label class="lbl">Status</label>
                        <select name="status" class="form-control">
                            <option value="">All Status</option>
                            <option value="assigned"  {{ request('status') == 'assigned'  ? 'selected' : '' }}>Assigned</option>
                            <option value="accepted"  {{ request('status') == 'accepted'  ? 'selected' : '' }}>Accepted</option>
                            <option value="submitted" {{ request('status') == 'submitted' ? 'selected' : '' }}>Submitted</option>
                        </select>
                    </div>
                </div>

                <div class="asstes-filter-btn" style="margin-top:15px;display:flex;gap:10px;">
                    <button type="submit" class="btn btn-primary">
                        Filter
                    </button>

                    <a href="{{ route('admin.assets.index') }}"
                        class="btn btn-outline">
                        Clear
                    </a>

                </div>
            </div>
        </form>

    </div>

 </div>
    <div class="card">
        <div class="table-responsive asset-table-wrap">
            <table class="table table-bordered assets-table-detail">
                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Name</th>
                        
                        <th>Qty</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($rawAssets as $employeeId => $employeeAssets)

                        @php
                            $first = $employeeAssets->first();
                        @endphp

                        <tr>

                            {{-- EMPLOYEE --}}
                            <td data-label="Employee">
                                <div>
                                    {{-- {{ $first->employee->full_name ?? '-' }} --}}
                                    <div>
                                            <strong>
                                                {{ $first->employee->full_name ?? '-' }}
                                            </strong>
                                        </div>
                                    <div style="font-size:13px;color:#666;margin-top:4px;">
                                        {{ $first->employee->phone ?? '-' }}
                                    </div>
                                  </div>
                            </td>

                            {{-- NAME --}}
                            <td data-label="Name">
                               <div>
                                @foreach ($employeeAssets as $item)
                                    <div style="margin-bottom:10px;">
                                        @php
                                            $assetName = strtolower($item->asset->name ?? '');
                                        @endphp
                                        {{ $item->asset->name ?? '-' }}

                                        {{-- @if(!empty($item->description))
                                            [{{ Str::before($item->description, "\n") }}]
                                        @endif  --}}

                                         {{-- @if(
                                            str_contains($assetName, 'sim number') ||
                                            str_contains($assetName, 'mobile')
                                        )
                                            @if(!empty($item->description))
                                                - {{ Str::before($item->description, "\n") }} 
                                            @endif
                                        @endif  --}}


                                              @if(!empty($item->display_value))
                                               - {{ $item->display_value }} 
                                            @endif   


                                        @if ($item->status == 'submitted')
                                            <i class="fa-solid fa-circle-check" style=" color:green; margin-left:6px; ">
                                            </i>
                                        @endif
                                    </div>
                                @endforeach
                              </div>
                            </td>

                            {{-- QTY --}}
                            <td data-label="Qty">
                                <div>
                                        @foreach ($employeeAssets as $item)
                                            <div style="margin-bottom:10px;">
                                                {{ $item->qty ?? 0 }}
                                            </div>
                                        @endforeach
                                </div>
                            </td>


                            {{-- STATUS --}}
                            <td data-label="Status">

                                @php
                                    $status = $first->status;
                                @endphp

                                @if ($status == 'pending')
                                    <span class="asset-badge asset-pending">
                                        Pending
                                    </span>
                                @elseif($status == 'assigned')
                                    <span class="asset-badge asset-assign">
                                        Assigned
                                    </span>
                                @elseif($status == 'accepted')
                                    <span class="asset-badge asset-accept">
                                        Accepted
                                    </span>
                                @elseif($status == 'submitted')
                                    <span class="asset-badge asset-reject">
                                       submitted
                                    </span>
                                @else
                                    -
                                @endif

                            </td>

                            {{-- STATUS --}}
                            {{-- <td data-label="Status">

                                @foreach ($employeeAssets as $item)

                                    <div style="margin-bottom:10px;">

                                        @if ($item->status == 'pending')
                                            <span class="asset-badge asset-pending">
                                                Pending
                                            </span>

                                        @elseif($item->status == 'assigned')
                                            <span class="asset-badge asset-assign">
                                                Assigned
                                            </span>

                                        @elseif($item->status == 'accepted')
                                            <span class="asset-badge asset-accept">
                                                Accepted
                                            </span>

                                        @elseif($item->status == 'submitted')
                                            <span class="asset-badge asset-pending">
                                                Submitted
                                            </span>
                                        @else
                                            -
                                        @endif

                                    </div>

                                @endforeach

                            </td> --}}

                            {{-- ACTION --}}
                            <td data-label="Action">

                                <div class="action-btn">


                                 
                                    @if(\App\Helpers\PermissionHelper::checkPermission('asset-assign', 'view'))
                                    <button class="btn btn-info btn-sm"
                                        onclick='openViewModal(@json($employeeAssets->values()))'>
                                        <i class="fa-solid fa-eye"></i>
                                    </button>
                                    @endif

                                    @if(\App\Helpers\PermissionHelper::checkPermission('asset-assign', 'edit'))
                                    <button class="btn btn-warning btn-sm"
                                        onclick='openEditModal(@json($employeeAssets->values()))'>
                                        <i class="fa-solid fa-pen"></i>
                                    </button>
                                    @endif


                                    {{-- DELETE --}}
                                     @if(\App\Helpers\PermissionHelper::checkPermission('asset-assign', 'delete'))
                                    <form action="{{ route('admin.assets.destroy', $employeeId) }}" method="POST"
                                        class="delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" class="btn btn-danger btn-sm delete-btn">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>

                                    </form>
                                    @endif
                                    {{-- HISTORY --}}
                                       @if(\App\Helpers\PermissionHelper::checkPermission('asset-assign', 'view'))
                                   
                                      {{-- yah all asset history k liye <button class="btn btn-dark btn-sm history-btn"
                                       data-asset='@json($first->asset ? $first->asset->load("assignments.employee") : null)'>
                                        <i class="fa-solid fa-clock-rotate-left"></i>
                                    </button> --}}

                                   <button
                                        class="btn btn-dark btn-sm history-btn"
                                        data-employee-id="{{ $first->employee_id }}">
                                        <i class="fa-solid fa-clock-rotate-left"></i>
                                    </button>
                                    @endif

                                    {{-- RESUBMIT --}}

                                   @if(\App\Helpers\PermissionHelper::checkPermission('asset-assign', 'edit'))
                                    <button class="btn btn-success btn-sm"
                                        onclick='openResubmitModal(@json($employeeAssets->values()))'> 
                                        {{-- <i class="fa-solid fa-rotate-left"></i> --}}
                                         Collect </button>
                                           @endif


                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="text-center">
                                No Assets Found
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>
        </div>

    </div>

    {{-- PAGINATION --}}
    <div style="margin-top:18px;">
        {{ $paginatedEmpIds->links() }}
    </div>



    {{-- ASSIGN MODAL --}}

    <div class="modal-overlay" id="addModal" style="z-index:9999;">

        <div class="modal" style="max-width:900px;">

            <div class="modal-hdr">
                <h3>Assign Assets</h3>

                <span class="modal-close" onclick="this.closest('.modal-overlay').style.display='none'">
                    &times;
                </span>
            </div>

            {{-- STORE ROUTE --}}
            <form action="{{ route('admin.assets.store') }}" method="POST">


                @csrf

                <div class="modal-body assign-assets-box">

                    {{-- EMPLOYEE --}}
                    <div class="field" style="margin-bottom:20px; gap: 5px; border: 1px solid var(--border); padding: 15px; border-radius: 10px; position: relative;}">
                        <label class="lbl">Select Employee</label>

                        <select name="employee_id" class="form-control" required>

                            <option value="">-- Select Employee --</option>

                            @foreach ($employees as $employee)
                                <option value="{{ $employee->id }}">
                                    {{ $employee->full_name }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    {{-- DYNAMIC ROWS --}}
                    <div id="assetContainer">

                        {{-- FIRST ROW --}}
                        <div class="asset-row"
                            style="
                                border:1px solid var(--border);
                                padding:15px;
                                border-radius:10px;
                                margin-bottom:15px;
                                position:relative;
                            ">

                            <div class="form-grid">

                                {{-- ASSET --}}
                                <div class="field">
                                    <label class="lbl">Asset Select</label>

                                    <select name="assets[0][asset_item_id]" class="form-control" required>

                                        <option value="">-- Select Asset --</option>

                                        {{-- @foreach ($assets as $asset)
                                            <option value="{{ $asset->id }}">
                                                {{ $asset->name }}
                                               
                                            </option>
                                        @endforeach --}}

                                        @foreach ($assetItems as $item)
                                            <option value="{{ $item->id }}">
                                                {{ $item->name }}
                                            </option>
                                        @endforeach

                                    </select>
                                </div>

                                {{-- QTY --}}
                                <div class="field">
                                    <label class="lbl">Qty</label>

                                    <input type="number" name="assets[0][qty]" class="form-control" min="1"
                                        required>
                                </div>

                                {{-- DETAIL --}}
                                <div class="field span2">
                                    <label class="lbl">Detail</label>

                                    <textarea name="assets[0][detail]" class="form-control" rows="2" placeholder="Enter detail"></textarea>
                                </div>

                            </div>

                        </div>

                    </div>

                    {{-- ADD MORE --}}
                    <button type="button" class="btn btn-outline" id="addMoreBtn">

                        + Add More

                    </button>

                </div>

                <div class="modal-footer">

                    <button type="button" class="btn btn-outline"
                        onclick="this.closest('.modal-overlay').style.display='none'">Cancel</button>


                    <button type="submit" class="btn btn-primary">

                        Save

                    </button>

                </div>

            </form>

        </div>

    </div>

    {{-- EDIT MODAL --}}
    <div class="modal-overlay" id="editModal" style="z-index:9999;">

        <div class="modal" style="max-width:900px;">

            <div class="modal-hdr">

                <h3>Edit Assigned Assets</h3>

                <span class="modal-close" onclick="this.closest('.modal-overlay').style.display='none'">
                    &times;
                </span>

            </div>

            <form id="editForm" method="POST">

                @csrf
                @method('PUT')

                <div class="modal-body edit-assign-box">

                    {{-- EMPLOYEE --}}
                    <div class="field" style="margin-bottom:20px;">
                        <input type="hidden" name="employee_id"  id="edit_employee_hidden">

                        <label class="lbl">Employee</label>

                        <select name="employee_id" id="edit_employee_id" class="form-control"  disabled>

                            @foreach ($employees as $employee)
                                <option value="{{ $employee->id }}">
                                    {{ $employee->full_name }}
                                </option>
                            @endforeach

                        </select>

                    </div>

                    {{-- DYNAMIC ROWS --}}
                    <div id="editAssetContainer"></div>

                    {{-- ADD MORE --}}
                    <button type="button" class="btn btn-outline" id="editAddMoreBtn">

                        + Add More

                    </button>

                </div>

                <div class="modal-footer">

                    <button type="button" class="btn btn-outline"
                        onclick="this.closest('.modal-overlay').style.display='none'">Cancel</button>

                    <button type="submit" class="btn btn-primary">

                        Update

                    </button>

                </div>

            </form>

        </div>

    </div>


    {{-- ASSIGN MODAL --}}
    <div class="modal-overlay" id="assignModal" style="z-index:9999;">

        <div class="modal">

            <div class="modal-hdr">
                <h3>Assign Asset</h3>

                <span class="modal-close" onclick="this.closest('.modal-overlay').style.display='none'">&times;</span>
            </div>

            <form id="assignForm" method="POST">

                @csrf

                <div class="modal-body">

                    <div class="form-grid">

                        <div class="field span2">
                            <label class="lbl">Employee</label>

                            <select name="employee_id" class="form-control" required>

                                <option value="">
                                    Select Employee
                                </option>

                                @foreach ($employees as $employee)
                                    <option value="{{ $employee->id }}">
                                        {{ $employee->full_name }}
                                    </option>
                                @endforeach

                            </select>
                        </div>

                        {{-- <div class="field span2">
                        <label class="lbl">Description</label>

                        <textarea
                            name="description"
                            class="form-control"></textarea>
                    </div> --}}

                    </div>

                </div>

                <div class="modal-footer">

                    <button type="button" class="btn btn-outline"
                        onclick="this.closest('.modal-overlay').style.display='none'">Cancel</button>

                    <button type="submit" class="btn btn-primary">
                        Assign Asset
                    </button>

                </div>

            </form>

        </div>

    </div>

{{-- view detail --}}
    <div class="modal-overlay" id="viewModal" style="z-index:9999;">

        <div class="modal">

            <div class="modal-hdr">
                <h3>Asset Details</h3>

                <span class="modal-close" onclick="this.closest('.modal-overlay').style.display='none'">
                    &times;
                </span>
            </div>

            <div class="modal-body assets-detail-form">

                <div class="view-grid">

                    {{-- NAME --}}
                    <div class="view-item">
                        <label>Name</label>

                        <div id="view_name"></div>
                    </div>

                    {{-- QTY --}}
                    {{-- <div class="view-item">
                        <label>Qty</label>

                        <div id="view_qty"></div>
                    </div> --}}

                    {{-- STATUS --}}
                    {{-- <div class="view-item">
                        <label>Status</label>

                        <p id="view_status"></p>
                    </div> --}}

                    {{-- EMPLOYEE --}}
                    <div class="view-item">
                        <label>Assigned To</label>

                        <p id="view_employee"></p>
                    </div>

                    {{-- ASSIGN DATE --}}
                    <div class="view-item">
                        <label>Assign Date</label>

                        <p id="view_assign_date"></p>
                    </div>

                    {{-- ACCEPT DATE --}}
                    <div class="view-item">
                        <label>Accept Date</label>

                        <p id="view_accept_date"></p>
                    </div>

                    {{-- SUBMIT DATE --}}
                <div class="view-item">
                    <label>Submit Date</label>

                    <p id="view_submit_date"></p>
                </div>

                    {{-- DESCRIPTION --}}
                    {{-- <div class="field span2">

                        <label>Description</label>

                        <div class="view-item">

                            <div id="view_description"></div>

                        </div>

                    </div> --}}

                </div>

            </div>

        </div>

    </div>

    {{-- HISTORY MODAL --}}
    <div class="modal-overlay" id="historyModal" style="z-index:9999;">

        <div class="modal" style="max-width:900px;">

            <div class="modal-hdr">
                <h3>Asset History</h3>

                <span class="modal-close" onclick="this.closest('.modal-overlay').style.display='none'">&times;</span>
            </div>

            <div class="modal-body assets-history-box">
                <div class="assets-history-popup">
                    <table class="table table-bordered history-table">

                        <thead>
                            <tr>
                                <th>Employee</th>
                                <th>Status</th>
                                <th>Assign Date</th>
                                <th>Accept Date</th>
                                <th>Submit Date</th>
                            </tr>
                        </thead>

                        <tbody id="historyBody">

                        </tbody>

                    </table>
                </div>
            </div>

        </div>

    </div>



    {{-- RESUBMIT MODAL --}}
     <div class="modal-overlay" id="resubmitModal" style="z-index:9999;">
        <div class="modal" style="max-width:700px;">
            <div class="modal-hdr">
                <h3>Submit Assets</h3> <span class="modal-close"
                    onclick="this.closest('.modal-overlay').style.display='none'">
                    &times;
                </span>
            </div>
            <form id="resubmitForm" method="POST"> @csrf @method('PUT') <div class="modal-body submit-assets-box">
                    <table class="table table-bordered collect-assets-table">
                        <thead>
                                
                            <tr>
                                <th>Select</th>
                                <th>Asset</th>
                                <th>Qty</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody id="resubmitBody"></tbody>
                    </table>
                </div>
                <div class="modal-footer"> <button type="button" class="btn btn-outline"
                        onclick="this.closest('.modal-overlay').style.display='none'">Cancel</button>

                    <button type="submit" class="btn btn-primary"> Submit </button>
                </div>
            </form>
        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        function closeModal(id) {
            document.getElementById(id).style.display = 'none';
        }

        function openAddModal() {
            document.getElementById('addModal').style.display = 'flex';
        }

        function openEditModal(data) {

            let first = data[0];

            // FORM ACTION
            let url = "{{ route('admin.assets.update', ':id') }}";

            url = url.replace(':id', first.employee_id);

            document.getElementById('editForm').action = url;

            // EMPLOYEE
            // document.getElementById('edit_employee_id').value =
            //     first.employee_id;

                document.getElementById('edit_employee_hidden').value =
                    first.employee_id;

                document.getElementById('edit_employee_id').innerHTML = `
                    <option value="${first.employee_id}">
                        ${first.employee?.full_name ?? '-'}
                    </option>
                `;

            let container =
                document.getElementById('editAssetContainer');

            container.innerHTML = '';

            data.forEach((item, index) => {

                container.innerHTML += `

                <div class="edit-asset-row"
                    style="
                        border:1px solid var(--border);
                        padding:15px;
                        border-radius:10px;
                        margin-bottom:15px;
                        position:relative;
                    ">

                    <button type="button"
                        class="removeEditRowBtn"
                        style="
                            position:absolute;
                            top:10px;
                            right:10px;
                            width:28px;
                            height:28px;
                            border:none;
                            border-radius:50%;
                            background:red;
                            color:#fff;
                            cursor:pointer;
                        ">
                        ×
                    </button>

                    <input type="hidden"
                        name="assets[${index}][assign_id]"
                        value="${item.id}">

                    <div class="form-grid">

                        <!-- ASSET -->
                        <div class="field">

                            <label class="lbl">
                                Asset
                            </label>

                         <select name="assets[${index}][asset_item_id]"
                            class="form-control"
                            required>

                            <option value="">
                                Select Asset
                            </option>

                            @foreach ($assetItems as $asset)

                                <option value="{{ $asset->id }}"
                                    ${Number(item.asset_item_id) === Number({{ $asset->id }}) ? 'selected' : ''}>
                                    {{ $asset->name }}
                                </option>

                            @endforeach

                        </select>

                        </div>

                        <!-- QTY -->
                        <div class="field">

                            <label class="lbl">
                                Qty
                            </label>

                            <input type="number"
                                name="assets[${index}][qty]"
                                class="form-control"
                                value="${item.qty ?? ''}"
                                required>

                        </div>

                        <!-- DETAIL -->
                        <div class="field span2">

                            <label class="lbl">
                                Detail
                            </label>

                            <textarea
                                name="assets[${index}][detail]"
                                class="form-control"
                                rows="2">${item.description ?? ''}</textarea>

                        </div>

                    </div>

                </div>
                `;
            });


            document.getElementById('editModal').style.display = 'flex';
        }

        let editIndex = 100;

        document.getElementById('editAddMoreBtn')
            .addEventListener('click', function() {

                let container =
                    document.getElementById('editAssetContainer');

                container.innerHTML += `

            <div class="edit-asset-row"
                style="
                    border:1px solid var(--border);
                    padding:15px;
                    border-radius:10px;
                    margin-bottom:15px;
                    position:relative;
                ">

                <button type="button"
                    class="removeEditRowBtn"
                    style="
                        position:absolute;
                        top:10px;
                        right:10px;
                        width:28px;
                        height:28px;
                        border:none;
                        border-radius:50%;
                        background:red;
                        color:#fff;
                        cursor:pointer;
                    ">
                    ×
                </button>

                <div class="form-grid">

                    <!-- ASSET -->
                    <div class="field">

                        <label class="lbl">
                            Asset
                        </label>

                        <select name="assets[${editIndex}][asset_item_id]"
                            class="form-control"
                            required>

                            <option value="">
                                Select Asset
                            </option>

                            @foreach ($assetItems as $asset)

                                <option value="{{ $asset->id }}">
                                    {{ $asset->name }}
                                </option>

                            @endforeach

                        </select>

                    </div>

                    <!-- QTY -->
                    <div class="field">

                        <label class="lbl">
                            Qty
                        </label>

                        <input type="number"
                            name="assets[${editIndex}][qty]"
                            class="form-control"
                            required>

                    </div>

                    <!-- DETAIL -->
                    <div class="field span2">

                        <label class="lbl">
                            Detail
                        </label>

                        <textarea
                            name="assets[${editIndex}][detail]"
                            class="form-control"
                            rows="2"></textarea>

                    </div>

                </div>

            </div>
            `;

                editIndex++;

            });

        document.addEventListener('click', function(e) {

            if (e.target.classList.contains('removeEditRowBtn')) {

                let row = e.target.closest('.edit-asset-row');

                // existing row id
                let assignInput = row.querySelector('input[name*="[assign_id]"]');

                // AGAR DATABASE WALI ROW HAI
                if (assignInput) {

                    // hidden delete input add karo
                    let deleteInput = document.createElement('input');

                    deleteInput.type = 'hidden';

                    deleteInput.name =
                        assignInput.name.replace('[assign_id]', '[delete]');

                    deleteInput.value = '1';

                    row.appendChild(deleteInput);

                    // row hide karo
                    row.style.display = 'none';

                } else {

                    // new added row ho to direct remove
                    row.remove();

                }

            }

        });



        function openAssignModal(data) {
            let url = "{{ route('admin.assets.assign', ':id') }}";

            url = url.replace(':id', data.id);

            document.getElementById('assignForm').action = url;

            document.getElementById('assignModal').style.display = 'flex';
        }

   


         // VIEW DETAIL ASSET
        function openViewModal(data) {

            let names = '';

            data.forEach(item => {

                let statusBadge = '';

                if (item.status == 'pending') {

                    statusBadge =
                        `<span class="asset-badge asset-pending">
                            Pending
                        </span>`;

                } else if (item.status == 'assigned') {

                    statusBadge =
                        `<span class="asset-badge asset-assign">
                            Assigned
                        </span>`;

                } else if (item.status == 'accepted') {

                    statusBadge =
                        `<span class="asset-badge asset-accept">
                            Accepted
                        </span>`;

                } else if (item.status == 'submitted') {

                    statusBadge =
                        `<span class="asset-badge asset-reject">
                            Submitted
                        </span>`;

                } else {

                    statusBadge = '-';
                }

                names += `
                    <div style="
                        border:1px solid #e5e7eb;
                        border-radius:10px;
                        padding:12px;
                        margin-bottom:12px;
                        background:#fff;
                    ">

                        <div style="
                            display:flex;
                            justify-content:space-between;
                            align-items:center;
                            margin-bottom:8px;
                            gap:10px;
                        ">

                            <strong style="font-size:15px;">
                                ${item.asset?.name ?? '-'}
                            </strong>

                            ${statusBadge}

                        </div>

                        <div style="
                            font-size:13px;
                            color:#666;
                            margin-bottom:10px;
                            line-height:1.5;
                        ">
                            ${item.description ?? '-'}
                        </div>

                        <div style="
                            display:inline-block;
                            padding:4px 12px;
                            background:#f1f5f9;
                            border-radius:20px;
                            font-size:12px;
                            font-weight:600;
                            color:#333;
                        ">
                            Qty - ${item.qty ?? '-'}
                        </div>

                    </div>
                `;
            });

            // SET MULTIPLE DATA
            document.getElementById('view_name').innerHTML = names;

            // FIRST ITEM
            let first = data[0];

            // STATUS
            // document.getElementById('view_status').innerHTML = `
            //     <span class="asset-badge asset-${first.status}">
            //         ${first.status ?? '-'}
            //     </span>
            // `;

            // EMPLOYEE
            document.getElementById('view_employee').innerText =
                first.employee?.full_name ?? '-';

            // ASSIGN DATE
            document.getElementById('view_assign_date').innerText =
                first.assign_date
                    ? new Date(first.assign_date).toLocaleDateString('en-GB', {
                        day: '2-digit',
                        month: 'short',
                        year: 'numeric'
                    })
                    : '-';


            // ACCEPT DATE
            document.getElementById('view_accept_date').innerText =
                first.accept_date
                    ? new Date(first.accept_date).toLocaleDateString('en-GB', {
                        day: '2-digit',
                        month: 'short',
                        year: 'numeric'
                    })
                    : '-';

            // SUBMIT DATE
            document.getElementById('view_submit_date').innerText =
                first.submit_date
                    ? new Date(first.submit_date).toLocaleDateString('en-GB', {
                        day: '2-digit',
                        month: 'short',
                        year: 'numeric'
                    })
                    : '-';

            // OPEN MODAL
            document.getElementById('viewModal').style.display = 'flex';
        }

       

        document.addEventListener('DOMContentLoaded', function () {

            document.querySelectorAll('.delete-btn').forEach(function(button) {

                button.addEventListener('click', function(e) {

                    e.preventDefault();

                    let form = this.closest('form');

                    Swal.fire({
                        text: 'Data cannot be deleted without collecting the asset first. Please collect the asset before performing the delete action.',
                        icon: 'warning',
                        confirmButtonColor: '#0a0a0a',
                        confirmButtonText: 'OK'
                    }).then((result) => {

                        if (result.isConfirmed) {
                            form.submit();
                        }

                    });

                });

            });

        });



        /* full asset history with employee and status in history modal 
        document.addEventListener('click', function(e) {

            let btn = e.target.closest('.history-btn');

            if (!btn) return;

            let asset = JSON.parse(btn.dataset.asset);

            openHistoryModal(asset);
        });

        function openHistoryModal(asset) {

            let body = document.getElementById('historyBody');
            body.innerHTML = '';

            let history = (asset.assignments || []).sort((a, b) => {
                return new Date(a.assign_date) - new Date(b.assign_date);
            });


            if (history.length === 0) {
                body.innerHTML = `
                    <tr>
                        <td colspan="5" class="text-center">No History Found</td>
                    </tr>
                `;
                document.getElementById('historyModal').style.display = 'flex';
                return;
            }

            history.forEach(item => {

                let statusBadge = '';

                if (item.status === 'assigned') {
                    statusBadge = `<span class="asset-badge asset-assign">Assigned</span>`;
                } else if (item.status === 'accepted') {
                    statusBadge = `<span class="asset-badge asset-accept">Accepted</span>`;
                } else if (item.status === 'rejected') {
                    statusBadge = `<span class="asset-badge asset-reject">Rejected</span>`;
                } else {
                    statusBadge = `<span class="asset-badge asset-pending">Submitted</span>`;
                }

                body.innerHTML += `
                    <tr>
                        <td>${item.employee?.full_name ?? '-'}</td>
                        <td>${statusBadge}</td>
                        <td>${item.assign_date ? new Date(item.assign_date).toLocaleString() : '-'}</td>
                        <td>${item.accept_date ? new Date(item.accept_date).toLocaleString() : '-'}</td>
                        <td>${item.submit_date ? new Date(item.submit_date).toLocaleString() : '-'}</td>
                    </tr>
                `;
            });

            document.getElementById('historyModal').style.display = 'flex';
        }*/


       document.addEventListener('click', function(e) {

            let btn = e.target.closest('.history-btn');

            if (!btn) return;

            let employeeId = btn.dataset.employeeId;

            openHistoryModal(employeeId);
        });

        async function openHistoryModal(employeeId)
        {
            let body = document.getElementById('historyBody');

            body.innerHTML =
                '<tr><td colspan="5">Loading...</td></tr>';

            let url =
                "{{ route('admin.assets.history', ':id') }}"
                    .replace(':id', employeeId);

            const response = await fetch(url);

            const history = await response.json();

            body.innerHTML = '';

            if (!history.length) {

                body.innerHTML = `
                    <tr>
                        <td colspan="5">No History Found</td>
                    </tr>
                `;

            } else {

                history.forEach(item => {

                    body.innerHTML += `
                        <tr>
                            <td>${item.employee?.full_name ?? '-'}</td>
                            <td>${item.status ?? '-'}</td>
                          
                           
                            <td>${item.assign_date ? new Date(item.assign_date).toLocaleDateString('en-GB', {
                                day: '2-digit',
                                month: 'short',
                                year: 'numeric'
                            }) : '-'}</td>

                            <td>${item.accept_date ? new Date(item.accept_date).toLocaleDateString('en-GB', {
                                day: '2-digit',
                                month: 'short',
                                year: 'numeric'
                            }) : '-'}</td>

                            <td>${item.submit_date ? new Date(item.submit_date).toLocaleDateString('en-GB', {
                                day: '2-digit',
                                month: 'short',
                                year: 'numeric'
                            }) : '-'}</td>
                        </tr>
                    `;
                });
            }

            document.getElementById('historyModal').style.display = 'flex';
        }


        const assetContainer = document.getElementById('assetContainer');

        let assetIndex = 1;

        document.getElementById('addMoreBtn').addEventListener('click', function() {

            let html = `
        <div class="asset-row"
            style="border:1px solid #ddd;padding:15px;border-radius:10px;margin-bottom:15px;position:relative;">

            <button type="button"
                class="removeRowBtn"
                style="position:absolute;top:10px;right:10px;width:28px;height:28px;border:none;border-radius:50%;background:red;color:#fff;cursor:pointer;">
                ×
            </button>

            <div class="form-grid">

                <!-- ASSET -->
                <div class="field">
                    <label class="lbl">Asset Select</label>

                    <select name="assets[${assetIndex}][asset_item_id]" class="form-control" required>
                        <option value="">-- Select Asset --</option>

                        @foreach ($assetItems as $item)
                            <option value="{{ $item->id }}">
                                {{ $item->name }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <!-- QTY -->
                <div class="field">
                    <label class="lbl">Qty</label>

                    <input type="number"
                        name="assets[${assetIndex}][qty]"
                        class="form-control"
                        min="1"
                        required>
                </div>

                <!-- DETAIL -->
                <div class="field span2">
                    <label class="lbl">Detail</label>

                    <textarea name="assets[${assetIndex}][detail]"
                        class="form-control"
                        rows="2"></textarea>
                </div>

            </div>

        </div>
        `;
            assetContainer.insertAdjacentHTML('beforeend', html);
            assetIndex++;
        });

        // REMOVE ROW
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('removeRowBtn')) {
                e.target.closest('.asset-row').remove();
            }
        });

   
    

    function openResubmitModal(data) {

    let first = data[0];

    let url = "{{ route('admin.assets.resubmit', ':id') }}";

    url = url.replace(':id', first.employee_id);

    document.getElementById('resubmitForm').action = url;

    let body = document.getElementById('resubmitBody');

    body.innerHTML = '';

    // TABLE ROWS
    data.forEach(item => {

        let statusBadge = '';

        if (item.status == 'submitted') {

            statusBadge =
                `<span class="asset-badge asset-pending">
                    Submitted
                </span>`;

        } else if (item.status == 'accepted') {

            statusBadge =
                `<span class="asset-badge asset-accept">
                    Accepted
                </span>`;

        } else if (item.status == 'assigned') {

            statusBadge =
                `<span class="asset-badge asset-assign">
                    Assigned
                </span>`;

        } else {

            statusBadge = '-';
        }

        body.innerHTML += `
            <tr>

                <td  data-label="Select">
                    <input type="checkbox"
                        class="asset-checkbox"
                        name="asset_ids[]"
                        value="${item.id}"
                        ${item.status == 'submitted' ? 'checked' : ''}>
                </td>

                <td data-label="Asset">
                    <div class="assets-name">
                         ${item.asset?.name ?? '-'}
                    </div>
                </td>

                <td data-label="Qty">
                    ${item.qty ?? 0}
                </td>

                <td data-label="Status">
                    ${statusBadge}
                </td>

            </tr>
        `;
    });

    // SELECT ALL ROW
    body.insertAdjacentHTML('afterbegin', `
        <tr>
        

            <td colspan="4" style="text-align:left;">

    <label style="
        display:inline-flex;
        align-items:center;
        gap:8px;
        font-weight:600;
        margin:0;
    ">
        <input type="checkbox" id="selectAllAssets">

        <span style="white-space:nowrap;">Select All</span>
    </label>

</td>
        </tr>
    `);

    document.getElementById('resubmitModal').style.display = 'flex';

    // LOGIC
    setTimeout(() => {

        let selectAll =
            document.getElementById('selectAllAssets');

        let checkboxes =
            document.querySelectorAll('.asset-checkbox');

        // default state
        selectAll.checked =
            [...checkboxes].every(cb => cb.checked);

        // select all / unselect all
        selectAll.addEventListener('change', function() {

            checkboxes.forEach(cb => {
                cb.checked = this.checked;
            });

        });

        // individual checkbox update
        checkboxes.forEach(cb => {

            cb.addEventListener('change', function() {

                selectAll.checked =
                    [...checkboxes].every(x => x.checked);

            });

        });

    }, 100);

}


    </script>


{{-- **************asset new add************* --}}


<!-- ➕ MODAL (Add/Edit/Delete) -->
<div class="modal-overlay" id="addModalAsset" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:9999; justify-content:center; align-items:center;">

    <div class="modal">

        <!-- ✅ Modal Header -->
        <div class="modal-hdr">
            <div style="display:flex; align-items:center; gap:10px;">
                <h3 id="modalTitle" style="margin:0; font-size:16px;">➕ Add Asset</h3>
                <!-- ✅ Back to Add Button (Edit mode mein dikhega) -->
                <button id="backToAddBtn" onclick="switchToAddMode()" 
                        style="display:none; font-size:11px; padding:3px 10px; background:#6c757d; color:#fff; border:none; border-radius:4px; cursor:pointer;">
                    ↺ Add New
                </button>
            </div>
            <!-- ✅ Close Icon -->
            <span onclick="closeAddModalAsset()" style="cursor:pointer; font-size:24px; color:#999; line-height:1; font-weight:300;">&times;</span>
        </div>

        <!-- ✅ Form: Name + Qty Only -->

        <form id="addAssetForm" onsubmit="handleFormSubmit(event)" style="padding:20px 20px; border-bottom:1px solid #f0f0f0;">
            @csrf
            <input type="hidden" id="assetId" name="asset_id">
            
            <div>
                
                <!-- Name Input -->
                <div>
                    <label style="font-size:12px; color:#666; display:block; margin-bottom:4px;">Asset Name *</label>
                    <input type="text" 
                           name="name" 
                           id="modalAssetName"
                           placeholder="e.g., Laptop" 
                           style="width:100%; padding:10px; border:1px solid #ddd; border-radius:6px; font-size:14px; box-sizing:border-box;"
                           required>
                </div>
                
                <!-- Qty Input -->
                {{-- <div>
                    <label style="font-size:12px; color:#666; display:block; margin-bottom:4px;">Qty *</label>
                    <input type="number" 
                           name="qty" 
                           id="modalAssetQty"
                           placeholder="10" 
                           min="1"
                           style="width:100%; padding:10px; border:1px solid #ddd; border-radius:6px; font-size:14px; box-sizing:border-box;"
                           required>
                </div> --}}
                
            </div>
            
            <!-- Save/Update Button -->
       <div class="save-assets-btn">
            <button type="submit" id="saveBtn" class="btn btn-primary" >
                💾 Save Asset
            </button>
       </div>
           
        </form>

        <!-- ✅ List in TABLE Format (Name + Qty + Actions) -->
        <div style="padding:20px 20px 20px; max-height:280px; overflow-y:auto;">
            <strong style="font-size:13px; color:#666; display:block; margin-bottom:10px;">📋 Assets List:</strong>
            
            <table class="add-assets-table" style="width:100%; border-collapse:collapse; font-size:14px;">
                <thead>
                    <tr style="background:#f8f9fa; text-align:left;">
                        <th style="padding:10px; border-bottom:2px solid #ddd; font-weight:600;">Name</th>
                         <th style="padding:10px; border-bottom:2px solid #ddd; font-weight:600; text-align:center;">Qty</th> 
                        <th style="padding:10px; border-bottom:2px solid #ddd; font-weight:600; text-align:center;">Action</th>
                    </tr>
                </thead>
                <tbody id="assetTableBody">
                    @forelse($assetItems as $item)
                    <tr id="row-{{ $item->id }}" style="border-bottom:1px solid #f0f0f0;">
                        <td style="padding:10px; font-weight:500;">{{ $item->name }}</td>
                        @php
                            $assignedQty = \App\Models\AssetAssignItem::where('asset_item_id', $item->id)
                                ->sum('qty');
                        @endphp
                        <td style="padding:10px; text-align:center;">
                            <span style="background:#e9ecef; padding:4px 12px; border-radius:20px; font-size:12px; font-weight:600;">
                                {{-- {{ $item->qty }} --}}
                                     {{ $assignedQty ?? '-'}}
                            </span>
                        </td>
                        <td style="padding:10px; text-align:center;">
                            <div>
                            <!-- ✏️ Edit Button -->
                                <button onclick="editAsset({{ $item->id }}, '{{ addslashes($item->name) }}', {{ $item->qty }})" 
                                            class="btn btn-outline btn-xs">
                                    ✏️ Edit
                                </button>
                                <!-- 🗑️ Delete Button -->
                            
                                <button onclick="deleteAsset({{ $item->id }})" 
                                        class="btn btn-danger btn-xs">
                                    🗑️ Delete
                                </button>
                           </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" style="padding:15px; text-align:center; color:#999;">
                            No assets found
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>

<!-- ✅ Toast Notification -->
<div id="toast" style="position:fixed; top:15px; right:15px; padding:10px 20px; border-radius:6px; color:#fff; display:none; z-index:10000; font-size:14px; box-shadow:0 3px 10px rgba(0,0,0,0.2);"></div>

<!-- ✅ Laravel Routes (Blade Render) -->
<script>
    const ROUTES = {
        store:  "{{ route('admin.asset-items.store') }}",
        update: "{{ route('admin.asset-items.update', ':id') }}",
        delete: "{{ route('admin.asset-items.destroy', ':id') }}",
    };
</script>

<!-- ✅ JavaScript Functions -->

<script>
let isEditMode = false;

// ✅ Open Modal (Add Mode - Default)
function openAddModalAsset() {
    switchToAddMode();
    document.getElementById('addModalAsset').style.display = 'flex';
}

// ✅ Close Modal
function closeAddModalAsset() {
    document.getElementById('addModalAsset').style.display = 'none';
    document.getElementById('addAssetForm').reset();
    isEditMode = false;
}

// ✅ Switch to ADD Mode (Reset Form + UI)
function switchToAddMode() {
    document.getElementById('modalTitle').innerText = '➕ Add Asset';
    document.getElementById('saveBtn').innerText = '💾 Save Asset';
    //document.getElementById('saveBtn').style.background = '#007bff';
    document.getElementById('backToAddBtn').style.display = 'none';
    
    document.getElementById('addAssetForm').reset();
    document.getElementById('assetId').value = '';
    
    isEditMode = false;
}

// ✅ Edit Asset - Load data in form + Show Back Button
function editAsset(id, name, qty) {
    document.getElementById('modalTitle').innerText = '✏️ Edit Asset';
    document.getElementById('saveBtn').innerText = '🔄 Update Asset';
    //document.getElementById('saveBtn').style.background = '#28a745';
    document.getElementById('backToAddBtn').style.display = 'inline-block';
    
    document.getElementById('assetId').value = id;
    document.getElementById('modalAssetName').value = name;
    //document.getElementById('modalAssetQty').value = qty;
    
    isEditMode = true;
}

// ✅ Handle Form Submit (Add OR Update)
async function handleFormSubmit(e) {
    e.preventDefault();
    
    const form = e.target;
    const formData = new FormData(form);
    const assetId = document.getElementById('assetId').value;
    
    // ✅ Dynamic URL based on Add/Edit
    let url = isEditMode 
        ? ROUTES.update.replace(':id', assetId) 
        : ROUTES.store;
    
    // ✅ Add _method for PUT request
    if(isEditMode) formData.append('_method', 'PUT');
    
    try {
        const res = await fetch(url, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        });
        
        const result = await res.json();
        
        if(result.success) {
            showToast(isEditMode ? '✅ Asset updated!' : '✅ Asset added!');
            form.reset();
            
            // ✅ After save, switch back to Add mode + refresh list
            setTimeout(() => {
                switchToAddMode();
                location.reload();
            }, 800);
            
        } else {
            showToast('❌ ' + (result.message || 'Error'));
        }
    } catch(err) {
        showToast('❌ Network error');
        console.error(err);
    }
}

// ✅ Delete Asset
async function deleteAsset(id) {
    if(!confirm('🗑️ Are you sure you want to delete this asset?')) return;
    
    let url = ROUTES.delete.replace(':id', id);
    
    try {
        const res = await fetch(url, {
            method: 'DELETE',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        });
        
        const result = await res.json();
        
        if(result.success) {
            showToast('✅ Asset deleted!');
            document.getElementById(`row-${id}`)?.remove();
        } else {
            showToast('❌ ' + (result.message || 'Delete failed'));
        }
    } catch(err) {
        showToast('❌ Network error');
        console.error(err);
    }
}

// ✅ Show Toast Notification
function showToast(msg) {
    const t = document.getElementById('toast');
    t.innerText = msg;
    t.style.background = '#28a745';
    t.style.display = 'block';
    setTimeout(() => t.style.display = 'none', 2500);
}

// ✅ Close modal on outside click
document.getElementById('addModalAsset').addEventListener('click', function(e) {
    if(e.target.id === 'addModalAsset') {
        closeAddModalAsset();
    }
});

// ✅ Close modal on Escape key
document.addEventListener('keydown', function(e) {
    if(e.key === 'Escape') {
        closeAddModalAsset();
    }
});

// ─── Asset Department Multi-Select ────────────────────────────
function toggleAssetDeptDropdown() {
    const dropdown = document.getElementById('asset-dept-dropdown');
    dropdown.style.display = dropdown.style.display === 'none' ? 'block' : 'none';
}

function updateAssetDeptText() {
    const checkboxes = document.querySelectorAll('#asset-dept-dropdown input[type="checkbox"]:checked');
    const textEl = document.getElementById('asset-dept-select-text');
    if (checkboxes.length === 0) {
        textEl.textContent = 'All Departments';
    } else if (checkboxes.length === 1) {
        textEl.textContent = checkboxes[0].closest('label').textContent.trim();
    } else {
        textEl.textContent = checkboxes.length + ' Selected';
    }
}

// Restore label on page load (when filters are active)
document.addEventListener('DOMContentLoaded', updateAssetDeptText);

// Close dropdown when clicking outside
document.addEventListener('click', function(e) {
    const dropdown = document.getElementById('asset-dept-dropdown');
    if (dropdown) {
        const container = dropdown.closest('.custom-multi-select');
        if (container && !container.contains(e.target)) {
            dropdown.style.display = 'none';
        }
    }
});
</script>
@endsection