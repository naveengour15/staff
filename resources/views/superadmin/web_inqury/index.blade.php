
@extends('layouts.super_admin')
@section('title', 'web-inquries')
@section('page-title', 'Web Inquries')
@section('page-sub', 'All Records')
<link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}">
@section('content')
@php
    $routePrefix = 'superadmin';
@endphp
    <style>
        .content{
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

    @media(max-width: 991px) {
        .web-inquiry-search-box {
            grid-template-columns: repeat(2, 1fr) !important;
        }
        /* Responsive table: card view */
        .tbl-wrap { overflow-x: unset; }
        .tbl-wrap table { min-width: unset; width: 100%; }
        .tbl-wrap table, .tbl-wrap thead, .tbl-wrap tbody, .tbl-wrap tr { display: block; }
        .tbl-wrap thead { display: none; }
        .tbl-wrap tbody tr { border: 1px solid #e5e7eb; border-radius: 12px; margin-bottom: 14px; padding: 12px 14px; background: #fff; }
        .tbl-wrap tbody td:first-child { display: flex; align-items: start; justify-content: flex-start; padding: 0px 0px 10px 0px; flex-direction: column; gap: 5px; margin-bottom: 6px; border-bottom: 1px solid #e5e7eb; }
        .tbl-wrap tbody td:first-child::before { display: none; }
        .tbl-wrap tbody td:not(:first-child) { display: flex; justify-content: space-between; align-items: start; padding: 8px 0; border-bottom: 0.5px solid #f3f4f6; font-size: 13px; gap: 8px; }
        .tbl-wrap tbody td:not(:first-child):last-child { border-bottom: none; }
        .tbl-wrap tbody td:not(:first-child)::before { content: attr(data-label); font-size: 12px; color: #6b7280; font-weight: 600; white-space: nowrap; padding-top: 3px; }
        .tbl-wrap tbody td:not(:first-child) > * { flex-wrap: wrap; justify-content: end; }
        .table-container { overflow-x: hidden !important; }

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

            .performance-table-wrapper{
            min-width:100% !important;
            border:0;
        }
        .city-box{
            display: flex;
            flex-direction: column;
            gap: 5px;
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

            
            .web-inquiry-search-box {
                grid-template-columns: repeat(1, 1fr) !important;
            }
        }
    
    </style>


   
    <div class="performance-container">
    {{-- ── Page Header ──────────────────────────────── --}}
    <div class="performance-header" style="margin-bottom: 15px;">
        <div class="header-left">
            <h1 class="title">Web Inquiry 🌐</h1>
            <p class="subtitle">View and search web store inquiries</p>
        </div>
    </div>

    {{-- ── Filter Card ──────────────────────────────── --}}
    <div class="performance-card" style="margin-bottom: 25px; border-radius:12px; padding: 20px; background: #fff;">
        <form method="GET" action="{{ route('superadmin.web-inquries.index') }}">
            <div class="web-inquery-search-filter-box">
                <div class="form-grid web-inquiry-search-box" style="align-items: flex-end;">
                    <div class="field">
                        <label class="lbl">Search</label>
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Phone, Email, Business, City...">
                    </div>

                    <div class="field">
                        <label class="lbl">Inquiry Status</label>
                        <select name="inquiry_status">
                            <option value="">All Status</option>
                            <option value="inprogress" {{ request('inquiry_status') == 'inprogress' ? 'selected' : '' }}>In Progress</option>
                            <option value="pending" {{ request('inquiry_status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="store_created" {{ request('inquiry_status') == 'store_created' ? 'selected' : '' }}>Store Created</option>
                            <option value="review_completed" {{ request('inquiry_status') == 'review_completed' ? 'selected' : '' }}>Review Completed</option>
                        </select>
                    </div>

                    <div class="field">
                        <label class="lbl">Start Date</label>
                        <input type="date" name="start_date" value="{{ request('start_date') }}">
                    </div>

                    <div class="field">
                        <label class="lbl">End Date</label>
                        <input type="date" name="end_date" value="{{ request('end_date') }}">
                    </div>
                </div>
                <div class="web-inquery-filter-btn">
                    <button type="submit" class="btn btn-primary" style="width: 100%; height: 39px; white-space:nowrap; justify-content: center;">
                        🔍 Search
                    </button>
                    <a href="{{ route('superadmin.web-inquries.index') }}" class="btn btn-outline"
                        style="width: 100%; height: 39px;  white-space:nowrap; justify-content: center;">
                        🧹 Reset
                    </a>
                </div>
            </div>
        </form>
    </div>

    {{-- ── Total Results Counter ────────────────────── --}}
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; padding: 0 5px;">
        <div style="font-size: 13px; font-weight: 600; color: var(--muted-01); background: #f3f4f6; padding: 6px 14px; border-radius: 8px; border: 1px solid #e5e7eb;">
            Total Results: <span style="color: var(--black); font-weight: 800;">{{ $inquiries->total() }}</span>
        </div>
    </div>

    {{-- ── Table Card ───────────────────────────────── --}}
    <div class="performance-card">
        <div class="tbl-wrap table-container performance-table-box" style="overflow-x: auto;">
            <table class="performance-table-wrapper" >
                <thead>
                    <tr>
                        <th>Business Name</th>
                        <th>Business Type</th>
                        <!-- <th>Phone</th>
                        <th>Email</th> -->
                        <th>State</th>
                        <!-- <th>City</th> -->
                        <!-- <th>Address</th> -->
                        <th>Inquiry Status</th>
                        <th>Updated By ID</th>
                        <!-- <th>Updated By Name</th> -->
                    </tr>
                </thead>
                <tbody>
                    @forelse($inquiries as $inquiry)
                    <tr>
                        <td data-label="Business Name">
                           <p> <strong>{{ $inquiry->business_name ?? '—' }}</strong></p>
                           <p><strong>+91 {{ $inquiry->phone ?? '—' }}</strong></p>
                            <p>{{ $inquiry->email ?? '—' }}</p>

                            <!-- <div style="margin-top:4px;">
                                @if($inquiry->otp_verify)
                                    <span class="badge-verified">✔ Verified</span>
                                @else
                                    <span class="badge-pending">✘ Pending</span>
                                @endif
                            </div> -->
                        </td>
                        
                        <td data-label="Business Type">{{ $inquiry->business_type ?? '—' }}</td>
                        <!-- <td data-label="Phone"></td>
                        <td data-label="Email"></td> -->
                        <!-- <td data-label="State"></td> -->
                        <td data-label="City">
                            <div class="city-box">
                            <p><strong>{{ $inquiry->stateRelation->name ?? '—' }}</strong></p>
                            <p>{{ $inquiry->city ?? '—' }}</p>
                            <p> {{ $inquiry->address ?? '—' }}</p>
                            </div>
                        </td>
                        <!-- <td data-label="Address">
                            <div style="max-width:160px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;"
                                 title="{{ $inquiry->address }}">
                               
                            </div>
                        </td> -->
                        <td data-label="Inquiry Status">
                            @php
                                $statusClass = match($inquiry->inquiry_status) {
                                    'inprogress'       => 'status-inprogress',
                                    'pending'          => 'status-pending',
                                    'store_created'    => 'status-store_created',
                                    'review_completed' => 'status-review_completed',
                                    default            => 'status-default',
                                };
                                $statusLabel = match($inquiry->inquiry_status) {
                                    'inprogress'       => 'In Progress',
                                    'pending'          => 'Pending',
                                    'store_created'    => 'Store Created',
                                    'review_completed' => 'Review Completed',
                                    default            => ucfirst($inquiry->inquiry_status ?? '—'),
                                };
                            @endphp
                            <span class="status-badge {{ $statusClass }}">{{ $statusLabel }}</span>
                        </td>
                        <td data-label="Updated By ID">
                            <p>{{ $inquiry->updated_by_id ?? '—' }}</p>
                                <p>{{ $inquiry->updated_by_name ?? '—' }}</p>
                        </td>
                        <!-- <td data-label="Updated By Name"></td> -->
                    </tr>
                    @empty
                    <tr>
                        <td colspan="13" style="text-align:center; padding:40px; color:var(--muted-01);">
                            No inquiries found matching the criteria.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- ── Pagination ─────────────────────────── --}}
        <div style="margin-top:18px;">
            {{ $inquiries->withQueryString()->links() }}
        </div>
        {{-- @if($inquiries->hasPages())
        <div class="pagination-container">
            @if($inquiries->onFirstPage())
                <button class="page-link disabled" disabled>&laquo;</button>
            @else
                <a href="{{ $inquiries->appends(request()->query())->previousPageUrl() }}" class="page-link">&laquo;</a>
            @endif

            @foreach($inquiries->appends(request()->query())->getUrlRange(max(1,$inquiries->currentPage()-2), min($inquiries->lastPage(),$inquiries->currentPage()+2)) as $page => $url)
                <a href="{{ $url }}" class="page-link {{ $page == $inquiries->currentPage() ? 'active' : '' }}">{{ $page }}</a>
            @endforeach

            @if($inquiries->hasMorePages())
                <a href="{{ $inquiries->appends(request()->query())->nextPageUrl() }}" class="page-link">&raquo;</a>
            @else
                <button class="page-link disabled" disabled>&raquo;</button>
            @endif
        </div>
        @endif --}}
    </div>
</div>



@endsection


