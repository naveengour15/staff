@extends('layouts.admin')

@section('title', 'Edit Department')
@section('page-title', 'Edit Department')
@section('page-sub', $department->name)
<link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}">
@section('content')
    @php
        $routePrefix = request()->routeIs('staff.*') ? 'staff' : 'admin';
    @endphp
    <style>
        .lbl {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .lbl input {
            width: auto;
        }

        @media(max-width:575px) {
            .form-grid {
                grid-template-columns: 1fr;
            }

            .span2 {
                grid-column: span 1 !important;
            }

            .btn {
                padding: 9px 14px;
            }
        }
    </style>

    <div class="page-hdr">
        <div class="page-hdr-left">
            <h1>Edit Department</h1>
            <p>{{ $department->name }}</p>
        </div>
        <a href="{{ route($routePrefix . '.departments.index') }}" class="btn btn-outline">← Back to Departments</a>
    </div>

    <div class="card" style="max-width:800px;">
        <div class="card-hdr">
            <span class="card-hdr-title">Department Details</span>
            @if ($department->is_active)
                <span class="badge badge-green">Active</span>
            @else
                <span class="badge badge-gray">Inactive</span>
            @endif
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route($routePrefix . '.departments.update', $department) }}">
                @csrf
                @method('PUT')
                <div class="form-grid">
                    <div class="field">
                        <label class="lbl">Department Name *</label>
                        <input type="text" name="name" value="{{ old('name', $department->name) }}" required>
                        @error('name')
                            <span style="color:var(--red);font-size:11px;margin-top:4px;">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="field">
                        <label class="lbl">Department Code</label>
                        <input type="text" name="code" value="{{ old('code', $department->code) }}"
                            placeholder="e.g., ENG">
                        @error('code')
                            <span style="color:var(--red);font-size:11px;margin-top:4px;">{{ $message }}</span>
                        @enderror
                    </div>
                    {{-- <div class="field">
                        <label class="lbl">Department Head</label>
                        <input type="text" name="head_name" value="{{ old('head_name', $department->head_name) }}"
                            placeholder="Head of department name">
                    </div> --}}

                    <div class="field">
                        <label class="lbl">Department Head</label>

                        <select name="head_name">
                            <option value="">Select Department Head</option>

                            @foreach($employees as $employee)
                                <option value="{{ $employee->full_name }}"
                                    {{ old('head_name', $department->head_name) == $employee->full_name ? 'selected' : '' }}>
                                    {{ $employee->full_name }} ({{ $employee->employee_code }})
                                </option>
                            @endforeach
                        </select>

                        
                        @error('head_name')
                            <span style="color:var(--red);font-size:11px;">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>
                    <div class="field">
                        <label class="lbl">
                            <input type="checkbox" name="is_active" value="1"
                                {{ old('is_active', $department->is_active) ? 'checked' : '' }}> Active
                        </label>
                    </div>
                    <div class="field span2">
                        <label class="lbl">Description</label>
                        <textarea name="description" rows="4" placeholder="Department description and responsibilities">{{ old('description', $department->description) }}</textarea>
                    </div>
                </div>

                <div style="display:flex;gap:10px;margin-top:24px;">
                    <button type="submit" class="btn btn-primary">Update Department</button>
                    <a href="{{ route($routePrefix . '.departments.index') }}" class="btn btn-outline">Cancel</a>
                </div>
            </form>
        </div>
    </div>

    @if ($department->employees()->count() > 0)
        <div class="card" style="max-width:800px;margin-top:18px;">
            <div class="card-hdr">
                <span class="card-hdr-title">Employees in this Department ({{ $department->employees()->count() }})</span>
            </div>
            <div class="card-body">
                <div class="tbl-wrap department-edit-table">
                    <table class="department-edit-table-wrapper">
                        <thead>
                            <tr>
                                <th>Employee</th>
                                <th>Position</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($department->employees()->limit(10)->get() as $emp)
                                <tr>
                                    <td data-label="Employee">
                                        <div style="display:flex;align-items:center;gap:10px;">
                                            <span class="av">{{ $emp->initials }}</span>
                                            <div>
                                                <div style="font-weight:600;">{{ $emp->full_name }}</div>
                                                <div style="font-size:11px;color:var(--muted);">{{ $emp->email }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td data-label="Position">{{ $emp->position }}</td>
                                    <td data-label="Status">
                                        @if ($emp->status === 'active')
                                            <span class="badge badge-green">Active</span>
                                        @elseif($emp->status === 'probation')
                                            <span class="badge badge-blue">Probation</span>
                                        @else
                                            <span
                                                class="badge badge-gray">{{ ucfirst(str_replace('_', ' ', $emp->status)) }}</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if ($department->employees()->count() > 10)
                    <div style="margin-top:12px;">
                        <a href="{{ route($routePrefix . '.employees.index', ['department' => $department->name]) }}"
                            class="btn btn-outline btn-sm">View All Employees →</a>
                    </div>
                @endif
            </div>
        </div>
    @endif
@endsection
