@extends('layouts.super_admin')
@section('title', 'Marketing Template')
@section('page-title', 'Marketing Template')
@section('page-sub', 'Marketing Template')
<link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}">
@section('content')
    @php
        $routePrefix = 'superadmin';
    @endphp
    <style>
        .content {
            overflow-y: auto;
        }

        .state-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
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
            border: 1.5px solid var(--border-01);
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

        .stat-card::after
        {
            background:transparent;
        }

        .select2-selection__rendered {
            background: var(--gray-01);
            border-radius: 7px;
        }

        .select2-container .select2-selection--single {
            height: 38px !important;
            border: 1.5px solid var(--border-01) !important;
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

        .web-inquiry-search-box {
            width: 100%;
            grid-template-columns: repeat(4, 1fr) !important;
        }

        .marketing-action-btn{
            display: flex;
            gap: 10px;
        }

        #approveModal {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 9999;

            align-items: center;
            justify-content: center;
            padding: 20px;
            overflow-y: auto;
        }

        #approveModal.active {
            display: flex;
        }

        #approveModal .stat-card {
            width: 100%;
            max-width: 700px;
            background: var(--white);
            border-radius: 12px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, .15);
            max-height: 90vh;
            overflow-y: auto;
        }

        /* #approveModal input,
        #approveModal select,
        #approveModal textarea {
            width: 100%;
            margin-bottom: 12px;
        } */

        #subjectRow,
        #waMetaFields {
            margin-bottom: 12px;
        }

        .template-modal {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, .55);
            z-index: 99999;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .template-modal.active {
            display: flex;
        }

        .template-modal-card {
            width: 100%;
            max-width: 700px;
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 15px 40px rgba(0, 0, 0, .15);
        }

        .template-modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 20px;
            border-bottom: 1px solid #eee;
        }

        .template-modal-header h4 {
            margin: 0;
        }

        #closeViewTemplate {
            border: none;
            background: none;
            font-size: 28px;
            cursor: pointer;
        }

        .template-modal-body {
            padding: 20px;
        }

        .template-modal-body p {
            margin-bottom: 5px;
            font-weight: 600;
        }

        .template-modal-body div {
            margin-bottom: 15px;
        }

        .template-message-box {
            background: #f8f9fa;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 15px;
            white-space: pre-wrap;
            word-break: break-word;
        }

         .template-parameter-box {
            background: #f8f9fa;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 15px;
            /* white-space: pre-wrap; */
            word-break: break-word;
        }

        .status-active{
            background: #d1fae5;
            color: #065f46;
            padding: 4px 10px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }

        .status-inactive{
            background: #fee2e2;
            color: #991b1b;
            padding: 4px 10px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }

        .status-pending{
            background: #fef3c7;
            color: #92400e;
            padding: 4px 10px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }

        .edit-template-form{
            margin-top: 20px;
        }

        .input-field{
            width: 100%;
            display: flex;
            flex-direction: column;
            gap: 5px;
            margin-bottom: 10px;
        }

        .edit-input-field-box{
            display: grid;
            grid-template-columns: repeat(3,1fr);
            gap: 10px;
        }

        .meta-input-box{
            width: 100%;
            display: flex;
            gap: 10px;
        }

        .template-view-table{
            width:100%;
            border-collapse:collapse;
        }

        .template-view-table th,
        .template-view-table td{
            border:1px solid var(--border-01);
            padding:12px 15px;
            vertical-align:top;
        }

        .template-view-table th{
            width:220px;
            background: var(--gray-01);
            font-weight:600;
            text-align:left;
        }

        .template-view-table td{
            background:#fff;
        }

        .template-view-table .template-message-box,
        .template-view-table .template-parameter-box{
            margin:0;
            background:var(--gray-01);
        }

        .marketing-template-table-wrapper{
            width: 100%;
            min-width: 900px;
        }


        .modal-hdr #modalTitle{
            color: var(--white);
        }

        .edit-form-box{
            padding: 20px;
        }

        .stat-card{
            padding: 0px;
        }

        .marketing-template-heading-box{
            display: flex;
            justify-content: space-between;
            gap: 10px;
            flex-wrap: wrap;
            align-items: center;
        }

    
        /* responsive css start */
        
        @media(max-width: 991px) {
             .template-modal-card{
                width:100%;
                max-width:700px;
                max-height:90vh;
                overflow-y:auto;
            }
            .web-inquiry-search-box {
                grid-template-columns: repeat(2, 1fr) !important;
            }

            /* Responsive table: card view */
            .tbl-wrap {
                overflow-x: unset;
            }

            .tbl-wrap table {
                min-width: unset;
                width: 100%;
            }

            .tbl-wrap table,
            .tbl-wrap thead,
            .tbl-wrap tbody,
            .tbl-wrap tr {
                display: block;
            }

            .tbl-wrap thead {
                display: none;
            }

            .tbl-wrap tbody tr {
                border: 1px solid #e5e7eb;
                border-radius: 12px;
                margin-bottom: 14px;
                padding: 12px 14px;
                background: #fff;
            }

            .tbl-wrap tbody td:first-child {
                display: flex;
                align-items: start;
                justify-content: flex-start;
                padding: 0px 0px 10px 0px;
                flex-direction: column;
                gap: 5px;
                margin-bottom: 6px;
                border-bottom: 1px solid #e5e7eb;
            }

            .tbl-wrap tbody td:first-child::before {
                display: none;
            }

            .tbl-wrap tbody td:not(:first-child) {
                display: flex;
                justify-content: space-between;
                align-items: start;
                padding: 8px 0;
                border-bottom: 0.5px solid #f3f4f6;
                font-size: 13px;
                gap: 8px;
            }

            .tbl-wrap tbody td:not(:first-child):last-child {
                border-bottom: none;
            }

            .tbl-wrap tbody td:not(:first-child)::before {
                content: attr(data-label);
                font-size: 12px;
                color: #6b7280;
                font-weight: 600;
                white-space: nowrap;
                padding-top: 3px;
            }

            .tbl-wrap tbody td:not(:first-child)>* {
                flex-wrap: wrap;
                justify-content: end;
            }

            .table-container {
                overflow-x: hidden !important;
            }

            .card {
                background: transparent;
                box-shadow: none;
            }

            .state-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .stat-val {
                font-size: 22px;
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

            .performance-table-wrapper {
                min-width: 100% !important;
                border: 0;
            }

            .marketing-template-table-wrapper,
            .marketing-template-table-wrapper thead,
            .marketing-template-table-wrapper tbody,
            .marketing-template-table-wrapper th,
            .marketing-template-table-wrapper td,
            .marketing-template-table-wrapper tr{
                display:block;
                width:100%;
            }

            .marketing-template-table-wrapper thead{
                display:none;
            }

            .marketing-template-table-wrapper tbody{
                display:flex;
                flex-direction:column;
                gap:15px;
            }

            .marketing-template-table-wrapper tr{
                border:1px solid #e5e7eb;
                border-radius:12px;
                padding:15px;
                background:#fff;
                box-shadow:0 2px 8px rgba(0,0,0,.05);
            }

            .marketing-template-table-wrapper td{
                display:flex;
                justify-content:space-between;
                align-items:flex-start;
                gap:15px;
                padding:8px 0;
                border:none;
                text-align:right;
            }

            .marketing-template-table-wrapper td::before{
                content: attr(data-label);
                font-weight:700;
                color:#374151;
                text-align:left;
                min-width:100px;
                flex-shrink:0;
            }

            .marketing-template-table-wrapper td:first-child::before{
                content:"S.No";
            }

            .marketing-template-table-wrapper td:last-child::before{
                content:"Action";
            }

            .marketing-template-table-wrapper td:last-child{
                flex-wrap:wrap;
                justify-content:flex-end;
            }

            .marketing-template-table-wrapper td:last-child button{
                margin:2px;
            }

        }

        @media(max-width:768px) {

            #approveModal {
                padding: 10px;
            }

            #approveModal .stat-card {
                max-width: 100%;
                padding: 15px;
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

            .edit-input-field-box{
                grid-template-columns: repeat(1,1fr);
            }
            /* #approveModal input,select{
                margin-bottom: 0px;
            } */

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


            .web-inquiry-search-box {
                grid-template-columns: repeat(1, 1fr) !important;
            }
            .template-modal-body p {
                font-size: 14px;
            }
            
            .template-view-table,
            .template-view-table tbody,
            .template-view-table tr,
            .template-view-table th,
            .template-view-table td{
                display:block;
                width:100%;
            }

            .template-view-table tr{
                margin-bottom:12px;
            }

            .template-view-table th{
                border-bottom:none;
            }
            .title {
                font-size: 23px;
            }
            .topbar {
                padding: 0 15px;
            }
            .edit-form-box{
                padding: 0px;
            }
         }

    </style>


    <div class="performance-container">
        {{-- ── Page Header ──────────────────────────────── --}}
        <div class="performance-header" style="margin-bottom: 15px;">
            <div class="header-left marketing-template-heading-box">
                <h1 class="title">Marketing Template 🌐</h1>
                <a href="{{ request('return', route('superadmin.tenant.index')) }}"
                    class="btn btn-outline">
                        ← Back
                </a>
            </div>
        </div>

        {{-- ── Filter Card ──────────────────────────────── --}}
        <div class="performance-card" style="margin-bottom: 25px; border-radius:12px; padding: 20px; background: #fff;">
            <form method="GET" action="{{ route('superadmin.marketing-template.index') }}">
                 <input type="hidden" name="module" value="{{ request('module') }}">
                    <input type="hidden" name="id" value="{{ request('id') }}">
                    <input type="hidden" name="return" value="{{ request('return') }}">
                <div class="web-inquery-search-filter-box">
                    <div class="form-grid web-inquiry-search-box" style="align-items: flex-end;">
                        <div class="field">
                            <label class="lbl">Search</label>
                            <input type="text" name="search" value="{{ request('search') }}"
                                placeholder="Phone, Email, Business, City...">
                        </div>

                        <div class="field">
                            <label class="lbl">Status</label>
                            <select name="status">
                                <option value="">All Status</option>
                                <option value="pending"{{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="approved"{{ request('status') == 'approved' ? 'selected' : '' }}>Approved
                                </option>
                                <option value="rejected"{{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected
                                </option>
                            </select>
                        </div>
                        {{-- </div>
                        <div class="web-inquery-filter-btn"> --}}
                        <button type="submit" class="btn btn-primary"
                            style="width: 100%; height: 39px; white-space:nowrap; justify-content: center;">
                            🔍 Filter
                        </button>
                        {{-- <a href="{{ route('superadmin.marketing-template.index') }}" class="btn btn-outline"
                            style="width: 100%; height: 39px;  white-space:nowrap; justify-content: center;">
                            🧹 Reset
                        </a> --}}
                        <a class="btn btn-outline"
                            style="width: 100%; height: 39px;  white-space:nowrap; justify-content: center;" href="{{ route('superadmin.marketing-template.index', [
                            'module' => request('module'),
                            'id' => request('id'),
                            'return' => request('return'),
                        ]) }}">
                            🧹 Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>

        {{-- ── Total Results Counter ────────────────────── --}}
        <div
            style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; padding: 0 5px;">
            <div
                style="font-size: 13px; font-weight: 600; color: var(--muted-01); background: #f3f4f6; padding: 6px 14px; border-radius: 8px; border: 1px solid #e5e7eb;">
                Total Results: <span style="color: var(--black); font-weight: 800;">{{ $templates->total() }}</span>
            </div>
        </div>

        {{-- ── Table Card ───────────────────────────────── --}}
        <div class="performance-card">
            <div class="tbl-wrap table-container marketing-template-table-box">
                <table class="marketing-template-table-wrapper">
                    <thead>
                        <tr>
                            <th>S.No</th>
                            <th>Template Detail</th>
                            <th>Admin Remark</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($templates as $template)
                            <tr>
                              <td data-label="S.No">{{ $loop->iteration }}</td>
                                <td data-label="Template detail">
                                    <div>
                                    <strong>Template Name </strong> : {{ $template->template_name ?? '-' }}<br>
                                    <strong>Category</strong> : {{ $template->category ?? '-' }}
                                    <br>
                                    <strong>language</strong> : {{ $template->language ?? '-' }}  (    {{ $template->approvedTemplate?->type  }} -  {{ $template->approvedTemplate?->average_cost  }} )
                                  
                                    </div>
                                </td>
                                <td data-label="Remark"> {{ $template->admin_remark ?? '-' }}</td>
                                <td data-label="description ">{{ $template->template_message ?? '-' }} </td>

                                <td data-label="Status">
                                    <div class="marketing-status">
                                    @if ($template->status == 'approved')
                                        <span class="status-badge status-active" style="margin-bottom: 5px;">
                                            Approved
                                        </span>
                                    @elseif($template->status == 'rejected')
                                        <span class="status-badge status-inactive">
                                            Rejected
                                        </span>
                                    @else
                                        <span class="status-badge status-pending">
                                            Pending
                                        </span>
                                    @endif

                                    <br>
                                   
                                        <div style="margin-top: 5px;">
                                            {{ $template->reviewed_at ? \Carbon\Carbon::parse($template->reviewed_at)->format('d M Y h:i A') : '-' }}
                                        </div>
                                    </div>
                                </td>

                                <td data-label="Action">
                                    <div class="marketing-action-btn">
                                        <button type="button" class="btn btn-primary btn-sm approveBtn"
                                            data-id="{{ $template->id }}">
                                            {{-- Approve --}}
                                                  {{ $template->approved_template_exists ? 'Edit' : 'Add' }}
                                        </button>
                                        <button type="button" class="btn btn-outline btn-sm viewTemplateBtn"
                                            data-id="{{ $template->id }}">
                                            View
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" style="text-align:center; padding:40px; color:var(--muted-01);">
                                    No Records Found
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>


            {{-- <div class="lead-template-left-box " id="approveModal">
                <div class="stat-card">
                    <div class="section-title modal-hdr">
                        <div style="display: flex; gap:10px; align-items:center;" >
                            <span style="color: var(--blue-01);">📄</span>
                            <h3 id="modalTitle">New Template</h3>
                        </div>
                     
                        <button type="button" id="closeApproveModal"
                            style="float:right;border:none;background:none;font-size:22px; color:#fff;">
                            ×
                        </button>
                    </div>

                    <form method="POST" class="edit-template-form" action="{{ route('superadmin.marketing-template.approve') }}">
                        @csrf
                        <input type="hidden" id="template_request_id" name="template_request_id">
                        <input type="hidden" name="module" value="{{ request('module') }}">
                        <div class="edit-form-box">
                            <div class="input-field">
                                <label class="form-label">Template Name</label>
                                <input type="text" name="name" id="name" placeholder="e.g. WhatsApp Intro"
                                value="{{ $editTemplate->name ?? '' }}" required>

                            </div>
                        
                            <div class="edit-input-field-box">
                                    <div class="input-field">
                                        <label class="form-label">Channel</label>
                                        <select name="channel" id="channelSelect" onchange="toggleSubject()">
                                            @foreach (['whatsapp', 'sms', 'email'] as $ch)
                                                <option value="{{ $ch }}"
                                                    {{ ($editTemplate->channel ?? 'whatsapp') === $ch ? 'selected' : '' }}>
                                                    {{ strtoupper($ch) }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    
                                    <div class="input-field">
                                        <label class="form-label">Type</label>
                                        <select name="type" id="type">
                                            <option value="marketing">Marketing</option>
                                            <option value="utility" selected>Utility</option>
                                            <option value="authentication">Authentication</option>
                                        </select>
                                    </div>

                                    <div class="input-field">
                                        <label class="form-label">Average Cost</label>
                                        <input type="number"
                                            step="0.01"
                                            min="0"
                                            name="average_cost"
                                            id="average_cost"
                                            placeholder="0.00">
                                    </div>
                            </div>

                            <!-- WhatsApp Meta Fields -->
                            <div id="waMetaFields"
                                style="display: {{ ($editTemplate->channel ?? 'whatsapp') === 'whatsapp' ? 'block' : 'none' }};">
                                <div class="meta-input-box">
                                    <div class="input-field">
                                        <label class="form-label">Meta Template Name</label>
                                        <input type="text" id="wa_template_name" name="wa_template_name"
                                            value="{{ $editTemplate->wa_template_name ?? '' }}" placeholder="e.g. lead_intro">
                                        <span class="form-text">Approved template ka exact name</span>
                                    </div>
                                  <div class="input-field" style="width: 90px;">
                                        <label class="form-label">Language</label>
                                        <input type="text" name="wa_language" id="wa_language"
                                            value="{{ $editTemplate->wa_language ?? 'en' }}" placeholder="en">
                                    </div>
                                </div>
                            </div;>

                            <!-- Subject (Email) -->
                            <div id="subjectRow"
                                style="display: {{ ($editTemplate->channel ?? '') === 'email' ? 'block' : 'none' }};">
                                <label class="form-label">Subject (Email only)</label>
                                <input type="text" name="subject" id="subject"
                                    value="{{ $editTemplate->subject ?? '' }}">
                            </div>

                            <div class="input-field" style="margin-top: 20px;">
                                <label class="form-label">Message Body</label>
                                <textarea name="body" id="body" rows="6" placeholder="Hi {name}, aapka business {business_name}..."
                                    required>{{ $editTemplate->body ?? '' }}
                                </textarea>
                                    <span class="form-text">
                                    <strong>3rd Party API:</strong> Yahi body bhejega.<br>
                                    <strong>Meta API:</strong> Variables: <code>{name}</code> <code>{email}</code> <code>{phone}</code> 
                                </span>
                            </div>
                        
                        
                            <div class="field" style="margin-bottom: 10px;">
                                <label class="form-label">Parameters</label>
                            </div>

                            <div id="parameter_fields">
                                <div class="parameter-row"
                                    style="display:flex;gap:10px;margin-bottom:10px;align-items:center;">

                                    <input type="text"
                                        name="parameter_name[]"
                                        placeholder="Parameter Name"
                                        class="form-control">

                                    <input type="text"
                                        name="parameter_value[]"
                                        placeholder="Parameter Value"
                                        class="form-control">

                                    <button type="button" 
                                        class="btn btn-danger remove-parameter">
                                        Remove
                                    </button>

                                </div>

                            </div>
                         
                            <button type="button" style="margin-bottom: 20px"
                                class="btn btn-primary"
                                id="add_more_parameter">
                                Add More Parameters
                            </button>

                            <div style="display: flex; gap: 10px;">
                                <button type="submit"  id="saveBtn" class="btn btn-primary" style="flex: 1; justify-content:center;">
                                    Save Template
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div> --}}

            <div class="lead-template-left-box " id="approveModal">
                <div class="stat-card">
                    <div class="section-title modal-hdr">
                        <div style="display:flex;align-items:center;gap:10px;">
                        <span style="color: var(--blue-01);">📄</span>
                         {{-- <span id="modalTitle">New Template</span> --}}
                           <h3 id="modalTitle">New Template</h3>
                          </div>
                        <button type="button" id="closeApproveModal"
                            style="border:none;background:none;font-size:22px;color:#fff;">
                            ×
                        </button>
                    </div>


                <form method="POST" class="edit-template-form" action="{{ route('superadmin.marketing-template.approve') }}">
                        @csrf
                    <div class="edit-form-box">
                        <input type="hidden" id="template_request_id" name="template_request_id">
                       <input type="hidden" name="module" value="{{ request('module') }}">
                        <div class="input-field">
                            <label class="form-label">Template Name</label>
                            <input type="text" name="name" id="name" placeholder="e.g. WhatsApp Intro"
                                value="{{ $editTemplate->name ?? '' }}" required>
                        </div>

                       {{-- <div style="display:flex; gap:10px; margin-bottom:12px;"> --}}
                       <div class="edit-input-field-box">
                            {{-- <div style="flex:1;"> --}}
                                <div class="input-field">
                                <label class="form-label">Channel</label>
                                <select name="channel" id="channelSelect" onchange="toggleSubject()">
                                    @foreach (['whatsapp', 'sms', 'email'] as $ch)
                                        <option value="{{ $ch }}"
                                            {{ ($editTemplate->channel ?? 'whatsapp') === $ch ? 'selected' : '' }}>
                                            {{ strtoupper($ch) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            {{-- <div style="flex:1;"> --}}
                                <div class="input-field">
                                <label class="form-label">Type</label>
                                <select name="type" id="type">
                                    <option value="marketing">Marketing</option>
                                    <option value="utility" selected>Utility</option>
                                    <option value="authentication">Authentication</option>
                                </select>
                            </div>

                            {{-- <div style="flex:1;"> --}}
                                <div class="input-field">
                                <label class="form-label">Average Cost</label>
                                <input type="number"
                                    step="0.01"
                                    min="0"
                                    name="average_cost"
                                    id="average_cost"
                                    placeholder="0.00">
                            </div>
                       </div>
                        <!-- WhatsApp Meta Fields -->
                        <div id="waMetaFields"
                            style="display: {{ ($editTemplate->channel ?? 'whatsapp') === 'whatsapp' ? 'block' : 'none' }};">


                            {{-- <div style="display: flex; gap: 10px; flex-wrap:wrap;"> --}}
                                <div class="meta-input-box">
                                {{-- <div style="flex: 1;"> --}}
                                    <div class="input-field">
                                    <label class="form-label">Meta Template Name</label>
                                    <input type="text" id="wa_template_name" name="wa_template_name"
                                        value="{{ $editTemplate->wa_template_name ?? '' }}" placeholder="e.g. lead_intro">
                                    <span class="form-text">Approved template ka exact name</span>
                                </div>
                                {{-- <div style="width: 70px;"> --}}
                                    <div class="input-field" style="width:90px;">
                                    <label class="form-label">Language</label>
                                    <input type="text" name="wa_language" id="wa_language"
                                        value="{{ $editTemplate->wa_language ?? 'en' }}" placeholder="en">
                                </div>
                            </div>
                        </div>
    
                        <!-- Subject (Email) -->
                        <div class="input-field" id="subjectRow"
                            style="display: {{ ($editTemplate->channel ?? '') === 'email' ? 'block' : 'none' }};">
                            <label class="form-label">Subject (Email only)</label>
                            <input type="text" name="subject" id="subject"
                                value="{{ $editTemplate->subject ?? '' }}">
                        </div>

                        <div class="input-field" style="margin-top:20px;">
                            <label class="form-label">Message Body</label>
                            <textarea name="body" id="body" rows="6" placeholder="Hi {name}, aapka business {business_name}..."
                                required>{{ $editTemplate->body ?? '' }}</textarea>
                        
                            <span class="form-text">
                                <strong>3rd Party API:</strong> Yahi body bhejega.<br>

                                <strong>Meta API:</strong>
                                Variables:
                                <code>{name}</code>
                                <code>{email}</code>
                                <code>{phone}</code>
                            </span>
                        </div>
                    
                        {{-- <div class="field"> --}}
                        <div class="field" style="margin-bottom:10px;">
                            <label class="form-label">Parameters</label>
                        </div>

                        <div id="parameter_fields">

                            <div class="parameter-row"
                                style="display:flex;gap:10px;margin-bottom:10px;align-items:center;">

                                <input type="text"
                                    name="parameter_name[]"
                                    placeholder="Parameter Name"
                                    class="form-control">

                                <input type="text"
                                    name="parameter_value[]"
                                    placeholder="Parameter Value"
                                    class="form-control">

                                <button type="button"
                                    class="btn btn-danger remove-parameter">
                                    Remove
                                </button>

                            </div>

                        </div>
                         
                        <button type="button" style="margin-bottom:20px;"
                            class="btn btn-primary"
                            id="add_more_parameter">
                            Add More Parameters
                        </button>

                        <div style="display: flex; gap: 10px;">
                            <button type="submit"  id="saveBtn" class="btn btn-primary" style="flex: 1; justify-content:center;">
                                Save Template
                            </button>
                          
                        </div>
                    </div>
                </form>
                </div>
            </div>
            

            {{-- ── Pagination ─────────────────────────── --}}
            <div style="margin-top:18px;">
                {{ $templates->withQueryString()->links() }}
            </div>

        </div>
    </div>



    <div id="viewTemplateModal" class="template-modal">

        <div class="template-modal-card">

            <div class="template-modal-header">
                <h4>Template Details</h4>

                <button type="button" id="closeViewTemplate">
                    &times;
                </button>
            </div>

            {{-- <div class="template-modal-body">
                <p><strong>Template Name:</strong> <span id="viewTemplateName"></span></p>
                <p><strong>Category:</strong> <span id="viewTemplateCategory"></span></p>
                <p><strong>Language:</strong> <span id="viewTemplateLanguage"></span></p>
                <p><strong>Message:</strong></p>
                <div id="viewTemplateMessage" class="template-message-box"></div>
                <p><strong>Type:</strong> <span id="viewTemplateType"></span></p>
                <p><strong>Average Cost:</strong> ₹ <span id="viewTemplateCost"></span></p>
                <p><strong>Parameters:</strong></p>
                <div id="viewTemplateParameters" class="template-parameter-box"></div>
            </div> --}}

            <div class="template-modal-body">

    <table class="template-view-table">
        <tbody>
            <tr>
                <th>Template Name</th>
                <td id="viewTemplateName"></td>
            </tr>

            <tr>
                <th>Channel</th>
                <td id="viewTemplateCategory"></td>
            </tr>

            <tr>
                <th>Language</th>
                <td id="viewTemplateLanguage"></td>
            </tr>

            <tr>
                <th>Message</th>
                <td>
                    <div id="viewTemplateMessage" class="template-message-box"></div>
                </td>
            </tr>

            <tr>
                <th>Type</th>
                <td id="viewTemplateType"></td>
            </tr>

            <tr>
                <th>Average Cost</th>
                <td>₹ <span id="viewTemplateCost"></span></td>
            </tr>

            <tr>
                <th>Parameters</th>
                <td>
                    <div id="viewTemplateParameters" class="template-parameter-box"></div>
                </td>
            </tr>
        </tbody>
    </table>

</div>
        </div>
    </div>


@endsection

@push('scripts')
    <script>
         // parmeter 
        $('#add_more_parameter').click(function () {   

            let html = `
                <div class="parameter-row"
                    style="display:flex;gap:10px;margin-bottom:10px;align-items:center;">

                    <input type="text"
                        name="parameter_name[]"
                        placeholder="Parameter Name"
                        class="form-control">

                    <input type="text"
                        name="parameter_value[]"
                        placeholder="Parameter Value"
                        class="form-control">

                    <button type="button"
                        class="btn btn-danger remove-parameter">
                        Remove
                    </button>

                </div>
            `;

            $('#parameter_fields').append(html);
        });

        $(document).on('click', '.remove-parameter', function () {
            $(this).closest('.parameter-row').remove();
        });
    </script>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  
    <script>
        function toggleSubject() {

            let ch = $('#channelSelect').val();

            if (ch === 'email') {
                $('#subjectRow').show();
            } else {
                $('#subjectRow').hide();
            }

            if (ch === 'whatsapp') {
                $('#waMetaFields').show();
            } else {
                $('#waMetaFields').hide();
            }
        }

        $(document).ready(function() {

            toggleSubject();

            $(document).on('change', '#channelSelect', function() {
                toggleSubject();
            });

            $(document).on('click', '.approveBtn', function() {

                let id = $(this).data('id');

                $.ajax({
                    url: "{{ route('superadmin.marketing-template.approve-data', ':id') }}"
                        .replace(':id', id),

                    type: "GET",

                        data: {
                            module: "{{ request('module') }}"
                        },

                    success: function(res) {

                        $('#template_request_id').val(res.template.id);

                        if (res.approved) {

                                $('#modalTitle').text('Edit Template');
                                $('#saveBtn').text('Update Template');

                                $('#name').val(res.approved.name ?? '');
                                $('#channelSelect').val(res.approved.channel ?? 'whatsapp');
                                $('#subject').val(res.approved.subject ?? '');
                                $('#wa_template_name').val(res.approved.wa_template_name ?? '');
                                $('#wa_language').val(res.approved.wa_language ?? 'en');
                                $('#body').val(res.approved.body ?? '');
                                $('#type').val(res.approved.type ?? 'utility');
                                $('#average_cost').val(res.approved.average_cost ?? '');  
                                // Parameters Load
                                $('#parameter_fields').html('');

                                let parameters = res.approved.data ?? [];

                                if (typeof parameters === 'string') {
                                    parameters = JSON.parse(parameters);
                                }

                                if (parameters.length > 0) {

                                    parameters.forEach(function(item) {

                                        $('#parameter_fields').append(`
                                            <div class="parameter-row"
                                                style="display:flex;gap:10px;margin-bottom:10px;align-items:center;">

                                                <input type="text"
                                                    name="parameter_name[]"
                                                    value="${item.name ?? ''}"
                                                    placeholder="Parameter Name"
                                                    class="form-control">

                                                <input type="text"
                                                    name="parameter_value[]"
                                                    value="${item.value ?? ''}"
                                                    placeholder="Parameter Value"
                                                    class="form-control">

                                                <button type="button"
                                                    class="btn btn-danger remove-parameter">
                                                    Remove
                                                </button>

                                            </div>
                                        `);

                                    });

                                } else {

                                    $('#parameter_fields').html(`
                                        <div class="parameter-row"
                                            style="display:flex;gap:10px;margin-bottom:10px;align-items:center;">

                                            <input type="text"
                                                name="parameter_name[]"
                                                placeholder="Parameter Name"
                                                class="form-control">

                                            <input type="text"
                                                name="parameter_value[]"
                                                placeholder="Parameter Value"
                                                class="form-control">

                                            <button type="button"
                                                class="btn btn-danger remove-parameter">
                                                Remove
                                            </button>

                                        </div>
                                    `);
                                }

                            } else {

                                $('#modalTitle').text('New Template');
                                $('#saveBtn').text('Save Template');

                                $('#name').val(res.template.template_name ?? '');
                                $('#channelSelect').val('whatsapp');
                                $('#subject').val('');
                                $('#wa_template_name').val('');
                                $('#wa_language').val('en');
                                $('#body').val(res.template.template_message ?? '');
                                $('#type').val('utility');
                                $('#average_cost').val('');

                                // New Template ke liye fresh row
                                $('#parameter_fields').html(`
                                    <div class="parameter-row"
                                        style="display:flex;gap:10px;margin-bottom:10px;align-items:center;">

                                        <input type="text"
                                            name="parameter_name[]"
                                            placeholder="Parameter Name"
                                            class="form-control">

                                        <input type="text"
                                            name="parameter_value[]"
                                            placeholder="Parameter Value"
                                            class="form-control">

                                        <button type="button"
                                            class="btn btn-danger remove-parameter">
                                            Remove
                                        </button>

                                    </div>
                                `);
                            }

                        toggleSubject();

                        $('#approveModal').addClass('active');
                    },

                    error: function(xhr) {
                        console.log(xhr);
                        alert('Failed to fetch template data.');
                    }
                });

            });

            $(document).on('click', '#closeApproveModal', function() {

                $('#approveModal').removeClass('active');

            });

            $(document).on('click', '#approveModal', function(e) {

                if ($(e.target).attr('id') === 'approveModal') {

                    $('#approveModal').removeClass('active');

                }

            });

        });

        $(document).on('click', '.viewTemplateBtn', function() {

            let id = $(this).data('id');

            $.ajax({
                url: "{{ route('superadmin.marketing-template.approve-data', ':id') }}"
                    .replace(':id', id),
                type: "GET",
                  data: {
                            module: "{{ request('module') }}"
                        },

                success: function(res) {

                    if (res.approved) {

                        $('#viewTemplateName').text(res.approved.name ?? '-');

                        $('#viewTemplateCategory').text(
                            (res.approved.channel ?? '-') +
                            (res.approved.subject ? ' | ' + res.approved.subject : '')
                        );

                        $('#viewTemplateLanguage').text(
                            res.approved.wa_language ?? '-'
                        );

                        $('#viewTemplateMessage').text(
                            res.approved.body ?? '-'
                        );

                        $('#viewTemplateType').text(
                            res.approved.type ?? '-'
                        );

                        $('#viewTemplateCost').text(
                            res.approved.average_cost ?? '0.00'
                        );

                        // Parameters
                        let parameters = res.approved.data ?? [];

                        if (typeof parameters === 'string') {
                            try {
                                parameters = JSON.parse(parameters);
                            } catch (e) {
                                parameters = [];
                            }
                        }

                        let parameterHtml = '';

                        if (parameters.length > 0) {

                            parameters.forEach(function(item) {

                                parameterHtml += `
                                    <div style="margin-bottom:8px;">
                                        <strong>${item.name ?? '-'}</strong> : ${item.value ?? '-'}
                                    </div>
                                `;
                            });

                        } else {

                            parameterHtml = '<div>No Parameters Found</div>';
                        }

                        $('#viewTemplateParameters').html(parameterHtml);

                    } else {

                        $('#viewTemplateName').text('No Approved Template Found');
                        $('#viewTemplateCategory').text('-');
                        $('#viewTemplateLanguage').text('-');
                        $('#viewTemplateMessage').text('-');
                        $('#viewTemplateType').text('-');
                        $('#viewTemplateCost').text('-');
                        $('#viewTemplateParameters').html('-');
                        
                    }

                    $('#viewTemplateModal').addClass('active');
                },

                error: function() {
                    alert('Unable to load template.');
                }
            });

        });


        $(document).on('click', '#closeViewTemplate', function() {
            $('#viewTemplateModal').removeClass('active');
        });

        $(document).on('click', '#viewTemplateModal', function(e) {
            if ($(e.target).attr('id') === 'viewTemplateModal') {
                $('#viewTemplateModal').removeClass('active');
            }
        });

   
    </script>
@endpush
