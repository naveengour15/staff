{{-- ══════════════════════════════════════════════════════ --}}
{{-- resources/views/admin/employees/create.blade.php     --}}
{{-- ══════════════════════════════════════════════════════ --}}
@extends('layouts.admin')
@section('title', 'Add Employee')
@section('page-title', 'Add Employee')
@section('page-sub', 'New Record')

@section('content')
    @php
        $routePrefix = request()->routeIs('staff.*') ? 'staff' : 'admin';
    @endphp
    <style>
        input {
            width: auto
        }

        @media(max-width:991px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
        }

        @media(max-width:575px) {
            .field-02 {
                width: 100%;
                min-width: inherit !important;
            }
        }
    </style>

    <div class="card">
        <div class="card-hdr">
            <div class="page-hdr" style="width:100%; margin-bottom:0;">
                <div class="page-hdr-left">
                    <div class="card-hdr-title">New Employee Record</div>
                </div>
                <div class="page-hdr-right" style="display:flex;gap:8px; flex-wrap:wrap;">
                    <a href="{{ route($routePrefix . '.employees.index') }}" class="btn btn-outline btn-sm">← Back to List</a>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="alert-strip warn" style="margin-bottom:16px;">
                📌 For employees working for 1+ year — enter their actual joining date. The system will automatically flag
                any compliance gaps.
            </div>
            <form method="POST" action="{{ route('admin.employees.store') }}" enctype="multipart/form-data">
                @csrf
                @include('admin.employees._form', [
                    'employee' => null,
                    'departments' => $departments,
                    'roles' => $roles,
                    'employeeCode' => $employeeCode,
                ])

                <div style="margin-top:20px;padding-top:16px;border-top:1px solid var(--border);">
                    <div
                        style="font-size:11px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:10px;">
                        Actions on Create</div>
                    <div style="display:flex;flex-direction:column;gap:8px;">
                        <label style="display:flex;align-items:center;gap:8px;font-size:13px;cursor:pointer;">
                            <input type="checkbox" name="send_onboarding_link" value="1"
                                style="accent-color:var(--yd); width:auto;"> Send onboarding form link to employee email
                        </label>
                    </div>
                </div>

                <div style="display:flex;gap:10px;margin-top:20px;">
                    <button type="submit" class="btn btn-yellow">Save Employee →</button>
                    <a href="{{ route('admin.employees.index') }}" class="btn btn-outline">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
