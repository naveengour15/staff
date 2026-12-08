@extends('layouts.admin')

@section('title', 'Compliance Report')
@section('page-title', 'Compliance Report')
@section('page-sub', 'Compliance risk analysis')
<link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}">
@section('content')
    @php
        $routePrefix = request()->routeIs('staff.*') ? 'staff' : 'admin';
    @endphp
    <div class="page-hdr">
        <div class="page-hdr-left">
            <h1>Compliance Report</h1>
            <p>Employee compliance status by risk level</p>
        </div>
        <a href="{{ route($routePrefix . '.reports.index') }}" class="btn btn-outline">← Back to Reports</a>
    </div>

    <div class="card card-02">
        <div class="card-hdr">
            <span class="card-hdr-title">Compliance by Risk Level</span>
        </div>
        <div class="card-body">
            <div class="tbl-wrap compliance-table-box">
                <table class="compliance-table-wrapper">
                    <thead>
                        <tr>
                            <th>Risk Level</th>
                            <th>Count</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($complianceStats as $stat)
                            <tr>
                                <td>
                                    @if ($stat->risk_level === 'low')
                                        <span class="badge badge-green">Low Risk</span>
                                    @elseif($stat->risk_level === 'medium')
                                        <span class="badge badge-orange">Medium Risk</span>
                                    @else
                                        <span class="badge badge-red">High Risk</span>
                                    @endif
                                </td>
                                <td>{{ $stat->count }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
