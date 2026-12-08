@extends('layouts.admin')

@section('title', 'Add Department')
@section('page-title', 'Add Department')
@section('page-sub', 'Create new department')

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

        @media(max-width:1400px) {
            .attendance-record-box {
                display: grid;
                grid-template-columns: repeat(3, 1fr);
                gap: 10px;
            }
        }

        @media(max-width:575px) {
            .attendance-record-box {
                grid-template-columns: repeat(1, 1fr);
            }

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
            <h1>Add Department</h1>
            <p>Create a new organizational department</p>
        </div>
        <a href="{{ route($routePrefix . '.departments.index') }}" class="btn btn-outline">← Back to Departments</a>
    </div>

    <div class="card" style="max-width:800px;">
        <div class="card-hdr">
            <span class="card-hdr-title">Department Details</span>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route($routePrefix . '.departments.store') }}">
                @csrf
                <div class="form-grid">
                    <div class="field">
                        <label class="lbl">Department Name *</label>
                        <input type="text" name="name" value="{{ old('name') }}" required
                            placeholder="e.g., Engineering">
                        @error('name')
                            <span style="color:var(--red);font-size:11px;margin-top:4px;">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="field">
                        <label class="lbl">Department Code</label>
                        <input type="text" name="code" value="{{ old('code') }}" placeholder="e.g., ENG">
                        @error('code')
                            <span style="color:var(--red);font-size:11px;margin-top:4px;">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="field">
                        <label class="lbl">Department Head</label>
                        <input type="text" name="head_name" value="{{ old('head_name') }}"
                            placeholder="Head of department name">
                    </div>
                    <div class="field">
                        <label class="lbl"><input type="checkbox" name="is_active" value="1"
                                {{ old('is_active', true) ? 'checked' : '' }}> Active</label>
                    </div>
                    <div class="field span2">
                        <label class="lbl">Description</label>
                        <textarea name="description" rows="4" placeholder="Department description and responsibilities">{{ old('description') }}</textarea>
                    </div>
                </div>

                <div style="display:flex;gap:10px;margin-top:24px;">
                    <button type="submit" class="btn btn-primary">Create Department</button>
                    <a href="{{ route($routePrefix . '.departments.index') }}" class="btn btn-outline">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
