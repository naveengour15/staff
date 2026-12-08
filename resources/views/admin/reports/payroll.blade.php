@extends('layouts.admin')

@section('title', 'Payroll Report')
@section('page-title', 'Payroll Report')
@section('page-sub', 'Monthly payroll summary')
<link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}">
@section('content')
    @php
        $routePrefix = request()->routeIs('staff.*') ? 'staff' : 'admin';
    @endphp
    <div class="page-hdr">
        <div class="page-hdr-left">
            <h1>Payroll Report</h1>
            <p>Monthly payroll aggregation and trends</p>
        </div>
        <a href="{{ route($routePrefix . '.reports.index') }}" class="btn btn-outline">← Back to Reports</a>
    </div>

    <!-- 🔍 FILTER FORM -->
    <form method="GET" class="card" style="margin-bottom: 20px;">
        <div class="card-body">
            <div class="payroll-report-filter-box">

                <div class="payroll-report-filter-wrapper">
                    <!-- Month Dropdown -->
                    <div class="input-field">
                        <label
                            style="font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; color: var(--muted); margin-bottom: 5px; display: block;">Month</label>
                        <select name="month"
                            style="width: 100%; padding: 9px 10px; border: 1.5px solid var(--border); border-radius: 7px; background: var(--g1); font-family: inherit; font-size: 13px;">
                            <option value="">All Months</option>
                            @foreach ($months as $m)
                                <option value="{{ $m }}" {{ request('month') == (string) $m ? 'selected' : '' }}>
                                    {{ date('F', mktime(0, 0, 0, $m, 1)) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Year Dropdown -->
                    <div class="input-field">
                        <label
                            style="font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; color: var(--muted); margin-bottom: 5px; display: block;">Year</label>
                        <select name="year"
                            style="width: 100%; padding: 9px 10px; border: 1.5px solid var(--border); border-radius: 7px; background: var(--g1); font-family: inherit; font-size: 13px;">
                            <option value="">All Years</option>
                            @foreach ($years as $y)
                                <option value="{{ $y }}" {{ request('year') == (string) $y ? 'selected' : '' }}>
                                    {{ $y }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Department Dropdown -->
                    <div class="input-field">
                        <label
                            style="font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; color: var(--muted); margin-bottom: 5px; display: block;">Department</label>
                        <select name="department"
                            style="width: 100%; padding: 9px 10px; border: 1.5px solid var(--border); border-radius: 7px; background: var(--g1); font-family: inherit; font-size: 13px;">
                            <option value="">All Departments</option>
                            @foreach ($departments as $dept)
                                <option value="{{ $dept }}" {{ request('department') == $dept ? 'selected' : '' }}>
                                    {{ $dept }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Buttons -->
                <div class="payroll-report-filter-btn">
                    <button type="submit" class="payroll-report-btn"
                        style="padding: 9px 18px; white-space:nowrap; border-radius: 7px; border: none; background: var(--k); color: white; font-weight: 600; font-size: 13px; cursor: pointer;">🔍
                        Filter</button>
                    <a href="{{ request()->url() }}" class="payroll-report-btn"
                        style="padding: 9px 18px; white-space:nowrap; border-radius: 7px; border: 1.5px solid var(--border); background: white; font-weight: 600; font-size: 13px; cursor: pointer; text-decoration: none; color: var(--text);">↺
                        Clear</a>
                </div>
            </div>
        </div>
    </form>

    <!-- 📊 PAYROLL TABLE -->
    <!-- 📊 PAYROLL TABLE (Sirf thead aur tbody change hoga) -->
    <div class="card  card-02">
        <div class="card-hdr">
            <span class="card-hdr-title">Monthly Payroll Summary</span>
        </div>
        <div class="card-body">
            @if ($payrollSummary->isEmpty())
                <div style="text-align: center; padding: 40px 20px; color: var(--muted);">
                    <div style="font-size: 32px; margin-bottom: 8px;">📭</div>
                    <p style="font-size: 14px; font-weight: 500;">No payroll data found for the selected filters.</p>
                </div>
            @else
                <div class="tbl-wrap monthly-payroll-table-box">
                    <table class="monthly-payroll-table-wrapper">
                        <thead>
                            <tr>
                                <th>Month</th>
                                <th>Year</th>
                                <th>👥 Employees</th> <!-- ✅ New Column Header -->
                                <th>Total Gross Salary</th>
                                <th>Total Net Salary</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($payrollSummary as $ps)
                                <tr>
                                    <td>{{ date('F', mktime(0, 0, 0, $ps->month, 1)) }}</td>
                                    <td>{{ $ps->year }}</td>
                                    <td style="font-weight:600; text-align:center;">
                                        <span
                                            style="background:var(--yl); color:var(--k); padding:4px 10px; border-radius:20px; font-size:12px;">
                                            {{ $ps->employee_count }}
                                        </span>
                                    </td> <!-- ✅ New Column Data -->
                                    <td style="font-weight:600;">₹{{ number_format($ps->total_gross, 2) }}</td>
                                    <td style="font-weight:700;color:var(--green);">₹{{ number_format($ps->total_net, 2) }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@endsection
