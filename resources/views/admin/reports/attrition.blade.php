@extends('layouts.admin')

@section('title', 'Attrition Report')
@section('page-title', 'Attrition Report')
@section('page-sub', 'Employee turnover analytics')
<link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}">
@section('content')
    @php
        $routePrefix = request()->routeIs('staff.*') ? 'staff' : 'admin';
    @endphp
    <div class="page-hdr">
        <div class="page-hdr-left">
            <h1>Attrition Report</h1>
            <p>Monthly employee exit trends</p>
        </div>

        <a href="{{ route($routePrefix . '.reports.index') }}" class="btn btn-outline">
            ← Back to Reports
        </a>
    </div>

    {{-- FILTERS --}}
    <style>
        .shift-time-box {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }
    </style>
    {{-- FILTERS --}}
    <div class="card mb-3">
        <div class="card-hdr shift-time-box">
            {{-- <span class="card-hdr-title">Filter Attrition Report</span> --}}

            <form method="GET" class="attrition-record-box">

                <div class="attrition-filter-wrapper">
                    {{-- Year Filter --}}
                    <div class="input-field">
                        <select name="year" class="form-control">
                            <option value="">Select Year</option>
                            @foreach ($data['years'] as $year)
                                <option value="{{ $year }}" {{ $data['year'] == $year ? 'selected' : '' }}>
                                    {{ $year }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Department Filter --}}
                    <div class="input-field">
                        <select name="department" class="form-control">
                            <option value="">All Departments</option>
                            @foreach ($departments as $department)
                                <option value="{{ $department->name }}"
                                    {{ request('department') == $department->name ? 'selected' : '' }}>
                                    {{ $department->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="attrition-filter-btn">
                    <button type="submit" class="btn btn-primary">Filter</button>
                    <a href="{{ route($routePrefix . '.reports.attrition') }}" class="btn btn-outline">Reset</a>
                </div>

            </form>
        </div>
    </div>

    {{-- TABLE --}}
    {{-- TABLE --}}
    <div class="card card-02">
        <div class="card-hdr">
            <span class="card-hdr-title">
                Monthly Attrition Trends - {{ $data['year'] }}
                @if ($data['year'] == $data['current_year'])
                    <small class="text-muted">(Till {{ date('F') }})</small>
                @elseif($data['year'] > $data['current_year'])
                    <small class="text-warning">(Future Year)</small>
                @endif
            </span>
        </div>

        <div class="card-body">
            <div class="tbl-wrap monthly-attrition-table-box">
                <table class="table table-bordered monthly-attrition-table-wrapper">
                    <thead class="table-light">
                        <tr>
                            <th>Month</th>
                            <th>Opening Month</th>
                            <th>Closing Month</th>
                            <th>Average Month</th>
                            <th>Exited Month</th>
                            <th>Attrition Rate</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data['monthly_breakdown'] as $attr)
                            <tr class="{{ $attr['is_future'] ? 'text-muted fst-italic' : '' }}">
                                <td>{{ $attr['month_name'] }}</td>
                                <td>{{ $attr['is_future'] ? '-' : number_format($attr['opening_hc']) }}</td>
                                <td>{{ $attr['is_future'] ? '-' : number_format($attr['closing_hc']) }}</td>
                                <td>{{ $attr['is_future'] ? '-' : number_format($attr['average_hc'], 2) }}</td>
                                <td>
                                    {{ $attr['is_future'] ? '-' : $attr['exits'] }}
                                </td>
                                <td>
                                    @if ($attr['is_future'])
                                        <span class="text-muted">-</span>
                                    @else
                                        <span
                                            class="badge {{ $attr['attrition_rate'] > 5 ? 'bg-danger' : 'bg-secondary' }}">
                                            {{ number_format($attr['attrition_rate'], 2) }}%
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach

                        {{-- 🔹 YEARLY TOTAL ROW --}}
                        <tr class="table-dark fw-bold">
                            <td>
                                {{ $data['has_data'] ? '📊 YEARLY TOTAL' : 'NO DATA' }}
                            </td>
                            <td>{{ number_format($data['opening_hc']) }}</td>
                            <td>{{ number_format($data['closing_hc']) }}</td>
                            <td>{{ number_format($data['average_hc'], 2) }}</td>
                            <td>{{ $data['exited'] }}</td>
                            <td>
                                <span>
                                    {{ number_format($data['attrition_rate'], 2) }}%
                                </span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            {{-- Info Note --}}
            @if ($data['year'] > $data['current_year'])
                <div class="alert alert-warning mt-3">
                    <i class="fas fa-info-circle"></i>
                    Selected year is in future. Data will appear as months progress.
                </div>
            @elseif($data['year'] == $data['current_year'] && $data['current_month'] < 12)
                <div class="alert alert-info mt-3">
                    <i class="fas fa-clock"></i>
                    Showing data till {{ date('F Y') }}. Future months will auto-populate.
                </div>
            @endif
        </div>
    </div>

@endsection
