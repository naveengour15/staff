@extends('layouts.super_admin')
@section('title', 'Manage Leads')
@section('page-title', 'Leads')
@section('page-sub', 'All Records')
<link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}">
@section('content')
    @php $routePrefix = 'superadmin'; @endphp

    <style>
        /* :root {
        --y:#F5C400;--yd:#C49A00;--yl:#FFFADC;--k:#0A0A0A;--k2:#141414;--w:#FFFFFF;
        --g1:#F5F4F0;--g2:#ECEAE3;--text:#1A1A1A;--muted:#7A7672;--border:#E0DDD5;
        --green:#1A9E5C;--greenl:#E6F7EE;--greend:#127240;--red:#D93B3B;--redl:#FDEAEA;
        --redd:#A02020;--blue:#2B5CE6;--bluel:#EBF0FF;--orange:#E07A00;--orangel:#FFF3E0;
        --radius:12px;--shadow:0 2px 14px rgba(0,0,0,.06);
    } */
        .stat-row {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 12px;
            margin-bottom: 20px;
        }

        .stat-card {
            background: var(--white);
            border-radius: var(--radius);
            padding: 16px 18px;
            box-shadow: var(--shadow);
            border-bottom: 3px solid var(--gray-02);
        }

        .stat-card.y {
            border-bottom-color: var(--yellow);
        }

        .stat-card.g {
            border-bottom-color: var(--green-01);
        }

        .stat-card.r {
            border-bottom-color: var(--red-01);
        }

        .stat-card.b {
            border-bottom-color: var(--blue-01);
        }

        .stat-card.o {
            border-bottom-color: var(--orange-01);
        }

        .stat-label {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .7px;
            color: var(--muted-01);
            margin-bottom: 6px;
        }

        .stat-val {
            font-family: 'Syne', sans-serif;
            font-size: 28px;
            font-weight: 800;
            line-height: 1;
        }

        .stat-sub {
            font-size: 10.5px;
            color: var(--muted-01);
            margin-top: 5px;
        }

        .card {
            background: var(--white);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            overflow: hidden;
            margin-bottom: 16px;
        }

        .card-hdr {
            padding: 13px 18px;
            border-bottom: 1px solid var(--border-01);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
        }

        .card-hdr-title {
            font-family: 'Syne', sans-serif;
            font-size: 13px;
            font-weight: 700;
        }

        .card-body {
            padding: 18px;
        }

        .leads-filter-box {
            display: flex;
            align-items: flex-end;
            gap: 10px;
        }

        .leads-filter-wrapper {
            width: 100%;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
            align-items: flex-end;
        }

        .field {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        label.lbl {
            font-size: 10.5px;
            font-weight: 700;
            color: var(--muted-01);
            text-transform: uppercase;
            letter-spacing: .4px;
        }

        input,
        select,
        textarea {
            border: 1.5px solid var(--border-01);
            border-radius: 7px;
            padding: 8px 11px;
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            background: var(--gray-01);
            color: var(--text-01);
            outline: none;
            transition: all .15s;
            width: 100%;
        }

        input:focus,
        select:focus {
            border-color: var(--yellow-01);
            background: var(--white);
            box-shadow: 0 0 0 3px rgba(245, 196, 0, .1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12.5px;
        }

        thead th {
            background: var(--black);
            color: var(--yellow);
            font-family: 'Syne', sans-serif;
            font-size: 9.5px;
            font-weight: 700;
            letter-spacing: .7px;
            text-transform: uppercase;
            padding: 9px 14px;
            text-align: left;
            white-space: nowrap;
        }

        tbody tr {
            border-bottom: 1px solid var(--border-01);
            transition: background .1s;
        }

        tbody tr:hover {
            background: #fafaf7;
        }

        tbody td {
            padding: 10px 14px;
            vertical-align: middle;
        }

        .tbl-wrap {
            overflow-x: auto;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            padding: 2px 8px;
            border-radius: 20px;
            font-size: 10.5px;
            font-weight: 700;
            white-space: nowrap;
        }

        .badge-new {
            background: #e0f2fe;
            color: #0369a1;
        }

        .badge-contacted {
            background: var(--blue-02);
            color: var(--blue-01);
        }

        .badge-interested {
            background: var(--yl);
            color: var(--yellow-01);
        }

        .badge-converted {
            background: var(--green-02);
            color: var(--green-03);
        }

        .badge-rejected {
            background: var(--red-02);
            color: var(--red-03);
        }

        .status-select {
            width: 110px;
            font-size: 11.5px;
            padding: 4px 8px;
            border-radius: 6px;
            border: 1.5px solid var(--border-01);
            background: var(--gray-01);
            cursor: pointer;
        }

        /* .btn{display:inline-flex;align-items:center;gap:5px;padding:9px 18px;border-radius:7px;font-size:12.5px;font-weight:600;border:none;cursor:pointer;text-decoration:none;transition:opacity .15s;} */
        .btn:hover {
            opacity: .85;
        }

        .btn-yellow {
            background: var(--yellow);
            color: var(--black);
        }

        .btn-green {
            background: var(--green-02);
            color: var(--green-03);
            border: 1px solid #b8ebd2;
        }

        .btn-red {
            background: var(--red-02);
            color: var(--red-03);
            border: 1px solid #f5c0c0;
        }

        .btn-outline {
            background: transparent;
            color: var(--text-01);
            border: 1.5px solid var(--border-01);
        }

        .btn-blue {
            background: var(--blue-02);
            color: var(--blue-01);
            border: 1px solid #c0d4ff;
        }

        /* .btn-sm{padding:5px 11px;font-size:11.5px;} */
        .pagination-container {
            display: flex;
            gap: 5px;
            justify-content: center;
            padding: 14px;
        }

        .page-link {
            padding: 5px 11px;
            border-radius: 6px;
            border: 1.5px solid var(--border-01);
            font-size: 12px;
            font-weight: 600;
            color: var(--text-01);
            text-decoration: none;
            cursor: pointer;
            background: var(--white);
        }

        .page-link.active {
            background: var(--black);
            color: var(--yellow);
            border-color: var(--black);
        }

        .page-link.disabled {
            opacity: .4;
            cursor: not-allowed;
        }

        #toast {
            position: fixed;
            bottom: 24px;
            right: 24px;
            background: var(--black);
            color: var(--white);
            padding: 12px 18px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 500;
            z-index: 999;
            transform: translateY(80px);
            opacity: 0;
            transition: all .3s;
            max-width: 320px;
            border-left: 4px solid var(--yellow);
        }

        #toast.show {
            transform: translateY(0);
            opacity: 1;
        }

        #toast.ok {
            border-left-color: var(--green-01);
        }

        #toast.err {
            border-left-color: var(--red-01);
        }

        .modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, .5);
            z-index: 200;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
            backdrop-filter: blur(2px);
        }

        .modal-overlay.open {
            display: flex;
        }

        .modal {
            background: var(--white);
            border-radius: 14px;
            width: 100%;
            max-width: 520px;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 20px 60px rgba(0, 0, 0, .25);
        }

        .modal-hdr {
            background: var(--black);
            padding: 16px 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-radius: 14px 14px 0 0;
        }

        .modal-hdr h3 {
            font-family: 'Syne', sans-serif;
            font-size: 14px;
            font-weight: 700;
            color: var(--white);
        }

        .modal-close {
            color: rgba(255, 255, 255, .4);
            cursor: pointer;
            font-size: 18px;
            line-height: 1;
            background: none;
            border: none;
        }

        .modal-body {
            padding: 22px;
        }

        .modal-footer {
            padding: 14px 22px;
            border-top: 1px solid var(--border-01);
            display: flex;
            gap: 8px;
            justify-content: flex-end;
        }

        .drop-zone {
            border: 2px dashed #c7d2fe;
            border-radius: 12px;
            padding: 2rem;
            text-align: center;
            cursor: pointer;
            transition: all .2s;
            background: #f8f9ff;
        }

        .drop-zone:hover {
            background: #eef0ff;
            border-color: var(--blue-01);
        }

        .alert-info-box {
            display: flex;
            align-items: center;
            gap: 10px;
            background: var(--blue-02);
            border: 1px solid #c0d4ff;
            border-radius: 8px;
            padding: 10px 14px;
            font-size: 12.5px;
            color: var(--blue-01);
            margin-bottom: 14px;
        }

        .alert-success-box {
            background: var(--green-02);
            border: 1px solid #b8ebd2;
            border-radius: 8px;
            padding: 10px 14px;
            font-size: 12.5px;
            color: var(--green-03);
        }

        .alert-danger-box {
            background: var(--red-02);
            border: 1px solid #f5c0c0;
            border-radius: 8px;
            padding: 10px 14px;
            font-size: 12.5px;
            color: var(--red-03);
        }

        .leads-table-box {
            overflow-x: auto;
        }

        .leads-table-wrapper {
            min-width: 1200px;
        }

        @media(max-width:1199px) {
            .stat-row {
                grid-template-columns: repeat(3, 1fr);
            }

            .form-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media(max-width:991px) {
            .leads-filter-box {
                flex-direction: column;
            }

            .leads-filter-wrapper {
                grid-template-columns: repeat(2, 1fr);
            }



            .leads-table-box {
                overflow-x: visible;
            }

            .leads-table-wrapper {
                min-width: 100%;
            }

            .leads-table-wrapper,
            .leads-table-wrapper thead,
            .leads-table-wrapper tbody,
            .leads-table-wrapper tr,
            .leads-table-wrapper td {
                display: block;
                width: 100%;
            }

            .leads-table-wrapper thead {
                display: none;
            }

            .leads-table-wrapper tr {
                border: 1px solid #ddd;
                border-radius: 12px;
                padding: 15px;
                margin-bottom: 15px;
                background: #fff;
            }

            .leads-table-wrapper td {
                display: flex;
                justify-content: space-between;
                align-items: flex-start;
                gap: 15px;
                padding: 8px 0;
                border: none;
                text-align: right;
                word-break: break-word;
            }

            .leads-table-wrapper td::before {
                content: attr(data-label);
                font-weight: 600;
                min-width: 110px;
                text-align: left;
                color: #333;
            }

            .leads-table-wrapper td>* {
                max-width: calc(100% - 120px);
            }

            .leads-table-wrapper select {
                width: auto;
                max-width: 160px;
            }
        }

        @media(max-width:767px) {
            .stat-row {
                grid-template-columns: repeat(2, 1fr);
            }

            .form-grid {
                grid-template-columns: repeat(1, 1fr);
            }
        }

        @media(max-width:575px) {
            .leads-filter-wrapper {
                grid-template-columns: repeat(1, 1fr);
            }

            .leads-filter-btn {
                width: 100%;
            }

            .leads-filter-btn .btn {
                width: 50%;
            }
        }
    </style>

    {{-- Stats Row --}}
    <div class="stat-row">
        <div class="stat-card y">
            <div class="stat-label">Total Leads</div>
            <div class="stat-val">{{ number_format($stats->total ?? 0) }}</div>
            <div class="stat-sub">All time</div>
        </div>
        <div class="stat-card b">
            <div class="stat-label">New</div>
            <div class="stat-val" style="color:var(--blue-01)">{{ number_format($stats->new_count ?? 0) }}</div>
            <div class="stat-sub">Awaiting contact</div>
        </div>
        <div class="stat-card o">
            <div class="stat-label">Contacted</div>
            <div class="stat-val" style="color:var(--orange-01)">{{ number_format($stats->contacted ?? 0) }}</div>
            <div class="stat-sub">In follow-up</div>
        </div>
        <div class="stat-card g">
            <div class="stat-label">Converted</div>
            <div class="stat-val" style="color:var(--green-01)">{{ number_format($stats->converted ?? 0) }}</div>
            <div class="stat-sub">Closed won</div>
        </div>
        <div class="stat-card r">
            <div class="stat-label">Rejected</div>
            <div class="stat-val" style="color:var(--red-01)">{{ number_format($stats->rejected ?? 0) }}</div>
            <div class="stat-sub">Closed lost</div>
        </div>
    </div>

    {{-- Filter Card --}}
    <div class="card" style="margin-bottom:16px;">
        <div class="card-body" style="padding:14px 18px;">
            <form method="GET" action="{{ route('superadmin.leads.index') }}" id="filterForm">
                <div class="leads-filter-box">
                    <div class="leads-filter-wrapper">
                        <div class="field">
                            <label class="lbl">Search</label>
                            <input type="text" name="q" placeholder="Business, email, phone…"
                                value="{{ request('q') }}">
                        </div>
                        <div class="field">
                            <label class="lbl">Status</label>
                            <select name="status">
                                <option value="">All Status</option>
                                @foreach (['new', 'contacted', 'interested', 'converted', 'rejected'] as $s)
                                    <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>
                                        {{ ucfirst($s) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="field">
                            <label class="lbl">City</label>
                            <input type="text" name="city" placeholder="City filter" value="{{ request('city') }}">
                        </div>
                        <div class="field">
                            <label class="lbl">Source</label>
                            <select name="source">
                                <option value="">All Sources</option>
                                <option value="XL Import" {{ request('source') === 'XL Import' ? 'selected' : '' }}>XL
                                    Import</option>
                                <option value="Scraper" {{ request('source') === 'Scraper' ? 'selected' : '' }}>Scraper
                                </option>
                                <option value="Manual" {{ request('source') === 'Manual' ? 'selected' : '' }}>Manual
                                </option>
                            </select>
                        </div>
                    </div>
                    <div class="leads-filter-btn" style="display:flex;gap:8px;">
                        <button type="submit" class="btn btn-primary"
                            style="flex:1; white-space:nowrap; justify-content:center;">🔍 Filter</button>
                        <a href="{{ route('superadmin.leads.index') }}" class="btn btn-outline"
                            style="flex:1; white-space:nowrap; justify-content:center;">🧹 Clear</a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Table Card --}}
    <div class="card card-02">
        <div class="card-hdr">
            <div class="card-hdr-title">📋 Leads &nbsp;<span
                    style="font-weight:400;color:var(--muted-01);font-size:12px;">{{ number_format($total) }} found</span>
            </div>
            <div style="display:flex;gap:8px;flex-wrap:wrap;">
                <button class="btn btn-primary btn-sm" onclick="openLeadModal()">+ Add Lead</button>
                <button class="btn btn-green btn-sm" onclick="exportCSV()">⬇ Export CSV</button>
                <button class="btn btn-blue btn-sm" onclick="document.getElementById('importModal').classList.add('open')">⬆
                    Import XL</button>
            </div>
        </div>

        <div class="tbl-wrap leads-table-box">
            <table id="leadsTable" class="leads-table-wrapper">
                <thead>
                    <tr>
                        <th><input type="checkbox" id="selectAll" style="width:auto;"></th>
                        <th>Business</th>
                        <th>Contact</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th>City</th>
                        <th>Category</th>
                        <th>Website</th>
                        <th>Source</th>
                        <th>Type</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($leads as $l)
                        <tr id="row-{{ $l->id }}">
                            <td data-label="Select"><input type="checkbox" class="lead-check" value="{{ $l->id }}"
                                    style="width:auto;"></td>
                            <td data-label="Business">
                                <div style="font-weight:600;">{{ $l->business_name ?: '—' }}</div>
                                @if ($l->address)
                                    <div style="font-size:11px;color:var(--muted-01);max-width:160px;overflow:hidden;white-space:nowrap;text-overflow:ellipsis;"
                                        title="{{ $l->address }}">{{ $l->address }}</div>
                                @endif
                            </td>
                            <td data-label="Contact">{{ $l->contact_name ?: '—' }}</td>
                            <td data-label="Phone"><strong>{{ $l->phone ?: '—' }}</strong></td>
                            <td data-label="Email" style="font-size:11.5px;">{{ $l->email ?: '—' }}</td>
                            <td data-label="City">{{ $l->city ?: '—' }}</td>
                            <td data-label="Category" style="font-size:11px;">{{ $l->category ?: '—' }}</td>
                            <td data-label="Website">
                                @if ($l->website)
                                    <a href="{{ Str::startsWith($l->website, 'http') ? $l->website : 'https://' . $l->website }}"
                                        target="_blank" style="font-size:11.5px;color:var(--blue-01);">↗
                                        {{ $l->website }}</a>
                                @else
                                    <span style="color:var(--muted-01);">—</span>
                                @endif
                            </td>
                            <td data-label="Source"><span
                                    style="font-size:11px;color:var(--muted-01);">{{ $l->source ?: '—' }}</span></td>
                            <td data-label="Type"><span
                                    style="font-size:11px; font-weight:600; text-transform:uppercase; color:var(--text-01);">{{ $l->leadtype ?: '—' }}</span>
                            </td>
                            <td data-label="Status">
                                <select class="status-select" data-id="{{ $l->id }}"
                                    onchange="updateStatus(this)">
                                    @foreach (['new', 'contacted', 'interested', 'converted', 'rejected'] as $s)
                                        <option value="{{ $s }}"
                                            {{ ($l->status ?? 'new') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}
                                        </option>
                                    @endforeach
                                </select>
                            </td>
                            <td data-label="Date" style="font-size:11.5px;color:var(--muted-01);">
                                {{ $l->created_at ? \Carbon\Carbon::parse($l->created_at)->format('d M Y') : '—' }}</td>
                            <td data-label="Action">
                                <div style="display:flex; gap:5px; flex-wrap:nowrap;">
                                    <button class="btn btn-blue btn-sm"
                                        onclick="openLeadModal({{ $l->id }}, {{ json_encode($l) }})">✏️</button>
                                    <button class="btn btn-red btn-sm"
                                        onclick="deleteLead({{ $l->id }})">🗑</button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="12" style="text-align:center;padding:40px;color:var(--muted-01);">
                                Koi lead nahi mili — filters change karo ya import/scrape karo.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination & Rows per page --}}
        <div
            style="display: flex; justify-content: space-between; align-items: center; padding: 14px; flex-wrap: wrap; gap: 10px;">
            <div class="per-page-selector">
                <select onchange="window.location.href=this.value"
                    style="width:auto; padding: 4px 8px; font-size: 12px; cursor: pointer;">
                    @foreach ([10, 25, 50, 100, 500, 1000, 2000] as $opt)
                        <option value="{{ request()->fullUrlWithQuery(['per_page' => $opt, 'page' => 1]) }}"
                            {{ $perPage == $opt ? 'selected' : '' }}>Show {{ $opt }} rows</option>
                    @endforeach
                </select>
            </div>

            @if ($pages > 1)
                <div class="pagination-container" style="padding: 0;">
                    @if ($page > 1)
                        <a href="{{ request()->fullUrlWithQuery(['page' => $page - 1]) }}" class="page-link">‹</a>
                    @else
                        <button class="page-link disabled" disabled>‹</button>
                    @endif

                    @for ($i = max(1, $page - 2); $i <= min($pages, $page + 2); $i++)
                        <a href="{{ request()->fullUrlWithQuery(['page' => $i]) }}"
                            class="page-link {{ $i == $page ? 'active' : '' }}">{{ $i }}</a>
                    @endfor

                    @if ($page < $pages)
                        <a href="{{ request()->fullUrlWithQuery(['page' => $page + 1]) }}" class="page-link">›</a>
                    @else
                        <button class="page-link disabled" disabled>›</button>
                    @endif
                </div>
            @endif
        </div>
    </div>

    {{-- Import Modal --}}
    <div class="modal-overlay" id="importModal">
        <div class="modal">
            <div class="modal-hdr">
                <h3>📥 Import Leads — Excel / CSV</h3>
                <button class="modal-close" onclick="closeImport()">✕</button>
            </div>
            <div class="modal-body">
                <div class="alert-info-box">
                    ℹ️ Pehle sample file download karo aur usi format mein data fill karo.
                    <a href="{{ route('superadmin.leads.sample') }}" class="btn btn-blue btn-sm"
                        style="margin-left:auto;white-space:nowrap;">⬇ Sample CSV</a>
                </div>

                <div class="drop-zone" id="dropZone" onclick="document.getElementById('xlFile').click()">
                    <div style="font-size:2rem;margin-bottom:8px;">☁</div>
                    <div style="font-weight:600;color:var(--blue-01);">Click karo ya file yahan drop karo</div>
                    <div style="color:var(--muted-01);font-size:12px;margin-top:4px;">CSV ya XLSX • Max 5 MB</div>
                    <div id="fileName" style="margin-top:8px;font-size:12px;color:var(--green-01);font-weight:600;">
                    </div>
                </div>
                <input type="file" id="xlFile" accept=".csv,.xlsx" style="display:none;">

                <div style="margin-top: 15px;">
                    <label
                        style="font-size: 11.5px; font-weight: 700; color: var(--muted-01); text-transform: uppercase; margin-bottom: 6px; display: block;">Lead
                        Type (for all imported leads)</label>
                    <select id="importLeadType"
                        style="width: 100%; border: 1.5px solid var(--border-01); border-radius: 7px; padding: 10px 12px; background: var(--gray-01); color: var(--text-01); outline: none;">
                        @foreach ($types ?? ['customer' => 'Customer', 'retailer' => 'Retailer', 'other' => 'Other'] as $k => $v)
                            <option value="{{ $k }}" {{ $k == 'other' ? 'selected' : '' }}>
                                {{ $v }}</option>
                        @endforeach
                    </select>
                </div>

                <div id="importStatus"
                    style="display:none;margin-top:14px;display:none;align-items:center;gap:8px;color:var(--blue-01);font-size:13px;">
                    <span>⏳ Import ho raha hai…</span>
                </div>
                <div id="importResult" style="display:none;margin-top:14px;"></div>
                <div id="importError" style="display:none;margin-top:14px;"></div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-outline btn-sm" onclick="closeImport()">Cancel</button>
                <button class="btn btn-yellow btn-sm" id="importBtn" onclick="doImport()">⬆ Import Karo</button>
            </div>
        </div>
    </div>

    {{-- Add/Edit Lead Modal --}}
    <div class="modal-overlay" id="leadModal">
        <div class="modal">
            <div class="modal-hdr">
                <h3 id="leadModalTitle">➕ Add Lead</h3>
                <button class="modal-close" onclick="closeLeadModal()">✕</button>
            </div>
            <form id="leadForm" onsubmit="saveLead(event)">
                <input type="hidden" id="lead_id">
                <div class="modal-body" style="display:grid; grid-template-columns: 1fr 1fr; gap: 14px;">
                    <div class="field">
                        <label class="lbl">Business Name</label>
                        <input type="text" id="business_name" required>
                    </div>
                    <div class="field">
                        <label class="lbl">Contact Name</label>
                        <input type="text" id="contact_name">
                    </div>
                    <div class="field">
                        <label class="lbl">Phone</label>
                        <input type="text" id="phone" required>
                    </div>
                    <div class="field">
                        <label class="lbl">Email</label>
                        <input type="email" id="email">
                    </div>
                    <div class="field">
                        <label class="lbl">City</label>
                        <input type="text" id="lead_city">
                    </div>
                    <div class="field">
                        <label class="lbl">Category</label>
                        <input type="text" id="category">
                    </div>
                    <div class="field" style="grid-column: span 2;">
                        <label class="lbl">Website</label>
                        <input type="text" id="website">
                    </div>
                    <div class="field">
                        <label class="lbl">Source</label>
                        <input type="text" id="lead_source" value="Manual">
                    </div>
                    <div class="field">
                        <label class="lbl">Lead Type</label>
                        <select id="leadtype">
                            <option value="customer">Customer</option>
                            <option value="retailer">Retailer</option>
                            <option value="other" selected>Other</option>
                        </select>
                    </div>
                    <div class="field" style="grid-column: span 2;">
                        <label class="lbl">Status</label>
                        <select id="lead_status">
                            <option value="new">New</option>
                            <option value="contacted">Contacted</option>
                            <option value="interested">Interested</option>
                            <option value="converted">Converted</option>
                            <option value="rejected">Rejected</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline btn-sm" onclick="closeLeadModal()">Cancel</button>
                    <button type="submit" class="btn btn-primary btn-sm" id="saveLeadBtn">💾 Save Lead</button>
                </div>
            </form>
        </div>
    </div>

    <div id="toast"></div>

    <script>
        // ── Select All ────────────────────────────────────────────────────────────────
        document.getElementById('selectAll').addEventListener('change', function() {
            document.querySelectorAll('.lead-check').forEach(c => c.checked = this.checked);
        });

        // ── Status Badge colour (optional visual) ────────────────────────────────────
        function applyStatusColor(sel) {
            const colors = {
                new: '#e0f2fe',
                contacted: '#eff6ff',
                interested: '#fffadc',
                converted: '#e6f7ee',
                rejected: '#fdeaea'
            };
            sel.style.background = colors[sel.value] || '';
        }
        document.querySelectorAll('.status-select').forEach(applyStatusColor);

        // ── Update Status AJAX ────────────────────────────────────────────────────────
        async function updateStatus(sel) {
            applyStatusColor(sel);
            const fd = new FormData();
            fd.append('_token', '{{ csrf_token() }}');
            fd.append('status', sel.value);
            try {
                const r = await fetch('{{ route('superadmin.leads.updateStatus', ':id') }}'.replace(':id', sel.dataset
                    .id), {
                    method: 'POST',
                    body: fd
                });
                const d = await r.json();
                if (d.success) toast('Status updated ✓', 'ok');
                else toast('Update failed', 'err');
            } catch (e) {
                toast('Error: ' + e.message, 'err');
            }
        }

        // ── Lead Add/Edit Modal ───────────────────────────────────────────────────────
        function openLeadModal(id = null, data = null) {
            const modal = document.getElementById('leadModal');
            const form = document.getElementById('leadForm');
            form.reset();
            document.getElementById('lead_id').value = id || '';
            document.getElementById('leadModalTitle').innerText = id ? '✏️ Edit Lead' : '➕ Add Lead';

            if (data) {
                document.getElementById('business_name').value = data.business_name || '';
                document.getElementById('contact_name').value = data.contact_name || '';
                document.getElementById('phone').value = data.phone || '';
                document.getElementById('email').value = data.email || '';
                document.getElementById('lead_city').value = data.city || '';
                document.getElementById('category').value = data.category || '';
                document.getElementById('website').value = data.website || '';
                document.getElementById('lead_source').value = data.source || 'Manual';
                document.getElementById('leadtype').value = data.leadtype || 'other';
                document.getElementById('lead_status').value = data.status || 'new';
            } else {
                document.getElementById('lead_source').value = 'Manual';
                document.getElementById('leadtype').value = 'other';
                document.getElementById('lead_status').value = 'new';
            }

            modal.classList.add('open');
        }

        function closeLeadModal() {
            document.getElementById('leadModal').classList.remove('open');
        }

        async function saveLead(e) {
            e.preventDefault();
            const id = document.getElementById('lead_id').value;
            const btn = document.getElementById('saveLeadBtn');
            btn.disabled = true;
            btn.innerText = 'Saving...';

            const payload = {
                _token: '{{ csrf_token() }}',
                business_name: document.getElementById('business_name').value,
                contact_name: document.getElementById('contact_name').value,
                phone: document.getElementById('phone').value,
                email: document.getElementById('email').value,
                city: document.getElementById('lead_city').value,
                category: document.getElementById('category').value,
                website: document.getElementById('website').value,
                source: document.getElementById('lead_source').value,
                leadtype: document.getElementById('leadtype').value,
                status: document.getElementById('lead_status').value
            };

            let url = '{{ route('superadmin.leads.store') }}';
            if (id) {
                url = '{{ route('superadmin.leads.update', ':id') }}'.replace(':id', id);
                payload._method = 'PUT';
            }

            try {
                const response = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(payload)
                });

                const data = await response.json();
                if (data.success) {
                    toast('Lead saved successfully ✓', 'ok');
                    closeLeadModal();
                    setTimeout(() => location.reload(), 1500);
                } else {
                    toast('Failed to save lead', 'err');
                }
            } catch (err) {
                toast('Error: ' + err.message, 'err');
            } finally {
                btn.disabled = false;
                btn.innerText = '💾 Save Lead';
            }
        }

        // ── Delete ────────────────────────────────────────────────────────────────────
        async function deleteLead(id) {
            if (!confirm('Ye lead delete karna chahte ho?')) return;
            const fd = new FormData();
            fd.append('_token', '{{ csrf_token() }}');
            fd.append('_method', 'DELETE');
            try {
                const r = await fetch('{{ route('superadmin.leads.destroy', ':id') }}'.replace(':id', id), {
                    method: 'POST',
                    body: fd
                });
                const d = await r.json();
                if (d.success) {
                    document.getElementById('row-' + id).remove();
                    toast('Lead deleted', 'ok');
                } else toast('Delete failed', 'err');
            } catch (e) {
                toast('Error: ' + e.message, 'err');
            }
        }

        // ── Export CSV ────────────────────────────────────────────────────────────────
        function exportCSV() {
            const params = new URLSearchParams(new FormData(document.getElementById('filterForm')));
            window.location = '{{ route('superadmin.leads.export') }}?' + params.toString();
        }

        // ── Import Modal ──────────────────────────────────────────────────────────────
        function closeImport() {
            document.getElementById('importModal').classList.remove('open');
            document.getElementById('fileName').textContent = '';
            document.getElementById('importError').style.display = 'none';
            document.getElementById('importResult').style.display = 'none';
            document.getElementById('xlFile').value = '';
            document.getElementById('xlFile')._file = null;
        }

        const dropZone = document.getElementById('dropZone');
        const xlFile = document.getElementById('xlFile');

        dropZone.addEventListener('dragover', e => {
            e.preventDefault();
            dropZone.style.background = '#eef0ff';
        });
        dropZone.addEventListener('dragleave', () => {
            dropZone.style.background = '#f8f9ff';
        });
        dropZone.addEventListener('drop', e => {
            e.preventDefault();
            dropZone.style.background = '#f8f9ff';
            const f = e.dataTransfer.files[0];
            if (f) setFile(f);
        });
        xlFile.addEventListener('change', () => {
            if (xlFile.files[0]) setFile(xlFile.files[0]);
        });

        function setFile(f) {
            xlFile._file = f;
            document.getElementById('fileName').textContent = '✓ ' + f.name + ' (' + (f.size / 1024).toFixed(1) + ' KB)';
            document.getElementById('importError').style.display = 'none';
            document.getElementById('importResult').style.display = 'none';
        }

        async function doImport() {
            const file = xlFile.files[0] || xlFile._file;
            if (!file) {
                showImportErr('Pehle file select karo.');
                return;
            }
            const btn = document.getElementById('importBtn');
            btn.disabled = true;
            document.getElementById('importStatus').style.display = 'flex';
            document.getElementById('importStatus').innerHTML = `<span>⏳ File upload & read start ho raha hai…</span>`;
            document.getElementById('importError').style.display = 'none';
            document.getElementById('importResult').style.display = 'none';

            const fd = new FormData();
            const importId = Date.now();
            fd.append('_token', '{{ csrf_token() }}');
            fd.append('xl_file', file);
            fd.append('leadtype', document.getElementById('importLeadType').value);
            fd.append('import_id', importId);

            // Progress polling
            let pollInterval = setInterval(async () => {
                try {
                    let res = await fetch(
                    `{{ route('superadmin.leads.import.progress') }}?id=${importId}`);
                    let d = await res.json();
                    if (d && d.total > 0) {
                        document.getElementById('importStatus').innerHTML =
                            `<span>⏳ Uploading... <b>${d.imported}</b> leads done out of <b>${d.total}</b></span>`;
                    } else {
                        document.getElementById('importStatus').innerHTML =
                            `<span>⏳ File upload/read ho rahi hai… Please wait</span>`;
                    }
                } catch (e) {}
            }, 1000);

            try {
                const r = await fetch('{{ route('superadmin.leads.import') }}', {
                    method: 'POST',
                    body: fd
                });
                clearInterval(pollInterval);

                const d = await r.json();
                if (d.error) {
                    showImportErr(d.error);
                } else {
                    const res = document.getElementById('importResult');
                    res.innerHTML =
                        `<div class="alert-success-box">✅ <strong>${d.imported}</strong> leads imported, <strong>${d.skipped}</strong> duplicate/empty skip kiye (Total rows: ${d.total})</div>`;
                    res.style.display = 'block';
                    toast(d.imported + ' leads imported!', 'ok');
                    setTimeout(() => location.reload(), 2000);
                }
            } catch (ex) {
                clearInterval(pollInterval);
                showImportErr('Upload error: ' + ex.message);
            } finally {
                clearInterval(pollInterval);
                btn.disabled = false;
                document.getElementById('importStatus').style.display = 'none';
            }
        }

        function showImportErr(msg) {
            const el = document.getElementById('importError');
            el.innerHTML = '<div class="alert-danger-box">❌ ' + msg + '</div>';
            el.style.display = 'block';
        }

        // ── Toast ─────────────────────────────────────────────────────────────────────
        function toast(msg, type = '') {
            const t = document.getElementById('toast');
            t.textContent = msg;
            t.className = 'show ' + type;
            setTimeout(() => t.className = '', 3000);
        }
    </script>
@endsection
