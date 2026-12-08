@extends('layouts.admin')

@section('title', 'Reports')
@section('page-title', 'Reports & Analytics')
@section('page-sub', 'Generate HR analytics and insights')

@section('content')
    @php
        $routePrefix = request()->routeIs('staff.*') ? 'staff' : 'admin';
    @endphp
    <div class="page-hdr">
        <div class="page-hdr-left">
            <h1>Reports & Analytics</h1>
            <p>Generate comprehensive HR reports and analytics</p>
        </div>
    </div>

    <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(280px, 1fr));gap:18px;">

        @if (\App\Helpers\PermissionHelper::checkPermission('reports', 'view'))
            <a href="{{ route($routePrefix . '.reports.headcount') }}" class="card"
                style="text-decoration:none;color:inherit;cursor:pointer;">

                <div class="card-body" style="text-align:center;padding:30px 20px;">
                    <div style="font-size:42px;margin-bottom:12px;">👥</div>
                    <h3 style="font-family:'Syne',sans-serif;font-size:18px;font-weight:700;margin-bottom:8px;">Headcount
                        Report</h3>
                    <p style="font-size:13px;color:var(--muted);margin:0;">Department-wise employee distribution and status
                    </p>
                </div>
            </a>
        @endif


        @if (\App\Helpers\PermissionHelper::checkPermission('reports', 'view'))
            <a href="{{ route($routePrefix . '.reports.payroll') }}" class="card"
                style="text-decoration:none;color:inherit;cursor:pointer;">
                <div class="card-body" style="text-align:center;padding:30px 20px;">
                    <div style="font-size:42px;margin-bottom:12px;">💰</div>
                    <h3 style="font-family:'Syne',sans-serif;font-size:18px;font-weight:700;margin-bottom:8px;">Payroll
                        Report</h3>
                    <p style="font-size:13px;color:var(--muted);margin:0;">Monthly payroll summary and trends</p>
                </div>
            </a>
        @endif

        @if (\App\Helpers\PermissionHelper::checkPermission('reports', 'view'))
            <a href="{{ route($routePrefix . '.reports.compliance') }}" class="card"
                style="text-decoration:none;color:inherit;cursor:pointer;">
                <div class="card-body" style="text-align:center;padding:30px 20px;">
                    <div style="font-size:42px;margin-bottom:12px;">⚖️</div>
                    <h3 style="font-family:'Syne',sans-serif;font-size:18px;font-weight:700;margin-bottom:8px;">Compliance
                        Report</h3>
                    <p style="font-size:13px;color:var(--muted);margin:0;">Compliance status and risk analysis</p>
                </div>
            </a>
        @endif


        @if (\App\Helpers\PermissionHelper::checkPermission('reports', 'view'))
            <a href="{{ route($routePrefix . '.reports.attrition') }}" class="card"
                style="text-decoration:none;color:inherit;cursor:pointer;">
                <div class="card-body" style="text-align:center;padding:30px 20px;">
                    <div style="font-size:42px;margin-bottom:12px;">📉</div>
                    <h3 style="font-family:'Syne',sans-serif;font-size:18px;font-weight:700;margin-bottom:8px;">Attrition
                        Report</h3>
                    <p style="font-size:13px;color:var(--muted);margin:0;">Employee turnover and exit analytics</p>
                </div>
            </a>
        @endif

        @if (\App\Helpers\PermissionHelper::checkPermission('attendance', 'view'))
            <a href="{{ route($routePrefix . '.attendance.late-report') }}" class="card"
                style="text-decoration:none;color:inherit;cursor:pointer;">
                <div class="card-body" style="text-align:center;padding:30px 20px;">
                    <div style="font-size:42px;margin-bottom:12px;">📉</div>
                    <h3 style="font-family:'Syne',sans-serif;font-size:18px;font-weight:700;margin-bottom:8px;">Late Arrival
                        Report</h3>
                    <p style="font-size:13px;color:var(--muted);margin:0;">Employee late arrival analytics</p>
                </div>
            </a>
        @endif

    </div>
@endsection
