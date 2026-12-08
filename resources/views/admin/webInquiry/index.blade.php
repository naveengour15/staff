@extends('layouts.admin')
@section('title', 'All Store Inquiry')
@section('page-title', 'All Store Inquiry')
@section('page-sub', 'View all store web inquiries')

@section('content')
<link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}">
<style>
    /* ── Filter Grid ─────────────────────────── */
    .web-inquiry-search-box {
        grid-template-columns: repeat(5, 1fr) !important;
    }
    @media(max-width: 1199px) {
        .web-inquiry-search-box {
            grid-template-columns: repeat(3, 1fr) !important;
        }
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
    }
    @media(max-width: 575px) {
        .web-inquiry-search-box {
            grid-template-columns: repeat(1, 1fr) !important;
        }
    }

    /* ── Misc ─────────────────────────── */
    .form-grid { display: grid; gap: 14px; }
    .field { display: flex; flex-direction: column; gap: 5px; }
    label.lbl { font-size: 10.5px; font-weight: 700; color: var(--muted); text-transform: uppercase; letter-spacing: 0.4px; }

    .badge-verified { background-color: #dcfce7; color: #166534; padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 700; display:inline-block; }
    .badge-pending  { background-color: #fee2e2; color: #991b1b; padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 700; display:inline-block; }

    .status-badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }
    .status-inprogress   { background: #fef9c3; color: #854d0e; }
    .status-pending      { background: #fee2e2; color: #991b1b; }
    .status-store_created { background: #dcfce7; color: #166534; }
    .status-review_completed { background: #dbeafe; color: #1e40af; }
    .status-default      { background: #f3f4f6; color: #475569; }
</style>

<div class="performance-container">

    {{-- ── Page Header ──────────────────────────────── --}}
    <div class="performance-header" style="margin-bottom: 15px;">
        <div class="header-left">
            <h1 class="title">All Store Inquiry 🌐</h1>
            <p class="subtitle">View and search all web store inquiries</p>
        </div>
    </div>

    {{-- ── Filter Card ──────────────────────────────── --}}
    <div class="performance-card" style="margin-bottom: 25px; padding: 20px; background: #fff;">
        <form method="GET" action="{{ route('admin.web-inquiries.index') }}">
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

                <div class="field" style="display: flex; gap: 10px;">
                    <button type="submit" class="btn btn-primary" style="width: 100%; height: 42px; justify-content: center;">
                        🔍 Search
                    </button>
                    <a href="{{ route('admin.web-inquiries.index') }}" class="btn btn-outline"
                        style="width: 100%; height: 42px; justify-content: center;">
                        🧹 Reset
                    </a>
                </div>
            </div>
        </form>
    </div>

    {{-- ── Total Results Counter ────────────────────── --}}
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; padding: 0 5px;">
        <div style="font-size: 13px; font-weight: 600; color: var(--muted); background: #f3f4f6; padding: 6px 14px; border-radius: 8px; border: 1px solid #e5e7eb;">
            Total Results: <span style="color: var(--k); font-weight: 800;">{{ $inquiries->total() }}</span>
        </div>
    </div>

    {{-- ── Table Card ───────────────────────────────── --}}
    <div class="performance-card">
        <div class="tbl-wrap table-container" style="overflow-x: auto;">
            <table class="performance-table" style="min-width: 1400px;">
                <thead>
                    <tr>
                        <th>Phone</th>
                        <th>OTP</th>
                        <th>OTP Verify</th>
                        <th>Current Step</th>
                        <th>Business Name</th>
                        <th>Email</th>
                        <th>Business Type</th>
                        <th>State</th>
                        <th>City</th>
                        <th>Address</th>
                        <th>Inquiry Status</th>
                        <th>Updated By ID</th>
                        <th>Updated By Name</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($inquiries as $inquiry)
                    <tr>
                        {{-- first-child = "title" cell (displayed at top in mobile card view) --}}
                        <td>
                            <strong>{{ $inquiry->phone ?? '—' }}</strong>
                        </td>
                        <td data-label="OTP">{{ $inquiry->otp ?? '—' }}</td>
                        <td data-label="OTP Verify">
                            @if($inquiry->otp_verify)
                                <span class="badge-verified">✔ Verified</span>
                            @else
                                <span class="badge-pending">✘ Pending</span>
                            @endif
                        </td>
                        <td data-label="Current Step">{{ $inquiry->current_step ?? '—' }}</td>
                        <td data-label="Business Name"><strong>{{ $inquiry->business_name ?? '—' }}</strong></td>
                        <td data-label="Email">{{ $inquiry->email ?? '—' }}</td>
                        <td data-label="Business Type">{{ $inquiry->business_type ?? '—' }}</td>
                        <td data-label="State">{{ $inquiry->stateRelation->name ?? '—' }}</td>
                    
                        <td data-label="City">{{ $inquiry->city ?? '—' }}</td>
                        <td data-label="Address">
                            <div style="max-width:160px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;"
                                 title="{{ $inquiry->address }}">
                                {{ $inquiry->address ?? '—' }}
                            </div>
                        </td>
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
                        <td data-label="Updated By ID">{{ $inquiry->updated_by_id ?? '—' }}</td>
                        <td data-label="Updated By Name">{{ $inquiry->updated_by_name ?? '—' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="13" style="text-align:center; padding:40px; color:var(--muted);">
                            No inquiries found matching the criteria.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- ── Pagination ─────────────────────────── --}}
        @if($inquiries->hasPages())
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
        @endif
    </div>
</div>
@endsection
