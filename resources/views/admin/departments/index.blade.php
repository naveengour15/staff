@extends('layouts.admin')

@section('title', 'Departments')
@section('page-title', 'Department Management')
@section('page-sub', 'Manage organizational departments')

@section('content')
    @php
        $routePrefix = request()->routeIs('staff.*') ? 'staff' : 'admin';
    @endphp
    <style>
        @media (max-width: 991px) {
            .card-02{
                background: transparent;
                box-shadow: none;
            }

            .card-02 .card-hdr{
                padding: 14px 0px;
                border-bottom: none;
            }

            .card-02 .card-body {
                padding: 0px;
            }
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
                display: flex;
                text-align: end;
            }

            .web-inquery-search-filter-box{
                justify-content:end !important;
            }
        }
.web-inquery-search-filter-box{
    display:flex;
    align-items:flex-end;
    justify-content:space-between;
    gap:15px;
    flex-wrap:wrap;
}

.web-inquiry-search-box{
    flex:1;
    display:grid;
    grid-template-columns: repeat(2, minmax(220px, 1fr));
    gap:15px;
}

.web-inquery-filter-btn{
    display:flex;
    gap:10px;
    align-items:flex-end;
}

.web-inquery-filter-btn .btn{
    height:42px;
    min-width:110px;
    justify-content:center;
}

.performance-card .field label{
    margin-bottom:6px;
    display:block;
    font-size:12px;
    font-weight:600;
    text-transform:uppercase;
    color:#6b7280;
}

.performance-card input,
.performance-card select{
    width:100%;
    height:38px;
    border:1px solid #d1d5db;
    border-radius:8px;
    padding:0 12px;
}

@media(max-width:768px){

    .web-inquery-search-filter-box{
        flex-direction:column;
        align-items:stretch;
    }

    .web-inquiry-search-box{
        grid-template-columns:1fr;
    }

    .web-inquery-filter-btn{
        width:100%;
    }

    .web-inquery-filter-btn .btn{
        flex:1;
    }
}
    </style>
    <div class="page-hdr">
        <div class="page-hdr-left">
            <h1>Department Management</h1>
            <p>Manage company departments and organizational structure</p>
        </div>
        <div style="display:flex; flex-wrap:wrap; gap:10px;">
            <form method="POST" action="{{ route($routePrefix . '.departments.sync-counts') }}" style="display:inline;">
                @csrf
                <button type="submit" class="btn btn-outline">🔄 Sync Employee Counts</button>
            </form>

            @if (\App\Helpers\PermissionHelper::checkPermission('departments', 'add'))
                <a href="{{ route($routePrefix . '.departments.create') }}" class="btn btn-yellow">+ Add Department</a>
            @endif
        </div>
    </div>

    {{-- ── Filter Card ──────────────────────────────── --}}
    <div class="performance-card" style="margin-bottom: 25px; border-radius:12px;  padding: 20px; background: var(--w);
        box-shadow: var(--shadow);">
        <form method="GET" action="{{ route('admin.departments.index') }}">
            <div class="web-inquery-search-filter-box">
                <div class="form-grid web-inquiry-search-box" style="align-items: flex-end;">
                    <div class="field">
                        <label class="lbl">Search</label>
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Search Name,Code,Head name....">
                    </div>

                    <div class="field">
                      <label class="lbl">Status</label>
                      <select name="status">
                        <option value="">All Status</option>
                        <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>
                            Active
                        </option>
                        <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>
                            Inactive
                        </option>
                    </select>
                    </div>

                   
                </div>
                <div class="web-inquery-filter-btn">
                    <button type="submit" class="btn btn-primary" style="width: 100%; height: 39px; white-space:nowrap; justify-content: center;">
                        Filter
                    </button>
                    <a href="{{ route('admin.departments.index') }}" class="btn btn-outline"
                        style="width: 100%; height: 39px;  white-space:nowrap; justify-content: center;">
                        🧹 Reset
                    </a>
                </div>
            </div>
        </form>
    </div>
    <div class="card card-02">
        <div class="card-hdr">
            <span class="card-hdr-title">Departments ({{ $departments->total() }})</span>
        </div>
        <div class="card-body">
            <div class="tbl-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Department Name</th>
                            <th>Code</th>
                            <th>Department Head</th>
                            <th>Employees</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($departments as $dept)
                            <tr>
                                <td>
                                    <div style="font-weight:600;">{{ $dept->name }}</div>
                                    @if ($dept->description)
                                        <div style="font-size:11px;color:var(--muted);margin-top:2px;">
                                            {{ Str::limit($dept->description, 60) }}</div>
                                    @endif
                                </td>
                                <td data-label="Code"><code
                                        style="font-size:11px;background:var(--g1);padding:2px 6px;border-radius:4px;">{{ $dept->code ?? 'N/A' }}</code>
                                </td>
                                <td data-label="Department Head" class="head-dep">
                                    <div class="head-name">
                                        {{ $dept->head_name ?? '—' }}
                                    </div>
                                </td>
                                <td data-label="Employees">
                                    <span class="badge badge-blue">{{ $dept->active_employees_count }}</span>
                                </td>
                                <td data-label="Status">
                                    @if ($dept->is_active)
                                        <span class="badge badge-green">✅ Active</span>
                                    @else
                                        <span class="badge badge-gray">❌ Inactive</span>
                                    @endif
                                </td>
                                <td data-label="Actions">
                                    <div style="display:flex;gap:6px; white-space:nowrap;">
                                        @if (\App\Helpers\PermissionHelper::checkPermission('employees', 'view'))
                                            <a href="{{ route($routePrefix . '.employees.index', ['department' => $dept->name]) }}"
                                                class="btn btn-outline btn-xs">👥 View Employees</a>
                                        @endif

                                        @if (\App\Helpers\PermissionHelper::checkPermission('departments', 'edit'))
                                            <a href="{{ route($routePrefix . '.departments.edit', $dept) }}"
                                                class="btn btn-outline btn-xs">✏️ Edit</a>
                                        @endif

                                        @if (\App\Helpers\PermissionHelper::checkPermission('departments', 'delete'))
                                            <form method="POST"
                                                action="{{ route($routePrefix . '.departments.destroy', $dept) }}"
                                                style="display:inline;"
                                                onsubmit="return confirm('Are you sure you want to delete this department?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-xs">🗑️ Delete</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="text-align:center;padding:40px;color:var(--muted);">
                                    No departments found. Click "Add Department" to create one.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div style="margin-top:18px;">
                {{ $departments->links() }}
            </div>
        </div>
    </div>
@endsection
