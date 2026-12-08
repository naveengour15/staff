@extends('layouts.admin')

@section('title', 'Role Management')
@section('page-title', 'Roles Management')
@section('page-sub', 'Manage user roles and permissions')
<link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}">
@section('content')
    <style>
        .alert-strip {
            display: inline-block;
        }

        .employee-filter-info {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            /* 5 equal parts */
            gap: 12px;
            align-items: center;
            margin-bottom: 20px;
        }

        /* search box styling */
        .search-box {
            display: flex;
            align-items: center;
            gap: 8px;
            background: white;
            border: 1.5px solid var(--border);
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

        /* select + buttons full width */
        .employee-filter-info select,
        .employee-filter-info button,
        .employee-filter-info a {
            width: 100%;
            height: 38px;
            justify-content: center;
        }

        .download-sample-box {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }

        .download-sample-box .btn {
            width: auto;
        }

        /* .download-sample-box a{
              width: auto;
            } */
        @media (max-width: 991px) {
            .tbl-wrap td:first-child {
                justify-content: flex-start;
                border-bottom: none;
                padding-bottom: 4px;
            }

            .tbl-wrap td:first-child::before {
                display: none;
                /* Role Name label chhupao */
            }

            /* Table structure tod do */
            .tbl-wrap table,
            .tbl-wrap thead,
            .tbl-wrap tbody,
            .tbl-wrap tr,
            .tbl-wrap th,
            .tbl-wrap td {
                display: block;
                width: 100%;
            }

            /* Header chhupa do */
            .tbl-wrap thead tr {
                position: absolute;
                top: -9999px;
                left: -9999px;
            }

            /* Har row = ek card */
            .tbl-wrap tbody tr {
                background: var(--w, #fff);
                border: 1.5px solid var(--border, #E0DDD5);
                border-radius: 12px;
                padding: 14px 16px;
                margin-bottom: 12px;
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
            }

            /* Har cell ke aage label lagao */
            .tbl-wrap td {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 10px;
                padding: 7px 0;
                border: none;
                border-bottom: 1px solid var(--border, #E0DDD5);
                font-size: 13px;
            }

            .tbl-wrap td:last-child {
                border-bottom: none;
                padding-bottom: 0;
            }

            .tbl-wrap td:first-child {
                padding-top: 0;
            }

            /* data-label se label show karo */
            .tbl-wrap td::before {
                content: attr(data-label);
                font-size: 10px;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: 0.5px;
                color: var(--muted, #7A7672);
                white-space: nowrap;
                flex-shrink: 0;
            }

            /* Action buttons wrap */
            .tbl-wrap td:last-child {
                flex-wrap: wrap;
                justify-content: flex-end;
            }
        }

        @media(max-width:991px) {
            .employee-filter-info {
                grid-template-columns: repeat(3, 1fr);
            }

            @media(max-width:575px) {
                .employee-filter-info {
                    grid-template-columns: repeat(1, 1fr);
                }

                .form-grid {
                    grid-template-columns: 1fr;
                }
            }

        }
    </style>

    <div class="page-hdr">
        <div class="page-hdr-left">
            <h1>Roles Management</h1>
            <p>Create and manage user roles with specific permissions</p>
        </div>
      
         <a href="{{ route('admin.roles.create') }}" class="btn btn-primary">+ Create Role</a>
       
    </div>


    <!-- filter form start  -->
    {{-- Search & Filter --}}
    <form method="GET" action="{{ route('admin.roles.index') }}" class="employee-filter-box">
        <div class="employee-filter-info">
            <div
                style="display:flex;align-items:center;gap:8px;background:white;border:1.5px solid var(--border);border-radius:8px;padding:0px 12px;flex:1;;">
                <span style="color:var(--muted);">🔍</span>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name"
                    style="border:none;outline:none;background:transparent;font-size:13px;width:100%;">
            </div>
            <select name="department"
                style="border:1.5px solid var(--border);border-radius:8px;padding:8px 12px;font-size:13px;background:white;">
                <option value="">All Departments</option>
                @foreach ($departments as $dept)
                    <option value="{{ $dept }}" {{ request('department') === $dept ? 'selected' : '' }}>
                        {{ $dept }}</option>
                @endforeach
            </select>
            <select name="status"
                style="border:1.5px solid var(--border);border-radius:8px;padding:8px 12px;font-size:13px;background:white;">
                <option value="">All Status</option>
                <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Active</option>
                <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Inactive</option>

            </select>
            <button type="submit" class="btn btn-primary btn-sm">Filter</button>

            <a href="{{ route('admin.roles.index') }}" class="btn btn-outline btn-sm">
                Reset
            </a>
        </div>

    </form>

    <!--  filter form end -->

    <div class="card card-02">
        <div class="card-hdr">
            <span class="card-hdr-title">Roles ({{ $roles->total() }})</span>
        </div>
        <div class="card-body">
            <div class="tbl-wrap">
                <table class="rols-table">
                    <thead>
                        <tr>
                            <th>Role Name</th>
                            <th>Slug</th>
                            <th>Hierarchy</th>
                            <th>Permissions</th>
                            <!-- <th>Users</th> -->
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($roles as $role)
                            <tr>
                                <td>
                                    <div style="display:flex;align-items:center;gap:8px;">
                                        @if ($role->is_system)
                                            <span title="System Role">🔒</span>
                                        @endif
                                        <div>
                                            <div style="font-weight:600;">{{ $role->name }}</div>
                                            <small style="color:#666;">{{ Str::limit($role->description, 50) }}</small>
                                            <p style="color:#666;"> {{ $role->department->name ?? 'No Department' }}
                                            <p>
                                        </div>
                                    </div>
                                </td>
                                <td data-label="slug"><code style="font-size:11px;">{{ $role->slug }}</code></td>
                                <td data-label="Hierarchy">
                                    <span class="badge badge-blue">Level {{ $role->hierarchy_level }}</span>
                                </td>
                                <td data-label="Permissions">
                                    <span class="badge badge-green">{{ $role->permissions_count }} permissions</span>
                                </td>
                                <!-- <td>
                          <span class="badge badge-purple">{{ $role->admin_users_count }} users</span>
                        </td> -->
                                <td data-label="Status">
                                    @if ($role->is_active)
                                        <span class="badge badge-green">Active</span>
                                    @else
                                        <span class="badge badge-red">Inactive</span>
                                    @endif
                                </td>
                                <td data-label="Actions">
                                    <div style="display:flex;gap:5px;">
                                    
                                            <a href="{{ route('admin.roles.show', $role) }}"
                                                class="btn btn-outline btn-xs">View</a>
                                     
                                        @if ($role->id != 1)
                                           
                                                <a href="{{ route('admin.roles.edit', [
                                                    'role' => $role->id,
                                                    'page' => request('page'),
                                                ]) }}"
                                                    class="btn btn-outline btn-xs">Edit</a>
                                           
                                            @if (!$role->is_system)
                                            
                                                    <form method="POST" action="{{ route('admin.roles.destroy', $role) }}"
                                                        style="display:inline;"
                                                        onsubmit="return confirm('Are you sure you want to delete this role?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-xs"
                                                            style="background:var(--red);color:white;">Delete</button>
                                                    </form>
                                               
                                            @endif
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div style="margin-top:18px;">
                {{ $roles->links() }}
            </div>
        </div>
    </div>
@endsection
